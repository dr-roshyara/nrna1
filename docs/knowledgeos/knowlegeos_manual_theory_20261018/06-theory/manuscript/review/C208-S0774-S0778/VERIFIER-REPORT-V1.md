C208 V1 SETTLEMENT VERIFIER REPORT

Verifier V1 (Sonnet), window C208 (S0774–S0778), commission `VERIFIER-COMMISSION-V1.md` (committed 705ab78cc). Paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`. "Book" means `06-theory/manuscript/chapter_08/`, and "folder" means `06-theory/manuscript/review/C208-S0774-S0778/`.

## 0. Starting context, independence, limits

**Starting context.**
- The session carried the user and project CLAUDE.md files and a git-status snapshot.
- It also carried five recent commit subjects. They include "window C208 review and settlement … before verification", "window C208 settlement status wording … before verification" and "GE commission of a window settlement verifier".
- The commission itself states the GE scope check (3/5, then 5/5).
- I used none of this for content. The subjects name no outcome beyond what the commission says.

**Independence.** I am not the editor, not the author of any wording verified, and not a reviewer of this scope. I am a fresh session and have verified no other window.

**Limits.**
- I read RULEBOOK-v1.7 at L1 and a fixed-string search for "control 2" only, not whole.
- I read the whole of `REVIEWER-INSTRUCTIONS.md`, `CONSOLIDATION-BRIEF-TEMPLATE.md` §7, SETTLEMENT.md, `SETTLEMENT-DIFF.txt` and `REVIEW-REPORT-W1.md`.
- Homes were read at the cited claims, not each file whole:
  - §8.136 C1–C3 and §8.137 C1–C3 were read whole; §8.147 L1–60 was read, which covers C1–C3.
  - §8.201 C1–C4 were read whole.
  - §8.39 C1 and §8.125 C1 were read whole.
  - §8.129 C3 was read whole.
  - For §8.189 C1/C4, §8.180 C1–C4, §8.151 C1/C4, §8.200 C2 and §8.199 C4, I read the claim headers or the cited bullets.
- I did not open §8.35 C3, §8.134 C1, §8.195 C2, §8.200 C4, §8.189 C1 bodies or §8.151 C1 bodies. Their cited use is unchanged by the settlement, or they are reached through the homes above.
- I did not open the concept register. No edit adds a CON-ID.
- I did not rerun `inbound_citations.py`.
- Index row 217 and map line 376 were read from the "+" side of `SETTLEMENT-DIFF.txt` and located in the live files by single-file `grep -n -o` and `grep -c` on those files. I did not open `THEORY-MAP.md` whole.
- I cannot verify the before-copies. They are not in the repository, and I may not use git.
- I could not judge W1's copy list. `COPY-LIST-STEP2.txt` and the briefs are outside my list.

## 1. Edits table

Every change-record row was judged: E-01 to E-27 plus E-09b, E-22b and E-24b (30 rows), and I-1, M-1, N-1 and N-2 (34 rows).

Sources read, with lines (Sx = corpus source on CORPUS-ALLOWED.tsv):
- S0774 L29, L64, L85, L348, L360, L393, L415–416, L506, L562, L578–587, L625–628, L798–804, L862, L868, L940–988.
- S0775 L1–140, L326–376, L460–466, L1090–1098, L1290–1310, L1360–1372, L1434–1458, L1629–1662.
- S0776 L1–260, L300–430, L730–840, L868–1010.
- S0777 L105–165.
- S0778 L438–530, L560–575, L596–608, L738–790.
- S0765 L399–403.

Homes: §8.39 C1, §8.125 C1, §8.129 C3, §8.136 C2/C3, §8.137 C1–C3, §8.147 C1, §8.151 C1 header, §8.180 C4 header, §8.189 C4 header, §8.199 C4, §8.200 C2, §8.201 C1–C4, §10.2 G7.

| Row | Judgement | Phrase read (source or home) | Counter-evidence search (not exhaustive) | Reason / fix |
|---|---|---|---|---|
| E-01 title | faithful | §8.147 L9 "defines no knowledge"; §8.201 L62 "one more rival within the line against a book that defines no knowledge (§8.147 C1)"; §8.180 title "not-well-posed without its criterion"; §8.136 C3 header "agreed for counting content, with no counterpart within D"; §8.129 C3 "a divergence only if it confers standing"; §8.136 C2 L90 "The route of knowing (not carried)" | grep of S0775 for "Known", "Knowledge Atom", "working abstraction"; of S0776 for "route", "provenance"; §8.136 and §8.137 for "route of knowing" | Title carries "without its criterion", "where it confers standing", "for counting content, with no counterpart within D", "not carried for content", "[Int]" and the "[Ded, from the file's own terms]" tags. Note: "a divergence for standing where it confers standing" is redundant but not wrong. The C3 §8.39 C1 item is no longer in the title; index and map carry it (observation only). |
| E-02 | faithful | L5 "**drafted** (window C208; reviewed W1; settlement edits applied, awaiting verifier V1)" | none needed | Matches the C207 form and the commission's account of the check. |
| E-03 | faithful | §8.129 C3 "If it confers standing, it diverges"; §8.147 L9 | S0775 L1531 "Epistemically Accepted knowledge is an assertion that has been justified…" | "one more definition of knowledge offered to a book that defines none" is supported. |
| E-04 | faithful | §8.136 L105 "Agreement for counting content; no counterpart within D"; "g1 counts no entries" | S0776 L876–896 | Both qualifiers present. |
| E-05 (ix)–(xiv) | **faithful in part** | See the four defects below. | S0775 L124–135, L351, L1613–1658; S0776 L153, L174, L190, L205–210, L409; S0777 L132–144; S0778 L445–451, L517–521, L603 | See below. |
| E-06 | faithful | §8.200 C2 L47 "KnowledgeExtent(K_{t+1}) > KnowledgeExtent(K_t) because no ordering on knowledge is defined"; S0774 L960–963 "We need a mathematically defensible notion of K_{t+1} ≻ K_t" | S0765 L790, L807; grep of S0774 L940–988 | The "restatement" is of the ordering question. S0774 asks for the notion rather than reusing the formula. This is acceptable as worded; .4 says "ordering question restated". |
| E-07 | faithful | S0774 L64 "O_t = (X_t, P, A, C, \tau, S)", L85 "S ⊂ X_t"; S0765 L401 "S ⊂ X_t"; §8.200 C2 header "S ⊂ X_t (S0765 L401) ill-typed as written … input to the consolidation's S-18" | S0774 L798–805 | All three line numbers hold. "(§8.200 C2)" is the correct anchor. The removal of ≻ from "design candidate" is not itemised in the row (see section 3). |
| E-08 | faithful | §8.201 C1 body (gaps) | S0774 L527–552 | "in direction" carried. |
| E-09 | faithful | S0774 L862 "trigger dimension discovery indirectly"; §8.201 L60 "The termination reading … holds for S0767's Zero, not for S0771's" | none | Carried. |
| E-09b | faithful | S0775 L13, L463, L1454; §8.201 L62; §8.136 C3 four definitions | S0775 L642 | "a further rival" and "[Int]" carried. |
| E-10 | faithful | §8.129 C3 header and body "a divergence only if it confers standing" (verbatim) | none | The quotation is exact. |
| E-11 | **faithful in part** | §8.199 L69, L77 "CandidateDimension ≠ KnownDimension … *a restatement within the line*"; §8.201 C2 header "a design candidate, not adopted" | §8.199 C4 and §8.201 C2 for "adopt", "hold" | The edit says "which the book holds for dimensions". Both homes record candidates before acceptance as the line's own restatement or a design candidate, not as the book's holding. See F5. |
| E-12 | faithful | S0775 L13 "the smallest meaningful unit of knowledge"; L1297 "Knowledge Atom = Epistemically Qualified Assertion"; L1307 "our working abstraction" | none | Quotations match. |
| E-13 | faithful | §8.129 C3 | none | Carried. |
| E-14 | faithful (observation) | §8.136 C3 L105; §8.136 C2 L83 and L90; §8.137 C2 L91 "Input to G7 for content" | S0776 L765–774 | The route-of-knowing half is accurate. Observation: the "evaluation in direction with logical state kept apart from confidence" half pairs mode against evaluation with the home's logical state against confidence, a different pair. It is hedged "in direction" and [Int]. S0778's Support/Conflict split (L481, L517–521, L560–566) fits better. No fix required. |
| E-15 | faithful | W1-12 role tag | none | Wording carried. |
| E-16 | faithful | §8.136 L105 "g1 counts no entries" | S0776 L876–878 | Carried. |
| E-17 | faithful (same observation as E-14) | S0776 L744–748; §8.136 L90 | none | Carried. |
| E-18 | faithful | S0776 L930 "The conflict exists at the Knower's decision/goal level, not at the proposition level."; L950 "may produce a normative conflict" | grep of S0776 L496–1165 for "resolve" | The source never says the conflict is resolved. "remains for the Knower" is an [Int] reading, consistent with §8.189 C4. |
| E-19 | faithful | S0778 L481, L487, L517–521, L560–566; §8.136 L83, L90 | none | Support and Conflict are separate components. |
| E-20 | faithful | S0778 L767, L775 "Conflict Resolved:"; §8.39 C1; S0776 L930 | none | §8.39 C1 is correctly dropped for reclassification. |
| E-21 | faithful | as E-19 | none | Carried. |
| E-22 | faithful | §8.200 L47 | none | Carried. |
| E-22b | faithful | role tag | none | Carried. |
| E-23 | faithful | §10.02 G7 row "mode of knowing … not carried" | none | Carried. |
| E-24 | faithful | S0778 L767, L775; S0776 L930 | S0778 L771–783 | S0778 also adds "Arjuna has a moral conflict" as a proposition. "the conflict of duties remains" is [Int] and consistent with that. |
| E-24b | faithful | S0776 L976–996; §8.151 C1 header "Difference, Incompatibility and Falsehood kept apart"; §8.189 C4 header | §8.201 C1 L29 and L32 "Statement_Type … a new dimension (L940)" | No home for descriptive/normative kinds with distinct epistemic semantics was found in the cited homes. §8.201 C1's Statement_Type is a related, not identical, record (limit stated). |
| E-25 | faithful | S0774 L64, L85; §8.200 L38 | none | Carried. |
| E-26 | faithful | §8.147 L9; §8.201 L62 | none | Carried. |
| E-27 | **faithful in part** | S0774 L582–587: 95, 90, 95, 85, 70 average 87.0, so the arithmetic is exact; L585 "Most verified, some unverified."; W1 §3: "its strongest rival is '87% is a coverage ratio'" | grep of S0774 L556–650 for "coverage" and "verified" (hits at L565 and L585 only) | The rival recorded ("computed, the mean") is not W1's rival ("a coverage ratio") and does not answer it. The Invariants note (L585) gives the coverage reading partial support. See F6. |
| I-1 | **faithful in part** | §8.201 L32 "the smallest unit stays not well posed, no criterion stated"; §8.180 title "not well-posed without its criterion" | none | The index row reads "the smallest unit not well posed (§8.180 C4; §8.201 C1) [Int]" without "without its criterion". C2's header and body carry the condition. See F8. All other index restatements check out: standing condition, "for counting content, with no counterpart within D", route of knowing, §8.189 C4 reclassification, §8.39 C1 kept for C3, inputs. |
| M-1 | faithful | W1-05's four qualifiers present: "against S0771's (§8.201 C3)", "not of items", "in direction" for support and for the conflicts. "[Ded, from the file's own terms]" is present ×3. | none | The knowledge-atom item is carried without the smallest-unit clause (an omission, not a drop). |
| N-1 | faithful | S0775 L362 "### 7.4 Value Judgment", L364 "Killing one's grandfather is wrong.", L367 KA_5 with Assumed; S0776 L976–996 and L996 "should **not all share the same epistemic semantics**" | TODO L20–27 | Verbatim. The row has the same column shape as T8-15. |
| N-2 | **faithful in part** | change-log L499 | none | It restates W1-01's "the smallest unit not well posed" without its condition, like I-1. Optional fix F8b. All other W1 summaries in the row match the settlement. |

### E-05 defects

- **(x) S0775 "Lord(K) → Candidate Knowledge" (L1658) against S0774 "Lord ≠ Fact Generator".**
  - Both sides speak of candidates, so the pair shows no tension.
  - The difference is a wider Lord: S0775 L1633–1640 "Suggest new knowledge", against S0774 L415 "Suggests candidate dimensions".
  - See F1.
- **(xi) "S0776's transition table giving Unknown two rules".**
  - L153 is in §4.2 (transition rules); L174 is in §4.3 (evidence thresholds). They are two tables.
  - See F2 (optional).
- **(xiii) "(L135, L144)".**
  - "No Contradictions" is at S0777 L137. L135 is "Reliable Source".
  - The Professor's own L check flagged this quotation and the edit mis-fixed it. See F3.
- **(xiv) "Confirmed, Rejected and ABSENT (S0775 L124–135) with no place in Σ".**
  - S0778 L451 places Confirmed: "**Confirmed** describes evaluation, not acquisition."
  - Rejected and ABSENT appear only in the old Σ (L445). See F4.
- (ix), (xii) and the first half of (xiv) are faithful: L351, L409 with L210 and w_i at L423, L517–521 with L190, L603.

### W1 flagged-qualifier checks

- **W1-04 ("no counterpart within D").** Present at title, .1 item 4, C3 header, C3 *lattice* body, index and map.
- **W1-05.** Present in map line 376.
- **W1-08 ("where it confers standing", §8.129 C3).** Present at title, .1 item 2, C2 header, C2 *Acceptance*, index and map. Title, index and map write "where it confers standing", which drops the home's "only if". That is the home's own sufficient-direction wording, "If it confers standing, it diverges". I treat it as faithful.
- **W1-10 ("in direction").** Present in the C1 *The review* and *Zero* bodies.
- **"[Ded, from the file's own terms]".** Present at the three title, index and map places.
- **Knowledge atom as a rival.** "a further rival within the line against a book that defines no knowledge (§8.147 C1)" is §8.147 L9 and §8.201 L62's own words. "the smallest unit not well posed (§8.180 C4; §8.201 C1)" is §8.201 L32's own words, with the condition kept everywhere except I-1 and N-2.

## 2. Diff against the record

- **Hunks without a row: none.** All three hunks of `SETTLEMENT-DIFF.txt` map to rows.
  - Hunk 1 (title, status, .1 items 2 and 4) is E-01 to E-04.
  - Hunk 2 (.2, C1–C4 headers and bodies, .4) is E-05 to E-25 and E-27.
  - Hunk 3 (.6) is E-26.
  - The index hunk is I-1 and the map hunk is M-1.
- **Rows without a hunk: none for E, I and M.** N-1 and N-2 are appended files, outside the diff by design. Their lines read as the record states: TODO L27 (the file has 27 lines) and change-log L499.
- **Part of a hunk not itemised in a row.** In C1 *The reply's corrections* (L33), "K_{t+1} ≻ K_t (L960)" was removed from the sentence "are a design candidate". E-07's "What" does not say so. See F13 (optional).
- **Not checked.** I cannot verify the "-" side (the before-copies).
- **Line numbers.** All E-row line numbers match the settled file: L5, L10, L12, L25, L30, L32–34, L38, L40, L43, L48, L51–53, L57, L61–62, L68–70, L74, L76, L90.

## 3. Restatements that do not carry their claim's wording

| Place | Defect | Fix |
|---|---|---|
| Index row 217 | Drops "without its criterion" | F8 |
| Change-log L499 | Same drop | F8b (optional) |
| C1 *The review* | Says "'87%' is a grade by the document's own judgement", without the mean granted in .4 | F7 (optional) |
| .2 (x), (xi), (xiii), (xiv) | See section 1 | F1–F4 |
| C2 header | "which the book holds" | F5 |
| .4 C1 challenge | Different rival from W1's | F6 |
| SETTLEMENT §1, §4, §6 | Cross-reference and count slips | F9–F12 |

Restatements that do carry the claim:
- Title.
- .1 items 2 and 4.
- C1 to C4 headers and bodies for the added items.
- .4 coverage, components and S-18 entries.
- .6.
- Map line 376 and the status lines.
- No other restatement carries replaced wording.

## 4. Dispositions

| Item | Judgement | Phrase read | Reason |
|---|---|---|---|
| W1-11, Arjuna E_1 item not taken | **Supported**, with an anchor note | S0776 L316 (not L317): "E_1 = (Arjuna's Memory, Historical Knowledge, "Bhīṣma is my grandfather.", High Reliability …)"; L319 "Assertion moves from Unknown → Assumed."; L153 "Unknown \| Direct Observation \| Observed"; L174 "Unknown → Assumed \| Any evidence" | E_1's type is Historical Knowledge, so L153 does not apply, and the result agrees with L174. L317 is a bare "$$" line, so §3's "(L317)" is an anchor slip. See F9. |
| W1-11 "in part" acceptance | Supported as a disposition | Six W1-11 items taken as (ix)–(xiv) and the E_1 item not taken | The wording defects of (x), (xi), (xiii) and (xiv) are under E-05. |
| W1-09 "in part" form | Supported as W1's second option, with the E-11 overstatement | W1: "Or cite §8.199 C4 'in part'" | "which the book holds" is not the homes' own word (F5). |
| §3 STAGE-EVENTS row 2 | Supported | Row 2 stamped 05:25:16Z, 75 s after the W10 row (05:24:01Z), for 5,981 lines | It is a recording time, noted in WINDOW-NOTES L25. The per-source stamps in START-TIMES and READ-LOG are outside my list. |
| §3 W1 Limits | Supported | W1 Limits (read homes by header or excerpt; RULEBOOK L1–191; quotations spot-checked; 08.SUMMARY not on its list) | No edit needed. `SUMMARIES/08.SUMMARY.md` has no "8.202" hit, so no summary line restates a claim (search limit stated). |
| §3 W1 next steps 2–4 | Supported | .4 carries T8-15 and the rival in C2; item 10 left to consolidation | E-23 is the only edit. |
| T8-16 routing | Supported | Header "Descriptive, normative, causal and decision propositions" | Verified against S0775 L364–367 and S0776 L996. |
| T8-15 routing (pre-existing in the draft, W1's step 2) | Observation only | T8-15 L26 lists S0733 notation overloads | Its text does not mention epistemic-state components. Not a settlement edit; not judged further. |
| Unnumbered point (C1 challenge) | Faithful in part | See E-27 | F6. |
| Question 11 git reliance | **Supported** | `grep` of §8.202: only "commitment" (L25, L41) and "commitments" (L61); no "git" and no 9–40-character hex string | W1 Appendix B item 11 and SETTLEMENT L7 agree with the section as it stands. The only draft hash is in the change-log row and SETTLEMENT L3. |
| §7 (a) TODO row corrected, only L27 changed | Supported as a record | §7 L106: "The file's only change is the new last line L27" | The verbatim quotation is S0775 L364. I cannot verify "only L27 changed" without a before-copy. |
| §7 (b) guessed §8.201 path, nothing read | Supported as a record | §7 L107 | Consistent with WINDOW-NOTES L25. |
| §7 (c) status wording failed the scope check | Supported | §7 L108; the check was 3/5 then 5/5 | Matches the commission's account. |
| §7 (d) change-log row before R3 | Supported | R3-SETTLEMENT.txt lists change-log L499 as a hit | The row preceded the run. |
| W1's access as disclosed | Supported as disclosed | REVIEW-REPORT-W1 start and Appendix C | I cannot test W1's brief or copy list. No W1 finding, change-record row or §8.202 text depends on output that must have come from beyond what W1 disclosed. W1-04's pointer to "consolidation agenda item 10" came from settlements W1 discloses reading. |

## 5. R3

I read R3-SETTLEMENT.txt (28 lines) and every location it lists: change-log L499, TODO L27 and map line 376.

- **Hits.**
  - Map line 376 is a section hit for C1, C2, C3 and C4.
  - Change-log L499 is a section hit for C1 to C4.
  - TODO L27 is a section hit for C1, C2 and C4, and a claim hit for C3 ("§8.202 C3"). All three read correctly.
- **The account in §4 is inaccurate.**
  - It says "map line 376 (M-1) and the change-log row L499 (N-2)" and "No claim citation of §8.202 elsewhere".
  - TODO L27 (N-1) is a hit, and for C3 a claim hit.
  - It also says "the remaining hits are rows of the concepts the claims cite". The file has no such hits.
  - See F11.
- **Stale text in the record.** The map line quoted in R3-SETTLEMENT.txt carries the status wording before the 05:59 correction ("reviewed; W1 settled"). That is the run's output as produced; the hit stays valid.

## 6. Exact fixes

F1–F12 are to be applied by the editor. Each old string must occur once in the named file; quotations and line numbers were checked against the sources.

**F1** (08.202 .2 (x)):
- OLD: `(x) S0775's "Lord(K) → Candidate Knowledge" (L1658) against S0774's "Lord ≠ Fact Generator" (L506), "Produces candidates, not facts." (L416).`
- NEW: `(x) S0775's Lord that operates on propositions, assertions and knowledge ("Suggest new knowledge", L1640; Lord(K) → Candidate Knowledge, L1658) against S0774's Lord as horizon expansion that "Suggests candidate dimensions" (L415) and is "Not a Fact Generator", "Produces candidates, not facts." (L416; "Lord ≠ Fact Generator", L506).`

**F2** (optional; 08.202 .2 (xi)):
- OLD: `(xi) S0776's transition table giving Unknown two rules for direct observation, Observed (L153) and Assumed on "Any evidence" (L174).`
- NEW: `(xi) S0776's transition rules and its evidence thresholds giving Unknown two outcomes for direct observation, Observed (L153) and Assumed on "Any evidence" (L174).`

