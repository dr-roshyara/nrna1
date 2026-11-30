# PBDIGIT-433 S-5 Step 2 (and Step 1 minors S5S1-1 … S5S1-3): independent implementation review

- **Reviewer:** an independent agent session (not Session A; did not write the code under review)
- **Date:** 2026-11-30
- **Branch:** `organisation/s5-thin-import-coordinator` (worktree `../nrna1-s5`)
- **HEAD:** `73bfd6936` · **base:** `6e747db2e` · commits reviewed: `e55af2608` (S5S1-1 … S5S1-3), `71fccfad6` (Step 2), `73bfd6936` (guide 07)
- **Status of this document:** evidence and recommendation only. It accepts nothing; acceptance belongs to the Principal (EP-02, R-34).

## 1 Scope

The diff `6e747db2e..HEAD` (27 files): the Domain package, row rules and snapshot (`app/Contexts/Organisation/Domain/Import/*`), the Application port `PackageFingerprint`, its adapter `JcsPackageFingerprint`, the S5S1-1 … S5S1-3 changes in `Infrastructure/Import` (`FieldValues`, `PackageRowFields`, `SnapshotOutcomeFields`, `ImportFingerprints`, `Jcs/JcsString`, `Jcs/JcsObject`), the tests under `tests/Unit/Contexts/Organisation/Import/`, guide `developer_guide/organisation/07_s5_step2_package_snapshot_validation.md` and evidence 05 and 06 under `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/`.

Measured against plan Rev 2.1 (`docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md`) §5.0, §5.1, §6.1, §6.6, §8, §11, §11a, §13; decisions D-457 and D-458 and their rule sources (D-345, D-387, D-388, D-390, D-414, D-439); the Step 1 review (`docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-step1-independent-review.md`).

## 2 Sources and commands run

- Read every changed production file, test file, the guide, evidence 05 and 06, the Organisation value objects used (`MemberNumber`, `PersonName`, `ContactEmail`, `CalendarDate`) and `tests/Architecture/OrganisationCalendarConversionGuardTest.php`.
- `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/` → **OK (145 tests, 181 assertions)**.
- Same over `tests/Unit/Contexts/Organisation/` → **OK (307 tests, 645 assertions)**.
- Each `tests/Architecture/Organisation*Test.php` run on its own (11 files) → all OK (conversion guard: 17 tests). The full Architecture suite (evidence 06: 469 tests, 72 database errors, 0 failures) was **not** rerun; I do not confirm that figure.
- `sha256sum -c SHA256SUMS` in the evidence folder → all six files OK.
- A probe script in the session scratchpad (outside the repository, **without** `strict_types`) exercising the Domain classes and the adapter (results quoted below).
- Independent golden recomputation with `printf | sha256sum` and Python `hashlib` (§7).
- Three planted faults, each restored with `git checkout -- <file>` and followed by an empty `git status --short` (§6).
- `grep` for imports, `final`, `strict_types` (every Organisation PHP file declares it), personal paths, scope (no migration, route, composer or database file in the diff).

## 3 Executive summary

The Step 2 code is **correct against §5.0 and §5.1 in every case I tried** (about 40 probes: empty strings, whitespace numbers, leap years, year bounds, `+2020`, full-width digits, trailing newline, precedence between every pair of rules 1–6, own versus other record). Layering is clean (Domain imports only Organisation `Calendar` and `People`; all Domain classes are `final`/enum; the port imports Domain types only). The golden fp(P) and fp(V) reproduce independently. The S5S1-1 … S5S1-3 fixes are correct for the Infrastructure entry points, and the M1–M3 sensitivity claims are real (I re-planted M1 and it was caught).

The weaknesses are in the **tests' power to protect the rule order**, which is the essence of `organisation-import/v1`: moving rule 4 ahead of rule 2, or rules 5 and 6 ahead of rules 3 and 4, leaves all 145 tests green. Two smaller gaps: an unexpected `holdings` value fails **open** (row Importable), and two of the four fingerprinted `OutcomeKind` strings are pinned by no test. The S5S1-1 guarantee does not reach through the Domain path (a non-strict caller coerces at `PackageRow`), which is latent and belongs to Step 3's decoding.

