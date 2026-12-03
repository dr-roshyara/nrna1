# S0651 coding test: commission (draft for the Principal)

| Field | Value |
|---|---|
| Status | **Draft; the test is not authorised.** Prepared by the Governance Engineer under the Principal's parallel readiness commission 2026-12-03T09:51:24Z, package A, with the GE's amendments (the item list drawn only after the settlement is committed; empty sheets until then; change logs granted by name). **Do not start the coding test**: it runs only on the Principal's explicit authorisation, after the S0651–S0684 settlement is committed |
| Governing decisions | 2026-12-02T22:19:11Z §2 (two separately commissioned coders, blind; initial agreement, reconciliation and unresolved differences reported apart; severity coded with A6; rules settled before the set is coded; v1.6 not approved before this test is reported) · 2026-12-02T23:01:39Z (the test tests the third-round rules) · 2026-12-02T23:07:18Z, Decision 1 §3 (untestable fields; S/O only with records the Principal grants; limits) · 2026-12-03T08:04:21Z item 4 (baseline unchanged; known defects disclosed, not attributed to the coders) · 2026-12-03T09:34:38Z (the integration's E/E2 codes unavailable) · 2026-12-03T09:39:13Z item 2 (the change-log grant is for this test only). Where this draft differs from them, they win |
| Labels | [V] checked in the records · [I] the GE's interpretation · **Recommendation** the GE's · **Principal decides** reserved |

## 1. The tested text

- `RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md`, sha256 `0fefdbe9fa7c360dd8b6fc3277383a5f13ac66c6c24dad00401b4b5294a57819`, and `RULEBOOK-v1.6-S0651-TEST-BASELINE-AMENDMENTS.md`, sha256 `ff1e3d6f4864c3664159e66ce05f6c8f367c60776ed7a5207df87ccf63e5c469` [V]: the third-round text, frozen. The coders code by its §10 and by A6 of its amendments, with the severity definitions of `REVIEWER-INSTRUCTIONS.md`.
- **The fifth-round draft does not replace the frozen baseline.** The later rounds' §10 revisions are untested; any test of them needs a separate decision.

## 2. Known defects of the tested text (disclosed; their effects are not attributed to the coders)

| Defect | What it is in the baseline | Expected effect on the test [I] |
|---|---|---|
| V3-2 | the reconstruction-miss locus "in the claims, missing from the reconstruction" pairs with no class; "missing from the reconstruction" does not say whether it means "missing from both" | locus codes may differ for the same item; locus agreement is reported but read with this defect |
| V3-8 | reconciliation: who runs it, what each coder sees, who commissions the second coder and which figure is the headline are unstated | this commission fixes the procedure (§6), and says so; the result tests the procedure as fixed here, not the baseline's text |
| V4-3 | as it applies: content present but split or forced into a narrowing home fits no baseline locus | items coded *argument fragmented* or *home misapplied or source narrowed* may get no locus or different loci |
| V4-4 | as it applies: the headline agreement figure and who computes agreement are not named in the baseline (the one-sided reconciliation of the later text is **not** in the baseline) | this commission names them (§5, §6) |

Problems of classification or agreement that these defects plausibly cause are reported as **known-defect effects**, **not attributed to the coders**.

## 3. Population and items

- **Population:** every **confirmed finding** of the settled consolidation S0651–S0684, by the reviewers' own IDs (the settlement's `TRACEABILITY.tsv`), merged pairs counted once. A finding rejected at the settlement is not in the population. The item list is drawn **after the settlement is committed** and recorded, with its sha256, before any coder starts.
- **Excluded** under the planted-gap protocol (protocol (a), the Principal 2026-12-02T23:18:03Z, `00-access/ACCESS-RECORD.md`; item 5; `PLANTED-GAP-RESULT.md` validity note 5): A-03; B-05 = H-01; reviewer E's coverage row on S0674 item 7. Each exclusion is reported with the results.
- **Size:** all items, or a **random sample** drawn with a stated **seed**, never a hand-picked set (baseline §10). About 150 findings are expected [I, from the proposal's 156 less rejections and exclusions]. **Recommendation:** all items (Q-A1).

## 4. Fields

| Field (baseline §10) | Codes | Tested here? |
|---|---|---|
| **class** | one | yes |
| **reconstruction-miss class** with its locus | one (for a confirmed reconstruction miss only) | yes; the locus as a column, read with V3-2 and V4-3 |
| **location** | one | yes |
| **consequence** (what settling the finding changed) | one | yes; it needs the settlement's change record for each item, so the coders receive the settlement row of each item, with codes stripped |
| **responsibility** | one | **D, R and P** yes. **S and O** are untestable unless the Principal grants named change-log records (§7) |
| **aspects** | several | yes, per value |
| **severity**, with **A6** | one | yes; A6 is tested for the first time here, without changing the critical grade or F1–F4 |
| **detected by**, **Part B**, **first detector** | several | **untestable on this dataset**: the findings were raised under v1.5, which records no detecting duty. They are reported as untestable, not as agreement, and not as evidence that v1.6's detection duties were performed |

## 5. Coders and agreement

- **Two separately commissioned coders**, C1 and C2, each in a **fresh context**, each **blind** to the other's codes; **never the Governance Engineer, the Professor or the integration reviewer**, and no reviewer of this consolidation. The GE commissions both and confirms their access.
- *Conflict noted [I]:* the baseline makes the integration review the first coder. The decisions (2026-12-02T22:19:11Z §2; Decision 1 §3) require two separately commissioned coders, and the integration ran under v1.5 without coding most of these fields. **Recommendation:** two commissioned coders, as the decisions say; the integration's own codes (severity, its checklist class, its X-3 class) are reported only as a **reference** beside them, with the E/E2 rows of proposal §6.3 **unavailable** (decision 2026-12-03T09:34:38Z) (Q-A2).
- **Inputs to each coder:** the frozen baseline §10 and A6; the severity definitions; and, per item, the finding text, its site and evidence, and its settlement row, with every recorded code removed (severity, class tags, X-3 tags, the integration's verdict wording).
- **Agreement**, computed **before** reconciliation, per field: **raw agreement** with counts (agreed of coded), the category spread and the sample design; **Cohen's kappa** for a one-code field only where **at least 20** items are coded and at least two of its values occur; for aspects, agreement and kappa **per value** (present or absent). The **headline agreement figure is initial agreement**. The GE computes it mechanically from the two coders' tables and changes no code.

## 6. Reconciliation

- There is **one reconciliation round**, commissioned by the GE after agreement is computed. Each coder sees, for its own disagreements only, the other coder's code and that coder's recorded reason, and may change its own code once, with its reason. Both coders may change (the baseline's symmetric form).
- **Reasons:** each coder records a reason for each code. [I] The baseline asks for reasons only for disagreements; recording them for every code is a procedure of this test, needed so that reasons exist at reconciliation (Q-A3).
- A code both then give is the reconciled code. A disagreement that remains is **unresolved**: **no one decides** it for the coders; it is counted apart, and every figure using that field gives the count of unresolved items and the figure under each coder's code.

## 7. Change logs (S and O)

S and O can be coded only from the change logs and settlement records that show a defect's origin. **Recommendation:** the Principal grants, **by name**, once the item list exists: the change logs of the chapters in scope (`chapter_06/06.99`, `chapter_08/08.99`) and the `SETTLEMENT.md` of windows C186–C193 and of each earlier settlement whose edits touched an item's site (listed with the item list). Until a grant, S and O are **untestable**, and responsibility is tested on D, R and P only (Q-A4).

## 8. Outputs (each reported separately)

1. **Initial coder agreement**, per field, with counts.
2. **Disagreements by field**, with the items.
3. **Reasons supplied or missing**, per coder.
4. **Reconciled codes**.
5. **Unresolved differences**, with the figure under each coder's code.
6. **Known-defect effects** (§2).
7. **Unavailable fields** and untestable fields (§4), and the excluded and unavailable items (§3, §5).
8. **Limitations** (§9).

Evidence: each coder's table and report saved verbatim with sha256; the item list and the stripped texts with sha256; the agreement computation as a script with its output.

## 9. Limitations

- Both coders are in **one model family** with every earlier reviewer; independence is in process, not in model judgement.
- The findings were raised under v1.5 by reviewers working to v1.5's duties.
- A result is **not proof** of completeness and not causal evidence that v1.6 improves the method.
- Sufficiency is not set here: whether a field's agreement is sufficient is what **the Principal judges** from the results (baseline §10). No acceptance threshold is proposed.

## 10. Decisions reserved to the Principal

| Q | Question | Recommendation |
|---|---|---|
| Q-A1 | All items or a random sample (with its size and seed)? | All items |
| Q-A2 | Two commissioned coders (the decisions), with the integration's codes as reference only, or the baseline's integration-as-first-coder for the fields it coded? | Two commissioned coders |
| Q-A3 | A reason for every code, as a procedure of this test? | Yes |
| Q-A4 | The named change-log records for S and O, granted after the item list exists? | Grant them by name then; otherwise S and O untestable |
| Q-A5 | The coders' models: both the same model, or one on each of the two models used in the reviews? | One on each, as at the paired reviews; the model-family limit stays |
| Q-A6 | Authorise the test, after the settlement is committed and Q-A1 to Q-A5 are decided? | Yours |
