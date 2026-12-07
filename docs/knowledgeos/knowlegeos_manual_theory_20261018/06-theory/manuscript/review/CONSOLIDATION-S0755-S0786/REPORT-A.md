CONSOLIDATION S0755–S0786: REPORT A

**Starting-context disclosure (D-T1).** The instruction files I was given:
- the user's global CLAUDE.md, covering Anthropic SDK and model IDs;
- the project CLAUDE.md, covering the PublicDigit product, the EP-01/EP-03 process, the DDD rules, plans, sessions and documentation placement;
- the project .claude/CLAUDE.md.

I was also shown:
- the git status of branch election-flow-updated, with modified session logs, lane TSVs and other files;
- five recent commit subjects, the latest "a29175777 docs(knowledgeos): consolidation S0755-S0786 reviewer note access item completed";
- a commit-attribution reminder;
- MCP server instructions for artifacts, Docs and Data;
- the Professor's dispatch notes.

I used only these: the reviewer role prompt, the dispatch notes and the files the commission names. I did not use the CLAUDE.md content, the git status, the commit subjects or the MCP text in any judgement. The project's rule to "update session logs" was not applied, because I am read-only.

---

## Summary (15 lines or fewer)
1. I read in full, section by section, all of Ch. 0 (index, §0.1–§0.9, TODO) and Ch. 1 §1.00–§1.12. Each source line on the allowed list that I checked supports what the book says it does. The checks covered S0018, S0019, S0022, S0023, S0026, S0028, S0031, S0032, S0034, S0004, S0002, S0012, S0013, S0014, S0090 and S0095. The quotation tool found 71 quotations, all present (0 not found).
2. Not checked against their sources, because they are not on the allowed list (checked against the book only): Charter, DevConst, GKC, PKSM, Synth, Meta-Model, v3/V3, DG01, and the knowledge-transfer files EP01, GA, TR, DR-AB, SI, AG, DR, PC and RS. Platform code was also not checked.
3. Two high findings:
   - **A-01:** §1.9 L51's "only if" turns the criterion, stated at L37/L39 as sufficient, into a necessary condition. Ch. 2 §2.11 L29 relies on that necessary reading.
   - **A-06:** §1.11 L27–31 maps method, binding and evidence onto GKC regions labelled as a Ded. "Method" includes an executing part, and "Observation" is not a GKC nature value. The conclusion "no new dimension is needed" goes beyond its steps.
4. Dropped qualifiers at restatements (normal):
   - A1 restated without "recognized" (§1.6 L35, L46; §1.4 L29);
   - §10.1 row 1 cited as "core" without "S0; non-substitutability a hypothesis" (§0.6 L18, §0.8 L28). §0.9 L6 and map L131 carry the qualifier;
   - the gap operator cited without CON-0080's provisional status (§0.9 L5).
5. Homonym: "valid" means checkable form in §1.2 L53 but occurrence in 1.12-2. §1.2 L53 still says "valid iff" next to its own correction "necessary, not sufficient". §9.08 L18 copies the "iff".
6. Concepts:
   - every PROVISIONAL verdict is confirmed;
   - second verdicts: VALIDATED for CON-0019, and VALIDATED for CON-0186 as a target;
   - the INVALID concepts are consistent as restated;
   - for CON-0021 and CON-0022 the register correctly records no home (it points to §1.6 L46);
   - the status changes for CON-0020 and CON-0186 are restated correctly at their homes.
7. Role tags: 16 of the 18 concepts homed in my sections have an empty role column, and the Ch. 0–1 text carries no role tags (A-12). I propose roles there.
8. Coverage: every T0 row is still open. The concept cells of T0-14, T0-15, T0-16 and T0-18 still state "INVALID" as their status. T0-07's evidence list lacks later inputs, for example §8.88 L33. mechanical_checks reports 0 unresolved references.
9. Qualifier Part A parsed none of my files: neither chapter has "**Cn." headers. My hand-done Part B is the only qualifier check of my sections, and Part A holds no flag in them.
10. SEQ: there are no unintroduced uses, because every forward use carries a pointer. But Ch. 0's preamble has no note of its prerequisites, and Ch. 1's note covers only §1.13–§1.17 (A-19).
11. Architecture: the primitives (claim, the provenance/standing pair, A1 stipulated, record ≠ act) lead to the "X ≠ authority" family by definition (§1.6 item 1: "they test nothing").
   - Isolated parts: visibility (§1.7; read rule open, OQ-25), I-0 and ownership (§1.11), and the telos derivation of §0.5, which rests on assumed premises.
   - A known circularity remains: the knowledge/capability line drawn by "who executes" (SEQ-0012, F11). A-06 is a second instance of the same problem.

**Process independence:** I reviewed no window of this span, I did not write this text, and I did not see the other readers' reports. This independence is of process, not of person.

---

