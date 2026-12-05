# C204 (S0746–S0749, S0754): settlement

*2026-12-05 (UTC). The Professor (a fresh session, nrna1-7e, X-1, per the standing decision 2026-12-04T07:29:14Z). Rulebook v1.7 (in force since 2026-12-04T17:23:59Z); the fourth window under X-7 and the last before the consolidation gate. Input: `REVIEW-REPORT-W1.md` (sha256 `d9110c68ba89…`, `REVIEW-REPORT-W1.sha256`, byte copy `SHA256-REVIEW-W1.txt`; saved verbatim from the hand-back by `save_handback.py`), by reviewer W1 (kos-lane-reviewer, Opus; step-1 inventory `STEP1-INVENTORY-W1.md`, sha256 `abb703d3428b…`, written blind before the step-2 brief). The draft reviewed is `e7d9eb56c` (committed before step 1, K8). Working practice (1), the GE's direct line for routine items only, decisions from the Principal (issued by 2026-12-03T19:04:20Z), followed.*

**Status: settled** (W1-01–W1-12; verified by V1 (`VERIFIER-REPORT-V1.md`, sha256 `c4475394…`, Sonnet, one verifier under Rulebook v1.7 §6.5 control 2): 24 rows, 17 faithful, 7 faithful in part, 0 not faithful; V1's 14 exact fixes applied in its wording (§10), checked by the GE's string check `check_c204_v1_fixes.py` (`738986261`; 16/16), no further verification). The verifier was other than the Professor (the editor) and other than reviewer W1. Under the Principal's working practice (1) (issued by 2026-12-03T19:04:20Z, an upper bound), settled status lines are written only in the settlement commit itself.

