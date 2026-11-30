# EKS-99 Q1 — Decision document, revision 2: the CAP-03 Knowledge curation operating model for PKS supply

| | |
|---|---|
| **1. Identifier** | EKS-99 Q1, decision document **revision 2** |
| **2. Status** | **PROPOSAL, awaiting a fresh independent review, then the Principal's decision.** It enacts nothing: no package is created, moved, renamed or promoted; no contract, lifecycle, authority, OWNERS or software change. **Not accepted.** |
| **Supersedes** | Revision 1 (`cbab2c102`, file `20261130-2359-eks-99-q1-decision-brief-cap03-knowledge-curation.md`). That file is left unchanged as history. Its review is recorded verbatim at `docs/eks/evaluation/20261130-eks-99-q1-decision-document-independent-review.md` (REVISE: 1 BLOCKING, 6 MAJOR, 4 MINOR; sha256 `e7444a19…2ee0`) |
| **Commission** | "Principal DDD Architect Commission — EKS-99 Q1 Decision Document Correction Round 1" (2026-11-30): document correction only, then a fresh independent review, then STOP |
| **Builds on** | <ul><li>Proposal revision 3 (`20261127-2345-eks-q1-pks-package-supply-proposal.md`, `549a74223`; PD-1 … PD-12, ID-1 … ID-14)</li><li>Its review (`20261128-1000-eks-99-q1-revision-3-independent-review.md`: ACCEPT WITH CHANGES; draft Principal decision §6)</li></ul> |
| **Labels** | <ul><li>[V] verified against the primary source in this revision</li><li>[A] existing accepted decision</li><li>[D] documented by a secondary or evaluative source (not re-derived here)</li><li>[I] architectural interpretation</li><li>[P] proposal</li><li>[O] open question</li><li>[R] recommendation</li></ul> |

The correction report (finding → change → evidence) is **Annex A**.

## 3. Problem statement
- **[V]** EKS has a working **consumption** side: the briefing, the per-clause verbatim check (EKS-110), verification references (EKS-115) and the contribution record (EKS-117). It has no operating **supply** side.
- **[V]** Product knowledge reaches the briefing only through hand-written packages. There is one, the non-authoritative Membership pilot (`status: draft-validation-instance (NOT authoritative)`, pilot l.130), for 1 of 15 product contexts.
- **[V]** A briefing for any other context is refused (`MISSING_PACKAGE`; the S-5 Organisation run).
- **The question:** how is the **existing capability CAP-03 Knowledge curation** operated? Product knowledge must be selected from evidence, interpreted by a curator, checked, reviewed by humans, maintained and consumed. This must happen without redesigning EKS and without changing the accepted S2 contract in this commission.

