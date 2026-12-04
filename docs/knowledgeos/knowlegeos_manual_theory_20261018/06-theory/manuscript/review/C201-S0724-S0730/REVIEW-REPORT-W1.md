STARTING-CONTEXT DISCLOSURE (D-T1)

| Item | Used? | Where |
|---|---|---|
| Agent system prompt (independent-reviewer role, read-only, report rules) | yes | the frame for the whole report |
| Global user CLAUDE.md (SDK notes) | no | — |
| Project CLAUDE.md and .claude/CLAUDE.md (PublicDigit, EP-01, DDD, session rules) | no | — |
| Git status snapshot (lists `C201…/STAGE-EVENTS.tsv` and START-TIMES.tsv as modified) | no | content taken only from files as they are on disk |
| Recent commit subjects ("window C201 … draft section 8.195 …"; "Principal decision … git-history deviation accepted …") | no | — |
| MCP server instructions; commit-attribution reminder | no | — |
| Coordinator messages (step 1, step 2) | yes | they name the briefs |
| My step-1 inventory (`STEP1-INVENTORY-W1.md`) | yes | re-read before step 2; its sha256 257d3761…582e matches STAGE-EVENTS row 19 |

---

C201 W1 REVIEW REPORT

The main body runs past about 1,200 words because the findings table needs it. The detailed checks are in the appendix.

## 1. Assessment
- **Reliability.** §8.195 is faithful to its seven sources on most points. Most of its [Ded] results hold under the readings it states: K* ⊊ Ω for S0725's Ω; Ω ≠ ∪_t K_t failing where Ω is countable; the statement definition making D* countable; the three completenesses; the closing comparison under reading (a).
- **Largest risk.** Two [Ded] results each contain a step whose premise is not stated: the relationship reduction (C2) and "a candidate dimension is a known gap" (C3). In addition, two headers claim more than their own bodies support: C3's "restoring the conflation" and C4's "a restatement of S0712's twelve points".
- **Git duty (Q11).** Confirmed: §8.195 relies on nothing from git.

## 2. Findings table

