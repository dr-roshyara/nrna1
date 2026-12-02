C185 REVIEW REPORT

**Starting-context disclosure (D-T1).** I was given these instruction files: my global user CLAUDE.md, the project CLAUDE.md and the project .claude/CLAUDE.md, and the reviewer system prompt. I used only the reviewer system prompt, for the read-only and access limits; nothing from the others entered a finding. I was shown a git status snapshot and five recent commit subjects. I did not use them, except that the draft's commit `eb7f6a846` also appears in STAGE-EVENTS. Other injected text: the coordinator's message and MCP and attribution text; only the coordinator's message was used. **Inventory check:** STEP1-INVENTORY-W1.md has sha256 `bfff2bb4…aa16`, which matches SHA256-STEP1-W1.txt. I re-read it first.

## 1. Assessment
- The section's mappings to §8.105, §8.109 and §8.40 are mostly faithful, but three verdicts go wrong. The withdrawal counter-correlate is mapped to D's `ewdr`, a homonym that §8.177 v2 had already settled. "Not the strongest candidate" is refuted by a trivial-case argument the source does not invite. Evidence "neither referent nor assertion" is read as a divergence when it is the settled homonym of evidence material against evidence entry.
- **Largest risk:** a "What does not hold" entry going further than its derivation. This span has now done that four times.

## 2. Findings

