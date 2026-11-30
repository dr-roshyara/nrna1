# S-5 Step 1 — independent implementation review (PBDIGIT-433)

- **Reviewer:** independent agent session (did not write the code; author "Session A")
- **Date:** 2026-11-30
- **Branch:** `organisation/s5-thin-import-coordinator` (worktree `nrna1-s5`)
- **HEAD:** 6e747db2e · **Base:** 331270ee6 · commits 40b9760ce (JCS), 955e87b69 (fingerprints), d6ffd1d79 (identifiers), 6e747db2e (guide, evidence)
- **Authority:** this is a review that supplies evidence and a recommendation. It does not accept the work. Acceptance belongs to the Principal (EP-02, R-34).

## 1 Scope

Reviewed `git diff 331270ee6..HEAD` (21 files, +1049/−1):
- `app/Contexts/Organisation/Infrastructure/Import/Jcs/{Jcs,JcsNode,JcsNull,JcsObject,JcsArray,JcsString,JcsRefused}.php`
- `app/Contexts/Organisation/Infrastructure/Import/{ImportFingerprints,PackageRowFields,SnapshotOutcomeFields}.php`
- `app/Contexts/Organisation/Application/Import/ImportIdentifiers.php`
- `tests/Unit/Contexts/Organisation/Import/{JcsTest,ImportFingerprintsTest,ImportIdentifiersTest}.php`
- `developer_guide/organisation/06_s5_step1_jcs_fingerprints_identifiers.md`, `00_index.md`
- `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/01..04`, `SHA256SUMS`

Measured against the approved plan `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` (Rev 2.1) §5.0, §6.1, §6.3, §6.7, §11, §11a (caveat B), D-457 / D-398 TD-1, and the Principal's Step 1 instruction.

## 2 Sources and commands run (all run by me unless marked "evidence says")

| # | Command / action | Result observed |
|---|---|---|
| 1 | `git log`, `git diff --stat 331270ee6..HEAD`; `git diff --stat … -- composer.json composer.lock database routes` | 4 commits, 21 files; **no** composer, database or routes change |
| 2 | Read all implementation files, all three test files, the plan sections, guide, evidence | — |
| 3 | `php -v` | PHP 8.5.11 |
| 4 | `php -r` probe: `json_encode` with the exact flags for every U+0000–U+001F, DEL, `/`, `"`, `\`, U+2028, U+2029, U+1F600, U+FEFF, U+0080, U+FFFF; flags without `JSON_UNESCAPED_LINE_TERMINATORS`; invalid UTF-8 | Exactly ECMAScript/RFC 8785 form: `\b \t \n \f \r`, others `\u00xx` lower-case; everything else literal; without LINE_TERMINATORS U+2028 becomes ` `; CESU surrogate and > U+10FFFF throw; `mb_check_encoding` rejects CESU, > U+10FFFF, overlong |
| 5 | Python (`python3 -I`): `json.dumps(sort_keys=True, separators=(',',':'), ensure_ascii=False)` + `hashlib.sha256`; `printf '%s' … \| sha256sum`; `uuid.uuid5` | All golden values match (§7) |
| 6 | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation/Import/` | **OK (90 tests, 113 assertions)** |
| 7 | Same, `tests/Unit/Contexts/Organisation/` | **OK (252 tests, 577 assertions)** |
| 8 | Probe script (scratchpad, outside the repository, **no** `strict_types`) exercising the typed tree | see S5S1-1, -2, -3, -4 |
| 9 | `sha256sum -c SHA256SUMS` in the evidence folder | all four OK |
| 10 | `grep` for personal paths/user names in evidence and guide | none |
| 11 | RFC 8785 text fetched (rfc-editor.org, via a web-fetch sub-agent) for §3.2.2.2 and §3.2.3 | confirms the escaping rule (lower-case `\uhhhh`) and the §3.2.3 example object (see §6) |
| — | Architecture suite (469 tests, 72 DB-connection errors, 0 failures) | **evidence says** (04); **not run by me** (needs PostgreSQL) |

No fault was planted; fault sensitivity in §6 is by reasoning plus probes. Worktree `git status --short` was clean at the start and I made no change in it.

## 3 Executive summary

Step 1 is a small, correct, well-scoped piece of work. The restricted RFC 8785 serialiser emits exactly the RFC's string escaping for every input I probed, sorts ASCII names in byte order (= UTF-16 order), and works on a typed tree that cannot be confused with PHP arrays. The fingerprint and identifier contracts match plan §5.0/§6.1/§6.7 field for field, and **every golden value recomputed independently matches the committed literals** (fp(P), fp(V), four UUIDs, two boundary UUIDs). Tests pass as stated. No stop condition fired. Findings are MINOR or lower: the "numbers/booleans refused" guarantee relies on `strict_types` in the caller; member names that may legally contain `"` or `\` have no vector; malformed member tuples fail with a PHP warning instead of `JcsRefused`; and a few tests are weaker than their names suggest. **No BLOCKER, no MAJOR.**

