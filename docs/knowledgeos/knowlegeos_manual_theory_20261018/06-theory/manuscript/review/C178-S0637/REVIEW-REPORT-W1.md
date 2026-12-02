C178 REVIEW REPORT

**Starting context (D-T1).** My starting context is the same as at step 1:
- the global and project CLAUDE.md files;
- the git-status snapshot;
- five commit subjects, three of which name C178;
- the reviewer prompt, the MCP tool notes, and the coordinator's step-2 message.

None of these was used for content. The commit subjects only told me that the index row and the map line had been reworded, and I checked both on disk.

I re-read the saved inventory first. Its sha256 is `b9593cc5…6c6f` and matches `SHA256-STEP1-W1.txt`.

**Deviation, disclosed:** I issued one command that contained a glob (`08.168*.md`). It was refused before it ran, and no finding rests on it. Independence here is process independence only, by a reviewer of the same model family.

## 1. Assessment
- §8.172 reports S0637 faithfully on the vote count (I checked it in S0392: 12 support, L103 partial, L204 challenge), on the adviser's standing, and on the lineage of the lens tally.
- Two of its refutations go beyond the evidence:
  - "contradicts F009" is "not shown" only because of an invalid argument about levels;
  - "re-asserts … falsified ten hours earlier" is put under "What does not hold", although it rests on an [Int] ordering with missing premises.
- The largest risk is that refutations get stated more firmly than the homes support. This happened before in this span (C175 W-02).

## 2. Findings

