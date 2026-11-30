CONSOLIDATION S0503–S0527: REPORT D

## 0. Starting-context disclosure (D-T1)
| Item shown to me | Used? Where |
|---|---|
| Agent system prompt (independent reviewer, read-only, listed files only, list files and commands at the end) | Used throughout |
| Dispatch message (commission path, copy path, scratch directory, opening line) | Used for scope and paths |
| `~/.claude/CLAUDE.md` (SDK and model notes) | Not used |
| Project `CLAUDE.md` (voting-platform overview) | Not used |
| Project `.claude/CLAUDE.md` (engineering process, DDD rules, "keep facts and conclusions apart") | Not used for content. Its facts/interpretation rule matches the lane rule, and I applied the lane rule |
| git status snapshot (branch election-flow-updated; modified START-TIMES.tsv and other files) and recent commit subjects | Not used. I opened no file they name |
| Commit-attribution reminder, MCP server instructions | Not used |
| Environment block | Used only for the scratch path |

## 1. Summary (at most 15 lines)
- I read §8.136–§8.139 in full, with their index rows L151–154, the change-log rows that name them (L213–219, L229) and THEORY-MAP L310–313. I checked the homes the ledger rows cite against the copy, and about 35 quotations against S0503–S0513 by hand. Every quotation I checked matched.
- R1: 0 flags. Mechanical checks: 651 references resolved, 0 unresolved, no duplicate section numbers. R2: 109 in-scope candidates, all judged, no defect.
- The quotation tool found 0 quotations in all four files, so it checked nothing. Quotation fidelity rests on my hand check and is reported as such.
- 1 high finding (D-01): §8.137 C1 calls "evidential strength outside the kernel" a divergence. That reading treats strength as g1's class, while §8.39 C2 and §8.138 L6 say g1 and D carry no strength. "Strength" is an unflagged homonym, so the sections contradict each other.
- 17 normal findings. In the ledger: hedges and open questions not carried (§8.137 L4, L5, L8, L12), a home overstated (§8.138 L7), PROVISIONAL homes not marked (§8.138 L2, L7, L15), and an agreement that is vacuous where D models no ground, existence or aboutness (§8.139 L5).
- In the prose: the removal-test divergence is overstated (§8.139 C2); one truth-status mapping contradicts itself (§8.139 C1); plain language says "three step axioms" (§8.139.1); a duplicated phrase (§8.137.1).
- In the records: a stale index row (L154), inconsistent rework/review accounts (L153), change-log rows out of order (L229), THEORY-MAP L310 drops a condition, and reference tables are incomplete.
- Coverage against the four inventories is good. The omissions are minor and none loses theory.
- Ledger: 37 rows checked. 29 stand and 8 should be restated (§8.137 L4, L5 (split), L8, L12; §8.138 L2, L7, L15; §8.139 L5). None needs to move wholly to prose, except the act-kind part of §8.137 L5.
- SEQ order of §8.136–§8.139: sound, no forward use.
- Process independence: I saw no other reviewer's report and no window-review report. This is process independence, not personal independence.

## 2. Findings
Fields: severity; evidence; correction; R3 lines (each with a disposition); window; source; settlement or draft text; O-2 window, ledger row or not; role, and whether the tag is right.

**D-01 · §8.137 C1, "Temporal consistency, provenance integrity and evidential strength" (L74) · high**
- **Finding.** The section calls "evidential strength" outside the kernel a divergence, "while the book's kernel computes g1's class". That equates strength with g1's class. Elsewhere the book says the opposite:
  - "g1 has no strength" (§8.39 L50, L62);
  - "D carries no strength at all" (§8.138 ledger L6);
  - assessment methods outside the kernel "write evidence entries … and decide no classes" (§10.2 L170).
  - §1.3's title uses "evidence strength" for grade. "Strength" is therefore an unflagged homonym, and the sections contradict each other.
