CONSOLIDATION S0503–S0527: REPORT C

**Starting-context disclosure (D-T1).** I was given the user's global CLAUDE.md (Anthropic SDK notes), the repository's CLAUDE.md and .claude/CLAUDE.md (PublicDigit product and process rules), a git status snapshot (branch election-flow-updated, many modified or untracked files including lane files such as `tmp/corpus-reading/START-TIMES.tsv`), five recent commit subjects (S-6e; KnowledgeOS extraction-efficiency documents), the reviewer agent's system prompt, and a dispatch message naming my commission, the copy, the repository root and my scratch directory. **I used only:** the agent prompt's read-only and reporting rules, and the dispatch paths. The project rules did not shape any verdict. I opened no file because of git status, ran no git command, and took nothing from the commit subjects.

## Summary (15 lines)
1. **Critical (C-01).** §9.23 still says "AoT, origin and the guard set independent" and gives the basis {AoT, origin, guard set}. Its only witness for origin, M-forge, breaks AoT under reading (b), which the Principal decided on 2026-11-28 (§9.23 L70–71). So origin's independence is not shown under the reading in force, and the basis and the "answered in part" outcome rest on the rejected reading 1.
2. **High (C-02).** §9.18 L151 ("The rule is **W's**") went stale with U2, and nothing in §9.18 marks it. It was flagged at C99 (§8.92 L52) and still misled the C148 settlement. §8.52 L58 and 08.00 L68 still say "g1 not placed".
3. **High (C-03).** The §9.18.7 test asks whether an operation changes "any area's answers". Removal changes marks, which are part of Q1's output (§9.13 L137), and may change Q5's regions (§9.16 L84). For W's class it is not modelled (T9-13). "Removal changes no value" is shown for CE*'s values only. T9-25 is still open.
4. **High (C-04), carry item 9.** The copy does not record the Principal's D-5 of 2026-11-29. §9.20 L48 and §9.22 L116, L161 and L164 still carry C-15 "for the next consolidation", which is this one. Index L32 and TODO L13 still say "not yet checked", although §9.22 L161 records the check (C-04).
5. **Normal.** Line pointers drifted when the C-04 note added two lines, and the change was carried through only in part (09.99 L120). Several "book defect" notes were repaired long ago but still read as open. U5 and R3a leave stale wording in §9.19. The DC-n lists and the K-labels are used in several senses. TODO status cells are wrong in places. The summary has five errors.
6. **Checks.** Mechanical checks on §9.18–§9.23: 742 references resolved, 0 unresolved, 0 duplicates. R1: 0 flags. Quotation check: 1 found, 0 not found. I checked seven corpus sources at source, and every quotation I checked matches. Proof tables T1–T10 and law 1 were re-checked and hold, with two premises not needed (appendix).
7. **Concepts.** None is homed in §9.18–§9.23. I propose homing seven: g1, the W kinds with G8 and D_S/D_W, fault containment, T1–T10, Th1–Th4, A_T's basis, and law 1 in answer form.
8. **Process independence.** My verdicts are independent of the other reviewers' work only as a process: I did not see their reports. I share the copy, the tools and the model family with them.

## Findings

