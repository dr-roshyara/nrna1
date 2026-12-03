CONSOLIDATION S0651–S0684: REPORT D2

Reviewer D2, sections §8.180–§8.183, on the frozen copy. Rulebook v1.5, REVIEWER-NOTE, REVIEWER-INSTRUCTIONS.

Abbreviations: "copy" = /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0651-S0684/BOOK-UNDER-REVIEW. "lane" = /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018. Tool outputs are in the scratch directory /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/de6a5b46-602e-4732-8085-afc6fb1aa4aa/scratchpad/cons-D2/.

## 0. Starting-context disclosure (D-T1)

| Item shown to me | Used? |
|---|---|
| User's global CLAUDE.md (model IDs, SDK notes) | Not used. |
| Project CLAUDE.md and `.claude/CLAUDE.md` (PublicDigit process, DDD, plan/session/commit rules) | Not used for any judgement. Only the read-only posture overlaps with my brief. |
| git status snapshot (branch `election-flow-updated`, many modified and untracked files) | Not used. I opened none of the listed files. |
| Five recent commit subjects (consolidation S0651–S0684 copy and access-record commits, v1.6 correction round) | Not used. They tell me the copy was frozen. They carry no content. |
| Commit/PR attribution reminder, MCP server instructions, environment block | Not used. |
| Agent role prompt (read-only reviewer) and the dispatch message | Used for access limits and the task. |
| COMMISSION-D2, REVIEWER-NOTE, REVIEWER-INSTRUCTIONS, SCOPE | Used as binding. |

Process deviations I must disclose:
- My first Bash call listed the copy's top folder (`ls | head -50`). I also ran `wc -c` with glob patterns, which matched nothing.
- Later, a role-check command ran one `ls 08.103-*` glob inside the copy's `chapter_08`.
- Both break the no-glob / no-directory-listing rule. Neither opened a file outside my list. Both returned only names already known to me.
- Every lane tool carried `--root <copy>` from its first call.

## 1. Summary (≤15 lines)

1. No critical or high finding. 24 findings, all normal (F01 could be argued high). All are in text the windows settled.
2. Strongest content finding (F01): §8.182 C1 and §8.183 C4 map conflicting sources and "contradictory facts" only to §8.35 C4 (i-a). They miss the settled home for conflicting evidence on one item, the contested class (§9.18 L67; §8.143 C2; §8.154 C1; §8.173 C1).
3. Qualifier drops, found by hand: 6 distinct drops. The tool found 3 of them at the right site, plus 1 in part, and missed 2 (F03, F06).
   - F02: "in form" is dropped in §8.181 C3's header, title, plain-language, index row 196 and map L355.
   - F03: map L354 drops the class/standing divergence of the S0653 clause.
   - F04: the §8.181 title drops it for the kernel-hypothesis clause.
   - F05: the class/standing divergence is missing from the §8.183 C1 header, row 198 and map L357.
   - F06: "a divergence for the class (§8.178 C2)" is missing from the §8.183 C3 header, row 198 and map L357.
   - F07: "only for truth and for choosing a theory of knowledge" is dropped in row 197 and map L356.
4. Tool, my scope: 90 flags (57 R, 23 H, 8 C, 2 V). Confirmed 10, false alarm 80 (89%). The other 127 flags lie in sections and lines of reviewers E and E2 and are not judged here.
5. Derivation and "What does not hold" defects:
   - F09: §8.180 ".6" and its title say "not well posed". The body says "under-specified" and grants the rival.
   - F10: the second entry of §8.183 ".6" credits S0662 with a claim ("by error") it does not make.
   - F11: the §8.181 C2 [Ded] step "a necessary X is a member by definition" lacks a premise.
6. Anchors: THEORY-MAP L488, L501 and L503 are stale. In the copy they are L496, L509 and L511 (F08). T4-07 states correctly what §8.180 records of S0651 and leaves the assessment to Ch. 4.
7. Reconstruction subsections: no source misread found. Three kinds of defect.
   - Lineage and book homes sit in "Across" (F13).
   - Window administration sits in the header notes (F14).
   - Two small fidelity slips (F18).
   - Inside §8.183.2 the pointer "(C4)" is wrong (F24). The tool passes it.
