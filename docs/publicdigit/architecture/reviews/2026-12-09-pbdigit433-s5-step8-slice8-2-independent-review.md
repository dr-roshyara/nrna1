# PBDIGIT-433 S-5 slice 8.2 (R5X-5, a CHECK-safe reason): independent review (D-525)

- **Commissioned by:** Session A, 2026-12-09.
- **Reviewer:** an independent, read-only subagent that did not write the slice.
- **Object:** commit `c7f2b109b`; baseline `210269442`; evidence 51; main-tree commits `2d0e357a6` and `fe45c4708`.
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: ACCEPT WITH CONDITIONS
The production change is correct, within D-525, and the RED is genuine. The conditions (R82-1, R82-2, R82-3) are test- or documentation-only; none needs a production change.

## Scope: holds
- **Files:** exactly six changed; the test file has additions only.
- **Not changed:** `RegisterValidation`, `ImportFingerprints`, the migrations, the ports and the report.
- **Step 5 pins:** both pass.
- **fp(V):** unaffected; the snapshot keeps the raw reason.
- **Other paths:** line 243 is the only place a validation reason reaches `appendResult`. Every other reason argument is null or a key from the literal tables (all CHECK-safe). The double checks the CHECK on both `appendResult` and `releaseWithResult`.

## The mapping
- **Over the 11 reasons:** total, CHECK-safe and collision-free (longest 27 characters).
- **In general it is not total or injective:** `Foo` → `-foo`; `a b` and `a.b` pass unchanged; `a:b`, `aB` and `a-b` all map to `a-b`. This is acceptable only because the guard pins the 11 (R82-5).

## Findings
| id | severity | finding | recommendation |
|---|---|---|---|
| R82-1 | Medium (documentation) | `ImportReport` shows the snapshot's raw `validationReason` beside the stored mapped `reason`, so one report can spell the same refusal two ways (`invalid-shape:startDate` / `invalid-shape-start-date`). There is no consumer today, and it is not a regression; but it is unrecorded, and `ImportReportTest` does not cover it. | **Condition:** record the two spellings in guide part 7 (Pitfalls) and in an evidence note. |
| R82-2 | Low (test) | The capital rule is tested only on single-capital inputs. Faults R1 (`preg_replace` limit 1) and R2 (`/[A-Z]+/`) survive all 85 tests. | **Condition:** add multi-capital samples (`aBC` → `a-b-c`, `x:yZw` → `x-y-zw`). |
| R82-3 | Low (test fidelity) | `REASON_CHECK` lacks `/D`, so `"abc\n"` passes the double, but PostgreSQL would refuse it. `RowReasonSetsTest:62` already uses `/D`. Evidence 51 §E's "copied from migration 500600:92" is slightly too strong. | **Condition:** add `/D`. |
| R82-4 | Low | The guard sees only single-quoted `$refuse`/`$hold` literals. It would miss `RowOutcome::of(..., 'x')` with a literal, double quotes, or a non-literal argument. | Assert that the number of call sites equals the number of literals, and that `RowOutcome::of(` is used only with `null`; or name the wider limit. |
| R82-5 | Info | The `storableReason` docblock claims more than it does (true only for the pinned 11). | Narrow at the next touch. |
| R82-6 | Info | The §E PostgreSQL limit is acceptable for 8.2, but R5X-5 was a defect that unit doubles missed. | Make a PostgreSQL write of a mapped `invalid-shape-*` result a condition for closing Step 8. |
| R82-7 | Info | The Organisation PostgreSQL run (248/1112) was not re-verified. | — |

## Faults (scratch copies; every run executed 85 tests)
| # | Fault | Hash | = evidence 51 | Result |
|---|---|---|---|---|
| baseline `210269442` | — | `015fc340…` | yes | **RED replayed:** 5 errors, as §B states |
| F82-1 | the call site unmapped | `f7283a16…` | yes | killed |
| F82-3 | no camel split | `06c85cd3…` | yes | killed |
| F82-6 | `_` → `-` | `1cf63e86…` | yes | killed (the guard) |
| R1 | `preg_replace(…, 1)` | `3765844f…985f` | — | **SURVIVED** |
| R2 | `/[A-Z]+/` | `20f59290…60f2` | — | **SURVIVED** |
| R3 | `:` → `_` | `97d6c002…8d49` | — | killed |
| R4 | an unsafe reason without `:` returned unchanged | `f39bf042…2808` | — | survived; equivalent on every reachable input |
| R5 | truncated to 22 characters | `ab727ca1…b60` | — | killed |

## Run
- **Hashes and `SHA256SUMS`:** OK.
- **Unit:** the executor file `OK (85, 2829)`; the Organisation unit directory `OK (725, 4351)`.
- **Architecture, the import guards:** 72 OK.
- **State:** the worktree is clean, and `services.php` is untouched.

## Matters for the Principal
1. **Production:** sound and within D-525.
2. **R82-1, R82-2, R82-3:** small. They could go into a fix-up or into 8.3.
3. **R82-6:** a PostgreSQL write of a mapped reason as a condition for closing Step 8.
4. **A single reason vocabulary,** if wanted later, would touch the report or fp(V). That is outside D-525, and not to be decided implicitly.
