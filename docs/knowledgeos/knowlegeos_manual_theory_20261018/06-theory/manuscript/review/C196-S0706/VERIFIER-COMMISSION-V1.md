# Window C196 (S0706): settlement verifier V1, window settlement (commission)

*2026-12-03. Rulebook v1.6 §6.5 control 2 (`03-methodology/RULEBOOK-v1.6.md`, in force since 2026-12-03T11:46:11Z). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification** (L116–L120). Fixed form: `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` §7. Commissioned by the Governance Engineer, who confirms your access and evidence and does not verify. All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professor and reviewer W1), and not a reviewer of the scope being settled (reviewer W1, window C196). You are a fresh session and have verified no other window. If any of these is not true, say so and stop. Disclose any outcome of this settlement that your starting context showed you (for example a commit subject), and say whether you used it.

## Files you may open: only these
1. **The change record:** `06-theory/manuscript/review/C196-S0706/SETTLEMENT.md` (§1–§8), and `SETTLEMENT-DIFF.txt` in the same folder.
2. **For each change-record row (E-01a to E-28, the index edits I-1 to I-10, the map edits M-1 to M-6, N-1 to N-3, and K-1 to K-3), its source passage and its home claim, whole:**
   - the sources named in the change record's "Read" column, located **only** through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (open the path its row gives). Expected: S0706 and S0684; another source (for example S0685, S0688, S0691, S0693, S0703, S0711, S0721) only if a row cites its lines;
   - the book sections, concept-register rows (`06-theory/CONCEPT-REGISTER.tsv`, the CON-IDs named) and TODO rows named in that column, each by its own path; find a section's filename through the chapter's index (`06-theory/manuscript/chapter_08/08.00-index.md`, `chapter_05/05.00-index.md`, `chapter_09/09.00-index.md`) by fixed-string search;
   - the settled files as they now stand: `06-theory/manuscript/chapter_08/08.190-a-full-thread-counted-with-its-copies-decision-sufficiency-kept-from-knowledge-completeness-two-orders-on-knowledge-states-and-an-owners-decision-an-act.md` (whole); `06-theory/manuscript/chapter_08/08.00-index.md`, the rows beginning "| 8.190 |" and "| 8.188 |"; `06-theory/THEORY-MAP.md`, the lines beginning "- **Window C196**" and "- **Window C194**"; `06-theory/manuscript/chapter_08/08.99-change-log.md`, the rows containing "C196" or "settlement C194"; `06-theory/manuscript/chapter_08/08.188-*.md` (for K-1, located through the index), any `chapter_08/TODO.md` row the record names; and `WINDOW-NOTES.md`, `W10-DEPENDENCY.md` in the C196 folder.
3. **The non-edit dispositions:** SETTLEMENT.md §3 (including the two partial acceptances, W1-08 and W1-16), with `REVIEW-REPORT-W1.md` and `CHECK-REPORT-SETTLEMENT.md`, both in the C196 folder. For W1-16 you may search `CORPUS-ALLOWED.tsv`, `EXCLUDED-CORPUS.tsv` and `INCLUDED-CORPUS.tsv` (lane root) **by fixed-string search for an S-ID**; you may not open any source they list for W1-16.
4. **Every R3 location:** `R3-SETTLEMENT.txt` in the C196 folder (353 lines), and each file:line it lists, by its own path. Lines it lists in `chapter_08/08.191-*.md` or the map line "- **Window C197**" belong to window C197's uncommitted draft: read **only those lines**, to judge the disposition the record gives them; C197 itself is not under verification.

Never: `00-access/`; `02-FILES.jsonl`; any other review folder or any file in one (including C194, C195 and C197); `STEP1-INVENTORY-W1.md` or the C196 briefs; any corpus file not reached through `CORPUS-ALLOWED.tsv`, and in particular any source listed in `EXCLUDED-CORPUS.tsv`, and S0689, S0690, S0701, S0702, S0705 (on no access list); git history of any kind. **No globs, no recursive search, no directory listing** over corpus or book folders: every read and search names its file. **A file you may not open, you may not search.** Edit nothing. No corpus text to any outside service. Persons by role, never by name.

## Task
- **Each change-record row:** **faithful** / **faithful in part** / **not faithful**, quoting the phrase you read, with a counter-evidence search (the terms or lines you searched, what you found) whose limit you state. Does it represent the source or home accurately and keep its qualifications, scope, labels, conditions, modals and relationships? Read each passage **whole** (the paragraph or block, and every other passage of the same source the edit restates). Check also that each restatement of an edited claim (title, index row 205, map line 364, the change-log row, §1 of the record) carries the same wording, conditions, modals and qualifiers as the claim.
- **K-1 to K-3** (C194's status markers, corrected inside this settlement): judge whether each now states C194's settled state accurately, and states only what has already happened.
- **Each non-edit disposition of §3:** **supported** / **not supported**, with the phrase you read; for a partial acceptance, judge both the part accepted and the reason given for the part not accepted.
- **Each R3 location:** read, or disposed of with a reason; check the record's account of its dispositions.
- You judge **fidelity, never the finding**, and never severity. For any row not faithful, say plainly what would make it faithful.

## Report
Begin "C196 V1 SETTLEMENT VERIFIER REPORT". Open with your starting context and whether you used any of it.
- **Edits table:** row · source or home read · judgement · phrase · counter-evidence search · reason.
- **Dispositions table:** item · judgement · phrase · reason.
- **R3:** a line per location group, with its disposition.
- **Summary:** counts.
- End with **every file you opened and every search you ran**. Deliver it once, as text; the Governance Engineer saves it verbatim as `VERIFIER-REPORT-V1.md` with its sha256.
