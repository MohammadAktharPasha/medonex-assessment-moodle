# Medonex Moodle: full analysis of the installation

Analysed on 2026-12-08. I only read files and ran SELECT queries; nothing was changed.

---

## 1. What this folder is

| Item | Detail |
|---|---|
| Package | "Moodle for Windows" bundle (XAMPP: Apache + MariaDB + PHP), started with `Start Moodle.exe` and stopped with `Stop Moodle.exe` |
| Moodle version | **4.5.16+ (Build 20261124)**, branch 405, version 2024100716.02 |
| Code | `server/moodle` (about 29k core files, extracted 2026-11-25) |
| Data | `server/moodledata` (63 MB): file store, cache, sessions, and `kopere_dashboard-backups/` (empty) |
| Database | MariaDB database `moodle`, prefix `mdl_`, 515 tables (49 MB) |
| Status | Apache, MariaDB and 2 cloudflared processes are **running now** |
| Site name | "Medonex Clinical Assessment Portal" (shortname "Medonex LMS") |
| Theme / language / timezone | Boost / en / Australia/Perth |

### Files in the root folder (`C:\Moodle`)

| File | Purpose |
|---|---|
| `Start Public Tunnel.bat`, `start_tunnel.py` | Publish `http://localhost:80` on the internet through a **Cloudflare quick tunnel** (`*.trycloudflare.com`) |
| `tunnel_out.log` / `tunnel.log` | Tunnel output (last shutdown 2026-12-08 06:35 UTC; the processes are running again) |
| `check_seb_settings.php` | CLI script that prints the Safe Exam Browser settings for each quiz |
| `inspect_seb_xml.php` | CLI script that exports quiz 2's SEB config, producing `generated_quiz.seb` |
| `generated_quiz.seb` | SEB config file: start URL `http://localhost/mod/quiz/view.php?id=3`, hashed quit password, taskbar, clock and reload shown, camera, microphone and WLAN off |
| `medonex_clinical_questions.txt` | Early GIFT question set (clinical) |
| `medonex_master_question_bank.txt` | GIFT bank with 14 questions in 5 categories (Telemetry and Cardiac, Pharmacology, Med-Surg and Emergency, HIPAA, OSHA) |
| `prompt_engineering_450_question_bank.txt` | GIFT bank with 450 questions (Basic, Intermediate and Advanced; 6 categories of 75) |
| `Prompt_Engineering_Study_Notes.html` | Study guide; uploaded as a Resource in the PROMPT-ENG course |

`config.php` has been customised:
- `wwwroot` is built from the HTTP `Host` header, and HTTPS is detected through `X-Forwarded-Proto` and `CF-Visitor`. This is what lets the Cloudflare tunnel work.
- The database login is `root` with an **empty password**.

---

## 2. Installed features

### 2.1 Non-core plugins

| Plugin | Version | What it does |
|---|---|---|
| **quizaccess_proctoring** (Brain Station 23) | 1.6.11 | **Webcam proctoring:**<ul><li>Asks for camera permission before the attempt</li><li>Takes a webcam photo every **30 s** (230 px wide)</li><li>Detects faces in the browser with face-api.js</li><li>Stores the images in Moodle files, area `picture` / `face_image`</li><li>Teacher report pages: `report.php`, `proctoringsummary.php`, image analysis, bulk delete</li><li>Face matching with an external BS API is **turned off** (`fcmethod=None`, no API key)</li></ul> |
| **local_kopere_proctoring** (Eduardo Kraus) | 4.1.2 | **Behaviour proctoring (no webcam), using policy subplugins:**<ul><li>**contract:** integrity declaration with IP, user agent and geolocation; PDF plus a public verification page</li><li>**focus:** tab/window blur, limit 3</li><li>**fullscreen:** leaving fullscreen, limit 2</li><li>**copy:** copy, paste and right-click</li><li>**securitysignals:** detects tampering with the browser's JavaScript</li><li>**notifications:** currently off</li></ul>When a limit is exceeded the attempt is **blocked** until a teacher unlocks it (`blocked-attempts.php`). Enabled on quizzes with cmid 6 and 8. |
| **local_kopere_dashboard** (Eduardo Kraus) | 3.1.8 | Admin/BI dashboard. Subplugins:<ul><li>attest: certificate PDFs with a QR code</li><li>backup: full SQL dump plus moodledata</li><li>benchmark</li><li>contracts: course terms acceptance</li><li>courses</li><li>pages: public CMS</li><li>reportcard</li><li>requests: support tickets</li><li>userimport: CSV</li><li>users</li><li>audit log</li></ul> |
| **local_adminer** | 4.8.2 | Adminer database GUI inside Moodle (Site admin → Server → Adminer). It logs in automatically as DB `root`. |

