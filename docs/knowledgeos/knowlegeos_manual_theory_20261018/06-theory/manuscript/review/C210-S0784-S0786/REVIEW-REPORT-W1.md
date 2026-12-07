C210 W1 REVIEW REPORT

**Starting-context disclosure (D-T1).** I was given the following, and used none of it for the review except where stated:
- the user's global CLAUDE.md (model IDs, SDK notes): not used;
- the project CLAUDE.md (voting-platform overview): not used;
- the project .claude/CLAUDE.md (engineering process, layered DDD rules, documentation and session duties): not used. It is a possible source of DDD framing; I checked the draft against it only under K10 (part 6 below);
- a git-status snapshot and five recent commit subjects (the latest is "window C210 draft of section 8.204"): not used;
- the reviewer system prompt: used as my operating limits;
- the step-1 and step-2 commission messages: used;
- tool and MCP instructions: not used.

Independence here is process independence, not personal independence.

**Access deviation of my own.** One command (the read of S0779) began with an unused shell assignment `F=x;`, which this brief forbids. No path was held in it or built from it. I record it and did not repeat it. I copied no files and ran no `tmp/tools` script: the copy list has 390 files, which would need 390 literal `cp` commands. R3 was done by fixed-string grep of the named book files instead (part 6).

## 1. Assessment
- §8.204 is faithful in its quotations and line references, and its six [Ded] results about the files themselves mostly hold.
- The largest risk is the homes. The knowledge state relative to its knower is called "no home" when §8.199 C4 already records K_t^(A) ≠ K_t^(B). Several of C5's mappings say more than S0786 or the cited home supports: the "merging" of the two kinds, the validity window, the restatement of the conflict kinds, and coherence without §8.137 C1.
- No finding is critical.

## 2. Findings table

