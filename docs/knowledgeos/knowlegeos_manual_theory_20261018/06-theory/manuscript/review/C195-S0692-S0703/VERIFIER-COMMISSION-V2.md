# Window C195 (S0692, S0693, S0695, S0696, S0703): second settlement verifier V2, corrections X-01 to X-11 and S-1 to S-4 (commission)

*2026-12-03. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force since 2026-12-03T11:46:11Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification** (L116–L120), its second paragraph: "The same text applies to a second verifier of a corrected edit; there is no third." Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. Principal's instruction 2026-12-03T15:09:14Z: every corrected row, both further gaps and the final settled status line are in your scope. Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify; the GE's mechanical scope check (`03-methodology/checks/check_c195_correction_scope.py`) passed before this commission. All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor, reviewer W1, and the first verifier V1, whose stated fixes the corrections adopt), and not a reviewer of the scope being settled (reviewer W1). You are a fresh session, not V1, and have verified no other window. If any of these is not true, say so and stop. **Do not open V1's report** (`VERIFIER-REPORT-V1.md`): judge the corrected text against its sources and homes, not against V1's view. SETTLEMENT.md §9 and §10 state what V1 found; read them as the record of what was corrected, not as a view to follow. Disclose anything about this settlement's outcome that your starting context showed you.

## Scope: only these
SETTLEMENT.md **§10**, rows **X-01 to X-11** (including "X-07 (cont.)") and **S-1 to S-4**. Rows E-01a to N-4 are outside your scope except as the text a correction replaces.

## Files you may open: only these
1. `06-theory/manuscript/review/C195-S0692-S0703/SETTLEMENT.md` (whole; you judge only §10's rows; X-11 is in §1, row W1-12), `CORRECTION-DIFF.txt` and `CHECK-REPORT-CORRECTIONS.md` in the same folder.
2. **The corrected text:** `06-theory/manuscript/chapter_08/08.189-a-status-report-counted-with-its-copy-dimensions-that-change-without-the-world-a-coverage-percentage-that-needs-a-finite-relevant-set-and-conflict-kept-for-an-act.md` (whole); `06-theory/manuscript/chapter_08/08.00-index.md`, the row beginning "| 8.189 |"; `06-theory/THEORY-MAP.md`, the line beginning "- **Window C195**"; `06-theory/manuscript/chapter_08/08.99-change-log.md`, the row containing "settlement C195".
3. **Sources**, located only through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives): S0692, S0693, S0695, S0696, S0703, as the §10 rows cite them.
4. **Homes** the §10 rows cite, each by its own path, found through the chapter indexes by fixed-string search: §9.19 (`06-theory/manuscript/chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md`), §8.188, §8.170, §8.26, §8.87, §5.4 (`06-theory/manuscript/chapter_05/05.04-gap-operator.md`), and any other a row cites; `06-theory/CONCEPT-REGISTER.tsv` by fixed-string search for a CON-ID a row names.

Never: `VERIFIER-REPORT-V1.md`; `00-access/`; `02-FILES.jsonl`; `STEP1-INVENTORY-W1.md`, the C195 briefs; any other review folder (C194 and C196 included); C196's draft section §8.190, index row 8.190 and the map's "Window C196" line; S0689, S0690, S0701, S0702, S0705; any corpus file not reached through `CORPUS-ALLOWED.tsv`; git history of any kind. **No globs, no recursive search, no directory listing** over corpus or book folders; every read and search names its file. A file you may not open, you may not search. Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each of X-01 to X-11:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (terms or lines, what you found) whose limit you state. Read each source or home passage **whole**. Check that each correction is carried **everywhere** its row says (title, claim headers, body, index row, map line, change-log row, §1) and that no restatement still carries the replaced wording or drops a condition, modal or qualifier the claim carries.
- **S-1 to S-4 (the settled status lines):** judge whether each states the settlement's status accurately and consistently across the four places. They name V2's verification before it has happened, by the Principal's instruction; judge their wording, and say plainly if any would be false should your judgement on X-01 to X-11 not be all faithful.
- You judge **fidelity, never the finding**, and never severity. There is no third verifier: for any row not faithful, say plainly what would make it faithful.

## Report
Begin "C195 V2 SETTLEMENT VERIFIER REPORT". Open with your starting context and whether you used any of it.
- **Rows table:** row · source or home read · judgement · phrase · counter-evidence search · reason.
- **Summary:** counts.
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V2.md` with its sha256.
