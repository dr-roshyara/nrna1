# 15. Service-provider roles (PROPOSED, NOT IMPLEMENTED)

> **Nothing in this guide exists in code.** It explains the proposed design so that developers do not build around it by mistake. The design is `docs/publicdigit/architecture/reviews/2026-11-18-service-provider-roles-strategic-and-tactical-proposal.md` (revision 8, self-authored, awaiting independent review). Implementation is **not authorised**.

## What exists today

| Element | Where | Behaviour |
|---|---|---|
| `PlatformOwnerAuthority` (port) | `app/Contexts/ReferenceGeography/Application/Ports/` | asked by `StewardRosterService` before appointing or ending a steward |
| `UnestablishedPlatformOwnerAuthority` (production adapter) | `app/Contexts/ReferenceGeography/Infrastructure/` | **refuses everyone** (fail-closed) until the Owner record exists (PBDIGIT-360) |
| Ed25519 signing and verification | `app/Contexts/Platform/Infrastructure/MigrationApproval/ManifestSigner.php` | the Principal signs on their own machine; the server only verifies (D-288). **Proposed for reuse** by the Owner bootstrap |

## What is decided (D-311, D-313 … D-326)

- Three roles: **Owner**, **Administrator**, **PublicDigit Governance Engineer**. **A role grants nothing by itself.**
- The Owner is D-84's platform owner, kept in an append-only Platform record.
- Geography authority comes only from a D-84 steward appointment (unscoped).
- Governance Engineer appointments: open-ended with an optional end, several per person, only the Owner appoints and ends them.
- **D-316:**
  - the Principal's signature establishes the initial Owner, and an Administrator only executes the bootstrap;
  - "unable to act" means resignation, death or legal removal, each evidenced;
  - representatives act jointly, with official evidence;
  - the fallback only fills a vacancy.
- **D-317:** when an appointment ends, the stewardship stays as history but steward acts are refused; matter reviewers must be current Governance Engineers too; an approval is judged at the time it is given.
- **D-318 (option A confirmed):** a dispute is its own evidence-supported entry. While it is open, the affected authority is `Undetermined`: it cannot be exercised and the act waits; earlier valid acts stand. *How a dispute is resolved (R-D) is open.*
- **D-320:** a submission made while eligible stays valid if the submitter later loses eligibility. Every **new** act needs eligibility at that act.
- **D-321:** an open Owner dispute suspends **only Owner-only acts**. Existing valid Governance Engineer and steward appointments keep working; this is no immunity for an appointment that was invalid or is independently challenged.
- **D-319:** `PlatformOwnerAuthority` becomes three-valued; `Undetermined` waits.

- **D-322:**
  - a controlled one-time bootstrap with formal evidence; the Administrator only executes it;
  - succession by the current Owner, with the legal representatives as fallback;
  - **at most one Owner, a vacancy permitted**, Owner-only authority fails closed.
- **D-323:**
  - a separate Administrator model;
  - no charter narrowing while appointments exceeding it remain;
  - only current Governance Engineers can be appointed Geography stewards;
  - the Owner may appoint themselves, with a conflict declaration;
  - capability matrices (O-6) deferred.

- **D-324:** a recorded Owner dispute is resolved by the Owner and the legal representatives jointly, with evidence. **D-326:** if the dispute concerns the Owner personally, the legal representatives resolve it alone, and the Owner is excluded.
- **D-325 (bootstrap security):**
  - every Owner act carries a mandatory purpose string;
  - the representation rule is supplied as evidence;
  - a fixed installation id, written once;
  - the clone limit is accepted, with a short `notAfter` and production bootstrapped first;
  - re-attestation by a new key after a compromise.

## Design still to be reviewed (not implemented; open in the proposal §5: the S-1 key question for the security review, B-6)

- **At most one Owner, vacancy allowed.** In a vacancy, Owner-only acts are impossible; no one inherits them.
- **Bootstrap once:** an Administrator runs the command, but its authority comes from a **Principal-signed authorisation**, verified on the server.
  - The signed text starts with the purpose string `PublicDigit/platform-owner-bootstrap/v1`, so a migration signature never counts.
  - It names the installation and a `notAfter` date, so it can't be replayed on a fresh database.
  - The record keeps the verifying key's fingerprint.
- **Fallback succession** only from a vacancy, signed jointly by every legally required representative.
- **A Governance Engineer whose appointment ended:** their stewardship stays as history, but their steward acts are **refused** (a known fact). Platform never changes Geography's roster.
- **Three outcomes** for every authority question:
  - `Authorised`;
  - `Refused` (a fact);
  - `Undetermined`: blocked and **waiting**, never logged or shown as a refusal.
- **Only current Governance Engineers** can be appointed Geography stewards, and an ended appointment stops their steward acts. That needs a check before **every** steward act in Geography's application services, plus a three-valued Owner port (proposal §9, V-9, V-11). The domain and four-eyes stay unchanged.

## Rules for developers until then

1. **Never** grant Owner, steward or governance authority from a role name, an admin flag or a Spatie role.
2. **Do not** replace `UnestablishedPlatformOwnerAuthority` outside the authorised step R-1.
3. Treat `Undetermined` as "wait", never as "refused" or "allowed".

**Administrator instructions:** none. Nothing is deployable.

**Traceability:** D-84, D-288, D-291, D-311, D-313 … D-315 · PBDIGIT-360 · PL-14.
