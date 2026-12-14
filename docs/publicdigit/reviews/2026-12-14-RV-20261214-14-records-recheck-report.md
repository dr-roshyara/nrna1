# RV-20261214-14: narrow re-check of the RV-20261214-13 corrections (protocol Rev 11, PBDIGIT-455 plan Rev 4.5, PBDIGIT-456 plan Rev 1.8)

**To:** the Principal and PDGE, at the same time (D-612 (1)).
**Reviewer:** PD-Reviewer (AST-023). I am a new pd-reviewer subagent, started by the `/role-pd-reviewer` skill session (AST-022).
**Date:** 2026-12-14.
**Delivery:** I cannot send this report myself. The skill session relays it byte-exact. PDGE files it after a fingerprint check and must not alter, filter or reinterpret it.

**The verdicts in brief.** Each verdict is an opinion. None of them adopts the protocol, accepts a plan or a risk, or authorises a build.
- **S1, protocol Rev 11: ACCEPT WITH FINDINGS.** All four RV-13 items addressed to S1 are closed. One new MINOR finding (R14-07).
- **S2, PBDIGIT-455 plan Rev 4.5: ACCEPT WITH FINDINGS.** R13-02, R13-06, R13-08 and the named R13-07 items are closed. Three new MINOR findings: R14-05 (S2 part), R14-07 and R14-08. §13.0 is accurate except where R14-08 says otherwise.
- **S3, PBDIGIT-456 plan Rev 1.8: ACCEPT WITH FINDINGS.** R13-03, R13-04, R13-05 and R13-09 are closed. **The new file-move mechanism brings two MODERATE findings. Both should be corrected before any Build Authorisation:**
  - **R14-01:** step 4 can silently throw away other sessions' uncommitted work on the allowlist paths;
  - **R14-02:** test T11 contradicts the Rev 1.8 procedure.

**There is no BLOCKER, CRITICAL or MAJOR finding.**

Mapping to the role's 14 sections (pd-reviewer.md §8): identity is above. The commission is in §1. Sources and work inspected are in §2. Verification performed is in §1 and the completion declaration. Findings are in §4. Architecture, requirements and TDD are covered briefly in Q2, Q5 and Q6, because the re-check is narrow. Commission compliance and unverified items are in §1 and §9. Referrals are in §7, verdicts in §8, completion in §9.

---

## 1 · Checks

**Activation check: ACTIVATED.** Scope: Stage 1, independent review. Date: 2026-12-13.
- `.claude/platform/registry.yaml`: AST-022 (line 464) and AST-023 (line 479) are both `adoption: verify`, with `entry_approved: 2026-12-13`.
- `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md` records an act issued by the Principal: scope Stage 1, date 2026-12-13. Its §3 update records the RB-17 condition as satisfied.
- Neither record holds a hash of `.claude/agents/pd-reviewer.md`, so there was nothing to compare.

**Commission check: VALID, and used unchanged.**
- **The file:** `docs/publicdigit/reviews/2026-12-14-RV-20261214-14-records-recheck-commission.md`. It contains:
  - the approval block (lines 5–15);
  - full SHA-256 values for S1–S3 and I1–I5;
  - the scope (§1, items 1–4) and questions 1–6;
  - the sampling clause (§2), the rules (§6) and the output structure (§7).
- **The approval matches D-635.** Read in the working-tree register (§11.405, line 3962), the question text and the answer label are identical to the commission's lines 9–10.
- **Conflict, recorded.** PDGE drafted the commission, wrote S1 and recorded D-632 … D-634, so I treated every PDGE text as non-independent. I continued because the Principal's approval is recorded.
- **Authors of S2 and S3:** Session A, as PD-Implementation-Engineer. I authored none of the subjects.
- **Brief:** none was supplied, so there was nothing to reconcile (D-632 (6)).
- **I neither widened nor narrowed the scope.** I sampled only D-632 … D-634. I read D-635 only for the commission check.

**The commission against its approved draft.** The commission states draft SHA-256 `185627f2…e023`, and D-635 quotes the same fingerprint. **NOT VERIFIABLE** that the filed text equals that draft: the draft is not available as a separate object, and I cannot compute hashes.

**I5, the register: which copy is the baseline.** I read both copies:
- the pinned copy at `.../scratchpad/rv14/register-pinned-0f194ad1.md`, hash-verified by the skill session (source-declared to me);
- the working tree.

What I found:
- §11.402 D-632, §11.403 D-633 and §11.404 D-634 sit at the same lines (3919–3955) in both copies, and read identically.
- The pinned copy ends with "Next free: D-635." at line 3957.
- The working tree replaces that line with §11.405 D-635 (lines 3957–3962) and "Next free: D-636." (line 3964). That matches the declared +8/−1.

**My judgement:** the pinned copy is the baseline, and D-635 lies outside it, as the commission says. **Limit:** I compared by reading, not byte for byte.

