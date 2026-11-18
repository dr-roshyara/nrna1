# Integrated implementation readiness: Membership, Reference Geography, Membership Forum, Newsletter

| | |
|---|---|
| **Date** | 2026-11-18 |
| **Prepared by** | Session A, at the Principal's direction. A **readiness and dependency plan**, not an authorisation: it decides nothing and authorises no slice. |
| **Sources** | the register `docs/publicdigit/implementation-roadmap.md` (rows as of today), the decision record (through D-326), the backlog, and today's source and test checks. Where this document and those records differ, **the records win**. |
| **Preserved** | D-266 order **S2 → S3 → S4 → S5 → S6**, Geography production readiness in parallel; D-267 (Geography strategic design closed); D-310 / D-312 (legacy newsletter frozen); D-219 / D-160 (source of truth: a registry-routed organisation **is** a ledger organisation; only non-routed legacy organisations are refused). |

## 1. Answer first

1. **No implementation slice is authorised today.** Everything that is technically ready (`READY_FOR_AUTHORISATION`) is waiting for a Principal act. This plan therefore ends with decision requests, not with work started.
2. **The critical path for all four areas is Governance S3, then Organisation S4.** Forum and Newsletter need *who may act* (S3: AuthorityCheck, OfficeCoverageAsAt) and *whom it concerns* (S4: units, belonging, the K-4 / T-2 published language). Building either on top of the legacy tables would create a second source of truth for authority and belonging.
3. **Identity is a separate gate for anything a member sees about themselves** (M-S1, forum reading, newsletter opt-out by a signed-in member): I-3 acceptance → I-4 decision (R-1) → production decision.

## 2. Dependency map

```
Identity  I-3 accept ─► I-4 (R-1, IdentityBindings) ─► production decision (D-244 (4))
                                   │
Membership S2 (accepted, D-287) ───┼──► M-S1 own membership (needs R-1)
                                   │
Governance S3-1b accept ─► S3-1c persistence ─► S3-1d AuthorityCheck ─► S3-1e Membership port ─► S3-2 (K-7)
                                                     │                                              │
Organisation S4: root unit ─► belonging/placement ─► K-4/T-2 published language ◄──────────────────┘
                     │                                   │
Geography (parallel): Owner P-1 ─ permissions P-3 ─ signed baseline PL-06 ─► data load + first publication ─► S4 coverage
                                                         │
                         Forum S5 (FOR-01/02) ◄──────────┤
                         Newsletter S6 (COM-01/02) ◄─────┘   + COM-03 legal basis (counsel)
```

## 3. Area by area

### 3.1 Membership (owner: Membership)

| Item | Status (register) | Next |
|---|---|---|
| S2 lifecycle after admission (MEM-01) | `ACCEPTED` with conditions (D-287); not production-ready | — |
| P-O-1 (D-177 §12 traceability) | 17 of 18 sub-rows proven; remaining 5c (kernel-only) and 12c (= P-O-2) | **Principal acceptance** closes it |
| P-O-2 | blocked by S5, S6 | after S5/S6 |
| P-O-3 | blocked by S3, S4, PL-06 | after those |
| P-O-4 | `ACCEPTED` (D-292) | — |
| P-O-5 | legal (counsel) | counsel |
| MEM-04 / PBDIGIT-355 | `TESTED_AWAITING_REVIEW`; all eight facts guarded; uncommitted | Principal review, then commit |
| MEM-05 real authority behind `AuthorityCheckPort` | blocked by S3-1 | = S3-1e |
| **M-S1** own membership | not implemented; needs R-1 (I-4) | after I-4; contract design first (§4.1) |
| **M-S2** administrator read | needs S3-1d (authority for the act and scope) and S4 (unit scope); a role is never authority | after S3-1d / S4 |
| **M-S3** register-wide reads | needs a privacy / visibility decision (ORG-07 directory) | decision first |

**Not done, by design:** no member-to-geography field in Membership (Organisation owns belonging; units reference Geography; residence deferred, D-93). No screen before its backend read contract (P-14).

### 3.2 Reference Geography (owner: Geography; strategic design closed, D-267)

| Capability | Implementation | Evidence | Missing | Owner of the gap | Authorisation | Next action |
|---|---|---|---|---|---|---|
| G-0 … G-8 domain, stream, revisions, notices, importer (GEO-01) | built | stages accepted; story in progress | story-level acceptance | Principal | dev/test | accept the story |
| G-M2 read routes: search, history, approval status (GEO-02) | built | reviewed | acceptance | Principal | dev/test | accept |
| Explorer screens (GEO-03, Session B) | built | reviewed | acceptance | Principal | dev/test | accept |
| P-1 Platform Owner (GEO-04 = PL-07 / PL-14) | design decided (D-311, D-313 … D-326) | proposal rev 8 | the **first Owner (B-6)**, bootstrap evidence, the S-1 key question for the security review; implementation | Principal | **not authorised** | Principal names the first Owner; then an EP-01 plan |
| P-3 source permissions: CLDR, UN M49, ISO, Nepal, Germany (GEO-05) | — | none on file | **written permission or licence evidence per source**; technical accessibility is not permission | Principal (external replies) | n/a | obtain and file replies |
| Signed production migration baseline (PL-06) | control accepted (PL-05, D-288) | — | review, production evidence, the Principal's signature | Principal | not authorised | Principal signs after review |
| Reference-data load and first official publication (GEO-06) | importer built | — | P-1, P-3, PL-06 | — | **blocked** | after the three above |
| P-4 consumer checkpoint, P-5 Organisation integration (GEO-07) | — | — | S4 coverage | Organisation | blocked | with S4 |