## 4. Verified repository evidence
| # | Evidence | Label |
|---|---|---|
| E-1 | BASELINE-002 capability map l.20–21: CAP-03 Knowledge curation, BC-1, **"not built"**; CAP-04 merged into CAP-03 | [V][A] |
| E-2 | Constitution l.84: *"AI-generated knowledge enters as `authority: generated` (usually `status: draft`)."* | [V][A] |
| E-3 | Constitution l.87: *"Reusable AI context is packaged as **Knowledge Packages** (`portal/packages/`) so the right bundle can be loaded for a task."* | [V][A] |
| E-4 | `docs/knowledge/portal/packages/` holds `README.md` (frontmatter `status: approved`, `authority: authoritative`, owner nab.raj.sharma) and two **purpose bundles**, `implement-aggregate.yaml` and `architecture-review.yaml`. Fields: `package`, `knowledge_id`, `purpose`, `audience`, `includes`, `code_refs`. The README's Format section defines the manifest as an `includes` list. Its "Available packages" section lists the two bundles. | [V] |
| E-5 | `_meta/lifecycle.md` §2 roles:<ul><li>draft→discovery: Author</li><li>discovery→reviewed: Peer reviewer</li><li>reviewed→approved: ARB / Chief Architect</li><li>approved→baseline: Knowledge/Release Manager</li><li>baseline→frozen: Governance Board</li><li>frozen→superseded: only via ADR</li><li>any→archived: Knowledge Manager</li></ul>"Roles map to people in OWNERS." §3 transition guards (`reviewed`: traceability, metadata, no broken links; `approved`: all §4 gates plus `reviewed_by`). §4 quality gates = the knowledge-lint rules. | [V][A] |
| E-6 | `_meta/OWNERS`:<ul><li>The Knowledge Manager (assigned) is "responsible for … lifecycle governance, lint rules, archive decisions, and the quarterly knowledge audit".</li><li>"Move a doc to `status: approved`" requires "Peer reviewer + (ARB / Chief Architect)".</li><li>Domain-owner rows: 14 (elections/election share one). Two are assigned (adjudication, shared) and **12 are "(to assign)"**, including organisation.</li></ul> | [V] |
| E-7 | **S2 package contract v1**, accepted with conditions at `0f3d8ff48`: 12 elements (S2 l.76–89):<ul><li>element 3: per-item authority "as the source states it";</li><li>element 10: `owner` = the product, plus the steward role if any (Option A: none), with "named maintainer (Option B)" deferred to v2;</li><li>element 11: `reviewed_at_commit`.</li></ul>`criticality_depends_on` names "a source conflict (e.g. K-1)" (S2 l.98). A package "references sources; it is never" itself the authority (S2 §2.1 l.62). The format extends the existing package-manifest form (S2 l.53). | [V][A] |
| E-8 | **Revision 3 §6** classifies the changes revision 3 needs (l.265–282):<ul><li>package-level `authority`: S2 v1.x amendment;</li><li>`approval` reference: v1.x amendment;</li><li>`reviewed_at_commit` full-hash rule: v1.x;</li><li>named owner via OWNERS: v2 pull-forward of element 10, "needs explicit acceptance";</li><li>freshness notices: v2 pull-forward of element 5;</li><li>`.yaml` required: v1.x.</li></ul>"S2 is not changed by this proposal. The amendments need a separate acceptance act (ID-12)." Package-level `status` is the existing engine contract. | [V] |
| E-9 | **The Organisation evidence.**<ul><li>The product decision record `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` is headed (l.3) **"PROPOSED discovery evidence. Not accepted, not ratified."**</li><li>It is also the Membership pilot's source (pilot l.165 onward). There, every item's authority is quoted as the source states it and marked "Unresolved (conflict K-1)".</li><li>K-1 is defined as a dual reading (S3-0 l.61). **Reading A:** the rows' recorded Principal acts govern. **Reading B:** the header and section status lines govern, so only ARB-marked items and items covered by a ratification act carry a ratified basis.</li><li>K-1 is unresolved and the Principal's to decide (S2 l.228).</li><li>Organisation is mapped (`bounded-contexts.yaml` l.89). There is no Organisation package and no `docs/knowledge/domains/organisation/`.</li></ul>**No count of Organisation decisions is claimed.** | [V][A] |
| E-10 | **knowledge-lint** (`scripts/knowledge-lint.php`):<ul><li>Its main pass reads Markdown documents with frontmatter.</li><li>For `portal/packages/*.yaml` it **registers each `knowledge_id` as a valid relationship target** (l.368–378). That registration has no duplicate check; it overwrites.</li><li>It **raises an error for every `includes` / `includes_optional` id that does not resolve** (l.563–571).</li><li>It does **not** validate a package's shape, status, authority, provenance or extracts.</li></ul>**knowledge-graph** (`scripts/knowledge-graph.php` l.60–67) adds each package as a node of type `package` with context **`global`**, and draws `includes` edges only. **Built EKS checks:** the package parser and shape rules (`domain/briefing.py`), the per-clause verbatim check (EKS-110), the context-map completeness test (PBDIGIT-434). **Not built:** `package check` (PD-8, ID-2) and approval verification (PD-10, ID-2/ID-3). | [V] |
| E-11 | **R-101** (ARB log l.87, ACCEPTED 2026-11-27): `pks/` is "product-owned Product Knowledge"; EKS is product-independent; §5 lists `docs/knowledge` as a PKS location and does not settle placement. **R-102** (l.88, ACCEPTED 2026-11-30): EKS supports the development, maintenance, assessment and governed improvement of PKS; human authority is preserved. | [V][A] |
| E-12 | **DEC-1:** FR-11/SR-2 "PKS grows with the product" (working requirements); §7.2 deterministic, task text never interpreted; §8 l.244 "any new file stays under `pks/`", which the revision 3 review reads as conditional on a new structure (review §6). | [V][A] |
| E-13 | **D-210.**<ul><li>EKS-110 states its root cause [V]: the package format "cannot carry, cite or verify a clause from the accepted text" a decision points to. It was repaired by an **engine change** (per-clause provenance) (`EKS-110…md` l.15–22).</li><li>As a result, the curator quoted the row's gate clauses and the operative rule was not delivered.</li></ul> | [V] |
| E-14 | **D-331:** the PBDIGIT-209 independent review states that the extract "leaves out the 'Allowed: security fixes; critical defect fixes; necessary maintenance' line" (`docs/publicdigit/architecture/reviews/2026-11-30-pbdigit209-independent-review-and-eks-pilot-evaluation.md` l.61). This is a selection (extract-completeness) issue. | [V] that the review states it |
| E-15 | **Consumption figures**, from the same review (l.74–82), as the reviewer counted them. Recall is **5 of 14 (about 36%)** counted generously and **about 1–2 of 14 (7–14%)** counted strictly. Noise: **13 of 16** critical items irrelevant. The implementer counted "about 11" irrelevant (`20261130-pbdigit209-pilot/summary.md` l.25); the review reconciles this as 11 named plus D-160/D-219 "not applicable" (l.82). One task only. | [D] |
| E-16 | **EKS-117 record:** it states what EKS "prepared and printed" and "claims nothing about consumption, influence, verification or outcome" (`EKS-117…md` l.29–30). It **cannot show that an item is missing**. | [V][A] |