| ID | Sev | Found under | Class | Type | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|---|---|---|
| W1-01 | high | step-2 home check (Q15) | missed home | theory defect | R | C2, K_t^{(N,P,C)} | §8.199 C4: "O_t = (X_t, P_t, A_t, C_t, τ_t) with K_t^(A) ≠ K_t^(B) … a restatement within the line of S0733's observation (§8.196 C1)". §8.199 C2 records the two Knower positions. The source derives the relativity from observation: "This follows directly from our Observation model." (S0784 L1100); also L1160. It never mentions the ideal state. | "a restatement within the line of S0760's K_t^(A) ≠ K_t^(B) (§8.199 C4), from the observation model (§8.200 C2); the two Knower positions (§8.199 C2); no counterpart in D (§8.147 C1; §8.137 C3)". Drop the lineage through §8.189 C2 and "no home". | §8.204 L38, L40, L72, L88; index L219; map L378 |
| W1-02 | high | step-3 validity (Q17); challenge adequacy | home misapplied or source narrowed | theory defect | N | C5, "taking up §8.203 C1's [Ded] … the two kinds … are one", "the line merging" | S0786 nowhere names S0779's kinds or semantic incompatibility. Its Contradictory (L200–209) and its "dimension's value semantics" (L252) are equally read as S0779's *semantic* kind, which confirms §8.203 C1's finding rather than merging anything. Four conflict forms with no semantic one (L728–733) show no merger. | "contradiction defined through the dimension's semantics, in direction with §8.203 C1's [Ded] that S0779's example is of the semantic kind; whether S0786 merges the kinds not stated" [Int] | §8.204 L69, L73, L91; index L219; map L378 |
| W1-03 | high | step-2 home check | home misapplied or source narrowed | theory defect | N | C2, "materialized derived view" a stored state, a divergence (§8.134 C1) | The source: "may eventually be legitimate as a **materialized derived view**, but I would not make it part of the foundational definition" (L1254). The book treats a derived view as a cache: "agree in form with no stored derived values (§9.20 Th3)" (§8.137 C2, line 95). Th3: "R+C is R with a cache … outside the theory's 𝒮" (§9.20 L92). | "a persisted derived view, a cache: in form with no stored derived values (§9.20 Th3), as §8.137 C2 holds for S0507; a divergence (§8.134 C1) only where read as a stored state not recomputed or conferring standing" | §8.204 L38, L41; index L219 |
| W1-04 | high | Part B; home check (Q15) | dropped qualifier | theory defect | N | C5, Current ≠ True "with the validity window, two times in form (§8.137 C2)" | §8.137 C2, Times: valid_from/valid_until "for standing only (content validity a homonym, §8.136 C3); observed_at … no field". S0786's ValidityInterval(A) and ObservedAt(A) (L313–319) are content times of an assertion. | "in form for standing only; for an assertion's content a homonym and a gap (§8.136 C3), ObservedAt with no field (§8.137 C2)" | §8.204 L69, L74 |
| W1-05 | high | step-2 completeness (missed home) | missed home | theory omission | N | C5, coherence predicates | §8.137 C1: "'not truth' agreed; structural admissibility agreed in form; … well-formed relations … a divergence; … contradiction … agreed in form". These match S0786's Coherence ≠ True (L45), WellTyped objects, relationships and cardinalities (L145–154, with domain relation signatures at L158–163), and its Logical predicate. | Map Coherence ≠ True to "not truth" (§8.137 C1); WellTypedObjects in form with structural admissibility; WellTypedRelationships in their domain reading a divergence (§8.137 C1); Logical, in form | §8.204 L69, L72, L97 |
| W1-06 | high | restatement check (§2 step 3a item 5) | home misapplied or source narrowed | theory defect | R | C5, four conflict forms "a restatement within the line" of S0779's six and S0776's four | S0779 lists logical, semantic, temporal, contextual, normative and decision conflict (S0779 L160–256). S0776 lists logical, normative, emotional and decision (§8.202 C3). S0786's epistemic conflict E_1 ≢ E_2 (L730) is in neither list, and it adds "there may be more" (L736). Its decision form is nearer S0782's DecisionConflict (§8.203 C3). | "a variant within the line: epistemic conflict new to the lists; decision conflict in direction with DecisionConflict (§8.203 C3)" | §8.204 L69, L76 |
| W1-07 | high | step-2 completeness; recurring-defect checklist | missed home | theory omission | R | C1, "a restatement within the line of S0775–S0783 … Nothing in it is new" | (a) Homes missed:<br>• S0760's 𝒟, "d ∉ D^K_t ⇏ d ∉ 𝒟" and G_t = Krishna(K,Z,L,I,P,C) (§8.199 C4), which S0784 L692 restates with "Sārathi";<br>• the observation O_t = (X_t, P, A, C, τ, S) with O_t ≠ X_t (L137, L156), the third form and the S-37 tension (§8.200 C2; §8.199 C4);<br>• Zero (U, C, A, R), with R for M (§8.200 C4);<br>• Knowledge ≠ Relevance ≠ Priority and Guidance ≠ Decision (L902, L908; §8.200 C1);<br>• L934, "does not imply that the previous knowledge was wrong" (CON-0156).<br>(b) A departure recorded as nothing new: Statement is defined as "an assertion" (L248) yet "equivalent to a Proposition" (L256), against Proposition ≠ Assertion (L236) and against the line's statement with a status component, s = (d, v, σ, e, τ) (§8.199 C4). | Widen the line to S0760–S0783 with these homes, and add S-37 to .4. Record Statement ≡ Proposition as a departure and a tension within the file. | §8.204 L1, L28, L30, L36; index L219; map L378 |
| W1-08 | high | step-2 check against source | home misapplied or source narrowed | theory defect | R | C1, Challenge "keeps … the scalar form S0779's reply left an 'experimental candidate calculus'" | S0784 gives a categorical result: {Supported, Weakened, Contradicted, Unresolved, Requires Investigation} (L532). Aggregate (L538) has no stated form, weights or threshold. S0779's reasons concern additivity, weights, "0.8" and a negative scalar (S0779 L412–416). | "an aggregate of four challenges with a categorical result, its form unstated; the scalar calculus S0779 left experimental not restated" | §8.204 L28, L32 |
| W1-09 | normal | proof-step check (Q16) | other | theory defect | N | C3, the ladder [Ded] | The body gives no step for K_t ⊂ Ω, which the header claims. The glosses are cited at L159–161, but L162 says "is a subset of the Knowledge Space", so the .6 line "by its own glosses it holds only of components" is false for the last link. The reverse inclusion that §8.202 C2's [Ded] uses is available here (L323, K_J within K_A, against L154's K_A ⊂ K_J) and is not used, although the draft says "§8.202 C2's [Ded] again". | Add the K_t ⊂ Ω step; cite L162 as a subset gloss; add the L323 reverse inclusion | §8.204 L48, L50, L105 |
| W1-10 | normal | proof-step check (Q16) | other | theory defect | N | C3, justified true belief [Ded] | "T_A, a truth assessment" is an unstated Int step. The file glosses T_A nowhere; "evaluated as true" (L96) supports the reading. | Label it as an Int step | §8.204 L48, L51 |
| W1-11 | normal | home check | home misapplied or source narrowed | theory defect | R | C2 and .1 L10: Zero and Lord "in direction with §8.203 C4's [Ded]", "the correction the book had pointed to" | §8.203 C4's [Ded] is about a membership cycle through ℋ_t. Z_t = Zero(K_t) with 𝒵_t a component is a fixed-point condition, not a membership of K_t in itself, and the book pointed to no correction for 𝒵 and ℒ. | Restrict the §8.203 C4 link to the history; Zero and Lord as operations "the line's own correction, no home" | §8.204 L1, L10, L38, L41; index L219; map L378 |
| W1-12 | normal | home check | home misapplied or source narrowed | theory defect | N | C5, 𝒵_t not a scalar, "in direction with" §8.189 C1's percentage defined only for a finite relevant set | §8.189 C1 states a condition under which a ratio has a value; S0786's reason is that distinctions are lost (L293–302). A6, both grades fit: high, because a home is replaced; normal, because §8.203 C1 carries the verdict unchanged. Chosen: normal. | Replace with logical state kept apart from confidence (§8.136 C2) | §8.204 L69, L74 |
| W1-13 | normal | step-2 check of the reconstruction (§2 step 1a) | other | source defect | R | .2, tensions | Not recorded:<br>• S0784: Statement (L248 against L256); Sārathi signatures at L692, L1234 and L1840; E for Entity (L220) and Evidence (L312).<br>• S0785: K_A ⊂ K_J against L323; Σ ∈ Σ (L2136); 𝓔 for Entity (L1723, L1934). The draft's .2 renders L1934's Entity as ℰ, its own evidence symbol.<br>• S0786: L636 ("later when we define Knowledge itself", after Q7) and L700 against L709. | Add them to the tensions | §8.204 L21–23 |
| W1-14 | normal | step-2 completeness | missed home | theory omission | R | C1 and C5 omissions | The S0784 gap taxonomy Unknown ≠ MissingDimension ≠ … ≠ False (L2062–2075) is in neither .4 nor TODO; its homes are the kinds of empty answer and typed absences (§8.200 C4; §8.129 C1). S0786 reports that A4 was corrected to "Inferred, Moderate, Open" rather than "Strong" and "Resolved" (L606–611); this is the line correcting the closure §8.203 C4 recorded, in direction with conflict kept for an act (§8.189 C4). | Add to C1 or .4 and to C5 | §8.204 L75, L82–90 |
| W1-15 | normal | Part B | dropped qualifier | theory defect | R | .6 L111; .1 L11 | "S0786 and the book agree" drops C5's "in direction". "the same chain" stands where C3 says S0775's chain "extended". | Restore the qualifiers | §8.204 L11, L111 |
| W1-16 | normal | administration check (Q9) | other | theory defect | R | WINDOW-NOTES L18 | It cites §8.125 C1, §8.129 C3, §8.151 C1, §8.170 C1, §8.181 C1 and §9.18 L67 "not reopened", against W10's lesson "never second-hand where it can be read" (W10 L31). I checked them; they hold, but the §8.137 C2 qualifier was missed (W1-04). | Read every home at its line | WINDOW-NOTES L18 |
| W1-17 | normal | home check | home misapplied or source narrowed | theory defect | N | C5, "Accepted as Working Model … no recorded act (§8.189 C4)" | §8.189 C4 is the decision as an act. The adviser's grade with no act is §8.189 C2 ("an adviser's grades, no act (§8.170 C2)"). | Cite §8.189 C2 | §8.204 L69, L77 |

