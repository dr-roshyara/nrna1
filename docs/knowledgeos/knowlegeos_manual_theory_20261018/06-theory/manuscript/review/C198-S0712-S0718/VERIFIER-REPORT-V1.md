C198 V1 SETTLEMENT VERIFIER REPORT

**Starting context.** My starting context included the global and project CLAUDE.md files, the MCP server instructions, a git status snapshot and recent commit subjects. The git status lists the C198 files as modified (§8.192, the 08.00 index, the 08.99 change log, THEORY-MAP, W10-DEPENDENCY, WINDOW-NOTES, STAGE-EVENTS, SOURCE-SIMILARITY.tsv). The commit subjects include "C198 V1 commission: SOURCE-SIMILARITY.tsv has no C113 row; reference corrected before dispatch" and "C198 settlement verifier V1 commission and the GE's general scope check". None of this shows an outcome of the settlement, and I used none of it.

**Independence.** I am not the editor (the Professor), not the author of any wording verified here (the Professor or reviewer W1), and not a reviewer of window C198. I am a fresh session and have verified no other window. Independence here is of process, not of person.

**Method.**
- Each source was located through CORPUS-ALLOWED.tsv. The sha256 of S0712, S0713, S0715, S0716, S0718, S0408 and S0496 matched the list.
- S0715 and S0716 were read whole. S0718 was read at L1–60, L170–215, L236–312, L345–556. S0712 and S0713 were read at the cited blocks. S0408 was read at the blocks §8.107 cites.
- Homes were read whole at the claim or block: §2.8.8 (L245–300); §5.4 (definitions and C4); §8.107 (L3–9, L71–111); §8.134 (C2 header; C3 L108–126); §8.189 (C1 header, L34–35, L74); §8.190 (C2 block); §8.191 (C1 header; S0709's Claim tuple); §8.147 C1, §8.151 C2 and §8.180 C3 headers; §8.128.3; §9.20 (Th1, Th3); TODO T9-14 and T8-12; CON-0082 and CON-0083.
- The similarity figures were recomputed with a scratch script that uses the tool's measure (word 5-gram containment, `\w+`, lower-cased). It opened only S0718, S0408, S0716 and S0715 and wrote only to stdout. I did not run `source_similarity.py` itself, because it opens every earlier-read source in the read log.
- Every counter-evidence search is limited to the files and lines named. **None of the searches is exhaustive.**

## Edits table

Judgement abbreviations: F = faithful; FiP = faithful in part.

| Row | Source or home read | Judgement | Phrase read | Counter-evidence search (limit: these files and lines only) | Reason / exact fix |
|---|---|---|---|---|---|
| E-01a | .2 classes | F | .2: S0712, S0713, S0715 "An adviser reply"; S0716, S0718 "A synthesis document" | .2 class words for all five sources | 3 and 2. "authorship not shown" is carried. |
| E-01b | S0716 L59–64, L95–104; S0715 L7–25, L176–180, L333 | F | S0716 L61 "may not exist or may not be recognized"; S0715 L178 | grep exist/recogni/unresolved in S0715 and S0716 | Note: S0715's own Zero-B is "We don't know whether the dimension itself exists" (L333), and its example is a dependency "we haven't even conceived of" (L341). C3's body carries L333, so this does not change the judgement. |
| E-01c | §8.189 C1; §8.190 C2; S0716 L157, L248, L350, L383; S0718 L489–494, L526, L545; §8.107 | FiP | §8.189 C1 header: "a coverage percentage as a ratio of counts with a value only for a finite relevant set … a finite but unknown relevant set not treated" | §8.189 L34 (a), "Not treated" | "meaningless … in direction … under their premises": the premise "without a defensible denominator" covers a finite but unknown set, where §8.189 C1 says the ratio exists. **Fix:** "in direction with the book under their premises, the first for an infinite relevant set (§8.189 C1; §8.190 C2)". For T9-14, see Restatements R1. |
| E-02 | WINDOW-NOTES recheck note | F | header L3 now ends "cited as settled." | WINDOW-NOTES final recheck paragraph | The history is kept in WINDOW-NOTES. |
| E-03 | — | F | status line | — | Administrative. |
| E-04a | §2.8.8 E10 row, licence; §5.4 C4 limit 1 | F | "E10 only 'no known gap', never 'complete'"; limit 1 "Which set is meant must be said" | §2.8.8 L282 licence sentence | "in direction", "provisionally" and limit 1 are all carried. |
| E-04b | as E-01b | F | as E-01b | as E-01b | Same note as E-01b. |
| E-04c | C3 body; §8.134 C2 | F | "Both agree in direction" | §8.134 C2 header ("agreed") | The plain-language item matches the claim, which is weaker than the home. |
| E-04d | as E-01c; C4 | FiP | .1 item 5: "Each rule agrees in direction with a settled result, one only in part" | C4 body Rule 3: L440 "identity through change *open* (T9-14)" | Rule 3's own text (L440) is mapped to an open question, which this item does not say. **Fix:** "Each rule agrees in direction with a settled result, one only in part, and the identity rule leaves open how identity survives change (T9-14);". |
| E-05 | S0716 L59–64 | F | L61 verbatim | — | — |
| E-06a | S0718 L455–495, L526, L545 | F | L489, L494; L526; L545 | grep determined/candidate/admission in S0718 | — |
| E-06b | S0718 L184, L210, L355, L393–401, L538–541; S0713 L21, L299, L316–322; S0712 L351–357 | F | L184 "Strong confirmation"; L393–394 "Confirmation"; L539 "Strong support"; L541 "5 strong warnings"; S0713 L299; S0712 L356 | S0718 lens headings (no Śiva–Śakti, Gödel or Decision sections) | — |
| E-07 | S0712 L3; similarity | F | "Based on our discussion" (L3); 23.7% and 36.7% | recomputed: S0716 in S0715 23.7% (Jaccard 10.4); S0718 in S0408 36.7% (Jaccard 15.3) | Figures confirmed. Form note (not a fidelity matter): §4 places similarity in window administration. |
| E-08a | Rulebook §2 step 3a (3) | F | "Without evidence either way, the form is 'not shown independent'" | — | "a presumption" is the qualifier. |
| E-08b | S0712 L94–115; §8.191 (S0709 Claim = (Subject, Dimension, Value, Context, Time), L235) | F | S0712 L106 "Candidate:", L115 "we need to test this" | — | — |
| E-08c | S0712 L11–27, L261–298; §8.147 C1; §8.151 C2; §8.180 C3; §9.20 Th1, Th3; T8-12 | F | L12 "state of an observed object"; L266; Th1 "record is a sufficient state for Req's core"; §8.180 C3 "probability not belief, agreed in direction" | T8-12 row (ideal states) | "input to T8-12" is a weak [Int] routing, and it is stated as one. |
| E-09a | as E-08c | F | as E-08c | — | — |
| E-09b | as E-08b | F | as E-08b | — | — |
| E-09c | S0712 L261–291 | F | L273–289, two routes | — | — |
| E-10a | S0713 L460–506 | F | L476 "So perhaps the dimension itself is not"; L490 | — | — |
| E-10b | S0713 L464–494 | F | quotations exact | — | — |
| E-11a | §5.4 C4; §2.8.8 E7 row, "Added (pilot 2, file 4)"; S0715 L391–400 | F | §5.4 C4 "confirms the distinction E7 ≠ E2, but not E7's governed character"; S0715 L398 "DIMENSION = not applicable" | §5.4 C4: only these three are "Confirmed" | The L398 correction is right (L397 is "absent"). |
| E-11b | §2.8.8 L245–300; S0715 L150–180 | F | "the absence of a record is not a fact about the world"; "E4 and E5 are statements about knowledge, not about the world"; S0715 L166 "impossible or nonexistent" | §2.8.8 E1 row ("known to be empty") | [Int] and "by case" are carried. |
| E-11c | as E-01b; §2.8.8 E6, E10 | F | E10 "only found by search"; S0715 L12 | S0715 L399: S0715's own tree already has "DIMENSION = unresolved" | S0716 adds only the label "(Zero-B)", which the claim states correctly. |
| E-11d | §8.134 C3 (L108–126); S0496 L186–235 (cited by the home); S0715 L553–558, L664; S0716 L339–351, L391, L416 | FiP | §8.134 C3: "S0496's Boundary Zero (L192–198, L218–232) ends in '?' … its nearest book sense is Z1, 'a state before any transformation'"; S0496: Boundary Zero = "remove distinctions → ?"; S0716 L342 "2. **What is not represented**" | grep in S0716: "What is not represented" is at L342; "unrepresented boundary" is at S0716 L331 and S0715 L557 | **(1) Line reference.** The settlement's "correction" to L341 is wrong: L341 is "1. **What is represented**", and W1's L342 was right. **(2) Home misapplied.** §8.134 C3's Boundary Zero is the zero left by removing distinctions, nearest Z1 (neutral origin). It is not the boundary between what is represented and what is not. **Fix (C3 header):** replace `Zero as "the unrepresented boundary of a potentially unbounded knowledge space" (S0715 L557) in direction with Z1 for Boundary Zero (§8.134 C3), the record's boundary, the kernel to preserve "What is not represented" (S0716 L341),` with `Zero as "the unrepresented boundary of a potentially unbounded knowledge space" (S0715 L557), the kernel to preserve "What is not represented" (S0716 L342),` and, after `the world's knowability declined (§8.134 C3)`, insert `, for the record's boundary, not §8.134 C3's Boundary Zero, which removes distinctions and is nearest Z1 (§5.4)`. |
| E-11e | §8.189 C1 header and [Ded]; §8.190 C2 header and Provisional body; S0716 L157, L350, L383; S0715 L598 | FiP | §8.190 C2: "with D* infinite … confidence … is 0 … without the premise … bounded only by P(D* finite ∣ O)"; §8.189 C1: "a finite but unknown relevant set not treated" | §8.189 L34 "Not treated" | "not achievable" is F. "meaningless … where no finite relevant set is given" drops the home's limit: for a finite set that is not known, the ratio exists and is unknown. **Fix:** replace `in direction with §8.189 C1 where no finite relevant set is given,` with `in direction with §8.189 C1 for a ratio of counts where the relevant set is infinite, not shown where it is finite and not known (the ratio then exists, unknown; not treated in §8.189 C1),`. |
| E-11f | tool output | F | 23.7% | recomputed | — |
| E-11g | §8.128.3; .5 | F | §8.128.3 "record · the estate's research plan; no standing" | .5 line 5 | One tag. |
| E-12a | as E-11a | F | as E-11a | as E-11a | — |
| E-12b | as E-11b | F | S0715 L164, L166–169 | — | — |
| E-12c | as E-01b | F | body carries "S0715's own Zero-B is not knowing whether the dimension exists (L333)" | S0715 L341 | Same note as E-01b. |
| E-12d | as E-11d | FiP | body: "*in direction* with Zero as a boundary, Z1 for Boundary Zero (§8.134 C3), for the record's boundary. The kernel to preserve 'What is not represented' (S0716 L341)" | as E-11d | **Fix:** replace from `"the unrepresented boundary of a potentially unbounded knowledge space" (S0715 L557): *in direction* with Zero as a boundary, Z1 for Boundary Zero (§8.134 C3), for the record's boundary. The kernel to preserve "What is not represented" (S0716 L341),` with `"the unrepresented boundary of a potentially unbounded knowledge space" (S0715 L557), the kernel to preserve "What is not represented" (S0716 L342),`. Keep the rest of the sentence, and append: `§8.134 C3's Boundary Zero is another sense, what remains when distinctions are removed, nearest Z1 (§5.4), not this boundary.` |
| E-12e | as E-11e | FiP | body: "which gives a coverage percentage a value only for a finite relevant set, where no such set is given" | as E-11e | **Fix:** replace `which gives a coverage percentage a value only for a finite relevant set, where no such set is given;` with `which gives a coverage percentage, as a ratio of counts, a value only for a finite relevant set, where the relevant set is infinite; where it is finite but not known the ratio exists and is unknown, a case §8.189 C1 does not treat, so "meaningless" is *not shown* there;`. |
| E-12f | §8.189 C1 L35; S0715 L303 | F | "Knowledge(B) > Knowledge(A) … *a rival within the line*" | — | — |
| E-12g | Rulebook §2 step 3a (4); tool | F | "near-copies form one family (… above about 20%)" | recomputed | — |
| E-13a | similarity tool; per-section script; §8.107 L3–9, L74–111 | FiP | recomputed by `#` section: convergence table 95.9%; Rule 1 87.5%; Rule 2 0.0%; Rule 3 42.9%; Rule 4 80.0%; Rule 5 76.5%; Rule 6 69.2%; architecture 68.8%; transitions 64.7%; anti-hallucination 58.3%; closing insight 84.6% | WINDOW-NOTES N-2 lists only "Rules 1, 4, 5 76.5–87.5%" | Not every rule repeats S0408 at 58–96%: Rules 2 and 3 are at 0% and 43%. The 58% belongs to the anti-hallucination section, which the header does not name. "[measured]" is not a §4 label. **Fix:** replace `its convergence table, rules, diagram, transitions and closing insight from 58% to 96% by section [measured]` with `its convergence table, Rules 1, 4, 5 and 6, diagram, transitions, anti-hallucination section and closing insight from 58% to 96% by section, Rules 2 and 3 at 0% and 43% (measured; WINDOW-NOTES)`. The 36.7% and the §8.107 mappings "in direction" are F: §8.107 L75–85 maps reification, interpretation, same word and history "agree"; topology and expression–meaning "no counterpart"; identity "open". |
| E-13b | S0718 L485–495, L526, L545 | F | L526; L545 | — | — |
| E-13c | S0715 L29, L277–283, L668; §8.107 L6–8 | F | S0715 L277–283 quotes match S0408 L84–90; S0715 L668 "separation requirements" ≈ §8.107 L8 (S0408) | S0715 similarity row: best source S0408 at 1.0% | "may be S0408, not shown" fits the evidence. |
| E-13d | §8.107 L76, L9; S0408 L74–90; S0718 L44–71 | FiP | §8.107 L76: "*agree for evidence; for meaning no counterpart …; on standing, F is 'not recognized'* … the source merges two theses (homonym, lineage)"; L9: "**indeterminacy of translation** … against **underdetermination** by evidence …, which the source merges" | S0718 L48 "indeterminacy of translation is a perfect Zero-lens example", L52 "Translation is underdetermined by evidence"; S0408 L78 has the same | S0718 inherits the merger that §8.107 qualifies for S0408, and C4 does not carry it. **Fix (Rule 1):** append `; and, as §8.107 notes for S0408, the synthesis merges indeterminacy of translation with underdetermination by evidence (L48–52), a homonym`. **C4 header:** after `F on standing "not recognized" (§8.107)` insert `, indeterminacy of translation merged with underdetermination by evidence, a homonym`. |
| E-13e | S0718 L440; §8.107 L81; T9-14 row | F | §8.107 L81 "item identity through change open, T9-14"; T9-14 is widened to "an item's identity through change" | — | — |
| E-13f | as E-13b | F | — | — | — |
| E-13g | as E-13a | FiP | Lineage body: "the rules (L433–447, 77–88%)" | per-section figures above | **Fix:** replace `the rules (L433–447, 77–88%)` with `Rules 1, 4 and 5 (L433–435, L442–447, 77–88%) and Rule 6 (L448–452, 69%), Rules 2 and 3 (L436–441) at 0% and 43%`. The rest is F (lenses 16–56%; Validation Lens 0%; closing insight 85%). |
| E-14a | as E-08c, E-13e | F | "None decided." | — | — |
| E-14b | as E-13e | F | — | — | — |
| E-14c | as E-01b | F | — | — | — |
| E-14d | §5.4 C4 limit 3; §8.189 C1 | F | limit 3 "completeness requires a defined universe of discourse" | — | — |
| E-14e | as E-13b | F | — | — | — |
| E-15a | C2 [Ded] body | F | "finite composite"; "L11 read as identity" | — | — |
| E-15b | as E-11e | F | — | — | Withdrawal matches the finding. |
| E-16a | — | F | References row lists §8.107 | — | — |
| E-16b | — | F | References row lists T9-14 | — | — |
| I-1 | C1 header | FiP | index: "three adviser replies and two syntheses, authorship not shown, not shown independent of C194–C197, a presumption of shared lineage" | C2–C4 for a C194–C197 lineage statement: none | The index widens to all five sources what C1 states for S0712. **Fix:** `three adviser replies and two syntheses, authorship not shown; S0712 not shown independent of C194–C197, a presumption of shared lineage;`. |
| I-2 | C3 | F | "E7's distinction from E2 (not its governed character)"; "not E4 against E5" | — | — |
| I-3 | C3 | F | "agreed in direction"; "the record's boundary and typed absence in direction (§8.134 C3)" | — | It does not repeat Z1, so it stays faithful. |
| I-4 | C3, C4 | FiP | "in direction under their premises (§8.189 C1; §8.190 C2)" | — | **Fix:** `in direction under their premises, the first for an infinite relevant set (§8.189 C1; §8.190 C2)`. |
| I-5 | C4 | F | "identity through change open (T9-14)"; "a tension only on a literal reading" | — | — |
| M-1 | C1 | FiP | "not shown independent of C194–C197 (a presumption of shared lineage)" | as I-1 | **Fix:** `S0712 not shown independent of C194–C197 (a presumption of shared lineage)`. |
| M-2 | C3 | FiP | "E9 and E10 (§2.8.8; §5.4 C4)" | C3: "E10 within §5.4 C4's limits (limit 1 …)" | **Fix:** `E9 and E10 (within §5.4 C4's limit 1)`. |
| M-3 | C3, C4 | FiP | "S0716's 'meaningless' and 'not achievable' in direction under their premises" | title and index carry "stronger in wording" | The map drops "stronger in wording" and the premise. **Fix:** `S0716's "meaningless" and "not achievable" stronger in wording than their source, in direction under their premises, the first for an infinite relevant set`. |
| N-1 | §8.134 C3; T9-14 | FiP | "§8.134 C3 (the record's undecidedness, typed absence, Z1 for Boundary Zero)" | as E-11d | **Fix:** `§8.134 C3 (the record's undecidedness, typed absence; not its Boundary Zero)`. |
| N-2 | tool output | F | per-section figures as listed are accurate | recomputed | It reports Rules 1, 4 and 5 only. **Recommended:** add "Rule 6 69.2%; Rules 2, 3 0.0%, 42.9%". |
| N-3 | change-log row 321 | FiP | "W1-03 (§8.134 C3 cited: … Z1 for Boundary Zero)"; "W1-04 (… in direction under their premises …)" | — | **Fix:** `W1-03 (§8.134 C3 cited: the record's boundary, typed absence; not Boundary Zero)`; `W1-04 (… in direction under their premises, "meaningless" for an infinite relevant set only …)`. |
| N-4 | SOURCE-SIMILARITY rows "C198" | F | S0716 23.7 (S0715); S0718 36.7 (S0408) | recomputed both | The other three rows were not recomputed (limit: only two pairs allowed). |

**P-01** is judged in the rows above (E-01c, E-04d, E-07, E-13a, E-13c, E-13d, E-13e, E-13g, E-14a, E-14b, E-16a, E-16b, I-4, I-5, M-1, M-3, N-1, N-2).
- The figures 36.7% and 23.7% are confirmed.
- The per-section figures are not faithful as generalised to "the rules" (E-13a, E-13g).
- The two §8.107 qualifications are carried, but a third §8.107 qualification (the homonym) is not (E-13d).
- SETTLEMENT §1's P-01 paragraph needs the same fixes: "rules" → "Rules 1, 4, 5 and 6 … (Rules 2 and 3 at 0% and 43%)", and "two qualifications" → "three qualifications … and the merger of indeterminacy of translation with underdetermination by evidence (homonym)".

## Restatements

- **R1. Title and .1 item 5 do not carry Rule 3's open identity (C4, E-13e).** The title says "its six rules in direction with settled results, one in part," with no T9-14; the index and map do carry it. **Title fix:** insert `identity through change open (T9-14),` after `one in part,`. For .1 item 5, see E-04d.
- **R2. The "meaningless" premise (title, index, map, change log).** See E-01c, I-4, M-3 and N-3.
- **R3. Line reference and Z1 outside the section.**
  - SETTLEMENT §1 intro: replace "S0716's "What is not represented" is L341 (W1: L342)" with "S0716's "What is not represented" is L342, as W1 gives it".
  - Change-record E-11d: change "(S0716 L341)" to "(S0716 L342)".
  - SETTLEMENT §1 W1-03 "Resolved when": replace "for Zero as a boundary (Z1 for Boundary Zero) and" with "for".
  - SETTLEMENT §3, QC row: the "for Boundary Zero" flag disposition lapses once the Z1 wording is removed.
  - N-1 and N-3: as above.
- **R4. Lineage widened (index and map).** See I-1 and M-1.
- **R5. Map E10 without limit 1.** See M-2.
- **R6. Index drops "within the line" (minor).** The index has "a graded knowledge a rival (§8.189 C1)"; the claim says "a rival within the line". **Fix:** `a graded knowledge a rival within the line (§8.189 C1)`.
- **Checked and carrying their claim's wording:** C1–C4 headers against bodies (apart from the rows above); .2 tensions (xi), (xiii)–(xv); .4; .6; SETTLEMENT §3. Index row 207, map line 366 and change-log row 321 carry none of the replaced wording that §5's restatement search lists; I spot-checked "two adviser replies", "collapsing E6 (a)", "E4 kept from E5", "not a copy" and "without scope" against the current text.

## Dispositions table

| Item | Judgement | Phrase read | Reason |
|---|---|---|---|
| W1 access deviations, recorded | supported | W1 report: "I ran `ls …/manuscript/SUMMARIES/ \| head -2`"; "One shell loop contained glob patterns … printed nothing" | Disclosed; no finding cites either. |
| Ω/D* level mix, no edit | supported | W1: "The level mix … is OPEN, not raised as a finding"; C3 body: "the difference cannot be computed by the observer, only Represented(K_t) can [Int]" | — |
| World-level kind, no new map topic | supported | C3: "nonexistence is a statement about the world, which the record carries only as a determined negative for an item examined (E1) [Int]"; §2.8.8: "E4 and E5 are statements about knowledge, not about the world" | — |
| Appendix F, Z2 caution | supported | W1: "Z2's own caution about S0208 … is not carried; I raise no finding"; C3 cites Z2 as "a **lens applied to the knowledge state**" (S0721 L49) | C3 does not rely on S0208. |
| SUMMARIES/08.SUMMARY.md | supported | fixed-string count for "8.192": 0 | Rerun by me. |
| Gate count / read whole | supported (as recorded) | WINDOW-NOTES: "each started with `close_source.py --start`, read whole in one pass"; "16 of 25 … 21 of 25" | The tool output was not shown to me (reported, not shown). |
| QC flags (8) | supported | C1 header "not shown independent"; C2 L40 "holds only if"; C3 L50 "only as a determined negative"; C3 L53 "Z1 for Boundary Zero"; C3 L54 "only for a finite relevant set"; C4 L64 "holds only on a literal reading"; V flags at L34 and L43 are body mappings | The disposition is accurate to the current text. The "for Boundary Zero" item lapses with the E-11d/E-12d fix. |

## R3

- `R3-SETTLEMENT.txt` was read: claim 0, concept 0, section-only 0, so it lists no file:line to read.
- The record's account matches the file. §4's coverage of index row 207 and map line 366 was checked through the restatement rows above.
- **Observation:** W1's own R3 run reported a section-only citation at map line 366, plus concept-level lines (E9, E10, CON-0214). The settlement's run shows 0, and §4 does not explain the difference. Those concept-level lines are not changed by this settlement (CON-0082 and CON-0083 are still PROVISIONAL, wording unchanged). I did not rerun `inbound_citations.py`; it is not on my list.
- **Disposition:** read; no location to dispose of; account accepted with this observation.

## Summary

- Change-record rows judged: 63 (E-01a to E-16b, 51; I-1 to I-5; M-1 to M-3; N-1 to N-4).
  - Faithful: 47.
  - Faithful in part: 16 (E-01c, E-04d, E-11d, E-11e, E-12d, E-12e, E-13a, E-13d, E-13g, I-1, I-4, M-1, M-2, M-3, N-1, N-3).
  - Not faithful: 0.
- P-01: faithful in part (E-13a, E-13d, E-13g; SETTLEMENT §1 paragraph).
- Restatements needing a fix: 6 groups (R1–R6).
- Non-edit dispositions: 7 supported, 0 not supported.
- R3: read; 0 locations.
- **Main points:**
  1. The S0716 line "correction" to L341 is wrong; L342 is right.
  2. §8.134 C3's Boundary Zero (Z1) is misapplied to S0715's "unrepresented boundary".
  3. "meaningless" drops §8.189 C1's limit for a finite but unknown set.
  4. P-01's section figures are generalised to all six rules.
  5. P-01 omits §8.107's homonym qualification.

## Files opened

All under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/`.

**Manual-theory files** (under `docs/knowledgeos/knowlegeos_manual_theory_20261018/`):
- Method and review folder:
  - `06-theory/manuscript/review/C198-S0712-S0718/VERIFIER-COMMISSION-V1.md`
  - `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole)
  - `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` (§7, L206–225; headings)
  - `03-methodology/RULEBOOK-v1.6.md` (headings; §2–§7, L88–213)
  - C198 folder: `SETTLEMENT.md`; `SETTLEMENT-DIFF.txt` (L1–63; L64–154 via filtered output); `REVIEW-REPORT-W1.md`; `CHECK-REPORT-SETTLEMENT.md`; `R3-SETTLEMENT.txt`; `W10-DEPENDENCY.md`; `WINDOW-NOTES.md`; `STAGE-EVENTS.tsv`
