# RV-20261214-10: combined R3 re-review report (records protocol Rev 5, PBDIGIT-455 plan Rev 4.1, PBDIGIT-456 plan Rev 1.2)

**To:** the Principal and PDGE, at the same time (D-612 (1))
**Reviewer:** PD-Reviewer (AST-023), a new pd-reviewer subagent started by the `/role-pd-reviewer` skill session (AST-022)
**Date:** 2026-12-14
**Delivery limit:** I cannot send this to both of you myself. It goes back to the skill session that started me, which relays it. PDGE must check the fingerprint and file it byte-exact. It must not alter, filter or reinterpret it (commission §2).

**Verdicts in brief.** Each is an opinion. None approves anything, puts S1 in force, or is a Build Authorisation.
- **S1, protocol Rev 5: ACCEPT WITH FINDINGS.**
- **S2, PBDIGIT-455 plan Rev 4.1: ACCEPT WITH FINDINGS** (up from REVISE AND RESUBMIT).
- **S3, PBDIGIT-456 plan Rev 1.2: ACCEPT WITH FINDINGS.**

The most serious item is **N-01 (MAJOR, S1 and S2).** The status baseline records only each story's status line. It does not record `Stages required:`, slices or the earlier authorisation. In-flight stories, PBDIGIT-455 itself among them, therefore cannot take their next authorised step once the baseline exists.

---

## 1 · Activation, commission and independence checks

**Activation check: ACTIVATED.** Scope: Stage 1, independent review. Date: 2026-12-13.
- `.claude/platform/registry.yaml`:
  - AST-022 (line 464) and AST-023 (line 479) are both `adoption: verify` with `entry_approved: 2026-12-13`.
- Role Activation Act: `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md`.
  - Issued by the Principal, Stage 1.
  - Its RB-17 condition is marked satisfied (§3 update).
- Neither the act nor the registry records a hash for `.claude/agents/pd-reviewer.md`, so there was nothing to compare.

**Commission check: VALID. Used unchanged.**
- The commission is `docs/publicdigit/reviews/2026-12-14-RV-20261214-10-combined-R3-records-rereview-commission.md`.
- It contains:
  - the Principal's approval (line 6–9: "yes, approve and file the combined automation re-review");
  - full SHA-256 values for S1–S3 and I1–I7;
  - the purpose and scope (§1);
  - questions 1–10;
  - the output structure (§7).
- **Conflict, recorded.** PDGE drafted the commission and wrote S1, both stories and the register's effect wording. I treated every PDGE source as non-independent. I continued because the Principal's approval is recorded.
- **Minor gap.** The commission does not name the author of S2 and S3. Both plans name Session A as PD-Implementation-Engineer.
- **Scope.** There is no explicit out-of-scope list. I kept to §1: closure, rulings, new content (S2 every changed section; S1 and S3 delta only) and S1–S2 consistency. I did not re-open what run 2 found sound unless a change affects it.

**Independence declaration (D-612 (2)).**
- **Fresh agent.** I am a new agent and carry no context from earlier agents. *Self-reported; I cannot verify it.*
- **Read-only.** My only tools are Read, Grep and Glob. *This is a fact.* I wrote, changed and ran nothing.
- **Not an author.** I did not write S1, S2, S3, I3 or I4.
- **Earlier part in this subject, disclosed:**
  - **I took no part** in RV-20261214-07 run 1 or run 2. I read their reports only as the inputs I1 and I2.
  - **The invoking skill session did take part.** It started both RV-07 runs through other fresh agents and relayed their reports to the Principal and PDGE.
  - It also ran RV-20261214-01, -02, -03, -05, -06, -08 and the running -09, each through other agents.
  - It did not run RV-20261214-04 and had no part in authoring S1, S2, S3, I3 or I4.
  - All of this is self-reported by that session.
- **On my reading, I meet D-612 (2)'s conditions:** fresh, read-only, not an author, earlier participation declared. The skill session's part is disclosed above.
- **Hashes.** I have no shell, so I could not compute any hash. Every hash in this report is **source-declared**.
- **Independence is not proven by this report.**

---

## 2 · Sources (all hashes source-declared; I computed none)