| W1-nn | Sev | Found under | Class | Type | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|---|---|---|
| 01 | high | step 3, proof check (*The unknown dimension*) | other | theory defect | N | C3 [Ded]: once a term denotes a dimension it is "named, a *known gap*", so "a candidate dimension is a named, known gap" (L66) | A named dimension whose membership in D* is uncertain is a third case: neither a known gap ("We know a dimension is missing", §8.194 C2) nor E10's licence. S0730 L449's P(d ∈ D*) presupposes exactly such a named d. The step's hidden premise is that naming a dimension establishes d ∈ D* ∖ D_t. | Add a premise and a case: "a named candidate is a known gap only where its membership in D* ∖ D_t is established; a named candidate whose membership is uncertain (S0730 L449) is a hypothesis, neither a known gap nor E10's licence". Keep "only as an existential statement" for unnamed dimensions. Add this rival to the .4 challenges. | L1 title; L13 (.1 item 5); L60 C3 header; L82 (.4); index 210; map 369 |
| 02 | high | step 3, proof check (*Three incompletenesses*) | other | theory defect | N | C2 [Ded]: relationship incompleteness reduced to Type I or II | Premise (1) quotes S0724 L171: a dimension *can be* a relationship (existential). The step needs a universal: *every* Relationship(d₁, d₂) is a dimension d₁₂ ∈ D*. That universal is exactly the question S0729 L176 leaves open. Invalid as stated. | Premise (1) to read: "read so that every relationship between two dimensions of an observation is itself 'a distinguishable way in which an observation can be characterized' (S0724 L188–189), hence a dimension in D*: a reading of the revised definition; S0724 L171 says only that a dimension can be a relationship". Plain-language item 4 (L12): "Read so that every relationship is a dimension, …". | L1; L12; L47 C2 header; L102 (.6); index 210; map 369 |
| 03 | high | step 3, logic; Part B | other | theory defect | N | C3 header, title, .1 item 5, index row: the closing is "restoring the conflation it warns against" | The body (L63) concludes that the closing "either restores the merger … or renames K* as S*_t", and reads the Zero sentence (L1210) as (b). S0729 glosses S*_t as "— what could be known" (S0729 L29), which supports (b). | Header: "its closing K_t → S*_t, K_t ≠ S*_t (L1186–1196) either restoring the conflation it warns against (reading (a), S*_t the state; then K_t ≠ S*_t holds of every K_t, K* included [Ded, under reading (a)]) or naming K*(S) S*_t (reading (b), which L1210 and S0729 L29 support) [Int]". Copies to follow. | L1; L13; L60; L81 (.4); index 210 |
| 04 | high | step-3a item 5 restatement check; checklist (source narrowed) | home misapplied or source narrowed | theory defect | R | Title and C4 header: S0729's "open questions a restatement within the line of S0712's twelve points (§8.192 C1)" | S0712's points (§8.192 L19, L29) do not cover Q12 (0/1/?), Q14 (inference), Q15–Q16 (Ω, D*), Q19–Q21 (Zero output, absence, Lord) or Q24 (sufficiency). C4's own body maps these to other homes. Inventory S0729 items 3, 7–11 show them as different. | "its open questions *in part* a restatement within the line of S0712's twelve points (§8.192 C1), the others (Q12, Q14–Q16, Q19–Q21, Q24) mapped below to other homes [Int]". | L1; L14 (.1 item 6, "several" already); L71; index 210 |
| 05 | high | step 2 (relationship not drawn); home check | home misapplied or source narrowed | theory omission | N | C2, *Subset and projection*: S0728's Zero, "the gap between Levels 2 and 3", is "*in direction* with Zero examining Ω ∖ K_t (§8.194 C2), here K*(R) ∖ K_t(R)" | By C1's own [Ded], under S0725's Ω, Ω ∖ K* ≠ ∅. So Ω ∖ K_t never empties, even for complete knowledge, while K* ∖ K_t does. The two placements differ by Ω ∖ K*, the non-actual alternatives. S0728's placement is a refinement within the line, not "in direction". | "a refinement within the line of Zero examining Ω ∖ K_t (§8.194 C2): K*(R) ∖ K_t(R) excludes Ω ∖ K*, which under S0725's Ω is not empty (C1, *K* inside an Ω …*), so Zero so placed can be empty at K* [Int]". Also reflect it in the C2 header. | L47; L51 |
| 06 | normal | Part B (.1 copies) | other | theory defect | R | .1 items 2–4 state readings as facts | Item 2: "complete knowledge holds one value", which is premise (2), and the home says the source "does not say 'one value'". Item 3: "the newer definition allows uncountably many" is given without the stated reading. Item 4: see W1-02. | Add "on one reading of complete knowledge" (item 2) and "read so that each real-valued position is a distinguishable way" (item 3). | L10–L12 |
| 07 | normal | perspective-claim check | other | theory defect | R | .1 items 2–3: "The book had shown …", "the book has shown that endless learning … cannot reach an uncountable set" | §8.193 C3 and §8.194 C3 are settled [Ded] claims. They are not VALIDATED results. | "the book offers, as a settled [Ded] (§8.193 C3), that …"; likewise for item 2. | L10; L11 |
| 08 | normal | settled-change check (consolidation Q4) | dropped qualifier | theory defect | R | C4, Q18: `E10 "only found by search" (§2.8.8; CON-0083, provisional)` | The consolidation's Q4 decision marked "only" as the book's reading [Int]. That label stands at §2.8.8 L262 and in the CON-0083 row. | 'E10 "only found by search" ("only" the book's reading [Int]; §2.8.8; CON-0083, provisional)'. | L73 |
| 09 | normal | step 2, reconstruction (§2 step 1a: contradictions within a source) | other | theory omission | N | .2 tensions (i)–(viii) | Not recorded: (1) S0725 qualifies K_t ≠ Ω "unless completeness has been demonstrated relative to a defined bounded universe" (L65, L167), then calls it a "permanent constraint" without that condition (L415). (2) S0726's LL-01 (L332) drops the same exception. (3) S0726's "There is loss at every step" (L209) hardens S0724's "not necessarily lossless" (L752). Inventory S0725 item 12, S0726 items 4 and 8. | Add as tension (ix) and to Across, next to the two strengthenings by S0726 already recorded there. | L27; L28 |
| 10 | normal | step 2, reconstruction | other | theory omission | N | .2 S0729 (L25) quotes S*_t only as "Ideal complete characterization of that state" | S0729 L29 continues "— what could be known", the very gloss S0730 L90 gives to K*(S). This is direct evidence for C3's tension (vi). | Quote L29 in full in .2 and cite it in C3, *The closing comparison*. | L25; L63 |
| 11 | normal | step 2, reconstruction rule | other | theory defect | N | Across: "S0725 restates S0723 at length and adds the knowledge element" | A relation to a source outside the window, drawn from the window's administration, is a lineage reading inside the reconstruction. C200 settled the same defect (W1-13). C1 *Lineage* already holds the point. | Delete it from Across. | L28 |
| 12 | normal | role tags (W8) | other | theory defect | N | C1 roles and .5 L93: "the LL lists … application, to the adviser's design candidates" | The settled precedent (C200 W1-12; §8.194 C3 roles) tags the LL list as supporting/viewpoint, each item mapped. A list of principles is not true only of one product. S0726's new LL-02, LL-03 and LL-04 are mapped, the rest are not. | Tag the LL lists supporting/viewpoint and map each item, or point to §8.194 C3 for the items shared with S0723. | L32; L93 |
| 13 | normal | role tags (W8; §8.128.3) | other | theory defect | N | C4 roles and .5 L95: "the question list and the phase order, application" | S0729 L554–588 is a research plan ("Priority order … Phase 1 … Phase 8"). Research plans are records of the estate (§8.128.3; C138 W-17). | Tag the phase order and the question list as record of the estate. Keep the Lens Contract and the Zero schema as application. | L71; L95 |
| 14 | normal | records check (WINDOW-NOTES) | other | source defect (record) | N | C4 *Lineage*: "S0729 is 8.8% contained in S0730 by the tool's order" | WINDOW-NOTES L8 gives "S0730 8.8% (S0729)", in the same form as "S0725 30.6% in S0723", which reads S0730 contained in S0729. The direction is inverted. S0729's containment in S0730, the smaller digest inside the longer reply, is not measured, so the about-20% near-copy test is not applied to it. | State the measured direction and either measure S0729 against S0730 or say "not measured". | L76 |
| 15 | normal | step 2 (source tension) | other | theory omission | N | C1 header and title: Lord = Ω "withdrawn within the window" | S0730, stamped after S0728, still asks whether Lord is "a metaphor for" Ω, "the ideal state, or the underlying reality" (L1110). .2 quotes that line, but C1 does not set it against the withdrawal. | Add: "S0730 L1110 keeping open what Lord is a metaphor for". The verdict (the lens device stands) is unchanged. | L32; L34 |
| 16 | normal | challenge records (refutation adequacy) | other | theory omission | N | .4 challenges | (1) C2, recursive dimensions: the branch-space rival is missing. A finitely branching infinite tree can have uncountably many infinite paths, so if refinement paths count as characterizations, the uncountable case returns. (2) C3, three completenesses: no challenge is recorded. (3) The C2 relationship and C3 unknown-dimension records are inadequate (W1-02, W1-01). | Add (1) and (2), and restate the C2 claim "for D* as the set of nodes". | L87; L52 |
| 17 | normal | records check; Q11 | other | source defect (record) | N | WINDOW-NOTES L19: "no git history used" | STAGE-EVENTS rows 11 and 13 record three git log calls (the accepted deviation). The note on disk was not corrected. | Annotate L19 with a pointer to STAGE-EVENTS row 13 and the Principal's decision of 2026-12-04T18:03:40Z. | — |
| 18 | normal | W10 check | other | source defect (record) | N | W10 lists carry items 1–16 as "independent of drafting" (item 14 excepted) | The draft reaches carry item 6 and F16 (C4), and T9-14 (C3, C4). None of these is listed. | Append a note to W10 naming these items as reached. | — |
| 19 | normal | Part B (title copy) | other | theory defect | R | Title: "minimality not well posed (F16)" | The C4 header and .4 say "not yet well posed". The title drops the temporal hedge. | "not yet well posed". | L1 |

