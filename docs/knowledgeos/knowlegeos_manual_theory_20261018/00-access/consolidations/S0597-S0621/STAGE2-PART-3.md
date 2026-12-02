# Consolidation S0597–S0621: stage 2, Part 3 (§8.160–§8.162 and their restatements), applied on the working book

*2026-12-02. The Professor (Part 3 worker; the only writer). HEAD at start `2c87723db`. Authority: the Principal's approval of SETTLEMENT-PROPOSAL.md (`d4881d2a…`, `d8ffe6716`) with the Professor's recommendations on Q1–Q9, and the confirmation "Confirmed, continue stage 2. D-4 accepted as applied. D-5: correct §8.160 L33's closing verdict in Part 3 under G-09, with R3 and an X-2 row. Q4 stays open and is carried." Scope: SP-PART-3.md and TRACE-PART-3.tsv rows APPLY / APPLY-MODIFIED, on the working book (never the frozen copy). Nothing committed.*

**Method.** R3 (`python3 -I tmp/tools/inbound_citations.py`, default root) was run **before the first edit**. It covered eight targets: §8.160 C1, C2; §8.161 C1, C2, C3; §8.162 C1, C2; §8.159 C2. It produced 115 output lines: 20 claim, 0 concept and 63 section-only lines, plus 32 header and count lines. All are disposed of in §3. Every edit was a deliberate Read/Edit. No sed -i and no scripted replacement was used. Each changed site in a section carries "*(consolidation S0597–S0621, ID)*". Restatement files (index, map, summary) carry no marker, as Part 2 did. Sources were read before citing, located through CORPUS-ALLOWED.tsv.

**Stage-2 guard.** P4's site, §8.160 L21, keeps "No architecture freeze" (L38). The two additions D2-07 (a) and D2-06 (b) were made to L21 in **one** Edit, after "(L56–59).", and nothing else on the line changed.

## 1. Applied rows

The working file names are abbreviated: 08.160 = `08.160-four-kernel-findings-…md`, 08.161 = `08.161-a-phase-1-redefined-…md`, 08.162 = `08.162-a-negative-result-…md`. Line numbers are those of the working file at the time of the edit. In 08.160, the lines after .4 L53 shift by one (see row 21).

### §8.160