| # | Artefact | Commit and SHA-256 (as given) | How I read it |
|---|---|---|---|
| S1 | `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev5.md` | `8e379cd7e`, `3932d121…1d78` | in full |
| S2 | `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md`, Rev 4.1 | `1c7e12657`, `aa407f43…be8f` | in full (808 lines) |
| S3 | `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md`, Rev 1.2 | `e4121bac5`, `4aa9c556…0758` | in full |
| I1 | RV-07 run 2 report | `9f2b5206d`, `5ce68684…7aa6` | in full |
| I2 | RV-07 run 1 report | `6fef50d6a`, `9070285f…3a` | in full |
| I3 | the automation architecture DRAFT, Rev 1.1 | `86cd51bfa`, `c482c12f…3c7973` | Rev 1.1 notes and §5a, by search |
| I4 | PD-Architect's closure report and addendum | `86cd51bfa`, `fc46f1e1…a224` | §3 (C-1 … C-4) and §4–§6 |
| I5 | the PBDIGIT-455 story | `b029b8350`, `e4b1c02f…4b26` | in full |
| I6 | the PBDIGIT-456 story | `76e80eb7c`, `dc4149dc…54c1` | in full |
| I7 | the decision register (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`) | `58f2b845…e146` | D-581 (line 3515); D-608 … D-615 (lines 3626–3723) |

**Read beyond the list, to test claims:**
- `.claude/scripts/development-status-sync.php:27` and `.claude/scripts/publicdigit-todo-sync.php:29`: both `require` `lib/publicdigit-backlog.php` (**checked by reading**).
- `scripts/observations/git-hooks/post-commit:16, 26`: the hook body calls `test-presence-observer.php` and `observe.php`, each with `2>/dev/null || true` (**checked by reading**).

**Source conflicts:**
- None seen in the content I read. No file appeared to change while I read it.
- **Not a conflict, but not verifiable:** S2 cites PD-Architect's C-1 … C-4 as `3de91424e`, while the commission pins I4 at `86cd51bfa`. This is probably the report and its addendum committed separately. I could not check commits.

---

## 3 · The closure table

Each finding is measured against the closure check in its own report.

### Run 2 findings (I1)

| Finding | Status | Evidence |
|---|---|---|
| **F-01** provenance | **PARTIALLY CLOSED** | **Done:** S1 §3.3a requires the question and answer verbatim, who worded the question, any part filtered by PDGE, and "wording not kept" before D-608. D-608 … D-614 are recorded in that form.<br>**Not met:** the closure check asks that a fresh sample show every effect evident from the recorded text. My sample of 13 (Q2) finds 4 that need interpretation or go beyond the answer (N-07). The form now makes this *checkable*; the check is only carried out when someone samples. |
| **F-02** merge contract | **CLOSED** | **Contract:** `Accepted: <sha>` at T-10; T-11 by ancestry (A is an ancestor of M's second parent and not of its first; R is an ancestor of M); `Target:`; authority disclosed as unchecked; subject fallback removed. Sources: S1 T-10, T-11 and §3.4b; S2 §5.1, §6.3, §6.5.<br>**Fixtures (S2 §13.1 row 11a), all four required ones present:** partial merge; commits after acceptance; effect after merge; forged subject. PF-38 added.<br>**Residuals:** N-06 and N-10. |
| **F-03** existing estate | **PARTIALLY CLOSED** | **Done:** the closure-check fixtures exist. Row 11d (a)–(e) and PF-32 show a legacy story without later effects is never rewritten, plus `[no-baseline]` and `[baseline-unmapped]`.<br>**Not done:** one element of F-03's own defect is unresolved, namely D-604's missing `Stages required:` blocking PBDIGIT-456's authorisation. The baseline sets it aside but provides nothing to carry `Stages required:`, slices or the authorisation (N-01). |
| **F-04** slice semantics | **CLOSED** | Initial state `not authorised`; ordering and the lowest-slice tie rule; BLOCKED as an overlay with `[event-while-blocked]`; allowed stage combinations and `[stages-unsupported]`. Sources: S1 §3.4b–d; S2 §6.1, §6.4; tests in row 11e. Residual: N-08 (MINOR). |
| **F-05** application at commit | **CLOSED** | D-611 (4) applied in S1 §3.5, S2 §4 and AC-11, and the story §3 and AC-8 annotations. |
| **F-06** R2 window and R6 recovery | **CLOSED** | R6 is resolved against HEAD's content, with a committed-write fixture and PF-29. The R2 window is disclosed, with `[post-write-mismatch]` and the lock in the common git dir. S1 §3.8 mirrors this. |
| **F-07** hook-body scripts | **PARTIALLY CLOSED** | D-613 (1) is ruled. Routed to the Principal: `development-status-sync.sh` (455-1), the 455-5 scripts, and the 456 wrapper. **Not routed** (N-04): `lib/publicdigit-backlog.php`, which both Stop-hook scripts `require` and which 455-1 changes, and `test-presence-observer.php`, which the post-commit hook body calls and which 456 changes. |
| **F-08** S3 data safety | **PARTIALLY CLOSED** | **Plan side complete:** the risk is restated from an experiment (S3 F-10, source-declared, not run by me); (b) is withdrawn; (b2) is recommended; T8, T9, T10 and PF-5 are added.<br>**Outstanding:** the closure check asks for those tests run RED and then GREEN. That can only happen at build. |
| **F-09** S3 failure visibility | **CLOSED** | The observer is in scope and exits 1 on failure; T4 is rebuilt on the real failure (the stream path made a directory); PF-6 added; the `.husky/post-commit` premise is corrected. |
| **F-10** stale text | **CLOSED** | The Rev 3 references, G-1 … G-18 and the start-record identity (story, stage, slice, seq; "latest" = highest seq) are fixed. New staleness is in N-11. |
| **F-11** TDD gaps | **CLOSED** | Planted faults for R4 (PF-31) and R7 (PF-30); clock and timing isolation (§8); AC-19's limits in row 12. |
| **F-12** unenforced controls | **PARTIALLY CLOSED** | Both controls are disclosed (S1 §3.4d, §3.7; S2 §4, §5.2, §15). But S1 and S2 contradict each other on who samples blocker records (N-05). |
| **F-13** AC-19b conditions | **CLOSED** | (1) the expected runtime-run failures are listed; (2) the Layer B width is now Q-455-17; (3) tracked `bootstrap/cache` is scanned; (4) PF-35 and PF-36 added; (5) the generic-name guard; (6) the closure report exists (I4). |

### Run 1 findings (I2)

| Finding | Status | Evidence |
|---|---|---|
| S1-M1 | **PARTIALLY CLOSED** | A legacy story is not written (met). The other half of the check, "D-604 replays consistently with G-14", is made moot rather than met: D-604 is not replayed at all, and nothing carries the information it held (N-01). |
| S1-M2 | **PARTIALLY CLOSED** | The S1 text and rows in the new form exist (met). The recurring independent sampling of effect lines, with a cadence and an owner, is not defined: S1 §3.3a still relies on "the R3 review" (N-05). |
| S1-D1 | **CLOSED** | Plan-before-build cites D-581 (2); I read D-581, and its (2) and (5) support it. BLOCKED's level and qualifier are defined; T-12b is reworded; re-authorisation is added (W-6, open). |
| S1-D2 | **PARTIALLY CLOSED** | As F-07 (N-04). |
| S1-D3 | **PARTIALLY CLOSED** | `[blocker-record-deleted]` is added and tested (row 11c). The sampling owner contradicts between S1 and S2 (N-05). |
| S2-M1 | **CLOSED** | The `--apply` behaviour for stories without events, and its RED tests (row 11d, PF-32). Residual: N-01. |
| S2-M2 | **CLOSED** | The fixtures for a partial merge, a merge before acceptance, and a deleted branch with a crafted subject are all in row 11a. A merge before acceptance gives `[merge-before-acceptance]` (G-18), which has the same effect as the code the check named. |
| S2-D1 | **PARTIALLY CLOSED** | As F-07 (N-04). |
| S2-D2 | **CLOSED** | The required-slice set and the corrected example (§6.4). |
| S2-D3 | **CLOSED** | (1) 455-5 proposed as an operational prerequisite; (2) the window disclosed; (3) revert decided against HEAD; (4) `--new-story` under the lock. |
| S2-D4 | **CLOSED** | One run file per run; `[audit-not-committed]`; PF-29, PF-30, PF-31; the injected clock. |
| S2-D5 | **CLOSED** | D-613 (4): full review for 455-2 and 455-3. |
| S3-D1 | **CLOSED** | The risk is restated; (b) is withdrawn (S3 §2 F-10, §3). |
| S3-D2 | **CLOSED** | T4 is rebuilt; the observer is in scope. |
| S3-D3 | **CLOSED** | N-3 is routed; N-4 has a machine check plus the steward's sample as a precondition; the base is updated. The traceability is slightly stale (N-11). |

---

## 4 · New findings, by severity

### MAJOR

**N-01 · S1 §3.4e, S2 §6.6 and §7: the baseline does not carry what in-flight stories need to move on**
- **Defect:**
  - The baseline records, for each story, the first status line verbatim and a mapped state (S2 §6.6).
  - It does not record `Stages required:`, slice states, open blockers, or the authorising decision of work already under way.
  - Only decisions after the act are replayed (S1 §3.4e; S2 §6.3).
  - `Stages required:` exists only on a T-2 effect, and T-2 runs from PROPOSED (S1 T-2; S2 §6.3).
  - So a story baselined at AUTHORISED or IN PROGRESS has **no way to obtain `Stages required:`**:
    - a new `→ AUTHORISED (plan); Stages required: …` effect would be AUTHORISED → AUTHORISED, which is not in the table (G-12);
    - its first Build Authorisation (T-8) therefore has no required-slice set (G-14 `[stages-unclear]`).
  - A start record whose `Authorised-by` is a decision from before the baseline has no defined place in the replay (S2 §7 (2)). Its check "the effect authorised this story, stage and slice" (§5.1) cannot pass, because that effect is not replayed.
- **Concrete case:**
  - PBDIGIT-455's first status line reads `AUTHORISED · planning only (D-598): …` (I5 line 3), with no bracketed qualifier.
  - Under §6.6's mapping rule it is either `unmapped`, so every later effect gives `[baseline-unmapped]` and no effect form exists to "set its state by effect", or it maps to an AUTHORISED without stages and then stalls as above.
  - PBDIGIT-456 still reads `PROPOSED … not authorised` (I6 line 3), despite D-601 and D-604. The baseline would freeze that known-false status. S2 §15 accepts that hand errors are frozen, and in this case a new T-2 effect does work.
  - The mapping is also undefined for a status line with no bracketed qualifier, and for a qualified `DONE (design)`, which E-10 shows exists.
- **Impact:**
  - Nothing is falsified: the failures are visible refusals.
  - But the model cannot represent the in-flight estate, including the very stories it governs, once the baseline exists.
  - This is the remaining part of F-03 and S1-M1.
- **Required outcome:** a rule, decided by the Principal, and fixtures for an in-flight legacy story receiving its first Build Authorisation after the baseline. Possible rules:
  - (a) the baseline act also records, for each in-flight story, `Stages required:` and slice states; or
  - (b) a defined "baseline correction" effect, from a Principal decision only, that sets state and stages; plus
  - the mapping rules for status lines without a bracketed qualifier, and for qualified DONE.
- **Authors:** PDGE (S1), Session A (S2). **Decision owner:** the Principal.
- **Closure check:** fixture tests in which a baselined `AUTHORISED (plan)` story and an `unmapped` story each reach `build, slice 1` through recorded effects only, with no past row edited.

### MODERATE

**N-02 · S1 G-4 versus S2 §6.3 and §13.2: the provenance check in S1 is not planned in S2, and no machine form exists**
- S1 Rev 5's G-4 requires a machine check (M) that D-608-onward provenance contains the question and answer text, or an exact pointer. S2 checks only that the provenance cell is non-empty (§6.3), and puts F-01 out of its scope (§21.2).
- Neither defines a machine-readable form for provenance. The register's real rows vary:
  - question and answer tables (D-608 … D-614);
  - a Decision and Provenance table (D-615);
  - "(not a question)" (D-608 (5)).
- Every D-608 … D-615 row writes its effect as italic prose (`*Effect:* PBDIGIT-457 is created, PROPOSED`). S2's grammar treats "anything else naming a story" as `[malformed-effect]`, and neither document separates prose effect text from machine effect lines.
- **S1 §4's statement that the plan's "§6.3 – §6.6 and §8 match this revision" over-claims.**
- **Required outcome:** define the provenance and effect forms, mirror G-4 in S2 with a test, and state how prose `*Effect:*` text is treated.

**N-03 · S1 T-8 (W-6) versus S2: slice re-authorisation is in S1 only, and incomplete**
- S2 has no grammar for it (no "supersedes" field in §6.3), no transition row and no test. A second Build Authorisation for a slice already in progress would therefore be refused under S2 (G-12).
- S1's own rule does not say:
  - from which slice states re-authorisation is allowed (can a `build accepted` or `merged` slice go back?);
  - what happens to the earlier `Accepted:` and any merge;
  - which code is raised when a re-authorisation names no predecessor.
- W-6 is honestly marked as a new rule awaiting your acceptance.

**N-04 · S2 slice 455-1, S3 §4: changes to code that shared hooks run are not routed under D-613 (1)**
- `lib/publicdigit-backlog.php`:
  - is `require`d by `development-status-sync.php:27` and `publicdigit-todo-sync.php:29`, which both run from Stop hooks (checked by reading);
  - is changed in 455-1;
  - is not routed for your approval.
- `scripts/observations/test-presence-observer.php`:
  - is called by the post-commit hook body (`scripts/observations/git-hooks/post-commit:16`; checked by reading);
  - gets a new write path and exit code in S3 §4;
  - only the wrapper is routed (S3 header and §4).
- D-613 (1)'s rule says "scripts invoked by shared hooks"; its effect names only "the hook-body changes". The plans followed the narrower wording.
- **Required outcome:** you rule whether code that shared hooks run indirectly counts (recommended: yes, because it runs on every commit or session end for everyone), and S2 and S3 route it accordingly.

**N-05 · S1 §3.3a, §3.4d and §3.7 versus S2 §5.2: who samples blocker records and effect lines is contradictory and has no cadence**
- S1 says "PD-Reviewer samples blocker records at each R3 review of this process". No decision assigning this is cited.
- S2 §5.2 says "nothing samples blocker records … a sampling owner is for the Principal".
- PD-Reviewer acts only on commission, so a standing duty can only work as a required clause in future commissions.
- "Each R3 review of this process" may happen once.
- The recurring sampling of effect lines that run 1 asked for (S1-M2) is still undefined.
- **Required outcome:** a Principal decision on the owner and cadence, written as commission content, and the same text in S1 and S2.

**N-06 · S1 G-18, S2 §6.5: G-18 has no way out**
- "The slice stays `build accepted` until the Principal decides" (S1 G-18; S2 §6.5). But no effect form lets your decision mark a slice merged, and T-12b requires every slice `merged`.
- Any of the following therefore leaves the story **unable ever to reach DONE**:
  - a squash or rebase merge;
  - an acceptance recorded after the merge;
  - any merge into a branch other than the records branch.
- That last case includes main or `postgressql`, which D-610 (1) names as pull-request targets for PBDIGIT-452.
- **Required outcome:** either a Principal-only effect that resolves G-18 (for example `merged, slice k; Merge: <sha>`, with provenance), or a rule that `Target:` must be the records branch. Tie it to the open question on merges into other branches.

### MINOR

- **N-07 (the register, I7; for referral).** These provenance-sample effects need interpretation or go beyond the answer chosen (details in Q2):
  - **D-613 (1):** the question says "every save" (a commit); the effect covers Stop-hook scripts, which run at session end.
  - **D-610 (1):** the target branches "main or postgressql" are not in the question.
  - **D-611 (3):** "today's statuses" versus a snapshot taken at commissioning; and "only changes a status after a new recorded decision" versus start-record and merge transitions.
  - **D-611 (2):** "marks any part filtered by PDGE" is not in the answer.

  Past rows must not be edited; you may confirm them or correct them by new rows.
- **N-08 (S1 §3.4c, S2 §6.4).** Mapping the least-advanced slice `not authorised` to `IN PROGRESS (plan accepted)` would misreport a story still in design or plan, whose required slices exist from T-2. This includes recomputation at T-14. State that the slice-based status applies only from `plan accepted`.
- **N-09 (S1, S2).** An acceptance without `Accepted:` is classed both as a G-4 malformed effect (S1 T-10; S2 §6.3) and as G-18 (S1 G-18; S2 §6.5). Pick one.
- **N-10 (S2 §6.5, AC-25).** `[merged-beyond-acceptance]` only warns. A merge that brings in unaccepted commits still sets `merged` and satisfies G-16. It is for you to decide whether that should be G-18.
- **N-11 (S2, S3).** Stale text:
  - **S2:** the header ("follows protocol Revision 4; Revision 5 is being written in parallel"); §14, §16 and §18 ("PDGE … writes protocol Rev 5"; "456 Rev 1.1"); the design traceability cites Rev 1.0 `60a82eb66`, not the re-pinned Rev 1.1.
  - **S3:** the traceability says "Rev 5 in progress".
  - AC-27 is listed before AC-26.
- **N-12 (S2 §6.6, §11).** `[no-baseline]` stops writes to story record lines. The plan does not say where `TODO.md` and the AUTO blocks get their statuses before the baseline exists.
- **N-13 (S3 §3–§5).** Three gaps in the move to the new path:
  - **Order not stated or tested.** The commit-once commit itself fires the post-commit hook, which appends to the old path. The order of move, observer change, `git rm --cached` and ignore must be stated, and checked in a fixture, so that no stray old-path file or line remains.
  - **Untested residual.** The case of a worktree with local lines whose merge is refused is handled by procedure only.
  - **Still hidden.** `observe.php`'s `2>/dev/null` stays (hook line 26) and should be stated.
- **N-14 (S3 §7 (2)).** The steward's sample is a stated stop point, but two things are undefined:
  - who the steward is: "engineering-verification lane", with no named role (run 1 S3-m2);
  - where the sample is recorded.

  As written it cannot be checked.
- **N-15 (I5, I6; PDGE's).** Story text not yet updated:
  - Story AC-2's line format and AC-3 ("latest decision effect differs from status line → warning") are not annotated for D-611 (3). For legacy stories the plan emits no `[status-disagrees]`.
  - "This is the only manual step" (I5 §1) is no longer true: start and blocker records are manual too.
  - PBDIGIT-456's status line and Q2 are stale.
- **N-16 (S2 row 12c).** AC-19c scans "the replay unit", but the plan does not define that unit (file, class or function). If the replay shares a file with the application service, a file-level scan is either wrong or impossible.

---

## 5 · Answers to questions 1–10

**Q1 · Closure.** See §3:
- **Run 2:** F-02, F-04, F-05, F-06, F-09, F-10, F-11 and F-13 are CLOSED. F-01, F-03, F-07, F-08 and F-12 are PARTIALLY CLOSED.
- **Run 1:** S1-M1, S1-M2, S1-D2, S1-D3 and S2-D1 are PARTIALLY CLOSED. All the rest are CLOSED.
- None is OPEN.

**Q2 · Provenance (F-01; D-611 (2)).**

| # | Decision | Does the effect follow from the question and answer recorded? |
|---|---|---|
| 1 | D-608 (1) | **Yes.** Naming the `merge-gate` script in composer is PDGE's technical identification of "the project's own check command". |
| 2 | D-608 (3) | **Yes.** N17, L8 and T4 identify the three points. "No exception to D-581 (5)" matches "your rule stays unbroken". |
| 3 | D-608 (5) | **Yes in substance.** "Files byte-exact after checking the fingerprint" is PDGE's procedure. |
| 4 | D-609 (1) | **Yes.** |
| 5 | D-610 (1) | **Needs interpretation.** "To main or postgressql" is not in the question. |
| 6 | D-611 (2) | **Mostly yes.** "Marks any part filtered by PDGE" goes beyond the answer, harmlessly. |
| 7 | D-611 (3) | **Needs interpretation.** "Today" versus "at commissioning"; "only after a new recorded decision" versus start-record and merge transitions. |
| 8 | D-611 (4) | **Yes.** |
| 9 | D-612 (1) | **Yes.** |
| 10 | D-612 (2) | **Yes.** The list of reviews covered falls within "today's reviews". |
| 11 | D-613 (1) | **Needs interpretation, and wider.** "Every save" versus Stop-hook (session-end) scripts. |
| 12 | D-613 (2) | **Yes.** "Tool's owner" = the steward is PDGE's identification. |
| 13 | D-613 (4) | **Yes.** |
| — | D-615 | The Principal's own words (allowed by S1). Its "not changed" clauses are PDGE's additions; they limit rather than widen. |

- **Is the "wording not kept" flag sufficient?** Yes. Decisions before the baseline are not replayed anyway, so the flag only guides reviewers. S1 G-4 says it reports "wording not kept"; S2 does not implement that (N-02).
- **W-5: honest?** Yes. It is honest, and it is correct that PDGE's wording cannot be removed.
- **W-5: sufficient?** As a disclosure, yes. As a control, no. Verbatim recording makes an effect checkable only when someone samples it, and recurring sampling is still undefined (N-05). Rows 5, 7 and 11 show that sampling does find drift.

**Q3 · The merge contract (F-02).**
- **Do S1 T-10/T-11 and S2 §6.5 agree?** Yes, except for N-09 (the double classification).
- **Fixtures:** all four are present in row 11a, plus G-18's undetermined-order case.
- **"Authority unchecked, disclosed":** acceptable as a stated limit. Git cannot prove it, and every `merged` slice is marked.
- **Merges into another branch:**
  - Under the ancestry rule they can never count, and with no way out of G-18 (N-06) DONE is then unreachable.
  - If merges to main or `postgressql` are expected, two candidate rules are: (i) `Target:` must be the records branch; or (ii) a merge into T counts only when the records branch, including R, was merged into T before M.
  - The choice is yours.

**Q4 · The baseline (F-03; D-611 (3)).**
- **Can the first apply step rewrite or falsify a legacy status?**
  - Before the act: no. It writes no record lines (`[no-baseline]`, row 11d (e)).
  - After the act, for a story without later effects: no. Its lines stay byte-for-byte unchanged (row 11d (a), PF-32).
  - Two risks remain:
    - the baseline freezes known-false hand statuses, such as PBDIGIT-456's PROPOSED; S2 §15 accepts this by your act;
    - the source of the views before the baseline is unstated (N-12).
- **Is `[no-baseline]` fail-safe?** Yes for story lines. The views need stating.
- **Is replaying only decisions after the act a sound disposal of D-598, D-601 and D-604?**
  - Sound in that it neither edits them nor misapplies them.
  - Not sufficient: what they carried (the authorisation, `Stages required:`) has nothing to carry it forward, so in-flight stories stall (N-01).

**Q5 · Slice semantics (F-04, S1-D1).**
- **Initial state:** sound, with the scope caveat in N-08.
- **Tie rule:** sound and deterministic.
- **BLOCKED overlay and `[event-while-blocked]`:** sound. Facts are kept, and the blocked state stays visible.
- **"Build requires plan":** its authority, D-581 (2) and (5), supports it. I read D-581: every implementation slice has an implementer's slice plan.
- **Re-authorisation (W-6):** sound in direction (the predecessor must be named, and a new start record is needed). It is incomplete in S1 and absent from S2 (N-03). It needs your acceptance, as S1 says.

**Q6 · Apply and hooks (D-611 (4), D-613 (1)).**
- **Is application at commit gone everywhere?** Yes: S1 §3.5, S2 §4 and AC-11, and the story §3 and AC-8 annotations. The story's AC-2 and AC-3 still need annotating (N-15).
- **Do all hook-invoked script changes name your approval?** No:
  - named: `development-status-sync.sh` (455-1), the 455-5 scripts, 455-7 and the 456 wrapper;
  - not named: `lib/publicdigit-backlog.php` (455-1) and `test-presence-observer.php` (456) (N-04).

**Q7 · Disclosed limits (F-12, S1-D3).**
- **Are the unenforced controls stated?** Yes. Blocker qualification and "records role only" are both stated as not technically enforced.
- **Is the blocker-record sampling duty clear?** No. S1 and S2 contradict each other, there is no cadence, and no decision assigns it (N-05).

**Q8 · The 456 plan (F-08, F-09; D-613 (2)–(3)).**
- **Is (b2) proven safe by its fixtures?** Yes, by design, for the stated scenarios:
  - T8 (checkout of an old commit and back), T9 (a second worktree), T10 (history preserved), and PF-5 showing that (b) fails;
  - this rests on F-10 (C), which is source-declared and not run by me.
  - The move sequence and the refused-merge residual are not tested (N-13). No test has run.
- **Is the steward's sample an enforced precondition?** Only as a stop point. There is no technical enforcement, and the actor and the place of record are undefined (N-14).
- **Is the failure now visible?** Yes, for the observer: exit 1 plus a stderr line through the wrapper, and T4 is built on the real failure. `observe.php`'s failures stay hidden (N-13).

**Q9 · AC-19b and AC-19c (I3, I4; C-1 … C-4).** All four conditions are carried as testable obligations, except C-3, which PD-Architect recommended stating rather than testing:
- **C-1:** (a) PF-37, non-vacuity; (b) the `.github/workflows/` and `phpunit.xml` exclusions, with reasons.
- **C-2:** the two token kinds are named, with PF-34.
- **C-3:** stated as L-6.
- **C-4:** AC-19c, row 12c, PF-33 and the §7 sentence.
- Open: Q-455-17 (Layer B's width) and N-16 (what "the replay unit" is).

**Q10 · Build-readiness.**
- **Before S1 is put in force:**
  - correct N-01, N-02, N-03, N-05 and N-06;
  - accept Q-455-16 (the `Accepted:` grammar and the merge contract) and W-6 with the act;
  - rule on merges into other branches;
  - decide the sampling owner and cadence;
  - rule on D-613 (1)'s scope for code that hooks run indirectly (N-04);
  - optionally, confirm or correct the effects in N-07.
  - The baseline act follows at commissioning, and needs N-01's rule first.
- **Before the first Build Authorisation of 455-1:**
  - your explicit approval of the `development-status-sync.sh` change, and per N-04 of `lib/publicdigit-backlog.php`;
  - **Q-455-17, because AC-19b is in 455-1**;
  - confirmation of the criteria relevant to 455-1 (AC-1, AC-9, AC-19, AC-19b; D-581);
  - your approval of the plan with risk acceptance (S2 §14);
  - the base and the allowlist.
  - No text I found makes S1 being in force a precondition for building 455-1. That choice is yours.
  - 455-2 additionally needs N-01, N-03, N-06, Q-455-16 and W-6 settled, and full review (D-613 (4)).
- **Before the Build Authorisation of 456:**
  - your approval of the wrapper and, per N-04, of the observer;
  - the steward named and where the sample is recorded (N-14);
  - the move order (N-13);
  - a Build Authorisation naming the commit-once, the move, `git rm --cached` and the explicit-path staging of the file of about 2,700 lines (D-586).

**Open questions:**

| Question | Owner | Blocks |
|---|---|---|
| Q-455-16 (`Accepted:` and the merge contract) | Principal, with the in-force act | 455-2; S1 in force |
| Q-455-17 (Layer B's width) | Principal or PD-Architect | 455-1 (AC-19b) |
| W-6 (slice re-authorisation) | Principal, with the act | 455-2; S1 in force |
| Merges into a branch other than the records branch | Principal | 455-2; any DONE through T-12b (N-06) |
| The baseline act | Principal, at commissioning | operational `--apply`; needs N-01 |
| Q-455-13 (the baseline delivery order) | Principal | the path block; operational use |
| Q-455-1a (commit permission) | Principal and PDGE | operational `--apply` |
| The harness maintainer (Z-3) | Principal | 455-7 |
| Q-455-9, Q-455-11, Q-455-12 (S2 §17) | Principal | operational use; G-15; G-2 and the `Base` check |

---

## 6 · Referrals to the Principal

1. **N-01:** how the baseline carries in-flight stories (stages, slices, authorisations), and the mapping rules.
2. **N-06 and Q3:** a way out of G-18, and merges into other branches.
3. **N-04:** whether code that shared hooks run indirectly counts under D-613 (1).
4. **N-05:** the owner and cadence of effect-line and blocker-record sampling, as commission content.
5. **N-03:** the bounds of W-6 (allowed from-states; what happens to the earlier acceptance and merge).
6. **N-07:** confirm or correct D-610 (1), D-611 (2), D-611 (3) and D-613 (1) by new rows.
7. **N-10:** whether `[merged-beyond-acceptance]` should block `merged`.
8. **N-14:** name the engineering-verification steward and where the sample is recorded.
9. **For PDGE:** the story-text items in N-15.

---

## 7 · Verdicts (separate)

| Subject | Verdict | Grounds |
|---|---|---|
| **S1**, protocol Rev 5 | **ACCEPT WITH FINDINGS** | **No BLOCKER or CRITICAL finding.**<br>**Closed:** F-02, F-04 and F-05 (D-611 (4)).<br>**Partly closed:** F-01 and F-03.<br>**Must be corrected before S1 is put in force:** N-01 (MAJOR), plus N-02, N-03, N-05 and N-06 (MODERATE). |
| **S2**, PBDIGIT-455 plan Rev 4.1 | **ACCEPT WITH FINDINGS** | **Why it moves up from REVISE AND RESUBMIT:** the grounds for run 2's verdict are resolved. F-02 and F-06 are closed, and F-03's closure-check fixtures are present, so the plan's own claims are now supported.<br>**Remaining:** N-01 (MAJOR, shared with S1), and N-02, N-03, N-04 and N-06 (MODERATE).<br>**When to correct:** N-04 before the 455-1 Build Authorisation; N-01, N-02, N-03 and N-06 before the 455-2 Build Authorisation.<br>**455-1 is otherwise unaffected**, apart from Q-455-17. |
| **S3**, PBDIGIT-456 plan Rev 1.2 | **ACCEPT WITH FINDINGS** | **Closed:** F-09 and S3-D1 … D3.<br>**Plan side complete:** F-08; its RED and GREEN evidence is due at build.<br>**Before the Build Authorisation:** N-04 (MODERATE: route the observer change), N-13 and N-14 (MINOR). |

No verdict approves, accepts or authorises anything. S1's verdict does not put it in force.

---

## 8 · Completion declaration

- **Read:**
  - the commission;
  - S1, S2 and S3 in full;
  - I1, I2, I5 and I6 in full;
  - I3 (Rev 1.1 notes and §5a) and I4 (§3–§6);
  - I7 (D-581 and D-608 … D-615);
  - the registry entries and the activation act;
  - `development-status-sync.php`, `publicdigit-todo-sync.php` (the require lines) and `scripts/observations/git-hooks/post-commit`.
- **Run:** nothing. **Written, changed or committed:** nothing. **Side effects:** none.
- **Not verified:**
  - every hash (all source-declared);
  - the S3 F-10 git experiment and the S1 Appendix A RED/GREEN claim (I have no shell);
  - the I4 commit relationship (`3de91424e` versus `86cd51bfa`);
  - the full text of I3 beyond §5a and the Rev 1.1 notes;
  - the classifier tiers (source-declared);
  - whether this repository merges with `--no-ff` in practice.
- I tried to keep the five dispositions (CORRECTED, PARTIALLY CORRECTED, NOT CORRECTED, NOT VERIFIABLE, NEW FINDING) exhaustive. The commission asked for CLOSED, PARTIALLY CLOSED and OPEN, so §3 uses those. The N-items are NEW FINDINGS, and the unverified items above are NOT VERIFIABLE.
- This report goes to the Principal and PDGE (D-612 (1)), relayed by the invoking skill session. My work under this commission stops here.

**Files referenced (absolute paths):**
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-10-combined-R3-records-rereview-commission.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev5.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-07-combined-R3-review-report-run2.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-07-combined-R3-review-report-run1.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-14-engineering-governance-automation-architecture-DRAFT.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-pd-architect-closure-of-principal-reviewer-findings-automation-architecture.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/backlog/PBDIGIT-455-roadmap-staleness-warning.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/backlog/PBDIGIT-456-post-commit-hook-writes-tracked-file.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md (lines 3515, 3626–3723)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/scripts/development-status-sync.php (line 27)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/scripts/publicdigit-todo-sync.php (line 29)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/scripts/observations/git-hooks/post-commit (lines 16, 26)
