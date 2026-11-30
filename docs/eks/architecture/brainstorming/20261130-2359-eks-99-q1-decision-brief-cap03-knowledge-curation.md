# EKS-99 Q1 — Decision document: the CAP-03 Knowledge curation operating model for PKS supply

| | |
|---|---|
| **1. Identifier** | EKS-99 Q1, decision document **revision 1** (it supersedes the same-file decision brief of `3122d3dc2`) |
| **2. Status** | **PROPOSAL awaiting the Principal's decision. Enacts nothing:** nothing is built, moved, renamed or ratified. |
| **Commission** | "Principal DDD Architect Commission — EKS-99 Q1: Define the CAP-03 Knowledge Curation Operating Model" (2026-11-30); investigation and decision document only |
| **Supersedes / builds on** | It builds on proposal revision 3 (`20261127-2345-eks-q1-pks-package-supply-proposal.md`, `549a74223`, PD-1 … PD-12) and its review (`20261128-1000-eks-99-q1-revision-3-independent-review.md`: ACCEPT WITH CHANGES, QS-1 … QS-3, draft decision §6) |
| **Labels** | [V] verified in this revision · [A] existing accepted decision · [I] architectural interpretation · [P] proposed · [O] open question · [R] recommendation |

## 3. Problem statement
- EKS has a **working consumption side** (briefing, verbatim check, contribution record) and **no operating supply side**.
- Product knowledge reaches PKS only when someone writes a package by hand: today, one non-authoritative pilot for 1 of 15 contexts [V].
- So outside Membership, EKS delivers refusals; inside Membership, mostly noise for any single task.

**Question:** how is the **existing CAP-03 Knowledge curation** built and operated, so that product knowledge is formed from evidence, reviewed, accepted by the right authority, maintained, and consumed by engineering work, without redesigning EKS?

## 4. Verified repository evidence
| # | Evidence | Label |
|---|---|---|
| E-1 | BASELINE-002 capability map: **"CAP-03 Knowledge curation \| BC-1 Knowledge Governance \| … \| not built \| constitution + convention only; CMP-003 deferred v0.0"**; CAP-04 merged into CAP-03 (`…KOS-ARCH-BASELINE-002-capability-map-v2.md:20–21`) | [V][A] |
| E-2 | Constitution l.84: *"AI-generated knowledge enters as `authority: generated` (usually `status: draft`)."* | [V][A] |
| E-3 | Constitution l.87: *"Reusable AI context is packaged as **Knowledge Packages** (`portal/packages/`) so the right bundle can be loaded for a task."* | [V][A] |
| E-4 | `docs/knowledge/portal/packages/` **exists**: `README.md` (approved, authoritative), `implement-aggregate.yaml`, `architecture-review.yaml`. These are **purpose-oriented bundles**: `purpose`, `audience`, `includes:` knowledge ids, `code_refs:` | [V] |
| E-5 | Lifecycle (`docs/knowledge/_meta/lifecycle.md` §2) and statuses (`schema/statuses.yaml`):<br>• draft → discovery (Author)<br>• discovery → reviewed (**Peer reviewer**)<br>• reviewed → approved (**ARB / Chief Architect**)<br>• approved → baseline (Knowledge/Release Manager)<br>• baseline → frozen (Governance Board)<br>• frozen → superseded (only via ADR)<br>• any → archived (Knowledge Manager)<br>Authority values: authoritative, derived, generated, historical, provisional | [V][A] |
| E-6 | S2 package contract v1 (accepted with conditions, `0f3d8ff48`): 12 elements (identity, scope = **one context**, per-item authority "as the source states it", status, supersession, conflicts, gaps, verification `test_refs`, provenance, owner, lifecycle `reviewed_at_commit`, consumer contract); it **"extend[s] the existing package-manifest form"** (l.53) | [V][A] |
| E-7 | R-101 (EKS product-independent; `docs/knowledge` is a PKS location; it does **not** settle placement, §5). R-102 (2026-11-30): EKS supports the development, maintenance, assessment and governed improvement of PKS; human authority preserved | [V][A] |
| E-8 | DEC-1: FR-11 / SR-2 "PKS grows with the product" accepted as working requirements; §7.2 deterministic, "task text never interpreted" | [V][A] |
| E-9 | Organisation is mapped (`bounded-contexts.yaml` l.89, PBDIGIT-434, accepted). There is no Organisation package and no `docs/knowledge/domains/organisation/`. The decision record holds 162 lines naming Organisation. Evidence folders exist under `docs/publicdigit/organisation/evidence/` | [V] |
| E-10 | Deterministic validators that exist:<br>• the verbatim extract check (EKS-110);<br>• the package parser/shape (`domain/briefing.py`);<br>• the context-map completeness test (PBDIGIT-434);<br>• knowledge-lint (Markdown only; it does not read YAML packages).<br>Proposed in revision 3 but not built: `package check` (PD-8) | [V] |
| E-11 | Curation failures observed: D-210 (operative direction rule omitted; fixed by EKS-110) and D-331 (permissive "Allowed: … critical defect fixes" clause omitted; PBDIGIT-209 review). Both extracts were **verbatim and incomplete**. Noise: 13 of 16 items irrelevant in PBDIGIT-209 | [V] |
| E-12 | Consumption evidence: S-5 (Organisation) refused; PBDIGIT-209 recall about 36% generous / 10% strict; the EKS-117 contribution record now makes delivery visible | [V] |