## Findings
| ID | Section | Finding | Severity | Found under | Class | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|---|---|
| A-01 | §1.9 L51 | "My criterion answers: **only if** an outcome changes standing" states a necessary condition. The criterion was stated as sufficient: L39 "(It is a sufficient criterion; the code reserves more, by who performs the act.)", and L37 calls "confers standing" a sufficient reason. The Ded concludes more than its steps support: A1 and §1.2 pt 3 give only "a standing-changing outcome must be an act". | high. Why high: an unsupported generalisation in a Ded answer, with a dependent (§2.11 L29). Why normal could be argued: it is local to §1.9. Chosen: high. | step 3 (proof check); checklist (Derivations; Restatements) | dropped qualifier | §1.9 L37, L39 against L51; §2.11 L29 "changing a heuristic changes no standing, so it needs … not an authorizing act" | L51: "My criterion answers in part: an outcome that changes standing must be an act (the sufficient half). Whether an outcome that changes no standing may also be reserved (as the code reserves review outcomes, L37) the criterion does not decide." | §2.11 L29: **affected**; add "(by §1.9's sufficient half only; another ground for an authorizing act is not excluded, §1.9 L37)". §2.4 L52, §2.10 L16 and Ch. 2 TODO SEQ-0005: not affected (actor-scope reading, stage count, sequence record). The other 40 §1.9 section-only lines cite the ladder or census: not affected. | both lines corrected |
| A-06 | §1.11 L27–31 | "a method is a claim of *Constraint* nature … evidence is *Measurement/Observation* nature … No new dimension is needed … **Ded**". Three problems: (a) "Method" as defined at L11 includes "the assessment pipeline", which executes, so under I-11(RO) it is a capability, not a knowledge claim (§1.1, §1.5; F11 open). (b) "Observation" is not a GKC nature value (§0.3 L5). (c) The mapping is an Int step labelled as a Ded. | high. Why high: a wrong label and an unsupported generalisation; settling it changes the claim's scope. Why normal could be argued: R3 found no dependents. Chosen: high. | step 3 (Logic, Definition); checklist (Derivations: Int step not named) | other | §1.11 L11, L27–31; §1.1 L32–37; §0.3 L5 | Label it "Int". Write: "for the declarative parts of a method (the shape of a check, the trigger contract); an executing part (the assessment pipeline) is a capability under I-11(RO) (§1.1; F11)". Replace "Measurement/Observation" with "Measurement or Finding". End with "No new dimension is needed for the declarative parts, on this reading." | 60 §1.11 section-only lines; none quotes "dimension", "region" or "weights" (filtered): not affected | relabelled and scoped |
| A-02 | §1.4 L29 | "By the authority axiom (§1.6), an analysis can **answer** a question; only an act **closes** it." This drops L28's open point ("Whether some factual questions may be treated as closed by evidence without any recording act is not settled here"), and it names no reading of A1. | normal. Why normal: a restatement of L26's rule whose open point is stated two lines above (A6 example). Why high could be argued: the bullet's scope changes. Chosen: normal. | Part B; checklist (Restatements) | dropped qualifier | §1.4 L26, L28, L29 | "…only an act closes it (a decision question; a factual question on L26's reading; L28 open). (A1-recognized, §1.6)" | 13 §1.4 section-only lines: §1.6 L35, §8.30 L21/74/79, §8.31 L136, §8.167 L33/L61, BOOK-OUTLINE L92 cite other points of §1.4: not affected. Change-log rows: records. | corrected |
| A-03 | §1.6 L35, L46 | "This section says no property except an act confers standing" (L35) and "this section's axiom (only acts change standing)" (L46) drop "recognized" and the named reading. Yet L15 requires "each use should name its reading". Without "recognized", the statement reads as A1-as-fact, an empirical Hyp (L19, L25). | normal (a restatement whose claim, at L13 and the title, carries the qualifier) | Part B; checklist (Restatements; Carried qualifiers) | dropped qualifier | §1.6 title, L13, L15–21 | L35: "…confers recognized standing (A1-recognized)"; L46: "this section's axiom (A1-recognized: only a recorded act effects a recognized standing change)" | Same drop outside my scope (integration): §8.06 L13, L82; §8.36 L44; §8.37 L42; §8.41 L72; §8.42 L50; §9.06 L66; BOOK-OUTLINE L28. §2.08 L31 and §2.11 L18 name the reading: correct. | corrected |
| A-04 | §0.6 L18; §0.8 L28 | "current standing is core (§10.1, row 1, under promise (b))" is cited without the qualifier that §10.1 carries: rows "at most S0" (L50), and "That no non-specific solution provides it is a hypothesis" (row 1, L53; L76). §0.9 L6 and map L131 carry it; these two copies were missed at S0724–S0754 A-05. | normal (a restatement whose home carries the qualifier) | checklist (Restatements; Existing homes); coverage | dropped qualifier | §10.1 L50, L53, L76; §0.9 L6; map L131 | Add "(S0, its non-substitutability a hypothesis, T10-02)" at both lines | §0.6: 14 lines; §0.8: 8 lines. Only map L131 restates this result, and it is already qualified. The rest cite other content: not affected. | both lines carry the qualifier |
| A-05 | §0.9 L5 | "its **gap operator** represents a need relative to a contract" is cited without CON-0080's provisional status (carry rule, REVIEWER-NOTE item 11). | normal (a restatement) | checklist (Carried qualifiers) | dropped qualifier | register: CON-0080 PROVISIONAL; §5.4 home | "its gap operator (CON-0080, provisional)" | §0.9's 7 inbound lines: §5.04 L51 cites Q3's question, not the operator: not affected | corrected |
| A-07 | §1.2 L53 against 1.12-2 | §1.2 keeps "a claim's history is **valid iff** … every change is labelled by a recorded act" and appends "act-labelling is necessary, not sufficient … 'Valid' here is checkable form". 1.12-2 calls checkable form "*verifiable*" and keeps "*valid*" for "the acts occurred". So one word is used in two senses, and the "iff" contradicts the correction attached to it. | normal (wording; no claim's scope changes once it is reworded) | step 3 (Ubiquitous language); Part B | other | §1.2 L53; §1.12 L24–26; §0.1 L26 (senses of "valid") | "…has checkable form only if it starts in a non-authoritative state and every change is labelled by a recorded act (necessary, not sufficient; 'verifiable' in 1.12-2's sense)" | §9.08 L18 restates "valid iff": **affected** (outside my scope). §1.14 L316: not affected. | reworded |
| A-08 | §0.2 L59 | S0032 L198 (2026-08-02) is said to "conflict with the census of Ch. 1 §1.9". That census is SI of 2026-08-16. Only S0034's same-day count is contemporaneous; that the checks existed on 08-02 is not shown. | normal | step 3 (Evidence); checklist (Anchors) | other | S0032 L198 verified; §1.9 L59 (SI); map L530 (S0043 same day) | "…conflicts with S0034's same-day '18 enforced lint rules', and with Ch. 1 §1.9's later census (08-16) as far as those checks existed on 08-02 (not shown)" | §0.2: 42 section-only lines; none restates L59 (filtered "no check enforces"): not affected. Map L530 is consistent. | corrected |
| A-09 | §0.3 L44 | "This extends the governance-status values above with Approved, Current and Retired" leaves out Candidate, which is also absent from GKC's list (L7). No mapping of Candidate or Current to Draft or Canonical is stated. Reconstruction miss: S0004's list carried narrowed. | normal | step 2; checklist (Anchors) | home misapplied or source narrowed | S0004 L36: "Candidate · Approved · Current · Deprecated · Historical · Retired · Superseded · Archived" | "…with Candidate, Approved, Current and Retired (no mapping of Candidate and Current to Draft and Canonical is stated)" | §0.3: 28 section-only lines; none quotes "Approved, Current" (filtered): not affected | corrected |
| A-10 | §0.2 L58 | "**Int:** this is the model-integrity test … the first recorded case". In fact the source names the test itself: it quotes the rule and applies it. Reconstruction miss: the source's own self-application is credited to the book. "First recorded case" is a search result. | normal | step 2; checklist (A source's own grade) | home misapplied or source narrowed | S0032 L25: "CLAUDE.md: 'determine whether it is a new dimension, an overloaded existing dimension, or merely another value.' INTENDED overloaded the evidence dimension." | "**Src:** the file applies the model-integrity test to its own scale (S0032 L25). *Int:* the first such case in the sources read so far (a search result)." | none quote it (filtered) | relabelled |
| A-14 | §0.2 L73 | "the corpus states the enacted mission in two **incompatible** ways". The two wordings differ in scope (product-agnostic against PublicDigit-specific). They are incompatible only if the mission is read as product-neutral, and that is F1, which is open for the mission. | normal | step 3 (Evidence; Logic) | other | S0023 L49; S0026 L106 ("demonstrably improves PublicDigit delivery") | "…in two different wordings, product-agnostic (S0023) and PublicDigit-specific (S0026); they conflict under the product-neutral reading (F1, open for the mission)" | §5.01 L52, register L26 and OUTLINE L117 cite the D-5 text and CON-0025: not affected | corrected |
| A-11 | register CON-0018 (basis column) | The basis column still says "T1-07 unresolved (review C3 F-02)". The history and the §1.2 L76 text give settlement C-06's wording: the defect is "the merge of senses within the meaning"; "an open question is not the defect". | normal (record) | concept verdicts | other | register L19, basis against history | Align the basis column with the C-06 wording | §1.2 L76 is consistent | aligned |
| A-12 | register role column; Ch. 0–1 text | 16 of the 18 concepts homed in my sections have no role. Only CON-0044 (application) and CON-0051 (record of the estate; I agree) are tagged. Ch. 2's index records its tagging at rotation (L27); the Ch. 0–1 rotation at S0571–S0596 did not tag. **Proposed** (W8 criteria, in order): core: CON-0016 (provenance ≠ standing underlies D's fields; to be confirmed against §9.13). Application: CON-0025, CON-0026, CON-0027, CON-0028, CON-0186. Supporting (lens): CON-0024. Supporting (notation): CON-0019, CON-0084, CON-0163. Record of the estate: CON-0017, CON-0018, CON-0020, CON-0021, CON-0022. CON-0076: core if §5.3 C2 counts as settled, otherwise supporting (lens). | normal (tag) | duty 1 (role tags, carry item 5) | other | register col. 14; ROLE-CLASSIFICATION-PROPOSAL §2, §3 (4), §5 (b) | Tag at this rotation, or record why not. I cannot tell from my file list whether W8 requires tagging at rotation. | — | tagged or reason recorded |
| A-13 | §1.12 L45 (also §1.9 L68) | "(**verified**, `scripts/lib/config-guard.sh` L6)" and "(**verified**, `scripts/design-check.sh` L42–46)" are the Professor's own code reads, described as verified without the book's Ind mark (perspective claim, REVIEWER-NOTE item 12). §1.9 L68 says "verified by reading the code, not by execution": scoped, but still not marked Ind. | normal | REVIEWER-NOTE item 12 | other | §1.12 L45; §1.9 L17 uses "Ind" properly | "(Ind: the Professor's reading of …; not re-checked in review)" | §1.12: 111 section-only lines; none quotes "verified" (not filtered in full; see Limits) | relabelled |
| A-15 | §1.6 L31 | "Authority = act × scope × time" is unqualified, although §1.2 L82 says "each use should name one" of the senses of authority. Its "×" is the operation T1-31 records as undefined. | normal | step 3 (Ubiquitous language) | other | §1.2 L82–87, L56 | "Grant authority (§1.2 L86) = act ∧ scope ∧ time (conditions, not T1-31's '×')" | map L31 and L484 carry "act × scope × time" and name the grant sense: consistent | qualified |
| A-17 | chapter_00/TODO.md T0-14, T0-15, T0-16, T0-18 | The concept cells state "INVALID (…)" and add "re-graded PROVISIONAL" only as an annotation. The register gives PROVISIONAL for all four (stale text). | normal | duty 3 (coverage) | other | register CON-0025, CON-0028, CON-0024, CON-0051 | Lead with the current status ("PROVISIONAL (was INVALID …)") | — | restated |
| A-18 | §1.9 L25 | "PK-P4, execution proximity" has no definition and no source anchor anywhere in the copy (book_search: only §1.9 L25 and §2.10 L20). R2 did not list it: its pattern needs a digit after the hyphen. | normal | R2 (missed by tool); step 3 | other | book_search "PK-P4" | Give the source and its line, or drop the label | §2.10 L20 (outside my scope): the same gap | defined or removed |
| A-19 | Ch. 0 preamble; Ch. 1 preamble L3 | SEQ: Ch. 0 uses later results throughout, all with pointers: A1-recognized, grant scope and ι (§0.6 L12–14); E-kinds (§0.2 L60; §0.7 L26–34); promise (b), §10.1 and §9.18 (§0.1 L30; §0.6 L18). Its preamble records no prerequisites. Ch. 1's preamble records prerequisites only for §1.13–§1.17, yet §1.1–§1.12 also use forward results: A1 at §1.2 L19, §1.6 item 2 at §1.3 L13, §1.14.1 at §1.2 L49, Ch. 2 §2.8.2/§2.8.8 at §1.11 L33 and §1.12-4, §9.13 and §9.15. | normal | duty 4 (SEQ) | other | lines cited | Add a prerequisite note to each preamble | — | notes added |
| A-20 | §0.2 L51 | N-2: seven markers. The clause "(Re-graded …: its recorded faults are of support; it was graded invalid because) (i) … (ii) … (iii)" lists the reasons for a superseded grade inside the statement of a PROVISIONAL concept, so it hides which status and reasons hold now. | normal | carry item 13 | other | §0.2 L51 | Give the current status and its support faults first, and move the history of the earlier grade to the register | — | restated |
| A-16 | §0.3 L12, L38 | Form: a stray "*(" in L12 (";*(consolidation S0101–S0130), A R0-2)"). The sentence "Either the value lists are incomplete … **Open, testable**" belongs to L33–36 but sits inside the terminology box at L38. | normal | read in full | other | lines cited | Fix the markup and move the sentence | — | fixed |
| A-21 | §1.1 L43 | "two were found, see the bullet 'A counterexample this section did not cite' and its neighbour". The two counterexamples found are the box at L26–28 (design-rules.json, config/app.php), so "its neighbour" is ambiguous. | normal | anchors | other | §1.1 L26–28, L36, L43 | "(two were found: L26–28)" | — | fixed |

