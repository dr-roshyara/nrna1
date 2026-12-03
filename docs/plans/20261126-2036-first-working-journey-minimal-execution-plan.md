# First working journey: minimal execution plan, the Phase 1 master execution plan

| | |
|---|---|
| **Status** | **APPROVED (D-393, 2026-11-26).**<br>**Rev 4 ACCEPTED as the single Phase 1 master execution plan (D-411, 2026-11-27).**<br>• DB-1 … DB-3 decided (D-412 … D-414); **DB-4 open** (the pilot organisation is not yet named).<br>• It is the master plan for Phase 1 (the Minimum Working Capability).<br>• It changes **no slice, no sequence and no decision**.<br>• It authorises nothing: **every slice still needs its own plan and go** |
| **Author** | Session A |
| **Contract** | `docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-technical-contract.md` (TC-1 … TC-10, F-1 … F-16) |
| **Decisions** | D-383 … D-410; order D-351 (step 2 → step 3), D-356 |
| **Decision brief (rev 4)** | `docs/publicdigit/architecture/reviews/2026-11-27-first-working-journey-phase-1-decision-brief.md`: PQ-2, the two D-392 rules, C-1 |
| **Supersedes (as the working plan)** | `docs/architecture/brainstorming/20261126_2141_minimum_capability_path.md`: brainstorming. Its journey and scope guards are adopted here (§1, §8). **Its slice labels S-2b … S-5 differ from D-393 and are NOT used** (§9) |
| **Rev 2 (2026-11-26)** | PDR-1 decided as **D-392**; S-2 split into **S-2a (G-4 attestation)** and **S-2b (G-5 determination)**; the member-number policy added as a gate before S-3 and S-5 |
| **Rev 3 (2026-11-26)** | **D-396:** the S-2a row is split into **S-2a-1** (recording), **S-2a-2** (read side and authority answer) and **G-2** (D-391 citation and notice). D-397 … D-399 give the G-4 contract. No other slice or sequence changes |
| **Rev 4 (2026-11-27)** | **The master-plan layer:**<br>• the journey's acceptance criteria (§1);<br>• four states (§2);<br>• evidence-backed statuses (§3);<br>• the prerequisite gates that decisions already name but the slice table did not show (§4);<br>• the dependency graph (§5); the decision blockers (§6); the per-slice acceptance evidence (§7); scope exclusions (§8);<br>• **one current next step** (§10).<br>**S-2a-1 accepted (D-402); S-2a-2 accepted and merged (D-410)** |

## 1. The objective and its acceptance criteria
**The smallest path to the first legitimate Newsletter R1 send at the root unit:**
1. a founded organisation;
2. a bound registrar;
3. an attested register, imported add-only;
4. in-force members with contacts;
5. a designated, bound editor.

**Phase 1 is achieved only when this scenario runs end to end, with evidence:**

| # | Criterion | Delivered by |
|---|---|---|
| A-1 | An organisation is founded with its authoritative facts (root unit, calendar, existence) | Platform founding; PL-13 P1, P2 |
| A-2 | Its founding registrar is recorded from evidence, is **able to record**, and **can sign in** | S-1 (+ G-1 binding); S-6 |
| A-3 | An attested register package is recorded as an immutable fact | S-2a-1 |
| A-4 | The attestation is read and answered through the approved Governance capability, **citing exactly one part** | S-2a-2 |
| A-5 | **Conflicting attestations of one package are refused** before execution | the by-package read (D-403) and S-5 |
| A-6 | Members whose statutes say membership does not expire are in force, **not lapsed** (no "empty audience", D-384) | S-2b (G-5), S-4 |
| A-7 | The organisation holds the minimum person and contact data (the contact address, never the login address) | S-3 |
| A-8 | Eligible memberships are created add-only. **Ambiguous, conflicting or unreliable rows are held** and resolved under an audited rule | S-3, S-4, S-5 and the D-392 rules |
| A-9 | Membership results and standing can be observed through an authorised read side (no second Membership authority) | **MEM-12 + K-4** (D-491, 2026-12-03: MEM-12 delivers Membership's authoritative standing read; Organisation's K-4 delivers the consumer-facing composition and contract; S-7 re-proves the consumer journey end to end) |
| A-10 | A legitimate editor is designated, and can sign in | editor designation (exists, S3-1d-2), S-6, and G-2 if self-designated |
| A-11 | The editor creates and sends Newsletter R1; **recipients are derived from authoritative Membership standing** at the send's τ; delivery is traced; failure is never reported as success | S-7 (Communication; D-367) |
| A-12 | Throughout: organisation isolation, authority, privacy, context ownership. **The Architecture suite shows no new failure beyond the 4 known PBDIGIT-358 ones** | every slice |

