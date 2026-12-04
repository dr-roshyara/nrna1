# Window C200 (S0721, S0723): second settlement verifier V2, corrections X-01 to X-28 (commission)

*2026-12-04. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force since 2026-12-03T11:46:11Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**, its second paragraph: "The same text applies to a second verifier of a corrected edit; there is no third." Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify. The GE's string check (`03-methodology/checks/check_c200_v1_corrections.py`, C1–C5, `2d844dd36`) passed before this commission. All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor, reviewer W1, and the first verifier V1, whose stated fixes most corrections adopt), and not a reviewer of the scope being settled (reviewer W1). You are a fresh session, not V1, and have verified no other window. If any of these is not true, say so and stop. **Do not open V1's report** (`VERIFIER-REPORT-V1.md`): judge the corrected text against its sources and homes, not against V1's view. SETTLEMENT.md §9 and §10 state what was corrected and why; read them as the record of what was corrected, not as a view to follow. Disclose anything about this settlement's outcome that your starting context showed you.

## Scope: only these
SETTLEMENT.md **§10**, rows **X-01 to X-28**, and the text each replaces or adds to (in §1, §2, §3, §4 and §7 where a row changes them). The status lines of §8.194, index row 209, map line 368, the change-log rows containing "C200", and SETTLEMENT's head are **not** in your scope. **Four rows carry the Professor's own wording, departing from or added to V1's;** judge them as any row and say plainly whether each is faithful:
- **X-23**, a propagation ("the four spans" in §3 row 2);
- **X-26**'s note "L103–109 (W1 gave L103–117; both supported)";
- **X-27**, the Professor's draft-time `grep` on `02-FILES.jsonl` added to §7: judge only whether §7 records it accurately against WINDOW-NOTES and STAGE-EVENTS, not whether it is permitted (that question is the Principal's);
- **X-28**, a historical annotation: judge only whether it records accurately which §2 rows it keeps.

## Files you may open: only these
1. `03-methodology/RULEBOOK-v1.6.md`, `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole) and `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7.
2. In `06-theory/manuscript/review/C200-S0721-S0723/`: `SETTLEMENT.md` (whole; you judge only §10's rows and the cells they change), `CORRECTION-DIFF.txt`, `CHECK-REPORT-CORRECTIONS.md`, `R3-CORRECTIONS.txt`, `R3-SETTLEMENT.txt`, `W10-DEPENDENCY.md`, `WINDOW-NOTES.md` and `STAGE-EVENTS.tsv`.
3. **The corrected text:** `06-theory/manuscript/chapter_08/08.194-the-absence-lens-read-in-order-its-branch-citations-checked-ten-non-collapses-mapped-and-a-decreasing-distance-not-convergence.md` (whole); `06-theory/manuscript/chapter_08/08.00-index.md`, the row beginning "| 8.194 |"; `06-theory/THEORY-MAP.md`, the line beginning "- **Window C200**"; `06-theory/manuscript/chapter_08/08.99-change-log.md`, the rows containing "C200"; `06-theory/manuscript/chapter_08/TODO.md`, row T8-12; `06-theory/manuscript/chapter_09/TODO.md`, row T9-15.
4. **For the R3 account only:** the lines `R3-CORRECTIONS.txt` lists, each by its own path. You may run `tmp/tools/inbound_citations.py "§8.194 C1" "§8.194 C2" "§8.194 C3"`, writing only to your session scratchpad, to confirm the account.
5. **Sources**, located only through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives): S0721 and S0723 (whole where a row bears on them); another source (for example S0709, S0710) only where a §10 row or a home cites its lines, and only if `CORPUS-ALLOWED.tsv` lists it.
6. **Homes** the §10 rows cite, each by its own path, found through the chapter indexes (`chapter_02/02.00-index.md`, `chapter_05/05.00-index.md`, `chapter_08/08.00-index.md`) by fixed-string search: at least §2.8.8, §5.4 (C3, C4 with its limits), §8.6 C2, §8.65 C4, §8.143 C1, §8.189 C1 and C4, §8.190 C2, §8.191 C3, §8.192 .4, §8.193 C3, CON-0082 and CON-0083 in `06-theory/CONCEPT-REGISTER.tsv`, and any other a row cites.

Never: `VERIFIER-REPORT-V1.md`; `00-access/`; `02-FILES.jsonl`; `STEP1-INVENTORY-W1.md`, `REVIEW-REPORT-W1.md`, `SETTLEMENT-DIFF.txt`, `CHECK-REPORT.md`, `COPY-LIST-STEP2.txt`, the C200 briefs and V1's commission; any other review folder or file (C199 included); S0689, S0690, S0701, S0702, S0705, S0714, S0717 and S0722; any source not on `CORPUS-ALLOWED.tsv`; git history of any kind. **No globs, no recursive search, no directory listing** over corpus or book folders; every read and search names its file. A file you may not open, you may not search. Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each row of §10:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (terms or lines, what you found) whose limit you state. Read each source or home passage **whole**.
- **Every restatement of each corrected claim:** check that each correction is carried everywhere its claim is restated (the title, the .1 plain-language items, claim headers and bodies, .2, .4, .5, .6, index row 209, map line 368, the change-log rows containing "C200", the W10 note, WINDOW-NOTES, SETTLEMENT §1, §2, §3, §4 and §7) and that no restatement still carries replaced wording or drops a condition, modal, quantifier, scope or qualifier the claim carries. Name every place that does not, with its exact fix.
- **Line references:** for every line number a §10 row adds or changes, check that the source line holds what the row says.
- You judge **fidelity, never the finding**, and never severity. There is no third verifier: for any row not faithful or faithful in part, give the **exact wording** that would make it faithful, so that it can be applied without a further round.

## Report
Begin "C200 V2 SETTLEMENT VERIFIER REPORT". Open with your starting context and whether you used any of it.
- **Rows table:** row · source or home read · judgement · phrase · counter-evidence search · reason / exact fix.
- **Restatements:** each place that does not carry its claim, with the exact fix.
- **Summary:** counts, stated as "Rows judged: n", "Faithful: n", "Faithful in part: n", "Not faithful: n".
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V2.md` with its sha256.