## 5. Current-state architecture and gaps
| Stage | Exists | Gap |
|---|---|---|
| Evidence | decision record, ADRs, reviews, evidence folders | no defined *which evidence counts* for a package |
| Interpretation | done ad hoc by EKS sessions (EKS-80) | no method, no assigned curator |
| Validation | parser, verbatim check | no `package check`; nothing checks selection |
| Review / acceptance | EKP lifecycle exists | **not applied to EKS packages** (the pilot stays "draft-validation-instance") |
| Storage | `pks/` (rules, principles), `docs/knowledge/portal/packages/` (purpose bundles), an ad-hoc pilot in `docs/eks/…` | placement undecided (PD-4) |
| Supply | `--package` on the CLI | no listed, approved package |
| Maintenance | `reviewed_at_commit`, PD-6 proposed | no trigger is owned by anyone |
| Feedback | EKS-100, the EKS-117 record, the learning loop (disconnected, RC-F) | consumption gaps do not become curation work |

## 6. Constraints and accepted principles
- **[A] Product independence:** EKS holds no product knowledge (R-101, EKS-71 tests).
- **[A] PKS is product-owned (R-102); human authority is preserved (R-102).**
- **[A] Deterministic EKS:** no prose interpretation (DEC-1 §7.2).
- **[A] Role ≠ capability ≠ agent.**
- **[A] Reuse:** the existing lifecycle and authority values (E-5) and the existing capability (E-1). No duplicate (ES-005.4).
- **[A] No new structure without demonstrated insufficiency (R-37).**
- **[A] Excluded in this commission:** package-contract changes, new lifecycle or authority values, new capability names, automation.

## 7. CAP-03 operational model [P]
CAP-03 is operated as **a governed curation cycle using existing mechanisms**, not as new software. Its parts:
1. **Method** (EKS, product-independent): a curation guide covering evidence selection, critical vs by-reference, operative-clause selection, gaps and conflicts, `selection_basis`.
2. **Template** (EKS): the S2 v1 package shape (E-6), unchanged.
3. **Deterministic validators** (EKS): those in E-10, plus `package check` (PD-8) when authorised.
4. **Interpretation** (a curator, human or AI): §10.
5. **Review and acceptance** (the EKP lifecycle, E-5): §12.
6. **Triggers and feedback** (people and agents, no automation): §13 and §14.