## 5. Current-state architecture and gaps
| Stage | Exists [V] | Gap |
|---|---|---|
| Evidence | the decision record, ADRs, reviews, evidence folders | no stated rule for *which* evidence a package draws on |
| Interpretation | done ad hoc by EKS sessions (EKS-80) | no curation method; no assigned curator |
| Validation | parser and shape, verbatim check (E-10) | no `package check`; nothing checks *selection* |
| Review / acceptance | the EKP lifecycle and OWNERS (E-5, E-6) | not applied to packages; the pilot is `draft-validation-instance` |
| Storage | the Membership pilot under `docs/eks/…`; purpose bundles in `portal/packages/` | placement undecided (PD-4) |
| Supply | `--package` on the CLI | no listing script (ID-5); no reviewed package |
| Ownership | the Knowledge Manager is assigned | 12 of 14 domain-owner rows unassigned, Organisation among them (E-6) |
| Maintenance | `reviewed_at_commit` (S2 element 11) | no trigger has a responsible person |
| Feedback | EKS-100, EKS-117 records, reviews | consumption findings do not become curation work |

## 6. Constraints and accepted principles
- **[A]** EKS is product-independent and PKS is product-owned (R-101). Human authority is preserved (R-102).
- **[A]** EKS is deterministic: it does not interpret prose or task text (DEC-1 §7.2).
- **[A]** Role ≠ capability ≠ agent. Reuse the existing capability (E-1), lifecycle and authority values (E-5) and roles (E-6). No duplicate (ES-005.4). No new structure without demonstrated insufficiency (R-37).
- **[A]** The **accepted S2 v1 contract** (E-7) is the package shape. **Amendments and pull-forwards (E-8) are not accepted.** They need a separate act (ID-12).
- **Commission exclusions:**
  - contract, lifecycle and authority changes;
  - PD-10, `package check` and knowledge-lint work;
  - migration;
  - mass generation;
  - new agents, capabilities or software;
  - trigger automation;
  - product implementation.

## 7. CAP-03 operating model [P]
CAP-03 is operated as **a governed curation cycle that uses existing mechanisms**. Its parts:

1. **Method (EKS, product-independent):** a curation guide covering:
   - evidence selection (§13A);
   - critical versus by-reference;
   - choosing the **operative** clause, including its permissive and conditional parts;
   - recording conflicts, gaps and `criticality_depends_on`;
   - `selection_basis`.
2. **Template (EKS):** the accepted S2 v1 shape (E-7), unchanged.
3. **Existing deterministic checks (EKS):** the parser and shape rules, and the per-clause verbatim check (E-10). `package check` (ID-2) is **not part of this model**. It is a dependency of PD-8 within D-Q1-1, separately authorised if wanted.
4. **Interpretation (curator, human or AI):** §10.
5. **Review (peer reviewer), including the selection review:** §10, §12.
6. **Acceptance act (ARB / Chief Architect):** §12. What the act can confer depends on D-Q1-1 and D-Q1-6.
7. **Triggers and feedback** are duties of named people, not automation: §13, §14.

## 8. Knowledge-supply lifecycle [P]
1. **Evidence:** collect the sources for the scoped context (§13A).
2. **draft → discovery (Author / curator):** a candidate in S2 v1 shape, `status: draft`, then `discovery`. Each item's authority is quoted as the source states it (element 3). Each critical marking states its `criticality_depends_on`, for example K-1.
3. **Deterministic checks:** the parser and verbatim check pass.
4. **discovery → reviewed (peer reviewer):** the existing §3 `reviewed` guards (traceability, metadata, no broken links), **plus the proposed selection review** (§10, §12).
5. **Acceptance act (ARB / Chief Architect)**, recorded in the ARB rulings log (§12). Under the recommended path the act is **display-only** and the package **is not promoted to `approved`** (§12, D-Q1-6).
6. **Supply:** passed with `--package` (the listing script ID-5 is not built).
7. **Consumption:** EKS-117 records show what was **prepared and printed** (E-16), not what was read or used.
8. **Maintenance:** a trigger (§13B) opens a new candidate revision. It goes through the same cycle. A trigger never approves or updates anything.

