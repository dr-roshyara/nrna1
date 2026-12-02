CONSOLIDATION S0597–S0621: REPORT D

## 0. Starting-context disclosure (D-T1)
- **Instruction files given to me:** the user's global CLAUDE.md (notes on models and the SDK), the project CLAUDE.md (the voting platform) and the project .claude/CLAUDE.md (engineering process, EKS, session and commit rules, and "the strongest statement made must never exceed the strength of the available evidence").
  - I did not use them for any verdict.
  - One use: §8.162 C1 ("Modesty") refers to "the project's own instruction file", and I recognised the shared wording of the .claude/CLAUDE.md rule. That recognition is not relied on by any finding.
- **Repository state shown:** git status on branch election-flow-updated. It lists modified files, among them a `00-access/consolidations/S0597-S0621/TIME-TABLE.tsv` and lane `START-TIMES.tsv`. **Not used, not opened.**
- **Recent commit subjects shown:** five (bbb33d4da … 8d06c2074, including "consolidation S0597–S0621 frozen copy"). **Not used.**
- **Other injected text:** the reviewer system prompt and the dispatch message (both **used**, as binding); MCP server instructions; the commit-attribution reminder. **Not used.**
- **Deviations, disclosed:**
  - **(a) Directory listings.** In my third command I ran `ls` on the copy root and on `BOOK-UNDER-REVIEW/06-theory/manuscript`, which the no-listing rule forbids. I used only the folder names it showed. No finding relies on it.
  - **(b) Order of Part A and the hand check.** I read the Part A tool output before my hand check of the index rows and map lines, not after as the rule requires. My hand check was still done line by line (§3 below).
  - **(c) An over-wide first read.** It took lines 165–180 of `08.00-index.md` and lines 255–270 of `08.99-change-log.md`. Its output went to a persisted file. I saw only the preview (the rows for §8.150 and §8.151) and did not open the rest.
  - **Nothing in `00-access/` was opened.** No git history, diff or blame was used.

## 1. Findings

Fields: severity · evidence · correction · R3 · window · source · whether settlement or draft text · reconstruction (.2) or claims · class · role and whether the tag is right.

