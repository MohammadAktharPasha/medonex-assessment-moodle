# Medonex Assessment LMS: Project Knowledge Base

> **Purpose.** This is the reference context for all future development and QA work on the Medonex assessment / LMS initiative.
>
> **Sources:**
> - The full Google Antigravity conversation (ID `8c8b8a43-4276-4f7c-925e-563d06ac81db`, 910 steps, 2026-11-16 → 2026-12-08), exported to `C:\Users\Akthar Pasha\OneDrive - Softpath System LLC\Desktop\transfer\`
> - The artifacts generated in that conversation
> - A direct inspection of the live Moodle install at `C:\Moodle` on 2026-12-08
>
> **Step references.** `[Sxxx]` points to step numbers in that conversation. To see full detail, search `FULL_CHAT_EXPORT_FOR_CLAUDE.md` for `[Step xxx]` (it covers steps up to ~885), or use `transcript_full.jsonl` (all 910 steps).
>
> **Credentials.** Credentials shared in that chat are **redacted here** (see §12).
>
> **Companion document.** [Moodle_Analysis_Report.md](Moodle_Analysis_Report.md) is the technical audit of the current Moodle install: plugins, tables, data and security findings.

---

## 0. One-paragraph summary

The user works on **Medonex.AI**, a US healthcare-staffing recruitment platform. Medonex is built by **Optevus** and the user works at Softpath. The project lives in Jira under **MEDO** on the site `team-1624554005365.atlassian.net`.

The epic **MEDO-1579** asks for pre-hire clinical assessments, skills checklists and a compliance packet. These must match **Relias Prophecy** and **MedTrainer** without paying their license fees.

Over three weeks the work moved through four phases:
1. **Analysis and showcase websites.** Flask demo sites, ticket analysis, a MedTrainer gap analysis, and a Swagger review.
2. **A working local Moodle 4.5 assessment engine at `C:\Moodle`.** Master clinical question bank, timed quizzes, a test candidate, Jira reports.
3. **Proctoring.** Safe Exam Browser was tried and **abandoned**, then replaced by browser-only proctoring: `quizaccess_proctoring` webcam snapshots plus **Kopere Proctoring** behaviour monitoring.
4. **Target architecture and a new course.** An enterprise "Medonex LMS" architecture: Moodle + AutoProctor + Persona + Entra ID + Azure + .NET 8, with a 12-slide PPT. Also a generic **Prompt Engineering** course: 450-question bank, study notes, a 40-question randomized exam.

Today it runs locally and is exposed to the internet via a Cloudflare quick tunnel. Real candidates have self-registered and taken tests.

---

## 1. Business context

### 1.1 The problem
Recruiters are offshore in India and place US candidates. Healthcare is the main vertical, alongside IT and non-IT roles.
- **Hospitals and VMS/MSPs reject submittals that lack three things:** an exam score, a 1–4 skills checklist, and compliance certificates. Examples of VMS/MSPs: Fieldglass, Beeline, ShiftWise, AMN.
- **Vendor cost:**
  - Relias Prophecy: **$25–35 per test** (quoted as $15–25 elsewhere).
  - MedTrainer: **$300–600 per nurse per year**.
  - Commercial proctoring (Proctorio, TestGorilla): **$5–15 per test**.
  - At 200 nurses this is **$60K–$120K+ per year**. At 500 nurses it is about **$162.5K per year** [S229].
- **Cheating and proxy test-takers** in remote assessments.

### 1.2 Strategic direction (as decided in the chat)
- **"90/10 hybrid"** [S229, S313]:
  - About 90% in-house: Moodle exams, compliance courses, certificates.
  - About 10% escape hatch (MEDO-1591): import external Prophecy or MedTrainer certificates and hospital SCORM packages.
  - AHA BLS/ACLS cards can never be issued in-house; the nurse uploads their eCard.
  - About 10% of contracts (e.g. some HCA or Kaiser facilities) mandate Prophecy.
- **Client acceptance** [S332]: Moodle-issued certificates are acceptable for statutory training (HIPAA/OSHA/Fire). Neither The Joint Commission (TJC) nor OSHA mandates a brand. A certificate must show:
  - legal name and license #
  - completion and expiry dates
  - a score of at least 80%
  - the regulatory citation, e.g. 29 CFR 1910.1030
  - a serial number or QR code
- **MedTrainer course content cannot be imported** (no SCORM export, copyright). Completion certificates *can* be imported via MEDO-1591 [S334].
- **Moodle ships no clinical content** [S328]. Content comes from:
  - HHS/OSHA/CDC material
  - AI-generated GIFT banks with SME review
  - hospital SCORM packages
  - external certificates
- **Mandate from Ravi Chander: "Port, Don't Build" (MEDO-1628).** Reuse the Optevus assessment engine instead of writing a new one (details in §6.3).

### 1.3 People

| Person | Role / tickets |
|---|---|
| **Akthar Pasha** (the user) | Developer and Moodle admin. GitHub account `MohammadAktharPasha`. Says they are new to the domain and wants simple, step-by-step explanations. |
| **Ravi Chander** | Reporter of MEDO-1579/1592/1597. Author of the MedTrainer gap analysis (2026-11-17). Re-triaged priorities. Set the "Port, Don't Build" rule. |
| **Surender Varma Gadhiraju** | Assignee of MEDO-1579, 1584, 1586, 1590, 1591, 1597. Has a Moodle account `surender` and scored 10/10 on the Simple PE exam. |
| Sushma Katha | MEDO-1592 |
| Thirupathamma | MEDO-1580 |
| Sai Teja Sanugoju | MEDO-1581, 1583 |
| Chikkala Prem Meher | MEDO-1582 |
| Madhu Varre | MEDO-1585 |
| Vennam Dilip | MEDO-1587, 1589 |
| Y Yashwanth Sai | MEDO-1588 |
| Rohith Chatla (`chatlarohith03`) | Colleague who self-registered. No attempts yet. |
| Bhanu Varshitha Boyini (`bhanu.b@optevus.com`) | Self-registered and enrolled in PROMPT-ENG. No attempts yet. |
| `nurse_alex` ("Alex Smith, RN") | Test candidate persona. |

---

## 2. Jira map

**Epic MEDO-1579**: "Assessments Module — pre-hire clinical assessments, skills checklists & compliance packet (Prophecy/MedTrainer parity)".
- Status: To Do. Priority: Medium. It was re-triaged from Highest to "roadmap epic".
- Links: MEDO-1 (MVP submission requirements), MEDO-994 (legacy Angular prototype using static JSON), MEDO-1628 (Optevus reuse).

### Child stories

| Phase | Ticket | Scope (key requirements) | Assignee |
|---|---|---|---|
| 1 | **MEDO-1580** Question Bank Service | Versioned items. MCQ, multi-select, image and video vignettes. Taxonomy: specialty, sub-domain, difficulty 1–5. Random pools, psychometrics, RBAC CRUD. | Thirupathamma |
| 1 | **MEDO-1581** Assessment Builder | Specialty templates. Default 60 s per question. Pass mark 75–80%. Retake cooldown of 24 h. Versions become immutable after the first attempt. Backend .NET 9 EF Core CQRS, frontend Angular 19. | Sai Teja |
| 1 | **MEDO-1582** Candidate Delivery | 1-click trigger. Tokenized magic link sent by SMS, WhatsApp or email. Mobile-friendly. Auto-save every 10 s. Reminders at 12 h and 24 h. | Prem Meher |
| 1 | **MEDO-1583** Scoring & Results | %, pass/fail, percentile, per-domain scores. Queues: Pending Review, On Hold, Rejected, Next Round. PDF/ZIP export. HIPAA audit (MEDO-1305). | Sai Teja |
| 2 | **MEDO-1584** AI Exam Library | 200+ exams. LLM drafts, then licensed SME approval. Top 10 specialties with 100+ items each. Quarterly review. | Surender |
| 2 | **MEDO-1585** Skills Checklists | 1–4 scale by specialty. Annual re-attestation. | Madhu Varre |
| 2 | **MEDO-1586** Compliance Modules & Certificates | HIPAA, OSHA BBP, restraints, fire safety, infection control. Serialized certificates. Expiry feeds MEDO-1302/1356. | Surender |
| 2 | **MEDO-1587** 1-Click Submission Packet | Resume + scorecard + checklist + certificates + licenses as PDF/ZIP. Pre-flight validation. Client templates (MEDO-1359). | Vennam Dilip |
| 3 | **MEDO-1588** Conversational & Voice AI Screening | Speech-to-text and LLM rubric scoring. Consent tracked in MEDO-1578. | Yashwanth Sai |
| 3 | **MEDO-1589** Proctoring & Anti-Cheat | Randomization, blur logging, flag answers faster than 2 s, optional webcam. Output is an **Integrity Trust Rating, not auto-disqualification**. | Vennam Dilip |
| 3 | **MEDO-1590** Per-Client Rules Engine | Client + specialty + department determines the required bundle. Auto-assigned. Hard or soft gating. | Surender |
| 3 | **MEDO-1591** Analytics & External Score Import | Prophecy score import, SCORM 1.2/2004, xAPI, item analysis. | Surender |

### Related tickets
- **MEDO-1592**: 3-tier access (EmployerAdmin / Employer / Employee) and SSO (Entra, ADP, UKG). Includes IDOR protection.
- **MEDO-1597**: AI Compliance Coach, a two-path RAG design. Priority Low.
- **MEDO-1593 / 1594**: Employee Center, lifecycle, bulk import.
- **MEDO-1595**: Document container.
- **MEDO-1596**: Document requests and reminder cadence.
- **MEDO-1700**: SupplierId tenant isolation.
- **MEDO-1305 / 1710**: Audit trail and reports.
- **MEDO-1756**: `[AllowAnonymous]` certificate endpoints.
- **MEDO-1766**: Done features disabled by commented-out code (the reminder job).
- **MEDO-1704 / 1725 / 1358**: Verification, background checks, OIG exclusions.
- **MEDO-1624**: Optevus verification port.
- **MEDO-183**: Notification engine.
- **MEDO-908 / 909 / 988 / 930**: Certificate upload and reminders.
- **MEDO-1302 / 1356**: Expiry alerts.
- **MEDO-1313 / 1354**: RBAC matrix.
- **Open expiry-date display bugs**: MEDO-134, 382, 546, 92.

### 2.1 MedTrainer gap analysis (Ravi Chander, 2026-11-17) [S232]
Of the 19 MedTrainer features: **0 built, 5 partial, 12 planned, 2 with no ticket** (#14 payer enrollment, #15 privileges and locations).

Three code red flags (from the Dev branches):
1. The certificate-expiry reminder job is commented out (MEDO-1766).
2. Certificate upload, delete, update and extract endpoints are `[AllowAnonymous]` (MEDO-1756).
3. There is no audit trail and no API role checks (MEDO-1305).

Recommended build order:
1. Roles, isolation, audit, and the anonymous-endpoint fix.
2. Employee Center.
3. Document containers (extend the `Certification` entity).
4. Requests and cadence (re-enable the job).
5. Verification and exclusions (check the Optevus port).
6. LMS and AI Coach last. The LMS is described as "a content problem, not code".

**Open executive decision:** serve staffing clients only (Path A), or also hospital credentialing offices (Path B)? This decides whether features #14 and #15 get built.

### 2.2 Medonex API (Swagger review) [S282]
- `Medonex.Service.Rest` v1 at `https://medonexapi-dev.optevus.com/`. Bearer JWT issued by Azure AD B2C (`medonexdev.b2clogin.com`).
- 13 controllers and 134 endpoints. Largest: Applicant 42, Job 28, Chat 25. Certificate has 4.
- **There are no endpoints for** assessments, quizzes, proctoring, employer RBAC, tenants, verification or audit.
- **High-risk endpoint:** `GET /api/v1/Applicant/{id}/full-ssn` has no RBAC and no audit.
- **Route typos** that callers must copy verbatim: `candiate-notification`, `matched-candidats`, `candidats_notes`, `job-deatil/{jobId}`.
- `CertificateVm` has 8 fields. It lacks DocumentType, State, EffectiveDate, DoesNotExpire, Comments, VersionNumber and IsArchived (needed for MEDO-1595).

