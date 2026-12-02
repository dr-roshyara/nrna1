# RULEBOOK-v1.6-VERIFICATION-3: independent verification of the third correction round

## 1. Disclosure: starting context and access

**What my session started with:**
- my agent definition (`kos-lane-reviewer`; its D7 bullet reads "open only a file explicitly named, by its full path, on the copy list of an authorised review commission");
- the user's global `CLAUDE.md` and the two project `CLAUDE.md` files (the PublicDigit process);
- a git-status snapshot from the harness, which lists recent commit subjects (including "a2966d863 … checks N1-N21 written first, 18 RED" and "2e5189244 … v1.6 third correction round");
- the GE's task message.

I used none of these as evidence.

**Access:**
- I opened only files on the copy list. I read the decision record only within L2196–L2585.
- I opened no `00-access/` file, no book or corpus text and no file outside the list.
- I ran no glob, no recursive search and no folder listing.
- Nothing was written to the repository or to scratch, and nothing was sent to any outside service.

**State verified (a limitation).**
- The commission names commit 2e5189244, but `git rev-parse --short HEAD` returns **e1de37007**.
- `git status --short` on every copy-list file shows no uncommitted change.
- I cannot check whether e1de37007 and 2e5189244 differ for these files without git history, which I may not use. **I verified the files as they stand at e1de37007.**

**Indirect git use, disclosed.** I ran the lane's check scripts as the commission permits. Checks N19 and N20 of `check_rulebook_v16_correction3.py` call `git diff`/`git show` against 94daf9c60 internally, and earlier scripts may do the same. I saw only their PASS/FAIL output and inspected no history myself.

**Independence.** I run on Opus, in one model family (Claude) with the GE, the Professor, the coders and every earlier reviewer. My independence is in process only ([P3]). I did not author the corrections and I am not the second verifier.

## 2. Mandate items 1–6

### Item 1: has the decision been implemented?

| Decision | Verdict | Evidence and reasons |
|---|---|---|
| §1 experiment status | **implemented in the draft; one stale record** | **In the draft [V]:** §13 L298, the X-1 note L301, X-2 L303 and X-3 L304 state X-1 running under v1.5 with continuation decided at approval, X-2 ended as an experiment (its column kept as v1.5 practice; S0651-onward entries not X-2 evidence), and X-3 ended. The evidence record §6 states the decided statuses.<br>**Stale [V]:** open issues §1 item 4 still gives "X-2 running in form … (not 'ended': the GE's disagreement)" as the proposal, and still lists the statuses as unresolved (V3-5) |
| §2 coding, option (b) | **implemented as rule text; test pending, stated** | NEW-3, NEW-7 and the gaps from validation §4 are corrected in §10 (details under item 3, with residues V3-1, V3-2 and V3-3). The test is stated as pending in correction report 3 §1, open issues §6 and the A6 *Basis* line [V]. **Nothing I read claims that the S0651 test ran.** The round-2 package (`FINAL-APPROVAL-PACKAGE.md`) is a superseded record; the updated package the addendum requires does not exist yet |
| §3 A6 | **implemented** | A6 stays proposed. Its basis line says "A6 has not been tested" and names the S0651 test as its first test. The critical grade and F1–F4 are not restated [V] |
| §4 the round | **implemented, in part** | **Done:**<br>- NEW-3 to NEW-13 and the A6 basis line are addressed (item 2).<br>- The closure matrix names a check for each claim and closes nothing ("corrected, pending verification").<br>- The owners are added (but see V3-6).<br>- The "not supported" route exists (with the gap V3-7).<br>- NEW-1, NEW-2 and NEW-14 are recorded as due at the approval lines (open issues §6); X-4 and X-5 still carry those defects, which is consistent with their being untouched.<br>**Reported, not shown:** that the checks were written first (commit a2966d863, 18 of 21 RED). I cannot verify this without git history |
| §5 interpretations | **recorded** | Decision record GE clarifications 1–7. §6.5 says "there is no third verifier" |
| §6 limitations | **implemented** | Open issues §6, first bullet: workload, B-01, Part A and one model family, "None is validation" |
| §7 and addendum §§1–3 | **implemented so far** | Correction report 3 says "not approval" and so on. Addendum §1 (first submission): the updated package is still to be written; it must say that the coding test is pending. Addendum §2: one verifier (this report), and the GE closes nothing [V] |

### Item 2: each finding

