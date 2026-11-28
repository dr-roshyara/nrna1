# PBDIGIT-427 canonical-discovery inventory: what S-3 must consume, obey and leave open

**Date:** 2026-11-28 · **By:** a read-only subagent commissioned by Session A (evidence, not a decision) · **For:** PBDIGIT-427 (S-3) · Saved verbatim below the line.

> **Consequence recorded by Session A:** the PL-13 P2 ordering question is **moot** — P2 was accepted (D-424) and merged (`c18cdf2e1`); S-3 reuses its Organisation migration folder and provider. The master plan's S-3 / GB-3 rows are stale (to PBDIGIT-424). Eight questions remain open for the S-3 plan (§E).

---

## S-3 canonical-discovery inventory (read-only; nothing edited, staged or committed)

Abbreviations: **REG** = `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, **MP** = `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`, **TC** = `docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-technical-contract.md` (its own status line, TC:5, says "**decides nothing**". Every TC item below is a proposal, marked ICC, unless a decision adopted it). **PL13** = `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md`.

**The most important finding:** MP is stale about P2. MP:57, MP:69 and MP:124 still call P2 "NOT AUTHORISED" and the next step. In fact **P2 was accepted (D-424, REG:2624) and merged** (`c18cdf2e1`, an ancestor of HEAD; PL13:7). D-426 says the calendar code is complete (REG:2649). The roadmap marks FWJ-GB3 `DONE` (`docs/publicdigit/implementation-roadmap.md:258`). The order is now decided by **D-442**: GB-4 → **S-3** → S-6e → S-5 → MEM-12 → S-7 (REG:2746). D-444 accepted GB-4 and names "S-3's gate" as the next step (REG:2741).

### A. Decided rules S-3 must obey

**Ownership**
- Organisation owns its record of each person: name, contact details, address as supplied. The record stays inside that organisation (D-101, REG:831).
- Organisation owns the person records and contacts used by the import. The coordinator writes no other context's facts and uses only their published ports (D-389, REG:2409).

**Member number**
- It is an organisation-local attribute of the Organisation person record, owned by Organisation (D-392, REG:2424).
- It is **not** a global id, a `PersonRef`, a Membership id, a matching key or authority to merge (D-392).
- Safeguards (D-392): (3) a number alone never merges people; (4) missing, ambiguous or conflicting correspondence is Held; (9) a number in valid syntax is not thereby reliable; (10) no other identity-matching mechanism may be created.
- **Uniqueness (D-413, REG:2531):** within one organisation, a number belongs to at most one person record, for all time. It is never reused. A row whose number was ever held by a *different* record is Held. Reuse after an end, and per-organisation policies, are not adopted.
- **Format:** no decision sets one. D-392 lists "the algorithm" as not decided.

**Contact address vs login address**
- Identity verifies only the login address. Contact addresses stay in Organisation's person profile (D-102, REG:837).
- The newsletter is delivered to the contact address in Organisation's person profile. Communication reads it only through a **published Organisation interface** and keeps no master copy (D-354, REG:2245).
- Only account-security notices go to the login address (D-179, REG:1181).
- No linking by e-mail or name (D-75, REG:670).

**Who issues the reference**
- Identity alone issues `PersonRef` (D-392 (5); D-113, REG:878).
- If the person is unregistered, Identity issues the reference without creating a Person. Binding comes later, through a claim (D-113).
- **D-433 Q-5 (REG:2692):** the founding registrar's local entry is the fixed, opaque `founding:registrar`. "**S-3 must adopt this entry** rather than create a second one." No name is stored, and the `.test` address is never stored.

**Held rows and correspondence (D-414, REG:2532)**
- Data problems are resolved only by a new attested package.
- Correspondence problems are resolved by the founding registrar's audited decision: who, when, the evidence, and the chosen or new person record. That decision can be challenged.
- The registrar never decides membership facts, and there is no merging. The format of the decision record is an S-5 item.
- No matching on names or contacts. An attested package is never changed (D-388, REG:2408).

**Minimum person data**
- No decision sets the field list.
- TC-8 proposes (ICC, TC:173-182): name, contact e-mail, member number, import origin (P, row), a published read "the contact for R", and "**no profile features beyond these fields**".
- The synthetic pilot allows synthetic data only, no Art. 9 data and `.test` addresses only (D-427, D-428, REG:2657, REG:2665).

### B. What exists in code, and what does not

**Exists: consume or extend**
- **`IssueReference`** (Identity owns it): `app/Contexts/Identity/Application/IssueReference.php:16-26`.
  - Signature: `issue(TenantId, LocalEntryRef): OrganisationPersonRef`. It throws `IdentityUnavailable`.
  - `LocalEntryRef` is 1–128 non-space characters and opaque to Identity (`Identity/Domain/LocalEntryRef.php:7-18`).
  - R is 32 lower-case hex (`Domain/OrganisationPersonRef.php:12-18`).
  - The port also has `find(O, E)` and `isIssuedTo(R, O)` (`Application/Ports/IssuedReferences.php:23-29`). There is **no R → E resolution**.
  - The store is the **central** table `identity_issued_references`, append-only (`Infrastructure/PostgresIssuedReferences.php:16-21`).
  - It is **not** listed in `tests/Architecture/baselines/published-language.json`.
  - The only production caller is Platform, through a consumer-owned port: `Platform/Application/Ports/RegistrarReferences.php:13-16` and adapter `Platform/Infrastructure/IdentityFoundingRegistrar.php:39-41`. That adapter is baselined in the ratchet (`tests/Architecture/ArchitectureRatchetTest.php` ceiling 216 / 283, history lines 8-11).
- **`founding:registrar`:** `app/Contexts/Platform/Application/WriteFoundingRecords.php:35` (`REGISTRAR_ENTRY`).
- **Organisation persistence skeleton (built by P2):**
  - `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/`, registered at `config/organisation_routing.php:25`;
  - `OrganisationServiceProvider.php`: "S-3 … adds its own bindings here later" (line 27), development and test only (line 26);
  - the precedent for routed repositories: `Organisation/Infrastructure/Calendar/Routed*Repository.php` and `Postgres*Repository.php`, through Platform's published `RoutedOrganisationConnection`;
  - append-only triggers and an `organisation_identity` foreign key (guide `developer_guide/organisation/03_pl13_p2_organisation_calendar_store.md:36,52`).
- **Migration runner:** `app/Contexts/Platform/Infrastructure/OrganisationMigrations.php:28-46` (guarded, approval-checked).
  - The P2 migration is **not** in `database/migration-approvals/manifest.json` (0 hits).
  - That gap is PBDIGIT-414 (`PLANNED_NOT_AUTHORISED`), and the guide says not to add the entry from a slice (03:156).
- **Organisation published language today:** `RootUnitIdentity` and `OrganisationCalendarQuery`.

**Does not exist**
- No person record, member number, contacts table or contact query anywhere in `app/Contexts/Organisation` (file listing). S-6 finding F4 confirms this (`docs/plans/20261127-1730-s6-…-plan.md:183`).
- **Legacy look-alike:** `database/migrations/2026_03_07_145529_create_members_table.php:18` has `membership_number` unique, and `app/Models/Member.php` exists. These belong to the frozen legacy model (D-331, REG:2129). Do not consume them.

### C. The PL-13 P2 relationship
- **What P2 is:** the organisation calendar store. It holds the time-zone and established-existence tables (migration `…_500100`), the routed repositories, IANA rules, the database clock, `today()`, and the provider without `CalendarAuthority` (D-424, REG:2624; PL13:72-90).
- **Status:** accepted for development and test, and merged. The review follow-up `f9fbe620f` was not independently re-reviewed (D-424 limits).
- **The "shared path" note is resolved by fact:**
  - PL13:73 and PL13:449 say "no order between P2 and S-3 is decided; whichever comes second reuses the skeleton that exists". R-5 says the same (PL13:465).
  - P2 came first, so S-3 is "second" and **reuses** the skeleton: it adds its migrations to the same folder and its bindings to the same provider (guide 03:161).
- **The ordering options in the brief are now historical:**
  - "P2 first" is what happened.
  - "Minimal P2 inside S-3" and "a separate path" are moot. No document proposes either now.
  - S-6 rejected a related option, (b): build a minimal S-3 record before S-6 (S-6 plan:206).
- **Storage S-3 still needs:** new tables in the organisation database. TC-8 says "the same migration-path and approval-control prerequisites as PL-13 P2". Protected or production runs therefore stay blocked behind PBDIGIT-414, as P2 is.

### D. What S-4 and S-5 expect from S-3

**S-4 (accepted, D-441)**
- It takes `personRef` as a string (`Membership/Application/Organisational/RecordAttestedMembership.php:24`).
- It recognises a holder by PersonRef only (`RecordAttestedMembershipHandler.php:27`).
- Membership's `PersonRef` accepts any non-empty string (`Membership/Domain/Organisational/PersonRef.php:13-15`).
- So S-4 expects R, which Identity issued for an Organisation entry E. It has no dependency on S-3's code.

**S-5, per the TC proposals and D-414**
- **The chain (TC:53):** row → E → `IssueReference(O, E)` = R → `findByHolder(O, R)`.
- **Reads it needs:**
  - find the person record by member number;
  - "was this number ever held by a different record" (D-413);
  - detect the same number twice within a package (TC:79-86).
- **Writes it needs:**
  - create a person record, idempotent on (P, row) → E (TC:110);
  - set contacts, idempotent on E (TC:110);
  - let the registrar choose an existing record or a new one (D-414 (ii)).
- **Audit:** every correspondence outcome must be recorded (D-392 (8); TC:97).

**S-7:** it needs the contact for R (TC:181; D-354).

### E. Open questions for the Principal, and contradictions

**Open questions**
1. Member number format and validation: what counts as "unusable" (D-414 (i) "missing or invalid")? Only the "not reliable by syntax" rule is decided (D-392 (9)).
2. Should a person record without a member number be allowed, for example the registrar's `founding:registrar` record, or records created by the registrar under D-414?
3. What is the minimum field list (name, contact e-mail, origin)? Is a postal address in scope? TC-8 only proposes.
4. How does Organisation answer "the contact for R" when Identity exposes no R → E lookup? Does the record store R, or does Identity gain a new resolution query?
5. How does Organisation consume `IssueReference`? Option 1: an Organisation-owned port with an Infrastructure adapter, like Platform's, which adds ratchet baseline entries and raises the ceilings. Option 2: declare `IssueReference` as published language.
6. How does S-3 "adopt" `founding:registrar`: as a person record whose E is that literal string, created when? Does Platform's constant move to Organisation, or does Organisation reference it?
7. Is any person-data retention or erasure rule required before real data? None is decided. A real pilot needs its own decision (D-428 (7)).
8. Does S-3 include the registrar's correspondence-decision write, or does that stay entirely in S-5 (D-414 assigns the format to S-5)?

**Contradictions and drift**
- **MP is out of date:**
  - its rows S-3, GB-3 and §10 ignore D-424, D-426, D-442 and D-444;
  - its S-5 dependency on MEM-12 (MP:59) was amended by D-442 Q-N2;
  - MP:133 says DB-2 … DB-4 block S-3, but all three are decided (D-413, D-414, D-427).
- **Two different "S4"s:**
  - D-354 says the contact query is "owned by Organisation and replaced or extended by **S4**";
  - `developer_guide/identity/02_i1_organisation_person_references.md:35` says "The Organisation people register (slice **S4**) will call it";
  - `RootUnitIdentity.php:13` also refers to Organisation S4.
  - These mean the release-1 Organisation slice S4, not FWJ S-3 or S-4. Whether FWJ S-3 is a subset of Organisation S4, or a stopgap that S4 later replaces, is undecided.
- **Two meanings of "contacts":** D-433 Q-7 defers Platform's "initial contacts" (platform-contact role). TC-8's "contacts" is the contact e-mail. The names collide.
- **D-388 vs D-392:** D-388 says "How correspondence is recognised is not decided here". D-392 and D-413 later decide the member-number route, but D-392 still leaves "the algorithm" and persistence undecided.
