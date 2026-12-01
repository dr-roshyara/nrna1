RULEBOOK v1.5 SEMANTIC REVIEW

Labels: [E] evidence I checked myself; [I] my interpretation; [U] not established. "D" is RULEBOOK-v1.5-DRAFT.md, line numbers are D's. "M" is the traceability matrix. "RI" is REVIEWER-INSTRUCTIONS.md. "INT" is the S0571–S0596 INTEGRATION-REPORT. "EFF" is PROPOSAL-EXTRACTION-EFFICIENCY.

## A. Starting-context disclosure
- **Given:** the user-global CLAUDE.md (model IDs, SDK notes); the project CLAUDE.md and .claude/CLAUDE.md (PublicDigit rules, EP/EKS process, methodology freeze, commit and session rules); a git-status snapshot; five recent commit subjects, one naming "Rulebook v1.5 candidate corrected… 24 of 24 pass"; an attribution reminder; MCP server notes; a scratchpad path.
- **Used:** none of it for any finding. I ran the check script myself rather than rely on the commit subject. I wrote and committed nothing.
- **Deviations to disclose:**
  - (a) I used one shell glob, `wc -l 08.15[1-5]*`, inside chapter_08 (theory manuscript, not corpus), and listed that directory once, filtered by `grep`.
  - (b) The harness auto-persisted three large tool outputs under ~/.claude. I did not open those files. I read the previews and re-read the sources by line range.
  - (c) I ran `check_rulebook_v15.py` and did not verify afterwards whether it writes files.
  - (d) The adviser findings F4, F6, F7 and F15, the 00-access protocol and the pilot report are outside my permitted set. Claims resting on them are [U].
- I did not open the two drafter reports, 00-access, any corpus source, chronological-read, git history, or any outside service.

## B. Verdict: TARGETED CORRECTIONS REQUIRED
**Basis:**
- **Authority and status handling is good.** Statuses are marked and R1 is stated as open. Every WI row and v1.4 rule has a matrix row, and all anchor phrases resolve to the cited sections (my script: 0 mismatches). [E]
- **Three mission-level gaps remain that no structural check can see:**
  - S-01: the content list of the only extraction rule (§2.1a) is thinner than the mission.
  - S-02: "integrate into the right chapters" has no definition or named open question.
  - S-03: existing-theory authority is one-directional.
- **A cluster of interface defects would produce rule-versus-practice conflicts on the first day after approval.** They are S-04, S-05, S-07, S-09, S-10 and S-11 below.
- **Nothing is critical.** Most corrections are wording or one-line status decisions. This is not major rework.
- **A path to approval exists:** correct the named items; approve the consolidation, status and structure parts; decide X-1 and the others individually.

## C. Executive assessment
1. D is mainly a faithful consolidation of v1.4 and the working instructions. Of 161 matrix rows, 73 are retained, 33 consolidated, 39 new, 11 modified, 4 retired and 1 rejected. [E]
2. The text is candid about what it does not know. R1, the per-source form and the "different model" hypothesis are all labelled open, untested or [I]. R1 is not claimed to be solved by measurement; X-3 says it "does not show completeness". [E]
3. Weighted by text, about 85% of D governs verification, coordination or measurement. The extraction instruction is one bullet (L86) plus 1b (L87). Under v1.4, which is in force, there is no extraction instruction at all. [E, I]
4. The recent, measured defect classes are mapping and fidelity defects: missed homes 16, dropped qualifiers 14, overstated lineage 4. There is no measured case of a misread central mechanism in S0571–S0596. [E]
5. So reconstruction completeness is a real open question, not an established deficiency. Evidence for a deficiency is thin. Evidence that the checks can see one is thinner. [I]
6. A rule-architecture problem recurs: the same responsibility is stated in several places with different strength. Examples are reviewer staffing (five places), lineage, restatement-versus-refinement (two taxonomies) and reviewer steps living in the rulebook while RI lacks them.
7. The authority regime favours the existing book. A missed home or a dropped home qualifier is a defect. "Home misapplied" or "source narrowed by its home" has no class. "Settled" is not defined and is not VALIDATED. This bears directly on case (j).
8. One unmarked new sentence (L318) and a conflict with L316 were not caught by the checks (T-checks test marks and timestamps, not soundness).
9. The experiments are honestly disclosed. X-1's stop threshold is not executable. X-3 only classifies misses that reviewers of one model family already found.

