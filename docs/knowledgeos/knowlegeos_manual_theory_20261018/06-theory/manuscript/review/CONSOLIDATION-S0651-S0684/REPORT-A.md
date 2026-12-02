CONSOLIDATION S0651–S0684: REPORT A

## 0. Starting-context disclosure (D-T1)
- **Instruction files shown to me:** the user's global CLAUDE.md (Anthropic SDK and model notes), the project CLAUDE.md (the PublicDigit platform overview) and .claude/CLAUDE.md (the engineering process, the operating loop, "model integrity", doc-placement "exit 2 = PENDING"). **Not used.** §6.4 C7 and §8.6 C1 point to repository instructions of this kind. I did not use them as evidence for or against either claim.
- **Repository state shown:** git status on branch election-flow-updated (modified session logs, CONTEXT, PBDIGIT files and others) and five recent commit subjects (the consolidation S0651–S0684 records and v1.6 correction rounds). **Not used**, and no git command was run.
- **Other injected text:** the reviewer system prompt (read-only role, SubagentHandback) and MCP server instructions (artifacts, docs, meetings). Only the role and the hand-back rule were used. The dispatch message was used for the paths.

## 1. Summary (≤15 lines)
1. Ch. 6 and §8.1–§8.9 are reliable within their stated scopes. The formal results hold when checked step by step: the lattice, the fibre identifiability (CON-0176), the differential-testing proof (CON-0126), the one-sidedness of independence on the record (CON-0127), Galton–Watson (CON-0130), and both LR counterexamples, recomputed.
2. **Two high findings.** (A-01) §6.5 C2's only instance of a "partly enforced" preserved invariant (I-5 "2 of 5") is withdrawn in the same claim (S0078 L208), yet the header, the Ded, the register meaning of CON-0132, the map (L386: "I-5 breached in practice") and the summary still rest on it. (A-02) §8.6 C4 calls the lineage rule a "conservative" heuristic that "never overcounts". The section's own second counterexample (joint LR 0.667 against single LRs of 1.5) shows that counting a dependent pair as one line can overstate the weight.
3. Most other defects are restatement drift. Index rows (8.2, 8.9, 6.1, 6.5) and map lines (L78, L182, L386, L425, L435) restate older or refuted forms or drop scope. The qualifier tool found none of these.
4. The qualifier tool raised 33 flags; I dispose of all 33 as **false alarms**. By hand I found 9 drops or stale restatements in index rows and map lines, and 2 Part B "outside" sentences (§8.6 C5, §8.2 C4).
5. The rotation obligations are not yet met: role tags (none in claim headings; four register role values missing or non-standard), "What does not hold" missing in §6.1, §6.3 and §8.3, window administration and git hashes still in section headers, and stale method pointers (§8.1: Rulebook v1.3, `00-access/`).
6. SEQ: forward uses are noted for Ch. 6 only, and incompletely. Ch. 8 §8.5–§8.9 use §8.10, §8.11, §8.19, §8.20 and Ch. 9 with no note. Under TARGET-TOC, §6.5 (Part IV) uses §6.2–§6.4 (Part VI) and §8.4 (Part V).
7. Concept verdicts: my independent verdict differs from the register for two concepts. CON-0150 and CON-0267 are VALIDATED within their scopes (the register has PROVISIONAL). All other verdicts agree. Every INVALID is correctly restated.

**Process independence:** one reader on the frozen copy and the allowed sources, without other reviewers' reports or the working book. This is process independence, not personal independence.

## 2. Findings
Severity: H high, N normal. Class: MH missed home · OL overstated lineage · DQ dropped qualifier · HM home misapplied or source narrowed · O other. In "Resolved when", "book" means the copy's successor.

