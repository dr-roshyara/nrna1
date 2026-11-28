# Items carried to the consolidation S0428–S0452 (the Professor's list)

*Started 2026-11-28. Items the Professor owes at or before that consolidation. This is not the consolidation's scope, which is built from the settled window records (K8) and prepared with the Governance Engineer (K1).*

| # | Item | Source | State |
|---|---|---|---|
| 1 | **C97 W-04: verify whether it was applied, and on what evidence** (the Principal, 2026-11-28; not presumed defective). **Check of 2026-11-28 (the Professor; to be confirmed at the consolidation):** *Applied, on evidence:* W-04's correction asked that (A)'s eight questions be mapped one by one as answered / partly answered / absent / open; §8.90.3 L69–76 does so, and C97's SETTLEMENT L25 records "eight questions mapped (G8 checked)". "Absent" for questions 1 and 4 is one of the four outcomes W-04 named, so it is not by itself a departure. *Linked, on evidence:* (B)'s "What was rejected? Why?" and "epistemic memory" (§8.90.3 L77) are linked to G8's refusal reasons (returned, not recorded) and to entries "accepted and shown but not counted"; the line was restated at the consolidation S0353–S0377 (F-01). *Not found in the line:* a citation of §9.18.4 ("retraction does not delete"). *Uncertain:* whether "the causes shown since v22" (W-04's wording) is met by "accepted and shown but not counted"; the reference v22 was not traced in this check. **Outcome so far:** applied in its main correction; one requested link (§9.18.4) not present; one link of uncertain match. | C97 `REVIEW-REPORT.md` W-04; C97 `SETTLEMENT.md` L25; §8.90.3 L69–77; consolidation S0353–S0377 `SETTLEMENT.md` F-01 | **verified; completed with an R3 note at §8.90.3 L77 before the consolidation (v22 = the model version whose entries show their cause, §9.18 L122; the §9.18.4 link added via L120); for the consolidation's check**; checked by the consolidation and settled (C-12, §8.90 L77 restated: "corresponds in part") |
| 2 | D-4 (C3 pass): "not built" has two senses; qualified forms used in new text from C120; settled lines not swept without a commission | `CONSOLIDATION-S0403-S0427/SETTLEMENT.md` (C3 note) | carried to `CARRY-TO-S0453-S0477.md` item 2 (open; E's third sense recorded there) |
| 3 | K5 / C2 stage-timing report for the first 10 windows (C118–C127) | WORKING-INSTRUCTIONS K5 | **done**: K5 report at the consolidation (156 window findings; K5 attribution in SETTLEMENT §3) |
| 4 | **B-05, answered by the Rulebook** (the Principal, 2026-11-28): Rulebook v1.4's verdict-status rule (L119) already decides it: INVALID means a demonstrated defect; a concept whose only fault is missing support or unverifiability is PROVISIONAL. Apply chapter by chapter with the rotation: **the rows homed in Ch. 0–1** (rotated at S0403–S0427), including CON-0012, CON-0025, CON-0028 and CON-0054, are re-graded with a note on each **at the latest at this consolidation**; rows in other chapters at their next rotation; refuted readings such as CON-0266 stay INVALID. *The Professor's note:* the question should not have been put; the rule was in force (Rulebook L119). | the Principal; Rulebook v1.4 L119 | **done**: re-graded before the consolidation; checked by reviewer C and settled (SETTLEMENT §2) |
| 5 | D-05 as clarified: P-field outcomes per field of Req's core; an excess field (none of read, required or genuinely open) reported, never deleted or relabelled; removal is the Principal's | §9.22.6 | in progress; D-05 progress note restated per window (D-01, §9.22 L161); carried to `CARRY-TO-S0453-S0477.md` item 4 |

## Item 4, preliminary classification (the Professor, 2026-11-28; final re-grade at the consolidation, each with a note)

*Rule (Rulebook v1.4 L119, as the Principal directed on 2026-11-28): INVALID = a demonstrated defect; a concept whose only fault is missing support = PROVISIONAL. "Unverifiable" counts as missing support **only where the row's basis shows no support was found**; otherwise the row is assessed on its basis and the reasoning recorded. An application of an existing rule, not a blanket re-grade. Rows homed in Ch. 0–1 with status INVALID, judged on their recorded basis:*

| Row | Recorded fault | Preliminary |
|---|---|---|
| CON-0012 decision-readiness | unsupported (no governing record; an unsampled generalization); support found: S0017's own term, S0023 one instance | reassess on its basis; PROVISIONAL if the only fault is missing support |
| CON-0028 KnowledgeOS (product) | not verifiable in scope; but support was found (the charter quoted by S0019, L42) | reassess on its basis (not automatically PROVISIONAL) |
| CON-0054 genesis (gap) | support fails (n = 1; classified differently by two sources) | → PROVISIONAL |
| CON-0024 mission vs constraint | one case, no counterexample attempt; a tension (not shown as a contradiction) | → PROVISIONAL, likely; check the tension |
| CON-0025 enacted mission | no ratification record; unverified artifacts; **and** a conflict with CON-0027's purpose | reassess: stays INVALID only if the conflict is a demonstrated inconsistency |
| CON-0084 runtime adapter | not instantiated, redundant at n = 1, refutation deferred; senses separated | reassess: likely PROVISIONAL |
| CON-0017 provenance; CON-0020 evidential progression | basis names no failing check (CON-0017) or a counterexample answered by a restatement (CON-0020) | reassess from the row's history |
| CON-0015, 0018, 0021, 0022, 0023, 0027, 0033, 0044, 0051 | definition fails, several senses, counterexample, or consistency fails | stay INVALID (demonstrated defects) |
| CON-0266 | refuted in the book | stays INVALID |

## 6. Source similarity (the Principal's instruction, 2026-11-28)

"From the next window, record for each source its highest text similarity to an earlier-read source (by a tool, as a percentage, naming that source). Measurement only; reading and review are unchanged. Report the distribution at the S0428–S0452 consolidation."

- **Tool:** `tmp/tools/source_similarity.py` (word 5-shingle containment of the source in each earlier-read source, as a percentage; Jaccard alongside; every file checked against CORPUS-ALLOWED.tsv and the deny list before opening). Validation run (not a record): S0405 → 38.0% in S0397, the edited merge §8.106 found by comparison; S0439 → 2.6% in S0428.
- **Record:** `tmp/corpus-reading/SOURCE-SIMILARITY.tsv`, one row per source, run at each source's close, from window C123 (S0441) onward. Kept outside the review folders; reading, drafting and review unchanged.
- **Due at the consolidation:** the distribution over S0441–S0452 (C122's S0440 was drafted before the instruction and is not recorded; it can be added on request).