- Chapter 8:
  - `08.192-…md` (whole)
  - `08.00-index.md`: rows "| 8.192 |" and the rows used to find §8.107, §8.128, §8.134, §8.147, §8.151, §8.180, §8.189, §8.190, §8.191
  - `08.99-change-log.md` (rows with "C198")
  - `08.107-…md`, `08.134-…md`, `08.189-…md`, `08.190-…md`, `08.191-…md`, `08.147-…md`, `08.151-…md`, `08.180-…md`, `08.128-…md` (lines as listed under Method)
  - `TODO.md` (T8-12 row)
- Other chapters and records:
  - `chapter_02/02.00-index.md` (2.8 row) and `chapter_02/02.08-…md` (headings; L245–300)
  - `chapter_05/05.00-index.md` (5.4 row) and `chapter_05/05.04-gap-operator.md` (claim headings; L22–32, L81–98)
  - `chapter_09/09.00-index.md` (9.20 row); `chapter_09/09.20-the-state-space.md` (Th1, Th3 lines); `chapter_09/TODO.md` (T9-14 row)
  - `06-theory/THEORY-MAP.md` (the "- **Window C198**" line); `06-theory/CONCEPT-REGISTER.tsv` (header; CON-0082, CON-0083)
  - `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` (fixed-string count only)
  - `tmp/corpus-reading/SOURCE-SIMILARITY.tsv` (header; rows with "C198"); `tmp/tools/source_similarity.py` (read)

