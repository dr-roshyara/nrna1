# EKS-99 Q1 — Decision document, revision 3.1: the CAP-03 Knowledge curation operating model for PKS supply

| | |
|---|---|
| **1. Identifier** | EKS-99 Q1, decision document **revision 3.1** (a text-only correction of revision 3) |
| **2. Status** | **PROPOSAL, returned to the Principal for the final architecture decision.** No further review was commissioned for 3.1 (bounded self-verification only; Annex C). It enacts nothing: no package is created, moved, renamed or promoted; no contract, lifecycle, authority, OWNERS, renderer or other software change; `.claude/CLAUDE.md` is untouched. **Not accepted.** |
| **Revision history** | <ul><li>**Revision 1:** `cbab2c102`, `20261130-2359-eks-99-q1-decision-brief-cap03-knowledge-curation.md`. Reviewed REVISE (`docs/eks/evaluation/20261130-eks-99-q1-decision-document-independent-review.md`).</li><li>**Revision 2:** `101fa8479`, `20261130-2254-eks-99-q1-decision-document-revision-2-cap03-knowledge-curation.md`. Reviewed ACCEPT WITH CHANGES (`docs/eks/evaluation/20261130-eks-99-q1-revision-2-independent-review.md`). Its Annex A is the Round 1 correction report.</li><li>**Revision 3:** `faf3486d1`, `20261201-0605-eks-99-q1-decision-document-revision-3-cap03-knowledge-curation.md`, Correction Round 2 (Annex B, carried here unchanged). Focused re-review ACCEPT WITH CHANGES: N-1 and N-2 fully resolved, 7 MINOR findings (`docs/eks/evaluation/20261201-eks-99-q1-revision-3-focused-re-review.md`).</li><li>**Revision 3.1:** this file, the text-only correction of those 7 findings plus one evidence label (Annex C).</li></ul>All earlier files and all reviews are kept unchanged. **Filename note:** revision 2's stamp (2254) sorts before revision 1's (2359). Renaming revision 2 would alter the history both reviews cite, so it is not renamed. Revision 3 and this file sort after both. |
| **Commission** | "Principal DDD Architect Commission — EKS-99 Q1 Revision 3.1 Text Corrections" (2026-12-01): one bounded text-only correction, self-verified, then STOP. *(Revision 3: Correction Round 2, 2026-11-30.)* |
| **Builds on** | Proposal revision 3 (`20261127-2345-eks-q1-pks-package-supply-proposal.md`, `549a74223`; P-A … P-E, PD-1 … PD-12, ID-1 … ID-14). Its review (`20261128-1000-eks-99-q1-revision-3-independent-review.md`; the draft Principal decision is in §6 and **enacts nothing**) |
| **Labels** | [V] verified against the primary source · [A] existing accepted decision · [D] documented by a secondary or evaluative source · [I] interpretation · [P] proposal · [O] open question · [R] recommendation |

## 3. Problem statement
- **[V] Consumption works.** EKS has a working **consumption** side:
  - the briefing;
  - the per-clause verbatim check (EKS-110);
  - verification references (EKS-115);
  - the contribution record (EKS-117).

  It has no operating **supply** side.
- **[V] One package exists.** Product knowledge reaches the briefing only through hand-written packages. There is one, the non-authoritative Membership pilot (`status: draft-validation-instance (NOT authoritative)`, pilot l.130), covering 1 of 15 product contexts.
- **Organisation work gets no knowledge.**
  - **[V]** The S-5 Organisation briefing `d3463541…` was refused with **`UNRESOLVED_PATH`**, before Organisation was mapped. Sources: plan `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` l.7, and `docs/pks/2026-11-30-eks-instruction-disclosure-observation.md` l.25.
  - **[D]** Since PBDIGIT-434 mapped Organisation (`bounded-contexts.yaml` l.89), PBDIGIT-434 states (l.12) that a routed Organisation path is refused with `MISSING_PACKAGE`. The refusal reason exists in the code (`domain/briefing.py` l.69), but **no run of it is recorded**, so the claim is documented, not verified. No run was made for this revision.
- **The question.** How is the **existing capability CAP-03 Knowledge curation** operated, so that product knowledge is:
  - selected from evidence;
  - interpreted by a curator;
  - checked;
  - reviewed by humans;
  - maintained;
  - consumed?

  This must happen without redesigning EKS and without changing the accepted S2 contract.

