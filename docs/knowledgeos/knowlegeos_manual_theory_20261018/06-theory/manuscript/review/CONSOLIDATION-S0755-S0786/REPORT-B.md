CONSOLIDATION S0755–S0786: REPORT B

**Starting context (D-T1).** When I started I had the agent system prompt (independent reviewer, KnowledgeOS manual-theory lane), the user's global CLAUDE.md, the project CLAUDE.md and .claude/CLAUDE.md, a git status snapshot with recent commit subjects, and the dispatch message. I used none of these as evidence, with one exception. The project CLAUDE.md "Model integrity" observation let me recognise where the premise at §1.16.6 L123 comes from (finding B-24). No earlier report of this consolidation and no other reader's output was available to me. My context was compacted partway through the review; the work continued from a written summary of my own notes.

**Scope.** I read the frozen copy BOOK-UNDER-REVIEW, Ch. 1 §1.13–§1.17 (files 01.13–01.17), 01.99-change-log.md and chapter_01/TODO.md, all in full. Lines and citations in other chapters were read only as excerpts (list at the end).

---

## 1. Findings

Severities follow the A6 boundary. Where I chose high, I state the case for normal in the row.

| ID | Section / line | Finding | Severity | Found under | Class | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|---|---|
| B-01 | 1.14.1-8, L257 | "These checks… show it is well-defined" is an overstatement. It contradicts 1.14.1-7 (the operator is sketched, not established), the status box at L210, and §9.7 result 2 ("not yet a function for any setting"). | high (case for normal: the model is history, superseded by §9.13; chosen high because it contradicts a settled result in the same section) | Part B / validity of derivations | other | 01.14 L210, L250–257; 09.07 L58, L83, L131 | "They show a defined answer for each case checked, where the operator is monotone; they do not show that it is well-defined (§9.7 result 2)." | Inbound: change log L54 only; that line is consistent with the correction. | The sentence no longer claims well-definedness. |
| B-02 | §1.17.3 L82–89; §1.17.4 L97 | "No covering grant found" is glossed as E1 ("no such grant exists"), E3 and E4. E2 is omitted. The settled home (§8.194 C2, §8.192 C3) says an empty search is E2, "not known", not E1; E1 applies only to a determined negative. | high (case for normal: the refusal and the verdict do not change; chosen high: the text contradicts a settled result) | Checklist item: evidence classes / existing homes | missed home | 01.17 L82–97; 08.194 C2; 08.192 L46–53; 02.08 E-table L245–286 | Add E2 as the default reading of an examined-but-empty search, citing §8.194 C2. Keep E1 for a determined negative. Leave the refusal conclusions unchanged. | Inbound sites, all unaffected because they use the refusal and not the E-class: §1.13 L36, L106; §1.14 L143, L450; §9.10 L54, L57; §3.4; §3.8; §5.1; §5.4; §8.31; §8.187; §9.5; §9.13 L255; §10.5 L196; THEORY-MAP L34. | §1.17.3 carries E2 together with its home. |
| B-03 | 1.14.5-13, L488 | "Its engineering standards, applied as binding, carry the standing proposed" goes beyond the source. S0015 L66 says the system "governs by" a proposed constitution. The sentence also contradicts L497 of the same section ("applied as binding … is not shown"). | high (case for normal: L497 already carries the correct limit) | Part B | other | S0015 L66; 01.14 L488, L497 | "It governs by a proposed constitution (S0015 L66); whether the standards are applied as binding is not shown." | §1.6 L25 (uses "governs by"; unaffected); §8.11 L63 (reading (a); unaffected); THEORY-MAP L133 F12 (unaffected); §8.145 and §8.147 not read (limit). | L488 matches the source and L497. |
| B-04 | 1.14.5-14, header | The label "Src, S0017" also covers the book's own restriction, "holds at most for freezes of activity". That restriction is built from S0016 L43/L54, S0018 L27, S0019 L102 and S0020 L24, so it is an inference. | high (case for normal: the text below the header shows the derivation) | Label check | dropped qualifier | S0017 L55; S0016 L43, L54; S0018 L27; S0019 L102; S0020 L24 | "(Src, S0017; Int: the restriction, from S0016, S0018, S0019, S0020)" | Change log L51, L53; register CON-0015 row. Both consistent with the corrected label. | The header separates Src from Int. |
| B-05 | §1.17.1 L7 | "these are repetitions within one author family, not replications" states as fact what the home (§2.1) states only as "not shown to be independent … weaker than replication" (Int). The overstated lineage is named. | high (case for normal: the practical consequence is the same) | Checklist: lineage | dropped qualifier (overstated lineage also present) | 02.01 L19–23; 01.17 L7 | "Not shown to be independent (one programme, one day; Int), so they do not count as replications." | None outside §1.17 found. | The qualifier "not shown" is restored. |
| B-06 | §1.16.6 L110 | "not independent in the strong sense of Ch. 2 §2.1" contradicts L108 ("not shown independent") and §2.1 itself ("not shown"). | normal | Lineage | dropped qualifier | 01.16 L108–110; 02.01 L19–23 | "Not shown to be independent (Ch. 2 §2.1)." | None. | As stated in the correction. |
| B-07 | 1.13.1-3, L48 | "Never a copy" (Ch. 0 §0.8 (ii)) is cited without its home's restriction: CON-0139 is INVALID as stated, and the rule holds only as "no second authoritative home" (§6.6). | normal | Existing homes | missed home | 00.08 L18; §6.6 (via register) | Cite the restated form and its status. | §1.14 L280; change log; §8.155. All unaffected because they cite the claim, not the slogan. | The restricted form is cited. |
| B-08 | §1.13.2 heading, L52 | The heading says "an independent check". This contradicts L3, 1.13.2-3 point 1 ("not an independent replication") and 1.13.2-2 ("cannot be independently re-verified"). | normal | Restatement check | other | 01.13 L3, L52, L60–81 | "a second-source check (not independent)" | None. | The heading matches the claims beneath it. |
| B-09 | §1.16.8 title, L145 | "Acceptance requires an attack" states the source rule as universal. The section's own L152–162 says "the test must match the kind of claim" (a proof needs no attack). The homonym "acceptance" (a status in the source versus acceptance by an act) is not marked. | normal | Restatements / homonyms | other | 01.16 L145–162 | "Acceptance of an empirical claim requires an attack matched to the claim" and mark the homonym. | None found. | As stated in the correction. |
| B-10 | §1.16.7 L143 | The bold statement "a global invariant can be HARD only where all writes pass one serialization point" carries its scope (invariants that merging can violate) only inside a provenance marker. THEORY-MAP L42 carries the scope correctly. The marker hides the claim (N-2 kind). | normal | N-2 / Part B | other | 01.16 L143; THEORY-MAP L42 | Move the scope into the bold statement. | THEORY-MAP L42 consistent. Uses in §9.11, §8.19, §9.4 and §9.6 not checked (out of scope). | The scope is in the claim text. |
| B-11 | 1.14.4-10, L384 | CON-0033's DP-2 definition is presented as "the definition in the vocabulary". At this site there is no INVALID status and no citation of CON-0260; only §1.14.7 L522 lists them. | normal | Concepts cited | dropped qualifier (status word) | 01.14 L384, L522; register CON-0033, CON-0260 | Add "(CON-0033, INVALID: norm inside the definition; restated as CON-0260)". | Change log L53; §6.6 L53; register CON-0033 row. All consistent. | The status is present at the site. |
| B-12 | §1.14.7 L519; register CON-0266 book_location | The refutation sits in the Int sub-bullet of the Genesis bullet (L163), not in the "Root-acts bullet" (L161). The history column of register CON-0054 already moved its home to the Genesis bullet. | normal | Concept check | other | 01.14 L161–163, L519; register CON-0054, CON-0266 | Point to the Genesis bullet at L163. | Register CON-0266 row; TODO SEQ-0007; BOOK-OUTLINE L119/L212 (pointer only). | The pointers name the Genesis bullet. |
| B-13 | 1.13.2-3 point 5, L81 | The text reads "the authority record … was not tracked (S0129 L187, in meaning)". S0129 L187 actually says: "The documents survived; the record they register against did not." The source is narrowed to the book's correction. This is a narrowed reconstruction. | normal | Anchors and quotations | home misapplied or source narrowed | S0129 L187; S0128 L48 | Quote the source's words, then give the book's judgement separately (citing S0128). | §8.155 (cites the claim; unaffected). | Source and judgement are separated. |
| B-14 | 1.14.1 L120 (reserved decision 5, "(OQ-24)"); §1.17.5 L131 | OQ-24 is used elsewhere for "whether a rule conflict blocks activation" (L431; §1.17.5 L131, IA L173). The label covers two different questions. The IA source cannot be checked (not on the allowed list). | normal | Homonyms | other | 01.14 L120, L431; 01.17 L131 | Give the second question its own label, or point L120 to the conflict question explicitly. | None outside Ch. 1 found. | One label, one question. |
| B-15 | §1.15 L3, L7 | "17 validated concepts" is stated in the book's own voice, and "The ARB confirms" lacks "relayed (V3)". Compare the careful forms in §1.14 and §1.15 L45. | normal | Standing | dropped qualifier | 01.15 L3, L7, L45 | "17 concepts the source reports as validated"; "the ARB, as relayed (V3), confirms". | None. | As stated in the correction. |
| B-16 | THEORY-MAP L34, L37 (also F22 L141, "ARB ruling, §1.14.3") | L34 says authorized(x) is defined three-valued, without its status: the model is superseded by §9.13, has defects and is only sketched. L37 "Mechanisms record, never grant (ARCH-INV-1)" drops "an ARB ruling relayed (V3); one line". | normal | Part B copies | dropped qualifier | THEORY-MAP L34, L37, L141; 01.14 L210, 1.14.3-2 | Restore the status words and "relayed (V3), one line". | §10.2 L30, L90 (same omission; see out-of-scope list). | The map carries the status. |
| B-17 | §1.14 L141 | Alternative C6 for conflicting decisions, and "Chapter 2 (§2.3) defines conflict precisely only for rules", do not cite the later settled homes: §8.189 C4 (conflict kept for an act; content conflicts resolved at use) and §8.151 C1. | normal | Existing homes | missed home | 08.189 C4; 01.14 L141; 02.03 | Cite §8.189 C4 and §8.151 C1. | None affected. | The homes are cited. |
| B-18 | 1.13.2-3 point 5 | The Ded claim "The theory requires grant records to be at least as immutable as the acts they reference" rests on an unstated weakest-link premise. §1.16.1 L23 restates it as a disjunction. I checked F1: I found no further result resting on the comparative, but the search was not exhaustive. | normal | Derivations | other | 01.13 L81; 01.16 L23 | State the premise, or relabel as Int. | §1.16.1 L23 (consistent with the disjunctive form). | The premise is explicit. |
| B-19 | §1.17.2 table, L47 | Ch. 2 §2.10 is cited as "break I-1 and I-7" without the home's qualification: version control keeps the diff, but the rule's record lacks approver, reason and validity (Int; S0278–S0302 A-F10). | normal | Existing homes | missed home | 02.10 L23–24; 01.17 L47 | Add the qualification. | None. | As stated in the correction. |
| B-20 | §1.16, §1.17 | Theory text at rotation carries revision and process tags, against Rulebook §4: "added R1-13" (§1.16 L11); "revision RC-40/53/20/11/22"; "batch C-1"; "Revised R1-10"; "added after batch-4 review F23"; "CH-01-step1-correction-and-review.md §7" (§1.16 L94); "(This section was revised in correction rounds 1–4…)" (§1.17 L65); "(Corrected: …)" (§1.16 L162); first person "My point" (§1.16 L129), "my analogy" (§1.17 L57), "My first answer" (§1.17 L115); "Lookback B". | normal | Form at rotation | other | the lines named | Move the tags to the change log and remove the first person. | None. | No process tags remain in the theory text. |
| B-21 | §1.14 (SEQ) | These labels are used without a pointer or a definition: F25 (1.14.3-2 L318); "decision brief DB-2" (L322); "M-04, proposed A-1(a)" (1.14.4-4 L353); "A-1 v2 (c), pending" (1.14.5-8 L463). | normal | SEQ | other | the lines named | Add pointers or glosses. | None. | Each label resolves. |
| B-22 | TODO T1-51 header | The header still reads "CON-0012 decision-readiness: INVALID (partly valid)". Only an R3 note records the re-grading to PROVISIONAL. | normal | Coverage | other | TODO T1-51; register CON-0012 | Update the header to PROVISIONAL. | None. | The header matches the register. |
| B-23 | 1.13.1-3 L48 | The label "Classification (Ded)" covers a judgement ("the clearest statement in the sources"), which is Int. | normal | Label check | dropped qualifier | 01.13 L48 | Relabel as Int. | Same lines as B-07. | Relabeled. |
| B-24 | §1.16.6 L123 | The premise "the model-integrity test the project records" has no reference. This is a project rule influencing the theory (K10). I recognised the source from my starting context (an observation in the project CLAUDE.md, one use, not promoted), so I disclose that. | normal | Derivations / evidence | other | 01.16 L123 | Cite the governing record and its status (an observation, not a standard), or mark the premise as Hyp. | None. | The premise is referenced or marked. |