**Smallest next Geography step:** none that is implementation; the next steps are three Principal acts (first Owner, permissions on file, baseline signature). No data load, signing or publication without them.

### 3.3 Governance S3 and Organisation S4 (owners: Governance, Organisation)

| Slice | Status | Dependency |
|---|---|---|
| S3-1a domain (GOV-01) | `ACCEPTED` (D-295) | — |
| S3-1b application, registrar bootstrap (GOV-02) | `TESTED_AWAITING_REVIEW` | **independent review, then Principal acceptance** |
| S3-1c persistence, DecisionLog, `governanceClosedThrough` (GOV-03) | `READY_FOR_AUTHORISATION` | S3-1b accepted; PL-05 (accepted) |
| S3-1d AuthorityCheck, OfficeCoverageAsAt (GOV-04) | `READY_FOR_AUTHORISATION` | S3-1c |
| S3-1e Membership's `AuthorityCheckPort` → Governance (GOV-05) | `READY_FOR_AUTHORISATION` | S3-1d |
| S3-2 participation rule K-7, mandate events (GOV-07) | `PLANNED_NOT_AUTHORISED` | S3-1e |
| S4 Organisation context, root unit, belonging, placement, K-4/T-2 (ORG-01 … ORG-06) | `NEEDS_TACTICAL_DESIGN` (ORG-03 interim inside S3-1) | S3 |

Invariants carried into every S3 / S4 slice: no authority by default; a role label grants nothing; authority is evaluated for one organisation, one act, one effective time; `Undetermined` waits and is never treated as `Authorised`; belonging lives only in Organisation.

**Exact blockers for Forum and Newsletter:** GOV-04 (moderator / editor authority), GOV-07 (K-7 who may post), ORG-06 (K-4 / T-2: who belongs to which unit, with membership standing forwarded from Membership, D-210).

### 3.4 Membership Forum, Deliberation S5 (owner: Deliberation)

