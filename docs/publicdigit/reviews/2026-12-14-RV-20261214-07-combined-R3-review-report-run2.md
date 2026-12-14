# RV-20261214-07 (combined R3, with Amendment 1): independent review report

**To:** the Principal, directly  
**Reviewer:** PD-Reviewer (AST-023), a fresh subagent started by the `/role-pd-reviewer` skill session (AST-022)  
**Date:** 2026-12-14

**Verdicts in brief** (each is an opinion; none is an approval or a Build Authorisation):
- **S1, protocol Rev 4: ACCEPT WITH FINDINGS.** Three MAJOR findings (F-01, F-02, F-03) need correcting before the protocol is put in force.
- **S2, PBDIGIT-455 plan Rev 3.1 (pinned): REVISE AND RESUBMIT.** The merge contract can show unmerged work as merged. There is no rule for existing stories and decisions. The recovery step can revert committed content.
- **S3, PBDIGIT-456 plan Rev 1.0: ACCEPT WITH FINDINGS.** One MAJOR finding: the risk statement for option (b) is wrong, so the steward's local observation data can be lost. It must be corrected before any Build Authorisation.
- **Question 19 (AC-19b): sound and sufficient for static references in both directions,** with conditions (F-13). PD-Architect's confirmation is still pending.

---

## 0 · Checks before the review

**Activation check: ACTIVATED.**
- **Scope:** Stage 1, independent review. **Date:** 2026-12-13.
- `.claude/platform/registry.yaml` shows AST-022 (line 464) and AST-023 (line 479), both `adoption: verify` with `entry_approved: 2026-12-13`.
- The Role Activation Act is `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md`: issued by the Principal, Stage 1. Its RB-17 condition is marked satisfied.
- Neither the act nor the registry records a hash for the agent file, so there was no hash to compare.

**Commission check: VALID, used unchanged.**
- The commission is `docs/publicdigit/reviews/2026-12-14-RV-20261214-07-combined-R3-records-protocol-455-456-commission.md`, Revision 2, with Amendment 1.
- It names the artefacts with full SHA-256 for S1–S3, the stories, the register and the Amendment 1 input, plus the scope, out-of-scope items, questions 1–19 and the authors.
- The Principal's approval is recorded in it ("yes, approve and file the combined review"). Amendment 1 rests on D-607 ("yes, record it as D-607 and add the note").
- **Conflict recorded:** PDGE drafted the commission and wrote S1, both stories and the register's effect lines. I treated the commission's framing and every PDGE source as non-independent. I continued because the Principal's approval is recorded.

**Independence declaration.**
- **I hold no author context.** I am a new agent and carry nothing from earlier agents. *This is self-reported; I cannot verify it.*
- **I am read-only by tool restriction** (Read, Grep, Glob). *This is a fact.* I wrote, changed and ran nothing.
- **I cannot verify any hash.** I have no shell, so every hash below is **source-declared**.
- **Disclosed by the invoking session:**
  - It ran RV-20261214-01, -02, -03, -05, -06 and -08, and a first run of RV-20261214-07, each through other fresh agents.
  - It holds the report of that first RV-07 run and deliberately did not pass it to me. I have not seen it.
  - It relayed some reports to PDGE and PD-Architect. It did not run RV-20261214-04. It had no part in authoring S1, S2, S3 or the Amendment 1 input.
- **P-1 of RV-20261214-02 is still unresolved:** does a subagent count as PD-Reviewer? Procedure step 3 expects a new top-level session opened by the Principal. Here the top-level skill session is not new to this review; only the agent is.
- **A possible indirect channel:** S2 Rev 3.3 and the architecture DRAFT Rev 1.1 say they answer "the principal reviewer's findings 1–3". I cannot tell whether those findings came from the first RV-07 run. I reviewed the sources only.
- Independence is not proven by this document.

---

## 1 · Review identity