**Counts.** 5 R (04, 06, 07, 08, 19) and 14 N. Role-tag findings: 2 (12, 13). By severity: 5 high, 14 normal, 0 critical.

**Severity reasons.**
- **W1-01, W1-02.** Each leaves an unsupported generalisation in a [Ded] whose scope settling changes. I chose high over normal for that reason.
- **W1-03, W1-04.** Each is in a home header, not only in a copy, so A6's "normal at a restatement" does not apply.
- **W1-05.** Settling it changes a verdict ("in direction" becomes "a refinement").

## 3. Concept verdicts
§8.195 introduces no new concept. The verdicts below are for its derived results.

| Result | Verdict | Reason · scope |
|---|---|---|
| K* ⊊ Ω under S0725's Ω (C1) | VALIDATED | The step is valid from premises (1)–(3). It needs no infinitude. It holds under the "one value" reading only. |
| Ω ≠ ∪_t K_t does not follow where Ω is countably infinite (C1) | VALIDATED | The enumeration counterexample is sound. It holds for a sequence of states (S0725 L78). |
| The statement definition makes D* at most countable (C1) | VALIDATED | Holds under the finite-string reading. |
| Recursive dimensions: a countable node set (C2) | VALIDATED for nodes; PROVISIONAL that "the uncountable case is not reached" | See W1-16 (1). |
| Relationship incompleteness reduced (C2) | INVALID as stated | An existential premise is used for a universal step. Repairable (W1-02). |
| 3/4 of Ω has no value without a measure (C2) | VALIDATED | A restatement of §8.189 C1. |
| Closing comparison under reading (a) (C3) | VALIDATED; the header's "restoring the conflation" PROVISIONAL | W1-03. |
| Demonstrated ⇒ actual only where U ⊇ D* (C3) | VALIDATED | A set-inclusion step, under the stated definitions. |
| Unknown dimension representable only as ∃d ∈ D* ∖ D_t (C3) | VALIDATED for unnamed dimensions, under premises (1)–(2) | — |
| "A candidate dimension is a named, known gap" (C3) | INVALID | Counter-case: a named d with uncertain P(d ∈ D*) (S0730 L449). |
| Kernel minimality not yet well posed (C4) | PROVISIONAL | Rests on F16. Carry item 6 is not opened (Limits). |