| ID | Section | Finding | Sev | Evidence | Correction | R3 (disposition) | Class | Resolved when |
|---|---|---|---|---|---|---|---|---|
| A-01 | §6.5 C2 (+ map L386, register CON-0132, 06.SUMMARY §6.5) | The header ("a preserved invariant may be only partly enforced") and the Ded ("here convention… stated, partly enforced and partly held") rest on S0067's "I-5 enforced on 2 of 5 transition types". L64 of the same claim withdraws it: "the two recorder checks… are not I-5's" (S0078 L208, read). No other instance of partial enforcement remains in the section. Map L386 says "I-5 breached in practice", but the body shows breaches of the roles law RL, not of I-5. | H | §6.5 L54–57 against L60–64; S0067 L65; S0078 L208, L230 | Mark L56 as S0067's reading, overtaken by S0078 L208. Either restate the partial case on a remaining instance (for example: grants overwritten, `registeredBy`, against transitions unchecked; Int) or grade "may be only partly enforced" as a possibility (Ded, no instance). Map L386: "the roles law breached in practice (self-recorded STARTs); I-5 not shown breached". Register meaning: drop or qualify "possibly only in part". | 19 claim lines. Ch. 1 L318, L554; §5.7 L45, L99; §8.9 L78; §8.24 L21, L50, L52; §8.30 L7, L18; §8.41 L3; §9.6 L151, L226, L229; BOOK-OUTLINE L58; the change-log rows: **unaffected** (they cite the RL breaches, the endings, the S0234 reading or owns/preserves). §6.4 L32, L35: **reassess** ("§6.5 C2 has invariants held by convention"). 27 concept lines: unaffected where they use owns/preserves (first 7 read; the rest not checked one by one). Map L386: **corrected**. | O (stale instance, internal contradiction) | the claim states an instance that survives L64, or grades the claim as a possibility; the map and register agree |
| A-02 | §8.6 C4 (+ CON-0128 meaning) | "both are conservative heuristics (they never count a dependent source twice, and so never overcount…)". The section's own second counterexample gives a joint LR of 0.667 below single LRs of 1.5. Counting the pair as one line at a single LR then **overstates** the weight. "Never overcount" holds for the number of lines, not for evidential weight. | H | §8.6 L68–69; arithmetic rechecked: (.6/.4 = 1.5; .2/.3 = 0.667) | "conservative in the count of lines; not in weight: under dependence the joint ratio can fall below either single ratio, so one line counted at one source's ratio can overstate (counterexample 2)". | 7 claim lines: §5.7 L39 and the §8.105 and §8.106 lines **unaffected** (they cite counting once, not "never overcount"); §8.9 L82 unaffected. Register L129 **corrected** (it says "conservative heuristics"). Map L383 unaffected ("a heuristic"). BOOK-OUTLINE L41 unaffected. 36 concept lines: **reassess** any that call the rule conservative in weight (§8.132 L111, §8.135 L75 and §8.156 L29–45 should be read; not done). | O (conclusion beyond its steps) | the text bounds "conservative" to the count; the register is aligned |
| A-03 | §6.3 C5 L50 | "A method with a product binding (§6.11)": no §6.11 exists. The mechanical check flags it unresolved. The change log at S0328–S0352 records A-02 as "not applied: already reads §6.1 C3", which covered L51 only. | N | mech.txt; 06.99 L45 | Change to "(§6.1.2, CON-0072)". | 0 claim, 0 concept; 32 section-only lines unaffected | O | the pointer resolves |
| A-04 | §6.1 C4 | The header "The kernel test is necessary, not sufficient" states the reading that its own note refutes (CON-0057 INVALID "as a necessary condition"). The claim carries no label. | N | §6.1 L68–73 | "The kernel test is neither necessary nor sufficient (Ded; CON-0057 INVALID as stated)". | 6 claim lines: Ch. 3 index L8 and §3.6 L110 unaffected; the register (L58), map L81 and L135 and BOOK-OUTLINE L54 already say "refuted as necessary": unaffected | O | header and label agree with the body |
| A-05 | 08.00 L18 | The index row reads "three kinds of duplication, one of them duplication by standing × recorded supersession". C3 says "two variables, not three kinds", and CON-0106 is INVALID. | N | §8.2 L31–37 | "duplication by standing × recorded supersession (CON-0164; three kinds INVALID)" | index only; R3 "§8.2 C3": register L107 and change-log L119 unaffected | DQ/O | the row matches C3 |
| A-06 | 08.00 L25; register CON-0152 term; BOOK-OUTLINE L154; §8.9.3 Q3 | The wording "a shared contract changes only by its own act" is refuted in §8.9.4 ("S0087 names a third authority") but persists in these four places. | N | §8.9 L98 | "…changes only by an act of a third authority" | 1 claim line (BOOK-OUTLINE L154) **corrected**; concept lines: register **corrected**, map L401 unaffected | O (stale) | all four places carry the third authority |
| A-07 | Map L425 | "ten cases, one estate", but §8.8 C2 reads "Nine cases" (re-tallied, §8.8.4). | N | §8.8 L52, L98 | "nine cases" | 11 claim lines of §8.8 C2 unaffected (none carries the count) | O | the map says nine |
| A-08 | Map L435 | "four work states, unordered" contradicts §6.6 C4 ("the source orders them as a norm"). "The direction law, applications → kernel only" drops "candidate law (Int)", "one measured instance" and the reading disputed at §10.4.1 (B-14). | N | §6.6 L58, L74 | "four work states, distinct, normatively ordered; the direction law a candidate (Int), one measured instance, read differently at §10.4.1" | §6.6 C4: 3 claim lines unaffected. §6.6 C8: 15 claim lines unaffected (they cite the law as a candidate; §6.7 C5 and §8.9 C7 read: consistent) | DQ | the map carries the order and the candidate status |
| A-09 | Map L182; 06.SUMMARY §6.4 | "enforceability needs a decidable verdict set" / "can be made enforcing only with…" drop C7's scope, "enforcement by blocking". | N | §6.4 L58 | add "for enforcement by blocking" | 1 claim line (change log) unaffected; concept lines: §9.5 L35 **reassess** (it cites CON-0108 as a home); register L109 already carries "block automatically" | DQ | scope carried |
| A-10 | 06.00 L11; map L78 | The index row "why one product cannot fix the split" drops "unless the interface is declared". Map L78 gives "Res" without "a sketch" and drops "only where no interface is declared" for condition (3). | N | §6.1 L29, L34 | restore both | 4 claim lines: §1.8 L27 and §5.3 L47 unaffected; register CON-0076 already scoped | DQ | the index and map carry the qualifiers |
| A-11 | 06.00 L15; 08.00 L19–25 | "record ≠ act as a boundary (provisional)": CON-0133 is INVALID, merged into ARCH-INV-1. The "(provisional)" tags on rows 8.3–8.9 are stale section-status marks (CON-0120 and CON-0166 are VALIDATED). | N | §6.5 L45; register | "record ≠ act = ARCH-INV-1 (CON-0133 INVALID as new)"; remove the stale tags | R3 "§6.5 C1": 13 claim lines unaffected (they cite ARCH-INV-1 or the boundary) | O | rows match the statuses |
| A-12 | §8.6 C5 (Part B) | The header carries "PROVISIONAL: an assumption of the source, not shown". The Int asserts "model sharing matters least for this kind of check" with no "not shown". | N | §8.6 L74, L76 | "…would matter least (not shown; the source's assumption)" | 2 claim lines unaffected | DQ | the body carries "not shown" |
| A-13 | §8.6 C3; CON-0127 meaning | S0164's "NOT ATTESTED — never PASS" is the estate's "cannot be established". This is not g1's class, the homonym that 08.00 L28 (§8.12) and §9.18 L94/L317 mark. It is unmarked here and in the register meaning. | N | 08.00 L28; §8.6 L56 | add the same homonym note | 23 claim and 86 concept lines: **reassess** those that read NOT ATTESTED as a book class (not checked one by one: budget) | O (homonym) | the note is added |
| A-14 | §8.5 C9 | "Count errors occur in four of this window's sources" counts S0052, which its own reference row assigns to window C9. "22 matches" is a method-dependent count, not an error. | N | §8.5 L65–70, L93 | "in four sources (S0051, S0052, S0054, S0055)"; class "22 matches" as method-dependent | 4 claim lines (§8.8 L15, L45, L52; change log) unaffected (§8.8 says "S0051–S0055") | O | wording fixed |
| A-15 | §8.7 C2 Ded | "Renumbering is safe only if every reference is updated" contradicts the same bullet ("not necessary… safe when… binds by a stable anchor"). Implicit premise: references inside the edited object are updated with the move. | N | §8.7 L45 | "…only if every reference that binds by the number is updated"; state the internal-update premise | 4 claim and 2 concept lines unaffected (they state the sufficient condition) | O (premise) | the wording is consistent |
| A-16 | §6.5 C0, C6, §6.5.4, §6.5.5 | "to be re-read under that decision [F22]" has been outstanding since S0328–S0352, A-01. F22 is decided: R4a, "The kernel holds the contract…". F4 and F22 remain listed as open questions. | N | 09.16 L223, L225 | Re-read C6's Hyp under R4a (the record's contract in the kernel; the act outside, A1) and move F4/F22 out of the open questions. | §6.5 C0: 3 claim lines (change log, map L141, BOOK-OUTLINE L59) unaffected; §6.5 C6: 0 claim lines | O (stale) | the re-reading is stated |
| A-17 | §8.2 C4 (Part B) | "This bears on F13: an attribute model has to come first" extends S0038's inventory claim into a requirement on F13. The step is unlabelled. | N | §8.2 L41 | label it Int, "(one source)" | 0 claim lines | DQ | labelled |
| A-18 | §6.5–§6.7, §8.3–§8.9 headers; §6.6 L11; §6.7 L3, L5; §8.9 L3; §8.1 L42; §6.1 reference row | Window administration (settlement paths, "finding n", "review C11/T3") and git commit hashes (`f24edf316`, `f16e9d602`, `5fd72a26b`) are in theory text. §8.1 L42 points to "Rulebook v1.3 §6" and `00-access/ACCESS-RECORD.md`. Rulebook v1.5 §4: brought into line "at its chapter's rotation". | N | Rulebook v1.5 §4 | Move the administration to the change log or review folder; update the method pointer to REVIEWER-INSTRUCTIONS; drop the `00-access/` path | not run (editorial, no claim) | O | sections hold theory only |
| A-19 | §6.1, §6.3, §8.3 | No "What does not hold" section, although these sections hold INVALID concepts (CON-0057, 0073, 0074; 0088; 0112). | N | Rulebook v1.5 §4, section order | add the entries | not run | O | entries present |
| A-20 | SEQ, Ch. 6 and §8.1–§8.9 | Forward uses not noted. §6.5 C2 → §8.4 C3 (CON-0120) and §8.8 C2. §8.6 → §8.10 C6, C7 and §8.86. §8.7 → §8.19 C27 and §8.20 C19. §8.9 → §8.10 C5 and §8.11 C7. §8.5–§8.9 → Ch. 9. Under TARGET-TOC: §8.5 (Part II) → §8.6 (III); §8.6 → §8.1 and §8.4 (V); §8.9 → §6.6 C8 (VI); §6.5 (IV) → §6.2–§6.4 (VI). | N | TARGET-TOC L12–16 | forward-use notes in 06.00 (extended) and 08.00 | not run | O | notes present |
| A-21 | Register roles; claim headings | CON-0267 and CON-0268 have an empty role. "core candidate" (CON-0125) and "supporting (method)" (CON-0058, 0085, 0120) are not W8 values; the known-gap form is "supporting (no sub-type fits)". CON-0072, 0089, 0147 and 0150 are "core" with no settled dependent result named: I propose supporting (notation), (lens), (lens) and (lens) unless one is named. No claim heading in Ch. 6 or §8.1–§8.9 carries a role tag, so the W8 check per claim cannot be run on a tag. | N | ROLE-CLASSIFICATION §2; Rulebook §4 | fill and normalise; tag the headings if option (b) applies | none | O | roles filled |
| A-22 | 06.SUMMARY | No role marks (Rulebook §4/K3). Statements carry A-01 and A-09. Header still "Unchecked". | N | — | mark roles; fix the §6.4 and §6.5 statements; update the header | none | DQ | — |
| A-23 | §6.3.4 | "governance and method peers or nested (…T1-50)": T1-50 is "No authority spans the three authority systems", a different question. | N | Ch. 1 TODO L79 | point to the right row, or open one | none | O | — |
| A-24 | §6.6 C3 | "the open split of 'authority' (consolidation review, outline)" is not a book home (sections cite sections). | N | §6.6 L53 | cite the section that holds the split, or a TODO row | none | O | — |
| A-25 | §6.4 C4 (CON-0103) | The two verdicts are not complementary. Responsibilities with one lifecycle but two owners, or with separate invariants but one lifecycle, fall under neither, so the criterion is not a partition. Not stated. | N | §6.4 L40 | add to Limit | 3 concept lines unaffected | O (omission) | stated |
| A-26 | §6.4 C2 | "Ch. 8: a search miss is not absence": the precise settled home is §8.4 C3 (CON-0120). | N | — | cite it | none | MH (address only) | — |

