C209 V1 SETTLEMENT VERIFIER REPORT

**Window C209 (S0779–S0783), settlement of §8.203. Commission VERIFIER-COMMISSION-V1.md (committed d64ce9f93, sha256 5b2d6ecf…672d). Rulebook v1.7 §6.5 control 2. Verifier V1, on Sonnet.**

## 0. Independence and starting context
- I am not the editor, not the author of any wording verified, and not a reviewer of the scope. I am a fresh session and have verified no other window. Process independence, not personal independence.
- **Starting context.** My context showed the project and global CLAUDE.md files, a git-status snapshot and five commit subjects. Two subjects show an outcome of this settlement: "window C209 W1 review and settlement edits, section 8.203, awaiting verifier" (95d3a6be7) and "window C209 Professor handover at a clean point" (a420ff8e3). The status line in the file says the same thing. I used none of it for any judgement. I opened no git history.
- **Limits on reading.**
  - S0779 L430–690 I did not read. No row edits or depends on it, and the .5 lines that cite it are unchanged.
  - I did not open §8.134 C1, §8.129 C3, §8.125 C1 or §9.10. The text restated from them is unchanged in wording or is cited through other homes, so those cites are not independently checked.
  - I judge fidelity only.
  - I did not run `line_ref_check.py` on my fixes. I checked each line reference and quotation in them by hand against the source.

## 1. Edits table
**Searches I ran, applied to every row below (not exhaustive).**
- (a) Read in full:
  - S0781 L1–495;
  - S0782 whole;
  - S0783 L1–520 and L620–695;
  - S0779 L1–430 and L690–796;
  - S0780, by term search (Acquisition, Σ, Resolution, Conflict).
- (b) Homes read whole at their claim:
  - §8.137 C2 and C3;
  - §8.136 C1, C2 and the C3 header;
  - §8.189 C4 body (L61, plus L56);
  - §8.151 C1 L57;
  - §8.202 C2 and C4 by term search;
  - §8.199 C4 header;
  - §9.18 L64–69 and L110–111;
  - register rows CON-0156, CON-0206 and CON-0219;
  - TODO T8-12 (chapter 8) and T9-21 (chapter 9).
- (c) Counter-evidence terms searched: "no counterpart", "neither recorded nor reported", "not adopted", "in part", "only", "automatically", "candidate", "likewise", "resolved", "act".
- Limit: a search miss is not absence.