**Corpus** (through `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`, fixed-string rows S0712, S0713, S0715, S0716, S0718, S0408, S0692, S0709, S0721, S0496):
- S0716 (whole); S0715 (whole); S0718 (parts listed under Method); S0712 (L1–30, L84–118, L258–300, L350–360); S0713 (L15–36, L296–335, L456–506); S0408 (L74–92, L940–980, L1005–1016, L1155–1165; plus keyword grep); S0496 (L186–235).
- S0692, S0709 and S0721 were not opened; their allowed-list rows were only looked up.

## Commands and searches

- `wc -l` on the commission files; heading greps on the template and the rulebook; `sed` reads of the line ranges above.
- `grep -n '^-'` / `'^@@'` over the saved diff outputs (tool-result files in the session folder); `grep` for "8.192" and "C198" in those outputs.
- Index lookups by fixed-string "| 8.107 |", "| 8.128 |", "| 8.134 |", "| 8.147 |", "| 8.151 |", "| 8.180 |", "| 8.189 |", "| 8.190 |", "| 8.191 |", "| 2.8 ", "| 5.4 |", "| 9.20 |".
- `grep -F 'C198'` on SOURCE-SIMILARITY.tsv; `grep -F` for each S-ID on CORPUS-ALLOWED.tsv; `sha256sum` of the seven source files.
- Exact-phrase greps in S0716: "What is not represented", "not achievable", "unrepresented boundary", "NOT a reason".
- Keyword greps (`-niE`): S0716 "unresolved|exist|recogni"; S0715 "exist|recogni|quine"; S0718 "determined|candidate →|admission|indetermina"; S0408 "indetermina|underdetermin".
- Greps in the named section files: §8.107 "S0408|Quine|T9-14|underdetermin"; §8.134 "C2/C3/Boundary Zero/Z1"; §8.189 "C1|C2|[Ded]|Knowledge(B)|finite relevant|not treated"; §8.190 the C2 block (awk); §8.191 "Subject, Dimension" and the C1 header; §8.147 C1, §8.151 C2, §8.180 C3 headers; §8.128.3 "research plan"; §9.20 "Th1|Th3".
- TODO greps: "T9-14" (chapter_09) and "T8-12" (chapter_08). Register greps: CON-0082, CON-0083 and the status word. `grep -cF '8.192'` on 08.SUMMARY.md.
- Checked S0718's tail (`awk` line count, `od`): the file has 556 lines with no final newline.
- Scratch script `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/5efbc843-db06-4834-8413-0f6779d15e69/scratchpad/sim.py`, run with `python3 -I`. It uses the tool's measure on S0718/S0408 and S0716/S0715, plus per-`#`-section containment of S0718 in S0408; output to stdout only.
- No git command; nothing edited; no globs, recursive searches or directory listings over corpus or book folders; nothing opened in `00-access/`; no corpus text sent outside.
