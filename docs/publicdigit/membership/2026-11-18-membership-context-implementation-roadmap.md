# Membership Context: implementation roadmap and decision brief (2026-11-18)

**For:** the Human Arb Chief. **By:** Claude (Session A).
**Status:** a roadmap and a brief. **It decides nothing and authorises nothing.**
**Built from existing evidence, not a new audit:**
- the S2 acceptance package and D-287;
- PBDIGIT-385;
- the decision brief R1 (Groups 1–2);
- the business-rules baseline Revision 1.2.1 and its reviews (working reference only, D-290);
- the four-context baseline;
- the 2026-11-18 traceability (`reviews/2026-11-18-p-o-1-d177-section12-traceability.md`) and the mutation run.

## 1. In plain language

- **Built and accepted (D-287):** what happens to a membership *after* admission. This covers renewal, suspension, resignation (now or scheduled), death, corrections, Governance exclusions (held until their date) and group renewals of up to 200 members. These are domain rules, application services and a PostgreSQL ledger, proven by tests.
- **Not built, not designed:** **how a person becomes a member.** That is the application, the checks, the recommendation, the decision, the effective date, the card and the placement in a unit. **No screen or route reaches the new ledger yet**, so nobody can use it.
- **Two membership models exist today.** The legacy members, fees, applications and committees code is still routed. Its future is your decision G1-3.

## 2. Roadmap (every outstanding item, by true owner)

**Legend for "without a new decision?":** yes = can proceed now · no = needs a decision first · dep = waits for another context.

| # | Item | Owner | Reference | Status now | Missing work | Depends on | Acceptance evidence | Without a new decision? |
|---|---|---|---|---|---|---|---|---|
| M-1 | P-O-1 rule-to-test map | Membership | PBDIGIT-385 | **mapping done 2026-11-18** | 3 small tests (missing authority answer; `evaluatedFor` ≠ `checkedAt`; `Payment` in the boundary guard) + 2 renames | — | each RED → GREEN | yes |
| M-2 | the real 200 / 201 cap proof | Membership | D-287 | **done 2026-11-18** (already real-limit; "writes nothing" assertions added) | — | — | `PostgresGroupSizeBoundTest` GREEN | — |
| M-3 | P-O-4 full mutation run | Membership | PBDIGIT-385 | **run DONE** (MSI 86 %, 0 skipped; traceability §4); missing tests in **PBDIGIT-388** | tests for the escaped rules found: duplicate person in a group, duplicate target in an annulment group, the exact-boundary group at unit level | — | escaped mutants killed or justified | yes |
| M-4 | P-O-2 `InForceUnrestricted` consumers | Deliberation / Communication | PBDIGIT-385 | open | consumer tests | S5, S6 | consumer property test | dep |
| M-5 | P-O-3 production wiring | Organisation / Governance / Platform | PBDIGIT-385, D-239 | open | calendar; push producer; migration baseline signature | S3, S4, G1-4 signature | executors wired; signed baseline | dep |
| M-6 | P-O-5 retention, resignation timing | Legal | U-3 | open | counsel | counsel | written legal answer → a D-number | no |
| M-7 | real authority answer behind `AuthorityCheckPort` | Governance | D-238, S3-1e | interim adapters | Governance S3-1 | **S3-1a authorisation** | S3-1e contract test | no (your go) |
| M-8 | Governance producer of pushed parts | Governance | D-257, S3 | Membership side done | producer, relay | S3 | end-to-end push test | dep |
| M-9 | organisation calendar (executors) | Organisation | D-239 | not built | S4 calendar port | S4 | executor wired test | dep |
| M-10 | Person and PersonRef | Identity | D-244, PBDIGIT-349 | dev / test only; I-3 not accepted | acceptance; production authorisation | your decision | Identity acceptance | no |
| M-11 | **application journey** (§3) | Membership + Governance + Organisation | baseline §4 (working reference) | **not designed** | tactical design, then build | decisions in §4; S3; S4 | accepted design (EP-01) | no |
| M-12 | member and administrator read contracts | Membership | P-14 | none | read models and contracts first, then screens (Session B) | M-11 partly | accepted read contract | partly (S2 facts could be read now) |
| M-13 | legacy membership / fee / application code | Membership (legacy) | G1-3, X-8, F-1 (PBDIGIT-386) | live and routed | a freeze decision, later retirement | **G1-3** | recorded decision | no |
| M-14 | fees and payment facts | Finance | baseline §3.8 (working reference); D-163, D-146 | legacy fees in Membership | Finance discovery | A-7, D-132, F-1 … F-8 | Finance design | no |
| M-15 | migration and production readiness | Platform | D-288, D-289, PBDIGIT-351 | baseline unsigned | production evidence; signature; restore drills | you; the production operator | signed baseline | no |

## 3. The missing business capabilities (assessed, not designed)

