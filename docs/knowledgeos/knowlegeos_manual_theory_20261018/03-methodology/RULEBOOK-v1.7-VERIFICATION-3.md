RULEBOOK v1.7 VERIFICATION 3 REPORT

I am a fresh session. I am not Reviewer L, not Reviewer T, not the Governance Engineer (GE), and not the first or second verifier. My independence is in process only. This was verification only: I decided nothing, wrote nothing to the repository and committed nothing.

## Starting context
- **What I had at the start:**
  - the agent role prompt (a read-only independent reviewer);
  - the task message pointing to the commission;
  - the user's global CLAUDE.md and the project's CLAUDE.md files (PublicDigit engineering rules);
  - a git-status snapshot with the five latest commit subjects (45a62fb08, b925541ac, 9b48fc859, 5e16b1963, d5e2a9b94). None of these subjects gives an outcome or a count.
- **What I used:** none of it as evidence.
- **`REVIEWER-INSTRUCTIONS.md`:** not opened. The role prompt names it, but it is not on the copy list, and the commission ranks first.

## Items table (correction report 3)

| Item | Judgement | Phrase read | Wording to complete |
|---|---|---|---|
| ND-1 | made | §13 row 07:36:55Z: "an exception to §7's first bullet for sources on an excluded list only (decided 2026-12-04T07:36:55Z); §7 otherwise stands" | — (but see NV-1 and NV-2) |
| ND-2 | made | §4: "and does not restate their wording, except where §6.5's change record requires before and after" | — |
| ND-3 | made | §6.5: "until then severity follows `REVIEWER-INSTRUCTIONS.md` without A6, as it stood before v1.7's synchronisation" | — (see NV-3) |
| ND-4 | made | §6.5 and §10: "its test on the five S0651 disagreements, with the results reported, is a condition of A6's activation (decided 2026-12-04T11:43:59Z)". The words "which requires its test" and "to the Principal" are absent | — |
| ND-5 | made | §13 row 10:33:02Z: "is judged case by case by analogy with §6 item 6, as the case of 10:33:02Z was judged minor, until V17-18 is decided (decided 2026-12-04T11:25:57Z, B-05)". "is minor by analogy" is absent | — |
| ND-6 | made | Kinds table: "listed here while it stands, with date and decision-record entry; not rule text, and folded into a revision only by the Principal's decision". All three rows' Kind reads "Standing operational decision" | — |
| ND-7 | made | §14: "advisory; its use changes only by an amendment (§13) after its acceptance test (§4)" | — |
| ND-8 | made | §10 location: "(every findings-based series is broken at v1.7, §13 [P5])" | — |
| ND-9 | made | Status marks (v1.7): "(corrected after verification L-n, T-n, N-n, O-n)"; "(corrected after verification 2 ND-n) under `RULEBOOK-v1.7-VERIFICATION-2.md`" | — (the same gap recurs, see NV-4) |
| ND-10 | made | Status: "(`RULEBOOK-v1.7-VERIFICATION.md`, `6b206a2c0`: not yet passing) … (`RULEBOOK-v1.7-VERIFICATION-2.md`, `d5e2a9b94`: not yet passing)" | — (see NV-6) |
| D-L14 | made | Departures: ".4 (open questions) is reviewed as section text like .2; the verifier judged the candidate's text arguably the better one (observation O3)" | — |
| D-L23 | made | Departures: "the response matrix also named `CONSOLIDATION-BRIEF-TEMPLATE.md`, which the draft's Synchronisation section keeps as the target for the SETTLEMENT pointers; whether that template is their home is for the Principal to decide at synchronisation" | — |
| O-a | made | Departures: "**Open for the Principal at approval (O4, …)** … A7's date, not its label, fixes which findings can be coded … the Principal decides whether they are reworded at approval or at synchronisation" | — (its count of sites is short, see NV-5) |
| O-b | made | Departures, italic line: "At approval this section moves to the approval record and leaves the rulebook" | — (see Observation 1) |
| O-c | made | text check: `CORR_MAP = {"C-01 block 1": {"L-1", "L-14"}, … "C-07 block 1": {"Q1"}}`; `ok = name in CORR_MAP and CORR_MAP[name] <= _passed` | — |
| O-d | made | `RULEBOOK-v1.7-CANDIDATES.md` is on this commission's copy list | — |