The "Check" column answers the commission's question: does the named check test the exact closure claim, or a weaker one? Every check is lexical. At best it tests that the text says the claim; whether the rule works is judged in item 3.

| Finding | Verdict | Reasons | Check |
|---|---|---|---|
| NEW-3 | **resolved** | §10 L221 now says:<br>- a remaining disagreement is *unresolved*;<br>- no one decides it;<br>- the item is counted apart;<br>- every figure using the field states how many items are unresolved and gives the figure under each coder's code;<br>- initial agreement, reconciliation and unresolved differences are reported separately.<br>This matches decision §2. A procedural residue is in V3-8 | **N2: exact** for the text. It does not test "no one decides", which I read |
| NEW-4 | **resolved in part** | **Done [V, my print of all 51 non-carried rows]:** every overlap item names a role.<br>**Not done:** several owners do not follow from the rules' role statements (V3-6). The claim "names its owner" holds; "names the right owner" does not, in four cases | **N3: weaker.** It tests only that the substring "owner" appears in each item, not that the role is the one the rule assigns |
| NEW-5 | **resolved** | Row X-1 is now `extended`, and its change column describes the note. Its provenance cites 21:33:47Z and 22:19:11Z. H-02 and H-04 cite both decisions, and H-04 traces the "(corrected …)" and `[experiment]` definitions [V]. Minor: the evidence column of H-02 and H-04 still cites only the first two decisions | **N4: adequate** for provenance. I checked the change text by hand |
| NEW-6 | **resolved in part** | The route is stated and matches decision §4: the disposition is revised and verified as an edit by the second verifier, or the dispute goes to the Principal; "it does not decide the finding". Not covered: the outcome when a revision **to a new reason** fails. "Withdrawn" cannot apply to a disposition (V3-7) | **N5: exact** for the text; it does not test the failure path |
| NEW-7 | **resolved in part** | **Done:**<br>- the first detector is defined by duty in process order;<br>- parallel readers are all marked first;<br>- "save order is never detection order";<br>- A7 carries the recording duty.<br>**Not done:**<br>- five detector values are missing from the order, and consolidation-stage verifiers and Part B are misplaced in it (V3-1);<br>- the recording duty is proposed A7, which does not bind the S0651 span (V3-9) | **N6: weaker.** It would pass with an incomplete order, as it does now |
| NEW-8 | **resolved** | §14 L324–L329 classify the amendments, the evidence record, correction reports 2 and 3, both closure matrices, the follow-up reviews and verifications, the coding validation and both packages. The header L5 names correction reports 2 and 3 [V] | **N7: exact** |
| NEW-9 | **resolved** | The X-1 note L301 carries "*(corrected 2026-12-02T21:33:47Z)*" and "(decided 2026-12-02T22:19:11Z)", both defined forms [V] | **N8: weaker.** It tests only that the old form is absent; I checked the new form by hand |
| NEW-10 | **resolved** | Rows X-2 and N6-03 now read "did not stop them, one inferential item". **No column of any TSV row contains "failed"** [V, my script]. Correction report L-1 and T-1 carry the erratum in place, and the reviewers' wording is kept [V] | **N9: exact** (it tests the change column; I checked every column) |
| NEW-11 | **resolved** | A §6.4 item "perspective claims" (L185) exists; §14 L372 cites it, and A7 L36 carries it. Residue in V3-4 | **N10: exact** |
| NEW-12 | **resolved** | Input (ii) now defines the context: the paragraph or block holding the cited lines, every passage of the same source that the edit restates, and each home claim whole. It also requires a recorded search for counter-evidence. That is the correction the finding asked for.<br>**Residual [I]:** the search covers "the same sources" only. A contradicting source or home that the editor did not cite is reached only through R3 and surfaced sites. The rule does not say explicitly that whole source files must be on the copy list, although the search needs them (§7: "a file a reviewer may not open, it may not search") | **N11: exact** for the text |
| NEW-13 | **resolved in part** | **Fifth count:** an owner and a method are assigned (the integration review, from the change records and logs, coded S) [V].<br>**Per-window figures:** declared provisional, but they "use the raising reviewer's class", and no rule, `REVIEWER-INSTRUCTIONS.md` or A7 requires the raising reviewer to code class (V3-3) | **N12: weaker.** It tests that words are present, not that the provisional code has a source |
| A6 basis | **resolved** | The line states "A6 has not been tested", that the round-2 validation is "no evidence for or against A6", and that its first test is the S0651 test | **N13: exact** |

