# EKS S2: PKS structure assessment and Knowledge Package contract v1

| Field | Value |
|---|---|
| **Kind** | Architecture validation (EKS-80), document only. **Decides nothing; S2 acceptance is the Principal's** |
| **Revision** | **3** (2026-11-27): S2 returned by the Principal; the critical-knowledge rule revised as **R-c with R-a and R-b** (§2.5); the pilot regenerated (revision 3) and freshly reviewed (§5). Revision 2 text of §2.5 is replaced; its history is in §2.5a |
| **Authority** | DEC-1 (approved; rev 3.1/3.2) §8, §14; S2 authorised 2026-11-27; EP-02 maintenance **Option A** for the pilot |
| **Repository state** | `election-flow-updated` @ `4d165e7d9`, 2026-11-27. No fetch |
| **Companion** | the Membership pilot package (draft validation instance): `20261127-2130-eks-s2-membership-pilot-package-draft.md` |
| **Labels** | [VERIFIED] · [SOURCE-DECLARED] · [INFERRED] · [UNKNOWN] · [CONFLICT] |

## 0. Integrity check (Phase 0) [VERIFIED]

- HEAD `4d165e7d9` (S1); DEC-1 commits `6e775b325`, `2559f6c33`, `8ad918cf6`, S0 `a8c05695a` and S1 EKS-79 are all on the branch.
- **Still-open documentary inconsistency** (S1 §2): DEC-1's header "Revision" row is stale. It does not block S2.
- **Concurrent work:** another session's uncommitted Membership changes (S0 §6). S2 does not touch them.

## 1. S2.1: existing PKS structures against the 12 contract elements

**Structures examined [VERIFIED]:**
- **EKP Knowledge Package manifests:** `docs/knowledge/portal/packages/{architecture-review,implement-aggregate}.yaml`. Fields: `package`, `knowledge_id`, `purpose`, `audience`, `includes`, `includes_optional`, `code_refs`, `test_refs`. Last changed 2026-06-27; no reader.
- **EKP knowledge cards and template** (`docs/knowledge/_meta/knowledge-card.template.md`). Fields include `knowledge_id`, `bounded_context`, `status`, `authority`, `owner`, `derived_from`, `supersedes`, `superseded_by`, `related_to`. Checked by `knowledge-lint` (CI on `main`/PR).
  - **Membership has one card:** `docs/knowledge/domains/membership/README.md`, `status: draft`, `authority: provisional`, last changed 2026-06-27.
