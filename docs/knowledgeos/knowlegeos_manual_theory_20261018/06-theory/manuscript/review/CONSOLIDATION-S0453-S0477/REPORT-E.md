CONSOLIDATION S0453–S0477: REPORT E

## 0. Starting-context disclosure (D-T1)
- **Instruction files I was given:** the user's global CLAUDE.md (Anthropic SDK and model notes), the project CLAUDE.md (a voting-platform overview) and `.claude/CLAUDE.md` (engineering process, documentation and session rules). **I did not use them.** Their write, session-log and commit duties do not apply to a read-only reviewer.
- **Repository state shown to me:** branch `election-flow-updated`; modified and untracked files, among them the lane's `tmp/corpus-reading/START-TIMES.tsv` and `docs/knowledgeos/knowledgeos_theory_extraction_chatgpt_20261127/`. **I did not use it and opened none of those files.**
- **Recent commit subjects shown to me** (frozen copy S0453–S0477, pre-freeze steps, briefs, C137 settled, EKS-101). **I did not use them.**
- **Other injected text:**
  - the reviewer-agent system prompt: used, as my role;
  - a commit-attribution reminder: not used;
  - MCP server instructions (Data, Docs, Meetings, easel): not used;
  - environment notes: used only for the scratch path.
- No `00-access/` file and no git history, diffs or blame were opened or run.

## Summary (at most 15 lines)
1. **The concordance was generated on the copy** with the copy's own tool. It lists 869 lines; 661 of them fall outside the areas judged at S0428–S0452. **All 661 were judged.**
2. **One use is inconsistent:**
   - `08.37:28`, plain-language point 1, still calls the adoption guard "a choice the Principal could make, against a clause that is only proposed". **The guard was decided against on 2026-10-31 (T9-20)**, and the claim C1 (ii) was annotated then, but this line was not.
   - The same missed annotation sits at `08.42:29`, met while reading; it is reported under drift.
3. **15 uses are ambiguous.** The main groups:
   - "a tombstone revises in place" (§8.31, §8.106.3, §8.110.3), against §8.59 C1's settled wording that a revision is a new entry;
   - "contested content" in §8.131 C3, while g1's "contested" is a class over evidence;
   - "contested" in §10.2, in the sense T10-21 renamed to "disputed";
   - the estate's NOT ATTESTED in the name of CON-0196, "evidence classes for authorship";
   - removal listed as partly meeting retraction (`08.106:96`);
   - `08.20:50`, which follows §9.15 G3's "open", now overtaken by §9.13 L59 (v8–v9).
   - Three lines need no note of their own: `08.131:119` and `08.106:66`/`08.110:81` change only with the claim or sibling wording they carry.
4. **Qualified: 77. False positives: 13.** All 13 are plain English or verbs: "contested" meaning disputed in Ch. 0, 1, 3 and the register; "warrants" as a verb or in the sense of licence.
5. **Recorded homonyms were followed:**
   - "contested": §8.88 C2 (iv), §8.102 W-02, T10-21;
   - "NOT ATTESTED": §9.18 L94/L317, §8.14 W-10, §8.91 W-09;
   - "withdrawal is not the tombstone": §8.116.
6. **Term-level drift:** "warrant" spans the adopter's reason (T9-20) and the producer's premises (§8.112 C2, §8.118 C1 (a), §8.121, §8.122). No sense statement is recorded for either.
7. **The line count does not match the earlier one:** 661 lines now against the 373 SCOPE reports for S0428–S0452. Only 90 of the 661 lie in §8.121–§8.131. **I did not reconcile the two figures**, because the S0428 list is not open to me.

Process independence: my independence here is one of process only. I did not see the other reviewers' reports, and I wrote nothing in the repository.

## Part 1: what was searched
- **Command:** `python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS-FOLLOWUP.tsv --out <scratch>/c3-followup-list.md`. The tool searches its own copy (ROOT = the copy) and reads the copy's `book_synonyms.tsv`.
- **Synonyms:** none is recorded for these five terms, so every hit is a direct match of the term's forms.

| Term | All lines | Excluded (§8.112–§8.120, Ch. 9, BOOK-OUTLINE) | In my task |
|---|---|---|---|
| T03 no counterpart | 177 | 11 | 166 |
| T05 warrant | 127 | 41 | 86 |
| T07 not attested | 192 | 25 | 167 |
| T09 contested | 180 | 34 | 146 |
| T10 tombstone | 193 | 97 | 96 |
| **Total** | 869 | 208 | **661** |