Integration items: none critical; 2 high; 19 normal.

## Concept verdicts
| CON | Register status | Verdict | Reason |
|---|---|---|---|
| CON-0024 | PROVISIONAL | PROVISIONAL | Built from one case (AIP-14, S0019 L27) and applied only to it; no counterexample attempted. The tension with MQ-7 (L163) is recorded, not a contradiction. A disputed metric basis does not touch the test of form (§0.2 L74). |
| CON-0025 | PROVISIONAL | PROVISIONAL | Unratified (S0023 L49–50 verified). The eight artifacts are named, not verified. The argument is abductive against the rivals vision and design quality (§0.2 L53–54). Same day, S0026 L106 gives a PublicDigit-specific wording. |
| CON-0027 | INVALID | consistent as restated | §0.2 L48 matches the register: L173 rests on AIP-14 as mission, which the annotation (S0019 L23–29, verified) withdraws. |
| CON-0028 | PROVISIONAL | PROVISIONAL | The charter is only quoted (S0019 L42, verified); unapproved, gate shut (L58). |
| CON-0051 | PROVISIONAL | PROVISIONAL | Named, with its basis undecided (S0023 L32, L40 verified). Role "record of the estate" is correct. |
| CON-0016 | PROVISIONAL | PROVISIONAL | Valid as "two questions" (S0018 L94 verified). Both factors are INVALID. The guard at L104 is an untested candidate against independence. |
| CON-0017 | INVALID | consistent as restated | §1.2 L75: not a partition; no value for original work (S0018 L79–80 verified). |
| CON-0018 | INVALID | consistent as restated (register basis stale, A-11) | §1.2 L76 states the merge of "how much to trust" with "by a governance act" (S0018 L81–83). |
| CON-0084 | PROVISIONAL | PROVISIONAL | Usable once "adapter" is read as the layer (S0031 L104–112 against L116, verified). Not instantiated (S0034 L28, verified). Portability is a Hyp. |
| CON-0019 | VALIDATED | VALIDATED (second, independent) | Faithful to S0018 L61, L67–68 (verified), within its scope as a kind of change that evidence cannot effect. The expiry clause is the book's addition (§9.13 L87, verified), not S0018's. |
| CON-0020 | PROVISIONAL | PROVISIONAL | "Only by refutation" (S0018 L62) has no support beyond its source; staleness and re-analysis are open. The home (§1.6 L42) restates PROVISIONAL, as the register gives. |
| CON-0163 | PROVISIONAL | PROVISIONAL | The core "cannot be decreed" is near-definitional, given grade ≠ standing (§1.3), but rests on one source's term "evidential standing", and its meaning carries an open clause. |
| CON-0021 | INVALID, no home | register correct | It points to §1.6 L39–42 and to "all four" at L46: verified. No tag in the text. |
| CON-0022 | PROVISIONAL, no home | register correct | As for CON-0021: verified. |
| CON-0076 | PROVISIONAL | PROVISIONAL | S0028 L142 verified. (1) follows from (3); (2) has no justification; its scope over reuse claims is Int (§1.8 L27). |
| CON-0186 | VALIDATED | VALIDATED as a target (second, independent) | S0028 L32, L39 and L148–149 (n = 0; the adapter is a person) verified. The home (§1.8 L3, title, index L46) restates VALIDATED "as a target". Its note "one reviewer" becomes stale if the integration confirms this second verdict. |
| CON-0026 | PROVISIONAL | PROVISIONAL | S0019 L100–107 verified. One organisation; the holders overlap (the ARB sits in POLICY and in METHOD); not a partition. |
| CON-0044 | INVALID | consistent as restated | S0022 L108–123 verified. The counterexample of a voluntarily adopted standard stands. |

