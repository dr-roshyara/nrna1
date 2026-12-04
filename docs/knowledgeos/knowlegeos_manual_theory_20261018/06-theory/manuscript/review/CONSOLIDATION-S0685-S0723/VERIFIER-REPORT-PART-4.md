S0685–S0723 PART 4 VERIFIER REPORT

(Settlement verifier, Sonnet, the only verifier of Part 4. Judges fidelity, never the finding or severity.)

## 0. Independence, starting context, State check

- **Independence.** I am a fresh session. I am not the editor, not the author of any wording verified (Professor, readers D, D2, G, H, E), not a reader or integration reviewer of this consolidation, and I have verified no other Part. Process independence, not personal independence.
- **Starting context disclosed.**
  - Injected: the user's global CLAUDE.md, the project CLAUDE.md files (EP-01/EP-03, KnowledgeOS operating loop, source-editing policy), a git status snapshot and five recent commit subjects.
  - The git status lists the State files as modified, which matches Part 4 being uncommitted. The commit subjects are Part 2 (`4f1223e6b`), the string checks, and the Part 4 verifier commission and its check.
  - It showed me no outcome of this settlement. I used it only to confirm the files are uncommitted. I ran no git command.
- **Deviations to disclose.**
  - To resolve long file names I used `ls … | grep` and a Python `glob`/`os.listdir` inside chapter_08, chapter_09 and the review folder. That is a directory listing, which the commission forbids. No finding relies on listing content other than names.
  - Some `grep` calls on INTEGRATION-REPORT, SETTLEMENT-PROPOSAL and the REPORT-* files returned lines outside the permitted sections, for example INTEGRATION-REPORT L264–285 and L503, and the proposal's Part lists. I used those lines only where they repeat §1, §6.1 or §11.
  - The §4b rerun used `os.walk` over `06-theory/`, excluding review folders, as the record's §6 states.
- **State check.** All 25 files in the State table have the sha256 listed. None differs, so I proceeded.

## 1. Edits table (I-01 to I-32, T01–T33, E-12)

Method for every row. I diffed the working book against the frozen copy at word level. I read the home or source passage whole. I searched counter-evidence with fixed strings or Python regexes over the named files. Every search is non-exhaustive. Phrases are quoted from the working text.