**F3** (08.202 .2 (xiii)):
- OLD: `none for "No Contradictions" (L135, L144)`
- NEW: `none for "No Contradictions" (L137, L144)`

**F4** (08.202 .2 (xiv)):
- OLD: `and the conversation's earlier statuses Confirmed, Rejected and ABSENT (S0775 L124–135) with no place in Σ;`
- NEW: `and the conversation's earlier statuses Rejected and ABSENT (S0775 L124–135), which S0778 places nowhere in Σ, Confirmed being "evaluation, not acquisition" (S0778 L451) with no Support level of that name;`

**F5** (08.202 C2 header):
- OLD: `which the book holds for dimensions (§8.199 C4; §8.201 C2)`
- NEW: `which the line records for dimensions (§8.199 C4; §8.201 C2)`

**F6** (08.202 .4 challenges):
- OLD: `C1, *the 87%*: rival, that it is computed, not judged, the mean of the five category scores 95, 90, 95, 85 and 70 (L582–586); granted as arithmetic;`
- NEW: `C1, *the 87%*: rival (W1's), that it is a coverage ratio; the Notes give "Most verified, some unverified." for Invariants (L585) and qualities for the other categories (L582–584, L586), and no count or ratio; a variant, that it is computed, the mean of the five category scores 95, 90, 95, 85 and 70 (L582–586), granted as arithmetic;`

