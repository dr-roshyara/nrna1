CONSOLIDATION S0428–S0452: REPORT D

## 0. Starting-context disclosure (D-T1)
| Item given to me | Used? |
|---|---|
| Agent system prompt (independent reviewer, read-only, open only listed files, report at end) | Used, as binding limits |
| Global user CLAUDE.md (SDK notes, model IDs, caching) | Not used |
| Project CLAUDE.md (voting-platform overview, DB testing rules) and project `.claude/CLAUDE.md` (EP-01, methodology freeze, DDD discipline, session or commit rules) | Not used for content. Its "strongest statement ≤ evidence" line matches REVIEWER-INSTRUCTIONS, which is the rule I applied |
| Git status snapshot (branch `election-flow-updated`; modified and untracked files, including `tmp/corpus-reading/START-TIMES.tsv`) | Not used. It names no `00-access/` file |
| Five recent commit subjects (access record entries; "consolidation S0428–S0452 — reviewer note corrected"; "D-T3 investigation mandate"; "frozen copy") | Not used. I opened no file they name beyond the commission's list |
| Commit-attribution reminder, MCP server instructions, environment block | Only the environment block was used, for paths and scratch |
| Caller's dispatch, and the coordinator's later message ("run stopped early on a usage limit; continue") | Used: I resumed under the same rules |

Process independence: I did not write the work under review. This is process independence, not personal independence.

## 1. Assessment (3 lines)
§8.117–§8.120 are reliable within their stated scope. The quotations I checked are faithful, the role tags are almost all correct, and the settled restatements hold against the sources. The largest risks are in the consolidation's own records, not in the four sections:
- the D-05 progress note misstates how the windows recorded D-05;
- the summary, map and index state §8.118 C2's divergence without its settled R3 condition;
- one exposure in §8.117 C3 is stated as "live" on evidence that shows only an injected refusal.