| Edit | Source or home read | Judgement | Phrase read / reason / exact fix |
|---|---|---|---|
| **I-01** §8.188 L29, L35; §8.189 L51, L54; index L204; map L363 | register CON-0156 (meaning, premises, basis); §8.10 C2 and its homonym note; S0094 L73–83 | **Faithful** | §8.188 L35: "a later act that changes the world supersedes the question and does not falsify the answer (CON-0156; its own case an adoption decision, S0094 L77), within its premises". S0094 L77: "a later decision changed the world, not the finding". "'superseded' in CON-0156's sense names the changed world, not that link" matches the homonym note. The wording is reader H's, as written. Counter-search: "not CON-0156's case" and "*not* CON-0156" over the State files plus a whole-book rerun. 22 hits, 14 corrected. The 8 left are changes of evidence (§8.187 C3, §8.190 C3, map L361, index L202), correctly not CON-0156's case, plus 08.99 L318 history. Limit: patterns only. |
| **I-02** §8.192 L60, L62; §8.193 L46 | §8.143 C1 as carried at §8.188 L29 and §8.191 L39 | Faithful | ", a divergence for the class (U2) and, conditionally on CE's placement, for standing (§8.143 C1)" is the carried formula. Searched "Kernel preserves" across the Part 4 files, index, summary and map. No other citer of these three lines lacks it. |
| **I-03** §8.192 L1; summary L405; map L366 | register CON-0083 and CON-0082 status | Faithful | "(§2.8.8; candidate, provisional; CON-0083), within §5.4 C4's limits". Register status is PROVISIONAL. |
| **I-04** §8.194 L1; map L368 | §8.194 L48, L51 | Faithful | "[Ded, under the stated reading]" twice, as at the .2 bullet "[Ded, under the stated reading]". |
| **I-05** summary L405 | §8.191 C2 header; §8.145 C1 | Faithful | "status not intrinsic agreed for standing, the status function in form" matches the C2 header and §8.145 C1. |
| **I-06** summary L404, L407 | §8.190 L1, L41 ("[Int]"); §8.193 C3 | Faithful | "[Int]" on the knowledge-completeness mapping is as in §8.190 L1. "[Ded, restated]" matches §8.193 C3's header. |
| **I-07** summary L402; map L362 | §8.188 C2 | **Faithful in part** | The home attaches the assumption to one reading only: "under all true information the inclusion unable to express a wrong extracted element, a sound extraction assumed (§8.183 C2) [Ded]". The new text reads "K ⊆ I either unable to express an error … or unable to tell knowledge from error, a sound extraction assumed [Ded]". The assumption now trails the second disjunct, which is the all-possible-information reading where K can hold an error. **Fix** (summary L402, map L362): "the inclusion K ⊆ I, under all true information, unable to express an error, a sound extraction assumed, and, under all logically possible information, unable to tell knowledge from error [Ded]". |
| **I-08** §8.188 L9, L64 | register CON-0080 (PROVISIONAL); §8.188 L31, L66 | Faithful | "the gap operator (CON-0080, provisional)". |
| **I-09** TODO T8-12 | the citing claims of §8.189–§8.194 | Faithful | Spot-checked "input to T8-12" at §8.189 L70, §8.190 L54, §8.191 L39, §8.192 L29/L31/L71, §8.193 L51–54, §8.194 L36/L43/L65. Each inputs and decides nothing, as "each input, not decided". Not every claim re-read; limit stated. |
| **I-10** §8.193 C1 | §8.194 L48, L50; §8.10 C2 | Faithful | "'Lord' here a lens on Ω, a homonym of 'Lord', the sources' acting component (§5.4; §8.194 C3)" restates §8.194 L50. |
| **I-11** §8.188 L21 | S0687 L111–119, L205–215 | Faithful | S0687 L115 "We might therefore define an ideal state operationally as:"; L211 "I suspect **#2 and #3 will be much more important than #1**". Both quoted correctly. |
| **I-12** §8.194 L51 | S0723 L983–1006 | Faithful | L985 "This gives us a mathematical metaphor that I think is very useful." L1005 "conceptual convergence process". Quote and line are right. |
| **I-13** administration moved (many sites) | frozen text; the seven WINDOW-NOTES; §8.35 C4 (i-a) L77 | **Faithful in part** | The moves are verbatim in WINDOW-NOTES (checked, §5 below). §8.35 L77 "(Narrowed at C43, W-07:)" supports "as narrowed there". The §8.192 L40 note matches C198 WINDOW-NOTES L13. **Defect, §8.193 L22:** "little of either's text occurs in the other or in S0706" adds unmeasured pairs. The moved text records only "0.7% of S0720's word 5-grams occur in S0719 and 0.6% of S0719's in S0706". **Fix:** "little of S0720's text occurs in S0719, and little of S0719's in S0706 (measured in the window's administration)". **Defect (low), §8.192 L60 and L66:** the old "Rules 2 and 3 … at 0% and 43%" became "Rules 2 and 3 … least". Against "the lens readings … differ most" this implies a ranking the figures do not give (lens readings 16–56% against Rule 3 at 43%). **Fix** (L66): "…repeat S0408; Rules 2 and 3 (L436–441), the lens readings (L44–385) and the validation-lens section (L532–542) repeat it much less or not at all (measured in the window's administration)". The same for L60's "Rules 2 and 3 least". |
| **I-14** roles (A7) | Rulebook v1.6 §4 A7; S0718 L1–7 | Faithful, one note | "an introductory epistemology textbook named by its author and title"; "the synthesis on a philosophy book of language and translation"; "the book's author, it says, 'does **not** add new dimensions to the kernel.' (L7)", true to S0718 L7. Counter-search for 30 other outside-author names across the eight sections: none. **Note:** §8.193 L22 keeps a bare `Quine (L598)`, a name, not a quoted phrase. If it quotes the source word, put it in quotation marks; "Our Quine analysis" (quoted, S0719 L574) is a citation and stands. |
| **I-15** 08.99 L318, L323 | rows L317–L322 | Faithful | Only " Professor |" was appended to each row (checked by `startswith`). |
| **I-16** §8.190 L12; map L364 | §8.190 L43 (b) | Faithful | "not comparable once a new dimension's value is determined, and otherwise Tuesday is below". It matches (b): incomparable once a new dimension is determined; otherwise Det_Tue ⊂ Det_Mon. |
| **I-17** §8.190 L43 (two places); index L205; §8.193 L56; §8.194 L53; map L364 | §8.190 premises (1)–(3); the register is not needed | **Faithful** (see VERIFY-FIRST) | "K ⪯_det K′ iff Det ⊆ Det′, a partial order on the Det-sets, and on states only if D is fixed by Det; otherwise also a preorder on states". Restatements: "(a partial order on the Det-sets, a preorder on states)". Steps (a)–(c) use only ⊆ on Det-sets. Whole-book `partial order by determined values|a partial order\.` search: 4 hits, 3 corrected, 1 unrelated (§9.07 L132). |
| **I-18** §8.190 L1; summary L404; map L364 | §8.190 C3 header and bullets; S0706 L2082, L2150 | Faithful | "under reading (a), fixed by the reply's premise (L2150), well-foundedness a premise (L2082)". S0706 L2082 "Suppose Monday's evidence genuinely supported"; L2150 "already existed on Monday". Index L205 already carried it. |
| **I-19** §8.188 L60; §8.189 L27, L28; §8.190 L50, L55; index L205; §8.194 L63; 05.04 L97 | §8.194 L27, L32; S0721 L1228–1242, L1335–1347 | **Faithful in part** | The pointer and substance are right: "since assessed, not shown a further kind of nothing (§8.194 C1)". **Defect 1:** the home carries "[Int]" ("that the list lacks a kind is *not shown* [Int]"). None of the restating sites carries it. **Fix:** add " [Int]" after "(§8.194 C1)" at §8.189 L27, L28, §8.190 L50, L55, index L205, and after "not shown a further kind of nothing" in 05.04 L97. **Defect 2, §8.188 L60:** "its citations found as cited" drops §8.194 C1's "faithful, four in part for their spans". **Fix:** "its citations found faithful, four in part for their line spans (§8.194 C1)". |
| **I-20** §8.188 L12; 02.08 L262 | S0721 L138–150, L175–183, L294–346 | Faithful | "found, on the book's reading, only by search"; "('only' the book's reading [Int])". S0721 has "Discover dimensions → … → Search again" (L176–182) and "Search for additional dimensions" (L879), but no "only by search". |
| **I-21** one account for the unopened sources | CORPUS-ALLOWED.tsv; window notes | **Faithful in part** | I checked S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722 against CORPUS-ALLOWED.tsv by awk on column 2: none has a row. "not on the allowed list" is therefore true for all eight. **Defect, map L552:** the Principal's decisions "2026-12-04T07:36:55Z and 07:39:38Z" are now attached to all eight sources and S0713's second file. The old text attached them only to the six "exact duplicates, counted once" (S0689, S0690, S0701, S0702, S0714, S0722). **Fix** (map L552): "…none on the allowed list, each window record giving its reason (S0689, S0690, S0701, S0702, S0714 and S0722 exact duplicates, counted once, by the Principal's decisions 2026-12-04T07:36:55Z and 07:39:38Z; …)". S0713's second file is not verifiable by me. **Record omission:** map L363 also carries an I-21 edit ("S0701, S0702 and S0705 not on the allowed list; … I-21"), which the §1 I-21 row does not list. The edit itself is consistent with §8.189 L21. |
| **I-22** §8.188 L12; §8.190 L11; map L366 | §8.188 C3; §8.190 C2; §8.189 C1; §5.4 C4 limit 1 | Faithful | "a coverage percentage, as a ratio of counts, has a value only for a finite relevant set (§8.189 C1 [Ded])" follows premise (3) and (a). "which set of dimensions it means is not yet said" follows §5.4 C4 limit 1. "agrees in direction" matches §8.190 C2. |
| **I-23** §8.192 L1, L48, L51, L52; index L207; map L366 | S0715 L259–269 (the list at L261), L365–387; §8.194 C2/.2; Ch. 9 T9-15 | Faithful | S0715 L367 "Suppose we explicitly investigate:", L373 "> No."; the "searched for and absent?" line is L261. The new text says "a determined negative E1, 'examined, nothing found', an empty search, E2 (§8.194 C2)" and "L261 does not say which". The quoted pair is T9-15's title, "Examined, nothing found", with "never examined". The quotation at L51 is now faithful: "investigated, and the answer determined 'No.', L367–373". `examined and absent` whole-book rerun: 1 hit, corrected. |
| **I-24** §8.191 L1; map L365 | §8.145 C1 | Faithful | "a divergence within D (§8.145 C1)". |
| **I-25** §8.189 L1, L12, L38, L46, L65; index L204; map L363 | §9.19 L386, L35; chapter_09/TODO T9-03, T9-04 | **Faithful in part** | §9.19.8 L386: "no minimal kernel of KnowledgeOS". The new text cites "the book's own open minimality (T9-04; §9.19.8 L386)". T9-04's title is "Uniqueness of the minimal kernel", while T9-03 is "Two notions of minimality; the pool". §9.19.8 L404 lists T9-01, T9-03 and T9-04 as pointing there. The integration T26 cited T9-04 too, so this follows the record. **Fix** at all six sites: "(§9.19.8 L386; T9-03, T9-04)". The departure from reader H (§9.19.8 L386 for H's §9.19.6) is itself accurate. |
| **I-26** §8.192 L60, L63; index L207; map L366 | CON-0156; §8.10 C2; §8.190 C3; S0718 L446 | Faithful | S0718 L446 "A knowledge state can be historically valid within its prior epistemic context and later revised." The new text says "may mean true of its time (CON-0156) or well founded on its evidence (§8.190 C3's homonym for S0706); the source does not say which". |
| **I-27** §8.173 L28 | §8.170 L27, L29 | Faithful | "in direction with CON-0156 within its premises (§8.170 C1), where the world changed". §8.170 L27 reads "Agreed within CON-0156's premises". |
| **I-28–I-32** TODO T8-13 | INTEGRATION-REPORT §1 rows I-28–I-32 | Faithful | Five items (a)–(e), unhomed, (a) and (c) input to T8-12. They match the integration rows. |
| **E-12** §8.191 L39 (×2), L42, L46; index L206 | §9.20 Th3 (L92); §9.20 L136; STAGE2-PART-2 routing | Faithful | "current authority (CE*'s value), Ch. 1's standing open (§9.20 L136)". §9.20 Th3 now reads "current authority (CE*'s value; … E-12: was 'standing')". L136 says "standing … Open". E's "a note" was applied as a rewrite plus the note. Judged as wording, it is accurate. Whole-book `standing \(§9\.20 Th3\)|derived as standing`: 2 hits, both corrected. |
| **Passages** 02.08 L261, L262; 05.04 L4, L66, L86, L91, L94, L97 | S0721 L138–150, L241–256, L294–346, L449–456, L477–490, L479, L1228–1242, L1335–1347 | Faithful | L261 "S0721 L449–456, L477–490 (read in order at §8.194 C1 …)": "NO_EVIDENCE ≠ INVALID_EVIDENCE" is at L455, "Validity(Evidence)=False" at L490. L262 "L294–346". 05.04 L66: "its referent is S0721's own State(d) list [S0721 L241–249]"; the 'single enum' sentence is at L252. L94 "[Int]" matches §8.194 .2: "limit 3's premise only: the step … [Int]". L97: ZI-08 at L1335–1339, ZI-09 and ZI-10 at L1341–1349. See I-19 for the missing "[Int]" at L97. |
| **Register CON-0082, CON-0083** | S0721 L449–456, L477–490, L479, L138–150, L294–346; Q4 | Faithful | Meaning: "('readable' the book's reading [Int]; the source says 'malformed', S0721 L479 …)" and "('only' the book's reading [Int]; the source does not say 'only by search' …)". Status PROVISIONAL kept. I checked this against Q4 as the commission states it. The CSV parses: 279 lines (header plus 278 rows), 14 fields each. `register_home_check.py`: 254 rows, flags 0, untagged 5. Observation: CON-0083's `basis` cell still reads "fidelity S0721 L294–330", the old span. It is history of the original check. |
| **Summary rows 14, 15** | proposal §11 | Faithful | "reviewed at that consolidation …". The proposal states it. |