## 4. Verified repository evidence
| # | Evidence | Label |
|---|---|---|
| E-1 | BASELINE-002 capability map l.20–21: CAP-03 Knowledge curation, BC-1, **"not built"**; CAP-04 merged into CAP-03 | [V][A] |
| E-2 | Constitution l.84: *"AI-generated knowledge enters as `authority: generated` (usually `status: draft`)."* | [V][A] |
| E-3 | Constitution l.87: *"Reusable AI context is packaged as **Knowledge Packages** (`portal/packages/`) so the right bundle can be loaded for a task."* | [V][A] |
| E-4 | `docs/knowledge/portal/packages/` holds:<ul><li>`README.md`: `status: approved`, `authority: authoritative`. Its Format section defines an `includes` manifest; it lists the available packages.</li><li>Two purpose bundles, `implement-aggregate.yaml` and `architecture-review.yaml`.</li></ul> | [V] |
| E-5 | `_meta/lifecycle.md`:<ul><li>§2 roles: draft→discovery Author; discovery→reviewed Peer reviewer; reviewed→approved ARB / Chief Architect; approved→baseline Knowledge/Release Manager; baseline→frozen Governance Board; frozen→superseded only via ADR; any→archived Knowledge Manager. "Roles map to people in OWNERS."</li><li>§3: the transition guards.</li><li>§4: the quality gates.</li></ul> | [V][A] |
| E-6 | `_meta/OWNERS`:<ul><li>The Knowledge Manager (assigned) is responsible for lifecycle governance, lint rules, archive and the quarterly audit.</li><li>"Move a doc to `status: approved`" requires peer reviewer + ARB / Chief Architect.</li><li>Domain-owner rows: 14, of which **12 are "(to assign)"**, including Organisation.</li></ul> | [V] |
| E-7 | **S2 package contract v1**, accepted with conditions at `0f3d8ff48` (S2 l.76–89):<ul><li>element 3: per-item authority "as the source states it";</li><li>element 6: `conflicts[]`, never resolved;</li><li>element 10: `owner` = the product, **"(Option A: none)"**, with a named maintainer (Option B) deferred to v2;</li><li>element 11: `reviewed_at_commit`.</li></ul>Other rules:<ul><li>`criticality_depends_on` names each unresolved condition "with its effect on the set" (S2 l.98).</li><li>A contested authority is surfaced and "does not by itself disqualify a decision from being critical" (S2 l.118–121).</li><li>A package is an index, never the authority (S2 §2.1 l.62).</li></ul>**There is no approval field and no package-level authority field.** | [V][A] |
| E-8 | **Revision 3 §6** (l.265–282) classifies the changes revision 3 needs:<ul><li>package-level `status`: the **existing engine contract**;</li><li>package-level `authority`: S2 v1.x amendment (PD-1);</li><li>`approval` reference: v1.x (PD-10);</li><li>`reviewed_at_commit` full-hash rule: v1.x (PD-6);</li><li>named owner via OWNERS: v2 pull-forward of element 10, "needs explicit acceptance" (PD-3);</li><li>freshness notices: v2 pull-forward of element 5 (PD-6);</li><li>**consumer output, notices and warnings: an engine contract change (additive) (PD-7);**</li><li>`.yaml` required: v1.x (PD-10).</li></ul>"The amendments need a separate acceptance act (ID-12)." | [V] |
| E-9 | **Revision 3 interlocks** (§10 l.423–434):<ul><li>"PD-5, PD-7, PD-10, PD-11, PD-12: **ratify as one group** (one operational contract)";</li><li>PD-8 is interlocked with PD-10;</li><li>PD-3 with ID-9;</li><li>PD-6 with ID-12;</li><li>the §6 amendments with PD-1, PD-6, PD-10;</li><li>the approval record with K-1.</li></ul>PD-9's prerequisites include PD-1 … PD-12 ratified and ID-1 … ID-3 implemented (§8 l.367–371). P-A … P-E are "accepted by the reviewers in principle; **not ratified**" (l.54). | [V] |
| E-10 | **Approval record.**<ul><li>Revision 3 §5.3 recommends the ARB rulings log and allows the product decision record "only after K-1 is decided". **"The Principal designates the record(s)"** (l.237).</li><li>The revision 3 review's draft decision contains a designation of the ARB log (review l.195). It is a draft that **enacts nothing**.</li><li>**No designation has been made.**</li></ul> | [V] |
| E-11 | **The Organisation evidence.**<ul><li>The product decision record `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` is headed (l.3) "PROPOSED discovery evidence. Not accepted, not ratified."</li><li>It is the Membership pilot's source: every item's authority is quoted as stated and marked "Unresolved (conflict K-1)", and K-1 is listed in `conflicts[]` (pilot l.492–498).</li><li>K-1 is a dual reading (S3-0 l.61). **Reading A:** the rows' recorded Principal acts govern. **Reading B:** header and section status lines govern; only ARB-marked rows and rows covered by a ratification act carry a ratified basis. Unresolved; the Principal's (S2 l.228).</li><li>M-6 (revision 3 l.380): "both readings, the critical set under each, a notice in every briefing, re-derivation when K-1 is decided".</li><li>Organisation is mapped (`bounded-contexts.yaml` l.89); no package. No count of Organisation decisions is claimed.</li></ul> | [V][A] |
| E-12 | **The briefing renderer and parser.**<ul><li>The parser requires a text `status` and checks no vocabulary (`domain/briefing.py` l.355–359).</li><li>No engine code branches on the package status (searched in `application/` and `adapters/`).</li><li>The Markdown briefing prints the status **verbatim** in its Package line (`adapters/briefing_output.py` l.176–178). The EKS-117 contribution record prints it again (l.153).</li><li>`conflicts[]` is printed under "Conflicts" (l.199–202).</li><li>`criticality_depends_on` is carried in JSON only (`domain/briefing.py` l.252), **not** in Markdown.</li></ul> | [V] |
| E-13 | **knowledge-lint and knowledge-graph.**<ul><li>knowledge-lint registers each `portal/packages/*.yaml` `knowledge_id` (overwrites; no duplicate check; l.368–378) and errors on unresolved `includes` (l.563–571). It does not validate shape, status, authority, provenance or extracts.</li><li>knowledge-graph adds a `package` node with context `global` and draws `includes` edges only (l.60–67).</li><li>Not built: `package check` (PD-8, ID-2) and approval verification (PD-10, ID-2/ID-3).</li></ul> | [V] |
| E-14 | **R-101** (ARB log l.87, ACCEPTED): `pks/` is "product-owned Product Knowledge"; EKS is product-independent; §5 lists `docs/knowledge` as a PKS location and does not settle placement. **R-102** (l.88, ACCEPTED 2026-11-30): EKS supports PKS; human authority is preserved. | [V][A] |
| E-15 | **DEC-1:** FR-11 / SR-2 "PKS grows with the product"; §7.2 deterministic, task text never interpreted. §8 l.244 "any new file stays under `pks/`" is read by the revision 3 review as conditional on a new structure. | [V][A] |
| E-16 | **D-210:** the root cause is that the package format could not carry a clause from the accepted text; it was fixed by an engine change (`EKS-110…md` l.15–22). **D-331:** the extract omitted the "Allowed: … critical defect fixes …" line (PBDIGIT-209 review l.61). | [V] |
| E-17 | **Consumption figures**, as counted in the PBDIGIT-209 review (l.74–82): recall 5 of 14 (about 36%) generously, about 1–2 of 14 (7–14%) strictly; noise 13 of 16. The implementer counted "about 11" irrelevant (pilot summary l.25). One task only. | [D] |
| E-18 | **EKS-117 record:** states what EKS "prepared and printed" and "claims nothing about consumption, influence, verification or outcome" (`EKS-117…md` l.29–30). | [V][A] |

## 5. Current-state architecture and gaps
| Stage | Exists [V] | Gap |
|---|---|---|
| Evidence | decision record, ADRs, reviews | no stated selection rule |
| Interpretation | ad hoc (EKS-80) | no method; no assigned curator |
| Validation | parser, verbatim check (E-12, E-13) | no `package check`; nothing checks *selection* |
| Review / acceptance | EKP lifecycle, OWNERS | not applied to packages; no approval record designated (E-10) |
| Storage | Membership pilot under `docs/eks/…`; purpose bundles in `portal/packages/` | placement undecided (PD-4) |
| Supply | `--package` | no listing script (ID-5) |
| Ownership | Knowledge Manager assigned | 12 of 14 rows unassigned (E-6) |
| Maintenance / feedback | `reviewed_at_commit`; EKS-100; EKS-117 records | no responsible person; findings do not become curation work |

## 6. Constraints and accepted principles
- **[A] Ownership.** EKS is product-independent; PKS is product-owned (R-101); human authority is preserved (R-102).
- **[A] Determinism.** EKS is deterministic and never interprets prose (DEC-1 §7.2).
- **[A] Reuse.** Role ≠ capability ≠ agent. Reuse what exists (ES-005.4). No new structure without demonstrated insufficiency (R-37).
- **[A] Contract.** The accepted **S2 v1** contract is the package shape (E-7). Amendments and pull-forwards (E-8) are **not accepted** (ID-12).
- **Commission exclusions:**
  - contract, lifecycle and authority changes;
  - PD-10, renderer, knowledge-lint and graph work;
  - migration;
  - mass generation;
  - new software or agents;
  - trigger automation;
  - product implementation;
  - `.claude/CLAUDE.md`.

## 7. CAP-03 operating model [P]
CAP-03 is operated as **a governed curation cycle that uses existing mechanisms**. It has seven parts:
1. **Method (EKS, product-independent).** A curation guide covering:
   - evidence selection (§13A);
   - critical versus by-reference;
   - the **operative** clause, including its permissive and conditional parts;
   - conflicts, gaps and `criticality_depends_on`;
   - `selection_basis`.