## 2. Findings (ranked; all normal; 0 critical, 0 high)
| ID | Section | Finding | Sev. | Evidence | Correction | R3 lines | Resolved when | Window | Source | Settlement / draft | Role, tag right? |
|---|---|---|---|---|---|---|---|---|---|---|---|
| D-01 | §9.22.6 L161 D-05 note; 09.99 L117 | The note says each window C118–C126 "recorded itself independent of D-05". **False.** §8.113 L3: "C4 relies on … that answer". §8.114 L3: "C3 relies on it as decided". §8.115 L3 records no D-05 disposition. §8.118 L6: "touches … only as one-voice evidence". "Two windows bear on it" also omits §8.112 C1 (which opened the P-field boundary question), §8.115.3 L65 ("dependencies and assumptions have no field") and §8.120 C1 L55 (the Decision's "conditions" mapped to the P-field question). The core claim, "no field newly tested", holds: relying on a decision is not testing a field | normal | the header lines quoted; R3 output for §8.112 C1 | Replace with the actual disposition per window: C118, C122, C123, C125, C126 independent; C119, C120 rely on D-05 as decided; C121 none recorded; C124 one-voice. List the bearing items as §8.112 C1, §8.115.3 L65, §8.118 C1 (b), §8.119 C3, §8.120 C1. Keep "no field newly tested" | 09.99 L117: keep (it states only the core claim) | at settlement | consolidation | none | record before freeze | n/a |
| D-02 | §8.118 C2 as summarised: index L133, THEORY-MAP L292, SUMMARY L125 | "Insufficient support shows as 'supported'" is stated unconditionally. §8.118 L74's settled R3 note (C125 W-02) makes it hold only on the gloss's reading; on the rival reading the value shows "not attested". The summary and map state it more strongly than the section | normal | §8.118 L74; S0446 L307–318 defines none of the four values (checked) | Add "on the gloss's reading (§8.118 L74)" to each | index L133; MAP L292; SUMMARY L125: amend. §8.119 C2 L71 already carries the condition: keep | at settlement | C124 | S0446 | index, map, summary | n/a |
| D-03 | §8.117 C3, "Orphans without concurrency … now live" | S0439 L226–236 shows `written: ["REGISTER"]` on an **injected** HANDOFF refusal. That shows the code path. It does not show that a non-concurrent refusal can occur in use, so "live" is stronger than the evidence. The START-from-argument exposure is fine | normal | S0439 L226–236 (checked); §8.115 index row: "partial writes also on injected refusals" | Rephrase: "the same orphan arises on any HANDOFF refusal (shown under injected refusal); whether a non-concurrent refusal occurs in use is not shown" | §8.117 L43 (plain language); index L132; MAP L291; SUMMARY L122: amend wording | at settlement | C123 | S0439, S0444 | settlement (W-04) | application: right |
| D-04 | §8.117 C3 role list | "the registry, Obs": Obs is a label, not a W8 role | normal | §8.117 L92 | "the registry, record of the estate (Obs)" | none inbound | at settlement | C123 | S0445 L80 | draft text | wrong tag |
| D-05 | SUMMARY block 6 | Under W8 §3.3, summaries mark roles. Only the §8.112 lines carry role marks; §8.113–§8.120 carry none | normal | SUMMARY L103–133 against L100–102 | Add role marks, taken from the section headings | none | at settlement | consolidation | — | summary | missing tags |
| D-06 | SUMMARY L121 | "entering D only through roots and holders designated outside it" drops the second channel, "and through attribution D cannot check". With "only", the line is false as stated | normal | §8.117 C2; index L132 | Add the attribution channel | none | at settlement | C123 | S0443 | summary | — |
| D-07 | SUMMARY L129 | "a claim-type promotion rule needs a field D lacks" drops "a guard decided against (T9-20)" and the condition "as a display rule". Stated more widely than §8.119 C3 | normal | §8.119 L93; index L134 | "a guard decided against; as a display rule it needs a claim-type field D lacks" | none | at settlement | C125 | S0449 L981 | summary | — |
| D-08 | BOOK-OUTLINE L55 | The convention says new text writes "not built in the estate / in D … as in §8.112–§8.120". §8.112 L40 has a bare "not built, not refuted" (after "no field"). The other uses in §8.112–§8.120 are qualified ("in D", "in it") | normal | search of §8.112–§8.120 for "not built" | "as in §8.113–§8.120 (§8.112 L40 bare; not swept)", or qualify §8.112 L40 in its own commission | none | at settlement | consolidation | — | record before freeze | — |
| D-09 | §9.23.5 item 1 L71 | "origin's record half … follows from AoT (**Ded, by the reading-2 run above**)". A model run cannot establish a derivation, and §9.23.6 L98 says "the toy models check form only". The derivation is item 1's argument (Th1 tombstones only by a recorded removal naming its target), which is a sketch | normal | §9.23 L70–71, L98 | "(Ded sketch from Th1 step 7 under reading 2; the reading-2 run shows the forge breaks AoT)" | §9.22 L58, index L33, MAP L479 repeat only the consequence: keep | at settlement | — | none | decision passage | n/a |
| D-10 | §9.23.5 item 3 L83–89 | "The rest of this item records the position under reading 1, kept as history" also covers L84–88 ("Nothing in D already refuses it"). That is still true under reading 2: AoT is a premise (A_T held as premises), not a guard. The gap closes at the level of the premises, not enforcement. L89's "no further member is needed" is the Professor's inference, unmarked | normal | §9.23 L83–89; §9.22 L58 ("held as premises") | Add: "under reading 2 the gap closes among A_T's premises; L84–88 still hold for enforcement"; mark L89's inference as Int | 09.00 L33 "the evidence-entry gap closes"; MAP L479; §9.22 L58: add "(among the premises)" | at settlement | — | none | decision passage | n/a |
| D-11 | THEORY-MAP L479; L470 | (a) The turn-3 line still heads "§9.23, settled in part", while §9.23 L3 and index L33 say settled. (b) L470: "23 of 25 allowed sources" (25 sources, 23 allowed; the SCOPE says "23 allowed") | normal | MAP L479, L470; SCOPE header | "settled"; "23 of 25 sources (all 23 allowed)" | none | at settlement | — | — | map | — |
| D-12 | 08.99 L171 | "§8.118 L82 updated (W9)": L82 in the copy is C3's S0446 record line, unrelated to §8.117. Per REVIEWER-NOTE item 7, the pointer is stale, not missing content. §8.118 L5 names the update as the coverage line, now L117–118 | normal | §8.118 L5, L82, L117–118 | "§8.118.4 (now L117–118) updated" | none | at settlement | C123 | — | change log | — |
| D-13 | §8.117 coverage | S0445 L21's adopted capability is not covered. The human declares a responsibility, the runtime declares its process identity, and the bootstrap binds them. That bears on I11, the actor–holder link | normal | C123 inventory S0445 item 2 | One line in §8.117.3: record, mapping I11 in part | none | at settlement | C123 | S0445 L21 | omission | supporting/viewpoint expected |

Spelling note (R2, one line): "authorised" and "authorized" are both used in §8.117–§8.120 with one meaning. This is not a defect of meaning.

## 3. Change log `08.99` L170–176
| Row | Holds? |
|---|---|
| L170 §8.118 new | holds (§8.118 L3–4) |
| L171 §8.117 settled | holds (20 findings, 5 high), except "§8.118 L82" (D-12) |
| L172 §8.119 new | holds |
| L173 §8.118 settled | holds (18, 3 high; §8.119 reworked under W9, §8.119 L71, L91) |
| L174 §8.120 new | holds |
| L175 §8.119 settled | holds (14, 1 high); the R3 notes are at §8.118 L74 and L121, verified |
| L176 §8.120 settled | holds (14, 3 high) |

## 4. Decision passages
The decision as the copy records it: the Principal, 2026-11-28, "AoT reading: (b), as fidelity, not granularity". The question as put: (a) "appends an entry"; (b) "appends the entry the input carries".

| Passage | Verdict | Evidence |
|---|---|---|
| §9.23 L66 (R3) | Records it as made. The gloss "exactly the entry or entries … nothing else; states nothing about how many" is a fair reading of "fidelity, not granularity", but it is unmarked Int | L66 |
| §9.23 L71 | Records it as made. The consequence comes from settled item 1, but its Ded label rests on a model run (D-09) | L70–71 |
| §9.23 L83 and its R3 note (copy L89) | Records it as made. "Gap closes" and "no further member needed" need the premise or enforcement qualifier (D-10) | L83–89 |
| §9.23 L93 | Records it as made, and nothing beyond it | L93 |
| §9.20 L78 | Records it as made | R3 note |
| §9.22 L58 | Records it as made (D-10 qualifier) | R3 note |
| 09.00-index L33 | Records it as made; "Question G open" is correct | row |
| 09.99 L116 | Records it as made; every changed place listed exists. Out of scope: the map line it updated still says "settled in part" (D-11) | row |

## 5. Recorded before the freeze
- **"Not built" convention (BOOK-OUTLINE L55).** It applies the homonym split (§8.26 C6 = not built in the estate; §8.104 C3 = no operation or field in D, both verified) and nothing beyond it, except the "as in §8.112–§8.120" claim (D-08). D-4's own text (the S0403–S0427 integration report) is not on my list, so whether the convention matches D-4 is unverified.
- **D-05 progress (`09.22` L161; `09.99` L117).** It applies D-05's "report as in progress, with the fields tested". The core claim holds; the supporting clause does not (D-01).

## 6. THEORY-MAP
- **L286–290 (C118–C122):** checked against the index rows and claim headings of §8.112–§8.116. They hold. L286's "the producer's context, model and method are the open warrant fork" is a slight merge: §8.112 C2 says "no field: more evidence for the fork". This is a wording point.
- **L291:** holds (D-03 applies).
- **L292:** holds, except D-02.
- **L293, L294:** hold.
- **L469:** holds.
- **L470:** 439 = 416 + 23 holds; wording (D-11 b).
- **L479:** see D-11 a. Its R3 note records the decision correctly.

## 7. Summary block 6 (L95–133)
- **L97:** holds. "One adviser's line in the … conversation 02:20–03:36" spans several replies; §8.117 and §8.120 call each cluster "one conversation", so "conversation" in the singular for the whole block is Int.
- **Hold:** L100–118, L120, L127–128, L131–133.
- **Defects:**
  - L121: D-06.
  - L122: holds subject to D-03.
  - L125: D-02.
  - L129: D-07.
  - Role marks: D-05.
- **Not yet written:** no summary of Ch. 2 or Ch. 3 exists. Since both chapters are rotated at this consolidation, one is due under K3 if the Professor applies K3 to rotated chapters; that is the Principal's or the Professor's call.

## 8. Coverage against the inventories (C123–C126)
| Item | Status | Home |
|---|---|---|
| C123 S0441 items 1–7, 9, 11–13, 14a–d | COVERED | §8.117 C1, .3, homonyms |
| S0441 item 8, three-layer AI assurance (L530–575) | MISSING (minor; supporting) | — |
| S0441 item 10, lens results (name–referent resolution before retrieval relates to §8.5 C1) | JUSTIFIABLY EXCLUDED (reported L579–806); the referent-first mapping is unused | §8.117.4 |
| S0441 14e (Human Evaluation Tier A against HITL Tier C); item 15, pattern-matrix open question | MISSING (minor; source defect and open question) | — |
| S0442 items 1–5, 8–11 | COVERED | C3, .3 |
| S0442 item 6, "strict improvement" (also S0444 L39) | DISTORTED by omission: §8.117 C3 adds exposures but never engages the claim (compatible) | C3 |
| S0442 item 7 | MISSING (minor) | — |
| S0443 items 1–11, 13, 14a | COVERED | C2, .3, .4 |
| S0443 9c (inverted quadrant), 14b, 14c | MISSING (minor source defects) | — |
| S0443 item 15 | COVERED | .5 C2 answer |
| S0444 items 1–5, 7, 8, 10 | COVERED | C3, .3 |
| S0444 item 6 (AST-018 canonical route), 9 (four or five states) | MISSING / reported (state blocks, .4) | — |
| S0445 items 1, 4, 6–11 | COVERED | |
| S0445 item 2 | MISSING | D-13 |
| S0445 item 3 | MISSING (minor) | — |
| C124 S0446 items 1–15; tensions C1–C4, C6; trivial case | COVERED | §8.118 C1–C3, .3, .4 |
| S0446 Invariant 3 | COVERED in part (C3 soundness) | |
| S0446 tension C5 (evidence typologies mix dimensions) | MISSING (minor) | — |
| C125 S0448 items 1–9, 11–19 | COVERED | §8.119 C1–C2, .3, .4, lineage |
| S0448 item 10's competing explanations H1–H5 (L301–353) | MISSING (minor; belongs with §8.118 C2's rival explanations, one voice) | — |
| S0449 items 1–16 | COVERED | the intervention loop (L517–555) only by the .3 lines, minor |
| C126 S0450 items 1–8, 10–15 | COVERED | |
| S0450 item 9; the seven-lens mismatch | MISSING (minor) | — |
| S0451 items 1–12, 14–15 | COVERED | |
| S0451 item 13, agent rule (L928–968) | MISSING (minor) | — |
| S0452 items 1, 3–11, 13–16 | COVERED | |
| S0452 item 2; item 6's proposition states; item 12's definition (L536–550) | COVERED in part / MISSING (minor) | — |

