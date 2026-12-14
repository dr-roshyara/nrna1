# C-1a — deviations, plan tensions and interpretations (recorded, not silently resolved)

## Facts that differ from the plan's wording
1. **Seven, not six, test methods.** Plan §7 (3) says "keep … the 6 methods"; `CommunicationBoundaryTest` at base has **7** test methods. All 7 are kept (names unchanged).
2. **RED-0 expectation.** §7 (0) expected "at least C0b2R-1, -2, -6 and N19–N22" to escape C-0. C0b2R-1, -2, -6 (and -3's lower-case import) escape; **N19, N20 and N21 are caught by C-0** (its text regexes see the literal names); only **N22** escapes. Totals: 203 of 583 matrix negatives escape C-0, plus all 10 §6 extras (`red0/red0-output.txt`).
3. **N33 / F-N4 name a function that does not exist.** `Illuminate\Support\collect` is not defined by the locked `laravel/framework` v12.72.0; the cases as written are flagged `F4: unresolvable function`. A second case each with a real namespaced vendor function (`\Illuminate\Support\php_binary()`) proves `F4 (2)` (vendor origin).
4. **P9 / F-P1 as literally written would be refused.** The plan lists `\sprintf()` (no arguments) as allowed; F10 (i) requires a single literal format. The positive cases call `sprintf('%s', $x)` / `sprintf('%d', 1)`.
5. **F-N30 `$at->modify('+1 day')`** is detectable only through the date type that names it (the stated limit of Q-C1-11 (a)); the case is written inside a method with a `\DateTimeImmutable $at` parameter, so the detection is the type (F10 (b)), not the method.
6. **F10 (a) / (f) overlap.** For a callable reference to a function not on the allowlist, CE-5 expects "(a)" and CE-2 / F-N25 / F-N28 expect "(f)"; the scan reports **both** violations for such a reference. `date`, `mktime`, `strtotime`, `getdate`, `localtime`, `idate` are reported as `F10 (c)` (F-N29), the four `date_create*` functions as `F10 (b)` (F-N23, F-N29).
7. **No `--repeat` in PHPUnit 11.5.58.** Fixture hygiene (C1P24-4) rests on the `function_exists` / `defined` guards; it was not exercised by a repeated run.
8. **L6 "first PHP version".** Reflection cannot give a function's first version; L6 asserts the test's Appendix B table (extension per Reflection must equal the table; every "since" ≤ the composer floor `^8.3`), i.e. the table is the source, as the plan says (C1P245-9).

## Cases the plan leaves open, decided fail-closed (interpretations)
9. An **undefined function outside the Domain** is a violation (`F4: unresolvable`): F4's "elsewhere" column admits only origins (1) and (2).
10. An **undefined constant outside the Domain** is a violation (`F6`): F6's "elsewhere" column admits internal, vendor and `user` constants only.
11. **F2 / F5 shadowing** is a violation in every layer.
12. *(Superseded after the independent review, C1aR-4: this decision was not fail closed. A PHP file directly under `app/Contexts/Communication/` or in a folder other than the three layers is now a rule-0 violation; recorded for the Principal as an implementer decision on an open case.)* Originally: such a file got the Application-like rules (no other context, no Communication Infrastructure). Layer folders are recognised case-insensitively (`domain/` is the Domain), so a case variant cannot escape the Domain rules.
13. In a **callable position**, a string literal that names no function and is not `X::m`-shaped is `F10 (g)`.
14. Rule 0's namespace comparison is exact (case-sensitive), as PSR-4 autoloading on Linux is.
15. `.blade.php` files (not parsed) also get the non-PHP inventory text scan.
16. `use function` / `use const` items are classified at the import as well as at the call, so an unused import of a refused name is still a violation.
17. F8's "message naming the missing extension" for a polyfilled allowlisted function is realised as the vendor file path (e.g. `vendor/symfony/polyfill-mbstring/…`) plus the note "an allowlisted function polyfilled because its extension is missing"; not exercised (no polyfill is active on this machine).

## Observations for C-1b (not deviations)
18. **F9 meets Laravel's global helpers.** The test bootstrap loads Laravel's helpers, so string arguments equal to `now`, `value`, `info`, `event`, `e` (and other helper names) in a Domain file are refused as vendor functions (`F4 (2)`). Seen in the matrix: `new \DateTimeImmutable('now')` reports `F4 (2)` for `'now'` besides `F10 (b)`. This is the plan's stated F9 effect ("rare; fail closed"), but C-1b string literals passed as arguments (e.g. exception messages, labels) must avoid such names.

## Process notes
19. The new `CommunicationBoundaryTest.php` was written in one deliberate rewrite: the file content was composed by a small Python script that kept C-0's `planted()` generator verbatim and inserted the reviewed mapping table (`red/planted-mapping.tsv`); the result was then read back and corrected by a manual edit. No search-and-replace sweep touched the repository; the mutants of step 5 were made by text substitution **only on scratch copies**.
