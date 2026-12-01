# 15: Step 3.4 condition C1: integer-coerced holdings keys (D-466)

## Scope and authority
- **D-466** (the Principal, 2026-12-01): Step 3.4 accepted with condition C1, fixed now, test-first. No behaviour change and no port-contract change.
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-01-pbdigit433-s5-step3-4-independent-review.md` (`99973100d`), S5S4-1 and S5S4-2.
- **Branch:** `organisation/s5-thin-import-coordinator`, base `e9757402b`.
- **EKS:** no EKS input was received.

## The finding
- PHP stores a decimal-integer string such as `"42"` as the **integer** array key `42`; `"0042"` stays a string.
- **Wrong documentation:** the `NumberHoldings` docblock (`array<string, NumberHolding>`) and guide 10 ("PHP never turns a numeric-looking number into an integer key") were wrong for the returned array.
- **Why behaviour is correct:** `RegisterValidation` looks holdings up by the raw string, and PHP converts both sides alike.

## Changes
- **`Application/Import/Ports/NumberHoldings.php`:** docblock only. It now says `@return array<array-key, NumberHolding>` and explains the coercion and the rule: look up by the raw string; never compare keys strictly as strings.
- **`developer_guide/organisation/10_s5_step3_4_number_holdings.md`:** the wording is corrected. The `"\0"`-prefixed key is internal only and never returned.
- **`tests/Unit/Contexts/Organisation/Import/PersonRecordNumberHoldingsTest.php`:** the new test `test_c1_numeric_looking_numbers_reach_validation_with_integer_keys_and_still_decide_rules_6_and_7` feeds the holdings through the real `RegisterValidation`:
  - holdings = `[42 => OtherRecord, 7 => OwnRecord]`, with integer keys;
  - `"42"` held by another record → Held `number-already-held` (rule 6);
  - `"7"` held by its own record → not held (rule 7);
  - `"0042"` → held by nobody.

## RED / GREEN and the planted fault
- **GREEN at once:** `OK (14 tests, 38 assertions)`. The behaviour was already correct; C1 concerns documentation and test coverage, so **no RED was fabricated**.
- **To show the test bites, fault K1 was planted:** the holdings stored under the internal `"\0"`-prefixed key (a realistic slip).
  - **Caught:** `Tests: 14, Failures: 6`, including the new C1 test, T3, T4, T5, T6 and T11.
  - **Reverted** by copying back the GREEN file. The hash is `62a6fd0a81a450a7…`, unchanged from evidence 14; `grep PLANTED app/` → 0.

## Regression
- **Organisation unit:** `OK (425 tests, 849 assertions)` (424 + 1).
- **Organisation PostgreSQL directory** (harness): `OK, but there were issues! Tests: 144, Assertions: 483, Deprecations: 1`.
- **Architecture suite:** `Tests: 469, Assertions: 2863, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **0 failures.** The 72 errors are SQLSTATE[08006] (no PostgreSQL outside the harness; 144 matches = 2 lines per error).
- **The full default PostgreSQL suite was NOT re-run for this follow-up.**
  - **Why:** the change touches no production behaviour (a docblock, guide text and one unit test), and the default suite contains neither the unit tests nor the Organisation directory.
  - **Last full run:** evidence 14 (`e9757402b`): 815 tests, the 15 baseline names, 0 errors. The reviewer's own run reproduced it.

## Not changed
- `PersonRecordNumberHoldings` (production code), the port's signature, validation, S-3.
- Observations S5S4-3 … S5S4-5 (recorded, not conditions).