2. **Template (EKS).** The accepted S2 v1 shape (E-7), unchanged.
3. **Existing deterministic checks (EKS).** The parser and the verbatim check (E-12). `package check` (ID-2) is **not part of this model** (deferred, §22).
4. **Interpretation (curator).** §10.
5. **Peer review with the pilot selection-review condition.** §10, §12.
6. **Display-only act (ARB / Chief Architect).** Under Path A, a **display-only act**, defined in §12, recorded in the record the Principal designates (D-Q1-6) and shown through the package's `status` text.
7. **Triggers and feedback.** Duties of named people, pilot context only (§13, §14).

## 8. Knowledge-supply lifecycle [P]
1. **Evidence:** collect the evidence per §13A.
2. **draft → discovery (Author / curator):** a candidate in S2 v1 shape. Authority is quoted as the source states it. K-1 is handled per §13A.
3. **Deterministic checks pass.**
4. **discovery → reviewed (peer reviewer):** the existing §3 `reviewed` guards, plus the **pilot selection-review condition** (§12).
5. **Display-only act (ARB / Chief Architect)**, as defined in §12, in the designated record (D-Q1-6). The package's `status` text then states the act. **The package stays `reviewed`; it is not promoted to `approved`.**
6. **Supply:** `--package`.
7. **Consumption:** EKS-117 records show what was prepared and printed (E-18).
8. **Maintenance:** a trigger (§13B) opens a new candidate revision. A trigger never approves or updates anything.

## 9. Roles and responsibilities [P]
| Role | In CAP-03 | Never |
|---|---|---|
| **Author / curator**: a human, or an AI agent under commission (O-3) | forms and revises the candidate; records `selection_basis`, gaps, conflicts and `criticality_depends_on` | reviews or accepts its own work; marks anything authoritative |
| **Peer reviewer**: a person per OWNERS (O-3 asks whether an agent may prepare the review for a person to confirm) | moves discovery → reviewed, with the selection review | passes a candidate because the checks pass |
| **ARB / Chief Architect** | records the display-only act in the designated record | records the act without a recorded selection review (pilot condition, D-Q1-4) |
| **Responsible person for the pilot** (O-2) | owns triggers (b) and (e). **Named in the pilot plan, not in the package and not in OWNERS** | — |
| **Knowledge Manager** (assigned) | concurs with the pilot review condition (lifecycle governance); quarterly audit (trigger d) | — |
| **EKS** (mechanism) | supplies the method, template and checks; prints what the package declares | interprets, decides, verifies the act, or writes PKS on its own |

## 10. Interpretation and semantic-review boundaries
**Deterministic checks can establish [V]:**
- the shape;
- that an extract is verbatim at its cited line;
- that context keys exist;
- that ids are unique within the package.

**Deterministic checks cannot establish:**
- relevance;
- that the extract carries the operative clause;
- that criticality is correct;
- completeness.

**The pilot selection review [P]** records:
- per critical item: "operative clause present: yes / partial / no, and why";
- per package: "known relevant decisions not included: a list, or none";
- the evidence opened.

**Grounds:**
- **D-331 [V]** is the case the per-item question targets.
- **D-210 [V]** was primarily a format limit, fixed by an engine change. **[I]** A selection review would plausibly have flagged that the delivered clauses were not the deciding rule.

## 11. Validation model
| Check | Deterministic? | Status [V] |
|---|---|---|
| S2 shape | yes | built |
| Extracts verbatim | yes | built (EKS-110) |
| Provenance of every item at `reviewed_at_commit` | yes | not built (ID-2) |
| Context exists; one package per context | yes | parser; PBDIGIT-434 test |
| The act exists and names this content (digest) | yes: **integrity and traceability only**. It does not show who made the act | **not built** (PD-10, ID-2/ID-3); **not used under Path A** |
| Who made the act; with what authority | **no** | human review of the record and its git history |
| Lint and graph under L-PORTAL | id registration only | built (E-13); no S2 validation |
| Selection, operative clause, relevance | **no** | the human selection review |

## 12. Lifecycle and authority integration
- **Lifecycle.** E-5 is reused **unchanged**. There is no new state and no change to `lifecycle.md` or `statuses.yaml`. Package status is the engine's existing free-text field (E-8, E-12).
- **How the pilot uses the lifecycle (informally) and why PD-2 is deferred [P].**
  - **Used informally:** the pilot plan applies, for one package:
    - the lifecycle states `draft` → `discovery` → `reviewed`, as the leading word of the status text;
    - the §2 roles: Author, Peer reviewer, ARB / Chief Architect;
    - the §3 `reviewed` guards, read for a YAML package:
      - "traceability complete" = provenance cited per item;
      - "metadata complete" = the S2 required fields;
      - "no broken links" = cited files exist.
  - **Not used:** PD-2's distinctive content, namely its mapping of the §4 quality gates to package equivalents and its named deviations. That mapping is what would define `approved` for a package. Path A never reaches `approved`, so it does not need the mapping.
  - **That is the reason PD-2 is deferred.** The pilot does use the parts of the lifecycle that PD-2 also covers. Formal adoption of PD-2, as a general rule for packages, waits for Path B.
- **P-B ("reuse the EKP lifecycle and OWNERS") under the pilot [P].**
  - **Reuse of existing mechanisms:**
    - the lifecycle as above;
    - OWNERS' approval roles, which are exercised for one package (a person as peer reviewer; ARB / Chief Architect);
    - the assigned Knowledge Manager.
  - **Informal, bounded application:** the responsible person is a role in the pilot plan only. It is **not** an ownership authority and **not** an OWNERS entry. The Organisation row stays "(to assign)", and filling it is ID-9, a separate governance act.
  - **Formal adoption deferred:** PD-2 (gate mapping), PD-3 (OWNERS as the owner source, a v2 pull-forward) and PD-11 (supplied set ≠ stored set; under the pilot, one package passed with `--package`).
  - **Future amendments:** ID-12 (contract) and ID-9 (OWNERS) remain separate decisions.

  P-B is thus honoured as "reuse what exists, invent nothing", not as the adoption of its concretions.
- **The selection review is a pilot review condition [P] (D-Q1-4).**
  - It is an added condition on the pilot package's discovery → reviewed step, written into the pilot plan, with the Knowledge Manager's concurrence.
  - It is **not** a lifecycle amendment, and **not** a PD-2 row.
  - Adopting it beyond the pilot would be a lifecycle change. That is outside this commission and is not proposed.
