CONSOLIDATION S0724–S0754: REPORT A

**Starting-context disclosure (D-T1).**
- **Instruction files I was given:** my global CLAUDE.md (notes on the Anthropic SDK) and the project CLAUDE.md and .claude/CLAUDE.md (the PublicDigit platform, the EP/EKS process, the DDD rules, session logs). Not used: they cover product engineering. I followed none of their write duties (session log, plan, commit), because this commission is read-only.
- **Repository state shown to me:** git status on branch election-flow-updated, with many modified and untracked files, and the five most recent commit subjects (access-record entries and the S0724–S0754 copy and Part A). Not used. I ran no git command.
- **Other text:** the agent system prompt (independent-reviewer role, fixed limits), the dispatch message (paths, the Governance Engineer's note that Part A could not parse Ch. 10, the access rules) and MCP server instructions. I used the system prompt and the dispatch throughout. The MCP instructions were not used.

---

## Summary (15 lines)
1. I read in full all six files in my scope: 10.00-index, §10.1, §10.2, §10.3, 10.99-change-log and TODO.
2. Twelve findings: 3 high, 9 normal, none critical.
3. High 1: §10.2 says the display of well-foundedness is "assigned" (candidate 3 shows it), at L9, L190 and L225, in index row 10.2 and at map L550. Later settled text says candidate 3 is a role and no context enforces the display (§10.3.6, §10.3.3 row C, §10.5 PL-14).
4. High 2: §10.1.3 L85 states "showing the well-foundedness status" as a baseline core class. The Principal holds the display's class, and g1's class, open under T10-21 (5), and §10.1 carries no pointer to it.
5. High 3: core needs "specific" (§10.1.2). Rows 2 (showing) and 3 are classed core with no specificity argument, while row 1's specificity is marked a hypothesis (T10-02 covers row 1 only).
6. Normal findings:
   - restatements that drop "stipulated" or "for review" from the admissions;
   - restatements of row 1's core class that drop "S0" or "hypothesis";
   - g1's over-approximation caveat dropped at §10.2 L199;
   - the homonym "admission" in T10-07;
   - a source reading placed under a [Ded] header, with wrong S0033 anchors;
   - five stale internal anchors, including §0.11, which does not exist;
   - a lineage pointer aimed at the wrong row;
   - a source's "should probably" raised to a proposal;
   - forward uses that are not flagged (SEQ).
7. All 36 concepts cited are used correctly, and every status badge matches the register. Both role dependents (CON-0089 at §10.1 L12, CON-0242 at §10.2 L197) still depend on their concept.
8. Carry item 8: the targets cited at `10.01` L58 and `10.02` L140 exist in the copy and say what they are cited for. One part of L140 ("carry item 3") names no carry file.
9. Part A has no flag in Ch. 10, which is a tool limit. My hand Part B is the only qualifier check here; I found five restatement drops (in A-01, A-04, A-05, A-06) and the tool flagged none of them.
10. R1 shows 0 flags. R2 lists 73 tier-D candidates in scope, each judged, none a finding. The mechanical check found one unresolved reference (§0.11, now finding A-09). The quotation tool matched no quotations, so I checked anchors by hand (17 sources).
11. The new-span checklist items (Lord/Ω, Knower, E10, "Kernel preserves", the ideal state) have no occurrence in my sections.
12. Architecture view: §10.1–§10.3 run from Ch. 9's primitives (D, CE*, K2, g1) through stated Int procedures (the class test, R-b, (d1)–(d3)) to results, with the gaps declared:
    - (p2) is stipulated;
    - R-a is untested (T10-17);
    - Q6 and admission of knowledge candidates are unplaced.
    I found no circular part in my sections.
13. Stale text, where it exists, is annotated in place, except A-01, A-02 and the map lines in A-04 and A-05.
14. Every Ch. 10 row is S0. Nothing here raises a level.

**Process independence.** This is process independence, not personal independence. I saw no other reader's report and no settlement file, and I did not author any of the text I reviewed.

---

## Findings

| ID | Section | Finding | Severity | Found under | Class | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|---|---|
| A-01 | §10.2 L9, L190–192, L225; 10.00 row 10.2 ("display assigned"); THEORY-MAP L550 | Stale text and a contradiction between sections. §10.2 says the display responsibility "is assigned (candidate 2 derives the class, candidate 3 shows it)", answering the Principal's duty "say which **context** is responsible". The settled text later says 3 is a role, not a context (§10.3.6 L294, L323), and the rows of §10.3.3 row C read as "the display duty, no enforcing context" (L120). It also says "the enforcement point of the display stays open" (§10.3.3 L114) and "no context's operation enforces row C … an assumption on consumers, not a guarantee" (§10.5 PL-14 L277–279). §10.2.3 carries no annotation. | high. Reason for high: the answer to a Principal's instruction is stated as met, while settled text states a gap (a contradiction). Reason for normal: L191 already allows "a role of every consumer", and the later result is in the copy. Chosen: high. | step 3 (consistency, stale text); Part B (index row, map line) | other | §10.2 L9, L190, L225; §10.3.3 L114, L120; §10.3.6 L294, L323; §10.5 L277–279; index L8; map L550 | Annotate §10.2 L9, L190 and L225, index row 10.2 and map L550: "(since §10.3.6: 3 is a role; the display duty has no enforcing context and is published as an assumption on consumers, §10.5 PL-14; the class is derived by 2, computed in the kernel, U2)" | Tool refuses "§10.2.3", so I ran "§10.2" (149 section-only lines) and filtered by display, both values, assigned and candidate 3. Only §10.3 L120 matched; it is already correct (keep). Map L550: annotate. The filter is not exhaustive. | §10.2.3, the index row and map L550 carry the role result |
| A-02 | §10.1 L55 (row 2, (b)), L85; map L549; TODO T10-21 | §10.1.3 states "Core: … showing the well-foundedness status (row 2's display)" as a class of the baseline. The Principal (2026-11-03, quoted in T10-20 L25) holds open "whether the class's display is core published language or supporting". On 2026-11-11 the subdomain class of g1 was added, and T10-21 (5) is "open, decided before part 2". §10.1 has no pointer to T10-21 (5), and T10-21's Where column omits §10.1 row 2, which was T10-20's home. | high. Reason for high: a baseline class contradicts a question the Principal holds open. Reason for normal: T10-21 (5) may concern published-language placement only. Chosen: high. | task 3 (TODO rows against the section); step 3 (consistency) | other | §10.1 L55, L85; TODO L25, L26; §9.18 L210 ("the classification is T10-20's") | Add to §10.1 row 2 and L85: "(the display's class and g1's class open: T10-21 (5), the Principal 2026-11-03, 2026-11-11)", and add §10.1 row 2 to T10-21's Where. If the Principal's question concerns published language only, say so in T10-21 (5). | "§10.1": 66 lines, filtered by core, row 2, showing and display. Map L549 restates (annotate). §0.9 L6 and map L131 concern row 1 only (see A-05). | the pointer, or the scope of T10-21 (5), is stated |
| A-03 | §10.1.2 rows 2–3, §10.1.3 L76–L85; TODO T10-02 | Missing premise. The test requires core to be "specific to KnowledgeOS" (L38, L41). Row 1's specificity is marked a hypothesis (L54 "no alternative was examined"; L76; T10-02). Rows 2 (showing) and 3 are classed core under (b), but their evidence cells (L55, L56) argue promise membership only, with no specificity argument and no hypothesis mark. | high. Reason: an unsupported generalisation; settling it moves two core classes from asserted to hypothesis. Not critical: no derivation found resting on rows 2 and 3 being core (§10.2 groups by class at L75, but admission (§10.3.6) and ownership (§10.3.3) do not use the class). | step 3 (logic: premise); checklist (derivations) | other | §10.1 L38, L41, L54–56, L76, L85; TODO L6 | At L76 and L85 add "rows 2 (showing) and 3: specificity not examined, a hypothesis as for row 1", and extend T10-02 to rows 2 and 3 | "§10.1" (66 lines). §10.2 L130 cites row 3 as "a core part" (annotate or keep with the hypothesis); map L549 (annotate) | the hypothesis is marked, or specificity is examined |
| A-04 | §10.2 L8, L231, L235; §10.3 L3; 10.00 row 10.2; map L552 | Restatements of the admissions drop their qualifiers. Candidate 2 is admitted at §10.2 L5 and §10.3.6 L320 with "derived by the Professor … under (p2)/(p5), stipulated, for review", and candidate 1 under "(p2), stipulated". The copies at L8, L231, L235 and §10.3 L3 read "admitted, S0". Index row 10.2 keeps "for review" but drops "stipulated" for both. Map L552 still reads "well-foundedness pending G1", unannotated, although L551 is annotated. | normal (a qualifier missing at a restatement whose claim carries it, A6; the map line is a record) | Part B (restatements, map line) | dropped qualifier | as cited | Add "(under (p2)/(p5), stipulated; for review)" at each copy, and annotate map L552 "(since 2026-10-31: admitted, S0, for review)" | none needed beyond these lines | the copies carry the stipulation |
| A-05 | §0.9 L6; map L131; map L549 | Restatements of "row 1 is core under every option" (§10.1 L76: "still S0 …; row 1's non-substitutability is a hypothesis") drop the hypothesis. §0.9 L6 and map L131 also drop S0. | normal | Part B (restatements outside the section) | dropped qualifier | §10.1 L76; §0.9 L6; map L131, L549 | Add "(S0; non-substitutability a hypothesis, T10-02)" | the R3 "§10.1" list found these three lines | the copies carry the qualifier |
| A-06 | §10.2 L199; §10.1 L45 | g1 is restated without its home's qualification. §10.2 L199 gives "U, with the classes it could resolve to (§9.18.5 g1, its case list)", but §9.18.5 calls that list "an over-approximation … a listed class may be reached by no resolution; computing the candidates over the atoms is open" (consolidation S0353–S0377 D-01). L199 is also headed "gap G9, in part", while G9 is "closed in the model" (§10.2 L222; §9.18 L84). §10.1 L45's class list adds "contested" but not U. | normal (a restatement; settling it changes no claim's status) | checklist (existing homes, restatements) | dropped qualifier | §9.18.5 (the "U in every other case" bullet); §10.2 L199, L222 | Add "(an over-approximation, §9.18.5)" and "(G9 closed in the model)" at L199, and "and U" at L45 | none outside these lines found | — |
| A-07 | TODO T10-07 | The homonym "admission". T10-07 says "admission decided by T10-05". T10-05 decided **bounded-context** admission. The unplaced item is admission **of knowledge candidates** (§10.1 row 6 L59; §10.2.4 L245 "unplaced: open (a kernel step or a context?)"), and §10.3.3 L190 still says "the admission of candidates stay[s] unplaced". The TODO thus drops an open item and contradicts L190. | normal (a record; the theory text still carries the item) | task 3 (TODO rows); checklist (homonyms) | other | TODO L11; §10.1 L59; §10.2 L245; §10.3 L190 | Restore "admission of knowledge candidates (§10.1 row 6)" to T10-07's open list, and strike or qualify "admission decided by T10-05" | §10.1 L59, §10.2 L245, §10.3 L190: correct, keep | T10-07 lists it |
| A-08 | §10.3.4 L201–208 | (a) Item 3 ("The corpus did not treat exclusive invariants as making contexts") is a source reading with a lineage note, placed under the header "What does hold (Ded, under R-b)". It is Src, not Ded, and item 2 is already marked "a choice, not a derivation". (b) Its anchors "H-CAT-1, L85, L130" point to S0033's **PKS Generation** rows. The H-CAT-1 refusal of Knowledge Validation is at S0033 L83 and L128 (checked by a numbered read). | normal (label and anchor) | checklist (derivations; anchors) | other | S0033 L83, L85, L128, L130 | Relabel item 3 "(Src; one line, F-10, B-20)" and correct the anchors to "L83, L128" | "§10.3": 42 lines, none citing §10.3.4 items | — |
| A-09 | §10.2 L123; §10.3.3 L94, L96; §10.3.5 L240; §10.1 L54; §10.3.4 L232 | Stale internal anchors. | normal | mechanical check (refs); anchors | other | Ch. 0 index (no §0.11); §0.1 L30; §9.10 L179, L273; map L515, L577; §10.3 L298, L299, L315 (blank), L316 | (1) "§0.11" (no such section) → §0.1 (L30). (2) "§10.2 L85's gloss" → L87. (3) "§9.10 L179" for Q3's reference → §9.10 L273 / §9.13 R5 (L179 is Q4's obstacle). (4) "map L515" (an unrelated line) → map L577 (F22 decided). (5) "L298, L315" → L299, L316 (L315 is blank; the drift is likely from the row C insertion at the consolidation S0528–S0570). | none (anchors only) | — |
| A-10 | §10.1 L24 | Lineage pointer. "Shared origin with S0151 (both from the v3 line, S0149): not independent of the next row", but the next row is S0175 (L25); S0151 is at L27. The stated evidence concerns S0151, so the claim about the next row rests on no stated evidence. A numbered read shows S0175 L5 is "Part of the Architecture Review Set", the same set as S0178, so a shared line with S0175 may hold on that different evidence. | normal (a table cell) | checklist (lineage) | overstated lineage | §10.1 L24, L25, L27; S0175 L5; S0178 L37–40 | "not independent of S0151 (L27), and of S0175 (L25; the same Review Set, S0175 L5)" | — | — |
| A-11 | §10.2 L49 | The source's grade is raised. S0162 L23: "Evidence **should probably** be a separate bounded context, but not necessarily a separate core domain." The book gives "evidence as a context, 'but not necessarily a separate core domain' (L23)", dropping "should probably". This is a reconstruction miss: the source's modal is not carried into the Proposes cell. | normal (prior-work table) | checklist (a source's own grade); anchors | other | S0162 L23 | "evidence 'should probably be' a context, 'but not necessarily …'" | — | — |
| A-12 | §10.2 L206; §10.3.3 L120; §10.1 L54, L58 | SEQ: forward uses that are not flagged. §10.2 L206 rests premise (v)'s answer on §10.5 PL-14 (turn 5). §10.3.3 L120 uses PL-14, and "3 is a role" from §10.3.6, before either is introduced. §10.1 L54 and L58 justify their ceilings by §10.2. The same kind of use is flagged at §10.3.3 L114 and §10.3.7 L344 ("used here before it is introduced"). | normal | SEQ order | other | as cited | Add the same flag, or state the ground in place (L58: "CON-0080, CON-0004 have open items, F37") | — | — |

**Observations, not findings (one line each).**
- Change-log L30 and L31 cite several §10.3 lines one lower than the copy (written before the row C insertion). Their content is consistent with the sections they name.
- §10.2 L5 and §10.3.6 L320 ("decision record addendum to be recorded by the Governance Engineer") cannot be checked from my files.
- Candidate 2's admission still reads "for review" after two full rotations of Ch. 10. Whether a review has ruled on it is for the integration to establish from the settlements.

---

## Concepts cited (36; register rows read in the copy)
| CON | Use correct | Reason |
|---|---|---|
| 0004, 0005, 0016, 0063, 0071, 0072, 0077, 0085, 0089, 0102, 0121, 0125, 0127, 0132, 0143, 0150, 0158, 0164, 0168 (change-log only), 0173, 0179, 0191, 0201, 0214, 0217, 0221, 0231, 0232, 0237, 0242, 0260, 0261, 0264, 0265 | yes | Every badge matches the register status. Each use matches the register meaning: 0089 relative to a product; 0102 "held" in two senses; 0150 accountability needs a declared producer; 0221 U never laundered; 0232's kernel clause; 0237 merge; 0004 the canon scope kept apart from the rule's scope; 0260 "never a source" read as a norm. |
| 0080 | yes | §10.2 L140 names the gap operator without a badge; the PROVISIONAL badge follows at L143 in the same candidate block, and §10.1 L60 carries it. |
| 0141 | yes, S0 | The R-b re-run assigns owner 1, but candidate 1's concept list (§10.2 L82–89) does not list CON-0141. Recorded "S0 for review"; not a finding. |

## Role dependents
| CON | Line | Still depends? |
|---|---|---|
| CON-0089 | §10.1 L12 | yes: "A subdomain class is relative to a reference product `[CON-0089 · validated]`" |
| CON-0242 | §10.2 L197 | yes: "nor whether anyone but its producer has re-run the check (CON-0242: checkable is not checked) … Hence no guarantee" |

**Role tags (W8).** No section of §10.1–§10.3 carries a role tag; Ch. 10 has no claim headers. Change-log L31 records role marks placed in 10.SUMMARY, which is reader B's. Because no tag is present, there is no wrong tag. The criteria file classes "§10.2's candidates" as application.

## Carry item 8
| Line | Target named | Exists in the copy? | Says what it is cited for? |
|---|---|---|---|
| `10.01` L58 | "§10.2 candidate 4" | yes (§10.2 L134–147; the ceiling at L147) | yes ("S1 not shown"; the reason, open items F37, is at the target) |
| `10.02` L140 | "the research gaps G1–G10 below" | yes (§10.2.3 L210–223) | yes (keeps the homonym apart) |
| `10.02` L140 | "carry item 3" | not a book target. It is the carry list of the consolidation S0478–S0502 (change-log L29 agrees), and no file is named. | yes ("gloss and count restated"). Adequate as a provenance marker; adding "of the consolidation S0478–S0502" would remove the ambiguity. |

## Coverage

**TODO rows**
| Row | Status | Home |
|---|---|---|
| T10-01 | resolved, consistent | §10.1.3 |
| T10-02 | open, consistent; too narrow (A-03) | §10.1 row 1 |
| T10-03 | open, consistent | §10.1 L32 |
| T10-04 | open, consistent (all rows S0) | §10.1.2 |
| T10-05 | resolved, consistent | §10.3.6 |
| T10-06 | in part, consistent with §10.2 G rows and §9.18 L77–85 | §10.2.3 |
| T10-07 | open; defect A-07 | §10.2.4, §10.3.3 (c) |
| T10-08 | open (R-a/R-b not registered: 0 register hits) | §10.3.2 |
| T10-09 | open, consistent | §10.3.3 |
| T10-10 | resolved, consistent | §10.3.6 |
| G11 | open, consistent | §10.3.6 L291 |
| T10-11 | open (§10.4.3 is reader B's; the §9.13 L327 pointer exists) | §10.4.3 |
| T10-12 | open (scoped), consistent with §10.3 L171 | §10.4.3 |
| T10-13 | open, consistent (§10.3.6 L283) | §10.3.6 |
| T10-14 | open (reader B) | §10.4.5 |
| T10-15 | open, consistent (§9.10 L31) | §10.5.5 |
| T10-16 | resolved, consistent | §10.3.7 |
| T10-17 | open, consistent (§10.3.7 L345) | §10.3.2–3 |
| T10-18 | open | §10.2 grid |
| T10-19 | closed, consistent at L5, L28, L293–294, L323 | §10.3.0, §10.3.6 |
| T10-20 | closed, moved to T10-21 (5) | — |
| T10-21 | (5) open; Where omits §10.1 row 2 (A-02) | §10.5, §9.18.10 |

**Unhomed entries:** none. The unplaced items in the text are Q6, supersession, and admission of knowledge candidates (the last missing from T10-07: A-07). The g1/display class has no pointer in §10.1 (A-02).

**Change-log rows (L7–L31):**
- L7, L8, L9, L12, L14–L18, L20–L24: consistent with the sections they name.
- L10, L19, L25, L27: consistent in content; line numbers are as of their date.
- L29, L30: consistent; L30's "§10.3.7 L338" is now L339.
- L31: consistent; its §10.3 lines after L125 are one lower than the copy.
- L11 and L13 (the §10.4 and §10.5 parts): reader B's.

**Pointers to other chapters:** all checked by a numbered read. The stale ones are in A-09. The rest resolve:
- §9.6 L219; §9.10 L31, L150, L273; §9.11 L11, L48, L96; §9.13 L98, L327; §9.15 L75, L280;
- §9.16 L77, L79; §9.18 L70, L77–85, L95, L144, L273; §9.20 L134;
- §6.5.2 L29–31; §1.11 L57; §1.17 L36; §1.17.2 L27; §0.7 L20; map L89.

## SEQ order
- **Index:** a navigational table, so its forward terms are acceptable. The turn-order note (1→2→5→3→4, element numbers against section numbers) is consistent.
- **§10.1:** builds only on Ch. 0, Ch. 1, Ch. 6 and Ch. 9. Its record element (L70) is defined in place. Forward ceilings at L54 and L58 → A-12.
- **§10.2:** builds on §10.1 and Ch. 9. The status annotations pointing to §10.3.6 are update notes. L206 → A-12.
- **§10.3:** forward uses are flagged at L114 and L344 but not at L120 (A-12).

## Qualifier check

**How I identified the claims.** Ch. 10 has no "**Cn." headers. I took every statement carrying a status label (Src, Int, Ded, Hyp; found by a search for those labels) or a restrictive qualifier of the rulebook's set or its extension (only, conditionally, in part, not shown, not adopted, under (pN)/stipulated, for review, provisionally).

**Part B (written before Part A was opened)**
| Claim | Body sentence (quoted) | Inside / outside | Restatement lines checked |
|---|---|---|---|
| §10.1 L11 stipulations (Int) | "This section is therefore a counterfactual analysis" | inside | index L7 |
| §10.1 L36 the test (Int) | "The three are mutually exclusive by construction" | inside (follows from the definitions) | change-log L7 |
| §10.1 L54/L76 row 1 core, a hypothesis, S0 | "row 1 is core under every option … row 1's non-substitutability is a hypothesis" | inside in §10.1 | §0.9 L6, map L131, map L549: **outside** (A-05) |
| §10.1 L85 core under (b), S0 | "Core: … showing the well-foundedness status" | qualified "each S0", but see A-02 and A-03 | map L549 |
| §10.1 L71 record element (Int, S0) | "supporting"; "Rival … Not adopted" | inside | change-log L14 |
| §10.2 L24 method (Int) | "a result reads 'not excluded under reading X'. It never reads 'admitted'" | inside | change-log L9 |
| §10.2 L50, L53 (Int) | "Recorded, not resolved"; "Whether that distinction holds is turn 3's question" | inside | §10.3 L184 "holds provisionally (Int)": inside |
| §10.2 L73 (Ded from the grid) | "under the α reading no candidate meets 'all six' … No candidate is robust under every reading" | inside (checked cell by cell against L64–71) | — |
| §10.2 L178 (Int) | "left out because they have no domain model … (Int)" | inside | — |
| §10.2 L194 class definitions (Int) | "Hence no guarantee, as promise (b) says" | inside; L199 drops g1's caveat (A-06) | §10.1 L45 (A-06) |
| §10.2 L225 readability "not shown"; since then conditional on G3, G7, G10 | "That each class can be read from the record alone is not shown" | inside | L9, index L8, map L550: inside (they carry the condition) |
| §10.2.3 display assigned, conditionally on the fork | "the responsibility is assigned (conditionally on the fork)" | L9, index L8 and map L550 drop the condition and are stale: **outside** (A-01) | L9, index L8, map L550 |
| §10.2 L5 / §10.3.6 L320 admission (stipulated, for review) | "admitted (S0), derived by the Professor from rule (1), under (p2)/(p5), stipulated, for review" | inside at L5 and L320 | L8, L231, L235, §10.3 L3, index L8, map L552: **outside** (A-04) |
| §10.3.2 L55 owner readings (Int) | "This is untested; recorded as the condition under which the table holds" | inside (row headings say "by R-b") | index L9 |
| §10.3.3 L114 (Ded, guaranteed by g1) | "Guaranteed wherever g1 is applied unaltered … S0, for review" | inside | change-log L24 |
| §10.3.4 L201 (Ded, under R-b) | item 3, "The corpus did not treat …" | item 3 is not a Ded step (A-08) | map L551: inside ("not sufficient as established") |
| §10.3.6 L256 definition (Int); L266 compatibility (Ded) | "K2-r … unchanged, under premise (p4)"; "K2 is not adjusted" | inside (premises (p1)–(p6) stated) | index L9, map L552 |
| §10.3.7 L343 | "No such act is recorded, so the assignment stays stipulated" | inside | map L552 ("the kind assignment stipulated"): inside |

**Part A dispositions.** `QUALIFIER-PART-A.txt` holds sections for §8.195–§8.198 only and no flag whose "Where" lies in chapter_10 (a search for 10.0 or chapter_10 matched only the command line). There is therefore no flag to dispose of in my sections. None of my hand-found drops (A-01, A-04, A-05, A-06) was flagged by the tool, which is the tool limit the Governance Engineer stated.

## Checklist (item 11), every claim
| Claim or area | Item | Evidence |
|---|---|---|
| §10.2.3, §10.1.3 | existing home missed or its qualification dropped | A-01 (PL-14, §10.3.6); A-06 (§9.18.5's over-approximation) |
| all | divergence in method; "Kernel preserves"; E10; CON-0080's gap | Kernel preserves and E10: no occurrence (search). CON-0080 badge carried (L60, L143). |
| T10-07 | homonym | A-07 ("admission"). Also "contested" against "disputed" handled (§10.3 L73); "owner" in three senses handled (§10.3 L281). |
| all | the ideal state and its knowledge | no occurrence (search: ideal, Knower, Lord) |
| §10.2.3 | evidence classes and empty answers | "not attested … relative to E" and "in the record at this cut" (L206) are correct; U kept apart (L199) |
| §10.3.4, §10.3.6, §10.2 L73, §10.3.3 L114 | derivations | A-08. The other Ded items state their premises. |
| §10.2 L49 | a source's own grade | A-11. S0150's "probably" is kept (L21). |
| §10.2 L8 and others; map | restatements | A-04, A-05, A-06 |
| §10.1.5, §10.2.5, §10.3.5 | "What does not hold" | each entry follows from its review finding; none is stronger than its claim |
| §10.1 L24, L30; §10.2 L56; §10.3 L49, L208 | lineage | A-10; the rest are consistent (S0178 cites the v3 line, L37–40; S0198 and S0199 are one chain) |
| §10.1, §10.2.1, §10.3.1 | standing | advisers are marked as advisers (S0149, S0162); the ARB ruling is "relayed"; the Principal's acts are cited as acts |
| anchors | anchors and quotations | Checked by numbered read and correct: S0035 L30, L71, L72; S0036 L86–92, L138, L143; S0033 L29, L83, L111, L176; S0150 L584–592; S0034 L20–33, L109–121; S0162 L23, L62–72; S0175 L93; S0171 L23; S0151 L415–417; S0196 L248, L262–278; S0178 L37–48; S0091 L65, L70, L181, L188; S0198 L62–64; S0199 L78–121. Defects: A-08 (S0033 L85, L130), A-11. |

## R2 (`--scope 10.00,10.01,10.02,10.03,10.99`, `--no-corpus`)
- 73 tier-D tokens are in scope; there are no tier A tokens. Tiers B and C are not computed under `--no-corpus`.
- **Judged one by one, none a finding.** All are ordinary English, or are defined in place:
  - "promise" (§10.1 L41), "enforcer" (§10.3 L61), "proviso" (the proviso in refuted's definition, L195), "pin"/"pins" (§0.7 L20);
  - "seam" (CON-0085's wording), "falsifier" (used book-wide), "mandate" (the named document), "subdomain"/"strategic" (DDD terms, the classes defined at §10.1.2);
  - "model-checked" (v14, v20, check 32), "disjoint" (mathematical), "currency" (current(k, t), §0.1);
  - the remaining 60 (for example adjusted, assemble, discrepancy, grouped, staying, organised, analogous, unaffected, unaltered, resolving, responsible, duties, assembled, mutually, assembly, grounded, affect, assess, classed, guaranteed, moving, argued, paragraph, provided, showing, speak, receive, hand, included, defeat, annulled, resting, yield, rejection, task, judged, goes, ones, making, claimed, warning, instrument, compared, procedure, critical, plus, qualified, refutation, derive, placed, necessity, authorised, treat, take, changed, rest, still, keep, single-owned, publishes) are plain words used in their ordinary sense.

## Coverage of sections
| Section | Read |
|---|---|
| 10.00-index.md | in full |
| 10.01-subdomains.md | in full |
| 10.02-bounded-contexts.md | in full |
| 10.03-ownership-of-invariants.md | in full |
| 10.99-change-log.md | in full, every row |
| TODO.md | in full, every row |

**Not covered:**
- source rows of §10.1.1 that I did not open: S0365, S0392, S0612, S0168 and S0991;
- S0091's C-6 wording;
- the §10.4 and §10.5 parts of index and change-log rows (reader B).

---

## Files opened and commands run

**Opened (Read tool):**
- review/CONSOLIDATION-S0724-S0754/COMMISSION-A.md, REVIEWER-NOTE.md, SCOPE.md
- 03-methodology/REVIEWER-INSTRUCTIONS.md
- review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md
- BOOK-UNDER-REVIEW/06-theory/manuscript/chapter_10/10.00-index.md, 10.01-subdomains.md, 10.02-bounded-contexts.md, 10.03-ownership-of-invariants.md, 10.99-change-log.md, TODO.md
- **Failed attempts (disclosed):** (1) BOOK-UNDER-REVIEW/chapter_10/10.00-index.md, a wrong path; no such file. (2) review/CONSOLIDATION-S0724-S0754/ROLE-CLASSIFICATION-PROPOSAL.md, a mistaken folder for the role file; no such file. Nothing was read from either. (2) named a file in my folder that is not on my list.

All paths below are under /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/ unless they are corpus files.

**Bash (absolute paths throughout):**
1. `mkdir -p` my scratch dir, then `grep -n "role:"` over the four Ch. 10 sections.
2. `grep -o -n "CON-0[0-9]*"` over the six Ch. 10 files.
3. `head -1` and `grep -E` on BOOK-UNDER-REVIEW/06-theory/CONCEPT-REGISTER.tsv (the cited CON rows: status, location, role, meaning; three calls). The first output was saved by the harness to a file under ~/.claude/projects/…/tool-results/bvx3zpsbi.txt, which I did not open.
4. A no-op command that set `L=<lane root>`, unused for any path (disclosed under item 13).
5. `book_search.py --help` (the copy's tool).
6. `undefined_terms.py --root <copy> --help`; then `--no-corpus --scope 10.00,10.01,10.02,10.03,10.99` → reader-A/r2.txt.
7. `mechanical_checks.py --root <copy> --files` the six Ch. 10 files → reader-A/mech.txt.
8. `book_search.py` for "^#+ *0\.11", "0\.11 ", "§0\.1 " and "both values"; then for section headings 9.18, 9.10, 9.15, 6.5, 1.17, 0.7, 9.11, 9.13, 9.16, 9.20, 1.11, 9.19, 9.4; then for "presentation obligation", "single ownership test", "evidence about boundaries, not proof" and "pin"; then for "senses of .admission" and "admission of candidates"; then for "^#+ .*C4\..*admission" and "three senses".
9. `grep -n` on chapter_00/00.01-the-problem.md; `grep -n` and `sed -n 20,45p` on chapter_00/00.00-index.md.
10. `corpus_quote_check.py` on 10.01, 10.02 and 10.03 → reader-A/quotes.txt.
11. `head -2` and `grep -E` (by ID column) on CORPUS-ALLOWED.tsv.
12. Numbered `awk` reads of corpus files:
    - S0035 (2026-08-02-knowledgeos-strategic-domain-discovery.md);
    - S0036 (KnowledgeOS_Platform_Capability_Model.md);
    - S0033 (2026-08-02-knowledgeos-strategic-boundary-consolidation.md), with a grep for "INTERNAL SUBSYSTEM" and "capability family";
    - S0150 (brainstorming/_misc/20260819-225329-ip-protection-secrecy-strategy.md);
    - S0034 (KnowledgeOS_Engineering_Knowledge_Domain_Model.md);
    - S0162 (brainstorming/20260819-205757-ddd-correction-verification-verdict.md);
    - S0175 (architecture/06-KnowledgeOS-Operating-Model-and-Product-Architecture.md), with a grep for v3-line IDs and "Review Set";
    - S0171 (brainstorming/_misc/20260819-221159-digitalization-robot-vision.md);
    - S0151 (brainstorming/20260819-205541-kos-ddd-architecture-v3-duplicate.md);
    - S0196 (architecture/20260821-2229-PKS-Current-Architecture-Baseline-Stage-2.md);
    - S0178 (architecture/01-KnowledgeOS-Domain-and-Context-Architecture.md);
    - grep reads of S0091 (architecture/2026-08-18-KOS-AIP04-DISCOVERY-001-adr-aip-04-capability-discovery-proposal.md), S0198 (reviews/2026-08-21-KOS-EP01-P3-aip-reconstruction-hpa-review.md) and S0199 (reviews/2026-08-21-KOS-EP01-P3-findings-independent-verification.md).
13. Copy reads by awk, sed and grep:
    - THEORY-MAP.md L89, L131, L515, L549–552, F22 lines, "admission is underdetermined", the §10 lines;
    - chapter_09/09.06 L219; 09.18 (L70–85, L95–96, L144, L185–200, L273, headings); 09.10 (L31, L150, L179, L277, Q3 lines); 09.15 L75, L280; 09.11 L11, L48, L96; 09.13 L98, L327; 09.16 L77, L79; 09.20 L134;
    - chapter_06/06.05 L29–31; chapter_00/00.07 L20; chapter_00/00.09 L6; chapter_01/01.17 L36;
    - chapter_10/10.05 (PL-14 lines and L275–282; cited by my sections);
    - a grep of 10.03 for "contested"; a count of "R-b" in the register.
    One call used a `B=x` assignment (unused); one call began `cd /tmp &&` followed only by absolute paths; one call held an empty `for t in x` loop with no path. All three are disclosed.
14. `inbound_citations.py --root <copy> --help`; then "§10.2.3" (refused, exit 2); "§10.2" → r3-10.2.txt; "§10.1" → r3-10.1.txt; "§10.3" → r3-10.3.txt; each filtered by grep.
15. `wc`, `grep` and `head` on review/CONSOLIDATION-S0724-S0754/QUALIFIER-PART-A.txt, run after Part B was drafted.
16. `register_home_check.py --root <copy>` → r1.txt (0 flags).

**Scratch outputs:** /tmp/claude-1891886374/s/898727496504/scratchpad/reader-A/r1.txt, r2.txt, mech.txt, quotes.txt, r3-10.1.txt, r3-10.2.txt, r3-10.3.txt.

**Not reached:** 02-FILES.jsonl, 00-access/, any working chapter file, the working map, register, outline or summaries, sealed or hold-out files, and any git command. Nothing in the repository was edited.
