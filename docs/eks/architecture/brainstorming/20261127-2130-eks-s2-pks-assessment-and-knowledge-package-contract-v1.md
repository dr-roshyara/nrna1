# EKS S2: PKS structure assessment and Knowledge Package contract v1

| Field | Value |
|---|---|
| **Kind** | Architecture validation (EKS-80), document only. **Decides nothing; S2 acceptance is the Principal's** |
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
| 3 | Authority | card `authority`; decision record = authoritative by its nature (Principal acts, "Capacity / date") | cards: implemented; decisions: implicit | **partly** | Membership has 1 card (provisional): **NOT OPERATIONAL for Membership**. Decisions are not cards |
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

**Per governing item:** `id`, `source`, `provenance`, `kind`, `critical`, `extract` (verbatim, only when `critical`), `status_basis`.

### 2.4 Consumer contract (what the briefing may rely on and must not assume)

**May rely on:**
- every reference resolves to an existing file and line at `reviewed_at_commit`;
- extracts are verbatim;
- gaps and conflicts listed are real.

**Must not assume:**
- completeness;
- currency after `reviewed_at_commit`;
- that an extract replaces its source;
- that "no conflict listed" means none exists.

**Must:**
- show extracts with their references;
- surface gaps and conflicts;
- fail closed per §2.2.

### 2.5 "Critical" rule (DEC-1 §7.4): confirmed in principle, with **two proposed revisions** (Principal decision)

**Operative-clause method, applied uniformly** (after the consistency review): the operative clause is **the one sentence that states the binding constraint of the marked kind**, quoted verbatim.

The pilot exposed three points [VERIFIED in the pilot, revision 2]:

1. **Kinds (R-a).** **D-160**'s **prohibition** clause ("No interim adapter over the legacy store.") qualifies under the current rule and is now extracted. But its **release-scope / cutover rule** ("Release 1 … serves only organisations whose authoritative membership store is the ratified membership ledger …; existing organisations join release 1 after their cutover …") fits none of the four kinds, and is delivered only by reference.
   - That rule is the part the EKS-73 baseline arms missed.
   - *Correction:* revision 1 of this report said D-160 "fits none of the kinds". The reviewer showed its prohibition clause does.
   - **Proposed revision R-a:** add **"scope rule"** (what a release or context serves, and how existing data enters).
2. **Clause selection (R-b).** D-331's misreading arose from its *"Not implied:"* line, which the current rule (one operative clause) does **not** deliver.
   - **Proposed revision R-b:** the extract may be **a selection of up to three verbatim clauses**, chosen by the package author to carry the constraint, including limiting clauses such as "Not implied" or "Allowed", shown with their labels.
   - The pilot applies the **current** rule in `extract` and shows the R-b selection separately as `extract_if_R_b` (D-331).
3. **Compactness (new).** Applied uniformly, the current rule marks **12 of 16** Membership decisions critical. That gives 12 extracts for one context.
   - The briefing must stay compact (DEC-1 §7.4).
   - **S3 must measure whether 12 extracts help or dilute.** No rule change is proposed now.

### 2.6 Ambiguity policy

**Confirmed unchanged** (§2.2). No pilot evidence argues against it.

## 3. S2 acceptance evaluation (the commission's criteria and DEC-1 §14)

| Criterion | Evidence | Status |
|---|---|---|
| 1. All 12 elements assessed against actual structures | §1 table | **met** |
| 2. Contract v1 coherent, minimal, implementation-independent; format decided with reuse tested | §2; the format is an extension of the existing manifest form | **met**; the location is open (Q1) |
| 3. Ambiguity policy and "critical" rule confirmed or revised, with reasons | §2.5, §2.6 | **ambiguity: confirmed. "Critical": confirmed with two proposed revisions R-a, R-b; needs the Principal's choice** |
| 4. Membership pilot drafted against the contract and reviewed for consistency | companion document; independent consistency review: *consistent with notes*; all notes resolved in pilot revision 2 | **met, with a caveat:** revision 2 was not re-reviewed (recommended before S3 uses it as evidence) |
| 5. The Principal can judge S3 readiness | this report | for the Principal |

**S2 status: READY FOR PRINCIPAL REVIEW. Not accepted.** Criterion 3 awaits the R-a/R-b decision.

## 4. Open questions for the Principal

1. **Location of real packages.** Options:
   - `pks/<product>/packages/`, which requires extending R-101;
   - `docs/knowledge/portal/packages/`, the EKP home, which requires knowledge-lint to accept the extended fields.

   The pilot stays in EKS brainstorming until this is decided.
2. **R-a / R-b** (§2.5).
3. **Membership knowledge cards:** only one, provisional. Should decisions continue to be referenced from the decision record (as in the pilot), or become cards? The pilot assumes **reference**; no change is proposed.
4. **Structured status or supersession in the decision record** (§1, elements 4–5): v2, or never?

## 5. Consistency review of the pilot

- **Verdict on pilot revision 1:** *consistent with notes*. A fresh, read-only reviewer checked every line reference, extract, path and gap.
- **All seven notes are resolved** in pilot revision 2, recorded in the companion document's review section. The main one was an inconsistent operative-clause method; it is now one method for all items.
- **Revision 2 has not been re-reviewed.**

## 6. Recommendations (not authorised work)

- Decide Q1–Q2, then accept or return S2.
- No S3 work before acceptance and separate authorisation.

## 6a. S1 conclusion, as worded for S2 (the Principal's refinement 3)

S1 provides **no evidence of an operational automated Engineering Briefing** delivering governing knowledge to the agent during planning. It provides **no evidence yet** that EKS-77 has established consistent pre-planning risk-tier classification. The context-delivery mechanism shows a substantial gap between generated output and the delivered preview; its effective delivery and use remain incompletely established.

## 7. Statement

No implementation, CLI, classifier or registry change; no S3; no push or fetch. The pilot package is a draft validation instance and **not authoritative**.