- **The display-only act: definition [P].** The act is a written entry by the ARB / Chief Architect in the designated record. It records exactly two things:
  - **(i)** **the outcome of the pilot selection review** for one package revision, identified by its `knowledge_id`, its file path and the commit at which it was reviewed. The entry cites the peer reviewer and the review record.
  - **(ii)** **a human decision to permit that revision to be supplied to the briefing as a reviewed, non-approved index** under the bounded Organisation pilot.

  It confers **nothing else**.

  | Distinguish | Under Path A |
  |---|---|
  | The semantic selection review | the peer reviewer's work (§10), recorded before the act |
  | The human decision | the act itself: permission to supply, nothing more |
  | Its display | the package's `status` text (below). It is a declaration by the package, not a check |
  | The lifecycle transition to `approved` | **not made** (see below) |
  | The authority of the source material | unchanged: each item's authority stays as its source states it (§13A) |
  | The authority of the package | none: the package is an index, never an authority (S2 §2.1; P-A). The act does not make it authoritative, and the package carries no package-level `authority` field (E-7) |
  | What EKS verifies | its deterministic checks only: shape; extracts verbatim at their cited line (EKS-110); context resolution |
  | What EKS does not verify | that the act exists; that it names this revision; who made it; with what authority. A printed status, a commit or (under Path B) a digest is **never** proof of authenticity or authority |

- **Why the act is not the `reviewed → approved` transition.**
  - In the lifecycle, `approved` is defined objectively: "'Approved' is **objective** … A document is Approvable only when **all** pass", meaning the §4 Knowledge Quality Gates (`lifecycle.md` §3–§4). OWNERS adds: "Quality gates must pass".
  - Those gates are knowledge-lint rules over Markdown front matter. knowledge-lint does not evaluate a YAML package against them (E-13).
  - The only proposed package equivalent is PD-2's mapping plus a PD-10 act (revision 3 PD-2), and both are deferred.
  - So under Path A the guard for `approved` **cannot be shown to hold**, and no act by any role can make that transition.
  - The display-only act is therefore deliberately a **different, narrower act**. It neither replaces nor bypasses the lifecycle, and it does not change the S2 v1 contract.
- **The "never `approved`" restriction is this proposal's own [P].** It follows from the reasoning above and is established, if the Principal agrees, by D-Q1-6 Path A. It is **consistent with**, but does not rest on:
  - the revision 3 review's draft decision, which enacts nothing: "Until PD-10 is implemented, approval is display-only (V-2) and never 'approved'";
  - PD-7, which is deferred: "An approval that is not verified counts as not approved".
- **Origin of Path A: revision 3's option V-2.**
  - Revision 3 §5.1 lists V-2, "Display only: show the claimed status and reference, unverified". It rates V-2 "**low:** self-declared status" and records it as "**rejected as primary**; the fallback if PD-10 is not ratified" (proposal l.204; §9.1 l.417).
  - This document **does not reverse that assessment for the general case.** It proposes V-2 **only as the end state of one bounded pilot**, because:
    - (1) PD-10 is unbuilt and its ratification depends on ID-12, which this proposal defers;
    - (2) the question the pilot must answer is whether **curation** works (selection, review, supply, maintenance), not whether approval can be verified;
    - (3) the cost of V-2's weakness is bounded: one context, a status text that says "display-only" and "act not verified by EKS", and a human-reviewable record;
    - (4) choosing V-2 for the pilot keeps Path B open, to be decided on the pilot's evidence.

  Path A is **a proposal, not an accepted decision.**
