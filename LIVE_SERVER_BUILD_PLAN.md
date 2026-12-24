# Medonex LMS: fresh build plan for the live server

**Server:** `http://172.134.240.97` (Azure VM "VM-Moodle-LMS", Ubuntu 24.04, Moodle 5.3.2+, MySQL 8.4)
**Starting point (checked 2026-12-15):** a clean install with 1 admin user, no courses, no add-on plugins. Cron has never run. There is no HTTPS and no email.
**Goal:** rebuild everything we proved on the local Moodle 4.5 (`C:\Moodle`), properly and from scratch, and fix the known problems along the way.
**Status:** PLAN ONLY. Nothing has been changed on the server.
**Decided 2026-12-15: stay on Moodle 5.3 LTS.** Security support runs to Oct 2029; 4.5 ends Oct 2027. We port `local_medonex_report` to 5.3 instead of downgrading.

> **How we will work.** We do one phase at a time. Each step has a "✔ Check" that proves it worked. Before any phase that changes the server, we take an Azure snapshot so we can undo. Steps marked 🔒 need your seniors' OK, because they own the server.

---

## Decisions needed before we start

| # | Decision | Options | Suggested |
|---|---|---|---|
| D1 | **Web address** | Keep the bare IP, or use a domain such as `lms.medonex.ai` | Use a **domain**. HTTPS works properly with one, and the webcam needs HTTPS. |
| D2 | **Email sender** | Gmail app password · Microsoft 365 (IT must allow SMTP AUTH) · Azure Communication Services / SendGrid | Gmail for the pilot. Company email later. |
| D3 | **How candidates get accounts** | Self-register by email · Admin uploads a CSV · Later from the Medonex platform | Self-register for the pilot, as on local |
| D4 | **Site timezone** | America/New_York (current) · other | Keep New York. The candidates are in the US. |
| D5 | **Clinical exam size** | 14 fixed questions (as on local) · random 25 from 110 (HSH style) | Random 25 |
| D6 | **Keep "Simple Prompt Engineering" course?** | Keep · drop | Keep as a short practice exam |
| D7 | **Where to test our own plugin first** | On this server, since it's empty, with a snapshot for undo · a separate test server | On this server, before any real candidate is invited |
| D8 | **Who types the server commands** | You (with my guidance) · seniors | You, after seniors approve each phase |

---

## Phase 0: Safety and access (½ day) 🔒

1. Take an **Azure snapshot** of the VM disk (Azure Portal → VM → Disks → Create snapshot). This is our "undo" button.
   ✔ Check: the snapshot shows in the portal.
2. **Change the passwords** that were shared in chat: `moodle_admin`, MySQL `root`, MySQL `moodleuser`. After changing `moodleuser`, update `config.php` to match. Keep all of them in a password manager.
   ✔ Check: the site still loads and you can log in.
3. Agree with seniors on **who may change what**: the server, Moodle settings, and the Azure network rules.
4. Take a **copy of the server** to your laptop (code, data, database), following Part 3 of the earlier guide.

---

## Phase 1: Server foundation (1–2 days) 🔒

