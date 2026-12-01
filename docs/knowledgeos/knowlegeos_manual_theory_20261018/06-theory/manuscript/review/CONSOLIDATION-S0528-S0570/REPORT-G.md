CONSOLIDATION S0528–S0570: REPORT G

**Starting-context disclosure (D-T1).** Before this task I was shown: my agent definition (the independent-reviewer role, read-only rules); a user-level CLAUDE.md (notes on the Anthropic SDK and model IDs); the project CLAUDE.md and .claude/CLAUDE.md (PublicDigit product, the EP-01 process, the methodology freeze, session-log rules); a git status snapshot of branch `election-flow-updated` with modified and untracked files (it names some lane files, among them `.../knowlegeos_manual_theory_20261018/tmp/corpus-reading/START-TIMES.tsv` and an untracked `knowledgeos_theory_extraction_chatgpt_2026…` entry); five recent commit subjects (EKS-119, PBDIGIT-433, a KnowledgeOS access-record entry); a commit-attribution reminder; and MCP server instructions (claude.ai Data, Docs, Meetings, easel). **None was used for content.** I used only the agent definition's access limits. I opened none of the files named in the git status, made no commits and wrote no files to the repository.

## 1. Concordance (task 1–3)
The copy holds the tool (`BOOK-UNDER-REVIEW/tmp/tools/term_concordance.py`). I ran it from the copy: 284 files searched, **706 lines listed** (the same count as at preparation). I judged every line in context, reading each match with ±150 characters, and more where needed.

| Term | Lines | Consistent | Ambiguous | Inconsistent | Qualified | False positives |
|---|---|---|---|---|---|---|
| T01 entitlement (S0562) | 32 | 15 | 3 | 0 | 14 | 0 |
| T02 reliance | 99 | 89 | 2 | 1 | 2 | 5 |
| T03 retraction | 67 | 34 | 0 | 1 | 30 | 2 |
| T04 reconstructible snapshot | 68 | 13 | 0 | 0 | 49 | 6 |
| T05 substrate | 47 | 28 | 0 | 0 | 18 | 1 |
| T06 polar assessment | 7 | 7 | 0 | 0 | 0 | 0 |
| T07 kinds of unknown | 19 | 19 | 0 | 0 | 0 | 0 |
| T08 typed absence | 42 | 36 | 0 | 4 | 2 | 0 |
| T09 finite representation / implicit belief | 10 | 7 | 0 | 0 | 3 | 0 |
| T10 capacity | 114 | 41 | 0 | 0 | 43 | 30 |
| T11 status ladder | 50 | 18 | 0 | 4 | 5 | 23 |
| T12 measure | 151 | 14 | 8 | 0 | 17 | 112 |
| **Total** | **706** | **321** | **13** | **10** | **183** | **179** |