- **Evidence.** The source says "Specialized services may evaluate: - evidential strength" (S0507 L1236–1238).
- **Correction (text).** "(b) puts 'evidential strength' among what specialized services may evaluate (L1236–1238). Read as a weight, this agrees in direction: g1 has no strength (§8.39 C2; §8.138 ledger L6), and assessment methods write evidence entries and decide no classes (§10.2 L170). Read as Q4's grade (§1.3's 'evidence strength'), it diverges: g1's class is computed in the kernel (U2; §10.3 L115). 'Strength' is a homonym."
- **R3.** "evidential strength" occurs only at 08.99 L217 (history, unchanged) and in §8.137's homes table, L48 (wording unaffected). The R3 tool on "§8.137 C1" listed 3 claim citations (§8.139 L48, L58, L146); none uses strength, so all are unaffected.
- **Window** C143 · **source** S0507 · **text** settlement (W-16) · **O-2** window, prose, not a ledger row · **role** C1 mapping, supporting/viewpoint (right).

**D-02 · §8.137.1, plain language 2 (L56) · normal**
- **Finding.** The phrase is duplicated: "how evidence was obtained, and how evidence was obtained".
- **Correction.** "…a replacement link, when something was recorded, how evidence was obtained, and who enforces the rule on who may record evidence."
- **R3:** none (the plain language is not cited) · **window** C143 · **source** S0507 · **text** draft (unmarked) · **O-2** not a ledger row · **role** n/a.

**D-03 · §8.137 ledger L5 · normal**
- **Finding.** "Authority scoped to the kind of act being performed: defining, asserting, verifying…" (S0507 L1276–1277) maps onto an open question that the row does not state: "Which act kinds a grant authorises stays open (grants carry no act kind)" (§9.18 L79).
- **Correction.** Split the row. Keep "who may assert a fact" (L931) with its home §9.18.5 (iv). Move "authority scoped to the act kind" to C2 prose: "open, §9.18 L79; Q3's capability v is an input, and grants carry no act kind."
- **R3:** no inbound citation of the ledger row (tool: 0) · **window** C143 · **source** S0507 · **text** settlement (W-01) · **O-2** ledger row · **role** n/a.

**D-04 · §8.137 ledger L4, L8 and L12 · normal**
- **Finding.** The rows drop the source's hedges or its answer:
  - L4 omits (a)'s "should **probably** preserve" (L687).
  - L8 says only "the source asks it as a question (L2138)", while L2140 answers "I currently agree".
  - L12 omits "candidate invariant" (L1998) and "needs to become an invariant" (L1735).
- **Correction.** Add these to each row's qualification column (texts in §3 below).
- **R3:** §8.138 cites "§8.137 ledger L3, L8" (C1 L83 and §8.138.4 L140). Both are unaffected.
- **Window** C143 · **source** S0507 · **text** settlement (W-03, W-07, W-12) · **O-2** ledger rows · **role** n/a.

**D-05 · §8.138 ledger L7, L2 and L15 · normal**
- **Finding.**
  - L7 says "a status-only summary without criticality settles nothing (§5.4 C2)". §5.4 L61–62 says it "cannot settle eligibility in general": the row overstates its home.
  - L2 (CON-0260), L7 (CON-0080) and L15 (CON-0221) agree with PROVISIONAL concepts (copy register) without saying so. §8.139 L3 does say so for CON-0260.
- **Correction.** Texts in §3 below.
- **R3:** no inbound citation outside the section (tool: 0; book search for "§8.13[789] (ledger )?L" finds only §8.138 and §8.139 rows, none of these three) · **window** C144 · **source** S0508 · **text** settlement (W-13, W-14, W-20) · **O-2** ledger rows · **role** n/a.

**D-06 · §8.139 ledger L5 · normal**
- **Finding.** "Agreed in direction only" for keeping truth, evidence, ground, aboutness and representation apart is vacuous for ground and aboutness. D models no ground relation (only cited bases, a homonym) and no aboutness relation (C3: "no counterpart"). The row also drops "existence" from S0513 L19.
- **Correction.** Text in §3 below.
- **R3:** C3 L121 cites "ledger row L5" internally (unaffected) · **window** C145 · **source** S0513 · **text** draft row (not restated at review) · **O-2** ledger row · **role** n/a.

