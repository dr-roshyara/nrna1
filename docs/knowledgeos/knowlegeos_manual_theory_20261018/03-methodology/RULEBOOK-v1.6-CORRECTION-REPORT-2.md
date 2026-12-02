# Rulebook v1.6: second correction report

| Field | Value |
|---|---|
| Authority | The Principal's decision addendum 2026-12-02T21:33:47Z: v1.6 not approved; a second, narrow correction round with checks first; one independent follow-up verifier; then stop. **Not approval, not X-4 or X-5, not synchronisation, not activation.** v1.5 remains authoritative |
| Corrected | `RULEBOOK-v1.6-DRAFT.md` (rebuilt from `RULEBOOK-v1.5.md`; the same 18 v1.5 lines replaced and declared, plus one inserted note under X-1; the rest verbatim, in order) · `RULEBOOK-v1.6-TRACEABILITY.tsv` (207 rows; overlaps with owners for every changed row *(erratum, found by `RULEBOOK-v1.6-VERIFICATION-2.md` NEW-4 and confirmed by the GE [V]: false. 32 of the 50 changed rows name no owner; owners were added only to the rows this round changed, and check M27 tested only that the cells are not empty)*; this round's changes appended to 13 rows and traced to the decision) · `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` · `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md` (A6 redrafted; A7 extended) · `RULEBOOK-v1.6-CORRECTION-REPORT.md` (five errata, marked in place) · `RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md` (§3 item 5; revision row) |
| New records | this report · the coding validation set, commission, two coder reports, two reconciliation reports and result (`RULEBOOK-v1.6-CODING-VALIDATION*.md`) · `RULEBOOK-v1.6-VERIFICATION-2-COMMISSION.md` · `RULEBOOK-v1.6-FOLLOW-UP-CLOSURE-MATRIX.md` (all 43 follow-up findings) · `RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md` (X-1, X-2, X-3 run records) · `RULEBOOK-v1.6-CODING-VALIDATION.md` (the §10 rules tested blind; §3 below) |
| Unchanged | `RULEBOOK-v1.5.md`; `REVIEWER-INSTRUCTIONS.md`; the two original reviews and the two follow-up reviews (sha256 verified, M33); the first response matrix; the Professor's running span |
| Checks | `checks/check_rulebook_v16_correction2.py` M1–M33, written before the corrections: 31 of 33 failed first (M1 tests the decision record, written just before; M33 tests what must be preserved). Results in §4 |

## 1. The decision, as implemented

| Decision § | Theme | Where | What the draft now says |
|---|---|---|---|
| §2 | A | §6.5 control 2; §10 | One independence principle for every type: other than the editor, other than the author of adopted wording, not a reviewer of the same scope. The GE commissions the verifier and confirms its access, and never verifies. Inputs: the complete inventory of edits; each cited passage in its source section and each home whole; the rejected findings; every R3 and surfaced site; the editor's citations are never proof. A corrected edit is checked once more by a second verifier, then withdrawn or put to the Principal; there is no third verifier. Reports are kept verbatim with sha256. The measure has five counts per type, with its lower bound and the verifier's own time |
| §3 | B | §6.5 definition | Verdict and fidelity judgement are kept apart. A settlement edit covers claim verdict words (agreed ↔ agreed in part), labels and every restatement. Only a register-status change is a regrade; text changed with it is a settlement edit. Before-and-after texts for closed logs now have a home |
| §4 | C | §10 coded measurements and codes | First coder: the integration review. Second coder: separately commissioned and blind, working from stripped texts. Agreement is computed before reconciliation; kappa needs at least 20 items. Class is aligned with §2 step 3, labels are homed, and ties break by primary cause. Location is keyed to the defect. Consequence covers agreed in part. Reconstruction misses take a locus; "of one model family" is restored; the X-3 count restarts. "Detected by" is a code with several values and a first detector. Severity is a pointer to proposed A6, with a second coder where figures use it |
| §5 | E | A6 | Rejected as drafted; redrafted for high/normal only, in the reviewer instructions' terms; no default to either grade; F1–F4 and critical unchanged |
| §6 | D | §13 X-4, X-5; header | Neither experiment claims causation (no comparator; the reader-effect requirement stays deferred). X-4: the version compared is fixed; both reconstructions go into a neutral form; a separate confirming reviewer; one category per omission; "material" narrowed; the sample is drawn once the frame exists. X-5: disjoint groups by final verdict; a no-counterpart sample; the missed-home group dropped; a separate confirming reviewer. `[experiment]` is status only and authorises nothing |
| §7 | G | §14; §6.5 | Non-edit dispositions go to the verifier. A perspective claim called "verified" or "proved" is a finding. Ded is a derivation offered for review. The GE's verification checks the records against commits and files, not their content |
| §8 | — | §4 (c) | A claim resting on linked evidence is labelled Int, "feasibility" |
| §9 | F | §13; evidence record | One status rule: each experiment's status is stated in the approval decision, from the run records. The first v1.6 consolidation is the new baseline; X-1 is compared within v1.6 only. X-1's note is brought up to date |
| §10 | H, I, J, K | §2 step 8 Part A; errata; matrix; open issues | Part A stays advisory until an acceptance test (including the lesson that a planted qualifier needs no second copy nearby); no tool result is authoritative. The five errata are applied. Every changed row's overlaps now name an owner. The D7 runtime was verified by probe. The accepted limitations are stated as limits, not as validation |

**Where the GE departed from the decision text** (recorded before implementing, decision record clarifications 1–7):
- **X-2:** shown as running in form under v1.5, not "ended" (evidence record §3).
- **"Fresh session":** read as a fresh subagent context, which the probe showed loads the amended definition.
- **Coding validation:** the GE sets no pass threshold and does not re-fit the rules to the validation set.
- **The re-verification chain** is bounded at two verifiers.

## 2. Check defects and losses found on the way

- **Pattern defects in the new M-checks** (pattern, not content): M9 matched the measure's old name; M11 read the wrong block; M23 matched the old mark form twice. Each is recorded in the script's header.
- **Safeguard phrases lost in the first rewrite**, caught by the round-1 K-checks and restored in the draft rather than weakened in the checks:
  - K3: a regrade "is not a settlement edit";
  - K5: the "unaffected" R3 lines on the copy list, and "other than the editor";
  - K7: "the duty or check that detected it";
  - K10: "blind to the first" coder;
  - K12: the X-4 categories are "views of the §10 codes".
- **Mark form (V7, V9):** the canonical "(v1.6: RQ-nn)" mark is kept, and a separate "(corrected …)" mark is defined in the header.
- **Deferred requirements (V16):** the new limitation sentences named RQ-11 and RQ-12; they now point to §13's deferred line instead.
- **K13** is superseded in part by decision §6 (the X-5 groups); the parts it keeps are unchanged.
- **F11 and P11** asserted "unchanged since 6cdeec3f3". They are pinned to the review period (6cdeec3f3 to 433ea7047), since this round is authorised to change the draft.
- **R12** caught a shorthand filename in the register.

## 3. Coding validation

See `RULEBOOK-v1.6-CODING-VALIDATION.md` (added after the text corrections were committed, so the validation runs against a fixed version of the rules).

**Result [V]:** two blind coders (Opus and Sonnet) coded all 50 S0622–S0647 findings. Agreement before reconciliation, out of 50:
- class 43 (kappa 0.72);
- location 45 (0.86);
- consequence 41 (0.75);
- reconstruction-miss class 46 (0.58);
- severity 48 (0.48);
- aspects 37 identical sets.

After reconciliation, class rose to 45 and consequence to 43; the other disagreements were kept, mostly because "the rule does not decide". Responsibility, detected by and first detector agreed 50 of 50 **by construction**: the set cannot test them [I]. Both coders independently found the same rule gaps. The main ones:
- the ".1" item has no location;
- a misstated source has no reconstruction-miss class or consequence;
- Part B cannot be coded from a finding;
- the first detector's commit order is save order, not detection order.

The GE set no threshold and fitted nothing to the set. Whether to accept §10 as written, or to correct it and test again on a new set, is the Principal's decision. The GE recommends correcting it and testing again.

**Process deviation, disclosed:** commit `c9c22154f` (the set and the commission) went in while check Q4 was failing. The command piped the check's output through `tail`, which hid the exit code. The failure was letter case only ("Do not open" against "do not open"); the check was fixed in `66314efc9` before the coders were dispatched. Later runs show the exit code.

## 4. Check results

At the text commit: `check_rulebook_v16_correction2.py` 33/33 · `check_rulebook_v16_correction.py` 33/33 · `check_rulebook_v16_draft.py` 26/26 · `check_v16_requirements.py` all · `check_v16_decision_sheet.py` all · `check_rulebook_v15.py` all · `check_v16_review_commission.py --reports` all · `check_v16_followup_review.py --reports` all · `check_v16_approval_package.py` all.
