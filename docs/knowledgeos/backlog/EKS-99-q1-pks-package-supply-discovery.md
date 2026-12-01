# EKS-99 — Q1: PKS package-supply architecture discovery and decision proposal

- **Raised:** 2026-11-27.
- **Source:**
  - S2 contract v1 §4 Q1 ("Location: OPEN"), `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-pks-assessment-and-knowledge-package-contract-v1.md`;
  - the EKS-85 and EKS-97 reviews (refusals everywhere outside the non-authoritative Membership pilot);
  - "Principal DDD Architect Commission — Q1 PKS Package-Supply Architecture Discovery" (2026-11-27).
- **Class:** strategic architecture discovery (PKS supply for EKS).
- **Status (2026-12-01):** **GROUP A DECIDED BY THE PRINCIPAL** (decision record below). Eight rulings are recorded; **O-2 DECIDED 2026-12-01: the Principal**. *Superseded:* O-2 is OPEN (stated by the Principal).
  - **D-Q1-5** is adopted and **in effect** since O-2 was named (2026-12-01). *Superseded:* not in effect while O-2 is open.
  - **D-Q1-8:** preparation of the story and plan is authorised and completed (EKS-118). **The plan was approved (G-1) on 2026-12-02.** *Superseded:* Approving the plan is pending and blocked by O-2. Executing the pilot and creating the package are **not authorised**.
  - Nothing is implemented.

  *Superseded wording (first reply):* "O-2 and D-Q1-8 are not decided". *Superseded:* **DECISION DOCUMENT REVISION 3.1 DELIVERED: text-only correction of the 7 MINOR findings + the MISSING_PACKAGE label (report in its Annex C; self-verified, no review commissioned). Returned to the Principal for the final architecture decision**: `docs/eks/architecture/brainstorming/20261201-0645-eks-99-q1-decision-document-revision-3-1-cap03-knowledge-curation.md`. **Not accepted; nothing ratified, nothing implemented.** *Superseded:* **REVISION 3 (`faf3486d1`) focused re-review: ACCEPT WITH CHANGES** (`docs/eks/evaluation/20261201-eks-99-q1-revision-3-focused-re-review.md`): N-1 and N-2 FULLY RESOLVED, B.2 confirmed, 7 MINOR text-only findings; the reviewer names finding 1 (what the display-only act means, and why it is not reviewed→approved) as needed before the decision. No new MAJOR/BLOCKING. Stopped per the commission: the minor findings are recorded, not corrected (that would extend the commission). Awaiting the Principal. **Not accepted; nothing ratified, nothing implemented.** *Superseded:* **DECISION DOCUMENT REVISION 3 DELIVERED (Correction Round 2; N-1 … N-6 corrected; report in its Annex B), awaiting a focused independent re-review of N-1 and N-2**: `docs/eks/architecture/brainstorming/20261201-0605-eks-99-q1-decision-document-revision-3-cap03-knowledge-curation.md`. Revisions 1 and 2 and both reviews are unchanged. **Not accepted; nothing ratified, nothing implemented.** *Superseded (2026-11-30):* **REVISION 2 (`101fa8479`) independently reviewed: ACCEPT WITH CHANGES** (`docs/eks/evaluation/20261130-eks-99-q1-revision-2-independent-review.md`; F-1 to F-11 resolved except a D-Q1-1 residue of F-1 and a partial F-2; new: 2 MAJOR, N-1 act-record designation and display under Path A, N-2 D-Q1-1 not separable from D-Q1-6; 4 MINOR). Stopped per the commission (material new findings); awaiting the Principal's decision on a second correction round. **Not accepted; nothing ratified, nothing implemented.** *Superseded:* **DECISION DOCUMENT REVISION 2 DELIVERED, awaiting a fresh independent review** (Correction Round 1, all 11 findings addressed; correction report in its Annex A): `docs/eks/architecture/brainstorming/20261130-2254-eks-99-q1-decision-document-revision-2-cap03-knowledge-curation.md`. Revision 1 (`cbab2c102`, the file previously called a "decision brief") is kept unchanged as history. **Not accepted; nothing ratified, nothing implemented.** *Superseded:* **DECISION DOCUMENT REVISION 1 DELIVERED (`cbab2c102`); independent review: REVISE** (`docs/eks/evaluation/20261130-eks-99-q1-decision-document-independent-review.md`; 1 BLOCKING (the pilot depends on S2 amendments and the element-10 pull-forward that the document says it avoids), 6 MAJOR, 4 MINOR). Stopped per the commission; awaiting the Principal's decision on a correction round. **Nothing ratified, nothing implemented.** *Superseded:* **DECISION BRIEF DELIVERED, awaiting the Principal**: `docs/eks/architecture/brainstorming/20261130-2359-eks-99-q1-decision-brief-cap03-knowledge-curation.md`. It frames Q1 as building the existing **CAP-03 Knowledge curation**, recommends ratifying revision 3 per its review (PD-10 as integrity only), PD-4 → L-PORTAL (reversing revision 3, per QS-1/QS-2), and proposes the Organisation pilot. Commissioned after EKS-117 acceptance (R-102 sequencing). *Earlier:* **REVISION 3 DELIVERED (`549a74223`); independent review: ACCEPT WITH CHANGES** (`20261128-1000-eks-99-q1-revision-3-independent-review.md`; 3 new MAJOR QS-1 … QS-3, no BLOCKER). Stopped per the commission (new MAJOR). Awaiting the Principal's decision; **nothing ratified.** *Superseded:* REVISION 3 DELIVERED (2026-11-28); fresh independent review pending. Commission "EKS-99 Q1 Targeted Revision 3" (the Principal returned revision 2 in full): proposal revision only. *Superseded:* REVISION 2 DELIVERED (`e62cf705d`); independent review: ACCEPT WITH CHANGES (`20261128-0900-eks-99-q1-revision-2-independent-review.md`; 3 new MAJOR QR-1 … QR-3, no BLOCKER). Stopped per the commission (new MAJOR). Awaiting the Principal's decision; **nothing ratified.** *Superseded:* REVISION 2 DELIVERED (2026-11-28); fresh independent review pending. Commission "Principal DDD Architect Commission — EKS-99 Q1 Narrow Revision": proposal revision only; no implementation, no promotion. *Superseded:* PROPOSAL DELIVERED; independent review: RETURN FOR REVISION (`20261127-2359-eks-99-q1-independent-review.md`; narrow revision, not new discovery). Awaiting the Principal's decision; **nothing ratified.** *Superseded:* IN PROGRESS: AUTHORISED 2026-11-27: **discovery and decision proposal only.** No implementation, no package promotion, no change to the briefing engine, the classifier, the bindings or the hook. No ratification. *Same decision:* EKS-97 ACCEPTED; EKS-98 DEFERRED.