## 9. Concepts cited (the copy's register)
| ID | Status | Meaning | Use |
|---|---|---|---|
| CON-0120 | VALIDATED | an absence claim needs its search scope | Correct in §8.120 C3. In §8.119 C3 and §8.120.3 it is extended "in direction" to selection; marked as such, acceptable |
| CON-0125 | PROVISIONAL | the factors of a check's independence | Correct (§8.119 C2) |
| CON-0127 | VALIDATED | independence on the record is one-sided | Correct (§8.117 C3) |
| CON-0128 | PROVISIONAL | corroboration counted in independent information | Correct (§8.119 C2; §8.118.4) |
| CON-0175 | PROVISIONAL | the supersession recognition rule | Correct (§8.119.3) |

## 10. R2 (`--scope 08.117,08.118,08.119,08.120`)
- **Tier A in scope (1):** BM25. An eponymous retrieval term kept as such (§8.117 L14); acceptable.
- **Tier D, 111 candidates, judged:**
  - Ordinary English, defined where used: agentic, anthropomorphism, cookbook, descend, dialogue, seek, shuffled, stray, biased, situational, technique, influence, interaction, mislead, obtained, consecutive, cluster, convergent, estimator, explanatory, extracting, rating, considered, plainly, unattributed, unreconciled, entering, prefer, weighed, acquire, discharged, preparation, extract, connection, injected, converging, genuine, nearly, diverge, restating, unchecked, want, prepared, conclude, combined, resting, yield, disclosure, memory, snapshot, conversation, heading, weak, weight, topic, data, discovery, procedure, settle, material, reached, refute, placed, quote, restate, treat, beyond, challenge, opened, exactly, plain, come, place, leave, keep, agree.
  - Tool stemming artefacts, no defect: generou, polaritie, sketche, establishe, replie.
  - Source terms glossed in the sections' homonym lines or claims: evidence-quality, observer-role, philosophy-of-science, progressive, never-examined, causal-inference, forcing, producer-recorded, inferential, statistic, abstain, abstention, utterance, statistical, exposure, stability, reliability, explanation, registry.
  - Book terms defined elsewhere: factor-independence (§8.98 C1; E-1), joint-evidence (THEMES row 20; §8.110 C2), device (W8), gloss, axiom (Ch. 1), falsifier (§9.18), authorised, warrant (§8.106 C2).
  - None is a defect, apart from the authorised/authorized spelling note.

