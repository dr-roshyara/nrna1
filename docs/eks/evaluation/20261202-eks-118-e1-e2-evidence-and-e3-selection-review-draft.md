# EKS-118 E-1 / E-2 evidence, and DRAFT material for the E-3 selection review

| Field | Value |
|---|---|
| **Authority** | Principal Act G-2 (2026-12-02): E-1 and E-2 only; mandatory stop before E-3 |
| **Package** | `docs/knowledge/portal/packages/organisation.yaml` — `sha256sum` → `082b0ec9302abde0b19460d79cd6793019386beb5a7c164fc1ecb7211b22b459` (whole file, as committed with this record) |
| **Source commit** | `94467bcbf` (`reviewed_at_commit`; every provenance line and extract refers to it) |
| **Curator** | the EKS session, as AI curator (O-3). It knew the evaluation task (PBDIGIT-430) while curating; R-c was applied context-wide; this is a stated limitation for E-6 |
| **Status of this document** | E-1/E-2 evidence: final. §3 is a **draft by the AI curator** for the Principal's E-3 review; it decides nothing |

## 1. E-1 result
- 40 items (the approved Annex A scope, unchanged); **29 critical, 11 by reference; 68 verbatim clauses, about 1058 words.**
- Shape: strict S2 v1. `owner` = the product (Option A); no package-level `authority` or `approval`; item authority quoted as the source states it (header l.3, §11 status line l.578, the row's capacity label).
- `status: discovery` (draft → discovery at the end of E-1). Not `reviewed`: that needs E-3.
- **K-1** carried: in `conflicts[]` (printed in every briefing) and in `criticality_depends_on`. **Reading-B critical set = {D-75}**: the only ARB-marked row in scope; no ratification act covering another in-scope row was found (ratification documents and the ARB rulings log searched, 2026-12-02). The Reference Geography ratification act only lists D-75 as unchanged.
- No row in scope is recorded as superseded. Source-declared qualifications (not conflicts) are in `conflicts_note`.
- Gaps G-1 … G-4; residuals (non-exhaustive); `curation_note` states the curator's knowledge of the task.

## 2. E-2 deterministic checks (all run 2026-12-02 on the committed file)
| Check | Command / method | Result |
|---|---|---|
| Parses under the EKS parser | `read_package_file` + `parse_package` | **OK**: 40 items, 29 critical, 11 by reference; context `organisation`; status `discovery` |
| Verbatim extracts (EKS-110) | `verify_extracts(pkg, git_source_lines(repo))` | **68 of 68 VERBATIM** (0 MISMATCH, 0 SOURCE_UNAVAILABLE) |
| Context resolves; briefing delivers | `eks_path.py briefing --package <file> --path app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php --format json`, observations to the session scratchpad (a probe, not consumption; not `briefing.jsonl`) | **exit 0, outcome `briefing`** (id `a184fc63…`). Baseline for the same scope: refusal `65779c2f…`, `MISSING_PACKAGE` |
| knowledge-lint | `npm run -s knowledge-lint` | **All documents pass** (it registers the package id only; it does not validate S2 v1) |
| knowledge-graph | `npm run -s knowledge-graph` | adds one `package` node with no edges (40 nodes, 70 edges), as rev 3.1 §16 (iii) predicted. **The regenerated graph file was not kept** (graph changes are outside G-2's scope; E-9) |

## 3. DRAFT for E-3 (the Principal's human selection review)
Plan E-3 asks, per critical item: is its operative clause present (yes / partial / no), and why; per package: known relevant decisions not included; and the evidence opened. **Below is the AI curator's self-assessment, offered as a starting point. The Principal decides each line.**

### 3.1 Critical items
| Item | Clauses | Operative clause present? (curator's draft) | Why |
|---|---|---|---|
| D-75 | 2 | partial | the ownership rule and the two prohibitions are delivered; XD-3 conditions C-1 … C-5 are by reference |
| D-101 | 2 | yes | the clauses carry the constraint named in the justification |
| D-103 | 2 | yes | the clauses carry the constraint named in the justification |
| D-148 | 3 | yes | the clauses carry the constraint named in the justification |
| D-233 | 1 | yes | the consumer rule is delivered; routing details are residuals and do not bind Organisation's layering |
| D-239 | 1 | yes | the clauses carry the constraint named in the justification |
| D-280 | 2 | yes | the clauses carry the constraint named in the justification |
| D-288 | 3 | yes | the clauses carry the constraint named in the justification |
| D-354 | 2 | yes | the clauses carry the constraint named in the justification |
| D-369 | 3 | yes | the clauses carry the constraint named in the justification |
| D-371 | 3 | yes | the clauses carry the constraint named in the justification |
| D-372 | 2 | yes | the clauses carry the constraint named in the justification |
| D-373 | 1 | yes | the clauses carry the constraint named in the justification |
| D-374 | 3 | yes | the clauses carry the constraint named in the justification |
| D-376 | 2 | partial | the two standing prohibitions are delivered; the EP-01 wiring text is left out because D-433 and D-452 changed it |
| D-377 | 3 | yes | the clauses carry the constraint named in the justification |
| D-378 | 2 | yes | the clauses carry the constraint named in the justification |
| D-379 | 3 | yes | the clauses carry the constraint named in the justification |
| D-381 | 2 | yes | the clauses carry the constraint named in the justification |
| D-388 | 3 | yes | the clauses carry the constraint named in the justification |
| D-389 | 3 | yes | the clauses carry the constraint named in the justification |
| D-392 | 3 | partial | ownership and safeguards (3), (4) delivered; the 'is not' list and safeguards (1), (2), (5) … (10) are residuals |
| D-413 | 2 | yes | the clauses carry the constraint named in the justification |
| D-418 | 2 | yes | the clauses carry the constraint named in the justification |
| D-426 | 3 | yes | the clauses carry the constraint named in the justification |
| D-433 | 3 | partial | the three standing constraints are delivered; Q-8's synthetic-pilot gates and the slice authorisations are residuals |
| D-446 | 3 | partial | three code-constraining answers delivered; Q-S3-9 (caller tripwire) and the 'Not authorised' list are residuals |
| D-447 | 1 | yes | the clauses carry the constraint named in the justification |
| D-452 | 3 | partial | the exception, its limit and the failure rule are delivered; Q-E1, Q-E3 … Q-E5 and D-S1 are residuals |

### 3.2 Items delivered by reference (not critical)
| Item | Exclusion basis (from the package) |
|---|---|
| D-102 | Excluded: Identity's own ownership rule. Its Organisation-relevant constraints (contact addresses in Organisation's profile; login address is Identity's) are delivered by D-101 and D-354. By reference: read the source when touching accounts or permissions. |
| D-179 | Excluded: Identity's rule on the login address. Organisation's side (contact address in the organisation's profile) is delivered by D-354. By reference. |
| D-278 | Excluded: a Governance plan approval; its substance lives in that plan. By reference. |
| D-335 | Excluded: a Governance plan approval; its 'Not authorised' list includes Organisation S4 integration, which later rows (D-433, D-446, D-452) address. By reference. |
| D-339 | Excluded: concerns a Governance adapter; Organisation's root-unit identity is delivered by D-280. By reference. |
| D-356 | Excluded by coverage: its prohibition 'No informal or temporary date conversion' is delivered by D-426's clause 'no other conversion (D-356 …)'. D-452 Q-E2 narrowly overrides it for one check. By reference. |
| D-375 | Excluded: states that a technical bound is not a domain rule; it constrains nothing. By reference. |
| D-391 | Excluded by coverage: its safeguard '(5) the bootstrap binding is never cited as authority' is delivered by D-433's clause. By reference. |
| D-408 | Excluded: enforced by the A-3 architecture ratchet (test). By reference. |
| D-416 | Excluded: the gate it set was addressed by D-433 (Q-1: 'This is the discovery and approval D-416 requires') and D-452 (source-declared). By reference. |
| D-453 | Excluded: a disposition of review findings within D-452's scope; it adds no standing constraint. By reference. |

### 3.3 Known relevant decisions not included (per package)
- **Cited inside delivered clauses but outside the package** (mechanical check): **D-414** (the correspondence decision; cited by D-413 and D-446), **D-276** (root unit; cited by D-280), **D-251, D-254** (migration signing; cited by D-288).
- **Named in the scope note's limits (A.5) or the G-2 conditions:** D-164 (database principle), D-343 (Membership → Organisation placement contract), **D-370** (refined by D-371) and **D-380** (G-2 condition (6): outside the scope; not widened).
- The approved scope is not widened by this list (G-2 condition (5)). It is input to E-3 and to the evaluation's 'Missing' class.

### 3.4 Evidence opened by the curator
- the decision record at the source commit (all 40 rows, header l.3, §11 status line l.578, supersession wording across the record);
- `docs/publicdigit/reviews/2026-11-10-reference-geography-baseline-ratification-act.md` (D-75 listed as unchanged);
- the ARB rulings log; the S2 v1 contract §2.3–§2.5; the Membership pilot package (as the pattern); the EKS parser and verbatim checker.

### 3.5 Questions for the Principal at E-3
1. Confirm or change each critical / by-reference marking (29 / 11).
2. The critical set is large (29 of 40). R-c sets no quota; a large set is a signal to examine. Candidates the curator considers weakest: D-378 (an EP-01 restriction), D-447 (a clarification), D-239 (partly conveyed by D-369).
3. Accept the 'partial' items as they are, or ask for different clauses (still at most three).
4. Then: `status: reviewed`, and E-4 (your display-only ARB act).
