# Webcam Flag Proctoring: Build Plan

**Status:** Plan only. No code has been written yet. Waiting for "proceed".
**Related ticket:** MEDO-1589 Proctoring & Anti-Cheat
**Date:** 2026-12-17

---

## 1. The goal in one sentence

While a student takes a quiz, the webcam watches for suspicious behaviour. When it sees some, it saves a snapshot with a label such as "Looking away". A teacher can review these snapshots later on a timeline.

## 2. What exists today, and why it is not enough

| What | What it does | The gap |
|---|---|---|
| `quizaccess_proctoring` (Brain Station 23) | Takes a webcam photo **every 30 seconds** | It does not react to behaviour. Something that happens between two photos is missed. |
| Kopere Proctoring | Logs tab switches, copy/paste and window blur | It does not use the camera |
| `local_medonex_report` | Builds the grading and PDF reports | It has no integrity section |

## 3. What we will build

A **new, separate quiz plugin** named `quizaccess_medonexflags`.

**Why it is a new plugin and not an edit to the existing one:**
- An update to the Brain Station plugin would overwrite our changes.
- A new plugin can be switched on or off for each quiz under *Quiz settings → Extra restrictions*. This is the same place the current webcam option sits.
- It works on both Moodle 4.5 (local) and Moodle 5.3 (live Azure), because both use the same quiz-rule system.

## 4. What gets flagged (version 1)

| # | Flag | Rule (default, adjustable) | Why it matters |
|---|---|---|---|
| 1 | **Looking away** | Head turned left or right more than 30°, or tilted down more than 25°, for **3 seconds or longer** | May be reading notes or another screen |
| 2 | **No face** | No face seen for **3 seconds or longer** | Left the seat or covered the camera |
| 3 | **Multiple faces** | Two or more faces for **1 second or longer** | Someone may be helping |
| 4 | **Camera stopped** | The camera is turned off, unplugged or blocked during the attempt | Trying to avoid the camera |
| 5 | **Phone seen** *(optional, version 2)* | A mobile phone is detected in the frame | May be looking things up |

**Spam protection:** the same flag saves at most **1 snapshot every 20 seconds**, with a hard limit of **100 snapshots per attempt**.

## 5. How it works, step by step

1. **Before the quiz starts:** the student sees a short consent notice ("Your webcam will be monitored. Snapshots are taken only when unusual activity is detected."), ticks a box and allows the camera.
2. **During the quiz:** a free, open-source face-tracking tool, **Google MediaPipe Face Landmarker** (Apache 2.0 licence), runs **inside the student's browser**:
   - It checks the face about 3–5 times a second, which keeps the load on slow laptops low.
   - **No video is streamed or recorded.** Only the flagged snapshots leave the computer.
   - The model file (about 4 MB) is stored on our own Moodle server, not loaded from Google, so it also works behind firewalls.
3. **When a rule is broken:** the browser takes one small JPEG snapshot (640×480) and sends it to Moodle with:
   - the flag type
   - the time
   - the quiz page or question number
   - how long the behaviour lasted
4. **Moodle saves it securely:**
   - The server checks that the attempt belongs to that student and is still in progress.
   - The image goes into Moodle's normal file storage. It is not put inside the database.
5. **After the quiz:** the teacher or admin opens the review pages (section 6).
6. **Nothing happens to the grade automatically.** A human makes the decision, which matches MEDO-1589's "Integrity Trust Rating, not auto-disqualification".

## 6. The screens

### Screen A: Quiz settings (teacher)
Under *Extra restrictions on attempts*:
- [ ] Enable webcam flag proctoring
- Sensitivity: Low / **Medium** / High. This changes the angle and time limits in section 4.
- [ ] Detect phones *(version 2)*

### Screen B: Integrity summary for one quiz (teacher or admin)
One row per student attempt:

| Student | Attempt | Looking away | No face | Multiple faces | Camera stopped | **Integrity rating** | |
|---|---|---|---|---|---|---|---|
| nurse_alex | 1 | 4 | 1 | 0 | 0 | 🟡 **Review** | View |

**Integrity rating (first proposal, adjustable):**
- 🟢 **Clear:** 0–2 minor flags
- 🟡 **Review:** 3–9 flags, or any single "Looking away" longer than 15 seconds
- 🔴 **High concern:** any "Multiple faces" or "Camera stopped", or 10 or more flags

### Screen C: Attempt detail (teacher or admin)
- A **timeline bar** across the length of the attempt, with a coloured dot for each flag.
- A **snapshot gallery** below it. Each thumbnail shows the flag label, the time and the question number. Clicking a thumbnail enlarges it.
- A **filter** by flag type.
- A **reviewer note** box with a "Mark as reviewed" button.

### Later: Medonex PDF report
Add an "Integrity" section to the existing `local_medonex_report` PDF. It would show the rating and the flag counts only, without photos. This is optional (phase 4).

## 7. Who can see what

| Role | Access |
|---|---|
| Student | Sees the consent notice and a small "Camera active" indicator. **Cannot** see the flags. |
| Teacher (in their course) | Screens B and C for their own course |
| Manager or Admin | All courses |

