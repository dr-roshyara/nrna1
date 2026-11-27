# EKS S2: PKS structure assessment and Knowledge Package contract v1

| Field | Value |
|---|---|
| **Kind** | Architecture validation (EKS-80), document only. **Decides nothing; S2 acceptance is the Principal's** |
| **Revision** | **3.5** (2026-11-27): the Principal's narrow closure correction after the decision-quality review of 3.4 (M-2 G-6 precision; M-3 D-164 ARB; M-4 stale references; M-9 partial coverage; N-1 residual R-9; N-2 D-383 Guard in R-5; review tallies). No change to the rule, fields or critical set. *3.4:* the final evidence review of 3.3 corrected (§1 readers and warn-only lint; §2.3 field definitions; §2.4 consult-source duty; K-1 evidence; residuals R-5 … R-8; gap types mapped to DEC-1 §7.5). *3.3:* the fresh review of 3.2 corrected (K-1 evidence, authority per provenance label, D-289 critical, residuals). *3.2:* the Principal's rulings applied (C-1 (b) accepted with qualification; K-1 unresolved, surfaced); authority-conflict policy, external-dependency traceability, coverage-not-similarity and presence ≠ interpretation added (§2.4, §2.5); pilot revision 3.2 freshly reviewed (§5). *History:* revision 3 introduced R-c with R-a and R-b; revision 2's rule is in §2.5a |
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
- **EKP Knowledge Package manifests:** `docs/knowledge/portal/packages/{architecture-review,implement-aggregate}.yaml`. Fields: `package`, `knowledge_id`, `purpose`, `audience`, `includes`, `includes_optional`, `code_refs`, `test_refs`. Last changed 2026-06-27. Read only by `scripts/knowledge-lint.php` (:369, :564: registers their `knowledge_id`s and resolves `includes`) and `knowledge-graph.php` (:60); **no consumer uses them for delivery** [VERIFIED].
- **EKP knowledge cards and template** (`docs/knowledge/_meta/knowledge-card.template.md`). Fields include `knowledge_id`, `bounded_context`, `status`, `authority`, `owner`, `derived_from`, `supersedes`, `superseded_by`, `related_to`. Checked by `knowledge-lint`. CI runs on `main`/PR and is **WARN-ONLY** (`.github/workflows/knowledge-lint.yml`: `continue-on-error: true`) [VERIFIED].
  - **Membership has one card:** `docs/knowledge/domains/membership/README.md`, `status: draft`, `authority: provisional`, last changed 2026-06-27.
