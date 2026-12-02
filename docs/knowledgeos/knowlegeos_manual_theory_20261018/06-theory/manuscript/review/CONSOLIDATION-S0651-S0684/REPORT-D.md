CONSOLIDATION S0651–S0684: REPORT D

## 0. Starting-context disclosure (D-T1)

| Item shown to me | Used? |
|---|---|
| The user's global CLAUDE.md (model IDs, SDK notes), the project CLAUDE.md (voting-platform overview) and the project `.claude/CLAUDE.md` (EP process, DDD rules, session and commit rules) | Not used, except the read-only stance they share with my role. I wrote no session log, plan or commit. |
| Git status snapshot (branch election-flow-updated, many modified and untracked files) | Not used. |
| Recent commit subjects ("consolidation S0651–S0684 frozen copy / access record / brief check", "v1.6 fourth correction round …") | Seen. They tell me only that the copy and access record exist. Not used for content. |
| Agent system prompt (independent reviewer, read-only), the dispatch message, the attribution reminder, MCP server instructions | The system prompt and dispatch were used for scope and access limits. The other two were not used. |

## 1. Summary (15 lines)

1. All four sections, their index rows, change-log rows, THEORY-MAP L354–357 and T4-07 were read in full, and the claims were checked against the nine sources and the homes they cite. No critical or high finding.
2. 21 normal findings. Most are dropped home qualifiers: §8.178's "relative to the regimes listed" (D-02); §8.143 C1's divergences (D-03); §8.178 C2's "a divergence for the class" (D-04, D-05, D-06); §8.142 C1's "for identity and D's fields" (D-07); "in form" (D-08); a truncated quotation of §3.10 (D-20).
3. There are stale THEORY-MAP pointers. "L488/L501/L503" now hold other text; the candidates sit at L496/L509/L511 of the copy. This affects §8.180, map L354 and T4-07 (D-01, D-19).
4. Form and lineage: every Across paragraph holds lineage readings, and three of them cite book homes (D-10). (A)'s lineage in §8.183 sits outside a Lineage bullet (D-11). "One voice" in §8.180 C4 is stronger than C2's settled wording (D-12).
5. Window IDs are cited as homes in §8.183 (D-13). Window administration appears in the section headers (D-14).
6. A homonym: D's fixed rules are called "a regime" (D-15). One [Ded] has a missing premise (D-16). Two "What does not hold" entries do not match their claims (D-17, D-18).
7. Coverage: one omission bears on theory. S0656 (B)'s richer-substrate hypothesis, an input to the topic of §8.178, is not recorded (D-09). There is also one missed attribution tension in S0662 (D-21). The other omissions are minor. No theory was lost by the reconstruction form.
8. Part A: 217 flags. Of the 90 at locations in my scope, 1 is confirmed (the V flag on §8.181 C3). 110 flags at locations outside my scope look like false alarms on the excerpt alone. 17 SUMMARIES flags were not judged. The tool found 1 of the 8 drops I found by hand.
9. T4-07 correctly records S0651 as read and leaves the assessment to Ch. 4. But its pointers are stale, its text sits in the wrong column, and the Ch. 0 §0.3 half of the pointer is not tracked.
10. The quote checker found no anchored quotations in the four sections, so it verified nothing. I hand-checked about 45 quoted lines in seven of the nine sources. All matched.
11. Role tags were checked against the W8 criteria and the tie and split rules. No wrong tag found.
12. Independence: this is process independence only (a separate session, blind to D2 and the other reports). Independence of judgement is not shown.

## 2. Findings

All findings: severity normal. "Settle." = settlement text; "Draft" = draft text; "Rec." = the reconstruction subsection (§8.18n.2); "Claims" = the claims.