Counts: R 9 (W1-01, -06, -07, -08, -11, -13, -14, -15, -16); N 8; role-tag findings 0; critical 0.

## 3. Concept verdicts
§8.204 introduces **no new concept**, which I confirm.

| Item | Verdict | One-line reason and scope |
|---|---|---|
| C1 | PROVISIONAL | The comparison and ℋ_t [Ded] results hold (appendix). The restatement range and the Challenge reading need W1-07 and W1-08. |
| C2 | PROVISIONAL | The knower-relative state is mis-homed (W1-01); the derived view (W1-03) and the Zero/Lord link (W1-11) need correction. |
| C3 | PROVISIONAL | The JTB, symbol, acceptance and world/knowledge items hold. The ladder [Ded] needs its missing step (W1-09). |
| C4 | VALIDATED | Both [Ded] results hold on the file's terms, and the Int step is stated. |
| C5 | PROVISIONAL | W1-02, -04, -05, -06 and -12. The coherence separations themselves are mapped faithfully. |
| Source "coherence" (S0786), as mapped | PROVISIONAL | [I] It is a conjunction of must-nevers, so the empty state is coherent. That is consistent only because S0786 keeps adequacy and completeness apart; the draft does not state this. |

## 4. Coverage
**Against my inventory.**
- S0784: items 1–6 and 8–14 COVERED; item 7 (invariants) partly MISSING (L902, L908, L934; W1-07); item 15 partly MISSING (gap taxonomy; W1-14). The defects are MISSING (W1-13), except that "reply reviews Q6" is COVERED.
- S0785: items 1–14 COVERED; Γ_t and the Stop action are JUSTIFIABLY EXCLUDED as design-candidate detail. Item 15: Σ ∈ Σ, 𝓔 and L323 MISSING; T_A against Knowledge ≠ Truth COVERED.
- S0786: items 1–11 and 13–14 COVERED; item 12 COVERED in .2; the A4 correction MISSING (W1-14); the four-versus-eight count COVERED; L636 and L700 MISSING.

