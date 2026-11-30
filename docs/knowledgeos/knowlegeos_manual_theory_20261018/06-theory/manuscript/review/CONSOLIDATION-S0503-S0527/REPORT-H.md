CONSOLIDATION S0503–S0527: REPORT H

**Starting context (D-T1 / K10)**

What I was given, and whether I used it:
- **Instruction files.**
  - The user's global CLAUDE.md (model IDs, SDK notes). Not used.
  - The project's CLAUDE.md (PublicDigit platform overview). Not used.
  - The project's `.claude/CLAUDE.md` (EP-01 planning, session logs, CONTEXT, plans, the developer-guide rule). Not used. I am a read-only reviewer: I wrote no plan, no session log and no CONTEXT entry.
  - The reviewer agent definition. Used: it sets my role and limits (read-only, file list, report as text).
- **Repository state.** The git status snapshot (branch `election-flow-updated`, many modified and untracked files) and five recent commit subjects (`docs(knowledgeos)…`, `docs(publicdigit)…`). Not used.
- **Other injected text.** A commit- and PR-attribution reminder and the MCP server descriptions. Not used.
- **The Professor's dispatch.** Used: commission path, copy path, scratch directory.

**Access deviations (A6, disclosed; none reached item 5 or `00-access/`):**
1. Directory listings:
   - `ls` of the consolidation folder. This showed file names only (COMMISSION-A to G, INTEGRATION-COMMISSION, C3-TERMS.tsv). I opened none of them.
   - `ls` of the copy root, of `<copy>/tmp` and of `<copy>/tmp/tools`, to confirm the tool exists. This breaks the no-listing rule.
2. One glob: `grep -n 'trivial' <copy>/06-theory/manuscript/chapter_09/09.04*.md`. It expanded to the copy's §9.4 file, which the copy permits. I re-read it by full path in the next command, and relied only on that re-read.
3. `term_concordance.py --help` ran once. The tool has no `--root` and no `--help`; it is rooted at the copy by its own location, read the copy's book files, and failed on `--help`. I used no output from it.
4. `term_concordance.py` and `book_search.py` take no `--root`. Both are the copy's own copies and resolve to the copy. `inbound_citations.py` (the lane's copy) was run with `--root <copy>`.

---

## Part 1. What was searched

Task 1: `python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS-FOLLOWUP.tsv --out <scratch>/c3-followup.md` wrote 689 lines from 89 files.

The lines were bucketed by script against SCOPE §2.6's areas: chapter_06 files; chapter_08 files §8.00–§8.30 and §8.132–§8.135; chapter_09 files; `BOOK-OUTLINE.md`. Everything else is "outside", including `08.99`, §8.136–§8.143, SUMMARIES, THEORY-MAP, CONCEPT-REGISTER, RESEARCH-PURPOSE and Ch. 1, 2, 3, 5 and 10. The outside list is in `<scratch>/outside.tsv`.

| Term | Lines listed | Outside the areas |
|---|---|---|
| T03 governed identifier | 69 | 52 |
| T05 closed-world | 40 | 28 |
| T06 the fold | 62 | 30 |
| T07 trivial case | 140 | 91 |
| T11 annulment | 230 | 124 |
| T12 uncertainty | 148 | 125 |
| **Total** | **689** | **450** |

- Of the 450, 20 are in `08.99` and 42 are in §8.136–§8.143.
- Each line was read in its context in the copy. For long paragraph lines I read the whole line, and the claim or table around it where needed. The definition homes were read: §9.10 L90–96 and L170–176; §9.13 R5; §9.18.4 and §9.18.7; §8.32 C6; §8.40 C2; §8.126 C1 with its homonym note; §8.131 C1 L30–37 and L68; §8.31 L49; §8.06 C2 and C6; §9.4 C7.

**Marks used**
- **consistent:** agrees with the recorded definition (column 4).
- **qualified:** follows a recorded homonym sense. Examples: the source's "uncertainty", attributed (quoted, or "S0xxx's"), against U (§8.131 C1); BC-7's or the estate's work-state fold (§8.126 C1's homonym note).
- **ambiguous:** in the book's own voice, readable against the recorded sense.
- **inconsistent:** contradicts it.