### 2.3 Live candidate portal [S126, S135]
- URL: `https://candidate-medonex-dev.optevus.com/medical-jobs`. Angular, Azure AD B2C login, SignalR chat, AI resume rewrite.
- Job detail route: `/medical-job-view/:jobId/:clientId/:versionId`.
- **Reference requisition:** Novant Health RN Med-Surg/Telemetry **#26-28700**, Winston-Salem NC.
  - 24-bed unit, nurse ratio 1:5–1:6, Epic, Pyxis, SBAR.
  - Mandatory EKG test before start. NC/Compact RN license plus AHA BLS.
  - 13 weeks of 12-hour nights at $42.62–$50.37/hr.
- Secondary example: L&D RN #26-28701.

---

## 3. Chronological timeline

| Dates | Steps | What happened |
|---|---|---|
| 11-16 | S0–S57 | Analyzed the Flask prototype `…\.gemini\antigravity\lms\moodle-recruitment-app` and a pasted "free Moodle recruitment LMS" Jira description (Modules A–D, 4 anti-cheat layers, KPIs). Confirmed Windows setup is possible without Ubuntu. The user said the prototype is "only for understanding". |
| 11-17 | S58–S128 | Logged into Jira (credentials and 2FA supplied by the user). Analyzed MEDO-1592, 1597, 1579 and the 12 child stories. Built the **medonex-architecture-portal** (Flask, port 5002). Walked through the live candidate portal. Planned a green, assessments-only redesign. |
| 11-17 | S129–S224 | Mapped the Novant #26-28700 job to the exam, checklist, compliance and anti-cheat flow. Built **medonex-clinical-assessment-engine** (Flask, port 5003, 6-stage pipeline, simulator, dossier). Wrote the Jira feasibility comment (v2 excludes the website). Prepared Git/Render deploy files. Committed locally; the push was left to the user (`push.bat`). |
| 11-18 | S225–S325 | Explained how MedTrainer would fit, then pasted and explained Ravi's gap analysis. Added a **Gap & Roadmap** tab with developer playbooks to site 5003. Reviewed Swagger. Built **medonex-hybrid-workflow** (Flask, port 5004) with abbreviation tooltips. |
| 11-19/20 | S326–S389 | Answered Q&A on content, acceptance and importing. Re-explained MEDO-1579. Listed regulation sources for the chatbot. **Scanned the Optevus repo: 206+ reusable assessment files.** |
| 11-25/26 | S390–S450 | **Pivot: "leave everything, build assessment in Moodle only."** Installed Moodle 4.5 (Windows bundle) at `C:\Moodle`. Imported the master question bank (14 questions). Created the timed quiz and the test candidate `nurse_alex`. Wrote Jira report #1. |
| 11-26 | S451–S496 | Enabled JavaScript browser security, which turned out to be bypassable. Built the SEB quiz, after hitting the SEB settings lock. Installed `quizaccess_proctoring`. |
| 11-26/27 | S497–S619 | Opened LAN access with a dynamic `wwwroot`. Set up a **Cloudflare quick tunnel**. Fixed mixed content (`sslproxy`) and reset passwords after an invalid-login problem. Hit the SEB "runtime integrity compromised" error. Recovered after a reboot. |
| 11-30 | S620–S678 | Kept debugging the SEB red screen (Reset Utility failures). **Decided to abandon SEB.** Proposed web-native alternatives. Wrote Jira reports #2 (master) and #3 (SEB roadblock). |
| 12-01/02 | S679–S751 | Compared healthcare assessment vendors. **Locked the stack decision: Moodle + AutoProctor + Persona (selective) + Entra ID + Azure + .NET (instead of FastAPI).** Audited the Medonex and Medonex-UI repos. Produced the enterprise architecture document, a 12-slide PPT and a presenter script. |
| 12-07 | S752–S861 | Built the **Prompt Engineering course**: a generic 450-question GIFT bank (rebuilt after the user objected to Medonex/Moodle-specific questions), study notes, a 40-question random quiz, self-registration and a new tunnel URL. SMTP via Office 365 failed (tenant blocks SMTP AUTH). Fixed an empty-category random slot in the user-built "Simple Prompt Engineering" quiz. |
| 12-08 | S862–S910 | The user installed **Kopere Dashboard + Kopere Proctoring** and tested as `nurse_alex`. Wrote a short stakeholder update. Exported the whole chat to `Desktop\transfer`. |