**D-07 · §8.139 C2, "The removal test" (L110) · normal**
- **Finding.** The section says "S0510's test decides placement". The source's wording, "probably does not belong" and "a candidate Kernel concern" (L417–419), is the same as the book's own candidate operational form: "If yes, probably outside the kernel; if no, a kernel candidate" (RESEARCH-PURPOSE L49). The real divergence is that the source merges the three questions and omits delegability (question 3, relocation), not that it settles placement outright.
- **Correction (text).** "S0510's test (L415–419) has the wording of the book's own candidate operational form (RESEARCH-PURPOSE L49, not adopted), hedges included. It diverges by merging the three questions: it names a kernel candidate from removal alone, without delegability (question 3, relocation), and 'A capability is a kernel candidate only if it is necessary (1) and not delegable (3)'."
- **R3** (the tool on "§8.139 C2" listed 12 claim lines and 24 section-only lines):
  - index L154, THEORY-MAP L313, §8.139 title L1 and §8.139.6 L168 ("placement by removal a divergence"): they stand if read as "removal alone placing". Keep them.
  - §8.142 L81, L84 and §8.143 L8, L73–74 ("decides necessity, not placement"): unaffected.
  - 08.99 L229: history, unchanged.
- **Window** C145 · **sources** S0510, S0511 · **text** settlement (W-01, W-02, W-07) · **O-2** window; the prose that came from ledger row L4 · **role** C2 mapping, supporting/viewpoint (right).

**D-08 · §8.139 C1, kernel contents, the fourth bullet (L84) · normal**
- **Finding.** "a truth-status slot (S0509 L241–354, L362–376 …): a divergence". But S0509 records "Truth status" inside assessment records and explicitly rejects "Proposition.truth = TRUE" (L364–398). The bullet two lines above agrees with recording assessments (§8.138 C1). The two bullets contradict each other for S0509. The truth-status slot belongs to S0513 (L310, a primitive property of the kernel).
- **Correction.** "Semantic machinery and evaluation inside the kernel (S0509 L241–354, L364), and truth-status as a primitive kernel property (S0513 L310): a divergence. S0509's truth status recorded in an assessment record (L364–398) is a recorded assessment, as in the first bullet."
- **R3.** §8.140 L58 and L80, and §8.141 L102 cite §8.139 C1 for "truth status in the kernel a divergence". They are unaffected: that divergence stands for S0513.
- **Window** C145 · **sources** S0509, S0513 · **text** settlement (W-03) · **O-2** prose · **role** right.

**D-09 · §8.139.1, plain language 2 (L66) · normal**
- **Finding.** "its three step axioms are independent". §9.23.1 L14: three **members** of A_T (AoT, origin, the guard set) are independent; laws 6, 7, 8 and 10a and P-loss are derived.
- **Correction.** "…and that three members of its step axioms are independent, each by a small model that keeps the others and breaks it; the rest are derived."
- **R3:** none (book search: the phrase occurs only here) · **window** C145 · **text** draft · **O-2** prose · **role** n/a.

**D-10 · §8.139 C2 heading · normal**
- **Finding.** The role tag names "S0513's necessity vector, application", but the vector is not in C2's body. It is in C3's record (L119) and in §8.139.4 L157, where it is already tagged application.
- **Correction.** Drop it from C2's heading tag.
- **R3:** none · **window** C145 · **source** S0513 · **text** settlement (W-19) · **O-2** prose · **role** the tag is misplaced (wrong).

**D-11 · index row 8.139 (L154) · normal**
- **Finding.** Stale: "ten kernel principles mostly in form, F6, F24 and I2 open". The body (C1, W-11) has "F6, F24, I2 and T10-11 open".
- **Correction.** Add T10-11 to the index row.
- **R3:** none · **window** C145 · **text** settlement · **O-2** n/a.

