# Rulebook v1.6 draft: independent review, reviewer L (lane reviewer: method and governance)

Scope: `RULEBOOK-v1.6-DRAFT.md`, its matrix and its open-issues report, as in the working tree on 2026-12-02. sha256 prefixes at review time: draft `2a6df2bfc41719df`, matrix `ac7731c56f0a36a4`, open issues `d5a0563f9ece7a2c`, v1.5 `bbd03c001a6edef4`, check script `de4a53d041ef8bfb`. Line numbers below are the draft's (D Lnn) unless another file is named. Labels: [V] checked in the listed files · [I] interpretation · [U] not established.

**Overall:** the draft passes all 26 of its own checks [V], but it should not go to approval as it stands. I found no critical defect. I found 14 major ones. The main ones:
- RQ-01's second control is missing a verifier for most settlement edits.
- For windows, RQ-01 gives the verification to the same person whose check under X-2 caught none of the defects.
- Three X-2 safeguards disappear, against the GE's own recorded clarification.
- RQ-09 is incomplete, and X-4 and X-5 add new overlapping codes without the boundary rules RQ-09 demands.
- The matrix no longer has the overlaps column the rulebook says it has.
- [P5]'s "one change at a time" is broken without a recorded decision.

---

## 1. Disclosure of starting context

**What I was given:**
- My agent definition, with its fixed limits.
- The Governance Engineer's task message naming the commission.
- The commission file.
- The user's global and project `CLAUDE.md` files. These are about the PublicDigit product and engineering process; I did not use them.
- A git-status snapshot: modified file names and the last five commit subjects, including "v1.6 draft review commissioned (two independent reviewers)" and "Rulebook v1.6 draft … checks V1-V26 first; for independent review, not approved". I did not use them as evidence.

**Files listed in the commission that I did not open (deviations, disclosed):**
- **The four `00-access/consolidations/S0597-S0621/` files** (X2-CASE-ANALYSIS, GE-RECONCILIATION, GE-AUDIT-FINDINGS-ANALYSIS, SETTLEMENT-PROPOSAL). The commission lists them, but my agent definition's fixed limits say "Never open `00-access/`" and "If a file's permission is unclear, do not open it". I treated the permission as unclear. As a result, every piece of evidence the matrix cites from those files is [U] for me. The GE should settle this conflict in the definition for future commissions.
- **`REVIEWER-INSTRUCTIONS.md`.** My agent definition says to read it; the commission does not list it, and the commission comes first. I did not open it, so where the draft defers the *how* to that file, I could not check it.

**Other access, all within the commission:**
- No git commands of my own. The check script, which the commission permits, runs `git diff --quiet HEAD -- RULEBOOK-v1.5.md` internally. That compares the working tree with HEAD; it is not history.
- No copies to scratch, no corpus or book text, and nothing written to the repository.
- I read the decision record only at lines 1883–2018 (offset and limit).

## 2. Findings

