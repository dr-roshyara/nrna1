# RED-0 — the C-1a matrix through the CURRENT C-0 guard (plan §7 (0), C1P-3)
Script `red0.php` (scratch, not in the repository) loads the base `CommunicationBoundaryTest` (C-0's `forbiddenIn()` for every
file, `otherContextsIn()` for `.php` files outside `Infrastructure/` — the two tree rules of C-0) and runs every negative case
of the new matrix (`negatives`, `inventoryPositions`, `tableForms`) plus the sources of the §6 named tests through them.
Run before the scan existed (the scan class was the declaration-only stub), at e7eff1cae + uncommitted (stub, new test file,
two constants). Command: `php <scratch>/red0/red0.php <c1a-worktree>`; exit 0; output `red0-output.txt`.

Result: **583 matrix negatives: 380 caught by C-0, 203 escape C-0**; all **10** §6 extras escape (C0b2R-1 whitespace ×2,
C0b2R-2 comment and lower-case import, a non-existent namespace import, C0b2R-6 unqualified name in `App\Models` and the three
other legacy roots, an unparseable file). Escapes include N8, N22–N29, N31a/b, N32, N33 and every F-, CE- case (C-0 had no
function, constant, Domain-purity or file-predicate rules). N19–N21 are caught by C-0's text regexes (see `../deviations.md` 2).
One positive case is flagged by C-0: P4 (an alias of an allowlisted published class, C0b2R-4).