**D-12 · index row 8.138 (L153) against 08.99 L219 and the body · normal**
- **Finding.** The index says "L9 moved to prose; L12–L15 added" (after review). The change log says "L12 restated, L13–L15 added". The body says L12 was "added in rework" and L9 "moved to prose in rework". The three records disagree on what rework and review did.
- **Correction.** Index row: "L9 moved to prose and L12 added in rework (C143 W-03, W-04); L13–L15 added at review".
- **R3:** none · **window** C144 · **text** settlement · **O-2** about ledger rows.

**D-13 · 08.99 L229 · normal**
- **Finding.** "§8.139 settled (2026-11-29)" sits after rows dated 2026-11-30 (L225–227); the rows are not in chronological order. L228 is out of order too (outside my scope).
- **Correction.** Move it after L219. There is no theory consequence.
- **R3:** none · **window** C145.

**D-14 · THEORY-MAP L310 · normal**
- **Finding.** "six chains … name no act, a divergence" drops §8.136 C2's condition: "Read as standing … a divergence, unless the governing step is read as an adoption".
- **Correction.** "…six chains to 'knowledge claim' or 'governed knowledge' name no act: read as standing, a divergence."
- **R3:** index L151 ("six pipelines that confer standing with no act") already carries the reading; keep it.
- **Window** C142 · **text** settlement (restated map line) · **O-2** no.

**D-15 · References tables of §8.138 (L162) and §8.139 (L174–181) · normal**
- **Finding.** §8.138's table omits homes cited in its body: §3.5 (CON-0260), §8.06 C6, §8.39 C2, §8.95 C1, §8.123 C2, §8.128.3. §8.139's table omits cited source lines: S0509 L900–921; S0510 L654–710; S0512 L485–531; S0513 L526–568.
- **Correction.** Add them.
- **R3:** none · **windows** C144, C145 · **text** settlement.

**D-16 · §8.137, coverage · normal**
- **Finding.** Two of (b)'s invariants are not mapped: "Representation independence" (S0507 L1255–1256) and "Boundary explicitness: cross-boundary references must be explicit, typed, and traceable" (L1267–1268). The second bears on references across contexts, which §8.139 C1 routes to T10-11. §8.137's W10 header says T10-11 "not reached".
- **Correction.** One line in C1 or in §8.137.4: boundary explicitness as input to T10-11; representation independence with no counterpart (D has items and entries, not representations).
- **R3:** header L9 ("T10-11 not reached") should be restated as "reached by L1267–1268, input only".
- **Window** C143 · **source** S0507 · **O-2** prose.

**D-17 · §8.139, coverage · normal**
- **Finding.** Two S0511 items are not mapped: FALSE ≠ UNFOUNDED ≠ USELESS, with practical adequacy (L337–382); and "A projection can be operationally valid without being ontologically fundamental" (L676).
- **Correction.** One line: L676 agrees in direction with CON-0260's norm (a projection confers no standing). FALSE ≠ UNFOUNDED adds nothing beyond C3's structural grounding; USELESS has no counterpart.
- **R3:** none · **window** C145 · **source** S0511.

**D-18 · §8.139 C3 L123 · normal**
- **Finding.** A verbatim quotation of S0513 L544 is printed unquoted, starting lower-case, and labelled "in meaning".
- **Correction.** "**These should not be collapsed into one \"truth score\".**" (S0513 L544).
- **R3:** none · **window** C145 · **text** settlement (W-18).

**Checked and correct (not findings).**
- I2's "recording time and reason" exists (§9.13 L110; §9.20 L48, L176).
- The other cited homes say what is claimed: §9.10 L93, L173 and Q1–Q4; §9.13 L52, L81; §9.16 L93; §9.18 L55–70, L79, L91, L100, L111, L130, L155; §9.20 L47, L63–65, L80, L96, L98, L104, L113; §9.23 L13, L14, L94; §10.2 L54, L170 and the G7 row; §10.3 L115 and §10.3.2; §10.4 L26, L151; §10.5 L123, L125; §1.5 L33–35; §8.46 C4; §8.135 L71; CON-0099 (VALIDATED).