| ID | Location | Finding | Severity | Evidence and reasoning | Recommended correction |
|---|---|---|---|---|---|
| 1 | D L191 (§6.5 control 2, window case); D L286 (X-2 note) | For window settlements, the second control is given to "the next window's step-2 reviewer". X-2 already gave that same reviewer this check, and it failed. The draft says X-2 failed because of its consistency column; that leaves out the reviewer check, which also failed. The new remedy is not shown to differ from the mechanism that failed. | major | [V] v1.5 L271: X-2 already had "The next window's step-2 reviewer checks the rows … so the check is not only self-attested". [V] S0622 settlement proposal L78: 17 defects in settlement-edited text, "0 caught by a row", found only at the consolidation. L152: "Whether a window review had raised any of them … is not tallied". [V] The register's RQ-01 row says "The remedy follows the demonstrated cause". The draft never states that cause. [U] I did not open the X-2 case analysis that may state it. | State the cause the case analysis demonstrates. Say what is materially different for the window verifier: a per-edit list taken from the change record, a separate brief section, a verdict for every edit with the phrase read, and time allotted. Otherwise use a dedicated verifier. Add a measure (edits caught by control 2 against edit defects found later at consolidation) so the Principal can judge whether it works. |
| 2 | D L191 [open]; D L128 (§2 step 9) | Control 2 has no verifier for most settlement edits. The consolidation case is marked [open]. Four cases are not addressed at all: the last window settlement before a consolidation, theory-turn settlements (§12b), milestone reviews (§12c), and planted-gap stage-2 edits. In addition, §2 step 9 already sends a consolidation's changes into the next window brief, so for consolidations the [open] arrangement either duplicates that step or conflicts with it. | major | [V] Refinement RQ-01 (decision record L1931): verification "must be performed by someone other than the editor". [V] S0622 settlement proposal §0: 110 dispositioned rows at one consolidation, the largest share of edits. | Name the verifier for every settlement type before approval. Reconcile this with §2 step 9: either the consolidation verifier replaces it for consolidation changes, or step 9 is stated as that check. |
| 3 | D L190 (control 1); decision record L2016 | The change record drops two fields that X-2 rows recorded: "the phrase read there" and "the home's qualifier or label, carried or why not". It also drops X-2's rule that a row marked not consistent is "corrected or withdrawn before the settlement commits". The editor's note becomes optional ("may add"). Both points contradict the GE's recorded clarification 4. | major | [V] v1.5 L271 (X-2 row and gate). [V] Decision record L2016: "the change record keeps X-2's traceability row (item, home or source line, phrase read, qualifier); its 'consistent / not' column is kept only as the editor's own note". Refinement RQ-01 says "Do not eliminate change traceability". Trimming fields narrows it, and the pre-commit self-check is a safeguard that the refinement does not remove (it only says such a check is never proof). | Restore "phrase read" and "qualifier carried or why not" to the change record. Keep the editor's note mandatory, with the rule that an edit the editor judges inconsistent is corrected or withdrawn before commit, explicitly as a self-check that proves nothing. |
| 4 | D L189–192; v1.5 L271 | Independence is defined only as "someone other than the editor". X-2's rule "A reviewer's proposed wording is a proposal, checked against the home like draft text" ends with X-2 and is not carried. Settlements routinely adopt reviewers' wording, so a consolidation verifier could be checking wording it wrote itself. | major | [V] S0622 settlement proposal §2.1: corrections "as the integration states it"; I27 uses "H's wording". [I] A verifier checking its own wording is not independent in the sense of [P3]. | Define the verifier as someone other than the editor **and** other than the author of any adopted wording. Add "origin of wording" to the change record. Carry the "reviewer's wording is a proposal" sentence into §6.5. |
| 5 | D L189 (definition of a settlement edit) | The definition includes changes of "label or verdict". Control 2 judges fidelity "against the cited source or home lines". A verdict regrade (§6.5 L195, W11) is a judgement of validity, which [P4] keeps apart from fidelity, and it may have no source lines to compare against. | minor | [V] [P4] (D L21); §6.5 L187 ("governs fidelity, not validity"). This also adds workload that cannot be measured while RQ-11 is deferred. | Limit control 2 to edits that change what is attributed to a source or home, or a qualifier, scope or label. Leave verdict regrades to the normal review route. |
| 6 | D L8 (status marks); D L191; D L218 | The scope of a mark is widened from "sentence or bullet" to "sentence, bullet or paragraph", and the matrix's H-04 row does not mention the change. Inline `[open]` marks sit inside the binding paragraphs of RQ-01 control 2 and the RQ-09 duty, so each whole paragraph can be read as an undecided question. The line also never says outright that "(v1.6: RQ-nn)" text is in force. The token for the "[proposed]" mark is missing ("…records. marks the two elements…"), a defect inherited from v1.5 L8. | major | [V] diff of v1.5 L8 against D L8. [I] Read literally, the paragraph scope would make control 2 and the RQ-09 duty non-binding, which comes close to losing a requirement. | Return the mark scope to "sentence or bullet", or say the smallest enclosing unit applies. Move `[open]` items into their own sentences. State that "(v1.6: RQ-nn)" text is in force once v1.6 is. Restore the "[proposed]" token. Record the change in H-04. |
| 7 | D L218 (§10 RQ-09); D L287 (X-3) | RQ-09 is incomplete. Its core, "code definitions for overlapping boundaries" (register RQ-09), is not written. The duty can always be met by writing "one coder, agreement not measured". The agreement statistic is not named (raw agreement or chance-corrected), and nothing says the second coder must be blind to the first. Writing boundary rules would change X-3's definitions, and X-3 says "any change restarts the count"; the draft does not deal with this. | major | [V] Register RQ-09 row; [V] open issues §3.3. [U] The coding data is in a 00-access file I did not open. | Write the boundary rules before approval. Name the statistic and require blind second coding. Decide whether the boundary rules restart X-3's count or apply only from a stated date. |
| 8 | D L288 (X-4), L289 (X-5) vs D L218 | The draft breaks its own RQ-09 rule. X-4 adds five result categories and X-5 five criteria. These overlap the existing codes: the §10 classes (missed home, dropped qualifier, home misapplied) and the X-3 classes (relationship missed, limitation omitted, home misapplied, contribution not integrated). No boundary rules are given. | major | [V] D L214, L287–289. For example, X-4's "missed conditions and qualifiers" overlaps §10's "dropped qualifier" and X-3's "limitation omitted". X-5's criterion (1) overlaps "home misapplied" and "missed home". | Give each new category a boundary rule against the existing codes, in their one home, or define them as views of the existing codes. |
| 9 | D L288 (X-4) | The "evaluation criteria" are measures, not criteria. There is no stated decision rule (even a statement that none is possible, as X-1 gives). "Material", used for omissions and for false positives, is undefined, and so is who judges it. There is no baseline: X-4 does not report which omissions the window blind inventory, the coverage table or X-3 had already caught (X-5 does report the equivalent). Sample size, selection and run length are all left to the approval line, and the draft does not say what that line must contain. | major | [V] Decision record L1908: "defined scope, evaluation criteria, stop conditions". [V] D L289 (X-5's "how many of them the window reviews had not found"); D L284 (X-1's explicit "no numeric threshold"). | Define "material" and its judge. Add the baseline comparison. State the minimum content of the approval line: sample size, selection rule fixed before reading, runs, and the decision basis (or an explicit statement that there is none). |
| 10 | D L289 (X-5); matrix N6-18 | X-5 only tests claims the Professor marked *extends* or *different*. That selects by the output under test, so it misses claims wrongly marked *same*, missed homes and unhomed entries. Its cited evidence, B-01, is a propagation failure (a home settled later did not reach the chapter that cites it). X-5 explicitly excludes that ("not every effect of a change on dependent chapters"). The evidence and the remedy do not match. | major | [V] S0622 settlement proposal L81 (B-01); D L289; matrix N6-18. | Include a sample of claims marked *same*, plus the span's missed-home findings. Either drop B-01 from X-5's evidence, or add a propagation criterion and state its relation to §2 step 8 and R3. |
| 11 | D L230, L236, L288, L289 | Several new duties land on the integration reviewer: RQ-02 dispositions, the agenda listing (including open-ended "theory-originated questions"), X-4 comparisons and X-5 criteria. This is the same role whose dropped coverage row is RQ-02's evidence and whose context compaction is recorded as a limit. No workload estimate is given, and RQ-11, which would measure it, is deferred. | major | [V] Planted-gap result, P4 ("the integration did not carry it into a numbered finding") and validity note 4 ("its compaction limit what its confirmations show"). [I] Adding load to this role risks the failure RQ-02 is meant to fix. | Bound the agenda listing to the span's scope. Give X-4 and X-5 to separately commissioned reviewers, not the integration reviewer. Record integration time per duty. |
| 12 | D L230 (RQ-02) | The filter "where the item carries theory content" is applied by the integration reviewer itself, with no recorded disposition for rows it screens out. That reproduces the path by which P4 was lost. | major | [V] The decision's title for RQ-02 is "Explicit disposition of missing review-coverage items". [V] P4 was marked missing by one reader and then not raised. [I] | Every MISSING or DISTORTED row gets a recorded disposition, and "no theory content" is itself a recorded disposition with its reason. |
| 13 | D L142 (§3 urgent route); D L250, L254 (§12b); matrix row v1.4 §12b.4 | The urgent route sends a contradiction or discovery that blocks dependent work into a chain of critical-path turns. The chain's own home (L254), and §12b's triggers (L250), still say "critical findings". The matrix declares §12b.4 "modified" although its text is unchanged. A chain the Professor starts on its own judgement pauses index-order reading ("reading resumes when the chain is settled") without the stop-and-report that §3 (c) requires for critical findings. | major | [V] diff: D L254 is verbatim v1.5 L240. Constraint 8 of the decision forbids unapproved changes to the research sequence. The brief §6 item 3 approved extending the trigger, but not an unreported pause. | Put the extended trigger in §12b, where the chain lives. Require stop-and-report (or at least an immediate report) when the urgent route starts a chain. Correct the matrix row. |
| 14 | D L22 ([P5]) against the whole draft | Nine binding changes and two experiments come in at one boundary, while [P5] ("one change at a time where it can be isolated") is kept unqualified. The open-issues report records this and does not resolve it. | major | [V] Open issues §3.1. [I] Attribution is lost for defect counts (RQ-01, RQ-02, X-5 and RQ-10 all touch them), for miss counts (X-3, X-4, RQ-09) and for X-1's evaluation. | The approval text should carry an explicit §13 Interpretation or exception to [P5]. Fix baselines from S0597–S0621 and S0622–S0647. Measure each change separately where possible. Consider starting X-4 and X-5 at different consolidations. |
| 15 | D L7 ("One rulebook"); D L14 (design aim); matrix header | The header, carried verbatim, says the overlaps "are listed in the matrix's overlaps column". The v1.6 matrix has no such column (v1.5's matrix had it, column 10). No overlap is named for any new rule. Examples: control 2 against §2 step 9; RQ-10 against Part B and N-31; X-5 against the §6.4 checklist; X-4 against the blind inventory; the agenda against the carry list and TODO; the urgent route against the §12b chain. | major | [V] Column lists of both matrices. [I] This is [P2]'s machinery, and the decision's execution item 2 says "Prevent duplicated responsibilities and conflicting rules". | Restore the overlaps column, with the owner of each shared subject. |
| 16 | Matrix row N-30; D L126 | N-30 is marked "carried verbatim from v1.5", but its anchor "It is an **aid, not a safeguard**" and the sentence "The safeguard is Part B (§6)" are gone from the draft. Checks V5 and V6 miss this because line 122 is declared changed under N6-14. | minor | [V] Script comparing v1.5 matrix anchors with the draft: only W7 (declared modified) and N-30 are missing. | Mark N-30 as modified under RQ-10. Add a check that every v1.5 anchor is present unless its row is declared modified. |
| 17 | D L126 (Part A) | "Stays advisory until … the Principal accepts it (§13)" does not say what acceptance would change, whether it needs a §13 amendment, or whether "a clean result removes no obligation" still holds afterwards. The test with known drops is not specified, and the evidence shows recall is the problem. | minor | [V] S0622 settlement proposal L96: about 45 hand-found drop lines that the tool missed. | State that acceptance is an amendment, that Part B stays authoritative regardless, and that the acceptance test reports recall and precision on planted drops. |
| 18 | D L347 (RQ-07) | "The Professor never reviews its own work" conflicts, read literally, with §2 step 2's self-challenge before review (L93–99) and with the Professor raising findings on its own text. The paragraph separates research from independent review, but not from governance verification: the Professor's tool runs (§2 step 8) versus the GE's G1–G8 checks, plant scoring and copy builds. | minor | [V] Decision constraint 6 (L1967); S0622 settlement proposal Q5. | Reword as "the Professor's own checks and challenges never count as independent review or as governance verification", and name the GE's verification duties. |
| 19 | D L347; open issues §2.2 | The "ten responsibilities of the Principal's text" (brief §6 item 6) have not been recovered. The role is drafted from §1 and the brief. | minor (limitation; see §5) | [V] Brief §6 item 6. The approved disposition (decision sheet RQ-07) asks only for "a role definition that keeps the Professor's own perspective apart from independent review", and the draft meets that. | Before approval, the GE asks the Principal for the text, or the approval records that the role stands without it. |
| 20 | D L165 (RQ-06 (c)) | Evidence from an implemented solution outside the lane has no label: it is neither corpus (Src) nor outside literature (Ext). There is also a circularity risk if that implementation was derived from this theory. | minor | [V] Label set at D L151. [I] [P1]. | Assign a label, or require that such evidence support only Int or Hyp, with its lineage stated. |
| 21 | D L103 ("no other record"); L235–236 | Development candidates are recorded in TODO, then synthesised into an agenda in BOOK-OUTLINE, and may also appear in the carry list. "No other record" is untrue once the agenda exists. The integration's "theory-originated questions" have no bounds. | minor | [I] [P2] duplication risk. | The agenda cites TODO entries by ID and restates nothing; bound the theory-originated questions to the span's scope. |
| 22 | D L236 against L250 | "A theory turn takes a question in that order" can be read as restricting §12b's own readiness triggers to the Principal's agenda. | minor | [I] | State whether turns started under §12b outside the agenda remain allowed. |
| 23 | D L290 | "The review design of §12 continues unchanged" is untrue: RQ-02 changes the integration's duties inside the review-design bullet (matrix row v1.4 §12.6 is "modified"). | minor | [V] | Say "paired blind readers continue unchanged". |
| 24 | D L9, L282, L298, L310, L315–316, L318 | Stale lines become false in the text that would be in force: "this candidate was corrected against" now reads as v1.6; "HANDOVER-S0597 … the current handover"; "none starts by inclusion in v1.5"; the Structure line. | minor | [V] Open issues §3.5. [P1]: the Principal approves the text as written. | Correct them in the correction round, before approval. |
| 25 | D L189–190; matrix N-18 | Read-before-citing is now a rule, and v1.5's provenance "as care, not as a rule" is dropped without the upgrade being traced. | minor | [V] v1.5 L183. | Trace it in N-18 as raised to a rule under RQ-01. |
| 26 | Matrix N6-01/02/13/14/17/18 | The matrix names `00-access/` files. It sits in `03-methodology/`, which the Professor reads and reviewers may see. The draft text names none, but D-T2-style blinding at a test consolidation would have to account for the matrix. | recommendation | [V] Open issues §3.7, §2.5. | Name the evidence by ID in the matrix, or have the D-T2 check cover the matrix. |
| 27 | `checks/check_rulebook_v16_draft.py` V12, V16, V5/V6 | The checks are lexical. Indirect introduction of a deferred requirement, the truth of matrix rows (finding 16) and consistency between new and kept text are untested. | recommendation | [V] Script text. | Add the anchor check (finding 16) and a check that every coding term has a boundary rule. |
| 28 | D L213, L218 | Binding text (RQ-13's "X-3 misses", RQ-09's "the X-3 classes") depends on an experiment that may have ended before activation. | minor | [V] Open issues §1.3; D L282. | Move the X-3 taxonomy into §10 as the codes' home, or have the Principal decide X-3's status at approval, not at activation. |

## 3. Mandate items

1. **Requirements represented accurately and completely: partly.**
   - All 11 accepted requirements are present and marked (V7, V20 [V]).
   - The five refinements are worded faithfully for RQ-03, RQ-05, RQ-10 and RQ-13.
   - Incomplete: RQ-01 (findings 2–4), RQ-09 (finding 7) and RQ-02's filter (finding 12).
2. **v1.5 safeguards preserved, no contradictions: partly.**
   - Every v1.5 line is verbatim except the 11 declared ones [V, diff].
   - Weakened: X-2's pre-commit gate, the phrase-read field and the reviewer-wording rule (3, 4); the overlaps machinery (15).
   - Contradictions: §3 against §12b (13); RQ-09 against X-4 and X-5 (8); L290 (23); mark scope (6).
3. **Each rule justified by its evidence, with appropriate scope: partly.**
   - RQ-10 is well supported.
   - RQ-04, RQ-05, RQ-06, RQ-07 and RQ-13 are legitimately the Principal's directions and are labelled [I].
   - The window case of RQ-01 control 2 (1) and X-5 (10) do not match their evidence.
   - Scope is too wide in RQ-01's definition (5) and too loose in RQ-02's filter (12).
4. **RQ-01 separates traceability from fidelity verification: in text yes, in operation not yet.**
   - The two controls are separate, the editor's note is not verification, and "never … proof" is stated.
   - But the verifier is missing for most settlements (2), the window verifier is X-2's failed checker (1), and independence is defined narrowly (4).
5. **RQ-03 and RQ-08 as bounded experiments: partly.**
   - Done: `[experiment]` marks, stop conditions, limitations, "runs only by its own approval line" (separate authorisation is preserved), and no completeness claim.
   - Missing: decision criteria, a definition of materiality and a baseline for X-4 (9); X-5 selects its own sample and its evidence does not match (10); the content of the approval lines is unspecified.
6. **Deferred RQ-11, RQ-12 and RQ-14 stay deferred: yes.**
   - No binding wording brings them in [V, V16, V23, and my reading].
   - X-4's "missed relationships" is a reporting category the refinement requires, not RQ-14's plant.
   - Outside the draft, the decision sheet's planned relationship plant runs RQ-14's test design under v1.5. That is legitimate, but the Principal should see it [I].
7. **RQ-09 sufficiently specified: no** (findings 7 and 8).
8. **RQ-07's distinctions: partly.**
   - Research is separated from independent review.
   - Governance verification is not separated, and "never reviews its own work" overreaches (18).
9. **Simultaneous introduction a material limitation: yes, and it is not mitigated** (14).
10. **Unnecessary workload, duplicate records or complexity: partly.**
    - RQ-13 and RQ-04's TODO-only recording are suitably light.
    - Burdens: integration-reviewer load (11), a broad per-edit control 2 (5), a seven-field agenda per question at every consolidation, candidate tracking in three places (21), and double coding (7). None can be measured while RQ-11 is deferred.

## 4. Open issues

**§1 Unresolved questions**
1. **Partly agree.** The question is open and material. I disagree with leaving it to later: the verifier must be named for every settlement type before approval, and §2 step 9 already covers consolidation changes (finding 2). For volume, I prefer a dedicated verifier over the first window of the next span.
2. **Partly agree.** S0622's "6 with no row" supports widening the definition. Verdict and label changes should come out of control 2 (finding 5).
3. **Agree,** but the Principal should decide X-3's status at approval, because binding text depends on it (finding 28).
4. **Partly agree.** Leaving the sizes to approval lines is acceptable only if the rulebook fixes what an approval line must contain (finding 9). I agree that RQ-14 has not come in indirectly.
5. **Partly agree.** No threshold is needed now, but acceptance must be a §13 amendment, the test must report recall, and Part B stays authoritative (finding 17).
6. **Partly agree.** BOOK-OUTLINE is a reasonable home, but the agenda should cite TODO entries by ID. The Principal's priorities belong in the decision record, with BOOK-OUTLINE citing them (finding 21).
7. **Partly agree.** Rulebook *what* against reviewer-instructions *how* is right. But the synchronised wording should be drafted and reviewed before approval (register §3 item 7), because reviewer duties are where control 2 failed (finding 1).

**§3 Limitations**
1. **Partly agree.** The fact is right, but recording it is not enough: it needs an explicit Principal exception and attribution measures (finding 14).
2. **Agree.** Add that RQ-01's window remedy and X-5 do not match their evidence (findings 1, 10).
3. **Partly agree.** The boundary rules are the core of the requirement and affect X-3's count, so they are needed before approval, not left to the correction round as routine work (finding 7).
4. **Agree.** The checks would not catch N-30 or the §3/§12b conflict (findings 16, 13, 27).
5. **Disagree on timing.** Stale lines become false statements in the approved text; correct them before approval (finding 24).
6. **Agree.** One carried row (N-30) is in fact wrong (finding 16).
7. **Agree for the draft text,** but the matrix names `00-access/` files (finding 26).

## 5. Unresolved points and limits of this review

- [U] I did not open the four `00-access/` files (see §1). The X-2 case analysis may state why X-2's reviewer check failed; if it does, finding 1 may need adjusting. The RQ-09 coding data and the RQ-01/RQ-10 evidence from S0597–S0621 are not verified by me.
- [U] I did not open `REVIEWER-INSTRUCTIONS.md`, so I could not check how the reviewer duties would be carried out.
- [U] That the checks were written first and shown RED could not be verified without git history.
- [I] **RQ-07, the ten responsibilities.** I did not infer them. My judgement: this is material before final approval only in that the Principal must either supply the text or explicitly waive it. The draft meets the disposition that was approved.
- [I] Findings 6 and 12 rest on readings of ambiguous wording. Another reader may grade them minor.
- [I] Findings 3 and 4 could be graded critical if the Principal treats X-2's provisions as v1.5 safeguards; I graded them major because X-2 was an experiment.
- [V] Counts checked: 201 matrix rows (161 carried, 13 modified, 6 header, 16 binding, 2 experiment, 3 deferred); all 174 v1.5 rows carried; all 26 checks PASS.
- [P3] I run on the same model family as reviewer T and possibly as the drafter, so independence is in process only.

## Files opened, commands and searches

**Files read:**
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-REVIEW-COMMISSION.md`
- `.../03-methodology/RULEBOOK-v1.6-DRAFT.md`
- `.../03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md` (offset 1883, limit 136 only)
- `.../03-methodology/RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md`
- `.../03-methodology/RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md`
- `.../03-methodology/RULEBOOK-v1.6-REQUIREMENT-DECISION-SHEET.md`
- `.../03-methodology/RULEBOOK-v1.5.md`
- `.../03-methodology/ASSESSMENT-EXPERT-LED-RESEARCH-DIRECTION-20261202.md`
- `.../03-methodology/checks/check_rulebook_v16_draft.py`
- `.../06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/PLANTED-GAP-RESULT.md`
- `.../06-theory/manuscript/review/CONSOLIDATION-S0622-S0647/SETTLEMENT-PROPOSAL.md`

**Read through the Bash commands below:**
- `.../03-methodology/RULEBOOK-v1.6-TRACEABILITY.tsv`
- `.../03-methodology/RULEBOOK-v1.5-TRACEABILITY.tsv`

**Commands (all read-only; run in the lane folder):**
1. `wc -l` on the listed files.
2. `head -8` and an `awk` dump of the column names of the v1.6 matrix.
3. `awk` listing of the non-carried v1.6 matrix rows and the counts by kind.
4. `python3 .../checks/check_rulebook_v16_draft.py` (internally runs `git diff --quiet HEAD -- RULEBOOK-v1.5.md`). Result: 26 PASS, exit 0.
5. `diff RULEBOOK-v1.5.md RULEBOOK-v1.6-DRAFT.md`, filtered to removed lines (`^<`) and to added lines (`^>`).
6. `awk` of the v1.5 matrix columns and selected rows (X-2, K12, N-18, §12b.4, W10, §12.6).
7. A Python heredoc comparing each v1.5 matrix anchor with the draft text and printing the v1.6 row for N-30.
8. `sha256sum` of the draft, the matrix, the open issues, v1.5 and the check script.

No glob, recursive search or directory listing; no git commands of my own; nothing written to the repository or copied to scratch.
