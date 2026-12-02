# Rulebook v1.6: final approval package after the follow-up review

| Field | Value |
|---|---|
| Authority | The Principal's decision addendum 2026-12-02T21:06:50Z: correction round, focused follow-up review, then "a final approval package, including any remaining Principal decisions", then stop. **This package is not approval.** It does not authorise X-4 or X-5, synchronisation or activation. **Rulebook v1.5 remains authoritative**; the Professor continues under v1.5 |
| Prepared by | the Governance Engineer (GE), who also wrote the corrections under review. This package recommends; the Principal decides |
| Follow-up reports (verbatim, immutable) | `RULEBOOK-v1.6-FOLLOW-UP-REVIEW-LANE.md`, reviewer L2 (Opus), sha256 `a5820c94b33033ec24bd648bcdf0f334f118d1662f72839ba1777ed99274a86e`, received 2026-12-02T21:26:36Z · `RULEBOOK-v1.6-FOLLOW-UP-REVIEW-THEORY.md`, reviewer T2 (Sonnet), sha256 `518d7850744b88fa64faf9f2e7f87fe842deaefd3b50b9be92e7962c12c5ca34`, received 2026-12-02T21:24:16Z |
| Unchanged | the corrected draft, the matrix, v1.5 and `REVIEWER-INSTRUCTIONS.md` since `6cdeec3f3` (checks F11, P11). The errata in §4 are listed, not yet applied |
| Checks | `checks/check_v16_approval_package.py` P1–P11, written before this package (RED 10 of 11; P11 tests what must be preserved) · `checks/check_v16_followup_review.py --reports` F1–F11 pass |
| Labels | [V] checked by the GE in the records · [I] interpretation · [U] not established |

## 1. The result in brief

- **No critical finding.** Neither follow-up reviewer found one. Both mark the proposed severity amendment (A6) as possibly critical *if adopted unchanged*, because it would weaken the critical stop.
- **No major finding is left open.** All 26 are closed or partly closed. The two reviewers differ in how many are only partly closed: L2 18 closed and 8 partly; T2 13 closed and 13 partly. T2 judges closure by whether the defect can still occur; L2 judges it by whether the remedy is in place, and books what remains as new findings. 12 majors are closed in both reviews; 7 are partly closed in both.
- **New findings: 43 in total, in 11 themes (§3).** L2 has 26: 12 major, 11 minor and 3 recommendations. T2 has 17: 10 major, 6 minor and 1 recommendation. The two reviewers ran blind to each other and converge on five themes: the verifier's workflow, the word "verdict", the §10 codes, X-4/X-5 and A6.
- **The corrections are in the text but do not yet work as method** in those five themes. L2 does not recommend approval until they are corrected or accepted as limitations. T2 lists seven decisions for the Principal before approval.
- **The GE's recommendation (§6):** do not approve v1.6 yet. Authorise a second, narrow correction round on the five convergent themes, with checks first. Then hold one short verification by a single reviewer and submit for approval.

## 2. Closure of the 26 major findings: both verdicts

| Finding | L2 (Opus) | T2 (Sonnet) | What remains |
|---|---|---|---|
| L-1 | closed | partly | verifier inputs and commissioner (theme A) |
| L-2 | closed | closed | — |
| L-3 | closed | closed | — |
| L-4 | closed | closed | correction re-verification (theme A) |
| L-6 | closed | closed | the `[experiment]` mark (theme D) |
| L-7 | partly | partly | codes: owners, blinding, "detected by" (theme C) |
| L-8 | closed | partly | X-4 mapping not a partition (theme D) |
| L-9 | closed | partly | X-4 materiality, comparator, blinding (theme D) |
| L-10 | partly | partly | X-5 groups and frame (theme D) |
| L-11 | partly | partly | X-4 confirmation still with the integration review; wrong reason cited (themes D, I) |
| L-12 | closed | closed | — |
| L-13 | closed | closed | — |
| L-14 | closed | closed | the detection tag's rules (theme C) |
| L-15 | partly | closed | overlaps cells empty or ownerless (theme I) |
| T-1 | closed | partly | evidence wording "failed" (theme I) |
| T-2 | closed | closed | — |
| T-3 | closed | closed | — |
| T-4 | closed | partly | the measure's denominator (theme A) |
| T-8 | closed | closed | — |
| T-9 | partly | partly | the label of linked evidence (decision 6.6) |
| T-10 | closed | partly | Professor's role residue (theme G) |
| T-12 | partly | partly | as L-7 (theme C) |
| T-14 | closed | closed | — |
| T-16 | partly | partly | as L-9 (theme D) |
| T-17 | partly | partly | as L-10 (theme D) |
| T-18 | closed | closed | the detection tag's rules (theme C) |