**Verdict: ACCEPT WITH CHANGES** — 0 BLOCKER, 1 MAJOR, 4 MINOR, 2 NIT, 5 OBSERVATION. No stop condition (§11) fired.

## 4 Rule-by-rule conformance matrix

Code lines refer to `app/Contexts/Organisation/Domain/Import/` at `73bfd6936`; tests to `tests/Unit/Contexts/Organisation/Import/`.

| Rule (plan) | Code | Test | Source | Conforms |
|---|---|---|---|---|
| §5.0 package id `^[A-Za-z0-9._-]{1,64}$` | `RegisterPackage.php:16,25` (`/D`: trailing newline refused, probed) | `RegisterValidationTest` refusedPackages: empty, 65, slash | plan §5.0, S5V-12 | Yes |
| §5.0 reference date a calendar date | `RegisterPackage.php:28` via `IsoDate` | not ISO; 2026-02-30 | D-398 TD-2 | Yes (`0000-01-01` refused, `9999-12-31` accepted, probed) |
| §5.0 non-empty rows, submitted order | `:31`, `:45` `array_values` (named variadic keys normalised, probed) | no rows; keeps order | plan §5.0 | Yes |
| §5.0 row id format, unique | `:36-42` (NUL-prefixed keys) | space, 65, duplicate | plan §5.0 | Yes (`1` and `01` distinct, probed) |
| §5.0 closed schema, types string/null | not in Domain (typed constructor) | — | plan §5.0, §6.3 | Deferred to Step 3 decoding; see S5S2-4 |
| §5.0 immutability (D-388) | `final readonly`, private `rows`, `PackageRow` readonly | — | D-388 | Yes (returned array is a copy, probed) |
| 1 no start → Refused `start-date-unavailable` | `RegisterValidation.php:61-63` (also `''`) | "1 start missing" | D-345 | Yes; `''` reading untraced, S5S2-5 |
| 1 start not ISO/calendar → `invalid-shape:startDate` | `:64-67` | not ISO, 2021-02-29, period "2020" | D-388 | Yes |
| 1 term end present, invalid → `invalid-shape:termEnd` | `:68-71` | 2027-13-01 | D-388 | Yes (`''` → invalid-shape, untested) |
| 1 name invalid → `invalid-shape:name`; blank = absent | `:72-74` | name over 200; `'   '`; null | D-388, Q-S5-5 | Yes |
| 1 contact present, invalid → `invalid-shape:contactEmail` | `:75-77` | not-an-address | Q-S5-8 (a) | Yes (`''` → invalid-shape, untested) |
| 2 number null/empty → Held `member-number-missing`; invalid → `member-number-invalid` | `:80-86`, `validNumber` `:112-119` | null, `''`, `"M 0001"` | D-414 (i), D-446 | Yes (whitespace-only and `' M-1'` → invalid, probed; `MemberNumber` does not normalise, so no trim-duplicate case exists) |
| 3 same valid number on ≥2 rows → every row Held `member-number-duplicated` | counts `:38-44`, check `:89-91` | `test_3_…` | D-388 | Yes (counts over valid numbers only, as written; includes rows Refused by rule 1, S5S2-9) |
| 4 start after reference → Refused `start-after-reference-date` | `:94-96` (equal date passes) | after; equal | D-439 T-3 | Yes; precedence untested, S5S2-1 |
| 5 term end ≤ start → Held `contradictory-term` | `:99-101` | equal; before | Q-S5-11 (a), D-388 | Yes; precedence untested, S5S2-1 |
| 6 held by another record → Held `number-already-held` | `:104-106` | `test_6_…` | Q-S5-9 (b), D-392 | Yes for the enum; fails open on other values, S5S2-2 |
| 7 own record → continue | implicit at `:104` | `test_7_…` (both 8 and 9 paths) | own-record recognition | Yes |
| 8 no term → `importable-projected-lapsed` | `:109` | "8 no term" | D-388, D-390 | Yes |
| 9 otherwise → `importable` | `:109` | "9 importable" | D-388 | Yes |
| already-ended term → Importable as given | no special rule | 2020-01-15…2021-01-15 | D-388, D-390, S5V-12 | Yes (term end = reference date also Importable, probed) |
| outcomes in row order | `:47-49` | `test_outcomes_are_one_per_row_in_row_order` | S5V-12 | Yes |
| version `organisation-import/v1` | `:29`; fixed in `ValidationSnapshot.php:42` | asserted | plan §5.1 | Yes |
| §6.1 V names P, fp(P), version; one outcome per row in order | `ValidationSnapshot.php:28-43` | missing, reordered, foreign row; id and fp format | D-387, plan §6.1 | Yes for rows; fp checked for format only, S5S2-8 |
| §6.1 importable set = Importable + projected lapsed | `ValidationSnapshot.php:52-56`, `OutcomeKind::isImportable` | `test_the_importable_set_…` | D-387 | Yes |
| §6.6 port Domain-only; adapter field by field | `PackageFingerprint.php`; `JcsPackageFingerprint.php:19-32` | golden fp(P)/fp(V); import-scan test | §6.6, S5S1-7 | Yes (all six row fields, five V fields, three outcome fields mapped; nothing added) |