| | |
|---|---|
| Review | RV-20261214-07, Revision 2 + Amendment 1 |
| Reviewer | PD-Reviewer (AST-023) |
| Date | 2026-12-14 |
| S1 author | PDGE |
| S2 and S3 author | Session A, as PD-Implementation-Engineer |
| Amendment 1 input author | PD-Architect |

## 2 · Commission

- **Scope:** S1–S3 in full; their consistency with each other and with D-598 … D-605; D-607 and question 19.
- **Out of scope:** implementing anything; Stage 3c Rev 2; PBDIGIT-452; deciding any open question.
- **Tier:** R3. I do not challenge it.

## 3 · Source register

| Source | Version, hash (all source-declared) | Status | Inspected |
|---|---|---|---|
| S1: protocol Rev 4 | `87c68f537`, `7bac9015…08be0c4` (working tree said to match) | DRAFT, not in force | in full |
| S2: 455 plan **Rev 3.1, pinned** | `fe55f0d4…dbebf` (commit `12b9a104c`). Exported copy in the scratchpad: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/cee6fd25-597e-46de-a73b-e3c70ce8468a/scratchpad/rv07b/S2-pinned-rev3.1-fe55f0d4.md` | PROPOSED | in full |
| S2: 455 plan **Rev 3.3, working tree** (the plan revision Amendment 1 asks to be named) | commit `f790660f0`, `af626a826592f05085d451bc97eb7ddf2a6431b6dd7f7ff2adb03f8b8599512b`. Rev 3.2 was `65df8ba53` | PROPOSED | §13.4, status line, slice row, row 12b, AC-19b, revision notes only. "Nothing else changes" was **not verified byte by byte** |
| S3: 456 plan | `aa1a7d7e8`, `83a21a7a…316d3` | PROPOSED | in full |
| PBDIGIT-455 story | `f8c74142…a4c6` | input | in full |
| PBDIGIT-456 story | `dc4149dc…54c1` | input | in full |
| Register §11.366–§11.377 | pinned `b0739168…165fb`; working tree `8bbfa362…074b` (adds D-607) | authority | working tree, lines 3536–3626 |
| Amendment 1 input: architecture DRAFT | pinned Rev 1.0 `e2d85fa8…3a53` (`60a82eb66`) | DRAFT | working tree, in full. **CONFLICT**, see below |
| PD-Architect boundary review and two confirmations | prefixes only | inputs | **not inspected.** N-1, N-2 and C-1…C-3 assessed as restated in S1 and S2 |
| Code baseline | prefixes only | baseline | read: `publicdigit-backlog.php`, `settings.json`, `.husky/post-commit`, `scripts/observations/git-hooks/post-commit`. Also read, to test claims: `development-status-sync.sh`, `test-presence-observer.php`, `session-changes-logger.sh`, `claude-code-trigger.sh`, `.gitignore` |
| Mandate, activation act, RB-17 procedure | — | governing | read |

**Source conflicts:**
1. **The Amendment 1 input.**
   - The invoking session said the working tree fully matches `e2d85fa8…`.
   - But the file I read says it is **Rev 1.1**, which "changes that hash" (lines 5–10 and 260). So either the file changed after launch or the declaration is wrong. I cannot tell which.
   - The §5a body is stated to be "kept as written" (line 228). I assessed the §5a text as shown, together with S2 Rev 3.3 §13.4.
2. **A missing report.** Rev 1.1 cites a closure report, `docs/publicdigit/reviews/2026-12-14-pd-architect-closure-of-principal-reviewer-findings-automation-architecture.md`. Glob finds no such file. PD-Architect's "confirmation with four conditions" of §13.4 is therefore **not verifiable**.

## 4 · Work inspected
As in the source register. I ran no tests. No test results were offered as evidence.

## 5 · Verification performed
Reading and searching only.
- **Effect lines:** a Grep count of `Effect: ` in the register returned **2**, verified.
- **Code claims** were checked as stated in each finding.

---

## 6 · Findings

### F-01 · MAJOR · S1, the register: whether an effect follows from the Principal's words cannot be checked for most decisions
- **Defect:**
  - The protocol makes the R3 sample the only check on meaning (S1 §3.3a lines 114–119; G-4 line 203 checks only that provenance is non-empty).
  - The register's provenance cells mostly record **answer labels without the question or option text**: D-601 "Records role only (Recommended)"; D-603 "Accept all three (Recommended)", "Approve the rule (Recommended)"; D-604 "Authorise correction (Recommended)", with the question cut short at "May I add a separate correction entry…"; D-605 "Per step", "Visible merges".
  - D-602 and D-603 (5)–(7) adopt a pasted reviewer text "where PDGE agrees", which puts the choice of content with the author.
  - Only **two** formal effect lines exist in the whole register (D-601, D-604; verified). The commission's "at least ten effect lines" cannot be met as formal lines; I sampled the effect statements of the decisions instead (§Q1).
- **Impact:** the mandatory D-603 test can be carried out only partly. Machine-binding meaning is set by PDGE's wording.
- **Required outcome:** the protocol requires each provenance cell to record, or point to, the exact question and option text, and to mark which parts were filtered by PDGE's agreement.
- **Author:** PDGE. **Decision owner:** the Principal.
- **Closure:** a fresh sample shows every effect evident from recorded text.

### F-02 · MAJOR · S2 §6.5 (S1 T-10/T-11 inherit it): the merge contract can show unmerged accepted work as merged
- **Defect:**
  1. The acceptance effect (T-10) names no accepted commit.
  2. "Second parent is the tip of, **or reachable from**, the branch" (S2 §6.5) admits a merge of an older commit on the branch. Later commits on the branch stay unmerged, yet the slice becomes `merged`.
  3. The fallback to matching the merge subject `Merge branch '<branch>'` is inference from editable text. It contradicts "never inferred" and PF-21 ("infer a merge from a matching … commit subject").
  4. "Must come after the acceptance effect" has no defined order between a register commit and a merge on another branch. If PDGE records the acceptance after the merge, the merge is missed.
  5. The target branch is never named. The start record has no target field.
  6. Who made the merge is not checked, which S1 T-11 requires ("the Principal or on the Principal's authority").
- **Impact:** Q7 is answered "yes, possible". G-16 relies on `merged`, so the qualifier the Principal relies on before a DONE effect can be false.
- **Required outcome:** the acceptance names the accepted commit. A merge counts only if it contains that commit. Branch commits not contained in the merge are reported. Ordering is defined. The target is named. Merger authority is either checked or disclosed as unchecked.
- **Authors:** PDGE (S1 T-10/T-11); Session A (S2 §6.5).
- **Closure:** fixtures for a partial merge, commits added after acceptance, an effect recorded after the merge, and a forged subject.

### F-03 · MAJOR · S1 and S2: no rule for bringing existing stories and decisions under the new model
- **Defect:**
  - D-598 has no effect line, so under replay PBDIGIT-455 has no authorisation.
  - D-601's effect is superseded.
  - D-604's effect lacks `Stages required:`, so S2 G-14 would refuse PBDIGIT-456's only valid authorisation (S2 §6.3, §6.4).
  - About 301 stories carry hand-kept statuses, including the 46 lines D-598 (3) keeps. The replay of a story with no effects gives PROPOSED.
  - S2 §9's legacy exemption covers template checks only (line 291). It does not say whether `--apply` overwrites these statuses, refrains, or reports `[status-disagrees]`.
  - Illustration: the PBDIGIT-456 story still reads "PROPOSED … not authorised" and "Q2: none yet", despite D-601 and D-604.
- **Impact:** the first `--apply` would rewrite or falsify recorded status (for example, DONE stories becoming PROPOSED). Otherwise there is mass noise with no rule for which side prevails.
- **Required outcome:** a protocol rule, decided by the Principal, for adopting the existing estate (a baseline status decision, or re-recorded effects), plus plan tests for it.
- **Authors:** PDGE and Session A. **Decision owner:** the Principal.
- **Closure:** fixtures where a legacy story is handled as decided and never silently rewritten.

### F-04 · MODERATE · S1 §3.4b–d and S2 §6.4: per-slice semantics are incomplete
- **Defect:**
  - T-8's starting state is a story-level state (`plan accepted`). Slice 2's starting state, "not authorised", is not in the vocabulary.
  - The least-advanced derivation is undefined when slices are unauthorised, and for ties. T-12b's "last required slice" suggests an order.
  - BLOCKED is not defined as an overlay on per-slice states. What happens to a slice event that arrives while the story is BLOCKED? A blocker on slice 2 marks the whole story BLOCKED (S2 §6.4).
  - Build-only work items cannot be represented (T-8 requires `plan accepted`), but G-14 does not say they are refused.
- **Impact:** G-12 refusals or nondeterminism in real cases (Q3, Q4, Q5).
- **Required outcome:** a per-slice state vocabulary with an initial state, a defined ordering and tie rule, a stated relation between BLOCKED and slice events, and an explicit statement on which stage combinations are allowed.
- **Authors:** PDGE and Session A.

### F-05 · MODERATE · referral (S1 and S2): automatic application at commit was dropped without a recorded decision
- **Defect:** D-598 (1) and the 455 story (§3 and AC-8) require effects to be applied automatically "at every commit and session end". D-603 (2) makes only session-end hooks check-only. The plan writes only at the deliberate EV-11 step (S2 §4.2), and no decision disposes of application at commit.
- **Impact:** the Principal's stated objective ("We must have a automatic process") would be delivered as automatic checks plus a manual apply step.
- **Required outcome:** an explicit Principal disposition.
- **Author:** PDGE, to put the question.

### F-06 · MODERATE · S2 §8 R1, R2, R6: the safety mechanisms are weaker than the protocol promises
- **Defect:**
  - **R6 can revert committed content.** If the partly written files were committed (HEAD moved), the rerun's "otherwise revert" writes the old content over the committed state. A target at its after-hash is not treated as foreign.
  - **R2 leaves a window.** Between the final check and the rename, editors that take no lock can still change a target. The lock lives in the per-worktree git directory. S1 §3.8 (1)–(2) promise more than this.
- **Required outcome:** resolve the journal against HEAD's content, and disclose or close the residual window.
- **Author:** Session A.
- **Closure:** RED fixtures for both cases.

### F-07 · MODERATE · S2 §13: shared hook behaviour changes outside the D-603 (1) approval route
- **Defect:**
  - Slice 455-1 changes `development-status-sync.sh`, the body of a Stop hook that runs in every session (`settings.json:106`).
  - Slice 455-5 makes the todo and status scripts check-only, which stops all Stop-hook writes. Both are at tier R1/R2.
  - Only slice 455-7 is routed for the Principal's shared-hook approval.
- **Required outcome:** the Principal decides whether hook-body scripts count as shared hook configuration, and the plan routes them accordingly.
- **Author:** Session A. **Decision owner:** the Principal.

### F-08 · MAJOR · S3 §6: the risk statement for option (b) is wrong; local observation data can be lost
- **Defect:** the plan says the file "then becomes ignored everywhere; local copies stay". My inference from git semantics, **not run**:
  - When another worktree or clone checks out or merges the untracking commit, git **deletes** the file there, or refuses if the file is locally modified. The plan's own A-9 records 20 worktrees.
  - In the main tree, checking out any commit from before the untracking makes git overwrite the ignored local file, because git treats ignored files as expendable. Switching back then deletes it.
- **Impact:** the four months of local observations behind Q-456-2 can be lost. T1 and T6 test only a single fresh fixture.
- **Required outcome:** restate the risk; add fixture tests (checkout of an old commit and back; a second worktree); state that Q-456-2's "commit once" choice is what makes the data recoverable.
- **Author:** Session A.
- **Closure:** the tests, run RED and then GREEN.

### F-09 · MODERATE · S3 §4–§5: the planned design cannot make the real failure visible
- **Defect:**
  - `test-presence-observer.php:51–54` ignores the result of `file_put_contents`, prints "observation appended" and exits 0 (verified). A write failure therefore never produces a non-zero exit.
  - T4's fault "observation directory unwritable" cannot produce `post-commit observation FAILED (exit n)`. The alternative fault-injecting copy of the observer would go GREEN while the real failure stays unreported in the planned form.
  - The observer is not in the slice's file list.
  - `|| true` in `.husky/post-commit:5` does not silence stderr, so the premise of the R3 change in §4 row 4 is mistaken.
- **Required outcome:** either the observer comes into scope or the limitation is stated; T4 is built on the real failure mode.
- **Author:** Session A.

### F-10 · MINOR · S2: stale and inconsistent text
- §14 (line 463) and §16 (line 511) cite protocol Rev 3.
- The §13.2 header and AC-18 say "G-1 … G-17", but G-18 is tested.
- The start-record identity includes a date, yet `[start-duplicate-seq]` means "two files with one identity", which is impossible for file names. Which record is "latest" across dates is undefined.

### F-11 · MINOR · S2: TDD gaps
- No planted fault for R4 or R7.
- Isolation from the clock and timing is not stated (the R1 10-second wait, the R7 timestamp, the two-process test).
- AC-19's forward-direction limits are not stated, unlike AC-19b's L-1 … L-5.

### F-12 · MINOR · S1 and S2: two controls are stated but not enforced, and this is not disclosed
- Whether a blocker qualifies under D-603 (4) is judgement, and nothing samples blocker records the way effect lines are sampled.
- Any session can run `--apply`. Nothing enforces "records role only"; the plan does not say so.

### F-13 · MINOR · question 19, AC-19b (§5a and Rev 3.3 §13.4): conditions
1. The one-off runtime run (with `.claude/scripts/` moved aside) will fail the AC-19b test itself and the tooling tests. The comparison with the baseline must allow for this.
2. Layer B refuses **any** `.claude/` string. That is wider than D-607 (2)'s "records tooling" and needs confirming.
3. `bootstrap/cache/` is excluded as "not a source", but it is tracked (git status) and loaded at runtime.
4. No planted fault is placed in a JS, Vue or Blade file. Blade text is `T_INLINE_HTML`, which Layer B cannot see; Layer A still catches tooling paths.
5. Deriving "every declared function name" will produce false positives if generic names are added to the tooling. Today only `publicdigit_backlog_*` exist (verified).
6. PD-Architect's confirmation is pending (§13.4 (8)), and the closure report is missing.

### Observation, outside the commission's scope
`.claude/scripts/session-changes-logger.sh:40–45` is a PostToolUse hook that runs `sed -i` on tracked `.claude/plans/*.md` in every session. It is a further hook that writes tracked files in the shared tree, covered by neither 455 nor 456 (a remaining path under Q9). I recommend a backlog item, not a widening of either story.

---

## 7 · Architecture assessment
- The records tooling is kept outside the 13 contexts and is not a fourteenth context (S1 header and §3.1 (7); S2 A-11, AC-19, AC-19b; DRAFT DA-1).
- Ports and adapters are sound in intent (S2 §7).
- D-600 conformance is good. Every write is limited to the record lines and generated blocks, and DONE needs a Principal effect.
- The residual risk is meaning: PDGE's effect wording becomes binding (F-01, G-13).

## 8 · Requirements assessment
- The criteria trace to the decisions.
- Gaps: F-03 (adopting existing records), F-04 (slice semantics), F-05 (application at commit).

## 9 · TDD assessment
- The plans specify RED first, behavioural stubs, planted faults, the J-condition silence tests and hermetic fixture repositories.
- Gaps are listed in F-09, F-11 and F-13.
- No RED or GREEN evidence exists yet. This is planning only.

## 10 · Commission compliance
- I reviewed within scope and decided nothing.
- S2 was reviewed on its pinned Rev 3.1. Rev 3.3 was used for question 19, as Amendment 1 allows.

---

## Answers to questions 1–19

### Q1 · Effect lines sampled against their provenance
Only 2 formal effect lines exist, so I sampled 15 effect statements, including D-601 and D-604. All are read from the working tree.

| # | Effect | Provenance | Evident from the Principal's words? |
|---|---|---|---|
| 1 | D-601 `Effect: PBDIGIT-456 → AUTHORISED (planning only)` | "Plan now (Recommended)" | **Yes.** Non-canonical form |
| 2 | D-604 `Effect: PBDIGIT-456 → AUTHORISED (plan)` | "Authorise correction (Recommended)"; question cut short | **Needs interpretation.** The wording and limits depend on the unrecorded question. It also lacks `Stages required:` (F-03) |
| 3 | D-601 (2): the records role "applies and commits" | "Records role only" | **Needs interpretation.** This is why Q-455-1a is open |
| 4 | D-601 (3): "settled by D-599" | none cited | **Needs interpretation.** PDGE's inference |
| 5 | D-598 (1): process details (effect lines, at every commit, CI) | a quote plus "yes, expand 455" on an unrecorded proposal | Core yes; **details need interpretation** |
| 6 | D-598 (4): no hand updates | "we should not update the stories…" | **Yes** |
| 7 | D-600: the principle | verbatim | **Yes.** The elaboration sentences are not marked verbatim and need interpretation |
| 8 | D-602 (1)–(2) | a pasted assessment, "where PDGE agrees" | (1) yes; **(2) the sequence needs interpretation**; PDGE filtered the content |
| 9 | D-603 (2): interim apply control | "Accept all three" | **Not verifiable** from the row |
| 10 | D-603 (4): the blocker rule | "Approve the rule" | **Not verifiable** from the row |
| 11 | D-605 (2): per slice; ordering only from the decision's words; DONE condition | "Per step" | **Needs interpretation** ("step" read as "slice"; extra clauses) |
| 12 | D-605 (3): visible merges; slice stays "build accepted" | "Visible merges" | Core yes; **the consequence needs interpretation** |
| 13 | D-605 (5): routing | none | PDGE's procedural addition |
| 14 | D-607 (1)–(2) | "adopt the responsibility map and add the reverse test", confirmed directly | **Yes.** The placement details are procedural |
| 15 | D-599 as a whole | "pasted verbatim", text not in the row | **Not verifiable** from the register alone |

### Q2 · Is the register kept for decisions only?
- **S1 and S2 keep it so.** The automation never writes the register (S2 §4 write set, AC-17, N-7, PF-22), and `→ BLOCKED` effects are refused.
- A human path remains: PDGE could write a non-decision row, and nothing would detect it, because G-4 checks form only.

### Q3 · The transition model
- No ordinary commit changes a status. The exceptions are T-1 (the story file) and T-11 (merges); both are stated. **This holds.**
- DONE can be reached only through T-12a or T-12b. **This holds.**
- The table is not complete: F-04. T-11 is unsound: F-02.

### Q4 · Per slice
- No rule imposes an ordering between slices. The "last required slice" wording only hints at one.
- The least-advanced derivation is sound in principle but incompletely defined (F-04).

### Q5 · Stages
- The table assumes a plan stage before build (T-8) and that work starts at design or plan (T-2). F-04.

### Q6 · Blockers
- Identity, resolution and recomputation (rather than restoration) are sound.
- Restricting edits to the `Resolved-evidence` line is enforced by `[blocker-record-rewritten]`.
- The line between an evidence-backed blocker and one needing a Principal decision is **stated, not enforceable** (F-12).

### Q7 · Can unmerged work be reported as DONE?
- Squash, rebase and cherry-pick merges, and a start record without a branch, all go to G-18. **Good.**
- A partial merge, a stale acceptance or a forged subject can set `merged` (F-02).
- DONE still needs the Principal's effect, but G-16's automated guard can be defeated.

### Q8 · R1–R8
| Guarantee | Mechanism | RED test | Planted fault |
|---|---|---|---|
| R1 lock | specified | yes | PF-14. Lock is per worktree (F-06) |
| R2 stale state | specified | yes | PF-13. Residual window (F-06) |
| R3 atomic write | specified | yes | PF-15 |
| R4 effect identity, idempotency | specified | yes | **missing** (F-11) |
| R5 ordering | specified | yes | PF-3 |
| R6 journal, recovery | specified | yes (fault injection) | flaw: F-06 |
| R7 audit | specified | yes | **missing.** `last-run.txt` is overwritten between runs |
| R8 no staging or commit | specified | yes | PF-7 and N-8 |

### Q9 · Remaining paths
- Apply writing over a non-locking editor between check and rename (F-06).
- Apply output left uncommitted in the shared tree, where another session's broad `git add` could sweep it. `settings.json:197` allows `Bash(git add*)`.
- Recovery reverting committed content (F-06).
- The existing Stop hooks keep writing tracked files until slice 455-5 or 455-7.
- The post-commit write (PBDIGIT-456).
- `session-changes-logger.sh` (the observation above).
- Duplicate effects: S2 says one is "applied once" but does not say which.

### Q10 · EV-10, EV-11 and R-4
- Session-end hooks are check-only by plan (§4, AC-11, N-8, the R8 static test).
- The apply step is auditable only if PDGE uses `last-run.txt` as the commit message, and nothing checks that it does.
- Nothing builds toward R-4. But apply is unrestricted to any session (F-12).

### Q11 · Start records
- The form is sound. The record is honest that it proves a declaration, not an identity (S1 §3.4b; S2 §5.1).
- Identity and the meaning of "latest" are defective (F-10).
- N-2 is applied.

### Q12 · Boundaries
- The tooling stays outside the product contexts, and both directions are planned as tests.
- The forward test's limits are not stated (F-11).
- An observation for PD-Architect: the product autoloads the EKS namespace (S2 Rev 3.3, Layer C). That is outside the records tooling.

### Q13 · Business decisions moved into automation
- None is moved structurally.
- The residual concern is the meaning of effects (F-01) and the narrowing of the automation's purpose (F-05).

### Q14 · TDD
- The 12 required tests are mapped (§13.1 rows 1–12, plus 11a–c and 12b).
- Each of G-1 … G-18 has a negative test; G-9, G-11 and G-13 are shown to stay silent.
- Planted faults are present, with gaps (F-11).
- Tests are isolated from the real repository; isolation from the clock is not stated.

### Q15 · Shared hooks
- `settings.json`, `.husky/*` and CI changes are routed to the Principal for 455-7 and 456.
- Hook-body scripts are not routed that way (F-07).
- Nothing is made blocking. Exit 2 is never used.

### Q16 · S3
- Option (b) solves the defect for the tree where `rm --cached` runs.
- It is unsafe for other trees and for checkouts of older commits (F-08).
- T1 proves only the single-tree case.
- Q-456-1 … 3 are well posed. The steward lane is named inconsistently: "engineering-observations" in the plan, "engineering-verification" in the story.
- S3 is independent of 455; 455's AC-12 depends on it.

### Q17 · Open questions
| Question | Owner | Blocks |
|---|---|---|
| Q-455-1a | Principal, PDGE | operational `--apply` |
| Q-455-9 | Principal | operational use |
| Q-455-11 | Principal | G-15 (455-2 / 455-4) |
| Q-455-12 | Principal | G-2 and the `Base` check (455-2) |
| Q-455-13, the baseline order | Principal | path block (455-5 / operational) |
| Shared-harness maintainer (Z-3) | Principal | 455-7 |
| Q-456-1 … 3 | Principal, after the steward | 456 Build Authorisation |
| Criteria AC-11 … AC-26 confirmation (D-581) | PDGE or Principal | all 455 slices |
| §13.4 scope (root additions, exclusions, L-5) | PD-Architect | 455-1 |
| Stage 3c reconciliation after RV-04 | PDGE | 455-4, 455-6 |
| **New:** adopting the existing estate (F-03) | Principal | 455-2 onward |
| **New:** application at commit (F-05) | Principal | 455-7 |
| **New:** do hook-body scripts count as shared configuration? (F-07) | Principal | 455-1, 455-5 |

### Q18 · Over-claims
- S1 §1b marks F-02 and F-03 "Resolved" (see F-02 and F-04).
- S2 §6.5 says "never inferred" while matching merges by subject.
- S3 §6 says "local copies stay".
- S1 §3.8 (1)–(2) promise more than the mechanism gives.
- The Rev 1.1 input cites a confirmation that cannot be found.
- S1 and S2 are honest that document checks prove nothing about automation.

### Q19 · AC-19b, the reverse isolation test
- **§5a alone was insufficient.** It stated no exclusions and missed the root entry points.
- **Rev 3.3 §13.4** (`f790660f0`, `af626a82…`) is a sound design and sufficient for static references:
  - tracked files only, with exclusions stated and reasoned;
  - four detection layers, including identifiers derived from the tooling;
  - an empty allowlist in effect, with false-positive controls;
  - a planted-fault RED for each layer, with the base kept as a control;
  - non-vacuity counts, so the test cannot pass on nothing;
  - honest limits L-1 … L-5.
- **Together with AC-19,** the dependency rule in S1 §3.1 (7) becomes statically testable in both directions.
- **It does not cover** run-time construction of references, `.env`, behaviour (only the one-off run covers that), or "no product-domain rule", which is judgement.
- Conditions: F-13.

---

## 12 · Decision referrals to the Principal
1. The provenance standard (F-01).
2. The merge contract: name the accepted commit (F-02).
3. Adopting the existing estate (F-03).
4. Dropping automatic application at commit (F-05).
5. Whether hook-body scripts count as shared configuration (F-07).
6. S3: data safety under option (b), and Q-456-2 (F-08).
7. Re-pinning the Amendment 1 input. It is now Rev 1.1 by its own text, and it cites a closure report that does not exist.
8. P-1 (does a subagent count as PD-Reviewer?).

## 13 · Verdicts
| Subject | Verdict | Reason |
|---|---|---|
| **S1**, protocol Rev 4 | **ACCEPT WITH FINDINGS** | No BLOCKER or CRITICAL. F-01, F-02 and F-03 are MAJOR and must be corrected before the protocol is put in force |
| **S2**, PBDIGIT-455 plan Rev 3.1 | **REVISE AND RESUBMIT** | A departure from the default, which allows MAJOR findings with ACCEPT WITH FINDINGS. F-02, F-03 and F-06 mean the plan's own claims (F-02 resolved, R6 safe) cannot be supported. Slice 455-1, including AC-19b, is largely unaffected |
| **S3**, PBDIGIT-456 plan Rev 1.0 | **ACCEPT WITH FINDINGS** | F-08 (MAJOR) and F-09 must be corrected before a Build Authorisation |

No verdict approves, accepts or authorises anything.

## 14 · Completion declaration
- **Read:** the sources listed in §3.
- **Run:** nothing. **Written, changed, committed:** nothing. **Side effects:** none.
- **Not verified:** every hash (all source-declared); the PD-Architect inputs; S2 Rev 3.3 beyond the sections I read; the git behaviour behind F-08 (inferred, not run); the closure report (not found).
- This report is delivered to the Principal, and I stop here.