8. Coverage: the 15 window items (S0651 6; S0652 5; S0653 4 of the 6 windows' items) examined show no distortion. Six minor omissions (F15). Whether any is a loss of theory is judged "minor" in each case.
9. Quote check: `corpus_quote_check.py` reported 0 found and 0 not found on all four files, so it checked nothing. About 120 quotations and anchors checked by hand against S0651–S0656, S0659 and S0662 (S0663 not opened); none misquoted.
10. R1 shows 0 flags. mechanical_checks.py shows 0 unresolved references of 588. R2 shows no word needing a definition.

Process independence: this report rests on my own reading of the copy and the allowed sources, in a separate session with no sight of reviewer D's report or the window reviews, so independence is of process and not of judgement.

## 2. Findings

Columns: ID · section · finding · severity · evidence · correction · R3 lines · window · source · settlement/draft text · reconstruction (R) or claims (C) · class · role and tag.

| ID | Section | Finding | Sev | Evidence | Correction | R3 (inbound lines, disposition) | Win | Source | S/D | R/C | Class | Role (tag right?) |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| F01 | §8.182 C1 ("Conflicting sources" L29, header); §8.183 C4 ("The closure" L63, "What is a fact" L66) | A vs ¬A from different sources is read only against §8.35 C4 (i-a). That home is about conflicting adoptions and rule items. §8.182 says "a conflict between two non-rule items is neither recorded nor reported … so S0659's weighing … is a regime's work", and its homonym note names only §2.3. The book already holds the home for conflicting evidence on one item: "conflicting evidence on one item is the contested class" (§8.154.1 item 3; §8.143 C2 'UNKNOWN lists'; §8.173 C1; §9.18 L67). `grep` on the four sections finds "contested" 0 times. Verdicts (both kept; weighing is a regime's) survive. The stated reason and the homonym note are incomplete. | normal (arguably high) | S0659 L225–289: I₁: A and I₂: ¬A are conflicting information; S0662 L2922–2962, L3164. | Add the contested class (derived, not stored) as the home for A/¬A on one item. Keep §8.35 C4 (i-a) for adoptions only. Add "dispute against the contested class" to the homonym note. | Inbound to §8.182 C1: §8.183 L60, L64 (unaffected), L66 (same fix); §8.184 L51, L60 (not mine); CON-0156 citers (42) unaffected | C188, C189 | S0659; S0662 (E) | §8.182: draft (unmarked); §8.183 L63, L66: settlement (W-08, W-09) | C | missed home (homonym: dispute against contested class) | C1 "the reply, record of the estate", mappings supporting/viewpoint: right |
| F02 | §8.181 C3 (header L50; plain-language L12; title L1; index row 196; map L355); body L52 | Header, title, plain-language and row say the non-injective case "is" or "holds the same case as" "the ambiguous case of recoverability as identification". The body says "in form with … recoverability as identification". The home says "recoverability as identification in form" (§8.133 C2 header). "In form" is dropped at five sites. Tool: V flag L52 only. | normal | §8.133 C2 header; §8.181 L52. | Restore "in form with" at the title, header, plain-language, row 196, map L355. | §8.182 L27 already states "in form" (consistent); §8.182 L28, L32, L33 and §8.183 L37, L38 cite C3 for other matter (unaffected) | C187 | S0656 (C) L1063–1101 | draft header; row and map at settlement | C | dropped qualifier ("in form") | (C) "record of the estate"; tag right |
| F03 | THEORY-MAP L354 (C186) | The S0653 clause ends "a kernel derived from a definition of knowledge a divergence in method (§8.147 C1)". §8.180 C4's header and row 195 add "and, for identifying knowledge, a divergence for the class (U2) and, conditionally on CE's placement, for standing (§8.143 C1)". Tool missed it. | normal | `sed -n 354p` of the copy's THEORY-MAP; §8.180 L61. | Add the class/standing divergence. | none (leaf line) | C186 | S0653 | settlement | map | dropped qualifier (carried divergence) | n/a |
| F04 | §8.181 title (L1) | The title says "the kernel derived as a minimal sufficient substrate, a divergence in method as §8.180 C4 holds, the minimum not shown unique". It drops the class/standing divergence that C2's header and row 196 carry. The tool flags it (8.181:1). | normal | §8.181 L1, L38. | Add "and identifying knowledge a divergence for the class (U2) and, conditionally on CE's placement, for standing". | none (title) | C187 | S0655 L674–694 | settlement (title restated) | C (title) | dropped qualifier | n/a |
| F05 | §8.183 C1 header L28; row 198; map L357 | The body says (Added at settlement, W-01): "identifying knowledge is a divergence for the class (U2) and, conditionally on CE's placement, for standing (§8.180 C4)". Header, row and map say only "a divergence in method". Item 11 requires the carried divergences to travel. | normal | §8.183 L34 against L28; row 198; map L357. | Add the divergence to the header, row 198 and map L357. | §8.184 L57 and §8.185 L50 cite §8.180 C4, not mine | C189 | S0662 (A), (B); S0662 L393, L801 | settlement | C | dropped qualifier | (A), (B) "record of the estate"; right |
| F06 | §8.183 C3 header L50; row 198; map L357 | The header says "justification as a relation in form with evidence entries, its evaluation in a regime (§8.178 C2)". The home says "… its evaluation in a regime a divergence for the class (U2; §8.144 C1; §9.18.8)". The body (W-10) carries "a divergence for the class", but header, row and map drop it. Tool missed it. | normal | §8.178 C2 header; §8.183 L51. | Restore "a divergence for the class" at header, row 198, map L357. | §8.184 L51, L53, L59 cite §8.183 C3 (not mine; E/E2 should check) | C189 | S0662 (D) L1842–1916 | settlement (W-10) | C | dropped qualifier | (D) "record of the estate"; right |
| F07 | Row 197; map L356 (restating §8.182 C1) | "'Preserve the evidence and history' in direction with 'Kernel preserves; regimes reason', a divergence for the class (U2) and, conditionally …". The header and §8.143 C1 say "agreement in direction for truth and for choosing a theory of knowledge". The two divergences travel; the "only for truth …" scope does not. The tool flagged "for truth" (confirmed) and "for the evidential class" (false alarm, carried as "for the class"). | normal | §8.143 C1 body; §8.182 L25. | Add "agreed in direction only for truth and for choosing a theory of knowledge". | none (leaf) | C188 | S0659 L313 | settlement | row, map | dropped qualifier | n/a |
| F08 | §8.180 (C2 header L40; L42; L74; L98); THEORY-MAP L354; chapter_04/TODO.md T4-07 (title, source cell) | "THEORY-MAP L488" (and T4-07's "L501, L503") are stale. The pointers (S0651 L549–586; S1524 L690; S0889 L612–650) are now at map L496, L509, L511 (+8, after C190–C193 window lines). The T4-07 source cell "S0651 (L488)" also reads like a source line. | normal | `grep -n "S0651 L549"` of the copy's THEORY-MAP gives L496. | Re-anchor, or cite by quoted text. | search "L488": hits in §8.180 ×4 and map L354 are this pointer. §8.136, §8.21, §8.92, §8.105 and others use "L488" for source lines (unaffected) | C186 | THEORY-MAP | draft; T4-07 settlement (W-14) | C | other (stale anchor) | n/a |
| F09 | §8.180 ".6" and filename/title | ".6": "That κ is well posed as S0653 states it … does not hold". The challenge text grants the rival "Φ exists but is unknown, so well posed but not computable" and says the claim is "under-specified as stated, not ill-posed". The entry and the filename ("…not-well-posed-without-its-criterion") are stronger than the claim. | normal | §8.180 L79 against L89. | ".6": "not shown well posed: under-specified as stated". | Inbound to §8.180 C4: 29 claim-level lines; none quotes ".6" | C186 | S0653 L110–146 | settlement (.6 replaced at W-01) | C | "What does not hold" stronger than claim | κ [Ded] under "application"; see F19 |
| F10 | §8.183 ".6" entry 2 | "That uncertain facts alone make the closure's extracted state differ from the ideal one by error (S0662 L3016–3060)". The source says K̂ ≠ K* "may occur" because available facts are "incomplete or uncertain". It does not say "by error". The [Ded] shows that error needs F̂ ⊄ F or a non-monotone closure. The entry names a claim the source does not make. | normal | S0662 L3014–3062; §8.183 L64, L86. | "That K̂ ≠ K* need arise from error: with F̂ ⊆ F and a monotone Cn, K̂ ⊆ K* (omission, not error) (C4 [Ded])". | none cite ".6" | C189 | S0662 (E) | draft (unmarked) | C | "What does not hold" stronger than claim / misattribution | n/a |
| F11 | §8.181 C2 removal test [Ded] (L44) | "Under the source's own definition … a necessary X is a member by definition, so 'becomes a candidate' is the source's own consequence". This needs a premise: reconstruction/sufficiency is monotone in the preserved set, and X belongs to the full substrate (S0655 L700–706). Without it, removing X from the full substrate S can fail while a smaller T lacking X succeeds. The sources themselves allow non-monotone extraction. It also needs "every" minimal sufficient set, since the minimum is "not shown unique" (T9-04). | normal | S0655 L674–724; §8.181 L44. | State the premise "reconstructibility monotone under supersets of the preserved information, within the full substrate" and say "every minimal sufficient subset". | inbound to §8.181 C2: 26 claim lines; §8.182 L30 and §8.183 L34 cite it for "necessity relative to a question is not placement" (unaffected) | C187 | S0655 | settlement (W-01) | C | derivation missing a premise | [Ded] subsumed under "application"; F19 |
| F12 | §8.181 C3 tension (ii) L23; C3 L52 | "Under the textbook's conditions the latent state is reached". The cited theorem, as quoted, is lim L_n(K₀)=1 (S0656 L658–674: "uncoverable"). §8.180.2 reports the same property as "a convergence property, not identity". "Reached" overstates convergence in the limit. | normal | S0656 L658–674, L929, L953; S0652 L573–610. | "converges (in the limit)". | none | C187 | S0656 (B) | draft | C | source's own grade raised (wording) | n/a |
| F13a | §8.180.2 Across; §8.181.2 Across and (vii); §8.182.2 Across; §8.183.2 Across and Tensions | Lineage sits in "Across", which the checklist forbids. The subsections state no book home is used, yet they cite homes: "in the folder of S0643 and S0645 (§8.176, §8.178)"; "not shown independent of the S0526–S0645 line (§8.180 C2, settled; §8.178)"; "(§8.180 C2; §8.181)"; "(lineage: C1)". | normal | The Across bullets. | Move to the claims' Lineage bullets. | n/a | C186–C189 | all | draft | R | lineage placed outside its bullet | n/a |
| F13b | §8.180 C2 header; §8.180 C4 "Access" (L69); §8.180.2 Across; §8.181.2 Across; §8.183.2 Across | Lineage is stated as fact where the settled form is "not shown independent; a presumption of shared lineage". The pieces: "one adviser line in one conversation" (header); "one voice with S0651 and S0652 (B)" (L69); "One conversation's files within twelve minutes … an extraction (S0652 (A)) and four replies"; "the same adviser line in S0654 … (A) and (C)"; "the same line as S0651–S0659". S0652 (A)'s provenance (a different format; session or tool not shown, per the window inventory) is assigned to "one conversation". The body of C2 is correctly qualified. | normal | S0652 L1–948 format against L1898–2665. | Use the settled form everywhere. | n/a | C186–C189 | S0652, S0654–S0656, S0662 | draft | C and R | overstated lineage | n/a |
| F14 | Header notes L3 of all four; §8.182 L45; §8.183 L60 | Window administration beyond sources, date, claims and R3 notes: "read stamps written in batches … (WINDOW-NOTES)" (8.180); "Drafted while C186 was in review (W9) … re-read against its settled text before C187's step 2 (carry)" (8.181–8.183); "L1399–1897 not re-read beyond the mechanical comparison (§2 step 3a (1))"; "Low textual overlap (WINDOW-NOTES)" in a Lineage bullet (8.182); "(C188 X-2)" (8.183 L60). Also review pointers "Window administration is in review/…". | normal | The cited lines. | Keep date, sources, copy facts, R3 notes. Move the rest to the window folder. | n/a | C186–C189 | n/a | draft and settlement | R and C | other (administration) | n/a |
| F15 | Coverage | Six omissions, each judged a minor loss of theory. See §3. | normal | §3 | See §3 | n/a | C186–C189 | S0651, S0655, S0654, S0659, S0662, S0663 | draft | R and C | missed home / other | n/a |
| F16 | §8.181 C1 | S0654's "world changed" cause is exactly CON-0156's case (§8.10 C2: "superseded, not disproven … for a world that changed after the finding"). The other three causes are not. CON-0156 and §8.10 C2 are not cited (grep: 0), whereas §8.182 C1 does cite them. "Evidence change" is mapped to "information change" without noting the §8.169 C1 homonym (material against entry). S0654's "interpretation" cause is left unmapped, though §8.143 C1 holds "semantic reference … no kind". | normal | §8.181 L29; §8.182 L31; §8.143 C1. | Add the CON-0156 boundary, the evidence-material note and the interpretation mapping. | §8.182, §8.183 inbound (unaffected) | C187 | S0654 L196–238 | draft | C | missed home / homonym unflagged | n/a |
| F17 | §8.181 C1 "Refinement" (L29) | "Within D, a change of evaluation is a new act (an adoption or a revocation) for standing … (§8.142 C1)". The home carries "for standing, conditionally on CE's placement" (§8.142 C1; §8.143 C1). The sentence is flat. It may not need the qualifier (an act is an act whoever evaluates). I cannot decide that from the copy. | normal (query) | §8.142 C1 header; §8.143 C1 body. | Either carry the qualifier or state why it is unneeded. | none | C187 | S0654 | draft | C | dropped qualifier (query) | n/a |
| F18 | §8.182.2; §8.182.1 item 3 | (a) "Five sources may conflict (A, ¬A, A at t₁, A changed at t₂)". The source defines five sources I₁–I₅ (database, document, image, human observation, AI analysis; L225–256) and then reuses I₁–I₄ as four example items (L257–274). (b) "revision, K₂ ≠ K₁ on contradictory evidence": the source says "may produce K₂ ≠ K₁" (L499–509), so the hedge is dropped. (c) Plain-language item 3 says the book "does not use its 'superseded, not disproven' rule here", while C1's body says "not necessarily CON-0156's case; where the world changed … it is". | normal | S0659 L225–274, L499–509; §8.182 L11, L19, L31. | Fix the three wordings. | none | C188 | S0659 | draft | R | other (reconstruction fidelity) | n/a |
| F19 | Role tags | The [Ded]s of §8.180 C4 (κ) and §8.181 C2 (removal test) carry no separate tag. They sit under "application". The [Ded]s of §8.180 C1, §8.182 C2 and §8.183 C4 are tagged "supporting (no sub-type fits)". The criteria file has no sub-type for a derivation about a source's own formula. | normal | Role file §2; the headers. | Tag alike, and ask whether a derivation sub-type is needed. | n/a | C186–C189 | n/a | draft | C | other (role tag inconsistency; criteria gap) | tags otherwise consistent with criteria 1–4 |
| F20 | `08.99-change-log.md` row 299 (L299) | "R3 §8.183 L35–36" does not match the present §8.183 lines (L35 is the Lineage bullet; L36 "Knowledge Space later"; the C187 R3 citations of §8.181 C2 sit at L34). Rows 298, 300, 301 anchors match. | normal | Row against §8.183 L34–36. | Re-anchor. | none | C187 | n/a | settlement | n/a | other (stale anchor) | n/a |
| F21 | §8.182 C1, C2 (kernel question) | Query on divergence in method. S0659 L600 reads the kernel from what must be preserved "so that Knowledge extraction can be repeated, challenged, revised and reconstructed". REVIEWER-NOTE item 11 names "reconstruct knowledge-bearing activity" as the form that diverges in method. §8.182 states only "in direction". But the same form is S0527 L588, which §8.143 C1 settled as "in direction / in form for Req's answers". So this is for the integration, not a correction. | normal (query) | §8.182 L44; §8.143 C1. | Integration to rule whether §8.182 C2 needs "a divergence in method". | n/a | C188 | S0659 | settlement | C | divergence in method missed (query) | n/a |
| F22 | `mechanical_checks.py` blind spot (see F24) | See F24 | normal | | | | | | | | | |
| F23 | Part B (see §6) | Part B marks "outside" six body sentences: (1) §8.180 C1 convergence in form; (2) §8.180 C1 information gain outside D; (3) §8.180 C3 "Observation → … → evaluation" agreement; (4) §8.180 C4 |κ| against inclusion-minimality [Ded]; (5) §8.183 C1 class/standing divergence (F05); (6) §8.183 C3 divergence for the class (F06). F02's body "in form" is inside, but the header, rows and map are outside it. Each is a header that omits something the body states. | normal | §6 | Add to the headers | n/a | | | | | | |
| F24 | §8.183.2 "Tensions" (L23) | "R_t is predetermined rules in (E) (L2705), after S0659's use of R (C4)". "(C4)" points to this section's own C4, which treats (E), not S0659's R. S0659's use of R is §8.182 C1. `mechanical_checks.py` resolves "C4" locally and reports 0 unresolved, so it cannot catch this. | normal | §8.183 L23 against L60; §8.182 L33. | "(§8.182 C1)". | none | C189 | S0659 | draft | R | other (wrong pointer) | n/a |

F22 only records that the mechanical tool cannot catch F24; it is not a separate finding. Genuine defects: F01–F21, F23 (a roll-up of header omissions), F24.

## 3. Coverage against the window inventories

Scope note: I compared the four inventories against §8.180–§8.183, reconstruction and claims. Items not listed are covered.

| Inventory item | Status | Loss of theory |
|---|---|---|
| C186 S0651 #2 six readings of "infinite Knowledge Space" | Reconstruction: covered (".2 six readings"). Claims: C4 uses only S0651 L84 for S2/S3. The six are not compared with §3.10's readings. | minor |
| S0651 #7 H-KST-3 domain/state pattern and "Kernel substrate = Q" | Reconstruction: covered. Claims: one clause ("layered model"). Q-as-kernel not separately assessed. | none (hypothesis) |
| S0651 #13 noise/luck "not the same question"; S0652 #14 | Reconstruction: covered. No claim. Home §8.178 C2 ("textbook's modal safety, ability and luck with no counterpart") not cited. | minor |
| S0651 #15 next question "what operation turns H and O into K_t^A" | Missing from the reconstruction (only "attack this model", L940). | minor |
| S0652 #1–#15, S0653 #1–#13 | Covered or justifiably excluded (base/atoms, skills, Bayes) | none |
| S0653 [I] inventory #13 (informal sense used again, not citing S0651/S0652) | Partly covered (C4: "the conversation itself separates them") | none |
| C187 S0654 #1–#15 | Covered. The cause "interpretation" is not mapped (F16). | minor |
| S0655 #3 Ω_D and Ω_E | Reconstruction only. Not compared with §3.10 senses. | minor |
| S0655 #11 open fork: subset, structured subset, state over a space | Reconstruction only. No claim, and no link to §8.180 C4 "Structure" or F24, §8.147 C3, the sibling home. | minor |
| S0655 L1129 against L1112 (inventory [I] tension) | Missing from the tensions list. | none |
| S0656 #1–#15 | Covered. | none |
| C188 S0659 #10 (accumulation at L378, "no information lost") | Partly covered (the ⊃ and ">" slips are noted; the accumulation consequence is not). | minor |
| S0659 #1–#15 | Otherwise covered. | none |
| C189 S0662 #15 and [I] (tags "[User's analysis]" against the adviser's attribution to the tool) | Partly covered (L372 tag reported; the attribution inconsistency is not recorded as a tension). | minor |
| S0662/S0663 #8 worked example (Nexus; S_t and F₁ identical, so the comparison step is idle) and the interlocutor's universal "you always get Knowledge by comparing" | Missing. The book reports the statement and the grade but does not test the "always" or note the idle comparison. Test case: F_{≤t} = ∅. | minor |
| S0662/S0663 #1–#14 | Otherwise covered. | none |

## 4. Qualifier check

### 4.1 Part A: dispositions (tool: 217 flags; my scope: 90)

Kinds: H header qualifier in no closing verdict; V verdict qualifier not in header; R restatement lacking key; C citation, check by hand. Of my 90: 57 R, 23 H, 8 C, 2 V. The other 127 (126 R, 1 C) lie in §8.184–§8.187, THEORY-MAP L358–L361 and the summaries: not judged by me.

| Flag(s) | Disposition | Reason |
|---|---|---|
| H, 23: §8.180 C1 (3), C2 (1), C3 (1), C4 (3); §8.181 C1 (1), C2 (3), C3 (1); §8.182 C1 (5), C2 (2); §8.183 C2 (1), C3 (1), C4 (1) | false alarm (all 23) | Each qualifier is present in the claim's body. ".6 What does not hold" lists failing entries only, and no rule closes every header qualifier there. |
| V §8.180 C1 "in form" (L36) | confirmed | Body states "in form with recoverability as identification … for its model". The header has no convergence statement (F23 item 1). |
| V §8.181 C3 "in form" (L52) | confirmed | F02. |
| R §8.181:1 ×2 (8.180 C4: conditionally, for the class) | confirmed | F04. |
| R index 197 and THEORY-MAP 356 "for truth" (×2, 8.182 C1) | confirmed | F07. |
| R index 197 and THEORY-MAP 356 "for the evidential class" (×2) | false alarm | Carried as "a divergence for the class (U2)". |
| R §8.183:28 ×4 (8.180 C4 conditionally and for the class; 8.181 C2 conditionally and for the class) | confirmed | F05 (one drop, four flags). |
| R §8.183:28 (8.180 C4 "in form"; 8.181 C1 "in form", "for Req's core") | false alarm | The header restates neither κ nor the past-cut answer. |
| R §8.181:28, :33, :43, :44, :73 (8.180 C4); C §8.181:57, :63; R §8.183:34; C §8.183:37 | false alarm | Each restates only "a divergence in method". The class/standing divergence is additive and is carried in the same section's C2. Or the line cites the claim for Φ, typings or the Gauss question. |
| R §8.181:50, :53 (8.180 C2 "conditionally", "not shown", "in direction"); R §8.182:28 | false alarm | They restate the latent/estimated or "same line" parts. The standing/CE part is not restated. |
| R THEORY-MAP 355 (C1, C3), 356 (C3), 357 (C1, C3) (8.180 keys) | false alarm | L355–L357 do not restate 8.180 C1 or C3; lexical overlap with other claims. |
| R §8.182:25, :26, :30 ×4, :34, :42; R §8.183:28 (8.181 C1) | false alarm | Lexical overlap. §8.182 L30 says "holds removal as a necessity test", not an agreement. |
| R §8.181 index 196, THEORY-MAP 355, 357 ("for measures outside", 8.181 C3 key) | false alarm | They restate (A)'s refusal (§8.170 C2 has no such qualifier). (B)'s "for measures outside D" claim is not restated. |
| R §8.182:27, :28; C §8.182:32, :33; C §8.183:37, :38 (8.181 C3 keys) | false alarm | They cite C3 for other matter. §8.182 L27 states "in form". |
| R §8.183:66 ×7 (8.182 C1 keys); R §8.183:72 | false alarm | The line reads "a fact found wrongly established is not that case". It is consistent with C1. §8.183 L72 restates only "not decided". |
| R §8.182 C2 key "for every function" at SUMMARIES, and all R at §8.184–§8.187, THEORY-MAP 358–361, summaries | not judged | Outside my sections. |

In scope: 10 confirmed, 80 false alarm (89%).

Hand-found drops against tool: of six hand-found drops (F02, F03, F04, F05, F06, F07), the tool flagged F04, F05 and F07 at the right site, flagged F02 only in part, and missed F03 and F06. These counts are my tally, reported and not shown by a separate computation.

### 4.2 Hand check: every index row and map line of my sections

| Line | Result |
|---|---|
| Row 195 (§8.180) | Carries all qualifiers of C1–C4, including "for measures outside D" and the class/standing divergence. No drop. |
| Row 196 (§8.181) | Drop "in form" before "its non-injective case the ambiguous case" (F02). "As a guarantee … insufficient" is shortened to "met trivially without a must-do" (acceptable). Otherwise complete. |
| Row 197 (§8.182) | F07. |
| Row 198 (§8.183) | F05, F06. |
| Map L354 | F03, F08. |
| Map L355 | F02. |
| Map L356 | F07. |
| Map L357 | F05, F06. |
| Index rows' references to claims | Each row names claims that exist; no stale pointer found. |

## 5. Checklist (REVIEWER-NOTE item 11)

| Claim | Missed home or overstated lineage | Evidence |
|---|---|---|
| §8.180 C1–C4 | Divergence in method, class/standing, §8.143 C1 divergences: carried in C1, C2 and C4. The "richer substrate" clause (C1) carries the class and standing divergence. Homonyms (entailment, projection, "𝒦") handled. Source grades kept: "weakens" and "research hypothesis" are not raised. | §8.180 C1–C4 |
| §8.180 C2 header; C4 "Access" | Lineage overstated (F13b). | |
| §8.180 C1 (surmise [Ded]) | Premises stated, including the unstated (iii). One Galois-closed-element step and one rival. Sound as a sketch. | §8.180 L30, L79 |
| §8.180 C4 κ [Ded] | Valid under its three premises. The trivial case K_t = ∅ is given. The "|κ| differs by inclusion" step is correct for finite κ ("for finite representations a smallest one is inclusion-minimal, not conversely"). | |
| §8.181 C1 | Missed home CON-0156 / §8.10 C2 (F16). Homonym "evidence" unflagged (F16). | |
| §8.181 C2 | [Ded] missing a premise (F11). Sibling home §8.180 C4 "Structure" not cited for S0655's open fork on the form of a state (§3). | |
| §8.181 C3 | "in form" dropped (F02); "reached" (F12). | |
| §8.182 C1 | Missed home: contested class (F01). "Kernel preserves; regimes reason" qualifier carried in header, body and divergences. | |
| §8.182 C2 | Reproducibility [Ded] valid: it states the premises. The "trivial case" is true because revision is a "may" in the source. | |
| §8.182 C2 (kernel question) | Divergence in method: query (F21). | |
| §8.183 C1–C4 | Missed home: contested class (F01). Closure [Ded] valid under classical Cn and the contradiction premise. The monotone-closure [Ded] valid under F̂ ⊆ F, monotone Cn, a single closure and a common S_t. "Insufficient evidence" only for zero evidence carried (§9.18 L69; §8.142 C2 reading 7). "Insufficient evidence is not U" respected. An act's cited bases not confused with reasons. | |
| Adviser's reply given the standing of an act | None found. The "outside tool" grades are "no standing" (THEORY-MAP L7). The "adviser's grade" wording appears for "very strong provisional model", "major architectural insight", "one of the strongest conclusions". | §8.182 L58, §8.183 L62, §8.180 L42 |
| Anchors and quotations | About 120 hand-checked, all located. One structural slip (F18a). | §7 |

## 6. Part B: restrictive qualifiers, claim by claim

"In" = inside the header's qualifier. "Out" = outside, a finding. Quotes are short and verbatim.

| Claim (header qualifiers) | Body sentence | Mark |
|---|---|---|
| §8.180 C1 (agreed, refined; in tension, which holds not shown; for measures outside D; conditionally on CE's placement; for the class) | "*Agreed, refined:* the book records the textbook's sense as S3" | in |
| | "S3 is the union-closed case." | in |
| | "so 'finite' is the practice it reports, not the definition [Int]" | in |
| | "*In tension as stated; which holds is not shown*" | in |
| | "*Agreement in direction* … for a discrete record and for measures outside D (§8.171 C1)" | in |
| | "*in direction* with 'Kernel preserves; regimes reason' … a divergence for the evidential class (U2) and, conditionally on CE's placement, for standing" | in |
| | "*in form* with recoverability as identification (§8.133 C2), for its model." | out (header has no convergence statement) |
| | "uncertainty and information gain as knowledge measures, outside D (§8.136 C3)" | out (header silent) |
| | "*Agreed:* a homonym" | in |
| §8.180 C2 (one adviser line; not shown independent; agreed in direction; conditionally; a cache allowed) | "*not shown independent; a presumption of shared lineage.*" | in (but the header's "one adviser line in one conversation" is stronger: F13b) |
| | "*Agreement in direction* … *Within D:* none of the four is recorded" | in |
| | "*in direction* with a record sufficient for Req's core and derived values not stored (§9.20 Th1, Th3)" | out (header silent) |
| | "*agreed* with the three senses of projection" | in |
| | "*in direction* with regimes over one record (§8.143 C1); for 'general epistemic structures' not shown" | in |
| | "*in direction* … a divergence for the class (U2) and, conditionally on CE's placement, for standing" | in |
| §8.180 C3 (agreed in direction; in form; in part; conditional on a read rule) | "*Agreement in direction:* the book's record has no 'believes' field" | in |
| | "(§8.103 C1, in form)" | in |
| | "in direction with information kept from knowledge (§8.152 C1) and with evaluation in a regime (§8.178 C2)" | out (header silent on "Observation → … → evaluation") |
| | "*Accessible:* in form with read visibility … conditional on a read rule" | in |
| | "*In part.*" | in |
| §8.180 C4 (agreed; under-specified as stated; in form; [Ded]; divergence in method; for the class; conditionally; not shown) | "*Agreed:* the book holds that `Knows` is open" | in |
| | "so it can be neither solved nor checked until they are stated" | in |
| | "*in form* with §9.19.8 … [Int: the transfer … is an analogy]" | in |
| | "for finite representations a smallest one is inclusion-minimal, not conversely [Ded, given finite κ]" | out (header silent) |
| | "*a divergence in method*" / "for the class (U2) and, conditionally on CE's placement, for standing" | in |
| | "*agrees in direction* with a record sufficient for Req's core" | in |
| | "one voice with S0651 and S0652 (B)" | out (lineage stated flat; F13b) |
| | "identity across versions, open in the book; reported" | out (header silent) |
| §8.181 C1 (in direction; in form for Req's core; for identity and D's fields only; as a guarantee insufficient; not adopted) | "*agreed in direction* with world change, information change and knowledge change kept apart" | in |
| | "Within D, a change of evaluation is a new act … for standing (§8.142 C1)" | out (F17: home's "conditionally on CE's placement" not carried; query) |
| | "re-derives in form for Req's core, given recorded versions … except after a recorded loss, with covers and the identity link open" | in |
| | "*agreed in form* … *for identity and D's fields only* (§8.142 C1)" | in |
| | "a retention (must-never) constraint, which an empty record meets trivially, insufficient without a must-do" | in |
| | "*not adopted*" | in |
| | "Per operation, the labels map as §8.176 C1 maps the six change operations." | out (header silent) |
| | "Kept at the regime level by the source: reported" | out (header silent) |
| §8.181 C2 (not shown independent; agreed in direction; a restatement; divergence in method; for the class; conditionally; only for sufficiency relative to Req; not shown unique; in form; [Ded]) | "*Agreed in direction, a restatement*" | in |
| | "*agreed:* two regimes on one substrate show it compatible with both, neutrality not shown" | in |
| | "*a divergence in method,* and … for the class (U2) and, conditionally … for standing" | in |
| | "agrees *only for sufficiency relative to Req and stated inputs*; the minimum is not shown unique (T9-04)" | in |
| | "a necessary X is a member by definition" | out (F11: a premise is missing; the "member" claim is not in the header) |
| | "*in form* a necessity test" | in |
| §8.181 C3 (agreed in direction; for measures outside D; not resolved; agreeing with g1's U only; in direction; open) | "*agreed in direction* with probability as an extraction mechanism for one regime" | in |
| | "(B)'s … necessity … is agreed in direction for measures outside D (§8.171 C1)" | in |
| | "*not resolved within the line*" | in |
| | "*in form* with recoverability as identification" | in (body); header, title, rows: out (F02) |
| | "under the textbook's conditions the latent state is reached" | out (F12: "reached" stronger than the source) |
| | "so (A)'s unit-as-projection stands only as (A)'s. Either way, *no counterpart in D* [Int]" | in |
| §8.182 C1 (agreed in direction; in form; within one line; in direction for content; only for truth …; conditionally; [Int]) | "*agreed in direction* with a world change, an information change …" | in |
| | "*in form* with recoverability as identification, whose ambiguous case is allowed (§8.133 C2)" | in |
| | "*in direction* for keeping both, for content" | in |
| | "*in direction* with 'Kernel preserves; regimes reason' agreed in direction only for truth … a divergence for the evidential class … conditionally … for standing" | in |
| | "A conflict between two non-rule items is neither recorded nor reported (§8.35 C4 (i-a), narrowed at C43), so S0659's weighing … is a regime's work, outside D" | in (scope as stated); the missing home is F01 |
| | "It is *not necessarily* CON-0156's case … where the world changed … it is." | in |
| §8.182 C2 ([Ded]; [Int]; in direction; only; in form; for identity and D's fields only) | "Then the equation holds for every function … *Conclusion reaches only the equation as written*" | in |
| | "*In direction,* for standing, with a result relative to its inputs (§8.168 C2)" | in |
| | "*Trivial case:* … the property list (L477–533) is met by it" | in |
| | "*agreed in direction* … (§8.142 C1, agreed in form there for identity and D's fields only)" | in |
| | "*in direction* with S0527's … agreed there only for sufficiency relative to Req and stated inputs" | in |
| §8.183 C1 (agreed in direction; a divergence in method; not shown; restatement; [Int]) | "*agreed in direction*, a restatement of measure theory placed for extraction" | in |
| | "*agreed in direction* with a probability space not thereby a Knowledge Space … and with the identification of knowledge with 𝓕_t refuted" | in |
| | "*A divergence in method* … identifying knowledge is a divergence for the class (U2) and, conditionally … for standing" | out (F05: header silent) |
| | "*agreed in direction* with the several senses of 'Knowledge Space'" | out (header silent) |
| | "*not shown independent of the S0526–S0645 line*" | in |
| §8.183 C2 (in direction; not shown independent; [Int]; in form; only for zero evidence) | "*in direction* with the proposal recorded at §3.10 C8 … (EXT-029 external direction, not evidence)" | in |
| | "*Not shown independent* … may be one voice (W-14)" | in |
| | "as written, the inclusion cannot express a wrong extracted element" | in |
| | "*in form* with U, reading 8 of the split of UNKNOWN (§8.142 C2)" | in |
| | "'Insufficient evidence' matches only for zero evidence, as 'not attested'" | in |
| | "logic, probability, evidence and argumentation answering different questions is *in direction* with several axes kept apart (§8.38 C2) [Int]" | out (header silent) |
| §8.183 C3 (in direction; in form; [Int]; agreed in direction; provisional) | "*in direction* with the book's split of evidence from standing" | in |
| | "justification as a relation is in form with evidence entries, its evaluation in a regime a divergence for the class (§8.178 C2)" | out (F06: header silent) |
| | "*agreed in direction* with the artifact as carrier (CON-0010, provisional)" | in |
| | "*in direction* with 'no single right model of knowledge'" | in |
| §8.183 C4 (in direction; for standing; for storage only; conditionally; [Ded]; reported) | "*in direction* with a result relative to its inputs, for standing" | in |
| | "*agreed for storage only*" | in |
| | "[Ded, conditionally] … *Conclusion reaches only under (i) and (ii).*" | in |
| | "Within D, a conflict between two non-rule items is neither recorded nor reported (§8.35 C4 (i-a), as narrowed at C43)" | in (as stated); missing home F01 |
| | "*no counterpart in D:* a content justification graph is not in the record" | in |
| | "'fact' as a kind is not settled here." | in |

Six "out" rows came from header omissions (F23). F02, F11 and F12 are also "out".

## 7. R2 (undefined words; scope on each of my sections)

| Word(s) | Judgement |
|---|---|
| under-specified, minimisation, solvable, posit/posited, union-closed, four-way, layered/layering, retention, recoverability, necessity, time-indexed, classical, soundness, ideal, binary, measure-space, inverse, observational, contradictory, relevant, legitimate | Defined in the section's own text or by a cited home (e.g. "can be neither solved nor checked"; "closed under union"; "classical consequence"; "answerability"). No change needed. |
| interlocutor | Glossed in each section's header note and in `.2`. Fine. |
| typing (8.181 tension (iv)) | Informal (the kind of object K_t is); the sentence explains itself. Acceptable. |
| device, falsifier | Role and rulebook terms (ROLE-CLASSIFICATION-PROPOSAL §2; Rulebook §2 step 2). Acceptable. |
| granted, refer, restate, reached, still, plain, replie, because, long, lets, textbook, etc. | Ordinary English (stemming artefacts such as "replie", "clashe", "mathematic"). No definition needed. |
| stamp | Ordinary: file timestamps. Fine. |

R1 (register_home_check): 0 flags; 5 untagged homes (information), none identified as mine.

## 8. Reconstruction subsections (task 3)

- **Faithful to each source on its own terms:** yes, as far as sampled. About 120 quotations and anchors were checked against S0651, S0652, S0653 (§8.180); S0654, S0655, S0656 (§8.181); S0659 (§8.182); S0662 (§8.183). Two slips, F18 (a) and (b).
- **Free of book homes:** no (F13a). Each subsection says no book home is used, then cites §8.176, §8.178, §8.180 C2, §8.181, "(lineage: C1)".
- **Window administration beyond sources, date, claims, R3 notes:** yes (F14).
- **Anything of theory lost by the form:** the six minor omissions of §3 only. No result is lost.
- **Source-internal tensions the sections record and I verified:** S0651 against S0652 (B) on "Projection"; S0652 (A) "finite" against "(finite or infinite)" (L82, L76, L236); the surmise clause direction (S0651 L188–194 against S0652 L352–353); S0653 typings; R and Φ used for two objects; (B)'s "✅ Defined" table and "uncoverable" (L659, L953).

## 9. THEORY-MAP L354–357 (task 4)

| Line | Restates its settled section? |
|---|---|
| L354 (C186) | Yes, with F03 (a divergence missing in the S0653 clause) and F08 (stale "L488"). |
| L355 (C187) | Yes, with F02. |
| L356 (C188) | Yes, with F07. |
| L357 (C189) | Yes, with F05 and F06. |

No line adds a result.

## 10. T4-07 (chapter_04/TODO.md L15, task 5)

The row states correctly what §8.180 records: S0651 read in order at window C186 (§8.180 C2), its assessment for Ch. 4 open, left to that chapter's rotation, and S1524 and S0889 not yet read. It adds no assessment.

Defects: stale anchors in the title and source cell (F08), and the source cell reads "S0651 (L488)", which can be taken as a line of S0651. The map pointer says "for Ch. 0 §0.3 and Ch. 4", but the row covers Ch. 4 only. §8.180 C2 says "those chapters' rotation (T4-07)". I did not check whether Ch. 0 has a row, because that file is outside my list.

## 11. Role tags (W8)

All tags use the four roles of ROLE-CLASSIFICATION-PROPOSAL §2. I found no tag contradicted by criteria 1–4 (replies and extractions = record of the estate; hypotheses, κ, Φ, closure, ideal state = application to the adviser's research candidates; mappings = supporting/viewpoint; formulas and textbook constructs = supporting/device). One inconsistency in the tags: F19.

## 12. Concept use (CON-0012, 0080, 0081, 0141, 0156 cited)

Only CON-0156 appears in my sections (§8.182, §8.183). Its use is correct: "superseded, not disproven … for a world that changed after the finding"; "not necessarily" its case where information grew and the world did not. CON-0098 (§8.180 C1) and CON-0010 (§8.183 C3, provisional) are cited with the right qualification. §8.181 omits CON-0156 where it applies (F16).

## 13. Coverage of sections

| Item | Read in full? |
|---|---|
| §8.180, §8.181, §8.182, §8.183 | Read in full |
| Index rows 195–198; change-log rows 298–301; THEORY-MAP L354–357; T4-07 | Read in full |
| Four inventories (C186, C187, C188, C189) | Read in full |
| Sources: S0651, S0652, S0653, S0654, S0655, S0656, S0659, S0662 | Checked by targeted anchor, quotation and passage reads, not read whole: I read S0652 L336–353, L731–884, L2625–2665; S0662 L1026–1050, L1146–1204, L2786–2870, L3014–3062; and about 100 grep lines |
| S0663 | Not opened (byte-identical to S0662 L2688–3205 per the C189 inventory) |
| Homes: §8.142, §8.143, §8.147, §8.152, §8.154, §8.133, §8.168, §8.170, §8.171, §8.173, §8.176, §8.178, §8.166, §8.35, §8.38, §8.93, §8.103, §3.10, §1.16 | Headers of the cited claims and the passages named in my findings; not read in full |
| `00-access/` | Not opened |

Not covered: the 127 tool flags outside my sections; whether Ch. 0 has a row for the L488 pointer; the working-book version of any line.

## 14. Files opened and commands run

Files opened (Read tool or via shell):
- Commission and instructions: COMMISSION-D2.md; REVIEWER-NOTE.md; SCOPE.md; `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/RULEBOOK-v1.5.md` (grep only, for "qualifier"); `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- Inventories: `review/C186-S0651-S0653/STEP1-INVENTORY-W1.md`; `review/C187-S0654-S0656/STEP1-INVENTORY-W1.md`; `review/C188-S0659/STEP1-INVENTORY-W1.md`; `review/C189-S0662-S0663/STEP1-INVENTORY-W1.md`.
- In the copy, `06-theory/manuscript/chapter_08/`: the four sections (08.180, 08.181, 08.182, 08.183, full names as in the index); `08.00-index.md` (rows 195–198 and header scans); `08.99-change-log.md` L298–301; headers or bodies of 08.35, 08.38, 08.93, 08.103, 08.133, 08.142, 08.143 (L61–89), 08.147, 08.152, 08.154 (grep), 08.166, 08.168, 08.170, 08.171, 08.173, 08.176, 08.178.
- In the copy: `chapter_03/03.10-spaces-nested-or-adjacent.md`; `chapter_01/01.16-consistency-boundaries-time-and-reproducibility.md` L25; `chapter_04/TODO.md` L15; `06-theory/THEORY-MAP.md` (L354–357, L496, L509, L511).
- Corpus (allowed list only): S0651, S0652, S0653, S0654, S0655, S0656, S0659, S0662 under `docs/knowledgeos/brainstorming/phase_measure_theory/` (names in the References tables); `corpus-access/CORPUS-ALLOWED.tsv` by fixed-string grep only.
- Scratch outputs written: qual.txt, r1.txt, r2.txt, r2_08.181.txt, r2_08.182.txt, r2_08.183.txt, quote.txt, mech.txt, r3.txt, files.txt (all in the scratch directory above).
- Reached files in REVIEWER-NOTE item 5: none.

Commands (all read-only, from the lane unless stated):
1. `ls | head -50` in the copy root; `wc -c` with four glob patterns (deviation, see §0).
2. `book_search.py --root <copy> --help`; `grep -n "08.18[0-3]"` on `08.00-index.md`.
3. `wc -l` on the four section files.
4. `sed -n 298,301p`, `354,357p`, `488p` and `15p` on the change-log, THEORY-MAP and chapter_04 TODO; `sed -n 354p` with `grep -o`; `grep -n "Window C18[6-9]\|Window C19"` on THEORY-MAP; `grep -n "S0651 L549\|L549–58"`, `grep -n "S1524 L690\|S0889 L612"`, `grep -n "for Ch. 4"`.
5. `qualifier_check.py --root <copy> --section 08.180 --section 08.181 --section 08.182 --section 08.183` and a python3 parse of its output to classify the 217 flags by location.
6. `register_home_check.py --root <copy>`.
7. `undefined_terms.py --root <copy> --no-corpus --scope <each of 08.180, 08.181, 08.182, 08.183>` (the first call with several scopes took only the first; rerun per scope).
8. `corpus_quote_check.py <four section files>` (checked nothing).
9. `mechanical_checks.py --root <copy> --files <four section files>`.
10. `inbound_citations.py --root <copy>` for §8.181 C3, §8.181 C2, §8.182 C1, §8.183 C3, §8.180 C4, §8.182 C2, §8.183 C4, §8.180 C2.
11. `book_search.py --root <copy>` with: "EXT-029"; "contested class"; "obsolescen" and "obsolete"; "Knowledge about a system is not the system"; "K-1 to K-11" and "no single right model"; "L488" and "L501, L503".
12. `grep -F` on CORPUS-ALLOWED.tsv for nine source filenames; `grep -n -F` of about 100 quoted phrases against S0651, S0652, S0653, S0654, S0655, S0656, S0659, S0662; `sed -n` of source ranges listed in §13.
13. `grep -n "^\*\*C[0-9]\."` on the headers of homes (08.143, 08.142, 08.133, 08.147, 08.152, 08.170, 08.171, 08.178, 08.173, 08.176, 08.168, 08.38, 08.93, 08.103, 08.166, 08.154); `grep -c 'CON-0156'` / `'contested'` and `'§8.10 C2'` on the four sections; `grep -n "3.10.4\|S2 and S3\|one concept"` on §3.10; `sed -n` on §8.143 L62–76 and L85, on §8.35 L77, on §8.147 L35–45.
14. `grep -o "08\.35-…\.md"` style lookups of home file names from `08.00-index.md` (and one `ls 08.103-*` glob, see §0).

No git history, diffs, blame, `diff`, `cmp` or listing commands were run on the book (apart from the deviation above); nothing was edited; no corpus or book text was sent to an outside service.
