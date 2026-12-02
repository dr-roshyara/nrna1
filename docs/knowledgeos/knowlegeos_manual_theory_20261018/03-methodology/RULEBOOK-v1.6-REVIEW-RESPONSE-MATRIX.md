# Rulebook v1.6 draft: consolidated response to the two independent reviews

| Field | Value |
|---|---|
| Status | **The Governance Engineer's response, for the Principal. Every correction here is proposed and not applied:** the draft and its matrix are unchanged since `1875542cf` (checked: `checks/check_v16_review_commission.py --reports`, C16). The commission (addendum 2026-12-02T20:47:37Z) authorises review only |
| Reports | reviewer L (lane): `RULEBOOK-v1.6-REVIEW-LANE.md`, sha256 `58a87a9b…` recorded at receipt 2026-12-02T20:56:52Z · reviewer T (theory): `RULEBOOK-v1.6-REVIEW-THEORY.md`, sha256 `fcdac0f5…` recorded at receipt 2026-12-02T20:56:20Z. Both saved verbatim, extracted from the reviewers' own hand-back text |
| IDs | L-n is reviewer L's finding n; T-n is reviewer T's finding n. A reviewer's position is quoted from its report in short; the report is the authority |
| Labels | [V] checked by the GE in the records · [I] interpretation · [U] not established |

## 1. In short

- **Neither reviewer found a critical defect.** L: 14 major, 12 minor, 2 recommendations. T: 12 major, 14 minor, 2 recommendations. Both conclude the draft is not ready for approval. [V]
- **Both reviewers raised the same ten major themes independently:**
  - RQ-01's window verifier is the position that failed under X-2;
  - no verifier is named for consolidation edits;
  - X-2's pre-commit self-check is lost;
  - RQ-09 is incomplete;
  - X-4 has no baseline and no decision rule;
  - X-5's sample is chosen by the Professor's own marks;
  - the urgent route conflicts with the §12b chain;
  - [P5] is broken without mitigation;
  - RQ-02's filter repeats P4's path;
  - RQ-07 does not separate the Professor's work from governance verification.

  They share a model family, so their agreement shows process independence, not independent judgement ([P3]). [V]
- **The GE accepts 51 of the 56 findings as stated or in substance, accepts 4 in part and disputes 1 in part.** Seven questions are the Principal's to decide (§4). [V] (counts from §3)
- **The GE checked the reviewers' factual claims; all three were confirmed:**
  - the X-2 case analysis C2.6 says "the windows' step-2 checks of the previous rows (§2 step 9) did not stop them" (L-1, T-1);
  - the v1.5 anchor of N-30 ("aid, not a safeguard") is absent from the draft, while the matrix calls the row carried verbatim (L-16);
  - the v1.6 matrix lacks the overlaps column the header names (L-15).

  These are the GE's own drafting errors. [V]
- **Process note:** reviewer L did not open the four `00-access/` evidence files the commission named. Its agent definition says never to open `00-access/`, and it treated the permission as unclear. Its statements on that evidence are therefore [U]; reviewer T opened them. This conflict lies in the agent definition, which the GE does not change without the Principal (§4, D7). [V]

## 2. Where the reviewers disagree (kept, not merged)