## 9. Roles and responsibilities [P]
| Role (E-5, E-6) | In CAP-03 | Never |
|---|---|---|
| **Author / curator**: a human, or an AI agent under commission (O-3) | forms and revises the candidate; records `selection_basis`, gaps, conflicts and `criticality_depends_on` | reviews or accepts its own work; marks anything authoritative |
| **Peer reviewer**: a person per OWNERS (O-3 asks whether an independent agent may prepare the review for a person to confirm) | performs discovery → reviewed, including the selection review | passes a candidate because the checks pass |
| **ARB / Chief Architect** | makes the acceptance act in the ARB rulings log | accepts without a recorded selection review (if D-Q1-4 is adopted) |
| **Responsible person for the pilot context** (O-2; the Organisation row is "(to assign)") | owns triggers (b) and (e) for the pilot | — |
| **Knowledge Manager** (assigned) | owns lifecycle governance, and therefore the selection-review deviation (§12); runs the quarterly audit | — |
| **EKS** (mechanism) | supplies the method, template and checks; delivers | interprets, decides, or writes PKS on its own |

## 10. Interpretation and semantic-review boundaries
**Deterministic checks can establish [V]:**
- the shape;
- that an extract is verbatim at its cited line (EKS-110);
- that context keys exist;
- that ids are unique within the parser.

With `package check` (not built) they could also establish provenance at `reviewed_at_commit` for every item.

**Deterministic checks cannot establish:**
- that the selected decisions are the relevant ones;
- that an extract carries the **operative** clause, including its permissive and conditional parts;
- that the criticality is right;
- that nothing relevant was omitted.

**The proposed selection review [P]** asks the peer reviewer to record:
- per critical item: "operative clause present: yes / partial / no, and why";
- per package: "known relevant decisions not included: a list, or none";
- the evidence the reviewer opened.

**What the evidence supports:**
- **D-331 [V]** (E-14): the omitted permissive line is exactly what the per-item question targets.
- **D-210 [V]** (E-13): the primary cause was a format limit, fixed by an engine change. **[I]** A selection review asking "is the operative rule delivered?" would plausibly have flagged that the delivered gate clauses were not the deciding rule. That is an interpretation, not observed evidence.

## 11. Validation model
| Check | Deterministic? | Status [V] |
|---|---|---|
| S2 shape, required fields | yes | parser built |
| Extracts verbatim at the cited line | yes | built (EKS-110) |
| Provenance of every item at `reviewed_at_commit` | yes | **not built** (`package check`, ID-2) |
| Context exists; one package per context | yes | parser; PBDIGIT-434 test |
| Approval act matches content (digest) | yes: **integrity, not authenticity**. The digest shows the content is unchanged since the act. It does **not** show who made the act; authenticity rests on human review of git history (revision 3 review §6) | **not built** (PD-10, ID-2/ID-3) |
| knowledge-lint and graph, if under L-PORTAL | registers the id; checks `includes` only; graph labels the package `global` | built (E-10); **no S2 validation** |
| Selection, operative clause, relevance, completeness | **no** | the human selection review (§10) |

## 12. Lifecycle and authority integration
- **Lifecycle:** reuse E-5 unchanged. There is **no new state and no change to `statuses.yaml`.** The package status vocabulary is the engine's existing package-level `status` (E-8).
- **The selection review is a new procedural guard [P].** It is an added condition on the existing discovery → reviewed transition for packages, beyond the lifecycle §3 `reviewed` guards. This makes it **a deviation from the lifecycle as written**, and it must be named as one:
  - PD-2 (revision 3, **not ratified**) maps the §4 gates to package equivalents "with named deviations". The selection review would be one more named row in that mapping, attached to the `reviewed` guard.
  - Owner: the **Knowledge Manager** (lifecycle governance, E-6).
  - Acceptance: a Principal decision (D-Q1-4), recorded with the Knowledge Manager's concurrence. If PD-2 is not ratified, the guard applies to the pilot only, as a rule of its plan.
- **The acceptance act and `approved`:**
  - Revision 3 review §6: "Until PD-10 is implemented, approval is display-only (V-2) and never 'approved'". The same draft designates **the ARB rulings log as the approval record**.
  - Revision 3 §5.3 recommends the same record and allows the product decision record **only after K-1 is decided** (l.237).
  - Therefore, **without PD-10 built, a package cannot be `approved`**. The ARB act is display-only: the briefing may show the claimed status and act reference, unverified.
- **Package-level authority:**
  - S2 v1 has **no package-level `authority` field** (that is a v1.x amendment, E-8). Under S2 v1, the "never authoritative" guarantee rests on S2 §2.1 (a package is an index, never the authority), on item authority as the source states it, and on the package's status text, as in the Membership pilot.
  - If ID-12 is accepted, PD-1 applies: package `authority` ∈ {generated, derived, provisional}, never `authoritative`. An AI-authored package is `generated` (E-2).

## 13. Triggers, granularity and maintenance
### A. Evidence for curation, and how its authority is represented
- **Sources:**
  - rows of the product decision record;
  - accepted ADRs and ARB rulings;
  - accepted designs and the context map;
  - approved requirements;
  - verification evidence;
  - reviews;
  - corrections and supersessions.