## 8. Knowledge-supply lifecycle [P]
1. **evidence:** collect the accepted product evidence for a context (§13 A);
2. **interpretation:** the curator forms a **candidate** (S2 shape; `authority: generated`, `status: draft`);
3. **validation:** the deterministic checks pass;
4. **discovery → reviewed:** the **peer reviewer**, including the **selection review** (§10);
5. **reviewed → approved:** the **ARB / Chief Architect**, with the PD-10 act naming the OWNERS owner (PD-3);
6. **supply:** listed by the npm script (PD-5, PD-11);
7. **consumption:** briefings, made visible by EKS-117 records;
8. **maintenance:** triggers (§13) open a new revision; it runs through the same cycle.

An approved package **stays `authority: generated`** (E-2, PD-1). Approval makes it usable, not authoritative. Item authority stays "as the source states it".

## 9. Roles and responsibilities [P]
| Role (existing, E-5) | In CAP-03 | Never |
|---|---|---|
| **Author / curator** (human, or an AI agent under commission) | forms and revises the candidate; records `selection_basis` and gaps | approves its own work; marks anything authoritative |
| **Peer reviewer** (human, or an independent agent whose verdict a human confirms) | discovery → reviewed, **including the selection review** | passes a candidate because the validators pass |
| **ARB / Chief Architect** | reviewed → approved (the PD-10 act) | approves without a recorded selection review |
| **OWNERS owner** (per context; "(to assign)" today) | named in the act (PD-3); responsible for triggers (b) and (c) | — |
| **Knowledge Manager** | archive; quarterly audit (existing cadence) | — |
| **EKS** (mechanism) | supplies method, template, validators; delivers | interprets, decides, writes PKS on its own |

## 10. Interpretation and semantic-review boundaries
- **Deterministic (EKS) can prove:** shape; provenance exists at the cited commit; an extract is verbatim at its cited line; vocabularies are valid; context keys exist; ids are unique; listed test files exist (when checked).
- **Deterministic cannot prove:**
  - that the **selected** decisions are the relevant ones;
  - that an extract carries the **operative** clause, including its permissive and conditional parts;
  - that criticality is right;
  - that nothing relevant was omitted.
- **Therefore [P]: a recorded *selection review*** is part of discovery → reviewed. Per critical item: "operative clause present: yes / partial / no, and why". Per context: "known relevant decisions not included: list or none".
- **Evidence:** D-210 and D-331 (E-11) would both have been caught by this question, and neither by any validator.

## 11. Validation model
| Check | Deterministic? | Status |
|---|---|---|
| S2 shape, required fields | yes | parser exists (E-10) |
| Provenance resolves at commit | yes | the verbatim check covers critical clauses (EKS-110); `package check` would cover all items |
| Extract verbatim | yes | EKS-110 |
| Context exists, scope consistent | yes | parser; PBDIGIT-434 test |
| Approval act matches content (digest) | yes, as **integrity, not authenticity** (QS-3) | PD-10 proposed |
| Duplicate ids / packages per context | yes | parser / PD-11 |
| Selection completeness, operative clause, relevance | **no** | the human selection review |

## 12. Lifecycle and authority integration
- **Reuse E-5 unchanged.** The package equivalents of the EKP gates are as PD-2 (revision 3) maps them.
- **One proposal [P] within the existing gate:** the "reviewed" evidence for a package includes the selection review (§10). This adds **no new lifecycle state**.
- **`authority`:** generated (PD-1). `derived` only where every item is mechanically derived from authoritative sources (revision 3, PD-1).

## 13. Triggers, granularity and maintenance
**A. Evidence that may initiate curation**, with authority as the source states it:
- accepted decision rows;
- accepted ADRs;
- accepted designs and context maps;
- approved requirements;
- verification evidence;
- reviews and lessons;
- corrections and supersessions.

Proposals and discovery notes may be cited only as **gaps or context**, never as critical items.

