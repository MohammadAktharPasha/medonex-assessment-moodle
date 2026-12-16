# HSH Competency Portal — Analysis (reference for Medonex)

**Date:** 2026-12-13
**Sources:** public website `healthcarestaffinghire.com` (home, services, FAQ, pricing, why-work-with-us, blog), the portal login/signup pages at `app.healthcarestaffinghire.com`, and two sample exam-report PDFs that Softpath received as an HSH client.
**Not seen yet:** anything behind the portal login (exam-taking screens, skills checklists, admin/agency side). Items marked *(inferred)* are deduced from the reports, not confirmed in the product.

> Privacy: the sample PDFs contain real clinicians' names and emails. They are referred to here only as "Report A" and "Report B".

---

## 1. What HSH is

- Online **competency-testing platform for healthcare staffing agencies**. Est. 2020, Los Angeles.
- **ANCC-accredited** CE provider (accreditation no. P0669), so every nursing course issues **contact hours**.
- Claims 260–300+ agency clients in the US. **Softpath System, LLC is one of them** (the company name is printed on both reports).
- Two sides:
  - **Agency (company)**: buys licenses, assigns exams to clinicians, sees results.
  - **Clinician**: takes exams/checklists on any device, earns contact hours. Clinicians can also self-register (`/signup`). **HSHCEU** is the nurse-facing CE product.
- Integrates with ATS systems: **BlueSky, LaborEdge, Bullhorn**.

## 2. Content library ("question banks")

| Item | What HSH says |
|---|---|
| Size | Inconsistent claims: "300+ exams", "600+ competencies", "700+ exams and modules", portal says "1000+ exams and skills checklists" |
| Content types | **Exams**, **Skills Checklists**, **Licenses** (tracking), study guides, flashcards |
| Roles covered | CNA → FNP; RN specialties; allied health; non-clinical (technicians, billing, clinic admin) |
| Question formats | Multiple choice, scenario-based, fill-in-the-blank; image-based questions confirmed by the reports (ECG strip identification, "Anatomy Recognition") |
| Core exams | "Core Concepts in Healthcare" in two versions — **Nursing** and **Allied / Non-Nursing** — aligned with **Joint Commission** standards |
| Custom exams | Built free on agency request (new specialty or facility-specific) |
| Authoring | Written by licensed clinicians → multi-level review (clinical accuracy, clarity, alignment with standards, fit for role) → updated from client/clinician feedback and new guidelines |
| Discipline / specialty | Signup asks **Discipline** (Nursing / Allied Health / Non-Clinical) and **Specialty**, and the report header shows the discipline ("EXAM REPORT · RN", "· ALLIED HEALTH") → exams are organised by discipline + specialty |

## 3. How questioning works (from the two reports)

| | Report A — RN PICU (specialty exam) | Report B — Core Concepts, Allied (core exam) |
|---|---|---|
| Questions | 25 | 45 |
| Categories | 5: Medication (6), General Knowledge (7), Specialty Skill Assessment (7), Technical Knowledge (4), Anatomy Recognition (1) | 45 topics, **exactly 1 question each** (TB, HIPAA, Bloodborne Pathogens, Fire Safety, NPSG, Active Shooter, Latex, Covid-19, etc.) |
| Time taken | 9 min 24 s | 23 min 40 s |
| Pass mark | 80% | 80% |
| Result | 22/25 = 88%, Passed | 44/45 = 98%, Passed |
| Contact hours | 1 | 1 |
| Validity | none shown | **Valid 1 year** (until 09 Nov 2027) |

Two exam designs *(inferred)*:
1. **Specialty exams** use a fixed blueprint of broad categories with a set number of questions per category (6/7/7/4/1).
2. **Core exams** draw **one random question per mandatory topic** — the classic "annual compliance" pattern. Every topic is covered every time, and the 45 topic titles are effectively the Joint Commission annual-education list.

## 4. Grading procedure *(inferred from the numbers)*