## 4 Conformance matrix

| Plan item | Implemented? | Where |
|---|---|---|
| §6.3 typed tree, no PHP associative arrays | Yes | `Jcs/JcsObject.php:15-45` (ordered pair list), `JcsArray.php:16-27`, `JcsString.php`, `JcsNull.php` |
| §6.3 members sorted by key, byte order = UTF-16 for ASCII | Yes | `JcsObject.php:41` (`strcmp`) |
| §6.3 non-ASCII key refused | Yes (also control, empty) | `JcsObject.php:29` (`/^[\x20-\x7E]+$/D`) |
| §6.3 duplicate keys refused | Yes | `JcsObject.php:35-38` |
| §6.3 arrays keep order, no whitespace | Yes | `Jcs.php:28-32` |
| §6.3 exact `json_encode` flags, never `JSON_INVALID_UTF8_SUBSTITUTE` | Yes | `Jcs.php:21,37-44` |
| §6.3 invalid UTF-8 refused | Yes, twice (construction + encode) | `JcsString.php:16`, `Jcs.php:41-43` |
| §6.3 numbers/booleans refused | Yes by type, **only for strict-types callers** (S5S1-1) | `JcsString.php:14`, no number/bool node |
| §6.3 no Unicode normalisation | Yes | none performed |
| §6.3 vectors: ASCII ordering `Z,_,a,b` | Yes | `JcsTest.php:40-45` |
| §6.3 vectors: §3.2.3 object refused | Yes; content confirmed against RFC text | `JcsTest.php:131-139` |
| §6.3 vectors: every U+0000–U+001F | Yes | `JcsTest.php:84-96` |
| §6.3 vectors: U+2028/2029, `/`, DEL, astral | Yes | `JcsTest.php:101-110` |
| §6.3 vectors: `{"0":"x"}` object; `{}` ≠ `[]` | Yes | `JcsTest.php:54-65` |
| §6.3 golden fp(P), fp(V) | Yes | `ImportFingerprintsTest.php:26-29,45-61` |
| §6.3 claim scoped to "this subset" | Yes | `Jcs.php:8-10`, guide, evidence 04 |
| §5.0 P closed schema, every key present, null kept | Yes | `ImportFingerprints.php:28-42`, `PackageRowFields.php` |
| §6.1 V schema, `reason` always present | Yes | `ImportFingerprints.php:44-58`, `SnapshotOutcomeFields.php` |
| §6.1 V names fp(P) | Yes | `ImportFingerprints.php:50`; test `ImportFingerprintsTest.php:108` |
| §6.1 fp = `sha256:` + 64 lower hex | Yes | `ImportFingerprints.php:60-63`; regex `ImportFingerprintsTest.php:74` |
| rows/outcomes in row order | Yes | `array_values(array_map…)`, test "row order" |
| §6.7 fixed versioned namespace | Yes | `ImportIdentifiers.php:24` |
| §6.7 O lower-case | Yes (UUID form **not** checked, S5S1-5) | `ImportIdentifiers.php:38` |
| §6.7 name encoding, length prefix | Yes | `ImportIdentifiers.php:67` |
| §6.7 labels person-key/member/fact/s4-key | Yes | `ImportIdentifiers.php:42-63` |
| §6.7 keys `s5:`+uuid, fixed length ≤ 128 | Yes (39) | `ImportIdentifiers.php:44,62` |
| §5.0 package/row id format `^[A-Za-z0-9._-]{1,64}$` | Yes (in identifiers) | `ImportIdentifiers.php:26,34` |
| §6.7 Application or Infrastructure, never Domain; ramsey/uuid | Yes | `Application/Import/ImportIdentifiers.php` (precedent `Application/Published/RootUnitIdentity.php`) |
| Step 1 only (no persistence/migration/coordinator/guards) | Yes | diff stat |

## 5 Findings register

