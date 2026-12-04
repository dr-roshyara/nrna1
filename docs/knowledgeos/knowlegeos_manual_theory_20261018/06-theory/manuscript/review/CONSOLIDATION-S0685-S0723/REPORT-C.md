CONSOLIDATION S0685–S0723: REPORT C

**Starting context (D-T1).**
- **Instruction files I was given:** the user's global CLAUDE.md, the repository's `nrna1/CLAUDE.md` and `nrna1/.claude/CLAUDE.md`. These are product and engineering rules (Laravel, EP-01, session logs). I did not use them. I wrote no plan, no session log and no commit.
- **Repository state:** the git status (branch `election-flow-updated`, modified and untracked files) and five recent commit subjects about this consolidation were shown to me. I did not use them, and I ran no git command.
- **Prompts I used:** the reviewer agent prompt (read-only; report as text; list every file and command) and the dispatch message (paths, scratch directory, report form).
- **Not used:** the MCP server instructions.

**Process independence.** I saw no other reviewer's report, no settlement, no window record and no git history. Independence here is process independence, not personal independence.

## 1. Assessment

- **Reliability.** §9.15–§9.18 are reliable within their stated premises. The derivations I checked (§9.15 R3/R4; §9.16 R2 (a)–(b); §9.17 R1, R2, R4 C1–C5; the soundness and monotonicity of g1 in §9.18) hold step by step.
- **Largest risk: stale text.** Several passages state as open or absent what the book decided later:
  - the primitive question (decided in frame by deliverable 1 (ii) and §9.22);
  - Q4's reference (decided by U2 (a));
  - the tombstone reading (decided at §9.16 R5 v3).
  These appear in claims, in the index, in the register and in R1's dependency table.
- **Second risk: restatements drop conditions.** The index, summary and theory map drop conditions that the claims carry: "not attested" needs no completeness rule only *if* it is shown as "not attested in the record at this cut"; "only two differences" is the Principal's framing, not a derivation; fault containment for marks is compared only on records that are in D_W.

## 2. Findings (ranked)

All findings are type *defect* unless marked otherwise. No perspective claim was found. The one "confirmed independently" (§9.16 L112) names reviewers, not the Professor's own checks.