**Out of scope (one line each).** 08.99 L228 (§8.140) is also out of chronological order. §8.39 L50 ("Q4's grade … has no reference definition yet") predates U2.

## 3. Ledger rows
| Section | Row | Verdict | Reason | Text (if restated) |
|---|---|---|---|---|
| §8.137 | L1 | stands | the hedges of (a), (b) and (c) are carried; the home says "cannot establish truth" | |
| §8.137 | L2 | stands | §10.5 L125 says exactly this; L1222 noted | |
| §8.137 | L3 | stands | §9.20 L80, L98; tombstone qualifier | |
| §8.137 | L4 | restate | (a)'s hedge is missing | add: "(a) 'should probably preserve' (L687)" |
| §8.137 | L5 | restate (split) | act-kind specificity maps onto an open question (§9.18 L79) | keep "who may assert a fact" (L931) with §9.18.5 (iv); move L1276–1277 to C2 prose: "which act kinds a grant authorises is open (§9.18 L79)" |
| §8.137 | L6 | stands | §9.18 L69–70 and L100 match | |
| §8.137 | L7 | stands | L67's "not necessarily" is consistent with "agreed" | |
| §8.137 | L8 | restate | the source's answer is omitted | "…the source asks it as a question (L2138) and answers 'I currently agree' (L2140)" |
| §8.137 | L9 | stands | L1871 and L1873 carried; content in prose | |
| §8.137 | L10 | — (moved) | correctly in prose (F6) | |
| §8.137 | L11 | stands | L2720–2752; restriction to standing right | |
| §8.137 | L12 | restate | the hedges are missing | add: "the source's 'candidate invariant' (L1998); 'needs to become an invariant' (L1735)" |
| §8.137 | L13 | stands | §8.28 C1, in direction | |
| §8.137 | L14 | stands | vacuity stated | |
| §8.137 | L15 | stands | L3213 verbatim; §8.101 C1 | |
| §8.137 | L16 | stands | L3082 and L3084; §8.46 C4 says Reliability is not built | |
| §8.137 | L17 | stands | §10.5 L123 matches | |
| §8.138 | L1 | stands | "alone" carried; §9.18 L55–62 matches | |
| §8.138 | L2 | restate | the PROVISIONAL home is not marked | add: "CON-0260 is PROVISIONAL" |
| §8.138 | L3 | stands | vacuous through g1, as stated | |
| §8.138 | L4 | stands | in direction | |
| §8.138 | L5 | stands | restricted correctly (target is an item) | |
| §8.138 | L6 | stands | L745, L750, L2834–2840 carried | |
| §8.138 | L7 | restate | the home is overstated; PROVISIONAL not marked | "…a summary that drops criticality cannot settle eligibility in general (§5.4 C2, L61–62); CON-0080 is PROVISIONAL; the obligations come from operators with no kind (C2)" |
| §8.138 | L8 | stands | in direction; the lineage tension noted | |
| §8.138 | L9 | — (moved) | correctly in prose (F24) | |
| §8.138 | L10 | stands | §9.10 Q4 inputs (k, s, g); u for Q1 | |
| §8.138 | L11 | stands | | |
| §8.138 | L12 | stands | "cardinalities none" stated | |
| §8.138 | L13 | stands | | |
| §8.138 | L14 | stands | L1426–1428 match | |
| §8.138 | L15 | restate | the PROVISIONAL home is not marked | add: "CON-0221 is PROVISIONAL" |
| §8.139 | L1 | stands | §9.13 L81 matches; "My current hypothesis" (L113) carried | |
| §8.139 | L2 | stands | "Strong hypothesis" and "not necessarily" carried | |
| §8.139 | L3 | stands | the hedges and PROVISIONAL carried | |
| §8.139 | L4 | — (moved) | correctly in prose; see D-07 | |
| §8.139 | L5 | restate | vacuous for ground, existence and aboutness; "existence" dropped | idea: "truth, evidence, grounding, existence, aboutness and representation kept apart"; qualification: "met only where D has the terms (truth not evaluated; evidence entries about items); D has no ground, existence or aboutness relation (C3), so for these the agreement is vacuous" |
| §8.139 | L6 | stands | L500 verbatim | |
| §8.139 | L7 | stands | L484 and L544 match | |
| §8.139 | L8 | stands | "Mostly outside" and L463 carried | |