| ID | Section | Finding | Sev. | Evidence | Correction | R3 lines (disposition) | Resolved when |
|---|---|---|---|---|---|---|---|
| C-01 | §9.23.3 T2 row (L46), §9.23.4 (L59–62), title L1, L14; index L33 | Origin is reported independent, witnessed by M-forge, and the basis is {AoT, origin, guard set}. Under the decided reading (b), M-forge breaks AoT (L70: "Reviewer B ran … a reading-2 AoT: M-forge breaks it"), and origin's record half for acts follows from AoT (L71). Origin's standing half "does not hold as stated over 𝒮 = R" (L72). What origin adds beyond AoT "is not established" (L71). This is a missing premise under F4: the book states that the premise (reading 1) is not in force, and the basis and RESEARCH-PURPOSE's "answered in part" depend on it. M-double (L45) also stops witnessing AoT under (b). | critical | §9.23 L45–46, L59–62, L70–72, L93 | Restate the result: **under (b), AoT and the guard set are shown independent. Origin's record half for acts is derived from AoT, and whether any remaining content of origin is independent is not shown.** Give the basis as {AoT, guard set} plus origin's residue (unidentified), or state it as holding on reading 1 only. Add a note at L45 on M-double. | 09.23 L1, L14, L46, L59, L60, L62 (restate); 09.00 L33 (restate); 09.22 L58 note (restate); TODO L13 turn-3 note (restate); THEORY-MAP L506 (restate); RESEARCH-PURPOSE L46 ("answered in part": still true; cite the restated §9.23.4); 08.139 L52 (a different sense, "logical independence": still true) | §9.23.3, §9.23.4 and every inbound line agree with reading (b), or a model is shown in which AoT(b) and the guard set hold and origin fails in some content |
| C-02 | §9.18.5 (iii) L151; §9.18.8 L273 "Enforced by —" | L151 still answers "Kernel or application?" with "The rule is W's (version g)". Since U2, g1 is placed in the kernel as Q4's reference (L273). "W's" still holds as the rule's owner (L273's Owner column), so the line is stale only as a placement answer. L273's "Enforced by: —" is also stale: the kernel computes g1 (10.03 L115). | high | §8.92 L52 (W-12, flagged at C99); §8.142 L82 ("this settlement first read L151 as current") | L151: "Owner: W (version g). **Placed in the kernel as Q4's reference since U2 (2026-11-01, §9.19.9; §9.18.8 L273).**" L273 Enforced by: "the kernel (U2)". | See the L151 table below |
| C-03 | §9.18.7 L248, L253, L258–261; TODO T9-25 | The test is whether an operation changes "any area's answers", but the argument uses values. Removal adds the mark "rests on removed content", and marks are part of the answer (§9.13 L137). §9.16 L84: a tombstoned exception "can change regions" (Q5). Removals of evidence entries are not modelled (T9-13, §9.18 L298). So "Removal changes no value either. The book already states it" holds for CE*'s values only. L261's "the question does not return to the Principal" rests on that over-generalisation. | high | §9.16 L79, L84, R5 (L346–350); §9.13 L137; T9-13 | Reword the test as "changes any value (what counts)", with marks named as record annotations. Scope L253 and L258 to CE*'s values (§9.16 R5). State W's class after removal as not shown (T9-13) and Q5's regions as open (§9.16 L84). If the Professor keeps "answers", the classification goes back to the Principal. | 08.117 L112, 10.03 L338 ("no value": add "CE*'s"); 10.03 L261, L300, L330–336, 10.04 L52–53, 10.05 L78, 09.00 L28, THEORY-MAP L491, 08.88–08.92 citations (follow: true under the scoped test); TODO L35 (T9-25: correct L250 to L253) | §9.18.7 scoped, or regions and W's class shown unchanged |
| C-04 | §9.20 L48; §9.22 L116, L161, L164; index L32; TODO L13 | (a) D-5 (2026-11-29) is not recorded anywhere in the copy. I searched for "D-5", "2026-11-29" and "general exception": the only "D-5" hits are unrelated, and the 2026-11-29 lines in Ch. 9 are change-log rows. C-15 is still marked "for the next consolidation". (b) Index L32 and TODO L13 say "not yet checked", while §9.22 L161 says the check was done at S0453–S0477 (C-04). Inside L161 the older S0428–S0452 note ("still to do") follows the C-04 sentence. (c) L161 counts "the item's kind (open)" as lacking an outcome, although D-05 counts "recorded as open" as an outcome. | high | 09.99 L111, L119; concordance V06–V09 | Record D-5's text (from the record) at §9.20 L48 and §9.22 L116 and L161, and close C-15 as decided. Mark the "still to do" note as superseded by C-04. Correct index L32 and TODO L13. Reword (c), or state why the item's kind is not "recorded as open". I did not re-decide the kind of I2. | THEORY-MAP L505, RESEARCH-PURPOSE L46 (stale: same correction); 08.136 L5/L64, 08.137 L5, 08.138 L20, 08.139 L21, 08.140 L19, 08.142 L13/L18/L85, 08.143 L15/L74 (they call I2 open or unsettled: check against D-5) | D-5 recorded at each line |
| C-05 | §9.21 L24, L98–100, L134–135; §9.22 L96, L185, L66; §9.19 L84, L403; TODO L35 | Stale line pointers: §9.20.5 L107–110 should be L109–112, L106 should be L108, L104 should be L106 (M6). §9.20.8 L156 should be L158. RESEARCH-PURPOSE L47 should be L46 (L47 is "stable"). BOOK-OUTLINE L179 should be L181 (L179 is now §9.14's row). T9-25's L250 should be L253. The +2 shift was applied only in part (09.99 L120). | normal | the cited lines as read | Re-anchor, or annotate each pointer | P05, P06, P11, P12 lists: re-anchor only | Pointers resolve to the stated content |
| C-06 | §9.20 L38; §9.19 L167 R3 note; §9.20 L76 | Defects still called open were repaired long ago: §9.19 L167 now lists the core correctly (D-03), and §9.10 L60 was repaired (B-F1, "Repaired at the consolidation S0353–S0377"). | normal | §9.10 L60, L160–162; §9.19 L167 | R3 notes: "repaired at S0353–S0377 (D-03 / B-F1)" | 09.99 L97, L100 (history: stays) | Notes placed |
| C-07 | §9.19 L56, L75, L61, L80, L105, L136 | L56 quotes §9.16 L81 as "open; classified", but that line now reads "classified; prevent or detect decided per law". The residue "law 31 open" is stale. Enabledness is still called "open", although U5 (a) decided EF and §9.19.9 says §9.5 C5's residue "is closed at EF". | normal | §9.16 L81, L184; §9.19 L394 | R3 notes at L56, L61, L75, L80, L105; re-class §9.5 C5 or state why it stays "in part" | BOOK-OUTLINE L181 (stale, the same residues: out of scope) | Notes placed |
| C-08 | §9.20 L15, L113; §9.21 L17–18 | The plain-language items still call minimality undecided after Question O (c). The conclusion at §9.20 L113 lists "act times of roots and grants … status of grants and roots" as undrawn, against the corrections at L106 and L108 (§9.21.4). Non-minimality itself still holds, through root act times and the recorder. | normal | §9.21.4 rows 1–2 | Add notes; narrow L113's list | 08.131 L64, L114, L169; 08.132 L45, L70; 08.142 L51, L79 (stand: they cite the decided form) | Notes placed |
| C-09 | §9.21 L58, L69, L141; §9.22 L31–35, L136, L175; §9.18 L164, L254 | Terms with several meanings or none in the book. "DC-n": §9.20 L5 defines DC-1–DC-7 of the T9-02 turn, while §9.21 and §9.22 use their own turns' DC lists, which the book never defines ("DC-4 met", "DC-5 met"). "K5" in §9.22 is both a criterion (L35) and §9.7's K5 (row 21, L136); §9.15's K5 is used too (§9.23 L76). "R5" appears unqualified (it is §10.4 R5). "store-known" (L237, L298) is never defined. | normal | 09.00 L38–42 does not list these | Gloss each turn's DC list or qualify it as "DC-n (turn T9-22)"; rename the §9.22 criteria (KC1–KC5); qualify "§10.4 R5"; add all of these to index L38–42 | — | Index list extended |
| C-10 | §9.18 L24 | "Today the record holds only acts of authority" is stale since T9-19. | normal | §9.18 L26 | "Before T9-19 …" | 08.36 L57 (a different object: stays) | — |
| C-11 | TODO T9-22, T9-03; §9.21.5; §9.23.6 | The T9-22 Status cell says "Open" for a closed row ("Resolved" is the status value). The T9-03 row has an 11th cell. No row exists for Question G, for the enforcement question of item 3, or for C-15. | normal | TODO L7, L13, L32 | Fix the cells; add rows | — | — |
| C-12 | SUMMARIES/09.SUMMARY.md L19, L29, L33, L34, L40 | See task 6 below. | normal | — | — | — | — |

## Concept verdicts (none homed in §9.18–§9.23; proposed homings, no INVALID rows)

| Proposed concept | Verdict | Reason | Role (W8) |
|---|---|---|---|
| g1, the evidential class rule (§9.18.5) | VALIDATED (as a decided definition, within its scope) | Its boundary cases are checked. "Shown only if forced" follows from Kleene soundness. The U-row over-approximation is stated (D-01). The rule is decided (T9-17 (b), Q-B, U2). | core |
| W's kinds evid/ewdr/erst, G8, D_S/D_W (§9.18.4–§9.18.6) | PROVISIONAL | Adopted at S0. G8 is supported by the model only. erst is not shown necessary. T9-13 and T9-14 are open. | core |
| Fault containment under (c1)–(c5) (§9.18.6) | PROVISIONAL | Result 1's equality is "empirical" on a sample, result 5 holds by construction, and (c3) rests on an Int reading. | core |
| T1–T10, minimal kernel well posed (§9.19.6) | VALIDATED (only for toy pools; nothing about KnowledgeOS's pool) | Proof tables re-checked. T3 is restated (D-07). T9 (ii) holds without the hypotheses. | core |
| Th1–Th4, the record as state (§9.20.4) | VALIDATED (within scope; Th1 is definitional) | Ded steps checked against §9.10, §9.13 and §9.16. | core |
| A_T's basis and independence (§9.23.3–§9.23.4) | PROVISIONAL as a whole. Its part "origin is independent, witnessed by M-forge" is **INVALID**: a demonstrated defect under (b), not merely missing support. | C-01 | core |
| Law 1 in answer form (§9.22.4) | VALIDATED | The stage-induction table holds. The universal form is refuted with a witness. | core |

## Coverage (pointers and TODO rows owned by §9.18–§9.23)

| Item | Status | Home |
|---|---|---|
| T9-12, T9-16, T9-17, T9-19, T9-20 | resolved; consistent with §9.18 | §9.18.10 |
| T9-13, T9-14, T9-15, T9-21, T9-23, T9-24 | still open; consistent | §9.18, §9.19, §9.20 |
| T9-22 | resolved (Question O (c)); its Status cell is wrong | §9.21.5 |
| T9-25 | still open; I propose a correction (C-03) | §9.18.7 |
| T9-03 D-05 note | stale ("not yet checked"; D-5) | C-04 |
| Ch. 10 pointers: §10.1 L82, §10.4 R0′ L53, §10.5 PL-12 and PL-14 (L235, L245–247, L275), §10.2.3 | resolve | — |
| Ch. 9 pointers into §9.1, §9.8, §9.10, §9.11, §9.13 and §9.16 (about 60 checked) | resolve, except those listed in C-05 and C-06 | — |
| BOOK-OUTLINE L179 / L44; RESEARCH-PURPOSE L47 | L179 and L47 stale; L44 correct | C-05 |
| Question G; enforcement question of item 3; C-15 | open, with no TODO row | C-11 |

**Sections read in full:** §9.18, §9.19, §9.20, §9.21, §9.22, §9.23, 09.00-index, TODO.md and 09.SUMMARY.md. Read in part: 09.99 (L100–120) and the cited lines of §9.1, §9.8, §9.10, §9.11, §9.13, §9.15, §9.16, Ch. 8 and Ch. 10.

## Uses of §9.18 L151 and its content (task 5)
**Search terms** (concordance tool on the copy, 277 files): `L151\b`; `W.s\*?\*? \(version g\)`; `version g`; `not placed`; `g1 … W's`; `W's … g1 / class rule / g0`; `class rule … (W | application | placed | kernel)`; `g1 … (application | placed | placement | relocation)`; `(placement | placed | relocat) … (g1 | class rule)`; `Q4.s reference`; `9.18 … L(151|273)`; `placement … open`; `W's (rule | class | display)`; `SD1-01`; `kernel or application … g1`; `evidence area's display`.

| file:line | Words | Disposition | Correction |
|---|---|---|---|
| 09.18:151 | "The rule is **W's** (version g)" | stale as a placement answer; still true as the owner | C-02 |
| 09.18:273 | "placed in the kernel … *Before:* not placed"; "Enforced by —" | true; the Enforced-by cell is stale | "the kernel (U2)" |
| 09.18:210 | "g1 … is W's rule" | a different sense (owner); stays true | — |
| 09.19:114 | g1 "not placed" (§9.18 L273) | stays (annotated as stale) | — |
| 09.19:396 | U2 options | history; stays | — |
| 08.92:3, 08.92:52; 08.00:108; THEORY-MAP:267 | "§9.18.5 L151 stale since U2" | stay true | after the fix, add "fixed at S0503–S0527" |
| 08.142:22, 08.142:82; 08.143:3, 08.143:6, 08.143:14, 08.143:70 | "L151 … predates U2"; g1 placed (U2) | stay true | — |
| **08.52:58** | "g1 is not placed … whose placement is open" | **stale** | R3 note: placed in the kernel since U2; the agreement is with the kernel's class |
| **08.00:68** | "g1 not placed" | **stale** | "g1 placed in the kernel (U2)" |
| 08.52:19, 08.52:111 | "g1 (and its placement, L273)" | neutral; stays | — |
| 10.03:114 | "who applies g1 is not placed" | stays (annotated as stale, A-04) | — |
| 08.90:51; 10.02:115; 10.SUMMARY:22 | relocation possible; placement is U2 | stay true | — |
| 08.00:101; 08.119:71 | a source's placement; a new version g | different senses | — |

**Does L151 itself need a note pointing to L273?** Yes, as in C-02. This defect was carried through two consolidation cycles without a note.

## R2 (§9.18–§9.23, 144 candidates, each judged)
- **Defined in the section or at a cited home, no finding:** behaviour-relevant (K3), evidence-area (W), augmentation, earlier-only, kernel-read, degeneracy, grain, granularity, regrouping, case-split, sequential, snapshot, guarded, observable, unobservable, unversioned, whole-entry, append-or-tombstone, containable, contained, quotient, recency, idempotent, record-level, join, atom, appender, derivable, axiom, universal, maximal, authorised, unauthorised, duty, merged, refute, refutation, exhaust, void, falsifiable, intersection, converse, induction, terminate, empirical, sample.
- **Findings:** store-known (undefined: C-09); bypass (undefined in §9.18 L217; gloss it as "a bypass of the append step"); countermodel (a homonym: §9.19 L203 uses it for an "argument from non-use", whereas the sense in L191 and in logic is an exhibited model; qualify it).
- **Plain English, no finding:** commonly, remainder, exhibited, inventing, formalise, scanned, outline, remember, behave, forget, tried, differing, listing, expect, placing, replacing, taking, coarse, usable, meeting, expose, credited, elimination, overall, clear, recognise, restore, annulling, bring, coincide, prepared, refine, adequate, resume, based, omitted, posed, task, withdraw, combine, unnamed, branche, short, arise, told, toward, keys, addendum, applying, edited, compared, refusing, addressed, separated, wait, instead, worked, judged, confirmed, routed, onto, strongest, heading, smallest, well, draw, quotation, longer, returned, reache, standard, everything, necessity, resolve, cost, derive, placed, replie, asked, something, exclude, take, started, said, maps, until, plain, once, leave, come, changed, rest, still, keep, settlement.

## Task 6: 09.SUMMARY.md (K3)
Accurate restatements: L8–L18, L22–L26, L30–L32 and L38–L39. Errors:
- **L33** "Uniqueness holds iff closed under intersection" contradicts §9.19 L29 (D-07: "only if" holds under H-down and H-mono).
- **L34** drops Th4's qualifier "relative to H2 and D".
- **L29** says "content truth" where §9.15 R3 says "completeness".
- **L19** attaches "restated as CON-0182" to the conditional reduction (CON-0160), but CON-0182 restates the occurrence part of trust (register row; index L19).
- **L40** "T9-22: the chain …" is stale: T9-22 is closed and the chain is complete.

The summary also has no block for §9.21–§9.23 and no role marks (W8 requires them in summaries).

## Task 7: SEQ order of Ch. 9
The chapter follows the order of the theory turns, and forward uses are acknowledged: index L38, §9.18 L130 for Ch. 10's "area", and §9.19 L105 for H-mono. Three uses are not acknowledged:
- §9.19 L29 uses H-down and H-mono before §9.19.6 defines them (plain-language section; a forward note suffices);
- the DC-n and K-labels named in C-09;
- "R5" in §9.18 (Ch. 10's R5).

No use found depends on a result that is stated only later.

## Task 8: carry item 9
§9.20 and §9.22 do **not** state D-5 as recorded: see C-04. (The commission's "§9.20 L47" is presumably L48, the C-15 row.) I did not re-decide it.

## Appendix (lower priority)
- §9.19 T9 (ii) is stated "under T3's hypotheses", although its own proof note says they are not needed. T10's "Assume H-down" is not used. Both are harmless.
- §9.18 L45, L76, L295 and T9-19 still say "decision record addendum to be recorded" for T9-19, Q-A and Q-B. I could not verify this: the record is not on my list.
- §9.18 L190: totality was probed under g0 only, and no TODO row covers the gap.
- §9.20 L167 and L171 (i): these were overtaken by §9.21 and are not annotated.
- Out of scope, one line each: BOOK-OUTLINE L181 carries "law 31 open" and "EF against enabledness" (stale). RESEARCH-PURPOSE L46 and THEORY-MAP L505 carry "not yet checked" (stale, C-04).

**Limits.** I did not open the decision record, so D-5's wording is the commission's. I did not re-run any of the models. R3's section-level output lists 585 and more lines per section; I judged only the lines that cite the corrected content directly, and listed the rest above by group.

**Access deviation (A6).** At the start I ran `ls -la` on the consolidation folder. That showed the file names of COMMISSION-A, B, D–H, INTEGRATION-COMMISSION and the C3-TERMS files. I opened none of them and relied on nothing from the listing. I opened nothing in `00-access/`, ran no git command, and opened no working chapter file.

## Files opened
- **Commission and rules:** COMMISSION-C.md; REVIEWER-NOTE.md; SCOPE.md; 03-methodology/REVIEWER-INSTRUCTIONS.md; 03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md; review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md.
- **Copy, read in full:** chapter_09/09.00-index.md, 09.18 to 09.23, TODO.md; SUMMARIES/09.SUMMARY.md.
- **Copy, read in part:** 09.99-change-log.md (L100–120); the cited lines of 09.01, 09.08, 09.10, 09.11, 09.13, 09.15 (grep), 09.16; chapter_08 08.00, 08.52, 08.90, 08.92, 08.139, 08.142, 08.143; chapter_10 10.00 (grep), 10.01, 10.02 (headings and grep), 10.03, 10.04, 10.05; BOOK-OUTLINE.md (L13, L15, L44, L179, grep for the moved row); RESEARCH-PURPOSE.md (L28–70); THEORY-MAP.md (L134, L136, L156, L267); CONCEPT-REGISTER.tsv (rows CON-0160 and CON-0182, plus a search).
- **Tool sources (headers):** copy tmp/tools/book_search.py, term_concordance.py; lane tmp/tools/inbound_citations.py.
- **Corpus (on the allowed list):** CORPUS-ALLOWED.tsv (grep); S0237 (grep "conflicted"), S0888, S0294, S0887, S0039, S0164 (L2221–2230 and a grep), S0896 (L800–815).

## Commands and searches run
1. `ls -la` of the consolidation folder; `cat` of the commission, note and scope; `wc` on named files.
2. `book_search.py --help` (copy root); `sed` heads of tools.
3. `term_concordance.py` on the copy with my TSVs: terms-l151 (U01–U12), terms-2 (V01–V09), terms-3 (X01–X04), terms-r3 (P01–P13). All outputs are in /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons0503-c
4. `mechanical_checks.py --root <copy> --help`: ran on the whole copy. Then `mechanical_checks.py --root <copy> --files` with the six section files.
5. `register_home_check.py --root <copy>`.
6. `undefined_terms.py --root <copy> --no-corpus --scope 09.18,09.19,09.20,09.21,09.22,09.23`.
7. `corpus_quote_check.py` on the six section files.
8. `inbound_citations.py --root <copy>` for §9.18.5, §9.18.7, §9.18.8, §9.23.3, §9.23.4, §9.19.2, §9.20.2, §9.20.4, §9.20.5, §9.21.4, §9.22.6 (all 0 hits); then for §9.18–§9.23 at section level; then grep and awk filters over the outputs.
9. `sed -n` and `grep` on the named copy files listed above; awk over CONCEPT-REGISTER.tsv; a Python `-I` snippet extracting context from 08.139 L52 and RESEARCH-PURPOSE L46.
10. `grep` and `sed` on the seven named corpus files.

I wrote nothing in the repository.