| W | Sev | Type | R/N | §10 class | Claim | Evidence | Correction | R3 |
|---|---|---|---|---|---|---|---|---|
| W-01 | high | theory defect | N | home misapplied | C1, absence ≠ withdrawal "in form with D, … a withdrawal is an entry whose counter-correlate is a prior entry and its producer (§9.18.4; §8.177, draft)" | S0646 L81–83: the withdrawal has "an agent and a prior assertion" as its counter-correlate, so it is S1-F022's withdrawal. §8.177 v2 C1 (carry C183 W-01) reads that as a claimant's retraction, a homonym of `ewdr` (§8.88 C5). §9.18 L112: ewdr's target is an evidence entry. | Restate per §8.177 C1: a homonym. The nearest act is revocation (§8.93 C4). "Never adopted" and "adoption revoked" are two record states in form [Ded, in D_S]. The claimant's retraction has no kind (C-15; §8.102 C2). | index L194 and map L353 do not carry it: unaffected |
| W-02 | high | theory defect | N | home misapplied / source narrowed | C2 header, .1(3), and the second .6 entry: "not the strongest single candidate", "met by any content-blind kernel" | S0647 frames it as a constraint, not a member list (L4, L36–39). The trivial case shows it is not enough on its own, not that it ranks low; no step connects satisfiability to rank. The precedents run the other way: C181 W-02 and §8.97 C1 (the trivial case does not apply to a programme that names its must-dos), and §8.169 C1 ("a ranking, not a result"). The book itself called this test the adviser's "strongest proposal" (§8.109.1(1)). | "Strongest" is a ranking, recorded and not refuted. The constraint is agreed in direction as a must-never on any decision procedure, not enough alone (§9.1 C1), and met vacuously within D for standing (§8.109 C1). Withdraw the second .6 entry. | L194, L353: restate |
| W-03 | high | theory defect | N | home misapplied | C2 and the third .6 entry: evidence "neither a referent nor an assertion", "a divergence within D" | S0647 L77–79 means the evidence material, E. §8.109 L9 (W-07) separates whoever produced E from the producer of an `evid` entry, who asserts support. §8.169 C1: "the material itself stays outside" and D "holds neither shape". The draft itself says "The material itself is outside D". | A homonym: material against evidence entry. The material is outside D, as at §8.169 C1, and the evid entry is a producer's assertion about it (§9.18 L111). Withdraw the third .6 entry. | L194, L353: restate |
| W-04 | normal | theory defect | R | home misapplied | C1, absence kinds "read earlier", the challenge answer "met", .1(2) "(never yet, no longer, nowhere, not here) … already read those kinds" | §8.40 C1 L36: S0231's kinds are prior, destroyed, absolute and difference. The locus is a part of every absence, with the limitor as scope, not a kind. S0646 has no difference kind. | Read earlier for three kinds; locus-relative read earlier as a part, not a kind; the rival met in part. "Most precise" still does not hold, since S0231 types more. Also: §8.105 C1's gloss "the locus to scope" disagrees with §8.40 C1 L36 (for the consolidation). | L194, L353: "read earlier" in part |
| W-05 | normal | theory defect | R | dropped qualifier | C1, saṃśaya "agrees in direction with UNKNOWN kept apart from contradiction and error (§8.105 C1)" | §8.105 C1 says D is "narrower than the lens": contradiction gives U, like undecided structure, and the two are apart by reason only (§9.15 G6). | Change to "in part: apart by reason, not by value". | none |
| W-06 | normal | theory omission | N | missed home | The C2 [Ded] premises (i)–(ii); .1(3) "always met, because the record reads no meanings at all" | §8.109 C1 D-9 and §8.109.5: "A different input does carry interpretation into D: covers", whose supplier is open (R12, T10-11; §9.13 L327). See also C177 W-01 (the covers case). | Add the premise that covers is a given input, and scope the claim "for D's clauses, given its inputs". Consider covers as the falsifier. | none |
| W-07 | normal | theory omission | N | missed home | C2, acknowledgment "No counterpart" | §8.109.3 (S0417): acknowledgment as acceptance or refusal of a standing, "agree in form for a standing given or withheld". | In form: an adoption given or withheld; entries with no adoption give F (§8.92 C4). | none |
| W-08 | normal | theory defect | N | dropped qualifier | C2, "D holds standing, not knowledge (§8.143 C1)" | §8.143 C1 and §8.178 C2 (settled after the draft): "a divergence for the class (U2) and, conditionally on CE's placement, for standing". | Carry the qualifier and cite §8.178 C2. | none |
| W-09 | normal | theory omission | R | missed home | C1, "a seventh angle" | §8.175 C2 has the "fifth formulation" and §8.177 C1 the "sixth formulation" of the retraction question. | Record the seventh as continuing that count. | none |
| W-10 | normal | theory omission | N | other (extraction, §2 step 1a) | 8.179.2 | Missing items: S0647's "STRONG IMPLEMENTATION EVIDENCE" and "decidable" (L6, L135) set against its own open "can the decidability test actually be applied?" (L138). Findings 2–4 draw on four documents absent from S0647's source table (L15–19). S0646's DDD candidates (L124–127): the counter-correlate as a requirement on negative claims, with a home at §8.105 C1 ("names the negated thing and its locus"), and protect ≠ produce (§8.109.3, S0419 L203–255). S0646's four-against-two representation question (L150–151), which §8.40 C6 answers. Across says both cite S1-F020: S0647 cites F021, F022 and F024. | Add these to .2 and C1; correct Across. | none |
| W-11 | normal | other (role) | N | other | C2: the F-CM-1b mapping, and the C-15/C-17 routing, tagged supporting/viewpoint | Precedent C183 W-09: mappings of estate items are application. | Tag as application (rule (A)). | none |
| W-12 | normal | theory defect | N | dropped qualifier | C2 header, index and map: "not the strongest candidate"; "agreed in direction" absent | The body has "not holding as a kernel result" and "agreed in direction as such". | Carry both qualifiers, after W-02. | L194, L353 |
| W-13 | normal | other (A7) | N | other | Title: "the two Davidson replies" | A person's name used as a label. §8.109 uses the role form. | "The two replies on truth and interpretation". | L1 |
| W-14 | normal | other (administration) | — | other | W10 and header L3 | W10 calls §8.171–§8.178 independent, but §8.177 (the carry), §8.175 C2 and §8.178 C2 bear on the draft. The open warrant fork is reached and recorded nowhere: S0647 L47–49 ("justification path"; §8.109.3; §8.106 C2). Header L3 says §8.170 is "cited as settled", but it is not cited. "With S0412, S0415, S0416 and S0417, read whole" is ambiguous. | Record this; correct L3. | none |

**Counts.** 14 findings, 3 high. R 3 (W-04, W-05, W-09); N 10; administration 1 (W-14). One role-tag finding (W-11).

**Restatement calls (§2 step 3a, item 5).** One restatement call fails against my inventory: "absence kinds read earlier". Inventory S0646 item 1 shows that S0646's locus-relative kind differs from the book's kinds (W-04).

## 3. Concept verdicts
No new concept.
- **C1: PROVISIONAL.** The instrument mapping is valid (§8.105 C1). The withdrawal mapping is INVALID as stated (W-01), and "read earlier" holds only in part (W-04).
- **C2: PROVISIONAL.**
  - The vacuity [Ded] is VALIDATED within D, for D's clauses, given covers. It restates §8.109 C1.
  - "Not the strongest" is INVALID as a refutation (W-02).
  - The evidence divergence is INVALID: it is a homonym (W-03).
  - Retrieval, lineage and the replies counted once are VALIDATED.