### Item 3: do the corrected controls work as written?

**Reconciliation and unresolved codes (NEW-3).** Mostly yes. A reader can tell which code is reconciled, which items are unresolved and how to report them. Three things are left open (V3-8):
- who conducts the reconciliation;
- whether the coders see each other's reasons (the round-2 practice showed codes without reasons; the text says the reasons "are recorded");
- how the first coder, the integration review (one commissioned context), "changes its own code once" after a second coder who codes later.

Two further ambiguities:
- "Counted apart" next to "the figure under each coder's code" leaves it unclear what the headline figure is.
- The second coder's commissioner is still unnamed (residue of L2 N4).

**"Not supported" non-edit disposition (NEW-6).** Yes for a revision to an edit and for a referral. Not when a revision to a new reason fails, because the failure path for edits ("withdrawn") makes no sense for a disposition (V3-7).

**First detector (NEW-7).** Not fully (V3-1). The process order covers:
1. window step-2 review and Part B;
2. settlement verifier;
3. consolidation readers;
4. integration review;
5. spot-check.

It leaves five listed values unordered: planted-gap test, the Professor's own check, X-4, X-5 and other. It also misplaces two things:
- §6.5 places consolidation-settlement verifiers at the stage-2 Parts, after the integration review, yet the order puts "settlement verifier" before the consolidation's readers.
- Part B also runs at the consolidation (§12: "Part B by every reviewer"), but it is ordered only at window stage.

The first detector is also not listed among the one-code or several-code fields, so its agreement statistic is undefined.

**The verifier's inputs and counter-evidence search (NEW-12).** Applicable. The paragraph or block is a workable unit, and the recorded search makes the verifier's reading visible. The residual is under item 2.

**The fifth count and provisional per-window figures (NEW-13).** The fifth count is applicable. Two points:
- "The consolidation that finds the defect" is ambiguous when a window review finds it. My reading: the next consolidation's integration review.
- S and O figures come "only from coders who had the change logs", and the second coder works from finding texts. Unless the second coder's commission supplies the logs, the fifth count is always "single-coder, unreliable". The text does not say this.

The provisional per-window figures do not work as written (V3-3).

**§10 codes against the coders' gaps (validation §4):**

| Gap | Verdict |
|---|---|
| ".1" placed; status and header lines; references rows | closed [V L225] |
| Content misstated; "stated wrongly" locus | closed [V L224] |
| Item in the claims but missing from the reconstruction (I41) | **in part.** A locus was added, but no class pairs with it, and the definition of a reconstruction miss ("stated wrongly or not carried into the book") arguably excludes it. "Missing from the reconstruction" is also ambiguous: missing from the reconstruction alone, or from both (V3-2) |
| False statement corrected or withdrawn; counting correction | closed [V L226] |
| Hedges as other; wrong label; tail | closed [V L223] |
| Map, index and summary lines under D; S and O from change logs only | closed [V L227] |
| Reviewer notation and the first-detector value | closed by "by duty" [V L229]; the order is incomplete (V3-1) |
| Part B codable | **only once A7 applies**. A7 is not applied before synchronisation, so the S0651 findings, raised under v1.5, will not record the duty (V3-9) |
| Integration's own verification as detection | decided implicitly ("reported the finding independently"; integration "its own checks") |
| Severity boundary | A6, untested and proposed, as decided |

### Item 4: the owners added under NEW-4

No role is invented. Every owner named is a §14 role (the Principal, the GE, the Professor, a reviewer, the integration reviewer) or a role the cited sections define (the editor and the verifier in §6.5; the first and second coder in §10).

**Note:** §14's roles glossary (L371) does not include the verifier, the editor, the coders or the confirming reviewer. These roles are defined only in their sections.

**Owners that do not follow from the role statements [I]** (V3-6):
- **"X-1 measures (owner: the GE, measurement)"**, in rows X-1, N6-21 and N6-13. §10 gives the GE tokens only; time belongs to the Professor and the reviewer, and findings to the coders. §14's GE role ("prepares, checks and records decisions … builds the test copies") includes no measurement.
- **"§7 access (owner: the GE)"**, in row W7. §7 makes the Principal the grantor ("only with the Principal's grant"). The GE names files in commissions.
- **"§12 development agenda (owner: the integration review)"**, in rows N6-07 and N6-09. §12 has the Professor identify and synthesise the questions in `BOOK-OUTLINE.md`. The Professor is omitted.
- **"RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md (owner: the Principal)"**, in row N-47. The record is prepared by the GE and "decides nothing"; only the statuses are the Principal's.