**Q14.** The Statement contradiction matters to C1's "nothing new" (W1-07). The other source defects matter to no claim (W1-13).

**Restatement calls.** These are DISTORTED: C1's range (W1-07), C5's conflict forms (W1-06) and C2's "refinement" of the ideal state (W1-01).

**Unhomed.** The knower-relative state is not unhomed (W1-01). The gap taxonomy is not recorded in TODO.md (W1-14).

**Reconstruction.** It is faithful, stays on the sources' own terms, carries no book homes except the comparison tension (iii)'s reference to §8.203 C1 (a home inside .2), and closes with Across.

**New topic.** Coherence of a knowledge state has no theory-map topic.

**W10 record.** It omits S-37 and the coverage question (§8.189 C1), both of which the draft reaches. No item listed as independent constrains the draft.

**Git (Q12).** None. §8.204 holds no hash, commit time or commit file list (fixed-string and hex searches below); its stamps come from source filenames.

## 5. Next steps (in dependency order)
1. Re-home C2's knower-relative state (W1-01), then correct the .4 bullet, C5 L72, the index and the map. Done when no "no home" remains.
2. Correct C5 (W1-02, -04, -05, -06, -12, -17) and its challenge record. Done when each home quotes its own wording.
3. Correct C1 (W1-07, -08) and add S-37 to .4.
4. Correct the derived view and the Zero/Lord link (W1-03, -11).
5. Supply the missing proof steps (W1-09, -10), the tensions (W1-13), the omissions (W1-14) and the .6/.1 qualifiers (W1-15).

## 6. Limits
- Not read: READ-LOG and START-TIMES (not allowed). STAGE-EVENTS puts the "read" row 2 min 35 s after the W10 row (L1–2); WINDOW-NOTES calls it a recording time. I could not verify this.
- No tool was rerun (see the access deviation above). I relied on CHECK-REPORT for R2's list. The quotations were checked by my own reading of the sources (about 20 of them, all matching), not by a tool.
- Not opened: ROLE-CLASSIFICATION-PROPOSAL and RESEARCH-PURPOSE. Roles were checked against the brief's W8 summary.
- Homes were read at their claim headers and the cited lines. For §8.203, the lines read were L20–89.

---

## Appendix

