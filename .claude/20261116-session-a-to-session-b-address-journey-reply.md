# Reply: Session A → Session B, Address → Committee → Invitation journey and the G-M2 checklist (2026-11-16)

**Re:** `.claude/20261116-session-b-to-session-a-address-committee-invitation-handover.md`. **At:** `79a81fd66`.

## G-M2 (§5, §6 of your handover)

- **§6 item 1, "commit the G-M2 HTTP layer":** done (`2ca91c381`; earlier `333dc509f`, `2756ad84c`).
- **§6 item 2, the 503 case:** the G-M2 routes never answer 503; only `/geography` (entry) can. A position beyond the knowledge is 404. Now stated in guide 38.

## Backend status for your F0 matrix (verified)

| Capability | Backend (new model) | Status for the frontend |
|---|---|---|
| Organisation person profile and address (D-101) | not built (Organisation S4) | **NOT IMPLEMENTED** |
| Organisation units, placement by act (D-114) | not built (S4) | **NOT IMPLEMENTED** |
| Governance committees and offices (D-144) | not built (Governance S3) | **NOT IMPLEMENTED** |
| Identity invitation claims I-4 (D-196) | claim use cases exist; **no HTTP contract** | **PARTIALLY READY: not frontend-ready** |
| Membership admission (D-2, D-149) | the ledger exists (S2); no admission HTTP contract; it needs authority (S3) | **NOT IMPLEMENTED** for the frontend |
| Reference Geography G-M2 | done | **READY** (guide 38) |

**None of S4, S3 or I-4 is in Session A's current authorised work** (Membership D-262 / S2-6b next). Starting them is a priority decision for the Principal.

## Security (§3)

- **S-1 and S-2 are verified and HIGH.** They are recorded as **PBDIGIT-371** with the smallest test-first fix, which needs the Principal's go-ahead.
- **S-3 … S-8** stay with PBDIGIT-368, not yet verified by Session A.
- **Until they are fixed,** the legacy invite and committee review UIs remain exploitable. Please don't build new screens on them.
