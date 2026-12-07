# C210 (S0784–S0786): settlement

*2026-12-07 (UTC). The Professor: session nrna1-67, a fresh session after the handover of the Professor nrna1-12 at a clean point for capacity (`HANDOVER-PROFESSOR-C210.md`, committed `b3d07f501`), under the decision 2026-12-05T20:12:41Z (b). Rulebook v1.7; X-7 continued; the consolidation interval 30 (`review/CONSOLIDATION-INTERVAL.tsv`). The GE: session nrna1-ba. Draft: `601034cba` (HANDOVER §1, the hash from the draft commit's own output). Input: `REVIEW-REPORT-W1.md` (sha256 in `SHA256-REVIEW-W1.txt`, 587f19c6…d026, saved verbatim by `save_handback.py` at 14:41:45Z). The step-1 inventory is `STEP1-INVENTORY-W1.md` (sha256 in `SHA256-STEP1-W1.txt`, 5824ebde…07e4).*

**Status: settled** (W1-01–W1-17; verified by V1 (`VERIFIER-REPORT-V1.md`, sha256 `8b31efb6c51032992cef3c2ae3e6f1ad01b500a9705e8c84441aa9a8b426e3a8`, one verifier under Rulebook v1.7 §6.5; commission the GE's, `b644700c8`; report and the GE's checks `8716b1b79`): 43 rows, 28 faithful, 15 faithful in part, 0 not faithful. V1's required exact fixes F1–F12, F18, F19 and F21 applied in its wording, with the optional F9b, F13, F14, F15, F16, F17, F20, F22 (both pairs), F23 and F24 (§9). The GE's checks `check_c210_v1_fixes.py` and `check_c210_settled_status.py` are run before the commit (§9). Working practice (1) applies (issued by 2026-12-03T19:04:20Z, an upper bound).)

**Git reliance (question 12 of the step-2 brief; the Principal's decision 2026-12-04T18:03:40Z).** W1 found none (REVIEW-REPORT-W1 §4, "Git (Q12)"): §8.204 holds no hash, commit time or commit file list; its stamps come from source filenames. This settlement added no git fact to the section. The draft hash `601034cba` in this file and in the change-log row comes from the previous Professor's handover. This session did not read it from git.

**Project-rule influence (D-T1, K10):** none found. W1 disclosed its starting context and used none of it for content. It says it checked the draft against the project's DDD framing under K10 only, pointing to its part 6, which records no K10 result; the mapping of the sources' "DDD" as their lens only is the draft's own note (WINDOW-NOTES).

**Files changed by this settlement.** Before and after are in `SETTLEMENT-DIFF.txt`, the `diff -u` of before-copies taken in the scratchpad at 14:46:38Z, before the first edit. No git history was used.
- `chapter_08/08.204-…md`: §8.204, with the title restated and the filename kept; status line L5.
- `chapter_08/08.00-index.md`: only the index row of §8.204, file line 219.
- `THEORY-MAP.md`: only line 378, the C210 window line.
- `chapter_08/08.99-change-log.md`: the C210 row appended, L501.
- `chapter_08/TODO.md`: unchanged (before-copy taken; the diff is empty).
- `review/C210-S0784-S0786/STAGE-EVENTS.tsv`: rows appended (two by `window_checks.py`, two by the Professor).
- `review/C210-S0784-S0786/WINDOW-NOTES.md`: one paragraph appended, the settlement.

**New in the window folder:**
- this file;
- `SETTLEMENT-DIFF.txt`, `CHECK-REPORT-SETTLEMENT.md`, `R3-SETTLEMENT.txt`.

`CHECK-REPORT.md` is the draft's run and was not overwritten.

**How the edits were made.** Every edit to the book is a single editor edit (Edit tool): an exact-match replacement whose old string occurs once. One attempt was refused because its old string occurred twice; it was redone with more context (I-1). No script, regex, pattern or sweep edited the book. The change-log row was added by one editor edit after the last row. STAGE-EVENTS was appended to by `printf >>` with the literal path and literal times.

## 1. Dispositions

Before acceptance, each finding was checked against the lines and homes it names, all read in this session at the cited place.

**Homes** (headers, and the cited lines where W1 gives them):
- §8.199 C2 L45: the two Knower positions, remote and "Knower + Actor".
- §8.199 C3 L57: yesterday's knowledge less complete and not necessarily false (§8.190 C3).
- §8.199 C4 L69: "O_t = (X_t, P_t, A_t, C_t, τ_t) with K_t^(A) ≠ K_t^(B) (S0760 L424–458) a restatement within the line of S0733's observation (§8.196 C1)"; d ∉ D^K_t ⇏ d ∉ 𝒟; s = (d, v, σ, e, τ); G_t = Krishna(K_t, Z_t, L_t, I_t, P_t, C_t).
- §8.200 C1 L29: Knowledge ≠ Relevance ≠ Priority (L444) and Guidance ≠ Decision (L531).
- §8.200 C2 L38: O = (X_t, P, A, C, τ, S), the third form, S-37.
- §8.200 C4 L62: S0767's M_t withdrawn for R_t; the six boundaries against Ch. 2's kinds of empty answer.
- §8.137 C1 L61: "'not truth' agreed; structural admissibility agreed in form; domain-semantic and boundary conformance, well-formed relations and lifecycle legality, a divergence; identity, reference integrity, history, contradiction and authority compatibility, agreed in form".
- §8.137 C2 L89, *Times*: valid_from and valid_until "for standing only (content validity a homonym, §8.136 C3); observed_at … have no field". *Pipelines, enumerated*: derived knowledge states "agree in form with no stored derived values (§9.20 Th3)".
- §8.137 C3 L109: knowledge as a property or a relation, not decided.
- §8.136 C2 L71: logical state kept apart from confidence; one object and scope before "both"; not-knowledge is not falsity. §8.136 C3 L94: validity intervals in form for standing only, a homonym and a gap for content; four definitions, none adopted.
- §9.20 L92, Th3: "R+C is R with a cache … outside the theory's 𝒮".
- §9.18 L67: the contested class.
- §8.129 C1 L53 (typed absences, the section's title); §8.129 C3 L101.
- §8.189 C1 L27 (the coverage percentage with a value only for a finite relevant set); C2 L38 ("an adviser's grades, no act (§8.170 C2)"); C4 L60.
- §8.203 C1 L29, C3 L47 (DecisionConflict), C4 L57.
- §8.202 C2 L38 (the reverse inclusion [Ded]); C3 L48 (S0776's four kinds of conflict).
- §8.134 C1 L60; §8.147 C1 L34 and C3 L53; §8.125 C1 L47; §8.151 C1 L53; §8.170 C1 L27; §8.181 C1 L28.
- CON-0156 (CONCEPT-REGISTER.tsv row 157), with its premises.

**Sources:**
- S0784: L125–139, L216–258, L310–314, L530–540, L620, L690–694, L900–936, L1096–1104, L1156–1162, L1232–1256, L1628, L1838–1842, L2060–2077.
- S0785: L38–58, L94–120, L150–163, L320–325, L1721–1725, L1932–1936, L1963, L2136.
- S0786: L40–46, L77–81, L143–164, L198–210, L250–254, L286–320, L600–612, L634–638, L698–738.

| W-nn | Sev | Class (reviewer's) | Disposition | Resolved where |
|---|---|---|---|---|
| W1-01 | high | missed home | accepted | title; .1 item 2; C2 header and *Relative to a knower*; .4 knower entry and C2 challenge; index; map 378 (E-02, E-07, E-16, E-19, E-33, E-34, I-1, M-1) |
| W1-02 | high | home misapplied or source narrowed | accepted | title; C5 header and *Contradiction*; .4 C5 challenge; index; map 378 (E-04, E-27, E-30, E-35, I-1, M-1) |
| W1-03 | high | home misapplied or source narrowed | accepted | title; C2 header and *Operations, not components*; index; map 378 (E-02, E-16, E-20, I-1, M-1) |
| W1-04 | high | dropped qualifier | accepted | title; C5 header and *Time, support and Zero*; index; map 378 (E-04, E-27, E-31, I-1, M-1) |
| W1-05 | high | missed home | accepted | title; C5 header and *Coherence kept apart*; index; map 378 (E-04, E-27, E-29, I-1, M-1) |
| W1-06 | high | home misapplied or source narrowed | accepted | title; C5 header and *Conflict*; index; map 378 (E-04, E-28, E-32, I-1, M-1) |
| W1-07 | high | missed home | accepted | title; .1 item 1; C1 header and *A synthesis*, *Invariants*; .4 S-37 entry; index; map 378 (E-01, E-06, E-10, E-12, E-13, E-15, E-33, I-1, M-1) |
| W1-08 | high | home misapplied or source narrowed | accepted | title; C1 header and *Challenge*; index (E-01, E-11, E-14, I-1) |
| W1-09 | normal | other | accepted | title; .1 item 3; C3 header and *The ladder*; .4 C3 challenge; .6; index; map 378 (E-03, E-08, E-23, E-25, E-34, E-36, I-1, M-1) |
| W1-10 | normal | other | accepted | title; C3 header and *Justified true belief*; .6; index; map 378 (E-03, E-24, E-26, E-36, I-1, M-1) |
| W1-11 | normal | home misapplied or source narrowed | accepted | title; .1 item 2; C2 header and *Operations, not components*; index; map 378 (E-02, E-07, E-16, E-20, I-1, M-1) |
| W1-12 | normal | home misapplied or source narrowed | accepted | C5 header and *Time, support and Zero* (E-27, E-31) |
| W1-13 | normal | other (source defect) | accepted, in part for one point | .2 tensions (xi)–(xiii) (E-09). W1 writes that the file has 𝓔 for Entity at L1934. On reading, the file writes `\mathcal E` (L1723, L1934), the same LaTeX as its evidence component ℰ_t (L1963). The double use is the file's own, so .2 keeps the rendering ℰ and records the double use in (xii) |
| W1-14 | normal | missed home | accepted | the kinds of gap in .4, not in C1 (W1 allows "C1 or .4"; the taxonomy is in S0784's reply, C2's range); A4's correction in the C5 header and a new bullet *The Arjuna correction*; index; map 378 (E-28, E-32, E-33, I-1, M-1) |
| W1-15 | normal | dropped qualifier | accepted | .1 item 3 ("the shorter chain this one extends"); .6 last item ("in direction") (E-08, E-37) |
| W1-16 | normal | other (administration) | accepted, in the window's records | every home W1 names was read at its line before acceptance (above); the WINDOW-NOTES paragraph records it (N-2). The previous Professor accepted W1-16 in its handover (HANDOVER §2 item 6) |
| W1-17 | normal | home misapplied or source narrowed | accepted | C5 header and *Status*; index (E-28, E-32, I-1) |

**Unnumbered points accepted:**
- W1's smaller point 1: Knowledge State ≠ Conflict Free State is now mapped to the contested class (§9.18 L67) as well (E-18, E-22).
- W1's smaller point 2: "resolves S0783's 𝒜_t" now reads "proposes, within the line" (E-17, E-21).
- W1's [I] note on coherence (its concept-verdict table): coherence, as a conjunction of must-nevers, holds of the empty state. This is consistent only because adequacy and completeness are kept apart, which C5 now states (E-29).
- W1's challenge records: C3 *ladder* and C5 *contradiction* were inadequate as drafted and are restated, and a C2 *knower mapping* challenge is added (E-34, E-35).
- W1's coverage note "Coherence of a knowledge state has no theory-map topic": recorded, no edit. A topic line is a map change outside this window's line. It is for the consolidation.

## 2. Change record (§6.5 (1))

Tags: E-nn for §8.204; I-n for the index row of §8.204 (file line 219); M-n for THEORY-MAP line 378; N-n for other files. Origin is "W1" where W1's correction is followed in substance and wording, "W1 (substance); Professor (wording)" where the wording is the Professor's, and "Professor" where the edit is the Professor's own.

| Tag | Finding | What and where | Origin | Qualifier carried |
|---|---|---|---|---|
| E-01 | W1-07, W1-08 | title (L1): the line S0760–S0783; Statement a departure and a tension within the file [Int]; Challenge an aggregate with a categorical result, its form unstated [Int] | W1 (substance); Professor (wording) | — |
| E-02 | W1-01, W1-11, W1-03 | title: the knower-relative state a restatement within the line of S0760's K_t^(A) ≠ K_t^(B) (§8.199 C4), no counterpart in D; the history in direction with §8.203 C4's [Ded] on ℋ_t; Zero and Lord the line's own correction, no home; a persisted derived view a cache, in form with §9.20 Th3 | W1 (substance); Professor (wording) | in direction; in form |
| E-03 | W1-09, W1-10 | title: the ladder not an inclusion of items; L323's reverse inclusion; K_t ⊂ Ω glossed a subset (L162), holding of the tuple only as its components' members; T_A read as a truth assessment; both tags "with an Int step" | W1 (substance); Professor (wording) | with an Int step |
| E-04 | W1-05, W1-02, W1-04, W1-06 | title: the coherence predicates with §8.137 C1; contradiction in direction with §8.203 C1's [Ded], merging not stated; the validity interval for standing only, for content a homonym and a gap; four conflict forms a variant | W1 (substance); Professor (wording) | in form; in direction; for standing only |
| E-05 | — | status line L5: "drafted; reviewed W1; settlement edits applied, awaiting verifier V1", working practice (1) with its time | Professor | — |
| E-06 | W1-07 | .1 item 1: the pieces back to earlier windows; the statement defined as an assertion, then the same as a proposition | W1 (substance); Professor (wording) | — |
| E-07 | W1-11, W1-01 | .1 item 2: for the history, the correction the book's finding points to; for Zero and Lord, the line's own; the state relative to knower, purpose and context, as the line had done for two observers | W1 (substance); Professor (wording) | for the history … for Zero and Lord |
| E-08 | W1-15, W1-09 | .1 item 3: "the shorter chain this one extends"; K_J inside K_A; the last step and a tuple | W1 (substance); Professor (wording) | extends |
| E-09 | W1-13 | .2 tensions: (xi) S0784's Statement (L248, L256, L236), three Sārathi signatures (L692, L1234, L1840), E for Entity and Evidence (L220, L312); (xii) S0785's L154 against L323, Σ ∈ Σ (L2136), one script E for Entity, the relationship's terms and ℰ_t (L1723, L1934, L1963); (xiii) S0786 L636; L700 against L709 | W1 (substance); Professor (wording; the script-E point corrected, §1) | — |
| E-10 | W1-07 | C1 header: the range S0760–S0783 with S0760's 𝒟 and guidance function (L127, L692; §8.199 C4), O_t (L137, L156; §8.200 C2; §8.199 C4), Z_t with R for M (L620; §8.200 C4), L902 and L908 (§8.200 C1); Statement a departure and a tension (L248, L256, L236; §8.199 C4) [Int] | W1 (substance); Professor (wording) | — |
| E-11 | W1-08 | C1 header: an aggregate of four challenges with a categorical result (L532), its form, weights and threshold unstated; S0779's scalar calculus not restated | W1 | — |
| E-12 | W1-07 | C1 header: L934 in direction with CON-0156, within its premises, and with §8.199 C3 | W1 (substance); Professor (wording; §8.199 C3 added) | in direction; within its premises |
| E-13 | W1-07 | C1 *A synthesis*: the further homes; the range; the departure, pointing to .2 (xi). "Nothing in it is new to the line" deleted | W1 (substance); Professor (wording) | — |
| E-14 | W1-08 | C1 *Challenge*: the categorical result (L532); S0779's reasons (S0779 L412–418); the scalar calculus not restated | W1 | — |
| E-15 | W1-07 | C1 *Invariants*: L934 sentence added | W1 (substance); Professor (wording) | in direction; within its premises |
| E-16 | W1-01, W1-11, W1-03 | C2 header: derived from the observation model (L1100); a restatement within the line of S0760's K_t^(A) ≠ K_t^(B) (§8.199 C4; §8.200 C2; §8.199 C2); no counterpart in D (§8.147 C1; §8.137 C3); the history in direction with §8.203 C4 on ℋ_t; Zero and Lord the line's own correction, no home, a fixed-point condition, not a membership; the derived view a cache (§9.20 Th3; §8.137 C2), a divergence (§8.134 C1) only where read as a stored state not recomputed or as conferring standing. The lineage through §8.189 C2 and "no home" deleted | W1 | in direction; in form; only where |
| E-17 | smaller point 2 | C2 header: "the line proposing a reading of S0783's 𝒜_t" | W1 | — |
| E-18 | smaller point 1 | C2 header: Knowledge State ≠ Conflict Free State in direction with the contested class (§9.18 L67) | W1 | in direction |
| E-19 | W1-01 | C2 *Relative to a knower*: L1100, L1160; §8.199 C4, §8.200 C2, §8.199 C2; no counterpart in D | W1 | — |
| E-20 | W1-11, W1-03 | C2 *Operations, not components*: §8.203 C4 for the history only; Zero and Lord the line's own correction, no home, fixed-point condition; L1254 quoted; the cache (§9.20 Th3; §8.137 C2); the divergence only where | W1 | for the history; only where |
| E-21 | smaller point 2 | C2 *Two histories*: "proposes, within the line, a reading of" | W1 | — |
| E-22 | smaller point 1 | C2 *Scope and coherence*: the conflict held in the state in direction with the contested class (§9.18 L67) | W1 | in direction |
| E-23 | W1-09 | C3 header: the first three links components (L159–161); K_J within K_A (L323), the reverse inclusion (§8.202 C2); K_t ⊂ Ω glossed a subset (L162), K_t a tuple (L115), Ω (L42); tag "with an Int step" | W1 (substance); Professor (wording) | with an Int step |
| E-24 | W1-10 | C3 header: "with an Int step: T_A read as a truth assessment, which the file does not gloss" | W1 | Int step |
| E-25 | W1-09 | C3 *The ladder*: Ω quoted (L42); the glosses for the first three links; the L323 reverse inclusion; L162's subset gloss; the Int step named | W1 (substance); Professor (wording) | Int step |
| E-26 | W1-10 | C3 *Justified true belief*: "read as a truth assessment (an Int step …; "evaluated as true", L96)" | W1 | Int step |
| E-27 | W1-05, W1-02, W1-04, W1-12 | C5 header: Coherence ≠ True and the predicates with §8.137 C1; contradiction in direction with §8.203 C1's [Ded], merging not stated; ValidityInterval and ObservedAt (L313–319) for standing only, a homonym and a gap for content (§8.136 C3; §8.137 C2); 𝒵_t with logical state kept apart from confidence (§8.136 C2), L293–302. "§8.189 C1" deleted here | W1 (substance); Professor (wording) | in form; in direction; for standing only |
| E-28 | W1-14, W1-06, W1-17 | C5 header: A4 (L606–611) in direction with §8.189 C4; four conflict forms (L719–736) a variant, epistemic conflict new (L730), "And there may be more." (L736), decision conflict with §8.203 C3; "an adviser's grade, no act (§8.189 C2)" | W1 | in direction |
| E-29 | W1-05; W1's [I] note | C5 *Coherence kept apart*: the predicates with §8.137 C1 (L45, L145–154, L158–163); the empty state coherent, consistent because adequacy and completeness are kept apart (L33–45; L79), an Int step | W1 (substance); Professor (wording) | in form; a divergence in the domain reading |
| E-30 | W1-02 | C5 *Contradiction*: the merging sentence replaced: S0786 does not set the two kinds against each other; in direction with §8.203 C1's [Ded]; merging not stated (L728–733) | W1 | in direction |
| E-31 | W1-04, W1-12 | C5 *Time, support and Zero*: ValidityInterval and ObservedAt; the evidence distinctions (L290–302); §8.136 C2 in place of §8.189 C1 | W1 | for standing only; in direction |
| E-32 | W1-14, W1-06, W1-17 | C5: new bullet *The Arjuna correction* (L602–611); *Conflict* a variant with the six and four kinds listed, L730, L736, §8.203 C3; *Status* §8.189 C2 | W1 | in direction |
| E-33 | W1-01, W1-07, W1-14 | .4: the knower entry restated (no "no home"); new entries S-37 and *Kinds of gap* (S0784 L2062–2075; §8.200 C4; §8.129 C1) | W1 | — |
| E-34 | W1-09, W1-01 | .4 challenges: C3 *the ladder* restated (L162, L323); new C2 *the knower-relative state* | W1 (substance); Professor (wording; the rival is the Professor's) | in part |
| E-35 | W1-02 | .4 challenge C5 *contradiction*: the strongest rival, granted; the claim restated | W1 | — |
| E-36 | W1-09, W1-10 | .6: the ladder item and the K_J item "with an Int step", with L323 and L162 | W1 | Int step |
| E-37 | W1-15 | .6 last item: "agree in direction that it need not" | W1 | in direction |
| E-38 | — | the L323 phrase, a LaTeX `\text{}` form, given unquoted in .2 (xii), the C3 header and C3 *The ladder*, after the section quote check | Professor | — |
| I-1 | all | index row 219, six editor edits: status; the range and departure; the knower, the history, Zero and Lord, the cache; the ladder and T_A; C5's coherence, contradiction, validity, conflict, A4, grade; S-37 and the kinds of gap among the inputs | W1 (substance); Professor (wording) | as in E-tags |
| M-1 | all | map line 378, three editor edits: status; C1–C3 as in E-tags; C5 and the inputs | W1 (substance); Professor (wording) | as in E-tags |
| N-1 | all | change-log row L501 | Professor | — |
| N-2 | W1-16 | WINDOW-NOTES: one paragraph appended (the handover, the homes read, the QC and Unhomed bullets superseded) | Professor | — |
| N-3 | — | STAGE-EVENTS: "takeover" and "settlement" rows appended (two "check" rows appended by `window_checks.py`) | Professor | — |

Counts: 38 E-tags, 1 I-tag, 1 M-tag, 3 N-tags.

## 3. Non-edit dispositions

- **W1's Limits.** W1 ran no tool on scratch copies: the copy list has 390 files, and a literal `cp` per file was impractical. It did R3 by grep and checked about 20 quotations by hand. The Professor's own runs of `window_checks.py`, `section_quote_check.py` and `inbound_citations.py` on the text after the settlement edits are in §4 and §5.
- **W1 did not verify** the STAGE-EVENTS "read" row's time (W1 §6). It remains a recording time, as WINDOW-NOTES states. This settlement did not open READ-LOG or START-TIMES.
- **W1's verdicts** (C4 VALIDATED; C1, C2, C3 and C5 PROVISIONAL; no new concept) are taken as W1's grades. They change no text beyond the findings.
- **TODO:** unchanged. W1-14's kinds of gap are recorded as input in .4, and the knower-relative state is no longer unhomed (W1-01).
- **The term "action"** (W1's R2 note: Sārathi's a_t against the book's act; S0786 renames it e_t, L573): the C2 and C5 text already says "a_t is a NextEpistemicAction" and "e_t = EpistemicAction". No edit; noted for V1.

## 4. R3 (`inbound_citations.py`, "§8.204 C1"–"C5"; output `R3-SETTLEMENT.txt`, 14:58:37Z)

- No claim-level citation of §8.204 exists anywhere (claim: 0 for C1–C5).
- Section-only: map line 378 for each claim, restated in this settlement, and, from a rerun after the change-log row was written, change-log line 501 (N-1), the settlement's own row, which restates no claim. The index row is in §8.204's own index and is restated (I-1).
- Concept: 109 lines for C1. The tool takes CON-0156 as a concept "at the claim" because C1 now cites it (E-12). CON-0156 is hosted at §8.10 C2, not at §8.204, so these lines cite §8.10's concept, not §8.204. This is a tool observation for the GE (§7 item 9).

## 5. Checks on the text after the settlement edits (`CHECK-REPORT-SETTLEMENT.md`, a new --out, final run 2026-12-07T14:58:07Z after E-38; `CHECK-REPORT.md`, the draft's run, kept)

- **Summary:** R1 0; R2 tier A/B/C 0, tier D 67; Q 0; M 200 resolved / 0 unresolved (4 other address forms counted, not checked); T 0.
- **R2 (tier D 67).** None needs a definition. The ten new against the draft's run are source terms defined in context (knower-relative, well-typed, categorical, equivalent, gloss, derive) or ordinary words (departure, address, even, because). "variant" is the book's own restatement class ("a variant within the line", §8.199 C2).
- **L (4 flags):** each a pairing false alarm. Three stand as recorded in WINDOW-NOTES (line 42, "currently accepted/active", S0783 L51; line 50, "The Knowledge State contains all assertions." twice, S0785 L161). The new one is at line 43: "A valid Knowledge State may contain unresolved tensions." is S0784 L1628, checked by `sed -n`. The tool paired it with §9.18 L67, which E-22 added to the same line.
- **QC (20 flags):** 18 H flags: each claim's qualifiers are in its header and carried in its body bullets. No claim has a closing verdict line, as at §8.201–§8.203. 2 R flags, "for S0507" at index L219 and map L378: the segment is "as §8.137 C2 holds for S0507", a citation of how the home treats another source, not a narrowing of C2. The index carries "only where read as a stored state"; the map carries "a cache (§9.20 Th3)" and claims no divergence. For V1.
- **CC (75, advisory):** dispositioned by kind as in WINDOW-NOTES. The .1 items now carry their qualifiers (E-07, E-08); .5 lines are devices; .6 lines carry their claim's tags (E-36, E-37); index and map carry the qualifiers of the segments they restate.
- **Section quote check** (`section_quote_check.py --section 08.204 --sources S0784,S0785,S0786,S0779,S0783`: 167 strings; 15 distinct candidates after E-38). On inspection they are spans between two quotations and "the reply". Before E-38 there was one more candidate, the L323 LaTeX phrase, which E-38 unquoted. No source quotation is unmatched.

## 6. Measures

- **Findings:** 17, all accepted (W1-13 in part for one point; W1-14 placed in .4 rather than C1; W1-16 in the records); R 9, N 8; role-tag findings 0.
- **Edits:** 38 E-tags, plus I-1, M-1 and N-1–N-3.
- **Draft-to-review interval:**
  - draft commit `601034cba` (time not read: no git);
  - step 1 saved 14:30:46Z;
  - step 2 saved 14:41:45Z;
  - handover 14:42:27Z;
  - before-copies 14:46:38Z;
  - final settlement check 14:58:07Z.

## 7. Deviations

Deviations are reported to the GE. The Professor does not rule on them.

1. **The change of Professor (decision 2026-12-05T20:12:41Z (b)).** The Professor nrna1-12 handed over at a clean point for capacity, after W1's report and before the settlement (HANDOVER-PROFESSOR-C210.md). The fresh Professor nrna1-67 continues. This is recorded, not a deviation in itself. The 100-source count starts at 0 in this session. The handover gives 24 of 100 for nrna1-12 after C210.
2. **A regex search of the chapter index** (the Professor's deviation). The first filename lookup ran `grep -n -o -E` with a pattern on `08.00-index.md`, beside a fixed-string `grep -F` in the same command. The regex matched nothing. The filenames were then taken from the rows the fixed-string search found, by `sed -n` on their line numbers and `cut -d'`' -f2`.
3. **A no-op shell loop** (the Professor's deviation). That `sed -n` command began with `for n in …; do :; done;`, a loop that did nothing. No path or value was held in or built from its variable. The access rules bar loop variables without exception.
4. **One editor edit with a wrong old string** (the Professor's slip). An Edit on WINDOW-NOTES was sent with an old string that did not occur, so it changed nothing. The two intended edits followed.
5. **STAGE-EVENTS order.** `window_checks.py` appended "check" rows at 14:56:31Z and 14:58:07Z, as it does at each run (WINDOW-NOTES, tool observation). The Professor's "takeover" row, stamped 14:46:38Z, was written at 14:59:17Z after them, so the file is not in time order there. It is a recording time.
6. **Commands joined by `;`.** The `diff -u` commands for SETTLEMENT-DIFF were joined by `;`, because `diff` exits 1 when files differ. No check was piped, and no check came before `&&`.
7. **W1-13, one point not accepted as written.** W1 writes "the file has 𝓔". The file writes `\mathcal E`, also used for ℰ_t (§1). Recorded for V1.
8. **Deviations reported by the previous Professor and W1, carried here unruled** (HANDOVER §3; WINDOW-NOTES; REVIEW-REPORT-W1):
   - nrna1-12: the quotation-form and L652 errors, fixed before the draft commit; one `;` instead of `&&` after `close_source.py S0786`; `$(date -u …)` inside `printf` for STAGE-EVENTS times; the homes cited "not reopened" (W1-16).
   - W1: one command began with an unused assignment `F=x;` (no path held); no tool run and no file copied.
9. **Tool observations** (for the GE; not ruled on):
   - `inbound_citations.py` takes a concept cited in a claim as hosted there (§4).
   - `line_ref_check.py` pairs a quotation with a § reference on the same line (§5), as at C208 and C209.
   - `qualifier_check.py` reads "as … holds for S0507" as a narrowing (§5).
   - From the handover: `window_briefs.py --step 2` printed "previous window: None"; `save_handback.py` reported "2 candidates".
10. **What this session did not open:** READ-LOG, START-TIMES, `02-FILES.jsonl`, EXCLUDED-CORPUS.tsv and the never-open S-IDs. It read no corpus source in index order (count 0); it read lines of S0784–S0786, already read whole in this window, to check W1's citations. It used no git command but the commit of its own records.
11. **V1's own deviations (from V1's report §8; the Professor does not rule on them).** V1 reports:
    - regex greps (`grep -n -E`) on the contents of named book files: `^\*\*C[1-4]\.` on §8.203 and §8.189, `^\*\*C1\.` on §8.134 and §8.129, and one `grep -n -o -E` on §8.202, repeated with fixed strings. These were content searches, not filename searches;
    - whole-file searches of sources open only at cited lines: S0776 ("Emotional"), S0783 ("Resolved", "A_4", "Arjuna has") and S0779 ("Epistemic", "Conflict_"), and in-window S0784;
    - a rerun of `inbound_citations.py` with `--root`, writing nothing, and `--help`;
    - commands joined with `;` and `echo`.

    V1 used no glob, no `cd`, no variable, no loop and no git. It could not open §8.197 and did not open §8.10 C2.
12. **The before-copies for V1's fixes** were taken at 15:22:48Z, before the first fix, after the GE's commit `8716b1b79` (V1's report and the RED checks). Every fix is a single editor edit in V1's exact wording. F9b was applied before F7, since their old strings overlap at "; whether". F14's new string contains its old one. Each old string occurred once when its edit was applied.

## 8. For the GE

- **Scope check:** `check_settlement_scope.py C210-S0784-S0786 8.204 17`. The Professor ran it read-only before the commit: S1, S2 (39 tags), S3, S5 and S6 PASS. A first attempt with the finding list as the third argument failed on argument parsing and checked nothing.
- **For V1:**
  - W1-13's script-E point (§1; §7 item 7);
  - W1-14 placed in .4, not C1;
  - the C2 challenge added by the Professor (E-34);
  - the K_t ⊂ Ω Int step's wording (E-03, E-23, E-25);
  - the QC R flags "for S0507" (§5).
- **Gate:** 30 of 30 after this window. The consolidation of the span after S0754 follows C210; it waits for the GE's measurement commission and the Principal's decisions.
- **The 100-source count:** 0 of 100 in this session (nrna1-67).

## 9. Verifier V1 and its fixes

- **V1:** commissioned by the GE (`b644700c8`). Report `VERIFIER-REPORT-V1.md` (sha256 `8b31efb6c51032992cef3c2ae3e6f1ad01b500a9705e8c84441aa9a8b426e3a8`, `SHA256-VERIFIER-V1.txt`), saved verbatim from V1's transcript by the GE and committed with the GE's two checks (`8716b1b79`). The GE's scope check at `c4e7244ea` passed 5/5 (15:03:57Z).
- **Figures:** 43 rows (E-01–E-38, I-1, M-1, N-1–N-3); 28 faithful; 15 faithful in part (E-08, E-09, E-12, E-15, E-18, E-19, E-20, E-22, E-27, E-28, E-30, E-32, E-33, E-35, M-1); 0 not faithful. No hunk without a row and no row without a hunk.
- **Required fixes applied,** each in V1's exact wording and each a single editor edit:
  - F1 (C1 header) and F2 (C1 *Invariants*): "less complete and not necessarily false";
  - F3 (C2 *Operations, not components*): "may eventually be legitimate";
  - F4 (C2 header) and F5 (C2 *Scope and coherence*): the contested class "for conflicting evidence on one item (§9.18 L67, through §8.189 C4)";
  - F6 (C5 *Contradiction*), F7 (C5 header) and F8 (.4 C5 challenge): "does not set … against each other", with L738;
  - F9 (C5 *Contradiction*): §8.203 C1's [Ded] "with an Int step", with S0779 L177;
  - F10 and F11 (.1 item 3);
  - F12 (.4 kinds of gap: a question, not a result; in part with §8.200 C4; in direction, per input, with §8.129 C1);
  - F18 and F19 (map L378);
  - F21 (§4 above).
- **Optional fixes, each recorded:**
  - F9b applied (C5 header, "[Ded, with an Int step]");
  - F13 applied (C5 *The Arjuna correction*: the earlier version not in the window, S0783 L492, L495);
  - F14 applied (C5 header, "on the reading that the earlier version is S0783's");
  - F15 applied (.2 (xiii), "an apparent tension only");
  - F16 applied (C2 *Relative to a knower*, L1160's own sentence);
  - F17 applied (.4 knower entry, S0786 L411 with no knower among its arguments; "for S0784");
  - F20 applied (map L378, the validity interval "in form … a homonym and a gap");
  - F22 applied, both pairs (§1 homes: §8.137 C1 L61; §8.137 C2 L89, *Times*);
  - F23 applied (§2 row E-30);
  - F24 applied (the project-rule line above).
- **The V1 fixes' diff:** `SETTLEMENT-DIFF-V1.txt`, the `diff -u` of before-copies taken in the scratchpad at 15:22:48Z (§7 item 12) against the files after the fixes and the settled status lines. It covers §8.204, the index, the map, the change log, SETTLEMENT.md, WINDOW-NOTES, STAGE-EVENTS and TODO (TODO unchanged).
- **V1's observations without a fix** (recorded; the Professor does not rule on them):
  - V1 observation (.4 L86): .4 still lists "S0786's findings, not a score (L451–472) (C5)" under "the coverage question (§8.189 C1)". This is an input listing, not the replaced "in direction with" claim. No edit.
  - V1 observation (L567): S0786 L567–573 gives its reason for renaming a_t to e_t (confusion with the human's action), and the section does not record it. Not needed for the disposition in §3. No edit.
  - V1 observation (question 12): the git-reliance question is numbered question 11 in V1's commission and question 12 in this record and in W1's report (its "Git (Q12)"). The brief is closed to V1, so V1 does not judge it. For the GE.
  - V1 observation (`-o -E`): W1's own `grep -n -o -E` on the index and on §8.204 (REVIEW-REPORT-W1, commands 4 and 14) is not carried in §7 item 8, although §7 item 2 treats the Professor's regex search as a deviation. Whether W1's brief barred a regex, V1 cannot see. Carried here for the GE; not ruled on.
  - V1 observation (upper bound): the time of working practice (1), "issued by 2026-12-03T19:04:20Z, an upper bound", was not found in the files V1 could open (a fixed-string search of RULEBOOK-v1.7). The status form follows §8.203's. Reported, not shown.
- **V1's own deviations:** §7 item 11.
- **Checks:** `check_c210_v1_fixes.py` and `check_c210_settled_status.py` (the GE's, `8716b1b79`) are run on the text after V1's fixes and the settled status lines, before the commit. The results are in the report to the GE.
