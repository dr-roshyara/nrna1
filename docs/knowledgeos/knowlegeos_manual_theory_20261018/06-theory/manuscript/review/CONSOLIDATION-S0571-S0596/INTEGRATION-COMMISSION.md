# Consolidation S0571–S0596: integration review (commission)

*2026-12-01. Rulebook v1.4 §12. Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md` (K12, the qualifier check, among them). You are the integration reviewer. Reviewers A, B, C, C2, D, D2, G and H reviewed the frozen copy independently; their reports are in this folder. C and C2 had the same commission on different models, as had D and D2 (the Principal, L-3 (b)); neither saw the other's report.*

## Files you may open: only these
- In this folder: `REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `C3-TERMS.tsv`, `REPORT-A.md`, `REPORT-B.md`, `REPORT-C.md`, `REPORT-C2.md`, `REPORT-D.md`, `REPORT-D2.md`, `REPORT-G.md`, `REPORT-H.md`, and this file.
- `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (the role criteria); `06-theory/manuscript/review/CARRY-TO-S0571-S0595.md`.
- The window inventories: `../C157-S0571-S0574/STEP1-INVENTORY.md`, `../C158-S0575-S0577/STEP1-INVENTORY.md`, `../C159-S0578-S0582/STEP1-INVENTORY.md`, `../C160-S0583-S0586/STEP1-INVENTORY.md` (inventory A), `../C160-S0583-S0586/STEP1-INVENTORY-B.md`, `../C160-S0583-S0586/SHA256-STEP1-B.txt`, `../C160-S0583-S0586/BRIEF-W-STEP1-B.md`, `../C161-S0587-S0596/STEP1-INVENTORY-W1.md`, `../C161-S0587-S0596/STEP1-INVENTORY-W2.md`.
- For the additional checks below, in each of `../C157-S0571-S0574/`, `../C158-S0575-S0577/`, `../C159-S0578-S0582/`, `../C160-S0583-S0586/` and `../C161-S0587-S0596/`: `WINDOW-NOTES.md`, `STAGE-EVENTS.tsv` and `SETTLEMENT.md`; and `../C157-S0571-S0574/REVIEW-REPORT.md`, `../C160-S0583-S0586/REVIEW-REPORT.md`, `../C161-S0587-S0596/REVIEW-REPORT-W1.md`; and `06-theory/HANDOVER-S0571.md` (its corrected order of work).
- Nothing else in those folders; nothing in `00-access/`.

## Tasks (verify and integrate; do not start another full review)
1. **Each finding:** check it against the copy and the cited sources; **confirmed / rejected / modified**, with severity. Merge duplicates, including findings of G and H that duplicate findings of A–D2.
2. **The paired reviews of §8.151–§8.155 (L-3 (b)):** for each section, list the confirmed findings made by both reviewers of the pair, by the first only, and by the second only; where the two reviewers' verdicts on the same text differ, resolve the difference with a reason. Report the counts per section and per severity. Do not weigh one model above the other; judge each finding on the copy and the sources.
3. **R3, every line:** for each confirmed correction, give **each inbound line** a disposition: stays true / needs the same change / needs a different change (say which) / not affected. Where the tool cannot resolve a target, search the copy and say so.
4. **References to missing claims** (REVIEWER-NOTE item 7): content missing or pointer stale, before confirming a remedy.
5. **Conflicts between reviewers:** resolve each with a reason, including pairs of corrections that touch the same text.
6. **Defects in the rotated chapters (Ch. 0, Ch. 1):** list the confirmed ones; add any new defect you find while checking; the concept verdicts of A and B confirmed or not.
7. **The qualifier check (K12):** tally every reviewer's dispositions of the tool's flags (confirmed / false alarm) per reviewer and in total, and state the false-alarm rate as a count over flags disposed; list every Part B "outside" finding confirmed; note any dropped qualifier found by hand in an index row or map line that the tool did not flag.
8. **The checklist (REVIEWER-NOTE item 11):** count the confirmed findings of the classes *missed existing home* and *overstated lineage*, by section; for each, confirm the settled home or the lineage evidence.
9. **The provisional form (§8.151–§8.155; SCOPE §2.1):** the reviewers' verdicts on the reconstruction subsections and on any loss of theory by the form, confirmed or not.
10. **The carried item 3** (reviewer H): each of H's findings confirmed or not, checked on the copy and the sources.
11. **Per-finding fields for §8.151–§8.155** (SCOPE §2.8): for each confirmed finding of C, C2, D and D2, confirm or correct the window, the source, the settlement-or-draft classification, the subsection, the class and the role.
12. **Coverage:** any section in scope that no reviewer read in full, any summary statement left unchecked, any concordance line left unjudged, any inventory item left unjudged, any qualified claim without a Part B table. Do not fill the gap.
13. **Access deviations** disclosed by the reviewers: weigh them, do not re-run them. Check a sample of the findings of any reviewer who read outside the copy on the copy, and say whether any rests on such a read.

## Additional checks (this integration only; the Principal, 2026-12-01)
14. **Window-review corrections of four derivations:** check, against the copy, the cited sources and the window review that raised each, that the settled text is right:
    - continuity and scale type: §8.154 C2 (C160 review W-03);
    - "incomparable" measures: §8.151 C3 and its R3 line in §8.152 C1 (C157 review W-05);
    - the truth-label scale and the metric witness: §8.151 C2 (C157 review W-08, W-12);
    - "derived, not stored": §8.155 C1 and .6 (C161 review W1-01, against §9.13 L29–30, L86, L122).
    For each: correct as settled / still wrong (give the text) / overcorrected.
15. **The five K8 deviations (C157–C161):** from each window's `WINDOW-NOTES.md`, `STAGE-EVENTS.tsv` and `SETTLEMENT.md`, and the corrected order in `HANDOVER-S0571.md` (read, draft and commit, then dispatch step 1): is each deviation recorded, with what happened and what it can and cannot affect? Does any draft text that a step-1 inventory could have primed remain unverified against its source? For **C160's second inventory**: does the record show that inventory B was commissioned after the draft was committed, saved by hash without being opened by the Professor (check the file's sha256 against `SHA256-STEP1-B.txt`), and used for step 2, and does `BRIEF-W-STEP1-B.md` keep its reviewer away from inventory A? State what the record establishes and what it cannot establish.
16. **Duplicate dispositions:** (a) S0578 L827–1192 against S0577 L1–366, counted once (§8.153 C2); (b) S0585 L475–946 against L1–472, counted once (§8.154 C2). **For these three corpus files only, and only for this check,** you may check their text line by line (for example with `diff` on the two line ranges), notwithstanding REVIEWER-NOTE item 5; record the command and its result. Are both dispositions right, and does the book anywhere count either copy as a second line?

## Additional rules (the Principal, 2026-11-02 and 2026-11-03; beyond the fixed template)
- **Working instructions in force:** `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; the decision record wins where they differ (REVIEWER-NOTE item 2).
- **Files you may copy to scratch:** none. Run every tool directly on the frozen copy with `--root <copy>`; write tool outputs only to your own scratch directory, named in your dispatch.
- **No globs:** every search, listing or read names its files one by one by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders. A file you may not open, you may not search either.
- **The allowed list** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.

