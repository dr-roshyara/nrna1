RULEBOOK v1.6 VERIFICATION 4

## 1. Disclosure: starting context and access

**What my session started with:**
- my agent definition (`kos-lane-reviewer`);
- the user's global `CLAUDE.md` and the two project `CLAUDE.md` files (the PublicDigit process);
- a git-status snapshot from the harness. It lists recent commit subjects, for example "8f346e6e5 … v1.6 verification-4 check (Q1-Q8) and commission".
- the GE's task message.

I used none of these as evidence.

**Access:**
- I opened only files on the copy list. I read the decision record only within L2694–L2836 (offset 2694, limit 143).
- I opened no `00-access/` file, no book or corpus text, and no review report of any consolidation.
- I ran no glob, no recursive search, no folder listing and no git-history command.
- I edited nothing and wrote nothing to the repository or to scratch. Nothing went to any outside service.
- `RULEBOOK-v1.5.md` was read only through `diff` and `sha256sum`.

**State verified.**
- HEAD is `8f346e6e5`.
- `git status --short` shows no uncommitted change in any copy-list file.
- I verified the files as they stand.

**Indirect git use, disclosed.**
- P17 (round 4), and N19 and N20 (round 3), call `git diff` or `git show` internally. I saw only their PASS or FAIL lines.
- I also ran the earlier check scripts named in VERIFICATION-3 §6, as the commission allows. I looked only at their pass/fail summary.
- I did not open the scripts that hold U9 and C2 (not on my list).

**Independence.** I run on Opus, in one model family (Claude) with the GE, the Professor and every earlier reviewer. My independence is in process only ([P3]). I did not author the corrections and I did not review the scope whose findings drive them.

## 2. Mandate items 1–7

### Item 1: has the decision been implemented?

| Decision item | Verdict | Reasons |
|---|---|---|
| D1 §2.1, four owners | implemented; three owners confirmed, one confirmed in part | See item 3 |
| D1 §2.2, revised-reason failure path | implemented for the revised reason | §6.5 control 2 L194. A residual in the edit branch: V4-2 |
| D1 §2.3, detection order and duty recording where A7 does not apply | implemented in part | The unavailable rule is in L231. The order misplaces detectors that act at several points: V4-1 |
| D1 §2.4, §10 operational definitions | mostly implemented | First-detector agreement is now per value ("aspects, detected by and first detector … per value"; several-code field). The per-window class has a source (§6.5 L197). Reconciliation residue: V4-4. **Interpretation for the Principal:** the decision speaks of "reviewer classification obligations", but the class duty went to the Professor, not to reviewers. VERIFICATION-3 offered that option; the decision did not choose it explicitly |
| D1 §2.5, reconstruction-miss locus | implemented in part | The unpaired locus is removed and "missing from both" is defined. Two codes still have no locus: V4-3 |
| D1 §2.6, open issues | implemented, with a wording residue | Counts 156 and 12 [V, my TSV count: carried 156, extended 12, 207 rows]. X-2 ended. §10 stated untested. Residue: V4-8 |
| D1 §2.7, reconciliation | implemented in part | The commissioner, the visibility rule and the first coder's codes are stated. The headline **agreement** figure is not named, and the first coder's reasons have no source: V4-4 |
| D1 §2, N3/N6/N8/N12 strengthened | done, with limits | See item 5 |
| D1 §3, S0651 test constraints | recorded | Open issues §7: detected by, Part B and first detector untestable on the S0651 set; S and O only with change-log records the Principal grants by name; the frozen baseline. The test commission does not exist yet, so the "explicitly reported" duty is recorded, not yet carried out |
| D1 §4.1, checks first | reported, not shown | `6e5dc6289`, 14 of 18 RED. I cannot verify this without git history |
| D1 §4.2–4.7 | done so far | Strength labels exist. One fresh verifier (this report). The GE closes nothing ("corrected, pending verification") |
| D1 §6, boundaries | respected [V] | - v1.5: only the 18 declared lines removed.<br>- `REVIEWER-INSTRUCTIONS.md` sha256 `a071f65b…`, the same value VERIFICATION-3 reported.<br>- The amendments file is byte-identical to the baseline amendments: sha256 `ff1e3d6f…` equals the baseline amendments hash in the P2 script.<br>- X-4 and X-5 do not appear in the baseline-to-draft diff.<br>- No claim that workload is measured or that §10 is validated |
| Addition (a) | implemented, with a labelling inconsistency | The script prints P5 as "[exact]"; the matrix gives the order claims "consistent". P14's label overstates (V4-6) |
| Addition (b) | reported | No record granted yet |
| Addition (c) | true for this round | No S0651–S0684 review report is on my copy list |
| Clarification 1, baseline as files | **confirmed** | - The baseline draft's sha256 `0fefdbe9…` matches P2's constant.<br>- `diff baseline draft` shows exactly the round-4 hunks (L185, the new L187, L194, the new L197, L223, L226, L231) and nothing else.<br>- The baseline holds the third-round text VERIFICATION-3 quoted: L185 "(corrected …)" without an RQ mark; L229 the five-stage order; L224 the four loci.<br>- **This round did not alter the baseline.**<br>- Identity with commit `2e5189244` as such: not shown (no git history) |
| Clarifications 2–6 | respected | §5 and §2's last sentence treated as obsolete. A6 as in the baseline. [consistent] labelling used. Synchronisation drafts are not in this round's scope |