- **Bounded-context schema** (`docs/knowledge/schema/bounded-contexts.yaml`): each context's key, label, description and **`code_path`** (Membership → `app/Contexts/Membership`). Lint-validated (warn-only).
- **Decision record** (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`):
  - about 429 row IDs `D-1…D-425`, including suffixed ones (e.g. D-1a, D-84a). The third column is named `Capacity / date` in §1, `Source` in §9 and `Provenance` in §11 (it holds the provenance labels);
  - **no status column**;
  - supersession only **in prose** ("amends", "refines").
- **Membership designs and evidence:** ratification act `docs/publicdigit/reviews/2026-10-08-membership-architecture-ratification-act.md`; Renew/Suspend/Restore design `docs/publicdigit/reviews/2026-11-11-membership-kernel-renew-suspend-restore-design.md`; Strategic DDD Baseline `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md`.
- **Fitness tests:** 10 × `tests/Architecture/Membership*Test.php`.
- **`pks/engineering-path/`:** risk rules and the principle registry. R-101 limits `pks/` to these artefacts.

| # | Element | Existing structure | Status (diagnostic) | Reusable? | Evidence / deficiency |
|---|---|---|---|---|---|
| 1 | Identity | package manifest `package` + `knowledge_id` (`PKG-…`) | implemented, NOT VALIDATED (no delivery consumer; lint reads it, warn-only) | **yes** | two manifests use the scheme |
| 2 | Product / context scope | `bounded-contexts.yaml` key + **`code_path`** | implemented, linted (warn-only) | **yes** (path → context) | manifests have **no** scope field: NOT CONTRACTED in the manifest |
| 3 | Authority | card `authority`; decision record: **as the source states it**. Its header reads "PROPOSED discovery evidence. Not accepted, not ratified." [VERIFIED line 3]. Its section status lines say "Working decisions only; none is ratified" (line 473, §9) and "None is ratified or authorises implementation, except where marked ARB" (line 578, §11) [VERIFIED]. Its rows record the Principal's answers with provenance labels: direct, via paste accepted, or as reported (line 25). The legend's [D] is used in none of the 16 pilot rows [VERIFIED]. D-106 keeps D-1 … D-30 provisional; *corrected in revision 3: revision 2 said "authoritative by its nature" [CONFLICT, pilot K-1]* | cards: implemented; decisions: implicit | **partly** | Membership has 1 card (provisional): **NOT OPERATIONAL for Membership**. Decisions are not cards |
| 4 | Status | card `status`; ADR status lines | cards and ADRs: yes; **decision rows: NOT MODELLED** | partly | all rows are decisions; "accepted, superseded, withdrawn" is not data |
| 5 | Supersession | card `supersedes` / `superseded_by` | cards: implemented; **decision rows: NOT MODELLED** (prose only) | partly | a textual scan produced a **false positive** ("D-73 … revision 2 accepted under D-25" read as amending D-25) [VERIFIED]. Prose detection is unreliable |
| 6 | Conflict | knowledge-lint dual-authority check (cards only) | **NOT MODELLED** for decisions or packages | no | nothing represents a conflict between decisions |
| 7 | Missing knowledge | — | **NOT MODELLED** | no | — |
| 8 | Verification | manifest `test_refs`; `tests/Architecture/Membership*Test.php` | implemented (field), NOT INTEGRATED | **yes** | one of two manifests uses `test_refs` |
| 9 | Provenance | card `derived_from`; decision row line + "Capacity / date"; git commits | partly | **yes** (file + line + commit) | manifests lack provenance: NOT CONTRACTED |
| 10 | Ownership | card `owner`; decision record owned by the Principal | cards only | partly | manifests have no owner: NOT CONTRACTED |
| 11 | Lifecycle | EKP lifecycle (`_meta/lifecycle.md`) for cards; **EP-02 item (6) (Option A)**: exists only as a DEC-1 proposal | cards: implemented; packages: NOT OPERATIONAL (stale since June); **EP-02 item (6): proposed, NOT OPERATIONAL** | **partly** (the EKP lifecycle yes; EP-02 item (6) only once adopted) | stale manifests show no upkeep happened |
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
- when critical: `criticality_justification`, `extract` (a list of **1–3 verbatim clauses**, each with a `label` when the clause begins with a source label; otherwise the label is named in `selection_basis`) and `selection_basis`;
- when not critical: `exclusion_basis`; `extract` is null and the item is delivered by reference.

**Package-level fields added in revisions 3.2–3.4** (definitions):
- `external_dependencies`: text outside the package that an assessment relied on, with its lines, the commit at which it was assessed, which items use it, and the reassessment trigger (§2.4).
- `criticality_depends_on`: unresolved conditions on which the critical marking depends: a source conflict (e.g. K-1) or unknown status (e.g. G-6). Each is named with its effect on the set.
- **residuals:** binding source content not delivered as extract (by reference only), named so that the consumer knows to read the source. The list is **non-exhaustive**. In the pilot it is narrative, with a `residuals_note`.
- **gaps** carry `dec1_type`, one of the seven DEC-1 §7.5 gap types. **Conflicts** map to type 5 ("stop and escalate").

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
- that a decision delivered by reference (not critical) does not apply: exclusion means "read the source when relevant", never "does not bind";
- **that the presence of an extract means it will be interpreted or applied correctly.** Presence, interpretation and application are three different things. Verbatim extraction secures provenance and delivery only (evidence: D-331 in EKS-73).

**Authority-conflict policy (revision 3.2):**
- When a source states its authority non-uniformly (pilot K-1), the package records the evidence on each side and surfaces the conflict.
- It **never resolves** the conflict, and never treats the source as uniformly authoritative or non-authoritative.
- A contested authority does not by itself disqualify a decision from being critical. But the item's `authority` must record the contest, and the package must state that its critical set depends on the conflict's resolution.
- **Selection for critical delivery never changes an item's authority.**

**External-dependency traceability (revision 3.2):**
- When an assessment relies on text outside the package (the standing L1 instructions under C-1 (b)), the package records:
  - the text;
  - the lines;
  - the commit at which it was assessed;
  - which items use it;
  - the trigger for reassessment.
- A change to that text is a knowledge-impact trigger (EP-02 item (6)).
- No new provenance mechanism is introduced; this is a package field (`external_dependencies`).

**Must:**
- **consult the source for every critical item** (DEC-1 §8 consumer duty); the extract points into it, it does not replace it;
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

**C-1: the comparison basis. Principal ruling, 2026-11-27: accepted with qualification.** "The other selected governing knowledge" means:
- **(a)** the other decisions in the same package, all of them and not only those already selected;
- **(b)** the standing L1 instructions (`.claude/CLAUDE.md`), **only where they explicitly and adequately convey the constraint being assessed.**

Under (b):
- A general or related instruction (for example, approval of plans) is **not** coverage of a distinct binding constraint (for example, Principal approval of Change Requests).
- Coverage must be demonstrable.
- Every such dependency is recorded under `external_dependencies` (§2.4).

Applied in the pilot:
- **D-25 is critical.** The L1 instructions are related, not coverage.
- D-210 clause (6) is adequately covered for its EP-01 requirement, but D-210 is critical for its build gates.

*History:* C-1 was the author's proposal in revision 3. That version excluded D-25 on a basis the review of revision 3 found weak.

**Coverage, not similarity.** An exclusion or "conveyed by" claim holds only when:
- the carrier is itself delivered (critical);
- its delivered clauses state the constraint.

This is a reading of R-c's "adequately conveyed", not a new rule. Applied in revision 3.2, it moved D-111 and D-210 into the critical set (pilot, "Coverage and dependency examination").

**Pilot result** (pilot revision 3.5; reviews in §5):
- **16 of 16** critical, **34 clauses, 560 words**.
- **History:**
  - revision 2: 12 of 16, 12 clauses, 269 words;
  - revision 3: 10, 24, 444;
  - revision 3.1: 12, 28, 493;
  - revision 3.2: 15, 32, 536.
- **What moved items into the critical set:**
  - D-25: the C-1 (b) ruling;
  - D-111 and D-210: coverage, not similarity;
  - D-289: its migration lock may still stand.
- **Residuals** R-1 … R-9 (non-exhaustive): binding content delivered by reference only. R-5 is D-383, outside the package (with its Guard against moving a legacy organisation's data), which qualifies how D-160's "(no data migration)" reads.
- **D-160** is a scope rule. Its scope, cutover and prohibition clauses are extracted; its refusal sentence is a residual (R-2).
  - **The extract is an input S3 must test. Neither its necessity nor its sufficiency is demonstrated.**
  - In EKS-73 the card held a pointer to D-160. D-160 was cited 3 of 3 with the card and applied as framing 2 of 3, one run being author-coded.
- **D-331** is extracted with its "Not allowed" and "Not implied" clauses. In EKS-73 the card runs had that line's text (where they read it is not established) and still misread.

**Findings for the contract** (observations; no rule change):
- **F-1: the critical set is a result of the rule applied to the available source, not a measurement of the rule alone.**
  - Status not recorded in the decision record keeps D-162, D-177, D-210 (build gates) and D-289 (migration lock) critical. The S2 plan declares A1–A3 and MI-13 done in slice 1 [SOURCE-DECLARED]; a plan declaration is not decision-record status, verified execution or operation (pilot G-6).
  - Hypothetically (not fact), if those were recorded as satisfied or lapsed: 12 of 16, 26 clauses, 465 words.
  - **On this source, R-c cannot yet show its selectivity.** That is a limit of the evidence, not a verdict on the rule.
  - The denominator is also pre-selected (pilot G-7), so a high ratio is expected.
  - F-1 is a known **source** limitation and evidence for the deferred Q4.
- **F-2: words and tokens are proxies.** About 0.7k tokens per context. Fewer tokens is not better delivery. The question for S3 is whether the delivered knowledge **changes the agent's plan or action correctly** and prevents the relevant errors. No new metric is introduced here.
- **F-3: the source's authority is not uniform** (K-1). It stays **unresolved, a separate Principal decision**. The critical set depends on its resolution.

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

## 3. S2 acceptance evaluation (revision 3.5; the commission's criteria and DEC-1 §14)

| Criterion | Evidence | Status |
|---|---|---|
| 1. All 12 elements assessed against actual structures | §1 table; element 3 corrected twice (revision 3: "authoritative by its nature" withdrawn; 3.3: section status lines, provenance labels, [D] unused); 3.4: readers, warn-only lint, EP-02 item (6) status corrected | **met after 3.4 corrections** (the final review found it partially met at 3.3) |
| 2. Contract v1 coherent, minimal, implementation-independent; format decided with reuse tested | §2. The format extends the existing manifest. Revisions 3.2–3.4 add the package fields (defined in §2.3), the authority-conflict policy, coverage-not-similarity, presence ≠ interpretation, and the consult-source duty | **met after 3.4 corrections** (partially met at 3.3: fields undefined, consult duty dropped). The location is deferred (Q1) and does not block |
| 3. Ambiguity policy and critical-knowledge rule confirmed or revised, with reasons | §2.5: R-c with R-a and R-b accepted; C-1 (b) **ruled by the Principal** (accepted with qualification); §2.6 | **met** |
| 4. Membership pilot drafted against the contract and reviewed for consistency | pilot 3.5. The final evidence review of 3.3 was **consistent with notes** (3 medium, 9 low, 1 note), corrected in 3.4. The decision-quality review of 3.4 advised **accept with conditions**; its narrow findings were corrected in 3.5 (§5). Every clause asserted verbatim; counts recomputed | **met with conditions** (decision-quality review of 3.4). The 3.5 corrections had only the author's focused correction verification. All reviews are same-model-family subagents, not human or independent |
| 5. The Principal can judge S3 readiness | §2.5 findings F-1 to F-3; the pilot's "Pilot as evidence" table, the S3 controls, K-1 evidence and R-5 (added in 3.4) | **met with conditions** (decision-quality review of 3.4); the decision is the Principal's |

**S2 status: REVISION 3.5 DELIVERED, READY FOR THE PRINCIPAL'S ACCEPTANCE DECISION. Not accepted.**

**Remaining limitations (none blocks the contract itself):**
- **K-1** is unresolved, and the critical set depends on it.
- F-1 means that on this source R-c's selectivity is not shown.
- G-7: the list is pre-selected.
- Residuals R-1 … R-9 (non-exhaustive).
- **S2 shows nothing about operational effectiveness.** The S1 conclusions (§6a) stand unchanged.
- **Contract adequacy is not demonstrated; that is S3's question.**

## 4. Open questions for the Principal

**Decided:**
- **R-a / R-b / R-c:** accepted (revision 3).
- **C-1 (b):** accepted with qualification (2026-11-27). It is applied in the pilot: D-25 is critical.

**Deferred by the Principal** (not resolved here; no dependency found that requires them for S2):
1. **Location of real packages:**
   - `pks/<product>/packages/` needs R-101 extended;
   - `docs/knowledge/portal/packages/` needs knowledge-lint to accept the fields.

   *Recorded recommendation (DeepSeek):* `docs/knowledge/portal/packages/` as the smaller change. Not decided; nothing implemented.
3. **Decision records versus knowledge cards:** reference-based reuse is kept.
4. **Structured status or supersession in the decision record:** status is stated only as the source states it, and no record change is made. F-1 is evidence for this decision, which needs a separate Principal decision.

**Open, the Principal's:**
- **K-1:** how the decision record's authority is read. The evidence on both sides is in the pilot's `conflicts`.

## 5. Consistency reviews of the pilot

| Revision | Reviewer | Verdict | Resolution |
|---|---|---|---|
| 1 | fresh-context subagent, read-only | consistent with notes | 7 notes, all resolved in revision 2 (history) |
| 2 | not reviewed | — | superseded by revision 3 (history) |
| 3 | fresh-context subagent (`kos-theory-reviewer`); examined the source at `4d165e7d9` | inconsistent (narrowly): 2 defects, 7 notes | all corrected in 3.1 (history) |
| 3.1 | not reviewed | — | superseded by 3.2 (the Principal's rulings and the author's coverage check) |
| 3.2 | fresh-context subagent (`kos-theory-reviewer`), a new instance; re-derived the results without the script | **inconsistent (narrowly)**: 2 high (K-1 evidence incomplete; authority overstated, notably D-25 "as reported"), 3 medium (D-75 ARB; stale contract text; D-289 exclusion), 6 low or notes | all corrected in **3.3**; recorded in the pilot's "Review of revision 3.2" |
| 3.3 | fresh-context subagent (`kos-theory-reviewer`), the Principal's final evidence review; baseline HEAD `6cd8aad79`, S2 files unchanged since `e240f0a72` | **consistent with notes**: 3 medium (K-1 evidence; the definitions of "as reported"; D-383 and D-160), 9 low, 1 note | all corrected in **3.4**; recorded in the pilot's "Review of revision 3.3" |
| 3.4 | fresh-context subagent (`kos-theory-reviewer`), the Principal's decision-quality review, read-only; HEAD `f5a4975c2` | **advisory: accept with conditions**. M-1 HIGH (working-tree overwrite, integrity); M-2 medium (G-6 precision); M-3, M-4, M-5, N-1, N-2 low; M-6 … M-9 notes | M-1 restored; the rest classified and corrected narrowly in **3.5** (pilot "Review of revision 3.4") |
| 3.5 | **not re-reviewed by a fresh reviewer**; the author's focused correction verification only | — | changed passages checked against their source lines; script re-run (clauses unchanged, 16 / 34 / 560) |

**Independence:** no reviewer was a human, and all are the same model family as the author. These are fresh-context reviews, not independent verification.

## 6. Recommendations (not authorised work)

- **The Principal decides:**
  - K-1;
  - optionally, a fresh review of the 3.5 corrections;
  - then accept S2, accept it with the remaining conditions, or return it.
- **Author's recommendation: accept with conditions.**
  - The contract's rule, fields and policies are settled.
  - The remaining items are not defects of the contract:
    - K-1 (a reading of the product's record);
    - F-1 (the source's missing status);
    - G-7 (the list);
    - the 3.5 corrections not being re-reviewed by a fresh reviewer.
  - They limit what S3 can conclude, and the S3 design must control for them.
- **S3, if later authorised, must control for:**
  - F-1 (the as-is set and the status-known set);
  - K-1;
  - G-7 and residuals R-1 … R-9;
  - the "by this act" reading of D-162 and D-177;
  - source reading versus extract consumption;
  - coverage versus similarity;
  - comparison arms (with and without the package);
  - a build-gate status check against the plans and tests;
  - D-160 sufficiency;
  - D-331 interpretation;
  - F-2 (tokens are a proxy; measure the effect on the plan);
  - exclusion ≠ inapplicability.
- No S3 work before acceptance and separate authorisation.

## 6a. S1 conclusion, as worded for S2 (the Principal's refinement 3)

S1 provides **no evidence of an operational automated Engineering Briefing** delivering governing knowledge to the agent during planning. It provides **no evidence yet** that EKS-77 has established consistent pre-planning risk-tier classification. The context-delivery mechanism shows a substantial gap between generated output and the delivered preview; its effective delivery and use remain incompletely established.

## 7. Statement

No implementation, CLI, classifier or registry change; no S3; no push or fetch. The pilot package is a draft validation instance and **not authoritative**.
