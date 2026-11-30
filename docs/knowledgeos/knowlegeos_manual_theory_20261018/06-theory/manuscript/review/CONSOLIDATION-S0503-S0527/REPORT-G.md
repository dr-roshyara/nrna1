CONSOLIDATION S0503–S0527: REPORT G

**Starting-context disclosure (D-T1).** Shown to me at the start:
- The user's global CLAUDE.md (notes on the Anthropic SDK and models).
- The project CLAUDE.md (an overview of the PublicDigit voting platform).
- `.claude/CLAUDE.md` (the EP-01 engineering process, the DDD operating loop, the documentation and session rules).
- A git status snapshot on branch `election-flow-updated`, listing modified and untracked files, among them KnowledgeOS paths.
- Five recent commit subjects, three of them `docs(knowledgeos)` commits on extraction efficiency and rule optimisation.
- System reminders on tool use and on the hand-back.

None of this was used for any verdict. The project rules (EP-01, session logs, plans, the freeze) were not applied, because this is a read-only review. I did not use the git status to open, search or infer any file.

## Part 1: what was searched
- **Concordance tool.** I ran the copy's own `BOOK-UNDER-REVIEW/tmp/tools/term_concordance.py` (it is present) on `C3-TERMS.tsv`, writing to scratch `…/cons0503-g/c3-list.md`. It searched 277 files and listed 708 lines.
- **Reading.** Every listed line was read in the copy. A scratch script printed, for each match, about 260 characters either side within the full source line. Where that was not enough I read the surrounding lines of the file.
- **Definition homes read in the copy:**
  - §9.18 L50–100, L140–155, L178–240, L265–280;
  - §9.20 L69–120;
  - §9.16 L88–96;
  - §9.10 L30–36, L64–72;
  - §8.35 C1–C4;
  - §8.139 C2 and its ledger L1–L4;
  - §9.17 L160–166, §9.21 L82–88, §9.19.6;
  - `chapter_10/TODO.md` L20–26;
  - `08.99` L220, L223, L228.
- **Corpus source.** S0421 L860–906 (on the allowed list; sha256 matches the list), to check the one correction against its source.

## Part 2: what was confirmed

**Terms**

| Term | Count | Consistent | Ambiguous | Inconsistent | Qualified | False positives |
|---|---|---|---|---|---|---|
| T01 contested | 208 | 139 | 7 | 0 | 14 | 48 |
| T02 content-derived identity | 66 | 56 | 0 | 0 | 5 | 5 |
| T03 sufficient state | 34 | 23 | 1 | 0 | 7 | 3 |
| T04 preservation unit | 10 | 10 | 0 | 0 | 0 | 0 |
| T05 monotone | 98 | 39 | 2 | 0 | 35 | 22 |
| T06 unrecorded / stated inputs | 65 | 51 | 0 | 0 | 14 | 0 |
| T07 rule version | 67 | 56 | 1 | 0 | 10 | 0 |
| T08 regime | 57 | 45 | 0 | 0 | 5 | 7 |
| T09 generic clause | 24 | 16 | 2 | 0 | 6 | 0 |
| T10 consistency boundary | 44 | 41 | 2 | 1 | 0 | 0 |
| T11 placed in the kernel | 20 | 16 | 0 | 0 | 1 | 3 |
| T12 subdomain class | 15 | 15 | 0 | 0 | 0 | 0 |
| **Total** | **708** | **507** | **15** | **1** | **97** | **88** |

**How I marked**
- **Qualified:** the use states its own sense, or records a homonym or a correction, and that sense is coherent. Examples: "CE* not monotone in the record"; "Req monotone in M"; the §8.67.3 monotone fail-safe; the "rule version" of a governed rule in Ch. 1, §9.5 and law 27; the withdrawn "unrecorded input (the identity link)" lines carrying their S0403–S0427 W-01 notes.
- **False positives:**
  - ordinary "contested" (disputed);
  - source labels such as CONTESTED and "dense, monotonic" sequence numbers;
  - "evolution, enforcement and lifecycle regimes" in Ch. 0, Ch. 1 and Ch. 3;
  - "placed in the kernel" said of CE, not g1;
  - one filename.
- **Recorded homonyms were checked** and every use follows its section's recorded sense:
  - "contested" (T10-21 (4); §8.88 C2 (iv); §8.102 C2);
  - "regime" (§8.143 L45; §8.142 L49; §8.138 L54);
  - "monotonic" (§8.142 L52).

**Inconsistent use**

