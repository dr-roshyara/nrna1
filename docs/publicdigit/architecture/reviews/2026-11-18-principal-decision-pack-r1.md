# PublicDigit: Principal Decision Pack, R1 (2026-11-18)

**For:** the Human Arb Chief (sole Product Owner and decision-maker).
**By:** Claude (Session A). **This pack decides nothing and authorises nothing.** Recommendations are labelled as such.
**Repository state:** branch `election-flow-updated`, HEAD `ed9f04b12`. Uncommitted files belong to Session B / other sessions and were not touched.
**Scope:** decision preparation and readiness verification only. No implementation, no commit, no backlog status changed.

---

## 0. Disagreements with the commissioning prompt

1. **Commit / mark Done vs. "do not commit".** The standing line asks for commits and Done markings; the prompt forbids commits. The prompt was followed: nothing committed, nothing marked.
2. **"PBDIGIT-355" is two stories** (duplicate ID, tracked in PBDIGIT-374):
   - `PBDIGIT-355-frontend-m1-reference-geography-explorer.md`: the Geography explorer (Session B), **the one awaiting acceptance**;
   - `PBDIGIT-355-decision-creation-guard-misses-s2-facts.md`: a Membership guard gap, open, not authorised.

   Decision D means the explorer.
3. **The review's decision list omits the most urgent decision.** That is **G1-4**: sign the migration baseline and accept PBDIGIT-359.
   - Without it, no Geography or Membership migration may reach production.
   - P-1 option B depends on it.

   **G1-3** (freeze the live legacy application, fee and newsletter code) is also missing. Neither G1-3 nor G1-4 is recorded in the decision record.