## 11. R3
Inbound lines for each correction are in the table's R3 column. The tool's output for §8.117 C2, §8.117 C3, §8.118 C2, §8.119 C3 and §8.112 C1 was read, and every claim-level inbound line was dispositioned:
- §8.117 C2 inbound (§8.118 L117, §8.120 L96): keep.
- §8.118 C2 inbound (§8.119 L74; 08.99 L175): keep.
- §8.119 C3 inbound (§9.22 L161): amend, under D-01.
- §8.112 C1 inbound: 13 lines, keep. §8.120 L55 and §8.115 L65 supply D-01's correction.
- §9.23.5 and §9.22.6 have no claim-level inbound lines (the tool finds no home for subsection targets).

## 12. Mechanical and quotation checks
- **R1:** 242 rows, 0 flags.
- **mechanical_checks:** 372 references resolved, 0 unresolved, 0 duplicates.
- **corpus_quote_check:** reported 0 quotations found in all four files, so it checked nothing (a tool limit). I ran my own local script instead: 301 quoted strings checked against the window sources. The misses were book-internal quotations, multi-line diagrams, and straight-for-curly quote swaps. The 25 source lines I checked by hand are all faithful in meaning, including:
  - S0444 L13, L16, L36–43;
  - S0445 L14, L17, L31, L80;
  - S0446 L292, L1207, L1279, L886;
  - S0448 L88, L252, L1006, L2178, L2269, L2542;
  - S0449 L209, L981, L1052;
  - S0450 L11, L623, L1000;
  - S0451 L254, L726, L903;
  - S0452 L495, L737, L894, L962;
  - S0441 L13, L1941; S0443 L8, L100, L1189.

