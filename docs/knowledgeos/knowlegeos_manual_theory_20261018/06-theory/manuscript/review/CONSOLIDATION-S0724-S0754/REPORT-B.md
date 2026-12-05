CONSOLIDATION S0724–S0754: REPORT B

**Starting-context disclosure (D-T1)**
| Item shown to me | Used? |
|---|---|
| Global user CLAUDE.md (notes on the Anthropic SDK, model IDs, caching) | No |
| Project CLAUDE.md (PublicDigit voting platform) and .claude/CLAUDE.md (engineering process, EP/EKS rules, session logs) | No. I kept only the read-only stance my role requires. I wrote no plan, session log or CONTEXT file, because I am read-only. |
| git status snapshot (branch election-flow-updated, modified and untracked files) | No |
| Recent commit subjects, including "GE frozen-copy check … written before the copy: 2/9", "consolidation S0724-S0754 review copy and qualifier Part A", and access-record entries | Not used. The "2/9" count was visible to me. It played no part in any judgement. |
| System reminders (commit attribution) and MCP server instructions (artifacts, docs, data) | No |
| The dispatch message (copy root, lane root, scratch directory, the Part A tool limit for Ch. 10, access rules) | Yes, throughout |

**Assessment (3 lines).** Within their stated S0 scope, §10.4 and §10.5 are sound in substance. Their derivations run from Ch. 9's settled results (D, CE*, K1–K7, L1–L11, G1–G6, the T10 decisions), through the typed dependency definition, to the map and the promises. I found no circular part. The isolated parts are the unrecorded inputs (R12) and the two translation boundaries, and the sections state both as open. The largest risk is **stale restatement**: §10.5.3 and §10.5.5 still carry conditions that §10.4.4 removed (high, B-03), the traceability table states concept statuses the register has since changed (carry item 8 holds as stale), and several copies (index, summary, theory map) drop or invert qualifiers.

