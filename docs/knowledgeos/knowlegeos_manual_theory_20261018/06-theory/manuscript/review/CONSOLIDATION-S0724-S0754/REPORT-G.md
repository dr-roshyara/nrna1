CONSOLIDATION S0724–S0754: REPORT G

**Reviewer G, term-usage concordance (K6), terms T01–T09 of `C3-TERMS.tsv`, over the whole frozen copy.**

## 0. Starting context (D-T1)
- **Instruction files given to me:** the user's global CLAUDE.md (notes on the Anthropic SDK), the project CLAUDE.md files (PublicDigit platform overview, the engineering process, the Laravel rules, session and plan conventions), and the agent system prompt for the independent reviewer of the manual-theory lane. I used the agent system prompt for access and read-only limits. I did not use the CLAUDE.md files: their product and engineering rules do not apply to a read-only review.
- **Repository state shown:** a git status snapshot, branch `election-flow-updated`, with many modified and untracked files, and five recent commit subjects (access-record and frozen-copy entries for this consolidation, "2/9" in one subject). I did not use any of it. I ran no git command.
- **Other injected text:** the dispatch message (paths, scratch directory, access rules), which I used, and MCP server instructions (artifacts, docs, data), which I did not use.

## 1. Concordance generation (task 1)
- **Command:** the copy's own tool, `BOOK-UNDER-REVIEW/tmp/tools/term_concordance.py`. I read its code: its root is `parents[2]` of its own file, so it searches the copy. Output: `/tmp/claude-1891886374/s/898727496504/scratchpad/reader-G/c3-list.md`. It searched 332 files and listed 713 lines in total.
- **Counts on the copy:**

| Term | Lines |
|---|---|
| T01 | 38 |
| T02 | 45 |
| T03 | 39 |
| T04 | 117 |
| T05 | 28 |
| T06 | 13 |
| T07 | 23 |
| T08 | 10 |
| T09 | 11 |
| **T01–T09** | **324** |

- **Fact, against preparation:** the commission gives 308 lines for T01–T09 and SCOPE gives 689 in total, both counted on the working book. The copy gives 324 and 713. I did not open the working book, so the cause is not established.

## 2. Concordance table (every listed line judged; none sampled)