### Item 2: each finding

| Finding | Verdict | Reasons | Does the named check test the exact claim? Is the strength right? |
|---|---|---|---|
| NEW-4 | **resolved in part** | Four owners corrected [V: matrix rows W7, X-1, N-47, N6-07, N6-09, N6-13, N6-21; no other "owner: the GE" item except §12 test custody]. Of the four, X-1 measures is confirmed only in part (item 3) | P3 + P15, **consistent: right**. P3 is weaker than its label (V4-6) |
| V3-6 | **resolved in part** | As NEW-4 | as NEW-4 |
| NEW-6 | **resolved in part** | The revised-reason route is closed. The revised-to-edit branch can still end in "withdrawn" (V4-2) | P4, exact **for the text**. It cannot see V4-2 |
| V3-7 | **resolved** | Supported / not supported by the second verifier; to the Principal; never withdrawn; no further reason (L194) | P4 exact: right |
| NEW-7 | **resolved in part** | Every value is placed and the unavailable rule is added. The order is right for stages 1–5, wrong for detectors that act at several points (V4-1) | P5 + P6, consistent: right. P5 tests presence by substring, not placement |
| V3-1 | **resolved in part** | All points of V3-1's recommendation are adopted, including the several-code field and per-value agreement. Residue in V4-1 | P5 consistent: right |
| NEW-13 | **resolved** | The §6.5 duty (Professor, `SETTLEMENT.md`, §10 class codes); §10 uses it; "unavailable" otherwise | P8 exact: right. P14 is weaker than its label (V4-6) |
| V3-3 | **resolved** | As NEW-13 | as NEW-13 |
| V3-2 | **resolved** (as reported) | The unpaired locus is removed; "missing from both" is defined; an item in the claims only is coded class other, location reconstruction or coverage. The wider locus gap is V4-3 | P7 exact for the text; it cannot see V4-3 |
| V3-4 | **resolved** | L185 carries (v1.6: RQ-07); L187 says the two marked items enter the instructions only at synchronisation; A7 lists both | P11 exact: right |
| V3-5 | **resolved**, minor residue (V4-8) | The counts, X-1 to X-3 decided, and §10 untested are all in place | P12 exact for these phrases. It does not test the "v1.5 working practice until any … transition" clause |
| V3-8 | **resolved in part** | See V4-4 | P9 tests the presence of four phrases. It cannot test that the "headline figure" is an agreement figure, or that reasons exist |
| V3-9 | **resolved** as a record | Open issues §7 | P13, P6, P2, exact: right |

### Item 3: the [consistent] claims

**Owners**, checked against §7, §10, §12 and §13 and the evidence record:

| Owner claim | Verdict | Reasons |
|---|---|---|
| §7 access: the Principal granting; the GE naming the granted files in commissions | **confirmed** | §7 L205: "read only with the Principal's grant", and A4: every commission names the full path. Note: the `00-access/` clause (L209) lets the GE also name files of its own accord. That clause is not this row's (W7: outside-lane evidence) |
| Status evidence record: the GE keeping it; the statuses the Principal's | **confirmed** | Evidence record L6: prepared by the GE, "decides nothing"; §6 "The Principal decided"; §13 L300 |
| Development agenda: the Professor identifying; the integration review listing; the Principal setting priorities | **confirmed** | §12 L251. Slight understatement: §12 also gives the **synthesis** of the agenda in `BOOK-OUTLINE.md` to the Professor |
| X-1 measures: the Professor and the reviewer, time; the coders, findings; the GE, tokens; continuation the Principal | **confirmed in part** | Time [V L218], tokens [V L221] and continuation [V L302] are right. "The coders, findings" holds only for consolidation figures. Window findings by class are now the Professor's own provisional coding (§6.5 L197, this round), and window severity is the raising reviewer's (L223). The verifier's time is a further category (L222). P3 anchors only the time words to rule text (V4-7) |

