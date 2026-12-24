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
 * Live MediaPipe test page: shows face count, head angles and which flags would fire,
 * using exactly the same rules as the quiz monitor. Nothing is uploaded.
 *
 * @module     quizaccess_medonexflags/calibrate
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define(['quizaccess_medonexflags/monitor'], function(Monitor) {
    'use strict';

    var TYPES = ['lookaway', 'noface', 'multiface', 'phone'];
    var cfg, video, overlay, snap, landmarker, stream, phoneDetector;
    var phoneHits = 0;
    var lastPhoneCheck = 0;
    var phoneBoxes = [];
    var lastVideoTime = -1;
    var frames = 0;
    var fpsStart = 0;
    var state = {};

    /**
     * Shortcut for getElementById.
     *
     * @param {string} id
     * @returns {HTMLElement}
     */
    function $(id) {
        return document.getElementById(id);
    }

    /**
     * Current thresholds for the chosen sensitivity.
     *
     * @returns {Object}
     */
    function th() {
        return cfg.presets[$('mf-sensitivity').value];
    }

    /**
     * Reset the per-flag state machines.
     */
    function resetState() {
        TYPES.forEach(function(t) {
            state[t] = {since: null, entry: null, lastsent: 0};
        });
    }

    /**
     * Add a "would be flagged" entry with an in-browser snapshot.
     *
     * @param {string} type
     * @returns {Object} entry elements
     */
    function addEntry(type) {
        var w = 240;
        var h = Math.round(w * video.videoHeight / video.videoWidth);
        snap.width = w;
        snap.height = h;
        snap.getContext('2d').drawImage(video, 0, 0, w, h);
        var li = document.createElement('div');
        li.className = 'card medonexflags-card medonexflags-border-' + type;
        var img = document.createElement('img');
        img.src = snap.toDataURL('image/jpeg', 0.7);
        img.className = 'card-img-top';
        img.alt = cfg.names[type];
        var body = document.createElement('div');
        body.className = 'card-body small';
        var title = document.createElement('strong');
        title.textContent = cfg.names[type];
        var meta = document.createElement('div');
        meta.textContent = new Date().toLocaleTimeString();
        body.appendChild(title);
        body.appendChild(meta);
        li.appendChild(img);
        li.appendChild(body);
        $('mf-log').prepend(li);
        $('mf-lognone').classList.add('d-none');
        return {meta: meta, time: meta.textContent};
    }

    /**
     * Same state machine as the quiz monitor.
     *
     * @param {string} type
     * @param {boolean} active
     * @param {number} thresholdms
     */
    function observe(type, active, thresholdms) {
        var s = state[type];
        var now = Date.now();
        var bar = $('mf-bar-' + type);
        var label = $('mf-state-' + type);
        if (active) {
            if (s.since === null) {
                s.since = now;
            }
            var lasted = now - s.since;
            if (lasted >= thresholdms && s.entry === null) {
                if ((now - s.lastsent) >= th().cooldownms) {
                    s.entry = addEntry(type);
                    s.lastsent = now;
                } else {
                    label.textContent = cfg.str.cooldown;
                }
            }
            bar.style.width = (thresholdms ? Math.min(100, lasted / thresholdms * 100) : 100) + '%';
            bar.className = 'progress-bar ' + (lasted >= thresholdms ? 'bg-danger' : 'bg-warning');
            if (lasted >= thresholdms && s.entry) {
                label.textContent = cfg.str.flagged + ' (' + (lasted / 1000).toFixed(1) + ' s)';
                s.entry.meta.textContent = s.entry.time + ' · ' + (lasted / 1000).toFixed(1) + ' s';
            } else if (lasted < thresholdms) {
                label.textContent = (lasted / 1000).toFixed(1) + ' / ' + (thresholdms / 1000) + ' s';
            }
        } else {
            s.since = null;
            s.entry = null;
            bar.style.width = '0%';
            label.textContent = cfg.str.ok;
        }
    }

    /**
     * Draw face landmark dots on the overlay.
     *
     * @param {Object} result
     * @param {boolean} away
     */
    function draw(result, away) {
        overlay.width = video.videoWidth;
        overlay.height = video.videoHeight;
        var ctx = overlay.getContext('2d');
        ctx.clearRect(0, 0, overlay.width, overlay.height);
        var faces = result.faceLandmarks || [];
        ctx.fillStyle = faces.length >= 2 ? '#d9534f' : (away ? '#f0ad4e' : '#5cb85c');
        faces.forEach(function(pts) {
            for (var i = 0; i < pts.length; i += 3) {
                ctx.fillRect(pts[i].x * overlay.width - 1, pts[i].y * overlay.height - 1, 3, 3);
            }
        });
        // Phone boxes from the last phone check.
        ctx.strokeStyle = '#6f42c1';
        ctx.lineWidth = 4;
        phoneBoxes.forEach(function(b) {
            ctx.strokeRect(b.originX, b.originY, b.width, b.height);
        });
    }

    /**
     * One detection step.
     */
    function tick() {
        if (!landmarker || video.readyState < 2 || video.currentTime === lastVideoTime) {
            return;
        }
        lastVideoTime = video.currentTime;
        var t = th();
        var result = landmarker.detectForVideo(video, performance.now());
        var faces = result.faceLandmarks ? result.faceLandmarks.length : 0;
        var away = false;
        var yaw = null;
        var pitch = null;
        if (faces === 1 && result.facialTransformationMatrixes && result.facialTransformationMatrixes[0]) {
            var a = Monitor.headAngles(result.facialTransformationMatrixes[0]);
            yaw = a.yaw;
            pitch = a.pitch;
            away = Math.abs(yaw) > t.yaw || Math.abs(pitch) > t.pitch;
        }
        $('mf-faces').textContent = faces;
        $('mf-yaw').textContent = yaw === null ? '–' : Math.round(yaw) + '° (limit ±' + t.yaw + '°)';
        $('mf-pitch').textContent = pitch === null ? '–' : Math.round(pitch) + '° (limit ±' + t.pitch + '°)';
        $('mf-yaw').className = (yaw !== null && Math.abs(yaw) > t.yaw) ? 'text-danger fw-bold' : '';
        $('mf-pitch').className = (pitch !== null && Math.abs(pitch) > t.pitch) ? 'text-danger fw-bold' : '';
        observe('noface', faces === 0, t.nofacems);
        observe('multiface', faces >= 2, t.multifacems);
        observe('lookaway', away, t.lookawayms);

        // Phone check about once a second, same rule as the quiz: N hits in a row.
        if (phoneDetector && performance.now() - lastPhoneCheck >= t.phoneintervalms) {
            lastPhoneCheck = performance.now();
            var pres = phoneDetector.detectForVideo(video, lastPhoneCheck);
            var score = Monitor.phoneScore(pres);
            phoneBoxes = (pres.detections || []).filter(function(d) {
                return d.categories && d.categories[0] && d.categories[0].score >= t.phonescore;
            }).map(function(d) {
                return d.boundingBox;
            });
            phoneHits = score >= t.phonescore ? phoneHits + 1 : 0;
            $('mf-phone').textContent = Math.round(score * 100) + '% (needs ' + Math.round(t.phonescore * 100) +
                '%, ' + t.phonehits + ' checks in a row)';
            $('mf-phone').className = score >= t.phonescore ? 'text-danger fw-bold' : '';
            observe('phone', phoneHits >= t.phonehits, 0);
        }
        draw(result, away);

        frames++;
        var now = performance.now();
        if (now - fpsStart > 1000) {
            $('mf-fps').textContent = Math.round(frames * 1000 / (now - fpsStart));
            frames = 0;
            fpsStart = now;
        }
    }

    /**
     * Start the camera and the model.
     */
    function start() {
        $('mf-start').disabled = true;
        $('mf-status').textContent = cfg.str.loading;
        var t0 = performance.now();
        navigator.mediaDevices.getUserMedia({video: {width: 640, height: 480}, audio: false}).then(function(s) {
            stream = s;
            video.srcObject = s;
            return video.play();
        }).then(function() {
            return window.Vision.FilesetResolver.forVisionTasks(cfg.wasmbase);
        }).then(function(fileset) {
            return window.Vision.FaceLandmarker.createFromOptions(fileset, {
                baseOptions: {modelAssetPath: cfg.modelurl, delegate: 'CPU'},
                runningMode: 'VIDEO',
                numFaces: 3,
                outputFacialTransformationMatrixes: true
            });
        }).then(function(lm) {
            landmarker = lm;
            return window.Vision.FilesetResolver.forVisionTasks(cfg.wasmbase);
        }).then(function(fileset) {
            return window.Vision.ObjectDetector.createFromOptions(fileset, {
                baseOptions: {modelAssetPath: cfg.phonemodelurl, delegate: 'CPU'},
                runningMode: 'VIDEO',
                maxResults: 5,
                scoreThreshold: 0.3,
                categoryAllowlist: ['cell phone']
            });
        }).then(function(od) {
            phoneDetector = od;
            var lm = landmarker;
            $('mf-status').textContent = cfg.str.running + ' (' + Math.round(performance.now() - t0) + ' ms)';
            fpsStart = performance.now();
            window.setInterval(tick, 250);
            return lm;
        }).catch(function(e) {
            $('mf-start').disabled = false;
            $('mf-status').textContent = cfg.str.error + ' ' + e;
        });
    }

    return {
        /**
         * Initialise the test page.
         *
         * @param {Object} config wasmbase, modelurl, presets, names, str
         */
        init: function(config) {
            cfg = config;
            video = $('mf-video');
            overlay = $('mf-overlay');
            snap = document.createElement('canvas');
            resetState();
            $('mf-start').addEventListener('click', start);
            $('mf-clear').addEventListener('click', function() {
                $('mf-log').innerHTML = '';
                $('mf-lognone').classList.remove('d-none');
                resetState();
            });
            $('mf-sensitivity').addEventListener('change', resetState);
            window.addEventListener('pagehide', function() {
                if (stream) {
                    stream.getTracks().forEach(function(tr) {
                        tr.stop();
                    });
                }
            });
        }
    };
});