**F7** (optional; 08.202 C1 *The review*):
- OLD: `"87%" is a grade by the document's own judgement, and its conclusion`
- NEW: `"87%" equals the mean of the five category scores (L582–586), each a grade by the document's own judgement, and its conclusion`

**F8** (08.00-index.md row 217):
- OLD: `the smallest unit not well posed (§8.180 C4; §8.201 C1) [Int]; Truth`
- NEW: `the smallest unit not well posed without its criterion (§8.180 C4; §8.201 C1) [Int]; Truth`

**F8b** (optional; 08.99-change-log.md L499):
- OLD: `the smallest unit not well posed, §8.180 C4; §8.201 C1)`
- NEW: `the smallest unit not well posed without its criterion, §8.180 C4; §8.201 C1)`

**F9** (SETTLEMENT.md §3, two edits):
- OLD: `W1 reads S0776's E_1 (L317)`
- NEW: `W1 reads S0776's E_1 (L316)`
- OLD: `E_1's type is "Historical Knowledge" (L317)`
- NEW: `E_1's type is "Historical Knowledge" (L316)`

**F10** (SETTLEMENT.md §6):
- OLD: `Edits: 28 E-tags (E-01–E-27, E-09b, E-22b, E-24b)`
- NEW: `Edits: 30 E-tags (E-01–E-27, E-09b, E-22b, E-24b)`