## 13. Coverage of sections
- **Read in full:** §8.117, §8.118, §8.119, §8.120; index L120–135; 08.99 L165–178; §9.23 (all); the four inventories; the role criteria.
- **Read in part, as cited:**
  - §9.20 L74–82; §9.22 L54–62 and L155–168; 09.00 L30–33; 09.99 L110–117;
  - BOOK-OUTLINE L40–60; THEORY-MAP L282–296 and L462–482; SUMMARY L1–12 and L90–133;
  - headers and cited lines of §8.112–§8.116, §8.26, §8.104 and §8.105 L32.
- **Not checked:** D-4's decision text (not on my list).

## 14. Summary (≤15 lines)
1. §8.117–§8.120 hold against their sources; no critical or high findings; 13 normal findings.
2. The D-05 progress note's core claim holds, but its per-window dispositions are wrong (D-01).
3. §8.118 C2's settled condition is lost in the index, map and summary (D-02).
4. One §8.117 C3 exposure is overstated as "live" (D-03).
5. The AoT decision is recorded as made in all eight passages.
6. Two of those passages need qualifiers: a Ded label on a model run (D-09), and "the gap closes" holding at the level of the premises, not enforcement (D-10).
7. Summary block 6 lacks role marks and has three lines stated more strongly than their sections (D-05, D-06, D-07).
8. Coverage is good; one material omission (D-13, the S0445 binding capability) and some minor source defects are missing.
9. Map wording points are in D-11; one stale change-log pointer is D-12.