| # | ID | file:line | Summary | R3 lines and dispositions | Change-log row |
|---|---|---|---|---|---|
| 1 | D2-01 | 08.160 L1 (title) | "F011/F012 agreeing on the agent against the reply and the book" → "F011/F012 agreeing on content against status and differing on the agent" | title, .1 L11, C2 header L36, L40, index L175, map L334, 08.162 L33: all corrected (rows 4, 15, 16, 39, 43, 48, 52); block 12 §8.160: no such sentence, unaffected; T0-03b L28 and T8-06 L16 cite C2 for other content, unaffected; 08.99 L264 and L267 annotated | 08.99 Part 3 §8.160 row |
| 2 | D-10 (a) = D2-20 | 08.160 L5 | status line in the house form; the anchors sentence moved verbatim to `review/C166-S0614-S0619/WINDOW-NOTES.md` as an annotation, with the removed draft hash `b9f709621` | 08.99 L264 already records "S0619 anchors restated (+76, concatenated read)": unaffected | same |
| 3 | G 08.160:9–10 | 08.160 L9, L10 | "answer, as the book reads them, one prompt"; "an answer to one prompt (the book's reading)" | none | same |
| 4 | D2-01 | 08.160 L11 (.1 item 3) | the agent restatement as proposed | see row 1 | same |
| 5 | D2-07 (a); D2-06 (b) | 08.160 L21 (**one Edit**) | after "(L56–59).": S0616 L60–61 (S1-F010's WITHDRAWN "explained, retrospectively") and L63–65 (W:C-15, W:C-14, W:C-7, "Noted, not adjudicated"); history completeness (L76), a "CANDIDATE INVARIANT" (L117) | the plant phrase "No architecture freeze" (L38) unchanged; no inbound citation names L21's content | same |
| 6 | D2-06 (a) | 08.160 L22 | "(L39–41), with an explicit own/not-own table (L43–44)" | none | same |
| 7 | D2-07 (b) | 08.160 L22 | Model A against *Identity vs Epistemic State*, "two incompatible treatments of mutability" (L82–84); WITHDRAWN "doubtful", "**Unresolved.**" (L128–129) | homing: row 21 (T8-08) and row 11 (WITHDRAWN) | same |
| 8 | D2-04 | 08.160 L25 | "about fifteen minutes" | none | same |
| 9 | D2 coverage (S0615 #13 against S0617 §13) | 08.160 L25 (.2 *Across*) | S0615 places the kernel inside the aggregate (L130–131); S0617 reports §13's KnowledgeAggregate as "the smallest consistency boundary" (L90–93), not reconciled by Session 1 | T0-03b (row 54) | same |
| 10 | R3 of C2-02 (Part 2's T8-07) | 08.160 L31 | "re-reaches History ≠ Provenance ≠ Audit Log, T8-07, unhomed in part" | T8-07 L17 itself (Part 2): consistent | same |
| 11 | D-11; D2-07 (homing) | 08.160 L32 | "(S0367 L737; read whole at §8.162 C2)"; WITHDRAWN homed: "S0616's retrospective account … is S1-F010's status (§8.158 C1), where "withdrawal" in the book is a homonym (§8.88 C5)" | 08.99 L267 annotated; 08.162 L44 ("this section is its home") stays | same |
| 12 | D-01 = D2-02 | 08.160 L33 | the fifth projection sense: a homonym of CON-0033, CON-0045, CON-0047 and CON-0260; not CON-0134 (INVALID, its basis BC-7's stored keys); CON-0141 for BC-7 only; the L255 side diverges, L524 agrees (§8.92 C3) | index L175 corrected (row 43); 08.99 L264 annotated | same |
| 13 | G-09 (D-5) | 08.160 L33 (closing italic) | "*A record; the commission's source traced by the book (S0365 L1777), not by S0617*" | consistent with Part 1's "not traced by S0617" (L29, index L175, map L334): unaffected | same |
| 14 | D2-03 | 08.160 L34 | "names a shared prompt in three (S0614, S0616, S0617)" | none | same |
| 15 | D2-01 | 08.160 L36 (C2 header) | the agent restatement | see row 1 | same |
| 16 | D2-18 (a); D-13 | 08.160 L38 | "may overstate too, if the answers are not independent [Int]"; S0618 does not claim the six independent (L56), its "Independent" (L72) a process word | none | same |
| 17 | D2-18 (b) | 08.160 L39 | "serve one concern [Int]" | none | same |
| 18 | D2-01 | 08.160 L40 | the full replacement: S0365 (A) L673, L686 the Kernel as the performer; S0366 (A) L235 "the aggregate's behavior"; S0615 L142–143; "*S0618 Part 3 holds for content against status, not for the agent.*"; closing italic "*Agreed for content against status; F011/F012 differ on the agent …; a vocabulary problem shown in part.*" | see row 1 | same |
| 19 | R3 of C2-04 (Part 2) | 08.160 L43 | "not contradictory, agreed [Ded, given A a proposal and the kernel outside B's population, Int]" | §8.156 C2 L36 (Part 2): consistent | same |
| 20 | D-18 | 08.160 L51 (.4) | "none is assessed by its three boundary questions (C1; the count, C2)" | T0-03b (row 54) | same |
| 21 | R3 of C2-02; D2-07 (Q6) | 08.160 L53 (.4) and **new line L54** | "unhomed in part"; new bullet: "S0617 L82–84, two treatments of mutability …: unhomed, recorded in the Ch. 8 TODO (T8-08)". Lines after L53 move by +1; the sources table formerly at L88 is now L89 | pointer check (§4): only REPORT-G (a review record, not rewritten) and 08.99 L267 ("L88") point past L53; 08.99 L267 annotated | same |
| 22 | D2-05 | 08.160 .5 (now L62) | "six of the eight" text | none | same |
| 23 | D-14 | 08.160 .6 (now L67) | "the negative result, "the corpus's own" (S0616 L46), is a project position, as S0616 implies by calling (B) "a project response" (L17, L52)" | none | same |

### §8.161

| # | ID | file:line | Summary | R3 lines and dispositions | Change-log row |
|---|---|---|---|---|---|
| 24 | D-07; D-06; D2-14; D2-16 | 08.161 L1 (title, one Edit) | Z1/Z8/Z7/Z2 labels; "given recorded versions, except after a recorded loss, covers and the link open"; "S0613's planned signature [Int] with 𝒟 removed and contexts recast as B"; "agreed on no further book (for different scopes)" | index L176, map L335, block 12 L347–349 corrected (rows 44, 49, 53) | 08.99 Part 3 §8.161 row |
| 25 | F16 form (Part 2) | 08.161 L5 | status line in the house form (no anchors note; nothing to move) | none | same |
| 26 | D2-16 | 08.161 L14 (.1 item 4) | "no further book is needed (the first for a final admission pass, the second for Phase 1)" | .6 L83 "disagree on whether a further book is needed": still true, unaffected | same |
| 27 | D-02 | 08.161 L23 (.2) | "with the rule "If no → candidate for removal" (L745)" | none | same |
| 28 | D-09 | 08.161 L27 | outside authors' names replaced by "one listed work's … another's" | none | same |
| 29 | D-16 | 08.161 L27 | B "boundaries/contexts" (L1342) re-merges what (A) split (L376–423), against L1279 | none | same |
| 30 | D2-13 | 08.161 L34 (closing italic) | "*Agreed in direction, for a discrete record, that consistency is not a core invariant; …*" | index L176 and map L335 state the header's form: unaffected | same |
| 31 | D-15 | 08.161 L38 | the divergence for the class (U2; §8.92 C3) and, conditionally on CE's placement, for standing (§8.143 C1) | index L176 corrected (row 44; see deviation V-2); map L335 does not state it: unaffected | same |
| 32 | D2-14 | 08.161 L42 (C2 header) | "S0613's planned signature [Int] (…)" | see row 24 | same |
| 33 | D2-14 | 08.161 L43 | "the same ten components as S0613's planned formalisation, …, with Ctx for C [Int, from the component lists; the draft is not in the file]"; "On that reading (A) is the critique …, and Z1–Z8 and the matrix offer a sense for …" | Part 1's G-08 edit on the same line (the list of Zero Lens senses) is not on the edited span: unaffected | same |
| 34 | D-08 | 08.161 L45 | "The source states that requirement as a purpose, "required to represent and reconstruct knowledge-bearing activity" (L15; L1501), not as an enumerated set." | .6 L80 (row 39) | same |
| 35 | D-02 = D2-15 (a) | 08.161 L46 | Z8's action rule "If no → candidate for removal" (L745) removes x just when x is reconstructible: Z2's rule (L696–698), not its converse, with Z2's base-dependence; italic "*… by default Z2's rule with its base-dependence.*" | index L176 and map L335 ("Z8 that or an independence test"): still true, unaffected; block 12 L348: unaffected | same |
| 36 | R3 of D2-14 | 08.161 L48 | "is S0613's planned signature [Int] with 𝒟 removed …" (the same restatement in C2's *revised core* bullet) | corrected | same |
| 37 | D2-16 | 08.161 L52 (C3 header), L53 (italic) | "(for different scopes)"; "*… agreed that no further book is needed (A: for the final admission pass; B: for Phase 1) and on doing Phase 1 now.*" | .2 L28 ("Both say no further book is needed (L1532; L1540)"): true, unaffected | same |
| 38 | D2-14 | 08.161 L57 | "and the DDD refinement user-prompted (L423)" | none | same |
| 39 | D-08 | 08.161 L80 (.6) | "with its requirement set stated only as a purpose (L15, L1501), not enumerated (L692)" | none | same |

### §8.162

| # | ID | file:line | Summary | R3 lines and dispositions | Change-log row |
|---|---|---|---|---|---|
| 40 | D-03 with D2-08 and D-17 (b); D-04; D2-19 (b); D-10 (b) = D2-09 | 08.162 L1 (title) | the title as proposed in SP-PART-3 §1.1 | index L177, map L336, block 12 L351–352 corrected (rows 45, 50, 53) | 08.99 Part 3 §8.162 row |
| 41 | F16 form | 08.162 L5 | status line in the house form (no anchors note; nothing to move to C168's WINDOW-NOTES) | none | same |
| 42 | G 08.162:10 | 08.162 L10 (.1 item 2) | "for answers not shown to be independent" | none | same |
| 43 | D-03 | 08.162 L12 (.1 item 4) | "the reply, which the book reads as by the adviser who wrote the commission" | see row 40 | same |
| 44 | D2-19 (b); D-04; D-10 (b) | 08.162 L30 (C1 header) | "where evidence was insufficient"; "agreed for agreement in the copy case, not shown for disagreement"; "a method rule of probably shared origin" | L34's closing italic "*Agreed in direction with the method's rule.*": still true (the body now names the rule and its shared origin), unaffected | same |
| 45 | D-17 (a) | 08.162 L31 | reordered: "S0365 (A) and S0366 (A), with S0363 (A), the source of S1-F009, …, are three answers to one prompt" | none | same |
| 46 | D2-19 (b); D2-19 (a) | 08.162 L32 | "instructed, conditionally (say UNRESOLVED "where evidence is insufficient")"; "S0621's equal provenance" | none | same |
| 47 | D-04 | 08.162 L33 | holds for agreement in the copy case; disagreement has no instance there; the symmetry not shown for disagreement; italic restated | index L177, map L336, block 12 L351 corrected | same |
| 48 | D2-01 | 08.162 L33 | "F011/F012 agree on content against status and differ on the agent" | see row 1 | same |
| 49 | D-10 (b) = D2-09 | 08.162 L34 | the method's evidence rule cited as Rulebook P1, "Never state more than the evidence"; S0621's wording (L38) matches a rule in the project's instruction file; the window-record citation "(WINDOW-NOTES, K10)" removed | 08.99 L266 ("of probably shared origin (K10)") stays as a record | same |
| 50 | D-03 with D2-08 | 08.162 L40 (C2 header), L42 | "by voice and stance the adviser who wrote the commission [Int]"; L42 "[Int]", "where evidence is insufficient", "on that reading", "*A presumption of one line (voice and stance), …*" | 08.99 L266 annotated | same |

### Shared files, TODOs and §8.159

| # | ID | file:line | Summary | R3 / note | Change-log row |
|---|---|---|---|---|---|
| 51 | D2-14 | 08.159 L44 (T0-03b bullet; the SP's "L43") | "with 𝒟 removed and contexts recast as B [Int], §8.161 C2" | the only edit in §8.159 (directive) | 08.99 Part 3 shared row |
| 52 | D-01; D2-01 | 08.00 index L175 | "the fifth projection sense a homonym (CON-0033, CON-0045, CON-0047, CON-0260), not CON-0134"; the agent clause as proposed; Part 1's "not traced by S0617" kept | — | same |
| 53 | D-05, D-06, D-15, D2-14, D2-16 | index L176 | "for D's state"; "Z2 in part, for a fixed base"; "(and, conditionally, for standing) (…; §8.143 C1)"; "[Int] … and contexts recast as B"; "(for different scopes)" | deviation V-2 | same |
| 54 | D-03, D-04, D-10 (b), D2-19 (b) | index L177 | "where evidence was insufficient"; "the symmetry agreed for agreement in the copy case, not shown for disagreement"; "a method rule of probably shared origin"; "the adviser who wrote the commission [Int, by voice and stance]" | deviation V-3 (D2-19 (b) in the index) | same |
| 55 | D2-01 | THEORY-MAP L334 | "agree on content against status and differ on the agent, the reply and the book against S0365 (A)"; Part 1's "not traced by S0617" kept | — | same |
| 56 | D-06 (incl. (c)), D2-14, D2-16 | THEORY-MAP L335 | "[Int]" after "one file of the Phase 2 conversation"; "given recorded versions, except after a recorded loss, covers and the link open"; "Z2 in part, for a fixed base"; "[Int] … contexts recast as B"; "(for different scopes)" | — | same |
| 57 | D-03, D2-08, D-04, D-10 (b) | THEORY-MAP L336 | "where its rivals answered another prompt, not shown [Int]"; the copy-case wording; "a method rule of probably shared origin"; "the adviser who wrote the commission [Int]" | — | same |
| 58 | D2-10, D-06, D2-14, D2-16, D-04, D2-08 | 08.SUMMARY L347–352 (block 12) | "as U, a divergence from a regime"; "covers and the link open"; "[Int] … contexts recast as B"; "(for different scopes)"; the copy-case wording; "the adviser who wrote the commission [Int]" | block 12 §8.160 (L344–345): no change (D2-01; SP checked); L325 (the block's lineage note): unaffected | same |
| 59 | D-18; D2 coverage; R3 of G-06 | Ch. 0 TODO L28 (T0-03b) | the D-18 replacement as proposed; S0615 L130–131 against S0617 L90–93 added as input, §8.160.2; "`Invariant` at another altitude" → "at another level (S0604's sense)" (the R3 line of Part 1's G-06 at §8.158 L42; Part 2 carried it) | — | 01.99 row 2026-12-02 (Ch. 0 changes are logged in 01.99; there is no 00.99) |
| 60 | D2-07 (Q6) | Ch. 8 TODO, new row **T8-08** after T8-07 | S0617 L82–84, mutability in one aggregate, unhomed (§2 step 1b); candidate T9-13 named, not confirmed | — | 08.99 Part 3 shared row |
| 61 | annotations | 08.99 L264, L265, L266, L267 | annotated "*(corrected at consolidation S0597–S0621, ID: …)*", not rewritten: L264 D-01, D2-01; L265 D2-14, D2-16, D-02; L266 D-03 with D2-08, D-04; L267 D2-01, D-11, and the shifted "L88" (now L89) | — | — |
| 62 | — | `review/C166-S0614-S0619/WINDOW-NOTES.md` | annotation appended (D-10 (a)): status line restated, draft hash `b9f709621` removed, anchors note moved verbatim | — | — |

**Change-log rows added:** 08.99, four rows (§8.160; §8.161; §8.162; §8.159 L44 with the shared files and T8-08). 01.99, one row (Ch. 0 TODO T0-03b).

## 2. Deviations

- **V-1 (additions beyond the proposal's text, within its approved homing).**
  - The WITHDRAWN homing sentence at §8.160 L32 is the one SP-PART-3 proposes under D2-07 ("Homing").
  - The new .4 line at §8.160 L54 is §2 step 1b's pointer for Q6 (decided: a new unhomed Ch. 8 TODO row). The proposal names the TODO row and not the .4 line; I added the line so that .4, the section's list of unhomed items, names it. Flagged because it adds a line and shifts every later line by one.
- **V-2 (index L176, D-15).** The proposal adds "(and, conditionally, for standing)". I also added "§8.143 C1" to the row's citation group, because the qualifier's home is §8.143 C1 (rule: read before citing, carry the home). This adds a citation, so it has an X-2 row (§5).
- **V-3 (index L177, D2-19 (b)).** SP-PART-3 says index L177 already carries "("say UNRESOLVED", S0365 L1844)", which stays. I added "where evidence was insufficient" after it, because the C1 header L30 that the row restates now carries that condition. It is minor. No new citation.
- **V-4 (§8.159 line number).** SP-PART-3 names §8.159 "L43". In the working book the T0-03b bullet is at L44. The text matched exactly, so the edit was made there.
- **V-5 (T8-08 wording).** The row's "Problem" column says that the consolidation found no section that homes the tension, with T9-13 a candidate that is not confirmed (SP-PART-3 §1.2, OPEN Q1). It does not say that the book is silent on mutability. I did not run a search wide enough to support that stronger claim.
- **Not applied as written:** none. Every item applied could be applied as proposed. No item was stopped.

## 3. R3 totals and dispositions

The run had eight targets and 83 citation lines (claim 20, section-only 63, concept 0). Many lines repeat across targets; each pair of target and line is disposed of once.

| Disposition | Count (target-line pairs) | Lines |
|---|---|---|
| **corrected** | 21 | index L175 (§8.160 C1, C2: D-01, D2-01); index L176 (§8.159 C2 claim: D2-14 et al.); map L334 (§8.160 C1, C2); map L335 (§8.161 C1, C2, C3; §8.159 C2); map L336 (§8.162 C1, C2); Ch. 0 TODO L28 (§8.160 C1, C2; §8.161 C1, C2, C3: D-18, coverage, G-06's R3, as one edit); 08.162 L33 (§8.160 C1, C2: D2-01, D-04); 08.161 L42, L43 (§8.159 C2: D2-14); 08.159 L44 (§8.161 C1, C2, C3: D2-14) |
| **annotated (record, not rewritten)** | 14 | 08.99 L264 (§8.160 C1, C2); L265 (§8.161 C1, C2, C3; §8.159 C2); L266 (§8.160 C1, C2; §8.162 C1, C2); L267 (§8.160 C1, C2; §8.162 C1, C2) |
| **unaffected** | 48 | T0-07 L32 (cites §8.160 C1 and .4 for S0617 L57–61; content unchanged); T8-06 L16 (S0619's same-altitude test, S0618's option; unchanged); T8-07 L17 (Part 2's; consistent with "unhomed in part"); 08.158 L3, L100 (§8.160 cited as settled); 08.158 L52 (§8.160 C2's reconciliation, different questions: unchanged); 08.162 L3, L69 (cited as settled); 08.162 L31 (lineage; reordered only, D-17 (a)); 08.162 L44 ("this section is its home": stays, per D-11); 08.160 L3, L32 (now cites "read whole at §8.162 C2"), L88→L89 (§8.162 cited as settled); 08.161 L3, L35, L55, L57 (D2-14's L423 restriction applied, the citation of §8.159 C2 unchanged), L64, L91 (F13a input; settled refs); 08.99 L263, L268, L272, L273 (other parts' rows); THEORY-MAP L333 (C165 line); BOOK-OUTLINE L219 (rotation table) |
| **reassess** | 0 | — |

Two further R3 findings came from targeted search, beyond the tool's output: §8.161 L48 (row 36), corrected, and 08.99 L265 (row 61), annotated.

## 4. Pointer check after the §8.160 insertion

I searched `06-theory` for "§8.160 L54"–"L99" and for "08.160:5x"–"9x". The only hits are `review/CONSOLIDATION-S0597-S0621/REPORT-G.md:48` ("08.160:87", a review record that is not rewritten) and 08.99 L267 ("L88", annotated). No chapter, map, summary or register line points past the insertion.

## 5. X-2 rows (items that add or re-home a citation)

Each row gives: the item · the cited home or source line · the phrase read · the verdict.

| Item | Cited home / source line | Phrase read | Verdict |
|---|---|---|---|
| D-01 | register CON-0033, CON-0045, CON-0047, CON-0260 | projection senses distinct from S0617's fifth sense | consistent (a homonym) |
| D-01 | CON-0134 | INVALID; basis BC-7's stored keys | consistent ("not CON-0134") |
| D-01 | CON-0141 | "a lemma of CON-0134, shown for BC-7 only" | consistent |
| D-01 | §8.92 C3 L48–52 | the kernel derives standing and g1's class; "agrees with L524 and conflicts with L255" | consistent |
| D2-01 | S0365 L667, L673, L685, L686 | (A) the Kernel as the performer of the transition | consistent |
| D2-01 | S0366 L235 | "…The transition itself is the aggregate's behavior…" | consistent |
| D2-01 | S0366 L11, L17 | the hypothesis labels | consistent |
| D2-01 | S0615 L142–143 | "**rejects** its *transformation* framing (…) and its machine reading" | consistent |
| D-13 | S0618 L56 | "…some of which may be the same position in different words." | consistent |
| D-13 | S0618 L72 | "Independent of any single artifact — assembled by cross-reading…" | consistent (a process word) |
| D2-07 | S0616 L60–61, L63–65 | "explains, retrospectively", "state and event and history-remainder simultaneously"; W:C-15, W:C-14, W:C-7 "Noted, not adjudicated" | consistent |
| D2-07 | S0617 L82–84 | "two incompatible treatments of mutability" | consistent |
| D2-07 | S0617 L128–129 | "`WITHDRAWN` as a stored state becomes doubtful … **Unresolved.**" | consistent |
| D2-07 (homing) | §8.158 C1 L38 | S0612's WITHDRAWN, S1-F010's status, a homonym | consistent |
| D2-07 (homing) | §8.88 C5 L65 | withdrawal | consistent (a homonym) |
| D2-06 (a) | S0617 L39–44 | own/not-own table at L43–44 | consistent |
| D2-06 (b) | S0616 L76, (S0615) L117 | history completeness; "CANDIDATE INVARIANT" | consistent |
| Coverage (S0615/S0617) | S0615 L130–131; S0617 L90–93 | "Kernel → CANDIDATE minimal domain core inside the aggregate"; §13's KnowledgeAggregate "the smallest consistency boundary" | consistent |
| D2-03 | S0616 L86–87, L105–106 | the shared prompt | consistent |
| D-5 (G-09) | S0365 L1777 | the commission's source, traced by the book | consistent |
| D-15 | §8.143 L1, C1 L61 | "Kernel preserves; regimes reason"; conditional on CE's placement | consistent |
| D-15 (index, V-2) | §8.143 C1 | the same | consistent |
| D-16 | S0620 L1342; L1279 | "boundaries/contexts"; "Is Context a DDD bounded context, an epistemic boundary, or both?" | consistent |
| D-16 | S0620 L376–423 | (A)'s split into Boundary, Context, perhaps RegimeBinding | **accepted on reviewer evidence for L408–416** (per SP-PART-3); L420–423 read ("the user asked for DDD refinement") |
| D-02 | S0620 L745; L696–698 | "If no → candidate for removal"; Z2's removal action | consistent |
| D-08 | S0620 L15; L1501 | "required to represent and reconstruct knowledge-bearing activity" | consistent |
| D2-14 | S0620 L423 | the DDD refinement prompted by the user | consistent |
| D2-14 | §8.159 C2 | S0613's planned formalisation, S0581's core with K added | consistent ([Int] carried) |
| D-10 (b) | Rulebook v1.5 L18 (P1) | "**[P1] Never state more than the evidence.**" | consistent |
| D-10 (b) | S0621 L38 | "the standing rule that the strongest statement must not exceed the evidence" | consistent |
| D2-19 (b) | S0365 L1844 | "Where evidence is insufficient, say UNRESOLVED rather than inventing a clean architecture." | consistent |
| D2-19 (b) | S0367 L18 | "We will explicitly mark UNRESOLVED where evidence is insufficient." | consistent |
| D-03 / D2-08 | §8.91 lineage (L5, L8) | "the Professor's reading, Int", "by voice and stance" | consistent ([Int] now carried) |
| D-17 (a) | §8.160 L41 | F009 at S0363 | consistent |
| D-18 | §8.160 C1, C2 | formulations recorded in C1; the count in C2 | consistent |
| D-11 | §8.162 C2 | the S0367 L737 reading, read whole | consistent |
| G-06 R3 (T0-03b) | §8.158 L42 | "another level … (S0604's sense: a constraint among things; not S0601's altitudes, §8.156 C2)" | consistent |
| D-04 | §8.06 C4; 08.162 L33 | "dependence can strengthen as well as weaken"; "copies cannot disagree" | consistent |

## 6. Q7's outcome (close_source.py, read-only)

I ran `python3 -I tmp/tools/close_source.py --position` (read-only). The md5 of `tmp/corpus-reading/*.tsv` was the same before and after: no state change. The tool reports:
- reading position S0621, next in order S0622;
- 583 sources read in order (full or skim);
- "consulted in branches only: 7", followed by **13** names (S0208, S0237, S0294, S0365, S0392, S0612, S0633, S0721, S0887, S0888, S0896, S1040, S1296);
- 80 scans;
- the gate at 25 of 25.

THEORY-MAP L512 already reports the position as the tool does, so **no edit** was needed. `--help` is not supported: the call raised an IndexError while parsing its arguments, before any write. The count of 7 against 13 listed names is a tool defect, and is carried.

## 7. Carried items

1. **Q4, C2-28 (b):** stays open (the Principal), carried.
2. **close_source.py:** "consulted in branches only: 7" lists 13 names; `--help` raises an IndexError. Tool defects; no book change.
3. **T8-08's home:** mutability in one aggregate, unhomed. T9-13 is a candidate that is not confirmed (SP-PART-3 §4 Q1).
4. **D-16's L408–416:** accepted on reviewer evidence, not read (as SP-PART-3 states).
5. **§8.28 C1 "mechanism" mismatch:** Part 2's, not touched here.
6. **REPORT-G.md:48 "08.160:87":** a review record that now points one line early. It is not rewritten; noted for anyone who reads the report against the working book.

*Nothing committed. Files changed by Part 3:*
- *08.160, 08.161, 08.162 and 08.159 (L44 only);*
- *08.00-index.md, THEORY-MAP.md, SUMMARIES/08.SUMMARY.md;*
- *chapter_00/TODO.md, chapter_08/TODO.md;*
- *08.99-change-log.md, 01.99-change-log.md;*
- *review/C166-S0614-S0619/WINDOW-NOTES.md;*
- *this report.*