**Findings**
| ID | § | Finding | Sev. | Found under | Class | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|---|---|
| B-01 | 10.05 L306, L311 | "CON-0261: PROVISIONAL" is stale. The register says VALIDATED (S0503–S0527, "within one designation"; confirmed at S0685–S0723 by one reviewer). §9.17 L87 tags it `[CON-0261 · validated]`; §10.1 L54 and L67 and §10.2 L84 tag it validated. L311's PROVISIONAL fits only the across-change part, which §9.17 L95 calls "a sketch, not a proof". | normal. Why high could fit: a wrong concept status. Why I chose normal: the home (the register) is right, this line is a copy, and settling it changes no status. | carry item 8; concepts | dropped qualifier (wrong status word) | register CON-0261 `reviewed`/`history`; §9.17 L87, L95 | L306: "CON-0261: VALIDATED (within one designation, §9.17 L95)". L311: "CON-0194: PROVISIONAL; CON-0261: VALIDATED within one designation, its across-change part a sketch (§9.17 L95); (c′) a design sketch" | R3 CON-0261: 31 lines. None restates PL-0's or PL-5's status. §8.24 L84 ("VALIDATED at the consolidation S0503–S0527") agrees with the correction. The rest cite CON-0261 without a status: unaffected. | both rows corrected |
| B-02 | 10.05 L325 | "CON-0188 is not yet reviewed after correction" is stale. The register's basis column reads "reviewed after correction (… consolidation S0503–S0527, A-12 (c))"; the concept was also reviewed at S0201–S0225 and at S0685–S0723 (PROVISIONAL). | normal | concepts cited | other (stale record text) | register CON-0188 `basis`, `reviewed` | "CON-0188 is PROVISIONAL, reviewed after correction (register)" | R3 CON-0188: 56 lines. None repeats the claim: unaffected. | line corrected |
| B-03 | 10.05 §10.5.3 L291–297; §10.5.5 L336–338 | Conditions contradict §10.4.4: Del "R4 ◇ gap G1; R17 ◇", A "◇ gap G1" (R7) and M "◇ (N, W)", although R4, R7 and R17 are unconditional and R20 is conditional on N only (§10.4 L57, L60, L70, L73, L133). The W row says O2's must-do is "not stated, because W's kinds and acceptance rule do not exist; carried to the G1 turn", although the kinds were adopted (T9-19) and G8 with them (§10.2 L221; §9.18.5; the same cell's "the acceptance rule as at §9.18"; §10.5 L138). L338 lists R6 among the conditional relationships, although R6 is superseded and counted apart (§10.4 L59, L133). | **high.** It leaves a contradiction between sections, and settling it changes the status of O2's must-do in §10.5. Why normal could fit: the Status-column annotations partly signal the change. | task 1 (settled results; contradictions between sections) | other (stale text) | the lines cited | Del: "R3, R4; R17 (unconditional since G1, §10.4.4)". A: "R7 (unconditional since G1)". M: "◇ N (R20)". W condition: "W's language not yet written; gaps G3, G7 (F13 part), G10 (§10.2.3)". W cell: "O2's acceptance rule with its refusal reasons: G8, adopted with the kinds (Q-A; §9.18.5), not yet published as W's language". L338: delete "R6 (PL-12)" or mark it "superseded, Q-A". | §10.5 has 72 section-only inbound lines. None restates §10.5.3 or §10.5.5. §8.34 L19 (PL-14, R1, R5): unaffected. | rows aligned with §10.4.4 |
| B-04 | 10.04 L86, L114 | "Where CE runs is open (§9.6 L219)" and "the boundary test has not placed CE" miss the settled homes. §9.16 L329: "CE is not placed in the kernel. The kernel holds the contract (… the pinned CE* version …) … runs the owner check, which evaluates CE* for transfers. Evaluation for other questions stays delegable." §9.19.4 L149: B contains "the reference definitions the kernel answers by: CE* for Q1". | normal (the result "not established, not refuted" is unchanged) | task 1 (existing homes) | missed home | §9.16 L329; §9.19.4 L149; §9.13 L327 | "CE*'s definition is in B (§9.19.4) and pinned by the kernel's contract. CE is not placed in the kernel; it is evaluated there only for transfers, and elsewhere evaluation stays delegable (§9.16 L329)." | No inbound line cites §10.4.3's placement sentence. THEORY-MAP L552 does not repeat it. | both lines corrected |
| B-05 | 10.04 L65 (R12 evidence) | "(CON-0173: a common, versioned covers, θ and root across applications)" drops the home's premise. §9.07 L86: "Step 4 is a sketch under that unstated premise"; the register meaning has carried §9.7 step 4's premise since S0685–S0723 A-01. §10.5 L246 keeps the premise (B-06), so the two sections disagree. | normal | concepts; checklist (carried qualifiers) | missed home (home's qualification dropped, outside the closed set) | §9.07 L86; register CON-0173 | "(CON-0173, PROVISIONAL: under §9.7 step 4's premise, a sketch: a common, versioned definition, covers, root and policy values; not shown for the identity link, §9.07 L86)" | R3 CON-0173: 19 lines. §10.2 L88 (tag), §9.20 L65 and THEORY-MAP L437 (premise kept): unaffected. | R12 cell corrected |
| B-06 | 10.04 L86 | "R11 is a further case of its first half" drops R11's own condition ("if N's criteria fix the purpose or the version g", L64) and R11's ◇ G11. | normal | Part B; checklist (restatements) | other (a lost "if" condition) | L64 against L86 | "R11 would be a further case of its first half if N's criteria fix Q4's purpose or g (◇ G11; R11)" | none outside §10.4 | line corrected |
| B-07 | 10.04 L98, L102, L118 | The header "(Int; untestable now)" and "Not yet testable" stand beside B-03's Ded (L101), which decides the narrowed law today under both readings: false as a description, unmet as a norm, because R12 meets the normative falsifier. Only the drafted falsifier (unrecorded application state) stays untestable. | normal | Part B | other (status qualifier contradicted within the section) | L99–L102, L118 | L98: "(Int; its drafted falsifier untestable now; decided under both readings by R12, B-03)". L102 and L118 scoped the same way. | TODO T10-11 (L16) and THEORY-MAP L552 repeat "untestable"; align them (see B-15) | header and copies aligned |
| B-08 | 10.05 L243 | "The promise PL-6 to PL-11 holds under (a)" includes PL-8, whose promise is "conditional on R5's construction" (Int, not modelled; L197–198). | normal | Part B | dropped qualifier (conditionally) | L197–198, L243 | "PL-6, PL-7 and PL-9 to PL-11 hold under (a); PL-8 under (a), conditionally on R5's construction (Int, not modelled)" | §8.34 L86 (Q3 "with their conditions (PL-12)"): consistent with the correction. §8.32 L21, §9.18 L58, §9.20 L63: unaffected. | sentence corrected |
| B-09 | 10.05 L235 | PL-12 quotes §9.15 R3 without its header condition "(Ded, from G1, under DB-1 and C1)" and without its scope ("values and marks"). | normal | checklist (restatements: a condition dropped) | other (condition outside the closed set) | §9.15 L94 | add "(Ded, under DB-1 and C1; scope: values and marks, §9.15 R3)" | as B-08 | quotation qualified |
| B-10 | 10.05 L254 | PL-13 equates "the support set" with "the acts the answer rests on" without the Int that L184 gives this reading ("read as the marks' support … (Int, §9.21)"). | normal | Part B | dropped qualifier (Int) | L184 against L254 | "the support set, read as 'the acts the answer rests on' (Int, §9.21)" | none | line corrected |
| B-11 | 10.04 L72 (R19), L39 | S0066 is narrowed to "method knowledge". Its "authoritative knowledge" (L72–83) is architecture, DDD, governance, ADRs, standards, **domain knowledge, project decisions** and methodology. The anchor L92–99 stops short of that passage. The split "product facts P → C (R18), method M → P (R19)" is a reading the source does not make, and it is unlabelled. S0066 places domain knowledge and project decisions with KnowledgeOS, in tension with S0036 L93 ("never owns … any product's concepts"); the tension is not recorded. A reconstruction miss: home misapplied or source narrowed (present but narrowed; what was missed is S0066 L79–80). | normal | task 1 (claims against sources) | home misapplied or source narrowed | S0066 L70–99; S0036 L86, L93 | R19 evidence: "S0066 L70–99 (Int: KnowledgeOS as method, after S0036 L86; S0066 also lists domain knowledge and project decisions, L79–80, which R18 places P → C; the tension with S0036 L93 is open)" | §6.6 C8 L74 cites §10.4.1 on the direction law only: unaffected | row corrected |
| B-12 | 10.05 L50 | "S0028, S0035, S0036 and S0039 are one lineage" is stated with no evidence; the settled form is "not shown independent". Evidence I found is partial: S0028 L108 and S0036 L172 share the "SD-1" diagnosis. A narrow search found no cross-reference in S0035 or S0039, and a search miss is not absence. | normal | checklist (lineage) | overstated lineage | the four files, searched for each other's names and SD-1 | "One estate; not shown independent (S0028 and S0036 share the SD-1 diagnosis); a presumption of shared lineage" | none | line corrected |
| B-13 | 10.04 L154 | "the strongest ACL candidate" is attributed to S0039 PR-4 as well; only S0036 L170 says it. S0039 L150 says "an ACL already exists in function: Capability Mapping", which S0034 L28 contradicts ("no Capability Mapping artifact exists"). That disagreement between sources is not recorded. | normal | checklist (anchors, attribution) | other (attribution) | S0036 L170; S0039 L150; S0034 L28 | "S0036 L170 names it the strongest ACL candidate; S0039 PR-4 says an ACL exists in function, which S0034 L28 denies (no artifact)" | none | line corrected |
| B-14 | 10.00 L11; SUMMARY L39 | The split is misstated. The index lists the record's language as PL-0, PL-3, PL-4 only, while §10.5.2's table also gives the record its parts of PL-1, PL-2 and PL-5 (the summary has them). The index's list after "standing's" includes "record and kind list … form, identity and merge". Both copies place PL-14 inside the split, but the table (L58–65) puts PL-14 in neither language. | normal | Part B (index and summary) | other | §10.5 L56–65 | Index: "record's language (PL-0, PL-3, PL-4 and the record parts of PL-1, PL-2, PL-5); standing's (the rest of PL-1, PL-2, PL-5; PL-6–PL-13); PL-14, the joint display, a stated gap". Summary L39: the same for PL-14. | copies, none inbound | rows corrected |
| B-15 | 10.00 L10; SUMMARY L34; THEORY-MAP L552 | Index and summary give "not established" without "and not refuted" (L117). The index has "refuted by R12" without "today" (L101). The summary also drops "half met by K3 and nearly vacuous" and the normative reading's "S0, for review". The map line says "untestable" (B-07). | normal | Part B | other (scope words) | L101, L117 | add "not established and not refuted" and "today"; summary: add "the falsifier half met and nearly vacuous; the normative reading S0, for review" | copies | copies corrected |
| B-16 | SUMMARY L22 | "G6 is closed under the reading of (v)" drops "conditional on the display wording, PL-14, whose enforcement point is open" (§10.2 L219; TODO T10-06: "conditionally"). | normal | Part B (summary) | dropped qualifier (conditionally) | §10.2 L219 | "G6 is closed under the reading of (v), conditionally on the display wording (PL-14)" | copy | line corrected |
| B-17 | SUMMARY L5; index L13 | "five turns, in the order 1 → 2 → 5 → 3 → 4": those are the mandate's element numbers. The turns are 1–5 in section order (§10.3 L3: "turn 3 of 5 … element 5"). | normal | SEQ | other | 10.01–10.03 L3; §10.4 L3; §10.5 L3 | "five turns, taking the mandate's elements in the order 1, 2, 5, 3, 4" | copies | corrected |
| B-18 | SUMMARY (whole) | Settled changes are missing: §10.1's record-element class (Int, S0: supporting; §10.1 L70–72); §10.4's R0 and R0′ and their unconditional cycle (L52–53, L159); the star withdrawn and the two open translation boundaries (T10-14; §10.4.5). | normal | task 4 | other (settled change missing) | lines cited | add one line each under §10.1 and §10.4 | copy | summary updated |
| B-19 | THEORY-MAP L552–553 | L552 "well-foundedness pending G1" is stale (admitted, S0, for review, T9-19). L553 calls PL-0–PL-5 "standing's published language", against the T10-16 (b) split. L553 says "a joint answer conditional on G1, adopted since", dropping PL-14's second condition (a join the book does not state, L282). These lines are outside SCOPE's listed map lines; I report them because Part B requires checking every map line that restates my sections. | normal | Part B (map lines) | dropped qualifier (conditionally), with other | §10.5 L56–65, L280–282 | align with §10.2 L5, §10.5.2 and PL-14 | copy | map lines corrected |
| B-20 | §10.2 L206, L219 (chapter SEQ) | §10.2 uses §10.5 PL-14 before it is introduced, without marking it. §10.3 marks its forward uses ("used here before it is introduced", L114, L344). | normal | SEQ (chapter) | other | the lines cited | add "(§10.5 PL-14, used here before it is introduced)" | reader A's text | marked |

