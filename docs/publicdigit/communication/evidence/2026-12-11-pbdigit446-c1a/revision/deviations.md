# C-1a-r — deviations, interpretations and process notes

Authority: D-554 (3) GO for C-1a-r; plan §34 (34.1–34.7) as amended by §34.8 (R2412-1…8) and §34.9 (R2413-1…4).
Every interpretation below fails closed or is stated as a limit; none is silently applied.

## Process notes
- **P1 (behaviour 5, test-only tweak after GREEN).** The first GREEN run of behaviour 5 passed with one PHP deprecation:
  PHP 8.5 reports `Using null as an array offset is deprecated` when the new semantic test
  `test_C1aR2_1_key_normalisation_follows_php_array_semantics` evaluated the literal `[null => …, 1 => …]`. That literal
  was removed from the test's eval list (it was added in the same behaviour; no existing test touched); the null → `""`
  normalisation stays covered by the scanned-only case `CE-15 null and '' are the same key`. `5-c1ar2-1-keys/green.txt` is the
  re-run (OK, 700 tests, no deprecation); the first run is not kept (it was overwritten by the runner).
- **P2 (behaviour 8, L9 has no RED against the working scan).** L9 is an inventory ratchet; its coverage is supplied by
  behaviours 1–7 (ancestry, `Fiber`, F10 (j), SPL, F10 (h′)). Written after them, as the order of §34.8 R2412-8 requires,
  it passed at once against the working scan (`8-l9/l9-written-against-current-scan.txt`, OK 716). No scan logic was written
  for L9 (GREEN = no change; `8-l9/green.txt`). Its failing evidence is therefore recorded two other ways:
  (a) the same test file run against a scratch copy of the `8700caeff` scan (`8-l9/red-against-8700caeff-scan.txt`;
  bootstrap and `harness.diff` in `8-l9/base-scan/`: the harness changes are `repositoryRoot()` and the public
  `isClassNameParameter()` type predicate copied verbatim, which L9 (ii) consumes): **1 failure, 0 errors** — "not detected:
  L9 hits not covered …" naming 72 hits (e.g. `Fiber::__construct (i)`, `Closure::bind (i)`, `RecursiveArrayIterator::uasort
  (i)`, `IteratorIterator::__construct (ii)`, every `__wakeup`/`unserialize`); (b) the planted fault F5 (drop one coverage entry).
- **P3 (L9 predicate computed by running the scan).** "Covered" is decided by scanning a probe per hit (`\X::class` → F10 (d)
  incl. ancestry; `$x->m()` → a refused call name, F10 (j) or F10 (b)/(d); `new \X($a, 'X\Y')` → F10 (h′) for a
  constructor's class-name parameter). This evaluates exactly the plan's three parts against the scan's real behaviour
  rather than re-reading its private lists.

## Interpretations (ambiguities in the plan; each recorded, none silent)
- **I1 (R2412-4 (e) scope).** The plan states the plain-identifier rule for the method part in callable positions
  (`[$this, 'parent::m']`), and R2413-4 says (d) and (e) tighten C1aR-5 "in plain arguments". To keep plain data free,
  in plain arguments (e) applies only when the first element is an object or class expression (anything but a scalar, an
  array or a constant such as `true`) or a class-like string; `['a', 'two words']` stays data. In callable positions it
  applies to every shape (through the same check plus C1aR-3).
- **I2 ("alias-like" in §34.4 / R2412-5).** Not defined in the plan beyond "no backslash, e.g. `'DB'`". Taken as a
  capitalised identifier `^[A-Z][A-Za-z0-9_]*$` (Laravel's facade aliases are StudlyCase and its alias loader matches
  case-sensitively). A lower-case data word (`'draft'`) is not class-like, so `['draft', ...$more]` stays allowed (pinned by
  a positive control). In callable positions (§34.3) no heuristic is needed: every class string goes through classVerdict.
- **I3 (§34.4 spread items).** A class-like string inside a spread array literal (`[...['DateTimeImmutable'], 'createFromFormat']`,
  the plan's own case) counts as a class-like item of the argument; otherwise the plan's case would not be detected.
  Implicit keys after a spread or a computed key are not tracked for duplicates (their index is unknown) — a limit.
- **I4 (F10 (h′) literal `null`).** The plan allows the class-name argument only "absent or an allowed X::class"; a literal
  `null` there is therefore refused (fail closed), although PHP treats it as absent.
- **I5 (L9 (ii) "admits string").** `mixed` and an untyped parameter are also read as admitting a string (broader than
  "plain, nullable or union"); on PHP 8.5.11 this adds no hit — the computed (ii) set equals §34.9 R2413-1's list.
- **I6 (§34.3 class strings `'self::m'`, `'parent::m'`).** In a callable position the class part `self`/`parent`/`static` as a
  STRING goes through classVerdict and is refused (unresolvable); only the `::class` forms are allowed. No existing case uses
  the string form.

## Residual limits observed (not closed; outside the approved remedies)
- **L-a.** F10 (h′) checks `new` of an internal class. A Domain class that extends `IteratorIterator` passes the class name
  through `parent::__construct($it, $c)`; that call is not checked. (`extends \IteratorIterator` is itself allowed: not in
  F10 (d).) C-1b's Domain classes are `final` and need no iterator subclass; recorded for the reviewer.
- **L-b.** As stated in the plan: untyped received objects (FC1-7), array literals only for §34.4, untyped callbacks for L9.
