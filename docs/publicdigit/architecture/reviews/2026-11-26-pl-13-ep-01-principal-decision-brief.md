# PL-13 EP-01: Principal decision brief (the organisation calendar)

| | |
|---|---|
| **Status** | **DECISION BRIEF. Decides nothing.** Recommendations only; no decision number |
| **Author** | Session A (read-only; same model family as the plan's author, which is Session A itself; **not an independent review**) |
| **Reviewed** | `docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-implementation-plan-candidate.md` (unchanged) |
| **Labels** | ACCEPTED DECISION · VERIFIED IMPLEMENTATION · PROPOSAL · ASSUMPTION · UNRESOLVED · RECOMMENDATION |

## 1. Executive summary
- **PL-13 gives every organisation its own calendar:**
  - which day it is for that organisation;
  - which day any past moment was;
  - from which day the organisation existed.

  Governance needs it before admissions (S3-1e) and before newsletters (D-356).
- **Five questions need the Principal. Three matter in practice:**
  - **who may set the calendar** (PQ-1);
  - **what to do when the founding date is not exactly known** (PQ-5);
  - **how Governance counts days** (PQ-2; technical, but it decides whether organisations founded before 1970 can be handled).
- **PQ-3 and PQ-4 have almost no practical effect** (§6, §7): every recorded fact in Governance and Membership already stores **dates**, not moments, so the time zone only matters for questions like "what day is it now?". Simple, safe answers are recommended.
- **The review of the plan found one conflict with an accepted decision:** the plan proposed **replacing** Governance's interim unit adapter. D-276 allows replacing it only in the same change that creates Organisation's unit store (S4). PL-13 should **extend** the interim adapter instead (§10, F-1).

## 2. What PL-13 EP-01 is meant to solve
- Today the platform has **no organisation calendar**. Every date in Governance is supplied by whoever calls it; nothing knows what "today" is for an organisation in Germany or Nepal. Membership's scheduled resignations cannot run in production for this reason (D-239).
- Governance must also refuse days before the organisation existed (D-336), and nothing records when that was.

## 3. Already decided
| Decision | Says | Label |
|---|---|---|
| D-239 | Organisation owns the calendar; Membership owns no time zone; the legacy `organisations.timezone` and UTC are forbidden as substitutes | ACCEPTED DECISION |
| D-276, D-280 | Governance learns its (root) unit only through Organisation's `UnitsAsAt`; the interim adapter is retired **only in the commit that creates Organisation's unit store** (S4) | ACCEPTED DECISION |
| D-336, D-356 | refuse days before registration; delivered with PL-13; no informal date conversion | ACCEPTED DECISION |
| D-339 | the unit lookup runs inside Governance's decision lock; no central registry read there | ACCEPTED DECISION |
| D-369 | the time zone is Organisation's; set in the organisation's settings **by its owner or administrator**; changes effective-dated; history kept | ACCEPTED DECISION |
| D-370 | "registration" = the organisation's own founding date, with evidence; joining PublicDigit is a separate fact | ACCEPTED DECISION |

## 4. PQ-1: who may set the time zone and the founding date

**In one sentence:** who is the organisation's "owner or administrator" (D-369) in the new system?

**Why it is open (VERIFIED):**
- no accepted text defines an organisation administrator in the new model (D-369 is the only mention);
- the legacy organisation roles cannot be used for organisations on the new model (D-160);
- PublicDigit's own staff roles never carry authority inside an organisation (D-311 (6));
- platform contacts exist only to give emergency case grants (D-174, D-193);
- the **founding registrar** is named by the organisation's own decision and records its committees and office holders from evidence (D-148).

**Options:**

| Option | What it means in practice | Consequence |
|---|---|---|
| **A** | The **founding registrar** enters the time zone and the founding date when the organisation joins, from the founding evidence | uses an existing role; extends what the registrar records (offices → also the calendar), which needs your decision |
| **B** | The organisation's competent body **designates an "organisation administrator" office**, as it designates the newsletter editor; that person changes the settings later | a new kind of office and permission; your decision; it fits D-369's wording best |
| C | The organisation's **platform contacts** set it | contradicts their limited purpose (D-174, D-193); would need an amendment |
| D | PublicDigit staff set it | **excluded** by D-311 (6) |

**Recommendation:** **A for the first setup**, so the calendar exists from the first day, before any Governance act. **B for later changes**, introduced with the settings screen (P4).

**If deferred:** P1 can be built with the permission check as a plug-in point, but nothing can be set for real, and Governance would refuse everything (§8).

**Type:** a genuine **business decision**.

**Note (UNRESOLVED, outside PL-13):** whoever sets it must be signed in and linked to the organisation, which needs the registrar's claim code (I-6; D-193 F-03; the brief's DM-10).