- **Every question carries equal weight** and is either right or wrong; no partial credit or negative marking is visible.
- **Score = correct ÷ total**, rounded to a whole percent (44/45 = 97.8% → 98%).
- **Pass/fail = score ≥ 80%**. Same threshold on both exams; whether agencies can change it per exam is unknown.
- **Unanswered questions** are tracked separately (0/25, 0/45), so a timed exam can end with blanks, which count as wrong.
- **Per-category score** = correct ÷ questions in that category. Category results are only reported; they don't decide pass/fail (Report A passed with 71% in one category).
- **Single attempt per assignment** shown. Retake rules are unknown.

## 5. Report generation — anatomy of the PDF

The report is generated automatically on completion. Sections, top to bottom:

1. **Header:** HSH logo, "EXAM REPORT · {discipline}", exam title, pass banner ("Passed — congratulations, we're proud of you"), score ring with "Passing threshold: 80%".
2. **Clinician:** name and email.
3. **Company:** the agency that assigned the exam (multi-tenant).
4. **Dates:** **Assigned**, **Started**, **Completed** (to the second), plus **Valid until** when the exam expires.
5. **Contact hours.**
6. **Certificate code:** 14-character hex code, e.g. `3ca7fd000b6757`, presumably for verification.
7. **Analytics (4 gauges):** Score · "Fail rate" (actually the incorrect count, e.g. 3/25) · Unanswered · Total time (hh:mm:ss).
8. **Results by category:** table with a bar, correct/total and % per category.
9. **Incorrect responses:** for each wrong question, the **question text**, **the clinician's answer**, and its **category tag**. **The correct answer is NOT shown**, which protects the question bank.
10. **Footer on every page:** "Generated by HSH · {Company}", certificate code, expiry date.

## 6. Quality issues spotted in the HSH reports (to avoid in Medonex)

- **Layout bug:** in Report B the long exam title runs **under the score ring** and overlaps "98%".
- **Misleading label:** "Fail rate" shows a count of wrong answers, not a rate.
- **Mis-tagged question:** "Which of the following is NOT an individually identifiable item?" is a HIPAA/privacy question, but it's tagged **Joint Commission National Patient Safety Goals**, even though a HIPAA/Data Privacy topic exists in the same exam.
- **Content typo:** "Restrains and Seclusions" should be "Restraints".
- **Ligatures dropped in the text layer:** copy/search gives "Certifcate", "Efective", "Specifc". The page looks fine, but screen readers and text extraction see broken words.
- **Long topic name** ("Infection Control and Prevention / Standard Precautions") touches its progress bar.

## 7. Pricing model (for business comparison)

- **Per-license**, where one license = one clinician. Month-to-month, 1-year or 3-year terms; 30-day free trial; no lock-in.
- Month-to-month: 40 licenses $79/mo … 1,000 licenses $699/mo.
- 3-year plan: about $0.52–$1.66 per license per month.
- Positioned as cheaper than "the leading company", presumably Prophecy/Relias.

## 8. How our Moodle compares

| HSH capability | Our Moodle today | How to match it |
|---|---|---|
| Question banks by discipline/specialty | 1,363 MCQs in categories (MEDONEX-MASTER, prompt-engineering banks) | Organise banks as Discipline → Specialty → Category |
| Specialty blueprint (n per category) | Possible: quiz **random questions per category** slots (already used in Quiz 4) | One random slot group per category with a fixed count |
| Core exam: 1 random question per topic | Possible with the same random-slot feature | 45 topic sub-categories, 1 random slot each |
| Image questions (ECG strips, anatomy) | Supported natively (images in question text) | Content work only |
| Pass mark 80% | Supported (quiz "Grade to pass") | Set per quiz |
| Equal weighting, correct ÷ total | Default Moodle behaviour | — |
| Assigned / Started / Completed dates | Started/finished are stored in quiz attempts; "Assigned" needs enrolment date or a custom field | Use enrolment time, or record it in the .NET layer |
| Per-category results for the candidate | Not in a candidate-facing view; Moodle's statistics report is admin-only | Custom report or plugin, or generate it in the .NET reporting service |
| Incorrect answers without revealing the correct ones | Quiz **review options** can show "your response" and hide "right answer" | Configure review options |
| PDF exam report | **Not available natively** | Build a report generator (HTML → PDF) — main gap |
| Certificate code and expiry | Not installed; `mod_customcert` (pending task) has a verification-code element | Install `mod_customcert`; handle the 1-year expiry and re-assignment |
| Contact hours (ANCC) | Not present | Course custom field; real ANCC credit requires accreditation (business, not tech) |
| Multi-tenant agencies ("Company") | Not present | Moodle cohorts/categories per agency, or tenancy in the .NET layer |
| Skills checklists with proficiency scale | Not present | Unknown how HSH does it; need portal access (see §9) |
| ATS integration (Bullhorn etc.) | Not present | Via the .NET integration bridge |
| Proctoring | We have webcam proctoring (quizaccess_proctoring + Kopere) | **We're ahead of HSH here**; HSH shows no proctoring anywhere |