The remaining owners follow from the text [V, reading each item against the cited section]. Examples: §6.5 control 1, the editor (the Professor settles, §14); control 2, the verifier commissioned by the GE; §10 codes, the integration review as first coder; §3 stops, the Professor stopping and the Principal ruling; test custody, the GE.

### Item 5: earlier safeguards

**Intact [V], except where stated.**

**v1.5 text verbatim except the declared lines.** `diff` shows exactly 18 removed v1.5 lines (1, 5, 6, 8, 9, 10, 122, 160, 183, 268, 272, 288, 293, 294, 296, 300, 304, 306). Each is declared in the matrix's `v15_lines` column, and none is declared without being removed. All other v1.5 lines stand in order, with insertions only.

**Critical grade, F1–F4 and `REVIEWER-INSTRUCTIONS.md`:**
- The §6.5 F4 line (L195) is verbatim.
- A6 touches high and normal only.
- `REVIEWER-INSTRUCTIONS.md` is unchanged in the working tree. It is unchanged against 94daf9c60 by N19 (git-based; output only), sha256 `a071f65b…`.

**X-4 and X-5:**
- No 22:19:11Z mark, and NEW-1, NEW-2 and NEW-14 are still present [V by reading].
- "Unchanged against 94daf9c60" is reported by N20 (git-based; output only).

**Earlier reports:**
- `RULEBOOK-v1.6-VERIFICATION-2.md` sha256 `f789659d4668776a0bd74f065d89f73ef29118650fd0ff570132f651620f7c51` matches the recorded value [V].
- The follow-up reviews match by N19's sha check (output only).
- `RULEBOOK-v1.6-CORRECTION-REPORT.md` is a GE record; its NEW-10 errata are marked in place and declared.

**Deferred requirements.** None is entered as a rule; the §13 deferred line is unchanged.

**Check scripts.** All named scripts PASS (§6).

### Item 6: defects introduced by this round

V3-1 to V3-9 below. Of these, V3-4 and V3-6 sit in text this round added. V3-1, V3-2 and V3-3 are residues inside this round's corrections. V3-9 concerns the test the corrections are meant for.

## 3. New defects

