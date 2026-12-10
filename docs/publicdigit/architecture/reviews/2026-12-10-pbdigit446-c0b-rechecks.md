# PBDIGIT-446 C-0b: the two re-checks (summary record)

## Re-check 1 of `626f64b77`: VERIFIED WITH OBSERVATIONS
- C0R-2 … C0R-5, C0R-7 … C0R-9 answered; **C0R-1 and C0R-6 partly**: C0bR-1 (medium) grouped, aliased and namespace imports of `App\Models|Services|Jobs` passed; C0bR-2 (medium) a grouping nested below another context passed; C0bR-3 (low) case-sensitive rules; C0bR-4 (low) `newsletter_\w+` / `membership_\w+` would flag Communication's own columns; C0bR-5 stray docblock; C0bR-6 no action.
- **Completed in the same fix-up** (`21876577d`), because the Principal's GO was "all 9, then close".

## Re-check 2 of `21876577d`: VERIFIED WITH OBSERVATIONS — nothing blocks closing C-0
- C0bR-1 … C0bR-5 answered for the probed shapes; counts verified (73 tests, 67 planted, RED 15 failures, Architecture 631 / 72 baseline).
- **Open (carried into C-1's RED by D-549):**
  - **C0b2R-1 (medium):** whitespace around the group separator (`use App\Contexts \{Membership\…};`, `use App\Models \{User};`) escapes every rule — valid PHP.
  - **C0b2R-2 (low):** a comment inside the `use` (`use /* x */ App\Models;`); a lower-case deeper namespace (`use App\Http\controllers;`) — `is_dir` is case-sensitive.
  - **C0b2R-3 (low):** the folder check depends on which folders exist and on the file system's case rules — fails closed; to be stated in the guide.
  - **C0b2R-4 (info):** aliases of published classes are blocked; the guide's sentence on Shared aliases does not match the behaviour.
  - **C0b2R-5 (info):** `preg_match() === 1` treats a PCRE error as "no match" (should fail closed); quadratic cost only on pathological input.
  - **C0b2R-6 (info, no action in C-0):** names built by concatenation, unqualified names inside `namespace App\Models;`, and membership-linked classes in other roots (`App\Traits`, `App\Observers`, `App\Console\Commands`).
- **The lasting fix** (the Principal, D-549): resolve names with PHP's tokenizer (`token_get_all`) and apply the bans to resolved names, instead of matching import text; first in C-1, before its first PHP file.
