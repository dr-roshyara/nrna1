# EKS-106 — DB-safety hook: coverage gaps found at Gate 1.5 (recorded; not authorised)

- **Raised:** 2026-11-29.
- **Source:** EKS-104 Gate 1.5 independent verification, findings F-4 and F-6 (`docs/eks/architecture/brainstorming/20261129-1900-eks-104-independent-verification.md`). Recorded under the Principal's decision PD-104-5: "separate backlog for coverage gaps; do not expand EKS-104".
- **Class:** policy and tooling (AI runtime).
- **Status:** **OPEN · NOT AUTHORISED.** Each item needs a Principal policy decision before any work.

## Gaps (each pinned by `test_documented_coverage_gaps_are_not_blocked` in `.claude/scripts/tests/test_db_safety_check.py`)

| # | Gap | Destructive? | Note |
|---|---|---|---|
| G-1 | `php artisan migrate:reset` | yes [I] | rolls back every migration |
| G-2 | `php artisan migrate:rollback` (any `--step`) | yes [I] | |
| G-3 | `php artisan test --seed` | depends on the test environment [I] | forbidden by CLAUDE.md; never enforced (EKS-104 Q-1) |
| G-4 | Sail's `art` alias with abbreviations (`sail art db:w`) | yes [I] | the abbreviation rule only applies in segments containing `artisan` |
| G-5 | Quoted or split names: `db:"wipe"`, `migrate:'fresh'`, `migrate\:fresh`, `art\isan` | yes, if the shell resolves them [I] | |
| G-6 | Names built from variables or by `eval`, base64, scripts, `composer run` | yes [I] | not decidable from text |
| G-7 | Possible `migr --seed` abbreviation of `migrate` | [H] | |
| G-8 | `mi''grate:fresh` (empty quotes split the name) | yes, if the shell resolves it [I] | listed in guide 07; added after Gate 1.7 F-6 |
| G-9 | Glob in the command or the artisan path (`php artis?n migrate:f`) | yes [I] | Gate 1.7 F-6 |
| G-10 | Brace expansion (`migrate:{fresh,}`) | yes [I] | Gate 1.7 F-6 |
| G-11 | Names constructed with `$(printf …)` | yes [I] | Gate 1.7 F-6; same class as G-6 |
| G-12 | Non-artisan database clients and raw SQL (`psql … DROP DATABASE`, `mysql`, `dropdb`) and tinker statements | yes [I] | Gate 1.7 F-6. A different class: the hook only knows artisan command names. |

*G-8 … G-12 were added at Gate 1.8 as a recording task only, per Gate 1.7 F-6. Nothing is implemented.*

## Boundary (PD-104-5)
- The hook must **not** become a general shell parser.
- G-6 is a limit of text matching. It should be documented, not chased.
- Policy first: which of G-1 … G-5 are protected, and in which layer (deny list or hook).

## Traceability
EKS-104 Gate 1.5 F-4, F-6; PD-104-5.