- **Accepted baseline:** D-150 … D-161, D-158 (notification routing), D-216; forum per unit; read by belonging in the unit or below; hidden contributions preserved, never deleted; moderator authority only from Governance.
- **Tactical model to design (not yet designed):**
  - aggregate `Forum` (one unit, opened / closed; participation rule reference),
  - aggregate `Topic` with its `Contribution`s (append-only; moderation as facts: `Hidden`, `ReviewRequested`, `Restored`),
  - value objects `ForumId`, `UnitRef` (Organisation's published id), `AuthorRef` (= R from R-1, never a user id), `ContributionVersion`;
  - inbound ports: open forum, start topic, contribute, hide, request review; queries: forums I can read, topic page;
  - outbound ports: `BelongingAsAt` (Organisation K-4), `AuthorityCheck` (Governance, moderator and K-7), `ActingRef` (Identity R-1), `NotificationRouting` (D-158);
  - temporal: every check at the act's time; contributions keep their author's standing as at posting; access after transfer or end follows FOR-05.
  - **Never** reads Membership tables or the legacy `members` table.
- **Open business decisions (to be asked when the design reaches them, one at a time):** Q-D1 public reading without an account · Q-D2 restricted groups beyond units and committees · Q-D3 non-members posting · Q-D4 topics: organisation-defined, system, or both · Q-D5 the official-answer marker · N-1 / N-2 notification recipients and defaults.
- **Earliest safe implementation point:** after GOV-04, GOV-07, ORG-06 and I-4 (R-1). A tactical design (EP-01 plan) can be prepared earlier if the Principal authorises design work.

### 3.5 Newsletter and publications, Communication S6 (owner: Communication)

- **Accepted baseline:** D-58, D-151 (editors see counts, not individual subscribers), D-158, D-213. **Legacy sending frozen** (D-310), **enforced in code** (D-312, PBDIGIT-390 / COM-05: `TESTED_AWAITING_REVIEW`, not deployed; after deployment administrators run `php artisan queue:restart`). Transactional e-mail unaffected.
- **Tactical model to design (not yet designed):**
  - aggregate `Series` (scope = Organisation unit, editor capacity from Governance),
  - aggregate `Issue` (draft → reviewed → approved → published; published content immutable, versioned),
  - aggregate `Dispatch` (idempotent per issue; batches; delivery outcomes as facts),
  - `OptOut` per series and per R;
  - outbound ports: `AudienceAsAt` (Organisation K-4 belonging with forwarded standing, evaluated at the dispatch's time), `AuthorityCheck` (editor approval), `ContactAddress` (Identity-held contact, purpose-bound), `MailTransport` (adapter);
  - **fee status is never inferred** (Finance owns it); the old subscriber data is not reused until its purpose is checked (COM-03).
- **Open decisions:** **COM-03 / U-3 legal basis, consent and retention (counsel → Principal)**; COM-06 freeze follow-ups; whether and when legacy sending resumes (only by a Principal act under D-312).
- **Earliest safe implementation point:** after GOV-04, ORG-06, I-4, and the COM-03 answer. Administrator instructions (SMTP / provider, sender domain, queue workers, rate limits, secrets) are written only with an authorised implementation.

## 4. Proposed slices in order (for authorisation one at a time)

| # | Slice | Owner | Depends on | Authority today |
|---|---|---|---|---|
| 1 | **Accept I-3** (package `2026-11-18-identity-i3-acceptance-review-package.md`) | Principal | — | decision |
| 2 | **S3-1b independent review → acceptance** | Principal | — | decision |
| 3 | **S3-1c** persistence, DecisionLog | Governance | 2 | `READY_FOR_AUTHORISATION` |
| 4 | **I-4** (`IdentityBindings` adapter, R-1) EP-01 plan | Identity | 1 | needs D-244 (2) decision |
| 5 | S3-1d AuthorityCheck, OfficeCoverageAsAt | Governance | 3 | `READY_FOR_AUTHORISATION` |
| 6 | S3-1e Membership port wired (closes MEM-05) | Governance → Membership | 5 | `READY_FOR_AUTHORISATION` |
| 7 | M-S1 contract design, then implementation | Membership | 4 | not authorised |
| 8 | S4 tactical design, then slices (root unit, belonging, K-4/T-2) | Organisation | 5, 6 | not authorised |
| 9 | Geography P-1 / P-3 / PL-06, then data load | Platform / Geography | Principal acts | parallel; not authorised |
| 10 | S3-2 K-7 | Governance | 6 | not authorised |
| 11 | Forum S5 tactical design, then FOR-01, FOR-02 | Deliberation | 4, 8, 10 | not authorised |
| 12 | COM-03 answer; Newsletter S6 design, then COM-01, COM-02 | Communication | 4, 8, counsel | not authorised |

### 4.1 Detail for the next implementation slices (3 and 7)

**S3-1c (Governance persistence).** Outcome: Governance facts survive restarts and are ordered in one DecisionLog per organisation. Aggregates unchanged from S3-1a (organs, positions, tenures, resolutions). Adapter: PostgreSQL in the organisation's routed database (PL-01), append-only log, `governanceClosedThrough` as the knowledge horizon. Migration under PL-05 / D-288 (approval control); development and test only until PL-06. Tests: RED repository contract tests on the isolated cluster; idempotency and fingerprint tests; tenant isolation with two organisations. Guide: `developer_guide/governance/`. Administrator instructions: none until a production migration is authorised.

**M-S1 (member's own membership), contract to settle before code.** Query `MyMembership(validOn, asKnownAt)` for the signed-in person in the working organisation:
- person: R from R-1 only; `NotBound` → "not linked to this organisation"; `Ambiguous` / `Unavailable` → "cannot be shown";
- source: C2 `CoverageKnownAt` (coverage, in-force and suspended periods; refusals BOUNDARY_NOT_CLOSED, SOURCE_NOT_LEDGER, CROSS_ORGANISATION → "cannot be shown", never "not a member");
- additions: the end with its `EndKind` (from the member's history) and pending scheduled resignations (`ScheduledResignationStorePort::forMember`; whether "as known at" can be reconstructed for it is to be checked in design);
- "no membership recorded" only when an authoritative source answered and found none;
- `validOn` and `asKnownAt` always separate; no other person's data; Session B gets contract tests.
No new aggregate is needed (a read over existing ports).

## 5. Decisions for the Principal (only genuine ones)

1. **Accept Identity I-3** for development and test, with conditions C-1 … C-3 carried to production? *Recommended: yes.*
2. **Commission the independent review of S3-1b**, then accept it? It is the gate to S3-1c … S3-1e, which unblock everything else. *Recommended: yes, next.*
3. After 1: **authorise an EP-01 plan for I-4** (no code until that plan is approved)? *Recommended: yes.*
4. Geography, in parallel: **name the first Owner (B-6)**, **file source permissions (P-3)**, **sign the baseline (PL-06)** when ready. No recommendation on who the Owner is: that is yours.

Questions already decided are not asked again (M-S1 order, guard extension, MEM-04 kept uncommitted, residence deferred, the freeze).

## Traceability
D-84, D-93, D-150 … D-161, D-158, D-160, D-210, D-213, D-216, D-219, D-244, D-266, D-267, D-287, D-292, D-295, D-310 … D-326 · register rows ID-*, MEM-*, GEO-*, GOV-*, ORG-*, FOR-*, COM-*, PL-* · `2026-11-13-deliberation-discovery-brief.md` (Q-D1 … Q-D5) · `2026-11-16-frontend-consumer-requirements-membership-geography.md` (M-S1).