---

## Part 2. What was confirmed (each use marked)

### Terms

| Term | Listed | Outside | Consistent | Ambiguous | Inconsistent | Qualified | False positives |
|---|---|---|---|---|---|---|---|
| T03 | 69 | 52 | 50 | 2 | 0 | 0 | 0 |
| T05 | 40 | 28 | 28 | 0 | 0 | 0 | 0 |
| T06 | 62 | 30 | 12 | 0 | 0 | 18 | 0 |
| T07 | 140 | 91 | 87 | 4 | 0 | 0 | 0 |
| T11 | 230 | 124 | 122 | 2 | 0 | 0 | 0 |
| T12 | 148 | 125 | 40 | 1 | 0 | 84 | 0 |
| **Total** | 689 | 450 | 339 | 9 | 0 | 102 | 0 |

All 62 lines in `08.99` and §8.136–§8.143 are consistent or qualified.

### Inconsistent uses
None found. Lexical search only: a use in other words is not found.

### Ambiguous uses (book's voice; recommended notes)

**08.95 L22 (T03), plain language for C3**
- Use: "for an item, it is a governed identifier, which the summary's description fits". That description includes "never changes".
- Recommended note: "fits in direction (opaque, not derived from meaning); whether it stays the same across versions is open (T9-14), as C3 (L46) states."

**08.123 L40 (T03), plain language for C3**
- Use: "keeps an item's identity fixed as a governed identifier".
- Recommended note: "fixed against context: a governed identifier, an assumption on inputs (§9.10 L93); whether it stays the same across versions is open (T9-14)."

**08.67 L18, L71, L147 and 08.98 L45 (T07)**
- Use: "§8.06 C2's trivial case", that is, a fixture on which the compared behaviours coincide.
- §8.06 C2 does not use the term; its content (differential testing never reports shared blindness) is present. The pointer is not stale in content; only the label is the citing section's.
- Recommended note at §8.67 C3: "(a fixture on which the behaviours compared coincide, a blind spot by §8.06 C2; a trivial case in §9.13 R5's sense only where a trivial implementation also passes, as §8.101 C6)."
- I did not check this against the window inventories of C74 and C105: they are not in my coverage basis.

**08.107 L39 (T11), the table in C1**
- Use: "Revoked | a grant ending, or an annulment".
- Recommended note: "a grant ending for a revocation from now on; an annulment only where the grant was mis-recorded or issued without standing, since annulment voids from the start (§9.18.4; §8.91 C2, L50, L129)."

**08.110 L51 (T11), C2**
- Use: "which item to annul".
- Recommended note: "(which adoption or entry to annul: annulment targets a recorded act or entry, not an item; §9.18.4; §9.13.2)."

**08.125 L59 (T12), C1**
- Use: "It keeps uncertainty and decision apart (L2430), as the book does."
- Recommended note: "as the book keeps U, a value of an answer and not a stored uncertainty (§8.123 C2), apart from decisions, which are outside D (§8.120 C1)."

**R3 for the claims these notes touch** (`inbound_citations.py --root <copy>`; claim-level citing lines; section-only lines in `<scratch>/r3.txt`):