**R2 (57 tier D, judged one by one).** None needs a definition.
- Source or book terms, defined in context: conflict-freedom, conflict-free, subtype, embedded, interpretability, incoherent, coherence, coherent, incomplete, incompatibility, cardinalitie, typing, scalar, network, hierarchy, evolution, regress, persisted, inferential, presumption, restatement, restate, device, notation, comparison, logical, glossed, glosse.
- Ordinary words: winning, exchange, highest, unified, restrict, looking, usually, drawing, depending, divided, clarification, told, giving, stamped, agreeing, otherwise, repeat, called, together, granted, holding, take, beyond, plain, replie, define, still, keep.
- To watch: **action**. Sārathi's a_t risks a homonym with the book's *act*; S0786 renames it e_t (L573).

**Challenge records.**

| Challenge | Judgement | Reason |
|---|---|---|
| C1, comparison | adequate | |
| C1, history | adequate | |
| C3, ladder | inadequate | It misses the L162 subset gloss (premise). |
| C3, JTB | adequate | |
| C4, Ω | adequate | |
| C5, contradiction | inadequate | It tests a weak rival; the strongest is that S0786 does not address S0779's kinds at all. |
| C2, knower mapping | none recorded | This is where W1-01 lies. |

**Proof-step tables (abridged).**
- **C1, comparison.** (1) Identical: E, D, V equal and Σ₁ = Σ₂ (L513, Src). (2) Consistent: E, D equal and Compatible (L515, Src). (3) Compatible is reflexive (Int, stated). (4) So Identical and Equivalent imply Consistent (1–3). (5) Not exclusive unless the cases are read first-match (stated). Adequate.
- **C1, ℋ_t.** (1) L755, assertion versions. (2) L803, a set of states. (3) L306–338 and L744: different kinds. (4) The cycle under ZF with Foundation and Kuratowski coding (premise stated, via §8.203 C4). Adequate.
- **C3, ladder.** (1) K_P is a set of triples (L66). (2) K_A is a set of 5-tuples (L83). (3) So K_P ⊄ K_A as item sets. (4) K_t is a tuple (L115), not a set of assertions. (5) K_t ⊂ Ω: **no step**, and the premise L162 is misread. Inadequate: premise missing.
- **C3, JTB.** (1) T_A ∈ {0,1} (L100). (2) T_A is a truth assessment (Int, unstated). (3) Against "accepted as true" (L106). Adequate once (2) is labelled.
- **C4, notation.** (1) The table, L1999–2000. (2) L2018 glossed as a component. (3) So ↪, not ⊂. Adequate.
- **C4, Ω.** (1) The listed kinds, L1973. (2) A state is a tuple of sets, L1963. (3) "…" excludes states (Int, stated). (4) 𝒦 ⊄ Ω. Adequate.

**Part B (hand-checked first).** The claim headers carry their qualifiers inside, except:
- C2's "in direction with §8.203 C4" extends to Zero and Lord: outside (W1-11);
- C5's "two times in form": outside (W1-04);
- C5's "taking up §8.203 C1's [Ded]": outside (W1-02).

Restatement sites:
- .1 L10, outside (W1-11); .1 L11, outside (W1-15); .1 L9, L12 and L14, inside.
- .6 L102–110, inside; L105, outside on its premise (W1-09); L111, outside (W1-15).
- Index L219: C1 to C4, inside; C2 "no home", outside (W1-01); C5 "merging", outside (W1-02).
- Map L378: the same as the index (W1-01, W1-02).
- Chapter or block summary lines: none exist; a grep of THEMES.md and BOOK-OUTLINE.md for "8.204" found none.

Part A flags, disposed:
- H flags, 15: false alarms. The qualifiers sit in the claim bodies, as at §8.201–§8.203.
- R flag, C1 "for S0783", map L378: false alarm. The map drops the clause and makes no wider claim.
- R flags, C5 "for a finite relevant", index L219 and map L378: false alarms. The tool matched "the coverage question (§8.189 C1)", not that segment.
- CC, 67 flags: no flag beyond W1-15. The tool found none of my hand-found drops (W1-01, W1-02, W1-04, W1-11, W1-15).

**R3.** A fixed-string grep for "8.204" in THEORY-MAP, the chapter 8 index, THEMES, CONCEPT-REGISTER, BOOK-OUTLINE and chapter_08/TODO.md found only index L219 and map L378. There is no register row, no change-log row and no TODO entry.

