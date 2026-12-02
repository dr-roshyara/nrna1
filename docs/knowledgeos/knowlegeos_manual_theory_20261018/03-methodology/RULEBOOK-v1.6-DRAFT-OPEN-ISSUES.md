# Rulebook v1.6 draft: unresolved questions, assumptions and drafting limitations

| Field | Value |
|---|---|
| Status | **For independent review, not for approval.** Written by the Governance Engineer with `RULEBOOK-v1.6-DRAFT.md` on the Principal's decision of 2026-12-02T20:35:44Z (drafting only). Nothing here is decided |
| Belongs to | `RULEBOOK-v1.6-DRAFT.md` · `RULEBOOK-v1.6-TRACEABILITY.tsv` (201 rows: all 174 v1.5 rows carried, 13 of them modified; 6 header rows; 18 new rule rows; 3 deferred rows) · `checks/check_rulebook_v16_draft.py` (V1–V26, written before the draft) |
| Labels | **[V]** checked in the records · **[I]** interpretation · **[U]** not established |

## 1. Unresolved questions (for the reviewers, then the Principal)

1. **Who checks a consolidation's settlement edits, and when (RQ-01, control 2).** For a window, the next window's step-2 reviewer checks them, as under X-2. For a consolidation, the draft says "a reviewer commissioned for it before the next consolidation's reviewers start" and marks it [open]. Until then the next span reads on text whose edits nobody else has verified, and a consolidation makes many edits (S0622–S0647: 54 findings). The alternative is the first window of the next span. [I]
2. **What counts as a settlement edit (RQ-01).** X-2 covered only edits that add or re-home a citation. The draft widens this to every change in what the book attributes to a source or home, and in a claim's wording, scope, qualifier, label or verdict. The workload is not known: RQ-11, which would measure it, is deferred. The reviewers should test this against refinement RQ-13 (no unnecessary administration). [U]
3. **X-1 and X-3 at activation.** v1.5 approved X-1 for two spans and X-3 for two consolidations; both runs may have ended by v1.6's first span. The draft keeps their text verbatim and neither continues nor stops them; that is the Principal's decision at activation. The X-3 classes are used by §10's coded measurements (RQ-09) and by X-4's and X-5's measures. [I]
4. **X-4 and X-5 leave their parameters to their approval lines:** sample size, selection rule, and the number of spans or consolidations they run. Reviewers may judge this too loose for "defined scope". [I] X-4 reports "missed relationships" because refinement RQ-03 requires it. This is a reporting category, not the relationship plant of deferred RQ-14; the reviewers should confirm that RQ-14 has not come in indirectly.
5. **"Acceptable performance" for the qualifier tool (RQ-10) has no threshold.** The draft leaves acceptance to the Principal, after a test with known drops. [U]
6. **Where the development agenda lives (RQ-04).** The draft keeps it in `BOOK-OUTLINE.md` (updated at every consolidation, already the home of "missing" entries) and records candidates in `TODO.md`, to avoid a new record. The carry list is the alternative home. [I]
7. **Reviewer duties belong in `REVIEWER-INSTRUCTIONS.md`.** The draft adds duties for reviewers: RQ-01 control 2, RQ-02's disposition by the integration review, RQ-10's targeted hand review, and X-4/X-5 when they run. Under v1.5's "one rulebook" line, the reviewer instructions say *how*. They are not changed now (execution instructions 8 and 10); the wording goes into synchronisation (register §3 item 7).

## 2. Assumptions

1. **The drafting brief's item 9** (`ASSESSMENT-EXPERT-LED-RESEARCH-DIRECTION-20261202.md` §6: the draft waits for the workload measurement, X-4 and R-INT-01) is superseded by the fast route (decision addenda 2026-12-02T20:26:58Z and 20:27:58Z). The draft is written without those results.
2. **The ten responsibilities** of "the Principal's text" (brief §6 item 6) were not found in the lane records. RQ-07 is therefore drafted from §1's list of perspectives and from brief §6 item 6. If that text exists, the role definition in §14 must be checked against it.
3. **X-4** is the name the register already uses for the source-led second reconstruction. **X-5** is a new name for the integration check.
4. **Editorial edits** (spelling, numbering, layout) are not settlement edits under RQ-01; the mechanical checks cover them.
5. The Professor can read `03-methodology/`. The draft's title and status line mark it as a DRAFT that is not in force, so it cannot be mistaken for the rulebook.

## 3. Drafting limitations

1. **[P5] tension.** v1.5 §0 [P5] says the method changes "one change at a time where it can be isolated". v1.6 brings nine binding changes and two experiments in at one boundary, so the measurements after activation cannot tell their effects apart. This follows from the fast route and is recorded, not resolved. [I]
2. **The evidence is thin for several requirements.** RQ-04, RQ-05, RQ-06, RQ-07 and RQ-13 are the Principal's directions, with no recorded failure case. RQ-02 rests on one plant. RQ-10 rests on two consolidations. Each matrix row carries its labels.
3. **RQ-09 is only partly drafted.** The duty is written (coder agreement beside every coded figure; boundary rules kept with the codes), but the boundary rules themselves are not, and the draft marks them [open]. Writing them needs the coding disagreements of `00-access/consolidations/S0597-S0621/GE-AUDIT-FINDINGS-ANALYSIS.md`; that is drafting work for the correction round, not a reason to drop the requirement.
4. **What the checks show.** `check_rulebook_v16_draft.py` tests presence and structure. It verifies that every v1.5 line is kept verbatim unless the matrix declares it changed (V5, V6). It does not test that the new text is consistent with the text kept, or that it is good method; that is the independent review's task.
5. **Stale lines are kept verbatim by design.** For example: §14's "`HANDOVER-S0597.md` … the current handover"; the header's Structure line, which describes v1.5 against v1.4; and §13's approval line for the v1.5 experiments. Correcting them is for the correction round or synchronisation, as the Principal decides.
6. **The matrix's 161 carried rows inherit the v1.5 matrix's basis,** which was not re-verified for v1.6.
7. **The draft text names no `00-access/` file.** The evidence is cited in the matrix only.

## 4. Proposed review commission (for the Principal's decision; nothing dispatched)

Per decision §6 and execution item 9: **stop and submit.** The Governance Engineer proposes the following and dispatches nothing without the Principal's approval.
- **Two independent reviewers**, blind to each other and to the Governance Engineer's reasoning, each told to **challenge** the draft rather than confirm it: one lane reviewer (method and governance) and one theory reviewer (research-method soundness).
- **Files they may open:**
  - the draft, the matrix and this report;
  - the register and the decision sheet;
  - `RULEBOOK-v1.5.md` and its matrix;
  - the decision record's addendum of 2026-12-02T20:35:44Z;
  - the drafting brief;
  - the `00-access/` evidence files named in the matrix, which the Governance Engineer names to them (v1.5 §7).
  - No book or corpus text.
- **What they test:**
  - does any v1.5 safeguard weaken;
  - is each of the five refinements met exactly;
  - are X-4 and X-5 bounded;
  - is any duty or record duplicated;
  - have RQ-11, RQ-12 or RQ-14 come in indirectly;
  - does new text contradict text kept;
  - questions 1–7 above.
- **What follows:**
  - findings with severity;
  - disagreements kept, not merged;
  - the Governance Engineer's correction report;
  - then the final decision package with copy-ready approval text (decision §6, items 2–5).