## Concepts cited (not homed in my sections)
| CON | Use | Reason |
|---|---|---|
| CON-0139 (INVALID) | correct | §0.8 L11, L18: restricted to "no second authoritative home" |
| CON-0039 (INVALID) | correct | §1.1 L7: "close to definitional" |
| CON-0010 (PROVISIONAL) | correct | TODO L30: "distinctness supported" |
| CON-0070 (VALIDATED) | correct | §0.2 L9 and §1.8 L75: "formal" defined differently |
| CON-0120 (VALIDATED) | correct | §1.5 L11 (as a rival) and §1.6 L9 (absence claim) |
| CON-0072 (VALIDATED) | correct | §1.10 L23: "a product's input contract to a method" matches the register |
| CON-0219 (VALIDATED) | correct as narrowed | §1.10 L35: scoped to its instance (labels across acts); the citation narrowed at S0478–S0502 |
| CON-0080 (PROVISIONAL) | not correct | §0.9 L5 drops the status (A-05) |
| CON-0083 / E10 (PROVISIONAL) | correct | §0.7 L26 and §0.9 L5: "provisional candidates" |

## Coverage (pointers and TODO rows)
| Pointer or row | Status | Home |
|---|---|---|
| mechanical_checks over 24 files | 294 resolved; 0 unresolved; 79 other address forms not checked by the tool | — |
| §9.13 L87, L129; ι = (b) | correct | §9.13 L87, L129, L95 |
| §9.10 L94, L163; §9.20 L137 (§1.7 L18) | correct | as cited |
| §9.15 L1–L11 (§1.2 L53; 1.12-2) | correct | §9.15 L157, L197 |
| §2.8.8, ten kinds (§0.7 L26) | correct | §2.08 L253–262 |
| §10.1 row 1 (§0.6 L18; §0.8 L28) | qualifier dropped (A-04) | §10.01 L53, L76 |
| other forward pointers (Ch. 3–9) | not opened one by one; resolved by the tool only | — |
| T0-01 | still open (Awaiting Human Decision) | §0.5; Ch. 1 index L25 convention |
| T0-02 | still open; partly decided by (b) | §10.1 L82 |
| T0-03, T0-03a | still open (Under Research / Open); later Ch. 8 routings (§8.87–§8.161) not tallied by ID | Ch. 8 |
| T0-03b | still open; inputs listed up to §8.161 | Ch. 8 |
| T0-04 | still open | — |
| T0-05 | still open; CON-0010 PROVISIONAL is consistent | §3.4 |
| T0-06 | still open | §1.10 |
| T0-07 | still open; its evidence list lacks later inputs (§8.88 L33 "further evidence … not an answer"; §8.124, §8.137, §8.146 and others) | Ch. 8 |
| T0-08 | still open | §0.5 |
| T0-09 | still open | §0.7 |
| T0-10 | still open (map F7 L129) | §0.3 |
| T0-11, T0-12, T0-13 | still open | §0.3, §0.7, §0.5 |
| T0-14, T0-15, T0-16, T0-18 | still open; concept cells stale (A-17) | §0.2 |
| T0-17 | still open; INVALID is correct | §0.2 |

