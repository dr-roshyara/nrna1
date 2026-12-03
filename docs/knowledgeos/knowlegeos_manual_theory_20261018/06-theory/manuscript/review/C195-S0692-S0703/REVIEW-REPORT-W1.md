C195 W1 REVIEW REPORT

**Starting-context disclosure (D-T1)**

What I was given, and whether I used it:
- **Instruction files.** The user's global CLAUDE.md (notes on the Anthropic SDK and models) and the project CLAUDE.md and .claude/CLAUDE.md (PublicDigit voting platform; EP-01, DDD and session rules). I did not use any of them.
- **Lane-reviewer agent prompt.** Used: read-only, report as text, list every file opened.
- **Git status and recent commit subjects** shown at the start. I did not use them.
  - My step-1 inventory already disclosed that I saw the draft's commit subject (§8.189; S0695 L1–804 = S0693).
  - My step-1 inventory was saved (sha256 1c60cb7a…, recomputed and matching). I re-read it first.
- **Coordinator's message and the BRIEF-W1-STEP2 commission.** Used.
- **Project-rule influence on the draft (K10):** none found.
- **Independence:** process independence, not personal independence.

**Access deviations (minor, disclosed)**
- One `wc -l` used a wildcard, `chapter_08/08.188-*.md`. It matched only the allowed §8.188 file, which I then read by its full name.
- One `grep -rn` was run on two files named by full path, with no directory traversal.
- Neither is relied on by any finding.

## 1. Assessment
- §8.189's reconstruction is faithful. 153 house-form quotations were checked against the sources by script; none is misquoted, and the two that did not match as plain text are a LaTeX-rendered formula and a quotation of another file.
- Most mappings hold, and the C1 [Ded] is valid under its premises.
- **Largest risk:** the title, the index and the map state the [Ded] more generally than its premises allow ("a coverage percentage … needs a finite relevant set"). Two restatements also misapply a home: CON-0156 is applied to the normative case.

## 2. Findings table