**Unresolved references (mechanical_checks):** §6.3 L50 "§6.11" is a finding (A-03). §8.7 L40 "§0.5.2" is S0164's own section label, not a book address (reason; no finding).

## 3. Concept verdicts
| CON | Verdict | Reason | Scope | Role (register → mine) |
|---|---|---|---|---|
| 0072 | VALIDATED | faithful [L29]; formal reading coherent | definition | core → supporting (notation)? (A-21) |
| 0075 | VALIDATED | product of chains; graded case is a lattice | domain-free artifacts | ok |
| 0087 | VALIDATED | distinction; the limit is stated | protocol vs records | ok |
| 0089 | VALIDATED | relational Ded from canon's conditional | counterfactual support | core? (A-21) |
| 0102 | VALIDATED | stated/held/enforced are distinct; V-1 instance | — | ok |
| 0104 | VALIDATED | Src [S0039 L133] | AIP-14 as quoted | ok |
| 0108 | VALIDATED | holds if blocking is a function of the verdict alone (implicit premise) | blocking | ok |
| 0147 | VALIDATED | both conditions shown necessary | views of the C4 set | core? (A-21) |
| 0176 | VALIDATED | (a)–(c) checked; singleton-fibre example correct | mathematics | ok |
| 0085 | PROVISIONAL | the reading is right; the adequacy of the nine criteria is untested; some cannot vary | necessary condition | "supporting (method)" non-standard |
| 0086 | PROVISIONAL | the source weakens it; five readings | — | ok |
| 0103 | PROVISIONAL | one source; not a partition (A-25) | — | ok |
| 0132 | PROVISIONAL | "reason lives in" not operational; partial instance withdrawn (A-01) | — | core ok (§9.6 L151, §10.3) |
| 0140 | PROVISIONAL | Hyp as a complete list; one source | estate artifacts | ok |
| 0172 | PROVISIONAL | by its own Ded it is §1.10 + §1.16.6 (homes not re-read); recommend a same_subject_as link | standing harm only | ok |
| 0073, 0074, 0088, 0133, 0134, 0139, 0146 | INVALID, checked as restated | restated forms present: 0072/0075; 0075; body (gap = binding ∪ case law ∪ research clause); ARCH-INV-1; 0141; 0172; 0176 | — | ok |
| 0076 (use) | correct use | §6.1 C1 grounds only (3), only without a declared interface; §6.4 C4 shares condition 2 only | — | — |
| 0058 | VALIDATED | S0025 L40–41, L62 read | method definition | "(method)" non-standard |
| 0059 | VALIDATED | S0025 L97 read | n=1 counterexample to identity | ok |
| 0060 | VALIDATED | L77, L80 read | brief supplies the object | ok |
| 0120 | VALIDATED | "exhaustive" read as scope stated | method rule | "(method)" non-standard |
| 0121 | VALIDATED | one line; a possibility | — | ok |
| 0126 | VALIDATED | proof checked step by step | common-mode, per defect | ok |
| 0127 | VALIDATED | sound under R ⊆ F; homonym A-13 | truthful record | ok |
| 0129 | VALIDATED | sufficient; internal-update premise (A-15) | — | ok |
| 0164 | VALIDATED | two variables decide RC-9; premise stated | — | ok |
| 0166 | VALIDATED | regrouping follows from S0045 L15–25 | — | ok |
| 0125 | PROVISIONAL | list Hyp; bridge Hyp | — | "core candidate" non-standard |
| 0128 | PROVISIONAL | product rule and copy case valid; "conservative" overstated (A-02) | — | ok |
| 0130 | PROVISIONAL | theorem right; premise unmet | — | ok |
| 0141 | PROVISIONAL | conditional on a fixed fold, which BC-7 lacks (§6.5 C4) | — | ok |
| 0150 | **VALIDATED** (register: PROVISIONAL) | a distinction, justified with stated exclusions (S0090 L232–234) | re-derivable claims, per claim | core? (A-21) |
| 0151 | PROVISIONAL | recusal ≠ clearance holds; pool Ded right for a fixed population; F32/F35 open | — | ok |
| 0152 | PROVISIONAL | stated norm, one source; term stale (A-06) | — | ok (record + Hyp split) |
| 0267 | **VALIDATED** (register: PROVISIONAL) | Ded from the source's own definition ("novel AND undemonstrated") | analysis of S0046's table | empty → supporting (lens) |
| 0268 | PROVISIONAL | Int within a document; Hyp across; 13 rows, 2 failures confirmed (S0055 L57–73) | — | empty → supporting (lens) |
| 0106, 0112, 0119, 0122 | INVALID, checked as restated | → 0164, 0166, 0267, 0268 | — | ok |