**The six-stage process order** (§6.5, §12, §12b, §13):

| Stage | Verdict | Reasons |
|---|---|---|
| (2) window settlement verifier | **confirmed** | §6.5 positions by type |
| (3) consolidation reading stage, with Part B of each reader | **confirmed** | §12 L247: "Part B by every reviewer" |
| (3) planted-gap test, X-4, X-5 | **confirmed as not contradicted, but stipulated** | §13 does not fix X-4's or X-5's timing relative to the integration review. The order now defines it |
| (4) integration review | **confirmed** | §12 L244 |
| (5) consolidation stage-2 verifiers | **confirmed** | §6.5 L194 |
| (1) the Professor's own check | **rejected in part** | Stage 1 is right only at the window. §2 step 8 runs it "before every review and every settlement", the consolidation's included |
| (6) spot-check and other | **rejected** | A spot-check or an "other" detector can report at any time, yet is ranked after the integration review. "By the date of their report" conflicts with "Detectors of one stage have no order between them" |
| Theory-turn and milestone settlement verifiers | **unplaced** | §6.5 positions; no stage covers them (V4-1) |

### Item 4: do the corrected controls work as written?

- **Revised-reason path.** A reader can apply it. One gap: a disposition revised **to an edit** that the second verifier does not find faithful falls under the general edit rule "withdrawn … or put to the Principal". Withdrawal leaves the finding with no supported disposition, which conflicts with "a disposition is never withdrawn" (V4-2).
- **First detector and the unavailable rule.**
  - The unavailable rule can be applied: no duty recorded means detected by, Part B and first detector are uncoded and reported unavailable.
  - Unstated: the case where one independent detector records its duty and another does not.
  - The order cannot be applied unambiguously for the Professor's own check, spot-checks, "other" and theory-turn verifiers (V4-1).
- **Per-window class duty and its use.** It can be applied.
  - Minor ambiguity: "at the settlement" sits in the list for every settlement, while §10 says "at the window settlement".
  - [I] The Professor codes defects in its own draft. These figures are provisional and single-coder, and the consolidation's codes replace them. Keep this a stated limitation, especially where X-1's window figures feed the Principal's continuation decision.
- **Reconstruction-miss locus.** It can be applied for absence, but:
  - *argument fragmented* (parts present but split) and *home misapplied or source narrowed* (present but forced or narrowed) fit none of the three loci;
  - "stated wrongly" is limited only by a parenthesis;
  - the label "missing from the reconstruction" means "missing from both", which invites misreading (V4-3).
- **Reconciliation.**
  - The commissioner (the GE) is clear.
  - What each coder sees ("its own disagreements only, the other coder's code and that coder's recorded reason") is clear.
  - The first coder's codes stand where it is the integration review.
  - Not applicable as written:
    - no rule makes the integration review record a reason per code, and its coding "is not reopened", so "that coder's recorded reason" and "the two coders' reasons for each disagreement are recorded" may have no source;
    - the "headline figure" is a measure figure on reconciled items, not the headline **agreement** figure Decision 1 §2.7 asks for;
    - who computes agreement and compiles the reconciled codes is unstated;
    - reconciliation is one-sided: only the second coder may move, so reconciled codes lean toward the first coder's (V4-4).

### Item 5: the strengthened checks