This uses a new permission, `quizaccess/medonexflags:viewreport`.

## 8. Privacy and storage

- **Consent** is required before the attempt can start.
- **Only flagged moments are saved**, never continuous video.
- **Automatic deletion** runs as a nightly task. Snapshots older than **90 days** (adjustable) are deleted.
- **Moodle Privacy API** support, so a student's data can be exported or deleted on request.
- **Storage estimate:** about 40 KB per snapshot × at most 100 per attempt gives about 4 MB per attempt in the worst case. A typical attempt is likely under 0.5 MB.

## 9. Behind the scenes (for developers)

| Part | Detail |
|---|---|
| Plugin type | Quiz access rule, `mod/quiz/accessrule/medonexflags` |
| Hooks used | The preflight check (consent) and the attempt-page setup (loads the JavaScript). These are the same hooks the current webcam plugin uses. |
| Browser code | An AMD JavaScript module that runs MediaPipe Face Landmarker. It works out head direction (left/right and up/down angle) from the face points. |
| Upload | A Moodle web service (AJAX) protected by sesskey. It checks attempt ownership and the per-attempt limits. |
| Database table 1 | `quizaccess_medonexflags`: per-quiz settings (enabled, sensitivity, phone detection) |
| Database table 2 | `quizaccess_medonexflags_event`: attemptid, userid, quizid, flag type, page, duration, time, reviewed, note |
| Images | Moodle File API, file area `snapshot`, one item per event |
| Scheduled task | Deletes snapshots past the retention period |

## 10. Build phases

| Phase | What | Result you can see |
|---|---|---|
| **1** | Plugin skeleton, quiz setting, consent screen | Option appears in quiz settings, and the consent box shows before the attempt |
| **2** | Browser detection and snapshot upload | Flags are saved while you take a test quiz |
| **3** | Review screens B and C, integrity rating | Teacher can see the timeline and the snapshots |
| **4** | Retention task, privacy, PDF section, phone detection | Production-ready |
| **5** | Test on local 4.5, then deploy to live Azure 5.3 | Live |

## 11. How we will test (as `nurse_alex` on a test quiz)

| Test | Expected result |
|---|---|
| Sit normally for the whole quiz | 🟢 Clear, 0–2 flags |
| Look at the side wall for 5 seconds | 1 "Looking away" snapshot |
| Glance at the keyboard for 1 second | **No** flag |
| Walk away from the desk for 10 seconds | 1 "No face" snapshot |
| A second person leans into view | "Multiple faces" snapshot, 🔴 rating |
| Cover the camera or unplug it | "Camera stopped" flag |
| Look away continuously for 2 minutes | No more than 1 snapshot every 20 seconds |
| Dim room or glasses | Record how many false alarms happen, and tune sensitivity |
| Chrome, Edge and Firefox on Windows | All work |
| Old webcam plugin on the same quiz | Check both can share the camera, or decide to turn the old one off |

## 12. Limits to be honest about

- **False alarms will happen,** for example looking down at the keyboard or thinking with eyes up. That is why there is a minimum duration, a sensitivity setting and human review.
- **It cannot see off-camera cheating,** such as earpieces or notes taped above the camera.
- **Weak laptops** may slow down slightly. Running at 3–5 checks a second keeps this small.
- **Phones and tablets:** the camera works, but this has not been tested on them in version 1.
- **AutoProctor** (already in the target stack) does all of this as a paid service. This build is the free, self-hosted alternative.

## 13. Decisions needed from you before building

1. **Thresholds:** are the defaults in section 4 OK (30°, 3 seconds, and so on)?
2. **Retention:** keep snapshots for **90 days**, or a different period?
3. **Phone detection:** include it in version 1 or leave it for version 2?
4. **Old webcam plugin:** keep it on the same quizzes, or turn it off where the new one is used?
5. **Visibility:** should students be told the number of flags after the quiz? (Proposed: no.)

---

## Jira-ready text (paste into MEDO-1589 as a sub-task)

**Title:** Webcam flag proctoring: snapshot on suspicious behaviour

**Description:**
Build a quiz access-rule plugin (`quizaccess_medonexflags`) that uses in-browser face tracking (MediaPipe, open source) to detect looking away, no face, multiple faces and camera stopped during a quiz attempt. On each flag, capture one webcam snapshot and store it with the flag type, time and question number. Provide teacher review pages: a per-quiz integrity summary with a Clear / Review / High-concern rating, and a per-attempt timeline with a snapshot gallery. No automatic grade penalty: human review only. Includes a consent screen, 90-day auto-deletion and Privacy API support.

**Acceptance criteria:**
- Option can be enabled per quiz under Extra restrictions
- Student must give consent before the attempt starts
- Looking away for 3 seconds or longer creates one flagged snapshot. A glance of under 2 seconds creates none.
- No face, multiple faces and camera stopped are each flagged
- At most 1 snapshot per flag type every 20 seconds, and at most 100 per attempt
- Teacher sees the integrity summary and the attempt timeline with enlargeable snapshots
- Snapshots are auto-deleted after the retention period
- Works on Moodle 4.5 (local) and 5.3 (live Azure) in Chrome, Edge and Firefox