No core files were modified: all core files have the 2026-11-25 install timestamp. The two `MDL-89384-*.yml` files in the moodle root are harmless upstream release notes.

### 2.2 Core features in use

| Feature | How it is used |
|---|---|
| Quiz | Timed quizzes, 1 question per page, free navigation, shuffled answers |
| Safe Exam Browser | Quiz access rule `quizaccess_seb`, used on quiz 2 |
| Question bank | GIFT imports, multichoice only |
| Enrolment | Manual and self enrolment |
| Email-based self-registration | `registerauth=email`; SMTP through Gmail on port 587 |
| Other | Gradebook, completion, analytics and blogs are enabled; web services are disabled; `forcelogin` is off |

---

## 3. Database: what is in it

### 3.1 Users (6)

| id | username | Name | Auth | Last access | Role |
|---|---|---|---|---|---|
| 1 | guest | Guest user | manual | never | (none) |
| 2 | admin | Admin Medonex | manual | 2026-12-08 | Site admin; editing teacher in all 3 courses |
| 3 | nurse_alex | Alex Smith, RN | manual | 2026-12-08 | Student in MEDONEX-MASTER and PROMPT-ENG |
| 4 | chatlarohith03 | Rohith Chatla | email (self-registered) | 2026-12-07 | Not enrolled anywhere |
| 5 | bhanu.b@optevus.com | Bhanu Varshitha Boyini | email | 2026-12-07 | Student in PROMPT-ENG (self) |
| 6 | surender | Surender Gadhiraju | email | 2026-12-07 | Student in simple_prompt (self) |

### 3.2 Courses (category "Category 1")

| id | Shortname | Full name | Activities |
|---|---|---|---|
| 2 | MEDONEX-MASTER | Medonex Master Clinical & Compliance Assessment | Announcements; Quiz 1; Quiz 2 |
| 3 | PROMPT-ENG | Prompt Engineering Master Assessment | Announcements; Study Guide resource (HTML); Quiz 3 |
| 4 | simple_prompt | Simple Prompt Engineering | Announcements; Quiz 4 (section "Assesment") |

Enrolment methods:
- **Course 2:** manual only.
- **Course 3:** manual, guest, and 3 self-enrolment instances, **all enabled**, so guest access is open.
- **Course 4:** manual and one self-enrolment instance enabled.

### 3.3 Quizzes

| Quiz | Course | Questions | Time | Attempts | Security |
|---|---|---|---|---|---|
| 1. Medonex Master Clinical & Compliance (Timed) | 2 | 14 | 30 min | 1 | Pop-up secure window |
| 2. Medonex Proctored Clinical Competency Exam (SEB Lockdown) | 2 | 14 | 30 min | unlimited | **SEB required** and **webcam proctoring** |
| 3. Prompt Engineering Master Assessment (Timed) | 3 | 40 (random, shuffled) | 40 min | 1 | **Webcam proctoring** and **Kopere behaviour proctoring** |
| 4. Simple Prompt Engineering Exam | 4 | 10 | 20 min | 2 | **Kopere behaviour proctoring** |

None of the quizzes has open/close dates, a password or feedback text.

### 3.4 Question bank (1,363 questions, all multichoice)

| Course | Category set | Questions |
|---|---|---|
| MEDONEX-MASTER | "Master Question Bank" in 5 categories (4+3+3+2+2) | 14 |
| PROMPT-ENG | "Prompt Engineering Master Bank" in 6 categories of 75 | 450 |
| PROMPT-ENG | "Prompt Engineering Question Bank" in 6 categories of 75 | 450 (**a duplicate import of the same bank**) |
| simple_prompt | "Prompt Engineering Question Bank" in 6 categories | 449 (one question missing from category 1) |

Answer options total 5,314, about 4 per question.

### 3.5 Attempts and grades