No row is unhomed: every row has a home in Ch. 0. "Resolved elsewhere" was searched only by book_search on the T0 IDs. A miss is not an absence.

## N-2 lines (three or more markers; not findings unless stated)
Counted by "consolidation S…" (all files) and by a wider set: "consolidation S", "review Cn", "audit X", "RC-nn", "settlement C-", "correction round". The wider count covered the 16 files named in the commands below.

| File:line | Markers |
|---|---|
| 00.02:51 | 7 (finding A-20) |
| 01.06:46 | 4 |
| 01.02:76 | 4 |
| TODO(Ch. 0):28 | 4 |
| 01.11:79 | 3 |
| 01.11:64 | 3 |
| 01.08:27 | 3 |
| 01.02:98 | 3 |
| 01.02:95 | 3 |
| TODO:39 | 3 |
| TODO:24 | 3 |
| 00.06:14 | 3 |
| 00.05:57 | 3 |

## Qualifier check
| Flag | Disposition | Reason |
|---|---|---|
| (none) | — | QUALIFIER-PART-A.txt holds no flag in Ch. 0 or Ch. 1. The tool parsed none of the 26 files of Ch. 0 and Ch. 1 (no "**Cn." headers), and its section list omits 00.00 and 01.00. |

- Drops I found by hand that the tool also flagged: none. The tool did not parse my files.
- Files parsed: none of mine. Not parsed: 00.01–00.09, 01.01–01.12 (and 00.00, 01.00, TODO).

