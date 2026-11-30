# 07 — Step 2 review fixes S5S2-1 … S5S2-5 (D-459), test-first

## RED
RegisterValidationTest: Tests 48, Failures 2 — S5S2-2 (an unexpected holdings value was read as 'nobody holds it') and S5S2-4 (the Domain PackageRow accepted a coerced 1). The rule-order (S5S2-1), outcome-string (S5S2-3) and empty-string (S5S2-5) tests passed at once: they pin behaviour already correct; their sensitivity is shown by faults O1–O2 (the review's F1/F2, which previously went undetected).

## GREEN
- Import tests: OK (159 tests, 197 assertions)
- Organisation unit: OK (321 tests, 661 assertions)
- Changed: RegisterValidation::validate refuses a holdings value that is not a NumberHolding (\InvalidArgumentException, fail closed); Domain PackageRow takes mixed and refuses non-strings with RegisterPackageRefused. Confirmed reading (D-459): an empty startDate is start-date-unavailable.

## Planted faults (each reverted; re-run green)
## Fault O1 — rule 4 moved ahead of rule 2 (the review's F1; previously undetected)
1) Tests\Unit\Contexts\Organisation\Import\RegisterValidationTest::test_the_earlier_rule_wins_when_two_apply with data set "2 before 4: missing number and start after the reference date" (App\Contexts\Organisation\Domain\Import\PackageRow Object (...), [], App\Contexts\Organisation\Domain\Import\OutcomeKind Enum (Held, 'held'), 'member-number-missing')
2) Tests\Unit\Contexts\Organisation\Import\RegisterValidationTest::test_a_duplicated_number_is_held_as_duplicated_even_when_a_later_rule_also_applies
Tests: 159, Assertions: 195, Failures: 2.

## Fault O2 — rule 5 moved ahead of rule 3 (the review's F2; previously undetected)
1) Tests\Unit\Contexts\Organisation\Import\RegisterValidationTest::test_the_earlier_rule_wins_when_two_apply with data set "4 before 5: start after the reference date and a contradictory term" (App\Contexts\Organisation\Domain\Import\PackageRow Object (...), [], App\Contexts\Organisation\Domain\Import\OutcomeKind Enum (Refused, 'refused'), 'start-after-reference-date')
2) Tests\Unit\Contexts\Organisation\Import\RegisterValidationTest::test_a_duplicated_number_is_held_as_duplicated_even_when_a_later_rule_also_applies
Tests: 159, Assertions: 196, Failures: 2.