**F11** (SETTLEMENT.md §4):
- OLD: `Section-only hits for each claim: map line 376 (M-1) and the change-log row L499 (N-2). No claim citation of §8.202 elsewhere. The index row of §8.202 is updated by hand (I-1). The remaining hits are rows of the concepts the claims cite, not citations of §8.202.`
- NEW: `Section-only hits for each claim: map line 376 (M-1), the change-log row L499 (N-2) and the TODO row T8-16, L27 (N-1); for C3 the T8-16 row is also a claim hit (it cites §8.202 C3). R3-SETTLEMENT.txt lists no other hit. The index row of §8.202 is updated by hand (I-1).`

**F12** (SETTLEMENT.md §1 table, three edits):
- OLD: `map 376 (E-01, E-03, E-09, E-12, E-26, I-1, M-1)` → NEW: `map 376 (E-01, E-03, E-09b, E-12, E-26, I-1, M-1)`
- OLD: `map 376 (E-01, E-04, E-13, E-16, I-1, M-1)` → NEW: `map 376 (E-01, E-04, E-14, E-16, I-1, M-1)`
- OLD: `"in direction" in the body (E-08, E-09b)` → NEW: `"in direction" in the body (E-08, E-09)`

**F13** (optional; SETTLEMENT.md §2, row E-07, "What and where" cell):
- OLD: `K_{t+1} ≻ K_t restating KnowledgeExtent's ordering question`
- NEW: `K_{t+1} ≻ K_t restating KnowledgeExtent's ordering question, and no longer listed with the phase order as "a design candidate"`