There are no critical findings. The reconstruction miss is B-13. No perspective claims were found that were not already named as such.

## 2. Concept verdicts

| Concept | Register status | My verdict | Evidence | Role tag |
|---|---|---|---|---|
| CON-0012 (decision readiness) | PROVISIONAL | Confirmed PROVISIONAL. There is one instance (S0023) and no governing record; the "77 rulings" sentence was not sampled. The home at §1.17.1 L18 still says what §8.197 C4 and §8.199 C1 take from it ("for authority decisions … DECISION-READINESS"; "evidence graded, options separated, unknowns carried", from S0017 L92), carries the provisional status, and applies "in part". | S0017 L88–92; S0023 L97–108; 08.197; 08.199 | application ✓ |
| CON-0013 | VALIDATED | Confirmed, by resolution mode. Note: decisions with mixed resolution are not addressed. | S0017 L36 | empty; I propose supporting (notation) |
| CON-0014 | VALIDATED | Confirmed; consistent with §1.6. | S0017 L37 | empty; I propose supporting (notation) |
| CON-0015 | INVALID | Confirmed. The restatement at 1.14.5-14 L502 is consistent; the label issue is B-04. | S0017 L55; S0016 L43, L54; S0018 L27; S0020 L24; S0019 L102 | empty; I propose record of the estate |
| CON-0023 | INVALID | Confirmed; consistent at 1.14.4-12 L402. | S0018 L17 | empty; I propose supporting (notation) |
| CON-0054 | PROVISIONAL | Confirmed (n = 1). Reference Architecture §7 not read. | S0024 L36, L155, L159–163; S0025 L115, L120–122, L139, L155, L173 | application ✓ |
| CON-0266 | INVALID | Confirmed; the pointer issue is B-12. | 01.14 L161–163 | empty; I propose supporting (viewpoint) |
| CON-0033 (use at §1.14.4 only) | INVALID; restated as CON-0260 | The use is consistent with CON-0260 at 1.14.4-9 (lifecycle: regenerated). The status is unmarked at 1.14.4-10 (B-11). At §1.14.4 it is not confused with "projection" in the sense of an observation's coordinate projection. | 01.14 L370–390; register CON-0033, CON-0260 | supporting ✓ |

