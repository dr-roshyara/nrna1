# 02 · The name-resolving Communication guard (C-1a)

## Purpose
C-0's guard matched **import text** with regular expressions, and its re-check (C0b2R-1 … C0b2R-6) showed valid PHP that escaped it: whitespace around a group separator, a comment inside a `use`, a lower-case namespace on a case-sensitive file system, unqualified names inside `namespace App\Models;`. C-1a makes the guard reason about **resolved PHP names**, enforce **only published, explicitly consumed** contracts of other contexts, replace name families by an **exact inventory**, keep the **Domain pure** (only PHP internals from approved extensions and an exact list of 129 functions), and **fail closed** on anything it cannot parse or resolve. It is test code only: C-1a adds no file under `app/Contexts/Communication/` (the domain is C-1b).

## Where it fits
- `tests/Architecture/Support/CommunicationDependencyScan.php` — the scan (a new class; `MembershipSourceScan`, which other contexts' guards use, is unchanged — Q-C1-3). It holds the prohibited inventory, the tables, the approved extensions, the Domain function allowlist (Appendix A) and the admitted `sprintf` conversions.
- `tests/Architecture/CommunicationDependencyScanTest.php` — the matrix of plan §7 (N1 … N33, N31a–c, F-N1 … F-N30, CE-1 … CE-12, P1 … P9, F-P1 … F-P10, L1 … L8), the named closure tests of §6, the C-1a-r revision (plan §34; D-554): CE-13 … CE-18, their controls, the key-normalisation test and L9, and the C-1a-f follow-up (plan §35 as amended by §35.12; D-555, D-556): K-1 … K-9, K-P, KC-1 … KC-4, K′C-1 … K′C-4, I1-1 … I1-8, I2-1 … I2-12.
- `tests/Architecture/CommunicationBoundaryTest.php` — the tree test (now on the scan), **`CONSUMER_ALLOWLIST`** (empty in C-1) and **`GOVERNANCE_ADMISSION`** (`null`), and C-0's 67 planted cases kept as regression.
- `tests/Architecture/baselines/published-language.json` — the A-3 publication authority the allowlist is checked against (Q-C1-2). C-1a lists nothing in it.

## Key rules (as committed)
**Which files** (§5.2, PR-B), on the repository-relative path, in this order: `*.blade.php` (any case) → `rule 0: template under Communication`; `*.php` (exact, lower case) → parsed; any other file containing `<?php` or `<?=` (any case) → `rule 0: PHP outside a .php file`; every file also gets the text rules (tables; in non-PHP files also inventory names).

**Classes, interfaces, traits, enums** (§5.3, default deny; order: rule 0 → rule 3 → layer and Domain purity → rules 1, 2, 4, 5, 6). Every `Node\Name` after resolution, lower-cased, in every position (`new`, static calls, class constants, static properties, `instanceof`, types, `extends`/`implements`, trait use, attributes, `catch`, `::class`, `use` items, group items expanded), plus `app\…` names inside strings:

| verdict | when |
|---|---|
| `rule 0: unparseable` / `rule 0: namespace` | the file does not parse; its namespace is not the PSR-4 namespace of its path |
| `rule 3: prohibited` | the name or a namespace prefix of it is in the inventory (the Membership namespace, 12 models, 15 legacy-newsletter classes) — **even if published** |
| `§5.1: layer` | a Domain file names anything under `App\` other than Communication Domain or Shared Domain; a non-Infrastructure file names Communication Infrastructure |
| `§5.1: Domain purity` | a Domain file names a non-`App` class that is not a loaded PHP internal class (vendor, or unresolvable — nothing is autoloaded) |
| `F8` / `F10 (b)` / `F10 (d)` | a Domain file names an internal class of a non-approved extension; a date class; a refused class (`SplFileObject`, `ArrayObject`, `CallbackFilterIterator`, `Fiber`, `SplDoublyLinkedList`, `SplObjectStorage`, …) **or a class whose ancestor or interface is refused** (`RecursiveArrayIterator`, `SplQueue`, `SplStack`; C1aR-2, `class_parents`/`class_implements` on an already-loaded class, never autoloading) |
| allowed (rules 1, 2) | Communication's own names (Application may not name Infrastructure); Shared (any layer outside the Domain) |
| `rule 4: another context` | any other `App\Contexts\<X>\…`, unless the file is in `Infrastructure/` **and** the exact name is in `CONSUMER_ALLOWLIST` **and** in `published-language.json` |
| `rule 5: default deny` | any other `App\…` name (`App\Models`, `App\Services`, `App\Traits`, `App\Observers`, `App\Console`, …) |
| allowed (rule 6) | any other name, outside the Domain (framework rules for Application stay with A-2) |

**Functions and constants** (§5.1a F1 … F11), decided only by these rules — never by rules 1, 2, 4, 5, 6 (C1P22-2):
- **F1** (every layer): no named function declaration anywhere, no `const` statement, no call to `define` (any case, aliased, first-class), no string literal `define`, no `eval`/`include`/`require`.
- **F2/F5**: an unqualified `f()` or `C` in namespace N is refused if `N\f` / `N\C` exists (shadowing); otherwise the global name is classified.
- **F4** (origin, by `ReflectionFunction::getFileName()` canonicalised with `realpath()` against `realpath(<root>/vendor)` and `realpath(<root>/app)`, each **ending in the directory separator**): internal → F8/F10 in the Domain, allowed elsewhere; vendor → refused in the Domain only; `app/` (e.g. `app/Helpers`) → refused everywhere; unknown (eval, a temporary file, `tests/`) or undefined → refused everywhere.
- **F6**: in the Domain only constants of an approved extension; outside the Domain internal and `user` constants are allowed; an undefined constant is refused.
- **Domain only:** **F7** no dynamic invocation (`$f()`, `new $c`, `$o->$m()`, `$c::X`, `call_user_func*`, `forward_static_call*`); **F8** approved extensions `Core, standard, date, pcre, json, SPL, ctype, mbstring`; **F9** a string argument naming an existing function is that function; **F10** (a) the 129-function allowlist, (b) no date class or date construction, (c) `gmdate($f, $t)` with two positional arguments and `gmmktime` with six, (e) no backtick, `exit`, `echo`, `print`, inline HTML, `global`, superglobals, (f)/(f′) no callable reference to a non-allowlisted, argument-dependent or higher-order function, (g) only closures, arrow functions, first-class callables, literals or `null` in callable positions, no spread before them, (h) `is_a` without `allow_string`, `get_class` with an argument, (i) `mb_*` with the literal `'UTF-8'`, `sprintf`/`vsprintf` with one literal format whose conversions are exactly `b c d o s u x X F h H` (`e`, `E`, `f`, `g`, `G` and everything else refused — Q-C1-13 (b), D-551), sort flags only from `SORT_REGULAR|NUMERIC|STRING|NATURAL|FLAG_CASE`; **F11** callable arrays/strings whose class part looks like a class are classified like any class name.

**The C-1a-r revision (plan §34, §34.8, §34.9; D-554: Q-C1-14 … Q-C1-18 all (a)) — Domain only:**
- **F10 (d) by ancestry, `Fiber`, SPL** — see the table above.
- **F10 (j) — refused method names:** a call (instance, nullsafe, static, first-class callable) **whatever the receiver**, and any callable reference (array, `'X::m'` string, in plain arguments too), named `__invoke`, `call`, `bind`, `bindTo`, `uasort`, `uksort`, `unserialize`, `__unserialize`, `__wakeup` (any case) → `F10 (j): a call named …` / `F10 (j): callable reference to the method …`. The receiver's type is unknown statically, so the name decides. **This is an intentional restriction of the guard, not a PHP requirement, and it applies even to the Domain's own methods** (accepted by the Principal, D-554): a Domain class may **declare** a method with one of these names, but no Domain code may **call** it — rename the method.
- **C1aR-3 — class parts in callable positions** (every callable parameter of an allowlisted function, F10 (g)): the class part must be `$this`, `self::class`, `static::class`, `parent::class`, an `X::class` (X classified like any name) or a string that the **namespace classification** allows (`classVerdict`, not class existence — an own-Domain `'…\Newsletter\Issue::compare'` is allowed before the class exists). Any other first element — another variable (`[$obj, 'm']`, reversing F11's earlier allowance), a property fetch, `new`, a call result, an alias-like (`'Date::now'`, `['DB', 'select']`) or unresolvable string — is `C1aR-3: the class part …`. Write a callback on another object as a closure: `fn ($x) => $obj->m($x)`. **The method part of a callable array** (I1, narrowed by C-1a-f, D-555 (2)): **in callable positions** it must be a plain identifier when the first element is an object or class expression or a class-like string (`array_map([$this, 'von Neumann'], $xs)`, `[$this, 'parent::m']` → `C1aR-3: the method part … must be a plain identifier`); **in plain arguments** only a scope-qualified method part — one containing `::`, PHP's only scoped-callable marker — is refused, **whatever the first element** (`$o->run([$this, 'parent::m'])`, `[$this, 'Other\X::m']`, `[1 => 'parent::m', 0 => $this]`, `['DB', 'Other::m']` → `C1aR-3: the method part … must not be scope-qualified`). Ordinary data passes: `implode(' ', [$this->first, 'von Neumann'])`, `in_array($x, [$a, 'n/a'], true)`. The refused names of F10 (f)/(j) still apply in plain arguments (`$o->run([$this, 'call'])` → F10 (j), D-554).
- **C1aR2-1 — callable-shaped data in call arguments:** an array literal written as a call argument that has a class-like string item **and** a duplicate key after PHP's normalisation, a spread item, or an interpolated/concatenated string item → `C1aR2-1: …`. Defence in depth: PHP can still call such an array. **"Class-like" here means resolvable** (I2, narrowed by C-1a-f, D-555 (3)): the string contains `\`, names a loaded class-like or starts with `App\` (the F11 (6) criteria, `classLike()`), **or** it is — case-insensitively — a key of `Facade::defaultAliases()`, a literal key of the `aliases` array of the scan root's `config/app.php` (parsed with php-parser, **never executed**), an `extra.laravel.aliases` key of the scan root's `vendor/composer/installed.json`, **or** a name that `findFile()` of **any** registered Composer `ClassLoader` locates (case-sensitive, as Composer; nothing is included or autoloaded). Capitalisation alone is no longer evidence: `$o->run(['Draft', ...$more])`, `['Issue', "sent {$n}"]`, `[0 => 'x', 0 => 'Draft', 1 => 'select']` are allowed; `['DB', ...$m]`, `['db', ...$m]` (a tightening: lower-case alias spellings were allowed before), `['Excel', ...$m]`, `['GeoLocation', ...$m]`, `['Vite', ...$m]` are refused. **Only C1aR2-1 uses this predicate; `classLike()` (F11 (6), used by F11 (3)/(4)) is unchanged** — `$o->label(['Date', 'now'])` stays plain data. If `config/app.php`'s `aliases` is not a literal array (e.g. `Facade::defaultAliases()->merge([...])->toArray()`) the scan reports `I2: config/app.php aliases is not a literal array` (fail closed, I2-12); an unreadable `installed.json` likewise fails closed.
- **Key normalisation (C1aR-1 with R2412-5):** array keys are read as PHP reads them — decimal-integer strings → int, `true`/`false` → 1/0, floats → truncated int, `null` → `""`. So `[false => 'X', true => 'm']` is a callable array classified by F11 (3). **Declared relaxation (R2413-2):** before C-1a-r such bool/float keys failed closed as F7; constant-expression keys (`self::K =>`, `\PHP_INT_SIZE - 8 =>`) still do. `test_C1aR2_1_key_normalisation_follows_php_array_semantics` evaluates each literal in PHP and compares.
- **F10 (h′) — class-name arguments:** for `new` of an internal class whose constructor has a parameter named `class` or ending in `Class` that admits a string (by Reflection; today `IteratorIterator`'s `?string $class` outside refused classes), that argument must be absent or an `X::class`; a string, variable, literal `null`, named or spread argument → `F10 (h′): …` (a runtime class name would be autoloaded). `new \IteratorIterator($it)` is allowed. Subclasses are closed by F10 (k)/(k′) below.
- **L9 — the inventory cannot drift:** by Reflection over every class and interface of the approved extensions (inherited methods included), the methods with (i) a `callable`/`Closure` parameter, (ii) a class-name parameter admitting a string, (iii) the name `unserialize`/`__unserialize`/`__wakeup` are compared with the **pinned set** `L9_PINNED_HITS` (113 on PHP 8.5.11; every `Exception`/`Error` class declares `__wakeup`). Each hit must be covered, which L9 decides by **running the scan** on a probe: `\X::class` → F10 (d); `$x->m()` → a refused call name; `new \X($a, 'X\Y')` → F10 (h′). A new PHP version that adds a hit, or a removed coverage entry, fails L9 naming the method.

**The C-1a-f follow-up (plan §35 as amended by §35.12; D-555 (1)–(3), D-556 (1) Q-C1-19 (a)) — Domain only:**
- **S_k** — the internal classes the Domain may name (they pass §5.1/F8/F10 (b)/(d)) that are, or descend from, an internal class whose **own** constructor has a parameter satisfying `isClassNameParameter` (F10 (h′)'s predicate). Computed by Reflection on loaded classes (`inClassNameConstructorFamily()`); on PHP 8.5.11 it is `IteratorIterator`, `AppendIterator`, `CachingIterator`, `FilterIterator`, `InfiniteIterator`, `LimitIterator`, `NoRewindIterator`, `ParentIterator`, `RecursiveCachingIterator`, `RecursiveFilterIterator`, `RecursiveRegexIterator`, `RegexIterator`. `CallbackFilterIterator`, `RecursiveCallbackFilterIterator`, `ArrayObject` (F10 (d)) and the `Reflection*` classes (F8) are already refused, so they are not in S_k. **K-P pins the set** (a ratchet, like L9): the test recomputes it by Reflection, compares it with `S_K_PINNED` and plants `extends` of every member.
- **F10 (k) — no Domain class extends a member of S_k.** A `class` declaration, named or anonymous (`new class(…) extends X {}`), whose resolved, lower-cased `extends` is in S_k → ``F10 (k): class `<class>` extends `<parent>`, an internal class whose constructor takes a class name …`` (`class@anonymous` for an anonymous class). It closes all four routes by which a subclass reaches the class-name parameter with a runtime string: `parent::__construct($i, $c)`; a named subclass inheriting the constructor; an anonymous subclass; a subclass of a descendant calling `\IteratorIterator::__construct($i, $c)` directly. Aliases and any spelling are resolved: `use IteratorIterator as It; … extends It`, `extends \iteratoriterator` are refused. **Not refused:** `new` of these classes (still governed by F10 (h′): `new \IteratorIterator($it)`, `new \LimitIterator($it, 0, 5)`), extending an own Domain class (`extends Base`), implementing `\IteratorAggregate`.

  ```php
  final class P extends \LimitIterator {}                               // F10 (k)
  return new class ($i, $c) extends \IteratorIterator {};               // F10 (k), class@anonymous
  final class P implements \IteratorAggregate                           // allowed (KC-4)
  {
      public function getIterator(): \Iterator { return new \LimitIterator(new \IteratorIterator($this->items), 0, 5); }
  }
  ```
- **F10 (k′) — no static `X::__construct(…)` to a member of S_k** (Q-C1-19 (a), D-556 (1)). A Domain trait or closure calling `\IteratorIterator::__construct($i, $c)` scans clean under F10 (k), yet autoloads `$c` once a class outside the Domain that extends `IteratorIterator` uses the trait or binds the closure. So a static call whose method is `__construct` and whose class (`self`/`static`/`parent` through the enclosing class) resolves to a member of S_k → ``F10 (k′): a static call `iteratoriterator::__construct(…)` …``. **Narrow on purpose (positive controls K′C-1 … K′C-4):** `parent::__construct($m)` in a subclass of `\InvalidArgumentException`, `parent::__construct()` / `Base::__construct()` of an own Domain class, `\Exception::__construct($m)` in a trait and `new` of S_k members in a closure stay allowed. `self`/`static`/`parent` are resolved through the *declaring* class only; where that class is not known (a trait, a closure, an arrow function) F10 (k″) below applies (C1afR-1, D-557).

  ```php
  trait T
  {
      public function init(\Iterator $i, string $c): void
      {
          \IteratorIterator::__construct($i, $c);   // F10 (k′) (K-7); in a closure too (K-8)
      }
  }
  ```
- **F10 (k″) — constructor calls whose class is bound at runtime** (C-1a-g; plan §35.13 – §35.16; D-557, D-558, D-559, GO D-560). In a **trait** or a **closure/arrow function**, `parent`/`self`/`static` name the class the code is used by or bound to at runtime, so the scan cannot know the target; the independent review showed that a trait used by, or a closure bound to, an `IteratorIterator` subclass outside the Domain autoloads a runtime class name. F10 (k″) therefore **fails closed whatever the target**. A position is **runtime-bound** when the **nearest enclosing function-like** (`Closure`, `ArrowFunction`, `ClassMethod`, `PropertyHook`, `Function_`) is:

  | Position (`{where}`) | Nearest function-like |
  |---|---|
  | `inside a closure` | a `Closure`, static or not |
  | `inside an arrow function` | an `ArrowFunction`, static or not |
  | `inside a trait method` | a `ClassMethod` whose nearest class-like is a trait (its parameters, defaults and attributes included) |
  | `inside a trait property hook` | a `PropertyHook` whose nearest class-like is a trait (a promoted-parameter hook included) |

  A method or hook owned by a **class** — named or anonymous, including an anonymous class written inside a closure or a trait method — is **not** runtime-bound: the class is known and F10 (k)/(k′) apply. The forms:

  | Form | `{form}` in the message (keyword lower-cased) | Refused where |
  |---|---|---|
  | F1 | `parent::__construct(…)`, `self::__construct(…)`, `static::__construct(…)` — a static call, first-class callable included, keyword and method in any case | runtime-bound positions only |
  | F2 | `->__construct(…)` — `<expr>->__construct(…)` or `<expr>?->__construct(…)`, first-class callable included | **every Domain position** (D-559) |
  | F3 | `new parent(…)`, `new self(…)`, `new static(…)` | runtime-bound positions only |
  | F4 | `[…, '__construct']` — a two-item array literal whose method part (index 1 after `callableItems()`' key normalisation) is the **literal** string `'__construct'`, compared case-insensitively; fail closed when a computed key hides the order and any item is that literal | **every Domain position** (D-559) |

  The message is exact: ``F10 (k″): {form} {where} — the class it names is bound at runtime (a runtime class name could be autoloaded)``, where `{where}` is one of the four positions above, or `in the Domain` for F2/F4 outside them. Rows K-10 … K-36 assert this full message and nothing else.

  ```php
  trait T
  {
      public function init(\Iterator $i, string $c): void
      {
          parent::__construct($i, $c);              // F1 inside a trait method (K-10; self/static K-11, K-12)
          $this->__construct($i, $c);               // F2 inside a trait method (K-20)
          array_map([$this, '__construct'], [$i], [$c]);   // F4 inside a trait method (K-25)
      }

      public function make(object $o = new parent(new Agg(), 'X')): void   // F3 inside a trait method (K-35)
      {
      }
  }

  final class P
  {
      public function m(\Iterator $i, string $c, object $it): \Closure
      {
          $it->__construct($i, $c);                 // F2 in the Domain (K-29)
          $f = static function () use ($i, $c): object {
              return new static($i, $c);            // F3 inside a closure (K-24)
          };

          return fn () => new self($i, $c);         // F3 inside an arrow function (K-23)
      }
  }
  ```

  **Allowed (controls K″C-1 … K″C-12, K″C-14; K″C-13 was dropped as a duplicate of K″C-1):** `parent::__construct($m)` in a class constructor (K″C-1); an anonymous class inside a closure or a trait method whose own constructor calls `parent::__construct($x)` (K″C-2, K″C-8); a property hook of an anonymous class inside a trait method (K″C-14); `\Exception::__construct($m)` in a trait (K″C-3; F10 (k′) keeps the named form for S_k only); `parent::describe()` (K″C-4); `new \LimitIterator(…)` and `$this->m(…)` in a closure (K″C-5); `return new self($v)` in a class's static factory (K″C-6); `new Code($v)` in a class's property hook (K″C-7); `fn ($r) => new Recipient($r)` (K″C-9); `[$this, 'apply']` (K″C-10); `fn ($v) => self::of($v)` and `self::of(...)` (K″C-11, K″C-12).

## Design decisions
- **php-parser's `NameResolver`, not a hand-written tokenizer** (Q-C1-1, ruled): the repository's established mechanism (ES-005.4: consume, never a second); it is built on PHP's own tokenizer.
- **A new scan class** rather than a change to `MembershipSourceScan` (Q-C1-3).
- **`published-language.json` is the single publication authority; the consumer allowlist starts empty** (Q-C1-2; plan §2.3 (1)). The eleven Organisation types of ADR §2 item 2 are **pending admission** in C-2 after their A-3 listing; Platform's published Infrastructure types are not admitted (Q-C1-6, L3); no Governance type before G-1 (L4).
- **The inventory overrides publication** (plan §2.3 (2); D-210, CR-02:37): published Membership types stay refused.
- **The function allowlist, not a denylist** (Q-C1-10 (i), D-551): 129 functions, Appendix A = Appendix B; clock, I/O, process and output functions are refused by absence.
- **No date class in the Domain** (Q-C1-11 (a), D-551): time enters as `int` epoch µs, the local date as a `Y-m-d` string.
- **Locale and encoding** (Q-C1-12 (a), Q-C1-13 (b), D-551): no `iterator_to_array`, no `ctype_*`, literal `'UTF-8'`, a checked `sprintf` grammar; L8 re-proves at run time that `F`, `h`, `H` are locale-free.
- **Every violation names its rule first** (`<path>: <rule>: <detail>`), so every negative test asserts the rule that fired (PR6-6).
- **C-1a-r (D-554):** close the routes by which Domain code could run a callable or name a class chosen at run time through internal APIs (F10 (d) ancestry, `Fiber`, SPL `unserialize`, F10 (j), F10 (h′)), through callable positions (C1aR-3) or through callable-shaped data (C1aR2-1); keep the inventory honest with L9. The name-based refusals are restrictions chosen by the guard because types are unknown statically — they are not PHP requirements.
- **C-1a-f (D-555, D-556):** refuse **`extends`** of the whole set S_k rather than only the routes found — any subclass can call the class-name constructor on itself (D-555 (1)), and the trait/closure variant needs F10 (k′) (D-556 (1)); a pure Domain has no need to subclass these iterators (R2415-8). Narrow I1 by **content** (`::`), not by position: a plain-argument array can still be called later outside the Domain (D-555 (2), plan §35.2). Narrow I2 by **resolvability**, not capitalisation: the reviewer's ordinary-data examples and the alias risk (`['DB', ...$m]`) differ only in whether the name can resolve to a class (D-555 (3)). The alias sources are read **from the scan root** and `config/app.php` is parsed, never executed (R2415-3). To read Laravel's default aliases the scan loads `Illuminate\Support\Facades\Facade` (and the `Collection` it returns) itself; it still never autoloads a **scanned** name.
- **C-1a-g (D-557 … D-559):** where the scan cannot know the class (`parent`/`self`/`static` in a trait or closure), **fail closed on the form** rather than guess the target (D-557 (1)); widen to the instance, `new` and callable forms and to trait property hooks after the plan review (D-558); refuse the instance call and the `__construct` callable array **everywhere** in the Domain, because constructing an object is always `new X(…)` or a named factory (D-559). The position is the **nearest** function-like, tracked by a stack interleaved with the class-like stack and pushed on enter, so an anonymous class inside a closure keeps its known class and a trait method's parameter defaults are inside the trait method.

## How it works
The file predicate and the text rules (`scanSource`):

```php
        // §5.2 file predicate (PR-B), in this order
        $blade = $this->match('/\\.blade\\.php$/i', $path, 'the template predicate');
        if ($blade === 1) {
            $this->found[] = 'rule 0: template under Communication (Communication has no views; Q-14)';
        } elseif (str_ends_with($path, '.php')) {
            $this->scanPhp($path, $source);
        } elseif (stripos($source, '<?php') !== false || stripos($source, '<?=') !== false) {
            $this->found[] = 'rule 0: PHP outside a .php file (PHP examples belong in developer_guide/)';
        }
```

The class-name verdict starts with the inventory, then the Domain rule (`classVerdict`):

```php
        if (self::prohibited($l)) {
            return "rule 3: prohibited: `$l` (the inventory overrides publication; D-210, D-354, D-331)";
        }
        if ($this->layer === self::DOMAIN) {
            if (self::under($l, 'app\\contexts\\communication\\domain') && $l !== 'app\\contexts\\communication\\domain'
                || self::under($l, 'app\\contexts\\shared\\domain') && $l !== 'app\\contexts\\shared\\domain') {
                return null;
            }
```

and rule 4 allows another context only in Infrastructure, only for an allowlisted **and** published name:

```php
        if (self::under($l, 'app\\contexts') && $l !== 'app\\contexts') {
            if ($this->layer === self::INFRASTRUCTURE && isset($this->allowlist[$l], $this->published[$l])) {
                return null;   // rule 4
            }
```

A function's origin (F4) is decided by the canonical file path, never by a substring:

```php
            if ($real !== false && $this->appDir !== null && str_starts_with($real, $this->appDir)) {
                $this->found[] = "F4 (3): `$g` is an application function (" . self::relative($real, $this->appDir, 'app') . '; the legacy application layer)';
```

PCRE errors are violations, never "no match" (C0b2R-5):

```php
        $result = @preg_match($pattern, $subject);
        if ($result === false || preg_last_error() !== PREG_NO_ERROR) {
            $this->found[] = '§5.4: PCRE error: ' . preg_last_error_msg() . " ($what)";
```

F10 (k) and F10 (k′) share one S_k predicate (`enter`, Domain only):

```php
        if ($node instanceof Stmt\Class_ && $node->extends !== null && $this->inClassNameConstructorFamily(self::lower($node->extends->toString()))) {
            $declared = $node->namespacedName === null ? 'class@anonymous' : self::lower($node->namespacedName->toString());
```

F10 (k″)'s function-like stack is pushed in `enter` for every layer (a class-like pushes `null`: its body has no enclosing function-like) and popped in `leave`; each function-like pushes the position it opens:

```php
        $owner = end($this->classes) ?: [null, null, false];
        if ($owner[2] && $node instanceof Stmt\ClassMethod) {
            return 'inside a trait method';
        }
```

and the Domain checks read the nearest entry:

```php
        $bound = end($this->functionLikes) ?: null;
        if ($bound !== null && $node instanceof Expr\StaticCall && $node->class instanceof Name && $node->class->isSpecialClassName()
            && $node->name instanceof Node\Identifier && $node->name->toLowerString() === '__construct') {
            $this->kDoublePrime($node->class->toLowerString() . '::__construct(…)', $bound);
        }
```

F2 and F4 use `$bound ?? 'in the Domain'`; F4 reads the array with the existing `callableItems()`.

I2's resolvability test feeds only `callableShapedData()`; after the alias sources it asks every registered Composer loader:

```php
                if ($value instanceof Scalar\String_ && (self::classLike($value->value) || $this->resolvable($value->value))) {
```

```php
        foreach (\Composer\Autoload\ClassLoader::getRegisteredLoaders() as $loader) {
            if ($loader->findFile($name) !== false) {
                return true;
            }
        }
```

## How to use and extend
- **Admit another context's contract (plan §5.3, the admission procedure):** (1) the providing context lists the type in `published-language.json` under its own decision (A-3); (2) a Communication slice adds the exact FQCN to `CommunicationBoundaryTest::CONSUMER_ALLOWLIST` **in the same commit as the adapter under `Infrastructure/` that needs it**, with a planted case (positive in Infrastructure, negative in Domain/Application); (3) review. L1 (listed), L3 (an `Application` contract) and L4 (no Governance entry while `GOVERNANCE_ADMISSION` is `null`) fail otherwise. Never allowlist a published Infrastructure type without the Principal's ruling (Q-C1-6).
- **A new Domain need for an unlisted function** is an explicit, reviewed addition to `DOMAIN_FUNCTIONS` **and** to Appendix A/B of the plan, with an F-P case; L6 keeps the list equal to the test's Appendix B table and within the PHP floor (`^8.3`).
- **A new banned legacy class** → add it to `PROHIBITED_INVENTORY` and to the test's `INVENTORY_CLASSES` (N11 plants it in six positions; L2 proves it exists in `app/`).
- Use the scan directly: `(new CommunicationDependencyScan($root, $allowlist))->scanSource($path, $source)` — `$path` decides the layer, so give a virtual path such as `app/Contexts/Communication/Domain/Newsletter/X.php`.

## Testing
```bash
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Architecture/CommunicationDependencyScanTest.php   # 795 tests (since C-1a-g; 755 after C-1a-f, 716 after C-1a-r)
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Architecture/CommunicationBoundaryTest.php       # 73 tests
```
Fixture functions and constants have unique fixture-only names guarded by `function_exists`/`defined`; fixture files live in the system temporary directory, never in the repository. L5 fails if an approved extension is missing; L8 fails (never skips) if the locale `de_DE.UTF-8` or `de_DE.ISO-8859-1` is missing — record `php -v`, `php -m` and `locale -a` with every evidence run. Evidence (RED-0, RED, GREEN, planted faults against the real tree, mutants of the scan, regression by test name): `docs/publicdigit/communication/evidence/2026-12-11-pbdigit446-c1a/`; the C-1a-r revision (one RED/GREEN per behaviour, planted faults, regression): its `revision/` folder; the C-1a-f follow-up (B1 → B1b → B2 → B3, faults FK-1 … FK-3, FI-1, FA-1 … FA-4, regression by name): its `followup/` folder; the C-1a-g follow-up (B4a → B4b → B4c → B4d, faults FK-4 … FK-12 with FK-6a/FK-6b and the control F0, regression by name): its `followup-g/` folder. The F10 (k″) rows sit in their own providers (`kDoublePrimeRows`, `kDoublePrimeControls`); a K-row asserts the whole violation list (`assertSame`), so a wrong `{where}` fails like a missing finding. I2-6/I2-6P register a test-local Composer `ClassLoader` (non-null vendor directory, classmap keys that are never loaded) and unregister it in `finally`; I2-12 scans a synthetic root in the system temporary directory. **L9 and K-P (S_k) are pinned to a PHP version:** after a PHP upgrade, a failing L9 names the new hit — cover it (F10 (d), (j) or (h′)) with a negative case, then add it to `L9_PINNED_HITS`; never pin an uncovered hit.

## Pitfalls
- **A string argument that equals an existing function name is that function in the Domain (F9).** The test process loads Laravel's helpers, so strings such as `'now'`, `'value'`, `'info'`, `'event'`, `'e'` passed to any call in a Domain file are classified as vendor functions and refused (F4 (2)) — rename the value or take it from a constant. A data value exactly `define` is refused everywhere (F1 (iv)).
- **A computed callable in the Domain is refused even for an allowlisted function** (`$f = 'strlen'; $f('x')`, F7): take an interface instead; creating and passing closures is fine.
- **Class names in comments are no longer flagged** (C1P-9 (a)), but **tables in comments still are** (text rule): "select from users" in a comment fails the guard, as in C-0.
- **The namespace must match the path exactly** (rule 0) — a lower-case folder such as `domain/` is still treated as the Domain layer (fail closed), and its namespace must spell `domain` too.
- **A namespace alias of a published namespace fails closed** (`use …\Application\Published as P;`, N28): import classes, not namespaces.
- **A Domain method named `call`, `bind`, `__invoke`, `uasort`, `unserialize`, … cannot be called from Domain code** (F10 (j)), not even on `$this` — choose another name.
- **`[$obj, 'm']`, `[$this->repo, 'find']` in `array_map`/`usort`/… are refused** (C1aR-3) — use `fn ($x) => $obj->m($x)`.
- **Ordinary data arrays need no workaround any more** (C-1a-f, D-555 (2), (3)): `implode(' ', [$this->first, 'von Neumann'])`, `$o->run(['Draft', ...$more])`, `['Issue', "sent {$n}"]` are allowed inline. Two narrow residuals remain: a plain-argument **data string containing `::`** as the second of two items is refused whatever the first item (`['a', 'x::y']`, the I1 residual), and an argument array with a spread, an interpolated item or a duplicate key is refused when one of its strings **is a registered alias or a name Composer can locate** — in any case (`'db'`, `'Date'`, `'Log'`, `'Event'`, `'Session'`, …). For these rare cases, build the array in a local variable first.
- **A Domain class cannot extend `IteratorIterator` or any of its allowed descendants** (`LimitIterator`, `FilterIterator`, `CachingIterator`, …; F10 (k)), nor call `X::__construct(…)` on one of them statically (F10 (k′)). Compose instead: hold an iterator and `new \LimitIterator(…)` it, or implement `\IteratorAggregate`.
- **No `parent|self|static::__construct(…)` and no `new parent|self|static(…)` in a trait, closure or arrow function** (F10 (k″) F1/F3), even to a harmless parent — accepted as fail closed. Write the call in a class method instead. In a value object, `array_map(fn ($v) => new self($v), $vs)` is refused; use `array_map(fn ($v) => self::of($v), $vs)` or `array_map(self::of(...), $vs)` (K″C-11, K″C-12).
- **No `->__construct(…)` and no `[…, '__construct']` anywhere in the Domain** (F10 (k″) F2/F4): a `$this->__construct()` "reset" idiom is refused (write a named method), and so is a data list such as `['__clone', '__construct']` (keep such a list out of the Domain, or build it without the literal at index 1).
- **The Architecture suite must run on PHP 8.5.x** (C1arR-6): L9's pinned set (113 hits) and K-P's S_k (12 classes) are generated on PHP 8.5.11; on another PHP version their "new"/"gone" assertions fail by design (a ratchet) until the sets are re-pinned in a reviewed change. The merge-gate CI runs PHP 8.3 against these pins: recorded as **PBDIGIT-452** (backlog, not authorised; plan §35.14.4). The F10 (k″) rows need no PHP 8.4 runtime — property hooks are parsed by php-parser as strings.
- Run tests in a worktree; restore `bootstrap/cache/services.php` after a suite that boots Laravel.

## Stated limits (plan §5.1a, §7 "untested by design")
- Names and callables **built at runtime outside the Domain** (concatenation, `class_alias` with computed strings, reflection on runtime strings) are invisible. In the Domain, F7 refuses computed calls **written as syntax** (`$f()`, `new $c`, `$o->$m()`, `call_user_func`, …) — **not every computed call**. The routes found by the independent review (C1aR-2, C1aR-3, C1aR2-1) and by the plan review (SPL `unserialize`; `IteratorIterator`'s class name for `new \IteratorIterator(…)`) are **closed by C-1a-r**, and the subclass routes to that class name (L-a) **by C-1a-f and C-1a-g** for the forms and positions stated below (see Key rules). **Limits remain limits:**
  - **untyped received objects (FC1-7):** a refused-class object received *untyped* (e.g. an untyped `$fb` that is a `Fiber`, then `->start()`) is not seen; only the typed form is refused;
  - **array literals only (C1aR2-1):** an array held in a variable or constant and passed later is not seen, **nor an array literal nested inside another** (`$o->run([[0 => 'x', 0 => 'X', 1 => 'm']])`, C1arR-5); running it still needs a callable position (C1aR-3) or a refused internal route;
  - **untyped callbacks (L9):** Reflection does not see callbacks or class names in untyped parameters;
  - **dispatch outside the Domain:** `[static::class, …]` and `$this` may dispatch to subclasses defined elsewhere; C-1b's Domain classes are `final`. Shared Domain classes are not walked for ancestry (A-6 governs Shared);
  - **L-a — CLOSED for the stated forms and positions** (C-1a-f: D-555 (1), D-556 (1); C-1a-g: D-557 (1), D-558 (1), D-559 (1); every row K-1 … K-36 and every control passes, `followup-g/`). The subclass routes to `IteratorIterator`'s class-name parameter are refused: `extends` of a member of S_k, named or anonymous (F10 (k)); a static `X::__construct(…)` to a member of S_k, named or through the declaring class (F10 (k′)); and, where the class is bound at runtime, **F1** `parent|self|static::__construct(…)` and **F3** `new parent|self|static(…)` in the four runtime-bound positions (closure, arrow function, trait method, trait property hook — the nearest function-like), **F2** `->__construct(…)` / `?->__construct(…)` in every Domain position, and **F4** a two-item array literal whose method part is the **literal** `'__construct'`, case-insensitive, after key normalisation (with the computed-key fail-closed case), in every Domain position. String callables `'X::__construct'` are refused **in callable positions** by C1aR-3; outside them a plain string is data. For F4, the first item must be a plain (not by-reference, not spread) item. The claim goes no further than these forms and positions; what is outside them is L-d, L-e, L-f and the stated limit below.
  - **L-a stated limit (§35.13.2):** a constructor call reached by other runtime means (for example reflection, already refused by F8) is out of scope.
  - **L-d (C-1a-g, §35.15.5, made precise in §35.16.6):** an F1/F3 form in an **attribute argument on a class-like, a property or a constant** (`#[A(new self())]` on a trait or class) has no enclosing function-like and is **not** refused; such attributes are evaluated only by reflection outside the Domain. Attributes on trait methods, parameters, closures or hooks lie inside their function-like (the stack is pushed on enter) and **are** refused. **Runtime-inert, not refused:** a PHP 8.5 constant-expression first-class callable such as `parent::__construct(...)` as a trait constant or property default fails at run time ("cannot be called statically").
  - **L-e (C-1a-g, §35.16.1):** F4 sees only a **literal** method part. A non-literal one outside callable positions is not seen — a class constant `self::M` holding `'__construct'`, a concatenation `'__con' . 'struct'`, a variable `$m`. In callable positions F10 (g) and F7 already refuse these.
  - **L-f (C-1a-g review C1agR-1; Principal ruling D-561):** F4 does not see an array whose first item is **by-reference or spread**: `[&$o, '__construct']`, or `[...[$o], '__construct']`. `callableItems()` does not read such items, so the array is skipped. At runtime these arrays are callable, so Domain code that *returns* one gives outside code a route to the constructor. In callable positions, F10 (g) and F7 already refuse these forms. Outside callable positions this is a **stated limit, not a closed route**. Writing it takes deliberate obfuscation; ordinary Domain code builds objects with `new X(…)` or a named factory.
  - **F10 (k″) residuals (accepted, D-557 … D-559):** a trait or closure cannot call any `parent|self|static::__construct(…)`, even to a harmless parent; `fn ($v) => new self($v)` is refused in closures (workaround `self::of($v)` / `self::of(...)`); F2 refuses a `$this->__construct()` "reset" idiom (write a named method); F4 also refuses data lists such as `['__clone', '__construct']`.
  - **L-b (C-1a-f):** a parent class **outside the Domain** is not walked for F10 (k) — e.g. an allowed Shared class that extends a member of S_k, then extended by a Domain class (A-6 governs Shared; the same position as R2412-6).
  - **L-c (C-1a-f):** I2's resolvability test does not see aliases made by `class_alias()` at run time in arbitrary code, nor autoloaders other than Composer's; `findFile()` sees only the loaders registered at scan time, and is case-sensitive like Composer (a classmap class loaded later under another spelling is a residual). `findFile()` never includes or autoloads, but it records a miss in the loader (`missingClasses`, and APCu if enabled) — accepted.
  - **I1 residual (C-1a-f):** a plain-argument data string containing `::` next to another item is refused (`['a', 'x::y']`, `[$this->label, 'A::B']`); rare — build the array in a local variable.
  - **Observation, no change:** F10 (j) still refuses `[$x, 'call']`-shaped data in plain arguments (D-554, Q-C1-14 (a)); outside C-1a-f.
- **Keyed callable arrays** (`[1 => 'm', 0 => 'X']`, `[false => 'X', true => 'm']`) are read in PHP's index order after PHP's key normalisation (C1aR-1, R2412-5); a constant-expression or other computed key next to a string item is refused (F7). A refused method name (`createFromFormat`, `fromCallable`, the F10 (j) names) is refused whatever the class part looks like (C1aR-5, R2412-4 (d)).
- **A PHP file outside `Domain/`, `Application/` and `Infrastructure/`** (including directly under `app/Contexts/Communication/`) is a rule-0 violation (fail closed; C1aR-4). Non-PHP files there (the README) get the text rules only.
- A namespaced function defined **outside Communication** and loaded after the bootstrap could shadow a global one at run time (F1 forbids such declarations inside Communication).
- Outside the Domain, `user` constants are allowed whatever their origin — constants carry no file (C1P22-6).
- Q-C1-11 (a) bans **naming** a date class, not **holding** a date object: `$x->modify()` on an untyped value is invisible (C-1b's D-20 narrows the route).
- PCRE classes such as `\w` or `[[:alpha:]]` without `/u` may follow `LC_CTYPE`; the guard does not parse patterns.
- Indirect execution through objects the Domain received (`jsonSerialize`, `__toString`, `Countable::count`, user iterators) belongs to those objects (FC1-7).
- It is a source-architecture guard, not a runtime security boundary.

## Process deviations of C-1a-r (permanent; D-555 (4), wording of plan §35.9)
- **P1:** "After the passing run of behaviour 5, a test literal with a `null` key was removed from an eval test; the output of the first passing run was not retained. The later passing run is the evidence."
- **P2:** "Behaviour 8 (L9) produced no RED against the working scan, because the earlier behaviours had already covered its hits. Its RED evidence is a run against a scratch copy of the base scan `8700caeff` (72 uncovered hits) and the planted fault F5. It is not claimed that all eight behaviours had an individual RED against the working implementation."

The historical record is not rewritten. C-1a-f's own deviations are in `docs/publicdigit/communication/evidence/2026-12-11-pbdigit446-c1a/followup/deviations.md`; C-1a-g's in `followup-g/deviations.md`.

**Traceability:** PBDIGIT-446 C-1a · plan `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md` Rev 2.4.11 §5, §6, §7, §10, §11 A1–A7, Appendices A/B · D-551 (Q-C1-10 (i), Q-C1-11 (a), Q-C1-12 (a), Q-C1-13 (b)) · D-552 (GO-1) · Q-C1-1 … Q-C1-6 · C0b2R-1 … C0b2R-6 · D-548 · ADR_20261210_1200 · D-210, D-354, D-331, D-408 · **C-1a-r:** plan Rev 2.4.14 §34, §34.8 (R2412-1 … 8), §34.9 (R2413-1 … 4) · D-553 (3) · D-554 (Q-C1-14 … Q-C1-18 (a)) · **C-1a-f:** plan Rev 2.4.16 §35 as amended by §35.12 (R2415-1 … 9) · D-555 (1)–(4) (C1arR-1 closed, I1 and I2 narrowed, P1/P2 permanent) · D-556 (Q-C1-19 (a) F10 (k′); GO for C-1a-f) · **C-1a-g:** C1afR-1 → D-557 (F10 (k″)) → plan review R2417-1 … 7 → D-558 (F1–F4, property hooks) → R2418-1 … 5 → D-559 (F2/F4 everywhere) → R2419-1 … 7 (plan Rev 2.4.20 §35.13 – §35.16) → D-560 (GO) · rows K-10 … K-36, K″C-1 … K″C-12, K″C-14 · faults FK-4, FK-5, FK-6a, FK-6b, FK-7 … FK-12, F0 · limits L-d, L-e, L-f (C1agR-1, D-561) · PBDIGIT-452.
