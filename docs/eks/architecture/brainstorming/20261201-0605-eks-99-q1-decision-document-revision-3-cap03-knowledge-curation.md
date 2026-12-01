# EKS-99 Q1 — Decision document, revision 3: the CAP-03 Knowledge curation operating model for PKS supply

| | |
|---|---|
| **1. Identifier** | EKS-99 Q1, decision document **revision 3** |
| **2. Status** | **PROPOSAL, awaiting a focused independent re-review (N-1, N-2), then the Principal's decision.** It enacts nothing: no package is created, moved, renamed or promoted; no contract, lifecycle, authority, OWNERS, renderer or other software change; `.claude/CLAUDE.md` is untouched. **Not accepted.** |
| **Revision history** | <ul><li>**Revision 1:** `cbab2c102`, `20261130-2359-eks-99-q1-decision-brief-cap03-knowledge-curation.md`. Reviewed REVISE (`docs/eks/evaluation/20261130-eks-99-q1-decision-document-independent-review.md`).</li><li>**Revision 2:** `101fa8479`, `20261130-2254-eks-99-q1-decision-document-revision-2-cap03-knowledge-curation.md`. Reviewed ACCEPT WITH CHANGES (`docs/eks/evaluation/20261130-eks-99-q1-revision-2-independent-review.md`). Its Annex A is the Round 1 correction report.</li><li>**Revision 3:** this file, Correction Round 2. Annex B is the correction report and consistency report.</li></ul>Both earlier files and both reviews are kept unchanged. **Filename note:** revision 2's stamp (2254) sorts before revision 1's (2359). Renaming revision 2 would alter the history both reviews cite, so it is not renamed. This file's stamp sorts after both. |
| **Commission** | "Principal DDD Architect Commission — EKS-99 Q1 Decision Document Correction Round 2" (2026-11-30): bounded correction of N-1 … N-6, a focused re-review of N-1 and N-2, then STOP |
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
- **[V] Organisation work gets no knowledge.**
  - The S-5 Organisation briefing `d3463541…` was refused with **`UNRESOLVED_PATH`**, before Organisation was mapped. Sources: plan `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` l.7, and `docs/pks/2026-11-30-eks-instruction-disclosure-observation.md` l.25.
  - Since PBDIGIT-434 mapped Organisation, a routed Organisation path still gets no knowledge: it is refused with `MISSING_PACKAGE` (`docs/publicdigit/backlog/PBDIGIT-434…md` l.12).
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
6. **Acceptance act (ARB / Chief Architect).** Under Path A, a **display-only act** in the record the Principal designates (D-Q1-6), shown through the package's `status` text (§12).
7. **Triggers and feedback.** Duties of named people, pilot context only (§13, §14).

## 8. Knowledge-supply lifecycle [P]
1. **Evidence:** collect the evidence per §13A.
2. **draft → discovery (Author / curator):** a candidate in S2 v1 shape. Authority is quoted as the source states it. K-1 is handled per §13A.
3. **Deterministic checks pass.**
4. **discovery → reviewed (peer reviewer):** the existing §3 `reviewed` guards, plus the **pilot selection-review condition** (§12).
5. **Acceptance act (ARB / Chief Architect):** a display-only act in the designated record (D-Q1-6). The package's `status` text then states the act (§12). **The package is not promoted to `approved`.**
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
- **Lifecycle.** E-5 is reused **unchanged**: no new state, no change to `lifecycle.md` or `statuses.yaml`. Package status is the engine's existing free-text field (E-8, E-12).
- **The selection review is a pilot review condition [P] (D-Q1-4).**
  - It is an added condition on the pilot package's discovery → reviewed step, written into the pilot plan, with the Knowledge Manager's concurrence.
  - It is **not** a lifecycle amendment, and **not** a PD-2 row.
  - Adopting it beyond the pilot would be a lifecycle change. That is outside this commission and is not proposed.
- **The act, its record and its display under Path A [P]:**
  - **Record.** The act is recorded in **the record the Principal designates in D-Q1-6**. The recommendation is the ARB rulings log (E-10). The product decision record is excluded until K-1 is decided (revision 3 §5.3). Nothing is designated until the Principal decides.
  - **Display, by convention, with no software or contract change.** After the act, the package's `status` text reads exactly:

    `reviewed; display-only ARB act <ruling id> in <designated record>; not approved; not verified by EKS`

    The renderer prints it verbatim in the Package line and in the contribution record (E-12).
  - **The honest boundary.**
    - EKS prints what the package **declares**. It does **not** check that the act exists, that it names this content, or who made it.
    - There is **no integrity check** under Path A; the digest is PD-10, deferred.
    - Authenticity and authority rest **only** on human review of the designated record and its git history.
    - The status text says "not verified by EKS" for that reason.
    - A future digest (Path B) would add integrity and traceability, **never** authenticity or authority.
  - **Not `approved`.** Without PD-10, a package is never `approved` (revision 3 review §6 draft; PD-7: "An approval that is not verified counts as not approved"). The convention deliberately avoids the word "approved" as a state.