Precedence probes (all agree with the plan's order): term end < start with start > reference → Refused `start-after-reference-date` (4 before 5); missing or invalid number with start > reference → Held (2 before 4); duplicate with start > reference → Held duplicated (3 before 4); contradictory term with number held elsewhere → `contradictory-term` (5 before 6); start > reference with number held elsewhere → Refused (4 before 6).

## 5 Findings register

| ID | Severity | Evidence | Problem | Consequence | Fix | Principal decision |
|---|---|---|---|---|---|---|
| S5S2-1 | **MAJOR** | Planted F1 (rule 4 inserted before rule 2) → `OK (145 tests, 181 assertions)`. Planted F2 (rules 5 and 6 inserted before rule 3) → `OK (145 tests, 181 assertions)`. The only precedence test is "1 shape wins over a missing number". | The order 2 → 3 → 4 → 5 → 6 ("the first rule that applies decides", which defines `organisation-import/v1`) is not pinned. Each rule is tested only in isolation. | A reordering would silently change Held into Refused (or the reverse) and the reason codes, which are fingerprinted into V and attested (D-387). Guide 07 states "rule order matters", but no test enforces it beyond rule 1. | Add one precedence case per adjacent pair, each a row that triggers both rules: 2 vs 4 (no number, start > reference → Held missing); 3 vs 4 (duplicate, start > reference → Held duplicated); 4 vs 5 (term end < start, start > reference → Refused); 5 vs 6 (contradictory, held elsewhere → contradictory-term); 3 vs 6 (duplicate, held elsewhere → duplicated). Re-plant F1/F2 as evidence. | No |
| S5S2-2 | MINOR | `RegisterValidation.php:104`: `($holdings[$number] ?? null) === NumberHolding::OtherRecord`. Probe: `['M-1' => 'other']` and `['M-1' => null]` → `importable-projected-lapsed`. | Only the exact `OtherRecord` case holds; any other present value (a wrong type from a future Application bug) is treated as "nobody holds it". The array type is a docblock only. | Fail-open on the one rule that guards D-392 / Q-S5-9 (b) against reusing a record; contrary to D-457's fail-closed exception policy. | Either refuse a holdings map whose values are not `NumberHolding` (throw), or hold when an entry is present and is not `OwnRecord`. Add a test. | No |
| S5S2-3 | MINOR | `grep` of the Import tests: no assertion on `OutcomeKind::Refused->value` or `ImportableProjectedLapsed->value`; golden V has only `importable` and `held`. | Two of the four fingerprinted strings are unpinned. `OutcomeKind.php` says "never rename them". | A rename of `'refused'` or `'importable-projected-lapsed'` passes every test and changes fp(V) for every later snapshot. | One test asserting all four `->value` strings (and the case count). | No |
| S5S2-4 | MINOR | Probe without `strict_types`: `new PackageRow('r1', 1, …)->memberNumber` → `'1'`; `RegisterPackage::submit(7, …)->id` → `7` coerced; `fp(PackageRow(…, 1, …)) === fp(PackageRow(…, '1', …))` → `true`; `PackageRow(…, name: true)` → `'1'`. | S5S1-1 is fixed for the Infrastructure entry points (`JcsString::of`, `PackageRowFields`, `SnapshotOutcomeFields`, `ImportFingerprints`), but the production path is Domain → adapter, and the Domain constructors (`PackageRow`, `RegisterPackage::submit`, `RowOutcome::of`, `ValidationSnapshot::of`) coerce for a non-strict caller before the adapter sees the value. | Latent: every Organisation file declares `strict_types`. §5.0 "no numbers or booleans" is not enforced by `RegisterPackage`; it now depends on Step 3's decoder. | In Step 3, decode JSON in Infrastructure with explicit `is_string`/`null` checks and a test that a JSON number or boolean refuses the package (§5.0). Optionally state the strict-types premise in `PackageRow`'s docblock and guide 07. Domain need not take `mixed`. | No |
| S5S2-5 | MINOR | Probe: `startDate ''` → `start-date-unavailable`; `termEnd ''` → `invalid-shape:termEnd`; `contactEmail ''` → `invalid-shape:contactEmail`; `memberNumber ''` → `member-number-missing` (plan says "null, empty"); `name ''` → absent (Q-S5-5). | Plan §5.1 says "`startDate` missing or null" for `start-date-unavailable`; treating `''` as missing is a reading, not stated. The other empty-string outcomes follow the plan's wording but are untested. | Reason codes are fingerprinted and frozen by the version; an untraced choice becomes part of v1. Low impact (both readings Refuse). | Record the empty-string reading per field in guide 07 (and the plan's progress), and add the three untested cases (`startDate ''`, `termEnd ''`, `contactEmail ''`). | No (the Principal may confirm the reading if desired) |
| S5S2-6 | NIT | `RowOutcome::of` accepts any kind/reason pair. Probe: `ValidationSnapshot::of(…, [RowOutcome::of('r1', Importable, 'nonsense')])` accepted. | No invariant "reason is null if and only if the outcome is importable". | A rehydrated or hand-built V can carry an inconsistent outcome that is then fingerprinted. | Enforce the invariant in `RowOutcome::of` (or when Step 3 rehydrates V). | No |
| S5S2-7 | NIT | `RegisterValidation.php:55` uses a fully qualified `\App\…\CalendarDate` in the signature; `:94` `$reference !== null` guards a case that cannot occur (the package already validated the date), and if it did, rule 4 would be skipped silently. | Style; a fail-open branch in principle. | None today. | Import `CalendarDate`; make a null reference an exception rather than a skip. | No |
| S5S2-8 | OBSERVATION | `ValidationSnapshot.php:33`: the package fingerprint is checked for format only. Probe: a V built for package `p` with fp(`q`) is accepted. It also accepts any outcomes that cover the rows (e.g. all Importable). | By design: Domain cannot compute the fingerprint (Infrastructure), and V must be rehydratable from storage. `packageId` is taken from the package object, so V always names the package it was built with. | The binding fp(P) = recompute(P) and "outcomes = validate(P)" must be enforced by Step 3 (submission computes fp through the port and never accepts a caller's) and by execution (§6.1 step 2 recompute; per-row re-validation; plan §8 "a V naming another P is refused"). | Carry into Step 3 / Step 5 tests. | No |
| S5S2-9 | OBSERVATION | Probe "dup with refused row": r1 (M-1, no start) → Refused; r2 (M-1, valid) → Held duplicated. | Rule 3 counts a valid number on every row of P, including rows Refused by rule 1. This is the plan's literal wording ("two or more rows of P") and is conservative. Untested. | None wrong; a reader may expect otherwise. | Add a one-line note and a test to pin the reading. | No |
| S5S2-10 | OBSERVATION | Probe: name `"\xC3\x28"` → validation Importable; `JcsPackageFingerprint::package` → `JcsRefused`. Name of only U+00A0 → present and valid (PHP `trim` is ASCII-only, as in S-3 `PersonName`). | Invalid UTF-8 passes the Domain rules and fails only at fingerprinting, with an Infrastructure exception. A JSON decoder cannot produce it, so it is unreachable through the planned path. | None if Step 3 decodes strictly. | Step 3: refuse invalid UTF-8 at decoding (package-level), before validation. | No |
| S5S2-11 | OBSERVATION | `tests/Architecture/OrganisationCalendarConversionGuardTest.php:66-75` strips `T_COMMENT`/`T_DOC_COMMENT` only, so string literals are scanned; the pattern `(?<![\w$>:])(?<!function )(?:gm)?date\s*\(` matches the text `date (` inside a message. Evidence 06's claim is accurate. The guard passes now (17 tests OK). A grep of the Step 2 files finds `date (` only in comments. | The rewording is the right local response: the guard is accepted (S-6e, D-453/D-454) and must not change without its own authority, and its sibling `Etc/GMT` check relies on scanning string literals, so stripping strings globally would weaken it. | Further false positives are possible in any Organisation message text. | If the Principal wants it, a backlog item to strip `T_CONSTANT_ENCAPSED_STRING` for the conversion pattern only (with a self-test sample). Not part of this story. | No |
| S5S2-12 | OBSERVATION | Plan §13 step 2 reads "Domain: P, V, §5 rules, run states, intents"; D-458 authorised Step 2 as "the Domain package, snapshot and row-outcome rules … and the Application fingerprint port". | Run states and write-ahead intents (D-457 Q-S5-6, scope reading) are not built and are not yet assigned to a later step in the plan's text. | Risk of being lost between steps. | Record in the plan's progress which step builds run states and intents. | No |

**Step 1 minors (S5S1-1 … S5S1-3):** correct and complete for their stated entry points. `JcsString::of(mixed)` checks `is_string`; `PackageRowFields`/`SnapshotOutcomeFields` check each field through `FieldValues`; `ImportFingerprints::package/snapshot` scalars are checked by `JcsString::of`; the private `nullable(?string)` only receives DTO fields already checked. `JcsObject::of` refuses non-list, keyed and wrong-length members and non-string names (tests: five malformed cases). The non-strict caller file (`Support/NonStrictJcsCaller.php`) genuinely lacks `strict_types`, so the tests are meaningful. The remaining coercion path is the Domain one (S5S2-4). M1–M3: M1 re-planted by me (`JSON_THROW_ON_ERROR` removed) → `test_serialisation_alone_refuses_invalid_utf8_that_bypassed_construction` failed (the strict return type turns `false` into a `TypeError`, not `JcsRefused`); M2 and M3 are caught by reasoning (the construction-alone test calls `JcsString::of` without serialising; the escaped-name test asserts the exact bytes `{"a\"b":"1","a\\b":"2"}`). The sensitivity claims are real.

## 6 Test and fault-sensitivity assessment

| Fault | Planted by | Result |
|---|---|---|
| F1: rule 4 moved before rule 2 | this review | **survived** (145 OK) → S5S2-1 |
| F2: rules 5 and 6 moved before rule 3 | this review | **survived** (145 OK) → S5S2-1 |
| M1: `JSON_THROW_ON_ERROR` removed | this review (re-plant) | caught (1 failure) |
| OwnRecord treated as OtherRecord | reasoning | caught by `test_7_…` |
| `isImportable` includes Held | reasoning; evidence D3 | caught by the importable-set test (r-3 Held) |
| `''` name treated as invalid / trim dropped | reasoning | caught (`'   '` case reaches `PersonName`, which refuses) |
| a reason-code typo | reasoning | caught: every one of the 11 reason codes is asserted exactly |
| duplicates counted over invalid numbers | reasoning | equivalent mutant: an invalid number returns at rule 2 before rule 3 is read, so outcomes cannot change |
| renaming `refused` / `importable-projected-lapsed` | reasoning | **would survive** → S5S2-3 |
| holdings value of the wrong type | probe | fails open → S5S2-2 |
| Session A's D1–D4 | evidence 06 | consistent with the tests I read; not re-planted |

After each planted fault: `git checkout -- <file>`, then `git status --short` printed nothing.

Coverage of the §8 unit list for §5.0/§5.1: one test per rule is present; boundaries covered (start = reference, term end = start, already-ended term, leap day invalid). Missing: precedence (S5S2-1), empty-string cases (S5S2-5), rule 3 across a refused row (S5S2-9), leap-day valid case (2024-02-29 Importable — probed only). "Closed schema and extra keys" belongs to Step 3 decoding.

## 7 Independent recomputation

I wrote the canonical bytes by hand (keys sorted by byte: `contactEmail, memberNumber, name, row, startDate, termEnd`; V keys `outcomes, package, packageFingerprint, snapshot, validationVersion`; outcome keys `outcome, reason, row`; r-002 has no number, so `held` / `member-number-missing`):

```
P = {"package":"synthetic-pilot-2026-11","referenceDate":"2026-11-01","rows":[{"contactEmail":"ada@synthetic-pilot.test","memberNumber":"M-0001","name":"Ada Example","row":"r-001","startDate":"2020-01-15","termEnd":"2027-01-14"},{"contactEmail":null,"memberNumber":null,"name":null,"row":"r-002","startDate":"2021-06-01","termEnd":null}]}
```

- `printf '%s' "$P" | sha256sum` → `15a3eb6568c97e2fd2c5d3b8651477dd0a9a4b2a7fd4e52264a2b56baa9d292c` = `GOLDEN_FP_P`. Python `json.dumps(sort_keys=True, separators=(",",":"), ensure_ascii=False)` + `hashlib.sha256` gives the same.
- V with that fp, `snap-001`, outcomes `importable/null` and `held/member-number-missing`, version `organisation-import/v1` → `a3b65f55a43faa8d8911490c0abe5e17a7ff2d3e872d7f5482a842df0b52a035` = `GOLDEN_FP_V`.

The golden values are therefore reproduced independently, and the Domain → port → adapter path is shown to produce them (tests pass).

## 8 Verdict

**ACCEPT WITH CHANGES.**

- **Mandatory before Step 3 builds on Step 2 (small, test-first, no plan change):** S5S2-1 (precedence tests, with F1/F2 re-planted as evidence), S5S2-2 (holdings fail closed), S5S2-3 (pin all four `OutcomeKind` strings).
- **Recommended:** S5S2-5 (record and test the empty-string reading), S5S2-4 and S5S2-10 (Step 3 decoder: refuse numbers, booleans and invalid UTF-8 at package level, with tests), S5S2-12 (assign run states and intents to a step in the plan).
- **Optional:** S5S2-6, S5S2-7, S5S2-9, S5S2-11 (a backlog item, if wanted).
- **Carry forward:** S5S2-8 (Step 3/5 must compute and recompute fp(P) through the port and reject a V of another P).

No BLOCKER; no §11 stop condition fired; no production change in another context; synthetic `.test` data only; no persistence, migration, lock, execution or S-3/S-4 call was added; no personal path appears in the diff. Guide 07 and evidence 05/06 are accurate in everything I could check (test counts 145/181 and 307/645 reproduced; checksums valid); the RED counts and the full Architecture figure are Session A's and were not re-run. **Step 3 can build on Step 2 once the three mandatory items are fixed;** no Principal decision is required by this review (the Principal may confirm the empty-string reading of S5S2-5).

## 9 What I modified and ran

- **Modified:** only this file. Three temporary planted faults (F1, F2 in `RegisterValidation.php`; M1 in `Jcs/Jcs.php`) were each restored with `git checkout -- <file>`; `git status --short` was empty afterwards. No commit, no branch change, no database, no `.env`.
- **Ran:** the commands listed in §2 and §6; the probe script lives in the session scratchpad, outside the repository.
