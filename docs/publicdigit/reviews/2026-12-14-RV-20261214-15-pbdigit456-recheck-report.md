# RV-20261214-15: short re-check of the RV-20261214-14 corrections, focused on PBDIGIT-456 Rev 1.9

**To:** the Principal and PDGE, at the same time (D-612 (1)).
**Reviewer:** PD-Reviewer (AST-023), a new pd-reviewer subagent started by the `/role-pd-reviewer` skill session (AST-022).
**Date:** 2026-12-14.
**Delivery:** I cannot send this report myself. The skill session relays it byte-exact, and PDGE files it after a fingerprint check. PDGE must not alter, filter or reinterpret it.

**The verdicts in brief.** Each verdict is an opinion. None of them accepts a plan or a risk, adopts the protocol, or authorises a build.
- **S1, PBDIGIT-456 plan Rev 1.9: ACCEPT WITH FINDINGS.** R14-01 … R14-04 and R14-06 are closed. R14-05 (a) is partly closed. The Rev 1.9 move closes R14-01, but it opens one new silent-loss path:
  - **R15-01 (MODERATE):** if step 4 (b)'s compare-and-swap is refused, the aside file is moved back over a re-created old path, and that loses observation lines. **It should be corrected before any Build Authorisation.**
  - Four MINOR findings: R15-02 … R15-05.
- **S2, protocol Rev 12, the G-18 row: ACCEPT.** R14-07 is closed. PDGE's plan to mark the old sentence at the next revision is enough.
- **S3, PBDIGIT-455 plan Rev 4.6, §6.5, §13.0, §14, §16 (and §17/§18 for R14-05 (b)): ACCEPT WITH FINDINGS.** R14-07, R14-05 (b) and R14-08 (a)–(c) are closed, and D-636 (3) is applied faithfully. One MINOR residue: R15-03 (b).

**There is no BLOCKER, CRITICAL or MAJOR finding.**

Mapping to the role's 14 sections (pd-reviewer.md §8):
- identity: above;
- commission, independence, verification performed and unverified items: §1 and §9;
- sources: §2;
- findings: §3 and §4;
- the requirements, design and TDD questions: covered briefly in Q2–Q4, because the commission is narrow;
- referrals: §7; verdicts: §8; completion: §9.

---

## 1 · Checks

**Activation check: ACTIVATED.** Scope: Stage 1, independent review. Date: 2026-12-13.
- `.claude/platform/registry.yaml`: AST-022 (line 464) and AST-023 (line 479) are both `adoption: verify`, with `entry_approved: 2026-12-13`.
- `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md` records the act: issued by the Principal, for this role, scope Stage 1, dated 2026-12-13. Its §3 update records RB-17 as settled.
- Neither record holds a hash of `.claude/agents/pd-reviewer.md`, so there was nothing to compare.

**Commission check: VALID, and used unchanged.**
- **The file:** `docs/publicdigit/reviews/2026-12-14-RV-20261214-15-pbdigit456-recheck-commission.md`. It contains:
  - the approval block (lines 5–15);
  - full SHA-256 values for S1–S3 and I1–I5 (§4);
  - the scope (§1) and questions 1–5 (§5);
  - the sampling clause (§2), the rules (§6) and the output structure (§7).
- **The approval matches D-638.** D-638 is in the working-tree register, §11.408, line 3989. Its question text and answer label are identical to the commission's lines 9–10.
- **Conflict, recorded.** PDGE drafted the commission, wrote S2, and recorded D-636 and D-637 (commission line 17). I treated every PDGE text as non-independent. I continued because the Principal's approval is recorded.
- **Authors of S1 and S3:** Session A, as PD-Implementation-Engineer. I authored none of the subjects.
- **Brief:** none was supplied, so there was nothing to reconcile (D-632 (6)).
- **I neither widened nor narrowed the scope.**
  - I sampled D-636 and D-637, including D-636 (4a).
  - I read D-638 and D-639 only for the commission check and the baseline.

**The commission against its approved draft.** The commission states draft SHA-256 `67a1746b…2c19`, and D-638 cites the same value. **NOT VERIFIABLE** that the filed text equals that draft: the draft is not available as a separate object, and I cannot compute hashes.

**I5, the register: which copy is the baseline.** I read both copies:
- the pinned copy at `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/cee6fd25-597e-46de-a73b-e3c70ce8468a/scratchpad/rv15/register-pinned-42f6e177.md`, hash-verified by the skill session (source-declared to me);
- the working tree.

What I found:
- §11.405 D-635, §11.406 D-636 (including (4a)) and §11.407 D-637 sit at the same lines (3957–3982) in both copies, and read identically.
- The pinned copy ends with "Next free: D-638." at line 3984.
- In the working tree, that line is replaced by:
  - §11.408 D-638 (lines 3984–3989);
  - §11.409 D-639 (lines 3991–3996);
  - "Next free: D-640." (line 3998).