## 3. New findings, by theme

| Theme | Findings | Convergent? | Content in one line |
|---|---|---|---|
| A. Settlement verifier workflow | T2 N1, T2 N2, T2 N3; L2 N2, L2 N3, L2 N19, L2 N22, L2 N23 | yes | The verifier sees only lines the editor cites, so it misses the "lines not read" failure (10 of 19 X-2 defects). No commissioner is named. Corrected edits are not re-verified. Its report has no verbatim custody. The measure has no denominator. Independence is not stated as one principle. Rejected findings go unreviewed |
| B. "Verdict" used in two senses; restatement lines | T2 N4; L2 N1 | yes | "Agreed → agreed in part" can be read as an exempt verdict regrade, so a content edit escapes control 2. Index, map and summary lines, where most qualifiers are lost, are not clearly settlement edits |
| C. §10 codes | T2 N5, T2 N6, T2 N7; L2 N4, L2 N5, L2 N6, L2 N7, L2 N8, L2 N24 | yes | No coder is assigned. "Detected by" has no values or rules. The missed-home rule contradicts §2 step 3. Class cannot be coded blind. Location mixes two keys. The tie-break by list order hides dropped qualifiers. Labels fall to "other". The rules are untested and were fitted to the GE's own audit |
| D. X-4 and X-5 | T2 N8, T2 N9, T2 N10; L2 N10, L2 N11, L2 N13, L2 N14 | yes | Neither can attribute yield to its method (no comparator; RQ-12 is deferred, so state the limit). X-4's blinding and its stop rule conflict, and the version compared is unstated. X-5's groups overlap, the missed-home group yields zero by construction, and claims without a home are not sampled. The `[experiment]` mark reads as approval. The X-4 categories are not a partition. Sample sizes are fixed before the frames exist |
| E. A6, severity (proposed) | T2 N11; L2 N9, L2 N17 | yes | "Dependants named" narrows critical against F3. The default to the lower severity runs against caution. High is tied to post-settlement codes. "Coded once" conflicts with two coders. §10 speaks of the rule as present |
| F. Experiment status at activation | T2 N16; L2 N15, L2 N26 | yes | X-1's run and its text are stale. One status rule is needed for X-1, X-2 and X-3. No new baseline is named after the break |
| G. Professor's role | T2 N13; L2 N23 | partly | "Not described as verified" has no detecting duty and sits uneasily with Ded. Non-edit dispositions (rejections) are not reviewed |
| H. Part A tool | T2 N12 | no | "Pointer list only" goes beyond RQ-10. The plant-design lesson (no nearby second copy) is not carried |
| I. Evidence and record wording | T2 N14, T2 N15, T2 N17; L2 N16, L2 N18, L2 N20, L2 N21, L2 N25 | partly | "The Principal's choice" is unsupported. The matrix says "failed". The class list appears twice. "Of one model family" was lost from the X-3 limit. Before/after texts for closed change logs have no home. Overlaps cells are empty. RQ-13 is cited where RQ-11 is meant. The label of check V14 is out of date |
| J. D7 not effective at runtime | L2 N12 | no | Reviewer L2's loaded definition still forbade `00-access/`. It opened the three named files on the commission's and D7's authority, and disclosed it |
| K. Workload | T2 N17; L2 §4.3 | yes | A verifier per window, two coders per figure and coverage dispositions are all unmeasured while RQ-11 is deferred |

