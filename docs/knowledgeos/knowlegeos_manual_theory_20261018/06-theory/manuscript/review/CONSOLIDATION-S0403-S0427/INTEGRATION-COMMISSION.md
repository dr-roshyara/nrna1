# Consolidation S0403–S0427: integration review (commission)

*2026-11-27. Rulebook v1.4 §12. Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`. You are the integration reviewer. Reviewers A, B, C and D reviewed the frozen copy independently; their reports are in this folder.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `REPORT-A.md`, `REPORT-B.md`, `REPORT-C.md`, `REPORT-D.md`, and `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (the role criteria), and this file. Open no other file in this folder, and nothing in `00-access/`.

## Tasks (verify and integrate; do not start another full review)
1. **Each finding:** check it against the copy and the cited sources; **confirmed / rejected / modified**, with severity. Merge duplicates.
2. **R3, every line:** for each confirmed correction, give **each inbound line** a disposition: stays true / needs the same change / needs a different change (say which) / not affected.
3. **References to missing claims** (REVIEWER-NOTE item 7): content missing or pointer stale, before confirming a remedy.
4. **Conflicts between reviewers:** resolve each with a reason, including pairs of corrections that touch the same text.
5. **The W-01 repair (SCOPE §2.2):** compare reviewer C's and reviewer D's rebuilt lists with each other and with W's list: the union, the lines only one reviewer found, the lines classified differently, and **the lines W's list missed**. Check every disputed line on the copy. Give one final list, each line with its class and its correction, including §8.104 C3's classes.
6. **Defects in the rotated chapters (Ch. 0, Ch. 1):** list the confirmed ones by reviewer; add any new defect you find while checking; the concept verdicts and proposed roles (SCOPE §2.3), confirmed or not.
7. **Per-finding fields for §8.106–§8.111** (SCOPE §2.8): for each confirmed finding of C and D, confirm or correct the window, the source, the settlement-or-draft classification and the role.
8. **Coverage:** any section in scope that no reviewer read in full, and any summary statement left unchecked. Do not fill the gap.
9. **Access deviations** disclosed by the reviewers: weigh them, do not re-run them.
10. **Decisions in scope:** for each finding about the 2026-11-27 decision passages (§9.22, RESEARCH-PURPOSE), quote the decision as the copy records it; say what it decides, what the copy treats as decided beyond it, and what needs a question to the Principal rather than an edit (one sentence, with options). The same for CON-0236 and §8.14 C2 (SCOPE §2.2).

## Additional rules (the Principal, 2026-11-02 and 2026-11-03; beyond the fixed template)
- **Working instructions in force:** `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; the decision record wins where they differ (REVIEWER-NOTE item 2).
- **Files you may copy to scratch:** none. Run every tool directly on the frozen copy with `--root <copy>`; write tool outputs only to your own scratch directory, named in your dispatch.
- **No globs:** every search, listing or read names its files one by one by full path; no wildcard (`*`, `?`, `[...]`), no recursive search (`grep -r`, `find`), and no directory listing over corpus or book folders. A file you may not open, you may not search either.
- **The allowed list** is `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Locate sources only through it.

## Rules (the Principal)
- A finding is not resolved because code or its checks pass. State what the evidence establishes and what remains unproven.
- Keep verified facts, reported results, interpretations and recommendations apart.
- Edit nothing in the repository. No corpus or book text to any outside service. Do not reproduce any private person's name or any outside author's name; persons named as people in the sources are referred to by role.

## Report
- Tables: findings (ID(s) · verdict · severity · chapter · evidence · correction · window · source · settlement or draft text, the last three for §8.106–§8.111 only); R3 (correction · inbound line · disposition); conflicts (pair · resolution · reason); rotated-chapter defects; concept verdicts and roles; **the W-01 final list** (line · class · correction · found by C / D / W); coverage gaps.
- A summary of at most 10 lines, and one line on process independence.
- End with every file you opened and every command and search you ran.
- Deliver it once, beginning "CONSOLIDATION S0403–S0427: INTEGRATION REPORT".