## Decisions and departures

**Task 2: the corrections checked against the decision record (L3188–L3330)**

- **ND-1 (07:36:55Z against §7).**
  - The decision's item 3 says excluded lists "are not banned": a source on one "is not necessary for the reading, but the Professor may check it when it finds important facts inside it". The row follows these words.
  - The row leaves out the GE's recommendation that each check be recorded, which the record marks [I] as undecided. That is correct.
  - The decision does not say "an exception to §7". That framing is the logical consequence of the decision, but the row cites it as "(decided …)" [I].
  - §7 itself is unchanged from v1.6 [V], so the contradiction found in verification 2 is now handled in the row alone.
  - The words "§7's first bullet" cover more than the allowed-list clause (NV-1). The row's kind is defined as "not rule text", yet the row creates an exception to rule text (NV-2).
- **ND-3 and ND-4 (10:55:30Z, 11:43:59Z).**
  - Q1 item 1 makes the test on the five S0651 disagreements "an activation condition for A6, with the results reported". The candidate now says exactly that, and nothing about to whom the results go [V].
  - "In force from v1.7's activation" and "without A6 until then" follow 10:55:30Z ("Until v1.7 is activated, severity follows `REVIEWER-INSTRUCTIONS.md` as it stands").
  - ND-3's "as it stood before v1.7's synchronisation" keeps the decided meaning after A6 is synchronised into that document [I].
  - Now that A6's activation can come later than v1.7's, the word "then" in "until then" can point to either event (NV-3).
  - Neither the decisions nor the candidate say what follows if the test fails. That is correct.
- **ND-5 (10:33:02Z, B-05 at 11:25:57Z).**
  - B-05 reads "waits for a second case; until then such deviations are decided case by case by analogy". The row now says "judged case by case by analogy … until V17-18 is decided" and cites B-05.
  - It keeps the single-case ruling as a precedent ("as the case of 10:33:02Z was judged minor"). It adds no class rule [V].
  - Neither B-05 nor the row says who judges. The text adds nothing there, which is faithful.

**Task 3: Departures**

- **L-14/T-18: the reasons are stated, and true or consistent where checkable.**
  - [V] ".2 is the reconstruction, which holds no homes (§2 step 1a)": §2 step 1a reads "No book homes and no lineage readings in the reconstruction".
  - [I] ".4 (open questions)" is consistent with §4's section order and with §10's "tail (.4–.6)".
  - [U] The GE's check against §8.194 cannot be confirmed from my copy list.
  - [V] O3 in `RULEBOOK-v1.7-VERIFICATION.md` reads "The candidate's text is arguably the better one", and the departure now quotes it accurately.
  - For .4, the reason given is circular (Observation 2).
- **L-23: the reasons are stated.**
  - [V] The response matrix row L-23 reads "with `CONSOLIDATION-BRIEF-TEMPLATE.md` / the settlement template as their home".
  - [V] The draft's Synchronisation section (L133) names "`CONSOLIDATION-BRIEF-TEMPLATE.md` (C-01's pointers in SETTLEMENT §1/§3)".
  - [U] "There is no settlement template file in `03-methodology/` [V]": I may not list that folder.
- **O4 (open item): the reason is stated, and true in part.**
  - [V] Correction report 2 withdrew the earlier reason ("changes coded figures"), and the new reason replaces it.
  - [V] §14 records that "A7 applied at v1.6's synchronisation".
  - [I] "A7's date, not its label, fixes which findings can be coded" is interpretation, but sound.
  - [V] X-1's "compared only within v1.6 spans" stands at L311, and also at L318.
  - [V] The entry says the "(proposed A7)" phrases are "§6.4 twice, §10 twice". §10 also has two unbracketed "proposed A7" phrases in *detected by* (L240), so the list is incomplete (NV-5).

## New defects