## 4. Coverage (pointers, TODO, change log)
| Item | Status | Home or evidence |
|---|---|---|
| T6-01 (Ambiguous class) | still open | the AMBIGUOUS hits in Ch. 8 are verdict values, not the decomposition class |
| T6-02, T6-03 | partly answered | §6.3 C2, as the rows say |
| T6-04, T6-06, T6-08, T6-09, T6-10 | still open | nothing found by search (not absence) |
| T6-05, T6-11 | closed (source defects) | correct |
| T6-07 | merged (M7) | — |
| 06.99 L45 "A-02 not applied" | **stale**: L50 still wrong | A-03 |
| 06.99 L47 | consistent with the text | — |
| Pointers checked against the copy | resolve and fit: §9.16 R4a (L223), §1.13.2 (L63: REVOKED 1, CONSUMED 1), §1.12-3, §9.20 L170, §8.10 C5/C6/C7, §8.11 C7, §8.19 C27, §8.20 C19, T1-19, T1-43, T2-05, T8-01 | — |
| T1-50 | mismatch | A-23 |
| Other pointers | resolve mechanically (445 resolved, 2 unresolved); content not read for every one | limit |

## 5. 06.SUMMARY statements
| Statement | Verdict |
|---|---|
| §6.1 (both) | restates |
| §6.2 | restates |
| §6.3 (both) | restates; CON-0089's "counterfactual support" limit dropped (minor) |
| §6.4 a | restates |
| §6.4 b | drops a qualifier ("by blocking"; A-09) |
| §6.5 a | restates a stale instance (A-01) |
| §6.5 b | restates |
| §6.6 (both) | restates; "the direction law" without "candidate" (minor) |
| §6.7 (both) | restates |
| Role marks | none (A-22) |

