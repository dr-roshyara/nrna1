CONSOLIDATION S0755–S0786: REPORT D2

Reviewer D2, blind to D. Object: the frozen copy BOOK-UNDER-REVIEW/ (Ch. 8 §8.199–§8.201 and their index, change-log, map, summary and outline lines). Lane root and copy paths as named in the dispatch.

## 0. Starting-context disclosure (D-T1)
| Item given | Used? |
|---|---|
| Global CLAUDE.md (SDK and model notes) | Not used. |
| Project CLAUDE.md and .claude/CLAUDE.md (voting platform, EP/EKS process, session-log, plan and commit duties) | Not used. These duties do not apply to a read-only reviewer. I followed none of them. |
| git status snapshot (branch election-flow-updated, many modified files) and five recent commit subjects (consolidation S0755–S0786 review copy, qualifier Part A, GE records) | Not used for any content. |
| Commit-attribution reminder, MCP server instructions (artifacts, docs, easel) | Not used. |
| Commission COMMISSION-D2, REVIEWER-NOTE, SCOPE, REVIEWER-INSTRUCTIONS, ROLE-CLASSIFICATION-PROPOSAL, the three window inventories, QUALIFIER-PART-A (opened only after Part B was written) | Used as binding. |

Independence is process independence, not personal independence. I saw no report of reviewer D.

**Own deviations from the access rules (disclosed):**
1. I ran one `ls` on a directory of the copy. It did not exist, so it returned an error. It listed nothing, but it was a directory listing.
2. Several Bash calls began with a shell-variable assignment (`B=`, `P=`, `F=`, `S55=`, `T=`). The variable was never used in the command that followed. Every file in those commands was still named by its literal full path.
3. One command contained an empty `for … do :; done` loop. It had no effect and was followed by a plain `grep -c`.
4. I ran no git command, no glob, no `cd`, no `diff` or `cmp`. I opened no file of `00-access/`, no working chapter file, no `02-FILES.jsonl` and no `EXCLUDED-CORPUS.tsv`.
5. `corpus_quote_check.py` reported "0 found, 0 not found" for all three sections. It checked no quotation. I checked quotations and anchors by hand with `grep -n -F` and `sed -n` on the allowed sources (section 9).

## 1. Findings
All findings were found by reading the copy against the allowed sources and by the stated duty. None is critical or high. Each choice of normal over high is stated.