**Definitions used:**
- **T03** (§8.102 C4, with §8.105 L32 and §8.106 L75): nothing corresponds within D or the book, for a named locus. "Not built" is not refuted.
- **T05** (§8.106 C2; THEORY-MAP L505–506; T9-20): a reason or basing is not evidence; there is no guard on adoption; the display fork is open.
- **T07** (§9.18 L69; §9.18.5 (v)): no live evidence entry about the item in the record at s. It is never refuted and never U.
- **T09** (§9.18 L67): some refutation and some support of the item are both surely live.
- **T10** (§9.13 L59–60; §9.18.7): a tombstone keeps identity, kind and the required fields, drops the content, is cited by an authorized removal act, and changes no value.

## Part 2: what was confirmed

### Terms

| Term | Count | Consistent | Ambiguous | Inconsistent | Qualified | False positives |
|---|---|---|---|---|---|---|
| T03 | 166 | 158 | 0 | 0 | 8 | 0 |
| T05 | 86 | 83 | 0 | 1 | 0 | 2 |
| T07 | 167 | 130 | 2 | 0 | 35 | 0 |
| T09 | 146 | 97 | 4 | 0 | 34 | 11 |
| T10 | 96 | 87 | 9 | 0 | 0 | 0 |
| **Total** | **661** | **555** | **15** | **1** | **77** | **13** |

**What the qualified, ambiguous and false-positive lines are**

- **T03, qualified (8):** these compare one text with another, or run the other way (a book concept with no counterpart in a source), and each names its locus:
  - `01.17:101`, `08.55:69`, `08.62:41`, `08.62:68`, `08.99:100`, `THEORY-MAP:452`;
  - `08.40:54`, `08.40:126`.
- **T05, false positives (2):** `08.01:40` ("reality warrants", a verb in a quotation) and `08.55:82` ("never a warrant to add", meaning a licence).
- **T07, qualified (35):** the estate's NOT ATTESTED (cannot be established) or its "declared, not attested" pair, quoted and attributed; the homonym is recorded at §9.18 L94/L317 and §8.14 W-10.
  - §8.06 L56 and §8.12 L25, 56, 63, 64, 67, 87, 88, 135, 185, 200;
  - §8.13 L79, §8.14 L57, 59, §8.15 L90, 107;
  - §8.18 L17, 92, 191, §8.20 L226, §8.23 L114, §8.29 L48, §8.30 L60, §8.33 L113;
  - §8.71 L92, §8.76 L93, §8.97 L51, §8.98 L36;
  - THEORY-MAP L151 and the register's CON-0127, CON-0200, CON-0198, CON-0201, CON-0212 and CON-0221 rows.
- **T07, ambiguous (2):** `08.00:28` and `CONCEPT-REGISTER:197` (below).
- **T09, false positives (11):** "contested" meaning disputed:
  - `00.02:74`, `01.11:80`, `01.13:40`, `01.99:34`, `01.99:50`;
  - `03.03:57`, `03.07:31`, `03/TODO:25`;
  - `08.07:63`, `CONCEPT-REGISTER:16`, `CONCEPT-REGISTER:44`.
- **T09, qualified (34):** source vocabulary (S0006, S0091, S0096, S0310, S0364–S0370, S0404, S0462, S0466, CON-0153), quoted, or the recorded dispute homonym (CON-0211):
  - `01.11:60`, `08.00:104`, `08.04:38`;
  - `08.09:54`, `08.09:99`, `08.10:39`, `08.10:42`, `08.10:93`, `08.10:99`;
  - `08.65:115`, `08.70:122`, `08.87:49`;
  - `08.88:19`, `08.88:39`, `08.88:44`, `08.88:66`, `08.88:79`, `08.89:83`, `08.90:61`;
  - `08.91:16`, `08.91:25`, `08.91:44`, `08.91:107`, `08.92:49`, `08.93:31`, `08.93:68`, `08.94:57`, `08.94:90`;
  - `08.106:115`, `08.124:47`, `08.124:53`, `08.127:18`;
  - `THEORY-MAP:345`, `CONCEPT-REGISTER:154`.
