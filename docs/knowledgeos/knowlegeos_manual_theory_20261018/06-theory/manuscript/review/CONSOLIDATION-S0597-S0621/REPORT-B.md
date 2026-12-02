CONSOLIDATION S0597–S0621: REPORT B

## 0. Starting-context disclosure (D-T1)
- **Instruction files given to me:** the user's global CLAUDE.md (model IDs, SDK notes); the project's CLAUDE.md and .claude/CLAUDE.md (PublicDigit voting platform, EP-01, Laravel rules, session and plan conventions); the reviewer agent role text; the dispatch message naming the commission, the copy and the scratch directory. **Not used**, apart from the read-only, no-commit and no-outside-service limits, which match the commission. I wrote no session log, plan or CONTEXT file, because the commission forbids edits.
- **Repository state shown to me:** git status on branch election-flow-updated. It listed modified files, among them `00-access/consolidations/S0597-S0621/TIME-TABLE.tsv` and `tmp/corpus-reading/START-TIMES.tsv`, plus untracked files. **Not used.** I opened none of those files and ran no git command.
- **Recent commit subjects shown to me:** five subjects (bbb33d4da … 8d06c2074, consolidation S0597–S0621 records). **Not used.**
- **Other injected text:** MCP server instructions (artifacts, docs, meetings, data). **Not used.**

## 1. Assessment (3 lines)
- Ch. 3 is reliable within its stated scopes. Its quotations, the counts I recomputed and its formal steps hold up (laminar check reproduced as 1,940 / 0 / 946).
- **Largest risk:** the run-only convention CON-0095 is restated four times as if it settled statement A for governed capabilities in general, and as if adopting it "would close F11".
- **Recurring defects:** qualifiers dropped in the theory map, register, index and summary; one missed earlier home (§2.9 for CON-0092); stale "marked invalid" headings.

## 2. Findings