| ID | Location | Finding | Severity | Evidence | Recommended correction |
|---|---|---|---|---|---|
| V3-1 | Draft §10 *detected by*, L229 | The first-detector process order is incomplete and partly wrong:<br>- planted-gap test, the Professor's own check, X-4, X-5 and other have no place in it;<br>- consolidation-settlement verifiers (stage-2 Parts, §6.5 L193) come after the integration review, not before the readers;<br>- Part B at a consolidation (§12 L245) is unplaced.<br>The first detector is not declared one-code or several-code, so its agreement statistic is undefined | normal | L229 against L193 and L245; the value list on L229 | Give the order by stage:<br>1. window (step-2 review with Part B);<br>2. window settlement verifier;<br>3. consolidation (readers, Part B, planted-gap test, X-4, X-5, all parallel);<br>4. integration review;<br>5. consolidation settlement verifiers;<br>6. spot-check and other, by report date.<br>Declare the first detector a several-code field with per-value agreement. **Settle this before the S0651 consolidation's findings exist** (decision §2) |
| V3-2 | Draft §10 *reconstruction-miss class*, L224 | The locus "in the claims, missing from the reconstruction" has no class that pairs with it. "Each code also takes its locus", and the definition ("stated wrongly or not carried into the book") arguably excludes such an item, so the I41 gap is closed only in part. "Missing from the reconstruction" does not say whether it means from both | normal | L224; validation §4, row 2 (I41) | Say whether an item in the claims but absent from the reconstruction is a reconstruction miss. If it is, give it a class (for example under contribution not integrated). Define "missing from the reconstruction" as missing from both |
| V3-3 | Draft §10 *coded measurements*, L221 | Per-window figures by class "use the raising reviewer's class", but no duty in the draft, `REVIEWER-INSTRUCTIONS.md` (its findings table has severity and type, no class) or proposed A7 requires the raising reviewer to code class. The provisional figures may have no source | normal | grep: "raising reviewer" appears only in draft L221 and L229 and amendments L35; `REVIEWER-INSTRUCTIONS.md` has no class field | Name who gives the per-window class (add the duty to A7, or assign it to the Professor at the window settlement) |
| V3-4 | Draft §6.4, L185–L186 | The new "perspective claims" item is followed by the verbatim v1.5 line "These reviewer duties are in `REVIEWER-INSTRUCTIONS.md` (amendments A1–A5 …)". That is false for this item (proposed A7) and for the RQ-10 item before it. The new item also carries "(corrected …)" although it is new text with no RQ mark | normal | L183–L186; header L8 | Add to the new item that it enters `REVIEWER-INSTRUCTIONS.md` only at synchronisation. Mark it (v1.6: RQ-07) |
| V3-5 | `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` §1 item 4; "Belongs to"; §3 item 5; §1 item 2 | Stale after this round:<br>- §1.4 still proposes "X-2 running in form … (not 'ended')" as an unresolved question, contradicting §6 and evidence record §6;<br>- "Belongs to" says 11 extended rows (the matrix has 12);<br>- §3.5 says 157 carried rows (now 156);<br>- §1.2 says the §10 rules were "tested blind on S0622–S0647" without noting that the third-round revision is untested | normal | Open issues L5, L6, L12, L14, L33; my TSV count: extended 12, carried 156 | Mark §1.4 decided (22:19:11Z), correct the counts, and qualify §1.2 |
| V3-6 | Matrix overlaps, rows X-1, N6-21, N6-13, W7, N6-07, N6-09, N-47 | Four owners do not follow from the role statements: X-1 measures, the GE; §7 access, the GE; the development agenda, the integration review alone; the status evidence record, the Principal (item 4). NEW-4's closure is therefore formal, not substantive, for these items | normal | §10 L216–L219; §7 L203; §12 L249; evidence record L6; §14 L371 | Correct the owners:<br>- X-1 measures: the Professor and the reviewer (time), the coders (findings), the GE (tokens);<br>- §7 access: the Principal grants, the GE commissions;<br>- development agenda: integration review and Professor;<br>- status evidence record: the GE (record), the Principal (statuses) |
| V3-7 | Draft §6.5 control 2, L193 | When a "not supported" disposition is revised to a **new reason**, it is "verified as an edit". The edit judgements (faithful …) and the edit failure path ("withdrawn") do not fit a disposition: withdrawing it would leave the finding without one | normal | L193 | For a revised reason, the second verifier judges *supported* or *not supported*; if not supported, the Principal decides |
| V3-8 | Draft §10 *Reconciliation*, L221 | Unstated:<br>- who runs the reconciliation and what each coder sees (codes, reasons);<br>- how the integration review, as first coder, re-codes after a later second coder;<br>- who commissions the second coder;<br>- which figure is the headline when items are unresolved | normal | L221; validation L10 (round-2 practice: codes without reasons) | Name the commissioner (the GE, by the §6.5 pattern) and the visibility rule. State that the headline figure covers reconciled items, with the unresolved count and both alternatives beside it |
| V3-9 | Records of the S0651 coding test (open issues §6; correction report 3 §1) | The S0651 consolidation runs under v1.5, so its findings will not record the detecting duty (A7 is unapplied) and carry no change logs unless supplied. The S0651 test may therefore again be unable to test detected by and Part B, the first detector, and S and O, which round 2 found "untested by construction". The records do not state this limit | normal | Validation §3 item 1; amendments L5 (A7 not applied before synchronisation); draft L301 (S0651 under v1.5) | Before the set exists, state in the test commission which fields the S0651 set can test. Either supply change logs and the detecting duty to the coders, or declare those fields untestable on this set |

**Critical:** none.

## 4. For the Principal: what remains open

1. **NEW-4, NEW-6, NEW-7 and NEW-13 are resolved only in part** (V3-6, V3-7, V3-1, V3-3). Under addendum §2 they come to you; the GE may not close them or commission another verifier.
2. **When §10 may still be corrected.** Decision §2 requires the coding rules to be settled before the new set is coded and not shaped by it. Any correction from this report to §10 (V3-1, V3-2, V3-3, V3-8) is safe only if made before the S0651 consolidation's findings exist and are seen. Afterwards it would risk turning the test set into a development set.
3. **The power of the S0651 test (V3-9).** As things stand it may not test detected by and Part B, the first detector, or S and O. Decide whether the test commission supplies the change logs and the duty records, or declares those fields untestable.
4. **NEW-1, NEW-2 and NEW-14** remain due at the X-4 and X-5 approval lines, as decided. They are untouched and still present.
5. **A6** stays proposed and untested until the S0651 test is reported.
6. **The updated approval package** (addendum §1, first submission) does not exist yet. It must state that the coding test is pending and report these findings.
7. **Accepted limits:** workload, B-01, Part A acceptance and one model family.