| ID | Location | Defect | Severity | Wording to fix it |
|---|---|---|---|---|
| NV-1 | §13 row 07:36:55Z (ND-1) | "an exception to §7's first bullet" takes in the whole bullet. That bullet also holds "every commission names its full path", "Sealed and hold-out material never" and "no corpus text to any outside service". Read literally, the row lifts these safeguards for excluded-list sources. The decision concerned only whether such a source may be checked | minor [I] | "… an exception to §7's first bullet's allowed-list clause only ("Only files on the corpus allowed list are read"; "a file not on the list is never opened"), for the Professor's check of a source on an excluded list (decided 2026-12-04T07:36:55Z); the rest of §7, including sealed and hold-out material and the ban on corpus text to any outside service, stands" |
| NV-2 | §13 kinds table, row "Standing operational decision" (ND-6), with the 07:36:55Z row (ND-1) | The kind is defined as "not rule text", but its 07:36:55Z row now states an exception to a rule. By §13's own table, that is the work of an amendment or interpretation. §7 carries no pointer to it, so a reader of §7 alone gets the old answer | minor [I] | Kinds table, append: "; where it states an exception to a rule, the exception binds as listed here and the rule otherwise stands". Alternatively, the Principal confirms the reading at approval |
| NV-3 | §6.5 severity (ND-3 with ND-4) | "until then" follows two events: "v1.7's activation" and "A6's activation". If v1.7 is activated before the S0651 test, the text gives two answers for the interval | minor [I] | "… is a condition of A6's activation (decided 2026-12-04T11:43:59Z); until A6 is in force, severity follows `REVIEWER-INSTRUCTIONS.md` without A6, as it stood before v1.7's synchronisation" |
| NV-4 | Marks "(corrected after verification 2 D-L14)", "… D-L23", "… O-a", "… O-b" (Departures) | Status marks (v1.7) defines only "(corrected after verification 2 ND-n)". "D-L14" and "D-L23" are not IDs in `RULEBOOK-v1.7-VERIFICATION-2.md`, which headed them "L-14/T-18" and "L-23" under Task 3. This repeats the ND-9 defect | minor | Status marks (v1.7): "**(corrected after verification 2 ND-n, D-L14, D-L23, O-x)** under `RULEBOOK-v1.7-VERIFICATION-2.md` (D-L14 and D-L23: its Task 3 entries L-14/T-18 and L-23, as correction report 3 labels them)" |
| NV-5 | Departures, O4 entry (O-a) | "(proposed A7)" phrases "§6.4 twice, §10 twice" omits §10's two further "proposed A7" phrases in *detected by* (L240). The Principal would decide on an incomplete list | minor | "v1.6's "proposed A7" phrases (§6.4 twice; §10 four times: twice in coded measurements, twice in detected by)" |
| NV-6 | Header Status (ND-10) | "the corrected sites go to a third verifier, then to the Principal for approval" reads as if submission follows whatever the result. The decision of 11:43:59Z says "must pass independent verification before being submitted" | minor | "… go to a third verifier and, once the candidate passes, to the Principal for approval" |

## Checks
All were run with `python3 -I`, and all exited 0:
- `check_rulebook_v17_correction3.py`: 15 tests, all PASS (ND-1–ND-5, ND-6a, ND-6b, ND-7–ND-10, D-L14, D-L23, O-a, O-b).
- `check_rulebook_v17_correction2.py`: 22 tests, all PASS. T-15 and N2-Q1 are marked in the check as superseded (O-b, ND-4) [V].
- `check_rulebook_v17_correction1.py`: 25 tests, all PASS.
- `check_rulebook_v17_text.py`: T1–T6 PASS, including "T4 v1.6 kept (18 lines rewritten)". T2 now uses CORR_MAP [V].
- `check_rulebook_v17_draft.py`: D1–D7 PASS.

A pass shows only that the strings are present. The ND-1, ND-3/ND-4, ND-9 and O-a strings pass, yet NV-1 to NV-5 stand at those sites.

## Observations on dispositions
1. **O-b.** "The approval record" is no more defined than "the correction record" was: §14 lists no such artifact. If the Principal picks "at synchronisation" for O4, that open item leaves the rulebook with this section at approval. Suggest naming it, e.g. "the decision-record entry of v1.7's approval".
2. **D-L14.** For .4, the reason is circular: ".4 … is reviewed as section text like .2" restates the departure rather than justifying it. The wording follows verification 2's proposal, and the Principal confirms at approval, so this is not a defect of the correction.
3. **ND-1 consequence (not a defect of the text).** The decision leaves open whether a verifier may open an excluded-list source the Professor checked; the record marks this [I]. §6.5 item 2 requires the verifier to read the relied-on source passage whole. So an edit resting on such a source has no access route for verification. This is for the Principal.
4. **Convergence recommendation.** Correction report 3 proposes that minor-only defects go to the Principal at approval. Whether a minor-only result counts as "pass[ing] independent verification" (11:43:59Z) is for the Principal, not the GE or me.