- **T09, a mapping I checked against the source:** `08.65:124` maps S0310's CONTESTED and CONFLICTED to g1's "contested". I checked S0310 L1318–1356: the outcome follows a "Contradiction?" step and names no challenge trigger. So the mapping does not conflict with the dispute homonym of §8.88 C2 (iv). I marked it consistent; the mapping remains the book's interpretation.
- **Homonym checks (task 3):**
  - every use of "contested" in §8.88–§8.106 that names CON-0211 or KnowledgeContested follows the recorded split;
  - §10.3's ownership status follows T10-21 ("disputed");
  - "withdrawal is not the tombstone" holds wherever both terms are met (`08.122:54`, `08.106:96`; the latter is flagged below).

### The inconsistent use (one)

- **File and line:** `chapter_08/08.37-…md:28` (§8.37.1, plain-language point 1).
- **Use:** "As a requirement that an adoption must cite its reason, it is a choice the Principal could make, against a clause that is only proposed."
- **What is wrong:** T9-20 (2026-10-31) decided "no guard, c2 kept", and (c2) is adopted (T9-19). C1 (ii) at L43 and the C1 answer at L129 carry the annotation, and change log `08.99:71` lists only "§8.37 C1 (ii); §8.42 C2 (ii)". The plain-language point was missed. The same practice was applied to §8.36's plain-language point 4 for T9-17 (`08.99:61`), so a plain-language point is an expected annotation site.
- **Correction:** append, without rewriting the settled text:
  > *(decided since: no guard; (c2) kept, the Principal, 2026-10-31, T9-20)*
- **Note text for 08.99:**
  > 2026-11-28 · §8.37.1 point 1 · annotated for T9-20 (missed at 08.99 L71) · consolidation S0453–S0477, E.
- **R3, `inbound_citations.py --root <copy> "§8.37 C1"`:** 19 claim citations.
  - `08.00:72`; `08.42:20`, `:49`, `:51`, `:111`; `08.56:7`, `:19`, `:61`, `:62`, `:102`; `08.99:71`, `:83`; `08.106:3`, `:13`, `:51`; `TODO.md:30`; `THEORY-MAP:231`, `:505`, `:506`.
  - Each cites C1's three readings, C1 (ii) or the display fork, and each is already annotated or decision-neutral.
  - **Disposition: no change for any of them.** There is 0 concept citation, and the 34 section-only lines are not affected, since only a plain-language sentence changes.

### Ambiguous uses (15), with recommended notes (recommendations, not required corrections)

**A1. "a tombstone revises in place":** `08.31:118` (C6 table, row C-5), `08.106:66` (§8.106.3) and `08.110:81` (§8.110.3).
- §8.59 C1 (settled, W-01) states that in the book a revision is a new entry and the only change in place is a tombstone, which drops the content. §9.18.7 classes removal as record-keeping that changes no value. The substance agrees (an in-place change that drops content); the verb "revises" conflicts.
- **Recommended wording:** "a tombstone changes an entry in place and drops its content (§9.13 L62; §8.59 C1)".
- **R3 `"§8.31 C6"`:** 5 claim lines.
  - `08.106:12`, `:31`, `:42` cite C6 for other rows: unaffected.
  - `08.106:66` and `08.110:81` carry the same wording and change with it.
  - The 117 section-only lines are not affected.

**A2. "removal tombstones an entry; so S0405's 'process' is partly met":** `08.106:96`.
- The sentence lists the tombstone beside withdrawal as partly meeting retraction. A removal changes no value (§9.18.7), and "withdrawal is not the tombstone" (§8.116).
- **Recommended note:** "*(the tombstone is record-keeping and changes no value, §9.18.7; 'partly met' rests on ewdr)*".
- **R3 `"§8.106.3"`:** 0 inbound lines.

**A3. `08.20:50`:** "G3 leaves open how a removal is recorded and by whom". The line faithfully reports §9.15 G3 L65 ("Turn 7, C1-10: … open"). But §9.13 L59–60 records the decision made after turn 7: a removal is an authorized, recorded act that the tombstone cites (`removed_by`, v9), and an unauthorized removal is refused.
- **Recommended note:**
  > *(how a removal is recorded has since been decided: by an authorized removal act that the tombstone cites, refused if unauthorized, §9.13 L59–60, v8–v9; no hold state follows from it)*
- **R3 `"§8.20 C1"`:** 1 claim line, `09.17:225` (another point): unaffected. Concept CON-0250: `CONCEPT-REGISTER:251` and `THEORY-MAP:191`: unaffected. The other concept hits are for CON-0221, which is co-hosted at the claim: unaffected.

