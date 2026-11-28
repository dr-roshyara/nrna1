C136 REVIEW REPORT

Window reviewer W (Opus). Transition review, step 2 of C136 (S0472, S0473), on §8.130 (draft) and its 08.00-index row. Independence here is process independence only.

## Starting-context disclosure (D-T1)
| Item | Used? |
|---|---|
| User's global CLAUDE.md (notes on the Anthropic SDK and models) | Not used. |
| Project CLAUDE.md (PublicDigit voting platform) | Not used. |
| Project .claude/CLAUDE.md (EP-01/EP-02/EP-03 engineering process, DDD discipline) | Used once, in step 1 only: for the EP-nn homonym. §8.130 records that homonym itself (L9). Not used in step 2. |
| Git status snapshot and recent commit subjects (C135/C136 "§8.130 draft") | Not used. |
| Reviewer system prompt, environment block, attribution reminder | Role prompt followed. The rest not used. |
| Commission messages, BRIEF-W-STEP1, BRIEF-W-STEP2 | Followed. |
| My saved step-1 inventory | Re-read first. Its sha256 on disk (53dd6e6a…a540a1) equals SHA256-STEP1.txt. |

## Summary (at most 10 lines)
1. Every quotation and source line I checked by hand matches the sources.
2. Most homes resolve: mechanical_checks gives 109 references resolved, 0 unresolved, 0 duplicates. The STEP8 claims on these checks are confirmed.
3. The new theory is a faithful restatement of settled homes (§8.119, §8.120, §8.126–§8.128), with **three material defects**.
4. **C1 contradicts §8.122 C1, which is settled.** It calls "derived structure kept from the record" and "representation kept from the observation" agreements. §8.122 C1 records two divergences for exactly these cases: a producer's pattern has no link to its observations, and nothing keeps it from passing as an observation. §8.122 C1 also says CON-0141 and Th3 concern the kernel's own derived answers, not a producer's content.
5. **C1 and C2 contradict each other on "objective".** C1 makes S0472's objective part of the question (g1's purpose). C2 puts the objective outside D. The two are homonyms.
6. **The pipeline enumeration cannot be reconstructed.** The counts "19 / 17" come with no list, and the stated method finds at least one undisposed site.
7. Role tags: P-01–P-08 are tagged application in C3 although P-06 is mapped as an agreement in C2. ComplexityBudget and the router are tagged supporting, against the C135 W-05 precedent.
8. Omissions are mostly source tensions and do not lose theory. Two do matter:
   - §8.06 C2 (CON-0126, validated), the strongest home for "agreement across paths";
   - the four-way deterministic / stable / statistical / governed distinction.
9. No open fork is closed: T9-14, T9-21 and T9-08 stay open. Nothing depends on item 3 or on AoT's reading.