## Summary
- Items judged: 16
- Made: 16
- Made in part: 0
- Not made: 0
- New defects: 6 (critical 0, major 0, minor 6)
- **Recommendation:** every accepted correction was carried out, and none overstates its decision.
  - **Readiness:** on substance the candidate is ready to go to the Principal for approval. That holds if the Principal accepts that minor defects only count as passing (Observation 4); otherwise it is not.
  - **What I recommend fixing first:** NV-1 and NV-2 touch an access safeguard. I recommend a short mechanical correction of those two, with a string check, or the Principal's explicit acceptance at approval.
  - **The rest:** NV-3 to NV-6 can be listed for the Principal at approval.

## Limitations
- [V] I read every corrected site in the candidate, the whole candidate and decision record L3188–L3330. I compared §7 with v1.6 by diff: identical. I compared §13's kinds table with v1.6.
- [V] I traced D-L14 and D-L23 to the matrix rows, O3 and draft L133.
- [I] All six severities and the proposed wordings are my judgement.
- [U] I cannot confirm that no settlement template file exists, or the parts of §8.194.
- [U] "the stop list" in the 10:33:02Z row is not defined in the rulebook. I could not tell from my files whether ND-5 or an earlier round introduced it, so I did not count it as a new defect.
- [U] `REVIEWER-INSTRUCTIONS.md` was not opened.
- [U] I did not open `RULEBOOK-v1.7-AGENDA-20261204.md` or `RULEBOOK-v1.7-CANDIDATES.md`. The draft check read the latter when I ran it.

**Files opened with the Read tool,** all in `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/`:
- RULEBOOK-v1.7-VERIFICATION-3-COMMISSION.md
- RULEBOOK-v1.7-CORRECTION-REPORT-3.md
- RULEBOOK-v1.7-VERIFICATION-2.md
- RULEBOOK-v1.7.md (whole)
- PRINCIPAL-DECISION-RECORD-RULES-20261018.md (offset 3188, limit 143: L3188–3330 only)

**Read through Bash only:**
- checks/check_rulebook_v17_correction3.py (cat)
- checks/check_rulebook_v17_text.py (grep; sed L25–55)
- checks/check_rulebook_v17_correction2.py (grep)
- RULEBOOK-v1.6.md (sed and diff of §7; grep of §13)
- RULEBOOK-v1.7-VERIFICATION.md, RULEBOOK-v1.7-DRAFT.md, RULEBOOK-v1.7-REVIEW-RESPONSE-MATRIX.md and RULEBOOK-v1.7-CORRECTION-REPORT-2.md (grep)

**Commands,** all run in that folder:
1. `wc -l RULEBOOK-v1.7.md RULEBOOK-v1.6.md`; `grep -n "corrected after verification 2" RULEBOOK-v1.7.md`.
2. `python3 -I checks/check_rulebook_v17_{correction3,correction2,correction1,text,draft}.py`.
3. `cat checks/check_rulebook_v17_correction3.py`; `grep -n "T2\|DEP_OK\|MAP\|corr1"` on the text check; `sed -n 25,55p` on the text check.
4. `grep -n -o` for "proposed A7" and "within v1.6 spans" in v1.7. `grep "O3\|O-3"` in VERIFICATION.md. `grep -i "template\|Synchronisation"` in DRAFT. `grep "L-23\|L-14\|T-18"` in MATRIX.
5. `diff` of §7 between v1.6 and v1.7 (via sed ranges). `grep -A14 "^## 13\."` in v1.6. `grep O4` in CORRECTION-REPORT-2. `grep -i "stop list"` and `grep "approval record"` in v1.6 and v1.7.
6. `grep "N5\|N1\|N2-Q1\|T-15\|10:33"` in the correction2 check. `grep "10:33\|stop list\|V17-18"` in MATRIX, CORRECTION-REPORT-2 and VERIFICATION.md.

I used no git history commands, no globs, no directory listings and no corpus access, and sent nothing to an outside service.
