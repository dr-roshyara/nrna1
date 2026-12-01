# 06 — S-5 Step 1: restricted JCS, the fingerprint contract and the identifier contract

> **Status:** Step 1 of S-5 (PBDIGIT-433), implemented test-first on branch `organisation/s5-thin-import-coordinator` under D-457 (plan Rev 2.1). Development and test only. **Not yet reviewed or accepted. Step 2 is not authorised by this step.**
>
> **Current status (2026-12-01, Step 3.5 close-out audit, D-468):** Step 1 **accepted** with its minor fixes (D-458; `e55af2608`). The status lines above are kept as written at the time. Step 3 as a whole awaits its close-out review; Steps 4 to 9 are not authorised.

## Purpose
S-5 imports an attested member register. The competent organ attests a package and its validation snapshot by their **fingerprints**, and S-5 must recompute them from what Organisation stored before it executes anything (D-398, D-387). Step 1 builds the three foundations every later step relies on:
1. **A canonical serialisation** — RFC 8785, restricted to the values a register can contain.
2. **The fingerprint contract** — exactly which fields of the package P and the snapshot V are hashed, and how.
3. **The identifier contract** — deterministic ids and keys, so a re-run, even on a later day, sends S-3 and S-4 exactly the same keys (plan §6.2, §6.7).

## Where it fits
| Piece | Layer and namespace |
|---|---|
| `Jcs`, `JcsNode`, `JcsObject`, `JcsArray`, `JcsString`, `JcsNull`, `JcsRefused` | Organisation **Infrastructure**, `App\Contexts\Organisation\Infrastructure\Import\Jcs` |
| `ImportFingerprints`, `PackageRowFields`, `SnapshotOutcomeFields` | Organisation **Infrastructure**, `App\Contexts\Organisation\Infrastructure\Import` |
| `ImportIdentifiers` | Organisation **Application**, `App\Contexts\Organisation\Application\Import` (precedent `RootUnitIdentity`; never Domain) |

Nothing here touches a database, another context, HTTP or the framework container.

## Design decisions
- **D-457 Q-S5-7 (a):** an in-house implementation of **RFC 8785 for a restricted subset**: objects, arrays, strings and null, with printable-ASCII member names. It is **never** claimed as unrestricted JCS. Numbers and booleans have no node type, so ECMAScript number serialisation never arises.
- **Typed tree, never PHP arrays (caveat B, S5P-10):**
  - `JcsObject` keeps an ordered list of (name, node) pairs, so `{"0":"x"}` can never become a PHP list;
  - `{}` and `[]` stay distinct;
  - numeric-looking names stay strings.
- **Refused, never coerced:** invalid UTF-8 (including CESU-encoded surrogates and overlong forms), non-ASCII, control-character or empty member names, and duplicate names. RFC 8785 §3.2.3's own sorting example is a **refusal** vector here (S5V-2).
- **Fingerprint (D-398 TD-1):** `fp(X) = "sha256:" + lower-hex(SHA-256(JCS(X)))`.
  - **P** = `{"package","referenceDate","rows":[{"row","memberNumber","name","startDate","termEnd","contactEmail"}]}`.
  - **V** = `{"snapshot","package","packageFingerprint","validationVersion","outcomes":[{"row","outcome","reason"}]}`.
  - Every key is always present; null is kept (distinct from `""`); rows and outcomes keep row order.
  - V names fp(P), so a snapshot is bound to its package.
- **Identifiers (plan §6.7):**
  - `UUIDv5(S5_IMPORT_NS_V1, "s5/v1/" + label + "/" + lower(O) + "/" + len(P) + ":" + P + "/" + row)`;
  - labels: `person-key`, `member`, `fact`, `s4-key`;
  - namespace `64351aa1-309b-4c26-a2f0-bb6765f38cba`, fixed once on 2026-11-30 and never to change;
  - the length prefix makes package/row boundaries unambiguous;
  - keys are `"s5:" + uuid` (39 characters, within S-3's 128);
  - package and row ids must match `^[A-Za-z0-9._-]{1,64}$`.

## How it works (from the committed code)
```php
// Jcs::serialise — objects sorted by name (byte order = UTF-16 order for ASCII), no whitespace
$node instanceof JcsObject => '{' . implode(',', array_map(
    static fn (array $m): string => self::string($m[0]) . ':' . self::serialise($m[1]), $node->members)) . '}',

// strings: ECMAScript escaping; / DEL U+2028 U+2029 and astral characters stay literal
json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_LINE_TERMINATORS | JSON_THROW_ON_ERROR);
```
```php
$fpP = ImportFingerprints::fingerprint(ImportFingerprints::package('synthetic-pilot-2026-11', '2026-11-01',
    new PackageRowFields('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test')));

$ids = ImportIdentifiers::for($organisation, 'synthetic-pilot-2026-11', 'r-001');
$ids->personRecordingKey();       // "s5:…" for S-3 RecordPerson
$ids->memberIdIfNew(); $ids->factId(); $ids->membershipIdempotencyKey();   // for the frozen S-4 intent
```

## How to use / extend
- **Build fingerprint trees only through `ImportFingerprints`.** Never `json_decode`/`json_encode` a package to fingerprint it; that loses the object/array distinction.
- **Changing the schema, a field name or the encoding** changes every fingerprint and id. It needs a new validation version or a new namespace version, never an edit of the old one.
- **Step 2** maps the Domain package and snapshot onto `PackageRowFields` / `SnapshotOutcomeFields` behind an Application port (plan §6.6); not part of Step 1.

## Testing
- `tests/Unit/Contexts/Organisation/Import/JcsTest.php` — 59 vectors, hand-written from the RFC 8785 rules: ordering, `{"0":"x"}`, `{}` versus `[]`, every control character, `"` `\` `/` DEL U+2028 U+2029 and astral characters, and the refusals.
- `ImportFingerprintsTest.php` — the golden fp(P) / fp(V), computed independently with Python `hashlib` and coreutils `sha256sum`; identical at submission and execution; any single change alters fp.
- `ImportIdentifiersTest.php` — golden UUIDs from Python `uuid.uuid5`; distinctness; lower-casing; length-prefix boundaries; refusals.
- Evidence (RED, GREEN, golden computations, planted faults J1–J3, F1–F2, U1–U2): `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/` 01–04.

## Pitfalls
- **Never sort member names with natural or numeric order.** Byte order only; `"10"` sorts before `"9"`.
- **Never substitute invalid UTF-8** (`JSON_INVALID_UTF8_SUBSTITUTE`, `mb_convert_encoding`). Refuse it.
- **A null and an empty string are different fingerprints;** never normalise one into the other.
- **The RFC 8785 §3.2.3 vector** was reconstructed from the RFC text by Session A without fetching it. It only needs to be *refused*, but its exact content should be confirmed by the reviewer.

## Administrator instructions
None: no migration, no runtime setting, no dependency added (`ramsey/uuid` was already installed).

**Traceability:** PBDIGIT-433 · D-398 (TD-1), D-455, D-457 (Q-S5-7) · plan `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` Rev 2.1 §5.0, §6.1, §6.3, §6.7, §11a (caveat B).