## 2. Status model (four states)
- **DONE:** accepted (a D-number), merged, with evidence, usable by the journey.
- **ACTIVE:** the currently authorised and bounded work (a go has been given).
- **BLOCKED BY DECISION:** waiting for a Principal decision before it can even be planned or authorised.
- **NOT AUTHORISED:** future work. It needs discovery, a plan, a review and a go.

**One question for every slice:** *does it create the next necessary capability of this journey, and can we prove that it works?*

## 3. Slices and status (the D-393 slice table, unchanged in content; statuses added)
| Slice | Purpose | Context | Depends on | Status (rev 4) and evidence |
|---|---|---|---|---|
| **PL-13 P1** | the organisation calendar core | Organisation | — | **DONE** (D-394, merge `bef21b3a6`) |
| **S-1** | **G-1: the `RecordingAuthorityPort` adapter** (the founding registrar may record) | Governance | none | **DONE as an adapter** (D-395, merge `8eb3aab7b`). **Not bound:** `FiledDocuments` has no adapter in `app/` (gate GB-1, §4) |
| **S-2a-1** | **G-4 "attest register package" recording only** (D-387, D-397 … D-399) | Governance | S-1 | **DONE** (D-402, merge `18da41b08`) |
| **S-2a-2** | **G-4 read side:** the citation-specific lookup and the `record-attested-membership` authority answer (D-403 … D-409) | Governance | S-2a-1 | **DONE** (D-410, merge `7d029ebaf`) |
| **G-2** | the D-391 citation and notice safeguard (self-designation) | Governance | S-1 | **NOT AUTHORISED.** Needed if the registrar records a designation naming themselves |
| S-2b | **G-5 "standing determination"** part (D-390): a **separate part** with its own evidence (filed statutes fingerprint and clause), cohort and lifecycle (TC-7). **It prevents the empty audience (D-384)** | Governance | S-1; cites G-4 rows | **NOT AUTHORISED** |
| S-3 | the Organisation person record (with the D-392 organisation-local member number) and contacts (TC-8); `IssueReference` integration; Organisation persistence | Organisation (+ an Identity call) | PL-13 P1 (done). Shares the Organisation persistence and migration path with P2, so the two need coordinating; **no ordering is decided** | **NOT AUTHORISED.** The member-number rule is decided (D-413: never reused as identity) |
| S-4 | Membership `RecordAttestedMembership` (add-only; refuse when a Member exists; attested provenance with a basis reference), **consuming** the S-2a-2 answer | Membership | S-2a-2 (done); **PL-13 P3 delivered** (D-406, R4-8) | **NOT AUTHORISED** |
| S-5 | the Organisation import coordinator: package, snapshot, execution, resumption, report; correspondence per D-392; held rows and their audited resolution; **cites exactly one attesting part, verifies both fingerprints, and refuses conflicting attestations** (D-397, D-398, D-403) | Organisation | S-2a-2, the by-package read (GB-4), S-2b (where termless rows exist), S-3, S-4, MEM-12 | **NOT AUTHORISED.** The held-row rule is decided (D-414: data problems → a new attested package; correspondence → the registrar's audited decision) |
| S-6 | I-6 + Platform founding step 6 (the registrar's first sign-in) | Identity, Platform | C-1, an I-6 go | ~~BLOCKED BY DECISION~~ **Amended 2026-11-27:** DB-4 / C-1 resolved by **D-427** (a synthetic pilot; I-6 go for dev/test) with the **D-428** safeguards. **Plan Rev 1:** `docs/plans/20261127-1730-s6-…-plan.md` (story PBDIGIT-419), awaiting approval |
| S-7 | Newsletter R1 (its own EP-01 plan; D-367; epic PBDIGIT-406) | Communication (new) | S-5, S-6, PL-13 P3, `sendNewsletter` | **NOT AUTHORISED** (the context does not exist; PBDIGIT-406 is `BLOCKED_BY_DEPENDENCY`) |
| (cond.) | G-3: claims officer and `manage-claims` (D-386) | Governance | S-1 | **NOT AUTHORISED**; only if other officers must sign in |

## 4. Prerequisite gates (already named by decisions or the contract; shown here so the plan is complete)
| Gate | What | Source | Needed before | Status |
|---|---|---|---|---|
| **GB-1** | **G-1 binding:** a `FiledDocuments` adapter and a development/test provider binding, so the founding registrar can record outside tests | S-1 (F-11, TC-7) | any real recording (A-2, A-3) | **NOT AUTHORISED** |
| **GB-2** | **record PQ-2** (the day-ordinal origin; approved as option A, unrecorded) | PL-13; D-406 | PL-13 P3 | **DONE (D-412):** `Day` counts from 0001-01-01, non-negative |
| **GB-3** | **PL-13 P2** (the organisation store) and **P3** (`CalendarDate` → `Day`, the organisation's "today") | PL-13 plan v4.1; D-356 | P3: S-4 and S-7. P2: coordinated with S-3 (a shared persistence path) | **NOT AUTHORISED** |
| **GB-4** | the **by-package read**: conflict detection across attestations | D-403 | S-5 | **NOT AUTHORISED** |
| **GB-5** | **the Membership read contract MEM-12**: "identical facts" and the standing projection | TC-3, TC-9 #4 | S-5; A-9 | **NOT AUTHORISED** |

## 5. Dependency graph (capabilities; arrows read "is needed by")
```
PL-13 P1 [DONE] ──▶ P2 ··· (shared persistence path) ··· S-3 ─┐
PQ-2 (record) ──▶ P3 ──▶ S-4 ──────────────────────────────┤
                    └──────────────────────────────────────┼──▶ S-7 Newsletter R1 ──▶ Phase 1 acceptance
S-1 [DONE] ──▶ GB-1 binding ──▶ (real recordings)           │
S-1 ──▶ S-2a-1 [DONE] ──▶ S-2a-2 [DONE] ──▶ S-4 ──▶ S-5 ────┤
                     └──▶ S-2b (G-5) ──────────────▶ S-5    │
GB-4 by-package read ──────────────────────────────▶ S-5    │
GB-5 MEM-12 ───────────────────────────────────────▶ S-5    │
S-3 ───────────────────────────────────────────────▶ S-5    │
C-1 ──▶ S-6 (I-6 + founding step 6) ───────────────────────┤
G-2 (if self-designation) ──▶ editor bound ────────────────┘
```

## 6. Decision blockers (the Principal's; brief `2026-11-27-first-working-journey-phase-1-decision-brief.md`)
| Id | Question | Blocks |
|---|---|---|
| DB-1 | Record PQ-2 (the day-ordinal origin) as approved? | **Decided: D-412** |
| DB-2 | The member-number uniqueness and reuse policy (D-392 (2)) | **Decided: D-413** |
| DB-3 | How held rows are resolved, and by whom (D-392 "not decided"; D-388) | **Decided: D-414** |
| DB-4 | C-1: the named pilot organisation and its D-200 (4) risk acceptance | **OPEN:** option A was recommended and accepted, but **the pilot organisation is not yet named**. It still blocks S-6, and so A-2's sign-in, A-10 and S-7 |

## 7. Acceptance evidence required for every slice (the standard set by S-1 … S-2a-2)
- **A plan** with invariants, an independent plan review, Principal decisions where needed, plan acceptance and an explicit go (a D-number).
- **Test-first implementation in its own worktree,** with RED/GREEN evidence that is honestly classified: assertion, missing symbol, placeholder, guard, integration.
- **Tests:** unit; PostgreSQL in the isolated harness (pinned image) where persistence is touched; the architecture guards; a planted fault.
- **Records:** a developer guide; an evidence folder with SHA256SUMS and a reproducible tested-diff hash; administrator instructions only when a runtime requirement exists.
- **Then:** an independent implementation review, remediation, then commit, merge and acceptance, each separately authorised.
- **After the merge, in the main tree:** the Architecture suite with **only the 4 known PBDIGIT-358 failures**, plus the slice's own regressions.

## 8. Scope exclusions for Phase 1 (unless a dependency is demonstrated)
- **Unrelated features:** all Geography features; the Membership Forum; Newsletter S2 and beyond; a general CRM; general identity matching; a universal import platform; analytics.
  - **Amended by D-423 (2026-11-27):** the minimum target is now Membership → Newsletter → a **root-level knowledge-sharing Forum**. That Forum is no longer excluded; it follows Newsletter Release 1 and needs its own Deliberation-context plan and go. Unit forums, notifications, challenges and wider deliberation stay excluded. The rest of this section is unchanged.
- **Beyond the journey's needs:** every Governance query, Membership act or calendar feature the journey does not need; full production readiness of every context.
- **Not here:** fixing the 4 known Architecture failures (tracked, PBDIGIT-358); the legacy newsletter (frozen, D-310, D-312, PBDIGIT-390).

## 9. Note on the brainstorming document
`docs/architecture/brainstorming/20261126_2141_minimum_capability_path.md` relabels the slices as follows. **This plan does not use that numbering.**

| Brainstorm label | Brainstorm meaning | What D-393 calls it |
|---|---|---|
| S-2b | "G-5 package evidence/provenance" | **S-2b = the G-5 standing determination** (D-390), not provenance |
| S-3 | import preparation | **S-3 = the Organisation person record and contacts** |
| S-4 | the Organisation contact capability | **S-4 = Membership `RecordAttestedMembership`** |
| S-5 | Membership execution | **S-5 = the Organisation import coordinator** |
| — | — | **S-6 (I-6), omitted there** |

The brainstorm's journey, scope guards and acceptance scenario are adopted in §1 and §8.

## 10. Current next step (exactly one)
**Discovery and a plan for PL-13 P2/P3 (GB-3).** Discovery only: it needs the Principal's go to begin, and implementation needs its own later go.
- DB-1 … DB-3 are recorded (D-412 … D-414).
- **DB-4 runs in parallel:** the Principal names the pilot organisation. It does not block P2/P3, but it blocks S-6.

Nothing is ACTIVE at the moment.

*History: until D-411 … D-414 the next step read "the Principal decides DB-1 … DB-4, then PL-13 P2/P3 discovery".*

## 11. Risks
- **Decisions before code:** DB-2 … DB-4 block S-3, S-5 and S-6. The journey cannot finish without them.
- **MEM-12 is not built.** Until it is, "identical facts" and the projection are unavailable, and such rows are Held (TC-3).
- **The Newsletter context does not exist.** S-7 is a full EP-01 (PBDIGIT-406).
- **The empty audience (D-384):** without S-2b, termless members start lapsed and receive nothing.
- **Label drift:** prompts must use this plan's slice ids (§9).

## 12. History: the first implementation candidate, S-1 (rev 1 … 3; done, D-395)
- **Why S-1 came first:** the bottleneck (F-11); Governance-internal; no open decision; reuses `RecordingRequest`, `FoundingRegistrar` and `FiledDocuments`.
- **Scope:** an Infrastructure adapter implementing `RecordingAuthorityPort` (TC-7).
- **Tests:** RED first; the bootstrap is never consulted.
- **Acceptance:** no new Architecture failures. **Accepted and merged (D-395).** Binding it is gate GB-1.

## 13. Next actions
1. ~~PDR-1~~ (D-392). ~~PL-13 P1~~ (D-394). ~~Plan approval and S-1~~ (D-393, D-395). ~~S-2a-1~~ (D-402). ~~S-2a-2~~ (D-410).
2. ~~The Principal accepts rev 4~~ (D-411); ~~DB-1 … DB-3~~ (D-412 … D-414).
3. **The Principal names the pilot organisation (DB-4 / C-1).**
4. **The Principal's go for PL-13 P2/P3 discovery** (§10).

**Traceability:** contract TC-1 … TC-10 · D-351, D-356, D-380, D-383 … D-414 · PL-13 plan v4.1 · PBDIGIT-358, PBDIGIT-406 · the brainstorm `20261126_2141_minimum_capability_path.md` (superseded as the working plan) · the decision brief 2026-11-27.