## Principal decision record: Group A (2026-12-01)
**Basis:** decision document revision 3.1 (`fe6188003`, `docs/eks/architecture/brainstorming/20261201-0645-eks-99-q1-decision-document-revision-3-1-cap03-knowledge-curation.md`, §22), facilitated per "Principal DDD Architect Commission — EKS Decision Facilitation Round 1".

**The Principal's reply, verbatim:**

> D-Q1-1 ratify · D-Q1-2 portal · D-Q1-3 adopt · D-Q1-4 pilot-only · D-Q1-5 adopt
> D-Q1-6 A, record = ARB rulings log · D-Q1-7 carry · O-2 <person's name> · O-3 allow bounded
> D-Q1-8 authorise / defer

**Rationale:** the Principal adopted the revision 3.1 recommendations and stated no further rationale.

**Applies to every ruling:** per revision 3.1 §22, no ruling authorises implementation, software, a contract change, an OWNERS change, package promotion or migration.

| ID | Kind | Ruling (as given) | Scope established | Explicitly excluded | Owner | Next step | Separate commission needed? |
|---|---|---|---|---|---|---|---|
| D-Q1-1 | decision (ratification) | **ratify** | Revision 3's five principles P-A … P-E become accepted constraints on later EKS-99 decisions and on the pilot plan. All PDs except PD-4 stay **deferred**, as listed in revision 3.1 D-Q1-1 | ratifying any PD; any ID | Principal | — | — |
| D-Q1-2 | decision | **portal** (L-PORTAL, `docs/knowledge/portal/packages/`) | the home for a future pilot package. **Consequent prerequisites (not authorised):** the portal README amendment (peer reviewer + ARB / Chief Architect), including the status relation of revision 3.1 §16 (vi); DEC-1 §8 read as conditional | amending the README; creating or moving any package; migrating the Membership pilot | Principal; README: its owner per OWNERS | README amendment, when a pilot is authorised | yes (README) |
| D-Q1-3 | decision | **adopt** | the CAP-03 operating model (revision 3.1 §7–§11) governs a future pilot plan | building, running or staffing anything; any claim that CAP-03 is operational | Principal | — | — |
| D-Q1-4 | decision | **pilot-only** | the selection review is a review condition on the pilot package only, written into the pilot plan, with the Knowledge Manager's concurrence; `lifecycle.md` unchanged | any lifecycle change; wider adoption | Principal; concurrence: Knowledge Manager | concurrence recorded in the pilot plan | — |
| D-Q1-5 | decision | **adopt** | triggers (b), (d), (e) as human duties, Organisation pilot only | automation; other contexts | Principal | **IN EFFECT** since O-2 was named (2026-12-01); (b) and (e) are owned by the Principal. *Superseded:* BLOCKED until O-2 is decided | — |
| D-Q1-6 | decision + designation | **A, record = ARB rulings log** | Path A: strict S2 v1; end state "reviewed + display-only act" (revision 3.1 §12 definition and `status` convention). **The ARB rulings log (`engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md`) is designated as the record for the display-only act.** The pilot package is never `approved` | integrity or authenticity checks; any approval state; package-level authority; any contract or lifecycle change; Path B | Principal | — | — |
| D-Q1-7 | decision (handling) | **carry** | K-1 is carried for the pilot under the partial dual-reading rule of revision 3.1 §13A (in `conflicts[]`, plus the Reading-B set in `criticality_depends_on`) | deciding K-1; settling any row's authority | Principal (K-1 itself: a product act) | — | — |
| O-3 | prerequisite (permission) | **allow bounded** | AI may extract evidence, propose the selection, check completeness and draft review material | AI performing the selection review or the display-only act; those stay with a named human | Principal | — | — |
| **O-2** | prerequisite (a named person) | **DECIDED 2026-12-01: the Principal** ("O-2: me"). D-Q1-5 is now in effect for the Organisation pilot. *Superseded:* OPEN, stated by the Principal: "O-2 open · start Group B" | — | inferring a person from OWNERS | Principal | — |
| **D-Q1-8** | authorisation | **AUTHORISE** — the Principal, in a follow-up message: "Authorise D-Q1-8 — preparation of the CAP-03 pilot story and plan". *(The first reply had carried both options.)* | preparation of the pilot story and plan only: EKS-118 and `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md` | running the pilot; creating the package; the PublicDigit product story. **The earlier gate is reconciled:** O-2 still blocks plan **approval** and execution, not preparation | Principal | the Principal names O-2, then approves or returns the plan | the pilot runs only on plan approval |