| W-nn | Sev | Type | R/N | §10 class | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|---|---|
| W-01 | high | theory defect | N | other (invalid step) | C1 "Enforcer, not boundary": "contradicts F009 directly" not shown, "statements at different levels" | F009: "The Kernel is a **domain boundary, not a component.**" (S0611 L45, at §8.158.2). S0392 L35: the Kernel is the enforcement mechanism, "not the boundary itself". Both statements are about the Kernel, which is exactly the common object §8.156 C2's definition requires. Both answer what the Kernel *is*, so they are at the same altitude, and S0619's altitude relief (§8.160 C2) does not apply. | A contradiction in words about the Kernel. It dissolves only if F009's "boundary" means "a set of rules and invariants" (S0611 L54–55), a homonym under which sense (a) (§8.102 C1) covers both readings [Int]. Restate the title, C1, index row and map line. | index row 187; THEORY-MAP L346; §8.174 L20 unaffected |
| W-02 | high | theory defect | N | other (stronger than evidence) + dropped qualifier | C1 "Re-asserting…", .1(3), .6 4th entry: "does not hold", "by content not holding" | (i) The precedence needs S0364 to come before S0370 by content; the draft cites no content basis for that step. (ii) That S1-F016's source is S0370 is uncited. (iii) The book does not order texts by filename stamps, "deciding neither" (§8.157 C3), so "later" and "earlier" both fail to be shown. (iv) The draft's own rival record says "without addressing" would then stand. (v) The scope of the falsification, "as a default" (§8.167 C1; §8.94 C1), is dropped. | "Not shown either way" [Int]. Withdraw the .6 entry. Carry the falsification's scope. Cite §8.157 C3. | same |
| W-03 | normal | theory defect | R | dropped qualifier | Title, C1 header, index row, map line, .1(1): "no line of evidence", "not evidence" | The body says "one line". §8.102.3 says "convergence counted from one line of lenses". §8.33 C3 says "one voice". | "One line, not fourteen". | index row, map line |
| W-04 | normal | theory defect | R | home misapplied | C1 "supersession is not admitted (§9.13 L52; T9-21)"; .4 "T9-21 (supersession)" | T9-21 covers O1's kinds: registration, link, retirement, establishment and declassification. §9.13 L52 lists supersession separately. §8.102 C2's home is CON-0175. This is the third repeat: C175 W-05 and C177 W-07 already dropped T9-21. | CON-0175 (open). | none |
| W-05 | normal | omission | R | missed home | The contestation half of "Supersession/contestation (if separate lifecycle)" (S0392 L625) is not mapped | CON-0211 (provisional; mark against suspension, C175 X-2 row). The homonym "KnowledgeContested" against g1's "contested" is at §8.102 C2. | Map it to those homes. | none |
| W-06 | normal | theory defect | R | home misapplied | Fact 10 "agrees in direction with … §8.86 C5" | §8.86 C5 is about mechanism confidence against epistemic confidence, not identity authority. In D, entries' identity is content-derived (§9.16 L93), and who assigns an item's identifier has no field in D (§8.95 C3; §8.102 C3). | In direction for entries; no counterpart for items. | none |
| W-07 | normal | omission | R | missed home | "Three independent arrivals" is cited to §8.06 C1 only | The settled homes for this Session-1 pattern are §8.157 C1, §8.156 C1 ("not shown independent" is the book's form) and §8.160 C2 (a refinement within one line). §8.06 C1 does not carry the phrase "a presumption of shared lineage". The earlier-use search used two terms only. | Cite §8.156 C1 and §8.157 C1. | none |
| W-08 | normal | omission | N | other (contribution not integrated) | The maximum bound and the "third equilibrium statement" (S0637 L94–96) are in .2 but not in C1; the God Service risk (L34; S0392 L137) is absent | S0392 L638–648 is itself "**Unresolved**". The homes are §8.102.3 ("(A) against itself"), §8.102 C2 ("God Aggregate"), §8.158 C1 (S0611's equilibrium disputed in its own file) and §8.87 C5 (a must-never that a refuse-all kernel meets). | Add a bullet. | none |
| W-09 | normal | omission | R | missed home | Contradiction detection's first entry into a must-own list, and the reference/content split (L89–91, L129, L138), recorded at .5 as "records" | The homes are §8.102 C4 (S0392 L495 CORE; four kinds, three with counterparts), §8.92 C5, and §8.169, now settled. My inventory item 13 shows these as S0637's additions, so calling them restatements is a finding under §2 step 3a(5). | Map them in C1. | none |
| W-10 | normal | omission | N | other (derivation not drawn) | "Three exhaustive branches" (S0637 L66) is not tested | Within D there is a fourth answer: for the admitted kinds, CE* evaluates over the record and no owner is needed (§8.102 C2; §8.87 C4). | "Exhaustive" not holding within D [Int]. | none |
| W-11 | normal | other (role) | N | other | C1 roles: "the mappings, supporting/viewpoint" | The mappings of S0392's member list are mappings of a design candidate, so application under rule (A) (precedents C174 W-10, C175 W-13, C177 W-11). The ordering and lineage verdicts assert nothing about D, so they are records of the estate. | Retag both. | none |
| W-12 | normal | theory defect | R | dropped qualifier | .1(2) "they are one conversation"; .1(3) "The book found…" | Both state an [Int] or "not shown" result as fact. | Carry the qualifiers. | none |
| W-13 | normal | other (administration) | — | other | W10, WINDOW-NOTES, header, References | Five problems: (1) the W10 record lacks T9-21, CON-0175, CON-0211 and F24, which the draft reached; none of them constrained it. (2) WINDOW-NOTES reports R2 tier D as 19; CHECK-REPORT reports 21. (3) The header's line "§8.169 … not cited" is stale since C175 settled. (4) The header's list of sections cited as settled omits §8.06, §8.17, §8.31, §8.33, §8.86, §8.156 and §9.13. (5) The References give S0637 as "L1–157"; the file has 158 lines and no final newline. | Record and correct. | none |
| W-14 | normal | theory defect | R | home misapplied | Projection "with a reason in the book (CON-0260)" (title, index, map) | The reason is at §8.17, as cited at §8.31 (§8.158 C1). CON-0260 is PROVISIONAL and a definition plus a norm. The sense of S0392 L622 is not shown to be the book's; S0617 already names a "fifth sense". | Cite §8.17 and §8.158 C1; say "in direction". | index row, map line |
| W-15 | normal | source defect | — | other | S0637 L1 against L46 against L136–137 | The draft records the conflict between L1 and L46, but not L137's "only dissent". The theory relies on nothing here. | Add to .2. | none |

**Counts:** 15 findings: 2 high, 13 normal, no critical. R 8, N 5, other 2. One role-tag finding (W-11).

## 3. Concept verdicts
- §8.172 introduces no new concept.
- **C1:** PROVISIONAL for the vote, lineage and adviser readings (faithful and supported within the estate). Two parts are **INVALID as stated**: the non-contradiction with F009 (W-01), and the precedence entered under "What does not hold" (W-02).
- **§8.172.3 by source (S0637):** faithful except for W-08, W-09 and W-10.

## 4. Coverage (against my inventory)

| Item | Status | Item | Status |
|---|---|---|---|
| 1 Design of the test, "independent framings" | COVERED | 9 Confidence fact | COVERED |
| 2 Lifecycle question | COVERED; "exhaustive" MISSING (W-10) | 10 Facts 10 and 2 | COVERED; home misapplied (W-06) |
| 3 Count error | COVERED in part (W-15) | 11 Three evidence bases | COVERED |
| 4 Three arrivals | COVERED; homes missed (W-07) | 12 Re-assertion | DISTORTED (W-02) |
| 5 Enforcer against F009 | DISTORTED (W-01) | 13 Contradiction detection, reference/content split, projection | MISSING, MISSING, COVERED (W-09, W-14) |
| 6 Member lists | COVERED (role W-11) | 14 God Service; branch (c) against F014; lens roles | MISSING; MISSING; JUSTIFIABLY EXCLUDED (§8.102.3) |
| 7 Conditional exclusions | COVERED in part; contestation MISSING (W-05) | 15 Epistemic Context | OPEN (§8.102 C2), in .2 only |
| 8 Maximum bound | MISSING (W-08) | | |

- **Reconstruction (8.172.2):** faithful and free of book homes, and it closes with Across. It lacks the God Service, the reference/content split, and L137.
- **Unhomed contributions:** none; every item has a home. No new topic or fork.

## 5. Next steps, in dependency order
1. W-02: restate the precedence as "not shown"; withdraw the .6 entry; cite §8.157 C3 and §8.167 C1. Done when no sentence says the precedence "does not hold".
2. W-01: restate the F009 reading. Done when the title, index row and map line agree.
3. W-03, W-12, W-14: fix the restatements in the title, .1, index and map.
4. W-04 to W-10: correct the homes and mappings.
5. W-11: retag the roles.
6. W-13 and W-15: records.

## 6. Limits
- I did not open Ch. 8's TODO.md, 08.99-change-log.md, or any S0392 line beyond the consulted ranges, so I could not check S0637's "~line 762".
- Not verified: the gate count (15 of 25), the similarity figure (14.7%), and the reading itself.
- I read the homes in part, by targeted reads.
- I did not attempt independence or minimality tests; C1 introduces no primitive.

---
## Appendix

**A. Part B (C1, the only qualified claim).** I checked by hand before reading the tool's flags.

| Body sentence | Qualifier | Verdict |
|---|---|---|
| "Agreed in sense (a) of admission…" | in sense (a) | inside |
| "*Not 'the strongest evidential design'; one line…*" | (header: "no line") | inconsistent (W-03) |
| "*Not shown independent; a presumption of shared lineage*" | not shown | inside |
| "*'Contradicts F009 directly' not shown.*" | not shown | inside (but invalid, W-01) |
| "On that reading S0392 precedes … could not address it." / "by content not holding" | [Int], "only" | outside: a refutation (W-02) |
| .6 "by content it precedes the falsification [Int]" | — | outside (W-02) |
| .1(2), .1(3) | dropped | outside (W-12) |
| index row and map line: "no line of evidence"; "(CON-0260)" | — | outside (W-03, W-14) |

Part A reported 0 flags. The tool found none of the 4 drops I found by hand.

**B. Homes checked (C1).** These say what the draft claims for them: §8.102.3; §8.33 C3; §8.93 C5; §8.88, §8.92 and §8.102 lineage; §8.102 C1 and C2; §8.160 C2; §8.95 C4 (sense (a)); §8.158.2 (S0611 L45); §9.13 L52; §8.158 C1; §8.102 C3; §8.87 C4; A1-recognized; THEORY-MAP L7. The rest are findings: §8.06 C1 (W-07), §8.156 C2 (W-01), §8.94 and F016 (W-02), T9-21 (W-04), §8.86 C5 (W-06), CON-0260 (W-14).

**C. Precedence argument, step by step.**
1. S0392 L1302 = S0364 L7. Justified (§8.102 lineage).
2. Therefore S0392 comes before S0364. [Int]; rival recorded.
3. S0364 comes before S0370. No premise cited.
4. S1-F016's source is S0370. Not cited.
5. Conclusion. **Inadequate: premise missing.** The falsifier of "one line" is adequate; no challenge was recorded for the F009 reading.

**D. X-2.** All five rows of C177 are consistent; I checked each phrase at its home. C175's CON-0211 row is also consistent. The rows of C174 and C176 cite homes §8.172 does not cite.

**E. R2.** All 21 tier-D words are ordinary or defined in use (enforcer by §8.102 C1; device by W8). No defect.

**F. R3.** `inbound_citations.py "§8.172 C1"` found 0 claim citations and 4 section-only lines: §8.173 L3 (administrative) and §8.174 L19, L20, L34 (unaffected). Its 87 "concept" lines are CON-0260's own citations and are unaffected.

**Files opened:**
- C178-S0637/: BRIEF-W1-STEP2.md, STEP1-INVENTORY-W1.md, SHA256-STEP1-W1.txt, W10-DEPENDENCY.md, WINDOW-NOTES.md, STAGE-EVENTS.tsv, COPY-LIST-STEP2.txt, CHECK-REPORT.md.
- SETTLEMENT.md of C174, C175, C176 and C177.
- chapter_08: §8.172 and §8.102 in full; targeted reads of §8.06, §8.33, §8.86, §8.87, §8.88, §8.92, §8.93, §8.94, §8.95, §8.144, §8.149, §8.156, §8.157, §8.158, §8.160, §8.167, §8.168, §8.170 and 08.00-index.md.
- chapter_09: TODO.md and 09.13 (L52).
- THEORY-MAP.md, CONCEPT-REGISTER.tsv (3 rows), ROLE-CLASSIFICATION-PROPOSAL.md (grep).
- CORPUS-ALLOWED.tsv (one fixed-string grep).
- S0392 at L35–477 (verdict lines), L618–672, L746 and L1270–1276.

**Commands:**
- sha256sum and head/wc/cat on the files above;
- copied the copy list to scratch, line by line;
- grep, sed and awk on the named files;
- `inbound_citations.py --root`, `undefined_terms.py --no-corpus --scope 08.172` (its count was not comparable) and `qualifier_check.py --section 08.172`, all in scratch;
- one glob command, refused before it ran.

No git history and no edits.