| Claim | Claim-level citing lines |
|---|---|
| §8.95 C3 | 27: 08.89:41; 08.96:16, 43; 08.101:54; 08.102:3, 11, 13, 46, 63, 85; 08.104:3, 20, 52, 65; 08.109:3, 13, 30; 08.110:3, 14, 15, 36, 42, 80; 08.121:40, 103; 08.123:31, 55 |
| §8.123 C3 | 2: 08.129:41, 96 |
| §8.67 C3 | 12: 08.00:160; 08.68:140; 08.72:125; 08.73:88, 107; 08.77:3, 18, 58, 59, 147; 08.78:3; 08.99:114 |
| §8.98 C2 | 15: 08.101:66; 08.108:70; 08.111:3, 14, 38, 82; 08.113:87; 08.114:62, 64, 65; 08.115:56, 85, 89; 08.118:30, 87 |
| §8.06 C2 | 26 claim lines + 6 concept lines (CON-0126), among them 08.00:145; 08.23:26, 112; 08.66:28, 150; 08.67:18, 19, 71, 89, 147; 08.98:16, 45; 08.115:21, 56, 66; 08.118:30, 85; 08.130:42, 102, 115, 164; 08.131:43, 92; 08.132:47, 111; 08.99:199, 202; BOOK-OUTLINE:41; CONCEPT-REGISTER:127; THEORY-MAP:292, 304, 339 (full list in r3.txt) |
| §8.101 C6 | 8: 08.115:21, 53, 66, 86, 88; 08.118:30, 86; THEORY-MAP:292 |
| §8.107 C1 | 9: 08.108:3, 13, 33, 44; 08.109:3; 08.110:3; 08.116:25, 84, 111 |
| §8.110 C2 | 7: 08.111:13, 30; 08.112:106; 08.118:29, 76; 09.18:133; chapter_01/TODO:34 |
| §8.125 C1 | 15: 08.126:33, 57, 61; 08.127:3, 33, 82; 08.128:36, 61, 63; 08.131:3, 6, 43, 88, 118; 09.22:161 |
| §8.118 C3 | 7: 08.00:137; 08.120:116; 08.122:70; 08.124:31, 85, 111; 08.127:127 |
| §8.130 C1 | 21 (listed in r3.txt) |

None of the notes changes a claim's result, so no citing line needs restating. That is my reading, not shown line by line.

### Every use, by mark
All files are in `06-theory/manuscript/chapter_NN/` unless named. "08.SUM", "06.SUM" and "09.SUM" are the SUMMARIES files; "TODO" is `chapter_01/TODO.md`.

**T03**
- **Ambiguous:** 08.95 L22 · 08.123 L40.
- **Consistent:** 08.31 L119 · 08.32 L26, 110 · 08.39 L19, 73 · 08.56 L16, 35 · 08.89 L41 · 08.91 L88 · 08.92 L62, 109 · 08.93 L51, 52 · 08.94 L39, 60, 81 · 08.95 L46 · 08.96 L25, 43, 106 · 08.99 L194 · 08.104 L52 · 08.106 L31 · 08.107 L98 · 08.108 L35, 36 · 08.109 L30, 42 · 08.112 L31 · 08.113 L39 · 08.121 L30, 47, 103 · 08.122 L69 · 08.123 L93, 115 · 08.127 L95 · 08.129 L1, 32, 95 · 08.131 L116 · 08.136 L84 · 08.137 L72 · 08.140 L6, 47, 79 · 08.141 L104 · 08.SUM L190, 206 · THEORY-MAP L306.

**T05**
- **Consistent, all 28:** TODO L42 · 08.33 L28, 44 · 08.36 L81 · 08.40 L39, 43, 55, 115 · 08.42 L83 · 08.43 L88 · 08.51 L58 · 08.56 L28, 71 · 08.109 L43, 94 · 08.114 L47 · 08.127 L1, 32, 45, 58, 145 · 08.129 L67, 171 · 10.05 L174 · 08.SUM L181, 210 · THEORY-MAP L301, 307.

**T06**
- **Consistent** (the trivial fold): 08.31 L115 · 08.126 L1, 33, 46, 58 · 08.131 L43, 65, 75, 89 · 08.SUM L177, 214 · THEORY-MAP L308. The last two follow §8.134 C1's wording, judged at S0478–S0502.
- **Qualified** (BC-7's or the estate's work-state fold, quoted or attributed): 05.07 L69 · 08.32 L71 · 08.60 L76 · 08.67 L119 · 08.72 L51, 148, 165 · 08.76 L46 · 08.79 L52 · 08.80 L96 · 08.108 L72 · 08.113 L90, 101 · 08.115 L51, 88 · 06.SUM L24 · THEORY-MAP L342 · CONCEPT-REGISTER L142 (CON-0141).