| Check | More than the round-3 check? | What it still cannot show |
|---|---|---|
| P3 (for N3) | **Yes.** N3 tested only the substring "owner". P3 adds an authority table for the four owners and rule-line words | - The role test passes an item if **any** role string appears in it, not if every named owner is a role.<br>- The authority anchors cover only part of each owner: X-1 time only; the status record has no rule line.<br>- Owners outside the four are not tested.<br>- The table's rightness is not tested (my item 3) |
| P5 (for N6) | **Yes.** It requires all 13 values in the order and the several-code field | - Placement correctness (V4-1).<br>- "Exactly once" (it counts at least once, by substring: "other" or "settlement verifier" would match anywhere).<br>- Printed "[exact]" while the matrix says consistent |
| P6 (for N6) | **Yes.** The unavailable rule is present | Whether the rule is applied |
| P8 (for N12) | **Yes.** A §6.5 duty line with an owner and a record; §10 uses it; the old phrase is gone; fallback "unavailable" | Whether the owner is appropriate; independence of the coder |
| P10 (for N8) | **Yes.** All 72 italic marks are matched against a pattern | - The pattern admits forms the header L8 does not define: "(added …)", "(v1.6: RQ-07, RQ-10)", free suffixes after "RQ-nn;" or "corrected <t>;".<br>- It ignores the 8 non-italic "(decided …)" marks (L166, L182, L244, L298, L303, L305, L306, L374).<br>- "Defined form" means the script's pattern, not the header |

Also: P14 passes on its second disjunct ("the Professor codes" anywhere in the draft). Nothing is in fact "named for synchronisation", as its label says. P16 accepts the nonexistent IDs P19 and P20. P17 relies on git internally (output only).

### Item 6: earlier safeguards

- **v1.5 verbatim except the declared lines [V].** `diff` shows 18 removed v1.5 lines (1, 5, 6, 8, 9, 10, 122, 160, 183, 268, 272, 288, 293, 294, 296, 300, 304, 306). They equal exactly the matrix's declared `v15_lines` set. The rest are insertions only, including the two new lines L187 and L197.
- **Critical grade and F1–F4 unchanged [V].**
  - The §6.5 F4 line is unchanged (not in the diff).
  - `REVIEWER-INSTRUCTIONS.md` sha256 `a071f65b…` is unchanged; P17 and N19 also report it unchanged against 94daf9c60 (git, output only).
- **X-4 and X-5 untouched [V].** Not in the baseline-to-draft diff. P17 reports them unchanged against 2e5189244.
- **NEW-1, NEW-2, NEW-14** are still waiting, as recorded in open issues §6 and §7.
- **A6 unchanged and untested [V].** The amendments file hash equals the baseline amendments hash.
- **Earlier reports unchanged.** VERIFICATION-3 sha256 `1b6fc006…` matches the value recorded in the submission [V]. VERIFICATION-2 is checked by P17's sha check (output only).
- **Superseded checks.** N5, N6 and N14 now read the frozen baseline for the third-round text, with a stated reason in the script [V]. They still test what they claimed; the live text is tested by P4, P5 and P7. U9 and C2: their scripts are not on my list, so they are **reported, not shown**.
- **All named earlier scripts exit 0 with no FAIL line [V].** These are the round 3 and round 4 scripts and the ten scripts named in VERIFICATION-3.

### Item 7: defects introduced by this round

V4-1 to V4-8 below. V4-2, V4-5, V4-6 and V4-7 arise in this round's text or checks. V4-1, V4-3 and V4-4 are residues inside its corrections. V4-8 is in its record update.

## 3. New defects

