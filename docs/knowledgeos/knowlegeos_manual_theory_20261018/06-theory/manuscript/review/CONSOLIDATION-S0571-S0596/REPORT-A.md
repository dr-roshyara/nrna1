CONSOLIDATION S0571–S0596: REPORT A

## 0. Starting-context disclosure (D-T1)

| Item given to me | Used? Where |
|---|---|
| The user's private global CLAUDE.md (model IDs, SDK, agent-loop notes) | Not used |
| Project CLAUDE.md (PublicDigit platform overview) and `.claude/CLAUDE.md` (engineering process EP-01..03, methodology freeze, DDD loop, plan, session and commit rules) | Not used. No project rule shaped any verdict. The methodology-freeze text was not applied. |
| git status snapshot (branch `election-flow-updated`; modified and untracked files, including lane files such as `tmp/corpus-reading/START-TIMES.tsv`) | Not used. I opened, searched and inferred nothing from the file names it listed. |
| Recent commit subjects (including "consolidation S0571–S0596 frozen copy", "briefs prepared", "access record entry") | Not used beyond knowing that the copy exists |
| System prompt: role as independent reviewer in the kos manual-theory lane (binding order, read-only, file limits) | Used, for limits and report form |
| Commit-attribution reminder; MCP server instructions (Docs, Meetings, Data, easel) | Not used |

## 1. Summary (≤15 lines)

1. Ch. 0 and Ch. 1 §1.1–§1.12 were read in full. 25 findings: 2 high, 23 normal, no critical. Nothing found invalidates a foundational derivation.
2. High, A-01: three places say "zero formal feedback" or "never closed formally" next to "formal ≈2" in the same lines and in §1.8's own table. The corpus confirms ≈2 formal promotions (S0014 L43) and one formal traversal (S0027 L80).
3. High, A-02: the register keeps CON-0020 INVALID for a reason ("re-analysis, staleness lower standing") that §1.6 L42 and CON-0163 call open, with no source.
4. Missed homes, as REVIEWER-NOTE item 11 anticipated:
   - §9.13's grant-period lapse is missing from §1.6 and CON-0019 (A-12);
   - §9.10 Q6 is missing from §1.7 (A-13);
   - §1.16.1 is missing from §1.10 (A-15);
   - §1.16.4 (INV-A1) and §8.145 C2 are missing from §1.12-1 (A-14).
5. Overstated lineage: §1.6 L9 (A-05), §1.9 L49 (A-06), §0.5 L55 (A-21). §1.8 L27 also turns LA-4's necessary condition into a sufficient one and reads "by another" as "independent" (A-04).
6. Headers stronger than their bodies: §1.6 L35 (A-03), §1.10 L7 (A-08), §1.11 L79 (A-09).
7. Stale text:
   - "cited-only" in §1.11 L21, although §1.8 now reads the primary source (A-10);
   - "I-7(S0008)", whose numbering document is S0021 L111 (A-11);
   - concept tags at §1.2 L76 (A-16) and §0.2 L51 (A-17).
8. Qualifier check, Part A: the tool found 0 qualified claims and gave 0 flags. Ch. 0–1 have no "**Cn.**" headers, so its false-alarm rate here cannot be measured. My hand check of index rows and map lines found dropped qualifiers in 3 index rows and 5 map lines (A-19, A-20).
9. Concept verdicts: 12 agreed as graded; CON-0019 VALIDATED (second verdict, restricted); CON-0186 VALIDATED as a faithfully recorded target. The CON-0018 and CON-0020 restatements have problems (A-16, A-02).
10. Mechanical checks: 268 § references resolved, 0 unresolved, no duplicates. Quote check: 75 quotes found, 0 not found. R1: 0 flags.
11. R2: 5 tier-A and 166 tier-D candidates judged. One finding (AD-1, A-23).
12. Many sources cited by Ch. 0 and Ch. 1 are not on the allowed list: Charter, DevConst, GKC, PKSM, Synth, Meta-Model, DG01, v3 and the 08-16 knowledge-transfer set. Claims resting on them were checked for internal consistency only.

**Process independence:** independence here is process independence, not personal independence. I saw no other reviewer's report, opened none of the other commissions, and no part of this review came from the author's session.

## 2. Findings