Ch. 1 claims carry no role tags, and "(no sub-type fits)" is never used. Whether rotated chapters must be re-tagged is open point (b) of ROLE-CLASSIFICATION-PROPOSAL.md (L20–47); I make no finding on it.

## 3. Other concepts cited

| Concept | Site | Register | Use |
|---|---|---|---|
| CON-0159 | §1.14 L410 (refuted form) | restated as CON-0181 | correct ✓ |
| CON-0018 | TODO T1-52 | INVALID | correct ✓ |
| CON-0044 | TODO T1-15 | INVALID | correct ✓ |
| CON-0039 | TODO SEQ-0009 | INVALID | correct ✓ |
| CON-0026 | TODO SEQ rows | PROVISIONAL | correct ✓ |
| CON-0058, CON-0059 | TODO SEQ rows | VALIDATED | correct ✓ |
| CON-0260 | 1.14.4-9 | PROVISIONAL | correct ✓ |
| CON-0048, 0067, 0080, 0083, 0091, 0101, 0123 | rows checked where the sections cite them | as registered | no inconsistency found |

## 4. Coverage

**Pointers.** The mechanical check resolved 617 references with 1 unresolved: 01.99:25, "§1.13.1 C1". That is a historical row naming an alternative C1, not a claim ID; it has a reason and is not a finding. There were 0 duplicates. Content spot checks were all consistent:
- Ch. 0: §0.5 (I-2, R), §0.1, §0.6, §0.7;
- Ch. 2: §2.1, §2.3, §2.4, §2.7, §2.8.8, §2.10, §2.11;
- Ch. 9: §9.7 results 2/210; §9.8 results 3 and 6 (H1′, H4, H5); §9.10 Q6 L94/L163; §9.13 L34–42 and L265, with §9.13.5 matching the defects box in §1.14; §9.15 L4; §9.16;
- Ch. 8: §8.06, §8.9, §8.10 and §8.11 (the claims exist).

