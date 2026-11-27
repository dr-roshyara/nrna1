# Plan: the minimum Membership capability — decision gate (FWJ-DA, D-436 (3))

**Status:** **DECIDED (D-438, 2026-11-27): Q-M1 … Q-M5 = (a).** Authorised: the S-4 tactical design only (no code) and PBDIGIT-424 (records correction). *(Originally: CANDIDATE.)*
**Story:** FWJ-DA (roadmap row; D-423) · PBDIGIT-401 (attested import, Membership framing) · **Master plan:** rev 4 (`docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`, D-411) · **Directed by:** D-436 (3), D-437 (3); the Principal DDD Architect's review of 2026-11-27 ("prepare … then move decisively into the minimum Membership capability").

Engineering briefing: a367257c6cd242a7989775627bb4f621 (ok; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Membership/Application/Organisational/RecordAttestedMembership.php --path app/Contexts/Membership/Domain/Organisational/AttestedMembership.php --task "S-4: record attested membership")

**How the briefing shapes this plan.** It returned 16 critical items, 1 conflict and 6 gaps from a **non-authoritative** draft package. Items relied on here, read at their source: D-75 (PersonRef per organisation; membership end, access removal and deletion are separate acts), D-160/D-219 (scope and its enforcement), D-162/D-177/D-210 (build-order conditions: no start before the stated design acceptance), D-331 (legacy membership code frozen), D-413. The briefing's conflict K-1 (the register's rows call themselves "working decisions, not ratified" in places) is **not resolved here**: this plan relies only on decisions the Principal has since accepted by number (D-384 … D-437). Its gap G-4 (conflict detection not modelled) is why §3's contradiction list was gathered by inspection.

## 1. Objective (business)
A party or association joins PublicDigit **with the members it already has**. The first members do not apply and are not admitted one by one; the organisation's existing register is **attested** (Governance, S-2a, done) and **recorded as membership** (Membership). Only then can a newsletter reach "members in good standing" (D-161, D-168, D-213 (1)) and a root forum know who belongs. This gate decides **what the first Membership slice is, what it truly waits for, and in what order**.

## 2. Background — the dependency facts (read-only, cited)
Gathered 2026-11-27 (Session A, delegated read-only fact-finding; every fact cited in the sources below). MP = master plan rev 4; RM = roadmap; AUD = `docs/publicdigit/architecture/reviews/2026-11-27-minimum-target-dependency-audit.md` (an earlier audit, decides nothing, partly overtaken by D-424 … D-426).
- **The milestones (MP §1):** objective "the first legitimate Newsletter R1 send at the root unit" (MP:16). **A-2 is met** (D-437). A-1 (founded with root unit, calendar, existence) and A-3/A-4 (attestation recorded/read; S-2a-1/-2 DONE, D-402, D-410) are **delivered but not declared met** by any decision. A-5 … A-11 are open. **No milestone covers the Forum** (D-423 amended only MP §8).
- **The first Membership capability:** D-384 — the first members enter by **attested import** of the existing register; "it is not an admission". D-389 — Organisation coordinates the import, **Membership owns the attested facts**. In the slice ids: **S-4 = Membership `RecordAttestedMembership`**; S-5 = the Organisation import coordinator. Admission (MEM-07, PBDIGIT-402) is `NEEDS_BUSINESS_DECISION` and off the minimum path (AUD:172).
- **S-4's recorded blockers:** not authorised (D-426 (4)); "**PL-13 P3 delivered**" (D-406; review R4-8: the conversion of Membership's 1970-epoch `at` into a Governance ordinal); D-406 (6): the consumer imposes D-205 (1) `effectiveAt` ≤ the recording date; kernel gaps AUD:45-49.
- **Calendar:** the conversion R4-8 names **is P3a `GovernanceDays`** (D-412, D-422), merged; D-426 (2): "the calendar CODE the minimum target needs is complete". **No decision states that D-406's "P3" is met by P3a** (status doc: "may already be met, but that is not decided"). A real organisation "today" waits for D-416 / S-6e (not authorised).
- **Code:** `RecordAttestedMembership` does not exist; `ProvenanceKind::Attested` exists (`app/Contexts/Membership/Domain/Organisational/ProvenanceKind.php:12`); `AdmitMemberHandler` excludes attested history (`…/AdmitMemberHandler.php:51`).
- **After S-4, the path to A-11 still needs:** S-3 (person record, contacts), S-2b (standing determination), GB-4 (by-package conflict read), GB-5 / MEM-12 (standing projection, read side), S-5 (coordinator), S-6e (a "today"), S-7 (Newsletter R1, a new Communication context). All NOT AUTHORISED.

