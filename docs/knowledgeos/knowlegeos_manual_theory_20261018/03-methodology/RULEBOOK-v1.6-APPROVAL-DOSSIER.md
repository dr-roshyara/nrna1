# Rulebook v1.6: approval dossier (package D)

| Field | Value |
|---|---|
| Authority | The Principal's parallel readiness commission 2026-12-03T09:51:24Z §5 ("Do not close findings or make decisions reserved for the Principal"); the decision 2026-12-03T10:47:44Z ("prepare to finish v1.6 first"; reading holds until v1.6 is active) |
| State | **Preparation for a decision. This dossier does not approve v1.6**, authorise synchronisation or activate it. **v1.5 is the rulebook in force.** The Governance Engineer closes no finding here; every open item stays open until the Principal decides it |
| Text under decision | `RULEBOOK-v1.6-DRAFT.md` (sha256 `92d0c786…575169dd`, the fifth-round text with the record corrections of `0b7a82775`), with `RULEBOOK-v1.6-TRACEABILITY.tsv`, `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` and A6 (`RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`) |
| Checks | `checks/check_v16_approval_dossier.py` D1–D13, committed RED first (`9892e1cfa`); the gate states in §1 are read from `checks/check_v16_start_preconditions.py` |
| Labels | [V] checked in the records · [I] the GE's interpretation · **Principal decides** |

## 1. The eight start gates [V: `check_v16_start_preconditions.py`, run for this dossier]

| Gate | What it requires | Who clears it | State |
|---|---|---|---|
| G1 | the approval act recorded ("Rulebook v1.6 approved") | the Principal | blocks |
| G2 | `RULEBOOK-v1.6.md` published, marked APPROVED (target check P-1) | the GE, after G1 | blocks |
| G3 | synchronisation confirmed by an addendum | the Principal, after the GE applies it | blocks |
| G4 | `REVIEWER-INSTRUCTIONS.md` carries the v1.6 duties S1–S11 and loses the X-2 task | the GE, at synchronisation | blocks |
| G5 | `CONSOLIDATION-BRIEF-TEMPLATE.md` cites v1.6 and holds the settlement-verifier commission | the GE, at synchronisation | blocks |
| G6 | `window_briefs.py` and its test cite v1.6 only | the GE, at synchronisation, tests first | blocks |
| G7 | the Principal has reviewed the S0651 coding-test results | the Principal, after the test (§8) | blocks |
| G8 | the activation decision recorded (the first span under v1.6) | the Principal | blocks |

All eight are blocking checks; none can pass before approval. By the decision 2026-12-03T10:47:44Z, **S0685 is a valid activation point**: the consolidation before it is settled (`27ac035ba`) and checked (`983150686`).

## 2. V5-2 to V5-6: design questions left open [V: verification 5 §3; fifth-round submission §3]

None is critical or high. The fifth-round decision (2026-12-03T09:39:13Z) ordered no further correction round. The GE's view [I]: each is a drafting question that the S0651 coding test or later use may answer better than a sixth round, but approving the text with them open is the Principal's call.

| Item | The defect | The question | Who decides |
|---|---|---|---|
| V5-2 | §10 L224: "the two coders' reasons for each disagreement are recorded" is unconditional | must reasons be recorded for every code (as the S0651 test does, Q-A3) or only for disagreements? | the Principal |
| V5-3 | "the stage current" (first detector) is undefined under overlapping windows, between stages, and during theory turns and milestone reviews | how is the first detector fixed in those four cases? | the Principal |
| V5-4 | the reconstruction-miss definition does not admit "present but split or narrowed" | is a split or narrowed carrying a reconstruction miss? | the Principal |
| V5-5 | the locus is in neither the one-code list nor the agreement rule | is the locus coded and measured, and how? | the Principal |
| V5-6 | several raising reviewers may give one finding different classes; "confirmed" or "all" findings unclear | whose class counts, and over which findings? | the Principal |

## 3. V5-7: the change-log grant [V: decision 2026-12-03T09:39:13Z item 2]