## 7. Summary

- **Rows judged:** 34 (E-01 to E-27, E-09b, E-22b, E-24b, I-1, M-1, N-1, N-2).
- **Faithful:** 29 (E-14 and E-17 carry an observation but no fix).
- **Faithful in part:** 5 (E-05, E-11, E-27, I-1, N-2).
- **Not faithful:** 0.
- **Dispositions:** all supported, three with anchor or wording notes (W1-11 E_1 anchor; W1-09 "book holds"; the C1 challenge).
- **Record slips:** §3 L317, §4 R3 account, §6 count of 28 (30), and three §1 row cross-references. Git reliance and §7 (a)–(d): supported. W1's access: supported as disclosed.

## 8. Own deviations

- **One command broke the access rules.** It began with `cd /tmp` and set a shell variable (`B=` holding a chapter path). The permission layer denied it and nothing ran. I then used full literal paths only.
- **Pipes.** Some commands piped a single-file result through `cut`, `head`, `sort`, `uniq` or `awk`, on output rather than on files. No glob, no listing, no git, no recursive search. Every search named one file by its full literal path.
- **Files opened outside the list: none.**

## 9. Files opened and searches run

**Method files and commission.**
- `VERIFIER-COMMISSION-V1.md`
- `03-methodology/REVIEWER-INSTRUCTIONS.md`
- `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` (§7, L206–227)
- `03-methodology/RULEBOOK-v1.7.md` (L1, and a fixed-string search "control 2", "one verifier", "Settlement control" at L203)