## 3. Findings of the dependency audit (FWJ-DA) — for the Principal
1. **S-4 is genuinely the first Membership capability and is genuinely needed** (D-384, D-389; A-6, A-8 depend on it). No shorter route to "members in good standing" exists in the records.
2. **S-4's calendar dependency is probably already met.** R4-8 requires the conversion Membership `at` → Governance ordinal; that is exactly P3a, merged. What remains is a **recorded ruling** (Q-M2).
3. **One calendar question is genuinely open:** D-205 (1) needs a recording date to bound `effectiveAt`. Whether that date can come from what is already recorded (the attestation's own recorded day, S-2a) or needs the organisation's "today" (S-6e) is a **tactical-design question** for S-4 (Q-M3). It decides whether S-6e must come before S-4.
4. **The rest of the path to A-11 is long** (S-3, S-2b, GB-4, GB-5/MEM-12, S-5, S-6e, S-7). Each item should be challenged against the target **when its turn comes**, not all now; candidates to challenge are named in Q-M4.
5. **The records disagree in twelve places** (the master plan still calls DB-4 open and GB-3 not authorised; the "PL-13 P3" wording survives in five places after D-425/D-426 split it; Newsletter and Forum dependency statements conflict between RM, MP and the epics; MEM-12 has two scopes; PBDIGIT-401 predates D-387 … D-414; and others). They mislead the next planner. **A documentation-only correction** is recommended (Q-M5).

## 4. Strategic DDD (for S-4)
- **Owner:** Membership (the attested membership facts, D-389). **Affected:** Governance (the attestation, read through its published interface, S-2a-2), Organisation (the coordinator S-5 calls S-4 later; not needed to build S-4). **Published language:** S-4 consumes Governance's attestation read (existing); it publishes nothing new until S-5. **Ownership change:** none. **Context map:** unchanged.
- **Canonical discovery:** reuse `ProvenanceKind::Attested`, the Membership ledger's append path (`DecideAndAppend`), `IdempotencyKey`, `CommandOutcome`; Governance's attestation read (S-2a-2) and `GovernanceDays` (P3a). Nothing new is modelled before the S-4 tactical design.

## 5. Scope of this gate
In: deciding the first Membership slice, its calendar dependency, the order of the next steps, and a records correction. Out: any implementation; admission (MEM-07); the Newsletter and Forum designs; S-6c-2b; production.

## 6. Risk tier
`npm run engineering-path:classify` on S-4's intended paths (`app/Contexts/Membership/Application/Organisational/RecordAttestedMembership.php`, `app/Contexts/Membership/Domain/Organisational/AttestedMembership.php`, `app/Contexts/Membership/Infrastructure/Providers/MembershipServiceProvider.php`, `tests/Unit/Contexts/Membership/RecordAttestedMembershipTest.php`, `tests/Architecture/MembershipAttestedRecordingTest.php`): **R2** (plan required) — Domain and Application files and an architecture guard. The S-4 tactical plan will reclassify its final paths.

## 7. Decisions needed (the Principal; each with my recommendation)
- **Q-M1 — the first Membership capability.** **(a, recommended)** S-4, `RecordAttestedMembership`: Membership records the members of an attested register as attested membership facts (D-384, D-389). Admission stays off the minimum path. (b) Start with admission (MEM-07) — needs business decisions first.
- **Q-M2 — D-406's "PL-13 P3 delivered".** **(a, recommended)** Rule it **met by P3a** (`GovernanceDays`, merged; D-426 (2)), because R4-8's stated need is exactly that conversion. (b) Keep it open until P3b.
- *(Correction, 2026-11-27, from the S-4 design's fact-finding: the "attestation's recorded day" named below does **not** exist; Governance exposes only `decisionDay`, `effectiveDay` and `closedThrough`. See the S-4 plan `docs/plans/20261127-2254-s4-record-attested-membership-tactical-design-plan.md` §2 and T-1.)*
- **Q-M3 — the recording date for D-205 (1).** **(a, recommended)** Authorise the **S-4 tactical design** (an EP-01 plan, test list first, no code) and let it answer whether the bound can use already-recorded dates (the attestation's recorded day, S-2a) or needs S-6e; if S-6e is needed, the plan says so and S-6e comes first. (b) Decide now that S-6e comes before S-4.
- **Q-M4 — the rest of the path to A-11.** **(a, recommended)** Challenge each later item against the target **when it is planned**, starting with these candidates: is **GB-4** (conflicting attestations, A-5) needed for a first pilot with a single attested register? Can **S-5** start as a thin coordinator for one package? Is **GB-5 / MEM-12** needed for the first send, or only the standing read S-2b gives? Each answer is its own decision. (b) Run the full audit of all items now.
- **Q-M5 — the twelve contradictory records.** **(a, recommended)** Open backlog item **PBDIGIT-424** (records correction, documentation only: master plan rev 4 status lines, the "P3" wording, the Newsletter/Forum dependency statements, MEM-12's two scopes, PBDIGIT-401's framing, the status doc's stale lines) and do it as one small documentation commission. (b) Leave them.

## 8. Task checklist
- [x] Dependency facts gathered (read-only, cited) — §2
- [x] Engineering briefing obtained and recorded
- [x] Risk tier classified (R2)
- [x] The Principal decided Q-M1 … Q-M5 = (a): **D-438**
- [x] PBDIGIT-424 written (`docs/publicdigit/backlog/PBDIGIT-424-records-correction-after-the-membership-dependency-audit.md`)
- [ ] On (a): the S-4 tactical-design plan (EP-01; test list; reclassified paths; its own briefing) — no code until approved
- [ ] On Q-M5 (a): PBDIGIT-424 written and done

## 9. Progress
2026-11-27 22:47 — gate written (Session A). Nothing decided.

## 10. Risks
- **R-1:** S-4's D-205 (1) bound needs S-6e after all → the calendar slice moves ahead of Membership. Mitigation: Q-M3 makes the tactical design answer it first, before any code.
- **R-2:** the briefing package is non-authoritative and its conflict K-1 is unresolved → this plan relies only on numbered, accepted decisions.
- **R-3:** the remaining path to A-11 is long → Q-M4 challenges each item at its turn; no item is added without a recorded decision.

## 11. Open questions
Q-M1 … Q-M5 above. No other.

## 12. Next actions
1. **The Principal decides Q-M1 … Q-M5.**
2. On approval: the S-4 tactical-design plan; PBDIGIT-424.

**Traceability:** D-161, D-168, D-205, D-213, D-351, D-384, D-389, D-402, D-406, D-410, D-411, D-412, D-416, D-422 … D-426, D-436, D-437 · R4-8 (`docs/publicdigit/architecture/reviews/2026-11-27-fwj-s2a-2-rev4-delta-review.md:54`) · AUD · roadmap FWJ-DA, MEM-*, FOR-*, COM-* · PBDIGIT-401, 402, 405, 406.