| ID | Section | Finding | Sev. | Evidence | Correction | R3 lines (disposition) | Win. | Src | Settl./draft | Where | Class | Role, tag right? |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| D-01 | §8.160 C1 (S0617 bullet, L33); index row L175 | **CON-0134 misapplied.** The text says that S0368's "does not need to 'manage' states" is CON-0134's reading, "refuted as stated". The home does not fit. CON-0134 is INVALID because "never stored" is false of BC-7 (a census of stored keys, §6.05). That says nothing about states derived from relations and assessments. The book's own settled §8.92 C3 has D's kernel derive standing and g1's class, "agreeing with L524". The same bullet repeats that agreement. So the section contradicts its own mapping. | high | Register row CON-0134 (basis "'never stored' is false of BC-7: no key whitelist, 20 stored keys inert"); §8.92 C3 L50–53; S0617 L39–44, L60; S0368 L244, L255, L524 | Keep the homonym note: the fifth sense is "derived attribute", near CON-0134's derived projection. Drop "INVALID as stated … refuted as stated". State instead: S0368's L255 side diverges from D, whose kernel derives the class (U2, §8.92 C3); the L524 side agrees. In the index row, change "the projection sense CON-0134, INVALID as stated" to "a homonym (CON-0134)". | R3 "§8.160 C1": T0-07 L32 unaffected; §8.158 L52 see D-12; §8.162 L31, L44 unaffected; T8-07 unaffected; THEORY-MAP L334 unaffected (it does not name CON-0134); section-only lines unaffected | C166 | S0617 / S0368 | settlement (change log L264: "CON-0134 (INVALID) and homonyms") | claims | home misapplied | supporting/viewpoint; tag right |
| D-02 | §8.161 C2, Z8 [Ded] (L46); .6 L80 | **Z8 is not "the converse of Z2".** The source's action rule for Z8 is "If no → candidate for removal" (S0620 L743–745). On the book's own default reading, "no merge" holds exactly when x is determined by the rest. So Z8 removes x whenever x is reconstructible, which is Z2's rule (L696–698), not its converse. Z8 then inherits Z2's base-dependence. The verdicts "Z2 agreed in part, for a fixed base" and "Z8 … an independence test" cannot both stand unqualified. The reconstruction also omits Z8's action rule and its title, "Contradiction test". | normal | S0620 L696–698, L743–745 (read) | "Read by default, Z8 is Z2's test (its rule at L745 removes x when x is determined by the rest): a non-redundancy test, agreed in part, for a fixed base, as Z2." Add L745's rule to §8.161.2. Proof-step judgement: the step "the converse of Z2" is invalid; the rest is adequate. | R3 "§8.161 C2": T0-03b L28 unaffected; §8.159 L43 unaffected; T8-07 unaffected; THEORY-MAP L335 ("Z8 or an independence test") **reassess**; index row L176 **reassess**; SUMMARY block 12 (§8.161 bullet 2) **reassess** | C167 | S0620 | settlement (change log L265: "Z8 or an independence test") | claims and .2 | other (derivation step) | supporting, no sub-type fits; tag acceptable under the known gap |
| D-03 | §8.162 title (L1); THEORY-MAP L336; change-log L266 | **The title and map say more than the body.** The title and the map line say the negative result was "instructed … where its rivals were not [Int]". The body (C1 L30, L32), the index row and the summary say "where its rivals answered another prompt". The rivals' prompt is "not shown" (§8.160 C2, "the prompt not shown"). S0365 (A) itself closes with "UNRESOLVED ARCHITECTURAL QUESTIONS" and "STOP" (S0365 L888, L932). So "were not" is not shown. | normal | S0365 L888, L932; §8.160 C2 L38 | Title and L336: "where its rivals answered another prompt, not shown [Int]". The change log is a record; leave it. | R3 "§8.162 C1": THEORY-MAP L336 **corrected**; BOOK-OUTLINE L219, §8.160 L3/L32/L88 and change-log L266/L267 unaffected | C168 | S0621 / S0365 | settlement (title restated, W1-01) | title, map | dropped qualifier / added result | record; tag right |
| D-04 | §8.162 C1 "Disagreement cuts both ways" (L33); title; index L177; map L336; SUMMARY block 12 | **"The symmetry agreed in direction for the copy case" holds only vacuously for disagreement.** The same bullet says "copies cannot disagree". In the copy case only the agreement half is weighed (zero weight). The disagreement half has no instance there. S0621's symmetry is therefore not shown in any case the book models. | normal | §8.06 C4 L68 ("Dependence can strengthen as well as weaken"); §8.162 L33 | "Disagreement among answers not shown independent has no fixed weight; S0621's symmetry is not shown (the copy case cannot test disagreement, and under partial dependence the sign is not fixed)." | R3 "§8.162 C1": map L336 and index L177 **corrected**; summary block 12 **corrected** (summaries are metadata, outside R3) | C168 | S0621 | settlement | claims | other (vacuous agreement) | supporting, no sub-type fits; tag right |
| D-05 | §8.00 index row L176 (§8.161) | **"For D's state" dropped.** The header of C1 says "history 'not itself the epistemic state' a divergence in form for D's state". The body adds "no counterpart for agents' states" (L37). The index row drops "for D's state". The tool also found this one. | normal | §8.161 L32, L37 | Add "for D's state". | index row only | C167 | S0620 | settlement | index | dropped qualifier | — |
| D-06 | THEORY-MAP L335; §8.161 title; index L176 | **Restrictions dropped.** (a) The title and map L335 say replay is "in form for Req's core, except after a recorded loss". The header of C1 and its home §8.144 C2 carry "given recorded versions". "Given …" is a restricting phrase outside the K12 set, so I report it with this reason: it is a premise of the agreement. (b) L335 and the index row give "Z2 in part" and drop "for a fixed base" (C2 L42, L47). (c) L335 states "one file of the Phase 2 conversation" without the [Int] of C3's lineage bullet (L57). | normal | §8.144 C2 L85; §8.161 L32, L37, L42, L47, L57 | Add "given recorded versions" to the title and L335; add "for a fixed base" to L335 and L176; add "[Int]" after "the Phase 2 conversation" on L335. | R3 "§8.161 C1"/"C2": L335 **corrected**; L176 **corrected**; others unaffected | C167 | S0620 | settlement | title, index, map | dropped qualifier (tool missed all three) | — |
| D-07 | §8.161 title (L1) | **The title mislabels the tests.** It says "its derivability test agreed with Th3 for a fixed base". In the body, Z7 (derivability) is agreed without restriction, and "for a fixed base" belongs to Z2 (reconstruction), which the title omits. The title also calls Z1 "its removal test". In the source, the removal action is Z2's ("candidate for removal", L698); Z1 is "semantic necessity". | normal | S0620 L690–698, L735–737; §8.161 L42, L47 | "its necessity test (Z1) needs its requirement set [Ded] … its derivability test (Z7) agreed with Th3, its reconstruction test (Z2) in part, for a fixed base" | title only (R3 for "§8.161 C2" as in D-02) | C167 | S0620 | settlement (title restated) | title | other (restatement mislabels) | — |
| D-08 | §8.161 C2 "Z1" (L45); .6 L80 | **The source is narrowed: (A) does state its requirement set.** It is "the smallest … structure required to represent and reconstruct knowledge-bearing activity" (L15) and "the smallest set of concepts whose removal would make reconstruction … impossible or semantically incoherent" (L1501). The book's circularity point at L791 still stands. "Requirement set unstated" does not. Neither inventory item 10 nor item 11 (C167 W2) is used. | normal | S0620 L15, L1501, L791 | "Z1's requirement set is stated generally (L15, L1501); applied to knowledge attribution it names the candidate (L791), so the test keeps it whatever it is [Ded]." | R3 "§8.161 C2" (as in D-02): .6 L80 **corrected**; others unaffected | C167 | S0620 | draft (not named in the change log) | claims | home misapplied or source narrowed | supporting, no sub-type fits; tag right |
| D-09 | §8.161.2 "Tensions within the source" (L27) | **Outside authors named.** The reconstruction reproduces two outside authors' names ("…'s 'Knowledge requires belief, truth, and anti-luck'" and "…'s 'factive and primitive'"), against A7 (Rulebook §4). C3 (L54) states the same content without names. | normal | §8.161 L27 vs L54 | Replace the names with "one listed work" and "another". | none | C167 | S0620 | draft | .2 | other (A7) | — |
| D-10 | §8.160 L5; §8.162 C1 "Modesty" (L34) | **Window administration in sections.** (a) §8.160 L5 carries drafting history: "the draft's S0619 line numbers were 76 too high (S0618 and S0619 read in one listing; self-found, WINDOW-NOTES)". (b) §8.162 C1 cites "(WINDOW-NOTES, K10)" as support inside a claim. Rulebook §4: sections cite sections, never window records, as homes. | normal | §8.160 L5; §8.162 L34; Rulebook v1.5 §4 | Delete the clause in (a). In (b), keep "a rule of probably shared origin, not independent support" and move the citation to the settlement. | none outside the sections | C166, C168 | none | settlement | status line; claims | other | — |
| D-11 | §8.160 C1 (L32) | **Forward use (SEQ).** §8.160 rests its reading of S0367 L737 on "§8.162 C2, the home of that reading", a later section. The reading is stated inline with its anchor, so it can be checked, but it is used before its home is introduced. | normal | §8.160 L32; change-log L267 | Either home the reading at §8.160 C1 and let §8.162 C2 cite it, or mark it "(read whole at §8.162 C2)" as a forward pointer. | R3 "§8.162 C2": §8.160 L32 **corrected**; change log L267 unaffected | C166/C168 | S0367 | settlement (R3 at C168) | claims | other (SEQ) | — |
| D-12 | §8.158 L52 and L100 (inbound to §8.160) | **Stale pointers, missed by R3 at C166's settlement.** §8.158 L52 says "§8.160 C1 (draft, in review) reads F009/F010 as a scope difference … to be reconciled at C166's settlement (pointer only; W9)". In settled §8.160 that reading is **C2**, it is reconciled with §8.158 C3, and it carries "agreed in direction". L100 lists "§8.160 (draft)". The section owner is reviewer C; I record it here because it contradicts §8.160. | normal | §8.158 L52, L100; §8.160 L41 | "§8.160 C2 (settled) reads F009/F010 as a scope difference, agreed in direction, a refinement within one line; reconciled with this claim." On L100, "§8.160". | R3 "§8.160 C1": §8.158 L52 **corrected**, L100 **corrected** | C164/C166 | none | draft pointer left at settlement | claims (§8.158) | other (stale text) | — |
| D-13 | §8.160 C2 "One lineage" (L38) | **Anchor does not state it.** The text says "S0618 itself claims no independence (L56)". L56 says only that some positions "may be the same position in different words". S0618 calls itself "Independent of any single artifact" (L72), in the process sense. | normal | S0618 L56, L72 | "S0618 does not claim the six are independent (L56: 'some … may be the same position')." | §8.160 C2 R3 as listed; none affected | C166 | S0618 | draft | claims | other (anchor) | — |
| D-14 | §8.160 C1 (S0616 bullet, L32); .6 L66 | **The refuted reading is not what the cited line says.** "That the negative result is 'the corpus's own' as a project position (S0616 L46)" refutes a reading L46 does not state. L46 says "it is the corpus's own"; the "project" attribution is S0616's L17/L52. | normal | S0616 L17, L46, L52 | Cite L17 and L52 for "project response". Read L46 as the result being "the corpus's own", which (A)'s instructed wording qualifies. | .6 L66 corrected | C166 | S0616 | draft | claims | home misapplied or source narrowed | record; tag right |
| D-15 | §8.161 C1 "Inference and assessments" (L38) | **A home's qualification missed.** The bullet cites §8.143 C1 for the class divergence, but §8.143 C1 is the settled home of "Kernel preserves; regimes reason" itself, with "a divergence for the class (U2) and, conditionally on CE's placement, for standing". The bullet re-derives it and drops the standing condition. | normal | §8.143 L1, L61 | Cite §8.143 C1 as the home of the idea and carry "and, conditionally on CE's placement, for standing". | R3 "§8.161 C1" lines unaffected | C167 | S0620 | settlement | claims | missed home / dropped qualification | supporting/viewpoint; tag right |
| D-16 | §8.161.2 "Tensions" | **A source tension missing.** B "boundaries/contexts" (L1342) re-merges what (A) split into Boundary, Context and RegimeBinding (L376–423). Inventory C167 W2 item 2 records it; neither .2 nor the claims carry it. | normal | S0620 L1342; L376–423 (per the inventory; L1342 read) | Add it to the tensions; note it against the open question "Is Context a DDD bounded context, an epistemic boundary, or both?" | none | C167 | S0620 | draft | .2 | other (relationship missed) | — |
| D-17 | §8.162 C1 "Same provenance" (L31); title and C2 header | **Ambiguous attribution.** (a) "S0365 (A) and S0366 (A) are, with S0363 (A), the source of S1-F009, which …" can be read as making all three the source of S1-F009; only S0363 (A) is. (b) "the commission-writer's adviser" can mean the adviser who wrote the commission or that writer's adviser; the body means the former (L42). | normal | §8.162 L1, L31, L40, L42 | (a) "S0363 (A), the source of S1-F009, which the book adds to S0621's table, with S0365 (A) and S0366 (A): three answers …". (b) "the adviser who wrote the commission". | index L177 and map L336 carry (b): **corrected** | C168 | S0621 | settlement | claims, title | other (wording that changes attribution) | — |
| D-18 | Ch. 0 `TODO.md` T0-03b (L28) | **The pointer names the wrong claim.** "the Session 1 kernel formulations of S0614–S0617 (transformation boundary, Hypothesis D, states as projections) … §8.160 C2". The formulations are S0365–S0368's, as recorded by S0614–S0617, and §8.160 discusses them in C1; C2 discusses the count. "None assessed" holds only for T0-03b's three boundary questions: the book assessed each formulation at §8.89–§8.92. | normal | §8.160 L29–33, L36; §8.160.4 L51 | "the kernel formulations of S0365–S0368 as Session 1 records them (S0614–S0617) …, input only, not assessed by the three boundary questions, §8.160 C1–C2" | R3 "§8.160 C2": T0-03b **corrected** | C166 | S0614–S0617 | settlement | TODO | other (pointer) | — |

