# Plan: S-4 — Membership `RecordAttestedMembership` (tactical design; EP-01)

**Status:** **APPROVED (D-439, 2026-11-27): T-1 … T-6 = (a); S-4 authorised** for development and test, test-first, own worktree. *(Originally: CANDIDATE under D-438 Q-M3.)*
**Story:** FWJ-DA / PBDIGIT-401 (Membership framing, partly superseded by D-387 … D-414) · **Gate:** `docs/plans/20261127-2247-minimum-membership-capability-gate-plan.md` (D-438) · **Master plan:** rev 4 S-4 (D-411, D-393)

Engineering briefing: 0aa6f90f8a934c589df83bb304bb222d (ok; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Membership/Domain/Organisational/Provenance.php --path app/Contexts/Membership/Domain/Organisational/Member.php --path app/Contexts/Membership/Application/Organisational/RecordAttestedMembershipHandler.php --path app/Contexts/Membership/Application/Organisational/Ports/AuthorityRequest.php --path app/Contexts/Membership/Infrastructure/Adapters/GovernanceAttestedMembershipAuthority.php --task "S-4 tactical design")

**How the briefing shapes this plan.** 16 critical items, conflict K-1 and 6 gaps, from a **non-authoritative** draft package. Relied on, read at source: D-75 (PersonRef per organisation; no matching by e-mail or name), D-162/D-177/D-210 (build-order conditions), D-331 (legacy membership code frozen: S-4 touches none of it). K-1 is not resolved here; only numbered, accepted decisions are relied on.

## 1. Objective (business)
A party joins with the members it already has. Governance has attested the existing register (S-2a, done). **S-4 records each attested row as a Membership fact with attested provenance** — not an admission (D-384) — so that, later, the members in good standing can be read (S-2b, MEM-12) and the newsletter can reach them (S-7). S-4 is Membership's published command; the Organisation coordinator S-5 will call it (D-389). Until S-5 exists, **nothing in production calls S-4** (it is inert outside tests).

