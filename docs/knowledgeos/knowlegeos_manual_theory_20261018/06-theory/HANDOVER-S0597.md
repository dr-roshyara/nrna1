# Handover to the next session (from S0597)

*2026-12-01, the Professor, at the end of the session that read S0571–S0596 (windows C157–C161) and settled all five windows. On the Principal's instruction: "Stop after C161 settles; do not open the consolidation." This file decides nothing; the decision record, Rulebook v1.4, the working instructions in force and the settlement records win where they differ.*

## 1. Where the book stands

- **Reading position:** S0596 (`close_source.py --position`: gate **25 of 25**, "DUE: the next full/skim source is refused"). S0584 is not on the allowed list and was skipped.
- **Settled windows:** C157 §8.151 (`203a47509`), C158 §8.152 (`d2e85c62b`), C159 §8.153 (`57574c9a6`), C160 §8.154 (`dcb8388bb`, step 2 against a second blind inventory), C161 §8.155 (`0865aad60`, two commissions). Last section: **§8.155**. No new concept in the span.
- **Due:** the consolidation **S0571–S0596**, not opened. Its scope comes from the five window settlements; the rotation row is chosen from `manuscript/BOOK-OUTLINE.md` (the fourth cycle would start with Ch. 0–1). L-3 (b): the sections written in the span (§8.151–§8.155) get a second, independent, blind reviewer on a different model.

## 2. Order of work (the Principal, 2026-12-01; K8)

Read the window's sources, draft the section and **commit the draft, then dispatch step 1**; step 2 after the inventory is saved; the next step-2 brief only after the current window settles (W9). C157–C161 dispatched step 1 before the draft commit (recorded in each WINDOW-NOTES); C160's inventory A arrived before the sources were read, so a second blind inventory B, unopened by the Professor, was used for its step 2.

## 3. Lessons from the span, for the consolidation's reviewers

- The recurrent defect was **restatement without the settled home**: the earlier-use search missed homes the book already held (§8.144 C1, §8.145 C3, §8.140 C1, §8.23/§1.16.1, Q6/§1.7, §9.13's grant period). Search by the concept's role in D, not only by the source's words.
- **Lineage overstatement**: "one working context", "not independent" written where the settled form is "not shown independent" (§8.06 C1, C3; §8.152 C2).
- **[Ded] items** that failed or were narrowed at review: continuity and scale type (§8.154 C2), "incomparable" measures (§8.151 C3), truth labels and the metric witness (§8.151 C2), "derived, not stored" (§8.155 C1).

## 4. Open carry items

`manuscript/review/CARRY-TO-S0571-S0595.md` (items 1–6) stands; the consolidation's range is S0571–S0596.

## 5. Pending with the Principal or the Governance Engineer

- Approval to open the consolidation S0571–S0596.
- *Decided after this handover was first written:* the qualifier check (D-4), option (a), the Principal, 2026-12-01 (K12). Part A is built (`tmp/tools/qualifier_check.py`; control QC in `window_checks.py`); run it at the consolidation over §8.151–§8.155 and the rotated chapters, and put Part B's reviewer step into every consolidation commission (it is already in the step-2 brief template). The C160 reviewer's hand-back about this message was sent to it by mistake and is ignored.
- Rulebook v1.5.

## 6. Files and rules

As `HANDOVER-S0571.md` §7 (never-open list; no git history; own paths only; neutral commit subjects ending "(no story applies)").