| ID | Location | Finding | Severity | Evidence | Recommended correction |
|---|---|---|---|---|---|
| V4-1 | Draft §10 *detected by*, L231 | The stages are by detector type, but some detectors act at several points or at any time:<br>- the Professor's own check also runs before every settlement (§2 step 8), yet is stage 1 only;<br>- a spot-check or "other" reported during a window ranks after the integration review;<br>- theory-turn (and milestone) settlement verifiers have no stage;<br>- stage 6's "by the date of their report" conflicts with "Detectors of one stage have no order between them" | normal | L231 against §2 step 8 (L121), §6.5 positions (L194), §12b | Place a detector at the stage current at the date of its report (or state the order by report date for stage 6 and the own check). Give the theory-turn and milestone verifiers a stage. Remove the conflict |
| V4-2 | Draft §6.5 control 2, L194 | A not-supported disposition revised **to an edit**, which the second verifier does not find faithful, may be "withdrawn from the settlement" under the general edit rule. That leaves the finding without a supported disposition, against "a disposition is never withdrawn" | normal | L194, both sentences | State that in this branch the matter goes to the Principal |
| V4-3 | Draft §10 reconstruction-miss class, L226 | "Each code also takes its locus", but *argument fragmented* and *home misapplied or source narrowed* (content present but split, forced or narrowed) fit none of the three loci, unless the parenthesis "(for mechanism misread and content misstated)" is read as non-exclusive. The locus label "missing from the reconstruction" denotes "missing from both" | normal | L226; Decision 1 §2.5 ("its relationship to the standing measurement codes") | Add a locus "present but split or narrowed", or declare which codes take no locus. Rename the first locus "missing from both" |
| V4-4 | Draft §10 *Reconciliation*, L223 | - The first coder's per-code reasons have no source: the integration review need not record them and is "not reopened".<br>- The "headline figure" is a measure figure; Decision 1 §2.7's headline **agreement** figure (initial or reconciled) is not named.<br>- Who computes agreement and compiles the reconciled codes is unstated.<br>- One-sided reconciliation biases reconciled codes toward the first coder, and the text does not say so | normal | L223; Decision 1 §2.7 | - Require the first coder to record a reason per code, or have the second coder see codes only.<br>- Name the headline agreement figure as initial (pre-reconciliation) agreement.<br>- Name who computes and compiles (the GE).<br>- State the asymmetry as a limitation |
| V4-5 | Draft header Status (L5); §14 table; matrix H-02, H-06, N6-12, N6-13 | - The header still ends at the third round and names correction reports 1–3 only.<br>- §14 lacks `RULEBOOK-v1.6-CORRECTION-REPORT-4.md`, `-CORRECTION-4-CLOSURE-MATRIX.md`, the S0651 baseline files and `-THIRD-ROUND-SUBMISSION-1.md`. This is the defect type of NEW-5 and NEW-8.<br>- The new §6.4 and §6.5 lines are traced only in rows located at §14 and §10.<br>- No P-check tests any of this | normal | L5, L311–L371; TSV `v16_location` | Name the fourth round in the header. Add the records to §14. Point the rows to §6.4 and §6.5 |
| V4-6 | `checks/check_rulebook_v16_correction4.py` | - P14's label claims something the check does not test (it passes on "the Professor codes" anywhere).<br>- P3's role test is "any role string present".<br>- P10's pattern admits undefined forms and skips non-italic marks.<br>- P16 admits P19 and P20.<br>- P5 is printed "[exact]" for a claim the matrix rates consistent | normal | Script L84–85, L141–145, L164–165, L175 | Relabel P14 or test the real claim. Test every owner role. Tie P10's pattern to the header's forms and include non-italic marks. Restrict P16 to existing IDs |
| V4-7 | Matrix rows X-1, N6-13, N6-21, "X-1 measures (owners …)" | "The coders, findings" omits the Professor, whose per-window class coding this round introduced (§6.5 L197), and the raising reviewer's window severity | normal | L197, L218, L223 | Add "window figures: the Professor (class, provisional), the raising reviewer (severity)" |
| V4-8 | `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` §1 items 2 and 4; Status | - Item 2: "the fourth round's revisions are tested on a later consolidation" states an undecided test as fact ([P1]).<br>- Item 4: "its column continues as working practice" omits Decision 1 §2.6's "v1.5 … until any separately authorised v1.6 transition".<br>- Status still reads "For the follow-up review" | normal | OI L5, L12, L14 | "Untested; any later test needs a decision". Restore the clause. Update the Status |

**Critical:** none. **High:** none.

## 4. For the Principal: what remains open, unverified or only partly resolved

1. **Resolved in part:**
   - NEW-4 and V3-6: X-1 measures, see V4-7;
   - NEW-6: V4-2;
   - NEW-7 and V3-1: V4-1;
   - V3-8: V4-4.

   Under Decision 1 §4 these come to you. There is no second verifier.
2. **[consistent] claims:**
   - Confirmed: §7 access, the status record, the development agenda, and order stages 2–5.
   - Confirmed in part: X-1 measures; the Professor's own check at stage 1.
   - Rejected: stage 6's placement and the "by date" wording.
   - Stipulated rather than derived: X-4, X-5 and planted-gap at stage 3.
   - Unplaced: theory-turn and milestone settlement verifiers.
3. **Unaddressed residues from VERIFICATION-3 item 3** (raised there as points, not numbered findings; arguably the "associated defects" of Decision 1 §2; untouched and unmentioned in correction report 4):
   - "the consolidation that finds the defect" when a window review finds it (L222);
   - S and O figures are always single-coder unless the second coder's commission supplies the change logs (L229);
   - the counter-evidence search is limited to "the same sources" (NEW-12 residual).