## 4. The GE's verification of the decisive claims, and errata

**Verified against the records:**
- **L2 N6** [V]: draft §10 class rule "neither cites it nor carries its qualification" against §2 step 3 "without citing its home, **or** drops the home's qualification". They contradict.
- **L2 N16** [V]: v1.5 L272 "*Limit:* it counts only misses that reviewers **of one model family** found"; the draft's §10 reads "it counts only misses reviewers found". A qualifier was lost in the GE's move; K25 checked another anchor.
- **A6 against F3** (T2 N11, L2 N9) [V]: `REVIEWER-INSTRUCTIONS.md` L160 makes a missing premise critical where "it decides a kernel or boundary question or a fork for the Principal (F3)", with no dependants required. A6 requires the dependants to be named. A6 would narrow the critical grade.
- **L2 N12** [V in part]: the agent definition was amended in `6cdeec3f3` (21:15:52Z), before the review was dispatched. The reviewer reports that the text it loaded still forbade `00-access/`. Likely cause [I]: agent definitions are loaded when the session starts, so an edit in a running session does not reach its subagents. The disclosure is honest: the three files opened were exactly those the commission named, as D7 authorises.
- **T2 N14** [V]: no decision chooses "no label" for linked evidence. The response matrix (row L-20) offered "a label of its own, set by the Principal".
- **T2 N15** [V]: matrix row N6-03 says "its column and its review position both failed". The evidence shows "did not stop them". The draft's §13 already uses that wording.
- **L2 N22, against D1's text** [V]: D1 says the next-window step-2 position "must not simply be reused as the sole verification control". The draft goes further and excludes the window's own step-2 reviewer (see §5).

**Errata of the GE's own records (listed here; applied only in an authorised correction round, since F11/P11 hold the draft and matrix fixed):**
1. Correction report §2 (L-20, T-9) and §3: "the Principal's choice" means "left to the Principal", not "chosen". The question stays open (decision 6.6).
2. Matrix N6-03: "both failed" becomes "the column caught none; the next-window checks did not stop them (one inferential item, C2.6 item 3)".
3. Draft §10: restore "of one model family" in the reconstruction-miss limit.
4. `check_rulebook_v16_draft.py` V14: the label still reads "targeted human review"; correct it to "reviewer judgement independent of the tool".
5. Correction report L-11: the reason for no workload split is RQ-11's deferral, not RQ-13.

## 5. Where the GE disagrees with the reviewers

- **L2 N22:** I disagree in part. L2 calls the exclusion of the window's own step-2 reviewer "more than D1 decided". That is literally true. The reason is that this reviewer's findings drive the edits, and often its wording too, so it would verify the consequences of its own judgement. I agree with L2's remedy: one stated principle for every type ("not the editor, not an author of adopted wording, not a reviewer of the same scope"). It should be marked as the GE's drafting, for the Principal to confirm.
- **L2 N8, test sample:** I disagree with testing the rules on the S0597 sample of 40. Those are the disagreements the rules were drafted from, so agreement there is not validation (T2 N5 says so). I recommend T2's choice: a fresh sample, the S0622–S0647 findings, coded blind.
- **L2 §0 ("the Professor's correction report"):** a factual slip. The correction report is the GE's, not the Professor's. It does not affect the findings.
- **T2 N8, X-4 comparator:** I agree with both reviewers that the limitation should be stated rather than a comparator added; a comparator would bring in deferred RQ-12.
- **T2 and L2, the closure counts:** I accept both. My report's "51 closed" counts remedies implemented. The reviewers' stricter counts are the ones to rely on for approval.

## 6. Remaining Principal decisions

1. **Approve now, or correct first?** Recommend: do not approve yet. Authorise a second, narrow correction round on themes A–F and the errata (§4), with checks written first. Do not re-open closed findings and do not redesign.
2. **The verifier workflow (theme A).** Recommend:
   - the GE commissions the verifier and checks its copy list;
   - the verifier reads each cited passage in its source section, or the home whole, and also receives the window's rejected findings;
   - corrected edits are re-verified once by another verifier;
   - the verifier's report is saved verbatim with its sha256;
   - edits verified per type are reported as the measure's denominator;
   - one independence principle covers every type.