**A4. "contested content" in §8.131 C3:** `08.131:44` (table row), `08.131:100` (C3 heading) and `08.131:119` (body).
- g1's "contested" is a class over the evidence on one item. The kernel holds no content value (§8.36 C4 (iii)). The body at L119 states the split correctly: conflicting evidence gives "contested"; conflicting adoptions coexist (§8.35 C4 (i-a)).
- **Recommended wording for the row and heading:** "disconnected regions as conflicting content: 'contested' for evidence, coexisting adoptions for standing".
- **R3 `"§8.131 C3"`:** 0 claim lines. The 6 section-only lines (`08.99:198`–`200`, `THEORY-MAP:305`, `:480`, `BOOK-OUTLINE:214`) do not use the phrase, as the concordance confirms: no change.

**A5. §10.2 uses of "contested" in the sources-disagree sense:** `10.02:60` ("? = contested") and `10.02:165` ("Contested on three sides").
- T10-21 (the Principal, 2026-10-31) renamed this sense "disputed" in §10.3, so as not to share the evidence class's name (`10.99:21`; `TODO.md:26`, "keep … for the evidence class only").
- **Recommended:** "disputed".
- **R3 `"§10.2.2"`:** 0 inbound lines.

**A6. "evidence classes for authorship (… NOT ATTESTED)":** `08.00:28` (index row 8.12) and `CONCEPT-REGISTER:197` (CON-0196's name).
- The phrase uses g1's own phrase, "evidence class", for the estate's scale. In that scale NOT ATTESTED means "cannot be established", the family §9.18 L94 and L317 record as a different sense. The homonym is recorded for CON-0212, not for CON-0196.
- **Recommended note:**
  > *(the estate's scale; NOT ATTESTED here = cannot be established, not g1's class, §9.18 L94)*
- **R3 `CON-0196`:** 26 concept lines (`08.12:66`, `:76`; `08.15:19`, `:61`; `08.18:96`; `08.21`; `08.67`; `08.100`; `08.105`; `CONCEPT-REGISTER:197`, `:218`). **Disposition: unaffected; they cite the concept, not g1.** The `"§8.12 C2"` claim lines are likewise unaffected.

## Part 3: found outside the list (task 4)

| File:line | What | Why |
|---|---|---|
| `08.42:29` (§8.42.1 point 2) | "a stronger one than the choice already open for the Principal". The guard on adoption, the warrant concept in other words ("justification path") | It is stale since T9-20. §8.42 C2 (ii) at L51 and L53 is annotated, but the plain-language point is not (`08.99:71` lists C2 (ii) only). **Inconsistent.** Correction: append "*(decided since: no guard; (c2) kept, T9-20, 2026-10-31)*". **R3 `"§8.42 C2"`:** 15 claim lines (`08.43:22`, `:62`, `:64`; `08.47:18`, `:61`; `08.56:19`, `:61`, `:62`; `08.63:20`, `:67`, `:74`, `:80`; `08.64:179`; `08.99:71`; `TODO:30`): all cite the readings. **Disposition: no change** |
| term level: `08.37:28` and `THEORY-MAP:506` against `08.121:67`, `:89`, `08.122:67`, `THEORY-MAP:286` | "Warrant" covers the adopter's reason (T9-20: "an adoption cites its warrant") and the producer's premises, context and method behind an evidence entry (§8.112 C2; §8.118 C1 (a)) | The display fork joins the two, but the book states neither sense, nor that they are one. A risk of a homonym, not a defect shown. **Recommendation:** one sentence stating the sense at the fork's home (THEORY-MAP L505) |
| `09.15:65` (G3; Ch. 9, **out of my scope**) | "how a removal is recorded, and by whom, is open (§9.13.10)" against §9.13 L59–60 (decided, v8–v9) | One line, not reviewed. It is the root of A3 |

### Out-of-scope observations (one line each, not reviewed)
- **The count 661 against SCOPE's 373:** not reconciled (the S0428 list is not open to me); only 90 of the 661 lines are in §8.121–§8.131.
- **§8.38 C1 (ii):** its plain-language text was not checked for the same missing T9-20 annotation (it holds no listed term).
- **`08.93:93`:** "EVIDENCE_NOT_REQUIRED has no counterpart" was not checked against F-vac (§9.10 L173); carry item 9 is reviewer B's.
- **`10.02:198`:** "not attested(k, t)" keeps the pre-§9.18 signature; §9.18 L92 says that turn completes those definitions. I did not treat it as inconsistent.

## Coverage
- **Lines judged:** 661 of 661, by term and file, as listed in `<scratch>/c3-followup-list.md` minus the excluded areas. **Lines not judged:** none.
- **How "in context" was read:** for every line, the full occurrence with about ±230 characters around each match (`<scratch>/ctx-T03.txt` … `ctx-T10.txt`). Wider passages were read for `08.37:22–30`, `08.20:46–54`, `08.31:108–120`, `08.42:29`, `08.99:56` and `:71`, `08.35` (grep "revision"), `10.02:55–62` and `:160–168`, `THEORY-MAP:345` and `:500–510`, and the definition homes. A paragraph-level drift outside those windows would not have been seen.
- **Checks not run:** R1, R2, the quote check and `mechanical_checks.py` were not run. My commission holds no sections, and task 5 asks for R3 only.

## Files opened, and every command and search run
**Files read (Read tool):**
- the review folder: `COMMISSION-E.md`, `REVIEWER-NOTE.md`, `SCOPE.md`, `C3-TERMS-FOLLOWUP.tsv`;
- the methodology folder: `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`;
- the copy's `tmp/tools/term_concordance.py`;
- my scratch `ctx-T03/T05/T07/T09/T10.txt`.

**Bash commands** (absolute paths; COPY = `…/review/CONSOLIDATION-S0453-S0477/BOOK-UNDER-REVIEW`):
1. `mkdir -p <scratch>`; `ls -la` on the three copy tool files, named one by one.
2. `python3 -I COPY/tmp/tools/term_concordance.py …/C3-TERMS-FOLLOWUP.tsv --out <scratch>/c3-followup-list.md`, then the same command with `--count`; `cat COPY/tmp/tools/book_synonyms.tsv`.
3. Python (`-I`, stdin) parsing the list and writing `inscope.txt`. Python extracting the context windows: it read only the copy files named in the list, by path, from `COPY/06-theory`.
4. `grep -o 'manuscript/chapter_09/09\.1[38]…'` on my scratch list, a regex on file content, not a file glob.
5. Reads with `sed -n` and searches with `grep -n`, every file named by full path:
   - `09.13` L55–62; `09.18` L60–75, plus a grep for "tombston|not attested|(v)|9.18.5|9.18.7";
   - `08.102`: grep for "C4|no counterpart", L50–60; `08.106`: grep for "C2|warrant", L44–52, grep for headings; `THEORY-MAP.md`: grep "warrant", L500–510, L345;
   - `08.37` L22–30; `08.20` L1–4 and L46–54; `08.99` L56 and L71; `08.35` grep "revision"; `08.12` grep "CON-0196";
   - `08.31` grep "C6", L108–120; `08.110` and `08.131` headings; `08.42` L29; `10.02` L55–62 and L160–168; `09.15` grep "G3".
6. Corpus: a grep for `S0310` in `…/corpus-access/CORPUS-ALLOWED.tsv`; `sed -n 1318,1356p` on S0310 (`docs/knowledgeos/brainstorming/20260822-143217-benchmark-verification-reinterpreted-knowledgeos-v1-1-layers.md`), which is on the allowed list.
7. The lane tool: `sed -n 1,30p tmp/tools/inbound_citations.py`; from the lane root, `python3 -I tmp/tools/inbound_citations.py --root COPY "§8.37 C1" "§8.20 C1" "§8.31 C6" "§8.106.3" "§8.110.3" "§8.131 C3" "§10.2.2" "§8.12 C2" CON-0196` (to `<scratch>/r3.txt`), then `--root COPY "§8.42 C2"` (to `r3b.txt`). Both used `--root` from the first call.
8. `grep`, `awk` and `sed` over `r3.txt` and `r3b.txt`; a `grep -c` count of §8.121–§8.131 lines over `ctx-*` files.

**Deviations:**
- `grep -c … $S/ctx-T0*.txt $S/ctx-T1*.txt` used a shell wildcard over **my scratch files only**, not book or corpus folders. It is disclosed here; nothing rests on it beyond the count of 90.
- The harness saved one oversized tool output to `~/.claude/projects/…/tool-results/b7vfw3ea3.txt`. I did not open it; it duplicates `r3.txt`.
- I opened nothing in `00-access/`, no working chapter file or map, no `02-FILES.jsonl`, and no git history. I wrote nothing in the repository; I also left an unused stub, `<scratch>/ctx.py`.

Scratch directory: /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons0453-e/ (`c3-followup-list.md`, `inscope.txt`, `ctx-T03.txt` … `ctx-T10.txt`, `r3.txt`, `r3b.txt`).
