# Rulebook v1.6: third correction report

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T22:19:11Z with its addendum: a third narrow correction round for NEW-3 to NEW-13 and the A6 basis line, checks first, one fresh independent verifier; two stopping points. **This is not approval**, not X-4 or X-5, not synchronisation, not activation. v1.5 remains authoritative; the Professor continues S0651 under v1.5 |
| Corrected | `RULEBOOK-v1.6-DRAFT.md` (rebuilt from `RULEBOOK-v1.5.md`: the same 18 v1.5 lines replaced and declared; one more inserted line, the §6.4 perspective-claims item; the rest verbatim, in order) · `RULEBOOK-v1.6-TRACEABILITY.tsv` (207 rows; 51 changed, X-1 now extended) · `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md` (A6 basis; two A7 duties) · `RULEBOOK-v1.6-CORRECTION-REPORT.md` (NEW-10 errata in place) · `RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md` (§6, the decided statuses) · `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` (§6) |
| New records | this report · `RULEBOOK-v1.6-CORRECTION-3-CLOSURE-MATRIX.md` (each closure claim with the check that tests it) · `RULEBOOK-v1.6-VERIFICATION-3-COMMISSION.md` |
| Unchanged | `RULEBOOK-v1.5.md`; `REVIEWER-INSTRUCTIONS.md`; every review and verification report (sha256 verified, N19); the X-4 and X-5 text (N20); the earlier closure matrix, except the NEW-4 erratum marked at round 2's end |
| Checks | `checks/check_rulebook_v16_correction3.py` N1–N21, written and committed before the corrections (`a2966d863`): 18 of 21 failed first (N1 tests the decision record, written just before; N19 and N20 test what must be preserved) |

## 1. The decision, as implemented

| Decision | Where | What changed |
|---|---|---|
| §1 experiment status | §13 experiments line, X-1, X-2, X-3 notes; evidence record §6 | X-1 runs under v1.5, continuation decided at approval; X-2 ended as an experiment, its column kept as v1.5 practice until v1.6, entries from S0651 onward not X-2 evidence; X-3 ended |
| §2 coding, option (b) | §10 | NEW-3 and NEW-7, and the gaps both coders found: the ".1" item, status and header lines placed; references rows; content misstated; four loci; false statement corrected or withdrawn; hedges as other; a wrong label; the tail; restatements under D; S and O only from coders with the change logs. **The coding test on the S0651 consolidation's findings is pending**: its set does not exist yet (addendum §1, second submission) |
| §3 A6 | amendments | A6 stays proposed and is stated untested; its first test is named |
| §4 the round | draft, matrix, records | NEW-3 to NEW-13 and the A6 basis line; see the closure matrix. NEW-1, NEW-2, NEW-14 left for the X-4 and X-5 approval lines |
| §5 interpretations | decision record | confirmed as decided; recorded with the GE clarifications |
| §6 limitations | open issues §6 | stated as limits |

## 2. Check defects and superseded checks

- **N3 at first still failed** with no ownerless item: the X-1 row, newly counted as changed, had an empty overlaps cell. An owner line was added; the check was right.
- **Superseded by this decision, updated with a note in the script's header:** round 2's M5 (it required the phrase "source section", which was NEW-12's defect), M21 (statuses now decided, not "in the approval decision") and M23 (X-2 now ended, not "continues"). The parts they keep are unchanged.
- **Pinned to its period:** the final package's Z10 asserted "unchanged since the verified version"; this round is authorised to change those files, so Z10 now compares 94daf9c60 with e8d81af65. Verification report 2, untracked at 94daf9c60, is held by its sha256 (W7) instead.

## 3. What the GE did not do

- No correction to X-4 or X-5 (decision §4).
- No coding of anything; no threshold; nothing fitted to the round-2 set beyond the gaps its two coders named (clarification 2).
- The owners added under NEW-4 are the GE's reading of the rules' own role statements [I]; the verifier is asked to check them.
- No finding is marked closed: the closure matrix says "corrected, pending verification".

## 4. Check results

At the correction commit: `check_rulebook_v16_correction3.py` 21/21 · `check_rulebook_v16_correction2.py` 33/33 · `check_rulebook_v16_correction.py` 33/33 · `check_rulebook_v16_draft.py` 26/26 · `check_v16_requirements.py`, `check_v16_decision_sheet.py`, `check_rulebook_v15.py`, `check_v16_review_commission.py --reports`, `check_v16_followup_review.py --reports`, `check_v16_approval_package.py`, `check_v16_coding_validation.py`, `check_v16_verification2.py --report`, `check_v16_final_package.py`: all pass.