## 9. Still unknown — needs a portal login

- **Skills checklists:** partly answered by screenshots (see §9a). Still unknown: the wording of the 1–4 scale, the overall summary, and any frequency, signature or date fields.
- **Exam-taking screen:** timer, one question per page or all on one page, navigation/flagging, question shuffling, answer shuffling.
- **Retake policy** after a fail; waiting period; maximum attempts.
- **Agency side:** assigning exams/packages, reminders, dashboards, bulk export, report download.
- **Certificate** design and the public verification page for the certificate code.
- **Licenses** module: what's tracked (number, state, expiry, document upload).

Fastest way to close these gaps: Softpath already has an HSH company account (it's on both reports). Someone with that agency login can sign in to the Browser pane, and then every screen can be documented.

---

## 9a. Skills checklist report (from screenshots of the HSH agency/admin view, 2026-12-10)

**Screen:** `app.healthcarestaffinghire.com/admin/dashboard/reports/{report-id}/skills-checklist/{id}/review` — the agency's review page for one clinician's completed checklist (allied-health, non-clinical example).

**Structure**
- A checklist is a list of **"Questions"**, and each one is really a **skill section** (e.g. Q2 *Communication*, Q6 *Bookkeeping Procedures*, Q7 *Insurance Claims Process*).
- Each section has a **discipline badge** ("ALLIED HEALTH") and a table: **Procedures / Skills | Proficiency**.
- Inside each section are numbered **skill items**:
  - Q2 Communication has 4 items, e.g. communicate courteously, chain of communication, active listening, cultural sensitivity.
  - Q6 Bookkeeping has 7 items, e.g. prepare a bank deposit, reconcile a bank statement, AR, AP, billing and collection, prepare a check, petty cash.

**How it's scored**
- The clinician **rates themselves** on every item on a **1–4 scale**. It's a self-assessment with **no right or wrong answer and no pass/fail** on the item.
- Each rating shows as a number plus a **4-segment bar** with that many segments filled.
- Colour coding: **1 = red**, **4 = green**; values in between (≈2–3) appear **amber**.
- **Section score = "Avg. rating"** = mean of that section's item ratings, shown with 2 decimals. Example: Q7 = 2.71, which is 19 ÷ 7 items.
- The same average appears top-right as the section **"PROFICIENCY"** with a half-circle gauge in the same colours (red 1.00, amber 2.71, green 4.00).
- *(inferred)* An overall checklist average across all sections is probably shown at the top of the page or in a summary; it isn't in the screenshots.
- *(unknown)* The wording of the 1–4 scale isn't shown. The industry norm is roughly: 1 = No experience · 2 = Limited / needs training · 3 = Competent with occasional help · 4 = Proficient / independent.
- *(unknown)* Whether there's also a "frequency" column, a clinician signature/attestation, or a date-completed field.

**Differences from exams**

| | Exam | Skills checklist |
|---|---|---|
| Answer type | One correct option | Self-rating 1–4 |
| Grade | % correct, pass at 80% | Average rating per section and overall |
| Report shows | Category %, wrong answers | Every item's rating, section averages, colour-coded |
| Purpose | Test knowledge | Record experience/comfort level for placement decisions |

### How to build the same in our Moodle
- **Collecting the ratings:** a Moodle quiz is the wrong tool, because it expects right answers. Two options:
  - **Recommended:** the free **Questionnaire** plugin (`mod_questionnaire`). Its *"Rate (scale 1..N)"* question is exactly one HSH section: a heading plus a list of items, each rated 1–4 with our own labels. Responses are stored per item.
  - The core **Feedback** activity also works, but needs one question per item, so it's clumsier.
- **Report:** extend the planned `local_medonex_report` plugin with a skills-checklist view and PDF:
  - section cards with a discipline badge
  - item rows with a number and a 4-segment bar
  - section averages and a gauge
  - an overall average
  - a list of items rated 1–2, so recruiters see the gaps instantly
  - optionally, a "competent" threshold such as overall ≥ 3.0, which HSH doesn't show
- **Content:** each checklist = a sections → items list per role (e.g. Medical Office/Billing, RN ICU). These can be written in a spreadsheet and imported.
- **Extra effort:** about 2–3 days on top of the exam-report plan (install and configure Questionnaire, build 1 sample checklist, build the report view and PDF).

---

## 10. Plan: HSH-level grading and reports in our Moodle (proposed, not built)

### Layer 1 — Label every question (data model)
| Label | Example values | How in Moodle | Code needed? |
|---|---|---|---|
| **Category (topic)** | Telemetry & Cardiac, Pharmacology, HIPAA, OSHA… | Question-bank category — **already exists** | No |
| **Skill area** | Medication, General Knowledge, Specialty Skill Assessment, Technical Knowledge, Anatomy Recognition | **Question custom field** (core `qbank_customfields`, installed, none defined yet) — dropdown | No |
| **Proficiency / difficulty level** | Basic, Intermediate, Advanced | Question custom field — dropdown | No |
| **Standard reference** (optional) | Joint Commission NPSG.01.01.01, OSHA 1910.1030 | Question custom field — text | No |
| **Marks** | 1 per question (equal weight, as HSH) | Question default mark | No |
| **Discipline, contact hours, validity** | RN / Allied; 1 hr; 12 months | Course custom fields | No |
| **Agency / company** | Softpath System, LLC | User profile field | No |

Filling the labels for the existing 1,363 questions: export to a spreadsheet, assign skill and level (auto-suggested, then clinical review), and load back with a one-time script.

### Layer 2 — Exam blueprint
- **Specialty exams:** quiz random-question slots per category/skill with fixed counts (e.g. Medication 6, General 7, Specialty Skill 7, Technical 4, Anatomy 1 = 25).
- **Core compliance exams:** 1 random question per mandatory topic.
- Pass mark 80% ("Grade to pass"); review shows "your response" and hides "right answer".

### Layer 3 — Grading engine (custom plugin `local_medonex_report`)
Computed on attempt submit, from Moodle's stored attempt data:
1. **Question-wise:** status (correct / incorrect / partial / unanswered), marks earned/available, candidate's answer, correct answer (admin view only), time on question, category, skill, level.
2. **Category-wise:** correct/total and % per topic.
3. **Skill-wise:** correct/total and % per skill area.
4. **Level-wise:** % on Basic / Intermediate / Advanced.
5. **Overall:** score %, pass/fail against threshold, incorrect count, unanswered count, total time.
6. **Proficiency band** per category/skill/overall (configurable), e.g. ≥90% Proficient · 80–89% Competent · 60–79% Needs review · <60% Not competent.
7. Optional (beyond HSH): **critical-category rule**, e.g. must also score ≥80% in Medication to pass.
8. Certificate code, expiry date (completion + validity), contact hours.

### Layer 4 — Reports
- **Candidate PDF:** same sections as HSH (§5), Medonex-branded, with skill-wise, category-wise and level-wise tables, the wrong-answer list without correct answers, and a proctoring summary.
- **Admin/agency PDF:** the same plus a full question-by-question table with correct answers and time per question.
- **Group analytics:** averages per category/skill across candidates, question difficulty (reusing Moodle's statistics: facility index, discrimination), CSV/Excel export, expiring-certificates list.
- **Certificate verification page:** enter a code → valid/expired + exam + date.

### Phases (estimate)
| Phase | Work | Effort |
|---|---|---|
| 1 | Create custom fields; label the 1,363 questions (with clinical review) | 1–2 days |
| 2 | Rebuild quizzes with blueprints | ½ day |
| 3 | Grading engine | 2 days |
| 4 | Candidate and admin PDFs | 2 days |
| 5 | Analytics, export, certificate verification | 1–2 days |
| 6 | Testing with sample attempts | 1 day |
| | **Total** | **≈ 8–10 days** |