| ID | Section | Finding | Sev. | Found under | Class | Evidence | Correction | R3 lines | Window · source · where · role (tag right?) |
|---|---|---|---|---|---|---|---|---|---|
| D2-01 | §8.201 C4 | The clause "whether 'core' means a core domain is not stated" sits in the title (L1), the C4 header (L67) and map L603. It is **dropped** in index row 216 (L216), THEORY-MAP L375 and SUMMARY L431. Each of these lines still states "the capability 'a core KnowledgeOS responsibility' against S0310's outside the core … the fork open". "Core" is a homonym, and the dropped clause is the one that stops the agreement or divergence from being read as one about a core domain. | normal (settling changes no claim's verdict or home; a qualifier missing at restatements whose claim carries it, per A6) | Part B restatement check; checklist "Restatements and copies" and "Homonyms" | dropped qualifier | S0773 L5 "core KnowledgeOS responsibility" (read); §8.65 C5 L156–165 and §8.70 C5 L125 (read) | Add the clause to the three lines. | R3 "§8.201 C4": index L217, §8.202 L30/L35/L71 (not read; E/E2), map L603 (read; it carries the clause), map L375 and change-log L498 (the lines to correct) | C207 · S0772, S0773 · claims · application (to the adviser's design candidates): right |
| D2-02 | §8.201 C2/C3 | THEORY-MAP L375 and SUMMARY L431 drop the condition "holding if the known dimensions are the adopted ones and observation expands the candidates" from D^known ⊆ D^candidate ⊆ D^possible ⊆ 𝒟. Index row 216 and C2 keep it. THEORY-MAP L375 also drops "which names only … known candidates" from S0767's Zero. Part A flagged that "only" drop (R, C3, THEORY-MAP:375). | normal | Part B; Part A flag | dropped qualifier | S0769 L1137–1143, L954–958, L1369 (read) | Restore the condition at L375 and L431, and "only known candidates" at L375. | R3 "§8.201 C2": §8.202 L38 only (not read); map L375 and SUMMARY L431 (to correct) | C207 · S0769, S0771 · claims · application: right |
| D2-03 | §8.200 C4 | Index row 215, THEORY-MAP L374 and SUMMARY L430 say "Zero a capability, not a domain object, in direction with §8.192 C3 (Zero a lens)". They drop C4's own caveat that "capability" names a function of the system where the book holds a lens of the reader. That is the checklist homonym (§8.200 C4). The agreement is stated across the homonym without it. | normal | Part B; checklist "Homonyms" | dropped qualifier | S0767 L6, L9; §8.198 C1 | Add "'capability' a function of the system, the lens a reader's [Int]" at the three lines. | R3 "§8.200 C4": 25 inbound claim lines, including map L374/L376/L378, §8.201 C1–C4, §8.202 C1, §8.204 C1 (not read; E/E2) | C206 · S0767 · claims · application: right |
| D2-04 | §8.199 .1(3); §8.200 .1(5) | The plain-language items drop carried provisional statuses. §8.199 .1(3) says "decision-readiness" without "CON-0012, provisional". §8.200 .1(5) says "the book's gap operator, which detects and never decides" without "CON-0080, provisional". Both claims carry the status. | normal | Part B; checklist "Carried qualifiers" and "Restatements and copies" | dropped qualifier | §8.199 C1 and §8.200 C4 headers | Insert "(provisional)" at both. | no inbound line (the .1 items are leaves) | C205, C206 · none · .1 (not a claim) · n/a |
| D2-05 | §8.199 C1/C3; §8.200 C4; §8.201 C3 | E10 and CON-0083 are cited with "provisional" but without "within §5.4 C4's limits" (carry item 17). Only §8.201 C3 states the licence words ("no known gap", never "complete"). §8.199 C1 (*Knowledge and uncertainty*) says "E10's licence" bare. §8.199 C3 says "E10's split" bare. §8.200 C4 (*Six boundaries*) cites E10 without the limits. | normal | Carry item 17; checklist | dropped qualifier | §8.194 index row; §5.4 C4 not reopened | At each site add "within §5.4 C4's limits". | R3 "§8.201 C3": §8.202 L30/L34/L35/L40/L45 and map L376 (the E10 users, not read) | C205–C207 · S0755, S0759, S0767, S0771 · claims · supporting/viewpoint: right |
| D2-06 | §8.201 C3 and .4 | The [Ded] "𝓜 applied to a syntax tree is ill-typed as written [Ded, from the file's own signatures]". C3 states no premise. Only .4 (L90) states one: "on the premise 𝒯 ≠ 𝒦_roles". That premise is not enough. If 𝒯 ⊊ 𝒦_roles, 𝓜 on a tree would be well typed. The premise needed is "a syntax tree is not a role structure (𝒯 ⊄ 𝒦_roles)", and S0771 does not state it. The conclusion stands under the corrected premise. No other result rests on it, so F4 does not apply. | normal | Step 3 proof check; checklist "Derivations" | other (derivation) | S0771 L50, L771, L781 (read) | State the premise "𝒯 ⊄ 𝒦_roles, not stated by the file" in C3, and replace "𝒯 ≠ 𝒦_roles" in .4. | R3 "§8.201 C3": see D2-05 | C207 · S0771 · claims · [Ded] tagged "supporting (no sub-type fits)"; tag wrong (see D2-08) |
| D2-07 | §8.201 C3 | "A tension within the file" between "Zero Lens can detect and resolve ambiguities" (S0771 L808) and Invariant 4 (L375–383). L808 is a row of the Limitations table: "Ambiguous role assignments → Zero Lens can detect and resolve ambiguities". It answers ambiguity in a parse's role assignments. Invariant 4 says Zero and Lord suggest dimensions and neither establishes them. The section reads "resolve" as Zero establishing a dimension but does not show that reading. The line is also in index row 216, SUMMARY L431, .2 (ix) and .1. It is [Int], so I chose normal. No status or home changes if settled. | normal | Step 3 evidence ("does the source support it in meaning?") | home misapplied or source narrowed | S0771 L375–383, L797–809 (read) | Either state the reading ("resolve" taken as Zero establishing a dimension, not shown), or withdraw the tension, and keep the other Zero tension (S0771 Zero as a source of candidates, against S0767). | R3 "§8.201 C3": see D2-05 | C207 · S0771 · claims · record/viewpoint: right |
| D2-08 | §8.200 C2; §8.201 C1, C3; §8.199 C1/C3/C4 | Role tags. "the [Ded] result(s), supporting (no sub-type fits)" appears at §8.200 C2, §8.201 C1 and §8.201 C3. "Supporting" has four sub-types, and none fits. By the W8 criteria in order, a [Ded] on an adviser's own formula or example depends on one design candidate, so it meets criterion 2 (application, object), or criterion 4 (record of the estate), before criterion 3. §8.199 C1, C3 and C4 carry [Ded] labels but give no role for the [Ded] item at all. This answers carry item 5: "no sub-type fits" is used for [Ded] at §8.200 C2, §8.201 C1 and C3 only. | normal | Carry item 5; REVIEWER-NOTE item 9 | other (role tag) | ROLE-CLASSIFICATION-PROPOSAL §2 and tie rule | Re-tag as "application (to the adviser's design candidate)" or "record of the estate", and give §8.199 C1, C3 and C4 a role for the [Ded] item. | none | C205–C207 · none · claims · tag wrong |
| D2-09 | §8.199 C1; .1(2) | "That the system provides understanding stands against understanding a human's state with no counterpart in D (§8.196 C3)". This turns "no counterpart in D" into a divergence (checklist "No counterpart in D"). The tension with §8.198 C1's table answer "No" under "Understands" is real and stands alone. | normal | Checklist | home misapplied or source narrowed | S0755 L387 (read) | Cite §8.196 C3 only to say the item has no counterpart in D; keep "against §8.198 C1" as the tension. | R3 "§8.199 C1": 7 claim lines, in §8.200 and §8.201 (not edited by this finding) | C205 · S0755 · claims · record/viewpoint: right |
| D2-10 | §8.199 C1, .1(6); §8.200 C1 | The section says "S0755 defines Ω as the set of dimensions" and "as S0755 defines it". S0755 L305–312 says "You established: Ω = {D_1, …, D_∞}". It attributes the definition to the participant's earlier turn. A participant's words inside an adviser reply are not the adviser's definition and are not an act. The attribution is lost, and the .2 line for S0755 (L310–311) omits "You established". | normal | Checklist "Standing" and "Lineage" | other (attribution) | S0755 L303–312 (read) | Say "S0755 gives Ω = {…} as what the participant had established (L305–312)". | R3 "§8.199 C1" (see D2-09) | C205 · S0755 · claims and .2 · record: right |
| D2-11 | §8.200 C1 | S0763's five-grade ladder (ESTABLISHED / HYPOTHESIS / SUPPORTED BY LENS / MATHEMATICALLY FORMALIZED / OPEN, L694–700) is mapped "in direction with the readings an analogy, no line of support". The ladder itself grades a claim "SUPPORTED BY LENS" and another "ESTABLISHED" with no act. Its values mix kind of evidence with maturity (inventory item 4). C1 records neither point. The grades S0764 and S0767 give are noted as stated beyond the evidence, but S0763's are not. | normal | Checklist "A source's own grade", "Standing" | home misapplied or source narrowed | S0763 L690–702 (read) | Add: "the ladder's SUPPORTED BY LENS and ESTABLISHED are the adviser's grades, no act (§8.189 C2), mixing kind with maturity [Int]". | R3 "§8.200 C1": 4 claim lines (§8.204 C1/L30, §8.201 L38) | C206 · S0763 · claims · record: right |
| D2-12 | §8.199 .2 (Across) and C4 (*The tutorial*); §8.201 *Repeat* | Window-administration figures sit in the claims. These are "27.0 %", "4.8 %", "(by `diff`)" in §8.199 C2, and "the comparison in WINDOW-NOTES" in §8.201. The measurement is outside the book and I cannot check it from the copy. I checked the spans. S0757 L482 is "#" and L483 starts the second reply. S0757 is 781 lines and S0758 is 299, which is 781 − 482, and S0758 L1 equals S0757 L483. S0770 L566 and L875 are "#"; L567 and L876 both open "# Semantic Reconstruction: A Formal Analysis"; and both spans are 308 lines (L567–874 and L876–1183). The percentages: reported, not shown. The counting of S0761 "with" S0760 and S0757 R2 rests on 27 % overlap. The inventory calls S0761 "largely verbatim" for L58–429. | normal | Commission task 3 (window administration) | other | corpus lines above | Give the overlap as "not shown" or drop the percentages and keep the line-anchored claim. | none | C205, C207 · S0757, S0758, S0761, S0770 · claims and .2 · record: right |
| D2-13 | Index row 214 | Row 214 names no inputs to open entries. Rows 215 and 216 and THEORY-MAP L373 do. SCOPE §2.7 says the index rows name them. §8.199 .4 and the map hold them (CON-0012, T8-12, T8-13 (e), T8-15, T9-15, T5-08, C204 §10 point 1). | normal | Task 5 | other (record) | index L214 (read) | Add the inputs line to row 214. | none | C205 · none · record · n/a |
| D2-14 | Row 214; map L373; SUMMARY L429 | "S0761 a tutorial over S0760, each counted with its original". Title L1 and .2 say S0761 restates S0760 **and S0757's second reply** and is counted with them. The three lines narrow the lineage statement. | normal | Lineage and copies | overstated lineage (narrowed) | §8.199 L1, L25 | Add "and S0757's second reply". | none | C205 · S0761 · record · n/a |
| D2-15 | §8.199 C4 *Statements*; §8.201 C1 | **Missed home (candidate).** S0760 L330–344 says "a statement is an assertion about that dimension" and writes s : p(x) with "p a predicate/proposition about the observation". S0759 L229–241 lists "proposition" and "predicate" among nine terms. Proposition ≠ Assertion (§8.137 C2) is a settled home and is not cited. I did not read §8.137, so I give this as a candidate for the integration to judge. | normal | Step 2 completeness; checklist "Existing homes" | missed home | S0760 L330–344 (read) | Cite §8.137 C2 at the two places, or record why it does not apply. | R3 "§8.199 C4" not run; the integration to run it | C205, C207 · S0759, S0760 · claims · viewpoint |
| D2-16 | §8.200 C2; §8.199 C4 | **Missed home (candidate).** S0764 L246 "KnowledgeOS must support multiple observations of the same reality and preserve the differences" (the .2 quotes "epistemic pluralism"), and S0760's K^(A) ≠ K^(B) from one X_t. §8.190 C4 holds "epistemic plurality" in direction with "Kernel preserves; regimes reason" (§8.143 C1). **Carry item 14:** none of §8.199–§8.201 cites that sentence (grep count 0 in each). §8.190's sense (plural answers not collapsed) may differ from plural observations. If so, it is a homonym, and neither agreement nor divergence is stated. Either way, the check owed by item 14 is not recorded. | normal | Carry item 14; checklist "Homonyms" | missed home (uncertain) | §8.190 L25, L69; S0764 L246 (read) | Record the case in C2 or C4: cite §8.190 C4 with §8.143 C1's divergences, or state that the sense differs. | R3 not run | C206 · S0764, S0760 · claims · viewpoint |
| D2-17 | §8.199 .2, .4; §8.200 .2, .4 | Two symbol collisions are not in the inputs to T8-15. (a) S0765 L1468 writes O → R → I → K → U, with I for Interpretation. It collides with I for the ideal (I_t, I*, Î_t) in the same file. The section lists U and R only (.2 (v), (vi)). (b) S0759 L544 uses M_t in "Ω − M_t" without defining it. S0761 L460 defines it. C3 does not note this. | normal | Step 2 completeness | other (coverage) | S0765 L1468 (read); S0759 L544; S0761 L460 | Add I (L1468) and S0759's undefined M_t to T8-15's input. | none | C205, C206 · S0759, S0765 · .2 and .4 · record |
| D2-18 | §8.199 .2 (Across) | "S0756 and S0762, between them in the index, are not on the allowed list". S0762 is not between window files. It lies after S0761, before C206's S0763. SCOPE and the counts line say "no corpus row". The wording is inexact. | normal | Anchors | other (wording) | SCOPE L3; THEORY-MAP L562 | "S0756, between S0755 and S0757, and S0762, after S0761: no corpus row". | none | C205 · none · .2 · n/a |

