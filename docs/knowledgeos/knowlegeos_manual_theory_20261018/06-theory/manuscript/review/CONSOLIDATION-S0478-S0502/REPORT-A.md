CONSOLIDATION S0478–S0502: REPORT A

**Starting context (D-T1).**
- **Given to me:** a global user CLAUDE.md (Anthropic SDK notes), the project CLAUDE.md and the project .claude/CLAUDE.md (PublicDigit engineering rules), a git status snapshot (branch election-flow-updated, many modified files) and five recent commit subjects (EKS-103, knowledgeos consolidation S0478–S0502 frozen copy, access record entries), plus the agent system prompt.
- **Use:** none of it was used as evidence. I used the CLAUDE.md files only to stay read-only. I noticed that the book itself cites "CLAUDE.md 'model integrity'" (§8.6 C1). I did not rely on that.

**Access deviations, all minor (A6). None reached item-5 files.**
- (a) I ran `ls` on the copy root and `ls -la` on the consolidation folder. The second listing showed the names of the other commissions; I opened none of them.
- (b) One `wc -l` used a brace glob over the copy's chapter_06 files.
- (c) Before my first R2 run I called `undefined_terms.py --help` without `--root`. The tool ignores `--help`, so it ran over the working book. Its output went to /dev/null and I never saw it. R2 was then rerun on the copy.
- No git history, no 00-access files, no working chapter, map, register or outline files were opened.