## Part B (by hand, written before I opened Part A)
| Claim (header qualifier) | Body sentence, quoted | Inside / outside |
|---|---|---|
| §1.6 title "(given A1, stipulated)" | L13 "given A1, none of them can change recognized standing" | inside |
| " | L35 "This section says no property except an act confers standing." | outside (A-03) |
| " | L46 "this section's axiom (only acts change standing)" | outside (A-03) |
| " | L50 "No volume of AI-produced validation crosses into canon without a human act." | inside (Int, canon) |
| §1.7 title "(unless widened by a recorded act)" | L7, L10, L12 each carry "unless widened by a recorded act" | inside |
| §1.8 title "(a target)" | L3 "(as a target…)"; L15 "The generative relation is a target, not an observed identity" | inside |
| §1.10 title "(assigned)" | L35 "I-0 holds for assigned identifiers"; L7 "Location-free ids are sufficient … not necessary" | inside |
| 1.12-1 (Src) | L21 "Where a separate ratification is required, the record is offered as input" | inside |
| 1.12-2 (Ded) | L27 "Verification can establish only the second." | inside (homonym A-07) |
| 1.12-4 (Src, observed) | L45 "(verified, …)" | outside the label (Ind not marked; A-13) |
| §0.1 Status "Src as a working hypothesis" | L18 "Problem: Src + literature-reported. Solution: Hyp." | inside |
| §0.2 L25 (conditional) | "If that tier model holds … KnowledgeOS is not a knowledge base but the producer" | inside |
| §0.2 L61 "Int, scoped … for the vision only" | "It does not dissolve F1 for the mission." | inside |
| §0.2 L62–64 (Src, Ded) | "no contradiction follows"; "a tension, not a contradiction" | inside |
| §0.2 L58 (Int) | "this is the model-integrity test" | label understated (A-10) |
| §0.2 L73 (Int) | "two incompatible ways" | outside its scope (A-14) |
| §0.3 formula (Ded) | L31 "a formalization of what the sources say, not a correction" | inside |
| §0.5 telos (Ded) | L23 "the result below holds under each"; L36–38 | inside |
| §0.7 Verification (Ded, on a condition) | L18 "Valid, given that evaluations stay small…" | inside |
| §0.7 L28 (Hyp) | "If read access is governed (Hyp)…" | inside |
| §1.1 L30 (Ded) | "survives, provided 'knowledge' includes configuration…" | inside |
| §1.2 L53 (correction "necessary, not sufficient") | "a claim's history is valid iff…" | outside (A-07) |
| §1.3 Consequence (Ded; orthogonality untested) | L29 "their orthogonality is a claim to be tested" | inside |
| §1.4 L6 (Src, counts) | "consistent with criteria causing closure; they do not show it" | inside |
| §1.4 L28 (open) | L29 "only an act closes it" | outside (A-02) |
| §1.5 L11 (Ded, conditionally) | "*if* representation is independent of nature…" | inside |
| §1.9 L39 (Ded; sufficient criterion) | L51 "only if an outcome changes standing" | outside (A-01) |
| §1.9 L49 | "logically distinct … and agree; … not shown evidentially independent" | inside |
| §1.11 L21 (conditional on the tier model) | "if S0028's tier model holds" | inside |
| §1.11 L31 (Ded) | "No new dimension is needed." | outside its steps (A-06) |
| §1.11 L62 (Hyp, n = 1); L103 (Hyp/Open) | as quoted at those lines | inside |