## 4. Coverage against the inventories
| Inventory item | Covered / missing / distorted | Loss of theory |
|---|---|---|
| C142 S0503 1–7, 9–12, 14 | covered | — |
| C142 S0503 8 (Information ≠ Understanding ≠ Realization, L299–305) | missing (only the narrative chain at L291–297) | no; in direction with C3 |
| C142 S0503 13 (formal model and quantification, L745) | missing | no (a research plan) |
| C142 S0504 1–13, 15 | covered | — |
| C142 S0504 14b (Knowledge Quality ≠ Truth Probability, L683–691) | missing | no; in direction with C2/C3 |
| C142 S0505 1–16 and [I] notes | covered (item 10's "confidence an output", L515, only through the six-factor model) | no |
| C142 S0506 1–16 | covered (the L171 source slip not recorded; nothing relies on it) | no |
| C143 items 1–43 | covered, except two of (b)'s invariants (D-16) and the Pāṇinian invertibility test (declined with the third assistant's reported mappings) | no |
| C144 items 1–24 | covered | — |
| C145 S0509 1–18 | covered; [I] item 19 (change attached to a projection) not noted | no |
| C145 S0510 1–18 | covered; item 14 (external lenses) implicit | no |
| C145 S0511 9 and 14 | missing (D-17) | no |
| C145 S0511 other items, S0512 1–20, S0513 1–18 | covered | — |

## 5. THEORY-MAP L310–313
- L310: restate (D-14).
- L311: stands.
- L312: stands. "§9.18 L55–60" is narrower than the ledger's L55–62 but correct.
- L313: stands. It adds no result. "Deciding placement by removal diverges" stays true under D-07's correction.

## 6. SEQ order, §8.136–§8.139
Sound. Each section cites only earlier Ch. 8 sections (§8.130–§8.138) and settled Ch. 9 and Ch. 10 addresses; mechanical checks found no unresolved reference. The ledger is first introduced in §8.137's header before §8.137.3 uses it.

## 7. R2 (`--scope 08.136-08.139`): 109 tier-D candidates, tier A 0
| Words | Judgement |
|---|---|
| knowledgeconfidence | tool artifact: arrow-stripped text at 08.137 L93; no such word in the line |
| assertion-record, lossless, deterministic, modal-statu(s), truth-statu(s), modal, upgrade, manufactured, terminal, capacity, distance, liberation, narrative, essay, treatise, serie(s), uploaded, religiou(s), philosophical, sixth, knower, waste, fence, gained, conclude, presenting, answerable, coherence, relevance, unmixed, absorb, combined, interpretive, validate | the sources' own terms, quoted or glossed in place; not defects |
| ledger (§8.137 header and §8.137.3), device (W8 role vocabulary), axiom (§9.23), necessity (RESEARCH-PURPOSE L49–54), equivalence (§9.20.5), promise (Ch. 10), query/querie(s) (Req, §9.10), authorised (T9-12 (c)), forged (§9.23.6 item 3), built ("not built in D"), influence (D-T1), rework (W9), testimony (glossed at §8.137 L37), successor (I-7), revocable (§8.35 C1), state-changing (§8.126 C1), honest (§9.18 G8), slot (glossed: no truth field), methodology (the estate's freeze), strategic (Ch. 10's strategic design) | book usage defined by address; not defects |
| tabled, seeing, talk, organised, quantitie(s), judging, diverging, believe, conferring, fixing, ontological, ordinary, distinguishe(s), mixe(s), assessed, sufficiently, caution, really, small, well, themselve(s), people, replaced, reache(s), repeat, collapse, judgement, body, material, assistant, called, machine, together, replie(s), comparison, treat, define, unless, beyond, beside, maps, until, place, plain, above, changed, rest, still, keep, agree, decline, referred, logical | ordinary English; not defects |