- **Bounded-context schema** (`docs/knowledge/schema/bounded-contexts.yaml`): each context's key, label, description and **`code_path`** (Membership → `app/Contexts/Membership`). Lint-validated.
- **Decision record** (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`):
  - 425 rows `D-1…D-425`; columns `# | Decision | Capacity / date | Notes`;
  - **no status column**;
  - supersession only **in prose** ("amends", "refines").
- **Membership designs and evidence:** ratification act `docs/publicdigit/reviews/2026-10-08-membership-architecture-ratification-act.md`; Renew/Suspend/Restore design `docs/publicdigit/reviews/2026-11-11-membership-kernel-renew-suspend-restore-design.md`; Strategic DDD Baseline `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md`.
- **Fitness tests:** 10 × `tests/Architecture/Membership*Test.php`.
- **`pks/engineering-path/`:** risk rules and the principle registry. R-101 limits `pks/` to these artefacts.

| # | Element | Existing structure | Status (diagnostic) | Reusable? | Evidence / deficiency |
|---|---|---|---|---|---|
| 1 | Identity | package manifest `package` + `knowledge_id` (`PKG-…`) | implemented, NOT VALIDATED (no reader) | **yes** | two manifests use the scheme |
| 2 | Product / context scope | `bounded-contexts.yaml` key + **`code_path`** | implemented, linted | **yes** (path → context) | manifests have **no** scope field: NOT CONTRACTED in the manifest |
| 3 | Authority | card `authority`; decision record: **as the source states it**. Its header reads "PROPOSED discovery evidence. Not accepted, not ratified." [VERIFIED line 3], while its rows record Principal acts ("Capacity / date"; legend [D]) and D-106 keeps D-1 … D-30 provisional; *corrected in revision 3: revision 2 said "authoritative by its nature" [CONFLICT, pilot K-1]* | cards: implemented; decisions: implicit | **partly** | Membership has 1 card (provisional): **NOT OPERATIONAL for Membership**. Decisions are not cards |
| 4 | Status | card `status`; ADR status lines | cards and ADRs: yes; **decision rows: NOT MODELLED** | partly | all rows are decisions; "accepted, superseded, withdrawn" is not data |
| 5 | Supersession | card `supersedes` / `superseded_by` | cards: implemented; **decision rows: NOT MODELLED** (prose only) | partly | a textual scan produced a **false positive** ("D-73 … revision 2 accepted under D-25" read as amending D-25) [VERIFIED]. Prose detection is unreliable |
| 6 | Conflict | knowledge-lint dual-authority check (cards only) | **NOT MODELLED** for decisions or packages | no | nothing represents a conflict between decisions |
| 7 | Missing knowledge | — | **NOT MODELLED** | no | — |
| 8 | Verification | manifest `test_refs`; `tests/Architecture/Membership*Test.php` | implemented (field), NOT INTEGRATED | **yes** | one of two manifests uses `test_refs` |
| 9 | Provenance | card `derived_from`; decision row line + "Capacity / date"; git commits | partly | **yes** (file + line + commit) | manifests lack provenance: NOT CONTRACTED |
| 10 | Ownership | card `owner`; decision record owned by the Principal | cards only | partly | manifests have no owner: NOT CONTRACTED |
| 11 | Lifecycle | EKP lifecycle (`_meta/lifecycle.md`) for cards; **EP-02 item (6) (Option A, proposed)** | cards: implemented; packages: NOT OPERATIONAL (stale since June) | **yes** (EP-02) | stale manifests show no upkeep happened |
| 12 | Consumer | manifest `audience: [ai, developer, …]` | implemented field | partly | consumer obligations NOT CONTRACTED |

**Hypothesis test (DEC-1 §8):** "existing structures may not satisfy the contract unmodified" is **confirmed in part**.
- **Reusable as is:** identity, the path → context mapping, verification references, the EKP lifecycle, and the card fields (where cards exist).
- **Deficient:** decision rows carry no structured status or supersession; nothing represents conflicts or missing knowledge; manifests lack scope, decision references, a critical marking, provenance and owner.

**Smallest suitable structure (proposal):**
- **extend the existing package-manifest form** (BC-1 Published Language), not a new registry, with the fields of §2;
- **reference** decision rows by ID and location; never copy them.

**Format decision:** the same YAML manifest form. **Location: OPEN** (§4 Q1).

## 2. S2.2: Knowledge Package contract v1 (implementation-independent)

### 2.1 Purpose

A Knowledge Package is the **product-owned index** of the authoritative knowledge that governs one bounded context. The Engineering Briefing (EKS) consumes it. It **references** sources; it is never itself a source of authority.

### 2.2 Input and scope resolution (from DEC-1 §7.3; a contract decision of S2)

*The L1 operating instruction is **not** changed by S2. Requiring this input in `.claude/CLAUDE.md` belongs to a later authorised slice (the Principal's refinement 1).*

- **Effective primary input for v1 resolution:** supplied **context keys**, **paths** (resolved through `bounded-contexts.yaml` `code_path`) or **decision / story references** (resolved through the package's decision list). The task description is carried and returned, not interpreted.
- **Fail closed** when nothing resolves, or when contexts and paths disagree:
  - no authoritative briefing is issued;
  - the response names the ambiguity and the candidate contexts;
  - the agent or the Principal resolves it.

### 2.3 Elements (v1)

| # | Element | v1 content | v2 (deferred) |
|---|---|---|---|
| 1 | Identity | `package`, `knowledge_id` (existing scheme), `product` | — |
| 2 | Scope | `scope.context` (a key in `bounded-contexts.yaml`); `scope.paths` derived from `code_path` | cross-context packages |
| 3 | Authority | per item: the source kind (decision record / ADR / card / design) and its authority **as the source states it** | — |
| 4 | Status | per item: `status_basis`, stated, never inferred | a structured status in the decision record |
| 5 | Supersession | per item: `superseded_by` **only when explicitly recorded**; otherwise "not recorded" | an automatic freshness engine |
| 6 | Conflict | `conflicts[]`: pairs of references with a one-line description; **never resolved** | conflict-resolution logic |
| 7 | Missing knowledge | `gaps[]` with a type per DEC-1 §7.5 | — |
| 8 | Verification | `test_refs`, constraint tests | — |
| 9 | Provenance | per item: `file`, `line`, `commit`, capacity/date as written; no invented dates | — |
| 10 | Ownership | `owner` = the product, plus the steward role if any (Option A: none) | named maintainer (Option B) |
| 11 | Lifecycle | updated through EP-02 item (6); `reviewed_at_commit` | — |
| 12 | Consumer | `consumer_contract` (§2.4) | — |

**Per governing item (revision 3):**
- always: `id`, `source`, `provenance`, `kind`, `applicability`, `authority`, `status_basis`, `superseded_by`, `critical`;
- when critical: `criticality_justification`, `extract` (a list of **1–3 verbatim clauses**, each with its source `label` where the source has one) and `selection_basis`;
- when not critical: `exclusion_basis`; `extract` is null and the item is delivered by reference.

### 2.4 Consumer contract (what the briefing may rely on and must not assume)

**May rely on:**
- every reference resolves to an existing file and line at `reviewed_at_commit`;
- extracts are verbatim;
- gaps and conflicts listed are real.

**Must not assume:**
- completeness;
- currency after `reviewed_at_commit`;
- that an extract replaces its source;
- that "no conflict listed" means none exists;
- that a decision delivered by reference (not critical) does not apply: exclusion means "read the source when relevant", never "does not bind".

**Must:**
- show extracts with their references;
- surface gaps and conflicts;
- fail closed per §2.2.

### 2.5 Critical-knowledge rule (revision 3: **R-c with R-a and R-b**, accepted by the Principal 2026-11-27)

The rule separates two decisions that the revision 2 rule conflated:
- **applicability:** which decisions must be in the critical set;
- **delivery:** which clauses of a selected decision are delivered.

**R-c: applicability.** A governing decision is **critical** for a bounded context when omitting it creates a **material risk** of one of these, not adequately conveyed by the other selected governing knowledge:
- an incorrect action;
- an architectural defect;
- a governance violation;
- a failure to respect a binding constraint.

Further conditions:
- The test is whether the decision contributes a **distinct, materially necessary** constraint, protection, clarification or scope restriction.
- Being important, binding, interesting or generally relevant is **not enough**.
- Every critical decision carries a `criticality_justification`.
- Every excluded decision carries an `exclusion_basis` and stays in the package **by reference**.
- **No numerical quota.** Compactness is a quality constraint, assessed on content, redundancy, relevance and necessity. A large critical set is a signal to examine, not a failure in itself.

**R-a: kinds.** The eligible kinds of binding constraint are:
- freeze;
- invariant;
- prohibition;
- ownership or authority rule;
- **scope rule**: a binding constraint on which context, release, data set, organisation, user group, migration or cutover condition is within the permitted scope.

A kind only makes a decision **eligible**. Criticality is decided by R-c.

**R-b: delivery.** A critical decision delivers **up to three verbatim clauses**, including necessary limitations, restrictions, exceptions or qualifications. Each clause:
- is quoted verbatim (markdown emphasis removed only), with the source's clause label preserved where it has one;
- is selected to convey the constraint correctly. The reason is recorded in `selection_basis`.

The extract may not:
- paraphrase;
- interpret;
- claim completeness.

The source remains authoritative, and the extract is **not** the complete decision.

**Who applies the rule.** R-c is a judgement. It is made by the **package author**, recorded with its justification, and confirmed by the product (the Principal).
- The Engineering Briefing **reads** the `critical` marking.
- It never computes criticality. That keeps the briefing deterministic (DEC-1: no NLP).

**Clarification C-1 (proposed by the author; Principal confirmation requested): the comparison basis.** "The other selected governing knowledge" is read as both of these:
- **(a)** the other decisions in the same package, all of them and not only those already selected, so that the result does not depend on the order of assessment;
- **(b)** the **standing L1 operating instructions** every agent session already receives (`.claude/CLAUDE.md`).

Consequences in the pilot:
- Two exclusions depend on (b): **D-25** (Principal approval of Change Requests) and **D-210** clause (6).
- **The review showed that D-25's basis is weak.** EP-01 covers plans, not Change Requests to the ratified architecture, and no L1 line says the reviewer is advisory.
- **If the Principal rejects (b), D-25 becomes critical.** D-210's other content stays excluded on its own basis.
- Risk of (b): an L1 change could silently remove a conveyed constraint. EP-02 item (6) knowledge impact should then trigger re-assessment.

**Pilot result under the revised rule** (pilot revision 3.1; [VERIFIED] by the generating script's verbatim assertions and by the fresh review of revision 3, whose findings 3.1 corrects; see §5):
- **12 of 16** decisions are critical (revision 2: 12), with **28 clauses and 493 words** (revision 2: 12 clauses, 269 words).
- **The set changed, not the count:**
  - out: D-25, D-111, D-210, D-289;
  - in: D-162, D-177, whose build gates may still bind while their execution status is unknown.
- **D-160** is a scope rule. Its scope, cutover and prohibition clauses are extracted; its refusal sentence is delivered by reference.
- **D-331** is extracted with its "Not allowed" and "Not implied" clauses. That clause was *misread* in EKS-73, not missing. Delivering it does not by itself prevent misreading.

**Findings for the contract** (observations; no rule change proposed here):
- **F-1: missing structured status inflates the critical set.** A decision whose condition cannot be shown as satisfied stays critical (D-162, D-177). This is new evidence for deferred question Q4.
- **F-2: R-b grows the delivered text even when R-c shrinks the set.** About 0.7k tokens per context. Whether that helps or dilutes the agent is an **S3 measurement**.
- **F-3: the source's authority is not uniform** (pilot conflict K-1). The package can only state it as the source states it, which element 3 already requires. The Principal decides how the record is read.

### 2.5a History: the revision 2 rule

**Rule:** "critical" meant a PKS-marked binding constraint (four kinds) whose operative clause was at most about three sentences, delivered as **one** sentence.

**What it produced in the pilot:**
- 12 of 16 critical;
- D-160's scope / cutover rule unmapped;
- D-331's "Not implied" line not delivered.

**Proposals:** R-a and R-b were proposed in revision 2.

**What the Principal decided:**
- the analysis showed that the rule conflated applicability and delivery;
- **R-c** was added;
- R-a and R-b were accepted as **components of one rule**, not as separate revisions.

### 2.6 Ambiguity policy

**Confirmed unchanged** (§2.2). No pilot evidence argues against it.

## 3. S2 acceptance evaluation (revision 3; the commission's criteria and DEC-1 §14)

| Criterion | Evidence | Status |
|---|---|---|
| 1. All 12 elements assessed against actual structures | §1 table; element 3 corrected in revision 3 (authority as the source states it) | **met** |
| 2. Contract v1 coherent, minimal, implementation-independent; format decided with reuse tested | §2; the format is an extension of the existing manifest form; per-item fields revised for R-c (§2.3) | **met.** The location stays open and is **deferred by the Principal** (§4 Q1); it is not needed to validate the contract |
| 3. Ambiguity policy and "critical" rule confirmed or revised, with reasons | §2.5 (R-c with R-a and R-b, accepted by the Principal), §2.6 | **met, with one open point:** clarification **C-1 (b)** (counting L1 instructions in the comparison basis) is the author's proposal. It decides D-25 only |
| 4. Membership pilot drafted against the contract and reviewed for consistency | pilot revision 3.1; fresh review of revision 3: *inconsistent (narrowly)*: 2 defects and 7 notes, all corrected in 3.1 (§5) | **met for revision 3, with a caveat:** revision 3.1's corrections are not re-reviewed. The reviewer is a fresh-context subagent of the same model family, not a human |
| 5. The Principal can judge S3 readiness | this report; findings F-1 to F-3 (§2.5) | for the Principal |

**S2 status: REVISION 3 DELIVERED, READY FOR PRINCIPAL REVIEW. Not accepted.**
- Criteria 1–4 are met on the evidence above, with these caveats: C-1 (b), 3.1 not re-reviewed, and conflict K-1 surfaced but not resolved.
- **The Principal decides** whether to accept S2.

## 4. Open questions for the Principal

**Decided in revision 3:**
- **R-a / R-b:** accepted, as components of R-c (§2.5).

**Deferred by the Principal** (not resolved here; no dependency found that would require them to complete S2):
1. **Location of real packages.** Options:
   - `pks/<product>/packages/`, which requires extending R-101;
   - `docs/knowledge/portal/packages/`, which requires knowledge-lint to accept the extended fields.

   *Recorded for a future decision:* DeepSeek's analysis recommends `docs/knowledge/portal/packages/` as the smaller change, because the existing manifest form and lint already run there, and R-101 would be extended for a purpose it was not written for. Not decided; nothing implemented.
3. **Decision records versus knowledge cards:** the pilot keeps reference-based reuse.
4. **Structured status or supersession in the decision record:**
   - the contract keeps the status element and states status only as the source states it;
   - no decision-record change is made;
   - finding F-1 (missing status inflates criticality) is new evidence for this decision, and any structural change needs a separate Principal decision.

**New, for the Principal:**
- **C-1 (b):** confirm or reject counting the standing L1 instructions in the R-c comparison basis. If rejected, D-25 becomes critical.
- **K-1 / F-3:** how the decision record's authority is to be read (its header says PROPOSED; its rows record Principal acts). This is a question about the product's record, raised and not answered here.

## 5. Consistency reviews of the pilot

| Revision | Reviewer | Verdict | Resolution |
|---|---|---|---|
| 1 | fresh-context subagent, read-only | consistent with notes | 7 notes, all resolved in revision 2 |
| 2 | not reviewed | — | superseded by revision 3 |
| 3 | fresh-context subagent (`kos-theory-reviewer`), read-only; examined the source at `4d165e7d9` itself | **inconsistent (narrowly)**: 2 defects (authority overstated; D-331 justification contradicted by the EKS-73 evidence), 7 notes | all corrected in revision 3.1; recorded in the pilot's "Review of revision 3" section |
| 3.1 | **not re-reviewed** | — | regenerated by the same script, so every clause is still asserted verbatim |

**Independence:** neither reviewer is a human, and both are the same model family as the author. They are fresh-context reviews, not independent verification.

## 6. Recommendations (not authorised work)

- The Principal decides C-1 (b) and K-1 / F-3, optionally commissions a review of revision 3.1, then accepts or returns S2.
- S3, if later authorised, should measure F-2 (whether about 0.7k tokens of extract per context helps) and use F-1.
- No S3 work before acceptance and separate authorisation.

## 6a. S1 conclusion, as worded for S2 (the Principal's refinement 3)

S1 provides **no evidence of an operational automated Engineering Briefing** delivering governing knowledge to the agent during planning. It provides **no evidence yet** that EKS-77 has established consistent pre-planning risk-tier classification. The context-delivery mechanism shows a substantial gap between generated output and the delivered preview; its effective delivery and use remain incompletely established.

## 7. Statement

No implementation, CLI, classifier or registry change; no S3; no push or fetch. The pilot package is a draft validation instance and **not authoritative**.