| file:line | Use | Correction | Note text | R3 lines |
|---|---|---|---|---|
| §8.110 L42 (C1, "open in the book too") | "the smallest consistency boundary (§9.19.6, for a fixed pool)" | §9.19.6 is about the well-posedness of a minimal kernel (a set of mechanisms over a fixed pool); it is not a DDD consistency boundary. The source's question is a DDD one: S0421 L863–865, under "### DDD", "What is the smallest consistency boundary?" (verified). The book's home is §8.91 C1 (decided boundaries K4 and K6; batching left open as U3 (b)), with §8.139 C2 agreeing in direction. | "(R3, consolidation S0503–S0527, G: the source's question is DDD (S0421 L865). Within D the book's consistency boundaries join a check to its append, per grant and per designation (K4, K6; §8.91 C1). Whether several entries form one step is batching, U3 (b), open. §9.19.6 concerns a minimal kernel over a fixed pool, a different question.)" | `inbound_citations.py --root <copy> "§8.110 C1"`: 2 claim citers (§8.111 L3, L59) and 14 section-only. I read both claim lines; neither uses this item. By search, §8.102 L45 ("§8.91 C1 left the smallest consistency boundary unresolved") agrees with the note. No dependent result. Severity: normal. |

**Ambiguous uses**

| file:line | Use | Recommended note |
|---|---|---|
| §8.121 L46 | "one live, authorised refutation makes it 'contested'" | "('live' here means surely live; with a refutation only possibly live, g1 gives U, §9.18 L66–68; as C2 L91 after S0453–S0477 B-05)" |
| §8.128 L107 | "one live refutation makes it 'contested' (§8.121 C2)" | the same note |
| §8.49 L75 | "contradictions do not become corruption" placed under "contested" | "(for evidence on one item only; a conflict between items has no recorded state, §8.42 C5, §8.36 C4 (ii))" |
| §8.131 L44, L100 | "disconnected regions as contested content" | "(g1's class for evidence about one item, §9.18 L67; conflicting adoptions coexist, §8.35 C4 (i-a); as C3 L119)" |
| §9.19 L68 | "outside Req, contested" | "(disputed: its falsifier is close to being met; not g1's class, §9.18 L67; cf. T10-21 (4))" |
| §10.2 L60 | "? = contested" | "(? = disputed in the sources; not the evidential class, T10-21 (4))" |
| §8.94 L51 | "the record is a sufficient state (§9.20 Th1)" | "(for Req's core, within Th1's premises and scope, §9.20 L118)" |
| §8.143 L49, L61 | "history monotonic, projections not" | "(for identity and D's fields, as C1's body and §8.142 C1 state)" |
| §8.113 L60 | "the rule version is a query input u (§9.10 L33)" | "(homonym: here the version of a governed rule an act refers to, §1.17.5; in D the nearest input is the parameter version u of θ(u); whether an act records it is E1/U4, open, §9.19 L116, L399; not g1's version g, §9.18 L60)" |
| §9.21 L86; Ch. 9 `TODO.md` L28 | generic clauses listed as "store, attestation, integrity result, removed_by" | "(here the per-entry fields that carry record-level clauses; removed_by is removal's field, a record-level clause, §9.18 L270, not in §9.18 L232's list)" |
| §1.16 L23; §8.23 L45 | grant records "inside the same consistency boundary as the claims" | "(the book's decided boundaries join a check to its append, per grant and per designation, K4, K6, §8.91 C1; none is per claim, §8.96 C1; within D grants and adoptions are entries of one designated record, §9.17)" |

R3 was also run for the claims carrying these notes. The citer counts are recorded at scratch `…/cons0503-g/r3.txt`:
- §8.121 C2: 24 claim citers;
- §8.128 C3: 12;
- §8.131 C3: 11;
- §8.49 C5: 3;
- §8.23 C1: 3;
- §8.113 C4: 1;
- §8.94 C3: 0.

None of those citer lines was read to judge dependence; these are notes, not corrections.

## Part 3: found outside the list (one line each, not reviewed)
- **CE's placement may be stated two ways.** §9.16 L329 says "CE is not placed in the kernel". §8.142 L82 and §8.143 L70 say "where CE sits is open (F22's row)". §9.16 L439 qualifies this as "under R4a it is not; other questions open". Possible drift in CE's placement status (for reviewers C and E).
- **"unrecorded inputs" has two scopes.** §9.18 L58 defines standing's three (covers, θ, the identity link). §10.5 L246 B-02, `10.SUMMARY` L34 and §10.4 L65 add the purpose and g as unrecorded inputs of a kernel answer. I marked these qualified; a cross-note at §9.18 L58 would join them.
- **Out of scope:**
  - §8.92 L52 flags §9.18 L151 ("The rule is W's", version g) as stale since U2 (reviewer C).
  - `08.99` L228 (§8.140 settled, dated 2026-11-29) stands after L226 (dated 2026-11-30): the rows are out of date order (reviewers D and E).

