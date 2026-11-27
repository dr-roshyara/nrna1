# Database (PostgreSQL) — developer guide index

**General database behaviour** that more than one context relies on. Context-specific designs stay in their own areas (for example `developer_guide/membership/`).

| # | Guide | Origin | Status |
|---|---|---|---|
| 01 | [PostgreSQL lock waits: `INSERT … ON CONFLICT`, `FOR UPDATE NOWAIT`, timeouts](01_postgresql_lock_waits.md) | `PBDIGIT-343` (Membership ledger clock) | 2026-11-12 |
| 02 | [Counters advanced by the insert, guard triggers, closing a parent row (the Reference Geography migrations)](02_insert_advances_counter_and_guard_triggers.md) | `PBDIGIT-346` (Reference Geography G-4) | 2026-11-13 |
| 03 | [Row-shape CHECKs and reference-kind triggers](03_row_shape_checks_and_reference_kind_triggers.md) | PBDIGIT-346 G-6c-1 | 2026-11-14 |
| 04 | [Central and organisation migrations; the central record of technical operations; `timestamp(0)` rounding](04_central_and_organisation_migrations_and_the_technical_operations_record.md) | `PBDIGIT-345` (tasks 4–11) | 2026-11-15 |
| 05 | [Migrations whose `down()` refuses: conditional and forward-only](05_migrations_whose_down_refuses.md) | `PBDIGIT-349` (Identity I-3, R-3) | 2026-11-16 |
| 06 | [Explicit flags instead of "NULL means …", and exactly-one-of CHECKs](06_explicit_flags_and_exactly_one_of_checks.md) | `PBDIGIT-354` (Membership S2-5b, migration 370000 / 300800) | 2026-11-16 |
| 07 | [A partial unique index as the compare-and-swap; insert-only tables; narrowing a CHECK as rules are decided](07_unique_indexes_as_compare_and_swap_and_insert_only_tables.md) | `PBDIGIT-354` (Membership S2-6b-1 410000 / 301000; S2-6c-1 420000 / 301100) | 2026-11-17 |
| 08 | [Set-once markers, CHECKs derived from stored bytes, committing before calling another context, and the `ON CONFLICT` wait](08_set_once_markers_derived_checks_and_commit_before_calling.md) | `PBDIGIT-419` (S-6a 640000, S-6c-1 650000), `PBDIGIT-420` (GB-1 400500) | 2026-11-27 |