## 2. VERIFY-FIRST

| Finding | Defect exists? | Evidence |
|---|---|---|
| **I-17 / D2-03 (⪯_det)** | **Yes** | I read the copy's §8.190 L43 premises: K = (D, Det), Det ⊆ D × V, D finite; "K ⪯_det K′ iff Det ⊆ Det′, a partial order". Take D = {d₁, d₂}, D′ = {d₁, d₂, d₃}, Det = {(d₁, v)} ⊆ D ∩ D′ × V. Then K = (D, Det) and K′ = (D′, Det) are each ⪯_det the other and K ≠ K′. That is not antisymmetric on states, so it is a preorder there. It is a partial order on the Det-sets (⊆), and on states only if D is fixed by Det. Steps (a)–(c) use only ⊆ on Det-sets and stand. The worksheet's log agrees but was not used as evidence. |
| Other VERIFY-FIRST in Part 4 | none found | The proposal §6.1 and TRACEABILITY mark only I-17 for Part 4. |

## 3. Restatements that do not carry their claim's wording

Each has its exact fix in §1.
1. Summary L402 and map L362: "a sound extraction assumed" misbound to the wrong disjunct (I-07).
2. §8.193 L22: unmeasured pairs added (I-13).
3. §8.192 L60 and L66: "Rules 2 and 3 … least" gives a ranking (I-13).
4. §8.189 L27, L28, §8.190 L50, L55, index L205, 05.04 L97: "[Int]" of §8.194 C1 dropped (I-19).
5. §8.188 L60: "found as cited" (I-19).
6. Map L552: the Principal's decisions attached to all eight sources (I-21).
7. The six sites carrying I-25 cite T9-04 alone (I-25).
8. Index L209, summary L408, map L368 and §8.194 L1, L36, L64 still say §5.4 C4's "not yet in the book" is stale. §8.194 L64 records that Part 4 rewrote 05.04 L97, but the index, summary and map do not say so. This is a past-tense report of the review's finding, so not unfaithful, but now dated. Optional fix: append "(since corrected at stage 2 Part 4)".