- **Representing authority (S2 v1, E-7):** each item's authority is quoted **as the source states it**. For the decision record this means the header (l.3, "PROPOSED … Not accepted, not ratified"), the section status line, and the row's capacity/provenance label, exactly as the Membership pilot does.
- **K-1:** an item may be marked critical only with `criticality_depends_on: K-1` stated. That marking assumes Reading A. Under Reading B, only ARB-marked rows and rows covered by a ratification act would keep a ratified basis (E-9).
- **This replaces revision 1's rule "proposals may never be critical; cite only accepted sources".** That rule contradicted the accepted S2 v1 practice (E-7, E-9) and would have excluded the record entirely.
- **What is not relaxed:** criticality is never presented as authority (S2 §2.4). Discovery notes and proposals that are not product decisions are cited only as gaps or context.
- **K-1 itself is not decided here.** It is decision D-Q1-7.

### B. Triggers (pilot context only) [P]
A trigger **starts a curation review only**. It never approves, promotes or edits knowledge. No trigger is automated.

| # | Trigger | Evidence that starts it | Responsible | Status |
|---|---|---|---|---|
| (b) | A new or changed row in the cited sources naming Organisation | the row (git history of the source) | the responsible person for the pilot (O-2) | proposed for the pilot |
| (d) | Quarterly audit | the existing Knowledge Manager audit (E-6), plus a `reviewed_at_commit` age check by reading the file | Knowledge Manager | proposed for the pilot |
| (e) | A consumption finding | a **review observation** or an **EKS-100 row** stating a missing, wrong or noisy item. An EKS-117 record is supporting data only, never the basis: it cannot show absence (E-16) | the responsible person for the pilot (O-2) | proposed for the pilot |
| (a) | `MISSING_PACKAGE` | a **confirmed refusal with its reason**, checked against the verified context inventory (`bounded-contexts.yaml`) | — | **not adopted as a standing trigger.** It is recorded only as the evidence that selected Organisation (S-5). Applying it to the other 13 contexts would mean backlog generation across contexts without responsible people (E-6) |
| (c) | Story closure (EP-02 item 6) | — | — | **not adopted** until EP-02 item 6 is separately accepted (ID-11) |

Wider adoption is not proposed. It needs owners assigned (ID-9) and pilot evidence.

### C. Granularity: analysis [I]; decision deferred [O]
- **G-1:** one package per context (S2 v1), with better `applicability` wording. No contract change.
- **G-2:** per context, with item-level scope metadata so the briefing could select items. Needs an S2 change and a briefing change.
- **G-3:** purpose-oriented bundles, the form of the existing portal packages (E-4). Needs a contract change.
- **[R]** Pilot with G-1. Measure noise. Decide G-2 or G-3 later, as a separate contract decision on that evidence (E-15 is one task).

## 14. Feedback mechanism [P]
- **Inputs:**
  - review observations;
  - EKS-100 rows;
  - confirmed refusals;
  - EKS-117 records, as supporting data on what was supplied.
- **Path:** observation → a backlog item against the pilot package → the responsible person → a new candidate revision → the §8 cycle. Pilot context only. Nothing is automatic.

## 15. Organisation pilot [P] (requires D-Q1-8; not authorised here)
1. **Prerequisites:** the Principal's decisions D-Q1-1 to D-Q1-8. Under the recommended path (Path A, D-Q1-6), **no contract amendment and no software is a prerequisite**.
2. **Scope note:** which Organisation decisions are relevant to current work. Approved by the responsible person (O-2) or the Principal.
3. **Evidence:** per §13A, with authority as the source states it and K-1 carried in `criticality_depends_on` (unless K-1 is decided first).
4. **Curation:** a commissioned curator drafts a G-1 package in **strict S2 v1 shape**:
   - no package-level `authority`;
   - `owner` = the product, plus the steward role if any (element 10, Option A);
   - no `approval` reference;
   - `status: draft` → `discovery`.
5. **Checks:** the parser and verbatim check pass.
6. **Peer review with the selection review** → `status: reviewed`.
7. **Acceptance act:** the ARB / Chief Architect records a **display-only act** in the ARB rulings log. **The package is not promoted to `approved`** (PD-10 not built).
8. **Placement:** per D-Q1-2. **Under L-PORTAL** this means amending the README first (§16, D-Q1-2). Otherwise the package stays beside the Membership pilot until placement is decided. No migration either way.
9. **Consumption:** one real, bounded Organisation task. Its briefing **delivers** (exit 0) instead of refusing. The EKS-117 record shows what was prepared and printed.
10. **Evaluation:** recall and noise for that task, recorded in the EKS-100 / pilot-review style, with no causal claim.
11. **Maintenance:** exercise trigger (b) or (e) once.
12. **Limits:** no Organisation redesign; no product implementation; no other context.

