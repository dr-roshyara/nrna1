# Window C196 (S0706): second settlement verifier V2, corrections X-01a to X-13 (commission)

*2026-12-03. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force since 2026-12-03T11:46:11Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification** (L116–L120), its second paragraph: "The same text applies to a second verifier of a corrected edit; there is no third." Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. The corrections follow the Principal's correction instruction of 2026-12-03 (items 1–12, including the Principal's note (b)). Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify; the GE's mechanical scope check (`03-methodology/checks/check_c196_correction_scope.py`) passed before this commission. All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor, reviewer W1, the first verifier V1, whose stated fixes the corrections adopt, and the Principal, whose note (b) some rows apply), and not a reviewer of the scope being settled (reviewer W1). You are a fresh session, not V1, and have verified no other window. If any of these is not true, say so and stop. **Do not open V1's report** (`VERIFIER-REPORT-V1.md`): judge the corrected text against its sources and homes, not against V1's view. SETTLEMENT.md §9 and §10 state what was corrected and why; read them as the record of what was corrected, not as a view to follow. Disclose anything about this settlement's outcome that your starting context showed you.

## Scope: only these
SETTLEMENT.md **§10**, rows **X-01a to X-13**, including every lettered sub-row (for example X-07b to X-07d) and the three single fixes the section records. Rows of §2 and §3 are outside your scope except as the text a correction replaces. The status lines of §8.190, index row 205 and map line 364 still read "awaiting" by design and are **not** in your scope.

## Files you may open: only these
1. `06-theory/manuscript/review/C196-S0706/SETTLEMENT.md` (whole; you judge only §10's rows and the §1 and §3 cells they change), `CORRECTION-DIFF.txt`, `CHECK-REPORT-CORRECTIONS.md` and `WINDOW-NOTES.md`, all in the same folder.
2. **The corrected text:** `06-theory/manuscript/chapter_08/08.190-a-full-thread-counted-with-its-copies-decision-sufficiency-kept-from-knowledge-completeness-two-orders-on-knowledge-states-and-an-owners-decision-an-act.md` (whole); `06-theory/manuscript/chapter_08/08.00-index.md`, the rows beginning "| 8.190 |", "| 8.188 |" and "| 8.191 |"; `06-theory/THEORY-MAP.md`, the lines beginning "- **Window C196**" and "- **Window C194**"; `06-theory/manuscript/chapter_08/08.99-change-log.md`, the rows containing "C196" or "settlement C194".
3. **For K-4, K-5 and the change-log row of C194 (row 317):** `06-theory/manuscript/review/C194-S0685-S0691/SETTLEMENT.md`, **lines 1–12 only** (its head and status), to confirm C194's settled state; nothing else in that folder.
4. **Sources**, located only through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives): S0706, S0684, and S0693, S0696 or S0703 only where a §10 row cites their lines.
5. **Homes** the §10 rows cite, each by its own path, found through the chapter indexes by fixed-string search: §8.170, §8.187, §8.143, §8.142, §8.188, §8.189, §5.4 (`06-theory/manuscript/chapter_05/05.04-gap-operator.md`), §9.18 (`06-theory/manuscript/chapter_09/09.18-evidence-in-the-record.md`), and any other a row cites; `06-theory/CONCEPT-REGISTER.tsv` by fixed-string search for a CON-ID a row names.
6. For the W1-16 row: `CORPUS-ALLOWED.tsv`, `EXCLUDED-CORPUS.tsv` and `INCLUDED-CORPUS.tsv` (lane root), **by fixed-string search for an S-ID only**; open no source they list for W1-16.

Never: `VERIFIER-REPORT-V1.md`; `00-access/`; `02-FILES.jsonl`; `STEP1-INVENTORY-W1.md`, `REVIEW-REPORT-W1.md`, the C196 briefs; any other review folder or file (C195 and C197 included; C194 only as item 3 allows); C197's §8.191 beyond index row "| 8.191 |"; S0689, S0690, S0701, S0702, S0705, and any source listed in `EXCLUDED-CORPUS.tsv`; any corpus file not reached through `CORPUS-ALLOWED.tsv`; git history of any kind. **No globs, no recursive search, no directory listing** over corpus or book folders; every read and search names its file. A file you may not open, you may not search. Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each row of §10:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (terms or lines, what you found) whose limit you state. Read each source or home passage **whole**. Check that each correction is carried **everywhere** its row says (title, claim headers, body, .4, .6, index row, map line, change-log row, §1, §3, §4) and that no restatement still carries the replaced wording or drops a condition, modal, scope or qualifier the claim carries.
- **The rows applying the Principal's note (b):** judge whether each states accurately what the claim covers and does not cover, against S0706 and §8.189 C1, and whether "confidence 0" is presented as following from its premise and no further.
- **The consequences recorded beyond the letter of the instruction** (W1-16 now "Accepted", the head's "one in part", X-13's change-log note): judge each as you judge a correction.
- **K-4 and K-5, and row 317:** judge whether each states C194's settled state accurately, against C194's SETTLEMENT head, and states only what has already happened.
- You judge **fidelity, never the finding**, and never severity. There is no third verifier: for any row not faithful, say plainly what would make it faithful.

## Report
Begin "C196 V2 SETTLEMENT VERIFIER REPORT". Open with your starting context and whether you used any of it.
- **Rows table:** row · source or home read · judgement · phrase · counter-evidence search · reason.
- **Summary:** counts.
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V2.md` with its sha256.