| ID | Section | Finding | Sev. | Evidence | Correction | R3 lines (disposition) | Class | Resolved when |
|---|---|---|---|---|---|---|---|---|
| A-01 | §0.2 L9; §0.7 L33; §1.8 L29–30 | "Zero formal feedback into governance", "never closed formally" and "fed back … zero times" stand next to "formal ≈2" in the same lines and in §1.8's table (L68, L72, L75). This is an unreconciled contradiction about an empirical count. | high | S0014 L43: "the formal ES-006.1 ladder ≈2", an agreed fact. S0008 L69: "≈2 formal". S0027 L80: "formal n=1". GA L376–378 could not be checked (not allowed). | Attribute "zero" to GA (08-16) as GA's own count, with its unit; state the corpus counts and that "formal" is defined differently (CON-0070, §4.1). Otherwise drop "formal" from the zero statements. | §0.8 L27, weak point 3 (scoped already; check after the fix); THEORY-MAP L13 (change, see A-19); 01.99 L54 (history, no change) | other (contradiction) | the three lines agree with §1.8's table |
| A-02 | Register CON-0020; §1.6 L42 | The restated INVALID reason "the reversibility clause refuted (re-analysis, staleness lower standing)" contradicts §1.6 L42 and CON-0163 ("whether re-analysis or staleness also lower it is open, with no source and no Ch. 4 text"). Under W11 a counterexample with no source is not a demonstrated defect. Checked as restated, not re-litigated. | high | Register rows CON-0020 and CON-0163; §1.6 L42 | Settlement to choose: cite the demonstration, or regrade by W11 (a fault of support gives PROVISIONAL, with CON-0163 carrying the restated form). | CON-0020 concept lines: §1.6 L42, BOOK-OUTLINE L116, register L21 (check after the decision) | other (concept status) | the register reason and §1.6 L42 agree |
| A-03 | §1.6 L35, L46 | The header "Evidence is necessary, not sufficient: two keys" and the body sentence "Neither opens the door alone" state the general form. The same paragraph's consolidation note grades that general form INVALID; it is VALIDATED for promotion along an evidence ladder only. The text also calls the evidence condition A1's "converse", which it is not (A1: a standing change requires an act). | normal | §1.6 L35 note; S0018 L105, verified: "promotion requires BOTH" | Header: "For promotion along an evidence ladder: evidence is necessary, not sufficient". "Neither … alone" gets "for promotion". Replace "converse" with "a companion necessary condition". | THEORY-MAP L62 (no change) | dropped qualifier | done |
| A-04 | §1.8 L27 | "One occurrence is an observation; a second, independent use justifies structure" turns LA-4's necessary condition ("only at n ≥ 2") into a sufficient one. It also replaces "exercised by someone other than the originator" with "independent"; another actor is one factor of independence, not independence (§8.06 C1). | normal | S0028 L142, verified | "A second use, by another, is necessary (not sufficient; S0028 L142 adds a pattern from ≥ 2 instances)" | §6.04 L41, "shares only independent exercise … condition 2" (change, out of scope); §5.03 L42, §6.01 L34, register CON-0076, BOOK-OUTLINE L98, L121 (no change) | dropped qualifier; overstated lineage | done |
| A-05 | §1.6 L9 | "Stated independently in a document that never read that code [GA]" is reported as Src. On the record, independence can be refuted but not established (§8.06 C3, CON-0127), and "never read" is an absence claim (CON-0120). | normal | §8.06 C3; GA not checkable | "GA reports … a document that, GA states, never read the code; independence not shown (§8.06 C3)" | §1.6 section-only lines; map L37 (no change) | overstated lineage; missed home | done |
| A-06 | §1.9 L49 | "My theoretical criterion … and the ARB's rule … are independent and agree" is ambiguous between logical distinctness and evidential independence. The criterion was formed from TR, which belongs to the same 08-16 track as DR-AB. | normal | Ch. 1 index L10–11; §1.9 L39, L45 | "Logically distinct (neither implies the other) and agree; not shown evidentially independent" | section-only (no change) | overstated lineage | done |
| A-07 | §1.9 L25 | "Ded: the ladder is a sequence of representation transitions … nature stays the same". Stage 5 adds verifying tests, which are new claims (a derivation, §0.4 move 1). DR-AB's stage 2 adds an owner, which is not a representation. | normal | §1.9 L13, L53 | Label Int; scope the reading to stages 1–4 | section-only (no change) | other (label) | done |
| A-08 | §1.10 L7 header; 01.00 L48 | The header "Identity must be independent of location" overstates the body's own Ded: the requirement is stability under every permitted move, and location-free ids suffice but are not necessary. The index row "needs governed names" drops I-0's scope (assigned identifiers; content-derived identity for immutable entries, §9.16 R2). | normal | §1.10 L7, L35; THEORY-MAP L35 (correct) | Header: "Identity must survive every permitted move (S0031)"; add "assigned" to the row | §8.140 L4, §1.10 L35 (no change) | dropped qualifier | done |
| A-09 | §1.11 L79 | The header "Spaces nest; a deployment is a nested space" asserts what the body classifies as undetermined: S0013 contests it and F8 is open. | normal | §1.11 L80; THEORY-MAP F8 | "S0012: spaces nest …; contested (S0013); undetermined (F8)" | §3.10 (no change) | dropped qualifier | done |
| A-10 | §1.11 L21 | "If the cited tier model holds (cited-only, E-02)" is stale: §1.8 L3 reads the primary source S0028 (Src, CANDIDATE). The formula "a PKS is the set of the platform's methods instantiated…" also sits against I-7(RO), "A PKS never contains reusable Method" (S0021 L111; §1.11 L64). | normal | §1.8 L3; S0021 L111, verified | "If S0028's tier model holds"; "a PKS holds one product's bindings and evidence, referencing the platform's methods" | section-only (no change) | other (stale) | done |
| A-11 | §1.9 L80; §1.11 L64; §0.5 L46; TODO T0-08 | "I-7(S0008) … S0008 does not name the document that numbers it": the numbering document is the Relationship Ontology, which the book has read. RO's I-8 is "Governance precedes automation" (S0021 L112), which bears on T0-08's question. | normal | S0021 L101–115, verified; T0-01 already cites S0021 §4 | Write I-7(RO) and I-8(RO) (Ch. 1 index L25); T0-08: S0021 L112 (2026-08-02) numbers it I-8; whether it was first is still open | 01.00 L25 (no change); T0-01 (no change) | other (stale attribution) | done |
| A-12 | §1.6 L31, L33, L41; register CON-0019 | The time condition is stated only as "the act falls within the grant's validity period", with "Ded, not ruled". The settled evaluator (§9.13 L87, L129, Θ_f) adds that current authority lapses at the end of any cited grant's period (conjunctive over cited grants; authorization disjunctive) or of the adoption's validity, with no further act. This is §9.13's grant period, a missed home. | normal | §9.13 L87, L129 | Add a pointer to §9.13 L87, L129. Qualify CON-0019's "reversible only by a further act" with "or by the expiry of a term an act set". | §0.6 L12 (cites §9.13 already; no change); THEORY-MAP L31 (change, see A-19) | missed home | done |
| A-13 | §1.7 L7, L10, L18 | No pointer to the later homes: §9.10 Q6 (a candidate question; condition: a read rule, OQ-25; deny-all meets it without one; the lattice model of information flow) and §9.20 L137. Part B: the formula (L7) and consequence 1 (L10) are stated outside the heading's "unless widened by a recorded act", which arrives only at L12. | normal | §9.10 L94, L179; §9.20 L137 | Add "(unless widened by a recorded act, item 3)" to L7 and L10; L18 cites §9.10 Q6 and §9.20 | §9.10 L94, L238; §9.11 L49; §10.03 L103 (no change); BOOK-OUTLINE L31 (change, out of scope) | missed home; dropped qualifier | done |
| A-14 | §1.12-1 | "A report of an act is not the act" has two homes: §1.12-1 (DR-AB L9) and §1.16.4 L69 (INV-A1, from AB). Neither cites the other for this claim, and §8.145 C2 (W-10) homes it at §1.16 L69 only. | normal | §1.16 L69, L96; §8.145 L57, L98 | §1.12-1 cites §1.16.4 and §8.145 C2; declare one home | 1.12-1 has no inbound lines | missed home | done |
| A-15 | §1.10 L29 | "'One owner per invariant' cannot be checked" does not cite its home §1.16.1, which calls itself a refinement of §1.11. | normal | §1.16 L5–15 | Add "(§1.16.1)" | — | missed home | done |
| A-16 | §1.2 L76 | The CON-0018 tag gives the old reason ("three senses; T1-07, T1-52"). The settlement (C-06) reworded it: the defect is the merge of "how much to trust" (evidential) with "changed only by a governance act" (authority), and an open question is not the defect. | normal | Register CON-0018 history | Restate the tag as in the register | CON-0018 concept lines (10): T1-52 header (check) | other (stale) | done |
| A-17 | §0.2 L51 | Reason (ii), the conflict with CON-0027's purpose, is still listed as a CON-0025 fault. The settlement (C-01) found that this conflict rests on S0019 L173, which the annotation withdraws, so it counts against CON-0027. | normal | Register CON-0025 history; S0019 L23–29, L173, verified | Add the settlement's note at (ii) | T0-14 (no change) | other (stale) | done |
| A-18 | §1.1 L7, L43 | CON-0039 is cited without its INVALID status (close to definitional, SEQ-0012). L43 calls "a body of knowledge is inert" "a strong, testable architectural claim"; with the line drawn by "who executes", it is testable only once "execute" is fixed independently (F11). | normal | Register CON-0039 basis | Tag CON-0039 as INVALID; scope "testable" to F11 | — | dropped qualifier | done |
| A-19 | THEORY-MAP L13, L31, L32, L40, L131 | Dropped qualifiers in map lines: L13, "well evidenced" (§0.1: agreement, not independent confirmation) and "nothing has been validated in use" (§0.8 L27: in the sources read for Ch. 0, a search result); L31, "scope and time … Ded, not ruled" (§1.6 item 4); L32, definitions given without CON-0016 provisional and CON-0017/0018 INVALID; L40, "unless widened by a recorded act" and "necessary, not sufficient"; F9 L131, the partial answer (§0.6 L18). | normal | Lines as cited | Restore each qualifier | — | dropped qualifier | done |
| A-20 | 01.00 L44, L45 (with heading §1.6 L1) | The §1.7 row drops the heading's "(unless widened by a recorded act)". The §1.6 row and heading, "Nothing but an act confers authority", lack "recognized standing, given A1 (stipulated)" (body L13, L21). | normal | Body lines as cited; BOOK-OUTLINE L13 has the qualifier | Restore both | — | dropped qualifier | done |
| A-21 | §0.5 L55 | "Two of three same-day sources (S0007, S0014) read it as a candidate" counts sources from one programme on one day as votes. Corroboration is counted in independent information (§8.06 C4). | normal | §8.06 C4 | Rest the reading on S0014 citing the instrument's own note; drop the count | — | overstated lineage | done |
| A-22 | §0.6 L14; §0.2 L61 (SEQ) | "ι" and "reserved decision 4" are used before they are introduced, with no gloss; "fork F1" also has no gloss (it is defined at THEORY-MAP L123). | normal | — | Gloss each at first use | — | other (SEQ) | done |
| A-23 | §1.9 L55 (R2) | "AD-1" is a source identifier with no gloss. | normal | R2 tier A | Gloss it, or cite by statement | — | other | done |
| A-24 | TODO T0-01, T0-07 | T0-01 omits the citation convention adopted in Ch. 1 index L25 (consolidation S0253–S0277, A-17). That convention meets half of the row's criteria as a book convention, not a recorded decision. T0-07's evidence column omits §0.3 L81 and §1.6 L51, which the text labels "evidence for T0-07". | normal | Lines as cited | Update both rows | — | other (stale) | done |
| A-25 | §0.7 L13 | "The argument holds:" is stated before its condition at L18 ("Valid, given that evaluations stay small…"). | normal | — | "The argument holds on one condition (below)" | — | dropped qualifier | done |