---

## 4. Questions & answers (consolidated)

**Setup and platform**
- *Can we set up without Ubuntu?* Yes. Use the official Moodle Windows package (XAMPP-based) or plain XAMPP. In php.ini enable intl, soap, zip, sodium, gd and curl, and set `max_input_vars=5000` [S55].
- *What is the "site not https" warning on the environment page?* It is informational only, and safe to ignore on localhost [S408].
- *How do I get back in after a reboot?* Run `Start Moodle.exe`, then `Start Public Tunnel.bat`, then open `http://localhost/`. The data persists. The LAN IP and the tunnel URL will change [S617].
- *Do I get a new public link every time?* Yes, with a quick tunnel. For a permanent URL, use a Cloudflare **Named Tunnel** on an owned domain, an ngrok static domain, or a $5–10/month cloud VM [S619]. **None of these has been implemented.**
- *How do I share a link with candidates on another network?* Use the tunnel URL plus a path:
  - `/course/view.php?id=3` (recommended)
  - `/mod/quiz/view.php?id=6`
  - `/mod/resource/view.php?id=5`

  Candidates self-register, confirm by email, self-enrol, read the notes, then take the quiz [S786, S831].

**Content and acceptance.** Answers are in §1.2: Moodle has no built-in content, MedTrainer has 1,000+ courses but only partial EKG coverage, clients accept these certificates, and MedTrainer modules cannot be imported.

