# First working journey S-2a-1: independent review of commit `8d51e362d`

| | |
|---|---|
| **Subject** | commit `8d51e362d` on branch `governance/fwj-s2a-1-register-attestation` (base `01fbd8511`), against D-400, D-387, D-361, D-396 … D-399 and the accepted plan `docs/plans/20261126-2106-first-working-journey-s2a-g4-register-package-attestation-plan.md` (rev 3) |
| **Reviewer** | a fresh, read-only review agent commissioned by Session A on the Principal's instruction (2026-11-26). **A same-model-family AI reviewer (Claude), not a human or external review, and not acceptance** |
| **Saved by** | Session A; the reviewer's text is reproduced unchanged in substance |

## 1. Verdict
**ACCEPTABLE WITH NON-BLOCKING FINDINGS.**
- The commit stays inside D-400 (2) and plan §7, §9 … §17.
- **Nothing blocks acceptance.**
- **One point needs a short Principal clarification (F-1):** the identifier and version rule works on ASCII bytes, while the plan says "characters" and "no whitespace". **It is not to be changed on the implementer's own initiative**, because D-400 (3) says to stop and ask if a new rule becomes necessary.

## 2. Findings
| ID | Severity | File | Issue | Evidence | Recommendation |
|---|---|---|---|---|---|
| F-1 | MINOR | `app/Contexts/Governance/Domain/Organisational/RegisterAttestation.php:33,36` | `IDENTIFIER` `/^\S{1,128}$/D` and `VERSION` `/^\S+$/D` have no `u` flag, so the rule works on ASCII bytes.<br>**Looser than the plan:** Unicode whitespace (U+00A0, U+2003, U+0085), control characters, NUL and invalid UTF-8 are all accepted.<br>**Stricter than the plan:** the limit is 128 bytes, not 128 characters | a probe script: NBSP, EM SPACE, NEL, `\0` and `\x01` all match; `"é"`×64 matches, `"é"`×65 does not; `\xff\xfe` matches | the Principal decides whether "characters" means bytes and which character set is allowed. Then either `[\x21-\x7E]{1,128}` (printable ASCII; keeps the current byte limit) or `/^[^\s\p{Z}\p{C}]{1,128}$/uD`, with tests |
| F-2 | MINOR | same file | Because of F-1, a NUL byte or invalid UTF-8 passes the domain check, then fails during storage: `json_encode(…, JSON_THROW_ON_ERROR)` in `PostgresGovernanceStore.php:328` throws, and PostgreSQL `jsonb` rejects `\u0000`. **The caller gets an infrastructure error instead of `RegisterAttestationIncomplete`.** Other part types already behave the same way, so this is not new | code reading and the probe; not run against PostgreSQL | fixed by F-1; otherwise record it as a known limitation |
| F-3 | MINOR | `tests/Unit/Contexts/Governance/Application/Organisational/RecordResolutionTest.php` (the G-1 test) | The refused and waiting paths check only `OutcomeKind`, not the reason. If the refusal came from somewhere other than the G-1 recorder check, the test would still pass. The organisation id is hard-coded instead of `self::ORG`. Separate idempotency keys are used, so a key collision is ruled out | the test text; `CommandTestCase::key()` increments per call | assert the refusal reason ("the recorder is not the founding registrar"); use `self::ORG` |
| F-4 | OBSERVATION | `ResolutionTest.php`, `test_s2a1_other_part_types_are_not_subject_to_the_attestation_check` | It passes trivially: an appoint-only resolution was already recordable before this commit. It would not catch a wrong check that fires on every part lacking the six fields. The existing tests that record mixed parts give partial cover | the test text | optional: record an appoint part carrying attestation-like keys, or several part types together |
| F-5 | OBSERVATION | `PostgresGovernanceStoreTest.php` (new test) | **The compare-by-key correction is sound:**<br>• `jsonb` stores object keys sorted by length, then bytes; the values were identical (05a);<br>• `assertEquals` of the whole resolution does not depend on key order;<br>• no Governance code hashes stored part content; `Recording::fingerprint` hashes the incoming command in submission order, never content read back from storage;<br>• the canonical serialisation is S-5's (D-398) | the 05a diff; a code search for hashing | **S-5's canonical-serialisation contract must not depend on key order as read from `jsonb`.** The guide already says "read by key" |
| F-6 | OBSERVATION | `developer_guide/governance/00_index.md`, row 21 | It also updates the status of guide 21 (S-1, merged under D-395). That keeps the index consistent under the ES-004.3 sync rule, but is outside the strict S-2a-1 file list | the diff | acceptable; mention it in acceptance |
| F-7 | OBSERVATION | evidence `05c`, `08` | 05c records `commit: 01fbd851…`, the base: the tests ran on the uncommitted working tree, and nothing records that the tree was identical to `8d51e362d`. The D-400 (3) condition "no new Architecture failures (verified)" is **only partly met**: all 72 worktree errors are `SQLSTATE[08006]` connection errors, and the database-backed run is deferred until after the merge (plan §18). The README says both openly | the evidence files | **before acceptance, require the post-merge main-tree Architecture run** (only the 4 known PBDIGIT-358 failures) |

**Contract checks with no finding:**
- exactly six fields; the reflection guard checks names, `final` and `readonly`;
- fingerprints: `sha256:` plus 64 lowercase hex, ending at the true end of the string (`D`);
- `referenceDate`: ASCII `\d` plus `checkdate`; no time zone; no comparison with the decision date; leading zeros handled; year 0000 refused by `checkdate` (irrelevant here);
- a trailing newline is refused.

## 3. What was verified and run
- **Scope:** all 24 changed files are within D-400 (2) and plan §17, apart from F-6.
  - There is no migration, decoder, provider, binding, other-context change, lookup, uniqueness rule, supersession or serialisation.
  - `GovernanceRecordDecoder.php:193` uses `PartType::from`, so it needs no change.
- **Invariant placement:**
  - there is one check in `Resolution::record`, next to the D-361 check;
  - `reconstitute` does not re-run it (shown in `ResolutionTest`);
  - a bad part refuses the whole resolution, and nothing is recorded (the handler test asserts `findResolution === null`).
- **Domain purity:** `RegisterAttestation` has no imports, no clock and no framework code. It calls only `preg_match` and `checkdate`.
- **Runs (by the reviewer):**
  - RegisterAttestation, Resolution, RecordResolution and RecordingPipeline tests: **87 tests, 234 assertions, OK**. The evidence's 106 also includes the G-1 adapter test;
  - Ratchet, OrganisationalPurity and ReconstitutionGuard: **33 tests, 1295 assertions, OK**. The evidence's 35 also includes the RecordingAuthorityBoundary test.
- **Evidence:** `sha256sum -c SHA256SUMS` passes for all 12 files. The RED (73 / 42 errors), the trailing-newline RED, the planted fault (2 failures) and the causes of the errors in `08` all match the README.
- **Privacy:** no `/home/`, `/tmp/claude`, personal names or e-mail domains appear in the diff.
- **Guide:** its code snippets and test commands match the code.
- **Not verified:**
  - the PostgreSQL and harness runs (by commission, 05a, 05b and 05c were relied on);
  - the database-backed Architecture tests.

## 4. Reviewer status
**A same-model-family AI reviewer (Claude). Not a human or external review, and not acceptance.**