## 16. Alternatives considered
| Alternative | Assessment |
|---|---|
| **A1:** hand-made, ad-hoc packages (status quo) | no owner, review or maintenance (RC-D) |
| **A2:** a new knowledge agent or capability | duplicates CAP-03 (E-1); R-37 |
| **A3:** automated package generation | interpretation inside EKS violates DEC-1 §7.2. D-331 (E-14) shows selection needs judgement |
| **A4:** generate packages for all missing contexts | mass generation excluded; method unproven; owners unassigned |
| **A5 [R]:** the governed cycle above, one pilot, G-1, strict S2 v1 | the smallest option; reuses everything |
| **Path B:** accept ID-12 (PD-1, PD-3, PD-10 fields) and build PD-10 before the pilot, so the pilot can reach `approved` | sound, but it puts a contract act and software (ID-2/ID-3) ahead of any evidence that the curation cycle works. Better decided with pilot evidence (D-Q1-6) |

**Placement (PD-4).** This is the Principal's choice. The revision 3 review **did not reject** either branch; it reframed the question (review §6):
- **L-PORTAL** (`docs/knowledge/portal/packages/`), *if a briefing index is a Knowledge Package under Constitution l.87*:
  - **For:** E-3; S2 l.53; R-101 §5 names `docs/knowledge` as a PKS location.
  - **Consequences [V]:**
    - **(i)** The README must be amended. It is `status: approved`, `authority: authoritative`, defines the format as an `includes` manifest and lists the available packages. Re-approval needs a peer reviewer and the ARB / Chief Architect (E-6).
    - **(ii)** **Two package formats share one folder and one README:** purpose bundles (`includes`) and per-context S2 packages.
    - **(iii)** knowledge-lint registers the S2 package's `knowledge_id` as a valid target and validates nothing else in it. Package ids get no duplicate check. The graph adds a `global` node with no edges, because S2 packages have no `includes` (E-10). Reading `scope.context` would be tooling work (ID-13).
    - **(iv)** DEC-1 §8 l.244 must be read as conditional on a new structure (review §6), or amended.
    - **(v)** The ADR's planned migration of `docs/knowledge/` cards may later affect the folder (revision 3 §3.2).
- **L-PKS** (`pks/packages/`), *if it is a distinct artefact*:
  - **For:** R-101 §1, DEC-1 §8.
  - **Needs:** an interpretation of l.87 (R-38) and an ARB act with an explicit R-37 override.
- **[R] L-PORTAL**, as a judgement on the corrected question: the Constitution names the function, and S2 calls the package an extension of the manifest form. It is **not settled by the review**.

## 17. Trade-offs and risks
| Risk | Mitigation |
|---|---|
| Human review effort per package | the pilot measures it; one context |
| A curator selects wrongly | the selection review; an independent reviewer |
| A "reviewed + display-only act" is read as approved or authoritative | the act and briefing say "display-only, not verified"; item authority stays as the source states it |
| K-1 decided against the rows (Reading B) | `criticality_depends_on: K-1`; the critical set is re-derived (S2 l.98, pilot l.150) |
| No responsible person for Organisation | the pilot cannot start without O-2 answered |
| Noise persists under G-1 | measured; G-2 or G-3 decided on the evidence |
| L-PORTAL: two formats in one folder; a lint blind spot | README amendment; S2 checks remain EKS's |
| Path A defers verified approval | Path B stays open with pilot evidence |

## 18. Minimum proposed architecture
**No new software, agent, capability, lifecycle state, authority value or contract element.** It consists of:
- the accepted S2 v1 template;
- one curation-method guide;
- the existing checks;
- the existing lifecycle, plus one named, Knowledge-Manager-owned selection-review guard;
- the existing roles, plus one responsible person for the pilot;
- the ARB rulings log as the act record (display-only);
- three pilot-scoped triggers as human duties;
- one placement decision;
- one pilot.

`package check` (ID-2) and PD-10 (ID-2/ID-3) are **outside** this minimum. They belong to Path B and D-Q1-1, each separately authorised.

## 19. Sequencing, if accepted
1. Principal decisions D-Q1-1 to D-Q1-8, plus answers to O-2 and O-3.
2. Governance acts:
   - the selection-review guard recorded (Knowledge Manager);
   - if L-PORTAL, the README amendment (peer reviewer + ARB / Chief Architect);
   - under Path B only: ID-12 and the approval-record designation.
3. Documentation story: the curation-method guide.
4. Pilot story and plan, then approval.
5. **Path B only:** ID-2, then ID-3, test-first, each separately authorised.
6. The pilot runs (§15).
7. Pilot evaluation report.
8. Decisions on granularity, Path B and wider rollout, taken on the evidence.

No step authorises the next.

## 20. Scope and exclusions
**Not authorised by this document:**
- CAP-03 implementation;
- the pilot and Organisation package creation;
- package promotion;
- contract, lifecycle or authority changes;
- PD-10, `package check` or knowledge-lint work;
- migration of the Membership pilot;
- mass generation or automation;
- new agents, capabilities or software;
- product implementation;
- EKS-114, EKS-116, channel 2 and RC-I.

