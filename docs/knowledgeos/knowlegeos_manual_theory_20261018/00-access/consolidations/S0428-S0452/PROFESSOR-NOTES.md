# Consolidation S0428–S0452: the Professor's notes (Professor only)

*2026-11-28.*
- **The Principal's instruction (2026-11-28):** proceed now, with the carried inputs and the D-T1 clause in every brief; a consolidation of the kind the template's §1.2 item 4 names: commit scope and briefs with a neutral subject, stop and report; reviewers start only after the Governance Engineer has seen the briefs and prepared the copy.
- **For the Governance Engineer's copy:** commission E runs `tmp/tools/term_concordance.py` from the copy, which searches the tree its own file sits in; the copy therefore needs `tmp/tools/term_concordance.py` and `tmp/tools/book_synonyms.tsv` besides `book_search.py`. Commissions A–D and the integration run the lane's other tools with `--root <copy>`.
- **K9 (similarity) report:** `tmp/corpus-reading/SOURCE-SIMILARITY-REPORT-S0441-S0452.md` (kept outside the reviewers' folder, since it reports a comparison).
- **K5 report:** `K5-STAGE-TIMES.md` in this folder.
- **D-T2 (K1):** before the reviewers start, the Governance Engineer verifies that the repository state visible to them names no `00-access/` file and carries no lane signal. This folder's files are committed; the commit subject is neutral.
- **Inputs applied before the freeze** (commit `5fcabfecb`, and the THEORY-MAP counts and summary block 6 in the scope commit): B-05 re-grade of the Ch. 0–1 rows (4 → PROVISIONAL, 14 stay INVALID); C97 W-04 completed at §8.90.3 L77; D-4 convention in BOOK-OUTLINE §3; D-05 progress at §9.22.6 L161.
- **Dispatch (2026-11-28T09:43:47Z):** after the Governance Engineer's confirmation (note correction `43621ac11` in place; frozen copy unchanged against its manifest; D-T2 passed, `393b2ba53`), reviewers A–E dispatched in parallel, each with its own commission only (A, C, D, E on the default model; B on a different model, per the template). Each prompt named its commission, REVIEWER-NOTE, SCOPE (and for E, C3-TERMS), the frozen copy, the access limits and a separate scratch directory; nothing else was said.
- **Interruption (usage limit):** all five reviewers stopped early on the 5-hour usage limit (HTTP 429), before delivering. Their saved work was kept; each was resumed with a one-line message to continue its own commission under the same rules (2026-11-28T09:52:43Z). No new reviewer was started; no information beyond the commission was given.
- **Reports saved (2026-11-28T10:01:40Z):** REPORT-A–E with SHA256-REPORT-A–E.txt; integration dispatched next.
- **Integration report saved (2026-11-28T10:15:40Z);** the review stage is complete. Settlement awaits the Principal.

## Settlement applied (2026-11-28)

- The settlement was applied per the Principal's approval of `22a6ff380` (answers 1–7). The record is `06-theory/manuscript/review/CONSOLIDATION-S0428-S0452/SETTLEMENT.md`.
- **Stage-2 guard, checked in the working book before closing.**
  - A-06 §2.4 L26: no "§2.13(c)".
  - B-01 §3.6 L86: reads "unadopted".
  - E-04 §8.119 L34: the planted clause is absent.
  - All three: no change. Each line differs from the frozen copy only by the plant.
- **Checks (R3, mechanical), all on the working book:**
  - `mechanical_checks.py --files <49 changed files>`: 2 unresolved references, both on lines the settlement did not touch (01.99 L25 §1.13.1 C1; 09.00 L42 §1.14 C4). Duplicates: 0.
  - `mechanical_checks.py --reviews`: 121 window folders with a report.
  - `register_home_check.py`: 242 homes, **0 flags**.
  - `undefined_terms.py`: tier A 36. No new technical term was introduced by the settlement.
  - `inbound_citations.py` for CON-0037 and CON-0067: 6 concept citers each, all consistent with PROVISIONAL. §9.23.5, §9.23.6, §9.22.6 and §8.90.3: 0 claim citers.
  - Search for the re-graded concepts with an invalid mark (✗ or "· invalid") outside change logs: none.
  - Search for an unqualified "gap closes" about the evidence entry: none. The two hits are unrelated (§1.13 mint; §8.13).
- **Noted, not edited (outside the settlement's scope):** THEORY-MAP's "Chapters (2026-11-28)" line still reads 8 (§8.1–8.111) and 9 (§9.1–9.22). Owed at the next window's map update.