Restatement lines I checked by hand:
- index 00.00 L27–35 and 01.00 L39–50: inside;
- THEORY-MAP L13, L31, L32, L33, L35, L40, L111, L123, L131 and L549: inside;
- THEORY-MAP L530: consistent with A-08.

Ch. 0 and Ch. 1 have no chapter summary.

## Checklist (item 11)
| Claim | Item | Evidence |
|---|---|---|
| §0.6 L18, §0.8 L28 | existing home with its qualification dropped | A-04 |
| §1.11 L27–31 | [Ded] missing a premise; divergence in method (executes ≠ knowledge) | A-06 |
| §1.9 L51 | [Ded] concluding beyond its steps | A-01 |
| §0.9 L5 | carried qualifier dropped (CON-0080) | A-05 |
| §1.6 L35, L46 | restatement dropping a scope | A-03 |
| §1.2 L53 / 1.12-2 | homonym ("valid") | A-07 |
| §1.6 L31 | homonym ("authority") | A-15 |
| §0.2 L58 | a source's own content credited to the book | A-10 |
| §1.2 L58, §1.6 L35, §0.5 L55 | lineage | stated as "one line" with shared-programme evidence; acceptable. §1.2 L98 records the conservative note. |
| §0.2 L25 "adopted decision (AIP-14, cited)" | standing | relayed (S0028 L24 "Canon"); marked "cited"; acceptable |
| 1.12-2 (S0090 L30 "in meaning") | anchors | verbatim in the source; "in meaning" understates; harmless |
| §0.7 L34 | evidence classes | E3–E6 used consistently with §2.8.8 |
| "What does not hold" (§1.12.99) | entry against its claim | follows from 1.12-4 |

## R2 (`--scope 00,01.00-01.12`; tier A 5; tier D 165)
| Word | Judgement |
|---|---|
| KT-8 (00.06 L14) | glossed in place (a background note, path given): not a defect |
| LA-4 (01.08 L27) | GA's label, glossed by the rule quoted: not a defect |
| AD-1 (01.09 L55) | glossed as "TR's decision": not a defect |
| KBI-1 (00.09 L8) | V3's ID, "a recorded absence, cited-only": not a defect (minimal gloss) |
| PB-004 (01.08 L60) | glossed as the recorded retrospective trigger: not a defect |
| authority-field, authority-pair, authority-body | defined at 01.02 L83–87 (the tool missed the colon inside the bold): not a defect |
| well-founded, currency | defined at §0.1 L26–28: not a defect |
| canonicity | GKC's word, glossed through "where canonicity holds" (§0.3 L8, L27): acceptable |
| informal, back-flow | 01.08 L63–77: read against the table and CON-0070: acceptable |
| codification, earned, granted, nest, retrospective, residue | glossed in context or the source's own term: not a defect |
| The remaining tier-D words: claim-based, colon, condemn, engineering-side, flowed, founding, model-to-platform, need-driven, second-product, throw-away, compact, tops, unfalsifiability, ought, same-day, underived, fuse, fused, human-made, assembling, distinguishing, life, travel, phenomena, unnumbered, sharper, collect, instantiated, isolated, maintained, overwritten, formalize, satisfying, undated, well-defined, wins, describing, connect, empirically, unrelated, encoded, overstated, overloaded, constrained, expressed, companion, feed, growing, generalization, qualify, growth, traced, widen, breached, assembly, documented, clear, restriction, statistic, anyone, formally, layered, skipped, described, inherit, raised, horizon, really, piece, pose, ever, keys, slot, retention, pilot, caveat, genuine, degree, anywhere, seen, primary, exercised, satisfy, theme, evolution, just, lose, refer, separated, serie, addition, proven, task, existed, relied, empirical, rejection, claimed, legitimate, weaker, foundation, repeated, small, along, local, weak, lies, enumeration, else, occurred, unique, whatever, organisation, specification, satisfie, schema, matche, repository, themselve, edge, refute, examined, compute, machine, programme, appear, everything, govern, contradict, called, together, qualified, fourth, resolve, nine, adopt, closing, treat, something, unless, quoted, exactly, plain, above, leave, place, rest, once, still, because, keep | ordinary English in its ordinary sense at the location the tool gives; not a term; not a defect |
| PK-P4 (not listed by the tool) | undefined (A-18) |

## Coverage of sections
| Section | Read in full |
|---|---|
| 00.00–00.09, chapter_00/TODO.md | yes |
| 01.00–01.12 | yes |

## Limits
- Background documents not on the allowed list were not checked against their sources (Summary item 2); nor was platform code.
- The 299 section-only inbound lines for §1.6, the 153 for §1.2, the 111 for §1.12 and the 60 for §1.11 were filtered by keyword, not each read.
- T0 rows were not tallied against every Ch. 8 routing by ID.
- The wider N-2 count did not cover 00.00, 00.04, 01.00, 01.03–01.05, 01.07 or 01.12.
- Out of scope, one line each:
  - §8.06 L13, L82, §8.36 L44, §8.37 L42, §8.41 L72, §8.42 L50, §9.06 L66 and BOOK-OUTLINE L28 restate A1 without "recognized";
  - §9.08 L18 restates "valid iff";
  - §2.10 L20 uses PK-P4 undefined;
  - §2.11 L29 depends on A-01.

