# Rulebook v1.5: improvement report

| Field | Value |
|---|---|
| Status | **Report by the Governance Engineer, 2026-12-01**, on the improvement round the Principal directed (decision record 2026-12-01T21:52:57Z). Nothing is in force; v1.4 and the index of working instructions stay in force |
| Deliverables | A: `RULEBOOK-v1.5-DRAFT.md` (complete candidate) · B: this report · C: `RULEBOOK-v1.5-TRACEABILITY.tsv` (136 rows; also the rule-responsibility analysis) · D: `checks/check_rulebook_v15.py` (15 checks, written before the revision) |
| Labels | **[V]** checked in the files or by the checks · **[I]** interpretation · **[U]** not established |

## 1. Executive summary

- The candidate is now **complete and self-contained**: every v1.4 rule is carried verbatim or marked as changed, every working instruction has a disposition, and every change carries its basis and a status (in force / decided / **[proposed]** / open / history) [V].
- **Provenance was corrected:** nothing proposed is presented as decided. W12, the review design, the fresh session, the pilot practices, the settlement-edit check and the qualifier tool's demotion are all marked **[proposed]**, each with the decision or evidence it rests on [V].
- **The checks were written first** and failed on the change-only draft (5 of 14); they pass on the candidate (15 of 15). One added check (T11) caught four rules I had labelled "retained" although I had folded instructions into them; they are now "modified" [V].
- **The main architectural finding** answers the Principal's central question: the rules are weighted toward verification and governance (28 and 19 live rules) and are thinnest on the primary mission, **source reconstruction (5) and integration (4)** [V]. The candidate strengthens both (reconstruct first, search by role, repeated material), but **no rule yet measures whether the knowledge of a source was fully extracted** beyond the blind inventory's coverage check (§8, risk 1).
- **Recommendation: ready for the Principal's architectural review, not yet for approval without it.** The checks are structural; the semantic review is mine alone.

## 2. The Principal DDD Architect's findings, addressed