- **Package-level authority.**
  - S2 v1 has no such field (E-7). The guarantee rests on S2 §2.1, on item authority as stated, and on the status text.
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
7. **Display-only act** by the ARB / Chief Architect in the designated record. The status text becomes the §12 convention. **Not `approved`.**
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
| **Path B:** accept ID-12, ratify the PD group, build ID-1 … ID-3, end state `approved` | sound, but it puts a contract act and software ahead of evidence that curation works. Decided after the pilot |

**Placement (PD-4) is the Principal's choice.** The revision 3 review reframed the question and rejected neither branch.

**L-PORTAL** applies *if a briefing index is a Knowledge Package (l.87)*.
- **For:** E-3; S2 l.53; R-101 §5.
- **Consequences [V]:**
  - (i) The approved, authoritative README is amended. That needs a peer reviewer + ARB / Chief Architect.
  - (ii) Two formats share one folder and one README.
  - (iii) Lint registers the id only, with no duplicate check. The graph shows a `global` node with no edges (E-13).
  - (iv) DEC-1 §8 is read as conditional, or amended.
  - (v) A possible later migration under the documentation-roots ADR.

**L-PKS** applies *if it is a distinct artefact*. It needs an l.87 interpretation and an ARB act with an R-37 override.

**[R] L-PORTAL**, as a judgement and not a settled conclusion.

## 17. Trade-offs and risks
| Risk | Mitigation |
|---|---|
| Human review effort | the pilot measures it |
| A curator selects wrongly | the selection review; an independent reviewer |
| The status text is read as approval or verification | the convention says "display-only", "not approved", "not verified by EKS"; item authority stays as stated |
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
   - if L-PORTAL, the README amendment;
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
| D-Q1-1 | Revision 3's **five principles P-A … P-E only** (E-9) | ratify / amend / defer | **Establishes:** P-A … P-E become accepted constraints on every later EKS-99 decision and on the pilot plan. **Does not:** ratify any PD; authorise any ID. **Deferred:** all PDs except PD-4 (which is D-Q1-2):<ul><li>PD-1, PD-3 and PD-6, because they depend on §6 amendments or pull-forwards (ID-12);</li><li>PD-5, PD-7, PD-10, PD-11 and PD-12, as revision 3's one group;</li><li>PD-8, interlocked with PD-10;</li><li>PD-2, not needed under Path A;</li><li>PD-9, Membership, whose prerequisites include all of the above.</li></ul> | Ratify the principles; defer the PDs as listed |
| D-Q1-2 | PD-4 placement | L-PORTAL / L-PKS | **Establishes:** the home for a future pilot package and the acts it requires (§16). **Does not:** amend the README, or move or create anything | L-PORTAL |
| D-Q1-3 | The CAP-03 operating model (§7–§11) | adopt / revise | **Establishes:** the model that governs a future pilot plan. **Does not:** build, run or staff anything | Adopt |
| D-Q1-4 | Selection review | **pilot-only** (a pilot-plan condition; `lifecycle.md` unchanged) / reject | **Establishes:** a review condition for the pilot package only. **Does not:** change the lifecycle. Any wider adoption is a later decision, outside this commission | Pilot-only |
| D-Q1-5 | Triggers (b), (d), (e), Organisation pilot only | adopt / subset | **Establishes:** human duties for the pilot. **Does not:** automate anything or extend to other contexts | Adopt |
| D-Q1-6 | Contract path and act record | **A:** strict S2 v1; the end state is "reviewed + display-only act", shown by the §12 `status` convention; **the Principal designates the record for the act** (recommended: the ARB rulings log). **B:** ID-12 + the PD group + ID-1 … ID-3; end state `approved` | **A establishes:** the pilot end state, the convention and the designated record. **Does not:** create integrity or authenticity checks, or any approval state. **B** would be its own acceptance and implementation decisions | **A**, designating the ARB rulings log |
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
- **AC-3:** A **display-only** ARB / Chief Architect act in the record the Principal designated. The package `status` text follows the §12 convention exactly. The package is **not** `approved`.
- **AC-4:** The Organisation briefing for the separately authorised product story's task delivers (exit 0). Its Markdown shows the status text and the K-1 conflict. Its EKS-117 record lists what was prepared and printed.
- **AC-5:** Recall and noise for that task, from the implementer's knowledge-needs log, recorded with no causal claim.
- **AC-6:** Trigger (b) or (e) exercised once, with its outcome recorded.
- **AC-7:** No contract, lifecycle, authority, OWNERS, renderer, knowledge-lint, graph, `.claude/CLAUDE.md` or product-code change by the pilot. No software.

## Evidence limits
- The curation-failure evidence is two items from one package. The consumption evidence is one task (E-17).
- Owner availability is unknown.
- The renderer behaviour (E-12) and the lint behaviour (E-13) were verified by reading the code, not by running an Organisation package.
- The status convention has never been exercised.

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