## Files opened (all by full path, written out literally)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/` : COMMISSION-A.md, REVIEWER-NOTE.md, SCOPE.md, QUALIFIER-PART-A.txt (opened after Part B; head and a grep)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`
- Copy, under `…/CONSOLIDATION-S0755-S0786/BOOK-UNDER-REVIEW/06-theory/`:
  - manuscript/chapter_00/: 00.00-index.md, 00.01-the-problem.md, 00.02-what-knowledgeos-names.md, 00.03-the-knowledge-model.md, 00.04-how-knowledge-moves.md, 00.05-the-invariants.md, 00.06-knowledge-and-authority.md, 00.07-knowledge-needs-and-context-assembly.md, 00.08-look-back-review-after-sections-0.md, 00.09-questions-the-corpus-chapters-must.md, TODO.md;
  - manuscript/chapter_01/: 01.00-index.md through 01.12-a-record-of-an-act.md, the 12 files named in the index;
  - CONCEPT-REGISTER.tsv (grep, awk, sed of rows 1, 17–29, 45, 52, 77, 85, 164, 187 and the other cited IDs);
  - THEORY-MAP.md (grep; lines 13, 31, 111, 123, 530);
  - lines only, read under duty 3 and R3: chapter_10/10.00-index.md (grep), chapter_10/10.01-subdomains.md (grep; L50–54), chapter_02/02.00-index.md (grep), chapter_02/02.08-scope-silence-and-three-valued-applicability.md (grep E-kinds), chapter_02/02.11-exceptions-and-the-rule-lifecycle.md (L29), chapter_09/09.00-index.md (grep), chapter_09/09.13-the-evaluator.md (grep ι; L87, L129), chapter_09/09.10-required-capabilities.md (L94, L163), chapter_09/09.20-the-state-space.md (L137), chapter_09/09.15-the-trust-boundary.md (grep L11), chapter_08/08.88-a-lifecycle-as-a-state-machine-a-reply-that-asks-state-event-or-assessment-and-a-split-between-deciding-and-applying.md (grep T0-07).
- Corpus, from CORPUS-ALLOWED.tsv (numbered awk reads of the lines cited): S0019 KnowledgeOS_Mission_Discovery.md; S0032 KnowledgeOS_Vision_Mission_Clarification.md; S0018 KnowledgeOS_Engineering_Progression_Model.md; S0022 KnowledgeOS_Ontology_Cross_Product_Validation.md; S0028 2026-08-02-knowledgeos-architecture-baseline.md; S0012 KnowledgeOS_Lifecycle_Gap_Analysis.md; S0023 KnowledgeOS_ARB_Decision_Docket.md; S0031 2026-08-02-knowledgeos-architecture-consolidation.md; S0034 KnowledgeOS_Engineering_Knowledge_Domain_Model.md; S0013 KnowledgeOS_Architecture_Synthesis_Matrix.md; S0014 KnowledgeOS_Phase_B_Evidence_Reconciliation.md; S0026 KnowledgeOS_Ontology_Discovery.md; S0004 KnowledgeOS_Research_Backlog.md; S0002 KnowledgeOS_Platform_Discovery_Coverage_Map.md; S0090 and S0095 (docs/knowledgeos/reviews/…), all under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/`.
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (head; grep -F).

## Commands and searches
- Tools, all with `--root` set to the copy, outputs in `/tmp/claude-1891886374/s/367339677447/scratchpad/reader-A/`:
  - register_home_check.py → r1.txt: 254 rows, 0 flags;
  - undefined_terms.py `--help`, then `--no-corpus --scope 00,01.00-01.12` → r2.txt;
  - mechanical_checks.py `--files` (the 24 files) → mech.txt;
  - corpus_quote_check.py (21 files) → quotes.txt;
  - inbound_citations.py `--help`, "§1.9" → r3-19.txt, "1.12-2" (refused, exit 2) → r3-1122.txt, then "§1.4" "§1.6" "§1.11" "§1.2" "§1.12" "§0.2" "§0.3" "§0.6" "§0.8" "§0.9" "§1.1" → r3-all.txt;
  - the copy's book_search.py: `--help`, "T0-(0[1-9]|1[0-8])" → t0.txt, "T0-07", "PK-P4" "execution proximity".
- grep -F, grep -E (content only, in named files), awk, sed, wc, sort, uniq, cut, as shown, on the files above. mkdir -p of the scratch directory.
- **Deviations, disclosed:**
  1. A Read of a guessed path, `…/BOOK-UNDER-REVIEW/chapter_00/00.00-index.md`, which does not exist; nothing was opened.
  2. One grep -c on a mistyped allowed-list path (`knowledge-s-series-theory`) that does not exist; it matched no file.
  3. One grep named a guessed, truncated chapter_08 filename for §8.146 that does not exist; nothing was opened.
  4. One command began with an unused shell-variable assignment (`B=/dev/null`), which built no path or value.
  5. awk printed lines by NR conditions. There was no shell loop and no glob.
- I did not open, list or search 00-access/, EXCLUDED-CORPUS.tsv, 02-FILES.jsonl or any working chapter file. I ran no git command, sent nothing to any outside service, and edited nothing in the repository.