| Subject | L | T | GE |
|---|---|---|---|
| Scope of a status mark (L-6, T-25) | **major**: return to "sentence or bullet"; the paragraph scope could make the [open] paragraphs non-binding | **minor**: widen it to "and the items nested under it" | Opposite directions. The GE proposes "the bullet it marks and the items nested under it", with each [open] mark covering only the question in its own brackets, written as a separate sentence. This meets both concerns |
| RQ-02 filter (L-12, T-20) | major | minor | Same remedy from both; the severity is the reviewers' own |
| Unlabelled linked evidence (L-20, T-9) | minor | major | Same remedy in substance. The GE leans to major: it is a new evidence class that bears on [P1] |
| RQ-07 (L-18, L-19; T-10, T-11) | minor: wording, plus a governance-verification gap; the draft meets the approved disposition | major: still not operationalised (T-10) | The GE accepts T-10. The register's problem was "not operationalised", and the draft adds only a statement |
| Who verifies consolidation edits (L-2, T-2) | a dedicated verifier, named for every settlement type, reconciled with §2 step 9 | before the consolidation settlement commits, by a fresh reviewer per stage-2 Part or the integration reviewer | Both reject the GE's "first window of the next span" alternative. The GE proposes a dedicated verifier before commit, per stage-2 Part. **For the Principal (D1)** |
| X-4/X-5 reviewers (L-11) | separately commissioned reviewers, not the integration reviewer | not raised (T-22 raises load only for the agenda) | The GE agrees with L |

## 3. Response matrix

**Agreement** codes:
- **both**: the two reviewers raised the same point;
- **L only** / **T only**: one reviewer raised it;
- **partly**: the two overlap in part.

**GE response** codes: accept · accept in part · dispute in part.

**GE proposal**: what the correction round would do. **Nothing has been applied.**

