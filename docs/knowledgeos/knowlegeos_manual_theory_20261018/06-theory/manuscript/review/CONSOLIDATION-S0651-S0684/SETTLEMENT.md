# Consolidation S0651–S0684: settlement

*2026-12-03. The Professor. Rulebook v1.5 §12; two stages, with the stage-2 guard of `PLANTED-GAP-RESULT.md`. S0685 and every later source were not read in order; no later source was opened by hand (§3).*

**Inputs:**
- Reports REPORT-A, -B, -C, -D, -D2, -E, -E2, -G, -H and INTEGRATION-REPORT (`26b54ffdb`), each with its sha256 file in this folder.
- `PLANTED-GAP-RESULT.md` (the Governance Engineer, `f34d724a1`; blind 3 of 4) and the released key.
- The settlement proposal `SETTLEMENT-PROPOSAL.md` with `TRACEABILITY.tsv` (`45aa7e4f9`; sha256 in `SHA256-SETTLEMENT-PROPOSAL.txt`: proposal `f463ec21…a2ee7561b`, TRACEABILITY `7122d0d4…2b2dda9a`).
- The Governance Engineer's check of the proposal (`fcdeb3afe`; SP1–SP8 pass).
- The stage-2 records `STAGE2-PART-1.md`, `-2.md`, `-3.md` in this folder.

**The Principal, 2026-12-03 (verbatim):**
> Consolidation S0651–S0684 settlement: approved as proposed (45aa7e4f9), with the Professor's recommendations on Q1 and Q3–Q6.
> Q2: SCOPE's "no source after S0684" means reading order only. At this stage 2 the Professor opens none of the later sources by hand; their anchors stay unverified and carried. The quote tool may run on §8.06 and §8.20; its reads of S0913 and S0915 (at the reviews and at stage 2) are recorded in SETTLEMENT.md as tool reads under conflicting instructions.
> The Professor's read of the integration's tool-output file is recorded in SETTLEMENT.md as a disclosed read with its reason.
> For the S0651 coding test, the integration's codes for the E/E2 rows listed in proposal §6.3 are treated as unavailable.
> Q7: [X-1 continues and reading resumes at S0685 after the settlement / reading holds after the settlement].
> Stage 2 runs as proposal §11 states and stops after the handover.

| Q | Answer | Applied |
|---|---|---|
| Q1 | dispositions approved as proposed, with the guard and the three highs | Parts 1–3 |
| Q2 | "no source after S0684" = reading order only; no later source opened by hand at stage 2; anchors unverified and carried; tool reads recorded | §3; carry item 14 |
| Q3 | reconcile the integration's E/E2 rows at stage 2 from the reports | Part 3 §5 (recount) |
| Q4 | stage 2 judges E2 F15, D2 F17, D2 F15, D2 F20, E2 F16 | Part 3 §3 |
| Q5 | A-01: "may be only partly enforced" kept as a possibility (Ded, no instance shown) | Part 1 |
| Q6 | X-2 rows kept, unchanged in form | §6 |
| Q7 | **not decided**: the answer came with both alternatives in brackets. Reading holds until the Principal chooses one | §8; handover |

**Project-rule influence (D-T1):** none.

## 1. Applied (stage 2, working book)

