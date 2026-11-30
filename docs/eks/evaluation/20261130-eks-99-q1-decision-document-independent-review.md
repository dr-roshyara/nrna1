# EKS-99 Q1 decision document (revision 1, cbab2c102) — independent review

- **Reviewer:** independent read-only agent (kos-theory-reviewer), fresh context, no file changes
- **Recorded:** verbatim; sha256 of the body below the rule: `e7444a19c6301d23f16fc9cafc6d920b569ee3371bbe729d1520463da57a2ee0`
- **Verdict:** REVISE (1 BLOCKING, 6 MAJOR, 4 MINOR)

---

**Verdict: REVISE.** The CAP-03 operating model itself (§7–§12, §16) is sound and reuses what exists. But the document breaks its own "no contract change" exclusion without saying so, its pilot cannot reach `approved` under the decision it recommends, and several [V] claims are inaccurate.

I reviewed `docs/eks/architecture/brainstorming/20261130-2359-eks-99-q1-decision-brief-cap03-knowledge-curation.md` at cbab2c102. I modified no files.

## Findings

**1. BLOCKING: the pilot needs contract changes the document says it avoids.**
- *Evidence:*
  - Revision 3 §6 (`20261127-2345-eks-q1-pks-package-supply-proposal.md:271–275`) classifies three things as contract changes: a package-level `authority` field (S2 v1.x amendment), an `approval` reference (v1.x amendment), and naming the owner through OWNERS (a v2 pull-forward of element 10, "needs explicit acceptance"). It adds (l.280) that "The amendments need a separate acceptance act (ID-12)".
  - S2 element 10 is "Option A: none" (S2 l.84 region). The pilot package's owner line confirms "no named maintainer" (pilot l.136).
  - The document still relies on all three: §8.2 `authority: generated`, §8.5 and §9 the OWNERS owner named in the act, and AC-1 and AC-3. AC-1 calls this "S2 v1 shape" and AC-7 says "no … contract change".
  - D-Q1-1 ("ratify revision 3") carries these amendments in without listing them.
- *Required change:* list every S2 amendment and pull-forward that D-Q1-1 or the pilot depends on. Either keep the pilot strictly within S2 v1 (no package `authority`, no named maintainer) or name the ID-12 act as a prerequisite that this commission excludes. Make AC-1 and AC-7 consistent.

**2. MAJOR: the pilot cannot become `approved` under the draft decision it recommends.**
- *Evidence:*
  - The review's §6 draft (`20261128-1000-…-independent-review.md:189`) says: "Until PD-10 is implemented, approval is display-only (V-2) and never 'approved'."
  - The same draft designates the ARB rulings log as the approval record (l.195). The document drops that designation.
  - §15.6 and AC-3 nevertheless require reviewed → approved, while §18 and §19.4 make the PD-10 software optional.
- *Required change:* either make PD-10 implementation (ID-2/ID-3) an explicit, separately authorised prerequisite of AC-3, or restate the pilot's end state as "reviewed + display-only approval act". Restore the approval-record designation.