I checked old-form restatements by whole-book regex rerun. Counts match the record exactly (I-01 22/14, I-17 4/3, I-19 14/10, I-23 1/1, I-14 52/15, I-21 11/4, I-13 35/14, I-25 16/6, I-24 1/1, I-04 1/1, I-26 8/8, E-12 2/2). Dispositions of the remaining hits hold, with the I-19 notes above.

## 4. Change logs

| Item | Judgement |
|---|---|
| 08.99 L324–L390 | **Met.** The summary row plus 66 rows equal the 66 changed section lines (set equality by (section, line); no duplicates). Every "before" is the frozen line. Every "now reads" is the working line. Five rows (L353, L363, L366, L382, L387) differ from the line only by the markdown table escape `\|` for "|" in |D*| and ‖Ω‖-type notation. That is verbatim modulo escaping. |
| 08.99 L318, L323 | **Met.** Only " Professor |" was appended; the text is unchanged. The I-01 correction of L318 is in the new summary row L324. |
| 05.99 | The summary row plus 6 rows (L34–L40); before and after verbatim for 05.04 L4, L66, L86, L91, L94, L97. The record's prose says "L35–L41"; the file and the record's own §0 table say L34–L40 (a record inconsistency). |
| Marker | Every changed section line carries "consolidation S0685–S0723" or an item ID. |
| Rulebook v1.6 §6.5 item 1 | **Met in part.** Before and after are held verbatim in the right place: 08.99/05.99 for the sections; §2a for the index, summary, TODO, map, register, 02.08 and WINDOW-NOTES. I checked that every Part 4 changed line of those files, old and new, appears in the record (all True). The record's "Read" column gives lines but not "the phrase read there", and there is no per-edit editor's consistency note. Item 1 asks for both. Observation only; I have no fix wording beyond adding them. |
| 02.08 (closed log) | The record's §2a gives old and new verbatim for L261 and L262, which meets the rule. |