## 3. Concept verdicts (my sections only)

Roles are recommendations under W8 (register role column, "filled on next review").

| CON | Verdict | Reason | Scope / suggested role |
|---|---|---|---|
| CON-0016 | PROVISIONAL (agree) | Valid only as "two independent questions". Both factors are INVALID as stated. The S0018 L104 guard (verified) is an untested candidate counterexample to independence. | Two questions; core |
| CON-0017 | INVALID, as restated (consistent) | generated/derived is not a partition; there is no value for original human work. S0018 L65 verified. | Core survives (origin immutable, ≠ standing) |
| CON-0018 | INVALID, as restated (consistent in the register) | The tag in the text is stale (A-16) | core |
| CON-0019 | VALIDATED (second, independent verdict), restricted | S0018 L61 verified: "a decision by a named role", "only by a further act (supersession)". It cannot be effected by evidence (L67–68). A lapse at the expiry of a term an act set (§9.13 L87, L129) is not a further act, so the meaning needs that clause (A-12). | Read "reversal" as change by act; lapse by an act's own term is outside it. Role: supporting/notation (A1 carries the result) |
| CON-0020 | INVALID, but the restated reason conflicts with the text | See A-02 | — |
| CON-0163 | PROVISIONAL (agree) | "Cannot be decreed" is faithful to S0018 L62 (verified); the other ways it can fall are open | supporting |
| CON-0021 | Register says "none in the text yet" (confirmed) | §1.6 table L39–42 and "all four" at L46 match the copy | — |
| CON-0022 | Register says "none in the text yet" (confirmed); PROVISIONAL | as above | — |
| CON-0024 | PROVISIONAL (agree) | One case (AIP-14), no counterexample attempt. Tension with MQ-7 (S0019 L163, verified). | application |
| CON-0025 | PROVISIONAL (agree) | Faults are of support. Text at §0.2 L51 is stale (A-17). | application |
| CON-0026 | PROVISIONAL (agree) | S0019 L100–107 verified; one organisation; holders overlap | application |
| CON-0027 | INVALID, as restated (consistent) | L173 against annotation L23–29, verified | application |
| CON-0028 | PROVISIONAL (agree) | The governing record is only quoted | application |
| CON-0044 | INVALID, as restated (consistent) | Counterexample: a voluntarily adopted standard; tagged "application" | application (tag right) |
| CON-0051 | PROVISIONAL (agree) | Named; basis undecided (S0023 L20–43) | application |
| CON-0076 | PROVISIONAL (agree) | S0028 L142 verified; (1) is implied by (3); (2) unjustified. Text at §1.8 L27 overstates it (A-04). | supporting/lens |
| CON-0084 | PROVISIONAL (agree) | Definition usable once the two senses of "adapter" are separated (S0031); the instance as realized is falsified (S0034 L28) | application |
| CON-0186 | VALIDATED (first independent verdict) | A faithful record of S0028's target: L32, L39, L149 verified (n=0, the generator is a person). It claims no realized identity. | As a target only; application |