**3. MAJOR: the Organisation evidence rule conflicts with the source's own status, and K-1 is never mentioned.**
- *Evidence:*
  - The decision record the pilot would rely on (E-9) is headed "PROPOSED discovery evidence. Not accepted, not ratified" (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-…md:3`).
  - §13A says proposals may never be critical items, and §15.2 says "Cite only accepted sources". On those rules the record's rows are inadmissible, or the rule is silently relaxed.
  - K-1 (the unresolved authority conflict over the decision record) appears nowhere in the document (grep: 0 hits). Revision 3 accepts the record as an approval source "only after K-1 is decided" (l.237).
- *Required change:* state K-1 as a pilot precondition or open question, and say how row authority is treated "as the source states it" under §13A.
- *Also:* "162 lines naming Organisation" is a case-sensitive grep count over a record that is about Organisation. It tells you nothing about how many Organisation decisions there are. Drop it or relabel it.

**4. MAJOR: E-10 is false; knowledge-lint does read YAML packages.**
- *Evidence:*
  - `scripts/knowledge-lint.php:368–378` registers the `knowledge_id` of every `portal/packages/*.yaml`.
  - `knowledge-lint.php:563–571` raises an error for every unresolved `includes`.
  - `scripts/knowledge-graph.php:60–63` labels each package `global`.
  - Revision 3 itself says "lint registers the `knowledge_id`" (l.133), and S2 element 1 says "lint reads it, warn-only".
- *Why it matters:* L-PORTAL places S2 packages exactly where lint and the graph operate. The "Evidence limits" note admits these tooling effects were not re-verified, yet E-10 is labelled [V].
- *Required change:* correct E-10, and state the actual effect of L-PORTAL on lint and the graph.

**5. MAJOR: the placement rationale overstates the review.**
- *Evidence:*
  - §16 says L-PKS was "Rejected per QS-1/QS-2". The review did not reject it. It reframed the question and left both branches to the Principal ("If no: … interpretation of l.87 + ARB act with explicit R-37 override", l.182).
  - The yes-branch requires "Amend the portal README" (l.181). That README is `status: approved, authority: authoritative`, defines the manifest as `includes`-based, and lists the available packages. The amendment is missing from §18, §19 and the decision options.
  - Also missing: the review's reading of DEC-1 §8 l.244 as conditional, and the fact that a purpose-bundle schema and a per-context schema would share one folder and one README.
- *Required change:* label D-Q1-2 as [R] on the corrected question, not as settled by the review. Add the README amendment as a consequence that needs approval under OWNERS (approving a doc requires a peer reviewer plus the ARB / Chief Architect). Address the two coexisting schemas.
- *Assessment:* L-PORTAL is defensible. Constitution l.87 is worded by function, R-101 §5 lists `docs/knowledge` as a PKS location, and S2 l.53 calls the package an extension of the manifest form. But it is a judgement, not a settled conclusion.

**6. MAJOR: the selection review adds a transition guard, not merely "nothing new".**
- *Evidence:*
  - Lifecycle §3 (`_meta/lifecycle.md`) defines the guards for `reviewed` and `approved`. A required "recorded selection review", together with §9's rule that the ARB "never approves without" one, is a new package-specific guard.
  - §12 says only "no new lifecycle state". That is true, but it does not settle the question.
  - OWNERS gives lifecycle governance to the Knowledge Manager.
- *Required change:* present the selection review as a named deviation under PD-2's mechanism for mapped gates, owned by the Knowledge Manager, and label it [P].

**7. MAJOR: D-Q1-4 adopts triggers product-wide, beyond the pilot.**
- *Evidence:*
  - Triggers (b) and (e) assign duties to an "OWNERS owner", but 13 of the 14 product contexts are "(to assign)" (`_meta/OWNERS`). Only adjudication and shared have an owner.
  - Trigger (a) creates a backlog candidate for every `MISSING_PACKAGE` refusal across 14 contexts. That is close to the excluded mass generation, as backlog.
  - Trigger (e) relies on EKS-117 records showing a "missing" item. EKS-117 states that the record "claims nothing about consumption" (`EKS-117…md` measurement boundary) and it cannot show absence. §8.7's "consumption … made visible by EKS-117" has the same problem.
- *Required change:* limit D-Q1-4 to the pilot context. Restate (e) so that it starts only from a review or an EKS-100 row, with the record as supporting data.

**8. MINOR: §18 contradicts itself, and `package check` is folded into the model.**
- §18 says "No new software", then names `package check` and the PD-10 digest as "the only software".
- §7.3 makes `package check` part of the operating model, and "ID-x" should read ID-2.
- *Required change:* keep `package check` and PD-10 outside the model, as dependencies of D-Q1-1, and fix the ID.

**9. MINOR: the noise and recall figures are second-hand and do not match the primary source.**
- "13 of 16" and "36% / 10%" (E-11, E-12, labelled [V]) come from the effectiveness review, where they are marked [D] (l.88, l.135).
- The pilot's own summary says "about 11 of them were irrelevant" (`20261130-pbdigit209-pilot/summary.md:25`).
- *Required change:* relabel these as [D] and note the discrepancy.

**10. MINOR: D-210 is not purely a curation failure.**
- EKS-110's root cause [V] is that the package format "cannot carry, cite or verify a clause from the accepted text" (`EKS-110…md:18–22`), which was fixed by an engine change (per-clause provenance).
- The claim in §10 that the selection review "would have caught" D-210 is [I], not evidence.
- *Required change:* qualify the claim.

**11. MINOR: small accuracy and coverage gaps.**
- *Ownership attribution:* "PKS is product-owned (R-102)" (§6): product ownership is stated in R-101 §3; R-102 only cites it.
- *Missing transition:* §8 omits draft → discovery (Author).
- *Agent as reviewer:* an agent as peer reviewer (§9) reinterprets "roles map to people in OWNERS" and is not covered by O-3. Add it there.
- *Stale backlog:* the EKS-99 backlog still calls this file a "decision brief".

## Verified accurate

- Constitution l.84 and l.87, quoted exactly.
- Capability map l.20–21: CAP-03 "not built", CAP-04 merged into it.
- Lifecycle §2 roles, including reviewed → approved = ARB / Chief Architect, the statuses and the authority values.
- The portal packages: README plus two purpose bundles.
- Organisation at `bounded-contexts.yaml` l.89; 15 product contexts.
- S2 l.53 "extend the existing package-manifest form"; S2 accepted with conditions at `0f3d8ff48` (EKS-80 l.6).
- R-101 §5 (it does not settle placement) and the R-102 wording.
- The quarterly audit belongs to the Knowledge Manager.

## What is sound

- CAP-03 is treated as a governed cycle that reuses the existing lifecycle, roles and capability. It introduces no new capability, agent or lifecycle state, and rejects A2 and A3 with correct reasons.
- EKS stays deterministic and non-interpreting: interpretation is assigned to a curator, and the line between what validators can and cannot prove (§10, §11) is accurate and useful.
- "Approved ≠ authoritative" is preserved (Constitution l.84–85, PD-1).
- Granularity is handled with discipline: G-1 for the pilot, and G-2/G-3 correctly identified as contract and briefing changes and deferred.
- All 23 sections are present. Most are substantive, though §12 is thin.
- The exclusions in §20 and the "Evidence limits" section are honest. Once findings 1–3 are fixed, the pilot is bounded and its criteria are testable.