## 6. Qualifier check
**Hand check first:** drops or stale restatements in the 06.00 rows L11 and L15, the 08.00 rows L18, L19–25 and L25, and map lines L78, L182, L386, L425 and L435 (A-05 to A-11). **The tool found none of them.**

| Flag (33) | Disposition | Reason |
|---|---|---|
| §6.5 C2 H (header L54) | false alarm | "only partly" is the claim's content, not a scope restriction (the instance problem is A-01) |
| §6.5 C2 C: Ch. 1 L318, L554; §5.7 L45, L99; §6.4 L35; §8.9 L78; §8.24 L21, L50, L52; §8.30 L7, L18; §8.41 L3; §9.6 L151, L226, L229 (15) | false alarm | they cite the RL breaches, the endings, the S0234 reading or owns/preserves, not partial enforcement |
| §6.5 C2 R: §6.4 L32 | false alarm for "only" | it inherits A-01's stale instance |
| §6.7 C7 H | false alarm | "output-only" is a compound |
| §8.5 C2 H | false alarm | the body carries "used as leads only" (L24) |
| §8.5 C2 C: §8.6 L8, L36 | false alarm | they cite method independence |
| §8.5 C7 H | false alarm | the body carries the scope (L55–56) |
| §8.5 C7 C: §8.7 L35 | false alarm | consistent |
| §8.7 C1 R: map L384 | false alarm | names the condition; asserts no sufficiency |
| §8.8 C2 C/R: §5.7 L16, L58, L60; §6.7 L17, L75, L106; §8.9 L14, L61, L63 (9) | false alarm | "needs its method / its measurement point" carries the necessity |