**Regulation sources for the AI chatbot (MEDO-1597/1588)** [S359]:
- **Nursing licensure:** NCSBN eNLC (41+ compact states), Nursys, state Boards of Nursing.
- **Federal:** HHS OCR HIPAA (45 CFR 160/164), OSHA (29 CFR 1910.1030, 1910.1200, 1910.134), CMS Conditions of Participation, OIG LEIE, SAM.gov.
- **Accreditation:** The Joint Commission (TJC), DNV.
- **Client-specific:** hospital credentialing guides delivered through the VMS.

Proposed RAG design: PDFs stored in `/knowledge_base/`, indexed with ChromaDB or pgvector, and every answer must cite its source.

**Proctoring**
- *Why couldn't I set SEB to "Yes"?* Moodle locks the SEB settings once a quiz has attempts (`settings_provider::is_seb_settings_locked()` returns `quiz_has_attempts()`). Create a new quiz instead [S488].
- *Is a missing camera the cause of the SEB error?* No. A camera is needed only for webcam proctoring [S595].
- *Will every candidate get different questions?* Yes. There are three layers [S821]:
  1. Random slots pick 6–7 questions from each 75-question category, least-used first, with no repeats within one attempt.
  2. Quiz-level shuffle changes the question order.
  3. "Shuffle within questions" changes the option order.

**Vendors and architecture** [S692, S703]
- Is there a healthcare equivalent of HackerRank? The options considered:

| Vendor | Notes |
|---|---|
| MedTrainer | Compliance LMS with an API. No proctoring. |
| Relias Prophecy | Hospital standard. Enterprise-only API. No proctoring. |
| HealthStream | — |
| **Mercer Mettl** | Already integrated in Optevus as provider 3. Best API and proctoring. Content would have to be uploaded. |
| TestGorilla | Ships a HIPAA test. |
| eSkill | — |

- **AutoProctor:**
  - Pros: has a Moodle plugin; zero install on Chrome/Edge; SOC 2 Type 2; roughly $0.10–0.18 per attempt.
  - Risks: it requires sharing the "Entire Screen", which breaks on mobile; the AI produces false positives; a HIPAA BAA (business associate agreement) is not confirmed.
  - Backups: **Integrity Advocate** (works on mobile, SOC 2 II), SMOWL, or the self-hosted `quizaccess_proctoring`.
- **Persona** is the strongest identity-verification option: SOC 2 II and HIPAA, about $250/month on an annual contract. **Stripe Identity is excluded** because its terms prohibit HIPAA use.
- **Entra:** use workforce Entra ID for staff and **Entra External ID** (the successor to B2C) for candidates. This split was suggested; the user kept "Entra ID" as one line item.
- **Swap FastAPI for .NET**, because Medonex and Optevus are both C#. Python is used only for an AI/RAG microservice.

---

## 5. Bugs encountered and their resolutions

