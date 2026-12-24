// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Webcam flag monitor. Runs MediaPipe Face Landmarker in the browser and
 * sends a snapshot only when a behaviour rule is broken. No video leaves the computer.
 *
 * @module     quizaccess_medonexflags/monitor
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define(['core/ajax', 'core/str'], function(Ajax, Str) {
    'use strict';

    var TICK_MS = 250; // About 4 checks a second.
    var cfg = null;
    var video = null;
    var canvas = null;
    var stream = null;
    var landmarker = null;
    var lastVideoTime = -1;
    var badge = null;
    var strings = {};

    // One state object per flag type: when the behaviour started, the stored event id, and the last send time.
    var state = {
        lookaway: {since: null, eventid: null, pending: false, lastsent: 0},
        noface: {since: null, eventid: null, pending: false, lastsent: 0},
        multiface: {since: null, eventid: null, pending: false, lastsent: 0},
        camerastopped: {since: null, eventid: null, pending: false, lastsent: 0},
        phone: {since: null, eventid: null, pending: false, lastsent: 0}
    };
    var phoneDetector = null;
    var phoneHits = 0;
    var lastPhoneCheck = 0;

    /**
     * Highest "cell phone" confidence in an object-detector result.
     *
     * @param {Object} result MediaPipe ObjectDetector result
     * @returns {number} 0..1
     */
    function phoneScore(result) {
        var best = 0;
        (result && result.detections ? result.detections : []).forEach(function(d) {
            (d.categories || []).forEach(function(c) {
                if (c.categoryName === 'cell phone' && c.score > best) {
                    best = c.score;
                }
            });
        });
        return best;
    }

    /**
     * Phone check, about once a second. Needs N hits in a row before it counts as seen.
     *
     * @param {Object} t thresholds
     */
    function checkPhone(t) {
        var now = performance.now();
        if (!phoneDetector || now - lastPhoneCheck < t.phoneintervalms) {
            return;
        }
        lastPhoneCheck = now;
        var score = 0;
        try {
            score = phoneScore(phoneDetector.detectForVideo(video, now));
        } catch (e) {
            return;
        }
        phoneHits = score >= t.phonescore ? phoneHits + 1 : 0;
        observe('phone', phoneHits >= t.phonehits, 0, true);
    }

    /**
     * Load the MediaPipe object detector (phones only).
     *
     * @returns {Promise}
     */
    function loadPhoneModel() {
        return window.Vision.FilesetResolver.forVisionTasks(cfg.wasmbase).then(function(fileset) {
            return window.Vision.ObjectDetector.createFromOptions(fileset, {
                baseOptions: {modelAssetPath: cfg.phonemodelurl, delegate: 'CPU'},
                runningMode: 'VIDEO',
                maxResults: 5,
                scoreThreshold: 0.3,
                categoryAllowlist: ['cell phone']
            });
        });
    }

    /**
     * Take a small JPEG snapshot of the current video frame.
     *
     * @returns {string} data URL, or '' if no frame is available
     */
    function snapshot() {
        if (!video || video.readyState < 2 || !video.videoWidth) {
            return '';
        }
        var w = 640;
        var h = Math.round(w * video.videoHeight / video.videoWidth);
        canvas.width = w;
        canvas.height = h;
        var ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, w, h);
        return canvas.toDataURL('image/jpeg', 0.7);
    }

    /**
     * Send a new flag to Moodle.
     *
     * @param {string} type
     * @param {number} durationms
     * @param {boolean} withimage
     */
    function sendFlag(type, durationms, withimage) {
        var s = state[type];
        s.pending = true;
        s.lastsent = Date.now();
        Ajax.call([{
            methodname: 'quizaccess_medonexflags_log_event',
            args: {
                attemptid: cfg.attemptid,
                flagtype: type,
                page: cfg.page,
                duration: Math.round(durationms / 1000),
                image: withimage ? snapshot() : ''
            }
        }])[0].then(function(result) {
            s.pending = false;
            // Only keep the id if the behaviour is still going on.
            s.eventid = (result.eventid && s.since !== null) ? result.eventid : null;
            if (result.eventid && s.since === null) {
                // It already ended while uploading: send the final duration now.
                sendDuration(result.eventid, durationms, false);
            }
            return result;
        }).catch(function() {
            s.pending = false;
        });
    }

    /**
     * Send the final duration of a flagged behaviour.
     *
     * @param {number} eventid
     * @param {number} durationms
     * @param {boolean} unloading use fetch keepalive so it survives page navigation
     */
    function sendDuration(eventid, durationms, unloading) {
        var args = {eventid: eventid, duration: Math.round(durationms / 1000)};
        if (unloading && window.fetch) {
            var url = M.cfg.wwwroot + '/lib/ajax/service.php?sesskey=' + M.cfg.sesskey +
                '&info=quizaccess_medonexflags_update_duration';
            window.fetch(url, {
                method: 'POST',
                keepalive: true,
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify([{index: 0, methodname: 'quizaccess_medonexflags_update_duration', args: args}])
            }).catch(function() {
                return null;
            });
            return;
        }
        Ajax.call([{methodname: 'quizaccess_medonexflags_update_duration', args: args}])[0].catch(function() {
            return null;
        });
    }

    /**
     * Feed one observation for a flag type into its state machine.
     *
     * @param {string} type
     * @param {boolean} active is the behaviour happening right now
     * @param {number} thresholdms how long it must last before it is flagged
     * @param {boolean} withimage
     */
    function observe(type, active, thresholdms, withimage) {
        var s = state[type];
        var now = Date.now();
        if (active) {
            if (s.since === null) {
                s.since = now;
            }
            var lasted = now - s.since;
            if (lasted >= thresholdms && s.eventid === null && !s.pending &&
                    (now - s.lastsent) >= cfg.thresholds.cooldownms) {
                sendFlag(type, lasted, withimage);
            }
        } else if (s.since !== null) {
            if (s.eventid) {
                sendDuration(s.eventid, now - s.since, false);
            }
            s.since = null;
            s.eventid = null;
        }
        if (type !== 'camerastopped' && type !== 'phone') {
            setBadge(active && (now - s.since) >= thresholdms ? type : null);
        }
    }

    /**
     * Head yaw and pitch (degrees) from the facial transformation matrix.
     *
     * @param {Object} matrix MediaPipe Matrix with column-major data[16]
     * @returns {{yaw: number, pitch: number}}
     */
    function headAngles(matrix) {
        var m = matrix.data;
        // Column-major: element (row r, col c) is m[c * 4 + r].
        var r02 = m[8], r12 = m[9], r22 = m[10];
        var yaw = Math.atan2(r02, r22) * 180 / Math.PI;
        var pitch = Math.asin(Math.max(-1, Math.min(1, -r12))) * 180 / Math.PI;
        return {yaw: yaw, pitch: pitch};
    }

    /**
     * Run one detection on the latest video frame.
     */
    function tick() {
        var t = cfg.thresholds;
        var track = stream ? stream.getVideoTracks()[0] : null;
        var cameraok = track && track.readyState === 'live' && !track.muted && video.readyState >= 2;
        observe('camerastopped', !cameraok, t.camerams, false);
        if (!cameraok || !landmarker) {
            return;
        }
        if (video.currentTime === lastVideoTime) {
            return; // No new frame.
        }
        lastVideoTime = video.currentTime;

        var result;
        try {
            result = landmarker.detectForVideo(video, performance.now());
        } catch (e) {
            return;
        }
        var faces = result.faceLandmarks ? result.faceLandmarks.length : 0;
        var lookingaway = false;
        if (faces === 1 && result.facialTransformationMatrixes && result.facialTransformationMatrixes[0]) {
            var a = headAngles(result.facialTransformationMatrixes[0]);
            lookingaway = Math.abs(a.yaw) > t.yaw || Math.abs(a.pitch) > t.pitch;
        }
        observe('noface', faces === 0, t.nofacems, true);
        observe('multiface', faces >= 2, t.multifacems, true);
        observe('lookaway', lookingaway, t.lookawayms, true);
        checkPhone(t);
    }

    /**
     * Small "camera on" indicator with a live preview, so students can keep their face in frame.
     */
    function buildBadge() {
        badge = document.createElement('div');
        badge.className = 'medonexflags-badge';
        badge.setAttribute('role', 'status');
        var dot = document.createElement('span');
        dot.className = 'medonexflags-dot';
        var label = document.createElement('span');
        label.className = 'medonexflags-label';
        label.textContent = strings.cameraon;
        video.className = 'medonexflags-preview';
        badge.appendChild(video);
        badge.appendChild(dot);
        badge.appendChild(label);
        document.body.appendChild(badge);
    }

    /**
     * Update the indicator. The student sees that the camera is on, but not the flag types.
     *
     * @param {string|null} warning
     */
    function setBadge(warning) {
        if (!badge) {
            return;
        }
        if (warning === 'noface') {
            badge.classList.add('medonexflags-warn');
            badge.querySelector('.medonexflags-label').textContent = strings.facenotvisible;
        } else if (badge.classList.contains('medonexflags-warn') && !state.noface.since) {
            badge.classList.remove('medonexflags-warn');
            badge.querySelector('.medonexflags-label').textContent = strings.cameraon;
        }
    }

    /**
     * Load MediaPipe Face Landmarker from the plugin's own copy.
     *
     * @returns {Promise}
     */
    function loadModel() {
        if (!window.Vision || !window.Vision.FaceLandmarker) {
            return Promise.reject(new Error('MediaPipe not loaded'));
        }
        return window.Vision.FilesetResolver.forVisionTasks(cfg.wasmbase).then(function(fileset) {
            return window.Vision.FaceLandmarker.createFromOptions(fileset, {
                baseOptions: {modelAssetPath: cfg.modelurl, delegate: 'CPU'},
                runningMode: 'VIDEO',
                numFaces: 3,
                outputFacialTransformationMatrixes: true
            });
        });
    }

    /**
     * Close open behaviours when the student leaves the page (next page, finish attempt).
     */
    function onUnload() {
        var now = Date.now();
        Object.keys(state).forEach(function(type) {
            var s = state[type];
            if (s.eventid && s.since !== null) {
                sendDuration(s.eventid, now - s.since, true);
            }
        });
        if (stream) {
            stream.getTracks().forEach(function(tr) {
                tr.stop();
            });
        }
    }

    return {
        headAngles: headAngles,
        phoneScore: phoneScore,

        /**
         * Start monitoring.
         *
         * @param {Object} config from PHP: attemptid, page, wasmbase, modelurl, thresholds
         */
        init: function(config) {
            cfg = config;
            if (window.medonexflagsStarted) {
                return;
            }
            window.medonexflagsStarted = true;

            video = document.createElement('video');
            video.setAttribute('playsinline', '');
            video.muted = true;
            canvas = document.createElement('canvas');

            Str.get_strings([
                {key: 'cameraon', component: 'quizaccess_medonexflags'},
                {key: 'facenotvisible', component: 'quizaccess_medonexflags'},
                {key: 'cameraneeded', component: 'quizaccess_medonexflags'}
            ]).then(function(s) {
                strings = {cameraon: s[0], facenotvisible: s[1], cameraneeded: s[2]};
                buildBadge();
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    throw new Error('No camera API');
                }
                return navigator.mediaDevices.getUserMedia({video: {width: 640, height: 480}, audio: false});
            }).then(function(s) {
                stream = s;
                video.srcObject = s;
                return video.play();
            }).then(function() {
                window.setInterval(tick, TICK_MS);
                window.addEventListener('pagehide', onUnload);
                return loadModel();
            }).then(function(lm) {
                landmarker = lm;
                if (cfg.detectphone) {
                    loadPhoneModel().then(function(od) {
                        phoneDetector = od;
                        return od;
                    }).catch(function(e) {
                        window.console.error('quizaccess_medonexflags phone model:', e);
                    });
                }
                return lm;
            }).catch(function(e) {
                if (!stream) {
                    // Camera refused or missing: record it once and tell the student.
                    if (badge) {
                        badge.classList.add('medonexflags-warn');
                        badge.querySelector('.medonexflags-label').textContent = strings.cameraneeded;
                    }
                    sendFlag('camerastopped', 0, false);
                }
                window.console.error('quizaccess_medonexflags:', e);
            });
        }
    };
});