- **Record.** The act is recorded in **the record the Principal designates in D-Q1-6**. The recommendation is the ARB rulings log (E-10). The product decision record is excluded until K-1 is decided (revision 3 §5.3). Nothing is designated until the Principal decides.
- **Display, by convention, with no software or contract change.** After the act, the package's `status` reads exactly as follows. It is a **single-quoted** YAML scalar, so a `: ` or ` #` inside the record path or id cannot break it; a `'` inside must be doubled. For example:

  ```yaml
  status: 'reviewed; index, not authority; display-only ARB act <ruling id> in <designated record>; not approved; act not verified by EKS'
  ```

  - The parser accepts any non-empty text for `status` and checks no vocabulary (`domain/briefing.py` l.293–297, l.358).
  - The renderer prints the value verbatim in the Package line and in the contribution record (`briefing_output.py` l.176–178, l.153).
  - No code branches on it (E-12).
  - "Act not verified by EKS" is deliberately narrow: EKS **does** verify the extracts (EKS-110); it does not verify the act.
  - "Index, not authority" keeps the meaning of the Membership pilot's "NOT authoritative" status, which a test asserts for that package (`tests/test_briefing.py` l.390). That test is not affected.
- **The honest boundary.**
  - EKS prints what the package **declares**. It does **not** check that the act exists, that it names this content, or who made it.
  - There is **no integrity check** under Path A; the digest is PD-10, deferred.
  - Authenticity and authority rest **only** on human review of the designated record and its git history.
  - A future digest (Path B) would add integrity and traceability, **never** authenticity or authority.
- **Package-level authority.**
  - S2 v1 has no such field (E-7). The "not authority" guarantee rests on S2 §2.1, on item authority as stated, and on the status text.
  - PD-1's field belongs to Path B (ID-12).

## 13. Triggers, granularity and maintenance
### A. Evidence and its authority
- **Sources:** decision-record rows, accepted ADRs and ARB rulings, accepted designs and the context map, approved requirements, verification evidence, reviews, corrections.
- **Authority, as the source states it (E-7, E-11).** For the decision record this means:
  - the header (l.3);
  - the section status line;
  - the row's capacity/provenance label.

  This is what the Membership pilot does. Revision 1's rule "proposals never critical" stays withdrawn (revision 2, Annex A F-3).
- **K-1, under the accepted S2 v1 contract [P]:**
  1. **`conflicts[]`:** K-1 is listed as a conflict entry (element 6; S2 l.118–121), as in the Membership pilot. It is **printed in every Markdown briefing** of the package under "Conflicts" (E-12).
  2. **`criticality_depends_on`:** every critical marking names K-1 with its effect on the set (S2 l.98). Per the dual-reading rule, this entry lists **the Reading-B critical set**: the subset of critical items whose basis survives Reading B, i.e. ARB-marked rows and rows covered by a ratification act. This is the curator's work in the existing field. No new field.
  3. **Against M-6 (E-11), stated explicitly:**
     - both readings: **yes** (Reading A is the critical set; Reading B is the listed subset);
     - re-derivation when K-1 is decided: **yes**, by trigger (b);
     - "a notice in every briefing": **only in the form of the printed Conflicts entry**, not as a line in the Notices section, because that needs PD-7 / ID-1 software (deferred);
     - the Reading-B subset itself is **JSON-only**, because `criticality_depends_on` is not rendered in Markdown (E-12).

  So the pilot carries **M-6 in part**, and says so.
- **K-1 is not decided here** (D-Q1-7).

### B. Triggers (Organisation pilot only) [P]
A trigger **starts a curation review only**. It never approves, promotes or edits anything. No trigger is automated.

| # | Trigger | Evidence that starts it | Responsible | Status |
|---|---|---|---|---|
| (b) | A new or changed row in the cited sources naming Organisation; or a K-1 decision | the row, or the decision | the pilot's responsible person (O-2) | proposed |
| (d) | Quarterly audit | the existing audit (E-6), plus the age of `reviewed_at_commit` | Knowledge Manager | proposed |
| (e) | A consumption finding | a **review observation** or an **EKS-100 row**. An EKS-117 record is supporting data only; it cannot show absence (E-18) | the pilot's responsible person | proposed |
| (a) | `MISSING_PACKAGE` | a confirmed refusal with its reason, against `bounded-contexts.yaml` | — | **not adopted**; recorded only as the reason Organisation was chosen (§3) |
| (c) | Story closure (EP-02 item 6) | — | — | **not adopted** until ID-11 |

### C. Granularity [I]; decision deferred [O]
- **G-1:** per context (S2 v1).
- **G-2:** item-level scope metadata. Needs an S2 change and a briefing change.
- **G-3:** purpose bundles. Needs a contract change.

**[R]** Pilot with G-1, measure the noise, and decide later on the evidence (E-17 covers one task).

## 14. Feedback mechanism [P]
- **Inputs:** review observations, EKS-100 rows and confirmed refusals. EKS-117 records count as supporting data only.
- **Path:** a backlog item against the pilot package, assigned to the responsible person. A new candidate revision then follows the §8 cycle.
- **Limits:** pilot context only; nothing automatic.

## 15. Organisation pilot [P] (requires D-Q1-8; not authorised here)
1. **Prerequisites:**
   - the Principal's decisions D-Q1-2 … D-Q1-8, plus O-2 and O-3;
   - **a separately authorised PublicDigit product story** providing the real, bounded Organisation task for step 9, with an implementer's knowledge-needs log. The pilot does not authorise product work.

   Under Path A, **no contract amendment and no software** is a prerequisite.
2. **Scope note:** approved by the responsible person or the Principal.
3. **Evidence:** per §13A, with K-1 in `conflicts[]` and in `criticality_depends_on`, including the Reading-B set.
4. **Curation in strict S2 v1 shape:**
   - `owner` = the product, **Option A: no steward or named maintainer**;
   - no package-level `authority`;
   - no `approval` field;
   - `status: draft` → `discovery`.

   The responsible person is named **in the pilot plan only**.
5. **Checks:** the parser and the verbatim check pass.
6. **Peer review** with the selection-review condition. The status text becomes `reviewed`.
7. **Display-only act** (§12 definition) by the ARB / Chief Architect in the designated record. It records the selection-review outcome and the permission to supply the package as a reviewed, non-approved index. The status text becomes the §12 convention. **The package stays `reviewed`, not `approved`, and is not authoritative.**
8. **Placement:** per D-Q1-2. Under L-PORTAL, the README amendment comes first. No migration.
9. **Consumption:** the Organisation briefing for the product story's task **delivers** (exit 0).
10. **Evaluation:** recall and noise, with no causal claim.
11. **Maintenance:** trigger (b) or (e) exercised once.
12. **Limits:** no Organisation redesign, no product implementation by the pilot, no other context.

**Consequence, recorded and not acted on:** if the pilot delivers, the `.claude/CLAUDE.md` EKS-85 line "The only package today is the non-authoritative Membership pilot" becomes stale. Updating it is a separate commission.

## 16. Alternatives considered
| Alternative | Assessment |
|---|---|
| **A1:** status quo | no owner, review or maintenance |
| **A2:** a new agent or capability | duplicates CAP-03; R-37 |
| **A3:** automated generation | violates DEC-1 §7.2; D-331 shows that selection needs judgement |
| **A4:** all contexts now | mass generation excluded; owners unassigned |
| **A5 [R]:** this governed cycle, one pilot, G-1, Path A | the smallest option |
| **Path B:** accept ID-12, ratify the PD group, build ID-1 … ID-3, end state `approved` | sound, and revision 3's primary approach (V-4). But it puts a contract act and software ahead of evidence that curation works. Decided after the pilot |
| **Path A:** revision 3's V-2, used as the pilot end state | revision 3 rated V-2 low and kept it only as a fallback. Proposed here **for one bounded pilot only**, for the reasons in §12 |

**Placement (PD-4) is the Principal's choice.** The revision 3 review reframed the question and rejected neither branch.

**L-PORTAL** applies *if a briefing index is a Knowledge Package (l.87)*.
- **For:** E-3; S2 l.53; R-101 §5.
- **Consequences [V]:**
  - (i) The approved, authoritative README is amended. That needs a peer reviewer + ARB / Chief Architect.
  - (ii) Two formats share one folder and one README.
  - (iii) Lint registers the id only, with no duplicate check. The graph shows a `global` node with no edges (E-13).
  - (iv) DEC-1 §8 is read as conditional, or amended.
  - (v) A possible later migration under the documentation-roots ADR.
  - (vi) **Governed status [V].** Constitution l.43 (principle 4): "Every doc has a `status` and moves through a governed state machine." The `status` values in `schema/statuses.yaml` are draft, discovery, reviewed, approved, baseline, frozen, superseded and archived.
    - The §12 convention **starts** with a governed value (`reviewed`) but is, as a whole, **not** a `statuses.yaml` value.
    - Under L-PORTAL this places a non-vocabulary status inside the governed knowledge tree. knowledge-lint cannot detect it, because it checks status only in Markdown front matter (`knowledge-lint.php` l.406).
    - **Consequence:** the README amendment (i) would have to state how package status relates to the Constitution's governed state machine. One way is to say that the leading word is the lifecycle status and the rest is an annotation.
    - This is a consequence for the Principal to weigh. It is **not** a Constitution, README or `statuses.yaml` change, and it introduces no new status vocabulary.
    - Under L-PKS, the Constitution's l.43 would not reach the package's location in the same way. That is not assessed further here.

**L-PKS** applies *if it is a distinct artefact*. It needs an l.87 interpretation and an ARB act with an R-37 override.

**[R] L-PORTAL**, as a judgement and not a settled conclusion.

## 17. Trade-offs and risks
| Risk | Mitigation |
|---|---|
| Human review effort | the pilot measures it |
| A curator selects wrongly | the selection review; an independent reviewer |
| The status text or the act is read as approval, authority or verification | the §12 definition (two things only); the convention says "index, not authority", "display-only", "not approved", "act not verified by EKS"; item authority stays as stated |
| The display-only act is mistaken for a new approval mechanism | §12 explains why it is not reviewed → approved; it is pilot-only (D-Q1-6) |
| L-PORTAL: a non-vocabulary status in the governed tree (Constitution l.43) | addressed in the README amendment scope (§16 (vi)) |
| The status text is edited without an act (self-declared) | under Path A EKS cannot detect this. The human review of the record is the control. Path B's digest would add integrity only |
| K-1 decided as Reading B | the Reading-B set is already listed; trigger (b) re-derives |
| Reading-B set and per-briefing notice not visible in Markdown | stated as partial M-6; the Conflicts entry is printed |
| No responsible person | the pilot cannot start without O-2 |
| G-1 noise | measured; decided later |
| L-PORTAL: two formats, a lint blind spot | README amendment; S2 checks stay with EKS |

## 18. Minimum proposed architecture
**No new software, agent, capability, lifecycle state, authority value, contract element or renderer change.** The model is:
- the accepted S2 v1 template;
- one curation-method guide;
- the existing checks;
- the existing lifecycle, with a pilot-only selection-review condition;
- the existing roles, plus a responsible person named in the pilot plan;
- a display-only act in the record the Principal designates, shown by the `status` text convention;
- three pilot-scoped human-duty triggers;
- one placement decision;
- one pilot.

`package check`, PD-10 and the PD-7 notices belong to Path B, deferred.

## 19. Sequencing, if accepted
1. The Principal's decisions D-Q1-1 … D-Q1-8, with O-2 and O-3.
2. Governance acts:
   - the record designation (inside D-Q1-6);
   - if L-PORTAL, the README amendment, including the status relation in §16 (vi);
   - the pilot review condition, with the Knowledge Manager's concurrence.

   No ID-12 act under Path A.
3. A documentation story: the curation-method guide.
4. The pilot story and plan, and the separately authorised PublicDigit product story for the task.
5. The pilot runs (§15).
6. The pilot evaluation.
7. Later decisions, on the evidence: Path B (ID-12; the PD group; ID-1 … ID-3), granularity, wider rollout, and the selection review beyond the pilot.

No step authorises the next.

## 20. Scope and exclusions
**Not authorised:**
- CAP-03 implementation; the pilot; package creation or promotion;
- contract, lifecycle or authority changes;
- PD-10, renderer, knowledge-lint or graph work;
- migration; mass generation; automation; new agents or software;
- product implementation;
- `.claude/CLAUDE.md` changes;
- EKS-114, EKS-116, channel 2, RC-I, LCOM4.

**Recorded, not acted on:**
- 12 of 14 OWNERS rows are unassigned;
- EP-02 item 6 is proposed only;
- lint has no duplicate check for package ids;
- the `.claude/CLAUDE.md` line becomes stale if the pilot delivers (§15).

## 21. Open questions
- **O-1:** granularity, after the pilot.
- **O-2:** who is the pilot's responsible person, named in the pilot plan? An OWNERS appointment (ID-9) is a **separate governance act**, not part of this decision.
- **O-3:** may an AI agent be the curator? May an agent prepare the selection review for a named person to confirm?
- **O-4:** adopt EP-02 item 6?
- **O-5:** under L-PORTAL, the Membership pilot's move: **[R]** later and separately.

## 22. Decision options and recommendation
Each row is decided on its own. No row ratifies another, and **none authorises implementation, software, a contract change, an OWNERS change, package promotion or migration.**

| # | Decision | Options | What "yes" establishes, and what it does not authorise | Recommendation [R] |
|---|---|---|---|---|
| D-Q1-1 | Revision 3's **five principles P-A … P-E only** (E-9) | ratify / amend / defer | **Establishes:** P-A … P-E become accepted constraints on every later EKS-99 decision and on the pilot plan. **Does not:** ratify any PD; authorise any ID. **Deferred:** all PDs except PD-4 (which is D-Q1-2):<ul><li>PD-1, PD-3 and PD-6, because they depend on §6 amendments or pull-forwards (ID-12);</li><li>PD-5, PD-7, PD-10, PD-11 and PD-12, as revision 3's one group;</li><li>PD-8, interlocked with PD-10;</li><li>PD-2: the pilot applies its lifecycle roles and `reviewed` guards informally, but not its §4 gate mapping, which is what would define `approved` for packages and which Path A never reaches (§12). Revision 3 lists PD-2 as separately ratifiable (l.426); deferring it is this document's recommendation, not an interlock;</li><li>PD-9, Membership, whose prerequisites include all of the above.</li></ul> | Ratify the principles; defer the PDs as listed |
| D-Q1-2 | PD-4 placement | L-PORTAL / L-PKS | **Establishes:** the home for a future pilot package and the acts it requires (§16). **Does not:** amend the README, or move or create anything | L-PORTAL |
| D-Q1-3 | The CAP-03 operating model (§7–§11) | adopt / revise | **Establishes:** the model that governs a future pilot plan. **Does not:** build, run or staff anything | Adopt |
| D-Q1-4 | Selection review | **pilot-only** (a pilot-plan condition; `lifecycle.md` unchanged) / reject | **Establishes:** a review condition for the pilot package only. **Does not:** change the lifecycle. Any wider adoption is a later decision, outside this commission | Pilot-only |
| D-Q1-5 | Triggers (b), (d), (e), Organisation pilot only | adopt / subset | **Establishes:** human duties for the pilot. **Does not:** automate anything or extend to other contexts | Adopt |
| D-Q1-6 | Contract path and act record | **A** (revision 3's V-2, for the pilot only): strict S2 v1; the end state is "reviewed + display-only act". The act is defined in §12 (selection-review outcome + permission to supply as a reviewed, non-approved index) and shown by the §12 `status` convention. **The Principal designates the record for the act** (recommended: the ARB rulings log). **B** (revision 3's V-4): ID-12 + the PD group + ID-1 … ID-3; end state `approved` | **A establishes:** the pilot end state, the act's definition, the convention, the designated record, and this proposal's own restriction that the pilot package is never `approved`. **Does not:** create integrity or authenticity checks, any approval state, any package authority, or a lifecycle or contract change. **B** would be its own acceptance and implementation decisions | **A**, designating the ARB rulings log |
| D-Q1-7 | K-1 | decide (A or B) / carry under partial M-6 (§13A) | **Carry establishes:** the §13A handling for the pilot. **Does not:** settle the authority of any row | Carry for the pilot; deciding K-1 is the Principal's product act |
| D-Q1-8 | Organisation pilot: story and plan | authorise / defer | **Establishes:** permission to write the pilot story and plan for approval. **Does not:** authorise running the pilot, creating the package, or the product story | Authorise, after O-2 and O-3 |

## 23. Acceptance criteria for a future pilot commission (Path A)
- **AC-1:** An Organisation package exists at the decided location, in **strict S2 v1 shape**:
  - `owner` = the product, Option A (no steward or named maintainer);
  - no package-level `authority` and no `approval` field;
  - every item's authority as the source states it;
  - **K-1 in `conflicts[]`**;
  - `criticality_depends_on` naming K-1 and listing the **Reading-B critical set**;
  - all critical extracts pass the verbatim check.
- **AC-2:** A recorded selection review (per item and per package) and the peer reviewer's verdict.
- **AC-3:** A **display-only act** (§12 definition) by the ARB / Chief Architect in the record the Principal designated. It cites the package revision, the peer reviewer and the selection-review record. The package `status` is the §12 single-quoted convention exactly, and it parses. The package is **not** `approved` and **not** authoritative.
- **AC-4:** The Organisation briefing for the separately authorised product story's task delivers (exit 0). Its Markdown shows the status text and the K-1 conflict. Its EKS-117 record lists what was prepared and printed.
- **AC-5:** Recall and noise for that task, from the implementer's knowledge-needs log, recorded with no causal claim.
- **AC-6:** Trigger (b) or (e) exercised once, with its outcome recorded.
- **AC-7:** No contract, lifecycle, authority, OWNERS, renderer, knowledge-lint, graph, `.claude/CLAUDE.md` or product-code change by the pilot. No software.

## Evidence limits
- The curation-failure evidence is two items from one package. The consumption evidence is one task (E-17).
- Owner availability is unknown.
- The renderer behaviour (E-12) and the lint behaviour (E-13) were verified by reading the code, not by running an Organisation package.
- The status convention has never been exercised.
- The Organisation `MISSING_PACKAGE` outcome is documented, not run ([D], §3).

---

## Annex B — Correction Round 2 report

### B.1 Findings N-1 … N-6
| N | Severity | Source evidence verified | Changes made | Sections affected | Disposition |
|---|---|---|---|---|---|
| N-1 | MAJOR | <ul><li>Revision 3 §5.3 l.237 ("The Principal designates")</li><li>Revision 3 review l.195 (a draft)</li><li>S2 l.76–89 (no approval field)</li><li>`briefing_output.py` l.153, l.176–178 (status printed verbatim)</li><li>`domain/briefing.py` l.355–359 (free text, no vocabulary)</li><li>Revision 3 §6 PD-7 row</li></ul> | <ul><li>The designation is now **the Principal's choice inside D-Q1-6 Path A**; the document no longer says the draft "designates".</li><li>The display is a precise `status` text convention that the existing renderer prints with no software change.</li><li>An honest boundary is stated: EKS prints what the package declares; no integrity check under Path A; authenticity rests on human review only.</li><li>The PD-7 row is added to E-8.</li><li>§19.2 is corrected.</li></ul> | §5, §7.6, §8.5, §9, §11, §12, §15.7, §17, §18, §19, §22, AC-3, AC-4; E-8, E-10, E-12 | Corrected. **Departure:** the commission asked me to "designate"; the document cannot, so the designation is placed in the Principal's decision with a recommendation |
| N-2 | MAJOR | Revision 3 l.54 (principles not ratified), l.423–434 (interlocks; the PD-5/7/10/11/12 group), §6 (the PD-3 pull-forward), §8 l.367–371 (PD-9 prerequisites) | <ul><li>D-Q1-1 is now **the five principles only**, and "as direction" is removed.</li><li>Every PD except PD-4 is deferred, with the reason for each.</li><li>A column now states what each "yes" establishes and what it does not authorise.</li><li>D-Q1-6 Path B carries the deferred set.</li></ul> | §7.3, §16, §18, §19, §22 | Corrected. **Consequence:** besides PD-3 and PD-10, the interlocks also defer PD-5, PD-7, PD-8, PD-11 and PD-12; PD-2 is deferred as not needed under Path A |
| N-3 | MINOR | S2 l.98, l.118–121; pilot l.492–498; M-6 (revision 3 l.380); renderer l.199–202 and JSON-only `criticality_depends_on` | <ul><li>K-1 is now in `conflicts[]` (printed) and in `criticality_depends_on`, which lists the Reading-B critical set.</li><li>The partial M-6 is spelled out item by item, including what is JSON-only and that there is no Notices line.</li></ul> | §13A, §15.3, §17, §22 D-Q1-7, AC-1, AC-4; E-11, E-12 | Corrected. The pilot **does** produce the Reading-B set, in the existing field |
| N-4 | MINOR | S2 l.87 "(Option A: none)"; pilot l.136 | <ul><li>The wording is "Option A: no steward or named maintainer".</li><li>The responsible person is in the pilot plan only.</li><li>ID-9 is marked as a separate governance act.</li></ul> | §9, §15.4, §21 O-2, AC-1, AC-7 | Corrected |
| N-5 | MINOR | lifecycle §3; the commission's exclusions | <ul><li>D-Q1-4 is now "pilot-only / reject".</li><li>The selection review is a pilot-plan condition: no lifecycle amendment and no PD-2 row.</li><li>Wider adoption is noted as outside the commission.</li></ul> | §7.5, §8.4, §9, §12, §18, §19, §22 | Corrected |
| N-6 | MINOR | the plan `20261130-1430-s5-…-plan.md` l.7; `docs/pks/2026-11-30-eks-instruction-disclosure-observation.md` l.25; PBDIGIT-434 l.12; `.claude/CLAUDE.md` EKS-85 line | <ul><li>(1) The S-5 citation is added.</li><li>(2) This file's stamp sorts after both earlier revisions; revision 2 is **not renamed** (it is history the reviews cite). The anomaly is noted in the header.</li><li>(3) The pilot's product story is a separately authorised prerequisite (§15.1, AC-4, AC-5).</li><li>(4) The `.claude/CLAUDE.md` line is recorded as a future consequence; it is not stale today and is not edited.</li></ul> | header, §3, §15, §20, AC-4, AC-5 | Corrected. **Departures:** items (2) and (4), as stated |

### B.2 Correction found by the author (not in the review)
**S-5 refusal reason.**
- Revisions 1 and 2 said the S-5 Organisation run was refused with `MISSING_PACKAGE`.
- The plan line (l.7) and the observation (l.25) record **`UNRESOLVED_PATH`**. Organisation was not yet mapped then.
- `MISSING_PACKAGE` applies only after PBDIGIT-434 (l.12).
- Corrected in §3 and §13B (a).
- The conclusion is unchanged: Organisation work receives no knowledge.

### B.3 Document-wide consistency report
| Checked | Result |
|---|---|
| Decisions and dependencies | D-Q1-1 … D-Q1-8 are separable; each states what it establishes and what it does not; the deferred set is listed once (D-Q1-1) and carried by Path B (D-Q1-6) |
| Open questions | O-2 no longer implies an OWNERS change; O-5 is unchanged |
| Evidence tables | renumbered to E-1 … E-18. Added: E-8 PD-7, E-9 interlocks, E-10 approval record, E-12 renderer and parser. Removed: none |
| Pilot boundaries and ACs | §15, §18, §19, AC-1 … AC-7 all use Path A, the §12 convention, K-1 handling per §13A, the product-story prerequisite, and "not `approved`" |
| Risks | added: the self-declared status text; partial M-6 |
| Contract references | no approval field, no package-level authority and no named maintainer anywhere in Path A; every amendment sits in Path B |
| Authority references | "approved" never claimed; the digest never presented as authenticity; item authority as stated |
| Lifecycle references | no amendment; the selection review is a pilot-plan condition only |
| Terminology | "ratify as direction" removed; "designates" used only for the Principal |
| Citations | the S-5 citation is added and its reason corrected (B.2) |
| Revision history | revisions 1 and 2 and both reviews are unchanged; supersession is in the header |

**No implementation, migration, renderer, contract, lifecycle, OWNERS or `.claude/CLAUDE.md` change occurred.** This round created this file and updated the EKS-99 story status.

*(Annex B is carried from revision 3 unchanged. "This file" in it means revision 3.)*

---

## Annex C — Revision 3.1 text-correction report

**Source of the findings:** `docs/eks/evaluation/20261201-eks-99-q1-revision-3-focused-re-review.md` (findings 1–7 and the B.2 label note). **Verification:** bounded self-verification only, as the commission specifies. No independent review was commissioned.

### C.1 Correction map
| # | Finding | Evidence verified | Changed in 3.1 | Still proposed or deferred |
|---|---|---|---|---|
| 1 | The meaning of the act is undefined; it was called an "acceptance act" | lifecycle §3–§4 (`approved` = all §4 gates; "objective"); OWNERS "Quality gates must pass"; knowledge-lint covers front matter only (E-13); revision 3 PD-2 | <ul><li>§12 now **defines the display-only act**: it records (i) the selection-review outcome for one package revision and (ii) the permission to supply it as a reviewed, non-approved index. Nothing else.</li><li>A table distinguishes the review, the decision, the display, the lifecycle transition, source authority, package authority, what EKS verifies and what it does not.</li><li>§12 explains **why it is not reviewed → approved**: the §4 gates cannot be shown to hold for a YAML package, and the only package mapping (PD-2 + PD-10) is deferred.</li><li>"Acceptance act" is replaced by "display-only act" in §7.6 and §8.5. §15.7, D-Q1-6, AC-3 and §17 are reconciled.</li></ul> | the act itself and its record, both D-Q1-6 |
| 2 | Path A's origin not disclosed | revision 3 l.204 (V-2: "low", "rejected as primary; the fallback if PD-10 is not ratified"); l.206 and l.211 (V-4 = PD-10); l.417 | <ul><li>§12 "Origin of Path A" cites V-2, states that this document does not reverse the general assessment, and gives four reasons for using V-2 for one bounded pilot.</li><li>§16 adds Path A and Path B rows (V-2, V-4).</li><li>D-Q1-6 names both.</li><li>Path A is stated as a proposal.</li></ul> | Path A itself (D-Q1-6) |
| 3 | "Never approved" was grounded on non-ratified sources | revision 3 review l.189 (a draft that enacts nothing); PD-7 (deferred) | §12 now states the restriction as **this proposal's own**, following from the finding 1 reasoning and established only if the Principal agrees, through D-Q1-6. The draft and PD-7 are cited as *consistent with* it only | the restriction (D-Q1-6) |
| 4 | PD-2's deferral reason | revision 3 l.426 (PD-1 … PD-3 separately ratifiable); PD-2 l.289–302 | <ul><li>§12 states that the pilot **informally uses** the lifecycle states, the §2 roles and the §3 `reviewed` guards (with their YAML reading), and **does not use** PD-2's §4 gate mapping, which would define `approved`.</li><li>D-Q1-1 now gives this as the reason, labelled as this document's recommendation, not an interlock.</li></ul> | PD-2 (deferred) |
| 5 | P-B in tension with the pilot | revision 3 l.59 (P-B made concrete by PD-2, PD-3, PD-11) | §12 adds a P-B paragraph distinguishing reuse of existing mechanisms, informal bounded application (the responsible person as a pilot-plan role, not an ownership authority, not in OWNERS), deferred formal adoption (PD-2, PD-3, PD-11), and future amendments (ID-12, ID-9) | PD-2, PD-3, PD-11; ID-9; ID-12 |
| 6 | Constitution l.43 and L-PORTAL | Constitution l.43; `schema/statuses.yaml` (8 values); `knowledge-lint.php` l.406 | <ul><li>§16 L-PORTAL consequence (vi): the convention starts with a governed value but is not as a whole a `statuses.yaml` value, and lint cannot detect it.</li><li>The README amendment would have to state the relation (§19.2).</li><li>A risk row is added in §17.</li></ul>No Constitution, README or `statuses.yaml` change, and no new vocabulary | the README amendment (a consequence of D-Q1-2) |
| 7 | Status wording and YAML | `domain/briefing.py` l.293–297, l.358; `briefing_output.py` l.153, l.176–178; `tests/test_briefing.py` l.390 | <ul><li>The convention is now `'reviewed; index, not authority; display-only ARB act <ruling id> in <designated record>; not approved; act not verified by EKS'`, a **single-quoted** YAML scalar.</li><li>"Act not verified by EKS" replaces "not verified by EKS", because EKS does verify extracts.</li><li>"Index, not authority" is kept, matching the Membership pilot's tested "NOT authoritative".</li><li>**Self-check:** the quoted string, including a `: ` inside the record, loads with `yaml.safe_load` as text, and the engine's `_text(…, 'status', 'package')` returns it unchanged (run 2026-12-01; no file changed).</li></ul> | the convention (D-Q1-6) |
| + | The B.2 label: `MISSING_PACKAGE` for Organisation | PBDIGIT-434 l.12 (a statement, no run); `domain/briefing.py` l.69 (the reason exists) | §3 now labels it **[D]**; the [V] label stays only on the `UNRESOLVED_PATH` refusal. Added to Evidence limits. No run was made | — |

### C.2 Document-wide consistency report (revision 3.1)
| Checked | Result |
|---|---|
| Operating model, Path A, D-Q1-6 | §7.6, §8.5, §12, §15.7, §16, §18, D-Q1-6 and AC-3 all use "display-only act" with the §12 definition |
| Remaining use of "acceptance act" | one, in E-8, quoting revision 3's "separate acceptance act (ID-12)" for contract amendments. A different act, quoted verbatim, so kept |
| Lifecycle | unchanged. The pilot's informal use is stated, and "never `approved`" is this proposal's restriction |
| Package authority and status | "index, not authority" in the convention. No package-level `authority` field. Item authority as stated |
| Ratification wording | D-Q1-1 is still principles only. "Establishes / does not" covers every row |
| Roles, P-B, the PD-2/PD-3/PD-11 deferral | reconciled in §12 and D-Q1-1. The responsible person is in the pilot plan only |
| L-PORTAL, Constitution, README | consequence (vi) added, and the README scope extended (§19.2) |
| Risks | three rows revised or added (§17) |
| Acceptance criteria | AC-3 requires the cited elements and a parsing status. The other ACs are unchanged |
| Evidence labels | the `MISSING_PACKAGE` claim is [D]. No other label changed |
| Annexes and revision history | Annex B carried unchanged. Header updated. Revisions 1, 2 and 3 and all three reviews unchanged |

### C.3 Open prerequisites and consequences (unchanged in substance; restated)
**Principal decisions:**
- D-Q1-1 … D-Q1-8, including the record designation in D-Q1-6;
- O-2, the responsible person;
- O-3, AI curator and reviewer.

**Governance acts, if chosen:**
- the README amendment (L-PORTAL), including the status relation;
- the Knowledge Manager's concurrence with the pilot review condition.

**Separate work:**
- the PublicDigit product story for the pilot task;
- ID-9 (OWNERS) and ID-12 (contract), outside Path A.

**Consequence:** the `.claude/CLAUDE.md` EKS-85 line becomes stale if the pilot delivers.

**No implementation, ratification, migration, contract, lifecycle, OWNERS, Constitution, README, `statuses.yaml`, parser, renderer, lint, graph or `.claude/CLAUDE.md` change occurred in revision 3.1.**
