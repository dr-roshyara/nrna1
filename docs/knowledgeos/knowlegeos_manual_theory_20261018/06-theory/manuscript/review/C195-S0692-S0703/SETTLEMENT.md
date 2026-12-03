# C195 (S0692, S0693, S0695, S0696, S0703): settlement

*2026-12-03. The Professor. Rulebook v1.6 (in force since 2026-12-03T11:46:11Z). Input: `REVIEW-REPORT-W1.md` (sha256 `4203e19f8d41…`, `SHA256-REVIEW-W1.txt`; saved verbatim from the hand-back by `save_handback.py`), by reviewer W1 (step-1 inventory `STEP1-INVENTORY-W1.md`, sha256 `1c60cb7adbcc…`). Draft committed before step 1 (`66a54e885`, K8 order).*

**Status: settled** (W1-01–W1-16; verified by V1 (`review/C195-S0692-S0703/VERIFIER-REPORT-V1.md`); the corrections X-01–X-11 and S-1–S-4 checked by V2 (`review/C195-S0692-S0703/VERIFIER-REPORT-V2.md`); the four §1 cells W1-06, W1-08, W1-09 (b) and W1-12 completed by the Principal's decision 2026-12-03T17:35:52Z (`f27b15e31`, option A), no third verifier). Committed after the GE's string check (`03-methodology/checks/check_c195_v2_strings.py`, T1–T5), a string check, not a verification.

**Project-rule influence (D-T1, K10):** none found (the reviewer confirms for the draft; none in the settlement).

**Priming disclosed by W1 (step 1):** W1 saw the draft's commit subject, which states that S0695 L1–804 is S0693, before it read; it checked the identity itself (`diff`, IDENTICAL_1_804). Recorded in `STAGE-EVENTS.tsv`; for the Principal to weigh.

**Files changed by this settlement** (full before and after: `SETTLEMENT-DIFF.txt`, a plain `diff -u` of copies taken before editing against the settled files; no git history used):
- `chapter_08/08.189-…md` (§8.189; title restated, filename kept; status line set to "awaiting its fidelity verifier, not committed");
- `chapter_08/08.00-index.md` row 204; `../THEORY-MAP.md` line 363;
- `chapter_08/08.99-change-log.md`: one row (C195 settlement), after the C194 settlement row;
- this folder: `WINDOW-NOTES.md` (line 15 corrected, one line appended), `W10-DEPENDENCY.md` (one row narrowed, three rows added), `R3-SETTLEMENT.txt`, `CHECK-REPORT-SETTLEMENT.md`, `SETTLEMENT-DIFF.txt`, this file.

## 1. Dispositions

All 16 findings accepted, two in part (W1-03 (iii), W1-13's second instance). Each was checked against the source lines and the homes it names before acceptance (the reads are listed per edit in §2).

| W-nn | Sev (reviewer) | Class, reviewer's (§6.4) | Class, Professor's provisional (§6.5) | Disposition | Resolved when |
|---|---|---|---|---|---|
| W1-01 | high | other (generalisation beyond the premises) | other (scope beyond premises) | **Accepted.** The [Ded] scoped to a ratio of counts (premise (3)); a measure-weighted coverage, μ(D_t^A ∩ D_t^*) / μ(D_t^*), has a value for an infinite D_t^* of positive mass; a finite but unknown D_t^* (S0703 L297; S0695 L1032) is not treated; "are sharpened" withdrawn; both rivals in the challenge record; (c) strengthened on W1's proof-step note (uncountable 𝒟: not product-measurable). | title, .1 item 3, C1 header and [Ded] bullet, .4 challenge, .6, index 204, map 363 say "ratio of counts" and "not treated" |
| W1-02 | high | home misapplied or source narrowed | home misapplied or source narrowed | **Accepted.** §8.188 C1 (L35) read: "A normative reference changed by a new act is *not* CON-0156's case". C3 header, C3 changed-reference bullet, index 204 and map 363 now give the normative change as I-7's link and the descriptive change with the world as CON-0156's, within its premises. | index 204 and map 363 agree with §8.188 C1 |
| W1-03 | high (A6: normal under the other reading) | other (Across omission) | other (Across omission) | **Accepted, (iii) in part.** (i) the order of determination and knowledge (S0693 L51; S0695 L1047; S0703 L146) and (ii) independence (S0696 L154) against interdependence (S0703 L43–59) added to Across, each with "not shown" on whether the senses are one; (iii) S0703 L248–255 *asks* whether I_t is the complete actual state, among four candidates, and leaves it "open" (L255): recorded as a question, not as S0703 reading the ideal state as the actual state; its candidates added to T8-12's inputs in .4. | Across carries (a)–(c); .4 T8-12 line names S0703 L248–255 |
| W1-04 | normal | home misapplied or source narrowed | home misapplied or source narrowed | **Accepted.** "holds only for the normative case" withdrawn: a descriptive reference corrected on new evidence, the world unchanged, is a change of evidence, not of the world (§8.187 C3, its title and header "a change of evidence"); the clause fails only for a descriptive reference that changes with the world. Challenge rewritten. | C3 header, L54, .4 C3 challenge |
| W1-05 | normal | missed home | missed home | **Accepted.** §3.10 C8 cited as external direction and a hypothesis (EXT-029): V_relevant "the denominator of coverage", bounded by purpose; the finite-list rival, not evidence for it. | C1 [Ded] bullet cites §3.10 C8 |
| W1-06 | normal | home misapplied or source narrowed | home misapplied or source narrowed (source narrowed) | **Accepted.** Premise (4) cites S0692 L306 (the question) and L309 (the formula) ("Have we identified all relevant aspects of the system?"); L115 ("sufficiently complete") and L134 ("most of the relevant dimensions") recorded as weaker events that (b) does not reach. | premise (4) cites L306; L309 |
| W1-07 | normal | home misapplied or source narrowed | home misapplied or source narrowed | **Accepted.** (a) S0691's triple is dimension coverage, information accuracy, reasoning confidence (§8.188.2 L23); S0692's C_model is about relations among dimensions (L413), S0696 adds relationship completeness (L248–262): "a restatement" → "a refinement within the line". (b) S0693's twelve properties (L494–507) and S0695 Q19's signature (L1146–1149) recorded as a refinement within the line; the question itself stays a restatement of S0679 (§8.186 C2). | C1 header, C1 three-uncertainties bullet, C2 header and determination bullet, index, map |
| W1-08 | normal | missed home | missed home | **Accepted.** §8.188.2 L23 read: S0691 wrote P(D_t, I_t ∣ O_{≤t}); P(D, X ∣ O) is a restatement, held in part [Int] (§8.188 C3), as a graded completeness beyond E10's licence; the caution about the random object is the refinement. | C1 header, random-object bullet, index |
| W1-09 | normal | missed home | missed home | **Accepted.** (a) §5.4 L96–97 read: S0721's "previously unknown ≠ previously absent" listed among distinctions "not yet in the book"; cited *in direction* (not identical: absent against non-existent). (b) §5.4 C9 (L168–181) read: "Detects, never decides" is a must-never only; S0703's 'should … warn the owner' (L164) a must-do and its 'can present' list (L130–138) a capability, the must-never giving neither. | C1 header and two-incompletenesses bullet; C4 header and conflict bullet; index; map |
| W1-10 | normal | home misapplied or source narrowed | home misapplied or source narrowed | **Accepted.** §5.4 C4 limit 1 (L92) read: it leaves "Which set is meant must be said" open. The point re-homed to §8.143 C1 (L71: "Representation, … have no kind"); §5.4.4 kept open. The "no unhomed / no candidate" call in .4 now rests on §8.143 C1. | C1 header, dimensions bullet, .4 |
| W1-11 | normal | dropped qualifier | dropped qualifier | **Accepted.** §8.188 C3's "E10's own source S0721 in the same folder and day, not shown independent" carried in C1 header and two-incompletenesses bullet; map 363 now carries "within §5.4 C4's limits" and the S0721 note; index likewise. | C1 L27, L28; index; map |
| W1-12 | normal | dropped qualifier (condition) | dropped qualifier | **Accepted.** §9.19.6 read (L36, L246, L269): "which substitutes defeat" / "defeated by substitutes" → "which with substitutes can find nothing necessary (T9 (i))"; T4 "necessity by kind, as Req individuates kinds", carried with its conditions "for B with K1 and one designated record, s₀ without kind i, EF" (§9.19 L105, L157, L246). *(Corrected after V1, X-11: the account first gave only "for B with K1 and EF".)* | title, C4 header and admission bullet, .4 C4 challenge, index, map |
| W1-13 | normal | missed home | missed home | **Accepted, in part.** §8.170 C2 cited ("the priority table an adviser's grades, no act"); §8.26 C1 noted as having no stated definition to apply to; one instance of §8.26 C2 recorded: L605 "🟢 Strong" drops L273's "mathematically unresolved". The second instance (L601 against L438) **not recorded**: L601 grades the reference as *important* ("Reference/ideal state is important | 🟢 Strong hypothesis"), which L438's "biggest unresolved issue" does not contradict. | C2 header and statuses bullet; index; map |
| W1-14 | normal | other (perspective claim) | other (perspective claim) | **Accepted.** "The window shows why …" → "A derivation offered for review states when …". | .1 item 3 |
| W1-15 | normal | other (role tag) | other (role tag) | **Accepted.** .5 split: S0692's layered model and S0696's knowledge-state tuple, application, to the adviser's research candidates (as C1's header); S0696's lists and trajectory example, supporting devices (example). | .5 L79–80 |
| W1-16 | normal | other (record) | other (record) | **Accepted.** W10: T9-04 moved from "independent" to "reached" (S0703 L409); rows for §3.10.4 (CON-0098) and F13a added. WINDOW-NOTES L15 corrected: the phrase is in §5.4 C9 (L169, §5.4.3), not in §5.4.2; the draft line came from a case-sensitive search. | W10 rows; WINDOW-NOTES L15 |

## 2. Change record (§6.5 (1))

Tags E-01a … E-18b are those of the edit script (`c195-settle.py`, scratch; each replacement required to match exactly once, else nothing written); I-1 … I-9 index row 204 and M-1 … M-7 map line 363 (`c195-settle-idx.py`); N-1 … N-4 the other files. Line numbers are of the settled §8.189.

| E | Finding | What and where | Origin of the wording | Read before editing (phrase read) | Qualifier carried | Editor's consistency note |
|---|---|---|---|---|---|---|
| E-01a | W1-01 | Title (L1): "a coverage percentage, as a ratio of counts, defined only for a finite relevant set (a weighted coverage and a finite but unknown relevant set not treated)" | W1's proposal ("Write 'a ratio of counts'"); Professor's wording | S0695 L1017 ("95% of dimensions are known"); S0703 L297; S0695 L1032 | "only", "not treated" | consistent with E-03d, E-08e, E-16, I-4, M-3 |
| E-01b | W1-12 | Title (L1): "which substitutes defeat" → "which with substitutes finds nothing necessary (§8.87 C5; §9.19.6 T9 (i); §9.19.8)" | W1's proposal; §9.19's wording | §9.19 L36 ("can find nothing necessary"), L269 | "with substitutes" | as E-11b |
| E-02 | W1-01, W1-14 | .1 item 3 (L11): "The window shows why …" → "A derivation offered for review states when a percentage of dimensions known, counted, has a value."; weighted coverage and an unknown finite list "not treated here" | W1-14's proposal; precedent C194 W1-10 | — (plain language of E-08) | "offered for review", "not treated" | consistent |
| E-03a | W1-11, W1-07 | C1 header (L27): S0721 "not shown independent (§8.188 C3)"; "a restatement" → "a refinement within the line of S0691's three properties (§8.188 C3), C_model about relations among dimensions, not reasoning" | §8.188 C3's header wording; W1-07's proposal | §8.188 C3 header ("E10's own source S0721 in the same folder and day, not shown independent"); §8.188.2 L23 ("three different epistemic properties"); S0692 L413 | "not shown independent" | consistent with E-04a, E-05 |
| E-03b | W1-08 | C1 header: "P(D, X ∣ O) a restatement of S0691's P(D_t, I_t ∣ O_{≤t}), held in part (§8.188 C3), the caution … the refinement" | W1's proposal | §8.188.2 L23 ("P(D_t, I_t ∣ O_{≤t}) rather than P(F ∣ O)"); §8.188 C3 header ("in part [Int]") | "in part" | as E-06 |
| E-03c | W1-09 (a) | C1 header: S0721's "previously unknown ≠ previously absent", "listed and not yet assessed (§5.4 C4)" | §5.4's wording | §5.4 L97 ("Further distinctions in S0721 not yet in the book … 'previously unknown ≠ previously absent'"; "to be assessed when S0721 is read in order") | "not yet assessed" | as E-04b |
| E-03d | W1-01 | C1 header: "as a ratio of counts", "a weighted coverage and a finite but unknown relevant set not treated" | as E-01a | as E-01a | "not treated" | consistent |
| E-03e | W1-10 | C1 header: "content dimensions not in D's record (§5.4 C4, limit 1)" → "representation having no kind in D (§8.143 C1), which set E10 means still open (§5.4 C4, limit 1; §5.4.4)" | W1's proposal | §8.143 L71 ("Representation, semantic reference, relationships between items, context beyond scope and question/answer history have no kind"); §5.4 L92 ("Which set is meant must be said") | "still open" | as E-07, E-13b |
| E-04a | W1-11 | C1 two-incompletenesses bullet (L28): S0721 not shown independent (§8.188 C3) | as E-03a | as E-03a | as E-03a | consistent |
| E-04b | W1-09 (a) | same bullet: S0721's distinction, "not yet in the book", to be assessed when S0721 is read in order | §5.4's wording | §5.4 L97 | "in direction" | consistent |
| E-05 | W1-07 (a) | C1 three-uncertainties bullet (L29): "a restatement" → "a refinement within the line"; S0691's three named (§8.188.2); C_model quoted (S0692 L413); S0696 "Relationship completeness" (L248), L260, L262 | W1's proposal; source wording quoted | S0692 L398–415; S0696 L244–262; §8.188.2 L23 | — | consistent |
| E-06 | W1-08 | random-object bullet (L30): "a refinement, in direction" → "a restatement of S0691's P(D_t, I_t ∣ O_{≤t}) (§8.188.2), which §8.188 C3 holds in part [Int], in direction with …; the refinement is the reply's own caution" | W1's proposal | as E-03b | "in part" | consistent |
| E-07 | W1-10 | dimensions bullet (L31): re-homed to §8.143 C1 (quoted), §5.4.4 open | as E-03e | as E-03e | "stays open" | consistent |
| E-08a, E-08b | W1-06 | [Ded] premise (4) (L34): cites S0692 L309 only; L115 and L134 weaker events which (b) does not reach | W1's proposal | S0692 L113–117 ("sufficiently complete"), L132–134 ("most of the relevant dimensions"), L305–311 ("Have we identified all relevant aspects of the system?") | — | consistent |
| E-08c | W1 appendix A (not a finding) | [Ded] (c): "for an uncountable 𝒟 that is not shown" → "the event is not in the product σ-algebra, whose every event is fixed by countably many coordinates, while this one fixes uncountably many" | W1's proof-step note; Professor's wording | — (a standard property of the product σ-algebra: each of its events depends on countably many coordinates) | — | the Professor checked the step: an event fixed by a countable set C would contain the configuration with one d ∉ C ∪ D_t^A set to 1, which lies outside {D_t^* ⊆ D_t^A} |
| E-08d, E-08e | W1-01, W1-05 | [Ded] "*So* … are sharpened" → "*So*, for a ratio of counts, …"; new "*Not treated:*" sentence (weighted coverage; finite but unknown D_t^*, with S0703 L297 and S0695 L1032 moved here); §3.10 C8 cited as external direction | W1's proposals; Professor's wording | §3.10 C8 (L127–136: "V_relevant, the denominator of coverage", "(Hyp.)", "external direction, not evidence"); S0703 L294–297; S0695 L1032 | "not treated", "external direction", "a hypothesis" | consistent |
| E-09a, E-09c | W1-13 | C2 header (L38) and statuses bullet (L40): §8.170 C2 cited; §8.26 C1 "has nothing to apply to"; one §8.26 C2 instance (L605 against L273) | W1's proposal, in part (§1) | §8.170 C2 header ("the priority table an adviser's grades, no act"); S0693 L597–614, L259–273 | — | the "S0613" attribution first written was removed before the diff (not in §8.170 C2's text) |
| E-09b, E-09d | W1-07 (b) | C2 header and determination bullet (L42): the question a restatement of S0679; the twelve properties (L494–507) and Q19's signature (L1146–1149) a refinement within the line | W1's proposal | S0693 L492–509; S0695 L1142–1151; §8.186 C2 header | — | consistent |
| E-10a, E-10b | W1-02, W1-04 | C3 header (L51): Q14/Q21 with §8.188 C1 split (normative by act: I-7's link, not CON-0156's case; descriptive with the world: CON-0156's, within its premises); the L1176 clause in direction for a normative change and a descriptive correction on evidence (§8.187 C3), not for a change with the world | W1's proposals; §8.188 C1's wording | §8.188 L35 (quoted above); §8.187 C3 header ("a dependency there all along, a change of evidence … a change of the world, CON-0156's case") | "within its premises" | consistent with E-10c, E-10d, I-7, M-5 |
| E-10c, E-10d | W1-02, W1-04 | C3 changed-reference bullet (L54): rewritten as E-10a; "required baseline" (S0695 L1174) noted as pointing to the normative | as E-10a | S0695 L1169–1178 | "[Int]" | consistent |
| E-11a, E-11c | W1-09 (b) | C4 header (L60) and conflict bullet (L61): "a must-never only (§5.4 C9)"; three trivial models; S0703 L130–138 and L164 must-dos | W1's proposal; §5.4 C9's wording | §5.4 L168–181; S0703 L128–140, L164 | — | consistent |
| E-11b, E-11d | W1-12 | C4 header and admission bullet (L65): T4, necessity by kind as Req individuates kinds, "for B with K1 and EF"; T9 for named mechanisms | W1's proposal; §9.19's wording | §9.19 L36, L105, L157, L246 ("Necessity of a **named** mechanism fails when substitutes exist (T9)"), L269 | "for B with K1 and EF" | consistent |
| E-12 | W1-03 | Across (L23): three tensions (a)–(c), each with its "not shown" or "asks, it does not assert" | W1's proposal; (c) narrowed by the Professor (§1) | S0693 L49–51; S0695 L1045–1048; S0703 L142–150, L43–59, L236–255; S0696 L150–170 | "not shown" | consistent |
| E-13a | W1-03 | .4 T8-12 line (L70): S0703's I_t candidates (L248–255) as input | W1's proposal | S0703 L248–255 | "not decided" | consistent |
| E-13b | W1-10 | .4 (L73): the history of the dimensional model "is representation, which has no kind in D (§8.143 C1), §5.4.4 staying open" | as E-03e | as E-03e | — | the no-unhomed call stands on §8.143 C1 |
| E-14a | W1-01 | .4 C1 [Ded] challenge (L74): two rivals added, granted | W1's proposal | as E-08e | — | consistent |
| E-14b | W1-04 | .4 C3 challenge: rival restated (correction on evidence), granted; the draft's scope withdrawn | W1's proposal | as E-10a | — | consistent |
| E-14c | W1-12 | .4 C4 challenge: rival (kinds), granted, T4 | as E-11b | as E-11b | "for B with K1 and EF" | consistent |
| E-15 | W1-15 | .5 (L79–80): one tag per object | W1's proposal | C1 header roles (L27) | — | consistent |
| E-16 | W1-01 | .6 item 1 (L87): "read as a ratio of counts"; "a weighted coverage is not covered by this" | as E-01a | as E-01a | — | consistent |
| E-17 | (status) | status line (L5) | Professor's, as C194 | — | — | — |
| E-18a, E-18b | (references) | References (L99): §3.10 (C8); §5.4 (C4, C9); §9.19 (T4, T9) | Professor's | — | — | §8.143, §8.170, §8.187 already listed |
| I-1 … I-9 | W1-01, 02, 07, 08, 09, 10, 11, 12, 13 | index row 204: status; S0721 note; C_model refinement; P(D, X ∣ O) restatement; representation (§8.143 C1); ratio of counts; statuses (§8.170 C2; §8.26 C2); twelve properties; changed reference (I-7 / CON-0156 split, §8.187 C3); must-never (§5.4 C9); removal test with substitutes, T4 | as the corresponding E | as the corresponding E | "within its premises", "provisional", "for B with K1 and EF", "not treated" | consistent with the body |
| M-1 … M-7 | W1-01, 02, 03, 07, 09, 11, 12, 13 | map line 363: status; "within §5.4 C4's limits", S0721; ratio of counts; statuses; twelve properties; changed reference split; substitutes, T9 (i), §5.4 C9; Across (a), (b) | as the corresponding E | as the corresponding E | as I | consistent |
| N-1 | W1-16 | `WINDOW-NOTES.md` L15 corrected (the phrase in §5.4 C9, L169, §5.4.3) with a correction note | W1's proposal | §5.4 headings (L22 §5.4.2, L48 §5.4.3), L169 | — | — |
| N-2 | W1-03 (A6) | `WINDOW-NOTES.md` new last line: W1-03's severity under the other A6 reading | Professor's | — | "A6 not adopted" | — |
| N-3 | W1-16 | `W10-DEPENDENCY.md`: T9-04 row "reached"; rows for §3.10.4 (CON-0098) and F13a | W1's proposal | S0703 L409; §8.189 C1, C2, .4 | "input only" | — |
| N-4 | (change log) | `08.99-change-log.md`: one row, settlement C195 | Professor's | — | "not committed until its fidelity verifier reports" | lists W1-01 … W1-16 |

## 3. Non-edit dispositions

| Item | Disposition | Reason |
|---|---|---|
| W1-13, second instance (S0693 L601 against L438) | **Not recorded.** | L601 grades the reference as important, not as resolved; L438 does not contradict it (§1). |
| W1-03 (iii) as an assertion | **Narrowed.** | S0703 L248–255 asks and leaves it "open"; recorded as a question (E-12 (c), E-13a). |
| Reviewer's coverage marks (appendix E) not raised as findings: S0693's six items to tell apart (L303–312); S0693 problems A and B as a restatement of S0691; 𝒦 and T8-11 (a); "predictive" against the six kinds; §8.188 C3's holding on a sum "not meaningful without a scale" not carried for S0692 L263–268; S0696 ⊆ against L200; S0703's completeness order (L88–102 against L283–299); S0703's internal shifts (⊆/⊂; "/infinite") | **No edit; carried to the consolidation** as coverage notes. | Not findings; no claim of §8.189 relies on them; each is a candidate for the consolidation's coverage check. |
| Source defect S0703 L30 (⊆) against L270 (⊂) | **Recorded here; no edit.** | Nothing in §8.189 relies on it (the reviewer agrees). |
| The epistemology textbook's identity (§8.178) | **No edit.** | The reviewer's own reading is [Int] and "not decided"; §8.189 C3 keeps "not shown to be it". |
| R2 tier-D words (67 in the settled scope; 61 judged by W1) | **No edit.** | W1 judged all 61 without a finding. Against the draft report the settled list adds "estimation", "exclude", "necessity", "ratio", "sample-coverage", "treat" (and a "description" stem) and drops "defeat", all from the settlement's own wording: "ratio" is defined by premise (3), "necessity" is §9.19.6 T4's term, "sample-coverage estimation" names a known statistical practice as a pointer for the rival and nothing relies on it; the rest are ordinary words. The gloss of "coherent" W1 suggests (normal, no finding) is not adopted: the word stays in the challenge record as the reviewer read it. |
| QC Part A flags on the settled text (`CHECK-REPORT-SETTLEMENT.md`, 6 H flags: C1 "not shown", "in part", "only", "for a finite relevant"; C2 "only"; C3 "for a normative reference") | **No edit.** | Each qualifier is carried in its claim's body: C1 L32 ("the transfer between them is not shown"), L30 ("in part [Int]"), L34 ((a) "only where D_t^* is finite"; "*Not treated:*"); C2 L43 ("well posed only relative to Req and A"); C3 L54 (the normative/descriptive split). The draft had 5 (`CHECK-REPORT.md`); the sixth ("in part", C1) comes from E-03b. |
| Summary lines (Part B) | **No edit.** | No Ch. 8 summary file holds a §8.189 line (W1 checked THEMES, BOOK-OUTLINE, the change log); the index row and map line are the restatements, settled here. |

## 4. R3 (`inbound_citations.py`, run on §8.189 C1–C4; output `R3-SETTLEMENT.txt`, 239 lines)

| Output lines | Disposition | Reason |
|---|---|---|
| hits naming §8.189 or C195 (7 lines): index L204 (C1, C3, C4), THEORY-MAP L363 (C1, C2 section-only, C3, C4) | **corrected** | rewritten at this settlement (I-1 … I-9, M-1 … M-7) |
| concept hits, the other 216 lines (C1 41, C3 56, C4 125, less the 7 above) | **unaffected** | Each line cites the concept at or for its own home; none cites §8.189 or C195 (fixed-string grep of all 223 hit lines for "8.189" and "C195": the 7 above only). The settlement changes no concept's statement or status. |

No other section cites §8.189 (it is the latest section). No claim hit (claim: 0 for C1–C4).

## 5. Checks on the settled text

`window_checks.py --section 08.189` → `CHECK-REPORT-SETTLEMENT.md`: R1 0 flags; R2 tier A/B/C 0, tier D 67 in scope; Q 0 found, 0 not found (the tool's anchor-form check); M 210 references resolved, 0 unresolved; QC 4 qualified claims, 6 flags (disposed in §3); T 0 problems. The Professor's own quote script over the five sources (`qcheck195.py`, scratch) was rerun on the settled text: 306 quoted strings, 75 not found in the five sources, against 62 in the draft; each of the 13 new ones was checked by hand: home quotations (§8.188 L35 "*not* CON-0156's case"; §8.143 L71 "Representation, …"; §5.4 L169 "a must-never only"; §5.4 L97 "not yet in the book", "previously unknown ≠ previously absent"; §3.10 C8 "the denominator of coverage"), two source chains written in LaTeX in the sources (S0695 L1047; S0703 L146), and parse fragments between adjacent quotations; one string, the draft's withdrawn scope, was unquoted (it was not verbatim). Every newly cited source line was read in the source (§2, column "Read").

## 6. Measures (§6, §10)

- **Lines read in the window:** 3,529 (S0692 486, S0693 804, S0695 1,311, S0696 407, S0703 521); distinct text 2,725 (S0695 L1–804 counted once).
- **Findings:** 16 (critical 0, high 3, normal 13); per 1,000 lines 4.5 (high 0.85); per 1,000 distinct lines 5.9 (high 1.1). Under the other reading of the A6 boundary (W1-03 normal): high 2.
- **By the raising reviewer's class (the per-window figure, provisional until the consolidation codes them):** missed home 4 (W1-05, W1-08, W1-09, W1-13); home misapplied or source narrowed 5 (W1-02, W1-04, W1-06, W1-07, W1-10); dropped qualifier 2 (W1-11, W1-12); overstated lineage 0; other 5 (W1-01, W1-03, W1-14, W1-15, W1-16). One reviewer; no finding has two raising classes.
- **Professor's provisional class (supplementary, not the figure):** as in §1; it agrees with the reviewer's on every finding.
- **R / N (reviewer):** R 7, N 9; role-tag findings 1 (W1-15).
- **Running measure (REVIEWER-INSTRUCTIONS):** findings 16; critical 0; material omissions: 6 findings typed "theory omission" by the reviewer (W1-03, W1-05, W1-07, W1-09, W1-13, W1-16), one of them high (W1-03); defects discovered later, after a review passed: 0.
- **Verdicts (reviewer):** C1, C2, C3, C4 PROVISIONAL; [Ded] (a) VALIDATED for a ratio of counts, INVALID as titled (now retitled, E-01a); (b) VALIDATED; (c) VALIDATED for countable 𝒟; 8.189.2 faithful, Across incomplete (now completed, E-12). No register regrade (no new concept).
- **Time:** step 1, 141 s; step 2, 528 s (agent durations as reported by the harness).

## 7. Deviations (minor access deviations; disclosed)

Before review: none beyond those in `WINDOW-NOTES.md`. **The reviewer disclosed** at step 2 one `wc -l` with a wildcard (`chapter_08/08.188-*.md`), matching only the allowed §8.188 file, then read by its full name, and one `grep -rn` on two files named by full path, no directory traversal; neither relied on by a finding; none touched sealed, hold-out, quarantine, `00-access/` or git history. At step 1: exposure to the draft's commit subject (see the head of this file). At the settlement: none.

## 8. For the verifier (inputs, §6.5 (2))

(i) this change record, E-01a to N-4, with the origin of each wording; (ii) the source passages and homes in column "Read", each read whole, and every other passage of the same source the edit restates; (iii) the non-edit dispositions of §3, including the two partial acceptances (W1-03 (iii), W1-13); (iv) every R3 line of §4 (`R3-SETTLEMENT.txt`), including the 216 disposed of as unaffected. Before and after: `SETTLEMENT-DIFF.txt`. The verifier's report will be saved here as `VERIFIER-REPORT-V1.md` with its sha256.

## 9. Verifier's report

**V1** (commission `401597537`, by the GE): `VERIFIER-REPORT-V1.md`, sha256 `b331820cfb95d678c7085676083fe0f5938a80084e156d6c4eb0ee59bbe8cc1b` (`SHA256-VERIFIER-V1.txt`; saved at `34d639c98`). Edit rows (38): faithful 26, faithful in part 12 (E-01b, E-03b, E-06, E-08a/b, E-08d/e, E-11a/c, E-11b/d, E-13a, E-14c, I-1…I-9, M-1…M-7, N-4), not faithful 0. Further restatement gaps: 2 (the title's C2 clause; §1's account of T4's conditions). Dispositions (8): supported 8. R3: 223 of 223 read, 7 corrected and 216 unaffected confirmed. Noted beyond the run: change-log L318 (the N-4 row); index L205 and map L364 (C196's draft lines, outside this R3; checked against the corrected §8.189 when C196 is prepared). Limits as V1 states them. Each row found faithful in part is corrected in §10 with V1's stated fix; none is withdrawn.

**V2** (commission `1d746d866`, by the GE; the corrected rows of §10 only): `VERIFIER-REPORT-V2.md`, sha256 `2e20100cd7e2bb2934c7f7a123766c702b64bed87a5905675f7a5911629a3ae5` (`SHA256-VERIFIER-V2.txt`; saved at `ba483911b`). X rows (12, with X-07 (cont.)): faithful 8 (X-03, X-05, X-07, X-07 (cont.), X-08, X-09, X-10, X-11); faithful in part 4 (X-01, X-02, X-04, X-06), each only because §1 still carried the replaced wording (W1-12, W1-08, W1-06, W1-09 (b)); not faithful 0; the book text faithful in every place. S-1–S-4: accurate in form, false as written, having claimed V2's verification in advance (the GE's instruction); S-2 and S-3 without V2's scope; S-1 and S-4 without the folder of V2's address. The head line of this file not in agreement. §2's E-rows not judged (historical record). There is no third verifier.

**The Principal's decision 2026-12-03T17:35:52Z** (`f27b15e31`), option A: apply V2's exact fixes and nothing else (§10, P-1–P-6); the GE then runs `03-methodology/checks/check_c195_v2_strings.py` (T1–T5), a string check, not a verification; commit when it passes.

## 10. Corrections after V1 (for V2)

*Before-copies taken after V1's report and before any correction; before/after in `CORRECTION-DIFF.txt`. Each fix is V1's stated fix, carried to every restatement of the same claim (title, headers, body, index 204, map 363, change-log row 318). Nothing else changed. Status rows S-1–S-4 are written now, at the GE's instruction (2026-12-03), so that V2 checks them; after V2 nothing changes except the commit.*

| Row | V1 row(s) | Edit (where) | V1's fix |
|---|---|---|---|
| X-01 | E-01b; I-1…I-9 (part); M-1…M-7 (part); N-4 (part) | "which with substitutes finds nothing necessary" → "… **can** find nothing necessary": §8.189 title and C4 header (L60); the admission bullet (L65) "a per-capability removal test finds" → "can find" (§9.19 L36, L269); index 204; map 363; change-log W1-12 | the modal "can" of §9.19 L36, L269 |
| X-02 | E-03b; I-rows (index restatement); N-4 (W1-08) | C1 header (L27), index 204, change-log W1-08: "held in part (§8.188 C3)" + "as a graded completeness beyond E10's licence" | add what C3's "in part" is relative to |
| X-03 | E-06 | random-object bullet (L30): "which §8.188 C3 holds in part [Int]" + "as a graded completeness beyond E10's licence" | as E-03b |
| X-04 | E-08a/b; N-4 (W1-06) | [Ded] premise (4) (L34): "(S0695 L1018; S0692 L309)" → "(…; S0692 L306; L309)" and "(L309)" → "(L306; L309)"; change-log W1-06 "L306, the question, and L309, the formula" | cite "(L306; L309)" |
| X-05 | E-08d/e | [Ded] *Not treated* (L34): S0695 L1032 "raises" the finite-but-unknown case; S0703 L297, "of its D* (.2 (iii)), covers it and (a)'s case" | V1's wording |
| X-06 | E-11a/c | conflict bullet (L61): S0703's "should preserve both and warn the owner" (L164) a must-do, its "can present" list (L130–138) a capability; the must-never gives neither. C4 header (L60): the same, in its form | V1's wording |
| X-07 | E-11b/d; E-14c; I-rows; N-4 (W1-12) | T4's conditions "for B with K1 and EF" → "for B with K1 and one designated record, s₀ without kind i, EF": C4 header (L60), admission bullet (L65), .4 C4 challenge (L74), index 204, change-log W1-12 | T4's full conditions (§9.19 L157, L246) |
| X-08 | E-13a | .4 T8-12 (L70): "the theoretically complete set of dimensions and values, or something else (L248–255)" | V1's wording (S0703 L252–253) |
| X-09 | further gap (title C2 clause) | title: "its statuses the reply's own (§8.26 C1, C2)" → "its statuses the reply's own, an adviser's grades, no act (§8.170 C2; §8.26 C2)" | V1's wording |
| X-10 | M-1…M-7 | map 363 Across: (a) + "one sense of "determination" not shown"; (b) "interdependent dimensions" → "dimensions not necessarily independent (S0703), not shown to be one question" | V1's wording |
| X-11 | further gap (§1 W1-12) | this record, §1 W1-12: T4's conditions in full, marked as corrected | as E-11b |
| X-07 (cont.) | I-1…I-9 (ii) | index 204: "as Req cuts kinds" → "as Req individuates kinds" (also in the change-log W1-12 clause) | V1: T4's "Req's cut" is something else (L246) |
| S-1 | GE instruction | §8.189 status line (L5) → "Status: **settled** (review C195, W1-01–W1-16; …; verified by V1 … and, for the corrections X-01–X-11 and S-1–S-4, by V2 …)" | — |
| S-2 | GE instruction | index 204 status → "**settled**, W1-01–W1-16; verified by V1 and V2" | — |
| S-3 | GE instruction | map 363 status → "(§8.189, settled, W1-01–W1-16; verified by V1 and V2)" | — |
| S-4 | GE instruction | change-log row 318 status → "**settled**; verified by V1 … and, for the corrections …, by V2 …" | — |

*Note for V2 (not a claim of verification):* S-1–S-4 state V2's verification in advance, at the GE's instruction; if V2 finds a correction not faithful, the Principal decides and these rows are not committed as written.

*R3 for the corrections:* the corrected claims are C1 (X-02, X-03), C2 (X-09) and C4 (X-01, X-06, X-07, X-08 via .4); their inbound locations are those of `R3-SETTLEMENT.txt`, of which the corrected lines are the same index 204, map 363 and change-log 318 (V1: the other 216 do not cite §8.189 or C195). No inbound location is added by these corrections.

*Checks on the corrected text* (`CHECK-REPORT-CORRECTIONS.md`): R1 0; R2 tier D 69 (67 before; added "theoretically" and "else", both from S0703 L252–253 as V1 quotes them in E-13a; none dropped); M 211 resolved, 0 unresolved; T 0; QC: the 6 H flags of C1–C3 as before (disposed in §5, supported by V1); 2 C and 35 R flags, all on lines written after V1's R3 run, in C196's draft (§8.190) and map line 364, none on C195's files: they are C196's citations of §8.189 and are disposed when C196 is prepared (V1: "outside this R3 run").

**Rows by the Principal's decision 2026-12-03T17:35:52Z, no third verifier** (V2's stated fixes; before/after appended to `CORRECTION-DIFF.txt`):

| Row | V2 row | Edit (where) |
|---|---|---|
| P-1 | X-01 | §1 W1-12: "which with substitutes finds nothing necessary (T9 (i))" → "… can find nothing necessary (T9 (i))" |
| P-2 | X-02 | §1 W1-08: + "as a graded completeness beyond E10's licence" |
| P-3 | X-04 | §1 W1-06: "cites S0692 L309" → "cites S0692 L306 (the question) and L309 (the formula)"; Resolved-when "premise (4) cites L309 only" → "premise (4) cites L306; L309" |
| P-4 | X-06 | §1 W1-09 (b): "S0703's 'should … warn the owner' (L164) a must-do and its 'can present' list (L130–138) a capability, the must-never giving neither" |
| P-5 | S-1–S-4 | §8.189 L5, change-log row 318, index row 204, map line 363: "verified by V1 (…V1 address…); the corrections X-01–X-11 and S-1–S-4 checked by V2 (`review/C195-S0692-S0703/VERIFIER-REPORT-V2.md`); the four §1 cells W1-06, W1-08, W1-09 (b) and W1-12 completed by the Principal's decision 2026-12-03T17:35:52Z (`f27b15e31`, option A), no third verifier" (the same clause in all four) |
| P-6 | head line | this file's head line → "**Status: settled** (…, the same clause)", committed after the GE's string check |

*C194's stale markers* (§8.188 status line; C194 change-log row) are not corrected here: at the GE's instruction they are correction rows of C196's settlement. *Not touched:* S0155's reading-log row.