**Per claim.**
- **C1: PROVISIONAL.** Sound [Ded] results. Role tags and coverage need correcting (W1-09, W1-12, W1-15).
- **C2: PROVISIONAL.** The relationship [Ded] is invalid as stated, and the Zero mapping is misapplied (W1-02, W1-05).
- **C3: PROVISIONAL.** W1-01 and W1-03.
- **C4: PROVISIONAL.** W1-04, W1-08 and W1-13.

## 4. Coverage
- **Gaps, ranked:**
  1. the named-but-uncertain candidate dimension (W1-01);
  2. the Zero placement Ω ∖ K_t against K* ∖ K_t (W1-05);
  3. S0729's questions outside S0712's twelve (W1-04);
  4. S0725's and S0726's dropped LL-01 exception (W1-09);
  5. S0729 L29 "what could be known" (W1-10);
  6. S0730 L1110 (W1-15);
  7. "loss at every step" (W1-09).
  
  The full table is in Appendix A.
- **New topics or forks the map lacks:**
  - (a) a third status for a dimension, *named, existence uncertain*, beside the known gap and E10's licence. Input to T8-13 (e) and agenda item 5.
  - (b) a definitional fork on where Zero is placed: Ω ∖ K_t against K* ∖ K_t. Input to T8-12.
- **Source errors (listed apart):** S0730 L922 "0=True?" (recorded). S0729 counts Ω among the "Established Concepts" (L660) and as "Undefined" (L351) (recorded). S0729 marks Q21 "Defined as lens" (L485) and also lists it as undefined (L695); this one is not recorded and nothing relies on it.

## 5. Next steps (in dependency order)
1. Restate C2's premise as a universal and C3's candidate case (W1-02, W1-01). Done when the .6 entries and the challenge records carry them.
2. Correct the headers of C3 and C4 and their copies (W1-03, W1-04, W1-19). Done when the title, .1, index 210 and map 369 agree with the bodies.
3. Re-map S0728's Zero placement (W1-05).
4. Reconstruction and records: W1-09, W1-10, W1-11, W1-14, W1-17, W1-18.
5. Role tags and labels: W1-12, W1-13, W1-08.
6. Run R3 on every correction (sites listed in the table).

No question for the Principal.