**B. Triggers [P]** (a trigger starts a review; it **never** authorises an update or acceptance):
- (a) a `MISSING_PACKAGE` refusal for a mapped context → a curation candidate is recorded (backlog);
- (b) an accepted decision row naming a context → the owner reviews the package;
- (c) a story's EP-02 closure records a "knowledge impact" (EP-02 item 6, proposed) → the owner reviews;
- (d) the quarterly audit applies PD-6 freshness;
- (e) a consumption observation: an EKS-117 record or a review shows a missing, wrong or noisy item → the owner reviews.

**C. Granularity: analysis [I], decision deferred [O]:**
- **Today:** one package per context, all of its decisions (S2 v1). Evidence of noise: 13/16 (E-11).
- **Alternatives:**
  - **G-1:** keep per context; improve `applicability` wording only;
  - **G-2:** per context, with item-level scope metadata (paths or topics) so the briefing could select items. **This needs an S2 contract change and a briefing change.**
  - **G-3:** purpose-oriented bundles, as the existing portal packages already are (E-4: `implement-aggregate`), e.g. "organisation-import". **This also needs a contract change.**
- **[R]** Pilot with **G-1** (no contract change, as this commission requires). Measure noise in the pilot's consumption. Decide G-2 or G-3 afterwards on that evidence, as a separate contract decision.

## 14. Feedback mechanism [P]
Consumption observations become governed curation work, never automatic edits:
- **Sources:** EKS-117 records (what was supplied), EKS-100 rows (needed, unavailable), reviews (missed or wrong rules), refusals (`MISSING_PACKAGE`).
- **Path:** observation → backlog item against the context's package → owner → a new candidate revision → the §8 cycle.

## 15. Organisation pilot [P]
1. **Scope:** Organisation decisions relevant to current work. Recorded in a scope note, approved by the owner (to assign) or the Principal.
2. **Evidence:** the decision record's Organisation rows (E-9) and accepted Organisation designs. Cite only accepted sources.
3. **Interpretation:** a commissioned curator (agent) drafts a G-1 package; `authority: generated`, `status: draft`.
4. **Deterministic checks:** parser and verbatim check pass. `package check` is used only if separately authorised.
5. **Selection review:** a peer reviewer (independent; human-confirmed) records it per §10.
6. **Acceptance:** ARB / Chief Architect, reviewed → approved (PD-10 act).
7. **Placement:** per the D-Q1-2 decision.
8. **Consumption:** one real, bounded Organisation task. Its briefing **delivers instead of refusing**; the EKS-117 record shows what was supplied.
9. **Results:** recall and noise, recorded in the EKS-100 / pilot style; no causal claim.
10. **Maintenance:** exercise trigger (b) or (e) once.
11. **Limits:** not an Organisation redesign; no product implementation is authorised by the pilot itself.

## 16. Alternatives considered
| Alternative | Why not (or not now) |
|---|---|
| **A1:** keep hand-made, ad-hoc packages (status quo) | No owner, no review, no maintenance. This is RC-D |
| **A2:** a dedicated "knowledge agent" or new capability | Duplicates CAP-03 (E-1); new scope; R-37 |
| **A3:** automated package generation from the decision record | Interpretation in deterministic EKS violates DEC-1 §7.2; D-210/D-331 show that selection needs judgement |
| **A4:** generate all 14 missing packages now | Mass generation excluded; the method is unproven |
| **A5 (recommended):** the governed CAP-03 cycle above, one pilot, G-1 | Smallest; reuses everything |
| **Placement L-PKS (revision 3)** | Rejected per QS-1/QS-2. E-3 names `portal/packages/` for Knowledge Packages |

