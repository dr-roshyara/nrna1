# M-1 evidence (PBDIGIT-445; MEM-12 Rev 2.4 §9, §11; D-491, D-536)

- **Authority:** the Principal's "GO for M-1" (2026-12-09), after the read-only preflight and the execution-boundary clarification. No D-number yet; the register is updated only on the Principal's decision on the review.
- **Branch / worktree:** `membership/pbdigit445-m1-tests`, worktree `../nrna1-pbdigit445-m1`, base **`d1726a8da`**. The main tree was never edited, staged or checked out.
- **Scope:** tests, guide 48 and its index row, this folder, and the records listed in the execution-boundary manifest (items 1–11). **No production code**: `git diff --stat d1726a8da..<M-1 commit> -- app database routes config tests/Architecture` is empty.
- **Synthetic data only.** No `.env` was read. PostgreSQL only through `scripts/testing/membership-pg.sh` (image `postgres:15@sha256:7da5d534…a822`; throwaway podman cluster on 127.0.0.1; bootstrap identity gate `membership_pg_isolated`).

## Redaction
Absolute local paths in the run outputs were replaced by `<m1-worktree>`, `<fault-worktree:fN-…>` and `<scratch>` (the B0 evidence carries none). The harness's own `SHA256SUMS` in each run folder (`baseline/fullpg`, `post/fullpg`, `green/…`, `faults/*/red`, `faults/*/green-after`) were computed **before** that redaction, so a re-check of those files fails where a path was replaced. `SHA256SUMS` at the root of this folder covers every committed file **except itself and the inner harness `SHA256SUMS` files** (corrected in M-1b, review M1R-8; the first version said "every file").

