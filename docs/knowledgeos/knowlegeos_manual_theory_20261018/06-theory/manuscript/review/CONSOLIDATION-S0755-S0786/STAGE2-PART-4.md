# Consolidation S0755–S0786: stage 2, Part 4

*2026-12-08. The Professor, session nrna1-0d, under Rulebook v1.7 §6.5. The edits are made on the working book, never on the frozen copy `BOOK-UNDER-REVIEW/`.*

*This file is written in two stages:*
- *first, before any edit, as **Part 4's commission**: §0–§5, sent to the Governance Engineer with the before-copies;*
- *then, as the edits are made, as **its change record**: §6 onward.*

**Authority:**
- *The Principal, addendum 2026-12-08T05:58:31Z (`783a23cdd`): the settlement proposal approved (Q1); Q2, D F12: "(ii) No, stays carried"; Q5 as recommended (E-01 applied without ruling on C209's F12).*
- *The approved proposal is `SETTLEMENT-PROPOSAL.md` (`eb3797250`); this Part follows its §0, §2, §4, §5, §6 and §8.*
- *The Principal's decisions on Part 3's verifier: 2026-12-08T12:07:09Z (`5e2ba0a34`; F4 is Part 4's) and 2026-12-08T12:27:49Z (`8b9e0a47f`).*
- *The Governance Engineer confirmed Part 3's verifier fixes against HEAD (`b7f9b80dd`), closed Part 3 and opened Part 4.*

## 0. Scope

§8.202–§8.204, with:
- their index rows (`08.00-index.md` L217–219) and the index note L220;
- THEORY-MAP L376–378;
- `08.SUMMARY.md` L432–434;
- `chapter_08/TODO.md` (T8-16, and new rows after L27);
- new change-log rows after `08.99-change-log.md` L507;
- the C208–C210 `WINDOW-NOTES.md`, which receive the moved administration (proposal §6).

**Findings:**
- reader E's E-01–E-17;
- reader E2's findings as the integration numbers them, E2-01–E2-13 (E2's own report numbers them E-01–E-13);
- reader G's G-01–G-06 and G-08;
- the E-05 group (E-05 = H 08.202:33 = S F2 + F2b);
- S F6 (= G-08);
- INT-02–INT-05;
- D F17 = E2-13.

**Carried in from earlier Parts:**
- **D F7 (Part 3, row 16, aligned down):** §8.204 L28 and L30 cite §8.200 C1 for S0763's Guidance ≠ Decision, which is now "in direction".
- **F4 of Part 3's verifier** (`VERIFIER-REPORT-PART-3.md` §7): the wording for §8.204 L30.
- **The 21 X4 flags** of Part 3's copies check (`STAGE2-PART-3.md` §12.2, code X4): flags on map L376–378 and summary L432–434 citing §8.199 C1, C2, C4, §8.200 C2, C3, C4 and §8.201 C3. Each gets a disposition after Part 4's edits.

**Not in Part 4:**
- **D F12** (role marks in summary block 17): carried, by the Principal's Q2 (ii).
- **G-07:** already repaired (`6b3816d61`).
- **C209's F12** (whether §8.203 C4 carries "no counterpart in D"): open, not ruled. E-01 does not depend on it (the Principal's Q5).
- **Part 5's items:** F5, F6, the index L214 copy, the title L1 copy and C2's "not adopted" flag (Part 3 §12.5), and T8-15's M_t and I-for-Interpretation inputs (12:07:09Z Q3).

## 1. Findings, sites and intended corrections

- **Origin:** E, E2, G, S or H = the reader's correction text, used as written unless a change is named; I = the integration's (its §6 combined wordings); P = the Professor's.
- **Verified:**
  - The integration verified E-01, E-02, E2-01 and E2-07; E-04 by arithmetic.
  - Every other finding was confirmed "on report" and is verify-first.
  - §2 gives what I read before writing this table.
- **Old text is kept, annotated in place**, as the chapters' convention requires. Each annotation names "consolidation S0755–S0786" and the finding.
  - **Exception, moved administration (rows 20, 29 and 51):** these get no annotation in place, as at Part 2's B-20 and Part 3's rows 6 and 25. The words go verbatim, with their lines, to the window's `WINDOW-NOTES.md` and to a change-log row.
