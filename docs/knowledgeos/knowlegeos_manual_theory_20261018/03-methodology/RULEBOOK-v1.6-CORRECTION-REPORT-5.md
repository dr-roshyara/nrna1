# Rulebook v1.6: fifth correction report

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-03T08:04:21Z: a fifth correction round for V4-1 to V4-8 and the three verification-3 residues only; checks first; one fresh verifier; everything rejected, unresolved or partly resolved goes to the Principal; no further round. **This is not approval**, not synchronisation, not activation. v1.5 remains authoritative; the consolidation of S0651–S0684 continues under v1.5 |
| Corrected | `RULEBOOK-v1.6-DRAFT.md` (rebuilt from `RULEBOOK-v1.5.md`; the same 18 v1.5 lines replaced and declared; the rest verbatim, in order) · `RULEBOOK-v1.6-TRACEABILITY.tsv` (rows changed this round marked "corrected 5:", each citing the decision) · `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` (Status, §1 items 2 and 4, §7, §8 added) · `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md` (two A7 bullets: the reviewer's class; a reason per code) · `checks/check_rulebook_v16_correction4.py` (pinned, relabelled) |
| New records | this report · `RULEBOOK-v1.6-CORRECTION-5-CLOSURE-MATRIX.md` |
| Unchanged | `RULEBOOK-v1.5.md`; `REVIEWER-INSTRUCTIONS.md`; the S0651 test baseline files; verification reports 2–4 (sha256 checked, R19); the X-4 and X-5 text; A6 |
| Checks | `checks/check_rulebook_v16_correction5.py` R1–R20, committed before the corrections (`6d3244b2e`); all 20 pass now |

## 1. What changed

See the closure matrix: one row per finding, with its checks and their strength. Decision item 2 is implemented as a reviewer duty: the raising reviewer gives the class of each finding (§6.4, A7); the Professor's class is supplementary (§6.5); the per-window figure uses the raising reviewer's class and is unavailable before that duty applies at synchronisation. Item 4's disclosure is recorded in open issues §8 for the S0651 test commission.

## 2. Check strength

R3, R10 and R16 are [consistent], and so are the closure-matrix rows for V4-1, V4-6 and V4-7: they test agreement with the rule text or with my owner table, not that the rule is right. **These claims stay unverified until the verifier confirms them.** The [exact] checks test wording; none shows that a rule works in use.

## 3. Check defects (my own, in the RED script, corrected before GREEN)

- **R7** read a `rule` column the traceability table does not have; it now reads `change`. No claim changed.
- **R15** at first counted status marks carried from v1.5 and the "(v1.6: …)" tags as undefined; it is now scoped to v1.6's own lines, and the header defines "(added …)" and the plural forms. This narrows the check; v1.5's own marks are outside the round.
- **R16** split owner lists at every comma and so read parts of role names as roles; the parser now splits owner items correctly and knows "the editor" and "a separately commissioned second coder". No owner text was changed to make it pass.

## 4. Earlier checks

`check_rulebook_v16_correction4.py` now reads the text at `8f346e6e5`, the text verification 4 read (V4-6), with its labels corrected. Every earlier v1.6 check script is run before commit; any that breaks is pinned or superseded with a stated reason in this section's addendum.

**Addendum (run before commit):** two earlier checks failed only because this round changed, by authority, the text they read. Each is pinned with a note in its script:
- round 3's **N7**: its header half now reads the frozen baseline, which holds the third-round header it tested (the live header names "correction reports 2 to 5"; R7 tests it);
- submission 4's **S8**: it now tests that nothing changed between verification 4 (`8f346e6e5`) and the submission commit (`ab95d585a`).

Every earlier check script passes after these pins.

## 5. Open

One fresh verifier, neither verifier 3 nor verifier 4 nor the editor. Whatever it rejects, leaves open or resolves in part goes to the Principal; the GE closes nothing. After the verification: the fifth-round submission, then synchronisation preparation as separate proposal files, checks first, nothing applied; then stop.