| Term | Listed | Judged | Consistent | Ambiguous | Inconsistent | Qualified | False positives |
|---|---|---|---|---|---|---|---|
| T01 Lord = Ω (lens) | 38 | 38 | 31 | 0 | 0 | 7 (8.193:26; 8.194:48, 50; 8.195:32, 34; 8.197:64; 08.99:380: each states "Lord" a homonym of §5.4's acting component) | 0 |
| T02 Ω's elements | 45 | 45 | 42 | 0 | 3 (8.195:47, 8.195:51, MAP:369) | 0 | 0 |
| T03 S*, K*(S) | 39 | 39 | 31 | 7 (8.196:49, 51; 8.197:1, 58; 08.00:212; MAP:371; SUM:419) | 1 (08.99:394) | 0 | 0 |
| T04 Knower/observer | 117 | 117 | 83 | 0 | 2 (8.197:47, 50) | 32 (older uses of "the knower" in other recorded senses, see below) | 0 |
| T05 I_N / I* | 28 | 28 | 11 | 5 (8.197:1, 58; 08.00:212; MAP:371; SUM:419) | 1 (08.99:394) | 5 (8.192:21, 48, 55; 08.99:364, 369: I*_t, S0715's "complete conceivable description", its sense stated) | 6 (01.14:482 "*i*"; 09.22:106 "**I**"; 8.195:25, 26, 27, 63, where "complete characterization" names S0729/S0730's S*_t, not I*) |
| T06 existential statement / named candidate | 13 | 13 | 12 | 0 | 0 | 0 | 1 (09.23:55 "named candidate dependences") |
| T07 relationship incompleteness / Zero-3 | 23 | 23 | 23 | 0 | 0 | 0 | 0 |
| T08 Gap_t | 10 | 10 | 10 | 0 | 0 | 0 | 0 |
| T09 design candidate, not adopted | 11 | 11 | 11 | 0 | 0 | 0 | 0 |

- **The 32 qualified T04 lines:** 08.36:89; 08.47:54; 08.49:1, 17, 25, 44, 46, 49, 95, 107; 08.50:30, 80; 08.51:21, 61, 62, 66, 89; 08.99:74, 75, 365, 380; 08.107:106; 08.109:54; 08.136:92; 08.192:23; 08.193:20, 26, 30, 33, 66; 08.00:65; MAP:224. Each uses "the knower" in its own section's sense: agency or provenance (Art 10), the epistemological knower, or S0715's witness. These are the senses the checklist records, and §8.196 C1 explicitly links the Knower to "Who knows?" (§8.49 C2; §8.51 C4).
- **T05 symbol collision:** §8.192's I*_t (a complete conceivable description of reality) and §8.197's I* (the complete characterization of the Knower's normative ideal) share one symbol. No section records the collision; see finding G-07.

## 3. Findings and inconsistent uses (tasks 2–5, 7, 8)

Severity follows A6. Where both grades seem to fit, I give the reason for each.

| ID | file:line | Term | What is wrong | Correction (note text) | Severity | Found under | Class | R3 lines (disposition) |
|---|---|---|---|---|---|---|---|---|
| G-01 | §8.195 L47 (C2 header) and L51 (*Subset and projection*) | T02 | "Ω ∖ K*, which under S0725's Ω is not empty (C1)" cites C1's [Ded, under the stated reading] without its reading of K* (premise (2)) or its condition (premise (3), "wherever a relevant dimension has two possible values"). L51's "Zero so placed can be empty at K*, where Ω ∖ K_t cannot" rests on it. | L47 and L51: "…which under S0725's Ω, on C1's reading of K* and where a relevant dimension has two possible values, is not empty (C1 [Ded, under the stated reading])". | Normal. Reason for high: the reading is dropped from claim C2's own sentence. Reason for normal (chosen): C1, the home, carries the reading, and C2's verdict, "a refinement within the line", does not change. | Concordance check T02; checklist, carried qualifiers ("under the stated reading" travels) | Dropped qualifier | R3 "§8.195 C2": §8.196 L1, L30, L40; §8.197 L33, L41; TODO L24: unaffected (they cite C2's Zero-3 reduction or subset/projection). Section-only rows unaffected. |
| G-02 | THEORY-MAP L369 | T02 | "K* ≠ Ω under S0725's Ω [Ded, under the stated reading]" drops the home's condition "wherever a relevant dimension has two possible values". Index L210 and summary L417 keep it. | "K* ≠ Ω under S0725's Ω wherever a relevant dimension has two possible values [Ded, under the stated reading]" | Normal (a restatement whose claim carries the condition) | Concordance check T02; checklist, restatements and copies | Other (a source condition outside the closed set) | R3 "§8.195 C1": 24 claim-level lines. §8.198 L30, L38 already carry the reading. The other lines (Lord = Ω, Ω's elements) are unaffected. MAP 369 is the target. |
| G-03 | §8.197 L47 (C2 header) and L50 (*Observer and Knower*) | T04 | "a restatement within the line of §8.196 C3's [Ded]" cites a bare [Ded]. The home is "[Ded, under the stated identification]". REVIEWER-NOTE item 11: a qualified [Ded] is never cited bare. Other copies (index L211, MAP L370, SUM L418) keep the qualifier. | "…of §8.196 C3's [Ded, under the stated identification]" (both lines) | Normal (a restatement whose claim carries the qualifier) | Concordance check T04; Part B adapted (task 4) | Dropped qualifier | R3 "§8.197 C2": §8.198 L30, L39, L43, L45, L46: unaffected (they cite C2's tension over Sañjaya's analogue and the layers). |
| G-04 | 08.99-change-log L394 (settlement C203, W1-01) | T03, T05 | The change-log row restates §8.197 C3 as "a normative reference incomplete in its dimensions". The home (L58) and every copy say "possibly incomplete". The modal is dropped (checklist: "possibly incomplete" not dropped again). | "within §8.188 C1 a normative reference possibly incomplete in its dimensions". If the row records W1-01's own wording before F-fixes, mark it as such. Not established: I may not open the settlement records. | Normal (a record) | Concordance check T03/T05; v1.7 §6.4 change-log rows | Other (a modal outside the closed set) | R3 "§8.197 C3": §8.198 L1, 30, 35, 36, 38, 39, 40, 52, 55, 62: unaffected. |
| G-05 | §8.196 L30 (C1) and L65 (C3), claim status lists | T04, T07, T08 | C1's header holds its own [Ded, under that reading] and [Ded, under the stated reading], and C3's its own [Ded, under the stated identification]. Both status lists read "(Src; Int, within D; …)" with no Ded. §8.195 C1–C3, §8.197 C1 and C4 and §8.198 C3 list theirs. §8.198 C1's citations are other homes' Ded, so its list is right. | C1: "(Src; Ded, under the stated readings; Int, within D; …)". C3: "(Src; Ded, under the stated identification; Int, within D; …)". | Normal (the inline labels stand at the results) | Concordance check T04 (reading claim headers) | Dropped qualifier (status label) | R3 "§8.196 C1" (13) and "§8.196 C3" (16): none cites the status list; unaffected. |
| G-06 | §8.196 L49 (C2 header) and L51; reconstruction L22 | T03 | S0734's ideal state "a property of the observed object" (S0734 L108–110, verified) is set *in direction* with S0730's S*. But S0734's own boxed S*_t is "ideal characterization of the observed state" (S0734 L1194, verified). By §8.195 C3's test, a characterization "is the kind of object K*(S) is" (reading (b)). The claim does not record that S0734 repeats the ambiguity §8.195 C3 found. §8.197 L61 then pairs I* *in form only* with "S0734's S*_t, an ideal characterization of the observed state (§8.196 C2)" as if it were S*. | Add to L51 and the C2 header: "…in direction with S0730's S* for 'a property of the observed object' (L110); its S*_t 'ideal characterization of the observed state' (L1194) is by §8.195 C3's test reading (b), K*(S), so S0734 carries the closing ambiguity §8.195 C3 records [Int]". | Normal (input to T8-12; no settled result rests on it). High would apply if the integration judges that "in direction" should become "in part" (a verdict change). | Concordance check T03; checklist, the ideal state and its knowledge / homonyms | Home misapplied or source narrowed (also "other"). Reconstruction miss: the source content is present in the reconstruction (L22) but narrowed in the claim to S*; locus "present but split or narrowed". | R3 "§8.196 C2" (20): §8.197 L61 **reassess** (the pairing of I* with S0734's S*_t); §8.197 L1, 33, 37, 39, 47, 50, 51, 53, 58, 60; §8.198 L1, 30, 52, 57, 59, 68; 08.00:212; 08.99:394; MAP:371: unaffected. |
| G-07 | §8.197 C3 (L58, L61) against §8.192 L21, L48, L55 | T05 | I* is introduced for the complete characterization of the Knower's normative ideal. §8.192 (S0715) already uses I*_t for "the complete conceivable description" of reality, closer to S*/K*(S). No collision is recorded, though the book records collisions elsewhere (R_t, U_t). This invites the confusion the checklist warns against (I* read as S* or K*(S)). | In §8.197 C3: "I* here is S0743's; §8.192 C3's I*_t, S0715's complete conceivable description of reality, is another object: a collision of symbols [Int]". | Normal | Concordance check T05; checklist, the ideal state and its knowledge | Other | R3 "§8.197 C3": as G-04; unaffected. |
| G-08 | §8.197 L1, L58; index L212; MAP L371; SUM L419 | T03, T05 | "kept from I*, …, within §8.188 C1 a normative reference possibly incomplete in its dimensions, in form only with the descriptive S*". The referent of "in form only" (I_N or I*) is grammatically open. The body (L61, L91) and the term list (T03) give it to I*. | "…kept from I*, …; I_N within §8.188 C1 a normative reference possibly incomplete in its dimensions; I* in form only with the descriptive S* (§8.195 C3)…" | Normal (wording; scope ambiguity only) | Concordance check T03/T05 | Other | R3 "§8.197 C3": unaffected (§8.198 L36 cites I_N only). |

**No perspective claim was found** in the listed lines.

## 4. Qualifier restatements (task 4)

| file:line | Claim restated | Inside / outside |
|---|---|---|
| 8.195:10 (.1 item 2) | §8.195 C1 K* ≠ Ω ("on that reading") | inside |
| 8.195:47, 8.195:51 | §8.195 C1 Ω ∖ K* not empty | **outside** (G-01) |
| 08.00:210; SUM:417 | §8.195 C1 K* ≠ Ω [Ded, under the stated reading] with condition | inside |
| MAP:369 | the same | **outside**, condition dropped (G-02) |
| 8.198:30, 8.198:38 | §8.194 C3 / §8.195 C1 "wherever K* ≠ Ω" | inside (both [Ded, under the stated reading]) |
| 08.00:210; MAP:369; SUM:417; 08.99:392 | §8.195 C3 closing "under reading (a) [Ded]" | inside |
| 8.195:12; 8.196:14, 40, 55, 59, 87, 101; 08.00:210, 211; MAP:369, 370; SUM:417, 418 | relationship incompleteness / Zero-3 "under that reading" | inside |
| 8.196:42, 81, 102; 08.00:211; MAP:370; SUM:418 | Gap_t componentwise [Ded, under the stated reading] | inside |
| 08.00:211; MAP:370; SUM:418 | §8.196 C3 [Ded, under the stated identification] | inside |
| 8.197:47, 8.197:50 | §8.196 C3 [Ded] | **outside** (G-03) |
| 8.195:66, 82, 105; 08.00:210; MAP:369; SUM:417; 8.196:71 | named candidate a hypothesis [Ded, under the stated reading] | inside |
| 8.197:1, 58, 61, 87, 91; 08.00:212; MAP:371; SUM:419 | I* "in form only" with S*; "possibly incomplete" | inside (referent ambiguous, G-08) |
| 08.99:394 | the same | **outside**, "possibly" dropped (G-04) |
| 8.197:1, 47, 52; 8.198:30, 39, 43, 46, 48; 08.00:212; MAP:371; SUM:419 | "a design candidate, not adopted" | inside |
| 08.00:208; MAP:367; SUM:408; 8.195:34 | §8.193 C1 lens "agreed in direction" | inside |

## 5. Checklist notes (task 5), beyond the findings above
- **Lord = Ω, a withdrawn rival:** never stated as held. Every T01 use after §8.195 states the withdrawal and the lens device standing; the reconstruction lines attribute Lord = Ω to the sources.
- **Homonyms "Lord" and "knower":** "Lord" is followed as recorded at every site. "knower" is used in its several senses; none is read as agreement across senses.
- **"Design candidate":** none stated as adopted. §8.198 L48 marks "a coherent architecture" as stated beyond its evidence.
- **Lineage:** none stated beyond the evidence on the listed lines; each says "one conversation, not shown independent".
- **T8-12:** no settled answer stated; it is always "input".

## 6. Drift outside the list (task 6; one line each)
- §8.197 L1, L25, L58, L62 use I_t for the Knower's ideal (S0743's Revision(I_t, U_t)). The same section cites §8.188 C2's inclusion "K ⊆ I_t" (L78), where I_t is ideal/complete information, and §8.188 C1's Compare(O_t, I_t, R_t) (L47, L52). The collision is not recorded.
- Out of scope (T11, reader H): THEORY-MAP L372 drops "the next knowledge still selected by the Sārathi", which index L213 and SUM L420 carry.

## 7. Summary (at most 15 lines)
1. I generated the concordance on the copy. T01–T09 give 324 lines, against 308 at preparation; the cause is not established.
2. All 324 lines were judged: 254 consistent, 12 ambiguous, 7 inconsistent, 44 qualified, 7 false positives.
3. There are eight findings, all normal: four qualifier drops (G-01, G-03, G-05, plus G-02 as a dropped condition), one dropped modal in a record (G-04), one homonym narrowed (G-06, S0734's S*_t), one unrecorded collision of the I* symbol (G-07), and one ambiguous referent (G-08).
4. Lord = Ω, the Knower against the observer, Gap_t, Zero-3, the named candidate and "design candidate, not adopted" are carried faithfully at every listed use.
5. The ideal-state family (S*, K*(S), I_N, I*) is where the drift sits: G-06, G-07, G-08 and the I_t drift line.
6. Verified: string-level facts and the S0734 lines 108–110 and 1194. Not established: whether G-04's row reproduces a pre-fix wording.

**Process independence:** independence is process independence, not personal. I worked from the commission's files and the frozen copy only, saw no other reader's report, and did not open QUALIFIER-PART-A.txt.

## 8. Limits
- I read §8.196–§8.198 through the listed lines and their contexts (whole lines for headers and the cited bodies), not every line of those sections.
- I opened no source other than S0734, at two line ranges.
- R2, R1, the quote check and the mechanical checks were not run: they are outside a concordance commission.
- The cause of the 308 → 324 difference is not examined.

## 9. Files opened, commands and searches
**Files opened:**
- Commission folder: COMMISSION-G.md, REVIEWER-NOTE.md, SCOPE.md, C3-TERMS.tsv.
- Methodology: 03-methodology/REVIEWER-INSTRUCTIONS.md (whole); 03-methodology/RULEBOOK-v1.7.md (headings by grep; lines 151–250 read).
- The copy's tools: BOOK-UNDER-REVIEW/tmp/tools/term_concordance.py (read); book_synonyms.tsv (`ls` only; the tool read it).
- Copy sections: §8.195 (read whole, in two parts). Hit lines and selected whole lines of §8.196, §8.197, §8.198 (awk/grep). 08.00-index.md L211–213; 08.99-change-log.md L394; THEORY-MAP.md L370, L372; SUMMARIES/08.SUMMARY.md L418, L420.
- Helper reads: through my helper script, every hit line in the 22 copy files the concordance listed (chapter_08 §8.36, 8.47, 8.49, 8.50, 8.51, 8.107, 8.109, 8.136, 8.192–8.198, 08.00-index, 08.99-change-log; chapter_01/01.14; chapter_09/09.22, 09.23; SUMMARIES/08.SUMMARY.md; THEORY-MAP.md).
- CORPUS-ALLOWED.tsv (grep for S0734); source S0734 `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-122435_remaining-undefined-things-in-the-model.md`, lines 100–112 and 1178–1212.
- A harness-saved output file of my own helper command.
- Scratch, written by me: c3-list.md, refs.txt, refs-other.txt, refs-old.txt, ctx.py, ctx197.txt, ctx198.txt, r3.txt.

**Commands:**
- `wc -l` (methodology files; the four span sections, named one by one); `mkdir` (scratch).
- `ls -l` of the copy's tool and synonyms; `term_concordance.py --help`, then the tool with `--out` and with `--count` (copy tool, copy root).
- grep/sed/awk/sort/uniq over c3-list.md to extract references.
- `python3 -I ctx.py` (scratch helper) on the copy for each section group.
- grep for "(Src;" status lists, "[Ded…]" labels, "I*_t", "I_t", "8.196 C3" and "collision of symbol" in named copy files.
- awk prints of named lines; grep and sed on the allowed list and S0734.
- `inbound_citations.py --root <copy>` (lane tool), once per claim: "§8.197 C2", "§8.195 C2", "§8.195 C1", "§8.197 C3", "§8.196 C1", "§8.196 C3", "§8.196 C2".

**Access deviations, disclosed:**
- One command began `cd /tmp &&`, with every path absolute after it.
- One command assigned shell variables (F, B) that were not used to build any path.
- One `for` loop body was a no-op.
- My helper script ctx.py built paths by joining the copy root to the file names the concordance listed. It opened only copy files the concordance had named. Without that it would not run, so I disclose it.
- The copy's concordance tool globs internally; it is the authorised tool.

No git command was run. I did not open 02-FILES.jsonl, anything in 00-access/, the working book, QUALIFIER-PART-A.txt, or any sealed, hold-out or quarantine file. I edited nothing in the repository.