| Step | What and why | ✔ Check |
|---|---|---|
| 1.1 | **OS updates**: `sudo apt update && sudo apt upgrade`. Do **not** upgrade to Ubuntu 26.04. | No pending updates in the login banner |
| 1.2 | **Composer packages**: there's no `vendor` folder, so run `composer install --no-dev --classmap-authoritative` in `/var/www/moodle` | Admin → Server → Environment: the composer warning is gone |
| 1.3 | **Apache router**: add Moodle 5's router line (e.g. `FallbackResource /r.php`) to `/etc/apache2/sites-available/moodle.conf`, then `sudo systemctl reload apache2` | Reports → System status: "Router configuration" OK |
| 1.4 | **Private folders**: find out why `/behat/` shows as public, and block it in Apache | Reports → Security checks: "public/private paths" OK |
| 1.5 | **HTTPS**: point the domain (D1) at the server, open port 443 in Azure, run `certbot --apache`, change `wwwroot` to `https://…` | Padlock in the browser; "Secure cookies" check OK |
| 1.6 | **Folder permissions**: change `directorypermissions` from `0777` to `02770`; `www-data` owns `/var/moodledata` | Moodle can still upload files |
| 1.7 | **Cron** (Moodle's background worker), run every minute as `www-data`: `* * * * * /usr/bin/php /var/www/moodle/admin/cli/cron.php >/dev/null` | System status: "Cron running" OK; the old ad hoc tasks clear |
| 1.8 | **PHP limits**: `max_input_vars = 5000`, `upload_max_filesize` and `post_max_size` = 100M, `memory_limit = 512M`, OPcache on | Environment page all green |
| 1.9 | **Azure firewall**: port 22 only from the office/your IP; 80 and 443 open; **3306 (MySQL) closed** | Port scan shows only 22/80/443 |
| 1.10 | **Nightly backups**: cron job that runs `mysqldump` plus a `moodledata` tarball, keeps 7 days, and a weekly Azure snapshot. Also set MySQL binlog expiry to 7 days. | A backup file appears the next morning |

---

## Phase 2: Site-wide Moodle settings (½ day)

All of these are in **Site administration**. They're web clicks, not commands.

| Area | Setting | Value |
|---|---|---|
| General → Site home | Full name / short name | "Medonex Clinical Assessment Portal" / "Medonex LMS" |
| Appearance → Logos, Boost theme | Logo, brand colour | Medonex logo and colour |
| General → Location | Timezone, country | D4, United States |
| Server → Email → Outgoing mail | SMTP host, user, password, no-reply address | From D2. The no-reply address **must match** the sending account (this was a bug on local). |
| | Test outgoing mail | ✔ The test email arrives |
| Plugins → Authentication | Self-registration = "Email-based self-registration" | If D3 = self-register |
| Security → Site security | Account lockout threshold = 10 | Fixes a local finding |
| Users → User profile fields | Add **Discipline**, **Specialty**, **License number**, **License state** | Needed for certificates and reports (HSH parity) |
| Users → Permissions → Define roles | New role **"Medonex reviewer"** (sees all results, can't edit courses) | For recruiters |
| General → Registration | Register the site, turn on update checks | Clears the security notice |

---

## Phase 3: Plugins (1–2 days) 🔒

We install them in this order, one at a time. After each one, run `sudo -u www-data php admin/cli/upgrade.php` and check Notifications.

| # | Plugin | Why | Version |
|---|---|---|---|
| 3.1 | **Custom certificate** (`mod_customcert`) | PDF certificates with name, date, 1-year expiry and a code (MEDO-1586) | 5.3.x (officially supports Moodle 5.3) |
| 3.2 | **Proctoring for Moodle** (`quizaccess_proctoring`) | Webcam snapshots during the exam. **Needs HTTPS.** | Latest. The directory lists Moodle 3.7–5.x; confirm 5.3 on the download page. |
| 3.3 | **Kopere Dashboard** (`local_kopere_dashboard`) | Admin dashboard, required by Kopere Proctoring | Latest (lists up to Moodle 5.x) |
| 3.4 | **Kopere Proctoring** (`local_kopere_proctoring`) | Focus, fullscreen and copy/paste rules, integrity declaration | Latest (lists up to Moodle 5.x) |
| 3.5 | **Medonex competency report** (`local_medonex_report`, our own code) | Scores by skill and level, proficiency bands, candidate and admin PDFs | Port to 5.3 first (see below) |

**Not installing:** Adminer (a security risk on a public server). Safe Exam Browser (abandoned; it's part of core and simply stays unused).

**Porting our plugin to 5.3 (3.5):** Moodle 5 moved question banks into their own "Question bank" activity. Our code reads question categories and custom question fields, so:
1. Raise `requires` to Moodle 5.3 (`2026100500`).
2. Test the grading engine on a real 5.3 attempt.
3. Test the PDFs, the "My results" page and the ZIP download.
4. Commit to git and copy to the server.
✔ Check: a test attempt produces correct skill, level and overall results and both PDFs.

---

## Phase 4: Question banks (1 day)

Plan: **one hidden course, "Medonex Question Library"**, that holds the shared question banks. Every exam pulls from it, so each question exists **once**. This fixes the duplicate-bank problem from local.

1. **Custom question fields** first (Site admin → Plugins → Question bank → Question custom fields): **Skill area**, **Proficiency level**, **Standard reference**. Our report needs these.
2. **Clinical bank** (question bank activity "Clinical & Compliance"):
   - Import `medonex_master_question_bank.txt` (GIFT, 14 questions, 5 categories)
   - Import `question_labels/clinical_questions_v1.xml` (96 labelled clinical questions)
   - Apply the labels with `question_labels/import_clinical_and_labels.php`, updated for 5.3
   - ✔ Check: 110 questions, every one with skill, level and reference filled
3. **Prompt Engineering bank** (a separate bank; the content stays **generic**, with no Medonex or Moodle mentions):
   - Import `prompt_engineering_450_question_bank.txt` **once**: 6 categories × 75 = 450
   - ✔ Check: exactly 450, no duplicates

---

## Phase 5: Courses, exams and certificates (1–2 days)

Category **"Clinical Assessments"**:

**Course A: MEDONEX-MASTER, "Medonex Master Clinical & Compliance Assessment"**
- Enrolment: manual (a recruiter assigns candidates), plus self-enrolment with an enrolment key if wanted
- Section 1: Welcome page with instructions, camera and fullscreen tips, and an integrity statement
- Exam: **"Clinical & Compliance Assessment"**
  - Questions: random per D5, spread across the 5 categories
  - Time: 30 min, auto-submit; 1 attempt; pass 80%; max grade 100; shuffle answers
  - Review: show the score only, no correct answers. Answers in candidate PDFs are already hidden.
  - Proctoring: webcam on, plus Kopere (integrity declaration, focus limit 3, fullscreen limit 2, block copy/paste)
- Certificate (`customcert`): unlocked after passing. Shows name, license #, exam, score band, date, expiry (+1 year) and a verification code.
- **Not rebuilt:** the old "SEB Lockdown" quiz (abandoned approach)

Category **"Training"** (generic content):

**Course B: PROMPT-ENG, "Prompt Engineering Master Assessment"**
- Self-enrolment on, **guest access off** (local had guest open)
- Study guide (HTML page), with completion = viewed
- Exam: 40 random questions (7 + 7 + 7 + 7 + 6 + 6 across the 6 categories); 40 min (confirm 40 or 45); 1 attempt; pass 80%; webcam + Kopere
- **Locked until the study guide is viewed.** Local never applied this.
- Certificate on pass

**Course C: simple_prompt, "Simple Prompt Engineering"** (practice, if D6 = keep)
- 10 random questions, 20 min, 2 attempts, Kopere only

---

## Phase 6: Users and roles (½ day)

- **Fresh start:** old local test users and attempts are **not** copied.
- Create test accounts: `test.candidate1`, `test.candidate2` (students), `test.recruiter` (Medonex reviewer).
- Real candidates: self-register (D3) or CSV upload (Site admin → Users → Upload users).
- Optional: cohorts per client or discipline, for easy bulk enrolment.

---

## Phase 7: End-to-end testing (1 day)

Run this checklist as `test.candidate1`, on **Chrome, Edge and a phone**:

| # | Test | Expected |
|---|---|---|
| 1 | Sign up | Confirmation email arrives; the link works |
| 2 | Log in, enrol in PROMPT-ENG | Course opens |
| 3 | Try the exam before reading the guide | Locked, with a message |
| 4 | Open the guide, then the exam | Camera prompt, Kopere integrity declaration, fullscreen |
| 5 | Switch tabs 4 times | Kopere blocks the attempt; the admin can unlock it |
| 6 | Finish the exam | Auto-submitted at time-out; score shown |
| 7 | Admin: Reports → Medonex results | Attempt listed with bands; Recalculate works |
| 8 | Candidate and admin PDFs | Candidate PDF has no answers; admin PDF has everything plus the proctoring summary |
| 9 | Certificate | Downloads only after a pass; expiry is +1 year |
| 10 | Webcam images | Visible to the admin only, **not** without login (a local security finding) |
| 11 | Background jobs | Grade emails and notifications arrive, via cron |
| 12 | Restore test | A backup restores on a copy (prove the backups work) |

---

## Phase 8: Go-live (½ day)

1. Delete test attempts, or keep them in a hidden "QA" course.
2. Run the Security checks and System status reports: everything green.
3. Final Azure snapshot, labelled "go-live baseline".
4. Write a one-page admin runbook: daily checks, how to unlock a Kopere block, how to download reports, how to restore.
5. Update Jira (MEDO-1579 children) and send a short note to stakeholders.

---

## Phase 9: Retire the local site and mirror the server on the laptop (1 day)

Decided 2026-12-16: once everything from the local site has been rebuilt on the server, the **server becomes the one true copy**. The old local site (`C:\Moodle`, Moodle 4.5) is set aside, and a fresh local copy **of the server** is kept on the laptop for testing and development.

1. **Before retiring local**, make sure nothing is still needed from it:
   - question files and labels
   - the Prompt Engineering bank
   - the study-guide HTML
   - our plugin code
   - Kopere and quiz settings
   - sample reports
   - docs
2. **Archive the local site** (don't delete it). Stop it, zip `C:\Moodle`, and store the zip plus the `database_backup` dumps somewhere private. They contain real candidate data.
3. **Copy of the server on the laptop.** Use **WSL2 Ubuntu 24.04**, which is free, built into Windows 11, and the same as the server: Apache, PHP 8.3, MySQL 8.4. XAMPP can't run Moodle 5.3, because its PHP and MariaDB are too old.
   - Restore the server's code, `moodledata` and database dump (Part 3 of the copy guide)
   - Change `wwwroot` to `http://localhost`
   - Add `$CFG->noemailever = true;` so the copy never emails real candidates
4. **Refresh the copy** whenever needed by repeating the server copy steps.
5. Later, with the teammate: code moves only laptop → GitHub → server, never edited directly on the server.

---

## Rough timeline

| Phase | Effort |
|---|---|
| 0 Safety | ½ day |
| 1 Server foundation | 1–2 days |
| 2 Site settings | ½ day |
| 3 Plugins + port | 1–2 days |
| 4 Question banks | 1 day |
| 5 Courses and exams | 1–2 days |
| 6 Users | ½ day |
| 7 Testing | 1 day |
| 8 Go-live | ½ day |
| **Total** | **about 7–10 working days** |

---

## Jira-ready summary (paste into a new story under MEDO-1579)

**Title:** Build Medonex assessment LMS on Azure Moodle 5.3 server (172.134.240.97)

**Description:** The Azure VM has a clean Moodle 5.3.2+ install with no content. Rebuild the assessment platform proven on the local Moodle 4.5 MVP:
- harden the server (HTTPS, cron, email, backups, firewall)
- install the proctoring, certificate and Medonex report plugins
- import the clinical (110) and prompt-engineering (450) question banks once, into shared banks
- create 3 courses with timed, proctored exams and certificates
- run an end-to-end QA checklist before inviting candidates

**Acceptance criteria:**
- Security checks and System status are all OK; the site is on HTTPS; cron runs every minute; nightly backups exist
- A test candidate can self-register, take a proctored exam, and get a score, a competency PDF and a certificate
- The admin can see Medonex results, proctoring evidence and download reports
- No duplicate question banks; prompt-engineering content is generic