- **Decided:** the change-log grant applies to the **S0651 test only**. The fifth-round text made "by the Principal's grant (§7)" a standing rule and cited §7 wrongly (the GE's error, recorded).
- **Wording decided** (2026-12-03T11:03:49Z, option B of `RULEBOOK-v1.6-V5-7-AND-OWNER-OPTIONS.md`): "only where its commission supplies them, each named in the commission by the Governance Engineer", replacing "by the Principal's grant (§7)". It is a **rule-text change** applied at approval, checks first; the draft is unchanged until then.

## 4. Items resolved in part [V: verification 5 §4 item 1]

| Item | State | What remains |
|---|---|---|
| V4-1 | resolved in part | V5-3 (the stage current) |
| V4-3 | resolved in part | V5-4, V5-5 (the miss definition; the locus); disclosed to the coding test as a known defect |
| V4-6 | resolved in part | the check-label defect repeated in R3 (V5-1, since corrected in the record) and V5-8 |
| RES-3 | resolved in part | the search limit is disclosed, not removed: uncited homes and sources are not searched |

**Record corrections, without verification:** V5-1, V5-8, V5-9 and V5-10 were corrected in a corrections-only edit (`0b7a82775`, checks Z1–Z6), authorised by the decision 2026-12-03T09:39:13Z item 1 **without verification**. V5-10's false sentence in correction report 5 stays as written (the report is immutable); OPEN-ISSUES §9 records it.

**Waiting for X-4 and X-5:** NEW-1, NEW-2 and NEW-14 wait for the X-4 and X-5 approval lines, which must state sample sizes, seeds or reasons, spans and reviewers (OPEN-ISSUES §1 item 7). Approving v1.6 does not authorise X-4 or X-5.

## 5. The two unverified owner claims [V: verification 5 §4 item 3]

| Claim | State | GE view [I] |
|---|---|---|
| the theory-turn and milestone placement of the coded measurements | unverified | needs the Principal's reading of §12b/§12c; no record settles it |
| N6-02: "§12 integration, stage 2 (owner: the integration review)" | unverified | stage 2 is the Professor's settlement, as the verifier read it; stays unverified until the Principal decides |

## 6. A6, the severity boundary rule

A6 (high/normal only; `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`) is **proposed and untested**. It enters `REVIEWER-INSTRUCTIONS.md` only at synchronisation, so approval would approve it as text to be synchronised, not as text in force (OPEN-ISSUES §1 item 5). The S0651 coding test is its first test; whether it is adopted, kept proposed or redrafted after that test is the Principal's choice.

## 7. Accepted limitations and what they imply

The decision 2026-12-02T22:19:11Z §6 accepted these "only as limitations of the available evidence, not as validation", and they "must not be represented as successful validation". They are limits of the evidence, not validation:

| Limitation | Implication for approval [I] |
|---|---|
| Workload unmeasured (RQ-11 deferred) | the cost of the new controls (settlement verifiers, second coders, coverage dispositions) is unknown; v1.6 makes no efficiency claim |
| B-01 unmeasured | propagation of the B-01 defect class is not shown either way |
| Part A's acceptance design remains open | the qualifier tool stays advisory under v1.6 (NC-2); no automatic result is authoritative |
| All reviewers, coders and verifiers belong to one model family | agreement and verification are process independence only, not independent model-family validation |

Also carried [V: OPEN-ISSUES §3]: effects inside v1.6 cannot be separated where several changes act on one figure ([P5]); several requirements rest on thin evidence (RQ-04, RQ-05, RQ-06, RQ-07, RQ-13 the Principal's directions; RQ-02 one plant; RQ-10 two consolidations).

## 8. The S0651 coding-test evidence

**Completed and reported** (2026-12-03): `coding-test-s0651/RESULTS-REPORT.md` (`6cb419b6d`). The **Principal's review is pending** (G7).

- **How it ran:** Q-A6 (2026-12-03T11:06:40Z). The item list (`82721bb84`) and stripped items (`433efc381`) were coded by C1 (opus) and C2 (sonnet), fresh and blind, in one symmetric reconciliation round. The GE changed no code.
- **Initial agreement:** class 113/135 (kappa 0.748); reconstruction-miss class 127/134 (0.723); locus 125/134 (0.642); location 129/135 (0.933); consequence 109/135 (0.760); severity with A6 122/135 (0.808); aspects per value 111–134/135 (0.600–0.858). Responsibility 91/135 (0.076) reflects C2's refused access to the change logs, not the rule: S and O are single-coder.
- **After reconciliation, unresolved items:** class 7, reconstruction-miss class 3, locus 7, location 2, consequence 19, severity 7.
- **Disclosed defects:** the locus codes came from the fifth-round draft, not the baseline; rulebook §4 was not granted; C2's initial reasons were generated from templates.
- **The GE proposes no threshold.** Whether each field's agreement is sufficient is the Principal's judgement.

## 9. Synchronisation readiness [V: package C, `e1ca726f2`]

- **Change matrix:** `RULEBOOK-v1.6-SYNC-CHANGE-MATRIX.tsv`, 35 rows.
- **Target checks:** `checks/check_v16_sync_targets.py`. **29** block today (28 for v1.6 and MV-0); 6 pass (S5, which stays no-change until X-4/X-5 approval lines, and NC-1 to NC-5).
- **Drafts:** `RULEBOOK-v1.6-SYNC-REVIEWER-INSTRUCTIONS.md` and `RULEBOOK-v1.6-SYNC-TEMPLATES-AND-TOOLS.md`. They are **unverified**; they are reviewed at approval.
- **MV-0** (the missing v1.5 entry of `METHOD-VERSIONS.md`): **not authorised**; the Principal may authorise it on its own.
- **Dependencies:** approval (G1), with any changes from §2–§5 carried into the drafts first; then a separate synchronisation authorisation; the generator's changes tests first.

## 10. Recommendation [I]

**v1.6 is ready for the Principal's decision.** The condition of **2026-12-02T22:19:11Z §2** (the S0651 coding test completed and reported) is met (§8, `6cb419b6d`). What remains is the Principal's own review of the results (G7) and the decisions listed in `RULEBOOK-v1.6-FINAL-ASSESSMENT.md` §4. The GE recommends taking them in one sitting.

*Earlier state (2026-12-03, before the results): "v1.6 is not ready for approval" while the test was pending.*