## 5. WINDOW-NOTES (C194–C200)

- Each file gains a section headed "Consolidation S0685–S0723, stage 2 Part 4" and a bullet at its end. The record's §2a shows all rows as "(new line)", and the line counts agree. I could not diff the text above without git, so "unchanged above" rests on the record and the line counts, and is not independently shown.
- The moved administration is **verbatim** against the frozen sections. I compared each quoted string with the frozen line: C195 L3, L23, L28, L39, L61; C197 L3; C198 L25, L40, L48, L57, L60, L66; C199 L3, L22, L48; C200 L3, L5, L45. All match.
- **Defect, C196:** the bullet says "Administration moved out of the section: none" and lists no I-13, though §8.190 L27 lost its similarity figure. That figure is already at C196 WINDOW-NOTES L7 ("9.2% containment in S0703"). **Fix:** "I-13 (L27: the similarity figure, already recorded at L7 of this file)".
- **Defect, C195:** the bullet lists I-19 (L27) and I-21 (L21) but not L28 (I-13, I-19) or L23 (I-13, I-21, by R3). **Fix:** add "L23, L28".

## 6. Non-edit dispositions

| Item | Judgement | Phrase and reason |
|---|---|---|
| T13 for Part 4, option (c), carried unapplied | **Supported** | The commission states "(c), carried unapplied (the Principal, 2026-12-04T15:33:04Z)". The record says moves "would shift cited lines". The I-13 edits that were made are in place with no line shift. |
| 08.99 L318 kept as history | Supported | The correction is in L324; only the closing cell was added. |
| C3-TERMS T09 to SETTLEMENT | Supported | The file header says "fixed before the run". TRACEABILITY T52: "the file is part of the frozen review record … not edited". |
| **§8.189 L27 "CON-0098, not yet reviewed"** | **Not supported as the reason is stated** | The record says "the register's reviewed cell for CON-0098 still says 'not yet reviewed'". The phrase is in the `basis` cell ("revised after T2 review findings …; not yet reviewed"). The `reviewed` cell reads "consolidation S0428–S0452 (reviewer B, integration) · consolidation S0597–S0621 (reviewer B)". **Fix:** state the reason as "the register's basis cell for CON-0098 still says 'not yet reviewed' (its reviewed cell lists two consolidation reviews without a verdict); the sentence keeps the register's own words". |
| D2-12 (BOOK-OUTLINE L222 key) and the T30 rejections | D2-12: **not verified by me.** T30: supported | BOOK-OUTLINE is not on my list, so I did not read L222. The proposal §6.1 and TRACEABILITY T22 say the key is the rotation's nominal position. T30, read from the integration's list: D F14, §8.188 C4 header does carry "input to T5-08" (checked at L64); D F15, a fidelity claim offered for review; D2-01, §8.189 L11 "If the set of relevant dimensions has no finite bound, 95% … has no denominator" is a true conditional; D2-13, "here one row does" is existential; D2-15, 46 days from the 2026-10-19 branch review to 2026-12-04, trivial wording; G-06, the index expression is a ratio of counts; D2-14 and F16 are routed to carry. |
| I-13 scope kept (settlement tags W1-xx, window-header counts, Status paths) | Supported | Proposal §6.1: "moved to … WINDOW-NOTES or the chapter change log; one-line tags stay". D2-10 (ii) asked for the settlement markers to move; the proposal keeps one-line tags. |
| A7 titles | Supported, with the I-14 note | Rulebook v1.6 A7: "eponymous terms and citations are allowed". The quoted source title at §8.192 L23 is a citation of S0718 L1. The bare "Quine (L598)" at §8.193 L22 is the one soft spot. |
| E10's "only" quotations | Supported | They quote the home, which now marks "only" [Int] (02.08 L262; CON-0083). |
| Carry candidates | Supported | I read each site. §8.182 L29, §8.183 L63, §8.185 L59 and §8.187 L33 use "narrowed at C43" as a home. 05.04 L199 "consulted (BRANCH-01), not yet read in order" for S0208 is the S0208 inconsistency with L4's "read in order in window C40"; it is not S0721's correction. The out-of-span CON-0080 hits are outside Part 4's lines. See the R3 note on inconsistent flagging. |

