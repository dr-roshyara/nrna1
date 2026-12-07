CONSOLIDATION S0755–S0786: REPORT G

**Reader G: term-usage concordance for T01–T10 (K6), run on the frozen copy only**

## Starting-context disclosure (D-T1)
- **Instruction files given to me:**
  - the user's global CLAUDE.md (Anthropic SDK notes);
  - the project CLAUDE.md (PublicDigit voting platform);
  - `.claude/CLAUDE.md` (engineering process, documentation and memory rules).
  - None of these was used, except where they agree with my fixed limits (read-only, no commits).
- **Repository state shown to me:** a git status snapshot (branch `election-flow-updated`, many modified and untracked files, among them the lane's `tmp/corpus-reading` TSVs). Not used.
- **Recent commit subjects shown:** five, the newest a29175777 "consolidation S0755-S0786 reviewer note access item completed"; one names "review copy and qualifier Part A". Not used. None carries an outcome. I did not open `QUALIFIER-PART-A.txt`, and my commission does not give it to me.
- **Other injected text:**
  - a commit-attribution reminder;
  - MCP server instructions (artifacts, Claude Data, Claude Docs, easel);
  - the system prompt defining my reviewer role and its fixed limits.
  - Only the role and its limits were used, throughout.

## Concordance (task 1–2; the copy's tool, `--out` to scratch; 620 lines for T01–T10, the figure at preparation)

| Term | Lines listed | Judged | Consistent / Ambiguous / Inconsistent / Qualified | False positives |
|---|---|---|---|---|
| T01 design candidate, not adopted | 54 | 54 | 52 / 2 / 0 / 0 | 0 |
| T02 no counterpart in D | 228 | 228 | 224 / 0 / 0 / 4 | 0 |
| T03 proposition / assertion | 23 | 23 | 17 / 0 / 0 / 0 | 6 |
| T04 definitions of knowledge | 41 | 41 | 40 / 0 / 0 / 0 | 1 |
| T05 inclusion of components | 18 | 18 | 16 / 0 / 2 / 0 | 0 |
| T06 truth assessment | 32 | 32 | 30 / 0 / 2 / 0 | 0 |
| T07 kinds of conflict; conflict kept for an act | 51 | 51 | 39 / 1 / 9 / 2 | 0 |
| T08 coherence / conflict-freedom | 83 | 83 | 27 / 1 / 0 / 37 | 18 |
| T09 preserved history; supersession | 70 | 70 | 62 / 1 / 7 / 0 | 0 |
| T10 knowledge state relative to a knower | 20 | 20 | 20 / 0 / 0 / 0 | 0 |

**Method.**
- Every listed line was judged; none was sampled.
- I read §8.202, §8.203 and §8.204 in full.
- I read every listed index, map and summary line of the span in full: index L214–219, map L373–378 and L603, summary L423–434.
- I read selected other lines whole where the snippet did not decide the case (file list below).
- The remaining lines were judged on the tool's snippet of about 180 characters, which in this book is usually the whole clause.

**False positives.**
- T03: "proposition identity" as a part of a contradiction (§8.99 L431, L449; §8.196 L22, L49, L54), and "assertion version" in a plain sense (§8.204 L33).
- T04: "K_j" inside a formula (§8.70 L65).
- T08, other senses of the word:
  - refinement coherence: index L165, §8.99 L244, §8.150 L1, 19, 24, 37, 42, 56, summary L300, map L324;
  - a probability coherence check: §8.151 L42, 63, 73;
  - CRDT: §9.16 L490;
  - "coherence findings" of a review: §2.8 L112;
  - register L192;
  - coherence theories of truth: map L505, RESEARCH-PURPOSE L68.

**Qualified uses.**
- T02: the carried "no counterpart in D" question named as such (§8.201 L29, 36, 85) and a statement of the book's practice (§8.105 L32).
- T07: a deontic "logical conflict" (§2.3 L32) and Ch. 2 TODO L24.
- T08: S0365's "coherence invariant" (§8.89, §8.91, §8.160, map L264), "artificial coherence" (§8.105 C4, map L279, summary L86, THEMES L27), and source quotations of "historical/constitutional coherence".

**T02 at every use.** Nowhere is "no counterpart in D" turned into an agreement or a divergence. Where it stands beside an agreement word (for example "agreed for counting content, with no counterpart within D"; "supersession agreed with §2.2, no counterpart in D yet"), the agreement attaches to another item or to a book home, and the absence is stated separately. §8.203 C4 does not use the phrase; C209's F12 stays open, as recorded.

## Inconsistent and ambiguous uses (findings)

| ID | file:line | Term | Correction / note text | Severity (reason) | Found under | Class | R3 lines |
|---|---|---|---|---|---|---|---|
| G-01 | §8.202 L1 (title), index L217, summary L432, map L376; ambiguous at .1 L13 | T07 | "logical, normative and decision conflict kept apart" → "logical, normative, emotional and decision conflict kept apart". The home C3 (L48) and its body list four, and the source confirms four: S0776 L958, L960, L962 (emotional), L964. §8.203 C1 ("S0776's reply's four") and §8.204 C5 rely on four. Note: *(consolidation S0755–S0786, G-01)* | normal: a restatement narrows its claim; no verdict changes. High considered (a list narrowed), not chosen: the claim itself is intact | concordance check; checklist "Restatements and copies" | other (a list member dropped from copies) | R3 "§8.202 C3", 12 claim lines: index L218; §8.203 L1, 29, 32, 39, 44; §8.204 L48, 55, 65, 69, 77; TODO L27. All unaffected (they cite C3's four kinds or its Support relation, or T8-16) |
| G-02 | §8.204 L1, L38 (C2 header), L41, L60 (C4 header), L64; index L219; map L378: "§8.203 C4's [Ded]". §8.204 L48 (C3 header), L50: "§8.202 C2's [Ded]" | T09, T05 | A result labelled "[Ded, from the file's own terms]" is cited as a bare "[Ded]". Write "§8.203 C4's [Ded, from the file's own terms]" and "§8.202 C2's [Ded, from the file's own terms]" | normal: the citing claims' verdicts ("in direction", "as … found") and scopes are unchanged. High considered, because the dropped reading generalises a result that holds only of one file's own terms; not chosen, because the home keeps it | concordance check; Part B, adapted (step 4) | missed home (cites the home but drops its qualification, which is outside the closed set); "other" also fits | R3 "§8.203 C4", 16 claim lines. **Corrected:** index L219; §8.204 L1, 38, 41, 60, 64; map L378. **Unaffected:** §8.99 L501 (record); §8.204 L28, L33 (premise carried); L34, 42, 43, 69, 76 (other content of C4); L94 (verdict named). R3 "§8.202 C2", 22 claim lines: §8.204 L48, L50 corrected; the rest unaffected |
| G-03 | §8.204 L69 (C5 header), L73: "§8.203 C1's [Ded, with an Int step]". §8.204 L1 (title), L94, index L219, summary L434, map L378: "§8.203 C1's [Ded]" / "its [Ded]" | T07 (T09 at L94, map) | Write "§8.203 C1's [Ded, from the file's own terms, with an Int step]". The copies also drop "with an Int step", which is in the closed set | normal: qualifiers missing at restatements of C5, whose header carries the Int step; C5's verdict is unchanged | concordance check; Part B, adapted | header and body: missed home; copies: dropped qualifier | R3 "§8.203 C1", 16 claim lines. **Corrected:** index L219; §8.204 L1, 69, 73, 94; map L378. **Unaffected:** §8.99 L501; §8.204 L23, 28, 30, 31, 32, 38, 44, 74, 77 (other content of C1). The 29 concept lines (CON-0219) are unaffected |
| G-04 | index L219, summary L434 | T07 | "A4's correction in direction with conflict kept for an act (§8.189 C4) [Int]" drops the stated reading of C5 (L69, L76). Write "A4's correction, on the reading that the earlier version is S0783's, in direction with conflict kept for an act (§8.189 C4) [Int]" | normal: a restatement of a claim that carries the reading | Part B, adapted | other (a stated reading outside the closed set) | R3 "§8.204 C5": 0 claim lines; section-only §8.99 L501, map L378, BOOK-OUTLINE L224, unaffected (none restates A4) |
| G-05 | §8.204 L69 (C5 header), L74 | T06 | "Current(A, t) ≠ True(A, t) in direction with Truth ≠ Truth Assessment (§8.202 C2)" uses a within-line record of S0775's distinction as the home, without "within the line" and without the settled home. Write "in direction with S0775's Truth ≠ Truth Assessment, within the line (§8.202 C2), and with truth recorded as assessments (§8.151 C1)", as §8.204 L34 and L51 already do | normal: the verdict "in direction" is unchanged; the home is added | concordance check; checklist "Existing homes" | missed home | R3 "§8.202 C2": L69, L74 corrected; the other 20 claim lines unaffected (they cite §8.151 C1 already, or other content) |
| G-06 (ambiguous) | §8.203 L29 (C1 header), L34 | T01 | "Comparison ≠ Challenge … agreed with the document" uses the book's verdict word for the reply's agreement with a design candidate. Write "the reply agreeing with the document (L703–707), a restatement within the line, a design candidate, not adopted (§8.202 C4)" | normal: wording; no verdict changes | concordance check; checklist "Standing" | other | R3 "§8.203 C1": index L218 and summary L433 (not lines from that list) do not carry "agreed" and are unaffected |
| G-07 | `C3-TERMS.tsv` rows T09, T16, T17 (3 fields, not 4) | T09 (T16, T17 are reader H's) | A tab is missing: the definition text is joined to the last regex alternative ("\bpreserved history\b§8.134 …"), which can never match, and the definition column is empty in the output. "preserved history" lines not otherwise matched were not listed. book_search finds: §8.144 L46, L63, L86; §8.161 L37; §8.171 L20, L33; §8.185 L58. I read the three §8.144 lines (consistent); the other four were not judged | normal: a record | concordance check | other (records) | none (record) |
| G-08 (ambiguous) | map L377 | T09 | "preserved history agreed in form, for identity and D's fields (§8.136 C1)" names C3's "never destroys epistemic history" with the title's "preserved history", which the home has *in direction* (C2). Write "'never destroys epistemic history' agreed in form, for identity and D's fields (§8.136 C1)" | normal: the qualifiers are carried; naming only | concordance check | other | R3 "§8.203 C3": 9 claim lines and 104 concept lines (CON-0156), all unaffected |

**Further ambiguous use, not raised as a finding.** §8.204 L1 (title): "Coherence ≠ True with "not truth" and well-typed objects with structural admissibility in form" can be read as "in form" for both, where C5 has "agreed" for the first. A weaker reading, not an overstatement.

**Reconstruction miss.** None found under my terms.

## Qualifier restatements (step 4)

| file:line | Claim restated | Inside / outside |
|---|---|---|
| §8.204 L28, L33; summary L434; index L219 (ℋ_t clause) | §8.203 C4 [Ded, from the file's own terms] | inside |
| §8.204 L1, L38, L41, L60, L64; index L219 (history-out clause); map L378 | §8.203 C4 [Ded, from the file's own terms] | **outside** (G-02) |
| §8.204 L48, L50 | §8.202 C2 [Ded, from the file's own terms] | **outside** (G-02) |
| index L217, summary L432, map L376, §8.202 L88 | §8.202 C2 inclusion of components [Ded, from the file's own terms] | inside |
| index L218, summary L433, map L377, §8.203 L87 | §8.203 C1 [Ded, from the file's own terms, with an Int step] | inside |
| §8.204 L69, L73 | same | **outside** for "from the file's own terms"; inside for the Int step (G-03) |
| §8.204 L1, L94, index L219, summary L434, map L378 | same | **outside** (G-03) |
| index L219, summary L434, map L378, §8.204 L108, L109 | §8.204 C3 ladder and K_J [Ded, from the file's own terms, with an Int step] | inside |
| index L218, summary L433, map L377 | §8.203 C1, C3 "for not deciding falsity only" | inside |
| index L218, summary L433, map L377 | §8.203 C3 "for the world half"; "for identity and D's fields" | inside (map L377 naming: G-08) |
| index L217, summary L432, map L376 | §8.202 C3 "for counting content, no counterpart within D" | inside |
| index L217, summary L432, map L376, §8.137 L110 | Proposition ≠ Assertion "in form" | inside |
| index L218, map L377 | §8.203 C4 Lord candidates "in part" | inside |
| index L219, summary L434, map L378 | §8.204 C2 "a restatement within the line" | inside |
| index L219, summary L434 | §8.204 C5 A4 "on the reading that the earlier version is S0783's" | **outside** (G-04) |

## Checklist (task 5), over every use of my terms
- **Homonym read as agreement or divergence:** none, apart from G-06, an agreement word used of a reply.
- **"No counterpart in D" turned into either:** none.
- **Inclusion of components read as one of items:** none; the bare [Ded] citations are G-02.
- **A definition of knowledge stated as the book's:** none. The knowledge atom, K_J and the S0785 definitions are rivals at every use.
- **A conflict closed with no act stated as agreed:** none.
- **A result without its premise:** G-02, G-03, G-04.
- **A design candidate stated as adopted:** none; G-06 is wording.

## Drift outside the list (one line each, not searched for)
- §8.204 L72: "Coherence(K | P, C, t, R) … in direction with S0784's knowledge state relative to a knower (C2)". §8.204 L89 says S0786's frame has "no knower among them", and the comparison is within the line, not named so. Ambiguous.
- Map L378: "knowledge change without the world in direction with §8.170 C1 and §8.181 C1 [Int]" drops "no counterpart in D", which index L219 and §8.204 C3 carry (copy; class other).
- §8.203 L35 ("has no counterpart, the book defining no knowledge") and §8.202 L12 ("there it has no counterpart") use short forms of T02 that the regex misses. They are consistent in sense; a search limit.
- Out of scope: §8.201 L29's role tag says "to the adviser's research candidates" where the section's other tags say design candidates. Not judged.

## Summary
1. The copy's tool ran on the copy and lists 620 lines for T01–T10, as at preparation. All were judged.
2. No inconsistent use of "no counterpart in D" (228 lines). The open point on §8.203 C4 (C209's F12) is untouched.
3. "Design candidate, not adopted" holds at every use. One ambiguous "agreed with the document" (G-06).
4. Main defect: results labelled "[Ded, from the file's own terms]" are cited as a bare "[Ded]" in §8.204 and in its index row and map line (G-02, G-03). The copies of §8.204 C5 also drop "with an Int step".
5. §8.202 C3's four kinds of conflict become three in its title, index row, summary and map line; the source shows four (G-01).
6. The reading behind A4's correction is dropped at index L219 and summary L434 (G-04).
7. §8.204 C5 takes a within-line record (§8.202 C2) as the home for Truth ≠ Truth Assessment, without §8.151 C1 (G-05).
8. C3-TERMS.tsv has a missing tab in T09, T16 and T17, so "preserved history" was not searched; seven lines were not listed (G-07).
9. All findings are normal. None changes a verdict; each changes a citation, a copy or a record.
10. What the evidence establishes: the strings and anchors above, read in the copy. What remains unproven: lines judged on snippets (outside §8.202–§8.204 and the span's index, map and summary lines) were not each read whole. The four unlisted "preserved history" lines (§8.161 L37; §8.171 L20, L33; §8.185 L58) were not judged.

**Process independence:** I am independent by process, not by person. I saw no other reviewer's report and no Part A output, and I wrote none of the text reviewed.

## Files opened (full paths)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/COMMISSION-G.md
- …/CONSOLIDATION-S0755-S0786/REVIEWER-NOTE.md
- …/CONSOLIDATION-S0755-S0786/SCOPE.md
- …/CONSOLIDATION-S0755-S0786/C3-TERMS.tsv
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md (whole)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7.md (headings; L151–270)
- Copy, `…/CONSOLIDATION-S0755-S0786/BOOK-UNDER-REVIEW/`:
  - tmp/tools/term_concordance.py (read);
  - 06-theory/manuscript/chapter_08/08.202-a-knowledge-atom-…-components.md (whole);
  - 08.203-proposition-equality-…-history.md (whole);
  - 08.204-knowledge-a-typed-model-…-conflict-freedom.md (whole);
  - 08.00-index.md L214–219;
  - SUMMARIES/08.SUMMARY.md L423–434;
  - THEORY-MAP.md L373–378, L603;
  - 08.141-… L121;
  - 08.166-… L44, L60;
  - 08.139-… L126;
  - 08.150-… L37;
  - 08.200-… L13, L78, L94;
  - 08.201-… L29, L36, L71, L83, L85, L107;
  - 08.160-… L39;
  - 08.91-… (fixed-string search for "**C1.": L33);
  - 08.39-… L30;
  - 08.144-… (fixed-string search "preserved history"; L46, L63, L86);
  - 08.161-… and 08.185-… (fixed-string search "preserved history"; the output was cut, so no content was seen).
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv (fixed-string search for S0776 and S0779)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/phase_measure_theory/20260826-172933_question-4-evidence-and-epistemic-state-transition.md (S0776) L955–966
- Scratch:
  - /tmp/claude-1891886374/s/367339677447/scratchpad/reader-G/c3-list.md
  - /tmp/claude-1891886374/s/367339677447/scratchpad/reader-G/r3.txt
  - /tmp/claude-1891886374/s/367339677447/scratchpad/reader-G/files.txt (written, not used)
- Nothing in REVIEWER-NOTE item 5 was reached: no working chapter files, no `00-access/`, no `02-FILES.jsonl`, no `EXCLUDED-CORPUS.tsv`, no git.

## Commands and searches run (all paths written out in full in each call)
1. `mkdir -p` on the scratch directory; `python3 -I <copy>/tmp/tools/term_concordance.py --help`.
2. `cat -A` and `awk -F'\t' '{print NR": "NF" fields"}'` on C3-TERMS.tsv.
3. `python3 -I <copy>/tmp/tools/term_concordance.py <C3-TERMS.tsv> --out <scratch>/c3-list.md`, then the same with `--count`.
4. `grep -n -F "## T"`, plus `sed -n` ranges of c3-list.md, piped through `sed` substitutions (regex, used only to shorten displayed names), `cut`, `paste` and `fold`.
5. **Deviation, disclosed:** `grep -o -F -e "chapter_08/08.141-" …` on c3-list.md, then `grep -o "chapter_08/08\.1[0-9][0-9]-[^:]*" c3-list.md | sort -u > files.txt` and a regex count `grep -o "chapter_0[0-9]/…" | wc -l`. These are regex searches of my own scratch tool output for filenames, not of any book or corpus folder; they matched 108 file names cited in the list. files.txt was not used further, and I switched to `grep -F` with `cut -d'`'`.
6. `grep -F -e …` on c3-list.md, piped through `cut`, to get the exact names of: 08.139, 08.141, 08.144, 08.147, 08.150, 08.166; the span files 08.199–08.204, 08.00, 08.99; 08.161, 08.171, 08.185; 08.160, 08.91; 08.39.
7. `sed -n` single lines on the copy files listed above; `awk 'NR==46||NR==63||NR==86{…}'` on 08.144; `grep -n -h -F "preserved history"` and `grep -n -F` on 08.144, 08.161 and 08.185; `grep -n -F "**C1."` on 08.91.
8. `python3 -I <copy>/tmp/tools/book_search.py --help`; `python3 -I <copy>/tmp/tools/book_search.py "preserved history" --max 60`.
9. `grep -F -e "S0776" -e "S0779"` on CORPUS-ALLOWED.tsv; `sed -n '955,966p'` on S0776 with `cat -n`.
10. `python3 -I <lane>/tmp/tools/inbound_citations.py --root <copy> --help`.
11. `python3 -I <lane>/tmp/tools/inbound_citations.py --root <copy> "§8.202 C3" "§8.203 C4" "§8.203 C1" "§8.204 C2" "§8.204 C5" "§8.202 C2"`, piped through `grep -v -F` and `cut`, into r3.txt; then `sed`, `cut`, `paste` and `fold` over r3.txt.
12. `python3 -I <lane>/tmp/tools/inbound_citations.py --root <copy> "§8.203 C3" "§8.203 C2"`, piped through `sed`, `cut`, `paste` and `fold`.
13. `wc -l` on REVIEWER-INSTRUCTIONS.md, RULEBOOK-v1.7.md, SCOPE.md and c3-list.md; `grep -n -F "## "` on RULEBOOK-v1.7.md.
14. Read-tool reads of the files listed above.

No other tools were run: no R1, no R2, no quote check, no mechanical_checks. My commission does not ask for them; it asks only for R3 on proposed corrections.
