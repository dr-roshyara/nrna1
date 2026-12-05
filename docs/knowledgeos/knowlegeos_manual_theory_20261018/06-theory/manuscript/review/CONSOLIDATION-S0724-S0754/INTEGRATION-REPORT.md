CONSOLIDATION S0724–S0754: INTEGRATION REPORT

## 0. Starting-context disclosure (D-T1)
| Item shown to me | Used? |
|---|---|
| Agent system prompt (independent reviewer, read-only, fixed limits) | Used for limits and report form |
| User-global CLAUDE.md (SDK notes); project CLAUDE.md and .claude/CLAUDE.md (voting platform, EP/EKS, session logs, commit rules) | Not used. Their write duties do not apply to a read-only reviewer |
| Git status snapshot (branch election-flow-updated, modified/untracked files) | Not used; no file named there opened; no git command run |
| Five recent commit subjects (consolidation S0724–S0754 GE note; report D saved verbatim; reports B and D2 saved verbatim; report A saved verbatim; record note) | Not used for content. They say only that reports were saved, which the commission already states |
| Commit-attribution reminder; MCP server instructions | Not used |
| Caller's message (paths, access rules, notes 1–4) | Used. The notes were treated as inputs, not rulings |

The work ran in one context with no resumption, so nothing rests on notes in place of a read.

## Summary (10 lines)
1. **Span §8.195–§8.198:** 37 findings confirmed (S-01–S-38, with S-32 not used): 1 high (S-02) and 36 normal. I rejected D2-09, D2-10, D2-12, part of D-F11, and part of A-02. One severity is corrected: D-F7, high to normal.
2. **Ch. 10:** 31 findings confirmed (R-01–R-31): 3 high (A-01, A-03, B-03). A-02 is cut to normal, B-17 is modified, A-12 and B-20 are merged. One new defect: §10.1 L54 has the same stale CE placement as B-04 (R-27).
3. **Paired review §8.195–§8.198 (findings counted by section):** both readers 6, D only 14, D2 only 10. The overlap is low, so the second reader keeps adding findings.
4. **Part A:** 71 flags. D found 0 confirmed, D2 found 3. I resolved the differences as 3 confirmed and 68 false alarms (rate 68/71). No flag was left undisposed. Part A gave no flags for Ch. 10, which is a tool limit.
5. **Recurring defect patterns:** E10 cited without "(CON-0083, provisional)"; a [Ded] that holds only under a reading cited bare; "in direction" dropped where the book restates its own homes. These recur across all four windows, although the C201 settlement corrected the same kind of drop.
6. **Settlement verification (lower bound):** confirmed defects in text that V1 had judged faithful: C201 4, C202 3, C203 1, C204 0.
7. **Coverage:** 17 reader marks disposed of: 6 as findings and 11 as JUSTIFIABLY EXCLUDED.
8. **Open points of the settlements:** all stay open. Two of them touch the same text as confirmed findings: S-09 (C203 §10 point 4) and S-10 (C204 §10 point 1).
9. **Carry item 14** (the Kernel-preserves recurrence): it recurs (S-29, S-35), so the item stays in force.
10. **What I did not verify:** I accepted a number of A's and B's normal findings on the reader's evidence without re-reading the cited lines (listed in §1). That is a limit of this integration.

**Process independence.** This is process independence, not personal independence: I wrote none of the reviewed text or reports, and I saw no other integration material. Note 2: reader D saw a commit subject saying report G had been saved. That subject carries no outcome or count, and D's one overlap with G (the bare [Ded] at §8.197 C2) also appears at sites in §8.195 that G did not list. So nothing shows that D depended on G.

## 1. Findings
Verdicts: C = confirmed, M = modified, Rj = rejected. "Reader evidence" means confirmed on the reader's cited evidence, with the cited lines not re-read by me.