## Findings
| W-nn | Severity | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | C1, "derived structure kept from the record: agreement"; "representation … agreement in effect" | S0472 L1423, L1440–1446 and L331; S0473 P-07 L1518–1520 concern a **producer's** derived structures (clusters, embeddings, PCA) and the rule that they must not pass as observations. §8.122 C1 (settled): "CON-0141 and §8.35 C3's first half concern the kernel's own derived answers, not a producer's"; "Nothing keeps a pattern from passing as an observation: divergence"; "a producer's pattern has no link to its observations: divergence". §8.130 C1 cites Th3 and CON-0141 (scope of CON-0141: the fold's derived values) and §9.16 L93. Content-derived identity separates entries but does not mark one as derived. | Split C1. (a) No overwrite: agreement (AoT; content-derived identity, §9.16 L93). (b) Kept distinguishable from observations (S0472 L319–323, L331; P-07): **divergence**, as §8.122 C1 and §8.35 C3, one voice. (c) DerivedStructure's provenance (Representation + Method + Parameters + EvidenceSnapshot): no field (§8.112 C2; §8.122 C1). Keep Th3 and CON-0141 only for the kernel's own answers. Retitle C1 and the index row. | 08.99 L196; THEORY-MAP L304; 08.00 L145 (index row) |
| W-02 | high | N | C1, "a purpose, S0472's objective, is part of the question" against C2, "loss, objective … outside D" | S0472's objective is a loss criterion: "maximize classification accuracy … minimize false negatives" (L377–389); "Model selection is subordinate to the decision objective" (L395). g1's purpose is the reliance purpose of ewdr (§9.18 L112; L55). C1 maps the one to the other; C2 places the objective outside D. | Drop "S0472's objective" from C1. Record "objective/purpose" as a homonym (S0472's decision objective vs g1's reliance purpose). C1's agreement then covers the call's arguments only. | 08.00 L145; 08.99 L196 |
| W-03 | normal | N | C1, "a constituted problem: agreement in form" | Every Req question is a fixed call with arguments (§9.10 Identity lines L36, L47, L59, L72). The book has no method selection that a constitution could precede. The agreement is definitional, the trivial case (compare §8.126 C1, "the fold … agreed trivially"). | Restate as "met definitionally for the book's questions; Z-SL-01's ordering, problem before method selection, has no counterpart: no method is selected in D (§8.123 C1)". | 08.00 L145 |
| W-04 | normal | N | C2, "'Method is not authority': agreement" | S0472's "epistemic authority" (L2087), read in the source's sense (L1307–1311: "structural importance, not epistemic validity"), concerns epistemic validity. S0473 widens it to "epistemic or governance" (L1516). In the book a method's output recorded by an authorised producer counts towards "supported" with no assessment of the method (§9.18.5 (iv); §8.112 C2: method no field; §8.122 C2). | Scope: agreement for standing (§8.06 C6; §8.40 C3). For the evidential class, agreement only in that the grant, not the method, counts; there is no field for the source's demand that method results be assessed (§8.112 C2; §8.122 C2), divergence in part. Add "epistemic authority" to the homonyms. | 08.00 L145 |
| W-05 | normal | N | C3, "the trivial case" | C3 reads "the sources' 'must not' principles" as prohibitions on an analysis session. But P-02 and P-07 and the Evidence Separation Principle are proposed as KnowledgeOS invariants ("candidate architectural invariant", S0472 L764; S0473 L1526). §8.128 C3 (settled) tested S0469's KOS-ML must-nevers as must-nevers that a refuse-all core meets, excluded by F-vac (§9.10 L173) and §9.13 R5. The sources also hold must-dos (P-05, stability; P-04, sufficiency) with no field. | Keep the session reading for S0473 L110–121 only. For P-02 and P-07 and the like, follow §8.128 C3: a refuse-all core meets them, the book excludes it through O1–O4 and Q1, and the must-dos (P-04, P-05, bootstrap) have no field. | — |
| W-06 | normal | N | C2 L86 and STEP8, "nineteen sites in S0472 and seventeen in S0473" | No list is given, so the count cannot be checked. I re-ran the stated term search (c136-w commands, below). The section names about 22 S0472 locations and 12 S0473 locations, so the counts do not reconcile. Undisposed by the method: **S0472 L1274–1284**, "Evidence → Claim → Decision → ADR → Architecture", the sibling chain of the disposed L1288–1294. Disposed only collectively by "restates S0472" (§8.130.4): S0473 L1008–1014 (selection of a "sufficient evidence subset"), L1083–1093, L1179–1191, L1402–1411. | List the sites, one per line, in STEP8. Dispose of S0472 L1274–1284: Decision → ADR agrees with A1 if the decision is a recorded act; Architecture reached by no named act. Name the S0473 restatements explicitly or state that the coverage line disposes of them. | — |
| W-07 | normal | N | §8.130.3, "a candidate boundary is not a bounded context (C3)" | C3 contains nothing on bounded contexts, so the pointer is stale. The content is missing, not only the pointer: S0473 L1228 "A cluster must not automatically become a bounded context"; S0472 L1258; S0472's named contexts L1835–1841 (my step-1 points S0473 item 16 and S0472 tension c). The line appears to be carried from §8.128.3 ("Boundary Candidate ≠ Bounded Context … (C3)"). | Add to C3's discovery bullet: a discovered cluster is not a context; the book's areas are standing and W (§10.3.6; §8.123 C1, contexts as the adviser's design candidate). Name S0472's "Inference/Assessment Context" (L1835–1841) under the same home. | — |
| W-08 | normal | N | C3, "agreement across paths: not independence" | The cited homes are §8.06 C4 and CON-0128. The strongest home is missing: §8.06 C2 (CON-0126, validated): differential testing "detects disagreement, never shared blindness". Agreement between paths that share a bias is silent on it. S0473 L1105 adds that bagging needs "approximately unbiased" models. Neither is recorded. | Add: agreement across paths is evidence of stability only, and never of the absence of a common-mode error (§8.06 C2; CON-0126); S0473's precondition (L1105) states the same in the source's terms. | — |
| W-09 | normal (role) | N | C3's role tag: "the candidate principles P-01–P-08, application" | W8: application is true only of one named design candidate. P-01–P-08 are stated generally, and P-06 is mapped in C2 as an agreement with §8.06 C6 (supporting/viewpoint). The same item carries two roles. | Tag P-01–P-08 by their mappings (supporting/viewpoint). Keep the EP catalogue and DiscoveryClaim as application. | — |
| W-10 | normal (role) | N | §8.130.3, "Regularisation, ComplexityBudget and constrained inference (L434–521) … (supporting/viewpoint)"; "Bias and variance as a router criterion (L645–704) … (supporting/viewpoint)" | InferenceComplexityBudget is the adviser's "candidate concept" (L497–521), and the router is a proposed component (L681–702). Under the C135 W-05 precedent, applied here to the subdomains and the ladder, these are application. | Split each line: the record; the pattern (supporting/viewpoint); ComplexityBudget and the router as the adviser's design candidate (application). | — |
| W-11 | normal | R | Lineage, the sources' tensions | Not recorded (my step-1 points): <ul><li>the order of InferenceProblem and Representation: S0472 L405–417 vs L2104–2111, InferenceProblem containing representation at L243, P-01 vs S0473's pipeline L1540–1548;</li><li>evidence roles 3 → 5 (L744–750 vs L1736–1752);</li><li>the chain promoted to "Established … central" (S0473 L793–795) seven minutes after "I would now distinguish" (S0472 L1644);</li><li>the anchoring of the "fresh" session by pre-loaded ratings and principles (S0473 L3 vs L1463–1526);</li><li>three ordering rules in S0473 (L8; L45–61; L1692).</li></ul> No theory is lost, but the promotion and the anchoring bear on the lineage rule: a later output of the handed-over session shares working context and information lineage (§8.06 C1) and is one voice with this line. | Add these to the lineage tensions. Add a forward note: a later source produced from S0473's package counts as one voice with S0469/S0472/S0473 (§8.06 C1, working context). | — |
| W-12 | normal | N | Omission: S0473's four-way distinction, "deterministic ≠ stable ≠ statistically supported ≠ governed/assured result" (L341–363) | Disposed only inside "the nine lenses" line (§8.130.3), but it maps onto the book directly: <ul><li>Q1 and g1 are deterministic functions of the record (§9.13; §9.20 Th1);</li><li>"governed" corresponds to standing only by an act (A1);</li><li>stability is not carried (§8.119 C2);</li><li>"deterministic ≠ governed" agrees with §8.06 C6.</li></ul> | Add one line, or a C2 bullet: agreement in direction; stable and statistical have no field. | — |
| W-13 | normal | N | C2 L80, MethodSelector and loss-driven selection "selections outside D (§8.123 C1)" | §8.127 C2 (settled) disposed of S0467's "model selection from historical outcomes" as "a selection with no act; *divergence*". The same kind of site is disposed of two ways within one adviser's line. | State the rule once. A selection among mechanisms that confers no standing is outside D, not a divergence. Note the difference from §8.127 C2, or align with it. | — |
| W-14 | normal | R | C3, sparse sufficiency: "minimal sufficient" (L573) against "Sparse does not mean minimal at all costs" (L586) | Both are quoted. The tension, and its resolution in S0473 ("must not mean insufficient", L1026), are not stated. "Minimal" is also a homonym of §9.22's minimality. | Add one clause and a homonym entry, as §8.128 did for S0469's "minimality". | — |