**Folder files.** All in `06-theory/manuscript/review/C208-S0774-S0778/`:
- `SETTLEMENT.md`
- `SETTLEMENT-DIFF.txt`
- `REVIEW-REPORT-W1.md`
- `CHECK-REPORT-SETTLEMENT.md`
- `R3-SETTLEMENT.txt`
- `W10-DEPENDENCY.md`
- `WINDOW-NOTES.md`
- `STAGE-EVENTS.tsv`

**Settled files.**
- `06-theory/manuscript/chapter_08/08.202-a-knowledge-atom-an-assertion-truth-kept-from-truth-assessment-evidence-relative-to-a-proposition-and-an-epistemic-state-in-several-components.md` (L80–105 by `Read`; L1–79 through the diff's "+" side; the full line set through numbered `grep -n` for every claim, bullet and section start)
- `06-theory/manuscript/chapter_08/TODO.md` (L20–27)
- `06-theory/manuscript/chapter_08/08.99-change-log.md` (`grep -n -F "C208"`)
- `06-theory/manuscript/chapter_08/08.00-index.md` (`grep -n -o` of row prefixes 8.35, 8.39, 8.125, 8.129, 8.134, 8.136, 8.137, 8.147, 8.151, 8.180, 8.189, 8.195, 8.199, 8.200, 8.201 and 8.202; `grep -c -F` of one phrase)
- `06-theory/THEORY-MAP.md` (`grep -n -o` of the line prefix "- **Window C208**"; text read from the diff and R3)
- `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` (`grep -n -F "8.202"`, no hit)

**Homes (chapter_08).**
- `08.39-…` (`grep` of claim headers, L35–54 read)
- `08.125-…` (L47–64 read)
- `08.129-…` (`grep`, L99–121 read)
- `08.136-…` (whole)
- `08.137-…` (L1–99)
- `08.147-…` (L1–60)
- `08.151-…` (`grep` of claim headers, cut)
- `08.134-…` (`grep` of claim headers)
- `08.180-…`, `08.189-…`, `08.199-…` (`grep` of headers or one line)
- `08.200-…` (L29, L38, L47)
- `08.201-…` (L28–72)
- `chapter_10/10.00-index.md` (`grep -n -E '10\.2'`)
- `chapter_10/10.02-bounded-contexts.md` (`grep -n -F 'G7'`)

**Corpus sources (all on CORPUS-ALLOWED.tsv).**
- S0774: `20260826-172247_mathematical-review-of-the-knowledgeos-model.md`
- S0775: `20260826-172732_the-knowledgeos-knowledge-atom.md`
- S0776: `20260826-172933_question-4-evidence-and-epistemic-state-transition.md`
- S0777: `20260826-173048_question-5-comparing-and-challenging-assertions.md`
- S0778: `20260826-173211_question-5-comparing-and-challenging-assertions-v2.md`
- S0765: `20260826-163610_arjuna-as-observer-a-knowledgeos-analysis.md` (L399–403 and `grep` of "K_{t+1}")
- Locator: `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (one `grep -F` for S0765, S0767, S0771 and S0774–S0778)

**Searches run (each on one named file).**
- `grep -n -E` on the chapter files for `^\*\*C[0-9]` (claim headers).
- `grep -n -F` / `-o` on S0775 for "Knowledge Atom = Epistemically", "working abstraction", "final Knower", "Epistemically Accepted", "Candidate Proposition", "Candidate Knowledge", "smallest unit of knowledge", "smallest meaningful unit", "Known}", "Detect missing", "Suggest new …", "Lord(K)", "text{Lord}".
- `sed -n` ranges on S0775 (L1–140, L326–376, L460–466, L1090–1098, L1290–1310, L1360–1372, L1434–1458, L1630–1672, and single lines).
- `grep -n` on S0774 for "Suggests candidate dimensions", "Horizon Expansion", "coverage", "verified", and the score-table headings.
- `sed -n` ranges on S0774 (L29, L64, L85, L348, L360, L393, L410–418, L500–510, L574–592, L625–628, L798–804, L862, L868, L940–988).
- `Read` of S0776 L1–260, L300–430, L730–840, L868–1010, plus `grep -n -i -F` for "decision/goal", "normative conflict" and "resolve".
- `sed -n` ranges on S0777 L105–165, plus `grep -n` for "No Contradictions", "ChallengeEvidence", "Check for Contradictions", "ChallengeSource" and the criterion-row pattern.
- `sed -n` ranges on S0778 L438–530, L560–575, L596–608, L738–790, plus `grep -n -F` for "five independent", "**None**", "**Very Strong**", "How the assertion was obtained", "Acquisition} \in", "Rejected", "ABSENT", "Confirmed", "normative, not logical", "Conflict Resolved".
- `grep -n -o -i -E` on §8.202 for "git", "commit[a-z]*" and 9–40-character hex strings.
- `grep -n -F` on S0765 L399–403.
- `grep -n -F` on `08.199-…` for CandidateDimension.
- `wc -l` on `TODO.md`.
- `grep -n -E` on the CONSOLIDATION-BRIEF-TEMPLATE headings.