**Summary (at most 15 lines).**
1. I read §10.4, §10.5, their index rows and 10.SUMMARY in full; I read §10.1–§10.3 and Ch. 9 at the lines the copies cite.
2. Corpus anchors and quotations checked against 13 cited sources hold. Exceptions: S0066 is narrowed (B-11), there are an attribution slip and an unrecorded contradiction (B-13), and the S0033 quotation is truncated but keeps its meaning.
3. Carry item 8: L306 is stale. L311 is stale as written; PROVISIONAL is right only for the across-change part (B-01).
4. CON-0147's role dependent §10.4 L21 holds.
5. One high finding: §10.5.3 and §10.5.5 contradict §10.4.4's re-marking and the adoption of G8 (B-03).
6. Missed homes: CE's placement (§9.16 L329, §9.19.4) (B-04); CON-0173's premise (B-05).
7. Dropped qualifiers: B-06, B-08, B-09, B-10, B-16, B-19, and in the copies B-14 and B-15.
8. The architecture view finds no circular or unsupported derivation. R0 and R0′ form a cycle the section itself states. The direction law's falsifier is "nearly vacuous", and the section says so.
9. SEQ: §10.4 and §10.5 use nothing introduced later in the chapter. Chapter-level: B-17 and B-20.
10. Part A had no Ch. 10 flags (a tool limit); all qualifier findings here come from the hand check.
11. Process independence: this review is independent in process only (frozen copy, no other reports read). It is not independent in judgement from other models of the same family.