- That matches the declared +15/−1.

**My judgement:** the pinned copy (`42f6e177…1329` at `3d7925fa9`) is the baseline. D-638 and D-639 lie outside it, as the commission says. **Limit:** I compared the copies by reading, not byte for byte.

**D-639, noted:** PDGE's relayed start was not used. The Principal started this review directly, as the launch message states.

**Independence declaration (D-612 (2)):**
- **Fresh agent, with no author context.** This is self-reported, and I cannot verify it.
- **Read-only.** My only tools are Read, Grep and Glob. That is a fact. I wrote, changed and ran nothing.
- **My own earlier part: none.** I took no part in RV-20261214-07 (either run), RV-10, RV-12, RV-13 or RV-14. I read the RV-14 report only as input I1.
- **The skill session's part, as relayed to me:**
  - through other fresh agents, it ran RV-20261214-01, -02, -03, -05, -06, -07 (two runs), -08, -09, -10, -11, -12, -13 and -14, and relayed every report verbatim;
  - for RV-13, it stopped a first launch after one sentence, before any finding, and relaunched it with the Principal's brief;
  - it did not run RV-04, and it wrote no subject.
- **This report does not prove independence.**

**What I could not do:**
- **I computed no hash.** Every SHA-256 below is source-declared, including the skill session's report that the `SHA256SUMS` checks pass.
- **I could not run the plan-check runners or the self-tests.** The results in commission §4 (456: rv12 2/2, d627 3/3, rev17 1/1, rev18 1/1, rev19 0/0; 455: rv12 2/2, d623 0/0, rev45 3/3, rev46 0/0) are PDGE's claim. Instead, I checked by reading that each pinned failure follows from the plan text (Q4).
- **I have no git,** so I verified no commit, no parentage, no commit order and no diff. In particular, I did not verify the Rev 1.8 → 1.9 diff line by line. I read Rev 1.9 in full against the RV-14 report's description of Rev 1.8.
- **The evidence outputs (`*.out`):** I read them. That they were produced by the filed scripts is NOT VERIFIABLE.

---

## 2 · Sources (all hashes source-declared; I computed none)