**Dependency check:**
- D-Q1-2, D-Q1-3, D-Q1-4, D-Q1-6, D-Q1-7 and O-3 are satisfied.
- D-Q1-5 is blocked by O-2.
- D-Q1-8 is authorised for preparation (done: EKS-118 and its plan). Plan approved (G-1, 2026-12-02). *Superseded:* Plan approval is blocked by O-2.

## Purpose
EKS can consume **authoritative, traceable, maintained and sufficiently fresh** knowledge for bounded-context work. Today it can only consume one non-authoritative pilot, named by hand. This story produces the evidence and an ADR-level proposal for the Principal to ratify or reject.

## Deliverables (the commission's §5)
1. A discovery report.
2. An option analysis.
3. A proposed supply architecture.
4. A proposed governance model.
5. An ADR-level decision proposal, with proposed decisions, rejected options and open questions.
6. A Membership transition proposal.
7. A risk register.
8. An independent read-only review, with its findings recorded by severity and disposition.

## Constraints
- Reuse first; no parallel authority or registry without justification.
- Hexagonal boundaries preserved.
- Fail closed.
- Evidence, inference, recommendation and proposed decision kept separate.
- Open questions preserved.
- The Membership pilot is not authoritative.
- No push.

## Method notes
- **No code is written,** so test-first does not apply, and there is no developer guide: no implementation step happens. The proposal states how each future implementation slice would be test-first.
- **Methodology freeze:** this is not a protocol refinement. PublicDigit implementation exposed a genuine deficiency: the briefings are refused or non-authoritative outside the pilot.
- **Relation to the LCOM4 gap (corrected, QF-13/QR-15):** EKS-86 is blocked on the canonical LCOM4 decision (D-S3-4), not on Q1. Q1 is upstream only of EKS-86's use outside Membership. *Superseded wording:* "Q1 is upstream of it."

## Outcome (2026-11-27)

**Proposal:** `docs/eks/architecture/brainstorming/20261127-2345-eks-q1-pks-package-supply-proposal.md` (`3d14ccce1`).

**Review: RETURN FOR REVISION.** 10 MAJOR, 5 MINOR, 1 NIT. No BLOCKER.

**Accepted in principle by the reviewer:**
- packages are not a source of authority;
- the EKP lifecycle and OWNERS are reused;
- the product supplies packages to a product-independent EKS;
- a deterministic validator;
- Membership is a separate commission.