## 7. Quotations added by Part 4 (checked by hand)

- S0687 L115, L211: **correct**.
- S0715 L367, L373 (and the nine-item list at L261–269): **correct**.
- S0718 L7, L446: **correct**.
- S0721 L241–252, L479: **correct**.
- S0723 L985, L1005: **correct**.

## 8. R3 disposition

- **Scope and count.** The record's §4a has 1,560 rows. I rebuilt the output with `inbound_citations.py` for the 16 targets. It returns 1,884 (target, line) rows on the post-edit book. 1,560 match the record's rows exactly (one-to-one, none missing). The other 324 are the Part 4 change-log rows themselves (08.99 L324–L390, 05.99 L34–L40) plus 08.189 L28 against "§8.194 C3". The record's R3 run did not include them. **My disposition for these 324:** history or record, or the Part 4 edit itself. Each quotes before and after text. No corrected wording is restated.
- **Categories checked mechanically.**
  - **"edited at Part 4" (331):** every line differs from the frozen line. Held.
  - **Pattern-checked "no change" (1,118 plus 79 history plus 8 settlement-C195 = 1,205):** the lines are unchanged against the frozen copy, except 20 rows at chapter_08/TODO.md L22 and L23 (see below). The whole-book old-form rerun (§3) matches the record's counts. This disposition holds, with the I-19 "[Int]" and §8.188 L60 notes above.
  - **"No change (line read)" (14):** I read each. The 8 "change of evidence, not CON-0156's case" rows stand: §8.187 L1, L44, L45; §8.183 L59; §8.190 L51; map L361; index L202. The 4 "CON-0080 'provisional' in the same sentence" rows stand (§8.188 L31, L66; §8.190 L34, L41; the 5th, TODO L22, see below). The 2 "former listing" rows (index L209, §8.194 L32) stand.
  - **"Outside the span, carry" (10):** I read each as a bare cross-reference with no corrected wording. They stand as carry candidates.
- **Defect in the record's table.** The 20 TODO.md rows for L22 and L23 are marked "no change". L22 (T8-12) was edited at Part 4 (I-09). L23 is the new row T8-13 (I-28–I-32). Neither restates corrected wording, so the disposition outcome holds, but the label is wrong. **Fix:** replace the label with "edited at Part 4 (I-09)" for L22 and "new row T8-13 (I-28–I-32); restates no corrected wording" for L23.
- **Minor.** The "operator named without 'provisional'" filter flagged 10 rows as carry but passed similar bare references as "no change": 10.02 L140, 08.138 L13, 08.45 L18, 08.136 L3 and 10.01 L58. **Fix (optional):** add them to the carry list, or state that bare ID cross-references in lists of homes are not restatements.
- **§4b whole-book search.** I reran the 12 patterns with Python over every `.md` and `.tsv` under `06-theory/`, excluding review folders (343 files). Hits and counts match the record. Limit: the record's patterns, not exhaustive.
- **Mechanical checks, rerun.**
  - `mechanical_checks.py --files` on the 13 files: resolved 3429, unresolved 1 (02.08 L247 "§2.8.5 [no subsection heading]", present before Part 4), dups 0. Matches the record.
  - `register_home_check.py`: 254 rows, flags 0, untagged 5.
  - I did not run `corpus_quote_check.py`; I checked the added quotations by hand (§7).

## 9. The rest unchanged