**T07**
- **Ambiguous:** 08.67 L18, 71, 147 · 08.98 L45.
- **Consistent:** 03.06 L76 · 05.07 L55, 92 · 08.33 L99 · 08.52 L83 · 08.57 L56 · 08.66 L192 · 08.70 L149 · 08.83 L75 · 08.85 L59 · 08.86 L17, 63, 70 · 08.87 L81, 87 · 08.89 L78 · 08.90 L91 · 08.91 L108, 135 · 08.92 L36, 91, 114 · 08.94 L73, 110 · 08.95 L91, 108 · 08.96 L59, 108 · 08.97 L76 · 08.98 L80 · 08.99 L54, 125, 132, 134, 195, 199, 203, 205, 206, 207, 208, 215, 217, 228 · 08.101 L22, 33, 47, 89, 93, 145 · 08.103 L79 · 08.115 L86 · 08.118 L30, 37, 81, 86, 105, 132 · 08.119 L105 · 08.122 L84 · 08.123 L145 · 08.124 L132 · 08.128 L109, 159 · 08.129 L74, 121 · 08.130 L42, 59, 102, 120, 164 · 08.131 L43, 75, 95 · 08.136 L63 · 08.137 L3, 48, 75 · 08.139 L59, 102 · 08.140 L84 · 08.142 L79 · 10.02 L112 · 09.SUM L33 · THEORY-MAP L275, 335 · CONCEPT-REGISTER L259.
- Reading behind the §8.101 C6 family (08.101, 08.115 L86, 08.118, THEORY-MAP L275): I marked "exercised only on its trivial case" consistent with §9.13 R5. §8.101 L93 itself names the trivial implementation ("always writes null passes"), so these lines read as R5's vacuity test applied to a suite.
- 98 L80 cites §8.78.3, which states "must-nevers" without the term; the content matches.

**T11**
- **Ambiguous:** 08.107 L39 · 08.110 L51.
- **Consistent:** 01.14 L117–518 (15 lines: 120, 149, 153, 160, 192, 195, 198, 200, 211, 213, 236, 244, 253, 257, 518) · 01.16 L49 · 01.99 L22, 24 · 08.34 L42 · 08.35 L22, 32, 46, 47, 50, 78, 114 · 08.36 L31, 58, 67, 135 · 08.37 L80 · 08.38 L93 · 08.39 L17, 27, 42, 44, 49, 63, 65, 120, 124 · 08.40 L26, 39, 40 · 08.43 L85 · 08.87 L51 · 08.90 L12, 20, 39, 77, 88 · 08.91 L49, 50, 60, 91, 129 · 08.92 L53, 71, 107 · 08.93 L89 · 08.94 L61 · 08.95 L72 · 08.96 L28, 74, 88 · 08.102 L18, 35 · 08.103 L54 · 08.105 L31, 56, 70, 90 · 08.107 L91 · 08.108 L95 · 08.109 L59 · 08.110 L42, 66 · 08.111 L19, 29 · 08.112 L51 · 08.114 L71 · 08.115 L71 · 08.117 L4, 36, 43, 92, 112, 176 · 08.120 L126 · 08.121 L91 · 08.122 L68, 115 · 08.123 L56, 97 · 08.124 L89 · 08.126 L125 · 08.136 L61 · 10.02 L80, 195, 214 · 10.03 L113, 261, 288, 301, 339, 342 · 10.05 L56, 61, 78, 108, 178 · 10.99 L14 · 08.SUM L139 · THEMES L15 · THEORY-MAP L267, 291, 489, 491 · CONCEPT-REGISTER L192, 211, 215, 221.