3. **Validating the §10 rules (theme C).** Recommend:
   - fix the rule text: owners, "detected by" made multi-valued, the missed-home rule aligned to §2 step 3, location keyed to the defect, class coded from finding text with recorded codes removed;
   - then a blind double-coding of the S0622–S0647 findings before the rules bind;
   - agreement is reported per field.
4. **A6, the severity amendment (theme E).** Recommend: reject A6 as drafted. Keep F1–F4 and the critical grade exactly as in `REVIEWER-INSTRUCTIONS.md`. Redraft only a high/normal boundary in the reviewer instructions' own terms, with no default to the lower severity. Say whether severity gets a second coder.
5. **X-4 and X-5 (theme D).** Recommend: state in both that they can show what the extra pass finds, not that its method is the cause (no comparator; RQ-12 stays deferred). Then:
   - X-4: normalise both reconstructions to one form and fix the version compared;
   - X-5: define disjoint groups by each claim's final verdict, add a sample of claims without a home, and drop the missed-home group from yield;
   - define `[experiment]` as approved only by its own approval line.
6. **The label of linked implementation evidence (T-9).** Recommend: a claim supported only by linked evidence carries Int, with the note "feasibility". This is L2's suggested default.
7. **Experiment status at approval (theme F).** Recommend one rule: the status of X-1, X-2 and X-3 is stated in the approval decision. X-2 ends; X-3's run has ended (confirm); X-1 is decided then, by its named spans. The first v1.6 consolidation is the new baseline.
8. **Accepted limits.** Recommend accepting explicitly:
   - workload is unmeasured while RQ-11 is deferred (theme K);
   - B-01 propagation stays unmeasured (L-10);
   - the theme H points stay open until the tool's acceptance test is designed;
   - independence is limited: every reviewer runs on one model family (Claude); Opus and Sonnet give model diversity within one family, not independent model judgement ([P3]).
9. **D7 at runtime (theme J).** Recommend: before the next commission that names `00-access/` files, the GE confirms in a fresh session that reviewers load the amended definition. Until then, each such commission carries the Principal's grant explicitly.

## 7. Copy-ready decision text

The recommended decision, if the Principal agrees:

> **Principal Decision: Rulebook v1.6, second correction round**
>
> I have read the follow-up reviews (L2, T2) and the approval package. I do not approve Rulebook v1.6 yet. Rulebook v1.5 remains authoritative and the Professor continues under it.
>
> I authorise a second, narrow correction round, checks first, on themes A–F of the approval package and the five errata in its §4, as recommended in its §6 items 2–7, with these choices:
> - Verifier: the GE commissions it; it reads cited passages in context and the window's rejected findings; corrected edits are re-verified once; its report is saved verbatim with sha256; one independence principle for all types.
> - §10 codes: fix the rules as recommended, then a blind double-coding of the S0622–S0647 findings before the rules bind.
> - A6 is rejected as drafted; F1–F4 and the critical grade stay unchanged; only a high/normal boundary is redrafted.
> - X-4 and X-5 state that they cannot attribute yield to method; their groups, blinding and version compared are fixed as recommended.
> - Linked implementation evidence is labelled Int ("feasibility").
> - Experiment status is stated in the approval decision; X-3's run has ended; the first v1.6 consolidation is the new baseline.
>
> I accept as limitations: unmeasured workload (RQ-11 deferred), unmeasured B-01 propagation, the open Part A acceptance design, and one model family for all reviewers.
>
> Closed findings are not re-opened; nothing is redesigned. After the round, one reviewer verifies the corrections against this decision, and the GE submits for approval. This decision does not authorise X-4, X-5, synchronisation or activation.

If the Principal prefers to approve now with the findings as stated limitations, that option is open. The GE advises against it for themes A, B, C and E, because in each a safeguard would bind in a form the reviews show does not yet work.