- By diff against the frozen copy, every changed line in the State files is in the record's §0 list. The map's other changes (L141, L180, L431–433, L550, L567, L569, L570, L572) and the register's other rows (50, all in rows other than CON-0082 and CON-0083) all carry the "consolidation S0685–S0723" marker and match the Part 1 and Part 2 line lists in the proposal. I attribute them to Parts 1–2 on that basis. I could not read the Part 1 record, so I did not verify those lines' content.
- Line counts: §8.173 57=57; §8.188–§8.190 and §8.191 100=100; §8.192 98=98; §8.193 91=91; §8.194 90=90; 02.08 290=290; 05.04 212=212; index 228=228; summary 409=409; map 592=592; register 280=280. TODO 24 to 25 (T8-13 only; SEQ-0013 moves to L24).
- Register changes in CON-0082 and CON-0083: only 4 cells each (meaning, sources, reviewed, history).

## 10. Summary

- **Edits judged:** I-01 to I-27 (27), the TODO row for I-28–I-32 (1 row, 5 items), E-12, the 8 passage lines, 2 register rows, summary rows 14 and 15.
- **Faithful:** all of them except the five below. Faithful in part: **5** (I-07, I-13, I-19, I-21, I-25). **Not faithful: 0.**
- **Other items:** 2 WINDOW-NOTES annotations incomplete (C195, C196). 1 non-edit reason not supported (§8.189 L27). 1 R3 table label wrong (TODO L22 and L23). D2-12 not verifiable by me.
- **Items for the Principal, each with its exact fix (full text in the sections cited):**
  1. I-07, summary L402 and map L362: the "sound extraction assumed" binding (§1).
  2. I-13, §8.193 L22: the unmeasured pairs (§1).
  3. I-13, §8.192 L60 and L66: the "least" ranking (§1).
  4. I-19: add "[Int]" at 6 sites, and §8.188 L60 "found faithful, four in part for their line spans (§8.194 C1)" (§1).
  5. I-21, map L552: the decisions' scope (§1); and the missing map L363 listing in the record's I-21 row.
  6. I-25: add T9-03 at the six sites (§1).
  7. C196 and C195 WINDOW-NOTES annotations (§5).
  8. Non-edit reason for §8.189 L27 (§6).
  9. §4a: relabel the 20 TODO L22 and L23 rows (§8).
  10. Optional or record-only:
      - "Quine (L598)" bare name at §8.193 L22.
      - CON-0083's `basis` span.
      - The record's 05.99 line numbers (L35–L41 against L34–L40).
      - The "stale" restatements of §5.4 C4's former listing (index, summary, map).
      - Rulebook §6.5 item 1's "phrase read" and consistency note, absent from §1.
- **Limits.**
  - I did not read REPORT-D, -D2, -G, -H, INTEGRATION-REPORT or TRACEABILITY beyond the rows and sections cited here.
  - I did not re-read every claim behind I-09 (the record says the same).
  - I did not diff the WINDOW-NOTES text above the appended sections (git is barred).
  - I did not open S0693, S0695, S0696, S0703, S0708, S0710, S0719 or S0720.
  - I read the 1,560 R3 rows by category and programmatically. I read individually the 24 non-pattern rows and the sampled hits listed above, not each of the 1,098 pattern-checked rows.
  - A search miss is not absence.

## Files opened (absolute paths, under /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/ unless noted)

Method, commission and change record (`knowlegeos_manual_theory_20261018/`):
- `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/VERIFIER-COMMISSION-PART-4.md`
- `03-methodology/REVIEWER-INSTRUCTIONS.md`
- `03-methodology/RULEBOOK-v1.6.md` (grep and sed only: L158, L194, L195 and the §6.5 search)
- `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/STAGE2-PART-4.md` (whole, in parts)
- `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/PART4-WORKSHEET.md`
- `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/STAGE2-PART-2.md` (E-12 lines only)
- `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/REPORT-D.md`, `REPORT-D2.md`, `REPORT-G.md`, `REPORT-H.md`, `REPORT-E.md` (E-12 only), `INTEGRATION-REPORT.md`, `TRACEABILITY.tsv`, `SETTLEMENT-PROPOSAL.md`, `C3-TERMS.tsv` (partial reads and greps as stated)

The 25 State files:
- Chapter 8 sections (the six 08.188–08.194 names used the long file names; §8.173 also):
  - `06-theory/manuscript/chapter_08/08.173-…agrees-fully.md`
  - 08.188, 08.189, 08.190, 08.191, 08.192, 08.193 and 08.194, each under `06-theory/manuscript/chapter_08/`
- Other State files:
  - `06-theory/manuscript/chapter_02/02.08-scope-silence-and-three-valued-applicability.md`
  - `06-theory/manuscript/chapter_05/05.04-gap-operator.md`
  - `06-theory/manuscript/chapter_08/08.00-index.md`
  - `06-theory/manuscript/SUMMARIES/08.SUMMARY.md`
  - `06-theory/manuscript/chapter_08/TODO.md`
  - `06-theory/THEORY-MAP.md`
  - `06-theory/CONCEPT-REGISTER.tsv`
  - `06-theory/manuscript/chapter_08/08.99-change-log.md`
  - `06-theory/manuscript/chapter_05/05.99-change-log.md`