| Attempt | Quiz | User | State | Raw score | Date |
|---|---|---|---|---|---|
| 2 | 1 | nurse_alex | finished | 3 / 14 (grade 21.43/100) | 2026-11-26 |
| 5 | 2 | admin | finished | 2 / 14 | 2026-11-27 |
| 6 | 1 | admin | **in progress (abandoned)** | none | 2026-12-07 |
| 8 | 4 | surender | finished | 10 / 10 (grade 10/10) | 2026-12-07 |
| 10 | 3 | nurse_alex | finished | 4 / 40 (grade 10/100) | 2026-12-08 |

Attempts 1, 3, 4, 7 and 9 were deleted. Kopere logs still mention attempt 9.

### 3.6 Proctoring data

| Table | Rows | Contents |
|---|---|---|
| `quizaccess_proctoring` | 2 | Webcam proctoring turned on for quizzes 2 and 3 |
| `quizaccess_proctoring_logs` | 40 | Webcam snapshots: admin (quiz 2/3) 18; nurse_alex (quiz 3) 22 |
| `quizaccess_proctoring_face_images` | 18 | Face crops (base64) |
| Moodle file store (`quizaccess_proctoring`) | 18 PNGs | Webcam images, about 55 to 70 KB each |
| `quizaccess_proctoring_user_images` | 0 | No reference photos uploaded |
| `local_kopere_proctoring_log` | 18 | Attempt views, `focus_blur` and `fullscreen_exit` events |
| `local_kopere_proctoring_att` | 1 | nurse_alex, attempt 10: focus 4×, fullscreen 1×; **blocked (focus)**, then access granted again; contract accepted |
| `local_kopere_proctoring_unlock` | 0 | No unlock events |
| `koperedashboard_*` (contracts, attest, requests) | 0 | Not used yet |

### 3.7 Activity and logs

- **3,582 log entries** from 2026-11-26 to 2026-12-08. Most are question imports (1,364), config changes (1,306), course views (215) and quiz views.
- **36 `quizaccess_seb` "access prevented" events**: people tried to open quiz 2 without SEB.
- **18 failed logins.** Several are from bhanu.b, nurse_alex and admin on 2026-12-07.
- Source addresses: almost all traffic is `::1` (localhost or the Cloudflare tunnel); 27 hits came from LAN IP 192.168.137.79.
- Account lockout is **off** (`lockoutthreshold=0`).

---

## 4. Risks and issues (by priority)

1. **The database is reachable as `root` with an empty password, and Adminer is installed.** Any admin session gets full SQL access to every database.
2. **Webcam and face images can be downloaded without logging in.** `quizaccess_proctoring` `lib.php:47`, its pluginfile callback, has no login or capability check. This is serious for clinical and compliance candidates.
3. **The site is exposed to the internet through the Cloudflare quick tunnel**, together with:
   - `forcelogin` off
   - open email self-registration
   - guest access on PROMPT-ENG
   - no account lockout
4. **`wwwroot` is taken from the Host header.** This allows host-header poisoning, for example of password-reset links.
5. **kopere_dashboard has risky parts:**
   - The backup subplugin can dump the whole database and moodledata.
   - Public CMS pages allow stored XSS.
   - `managepermissions` is effectively admin-equivalent.
   - The contracts page has an open redirect.
6. **The SEB quit password is stored in plain text** in `quizaccess_seb_quizsettings`, and `generated_quiz.seb` points at `localhost`, so it would not work for remote candidates.
7. **Kopere behaviour proctoring is enforced only in the browser**, so it can be bypassed.
8. **Data hygiene:**
   - The 450-question bank was imported twice into PROMPT-ENG.
   - Admin test attempts are mixed in with real data.
   - One attempt was abandoned while in progress.
   - The `noreplyaddress` is a personal address.

---

## 5. Short summary

This is a **local, portable Moodle 4.5 exam portal for Medonex**, exposed through a Cloudflare tunnel. It has:
- **3 assessment courses** and **4 timed quizzes**
- **1,363 multichoice questions** covering clinical/compliance nursing and prompt engineering
- **3 exam-security layers:** Safe Exam Browser lockdown, webcam snapshot proctoring, and browser-behaviour proctoring with integrity contracts
- A Kopere admin dashboard and Adminer for administration

Real usage so far:
- **2 learners** have finished exams (nurse_alex twice, surender once).
- bhanu.b is enrolled but has no attempts.
- Admin made test attempts.
- There are 58 webcam proctoring records (40 snapshot logs and 18 face crops) and 18 behaviour-log events.