| ID | § | Finding | Sev. | Found under | Class | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|---|---|
| C-01 | 9.15 R8 (c) L176; 9.15.7 L203; 9.15.10 L281; 9.16 R1 L74; 9.16 R7 L370, L388; index L25 | Stale against a later decision. The text says "Whether occurrence is a kernel primitive … is still not decided. No primitive set is fixed", and that R7 stays provisional with its line returned to the Principal. Since 2026-11-27, deliverable 1 is decided as (ii): the primitives are the record's kinds and fields with A_T (§9.22 L161). §9.22 rows 25 and 28 class occurrence as **I, W** (a world assumption). §9.22 L62–68 splits "primitive" into five senses, and says R7 (ii) "decides nothing" (L66). §9.8's index row already carries "superseded in frame by deliverable 1 (ii), §9.22 L161"; §9.15 and §9.16 do not. | high | step 3 (stale); checklist: existing homes | missed home | §9.22 L17, L66, L161, row 25 L140, row 28 L143 | Restate R8 (c) as follows: under (ii), occurrence is neither a field nor a member of A_T, so it is not a primitive in the P-field or P-axiom sense; it is a world assumption (§9.22 rows 25, 28). R7 survives only as the P-concept test, with "decides nothing" (§9.22 L66). Cite §9.22 L161. | §9.9 L81: reassess. §9.15 L281, §9.16 L74, L388: correct. §9.19 L185, L218: unaffected (they use R7 (ii) as Int). Register CON-0193 follow-up ("adoption of §9.16 R7's test"): reassess. | R8 (c), R7 and their restatements cite §9.22 and state the primitive sense they use. |
| C-02 | 9.16 R7 L380; R1 L77 | L380 says R7 is "undefined for a candidate read only by Q4, which has no reference definition yet". R1's Q4 row says "untouched: the obstacle stays". Both contradict §9.19 L396 (U2 (a), 2026-11-01: "R7 (ii) now applies to candidates read by g1") and §9.10 L179 ("the condition is met"). | high | step 3 (contradiction between sections) | missed home | §9.19 L396; §9.10 L179 | Restate L380 and L77 under U2 (a): Q4's reference is g1 (§9.19.9). | §9.19 L396 is the home. §9.22 L66: unaffected. | Both lines cite U2 (a). |
| C-03 | 9.16 R1 L71; index L26; register CON-0194 | R1's H1′ row says "under the Professor's reading of the retained fields, returned. Open: … how a removal is recorded". R5 L344 and L357 say both were decided in v3 (§9.13 L60). The index also keeps "under a reading returned", "F36 options recommended" (adopted, R6 L359) and "test proposed" (R7 is adopted provisionally). CON-0194's follow-up still lists "F22: (C + K) or (C + O) (Principal)" and "C19 review of v2–v3". | normal | Part B (restatements); step 3 | other (stale text) | L71, L344, L357; index L26; register L195 | Update the row, the index words and the follow-up column. | T9-07 (TODO L17): unaffected. | Updated. |
| C-04 | THEORY-MAP L572; register CON-0194 meaning | Both state as R4c's "Consequence" that "(C + O) differs from (C + K) only in whose record carries the uses and who may move ownership". R4c L253 and R4d L227 label "only two" as "the Principal's framing, not a derivation", with availability as a third difference (L228, L235). | normal | Part B (map line, register) | dropped qualifier (label lost; "only" kept as a derivation) | §9.16 L227–228, L253 | Carry the label and the third difference. | §10.4 L112; §10.5 L144, L162, L308, L311: unaffected (they do not restate "only two"). | Map and register carry the label. |
| C-05 | 9.17 R3 (a) L130; plain-language item 3 L22–23 | Claim (a) and item 3 state the impossibility only "without a trusted [shared] order/clock". The scope note (L137) and (c) (L164) add a second decidable route: authenticated acceptance (a kernel attestation, assumed unforgeable). Item 3 also drops (b)'s premises: E is exact, and no member was lost before t_E (L141–143). | normal | Part B | dropped qualifier (conditionally) | L130, L137, L141–143, L164 | (a): "without a trusted shared order **or authenticated acceptance**"; item 3 to carry (b)'s two premises. | CON-0264 meaning (register L265): reassess. Map L567: unaffected. | Done. |
| C-06 | index L28; 09.SUMMARY L32 | Both say '"Not attested" needs no completeness rule'. The claim (L173) says "**not needed, if** 'not attested' is read **and shown** as 'not attested in the record at this cut'". Item 3 (L38) and §10.2 L206 keep the condition. The summary also drops "under stated conditions" for the class. | normal | Part B (index, summary) | dropped qualifier (conditionally) | L38, L173; §10.2 L206 | Restore "if shown as … at this cut". | §10.2 L206, L219: unaffected (they keep it). | Done. |
| C-07 | 9.18.1 item 4 L39; CON-0273 meaning; map L550 | These say containment holds for W's clauses "for values and for marks". Result 2 (L228) compared marks only "where the record is also in D_W" (311 of 311). The 89 records outside D_W, which are the records that breach a W clause, were "not compared". So check 33 does not show containment for marks under a breach. It would follow by construction from (c5), but the section does not state that derivation for breach records. | normal | step 3 (scope); Part B | other (a source-internal scope outside the closed set) | L224, L227–231 | Either derive marks containment for breach records from (c5), labelled Ded, or scope the restatements to records in D_W. | CON-0273 inbound: §9.18 L213 and register L274 (correct). §8.39 L17, §8.91 L18: unaffected (they cite (c1)–(c3)). | Done. |
| C-08 | THEORY-MAP L567 | Shows `[CON-0261 ~]`. The register and §9.17 L87 have VALIDATED (consolidation S0503–S0527). | normal | Part B (map line) | dropped qualifier (wrong status word) | register L262 | Change to `[CON-0261 ✓]`, "within one designation". | CON-0261 inbound (34 lines): only map L567 carries a status mark; the rest are unaffected. | Done. |
| C-09 | 9.15 K1 cell L74 | The cell says "§8.14 C5, §8.17 C5, CON-0212 and CON-0237 point here" (detectability of loss). §8.14 C5 (L54) and CON-0212 concern absence in an unrealized store and bear on §9.15 **L4**. Neither names K1 (grep: no "K1" in §8.14 or in CON-0212's row). Only §8.17 C5 / CON-0237 state that a loss is detectable where something surviving points to it. | normal | anchors check; cited-concept check | other (anchor) | §8.14 L54, L58; §8.17 L69 | Drop §8.14 C5 and CON-0212 from the K1 cell, or point them to L4. | §8.14 L14: unaffected. | Done. |
| C-10 | 9.15 References L299; 9.17 References; 9.15 References | S0078's row lists "L250", which the text corrected to L248 (L127, L213). Sources cited in the bodies are missing from the reference tables: S0090 (§9.15 L105), S0071 (L154), S0142, S0183 and S0190 (§9.17 L166, L216, L243). | normal | anchors check | other (references row) | S0078 L248 (census 35/35) and L258 (6 of 37 / 37 of 37) checked in the source | Correct the row; add the missing sources. | none | Done. |
| C-11 | 9.18.3 L91 | The §9.10 Q4 row says "reference definition **absent**". This is stale since U2 (a). | normal | step 3 | missed home | §9.19 L396 | Add the U2 (a) note. | none | Done. |
| C-12 | index L25; 09.SUMMARY L29 | Both say "Guarantees G1–G6 rest on kernel assumptions K1–K7". G5 rests on "its own premises (commission B)" (L67), not on any K. | normal | Part B | other | L67 | "G1–G4, G6 rest on …; G5 on §9.14's premises". | none | Done. |
| C-13 | 9.17 R2 header L72; 9.16 L322 | R2's header says "(Ded)". The restatement itself is "a re-axiomatisation, not a derivation" and "the Professor's definitional choice" (L87, L114); only the old-K2 derivation and the independence results are Ded. Separately, §9.16 L322 labels "holds in the model (Ded)" over a random check of 300/400 sequences. | normal | Part B (labels) | dropped qualifier (wrong label) | L87, L114; §9.16 L322 | Label the restatement "Ded for the consequences; definition for K2-d/w/r". Label the random-check part "model check, form only". | CON-0261: unaffected (its basis cell already says re-axiomatisation). | Done. |
| C-14 | 9.18.5 heading L125 | The tag `[CON-0271 · validated]` heads premises (i)–(v) and G8. The register gives G8 to CON-0272 (PROVISIONAL, "G8 supported by the model only"). Read as written, G8 appears validated. | normal | concept check (tags) | other (role/records tag) | register L272–273 | Move the tag to "The class rule g1" (L192). | CON-0271 inbound: §8.148 L34, L89 (unaffected). | Done. |
| C-15 | 9.16 R4d L225 before R4c L249; 9.18.4 L107; 9.15 K1/K2 cells | SEQ: R4d uses R4c, which comes later (the note says so). The v8/v7/v5–v6 history blocks interleave the decided rule. §9.18.4 uses D_S, D_W and W before §9.18.5 (i) L130–132 defines them. Each is flagged in the text, and Rulebook §4 places such repairs at the chapter's rotation, which is now. | normal | SEQ order | other | L195, L225; §9.18 L107, L130 | Reorder within each section at this rotation, keeping the claim numbers. | none | Done, or the reason for keeping recorded. |
| C-16 | 9.18.7 L248, L261 | The test reads "any value of an area's answers", and the conclusion says "scoped to values". T9-25's resolution scopes it to **CE*'s** values. L258 itself says W's class after a removal "is not shown" (T9-13). So "removal is record-keeping" is shown for standing only. | normal | Part B; TODO coverage | other | TODO L35; L258 | Write "CE*'s values" at L248 and L261. | §10.4 L53: unaffected. | Done. |
| C-17 | 9.15 L10–25; 9.16 L20–35 (and similar headers) | Version and review history inside the sections (C19, W-4 and the like). Rulebook §4 says sections hold theory only and that existing text is brought into line at its chapter's rotation. | normal | architecture view / form (out-of-theory observation) | other | Rulebook v1.6 §4 L151 | Move the history to 09.99 at this rotation. | none | Done. |

## 3. Concept verdicts (§9.15–§9.18)

| CON | Verdict | Reason | Scope | Role (register) |
|---|---|---|---|---|
| 0193 | PROVISIONAL | R1–R5 are Ded under DB-1, C1 and D. The K/L classification is Int. R8 (c) is stale (C-01). | records in D_S | core: correct |
| 0194 | PROVISIONAL | R2 is shown under unordered ties by model checks. R3 is a sketch. The extended identity is unchecked (T9-18). Rows are stale (C-02, C-03). | given cut; each record in D and the merge in D | split core/supporting: correct |
| 0261 | VALIDATED (second, independent) | R1's proof, the old K2 within one designation, and the three countermodels (K2-w, K2-r, K1 independent) all check. The label issue (C-13) does not defeat it. | within one designation | core: correct |
| 0262 | INVALID: restated, consistent (§9.17.6 L308; register) | — | — | role column empty: tag it, or record that INVALID rows take no role |
| 0263 | INVALID: restated, consistent (§9.17.6 L309) | — | — | empty: as above |
| 0264 | PROVISIONAL | (c) rests on an attestation assumed unforgeable and on the declared mover. (a) is not updated (C-05). | one serialised kernel | core: correct |
| 0265 | VALIDATED (second) | The steps of C1–C5 check by hand. The model's 384,000 worlds are reported, not re-run. | exact list, not survivor-derived, no write between check and act | core: correct |
| 0271 | VALIDATED (second) | g1: a shown class is forced (Kleene soundness), and settling a U input never changes a shown class. Checked by hand. The U-row over-approximation is stated. | decided definition (T9-17 (b), Q-B, U2) | core: correct |
| 0272 | PROVISIONAL | Adopted at S0. G8 rests on the model only. erst is not shown necessary. | — | core: correct |
| 0273 | PROVISIONAL | Result 1 is empirical on a sample. Result 5 holds by construction. (c3) is an Int reading. The marks scope is unstated (C-07). | (c1)–(c5) | core: correct |

**Cited concepts, checked for correct use:**
- CON-0150, 0214, 0217 and 0221 at §9.18.3: correct.
- CON-0212 at §9.18 L94: correct ("different sense"). At §9.15 L74: misused (C-09).
- CON-0239, 0243, 0251, 0252, 0254, 0257 and 0259 at §9.17: spot-checked, consistent with the register.

## 4. Coverage (pointers and TODO rows)

| Pointer or row | Status | Home |
|---|---|---|
| §9.15 L280 → §10.2 L206, L219 | resolved elsewhere, correct | §9.18.5 (v) |
| §9.18 L174 → §10.1 L82 | quotation verbatim ("without a guarantee that it is well-founded") | — |
| §9.18 L263 → §10.4 R0′ L53 | correct | — |
| §9.16 L93 → §10.5 PL-4 (L88) | correct | — |
| §9.16 L231 → §8.14 C6 (L61) | correct | — |
| §9.15 L74 → §8.14 C5, CON-0212 | wrong target (C-09) | §9.15 L4 |
| §9.17 L166 → §8.28 C2 (S0190 L25) | correct | — |
| §9.13 L26, L48, L60, L105, L109, L137, L339 (cited from §9.15, §9.16, §9.18) | all correct | — |
| §9.15 L94 → §9.16 L318; §9.15 L148 → §9.18 L221, L231; §9.18 L253 → §9.16 L79; §9.18 L258 → §9.16 L349, L84; §9.17 L243 → §9.16 L336 | correct | — |
| T9-07, T9-11, T9-13, T9-14, T9-15, T9-18 | still open, consistent with the sections | — |
| T9-08 | (a), (d), (e), (f) open, consistent with §9.17.5 | — |
| T9-09, T9-10, T9-12, T9-16, T9-17, T9-19, T9-20, T9-25 | resolved, applied (T9-25 only in part: C-16) | — |
| T9-24 | open; L133 correct | — |
| "addendum to be recorded by the Governance Engineer" (§9.18 L45, L76, L107, L295; T9-19, T9-20) | possibly stale; cannot be checked without the decision record | — |

## 5. Summary lines (09.SUMMARY L28–32)

| Line | Judgement |
|---|---|
| L28 | restates the block heading: correct |
| L29 | adds (G5 on K1–K7, C-12); "values" is narrower than R3's "values and marks", acceptable |
| L30 | restates: correct |
| L31 | restates. CON-0265 (R4) is missing, a settled result, minor |
| L32 | drops a qualifier: "if shown as …" and "under stated conditions" (C-06) |

## 6. Qualifier check

**Part B, by hand (done first).**

| Claim | Body sentence | In or out |
|---|---|---|
| §9.15 R1 (Ded) | "CE*'s answers depend on these and on nothing else, except K4" | inside |
| §9.15 R1 (Ded) | G5 "its own premises" | inside (the index is outside, C-12) |
| §9.15 R2 (Ded, under A1 recognized) | "Entitlement is G2: internal, relative to the inputs" | inside; the A1-as-fact sentence is marked as such |
| §9.15 R3 (Ded, under DB-1, C1) | "*Scope:* values and marks"; "No clause reads attribution itself" | inside |
| §9.15 R4 (Ded/Int) | "This holds within §9.9 T2.2's scope" | inside |
| §9.15 R5 (Ded, definitional) | "H5 restricted to recognized standing holds by definition" | inside |
| §9.15 R8 (Ded (a)–(b)) | "dissolved … for the kernel's answers" | inside. (c) is stale (C-01), not a dropped qualifier |
| §9.16 R2 (Ded) | (a) "in D unless the merge is refused or … fails D's designation clauses"; (b) "If ties … by … content" | inside |
| §9.16 R3 (Ded sketch) | "not checked law by law" | inside |
| §9.16 R4 (sufficient, not iff) | "(i) Sufficient" | inside |
| §9.16 R4c (Ded) | "only in two things *(… not a derivation …)*" | inside; map L572 and register are outside (C-04) |
| §9.16 R5 (Ded) | "This holds under two conditions"; "This is definitional" | inside; index L26 is stale (C-03) |
| §9.16 R7 (Int, provisional) | "Adopted provisionally as Int" | inside; index "proposed" is stale (C-03) |
| §9.17 R1 (Ded) | "*Scope:* predicates on entries only" | inside |
| §9.17 R2 (Ded) | "a re-axiomatisation, not a derivation"; "proved within one designation"; "a sketch, not a proof" | inside; header label (C-13) |
| §9.17 R3 (Ded) | "(a) therefore holds only without such a source" | inside, but claim sentence L130 and plain item 3 are outside (C-05) |
| §9.17 R3 (Ded) | "a conservative classification, not a decision" | inside |
| §9.17 R4 (Ded; model) | "*Scope:* no write between the check and the act" | inside |
| §9.18.5 (v) | "not needed, if … read and shown" | inside; index and summary outside (C-06) |
| §9.18.6 (Ded from (c1)–(c5)) | "for the sample, the equality is empirical"; "where the record is also in D_W" | inside; item 4, register and map outside (C-07) |
| §9.18.7 | "scoped to values" | in part (C-16) |
| §9.18.9 | "Not shown necessary" | inside; index row consistent |

**Lines checked by hand:**
- 09.00-index L25–L28;
- THEORY-MAP L42, L195, L199, L205, L550, L567, L572 (the map has no turn-6 or turn-7 summary line for §9.15–§9.16; F22 L141, F26 L145 and F36 L155 were read only in part, cut at 600 characters);
- 09.SUMMARY L28–L32;
- register rows L194–195, L262–266, L272–274.

**Part A (afterwards).** `QUALIFIER-PART-A.txt` lists no section among §9.15–§9.18. It lists only the 8 of 30 sections that hold C-numbered qualified claims, so the R-numbered results of Ch. 9 were not parsed. There is no flag to dispose of. The tool flagged none of my hand-found drops (C-04 to C-08, C-12, C-13, C-16). Its silence here means no coverage, not a clean result.

## 7. Checklist (REVIEWER-NOTE item 11)

| Item | Result |
|---|---|
| Existing homes | C-01, C-02, C-11 |
| Divergence in method | none: these are theory turns, not source readings |
| Carried qualifiers | E10, §8.189 C1 and "Kernel preserves" are not cited in these sections; CON-0080 is not cited |
| Homonyms | "attestation", "completeness" and "safe" are split by the index's list (L41); NOT ATTESTED (CON-0212) is kept apart (§9.18 L94): no finding |
| Evidence classes and empty answers | "not attested" = no live entry (§9.18 L69); U never shown as not attested (L144); T9-15 open: no finding |
| [Ded] premises | C-13 (labels); C-07 (marks) |
| A source's grade | §9.16 L341 "established in the corpus (per work item)": S0071 L71 marks it "Observed", and S0137 L367 limits it, a limit the idea column carries; no finding |
| Restatements | C-03 to C-06, C-12 |
| "What does not hold" | §9.15.11, §9.16.10, §9.17.6 and §9.18.11 follow from their claims |
| Lineage | §9.17 L276 (S0300 and S0253 one line); §9.18 L99 (S0887 and S0888 one line): correct |
| Standing | R4a decisions quoted as the Principal's verbatim, with the Professor's choices labelled: correct |
| Anchors | quote tool: 41 found, 0 not found. Spot-checked by hand: S0078 L248, L258, L163, L218; S0300 L454, L1008, L1041, L1204, L1286; S1519 L234 (whole); S0183 L175, L196; S0090 L11; S0142 L232 (paraphrase acceptable); S0190 L25; S0071 L71; S0137 L367. Defects: C-09, C-10 |

**Mechanical checks, unresolved references.**
- §52.52 (§9.15 L220) is S0947's own section number.
- §92.10, §92.31 and §92.45 (§9.16 L176) are numbers inside S1519's quoted line.
- All four are a source's internal numbering, so none is a finding.

## 8. R2 (`--scope 09.15-09.18`)

| Candidate | Judgement |
|---|---|
| TURN8 (tier A, 09.17 L326) | a log label in the prior-work line; no term; not a finding |
| evidence-area | = W, defined at §9.18 L132 |
| store-known | glossed at L237 |
| carry-across | defined at §9.17 L44 |
| survivor-derived | glossed at L229 |
| containable | defined by the criterion at L234 |
| record-level | (c4), L223 |
| maximal | quoted definition, L160 |
| crowded | "(all in {1, 2})", §9.16 L129 |
| linear (extension) | L99 |
| order-independence | R2 |
| once-only | defined by its laws, L166 |
| composed-system | §9.11 R3's reading |
| misdirected | M2 |
| performative | Austin row |
| tamper-evident | Ext |
| dangling | §9.13.2 |
| timing | individuated at L382 |
| migration-plan | a source title |
| classifiable | R3 |
| unauthorised | T9-12 (c) |
| record-level, maximal | as above |

All other tier-D candidates in scope are ordinary English with no term sense. Each was judged one by one; none is a finding: misreport, submission, alarm, alteration, annotate, duress, depended, exhaust, staying, band, forking, spread, accounted, backdated, behalf, conversely, broke, signing, telling, plainly, mistaken, recency, disprove, attache, elimination, showed, usable, overall, taking, worded, losing, received, contained, initial, irreversible, placing, separating, annulling, dutie, logs, prepared, listing, restore, sample, truthful, handling, misse, clear, logged, whenever, intact, omitted, comparing, verifie, weakened, covering, omission, honest, told, combine, implicit, although, automatic, void, withdraw, arrive, annulled, arise, refusing, saying, issuance, covered, serie, toward, existed, relied, addressed, message, goes, happened, empirical, instead, reconciled, claimed, contribution, missed, checking, duty, select, presuppose, copie, figure, compared, unique, replaced, organisation, branch, satisfie, passed, themselve, dropped, provide, settle, assistant, otherwise, previou, like, refute, evaluated, collapse, quotation, reache, cost, ties, closing, fourth, resolve, strongest, asked, refutation, take, treat, something, authorised, unless, restate, until, restatement, define, plain, come, leave, place, changed, once, rest, still, keep, settlement, agree.

## 9. Summary (≤ 15 lines)

1. The four sections hold within their premises. The proofs checked are R3/R4 (§9.15), R2 (a)–(b) (§9.16), R1, R2 and R4 (§9.17), and g1's soundness (§9.18).
2. Two high findings, both stale text: the primitive question (C-01) and Q4's reference (C-02).
3. Fifteen normal findings (C-03 to C-17): stale rows and status words, dropped conditions in restatements, anchors and labels, SEQ order, and history in the theory text.
4. Concept verdicts: CON-0261, 0265 and 0271 VALIDATED (second verdicts); 0193, 0194, 0264, 0272 and 0273 PROVISIONAL; 0262 and 0263 INVALID, consistently restated.
5. Role tags are correct where present. CON-0262 and CON-0263 have none.
6. Part A gave no coverage of these sections. Part B found eight restatement drops.
7. Every TODO row these sections name is consistent, except that T9-25 is applied only in part (C-16).

## 10. Limits

- I did not re-run any model (ce_model, anchor_model). Model figures are reported, not shown.
- Section-level R3 outputs (§9.15: 518 lines; §9.16: 391; §9.17: 229; §9.18: 790) were filtered by grep for the claims I correct. Lines outside those filters are not disposed one by one.
- Not checked: the decision record ("addendum to be recorded"); the theory-map lines for F22, F26 and F36 in full; the reference anchors of S0915, S0969 and S0991 beyond the quote tool.
- The time budget of about 60 minutes was exceeded.

## 11. Access disclosures and out-of-scope observations

- **Deviation:** one `ls` of the reviewers' folder, the top level only (names: BOOK-UNDER-REVIEW, C3-TERMS.tsv, COMMISSION-A/B/C/D/D2/E/G/H.md, COPY-MANIFEST.txt, INTEGRATION-COMMISSION.md, QUALIFIER-PART-A.txt, REVIEWER-NOTE.md, SCOPE.md). It is not a book or corpus folder. I opened no file it showed that I may not open, and no finding relies on it.
- I read 09.SUMMARY L1–34, beyond L28–32; I judged only L28–32.
- I reached no file named in REVIEWER-NOTE item 5, nothing in 00-access, and no git history.
- One line out of scope: the register's CON-0193 meaning still carries v3–v8 history text after its "current core"; this is a matter for the register's form.

## Files opened (all read-only)

Lane root L = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018`. Copy C = `L/06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/BOOK-UNDER-REVIEW`.

**Review files and rules:**
- `L/06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/REVIEWER-NOTE.md`, `SCOPE.md`, `COMMISSION-C.md`, `QUALIFIER-PART-A.txt`;
- `L/03-methodology/REVIEWER-INSTRUCTIONS.md`; `L/03-methodology/RULEBOOK-v1.6.md` (headings; L147–238);
- `L/06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (grep only).

**Copy, read whole:** `C/06-theory/manuscript/chapter_09/09.00-index.md`, `09.15-the-trust-boundary.md`, `09.16-reassessment.md`, `09.17-the-designated-record-and-its-anchors.md`, `09.18-evidence-in-the-record.md`, `TODO.md`.

**Copy, read in part:**
- `C/06-theory/manuscript/SUMMARIES/09.SUMMARY.md` L1–34;
- `C/06-theory/THEORY-MAP.md` (grep; L550, L567, L572);
- `C/06-theory/CONCEPT-REGISTER.tsv` (header; rows CON-0193, 0194, 0212, 0233, 0237, 0261–0265, 0271–0273);
- `09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md` (grep U2);
- `09.10-required-capabilities.md` (grep Q4);
- `09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md` (grep; L64–70, L110–118, L155–165);
- `09.13-the-evaluator.md` (L26, L48, L60, L105, L109, L137, L339);
- `chapter_10/10.00-index.md` (grep); `10.01-subdomains.md` L82; `10.02-bounded-contexts.md` L206, L219; `10.04-context-map.md` L53; `10.05-published-language.md` (grep PL-4);
- `chapter_08/08.00-index.md` (grep);
- `08.14-a-historical-claim-is-not-falsified-by-later-acts.md` (grep; L54–61);
- `08.17-adopted-is-not-verified-and-the-record-must-outlast-prose.md` (grep);
- `08.18-one-writer-is-not-one-record-and-checkable-is-not-checked.md` (grep C1);
- `08.20-a-quarantine-is-a-hold-and-order-between-records-needs-a-citation.md` (grep C4);
- `08.28-the-kernel-is-a-mechanism-not-a-meaning-and-nothing-in-the-estate-attests-identity.md` (grep C2).

**Tools (read):** `L/tmp/tools/undefined_terms.py` (`--help`; L200–220).

**Corpus:** `…/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (head; grep). Read at the lines cited above, all from the allowed list:
- S0078 `docs/knowledgeos/reviews/KOS-ARCH-BASELINE-003-domain-model-refinement.md`;
- S0300 `docs/knowledgeos/architecture/KOS-AIP-GOV-STATE-DURABILITY-MIGRATION-PLAN.md`;
- S1519 `docs/knowledgeos/brainstorming/verification/spec/STEP-VERIFY-083-100.md`;
- S0183 `docs/knowledgeos/architecture/KOS-AIP-GOV-STATE-DURABILITY-MIGRATION-PLAN-AMD6-SUMMARY.md`;
- S0090 `docs/knowledgeos/reviews/2026-08-19-KOS-AIP04-DISCOVERY-001-independent-verification-2-amendment1.md`;
- S0142 `docs/knowledgeos/reviews/KOS-AIP-GOV-STATE-DURABILITY-MIGRATION-PLAN-AMD6-ARCHITECTURE-REVIEW.md`;
- S0190 `docs/knowledgeos/reviews/KOS-AIP-GOV-STATE-DURABILITY-DV-CORRECTION-REVIEWER-ELIGIBILITY-DECLARATION-8a525719.md`;
- S0071 `docs/knowledgeos/reviews/KOS-ARCH-BASELINE-003-bc7-domain-model-proposal.md` (L1–6, L71);
- S0137 `docs/knowledgeos/reviews/KOS-AIP-GOV-STATE-DURABILITY-MIGRATION-PLAN-AMD3-ARCHITECTURE-REVIEW.md` (L367).

## Commands and searches run

1. `ls` of the reviewers' folder (top level); `mkdir -p` of the scratch directory.
2. `wc -l` and `wc -c` of the four sections.
3. R1: `python3 -I tmp/tools/register_home_check.py --root C` → 0 flags, 5 untagged homes.
4. R2: `undefined_terms.py --root C --no-corpus --scope <file paths>` (crashed: the scope format was wrong); `--help`; `sed -n 200,220p` of the tool; then `--scope 09.15-09.18` → 1 tier-A and about 160 tier-D candidates in scope.
5. `mechanical_checks.py --root C --files <the four files>` → 391 resolved, 4 unresolved, 0 duplicates.
6. `corpus_quote_check.py <the four files>` → 13, 21, 7 and 0 quotations found; 0 not found.
7. `test -f` on five candidate paths in the copy.
8. Greps (`grep -n`) on named copy files for: U2; Q4; R7, R8 (c), occurrence; "five senses"; I and W marks; §9.1[5-8] in THEORY-MAP; "trust boundary", "reassessment" and CON IDs in THEORY-MAP; the register rows; section file names in the 10.00, 08.00 and 09.00 indexes; PL-4; C6, C2, K1, §9.15, C5, C4, C1 in the Ch. 8 files; verified, proved, confirmed, established in my four sections.
9. `sed -n` reads of the lines listed under "Files opened"; one `python3 -I` regex snippet on S0078 L258 (a context print).
10. Rulebook: `wc`; `grep "^#"`; read L147–238. ROLE proposal: `wc`; grep for the role terms.
11. `QUALIFIER-PART-A.txt`: `wc`, `head`, grep for 09.1x and §9.1x, grep of the section headings.
12. R3 (`inbound_citations.py --root C`): "§9.15 R8" (refused: the tool does not read R-claims); "§9.15", "§9.16", "§9.17", "§9.18", "CON-0193", "CON-0194", "CON-0261", "CON-0264", "CON-0271", "CON-0273". Their outputs were grepped for R8, R7, L380, L77, R4c, R4d, "only two", (v), "completeness rule", 9.18.6, containment, 09.21 and 09.22.
13. `ls` of my own scratch directory.

Outputs are in `/tmp/claude-1891886374/s/115116713397/scratchpad/readers/C/` (r1.txt, r2.txt, mech.txt, quote.txt, r3_*.txt). I made no edit in the repository.