- Seven WINDOW-NOTES, `06-theory/manuscript/review/{C194-S0685-S0691,C195-S0692-S0703,C196-S0706,C197-S0707-S0711,C198-S0712-S0718,C199-S0719-S0720,C200-S0721-S0723}/WINDOW-NOTES.md`
- Frozen copy, `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/BOOK-UNDER-REVIEW/` (for each State file above: diffs and `startswith` comparisons).

Homes (named files only):
- §8.10 (grep), §8.35, §8.145, §8.170, §8.143 (cites only), 09.19, 09.20 and chapter_09/TODO.md, each under `06-theory/manuscript/`.
- `06-theory/manuscript/chapter_08/08.182…`, `08.183…`, `08.185…` and `08.187…` (line checks for the carry candidates only).
- `06-theory/manuscript/chapter_02/02.00-index.md` and `chapter_10/10.01…`, `10.02…`, `10.99…`, `08.45…`, `08.136…`, `08.137…`, `08.138…` (R3 row reads, line by line through the pickled rows and the tool output).

Sources (via CORPUS-ALLOWED.tsv):
- `corpus-access/CORPUS-ALLOWED.tsv`
- `reviews/2026-08-19-KOS-AIP04-DISCOVERY-001-verification-3-registration.md` (S0094)
- In `brainstorming/phase_measure_theory/`: `20260826-001111_new-important-distinction-introduced.md` (S0687), `20260826-102307_important-correction-to-the-model-extended-full-thread.md` (S0706), `20260826-105126_zero-lens-what-is-absent-undefined-unrepresented-assumed-away.md` (S0715), `20260826-105717_research-synthesis-quine-word-and-object-multi-lens.md` (S0718), `20260826-112128_zero-lens-as-foundational-epistemic-and-architectural-lens.md` (S0721), `20260826-113213_lord-lens-infinite-knowledge-space.md` (S0723).
- `20260826-002857_the-key-distinction.md` (S0691) and the other S-sources I looked up only to confirm their paths: I did not read their content.
- Not opened: `00-access/`, git history, `VERIFIER-REPORT-*` / `VERIFIER-COMMISSION-*` other than this commission, `QUALIFIER-PART-A.txt`, `DISPATCH-RECORD.md`, `REPORT-A/B/C`, the readers' commissions, and S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722 (I confirmed only their absence from CORPUS-ALLOWED.tsv).

## Commands and searches run

- `sha256sum` of the 25 State files, compared with the commission's table.
- `wc -l`, `grep -n '^#'` and `sed`/`awk -n` line prints on STAGE2-PART-4.md, the State files and the sources.
- Python scripts in the scratchpad `/tmp/claude-1891886374/s/344914960976/scratchpad/verifier-p4/`:
  - `wd.py`: word-level diff of the 15 State files against the frozen copy.
  - `cl.py`, plus inline scripts: change-log row checks (08.99 L325–L390 and 05.99), L318 and L323 `startswith` checks, the 66-row set-equality and marker check, the §2a old/new presence check, and the Part 4 changed-line lists for the map and register.
  - The register CSV parse (279 lines, 14 fields), and the CON-0156, CON-0080, CON-0082, CON-0083 and CON-0098 reads.
  - The whole-book old-form regex rerun (12 patterns, 343 files).
  - The R3 row reconstruction and matching against the record's 1,560 rows, with category checks.
- `python3 -I tmp/tools/inbound_citations.py` for each of the 16 targets (CON-0156, CON-0080, CON-0082, CON-0083, §8.188 C1, §8.188 C3, §8.189 C2, §8.190 C2, §8.190 C3, §8.191 C2, §8.192 C3, §8.192 C4, §8.193 C1, §8.194 C1, §8.194 C3, §5.4 C4), output to the scratchpad.
- `python3 -I tmp/tools/mechanical_checks.py --files` (13 files, absolute paths) and `register_home_check.py`.
- Fixed-string and regex greps for: "not CON-0156", "partial order", "preorder", "Kernel preserves", "E10's licence", "T8-12", "S0721" in 05.04, "L294–330/L453/L449–466", "Quine/Pritchard/Gödel", 30 other author names, "no list/never-open", "C43|difflib|SIMILARITY", "minimal kernel", "T9-04", "T9-15", "examined … nothing found", "mathematical metaphor", "I suspect", "malformed", "historically valid", "ZI-08/09/10", and the CORPUS-ALLOWED lookups by awk on column 2 for 16 source IDs.