**Concepts cited**
| CON | Use correct? | Reason |
|---|---|---|
| CON-0063 | yes | R10, §10.5.3: "a deferred rule cannot bind", shared |
| CON-0072 | yes | R20 |
| CON-0141 | yes, annotated | R20's "owns" is superseded by A-10 (owner S), and the annotation is present |
| CON-0142 | yes | INVALID as stated (L326) |
| CON-0143 | yes | a stipulation with the hidden condition (L226) |
| CON-0147 | yes | VALIDATED; L24 uses its second condition (identifiable dependencies). The partition condition is met only by L86's Int reading. |
| CON-0150 | yes | R5, producer authorisation |
| CON-0168 | yes | provisional, two cases (L111) |
| CON-0173 | no at 10.04 L65 (B-05); yes at 10.05 L246 (B-06 note) | premise dropped / kept |
| CON-0188 | status yes; L325 no (B-02) | |
| CON-0191 | yes | VALIDATED |
| CON-0193, CON-0194 | yes | PROVISIONAL |
| CON-0221 | yes | its status form grounds the class's U (§9.18 L95) |
| CON-0243 | yes | K1's outside commitment |
| CON-0261 | L73 and L162 yes; L306 and L311 no (B-01) | |
| CON-0264 | yes | no status asserted |