**T12**
- **Ambiguous:** 08.125 L59.
- **Consistent:** 01.14 L117 · 01.16 L61 · 02.07 L10 · 08.68 L29 · 08.70 L25 · 08.99 L185, 198, 200, 208, 213 · 08.109 L31 · 08.123 L32, 75, 145 · 08.126 L56, 101 · 08.127 L76 · 08.128 L60 · 08.131 L34, 42, 55, 68 · 08.136 L1, 42, 49, 94, 104, 144 · 08.137 L109 · 08.140 L9, 63, 80, 130 · 08.141 L7, 60, 77 · 08.142 L126 · 08.SUM L215, 229 · THEORY-MAP L308.
- **Qualified** (the source's uncertainty, attributed): 03.09 L138 · 05.04 L84 · 08.31 L43 · 08.32 L139 · 08.34 L26, 37, 43 · 08.36 L76 · 08.38 L79 · 08.40 L73, 75, 97 · 08.41 L65 · 08.45 L29, 74, 83 · 08.46 L91 · 08.48 L95 · 08.50 L30 · 08.55 L84 · 08.56 L56, 76 · 08.57 L29, 46, 76, 93 · 08.58 L31, 38, 58, 65 · 08.63 L136 · 08.68 L44, 61, 120 · 08.70 L52, 59 · 08.105 L27 · 08.109 L26 · 08.113 L75 · 08.114 L70 · 08.115 L80 · 08.117 L88 · 08.119 L17 · 08.120 L95 · 08.121 L57, 58, 68, 119 · 08.122 L14 · 08.123 L13, 16, 46, 66 · 08.125 L49, 52 · 08.126 L110 · 08.127 L68 · 08.128 L53 · 08.129 L105, 117 · 08.130 L73, 82 · 08.131 L24, 58, 59, 77, 80 · 08.136 L31, 92, 97, 107 · 08.137 L99 · 08.138 L81, 82 · 08.139 L100 · 08.140 L73 · 08.141 L38, 69 · 08.142 L39 · THEORY-MAP L185, 324, 408, 411 · RESEARCH-PURPOSE L80.

### Coverage

| Term | Judged | Not judged |
|---|---|---|
| T03 | 52 | 0 |
| T05 | 28 | 0 |
| T06 | 30 | 0 |
| T07 | 91 | 0 |
| T11 | 124 | 0 |
| T12 | 125 | 0 |
| **Total** | **450** | **0** |

No sampling. Where the line in question sat inside a paragraph, I read the whole paragraph line; for most lines I did not read the whole section beyond the claim or table. The 239 lines inside the areas judged at S0478–S0502 were not re-judged (out of scope); I read some of them only as background (§8.126 C1, §8.131 C1, §8.134).

---

## Part 3. What was found outside the list

A follow-up run used the same tool with a scratch TSV of forms the regexes miss (`<scratch>/extra.tsv`, `extra.md`; 28 lines). Recorded, not marked:

- **"annulling" (20 lines)** is missed by T11's regex. Examples: 08.33 L88, 08.39 L26, 08.92 L24, §9.18 L117, L123, L246, §10.5 L78. All the ones I read follow §9.18.4.
- **"uncertainties" (6 lines)** is missed by T12's regex: 08.00 L84; 08.68 L21, 57, 66; 08.70 L60.
  - **08.70 L60 needs a look:** "§8.68 C2's three uncertainties. The epistemic one is the book's: evidential class and standing." This calls the book's class and standing an "uncertainty", against §8.31 ("not a degree of confidence") and §8.131 C1.
  - Recommended (unjudged, outside the list): a homonym note at §8.68 C2 and §8.70 L60.
- **"work-state fold" / "authority fold"** (§8.126 L46, §9.19 L69) are not caught by "the fold" when it is written that way. They are the homonym's own home lines.

### Out-of-scope observations (one line each)
1. §1.14 L120 and §1.16 L49 keep "whether annulment is retroactive" as reserved decision 2 (ρ), while §8.91 L50 and L129 and §8.92 L71 state annulment retroactive for D; whether ρ is decided for D was not checked.
2. THEORY-MAP L267 cites "§9.18.5 L151 ('The rule is W's') stale since U2": a use of §9.18 L151 (reviewer C's item).
3. 08.101 L33, "The book's point that a property shown only on its trivial case is not shown", cites no home.
4. Tool limit: `term_concordance.py` has no `--root` and no `--help`; it roots at its own location. The commission's "--root" instruction cannot apply to it.

I did not run R1, R2, the quotation check or the mechanical checks: my commission names no sections, only concordance lines. That is a limit, not a finding.

---

## Summary
1. **Count:** the follow-up generated 689 lines on the copy; 450 fall outside the S0478–S0502 areas, and all 450 were judged without sampling.
2. **Result:** 339 consistent, 102 qualified (recorded homonyms), 9 ambiguous, 0 inconsistent, 0 false positives.
3. **`08.99` and §8.136–§8.143 (62 lines):** all consistent or qualified.
4. **Ambiguous lines:**
   - two item-identity paraphrases that drop T9-14's openness (08.95 L22, 08.123 L40);
   - four "§8.06 C2's trivial case" labels for a fixture blind spot, a term §8.06 C2 does not use;
   - two annulment slips (Revoked → annulment, 08.107 L39; "annul an item", 08.110 L51);
   - one "uncertainty … as the book does" (08.125 L59).
5. The regexes miss "annulling" and "uncertainties". One missed line (08.70 L60) calls the book's class and standing an "uncertainty" and merits a homonym note.

**What the evidence does not show:** lexical search does not find uses in other words, and the consistent/qualified split rests on my reading of attribution.

**Process independence:** independent of the author by process only (a separate session given the frozen copy and its commission). I saw no other reviewer's report; the same model family may share blind spots.

---

## Files opened
**Read tool**
- `…/CONSOLIDATION-S0503-S0527/COMMISSION-H.md`
- `…/CONSOLIDATION-S0503-S0527/REVIEWER-NOTE.md`
- `…/CONSOLIDATION-S0503-S0527/SCOPE.md`
- `…/CONSOLIDATION-S0503-S0527/C3-TERMS-FOLLOWUP.tsv`
- `03-methodology/REVIEWER-INSTRUCTIONS.md`
- `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`
- `<copy>/tmp/tools/term_concordance.py`

**Bash (`sed`/`grep`) on copy files, by full path**
- chapter_09: 09.10, 09.13, 09.18, 09.04 (once via the glob noted above)
- chapter_08: 08.06, 08.31, 08.32, 08.40, 08.70, 08.78, 08.95, 08.96, 08.107, 08.109, 08.110, 08.123, 08.124, 08.125, 08.126, 08.130, 08.131, 08.132, 08.134, 08.139, 08.140
- SUMMARIES/08.SUMMARY.md L210–216
- `<copy>/tmp/tools/book_search.py` (header)
- the lane's `tmp/tools/inbound_citations.py` (header)

**Read by my script `ctx.py`** (the line named, and its matches): every file in `<scratch>/outside.tsv`, that is, the 89 copy files listed in Part 2.

**Read by the tools:** the copy's book files (term_concordance, book_search, inbound_citations). Nothing in item 5, no `00-access/`, no corpus source, no git.

## Commands run
- `ls` of the consolidation folder; of the copy root, `<copy>/tmp` and `<copy>/tmp/tools` (deviation)
- `term_concordance.py --help` (failed; deviation)
- `term_concordance.py C3-TERMS-FOLLOWUP.tsv --out <scratch>/c3-followup.md`, and the same with `--count`
- scratch scripts: `bucket.py` (area split), `ctx.py` (line context per term), `marks.py` (mark compilation)
- `grep` over `<scratch>/c3-followup.md` for file names
- `sed`/`grep` on the copy files listed above, including the one glob on 09.04 (deviation)
- `book_search.py "8\.78\.3|five outcomes and six cases"`; a first `book_search.py "refuse-all|…"` returned no 08.78 hit
- `inbound_citations.py --root <copy>` on §8.101 C6, §8.118 C3, §8.06 C2, §8.67 C3, §8.98 C2, §8.130 C1, §8.107 C1, §8.110 C2, §8.125 C1, §8.95 C3, §8.123 C3 (→ `<scratch>/r3.txt`)
- `term_concordance.py <scratch>/extra.tsv --out <scratch>/extra.md`

Scratch outputs are in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons0503-h/`: `c3-followup.md`, `outside.tsv`, `r3.txt`, `extra.tsv`, `extra.md`, and the three scripts.
