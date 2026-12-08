# Handover to the next session (from S0651)

*2026-12-02, the Professor, at the settlement of the consolidation S0622–S0647. Experiment X-1 continues (the Principal, Q9): the next span is read in a fresh Professor session. This file decides nothing: where it differs from the decision record, Rulebook v1.5 (`03-methodology/RULEBOOK-v1.5.md`), `REVIEWER-INSTRUCTIONS.md` or the settlement records, those win.*

## 1. Where the book stands

- **Reading position:** S0647; **next S0651** (S0648–S0650 are excluded). `close_source.py --position` reports: "consolidation gate: 0 of 25 read in order since the last settled consolidation (S0647)".
- **The consolidation S0622–S0647 is settled:** `manuscript/review/CONSOLIDATION-S0622-S0647/SETTLEMENT.md` (`c212f0fca`). Proposal `0567d6547` approved as written with Q1–Q9; stage 2 in three Parts: `c2885029c` (Ch. 4–5, register, summaries, outline), `3f86bb2e8` (§8.156–§8.171, the "in form" group, the spot-check inputs), `6f6f604ba` (§8.172–§8.179, drafting history moved to WINDOW-NOTES, G/H rows outside the span).
- **Highs corrected:** I48 (§8.178: the intersection "not sufficient for placement [Ded]; whether it is necessary is not shown either way"), B-01 (§5.4 C3, §5.1 L61 carry §1.14.1's C1 qualification), B-02 (§5.3 C2's scope premise an [Int]; CON-0076 unverified).
- **Sections:** §8.1–§8.179 written; the last written §8.179 (C185). Next section §8.180, next window C186.
- **Open with the Principal, not opened:** the candidate fork on S0393's removal (§8.175 C2), the topic on the intersection of regime requirements (§8.178), the fork candidate at THEORY-MAP L268. Evidence bearing on them: SETTLEMENT §2.
- **Carried:** `manuscript/review/CARRY-TO-S0651-ONWARD.md` (13 items).

## 2. Authorisation

The Principal, 2026-12-02 (Q9): "X-1 continues: the next span starts in a fresh session. Reading resumes at S0651 only after this settlement is complete and committed and you have written the handover." Both conditions are met with this file. The next span runs until the next consolidation gate (25 allowed sources read in order after S0647, excluded files not counted), then writes its handover and stops. Not authorised (unchanged): v1.5 changes, v1.6 drafting, R-INT-01, or any widening of the research scope.

## 3. Order of work (Rulebook v1.5 §3)

As HANDOVER-S0622 §3 and HANDOVER-S0648 §3: W10 → read (start, then close) → earlier-use search → draft → checks (window_checks, and a house-form anchor check against each cited source) → commit the draft with a draft event → step-1 brief and blind inventory → step-2 brief only after the previous window settles (W9) → settle (verify every finding against the source and the home, apply, R3, X-2 rows, CHECK-REPORT-SETTLEMENT, SETTLEMENT.md, commit). Correct `window_briefs.py` output by hand and record each correction (the Principal, item 10 of the S0622–S0647 opening instruction).

## 4. Rules that changed or were clarified at this settlement

- **Exclusion:** only the files listed in `EXCLUDED-CORPUS.tsv` at the lane root are excluded (the unread files of `reviews/kernel/session1/` and `session2/`, and every file under `reviews/synthesis/`). The ID spans "S0648–S1332" and "S1070–S2607" are not ranges of exclusion; S0651, S0889, S0916 and S1524 are ordinary allowed sources (SETTLEMENT §3). `close_source.py` and `window_briefs.py` refuse the listed files.
- **X-2** continues unchanged in form (Q8).
- **Drafting history** (draft hashes, "not cited then", W10 deviations, "withdrawn/moved at review") belongs in WINDOW-NOTES, not in a section's status line or its .2; status lines take the form `Status: **settled** (review C1nn, <W-ranges>; review/C1nn-…/SETTLEMENT.md).` (I23, re-found after its first removal.)

## 5. Lessons for drafting (from this consolidation)

- **A [Ded] concludes only what its premises reach:** an only-if premise yields "not sufficient", never "not necessary" (I48); write premise (iv)-style conditions into the header, .6 and summary, not only the title (I39).
- **Carry a home's qualifier with it** wherever the home is restated: "in form" (§8.144 C2, I26: 17 lines), "where the reference is time-indexed" (I31), "for a named purpose" (I8), a caveat (I49), "compatible, not neutral" (I36).
- **Index rows, map lines and summaries drop qualifiers more than claims do;** the qualifier tool does not see them (about 45 hand-found drops, 3 tool-confirmed). Re-read each against its claim header.
- **"What does not hold" needs a derivation that reaches it;** a source's own conditional or hedge ("If that is possible", "Possibly") is a limitation, not a refutation (I5, I15, I29).
- **A window settlement that edits a citation is the most error-prone text** (17 defects, 0 caught by X-2 rows). Re-read the home's exact line before writing the row.
- **Check reconstruction against the source's own reconciliations and conditions** (spot-check B5, B7, C1, C4).

## 6. Pending with the Principal or the Governance Engineer

- **The Principal:** the fork, topic and L268 fork candidate (§1); the reading of SETTLEMENT §3; X-1's continuation at the next gate.
- **The Governance Engineer:** carry items 2, 3, 9 (qualifier tool, X-2 evaluation, A-23, quote-tool and brief-tool gaps), and HANDOVER-S0648 §4 findings 1–8.
- **Administration:** stage-2 deviations are listed in SETTLEMENT §1; the Professor's SCOPE §2.4 wording error in SETTLEMENT §3; D2's `cmp` and undisclosed read in SETTLEMENT §1 (proposal §9).

## 7. Files and rules

As HANDOVER-S0622 §7 and HANDOVER-S0648 §7: the never-open list; no git history beyond `git rev-parse --short HEAD`; own paths only, staged by name; neutral commit subjects ending "(no story applies)", with the co-author line; START-TIMES.tsv and the shared session log stay uncommitted. Hand-backs are saved verbatim with `tmp/tools/save_handback.py` from the session's `subagents/` transcripts, with the hand-back's full opening line as the marker.