## 2. Facts this design rests on (read-only, cited; gathered 2026-11-27)
- **D-205 (1)** (register :1393): "No Membership fact may take effect after the time it is recorded (`effectiveAt` ≤ the recording date): nothing is future-dated in the ledger."
- **D-406** (:2493): d = the authority evaluation day (the consumer's `evaluatedFor`); Governance checks d ≥ the part's effective day and d ≥ the resolution's decision day; Governance imposes no upper bound; **the consumer imposes its own (for Membership, D-205 (1))**; no comparison of d with the TD-2 reference date by Governance; repeated answers allowed — duplicates are the consumer's add-only rules.
- **The recording date in today's Membership code is supplied by the caller**: `RecordDeath::$recordingDate` ("the decision date: the recording date", `RecordDeath.php:19`); `decideAdmit` / `decideEnd` check only `effectiveAt` ≤ the supplied `decisionDate` (`Member.php:176-177, 194, 224`). The kernel never reads a clock. The one calendar-derived date (`decideScheduledResignationEnd`, `Member.php:367`) uses the `OrganisationCalendar` port, which has **no production implementation**; D-416: no organisation has a "today" until S-6e.
- **The published Governance read:** `AttestedMembershipAuthorityCheck::check(TenantId, resolutionRef, partRef, package, packageFingerprint, snapshot, snapshotFingerprint, int $day): AuthorityAnswer` (`AttestedMembershipAuthorityCheck.php:56`), 8 closed reasons; consumer obligations (lines 38-45): pass **recomputed** fingerprints, impose your own upper bound on d, call outside a transaction, carry the reason unchanged. Success: `AuthorityAnswer::authorisedByPart(…)` with `day`, `decisionDay`, `effectiveDay`, `basisKind` (D-404). The attestation itself (`RegisterAttestation`) carries package, two fingerprints, the TD-2 `referenceDate`, snapshot, validation version — **no recorded-at day**.
- **Correction to the gate plan:** Q-M3 suggested "the attestation's recorded day". **No such field exists**; only `decisionDay`, `effectiveDay` and `closedThrough` are exposed. Recorded here; the gate plan is annotated.
- **Membership today:** `DecideAndAppend::run` (idempotency → find → request → authority → create → decide → append, retries); `Provenance::attested($source, $importer, $note)` has **no field for the citation** (audit gap AUD:45-49); `AuthorityRequest` allows `partRef` only for pushed acts (`AuthorityRequest.php:55`); `MembershipAct` has no attested case; `AdmitMemberHandler` refuses a null term (attested history only). Days: Membership ordinals since 1970-01-01; Governance ordinal = Membership ordinal + 719 162 (D-412, `GovernanceDays`).
- **Guards:** Membership Application/Domain may import only itself, the kernel and `TenantId`; the word "Governance" is forbidden there (`MembershipSlice1aBoundaryTest.php:21-97`). Governance types may be used only in a Membership **Infrastructure** adapter, listed in `tests/Architecture/baselines/published-language.json` (no Governance entries today). The existing anti-corruption layer is `app/Contexts/Membership/Infrastructure/Adapters/Governance/` (pushed parts). **`AuthorityCheckPort` has no production binding** (roadmap MEM-05).
- **Termless members:** S-4 records `initialTermUntil` = null ("no term recorded", starts lapsed; D-177 §3, D-346, D-390) unless a statute determination covers the row, which is **S-2b** (not authorised). A row without a start date is refused (D-345).
- **Per decision:** D-387 (fewer rows than attested, never more or different; the importer gains no authority), D-388 (add only for members with no recorded membership; never duplicate or overwrite; no matching by names or contacts), D-389 (Membership owns the facts and its own import source record; no cross-context atomicity), D-390 (a covered membership refers to the determination; a missing term never means open-ended), D-397 (cite exactly one part; refuse conflicting fingerprints), D-398 (recomputed fingerprints; TD-2 is an ISO civil date), D-405 (`competence-undetermined` carried unchanged, fail closed), D-408 (Governance types imported are listed in `published-language.json`).

## 3. Strategic DDD
Owner: **Membership** (attested membership facts, D-389). Affected: Governance — consumed only through its published `AttestedMembershipAuthorityCheck` (no change to Governance). Organisation — the future caller (S-5); unaffected now. Published language: S-4 imports Governance's published types in **one Infrastructure adapter**, listed in the A-3 baseline. Ownership and context map: unchanged.

## 4. Tactical design (proposed)
**Domain (Membership, pure PHP):**
- `MembershipAct::RecordAttested` (new case).
- `AttestedCitation` value object: `resolutionRef`, `partRef`, `package`, `packageFingerprint`, `snapshot`, `snapshotFingerprint` (strings; format checks only — no Governance type).
- `Provenance::attested(...)` gains the citation (and, later, the D-390 determination reference, nullable until S-2b).
- `Member::decideAttestedAdmit(holder, effectiveAt, initialTermUntil|null, recordingDate, citation)`: refuses `effectiveAt` > `recordingDate` (**D-205 (1)**), a missing start (D-345), an open-ended term (only S-2b may cover it, D-390); records the Admit with attested provenance.
**Application:**
- `RecordAttestedMembership` command (DTO: organisation, holder PersonRef, effectiveAt, initialTermUntil|null, recordingDate, citation, idempotency key) and `RecordAttestedMembershipHandler` over the existing `DecideAndAppend` loop.
- `AuthorityRequest` relaxed so `partRef` (the citation) is allowed for `RecordAttested` as well as pushed acts; `evaluatedFor` = the recording date.
- **Add-only (D-388):** a holder who already has a recorded membership → a distinct outcome **`already-recorded`** (no fact, no overwrite); correspondence by the holder's PersonRef only.
**Infrastructure:**
- `Adapters/Governance/GovernanceAttestedMembershipAuthority` implements `AuthorityCheckPort` **for `RecordAttested` only** (other acts keep today's behaviour: no binding / refusal): converts the recording date to a Governance day (+719 162, via `GovernanceDays`), calls `AttestedMembershipAuthorityCheck::check` outside the transaction, maps `authorisedByPart` → `AuthorityDecision` and every refusal reason unchanged (D-405 fail closed).
- `published-language.json`: the imported Governance types listed (A-3).

## 5. Decisions needed (the Principal; each with my recommendation)
- **T-1 — the recording date (D-205 (1)).** **(a, recommended)** **Supplied by the caller**, as every existing Membership act does (`RecordDeath`, `decideAdmit`), and enforced as `effectiveAt` ≤ recording date; S-6e is **not** a prerequisite. **Disclosed limit:** nothing proves the supplied recording date is not itself in the future until the organisation has a "today" (S-6e); when S-6e lands, a guard "recording date ≤ the organisation's today" is added to the caller (S-5) — recorded as a follow-up, not forgotten. (b) Derive it from the calendar (`OrganisationCalendar`) — then **S-6e comes before S-4**.
- **T-2 — the authority evaluation day d.** **(a, recommended)** d = the recording date (so D-406's bound d ≥ effective day and ≥ decision day are checked by Governance, and Membership's own bound is D-205 (1)). (b) d = the resolution's decision day.
- **T-3 — `effectiveAt` and the register's reference date (TD-2).** **(a, recommended)** Require `effectiveAt` ≤ the reference date: a register "true as of" a day cannot attest a membership that began after it. Only Governance is forbidden this comparison (D-406 (7)); Membership may impose it. (b) No comparison.
- **T-4 — an already-recorded holder (D-388).** **(a, recommended)** Outcome `already-recorded`, no fact, no overwrite, reported to the caller (S-5 reports it per row). (b) Refusal.
- **T-5 — open-ended terms before S-2b.** **(a, recommended)** Refused in S-4 until S-2b's determination exists (D-390: a missing term never means open-ended); termless rows are recorded as "no term recorded" (lapsed). (b) Allowed with a placeholder.
- **T-6 — the import source record (D-389).** **(a, recommended)** For S-4 the attested provenance **on each fact** (citation + importer + note) is the source record; a per-package import record belongs to S-5. (b) A separate Membership import table now.

## 6. Tests (RED first, on approval)
- **Unit (Domain/Application, fakes):** attested Admit recorded with the citation; `effectiveAt` > recording date refused (D-205 (1)); `effectiveAt` > reference date refused (T-3); missing start refused (D-345); open-ended refused (T-5); null term recorded as lapsed; `already-recorded` for an existing holder, no fact (D-388); idempotent replay; every Governance refusal reason carried unchanged, `competence-undetermined` fail-closed (D-405); `partRef` accepted for `RecordAttested` only.
- **PostgreSQL (isolated harness):** the adapter against Governance's real `AttestedMembershipAuthorityCheck` with an S-2a-recorded attestation: authorised → fact appended; wrong fingerprint → refused, nothing appended; d before the effective day → refused; the +719 162 conversion correct at a known date.
- **Architecture:** Application/Domain still Governance-free (`MembershipSlice1aBoundaryTest` unchanged and green); the adapter's Governance imports listed in `published-language.json` (A-3); planted faults: a Governance import in Application; the D-205 (1) check removed; the add-only check removed.

## 7. Risk tier
`npm run engineering-path:classify` on the intended paths (`Domain/Organisational/{Provenance,Member}.php`, `Application/Organisational/{RecordAttestedMembership,RecordAttestedMembershipHandler}.php`, `Application/Organisational/Ports/AuthorityRequest.php`, `Infrastructure/Adapters/Governance/GovernanceAttestedMembershipAuthority.php`, `tests/Architecture/baselines/published-language.json`, the unit and PostgreSQL tests): **R2** (plan required) — Domain/Application files and the architecture baseline. Not R3: no production path calls S-4 until S-5.

## 8. Acceptance
Unit, PostgreSQL and Architecture green (main tree: only the 4 PBDIGIT-358 failures); planted faults caught; an independent review; the Principal's acceptance; merge; main-tree verification. **Guide:** `developer_guide/membership/<next>_s4_record_attested_membership.md` (no administrator instructions: nothing operable until S-5).

## 9. Not in S-4
S-5 (the coordinator, fingerprint recomputation from the package, per-package reporting), S-2b (determinations, open-ended terms), S-3, GB-4, GB-5 / MEM-12, S-6e, S-7; a real authority answer for any other Membership act (MEM-05); production.

## 10. Risks
- **R-1 (T-1):** a caller-supplied recording date could be in the future until S-6e. Mitigation: disclosed; S-5's caller guard added when S-6e lands.
- **R-2:** the first production binding of `AuthorityCheckPort` could be mistaken for MEM-05. Mitigation: the adapter answers `RecordAttested` only; an architecture test pins that.
- **R-3:** the briefing package is non-authoritative (K-1). Mitigation: only numbered decisions relied on.

## 11. Next actions
1. **The Principal decides T-1 … T-6** and the go for S-4 implementation (development and test, test-first, own worktree).
2. On approval: RED → GREEN → independent review → acceptance.

**Traceability:** D-75, D-177, D-205, D-331, D-345, D-346, D-384 … D-390, D-393, D-396 … D-398, D-404 … D-408, D-412, D-416, D-426, D-438 · R4-8 · AUD:45-49 · `docs/plans/20261126-2255-first-working-journey-s2a-2-g4-read-side-plan.md:179-187` · MEM-05.