| ID | Severity | Evidence | Problem | Consequence | Fix | Principal decision |
|---|---|---|---|---|---|---|
| S5S1-1 | MINOR | Probe (no `strict_types`): `Jcs::serialise(JcsString::of(1))` → `"1"`; `of(true)` → `"1"`; `of(1.5)` → `"1.5"`; `new PackageRowFields(1, 2, …)` fingerprints as `"row":"1","memberNumber":"2"`. `JcsTest.php:150-160` passes only because the test file declares `strict_types`. | "Numbers and booleans are refused" (§6.3, Principal instruction) holds only for strict-types callers; a coercive caller silently stringifies. | Latent: every Organisation file declares `strict_types` (I checked: `grep -L strict_types app/Contexts/Organisation` is empty), and Step 2 builds from Domain strings. A future non-strict caller would fingerprint `1` and `"1"` identically instead of refusing. | Either take `mixed` and check `is_string` explicitly in `JcsString::of` (and the field DTOs), or state the strict-types premise in the class doc and guide. | No |
| S5S1-2 | MINOR | The key restriction admits `"` and `\` in names; probe shows they are escaped and sorted on raw bytes correctly (`{"A":…,"a b":…,"a\"b":…,"a\\b":…,"~":…}`), but no vector covers it. | A regression that wrote names as `'"' . $name . '"'` without escaping would pass every test. | None today (schema keys never contain them); a guard for future edits. | Add one vector with names containing `"`, `\` and space. | No |
| S5S1-3 | MINOR | Probe with an error handler that throws: `JcsObject::of([['a']])` → `ErrorException: Undefined array key 1`; `[['name'=>…,'node'=>…]]` → `Undefined array key 0`; `['ab']` → PHP warning, then `JcsRefused`. | A malformed member tuple is not refused as `JcsRefused`; it raises a PHP warning (under Laravel, an `ErrorException`). | Only a programming error can reach it; the failure type differs from the "refused, never coerced" contract. | Check `is_array($member) && array_is_list($member) && count($member) === 2` before destructuring. | No |
| S5S1-4 | NIT | Invalid UTF-8 is refused twice (`JcsString.php:16`, `Jcs.php:41-43`). The refusal tests call `Jcs::serialise($build())`, so removing either layer alone still passes. Probe: an `unserialize`d `JcsString` holding `\xC3\x28` bypasses the constructor but is still refused by the second layer. | The construction-time refusal is not pinned separately. | Defence in depth works today; a test does not protect each layer. | Add a test that `JcsString::of("\xC3\x28")` throws without serialising. | No |
| S5S1-5 | OBSERVATION | `TenantId` only checks non-empty; `ImportIdentifiers::for` does not check that O is a UUID (plan §6.7: "the lower-case UUID string"). | The name stays injective anyway: package and row exclude `/`, so the name parses uniquely from the right. For the same reason `test_the_length_prefix_keeps_package_and_row_boundaries_unambiguous` would also pass without the prefix; it shows distinctness, not that the prefix is needed. | None found. | Optional: assert O is a UUID; reword the test comment. | No |
| S5S1-6 | NIT | `ImportIdentifiersTest.php:194-200` asserts `strlen === 39` but never passes the key to `RecordingKey::fromString` (same context; `^[\x21-\x7E]{1,128}$`). Membership's `IdempotencyKey` only needs non-empty (column `text`). | The test checks length, not whether S-3 accepts the key. | None: `s5:` + UUID is within `\x21-\x7E`. | Optional: construct `RecordingKey::fromString($ids->personRecordingKey())` in the test. | No |
| S5S1-7 | OBSERVATION | `PackageRowFields`/`SnapshotOutcomeFields` live in Infrastructure; the builders do not validate §5.0 formats. | Validation belongs to submission (Step 2/3); the plan's Application port `PackageFingerprint` must not name these Infrastructure DTOs. | Step 2 caution only. | Keep the mapping inside the `JcsPackageFingerprint` adapter (plan §6.6). | No |
| S5S1-8 | OBSERVATION | Evidence 01 asks the reviewer to confirm the §3.2.3 vector. | The RFC text I obtained lists names €, `\r`, U+FB33, `1`, U+1F600, `\u0080`, ö with the same values as `JcsTest.php:131-139`; expected order `\r`, `1`, U+0080, ö, €, U+1F600, U+FB33. Confidence high: it matches what I recall of the RFC. The quotes came through a fetch sub-agent, not a byte-for-byte comparison. The object is refused at its first key (€), so it tests refusal, not sorting. | None. | Optional: add the order above as a comment. | No |

**Counts:** BLOCKER 0 · MAJOR 0 · MINOR 3 · NIT 2 · OBSERVATION 3.

## 6 Test and fault-sensitivity assessment

**Independence.** The expected values are not produced by the implementation. Control-character expectations come from a `sprintf('\u%04x')` table plus the five short forms. The other string vectors are literals. The goldens match independent Python/coreutils computations (§7). The RFC escaping rule, confirmed from the RFC text (§3.2.2.2: "lowercase hexadecimal Unicode notation (\uhhhh)" for U+0000–U+001F except \b \t \n \f \r; `\\` and `\"`; everything else "as is"), matches the test table exactly.