| ID | Reviewer position (severity) | Agreement | GE response | GE proposal (not applied) |
|---|---|---|---|---|
| L-1 | The window verifier is X-2's failed checker; the cause is not stated (major) | both: T-1 | accept [V]: the GE's X-2 note omitted C2.6 item (3) | State in the X-2 note and in N6-02 that the next-window checks also failed. Mark the window placement as untested. Give the verifier a per-edit list from the change record, a verdict per edit with the phrase read, and the cited lines on its copy list (T-7). Or move verification before commit (see L-2). Add a measure (T-4) |
| T-1 | Same as L-1 (major) | both: L-1 | accept [V] | As L-1 |
| L-2 | No verifier for consolidations, the last window before a consolidation, theory turns, milestone reviews or planted-gap stage 2; conflict with §2 step 9 (major) | both: T-2 (the consolidation part) | accept | Name the verifier for every settlement type. Proposal: verification before the settlement commits, by a reviewer other than the editor and other than the author of adopted wording (L-4). §2 step 9 stays as the next brief's listing, not as the verification. **D1** |
| T-2 | Consolidation verifier unspecified; verify before the settlement commits (major) | both: L-2 | accept | As L-2 |
| L-3 | Change record drops "phrase read" and "qualifier carried"; the pre-commit gate is lost; the note is made optional, against clarification 4 (major) | both: T-3 (gate and note) | accept [V]: draft L190 says "may add", while decision record L2016 says "kept" | Restore both fields. Make the editor's note mandatory: an edit noted not consistent is corrected or withdrawn before commit. The note is never proof |
| T-3 | Self-check optional; the pre-commit duty is lost (major) | both: L-3 | accept | As L-3 |
| L-4 | Independence is only "other than the editor"; the "reviewer's wording is a proposal" rule is lost (major) | L only | accept | The verifier is other than the editor and other than the author of any adopted wording. Add an "origin of wording" field. Carry X-2's sentence into §6.5 |
| L-5 | Verdict and label changes do not belong under fidelity verification (minor) | both: T-6 (verdicts) | accept in part: verdicts out; labels stay | Control 2 covers attribution, wording, scope, qualifier and label. Verdict regrades stay with the verdict-status rule and the review |
| T-6 | A verdict is validity, not fidelity (minor) | both: L-5 | accept | As L-5 |
| T-4 | The binding rule has no measure once X-2 ends (major) | partly: L-1 also asks for a measure | accept | A standing §10 measure: settlement-edit defects found at each consolidation in text that control 2 judged *faithful*, as counts |
| T-5 | No partial-fit verdict; R3 sites can pass unread (minor) | T only | accept [V]: C2.6 | Add a *faithful in part* verdict, counted as a finding. An R3 line disposed "unaffected" must have been read |
| T-7 | The verifier may lack access to the cited lines (minor) | T only | accept | The brief puts every cited source or home line of the edits on the verifier's copy list |
| T-24 | Change history gets two homes (SETTLEMENT and the change log) (minor) | T only | accept | Control 1 records the pointer, reason, lines read and origin; the change log holds before and after |
| L-25 | Read-before-citing raised to a rule without tracing it (minor) | L only | accept | Trace it in N-18 as raised to a rule under RQ-01 |
| L-6 | Mark scope; inline [open] marks; "(v1.6)" text not stated in force; the missing token (major) | both: T-25 (minor; opposite direction on scope) | accept in part (see §2) | As §2. State that marked text is in force once v1.6 is. Restore the "[proposed]" token, which is also missing in v1.5. Record the change in H-04 |
| T-25 | Marks should cover nested items; the missing token (minor) | both: L-6 | accept in part | As §2 |
| L-7 | RQ-09 boundary rules missing; statistic and blinding unnamed; "one coder" escape; X-3 restart (major) | both: T-12 | accept | Write the boundary rules before approval, for every coded field a figure uses (aspects, location, consequence, class, severity). Use raw agreement with counts, plus a chance-corrected value where categories allow. The second coder is blind to the first. Code all items or a random sample. Decide single or multiple coding. State that X-3's count restarts. "One coder" allowed only with the figure marked unreliable. **D4** |
| T-12 | RQ-09 incomplete; it names the wrong codes (low agreement was aspects 19/40 and consequence 31/40, not class 38/40) (major) | both: L-7 | accept [V]: register RQ-09 row | As L-7 |
| T-13 | Severity's definition lives in REVIEWER-INSTRUCTIONS (minor) | T only | accept | Severity's boundary rules go into `REVIEWER-INSTRUCTIONS.md` at synchronisation |
| L-8 | X-4 and X-5 add categories that overlap existing codes, without boundary rules (major) | partly: T-17 (X-5 against X-3 coding) | accept | Define the X-4 and X-5 categories as views of the §10 and X-3 codes, or give each a boundary rule in the codes' one home |
| L-28 | Binding text depends on X-3, which may have ended (minor) | partly: T's view of open issue §1.3 | accept | Move the X-3 taxonomy into §10 as the codes' standing home, measurement only. **D5** (X-3's status at approval, not at activation) |
| L-9 | X-4: measures, not criteria; "material" undefined; no baseline; approval-line content unspecified (major) | both: T-16 | accept | Define "material" (changes a claim, scope, qualifier, relationship or home) and who judges it. Add incremental yield: confirmed omissions that no other review of the span raised. State the decision question in advance. State what an approval line must contain (sample size, selection fixed before reading, runs). Blind the comparison to which reconstruction came from whom where feasible |
| T-16 | X-4 cannot tell whether it adds anything; no decision rule; comparison not blind (major) | both: L-9 | accept | As L-9 |
| L-10 | X-5 selects by the Professor's own marks; B-01 is a propagation failure that X-5 excludes (major) | both: T-17 | accept [V]: N6-18 cites B-01 | Widen X-5 to a sample of *same* marks, the reconstruction items with no claim, and the span's missed-home findings. Either drop B-01 from its evidence or add a propagation criterion, related to §2 step 8 and R3 |
| T-17 | Same as L-10, plus double coding against X-3 and §10 (major) | both: L-10 | accept | As L-10, and L-8 for coding |
| L-11 | The integration reviewer is overloaded (RQ-02, agenda, X-4, X-5) (major) | partly: T-22 | accept | X-4 and X-5 go to separately commissioned reviewers. The agenda listing is bounded to the span. Integration time is recorded per duty (from existing time records; no new form) |
| T-22 | A research task (theory-originated questions) is given to a reviewer (minor) | partly: L-11 | accept | The integration lists the open candidates and gaps found in review; the Professor identifies theory-originated questions |
| L-12 | RQ-02 filter "theory content" repeats P4's path (major) | both: T-20 (minor) | accept | Every MISSING or DISTORTED row gets a recorded disposition; "no theory content" is itself one, with its reason |
| T-20 | Same (minor) | both: L-12 | accept | As L-12 |
| L-13 | The urgent route conflicts with the §12b chain's "critical findings" trigger; a pause without stop-and-report; the matrix calls unchanged rows modified (major) | both: T-8 | accept | Put the extended trigger in §12b. A chain started without a critical finding needs the Principal's ruling through stop (b), with an immediate report. Mark the rows "extended by adjacent text" |
| T-8 | Same; this lowers the threshold for halting coverage (major) | both: L-13 | accept | As L-13 |
| L-14 | [P5] broken without a recorded decision (major) | both: T-18 | accept | **D2:** a §13 interpretation or exception to [P5], decided by the Principal. Declare a break in each findings series at activation. Tag each finding with the duty or check that found it. Fix baselines from S0597–S0621 and S0622–S0647. Start X-4 and X-5 no earlier than the second v1.6 span, at different consolidations |
| T-18 | Simultaneous activation changes the detection instrument; X-1 confounded (major) | both: L-14 | accept | As L-14 |
| L-15 | The matrix lacks the overlaps column the header names; no overlap is named for any new rule (major) | L only | accept [V] | Restore the overlaps column with each shared subject's owner (control 2 vs §2 step 9; RQ-10 vs Part B; X-5 vs the §6.4 checklist; X-4 vs the blind inventory; agenda vs carry list and TODO; urgent route vs the chain) |
| L-16 | N-30 is marked carried, but its anchor is gone (minor) | L only | accept [V] | Mark N-30 modified under RQ-10. Add a check: every v1.5 anchor is present unless its row is declared modified |
| L-17 | The Part A "until accepted" clause has no consequence and no test (minor) | both: T-15 | accept | Acceptance is a §13 amendment. Part B stays authoritative whatever happens. The acceptance test reports recall and precision on planted drops by chapter form and restatement site; acceptance changes only the tool's use |
| T-15 | Same; recall, not false alarms, is what matters (minor) | both: L-17 | accept | As L-17 |
| T-14 | "Targeted human review is authoritative": Part B is done by AI reviewers (major) | T only | accept: the word is the Principal's own, from refinement RQ-10 | **D3:** the Principal says whether "human" means a person or judgement independent of the tool. In the meantime the GE proposes "reviewer judgement, independent of the tool, is authoritative; its own miss rate is not measured" |
| L-18 | "Never reviews its own work" overreaches; governance verification is not separated (minor) | both: T-10, T-11 | accept | "The Professor's own checks, challenges and settlements never count as independent review (§6, §12) or as governance verification." Name the GE's verification duties (G1–G8, copy builds, plant scoring) as separate |
| T-10 | RQ-07 is still not operationalised; governance verification is missing (major) | partly: L-18 | accept | As L-18, plus observable consequences: a specialist-perspective result goes to the brief as the Professor's claim with its method record; words such as "verified" or "proved" by a perspective are not used; the Professor's records and checks are inputs to verification, never verification |
| T-11 | "Never reviews its own work" is overstated (minor) | both: L-18 | accept | As L-18 |
| L-19 | The ten responsibilities have not been recovered; the Principal supplies them or waives them (minor, a limitation) | both: T mandate 8 (material before approval, not blocking review) | accept; the GE did not infer them | **D6:** the Principal supplies the text, or records that §14 stands without it |
| L-20 | Linked implementation evidence has no label; circularity risk (minor) | both: T-9 (major) | accept | Linked evidence shows feasibility only, never a corpus claim or the theory's truth. Its dependence on the book is stated, and it counts as no independent line. Or a label of its own, set by the Principal |
| T-9 | Same (major) | both: L-20 | accept | As L-20 |
| L-21 | Development candidates are recorded in three places; "no other record" is untrue; theory-originated questions unbounded (minor) | partly: T-21 | accept | The agenda cites TODO entries by ID and restates nothing. The Principal's priorities are recorded in the decision record and cited from BOOK-OUTLINE. Questions bounded to the span |
| T-21 | Development examination: "proportionate" dropped; where developed content goes is unstated (minor) | partly: L-21 | accept | Add "proportionate, short". Developed content goes in the claims or a candidate, never in the reconstruction, and never changes a settled home outside step 3's routes |
| L-22 | "In that order" may restrict §12b's own triggers (minor) | L only | accept | State that §12b's readiness triggers stand; the agenda orders the questions the Principal prioritised |
| T-23 | "Expert-led understanding" is undefined (minor) | T only | accept | Point to §2 steps 1a and 2 as what it means |
| L-23 | "The review design of §12 continues unchanged" is untrue (minor) | L only | accept [V] | "Paired blind readers continue unchanged" |
| L-24 | Stale lines become false in an approved text; correct them before approval (minor) | both: T-19 (the L282 line) | accept: the GE's §3.5 timing was wrong | Correct L9, L282 ("in this rulebook"), L298, L310, L315–316 and L318 in the correction round |
| T-19 | "None starts by inclusion in v1.5" has normative effect (minor) | both: L-24 | accept | As L-24 |
| T-26 | Evidence labels state more than the sources (X-2 interim; RQ-09 premise [I]; D-14's 6) (minor) | partly: L-13 (rows marked modified) | accept | Carry each source's own qualifiers into the evidence column. Mark the verbatim-text rows "extended by adjacent text" |
| L-26 | The matrix names `00-access/` files in a folder the Professor reads (recommendation) | L only | dispute in part: naming a path discloses no content, and v1.5 §7 lets the GE name files | Accept the D-T2 point: the D-T2 check at a test consolidation covers the matrix. No change to the citations |
| T-27 | "Knowledge developed" is reported only by the Professor (recommendation) | T only | accept in part: one line, no form | At a consolidation, the integration report states in one line whether the developments reported were confirmed, contested or unreviewed |
| L-27 | The checks are lexical (recommendation) | both: T-28 | accept | Add the anchor check (L-16), a positional check of kept lines, content probes for deferred requirements, and a check that every coding term has a boundary rule |
| T-28 | Same (recommendation) | both: L-27 | accept | As L-27 |

## 4. Decisions for the Principal (copy-ready questions in the GE's report to the Principal)

- **D1. Who verifies consolidation (and theory-turn, milestone, stage-2) settlement edits, and when.** The GE proposes: before the settlement commits, by a reviewer other than the editor and other than the author of adopted wording.
- **D2. [P5].** Whether v1.6 enters with a recorded exception to "one change at a time", with the attribution measures of L-14 and T-18. Alternatively, phase the changes.
- **D3. "Human review".** A person, or judgement independent of the tool (T-14).
- **D4. RQ-09.** The boundary rules are written before approval (both reviewers); this needs the coding data in `00-access/consolidations/S0597-S0621/GE-AUDIT-FINDINGS-ANALYSIS.md`.
- **D5. X-3's status,** decided at approval, not at activation, because binding text uses its taxonomy.
- **D6. The ten responsibilities:** supplied, or waived on the record.
- **D7. The lane reviewer's definition forbids `00-access/`** even when a commission names files there. Whether to amend the definition, or always name evidence by ID instead, is the Principal's decision. Nothing has been changed.

## 5. What follows (not started)

The correction round needs the Principal's authorisation. It would apply the accepted proposals with checks written first, record D1–D7 as decided, re-run the review on the corrected text if the Principal wants it, and produce the final decision package with copy-ready approval text. **v1.5 remains the rulebook in force; the Professor continues under v1.5.**