## D. Findings

| ID | Sev | Location | Evidence | Finding | Why it matters | Correction or disposition | Principal decision |
|---|---|---|---|---|---|---|---|
| S-01 | high | D L86 (§2.1a) against RI L36–48 | [E] §2.1a lists arguments, mechanisms, models, concepts, reasoning, conclusions, assumptions, conditions, qualifiers, limits, open questions, and implicit implications. It does not list relationships among the source's concepts, internal tensions or contradictions, derivations as such, or novelty. RI's blind inventory lists relations, exceptions, contradictions, changes over time and domain rules. | The reviewer's inventory categories are richer than the author's reconstruction brief. The author is told less than the checker looks for. [I] The Professor is not told to keep a source's internal structure. X-3's own miss classes (relationship missed, argument fragmented, valid derivation overlooked) are named as failures that no rule guards against. | §2.1a is the only extraction rule. Demonstrated evidence is one early probe miss: S0066, "two unreconciled placements of KnowledgeOS" (EFF §14). So this is a possible deficiency, not an established one. [E, I] | Make the §2.1a list point to the RI inventory categories, one list with one home (P2). Do not add a new rule. Mark it "possible deficiency, evidence thin". | yes |
| S-02 | high | D §0 mission, §2.3, §4 (Ch. 0–2 rewrite), §2.7 | [E] The rules cover finding a home (§2.3), a no-home entry (§2.1b), the map and TODO (§2.7), and rewriting Ch. 0–2. Nothing says when a source's contribution amends a settled section elsewhere. In §8.153 .3 integration is by citation and verdict ("agreed in direction", "divergence", "input to F13a"), and the homes are unchanged. "Carry" appears nowhere in D. | The mission's last verb, "systematically integrate into the right chapters", has no rule defining "integrated". Nor is it named as an open question, as R1 is. Integration is presently citation plus carry list plus rotation. [I] | Without it, "integrated" means "cited from Ch. 8". Whether that serves the mission is [U]. | Add an [open] entry beside R1: "integration completeness". Define in one sentence what counts as integrated, or say it is undefined. | yes |
| S-03 | high | D L97 (§2.3, N-4), L176 (§6.4 checklist) | [E] "A claim that re-derives a settled result without citing its home, or drops the home's qualification, is a defect." §6.4 lists "an existing settled home missed or its qualification dropped". INT L115 and §9 label D-01, the one high residual from settlement, "missed home (home misapplied)". §8.153 L5: "Status: settled (review C159…)". "Settled" has no definition in D. | Pressure runs one way. A source idea mapped into a home that does not fit, or narrowed to that home, has no class in §6.4 or §10. "Settled" means one window review plus a consolidation, not an independent VALIDATED verdict. CON-0186 VALIDATED rests on one reviewer (INT §1 item 9). Only §2.8 marks dependencies "unverified" in that case. | Case (j) is a gap in the rule text. Actual harm is [U]. The reopening trigger is the Principal's own wording, "revisit earlier work when new evidence or contradictions justify" (§1 quote). | Define "settled" against VALIDATED in §2.3. Add "home misapplied or source narrowed" as a separate class in §6.4 and §10 (it already exists in the integration report). State the reopening trigger by pointing to §5 forks and §2.8. | yes |
| S-04 | normal | D L86 against L26 and L98–103 | [E] §2.1a: "No book homes and no lineage readings in the reconstruction." In §8.153 .2 the closing "Across the five" paragraph carries lineage ("one voice… the adviser line") and a book-home pointer. INT §10 lists "book homes or window references inside .2" as defects (C-07/F-05; D-12). D uses "Across" (L26) but never defines it, and §4's section order omits it. §2.3a.3 requires lineage counting. | Rule and practice conflict. A literal reading of §2.1a would remove the lineage reading from where practice puts it, with no named home. | Define "Across" and say where lineage and cross-source contradiction are recorded (.2's last paragraph, or the claims). | yes (small) |
| S-05 | normal | D L87 (1b) against practice | [E] §8.153 records many contributions as "no counterpart in D; input to F13a". 1b covers "a contribution that fits no existing home". | Interface missing. Is "no counterpart in D" (a verdict on the book's design) an unhomed contribution needing a TODO entry? If yes, 1b floods. If no, the boundary is unwritten. | Ambiguity at the point where unhomed knowledge enters. | One sentence separating "no counterpart" (a claim verdict) from "unhomed" (no place in the book). | no |
| S-06 | normal | D L25 (R1) | [E] D says the blind inventory and coverage table "account for passages". RI L48 specifies a ranked list "about 10–15 lines per source". The consolidation coverage is against those inventories. D cites "3 clear misses in 12 passages". EFF §14 says the first batch of five was not blind, and the passages are early (S0042, S0066, S0187). EFF reads it as: "genuine material misses are few… the gap is small. No rule change follows." EFF §4 E-3 is still pending, which asks whether the current method already closes the gap. EFF §15: section length −45% and "knowledge content per source was not measured". INT §10 found each .2 faithful and "no theory is lost by the form itself". | D understates the resolution limit: the inventory samples roughly 10–15 items, not passages. It cites the probe without its own limits and without the source's own conclusion. It omits that −45% section length is unmeasured for content, and omits the one positive datum on E-2. | The Principal needs R1 stated with its real evidence base. As written it is open, but the evidence picture is tilted. | Correct the sentence. Add the three omitted facts. No new rule. | no |
| S-07 | normal | D L144 (§4 S-1); v1.4 §4 in force | [E] v1.4 §4 forbids "revision tags or correction notes in the theory text". D §4 allows "R3 notes and theory-relevant qualifications". Sections 8.153 and 8.154, the evidence base, carry dozens of inline tags: "(restated at review, W-02)", "(consolidation S0571–S0596, D-04)", "(retagged at review, W-05)", plus "Window C159" and "review/C159-…" paths. | Practice and rule conflict on a rule already in force. The tags serve traceability of settlement edits. Whether they are "R3 notes" is not stated. [I] | The Principal's D-1 condition (1) shows the question matters to him. | State whether inline provenance tags are permitted, and in what form. | yes |
| S-08 | normal | D (absence); template G4 | [E] "Carry" does not occur in D, v1.4 or the WI. The decision record (L1497, L1507) and brief template G4 use "carry items", and CARRY-TO-S0597-S0621.md exists. D §14 does not list it. | The only durable mechanism for a contribution missed at first reading (case h) is an unwritten practice. | Silent practice outside the rulebook in a text that claims to be complete. | Record the carry list as a practice or procedure artifact in §14, or state that it is not a rule. | yes |
| S-09 | normal | D L7, L169–176; RI | [E] D calls RI "the one home of how a review is done". Part B, hand-check-before-flags, the recurring-defect checklist, unhomed listing and X-3 tagging are reviewer duties placed in D §6.4 or §13. RI contains no "unhomed", "reconstruct" or "qualifier". RI is normative and changes only by Principal decision (L275). WI K12 shows Part B was added to commissions. | A reviewer given only RI does not receive the new duties. Commissions carry them. That is a second, unnamed home. | Approval creates reviewer duties in a document the reviewer is not given. | Approval must carry an RI update, or D must say that commissions carry them. | yes |
| S-10 | normal | D L316 and L318 | [E] L318, "Tools implement rules; they never define them. Where a tool and this rulebook differ, the rulebook governs", is unmarked (so read as in force) and is not in v1.4, the WI or the matrix (0 hits). L316 delegates R2 tiers to "`undefined_terms.py` and its documentation". | An unmarked new rule that the same page contradicts. | This is the F-03 defect class again, and T13 cannot see it because the line has no mark. | Mark L318 [proposed] and give it a matrix row. Define the tiers in the rulebook, or drop L318. | no |
| S-11 | normal | D L172, L216, L236, L242 | [E] Reviewer staffing is stated four times in D, plus G8 in the brief template: §6.2 "two reviewers on different models" (retained); §12 second blind reader on a different model (proposed); §12b "two reviewers on different models, or … three reviewers"; §12c "two reviewers per part". INT L48: the integrator is "of the same model family as the author and the reviewers". RULE-ANALYSIS §7: model difference "[U]". | One responsibility, four formulations at different strength. §6.2 and §12b keep the "different models" wording that §12 downgrades to a hypothesis. Conformance of the S0571–S0596 pairs to "different model" is [U]. | Risk of the L-3 mismatch (rule versus practice) recurring. | One staffing table by review kind. Add "conformance unverified" to the model clause. | no |
| S-12 | normal | D L97 (§2.3) against L100 (§2.3a.2), L101 (§2.3a.3), L148 | [E] §2.3: mark hits "same / extends / different". §2.3a.2: refinement versus restatement. N-5's overlaps cell does not list §2.3. §2.3a.3 (lineage counting) repeats §4's "shared origin one line" and RI's lineage step. | One judgement, two taxonomies. A lineage rule sits in a repeated-material rule. | Ambiguous call when the home exists. | State the mapping (same = restatement; extends or different = refinement). Leave lineage counting at its §4 home with a pointer. | no |
| S-13 | normal | D L267 (X-1), L265 | [E] The X-1 stop rule is "exceed the earlier session's level by more than the variation seen so far". There are two periods and no stated variation. Missed-home counts for the pilot sections are not given. The draft states that quality signals were "slightly worse" and the order of work was broken in all five windows. "Each runs only if the Principal approves it with v1.5": no per-experiment approval mechanism is stated. | The stop condition is not executable. Approving D as a whole could start X-1 by inclusion. | X-1 should either be defined to a stop number or excluded. | Define the threshold and baseline, or exclude X-1. Require a per-experiment approval line. | yes |
| S-14 | normal | D L269 (X-3), §10 | [E] X-3's classes ("wrong home", "contribution not integrated") overlap §10's "missed home" and the integration report's sub-class "home misapplied". There are no assignment rules. X-3 tags only confirmed findings. | It measures a lower bound set by same-family reviewers. The draft says "does not show completeness". It does not say the unseen residual is unmeasurable by it. The planted-gap test (detection 2/4, 3/4, 3/4, RULE-ANALYSIS §7) is the only instrument that measures reviewer misses. Whether it plants omissions is [U]. | The experiment is honest but its output is easy to over-read. | Define each class in one line. State the lower-bound limit. Consider a planted-omission class as an open question. | no |
| S-15 | normal | D L147 (§4 qualifiers), §2.8, §6.4 | [E] The closed set (only, in form, in part, …) is the book's agreement-qualifier family. A source's own conditions ("if factivity is part of our contract") are caught only by reviewer judgement. INT §8 and §4: drops were found in index, map, title, summary and block-11 restatements; the tool confirmed 4 of 59 flags. | The machinery polices restatements. It does not reduce their number, although P2 ("one fact, one home") would. Part B starts only from claims whose header carries a qualifier. [I] | Treats a symptom of duplicated claim text. | Name "restatement duplication" as an open question. Do not add a rule. | no |
| S-16 | low | D L14 against record L1512; L77 | [E] The record says "Direction adopted (from the adviser's text the Principal follows)". D writes "(decided 2026-12-01T21:52:57Z)". D L77 treats D-30 as "direction". | The mission is the adviser's wording the Principal follows, labelled "decided". Inconsistent with the D-30 handling. | Status inflation, mild. | "direction adopted". | no |
| S-17 | low | D L16, L14; M | [E] D: "Each rule below serves one of [five principles]; the matrix names which." M has no principle column. P1–P5 appear in 4 of 161 rows. M has an overlaps entry for 28 of 161 rows. | A present-tense statement that is false. "Which rule owns which responsibility" is not systematic. | Overclaim about the matrix. | Reword, or add a principle column. | no |
| S-18 | low | M rows W2, W3, K8, N-3, N-25; D L8, L86, L128, L134 | [E] M gives W2, W3 and K8 "proposed by v1.5". D marks the numbers and the order of work "in force" and the precedence rules [proposed]. §2.1a carries [proposed] and "in force provisionally" in one bullet. N-25 (blind inventory not primed by the draft) is classed "operational coordination", though it is an independence rule. | Status in the matrix differs from the text for the same rule. The reader cannot tell what binds today. | Partial approval needs clean boundaries. | Split the rows or the text marks. | no |
| S-19 | low | D L25, L115, L180, L269 | [E] "R1" names both a check (register home, §2.8) and the open question (reconstruction completeness, §0). "R3" names the inbound-citations check and X-3's "standing condition R3 of the efficiency strategy". | Homonyms in a document whose discipline forbids them. | Citation confusion. | Rename one family. | no |
| S-20 | low | D L9, L174–177 | [E] The header says v1.4's section numbers are kept. In §6, v1.4 item 4 (the settlement) is now item 5. M row "v1.4 §6.4 → §6.5" agrees. I found no unversioned citation of "§6.4" in the lane files I opened. [E, U for the rest of the repository] | Minor. The claim is not exactly true. | Low. | Say "section numbers kept; §6 items shift". | no |

## E. Knowledge-reconstruction assessment

**Does v1.5 direct an AI to extract, reconstruct, understand, derive, preserve, verify and integrate each source's knowledge into the right chapters?** [I] Partly.
- **Extraction and reconstruction:** one proposed or provisional bullet (§2.1a), plus 1b for no-home knowledge.
- **Verification and fidelity:** strong and detailed.
- **Integration:** by citation only (S-02).
- **Understanding:** no rule, no measure, and no named concern.

**Classification of the quantities involved**

| Item | Class | Basis |
|---|---|---|
| Missed homes 16, dropped qualifiers 14, overstated lineage 4 (S0571–S0596) | established defect classes | counts re-derive: the paired table sums to 21, 27 and 20 [E]; 68 / 12,264 lines = 5.5 per 1,000 [E] |
| Cause of the 16 missed homes | possible deficiency, cause not shown | D says "not established"; EFF reads it as a fresh-context cost [I] |
| Reconstruction completeness (R1) | open research question | evidence of deficiency thin (S0066 plus early probes); instruments cannot see it (S-06, S-14) |
| E-2 improves extraction | unestablished [U] | no recall comparison; bundled with S-1, A-1, S-2; INT §10 says the .2 form is faithful, not that it improves recall |
| Integration into destination chapters | possible deficiency, not named | S-02 |
| Existing theory narrowing a source | possible deficiency | one high finding (D-01) of "home misapplied"; no class |
| R1's treatment in D | a justified correction of the earlier review's F-01 | named open, "no rule answers them yet", "does not show completeness"; the criticism is the evidence tilt (S-06) |

**The ten cases**

| Case | Result | Rule or missing piece |
|---|---|---|
| a. Many interrelated mechanisms | partly | §2.1a lists mechanisms. Nothing says to keep how they connect. In practice .2 is a flat bullet list by line range. X-3 names "relationship missed" and "argument fragmented" without a guard. (S-01) |
| b. Internally contradictory assertions | partly | RI classes slips as "source defect", counted only if the theory relies on them. Practice records "Slips in the sources" and "unconditional in one passage, conditional in another" (§8.153 C1) [E]. §2.1a has no internal-tension item. §5 covers rival lines, not a source against itself. |
| c. Implicit but justified | partly | §2.1a "legitimately implies (marked as such)". No test for "legitimately" and no named label (Int or Ded). Whether practice does this is [U]. |
| d. Heavy qualifiers and exceptions | handled (restatements); partly (source's own qualifiers) | §4 "travel", Part A as aid, Part B, §2.1a "qualifiers". Practice shows careful capture (§8.153 factivity). The closed set is the book's family (S-15). |
| e. One source, several chapters | partly | §2.3 search, mapping lines to many homes by citation. No rule for amending the several destinations (S-02). |
| f. Knowledge with no home | handled | 1b: owner, reconsideration at consolidation, closing conditions. Interface with "no counterpart" (S-05). |
| g. A refinement, not a replacement | partly | §2.3a.2 gives a refinement a full claim. §2.3 "extend an existing home" is ambiguous: write into it, or cite it? No rule on amending the home (S-02, S-12). |
| h. Missed at first reading | partly | Blind inventory, consolidation coverage, rotation. The carry list, which is the post-settlement mechanism, is unwritten (S-08). There is no re-read trigger except for out-of-order sources (§3). |
| i. Not stated as a direct assertion | partly | §2.1a "implicit". Knowledge carried by a table, schema, count or omission is not named. Practice captured one such case: the census's "1 of 141 documents cites another by ID" (§8.154 .2) [E]. The rule is thin. |
| j. Existing theory absorbs or narrows | gap | One-directional defect rules (S-03). "Home misapplied" is not a class. "Settled" is not defined. |

## F. Rule-responsibility architecture
- **Overlaps stated but not resolved:**
  - qualifiers in four places (§4 obligation, §2.8 tool, §6.4 review check, §12 tally; M names them);
  - lineage in six places (§2.2, §2.3a.3, §4, §6.4, RI, §2.1a's prohibition);
  - severity (§6.5 and RI);
  - challenge by type (§2.2 and RI L88);
  - reviewer staffing (S-11).
- **Missing interfaces:**
  - 1b versus "no counterpart" (S-05);
  - "Across" (S-04);
  - X-3 versus §10 classes (S-14);
  - §2.3 versus §2.3a (S-12);
  - the carry list (S-08);
  - rulebook versus RI (S-09);
  - integration (S-02).
- **Mislocated or bundled:**
  - §3 holds reading depth (coverage), the window (coordination), the order of work (an independence rule), stop and report (governance) and overlapping windows. This is five responsibilities under one title.
  - §4 is a bag of about ten responsibilities, including roles, summaries, outline and implementation ideas, which are records.
  - The verdict-status rule (epistemic) sits in the settlement list.
  - The tool-precedence rule and the roles glossary sit at the end of the dependency table (§14).
- **Acceptable:** §2.8 and §6.5 are bundles of related checks, each with one concern. I do not recommend splitting them or merging anything to reduce the count.
- **No contradiction between two rules,** except §2.1a versus practice (S-04) and L316 versus L318 (S-10).

## G. Traceability and preservation: material defects only
- **Silent losses:** none found. The matrix covers the WI rows, including K10, K11, W6, W9 and K1 details, which the prior review flagged. They are restored in the text. [E]
- **Anchors:** 0 mismatches across all live rows. [E]
- **Status mismatches between matrix and text** (S-18).
- **No row for L318** (S-10).
- **K5 retirement basis:** "the study was set to report at S0428–S0452" shows a date, not a result. It is labelled a proposed retirement. [E] Whether the study reported is [U].
- **Cannot be checked from my permitted set** [U]:
  - the custody and "kept outside the repository" detail (N-20, 00-access);
  - N-11's basis;
  - adviser findings F4, F6, F7 and F15.
- **The check suite passes** (I ran it: "all checks pass"). It tests marks, timestamps and anchors, not soundness. It did not catch S-10, S-17 or S-18. [E]

## H. Elements needing Principal decisions

| Element | Recommended disposition |
|---|---|
| S-01 (§2.1a list) | Point it to the RI inventory categories. Mark "possible deficiency". |
| S-02 (integration) | Add as [open] beside R1. |
| S-03 (settled authority) | Define "settled"; add a "home misapplied" class. |
| S-07 (inline review tags) | Decide permitted or not, and in what form. |
| S-08 (carry list) | Record as practice, or state it is not a rule. |
| S-09 (RI update) | Approve with an RI update, or state that commissions carry the duties. |
| X-1 | Exclude, or fix the threshold and baseline first. |
| X-2, X-3 | Approve each by name. |
| N-19c (line cap becomes hard) | Exclude. The basis is an adviser remark (F6), and the record has no decision on it. [I] |
| N-19b (a source above the cap is its own window) | Exclude. The record has no decision on it. [I] |
| N-20 and N-21 (custody; D-T2 as a standing step) | Keep as proposed only if the GE attests the basis to the Principal. |

## I. Approval recommendation (advisory, separate from the Principal's authority)
- **Do not approve D as it stands.**
- **First, correct the wording items:** S-04, S-05, S-06, S-10, S-12, S-16, S-17, S-18, S-19 and S-20. They need no decision beyond acceptance of corrected wording.
- **Then decide, one at a time:** S-01, S-02, S-03, S-07, S-08, S-09 and S-13.
- **On the Principal's choosing, approve the structure and in-force consolidation** (§0 principles, §1, §5, §7, §13, §14 and the retained v1.4 rules) **while leaving the contested proposed items (§2.1a, §2.3 and X-1) pending.**
- **Approve X-1 to X-3 individually,** not by inclusion.
- Nothing here should be applied operationally before the Principal decides. v1.4 stays in force.

## J. Files opened and commands run
**Files opened (whole or in part):**
- 03-methodology: RULEBOOK-v1.5-DRAFT.md (whole); RULEBOOK-v1.5-TRACEABILITY.tsv (via python); RULEBOOK-v1.4.md (whole); RULEBOOK-v1.5-INDEPENDENT-REVIEW.md (L20–99; the rest only as a truncated preview); REVIEWER-INSTRUCTIONS.md (whole); WORKING-INSTRUCTIONS-IN-FORCE.md (L1–12 and grep); CONSOLIDATION-BRIEF-TEMPLATE.md (grep and L24–46); PRINCIPAL-DECISION-RECORD-RULES-20261018.md (L1460–1520 by timestamp, plus greps); PROPOSAL-EXTRACTION-EFFICIENCY-20261130.md (L36–55, L101–177, headings); RULE-ANALYSIS-20261130.md (whole); PROPOSAL-REPEATED-MATERIAL-RULE-20261130.md; PROPOSAL-QUALIFIER-CHECK-20261201.md.
- 06-theory/manuscript/review/CONSOLIDATION-S0571-S0596: INTEGRATION-REPORT.md (L1–70, L82–115, L294–360, L414–432 and greps); SETTLEMENT.md (only `wc` and a grep for "model", no hits).
- 06-theory/manuscript/chapter_08: §8.153 (whole) and §8.154 (L1–45), two of the five allowed.

**Commands:**
- `wc -c` and `wc -l` on the object, the matrix and the evidence files.
- Python scripts that parsed the matrix: row listing and status counts, anchor-versus-section test, overlaps and principle counts.
- Greps in the lane files for "carry", "unhomed", "qualifier", "reconstruct", "different model", "§6.4", "Tools implement".
- `python3 -I 03-methodology/checks/check_rulebook_v15.py` from the lane: all checks pass.
- A `cd ..` from 03-methodology.
- One chapter_08 directory listing, filtered by `grep`.

No git commands.