**Coverage against the §6.3 vector list:** complete (ordering, §3.2.3 refusal, all 32 control characters, U+2028/2029, `/`, DEL, astral, `{"0":…}`, `{}`≠`[]`, golden fp(P)/fp(V)). Gaps: S5S1-2 (escaped names), S5S1-4 (layered refusal).

**Planted faults J1–J3, F1–F2, U1–U2 (evidence 01–03).** These are plausible and the failure lists look right for each fault. I did not re-plant them.

**Other faults, by reasoning:**

| Fault | Caught? | By |
|---|---|---|
| upper-case hex in `\u` escapes | Yes | 27 control-character vectors |
| escaping `/` (drop `JSON_UNESCAPED_SLASHES`) | Yes | "solidus stays literal", golden V (`organisation-import/v1`) |
| drop `JSON_UNESCAPED_UNICODE` | Yes | latin-1/BMP/astral vectors |
| sort with `strcasecmp` | Yes | `Z,_,a,b` vector (would give `_,a,b,Z`) |
| no sort | Yes | ordering vectors, goldens |
| drop `JSON_THROW_ON_ERROR` | **No** (masked by `mb_check_encoding`; the strict return type would also turn `false` into a TypeError) | S5S1-4 |
| remove `mb_check_encoding` | **No** (masked by the encode throw) | S5S1-4 |
| unescaped member names | **No** | S5S1-2 |
| sha1 / md5 / upper-case hex / missing `sha256:` prefix | Yes | goldens + format regex |
| labels swapped, namespace changed, O not lower-cased | Yes | golden UUIDs, lower-case test |
| `reason` omitted when null | Yes | golden V, `reason: null` assertion |

## 7 Independent recomputation results

Canonical P (Python `json.dumps(sort_keys, compact, ensure_ascii=False)`) is byte-identical to `GOLDEN_P`.
- fp(P): Python `hashlib` and `printf '%s' … | sha256sum` both give `15a3eb6568c97e2fd2c5d3b8651477dd0a9a4b2a7fd4e52264a2b56baa9d292c`. **Matches.**
- Canonical V is byte-identical to `GOLDEN_V`. fp(V) = `a3b65f55a43faa8d8911490c0abe5e17a7ff2d3e872d7f5482a842df0b52a035`. **Matches.**
- `uuid.uuid5(64351aa1-309b-4c26-a2f0-bb6765f38cba, "s5/v1/<label>/aaaaaaaa-1111-4111-8111-111111111111/23:synthetic-pilot-2026-11/r-001")`:
  - person-key `6b270bfa-bfa4-5754-8905-2b73ec6b2abf`
  - member `bb3905cf-e00f-50c7-8005-41dfa3ac8681`
  - fact `739ec73e-57fa-55dc-a041-ce414fd8653c`
  - s4-key `ddc5f8d4-91bc-5a9d-a627-e7622143344a`

  All four **match**.
- Boundary cases: (`ab`,`c`) gives `15350d7f-e2f4-5b3e-9d7e-48073d5d5337` and (`a`,`bc`) gives `bb008ca7-8ab1-57cc-9d8f-3b5c252d7cad`. Both **match**.

## 8 Verdict

**ACCEPT WITH CHANGES** (recommendation; acceptance is the Principal's).
- **Mandatory before Step 2 builds on this:** none.
- **Recommended (small, may fold into the next Step 2 slice under its plan, no plan change):** S5S1-1 (state or enforce the strict-types premise), S5S1-2 (escaped-name vector), S5S1-3 (tuple shape check).
- **Optional:** S5S1-4, -5, -6, -8.

**No stop condition fired.** All §6.3 vectors pass, no production change in another context, no persistence. The caveat B points hold: the vectors are executable and reproducible, the typed tree removes the array/object ambiguity, the submission and execution constructions are identical, and the claim is restricted. **Step 2 can safely build on Step 1**, keeping the Infrastructure DTOs behind the planned Application port (S5S1-7).

**Scope and architecture:** only Step 1 was built. There is no Domain code. The JCS and fingerprint code is Infrastructure (pure PHP, no framework). `ImportIdentifiers` is in Application and uses `ramsey/uuid` and Shared `TenantId` only, like `RootUnitIdentity`. No other context is touched, there is no new composer dependency, and all data is synthetic `.test`. The guide and evidence are accurate against the code, and the evidence has no personal paths. One caveat: evidence 04's architecture-suite numbers were not reproduced (they need PostgreSQL).

## 9 What I modified and ran

- **Modified:** only this file (main repository). No commits, no change to git state, no fault planted, no database, no `.env`.
- **Ran:** the commands in §2. One probe script was written to the session scratchpad, outside both repositories.