**Git reliance (question 10 of the step-2 brief, the Principal's duty of 18:03:40Z).** W1 confirmed, with evidence, that §8.198 relies on nothing from git (REVIEW-REPORT-W1, Appendix C): no hash, "commit" or "git" in §8.198; the date at L3 traced to W10 L3 and WINDOW-NOTES L3; the timestamps from the filenames; the "(by `diff`)" sites reproduced on disk; "settled" from the status lines on disk. In the window folder, W10's `1d9c90d16` is taken from the handover and STAGE-EVENTS' `e7d9eb56c` was recorded at the act of committing; neither underlies §8.198. The settlement edits add no hash, commit subject or historical version to §8.198; its status line (L5, E-01) says "not committed", a statement of state, not a citation.

**Project-rule influence (D-T1, K10):** none found. W1 disclosed its starting context (its agent role text, the CLAUDE.md files, a git-status snapshot and five commit subjects including the draft's, which carries no outcome, the Professor's two commission messages) and used none of the project files or subjects for content.

**Files changed by this settlement** (before and after: `SETTLEMENT-DIFF.txt`, `diff -u` of copies of §8.198, `08.00-index.md`, `THEORY-MAP.md`, `08.99-change-log.md`, `W10-DEPENDENCY.md` and `WINDOW-NOTES.md` taken before the first edit; no git history used):
- `chapter_08/08.198-…md` (§8.198; title restated at one site, filename kept; status line settled only in the settlement commit);
- `chapter_08/08.00-index.md` (row 213 only);
- `THEORY-MAP.md` (line 372 only);
- `chapter_08/08.99-change-log.md` (C204 row, appended);
- `review/C204-S0746-S0754/W10-DEPENDENCY.md` (one appended note, W1-11) and `WINDOW-NOTES.md` (three marked annotations); the earlier text kept as written;
- `review/C204-S0746-S0754/STAGE-EVENTS.tsv` (rows appended).

`chapter_08/TODO.md` unchanged (checked by `diff -q` against the copy).

**How the edits were made.** Every edit to the book is a single editor edit (Edit tool), an exact-match replacement whose old string occurs once, applied one by one. No script, regex, pattern or sweep. The two records in the window folder were appended to.

## 1. Dispositions

All 12 findings accepted. Each was checked before acceptance against the lines it names: S0746 L15–19, L67–365 (L108, L240–244, L307–325), L377, L452–456, L470–472; S0747 L559–561, L644–647, L663, L697; S0748 L37–68, L80–144 (L113, L120, L134), L218, L228–236; S0749 L41, L55–109 (L61, L65, L67–87, L93, L109), L111–161; S0754 L9–15, L79, L120, L163, L189–196; the homes §8.190 C2 (the two orders and their product), §8.193 C1, §8.194 C3 (L48, the [Ded] on K_t ≠ Ω), §8.195 C1 (L32–36), §8.188 C1 and C3, §2.8.8 L262 and L282 (E10 and its licence), CON-0083's row.

| W-nn | Sev | Class (reviewer's, §6.4) | Disposition | Resolved where |
|---|---|---|---|---|
| W1-01 | high | missed home | accepted | C1 header; *The Sārathi's functions* (E-05, E-06) |
| W1-02 | high | home misapplied or source narrowed | accepted | C2 header; *The ten functions*; row 213 (E-07, E-08, I-2) |
| W1-03 | normal | other | accepted | map 372 (M-3) |
| W1-04 | normal | other | accepted | C3 header; *Knowledge gained, uncertainty raised*; .4 C3 challenge; .6 (E-10, E-11, E-13, E-15) |
| W1-05 | normal | dropped qualifier | accepted | .1 items 2 and 5 (E-02, E-03) |
| W1-06 | normal | dropped qualifier | accepted | row 213; map 372 (I-2, M-2); the same drop at the title found by the settlement copies check (E-16) |
| W1-07 | normal | dropped qualifier | accepted | C3 *Three cases of the unknown* (E-12) |
| W1-08 | normal | other (header/body verdict) | accepted | C1 header; *The Sārathi's functions*; C2 header (E-05, E-06, E-07) |
| W1-09 | normal | other (role tag) | accepted | .5 (E-14) |
| W1-10 | normal | overstated lineage | accepted | C2 header; *The ten functions*; *Lineage* (E-07, E-08, E-09) |
| W1-11 | normal | other (record) | accepted | W10 note (N-1); WINDOW-NOTES annotation (N-2) |
| W1-12 | normal | other (extraction: tensions) | accepted | .2 tensions (x)–(xiv) (E-04) |

## 2. Change record (§6.5 (1))

Tags: E-nn §8.198; I-n index row 213; M-n map line 372; N-n other files. Origin "W1" where W1's correction is followed in substance; "Professor" where the wording or the edit is the Professor's.

| Tag | Finding | What and where | Origin | Read before editing | Qualifier carried |
|---|---|---|---|---|---|
| E-01 | status | Status line (L5): "settlement W1-01–W1-12 drafted, awaiting its fidelity verifier, not committed" | Professor (C203 form) | — | — |
| E-02 | W1-05 | .1 item 2 (L10): "The book holds a division in the same direction: … a goal changes by its owner's later act" ("only" removed) | W1 (substance); Professor (wording) | §1.14.3 L309, L317; §8.188 C1 | "in the same direction" |
| E-03 | W1-05 | .1 item 5 (L13): "These run in the same direction as distinctions the book holds, one word, "unknown dimension", used in another sense." | W1 (substance); Professor (wording) | §8.188 C3; §8.196 C2 | "in the same direction"; the homonym |
| E-04 | W1-12 | .2 tensions (L25): (x) Entity ≠ Role ≠ Knower ≠ Actor (S0747 L647) against the single "Knower/Actor" (L561); (xi) Sañjaya a "Role" (S0746 L377) against a capability (L452–456); (xii) S0748's diagram, Sañjaya outside the box (L37–63), against its Sañjaya capability (L68, L80–84); (xiii) S0754's "Unknown / Unknowns" (L120) against L13; (xiv) the Lord lens "continuously expands" the ontology (L79) against candidates as "**hypotheses**, not facts" (L163) | W1 | S0747 L561, L647; S0746 L377, L452–456; S0748 L37–68, L80–84; S0754 L13, L79, L120, L163 | — |
| E-05 | W1-01, W1-08 | C1 header (L30): K = Ω never required "a restatement within the line of K_t ⊆ Ω with Ω not exhausted (§8.193 C1)"; "as a reason for sufficiency it compares with Ω, which no state reaches, K* included, wherever K* ≠ Ω (§8.194 C3 [Ded, under the stated reading]; §8.195 C1 [Ded]), so it is not the incompleteness K_t ≠ K*; with Ω read as K*, a restatement of K_t ≠ K* … [Int]"; added: KnowledgeOS = Sañjaya capability + Sārathi capability (S0746 L452–456) answering §8.197 C2's tension, a design candidate, not adopted; GuidedUnderstanding (L470–472) "in part with the comparison against a reference (§8.188 C1; CON-0080, provisional)" | W1 (substance); Professor (wording) | S0746 L307–325, L452–456, L470–472; §8.193 C1; §8.194 L48; §8.195 L32–36 | "[Ded, under the stated reading]"; "[Int]"; "not adopted"; "in part"; "provisional" |
| E-06 | W1-01, W1-08 | C1 *The Sārathi's functions* (L38): Function 6 "*in direction* with decision sufficiency kept from knowledge completeness (§8.190 C2)"; Function 8 "*a restatement within the line* of that distinction"; K = Ω never required as E-05 | W1 (substance); Professor (wording) | S0746 L240–244, L310–325 | "in direction"; "a restatement within the line"; "[Int]" |
| E-07 | W1-02, W1-08, W1-10 | C2 header (L43): "S0746's two capabilities (C1) taken as a capability and a role"; S_t ↔ I_t (L113) "in part with the comparison against a reference (§8.188 C1; CON-0080, provisional)"; the remaining uncertainty "**known and explicit**" (L134) "in part with E10's licence, "no known gap", never "complete": "explicit" in direction, "known" for the remaining uncertainty beyond it"; function 9's "progressively reduces relevant uncertainty" (L120) "withdrawn within the window by S0749 (S0749 L65, L93, L109) (C3)" | W1 (substance); Professor (wording) | S0748 L66–68, L113, L120, L134; S0749 L61, L65, L93, L109; §8.188 C3; §2.8.8 L282 | "in part"; "in direction"; "provisional" |
| E-08 | W1-02, W1-10 | C2 *The ten functions* (L46): "a design candidate, … *not adopted*, overlapping S0746's nine functions (C1) in part (inquiry, reinterpretation)"; E10's licence "*in part*": "explicit" *in direction*, "known" beyond it; function 9 withdrawn by S0749, which "**cannot guarantee uncertainty reduction**" (S0749 L65; L93) and grades a rise as "**epistemic progress**, not failure" (S0749 L109) | W1 (substance); Professor (wording) | S0748 L80–144; S0749 L65, L93, L109 | "in part"; "in direction"; "not adopted" |
| E-09 | W1-10 | C2 *Lineage* (L49): "S0748 takes S0746's two capabilities as a capability and a role; its ten functions overlap S0746's nine in part (inquiry, reinterpretation)" | W1 | S0746 L67–365; S0748 L66–144 | "in part" |
| E-10 | W1-04 | C3 header (L52): the [Ded]'s premise "the determined values otherwise unchanged (the example's terms)"; "under S0749's own representation, which records epistemic status (S0749 L41), an increase by D_101's recorded status [Int]" | W1 | S0749 L41, L67–87; §8.190 C2 | "[Ded, from the example's terms]"; "[Int]" |
| E-11 | W1-04 | C3 *Knowledge gained, uncertainty raised* (L56): the premise as E-10; "S0749's own knowledge, a representation of known dimensions, values, relationships and epistemic status (S0749 L41), records D_101's status "unknown", and under that representation recording it is an increase; the [Ded] concerns §8.190 C2's two orders, which record no status [Int]" | W1 (substance); Professor (wording) | S0749 L41, L67–87 | "[Int]" |
| E-12 | W1-07 | C3 *Three cases of the unknown* (L57): E10's quotation followed by "("only" the book's reading [Int])" | W1 | §2.8.8 L262 | "[Int]" |
| E-13 | W1-04 | .4 C3 challenge (L73): the rival "granted in part: under S0749's representation, which records epistemic status (S0749 L41), recording D_101's status is an increase"; "the [Ded] concerns §8.190 C2's two orders, which record no status, and rests on the premise that the determined values are otherwise unchanged (the example's terms)" (was: holds for the two orders, and S0749 names no order) | W1 | S0749 L41 | "in part" |
| E-14 | W1-09 | .5 (L81): the Zero findings tables (S0754 L9–15, L189–196) "application, to the adviser's design candidates" (was "record of the estate"), as the C3 header tags them | W1 | S0754 L9–15, L189–196 | — |
| E-15 | W1-04 | .6 (L85): "[Ded], from the example's terms … that adding D_101 with its value unknown increases knowledge under the order by determined values; it increases the dimensions represented and, the determined values otherwise unchanged, leaves them as they were" | W1 | S0749 L67–87 | "[Ded, from the example's terms]" |
| E-16 | W1-06 (the same drop, at a further copy) | Title (L1): after "does not silently replace it" (L218): "unless the next ideal is the Knower's own revision, which the map does not show [Int]", C2's condition (C2 header, L43) | Professor (found by the settlement copies check, CC; filename kept) | S0748 L218, L228–236 | the C2 header's condition and "[Int]" |
| I-1 | status | Row 213 status: "**drafted**; settlement W1-01–W1-12 awaiting its verifier" | Professor (C203 form) | — | — |
| I-2 | W1-02, W1-06 | Row 213 C2 segment: "unless the next ideal is the Knower's own revision, which the map does not show [Int]; its remaining uncertainty "known and explicit" in part with E10's licence (§8.188 C3; CON-0083, provisional), its reduction withdrawn within the window by S0749"; C3 segment: "(CON-0083, provisional)" | W1 | — | as home |
| M-1 | status | Map 372 status: "drafted; settlement W1-01–W1-12 awaiting its verifier" | Professor | — | — |
| M-2 | W1-02, W1-06 | Map 372 C2 segment: "unless the next ideal is the Knower's own revision, which the map does not show [Int]; its remaining uncertainty "known" in part with E10's licence (CON-0083, provisional)"; C3 segment "(CON-0083, provisional)" | W1 | — | as home |
| M-3 | W1-03 | Map 372: "only" removed; "under the order by dimensions (and the product order), not under the order by determined values" | W1 | §8.190 C2 | as home |
| N-1 | W1-11 | W10: appended note (T5-08 reached and not listed; §8.147, §8.151, Ch. 1 §1.14.3 cited and not forecast; none constrained drafting; W1-07 traced to the homes cited through other homes' mappings) | W1 | — | — |
| N-2 | W1-07, W1-11; brief; W1 deviations | WINDOW-NOTES: three marked annotations (homes completed at settlement; the step-2 brief regenerated before dispatch; W1's deviations, §7) | W1; Professor | §2.8.8 L262, L282; §8.194 L48; §8.195 L32–36 | — |
| N-3 | change log | `08.99-change-log.md`: C204 row appended; its last sentence names the title (E-16) | Professor (C203 form) | — | — |

## 3. Non-edit dispositions

- **W1's concept verdicts** (REVIEW-REPORT §3) are recorded as its verdicts: no new concept; C1 PROVISIONAL and C2 PROVISIONAL, repaired by E-05–E-09; C3 VALIDATED in substance within its scope, with the normal repairs E-10–E-13, E-15, I-2, M-2; the C3 [Ded] on the two orders VALIDATED under §8.190 C2's (D, Det), the premise now explicit (E-10, E-11, E-13, E-15), and not holding under S0749's own representation, now recorded [Int]; the C1 [Int] (KnowledgeOS ⇏ Decision weaker than a prohibition) VALIDATED; Entity ≠ Role in direction with §1.14.3 VALIDATED. By source: S0746 and S0748 PROVISIONAL; S0747 VALIDATED; S0749 and S0754 VALIDATED with repairs.
- **W1's coverage** (§4): 60 inventory items, 51 COVERED, 1 DISTORTED (S0746 item 4, W1-01), 8 MISSING, one material (S0749 item 10, the withdrawal of "reduces", W1-02, E-07, E-08) and seven minor (W1-12, E-04; the K homonym of S0746 item 14 and S0754's "≠ ≠" chain, recorded here and not added: neither is relied on).
- **W1's map-line call** (W1-03): "only" was false under the product order; the map now reads "under the order by dimensions, not under the order by determined values", as §8.198 C3 does (M-3); under the product of §8.190 C2's two orders the increase also holds (D_t ⊂ D_{t+1}, Det unchanged), a clause §8.198 does not state; no further edit.
- **Source defects W1 lists** (S0754 L193's row slip and L28/L29/L41, recorded in §8.198; S0747 L107's 18.73, recorded at §8.197; S0747 L603–604, a malformed box): nothing relies on them; the box is typesetting.
- **W1's R2 judgement** (94 tier-D candidates at the draft, none needing a definition): recorded; the settled text's tier D is 97, the additions ordinary words or the sources' notation (§5).
- **W1's Limits**, recorded and not acted on by the Professor: settlements C196–C202 read by grep and disposition table, not whole, against the brief (§7); homes checked by extract (§8.184, §8.188, §8.189, §8.190, §8.193–§8.196, §8.147, §8.151, §1.14.3 L297–320, §2.8.8 L262 and L282, §5.4 L59–60, CON-0012, CON-0080, CON-0083, T5-08, T8-12, T8-13 (e), T9-15); `SUMMARIES/08.SUMMARY.md` not on its list, so summary lines were not checked; ROLE-CLASSIFICATION-PROPOSAL not opened; SOURCE-SIMILARITY figures not checked.
- **No question for the Principal** from W1 (§5).

## 4. R3 (`inbound_citations.py`, per claim "§8.198 C1"–"C3"; output `R3-SETTLEMENT.txt`)

Claim citations: none (0 for each claim). Section-only: 2, both under C1, the C204 change-log row and map line 372, which name the section and were updated by hand (N-3, M-1–M-3); index row 213 updated by hand (I-1, I-2). Concept hits (C1 80, C2 148, C3 148) are rows of the concepts the claims cite (CON-0080, CON-0083), not hosted concepts: spurious.

## 5. Checks on the settled text (`CHECK-REPORT-SETTLEMENT.md`, run 2026-12-05T06:48Z after the last edit to §8.198)

R1 0; R2 tier A/B/C 0, tier D 97; Q 0; M 164 resolved / 0 unresolved; T 0.
- **QC:** 1 qualified claim (C2), 3 flags, all kind V ("not adopted" L46, L48; "not shown independent" L49), the three W1 judged false alarms in Part B (Appendix A); the "in part" flag W1 confirmed (W1-08) is gone, the header now carrying it (E-07).
- **L:** 16 flags, every one a pairing false alarm: each quotation carries its own reference directly after it and the tool pairs it with the next item's. The 12 of the draft (WINDOW-NOTES L12) and four new, made by settlement text: .2 (ix) "Is the Sārathi role being performed correctly?" (L646) paired with (x)'s S0747 L647; C2 header "progressively reduces relevant uncertainty" (S0748 L120) paired with S0749 L65, L93, L109, three flags, those lines carrying S0749's withdrawal.
- **CC:** 11 flags, all for C2 ("in direction"; "in part"). The .1 (L9, L10, L12, L14), .5 (L77–79) and .6 (L85, L87, L89) flags are those W1 judged false alarms in Part B: none restates a C2 verdict carrying either qualifier (.1 L10 restates C1's, now "in the same direction", E-02). The new title flag (L1, "in part") was checked by hand: the title carries C2's I_{t+1} tension only, not its "in part" items; that check found the title lacking C2's condition on the next ideal, W1-06's drop at a further copy, corrected (E-16).
- **Section quote check** (`section_quote_check.py`): 267 quoted strings, 66 distinct not matched; on inspection, spans between two quotations, and book quotations (§8.190 C2's "Importance is a property of the decision …" and S0703's "Priority is not Knowledge"; "I don't know whether dimension X exists"; "no known gap"; E10's "the aspect is not even in the dimension set … only found by search"; Ch. 1 §1.14.3's "which act it may perform on which object", "Separate roles, not separate people", "recommends"; S0739's "Sañjaya-like epistemic role" through §8.197 C2; §8.188 C3's "unknown dimension"). No source quotation unmatched.

## 6. Measures

Findings 12 (high 2, normal 10, critical 0; R 4, N 8; role-tag findings 1); accepted 12. Edits E 16, I 2, M 3, N 3. Under X-7: five sources, 2,649 lines (S0747 holding two copies, L1–167 and L712–1250, read whole and counted once); the limitation (X-7 begun with X-1, the fresh session per window and the V2 default) stands as WINDOW-NOTES records it. The gate: 25 of 25 after this window; the consolidation is due and is not started.

## 7. Deviations

**The step-2 brief regenerated.** `window_briefs.py --step 2` was first run with `--review-dir` naming the window folder; it found no previous window and no changed theory. The brief was regenerated with `--review-dir 06-theory/manuscript/review` before dispatch, overwriting the first; W1 received only the second (sha256 `9adedeff63e5…`; STAGE-EVENTS `brief2`; WINDOW-NOTES annotation). Recorded; for the GE.

**W1's deviations (disclosed in REVIEW-REPORT-W1, §6 *Limits*).** (1) One command used a glob, `wc -l …/chapter_08/08.190-*.md`; it ran and matched only the §8.190 file, which is on W1's list; W1 then opened it by full name. (2) W1 read `CHECK-REPORT.md`, including the QC and CC flags, before its Part B hand check of row 213 and map line 372, so that hand judgement is not shown independent of the tool. (3) Settlements C196–C202 read by grep and disposition table, not whole, against the brief, and C203 and the consolidation S0685–S0723 read with their lines truncated (at 700 and 330 characters); all settled before the draft. Recorded as W1 states them; for the GE.

**The Professor's copies fix beyond W1's sites** (E-16): the title edit follows W1-06 in kind at a site W1 did not name, found by the settlement CC run (as C203's E-05). Recorded for the verifier.

**V1's own deviations (disclosed in `VERIFIER-REPORT-V1.md`, §7 *Your own deviations*).** Paths built from a shell variable: V1's first Bash command (`R=…`) was refused by the permission system and did not run; a later command (`B=…`, the uniqueness count of the old strings) ran, over one permitted file only. Two Bash calls began with `cd` to V1's scratchpad and then used only absolute paths (the `inbound_citations.py --help` and the R3 rerun). V1 also read S0745 L72–238 through `sed` and `diff` (on the allowed list, cited by §8.198) and ran line counts on listed files. Recorded as V1 states them; for the GE. W1's glob (above, (b)(1)) is the only glob of the window.

## 8. For the verifier (inputs, §6.5 (2))

This file §1–§7; `SETTLEMENT-DIFF.txt`; the sources at the lines in the "Read" column; the homes cited; `REVIEW-REPORT-W1.md`. The commission is the GE's.

## 9. Verifier's report

`VERIFIER-REPORT-V1.md` (sha256 `c44753946c66…`, `SHA256-VERIFIER-V1.txt`; saved verbatim by the GE at 07:03:39Z; commission `VERIFIER-COMMISSION-V1.md`, the GE's (sha256 `8ff84f4340ea…`), with a §7 task on (a) the step-2 brief regenerated, (b) W1's three deviations and (c) the Professor's copies fix E-16). V1, Sonnet, kos-lane-reviewer, fresh and blind, one verifier (v1.7 §6.5 control 2), dispatched by the GE at 06:51:56Z, after the GE's scope check `check_settlement_scope.py C204-S0746-S0754 8.198 12` passed 5/5 (06:50:53Z). V1's findings, as V1 states them:
- 24 edit rows: 17 faithful, 7 faithful in part (E-05, E-06, E-08, E-09, M-2, M-3, N-3), 0 not faithful.
- Diff against the record: no hunk without a row, no row without a hunk.
- Restatements: the title ("only"), map 372 (M-2, M-3, the homonym), the change-log row ("only"), L46 and L49 (E-08, E-09); items 5 and 6 of its §3 disclosed with no required fix.
- Non-edit dispositions not supported: 3 (the W1-03 map-line call; the W1 Limits range; §7(b)(3)'s omission of C203 and the consolidation read with truncated lines); one imprecision (the git-reliance sentence). §7 (a), (b)(1), (b)(2), (c) supported; R3 supported.
- Cost (the GE's measure): 302,645 tokens, 55 tool uses, 675 s.

## 10. Fixes after V1 (one round)

V1's 14 exact fixes, in its wording (V1 gave no labels; the GE's ids), each an exact replacement applied as a single editor edit, after the GE committed its string check `check_c204_v1_fixes.py` RED (`738986261`): §8.198 E-05 (C1 header, "[Ded, under the stated reading]" at §8.195 C1), E-06 (the same in *The Sārathi's functions*), E-08 (a) (the rise "from discovered, previously invisible dimensions", S0749 L107–109), E-08 (b) (the overlap list with its lines), E-09 (the overlap list in *Lineage*), restatement 1 (title: "changed by a later act, the Knower's (§8.188 C1; §8.197 C3)"); THEORY-MAP line 372 M-2 ("known and explicit", "explicit" in direction and "known" beyond it), M-3 fix A ("under the order by dimensions, not under the order by determined values"), restatement 2 (the homonym); change-log row N-3 ("K_t ⊆ Ω (§8.193 C1)"); SETTLEMENT §3 (the W1-03 call in its fix-A form; the W1 Limits range), the git-reliance sentence, §7(b)(3). The GE's string check then read 16/16 (2026-12-05T07:06Z).

Checks rerun after the fixes (`CHECK-REPORT-SETTLEMENT.md`, regenerated 07:06:37Z, superseding the run §5 describes, which V1 verified): R1 0; R2 tier A/B/C 0, tier D 97; Q 0; M 165 resolved / 0 unresolved; T 0; QC 3 flags, kind V, as §5; CC as §5; L 18 flags, the 16 of §5 and two new, made by E-08 (b): "based on which evidence" (S0748 L88) paired with the overlap list's S0746 L154 and S0748 L104, pairing false alarms. Section quote check: 267 quoted strings, 66 distinct not matched, as §5. `SETTLEMENT-DIFF.txt` keeps the state V1 verified; the fixes are this section's and the settlement commit's.

Recorded as V1 and the GE note them, not ruled on here; the open points go to the Principal:
1. **M-3 alternative B** (V1's Edits table): instead of fix A, add the product order at C3's header, the title, row 213 and .6. V1 gave it no exact wording; not applied (only fix A, V1's exact fix, was applied). Open for the Principal.
2. **V1's §3 item 6** (.1 item 4, "only to make it explicit"; S0749 L99 adds "more structured, and where possible more reducible"): offered "if the GE wants the fix", not a required fix; not applied. Open for the Principal with point 1.
3. **V1's §3 item 5**, disclosed and not a defect in V1's judgement: the title, row 213 and map 372 carry the C3 [Ded]'s premise by its label "[Ded, from the example's terms]", not by wording; .1 item 4 does not mention S0749's own representation; WINDOW-NOTES L15 keeps "The book holds the same division" as written.
4. **V1's record observation:** STAGE-EVENTS `settle-edits` (06:50:38Z) is stamped after the `check` row (06:48:30Z). The stamps are recording times: the settle-edits row was written after the check, the last edit to §8.198 (E-16) preceding the 06:48:30Z run; only the change-log row's last sentence (N-3) was edited after it, outside §8.198.
5. **V1's limits:** S0747 L169–543 not read whole; homes read at the cited blocks; §8.196 C2, §8.184 C2, §8.189 C4, §8.151 C2 and §5.4 not opened; the rulebook read at §6 only; the quote and line checks not run on its strings (rerun here, above).