**Out of scope (one line each):**
- THEORY-MAP L480 still lists Ch. 8 as §8.1–8.111 and Ch. 9 as §9.1–9.22.
- §9.23 L3 still says "One question for the Principal (9.23.6)" after the decision.

Process independence: process independence only. I wrote none of the work reviewed and saw no other reviewer's report.

## 15. Files opened, and every command and search
**Files opened (Read):**
- …/CONSOLIDATION-S0428-S0452/COMMISSION-D.md, REVIEWER-NOTE.md, SCOPE.md
- 03-methodology/REVIEWER-INSTRUCTIONS.md; 03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md
- review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md
- Copy (BOOK-UNDER-REVIEW/06-theory/manuscript/): chapter_08/08.00-index.md (L120–154); 08.117-…, 08.118-…, 08.119-…, 08.120-… (full); 08.99-change-log.md (L165–178); chapter_09/09.23-the-independence-of-a-t.md (full)
- Working review folders (SCOPE §2.3): review/C123-S0441-S0445/STEP1-INVENTORY.md; review/C124-S0446/STEP1-INVENTORY.md; review/C125-S0448-S0449/STEP1-INVENTORY.md; review/C126-S0450-S0452/STEP1-INVENTORY.md

**Bash (each file named by full path; no globs, no recursion, no listings, no git):**
- `test -f` on the copy paths (chapter_08 index; tmp/tools/book_search.py; chapter_09 files; BOOK-OUTLINE; THEORY-MAP; SUMMARIES/08.SUMMARY.md), and on the inventory paths in the copy and in the working review folders.
- `mkdir` of my scratch directory.
- `wc -l` on §8.117–§8.120, 08.99, and the §9.20, §9.22, §9.23 files.
- `grep` / `sed -n` / python excerpts on copy files:
  - 09.00 L30–33; 09.99 L110–117; §9.20 L74–82; §9.22 L54–62, L155–168;
  - §8.112–§8.116 (D-05 or P-field mentions, header lines 3–9; §8.112 L40; §8.113 L22, L81; §8.114 L98; §8.115 L3–9, L65; §8.116 L24, L68, L98, L146; claim headings);
  - "not built" search over §8.105 and §8.112–§8.120; §8.105 L32;
  - §8.26 and §8.104 (filenames taken from index L42 and L119; grep for C6, C3 and "not built");
  - BOOK-OUTLINE L40–60; THEORY-MAP L282–296, L462–482; SUMMARY L1–12, L90–133;
  - CONCEPT-REGISTER.tsv header and rows CON-0120, 0125, 0127, 0128, 0175.
- CORPUS-ALLOWED.tsv: `head -2`; `grep -P` for the S0439–S0452 rows.
- Corpus (allowed, `match`): `sed -n` on the cited lines of S0439, S0441, S0443, S0444, S0445, S0446, S0448, S0449, S0450, S0451, S0452.
- Lane tools, all with `--root <copy>` from the first call:
  - register_home_check.py;
  - undefined_terms.py `--help` (ran the full list; output not used) and `--no-corpus --scope 08.117,08.118,08.119,08.120`;
  - mechanical_checks.py `--files` (the four sections);
  - corpus_quote_check.py (the four sections);
  - inbound_citations.py ("§8.117 C3", "§8.118 C2", "§8.119 C3", "§8.117 C2", "§9.23.5", "§9.22.6", "§8.112 C1").
- `sed -n`/`grep` on tmp/tools/undefined_terms.py and inbound_citations.py (usage headers only).
- One local python script comparing quoted strings in §8.117–§8.120 with their window sources (read locally; nothing sent out).

**Outputs** are in /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/consol-d/ (r1.txt, r2.txt, r3.txt, mech.txt, quote.txt).

**Not reached:** `00-access/`, the working chapter, map, register, outline or summary files, BASELINE-REVISIONS, 02-FILES.jsonl, git history, and any sealed, hold-out or quarantine file. No file was edited and nothing was sent outside.