4. **Your interpretation needed:** the class duty was given to the Professor, where Decision 1 §2.4 says "reviewer classification obligations".
5. **The S0651 test commission** must still carry the untestable declarations (Decision 1 §3). They exist only in the open-issues record and not in the frozen baseline the coders will read.
6. **Unchanged and still waiting:** A6 proposed and untested; NEW-1, NEW-2 and NEW-14 wait for the X-4 and X-5 approval lines; the accepted limitations stay limits.
7. **Reported, not shown by me:** checks written first (`6e5dc6289`, 14 RED); the git-based parts of P17, N19 and N20; U9 and C2.

## 5. Limitations of this verification

- Process independence only, in one model family ([P3]).
- I judged rule text; I coded no finding set. Whether the controls work in use is untested.
- Baseline identity with commit `2e5189244` is shown only indirectly (the hash equals the script constant, and the diff matches the declared round-4 edits). Git history was not used.
- The 156 carried matrix rows were not re-verified. Owners outside the four corrected ones were not re-checked beyond VERIFICATION-3's reading.
- Not opened: the decision record outside L2694–L2836; the baseline amendments file (compared by hash only); the scripts holding U9 and C2; the requirements register; the coding validation; `00-access/`; book and corpus text.
- The checks are lexical; a PASS shows that text is present.

## 6. Files opened, and commands and searches run

**Read tool** (all under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/`):
- `RULEBOOK-v1.6-VERIFICATION-4-COMMISSION.md`
- `PRINCIPAL-DECISION-RECORD-RULES-20261018.md` (offset 2694, limit 143: L2694–L2836)
- `RULEBOOK-v1.6-CORRECTION-REPORT-4.md`
- `RULEBOOK-v1.6-CORRECTION-4-CLOSURE-MATRIX.md`
- `checks/check_rulebook_v16_correction4.py`
- `RULEBOOK-v1.6-DRAFT.md` (L1–223, then L224–377)
- `RULEBOOK-v1.6-VERIFICATION-3.md`
- `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md`
- `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`
- `RULEBOOK-v1.6-THIRD-ROUND-SUBMISSION-1.md`
- `RULEBOOK-v1.6-CORRECTION-3-CLOSURE-MATRIX.md`
- `RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md`
- `checks/check_rulebook_v16_correction3.py`
- `REVIEWER-INSTRUCTIONS.md`

**Read through Bash only:**
- `RULEBOOK-v1.5.md` and `RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md` (`diff`, `sha256sum`)
- `RULEBOOK-v1.6-TRACEABILITY.tsv` (`head -1`, Python, `grep`)

**Commands** (all from the methodology folder):
1. `wc -l` on the 15 copy-list files.
2. `python3 checks/check_rulebook_v16_correction4.py` (18/18 PASS, exit 0).
3. `python3 checks/check_rulebook_v16_correction3.py` (21/21 PASS, exit 0).
4. `git rev-parse --short HEAD`; `git status --short --` on the copy-list files (clean).
5. `sha256sum` of the baseline draft, VERIFICATION-3, `REVIEWER-INSTRUCTIONS.md`, v1.5 and the draft.
6. `diff RULEBOOK-v1.5.md RULEBOOK-v1.6-DRAFT.md | grep -c '^<'` (18) and its hunk headers.
7. `diff` baseline against draft: hunk headers, then the full diff (`fold`).
8. Python over the TSV: kind counts; rows with "corrected 4:" (change, overlaps, provenance); the declared `v15_lines` set.
9. `sha256sum` of the amendments file. Python tally of italic status marks by form, and of non-italic "(decided|corrected|added …)" marks in the draft.
10. Python over the TSV: header rows and rows located at §6.4 or §6.5. `grep -n -c "23:07:18Z"` on the draft. `grep -n` for "CORRECTION-REPORT-4", "CORRECTION-4-CLOSURE", "TEST-BASELINE" and "THIRD-ROUND-SUBMISSION" over the draft and open issues.
11. Python: `v16_location` of ten rows; `grep -n "23:07:18Z"` on the draft.
12. `grep -n -o` over the TSV for "(owner(s): the GE …)", the corrected owner items, and the count of "X-1 measures" (3).
13. Earlier scripts, each exit 0 with 0 FAIL lines: `check_rulebook_v16_correction2.py`, `check_rulebook_v16_correction.py`, `check_rulebook_v16_draft.py`, `check_v16_requirements.py`, `check_v16_decision_sheet.py`, `check_rulebook_v15.py`, `check_v16_approval_package.py`, `check_v16_coding_validation.py`, `check_v16_final_package.py`, `check_v16_verification2.py --report`.

No glob, recursive search, folder listing, `00-access/` access or direct git-history command was used.
