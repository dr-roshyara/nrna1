# PBDIGIT-446 C-0: the Principal's reviewer's second assessment, Session A's response, and the merge preflight report

- **Object:** the Principal's reviewer's assessment "PBDIGIT-446 C-0b and the proposed next steps" (2026-12-10, second), with its instruction "C-0: read-only merge preflight". The Principal asked: *"Read, analyse and document. If you agree, follow the prompts … If you disagree, write your disagreement after verification."*
- **Placement:** with the slice's reviews. It is not the EKS business strategy (`docs/eks/business_strategy/…`, another lane); that document is not touched.
- **The preflight was read-only.** This record was written after it. That is the documentation the Principal asked for, and it does not touch the source branch.

## 1. Response to the assessment

### Agree
- **§1.6 / §6:** D-549 stands; C-0 is not reopened as C-0c. No new decision is needed, since nothing is reopened.
- **§1.3:** C0R-6 is not fully enforced. The guard still allows any Application namespace of another context, so the published-contract allowlist is an open C-1 obligation. The guide must not imply otherwise (see §2.4 below).
- **§1.4:** use an exact class inventory once names are resolved.
- **§1.5:** use the tokenizer, but name resolution must be defined. The guard must handle each of these cases explicitly:
  - namespace declarations;
  - grouped imports;
  - aliases;
  - fully qualified names;
  - comments and whitespace;
  - case;
  - malformed imports;
  - built-in classes and Communication's own classes.

  **An unresolvable name fails closed.** These conditions join C-1's first RED.
- **§2.1:** the status table is adopted as the precise record (§3).
- **§2.2:** the Architecture result is not clean. The comparison by test name was done (§2.3).
- **§3:** C-1 starts with the guard, test-first, before any C-1 PHP production file.
- **§4:** merge and C-1 are separate authorisations.

### Disagree, after verification
- **§2.4, "two C-1 rows" in PBDIGIT-446: not so.** `grep '^| C-1 '` finds exactly **one** row (line 15). It contains the tokenizer, the published allowlist and the exact inventory. The "earlier row" the reviewer saw is the before-side of the change display. **No correction is needed.**
- **§2.3, the provenance of `ac79e2d99`:** this is now established (§2.1), so it is no longer an open question.

## 2. The merge preflight report

### 2.1 Decision, scope, topology
- **Authority:** D-549 (C-0 closed, with its addendum). The preflight was read-only.

| | Commit |
|---|---|
| Source `communication/pbdigit446-c0` | `21876577d` |
| Target `election-flow-updated` | `ac79e2d99` |
| Merge base | `79879b283` (D-548) |

- **Source-only commits:**
  - `0d0cf39f6` (C-0);
  - `626f64b77` and `21876577d` (C-0b).
- **Target-only commits since the base:**
  - `1ba917361` (C-0 review record);
  - `042d5e428` and `0f4488d29` (**the EKS lane**);
  - `b82a917ad` (D-549);
  - `ac79e2d99` (the first response record and the D-549 addendum).

  **`ac79e2d99` is on the target, not the source**; its parent is `b82a917ad`.
- **A fast-forward is NOT possible:** the target has advanced.

### 2.2 Contents
- **The source changes 49 files (+1,248 lines, no deletions):**
  - `tests/Architecture/CommunicationBoundaryTest.php`;
  - `app/Contexts/Communication/README.md` (the only `app/` path; no PHP);
  - `docs/knowledge/schema/bounded-contexts.yaml`;
  - `developer_guide/communication/00_index.md` and `01_c0_boundary_guard.md`;
  - 44 evidence files under `docs/publicdigit/communication/evidence/2026-12-10-pbdigit446-c0{,b}/`.
- **Per commit:**

  | Commit | Non-evidence files | Evidence files |
  |---|---|---|
  | `0d0cf39f6` | 5 | 12 |
  | `626f64b77` | 4 | 18 |
  | `21876577d` | 2 | 16 |

- **No production change:** no routes, database, config, resources or PHP under `app/`.
- **No generated or hook-maintained file is in the source.**
- **The source worktree is clean** (0 entries).

### 2.3 Evidence
- **RED 1:** 33 failures (`…-c0b/red/guard.txt`). **RED 2:** 15 failures (`…-c0b/recheck/red/guard.txt`).
- **GREEN:** 73 tests, 87 assertions.
- **Planted faults and controls:**
  - C-0: F1–F4 flagged, C1 passes;
  - C-0b: G1–G4 flagged, C2 passes;
  - re-check: H1–H3 flagged, C3 passes.
- **Context map:** OK. **knowledge-lint:** OK.
- **Architecture: 631 tests, 72 errors — not clean.**
  - **Compared by test name:** the 72 failing tests are **identical** to the recorded baseline list `docs/publicdigit/organisation/evidence/2026-12-09-pbdigit445-k4a3/arch/arch-failing.txt` (`diff` is empty).
  - **Signature:** all 72 are `SQLSTATE[08006]` (no database for the Architecture suite).
  - **No new failure.**
- **Provenance gap:** the first C-0 run files do not name their HEAD. That was C0R-7, corrected from C-0b onward, and the C-0 evidence README names the base and branch.

### 2.4 C-1 obligations: are they recorded consistently?

| Area | Status |
|---|---|
| C-0 skeleton and initial guard | closed for development and test (D-549) |
| C-0b nine-finding correction and re-checks | closed under D-549 |
| Tokenizer-based name resolution (with §1.5's handling list, fail closed) | required, C-1 first RED |
| Explicit allowlist of published Application contracts | required, C-1 first RED (D-549 addendum) |
| Exact prohibited class inventory | required, C-1 first RED (D-549 addendum) |
| C0b2R-1 … 5 | required, C-1 first RED (D-549) |
| C0b2R-6 | a known limitation (D-549) |
| Production readiness | not established |
| Merge | not authorised |
| C-1 | not authorised |

**The record is consistent** across D-549 with its addendum, PBDIGIT-446 (one C-1 row), CONTEXT and the plan.

**One wording to correct (documentation only; not changed here):** guide 01 on the source branch says *"Infrastructure adapters may name another context's **Application** contracts; that they are the **published** ones is checked by the A-3 listing per slice, not by this guard."* That is accurate, but it does not say that this is an **open C-1 obligation**. Proposed: add *"(an open obligation of C-1's first RED, D-549 addendum)"*. This belongs to C-1's guide update, or to the merge commit if the Principal prefers.

### 2.5 Integration risk
- **Shared files:** none. The source and target change disjoint files, and `git merge-tree --write-tree` gives a **clean merge** (tree `a2462e9df`).
- **Uncommitted changes in the main tree:** about 86 entries from other sessions. **None overlaps** a source path.
- **Hooks:** a merge commit in the main tree runs the commit hooks. The test-presence hook appends to `engineering/verification/observations/test-presence.jsonl`, and the Stop hook rewrites the AUTO-STATUS block of `DEVELOPMENT-STATUS.md`, which is already dirty from another session. Use the proven method:
  1. build the merge commit with `git commit-tree` on the clean `merge-tree` result;
  2. advance with `git update-ref … <new> <old>`;
  3. check out only the 49 new paths;
  4. verify that the other sessions' status lines are unchanged.
- **Scope:** everything in the source is inside C-0's approved scope.

### 2.6 Recommendation
**GO for a separate Principal decision on a local merge.** It must be a two-parent merge commit (no fast-forward is possible; no rebase or history rewrite), made by the guarded method in §2.5. **No push.** C-1 still needs its own plan and GO.

**No merge, push, cleanup or implementation was performed.**