**Counts:** 14 findings: R = 2 (W-11, W-14), N = 12. High: 2 (W-01, W-02). Critical: 0. Role-tag findings: 2 (W-09, W-10).

**Source defects, listed separately (nothing in §8.130 relies on them):**
- S0472's 15-item ranking (L1566–1582) omits Decision Margin and multiple-discovery control. Both are in the catalogue, and multiple-discovery control is ranked "highest priority" at L2179.
- S0473's heading numbering restarts at L35.
- S0472 L1307–1311 has a LaTeX remnant.

## Checks on the step-8 record (STEP8-AND-CHECKS.md)
| STEP8 claim | Result |
|---|---|
| Mechanical checks: 0 unresolved, 0 duplicates | Confirmed: 109 references resolved, 17 other address forms counted. |
| `undefined_terms --no-corpus --scope 08.130`: no tier-A term first in 08.130 | Confirmed: tier A 0. |
| Pipeline counts 19 / 17 | Not reconstructible (W-06). |
| Quotes checked: 0 by tool | All "(Lnn)" quotations checked by hand against S0472 and S0473: no mismatch. |
| Persons by role | Confirmed: the authors appear only as a citation in S0473 L29 and L732, and are not reproduced in §8.130. |
| Line evidence L17–21, L76–86, L109 | Present as stated. |
| Lineage, checked against S0469 (on the allowed list, row 126, hash match) | Confirmed: file time 14:03:48; the 3%/50% leakage example at L210; the five-outcome ladder at L1107–1113; three outcomes at L2336; "HIGH-CONFIDENCE ADOPT/ADAPT" at L1373 (on leakage); "stricter" at L1181. |

