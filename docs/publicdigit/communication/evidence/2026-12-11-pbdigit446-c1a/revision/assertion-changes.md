# C-1a-r — changes to existing assertions (written BEFORE any change to the scan; PR-D, §34.8 R2412-8)

Base: `8700caeff` — `tests/Architecture/CommunicationDependencyScanTest.php` 641 tests (OK), `CommunicationBoundaryTest` 73 tests.

## Existing assertions
- **Kept: all.** No existing test case is edited, removed, skipped or weakened. Every existing negative keeps its asserted
  rule text; every existing positive keeps `assertSame([], …)`. C-1a-r only ADDS test cases (negatives, positives, named
  tests) and one new L-test (L9).
- **Inverted: none.** No positive case asserts `[$var, 'm']` (verified: F-P8 uses `[self::class, …]`, `[$this, …]`,
  `strlen(...)` and an own-Domain `'X::m'` string; F-N28 `[$at, 'createFromFormat']` is a negative and stays one).
- **Remapped: none.** Existing negatives may additionally report new rules (e.g. F-N28 `[$at, 'createFromFormat']` will also
  report C1aR-3); `assertFlagged` checks that the asserted rule is present, so the assertion is unchanged.

## Declared change of an existing behaviour (no existing assertion covers it; §34.9 R2413-2, Q-C1-16 (a), D-554)
- **Relaxed:** a `bool` (`true`/`false`) or `float` literal key in a 2-element array literal next to a string item.
  At `8700caeff` it fails closed as **F7** ("a callable-shaped array with a computed key"). Under §34.8 R2412-5 the key is
  normalised as PHP does (`false` → 0, `true` → 1, float → truncated int, `null` → `""`) and the array is classified as a
  callable array by **F11 (3)** — e.g. `[false => 'DateTimeImmutable', true => 'createFromFormat']` is then reported
  **F10 (f)** instead of F7. Deliberate relaxation of a fail-closed refusal into classification (CE-18).
- **Kept:** constant-expression keys (`self::K =>`, `\PHP_INT_SIZE - 8 =>`) stay **F7**, explicitly (CE-18 third case).

## Declared tightenings (new refusals; no existing assertion inverted)
- §34.3 / R2412-4: `[$var, 'm']` with `$var` not `$this` in a callable position is now refused (reverses F11's earlier
  allowance of that shape); other non-`$this` first elements and alias-like / unresolvable class strings likewise.
- R2412-4 (d), (e): refused method names checked for every first-element shape in plain arguments; the method part must be
  a plain identifier.
- F10 (d) by ancestry, `Fiber`, `SplDoublyLinkedList`, `SplObjectStorage`; F10 (j) names; F10 (h′); §34.4.