**Span (§8.195–§8.198, their rows, lines and records, and the concordance)**
| ID | Raised as | Verdict | Sev | Evidence I checked | Correction |
|---|---|---|---|---|---|
| S-01 | D-F1, G-03 | C (sites amended) | normal | §8.193 C3 is labelled [Ded, under the stated reading] (§8.193 L51, L55). It is cited bare at §8.195 L1, L32 and L87, and at L11 (.1 item 3) without its reading. §8.196 C3's label is [Ded, under the stated identification], cited bare at §8.197 L47 and L50. D's sub-point "§8.193 C3 shows" (L37) is not a defect: it describes the home's union-countability step | Carry the label at each site |
| S-02 | D-F2 | C | **high** | The §8.195 C4 header (L71) calls the kernel question "a restatement within the line … of the kernel posed relative to Req and A (§8.188 C4)". The body (L75) says "a divergence in method". A header and body that contradict each other on a verdict against a home is a contradiction (A6). Not critical: nothing rests on it | Header: "… and a divergence in method from the kernel posed relative to Req and A (§8.188 C4)" |
| S-02b | new (integration) | C | normal | The same header gives §8.142 C1 as "a restatement within the line"; the body (L75) has "agreed in direction" | Add "in direction" in the header |
| S-03 | D-F3 | C | normal | The §8.196 C2 header (L49) lacks the body's (L59) "divergence in method (§8.188 C4)". The header is silent rather than contradictory | Add the verdict to the header |
| S-04 | D-F4, D2-02 | C | normal | E10 cited bare: §8.195 L1, L47, L54 (2nd), L60, L64, L66 (1st and 3rd), L82; §8.196 L40 (1st), L43, L65, L71; §8.197 L51, L53; §8.198 L52 (1st and 3rd), L56, L57 (2nd); map 369 (E10 sites listed by my script e10.py); index 210 and summary 417 per D and D2. Other sites carry the status. REVIEWER-NOTE item 11 says the status travels with every citation. The home (register; §2.8.8) carries it, so the drop is at restatements: normal | "(CON-0083, provisional)" at the first E10 citation of each claim and in each copy |
| S-05 | D-F5, D2-03 | C | normal | §8.196 L49 and L55 quote E10's "only found by search" with no "[Int]", whereas §8.195 L73 and §8.198 L57 mark it | Add "('only' the book's reading [Int])" |
| S-06 | D-F6 | C | normal | S0741 L22: "Physical presence does not guarantee understanding", written `Access ⊨ Understanding`. The formula states the negation of the sentence, not its converse. §8.197 L58 and L60 say "converse" | "the contradictory (negation)" |
| S-07 | D-F7 | M (severity high→normal) | normal | S0754 L54 defines Perceived Uncertainty as "The Knower's sense of how well they understand the situation"; L138 labels UNDERSTANDING. The evidence shows two names, not shown to be two quantities. §8.198 L52 and L61 say "not one quantity"; map 372 has "U_t two quantities in S0754 [Int]". **Why normal:** D's own R3 shows nothing relies on it; the item keeps its verdict ("a collision of symbols [Int]"); only a conclusion is withdrawn to "not shown"; no verdict, scope, status or home changes anywhere the text is used. The reason for high (an unsupported statement) was weighed against that | "one symbol for understanding and perceived uncertainty, whether one quantity or two not shown [Int]", at L52, L61, map 372 and (per D) index 213 and summary 420 |
| S-08 | D-F8; H-F1 (pointer part); H drift §8.196 L44 | C (extended) | normal | Window administration in theory text (§4: sections hold theory only): similarity percentages (§8.195 L44, L76; §8.196 L67; §8.197 L21); "by `diff`" labels (§8.196 L23, L24, L67; §8.197 L21, L27, L35, L74; §8.198 L21, L32); verifier tallies in status lines (§8.197 L5; §8.198 L5); "carry item n" pointers (§8.195 L43, L71, L75, L85; §8.196 L49, L59, L85); "the Kernel-preserves recurrence checked" (§8.196 L44) | Move these to the window folders; cite sections only |
| S-09 | D-F9, G-04, H-F5 | C | normal | 08.99 L394 has "a normative reference incomplete in its dimensions"; the home and the copies have "possibly incomplete" | A record correction (a change log is not rewritten). This is the same text as the C203 §10 point 4 open point; not ruled |
| S-10 | D-F10, D2-08 | C | normal | 08.99 L395 has "(map: the order by dimensions and the product order)"; map 372 has no "product". The row is stale after V1's fix A | Correct the record. Whether §8.198 states the product order is C204 §10 point 1 (open); not ruled |
| S-11 | D-F11, D2-15 | M | normal | The §8.195 title has "input to §3.10.4 under CON-0098's S2"; C1 (L32, L35) has "in part with CON-0098's S2". **Rejected part:** D's claim that the title's "[Int]" on the closing disjunction drops a label. The title's [Int] is weaker, not stronger, so it is no overclaim | "in part with CON-0098's S2" |
| S-12 | D-F12 | C | normal | §8.196 .1 item 3 (L10) says "This agrees with the book's view"; C3 (L65) has "in direction with … (§8.117 C2)" | "This goes in the direction of …" |
| S-13 | D-F13 | C | normal | §8.195 .6 (L102) cites S0724 L162 for the claim that statements "bound the dimension space finitely". The bound comes from S0726 L134, and "finitely" is the book's reading | Cite S0726 L134; write "read as finitely" |
| S-14 | D-F14; D2 coverage row (C202) | C | normal | S0733 L1716–1719 revises Knowledge to "justified representation … including understanding of the field, the knower, and their relationship", after L247 had declined that reading. §8.196 does not cite L1719. **Reconstruction miss** | Add the revision to .2 and to C1 *Lineage* as a rival within the line (§8.147 C1) |
| S-15 | D2-01 | C | normal | §8.195 .1 item 1 (L9) says "Two files … made the 'Lord' an outright name"; S0724 L419–424 has "A better mathematical metaphor is: Lord = Ω" | "One file offered Lord = Ω as 'a better mathematical metaphor'; a second wrote it outright" |
| S-16 | D2-04 | M | normal | The §8.198 C3 header (L52) restates §8.196 C2's five completenesses without §8.196 C2's (L49) "in part". The body (L59) carries an "in part" whose attachment is ambiguous | "in part a restatement of §8.196 C2's five completenesses" |
| S-17 | D2-05 | C | normal | §8.196 L43 says "The five questions restate homes: … (§8.195 C4's Q1–Q14)"; §8.195 C4 maps only "most questions" to homes, "in part" | "in part restate homes"; the Q-range is not verified by me |
| S-18 | D2-06 | C | normal | §8.197 L33 and L37: "an intersection is defined for sets in one universe … not an operation". That rests on an unstated typed universe; untyped, four disjoint sets intersect to the empty set. Missing premise; nothing depends on it, so not critical and not F4 | State the typed premise, or conclude "ill-typed or trivially empty as written" (also at .6 L105 and .4 L91, per D2) |
| S-19 | D2-07 | C | normal | §8.196 L69: premise (3) is S0735 L8 ("For KnowledgeOS … Knower = the human"), the business/engineering sense that S0735 L3 sets apart from the philosophical Knower; premise (1) is S0733's witness sense. The homonym is not named | Name premise (3)'s sense |
| S-20 | D2-11 | C | normal | §8.195 .1 item 5 (L13) says "cannot be written down without being named, so all that can be recorded …" with no reading. C3 is [Ded, under the stated reading] | Add the reading |
| S-21 | D2-13 | C | normal | §8.196 .2 (L20) says "cited by chapter and verse only"; S0731 L46–47 and L80–81 quote translated text with the verse numbers. The .1 item 1 phrase "second hand, through earlier summaries" is not shown for S0731. **Reconstruction miss** | "quoted in translation with chapter and verse, from an edition not in the window" |
| S-22 | D2-14 | C | normal | S0729 Q20 L442–457 (Absent ≠ Not Applicable; No Evidence ≠ Invalid Evidence; Inaccessible ≠ Non-existent) is absent from §8.195 .2; C4 (L73) only maps Q19–Q20 to homes. Not a reconstruction miss (§10: present in the claims, the reconstruction record incomplete) | Add Q19–Q20's content to .2 |
| S-23 | G-01 | C | normal | §8.195 L47 and L51: "Ω ∖ K*, which under S0725's Ω is not empty (C1)", without C1's reading and condition | Add "on C1's reading of K*, where a relevant dimension has two possible values" |
| S-24 | G-02 | C | normal | Map 369: "K* ≠ Ω under S0725's Ω [Ded, under the stated reading]" lacks "wherever a relevant dimension has two possible values", which index 210 keeps | Add the condition |
| S-25 | G-05 | C | normal | §8.196 status lists at L30 and L65 read "(Src; Int, within D; …)" with no Ded, although the claims hold [Ded] results | Add the Ded labels |
| S-26 | G-06 | C | normal | S0734 L110 calls the ideal state a "property of the observed object", but L1194 boxes S*_t as "ideal characterization of the observed state". §8.196 L49 and L51 set it in direction with S* only. **Reconstruction miss:** the content is in .2 (L22) but narrowed in the claim | As G proposes; reassess §8.197 L61 |
| S-27 | G-07 | C | normal | §8.192 L21, L48 and L55 use I*_t for "the complete conceivable description"; §8.197 C3 uses I* for the Knower's ideal. The collision is not recorded | Record the collision [Int] |
| S-28 | G-08 | C | normal | Index 212 (and §8.197 L1, L58, map 371, summary 419): the referent of "in form only" (I_N or I*) is grammatically open | As G proposes |
| S-29 | H-F1 | C | normal | §8.195 L32 and L43 cite "Kernel preserves; regimes reason" without §8.143 C1's divergences (carry item 14) | As H proposes |
| S-30 | H-F2 | C | normal | The §8.190 C2 header (L39) has "decision sufficiency in direction with a typed gap relative to a contract"; §8.195 L73 and §8.198 L52 and L60 drop "in direction" | As H proposes |
| S-31 | H-F6 | M | normal | §8.196 .1 item 4 (L11): "The ideal state belongs to the thing observed" reads as the book's own view. The defect is the attribution; no "in direction" agreement is stated there, so nothing of that kind is dropped | "The review holds that …" |
| S-33 | H-F3 | C | normal | §8.193 L54 attaches "the coverage of all the state's dimensions" to decision sufficiency | As H proposes |
| S-34 | H-F4 | C | normal | Index L203 lacks I-01's "also CON-0156's case within its premises", which L204 carries | As H proposes |
| S-35 | H-F7 | C | normal | §8.143 L49 (a table row): "in direction, the kernel also evaluating", without the conditional standing divergence | As H proposes |
| S-36 | H-F8 | C | normal | §5.4 L159 has "Sārathi(Δ, Proposal, Authority) → Decision"; in §8.198 the Sārathi recommends. The homonym is not recorded | Record the homonym at §8.198 C1 |
| S-37 | D2 coverage row (C203 S0739 #4) | C (integration disposition) | normal | S0739 L131: "Observation = State being investigated", against S0737 L204 "Observation ≠ Reality". Not set as a tension in §8.197 | Record the tension within the line in §8.197 .2 and C1 |
| S-38 | merged | — | — | (This number is not used; S-32 is not used either) | — |

Rejected: **D2-09**: the .6 entry concerns S0727's numbers as evidence, which matches C2's "an analogy, not evidence" (L49); the body's "agreed in direction" concerns S0728's own rejection. **D2-10**: §1.14.3-3, "Separate roles, not separate people", states that separating roles does not require separate bearers, which entails role ≠ bearer; §1.14.3-2 is cited beside it; "in direction" fits. **D2-12**: under §4 the .4 open-questions subsection is where inputs to open entries are routed; a claim need not repeat its input tag, and the content exists (REVIEWER-NOTE item 7: no stale pointer). Recorded as an observation.

**Ch. 10 (rotated chapter)**
| ID | Raised as | Verdict | Sev | Evidence / reason | Correction |
|---|---|---|---|---|---|
| R-01 | A-01 | C | **high** | §10.2 L9, L190 and L225 say the display is "assigned (… candidate 3 shows it)". §10.3 L114, L120 and L124 say "3 is a role", "the display duty has no enforcing context", "the enforcement point … stays open". A contradiction between settled sections | As A proposes |
| R-02 | A-02 | M | normal (A had high) | Contradiction rejected: T10-21 (5) (TODO L26) holds open the display's *published-language* placement and g1's subdomain class ("core with the display, or supporting"), which presupposes the display is core. Confirmed: §10.1 row 2 and L85 carry no pointer to T10-21 (5), and T10-21's Where column omits §10.1 row 2 | Add the pointer and the Where cell |
| R-03 | A-03 | C | **high** | §10.1 L38 makes core require specificity; L54 marks row 1's specificity a hypothesis; rows 2 and 3 (L55, L56) argue only promise membership. An unsupported classification; settling changes two classes from asserted to hypothesis, and §10.2 L130 uses row 3. Not critical (no derivation found resting on it) | As A proposes; extend T10-02 |
| R-04 | A-04 | C | normal | §10.2 L8, L231 and L235 read "admitted, S0" without "(p2), stipulated, for review" (checked) | As A proposes |
| R-05–R-06, R-08, R-10 | A-05, A-06, A-08, A-10 | C (reader evidence) | normal | Cited lines not re-read by me | As A proposes |
| R-07 | A-07 | C | normal | TODO L11: "admission decided by T10-05" (checked); the homonym holds against §10.2 L245 per A | As A proposes |
| R-09 | A-09 | C | normal | "§0.11" occurs in §10.2; the Ch. 0 index has no 0.11 row. The other four anchors are reader evidence | As A proposes |
| R-11 | A-11 | C | normal | §10.2 L49 lacks "should probably" (checked); S0162 L23 not re-read | As A proposes |
| R-12 | A-12, B-20 | C (merged) | normal | §10.2 L206 and L219 use PL-14 (§10.5) unmarked (checked) | Mark the forward use |
| R-13 | B-01 | C | normal | The register has CON-0261 VALIDATED; §10.5 L306 and L311 say PROVISIONAL (checked). A wrong status at a copy whose home is right: normal | As B proposes |
| R-14 | B-02 | C | normal | The register's basis for CON-0188 has "reviewed after correction"; §10.5 L325 says "not yet reviewed" | As B proposes |
| R-15 | B-03 | C | **high** | §10.5.3 rows A "◇ gap G1" and M "◇ (N, W)", §10.5.5 "W's language (◇ gap G1)" and "R6 (PL-12)", against §10.4 L57, L60, L70, L127 and L133 (R4, R7, R17 unconditional; R6 superseded) (checked). A contradiction between sections | As B proposes |
| R-16 | B-04 | C | normal | §10.4 L86 and L114 say "Where CE runs is open (§9.6 L219)"; §9.16 L329 says "CE is not placed in the kernel … evaluates CE* for transfers" | As B proposes |
| R-17–R-26 | B-05–B-15 (less B-14, see R-28) | C (reader evidence) | normal | Not re-read by me | As B proposes |
| R-27 | new (integration) | C | normal | §10.1 L54 has the same "where CE runs is open (§9.6 …)", stale against §9.16 L329 (A's part; B found it only in §10.4) | Same correction as R-16 |
| R-28 | B-14 | C (reader evidence) | normal | — | As B proposes |
| R-29 | B-16 | C | normal | Summary L22: "G6 is closed under the reading of (v)" lacks "conditionally" (checked) | As B proposes |
| R-30 | B-17 | M | normal | Confirmed at SUMMARY L5 ("five turns, in the order 1 → 2 → 5 → 3 → 4"). Rejected at index L13, which names the numbers as the mandate's ("the mandate, §3") and says the section numbers follow the turns; A's reading holds there | As B proposes, for the summary only |
| R-31 | B-18, B-19 | C (reader evidence) | normal | — | As B proposes |

## 2. Paired reviews, §8.195–§8.198
| Section | Both | D only | D2 only | Differences resolved |
|---|---|---|---|---|
| §8.195 | S-04, S-11 | S-01, **S-02 (high)**, S-08, S-13 | S-15, S-20, S-22 | D2-09 rejected. D's Part B marked C4 outside and D2's did not: resolved for D on the copy (L71 against L75). Coverage: D marked S0729 covered, D2 marked #9 MISSING: resolved as S-22 |
| §8.196 | S-04, S-05, S-14 (D2 by coverage) | S-03, S-08, S-12 | S-17, S-19, S-21 | Part A H C2 "only" L49: D false alarm, D2 confirmed; resolved confirmed (a label is dropped at the flagged site). R C4 "in part" 08.196:43: resolved confirmed (S-17). Coverage: D marked S0731 covered, D2 marked DISTORTED: resolved as S-21 |
| §8.197 | — | S-01, S-04, S-06, S-08, S-09 | S-18, S-37 (by coverage) | D marked S0739 covered, D2 marked #4 MISSING: resolved as S-37 |
| §8.198 | S-10 | S-07, S-08 | S-04, S-16 | R C2 "in part" 08.198:52: D false alarm, D2 confirmed; resolved confirmed (S-16). D2-10 and D2-12 rejected |
| **Counts** | 6 | 14 | 10 | By severity: high 1 (D only, §8.195); all others normal. A merged finding is counted once in each section where it has sites |

## 3. R3 (inbound_citations.py on the copy, `/tmp/claude-1891886374/s/898727496504/scratchpad/integration/r3.txt`)
| Correction | Inbound line(s) | Disposition |
|---|---|---|
| S-01 (§8.193 C3, 27 claim lines) | 08.195:1, :11, :32, :87 | need the same change |
| | 08.195:37, :38, :39, :42, :52, :64 | stay true (they cite other content of C3: the union step, the uncountable case, identity across lenses, modes, relevance) |
| | 08.00:209; 08.99:384, :387–389; 08.194:1, :36, :42, :45, :48, :50, :51, :53, :57, :58; 08.196:43; TODO:22 | not affected (other content of C3, judged from the R3 line text) |
| S-01 (§8.196 C3, 16 lines) | 08.197:47, :50 | need the same change |
| | 08.197:1, :33, :37, :44, :49, :52, :58, :63, :65, :72, :75, :79; 08.198:37, :38 | stay true (they cite the separation, the instrument or the lens, not the [Ded]) |
| S-02, S-02b (§8.195 C4, 3 lines) | 08.196:34 | stays true |
| | 08.196:43 | needs a different change (S-17) |
| | 08.196:60 | stays true per D (cites the §8.142 C1 half); not re-read for "in direction" |
| S-03, S-05, S-26 (§8.196 C2, 20 lines) | 08.197:61 | needs a different change (S-26: reassess pairing I* "in form only" with S0734's S*_t) |
| | 08.00:212; 08.99:394; 08.197:1, :33, :37, :39, :47, :50, :51, :53, :58, :60; 08.198:1, :30, :52, :57, :59, :68; map 371 | not affected (none restates the kernel segment or the "only" wording) |
| S-06, S-27, S-28 (§8.197 C3, 10 lines) | 08.198:1, :30, :35, :36, :38, :39, :40, :52, :55, :62 | not affected (none uses "converse", I*'s symbol or "in form only"; :36 cites I_N only) |
| | copies index 212, map 371, summary 419, §8.197 L1 | need the same change (S-28) |
| S-18 (§8.197 C1, 9 lines) | 08.198:1, :30, :33, :38, :48, :52, :56, :62, :88 | not affected (they cite the reinterpretation) |
| | §8.197 L33 header, .6 L105, .4 L91 | need the same change |
| S-23 (§8.195 C2, 6 lines) | 08.196:1, :30, :40; 08.197:33, :41; TODO:24 | not affected |
| S-24, S-29, S-15 (§8.195 C1, 24 lines) | map 369 | needs the S-24 and S-04 changes |
| | 08.00:212, :213; 08.99:395; 08.196:30, :34, :38, :41, :42, :44, :51, :54, :72; 08.197:1, :58, :64, :107; 08.198:1, :30, :35, :38, :86; map 371, :372 | not affected (Lord = Ω withdrawn, Ω's elements; :30 and :38 already carry the reading). 08.196:44 also carries S-08's process wording |
| S-07, S-16 (§8.198 C3: 0 claim, 148 concept lines) | map 372 | needs the same change (S-07) |
| | index 213, summary 420 | per D, need the same change (S-07); not re-read |
| | title L1 | stays true ("collision" only) |
| | concept lines | not affected (they cite CON-0080/CON-0083) |
| S-30, S-33 (§8.190 C2, 61 claim lines) | 08.195:73; 08.198:52, :60 | need the same change |
| | 08.193:54 | needs a different change (S-33) |
| | the other 57 | stay true where H judged them as T17 lines; lines outside T17's list not judged (carried) |
| S-35, S-29 (§8.143 C1, 247 claim lines) | §8.143 L49 | needs the same change |
| | §8.148 L47 | ambiguous (H); carried |
| | the rest | disposed of by kind by H, not line by line (carried) |
| S-34 (§8.188 C1, 49 lines) | index 203 | needs the same change |
| | the rest | per H, already corrected or citing other parts |
| S-04, S-09–S-14, S-17, S-19–S-22, S-25, S-31 | no claim-level citers beyond the corrected sites | — |
| R-01 (the tool refuses "§10.2.3"; searched by section, 149 lines) | §10.3 L120 | stays true |
| | index row 10.2, map L550 | need the same change |
| | the rest | not affected per A's filter (not exhaustive) |
| R-03 | §10.2 L130 | needs a different change (annotate "a hypothesis") |
| | map L549 | needs the same change |
| R-13 (CON-0261, 31 lines) | §8.24 L84 | stays true |
| | the rest | not affected |
| R-15 (§10.5, 72 section lines; the tool refuses PL-/R- targets) | none restates §10.5.3 or §10.5.5; §8.34 L19 | not affected |
| R-16, R-27 | no inbound to the §10.4.3 sentence | — |
| | §10.1 L54 | needs the same change (R-27) |
| | §9.6 L219 | not affected (Ch. 9 history; outside scope) |

## 4. References to missing claims
None confirmed. D2-12's "inputs not in the claims" points at content that exists (it is routed in .4), so it is not a stale pointer. S-10 is a record naming text ("product order") that the map does not hold. The content is missing, not the pointer, and V1's fix A removed it; whether §8.198 should state it is C204 §10 point 1, which stays open.

## 5. Conflicts
| Pair | Resolution | Reason |
|---|---|---|
| D / D2 on 3 Part A flags | confirmed | a qualifier or label is in fact dropped at L49, 08.196:43 and 08.198:52 |
| D / D2 on coverage (S0729 #9; S0731; S0739 #4; S0726 #7; S0747 #9) | §10 table | copy and sources |
| A / B on the turn order (index L13, summary L5) | B confirmed at the summary, rejected at the index | the index names the numbers as the mandate's |
| A-12 / B-20 | merged (R-12) | same site |
| D-F1 / G-03; D-F4 / D2-02; D-F5 / D2-03; D-F9 / G-04 / H-F5; D-F10 / D2-08; D-F11 / D2-15; D-F8 / H-F1 (pointer part) | merged | same text |
| Corrections touching the same text: S-04 + S-05 (§8.196 L49); S-07 + S-16 + S-30 (§8.198 L52); S-27 + S-28 (§8.197 C3); S-01 + S-29 (§8.195 L32); S-04 + S-11 (§8.195 title) | compatible; apply together at each site | — |
| S-09 and S-10 against the open points C203 §10.4 and C204 §10.1 | not ruled | the Principal's Q6 |

## 6. Rotated chapter (Ch. 10)
- **Confirmed by reader.** A: R-01 (high), R-02 (normal), R-03 (high), R-04–R-12. B: R-12 (shared), R-13–R-26, R-28–R-31, R-15 (high). New from the integration: R-27.
- **Role dependents:**

| Concept and line | State |
|---|---|
| CON-0089 §10.1 L12 | holds (A); register meaning "core / supporting is relative to a product" seen by me |
| CON-0242 §10.2 L197 | holds (A) |
| CON-0147 §10.4 L21 | holds (B) |

These rest on the readers' reads.

- **Carry item 8 lines:**

| Line | State |
|---|---|
| 10.01 L58 | holds (A) |
| 10.02 L140 | holds; "carry item 3" ambiguous as provenance, observation only (A) |
| 10.05 L306, L311 | stale, confirmed (R-13) |

- **Architecture view across the two parts.**
  - **Seen across both parts, by neither reader:** the stale CE placement sits in both §10.1 L54 (part A) and §10.4 L86/L114 (part B) (R-16, R-27).
  - **The display duty (PL-14) is a hub used before it is introduced in both parts** (R-01, R-12, B-14, B-16). Not circular: §10.3.6, the ground "3 is a role", precedes §10.5.
  - **Unsupported:** the core classes of rows 2 and 3 (R-03).
  - **Isolated, as stated by the chapter:** the unrecorded inputs (R12) and the two translation boundaries (B).

## 7. Qualifier check
| Reviewer | Flags | Confirmed | False alarms | Rate |
|---|---|---|---|---|
| D | 71 | 0 | 71 | 71/71 |
| D2 | 71 | 3 | 68 | 68/71 |
| A, B | 0 (Part A parsed no Ch. 10) | — | — | — |
| G, H | not given Part A | — | — | — |
| **Total dispositions** | 142 | 3 | 139 | 139/142 |
| **Integration resolution** | 71 | 3 (Part A rows L48, L58, L67) | 68 | 68/71 |

- **Flags no reviewer disposed of:** none. Both D and D2 disposed of all 71 (my count by group: 34 + 16 + 18 + 3).
- **Part B "outside" findings confirmed:**
  - D: S-01, S-02, S-03, S-04, S-05, S-09, S-11, S-12.
  - D2: S-15, S-16, S-20.
  - A: R-01, R-04, R-05, R-06.
  - B: R-12 (B-20), R-17–R-26 (B-06, B-07, B-08, B-10), R-28 (B-14), R-29 (B-16), R-31 (B-19).
  - G, adapted: S-01, S-09, S-23, S-24.
  - H, adapted: S-09, S-29, S-30, S-31, S-34, S-35.
- **Drops found by hand that the tool did not flag:**
  - Span copies: map 369 (S-04, S-24), map 372 (S-07), index 210 and summary 417 (S-04), index 203 (S-34), change-log 394 (S-09), change-log 395 (S-10), the §8.195 title (S-11).
  - Ch. 10 copies: index row 10.2, map L550, L552, L549, L131, §0.9 L6, summary L5, L22, L34, L39, map L553 (A, B).

## 8. Checklist (REVIEWER-NOTE item 11): confirmed findings by section
| Section | Homes | Divergence | Carried qualifiers | Homonyms | Ideal state | Derivations | Source's grade | Restatements | Lineage | Anchors |
|---|---|---|---|---|---|---|---|---|---|---|
| §8.195 | 0 | 1 (S-02) | 5 (S-01, S-04, S-23, S-29, S-30) | 0 | 0 | 0 | 1 (S-15) | 4 (S-02b, S-11, S-20, S-24) | 0 | 1 (S-13) |
| §8.196 | 1 (S-17) | 1 (S-03) | 2 (S-04, S-05) | 1 (S-19) | 1 (S-26) | 1 (S-25) | 0 | 2 (S-12, S-31) | 1 (S-14) | 1 (S-21) |
| §8.197 | 0 | 0 | 2 (S-01, S-04) | 0 | 2 (S-27, S-28) | 2 (S-06, S-18) | 0 | 1 (S-09) | 0 | 0 |
| §8.198 | 0 | 0 | 2 (S-04, S-30) | 0 | 0 | 1 (S-07) | 0 | 2 (S-10, S-16) | 0 | 0 |

The other items (evidence classes, what does not hold, standing) have no confirmed findings.

**Homes and lineage confirmed:**
| Finding | Home or evidence |
|---|---|
| S-02 | §8.188 C4 (divergence in method) |
| S-01 | §8.193 C3 L51/L55; §8.196 C3 L69 |
| S-30 | §8.190 C2 L39 |
| S-29, S-35 | §8.143 C1 |
| S-04 | the register's CON-0083 |
| S-14 (lineage) | S0733 L247 against L1719 |

## 9. Reconstruction subsections (§8.195.2–§8.198.2)
- **Free of book homes:** D and D2 agree. Confirmed by D2's grep as reported; not re-run.
- **Copies counted once:** the spans hold (D and D2 arithmetic; byte identity rests on the window `diff` reports).
- **Theory lost by the form (confirmed):** S-14 (S0733 L1719), S-21 (S0731 citations misstated), S-22 (S0729 Q20), S-26 (S0734 S*_t narrowed in the claim).
- **Window administration in sections** (S-08) is a form defect, not a loss of theory.

## 10. Coverage dispositions
| Reader | Window | Row | Mark | Disposition | Reason |
|---|---|---|---|---|---|
| D | C202 | S0733 #15 (L1719) | D/M | finding S-14 | revision within the source lost |
| D2 | C201 | S0726 #7 Gyana/Vigyana recast | MISSING | JE | both forms are in .2; a lens reading (.5), no claim rests on it |
| D2 | C201 | S0728 #8 "=" at L544 overtaken | MISSING | JE | both statements in .2; the revision is visible; no claim rests on the earlier form |
| D2 | C201 | S0729 #9 Q19–Q20 | MISSING | finding S-22 | — |
| D2 | C201 | S0729 #7 Q12–Q14 | partly | JE | mapped to homes in C4; the content is method questions with homes |
| D2 | C201 | S0730 #15 catalogue | partly | JE | named in .5; the items D2 names are in .2 |
| D2 | C202 | S0731 #7 "resolved from Ω" / "preserved" | MISSING/DISTORTED | JE | S0731 L190–195 read plainly are compatible (resolution "from Ω", none premature); no tension to record |
| D2 | C202 | S0731 citations | DISTORTED | finding S-21 | — |
| D2 | C202 | S0733 L1719 | MISSING | finding S-14 | — |
| D2 | C202 | S0733 notation overload, chained ≠, rule slip | MISSING | JE | source defects; nothing relies on them (C202 SETTLEMENT §3) |
| D2 | C202 | S0736 #9 relation of the two lenses | MISSING | JE | the source leaves the relation unstated; recording an absence adds no theory |
| D2 | C203 | S0739 #4 Observation = State | MISSING | finding S-37 | a contradiction within the line on observation |
| D2 | C203 | S0737 #10 "<"; #14 list wording | MISSING | JE | a source's undefined symbol and wording; nothing relies on them (C203 SETTLEMENT §3) |
| D2 | C203 | S0740 #12 Arjuna actor→layer | MISSING | JE | a drift in naming layers within the source; no claim uses it |
| D2 | C203 | S0741 #10 State + Purpose; Zero_I/Zero_A | MISSING | JE | S0741 is an unargued confirmation held as a group (D); its variants add no claim beyond §8.197 C1's reading |
| D2 | C203 | S0745 #11 interpretations as content | MISSING | JE | its effect is the standing verdict on "Fully Validated" (§8.197 C4; title "possibility tests called validation") |
| D2 | C204 | S0747 #9 two-layer→four-layer | MISSING | JE | a design candidate's revision, recorded in .2 ("too compressed") and .5 |

Counts by mark:
| Mark | Rows | Findings | JE |
|---|---|---|---|
| MISSING | 12 | 3 | 9 |
| partly | 2 | 0 | 2 |
| DISTORTED | 1 | 1 | 0 |
| MISSING/DISTORTED | 1 | 0 | 1 |
| D/M | 1 | 1 | 0 |
| **Total** | 17 | 5 rows (4 findings: S-14, S-21, S-22, S-37) | 11 |

S-14 is marked by both readers, so 6 dispositions are findings.

## 11. Coding (first coder; Rulebook v1.7 §10)
Key:
- **Class:** MH missed home · HM home misapplied or source narrowed · DQ dropped qualifier · OL overstated lineage · OT other.
- **Location:** CL claims · RC reconstruction or coverage · RS restatements only · TL tail · AQ anchors or quotations · RD records.
- **Consequence:** SQ scope or qualifier · HC home added or corrected · LS lineage or standing · FS false statement corrected · CA content added · FO fidelity only · NO none.
- **Responsibility:** D draft · R records · S earlier settlement edit.
- **Detected by / first detector:** PR paired reader · PB Part B qualifier step · RCR rotated-chapter reader · CR concordance reader · IR integration review · PO the Professor's own check. Stage 3 is the consolidation's reading stage.

Each reason quotes the finding phrase that decides the code.

**Span table**
| ID | Class | Recon-miss (locus) | Loc | Cons | Resp | Aspects | Detected by | First det. | Sev | Reasons |
|---|---|---|---|---|---|---|---|---|---|---|
| S-01 | DQ | — | CL | FO | D (one site S: E-06) | EV, DR | PR, PB, CR | PR, PB, CR (st. 3) | normal | "cited bare": a status label missing; restoring the home's label is fidelity only; DR because a [Ded]'s reading is a premise |
| S-02 | OT | — | CL | SQ | D | PI, EV | PR, PB | PR, PB | high | "header … restatement; body … divergence": a verdict word against a home misstated, not a closed-set drop; it restores the header's verdict for one segment (the boundary puts a verdict change to an agreement word first, but here the claim's verdict in the body is unchanged, so scope); PB recorded by D |
| S-02b | DQ | — | CL | FO | D | EV | IR | IR (st. 4) | normal | "in direction" missing in the header |
| S-03 | OT | — | CL | SQ | D | PI | PB | PB | normal | "header omits the divergence": header narrower than body |
| S-04 | DQ | — | CL | FO | D (sites E-03, I-1, M-1 S) | EV | PR, PB | PR, PB | normal | "without (CON-0083, provisional)": a status word |
| S-05 | DQ | — | CL | FO | D | EV | PR (D2 via Part A) | PR | normal | "[Int] marking 'only' dropped": a label |
| S-06 | OT | — | CL | FS | D | DR | PR | PR | normal | "'converse' is the wrong logical term" |
| S-07 | OT | — | CL | FS | D | SU, DR | PR | PR | normal | "goes beyond the evidence … two names": a conclusion withdrawn to "not shown" |
| S-08 | OT | — | CL | NO | D (C4 Lineage S: E-32a) | AE | PR, CR | PR, CR | normal | "window administration inside sections": records |
| S-09 | OT | — | RS | FO | S (C203 N-3) | EV, AE | PR, CR, PB, PO | PO (st. 2: found after V1's fixes, C203 §10 point 4) | normal | "possibly" is a modal outside the closed set; change-log row only |
| S-10 | OT | — | RS | NO | S (C204 N-3 / M-3) | AE | PR | PR | normal | "change-log row misdescribes the map": record |
| S-11 | DQ | — | RS | FO | D | EV | PR, PB | PR, PB | normal | "title drops 'in part'" |
| S-12 | DQ | — | RS | FO | S (C202 E-06) | EV | PR | PR | normal | "'in direction' raised to 'agrees'" (.1 copy) |
| S-13 | OT | — | AQ | FO | D | EV | PR | PR | normal | "points at the wrong ground": anchor |
| S-14 | OT | relationship missed (missing from both) | RC | CA | S (C202 E-08) | SU, RA | PR, IR (coverage) | PR | normal | "revises Knowledge … after the reply had declined": a link between the reply and the digest is absent |
| S-15 | OT | — | RS | FO | D | EV | PR | PR | normal | "drops S0724's modal 'metaphor'": a hedge outside the closed set |
| S-16 | DQ | — | CL | FO | D | EV | PR (via Part A) | PR | normal | "'in part' is dropped" |
| S-17 | DQ | — | CL | FO | D | EV | PR (via Part A) | PR | normal | "'restate homes' drops 'most … several'" |
| S-18 | OT | — | CL | SQ | D | DR | PR | PR | normal | "a hidden premise: a typed universe" |
| S-19 | OT | — | CL | SQ | D (E-33 adjacent) | DR, SU | PR | PR | normal | "another sense of 'knower'": homonym |
| S-20 | DQ | — | RS | FO | D | EV | PR, PB | PR, PB | normal | ".1 states the [Ded, under the stated reading] conclusion without the reading" |
| S-21 | OT | content misstated (stated wrongly) | RC | FS | D | SU | PR | PR | normal | "cited by chapter and verse only" against quoted verse text |
| S-22 | OT | — (not a miss: Q19–Q20 in the claims) | RC | CA | D | SU | PR | PR | normal | "omits Q20's boxed non-identities" |
| S-23 | DQ | — | CL | FO | S (C201 E-15, E-18) | EV, DR | CR, PB | CR | normal | "cites C1's [Ded, under the stated reading] without its reading" |
| S-24 | OT | — | RS | FO | D | EV | CR | CR | normal | "drops the home's condition": a source condition outside the closed set |
| S-25 | DQ | — | CL | FO | D (roles: E-14, E-32 S) | EV | CR | CR | normal | "status lists read (Src; Int …) with no Ded" |
| S-26 | HM | home misapplied or source narrowed (present but split or narrowed) | CL | SQ | D | PI, SU | CR | CR | normal | "set in direction with S0730's S*" while the source boxes a characterization |
| S-27 | OT | — | CL | CA | S (C203 E-21/E-24) | PI | CR | CR | normal | "no collision is recorded" |
| S-28 | OT | — | CL | FO | S (C203 E-21, I-3, M-3; F2 after V1) | EV | CR | CR | normal | "referent … grammatically open" |
| S-29 | DQ | — | CL | FO | D | EV | CR, PB | CR | normal | "without §8.143 C1's divergences"; "conditionally" is closed-set |
| S-30 | DQ | — | CL | FO | D | EV | CR, PB | CR | normal | "'in direction' is dropped" |
| S-31 | OT | — | RS | FO | D | EV | CR, PB | CR | normal | "attribution dropped" |
| S-33 | OT | — | CL | FS | D, origin not shown | PI | CR | CR | normal | "a home's content stated against its sense" |
| S-34 | OT | — | RS | FO | D | EV | CR | CR | normal | "a stale copy narrows the corrected home" |
| S-35 | DQ | — | CL | FO | D, origin not shown | EV | CR | CR | normal | "conditionally … for standing" dropped |
| S-36 | OT | — | CL | CA | D, origin not shown | PI | CR | CR | normal | "homonym not recorded" |
| S-37 | OT | — | RC | CA | D | SU, RA | PR, IR (coverage) | PR | normal | "Observation = State … against Observation ≠ Reality": a link between sources absent |

**Rotated chapter table** (responsibility D or R, origin not shown, throughout: no Ch. 10 change records on my list; detected by RCR at stage 3 unless stated)
| ID | Class | Loc | Cons | Resp | Aspects | Det. / First | Sev | Reason |
|---|---|---|---|---|---|---|---|---|
| R-01 | OT | CL | FS | D | PI | RCR, PB | high | "contradiction between sections" |
| R-02 | OT | RD | NO | R | AE | RCR | normal | "no pointer to T10-21 (5)" |
| R-03 | OT | CL | SQ | D | DR | RCR | high | "missing premise … specificity" |
| R-04 | OT | RS | FO | D | EV | RCR, PB | normal | "stipulated", "for review" are conditions outside the closed set |
| R-05 | DQ | RS | FO | D | EV | RCR, PB | normal | "drop the hypothesis" (Hyp) |
| R-06 | DQ | CL | FO | D | EV, PI | RCR | normal | "home's qualification" (over-approximation) dropped |
| R-07 | OT | RD | NO | R | AE, PI | RCR | normal | "homonym 'admission'" in a TODO row |
| R-08 | OT | AQ | FO | D | EV | RCR | normal | "source reading under a [Ded] header; wrong anchors" |
| R-09 | OT | AQ | FO | D | EV | RCR | normal | "stale internal anchors" |
| R-10 | OL | CL | LS | D | EV | RCR | normal | "the claim about the next row rests on no stated evidence" |
| R-11 | OT | CL | FO | D | SU | RCR | normal | "should probably" dropped (a hedge outside the closed set); not a recon-miss code because the table records prior work |
| R-12 | OT | CL | FO | D | PI | RCR | normal | "forward uses not flagged" |
| R-13 | OT | RS | FO | D | EV | RCR | normal | "stale status word at a copy" |
| R-14 | OT | RD | NO | R | AE | RCR | normal | "stale record text" |
| R-15 | OT | CL | FS | D | PI | RCR | high | "conditions contradict §10.4.4" |
| R-16 | MH | CL | HC | D | PI | RCR | normal | "miss the settled homes" |
| R-17–R-26 | as B's classes (B-05 MH; B-06, B-09 OT; B-07 OT; B-08, B-10 DQ; B-11 HM, recon-miss home misapplied or source narrowed, present but narrowed; B-12 OL; B-13 OT; B-15 OT) | B's locations | FO, except B-11 SQ and B-12 LS | D | per class default | RCR (PB where B records it) | normal | B's phrases; reader evidence |
| R-27 | MH | CL | HC | D | PI | IR / IR (st. 4) | normal | "same stale CE placement" |
| R-28 | OT | RS | FO | D | EV | RCR, PB | normal | "split misstated" |
| R-29 | DQ | RS | FO | D | EV | RCR, PB | normal | "drops 'conditionally'" |
| R-30 | OT | RS | FO | D | EV | RCR | normal | "turns for elements" (summary) |
| R-31 | OT | RS | CA (B-18), FO (B-19) | D | AE, EV | RCR, PB | normal | "settled changes missing", "stale map lines" |

**Per-finding fields for D's and D2's confirmed findings**
| Finding | Window | Source | Subsection | Role (tag right?) | Settlement or draft text | Tag |
|---|---|---|---|---|---|---|
| S-01 | C201, C203 | none | claims, .1, .4 | supporting; yes | mixed: L11 settlement | E-06; the other sites draft |
| S-02, S-02b | C201 | S0726, S0727, S0729 | claims (C4 header) | record; yes | draft (E-30 changed another segment) | — |
| S-03, S-05 | C202 | S0734 | claims | record; yes | draft | — |
| S-04 | C201–C204 | S0730, S0733, S0735, S0749 | claims and copies | yes | mixed | E-03, I-1, M-1 (C201); the rest draft |
| S-06 | C203 | S0741 | claims | record; yes | draft | — |
| S-07 | C204 | S0754 | claims and map | record; yes | draft | — |
| S-08 | all | none | status lines, .2, Lineage | n/a | mixed | E-32a (C201); the rest draft |
| S-09 | C203 | none | change-log row | n/a | settlement | N-3 |
| S-10 | C204 | S0749 | change-log row | n/a | settlement | N-3 (M-3 fix A after V1) |
| S-11 | C201 | S0724–S0726 | title | n/a | draft | — |
| S-12 | C202 | S0735 | .1 | n/a | settlement | E-06 |
| S-13 | C201 | S0724, S0726 | .6 | n/a | draft | — |
| S-14 | C202 | S0733 | .2 and C1 Lineage | record; yes | settlement | E-08, E-21 |
| S-15 | C201 | S0724, S0726 | .1 | n/a | draft | — |
| S-16 | C204 | S0749, S0754 | claims | record; yes | draft | — |
| S-17 | C202 | S0733 | claims | record; yes | draft | — |
| S-18 | C203 | S0737 | claims | supporting (no sub-type fits); yes | draft | — |
| S-19 | C202 | S0733, S0735 | claims | supporting; yes | draft, with the adjacent E-33 | — |
| S-20 | C201 | S0730 | .1 | n/a | draft | — |
| S-21 | C202 | S0731 | .2 and .1 | n/a | draft | — |
| S-22 | C201 | S0729 | .2 | n/a | draft | — |
| S-37 | C203 | S0737, S0739 | .2 and claims | record; yes | draft | — |

## 12. Settlement verification (lower bound)
| Window | Confirmed defects in settlement-edited text | Judged faithful by V1 | In part | Applied after V1 | Finding IDs |
|---|---|---|---|---|---|
| C201 | 4 | 4 (E-06; E-03, I-1, M-1; E-32a; E-15, E-18) | 0 | (X-06 later edited the C2 header) | S-01, S-04, S-08, S-23 |
| C202 | 4 | 3 (E-08; E-33; E-14, E-32) | 1 (E-06) | — | S-14, S-19 (adjacent), S-25 (roles), S-12 |
| C203 | 3 | 1 (N-3) | 2 (E-21/E-24, I-3, M-3) | F2 applied after V1 at the S-28 sites | S-09, S-27, S-28 |
| C204 | 1 | 0 | 1 (N-3) | M-3 fix A applied after V1 | S-10 |

Defects in text that V1 had judged faithful: C201 4 (S-01, S-04, S-08, S-23); C202 3 (S-14, S-19, S-25); C203 1 (S-09); C204 0. **Limit:** these count only what this review read; there was one verifier per window; S-19 and S-25 sit next to the settlement edit rather than inside its wording, so they are a weaker attribution; the assignment of sites to tags rests on the change records' "What and where" column, not on the settlement diffs, which I may not open.

## 13. Developments
**One line:** the span's developments are confirmed in part. That covers the reading-scoped [Ded] results, I_N/I*, Zero-3 under a reading, two orders, and the frame kept with the Knower. They are contested in part (S-02, S-07, S-18, S-26, S-27, S-37), and the rest are unreviewed beyond Part B and the checklist.

**Development agenda:**
| Candidate or gap | Section | State |
|---|---|---|
| T8-12, the ideal state across the line | §8.195–§8.198 .4 | open; input added, not decided |
| T8-13 (e), the naming paradox / a third status | §8.195 C3, §8.196 C2, §8.198 C1, C3 | open; input |
| T8-14, temporal scales (unhomed) | §8.195 C2 | open |
| Gap: the product order clause | §8.198 C3 | open (C204 §10 point 1) |
| Gap: the collisions I*/I*_t/I_t | §8.192, §8.197 | open (S-27; G's drift line) |
| Gap: a typed universe for set operations in source formulas | §8.197 C1 | open (S-18) |
| Gap: the specificity of rows 2–3 | §10.1 | open (R-03; extend T10-02) |
| Gap: the display duty, a role with no enforcing context | §10.2/§10.3/§10.5 | open (R-01) |
| Gap: CE placement restated stale in two parts | §10.1, §10.4 | open (R-16, R-27) |
| Gap: role tags absent in Ch. 10 | Ch. 10 | open (B could not judge; criteria §5(b)) |
| Gap: "no counterpart in D" verdicts against unhomed contributions | §8.196–§8.198 | open question (§15) |

## 14. Carry list
| Item | State |
|---|---|
| 1 | applied in force; whether the readers ran on different models is not verified |
| 2 | open: Part A again parsed only "**Cn." (Ch. 10: 0 flags); 3 of 71 confirmed, and every other confirmed drop was found by hand |
| 3 | reported (§12) |
| 4 | recorded; no concept homed in scope |
| 5 | open: no wrong tag found; "(no sub-type fits)" is the known gap (§4); Ch. 10 carries no tags |
| 6 | T8-07–T8-11 and T8-13 still open; §8.195–§8.198 bear on T8-13 (e) as input only; T8-14 open |
| 7 | not in scope |
| 8 | Ch. 10 lines read (R-13 stale; L58 and L140 hold); the rest carried |
| 9 | open; add the R3 refusals of PL-/R-/§-subsection targets, the quote check parsing 0, and the concordance count drift (note 3, explained) |
| 10 | recorded |
| 11 | 10.SUMMARY read (B); C3 judged in full by G and H; the rest carried |
| 12 | not in scope |
| 13 | in force; S-08 finds administration in sections |
| 14 | recurrence found (S-29, S-35; §8.148 L47 ambiguous): stays in force |
| 15 | not applied |
| 16 | open |

**For the next carry list:**
| Item | Owner | Resolved when |
|---|---|---|
| A's and B's findings accepted on reader evidence (§1) | stage-2 verifier | each re-read at stage 2 |
| §8.148 L47 (ambiguous T18); §8.197 I_t collision; §9.20 L65 pointer shift; map L552–553 outside SCOPE lines (B-19); change-log L30/L31 line drift; T10-14 decision criterion stale; candidate 2 "for review" after two rotations; the addendum cited at §10.2 L5 / §10.3.6 L320 not checkable | Professor | at each file's next touch or rotation |
| §8.190 C2's citers outside T17 not judged; §8.143 C1's 247 lines disposed of by kind | Professor | the next concordance on T17/T18 |
| Ch. 10 sources not opened by A (S0365, S0392, S0612, S0168, S0991; S0091 C-6); about 300 § pointers not hand-checked by B | next Ch. 10 rotation | read |
| CON-0083 provisional dropped outside the span (pattern, not searched) | Professor | a search, with sites read |
| Commit subject with a count ("2/9") while blind roles ran (B and H; v1.7 §6.3) | GE | recorded or ruled |
| Single-reviewer verdicts | — | none in scope |

## 15. Unhomed contributions
| Where recorded | Source and lines | Entry | State | Home or reason |
|---|---|---|---|---|
| chapter_08/TODO T8-07–T8-11, T8-13 | rows 17–21, 23 | yes | still open | the span homes none; T8-13 (e) gets input (§8.195 C3, .4; §8.196 C2; §8.198 C1, C3) |
| chapter_08/TODO T8-14 | row 24; S0727 L137, S0728 L618 | yes | still open | not homed by §8.196–§8.198 |
| chapter_10/TODO | — | none ("unhomed" count 0; A agrees) | — | — |
| S0733 revised Knowledge (S-14) | S0733 L1719 | no | homed once recorded | a rival within the line, §8.147 C1 |
| "No counterpart in D" items: observation position (§8.197 C1 L33); understanding as a human's state (§8.196 C3; §8.197 C3 L63); the Knower's side of Zero, lens provenance (C202 notes); bounded concepts, meta-knowledge, context (C202 W1-11, E-21, E-29, E-35); misunderstanding against not knowing (C203 notes) | the windows' WINDOW-NOTES; the claims | no | open question | §2 step 1b: whether a "no counterpart in D" verdict is a home or an unhomed contribution is not settled |
| Reported by the consolidation's reviewers | none new | — | — | — |

## 16. Open points of the span's settlements (not ruled)
| Group | Point | State | Finding IDs |
|---|---|---|---|
| (a) C204 §7, §10; HANDOVER-S0755 §2 | 1, M-3 alternative B (product order) | still open | S-10 touches the same text (change-log L395) and §8.198 C3 |
| | 2, .1 item 4 "only to make it explicit" | still open | none touches it |
| | 3, deviations | still open | not decidable from the review |
| | 4, stamp order | still open | none |
| | §10.3, V1 item 5 (premise by label) | still open | none |
| (b) GE-HANDOVER-C204 §2 | 1, C204 items (the ran glob, W1's Part B order, brief, V1's deviations, M-3 B, item 6, item 5, stamps, limits) | still open | M-3 B with S-10 |
| | 2, the previous GE's glob (`08.198-*.md`, ran, matched one opened file) | still open | not decidable |
| | 3, C203/C202 carried | still open | — |
| (c) C203 §7, §10; HANDOVER-S0746 §2; GE-HANDOVER-C203 §2 | deviations (Professor, W1, V1) | still open | not decidable |
| | E-31 count | still open | none |
| | "new roles" at .4 (and .1 item 5) | still open | no confirmed finding touches that text |
| | change-log W1-01 modal | still open | S-09 touches the same text |
| | W1's MISSING count | still open | — |
| (d) C202 §7, §10; GE-HANDOVER-C202 §2 item 1 | two no-glob deviations (Professor, V1) | still open | not decidable; nothing in the book relies on them (E-34) |

## 17. Order of work
| Window | Draft before step 1 | W9 recheck | Recurrence |
|---|---|---|---|
| C201 | yes (commit 17:49:31 before brief1 17:49:47; git-log deviation accepted by the Principal 18:03:40Z) | no overlap (W10) | — |
| C202 | yes (19:07:06 before 19:07:37) | not needed: opened 18:52 after C201 settled 18:45:58 | C201 W1-08's "only [Int]" recurs settled at §8.196 C2 (S-05); E10 provisional (S-04) |
| C203 | yes (22:56:10 before 22:56:44) | not needed: opened 22:43 after C202 settled 19:47:54 | the bare reading-scoped [Ded] (C201 W1-06 kind) recurs at §8.197 C2 (S-01); the "possibly" restored by F2 is dropped in the row (S-09) |
| C204 | yes (06:29:26 before 06:29:50) | not needed: opened 06:19 after C203 committed 23:37:04 | E10 provisional (S-04); "only [Int]" fixed again (E-12) |

The record establishes the order of writing (stamps) and that no window overlapped. It cannot establish durations, or whether the fresh session read the previous settlement's corrections.

## 18. Concordance
| Term | Lines | Judged | Confirmed corrections |
|---|---|---|---|
| T01 | 38 | 38 | 0 |
| T02 | 45 | 45 | S-23, S-24 |
| T03 | 39 | 39 | S-26, S-28, S-09 |
| T04 | 117 | 117 | S-01, S-25 |
| T05 | 28 | 28 | S-09, S-27, S-28 |
| T06 | 13 | 13 | 0 |
| T07 | 23 | 23 | S-25 |
| T08 | 10 | 10 | S-25 |
| T09 | 11 | 11 | 0 |
| T10 | 23 | 23 | 0 |
| T11 | 35 | 35 | S-36 |
| T12 | 19 | 19 | 0 |
| T13 | 7 | 7 | 0 |
| T14 | 8 | 8 | 0 |
| T15 | 126 | 126 | S-31 |
| T16 | 56 | 56 | S-34, S-09 |
| T17 | 44 | 44 | S-30, S-33 |
| T18 | 71 | 71 | S-29, S-35 |

T01–T09: 324 lines; T10–T18: 389; 713 in all (note 3: explained).

## 19. Coverage gaps (not filled)
- **Sections:** every section was read in full by its reader.
- **Inventory items:** D2 judged unlisted items "COVERED by reading", not item by item.
- **Concordance:** H did not split T15/T16 into consistent and qualified, and disposed of R3 concept and section-only lines by kind.
- **Summaries:** unchecked by design: 08.SUMMARY blocks other than 16, the other chapter summaries, THEMES.
- **Missing Part B tables:** none.
- **This integration:** I re-read the cited lines of R-01–R-04, R-07, R-09, R-11–R-16 and R-29–R-30. The other A and B findings I did not re-read.

## 20. Readers' access deviations, weighed
| Reader | Deviation | Weight |
|---|---|---|
| D | variable assignments, `cd` to scratch, `ls` on paths | minor; D's findings rest on numbered reads of the copy and sources (S-02, S-06, S-07, S-14 re-checked by me on the copy and the sources) |
| D2 | denied `ls` with a variable path, a denied glob, a denied loop; `--help` run without `--root` | nothing returned or read; D2-01, -04, -06, -07, -13 and -14 re-checked on the copy and the sources; none rests on the deviations |
| A | one guessed path, a no-op `cd`, variables | nothing read through them |
| B | one guessed path; read S1040, S0633 and S0178 (after S0754) to check citations, as SCOPE §2.4 allows | B-04 re-checked on the copy (§9.16 L329); no finding I checked rests on the later sources |
| G | a helper joined paths to the concordance-listed files | the files were permitted copy files; G-01, -02, -05, -06 and -07 re-checked |
| H | `ls -la` of the copy's tmp/tools; `cd /tmp`; a Python variable holding §8.196's path | H-F1, -F2, -F3, -F4, -F7 and -F8 re-checked on literal paths |

No reader opened 00-access/, 02-FILES.jsonl or the working book, and none ran git.

## Files opened (full paths)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0724-S0754/INTEGRATION-COMMISSION.md, REVIEWER-NOTE.md, SCOPE.md, QUALIFIER-PART-A.txt, REPORT-A.md, REPORT-B.md, REPORT-D.md, REPORT-D2.md, REPORT-G.md, REPORT-H.md (each in that folder; C3-TERMS.tsv only line-counted)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7.md (heading grep; L135–294). **Disclosed:** it is not on the commission's "only these" list; I read it because the commission names it as the rules in force for §10 and §12, and REVIEWER-NOTE item 2 allows it
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CARRY-TO-S0724-ONWARD.md
- In each of …/review/C201-S0724-S0730/, …/C202-S0731-S0736/, …/C203-S0737-S0745/, …/C204-S0746-S0754/: SETTLEMENT.md, WINDOW-NOTES.md, STAGE-EVENTS.tsv (read). STEP1-INVENTORY-W1.md, REVIEW-REPORT-W1.md and VERIFIER-REPORT-V1.md were only line-counted, not read. That is a limit: V1's per-row judgements were taken from each SETTLEMENT §9's in-part lists
- …/06-theory/HANDOVER-S0746.md L18–30; …/06-theory/HANDOVER-S0755.md L18–28; …/03-methodology/GE-HANDOVER-20261205-C204.md L33–47; …/GE-HANDOVER-20261204-C203.md L30–40; …/GE-HANDOVER-20261204-C202.md L14–17 (by sed)
- **Not opened:** ROLE-CLASSIFICATION-PROPOSAL.md (I relied on the readers' role checks)
- **Frozen copy** (…/CONSOLIDATION-S0724-S0754/BOOK-UNDER-REVIEW/06-theory/), by grep, sed or snippet only:
  - manuscript/chapter_08/: 08.195-…, 08.196-…, 08.197-…, 08.198-… (full names as in QUALIFIER-PART-A), 08.193-…, 08.192-…, 08.190-…, 08.143-…, 08.00-index.md, 08.99-change-log.md (L392–395), TODO.md
  - manuscript/chapter_10/: 10.00-index.md (L13), 10.01-subdomains.md, 10.02-bounded-contexts.md, 10.03-ownership-of-invariants.md, 10.05-published-language.md, 10.04-context-map.md, TODO.md
  - manuscript/SUMMARIES/10.SUMMARY.md; manuscript/chapter_00/00.00-index.md (grep); manuscript/chapter_01/01.14-state-is-not-authority-roles.md (L309, L311, L317, L320); manuscript/chapter_05/05.04-gap-operator.md (L159); manuscript/chapter_09/09.00-index.md (grep), 09.16-reassessment.md (L329)
  - THEORY-MAP.md (L369–372); CONCEPT-REGISTER.tsv (rows)
  - **Disclosed:** the commission lists no copy file by name; I opened these to check findings against the copy, as task 1 requires
- …/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv (head and grep)
- **Sources** (allowed-list paths under /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/phase_measure_theory/):
  - 20260826-114050_… (S0724 L162, L417–425)
  - 20260826-114249_… (S0726 L134)
  - 20260826-115757_… (S0729, grep)
  - 20260826-121829_… (S0731 L44–50, L78–82, L190–195)
  - 20260826-122156_… (S0733 L1716–1720)
  - 20260826-122435_… (S0734 L106–111, L1190–1197)
  - 20260826-123719_… (S0735 L1–10, L210–213)
  - 20260826-135525_… (S0737 L204)
  - 20260826-135936_… (S0739 L129–132)
  - 20260826-142856_… (S0741 L20–24)
  - 20260826-155127_… (S0754 L50–56, L134–140, L162–169)
- **Scratch** (mine): /tmp/claude-1891886374/s/898727496504/scratchpad/integration/snip.py, e10.py, multi.py, r3.txt

## Commands and searches
1. `wc -l` / `wc -lc` on the reports, inputs, window records and the four span sections (named one by one).
2. `grep -n "^#"` on the rulebook.
3. `cat` of the four WINDOW-NOTES and STAGE-EVENTS files.
4. Helper scripts (`python3 -I`, with literal file paths as arguments):
   - snip.py on §8.195, §8.193, §8.197, §8.196, §8.198, map 369–372, 08.99 L392–395 and index 212, for the patterns "§8.193 C3", "§8.194 C3", "Ded, under the stated reading", "§8.188 C4", "finalize", "only found by search", "CON-0098's S2", "closing", "converse", "U_t", "product", "E10", "carry item", "possibly", "incomplete in its dimensions", "W1-03", "faithful", "%", "human authority", "property of the observed object", "restate homes", "five completenesses", "not an operation", "32,000", "Separate roles", "chapter and verse", "Q20", "in form only", "Ω ∖ K*", "K* ≠ Ω"
   - e10.py over the four sections
   - multi.py over the Ch. 10 files, the index, 10.SUMMARY and §8.193 for the A-, B- and H- site phrases
   - an R3 summariser reading r3.txt
5. `grep -n -o` on the four sections for administration strings; `grep` on the §8.193 and §8.196 labels and status lists, on the T8 rows, on "unhomed" in the Ch. 10 TODO, on §8.192 "I*_t", on §8.195 "Non-existent", on "§0.11", on the Ch. 0 index rows, on §8.196 "L1719", on S0729's Q19–Q20, on the register rows (CON-0080, -0083, -0089, -0147, -0188, -0242, -0261), and on the allowed list by ID column.
6. `sed -n` line reads on the copy, the sources and the handovers listed above.
7. `inbound_citations.py --root <copy> --help`; then one run on the 22 targets listed in §3 → r3.txt.
8. One ugrep regex that failed on complexity (nothing returned).

**My own access deviations:**
- Unused shell variables (`R=`, `S=`, `F=/dev/null`, `C=/dev/null`) in several commands; none built a path.
- A no-op `for f in …; do :; done` loop.
- A `for p in …` loop over search patterns (not paths) on THEORY-MAP and 08.99.
- One `sed` on a guessed nonexistent path (`chapter_09/09.16-the-boundary-test-on-owner-change.md`): an error, nothing read.
- One `sed` whose path contained a command substitution (`08.143-$(printf '')x`), which builds a path against item 13; the file does not exist, so nothing was read.
- The rulebook and the copy files opened as disclosed above.
- No glob, no recursive search, no directory listing, no git command, no `diff` or `cmp`. Nothing in 00-access/; 02-FILES.jsonl not opened. Nothing edited in the repository, and nothing sent to an outside service.
