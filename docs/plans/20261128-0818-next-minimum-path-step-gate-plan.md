# Plan: the next step on the minimum path after S-4 — decision gate (D-438 Q-M4)

**Status:** **DECIDED (D-442, 2026-11-28): Q-N1 … Q-N4 = (a).** Authorised: the GB-4 tactical design only (no code). *(Originally: CANDIDATE.)*
**Story:** FWJ-DA (D-423, D-438) · **Master plan:** rev 4 (`docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`, D-411) · **Directed by:** D-438 (Q-M4: each later item is challenged against the minimum target when it is planned), D-441 (5).

Engineering briefing: 7b0bfc6f5f844620a41ab87df553fa6b (refused: MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Governance/Application/Organisational/RegisterAttestationsByPackage.php --task "GB-4")

**How the briefing shapes this plan.** The only knowledge package covers Membership; Governance paths are refused (expected). Per the briefing rule, **no architectural answer is invented for GB-4's scope here**: this gate only orders the next steps from numbered decisions; GB-4's own design (if approved) will rest on D-397, D-403 and the S-2a-2 contract documents.

## 1. Objective (business)
The minimum journey's target is the **first legitimate Newsletter R1 send at the root unit** to **members in good standing** (MP:16; D-161, D-168, D-213 (1)). S-4 (D-441) can now record an attested register's members, but **nothing calls it**, no person record or contact exists, and no "today" exists. This gate decides **what comes next, in what order, and what can be dropped**, so the path to the first send is the shortest legitimate one.

## 2. Where we stand (recorded)
- Done for the synthetic pilot: founding and A-2 (D-430 … D-437); attestation recorded and read (S-2a-1, S-2a-2, D-402, D-410); **S-4** (D-441).
- **S-5** (Organisation import coordinator) depends on: S-2a-2 (done), **GB-4** (D-403: "S-5 must not be authorised for execution before" the by-package read), **S-2b** ("where termless rows exist"), **S-3**, **S-4** (done), **MEM-12** (MP:59, MP:71). D-441 (3) adds: S-5 adds the guard "recording date ≤ the organisation's today" once **S-6e** exists.
- **S-7** (Newsletter R1) depends on S-5, S-6 (done for the pilot), PL-13 P3 (met by P3a, D-438), `sendNewsletter` (exists in Governance, AUD:224); its audience is **members in good standing** and its addresses come from Organisation's person profile (**S-3**, D-354).

## 3. The challenge (D-438 Q-M4), item by item
| Item | Needed for the minimum target? | Why |
|---|---|---|
| **GB-4** (by-package conflict read) | **Yes** | D-403 forbids executing S-5 without it; Governance-only, self-contained |
| **S-3** (person record, member number, contacts) | **Yes** | S-5's correspondence (D-392) and S-7's addresses (D-354) |
| **S-6e** (the organisation's "today") | **Yes, before S-5 executes** | S-5's guard (D-441 (3)); S-7's "in good standing today"; D-416 |
| **S-5** (coordinator) | **Yes** | the only caller of S-4 (D-389); a **thin** first version: one package, one snapshot |
| **MEM-12 / GB-5 for S-5** | **No (challenge)** | S-5 needed its "identical facts" read for correspondence; **S-4 now decides already-recorded vs held itself** (D-440 (1)). MEM-12's **standing projection** stays needed — for S-7's audience, not for S-5 |
| **S-2b** (standing determination) | **Not first (challenge)** | MP:59 already scopes it "where termless rows exist". A pilot whose attested register **states terms** does not need it; termless rows are recorded as "no term recorded" (D-390) and are simply not in the audience until S-2b |

## 4. Proposed order
**GB-4 → S-3 → S-6e → S-5 (thin) → MEM-12 standing read → S-7.** S-2b deferred unless the pilot register has termless rows. Each slice keeps its own gate, plan, test-first build, independent review and acceptance. S-3 and S-6e touch different contexts (Organisation, Organisation calendar + Governance) and may be planned in parallel once GB-4 is under way.

## 5. Risk tier (of the recommended first slice, GB-4)
`npm run engineering-path:classify` on GB-4's intended paths (`app/Contexts/Governance/Application/Organisational/{RegisterAttestationsByPackage,PublishedLanguage/PackageAttestationsAnswer,Ports/AttestationsByPackageQuery}.php`, `app/Contexts/Governance/Infrastructure/Organisational/PostgresAttestationsByPackageQuery.php`, the unit and PostgreSQL tests, `tests/Architecture/baselines/published-language.json`): **R2** (plan required). Paths are indicative; GB-4's plan reclassifies its final paths.

## 6. Decisions needed (the Principal; each with my recommendation)
- **Q-N1 — the order.** **(a, recommended)** GB-4 → S-3 → S-6e → S-5 (thin) → MEM-12 standing read → S-7, as §4. (b) S-6e first (it unblocks the most), then GB-4, S-3, S-5.
- **Q-N2 — MEM-12 as an S-5 prerequisite.** **(a, recommended)** Removed for S-5: correspondence uses S-4's own outcomes (D-440 (1)); MEM-12's standing projection is planned before S-7. (b) Keep MEM-12 before S-5.
- **Q-N3 — S-2b.** **(a, recommended)** Deferred: the synthetic pilot's attested register states terms; termless rows stay "no term recorded" and outside the audience until S-2b. (b) Plan S-2b now.
- **Q-N4 — what is authorised now.** **(a, recommended)** The **GB-4 tactical design only** (an EP-01 plan with its test list, resting on D-397 / D-403 / the S-2a-2 contract; no code), including the question D-403 left open: whether C-2 itself must refuse on a conflict. (b) GB-4 design and S-3 design together.

## 7. Task checklist
- [x] Recorded dependencies gathered (§2) and challenged (§3)
- [x] Risk tier classified for the first slice (R2); briefing refused and recorded
- [ ] The Principal decides Q-N1 … Q-N4 (a D-number)
- [ ] On (a): the GB-4 tactical-design plan

## 8. Risks
- **R-1:** the pilot register turns out to have termless rows → S-2b moves up (Q-N3 (b)); the audience would otherwise be empty for them.
- **R-2:** removing MEM-12 from S-5 (Q-N2) is a change to a recorded dependency (MP:59) → it takes effect only through the Principal's decision.
- **R-3:** no knowledge package covers Governance → GB-4's design must consult the governing records directly.

## 9. Next actions
1. **The Principal decides Q-N1 … Q-N4.**
2. On approval: the GB-4 tactical-design plan (no code).

**Traceability:** D-161, D-168, D-213, D-354, D-384, D-389, D-390, D-392, D-397, D-403, D-411, D-416, D-423, D-438, D-440, D-441 · MP:56-71 · AUD:224.
