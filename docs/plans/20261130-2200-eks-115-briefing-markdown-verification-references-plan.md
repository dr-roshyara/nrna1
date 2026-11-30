# EKS-115: the briefing's Markdown output shows verification references (plan)

| Field | Value |
|---|---|
| **Status** | **APPROVED (Principal, 2026-11-30): Q-1 approved; Q-2 DEFERRED (authoritative_sources / external_dependencies are a separate future decision); Q-3 keep the "listed, not run" note.** **IMPLEMENTED; reviewed ACCEPT WITH CONDITIONS (EKS-116 recorded); awaiting Principal acceptance.** |
| **Story** | `docs/knowledgeos/backlog/EKS-115-briefing-markdown-shows-verification-references.md` |
| **Risk tier** | **R1** (EP-01-Light). Classifier, 2026-11-30, on `scripts/knowledgeos/governance/engineering_path/adapters/briefing_output.py` (R1), `tests/test_cli_briefing.py` (R1) and `developer_guide/eks_briefing/02_cli_and_observation.md` (R0). |
| **Baseline** | EKS suite: 394 passed (after EKS-113) |
| **Diagnostic baseline** | the accepted operational-effectiveness audit (RC-C). It is not reopened. |

Engineering briefing: skipped — not a product change (EKS tooling; no bounded-context production code)

## 1. Objective
The Markdown briefing, the format agents are instructed to use, carries the package's verification references (DEC-1 §7.4 item 9) as faithfully as the JSON does.

## 2. Evidence (investigation, 2026-11-30)
| Question | Answer |
|---|---|
| Where are `test_refs` produced? | in the **package** (product knowledge, PKS); e.g. the Membership pilot draft, l.481 |
| Where are they represented? | `domain/briefing.py:215` (`Package.test_refs`), parsed at `:365`; the JSON result carries them unchanged in `result.package.test_refs` |
| Where is Markdown generated? | `adapters/briefing_output.py`, `render_markdown` |
| Lost upstream or in rendering? | **in rendering only.** `render_markdown` never reads them |
| Other formats? | JSON is complete. Markdown is the only other format |
| Does the existing contract specify it? | **Yes, in DEC-1:** §7.4 item 9 "verification requirements"; its table: "references to relevant fitness tests and checks". The adapter docstring states Markdown "adds nothing that is not in the JSON" but promises no completeness. **No new output contract is invented.** |

## 3. Design (smallest change)
- **D-1.** In `render_markdown`, after "Critical items" and "By reference", add a section `## Verification references (N)`.
  - One line per entry: `` - `tests/…Test.php` ``.
  - **Package order, the text unchanged.** Entries are read through the adapter's existing `_entries` / `_view` helpers, so non-list values and described mappings are shown as they are (the EKS-92/93 conventions). Nothing is dropped.
- **D-2.** No entries → `- (none in this package)`. Absence is stated, not silent (DEC-1 §7.5 gap handling).
- **D-3.** A one-line note under the heading: *"Declared by the package; listed, not run. Existence and relevance are not checked."*
  - Optional; the Principal may strike it (Q-3).
  - It keeps the claim boundary honest: EKS records the references and does not verify them.
- **No change** to JSON, the domain, refusals or other sections.

## 4. Tests (RED first; `tests/test_cli_briefing.py`, its existing Markdown conventions; synthetic package)
| # | Test | Expectation |
|---|---|---|
| T-1 | A package with one `test_refs` entry | the Markdown shows the section and that exact path |
| T-2 | Several entries | all shown, in package order, unaltered (byte-equal text) |
| T-3 | A package without `test_refs` | the briefing is valid; the section shows "(none in this package)" |
| T-4 | A non-list value (a single string) | shown as one entry, not dropped and not exploded into characters (the EKS-92 convention) |
| T-5 | JSON output | **unchanged**: identical to the pre-change JSON for the same input |
| T-6 | Regression | every existing Markdown test stays green; refusal Markdown is unchanged (no verification section on a refusal) |
| T-7 | Real package (verification command, not an EKS test, per EKS-71) | `eks:briefing … --path app/Contexts/Membership/Application --format markdown` lists the pilot's `test_refs`, including `MembershipLedgerIsolationTest.php` |
| T-8 | Mutation | removing the section makes T-1, T-2 and T-3 fail |

## 5. Task checklist (after approval)
- [x] RED `5b11fc22e`: T-1 … T-4 strict xfail; T-5 and T-6 green (396 passed, 4 xfailed).
- [x] GREEN `a7fa9ee82`: D-1 … D-3; 400 passed.
  - **T-7:** the real pilot package lists its 10 `test_refs`, including `MembershipLedgerIsolationTest.php` (observation written to /tmp).
  - **T-8 mutant** (section removed): T-1 … T-4 fail and T-5/T-6 pass. A first attempt patched only `briefing_output`; the CLI imports `render_markdown` by name, so the mutant must be applied to the CLI's reference (done).
- [x] Developer guide `02_cli_and_observation.md`: a new decisions row; index row 02 updated.
- [x] Independent read-only review: **ACCEPT WITH CONDITIONS** (`docs/eks/evaluation/20261130-eks-115-independent-review.md`).
  - JSON and refusal output are byte-identical before and after; RED is genuine; the mutation claim is credible; the real package shows 10 references.
  - Condition (records only): the code-span escaping, non-text rendering, empty-value and test-gap findings (they also affect pre-existing sections) → **EKS-116** (backlog, not authorised).
- **Stopped at the Principal for acceptance.**

## 6. Risks
| Risk | Mitigation |
|---|---|
| A reader takes a listed test as proof that a rule is verified | D-3 note, "listed, not run" |
| Malformed package values break rendering | the existing `_entries` / `_view` helpers; T-4 |
| Scope creep into other JSON-only fields | Q-2; not done without a decision |

## 7. Open questions (Principal)
- **Q-1:** approve this plan?
- **Q-2:** the audit's RC-C also names `authoritative_sources` and `external_dependencies` as JSON-only. Render them too (a few more lines, same pattern), or keep this story to verification references? **Recommendation: keep to verification references** (as commissioned). Record the other two as a follow-up decision; their delivery value is less evidenced.
- **Q-3:** keep the D-3 "listed, not run" note? **Recommendation: yes.**

## Traceability
- Audit RC-C.
- DEC-1 §7.4 item 9 and its table.
- `adapters/briefing_output.py` (`render_markdown`).
- `domain/briefing.py:215, 365`.
- GB-5 plan l.288.
- `.claude/CLAUDE.md` (EKS-85, `--format markdown`).