- **8.179.3 by source:**
  - S0646: faithful, with omissions (W-10).
  - S0647: faithful, with omissions (W-10).

**Proof-step table, C2 [Ded].** Judgement: inadequate (a premise is missing, and the conclusion goes beyond the steps).

| Step | Justification | Defined? |
|---|---|---|
| (i) D's clauses read fields, not meanings | §9.13.2 | yes, but covers is an unrecorded input (§9.13 L327): **premise missing** |
| (ii) every decision is justified without interpretation | follows from (i) only if covers is given | hidden premise |
| (ii′) the empty and refuse-all kernels meet the test | §8.109 C1 | yes |
| (iii) a must-never needs a must-do beside it | §9.1 C1 (CON-0099) | yes; its scope ("closed reading", Pres∧Min) is not carried |
| (iv) non-degeneracy is a separate requirement | §9.13 R5 | yes |
| "not the strongest" | none | **does not follow** |

**Challenge records.**
- C2 rival ("met in part"): inadequate. The rival is conceded, but the conclusion is kept.
- C2 falsifier ("none"): inadequate, because covers was not considered.
- C1 rival: inadequate. The answer misreads §8.40 C1 (W-04).
- The C1 counter-correlate mapping was never challenged.

## 4. Coverage (against my inventory)

**S0646**
- COVERED: items 3, 4, 5, 6, 7, 8, 11, 12 and 13.
- DISTORTED: item 1 (W-04) and item 9 (W-01).
- MISSING: item 2 (four against two; W-10) and item 10 (W-10).
- Source defect, listed only: item 14.
- Item 15 bears on W-04.

**S0647**
- COVERED: items 1, 2, 3, 5, 6, 7, 9, 11, 12 and 15.
- DISTORTED: item 8, the evidence part (W-03).
- Item 4: covered in part (the justification path; W-14).
- MISSING: item 10, the acknowledgment counterpart (W-07); item 13 (a source defect, W-10); item 14 (W-10).

**New topics or forks:** none. The open warrant fork is reached (W-14).

**Unhomed contributions:** none found.

## 5. Next steps for the theory (in dependency order)
1. **W-01:** restate C1's withdrawal per §8.177 C1. Done when C1 no longer cites §9.18.4 for it.
2. **W-02 and W-12:** remove the second .6 entry and restate the header, .1(3), the index and the map. Done when no "not the strongest" refutation remains.
3. **W-03:** turn the evidence verdict into a homonym and withdraw the third .6 entry.
4. **W-06:** add the covers premise to the [Ded].
5. **W-04, W-05, W-07, W-08, W-09:** restate the homes and qualifiers.
6. **W-10, W-11, W-13, W-14:** fix the extraction items, the role tags, the title and the header.
7. **For the consolidation:** §8.105 C1's "locus to scope" against §8.40 C1 L36.

## 6. Limits
- **Not verified:**
  - the gate count, the similarity figures, and the anchor check's count of 43;
  - §8.103's lineage of S0395;
  - S0417's identity as `005427`.
- **Homes read only in part:** §9.19.8, §9.15 G6, §8.94 C6, §8.104 C3 and §8.31 C4 (headers or cited lines only).
- **Correction to my step-1 inventory:** both sources do end with a newline. They have 153 and 143 lines, not 154 and 144. The line references inside the items are unaffected, except item 6 of S0647: the "Second independent arrival" is at L91, not L92.
- **Independence:** this is process independence only, and the same reviewer wrote steps 1 and 2.

---
## Appendix

**Qualifier check, Part B.** Before reading the Part A flags, I checked the index row (L194) and the map line (L353) by hand.
- **C1** (header qualifiers: in form, in direction, not shown):
  - "Agreement in form: avyāpti …": inside.
  - "is not the book's reading": inside.
  - "S1-F018 … not shown": inside.
  - "Within D doubt has no separate value": inside.
  - "Saṃśaya … agrees in direction …": **outside** (W-05).
  - "The kinds are not new …": inside (substance: W-04).
  - "§8.102 C2's case: no kind in D": inside, scope "in D".
  - "in form with D, where a withdrawal …": inside the qualifier, but the substance is wrong (W-01).
  - "agrees in direction with lenses that decide nothing": inside.
  - "not shown independent": inside.
  - "Agreement in direction with … homonyms": inside.