| ID | Sev | Found under | Class | Type | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|---|---|---|
| W1-01 | high | step 3, counterexample; challenge adequacy | other (generalisation beyond the premises) | theory defect | N | C1 [Ded]; title; .1 item 3; .6 item 1 | (a) holds only for premise (3)'s ratio of counts. A coverage weighted by a measure on a countable D* (the probability mass of the dimensions found, as in Good–Turing sample coverage) has a value in [0,1] even when D* is infinite. The case the sources raise, a finite but unknown denominator (S0703 L297; S0695 L1032), is not treated, so "sharpened" overstates. Neither rival is in the challenge record, which is therefore inadequate. | Write "a ratio of counts" wherever "coverage percentage" appears; record the weighted rival and the unknown-finite case. | title L1, L11, header L27, L34, L86; index 204; map 363 |
| W1-02 | high | Part B (hand); recurring-defects checklist | home misapplied or source narrowed | theory defect | R | C3 restated in index 204 and map 363 | The index and map read "a changed reference in direction with CON-0156 … for the normative case" and "for a normative reference only (CON-0156; §8.188 C1)". §8.188 C1 L35 says the opposite: "A normative reference changed by a new act is *not* CON-0156's case" (it is I-7's link). The index also drops the header's "within its premises". | Cite CON-0156 within its premises for a world that changed, and I-7 (§8.188 C1) for a normative change. | index 204; map 363; C3 L51, L54 |
| W1-03 | high | step 2 (contradictions within or across sources, §2 step 1a) | other (Across omission) | theory omission | N | 8.189.2 Across; .4, T8-12 | Three items are missing. (i) The order is reversed: S0693 L51 and S0695 L1047 run determination → knowledge; S0703 L146 runs knowledge → determinations. (ii) S0696 L154 calls the incompletenesses independent; S0703 L43–59 makes dimensions interdependent (Recalculate). (iii) S0703 L236–255 reads the ideal state as the complete actual state, against S0693 L144's relative reference; this is not given to T8-12 as input. A6 boundary: severity could be read as normal. | Add (i)–(iii) to Across; add S0703 L236–255 as input to T8-12. | .2 L22–23; .4 L70 |
| W1-04 | normal | step 3, validity | home misapplied or source narrowed | theory defect | N | C3 [Int] "holds only for the normative case" | A descriptive reference can change by evidence while the world stays the same: a reference that is "itself Knowledge" and gets corrected, or a change of evidence, not of the world (§8.187 C3). So "only" fails. The challenge misreads the rival; inadequate. | Drop "only"; scope the claim to "not for a descriptive reference that changes with the world". | C3 L51, L54, L74 |
| W1-05 | normal | step 2, missed home | missed home | theory omission | N | C1 [Ded], premise (1) | §3.10 C8 (Hyp, Ext; EXT-029) already names V_relevant "the denominator of coverage", bounded by purpose. This is the rival the challenge grants, but it is not cited. | Cite §3.10 C8 (external direction, not evidence). | L34, L74 |
| W1-06 | normal | step 2, source narrowed | home misapplied or source narrowed | theory defect | N | C1 [Ded], premise (4) | Premise (4) cites S0692 L115 for "all found", but L115 says "sufficiently complete" and L134 "most". §8.188 C3 already reads "sufficiently" as relative to a purpose. Bound (b) does not reach those readings. | Cite S0692 L309 only; record L115 and L134 as weaker events. | L34 |
| W1-07 | normal | restatement check (§2 step 3a, item 5) | home misapplied or source narrowed | theory omission | R | C1 "three uncertainties"; C2 "determination" | (a) S0692's C_model, relations among dimensions (L410–413), and S0696's relationship completeness (L246–262) are not in S0691's triple (coverage, accuracy, reasoning), yet the draft calls the triple a restatement. (b) S0693 L494–507 adds a twelve-item specification of what a determination must settle, and S0695 Q19 a signature (O, E, R, C, t) → K; neither is recorded in a claim. | Call both "a refinement within the line" and record what each adds. | C1 L27, L29; C2 L38, L42 |
| W1-08 | normal | step 2, missed home | missed home | theory defect | N | C1 "random object" | S0691 already wrote P(D_t, I_t ∣ O_{≤t}) (§8.188.2 L23), which §8.188 C3 holds "in part [Int]". S0692 adds only the caution about what the random object is. | Call it a restatement of S0691 and carry §8.188 C3's "in part"; the caution is the refinement. | L27, L30 |
| W1-09 | normal | recurring-defects checklist, missed home | missed home | theory omission | N | C1 / C4 (S0703) | (a) "unknown dimension ≠ non-existent dimension" (L20) is S0721's "previously unknown ≠ previously absent", listed at §5.4 C4 (L96). (b) "does not have to decide" (L128) is a must-never only (§5.4 C9); S0703's presentation list (L130–140) and "warn the owner" (L164) are must-dos. | Cite §5.4 C4 L96 and §5.4 C9. | L27, L28, L60, L61 |
| W1-10 | normal | recurring-defects checklist, missed home | home misapplied or source narrowed | theory defect | N | C1, .4 ("history of the dimensional model outside D by §5.4 C4 limit 1") | Limit 1 leaves "which set" open (§5.4.4); it does not place content dimensions outside D. The home for that is §8.143 C1 ("Representation … have no kind"). The "no unhomed / no candidate" call rests on this. | Re-home the point to §8.143 C1 and keep §5.4.4 open. | L27, L31, L73 |
| W1-11 | normal | Part B (hand); recurring-defects checklist | dropped qualifier | theory defect | R | C1 → E10 | §8.188 C3's "E10's own source S0721 … not shown independent" is not carried. Map 363 also drops "within §5.4 C4's limits". | Carry both qualifiers. | L27; map 363 |
| W1-12 | normal | Part B (hand) | dropped qualifier (condition) | theory defect | R | C4 Remove(X); title; index | The title's "which substitutes defeat" and the index's "defeated by substitutes" assert that substitutes exist. The header has "with substitutes". S0703's X are kinds of information; for kinds as Req cuts them, T4 gives necessity by kind (§9.19.6). | Write "with substitutes (T9 (i)); for kinds as Req cuts them, T4". | L1; index 204 |
| W1-13 | normal | step 2, missed home | missed home | theory omission | N | C2 statuses | The closer home is §8.170 C2, "the priority table an adviser's grades, no act". §8.26 C1 needs a stated definition, and S0693 states none. The table rows are stronger than the text (L605 against L271–273; L601 against L438), an instance of §8.26 C2 that is left unrecorded. | Cite §8.170 C2 and record the instance. | L38, L40 |
| W1-14 | normal | perspective claim (RQ-07) | other (perspective claim) | theory defect | R | .1 item 3 | "The window shows why …" describes the [Ded] as shown. C194 W1-10 is the precedent. | Write "the [Ded] offered for review states …". | L11 |
| W1-15 | normal | role tags | other (role tag) | theory defect | R | S0692's layered model | It is tagged "application" in the C1 header and "supporting devices (example) and records" in .5 L79. | One tag only. | L27, L79 |
| W1-16 | normal | W10 check | other (record) | theory omission | R | W10, WINDOW-NOTES | W10 omits §3.10.4/CON-0098 and F13a, which the draft reaches. T9-04 is marked independent although S0703 L409 asks for "the minimum". WINDOW-NOTES L15's "not in §5.4's text" is wrong: §5.4 C9 L169 quotes "Detects, never decides". | Add the rows; correct the note. | — |

- **Counts:** R 7 (W1-02, 07, 11, 12, 14, 15, 16); N 9. Severity: high 3 (W1-01 to W1-03), critical 0.
- **Role-tag findings:** 1 (W1-15).
- **R3** (on a scratch copy): the only places that cite §8.189 are index 204 and map 363. All other hits are concept citations at their own homes, which are unaffected.

## 3. Concept verdicts

No new concept.

| Object | Verdict | Reason and scope |
|---|---|---|
| C1 | PROVISIONAL | W1-01, 05, 06, 08, 09, 10, 11 |
| C1 [Ded] (a) | VALIDATED for a ratio of counts; INVALID as titled | weighted coverage is a counterexample to the title's generality |
| C1 [Ded] (b) | VALIDATED | holds under premises (1), (2) and (4) for "all found" |
| C1 [Ded] (c) | VALIDATED for countable 𝒟 | — |
| C2 | PROVISIONAL | W1-07, W1-13 |
| C3 | PROVISIONAL | its [Int] "only for the normative case" is INVALID as stated (W1-04); its restatements misapply CON-0156 (W1-02) |
| C4 | PROVISIONAL | W1-09, W1-12 |
| 8.189.2 | faithful; Across incomplete | W1-03 |

## 4. Coverage
- **Ranked gaps:** W1-01, W1-03, W1-02, W1-07, W1-09, W1-05.
- **No new fork.** T8-12 needs S0703's actual-state reading.
- **Source defects** (counted only if the theory relies on them):
  - S0692 L132, "fifth question" (recorded in the draft);
  - S0696 L318–332, world change under "evidence" (recorded);
  - S0703 L30 ⊆ against L270 ⊂ (not recorded; nothing relies on it).

## 5. Next steps
1. W1-01, W1-05 and W1-06: restate the scope of the [Ded]. Done when the title, index, map and .6 say "ratio of counts" and the challenge records list both rivals.
2. W1-02 and W1-04: rewrite C3's CON-0156 / I-7 split. Done when index 204 and map 363 agree with §8.188 C1.
3. W1-03: Across and T8-12 input. Done when the three contradictions and S0703 L236–255 are recorded.
4. W1-07 to W1-16 as tabled.

## 6. Limits
- Homes I did not open whole: §1.13, §1.14.1, I-4 and I-7; §8.93; §8.128.3; §9.20; §8.14. I relied on the draft's and the settled §8.188's citations of them.
- I could not check S0679's or S0691's own lines; I relied on §8.186 and §8.188.2.
- Not verified, because the lists they come from are not allowed to me: the inclusion and exclusion lists, the gate, and the similarity percentages.
- The Pritchard identity at §8.178 is not decided. (Int: "safe and due to ability" is that textbook's author's view, so the two are likely the same book.)

---

## Appendix

**A. Proof-step table, C1 [Ded]**

| Step | Justification | Objects defined? | Judgement |
|---|---|---|---|
| (1) D_t* ⊆ 𝒟, possibly infinite | S0696 L122–137, L284 | the source's D_t* | Int: "no guaranteed finite bound" ≠ "possibly infinite"; S0696 L276 concerns 𝒟 |
| (2) D_t^A finite | the source's lists | yes | premise |
| (3) ratio of counts | S0695 L1017 | yes | premise; this is the scope W1-01 asks for |
| (4) P(D* ⊆ D^A ∣ O) | S0695 L1018; S0692 L309 | needs a measure | L115 narrowed (W1-06) |
| (a) | definition of the ratio | — | valid |
| (b) | a finite set contains no infinite set; monotonicity of P | — | valid |
| (c) | the event is a countable intersection of cylinder sets | — | valid. For uncountable 𝒟 the event depends on uncountably many coordinates, so it is **not** product-measurable; "not shown" can be strengthened. |

**Adequacy:** the derivation is adequate. The challenges are inadequate (W1-01).

**B. Challenge records**

| Challenge | Judgement | Reason |
|---|---|---|
| C1 [Int], dimensions change | adequate | — |
| C2 [Int], statuses | adequate | misses §8.170 C2 |
| C3 [Int] | inadequate | W1-04 |
| C4 [Int] | adequate in part | T4 not considered |

**C. Part B (index 204 and map 363 checked by hand before reading the QC flags)**

The hand-found drops are W1-02, W1-11 and W1-12. The tool found none of them.

| Claim | Qualifier | Body sentence | Inside or outside |
|---|---|---|---|
| C1 | "not shown" | L32 "the transfer between them is not shown" | inside; flag a false alarm |
| C1 | "only", "for a finite relevant" | L34 (a) "a value only where D_t^* is finite" | inside; flag a false alarm (the scope itself is W1-01) |
| C2 | "only" | L43 "well posed only relative to Req and A" | inside; flag a false alarm |
| C3 | "for a normative reference" | L54 | inside; flag a false alarm (the qualifier itself is wrong, W1-04) |

- **Agreement sentences checked:** C1 L28–35; C2 L39–48; C3 L52–57; C4 L61–65. No further "outside".
- **Summary lines:** THEMES.md, BOOK-OUTLINE and the change log hold no §8.189 line. No Ch. 8 summary file is on my allowed list.

**D. R2: all 61 tier-D words, judged one by one**

| Words | Disposition |
|---|---|
| thirteen-step, word-for-word, broader, irrelevant, summarise, solve, vendor, outdated, assessing, stamped, plural, legal, affect, handled, sample, layered, substitute, documented, solved, potentially, unbounded, creating, security, degree, epistemology, believe, arise, defeat, join, multiple, inferential, granted, estimate, equivalence, probabilistic, dropped, minimum, discovery, share, something, know, plain, reached, probability, changed, once, still, because, argumentation, evaluative | ordinary words or the source's own terms; no definition needed |
| incompletenesse, replie, establishe | stemming artifacts of ordinary words |
| percentage | defined at C1 premise (3) |
| relevant | the source's term, scoped by premise (1) |
| finite, ideal | the book's and T8-12's usage |
| restatement | §2 step 3a |
| device | role term (W8) |
| subjective, coherent | technical (L74). Gloss "coherent" as "obeying the probability axioms"; normal, no finding. |

**E. Coverage marks against my inventory**

- **S0692:** 1–6 and 8–12 COVERED; 3 DISTORTED (W1-07); 4 home (W1-08); 7 COVERED in its tension, but §8.188 C3's holding on a sum ("not meaningful without a scale") is not carried; 13 partly covered (W1-03).
- **S0693:** 1, 3, 4, 6–8, 10 and 12 COVERED; 2 DISTORTED (W1-07); 5 covered in the reconstruction only (a restatement of S0691's two problems, unrecorded); 9 partly covered (the six distinctions MISSING); 11 covered in the reconstruction only (no link to T8-11 (a)); 13 COVERED except the renaming; 14 partly covered (W1-13); 15 partly covered ("predictive" against the kinds, MISSING, minor).
- **S0695:** 1–10 and 12–14 COVERED; 11 JUSTIFIABLY EXCLUDED as records (.5).
- **S0696:** 1–3, 5, 6 and 8–11 COVERED; 4 partly covered (⊆ against L200 not recorded); 7 DISTORTED (W1-07); 12 partly covered.
- **S0703:** 1, 3, 5–7, 9, 11 and 12 COVERED; 2 and 4 COVERED without the contradiction (W1-03); 8 in the reconstruction only; 10 partly covered (W1-03); 13 MISSING in part.
- **Cross-source rows:** 1, 4 and 5 covered or partly covered; 2, 3 and 6 MISSING (W1-03).

**F. Other checks**
- Gate and line counts: consistent (3,529 − 804 = 2,725).
- The STAGE-EVENTS "read" stamp comes 2m33s after W10. Noted, not a finding.
- No adviser reply is given the standing of an act.
- Lineage statements stay within their evidence, except W1-11.

**G. Files opened**
- Step-2 brief and my STEP1 inventory; SHA256-STEP1-W1.txt; W10-DEPENDENCY.md; WINDOW-NOTES.md; CHECK-REPORT.md; STAGE-EVENTS.tsv; COPY-LIST-STEP2.txt (all in `06-theory/manuscript/review/C195-S0692-S0703/`).
- `06-theory/manuscript/review/C194-S0685-S0691/SETTLEMENT.md`.
- `chapter_08`: 08.189 (whole), 08.188 (whole), 08.00-index (rows 200–222 and the grep of row 204), TODO (grep).
- Claim headers or lines of: 08.170, 08.181, 08.143, 08.147, 08.151, 08.38, 08.26, 08.186, 08.183, 08.180, 08.187, 08.87 (C5), 08.35 (C4), 08.178 (grep).
- 09.18 (L67, L69, L111); 09.19 (§9.19.6, §9.19.8, grep); 09.00-index (grep); 05.04 (C4, C9, §5.4.4, grep); 05.00-index, 03.00-index, 02.00-index, 01.00-index (grep); 03.10 (S2 row, C8, §3.10.4); 02.08 (E10, grep); chapter_09/TODO and chapter_05/TODO (grep).
- THEORY-MAP (grep and L363); CONCEPT-REGISTER (five rows); RESEARCH-PURPOSE (grep); THEMES.md, BOOK-OUTLINE.md, 08.99-change-log (grep).
- The five window sources (read by my quote script).
- `tmp/tools/inbound_citations.py` (header, scratch copy).

**H. Commands run**
- `wc` and `sha256sum` on the review files.
- `sed` and `grep` on the files above; `awk` on five register IDs.
- My quote script, `c195-w1-quotecheck.py` (153 quotes).
- The copy loop over COPY-LIST-STEP2.txt into `/tmp/claude-1891886374/s/622417567703/scratchpad/c195-w1-copy`.
- `inbound_citations.py --root` on that copy, for §8.189 C1–C4; output in `/tmp/claude-1891886374/s/622417567703/scratchpad/c195-w1-r3.txt` (239 lines).
- No git history command was run.