Three Parts in sequence, one writer at a time (each a fork of the Professor's session). Each finding verified against its source and home before editing; **none failed verification**. Changed sites carry "*(consolidation S0651–S0684, ID)*" or are named in their file's dated change-log row.

| Part | Commit | Scope | Applied | R3 | X-2 rows |
|---|---|---|---|---|---|
| 1 | `1db77dea3` | Ch. 6, §8.00–§8.09 (A-01, A-02, A-04–A-26), register (45 rows), 06.SUMMARY, map lines for Ch. 6 and §8.1–§8.9; R3 at §8.156 L32, §9.5 L35, BOOK-OUTLINE L154 | 25 | 22 targets; 132 claim lines (4 corrected), 217 concept lines, 1,069 section-only lines as a class; 0 reassess | 24 |
| 2 | `6666071e1` | §8.10–§8.30 (B-01–B-04, B-06–B-22; C-01–C-15, C-17–C-22), index rows 28–42, map, 08.SUMMARY block 1, TODO T8-07/T8-09, register (75 rows); outside the span §8.154, §8.166, §8.176 (G-2–G-4, H-02) | 46 | 45 targets; 215 claim lines (2 corrected + 1 register term); concept and section-only lines by phrase search; 0 reassess | 31 |
| 3 | `1d55b44d8` | §8.180–§8.187 (TRACEABILITY S1–S58), index 196–202, map L354–L361, summary L377 and block 14, BOOK-OUTLINE L221, T4-07, TODO T8-11, WINDOW-NOTES C186–C193 annotations | 53 rows | 23 targets; 207 claim lines (1 corrected, §8.186 L27; 1 carried, D-06 citers), 232 concept, 707 section-only lines as classes | 13 |

**The named items:**
- **Highs:** E-01 with E-02 (§8.187 C2/C3: §5.4 C2's iff form, subject to authorization; the policy as written states the necessary half only; L37, L39, L64, L74, index 202, map L361, summary L393; also plain-language items 3–4, Part 3 deviation 1). A-01 (§6.5 C2: the partial case a possibility, no instance shown; L56 marked as S0067's reading overtaken by S0078 L208; map L386; CON-0132; §6.4 L32, L35). A-02 (§8.6 C4: "conservative in the count of lines; not in weight"; CON-0128; R3 §8.156 L32).
- **Stage-2 guard:** P1 §6.3 L50, P2 §8.14 L57, P3 §8.182 L28, P4 §8.185.2 L19 hashed before and after every Part: unchanged (Part 3 §6 table). These four are excluded from the S0651 coding-test set (proposal §7).
- **Header administration (E-09 = E2 F3, D-14 = D2 F14):** removed from §8.180–§8.187 and quoted verbatim in each window's WINDOW-NOTES annotation; in the rotated sections, into the 06.99 and 08.99 rows (no WINDOW-NOTES exist for C8–C16; Part 1 D-1).
- **C-15:** §8.28 C1's "mechanism" is authority mechanics, a homonym: carry item 7 of the old list closed.
- **BOOK-OUTLINE L221:** "the second dispatched on a different model (dispatch record; not verified)".

**Deviations (all in the stage-2 records; none changes a disposition):**
- Part 1: D-1 (`f24edf316` kept where it dates sources; removed header text to change logs); D-2 (§6.5.5 entry removed; F4 into C9); D-3 (CON-0072's role not decided; CON-0125 tagged by the writer); D-4 (A-23 pointer to §1.11 L95); D-5 (R3 edits at §8.156 L32, §9.5 L35); D-6 (CON-0150, CON-0267 verdict recorded, status kept); D-7 (A-14 tallies kept); D-8 (guarded scripts).
- Part 2: D-1 (guarded scripts); D-2 (B-01 wording from §8.12 C7); D-3 (B-11 "one day" not written); D-4 (CON-0242 core); D-5 (C-09 (a) only); D-6, D-7 (titles); D-8 (§8.176 not quote-checked: it quotes S0916, outside the ruling's §8.06 and §8.20); D-9 (CON-0206 verdict recorded, status kept); D-10 (T8-06 instance not added); D-11 (B-19's group block placed after Part 3's map lines).
- Part 3: deviations 1–8 (§8.187.1 items 3–4; titles carry corrections; §8.183 settlement markers kept; index 195 unchanged; T4-07 set "open"; E-11 at two sites; reduced headers; G-1 note quotes the old wording). Part 3 stopped once at its turn limit with edits uncommitted; it was resumed, finished and committed; nothing from another session was staged.

**The Professor's judgements on the writers' open points:**
- **F5's X-3 tag (Part 3 §5):** left untagged. The report's class is "overstated", a plain-language sentence stronger than its body; the integration's "home misapplied" is one of the mis-described E/E2 codes.
- **CON-0242's role (Part 2 D-4):** core stands, with B's alternative recorded in the cell; a second verdict at the chapter's next review (carry item 4).
- **CON-0072, CON-0150, CON-0267, CON-0206:** not decided at this settlement; carried (item 4).
- **D-06 citers (Part 3 §7):** §8.184 L29, L33–34, §8.186 L52 and map L358, L360 do not carry the divergence now in §8.183 C4. **Found by R3 and not corrected at this stage 2.** A known R3 consequence left open; carried (item 6) to be corrected when next touched, before any later section cites it as settled.
- **D2 F19 (derivation sub-type), T4-07's §0.3 half, §8.186 L58's quote:** carried (items 5, 8, 6).

## 2. No change

- **Guard (P1–P4):** A-03, B-05 = H-01, §8.182 L28 (no finding), E's coverage row S0674 item 7.
- **Rejected:** D2 F22, F23, F24 (the integration's reasons). E2 F15's rejection was **reversed** at stage 2 (Q4): applied at index 200 and map L359.
- **Recorded, no edit:** D2 F20 (08.99 is history); H-03 (CON-0221, a recommendation); C-23 (Q2).
- **Recorded as coverage rows (TODO T8-11):** D2 F15's six items; E2 F13 (iii)–(v).
- **Carried:** C-16 (§8.158 L35) to §8.158's rotation.

## 3. Later sources, tool reads and disclosed reads (Q2 and the Principal's instructions)

- **Q2 ruling:** SCOPE §2.4's "no source after S0684" meant reading order only. SCOPE.md stays as fixed; this paragraph records the ruling.
- **Opened by hand:** none of S0913, S0915, S0916, S0991, S2389, S1524 at the reviews or at stage 2. S1296 (excluded) was not opened. S0681 (on neither list) was not opened.
- **Tool reads under conflicting instructions** (the conflict was the Professor's: SCOPE §2.4 against REVIEWER-NOTE item 10). `corpus_quote_check.py` opens the source of every quotation `"…" [Snnnn Lx]` with no position guard and reports counts only:
  - **S0913:** at reviewer A's run (§8.06) and at stage 2 Part 1's run (§8.06).
  - **S0915:** at reviewer C's run (§8.20 L68) and at stage 2 Part 2's run (§8.20).
  - No other later source was opened by a tool: §8.176 (S0916) was not run (Part 2 D-8); §8.19's and §8.20's S0991 and S2389 anchors are "in meaning" and were not opened by any tool.
- **Anchors unverified at this consolidation, carried:** S0991 and S2389 at §8.19–§8.20; S0915 "in meaning" at §8.20; S0913 at map L143 (F24); S0916 at §8.176 (not quote-checked here; read at L85–87 at S0622–S0647).
- **The Professor's disclosed read:** at stage 1 the Professor opened the harness tool-output file `…/tool-results/b7zh2wxym.txt` (outside the repository), which the integration had read. **Reason:** to weigh the integration's access deviation (proposal §5) against its content, rather than on its path alone. **Found:** 209 lines, six headed blocks, exactly the six allowed C190–C191 records (SETTLEMENT, WINDOW-NOTES, STAGE-EVENTS); no plant site, key or `00-access` text.
- **S1296** is cited in §5.4 C2 and is now in `EXCLUDED-CORPUS.tsv`; §5.4 was not in this rotation (carry item 8).

## 4. The integration: sources, coverage and the coding test

- **E-01's source is S0684** (L134–140), as the book cites; the integration's "S0682" fields at E-01–E-04 are wrong.
- **"Items in §8.187 that depend on S0681 are unverified" (integration §17):** no such item exists; an inaccurate line, not a coverage gap.
- **Not read by the integration:** C3-TERMS.tsv; the window inventories (task 13 not done); REVIEW-REPORT-W1/W2. Its confirmations on reviewer evidence alone (proposal §6.2) were each verified by the stage-2 writer before editing; none failed.
- **Mis-described E/E2 rows (proposal §6.3):** dispositions were keyed to the reports' IDs. **For the S0651 coding test, the integration's codes for the E/E2 rows listed in proposal §6.3 are treated as unavailable** (the Principal). The recount from the reports is Part 3 §5.

## 5. Checks (working book, after the changes)

- `register_home_check.py`: 254 rows with a section home, **0 flags** after each Part; 278 concept rows, 14 fields each; IDs unchanged.
- `mechanical_checks.py --files`: Part 1 3,188 references, 1 unresolved (§8.7 L40 "§0.5.2", S0164's own label); Part 2 3,652 + 1,380, 3 unresolved (source-internal section numbers in §8.20–§8.21); Part 3 5,441, 0 unresolved. Duplicate section numbers: 0.
- `corpus_quote_check.py`: Part 1, 18 files, 0 not found; Part 2, 18 files (not §8.176), 287 found, 0 not found; Part 3, §8.180–§8.187: **0 checked** (the sections cite "(Lnnn)", a form the tool does not match; quotes added in Part 3 checked by hand). *Limit:* house-form and (Lnnn)-form quotes are not checked by the tool.
- Phrase searches for the replaced wordings: none left outside change-log history, except quotations kept deliberately (Part 1 §4; Part 3 deviation 8).
- `close_source.py --position` (read-only, before this record): position S0684; next S0685; gate 25 of 25 since S0647. With this file the gate counts from S0684.

## 6. The two dimensions, X-2 and X-3

- **Fidelity and correctness:** three highs corrected (E-01, A-01, A-02); 53 rows in the span, 25 in Ch. 6/§8.00–§8.09, 42 in §8.10–§8.30, 4 outside the span. Recurrent in the span: a settled home cited without its scope (seven of eight windows).
- **Reconstruction and theoretical development:** no major theory loss; minor omissions applied (E-11, E2 F13 (ii), D-09, E2 F16) or recorded as coverage (T8-11).
- **X-2:** the windows' rows of this span: **0 caught; 15 missed; 11 no row** (recounted, Part 3 §5; the integration's 17/6 used wrong E/E2 attributions). **68 rows kept at this settlement** (Part 1 24, Part 2 31, Part 3 13), all judged consistent by their writers, each with item · cited home or source line · phrase read · judgement. *What they show:* that each home was read and judged by the writer of the edit, the check that caught none at the windows; evidence for the Governance Engineer's evaluation, not a verification.
- **X-3:** a lower bound; D/D2 tags as the integration gives them; E/E2 **11** (recounted, Part 3 §5).

## 7. K5

- **Findings dispositioned:** 156 in 77 rows (proposal §0); every APPLY and APPLY-MODIFIED row applied; the 6 verify-first rows verified and applied; E2 F15 reversed to applied.
- **Plant sites:** 4, unchanged.
- **Qualifier tool:** 345 of 351 unique flags false alarms; the P3 flag dismissed by its reviewer.
- **Model conformance:** D2 and E2 dispatched on Sonnet; the others on the Professor's model; a dispatch record, not verified.
- **Concordance:** G 281 lines, H 393 (their tables); not checked by the integration.

## 8. Carried; reading

`review/CARRY-TO-S0685-ONWARD.md`. **Q7 is not decided** (the answer reached the Professor with both alternatives in brackets): reading holds; S0685 is not read until the Principal chooses. The handover is `06-theory/HANDOVER-S0685.md` §9 (addendum).

## 9. Addendum: Q7 decided (2026-12-03)

> Principal decision 2026-12-03T10:47:44Z: Q7 — reading holds. S0685 is not read until Rulebook v1.6 is approved, synchronised and activated; the next span (from S0685) is the first under v1.6, started in a fresh Professor session from HANDOVER-S0685.md and CARRY-TO-S0685-ONWARD.md. The S0651 coding test is authorised (Q-A6, 2026-12-03T11:06:40Z) and is run by two coders commissioned by the GE; this session does not run it. No action for the Professor until activation.

§8's "Q7 is not decided" and the Q7 row of the answers table are superseded by this addendum (left as written). Reading holds; the next span, from S0685, is the first under Rulebook v1.6, after its approval, synchronisation and activation.