**R2, all 31 in-scope tier-D candidates judged:**
- "constituted" and "problem" (L1, L53): the source's term, used undefined in a title. Acceptable only with W-03's restatement.
- "objective" (L73): a homonym (W-02).
- "margin" and "perturbation": the source's terms, explained in place.
- "evidence-role": names S0472 L1734–1778. Acceptable.
- "bagging", "clustering", "latent", "sparse", "technique", "handover", "knowledge-transfer", "extracting": source or eponymous terms. Acceptable.
- The remaining 19 (seek, reaching, efficiency, influence, detail, device, defeat, want, referred, better, small, chosen, people, puts, restate, plain, above) are ordinary English. No defect.

## Verdicts
| Claim | Verdict | Reason and scope |
|---|---|---|
| C1 | **PROVISIONAL** | "No overwrite" and the homonyms "canonical" and "authoritative" hold. The derived-structure and representation agreements contradict §8.122 C1 (W-01). "Objective" conflicts with C2 (W-02). The constitution agreement is definitional (W-03). |
| C2 | **PROVISIONAL** | Loss, the one-standard-error rule, the margin, the flows, classification and placement are sound within D. "Method is not authority" needs its scope stated (W-04). Selection is disposed of differently from §8.127 C2 (W-13). The enumeration is unverifiable (W-06). |
| C3 | **PROVISIONAL** | Evidence separation, stability, discovery, the latent factor and the dependency kinds are correct within D. The trivial case is mis-scoped (W-05). §8.06 C2 is missing (W-08). The bounded-context content is missing (W-07). |

**§8.130.3, by source:**
- **S0472 lines:** VALIDATED as one-line items, except the ComplexityBudget and router lines (role, W-10) and the subdomains line's stale "(C3)" pointer (W-07).
- **S0473 lines:** VALIDATED, except the four-way distinction (W-12).

## Coverage against my inventory
| Status | Inventory items |
|---|---|
| COVERED | S0472 items 1–8, 10 (in part), 13–19; S0473 items 1–5, 8, 10–16 |
| DISTORTED | Representation and derived structure (W-01); the objective (W-02); the "must not" principles (W-05) |
| MISSING | Four-way distinction (W-12); §8.06 C2 for agreement (W-08); bounded context from clusters (W-07); the S0472 L1274–1284 chain (W-06) |
| OPEN, unrecorded tensions | Problem/representation order; roles 3 → 5; the "established" promotion; anchoring; three ordering rules; minimal vs sufficient (W-11, W-14) |
| JUSTIFIABLY EXCLUDED | The ranking/catalogue mismatch (a source defect; nothing relies on it); the one-standard-error example without a band (C2 already notes the band has no actor); hedging of bias–variance (no field either way) |

**Forks:** none closed.
- T9-21 is stated as one voice.
- T9-14 is not closed: "supersedes … not admitted" and the "no kind" dependencies state the present book only. Naming T9-14 beside §8.88 C2 (iii) is recommended.
- T9-08 is untouched.
- Item 3 (ii) and AoT's reading: nothing in §8.130 depends on them or contradicts them.

**New topic for the map:** none. The lineage forward note on handover packages is in W-11.