## 5. Limitations of this verification

- **Process independence only**, one model family ([P3]).
- **State verified:** I verified e1de37007 (working tree clean for the copy-list files), not 2e5189244 as such. Equivalence cannot be shown without git history.
- **"Checks first"** (a2966d863, 18 RED) and the git-based checks N19 and N20 are **reported, not shown** by me.
- **Not opened:** the requirements register, the follow-up reviews themselves, the coder reports, the review-response matrix, `00-access/` files and book or corpus text.
- The 156 carried matrix rows were not re-verified.
- My judgements of how well the rules work (item 3, V3-1 to V3-9) are readings of the rule text [I]; I coded no finding set.
- The checks are lexical; a PASS shows the text is present, not that the rule works.

## 6. Files opened; commands and searches run

**Read tool (all under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/`):**
- `RULEBOOK-v1.6-VERIFICATION-3-COMMISSION.md`
- `REVIEWER-INSTRUCTIONS.md`
- `PRINCIPAL-DECISION-RECORD-RULES-20261018.md` (offset 2196, limit 390: L2196–L2585)
- `RULEBOOK-v1.6-CORRECTION-REPORT-3.md`
- `RULEBOOK-v1.6-CORRECTION-3-CLOSURE-MATRIX.md`
- `RULEBOOK-v1.6-VERIFICATION-2.md`
- `RULEBOOK-v1.6-DRAFT.md` (L1–228, then L229–375)
- `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`
- `RULEBOOK-v1.6-CODING-VALIDATION.md`
- `checks/check_rulebook_v16_correction3.py`
- `RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md`
- `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md`
- `RULEBOOK-v1.6-FINAL-APPROVAL-PACKAGE.md`
- `RULEBOOK-v1.6-FOLLOW-UP-CLOSURE-MATRIX.md`
- `RULEBOOK-v1.6-CORRECTION-REPORT-2.md`

**Read through Bash:**
- `RULEBOOK-v1.5.md` (through `diff` and `sha256sum`)
- `RULEBOOK-v1.6-TRACEABILITY.tsv` (`head -1`, Python)
- `RULEBOOK-v1.6-CORRECTION-REPORT.md` (`grep` only)

**Commands (all from the methodology folder):**
1. `git rev-parse --short HEAD`; `wc -l` on ten copy-list files.
2. `git status --short --` on the 17 copy-list files; `diff RULEBOOK-v1.5.md RULEBOOK-v1.6-DRAFT.md | grep -c '^<'` (18); `diff … | grep '^[0-9]'` (hunk headers).
3. `python3 checks/check_rulebook_v16_correction3.py`: 21/21 PASS (N19 and N20 run git internally).
4. Python over the TSV: kind counts; every non-carried row's overlaps and provenance.
5. Python over the TSV: the full rows of X-1, X-2, X-3, N-47, N6-03, N6-21, H-02, H-04, H-06, H-08, N6-12, N6-13, N6-19, N6-23 and N6-02; rows containing "failed" (none); changed rows with empty provenance (none).
6. `grep -n -i "fail"` over the correction report, correction report 2, the follow-up closure matrix, the draft, the final package, the evidence record and the open issues.
7. A `grep -o -E` with context over v1.5, the draft, `REVIEWER-INSTRUCTIONS.md` and the amendments. It **failed** (regex complexity error) and returned nothing. It was replaced by command 8.
8. `grep -n -o -i -E "(by class|raising reviewer|first coder|second coder)"` over the same four files.
9. Python: v1.5 removed lines against the matrix's `v15_lines`; `sha256sum` of `RULEBOOK-v1.6-VERIFICATION-2.md`, `REVIEWER-INSTRUCTIONS.md` and `RULEBOOK-v1.5.md`.
10. Earlier check scripts, all exit 0 with no FAIL line: `check_rulebook_v16_correction2.py`, `check_rulebook_v16_correction.py`, `check_rulebook_v16_draft.py`, `check_v16_requirements.py`, `check_v16_decision_sheet.py`, `check_rulebook_v15.py`, `check_v16_approval_package.py`, `check_v16_coding_validation.py`, `check_v16_verification2.py --report`, `check_v16_final_package.py`.

No glob, recursive search, folder listing, `00-access/` access or direct git-history command.