Concepts cited and checked for use:
- CON-0039: status missing in the text (A-18).
- CON-0139 (§0.8) and CON-0120 (§1.5): used correctly.
- CON-0219 (§1.10): used correctly, scoped.
- CON-0070 (§1.8), CON-0072 (§1.10) and CON-0010 (T0-05): used correctly.

CON-0012, 0013, 0014, 0015, 0023, 0054 and 0266 are homed in §1.14 and §1.17, which belong to reviewer B. I did not judge them.

## 4. Coverage (pointers and TODO rows)

| Item | Status | Home |
|---|---|---|
| All § references in my 24 files | 268 resolved, 0 unresolved (mechanical); key ones read by hand | — |
| §0.6 L12 → §9.13; §1.2 L53 and §1.12 L23 → §9.15 L1–L11 | correct (L11 exists, §9.15 L157, L197) | — |
| §0.7 L26: "ten" kinds of nothing (§2.8.8) | holds; nothing beyond E10 found by search | — |
| §1.6 refined item 2 (time) | incomplete | §9.13 L87, L129 (A-12) |
| §1.7 "Open" | still open; later home missing | §9.10 Q6, §9.20 L137 (A-13) |
| §1.12-1 | duplicate home | §1.16.4 L69; §8.145 C2 (A-14) |
| T0-01 | open; partly met by convention | Ch. 1 index L25 (A-24) |
| T0-02 | open; partly decided (b) | §10.1.3 |
| T0-03, T0-03a, T0-03b | open; its ledger runs only to §8.29 and later framings were not traced | — |
| T0-04, T0-05, T0-06, T0-09, T0-10, T0-11, T0-13 | still open (no resolution found by search) | — |
| T0-07 | open; evidence column incomplete | §0.3 L81, §1.6 L51 (A-24) |
| T0-08 | open; a candidate numbering found | S0021 L112 (A-11) |
| T0-12 | open; nothing found by searching for "E-1" in this sense (other uses of E-1 are different senses) | — |
| T0-14 to T0-18 | open; headers carry the S0428–S0452 regrades | register |