**Smaller points.**
- C2 maps Knowledge State ≠ Conflict Free State to not-knowledge not falsity (§8.136 C2). The contested class (§9.18 L67) fits better.
- "Resolves S0783's 𝒜_t" gives a proposal the wording of a resolution; "proposes, within the line" is closer.

---

**Files opened** (full paths):
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C210-S0784-S0786/BRIEF-W1-STEP2.md
- …/review/C210-S0784-S0786/STEP1-INVENTORY-W1.md
- …/review/C210-S0784-S0786/WINDOW-NOTES.md
- …/review/C210-S0784-S0786/W10-DEPENDENCY.md
- …/review/C210-S0784-S0786/STAGE-EVENTS.tsv
- …/review/C210-S0784-S0786/CHECK-REPORT.md
- …/review/C210-S0784-S0786/COPY-LIST-STEP2.txt (wc and head only)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/chapter_08/08.204-knowledge-a-typed-model-not-a-ladder-a-knowledge-state-relative-to-its-knower-a-type-system-that-uses-inclusion-for-components-and-coherence-kept-from-conflict-freedom.md (whole)
- chapter_08/08.00-index.md (L219, plus a grep for home filenames)
- chapter_08/08.99-change-log.md and chapter_08/TODO.md (grep only)
- 06-theory/THEORY-MAP.md (L378, plus greps)
- 06-theory/CONCEPT-REGISTER.tsv (grep)
- SUMMARIES/THEMES.md and BOOK-OUTLINE.md (grep)
- chapter_08/08.203-… (wc; read L20–89)
- chapter_08/08.202-… (wc; claim headers)
- chapter_08/08.189-… (headers, L31)
- chapter_08/08.199-… and 08.200-… (headers)
- chapter_08/08.136-…, 08.137-… (headers; read L61–108), 08.147-… (headers; grep)
- chapter_08/08.125-…, 08.129-…, 08.134-…, 08.151-…, 08.170-…, 08.181-… (headers)
- chapter_09/09.00-index.md (grep); 09.18-evidence-in-the-record.md (L67); 09.20-the-state-space.md (grep "Th3")
- CORPUS-ALLOWED.tsv (greps; rows 1820–1829)
- S0779 …/phase_measure_theory/20260826-173337_review-comparison-should-compare-propositions-first.md (L10–62, L160–256, L405–420)
- S0783 …/20260826-173853_question-6-what-is-a-knowledge-state.md (L51, L630–633)
- S0782 …/20260826-173537_review-an-update-does-not-necessarily-create-a-new-assertion.md (L168, L669)
- S0784, S0785 and S0786 were read whole at step 1 and not reopened.

**Commands and searches** (each named its files literally; no glob, no cd, no loop, no git):
1. Read of the brief, the inventory, §8.204, WINDOW-NOTES, W10 and STAGE-EVENTS.
2. `wc -l` on CHECK-REPORT and COPY-LIST; read of CHECK-REPORT.
3. `sed -n '219p'` on the index; `sed -n '378p'` on the map; `grep -n -F "8.204"` on the change log and TODO.
4. `grep -n -o -E` on the index for the 8.1xx and 8.20x filenames.
5. `wc -l -c` on 8.202 and 8.203; read of 8.203 L20–89; `grep -n "^\*\*C[0-9]"` on 8.202.
6. `grep -n -F` on CORPUS-ALLOWED for "20260826-1733" and "phase_measure_theory/20260826-1738"; `sed -n '1820,1829p'` on it.
7. `F=x; sed -n '10,62p;160,256p;405,420p'` on S0779 (the deviation reported above).
8. `sed -n` on S0783 (L51, L630–633) and S0782 (L168, L669).
9. Header greps on 8.189 (plus `sed -n '31p'`), 8.199, 8.200, 8.136, 8.137, 8.147, 8.125, 8.129, 8.134, 8.151, 8.170 and 8.181; greps on 8.147 for "defines no knowledge".
10. `grep -n -F "CON-0156"` on the register; a grep for D-05 on the map.
11. A grep on the chapter 9 index; `sed -n '67p'` on 9.18; `grep -n -F "Th3"` on 9.20.
12. Read of 8.137 L61–108.
13. `grep -n -F "8.204"` across the map, index, THEMES, register, outline and TODO; `head -c 600` on the copy list.
14. `grep -n -o -E` for 7–40-character hex strings, and `grep -i` for "commit" or "git", on §8.204.
