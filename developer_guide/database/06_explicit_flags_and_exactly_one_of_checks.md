# 06: Explicit flags instead of "NULL means …", and exactly-one-of CHECKs

**Origin:** PBDIGIT-354 S2-5b, migration `2026_11_16_370000_add_correct_value_unlimited_to_org_membership_facts` (organisation set: `2026_11_16_300800_…`, the same SQL). Membership's specifics stay in `developer_guide/membership/35_correcting_a_renewal_and_a_restore.md`.

## Purpose

- **The case:** a column sometimes needs to say "no value, and that means something": open-ended, unlimited, until further notice.
- **The tempting shortcut:** store NULL and let the reader interpret it.
- **This codebase doesn't**, because PostgreSQL silently accepts a row when a CHECK evaluates to NULL. A "NULL means ∞" column can therefore slip invalid rows past its own constraint.

## The rule

1. **Say it with an explicit column**: a `…_kind` text (`'until' | 'unlimited'`) or a boolean flag. Never with NULL alone.
2. **Tie the value and the flag together with an exactly-one-of CHECK**, so a row can't have both or neither.
3. **Every comparison in a CHECK must be able to fail.** State `… IS NOT NULL` explicitly wherever a NULL operand would make the expression NULL, and therefore "true" for CHECK purposes.
4. **Keep the flag on the rows it belongs to:** a second CHECK says it is `false` everywhere else.
5. **`down()` is conditional** (guide 05): refuse while any row uses the flag, since dropping it would turn those rows into something else.

## The example (370000)

A `correct` row normally stores its corrected date in `effective_at`. D-237 allows a corrected renewal end that is open-ended, which a date can't hold.

```sql
ALTER TABLE org_membership_facts
  ADD COLUMN correct_value_unlimited boolean NOT NULL DEFAULT false,
  -- in the kind CHECK's `correct` branch: exactly one of a date or the flag
  ...  OR (kind = 'correct' AND (effective_at IS NOT NULL) <> correct_value_unlimited AND ...)  ...,
  -- the flag only on `correct` rows
  ADD CONSTRAINT org_membership_facts_correct_value_check CHECK (kind = 'correct' OR correct_value_unlimited = false);
```

- **`(effective_at IS NOT NULL) <> correct_value_unlimited`** compares two booleans that are never NULL (`IS NOT NULL` always yields true or false; the flag is `NOT NULL`). The comparison can therefore always fail. "Both" and "neither" are refused.
- **`NOT NULL DEFAULT false`** means existing rows need no backfill.
- The column default is part of the schema. `OrganisationMigrationsTest` compares `column_default` between the central and organisation databases, so both sets must declare the same default.
- **Reading:** `$row->correct_value_unlimited ? TimePoint::infinity() : DateOrdinal::fromDate($row->effective_date)`. A reader that ignored the flag would get a NULL date and fail loudly (mutant P2 in the S2-5b evidence), never a wrong value.

## Earlier uses of the same rule

- `initial_term` (`'none' | 'unlimited' | 'until'`) with `initial_term_until`: Membership slice 1.
- `renew_until_kind` / `renew_until` and `restriction_until_kind` / `restriction_until`: S2-1, S2-2. Both CHECKs state `… _kind IS NOT NULL` on purpose. S2-1 first missed it, and a row with no term passed its CHECK (`developer_guide/membership/25`, pitfall).

## Testing such a constraint

Insert the forbidden shapes directly with SQL (both, neither, the flag on another kind) and assert the **named** constraint refuses each, as `PostgresCorrectRenewAndRestoreTest::test_the_database_keeps_a_correct_row_to_exactly_one_value` does. A refusal for any other reason (a foreign key, a NOT NULL) does not prove the CHECK.

**Traceability:** PBDIGIT-354 S2-5b · D-237 · migrations 370000 / 300800 · guide 05 (conditional `down()`) · Membership guides 25, 35.