**How I marked:**
- **Qualified:** the line states its own sense, coherently. This covers source quotations attributed to their source, recorded homonyms, the book's own G2 sense of "entitlement" (authorized(x)), and the "dated snapshot", batching and §8.15 C5 senses of "snapshot".
- **False positive:**
  - another word sense: the verb "to measure"; the plain noun "measure" meaning a metric; "in a recording capacity" meaning a role; "the ladder" for other ladders (the realisation ladder, the modal ladder, S0467's inference ladder);
  - file paths;
  - the generic "reliance on" meaning dependence.
- **Line lists per mark:** every line in each non-consistent class is in the appendix. The full tool output is at `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons570-G/c3-list.md`, and the per-line marks are at `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons570-G/marks.txt`.

**Homonyms (task 3).** These uses follow their section's recorded homonym sense:
- "projection" at §8.150 C1, §8.148 C3 and §8.144;
- the withdrawal homonym at §8.88 C5;
- "capacity" at §8.145;
- "entitlement" at §8.147 C2;
- "authoritative" at §8.146 C3.

Two homonyms are **not recorded** and cause the ambiguous lines: entitlement (G2) and measure (general). See corrections C5 and C6.

## 2. Corrections (with R3)

| # | file:line (copy) | Term | Correction | Note text | R3 (inbound) |
|---|---|---|---|---|---|
| C1 (high) | `chapter_10/10.05-published-language.md:291` | reliance | "withdrawals of reliance, which refute the evidence" → "withdrawals of reliance, which leave the evidence recorded and assert no falsity" | *(R3, consolidation S0528–S0570, G: a withdrawal keeps the entry and its truth and stops reliance for one purpose (§9.18 L112, L121); it is not a refutation (§8.148 C3; §8.148.6))* | The phrase occurs only here (book_search). The tool finds no citation of the line. T9-16's wording at §9.18 L288–291 and TODO L26 is correct. |
| C2 (normal) | `chapter_09/09.08-is-history-a-primitive.md:79` | retraction | "such as a revocation or a retraction" → "such as a revocation or an annulment" | *(R3, consolidation S0528–S0570, G: a claim's retraction has no kind in D (§8.102 C2; §8.148 C3); standing changes by revocation and annulment (§9.13))* | The phrase occurs only here; R3 on "§9.8.5" and "§9.8 M1": 0 hits. |
| C3 (normal) | `08.145…:104` (C3 head), `:112`; `08.00-index.md:160`; `SUMMARIES/08.SUMMARY.md:275` | status ladder | "a status ladder by recorded acts, agreed with A1" → "…agreed with A1 in part (no grant named; §8.146 C1)" | *(R3, consolidation S0528–S0570, G: S0553 L17–18 names no grant or authorised actor, as §8.146 C1 found for the same rule in S0554–S0558; A1 needs an act under a covering grant (§9.10 Q1, Q3))* | Checked against S0553 L13–19 and S0554 L17–23: the rule is word for word the same and names no actor. R3 "§8.145 C3": claim citation §8.146 L37 (consistent once the note is added); the other 8 claim citations concern capacity and are unaffected. |
| C4 (normal) | `08.146…:1`, `:47`, `:50`; `SUMMARIES/08.SUMMARY.md:279` | typed absence | "in form with typed absence" → "in direction with typed absence, with a gap" | *(R3, consolidation S0528–S0570, G: typed absence is the reasons vocabulary for Q1's F, which concerns acts (§8.40 C1); an empty folder's reasons concern a location's content. The same strength as §8.148 C1 (L37) and the qualification at §8.47 L68)* | R3 "§8.146 C3": claim 0; section-only 08.99 L235, L237; §8.147 L3; THEORY-MAP L320 (none restates "in form"). |
| C5 (normal; note) | `08.147…` C2 (L46) | entitlement | Add that the book itself uses "entitlement" for G2 | *(R3, consolidation S0528–S0570, G: the book itself names G2 "entitlement of the named actor", authorized(x) (§9.15 L64, L90–92; §9.8 L45; §10.5 L191); S0562's entitlement is a homonym of that use. Where unclear, write "entitlement (G2)")* | It would qualify the 3 ambiguous lines: 08.80:25, 08.85:22, 09.00:25. R3 "§8.147 C2": claim §8.148 L38; section-only 11 (none conflicts). |
| C6 (normal; note) | `08.150…` C1 (after L39) | measure | Add a homonym line | *(R3, consolidation S0528–S0570, G: "measure" has two senses here: S0569's countably additive set function, the sense in which g1 is not a measure; and the book's general "a regime's measures", any quantity computed outside D (§8.126 C1; §8.136 C3). Distances, confidence and stability at L41, L42, L44, L61, L62 and §8.149 L41, L48, L54 are measures in the second sense only)* | R3 "§8.150 C1": claim 0; section-only 08.99 L242, L244; THEORY-MAP L324; BOOK-OUTLINE L217. |
| C7 (normal; note) | `08.145…:51` (homonym "capacity") | capacity | Add two senses | *…against §9.15 L7's "capacity and absence of duress" (an actor's legal capacity, a legitimacy assumption outside D; §9.15 L102, L159, L184) and the estate's "recording capacity" (a role, read as a declared recorder, §8.77 C4; §9.15 R4)* | R3 "§8.145 C3": 9 claim and 10 section-only lines, none contradicted. "§9.15 L7" has no claim-form citation; book_search finds CON-0193 and §9.15 L102 and L159. |

## 3. Drift outside the list (task 4; noted while reading, not searched)
| file:line | Term | Why |
|---|---|---|
| `chapter_10/10.99-change-log.md:23` against `10.05:291` | not attested / contested | The change log records the renames "not attested → not evidenced" and "contested → disputed" (2026-10-31). The class vocabulary at 10.05 L291 still uses "not attested" and "contested". Either the renames were reverted or the log row is stale; I did not check which. |
| `08.145…:112` | (citation) | "S0553 L17" for a sentence that runs over S0553 L17–18 (precision only). |
| `08.00-index.md:162`, `:163` | (filenames) | The kept filenames carry readings that were restated at review ("entitlement-split-into-acts-and-evidence"; "derived-conclusions-retracted"). The rule keeps filenames, so this is not a finding; it is a reader hazard. |

## 4. Coverage
I judged every listed line: 706 of 706 (T01 32/32, T02 99/99, T03 67/67, T04 68/68, T05 47/47, T06 7/7, T07 19/19, T08 42/42, T09 10/10, T10 114/114, T11 50/50, T12 151/151). The context window was ±150 characters, with full reads where needed (§8.145–§8.150 read whole; §8.40 C1–C2 and §9.18.4 read). The concordance is lexical: a use of a concept in other words is not found.

## 5. Summary (≤15 lines)
1. Verified: 706 lines, 10 inconsistent in 4 terms, 13 ambiguous in 3 terms, 179 false positives.
2. Highest: §10.5 L291 says withdrawals of reliance "refute the evidence". This contradicts §9.18.4 and §8.148 C3's "What does not hold" (C1).
3. Status ladder: §8.145 C3 says "agreed with A1" without qualification; §8.146 C1 later found the same rule names no grant, so "in part". The source confirms §8.146 (C3).
4. Typed absence: §8.146 C3 claims "in form" where §8.148 C1 and §8.47 set "in direction, with a gap" for content-side typings (C4).
5. §9.8.5 M1 treats "retraction" as a standing change; D has no such kind (C2).
6. Two homonyms are unrecorded: "entitlement" (the book's own G2 sense) and "measure" (S0569's technical sense against the book's general use). Notes C5 and C6.
7. "Capacity" has two senses missing from §8.145's homonym list: L7's legal capacity and the "recording capacity" role (C7).
8. Interpretation: the forms for T04, T10, T11 and T12 are too broad (FP 6, 30, 23 and 112). A narrower form would cut the next run's load.
9. Unproven: whether the 10.99 L23 renames were reverted on purpose.
- Process independence: process independence only. I saw no other reviewer's report and used no output of the other commissions.

## 6. Limits
- I ran only the tasks of commission G: the concordance, R3 and book_search.
- I did not run R1, R2, the quote check or mechanical_checks; they belong to the section reviewers.
- Ch. 10 corrections C1 also fall within reviewers A and B's scope; I did not coordinate with them.
- The definitions were judged as the copy states them. I made no verdict on concepts.

## Appendix: non-consistent lines (copy, 06-theory/manuscript/…)
- **T01 ambiguous:** 08.80:25; 08.85:22; 09.00:25. **Qualified:** 08.84:83; 08.85:42, 91; 08.100:38; 08.107:19, 27; 08.148:21; 09.08:45; 09.15:64, 90, 92, 140; 10.05:191; REGISTER:194.
- **T02:**
  - inconsistent: 10.05:291;
  - ambiguous: 10.99:23; MAP:497;
  - FP: 08.01:19, 08.11:63, 08.21:84, 08.40:127, 08.137:128;
  - qualified: 05.07:60, 08.55:51.
- **T03:**
  - inconsistent: 09.08:79;
  - FP: 08.49:68, 08.50:38;
  - qualified: 06.07:84; 08.19:30, 181, 182, 185; 08.20:72; 08.35:43; 08.88:28, 70; 08.90:38, 57, 61; 08.92:98; 08.93:103; 08.95:57; 08.96:9, 88, 89, 90, 94; 08.104:31, 40; 08.144:73; 08.148:21, 25; 09.18:99, 101; MAP:474; REGISTER:247, 249.
- **T04:**
  - FP: 03.09:138; 09.07:173; 09.08:154; 09.10:293; 09.12:132; 09.16:489;
  - qualified: the other 49, listed in marks.txt (dated, git, batching, §8.15 C5, DDD value-object and source senses).
- **T05:** FP 08.113:9; qualified 18 (source quotations; listed in marks.txt).
- **T08:**
  - inconsistent: 08.146:1, 47, 50; 08.SUMMARY:279;
  - qualified: 08.37:116; 08.47:68.
- **T09:** qualified: 08.149:23, 25, 26.
- **T10:**
  - FP (the role sense "recording capacity", filenames, "assurance capacity"): 03.10:152; 08.00:93, 97; 08.11:70; 08.73:27, 36, 57, 82, 91; 08.74:55, 85; 08.76:37; 08.77:29, 92, 152; 08.79:5, 13, 58, 67; 08.80:5; 08.81:5, 32, 35, 100; 08.82:5; 08.98:52, 62; 08.100:6; 08.145:152; 09.15:236;
  - qualified: 43 lines (S0357's "capacities", delivery capacity, channel capacity, L7, source quotations), listed in marks.txt.
- **T11:**
  - inconsistent: 08.00:160; 08.145:104, 112; 08.SUMMARY:275;
  - FP (other ladders): 01.09:25, 53, 66; 01.14:476; 03.08:39; 06.01:66; 08.00:142; 08.33:107; 08.35:99; 08.36:107; 08.49:33, 86; 08.118:78; 08.127:27, 28, 33, 63, 65, 73, 126, 149; 08.128:65; 08.SUMMARY:183;
  - qualified: 08.114:29, 59, 80; 08.135:77; MAP:331.
- **T12:**
  - ambiguous: 08.149:41, 48, 54; 08.150:41, 42, 44, 61, 62;
  - qualified: 08.00:164; 08.99:240; 08.149:1, 10, 18, 21, 28, 42; 08.150:3, 17–20, 22; 08.SUMMARY:266, 290; MAP:323;
  - FP: the remaining 112, listed in marks.txt.

## Files opened, commands and searches
**Opened (read):**
- `…/CONSOLIDATION-S0528-S0570/COMMISSION-G.md`, `REVIEWER-NOTE.md`, `SCOPE.md`, `C3-TERMS.tsv`
- `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`
- Copy, read in full: `chapter_08/08.145-…`, `08.146-…`, `08.147-…`, `08.148-…`, `08.149-…`, `08.150-…`
- Copy, read in part:
  - `08.40-…` L1–58;
  - `09.18-evidence-in-the-record.md` L105–124, plus a heading grep;
  - `08.134-…` C3 (grep and awk);
  - `08.11-…` L58–63; `09.08-…` L72–80; `10.05-…` L291; `10.99-…` L23; `THEORY-MAP.md` L497; `08.137-…` L128;
  - `08.00-index.md` (grep of rows L145–164);
  - the copy's `tmp/tools/term_concordance.py` L1–60 and `book_search.py --help`;
  - the lane's `tmp/tools/inbound_citations.py` L1–30;
  - every line the concordance lists, read programmatically by a scratch script (`ctx.py`) by file and line only.
- Corpus: `CORPUS-ALLOWED.tsv` (head, and a grep for S0553, S0554, S0569, S0114); S0553 `docs/knowledgeos/brainstorming/kernel/synthesis/README.md` (whole); S0554 `docs/knowledgeos/brainstorming/classification/README.md` L16–23.

**Commands:**
- `python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS.tsv --out <scratch>/c3-list.md`
- `python3 -I <lane>/tmp/tools/inbound_citations.py --root <copy> "§8.145 C3" "§8.146 C3" "§8.147 C2" "§8.150 C1" "§9.15 G2" "§9.15 L7"`, then `… "§10.5 L291" "§9.8.5" "§9.8 M1" "§8.148 C3" "§8.146 C1"`
- `python3 -I <copy>/tmp/tools/book_search.py "which refute the evidence" "revocation or a retraction" "withdrawals of reliance" "capacity and absence of duress"`
- Scratch scripts `ctx.py` and `marks.py` (reading the copy and the tool output); grep, sed, wc and cut on the files above; `ls -d` on three copy paths (the first attempt had the wrong root); mkdir of the scratch directory.

**Deviation, disclosed (minor, A6):** one `sed` call named its file through a shell glob, `chapter_08/08.137-*.md`, to read L128 of the §8.137 file the concordance lists. It was a copy book file in scope; it was not relied on beyond that line; no other glob or recursive search was used. I reached no file in REVIEWER-NOTE item 5: no working chapters, no 00-access, no git history and no other reviewer's report.

All outputs are in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons570-G/`: `c3-list.md`, `ctx.txt`, `marks.txt`, `r3.txt` and `r3b.txt`.