Confirmed: 0 of 33. Hand-found: 9 index and map drops plus 2 Part B "outside" sentences. Not one was found by the tool.

**Part B** (claims with a closed-set qualifier; §8.6 C5's "not shown" sits in the label parenthesis, which the tool drops):

| Claim | Body sentence | Inside or outside |
|---|---|---|
| §6.5 C2 | "BC-7 owns I-1… preserves I-5, I-7, I-8" | inside |
| §6.5 C2 | "I-5 is enforced 'on 2 of 5 transition types only'…" | inside, but withdrawn at L64 (A-01) |
| §6.5 C2 | "Where the preserving context enforces only part of it… here convention" | inside, rests on the withdrawn instance (A-01) |
| §6.5 C2 | "a candidate for the second boundary question" | inside |
| §6.5 C2 | "The HANDOFFs are not an I-5 breach, but they breach the roles law…" | inside |
| §6.5 C2 | "47/47 is structural… actual writer unattested" | inside |
| §6.5 C2 | "S0067's '2 of 5' counted checks of other rules against I-5" | inside (removes support) |
| §6.5 C2 | "I-7 is preserved because 'no code path reads…'" | inside |
| §6.7 C7 | "confirms G exactly when F(v) has one element" | inside |
| §6.7 C7 | "sufficient… not necessary" | inside |
| §6.7 C7 | "can be read off… exactly when p is constant" | inside |
| §6.7 C7 | "The Ded part holds for any derivation" | inside |
| §8.2 C4 | "becomes reusable… only after a stable… Domain Model" | inside |
| §8.2 C4 | "an attribute model has to come first" | **outside** (A-17) |
| §8.5 C2 | "used as leads only" | inside |
| §8.5 C2 | "a second method can catch them" | inside |
| §8.5 C2 | "method independence alone was not sufficient here" | inside |
| §8.5 C2 | "means declared independence" | inside |
| §8.5 C2 | "Hyp… needed in general" | inside |
| §8.5 C7 | "8 CLOSED…" | inside |
| §8.5 C7 | "cannot be closed by any rule on an input set" | inside |
| §8.5 C7 | "finding-conformance layer only" | inside |
| §8.5 C7 | "checks conformance… not their correctness. Scope: one case" | inside |
| §8.7 C1 | "no occurrence… remains" (sweep) | inside |
| §8.7 C1 | "What must go is any occurrence that still asserts it as current" | inside |
| §8.7 C1 | "Only a search of the whole object… tests the list" | inside |
| §8.7 C1 | "§8.5 C7's limit was avoided" | inside |
| §8.8 C2 | F-1, F-2 instances | inside |
| §8.8 C2 | "A census must state its selection rule" | inside |
| §8.8 C2 | "a hazard of its own" | inside |
| §8.8 C2 | "proportions held exactly" | inside |
| §8.8 C2 | "applied to every census. Hyp: generalises beyond this estate" | inside |
| §8.6 C5 | "the check class least exposed…" (S0059) | inside |
| §8.6 C5 | "model sharing matters least for this kind of check" | **outside** (A-12) |
| §8.6 C5 | "It still matters for the choice of checks" | inside |
| §8.6 C5 | "Hyp (one case)" | inside |

## 7. Checklist (every claim; only the hits are listed, all other claims checked with no hit)
| Claim | Missed home or overstated lineage | Evidence |
|---|---|---|
| §6.4 C2 | home address loose (A-26) | — |
| §8.6 C3 | homonym NOT ATTESTED (A-13) | 08.00 L28 |
| §8.6 C4 | derivation beyond its steps (A-02) | own counterexample |
| §8.6 lineage | S0913 "second line, with that caveat": carried as "two lines (origin not shown)" in the register. Not a day-or-two programme. No finding. | §8.6 L5 |
| §6.5 C2 | stale instance (A-01) | S0078 L208 |
| §8.7 C2 | premise (A-15) | — |
| Kernel homonym | marked F14 at §6.1 C4 and §6.4 C6 | ok |
| Adviser standing | none raised | §6.6 S0066 treated as a proposal (A1) |
| Divergence in method | not applicable (no kernel read off a definition of knowledge in these sections) | — |
| Carried qualifiers (§8.142 C1, §8.143 C1) | not cited in these sections | — |
| Anchors and quotations | quote check: all found (345); meaning checked for S0025, S0031 L130–152, S0055 L7 and L57–73, S0067 L57–67, S0078 L143, L208, L230 | — |

## 8. R2 (scope 06, 08.01–08.09)
| Word | Judgement |
|---|---|
| LCOM4 (A) | defined at §6.7 L70 (Ext), two lines after first use: acceptable |
| SB-1 (A) | the source's label for a safeguard; never glossed in §8.9: **undefined** (normal; gloss "SB-1, the safeguard on Track 1") |
| Tier D, 213 words | stemmer artefacts (taxonomie, rediscoverie, harnesse, ambiguitie, breache, searche, identifie, classifie, serie, themselve, reache): false candidates. The rest is ordinary English or defined in context (within-rater, binomial, purposive, class-wide, dependency-identifiable, document-local, high-grade, unauditable, software-boundary, write-capable, self-counted, counter-practice): no defect |
| AD-1, Tier-1, BRM-1 (information) | glossed where used (BRM-1 at §8.1 L17) |

## 9. Coverage of sections
Read in full: 06.00, 06.01–06.07, 06.99, Ch. 6 TODO, 08.01–08.09, the 08.00 rows L17–25, 06.SUMMARY.
Not done:
- the 08.00 rows beyond L30 (outside my sections);
- R3 concept-level and section-only lines (about 1,300) were not dispositioned one by one; they are aggregated above, and that aggregation is a limit;
- the homes of CON-0172 (§1.10, §1.16.6) were not re-read.

**Out of scope (one line each):** TARGET-TOC places no Ch. 8 section after §8.11. §8.3 C4 cites S1524, after S0684 in index order (not opened). Rulebook v1.5 and the decision record: no difference noticed.

## 10. Every file opened, and every command and search run
**Read tool:**
- the review folder: COMMISSION-A.md, REVIEWER-NOTE.md, SCOPE.md;
- 03-methodology: REVIEWER-INSTRUCTIONS.md, RULEBOOK-v1.5.md (L141–230);
- review/CONSOLIDATION-S0378-S0402: ROLE-CLASSIFICATION-PROPOSAL.md;
- the copy (06-theory/manuscript/): chapter_06/06.00-index.md, 06.01–06.07 (each in full), TODO.md, 06.99-change-log.md; chapter_08/08.00-index.md (L1–30), 08.01–08.09 (in full); SUMMARIES/06.SUMMARY.md.

**Bash, reads by exact path:**
- the copy: THEORY-MAP.md (grep for §6.x and §8.1–§8.9, then sed of the named lines); CONCEPT-REGISTER.tsv (grep of the listed CON rows); TARGET-TOC.md; chapter_01/01.14 (L318, L554); 05.07 (L16, 45, 58, 60, 99); 08.24 (L21, 50, 52); 08.30 (L7, 18); 08.41 (L3); 09.06 (L151, 226, 229); 08.10 (L57–61, grep C5–C7); 08.11 (grep C7); 08.19 (grep C27); 08.20 (grep C19); 09.20 (L168–172); the TODO files of Ch. 1 (rows T1-19, T1-43, T1-50; L79), Ch. 2 (T2-05) and Ch. 8 (T8-01); grep of the indexes 01.00, 02.00, 05.00, 08.00 and 09.00 for file names;
- corpus, allowed list only: CORPUS-ALLOWED.tsv (head; awk S0000–S0199, S0234); S0031 L130–152; S0025 L18, 22, 35, 62, 77, 80, 86, 97, 108, 114, 116, 129, 130, 133–135, 162, 169, 173, 186, 187; S0067 L57, 59, 62, 65, 67; S0078 L143, 208, 230; S0055 L7, 57–73;
- tool sources read: qualifier_check.py (L1–80), undefined_terms.py (scope lines), inbound_citations.py (L1–30).

**Tools run on the copy, with --root from the first call:**
- qualifier_check.py: first run failed on the section format "6.1"; rerun with 06.01…08.09;
- register_home_check.py;
- undefined_terms.py --no-corpus --scope: first run with file paths errored; rerun with "06,08.01-08.09";
- corpus_quote_check.py on the 16 files;
- mechanical_checks.py --files on the 16 files;
- inbound_citations.py for 20 targets ("§6.5 C2", "§8.6 C4", "§6.3 C5", "§6.1 C4", "§8.2 C3", "§8.9 C7", "§8.8 C2", "§6.6 C4", "§6.6 C8", "§6.4 C7", "§6.1 C1", "§6.5 C1", "§8.6 C5", "§8.6 C3", "§8.5 C9", "§8.7 C2", "§6.5 C6", "§6.5 C0", "§8.2 C4", "§6.4 C4");
- the copy's book_search.py: --help, "R4a", "Ambiguous", "T6-0[1-9]|T6-1[01]", "R-42", "trigger vs gate…";
- also: wc and mkdir (scratch).

**Outputs** are in /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/de6a5b46-602e-4732-8085-afc6fb1aa4aa/scratchpad/cons-A/ (qual.txt, r1.txt, r2.txt, quote.txt, mech.txt, r3.txt, reg6.tsv, reg8.tsv).

**Deviations, disclosed (A6):**
- Three commands used a wildcard on copy files that my sections cite: `chapter_09/09.16-*.md` (grep R4a), `chapter_01/01.13-*.md` and `chapter_01/01.12-*.md` (grep).
- One `ls` of `chapter_09/` ran with its output discarded (>/dev/null).
- All were inside the frozen copy. No finding depends on the listing.

No working-book file, `00-access/` file, `02-FILES.jsonl`, sealed, hold-out or quarantine file, and no git command.
