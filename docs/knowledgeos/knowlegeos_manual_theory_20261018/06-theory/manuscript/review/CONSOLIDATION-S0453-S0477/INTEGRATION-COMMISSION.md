# Consolidation S0453–S0477: integration review (commission)

*2026-11-28. Rulebook v1.4 §12. Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`. You are the integration reviewer. Reviewers A, B, C, D and E reviewed the frozen copy independently; their reports are in this folder.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `C3-TERMS.tsv`, `C3-TERMS-FOLLOWUP.tsv`, `REPORT-A.md`, `REPORT-B.md`, `REPORT-C.md`, `REPORT-D.md`, `REPORT-E.md`, and `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (the role criteria), and this file. Open no other file in this folder, and nothing in `00-access/`.

## Tasks (verify and integrate; do not start another full review)
1. **Each finding:** check it against the copy and the cited sources; **confirmed / rejected / modified**, with severity. Merge duplicates, including findings of D and E that duplicate findings of A–C.
2. **R3, every line:** for each confirmed correction, give **each inbound line** a disposition: stays true / needs the same change / needs a different change (say which) / not affected. Where the tool cannot resolve a target, search the copy and say so.
3. **References to missing claims** (REVIEWER-NOTE item 7): content missing or pointer stale, before confirming a remedy.
4. **Conflicts between reviewers:** resolve each with a reason, including pairs of corrections that touch the same text.
5. **Defects in the rotated chapters (Ch. 4, Ch. 5):** list the confirmed ones; add any new defect you find while checking; the concept verdicts, the proposed statuses for INVALID rows under the verdict-status rule (SCOPE §2.2) and the proposed roles, confirmed or not; the second homes' use.
6. **The carried items** (SCOPE §2.1, items 2–4 and 8–13): for each, the owning reviewer's finding confirmed or not, checked on the copy; for item 1, the follow-up's coverage (lines judged against lines listed).
7. **Per-finding fields for §8.121–§8.131** (SCOPE §2.8): for each confirmed finding of B and C, confirm or correct the window, the source, the settlement-or-draft classification and the role.
8. **Coverage:** any section in scope that no reviewer read in full, any summary statement left unchecked, and any concordance line left unjudged. Do not fill the gap.
9. **Access deviations** disclosed by the reviewers: weigh them, do not re-run them. Check a sample of the findings of any reviewer who read outside the copy on the copy, and say whether any rests on such a read.
10. **The Principal's fact in scope** (SCOPE §2.1, item 13): quote it as the copy records it; say whether the copy records anything beyond it, and what would need a question to the Principal rather than an edit (one sentence, with the options).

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
- Tables: findings (ID(s) · verdict · severity · chapter · evidence · correction · window · source · settlement or draft text, the last three for §8.121–§8.131 only); R3 (correction · inbound line · disposition); conflicts (pair · resolution · reason); rotated-chapter defects; concept verdicts, proposed statuses and roles; carried items (item · verdict); concordance (term · confirmed corrections); coverage gaps.
- A summary of at most 10 lines, and one line on process independence.
- End with every file you opened and every command and search you ran.
- Deliver it once, beginning "CONSOLIDATION S0453–S0477: INTEGRATION REPORT".