| Row | Source or home read | Judgement | Phrase read | Counter-evidence search | Reason / exact fix |
|---|---|---|---|---|---|
| E-01 | C1–C4 headers; §8.137 C2 L86; §8.189 C4 L61; §9.18 L67 | faithful | Title: "in form with proposition against assertion, the book having items, not propositions (§8.137 C2)"; home: "The book has items, not propositions, and takes their identity as an assumption on inputs" | (a)(b)(c). No title segment differs from its C-header segment. | Title agrees with the headers. Optional F7 touches the same segment ("automatically"). |
| E-02 | W10 L31 (status form); WINDOW-NOTES | faithful | "drafted; reviewed W1; settlement edits applied, awaiting verifier V1" | Searched the Rulebook for "working practice" and the time 2026-12-03T19:04:20Z: no hit. | The status states the true state. The time on "working practice (1)" cannot be confirmed from my files. Only W10 L31 says status lines cite it "with its time". |
| E-03 | §8.137 C2 L86 | faithful | ".1 item 1: 'in form; it holds items rather than propositions, and takes their identity as given'" | (a)(b) | "as given" is a plain-language form of "an assumption on inputs". |
| E-04 | §8.189 C4 L61; L56; §8.151 C1 L57 | faithful | ".1 item 2: 'the book records no conflict between two ordinary items at all'" | The contested class (§9.18 L67; §8.189 L56) records conflicting evidence on one item. | The home's "non-rule items" and the item's "ordinary items" agree. "At all" is slightly strong beside the contested class, which is on one item, not between two. Optional wording only; no fix required. |
| E-05 | S0783 L120; L124 | faithful | "In ordinary (well-founded) set theory"; "Four of its own operations" | (a) | Carries the qualifier. |
| E-06 | S0782 L83–120, L162, L168, L471 | faithful | "for the world's history … When something was recorded is a separate, still open question" | (a); §8.137 C2 Times: I2 is "D-05's open field" | Source supports the two histories. The open question rests on §8.137 C2. |
| E-07 | S0779 L5–9, L358–386, L412–416, L703 | faithful | ""The document's central distinction is correct:" (L703)"; "five stated reasons, additivity, equal weighting, the 0.8 threshold, contradiction as a negative scalar and dependent evidence (L412–416)" | (a) | Quotation exact. The five reasons are the source's five. |
| E-08 | S0779 L777–792 | faithful | "the reply's suspicion "yes" (L777)"; ""structured epistemic state of what is known, unknown, assumed, contested, unresolved, and absent" (L783–792)" | (a) | Exact. The source's "That would … Instead" is conditional on the suspicion, which the text keeps as "suspicion". |
| E-09 | S0781 L130, L459; S0783 L70, L91–98, L194; S0782 L148–160; S0780 | faithful in part | (x): "Identical and Equivalent defined by epistemic state, which S0779 had rejected for comparison (L15–60)" | In S0783 L91, Identical is "Same Proposition." (no epistemic state). Only Equivalent, L92, adds "different Epistemic State". S0779 L17–22 is the document's Identical, which does include status. | (ix), (xi), (xii) and the first half of (x) are faithful. The last clause misdescribes Identical in S0783. **F3.** |
| E-10 | S0779 L759–775; S0781 L1254–1270; S0782 L727–737; S0778 L896–908 | faithful in part | "the replies reviewing the documents and the documents answering the questions the replies pose" | S0778 L906 "Question 5 — How do we update and preserve Assertions?" ends a document (S0778 L430–908, the Question 4A document), not a reply. S0781 answers that, so S0781 answers a document's question. | "Question 6 that both replies pose" is faithful (S0779 L759, S0782 L727). The generalisation to "the documents" is true of S0783 only. **F4.** |
| E-11 | §8.202 C2 header; §8.137 C2; CON-0219 | faithful | "in form … items, not propositions (§8.137 C2), a restatement within the line of Proposition ≠ Assertion (§8.202 C2), and in direction with … (CON-0219)" | (b) | Qualifiers carried. |
| E-12 | §8.189 C4; §8.151 C1 L57; §8.136 C2, C3; §8.202 C4; §9.18 L67 | faithful (optional F11) | "for not deciding falsity only: a conflict between two non-rule assertions, reported or stored, has no counterpart in D, where such a conflict is neither recorded nor reported (§8.189 C4) and items have no recorded state for conflicts between them (§8.151 C1)" | (b)(c) | Each home phrase is exact. W1-10's home wording: "in direction with not-knowledge not falsity (§8.136 C2) and the contested class for conflicting evidence on one item (§9.18 L67, through §8.189 C4)". §8.136 C2 L88 has "Not-knowledge is not falsity (agreement)". §9.18 L67 and §8.189 C4's header give the contested class. Supported. The wording does not say that a state of what is "known" has no counterpart (§8.137 C3 L109: the book "defines no 'knowledge'"). F11 optional adds this. |
| E-13 | S0779 L15–88; §8.137 C2; §8.202 C2; CON-0219 | faithful | "in form with the book's proposition against assertion (§8.137 C2), the book having items, not propositions … the line had stated Proposition ≠ Assertion before (§8.202 C2)"; CON-0219: "in direction with the same separation at the level of a decision" | (b) | Qualifiers carried. |
| E-14 | S0779 L170–177, L183 | faithful | "the step that reads "the model says" as a dimension definition is an interpretation [Int]" | Source L177: "when the model says only one current version can exist." | Accurate. |
| E-15 | S0779 L261–308 (Zero's report L283–290); §8.189 C4 L61; §8.151 C1 | faithful in part | "Zero's report itself, a conflict between two non-rule assertions recorded as such (L283–290)"; "(§8.189 C4, narrowing §8.35 C4 (i-a))" | S0779 L288: "Potential normative/decision conflict detected." plus "Further investigation required." The source reports a conflict and does not store it. In §8.189 C4 L61 the narrowing is "(§8.35 C4 (i-a), as narrowed there)", so the narrowing sits in §8.35 C4. | "Recorded" overstates S0779 (a report). "Narrowing" reads as if §8.189 C4 narrows §8.35. The other changes (in direction, "for not deciding falsity only") are faithful. **F2.** |
| E-16 | S0779 L412–418, L703, L755–796; §8.202 C4; §8.136 C3; §9.18 L67 | faithful (optional F11) | "in direction with §8.202 C4, which found the score giving two results where the function gives one"; "a design candidate, not adopted" | (b) | §8.202 C4 has "the challenge example gives two results … where the function gives one" and "a design candidate, not adopted". "In direction" is an honest weaker link. The bullet "It bears on S0783's 𝒜_t (.2, tension (vi); C4)" is a fair link. |
| E-17 | S0781 L172, L176–193, L349–364; §8.136 C1; §8.137 C2 | faithful | "agreeing with the replacement record in the link only, supersession, which the book requires and does not admit, having no counterpart (§8.136 C1; I-7; T9-21)" | I-7 four times and T9-21 three times in §8.136 (counted). | §8.136 C1 L64 is exact. The invariant clause depends on E-20's gap. Optional F7 touches the times clause. |
| E-18 | S0781 L182–185; §8.136 C1; CON-0206 | faithful | "in the link only (§8.136 C1): supersession is required by the book and not admitted … a later act is not automatically a supersession (CON-0206, provisional)" | Register CON-0206: "a later act is not automatically a supersession", status PROVISIONAL. | Faithful. |
| E-19 | S0781 L76–78; L126–135 | faithful | "where ACCEPTED (L76–78) confers standing with no act, it is a divergence" | Home cites §8.125 C1 and §8.129 C3: not opened (limit). | Qualifier carried at the sentence. |
| E-20 | S0781 L168, L172, L401, L415, L435, L439 | faithful in part | "History(A) = {A_{τ_1}, A_{τ_2}, …} (L168)"; "So A_{τ_i} ∈ History(A) (L415) holds by the file's own indexing: true by definition" | L168 reads "Assertion History = {A_{τ_1}, A_{τ_2}, A_{τ_3}, …}". L401 separately defines History(A) as versioned assertions. The file never states they are the same. L435/L439 suggest it ("complete history of an assertion"; Preserve(A) = History(A)). | Quotation of L172 is exact. The text calls L168 "History(A)" and so treats two definitions as one without saying so. **F1a, F1b.** E-17 and E-37 depend on this reading. |
| E-21 | S0781 L332–364; §8.137 C2 | faithful (optional F7) | ""The conflict is normative, not logical." (L349) is followed by Conflict = Resolved (L360–364): a closure by naming the kind, with no act" | L357 "Conflict Resolved:"; no actor named in L349–364. | Exact. "Against times that should not collapse into one": S0507's phrase in §8.137 C2 is "should not automatically collapse into one timestamp". |
| E-22 | S0782 L63, L168, L231, L261, L287–338, L387, L669; §8.136 C1; §8.137 C2; §9.18 L67 | faithful (optional F7, F8) | "an assertion moved between supported and contested by evidence (L287–338), in direction with the contested class … (§9.18 L67, through §8.189 C4), and, read as standing, against revocation by a recorded act (§8.136 C1), the divergence of C2" | L331: "can become challenged without becoming false, and can return from contested to supported after new evidence." L362–364: "challenged by / Evidence E2". | Supported. "By evidence" for the move into "contested" rests on L362–364, outside the cited range. The epistemic-half mapping to I2 is labelled [Int] and "input"; S0782 L355 ("why the state changed") and L471 ("When did we first know this?") give it some footing. |
| E-23 | S0782 L83–172; §8.137 C2 L89 | faithful | "That covers the world half only … two times in form, act time and validity window, and the recording time with its reason is D-05's open field I2 (§8.137 C2, Times)" | §8.137 L89 | Exact. |
| E-24 | S0782 L331, L362–364; §9.18 L64–69, L111; §8.189 C4 header; §8.136 C1 L61–62 | faithful (optional F8) | "return to supported, both moves made by evidence: in direction with the contested class for conflicting evidence on one item (§9.18 L67, through §8.189 C4)" | §9.18 L67: "some refutation and some support are both surely live". §8.189 C4 header carries "the contested class for conflicting evidence on one item (§9.18 L67)". | **§7 item 6:** the citation says what L67 and §8.189 C4 say. W1's point (class change by evidence) is kept in part. The mechanism W1 named, evidence entries (§9.18 L111), is gone. §8.136 C1 L62 records it: "each affected claim's class changes only by evidence entries about it (§9.18 L111)". F8 restores it. L111 is the evidence-entry definition; it also carries act time. The record's account of why L111 was replaced is one-sided. |
| E-25 | S0782 L343–389, L663–679; §8.136 C1 | faithful | "agrees in form, for identity and D's fields, the book keeping content until a tombstone (§8.136 C1); the replacement record agrees in the link only" | §8.136 C1 L63 | Exact. |
| E-26 | S0782 L459–568 | faithful | "are a design candidate, not adopted" | — | Carried. |
| E-27 | S0782 L176–233, L229; §8.189 C4; §8.151 C1 | faithful | "in direction with the operator detecting, never deciding (§8.189 C4), for not deciding falsity only; recording such a relation … has no counterpart in D" | (b) | Source L217: "create or reveal a higher-level relation". |
| E-28 | S0783 L43, L120, L124, L231–293, L430, L483–486, L156–160; §8.199 C4; §8.202 C2 | faithful in part | "candidate propositions, assertions, interpretations and evidence sources (L156–160) no home, input (§8.202 C2)" | §8.202 C2 has "no home for candidate propositions: input" (and, as the same passage, "in direction in part with candidates before acceptance, which the line records for dimensions"). Searches in §8.199 C4: Candidate Dimension only. S0760 L575 holds CandidateDimension ≠ KnownDimension (inside the cited L555–579). | The ZF clause, the four operations, AddEvidence/UpdateAssertion (L243, L256), A_4 (L483–486) and the dimensions half are faithful. §8.202 C2 covers only the proposition kind, yet the citation follows all four kinds. **F5.** "Its own ℋ_{t+1} (L120)": L120 gives ℋ_t. ℋ_{t+1} follows by instantiation, shown at L430 (ℋ_1). Acceptable under [Ded]. |
| E-29 | S0783 L43, L120, L124 | faithful (optional F10) | "with the tuple coded as a set (the usual Kuratowski coding, a premise the file does not state) … ZF with the axiom of Foundation does not allow" | — | The premise is named; the anti-foundation reading is correctly "satisfiable". "A member of a member of itself" understates the cycle, which is longer in a coded 6-tuple. |
| E-30 | S0783 L231, L243, L256, L269, L281, L293, L650 | faithful | "UpdateAssertion gives a state "with new version" (L243, L256)" | Source L256: "Updated Knowledge State with new version." | Exact. |
| E-31 | S0783 L467–498 | faithful | "kept as A_4, "Arjuna has a moral conflict." (L483–486); Z_1 is closed with no act" | — | Exact quotation. |
| E-32 | S0783 L146–160; §8.199 C4; §8.202 C2 | faithful in part | "for candidate propositions the book has no home, input (§8.202 C2), and candidate assertions, interpretations and evidence sources likewise have none here" | as E-28 | "None here" for the other three kinds is not supported by the cited homes. **F5b.** |
| E-33 | S0783 L355–377; TODO T8-12 | faithful | "The Ideal State I_t (L355–377) is input to T8-12, the ideal state across the line." | TODO L22 reads "The ideal state across the line". | Faithful. |
| E-34 | S0782 L588; §8.137 C2 Times; TODO T8-12 | faithful | "Whether these together answer it, and whether the line's valid time against recording time for assertions is I2, is not decided here. Input to D-05's I2." | — | **The new map fork:** stated as open and as input in .4 and at the map. Whether it is D-05's I2 is posed as a question. |
| E-35 | S0783 L93, L483–486; S0781 L172 | faithful | "the literal list does not contain it, and the claim stands of the text" | S0783 L93: "**Consistent** — Compatible Values." | Challenges faithful. |
| E-36 | §8.189 C4; §8.151 C1; C1–C4 text | faithful in part | ".6: "[Int]: that a conflict between two non-rule assertions, reported or stored, has a counterpart in D (C1, C3, C4)."" | C4 header and body carry no "no counterpart in D" statement for a conflict between two assertions. Z_1's recording in 𝒵_t is not so treated. W1-01's own correction named "C4 𝒵_t", yet SETTLEMENT §1 lists no C4 edit for W1-01. | The .6 item points at C4, which lacks the verdict. Same defect as W1-14 found for C2. **F12.** Whether C4 should carry the verdict is the Professor's and the Principal's decision; if so, add a C4 sentence and header segment. The first .6 edit ("with an Int step") is faithful. |
| E-37 | S0781 L168–172, L415 | faithful | "constrains anything; by the file's own indexing (L172) it is true by definition" | — | Faithful to E-20's reading; fixing E-20 settles it. |
| E-38 | S0783 L120, L650; S0781; S0783 L483–486 | faithful | "in ZF with Foundation … keep ℋ_{t+1} and "All History is in ℋ_t""; "in both files it is closed with no act (C2, C4), and in S0783 kept as an assertion (A_4)" | S0781 L354 also creates A_3, Moral_Conflict. | Accurate. S0781 also creates an assertion of the conflict (A_3, L354); not stated, an omission and not an error. |
| E-39 | S0781 L172 | faithful | ""a version of the assertion at time $\tau_i$" (L172)" | — | Exact substring of "Where each $A_{\tau_i}$ is a version of the assertion at time $\tau_i$." |
| I-1 | the claim headers; §8.202 C2, C4 | faithful in part | "Comparison ≠ Challenge a restatement within the line (§8.202 C4)"; "the other four kinds no home, input (§8.202 C2) [Int] (C4)" | C1 header: "a design candidate, not adopted (§8.202 C4)". | Index drops "a design candidate, not adopted" for Comparison ≠ Challenge. It repeats the E-28 citation scope. Every other segment carries its qualifiers. **F6, F5c.** |
| M-1 | map line 377 | faithful (optional F9) | "a recorded conflict between two non-rule assertions with no counterpart in D (§8.189 C4; §8.151 C1)" | — | Narrower than C1's "reported or stored". Fork stated as "(open, input)". |
| N-1 | change-log L500 | faithful in part | "no home for the other four kinds, §8.202 C2" | as E-28 | Rest of the row is accurate (W1 numbers, dispositions). **F5d.** |

## 2. Diff against the record
- **Hunks without a row: none.**
  - §8.203, hunk 1: title (E-01); .1 items 1, 2, 4, 5 (E-03–E-06); status L5 (E-02); .2 S0779 (E-07, E-08); tensions (E-09); Across (E-10); C1 header (E-11, E-12); the five C1 bullets (E-13–E-16); C2 header (E-17, E-39); the four C2 bullets (E-18–E-21).
  - Hunk 2: C3 header (E-22) and bullets (E-23–E-27); C4 header (E-28) and bullets (E-29–E-33); .4 world-state and T8-12 (E-34); challenges (E-35).
  - Hunk 3: .6 items (E-36–E-38).
  - Index row 218: one hunk (I-1). Map line 377: M-1. Change-log row L500: N-1.
- **Rows without a hunk: none.** "Retired and rejected" is context only.
- The before-copy times in the diff header (14:38:51 +0100 = 13:38:51Z) match the record.
- **Observation (record):** SETTLEMENT §5 and §6 give the final settlement check as 13:46Z "after E-39". The after-time of the §8.203 file in the diff header is 13:46:16Z. STAGE-EVENTS shows check rows at 13:46:02Z and 13:47:25Z. The report file is stamped "13:46Z". From my files I cannot tell which run follows E-39; the time statement in §5 is not shown.
- The TODO before-copy and its empty diff I cannot see; I rely on the GE's evidence.

## 3. Restatements
Each restatement site was checked against its home.
- **Title:** carries all home qualifiers. The only drop is the cite subset, which is acceptable.
- **.1 items:** item 1 carries "in form" (E-03); item 2 carries the Zero limit (E-04); item 4, "for the world's history" (E-06); item 5, "well-founded" (E-05).
- **.2:** carries E-07, E-08 and the corrected Across.
- **.4:** world-state (E-34) and T8-12 (E-34) are consistent with C3 and C4. The challenges are consistent.
- **.5:** device lines only, unchanged.
- **.6:** line 2 cites (C1, C3, C4); C4 lacks the verdict. **F12.**
- **Index row:**
  - missing "a design candidate, not adopted" for Comparison ≠ Challenge. **F6.**
  - "the other four kinds no home, input (§8.202 C2)" repeats the E-28 scope error. **F5c.**
  - optional: "against times that should not collapse (§8.137 C2)". F7.
- **Map line 377:** "a recorded conflict" is narrower than "reported or stored" (optional F9). Fork stated as open and as input.
- **Change-log row:** repeats "no home for the other four kinds". **F5d.**
- **SETTLEMENT §1 and §3:** §1's resolved-where lists match the change record. §1 W1-13's reason says §9.18 L111 is "an act's act time". §8.137 C2 L86 and L89 both cite L111, and §8.136 C1 L62 cites it for class change by evidence entries. The reason is one-sided.
- **Other places checked** that carry replaced wording: none found. No site still carries "Each operation", "holds only of version times", "the version current at τ_i" as a verdict, or "agreed" for the challenge score.

## 4. Dispositions table
| Item | Judgement | Phrase | Reason |
|---|---|---|---|
| §3 W1's Limits | supported | W1 §6: "I ran no tool on scratch copies"; "about 35 of the 95 quoted strings"; "389 files" | Matches SETTLEMENT §3. |
| §3 W1 read RULEBOOK L1–191 only | supported | W1 §6: "I read RULEBOOK-v1.7 L1–191 only" | Recorded; not a finding against the draft. |
| §3 Source defects (S0779 "three major corrections", L11; "contradictory"/"incompatible", L74/L593) | supported | L11: "three major corrections"; L74: "contradictory"; L593: "incompatible" | Not added to the section. REVIEWER-INSTRUCTIONS makes a source defect count only if the theory relies on it, and it does not. |
| §3 TODO unchanged | supported | W1 Appendix B: "none is required beyond W1-11" | W1-11 is homed at .4 as input to D-05's I2 and as the map fork. T8-12 is homed. |
| Routing to T8-12 (E-33, E-34) | supported | TODO L22: "The ideal state across the line" | — |
| Routing to D-05's I2 and the map fork | supported | §8.137 C2 Times: "the recording time with its reason is I2, D-05's open field" | Stated open and as input. |
| **Q11, git reliance** | supported | §8.203: no hash; "commit" only in "commitment" (my pattern search for commit, git, HEAD and hex strings: one hit, "commitment") | Dates from filenames; the two diffs on disk. W1-19 touches only STAGE-EVENTS; no hunk of §8.203 concerns it. Draft commit 13:24:49Z, step-1 save 13:28:35Z, W1's starting context disclosure: the order is consistent. No text of §8.203 rests on the commit subject. |
| §7 item 1, the break | supported | "stopped after the checks of 2026-12-06T10:03:46Z, with no draft commit, no window notes and no handover" | WINDOW-NOTES L3: "draft and checks written, nothing committed". The addendum and `c9d9c86eb` I cannot see. |
| §7 item 2, the lost hash | supported | STAGE-EVENTS row 7: "hash not captured" | — |
| §7 item 3, the denied glob | supported | WINDOW-NOTES (1) | — |
| §7 item 4, the loop variable | supported | WINDOW-NOTES (2) | — |
| §7 item 5, the draft's first form | supported | WINDOW-NOTES "Corrected before this note" | — |
| §7 item 6, W1-13's citation | supported | §8.189 C4 header: "the contested class for conflicting evidence on one item (§9.18 L67)"; §9.18 L67 contested class | The record states what happened. §9.18 L67 and L111 read by me match. See E-24 for the one-sided reason. |
| §7 item 7, STAGE-EVENTS times | supported | rows 6–9, 11–12 at 13:29:14Z; row 10 at 13:28:35Z | The item lists the rows "draft, brief1, dispatch1, brief2 and dispatch2" and omits row 6, "similarity", also a recording time at 13:29:14Z. WINDOW-NOTES names "similarity". |
| §7 item 8, the brief's `while read` | supported | dispatch2 row: "literal cp per file required over the brief loop example" | W1 ran no tool on copies. |
| §7 item 9, GE session-log overwrite | not checkable from my files | — | Session logs are not on my list. It is "noted only". |
| W1's access (REVIEW-REPORT-W1) | supported | W1 disclosure | Starting context disclosed, "used one commit subject once, in W1-19". W1 lists files opened; I cannot compare with the brief or copy list (closed to me). Nothing in the findings or edits shows output that could only have come from beyond the brief. |

## 5. R3
- I read `R3-SETTLEMENT.txt` and reran `inbound_citations.py` for "§8.203 C1", "C2", "C3", "C4" and "§8.203" (output in the scratchpad only). Counts match: C1 claim 0, concept 29, section-only 1; C2 0, 0, 2; C3 0, 104, 1; C4 0, 0, 2; section 0, 0, 2.
- The concept-level lines (29 for CON-0219, 104 for CON-0156) cite the concept IDs, not §8.203. I did not open each listed file:line; I read their truncated output. They are not citations of §8.203, and §8.203 only restates the homes' wording (§8.15 C6, §8.10 C2) without changing them. Disposed on that reason.
- Section-only hits: map L377 and change-log L500, both restated and verified here.
- **The record's §4 account:** "No claim-level or concept-level citation exists outside the window's own sites" is inaccurate in wording: the file has 133 concept-level lines. The substance is supported. Optional wording fix F13.
- **Fuzzy hit at map line 420:** the line at map L420 is §8.10's own map line (CON-0156 home), as stated. Map L411 (§8.15's own line, CON-0219's home) is a hit of the same kind and is not mentioned in §4.

## 6. Exact fixes
**F1a (E-20, required).** File: `06-theory/manuscript/chapter_08/08.203-…md` (bullet *The invariants*).
- Old: `The file indexes history by version times: History(A) = {A_{τ_1}, A_{τ_2}, …} (L168),`
- New: `The file indexes its Assertion History by version times: Assertion History = {A_{τ_1}, A_{τ_2}, A_{τ_3}, …} (L168),`

**F1b (E-20, required).**
- Old: `So A_{τ_i} ∈ History(A) (L415) holds by the file's own indexing:`
- New: `So A_{τ_i} ∈ History(A) (L415) holds by the file's own indexing, reading History(A) (L401) as that Assertion History, which the file does not state but its Preserve(A) = History(A) (L439) and "complete history of an assertion" (L435) suggest:`

**F2 (E-15, required).** Same file, bullet *Zero and conflict*.
- Old: `Zero's report itself, a conflict between two non-rule assertions recorded as such (L283–290), has no counterpart in D: there a conflict between two non-rule items is neither recorded nor reported (§8.189 C4, narrowing §8.35 C4 (i-a)), and items have no recorded state for conflicts between them (§8.151 C1).`
- New: `Zero's report itself, "Potential normative/decision conflict detected." (L288), a conflict between two non-rule assertions reported as such (L283–290), has no counterpart in D: there a conflict between two non-rule items is neither recorded nor reported (§8.189 C4, citing §8.35 C4 (i-a) as narrowed there), and items have no recorded state for conflicts between them (§8.151 C1).`

**F3 (E-09, required).** Same file, .2 tension (x).
- Old: `Identical and Equivalent defined by epistemic state, which S0779 had rejected for comparison (L15–60).`
- New: `Equivalent told from Identical only by epistemic state, the ground S0779 had rejected for comparison (L15–60).`

**F4 (E-10, required).** Same file, .2 Across.
- Old: `the replies reviewing the documents and the documents answering the questions the replies pose;`
- New: `the replies reviewing the documents, and the last document, S0783, answering the question the replies pose;`

**F5 (E-28, required).** Same file, C4 header.
- Old: `candidate propositions, assertions, interpretations and evidence sources (L156–160) no home, input (§8.202 C2) [Int]`
- New: `candidate propositions (L157) no home, input (§8.202 C2), and candidate assertions, interpretations and evidence sources (L158–160) no home found in the sections cited [Int]`

**F5b (E-32, required).** Same file, bullet *Candidates and storage*.
- Old: `and candidate assertions, interpretations and evidence sources likewise have none here.`
- New: `and candidate assertions, interpretations and evidence sources have no home in the sections cited.`

**F5c (I-1, required).** File: `06-theory/manuscript/chapter_08/08.00-index.md`, the §8.203 row.
- Old: `the other four kinds no home, input (§8.202 C2) [Int] (C4)`
- New: `candidate propositions no home, input (§8.202 C2), the other three kinds no home found in the sections cited [Int] (C4)`

**F5d (N-1, required).** File: `06-theory/manuscript/chapter_08/08.99-change-log.md`, row L500.
- Old: `no home for the other four kinds, §8.202 C2)`
- New: `no home for candidate propositions, §8.202 C2, none found for the other three kinds)`

**F6 (I-1, required).** Index row.
- Old: `Comparison ≠ Challenge a restatement within the line (§8.202 C4);`
- New: `Comparison ≠ Challenge a restatement within the line, a design candidate, not adopted (§8.202 C4);`

**F12 (E-36, required).** §8.203, .6.
- Old: `that a conflict between two non-rule assertions, reported or stored, has a counterpart in D (C1, C3, C4).`
- New: `that a conflict between two non-rule assertions, reported or stored, has a counterpart in D (C1, C3).`

*Optional fixes.*

**F7 (optional: "automatically"; the source phrase is S0507's "should not automatically collapse into one timestamp", cited in §8.137 C2).**
- C2 header, old: `against times that should not collapse into one, two times in form` → new: `against times that should not automatically collapse into one, two times in form`.
- C2 bullet, old: `against times that should not collapse into one (§8.137 C2, Times:` → new: `against times that should not automatically collapse into one (§8.137 C2, Times:`.
- Index row, old: `against times that should not collapse (§8.137 C2) [Int]` → new: `against times that should not automatically collapse (§8.137 C2) [Int]`.

**F8 (optional, E-24; the lines read L331, L362–364).** §8.203 bullet *Revocable, not linear*.
- Old: `both moves made by evidence: in direction with the contested class for conflicting evidence on one item (§9.18 L67, through §8.189 C4).`
- New: `both moves made by evidence (L331; the first by "challenged by", L362–364): in direction with the contested class for conflicting evidence on one item (§9.18 L67, through §8.189 C4), a class that changes by evidence entries about the item (§9.18 L111; §8.136 C1).`

**F9 (optional, M-1).** File: `06-theory/THEORY-MAP.md`, L377.
- Old: `a recorded conflict between two non-rule assertions with no counterpart in D (§8.189 C4; §8.151 C1) [Int]`
- New: `a conflict between two non-rule assertions, reported or recorded, with no counterpart in D (§8.189 C4; §8.151 C1) [Int]`

**F10 (optional, E-29).** §8.203, bullet *The knowledge state*.
- Old: `K_t would then be a member of a member of itself, which ZF with the axiom of Foundation does not allow,`
- New: `K_t would then lie in a membership cycle (K_t ∈ ℋ_t, and ℋ_t inside the coded K_t), which ZF with the axiom of Foundation does not allow,`

**F11 (optional, E-12/E-16; the lines read §8.137 C3 L109).** §8.203, bullet *The knowledge state proposed*.
- Old: `(§9.18 L67, through §8.189 C4). It bears on S0783's 𝒜_t`
- New: `(§9.18 L67, through §8.189 C4); a state of what is "known" has no counterpart, the book defining no knowledge (§8.137 C3). It bears on S0783's 𝒜_t`

**F13 (optional, record).** SETTLEMENT.md §4.
- Old: `- No claim-level or concept-level citation exists outside the window's own sites.`
- New: `- No claim-level citation of §8.203 exists outside the window's own sites. The concept-level lines (29 for CON-0219, 104 for CON-0156) cite the concept IDs, not §8.203.`

## 7. Summary
- Rows judged: 42 (E-01–E-39, I-1, M-1, N-1).
- Faithful: 33 (of which a few carry optional fixes: E-12, E-16, E-21, E-22, E-24, E-29, M-1).
- Faithful in part: 9 (E-09, E-10, E-15, E-20, E-28, E-32, E-36, I-1, N-1).
- Not faithful: 0.
- Non-edit dispositions: all supported except §7 item 9, not checkable from my files.
- Recorded observations: the final-check time (§2 above), §7 item 7 omits the "similarity" row, §4 R3 wording, the one-sided reason for replacing §9.18 L111.

## 8. Your own deviations (mine)
- **Commands that did not follow the access rules:**
  - one command began with `cd /tmp`;
  - three commands carried a shell loop or variable that did nothing (`for x in 1; do :; done` twice, and one `B=<path>; echo skip` assignment). No path was ever read through a variable;
  - the first filename lookups in `08.00-index.md` and `09.00-index.md` used `grep -E` with a regex, not a fixed-string search, and found filenames only.
- **Files opened or searched beyond the minimum:**
  - §9.18: I read L64–69 and L110–111, not L67 and L111 alone;
  - §8.189: I read L56 and L61–74 (the C4 bullet and the .4 block);
  - §8.202: my term searches printed lines of C1 and C3 and the challenges block, beyond C2 and C4;
  - S0760: I searched the whole file for "CandidateDimension" (one hit, L575, inside the cited L555–579).
- No git of any kind. Nothing edited. The scratchpad holds my two R3 reruns, written only there.

## 9. Files opened and searches run
**Files opened (full paths relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`):**
- Commission and method:
  - `06-theory/manuscript/review/C209-S0779-S0783/VERIFIER-COMMISSION-V1.md`
  - `03-methodology/REVIEWER-INSTRUCTIONS.md`
  - `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md` (§7)
  - `03-methodology/RULEBOOK-v1.7.md` (searches only)
- Window folder (`06-theory/manuscript/review/C209-S0779-S0783/`):
  - `SETTLEMENT.md`
  - `SETTLEMENT-DIFF.txt`
  - `REVIEW-REPORT-W1.md`
  - `CHECK-REPORT-SETTLEMENT.md` (head and searches)
  - `R3-SETTLEMENT.txt`
  - `W10-DEPENDENCY.md`
  - `WINDOW-NOTES.md`
  - `STAGE-EVENTS.tsv`
- Settled files:
  - `06-theory/manuscript/chapter_08/08.203-proposition-equality-…-history.md` (L56–105, plus searches)
  - `06-theory/manuscript/chapter_08/08.00-index.md` (searches)
  - `06-theory/THEORY-MAP.md` (searches)
  - `06-theory/manuscript/chapter_08/08.99-change-log.md` (searches)
  - `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` (search "8.203")
- Homes:
  - `06-theory/manuscript/chapter_08/08.137-…md` (L60–109)
  - `06-theory/manuscript/chapter_08/08.136-…md` (L50–103; searches)
  - `06-theory/manuscript/chapter_08/08.189-…md` (L56, L60–74)
  - `06-theory/manuscript/chapter_08/08.151-…md` (L53, L57; searches)
  - `06-theory/manuscript/chapter_08/08.199-…md` (C4 header)
  - `06-theory/manuscript/chapter_08/08.202-…md` (term searches; C2 and C4 lines)
  - `06-theory/manuscript/chapter_09/09.18-evidence-in-the-record.md` (L64–69, L110–111)
  - `06-theory/manuscript/chapter_09/TODO.md` (T9-21, search)
  - `06-theory/manuscript/chapter_08/TODO.md` (T8-12, search)
  - `06-theory/CONCEPT-REGISTER.tsv` (CON-0156, CON-0206, CON-0219)
  - `06-theory/manuscript/chapter_08/08.00-index.md` and `06-theory/manuscript/chapter_09/09.00-index.md` (filename lookups only)
- `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (rows for S0760, S0776–S0783)
- Sources (all under `docs/knowledgeos/brainstorming/phase_measure_theory/`):
  - `20260826-173337_review-comparison-should-compare-propositions-first.md` (S0779: L1–430, L690–796, L11, L15, L74, L593)
  - `20260826-173435_question-5-updating-and-preserving-assertions.md` (S0781: L1–495)
  - `20260826-173537_review-an-update-does-not-necessarily-create-a-new-assertion.md` (S0782: whole)
  - `20260826-173853_question-6-what-is-a-knowledge-state.md` (S0783: L1–520, L620–695)
  - `20260826-173318_question-4a-what-exactly-is-an-epistemic-state.md` (S0780: term search)
  - `20260826-173211_question-5-comparing-and-challenging-assertions-v2.md` (S0778: L896–908)
  - `20260826-161035_start-with-the-underlying-reality.md` (S0760: term search "CandidateDimension")

**Searches and commands (selected; all with literal paths):**
- Reading: `Read` on the files above; `sed -n` for L56, L74, L593, L11, L15, L60–64, L896–908, L419–420; `head -c` on the check report.
- `grep` over the files above for: the CORPUS-ALLOWED rows; the index filenames; "Working practice"; "8.203" in the SUMMARY; counts of "I-7" (4) and "T9-21" (3) in §8.136; the phrases cited in §6 for old-string uniqueness (each old string occurs once in its file); commit, git, HEAD, hex strings in §8.203.
- `python3 -I tmp/tools/inbound_citations.py "§8.203 C1" … "§8.203"` (scratchpad output only).