## 8. Coverage of my sections
| Item | Read in full? |
|---|---|
| §8.136, §8.137, §8.138, §8.139 | read in full |
| Index rows L151–154 | read in full |
| Change-log rows L213–219, L229 | read in full |
| THEORY-MAP L310–313 | read in full |
| Sources | read only at the cited lines, not whole. Coverage is judged through the saved inventories |
| §8.136 C3 homes (§8.06, §8.22, §8.130, CON-0128) | not re-read; reported, not shown |

## 9. Limits
- Quotations were hand-checked by sample (about 35), not all of them.
- I did not re-verify every home of §8.136 C1–C3 or of the §8.137.4, §8.138.4 and §8.139.4 lines.
- The role tags of those one-line lists were checked against the criteria only for the cases named above.

## 10. Files opened (all read-only)
**Review folder and instructions**
1. …/review/CONSOLIDATION-S0503-S0527/COMMISSION-D.md
2. …/review/CONSOLIDATION-S0503-S0527/REVIEWER-NOTE.md
3. …/review/CONSOLIDATION-S0503-S0527/SCOPE.md
4. …/03-methodology/REVIEWER-INSTRUCTIONS.md
5. …/03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md
6. …/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md

**Window inventories**
7. review/C142-S0503-S0506/STEP1-INVENTORY.md
8. review/C143-S0507/STEP1-INVENTORY.md
9. review/C144-S0508/STEP1-INVENTORY.md
10. review/C145-S0509-S0513/STEP1-INVENTORY.md

**Copy (BOOK-UNDER-REVIEW/06-theory/), Chapter 8**
11. chapter_08: 08.136, 08.137, 08.138 and 08.139 (whole files)
12. 08.00-index.md: L145–158 (L145–150 printed incidentally); filename extraction
13. 08.99-change-log.md: L213–219, L225–229
14. Claim headings or lines of 08.28, 08.89, 08.126, 08.51 (L70–85), 08.101, 08.46 (L72–90), 08.123, 08.95, 08.06, 08.39 (headings; L48–50; grep "strength"), 08.88, 08.48, 08.135 (L71; grep "strength")

**Copy, Chapters 9, 10, 1, 5**
15. 09.00, 10.00, 01.00, 03.00, 05.00 index files (filename lists only)
16. 09.18: headings; L55–70, L79–82, L91, L100, L105–124, L130, L155, L172–212
17. 09.10: L29–79, L93, L173
18. 09.13: L52, L81, L104; grep "act kind"
19. 09.16: L93
20. 09.20: L47, L48, L63–65, L80, L96, L98, L104, L113, L176; grep Th2/Th3 and I2
21. 09.22: L161–164
22. 09.23: L1–20, L94; headings
23. 10.02: L54, L170; G7 row
24. 10.03: L51–75, L115
25. 10.04: L26, L151
26. 10.05: L123, L125
27. 01.05: L1–8, L30–38
28. 01.03: L1, L29
29. 05.04: grep C1/C2/criticality

**Copy, other files**
30. THEORY-MAP.md: L310–313; L286 and L313 printed in one call
31. CONCEPT-REGISTER.tsv: header, and rows CON-0080, 0099, 0106, 0128, 0156, 0164, 0221, 0260
32. RESEARCH-PURPOSE.md: L45–56
33. tmp/tools/book_search.py (header, L1–60, read as tool documentation)

