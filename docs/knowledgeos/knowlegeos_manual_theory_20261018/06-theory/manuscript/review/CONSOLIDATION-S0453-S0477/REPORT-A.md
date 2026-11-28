CONSOLIDATION S0453–S0477: REPORT A

## 0. Starting-context disclosure (D-T1)
- **Instruction files given:** the user's global CLAUDE.md (Anthropic SDK notes); the project CLAUDE.md (PublicDigit platform); `.claude/CLAUDE.md` (EP-01/EP-03 engineering process, DDD rules, session/plan rules, "the methodology is frozen"). **Not used.** They govern product engineering. None of their rules was applied to the theory. I wrote no plans, session logs or commits.
- **Agent system prompt (role of independent reviewer, read-only, list every file):** used throughout.
- **Repository state shown (git status, branch `election-flow-updated`):** modified and untracked files, including `…/knowlegeos_manual_theory_20261018/tmp/corpus-reading/START-TIMES.tsv` and `docs/knowledgeos/knowledgeos_theory_extraction_chatgpt_20261127/`. **Not used.** None of these was opened. No `00-access/` path appeared in it.
- **Recent commit subjects shown** (dcbe1904e "consolidation S0453–S0477 frozen copy", 5925421f8, 183d33855, 070641a39 "C137 settled", 878c36dc3 EKS-101): **not used**, apart from knowing that the frozen copy exists. I did not inspect any commit.
- **Other injected text** (MCP server instructions, attribution reminder): not used.

## 1. Findings