## 17. Trade-offs and risks
| Risk | Mitigation |
|---|---|
| Human review effort per package | the pilot measures it; one context only |
| An AI curator selects wrongly again | the selection review; independent reviewer |
| "Approved" read as "authoritative" | stays `generated` (E-2); the EKS-117 record shows status |
| Packages go stale | triggers b, d, e; PD-6 freshness |
| Owners "(to assign)" | the pilot needs a named owner, or the Principal acts as owner (decision) |
| Noise persists under G-1 | measured, then G-2/G-3 decided on evidence |
| Placement move of the Membership pilot | only after the decision; PD-9 transition |

## 18. Minimum proposed architecture
**No new software, capability, agent, state or structure.** It consists of:
- the S2 template;
- a curation method (one guide);
- the existing validators;
- the existing lifecycle with a recorded selection review;
- the existing roles;
- triggers as duties;
- one placement decision;
- one pilot.

`package check` (PD-8) and the PD-10 digest are the only software, and only when separately authorised.

## 19. Implementation sequencing, if accepted
1. Principal decisions D-Q1-1 … D-Q1-5.
2. Write the curation method (guide), as a documentation story.
3. Pilot story and plan (Organisation): approval.
4. Optional, separately authorised: `package check` (ID-x, test-first).
5. Run the pilot cycle.
6. Pilot report.
7. Decide the granularity (G-2/G-3) and wider rollout on the evidence.

## 20. Scope and exclusions
- **Not authorised by this document:**
  - CAP-03 implementation;
  - the pilot;
  - any agent;
  - DEC-1, R-101, R-102, S2 or lifecycle changes;
  - mass generation, migration or automation;
  - product implementation.
- **Found during analysis (recorded, not acted on):** owners are unassigned for most contexts; EP-02 item 6 is only proposed.

## 21. Open questions
- **O-1:** granularity G-1/G-2/G-3, after the pilot.
- **O-2:** who is Organisation's package owner?
- **O-3:** may an AI agent be the curator for the pilot (recommended: yes, with an independent peer reviewer and a human-confirmed review)?
- **O-4:** adopt EP-02 item 6 (trigger c)?
- **O-5:** move the Membership pilot to L-PORTAL as part of PD-9, or later?

## 22. Decision options and recommendation
| # | Decision | Options | Recommendation |
|---|---|---|---|
| D-Q1-1 | Ratify revision 3 per its review's §6 draft | ratify / revise | **Ratify**, PD-10 as an integrity control only (QS-3) |
| D-Q1-2 | PD-4 placement: is an EKS package a Knowledge Package (Constitution l.87)? | yes → **L-PORTAL** / no → R-37 act for a new area | **Yes → L-PORTAL** (E-3, E-4, QS-1, QS-2). Reverses revision 3 |
| D-Q1-3 | Adopt the CAP-03 operating model §7–§12, with the selection review inside discovery → reviewed | adopt / revise | **Adopt** |
| D-Q1-4 | Triggers (a), (b), (d), (e) now; (c) when EP-02 item 6 is adopted | adopt / subset | **Adopt** |
| D-Q1-5 | Organisation pilot: story and plan only | authorise / defer | **Authorise**, plus O-2/O-3 answers |

## 23. Acceptance criteria for a future implementation commission (the pilot)
1. An Organisation package exists at the decided location: S2 v1 shape, `authority: generated`, provenance-complete, all critical extracts verbatim.
2. A recorded selection review (per critical item) and a peer reviewer's verdict.
3. A PD-10 approval act by the ARB / Chief Architect naming the owner.
4. A real Organisation briefing **delivers** (exit 0). Its EKS-117 record lists the package's items and status.
5. Recall and noise for one bounded task recorded, with no causal claim.
6. One maintenance trigger exercised, and its outcome recorded.
7. No product code, contract, lifecycle or authority change.

## Evidence limits
- Curation failures come from one curator line of work and one package. Noise comes from one task.
- The L-PORTAL tooling effects (portal README; knowledge-graph `global` label, QR-16) are taken from revision 3, not re-verified.
- Owner availability is unknown.