**Role dependent and carry item 8**
| CON or line | Holds / stale | Reason |
|---|---|---|
| CON-0147 → §10.4 L21 | holds | L21–24 define dependency and type because CON-0147 requires identifiable dependencies; L24 cites it explicitly. The role column might better name L21–24. |
| 10.05 L306 | stale | register VALIDATED; §9.17 L87 |
| 10.05 L311 | stale as stated | VALIDATED within one designation; PROVISIONAL fits only the across-change part (§9.17 L95) |

**Coverage (pointers and TODO rows)**
| Pointer or TODO row | Status | Home |
|---|---|---|
| T10-03 | open | §10.1.1 |
| T10-05, T10-10, T10-16 | resolved | §10.3.6, §10.3.7 |
| T10-11 | open; "untestable" tension (B-07) | §10.4.3 |
| T10-12 | open (scoped); law 18 a decided step | §10.4.3 |
| T10-14 | open. Its "what would decide" names turn 5, which settled without deciding it (§10.4.5 L157): the criterion is stale. | §10.4.5 |
| T10-15 | open | §10.5.5 |
| T10-19 | closed; qualification carried at §10.4 L3, L18 | §10.3.0 |
| T10-21 | (1), (2), (4) resolved; (5) open | §10.5 PL-6, PL-2 |
| T9-07, T9-11, T9-14, T9-18, T9-21 | open, as cited | Ch. 9 TODO |
| T9-12 (c), T9-16 (b), T9-17 (b), T9-19 | resolved, as cited | Ch. 9 TODO |
| T9-22 | closed (Question O (c)), as "settled v2" says | Ch. 9 TODO L32 |
| §9.6 L219, §10.4 L86 and L114 | stale against §9.16 L329 and §9.19.4 | B-04 |
| §9.17 L166 limits (i) and (ii), L178 limit (i) | resolve as cited | §9.17 |
| §9.13 L34, L39, L46–48, L52, L59–62, L98, L166, L265, L327, L338, L342 | resolve as cited | §9.13 |
| §9.15 L63, L70, R3 (L94), G4 | resolve as cited; R3's condition dropped (B-09) | §9.15 |
| §9.16 L79, L80, L93, L183, L228, L265, L319; §9.20 L63; §9.10 L29–31, L53, L72; §9.18 L95, L107, L130; §9.07 L86; §9.11 L64, L96; §6.6 C8; §1.14.4 L367 | resolve as cited | as named |
| Not checked by hand | the remaining roughly 300 § pointers, which mechanical_checks resolves (360 resolved, 0 unresolved) | — |

