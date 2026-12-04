RULEBOOK v1.7 VERIFICATION REPORT

Verifier: a fresh session. I am not Reviewer L, not Reviewer T and not the Governance Engineer (GE). My independence is in process only. This is verification only: I recommend and decide nothing.

## Starting context
- **What I had at the start:**
  - the agent role prompt (read-only independent reviewer);
  - the task message, which pointed to the commission;
  - the user's global CLAUDE.md and the project CLAUDE.md files (PublicDigit engineering rules);
  - a git-status snapshot listing changed files and the five latest commit subjects. These include "v1.7 verification commission … (GREEN: V1-V4)" and the correction commit "… (GREEN: correction1, text T1-T6, draft D1-D7)".
- **What I used:** none of it as evidence. I ran the checks myself.
- **Observation only:** those subjects show check outcomes while a blind role of the same scope (this verification) was still to run. B-02 forbids that once v1.7 is in force. It is not yet in force, so this is not a defect.
- **Access:** I opened only copy-list files. The decision record was read only at L3188–L3330. No git history, globs or corpus access.

## Rows table

| Row | Disposition | Judgement | Phrase read in the candidate | Exact wording to complete |
|---|---|---|---|---|
| L-1 | accept | made | §6.5 item 1: "the change record keeps one line per copy edited (compact form allowed: copy of the correction's ID · site · before · after), and every such copy is in the verifier's inventory (item 2 (i)) whatever the copies check lists; the check's output is never the inventory"; "Every copy edited by a correction … is a settlement edit" | — |
| L-2 | accept | made in part | v1.6's status-marks row is carried verbatim (identical by diff). The new row reads "Status marks (v1.7)": "such text is in force once this rulebook is". "experiment until its trial reports" is gone (§6 now reads "(v1.7: V17-12, experiment)"). **Not done:** T4 still compares only `v16.split("\n## ",1)[1]`, so the header table is unchecked. The new L-2 test covers the status-marks row only | In `check_rulebook_v17_text.py`, compare the whole v1.6 file in T4 (`body16 = v16.splitlines()`) and add the header rows the change rewrites ("# Rulebook", "\| Status \|", "\| Replaces \|", "\| Structure \|") to ALLOWED |
| L-3 | accept | made | §6: "Extracts are used in a live window only by the Principal's decision on X-6's measures (§13)"; "this rulebook governs, stays on every copy list, and the role may consult it"; "in place of" removed | — |
| L-4 | accept | made | X-6 has arms (i) replication "run twice", (ii) cheaper model, (iii) extract; it uses "**frozen** copies … built and checked by the Governance Engineer"; "arm labels **blind**". §6 adds "sha256 of its sources; a stale extract … is refused; a completeness test"; extracts come "from the paragraphs approved by the Principal" | — |
| L-5 | accept | made | X-7: "*Runs:* until the first v1.7 consolidation, where the Principal continues or stops it"; "while X-7 runs (§3)"; "step-2 findings per 1,000 lines by class; reconstruction-miss codes; MISSING and DISTORTED coverage rows"; "a decision question … side by side". §3 adds "a coherent series up to **10** within the same 6,000 lines" | — |
| L-6 | accept | made | "V1's and V2's share of **claim rows** faithful in part (claim rows only, a measure one home per claim does not change)"; "v1.6 **references** across a series break, not a baseline, and trigger a report"; "The expected direction of bias is recorded: C-02's checks lower the in-part share" (C-01's bias is removed by using claim rows) | — |
| L-7 | accept | made in part | [P5] names "the fresh session per window (2026-12-04T07:29:14Z) and the V2 standing default (2026-12-04T07:15:22Z)". **X-7's limitation** reads only "X-1's continuation and the fresh session per window"; the V2 standing default is missing there | X-7 *Limitation:* "it starts in the same span as the other v1.7 changes, X-1's continuation, the fresh session per window (2026-12-04T07:29:14Z) and the V2 standing default (2026-12-04T07:15:22Z), so its measures judge the combination, not the window size alone (decided 2026-12-04T11:43:59Z)." |
| L-8 | accept | made | [P5] v1.7: "X-1 is compared only within v1.7 spans from the first v1.7 consolidation; where X-4 and X-5 read 'not before the second v1.6 span', read 'not before the second v1.7 span'" | — |
| L-9 | accept | made | §6.4: "were applied to `REVIEWER-INSTRUCTIONS.md` at v1.6's synchronisation". §10: "the boundary rule … is A6 with its added line as amended". §14 row updated. Check L-9 tests that the stale strings are absent. (See new defect N2 on "in force from v1.7's synchronisation".) | — |
| L-10 | to the Principal (Q1) | applied as decided | §6.5 and §10: "A6 with its added line as amended, decided 2026-12-04T10:55:30Z and 2026-12-04T11:43:59Z". The amended text's home is "in the decision record until synchronisation" | — (see N2) |
| L-11 | to the Principal (Q1) | applied as decided | as L-10 (the amended line begins "Among findings not critical, and subject to Rulebook §6.5's F4 rule"). §6.5's F4 sentence is kept | — |
| L-12 | to the Principal (Q1); plus "the §10 coding of a change-log row and a .5/.6 copy is stated **in any case**" | Q1 part applied as decided; **the in-any-case part was not made** | §10 location (L236) is unchanged from v1.6 (diff): it names neither a change-log row nor a .5/.6 copy | Append to §10 location *Boundary:* "A defect standing only in a change-log row is coded restatements only; a defect standing only in a .5 or .6 copy is coded tail (.4–.6), whatever §4 calls the site." (The GE to confirm the choice of code) |
| L-13 | accept | made | "**Routine items are:** a report saved or sent; a check run and its result; a commission sent; a session's name; a status relayed from the records"; "does not block a routine step it cannot affect; a step it could affect waits (§3's test …); §3's stops, §6 item 6 and §7 are unchanged"; "the day's session log"; "as its **audit**" | — |
| L-14 | accept | made in part | Present: "its use changes only by an amendment (§13) after an acceptance test with planted drops (sites, kinds and thresholds stated in the amendment)"; "each flag gets a disposition"; "a change log's 'before' text is not a copy"; "status and header lines". **Missing (a):** the word set is defined only in "the tool's documentation"; the matrix said "and the amendment". **Missing (b):** the matrix said ".2 and .4 stated as part of the claim's home". The candidate says ".2 and .4 are neither home nor copy and are reviewed as section text", and records no departure | (a) "… listed in the tool's documentation and in the amendment that changes its use". (b) Either "… .2 and .4 are part of the claim's home", or, if the GE keeps its text, add under Departures: "L-14/T-18: .2 and .4 are treated as neither home nor copy, not as part of the home as the matrix said, because .2 is the reconstruction, which holds no homes (§2 step 1a); the Principal confirms at approval." |
| L-15 | accept | made | §6.4: "the targeted hand review also covers the change-log rows of corrected claims, until the copies check passes its acceptance test (§4)"; OQ-3: "*(v1.7: V17-08)* answered in part by one home per claim" (see N4) | — |
| L-16 | accept in part | made in part | Present: "taken from the change record"; "A pass is a precondition, never acceptance"; "names" defined. **Missing:** "(tool-generated where the tool exists)" and "the GE confirms it" | (c): "… writes a string check of the expected wording, taken from the change record (generated by tool where the tool exists, and confirmed by the Governance Engineer), before the fix is applied …" |
| L-17 | accept | made | §14 draft row: "its Synchronisation section, corrected for the departures below, lists the synchronisation targets"; §10: "its final text is in the decision record until synchronisation" | — |
| L-18 | to the Principal (Q2) | applied, **in part** | The §13 table has four rows, each "continues under v1.7 (decided 2026-12-04T11:43:59Z)". The 07:36:55Z row misstates the decision (N1) | see N1 |
| L-19 | accept | made | §6.3: "Here an outcome is any check status, verdict, judgement or count; the scope is the window, consolidation or rulebook under the blind role's review; the rule covers messages and records the blind role can see" | — |
| L-20 | accept | made in part | Done: v1.5 row "history: the rulebook v1.6 replaced"; open-issues row "of the v1.6 draft"; rows added for the traceability file, the extracts, the A6 brief and the window-size note. **Not done:** `window_status.py` reads "writes a window's status places from the settlement's head (tooling …, B-03)", not "implementing §4's status lines" | "\| `window_status.py` \| tooling \| implements §4's status lines: writes a window's status and header lines from the settlement's head (tooling only, decided 2026-12-04T11:25:57Z, B-03) \|" |
| L-21 | accept | made | [P5] v1.7: "v1.6's binding consequences apply again … never a change in quality alone"; "The series broken are: …"; "Token, time and cost series across the boundary are indications of the combination only"; §0 adds "*(v1.7)* v1.7's changes, like v1.6's, enter together" | — |
| L-22 | accept | made (rule text); traceability-file part [U] | §14: "The Governance Engineer lists the line's items at each consolidation as its **audit**: their count, any item reclassified as a decision, and any decision taken without the Principal". The traceability file is written at synchronisation and is not yet in existence | — |
| L-23 | accept | made in part | "points to claims by ID and the settlement commit in its sections that list the window's claims and their verdicts (the template's §1 and §3)". **Missing:** which template is the home ("the template" is unnamed) | "… (§1 and §3 of the settlement template, whose home is `CONSOLIDATION-BRIEF-TEMPLATE.md`)", or name the actual settlement template file |
| T-1 | as L-1 | made | as L-1 | — |
| T-2 | as L-3 | made | as L-3 | — |
| T-3 | accept in part | made | as L-6. The concurrent comparison was offered in Q3 and decided against ("X-7 is not staggered") | — |
| T-4 | accept | made | "after it ends, §3's standing limits apply unless an amendment adopts others"; "tokens per source and the quality measures side by side" | — |
| T-5 | accept | made | "MISSING and DISTORTED coverage rows …; residual defects in X-7 windows' sections, each within v1.7 only" | — |
| T-6 | accept | made in part | X-6: "Confirmed added findings go to the carry list with detected by 'X-6', counted apart from §10's figures". **Not done:** §10's detected-by list (L240, unchanged) still reads "… X-4 · X-5 · other" | §10 detected by: "… · X-4 · X-5 · X-6 (counted apart, §13) · other"; and in its *Boundary*: "an X-6 finding is raised outside any stage of its scope, so its first detector is unavailable." |
| T-7 | as L-4 | made | as L-4 | — |
| T-8 | to the Principal (Q1) | applied as decided (with N2) | "before activation it is tested on the five S0651 disagreements and the result reported" | — (see N2) |
| T-9 | as L-9 | made | as L-9 | — |
| T-10 | as L-14 | made in part | as L-14 | as L-14 |
| T-11 | accept | made | §4: "reviewers read its output only after their Part B hand check (§6.4)" | — |
| T-12 | accept | made in part | Done in the candidate: "These checks are transcription and reference hygiene, not a remedy for unfaithful wording: wording adopted from the last verifier stands unverified for fidelity". Done in the agenda: the §3 point 4 note, with the clustering caveat. **Not done:** the Fisher caveat "where cited". The agenda §2 row V17-09 ("Fisher p 0.0062") and draft C-02's evidence ("one-sided Fisher p 0.0062") carry no caveat | Add a note to both: "(Note after review T-12: the Fisher figure treats rows as independent although they cluster by window and claim, and wording source is confounded with row kind; it overstates certainty.)" |
| T-13 | to the Principal (Q3) | applied as decided | "X-7 is not staggered: the Principal chose to start it with v1.7 (decided 2026-12-04T11:43:59Z, Q3), accepting the combination as a limitation" | — |
| T-14 | as L-13 | made | as L-13 | — |
| T-15 | accept | made in part | "This reverses the default after X-7 ends …"; "The Principal confirms each departure at approval". **Missing:** "the departures section moves to the correction record at approval" | Append to the Departures italic line: "At approval this section moves to the correction record and leaves the rulebook." |
| T-16 | as L-2 | made in part | as L-2 | as L-2 |
| T-17 | as L-20 | made in part | as L-20 | as L-20 |
| T-18 | as L-14 | made in part | as L-14 (status and header lines added; .2/.4 diverge from the matrix; template unnamed, see L-23) | as L-14 and L-23 |
| T-19 | no change | made (no rule-text change, as disposed); traceability statement [U] | rule text unchanged; the traceability file is not yet written | — |
| T-20 | accept | made | "the first span under v1.7 codes its findings under both rules, the second coder blind, and reports the difference" | — |
| T-21 | as L-5 | made | as L-5 | — |
| T-22 | to the Principal (Q2) | applied, in part | as L-18 | see N1 |
| T-23 | as L-22 | made; traceability note [U] | as L-22 | — |

## Decisions of 11:43:59Z

- **Q1: represented in part.**
  - What is represented: the amended line is cited in §6.5 and §10, with its text held in the decision record (which carries it verbatim at L3323). §6.5 says "before activation it is tested on the five S0651 disagreements and the result reported", and §10 says "after its test on the five S0651 disagreements".
  - Gap (a): the test is not stated as an **activation condition**. Nothing says what follows if the test fails.
  - Gap (b): §10 says "in force from v1.7's synchronisation". That contradicts the decision of 10:55:30Z ("Until v1.7 is activated, severity follows `REVIEWER-INSTRUCTIONS.md` as it stands") and the header's Applies row (see N2).
- **Q2: represented in part.**
  - All four practices are listed in §13 with "continues under v1.7".
  - The 07:36:55Z row misstates the decision (N1).
  - The 07:29:14Z and 10:33:02Z rows are incomplete (N5).
  - The kinds table does not admit "Operational decision (standing)" (N3).
- **Q3: represented.**
  - X-7 reads: "*Approval line:* the Principal's decision 2026-12-04T11:43:59Z (Q3): X-7 starts with v1.7 at S0724, if v1.7 is activated there". It is conditional on activation, as decided.
  - The limitation is recorded in X-7 and in [P5]. (L-7's omission of the V2 standing default is not part of Q3.)
- **X-6 not live: represented.** §6 says "only by the Principal's decision on X-6's measures"; X-6 says "*Use in live windows:* only by a later decision of the Principal"; the §14 row for EXTRACT says "not used in a live window before the Principal's decision on X-6". The Status marks (v1.7) row adds that X-6 starts only by its own approval line.
- **Planted-gap withdrawn: represented (no rulebook change).** §12's planted-gap text and the line "At a consolidation without a test, the frozen copy equals the working book" are unchanged from v1.6 (diff).

## New defects

| ID | Location | Defect | Severity | Fix |
|---|---|---|---|---|
| N1 | §13 table, row 07:36:55Z | It reads "lists of excluded sources are not banned files: a source on one is not read, but the list may be opened". The decision (L3217) says "a source on an excluded list (S0705 included) is not necessary for the reading, but the Professor may check it when it finds important facts inside it". The candidate reverses the substance: it forbids reading what the Principal allowed to be checked, and it invents a permission about the list files, which the decision explicitly leaves undecided ("changes to the list files themselves"). A decision is misstated in rule text | **major** | "excluded lists are not banned: a source on an excluded list is not necessary for the reading, but the Professor may check it when it finds important facts inside it" |
| N2 | §10 severity code (L241); §6.5 severity (L205) | "in force from v1.7's synchronisation" makes the A6 boundary binding before activation. It contradicts decision 10:55:30Z ("Until v1.7 is activated …"), the header ("approved, synchronised and activated") and Q1 (the test is an *activation* condition). The matrix row L-9 carried the same words, so this is also an observation on the disposition | **major** | "…, applied to `REVIEWER-INSTRUCTIONS.md` at v1.7's synchronisation and in force from v1.7's activation, which requires its test on the five S0651 disagreements with the results reported" |
| N3 | §13 kinds table against the new rows | The kinds table says an operational decision is "a one-time instruction" that lives in "the decision record only", and "Only the first two touch the rulebook". Four rows of the new kind "Operational decision (standing)" are now listed here, a kind the table does not define | minor | Add a row to the kinds table: "\| **Standing operational decision** \| an operational decision that holds beyond one window or consolidation \| listed here, as for an interpretation \|" |
| N4 | §6.4 (L191) against §4 (L159) | The hand review of change-log rows ends "until the copies check passes its acceptance test". §4 says the check's use changes "only by an amendment (§13) after an acceptance test". The safeguard could therefore lapse on a test result alone, without the Principal's amendment | minor | "…, until an amendment (§13) changes the copies check's use after its acceptance test (§4)" |
| N5 | §13 rows 07:29:14Z and 10:33:02Z | The 07:29:14Z row omits the GE's fresh session and "handover first". The 10:33:02Z row omits "relied on by no finding" (a condition of the ruling and of §6 item 6) | minor | 07:29:14Z: "a fresh session for the Professor and for the GE after each window's settlement commit, handover first". 10:33:02Z: add "…, disclosed at once and relied on by no finding, …" |
| N6 | §4 one home per claim | The qualifying-word set is defined by "the tool's documentation". §14 says "Tools implement rules; they never define them" | minor | As L-14 (a): define the set in the amendment as well, and say "the tool's documentation implements the set the amendment states" |
| N7 | §6.5 item 1, compact form | "compact form allowed: … ID · site · before · after" can be read as dropping, for copies, the change record's fields "the home's qualifier or label, carried or why not" and "the phrase read". The first is the field that matters most for a copy | minor | "(compact form allowed: copy of the correction's ID · site · before · after · qualifier carried or why not)" |
| N8 | §0 [P5] sub-bullet (L24) | It uses a bare "*(v1.7)*" mark. The status marks define only "(v1.7: V17-nn)" and "(v1.7: V17-nn, experiment)" | minor | Mark it "*(decided 2026-12-04T11:25:57Z)*", or define "(v1.7)" in the Status marks (v1.7) row |
| N9 | Header, Status row | It was not updated by the correction: "It goes to independent review before approval" and it cites only 10:55:30Z, 11:11:05Z and 11:25:57Z. The review is done; the correction under 11:43:59Z and this verification are not named | minor | "… corrected under the response matrix (`8a60d5102`) and the decision of 2026-12-04T11:43:59Z; it goes to independent verification, then to the Principal for approval." |
| N10 (check, not rule text) | `check_rulebook_v17_text.py` T2 | T2 now passes every corrected block because each is named under Departures ("C-01 block 1", "C-02 block 1", …). This is the weakness T-15 raised, now applying to eight blocks. Fidelity of those blocks rests on the correction1 check alone | minor | In T2, accept a listed departure only for the C-05 block 1 named in an explicit allow-list; test corrected blocks by their correction1 strings |

## v1.6 otherwise kept

[V] I diffed v1.6 against v1.7 and ran the text check.
- **Body:** only 12 v1.6 body lines changed, every one of them on T4's ALLOWED list ("T4 v1.6 kept (12 lines rewritten)": PASS). In seven of them, a word-level comparison shows only insertions (window, Reports, Change record, §6.5 severity, text similarity, Replaces, Structure). The other changed lines are the rewritten stale lines: the §6.4 transitional sentence, the §10 severity code, the §13 "(none yet)" row and three §14 rows.
- **Header:** the Status row, the title, Replaces and Structure changed as expected. Structure drops v1.6's historical clause about X-3 moving, which is correct for v1.7. The Status marks row is identical.
- **Untouched:** section headings are identical and in the same order (T5). Everything else in v1.6, §12's planted-gap text included, is kept verbatim.

## Observations on dispositions (not defects of the corrections)

- **O1. L-9 / N2:** the matrix itself wrote "in force from v1.7 synchronisation".
- **O2. L-6:** the 32 % and 40 % references were computed over all rows in v1.6 and are now applied to claim rows only. They are not like for like, and the trigger may rarely fire.
- **O3. L-14:** the matrix's ".2 and .4 part of the claim's home" sits poorly with §2 step 1a ("No book homes … in the reconstruction"). The candidate's text is arguably the better one, but it should be recorded as a departure.
- **O4. Residual stale text, inherited from v1.6 and not addressed by any row:**
  - "(proposed A7)" survives at L193, L194, L232 and L240, although A7 was applied;
  - X-1's paragraph (L317) still reads "compared only within v1.6 spans" (the [P5] v1.7 paragraph overrides it).
  - Suggestion: add an L-9-style sweep.

## Summary
- Rows judged: 46
- Made: 26
- Made in part: 13 (L-2, L-7, L-14, L-16, L-20, L-23, T-6, T-10, T-12, T-15, T-16, T-17, T-18)
- Not made: 0 whole rows. One sub-part was not made: L-12's "in any case" §10 coding.
- Left to the Principal / applied as decided: 7 (L-10, L-11, L-12, L-18, T-8, T-13, T-22). L-18 and T-22 are applied only in part (N1); L-12 has the not-made sub-part above.
- New defects: 10 (critical 0, major 2, minor 8)

**Recommendation:** the candidate does not yet pass. Correct N1 and N2, and the in-part rows above. Then a second verifier should check the corrected sites only.

## Limitations
- [V] I ran the three checks: correction1 has 25 tests, all PASS; text check T1–T6 PASS; draft check D1–D7 PASS. A pass shows that strings are present, not fidelity; N1 passes Q2's strings.
- [V] I diffed v1.6 against v1.7 in full, and compared the changed lines word by word in Python.
- [I] Severities are my judgement. N1 is major because it misstates the Principal's decision in rule text. N2 is major because it would bind a rule before activation.
- [I] The completion wordings are proposals. For L-12, which code to use is the GE's choice.
- [U] Whatever the matrix assigns to the traceability file (L-22, T-19, T-23) cannot be verified: the file is to be written at synchronisation.
- [U] I did not open `CONSOLIDATION-BRIEF-TEMPLATE.md`, the tools or the candidates register (none is on the copy list), so the template naming in L-23 is not checked against them.

**Files opened (Read):**
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.7-VERIFICATION-COMMISSION.md`
- `…/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `…/03-methodology/RULEBOOK-v1.7-REVIEW-RESPONSE-MATRIX.md`
- `…/03-methodology/RULEBOOK-v1.7.md` (L1–201, L202–311, L311–416)
- `…/03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md` (offset 3188, limit 143: L3188–3330 only)
- `…/03-methodology/RULEBOOK-v1.7-REVIEW-LANE.md`
- `…/03-methodology/RULEBOOK-v1.7-REVIEW-THEORY.md`
- `…/03-methodology/RULEBOOK-v1.7-DRAFT.md`
- `…/03-methodology/RULEBOOK-v1.7-AGENDA-20261204.md`

Read through Bash only: `RULEBOOK-v1.6.md` (diff, sed of lines 1–12, Python comparison) and the three check scripts (cat, then run).

**Commands** (all in `…/03-methodology/`):
1. `wc -l` on the eleven copy-list files.
2. `cat` of the three checks, then `python3 -I` on each (all exit 0).
3. `diff RULEBOOK-v1.6.md RULEBOOK-v1.7.md | grep '^<'`.
4. `sed -n 1,12p RULEBOOK-v1.6.md`, plus a Python `-I` difflib comparison of the changed lines.
5. `diff … | grep '^>'` and `diff … | grep -E '^[0-9]'`.
6. `grep -n -o -F` over RULEBOOK-v1.7.md for: "correction record", "X-6", "change-log row", "generated", "proposed A7", "activation condition", "in force from", "§4's status", "CONSOLIDATION-BRIEF-TEMPLATE", "independent review before approval", "(v1.7)\*", "and the amendment".
7. `grep -n -o "Fisher…"` over the draft, the agenda and RULEBOOK-v1.7.md.

No git commands, no globs or directory listings, nothing written to the repository, nothing committed.