- **C2** (header qualifiers: in part, in direction, not shown):
  - "a must-never, decidable over recorded fields within D, and agreed in direction as such": **outside** ("agreed in direction" and "within D" are absent from the header, index and map; W-12).
  - "not holding as a kernel result": **outside** ("as a kernel result" is dropped from the header, index and map; W-12).
  - "Agreed: §8.109 counts …": inside.
  - "agreement in direction with the hidden reasoners": inside.
  - "no counterpart within D" (selection): inside.
  - "In part: entities …": inside.
  - "'false' is a homonym there": inside, though not in the header.
  - "A divergence within D": inside (substance: W-03).
  - "Agreement in direction: … no retrieval mechanism confers it": inside.
  - "not shown independent": inside.
  - "a homonym: D holds standing, not knowledge": inside the header, but the home's qualifier is dropped (W-08).
- **Part A:** 0 flags. The tool found neither of the two hand-found drops: the header itself lacks the qualifiers, so it had nothing to compare against.

**R2, tier D (38 candidates), judged one by one.**
- **Defined or used consistently in the book:** refuse-all (§9.19.6), content-blind (§8.109 C1), vacuity (§8.109 C1), device (W8), anti-reasoner, kernel-review, nine-family, instrument (all three the sources' own terms).
- **Stemming artifacts:** "serie" and "replie".
- **Ordinary words, needing no definition:** attacking, quietly, typology, neighbour, supposed, wide, relying, evening, four-way, treatment, manual (used for the role), classical, philosophy, precise, included, filter, arise, referred, meant, impossible, procedure, holding, fourth, strongest, govern, maps, plain, once.
- **Result:** no R2 finding. "Strongest" bears on W-02 for its use, not its definition.

**X-2 (C184 rows):**
- §8.147 C1 "… agreed in direction, with S0562 as counter-evidence within the line": consistent.
- §8.152 C2 "no single definition, agreed …": consistent.
- §8.153 C3 "stopping conditions (L185–239)": consistent; the line is cut off at L42, but the range matches.
- §8.142 C1 phrase: consistent.
- §8.179 cites none of the homes in the C177–C183 X-2 rows except §8.177, whose C183 row (§8.88 C5) is consistent and supports W-01.

**Settled changes:** §8.177 v2 bears on W-01; §8.175 C2 on W-09; §8.178 C2 on W-08. The other settlements do not bear on §8.179's verdicts.

**Quote check:** the house-form quotations in .2 and C1–C2 were checked against S0646 and S0647, and all match.

**Files opened:**
- review/C185-S0646-S0647/: BRIEF-W1-STEP2.md, STEP1-INVENTORY-W1.md, SHA256-STEP1-W1.txt, W10-DEPENDENCY.md, WINDOW-NOTES.md, CHECK-REPORT.md, STAGE-EVENTS.tsv, COPY-LIST-STEP2.txt.
- The settlements of C177, C178, C179, C180, C181, C182, C183 and C184 (SETTLEMENT.md each).
- Ch. 8: 08.179 (whole); 08.105 (whole); 08.109 (whole); 08.177 (whole); 08.169 L1–40; 08.40, 08.93, 08.103, 08.104, 08.94, 08.108, 08.89, 08.31, 08.143, 08.175 and 08.178 (grep or sed extracts); 08.147, 08.152, 08.153 and 08.142 (one fixed-string grep each); 08.00-index.md, 08.99-change-log.md and TODO.md (grep for 8.179).
- Ch. 9: 09.18 (headings and L105–115); 09.13 (L14 and headings); 09.01 (grep).
- CONCEPT-REGISTER.tsv (CON-0099 row) and THEORY-MAP.md (L7 and L353).
- Sources: S0398 (L1, L19, L253–282, L370–398) and S0419 (L3, L21, L58).
- CORPUS-ALLOWED.tsv (fixed-string greps).
- Scratch copy made from COPY-LIST-STEP2.txt.

**Commands run:**
- sha256sum and wc -l on the window files;
- cat -n on the W10, WINDOW-NOTES, STAGE-EVENTS and CHECK-REPORT files;
- grep -n on COPY-LIST-STEP2.txt to find book file names;
- grep, sed and awk on the named book files, each by full path;
- grep -F on CORPUS-ALLOWED.tsv for the S0398 path, the S0419 path and "S1-F024" (1 hit);
- sed and awk on S0398 and S0419 at the cited lines;
- a loop copying COPY-LIST-STEP2.txt into the scratch directory c185w;
- `inbound_citations.py --root <scratch> "§8.179 C1" "§8.179 C2" "§8.179"`;
- `qualifier_check.py --section 08.179` (on the scratch copy).

No globs, no recursive search, no git history, no repository writes.