**Summary statements (10.SUMMARY)**
| Line | Restates / adds / drops |
|---|---|
| L5 | wrong term, "turns" for elements (B-17) |
| L8–L14 | restate (§10.1 L12–13, L76–87). The record-element class is missing (B-18). |
| L17–L21, L23 | restate (§10.2 L5, L8, L115) |
| L22 | drops "conditionally" for G6 (B-16) |
| L26–L30 | restate (§10.3 L58, L63, L105, L158, L177, L327) |
| L33 | restates (§10.4.4) |
| L34 | drops "not refuted", "half met and nearly vacuous" and "S0, for review" (B-15) |
| L35–L36 | restate |
| L39 | PL-14 placed inside the split (B-14) |
| L40–L41 | restate |
| L44–L48 | restate the TODO |
| L3 role note | consistent. L41 (names) is arguably notation, but core under the tie rule, because PL-6's display depends on it: not a finding. |

**Part B (hand check, written before Part A was opened: scratch file sha256 7271b2c0…ba23d).** How I identified the claims: Ch. 10 has no "**Cn." headers, so I took every bold lead-in, table row or item whose heading or body carries a status label (Src, Ded, Int, Hyp) or a qualifier of the set (only, conditional(ly), not adopted, not shown, in part, in form, in direction, on condition). I found them with a grep over 10.04 and 10.05 and then read each one.

| Claim | Body sentence (quoted) | In / out |
|---|---|---|
| §10.4.3 "Its meaning (Int)" | "The knowledge system is read as the kernel" | in |
| §10.4.3 "Is the falsifier met? (Ded …)" | "Its first half is met by K3." / "Its second half is open." / "The law is close to true by construction" | in |
| §10.4.3 "A narrowed law … (Int; untestable now)" | "read as a description, the narrowed law is false today" | out (B-07) |
| §10.4.3 law 18 "only if" | "It bears on the law only if held acts enter D" | in (also L119, T10-12) |
| §10.4.0 "as labels for a stated relation only" | R7: "a parallel here, not a reason" | in |
| §10.4.5 (b) "neither is adopted" | "(b) is the option the book's own mechanism supports; neither is adopted" | in |
| §10.4.2 R11 "(if …)" | L86: "R11 is a further case of its first half" | out (B-06) |
| §10.5.1 and §10.5.6 S0039 test (Int) | "Result (Int): … not evidenced" | in |
| PL-6 Naming (Int) | "read as current authority (Int, §9.10 L31)" | in (also L34, L332–334) |
| PL-6 "not shown minimal" | PL-13: "Minimality of refusal reasons" not promised | in |
| PL-6 support (Int) | L254: "the support set ('the acts the answer rests on')" | out (B-10) |
| PL-8 (Int, not modelled; conditional) | L243: "The promise PL-6 to PL-11 holds under (a)" | out (B-08) |
| PL-2 "Not adopted" | "a reason for each guard refusal is not promised" | in |
| PL-11 "Holds: at a given cut" | "Meaning: two calls … get the same answer" (the condition follows in the item) | in |
| PL-14 "conditional" | L285 "◇ gap G1, G3"; L339 | in. The map line L553 is out (B-19). |
| PL-12 CON-0173 "needed" | B-06 note | in (with the note) |

Restatement lines checked by hand: 10.00 L10, L11; 10.SUMMARY L3–L48 (all); THEORY-MAP L552, L553 (also L425, L454 for §6.6 and CON-0147); 10.05 L34, L243, L254, L255, L264, L285, L306–L326, L332–L342, L346, L360, L364–L376; 10.04 L6, L117–L121, L133, L163–L169; TODO T10-11, T10-12, T10-14.