- **Edits stay within single lines.** Line numbers do not move.
  - **New body text** (E-06's four bullets, E-14's Lineage readings, E2-05's candidate-proposition bullet) is not given a new line. It is appended to the end of the claim's last body bullet before "**Not a new concept.**", as a new italic-labelled sentence group: "*Lineage* [Int]. …", "*Candidate propositions* (…) [Int]. …". Line-anchored citations elsewhere in the book (R3 lists, the change log, the readers' reports) therefore stay true. **I ask the GE to confirm this form.**
- **Combined wordings** (integration §6):
  - "§8.203 C1's [Ded, from the file's own terms, with an Int step]";
  - "§8.203 C4's [Ded, from the file's own terms]";
  - "§8.202 C2's [Ded, from the file's own terms, with an Int step]".

### 1.1 §8.202 (window C208)

| # | Finding | Sev. | Site | Intended correction | Origin |
|---|---|---|---|---|---|
| 1 | E2-01 | **high** | C2 header L38 ("as sets of items the knowledge items lie among the assertions, the reverse inclusion [Ded, from the file's own terms]"); body L41 ("As items, every knowledge item is an assertion and not conversely, so the inclusion of items runs Knowledge ⊆ Assertion") | The label becomes "[Ded, from the file's own terms, with an Int step]" and names the reading: "reading "is" in "not every Assertion is Knowledge" (L832) as item identity; as tuples, K = (A, Justification, True) (L642) and (A, J, T_A) (L1454), neither inclusion holds". In L41 the reading is stated in the same words. The main verdict (an inclusion of components, not of items: title L1, .6 L88) stands. | E2; I |
| 2 | E-04 = E2-02(b) | normal | C3 header L48 ("leave −0.5 ≤ S < −0.2 … unassigned"); body L51 ("S between −0.5 and −0.2") | "−0.5 ≤ S ≤ −0.2". At L51, "S from −0.5 to −0.2 inclusive". | E, E2 |
| 3 | E2-02(a) | normal | C3 body L51 ("a diagram of ten labels") | "a diagram of eight labels". | E2 |
| 4 | E2-03 | normal | C3 header L48 ("the evaluation in direction with logical state kept apart from confidence (§8.136 C2)"); body L52 (the same clause) | **Choice: drop the clause.** The source's pair is acquisition mode against evaluation (S0776 L744–748); §8.136 C2's pair is logical state against confidence; the mapping is not shown. C4 already maps Support and Conflict to that home, which E2 judges apt. The clause "the mode of acquisition the route of knowing, not carried for content" stays. | E2; P (the choice) |
| 5 | E2-04 | normal | C2 body L45 (*Zero*: "The second is S0774's reply's Zero and S0767's (C1; §8.200 C4); the first is S0771's (§8.201 C3)") | "The second is in direction with S0774's reply's Zero and S0767's (C1; §8.200 C4), the first with S0771's (§8.201 C3) [Int]". The C2 header gains the item it lacks: "Zero's "Detect missing dimension" in two readings (L1245–1248; L1613), in direction with S0767's and with S0771's (§8.200 C4; §8.201 C3), a tension within the file [Int]". | E2; P (header item) |
| 6 | E-06 (C2) = E2-05 | normal | C2 header L38 (the item "Observation → Candidate Proposition(s) (L1095) … no home for candidate propositions: input") has no body sentence; no TODO row | Add to the end of L45: "*Candidate propositions* (L1083–1116) [Int]. The reply turns "Observe → Proposition" into Observation → Candidate Proposition(s) (L1095), "because an observation can be ambiguous." (L1099): the port-8081 observation gives three candidate propositions (L1104–1111). In direction in part with candidates before acceptance, which the line records for dimensions (§8.199 C4; §8.201 C2); for candidate propositions the book has no home: input, recorded as T8-17." New TODO row T8-17 (row 47). | E, E2 |
| 7 | E-06 (C4) | normal | C4 header L57 ("Comparison ≠ Challenge (S0777 L393–399) a design candidate, not adopted") has no body sentence | Add to the end of L62: "*Comparison and challenge* (S0777 L393–399) [Int]. "Comparison determines relationships; Challenge determines validity." (L399): a design candidate, not adopted; the book adopts neither function." | E |
| 8 | E2-06 | normal | C4 body L59 ("The versions 3.69 and 3.70 of one system at one time exclude each other"); C4 header L57 | (a) Mark the premise: "Read as versions of one system at one time, which exclude each other only under a one-current-version premise the file does not state (S0779 L177 states it) [Int], …". (b) Add the overlap: "and the identical case's V_1 = V_2 is compatible by the clause V_1 ⊆ V_2 (L87), so Identical and Equivalent pairs are also Consistent as written". The header's [Ded, from the file's own terms] gains "the cases Identical, Equivalent and Consistent overlapping by V_1 ⊆ V_2 (L87)". | E2 |
| 9 | INT-03 (S0777) | normal | .2 tensions L25 | Add (xv): "S0777's values compared by ⊆ (L87), as sets, and by = (L76–79), as single values, in one table; its cases overlapping, Identical and Equivalent pairs also Consistent (L76–78, L87); and "Unrelated" for E_1 ≠ E_2 or D_1 ≠ D_2 (L80), under which an opposition on Side and a relationship on Relationship (S0776 L919–926) are never compared". The bearing on the claim is row 8's (b). | I |
| 10 | E-10 (.6 e3) = E2-09a (.6 e3) | normal | .6 L89 ("that the system confers knowledge by validating an assertion; in the book standing needs an act (C2)") | "that the system confers knowledge by validating an assertion, where that acceptance confers standing; in the book standing needs an act (C2)". | E, E2 |
| 11 | E2-09a (.1 items 2, 5) | normal | .1 L10 ("The book already holds the first split."); L13 ("the book keeps conflicts apart in the same way") | "The book already holds the first split, in form."; "the book keeps conflicts apart in the same direction". | E2 |
| 12 | E-03 | normal | C1 header L30 ("Mathematically sound and complete." (L562) a grade with no stated measure); body L32 ("its conclusion "mathematically sound" (L615) is not shown by its own tables"); .2 tension (ii) L25; .6 L87 | Header: "… "Mathematically sound and complete." for its Core Architecture (L562) …". Body: "its conclusion, scoped to "core architecture, lifecycle, and invariant structure" (L615), excludes the components its tables mark ❌ or ⚠️ (L149–303), which it names as gaps (L615)". (ii): "S0774's "Mathematically sound and complete." for the Core Architecture (L562) and its 87% (L587) against its own gaps (L525–552); its reply reads the claim of the model and corrects it (L627)". .6 L87: "that S0774's review shows the model "Mathematically sound and complete."; the document says it of its Core Architecture (L562), and its reply, reading it of the model, says otherwise (L627) (C1)". | E |
| 13 | E-05 = H (08.202:33) = S F2 + F2b | normal | C1 header L30 ("a projection O = Π_{P,A,C,τ}(Ω) (L804)"); body L33 ("recasts the observation as a projection of Ω (L800–805), in direction with subset and projection kept apart (§8.195 C2) and with S_O indexing 𝒟 (§8.200 C2)") | Header: "a projection/reconstruction O = Π_{P,A,C,τ}(Ω) (L800–808)". L33: "a projection/reconstruction of Ω (L800–808), … and with S_O indexing 𝒟 (§8.200 C2 [Ded, under the reading of a state as values on dimensions]; the reply's Π indexed by P, A, C, τ, not by a selection of dimensions, and "selects or reconstructs", L808)". | S (F2, F2b); I |
| 14 | E-05 copies | normal | index L217, summary L432 ("an observation a projection") | "an observation a projection/reconstruction". (Map L376 does not carry the item.) | P (R3 copies of row 13) |
| 15 | G-01 | normal | title L1, index L217, summary L432, map L376 ("logical, normative and decision conflict kept apart"); .1 L13 (ambiguous) | "logical, normative, emotional and decision conflict kept apart" (S0776 L958–964). At .1 L13: "from a conflict of duties, from an emotional conflict and from a conflict about what to do". | G; P (.1) |
| 16 | E-09 (L376) | normal | map L376 ("the "lattice" and thresholds not well-formed") | "not well-formed as written". | E |
| 17 | E2-10 (L376) | normal | map L376 ("Zero as a trigger of dimension discovery in direction") | "Zero as an indirect trigger of dimension discovery in direction". | E2 |
| 18 | E-17 | normal | .2 S0775 L21 (the Arjuna atoms, L330–368); C2 header L38 | L21: after "Arjuna atoms (L330–368)" add ", among them KA_5, "Killing one's grandfather is wrong." with the status Assumed (L364–367)". C2 header: add "the normative atom KA_5 (L364–367) input to T8-16". The .4 *Proposition kinds* L70 adds S0775 L364–367. | E |
| 19 | INT-02 | normal | .2 tensions L25 | Add (xvi): "S0775's truth criterion, correspondence, consistency and coherence (L659–665), three accounts of truth listed as one criterion, against its own reply's "It generally **cannot access Truth itself**." (L899)". A source tension; C2's verdict is unchanged. | I |
| 20 | E-15 = E2-12 (§8.202) | normal | .2 L23 " (a `diff` of the two line ranges by literal path, exit 0)"; L24 " (with L429, `diff` exit 0)"; L25 " *(added at settlement, W1-11)*" | **Moved administration**, no in-place marker: verbatim to C208 `WINDOW-NOTES.md` and a change-log row. The content stays: "verbatim" in each copy statement. | E, E2; proposal §6 |
| 21 | E-14 (§8.202) | normal | .2 Across L26 ("a presumption of shared lineage, not shown independent") | Across keeps what the sources say of each other. The lineage reading goes to C1's end (L35) as "*Lineage* [Int]. The documents and the replies are two voices of one exchange, each reviewing the other's last output (S0774 L625; S0775 L861, L1405): a presumption of shared lineage, one conversation with C194–C207, not shown independent." It is removed from L26 and annotated there. | E |
| 22 | E2-07 (§8.202 .4) | normal | .4 L69 ("Input to T8-15 and §10.2 G7") | "Input to §10.2 G7; not decided", with the components question kept as its own open question (this bullet). New bullet text, at the end of L69: "**T8-15** (notation overloads and chained ≠): S0774's S for Selection and Statement (L754–758; C1), S0775's E for Entity and Evidence (L40, L45; C2), and S0776's chained Logical Contradiction ≠ Normative ≠ Emotional ≠ Decision Conflict (L957–965; C3), T8-15 (b)'s pattern. Input." | E2 |

### 1.2 §8.203 (window C209)

| # | Finding | Sev. | Site | Intended correction | Origin |
|---|---|---|---|---|---|
| 23 | E-09 (.6 e5) = E2-09b (.6 e5) | normal | .6 L91 ("the replies and the book agree it does not (C3)") | "the replies agree it does not, and the book agrees in direction, for the world half (C3)". | E, E2 |
| 24 | E2-09b (.1 items 2, 3) | normal | .1 L10 ("But the book records no conflict between two ordinary items at all"); L11 ("the book already keeps the old fact"; "create, accept or retire versions on its own") | L10: "But the book records no conflict between two non-rule assertions". L11: "the book already keeps the old fact, in direction, and agrees with the link to the old version in the link only"; "create or accept versions on its own". | E2 |
| 25 | E-09 (title; map L377 "versions") | normal | title L1 ("versions by update with no act, and an ACCEPTED lifecycle state, a divergence where it confers standing (§8.134 C1; §8.129 C3)"); map L377 ("versions on evidence alone and ACCEPTED a divergence where they confer standing") | C2's wording: "versions created on evidence alone a divergence for standing (§8.134 C1), an ACCEPTED lifecycle state a divergence where it confers standing (§8.125 C1; §8.129 C3)". Index L218 already has it. | E |
| 26 | E-09 (L377) = E2-10 (L377) | normal | map L377 ("supported and contested by evidence in direction with the contested class (§9.18 L67)"; "reported or recorded") | Add ", against revocation by an act where read as standing (§8.136 C1)"; "reported or recorded" → "reported or stored". | E, E2 |
| 27 | G-08 = S F6 | normal | map L377 ("preserved history agreed in form, for identity and D's fields (§8.136 C1)") | ""never destroys epistemic history" agreed in form, for identity and D's fields (§8.136 C1)". | G, S |
| 28 | E-13 (§8.203) = E2-12 (§8.203) | normal | .2 L20 ("; read at C208 (§8.202 C4) and counted once"); L24 (xii) ("(§8.202 C4)") | L20: "; counted once" (C2's header carries "counted once at §8.202 C4"). L24: the back-reference is dropped; the sources stay (S0780 = S0778 L430–908). | E, E2 |
| 29 | E-15 = E2-12 (§8.203) | normal | .2 L20 " (a `diff` of the two ranges by literal path differs only in S0778's missing final newline)" | **Moved administration**, as row 20; "verbatim" stays. | E, E2; proposal §6 |
| 30 | E-06 (§8.203 C3) | normal | C3 header L47 ("Proposition Identity ≠ Assertion Version (L63) in form …") has no body sentence | Add to the end of L54: "*Identity and version* (L55–70) [Int]. Proposition Identity ≠ Assertion Version (L63): a version is a new assertion of one proposition, not the proposition changed; in form with the book's proposition against assertion (§8.137 C2), the book having items, not propositions." | E |
| 31 | E-06 (§8.203 C4) | normal | C4 header L57 (""full formal specification" (L695) not shown") has no body sentence | Add to the end of L63: "*The claim of completeness* (L693–695) [Int]. "we have a full formal specification of the KnowledgeOS knowledge model" (L695) is the document's word. S0782's open questions, how assertions form a coherent state, how conflicts are represented and resolved, how a state's quality is measured, and world-state against epistemic evolution (S0782 L580–590), are answered only as far as K_t's components go. Not shown." | E |
| 32 | G-06 | normal | C1 header L29 ("Comparison ≠ Challenge (L703–707) agreed with the document, a restatement within the line"); body L34 ("is agreed with the document and a restatement within the line (§8.202 C4)") | "Comparison ≠ Challenge (L703–707), the reply agreeing with the document, a restatement within the line, a design candidate, not adopted (§8.202 C4)", in both places. | G |
| 33 | INT-04 | normal | C3 header L47; body L49 ("3.69 → 3.70 (L100–113) is two propositions, "temporally successive propositions" (L118)") | Name the target: "…, correcting S0781's Version 3 of one assertion, A_3 with Previous = A_2 (S0781 L222–226; .2 bullet S0781)". The header item on World State History gains "correcting S0781's version 3 (S0781 L207–227)". | I |
| 34 | INT-03 (S0783) | normal | .2 tensions L24 | Add (xiii): "S0783's R_1 "Consistent" (L444) between A_1 on Location (L414) and A_2 on Relationship_To_Arjuna (L438), two dimensions, where S0777's table gives "Unrelated" for D_1 ≠ D_2 (S0777 L80)". | I |
| 35 | E-14 (§8.203) | normal | .2 Across L25 (lineage reading) | As row 21: Across keeps the order and the stamps; "*Lineage* [Int]. …, a presumption of shared lineage, one conversation with C194–C208, not shown independent." goes to the end of C1's last body bullet (L36). | E |
| 36 | E-06 (C2) = E2-05 (pointers) | normal | §8.203 C4 header L57 and body L62 ("candidate propositions (L157) no home, input (§8.202 C2)"); §8.204 C1 body L34 ("for the other candidates no home, as §8.203 C4 records") | Each pointer gains the TODO row it now leads to: "input (§8.202 C2; T8-17)"; "…, as §8.203 C4 records (T8-17)". | E2 (REVIEWER-NOTE item 7); P (wording) |
| 37 | E2-07 (§8.203 .4) | normal | .4 L68 ("**T8-15** (the epistemic state's components, S0780 = S0778 L430–908; §8.202 C4): nothing new in this window. Input.") | "**T8-15** (notation overloads): S0783's A_i for the assertion (L70) and for the acquisition mode (L194) (.2 (xi); C4). Input. *The epistemic state's components* (§8.202.4): S0780 = S0778 L430–908, nothing new in this window." | E2 |

### 1.3 §8.204 (window C210)

| # | Finding | Sev. | Site | Intended correction | Origin |
|---|---|---|---|---|---|
| 38 | E-01 | **high** | C2 header L38 ("Knowledge State ≠ Conflict Free State (L1624) in direction with the contested class for conflicting evidence on one item (§9.18 L67, through §8.189 C4)"); body L43 ("the conflict held in the state in direction with the contested class for conflicting evidence on one item (§9.18 L67, through §8.189 C4)") | E's wording: "Knowledge State ≠ Conflict Free State (L1624), a normative conflict held in the state, derived from compatible assertions (L1592, L1618); its recording has no counterpart in D (§8.203 C1, C3; §8.189 C4), conflict kept for an act". The other "in direction with the contested class" in the same header (K_t not only accepted assertions, L1361–1410; "what is contested", L1391) is a different item and stays (§2). | E |
| 39 | E-02 (as modified) | normal | C5 header L69 ("on the reading that the earlier version is S0783's, the line correcting the closure §8.203 C4 recorded for S0783"); body L76 | E's wording, as the integration modified it: "on the reading that the earlier version is S0778's Σ_3 = (Inferred, Strong, Resolved, Current, None) (S0778 L772, repeated in S0780), the line correcting the closure §8.202 C4 records for S0778, and S0783's Z_1 closure (§8.203 C4) in the same direction". At L76, the reading S0783 L492, L495 is kept as the weaker one: S0783's A_4 is Σ_Inferred (L486), with "Strong" on R_2 and "resolved" on Z_1. | E; I |
| 40 | G-04 (with E-02) | normal | index L219, summary L434 ("A4's correction in direction with conflict kept for an act (§8.189 C4) [Int]") | "A4's correction, on the reading that the earlier version is S0778's Σ_3 (§8.202 C4), in direction with conflict kept for an act (§8.189 C4) [Int]". | G; I |
| 41 | E-07 = G-03 | normal | title L1 ("§8.203 C1's [Ded]"); C5 L69 and L73 ("§8.203 C1's [Ded, with an Int step]"); .4 L94 ("§8.203 C1's [Ded]"); index L219 and summary L434 ("in direction with its [Ded]"); map L378 ("§8.203 C1's [Ded]") | "§8.203 C1's [Ded, from the file's own terms, with an Int step]" at each site; at L219 and L434, "its [Ded, from the file's own terms, with an Int step]". | E, G; I |
| 42 | G-02 | normal | title L1; L38; L41 (two citations); L60; L64; index L219; map L378 ("§8.203 C4's [Ded]") | "§8.203 C4's [Ded, from the file's own terms]". Unaffected (premise carried or other content): L28, L33, L34, L42, L43, L69, L76. | G; I |
| 43 | E2-01 copies | normal | title L1 and index L219 and summary L434 ("as in §8.202 C2's verdict"); C3 header L48 ("as §8.202 C2's [Ded] found for S0775"); body L50 ("the reverse inclusion §8.202 C2's [Ded] found for S0775"); map L378 ("as in §8.202 C2") | "§8.202 C2's [Ded, from the file's own terms, with an Int step]" at each site. **.6 L108: a non-edit.** It cites no §8.202 C2 result and already carries "[Ded, from the file's own terms, with an Int step]"; its reverse inclusion rests on S0785 L323 (§2). | E2; I |
| 44 | E-08 (a, b, c) = E2-10 (L378) | normal | map L378: (a) "definitions of knowledge further rivals against a book"; (b) "knowledge change without the world in direction with §8.170 C1 and §8.181 C1"; (c) "a persisted derived view a cache, in form with no stored derived values (§9.20 Th3)"; title L1 (c) | (a) "further rivals within the line against a book"; (b) add ", knowledge change with no counterpart in D"; (c) add ", a divergence (§8.134 C1) only where read as a stored state not recomputed or as conferring standing", in the map and the title. | E, E2 |
| 45 | E-11 | normal | C3 body L51 ("The formula and the gloss do not agree [Ded].") | "[Ded, from the file's own terms, with an Int step]". | E |
| 46 | E-12 | normal | C1 header L28 ("Lord "suggests; it does not establish" (L682) in direction with candidates before acceptance (§8.199 C4)") | Add ", for dimensions; no home for the other candidates (§8.203 C4)", as the body L34 has it. | E |
| 47 | E-16 = E2-11(b) | normal | S0785 L1862 cited for the evidence definition at .2 L21, .2 (ix) L23, C4 header L60, C4 body L65 | "L1860" at the four sites. (L38 and L45 cite S0784's L1862, a different file: unaffected.) | E, E2 |
| 48 | E2-11(a) | normal | C4 body L62 ("by the table the first says every component of K_t is in Ω and the second that K_t itself is") | Name the Int step: "read with ⊂ as the inclusion of the tuple's members (an Int step; the table's Subtype says only "Every X is a Y", L1999), the first says every component of K_t is in Ω and the second that K_t itself is". | E2 |
| 49 | E-10 (.1 item 2) = E2-09c | normal | .1 L10 ("this is the correction the book's finding on the earlier definition points to"; "the book already asks for one object and one scope"; the knower-relative state) | "this is in direction with the correction …"; "the book already asks, in form, for one object and one scope"; after "as the line had already done for two observers of one reality" add ", a state that has no counterpart in the book's record". | E, E2 |
| 50 | G-05 | normal | C5 header L69 and body L74 ("Current(A, t) ≠ True(A, t) (L342) in direction with Truth ≠ Truth Assessment (§8.202 C2)") | "in direction with S0775's Truth ≠ Truth Assessment, within the line (§8.202 C2), and with truth recorded as assessments (§8.151 C1)". | G |
| 51 | E-15 = E2-12 (§8.204) | normal | status L5 "; 43 rows, 28 faithful, 15 faithful in part, 0 not faithful"; .2 Across L24 "K9 (`source_similarity.py --record C210`) finds no repeat: highest containment 4.1% (S0784 in S0761), 2.9% (S0785 in S0784), 0.6% (S0786 in S0785)." | **Moved administration**, as row 20. L24 keeps the result: "No file of the window repeats an earlier one." The index, map and summary keep "no repeat (K9)", copies outside .2 and the claims (§4 non-edit). | E, E2; proposal §6 |
| 52 | E-13 (§8.204) = E2-12 (§8.204) | normal | .2 L23 (iii) "(§8.203 C1)"; (xi) "as §8.202 C2 records for S0775" | Both back-references are dropped from .2. The first is carried by C1's header ("the ground S0779 rejected (§8.203 C1)"); the second becomes a T8-15 input (row 55). | E, E2 |
| 53 | E-14 (§8.204) | normal | .2 Across L24 (lineage reading) | As row 21, to the end of C1's last body bullet (L35), with "one conversation with C194–C209". | E |
| 54 | D F7's consequence; F4 | normal | C1 header L28 ("Knowledge ≠ Relevance ≠ Priority and Guidance ≠ Decision (L902, L908; §8.200 C1)", inside "a restatement within the line of S0760–S0783"); body L30 ("Knowledge ≠ Relevance ≠ Priority (L902) and Guidance ≠ Decision (L908) restate S0763 (§8.200 C1).") | L30: F4's wording, "Knowledge ≠ Relevance ≠ Priority (L902) restates S0763 and Guidance ≠ Decision (L908) is in direction with it (§8.200 C1).". L28: "Knowledge ≠ Relevance ≠ Priority (L902), and Guidance ≠ Decision (L908) in direction (§8.200 C1)". | D (F7); Part 3 verifier (F4); P (L28) |
| 55 | E2-07 (§8.204 .4) | normal | .4 L84 ("**T8-15** (the epistemic state's components): S0785 restates the five components … Nothing new. Input.") | "**T8-15** (notation overloads): S0784's E for Entity and for Evidence (L220, L312), as S0775's (.2 (xi)); S0785's 𝒫 for propositions and for provenance (L751, L1072; C3), Σ ∈ Σ (L2136) and one script E for three things (.2 (xii)). Input. *The epistemic state's components* (§8.202.4): S0785 restates the five (L168–216; L1885–1900) (C3, C4); nothing new." | E2 |
| 56 | E2-08 | normal | .4 L91 (*Kinds of gap*: "in part with the kinds of empty answer, Undefined having no kind there (§8.200 C4), and in direction, per input, with typed absences, UNKNOWN a homonym (§8.129 C1) (C2)") | Reduce to a question: "so a question, not a result; it bears on the kinds of empty answer (§8.200 C4) and on typed absences (§8.129 C1), not judged here. Input." The two home verdicts are kept in the in-place annotation. | E2 |
| 57 | Index L219, the C5 coherence segment (E-01's shape) | — | index L219 ("coherence kept from conflict-freedom, completeness and truth in direction with §8.136 C2 and the contested class (§9.18 L67)"); summary L434; map L378 | **Checked: E-01's defect is not at C5.** C5 maps "properly scoped conflicting reports" (S0786 L672) to the contested class. That is conflicting evidence on one item, not a normative conflict derived from compatible assertions. S0786's table lists "Normative tension between duties" (L675) separately, and C5 does not map it. The copies, however, drop C5's scope. **Restore it:** "the contested class for conflicting evidence on one item (§9.18 L67)" in the three copies. | P (Rulebook v1.7 §4 copies) |

### 1.4 Index note, TODO and records

| # | Finding | Sev. | Site | Intended correction | Origin |
|---|---|---|---|---|---|
| 58 | D F17 = E2-13 | normal | index note L220 (forward uses listed up to §8.179) | At the end of L220 append: "*Forward uses in §8.199–§8.204 (consolidation S0755–S0786, D F17 = E2-13):* §8.199 uses T9-15 and T10-11; §8.201 §9.20 Th3; §8.202 §10.2 G7; §8.203 §9.10 Q1, §9.18 L67 and L111, T9-21 and D-05's I2; §8.204 §9.18 L67, §9.20 Th3 and D-05's I2. Read them with §9.10, §9.18, §9.20 and §10.2 at hand." **Preamble L1–12: a non-edit.** The forward-use lists of the chapter live in note L220. The preamble holds no such list, and D's "index preamble" names the same need. | D, E2; P (placement) |
| 59 | E-06 (C2) = E2-05 (TODO) | normal | `chapter_08/TODO.md` after L27 | New row **T8-17**, "Candidate propositions, assertions, interpretations and evidence sources; unhomed": S0775 L1095, L1099–1111; S0783 L156–160. The book homes candidate dimensions only (§8.199 C4; §8.201 C2). §8.202 C2, §8.203 C4 and §8.204 C1 point here. Open · reconsidered at the next consolidation · the resolution criteria of T8-14–T8-16. | E, E2 |
| 60 | INT-05 | normal | `chapter_08/TODO.md` after the new T8-17 | New row **T8-18**, "Coverage items of S0755–S0786 not taken into a section (minor); unhomed", in T8-15's form. It lists the 29 INT-05 items by window and inventory row, with the source lines the readers give (integration §11; REPORT-E §2; REPORT-E2 §3). None is integrated into a claim. | I |
| 61 | E-17 (TODO) | normal | T8-16 L27 (Related: "§8.202 C3; …") | Related gains "§8.202 C2"; the problem text adds "recorded in §8.202.2 (S0775) and C2". | E |
| 62 | X4 flags (Part 3 §12.2) | — | map L376–378, summary L432–434 (21 flags on §8.199 C1, C2, C4, §8.200 C2, C3, C4, §8.201 C3) | A disposition for each in the change record, after the edits above. No edit is planned before they are read. | Part 3 §12.2 |
| 63 | records | — | C208, C209 and C210 `WINDOW-NOTES.md`; change log after L507 | A note dated this settlement is appended to each WINDOW-NOTES. It carries rows 20, 29 and 51 verbatim with their lines. New change-log rows: one per section, one for the moved administration, one for the copies (index, map, summary), and one for the index note and TODO. | proposal §6 |

## 2. Verified first, before each edit (done before this commission)

The working book equals the frozen copy (`cmp`) for §8.202–§8.204 and `chapter_08/TODO.md`. The index and the summary differ only at Part 3's lines (L214–216; L429–431). THEORY-MAP differs only at Parts 1–3's lines (L31, L34, L37, L141, L373–375). None of these is a Part 4 site. I read §8.202–§8.204 whole, the index preamble L1–12, rows L217–219 and the note L220, map L376–378, summary L432–434 and TODO L1–27. These are the source lines I read (all in the span, on the allowed list):

| Finding | Defect exists | Evidence read |
|---|---|---|
| E2-01 | yes | S0775 L696–702 ("Every assertion contains a proposition."; "Every knowledge contains an assertion."), L830–834 ("Every Knowledge contains an Assertion, but not every Assertion is Knowledge.") |
| E-04, E2-02(a) | yes | S0776 L240–244 (S = −0.2 and S = −0.5 meet no condition); L99–127 (eight labels: Confirmed, Observed, Verified, Inferred, Assumed, Hypothesized, Unknown, ABSENT) |
| E-03 | yes | S0774 L560–563 ("**Core Architecture** \| ✅ Mathematically sound and complete."), L613–616 |
| E-05 group | yes | S0774 L798–809 ("**projection/reconstruction**", L800; "selects or reconstructs", L808) |
| E2-04, E-06 (C2) | yes | S0775 L1245–1248, L1611–1613; L1083–1116 (the port-8081 example) |
| E-17 | yes | S0775 L362–368 (KA_5, Assumed) |
| INT-02 | yes | S0775 L651–666 (the truth criterion), L897–900 |
| E2-06, INT-03 | yes | S0777 L74–93 (the case table; Compatible by ⊆; "they are different versions"); S0783 L409–446 (A_1 Location, A_2 Relationship_To_Arjuna, R_1 Consistent) |
| E-06 (C4 §8.202) | yes | S0777 L393–399 |
| G-01 | yes | S0776 L956–965 (four kinds) |
| INT-04 | yes | S0781 L205–228 (Version 3, Previous = A_2); S0782 L98–120 ("two different propositions", "not … "the same assertion updated."") |
| E-06 (§8.203 C3, C4) | yes | S0782 L60–64; S0783 L693–695; S0782 L578–590 |
| G-06 | yes | S0779 L703–707 ("The document's central distinction is correct:") |
| E-02 (as modified) | yes | S0786 L606–609; S0778 L770–773 (Σ_3) |
| E-01 | yes | S0784 L1590–1592 ("compatible and the conflict is normative"), L1616–1618 ("without changing either factual assertion") |
| E-01's second item (non-edit) | no defect | S0784 L1384–1392 (the current state includes "what is contested") |
| Row 57 (C5 coherence) | E-01's shape no; copies drop the scope | S0786 L666–676 (the coherence table: L672 conflicting reports; L675 the normative tension) |
| E-16, E2-11(a) | yes | S0785 L1858–1862 (the quotation at L1860, L1862 "$$"); L1996–2000 (the relation table) |
| E-07, G-02, G-03, G-05, E-08, E-09, E-10, E-11, E-12, E-13, E-14, E-15, E2-07, E2-08, E2-09, E2-10 | yes | the section, index, map and summary lines named in §1, read whole; TODO L26 (T8-15 is "Coverage items of S0724–S0754") |
| D F17 | yes | index L220 (lists end at §8.179); `grep -o` for "§9." and "§10." in §8.199–§8.204 (the uses listed in row 58) |
| D F7 / F4 | yes | §8.204 L28, L30; §8.200 C1 as Part 3 left it |

## 3. Copies and R3

- **R3:** `inbound_citations.py --root <lane>` on §8.202, §8.203 and §8.204, and on their claims as changed. Every output line gets a disposition. The integration's §4 is the starting list:
  - E2-01: the copies of row 43;
  - G-02 and E-07 = G-03: the copies of rows 41 and 42;
  - E-04, E2-02, E2-03, G-01 (§8.202 C3): 12 claim lines, each staying true;
  - E-01, E-02: section-only lines, records;
  - BOOK-OUTLINE L224: not affected (the integration checked).
- **Copies inside Part 4:** each section's title, the index rows L217–219, map L376–378 and summary L432–434, as rows 14, 15, 16, 17, 25–27, 40–44 and 57 list them.
- **Outside Part 4:** recorded as an input to Part 5 or the carry list, not edited here.

## 4. Files Part 4 may edit, and their before-copies

**Before-copies:** taken 2026-12-08, before the first edit, by `cp -p`, in `/tmp/claude-1891886374/s/556255808839/scratchpad/before-part4/`. Their sha256 values are in `SHA256-BEFORE-PART4.txt` in that folder.

| File (under `06-theory/manuscript/`, except the map) | sha256 before |
|---|---|
| `chapter_08/08.202-a-knowledge-atom-an-assertion-truth-kept-from-truth-assessment-evidence-relative-to-a-proposition-and-an-epistemic-state-in-several-components.md` | b38da1aa07d72fe2b09eece1da9614271fea8652d99af2d591093c0549fd10ba |
| `chapter_08/08.203-proposition-equality-kept-from-assertion-equality-conflict-not-contradiction-update-not-overwrite-and-a-knowledge-state-that-contains-its-own-history.md` | d55619ee944e86596e47a2e67679a6037e5421a4878321261115c0b551cff270 |
| `chapter_08/08.204-knowledge-a-typed-model-not-a-ladder-a-knowledge-state-relative-to-its-knower-a-type-system-that-uses-inclusion-for-components-and-coherence-kept-from-conflict-freedom.md` | 198c374897accda5c8877da631ba893cdb7789675d000e2f31f795d8e27179c3 |
| `chapter_08/08.00-index.md` | eb61c18dd4e81dcc1d3b31a0abbde4e28c84ac562906ec5335bc426494e45c29 |
| `chapter_08/08.99-change-log.md` | c678c6727a5c6165fb4078b543ed7063592a6040e7c1b90bd437ced627efc03c |
| `chapter_08/TODO.md` | b0e6be28f73f6186bae121095679a364596d13df1a1a427bfe42a04be2a90ed8 |
| `SUMMARIES/08.SUMMARY.md` | 2f57e74109d0659f2e82ecc8cc80f504db9d50999c8f11a045506907dc1d8179 |
| `06-theory/THEORY-MAP.md` | 5f07a20f42aea3190afd11903d555f4b3176d99d01f2fafbbff87b965fc6460a |
| `review/C208-S0774-S0778/WINDOW-NOTES.md` | ce7db4965af48eab893355d2f7d1f2d728abdd75580ba03ebd5c7cc9f591d8f7 |
| `review/C209-S0779-S0783/WINDOW-NOTES.md` | a64e49f5fe55e66d67bbdcb738db40efb0c34202c898cd5fa7efb2da91575adb |
| `review/C210-S0784-S0786/WINDOW-NOTES.md` | a060bb88f540213bb34a2e1454b715d306bddb9b55f39751ccebb2800ca8707f |

- **Edits stay within single lines.** No line is inserted or removed in a section, the index, the map or the summary.
- **Files that grow:**
  - the change log gains rows after its current 507 lines;
  - the TODO gains rows T8-17 and T8-18 after its current 27 lines;
  - each WINDOW-NOTES gains one appended note after its current last line (C208 L25, C209 L26, C210 L28).
- A file listed here may end with no edit. A file not listed is not edited in Part 4.

**Non-edits stated now (each with its reason):**
- the window-settlement annotations in §8.202's claims and .4 ("*(restated at settlement, W1-10)*" and the like). Rulebook v1.7 L155 allows one short annotation naming the settlement and finding for a changed claim wording. E-15 names only the .2 marker (row 20).
- the source line counts in source bullets and headers: they are not in the proposal §6 list, and Part 3 kept them.
- "no repeat (K9)" in index L219, map L378 and summary L434: these are copies, outside the sections' .2 and claims, which proposal §6 covers.
- §8.204 .6 L108 (row 43).
- E-01's second "contested class" item (row 38).

## 5. After the edits

1. Run `mechanical_checks.py --files`, `corpus_quote_check.py`, `register_home_check.py` and `claim_copies_check.py` on the changed files, with the lane root. Each copies-check flag gets a disposition, as Rulebook §4 requires and as Part 3's fix round did.
2. Write the change record (§6 onward):
   - each edit, with its before and after text and the lines read;
   - each non-edit disposition, with its reason;
   - the R3 dispositions, with each count stated by what it counts;
   - the X4 dispositions (row 62).
3. Write `SETTLEMENT-DIFF-PART-4.txt`, the `git diff` of the Part's files, saved to a file, not piped.
4. Commit the Part's files with the diff, before the verifier, as for Part 3. Then send the commit to the GE.
5. The GE commissions the verifier, on Sonnet, and writes its checks. The verifier's fixes follow in a further commit, after the GE's checks.

*Sources opened for this commission:*
- S0774: L560–563, L613–616, L798–809;
- S0775: L362–368, L649–666, L696–702, L830–834, L897–900, L1083–1116, L1245–1248, L1611–1613;
- S0776: L99–127, L240–244, L956–965;
- S0777: L74–93, L393–399;
- S0778: L770–773;
- S0779: L703–707;
- S0781: L205–228;
- S0782: L60–64, L98–120, L578–590;
- S0783: L146–160, L405–446, L693–695;
- S0784: L1384–1392, L1590–1592, L1616–1618;
- S0785: L1858–1862, L1996–2000;
- S0786: L606–609, L666–676.

All are in the span and on the allowed list. They were read through a `python3 -I` reader in the scratchpad, which prints named line ranges from the paths in the sections' References tables. Nothing past S0786 was read. 100-source count: 0.

## 6. Change record (concepts first)

*Appended 2026-12-08, after the edits. Lines 1–241 above are unchanged. The Principal chose **concepts first** for Part 4 (2026-12-08; proposal `PROCESS-PROPOSAL-CONCEPTS-FIRST.md`, `abde5a3c7`, PROPOSED): the conceptual rows are applied now with full treatment; the copy and form rows are held for one batch pass at the end of the consolidation, or carried. Every edit replaces text within one line; the line counts of the three sections, the index, the map and the summary are unchanged. Nothing is committed until the GE's rescoped gate passes.*

### 6.1 Rows applied (K-C, conceptual): 28, and four rows at their claim sites

*The last four rows (#32, #41–#43) were applied at their claim sites by the Principal's decision of 2026-12-08T13:33:23Z (Q3 "Claim sites now"; record `04814748e`); their other sites are batched.*

| Row | Finding | File | Lines edited | Done |
|---|---|---|---|---|
| #1 | E2-01 | §8.202 | L38, L41 | [Ded, from the file's own terms, with an Int step]; reading "is" (L832) as item identity named; the tuple reading (L642, L1454) under which neither inclusion holds |
| #2 | E-04 = E2-02(b) | §8.202 | L48, L51 | "−0.5 ≤ S ≤ −0.2"; "S from −0.5 to −0.2 inclusive" |
| #3 | E2-02(a) | §8.202 | L51 | "eight labels" |
| #4 | E2-03 | §8.202 | L48, L52 | the evaluation's mapping to §8.136 C2 dropped; the acquisition-mode clause kept |
| #5 | E2-04 | §8.202 | L45, L38 | "in direction with" for both readings, [Int]; header item on Zero's two readings added |
| #6 | E-06 (C2) = E2-05 | §8.202 | L45 | *Candidate propositions* appended to C2's last body bullet; T8-17 |
| #7 | E-06 (C4) | §8.202 | L62 | *Comparison and challenge* appended to C4's last body bullet |
| #8 | E2-06 | §8.202 | L59, L57 | the one-current-version premise marked [Int] (S0779 L177); the overlap by V_1 ⊆ V_2 (L87) added in body and header |
| #9 | INT-03 (S0777) | §8.202 | L25 | tension (xv) |
| #12 | E-03 | §8.202 | L30, L32, L25, L87 | "for its Core Architecture (L562)"; the conclusion's scope (L615) |
| #13 | E-05 = H = S F2, F2b | §8.202 | L30, L33 | "projection/reconstruction" (L800–808); §8.200 C2's [Ded] with its reading; Π not indexed by dimensions |
| #18 | E-17 | §8.202 | L21, L38, L70 | KA_5 (L364–367) in .2, the C2 header (input to T8-16) and .4 |
| #19 | INT-02 | §8.202 | L25 | tension (xvi) |
| #30 | E-06 (§8.203 C3) | §8.203 | L54 | *Identity and version* appended |
| #31 | E-06 (§8.203 C4) | §8.203 | L63 | *The claim of completeness* appended |
| #33 | INT-04 | §8.203 | L47, L49 | S0781's version 3 (L207–227; L222–226) named as the target |
| #34 | INT-03 (S0783) | §8.203 | L24 | tension (xiii) |
| #38 | E-01 | §8.204 | L38, L43 | a normative conflict derived from compatible assertions (L1592, L1618), its recording with no counterpart in D (§8.203 C1, C3; §8.189 C4), conflict kept for an act; the other "contested class" item (L1361–1410) kept |
| #39 | E-02 (as modified) | §8.204 | L69, L76 | S0778's Σ_3 (S0778 L772) the reading; S0783's (L486, L492, L495) kept at L76 as the weaker |
| #45 | E-11 | §8.204 | L51 | [Ded, from the file's own terms, with an Int step] |
| #46 | E-12 | §8.204 | L28 | ", for dimensions; no home for the other candidates (§8.203 C4)" |
| #48 | E2-11(a) | §8.204 | L62 | the ⊂ reading named an Int step (S0785 L1999) |
| #50 | G-05 | §8.204 | L69, L74 | S0775's Truth ≠ Truth Assessment within the line, and truth recorded as assessments (§8.151 C1) |
| #54 | D F7; F4 | §8.204 | L28, L30 | Guidance ≠ Decision "in direction", Knowledge ≠ Relevance ≠ Priority a restatement |
| #56 | E2-08 | §8.204 | L91 | the kinds of gap a question; the two home verdicts kept in the annotation |
| #59 | E-06 = E2-05 (TODO) | `TODO.md` | new L28 | T8-17 |
| #60 | INT-05 | `TODO.md` | new L29 | T8-18: the 29 INT-05 marks in 22 items, (a)–(v), by window and inventory row |
| #61 | E-17 (TODO) | `TODO.md` | L27 | T8-16: Related gains §8.202 C2; "recorded in §8.202.2 (S0775) and C2" |
| #32 | G-06 | §8.203 | L34 | at the claim site (Q3): "a restatement within the line, a design candidate, not adopted (§8.202 C4)", as L29 already carries; title, index, map and summary sites batched |
| #41 | E-07 = G-03 | §8.204 | L69, L73, L94 | at the claim sites (Q3): "§8.203 C1's [Ded, from the file's own terms, with an Int step]"; title L1, index L219, map L378 and summary L434 batched |
| #42 | G-02 | §8.204 | L38, L41 (two citations), L60, L64 | at the claim sites (Q3): "§8.203 C4's [Ded, from the file's own terms]"; title L1, index L219 and map L378 batched |
| #43 | E2-01 copies | §8.204 | L48, L50 | at the claim sites (Q3): "§8.202 C2's [Ded, from the file's own terms, with an Int step]"; title L1, index L219, summary L434 and map L378 batched; .6 L108 a non-edit |

Change-log rows L508–L512 (five, each naming "S0755–S0786"; L512 for #32 and #41–#43). Each of the three WINDOW-NOTES gains one note (C208 L27, C209 L28, C210 L30) saying that conceptual corrections were applied and that no administration was moved in this Part.

### 6.2 Rows held for the batch pass (K-P and K-F): 35

- **Copy (K-P), 21:** #10, #11, #14, #15, #16, #17, #23, #24, #25, #26, #27, #32, #36, #40, #41, #42, #43, #44, #49, #57, #62. Of these, #32 and #41–#43 are applied at their claim sites (6.1, Q3); their title, index, map and summary sites stay here.
- **Form (K-F), 14:** #20, #21, #22, #28, #29, #35, #37, #47, #51, #52, #53, #55, #58, #63.

None of these was edited. The index (L217–220), THEORY-MAP (L376–378) and the summary (L432–434) are therefore unchanged and still carry the pre-Part-4 wording of the rows above; the copies check flags them (6.4). No K-P row turns "no counterpart in D" or "a divergence" into an agreement in a way not already corrected at its section by a K-C row; none is promoted.

### 6.3 Deviations of my own

1. **#4, §8.202 L52.** The deleted clause leaves no site, so its "was" annotation stands at the end of the line, before the final full stop.
2. **#8, §8.202 L59.** The commission's "…" is filled as "the versions 3.69 and 3.70 are called compatible by the file "they are different versions" (L91)". The two intended strings stand verbatim.
3. **#1, §8.202 L41.** The body names the Int step inline ("an Int step") rather than as a label, since the bullet's label already carries [Ded; Int].
4. **#12, §8.202 L32.** As commissioned, the list of components the tables mark (statement, value, relationship, evidence, status, time) is dropped from the sentence; it is kept in the annotation.
5. **#39, §8.204 L76.** The commission keeps S0783's reading "as the weaker one". The sentence states both readings, the nearer (S0778's Σ_3, "Strong" and "Resolved" on the assertion itself) and the weaker (S0783's, on R_2 and Z_1), in more words than the commission gives.
6. **#59, T8-17.** The evidence adds S0783 L154 (the line introducing the Lord candidates) and S0784 L682 (Lord "suggests; it does not establish"), since §8.204 C1 points here.
7. **#60, T8-18.** Grouped into 22 lettered items. Where an E mark and an E2 mark name one inventory item, they are one letter with both readers named.
8. **Sources opened beyond §5's list** (all in the span; nothing past S0786): S0778 L764–769, L774–776; S0779 L177; S0783 L481–496; S0784 L678–684, L1624. The C208 inventory (`review/C208-S0774-S0778/STEP1-INVENTORY-W1.md`, S0778 items 1–10) and REPORT-E §2, REPORT-E2 §3 and INTEGRATION-REPORT §11 were read for T8-18.

### 6.4 Checks (the five tools, `python3 -I`, from the lane root)

| Tool | Result |
|---|---|
| `mechanical_checks.py --root . --files` §8.202–§8.204 | refs 489 resolved, 0 unresolved; 0 shared section numbers; 0 repeated subsection numbers |
| `corpus_quote_check.py` §8.202–§8.204 | 0 found, 0 not found: these sections do not use the `"…" [Snnnn Lx]` form. The new quotes were checked by hand against their lines: S0774 L562, L615, L808; S0775 L364–367, L1095, L1099, L1613; S0777 L80, L87, L399; S0779 L177; S0781 L222–226; S0783 L414, L438, L444, L486, L492, L495, L695; S0784 L1592, L1618, L1624; S0785 L1999. All match. |
| `register_home_check.py --root .` | 254 rows with a section home; 0 flags |
| `claim_copies_check.py --root . --section 08.202 --section 08.203 --section 08.204` | after the Q3 edits 280 flags; before them 263 flags, 237 before. The rise comes from the qualifiers added at the sections and from change-log rows L508–L510 read as copies. Flags on the index, map and summary belong to the batch pass (6.2). Per-flag dispositions are not given in this Part: requested of the GE as the rescope of G5. |
| `inbound_citations.py --root .` on §8.202 C1–C4, §8.203 C3–C4, §8.204 C1–C5 | no claim cited from another section; the hits are the chapter's own index, map, change log and TODO |

### 6.5 State

- Working tree: the three sections, `TODO.md`, the change log, the three WINDOW-NOTES, this record and `SETTLEMENT-DIFF-PART-4.txt`. Index, map and summary not edited.
- Committed as `c4e15b53a`. The GE's gate `check_part4_gate.py`, written at `9a19235f7` for all 63 rows, was rescoped by the GE to concepts first (`3f1c248fc`); it passed G0–G7 on the working tree before the commit and at HEAD after it. *(Corrected in Part 4's fix round, 2026-12-08: this bullet stated the record as uncommitted and named the gate only as written; the verifier found it unsupported.)*
- Next (as of the commit): the verifier on the K-C rows (proposal P3).

### 6.6 Copies-check flags on changed lines (the Principal's Q2, "Changed lines only", 13:33:23Z)

`claim_copies_check.py` after all Part 4 edits: 280 flags, of which 37 fall on section lines that differ from `4954766d5` or on change-log rows L508–L512. Each is disposed below; the first three cells repeat the tool's output as printed.

| Claim | Site | File | Disposition |
|---|---|---|---|
| C1 | .6 L87 | 08.202-a-knowledge-atom-an-assertion-truth-kept-from-truth-assessment-evidence-relative-to-a-proposition-and-an-epistemic-state-in-several-components.md | false alarm: §8.202 .6 L87 is the challenge bullet on C1's one [Int] item, S0774's "Mathematically sound and complete." said of its Core Architecture (L562), changed by row #12; it restates no claim's verdict or qualifiers |
| C1 | change-log L508 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L510 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L511 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | .6 L87 | 08.202-a-knowledge-atom-an-assertion-truth-kept-from-truth-assessment-evidence-relative-to-a-proposition-and-an-epistemic-state-in-several-components.md | false alarm: §8.202 .6 L87 is the challenge bullet on C1's one [Int] item, S0774's "Mathematically sound and complete." said of its Core Architecture (L562), changed by row #12; it restates no claim's verdict or qualifiers |
| C2 | change-log L508 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | change-log L510 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | change-log L511 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C3 | .6 L87 | 08.202-a-knowledge-atom-an-assertion-truth-kept-from-truth-assessment-evidence-relative-to-a-proposition-and-an-epistemic-state-in-several-components.md | false alarm: §8.202 .6 L87 is the challenge bullet on C1's one [Int] item, S0774's "Mathematically sound and complete." said of its Core Architecture (L562), changed by row #12; it restates no claim's verdict or qualifiers |
| C3 | change-log L508 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C3 | change-log L510 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C3 | change-log L511 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C3 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C4 | .6 L87 | 08.202-a-knowledge-atom-an-assertion-truth-kept-from-truth-assessment-evidence-relative-to-a-proposition-and-an-epistemic-state-in-several-components.md | false alarm: §8.202 .6 L87 is the challenge bullet on C1's one [Int] item, S0774's "Mathematically sound and complete." said of its Core Architecture (L562), changed by row #12; it restates no claim's verdict or qualifiers |
| C4 | change-log L508 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C4 | change-log L510 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C4 | change-log L511 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C4 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L509 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | change-log L509 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C3 | change-log L509 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C3 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C4 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L510 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C1 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | change-log L510 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C2 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C3 | change-log L510 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C3 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C4 | change-log L510 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C4 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C5 | change-log L510 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |
| C5 | change-log L512 | 08.99-change-log.md | false alarm: a change-log row records findings, the old wording and the new; it restates no claim as the book's (Rulebook §4, entry 52a) |

### 6.7 The rescoped gate

The GE rescoped `check_part4_gate.py` to concepts first (`3f1c248fc`) after my edits, and recorded that as their deviation. I ran it as before, without opening it; its output is in my report to the GE.

## 7. Fix round (the verifier's fixes)

*Appended 2026-12-08. Lines at `c4e15b53a` are unchanged outside §6.5, which is corrected above.*

**Basis.**
- The verifier's report `VERIFIER-REPORT-PART-4.md` (sha256 prefix f14740fa; `c70ea8051`): 32 edits judged, 31 faithful, 1 faithful in part (#32), 0 not faithful; F1 required, F2 and F3 optional.
- Its supplement `VERIFIER-SUPPLEMENT-PART-4.md` (sha256 prefix 5a60d8f4; `b3048d676`), which changes nothing.
- The Principal's decisions 2026-12-08T13:53:16Z (Q1 "Send back once"; Q2 "Part 5 add-on") and 2026-12-08T14:14:11Z (record `564815f1c`: the report accepted with its limits).
- The commit fixed: `c4e15b53a`. The GE's fix check: `check_part4_verifier_fixes.py` (`a46c3855f`).

| Fix | Site | Status | Note |
|---|---|---|---|
| F1 (required, #32) | §8.203 L29 | **applied** | "Comparison ≠ Challenge (L703–707), the reply agreeing with the document, a restatement within the line"; annotated in place |
| F2 (optional, #32) | §8.203 L34 | **applied** (by default, 12:44:47Z Q2) | "is the reply agreeing with the document, a restatement within the line"; annotated in place |
| F3 (optional, #38) | §8.204 L38 | **applied** (by default, 12:44:47Z Q2) | "§8.189 C4), in direction with conflict kept for an act (§8.189 C4)"; no in-place annotation, since the fix string runs into E-01's existing annotation; the old wording is in the 08.99 row |

- **The record's account of the commit** (§6.5) is corrected as the verifier found it unsupported: it now names `c4e15b53a` and the gate's pass.
- **The Q2 add-on** (§8.202 C2's label without #1's Int step at index L217, map L376, summary L432; the contested class without #57's scope at index L218 and the summary) goes to Part 5's fix round under the GE's extended gate, not here.
- **Change log:** one row appended to `08.99-change-log.md` for F1–F3.
- **Deviation of my own:** F3 has no in-place annotation (above).