| # | Symptom | Root cause | Resolution | Status |
|---|---|---|---|---|
| 1 | SEB "Require SEB" dropdown greyed out on quiz 1 [S463] | The quiz already had attempts, so Moodle locks the SEB settings | Created a new quiz 2, "Medonex Proctored Clinical Competency Exam (SEB Lockdown)", before anyone attempted it | Worked around |
| 2 | JavaScript "secure window" did not block right-click, copy or the Edge Copilot menu [S461] | Admin preview is exempt, and JavaScript locks can be bypassed in any case | None. Used as the reason to try SEB | Accepted limitation |
| 3 | Example tunnel URL did not load [S510] | The assistant gave a made-up URL before any tunnel existed | Installed cloudflared 2026.11.2 with winget. Wrote `start_tunnel.py` and `Start Public Tunnel.bat` | Fixed |
| 4 | Unstyled pages when opened through the tunnel [S549] | Cloudflare terminates TLS, so Moodle built `http://` asset URLs on an https page (mixed content) | Changed `config.php` to detect `X-Forwarded-Proto` / `CF-Visitor` and set `$CFG->sslproxy=true` | Fixed |
| 5 | "Invalid login" through the tunnel [S565] | Not determined. Possibly cookie or session behaviour behind the proxy | Re-hashed the passwords of admin and nurse_alex with a CLI script | Presumed fixed |
| 6 | **SEB red screen: "runtime integrity … compromised"** on a Dell laptop [S579–S668] | Not definitively established. Suspected causes: (a) no admin elevation, since the Reset Utility failed on 5 policies (TaskManager, LockWorkstation, ChangePassword, EaseOfAccess, ChromeNotification); (b) OEM overlays such as Xbox Game Bar and Dell Display Manager/Optimizer; (c) the `.seb` file had `startURL=http://localhost/...` | Closing apps, launching from the `.seb` file and running the Reset Utility all failed | **Unresolved. SEB abandoned.** |
| 7 | Tunnel URL dead after reboot [S596] | Quick tunnels are ephemeral | Kill cloudflared and restart the tunnel | Recurs on every restart |
| 8 | First PE bank had duplicates and wrong category counts [S752] | Generator bug | Rewrote the generator to produce 75 × 6 unique questions | Fixed |
| 9 | GIFT validator errors [S752] | Called a protected method and was missing `questionlib` | Subclassed `qformat_gift` and added `require_once questionlib.php` | Fixed |
| 10 | **PE questions mentioned Medonex, Moodle and healthcare** [S787] | The generator drew on project context | Rebuilt with an assertion that rejects forbidden terms. The file now has 0 brand mentions | Fixed. The DB still holds 2 copies of the bank (see §8) |
| 11 | Self-registered user stuck unconfirmed [S833] | No working SMTP | Manual confirmation was recommended | **Resolved now**: all users are confirmed=1 |
| 12 | **Office 365 SMTP failure: "535 5.7.139 SmtpClientAuthentication is disabled for the Tenant"** [S847] | The Optevus Microsoft 365 tenant blocks SMTP AUTH | Options: Gmail app password, SendGrid/Brevo, or ask IT to enable SMTP AUTH or XOAUTH2 | **Resolved now by switching to Gmail SMTP.** The live config is `smtp.gmail.com:587`, TLS, LOGIN, with a personal Gmail account as `smtpuser`. Note `noreplyaddress` is still the optevus.com address |
| 13 | Random-question error in "Simple Prompt Engineering Exam" [S853] | Slots 7–8 pointed at the empty category 38. Moodle 4.5 needs **Apply filters** to be clicked before "Add random question" | Re-add the slots, clicking Apply filters first | **Resolved now**: the slots point at category 41, and `surender` scored 10/10 |
| 14 | `git push` hung [S211] | GitHub authentication needs an interactive login | Created `push.bat` for the user to run | Unknown whether it was pushed |
| — | Repeated tooling failures | PowerShell 5.1 has no `&&`, `$` gets stripped inside `powershell -Command "…"`, and nested PHP/Python quoting breaks | **Lesson: write a temp `.php` file (`define('CLI_SCRIPT', true)`) or `.py` file and run it with `C:\Moodle\server\php\php.exe` or `python`, then delete it** | Practice |

---

## 6. Technical decisions and implementation details

### 6.1 Local Moodle (as built)
- **Package:** `MoodleWindowsInstaller-latest-405` at `C:\Moodle`. Apache 2.4, MariaDB 10.4.28, PHP 8.2.4, Moodle **4.5.16+ (Build 20261124)**. Start and stop with `Start Moodle.exe` / `Stop Moodle.exe`.
- **Install choices:**
  - DB: `mariadb`, database `moodle`, prefix `mdl_`, user `root`, **blank password**.
  - Data directory: `C:\Moodle\server\moodledata`.
  - Site: full name "Medonex Clinical Assessment Portal", short name "Medonex LMS".
- **`config.php` customisation [S505, S552]:**
  - `wwwroot` is built from the `Host` header, using https if `HTTPS`, `X-Forwarded-Proto` or `CF-Visitor` says so.
  - `sslproxy` is set when a forwarded protocol header is present.
  - This makes localhost, the LAN IP and the tunnel hostname all work. There is **no host allow-list**: a known security weakness.
- **Tunnel:** `C:\Program Files (x86)\cloudflared\cloudflared.exe tunnel --url http://localhost:80`. Output goes to `tunnel_out.log`.
- **Daily routine:**
  1. Run `Start Moodle.exe`.
  2. Run `Start Public Tunnel.bat`.
  3. Copy the `https://*.trycloudflare.com` URL from the console.

### 6.2 Moodle content and configuration