**Out of scope, one line each:**
- **Status lines.** §8.160–§8.162 carry draft hashes and finding ranges. This is house style under OQ-5 [open]; not a finding.
- **A contradiction anchor.** §8.161 C1 anchors the contradiction divergence at L1036–1052, which speak of a regime that "forbids" contradiction. L1377–1384 ("contradicts" a regime relation) would anchor it better.

## 2. Coverage against the inventories

Items not listed below are covered (checked item by item).

| Inventory item | State | Loss of theory |
|---|---|---|
| C166 S0614 #11: transformation nearer F010 than F009 (L51–53) | missing | no; a Session 1 Int |
| C166 S0614 #14: KnowledgeCreated, culmination against completion (L117–118) | covered in .2 only | no |
| C166 S0614 #7: v1.1 §17 consistency | justifiably excluded | no; v1.1 is not on the allowed list |
| C166 S0615 #4–5, 9: epistemic ratification; the A/B/C reasons; the accountability weakness | missing from .2; homes at §8.90 assumed, not checked | small; #5 bears on C2 Part 1, and the consistency candidate recurs |
| C166 S0615 #10: Q1 and Q4 | missing | no |
| C166 S0615 [I], S0617 #10: kernel inside the aggregate against the aggregate as the boundary | missing (cross-source) | small; not in Across |
| C166 S0616 #12–13: transformation demoted; F001 | missing | no |
| C166 S0617 #13: evidence reference against content | covered in .2 only | no; §8.92 territory |
| C166 S0617 #14: incompatible with F010's WITHDRAWN | missing | no |
| C166 S0617 #6: fifth sense of projection | **distorted** (D-01) | yes, by the INVALID transfer |
| C166 S0619 [I]: S0615's equilibrium a third bound | missing | no |
| C167 W1 #7 [I]: the identity axiom is weak | missing | no |
| C167 W1 #16 and W2 #6 [I]: (ℝ, ≤) not a well-order | missing | no; a defect of the draft, unused |
| C167 W2 #1: the matrix's columns 1–2 reversed against Z1–Z2 | covered in part ("named as properties") | no |
| C167 W2 #2 [I]: B re-merges Boundary and Context | **missing** (D-16) | small |
| C167 W2 #11: L1501's removal criterion | **missing** (D-08) | yes, it narrows the Z1 verdict |
| C167 W2 #14: unmeasured High/Medium/Low ratings | missing | no |
| C167 (Z8's rule, L745; neither inventory states it) | distorted (D-02) | yes, in the derivation |
| C168 #6: negative results "feel safe" (L62) | covered in .2 only | no |
| C168 #13 [I]: S1-F009 has no column in the table | covered (C1 adds it) | — |
| C168 #15: Lens 5 left open | covered (C1 "Authority") | — |

## 3. Qualifier check

**Part A:** 9 flags; 1 confirmed, 8 false alarms. The hand-found drops the tool also found: D-05 only. The tool missed D-03, D-06 (a)(b)(c) and D-07.

| Flag | Disposition | Reason |
|---|---|---|
| §8.160 V C1 "not adopted" L30 | false alarm | Information kind: the header does not mention the exclusion test at all, so nothing is dropped |
| §8.160 R C1 "in part" at §8.158:52 | false alarm as flagged | "in part" concerns the composite files, not F009/F010. The line is defective for another reason (D-12) |
| §8.160 C C1 at §8.162:31 | false alarm | "two answers to one commission" is unqualified in C1 |
| §8.160 C C1 at §8.162:44 | false alarm | "an adviser's, not the project's" is unqualified in C1 |
| §8.160 V C2 "for the questions" L41 | false alarm | The header carries the exceptions separately ("no disagreement" not shown; a refinement) |
| §8.160 R C2 "in part" at SUMMARY:325 | false alarm | A source-lineage sentence, not the count |
| §8.161 R C1 "for D's state" at index:176 | **confirmed** | D-05 |
| §8.161 C C2 at §8.159:43 | false alarm | "S0613's planned signature with 𝒟 removed" is unqualified in C2 |
| §8.162 C C2 at §8.160:32 | false alarm | The cited reading is unqualified; "in direction" belongs to the rule |

**By hand:**
- Index L175 and map L334: no drop.
- Index L176: D-05 and D-06 (b).
- Index L177: no drop; carries D-04's sense and D-17 (b).
- Map L335: D-06 (a)(b)(c).
- Map L336: D-03 and D-04.
- Map L512 (counts): it restates no section. Its figures are reported and not verified; I did not run `close_source.py`. "25 of 25" fits S0597–S0621.

**Part B**, claim by claim. The principal agreement, existence, decision and scope sentences of each qualified claim are quoted.

| Claim | Body sentence (quoted) | Inside / outside |
|---|---|---|
| §8.160 C1 (in part; in direction) | "'Composite … from ~line 346' (L15) agrees in direction with the book's two texts" | inside |
| | "*A record; composite agreed in direction.*" | inside |
| | "*A record; the composite recognised in part, (C) missed*" | inside |
| | "the same question 'verbatim' (L17) agrees in direction with the book's 'two answers to one commission'" | inside |
| | "The sixteen exclusions … agree in direction with the machinery kept outside" | inside |
| | "*The pattern weakens from S1-F012 on; it does not end.*" | inside |
| | "S0368's 'does not need to manage states' … is that reading, refuted as stated" | outside the evidence (D-01) |
| §8.160 C2 (in part; in direction; not shown; in that form) | "*Agreed in part.*" ("consistency") | inside |
| | "*Agreed in direction; not shown independent.*" | inside |
| | "*Agreed in direction; not decided.*" | inside |
| | "*Agreed for F011/F012; … a vocabulary problem shown in part.*" | inside |
| | "*Agreed in direction for the questions; a refinement, not a reversal; L45 and L51 not shown.*" | inside |
| | "*Not a contradiction in that form; the tension recorded.*" | inside |
| | "S0618 itself claims no independence (L56)" | outside its anchor (D-13) |
| §8.161 C1 (in direction; for a discrete record; for measures outside D; in form; for D's state; for content) | "*Agreed in direction.*" (the order) | inside |
| | "*Agreed in direction, for a discrete record and for measures outside D.*" | inside |
| | "*Agreed, for D; no counterpart for knows.*" | inside |
| | "*Refuted … for a time two events may share …; not for a record position*" | inside |
| | "*In direction; in form for Req's core with recorded versions, except after a recorded loss*" | inside |
| | "*A divergence in form for D's state*" | inside |
| | "*Agreed for content; a divergence for the class.*" | inside, but the home's standing condition is missing (D-15) |
| | "S1 … append-only agrees in direction" | inside |
| §8.161 C2 (in direction; only; in part; for a fixed base) | "*Agreed in direction.*" (checklist) | inside |
| | "*Well posed only with the requirement set stated.*" | inside the qualifier, but narrows the source (D-08) |
| | "*Either relative to a stated set, or an independence test.*" | inside, with a wrong step (D-02) |
| | "*Z7 agreed.*"; "*Z2 agreed in part, for a fixed base.*" | inside |
| | "*Input; in part and no counterpart, part by part.*" | inside |
| | "*Agreed for the criterion.*"; "*A record; no act shown.*" | inside |
| §8.161 C3 (not shown) | "*Two voices of one file, opposed …; agreed on no further book and on doing Phase 1 now.*" | inside |
| | "*Reported, not shown.*"; "*No act changing the phase's status is shown.*"; "*Which came first is not shown.*" | inside |
| | "*Not shown independent of S0613; a presumption of shared lineage*" | inside |
| §8.162 C1 (in direction; for the copy case; in part; not shown) | "*Agreed; not shown independent; a presumption of shared lineage.*" | inside |
| | "*An asymmetry S0621 did not record.*" | inside (body wording; the title is not, D-03) |
| | "*No fixed weight; the symmetry agreed in direction for the copy case*" | inside the words, vacuous in substance (D-04) |
| | "*Agreed in direction with the method's rule.*" | inside |
| | "*Agreed in direction, the name by cause; within D, in part decided*" | inside |
| | "*Agreed in direction, as the book's form.*"; "*Agreed in direction; one reviewer's recurrence.*"; "*Agreed in direction.*" (Authority) | inside |
| §8.162 C2 (in direction) | "*S0621's (d) … does not hold.*" | inside |
| | "*One line, not a second voice*" | inside: the settled §8.91 lineage wording (Int, "by voice and stance") |
| | "*Agreed in direction.*" (rule); "*An adviser's; no act shown.*" | inside |

## 4. Checklist (item 11)

| Claim | Missed home or overstated lineage | Evidence |
|---|---|---|
| §8.160 C1 | home misapplied (CON-0134) | D-01 |
| §8.160 C2 lineage ("three answers to one prompt") | not overstated: [Int], "the prompt not shown"; one conversation shown (§8.158 C3) | L38 |
| §8.161 C1 inference | §8.143 C1 is the home; its standing condition is dropped | D-15 |
| §8.161 C1 replay | homes cited (§8.144 C2, §8.143 C1, §8.125 C2), as the checklist asks | L37 |
| §8.161 C2 removal test | homes cited (§8.153 C1, §8.139 C2) | L45–46 |
| §8.161 C2 / §8.159 C2 planned signature | cited | L43 |
| §8.161 C3 lineage | settled form used | L57 |
| §8.162 C1 "Independent" | read as process only, correct | L37 |
| §8.162 C1 "§8.90 L80 'is not independent'" | the home's wording; one conversation shown; acceptable | §8.90 L80 |
| §8.162 C2 "One line" | follows §8.91 lineage (Int); acceptable | §8.91 L8 |
| §8.162 C1 UNKNOWN by cause | §8.31 C2 and §8.91 C6 cited, as the checklist asks | L35 |

Standing: every "settled", "complete" or "the project's" said of a reply is checked as an argument, with no act shown. Correct in all three sections.

Anchors and quotations: I checked about 120 anchors against the single sources they cite (S0364, S0365, S0366, S0367, S0368, S0611, S0613, S0614–S0621; reported, from the commands listed). All match except D-13 and D-14. The truncated S0367 L737 sentence was read whole; §8.162 C2's ruling holds.

## 5. R2 (scope 08.160–08.162; 68 candidates)

- **Tier A:** "Session-1", the source's heading quoted at §8.160 L59. Explained.
- **Tier D, ordinary words with the meaning in context; no finding:**
  - pedigree, endorsing, completable, elevated, undercut, inflated, proving, confident, geometry (the source's), indistinguishable, instructed, modesty, withholding, outright, redefined, second-hand, opposed, redefinition, implementing, formalise, truncated, capture, unassigned, instability, opposition, large, suggest, identify, days, recognised, hedge, grounded, good, doubt, task, agreeing, better, just, incomplete, lose, classified, minute, missed, claimed, device, weak, smallest, weight, called, contradict, replie (a tokenisation of "replies"), something, share, filename, plain, because;
  - "symmetry": ordinary, but see D-04.
- **Tier D, worded with a home or definition; explained:**
  - "distinguishability": the title's name for Z8, defined by L743 (see D-07);
  - "timestamp-uniqueness", "timestamp": the draft's invariant, quoted at C1;
  - "signature": the planned signature, §8.159 C2;
  - "factivity": §8.153 C1 and §8.105 C2;
  - "reliability": defined by its use at C1 (§8.38 C1);
  - "discrete": "for a discrete record", §8.153 C1;
  - "symmetry": see D-04.
- **"commission-writer":** ambiguous. Finding D-17 (b).

## 6. Other tasks
- **Role tags:** all right under the criteria and §4's known gap. The timestamp and Z1/Z8 [Ded]s are tagged "supporting, no sub-type fits"; they could also be read as application (one design candidate), which the gap allows.
- **Reconstruction subsections:** §8.160.2, §8.161.2 and §8.162.2 are free of book homes. A search for §, CON-, T-ids and "lineage" found only quotations from the sources. Each is faithful on its own terms, except:
  - §8.161.2 omits Z8's action rule (D-02) and the Boundary/Context tension (D-16);
  - it names two outside authors (D-09).
  - The form loses little: the omissions are listed in §2.
- **Window administration:** D-10.
- **TODO rows:** T0-03b, see D-18. T0-07 restates §8.160 C1 and .4 without adding a result.
- **SUMMARIES 08:**
  - Row 12 (L22) is correct.
  - Block 12 restates §8.156–§8.162 without an added result. It carries D-04's sense; on §8.162 it rightly has "answered another prompt". It omits some qualifiers by omitting whole items, which is no drop.
  - Checked against the claim headers of §8.156–§8.159, not their bodies.
- **BOOK-OUTLINE L219:** the rotation is right (Ch. 2–3, fourth cycle, last at S0428–S0452). The design is stated as design; the different-model conformance is unverified (Rulebook §12) and not claimed.
- **SEQ of §8.156–§8.162:**
  - one forward use (D-11);
  - §8.158 → §8.160 stale (D-12);
  - §8.159 L43 → §8.161 C2 is a forward pointer, marked as input, acceptable;
  - nothing else is used before it is introduced. I checked this by a citation grep over all seven sections; §8.156–§8.159 were not read in full.
- **Mechanical checks:** 271 references resolved, 0 unresolved, 0 duplicates. Quote check: 0 found, 0 not found (the tool matched no quotes in these files). R1: 0 flags.

## 7. Coverage of sections

| Item | Read |
|---|---|
| §8.160, §8.161, §8.162 | in full |
| Index rows L175–177 and change-log L264–267 | in full |
| T0-03b, T0-07; THEORY-MAP L7, L334–336, L512; BOOK-OUTLINE L205–219 | in full |
| SUMMARY 08 L1–8, L22, L320–352 | in full |
| §8.156–§8.159 | claim headers only (for the summary) |
| §8.92 C3, §8.91 lineage and C6, §8.06 C4, §8.153 C1, §8.144 and §8.143 headers, §8.159 C1–C2 and L43, §8.158 L52 and L100, §8.90 L80 | the cited lines only |

## Summary
1. The three sections are reliable records within their scope. Their source anchors check out almost everywhere.
2. One high finding (D-01): CON-0134's INVALID verdict, about BC-7 storage, is transferred to S0368's derived-state view. This contradicts §8.92 C3, which has D's kernel derive the class.
3. One derivation error (D-02): Z8 is called "the converse of Z2", but its own rule at L745 makes it Z2's test, so the separate verdicts for Z2 and Z8 cannot both stand.
4. One vacuous agreement (D-04): S0621's symmetry is "agreed for the copy case", where copies cannot disagree.
5. One result stated beyond the evidence in the title and map (D-03): "rivals were not instructed".
6. Dropped qualifiers in restatements (D-05, D-06, D-07). Part A confirmed 1 of 9 flags; the other drops were found only by hand.
7. One source narrowed (D-08): (A) does state its requirement set, at L15 and L1501.
8. Form: window administration in the sections (D-10); outside authors named (D-09); one forward use (D-11); stale pointers in §8.158 to "§8.160 C1 (draft)" (D-12).
9. Smaller: a wrong anchor (D-13); a misread line (D-14); a home's qualification missed (D-15); a missing tension (D-16); ambiguous attributions (D-17); a TODO pointer (D-18).
10. Coverage: no material loss beyond D-01, D-02, D-08 and D-16.
11. Totals: 18 findings, 1 high, 17 normal, none critical.

**Process independence:** this review is independent in process only (a separate session, blind to D2 and the other reviewers). It is not independent in judgement from the Professor's model family.

## Files opened (all by full path)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/COMMISSION-D.md`
- `…/CONSOLIDATION-S0597-S0621/REVIEWER-NOTE.md`
- `…/CONSOLIDATION-S0597-S0621/SCOPE.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `…/03-methodology/RULEBOOK-v1.5.md`
- The inventories:
  - `…/06-theory/manuscript/review/C166-S0614-S0619/STEP1-INVENTORY-W1.md`
  - `…/review/C167-S0620/STEP1-INVENTORY-W1.md` (via the harness's persisted output file `/home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/tool-results/bgr0d9gee.txt`)
  - `…/review/C167-S0620/STEP1-INVENTORY-W2.md`
  - `…/review/C168-S0621/STEP1-INVENTORY-W1.md`
- `…/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (L20–31 and a grep)
- In the copy (`…/CONSOLIDATION-S0597-S0621/BOOK-UNDER-REVIEW/06-theory/`):
  - `manuscript/chapter_08/` §8.160, §8.161 and §8.162 in full, and §8.92 (L48–60 and a grep);
  - greps or cited lines in §8.06, §8.31, §8.89, §8.90 (L80), §8.91, §8.143, §8.144, §8.153, §8.156, §8.157, §8.158, §8.159;
  - `08.00-index.md` (rows 171–177, the filename column for the cited sections, L165–180 to a persisted file, preview only);
  - `08.99-change-log.md` L264–267 (L255–270 to the persisted file, unopened);
  - `chapter_00/TODO.md` L28, L32;
  - `THEORY-MAP.md` L7, L334–336, L512;
  - `CONCEPT-REGISTER.tsv` (grep for CON-0016, CON-0127, CON-0134);
  - `manuscript/BOOK-OUTLINE.md` L205–222;
  - `manuscript/SUMMARIES/08.SUMMARY.md` L1–8, L22, L320–352.
- Corpus, all on the allowed list:
  - S0614, S0615, S0616 (L10–120), S0617, S0618, S0619, read in full or in large ranges;
  - S0365, S0366, S0367, S0368: single lines;
  - S0611 L68–78; S0364 L617; S0613 L278;
  - S0620: about 100 single lines, plus L686–747, L1036–1052 and L1396–1400.
- `CORPUS-ALLOWED.tsv`: searched by fixed-string grep only.
- Tool sources (read-only): the first lines and greps of `tmp/tools/qualifier_check.py`, `undefined_terms.py` and `inbound_citations.py`.
- Scratch outputs, in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/scratchpad/cons0597-d/`: qual.txt, r2.txt, mech.txt, quote.txt, r1.txt, r3-*.txt.

## Commands and searches
1. `wc -l` on REVIEWER-INSTRUCTIONS and RULEBOOK; **`ls` on the copy root and on `06-theory/manuscript`** (deviation (a)).
2. `sed -n 165,180p` on the index and `sed -n 255,270p` on the change log (deviation (c)); then `awk` on index rows 171–177 (columns 2–3), on 175–177 (columns 2, 4–), and `sed` on change log 264–267.
3. `cat` of the four inventories.
4. `grep -F` of 15 source paths in CORPUS-ALLOWED.tsv.
5. Tools, all with `--root <copy>`:
   - `qualifier_check.py`: first with `--section 8.160…` (failed), then with `--section 08.160 --section 08.161 --section 08.162`;
   - `undefined_terms.py --no-corpus`: first with `--scope <paths>` (failed), then with `--scope 08.160-08.162`;
   - `mechanical_checks.py --files` on the 3 section files;
   - `corpus_quote_check.py` on the 3 section files;
   - `register_home_check.py`;
   - `inbound_citations.py` for "§8.160 C1", "§8.160 C2", "§8.161 C1", "§8.161 C2", "§8.162 C1", "§8.162 C2".
6. `sed`/`grep` reads of the tools' heads.
7. `cat -n` of S0618, S0619, S0614, S0617 and S0612 (= S0615); `sed` ranges of S0616 and S0611; single-line `sed` loops over S0365, S0366, S0367, S0368, S0364, S0613 and S0620.
8. `grep -n` in the copy:
   - CON-0016, CON-0127 and CON-0134 in the register;
   - "lineage", "C1" and "C3" in §8.92;
   - quoted phrases in §8.144, §8.143, §8.89, §8.90 L80, §8.06 (C4, "strengthen"), §8.31, §8.91 ("voice", "stance", "every U names"), §8.153 (C-headers, L51, "silently"), §8.159 ("presum", "lineage", L43), §8.158 L52 and L100;
   - the "§8.1[5-6]x" citation counts across §8.156–§8.162;
   - the "## 8.1nn.2" ranges of §8.160–§8.162 for book homes.

No git command, no diff, no glob over corpus or book folders other than the two `ls` calls disclosed, no recursive search, no file written in the repository, nothing sent outside.
