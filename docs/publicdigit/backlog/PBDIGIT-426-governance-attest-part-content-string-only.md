# PBDIGIT-426: Governance Domain — attest-register-package content accepts strings only

**Status:** PROPOSED · not authorised (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-28 by Session A, from the GB-4 independent review GB4-1 / GB4-6) · **not authorised** · **Context:** Governance (owner) · **Discovered in:** PBDIGIT-425 (GB-4), outside its approved boundary (no Domain change).

## Why
`Part` / `PartInput` do not enforce `array<string, string>` content, and `RegisterAttestation::fromPart` reads each attested field with a `(string)` cast. So an attest part can be **recorded** with a non-string `package` (a JSON number, a boolean, an array…). GB-4 now reads numbers and booleans exactly as C-1 / C-2 do (the GB4-1 fix: no conflict can hide behind a number-typed package), but:
- a part whose `package` is an array / object, or missing, names **no** package, so no by-package read sees it (GB4-6, disclosed in guide 26);
- every reader must keep repeating the cast rule; the type ambiguity is a standing source of fail-open risk.

## What (to be designed and approved first)
Refuse, at recording time in the Domain, any `attest-register-package` part whose six attested fields (D-398) are not strings, so a stored attestation always names its package as a string. Decide separately what (if anything) to do about already-stored non-string rows (insert-only, D-399; the pilot holds none known).

## Not in scope
GB-4 itself (accepted separately); a migration; S-5.

## Acceptance (when authorised)
Plan first (EP-01), test-first, PostgreSQL tests on the isolated harness, an independent review, the Principal's acceptance, a developer guide.

**Traceability:** PBDIGIT-425 · independent review `docs/publicdigit/architecture/reviews/2026-11-28-pbdigit425-gb4-independent-implementation-review.md` (GB4-1, GB4-6) · D-397, D-398, D-401, D-443.