## Files opened
1. `…/06-theory/manuscript/review/C136-S0472-S0473/BRIEF-W-STEP2.md`
2. `…/06-theory/manuscript/review/C136-S0472-S0473/STEP1-INVENTORY.md` (and SHA256-STEP1.txt via cat)
3. `…/06-theory/manuscript/review/C136-S0472-S0473/STEP8-AND-CHECKS.md`
4. `…/06-theory/manuscript/review/C136-S0472-S0473/STAGE-TIMES.md`
5. `…/06-theory/manuscript/review/C136-S0472-S0473/COPY-LIST-STEP2.txt` (via wc, sed, grep)
6. `…/06-theory/manuscript/chapter_08/08.130-a-constituted-problem-…-outside-d.md`
7. `…/chapter_08/08.00-index.md` (grep for the 8.130 row)
8. `…/chapter_08/08.06-independence-of-a-check.md`
9. `…/chapter_08/08.119-…`, `08.120-…`, `08.122-…`, `08.123-…`, `08.126-…`, `08.127-…`, `08.128-…`, `08.129-…` (claim headings and relevant claims)
10. `…/chapter_08/08.95-…`, `08.91-…`, `08.87-…`, `08.88-…`, `08.40-…`, `08.112-…`, `08.106-…`, `08.101-…` (claim headings and relevant claims via grep and sed)
11. `…/chapter_08/08.121-…` (grep only)
12. `…/chapter_09/09.18-evidence-in-the-record.md` (L50–60, L108–114, L125–160, L198–205, headings)
13. `…/chapter_09/09.16-reassessment.md` (L91–95)
14. `…/chapter_09/09.20-the-state-space.md` (grep Th3)
15. `…/chapter_09/09.10-required-capabilities.md` (grep identity, F-vac, F24; L171–175)
16. `…/chapter_09/09.13-the-evaluator.md` (grep R5)
17. `…/chapter_09/09.00-index.md` (grep, no hit) and `…/chapter_09/TODO.md` (grep T9-08, T9-14, T9-21)
18. `…/chapter_00/00.05-the-invariants.md` (grep I-7)
19. `…/06-theory/CONCEPT-REGISTER.tsv` (header and grep CON-0125, CON-0128, CON-0141)
20. `…/06-theory/THEORY-MAP.md` (grep)
21. Sources: S0472 and S0473, grep only in step 2 (both read whole in step 1). S0469, `docs/knowledgeos/brainstorming/kernel/20260824-140348-statistical-learning-first-pass-ddd-assessment-of-reasoning-patterns.md`: sha256, wc, grep, and sed L1105–1115, L1335–1375, L2330–2340 only, for checking.
22. `…/corpus-access/CORPUS-ALLOWED.tsv` (grep for S0469 only)
23. Tools, read: mechanical_checks.py (head), and grep of inbound_citations.py and undefined_terms.py for their arguments, all on the scratch copy.

Not opened: ROLE-CLASSIFICATION-PROPOSAL.md (the role criteria in the brief sufficed), §8.131, every other review folder, `00-access/`, `02-FILES.jsonl`, and every forbidden S-ID. No file was refused.

## Commands and searches
- `cat SHA256-STEP1.txt; sha256sum STEP1-INVENTORY.md`
- `wc -l` and `sed`/`grep -v` on COPY-LIST-STEP2.txt
- `grep -n -E "08\.(06|40|…)-"` and `"08\.(35|121|…)-"` on COPY-LIST-STEP2.txt
- Scratch copy: `while read f; do mkdir -p "$SCR/$(dirname "$f")"; cp "$f" "$SCR/$f"; done < COPY-LIST-STEP2.txt`, with SCR = the session scratchpad `/c136w`
- `grep -n` for claim headings in each named chapter file, by full path; `sed -n` on line ranges of those files
- `grep -n "F24"`, `"I-7"`, `"T9-08|T9-14|T9-21"`, `"Th3"`, `"R5"`, `"projection|project "`, `"08.130"` on the named single files
- `grep -n -P "\tS0469\t"` on CORPUS-ALLOWED.tsv; `sha256sum`, `wc -l`, `grep -n -E "3%|50%|HIGH-CONFIDENCE|Round|stricter|…"` and `sed -n` on S0469
- Pipeline re-run: `grep -n -i -E "accept|adopt|decide|decision|knowledge|persist|store|admit|select|promot|authorit"` on S0472 and S0473, excluding "knowledgeos"
- `python3 -I mechanical_checks.py --root <scratch> --files <08.130 copy>` → `c136-w-mech.txt`
- `python3 -I undefined_terms.py --root <scratch> --no-corpus --scope 08.130` → `c136-w-r2.txt`, `c136-w-r2full.txt`
- `python3 -I inbound_citations.py --root <scratch> "§8.130 C1" "§8.130 C2" "§8.130 C3" "§8.130"` → `c136-w-r3.txt`. Result: section-only citations at 08.99-change-log L196 and L197, and THEORY-MAP L304; no claim-level citations.

No git history, no globs, no recursive search, no directory listing. Nothing edited, nothing sent outside.
