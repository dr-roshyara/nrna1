# D-489: DRAFT, AWAITING PRINCIPAL DECISION. S-5 Step 5 plan gates and related questions (PBDIGIT-433)

**Status: DECIDED, see D-489 in the register (the Principal accepted every recommendation, 2026-12-03).** The text below is the draft as it was put to the Principal, kept unchanged as the basis of D-489; its blank decision lines are answered by the register row, not here.

*Original status line:* **DRAFT / AWAITING PRINCIPAL DECISION.** Nothing in this document is decided. It is **not** entered in the decision register. D-489 is the next free number at the time of drafting (register line 3024, "Next free: D-489"; no `| D-489 |` row exists). When the Principal decides, Session A records the decision in the register as a new §11 row, with the Principal's words as provenance, and only as decided.

**Prepared by:** Session A (the implementer of S-5 and the author of the Step 5 plan Rev 1, so **not independent**), 2026-12-03.

**Baseline observed at drafting:**
- **Main tree:** `b42a4bdb2` (other sessions' KnowledgeOS commits since `ad4e79266`; none touches S-5 records).
- **Step 5 plan:** `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md` (last changed `4faea2cce`, sha256 prefix `50ef62847c5203bb`).
- **Independent review:** `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-plan-independent-review.md`, **untracked, not committed**, sha256 prefix `0a647e05a80cc7d9`.
- **Worktree:** `674c1e241`, clean.

**How to read each entry.** Each entry keeps four things apart:
- the reviewer's finding;
- the reviewer's recommendation;
- Session A's assessment;
- the decision required.

The "Decision" line is left blank on purpose.

---

## Part 1: the nine gates (one entry each; not merged)

### S5G-1: Membership published-language +5
- **Reviewer finding:** already decided by D-457 Q-S5-13 (i); parent §6.6 expects "about 12", and Step 4 added 7 (D-473 G1), so 5 more completes it. The baseline holds only `MemberId` for Membership, and the ratchet ceilings are 219/286 (review §5).
- **Reviewer recommendation:** confirm; the ratchet's RED/GREEN at 5.2 proves it.
- **Session A:** agree. The entries are `RecordAttestedMembership`, `RecordAttestedMembershipHandler`, `CommandOutcome`, `ApplicationRefusal` and `AttestedCitation` (a Domain value, disclosed); `RefusalReason` is not listed and is read only as `->value`.
- **Decision:** ☐ confirm ☐ other: ____

### S5G-2: the source of an intent's recording date
- **Reviewer finding (S5R-2, MAJOR):** the conflict is **apparent, not real**:
  - D-457 governs, and its parent §6.4 is option (c) word for word;
  - D-473's Step 4 plan §C (lines 199 and 233) paraphrases Q-S5-6 (d) in a handover note and decides nothing.
  - Options (a) and (b) would add calendar refusals after `open(Running)` that the approved tables do not map, which is parent stop condition §11 (review §6).
- **Reviewer recommendation:** (c), confirmed by the Principal as a dated clarification. No approved text is rewritten.
- **Session A:** agree. The precise question is the reviewer's:

  > "Q-S5-6 (d) as approved by D-457 (parent §6.4): is the recording date frozen into each intent the creating run's single pre-check `today`, passed explicitly to the executor (option (c)), with Step 4 §C item 4 read as forbidding only implicit reuse? Alternatives: (a) a fresh read per intent (§6.4 changed; new calendar-failure mappings needed); (b) one fresh read per run."

- **Trade-offs to record with the decision:**
  - a run crossing midnight records the pre-check day for rows frozen after midnight;
  - "≤ the organisation's today" (D-441 (3)) holds by construction, not by an explicit check (S5R-15);
  - kept intents keep their day when resent later (the purpose of D-457 (d)).
- **Follow-ups if (c) is decided:**
  - a dated entry appended to the Step 4 plan's "Clarifications after approval" (line 529), without rewriting lines 199 or 233;
  - the `PreCheckResult.php:19-20` docblock corrected inside slice 5.4 (S5G-7).
- **Decision:** ☐ (c) ☐ (a) ☐ (b) ☐ other: ____

### S5G-3: surface the verified lock release (D-483 O-2)
- **Reviewer finding:**
  - `Released`, `NotHeld` and `SessionEnded` are informational after a normal return; committed rows and the run state are unaffected.
  - Rev 1 line 185 wrongly says "and in the report of that call".
- **Reviewer recommendation:** yes, **in the call's result only**:
  - not persisted;
  - not in `ImportReport`;
  - never affecting counts or state;
  - phrased as information, never as failure.
- **Session A:** agree; the report wording was my error.
- **Decision:** ☐ yes, with the clarification ☐ no ☐ other: ____

### S5G-4: the G6 fixture redecision
- **Reviewer finding (S5R-10):**
  - (a′) is G6 (a) unchanged plus a real C-2: the Step 4 fixture already establishes the organ through `EstablishOrganHandler` and seeds `CompetenceEvaluation::workedOut`;
  - the competence evaluation is test-supplied;
  - the S-4 precedent builds the handler on the default connection, whereas the plan's "S-4's real wiring" means the routed container path, **which is not yet exercised on PostgreSQL**.
- **Reviewer recommendation:** (a′) with three conditions:
  1. describe it accurately;
  2. resolve the S-4 handler through the container (routed);
  3. add the stop condition "the harness cannot hold the routed Membership ledger".

  Option (b) (`RecordResolutionHandler`) belongs with parent step 7 if wanted.
- **Session A:** agree. The routed-ledger stop condition is real: I have not verified that the harness's routed organisation database holds Membership's tables.
- **Decision:** ☐ (a′) with the conditions ☐ (b) ☐ other: ____

### S5G-5: migration 500600 design
- **Reviewer finding (S5R-7):** sound in principle but incomplete. It lacks:
  - foreign keys;
  - `UNIQUE (organisation_id, package, row_id, seq)` and how `seq` is assigned;
  - CHECK constraints on values;
  - NOT NULLs;
  - a forward-only `down()`;
  - release plus result written in **one** `protect`.
- **Reviewer recommendation:** yes as a design, after the S5R-7 additions. The PostgreSQL behaviour is unverified until 5.1's RED, and a contradiction is a stop condition.
- **Session A:** agree.
- **Decision:** ☐ yes, conditional on S5R-7 in Rev 1.1 ☐ other: ____

### S5G-6: two tripwires pulled forward
- **Reviewer finding:** proportionate, because they guard Step 5's own files. The test file must be named (D-474 clarification 4: `OrganisationImportBoundaryTest` / `OrganisationImportCallerTest`), and "consumer" excludes the adapter and the provider binding.
- **Reviewer recommendation:** yes.
- **Session A:** agree.
- **Decision:** ☐ yes ☐ no

### S5G-7: deviation from parent §10 and the edited accepted files
- **Reviewer finding (S5R-1, S5R-9):** the list is incomplete. Missing:
  - `PreCheckResult`;
  - `ExecuteAttestedImportPostgresTest.php`;
  - the S5G-6 test file;
  - the Step 4 test edits (below).
- **Reviewer recommendation:** accept once the list is completed.
- **Session A:** agree. Verified G3 assertions to be inverted:
  - `ExecuteAttestedImportHandlerTest.php:273-279` (`test_a_pass_reads_today_exactly_once_and_opens_no_run`);
  - `ExecuteAttestedImportPostgresTest.php:104-111` (`test_an_attested_package_in_effect_passes_and_leaves_no_run`).

  Rev 1.1 lists every other Step 4 test that a pass reaches, by name.
- **Decision:** ☐ accept after Rev 1.1 completes the list ☐ other: ____

### S5G-8: full SHA-256 hashes (D-486 O-1)
- **Reviewer recommendation:** yes, plus the full hash before and after every planted fault (the D-477 R42-4 practice).
- **Session A:** agree.
- **Decision:** ☐ yes ☐ no

### S5G-9: review cadence
- **Reviewer finding:** Rev 1 let 5.5 and 5.6 share one review; the Step 4 precedent had a separate review of the step as a whole (D-486).
- **Reviewer recommendation:** an independent review after each of 5.1–5.5, then a review of Step 5 as a whole after 5.6 (which may absorb 5.5's if the Principal prefers).
- **Session A:** agree.
- **Decision:** ☐ per slice 5.1–5.5 + as-a-whole after 5.6 ☐ other: ____

---

## Part 2: separate Principal questions

**Q-A. G3 supersession (S5R-1):**
- **Proposal:** D-473 G3 ("a passing pre-check creates no running run") was Step 4-scoped. For Step 5 it is superseded by parent §6.2 ("`running`: the lock is taken and the pre-checks pass"): a passing pre-check opens a `running` run, through `protect`, before any row is executed.
- **Consequence:** the two G3 assertions above are rewritten in slice 5.4. D-473 and the Step 4 evidence are not rewritten.
- **Session A:** agree. Rev 1's "the existing 19 handler tests stay green" was wrong.
- ☐ supersede as proposed ☐ other: ____

**Q-B. D-486 O-2 (stale header and date texts):**
- **Proposal:** left as historical text, closed with no rewrite. Evidence 27 already left it as written.
- ☐ close as historical ☐ keep as an open observation

**Q-C. The review report commit:**
- **Proposal:** commit `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-plan-independent-review.md` verbatim, with the D-489 record.
- ☐ authorise ☐ not yet

**Q-D. Rev 1.1 (text only):**
- **Proposal:** Session A revises the plan as Rev 1.1, text only, answering:
  - S5R-1 and S5R-3 … S5R-10;
  - S5R-12 … S5R-14;
  - dispositions for S5R-11, S5R-15 and S5R-16.

  It comes with a finding-by-finding traceability table and the diff from Rev 1, for a focused diff check rather than a further full review, unless a new design choice appears; then it stops and returns to the Principal.
- ☐ authorise ☐ require a full second review ☐ not yet

**Q-E. Commits for D-489 and Rev 1.1:** the commission forbids committing them unless separately authorised.
- ☐ authorise committing the D-489 record and Rev 1.1 when done ☐ not yet

---

## Part 3: observations (disposition proposed; not gates)

| Item | Proposed disposition |
|---|---|
| S5R-11 (concurrent identical send can yield `membership_already_recorded` for S-5's own fact) | carried into guide 12 and the Step 7 plan |
| S5R-12 ("already applied" wording) | corrected in Rev 1.1: S-4 returns the original `Appended` |
| S5R-13 (`invalid-input` from step b) | Rev 1.1: pinned as run `failed (integrity)` by a test in 5.3 |
| S5R-14 (stale worktree baseline) | corrected in Rev 1.1, with D-486 O-2 per Q-B |
| S5R-15 (≤ today by construction) | disclosed in Rev 1.1; optional assertion at freeze |
| S5R-16 (holdings read once per run) | kept as proposed |

## What this draft does not do
- It decides nothing and authorises nothing.
- It does not edit Rev 1, the register, code, tests or migrations.
- No Step 5 implementation is authorised.
