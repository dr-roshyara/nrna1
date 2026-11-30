# 01 — Restricted RFC 8785 (JCS) on a typed tree (D-457 Q-S5-7 (a); plan Rev 2.1 §6.3; caveat B)
Base: 331270ee6 (election-flow-updated), worktree ../nrna1-s5, branch organisation/s5-thin-import-coordinator

## RED
Before any implementation: Tests: 59, Assertions: 0, Errors: 59 (Class "…Jcs\JcsString" / JcsObject / JcsArray not found).

## GREEN
$ php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/JcsTest.php
...........................................................       59 / 59 (100%)
Jcs (Tests\Unit\Contexts\Organisation\Import\Jcs)
 ✔ Members are sorted by byte order of ascii names
 ✔ A prefix sorts before its extension
 ✔ Numeric looking names stay object members and sort as strings
 ✔ Empty object and empty array are distinct
 ✔ Arrays keep their order and null is null
 ✔ Nested objects are sorted at every level and no whitespace is emitted
 ✔ Each control character is escaped as the rfc requires with data set "U+0000"
 ✔ Each control character is escaped as the rfc requires with data set "U+0001"
 ✔ Each control character is escaped as the rfc requires with data set "U+0002"
 ✔ Each control character is escaped as the rfc requires with data set "U+0003"
 ✔ Each control character is escaped as the rfc requires with data set "U+0004"
 ✔ Each control character is escaped as the rfc requires with data set "U+0005"
 ✔ Each control character is escaped as the rfc requires with data set "U+0006"
 ✔ Each control character is escaped as the rfc requires with data set "U+0007"
 ✔ Each control character is escaped as the rfc requires with data set "U+0008"
 ✔ Each control character is escaped as the rfc requires with data set "U+0009"
 ✔ Each control character is escaped as the rfc requires with data set "U+000A"
 ✔ Each control character is escaped as the rfc requires with data set "U+000B"
 ✔ Each control character is escaped as the rfc requires with data set "U+000C"
 ✔ Each control character is escaped as the rfc requires with data set "U+000D"
 ✔ Each control character is escaped as the rfc requires with data set "U+000E"
 ✔ Each control character is escaped as the rfc requires with data set "U+000F"
 ✔ Each control character is escaped as the rfc requires with data set "U+0010"
 ✔ Each control character is escaped as the rfc requires with data set "U+0011"
 ✔ Each control character is escaped as the rfc requires with data set "U+0012"
 ✔ Each control character is escaped as the rfc requires with data set "U+0013"
 ✔ Each control character is escaped as the rfc requires with data set "U+0014"
 ✔ Each control character is escaped as the rfc requires with data set "U+0015"
 ✔ Each control character is escaped as the rfc requires with data set "U+0016"
 ✔ Each control character is escaped as the rfc requires with data set "U+0017"
 ✔ Each control character is escaped as the rfc requires with data set "U+0018"
 ✔ Each control character is escaped as the rfc requires with data set "U+0019"
 ✔ Each control character is escaped as the rfc requires with data set "U+001A"
 ✔ Each control character is escaped as the rfc requires with data set "U+001B"
 ✔ Each control character is escaped as the rfc requires with data set "U+001C"
 ✔ Each control character is escaped as the rfc requires with data set "U+001D"
 ✔ Each control character is escaped as the rfc requires with data set "U+001E"
 ✔ Each control character is escaped as the rfc requires with data set "U+001F"
 ✔ String content is escaped exactly as the rfc requires with data set "quotation mark"
 ✔ String content is escaped exactly as the rfc requires with data set "reverse solidus"
 ✔ String content is escaped exactly as the rfc requires with data set "solidus stays literal"
 ✔ String content is escaped exactly as the rfc requires with data set "DEL stays literal"
 ✔ String content is escaped exactly as the rfc requires with data set "U+2028 stays literal"
 ✔ String content is escaped exactly as the rfc requires with data set "U+2029 stays literal"
 ✔ String content is escaped exactly as the rfc requires with data set "latin-1 letter literal"
 ✔ String content is escaped exactly as the rfc requires with data set "BMP letter literal"
 ✔ String content is escaped exactly as the rfc requires with data set "supplementary plane literal (no surrogate escape)"
 ✔ String content is escaped exactly as the rfc requires with data set "mixed"
 ✔ Values outside the subset are refused with data set "invalid UTF-8 value"
 ✔ Values outside the subset are refused with data set "encoded surrogate (CESU) value"
 ✔ Values outside the subset are refused with data set "overlong encoding value"
 ✔ Values outside the subset are refused with data set "non-ASCII member name"
 ✔ Values outside the subset are refused with data set "control character member name"
 ✔ Values outside the subset are refused with data set "empty member name"
 ✔ Values outside the subset are refused with data set "duplicate member names"
 ✔ Values outside the subset are refused with data set "RFC 8785 §3.2.3 example object"
 ✔ Numbers and booleans cannot enter the tree
 ✔ A member value must be a node
 ✔ The same tree built in a different insertion order serialises identically
OK (59 tests, 67 assertions)

## Vector provenance
Expected outputs are hand-written from the RFC 8785 rules (§3.2.2 string serialisation, §3.2.3 ordering), never produced by the implementation. The RFC §3.2.3 example object is a REFUSAL vector (non-ASCII / control-character member names), reconstructed from the RFC text by Session A without fetching it — to be confirmed against the RFC text by the reviewer.

## Planted faults (each reverted; the vectors re-run green)
## Fault J1 — JSON_UNESCAPED_LINE_TERMINATORS missing
1) Tests\Unit\Contexts\Organisation\Import\JcsTest::test_string_content_is_escaped_exactly_as_the_rfc_requires with data set "U+2028 stays literal" (' ', '" "')
2) Tests\Unit\Contexts\Organisation\Import\JcsTest::test_string_content_is_escaped_exactly_as_the_rfc_requires with data set "U+2029 stays literal" (' ', '" "')
Tests: 59, Assertions: 67, Failures: 2.

## Fault J2 — members sorted in natural (numeric-aware) order instead of byte order
1) Tests\Unit\Contexts\Organisation\Import\JcsTest::test_numeric_looking_names_stay_object_members_and_sort_as_strings
Tests: 59, Assertions: 67, Failures: 1.

## Fault J3 — invalid UTF-8 silently substituted instead of refused
1) Tests\Unit\Contexts\Organisation\Import\JcsTest::test_values_outside_the_subset_are_refused with data set "invalid UTF-8 value" (Closure Object ())
2) Tests\Unit\Contexts\Organisation\Import\JcsTest::test_values_outside_the_subset_are_refused with data set "encoded surrogate (CESU) value" (Closure Object ())
3) Tests\Unit\Contexts\Organisation\Import\JcsTest::test_values_outside_the_subset_are_refused with data set "overlong encoding value" (Closure Object ())
Tests: 59, Assertions: 67, Failures: 3.

J4 (Jcs over PHP associative arrays) cannot be planted without changing the type signatures: the serialiser accepts only JcsNode, and JcsObject stores an ordered list of pairs; the {"0":"x"} and {} / [] vectors pin the behaviour such a change would break.
