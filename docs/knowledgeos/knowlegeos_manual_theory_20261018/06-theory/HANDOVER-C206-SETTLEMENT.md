# Handover to the next session (C206, at its settlement)

*2026-12-05 (UTC), the Professor (session nrna1-43), window C206 (S0763–S0767; §8.200). Written at a clean point chosen by the Professor under the Principal's addendum 2026-12-05T20:12:41Z (b), "Professor decides", for capacity: this session's context is spent by the five full reads, the homes and the two W1 reports. Under 20:05:41Z the work does not stop: the next Professor session continues from here without a pause. The GE (nrna1-ba) continues. This file decides nothing: where it differs from the decision record, Rulebook v1.7, `REVIEWER-INSTRUCTIONS.md` or the window records, those govern. The file is named for the window's settlement, not for the next source, because C206 is not settled.*

## 1. Where C206 stands

- **Scope** S0763–S0767, 5 sources, 5,242 lines; `close_source.py --window … --x7` WITHIN; confirmed by the GE before reading. W10 written before S0763 was started.
- **Read:** all five read whole and closed `full`. Position S0767; next in order S0768. **Gate: 11 of 30** (`close_source.py --position`).
- **Draft:** `chapter_08/08.200-an-order-of-questions-an-observation-act-an-observation-of-the-knower-proposed-and-zero-a-capability-of-known-boundaries.md`, index row (after row 214, see W1-13 (a)), map line after C205's; committed as the draft before step 1.
- **W1 (opus):** step 1 blind, saved `STEP1-INVENTORY-W1.md` (sha256 `af404c58cfdf…`); step 2 saved `REVIEW-REPORT-W1.md` (sha256 `958daf75013d…`, `SHA256-REVIEW-W1.txt`). **13 findings: 2 high (W1-01 projection, W1-02 Zero and the gap operator), 11 normal; R 2, N 11; no question for the Principal.** W1 confirms §8.200 relies on nothing from git (its Appendix D).
- **Not done:** the settlement. No finding has been dispositioned; no settlement edit has been made; **no before-copy has been taken**.

## 2. What the next Professor session does

1. Read: this file; `review/C206-S0763-S0767/` (W10, WINDOW-NOTES with its appended note, STAGE-EVENTS, CHECK-REPORT, STEP1-INVENTORY-W1, REVIEW-REPORT-W1, EXTRA-QUESTIONS-STEP2); §8.200; the five sources only at the lines the findings name; and C205's `SETTLEMENT.md` as the form.
2. **Take a before-copy of every file before the first settlement edit** (§8.200, `08.00-index.md`, `THEORY-MAP.md`, W10, WINDOW-NOTES, the change log), in the session scratchpad, by literal full path. C205 did not; C204 did.
3. Check each finding against the lines and homes it names before accepting. In particular, **read before ruling:**
   - W1-01: §8.195 C2 (whether it keeps subset and projection apart, and S0728's D_t ⊆ D* with K_t = L(O, C, t, D_t)), and §8.197 C1's ObservedState ⊆ PossibleState; S0764 L633–643, L706–738.
   - W1-02: §5.4 C2 (a count "can settle eligibility", criticality, Zero-blocking) and CON-0080's register row; the Z2/Z3 distinction; S0766 L287, S0767 L863–895.
   - W1-04: carry item 17, E10 cited with its status (CON-0083, provisional).
4. Settle in C205's form: `SETTLEMENT.md` with dispositions, change record, non-edit dispositions, R3 (`inbound_citations.py`), checks rerun (`window_checks.py`, `section_quote_check.py`), measures, deviations; `SETTLEMENT-DIFF.txt` from the before-copies; append the change-log row; STAGE-EVENTS rows. Then hand to the GE for V1. **No fix after V1 and no settled status line until the GE has saved V1's report and committed its checks RED.**
5. Then continue with the window from S0768 (S0768 alone is 1,111 lines; probe with `close_source.py --window … --x7`), until the consolidation due at 30, and under 19:59:31Z–20:12:41Z until 100 sources read from S0763 or an earlier change the Professor chooses, each with a handover.

## 3. Open for the Principal or recorded (not ruled on)

- **The Professor's deviation, accepted** (20:12:41Z (a), one case): `git log -1 --format=%h` on its own draft commit. The stop list is unchanged: run no git command except commits of your own records.
- **Tool observation (the GE's):** `window_briefs.py` runs `git log --diff-filter=A` itself (L149–152) for the brief's "changed theory" times; they underlie no text of §8.200. W1 notes the brief's statement that §8.200 was drafted before C204, the consolidation and C205 settled is wrong on disk (its Limits).
- **W1's own disclosures** (its Appendix E): a Python one-liner opening files by literal paths; a grep of `COPY-LIST-STEP2.txt` (named in the brief, not under "Allowed"); one grep of `CORPUS-ALLOWED.tsv` for the folder string; it read the QC/CC flags only after its hand Part B; no tool run on a copy (R3, quote and line checks by hand and a scratch script). Step 1: Rulebook read only to L191.
- **Record observations:** S0763's date cell `1787754238` (W1-13 (d): 2026-08-26T14:23:58Z, the same date); `save_handback.py`'s "2 candidates" twice (carry item 9); W1-13 (a)–(f), including the index row parted from its table and WINDOW-NOTES L13's self-contradicting phrase, to be settled as record notes.
- **Session rule:** the addenda 19:59:31Z, 20:00:22Z, 20:04:54Z, 20:05:41Z and 20:12:41Z (one session across windows, at the latest 100 sources from S0763; earlier change the Professor's; the work does not stop; X-7 series break at C206).

## 4. Access, unchanged

Every file by its full path written out; no glob, no `cd` with a relative path, no path held in or built from a shell variable or loop variable; no git history (commits of your own records only); `02-FILES.jsonl` only by tools; the never-open S-IDs (S0155, S0156, S0157, S0161, S0170, S0174) and `EXCLUDED-CORPUS.tsv` closed; sources located only through `CORPUS-ALLOWED.tsv`; nothing from the corpus or the book to an outside service. Commit only your own paths, with neutral subjects and no counts. Uncommitted by design: `tmp/corpus-reading/START-TIMES.tsv` and the shared session log.