**Revision conditions** (QF-1 … QF-9, QF-11):
- **QF-1 … QF-3:** PD-4's location analysis omitted the Constitution's own `portal/packages/` placement, overstated the portal's lint cost (M-7) and misread R-101 as a placement rule. *The author confirmed all three against the sources.*
- **QF-4:** PD-7 would refuse the pilot.
- **QF-5:** PD-6's freshness signal is imprecise (one 446 KB source), incomplete (`external_dependencies` changed) and has unspecified history edge cases.
- **QF-6:** PD-1's reasoning; the generated → derived transition after human review is missing.
- **QF-7:** supersession and revision drafts collide with the one-package-per-context engine, whose first malformed package refuses every request.
- **QF-8:** `approved` is self-declared, with no approval reference.
- **QF-9:** EKP vocabularies must be product inputs, not EKS constants.
- **QF-11:** the Membership re-scan must cover the full record (now D-439, including the Membership decisions D-438/D-439), and the performer must be named.

**EKS-86:** stays blocked on the **canonical LCOM4 decision** (D-S3-4), not on Q1. Q1 gates only EKS-86's use outside Membership. *The proposal's §12 overstated this* (QF-13).

**The author's disagreements with the review:** none. The findings are accepted as stated.

## Stop
After the proposal and the independent review are recorded. The Principal ratifies or rejects.

## Revision 2 (2026-11-28)

**Commission:** "Principal DDD Architect Commission — EKS-99 Q1 Narrow Revision": proposal revision only.

- **Revision 2:** `e62cf705d`. Its §0 maps QF-1 … QF-16 to changes. It adds PD-10 (approval reference), PD-11 (supplied set ≠ stored set) and PD-12 (product vocabularies as inputs).
- **Independent review: ACCEPT WITH CHANGES** (`20261128-0900-eks-99-q1-revision-2-independent-review.md`, verbatim).
  - QF-1, QF-6 and QF-8 are only partly resolved; the others are resolved.
  - **New MAJOR:**
    - **QR-1:** the PD-4 matrix omits DEC-1 §8, the Documentation Roots ADR, R-40 and a `docs/publicdigit` option.
    - **QR-2:** the `APPROVAL_UNVERIFIED` refusal is history-dependent and its scope is unspecified.
    - **QR-3:** the caller can extend or override the npm-script inputs.
  - 10 MINOR and 5 NIT findings.
  - **Partial ratification is possible:** the principles, plus PD-1, 2, 3, 5, 6, 8, 9, 11 and 12 (some with conditions), and PD-7's dimensions without its refusal clause.
- **Author's confirmation of the review:**
  - QR-6 confirmed: `test_refs` had 0 commits; E-16's "1" was wrong.
  - QR-1's DEC-1 §8 point confirmed.
  - No disagreements.
- **Stop:** the commission says to stop on a new MAJOR finding, so no corrective revision 3 was started.
- **No implementation, no package promotion, and no change to the pilot, the sources, the engine, the hook or the bindings.**

## Revision 3 (2026-11-28)

**Commission:** "EKS-99 Q1 Targeted Revision 3" (the Principal returned revision 2 in full).

- **Revision 3:** `549a74223`.
- **Independent review: ACCEPT WITH CHANGES** (`20261128-1000-eks-99-q1-revision-3-independent-review.md`, verbatim).
  - **QR-2** is resolved: HEAD-only approval verification, downgrade instead of refusal, selected context only.
  - **QR-1, QR-3, QR-5, QR-13 and QR-18** are partly resolved.
  - **New MAJOR:**
    - **QS-1:** placement tilts again. R-101 §1 was used as a placement text, against R-101 §5 and revision 2's own QF-3 correction. The L-PKS recommendation fails R-37 and DEC-1's burden of proof.
    - **QS-2:** the "distinct name" is a terminology workaround. S2 v1 itself calls the artefact a "Knowledge Package".
    - **QS-3:** PD-10 proves integrity, not authenticity. A committing agent can produce a verified approval.
  - 9 MINOR and 1 NIT findings.
  - **Most of the proposal can be ratified now** (the review's §6 draft). PD-4 should be decided on the reviewer's corrected question. PD-10 should be ratified only as an integrity and traceability control.
- **Author's confirmation of the review:** QS-1, QS-2 and QS-12 spot-checked and confirmed. No disagreements.
- **Stop:** the commission says to stop on a new MAJOR finding, so revision 4 was not started.
- **No implementation and no promotion.**

## Principal decision (2026-11-28, Principal Review — EKS-100, Q-5)
**HELD.** No ratification and no implementation pending operational evidence from EKS-100 (E-4 `MISSING_PACKAGE` and E-10). If a material need emerges earlier, the evidence is presented for a separate Principal decision. Revision 3 and its review stand as the record.
