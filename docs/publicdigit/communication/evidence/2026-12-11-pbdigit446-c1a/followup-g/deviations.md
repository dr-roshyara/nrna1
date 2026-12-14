# C-1a-g — deviations and interpretations (recorded, not relabelled)

Authority: C-1 plan Rev 2.4.20, §35.13 – §35.16 (§35.16 supersedes where they differ); D-557 … D-559; GO D-560.
Engineering records; it does not accept its own work. No planned row was changed, dropped or relabelled; no RED row passed
on the base and no control failed (`base-verdicts.txt`: all 40 rows give 0 findings on `825ad2dba`; `controls-base.txt`:
OK 13).

## Deviations

- **DV-g1 — the REDs of B4b, B4c and B4d ran against the working scan, in sequence.** AC-g2 asks for one recorded RED per
  behaviour before its GREEN; the strict order B4a → B4b → B4c → B4d means B4b's RED ran on the scan after B4a's GREEN,
  B4c's after B4b's, B4d's after B4c's (the same pattern as C-1a-f's DV-2). Each RED is assertion failures only, 0 errors
  (`b4b-f2/red.txt` 6/6, `b4c-f3/red.txt` 4/4, `b4d-f4/red.txt` 6/6). The base scan's own verdict on every row is recorded
  separately: `base-verdicts.txt` (a scratch copy of `825ad2dba`'s scan, loaded before the autoloader; HARNESS:
  `repositoryRoot()` only) — 0 findings on all 27 K-rows, so each is a genuine RED on the base as well. The `full-scan.txt`
  after each GREEN shows that the only failures left were the rows of the behaviours still to come (16 → 10 → 6 → 0).
- **DV-g2 — FK-10 and FK-11 also catch K-36, beyond their planned lists.** §35.15.4 lists FK-10 → K-25, K-26, K-31, K-33,
  K-34 and FK-11 → K-29 … K-34; K-36 (an F4 row in a class method, `in the Domain`) was added later by §35.16.1, and
  §35.16.4 restates only FK-8 and FK-12. Removing F4 (FK-10) or limiting it to runtime-bound positions (FK-11) necessarily
  fails K-36 too. Every planned row is caught; no fault misses a row (`faults/summary.txt`).
- **DV-g3 — FK-4's and FK-5's row lists are derived.** §35.14.6 names them "the trait rows" and "the closure and arrow
  rows". Enumerated from the rows' nearest function-like: trait → K-10, K-11, K-12, K-18, K-19, K-20, K-22, K-25, K-27,
  K-28, K-35; closure/arrow → K-13 … K-17, K-21, K-23, K-24, K-26. Both faults catch exactly these.
- **DV-g4 — the README's checksum line was updated in place.** The allowlist says "new lines appended to SHA256SUMS";
  `SHA256SUMS` already holds a line for `README.md` (line 1), which no longer verifies once §G is appended. As in C-1a-f
  (`17760b5f6` replaced that line), the `README.md` line was updated to the new hash; every other existing line is
  unchanged and the `followup-g/` lines are appended. `sha256sum -c SHA256SUMS` verifies every line.

## Interpretations (for the reviewer)

- **I-g1 Row sources.** The plan fixes the sources of K-28 (§35.16.2) and K″C-7 (§35.15.3) verbatim; both are used as
  written. The other sources were written by the implementer from the plan's one-line descriptions, each inside the
  namespace header the test uses: trait rows in `trait T`; closure and arrow rows inside a method of `final class P` (with
  `extends Base`, an own Domain class, where the description says so or `parent::class`/`parent::__construct(...)` needs a
  parent; K-13 and K-15 in a parentless class); K-29 … K-34 and K-36 in a final class's own method (§35.16.2). K″C-5 calls
  `$this->m($it)`; K″C-14's hook body calls `parent::__construct($v)` inside an anonymous class extending `Base`, so the
  control has an F1 form for FK-6b to mis-attribute. All sources: `rows.php` (generated from the test's providers by
  `dump-rows.php`, not copied by hand); `php -l`: `rows-lint.txt` (40/40).
- **I-g2 The stack.** One list of positions: a function-like pushes the runtime-bound position it opens (or `null`), a
  class-like pushes `null`; both pop in `leave`. "Nearest function-like" is the last entry; a class-like body (attributes
  on class-likes, properties and constants) has none — L-d. The owner of a method or hook is the nearest class-like
  (`end($this->classes)`), whose entry gained a third element, "is a trait"; `resolvedClass()` reads elements 0 and 1 only
  and is unchanged.
- **I-g3 `Function_`** is pushed (plan §35.14.2) but is never runtime-bound; a named function is refused anyway (F1 (i)).
  A PHP 8.5 closure in a constant expression inside a class body is a `Closure` and therefore runtime-bound.
- **I-g4 Layers.** The stack is maintained in every layer; F1 … F4 are checked in the Domain only (with the other F10 rules).
- **I-g5 F4's computed-key case** follows §35.16.1: `callableItems()` returns `false` only when a computed key stands next to
  a string item; F4 then refuses if any item is the literal `'__construct'` in any case (K-36). A computed key without a
  string item stays data (`null`), as before.
- **I-g6 Test form.** The new rows use nowdoc sources and two new providers/tests (`kDoublePrimeRows` with
  `test_F10_k_double_prime_refuses_with_its_exact_message`, `kDoublePrimeControls` with
  `test_F10_k_double_prime_control_is_allowed`); a K-row asserts `assertSame(["<path>: <message>"], …)`, i.e. the literal
  message and no other finding. No existing provider, row or assertion was touched (0 removed lines in the test file).
- **I-g7 K″C-13** is not written (dropped by §35.16.7 as a duplicate of K″C-1).
- **I-g8 Cosmetic:** in `base-verdicts.txt` and `final-verdicts.txt` the ids of K″C-10 … K″C-14 run into the verdict
  (`str_pad` counts bytes; `″` is multi-byte). The verdicts are unaffected.