| # | Capability | Business owner | Dependencies |
|---|---|---|---|
| 1 | application submission (draft, submit) | Membership | Identity PersonRef (M-10) |
| 2 | completeness checking | Membership (step); **who may check: Governance** | A-1, D-149 |
| 3 | recommendation and approval | the competent body (Governance); recorded by Membership | A-1, A-2, D-149, D-167 |
| 4 | admission decision and effective date | Membership records the Admit fact; authority from Governance | S2 already has `decideAdmit` and the term rule (D-177 §3) |
| 5 | membership confirmation / digital card | Membership | design needed; no decision exists |
| 6 | workflow versions and traceability | Membership (versions); the organisation's rules decide the stages | **B-2** (fixed stages or "not required" by rule), D-218 (3) |
| 7 | placement after admission | **Organisation** (the act), on Governance authority | **C-2**, D-172, D-114 (root unit), S4 |
| 8 | durable admission → placement coordination and recovery | Membership's process manager calling Organisation | **A-3 / Q-207** (a new contract against D-207), S4 |
| 9 | former-member rules | Membership (standing) + Deliberation / Communication (access) | S5, S6; K-4 |
| 10 | member and administrator read capabilities | Membership (read models) | P-14; directory: **B-5** and counsel (special-category data) |

The design may not assume:
- **every organisation follows one fixed workflow** (B-2);
- **a higher committee takes over automatically** (D-167, C-1);
- **the admitting body may also place the member** (D-172, C-2).

## 4. Decision brief (your decisions, in plain language)

**G1-5, the business-rules baseline. DECIDED 2026-11-18: D-290, Option A (working reference only).** Every rule enters by its own decision.

**C-1 / A-2, acting responsibility (D-167). DECIDED 2026-11-18: D-291, Option A** (only by an adopted rule or a designation; otherwise `Undetermined`). *The analysis below is kept as history.*
- *Automatic takeover:* when a ward has no committee, the next committee up decides automatically. This is simple, but **D-167 removed exactly this default**, because it creates authority nobody adopted.
- *By rule or designation (A-2 / A-2b):* a higher committee acts **only** where the organisation's adopted rules say so, or a competent body has designated it, recorded in Governance. PublicDigit may offer an optional rule template.
- **Recommendation:** by rule or designation. Applications in units without a competent body then wait, which is safe.
- **Blocks:** Governance designations (S3), the application journey.

**G1-3, legacy functionality.**
- *Freeze:* it keeps running, gets no new features, only security fixes, and is retired when the new model reaches parity.
- *Retire now:* members and administrators lose working screens before replacements exist.
- *Keep developing:* PublicDigit grows a second membership model.
- **Recommendation:** freeze. **Open:** whether "freeze" also stops live sending of the legacy newsletter (U-3).
- **Blocks:** nothing technical. It prevents divergence.

**Admission and placement.**

| Q | Question | Business consequence | Conflict with accepted decisions |
|---|---|---|---|
| A-1 | who owns the application steps, and who decides who may perform them? | if Membership owns both, configuring a committee could grant power | D-1a, D-149 (configuration creates no authority) |
| A-2 / A-2b | acting responsibility (above) | invented authority vs. waiting applications | D-167 |
| A-3 / Q-207 | may the admission process request placement from Organisation through a new port? | without it, admitted members wait in the root unit until placed | **D-207** says "no new Membership → Organisation contract" (Q-207 asks whether that is applicants-only) |
| B-1 | can an incomplete application be returned, and withdrawn? | applicant fairness; committee workload | none |
| B-2 | fixed stages for everyone, or "not required" by the organisation's rules? | a small association admits by one decision; a party needs all stages | D-218 (3) puts the organisation's rules above product principles |
| C-2 | automatic placement in the chosen unit at admission? | members expect to land in their ward at once | **D-172**: only if the admitting body is competent to place, else the root unit |

**Recommended order:** ~~C-1 / A-2~~ (D-291) → G1-3 → A-1 → B-1, B-2 → C-2, A-3 / Q-207. The last two are needed with Organisation S4.

## 5. Recommended sequence (unchanged order D-266)

1. **Now, without new decisions:** M-1 and M-3 (small test-first fixes).
2. **Your decisions:** G1-3 (§4). C-1 / A-2 is decided (D-291).
3. **Governance S3-1a, on your explicit go** (D-269, D-278).
4. Organisation S4 (calendar, units, placement contract).
5. Application-journey tactical design (EP-01) once §4 is decided; then build.
6. Read contracts, then screens (P-14).
7. Integration and production readiness (M-5, M-10, M-15).

**Traceability:** D-167 · D-172 · D-207 · D-238 · D-239 · D-244 · D-257 · D-266 · D-269 · D-278 · D-287 · D-288 · D-289 · D-290 · PBDIGIT-349 · PBDIGIT-351 · PBDIGIT-354 · PBDIGIT-385 · PBDIGIT-386 · P-14 · U-3.