## Coverage
- **Judged:** all 708 lines, T01–T12. **Not judged:** none.
- **Limits:**
  - Lines were read in a window of about 520 characters around each match, opened further only where needed. A few very long index rows were not read whole.
  - The concordance is lexical; uses by paraphrase are not found.

## Mechanical checks
- **R1** (`register_home_check.py --root <copy>`): 244 rows, 0 flags.
- **References** (`mechanical_checks.py --root <copy> --files 08.110`): 163 resolved, 0 unresolved, 0 duplicates.
- **R2** (`--scope 08.110`, run on the copy): it lists only tier-D ordinary words. **Not judged**, because commission G names no sections and §8.110 is outside it. Reported for completeness only.
- **Not run:** the quotation check and R2 over all sections, because my commission has no section scope.

## Summary
1. All 708 concordance lines were judged, none sampled: 507 consistent, 97 qualified, 88 false positives, 15 ambiguous, 1 inconsistent.
2. The recorded homonyms ("contested", "regime", "monotonic") are followed wherever they are recorded.
3. The one inconsistency: §8.110 L42 homes the source's DDD "smallest consistency boundary" at §9.19.6 (a minimal kernel). It belongs at §8.91 C1 (K4, K6; U3 (b)). Checked against S0421 L865. No dependent claim was found.
4. The main ambiguity clusters:
   - "live" written for "surely live" in two plain-language g1 statements that the S0453–S0477 B-05 repair did not reach;
   - "contested" used as a status word in two tables, against T10-21's separation of the names;
   - an unrecorded homonym of "rule version" (a governed rule's version against g1's g) at §8.113 L60;
   - "generic clauses" used both for clauses (§9.18 L232) and for per-entry fields including removed_by (§9.21 L86).
5. T04, T11 and T12 are fully consistent.
6. These are measurements. Nothing here changes a result; each recommended note waits on the Professor's settlement.

Process independence: I wrote this report on my own and saw no other reviewer's report.

**Index against decision record (REVIEWER-NOTE item 2):** I did not have the decision record, so I could not compare it with the index, and I noticed no difference.