## Summary (15 lines)
1. Ch. 6 and §8.1–§8.9 hold up against their sources on every quotation I sampled. The quote tool found all 305 marked quotations, and I spot-checked about 120 cited lines by hand.
2. The proofs check out: §8.6 C2 (symmetric difference), §8.6 C3 (R ⊆ F), §8.6 C4 (both LR counterexamples recomputed: 50 and 0.667), §8.7 C3 (Galton–Watson), §6.1 C3 (the lattice) and §6.7 C7 (fibres).
3. **No critical findings.**
4. **High: the register status does not match the recorded meaning.** CON-0119 and CON-0122 carry INVALID, but their meaning column now records the *valid* restated core.
5. **High: two rows need re-grading under W11.** For CON-0085 and CON-0086 the recorded fault is scope or support, not a demonstrated defect, so I propose PROVISIONAL. §10.2 even uses CON-0085 as a grid criterion while it is labelled INVALID.
6. Normal: a broken address, "§6.12" at §6.4 L5. It should be §6.2.
7. Normal: §6.4 C4 misdescribes CON-0076. The component rule has no lifecycle condition.
8. Normal: one source anchor is off by a line. G-3 is at S0028 L210; L211 is G-4.
9. Normal: §6.6 C5 and §6.6.3 are stale against §9.20.7 and the Principal's 2026-11-02 ruling on F13, as §9.20 reports it.
10. Normal: §8.9 C2 says the E_ρ(o) definition is "used verbatim in §8.11 C7 and in the register". §8.11 C7 has no wording of it, and the register paraphrases it. The pointer is stale.
11. Normal: the forward-use notes in 06.00 and 08.00 are incomplete; this is a sequence-order matter.
12. Normal: the §8.2 index row still names the invalid "three kinds"; one antecedent ("trio") is missing; one reference row (S0913) is missing; the CON-0128 meaning says "only"; two register basis pointers are stale.
13. No section in my scope carries role tags (these sections predate W8). I propose roles for all 44 concepts below.
14. Mechanical checks: R1 found 0 flags. mechanical_checks found 2 unresolved references (A-03; §0.5.2 is S0164's own section number, which is acceptable). I judged all R2 candidates (Appendix B).
15. **Largest risk:** the register's INVALID rows. Their meaning column has drifted to the restated forms, so a status re-grade could be applied to the wrong text.

**Process independence:** I am process-independent of the Professor and of reviewers B–F. I saw none of their reports. I share a model family and the estate.

## Findings
*R3 lines come from `inbound_citations.py --root <copy>`.*

| ID | Section | Finding | Sev | Evidence | Correction | R3 lines → disposition | Resolved when |
|---|---|---|---|---|---|---|---|
| A-01 | register CON-0119, CON-0122 (§8.4 C1, §8.5 C3) | The status is INVALID, but the meaning column records the valid core: CON-0119 records "two axes", CON-0122 records "weakens reliance in its document; no error rate…". As recorded, each row shows no defect. | high | §8.4 L15/L55 and §8.5 L33/L82 tag the *as-stated* forms as invalid; history column (C9, C10) | Restore the as-stated meanings (the three-class scheme; the 11-of-12 interval) and give each valid core its own ID, as was done for CON-0164/0166/0172/0176. Alternatively, re-grade with a W11 note. | §8.4 L15, L55; §8.5 L33, L82 → keep. Register L120, L123 → change. MAP L321 → keep; MAP L325 → recheck. | Every row's meaning matches its status |
| A-02 | CON-0085 (§6.2), CON-0086 (§6.3) | The INVALID status rests on scope or support. CON-0085 as stated is a necessary condition, and §6.2 C1 itself says the applications are consistent with it. CON-0086 is weakened by its own source to n=1, and its rival readings are open (C7). | high | §6.2 L14–24; S0033 L29 (checked); S0034 L31–33 (checked); §10.2 L20, L25, L60–62 use CON-0085 "≥ 1" as a test | Re-grade both to PROVISIONAL with a W11 note. Scope CON-0085 as "a necessary condition, not a decision rule". | §6.2 L24; §6.3 L13; §8.21 L20, L177, L184; §10.2 L20; §4.3 L31; register L86–87; MAP L84, L89; OUTLINE L134–135 → update the status words | Statuses and inbound status words agree |
| A-03 | §6.4 L5 | "what §6.12 found missing". No §6.12 exists; the sufficiency gap is §6.2 C1. | normal | mechanical_checks: unresolved | Change to "§6.2 C1". | none | — |
| A-04 | §6.4 C4 L41 | "agrees with … CON-0076 in using lifecycle and independent exercise". CON-0076's three conditions (exercised once; by someone other than the originator; a pattern from ≥ 2 instances) contain no lifecycle condition. | normal | §1.8 L27; S0028 L142 (checked) | "It shares only independent exercise (condition 2); S0036 adds lifecycle and an own invariant." | CON-0076 inbound: §1.8 L27, §5.3 L42, §6.1 L34 → keep | — |
| A-05 | §6.1 C7 L89; refs L107 | "[G-3, L211]": G-3 "No second adopting product" is at S0028 L210. L211 is G-4, "No second runtime adapter". | normal | S0028 L210–211 (checked) | Change to L210 and add L210 to the reference row. | §6.1 C7: T6-05 → keep | — |
| A-06 | §6.6 C5 L62; §6.6.3 Q2 | "the map already lacks an attribute table (F13); this is input to it" is stale. §9.20.7 classifies the F13 attributes, and the per-item table was retyped by the Principal's ruling of 2026-11-02 ("F13 and F37 not decided by it"; §9.20 L170). | normal | §9.20 L118–124, L132–152, L170 | Add a forward note. Read CON-0140 as questions about an estate artifact (a harness file), not as 𝒮 item attributes. Mark Q2 "partly answered, §9.20.7". | register L141 (meaning: "candidate attribute list (F13)") → amend; MAP L383 → keep | — |
| A-07 | §8.9 C2 L39 | "used verbatim in §8.11 C7 and in the register". §8.11 C7 (L68–70) has no E_ρ(o) wording, and the register paraphrases. Per REVIEWER-NOTE item 7, this is a stale pointer, not missing content: §8.9.4 L104 records that three wordings were "replaced by one definition". | normal | §8.11 L68–76; register CON-0151 | "§8.11 C7 is an instance of ground (g2); the register restates the definition." | 17 claim lines (§8.10 L15, L55; §8.11 L16, L68, L70, L99; §8.12 L30, L102; §8.27 L19; T8-03; MAP L151, L154, L346; OUTLINE L153; 08.00 L162; 08.99 L51; register) → keep | — |
| A-08 | §6.4 C3 L33 | "S0039 found the same trio …": "trio" has no antecedent in §6.4. | normal | S0037 L239 "methodology trio"; S0039 L202 | "the three methodology documents (S0037 L239; §8.1, lesson 2)" | §6.4 C3: 8 claim lines → keep | — |
| A-09 | §6.6 C6; refs | Cites S0913 L1351–1375, but no reference row exists. | normal | S0913 L1351–1366 (checked: CanObserve … CanExecute) | Add the row. | none | — |
| A-10 | 06.00 L23; 08.00 L152 (sequence) | Forward uses by address not listed in the notes. Ch. 6: §6.3 C4 → §8.1; §6.4 C2/C3 → §8.2, CON-0059; §6.5 C4 → CON-0141; §6.6 C1 → §9.5; §6.6 C7 → §8.6 C1; §6.7 → §8.8 C2, §8.9 C9, §9.6. Ch. 8: §8.6.2 → §8.10 C7; §8.7 C2 → §8.19 C27; §8.7 C3 → §8.20 C19; §8.9 C2 → §8.10 C5, §8.11 C7. All targets exist (checked). | normal | grep of target headings | Extend both notes. | none | — |
| A-11 | 08.00 L18 (row 8.2) | Names "three kinds of duplication" (CON-0106, INVALID), not the restated form (CON-0164). | normal | §8.2 L31, L51 | "duplication by standing × recorded supersession (CON-0164)" | none | — |
| A-12 | register CON-0128 | "LRs multiply **only** under conditional independence" is false; independence is sufficient, not necessary. Counterexample (mine): P(·\|H) = (.45, .15, .15, .25), P(·\|¬H) = (.2, .2, .2, .4). Each marginal LR is 1.5, the joint LR is 2.25 = the product, and the observations are dependent. | normal | §8.6 C4 L67 (correct: "holds when") | Replace "only under" with "under (sufficient)". | 34 concept lines → keep (sections use the correct form) | — |
| A-13 | register CON-0072, CON-0075 basis | "(C5)" points to the wrong claim. The formal reading is §6.1.2; the ordinal distance is §6.1 C3. | normal | §6.1 | Fix the claim pointers. | none | — |

**Appendix A (normal, lower priority):**
- (i) §8.5 C9 L128 says "four of this window's sources". S0052 was read in window C9 (refs L156), so read "of this work item".
- (ii) §8.1 L42 cites "Rulebook v1.3 §6" while v1.4 is in force. Possibly stale; I could not verify, because the Rulebook is not in my file list.
- (iii) §6.5.2 L29 says "'the reason lives in' is not yet an operational test". L30 gives an operational reading (Int), which §10.3.2 uses as R-a and in which §10.3 splits "preserves" into "enforces for another" and "respects". Add a forward note.
- (iv) LCOM4 is used at §6.7 L68 and defined at L70 (Ext); move the Ext line before its first use.
- Out of scope, one line: THEORY-MAP L162 (F10) says "dissolved, §6.1 C3"; the dissolution is §6.1 C2.

## Concept verdicts and proposed roles
*V = validated, P = provisional, I = invalid. "Second verdict" = my independent verdict on a VALIDATED row.*

| ID | Verdict | Proposed status (INVALID rows) | Reason | Role |
|---|---|---|---|---|
| 0072 | V | — | Src L29 checked; formal reading Ded | core (premise of §6.1 C1; §10.2 candidate 8) |
| 0075 | V | — | Boolean lattice; [0,1]² under product order is a lattice | supporting (notation) |
| 0087 | V | — | Src L111, L118 checked; limit stated | supporting (lens) |
| 0089 | V | — | Canon's conditional, L72 checked | core (premise, §10.1 L12) |
| 0102 | V | — | Src L241 checked; stated/held/enforced coherent | core (§10.3 status "held by convention") |
| 0104 | V | — | S0039 L133 checked | supporting (example of §3.8) |
| 0108 | V | — | Ded sound for blocking enforcement | supporting (lens; §9.5 home) |
| 0147 | V | — | Two conditions follow | core (§10.4 L21–24 typing) |
| 0176 | V | — | (a)–(c) checked | supporting (kernel-law reading Hyp) |
| 0103 | P | — | One source; history ≠ structure; A-04 | supporting (lens) |
| 0132 | P | — | One line; operational reading Int | core (§10.3 R-a, relations) |
| 0140 | P | — | One source; stale framing, A-06 | supporting (lens) |
| 0172 | P | — | = §1.10 + §1.16.6 | supporting (example) |
| 0073 | I | INVALID | Non-exhaustive, a demonstrated defect (source's own UNCLASSIFIED case, L101) | supporting (notation) |
| 0074 | I | INVALID | Refuted ('2/3', L131; tiers incomparable) | supporting |
| 0085 | I | **PROVISIONAL** | Fault is scope (no sufficiency), not a defect of the "only if" form (A-02) | supporting (method; §10.2 grid) |
| 0086 | I | **PROVISIONAL** | Fault is support (n=1, source's own downgrade) and open rival readings | supporting |
| 0088 | I | INVALID | Refuted clause "the gap is the binding" | supporting |
| 0133 | I | INVALID | Novelty refuted (ARCH-INV-1, §1.14.2); the content is true. Basis column should state this. | record of the estate (instance) |
| 0134 | I | INVALID | Refuted ("no key whitelist", S0073 L77; quote tool found it) | application (BC-7) |
| 0139 | I | INVALID | Refuted ("never copies") | supporting |
| 0146 | I | INVALID | Refuted (singleton fibres) | supporting |
| 0120 | V | — | Src + Int; procedure follows from search-miss ≠ absence | supporting (method) |
| 0121 | V | — | Practice of one line, checked (S0055 L26) | supporting (example) |
| 0126 | V | — | Proof checked | core (proved result) |
| 0127 | V | — | Proof checked under R ⊆ F | core (§10.1–§10.3) |
| 0129 | V | — | Sufficient condition, proof checked | supporting |
| 0058 | V | — | Method fidelity L40–41, L62; asymmetry is Ded; accuracy rests on T8-01 | supporting (method) |
| 0059 | V | — | Lexical ≠ semantic (Ded) plus one instance | supporting (lens) |
| 0060 | V | — | Hazard definition; instance L77–80 checked | supporting (lens) |
| 0125 | P | — | Completeness and orthogonality not shown | core candidate (§10.2) |
| 0128 | P | — | V once A-12 is fixed (standard probability) | supporting |
| 0130 | P | — | Theorem right; premise unmet | supporting |
| 0141 | P | — | Lemma for one mechanism | core (§10.3, §10.4 R20) |
| 0150 | P | — | Scoped; two instances, one estate | core (§9.18) |
| 0151 | P | — | Restated definition; A-07 | core (F32, F35) |
| 0152 | P | — | One stated norm | record of the estate (Hyp line) |
| 0164 | V | — | Classification decides RC-9; trivial cases pass | core (§10.1 L62, §10.2 L151) |
| 0166 | V | — | S0045 L21–25 checked; grouping sound | supporting |
| 0106 | I | INVALID | Overlap shown: S0038 L156 vs L222 (checked) | supporting |
| 0112 | I | INVALID | "Prevented" circular as evidence of benefit | supporting |
| 0119 | I | INVALID (as stated) | Classes overlap; but see A-01 | supporting |
| 0122 | I | INVALID (as stated) | 13 rows (checked), purposive sample; but see A-01 | supporting |
| 0076 (second home) | use correct in §6.1 C1 and C5 | — | Misused in §6.4 C4 (A-04) | — |

## Coverage (pointers and TODO rows)

**Pointers from my sections:**
- F22 and F4: decided (MAP L498, L126); §6.5 records this. Resolved.
- F10: open (normative, ARB; MAP L162).
- F14: answered by RESEARCH-PURPOSE (MAP L135).
- F13: partly answered at §9.20.7 (A-06).
- F18, F25, F32, F35: open (MAP L137, L144, L151, L154).
- K3/K4 (§9.6.6a): "not a case", held in §6.6 C2 and §8.9 C7.
- §6.5.4 Q1 (owns/preserves as a kernel test): partly answered at §10.3.2.
- §6.7.3 Q2 (partition and typed relations): partly answered at §10.4 L21–24.
- §6.5 C2 → §9.6.7: exists.
- §6.4 L5 "§6.12": stale (A-03).
- DB-2 and DB-4: decision briefs; their status cannot be checked from my files.

**Ch. 6 TODO:**
- T6-01: open. "Principle/Form" gives no hit.
- T6-02, T6-03: partly answered at §6.3 C2, as recorded.
- T6-04: open (no hit).
- T6-05, T6-11: closed.
- T6-06: open (Ch. 3 not read).
- T6-07, T6-10: merged (M7, M8); not checked.
- T6-08: open (R-42 appears only at §2.8.8).
- T6-09: open.

**Ch. 8 TODO:**
- T8-01: open ("raw record" appears only in §8.1).
- T8-02: open (blind sets appear only in §8.6).
- T8-03: open (F35 undecided).
- T8-04: resolved 2026-10-27, as recorded; the decision record was not opened.
- T8-05: open.
- SEQ-0013: resolved (08.00 L3 checked).

**Index rows:**
- 8.1–8.30: claim numbers, concept IDs and status words match their sections and the register (script check).
- Content checked by reading for 8.1–8.9 only (A-11).
- All 135 rows pass the form check. 8.99 is the change log (W4).

**Summaries and carry items:**
- Whether a Ch. 6 summary, or Ch. 8 block 1, is due cannot be decided from my files, because K3's due rule is not in the index. Both chapters are in rotation, so a summary written now could be checked now (Int).
- Carry item 6: I could not identify the question from my files, so I report no dependency.

## Coverage of sections

| Section | Coverage |
|---|---|
| Ch. 6: 06.00, 06.01–06.07, 06.99, TODO | read in full |
| §8.1–§8.9 and Ch. 8 TODO | read in full |
| 08.00 | L1–12, L17–46, L47–50, L151–168 read; other rows checked for form by script |
| §8.10–§8.30 | headings, tags and specific lines only (B's and C's sections) |
| Ch. 6 / Ch. 8 source checks | sampled about 120 cited lines; not every cited line |

**Appendix B: R2 judgements** (scope `06,08.00-08.09`, 3 tier A and 230 tier D candidates).

*Tier A:*
- ASD-001: an identifier in index row L116 (outside my rows); glossed in its own section, not checked.
- LCOM4: defined two lines after first use (Appendix A iv).
- SB-1: glossed by context ("a safeguard"); an optional gloss is enough.

*Tier D, by judgement:*
- **Finding:** trio (A-08).
- **Defined in place:** dependency-identifiable, harnesse(s), novelty, demonstration, eligible, clearance, high-grade, lexical, self-counted.
- **Standard technical sense, no gloss needed:** within-rater, binomial, likelihood, purposive, replication, intersection, ratio, denominator, magnitude, estimable, multiply, regression, erratum, snapshot, anti-corruption, subdomain, tactical, node, query, string, hierarchy, mutation (estate term, quoted), settlement (lane term).
- **Compounds clear in context:** document-local, class-wide, write-capable, unauditable, untruncated, over-reading, software-boundary, counter-practice, self-check, look-alike, unindexed, trade-off.
- **Tool stemming artefacts of ordinary words:** ambiguitie, rediscoverie, breache, serie, searche, classifie, identifie, reache, themselve, taxonomie.
- **Ordinary English, no definition needed:** blurred, complicate, difficulty, endorsement, tenth, transferred, attempting, confined, confounded, designer, diligence, downgraded, healthy, inconsistently, misplacement, organized, unattainable, vendor, lawfully, little, maker, colliding, comparative, partner, reordering, upper, grain, harm, repeatedly, reusability, rise, accidental, outward, generalise, rejecting, truthfulness, vary, blindness, broke, convergent, exposed, plainly, generalize, predict, sweep, unattested, underdetermined, validating, hazard, plausibly, renumbering, repetition, undated, large, flat, calibrated, permitting, showed, scheme, around, containing, identify, arrow, estimated, offered, sample, likely, sufficiently, adequate, really, reproducible, absolute, disclose, protected, truthful, headline, signal, demonstrated, good, conclude, ready, brief, posed, inconsistency, supply, authored, evolution, equivalent, followed, combined, lead, lesson, bearing, conceptual, contradicted, annotation, explain, hard, harness, classified, estimate, better, resting, caveat, miss, restored, disclosure, look, refusing, falsified, separated, dated, holding, adopting, memory, someone, updated, accepting, directly, selected, happened, missed, whatever, worked, gaps, violation, opposite, reconstruction, claimed, original, even, figure, well, local, draw, restricted, producing, protect, weight, provide, though, generated, created, fourth, evaluated, declare, repository, material, called, placed, together, cost, nine, merged, something, govern, refutation, comparison, share, admit, unless, said, maps, exactly, plain, place, above, come, leave, changed, rest, still, because, endorsement.
- **Also used in scope, first used elsewhere:** AD-1, Tier-1, BRM-1 are glossed where they are used (§6.3 C7, §6.1 C4, §8.1).

## Files opened

**Folder files:**
- REVIEWER-NOTE.md, COMMISSION-A.md, SCOPE.md
- 03-methodology/REVIEWER-INSTRUCTIONS.md and 03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md
- review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md (first 80 lines)
- CORPUS-ALLOWED.tsv

**Copy, read in full:**
- chapter_06: 06.00, 06.01–06.07, 06.99, TODO
- chapter_08: 08.01–08.09, TODO

**Copy, read in part:**
- 08.00 (lines as stated above)
- 08.10, 08.19, 08.20 (heading greps)
- 08.11 (L68–76, grep)
- 08.12–08.30 (read by the row-check script)
- 09.20 (L1–8, L92–96, L118–172), 10.03 (L40–75, L235–239), 01.08 (L20–32)
- THEORY-MAP (rows L78, L126–162; via book_search)
- CONCEPT-REGISTER (44 rows)
- tmp/tools/book_search.py (head)

**Working-lane tool code (grep or head only):** undefined_terms.py, mechanical_checks.py, corpus_quote_check.py, inbound_citations.py.

**Corpus (cited lines only):** S0025, S0028, S0030, S0031, S0033, S0034, S0035, S0036, S0037, S0038, S0039, S0041, S0045, S0051, S0052, S0055, S0913.

**Item-5 files reached:** none.

## Commands run
All tool outputs are in /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-S0478-S0502/A/

1. Listings and finding file names: `ls -la` on the consolidation folder; `ls` on the copy root; greps of the copy THEORY-MAP and CONCEPT-REGISTER for chapter_06 and 08.0x file names; `ls -la` on named files; `wc -l` (once with a brace glob, deviation b).
2. `register_home_check.py --root <copy>` → r1.txt
3. `undefined_terms.py --help` without `--root` (deviation c; output to /dev/null)
4. `mechanical_checks.py --root <copy> --files <21 files>` → mech.txt
5. `corpus_quote_check.py <21 copy files>` → quote.txt
6. `undefined_terms.py --root <copy> --no-corpus --scope 06,08.00-08.09` → r2.txt
7. `inbound_citations.py --root <copy>` on 30 concept IDs → inbound_concepts.txt
8. `inbound_citations.py --root <copy>` on "§6.4 C4", "§6.4 C3", "§6.1 C7", "§6.6 C5", "§8.9 C2", "§6.1 C2", "§6.4 C1", CON-0122, CON-0119, CON-0128, CON-0085, CON-0086, CON-0076, CON-0103, CON-0140 → r3.txt
9. Copy `book_search.py`: "--help", "F13\b", "CON-0076", "T6-0[1-9]|T6-1[01]", "Ambiguous", "T8-0[1-5]", "raw record", "trigger.{0,20}gate|gate.{0,20}trigger", "R-42", "blind.set|blind set", "Principle/Form|Principle_Form", "PKS → product|PKS → Product", "three-level rule|subsystem to a (repository )?root", "evidence placement|where evidence (is to )?live"
10. sed and grep on the named copy files and corpus lines listed above; the awk extraction of register rows → concepts.tsv
11. Local Python scripts (scratchpad/scripts/rows.py and an inline form check) over the copy's 08.00, its sections and the register
12. Mental and hand arithmetic for the LR examples and S0055's row count (13)

Nothing in the repository was edited.