Perspective claims found: none. The status lines "verified by V1 … 46 faithful" are settlement records.

## 2. Coverage against the window inventories
| Window | Inventory item | Mark | Reason | Loss of theory |
|---|---|---|---|---|
| C205 | S0755 #1–#8, #10–#12 (three entities, K_L, DecisionReadiness, provenance, ideal-revision owner) | COVERED | .2, C1 | no |
| C205 | S0755 #9 Ω → InquiryPath(P,I,C), "finite purposeful journey" | COVERED in .2 only | no claim and no home mapped (relevance and priority kept from knowledge is the nearest home). Low rank | small |
| C205 | S0755 #14 Ω "You established" | DISTORTED (D2-10) | definition credited to S0755 | no |
| C205 | S0757 #1–#12, S0758 | COVERED | C2; S0758 span checked | no |
| C205 | S0759 #1–#5, #7–#11, #13–#15 | COVERED | C3 | no |
| C205 | S0759 #6 nine terms (proposition, predicate) | MISSING a home (D2-15) | rank 2 | possible, §8.137 C2 |
| C205 | S0759 #12 M_t undefined | MISSING (D2-17b) | rank 4 | no |
| C205 | S0760 #1–#16 | COVERED | C4 | no |
| C205 | S0761 #1–#14 | COVERED | C4 (*Other items*, status algebra, completenesses) | no |
| C206 | S0763 #1–#3, #5–#15 | COVERED | C1 | no |
| C206 | S0763 #4 five-value ladder, mixed kinds | DISTORTED (D2-11) | rank 3 | no |
| C206 | S0764 #1–#2, #4–#14 | COVERED | C2 | no |
| C206 | S0764 #3 epistemic pluralism | MISSING a home (D2-16) | rank 2 | possible |
| C206 | S0765 #1–#12, (a)–(e) | COVERED | C2 | no |
| C206 | S0765 (f) I = Interpretation | MISSING (D2-17a) | rank 4 | no |
| C206 | S0765 (b) "grandfather" example | COVERED in .2 (xii) only | no theory | no |
| C206 | S0766 #1–#11 | COVERED | C3 | no |
| C206 | S0766 #3 levels against emergent depth | MISSING | the tension is not recorded. Rank 5 | no |
| C206 | S0767 #1–#13, (a)–(d) | COVERED | C4 | no |
| C207 | S0768 #1–#10, #12–#14 | COVERED | C1 | no |
| C207 | S0768 #11 "No evidence that …" as a statement about a statement's status (L932) | MISSING | .2 gives it to the sentence list only. Rank 5 | small (meta-statements) |
| C207 | S0769 #1–#15 | COVERED | C2 | no |
| C207 | S0770 #1–#14 (incl. #8 recursion, in .2) | COVERED | C3 | no |
| C207 | S0771 #1–#13 | COVERED | C3 | no |
| C207 | S0771 #8 counterexample "intransitive" | JUSTIFIABLY EXCLUDED | the Sanskrit-grammar claims are not checked here, and the universal claim is withdrawn in the window | no |
| C207 | S0771 #14 reply against the bare triple; #15 "approximated" | COVERED in part | C3 cites Question 3 and the provenance. "Approximated" is excluded as implementation talk | no |
| C207 | S0772 #1–#12; S0773 #1–#12 | COVERED | C4 | no |
| C207 | S0773 #13 Tree-sitter for natural language | JUSTIFIABLY EXCLUDED | implementation technology, .5, not mapped | no |