| ID | Section | Finding | Sev. | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|
| A-01 | §4.3 C1, §4.3.4; register CON-0113 | The INVALID ground is not shown, and the section contradicts itself. L16 says S0044 fits both the promotion reading and the admission reading. L17–18 then assert the promotion reading as Src, and §4.3.4 lists the admission reading as "does not hold". Under the admission reading the stated form ("enters only when used") follows from S0044 L30 ("enter … only when engineering performs them"): performing a term implies using it. L29's terms are used, not performed, and are in the table; that fits "used". So "used vs performed" shows that the stated form is weaker than the source, not that it is false. The register row's reviewed column cites L28 (the book corrected this to L29). Its meaning field states the restated promotion form under an INVALID status. | high | S0044 L24, L29, L30; §4.3 L15–18, L54; register L114 | Choose one. (a) Re-grade CON-0113 PROVISIONAL (W11: two readings fit, so the fault is one of support) and give the restated rule its ID (T4-05). (b) Restate the row's "as stated" form as the reading that is actually refuted (for example, "use alone grades a term OBSERVED-exercised", refuted by L29 and L51) and keep INVALID. Either way, mark L17–18 Int ("on the promotion reading"), change §4.3.4 to "not shown", and change L28 to L29. | TODO L13 (T4-05: follows); register L114 (amend); THEORY-MAP L311 "✗ as 'only when used'" (amend with the row); §4.3 L15, L16, L54 (amend); 04.00 L15 (section-only; unaffected) | The row states a refuted reading or is PROVISIONAL, and L16–18 and §4.3.4 agree |
| A-02 | §4.3 C1 | Omission. S0044 L51 records the one observed promotion: decision, ACCEPTED, rationale and reason code moved from vocabulary-only to OBSERVED-exercised on first performance; IGNORED and DEFERRED stayed unexercised. This is the only instance of the restated rule (n = 1, same source). | normal | S0044 L51 | Cite L51 in C1 as the single instance. | as A-01 | L51 cited |
| A-03 | §5.4 L4; References L199 | Stale. S0208 is called "consulted but not yet read in order". S0208 was read in order in window C40 (§8.33 L3). It is not shown that §5.4 was "revisited when reached", as L4 promises. | normal | §8.33 L3, L114–117 | "S0208 read in order in C40 (§8.33); the others not yet." Then either record that §5.4's S0208 cites were rechecked, or list them as owed. | section-only (§5.4 cited widely; no line cites the status sentence): none to change | status line current |
| A-04 | §5.4.2 L45 | Stale pointer. "Whether the contract gap is a member of Req is open: §9.10 keeps it as a candidate (Q7)." Since then §9.19 N1 has decided: not admitted on tests 1 and 2(i), and Q7 stays a candidate, conditional on T5-08. | normal | §9.19 L120–130; §9.10 L96 | Add "§9.19 N1: not admitted; Q7 a candidate conditional on T5-08". Add the same to TODO T5-08. | §9.10 L96, §9.19 L101 (consistent; no change) | pointer added |
| A-05 | §5.4.2 L24 | The heading says "Three referents of 'Zero'" but lists four (Z4 at L35; L20 says four). | normal | §5.4 L20, L24, L35 | "Four referents (S1296 keeps three apart; Z4 from S0913)". | 05.00 L29 (Z1–Z4, consistent); §8.45 L64 (four, consistent) | heading matches the list |
| A-06 | §5.7 C9, §5.7.3 Q4; §5.5.4 Q2 | Stale and missing links. C9 says the home of writer identity is "open; it bears on F22". F22 has been decided, (C + O) (§9.6.6a item 4). §9.15 makes attribution a recorded claim resting on the located assumptions L1a/L1b (R4) and adds L10, the authenticated recording application (v8). R3 there says no CE* answer depends on attribution. §5.5.4 Q2 (how a record attests that its recorder is not the decider) has the same missing link. | normal | §9.6.6a item 4; §9.15 L94, L103–105, L154 | Add "Link (consolidation, A)" lines, as at §5.5.4, §5.6.3 and §5.7.3 Q1. These are links, not answers. | 05.00 L50 (owner "none": still true for the accepted model, no change); §9.10 L61 (no change) | links present |
| A-07 | §5.3 L24 (CON-0079 tag) | The same line holds both "it does not show the source's 'orthogonal'" and "(orthogonality of the answers; …)". THEORY-MAP L98 also says "orthogonal answers". | normal | §5.3 L24; register L80 ("logically independent") | Replace with "logical independence of the answers". | THEORY-MAP L98 (amend); register L80 (consistent); §8.28 L99 (unaffected) | wording matches the scoped verdict |
| A-08 | §5.3 L22; TODO T5-10; register CON-0078 basis | The counterexample set is inconsistent. T5-10 and the basis list "volume" among the gates that fit no family, while also saying it may fit "sufficient dataset". "Duration [L30]" is the row of a bounded-context candidate, whose criterion (lifecycle, invariants, versioning, policies …) arguably fits the family "Bounded Context → independent business behavior" (S0029 L14). The counterexamples that hold are friction (L23) and demand (L66). INVALID stands on these two. | normal | S0029 L14, L23, L30, L66 | Drop "volume" from T5-10 and the basis; qualify "duration". | register L79; TODO L22; THEORY-MAP L98 (unaffected: "families do not cover the gates used" still true) | lists agree |
| A-09 | §5.7.4 L91; T5-14; register CON-0144 and CON-0174 bases | S0079 L73 is not a counterexample to "a lane with no output is not completed": the V#3 report "was delivered and accepted". It refutes only the lifecycle-evidence half. L32 (the deliberate null) and the prohibition-only trivial case remain. | normal | S0079 L32, L73 | State which counterexample refutes which half. | register L145, L175; TODO L26; §5.7 L91 (amend) | attribution exact |
| A-10 | §5.7 C1 L32 | Citation slip: "S0079 L55, in meaning". L55 is blank; "HANDED_OFF, started." is at L56. | normal | S0079 L55–57 | L56 | 05.99 L23 (historical; no change) | corrected |
| A-11 | §5.6 C3 L31 | "Restricted claim (Hyp, one case)", but C6 L47 adds "a second case" (S0061 L27). The index (05.00 L48: n = 2) and the register ("two cases") agree with C6. | normal | §5.6 L31, L47 | "(Hyp; one case here, a second in C6, same estate)" | 05.00 L48, TODO L25 (consistent); §10.4 L111 "rests on one case" (out of scope; flagged below) | counts agree |
| A-12 | §4.2 C1 L25 | "A decision is a human act" is unqualified. The only recorded run (§4.3 C5b) was decided by an AI at the user's direction. "Decision" is a homonym (05.00 L30). | normal | S0040 L21; S0044 L42 | "a decision is the decider's act (S0040: 'the developer'; in the only run, an AI at the user's direction, §4.3 C5b)" | §4.3 L23 (unaffected) | qualified |
| A-13 | §4.1 L18, L37, L48; §5.7 L28, L34 | Identifiers without a gloss: MO-2 (R2 tier A), P5-3 (an S0100 review item, used as if it were a decision item), R-6 at its first use, "entry 45" and "entry 46" (Rulebook entries). | normal | R2 output; text | One phrase each. | none | glossed |
| A-14 | §5.6 L3 | The header's source list (S0052, S0053, S0055) omits S0051, which C1a and C7 use (References: "in order"). | normal | §5.6 L21, L66–69, L93 | Add S0051. | none | listed |
| A-15 | chapter_04/TODO.md L5 | Says Ch. 4 was "rotated in full at the consolidation S0151–S0181". It was rotated again at S0303–S0327 (BOOK-OUTLINE L208). | normal | BOOK-OUTLINE L202, L208 | Name the latest rotation. | none | current |

**Mechanical checks.** mechanical_checks: 325 references resolved, 0 unresolved, 0 duplicates. R1: 0 flags. Quote check: 113 quotations found, 0 not found. The tool recognises only some of the quotations: 04.01 yielded 1 and 05.01 yielded 4, so most quotations in those files were not machine-checked. I checked the quotations of S0023, S0027, S0029, S0040, S0044, S0052, S0058, S0079, S0080 and S0129 by hand on their cited lines; apart from A-10, all matched.

**SEQ order (Ch. 4, Ch. 5).** Nothing is used before it is introduced. Forward references are marked (§5.2 → §5.3 C2; §5.3 → §6.1; BC-7 → §6.5.2) or carry a gloss. One minor case: CON-0102 is used at §5.5 L37 and glossed only at L39.

## 2. Concept verdicts (second, independent verdicts)

| ID | Verdict | Proposed status (INVALID rows, W11) | Reason | Role (W8) |
|---|---|---|---|---|
| CON-0068 | VALIDATED (as a record design) | — | The five sections match S0027 L113–121; "always the DA's" is at L121 | record of the estate |
| CON-0069 | VALIDATED (separation only) | — | S0027 L127–132, L140; "necessary, not sufficient" is sound | record of the estate (the separation); the necessity claim is supporting (lens) |
| CON-0070 | VALIDATED (necessary condition; confirmatory counts) | — | It is stated as "only if". Biased sampling still beats it, so it is not sufficient, and it does not claim to be | supporting (lens; a method norm) |
| CON-0071 | VALIDATED (definitional part) | — | Monitored compliance ⊆ scope ∩ coverage holds by definition | supporting (notation); §10.1 cites it for compliance only |
| CON-0107 | VALIDATED (describes S0040) | — | S0040 L14–33 checked; no run is reported | record of the estate |
| CON-0113 | INVALID not shown | **PROVISIONAL**, or restate the row (A-01) | The as-stated sentence is implied by L30 under the admission reading; the book itself says both readings fit | record of the estate (the grades); the restated rule is supporting |
| CON-0048 | VALIDATED (the core fields) | — | S0023 L16–28, L196; fields vary by package (8, 9, 10) | record of the estate (§8.107 uses it as a home) |
| CON-0049 | VALIDATED | — | S0023 L12, L26; only Packages 1 and 11 are ordered by stated dependency | record of the estate |
| CON-0077 | VALIDATED (as a design) | — | S0029 L9, L10, L20. Scope note: the update rule is met vacuously if every change is called a re-ruling, so it needs re-rulings with reasons | core (§10.3 L136 takes "deferred" from it), else application. Int |
| CON-0079 | VALIDATED (logical independence) | — | Every yes/no combination is consistent with S0029 L16 | record of the estate plus Ded (supporting) |
| CON-0131 | VALIDATED (the lemma) | — | The proof was checked step by step; its hidden premise (the caller supplies x) is stated; the engine case rests on one probe | supporting (lens); no settled result rests on it |
| CON-0080 | PROVISIONAL | — | The open items of §5.4.4 remain; §9.19 N1 did not admit it | supporting (lens) (§10.1 row 7: supporting) |
| CON-0101 | PROVISIONAL | — | Fidelity to S2377 not rechecked (not read); the Ded parts (lattice, THM-G3 conditions) hold | record of the estate plus supporting |
| CON-0123 | PROVISIONAL | — | One line of support, one case (S0052 L16, L66 checked) | split: the case is a record of the estate; the refinement of §1.17.2 is supporting |
| CON-0165 | PROVISIONAL | — | n = 1 (S0044 L42 checked); distinct attributes, not distinct holders | supporting (viewpoint); D's v6 recorder field is a different split |
| CON-0168 | PROVISIONAL | — | Two cases, one estate (S0052 L87; S0061 L27) | **core**: §10.4 L111 says law 18 rests on it |
| CON-0174 | PROVISIONAL | — | One reconciliation on one day (S0079 L4, L32, L57, L73, L74 checked) | split: the rule applied is a record (L4); the duty and may/should structure is supporting |
| CON-0175 | PROVISIONAL | — | One line (S0079 L62; S0080 L47 checked) | supporting; Ch. 8 cites it as the home of supersession, which D does not admit |
| CON-0187 | PROVISIONAL | — | A gate that refuses everything satisfies it; no must-do half | supporting (lens) |
| CON-0050 | INVALID as recorded | **PROVISIONAL** | The row's meaning already carries the robust-evidence qualification. The demonstrated defect belonged to the unqualified form. What remains is support only: n = 1 and a token counterexample (T5-04) | supporting (lens) |
| CON-0052 | INVALID as recorded | **PROVISIONAL** | The basis itself says "definition clear" and that n=11 against #12 may be actual against prospective. The fault is that no occurrence list is shown, which is support | record of the estate |
| CON-0053 | INVALID as recorded | **PROVISIONAL** | The row does not claim a partition. The sources disagree on genesis, which is a disagreement of support; §5.2 says single-kindedness is "not shown". Genesis is a counterexample only to an unsplit partition reading. If that reading is intended, state it in the row and keep INVALID | supporting (lens) |
| CON-0078 | INVALID (re-checked) | stays INVALID | Demonstrated: the register's friction (L23) and demand (L66) gates fit none of the six families (A-08) | record of the estate |
| CON-0081 | INVALID (re-checked) | stays INVALID | Demonstrated: Missing asserts E1 where only E3 may be known (§1.14.1, §1.17.3), and Unknown merges E2–E5 (§2.8.8). "Completeness not claimed" is a fault of support only and is not the ground | record of the estate |
| CON-0109 | INVALID (re-checked) | stays INVALID | A definitional defect: "decider" merges two senses, so there are not three distinct roles | record of the estate (RD-6) |
| CON-0124 | INVALID (re-checked) | stays INVALID | Refuted: S0052 L74 (Q-C1 approves an assignment that does not exist yet) and conditional approvals (L66, L71) | — (refuted law) |
| CON-0144 | INVALID (re-checked) | stays INVALID | S0079 L32 and the prohibition-only trivial case; L73 refutes only the lifecycle half (A-09) | — |
| CON-0145 | INVALID as recorded | **PROVISIONAL** (as an option of the open fork §1.13.1-2) | The recorded fault is that it "settles an open fork". That claim exceeds the evidence; it is not refuted. CON-0175 keeps the recognition rule | supporting |

**Second homes in Ch. 5 (correct use).**
- CON-0012 at §5.1 L25: PROVISIONAL, use matches the row. ✓
- CON-0051 at §5.1 L46: PROVISIONAL, "named, basis undecided" matches. ✓
- CON-0054 at §5.2 L39: PROVISIONAL, gap meaning only, per B-04. ✓
- CON-0082 at §5.4 L86: S0721 L449–456 against the register's L449–466 (a narrower range, no conflict). ✓
- CON-0083 at §5.4 L91. ✓

## 3. Coverage: pointers and TODO rows

| Pointer or TODO row | Status | Home or evidence |
|---|---|---|
| §4.1 → §8.06 C3; §8.6 factor set; DB-2 (with P5-3) | current. DB-2 not decided | §8.6.2 sense (ii) cites §4.1; §1.14.3 L322 |
| §4.1 C3 → §5.7 C1 (15 of 19) | current | §5.7 L28 |
| §4.3 → §6.3 CON-0086; §8.19 (RD use); §5.5 C1, C5 | resolve (mechanical); content of §6.3 and §8.19 not checked | — |
| §5.2 → §8.4 C3; §5.3 → §6.1 C1 | resolve; content not checked | — |
| §5.4 → §9.1 C2, §9.10 Q7 | **stale (A-04)** | §9.19 N1 |
| §5.4 → §9.9 (S0913 read); F15 | current; F15 open | THEORY-MAP L159 |
| §5.4 L4: S0208 status | **stale (A-03)** | §8.33 |
| §5.5 → §8.6, §6.5 C3, §9.13.2 v6; F13 sub-fork | current (F13a is the map's name) | §9.13 L50; map L136 |
| §5.6 → §9.4 F19; §8.5 C1, C8; §9.5; §8.67; §9.4 establishment; §9.13.2; F21 | current; F21 open | map L138, L140 |
| §5.7 → §6.6 C4, §8.6 C3, §8.5 C8, §9.3 C4, §8.8 C1–C2, §6.5.2, §9.6, §8.7, §9.13.2 (retirement not admitted) | current. §8.10 C10 checked (it matches) | §9.13 L52; §8.10 L90 |
| §5.7 C9 → F22; §5.5.4 Q2 | **stale (A-06)** | §9.6.6a; §9.15 |
| F28 (§5.7 C7) | open | map L147 |
| T4-01 (CON-0022 composite trajectory) | open; now PROVISIONAL, still undefined | register L23 |
| T4-02 (CON-0023) | open; INVALID, Ch. 1 home, not in scope | register L24 |
| T4-03 (R-6 count; DB-2) | open | — |
| T4-04 (OE-KOS-4 and MO-2 entries not assessed) | open (I read S0027 L177–193; nothing in the book assesses them) | — |
| T4-05 (CON-0113's restated form has no ID) | open; tied to A-01 | — |
| T5-01 (CON-0052) | open; re-grade proposed | — |
| T5-02 ("PA") | open on the record. Int: the expansion is likely "Principal Architect" (S0129 L94 via §5.5.2 and §8.17 L85; S0195 via §8.29 L10), but no source expands "PA" | — |
| T5-03 (N-10 "adopted") | open | §0.5 L57: "adopted" not supported |
| T5-04, T5-05 | open; re-grades proposed | — |
| SEQ-0014, SEQ-0016 | resolved | — |
| T5-06 (S0030 "only path") | open (not searched further) | — |
| T5-07 (incidents and commissions as activations) | open; D-2 still reserved | §1.13 L137 |
| T5-08 (ContractDerivation, owner of R and criticality) | open; add the §9.19 N1 dependency | §9.19 L128–130 |
| T5-09 (S2377 items absent) | open | — |
| T5-10 to T5-15 | due at this rotation. Re-checked: T5-10, T5-11, T5-12, T5-13, T5-14 keep INVALID (T5-10, T5-14 with A-08, A-09). T5-15: re-grade proposed | §2 above |

## 4. Chapter summaries (K3)
A summary is **due**. This is the first rotation of Ch. 4 and Ch. 5 since K3 took effect (from S0378–S0402), and summaries exist for the chapters rotated since then (Ch. 2, 3, 8, 9, 10). It would have to restate, with statuses and W8 roles, and add no result:
- **§4.1:** the five-section entry and the two streams (CON-0068, CON-0069); the independence stipulation and its unsatisfiability on the record (DB-2, §8.06 C3); the fixed counting class for confirmatory counts (CON-0070); evidenced is not measured; monitored compliance (CON-0071, definitional); the disagreeing traversal counts.
- **§4.2:** the stages, with IGNORED as closure (CON-0107); the falsifiability claim with no run.
- **§4.3:** grading versus promotion (CON-0113, as A-01 settles it); RD-1 to RD-7; the learning event at 3/5; the AI decision.
- **§5.1–§5.7:** each section's core concepts with their statuses; the homonym and invariant-owner tables; the open forks F15, F21, F28 and F13a; and the links to §9.19 N1, F22 (C + O) and §9.15.

## 5. R2 (`--scope 04,05`): every candidate judged

| Word(s) | Judgement |
|---|---|
| MO-2 (A) | finding A-13 (needs a gloss) |
| ZI-10 (A) | source label, attributed ("the source's ZI-10"); acceptable |
| LA-4 (first used in Ch. 1) | defined at §1.8; acceptable |
| second-adopter, persona, watch, volume, edge, slice, licence/license, unbounded-space, must-never, duty, restraint, interpretive, outrank, presuppose, paradigm, rescue, null, annotation, testimony | quoted source terms or terms defined in context (second-adopter gate, ARB-persona, volume watch, R-6 edge, the unbounded-space hypothesis at L92, the duty half at §5.7 C1, PT-001); acceptable. "edge" is tied to the R-6 gloss (A-13) |
| seriou, mixe, justifie, classifie, synthesi | stemming artefacts of ordinary words |
| climb, decision-side, highest-leverage, reinterpreted, confined, externality, lexicographically, statically, unformalized, care, patch, premature, wish, achieve, beginning, falsifiable, rise, seem, obeyed, onward, comparable, searching, thought, withhold, activated, bullet, fired, meaningful, deliberate, encode, secondary, ignore, days, defective, early, larger, automated, comment, lapse, invented, showed, overall, safeguard, finished, doing, calling, assessed, offered, land, prepared, breached, promoted, presence, supply, handed, useful, arrive, want, short, lose, attempt, exceed, seen, classified, differently, edited, look, fall, covered, primary, approve, choose, weaker, intersection, meant, message, chosen, explanation, weak, gaps, lies, unit, judged, weight, figure, well, dropped, immutable, people, settle, though, data, problem, repository, appear, route, something, action, approval, govern, produced, comparison, beyond, share, said, built, beside, restate, exactly, plain, once, place, above, come, changed, because, still, keep, agree | ordinary English in context. No finding. ("unit" and "gaps" are used in their defined senses, CON-0070 and the 05.00 homonym table.) |

## 6. R3 dispositions
Given per finding in the table in §1.

## 7. Coverage of sections

| Section | Read in full |
|---|---|
| 04.00, 04.01, 04.02, 04.03, 04.99, chapter_04/TODO.md | yes |
| 05.00, 05.01 through 05.07, 05.99, chapter_05/TODO.md | yes |

Not done:
- S0024, S0025, S0030, S0051, S0053, S0055, S0061, S0064, S0065, S0076 to S0078, S2834, S0721, S0896, S1296, S2377 and S0913 were not opened. The claims resting on them were checked for consistency only, and by the quote tool where it recognised the quotation.
- The content of §6.3, §6.5, §8.4, §8.19 and §8.62 was not read.

## Summary
1. Ch. 4 and Ch. 5 hold up against the sources I opened. There is no critical finding.
2. One high finding (A-01): CON-0113's INVALID ground is not shown, and §4.3 C1 contradicts itself on its two readings.
3. W11 proposals: CON-0050, CON-0052, CON-0053 and CON-0145 → PROVISIONAL (fault of support or over-reach only). CON-0113 → PROVISIONAL or restate the row.
4. Kept INVALID after the re-check: CON-0078, CON-0081, CON-0109, CON-0124, CON-0144. A-08 and A-09 correct their evidence lists.
5. Text that later results have made stale: §5.4's S0208 status (A-03), the §9.19 N1 result missing from §5.4 (A-04), and F22 and §9.15 missing from §5.7 C9 and §5.5.4 (A-06).
6. Local defects: A-05, A-07, A-10, A-11, A-12, A-13, A-14, A-15.
7. Roles: CON-0168 is core, because §10.4's law 18 rests on it. Most of the other Ch. 4 and Ch. 5 concepts are records of the estate or supporting devices.
8. A Ch. 4/5 summary is due under K3.
9. All 325 references resolve; R1 has 0 flags; 113 quotations found, 0 not found.

**Process independence:** a fresh reviewer process, without the other reviewers' reports. It is process-independent, not independent as a person, and shares the operator, the repository and the model family.

## Out of scope (one line each)
- §10.4 L111 says law 18 "rests on one case (CON-0168)"; the copy records two cases.
- §10.2 L140 glosses CON-0080 as "gaps in rules"; it is the contract gap operator.
- §8.11 L20 cites §5.7 C1 as "closure needs the deliverable and the lifecycle", the pre-restatement wording.

## Files opened (all read-only)
- **Commission folder:** `…/06-theory/manuscript/review/CONSOLIDATION-S0453-S0477/` COMMISSION-A.md, REVIEWER-NOTE.md, SCOPE.md.
- **Methodology:** `…/03-methodology/REVIEWER-INSTRUCTIONS.md`, `…/03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`, `…/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- **Copy (`BOOK-UNDER-REVIEW/`):**
  - all 16 files of chapter_04 and chapter_05 named above, read in full;
  - `06-theory/CONCEPT-REGISTER.tsv` (rows found by grep);
  - `06-theory/THEORY-MAP.md` (L70, L95–98, L132–160, L311, L322, L355);
  - `06-theory/manuscript/BOOK-OUTLINE.md` (grep);
  - `tmp/tools/book_search.py` (head);
  - line extracts, by sed, grep or Python, from 08.33, 08.06, 08.10, 01.14 (L322), 09.06 (L205–230), 09.15 (grep), 09.13 (grep), 09.10 (L96, L163), 09.19 (L101, L116–130), 10.01 (L58, L60), 10.02 (L115–128, L140, L143, L147), 08.102, 08.116, 08.119, 09.05, 10.04, 08.07, 08.28, 08.20, 08.45, 08.107, 10.03, 08.29, 01.13, 08.17, 10.05, 00.05, 02.10.
  - One `ls` on a non-existent path, `06-theory/BOOK-OUTLINE.md`, failed; no directory was listed.
- **Lane tools read:** `tmp/tools/undefined_terms.py` (grep for usage), `tmp/tools/inbound_citations.py` (head).
- **Corpus, all on the allowed list:**
  - `CORPUS-ALLOWED.tsv` (awk lookup by ID);
  - S0044 (L1–75), S0040 (all), S0027 (L17, L23–36, L61, L74–83, L99, L111–140, L158, L171–201; grep WP-4B), S0028 (L57, L182), S0026 (L103), S0029 (L3–16, L20–66, L74), S0023 (L5–43, L125–131, L150–155, L166, L168, L196), S0052 (L16, L66, L71, L74, L81, L85, L87), S0079 (L4–5, L20–58, L62, L73–74), S0080 (L4, L8–10, L46–48, L57), S0058 (L49, L51, L80–88), S0129 (L4, L14–15, L19, L34, L87, L94, L147–149, L160).
- **Not opened:** nothing from REVIEWER-NOTE item 5, no `00-access/` file, no git history, no other reviewer's report, and no file outside the list. The harness saved one oversized tool output to `~/.claude/projects/…/tool-results/b0nuyw754.txt`; I did not open it and read the same output from my scratch file.

## Commands run
- `mkdir -p` scratch directory; `cat` of REVIEWER-NOTE, SCOPE, REVIEWER-INSTRUCTIONS, WORKING-INSTRUCTIONS-IN-FORCE and ROLE-CLASSIFICATION-PROPOSAL; `wc -l` on the 16 chapter files.
- `book_search.py` of the copy:
  - `"^# " --max 2000` (to find the section file names);
  - `"S0208"`;
  - `"\bF21\b"`, `"\bF28\b"`, `"\bF13\b"`, `"\bF15\b"`, `"\bF22\b"`, `"\bDB-2\b"`, `"\bP5-3\b"`;
  - `"contract gap|gap operator|CON-0080"`;
  - `"CON-<id>\b"` for 28 IDs;
  - `"^\*\*C10\."`, `"ownership"`;
  - `"Principal Architect|\(PA\)|\bPA\b"`, `"N-10"`, `"\bD-2\b"`, `"S0030"`, `"MO-2|OE-KOS-4"`;
  - `"subject-blind"`.
- `grep` on the copy's register and THEORY-MAP; `grep` on 09.15, 09.13 and the copy's BOOK-OUTLINE; `sed` and `awk` line extracts as listed; Python extracts of named lines from named copy files (one ugrep attempt failed on pattern complexity).
- Check tools, all with `--root <copy>`:
  - `mechanical_checks.py --files <16 files>`;
  - `register_home_check.py`;
  - `undefined_terms.py --help` (it ran the whole-book list on the copy);
  - `undefined_terms.py --no-corpus --scope 04,05`;
  - `corpus_quote_check.py <10 section files of the copy>`;
  - `inbound_citations.py "§4.3 C1" CON-0113 CON-0050 CON-0052 CON-0053 CON-0145 "§5.7 C9" "§5.4 C1" "§5.6 C3" CON-0168 "§4.2 C1" "§5.7 C1" CON-0144 CON-0078 "§4.1 C2"`.
- Corpus reads by `sed`, `awk` and `grep` on the named source files only.

Tool outputs are in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons0453-a/` (bs_*.txt, mech.txt, r1.txt, r2.txt, quote.txt, r3.txt).
