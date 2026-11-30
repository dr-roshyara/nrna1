# Consolidation S0528–S0570: integration review (commission)

*2026-11-30. Rulebook v1.4 §12. Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`. You are the integration reviewer. Reviewers A, B, C, C2, D, D2, G and H reviewed the frozen copy independently; their reports are in this folder. C and C2 had the same commission on different models, as had D and D2 (the Principal, L-3 (b)); neither saw the other's report.*

## Files you may open in this folder: only these
`REVIEWER-NOTE.md` (binding; read first), `SCOPE.md`, `C3-TERMS.tsv`, `C3-TERMS-FOLLOWUP.tsv`, `REPORT-A.md`, `REPORT-B.md`, `REPORT-C.md`, `REPORT-C2.md`, `REPORT-D.md`, `REPORT-D2.md`, `REPORT-G.md`, `REPORT-H.md`, `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (the role criteria), the window inventories SCOPE §2.3 names (`../C150-S0528-S0530/STEP1-INVENTORY.md`, `../C151-S0534-S0553/STEP1-INVENTORY.md`, `../C152-S0554-S0558/STEP1-INVENTORY.md`, `../C153-S0559-S0562/STEP1-INVENTORY.md`, `../C154-S0563-S0564/STEP1-INVENTORY.md`, `../C155-S0565-S0567/STEP1-INVENTORY.md`, `../C156-S0568-S0570/STEP1-INVENTORY.md`; each in its own folder, nothing else in those folders), and this file. Open no other file in this folder, and nothing in `00-access/`.

## Tasks (verify and integrate; do not start another full review)
1. **Each finding:** check it against the copy and the cited sources; **confirmed / rejected / modified**, with severity. Merge duplicates, including findings of G and H that duplicate findings of A–D2.
2. **The paired reviews of §8.144–§8.150 (L-3 (b)):** for each section, list the confirmed findings made by both reviewers of the pair, by the first only, and by the second only; where the two reviewers' verdicts on the same text differ, resolve the difference with a reason. Report the counts per section and per severity. Do not weigh one model above the other; judge each finding on the copy and the sources.
3. **R3, every line:** for each confirmed correction, give **each inbound line** a disposition: stays true / needs the same change / needs a different change (say which) / not affected. Where the tool cannot resolve a target, search the copy and say so.
4. **References to missing claims** (REVIEWER-NOTE item 7): content missing or pointer stale, before confirming a remedy.
5. **Conflicts between reviewers:** resolve each with a reason, including pairs of corrections that touch the same text.
6. **Defects in the rotated chapter (Ch. 10):** list the confirmed ones; add any new defect you find while checking; carry item 7 (reviewer A) confirmed or not.
7. **The provisional form (C152–C156; SCOPE §2.1):** the reviewers' verdicts on the reconstruction subsections and on any loss of theory by the form, confirmed or not.
8. **The carried items** (SCOPE §2.1, items 2, 3 in part, 4 and 10; reviewer H): for each, H's finding confirmed or not, checked on the copy.
9. **Per-finding fields for §8.144–§8.150** (SCOPE §2.8): for each confirmed finding of C, C2, D and D2, confirm or correct the window, the source, the settlement-or-draft classification, the provisional-form marking and the role.
10. **Coverage:** any section in scope that no reviewer read in full, any summary statement left unchecked, any concordance line left unjudged, any inventory item left unjudged. Do not fill the gap.
11. **Access deviations** disclosed by the reviewers: weigh them, do not re-run them. Check a sample of the findings of any reviewer who read outside the copy on the copy, and say whether any rests on such a read.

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
- Tables: findings (ID(s) · verdict · severity · chapter · evidence · correction · window · source · settlement or draft text · provisional form, the last four for §8.144–§8.150 only); paired reviews (section · both · first only · second only · differences resolved); R3 (correction · inbound line · disposition); conflicts (pair · resolution · reason); rotated-chapter defects; carried items (item · verdict); concordance (term · lines listed · judged · confirmed corrections), for both lists; coverage gaps.
- A summary of at most 10 lines, and one line on process independence.
- End with every file you opened and every command and search you ran.
- Deliver it once, beginning "CONSOLIDATION S0528–S0570: INTEGRATION REPORT".