**Lane tool and allowed list**
34. Lane tmp/tools/undefined_terms.py (header and grep "scope", as tool documentation)
35. CORPUS-ALLOWED.tsv: header and 11 `grep -F` exact-path rows

**Corpus (all on the allowed list, under docs/knowledgeos/brainstorming/kernel/; cited lines only, via awk)**
36. S0503: L415–419, L526–537
37. S0504: L44–47, L486–492, L580–583
38. S0505: L81–84, L112–115, L557–560, L628–631, L700–703
39. S0506: L257–260, L436–439, L592–595, L969–972, L1146–1149
40. S0507: L53–68, L242–246, L687, L810–822, L931–932, L1203–1213, L1219–1232, L1234–1258, L1262–1283, L1729–1735, L1859–1875, L1929–1960, L1996–2002, L2136–2141, L2174–2180, L2714–2752, L3060–3110, L3209–3213
41. S0508: L1–4, L631–636, L690–696, L718–752, L1124–1146, L1208–1214, L1224–1230, L1420–1430, L2826–2842, L3084–3092, L3155–3166
42. S0509: L111–115, L165–169, L356–400, L460–464, L495–500, L595–614
43. S0510: L7–35, L354–358, L413–420, L478–490, L654–662, L690–702
44. S0511: L290–321, L496–502, L672–680
45. S0512: L1–3, L260–266, L338–352, L589–595
46. S0513: L17–20, L217–256, L296–322, L484–490, L526–546

I reached no file of REVIEWER-NOTE item 5: no working chapters, working map, register, outline or SUMMARIES, no 02-FILES.jsonl, no 00-access/, no git history. Two incidental extras inside the copy (index L145–150, THEORY-MAP L286) were not used.

## 11. Commands and searches
**Allowed list and paths**
- `head -1` and `grep -F` for each of the 11 source paths on CORPUS-ALLOWED.tsv.
- `test -f` on the copy's index file.
- `wc -lc` on the four section files.

**Line reads**
- `sed -n` and `awk` reads of the line ranges listed in §10.
- `grep -n` or `grep -o` on named files only: index filename extraction, claim headings, "strength", "act kind", "I2", "operationally|L676…", "explicitness|L1267…", "Understanding|L299…", the 08.137 L93 character check (`cat -A`), and forward-reference counts "§8.1[3-4][0-9]" on the four sections.

**book_search.py on the copy (`python3 -I <copy>/tmp/tools/book_search.py`)**
- `--help`: treated as a search; nothing found.
- "D-05.{0,80}I2|I2.{0,60}D-05"
- "recording reason|recording time|\bD-05\b"
- "evidential strength", "§8\.13[789] (ledger )?L[0-9]+", "removal test|placement by removal|deciding placement", "three step axioms|step axioms are independent"

**Lane check tools (run from the lane's tmp/tools, all with `--root <copy>`)**
- `register_home_check.py --root <copy>` → scratch r1.txt: 0 flags.
- `undefined_terms.py --root <copy> --help`: the tool ignored `--help` and ran the whole-book list with the corpus scan (allowed list only). It was moved to the background by the harness; its output went to the harness task file and I did not read it.
- `undefined_terms.py --root <copy> --no-corpus --scope 08.136-08.139` → scratch r2.txt.
- `mechanical_checks.py --root <copy> --files <the four sections>` → scratch mech.txt.
- `corpus_quote_check.py <the four sections>` → scratch quote.txt: 0 found and 0 not found per file.
- `inbound_citations.py --root <copy>` for "§8.137 C1", "§8.139 C2", "§8.139 C1", "§8.137 ledger L5", "§8.138 ledger L7", "§8.139 ledger L5" and "§8.136 C2" → scratch r3.txt.

**Other**
- `mkdir -p` of the scratch directory.

Scratch directory: /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons0503-d (r1.txt, r2.txt, r3.txt, mech.txt, quote.txt).

No globs, recursive searches or directory listings were run by me; the tools glob internally. No diff, no git commands, no edits, nothing sent to an outside service.