## 5. Qualifier check

**Part A, the tool.** It reported 0 qualified claims and 0 flags, because Ch. 0–1 have no "**Cn.**" headers. There are no flags to dispose of, and no false-alarm rate can be measured for these sections.

Hand check:
- **00.00 rows:** clean. They are plain subjects with no qualifiers to drop.
- **01.00 rows:** §1.6, §1.7 and §1.10 drop qualifiers (confirmed; A-08, A-20). §1.8's "untested loop" is acceptable.
- **THEORY-MAP:** L13, L31, L32, L40 and F9 drop qualifiers (confirmed; A-19). L33, L35, L61, F1, F2 and F7 are clean.

**Part B, the body.**

| Claim (qualifier) | Body sentence (quoted) | Inside / outside |
|---|---|---|
| §1.7 heading ("unless widened by a recorded act") | "vis(d) ⊆ vis(s₁) ∩ … ∩ vis(sₖ)" (L7) | outside (A-13) |
| | "An assembled working context … may contain only claims every recipient may read." (L10) | outside (A-13) |
| | "vis(d) ⊆ ∩ vis(sᵢ) unless widened by a recorded act" (L12) | inside |
| | "So the bound is necessary but not sufficient." (L14) | inside |
| §1.5 "valid, conditionally" | "if representation is independent of nature, no answer about representation can settle a question about nature" | inside |
| §1.5 "claimed, not shown" | "There is only one runtime so far"; "the portability claim is a hypothesis (Hyp)"; "redundant at n=1 … deferred" | inside |
| §1.6 "Ded, given a stipulation" | "given A1, none of them can change recognized standing"; "Each 'X ≠ authority' is a consequence of A1"; "It does not rest on A1 alone" | inside |
| §1.6 L35 "necessary, not sufficient" (restricted to promotion by its own note) | "the converse condition for promotion" | inside |
| | "Neither opens the door alone." | outside (A-03) |
| §1.8 heading "(a target)" | "The relation is generative" (as S0028's model); "The generative relation is a target, not an observed identity" | inside |
| §1.8 "the formal loop" | "has fed back into governance or capability zero times" | outside (A-01) |
| | "has never once operated end-to-end" | inside (the head is n=0) |
| | "strengthens … weak point 3 … with a measured count" | outside (A-01) |
| §1.8 L27, "only at n ≥ 2" | "a second, independent use justifies structure" | outside (A-04) |
| §1.11 "evidence about boundaries, not proof" | "insufficient by itself to establish a single one"; "rests on three supports"; "Hyp (source-downgraded, n = 1)" | inside |
| §0.2 L61 "for the vision only" | "It does not dissolve F1 for the mission"; "F1 stays open for the mission" | inside |
| §0.5 "not from I-11 alone" | "I-11 is not sufficient alone"; "I-4, I-5, I-8 and I-10 remain underived" | inside |
| §0.7 "Valid, given that …" | "The argument holds:" (L13) | outside (A-25) |
| | "Valid, given that evaluations stay small" (L18) | inside |
| §1.1 "provided 'knowledge' includes configuration" | "So 'knowledge does not execute' survives, provided …" | inside |
| | "This is a strong, testable architectural claim." (L43) | outside (A-18) |
| §1.4 point 2 "consistent with … do not show it" | "consistent with criteria causing closure; they do not show it" | inside |
| §0.4 "exactly two (the source's count)" | "'exactly two' is GKC's claim, not the book's" | inside |

## 6. Checklist (REVIEWER-NOTE item 11)

| Claim | Missed home or overstated lineage | Evidence |
|---|---|---|
| §1.6 L31–33, CON-0019 | missed home: §9.13 grant period | A-12 |
| §1.7 | missed home: §9.10 Q6 | A-13 |
| §1.10 L29 | missed home: §1.16.1 | A-15 |
| §1.12-1 | missed home: §1.16.4, §8.145 C2 | A-14 |
| §1.6 L9 | overstated lineage; missed home §8.06 C3 | A-05 |
| §1.9 L49 | overstated lineage | A-06 |
| §0.5 L55 | overstated lineage; missed home §8.06 C4 | A-21 |
| §1.8 L27 | "by another" read as "independent" (§8.06 C1) | A-04 |
| §1.2 L58 (S0002, S0003, S0007 counted as one line) | compliant: S0002 L37 cites the Progression Model (verified) | — |
| §1.2 L98 (S0018/S0022) | compliant: the note says it is a conservative count, not a lineage finding | — |
| §1.6 L35 (S0018/S0002 counted as one line) | compliant: S0002 L37 restates S0018 and cites it | — |
| §0.1 L18; §0.3 L64; §0.5 L59 | compliant ("not independent confirmation", "not established", "one way only") | — |
| §0.4 I-7 "supersession is a link" | no defect; a pointer to §8.144 C1 ("the supersession link with no kind", T9-21) would help | — |

## 7. R2 (scope 00, 01.00–01.12)

Tier A (5):
- KT-8: glossed at first use (§0.6 L14; Ch. 1 index L27). False positive.
- LA-4: GA's label, glossed by the quote at §1.8 L27. No finding.
- AD-1: no gloss. Finding A-23.
- KBI-1: glossed ("a recorded absence"). No finding.
- PB-004: glossed ("PB-004 retrospective", quoted). No finding.

Tier D (166), each judged:
- **Defined or glossed in place (false positives):** authority-body, authority-field and authority-pair (defined in the list at §1.2 L83–87); well-founded (§0.1 L28); currency (§0.1 L27); canonicity (§0.3 L8, GKC's term, explained); back-flow (synonym of back-edge, §1.8 table); codification (glossed by its contrast with personalization). No finding.
- **Ordinary English with no term sense:** all the rest, in the tool's order: claim-based, colon, condemn, engineering-side, flowed, founding, model-to-platform, need-driven, second-product, throw-away, compact, tops, unfalsifiability, fuse, ought, same-day, underived, fused, human-made, pose, assembling, collect, distinguishing, instantiated, life, phenomena, travel, earned, formalize, sharper, unnumbered, empirically, maintained, retrospective, layered, satisfying, describing, isolated, nest, overwritten, growing, well-defined, horizon, overstated, undated, unrelated, encoded, expressed, overloaded, wins, connect, goal, informal, constrained, qualify, companion, traced, formally, raised, retention, clear, feed, widen, generalization, growth, described, assembly, documented, restriction, breached, granted, degree, genuine, inherit, piece, really, statistic, residue, anyone, skipped, task, slot, foundation, ever, existed, keys, explain, evolution, satisfy, caveat, refer, just, examined, rejection, seen, legitimate, pilot, proven, anywhere, separated, empirical, lose, primary, addition, serie, exercised, repeated, weaker, relied, weak, enumeration, small, theme, unique, whatever, lies, claimed, organisation, else, programme, themselve, local, schema, satisfie, specification, occurred, matche, everything, fourth, repository, refute, closing, compute, edge, appear, resolve, called, machine, contradict, together, nine, govern, qualified, something, treat, adopt, unless, quoted, exactly, plain, above, place, leave, once, rest, still, because, keep. No finding.

## 8. SEQ order of Ch. 0

The order §0.1 → §0.9 holds:
- the premises (T), (T′) and (R) are introduced in §0.5 before §0.8 and §0.9 use them;
- the invariants are introduced in §0.5 after §0.4's forward mention of GKC L65, which is acceptable;
- forward references to Ch. 1, Ch. 2, Ch. 9 and Ch. 10 carry pointers.

Exceptions are in A-22: ι and "reserved decision 4" at §0.6 L14, and F1 at §0.2 L61.

## 9. Coverage of sections

| Section | Read in full |
|---|---|
| 00.00–00.09, chapter_00/TODO.md | yes |
| 01.00–01.12 | yes |

Not checked:
- sources not on the allowed list: Charter, DevConst, GKC, PKSM, Synth, Meta-Model, Raw, Taxonomy, DG01, v3, EP01, GA, TR, DR-AB, AB, AG, SI, DR, PC, DE, V3, RS, SD;
- repository code (`Verdict.php`, `Assessment.php`, `config-guard.sh`, `design-check.sh`): not opened;
- background notes B-05, B-11, KT-8: not opened.

Claims resting on these were checked for internal consistency only.

**Out of scope, one line each:**
- 09.00-index row 9.15 says "legitimacy assumptions L1–L8"; §9.15 L197 has L1–L11.
- §6.04 L41 calls CON-0076's condition 2 "independent exercise" (see A-04).
- BOOK-OUTLINE L31 drops §1.7's "unless" qualifier (L96 keeps it).
- §8.145 C2 homes INV-A1 at §1.16 L69 only (see A-14).

## 10. Files opened, commands and searches run

**Instruction files opened (allowed):**
- `…/CONSOLIDATION-S0571-S0596/COMMISSION-A.md`, `REVIEWER-NOTE.md`, `SCOPE.md`
- `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`
- `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`

**Copy files opened (paths under `BOOK-UNDER-REVIEW/06-theory/`):**
- Read in full: chapter_00 00.00–00.09 and TODO.md; chapter_01 01.00–01.12.
- Lines read: chapter_01/01.16 L5–30, L60–75; chapter_08/08.06 L55–73; chapter_05/05.02 L20.
- Grep only: 01.16 headings; 08.145, 08.144 and 08.140 claim lines; 08.06 claims; 09.10, 09.13 and 09.15 (targeted lines); 08.31 (E-1); index rows in 08.00, 09.00 and 01.00.
- THEORY-MAP.md: L9–70, L105–112, L123–131 and grep.
- CONCEPT-REGISTER.tsv: rows extracted with a Python csv script.

**Corpus files (all on the allowed list), lines read:**
- S0002 L37; S0008 L69, L76; S0012 L152; S0013 L40, L101; S0014 L43
- S0018 L60–68, L94, L104–106; S0019 L23–31, L100–107, L163, L173; S0021 L99–116
- S0022 L27, L93 and a grep; S0023 L49–50, L168; S0027 L80
- S0028 L32, L39, L142, L149; S0032 L25, L27, L29, L59, L130, L132, L139, L198
- S0090 L30; S0095 L141

**Tool output files:**
- My own work went only to my scratch directory.
- Claude Code also saved one oversized tool output to its own results folder, under the user's home directory (not the repository), which I then read.

**Commands, all run on the copy with `--root` from the first call:**
- `undefined_terms.py --root <copy> --help`; `qualifier_check.py --root <copy> --help`; `mechanical_checks.py --root <copy> --help`
- `qualifier_check.py --root <copy> --section 00.01 … --section 01.12` (21 sections)
- `register_home_check.py --root <copy>`
- `undefined_terms.py --root <copy> --no-corpus --scope 00,01.00-01.12`
- `mechanical_checks.py --root <copy> --files <24 files>`
- `corpus_quote_check.py --help`; `corpus_quote_check.py <24 files>`
- `inbound_citations.py --root <copy> --help`, then on "§1.7" "§1.8" "§1.6" "§1.10" "§1.11" "§1.2" "§1.9" "§0.2" "§0.7" "§1.12" "1.12-1" "§0.5" "§0.1" CON-0018 CON-0019 CON-0076
- `<copy>/tmp/tools/book_search.py --help`; `book_search.py "\bE-1\b" "consumption model" "T0-12"`; `book_search.py "\bE1[1-9]\b" "kinds of nothing"`
- grep and awk on CORPUS-ALLOWED.tsv for the paths of S0002–S0034, S0090, S0095 and S0021
- `cat`, `sed` and `grep` on the files above

**Access deviations, disclosed:**
1. `ls` on the copy root `BOOK-UNDER-REVIEW/`: a directory listing over a book folder. It showed `06-theory` and `tmp`. Not relied on.
2. `ls -la` on the review folder CONSOLIDATION-S0571-S0596. It showed the names of the other commissions and C3-TERMS.tsv; I opened none of them.
3. One grep used a glob, `chapter_02/02.08*.md`. It printed nothing (stderr suppressed) and was not relied on.
4. `ls -la` on the single register file.

Nothing in `00-access/`, no sealed, hold-out or quarantine file, no working chapter file, no `02-FILES.jsonl` (the quote tool read it itself), and no git history, diff or blame was opened or run.
