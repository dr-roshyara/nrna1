# RV-20261214-18: Build review of PBDIGIT-455 slice 455-1 (PD-Reviewer, AST-023)

**Verdict: ACCEPT WITH FINDINGS.** No BLOCKER, CRITICAL or MAJOR finding. One MODERATE and six MINOR findings. A verdict is not an acceptance: acceptance belongs to the Principal (EP-02, R-34).

## 0 · Review identity and independence declaration
- **Review:** RV-20261214-18, on 2026-12-14.
- **Reviewer:** PD-Reviewer (AST-023), a new subagent.
- **Author of the subject:** Session A, acting as PD-Implementation-Engineer (plan header). PDGE drafted the commission.
- **Author context:** I hold none. This is self-reported and I cannot verify it.
- **Prior involvement:** none. I did not author, prepare or review this work before.
- **Read-only:** my tools are limited to Read, Grep and Glob. This is a structural fact.
- **Hashes:** I have no shell, so I computed no hash. Every hash in this report is **source-declared**.
- **What this document does not prove:** independence. A review run inside the author's own session would look identical from the inside.
- **Launching session:** it disclosed its participation in earlier rounds (D-612 (2)). I note it; it does not affect this review.

## 1 · Checks
- **Activation: ACTIVATED.**
  - `registry.yaml:464-492`: AST-022 and AST-023 are both at `adoption: verify`, with `entry_approved: 2026-12-13`.
  - The Role Activation Act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md` covers Stage 1 (independent review), dated 2026-12-13. Its RB-17 condition is annotated as satisfied.
  - Neither the registry nor the act records a hash for the agent file, so there was nothing to match.
- **Commission: valid.**
  - Path `docs/publicdigit/reviews/2026-12-14-RV-20261214-18-pbdigit455-1-build-review-commission.md`, SHA-256 `34ee0d3b…64f6` (source-declared).
  - The Principal approved it in D-653 (1) and confirmed the amendment as D-654. The approval block is in the commission.
  - PDGE drafted it. PDGE is not the builder, and the Principal's approval is recorded, so I continued.
  - The commission states paths, hashes, scope, questions and author. I used it unchanged.
- **Read restriction:** I opened no `.env*` file.
- **Runs:** I ran nothing. Every claim that rests on a run is judged from the filed outputs in I2 and was **not re-run**.

## 2 · Sources (source register)
| # | Source | Version / hash (all source-declared) | Authority | Inspected |
|---|---|---|---|---|
| S1 | build branch `platform/pbdigit455-1`, base `f2a1bb7c0` → `c43855783` | 5 commits | subject | yes, through the launcher's exports (`diff-base-to-head.diff`, the 5 `commit-*.patch`, the RED library) and the build worktree `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-pbdigit455-1-build` |
| S2 | guide 04 at `ad1cafd42` | `ff4e8c8d…02b5` | subject | yes, read in the diff |
| I1 | plan Rev 4.8 with §29, `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md` | `446711be…5d0a` at `552cee57a` | approved plan (D-650 (1)) | yes: §1–2, §9, §12–14, §29 |
| I2 | evidence folder `docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-1-build-evidence/` | SHA256SUMS `a5a7631f…4918` | builder's evidence | yes: README, 01–11, `pf-isolation/` PF-23, -26, -27, -28, -34, `pf-parser/` PF-P2, `scripts/pf-isolation.sh` |
| I3 | the register, pinned copy `…/scratchpad/rv18/register-pinned-9275873d.md` | `9275873d…d34e` | decisions D-650 … D-653 | yes: §11.420–11.423 |
| other | story `docs/publicdigit/backlog/PBDIGIT-455-roadmap-staleness-warning.md` (AC-1 … AC-10) | working tree | story criteria | yes |
| other | `docs/publicdigit/roles/pd-reviewer.md`, the activation act, `registry.yaml` | working tree | mandate | yes |
| other | `.claude/scripts/development-status-sync.php`, `publicdigit-todo-sync.php`, `settings.json` (build worktree) | read only, not hashed | context | yes |

**Not verified:**
- that the exports are byte-identical to the commits (the launcher's mechanical copies; SHA256SUMS `1a23c325…6e24`, source-declared);
- that `f2a1bb7c0` descends from `27fc260ae` and contains C2;
- "no push".

## 3 · Conformance table
| Item | Allowlist source | Change in the build | Conformant? |
|---|---|---|---|
| `.claude/scripts/lib/publicdigit-backlog.php` | D-650 (4), approved under D-650 (2) | adds the status-line patterns (bullet, plain first cell), a `file` key on each item, and `publicdigit_backlog_diagnostics()`. Class rule unchanged. Consumers read keys by name, so the added key is harmless (`development-status-sync.php:70-73`, `publicdigit-todo-sync.php:123,156`) | yes |
| `.claude/scripts/development-status-sync.sh` | D-650 (4), (2) | `2>/dev/null \|\| true` replaced: output passes through; a non-zero exit gives one §12-format line on stderr and exit 1; exit 2 is never used | yes |
| `tests/Unit/Tooling/PublicDigitBacklogParserTest.php` (new) | D-650 (4), D-651 | 14 tests: AC-1 parse and diagnose, E-10, 3 wrapper tests | yes |
| `tests/Architecture/RecordsToolingIsolationTest.php` (new) | D-650 (4) | 7 tests: AC-19 and AC-19b, with fixed-input tests for Layers A–D and for the derivation | yes |
| guide 04 (new) | D-650 (4), D-621 | house form complete | yes (F-05) |
| guide 01 | D-650 (4) | wrapper row, legacy forms, step 5 | yes (F-05) |
| `developer_guide/project_status/00_index.md` | D-653 (2) | `c43855783`: one row for guide 04, +1 line, nothing else | yes |
| `.claude/settings.json` and hook registration | must not change (D-650 (2)) | untouched | yes |

| Criterion | Evidence | Result |
|---|---|---|
| **AC-1** parse and diagnose; `[duplicate-id]` and `[unreadable-status]` in the §12 format | code and tests. The test regex enforces the format. Real backlog: exactly 355, 69, 31 and 63 (file 11) | **met at library level.** No script prints the diagnoses until 455-4/5, as guide 04 discloses (referral R-1) |
| **AC-9** wrapper only; visible; exit 1, never 2 | wrapper code; tests at lines 189 and 202; PF-P1 and PF-P2 caught | **met** |
| **AC-19** row 12: the tooling does not reach the product | test plus PF-16 | **met as specified, with one undisclosed gap (F-01)** |
| **AC-19b** row 12b and §13.4, Layer B wide (D-650 (3)) | scan set, root files, Layers A–D, derivation guard, non-vacuity, all 11 planted faults | **met** |
| Test list per D-651 | AC-1 and AC-9 wrapper tests, row 12, row 12b with §13.4. Rows 1 and 9 absent | **met** |

## 4 · Test-first and planted-fault table
| Step | Commit | Evidence (inspected, not re-run) | Assessment |
|---|---|---|---|
| Isolation control | `78252ab88` | file 01: 7/7 at base. Counts: Layer A 4165, Layer B 3314, 5 tooling files, derived list non-empty | correctly a **control**, not a RED (§13.4 (5)) |
| RED | `73d1ff8d9` | the RED library equals base plus a 12-line stub returning `[]`. File 02: 9 failures, every one an assertion failure (class `other`, size 0, exit 0 ≠ 1), none an error | **genuine behavioural RED.** Note: "lower-case words" fails only on its bulleted case (PBDIGIT-5, line 74). Lower-case was already supported at base, and guide 04 says so |
| GREEN | `56d9c0e11` | file 03: 21/21, 80 assertions | yes |
| Isolation faults (11) | at `78252ab88` | file 04 and per-fault files. Named layer fired: B in PF-23, -28, -34; C in PF-26 (`autoload.files →`); D in PF-27 (`scripts →`); A in PF-25, -35, -36; non-vacuity in PF-37; the real comment mention in PF-24; AC-19 in PF-16 | **caught, with the named layer firing.** Layer A also fires on PF-23, -26, -27, -28 and -34, so these runs alone do not prove that B, C or D catch on their own. The fixed-input tests (`test_layer_b_…`, `test_layers_c_and_d_…`) do. Non-vacuity is real (Layer B ≥ 1000 asserted, derived functions non-empty, the 5 known tooling files, root files never skipped) |
| Parser and wrapper faults (7) | PF-P1 … P7 | file 05; PF-P2 shows `2 is identical to 1` | each caught |
| Regression | — | `tests/Unit/Tooling/` 70/70. Architecture suite by name: 1486 → 1493, only the 7 new tests differ, 72 errors at both | yes |
| Runtime run | — | `artisan list` exit 0. Architecture: only the two AC-19/19b tests fail. GreenfieldCore: 417 identical, **284 pass, 1 failure, 132 errors at both** | holds, but weaker than stated (F-02) |
| Real backlog | — | 309 stories, identical class and md5 of the status line | yes. Read from the main tree at `fe6d645a3`; the same input went to both classifiers |

## 5 · Findings
**F-01 · MODERATE: AC-19 does not catch process-based reads with literal product paths, and nothing discloses this.**
- **Defect:** `phpToolingViolations` flags reads only through `READ_FUNCTIONS` or includes. Examples it misses:
  - `shell_exec('cat app/Models/User.php')`;
  - `exec`, `system`, `passthru`, `proc_open` or backticks;
  - `git show HEAD:app/…`.
  
  On the shell side only `cat|head|tail|less|more|source` are checked. These are plain literal commands. The plan's stated limit F-11 covers only commands "assembled from variables", and row 12 requires "reading file contents under `app/` … refused".
- **Evidence:** `RecordsToolingIsolationTest.php` (diff lines 570-611 and 614-635).
- **Impact:** the tooling already uses `shell_exec` widely, so this is the likeliest way to break the rule, and the guide implies it is covered.
- **Required outcome:** either the test covers process-based reads with literal product paths (allowing git path names where no content is read), or the limit is stated in guide 04 and plan row 12.
- **Responsible:** PD-Implementation-Engineer.
- **Closure:** a planted `shell_exec('cat app/…')` goes RED, or the limit text is present.
- **Decision owner:** the Principal (fix, accept, or ticket).

**F-02 · MINOR: the runtime evidence is stated more strongly than it is.**
- Plan §29 and guide 04 say GreenfieldCore is "unchanged for all 417 tests".
- File 10 shows 132 errors and 1 failure in both runs, so only 284 passing tests exercise the product.
- **Required outcome:** state the counts wherever the claim appears (e.g. in the acceptance record). Owner: the builder or PDGE.

**F-03 · MINOR: the plain-cell pattern matches any table whose first header cell is `Status`.**
- `'/^\s*\|\s*Status\s*\|/i'` would take a legend row such as `| Status | Meaning |` as the status field. That exact row exists in `backlog/README.md:422`, which the glob does not read.
- If a story has such a table above its real status line, "first line wins" displaces the real status: the story becomes `other`, drops out of TODO, and is flagged `[unreadable-status]`, though only once 455-4/5 print the diagnoses.
- Guide 04's line "A table column headed `Status` is not a status field" is broader than the code guarantees.
- **Required outcome:** narrow the pattern (e.g. exclude header rows) or state the limit in guide 04.

**F-04 · MINOR: planted faults and the runtime run were done in the build worktree, not a scratch worktree.**
- Disclosure (c). §13.4 (5) and (6) say "a scratch worktree".
- Mitigations: a clean-tree check after every fault (`pf-isolation.sh:15`), and the head blobs match `c43855783` (source-declared).
- It was not the main tree. **Required outcome:** recorded as a deviation and accepted, or not repeated.

**F-05 · MINOR: guide precision.**
- (a) Guide 01 step 5 reads as if a PHP crash gives exit 2. An uncaught exception exits 255; the wrapper's output is correct either way.
- (b) Guide 04 says the Layer C and D counts are "asserted". The "1 file" is a printed literal. In effect it is enforced by the root-file check and by `json_decode` throwing, not by a count assertion.

**F-06 · MINOR: a new warning code, `[status-sync-failed]`, is in no plan code table (§9, §10, §12).**
- **Required outcome:** register it in the plan or in the 455-4 code catalogue.

**F-07 · MINOR (disclosure (g), outside the slice): a word-precedence error in the classifier.**
- `PBDIGIT-222-…md:10` reads `RESOLVED 2026-10-06 … *(Was: OPEN, …)*` with no `·`, so `OPEN` wins and the story counts as open. TODO and the counts are wrong for it today.
- 455-1 did not cause this and left the rule unchanged; E-10 is still pinned.
- **Required outcome:** a backlog item (referral R-3).

## 6 · Answers to commission §1
1. **Plan conformance:** yes. The build changes exactly the six D-650 (4) files plus the D-653 (2) index row, each within row 455-1. AC-1, AC-9 (wrapper), AC-19 and AC-19b are carried; Layer B is wide; the test list follows D-651. The one gap is F-01.
2. **Test-first and evidence:**
   - The RED at `73d1ff8d9` is genuine: stub only, 9 behavioural failures, 5 valid controls.
   - The isolation test is a correct control at base. It discriminates: all 11 planted faults are caught, with the §13.4 (5) layer firing in each. Layer independence rests on the fixed-input tests.
   - Non-vacuity is real.
   - All 7 extra faults are caught.
3. **No behaviour change outside the slice:**
   - Supported by the filed outputs: 309 stories identical, so the counts and TODO are unchanged (inferred from identical class and status line, and from the consumers using only `class`, `id`, `title` and `status`).
   - `artisan list` exits 0.
   - The Architecture suite differs only by the 7 new tests; the 72 errors are the same by name.
   - GreenfieldCore is identical, with F-02's caveat.
   - None of this was re-run.
4. **Guides:** guide 04 and guide 01 match the code. The snippets are byte-identical to the committed constant and wrapper. Gaps: F-03 wording, F-05.
5. **Disclosures:**
   - (a) resolved; checked: +1 line, accurate. No finding.
   - (b) the D-650 (4) paths govern, as a Principal decision. No finding; referral R-2.
   - (c) F-04, MINOR.
   - (d) `services.php` is not in the diff. No finding.
   - (e) not a RED, correctly kept out of the evidence. No finding.
   - (f) out of slice; PBDIGIT-460 exists. No finding for 455-1.
   - (g) F-07, MINOR.
6. **What remains before acceptance:**
   - the Principal's disposition of F-01;
   - decide to accept or ticket F-02 … F-07 and R-1;
   - then the acceptance itself, with `Guide:` set to guide 04;
   - then the D-633 and D-652 merge questions.

## 7 · Referrals (decision owner: the Principal; PDGE records)
- **R-1:** AC-1's "named diagnostic" exists only as a library function until 455-4/5 print it. Accept as a residual for this slice.
- **R-2:** `doc-placement.php` has no rule for `developer_guide/`. A governance question; the methodology freeze applies.
- **R-3:** the PBDIGIT-222 class-precedence defect (F-07) goes to a new backlog item.
- **R-4:** F-01: fix in a follow-up, accept the limit, or ticket it.
- **R-5:** the Layer-C observation (the EKS autoload) remains with PD-Architect (L-5). Unchanged here.

## 8 · Architecture, requirements and TDD assessment (role §8, rows 7–9)
- **Architecture:** a tooling-to-product boundary in both directions, enforced statically. The product's DDD and hexagonal layering is not in scope (§13.4 (7)).
- **Requirements:** traceable to story AC-1 and AC-9, plan AC-19 and AC-19b, and D-650/D-651.
- **TDD:** compliant (table §4).
- **Known gap:** PD-Implementation-Engineer is AST-025 at `verify`, per the plan header. I did not check its activation separately.

## 9 · Verdict
**ACCEPT WITH FINDINGS.** This is a review opinion. It accepts, approves and authorises nothing.

## 10 · Completion declaration
- **Read:** the files listed in §2.
- **Ran:** nothing.
- **Wrote, edited or deleted:** nothing.
- **Hashes:** none computed; all are source-declared.
- **`.env*` files:** none opened.
- **Side effects:** none.
- The review is delivered and I stop here.