The exceptions are B-02, B-07, B-17 and B-19 (missed homes).

**TODO rows.**

| State | Rows |
|---|---|
| Decided within the kernel, still open outside it | T1-03, T1-12 (§9.13 L34–35, L42), T1-13 (L40–42), T1-18, T1-20, T1-21 (§9.13 L265) |
| Stale header | T1-51 (B-22) |
| Resolved | T1-35, T1-36; SEQ-0007, SEQ-0008, SEQ-0009, SEQ-0011 |
| Withdrawn | T1-46 evidence row |
| Merged | T1-53 into T1-15 |
| Still open | all other rows; several say "not re-checked since S0100" |

**Change-log rows.**
- L9, "144 grants", does not match §1.13.2-1 (142 grants plus 2 ending records, corrected under A-15). It is a historical row; I suggest a cross-note.
- L14, L17 and L21 are superseded history and marked as such.
- L61, F-B12 "§1.14 L180": no marker at that line. Line numbers have probably drifted, so I could not verify it.
- All other rows are consistent with the sections they name.

**Unhomed entries.** I searched TODO.md for "unhomed" and "development candidate" and found none. The R1 tool reports 254 rows with a section home, 0 flags and 5 untagged homes (information only).

**SEQ order.** The order is sound. The §1.13–§1.17 preamble pointers cover E1–E8, S-3, κ, SC-2, RM-3, "effective" and "hardness". Forward references (§1.14.1 to §9.13, §1.17.3 to §2.8.8) are named. The Ch. 1 index (L51–55) matches the files and their order. The gaps are B-21.