Is any omission a loss of theory? No. The two candidate missed homes (D2-15, D2-16) could change a home mapping. I rank them above the others.

## 3. Reconstruction subsections (§8.199.2–§8.201.2)
- **Faithfulness.** I spot-checked about 120 anchors across the 17 sources (section 9). I found none wrong. Line and status counts also hold: S0759's table has 10 green, 3 yellow and 10 red (L743–765); S0764's has 7 green and 4 yellow (L822–832). The source sizes sum correctly (5,425; 5,242; 5,840).
- **Book homes in .2.** None found. The .2 text uses "restates" and "carries" only about sources.
- **Window administration** beyond sources, date, claims and R3 notes: yes. See D2-12 (percentages, "by diff", WINDOW-NOTES). Sizes and spans hold. The status lines carry V1 counts, which is the house form.
- **Theory lost by the form:** one thing. The .2 text carries "You established" for Ω nowhere (D2-10). Otherwise the substance of each source is carried.
- **Counted-once spans.** S0758 = S0757 L483–781: holds. S0761 = tutorial over S0760 and S0757's second reply: counted with them, share not shown (D2-12). S0770 L876–1183 = L567–874: holds (308 lines each, same opening line, "#" lines at L566 and L875).

## 4. THEORY-MAP and open-fork line
- **L373, L374, L375 (window lines):** each is a restatement and adds no result. Drops: L373 drops "and S0757's second reply" (D2-14). L374 drops the capability homonym (D2-03). L375 drops D^known's condition, "only known candidates" and "whether 'core' means a core domain" (D2-01, D2-02). The qualifiers kept: "in direction", "in part", "[Int]", "[Ded, …]", "not adopted", "asserted, not derived".
- **L562 (counts line):** "Not read in the span: S0756 and S0762 (no corpus row)" and "30 of 30 … due" agree with SCOPE §2.4 and L3. 683 + 30 = 713 holds.
- **L603 (open fork):** states what C4 holds: fork open, parser compatible with both branches, capability "a core KnowledgeOS responsibility" against S0310's outside the core, design candidate not adopted, "core" not stated. It cites §8.70 C5, which holds the normalizer–interpreter split (L125, read). One identification is not argued: S0773's Reconstruct(Q, C, K) → S is treated as the interpreter M(E, C) of §8.70 C5. The signatures differ (K as an argument). It sits under the header's [Int], and I give it only as a note.