**Recorded, not acted on:**
- 12 of 14 OWNERS rows are unassigned;
- EP-02 item 6 is only proposed;
- package `knowledge_id`s get no duplicate check in lint (E-10).

## 21. Open questions
- **O-1:** granularity G-1, G-2 or G-3, after the pilot.
- **O-2:** who is the responsible person for Organisation (an OWNERS row, ID-9, or the Principal acting for the pilot)?
- **O-3:** may an AI agent be the curator? May an independent agent prepare the selection review for a named person to confirm? Lifecycle §2 says roles "map to people in OWNERS".
- **O-4:** adopt EP-02 item 6 (trigger c)?
- **O-5:** if L-PORTAL is chosen, does the Membership pilot move now, later (PD-9 / revision 3 §8) or never? **[R]** later and separately; the Organisation pilot does not need it.

## 22. Decision options and recommendation
Each row is a separate decision. Ratifying one does not ratify another.

| # | Decision | Options | Recommendation [R] |
|---|---|---|---|
| D-Q1-1 | Revision 3 principles and PD-1 … PD-12 per the review §6 draft | ratify / ratify a subset / defer | Ratify the principles and PD-2, PD-3 and PD-8 **as direction**, PD-10 as an integrity-only control. **Defer** the parts that need ID-12, and all implementation, until after the pilot (Path A) |
| D-Q1-2 | PD-4 placement | L-PORTAL (+ README amendment, DEC-1 §8 reading) / L-PKS (+ l.87 interpretation, ARB act with R-37 override) | L-PORTAL |
| D-Q1-3 | Adopt the CAP-03 operating model (§7–§11) | adopt / revise | Adopt |
| D-Q1-4 | The selection-review guard, as a named deviation owned by the Knowledge Manager | adopt / pilot-only / reject | Adopt, **pilot-only** until the pilot is evaluated |
| D-Q1-5 | Triggers (b), (d), (e), **Organisation pilot only**; (a) and (c) not adopted | adopt / subset | Adopt |
| D-Q1-6 | Contract path for the pilot | **A:** strict S2 v1, end state "reviewed + display-only act" / **B:** accept ID-12 and build PD-10 first, end state `approved` | **A** |
| D-Q1-7 | K-1 | decide (Reading A or B) / carry under the dual-reading rule (M-6) | Carry under M-6 for the pilot. Deciding K-1 is the Principal's product act and is not needed for Path A |
| D-Q1-8 | Organisation pilot: story and plan only | authorise / defer | Authorise, once O-2 and O-3 are answered |

## 23. Acceptance criteria for a future pilot commission (Path A)
- **AC-1:** An Organisation package exists at the decided location in **strict S2 v1 shape**:
  - no package-level `authority`, `approval` or named maintainer;
  - every item's authority quoted as the source states it;
  - K-1 carried in `criticality_depends_on`;
  - all critical extracts pass the verbatim check.
- **AC-2:** A recorded selection review (per critical item, and per package) and the peer reviewer's verdict → `status: reviewed`.
- **AC-3:** A **display-only** act by the ARB / Chief Architect in the ARB rulings log. The package is **not** marked `approved`.
- **AC-4:** A real Organisation briefing delivers (exit 0). Its EKS-117 record lists what was prepared and printed.
- **AC-5:** Recall and noise for one bounded task, recorded with no causal claim.
- **AC-6:** One trigger, (b) or (e), exercised, with its outcome recorded.
- **AC-7:** No contract, lifecycle, authority, OWNERS-schema, knowledge-lint or product-code change. No software beyond what was separately authorised (none under Path A).

## Evidence limits
- The curation-failure evidence is two items (D-210, D-331) from one package. The consumption figures come from one task and one reviewer's count (E-15).
- Owner availability is unknown.
- L-PORTAL tooling effects were verified by reading the code (E-10), not by running lint on an S2 package.

---