## 5. PQ-2: how Governance counts days

**In one sentence:** from which starting date does Governance number its days?

**Facts (VERIFIED):**
- Governance's `Day` is "an organisation-local calendar date, as a day ordinal", with **no starting date written down**, and it **refuses negative numbers** (`app/Contexts/Governance/Domain/Organisational/Day.php`);
- Membership counts days from 1 January 1970 and allows negative numbers (`TimePoint`/`DateOrdinal`);
- the number of days between 0001-01-01 and 1970-01-01 is **719 162** (computed with PHP's calendar for this brief);
- Governance tests use small numbers such as 15 or 25.

**Options:**

| Option | What it means in practice | Consequence |
|---|---|---|
| **A** | Governance counts from **1 January of year 1** | no change to Governance's code; any founding date fits; converting to Membership's dates is the fixed difference 719 162; existing test numbers simply mean early dates (harmless) |
| B | Governance counts from 1970 like Membership | **an organisation founded before 1970 could not record its founding date** unless Governance's day type is changed to allow negatives, which is a change to an accepted type |

**Recommendation:** **A.**

**If deferred:** P3 (Governance using the calendar) cannot be built.

**Type:** technical, with a business consequence (older organisations).

## 6. PQ-3: which time zone applies before the first one was entered

**In one sentence:** before anyone entered the organisation's time zone, which day did a given moment fall on?

**Practical effect (VERIFIED):** small. Governance stores the days its callers give (`BootstrapFoundingRegistrar.php`: "supplied by the caller (no clock)"); Membership stores explicit dates (decision Z1). The time zone is used only to answer "which day was moment t?", and the moments the platform records all happen **after** the organisation joined. Historical facts (founding, imported membership) are dates, not moments.

**Options:**

| Option | Meaning | Consequence |
|---|---|---|
| **A** | The first time zone entered is **declared valid from the founding date** | earlier moments are before the organisation existed, and Governance refuses them anyway (D-336) |
| B | Refuse any moment before the time zone was entered | safe; may refuse a few moments around onboarding |
| C | The first time zone applies to all time | answers even before the founding date; never needed |

**Recommendation:** **A.** It is simple, consistent with D-336, and invents nothing.

**If deferred:** P1 needs a default; B is the safe default.

**Type:** business rule (low impact).

## 7. PQ-4: how to correct a wrong time zone

**In one sentence:** if the time zone was entered wrongly, may the correction change past answers?

**Practical effect:** recorded facts are unaffected (they store dates). Only re-asked questions ("which day was moment t?") could change.

**Options:**

| Option | Meaning | Consequence |
|---|---|---|
| **A** | A correction, or a real change, applies **from now on**, with a note explaining why | past answers never change; a wrong period stays wrong for derived questions, but no recorded fact depends on it |
| B | An authorised correction with evidence can replace the setting for past periods | past derived answers change; needs an extra correction procedure (the prompt excludes building one now) |

**Recommendation:** **A.**

**If deferred:** P1 builds A, the safe default.

**Type:** an integrity rule (low impact).

## 8. PQ-5: when the founding date is not exactly known

**In one sentence:** what does the platform record when the organisation cannot prove its exact founding date?

**Why it matters:** the founding date is the line before which Governance refuses (D-336, D-370). A date set **too early** lets the platform accept acts on days the organisation did not exist. A date set **too late** refuses some genuine early days, which is safe.

| Situation | Proposed rule (RECOMMENDATION) |
|---|---|
| exact date with evidence | record it, citing the evidence |
| only the year known | record **the earliest date the evidence proves the organisation already existed** (e.g. the date of its earliest dated document), labelled "existed no later than"; **never 1 January of the year** |
| conflicting evidence | use **the latest** of the candidate dates (the safe side), and note the conflict |
| no reliable evidence | **no founding date: Governance refuses every act until one is recorded** (fail-closed). Joining is not a substitute (D-370) |

**Options:** A require an exact date only · **B the rule above** · C allow an approximate date (e.g. 1 January).

**Recommendation:** **B.** It is fail-safe and invents nothing. C is rejected because it can create a false boundary.

**If deferred:** P1 can require an exact date (A) and later relax it to B.

**Type:** a genuine **business rule**.

## 9. PQ-6: Membership stays separate

**Confirmed, no decision needed.** Membership's code requires its calendar to be connected **together with** switching on its scheduled-resignation executor (`MembershipServiceProvider.php:125-128`, guide 32). That changes Membership's behaviour and is MEM-06, with its own go.

## 10. Critical architectural findings on the plan

| # | Finding | Label | Recommendation |
|---|---|---|---|
| **F-1** | The plan (§14) proposes `OrganisationUnitsAsAt` **replacing** `InterimRootUnitsAsAt`. **D-276 allows the interim adapter to be retired only in the commit that creates Organisation's unit store (S4).** | ACCEPTED DECISION conflict | **extend the interim adapter** to ask Organisation's published founding date; keep it until S4 |
| F-2 | `today(O)` duplicates `localDateAt(O, now)` | PROPOSAL simplification | keep only `localDateAt`; consumers ask for "now" |
| F-3 | §8's detailed aggregate is ahead of the decisions | PROPOSAL | finalise only after PQ-1, PQ-3 … PQ-5 |
| F-4 | **Fail-closed founding date changes accepted behaviour:** once P3 lands, existing organisations without a founding date can record **no** Governance act (S3-1b, S3-1c, S3-1d were accepted without this). Existing Governance PostgreSQL tests need a founding date in their setup | VERIFIED consequence | state it in P3's acceptance; P3 includes the test fixture change |
| F-5 | The founding-date read inside the decision lock must use the organisation's own database (D-339); Organisation's store is in that database, so it fits | VERIFIED | keep |
| F-6 | P1 → P2 → P3 is the right order; P4 waits for PQ-1 B | — | keep |
| F-7 | Organisation needs its own organisation-database migration path and the migration approval control (development and test only) | VERIFIED (`config/organisation_routing.php`) | keep in P2 |

No unnecessary distributed, caching or event infrastructure is proposed. No cross-context table access.

## 11. Recommended business decisions (summary)

| # | Question | Recommendation |
|---|---|---|
| PQ-1 | Who sets the calendar? | **The founding registrar at joining; later an "organisation administrator" office designated by the organisation** |
| PQ-2 | How does Governance count days? | **From 1 January of year 1** |
| PQ-3 | Time zone before the first entry | **Valid from the founding date** |
| PQ-4 | Correcting a wrong time zone | **From now on, with a note** |
| PQ-5 | Uncertain founding date | **The earliest date the evidence proves; never a guessed earlier date; none → Governance refuses** |
| PQ-6 | Membership | **Separate (MEM-06)**, no decision |

## 12. Needed now
- **PQ-1, PQ-2, PQ-5:** they shape P1 and P3.
- **PQ-3 and PQ-4:** low impact; accepting the recommendations avoids a later round.

## 13. Can be deferred
- The settings screen (P4).
- The "organisation administrator" office's exact permission (PQ-1 B), until P4.
- MEM-06.

## 14. Next bounded step
- **First:** the Principal decides PQ-1 … PQ-5.
- **Then:** Session A finalises the PL-13 plan (applying F-1 … F-4), and the Principal approves it.
- **Then:** a separate go for **P1** only.

**Traceability:** D-148, D-160, D-174, D-193 (incl. F-03), D-239, D-276, D-280, D-311, D-336, D-339, D-356, D-369, D-370 · `Day.php`, `UnitsAsAt.php`, `InterimRootUnitsAsAt.php`, `UnitsAsAtContractTestCase.php`, `OrganisationCalendar.php`, `MembershipServiceProvider.php:125-128`, `BootstrapFoundingRegistrar.php`, `FoundingApplication.php`, `config/organisation_routing.php` · plan candidate.