| ID | Section | Finding | Evidence | Correction | R3 lines | Window · source · text · location | Class · role, tag right? |
|---|---|---|---|---|---|---|---|
| D-01 | §8.180 C2 L42, .4 L74, Refs L98; THEORY-MAP L354; T4-07 | "THEORY-MAP L488" (and T4-07's L501, L503) point to other text in the copy. L488 is the "candidates, not defects" note; L501 is empty; L503 is "Binding". The candidates are at L496, L509 and L511. **The pointer is stale; no content is missing** (REVIEWER-NOTE item 7). | `grep -n "S0651 L549…" THEORY-MAP.md` → 496, 509, 511 | Cite the map line by its content, or by L496/L509/L511 | `inbound_citations "THEORY-MAP L488"`: 0 claim lines. The occurrences found by search (§8.180 L42, L74, L98; map L354; T4-07 L15) → corrected | C186 · S0651 · Settle. (W-14) · Claims · other · record, ✓ |
| D-02 | §8.180 C1 L35 | Restates §8.178 as "an intersection of regime requirements is not sufficient for placement, whether it is necessary not shown either way (§8.178, I48)". This drops the home's "in the book's sense of candidate (… not yet adopted)", "relative to the regimes listed" and its [Ded] label. | §8.178.6 L66; §8.178 L44 | Carry "relative to the regimes listed, in the book's sense of candidate [Ded]" | §8.180 C1: 12 claim lines (index L200, change log L303, §8.184 L52, §8.185 ×4, §8.186 ×4, map L359). They cite the surmise/closed-element point → unaffected. 23 concept and 72 section-only lines → unaffected | C186 · S0652 · Settle. (W-02) · Claims · dropped qualifier · viewpoint ✓ |
| D-03 | §8.180 C2 L50 | Cites §8.143 C1 as "in direction with regimes over one record" without its divergences for the class (U2) and, conditionally, for standing. | §8.143 C1 header L61 | Add "a divergence for the class (U2) and, conditionally on CE's placement, for standing" | §8.180 C2: 31 claim lines. They cite lineage, the four-way distinction, or T4-07 → unaffected. T4-07 → corrected under D-01 | C186 · S0651/S0652 · Draft · Claims · dropped qualifier (carried) · viewpoint ✓ |
| D-04 | §8.180 C3 L58 | "in direction … with evaluation in a regime (§8.178 C2)". The home holds "its evaluation in a regime **a divergence for the class (U2)**". | §8.178 C2 header L34 | Carry the divergence | §8.180 C3: 0 claim lines; 85 section-only → unaffected | C186 · S0652 (C) · Draft · Claims · dropped qualifier / home misapplied · viewpoint ✓ |
| D-05 | §8.183 C3 header L50; index L198; map L357 | "justification as a relation in form with evidence entries, its evaluation in a regime (§8.178 C2)" drops "a divergence for the class". The body (L51) keeps it. | as D-04 | Restore it in the header, index row and map line | §8.183 C3: §8.184 L51, L53, L59 cite the epistemic/normative split → unaffected. Index L198 and map L357 → corrected | C189 · S0662 (D) · Settle. (W-10) · Claims · dropped qualifier · viewpoint ✓ |
| D-06 | §8.183 C4 header L59, body L62 | "derived content knowledge a regime's, a rival within the line (§8.178 C2; §8.147 C1)" omits §8.178 C2's "a divergence for the class (U2) and, conditionally on CE's placement, for standing". | §8.178 C2 L34 | Carry the divergences | §8.183 C4: 20 claim lines. §8.184 L33–34, §8.186 (L52) and map L358/L360/L361 restate "agreed for storage only" → **reassess** (outside my scope). The others → unaffected | C189 · S0662 (E) · Settle. (W-03) · Claims · dropped qualifier · viewpoint ✓ |
| D-07 | §8.181 C1 L29 | "a new act … leaving earlier entries in place (§8.142 C1)". The home agrees "in form for identity and D's fields". A tombstone drops content. | §8.142 C1 L69; §8.143 C1 body | Add "for identity and D's fields" | §8.181 C1: §8.182 L25, L26, L34, L42 and §8.183 L28 → unaffected | C187 · S0654 · Draft · Claims · dropped qualifier · viewpoint ✓ |
| D-08 | §8.181 C3 header L50; title; index L196; map L355 | "its non-injective case **is** the ambiguous case of recoverability as identification". The body's verdict is "*in form*" (L52). | L52 | Insert "in form" | §8.181 C3: §8.182 L27 already says "in form". §8.182 L28, L32, L33 and §8.183 L37, L38 → unaffected | C187 · S0656 (C) · Draft · Claims · dropped qualifier (tool V flag confirmed) · device ✓ |
| D-09 | §8.181 C3 / .4 | S0656 (B) L917–921: "The Kernel might preserve a richer substrate (observations, provenance, context, justification) from which different regimes project different decompositions" ("a research hypothesis"). Not recorded. It restates S0652 L940–948, which §8.180 C1 recorded as reaching the topic of §8.178. §8.181.4 names only S0655. | S0656 L917–923 | Record it as a restatement within the line, reaching the topic of §8.178 as input | as D-08 → unaffected | C187 · S0656 (B) · Draft · Claims and .4 · other (contribution not integrated) · application |
| D-10 | §8.180.2 L24; §8.181.2 L16, L24; §8.182.2 L21; §8.183.2 L24 | The Across paragraphs hold lineage readings: "not shown independent of the S0526–S0645 line", "one conversation's files", "(A) … not independent of it", "(lineage: C1)". Three of them cite book homes (§8.176, §8.178, §8.180 C2, §8.181). §8.181.2 L16 grants itself an exception ("except where a tension … is recorded") that Rulebook §2 step 1a does not have. | Rulebook v1.5 §2 step 1a, "Across" | Move the lineage readings and homes into each section's Lineage bullet | Rec. only; no claim lines | C186–C189 · none · Draft (part Settle. W-13) · Rec. · other (lineage outside its bullet) |
| D-11 | §8.183 C1 header L28; .2 L24 | (A)'s lineage ("not independent of the line") is stated only in the header and in Across. C1's Lineage bullet (L35) covers (B)–(E) only. The evidence is S0662 L370–372 ("All problem statements, distinctions … are from user's analysis") and the per-item tags. These support dependence for the distinctions, but see D-21. | S0662 L363, L370–372 | Add a Lineage bullet for (A) that states its evidence | §8.183 C1: 17 claim lines → unaffected | C189 · S0662 (A) · Settle. (W-13 moved only part) · Claims and Rec. · overstated lineage / outside bullet |
| D-12 | §8.180 C4 L69 | "one voice with S0651 and S0652 (B)" sits outside a Lineage bullet and is stronger than C2's settled "not shown independent; a presumption of shared lineage". | C2 L41 | "not shown independent; a presumption of shared lineage (C2)" | §8.180 C4: 29 claim lines. They cite the method divergence or κ → unaffected | C186 · S0653 · Draft · Claims · overstated lineage |
| D-13 | §8.183 C4 L60, L66; .4 L72 | Window records cited as homes: "(C188 X-2)" for "D's own rules are fixed and versioned by u" (the home is §8.168 C2); "(§8.182 C1; C188 W-04)"; "(C186 W-02)". | Rulebook §4 ("Sections cite sections, never window IDs, as homes") | Cite §8.168 C2 and §8.180 C1. Keep at most a provenance tag | as D-06 → unaffected | C189 · S0662 (E)/(D) · Settle. (W-07, W-09, W-12) · Claims · other |
| D-14 | Headers of §8.180–§8.183; §8.182 L45; §8.183 L34, L35, L67 | Window administration in the sections: §8.180's note on read stamps; drafting history in §8.181–§8.183 ("drafted while … in review", "cited as drafts and re-read", "title restated"); similarity figures ("Low textual overlap (WINDOW-NOTES)", "100% containment, SOURCE-SIMILARITY"); "(Added at settlement)", "(Moved from 8.183.2 at settlement)". §8.180 L3 also cites "§2 step 3a (1)" ("a repetition is read in full") as the reason L1399–1897 were *not* re-read. | Rulebook §4 | Move these to the review folders. Cite §2 step 3a (4) (exact copy counted once) | none | C186–C189 · none · Draft and Settle. · headers and Claims · other |
| D-15 | §8.182 C2 L39 | "D's own rules are 'fixed and versioned by u' (§8.168 C2), **the book's existing form of identifying a regime** for its own rules". §8.143 C1 holds the sources' "regime" to be a homonym of D's fixed rules. | §8.143 C1 body ("The sources' 'regime' is a homonym of these fixed rules") | "D's own rules, which are not a regime (homonym, §8.143 C1), are identified by u" | §8.182 has no claim-level inbound lines checked. Index L197 and map L356 ("D's own rules identified by u") → unaffected | C188 · S0659 · Settle. (W-02) · Claims · homonym misread · viewpoint ✓ |
| D-16 | §8.183 C4 L64 [Ded] | It concludes that "error enters … only through a wrong extracted fact or a non-monotone closure" without stating the definition of error (C2 premise (iii): an extracted element not in K_t^*) as a premise. | L43, L64 | Add premise (iv), the definition of error from C2 (iii) | as D-06 | C189 · S0662 (E) · Settle. (W-11) · Claims · derivation missing a premise · supporting (no sub-type) ✓ |
| D-17 | §8.180.6 L89 | "That κ is well posed as S0653 states it" does not hold. The challenge (L79) concedes "the claim says 'under-specified as stated', not 'ill-posed'". The entry is worded more strongly than its claim. | L64, L79, L89 | "That κ, as S0653 states it, can be solved or checked …" | §8.180 C4 → unaffected | C186 · S0653 · Settle. (W-01) · Claims · other ("What does not hold" too strong) |
| D-18 | §8.183.6 L86 | It refutes "that uncertain facts alone make the closure's extracted state differ from the ideal one **by error** (S0662 L3016–3060)". The source says only that K̂_t ≠ K_t^* "may occur" because the facts are "incomplete or uncertain" (L3050–3058). It does not say "error". | S0662 L3050–3058 | Restate as a clarification of the source, not a refutation of it | as D-06 | C189 · S0662 (E) · Settle. (W-11) · Claims · home misapplied / source narrowed |
| D-19 | ch. 4 TODO T4-07 L15 | The update text sits in the "Issue type" column, so the row's issue type is lost. The pointers are stale (D-01). §8.180 C2 sends the Ch. 0 §0.3 placement to "those chapters' rotation (T4-07)", but T4-07 is Ch. 4's row and does not mention Ch. 0. Whether Ch. 0 tracks it was not checked: its TODO is not on my list. | T4-07; §8.180 C2 L42 | Put the text in the Status column, fix the pointers, and name where Ch. 0 §0.3 is tracked | see D-01 | C186 · S0651 · Settle. (W-14) · TODO · other |
| D-20 | §8.180 C4 L62 | Quotes §3.10 L42 as "a notation slip, not two concepts". The home reads "**Part of** the S2/S3 difference is therefore a notation slip, not two concepts". | §3.10 L42 | Quote the sentence whole | as D-12 → unaffected | C186 · S0653 · Draft · Claims · dropped qualifier (truncated home quotation) |
| D-21 | §8.183.2 (A) | Missing from the reconstruction: (A) tags the measure-space model "[User's analysis]" (L363), while (B) treats it as the tool's drift from "what you have actually established" (L428). The tags are blanket, which weakens them as evidence for D-11. | S0662 L363, L428 | Record the tension in the reconstruction | none | C189 · S0662 · Draft · Rec. · other (coverage) |

**Checked and sound:** the [Ded] proofs in §8.180 C1 (surmise), C4 (κ; smallest ⇒ inclusion-minimal), §8.181 C2 (removal test), §8.182 C2 (reproducibility) and §8.183 C4 (explosion, conditional). The evidence classes in §8.183 C2 (§9.18 L69 "not attested"; L70 U). The CON-0156 restrictions in §8.182 C1 and §8.183 C4. The method divergences in §8.180 C4, §8.181 C2 and §8.183 C1. The sources' own grades are kept in every case.

## 3. Coverage against the inventories

| Inventory item | Status | Loss of theory |
|---|---|---|
| C186 S0651 1–14 | covered | — |
| C186 S0651 15 (the operation (H, O) → K_t^A; Knows a separate, later step, L876–908) | missing in detail; the theme is covered by C2 and C4 | none |
| C186 S0652 1–15 (copy, surmise, granular, "finite", weakens, belief, projection) | covered | — |
| C186 S0653 1–12 | covered | — |
| C186 S0653 13 (order by timestamp) | covered as "order not shown" [Int] (C2 lineage) | none |
| C186 cross-table: "Knowledge is a state" against Φ deciding | missing | low |
| C187 S0654 1–14 | covered | — |
| C187 S0654 14 (E and 𝓔 close) | missing | none |
| C187 S0655 1–15 | covered | — |
| C187 S0655 16 (L1129 against L1112) | justifiably excluded [my judgement]: "a subset within" a space is not "equal to" it | none |
| C187 S0655 16 (H_≤t undefined, L1088) | missing | low (analogous to 𝓕_t^A, which is recorded) |
| C187 S0656 1–9, 11–15 | covered | — |
| C187 S0656 10 (B's research hypothesis, L917–921) | **missing** | yes, an input to the topic of §8.178 (D-09) |
| C187 S0656 13 (assumes monotone observations) | missing | low |
| C188 S0659 1–12, 14–15 | covered | — |
| C188 S0659 10 (the inclusion at L378 assumes no information is withdrawn) | partly covered | low |
| C188 S0659 13 (the four verbs mapped to the properties [I]) | missing | none (reviewer's [I]) |
| C189 S0662 1–14 | covered | — |
| C189 S0662 11 (question types Q_f/Q_n/Q_u; "answerability requires justification traceability" in the claims) | missing | low |
| C189 S0662 15 (speculation rows: the evolution equation, four spaces) | missing; the table is recorded in .5 | none |
| C189 S0662 15 [I] (attribution inconsistency) | **missing** | low (D-21) |
| C189 S0663 1–9 | covered (counted once) | — |
| C189 S0663 8 [I] (the example does not exercise the comparison step) | missing | none |

## 4. Reconstruction subsections (task 3)

- **Faithful to the sources:** yes. About 45 quoted lines were checked in S0651, S0652, S0653, S0654, S0655, S0659 and S0662; all matched. S0656 was opened only at L912–924 to check D-09, and S0663 was not opened (§10). The "weakens" list (S0652 L873–883) and the tensions (granular, "finite", R and Φ reuse) are stated correctly.
- **Free of book homes:** no. See D-10: book homes in three Across paragraphs, and lineage readings in all four.
- **Window administration:** in the headers and in a few claims (D-14).
- **Theory lost by the form:** none found. The one omission found (D-09) is in the claims, not caused by the form.

## 5. THEORY-MAP L354–357 (task 4)

- **L354:** restates §8.180 with no result added and no qualifier dropped. But its "the L488 pointer's source" is stale (D-01).
- **L355:** restates §8.181. It inherits the dropped "in form" (D-08).
- **L356:** restates §8.182 with no result added and no qualifier dropped.
- **L357:** identical to index row L198. It inherits D-05.

## 6. Qualifier check

**By hand first** (index rows L195–198, map L354–357, the four titles):
- drops found in the index and map: D-05 (L198, L357) and D-08 (L196, L355);
- drops found in the bodies: D-02, D-03, D-04, D-06, D-07, D-20;
- no others.

**Part A: tool flags** (217: H 23, V 2, R/C 192)

| Flag(s) | Disposition | Reason |
|---|---|---|
| H, §8.180: C1 ×3, C2, C3, C4 ×3 | false alarm | The qualifiers are present in plain body text (L31, L35, L42, L56, L58, L65, L67 "not identified"), not in italic verdicts |
| H, §8.181: C1, C2 ×3, C3 | false alarm | Present in plain text at L31, L42, L43, L51 |
| H, §8.182: C1 ×5, C2 ×2 | false alarm | Present at L29, L30 and L40 |
| H, §8.183: C2, C3, C4 | false alarm | Present at L46, L51 and L63 |
| V §8.180 C1 (L36, convergence "in form") | false alarm | The item is absent from the header: an omission, not a drop |
| V §8.181 C3 (L52, "in form") | **confirmed** | D-08 |
| R/C at locations in my scope (65): index L196–197; map L355–357; §8.181 L1, 28, 33, 43, 44, 50, 53, 57, 63, 73; §8.182 L25–28, 30, 32–34, 42; §8.183 L28, 34, 37, 38, 66, 72 | all false alarm | Each line cites the claim for another part of the segment (lineage, method divergence, κ, the copy, CON-0156's case), or paraphrases it ("for the class" for "for the evidential class"). No restated segment lacks its key |
| R/C at locations outside my scope: §8.184–§8.187 (88) and map L358–361 (22) | false alarm, provisional | Judged on a 260-character excerpt of each line only. They cite the method divergence, "which holds not shown", "agreed for storage only" or "[Int], as settled". Left to E/E2 and the integration |
| R/C in SUMMARIES/08 L386–389 (17) | not judged | Outside my scope; the excerpt shows only the line's opening |

The tool found 1 of my 8 hand-found drops (D-08).

**Part B: body sentences of each qualified claim**

| Claim | Body sentence (quoted, shortened) | In / out |
|---|---|---|
| §8.180 C1 | "*Agreed, refined:* … S3 is the union-closed case" | inside |
| | "*Agreement in direction* … for a discrete record and for measures outside D" | inside |
| | "*in direction* with 'Kernel preserves; regimes reason' … divergence … conditionally …" | inside |
| | "*holds;* that this 'weakens' it is stronger" | inside |
| | "*in form* with recoverability … for its model" | inside |
| | "an intersection … not sufficient for placement, whether it is necessary not shown either way (§8.178, I48)" | **outside** (D-02) |
| §8.180 C2 | "*not shown independent; a presumption of shared lineage*" | inside |
| | "*Within D:* none of the four is recorded … conditionally on CE's placement" | inside |
| | "*agreed* with the three senses" | inside |
| | "*Agreement in direction:* … a recorded act" | inside |
| | "*agreed in direction;* D has no kind …" | inside |
| | "*in direction* with regimes over one record (§8.143 C1)" | **outside** (D-03) |
| | "*in direction* … a divergence for the class …" (the layered model) | inside |
| §8.180 C3 | "*Agreement in direction:* … no 'believes' field" | inside |
| | "(§8.103 C1, in form)" | inside |
| | "*Asserted, when, by whom:* in form" | inside |
| | "in direction … with evaluation in a regime (§8.178 C2)" | **outside** (D-04) |
| | "*Accessible:* in form … conditional on a read rule" | inside |
| | "*In part.*" | inside |
| §8.180 C4 | "*Two senses under one symbol* [Int] … not decided" | inside |
| | "*Agreed:* … `Knows` is open" | inside |
| | "*under-specified as stated* … *in form* with §9.19.8" | inside |
| | "*a divergence in method* … conditionally …" | inside |
| | "*agrees in direction*" | inside |
| | "*agreed in direction* … not identified" (the lenses) | inside |
| | "one voice with S0651 and S0652 (B)" | **outside** (D-12) |
| §8.181 C1 | "*agreed in direction* … *Refinement*" | inside |
| | "a new act … leaving earlier entries in place (§8.142 C1)" | **outside** (D-07) |
| | "*agreed in form* … *for identity and D's fields only*" | inside |
| | "in form for Req's core, given recorded versions …" | inside |
| | "*not adopted*" | inside |
| §8.181 C2 | "*Agreed in direction, a restatement*" | inside |
| | "*agreed:* … neutrality not shown" | inside |
| | "*only for sufficiency relative to Req and stated inputs*; … not shown unique" | inside |
| | "*under-specified as stated* … *in form*" | inside |
| | "*it does not follow in the book's sense of candidate*" | inside |
| §8.181 C3 | "*agreed in direction* … measures stay outside D" | inside |
| | "agreed in direction for measures outside D" | inside |
| | "*in form* with recoverability … *only* 'cannot tell'" | inside (the header is out: D-08) |
| | "for one model only [Int]" | inside |
| | "*no counterpart in D* [Int]" | inside |
| §8.182 C1 | "*agreed in direction*" ×2 | inside |
| | "*in form*" | inside |
| | "*in direction* for keeping both, for content" | inside |
| | "agreed in direction only for truth … conditionally" | inside |
| | "*not necessarily* CON-0156's case" | inside |
| §8.182 C2 | "as written it constrains nothing" | inside |
| | "whether a given extraction meets the requirement is not shown" | inside |
| | "*In direction,* for standing" | inside |
| | "the book's existing form of identifying a regime" | **outside** (D-15, homonym) |
| | "(§8.142 C1, agreed in form there for identity and D's fields only)" | inside |
| | "*A refinement*" | inside |
| | "One adviser line by presumption" | inside |
| §8.183 C1 | "*agreed in direction*", "*in direction*" (×3) | inside |
| | "*not shown;*" | inside |
| | "*A divergence in method* … conditionally" | inside |
| | "*not shown independent*" | inside |
| §8.183 C2 | "*in direction* with … §3.10 C8 … *Not shown independent*" | inside |
| | "*cannot express a wrong extracted element*" | inside |
| | "*in form* with U … only for zero evidence" | inside |
| | "*in direction* … only for truth … conditionally" | inside |
| §8.183 C3 | "*in direction* with … evidence from standing" | inside |
| | "in form with evidence entries, … a divergence for the class" | inside (the header is out: D-05) |
| | "*agreed in direction*" (×2) | inside |
| §8.183 C4 | "*in direction* … for standing" | inside |
| | "(C188 X-2)" | outside the rule (D-13) |
| | "*agreed for storage only*" | inside |
| | "a rival within the line, D holding standing and no knowledge (§8.178 C2 …)" | **outside** (D-06) |
| | "[Ded, conditionally] … only under (i) and (ii)" | inside |
| | "*agreed in direction*" | inside |

## 7. Checklist (REVIEWER-NOTE item 11)

| Claim | Missed home / overstated lineage / other | Evidence |
|---|---|---|
| §8.180 C1 | home qualification dropped | D-02 |
| §8.180 C2 | carried qualifier dropped | D-03 |
| §8.180 C3 | home qualification dropped | D-04 |
| §8.180 C4 | overstated lineage; truncated quotation; ".6" too strong | D-12, D-20, D-17 |
| §8.181 C1 | carried qualifier dropped | D-07 |
| §8.181 C2 | none (the §8.142 C1 qualifier is carried; the method divergence is marked) | L43 |
| §8.181 C3 | dropped "in form"; contribution not integrated | D-08, D-09 |
| §8.182 C1 | none (§8.143 C1's divergences carried; CON-0156 restricted; evidence material kept apart from the entry) | L29–31 |
| §8.182 C2 | homonym ("regime") | D-15 |
| §8.183 C1 | lineage outside its bullet | D-11 |
| §8.183 C2 | none (evidence classes correct) | L46 |
| §8.183 C3 | home qualification dropped in header, index and map | D-05 |
| §8.183 C4 | home qualification dropped; window ID as home; missing premise; ".6" | D-06, D-13, D-16, D-18 |

## 8. R2 (`--scope 08.180-08.183`): 0 tier A/B/C; 132 tier D, each judged

**Explained: ordinary English, used in its ordinary sense** (119):
looser, research-framework, doubted, examine, grown, posit, intend, solvable, loosely, allowing, constraining, unable, repeating, restrict, summarise, posited, satisfying, widening, layering, observational, solved, informative, withdrew, believed, likewise, clarification, downgrade, introduce, layered, recognise, argue, long, following, reused, turned, comparing, binary, reaching, typing, refined, needing, lesson, intended, express, granted, refer, lets, agreeing, stamp, contradictory, warn, weaker, ones, legitimate, latent, repeated, answering, minute, worked, available, ideal, estimate, draw, extracted, unique, tags, relevant, necessarily, adding, allow, minimum, textbook, smallest, past, judgement, resolve, holding, restatement, merely, finite, qualified, quote, strongest, derive, produced, placed, reliability, material, exclude, necessity, beyond, define, restate, until, probability, plain, come, reached, place, changed, still, because, keep, agree, approximation, equation, characteristic, correspondence, equivalent, equivalence, minimisation, computable, measure-space, monotonicity, classical, soundness, inverse, union-closed, time-indexed.

**Stemmer fragments of ordinary words** (5): clashe, discusse, replie, mathematic, four-way.

**Book or rulebook terms used as defined** (8):
- recoverability (§8.133 C2);
- retention (§8.170 C1);
- interlocutor (defined in each section's note);
- under-specified (defined in §8.180 C4);
- surmise (the textbook's term, reconstructed in §8.180.2);
- falsifier (Rulebook §2);
- device (W8);
- latent (reconstructed in §8.180.2).

No word needs a definition.

## 9. Other checks

- **R1:** 0 flags (254 rows).
- **Mechanical checks:** 588 references resolved, 0 unresolved, no duplicates.
- **Quote check:** 0 anchored quotations detected in the four sections. The check verified nothing; the quotations here use "(Lnn)" anchors, which the tool does not read.
- **Index rows L195–198 and change-log rows L298–301:** they match the sections. One observation: change-log L299's "§8.183 L35–36" are draft-time line numbers (now L34–35). This is a historical record, not a finding.

## 10. Coverage of sections

| Section | Read in full? |
|---|---|
| §8.180, §8.181, §8.182, §8.183 | yes |
| Index L195–198; change log L298–301; THEORY-MAP L354–357; T4-07 | yes |
| Corpus | not read whole: targeted line checks only. S0663 was not opened; its byte identity with S0662 is taken from the section and the inventory, not verified by me. |

**Out-of-scope observations, one line each:**
- §8.184–§8.187 restatements that cite §8.183 C4's "agreed for storage only" may inherit D-06 (for E/E2).
- The SUMMARIES flags were not judged.

## 11. Files opened and commands run

**Access deviations, disclosed:**
- (a) My first helper script resolved file names with `iterdir()` on the copy's `chapter_08/` folder, a directory listing over a book folder. I deleted its output and rewrote the script to resolve names through `08.00-index.md`. The listing was used only to map the tool's truncated names to §8.181–§8.187.
- (b) `ls manuscript/../SUMMARIES >/dev/null`: the path did not exist and nothing was listed.
- (c) The helper printed 260-character excerpts of the tool-flagged lines in §8.184–§8.187, THEORY-MAP L358–361 and SUMMARIES/08 L386–389 (all in the copy), for Part A dispositions only.
- Nothing in `00-access/` was opened. No working chapter, map, register, outline or SUMMARIES file was opened, and no git command was run.

**Files opened** (C = `…/06-theory/manuscript/review/CONSOLIDATION-S0651-S0684/`; L = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/`):
- C/COMMISSION-D.md, C/REVIEWER-NOTE.md, C/SCOPE.md;
- L/03-methodology/REVIEWER-INSTRUCTIONS.md, L/03-methodology/RULEBOOK-v1.5.md;
- L/06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md;
- review/C186-S0651-S0653/STEP1-INVENTORY-W1.md, C187-S0654-S0656/STEP1-INVENTORY-W1.md, C188-S0659/STEP1-INVENTORY-W1.md, C189-S0662-S0663/STEP1-INVENTORY-W1.md;
- copy (C/BOOK-UNDER-REVIEW/06-theory/):
  - manuscript/chapter_08/08.180-…, 08.181-…, 08.182-…, 08.183-… (whole);
  - 08.00-index.md (L193–199, plus greps for 23 rows);
  - 08.99-change-log.md (L296–302);
  - THEORY-MAP.md (L352–358, L7, L488, L501, L503, grep → L496, L509, L511);
  - manuscript/chapter_04/TODO.md (whole);
  - claim-header greps of §8.10, 8.35, 8.38, 8.93, 8.103, 8.106, 8.133, 8.136, 8.140, 8.142, 8.143, 8.147, 8.151, 8.152, 8.153, 8.166, 8.168, 8.169, 8.170, 8.171, 8.173, 8.176, 8.178;
  - §8.143 L61–76, §8.178 intersection greps;
  - chapter_03/03.00-index.md (grep), 03.10-spaces-nested-or-adjacent.md (L42, L176, C8 header);
  - chapter_09/09.00-index.md (grep), 09.18-evidence-in-the-record.md (L67–70, L111);
  - tool-flagged line excerpts per (c);
- corpus (`/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/phase_measure_theory/`), line checks only:
  - 20260825-224434_how-can-an-acquired-knowledge-state-be-represented-mathematically.md (S0651);
  - 20260825-224907_research-extraction-knowledge-spaces-[two outside authors' surnames elided].md (S0652, L750–800, 868–884, 940–948);
  - 20260825-225609_knowledge-is-not-merely-an-entity.md (S0653);
  - 20260825-225949_knowledge-is-temporally-situated-and-potentially-evolving.md (S0654);
  - 20260825-230151_what-should-the-knowledgeos-kernel-contain.md (S0655);
  - 20260825-231022_probability-becomes-more-fundamental.md (S0656, L912–924);
  - 20260825-231629_model-clarification-round.md (S0659);
  - 20260825-233107_knowledge-qualification-problem-research-framework.md (S0662);
- CORPUS-ALLOWED.tsv (fixed-string greps only; all nine paths "match").

**Commands** (from L; copy = `--root C/BOOK-UNDER-REVIEW`):
- `qualifier_check.py --root copy --section 8.180…` (it failed on the unpadded IDs) and then with `--section 08.180 08.181 08.182 08.183`;
- `mechanical_checks.py --root copy --files <4 sections>`;
- `corpus_quote_check.py <4 sections>`;
- `register_home_check.py --root copy`;
- `undefined_terms.py --root copy --no-corpus --scope` (it failed on file paths, then on 8.180-8.183; it ran with `08.180-08.183`);
- `inbound_citations.py --root copy` for "§8.180 C1/C2/C3/C4", "§8.181 C1/C3", "§8.183 C1/C3/C4", "THEORY-MAP L488";
- copy's `book_search.py --help` and `book_search.py "THEORY-MAP L488" "S0651 L549"`;
- `sed -n`, `grep -n`, `grep -F`, `wc`, `test -e`, `awk` and `cut` on the named files;
- `python3 -I` helper scripts in scratch (ctx.py), and `sed -i` on that scratch script only.

**Scratch outputs:** `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/de6a5b46-602e-4732-8085-afc6fb1aa4aa/scratchpad/cons-D/` (qualifier.txt, ctx.txt, ctx.py, homes.txt, home-headers.txt, mech.txt, quote.txt, r1.txt, r2.txt, r3.txt).

Nothing in the repository was edited, and nothing was sent to an outside service.