**Qualifier check (Part A)**
| Flag | Disposition | Reason |
|---|---|---|
| none in 10.04, 10.05, the 10.00 rows or 10.SUMMARY | — | The tool parsed only §8.195–§8.198. This is a tool limit, not a clean result. |

None of my hand-found drops was flagged by the tool (0 of 11).

**Checklist (REVIEWER-NOTE item 11)**
| Claim | Item | Evidence |
|---|---|---|
| §10.4.3 L86, L114 | existing homes | B-04 |
| R12 L65 | existing homes, carried qualifiers | B-05 |
| §10.4.3 B-03 | derivations | Ded valid on its premises (K3 via §9.15 L63; §9.13 L327). Its premise that CE*'s answers are kernel answers rests on §9.19.4, which is not cited (B-04). |
| R19 | source's grade, narrowing | B-11 |
| §10.5.1 L50 | lineage | B-12. §10.4 L44 holds: S0178 L17 and L56 consolidate S0149 and S0162. S0178 is named but not cited in §10.4 (observation). |
| PL-12 | restatements | B-08, B-09 |
| "Kernel preserves; regimes reason" | carried qualifiers (carry item 14) | not cited in 10.04 or 10.05 (grep) |
| E10, CON-0080, Lord/Ω, ideal state | homonyms, ideal state | not used in my sections |
| "unresolved" against E6 (a); U against "not attested" | evidence classes | PL-6 and L33 keep "not attested" (evidence class) apart from Q1's F and from the kernel's acceptance: correct |
| §10.4.6, §10.5.7 | "What does not hold" | each entry follows from its claim; none is stronger |
| Adviser, analogy and standing | standing | S0196 and S1040 are "parallel", "benchmark" or "not used as a reason"; §10.4.5's ACL bearing "by analogy, Int": correct |
| Anchors and quotations | anchors | All hand-checked quotations match, except: S0033 L197 "EMPTY — ZERO-INDEPENDENT" joins two segments (meaning kept); S0069 "L21, L62" has its words at L62; B-13. |

**R2 (`--scope 10.04,10.05`)**
| Word | Judgement |
|---|---|
| AC-1 (tier A; with --no-corpus, tier A is not evidence of absence) | S0196's row label, given with its row in the §10.4.1 source table: a source code explained in context. Not a finding. |
| SB-1 (information) | S0196's label; first used at §8.09 |
| falsifier | defined in place (L90); a method term |
| promise | promise (b), §10.1.3 |
| upstream | defined at L23 |
| appender | defined at L31 |
| headline | §9.13 L166's term |
| whole-entry | §9.21's form |
| sketche(s) | "design sketch" (F22 form, §5) |
| mandate | named at L3 |
| settlement | record term |
| separation-of-dutie(s) | ordinary term, used once; a gloss would help. Not a finding. |
| altering, preventable, alteration, receiving, transport, unended, overbroad, submit, unmodelled, publishe(d), redefined, learn, unaltered, dangling, joining, format, overstated, unassigned, entering, rely, around, nearly, handled, hypothetical, traced, successor, surviving, omission, numbered, bearing, anywhere, wait, relie(s), duty, warning, frozen, people, copie(s), anything, impossible, themselve(s), perform, edge, compute, otherwise, together, strongest, holding, exclude, placed, admit, share, take, said, beyond, above, leave, changed, rest, still, keep, agree | ordinary English in context; no definition needed |

**R3 (one target per argument)**
The tool refuses "PL-n" and "R-n" targets, so I ran §10.4, §10.5, CON-0261, CON-0173 and CON-0188. Each correction's inbound lines and their dispositions are in the findings table. One observation: §9.20 L65 cites "§10.5 L245–247", but the passage is now at L246–247 (L245 reads "Also:").

