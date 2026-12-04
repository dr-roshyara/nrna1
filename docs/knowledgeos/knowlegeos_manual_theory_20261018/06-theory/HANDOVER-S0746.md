# Handover to the next session (from S0746)

*2026-12-04 (UTC), the Professor (the fresh session for window C203, X-1), after C203's settlement commit `1d9c90d16`. Rulebook v1.7. This file decides nothing: where it differs from the decision record, Rulebook v1.7 (`03-methodology/RULEBOOK-v1.7.md`), `REVIEWER-INSTRUCTIONS.md` or the settlement records, those win.*

## 1. Where the book stands

- **Reading position:** S0745 (closed `full`). Next in order: S0746, by `close_source.py --position`. S0742 has no corpus row and was passed.
- **Gate:** 20 of 25 read in order since the last settled consolidation (S0723); 5 remain before the consolidation gate.
- **Window C203** (S0737–S0741, S0743–S0745; §8.197): **settled** `1d9c90d16`.
  - The draft was `37336753a`.
  - W1 (Opus) raised 15 findings, 3 high, all accepted.
  - V1 (Sonnet, one verifier) judged 42 rows: 28 faithful, 14 in part, 0 not faithful.
  - V1's fixes F1–F8 and §7(c) were applied. The GE's checks `check_c203_v1_fixes.py` (`2a29ad16c`, 21/21) and `check_c203_settled_status.py` (`acae20165`, 4/4) both passed.
  - Records are in `manuscript/review/C203-S0737-S0745/`.
- **Copies counted once:** S0738 (S0737 with a heading line) and S0745's second analysis (L240–406 = L72–238). S0741's identical copy F0432 was not opened.
- **No new concept;** the register is unchanged. T8-12 received input only (the Knower's ideal I_N and the complete ideal I*; the fork "partial against complete normative reference" is in §8.197.4). `chapter_08/TODO.md` is unchanged.

## 2. Open for the Principal (not ruled on; SETTLEMENT §7, §10)

1. **Deviations:**
   - The Professor's refused glob command at settlement (STAGE-EVENTS 23:17:18Z). It was not run and nothing was read through it.
   - W1's refused glob command.
   - W1's reading beyond its brief (C196–C201 and the consolidation's settlements, by grep and extract).
   - V1's own deviations: a relative path, paths built from a shell variable, and one mistyped path that opened nothing.
   - The GE reports these deviations to the Principal.
2. **V1's E-31:** V1's in-part list names E-31, while its table row judges it faithful.
3. **"new roles" at §8.197.4** (E-29): V1's F4 changed the first example's "roles" to "dimensions" at three sites and gave no fix here.
4. **The C203 change-log row's W1-01 summary** still lacks F2's modal ("possibly"); V1 judged that row faithful.
5. **W1's MISSING count:** V1 counts 14 (or 13) MISSING marks in W1's Appendix A, against W1's stated 12.

## 3. Order of work as run at C203 (Rulebook v1.7 §3, §6.5)

W10 → read whole, in order (`close_source.py --start`, close `full`) → similarity (K9) and `diff` for copies → draft (.1–.6) → `window_checks.py`, `section_quote_check.py` → draft commit before step 1 (K8) → W1 step 1, the blind inventory (saved verbatim with sha256) → step 2, with `--extra-questions` for git reliance → settlement:
- dispositions after reading each named line;
- single editor edits;
- the change record;
- `SETTLEMENT-DIFF.txt` from copies taken before the first edit;
- R3;
- the checks rerun.

Then:
- the GE's scope check, then V1;
- the GE's fix-string check committed RED, then the fixes;
- the GE's settled-status check committed RED, then the status lines;
- one settlement commit, then this handover.

## 4. For the next session

- Per the standing decision of 2026-12-04T07:29:14Z, the next window starts in a **fresh session**.
- Start from this file, `manuscript/review/CARRY-TO-S0724-ONWARD.md` and C203's `SETTLEMENT.md` and `WINDOW-NOTES.md`.
- Size the window from S0746 with `close_source.py --window … --x7` (at most 8 sources). Only 5 sources remain before the gate, so the next window may reach it.
- **Access, as at C203:**
  - every file is named by its full path, with no glob even in a helper command;
  - no git history;
  - `02-FILES.jsonl` is opened only by tools;
  - the six never-open S-IDs stay closed.
- Uncommitted by design: `tmp/corpus-reading/START-TIMES.tsv` and the shared session log.