## 6. Limits
- **Settlements not read in full.** I read the consolidation S0685–S0723 settlement in full and C200's L1–60. I did not read C196–C199 or the rest of C200 in full. I checked the settled text of their sections instead (§8.188 C2, §8.192 C1, §8.193 C1–C3, §8.194 C3 and others; Appendix C).
- **The brief's premise.** The brief says §8.195 was drafted before these settlements. W10 L3 and the settlements' status lines show they were settled before the window opened.
- **Not allowed, so not checked:**
  - `CARRY-TO-S0724-ONWARD.md` (carry items 6 and 14);
  - `SUMMARIES/08.SUMMARY.md` (the chapter and block summaries for Part B);
  - `INCLUDED-CORPUS.tsv` (F0422);
  - `SOURCE-SIMILARITY.tsv`;
  - the role-criteria proposal (I applied the brief's summary of the criteria).
- **Missing file.** `SHA256-STEP1-W1.txt`, named in the brief, does not exist on disk. The sha256 is recorded in STAGE-EVENTS row 19 and matches the file.
- **Home mappings checked.** About 35 of the roughly 110 mappings in Q4–Q7 were checked against home text; the rest were not.
- **Tools.** The quote check and the line check were not rerun. Quotations were spot-checked by hand (Appendix C).
- **Independence.** This is process independence, not personal independence.

---

## Appendix A. Completeness against the step-1 inventory
Every item not listed here is COVERED.

| Inventory item | Mark |
|---|---|
| S0724 9 (Gyana/Vigyana) and 10 (speech pipeline) | COVERED in .2; JUSTIFIABLY EXCLUDED from claims as supporting/lens (.5) |
| S0725 6, 9, 10 (LL list, ΔK, cycle) | JUSTIFIABLY EXCLUDED: near-copy family with S0723, mapped at §8.194 C3 |
| S0725 12 (L65 against L415) | MISSING (W1-09) |
| S0725 13 (K* unreachable "if \|Ω\| = ∞") | COVERED in part (L36: "does not touch …") |
| S0726 4 (LL-01 without the exception) | MISSING (W1-09) |
| S0726 7 (Gyana ≈ knowledge of Ω, Vigyana ≈ knowledge of K_t) | COVERED in .2; unmapped, JUSTIFIABLY EXCLUDED (lens) |
| S0726 8 (loss at every step) | MISSING as a tension (W1-09) |
| S0727 7 (1008 cosmos read as K(O,C₁) ≠ K(O,C₂)) | COVERED in .2; unmapped, minor |
| S0727 9 (re-creation missing) | COVERED in .2 only |
| S0728 6 (where Zero is placed) | DISTORTED (W1-05) |
| S0728 8 (the "=" superseded) | COVERED ("a sum with no operation") |
| S0729 2 ("what could be known") | MISSING (W1-10) |
| S0729 3 (the 24 questions) | DISTORTED in the header (W1-04); COVERED in the body |
| S0729 13 (Q21's status) | MISSING, minor (source error) |
| S0730 7 (unknown dimension) | COVERED; one conclusion CONTRADICTED by S0730 L449 (W1-01) |
| S0730 15 (34 against 24 questions; S0729 drops truth/determination, probabilities, completeness kinds, relevance, candidate dimension, lens contract, V* and S*/K*) | MISSING: knowledge carried by an omission in S0729 is not recorded (C4 *Lineage*). Normal; folded into W1-14's record correction. |
| Lineage note (S0730 earlier than S0729; S0724 and S0726 one voice) | COVERED (Across, C1, C4) |

**Unhomed contributions.** T8-14 is recorded in TODO L24 and is correct. The temporal-context fields of S0728 L653–671 are partly homed (§8.170 C1). No unhomed entry is missing.

**Restatement calls.** W1-04 is the only call my inventory contradicts.

## Appendix B. Qualifier check, Part B
Index row 210 and map line 369 were checked by hand before I read the Part A flags. Part A did not list C2 as a qualified claim, although C2's header carries "in direction", "in part", "only if" and "only on". I checked C2 by hand as well.

| Claim | Qualifier and body sentence | Mark |
|---|---|---|
| C1 | "in part with CON-0098's S2" (L35: "*In part* with CON-0098's S2 … names the space and leaves its elements open") | inside |
| C1 | "in form" recalculability (L43: "recalculability *in form* with re-deriving answers at a past cut") | inside |
| C1 | "in direction" lenses (L39: "*in direction* with lenses that interrogate … *in part* … where a lens's D_i adds dimensions") | inside |
| C1 | "only what differs reported" (L44: "only the element, Ω as the space …, and the three … properties differ") | inside |
| C1 | "not shown independent" (L44) | inside |
| C1 copies: .1 L9, L10, L11 | the stated reading is missing (W1-06) | outside |
| C2 | "in direction" with projection's epistemic sense (L51) | inside |
| C2 | "only on a refinement that never ends" (L52: "D* is infinite under the reading only if some refinement never ends") | inside |
| C2 | "only if relationships are not dimensions" (L53) | inside |
| C2 | "in part" with Ch. 2's kinds (L54, kind by kind) | inside |
| C2 | "in part" for the time kinds (L55) | inside |
| C2 copy: .1 L12 | "Under the window's own definition, a relationship is a dimension" (W1-02, W1-06) | outside |
| C3 | "only where that universe is D*" (L64) | inside |
| C3 | "in direction" with a contract universe (L64) | inside |
| C3 | "in part" with the gap operator (L62) | inside |
| C3 | "representable as an existential statement … only" (L66) | inside for unnamed dimensions; the candidate clause is a defect (W1-01) |
| C3 | header "restoring the conflation" against the body's either/or (L63) | outside (W1-03) |
| C3 copies: title L1, .1 L13, index 210 ("[Int], under reading (a) [Ded]") | the title and .1 lack the condition; the index row is partial | outside |
| C4 | "in direction" Lord lens (L73, Q21) | inside |
| C4 | "not shown independent" (L76) | inside |
| C4 | header "a restatement … of S0712's twelve points" against the body's per-question homes (L73) | outside (W1-04) |
| C4 copy: title L1 | the same; also "not well posed" | outside (W1-04, W1-19) |
| Map 369 | each segment restated keeps its label ("under the stated reading", "under that definition") | inside |
| Index 210 | the C1, C2 and C4 segments are inside; C3's closing is partial | see above |

**Part A disposition.** All eight flags are false alarms: H C1 "only", H C3 "for K_t", H C3 "only", V C4 "in part", and the four R flags on index 210 and map 369. Each qualifier is carried in its own body, or the copy does not restate that segment. Part A found none of the hand-found drops (W1-03, W1-04, W1-06, W1-19). The CC flags on .1 L9–L14 name closed-set qualifiers, not the conditions I found.

**Lines checked:** title L1; .1 L9–L14; C1–C4 headers and bodies L32–L76; .4 L81–L87; .6 L99–L105; index 210; map 369. Summary lines: none for §8.195 in THEMES.md. 08.SUMMARY is not allowed (Limits).

## Appendix C. Checks behind the findings
- **Homes read against their claims.** All agree except as stated:
  - §8.194 C3 header, L52 ("wherever K* ≠ Ω"), L57 and L81;
  - §8.193 L51 and L55 (the ⊆-chain [Ded]), L19–L20 ("revealed, not created"; Elements + Relations), L26 (modes of knowing), L37;
  - §8.192 L19 and L29 (S0712's twelve points; "aspect along which"), which is the basis of W1-04;
  - §8.188 C2 header and L21 ("rules/relations are sufficient to derive answers");
  - §8.143 L71 and L97 (relations have no kind);
  - §8.142 L1 and L81 (minimal record; append-only, with F36 open, not mentioned in §8.195; minor);
  - §8.191 L19 and L29; §8.184 L19; §8.134 L1 ("consciousness models as lenses, agreed"); §8.189 L1;
  - §2.8.8 L255, L260, L262 and L282;
  - CON-0080, CON-0083 (basis of W1-08), CON-0098 and CON-0156 rows; F16 (map L160);
  - S0723 L31;
  - the allowed list, which confirms S0719 and S0723 in `phase_measure_theory/`, as Across states.
- **Quotations spot-checked by hand against the sources:** S0724 L171, L447, L680, L1046, L1161; S0725 L28, L72, L144, L329, L477; S0726 L18, L134, L337, L455; S0727 L201, L274, L287, L300; S0728 L3, L214, L348, L585, L794; S0729 L29, L176, L198, L349, L383, L385, L477, L485, L644, L652, L660, L664; S0730 L170, L487, L503, L520, L922, L999, L1110, L1174. All are found at the lines given.
- **Line check (L).** The 20 flags are pairing artefacts, as WINDOW-NOTES L12 says. I confirmed this for S0728 L3, S0727 L274/L287/L300 and S0729 L198.
- **Records.** WINDOW-NOTES L11's counts match CHECK-REPORT (R1 0; R2 D 107; M 241; QC 8; L 20; CC 49). The draft event (STAGE-EVENTS rows 10–11) precedes the step-1 dispatch (row 18). CHECK-REPORT's CC labels L3 "status", but the status line is L5; minor.
- **R3** (`inbound_citations.py --root <scratch>` for §8.195 C1–C4):
  - claim citations: map 369 (C1) and TODO L24 (C2);
  - section-only citations: index 210 and map 369 (C3, C4);
  - concept hits (37 for C1, 69 for C3) are the CON-0098 and CON-0080 rows that the claims cite, not hosted concepts; spurious.
  
  Output saved at /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/2b8b5f9f-6c04-4bc3-9ddc-73611c982e9d/scratchpad/c201w1/c201-w1-r3.txt.
- **R2.** Tier A/B/C: 0. All 107 tier-D candidates judged:
  - **Ordinary words or source vocabulary, no theory sense (explained):** dilation, directness, eight-phase, golden, sustenance, recalculated, cosmo, characterize, manifested, outdated-version, avoided, loosely, pairing, realm, restoring, scripture, cosmology, pick, religiou, twenty-four, premature, redefined, calculate, dissolution, newer, awareness, implying, manifestation, confused, forever, inspect, measuring, goal, essential, retained, following, certainty, declaring, group, refined, wherever, lesson, numbered, needing, based, combine, combined, task, making, instead, along, else, adding, judgement, scale, strongest, closing, nine, something, comparison, restate, plain, still, keep, place, reached, define, warn, granted, fifth, meta, epistemology.
  - **Standard mathematics (explained by standard use):** countable, uncountable, enumeration, finite, infinitely, never-ending, branching, recursive, existential, definite, denote, particular, unbounded, incompletenesse.
  - **Defined at a home or in the section:** ideal (T8-12), relevant (§8.193 C3), minimum (F16), probability (§8.151 C2), restatement (§2 step 3a), device (W8), unhomed (§2 step 1b), licence (§2.8.8), paradox and unconceived (T8-13 (e)), horizon (S0724 L704, quoted), demonstrated and apparent (C3, from S0730 L517–537), enumerative (C1), distinguishable (S0724 L188), dimensional, hierarchy, universe, schema.
  - **Needs a disposition:** "digest" is used as a source-standing term but is not among the map's standing labels. Explain or define it ("a structured document restating earlier turns"). "Existential licence" (title, index, map) joins an existential statement with E10's licence; explain it as "the statement ∃d ∈ D* ∖ D_t, with E10's licence 'no known gap'".
- **Challenge records** (refutation adequacy):

| Record | Judgement | Reason |
|---|---|---|
| C1, K* | adequate | proof steps from premises (1)–(3) are each justified; premise (2) is labelled a reading |
| C1, learning forever | adequate | counterexample and boundary are both given |
| C1, two definitions | adequate | — |
| C2, recursive | inadequate in part | branch-space rival missing (W1-16) |
| C2, relationship | inadequate: premise missing | Proof-step table: P1 is S0724 L171, existential, stated. Step 1, "Relationship(d₁, d₂) is a dimension d₁₂", needs a universal that is not stated. Step 2 (Type I/II) is valid given d₁₂ ∈ D*, which is also unstated. |
| C3, closing | adequate | but the header does not follow it (W1-03) |
| C3, unknown dimension | inadequate: premise missing | Proof-step table: P1 and P2 stated. Step 1 (no term, so no object) is valid. Step 2, "named ⇒ known gap", needs "naming establishes d ∈ D* ∖ D_t", which is not stated and is false for S0730 L449. |
| C3, three completenesses | not recorded | W1-16 |
| C4, kernel | adequate | definitional; the rival is rejected with a reason |

## Appendix D. Question 11: git reliance (the Principal's decision 2026-12-04T18:03:40Z)
**Confirmed: §8.195 relies on nothing from git.** No commit subject, commit time, file history or earlier version supports any claim, reference, quotation, date or time in it.

**Evidence:**
1. **Token search.** A search of §8.195 for "commit", "git", "history", "stamp", "minutes", dates, six-digit stamps and hex hashes finds:
   - "history" only as source content (L20, L32, L40);
   - stamps only from the file names (L28, L71, L76; Reference paths L111–L117);
   - "minutes later" (L9), derived from the file-name stamps 114948 → 115757;
   - no commit hash or subject.
2. **Dates and sizes.**
   - L3's "2026-12-04" is the window date, also in W10 L3, which was written from the harness.
   - The source sizes (L3; .2 L20–L26) match the files on disk: the Read tool counts lines, and `wc -l` gives one fewer where a file has no final newline.
   - 5,356 lines = 1,211 + 483 + 462 + 411 + 869 + 706 + 1,214.
3. **Line citations and quotations.** Every one I checked (Appendix C) is found in the files as they are on disk.
4. **Window records that §8.195 cites.** It cites "the window's administration" (L3, L32, L44, L76), which is WINDOW-NOTES L8. That line rests on a `source_similarity.py` run at 2026-12-04T17:35:53Z, not on git. W10 and CHECK-REPORT rest on tools and titles.
5. **The only git-derived item in the window's records** is STAGE-EVENTS row 11 (the commit time 17:49:31Z, read with git log -1) together with row 13 (the deviation). §8.195 cites neither.
6. **Not verified (not allowed):** `INCLUDED-CORPUS.tsv` (F0422, L3, L112) and `SOURCE-SIMILARITY.tsv`. Both are files on disk, and neither is git history.

I ran no git command.

---

**Files opened**
- In the C201 review folder:
  - `BRIEF-W1-STEP2.md`
  - `STEP1-INVENTORY-W1.md` (spot-read and sha256)
  - `W10-DEPENDENCY.md`
  - `WINDOW-NOTES.md`
  - `CHECK-REPORT.md`
  - `STAGE-EVENTS.tsv`
  - `COPY-LIST-STEP2.txt` (as input to the copy loop)
- `06-theory/manuscript/chapter_08/08.195-…md` (whole)
- Rows and extracts by line number or grep:
  - `08.00-index.md` (L1–12 attempted, L203–210)
  - `THEORY-MAP.md` (L1–10, L160, L369)
  - `chapter_08/TODO.md` (L22–24)
  - `08.99-change-log.md` (grep only)
  - `08.194-…md` (grep; L48, L52–53)
  - `08.192-…md` (L19, L29; grep)
  - `08.193-…md` (grep)
  - `08.188-…md` (grep; L42)
  - `08.143-…`, `08.134-…`, `08.191-…`, `08.142-…`, `08.184-…`, `08.189-…` (grep)
  - `08.147-…` (grep returned nothing; not opened)
  - `chapter_02/02.00-index.md` (grep); `02.08-scope-silence-and-three-valued-applicability.md` (grep)
  - `06-theory/CONCEPT-REGISTER.tsv` (four rows)
  - `SUMMARIES/THEMES.md` and `BOOK-OUTLINE.md` (grep, no hits)
- Settlements in `06-theory/manuscript/review/`:
  - `CONSOLIDATION-S0685-S0723/SETTLEMENT.md` (whole)
  - `C200-S0721-S0723/SETTLEMENT.md` (L1–60)
  - C196, C197, C198, C199 settlements: line counts only, not read
- Sources:
  - S0723 (`…/20260826-113213_lord-lens-infinite-knowledge-space.md`): L29–33 only
  - S0724–S0730: read whole in step 1; not reopened
- `CORPUS-ALLOWED.tsv`: grep only
- `tmp/tools/inbound_citations.py`: L1–40
- Scratch copy of the 381 files on the copy list, under `…/scratchpad/c201w1/`

**Commands and searches**
- `wc -l` and `sha256sum` on the step-2 object files (one failed for the missing `SHA256-STEP1-W1.txt`)
- `cat -n` of W10, WINDOW-NOTES and STAGE-EVENTS
- `sed -n` and `grep -n` on the index, map, TODO and change log for 8.195/C201
- `grep -n` for index rows 8.188–8.194 and filenames 142/143/147/184/134/189/191/190
- Targeted `grep -n -o` phrase checks in §8.188, §8.192, §8.193, §8.194, §8.143, §8.134, §8.191, §8.142, §8.184, §8.189 and §2.8.8
- `grep -F` of CON-0080, CON-0083, CON-0098 and CON-0156 in the register; `grep F16` in the map
- `grep` for 8.195/C201 in THEMES and BOOK-OUTLINE
- `grep` for S0719, S0723 and S0725 in the allowed list
- `sed -n 29,33p` on S0723
- The copy loop over `COPY-LIST-STEP2.txt` into scratch (per file, no glob)
- `python3 -I inbound_citations.py --root <scratch> "§8.195 C1" "§8.195 C2" "§8.195 C3" "§8.195 C4"`, with output summarised by grep and awk
- A token search of §8.195 for git, time and perspective words

There was no git command, no glob over corpus or book folders, no recursive search, no outside service, and no edit in the repository.