## Starting-context disclosure (D-T1, the Principal)
Open your report with a disclosure of your starting context: the instruction files you were given (for example CLAUDE.md files), the repository state shown to you (git status), any recent commit subjects shown, and any other system prompt or injected text. For each, state whether you used it, and if so where. It changes nothing else in this brief.

## Rules (the Principal)
- A finding is not resolved because code or its checks pass. State what the evidence establishes and what remains unproven.
- Keep verified facts, reported results, interpretations and recommendations apart.
- Edit nothing in the repository. No corpus or book text to any outside service. Do not reproduce any private person's name or any outside author's name; persons named as people in the sources are referred to by role.

## Report
- Tables: findings (ID(s) · verdict · severity · chapter · evidence · correction · window · source · settlement or draft text · subsection · class, the last six for §8.151–§8.155 only); paired reviews (section · both · first only · second only · differences resolved); R3 (correction · inbound line · disposition); conflicts (pair · resolution · reason); rotated-chapter defects and concept verdicts; qualifier check (reviewer · flags · confirmed · false alarms · rate; Part B outside findings; hand-found misses); checklist classes (section · missed home · overstated lineage); carried item 3 (finding · verdict); concordance (term · lines listed · judged · confirmed corrections); the additional checks 14–16 (item · verdict · evidence); coverage gaps.
- A summary of at most 10 lines, and one line on process independence.
- End with every file you opened and every command and search you ran.
- Deliver it once, beginning "CONSOLIDATION S0571–S0596: INTEGRATION REPORT".