4. **Forum Q-D1 to Q-D5 have no written options.** The brief poses questions with considerations only. No options were invented.
5. **Q-G-A is recorded as D-266** (with D-269's S3-1 exception). It is not the older working-direction table in §5 of the readiness assessment, which still says Forum / Newsletter discovery is "not started" (overtaken by D-158).

## 1. Executive summary

- **Five Principal acts unlock most of the next work:**
  - accept Membership S2 (G1-1);
  - sign and accept the migration control (G1-4);
  - decide who the Platform Owner is (P-1);
  - act on the data sources (P-3);
  - freeze the legacy code (G1-3).
- **Governance S3-1a is authorised and ready.** It does not depend on any Geography gate or on Organisation S4. Strictly, it does not depend on S2 acceptance either.
- **Forum and Newsletter decisions are not needed yet.**

## 2. Verified current status

| Item | Verified fact | Evidence |
|---|---|---|
| Geography unit tests | 317 tests OK | run 2026-11-18 |
| ReferenceGeographyPostgres | 186 tests OK | run 2026-11-18 |
| **Geography HTTP feature tests** (the gap the reviewer named) | `GeographyExplorerHttpTest` (10) and `GeographyPublicationsHttpTest` (10): **20 tests, 348 assertions, OK** | run individually 2026-11-18 |
| Membership PostgreSQL cluster | 629 tests OK, 1 deprecation | run 2026-11-18 |
| Database-free set | 1250 tests OK | run 2026-11-18 |
| Architecture suite | 369 tests; **4 failures: the known Election ones (PBDIGIT-358), not passes** | run 2026-11-18 |
| P-2 (PBDIGIT-359) | implemented (`1457bbaf3`, `02ad06219`); **baseline not signed; not accepted** | backlog item |
| P-1, P-3 | unchanged; nothing sent or received for P-3 | readiness assessment §10 |
| G1-2, G1-3, G1-4 | **not recorded** | decision record |

PBDIGIT-359's own tests were not re-run individually on 2026-11-18; its evidence folder dates from 2026-11-16.

## 3. Decisions A to F

### A. G1-1: accept Membership S2

**Source:** decision brief R1, Group 1; `docs/publicdigit/membership/reviews/2026-11-17-membership-s2-acceptance-package.md`.

**The business rule.** The new membership ledger records these facts, and only these:
- admission, renewal, suspension and restoration;
- resignation, now or on a future date;
- a recorded death;
- corrections and annulments;
- exclusions decided by Governance, including future exclusions held until their date;
- group renewals, all members or none.

**MI-15f in practice.** A fact normally takes effect no later than the day it is decided.
- MI-15f was written when there was one exception. D-270 made it **two**: a scheduled resignation and a held future exclusion.
- The tests prove both exceptions, and that every other fact is refused.
- Only the wording is stale (deviation V-1). It should read "no fact other than the two".

**The 200 cap (V-2).** An indivisible group renewal holds at most 200 members.
- Measured: 200 took 0.98 s; 500 took 3.9 s.
- A committee renewing more than 200 members as one act must split it.
- Ungrouped renewals have no limit.

**Exact options:** accept · accept with conditions · reject with findings.

| If you… | Consequence |
|---|---|
| accept | Recorded as a D-number (next free D-287). PBDIGIT-354 can close for its implementation scope. Production stays unauthorised: that still needs PBDIGIT-359 and the Organisation calendar (D-239). |
| return it | Your findings become a repair slice; S3-1e should wait for it. |

Either way, nothing currently running changes.

**Recommendation (not a decision): accept with conditions.**
1. Record the MI-15f reading per D-270.
2. Accept 200 as the release-1 limit.
3. Keep proof obligations P-O-1 to P-O-5 as tracked items, not acceptance blockers.

### B. P-1: who the Platform Owner is

**Source:** PBDIGIT-360; readiness assessment §3.

**The problem.** Someone must appoint the Geography stewards who may publish official geography (D-84). Today the system refuses everyone: safe, but nothing can ever be published.

**Options:**
- **A:** your Identity person reference set in deployment configuration.
  - Simple.
  - No appointment history; changing it is a redeployment.
- **B:** a small append-only Platform record (who, from when, act, evidence), bootstrapped once by an administrator command.
  - Audited.
  - Needs a central migration, so it **depends on G1-4 / PBDIGIT-359**.
- **C:** a legacy global role. Not recommended: not person-evidenced; legacy tables.

**What it blocks:** steward appointments, so every official Geography publication. Browsing and search are not blocked.

**Recommendation: B, decided together with G1-4.** Implementation is a Platform adapter only, test-first; no Geography domain change.

### C. P-3: data sources

**Source:** readiness assessment §3; request package `docs/publicdigit/reference-geography/evidence/2026-11-14-pbdigit346-g8-source-route/`.

| Source | Data | Terms found | Your act |
|---|---|---|---|
| S-1 Unicode CLDR 47 | country / region names de, en, ne | Unicode License V3: commercial use allowed with the notice kept | accept or reject as a source |
| S-2 UN M49 | five regions; country-to-region assignment | non-commercial only; written permission needed | send `request-unsd-m49.md`, or decide that region assignment may wait |
| S-3 ISO 3166-1 | country list and codes | **unknown** (iso.org refuses automated access) | read the terms in a browser, send the request, or license the data |
| S-4 Nepal | provinces, districts, 753 local levels | official government publications | download and supply the documents with URL and date |
| (new) German Länder | not in the initial dataset | not assessed | decide on customer need |

**Responsibilities.** Every file records its URL, authority, retrieval date, SHA-256 and reuse terms (guide 33). Permission evidence is stored next to the file.

**If a source changes or disappears:**
- published positions stay valid (they are immutable);
- a change enters only as a correction revision (D-228);
- a secondary copy (Wikipedia, mirrors) is not competent evidence (D-229).

**Recommendation:**
1. Accept CLDR 47 now.
2. Send the M49 and ISO requests now; external replies are the critical path.
3. Supply the Nepal documents.
4. Let region assignment wait.
5. Decide the German Länder separately.

### D. Acceptance summaries

**PBDIGIT-355 (M1 explorer, Session B)**

| | |
|---|---|
| Requirement | read-only browsing of published geography for signed-in users |
| Acceptance criteria | published facts only; empty state; en/de/ne with the fallback marked; parent / child navigation; browsing never writes; guards pass; Vitest; design check ≤ 91; developer guide |
| Implementation | `fa63f3ad0`; fixes F1–F4 in `99fdd1642`, `4fd091606`, `2ad1a911f`; guides 34–36 |
| Tests | 10 HTTP feature tests OK (2026-11-18); Vitest 15/15 (reported); step-1 mutants killed (reported) |
| Limitations | real place pages untested (no published geography); no real screen-reader session; no Safari; manual test guide prepared, **not run** |
| Outstanding outside M1 | app-wide accessibility findings K1, S1, L1–L5 (reported, not fixed) |
| **Recommendation** | **conditionally accept** the implementation scope; condition: manual test T03–T07 once data is published |

**PBDIGIT-359 (P-2 migration-approval control)**

| | |
|---|---|
| Requirement | a technically enforced gate (G-4 condition) |
| Implementation | P2-a, P2-b, P2-d (`1457bbaf3`, `02ad06219`); operator commands; guide 14 with administrator notes |
| Tests | evidence `docs/publicdigit/platform/evidence/2026-11-16-pbdigit359/`; not re-run individually on 2026-11-18 |
| Outstanding | **your own act:** draft, review and **sign** the baseline manifest (D-254). Session A may not sign it. |
| **Recommendation** | review the evidence, sign the baseline, then accept |

**PBDIGIT-370 (G-M2 screens, Session B), with backend PBDIGIT-369 (`333dc509f`, `2ca91c381`, guide 38)**

| | |
|---|---|
| Requirement | search, publication history, approval status, a place's publications; read-only |
| Tests | per slice RED → GREEN with deliberate bugs caught (reported); 10 publication HTTP tests OK (2026-11-18) |
| Limitations | synthetic data only; date picker (Q-F7) out of scope; type check and lint not runnable (PBDIGIT-376) |
| Record defect | its status line says "DONE" while acceptance is pending (the same wording was corrected in PBDIGIT-355). Flagged, not edited. |
| **Recommendation** | **conditionally accept** the implementation scope; condition: repeat the browser checks on real data. Accept PBDIGIT-369 with it. |

### E. Forum Q-D1 to Q-D5

**Source:** `2026-11-13-deliberation-discovery-brief.md`. Open questions; no written options.

| Question | Business meaning | Blocks |
|---|---|---|
| Q-D2 restricted groups | only Organisation / Governance facts may define a group, never a list kept by the forum | **S5 tactical design** |
| Q-D5 official-answer marker | binds forum content to Governance authority | **S5 tactical design** |
| Q-D4 topics | organisation-defined, system-provided, or both | feeds and following; not the first slice |
| Q-D1 public reading | party membership is special-category data (GDPR Art. 9); needs counsel | later widening; the default stays members-only |
| Q-D3 guest posting | moderation load; data protection | later widening |

Brief R1 Group 4 adds N-1, N-2, A-5 and Q-BR5.

**Recommended sequence:** Q-D2 and Q-D5, then Q-D4, then Q-D1 and Q-D3 with counsel. None is needed before S3 and S4.

### F. Newsletter U-3

**Source:** strategic baseline U-3: "legal: newsletter basis; retention; resignation effective time … `PersonRef` classification; §10 PartG".

**Already decided:**
- per-series opt-out and re-subscription; formal notices unaffected (D-151);
- editors see how many opted out, never who (D-151);
- the audience: members of the scope filtered by the participation rule, plus the capacities a series names (D-213).

**Needs counsel, not architecture.** These are questions, not conclusions:
- the lawful basis for e-mailing members;
- whether Art. 9 applies, since party membership reveals a political opinion;
- whether non-member recipients (D-213 (2)) need consent;
- German rules on commercial e-mail;
- how long newsletter records may be kept;
- the equivalent Nepal rules.

**Present risk:** the legacy newsletter is live today (`OrganisationNewsletterController`, `SendNewsletterBatchJob`). U-3 concerns current sending, not only S6. This argues for deciding G1-3 (freeze).

## 4. Governance S3-1a readiness

1. **Authorised?** Yes: D-269 (parallel exception), D-278 (plan approved), amended by D-276, D-277 and D-280.
2. **Needs S2 accepted?** No; D-269 says so explicitly. S3-1e (wiring Membership's `AuthorityCheckPort`) is better done after G1-1.
3. **Needs Organisation S4 first?** No. D-276 provides an interim `UnitsAsAt` adapter that knows only the root unit.
4. **What works with the interim adapter:**
   - organs attached to the root unit (the central committee);
   - offices, including editor and moderator;
   - tenures and resolutions;
   - root-level authority checks.

   Committees for lower units wait for S4.
5. **Does a Geography gate block it?** No. Governance refers to Organisation's units, not to Geography. Only S3-1c's production migrations depend on PBDIGIT-359; test databases are unaffected.
6. **Approved scope:** plan §3 "In". S3-1a is the pure-PHP domain: Organ, Position / Tenure, Resolution parts; invariants GC, G-I1, G-I4, G-I7.
7. **Outside:**
   - plan §3 "Out": delegation, K-7, S3-2, HTTP / frontend contracts, and any change to the legacy committee code;
   - Organisation, Forum and Newsletter.

**Verdict: ready to start on your explicit go.** Recommendation: decide G1-1 first. It is cheap, and it removes the review load of two contexts in parallel.

**Record defect:** the plan's title still says "PROPOSED", and §9 still asks for approval. Flagged, not edited.

## 5. PBDIGIT-382 and PBDIGIT-384

**PBDIGIT-384** (member-geography TypeError):
- The wrong `MemberId` class is passed in **all three** actions (`MemberGeographyController.php:43, 78, 102`). Only `show` was reproduced.
- No Vue file references the `members.geography` routes.

| Choice | Cost and risk |
|---|---|
| Fix it | small, test-first; invests in a screen D-284 says will be retired |
| Retire it now | no business impact (the screen always fails); needs a new decision bringing D-284's "retire when S4 replaces it" forward |

**Recommendation:** retire the three routes now under a new D-number, test-first.

**PBDIGIT-382** (unknown `/api/v1` paths answer 500):
- The symptom is reproduced in a test.
- **The cause is not established**; the application log could not be read.
- `bootstrap/app.php:145` (`shouldRenderJsonWhen`) is a candidate, not a finding.

**Neither defect blocks S3-1a.**

## 6. Recommended sequence

1. **Your acts:**
   - G1-1;
   - G1-4: sign the baseline and accept PBDIGIT-359;
   - P-1 (B);
   - P-3: accept CLDR and send the requests;
   - G1-3: freeze;
   - the PBDIGIT-384 retirement decision;
   - acceptance of PBDIGIT-355, PBDIGIT-369 and PBDIGIT-370.
2. **Governance S3-1a, then S3-1b to S3-1e**, test-first, one commit and guide per step.
3. **In parallel, once decided:** the PBDIGIT-360 adapter; CLDR draft revisions on a test database; the PBDIGIT-384 retirement.
4. **Later:** S3-2 → Organisation S4 → Forum S5 (after Q-D2, Q-D5 and N-1) → Newsletter S6 (after counsel answers U-3).

## 7. Blockers and dependencies

| Blocked | Blocked by |
|---|---|
| Production migrations for every context | G1-4 |
| Official Geography publication | P-1, P-2, P-3 |
| P-4 and P-5 | Organisation S4 |
| Membership executors | the Organisation calendar |
| Forum and Newsletter | S3, S4, and their own decisions |

**Stale record lines (flagged, not edited):**
- the decision record line 1835 says "Next free: D-280"; the next free number is D-287;
- the duplicate PBDIGIT-355 (PBDIGIT-374).

## 8. Evidence used

- **Documents:**
  - decision brief R1 (uncommitted, by Session B);
  - S2 acceptance package;
  - Geography production-readiness assessment §§3–10;
  - S3-1 plan;
  - deliberation discovery brief;
  - strategic baseline U-3;
  - decision record entries D-151, D-158, D-213, D-266, D-267, D-269, D-276 … D-286.
- **Backlog:** PBDIGIT-347, 354, both 355 files, 359, 360, 369, 370, 382, 384.
- **Code:** `app/Http/Controllers/Committee/MemberGeographyController.php`, `bootstrap/app.php`, `routes/committee/committeeRoutes.php`.
- **Commits:** as cited in §2 and §3.

**Fact / decision / assessment separation:**
- §2 and the "Source" and "Evidence" lines are verified facts;
- D-numbers are existing decisions;
- the lines marked "Recommendation" and "Verdict" are Session A's assessment;
- every option is reserved for the Human Arb Chief.

**Traceability:** D-266, D-267, D-269, D-276 … D-286 · PBDIGIT-347, 354, 355, 359, 360, 369, 370, 374, 382, 384 · decision brief R1 · Development Status Report 2026-11-18 (Session A).