## 5. N-2 lines (three or more consolidation markers; not findings)

| Line | Markers | Obscures its claim? |
|---|---|---|
| 01.13-authority-as-a-recorded-reference.md:81 | 4 | no |
| chapter_01/TODO.md:62 | 3 | no |

(B-10 is a separate case, where a single marker carries the claim's scope.)

## 6. Qualifier check

**Part B, by hand, first.** Every Ch. 1 claim header carries a label, so nearly every claim was in scope.
- Drops or overstatements found: B-01, B-03, B-05, B-06, B-15, B-16; label issues B-04 and B-23.
- Index rows checked against headers: §1.13 L13–22 and §1.14 L15–61 all match. The 1.13.1-2 row omits "the sources point both ways", which is not a closed-set qualifier.
- Ch. 1 index L51–55 checked.
- THEORY-MAP lines checked: 17, 34, 37–42, 126, 127, 137, 141, 403, 484 (drops in B-16).
- There is no chapter summary for Ch. 1.

**Part A, opened after the hand check.** The file says none of the 26 Ch. 0/Ch. 1 files has a "**Cn." header, so it parsed none of my files and lists only §8.199–§8.204. It has no flag in my sections, so there is nothing to dispose of, and none of my hand-found drops was also flagged by the tool.

## 7. REVIEWER-NOTE item 11 checklist (applied to every claim in §1.13–§1.17)

| Item | Result |
|---|---|
| Source lines checked (allowed list) | 22 corpus files, consistent except B-13 (and B-03 against S0015) |
| Claims on docs/knowledge_tranfer only | not checked: claims citing AMS, IA, V3, AB, IM, CF, RS, PC, DE, SI, GA, EP01; also GKC, RQ-002 and DevConst (not on the allowed list) |
| Principal's decisions | C1 (2026-10-20, §9.13): consistent; §1.14.1 is kept as history with its 7 defects handled in §9.13.5 |
| Later settled results | B-01, B-02, B-17, B-19 |
| Labels Src/Ded/Int/Hyp | B-04, B-18, B-23 |
| Closed qualifier set | B-05, B-06, B-15, B-16 |
| Homes and role tags (W8) | B-07, B-11, B-12; role proposals in table 2 |
| Homonyms | B-09, B-14 |
| Evidence and lineage | B-05, B-06, B-24 |
| Form at rotation | B-20 |
| Quotations | quote tool: 01.13 6/0, 01.14 16/0, 01.17 4/0 (found/not found); 01.15 and 01.16 have none |

## 8. R2 (--scope Ch. 1 §1.13–§1.17)

- **Tier A:** PMR-10 (01.13 L130) is explained in the text, and S0023 L103 holds it: no action. ALLOC-4 (01.17 L95) is glossed inline (IA rule; source not checkable): no action.
- **Tier D:** 164 tokens, judged by group. Some are plural-folding artifacts ("indice", "satisfie", "relie", "fetche", "aggregate-boundarie"). The rest are ordinary words or defined in place (e.g. headline, pinning, suspension, topological, chain-vs-act). No action on any token. The full token list is at /tmp/claude-1891886374/s/367339677447/scratchpad/reader-B/r2.txt.

## 9. R3

| Target | Inbound citations | Disposition |
|---|---|---|
| 1.14.1-8 (B-01) | change log L54 | consistent |
| 1.14.5-13 (B-03) | §1.6 L25, §8.11 L63, THEORY-MAP L133, §8.145, §8.147 | the first three are unaffected; §8.145 and §8.147 were not read |
| 1.14.5-14 (B-04) | change log L51, L53; register CON-0015 | unaffected |
| 1.13.1-3 (B-07, B-23) | §1.14 L280, change log, §8.155 | unaffected |
| 1.13.2-1 | §1.14 L456, §8.155 | unaffected |
| 1.13.2-3 (B-13, B-18) | change log L50, L52; §8.155 | unaffected |
| 1.14.4-10 (B-11) | change log L53, §6.6 L53, register CON-0033 | unaffected |
| 1.14.2-1 | 42 claim citations (§8.24–§8.29, §8.36, §8.40, §8.66, §8.71, §10.1 L54, §10.2 L30, L90, THEORY-MAP L418) | no correction proposed to this claim; listed only |
| 1.14.3-2 | 24 citations | affected only via B-16 (map L37 and §10.2: "relayed (V3)") |
| CON-0266 (B-12) | 8 (register rows CON-0054/0266, §5.2 L39, BOOK-OUTLINE L119, L212, TODO SEQ-0007) | pointer only |
| CON-0033 | 12 | unaffected (the status-word addition is local) |
| §1.17.3 (B-02) | the inbound tool refuses subsection targets, so I used book_search; sites listed in B-02 | unaffected |

## 10. Coverage of sections

| Section | Read | Claims checked |
|---|---|---|
| §1.13 | full (160 lines) | all |
| §1.14 | full (554 lines) | all |
| §1.15 | full (58 lines) | all |
| §1.16 | full (182 lines) | all |
| §1.17 | full (136 lines) | all |
| 01.99 change log | full (64 lines) | all rows |
| TODO.md | full (87 lines) | all rows |
| 01.00 index | full | the rows for my sections |

## Architecture view

The derivation runs in two lines:
1. A1 (§1.6), then ARCH-INV-1 and P-E (conditional, not adopted), then the gate conditions.
2. Authority as a recorded reference, then time-indexed current authority, then CE* (§9.13).

Weak points:
- P-E and INV-A3 are not adopted, so §1.14.5 is conditional throughout.
- The superseded formal model still carries a "well-defined" sentence (B-01).
- ARCH-INV-1 rests on one relayed line (B-16).
- The empty-search reading predates §8.194 C2 (B-02).

I found no circularity.

## Summary (at most 15 lines)

1. I found 24 findings: 5 high (B-01 to B-05), 19 normal, no critical.
2. The highs: a "well-defined" overstatement (B-01); an empty search glossed as E1 rather than E2 (B-02, a missed home); a sentence going beyond its source (B-03); a Src label covering an inference (B-04); a lineage stated as fact (B-05).
3. Missed homes: B-02, B-07, B-17, B-19. Dropped qualifiers: B-04, B-05, B-06, B-11, B-15, B-16, B-23. One narrowed reconstruction: B-13.
4. Concept verdicts: CON-0012 PROVISIONAL confirmed, and its §1.17.1 home still supports §8.197 C4 and §8.199 C1. CON-0013 and CON-0014 VALIDATED confirmed. CON-0015, 0023 and 0266 INVALID confirmed. CON-0054 PROVISIONAL confirmed.
5. CON-0033 at §1.14.4 is consistent with CON-0260, but its status is unmarked at L384 (B-11).
6. Pointers: 617 of 618 resolve (the 1 is historical). No unhomed entries. One stale TODO header (T1-51).
7. Part A parsed no Ch. 1 file; my Part B is the only qualifier check of these sections.
8. Form at rotation: many process tags and first-person uses remain in §1.16 and §1.17 (B-20).
9. Not checked: claims resting only on knowledge-transfer or non-allowed sources.

**Process independence.** I did not write this work. I saw no other reader's report and consulted no other agent. The only outside input was my starting context, disclosed above (used once, for B-24).

## Out-of-scope observations (one line each)

- BOOK-OUTLINE L119 states CON-0054 as "INVALID"; the register says PROVISIONAL.
- §10.2 L30 and L90 cite ARCH-INV-1 as a rule without "relayed (V3)" (not checked further).
- The uses of §1.16.7 in §9.11, §8.19, §9.4 and §9.6 were not checked for the merging scope (B-10).
- §8.145 and §8.147 (inbound to 1.14.5-13) were not read.

## Limits

- Rulebook v1.7 was read for lines 1–191 plus grep, not in full.
- Tier D of R2 was judged by group.
- Many inbound lines outside Ch. 1 were dispositioned from their context lines only.
- Line-number drift prevented checking change-log L61.
- My context was compacted once mid-review. The command list below is reconstructed from my notes and the session transcript (subagent transcript agent-ae35070144e44d6a1.jsonl); individual repeated grep and sed invocations are grouped.

## Files opened

LANE = /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018 ; BUR = LANE/06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/BOOK-UNDER-REVIEW. Every call wrote the path out in full.

**Commission and method**
- LANE/06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/COMMISSION-B.md
- LANE/06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/REVIEWER-NOTE.md
- LANE/06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/SCOPE.md
- LANE/06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/QUALIFIER-PART-A.txt (head and grep, after the hand check)
- LANE/03-methodology/REVIEWER-INSTRUCTIONS.md
- LANE/03-methodology/RULEBOOK-v1.7.md (L1–191, grep)
- LANE/06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md (grep, L20–47)

**Ch. 1 (full):** BUR/06-theory/manuscript/chapter_01/
- 01.00-index.md
- 01.13-authority-as-a-recorded-reference.md
- 01.14-state-is-not-authority-roles.md
- 01.15-the-pks-concept-vocabulary-tested.md
- 01.16-consistency-boundaries-time-and-reproducibility.md
- 01.17-who-may-reject-who-may.md
- 01.99-change-log.md
- TODO.md

**Other chapters (excerpts):** BUR/06-theory/manuscript/
- chapter_02: 02.00-index, 02.01, 02.03, 02.04, 02.07, 02.08, 02.10, 02.11
- chapter_00: 00.00-index, 00.01, 00.02, 00.05, 00.06, 00.07, 00.08
- chapter_09: 09.00-index, 09.07, 09.08, 09.10, 09.13, 09.15, 09.16
- chapter_08: 08.00-index, 08.06, 08.09, 08.10, 08.11, 08.91, 08.96, 08.189, 08.192, 08.194, 08.197, 08.199
- chapter_10: 10.05-published-language.md (grep "PL-6" only, in the last step)

**Register, map and outline**
- BUR/06-theory/CONCEPT-REGISTER.tsv (the rows listed in tables 2 and 3)
- BUR/06-theory/THEORY-MAP.md (lines listed under Part B, plus L145–146, 158, 194, 418, 422, 437, 441, 456)
- BUR/06-theory/manuscript/BOOK-OUTLINE.md (L119)

**Corpus access:** /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv (head, grep -F)

**Corpus files** (all on the allowed list, under /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/; lines as in the summary table of section 3 of my notes):
- S0005, S0011, S0012, S0014, S0015, S0016, S0017, S0018, S0019, S0020, S0021, S0023, S0024, S0025
- reviews S0089, S0090, S0095, S0096, S0097, S0100, S0129
- architecture S0128

**Scratch files (mine):** /tmp/claude-1891886374/s/367339677447/scratchpad/reader-B/
- r1.txt, r2.txt, mech.txt, quotes.txt, r3a.txt, r3b.txt

**Not opened:** 00-access/, EXCLUDED-CORPUS.tsv, 02-FILES.jsonl, the working chapter files, docs/knowledge_tranfer/*, and sources not on the allowed list.

## Commands and searches run

- mkdir -p on the scratch directory.
- wc -l on the in-scope files. The first attempt used a wrong path (BOOK-UNDER-REVIEW/chapter_01/…): no such file. I corrected it to the 06-theory/manuscript path.
- Read and sed -n on line ranges of the files above.
- grep -n -F (fixed strings) for claim IDs, CON IDs, section signs, E-classes, OQ-24, ARCH-INV-1, "relayed", "well-defined", "unhomed", "development candidate" and "PL-6".
- grep -n -F -e "" | sed to number corpus lines.
- One grep -o -E failed with "exceeds complexity limits" and was replaced by python3 -I -c one-liners with literal paths.
- Lane tools under tmp/tools/*.py, read-only, output to scratch:
  - R1 home check (r1.txt);
  - R2 term check with --scope (r2.txt);
  - mechanical reference check (mech.txt);
  - quote check (quotes.txt);
  - inbound_citations for the 12 targets in table 9 (r3a.txt);
  - inbound_citations for subsection targets, refused (r3b.txt);
  - book_search for §1.17.3, §1.17.x and §1.15 inbound sites.
- No git command, no diff or cmp, no Glob tool, no cd, and no repository write.

**Deviations, disclosed**
1. Three commands contained empty or unused shell-variable assignments: `D=;`, `B=/dev/null;` and `F=<full literal path to 09.13-the-evaluator.md>; echo unused`. No variable was used to build or hold a path that was read. This still breaches the rule against holding values in shell variables.
2. book_search was given regex arguments for content search (for example "§1\.17\.3" and "§1\.15[^0-9.]"). This was not a filename search.
3. Python one-liners used internal for-loops; these were not shell loops.
4. I ran mkdir -p on the scratch directory.
