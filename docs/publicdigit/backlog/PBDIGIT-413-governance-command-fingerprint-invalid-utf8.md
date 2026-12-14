# PBDIGIT-413: Governance command fingerprint throws on invalid UTF-8 instead of a refusal

**Status:** PROPOSED · recorded only; not authorised (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-26 by Session A) · `PLANNED_NOT_AUTHORISED` · **Recorded only; not authorised.** Implementing it needs its own Principal go. · **Context:** Governance (Application layer, Organisational) · **Kind:** defect (pre-existing, cross-cutting)
**Found by:** the S-2a-1 F-1/F-2 corrective follow-up, while writing the RED test the Principal required ("malformed values are refused through the domain validation path, not a later JSON or PostgreSQL error"). **Parent:** first-working-journey S-2a-1 (D-400); review finding F-2.

## Finding (fact)
- **`Recording::fingerprint()`** (`app/Contexts/Governance/Application/Organisational/Recording.php`) hashes `json_encode($fields, JSON_THROW_ON_ERROR)` over the command's public fields.
- **Every recording command calls it** (8 call sites) before the recording pipeline runs, so before any domain rule.
- **What happens:** when any string field of any of these commands holds invalid UTF-8, the handler throws `JsonException` ("Malformed UTF-8 characters"). That covers part content, the sitting, evidence, ids and the rest.
- **What does not happen:** the caller gets no `GovernanceOutcome::refused…`. Nothing is recorded, so this is not a data-integrity defect. It is a wrong error kind (an application or infrastructure exception instead of a refusal).
- **Evidence:** `docs/publicdigit/governance/evidence/2026-11-26-fwj-s2a-1/09-followup-red-before-change.txt`, error 1.

## What S-2a-1 already does (not in this item)
- **Domain rule (F-1):** `RegisterAttestation` now accepts printable ASCII only, so it refuses invalid UTF-8 and NUL at the domain level.
- **NUL through the handler:** NUL is valid UTF-8, so it reaches the domain rule and is refused as `RegisterAttestationIncomplete`.
- **Only invalid UTF-8 is pre-empted** by the fingerprint.

## Scope (when authorised)
**The open choice is the Principal's, not the implementer's:**
- **(a)** reject invalid UTF-8 at the command boundary as an `ApplicationRefusal` (a new refusal case), before the fingerprint is computed;
- **(b)** make the fingerprint total, for example with `JSON_INVALID_UTF8_SUBSTITUTE` or by hashing the raw bytes, and let the domain rules refuse.
  - **Caveat:** (b) changes the fingerprint for no valid input, but it lets two different invalid inputs collide under substitution.
  - **Also:** fields with no domain rule would then be stored as-is (and PostgreSQL then rejects them).

Test-first, across all eight commands; guide `developer_guide/governance/` updated.

**Traceability:** D-400 · S-2a-1 review F-2 · `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-1-independent-review.md`.