**Coverage of sections**
| Section | Read in full / not |
|---|---|
| 10.04, 10.05, 10.00 (13 lines), 10.SUMMARY (48), Ch. 10 TODO (26) | in full |
| 10.01, 10.02, 10.03 | at the lines cited by the summary and the SEQ check only |
| Ch. 9 sections | at the cited lines only |
| Not done | Not every one of the roughly 360 § pointers was hand-checked (the tool resolves them all). The role-tag absence in Ch. 10 items was not judged: the criteria (proposal §5(b)) recommend tagging at the next rotation, and I could not see which ruling applied. |

**Out-of-scope observations (one line each)**
- TODO T10-14's decision criterion names turn 5, which is past (reader A's file).
- §9.20 L65's pointer to §10.5 L245–247 has shifted by one line.
- REVIEWER-NOTE and SCOPE list THEORY-MAP L369–372 and L556 as the map lines in scope, but Part B reaches L552–553 for my sections (B-19). I report this difference and do not resolve it.

**Files opened** (all by full path; on the copy unless named otherwise)
- Commission folder: COMMISSION-B.md, REVIEWER-NOTE.md, SCOPE.md, QUALIFIER-PART-A.txt (opened after Part B was written).
- 03-methodology/REVIEWER-INSTRUCTIONS.md; 03-methodology/RULEBOOK-v1.7.md (L1–191 read, plus a grep).
- review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md.
- BOOK-UNDER-REVIEW/06-theory/manuscript/: chapter_10/10.00-index.md, 10.04-context-map.md, 10.05-published-language.md, TODO.md (all in full); 10.01-subdomains.md, 10.02-bounded-contexts.md, 10.03-ownership-of-invariants.md (lines, greps); SUMMARIES/10.SUMMARY.md; chapter_09/09.00-index.md, 09.06, 09.07, 09.10, 09.11, 09.13, 09.15, 09.16, 09.17, 09.18, 09.19, 09.20 and TODO.md (lines, greps); chapter_06/06.00-index.md and 06.06-agent-harnesses-linked-not-copied.md (grep); chapter_01/01.00-index.md (grep) and 01.14-state-is-not-authority-roles.md (L359–367).
- BOOK-UNDER-REVIEW/06-theory/CONCEPT-REGISTER.tsv (rows) and THEORY-MAP.md (grep, L552–553).
- Allowed list: knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv (grep).
- Corpus, by its allowed-list path: S0033, S0066, S0069, S0162, S0196, S0036, S0039, S0028, S0035, S0034, S0062. S1040, S0633 and S0178 come after S0754 in reading order; I opened them only to check the citations my sections make (SCOPE §2.4).

**Deviations and disclosures**
- One read used a guessed path, chapter_01/01.14-what-the-system-guarantees.md, which does not exist; nothing matched. I then took the real name from the index.
- My first R1 command began with `cd` to the lane root by absolute path; every path in it was absolute.
- Some commands assigned shell variables (F=/dev/null, B=…, F9=…) and ran one empty `for T` loop. No opened or searched path was built from any of them.
- I opened nothing in 00-access/, never opened 02-FILES.jsonl, opened no working-book files, ran no git command, used no glob or recursive search, and made no edits in the repository.

**Commands run**
- register_home_check.py --root <copy> → r1.txt
- undefined_terms.py --root <copy> --help; then --no-corpus --scope 10.04,10.05 → r2.txt
- mechanical_checks.py --root <copy> --files 10.04 10.05 → mech.txt
- corpus_quote_check.py 10.04 10.05 → quote.txt
- inbound_citations.py --root <copy> --help; one run with PL and R targets (refused, exit 2) → r3a.txt; one run with "§10.5" "§10.4" CON-0261 CON-0173 CON-0188 → r3b.txt
- wc -l, awk 'NR==…', grep -n and grep -c on the named files above
- mkdir -p for the scratch directory; one heredoc writing partB-before-partA.txt to scratch, then sha256sum on it
- sed -n on scratch output only

Scratch outputs, all under /tmp/claude-1891886374/s/898727496504/scratchpad/reader-B/: r1.txt, r2.txt, mech.txt, quote.txt, r3a.txt, r3b.txt, reg.txt, partB-before-partA.txt.