**Independence declaration (D-612 (2)):**
- **Fresh agent, with no author context.** This is self-reported, and I cannot verify it.
- **Read-only.** My only tools are Read, Grep and Glob. That is a fact. I wrote, changed and ran nothing.
- **My own earlier part: none.** I took no part in RV-20261214-07 (either run), RV-10, RV-12 or RV-13. I read the RV-13 report only as input I1.
- **The skill session's part, as relayed to me:**
  - through other fresh agents, it ran RV-20261214-01, -02, -03, -05, -06, -07 (two runs), -08, -09, -10, -11, -12 and -13, and relayed every report verbatim;
  - for RV-13, it stopped a first launch after one sentence, before any finding, and relaunched it with the Principal's brief;
  - it did not run RV-04, and it wrote no subject.
- **This report does not prove independence.**

**What I could not do:**
- **I computed no hash.** Every SHA-256 below is source-declared.
- **I could not run the plan-check runners or the self-tests.** Their results in commission §4 are PDGE's claim.
- **I have no git,** so I verified no commit, parentage, base containment or diff.

---

## 2 · Sources (all hashes source-declared; I computed none)

| # | Artefact | Commit and SHA-256 (as given) | How I read it |
|---|---|---|---|
| C | the commission | `608d43f16`, `0b82203e…a0ca1` | in full |
| S1 | `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev11.md` | `7eb506faf`, `57a8e55e…6b62` | lines 1–140 and 300–429 (the header, §1g, §1f, the transition table, §3.4c–§3.6 and G-18); the rest by search (§6 line 475, Appendix lines 508–547). I did not read Rev 10, so **a line-by-line comparison of Rev 10 and Rev 11 is NOT VERIFIABLE**. I checked the Rev 11 annotations themselves |
| S2 | `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md`, Rev 4.5 | `1584ea5bb`, `cb9e677c…3db5` | lines 1–20, 295–349, 440–539 and 690–804, plus §25 by search |
| S3 | `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md`, Rev 1.8 | `de007d78a`, `2072f6d6…ae34` | in full (310 lines) |
| I1 | `docs/publicdigit/reviews/2026-12-14-RV-20261214-13-records-rereview-report.md` | `42c0f450b`, `e0607787…1372` | in full |
| I2 | `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/` | `de007d78a`; `SHA256SUMS` `b7718e27…65c6` | every file in full (run-plan-checks.py, runner_selftest.py, expected-failures.json, rv12, d627, rev17 and rev18 checks, SHA256SUMS) |
| I3 | `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/` | `de007d78a`; `SHA256SUMS` `a078577d…592f` | c2-guard.sh/.out, f4-f5-accounting.sh/.out, append-measure.out, git-rm-refusal.out and SHA256SUMS in full. append-measure.sh, append-writer.php and git-rm-refusal.sh not read |
| I4 | `docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-plan-checks/` | `72e17c691`; `SHA256SUMS` `623766f9…18af9` | run-plan-checks.py, README.md, expected-failures.json, rev45_check.py and SHA256SUMS in full. d623_check.py and runner_selftest.py not read. rv12_check.py was read as I2's copy, which has the same declared hash (`cd2864f9…`) |
| I5 | the register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` | `683103158`, `0f194ad1…19c5`; the working tree, `77f6b56b…1a33`, is declared different | pinned copy lines 3895–3957; working tree lines 3940–3964 |

**Read beyond the list, to test claims:**
- the PBDIGIT-456 story, by search (D-632 (8));
- `.claude/CLAUDE.md` lines 1–7 (D-632 (5));
- `.husky/` listed, and `.husky/pre-commit` in full (the "advisory" claim);
- the register searched for lines beginning `Effect: ` or `Provenance: `: 0 matches;
- `docs/publicdigit/records/**`: no files;
- the registry entries and the activation act.

---

## 3 · The closure table (R13-01 … R13-12)

**The commission's map is correct, with one addition:** R13-08 / D-632 (3) is also carried into S1 (§3.4e, line 388). See the sampling notes.

| Finding | Subject | Disposition | Evidence |
|---|---|---|---|
| **R13-01** | S1 | **CLOSED** | §3.4e line 380: an in-flight story takes its state from the cited rows, the act's approval counts as `(Principal-stated, D-nnn)`, and "the mapping rules apply only to stories not in flight". Line 381: the Rev 6/7 line is marked "*(history … replaced by the line above)*". Line 387 is limited to stories "**not in flight** only". §1g line 119 |
| **R13-02** | S2 | **CLOSED** | Line 312: the source commit is "the commit the draft was taken from"; check (i) the commit exists; check (ii) the filed file hashes to the recorded SHA-256; the file is "**not** required to exist at the source commit". Row 11d (k′) (line 521) has the positive case (act, then file in a later commit F) and a negative (a non-existent sha). Also AC-27 (line 730) and PF-43 (line 697) |
| R13-02 | S1 wording | **CLOSED** | §3.4e line 389, the same wording, "in the real order (act, then file)" |
| **R13-03** | S3 | **CLOSED** | Step 4 (line 70): the only retry happens before any observer writes the new path, and it first verifies that the copy still equals s1. Step 5 (line 71): "never truncated or overwritten after step 4"; old-path lines after the prefix are appended. Also T13 (iv) (line 127) and PF-9 (line 143). *T11 is not aligned with this: R14-02* |
| **R13-04** | S3 | **CLOSED** for (a), (b), (c) and the recovery | **(a)** a private `GIT_INDEX_FILE`, then `commit-tree`, so C2 cannot carry another session's staged file (line 68). **(b)** C2's files are in no shared index or working file until the compare-and-swap (line 68; §17 line 302). **(c)** the `.git/info/exclude` entry is added in step 1, before the copy in step 3 (line 67). **Recovery:** step 6, forward only (line 72). T13 (iii), T14, PF-10 and PF-11. **The mechanism opens new risks:** R14-01, R14-03 and R14-04 |
| **R13-05** | I2, I4 | **CLOSED** (by reading the code; not run) | Both runners are identical in text. They do the following: `SHA256SUMS` first (lines 18–29); exit code 0 or 1 (line 40); empty stderr (line 42); a closing `N failing` line (line 44) with a matching count (line 48); exit consistent with N (line 50); then a two-way comparison by name (lines 56–61) |
| R13-05 | S3 §15 | **CLOSED** | Lines 273–279 describe the runner as coded. `runner_selftest.py` has 10 cases (2 valid, 8 faults), as claimed. "RED 8 → GREEN" is **NOT VERIFIABLE** |
| **R13-06** | S1 | **CLOSED** | G-18 row (line 415): `[merge-undetectable]` "whenever there is no merge satisfying the contract, including when no merge has been made yet … awaiting merge … a standing state". *A new wording issue: R14-07* |
| R13-06 | S2 | **CLOSED** | §6.5 line 306; §25 line 956 |
| **R13-07** | S1 | **CLOSED** | Line 6 cites D-627 (2). §6 line 475 marks "the 456 sample" as superseded by D-627 (2) |
| R13-07 | S2 | **CLOSED** for the named items | **Corrected:** line 12 (AC-11 … AC-30); line 13 (Rev 1.8 `de007d78a`); line 7 (routing wording); §18 item 2 (no request to rule already-ruled questions); line 799 (D-621, D-623, D-624 (4), D-632, D-633); a single "Protocol:" line (801); "Rev 10 to come" removed. *Minor residue: R14-05 (b)* |
| R13-07 | S3 | **PARTIALLY CLOSED** | **Named items corrected:** F-9 (line 42); the guide row (line 94: D-627 (2), "is a blob"); §8 item 1 (line 176); traceability (line 193). **New staleness** from the Rev 1.8 mechanism change: R14-05 (a) |
| R13-07 | the 456 story | **CLOSED** | Dated additions at lines 7 and 38, under the notes at lines 5 and 36. The original lines are kept |
| **R13-08** | S2 | **CLOSED** | Line 340: before the act, the views count `DONE (<qualifier>)` as not done and list it under needs attention; the classifier is unchanged (E-10). Lands in 455-5. Also 11d (l), AC-27 and PF-44 |
| **R13-09** | S3, I3 | **CLOSED**, with a residue | **Filed:** the measurement (`append-measure.*`), the `git rm` refusal (`git-rm-refusal.*`) and the F-4/F-5 accounting (`f4-f5-accounting.*`). **Explained:** F-4 (line 37: post-commit only, not merges; one copy per worktree) and F-5 (line 38). **macOS** is stated as not measured (line 285). *Residue: R14-06* |
| **R13-10** | register | **CLOSED** for (7b)–(7e); **PARTIALLY CLOSED** for (7a) | Lines 3937–3941. (7a) states the instruction as fact, although its only provenance is Session A's quotation: R14-09 |
| **R13-11** | register | **CLOSED** | D-632 (6) (line 3929). Applied in this commission (line 17), and no brief was supplied to me |
| **R13-12** | `.claude/CLAUDE.md` | **CLOSED** (the note exists) | Lines 1–5: "TEMPORARY — commit only named files (D-632 (5); remove when PBDIGIT-456 lands)". *Whether every session loads it: observation O-1* |

---

## 4 · New findings, by severity (all NEW FINDING)

### MODERATE

**R14-01 · S3 §3 step 4 (line 70) and step 1 (line 67): updating the shared index and working tree can silently discard other sessions' work**
- **The defect.** After the compare-and-swap, step 4 runs `git reset -q -- <allowlist> <old path>` and then `git checkout C2 -- <allowlist files>` in the **shared main tree**.
  - `reset` drops anything another session has staged on those paths.
  - `checkout <commit> -- <path>` overwrites uncommitted changes in the working tree without warning.
- **Which paths are exposed.** The §4 allowlist includes `.gitignore` (often edited) and other lanes' guide files: `developer_guide/knowledgeos/01_…`, `developer_guide/frontend/01_…`, `…/engineering_observations/02_…` and `04_…`, and `00_index.md`.
- **Why nothing catches it:**
  - step 1's check looks only at **committed** changes ("no C2 path changed between `merge-base(B, H1)` and H1");
  - step 6 (iii) only confirms afterwards that the tree equals C2, which is exactly the state after the overwrite;
  - no fixture covers it, and the `c2-guard.sh` experiment had no uncommitted edit on an allowlist path;
  - the commit hold is coordination only (§8 item 3).
- **Impact.** Another session's uncommitted work can be lost without a trace. That conflicts with the plan's own rules: "delete nothing" (step 6) and "No … data may be lost" (§1). This risk is new: the Rev 1.7 procedure staged in the open, where a conflict would have been visible.
- **Required outcome:**
  - immediately before step 4, a verify-or-stop check that every allowlist path is unmodified in the shared index and the working tree relative to H1, with a stated action if it is not;
  - a fixture (in the T13/T14 style) that plants an uncommitted edit on an allowlist path;
  - disclosure among the risks in §6.
- **Author:** Session A. **Verify by:** the re-check of the corrected step and the fixture. **Decision owner:** the Principal, through the Build Authorisation.

**R14-02 · S3 §5 T11 (line 126) against §3 steps 4–5 (lines 70–71) and §1: the step-order test contradicts the procedure; C2's own observation is lost**
- **The contradiction:**
  - T11 runs "§3 steps 1–6, committing through the real hook", and expects "the new path = the committed lines, then the appended lines, **then one line for C2**";
  - step 4 states "**no line for C2** (`commit-tree` runs no post-commit hook)";
  - step 5 states "Line order in the local stream is not chronological": old-path lines reconciled in step 5 come **after** lines that later commits wrote to the new path.
- **Impact:**
  - as specified, T11 cannot pass under the Rev 1.8 procedure, so the implementer would have to depart from the approved plan (EP-01: stop and revise);
  - C2's commit observation is never recorded, against §1 ("The commit observation is still recorded"). This is disclosed only inside a table cell, and it is missing from §6 and from §8 item 3's risk list.
- **Required outcome:**
  - align T11 with Rev 1.8: no hook for C2, and the multiset and prefix properties instead of the old order;
  - state whether C2's missing observation is accepted, or recorded another way (the author chooses), and add it to the risk list.
- **Author:** Session A. **Verify by:** the re-check. **Decision owner:** the Principal, at risk acceptance.

### MINOR

**R14-03 · S3 §3 steps 1, 3 and 4: unstated preconditions and an undefined stop**
- **Preconditions not stated.** `git update-ref refs/heads/election-flow-updated C2 H1` moves the branch under whichever worktree has it checked out, and leaves that worktree's index untouched. Step 1 does not verify:
  - that the main tree's HEAD is the symbolic ref to that branch;
  - that no other worktree has the branch checked out (Git normally refuses this, but `--ignore-other-worktrees` or `--force` bypass it);
  - that no merge, rebase or cherry-pick is in progress in the main tree.
- **An undefined stop.** Step 3's "Verify or stop" has no defined continuation. Before step 4 nothing writes the new path, so discarding the copy and returning to step 1 is safe. The plan should say so, so that no one improvises the R13-03 pattern.
- **Required outcome:** state these preconditions in step 1, and state step 3's continuation.
- **Author:** Session A.

**R14-04 · S3 §3 "Afterwards" bullet 1 (line 75) and §4 `.gitignore` row (line 89): the old-path ignore exists only in this clone**
- **What the plan relies on.** The old path is protected from being tracked again only by `.git/info/exclude`, which is local to this clone. C2's `.gitignore` adds only `/engineering/verification/observations/local/`.
- **What follows.** After the D-633 merge to `main` and its upload, other clones have neither tracking nor an ignore for the old path. So the claim "a broad `git add` cannot re-track it" holds for this clone only.
- **Required outcome:** limit the claim to this clone, or extend the protection. The author chooses; I prescribe nothing.
- **Author:** Session A.

**R14-05 · Staleness has come back (S3 from the mechanism change; S2 minor residue)**
- **(a) S3:**
  - §4 row 1 (line 87): "C2 removes the old path with **`git rm -f`**, only after §3 step 3's byte check";
  - §6 (line 160): "copied and byte-checked before `git rm -f`";
  - §6 (line 162): "*The index-only form is not used (R12-11): it would leave the old path as an untracked, unignored file*". Rev 1.8 does remove the path index-only, in the private index (step 2), and ignores it locally (step 1);
  - PF-7 (line 146): "`git rm -f` … (§3 steps 1 and 4 swapped)", which no longer describes any step;
  - the review-depth line (line 14) omits RV-13.
  - **A related tension:** `d627_check.py` line 18 requires `git rm -f` in the PF-7 row. Correcting PF-7 would therefore create a new d627 failure to pin, and S3 should say how it will handle that.
- **(b) S2:**
  - lines 707, 768 and 801 still read "Rev 9 `490e3c0e4` reviewed in RV-20261214-12";
  - Rev 10 (`fce976f9c`, reviewed in RV-13) is missing from the protocol list (line 801);
  - Q-455-16 (line 787) says "mirrored in protocol Rev 9";
  - "Reviews:" appears twice (lines 800 and 802).
- **Required outcome:** make these lines match Rev 1.8 and Rev 11.
- **Author:** Session A.

**R14-06 · S3 and I3: claims that go beyond the filed evidence**
- **F-4's "20 made in other worktrees" (line 37) is inferred, not shown.** `f4-f5-accounting.sh` line 9 puts every commit that is neither matched nor a merge into that bucket. A commit made here whose hook failed would land in it too.
- **No evidence is filed for:**
  - "`--only` was tried first and rejected" (§17, line 302);
  - "re-run for Rev 1.8 with the same result" (line 285). `append-measure.out` carries no date.
- **`c2-guard.out` shows single-process behaviour only.** T13's concurrency cases are planned, not run. S3 does not claim otherwise.
- **Required outcome:** label F-4's split as inferred, or show it; file or withdraw the two unfiled claims.
- **Author:** Session A.

**R14-07 · S1 G-18 row (line 415) and S2 §6.5 (line 306): the way out of "awaiting merge" is misstated**
- **What the text says:**
  - S1: "**The way out is the Principal's T-11p decision**";
  - S2: "The way out of **every** G-18 stop is a Principal `Merge: <sha>` effect … without one the slice stays `build accepted`".
- **Why that is now wrong.** Since R13-06, G-18 also covers the ordinary "awaiting merge" state. Read literally, the text says that a normal `--no-ff` merge satisfying the contract (T-11) cannot take an accepted slice out of G-18.
- **Impact.** An implementation or a fixture could encode T-11p as the only exit. This gates 455-2 and adoption, not 455-1.
- **Required outcome:** state that "awaiting merge" ends with a T-11 merge satisfying the contract, and that T-11p is the exit only for undetectable cases.
- **Authors:** PDGE (S1) and Session A (S2).

**R14-08 · S2 §13.0 (lines 487–501): 455-1's readiness list is not complete**
- **(a) Risk acceptance is missing.** §14 (line 707) and §18 item 2 tie plan approval to "explicit risk acceptance", because the overall tier is R3. §13.0 item 1 does not list it.
- **(b) Guide 01 is missing.** §13 line 473 says guides 01 and 03 are updated in 455-1 and 455-5, but item 5 names only guide 04.
- **(c) The base requirement is unexplained, and "independent" over-states.** Item 4 requires a base that "contains `7823b93ac`" without a reason. RV-13 Q6 asked only for "a current base" for 455-1. "The two are independent" (line 499) leaves out an interaction:
  - a 455-1 build worktree on such a base accumulates old-path log lines while PBDIGIT-456 is open;
  - that falsifies S3 F-5's premise ("no other worktree contains `7823b93ac`"), on which S3's §6 row 2 and its "Afterwards" bullet 3 rely;
  - the T12 procedure is then needed.
- **Required outcome:** add (a) and (b); state the reason for (c) and the ordering interaction with PBDIGIT-456.
- **Author:** Session A. **Decision owner:** the Principal.

**R14-09 · Register D-632 (7a) (line 3937): an instruction stated as fact, on hearsay provenance**
- **What it says.** (7a) states that the change was made "on the Principal's direct instruction to Session A, quoted by Session A as …". The only provenance is Session A's quotation.
- **The inconsistency.** (7d) treats the same kind of location-less instruction as "PDGE's account, not a recorded ruling".
- **What stands regardless.** The ratification itself rests on D-632 (7)'s answer, which the Principal's words authorise.
- **Required outcome:** label the instruction in (7a) as Session A's account, or cite where it is recorded. This would be a new row, as D-632 (7) requires.
- **Author:** PDGE. **Decision owner:** the Principal.

### Observations (unranked; not findings)

- **O-1 (R13-12).** The note is in `.claude/CLAUDE.md`, lines 1–5. The project instructions loaded into **this** reviewer session did not contain it: the injected copy begins at "Engineering Process — EP-01". I cannot tell why. It may be a snapshot taken before the note was added. So whether "every session loads it" is **NOT VERIFIABLE**.
- **O-2 (R13-05).** The runner checks its own hash in `SHA256SUMS`. That detects accidental edits only: an edited runner can skip the check.
- **O-3 (D-632 (2)).** The source-commit check proves only that the commit exists, as ruled. Whether the draft really derives from that commit rests on PDGE.
- **O-4 (D-632 (3), D-633).** The pre-baseline override lands in 455-5, and the main merge needs only 455-1. Until 455-5, the current views keep counting `DONE (design)` as done. That is the status quo, not a regression.
- **O-5.** A difference RV-13 raised in its Q5 remains: a `to be stated` field. S1 line 378 says "left empty and listed"; S2 line 320 makes the story `unmapped`. Under D-632 (1), an in-flight story with an incomplete entry would therefore still become `unmapped` under S2. It is not reopened here, but it is listed for adoption (Q6).

---

## 5 · Answers to questions 1–6

**Q1 · Closure.** See §3.
- **CLOSED:** R13-01, R13-02, R13-03, R13-04, R13-05, R13-06, R13-08, R13-09, R13-11 and R13-12. Also R13-07 in S1, in S2 (for the named items) and in the story; and R13-10 for (7b)–(7e).
- **PARTIALLY CLOSED:** R13-07 in S3 (R14-05); R13-10 (7a) (R14-09).
- **OPEN:** none. **SUPERSEDED:** none.

**Q2 · Rulings applied faithfully.**

| Ruling | Where it is applied | Narrowed or widened? |
|---|---|---|
| D-632 (1) | S1 §3.4e lines 380, 381 and 387 | **Faithful.** Both parts of the answer are present: the cited rows, and the act counting as Principal-stated |
| D-632 (2) | S2 line 312, 11d (k′), AC-27, PF-43; S1 line 389 | **Faithful** |
| D-632 (3) | S2 line 340, 11d (l), PF-44, AC-27 | **Faithful.** S1 line 388 also carries it. The answer names only "the records plan", so this is PDGE's mirroring into a draft that is not in force. It does not widen anything |
| D-632 (4) | S3 §3 | **Faithful in substance.** The answer asked for "a commit that can only include its own named files", the ignore before the copy, and a recovery. S3 adds a compare-and-swap publication, which the Principal was told about in D-634's question. The added technique brings R14-01 and R14-03. The ignore is local (`.git/info/exclude`): R14-04 |
| D-632 (5) | `.claude/CLAUDE.md` lines 1–5 | **Faithful** (O-1) |
| D-632 (8) | story lines 7 and 38 | **Faithful:** additions only |
| D-633 | S2 header line 13; §13.0; §16; §18. S3 §8 item 1 | **Faithful.** "Acceptance" comes from PDGE's effect wording (see §6) |

**Q3 · S3's new file-move mechanism.**
- **Does it close R13-03 and R13-04 (a)–(c)? Yes** (§3).
- **New risks:**
  - **`commit-tree` runs no hooks.** This is disclosed. I verified that `.husky/` holds only `pre-commit`, `post-commit` and `pre-push`, and that `pre-commit` always ends with `exit 0` (working tree). The consequence that is not disclosed properly is the missing C2 observation and T11's contradiction (R14-02).
  - **The index and working tree out of step after `update-ref`.** Step 4 updates C2's paths at once. A commit made from a stale index in that instant is caught by step 6 (ii), and the recovery runs forward. A commit made with explicit paths, as the CLAUDE.md note requires, builds from HEAD. **But the update itself can destroy another session's uncommitted work: R14-01.**
  - **Another worktree on the same branch.** This is not addressed: R14-03.
  - **The recovery** ("stop, delete nothing, correct forward, never rewrite") is sound and loses no data. One gap: a stop at step 3 has no defined continuation (R14-03). And swept log lines can only be reported, not removed (stated in the plan).
- **Claims beyond I3:** R14-06. `c2-guard.out` supports, in one process: the exclude stops `add -A` from staging the copy; the private-index commit; the compare-and-swap succeeding and being refused; a foreign staged change surviving; the old path untracked and kept on disk.

**Q4 · The runners (R13-05).**
- **A crash, a missing count or a changed check:** each is now caught, by reading the code (§3).
  - An uncaught Python exception exits 1, which counts as a valid exit code, but it writes to stderr and prints no count line, so it fails the run.
  - A changed file fails the `SHA256SUMS` check (O-2).
- **The six by-design failures are each correctly caused:**
  - `rv12`, "R12-14 confirmation record not stated": step 0 (S3 line 66) has neither "register row" nor "SHA-256" (check line 38);
  - `rv12`, "R12-11 git rm --cached remains in 456": step 2 now contains "`rm --cached`" in the private index (check line 33);
  - `d627`, "status not Rev 1.6": line 3 has no bold `**Rev 1.6**`;
  - `d627`, "git rm -f after byte check (with reason) missing": "local modifications" is gone from §3 (check line 12);
  - `d627`, "BA wording stale": §8 says "`rm -f`", not "git rm -f" (check line 20);
  - `rev17`, "status not Rev 1.7": the same pattern.
- **No assertion weakened, on the evidence I have.** The check hashes in `SHA256SUMS` (rv12 `cd2864f9…`, d627 `b22011ba…`, rev17 `ca39fa99…`) equal S3 §15's Rev 1.7 "committed" values (source-declared), so the files are unchanged.
- **Does R12-11's intent survive?**
  - **In substance, yes:** step 5's sentence and step 6 (iv).
  - rev18 line 19 asserts it only as text ("untracked and absent", "R12-11", "intent").
  - §6 line 162 contradicts the new form (R14-05).
- **The limits of these checks.** All the checks are document-contract checks. They show that statements are present, not that the procedure is correct. R14-01 and R14-02 pass every check.

**Q5 · 455-1 build readiness (§13.0).**
- **Accurate:**
  - the two shared-configuration approvals (D-613 (1), D-617 (3));
  - Q-455-17;
  - the D-579 Build Authorisation, R2 with full review, the allowlist from row 455-1, and the tests (rows 1, 9, 12, 12b and §13.4);
  - guide 04;
  - the interim rule;
  - the "does not need" list (R13-01, R13-02 and R13-06; the baseline act; adoption; Q-455-16; Q-455-1a, -9, -11, -12 and -13; CI changes), which matches RV-13 Q6.
- **Incomplete:** R14-08 (risk acceptance, guide 01, the base requirement and the interaction with PBDIGIT-456).

**Q6 · What remains before each of the four separate acts.**
- **The protocol's adoption (S1):**
  - correct R14-07;
  - the Principal's governance act;
  - the Q-455-16 grammar;
  - still open: Q-455-13, Q-455-1a, the harness maintainer (Z-3), RB-26's provenance limit, and the `to be stated` difference (O-5);
  - the baseline act stays a separate act.
- **Plan acceptance:**
  - **S2:** the Principal's approval; confirmation of AC-11 … AC-30 (D-581); rulings on Q-455-1a, -9, -11, -12, -13, -16 and -17; R14-08; and optionally R14-05 (b) and R14-07.
  - **S3:** a revision correcting R14-01 and R14-02. R14-03 … R14-06 are minor. How deep a re-check goes is the Principal's call.
- **Risk acceptance:**
  - **S2:** explicit, because the overall tier is R3, with a separate acceptance for 455-7.
  - **S3:** R1. §8 item 3's list (the interim state; NFS, Windows and macOS not measured; the hold as coordination only) should add:
    - the hook bypass by `commit-tree`, and C2's missing observation (R14-02);
    - the ignore being local to this clone (R14-04);
    - any remaining overwrite risk, if R14-01 is not mechanised.
- **Build Authorisation, 456:**
  - the Principal's explicit approval of the hook body and the observer (D-603 (1), D-617 (3));
  - a Build Authorisation naming: the base (`abb5abd64` or later; that it contains `7823b93ac` is **NOT VERIFIABLE** by me), the allowlist, the `.git/info/exclude` operation, steps 1–6 as corrected, the recovery, the tests, and guide 12.
- **Build Authorisation, 455-1:**
  - the §13.0 list, plus risk acceptance and guide 01 (R14-08);
  - strict TDD with a behavioural RED (row 12's AC-19 base pass is recorded honestly as a control, so its RED comes from planted fault PF-16).
- **The main merge (D-633)** follows acceptance of both, after the R11 questions.

---

## 6 · The sampling result (D-617 (4); required)

**Blocker records:** none exist (`docs/publicdigit/records/` is empty).

**Machine `Effect:` and `Provenance:` lines:** none anywhere in the register (searched). So column (3) is "none" for every row. Every effect is prose: an italic `*Effect:*` in Q&A rows, or an "Effect" column in statement rows.

| Row | (1) Question and answer verbatim | (2) PDGE's effect wording | (3) Machine line | (4) Is the effect authorised by the Principal's words? |
|---|---|---|---|---|
| D-632 (1) | yes | S1 corrected, line 361 marked as history | none | **Yes** (the "act counts" part is in the answer, and it is applied in S1) |
| D-632 (2) | yes | the S2 check and S1 wording corrected; a fixture added | none | **Yes** |
| D-632 (3) | yes | "S2 is extended; planning only" | none | **Yes.** S1's carriage is PDGE's mirroring (Q2) |
| D-632 (4) | yes | "S3 is revised accordingly" | none | **Yes in substance.** The technique (a compare-and-swap publication) is the author's choice, disclosed in D-634's question |
| D-632 (5) | yes | PDGE adds the note; removed when 456 lands | none | **Yes** (the answer itself grants the say-so) |
| D-632 (6) | yes | "The rule is as stated" | none | **Yes** |
| D-632 (7) | yes | corrections in (7a)–(7e) | none | **Yes** for the method (new rows) |
| D-632 (7a) | — (a correction row) | ratifies `aa3ac7031` | none | **Partly.** The ratification is authorised. The instruction is stated as fact on Session A's quotation (R14-09) |
| D-632 (7b), (7c), (7d) | — | PDGE's notes, not rulings | none | **Yes** |
| D-632 (7e) | — | PDGE's note; "**It was not authorised** (D-632 (6))" | none | **Mostly.** An admission against PDGE's own interest, consistent with R13-11. D-632 (6) is a rule for the future, so citing it as the basis is loose |
| D-632 (8) | yes | annotate the story, additions only | none | **Yes** |
| D-633 | the statement verbatim, "main merge after 456 and 455-1" | follows the **acceptance** of both; 455-2 … 455-7 do not gate it; nothing is merged; the R11 questions come first | none | **Mostly.** "Acceptance" and "455-2 … 455-7 do not gate it" are PDGE's reasonable reading. "R11 first" carries D-631 (1). Nothing is widened |
| D-634 | yes | PDGE drafts RV-14 | none | **Yes.** The question's "re-ran the save-hook plan's checks myself" is PDGE's claim; the commission says both runners were run (consistent; not verifiable) |

**Pattern.** As in RV-12 and RV-13, the drift is PDGE's procedural or interpretive additions, and none widens a permission. The one item of substance is (7a)'s provenance.

---

## 7 · Referrals

**To the Principal:**
1. **R14-01:** require a mechanical check that the allowlist paths are clean before S3's step 4, or accept the risk explicitly.
2. **R14-02:** is the missing observation for C2 acceptable?
3. **R14-08 (c):** should 455-1 be built before or after 456's move, given the interim log?
4. **R14-09:** should (7a) be relabelled as Session A's account, by a new row?
5. **O-1:** confirm that the temporary note reaches every lane's sessions.

**To PDGE:** R14-07 (S1); R14-09.

**To Session A:** R14-01 … R14-06 and R14-08; R14-07 (S2).

---

## 8 · Verdicts (separate)

| Subject | Verdict | Grounds |
|---|---|---|
| **S1**, protocol Rev 11 | **ACCEPT WITH FINDINGS** | R13-01, the S1 wording of R13-02, R13-06 and R13-07 are closed. D-632 (1)–(3) are faithful. **MINOR:** R14-07. **A positive verdict does not adopt S1 or approve the baseline** |
| **S2**, PBDIGIT-455 plan Rev 4.5 | **ACCEPT WITH FINDINGS** | R13-02, R13-06 and R13-08 are closed, with fixtures (k′) and (l) and PF-43/PF-44. The named R13-07 items are closed. D-632 (2), (3) and D-633 are faithful. **MINOR:** R14-05 (b), R14-07, R14-08. 455-1's readiness is accurate except for R14-08 |
| **S3**, PBDIGIT-456 plan Rev 1.8 | **ACCEPT WITH FINDINGS** | R13-03, R13-04 (a)–(c), R13-05 and R13-09 are closed, and D-632 (4) is faithful in substance. **Correct before any Build Authorisation:** R14-01 and R14-02 (MODERATE). **MINOR:** R14-03 … R14-06 |

**A verdict is not a Build Authorisation.** No verdict approves, accepts or authorises anything.

---

## 9 · Completion declaration

**Read:**
- the commission, I1 and S3 in full;
- S1 and S2 in the parts listed in §2;
- every I2 file; the I3 and I4 files listed in §2;
- the pinned and working-tree register rows D-629 … D-635;
- the PBDIGIT-456 story, by search;
- `.claude/CLAUDE.md` lines 1–7; `.husky/` listed and `pre-commit` read;
- the registry entries, the activation act and the role document (§4, §8, §9).

**Run:** nothing, including no runners and no self-tests. **Written, changed or committed:** nothing. **Side effects:** none.

**NOT VERIFIABLE:**
- every hash;
- that the commission equals draft `185627f2…e023`;
- the parentage of any commit;
- that the base contains `7823b93ac`;
- the Rev 10 → Rev 11 diff;
- the runner and self-test outputs, and the RED/GREEN claims;
- that the check copies equal their scratch originals;
- that the evidence outputs were produced by the filed scripts;
- the byte equality of the two register copies (compared by reading);
- the content of `aa3ac7031`;
- whether the CLAUDE.md note loads in every session.

**Dispositions.** The closure table uses the commission's CLOSED, PARTIALLY CLOSED, OPEN or SUPERSEDED. Every R14 item is a NEW FINDING, and the items above are NOT VERIFIABLE.

My work under this commission ends with this report.

**Files referenced (absolute paths):**
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-14-records-recheck-commission.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev11.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-13-records-rereview-report.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/ (run-plan-checks.py, runner_selftest.py, expected-failures.json, rv12_check.py, d627_check.py, rev17_check.py, rev18_check.py, SHA256SUMS)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/ (c2-guard.sh/.out, f4-f5-accounting.sh/.out, append-measure.out, git-rm-refusal.out, SHA256SUMS)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-plan-checks/ (run-plan-checks.py, README.md, expected-failures.json, rev45_check.py, SHA256SUMS)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md (lines 3895–3964)
- /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/cee6fd25-597e-46de-a73b-e3c70ce8468a/scratchpad/rv14/register-pinned-0f194ad1.md (lines 3895–3957)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/backlog/PBDIGIT-456-post-commit-hook-writes-tracked-file.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/CLAUDE.md (lines 1–7)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.husky/pre-commit
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/platform/registry.yaml (lines 464–492)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/roles/pd-reviewer.md