| ID | Finding | What was done | Where |
|---|---|---|---|
| F1 | Decision provenance | Every rule has a status mark; matrix basis column; check T4 verifies every cited decision timestamp exists; T7c requires a decided row to cite one. **W12:** the record (2026-11-30T13:15:05Z) says "accepted in principle as a candidate for the post-pilot rulebook revision", so it is marked [proposed], with that basis | header; §2.3a; matrix |
| F2 | Role criteria unresolved | The criteria **are** approved (W8, 2026-11-11T15:46:09Z); what is open is a missing sub-type. Stated as a known gap with its interim handling (status open) | §4 roles; N-14 |
| F3 | Evidence vs adoption | Each [proposed] rule states its evidence and its limit (e.g. the fresh session: "about level and does not show equivalence"; the review design: "do not show it is reliable in general") | §12 |
| F4 | Dependencies | New §14 classifies 39 artifacts (normative, procedural, tooling, template, record, informational); check T9 ensures every artifact named in the rules is classified; "tools implement rules, never define them" | §14 |
| F5 | Not self-contained | All retained v1.4 text carried verbatim (check T11); no "as v1.4" reference remains (T1) | whole text |
| F6 | Window boundary | Precedence order: never split a source → hard 4,000-line cap on in-order sources (a longer single source is its own window) → 5, or 10 for a stated coherent series → added sources outside the cap → two commissions above 5 | §3 the window |
| F7 | P4 | Renamed "Faithful to the source, judged by the theory"; §6.5 "the source decides what the source says" | §0; §6.5 |
| F8 | Independence | [P3] now says independence is shown **in process**; between models of one family it is "not shown, and is never claimed" | §0 |
| F9 | Repeated material | Kept whole; its five points each have one responsibility (reading, difference, lineage, family, review); thresholds stated (similarity about 20%) | §2.3a |
| F10 | Review burden | Each safeguard is tied to evidence (pairs: second-reviewer findings in every section; Part B: 14 hand-found drops); nothing added without evidence; no second step-2 review | §6, §12 |
| F11 | Qualifier figures | Denominators stated: 4 of 59 unique flags confirmed; about 4 of about 25 hand-found drops (the Professor's estimate, approximate) | §2.8 |
| F12 | Settlement-edit check | Made a procedure: one row per citation edit with five fields; pass = every row present and consistent; verified at the next step 2 | §6.5 |
| F13 | Measurement | Rates per 1,000 lines, with a comparability statement: indications only, no quality equivalence | §10 |
| F14 | Planted-gap test | Seven numbered steps (plants, custody, blinding, review, scoring, two-stage settlement, counts) as practised; nothing added | §12 |
| F15 | Amendments | Five kinds of later decision; only amendments and interpretations enter the rulebook | §13 |
| F16 | Traceability | 136 rows: 84 v1.4 items, 38 index rows, 14 new rules; every row with disposition, status, basis, concern, responsibility (checks T2, T3, T5, T7, T8) | matrix |

## 3. Other findings from the improvement round

1. **A provenance gap of my own:** the remedy "a second blind inventory when a draft may have been primed" was instructed for C160 through a line I drafted and the Principal sent, but it was never recorded in the decision record. The matrix says so (K8 row); the rule is [proposed].
2. **Four silent folds:** v1.4 §2.17, §6.10, §7.1 and §10.5 had working instructions folded into their wording while marked "retained"; check T11 found them; relabelled "modified".
3. **A defect in my own check:** T4 first cut timestamps at their first colon and reported five false failures; fixed and rerun.
4. **History removed from rule text:** two v1.4 parentheses that were history ("Evidence: of the first four skims…", "tool extension, tested first on…") are dropped; the matrix records it.
5. **Schedules are not rules:** T1–T3 (Ch. 10 plan, the chain of turns, turn 3) are retired from the rulebook as history; the decision record keeps them.

## 4. Changes made, with locations

See the matrix (`v15_location` column) and the status marks in the text. In summary: §0 new (mission, principles, concerns); §2 steps 1a, 3 (role search), 3a (repeated material), 8 (mechanical checks, Part A as aid, one report); §3 window precedence, order of work, continuous reading; §4 theory-only sections, qualifiers travel, roles gap, folded instructions; §6 Part B order, checklist, settlement-edit check, verdict statuses, minor deviations; §7 access rules folded; §10 measures per 1,000 lines; §12 review design, fresh session, planted-gap steps, copy at non-test consolidations; §12b three reviewers; §13 amendment kinds; §14 dependencies.

## 5. Decisions and provenance verified [V]

| Rule | Status in the candidate | Basis |
|---|---|---|
| Mission, separation of concerns | decided | 2026-12-01T21:52:57Z |
| Theory-first measure of success | decided | 2026-11-30T13:07:26Z |
| W12 repeated material | [proposed] | accepted in principle as a candidate, 2026-11-30T13:15:05Z |
| Review design (one reader per part; pairs on new sections) | [proposed] | L-3 (b), 2026-11-30T13:20:29Z, "until Rulebook v1.5 decides" |
| Qualifier check Parts A and B | Part B decided; Part A's demotion [proposed] | 2026-12-01T19:10:25Z; S0571–S0596 evidence |
| Pilot practices E-2, S-1, A-1, S-2 | [proposed] (provisional today) | 2026-12-01T14:59:40Z (recorded late) |
| Fresh session per span | [proposed] | tested once, P-3; not decided |
| Settlement-edit check | [proposed] | S0571–S0596 settlement proposal §3 |
| Role criteria | in force, gap open | W8 2026-11-11T15:46:09Z; C-14 carried by 2026-12-01T21:31:41Z |

## 6. Evidence limitations

- The fresh session, the pairs and the qualifier evidence each rest on **one or two consolidations**; the sources differed between periods; rates are indications.
- The qualifier recall figure is the Professor's approximate estimate; the hand-found set is not a complete census of drops.
- The settlement-edit evidence comes from one window (C161).
- The checks (deliverable D) are **structural**: they show completeness, traceability, provenance and wording preservation; they cannot show that a rule is wise. That judgement is the Principal's review.

## 7. Rules retained, modified, retired or unresolved

From the matrix [V]: 72 retained · 29 consolidated · 15 modified · 14 new · 5 retired (W6, K5, T1–T3) · 1 rejected (O-2, history). Status: 72 in force (v1.4) · 30 in force (instruction) · 27 proposed · 2 decided · 4 history · 1 open.

## 8. Remaining risks for the Principal's judgement

1. **Reconstruction recall is not measured.** The primary mission's own quality, "was all the knowledge of the source extracted?", is checked only by the step-1 blind inventory and the consolidation's coverage table. The O-16 probe found 3 clear misses in 12 passages [V, efficiency proposal §14]. A rule-level answer (for example a periodic recall probe) is **not** proposed here, because no evidence yet shows which design works; it is the first candidate for the next revision.
2. **Rule weight.** Live rules by primary concern: verification 28, theory architecture 19, research governance 19, fidelity 17, derivation 13, operational coordination 12, coverage 7, measurement 6, **source reconstruction 5, integration 4** [V]. Fewer rules is not a defect where one good rule suffices; but the Principal's criterion asks whether the method drives deep extraction, and the count says the verification side is far more elaborated [I].
3. **Intellectual flexibility** (step 1a) must not loosen fidelity: the candidate allows contributions that fit no structure to be recorded and flagged, while labels, quotes and qualifiers stay binding.
4. **Independent review of the candidate:** the semantic review is mine alone. The Principal's architectural review is the second look; a read-only lane reviewer could be a third, if wanted.

## 9. The Principal's ten questions, answered

| # | Question | Answer |
|---|---|---|
| 1 | Does the rulebook direct AI toward deep knowledge extraction? | **Better than v1.4, not fully.** §0's mission and §2 step 1a direct it; reconstruction quality is not yet measured (risk 1) |
| 2 | Does every rule have a unique primary responsibility? | **Yes, by the matrix** (one concern and one responsibility per live rule, check T8); uniqueness was judged by me, not by a tool |
| 3 | Are the rules separated in concern and scope? | **Mostly.** Qualifier rules appear in three places with three responsibilities (writing obligation §4, tool aid §2.8, review check §6.4); that is separation, not duplication |
| 4 | Are dependencies explicit? | **Yes:** §14, check T9 |
| 5 | Are any rules overloaded? | §12's consolidation bullet still carries several duties (verdicts, rotation, coverage, review design, concordance, qualifier, briefs, records); each is a separate line, but they share one trigger. Left as is: splitting would not change behaviour |
| 6 | Are responsibilities duplicated? | None found; the window size, previously in three places, is now one rule |
| 7 | Does the method encourage genuine AI contribution? | Yes: §1's theory-first direction, the Professor's own ideas labelled Ded/Int/Hyp, and step 1a's flagged unhomed contributions |
| 8 | Does it ensure source knowledge reaches the right home? | Strengthened (search by role in D; missed home a defect; checklist), not guaranteed |
| 9 | Are safeguards proportionate? | Each is tied to observed evidence; none added without it; the qualifier tool is demoted on its evidence |
| 10 | Does it preserve quality while allowing efficiency? | The efficiency rules (fresh session, theory-only sections) are [proposed] with their quality evidence and its limits stated |

## 10. Recommendation

**Ready for the Principal's architectural review; not to be approved without it.** After that review, the decision is per status mark: approving v1.5 adopts the 27 [proposed] rules together; the Principal may instead strike or defer any of them (each is reversible at the next consolidation). Reading may continue under v1.4 meanwhile; nothing in v1.4 depends on this decision.