## Files opened and commands run
**Files opened (read):**
- `…/CONSOLIDATION-S0503-S0527/REVIEWER-NOTE.md`, `COMMISSION-G.md`, `SCOPE.md`, `C3-TERMS.tsv`.
- `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.
- Copy files: every file the concordance listed, at the listed lines, through the context script. Further parts read of:
  - `09.18` (L50–100, L140–155, L178–185, L200–240, L265–280);
  - `09.20` (L78–120);
  - `09.16` (L88–96);
  - `09.10` (L30–36, L64–72, plus a grep for Q4);
  - `08.35` (L42–90, plus a grep);
  - `08.139` (L102–112, L133–137, plus a heading grep);
  - `08.121` L44–47 and a grep;
  - `08.128` L107;
  - `09.19` L60–70 and §9.19.6;
  - `09.17` L160–166;
  - `09.21` L82–88;
  - `08.113` L58–62;
  - `08.103` (grep);
  - `08.110` L1–6, L40–43 and a grep;
  - `08.111` L3, L59;
  - `08.102` L45;
  - `08.91` L40–41;
  - `08.99` L220, L223, L228 and a grep for 8.140;
  - `chapter_10/TODO.md` L20–26.
- `CORPUS-ALLOWED.tsv` (first two lines; the S0421 row via awk).
- S0421 `docs/knowledgeos/brainstorming/kernel/20260824-010419-knowledgeos-multi-lens-brainstorming-synthesis-dossier.md`, L860–906, plus sha256sum.
- Tool headers: the copy's `term_concordance.py` (grep), and the lane's `inbound_citations.py` L1–40, `undefined_terms.py` L1–25, `mechanical_checks.py` L1–20.

**Commands run:**
- `ls` of the consolidation folder (top level only; it showed BOOK-UNDER-REVIEW and the commission files), and `ls` of named tool files.
- The copy's `term_concordance.py C3-TERMS.tsv --out <scratch>/c3-list.md`.
- Scratch scripts `ctx.py`, `tally.py` and `marks.py`, which read the copy files named in the concordance output.
- `inbound_citations.py --root <copy>`, in this order:
  1. "smallest consistency boundary" (my first call; returned 0, because the tool takes claim IDs, not phrases);
  2. `--help` (with `--root`; treated as a target);
  3. §8.110 C1, §8.128 C3, §8.49 C5, §8.113 C4, §8.23 C1, §8.94 C3, §8.143 C1, §8.121 C2, §8.131 C3, §9.21, §9.19, §10.2, §1.16.
- `register_home_check.py --root <copy>`.
- `mechanical_checks.py --root <copy> --files <copy>/…/08.110-….md`.
- `undefined_terms.py --root <copy> --no-corpus --scope 08.110`.
- Greps, seds and awks on the scratch outputs and on the named copy files listed above.

**Access:**
- **No file from REVIEWER-NOTE item 5 was opened:** no working chapter files, no `00-access/`, no `02-FILES.jsonl`, no other review folders, and no git history.
- **Possible minor deviation:** the `ls` of the consolidation folder listed directory names, BOOK-UNDER-REVIEW among them, but none of the book's contents. Disclosed here.

## Appendix: every non-consistent mark (#n = the line's position in the concordance list; every line not listed is consistent)
- **T01**
  - **Ambiguous:** §8.49 L75; §8.121 L46; §8.128 L107; §8.131 L44, L100; §9.19 L68; §10.2 L60.
  - **Qualified:** §8.00 L104; §8.51 L89; §8.88 L44; §8.91 L51; §8.92 L93; §8.93 L70; §8.102 L36; §8.103 L34; §10.3 L73; §10.99 L18, L21, L23; Ch. 10 `TODO.md` L26; THEORY-MAP L263.
  - **False positives:** §0.02 L74; §1.11 L60, L80; §1.13 L40; §1.99 L34, L50; §3.03 L57; §3.07 L31; Ch. 3 `TODO.md` L25; §8.04 L38; §8.07 L63; §8.09 L54, L99; §8.10 L39, L42, L93, L99; §8.65 L115; §8.70 L122; §8.87 L49; §8.88 L19, L39, L66, L79; §8.89 L83; §8.90 L61; §8.91 L16, L25, L44, L107; §8.92 L49; §8.93 L31, L68; §8.94 L57, L90; §8.106 L115; §8.124 L47, L53; §8.127 L18; §8.140 L28; §9.06 L205, L249; §9.09 L79; §10.2 L165; THEORY-MAP L357; CONCEPT-REGISTER L16, L44, L154.
- **T02**
  - **Qualified:** §8.00 L69; §8.53 L94; §8.64 L180; §8.99 L220 (a draft record, corrected at L228); THEORY-MAP L228.
  - **False positives (source wording):** §8.34 L52, L54; §8.53 L25, L34, L42.
- **T03**
  - **Ambiguous:** §8.94 L51.
  - **Qualified:** §8.129 L34; §8.130 L31; §8.131 L3, L49, L64; §8.132 L89; THEORY-MAP L305.
  - **False positives:** §8.131 L22, L57, L59.
- **T05**
  - **Ambiguous:** §8.143 L49, L61.
  - **Qualified:** §1.14 L22, L232; §2.03 L72; §8.32 L25, L99; §8.67 L119, L152; §8.68 L3, L22, L78, L140; §8.71 L22, L114; §8.76 L67; §8.77 L62, L160; §8.142 L52; §9.01 L37, L111, L114, L117; §9.07 L113; §9.09 L50; §9.11 L105; §9.13 L277, L300; §9.16 L80, L169, L367, L395, L425, L492; §9.23 L41; §10.5 L228; CONCEPT-REGISTER L195.
  - **False positives:** §8.07 L46; §8.09 L40; §8.16 L105; §8.17 L70; §8.18 L52; §8.19 L42; §8.20 L214; §8.21 L120; §8.30 L42, L45; §8.41 L81; §8.112 L81; §8.128 L135; §8.142 L41, L73, L125; §8.143 L66; §9.06 L163; §9.13 L179, L302, L318; CONCEPT-REGISTER L178.
- **T06**
  - **Qualified:** §8.00 L119; §8.89 L41; §8.104 L20, L64; §8.107 L76; §8.108 L38, L46; §8.109 L34; §10.5 L246; 08.SUMMARY L69; 10.SUMMARY L34; THEMES L28; THEORY-MAP L278, L283.
- **T07**
  - **Ambiguous:** §8.113 L60.
  - **Qualified:** §1.14 L438; §1.17 L131; §2.09 L69; §8.12 L175; §8.103 L79; §9.11 L64; §9.19 L116, L133, L399; §10.4 L62.
- **T08**
  - **Qualified:** §8.99 L226; §8.138 L54; §8.142 L49, L96; §8.143 L70.
  - **False positives:** §0.04 L20, L22; §1.11 L42; §3.02 L29; §8.126 L111; §8.137 L141; §8.143 L126 (a filename).
- **T09**
  - **Ambiguous:** §9.21 L86; Ch. 9 `TODO.md` L28.
  - **Qualified:** §8.143 L95; §9.20 L31, L49; §9.21 L106, L111, L144.
- **T10**
  - **Inconsistent:** §8.110 L42.
  - **Ambiguous:** §1.16 L23; §8.23 L45.
- **T11**
  - **Qualified:** §9.19 L114 (marked stale).
  - **False positives:** §8.130 L98; §9.16 L329, L439 (said of CE).

The full per-line list with concordance numbers is at `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons0503-g/marks.txt`.