| # | Artefact | Commit and SHA-256 (as given) | Verification status | How I read it |
|---|---|---|---|---|
| C | the commission | `4956ff132`, `8e8fea07…bbc9` | source-declared | in full |
| S1 | `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md`, Rev 1.9 | `004b212c2`, `757ccb3f…ba20` | source-declared | in full (333 lines) |
| S2 | `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev12.md` | `e1c385d91`, `989abd5d…b512` | source-declared | header lines 1–12; §1h (lines 118–125); G-18 row (line 428); other G-18 mentions by search |
| S3 | `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md`, Rev 4.6 | `542d45123`, `ea24bd04…8219` | source-declared | §6.5 (287–306), §13.0 (487–501), §14 (703–743), §15–§18 (745–805), §26 (960–970); line 3 and line 13 by search |
| I1 | `docs/publicdigit/reviews/2026-12-14-RV-20261214-14-records-recheck-report.md` | `1cfb14642`, `f8c06243…ab8f` | source-declared | in full |
| I2 | `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/` | `004b212c2`; `SHA256SUMS` `8cb21e43…170b` | source-declared; the skill session reports `sha256sum -c` passes | `SHA256SUMS`, `expected-failures.json`, `d627_check.py`, `rev18_check.py`, `rev19_check.py` in full. The runner and rv12/rev17 were not re-read (read in RV-14; their sums are unchanged: rv12 `cd2864f9…`, rev17 `ca39fa99…`, runner `fe62a5ae…`, as declared) |
| I3 | `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/` | `004b212c2`; `SHA256SUMS` `c5a0565b…f63d` | as I2 | `SHA256SUMS`, `c2-publish-guard.sh`/`.out`, `commit-only-refusal.sh`/`.out` and `f4-f5-accounting.sh`/`.out` in full; `append-measure.out` by search (two dated `run:` lines). `c2-guard.*`, `git-rm-refusal.*`, `append-measure.sh` and `append-writer.php` were not re-read |
| I4 | `docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-plan-checks/` | `542d45123`; `SHA256SUMS` `6011ecbf…d6` | as I2 | `SHA256SUMS`, `expected-failures.json`, `README.md`, `rev45_check.py` and `rev46_check.py` in full. `d623_check.py` not read |
| I5 | the register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` | `3d7925fa9`, `42f6e177…1329`; the working tree `75efd969…2792`, declared different | the pinned copy is source-declared as hash-verified | pinned copy lines 3955–3984; working tree lines 3964–3998; D-632 (7a) by search (lines 3930, 3937) |

**Read beyond the list, to test claims:**
- `scripts/observations/test-presence-observer.php` in full: today it takes `commit` from `HEAD` (line 49), and the range is passed to `git diff --name-only` (line 21);
- `scripts/observations/git-hooks/post-commit` in full;
- `.husky/` listed: the shims include `post-checkout`, but there is no `.husky/post-checkout` body and no reference-transaction hook;
- `.claude/CLAUDE.md` lines 1–8;
- the register searched for lines beginning `Effect: ` or `Provenance: `: 0 matches;
- the registry entries and the activation act.

---

## 3 · The closure table

| Finding | Subject | Disposition | Evidence |
|---|---|---|---|
| **R14-01** | S1 | **CLOSED** | **Step 3b (line 70)** is a verify-or-stop check before publication. It checks for staged changes (`git diff --cached --quiet H1 -- <allowlist>`), unstaged changes and untracked files at added paths. On a hit it stops, overwrites nothing and removes the copy. **Step 4 (c) (line 71)** uses `git read-tree -m -u H1 C2` instead of reset and checkout, so git refuses and the ref goes back to H1. Also T13 (v)–(vii) (line 129), PF-12 (line 148) and the §6 row (line 168). I3 cases B, C and D show the refusal with the other session's change intact (`c2-publish-guard.out` lines 6–26). *The new move opens new risks: R15-01, R15-02 and R15-04* |
| **R14-02** | S1 | **CLOSED** | **Step 7 (line 74):** `test-presence-observer.php H1..C2`, and the line is checked to exist once and name C2. **§4 observer row (line 92):** `commit` is taken from the range's right end. **T11 (line 128)** now uses "no hook" for C2, the prefix and multiset properties, and "exactly one line naming C2 (step 7)". The old "then one line for C2" order is gone. Also T15 (line 130), PF-13 (line 149), the §6 row (line 169), and the §8 item 3 risk acceptance (line 191) |
| **R14-03** | S1 | **CLOSED** | **Step 1 (line 67):** `git symbolic-ref HEAD`; the branch checked out in no other worktree (`git worktree list --porcelain`); none of `MERGE_HEAD`, `CHERRY_PICK_HEAD`, `REVERT_HEAD`, `rebase-merge/`, `rebase-apply/`. **Step 3 (line 69):** on a failed check, `rm -f` the copy and return to step 1, because "before step 4 nothing writes the new path". *An undefined continuation remains after a step 4 (c) refusal: R15-02 (b)* |
| **R14-04** | S1 | **CLOSED** | "Afterwards" bullet 1 (line 77): the exclude covers the move window "**in this clone only**". It is removed at step 7. It is not extended to `.gitignore`, for the reason given (F-10 (A)); other clones use T12's procedure. Also the §6 row (line 170) |
| **R14-05 (a)** | S1 | **PARTIALLY CLOSED** | **Corrected:** §4 row 1 (line 89; no `git rm -f`); §6 lines 165 and 167; PF-7 (line 151); the review-depth line (line 14, which now has RV-13 and RV-14). **New staleness and contradictions:** R15-03 (a) |
| **R14-06** | S1, I3 | **CLOSED** | **F-4's split is shown:** `f4-f5-accounting.out` line 4 attributes the 20 commits by worktree HEAD reflog (13 + 3 + 4). There is no "NOT FOUND" line. Script line 14. **The `--only` refusal is filed:** `commit-only-refusal.out` line 4: "pathspec 'newtest.php' did not match any file(s) known to git". **The runs are dated:** `run: 2026-12-14T14:37Z` in `append-measure.out` (lines 1 and 7), `f4-f5-accounting.out` line 2 and `commit-only-refusal.out` line 2. The single-process limit is stated in §18 (line 330) |
| **R14-07** | S2 | **CLOSED** | G-18 row (line 428), Revision 12: "**awaiting merge ends with a T-11 merge** that satisfies the contract … with no Principal decision needed. **T-11p is the way out only for the undetectable or refused cases**", followed by the list of cases. §1h line 123 |
| **R14-07** | S3 | **CLOSED** | §6.5 line 306: "'awaiting merge' ends with a T-11 merge that satisfies the contract (1–4) … with no decision"; T-11p "only for the cases the contract cannot resolve", followed by the list. It matches S2's list. "The way out of every G-18 stop" is gone |
| **R14-05 (b)** | S3 | **CLOSED** | §14 line 707 (Rev 11; Rev 9 in RV-12 and Rev 10 in RV-13). §16 line 768. Q-455-16 line 787 ("mirrored in protocol Rev 11"). §18: one "Reviews:" line (800); the protocol line (801) includes Rev 10 `fce976f9c`. *Minor residue: R15-03 (b)* |
| **R14-08** | S3 | **CLOSED**, all of (a), (b) and (c) | **(a)** §13.0 item 1 (line 492): "explicit risk acceptance (the plan's overall tier is R3, §14, §18)". **(b)** Item 6 (line 497) adds guide 01 `01_development_status_automation.md` beside guide 04. **(c)** Line 489 and item 4 (line 495) state the order under D-636 (3) and the reason for the base (the old-path lines, F-5, T12). "Independent" is withdrawn (line 499) |
| **R14-09** | register | **CLOSED** | D-636 (4a) (line 3975) labels the quoted instruction as "**Session A's account, not a recorded ruling**", and rests the ratification on D-632 (7). The quoted fragment matches D-632 (7a) (line 3937). The row is added, and D-632 (7a) is not edited. *Formatting note: the (4a) row stands alone, after a blank line and without a table header, so it may not render as a table. Its text is intact* |

---

## 4 · New findings, by severity (all NEW FINDING)

### MODERATE

**R15-01 · S1 §3 step 4 (b) (line 71): a refused compare-and-swap moves the aside file back over a re-created old path, and silently loses observation lines**
- **The defect.** Step 4 (a) moves the old working file aside. If 4 (b)'s `update-ref … C2 H1` is refused, the instruction is: "move the file back, verify the new path …, `rm -f` that copy, return to step 1". Unlike 4 (c)'s refusal path ("the aside file is moved back **if the old path is absent**; if a hook re-created the old path meanwhile, stop and keep both files"), 4 (b) has no such check.
- **Why the case is real.** 4 (b) is refused only when the branch moved, that is, when a commit was made in the main tree. If that commit lands between 4 (a) and 4 (b), its post-commit hook runs the **old** observer, which is still in the working tree before (c). The observer re-creates the old path with that commit's line. A plain `mv` of the aside file back onto the old path then overwrites it, and the line is lost without a trace.
- **A related effect in the same window.** With the old path absent, another session's `git commit -a` (forbidden only by the interim rule) would commit **a deletion of the tracked log** inside a foreign commit. The plan detects that only indirectly, through step 1's "no C2 path changed" check on restart. There is no data loss there (history plus the aside file), but the plan does not name it.
- **Impact.** This contradicts §1 ("No local observation data may be lost") and step 5's claim that no retry discards anything.
  - It is not covered: T13 (i) puts the commit "between steps 1 and 4" without naming the 4 (a)–(b) window, and I3 has no case for a refused 4 (b).
  - The lost line can be rebuilt by running the observer again over that commit's range (except `ts`), but nothing reports that it is missing.
  - The window is short and the commit hold reduces it, but the hold is coordination only (§8 item 3).
- **Required outcome:**
  - apply 4 (c)'s rule to 4 (b): move the file back only if the old path is absent; otherwise stop and keep both files (or append, as in step 5);
  - add a T13 sub-case with a commit inside the 4 (a)–(b) window, and a planted fault that uses the unconditional `mv`;
  - name the `commit -a` deletion variant among the risks.
- **Author:** Session A. **Verify by:** a re-check of the corrected step and the fixture. **Decision owner:** the Principal, through the Build Authorisation.

### MINOR

**R15-02 · S1 §3 steps 3b, 4 (c) and 6 (i), and §4: two procedural definitions are missing**
- **(a) Does the allowlist include the old path?**
  - Step 3b checks "every C2 path (the §4 allowlist)" for unstaged changes. §4's table lists the old path `…/test-presence.jsonl` as row 1, and that file is **always** modified in the interim (F-4). Read literally, step 3b therefore always stops.
  - Step 6 (i) says "exactly the allowlist **plus** the old path's deletion", which implies the allowlist excludes it.
  - Step 2 takes "the allowlist paths (§4) from B" and then removes the old path from the index.
  - **Required outcome:** define the allowlist once. State that step 3b checks the old path's **index** entry against H1 (staged log lines would make `read-tree` refuse anyway), and does not check its working file.
- **(b) The continuation after a 4 (c) refusal is undefined.**
  - When the rollback succeeds, the text says only "report". It does not say whether to `rm -f` the new-path copy and return to step 1, as step 3 and 4 (b) do.
  - When the rollback is refused ("stop for PDGE"), the main tree is left with the branch past C2 and the shared index and working tree at H1 for C2's paths. A plain `git commit` made from that index (the commit that moved the branch) can revert C2's paths. Nothing is lost, but the state is not described for the person who has to correct it forward.
  - **Required outcome:** state the continuation for both outcomes, in the same style as R14-03's correction.
- **Author:** Session A.

**R15-03 · Staleness and internal contradictions (S1 §8, §15, §18, traceability; S3 §18 and §26)**
- **(a) S1:**
  - **§15 line 288**, "The set now", still lists `rev18_check.py → []` and omits `rev19_check.py`. Line 287 and `expected-failures.json` have rev18 → `["status not Rev 1.8"]` and rev19 → `[]`.
  - **§18 R14-05 (a) row (line 329)** says "the d627 PF-7 assertion **pinned** as by-design (§15)". §15 line 287 says it is resolved "**without a new pin** … its pinned list stays at three". `expected-failures.json` agrees with §15.
  - **§8 item 1 (line 184):** "PDGE routes **Rev 1.8** to the narrow re-check".
  - **Traceability (lines 196–202):** it omits D-636 and RV-20261214-14, and still names protocol Rev 11 as current.
- **(b) S3:**
  - **§18 item 1 (line 795):** "PDGE routes **Rev 4.5** …".
  - **§26 (line 970):** "Protocol Rev 12 is not yet issued". Rev 12 exists at `e1c385d91`. S1's F-4 recount was taken at `e1c385d91` and S1 sits at `004b212c2`, so Rev 12 appears to predate S3. I cannot verify the commit order. Rev 12 changes only G-18, and that change is already mirrored in §6.5, so nothing of substance is affected.
- **Required outcome:** make these lines match the current revisions. In S1 §18, state the PF-7 handling as §15 states it.
- **Authors:** Session A (S1, S3).

**R15-04 · S1 and I3: claims about `c2-publish-guard` that go beyond what it shows**
- **"Keeps every other staged or unstaged change" (step 4 (c), line 71).** Case A shows that a foreign **staged** change survives (`.out` line 4). No case has a foreign **unstaged** change on a path outside C2. That is git's documented behaviour, but it is not shown here.
- **Case E does not use `apply()`.**
  - Its "STOP, both files kept" is an `echo` printed after a hand-written sequence (`.sh` line 14). So the stop logic is not exercised, and the `mv aside x && mv x aside` round trip does nothing.
  - **More important:** in the real main tree, only a commit makes the hook re-create the old path, and a commit moves the branch. So the configuration case E demonstrates (rollback succeeds and the old path is re-created) does not arise from a real hook. The realistic variants are a refused 4 (b) (R15-01) and a refused rollback (R15-02 (b)), and the evidence covers neither.
- **Single process only.** This is stated in §18 line 330, and T13 is planned, not run.
- **Required outcome:** limit step 4's evidence claim to what cases A–E show, and let T13 carry the rest. Optionally, add a case with a foreign unstaged change and a case with a refused 4 (b).
- **Author:** Session A.

**R15-05 · Sampling, D-636 (5): the premise "new sessions get it from the instructions file automatically" did not hold in this session**
- **What the file holds.** `.claude/CLAUDE.md` lines 1–5 contain the "TEMPORARY — commit only named files" note.
- **What this session received.** The session started after D-636. Its injected copy of `.claude/CLAUDE.md` still begins at "Engineering Process — EP-01" and lacks the note, as in RV-14's O-1.
- **Why it matters.** The cause is unknown (perhaps a cached snapshot). The interim rule is the only guard against a broad `git add`/`commit -a` sweeping log lines in, and it is the guard R15-01's deletion variant depends on.
- **The limit.** This is one observation in a subagent session. Whether the builder's or other lanes' sessions receive the note is NOT VERIFIABLE by me.
- **Required outcome:** confirm the delivery path for new sessions, or treat the interim rule as unreliable when risk is accepted.
- **Author:** PDGE (the effect's wording). **Decision owner:** the Principal.

### Observations (unranked; not findings)
- **O-1 (the ref rollback).** Rolling the branch back from C2 to H1 does rewind it, but it is bounded:
  - the compare-and-swap refuses if anything was built on C2;
  - step 1 ensures no other worktree has the branch checked out;
  - the reflog keeps C2.
  It does not conflict in substance with step 6's "history is never rewritten", because that is the post-publication recovery rule. Saying so explicitly in step 4 would prevent a misreading.
- **O-2 (the observer's `commit` field).** "The range's right end" is defined for `A..B`, and the default `HEAD~1..HEAD` is unchanged. Other forms (`A...B`, a single rev) are not defined. Because the observer uses `git diff --name-only <range>`, `H1..C2` measures C2's own tree change even when C2 has B as a second parent. This changes code that shared hooks run, so it falls under the Principal's explicit approval of the observer (D-617 (3)).
- **O-3 (S2).** The Revision 5 sentence stays unmarked, but the Revision 12 clause in the **same cell** quotes it and narrows it ("the earlier sentence … is narrowed"). Marking it at the next revision, as PDGE proposes, is enough. It should be done before adoption.
- **O-4 (S3 §13.0 item 4).** S3 requires 456 to be built and accepted "before its [455-1's] Build Authorisation". D-636 (3) orders the **build**. This is a slight tightening, harmless because the Build Authorisation is the Principal's own act. It is not a narrowing of what the Principal ruled.

---

## 5 · Answers to questions 1–5

**Q1 · Closure.** See §3.
- **CLOSED:** R14-01, R14-02, R14-03, R14-04 and R14-06 (S1); R14-07 (S2 and S3); R14-05 (b) and R14-08 (S3); R14-09 (register).
- **PARTIALLY CLOSED:** R14-05 (a) (R15-03 (a)).
- **OPEN:** none.

**Q2 · Is D-636 applied faithfully?**

| Ruling | Where it is applied | Narrowed or widened? |
|---|---|---|
| D-636 (1) "check first, stop if dirty … plus a test that plants such an edit" | S1 step 3b; T13 (v); the §6 row | **Faithful.** Two additions go beyond the answer: the untracked-file check, and the change of mechanism to `read-tree` with a ref rollback. Both are protective. The second was disclosed to the Principal in D-637's question ("git's own refusing update"). Neither widens a permission. The new mechanism brings R15-01 and R15-02 |
| D-636 (2) "a step that writes that one commit's observation line explicitly after the move, and lists it in the risks" | S1 step 7; §6 row; §8 item 3; T11 aligned; T15 | **Faithful.** The means, a changed `commit` field in the observer, is the author's choice. It is routed under D-617 (3) (O-2) |
| D-636 (3) "456 first, then 455-1" | S3 line 489, §13.0 item 4, §16 line 770, §18 item 2 | **Faithful** (O-4). The reason for the base is stated |

**Q3 · The Rev 1.9 move.**
- **Do step 3b and `read-tree -m -u` close R14-01? Yes.**
  - Step 3b stops before anything is published.
  - A change made after step 3b is refused by git: the unstaged edit gives "not uptodate", the staged edit "would be overwritten by merge", and the untracked file at an added path "Untracked working tree file … would be overwritten" (cases B–D). In each case, the ref is put back and the change survives.
  - The aside move is needed so that git does not refuse the always-modified old path. Case A shows that the merge succeeds with the old path absent.
- **The new risks, item by item:**
  - **The moved-aside file and its return path:** a defect in the 4 (b) refusal path, **R15-01**. The 4 (c) path is correct. Step 5's reconciliation of the aside file is sound (prefix check, multiset check, removal only after the check passes).
  - **A hook re-creating the old path:** handled at 4 (c), not at 4 (b) (R15-01). Case E's demonstrated outcome is not a configuration a real hook produces (R15-04).
  - **The ref rollback by compare-and-swap:** sound, and bounded (O-1). A refused rollback leaves a state the plan does not describe (R15-02 (b)). It loses no data.
  - **`observer H1..C2` and the `commit` field:** correct. The line names C2 even if HEAD has moved (T15, PF-13). For other range forms, see O-2.
  - **Whether c2-publish-guard's cases A–E support the claims:** A–D support the refusals and the survival of a foreign staged change. E and the claim about unstaged changes go further than the cases show (R15-04).
- **Is anything claimed beyond I3?** Yes, as R15-04 states. Everything else in R14-06 is shown (§3).
- **Other points I checked:**
  - The `read-tree` call itself fires no hook (there is no `.husky/post-checkout` body).
  - The window between 4 (b) and 4 (c), with HEAD at C2 and the shared index at H1, is disclosed and caught by step 6 (ii).
  - **My limit:** I judged git's behaviour from the filed outputs and the documented semantics. I ran nothing.

**Q4 · The check sets.**
- **456: rev18's pinned failure, "status not Rev 1.8", is correctly caused.** `rev18_check.py` line 9 needs `**Rev 1.8**` in line 3, and Rev 1.9's line 3 carries `**Rev 1.9**`, with "Rev 1.8:" not in bold. I read every other rev18 assertion against Rev 1.9, and each one is satisfied by text that is present. For example: "untracked and absent" (step 6 (iv)), "never truncated", "**Recovery", and "discard the new-path copy" is absent. So exactly one failure follows.
- **455: rev45's three pinned failures are correctly caused.**
  - "status not Rev 4.5": line 3 carries `**Rev 4.6**` only.
  - "line 13 456 plan ref stale": line 13 now carries `004b212c2`, not `de007d78a`.
  - "456 plan revision in Stories stale": §18 now says "plan Rev 1.9", and "Rev 1.8" is absent from §18.
  Each one is revision-specific.
- **No assertion weakened, as far as I can tell.**
  - The hashes of rv12, d627 and rev17 are unchanged from RV-14's values (`cd2864f9…`, `b22011ba…`, `ca39fa99…`).
  - **For rev18 and rev45, I hold no earlier hash.** That they were not edited is NOT VERIFIABLE. By reading, their assertions are aimed at their own revisions and look intact.
  - The new rev19 (24 assertions; "RED 23") and rev46 (16; "RED 16") are plausible counts. The RED claims are NOT VERIFIABLE.
- **d627 and PF-7.**
  - d627's assertions pass or fail by reading exactly as pinned, with three failures.
  - Its PF-7 assertion now passes because Rev 1.6's wording is kept as a quoted, superseded note ("`git rm -f` before the copy").
  - **That is a word-match accommodation, honestly disclosed in §15 line 287.** The assertion now passes on text that negates it, so d627's PF-7 line no longer tests anything. The real check is rev19's (line 47: "step 5", not "steps 1 and 4 swapped").
  - It is not a weakened assertion, since the file is unchanged. But pinning it, as was done for d627's other two failures, would have been the cleaner and more consistent route.
  - Either way, §18 must say what §15 says (R15-03 (a)).
- **The limit of every check:** these are document-contract checks. R15-01 passes every one of them.

**Q5 · What remains.**

*Before the Principal's acceptance of S1 (PBDIGIT-456 Rev 1.9):*
- correct **R15-01** (MODERATE);
- the minor findings R15-02 … R15-04, at the author's and the Principal's discretion;
- how deep a further check goes is the Principal's call.

*Risk acceptance (S1 §8 item 3, R1).* The list there (the interim state; NFS, Windows and macOS not measured; the hold as coordination only; C2's line written by step 7; a move that stops if other sessions have work on C2 paths) should also name:
- `commit-tree` skipping the advisory pre-commit hook (disclosed in step 2, not in §8);
- the old-path ignore being local to this clone, until step 7 (R14-04; only in §6);
- the window between 4 (b) and 4 (c), where a commit from the shared index reverts C2's paths (step 6 (ii); forward correction);
- the bounded ref rollback, and the stop when the rollback is refused (O-1, R15-02 (b));
- that `c2-publish-guard` is single-process evidence (T13 is planned);
- the reach of the interim rule (R15-05).

*Build Authorisation for PBDIGIT-456:*
- the Principal's explicit approval of the hook body (D-603 (1), D-613 (1)) and of the observer, including its new `commit` field rule (D-617 (3));
- a Build Authorisation naming:
  - the plan revision;
  - the base (`abb5abd64` or later; that it contains `7823b93ac` is **NOT VERIFIABLE** by me);
  - the allowlist, defined once (R15-02 (a));
  - the `.git/info/exclude` operations;
  - steps 1–7 with 3b, as corrected;
  - the recovery rule;
  - the tests (T1–T15, including T13 (v)–(vii) and R15-01's sub-case);
  - guide 12 and the index row;
  - the commit hold.
- *(The plan-check results remain PDGE's claim, re-runnable from I2.)*

*Separately, 455-1, which follows 456 under D-636 (3):*
- 456 built **and accepted**, and a base containing C2 (§13.0 item 4);
- then §13.0 items 1–3, 5 and 6:
  - the plan's approval, with explicit risk acceptance;
  - confirmation of AC-1, AC-9, AC-19 and AC-19b (D-581);
  - the two shared-configuration approvals;
  - a ruling on Q-455-17;
  - a D-579 Build Authorisation (R2, full review);
  - guides 04 and 01;
- strict TDD with a behavioural RED. Row 12's AC-19 base pass is recorded honestly as a control, so its RED comes from a planted fault, as RV-14 noted.

---

## 6 · The sampling result (D-617 (4); required)

**Machine `Effect:` and `Provenance:` lines:** none in the register (search: 0 matches). Column (3) is therefore "none" for every row. Every effect is prose: an italic `*Effect:*` in Q&A rows, or a statement cell.

| Row | (1) Question and answer verbatim | (2) PDGE's effect wording | (3) Machine line | (4) Is the effect authorised by the Principal's words? |
|---|---|---|---|---|
| D-636 (1) | yes | "S3 is revised as stated" | none | **Yes.** S1 adds a mechanism change, disclosed to the Principal in D-637 (Q2) |
| D-636 (2) | yes | "S3 is revised as stated; T11 is aligned" | none | **Yes.** "T11 is aligned" restates the question's own "the builder will fix the test either way" |
| D-636 (3) | yes | "The order is: PBDIGIT-456 built and accepted, then 455-1 built. S2 §13.0 states it" | none | **Yes** (O-4). "S2" is RV-14's numbering; this commission calls it S3 |
| D-636 (4) | yes | "Row D-636 (4a) below" | none | **Yes** |
| D-636 (4a) | — (a correction row) | the instruction in D-632 (7a) is "Session A's account, not a recorded ruling"; the ratification rests on D-632 (7) | none | **Yes.** It states exactly what the answer's description authorised. (7a) is not edited. Formatting: a lone row with no table header |
| D-636 (5) | yes | "PDGE sends the rule once to the running sessions" | none | **Yes** for the effect. **That the message was sent is NOT VERIFIABLE.** The answer's premise, "new sessions get it … automatically", is PDGE's wording and did not hold in this session (R15-05) |
| D-637 | yes | "PDGE drafts RV-20261214-15 for the Principal's approval" | none | **Yes.** The question's "I verified fingerprints and re-ran both plans' checks myself" is PDGE's claim (not verifiable; consistent with commission §4). The commission's scope (R14-01 … R14-06 and S3's R14-08) is a little wider than the answer's description ("only that R14-01 and R14-02 are closed … one-line fixes"). D-638 approved that wider scope, so no authority is exceeded |

**Pattern.** As in RV-12 … RV-14, the drift is PDGE's interpretive additions, and none of them widens a permission. The one item of substance is D-636 (5)'s unverified premise.

---

## 7 · Referrals

**To the Principal:**
1. **R15-01:** require the 4 (b) correction and its fixture before the Build Authorisation, or accept the residual explicitly.
2. **R15-05:** confirm how the interim rule reaches new sessions, or weigh it as unreliable at risk acceptance.
3. **Q5's additions** to S1 §8 item 3's risk acceptance list.
4. **O-4:** whether "accepted before 455-1's Build Authorisation" is the intended reading of D-636 (3).

**To Session A:**
- R15-01, R15-02, R15-04;
- R15-03 (a) for S1 and R15-03 (b) for S3.

**To PDGE:**
- R15-05;
- O-3: mark the Revision 5 sentence as narrowed at the next protocol revision.

---

## 8 · Verdicts (separate)

| Subject | Verdict | Grounds |
|---|---|---|
| **S1**, PBDIGIT-456 plan Rev 1.9 | **ACCEPT WITH FINDINGS** | R14-01, R14-02, R14-03, R14-04 and R14-06 are closed; R14-05 (a) is partly closed. D-636 (1) and (2) are faithful. **Correct before any Build Authorisation:** R15-01 (MODERATE). **MINOR:** R15-02, R15-03 (a), R15-04 and R15-05 |
| **S2**, protocol Rev 12, the G-18 row | **ACCEPT** | R14-07 is closed. PDGE's disclosed wording point is adequately handled by the narrowing clause in the same cell (O-3). **A positive verdict does not adopt the protocol** |
| **S3**, PBDIGIT-455 plan Rev 4.6 (§6.5, §13.0, §14, §16; §17/§18 for R14-05 (b)) | **ACCEPT WITH FINDINGS** | R14-07, R14-05 (b) and R14-08 (a)–(c) are closed. D-636 (3) is faithful. **MINOR:** R15-03 (b) |

**A verdict is not a Build Authorisation.** No verdict approves, accepts or authorises anything.

---

## 9 · Completion declaration

**Read:**
- the commission, I1 and S1 in full;
- S2 and S3 in the parts listed in §2;
- the I2, I3 and I4 files listed in §2;
- the pinned register lines 3955–3984 and the working-tree lines 3964–3998, with D-632 (7a) by search;
- the observer and the post-commit hook body; `.husky/` listed; `.claude/CLAUDE.md` lines 1–8;
- the registry entries and the activation act.

**Run:** nothing, including no runners and no self-tests. **Written, changed or committed:** nothing. **Side effects:** none.

**NOT VERIFIABLE:**
- every hash, including the `SHA256SUMS` checks the skill session reported;
- that the commission equals draft `67a1746b…2c19`;
- the parentage and order of any commit (for example `e1c385d91` before `542d45123`);
- that the base contains `7823b93ac`;
- the Rev 1.8 → 1.9 and Rev 4.5 → 4.6 diffs;
- the runner and self-test outputs, and the RED/GREEN claims (rev19 "RED 23", rev46 "RED 16");
- that rev18 and rev45 are unedited since they were first filed;
- that the evidence outputs were produced by the filed scripts;
- the byte equality of the two register copies (compared by reading);
- that PDGE sent D-636 (5)'s message;
- whether other sessions load the CLAUDE.md note.

**Dispositions.** The closure table uses the commission's CLOSED, PARTIALLY CLOSED or OPEN. Every R15 item is a NEW FINDING. The items above are NOT VERIFIABLE.

My work under this commission ends with this report.

**Files referenced (absolute paths):**
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-15-pbdigit456-recheck-commission.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev12.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-14-records-recheck-report.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/ (SHA256SUMS, expected-failures.json, d627_check.py, rev18_check.py, rev19_check.py)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/ (SHA256SUMS, c2-publish-guard.sh/.out, commit-only-refusal.sh/.out, f4-f5-accounting.sh/.out, append-measure.out)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-plan-checks/ (SHA256SUMS, expected-failures.json, README.md, rev45_check.py, rev46_check.py)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md (lines 3930, 3937, 3964–3998)
- /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/cee6fd25-597e-46de-a73b-e3c70ce8468a/scratchpad/rv15/register-pinned-42f6e177.md (lines 3955–3984)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/scripts/observations/test-presence-observer.php
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/scripts/observations/git-hooks/post-commit
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/CLAUDE.md (lines 1–8)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/platform/registry.yaml (lines 464–492)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md