## 5. Inputs to open entries
| Entry | Section | State |
|---|---|---|
| T8-12 | §8.199 .4, §8.200 .4 | stated as input ("Input; not decided"). §8.201 does not name it. No answer stated; the ideal state, I_N, I* and K* kept apart as the checklist requires |
| T8-13 (e) | §8.199 .4, §8.200 .4, §8.201 .4 | input |
| T8-15 | all three | input; loses I (L1468) and S0759's M_t (D2-17) |
| T9-15, T5-08, CON-0012, C204 §10 point 1 | §8.199 .4 | input, none regraded |
| C204 §10 point 1 | §8.200 .4 (bears), §8.201 .4 (independent) | input |
| S-18, S-27 | §8.200 .4; §8.201 .4 (S-18; S-27 nothing) | input |
| Index row 214 | — | names none (D2-13) |

## 6. Summary statements
| Line | Restates / adds / drops a qualifier |
|---|---|
| SUMMARY L27 (row 17) | restates; "unchecked until reviewed" |
| Block 17 header L425 | restates. The header says "every result kept with the qualifiers of its index row"; D2-01, D2-02 and D2-03 show lines where it is not |
| L429 (§8.199) | drops "and S0757's second reply" (D2-14). Otherwise restates. Keeps "(provisional)", [Int] |
| L430 (§8.200) | restates. Drops the capability homonym (D2-03) |
| L431 (§8.201) | drops D^known's condition and "core" caveat (D2-01, D2-02). Does not add a result |
| BOOK-OUTLINE L224 | states the rotation and design as SCOPE §2.1 and §2.7: Ch. 0 and Ch. 1 in two parts, §8.199–§8.204 in two halves, blind second reader, different model "(dispatch record; not verified)", Part A by GE, Part B by every reader, K6, carry file. Correct |

## 7. SEQ order
No forward reference. §8.199 cites §8.195–§8.198 only; §8.200 cites §8.199 and earlier; §8.201 cites §8.199, §8.200 and earlier (grep for "§8.200"–"§8.204" in the earlier files: none). The order follows the source order.

## 8. Qualifier check
**Part B, by hand (done before opening Part A).** Every body sentence of C1–C4 that states an agreement, existence, decision or scope carries its qualifier in the same sentence: "in direction", "in part", "in form", "a restatement within the line", "a refinement within the line", "a variant", "a tension", "not adopted", "not shown", "[Int]", "[Ded, …]" or "no stated reading". I found no sentence outside. Quoted samples:

| Claim | Header qualifiers | Body sentence quoted | In / out |
|---|---|---|---|
| §8.199 C1 | in direction; in part; [Int]; [Ded, under the stated reading, restated] | "Zero 'does not itself determine what to do next' (L215): in direction with 'detects, never decides', a must-never (CON-0080, provisional …)" | inside |
| §8.199 C1 | — | "Only with Ω read as a space beyond K* does K_t ≠ Ω hold of every state" | inside (premise stated) |
| §8.199 C2 | in direction; variant; tension | "'Krishna can itself be the Lord' is left open … in direction with the readings an analogy" | inside |
| §8.199 C3 | restatement; in part; [Int] | "'Where exactly does observation end …': a restatement of the two-layer question (§8.197 C2)" | inside |
| §8.199 C4 | only; in direction; in part | "Suff = 1 … the declared criteria in direction …, the acceptance an act … in part" | inside |
| §8.200 C1 | in direction; restatement | "'instruments for examination, not proof' … in direction with the readings an analogy" | inside (but see D2-11) |
| §8.200 C2 | [Ded, under the reading …]; [Int] | "subset and projection kept apart, as §8.195 C2 records for S0728's D_t ⊆ D* … [Ded, under the reading of a state as values on dimensions]" | inside |
| §8.200 C3 | design candidate, not adopted; in direction | "where materiality is a criticality fixed for the purpose, it is in direction with Zero-blocking … where the system itself weighs it, it diverges" | inside |
| §8.200 C4 | in part; only; for A_t; for an item examined | "unknown E2 or E3; unresolved E6 (a); conflicting the contested class …" | inside (header "in part") |
| §8.201 C1 | asserted, not derived; [Ded, from the file's own terms] | "the formula, met by any value the two participants share and not naming the relationship type, does not express the requirement it states" | inside |
| §8.201 C2 | in direction; asserted, not derived | "It follows if the known dimensions are the adopted ones … and is no instance against it" | inside |
| §8.201 C3 | restatement; only; [Ded] | "S0767's Zero names an unrepresented dimension only as a known candidate" | inside |
| §8.201 C4 | design candidate, not adopted; both branches | "the files take a side: 'a core KnowledgeOS responsibility' … a design candidate, not adopted. Whether 'core' means a core domain … is not stated. The fork stays open" | inside |

I did not quote every agreement sentence of the 12 claims; I read each body and found the samples above to be the pattern.

**Restatement lines checked by hand:** index rows L214, L215, L216; change-log rows L496, L497, L498; THEORY-MAP L373, L374, L375, L562, L603; SUMMARY L27, L425, L429, L430, L431; BOOK-OUTLINE L224; the .1 items of all three sections; the titles (L1) of all three. Hand-found drops: D2-01, D2-02, D2-03, D2-04, D2-05, D2-14. D2-02's map "only" is the one also found by the tool.

**Part A (QUALIFIER-PART-A.txt), flags in my sections.**
| Flag | Disposition | Reason |
|---|---|---|
| H C1 "for S0743 L282", "for S0746" (§8.199 header) | false alarm | They are source citations after "as §8.197 C3 holds for …", not qualifiers on an agreement |
| R C1 "for S0743 L282", "for S0746" at index L214, map L373–378, SUMMARY L429–434, §8.200 L33/L38/L57, §8.201 L29/L34 | false alarm | The restatement lines carry the divergence "§8.197 C3 kept"; the dropped item is a citation of the supporting line |
| R C1 "in direction" at §8.200 L33, §8.201 L34 | false alarm | Cites of §8.199 C1/C4 for restatements; each line says "within the line" |
| R C1 "not shown" at §8.200 L46 | false alarm | "asserted again, as at §8.199 C1", with "shows added relations, not … a changed value" |
| V C2 (L54), C4 (L80, L81, L82, L84, L86) verdict qualifiers | information, no drop | not shown independent, in part, in form, not adopted all appear in the bodies |
| H C4 "only" (§8.199 L69) | false alarm | "only what it adds reported" is a reporting scope, kept in the *tutorial* bullet |
| R C4 "only" at index L214, map L373/L375, SUMMARY L429, §8.200 L29/L38/L42/L48/L54/L69, §8.201 L31/L41/L44/L46/L50/L62 | false alarm | Same reporting scope. D2-14 is a different drop |
| C (check by hand) at §8.200 L33, L40; §8.201 L32 | false alarm | Each cites a §8.199 C4 item that C4 holds |
| R C4 "in direction" at §8.200 L66, §8.201 L86 | false alarm | Both are lines of §8.202–§8.204's index (not mine) or restate the six states with their qualifiers |
| H C4 (§8.200) "only", "for A_t", "for an item examined", "for S0761 L236" | false alarm | Scoped citations inside C4, carried in the body (*Six boundaries*) |
| R C4 (§8.200) at map L374, L375, L376, L377, L378; SUMMARY L431–434 for "for A_t", "for an item examined", "for S0761 L236" | false alarm (L374, L375, SUMMARY L431) | Those lines do not restate the six-boundary or "Dimension Assessed as Absent" passage. The overlap is common words. Their absence is a selection, not a drop |
| R C4 "only" at map L375 | **confirmed** | "S0771's Zero a source of candidates against S0767's" drops "which names only known candidates" (D2-02) |
| R C4 "in part" at map L374/L375, SUMMARY L430/L431 | false alarm | L374 has "in part with the gap operator". L375 has no Zero-prioritising item |
| R C4 at §8.201 L1, L29, L34, L41, L45, L48, L49, L54, L60, L67, L70 (all "for an item examined", "for S0761 L236", "only", "in part", "in direction") | false alarm | The segments they match (six boundaries, "Dimension Assessed as Absent", Zero not prioritising) are not restated at those lines |
| H C3 "only" (§8.201 L54); V C3 "not shown" (L64) | false alarm; information | "only … known candidate" is in the body; lineage verdict repeats the header |
| R C3 "only", "in direction", "not adopted" at map L375/L376/L603, SUMMARY L432, §8.202 lines | map L375 only: see "only" at map L375 above. Others false alarm | L603 does not restate the termination reading; §8.202 lines are not mine |

Hand-found drops that the tool also flagged: one, the map L375 "only" (D2-02). The tool did not flag D2-01, D2-03, D2-04, D2-05, D2-14.

## 9. Checklist
| Claim / area | Item | Evidence |
|---|---|---|
| §8.199 C2, §8.200 C2, C4 | Divergence in method | Definitions of knowledge are "further rivals within the line" (§8.147 C1): §8.199 C3/C4, §8.200 C1/C2, §8.201 C3 ("core knowledge atom"). Acceptance by an act: Suff, decision, "Let me formalize this architectural decision" kept as the file's word (§8.189 C4). No agreement stated where a source does this |
| §8.199 C1; §8.200 C2 | No counterpart in D | Kept for the human Knower's understanding and for O^(2). Turned into a divergence once: D2-09 |
| §8.199, §8.200, §8.201 | Carried qualifiers | CON-0012, CON-0080, CON-0083 provisional appear in the claims. Dropped at .1 (D2-04) and in E10's limits (D2-05) |
| §8.200 C2 | Homonyms | "projection" is not set against CON-0033's INVALID projection anywhere in §8.195 or §8.200 (grep: 0 mentions). The checklist names §8.195 C2 and §8.200 C2 as the coordinate-projection homes. No agreement with CON-0033 is stated, so I note it, not a finding. "Capability": D2-03. "Sārathi" homonym S-36: carried in C2, C3, C4. "Candidate": kept apart in §8.201 C2 |
| §8.199 C4; §8.204 not mine | Inclusion of components | 𝒦_t ⊊ Ω: "tuple against set, no stated reading" (no item inclusion claimed) |
| §8.199 C1/C2; §8.200 C2 | Ideal state vs its knowledge | I_t = f(K_r, …, Knower) read as I_N; "not §8.195 C3's split" stated; I*/I_t reversed noted. No answer to T8-12 stated |
| §8.200 C4; §8.201 C2 | Evidence classes | "empty search E2" used correctly in .2/C4 mapping; "no kind" for undefined and assumed |
| §8.201 C1, C3 | [Ded] | check 3 premises stated; Invariant 3 trivial (D_{t+1} ⊇ D_t or ≠: true of every pair); 𝓜: D2-06 |
| All titles, .1, .6, rows, map, summary | Restatements and copies | D2-01–D2-05, D2-14 |
| .6 lists (§8.199, §8.200, §8.201) | "What does not hold" | Each follows its claim. None is stronger than its body. §8.200 .6(1) rests on the formula Enemy ∩ …; S0765's own before/after table (L249–253, "These are enemies" → "These are teachers, grandfathers, and friends") is recorded in .4, which I read |
| §8.199 .2, C4; §8.200 C3; §8.201 C3 | Lineage | settled form used: "not shown independent; a presumption of shared lineage" for S0766/S0765 and S0771/S0770. D2-12, D2-14 |
| All | Standing | adviser replies are arguments and "design candidates, not adopted". "Decision" kept as a file's word |
| All | Anchors and quotations | Verified by `grep -n -F` or `sed -n` on the allowed sources, no error found: S0755 L73, L75, L203, L215, L297, L387 (boxed), L422–424, L448, L491–492, L569, L729, L305–312; S0757 L1, L10, L14, L34, L96, L100, L125, L177, L199, L207, L217, L299, L439, L463–469, L477, L562, L574–575, L581, L595, L638–639, L771; S0759 L144, L158, L216, L428, L483–485, L539, L544, L569, L577, L666, L721, L741–765; S0760 L5, L119, L175, L199, L363–366, L636, L770, L822, L1002, L1013, L1062, L1127, L1250, L1574–1594; S0761 L5, L200, L234–236, L354, L460, L561, L1135; S0763 L16, L148, L288, L348, L690–702; S0764 L246, L337–342, L442, L633, L732, L822–832, L868–874, L923; S0765 L87, L401, L1016, L1076, L1293–1322, L1464–1472; S0766 L195, L287, L351, L383; S0767 L6, L9, L198, L285, L463, L494, L601, L605, L891, L895, L1000, L1008, L1110, L1362, L1398; S0768 L175, L205, L716, L845, L996, L1019, L1033, L1036–1050, L1086; S0769 L254, L921, L1137–1143, L1268, L1369, L1393–1408; S0770 L67, L498, L502, L556, L619, L662; S0771 L5, L204, L369, L375–383, L551, L744–751, L807–808, L884, L886, L936–944; S0772 L3, L131, L245, L249, L259, L287; S0773 L5, L7, L278, L290, L384–386, L409, L565, L584 |

## 10. R2 (undefined words)
`undefined_terms.py --no-corpus --scope 08.199-08.201`: tier A 0, tier B 0, tier C 0, tier D about 160 ordinary words in scope (L1–167 of the output, all read). Judgement: no candidate is a defect. All are ordinary English (for example "journey", "restating", "granted", "settlement", "plain"). Technical uses that the sections define by use or quote: "materiality" (§8.200 C3, "a criticality fixed for the purpose"), "calculus" ("evidence calculus", a source quote), "first-class" (source's word), "regraded" (the book's own "not regraded", status unchanged), "suspected" (a source's state name), "replaceable" (the source's word). None needs a definition line.

## 11. Role tags (W8) and R1
- R1 `register_home_check.py`: 254 rows with a home, flags 0 (H1 0, H2 0, H3 0, H4 0), untagged homes (information) 5.
- `mechanical_checks.py`: refs 3 files, resolved 662, unresolved 0; duplicate section or subsection numbers 0. No unresolved reference to account for.
- Role tags: the "(no sub-type fits)" question and the missing [Ded] roles: D2-08. All other tags (record of the estate for replies and tables; supporting/lens for the Gita readings; supporting (example) for the Nexus and Arjuna examples; application for the adviser's formulas) fit the criteria.

## 12. Concepts
None homed in §8.199–§8.201 (register has no row with `book_location` there). Cited concepts CON-0012, CON-0080, CON-0083, CON-0204 keep "provisional" in the claims (see D2-04, D2-05 for where it is dropped).

## 13. Summary (at most 15 lines)
1. I read §8.199, §8.200 and §8.201 in full (127, 107, 121 lines) and their index, change-log, map, counts, open-fork, summary and outline lines, against the 17 allowed sources.
2. No critical or high finding. 18 normal findings. The text is faithful to the sources: about 120 anchors and all counts I checked hold.
3. The main pattern is dropped qualifiers at restatements: the "core" caveat (D2-01), D^known's condition and "only known candidates" (D2-02), the "capability" homonym (D2-03), "provisional" in .1 (D2-04), E10's limits (D2-05), S0761's lineage (D2-14).
4. One [Ded] premise is misstated (𝓜, D2-06). One tension rests on a sentence read out of its table row (S0771 L808, D2-07).
5. Role tags: "(no sub-type fits)" is not a W8 role and is wrong for a [Ded] about an adviser's formula (D2-08).
6. Two candidate missed homes for the integration to judge: Proposition ≠ Assertion (D2-15) and epistemic plurality / "Kernel preserves; regimes reason", for which none of the three sections records the check owed by carry item 14 (D2-16).
7. Inputs to T8-12, T8-13 (e), T8-15 are stated as inputs, not answers; row 214 lists none (D2-13).
8. No coverage item is a loss of theory. SEQ holds.
9. Reported, not shown: the 27.0 % and 4.8 % overlaps (D2-12); the S-ID lines of §8.202 and later that cite these claims (not read).
10. Part A: one flag confirmed (map L375 "only"); the others are false alarms, with reasons in section 8.
Process independence: I saw no report of reviewer D, and ran every check myself on the frozen copy.

## 14. Coverage of my sections
§8.199, §8.200, §8.201: read in full, including .1, .2, .3, .4, .5, .6 and References (L1–128, L1–108, L1–122). Index L214–216, change-log L496–498, map L373–375, L562, L603, SUMMARY L27, L423–431, BOOK-OUTLINE L219–224, the three inventories, SCOPE, REVIEWER-NOTE, REVIEWER-INSTRUCTIONS and ROLE-CLASSIFICATION-PROPOSAL: read. Not read: §8.137, §8.147, §8.151, §8.189 and the rest of the earlier sections the claims cite for homes, except §8.65 C5, §8.70 C5 and §8.190 (grep lines only). Stated limits: I did not run R3 for D2-04, D2-08, D2-10 to D2-18 (see their R3 column) and did not check the S0713/S0715 and Ch. 2 homes the claims map to; where a home is cited, I took its content from the cited claim's header or from the inbound lines shown, not from a full read.

## 15. Files opened and commands run
**Files opened (Read tool or `sed`/`grep` on a literal path):**
- Lane files: `.../06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/COMMISSION-D2.md`, `REVIEWER-NOTE.md`, `SCOPE.md`, `QUALIFIER-PART-A.txt` (after Part B was written).
- `.../03-methodology/REVIEWER-INSTRUCTIONS.md`.
- `.../06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- `.../06-theory/manuscript/review/C205-S0755-S0761/STEP1-INVENTORY-W1.md`, `.../C206-S0763-S0767/STEP1-INVENTORY-W1.md`, `.../C207-S0768-S0773/STEP1-INVENTORY-W1.md`.
- In `.../CONSOLIDATION-S0755-S0786/BOOK-UNDER-REVIEW/06-theory/manuscript/chapter_08/`: the three section files (08.199, 08.200, 08.201); `08.00-index.md` (L205–220); `08.99-change-log.md` (L496–498); `08.65-…` (L156–166); `08.70-…` (L108–123, plus `grep` on it); `08.190-…` (`grep` only).
- In the copy: `06-theory/THEORY-MAP.md` (L373–375, L562–563, L603); `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` (L27, L423–431); `06-theory/manuscript/BOOK-OUTLINE.md` (L219–224).
- `CORPUS-ALLOWED.tsv` (one multi-pattern `grep -F`; not otherwise read).
- Corpus sources, via `grep -n -F` and `sed -n` on literal paths only: S0755, S0757, S0758, S0759, S0760, S0761, S0763, S0764, S0765, S0766, S0767, S0768, S0769, S0770, S0771, S0772, S0773.
- Scratch outputs written only to `/tmp/claude-1891886374/s/367339677447/scratchpad/reader-D2/`: `r2.txt`, `mech.txt`, `quote.txt`.

**Commands and searches run:**
- `ls` on a nonexistent copy path (disclosed above, an error).
- R2: `undefined_terms.py --help --root <copy>`, then `--root <copy> --no-corpus --scope 08.199-08.201`.
- R1: `register_home_check.py --root <copy>`.
- `mechanical_checks.py --root <copy> --files` (the three section files).
- `corpus_quote_check.py` (the three section files; reported 0 found, 0 not found).
- R3: `inbound_citations.py --root <copy>` for "§8.201 C4", "§8.201 C3", "§8.201 C2", "§8.199 C1", "§8.200 C1", "§8.200 C4" (each run once).
- `grep -n -F -e …` on the index (filenames of §8.65, §8.70, §8.191, §8.192); on §8.65, §8.70, §8.190 (plurality), §8.195 and §8.200 (CON-0033 homonym); on the three sections for forward references and for "regimes reason"/"Kernel preserves" (count 0 each).
- `grep -F` on `CORPUS-ALLOWED.tsv` for the 17 source file names (all found).
- Many `sed -n` and `grep -n -F` calls on the 17 sources for the anchors in section 9, plus `sed -n` on the scratch R2 output.
- Shell variables set but unused in some commands, one empty loop: disclosed above.