## Annex A — Correction report (Correction Round 1)
| F | Severity | Correction | Primary evidence | Resolved? |
|---|---|---|---|---|
| F-1 | BLOCKING | <ul><li>Every revision 3 amendment and pull-forward is now listed (E-8).</li><li>Accepted S2 v1 is separated from the proposed amendments (E-7, E-8, §6).</li><li>The pilot now runs on **Path A** (strict S2 v1: no package `authority`, no `approval`, element 10 Option A).</li><li>Path B (ID-12 first) is offered as a separate decision, D-Q1-6.</li><li>AC-1 and AC-7 are now consistent.</li></ul> | revision 3 §6 l.265–282; S2 l.76–89 | Yes, subject to the reviewer's check |
| F-2 | MAJOR | <ul><li>The pilot's end state is now "reviewed + display-only act"; never `approved` without PD-10.</li><li>The ARB rulings log is restored as the approval record.</li><li>Integrity and authenticity are separated (§11).</li><li>PD-10 is listed as a Path B prerequisite.</li><li>§12, §15.7, §18, §19 and AC-3 are corrected.</li></ul> | revision 3 review §6 (l.189–195); revision 3 §5.2–5.3 (l.211–237) | Yes |
| F-3 | MAJOR | <ul><li>Revision 1's rule "proposals never critical / accepted sources only" is **withdrawn**. It contradicted accepted S2 v1 practice: the Membership pilot draws its critical items from the same PROPOSED record, with authority as stated and K-1 surfaced.</li><li>Authority representation is defined (§13A).</li><li>K-1 is recorded (E-9) and becomes decision D-Q1-7.</li><li>The "162 lines" figure is removed; no count is claimed.</li></ul> | record l.3; pilot l.130–165; S2 l.98, l.118, l.228; S3-0 l.61 | Yes. **Note:** this resolves the finding differently from either of its literal options. The evidence rule is corrected to the accepted contract, not kept and relaxed |
| F-4 | MAJOR | E-10 is rewritten from the code: what lint reads, registers and checks, the missing duplicate check, the graph behaviour, and what is not built. The L-PORTAL consequences in §16 (iii) follow from it | knowledge-lint.php l.368–378, l.563–571; knowledge-graph.php l.60–67 | Yes. **Discrepancy with the review:** the graph does draw `includes` edges for packages that have them; an S2 package has none |
| F-5 | MAJOR | <ul><li>D-Q1-2 is now an [R] on the corrected question; the review did not reject L-PKS.</li><li>Added: the README amendment and who approves it, the two formats sharing one folder, the lint and graph effects, the DEC-1 §8 reading, and Membership migration as O-5 (later, separately).</li></ul> | revision 3 review §6; revision 3 §3.2–3.3; README; OWNERS | Yes |
| F-6 | MAJOR | The selection review is now described as a new procedural guard on discovery → reviewed: a **named deviation**, a row in PD-2's mapping, owned by the Knowledge Manager, accepted under D-Q1-4. No new state | lifecycle §3–§4; revision 3 PD-2 (l.289–302); OWNERS | Yes. **Precision:** PD-2 maps the §4 gates; the selection review attaches to the §3 `reviewed` guard. PD-2 is not ratified, so without it the guard is a pilot-plan rule |
| F-7 | MAJOR | <ul><li>Triggers are limited to the Organisation pilot.</li><li>(a) is not adopted as a standing trigger; its evidence is now a confirmed refusal plus the verified inventory.</li><li>(e) now starts only from a review or an EKS-100 row; the EKS-117 record is supporting data only.</li><li>(c) is held until ID-11.</li><li>Each trigger has a stated responsible person, and none approves anything.</li></ul> | OWNERS; EKS-117 l.29–30 | Yes. **Discrepancy with the review:** 12 of 14 OWNERS rows are unassigned, not 13 |
| F-8 | MINOR | §18 no longer contradicts itself: `package check` and PD-10 are outside the minimum, as Path B and D-Q1-1 dependencies. "ID-x" is corrected to ID-2 (`package check`); PD-10 is ID-2 + ID-3. §19 is reordered | revision 3 §7.2 l.330–342 | Yes |
| F-9 | MINOR | Figures relabelled [D] and traced to the primary review. Strict recall is **7–14%** (revision 1 said "10%"). The 13 vs about 11 noise counts are reconciled from the review's own l.82 | PBDIGIT-209 review l.74–82; pilot summary l.25 | Yes |
| F-10 | MINOR | D-210 now states the [V] format root cause and the engine fix. "Would have caught" is relabelled [I] and softened to "plausibly flagged". D-331 is kept as the [V] selection example | EKS-110 l.15–22; PBDIGIT-209 review l.61 | Yes |
| F-11 | MINOR | <ul><li>Product ownership is attributed to R-101.</li><li>draft → discovery is added to §8.</li><li>Agent as peer reviewer is added to O-3.</li><li>The EKS-99 backlog wording is updated.</li><li>The [D] label is added to the label set.</li></ul> | ARB log l.87–88; lifecycle §2 | Yes |

**New risks or contradictions found while correcting:**
- **N-1:** revision 3's PD-2 table says "lint does not see YAML packages" (l.293), while its §3.2 says lint registers the id (l.133). The code supports the latter (E-10). Recorded; revision 3 is not edited.
- **N-2:** lint gives package `knowledge_id`s no duplicate check (E-10). Recorded, not acted on: knowledge-lint changes are excluded.

**Not resolved / limits:** none of F-1 to F-11 is waived. F-3 and F-6 are resolved by correcting the premise rather than by the review's literal options, as stated above.

**No implementation or migration occurred.** This round changed only this document (new file) and the EKS-99 story status. Revision 1 is unchanged.