| ID | Section | Finding | Severity | Evidence | Correction | R3 lines | Class | Resolved when |
|---|---|---|---|---|---|---|---|---|
| B-01 | §3.9 C1 L83; §3.9.4 L162; map L132; register CON-0095 meaning | CON-0095 is scoped "running only" and, for now, "explicit knowledge" (L85, L95). It is restated without that scope: "Under it, A is false of governed capabilities" (L83, map, register), and "Adopting it would close F11" (L83). F11 covers the act sense too (dispatch and performance, §3.9.2; C5). A convention about running cannot close F11 or decide A for the act sense. | high | §3.9 L83, L85, L95, L117–120; map L132; register CON-0095 | "Under it, A is false of governed capabilities **in the run sense**; F11's act sense stays open." Carry the "explicit knowledge" interim scope into the register meaning. | §3.9 L83, L162; map L132; register L96 (CON-0095); index L36 ("restricted", consistent); Ch. 1 §1.1 L32, L37 (cite C2 as drawing a line; consistent if read in the run sense); §6.6 L25 (cites C4 and C6, not C2) | dropped qualifier | text, map and register carry the run-sense scope |
| B-02 | §3.9 C4 (CON-0092) | **Missed earlier home.** Ch. 2 §2.9, Connection 1 (L30–36), already says that an executable check need not block (`design-check.sh` with `exit_on_fail: false`), i.e. "enforcement consequence ≤ realization level". That is the non-sufficiency result of C4, earlier in reading order and not cited. C4 also defines "Enforcement is running plus a block", which takes the blocking sense. In §2.9, "advises" is itself a value of enforcement consequence (§3.1 L46 maps it so). Ch. 2 TODO T2-05 ("Advisory" vs "enforced", citing §3.9 C4) already records the inconsistency. | normal | §2.9 L14–15, L30–36; §3.1 L40–50; §3.9 L111; T2-05 (R3 line) | Cite §2.9 Connection 1 as the earlier home. Qualify "enforcement (blocking sense; §2.9's enforcement consequence = blocks)". Point to T2-05. | register L93; BOOK-OUTLINE L34; §6.4 L59 ("refines running ≠ enforcing"); §6.6 L25; §8.3 L30; map L132, L487 | missed home | C4 cites §2.9 and qualifies the sense |
| B-03 | map L26; register CON-0064 basis | The map's "Res: … Impact questions need union reachability" and the register basis ("impact questions need union reachability") drop the H qualifier. §3.8 C3 (L58) grades the impact clause **H, not shown**, says the source states the opposite, and allows only a union **oriented by propagation**. Map L24 and the register meaning carry the H. | normal | §3.8 L58; map L24 vs L26; register CON-0064 | Map L26 and register basis: "impact questions: H (§3.8 C3), not shown; at most reachability over a union oriented by propagation". | §3.8 C3 claim and concept lines: map L24–26; register L65; index L20; summary 03 L19 | dropped qualifier | both lines carry H |
| B-04 | §3.4 L5; map L22 | "Deleting the document does not delete the rule, unless the document is its only carrier" (§3.4) and "A single carrier means no survival" (map) drop C6's second condition, a source from which the knowledge can be re-derived. Per §3.8 C6, persistence fails only when **neither** another carrier nor a rebuild source exists. | normal | §3.8 L86–89 | "…unless it is its only carrier and no source exists to re-derive it (§3.8 C6)". | §3.8 C6 claim lines (3): §3.4 L7, map L22, and one more listed by R3. All restate C6; correct each the same way. | dropped qualifier | both lines carry both conditions |
| B-05 | §3.10 C4 L106; map L130; summary 03 L21 | (a) "containment is a tree if the spaces are laminar": a laminar family of non-empty members forms a **forest**, a tree only with a single top. (b) Map L130 and the summary say "Laminar families form forests" without "non-empty" (added at S0278–S0302, B-06; {∅,{1},{2}} is the counterexample). | normal | §3.10 L103, L106; recomputed in scratch (`laminar.py`: 1,940 / 0 / 946) | (a) "a forest (a tree if one space contains all others)"; (b) add "of non-empty members". | §3.10 C4 claim: map L130 (1 line); section-only lines (19) read as not meaning C4 | other (a); dropped qualifier (b) | text and map corrected |
| B-06 | §3.6 L24; §3.7 L48 | Stale headings. "Why the three layers are marked invalid here", but CON-0034/0035/0036 are PROVISIONAL (L13–15; register). "Int (why it is marked invalid here)", but CON-0045 is PROVISIONAL (L44; register). This is the same defect class that B-02 of S0428–S0452 fixed in §3.3 and §3.8. | normal | register rows; §3.6 L13–15; §3.7 L44 | "Why only provisional here". | CON-0035: index L21, §3.6 L13, TODO L21. CON-0045: index L20, §3.7 L44, TODO L26, §8.21 L145 and L201, §8.160 (2 lines). None depends on the heading. | other (stale) | headings restated |
| B-07 | §3.7 L15 | "not checked whether Ch. 8 uses §3.7 so" is now checkable: Ch. 8 index L8 lists "falsification by projection into other products: Ch. 3 §3.7 (S0022)", and map L115 lists CON-0047 among validation methods. | normal | 08.00-index L8; map L115 | Replace with "used so at Ch. 8 index L8; map L115". | CON-0047: §8.160 (2 lines; reviewer D's scope) | other (stale) | note replaced |
| B-08 | §3.8 L113 | "hosting [P-8]": P-8 is S0026's own label (S0026 L74, "P-8 — the runtime HOSTS the work"). It collides with the book's P-8 ("being executable … confers no authority", map L48). The mechanical check resolves the token and misses the homonym. | normal | S0026 L74; map L48 | "[S0026 L74, the source's P-8]". | "[P-8]" found only at §3.8 L113 (book_search) | other (anchor) | anchor replaced |
| B-09 | §3.9 C5 L118; C7 row (c) L148; map L489 | "authoritative for its actual runtime state" is at S1052 **L836**, not L844. L844 holds only "knows what repositories actually exist". The quote tool passed it (a window match, I take it). | normal | S1052 L836, L844 | Anchor "[S1052 L836, L844]". | S1052 L844: §3.9 L118, L148; map L489; §8.96 C6 L79 (not opened: the integrator to check whether it quotes L836's sentence) | other (anchor) | anchors corrected |
| B-10 | §3.1 L15–18, L63, L113; §3.9 C2 L94 vs §3.10 L28 | §3.1 and §3.9 cite GKC by line (L13–24, L35–38, L16) as a checked source. §3.10 grades the same file "outside the allowed list for this book, so attribution is U". GKC is not on CORPUS-ALLOWED.tsv (searched). | normal | CORPUS-ALLOWED grep; §3.10 L28 | Mark the GKC line citations in §3.1 and §3.9 as "via Ch. 0 §0.3; attribution U (outside the allowed list)". | GKC cited in §3.1 and §3.9 only, among my sections (book_search) | other (attribution) | one grade used in all three sections |
| B-11 | §3.10.2 L42 | "S2 and S3 are partly one line" rests on S2221 reusing 𝒦 and K_t. 𝒦 is the standard symbol of the field S0651 cites ("a real mathematical definition", S0651 L51–65). S2221 never names S0651 or the field (searched). The settled form is "not shown independent; a presumption of shared lineage". The supporting evidence is the shared folder (phase_measure_theory, a week apart) and the notation, not "one line". | normal | S2221 L159, L196, search; S0651 L51–65; REVIEWER-NOTE 11 | "Not shown independent; a presumption of shared lineage (same programme folder; shared notation, which is also the field's standard)". | "partly one line": §10.1 L30 (not opened; probably unrelated, for the integrator) | overstated lineage | restated |
| B-12 | §3.10 C6 L116, L118 | The header says "conditional; scope: the premises named", but "By authority: not nested … because the product team holds that authority (Ch. 1 §1.11)" and "By instantiation: related" are stated outright. §3.10.4 L143 lists only two premises of C6. Part B: outside. | normal | §3.10 L114–120, L143 | Add "the product team holds domain-knowledge authority (§1.11)" and "§6.1's formal reading" to C6's premises in §3.10.4. | §3.10 C6: map L130 ("conditional": consistent) | dropped qualifier | premises listed |
| B-13 | §3.9 C4 header vs body | The header scopes CON-0092 to "S0043's classification of one repository". The body rests two of its four bullets on S1052 (L466, L1419) and states a general definition of enforcement. Part B: outside. | normal | §3.9 L104, L111–115 | Header scope: "S0043 (and S1052 for the instruction case and the enforcement-point bullet)". | as B-02 | dropped qualifier | header restated |
| B-14 | §3.9 C3 L100; C1 L80 | C3: "Whether such a statement is checkable depends on how it is phrased, not on what it is about" generalises from one counterexample (C-018, S1524 L413/L446). One case refutes "cannot fail"; it does not establish the positive rule. C1 L80: "The corpus uses 'capability' both…" against a header scoped to the five T1 sources. Part B: outside. | normal | §3.9 L65, L97–100 | "…can depend on phrasing (C-018)"; "these five sources use…". | §3.9 C3 is cited by SEQ-0012 (TODO L31) and map L500 as the "testable counterpart" (unaffected) | other (scope) | restated |
| B-15 | index L36 (§3.9 row); index L35 (§3.8 row) | The §3.9 row ends "(Trial T1, provisional)" while CON-0092 and CON-0093 in that section are VALIDATED. The §3.8 row "four orders …, not one hierarchy" drops "on S0026's listed edges only" (C2 L49; map L24 keeps it). | normal | index; §3.8 L48–49 | "(Trial T1; CON-0092, CON-0093 validated, the rest provisional)"; "four orders on S0026's listed edges". | index only | dropped qualifier | rows restated |
| B-16 | §3.6 L110 | "admission also needs standing (Ch. 6 §6.1, C4–C5)": §6.1 C4 supports it ("once ADOPTED"). C5 is about a responsibility without a component and does not. | normal | §6.1 L68–80 | "(§6.1 C4)". | — | other (pointer) | pointer narrowed |
| B-17 | §3.1 "What depends on it" L91; F37 | §9.20.7–§9.20.8 (settled, v2) since classified the six dimensions against the kernel state: representation Out for items; nature, governance status, canon scope, evidence status and operational state Open. It also showed 𝒮 neutral between (A) and (B) for the F and Δ rows, and retyped T9-02's deliverable (ruled 2026-11-02). §3.1's "F13 (the kernel's attribute set needs a bearer for each attribute)" has no pointer to that later home. | normal | §9.20 L127–150, L159 | Add "see §9.20.7–§9.20.8: kernel fields sit on entries; F37 neutral for F/Δ rows; still open (DB-5)". | F37: §9.12, §9.20 lines (these cite §3.1 correctly) | other (stale pointer) | pointer added |
| B-18 | TODO T3-21 | The resolution criteria ("case set stated, (i) dropped or justified") look met in §3.2 L9 (A-13: one stated case set; (i) kept "as a cheaper first check") and in the register meaning ("On a stated case set C"), but the status is still Open. If a concrete set is meant, the criterion should say so. | normal | §3.2 L9; register CON-0162 | Mark Resolved (A-13), or restate the criterion. | TODO only | other (stale) | row updated |
| B-19 | TODO T3-04, T3-06, T3-07, T3-08, T3-11, T3-12, T3-16, T3-24 | The bold concept column still reads "INVALID (partly valid)". The re-grade to PROVISIONAL is only appended. | normal | TODO rows | Lead with the current status. | — | other (stale label) | labels current |
| B-20 | index L19 (role of CON-0011) | CON-0011 (knowledge space as container) is tagged *application*. Under criterion 2 (Object), its truth does not depend on one named product. It is the S1 definition used by CON-0097 and CON-0098 across sources, so criterion 3 (notation) fits better, unless the Relationship Ontology is read as the "design candidate". If it is, CON-0037 (same candidate, *supporting*) is tagged inconsistently. | normal | role criteria §2; register | Re-check against the criteria: *supporting (notation)*, or record the design-candidate reading. | CON-0011: index L19, §3.3 L49, §3.6 L63, §3.10 L29, TODO L14 | other (role tag) | tag reasoned |
| B-21 | index L8 (Order note) | Incomplete. Besides §3.9–§3.10 → §6.1 and §6.3, §3.5 L46 fixes CON-0260's sense from §3.7 L48 and §3.10 C7, which come later, and §3.8 C7 relies on S0029 "read in §5.3". | normal | §3.5 L46; §3.8 L93 | Add both to the Order note. | — | other (SEQ) | note completed |
| B-22 | §3.6 L91 | "the first statement of that kind in the corpus read so far": "read so far" dates from S0021 and is stale at S0621. | normal | — | "…read up to S0021". | — | other (stale) | dated |
| B-23 | summary 03 L14 | "Platform concepts cannot enter the document vocabulary" states the source's heading as a result. §3.5 L34 (Ded) adopts only the subject-mismatch ground, rejecting "DECISIVE" for the key collision. | normal | §3.5 L34 | "…by the subject mismatch only (§3.5 grading)". | summary only | dropped qualifier | restated |

## 3. Concept verdicts

| CON | Verdict | Reason | Scope |
|---|---|---|---|
| 0047 | VALIDATED (2nd) | Definition faithful to S0022 L5, L9–10; well defined. Evidence strength is limited by the hypothetical domains (recorded). | the method's definition |
| 0064 | VALIDATED (2nd), by clause | No listed pair lies in two relations; the union is acyclic (checked edge by edge); Szpilrajn applies. Impact clause H. B-03 for the map and register basis. | S0026's listed edges |
| 0092 | VALIDATED (2nd) | Non-sufficiency needs only one deny case and one advisory case (S0043 L48, L50 verified). Earlier home §2.9 (B-02). | non-sufficiency, blocking sense |
| 0093 | VALIDATED (2nd) | S0889 L1080, L1124, L1128 and S1524 L900 verified; the grading rule follows. | distinction and grading rule |
| 0001, 0002, 0004, 0005 | PROVISIONAL | Values exceeded by S0016's own test rows (L127–132); bearer open (F37); S0013 L77 holds 0005 as H-9 (verified). | §3.1 |
| 0007 | PROVISIONAL | Owner lies outside the dimensions (S0016 L55, L68); not a contradiction. | §3.2 |
| 0008 | PROVISIONAL | U-MM-1 open; the category test fails only runtime asset. | §3.3 |
| 0010 | PROVISIONAL | Distinctness supported, survival not (B-04 on restatements). | §3.4 |
| 0011 | PROVISIONAL | Definition without the nesting clause (S0008 L37); the role tag is questioned (B-20). | §3.3 |
| 0029, 0031, 0032 | PROVISIONAL | S0020 L46, L48 and L35 ("a scope decision that someone made") verified; act unrecorded. | §3.5 |
| 0034 (Ch. 3) | PROVISIONAL | RO-1 undecided (S0021 L166); rival reading (one concept, two names) open. | §3.6 |
| 0035, 0036 | PROVISIONAL | Kinds outside the declared eight (S0021 L48, L54–55 verified); B-06. | §3.6 |
| 0037 | PROVISIONAL | Tensions L89 vs L115 and L91 vs L159 verified. | §3.6 |
| 0041 | PROVISIONAL | n=1 actual case; the second case is hypothetical (S0022 L150). | §3.6 |
| 0043 | PROVISIONAL | Defined by example (S0022 L104, L106). | §3.7 |
| 0045 | PROVISIONAL | Lifecycle objection stands; its ground was withdrawn by the source (L73–79); B-06. | §3.7 |
| 0065 | PROVISIONAL | Rests on absence (S0026 L39, L128). | §3.8 C4 |
| 0067 | PROVISIONAL | "references" has no decision (S0026 §5 verified). | §3.8 C8 |
| 0090 | PROVISIONAL | A map of five sources, by its own scope not exhaustive. | §3.9 |
| 0094 | PROVISIONAL | Ded, unreviewed; the three-question split is coherent. | §3.9 C7 |
| 0095 | PROVISIONAL | A stipulation; scope dropped downstream (B-01). | run sense, explicit knowledge |
| 0097 | PROVISIONAL | The independence examples hold; the type and instantiation criteria rest on Ch. 6 (later). | S1 spaces |
| 0098 | PROVISIONAL | S0/GKC attribution U; the S2 bound is disputed; B-11. | §3.10 |
| 0162 | PROVISIONAL | (ii)⇒(i) verified; order dependence open (T3-21a). | stated case set |
| 0184, 0185 | PROVISIONAL | F37 kept open (DB-5); §9.20.8 shows them neutral for the kernel's F/Δ rows. | §3.1 |
| 0258 | PROVISIONAL | Non-circular with the exclusion clause; with G = {I-1…I-11} it decides choices only (consistent). | stated G |
| 0260 | PROVISIONAL | Lifecycle sense fixed by a choice of the Professor. | §3.5 |
| INVALID: 0003, 0006, 0009, 0030, 0033, 0038, 0039, 0042, 0044, 0046, 0057, 0066, 0091, 0096 | checked as restated: consistent | Section, register reason and TODO agree for each. For 0003, §3.1 L52–58 keeps the older ground and the restated ground sits in L104 (F-09); both are present. | — |

## 4. Coverage (pointers, TODO, change log)

| Pointer or row | Status | Home |
|---|---|---|
| All §/Ch. pointers in the 13 files | mechanical check: 245 resolved, 0 unresolved | — |
| Sample read by content: §6.3 C7 (five readings), §2.8.1 (subject and evaluation scope), §1.9 (feeds authority), §5.3 (S0029), §6.1 C4 | hold | as cited |
| §6.1 C5 (for "standing") | misdirected | B-16 |
| §3.7 L15 "not checked whether Ch. 8 uses §3.7" | resolved elsewhere | 08.00-index L8; map L115 (B-07) |
| §3.1 F13 and F37 dependants | partly superseded | §9.20.7–§9.20.8 (B-17) |
| F11, F12 | still open | Ch. 9 and Ch. 10 hits are review IDs or "not decided" (§8.145, §8.143) |
| F8 | still open | map L130 |
| T3-01–T3-20, T3-21a–T3-24, T3-27, SEQ-0012 | still open | as stated |
| T3-21 | criteria apparently met | §3.2 L9 (B-18) |
| T3-25, T3-26, SEQ-0010, SEQ-0015 | resolved | links verified at §3.7 L31, L57 and §3.6 L110 |
| T3-28 | still open | no script in the book; mine is in scratch only |
| change log row 2026-10-19 §3.10 | consistent | §3.10 L23 matches "Now reads" |

## 5. Summary statements (03.SUMMARY)

| Statement | Verdict |
|---|---|
| Header; Block 1 §3.1–§3.4; §3.2; §3.3; §3.4 | restates |
| §3.5 "Platform concepts cannot enter the document vocabulary" | drops a qualifier (B-23) |
| §3.5 rest; §3.6; §3.7 | restates |
| §3.8 "four relation orders, not one hierarchy (CON-0064, validated, one clause H)" | drops a qualifier (S0026's listed edges) |
| §3.9 "a governed capability is not an artifact (CON-0095, provisional convention)" | drops a qualifier (run sense; explicit knowledge) |
| §3.9 rest | restates |
| §3.10 "Laminar families form forests" | drops a qualifier (non-empty) |
| §3.10 rest | restates |

## 6. Qualifier check
**Part A, the tool:** it reported 1 qualified claim and 1 flag.

| Flag | Disposition | Reason |
|---|---|---|
| H, §3.10 C3, "only", header L97 | false alarm | Every body sentence keeps the per-pair, per-criterion scope; the claim is itself the verdict. |

**By hand, missed by the tool:**
- index rows §3.8 and §3.9 (B-15);
- map L22 (B-04), L26 (B-03), L130 (B-05), L132 (B-01);
- register CON-0064 basis and CON-0095 meaning;
- summary (§5).

The tool also missed the qualified headers §3.9 C2 ("scope: running only") and §3.10 C6 ("conditional"). False-alarm rate here: 1 of 1.

**Part B, the body:**

| Claim | Body sentence (quoted) | Inside / outside |
|---|---|---|
| §3.9 C2 (running only) | "Knowledge is not an artifact, so it does not run." | inside |
| | "Only the **governed** capability … is, by this convention, not an artifact and not a runtime." | inside |
| | "C2 is restricted to **explicit** knowledge" | inside |
| | in C1: "Under it, A is false of governed capabilities." | **outside** (B-01) |
| | in C1: "Adopting it would close F11" | **outside** (B-01) |
| §3.10 C3 (only) | "'nested' and 'adjacent' do not exclude each other" | inside |
| | "there are **three** cases" | inside |
| | "*Not established as a corpus fact:* that any two S1 spaces actually overlap." | inside |
| §3.10 C6 (conditional) | "By membership: not nested, if…" | inside |
| | "By type: possibly nested" | inside |
| | "By authority: not nested for the domain-knowledge subject, because the product team holds that authority" | **outside** (B-12) |
| | "By instantiation: related" | **outside** (B-12) |
| | "This narrows F8 for one pair and settles nothing." | inside |
| §3.9 C4 (scope S0043) | "So running is not sufficient for enforcement." | inside |
| | "Enforcement is running plus a block over the path of the action" | **outside** (B-02, B-13) |
| | "an instruction … 'is not a security boundary' [S1052]" | **outside** (B-13) |
| | "Enforcement point and authority boundary are different things." | **outside** (B-13) |
| §3.9 C1 (five sources) | "The corpus uses 'capability' both…" | **outside** (B-14) |
| | "A conflicts with B or C only for the governed referent." | inside |
| §3.9 C3 (I-11 as stated) | "I-11 … is of this kind as phrased" | inside |
| | "Whether such a statement is checkable depends on how it is phrased" | **outside** (B-14) |
| §3.9 C5 (act sense) | all sentences | inside |
| §3.9 C6 | all sentences | inside |
| §3.10 C1 | all sentences | inside |
| §3.10 C4 (membership) | "is only a **preorder**" | inside |
| | "containment is a tree if…" | inside, but wrong (B-05) |

## 7. Checklist (REVIEWER-NOTE item 11)

| Claim | Missed home or overstated lineage | Evidence |
|---|---|---|
| §3.9 C4 / CON-0092 | missed home §2.9 Connection 1 | B-02 |
| §3.10.2 "S2 and S3 partly one line" | overstated lineage | B-11 |
| §3.3 L23 (two passes from the same day) | none: stated as persistence, not as "not independent" | S0009 L42–43 |
| §3.9 C4 counts as "one line of support" (§2.10) | none: one identical table, counted once | §2.10 L44 |
| Standing: §3.5 L54, §3.6 L5, §3.10 C8 | none: recommendation, generated candidate and external direction are each kept as such | — |
| Anchors | S1052 L844 → L836 (B-09); "[P-8]" (B-10's neighbour, B-08) | — |
| Other anchors spot-checked (S0016, S0009, S0020, S0021, S0022, S0026, S0043, S0166, S0889, S1524, S0005, S0012, S0013, S0033, S0035) | hold; quote tool 72 found / 0 not found | — |

## 8. R2 (`--scope 03`; 130 candidates in scope)
- **Tier A:**
  - Tier-1 (03.06 L110): glossed in the same line, homed at §6.1 C3. Acceptable.
  - BRM-1 (03.06 L114): glossed as "An earlier ruling"; S0024 L185 verified. Acceptable.
  - API-006 (03.09 L77): glossed by its text; S1524 L286 verified. Acceptable.
  - RT-001 (03.09 L115): glossed; S1052 L1133 verified. Acceptable.
- **Tier D, defined in place:** dispatch, technical-service, platform-service, space-in-space, multi-tenancy.
- **Tier D, standard mathematics, acceptable undefined:** reflexive-transitive, forest, cyclic, node, well-typedness, propagation/oriented.
- **Tier D, "back-edge":** quoted from S0026 L103. Acceptable.
- **Tier D, minor:** "source-project" (03.06 L110) is unclear but minor; "ideal" (03.10 L137) is EXT-029's term, labelled Hyp.
- **Tier D, the remaining ~110** (plain, keep, agree, still, data, edge, …): ordinary English in its ordinary sense. No finding.
- **Tier D, "tallie", "dispatche", "distinguishe", "diagnosi":** the tool's plural folding, not words.

## 9. SEQ order of Ch. 3
- The chapter reads in order, except for the forward dependencies the index's Order note names (§3.9–§3.10 on §6.1 and §6.3).
- Two forward dependencies it does not name (B-21).
- Local forward references are pointers only and use nothing before it is defined: §3.2 L13 to §3.3's test; §3.1 L65 and §3.4 L5 to §3.4 and §3.8 C6.

## 10. Coverage of sections

| Section | Read |
|---|---|
| 03.00–03.10, 03.99, TODO.md, SUMMARIES/03.SUMMARY.md | in full |
| Register rows of the 48 Ch. 3 concepts | in full |
| Map lines L15–27, L83, L115, L124–156, L468–500 | in full |
| Ch. 2, 6, 8, 9, 10 | only the cited lines listed in §12 |
| Corpus | only the cited lines, not whole files |
| THEORY-MAP outside those lines; BOOK-OUTLINE | not read (BOOK-OUTLINE seen only as tool output) |

## 11. Summary (≤15 lines)
1. Ch. 3 is sound within its stated scopes. Quotations hold (72 / 0); counts and the laminar computation were reproduced.
2. One high finding: B-01. The run-only convention CON-0095 is restated as deciding A for governed capabilities generally and as able to close F11.
3. One missed earlier home: B-02. §2.9 Connection 1 already holds CON-0092's non-sufficiency, and T2-05 tracks the enforcement homonym.
4. Dropped qualifiers concentrate downstream of the sections: map L22, L26, L130, L132; register (CON-0064 basis, CON-0095 meaning); index rows; summary.
5. Body defects: forest vs tree (B-05); C6 premises not named (B-12); C4 header scope (B-13); C3 generalisation (B-14).
6. Two anchor errors (B-08, B-09) and one attribution inconsistency (GKC, B-10).
7. Stale text: B-06, B-07, B-17, B-18, B-19, B-22.
8. Verdicts: 4 VALIDATED (second verdicts; CON-0064 by clause), 30 PROVISIONAL, 14 INVALID consistent as restated.
9. The qualifier tool flagged 1 (a false alarm) and missed every hand-found drop.
10. No critical finding.

**Process independence:** a separate process from the other reviewers, with no access to their reports. It is not personal independence: same model family, same estate.

**Out of scope, one line each:**
- §6.1 C4's heading "necessary, not sufficient" contradicts its own note "refuted as a necessary condition".
- Ch. 2 change log L27 still says "CON-0034 invalid" (reviewer A).
- §8.96 C6 L79 cites S1052 L844 and may carry the B-09 anchor error.

**Differences between rules and the decision record noticed:** none.

## 12. Files opened, commands and searches
**Files read with the Read tool:**
- the review folder: `COMMISSION-B.md`, `REVIEWER-NOTE.md`, `SCOPE.md`;
- `03-methodology/REVIEWER-INSTRUCTIONS.md`;
- `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`;
- copy `06-theory/manuscript/chapter_03/`: 03.00, 03.01–03.10, 03.99-change-log.md, TODO.md;
- copy `06-theory/manuscript/SUMMARIES/03.SUMMARY.md`.

**Read by line with sed, grep or awk (copy):**
- `CONCEPT-REGISTER.tsv` (Ch. 3 rows);
- `THEORY-MAP.md` L1–40, L128–156, plus grep for §3 and the forks;
- `chapter_09/09.20-the-state-space.md` L1–60, L115–185;
- `chapter_06/06.01-method-binding-evidence.md` L15–82;
- `chapter_02/02.09-how-strongly-a-rule-binds.md` L10–40;
- `chapter_02/02.10-the-rules-with-meaning-and.md` L40–48;
- `chapter_08/08.00-index.md` L8;
- `chapter_09/09.01-kernel-scaffold.md` L89, L137;
- grep for F11 in 09.21, 10.05, 09.19, 09.22; grep for F12 in 08.145, 09.13, 08.143.

**Allowed list:** `CORPUS-ALLOWED.tsv`, grep by S-ID and for GKC, RQ-002, PKSM.

**Corpus lines read**, each path from the allowed list:
- S0016 (L10–154, L121–135); S0009 (L24–111); S0008 (L23, L24, L37); S0012 (L93); S0013 (L75, L77);
- S0020 (L27–148, L63–71); S0021 (L7–170); S0022 (L5–191, L34–51); S0024 (L124–149, L185–189, grep);
- S0026 (L10–128, L64–103); S0043 (L25–112); S0166 (L23–797); S0889 (L9–1128);
- S1052 (L80–1655, L838–846, L1128–1140, grep); S1524 (L194–900, grep);
- S2221 (L155–160, L194–197, grep); S0651 (L51–66); S0005 (L26); S0033 (L113–114); S0035 (L144).

**Tools**, each run on the copy with `--root` where the tool takes it; outputs written to my scratch directory:
- lane `qualifier_check.py --section 03.01 … 03.10`;
- lane `corpus_quote_check.py` on the 10 section files;
- lane `mechanical_checks.py --files` on the 13 files;
- lane `undefined_terms.py --no-corpus --scope 03`;
- lane `register_home_check.py`;
- lane `inbound_citations.py` for: "§3.9 C2", CON-0095, "§3.9 C4", CON-0092, "§3.8 C3", CON-0064, "§3.8 C6", "§3.10 C4", "§3.10 C6", CON-0098, CON-0035, CON-0036, CON-0034, CON-0045, CON-0047, CON-0011, "§3.10 C3", "§3.6 C1";
- copy `book_search.py` for: F11, F12, F37, F8, F2; "enforcement consequence", "one line of support"; "five readings", "evaluation scope", "feeds authority", S0029, M(β); "plus evidence", "M(", β; "§3.7", CON-0047, "falsification by projection"; GKC allowed/attribution; "S1052 L844", "[P-8]", "partly one line", "only carrier", "is a tree if";
- copy `book_search.py --help`.

**Other commands:**
- `test -f` on candidate paths: copy chapter_03 index, THEORY-MAP, SUMMARIES, CONCEPT-REGISTER, BOOK-OUTLINE (absent at the tested path), copy and lane tool paths;
- `wc -l` on the Ch. 3 files, the role file, the register and the corpus files;
- scratch script `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/scratchpad/cons0597-b/laminar.py`, run with `python3 -I`; output 1940 0 946.

**Outputs:** in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/scratchpad/cons0597-b/`: qualifier.txt, quote.txt, mech.txt, r1.txt, r2.txt, r3a.txt, r3b.txt, bs_*.txt. The harness also saved one long R3 output to its own tool-results file; I did not open it.

**Item-5 files:** none reached. I opened no working chapter, map, register, outline or summaries file, nothing in `00-access/`, and no `02-FILES.jsonl`; I ran no git command. I saw lines of Ch. 2 TODO, Ch. 2 change log and BOOK-OUTLINE only as R3 tool output.