## 1. Isolation (`isolation/`)
| Check | Result |
|---|---|
| Main tree `git status --porcelain` before (83 entries, all other sessions') vs after | **byte-identical** (`cmp`); same SHA-256 and count, `isolation/main-status-summary.md`. The full listings were committed in `5871233a4` and removed in M-1b because they name other sessions' files (review M1R-10); they remain in that commit's history, which is local and unpushed |
| Main tree HEAD before / after | `d1726a8da` / `d1726a8da` |
| Branch and worktree | `membership/pbdigit445-m1-tests` at `d1726a8da` when created; worktree `../nrna1-pbdigit445-m1` |

## 2. Regression (baseline at `d1726a8da` vs post-change on the M-1 content)
Failing tests are compared **by name** (sorted list and SHA-256). Assertion totals are reported and **not** used as proof (R8-4).

| Run | Baseline | Post-change | Failing names |
|---|---|---|---|
| Membership unit, `--no-configuration` (`tests/Unit/Contexts/Membership`) | 921 tests, 663 228 assertions, **69 errors**, 0 failures | 928 tests (+7, M1-T4), 663 255 assertions, **69 errors**, 0 failures | **identical** (`5c6c7a7e…1cc7`); all 69 are legacy, non-ledger classes (Committee, Fee, Member, …), none in `Organisational` |
| Architecture (`--testsuite Architecture`) | 548 tests, **72 errors** (all 08006), 1 skipped | same | **identical** (`e72a257a…be3b`) = evidence 58 |
| Full harness (`phpunit.membership-pg.xml`) | 815 tests, 20 180 assertions, **15 failures, 0 errors** | 816 tests (+1, M1-T8), 20 283 assertions, **15 failures, 0 errors** | **identical** (`1063e62a…412a`) = evidence 58 and the PBDIGIT-432 baseline |
| Harness, `MembershipThroughRoutingTest` filter `test_m1_t8|test_pbdigit429_t4|test_pbdigit429_t5` (`green/`) | — | **OK, 3 tests, 92 assertions** | — |

**Conclusion: no new failures beyond the known pre-existing set.** The suites are not green: the named pre-existing failures and errors remain, unchanged.

**Disclosures:**
- The baseline full harness run was started in the M-1 worktree before the tests were written, and was still running when `MembershipThroughRoutingTest.php` was edited. It is unaffected: it ran 815 tests, contains no `test_m1_t8`, and its failing names equal evidence 58.
- The harness's `run.txt` records `commit: d1726a8da` for the post-change and green runs, because the M-1 changes were not yet committed. The tested files are the committed ones: `faults/testfiles.sha256` holds their SHA-256, equal to the committed blobs.
- The baseline Architecture run used a clean detached worktree at `d1726a8da`; the post-change one ran in the M-1 worktree.

## 3. Planted faults (`faults/`)
Each fault ran in its **own** temporary detached worktree: `d1726a8da` plus the two test files copied in (`faults/testfiles.sha256`, verified `OK` in every fault worktree). Never in the main tree or the M-1 worktree; never combined; never committed. Per fault: `fault.diff.txt` (the edit), `before.sha256` and `after.sha256` (equal), `red`, `green-after`.

| Fault | Temporary edit | RED | Valid? |
|---|---|---|---|
| **f1 M1-T4** | `CoverageKnownAtAnswer::items()` returns `[]` when refused | 7 tests, **6 failures, 0 errors**: each refusal case "Failed asserting that exception of type "LogicException" is thrown"; the complete-answer test passes | yes (6 = 3 refusals × with/without `closedThrough`) |
| **f2 B0 T-4** | `RoutedMemberRepository::findByHolder` opens A's database when not routed to A (guarded for A; MEM-12 M23R-1) | 1 test, **1 failure, 0 errors**, at **`:653`**, message "`1c8f…` (B) states its own member", `0` vs `1`; the A iteration passed (9 assertions) | yes |
| **f3 M1-T6** | the organisation check in `CoverageKnownAt::answer` removed | 1 test, **1 failure, 0 errors**, at **`:660`**, `SourceNotLedger` instead of `CrossOrganisation`, in the A iteration after `:651`–`:656` passed (7 assertions) | yes |
| **f4 B0 T-5** | `RegistryRoutedLedgerSource::isLedger` catches the registry error and returns `false` | 1 test, **1 failure, 0 errors**, at **`:692`** "answered while the registry could not be read" | yes |
| **f5 M1-T8** | `findByHolder` also runs `UPDATE org_membership_facts SET recorded_at = recorded_at + 1 µs` (non-idempotent) | 1 test, **1 failure, 0 errors**, at **`:786`**, "`0b9e…` (A): org_membership_facts unchanged (count and digest)"; count 1 = 1, digest differs; 33 assertions counted, including the failing one (M1R-7) | yes |

**After each restore:** SHA-256 equal to before; `git status -- app` empty; GREEN (f1 7 tests; f2, f3 1 test / 12 assertions; f4 1 / 4; f5 1 / 76).

**M1-T6 is independent of B0 T-4:** different files, separate worktrees; under f3 the routing assertions `:651`–`:656` pass and only `:660` fails; under f2 the B iteration fails at `:653` before `:660` is reached.

**Deviation (disclosed):** the GREEN run "before" each fault was taken once, in the M-1 worktree (`green/`), whose code and tests are byte-identical to the fault worktrees, rather than separately in each fault worktree before the edit. Each fault has its own GREEN after restore.

## 3a. Review and fix-up M-1b
- **Independent review:** ACCEPT WITH CONDITIONS, `docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-m1-independent-review.md` (M1R-1 MEDIUM; M1R-2 … M1R-10 LOW).
- **The Principal (D-537):** docs fix-up M-1b, then close. M-1b changes no test, so every result above stays valid.
- **M1R-1:** the comment inside `faults/f5-m1t8/fault.diff.txt` ("non-idempotent, so the setup's own call cannot hide it") is **wrong**: the setup's `findByHolder` runs before any fact row exists. Non-idempotence is a robustness choice only. The diff is kept unchanged as evidence; guide 48 is corrected. No idempotent fault was run.
- **M1R-3 … M1R-6:** named limits of M1-T8 (guide 48, "Known limits"), for K-4a.2 or a later test slice.

## 4. Other problems
- `/tmp` is a 16 GB tmpfs without reflink; the fourth fault worktree did not fit. f4 and f5 ran in worktrees under the parent directory (`../nrna1-m1-f4-b0t5`, `../nrna1-m1-f5-m1t8`) instead. A command to remove the `/tmp` worktrees was denied; they are left for the Principal (they hold no change: every fault file was restored).

**Traceability:** PBDIGIT-445 · MEM-12 Rev 2.4 §9–§12, D-491 · D-536 · B0 (PBDIGIT-429) · evidence 58 (S-5) · guide `developer_guide/membership/48_mem12_standing_read_at_a_point_in_time.md`.