| Object | Details |
|---|---|
| **Course 2 `MEDONEX-MASTER`**: "Medonex Master Clinical & Compliance Assessment" | Question bank "Master Question Bank" with 14 GIFT questions in 5 categories: Telemetry & Cardiac 4, Pharmacology & Med Safety 3, Med-Surg & Emergency 3, HIPAA & Privacy 2, OSHA & Workplace Safety 2. Source file: `medonex_master_question_bank.txt`. Enrolment is manual only. |
| Quiz 1 (cmid 2) "Medonex Master Clinical & Compliance Assessment (Timed)" | 30 min, auto-submit, grade to pass 80, 1 attempt, shuffled, 14 questions, max grade 100, browser security set to JavaScript pop-up. SEB is permanently locked off because the quiz has attempts. |
| Quiz 2 (cmid 3) "…Proctored Clinical Competency Exam (SEB Lockdown)" | 30 min, unlimited attempts, **SEB required** (abandoned approach), `quizaccess_proctoring` webcam on. The quit password is stored in plain text in the DB. |
| **Course 3 `PROMPT-ENG`**: "Prompt Engineering Master Assessment" | Notes resource cmid 5 (HTML study guide, completion = view). Self enrolment and guest access are enabled. |
| Quiz 3 (cmid 6) "2. Prompt Engineering Master Assessment (Timed)" | 40 random questions (7+7+7+7+6+6 from the 6 categories), 40 min in the DB (the chat guide said 45), 1 attempt, pass mark 80 (per the guide), shuffled. Webcam proctoring and **Kopere proctoring** are both on. **Not locked behind the notes** (availability NULL). |
| **Course 4 `simple_prompt`**: "Simple Prompt Engineering" (built by the user) | Quiz 4 (cmid 8): 10 random questions from categories 40–43, 20 min, 2 attempts, max grade 10, Kopere proctoring on. |
| **PE bank** (`prompt_engineering_450_question_bank.txt`) | 450 generic MCQs. 6 categories of 75 each: 1 Basic LLM Foundations & Parameters · 2 Basic Prompt Structure & Formatting · 3 Intermediate Few-Shot, CoT & Reasoning · 4 Intermediate RAG, Grounding & Structured Outputs · 5 Advanced Security, Injection Defense & Evals · 6 Advanced Agentic Workflows & Production. Validated with Moodle's own GIFT parser: 0 errors. |
| Site settings | Self-registration by email (`registerauth=email`). Enrol plugins: manual, guest, self, cohort. SMTP is Gmail (see bug #12). Timezone Australia/Perth (not set in the chat; worth checking). |

### 6.3 Proctoring decisions
1. **Layer 1, native Moodle:** randomization, timer, single attempt, JavaScript secure window. Done.
2. **Layer 2, SEB:** **abandoned on 2026-11-30.**
   - Technical reasons: needs admin rights, conflicts with OEM software, the `.seb` file has a localhost startURL.
   - Business reasons: friction and "malware fear" for nurses, no mobile support, an unsourced claim of more than 40% drop-off.
   - The SEB quiz still exists.
3. **Layer 3, `quizaccess_proctoring` (Brain Station 23, v2026050700):**
   - Takes a webcam snapshot every 30 s and detects faces in the browser.
   - Face matching (via the BS API) is off.
   - Enabled on quizzes 2 and 3.
4. **Layer 4, Kopere Proctoring (installed by the user, 2026-12-08):**
   - Policies: contract (integrity declaration), focus (limit 3), fullscreen (limit 2), copy/paste/right-click, security signals.
   - Exceeding a limit **blocks the attempt** until a teacher unlocks it.
   - It enforces only in the browser (client-side).
   - Enabled on quizzes 3 and 4. It has already blocked and then let back in `nurse_alex` for focus violations.
5. **Target production proctoring (architecture):** AutoProctor, browser-only, kept behind a .NET adapter so Integrity Advocate can be swapped in. It must pass a **5-gate acceptance test** before being chosen:
   1. Zero downloads on Chrome/Edge.
   2. Camera, mic and screen prompts work reliably.
   3. Works on real mobile devices.
   4. The evidence API reaches "processed" status and evidence is archived to Azure.
   5. Security and legal: SOC 2 report and a BAA (business associate agreement).

   **This test has not been run.** How Kopere relates to the AutoProctor plan has not been decided.

### 6.4 Target enterprise architecture ("Medonex LMS") [S704–S751]
Source files: `medonex_lms_enterprise_architecture.md`, `Medonex_LMS_Enterprise_Architecture.pptx` (12 slides) and `medonex_lms_presentation_script.md`, all in the transfer folder.

- **Locked stack:**

| Layer | Choice |
|---|---|
| LMS and exam engine | Moodle 4.5 |
| Identity | Microsoft Entra ID for staff; Entra External ID for candidates |
| Proctoring | AutoProctor |
| Identity verification | Persona, used selectively |
| Backend | **Azure + .NET 8 Web API** (replaced FastAPI) |
| Database and storage | PostgreSQL, Azure Blob, Service Bus, Functions |
| Frontend | Angular 19 |

- **Dual mode:**
  - Standalone now: any candidate source (direct, QR, SMS/email, WhatsApp, job board).
  - Plug into Medonex later: `lms_candidates.medonex_applicant_id` is nullable and gets linked by email or phone.
- **Basis in the existing Medonex repos** (`…\Scratch\Medonex`, branch `origin/Dev`; `…\Scratch\Medonex-UI`, branch `origin/dev`; the local checkouts sit on `master`):
  - Backend: .NET 8 Clean Architecture (9 projects), MediatR CQRS, PostgreSQL via EF Core/Npgsql, Azure Functions (`MedoNex.Agent.Service`), Service Bus, Blob, `PdfMergeService`, Twilio, SendGrid, SignalR.
  - Every record is scoped by `SupplierId`.
  - `Applicant` already has `ExternalId`, `RegisteredFrom`, `SubSource`, `IsSelfRegistered` and `Certifications`.
  - Frontend: Angular 19 standalone components, Bootstrap 5.3 + Material, `@azure/msal-angular`.
- **Candidate workflow:**
  1. Entry, tagged with `SourceChannel` and `SupplierId`.
  2. Registration creates `MDX-CND-…` and provisions a Moodle user via `core_user_create_users`.
  3. Optional Persona check (ID document + liveness).
  4. Tokenized SSO into a randomized Moodle quiz.
  5. AutoProctor (camera, mic, screen, tabs).
  6. Auto-scoring and a `mod_customcert` certificate. An Azure Function archives snapshots, event JSON and the trust score to `lms-evidence/{supplierId}/{candidateId}/{attemptId}/`. Evidence is served only through 5-minute SAS links, and every view is audited.
- **PostgreSQL tables:** `lms_candidates`, `lms_assessment_blueprints`, `lms_invitations`, `lms_attempts`, `lms_proctor_evidence`, `lms_certificates` (`MDX-CERT-…`, QR hash), `lms_audit_logs`.
- **RBAC: 7 roles.**
  - Platform Admin
  - Recruiter: own supplier only; sees flagged frames only
  - Clinical SME: full filmstrip, masked PII
  - Recruiter Manager
  - Hospital Client Admin: submitted candidates only; no raw webcam images
  - Candidate: own data; cannot see snapshots
  - Sync Service: never transmits images or ID data

  Raw Persona ID images are never shown to recruiters; they see a status badge only.
- **UI screens:** candidate pre-flight check, exam runner, certificate wallet; recruiter dashboard, evidence filmstrip with trust-score gauge, 1-click hospital packet; Question Bank and Blueprint Studio.
- **Integration with Medonex:**
  1. `POST /api/lms/v1/candidates/link`.
  2. An "Assign Assessment" button in `candidate-view/:id`, sending invites over the existing Twilio and SendGrid.
  3. A Service Bus event, consumed by `MedoNex.Agent.Service`, writes to the `Certification` entity with Authority "Medonex Clinical LMS" and sends a SignalR toast.
- **Roadmap (8 weeks):**
  - Weeks 1–2: AutoProctor acceptance gate.
  - Weeks 3–4: .NET API, schema, webhooks, evidence vault.
  - Weeks 5–6: Angular portals with Entra and Persona.
  - Weeks 7–8: Medonex bridge.

### 6.5 Optevus reusable assessment engine (MEDO-1628) [S389, S679]
- Location: `C:\Users\Akthar Pasha\.gemini\antigravity\Scratch\optevus`. It contains **206+ assessment files**. Estimated reuse is 75–80%, which would cut the effort from 3–4 months to 1–2 weeks.
- **Database (SQL Server)**, in `backend\Optevus.Database\dbo\Tables\`:
  - Tables: `Assessment`, `AssessmentQuestions`, `AssessmentOptions`, `UserAssessment`, `UserAssessmentAnswers`, `QuestionType`, `JobQuestion`, `RoomExam`, `ExamProvider`.
  - 23 stored procedures, including `USP_UpsertAssessment`, `USP_UpsertUserAssessment`, `USP_UpsertTestResults` and `USP_CanConductCandidateThisAssessment`.
- **Backend (.NET 5):** `AssessmentController.cs`, `AssessmentService.cs`, `AssessmentRepository.cs`, `MettlController.cs` (start/finish/graded webhooks), and `HackerRankController.cs` (HackerRank v3 API). The HackerRank flow:
  - Stores PDF reports in Azure Blob at `Client/{Org}/AssessmentsResults/HackerRank/…`.
  - Uses the `RoomExam` table, linked to Twilio video rooms.
  - Exam providers: 2 HackerRank, 3 Mettl, 4 Optevus.
- **Frontend (Angular 11, `themesintegration`):** `conduct-optevus-assessment` and `optevus-assessment/design-assessment`.

---

## 7. Artifacts inventory

| Artifact | Location | Notes |
|---|---|---|
| Flask prototype (reference only) | `…\.gemini\antigravity\lms\moodle-recruitment-app\` | Port 5001. 10-stage feature demo. |
| medonex-architecture-portal | `…\.gemini\antigravity\scratch\medonex-architecture-portal\` | Port 5002. Ticket explorer. |
| **medonex-clinical-assessment-engine** | `…\.gemini\antigravity\scratch\medonex-clinical-assessment-engine\` | Port 5003. Novant pipeline, simulator, dossier, Windows guide, Gap & Roadmap tab. Git remote `github.com/MohammadAktharPasha/medonex-clinical-assessment-engine`. Has `render.yaml` and `push.bat`. **Push and Render deploy unconfirmed.** |
| medonex-hybrid-workflow | `…\.gemini\antigravity\scratch\medonex-hybrid-workflow\` | Port 5004. 90/10 hybrid flow, abbreviation tooltips. Not in Git. |
| Jira reports | `…\.gemini\antigravity\brain\8c8b8a43-…\moodle_setup_jira_report.md`, `medonex_moodle_master_report.md`, `moodle_seb_roadblock_report.md` (the last one is also in transfer) | **Report #2's Jira text contains a plaintext password. Remove it before posting.** The reports overstate some points (see §8). |
| Architecture document, PPT and script | transfer folder | §6.4 |
| Question banks | `C:\Moodle\medonex_clinical_questions.txt` (early 10-question set), `medonex_master_question_bank.txt` (14), `prompt_engineering_450_question_bank.txt` (450) | GIFT format. The transfer copies are identical. |
| Study notes | `C:\Moodle\Prompt_Engineering_Study_Notes.html` and `Prompt_Engineering_Master_Study_Notes.md` | 6 modules plus a cheat sheet. |
| Tunnel scripts | `C:\Moodle\start_tunnel.py`, `Start Public Tunnel.bat`, `tunnel_out.log` | |
| SEB leftovers | `C:\Moodle\generated_quiz.seb`, `inspect_seb_xml.php`, `check_seb_settings.php` | Can be deleted. |
| Chat export | `Desktop\transfer\` (13 files) | **Contains plaintext credentials; treat it as sensitive.** |

---

## 8. Status: completed vs pending

### ✅ Completed
- Ticket analysis (MEDO-1579 and its 12 children, 1592, 1597). Gap-analysis explanation. Swagger review. Optevus reuse scan.
- Three Flask showcase sites.
- Moodle 4.5 installed and branded. Clinical master bank, timed quiz, SEB quiz.
- Test candidate flow verified end to end; scores visible in the gradebook.
- LAN and public access through the Cloudflare tunnel, with the https proxy fix.
- `quizaccess_proctoring` and Kopere Proctoring/Dashboard installed and active.
- Vendor evaluation. Locked target stack. Architecture document, PPT and presenter script.
- Prompt Engineering course: generic 450-question bank, notes, 40-question random quiz. Self-registration and self-enrolment.
- SMTP working via Gmail. All self-registered users confirmed.
- Stakeholder update message. Three Jira reports. Chat export.

### ⏳ Pending / open
1. **Proctoring decision.** Run the AutoProctor 5-gate acceptance test, or formally adopt Kopere + `quizaccess_proctoring` as the MVP. Review the Kopere and webcam evidence for `nurse_alex`.
2. **Permanent public URL.** Named Tunnel, ngrok static domain, or real hosting. Quick-tunnel URLs change on every restart.
3. **Certificates (MEDO-1586).** `mod_customcert` is not installed yet. Required fields: name, license #, date, 1-year expiry, serial/QR, regulatory citation.
4. **Skills checklists (MEDO-1585)** and the **1-click packet (MEDO-1587)**. Not started.
5. **.NET 8 orchestration API, PostgreSQL schema, Azure evidence vault, Angular portals, Entra/Persona.** Designed only. Assistant offers to scaffold were never accepted.
6. **Tokenized / magic links (MEDO-1582).** Current links are plain Moodle URLs that require a login.
7. **Lock quiz 3 behind the notes** (activity-completion restriction). Not applied.
8. **Clean up the duplicate PE bank** in course 3. Two 450-question categories exist ("…Master Bank" and "…Question Bank"); the older one may contain the brand-specific questions. Course 4 has a third copy (449).
9. **Security hardening** (see [Moodle_Analysis_Report.md](Moodle_Analysis_Report.md) §4):
   - DB root user with a blank password, plus Adminer installed
   - webcam images downloadable without login
   - `wwwroot` taken from the Host header
   - `forcelogin` off and guest access on PROMPT-ENG
   - no account lockout
   - SEB quit password stored in plain text
10. **GitHub push and Render deploy** of site 5003: unconfirmed. The hybrid site is not in Git.
11. **Open business decisions:**
    - Path A vs Path B scope (staffing clients only, or hospital credentialing too)
    - build vs license LMS content
    - whether ADP/UKG SSO is needed
    - Persona budget
12. **Medonex-side issues to raise:**
    - `full-ssn` endpoint has no RBAC or audit
    - `[AllowAnonymous]` certificate endpoints (MEDO-1756)
    - disabled reminder job (MEDO-1766)
    - route typos
13. **Optevus M365 SMTP AUTH.** If company-domain email is wanted, IT must enable SMTP AUTH or XOAUTH2. Gmail is the current workaround.
14. **Data hygiene:**
    - admin test attempts and an abandoned attempt
    - `noreplyaddress` (optevus.com) does not match the Gmail SMTP user, which can cause deliverability problems
    - site timezone is Australia/Perth

### Where the generated reports overstate things (verify before quoting)
- They describe "100% operational / proctoring deployed", but webcam proctoring wasn't tested until later.
- The 2 min 37 s attempt duration came from the admin preview, not the candidate.
- Cost and drop-off figures (e.g. "40% drop-off") are unsourced estimates.
- Report #2 lists MEDO-1586 even though it wasn't implemented.

---

## 9. Moodle navigation cheat-sheet (as used in the chat)
- **Import questions:** Course → More → Question bank → Import → GIFT → upload → Import.
- **Add questions to a quiz:** Quiz → Questions → Add → from question bank / a random question. **Click "Apply filters" before "Add random question".**
- **Browser security:** Quiz → Settings → Extra restrictions on attempts → Show more… → Browser security.
- **SEB settings:** Quiz → Settings → Safe Exam Browser. Locked once the quiz has attempts.
- **Add a user:** Site administration → Users → Add a new user. Enrol: Course → Participants → Enrol users.
- **Confirm a user:** Site administration → Users → Browse list of users → Confirm.
- **Results:** Quiz → Results (XLSX/CSV export). Gradebook: `/grade/report/grader/index.php?id=<courseid>`.
- **Self-registration:** Site administration → Plugins → Authentication → Self registration = Email-based. Course → Participants → Enrolment methods → Self enrolment (enable).
- **SMTP:** Site administration → Server → Email → Outgoing mail configuration. Then "Test outgoing mail configuration".
- **Kopere Proctoring:** per-quiz toggle in the quiz settings form. Reports at `/local/kopere_proctoring/report.php?cmid=`. Blocked attempts at `blocked-attempts.php`.

---

## 10. Working preferences (how the user wants to collaborate)
- Explain in **plain, simple English** with analogies. The user said "I don't know anything" about the domain.
- Give **one step at a time** and wait for "done" or a screenshot before the next.
- **Show the overview or plan first; build only after the user says "proceed".**
- Use **free / open-source** tools and **Windows**-specific instructions.
- Base the work on **real Medonex job data**, not generic examples.
- Make **generic** content generic. The PE bank must not mention Moodle or Medonex.
- Provide **Jira-ready reports and comments** that can be pasted directly.
- Keep stakeholder messages **short** and **end with an invitation to discuss**.
- Prefer the **existing Medonex .NET/Azure/Angular stack** over introducing new languages.
- **Current instruction (2026-12-08): do not start code changes yet.** Use this document as context.

---

## 11. Environment notes for future work
- Shell: PowerShell 5.1. Use `;` instead of `&&`. Avoid `powershell -Command "…$var…"`; write temp script files instead.
- PHP CLI: `C:\Moodle\server\php\php.exe`. MySQL CLI: `C:\Moodle\server\mysql\bin\mysql.exe -uroot moodle`.
- Git: `C:\Program Files\Git\cmd\git.exe`. It may not be on PATH.
- The Desktop is redirected to OneDrive: `C:\Users\Akthar Pasha\OneDrive - Softpath System LLC\Desktop`.
- Antigravity workspace: `C:\Users\Akthar Pasha\.gemini\antigravity\` (`scratch\`, `brain\8c8b8a43-…\`, `lms\`).

---

## 12. Security note on the transfer material
The exported conversation contains **plaintext credentials** that were shared during the chat:
- an Atlassian login [S68]
- Moodle admin and nurse_alex passwords [S440, S575]
- an SEB quit password [S462]
- suggested admin passwords

They are deliberately **not** reproduced in this document. **Recommended actions:**
- Rotate the Atlassian password.
- Change the Moodle admin and test passwords.
- Treat `Desktop\transfer\` as sensitive. It also sits on OneDrive, so it is synced to the cloud.
