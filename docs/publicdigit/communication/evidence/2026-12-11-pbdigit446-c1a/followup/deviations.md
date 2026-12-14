# C-1a-f — deviations and interpretations (recorded, not relabelled)

Authority: C-1 plan Rev 2.4.16, §35 as amended by §35.12; D-555, D-556. Engineering records; it does not accept its own work.

## Deviations

- **DV-1 — I2-12 is a RED, not a pin.** The commission listed I2-12 among the pins; §35.12 R2415-3 gives it no on-base
  status. On the base it cannot pass: the message `I2: config/app.php aliases is not a literal array` does not exist
  before C-1a-f. It failed by assertion in the B3 RED run (`b3-i2/red.txt`, failure 6: "not detected: expected `I2:
  config/app.php aliases is not a literal array` for I2-12"), 0 errors. Not relabelled in the tests; B3's other REDs
  (I2-1, I2-2, I2-6, I2-7, I2-8) are genuine, so B3 proceeded.
- **DV-2 — REDs after B1 were taken against the working scan, in sequence.** §35.4 defines "RED" as failing on
  `163d1779b`; the strict sequence B1 → B1b → B2 → B3 means the RED of B1b ran against the scan after B1's GREEN, B2's
  after B1b's, B3's after B2's. The behaviours touch disjoint code paths, and `base-verdicts.txt` shows the unmodified
  base scan (a scratch copy of `163d1779b`, loaded before the autoloader) gives the same verdict on every row as the
  pre-GREEN working scan did: K-1 … K-9 allowed, I1-1/I1-2 refused, I1-8 allowed, I2-1/I2-2/I2-8 refused, I2-6/I2-7
  allowed; pins as expected. (`rows.php`'s `KC-5`/`KC-6` probe rows are earlier drafts of the controls committed as
  `K′C-1`/`K′C-2`.)
- **DV-3 — final fault and regression runs repeated after a comment-only change.** After the first fault and
  regression runs, the scan's class docblock was corrected (the scan loads Laravel's `Facade` and the `Collection` it
  returns for the default aliases). Faults were regenerated from the final file and every fault, the scan test, the
  boundary test and the Architecture suite were re-run; the recorded outputs are those re-runs (identical counts and
  catches). The first runs' outputs were overwritten.

## Interpretations (for the reviewer)

- **I-1 F10 (k′) resolves `self`/`static`/`parent`** through the enclosing class; `parent::__construct(…)` in a class
  that extends a member of S_k is therefore reported by both F10 (k) and F10 (k′). A first-class callable
  `\IteratorIterator::__construct(...)` is a static call too and is refused.
  **Correction after the independent review (C1afR-1):** the resolution works only where the declaring class is
  known. Inside a trait (`[trait, null]` on the class stack) or a closure/arrow function (runtime-bound scope),
  `parent::`/`self::`/`static::__construct($i, $c)` resolves to nothing and is **not** refused; it autoloads `$c`
  at runtime when bound to an `IteratorIterator` subclass. Open for the Principal.
- **I-2 Two method-part messages.** Outside callable positions: `C1aR-3: the method part … must not be scope-qualified`
  (any first element). In callable positions the unchanged rule reports `… must be a plain identifier`; a `::` method
  part there reports both.
- **I-3 Resolvability is consulted only for strings shaped like a class name** (`\`-separated identifiers); other
  strings (`'n/a'`, `'x y'`) are not resolvable and are never passed to `findFile()`.
- **I-4 The alias sources are memoised per scan root** for the process; `findFile()` is asked on every check, so a loader
  registered later (I2-6) is seen.
- **I-5 Fail closed is reported when the predicate is consulted** (a Domain call-argument array with a candidate
  string), not for every file.
- **I-6 Not in the plan's rows, disclosed:** an unreadable `vendor/composer/installed.json` also fails closed (`I2:
  vendor/composer/installed.json is not readable JSON`), following the scan's fail-closed principle. No test row covers
  this branch (no RED was written for it); a missing file means "no package aliases", like a missing `config/app.php`.
- **I-7 New control names.** The narrow-rule controls of D-556 (1) are `K′C-1` … `K′C-4` (not numbered in the plan).
