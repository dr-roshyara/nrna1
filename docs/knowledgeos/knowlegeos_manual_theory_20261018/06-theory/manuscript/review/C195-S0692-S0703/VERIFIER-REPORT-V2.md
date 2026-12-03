C195 V2 SETTLEMENT VERIFIER REPORT

Window C195 (S0692, S0693, S0695, S0696, S0703). Second settlement verifier V2. Commission: `06-theory/manuscript/review/C195-S0692-S0703/VERIFIER-COMMISSION-V2.md`. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md` L116–L120. Scope: SETTLEMENT.md §10, rows X-01 to X-11 (including "X-07 (cont.)") and S-1 to S-4. Paths below are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/` unless they begin with `docs/`.

## Independence and starting context

- **Independence.** I am not the Professor, not reviewer W1 and not V1. I wrote none of the wording I verify, I have verified no other window, and I reviewed none of the scope being settled. All three independence conditions hold.
- **Starting context, disclosed.** My harness context included a git-status snapshot. It lists as modified §8.189, `08.00-index.md`, `THEORY-MAP.md`, `08.99-change-log.md` and C195 review-folder files (`STAGE-EVENTS.tsv`, `W10-DEPENDENCY.md`, `WINDOW-NOTES.md`). It also included the subjects of the five most recent commits. Two of them concern this settlement:
  - "C195 second settlement verifier V2 commissioned by the GE (Rulebook v1.6 §6.5 control 2)";
  - "C195 scope check: layout corrected after the first run (the §10 correction table and CORRECTION-DIFF.txt, not C194's layout; disclosed); same substance required; C1-C4 pass".
  
  Neither states V1's findings or any judgement on the corrections. The context also included the repository's CLAUDE.md files, which are not relevant here.
- **Use of that context.** I used none of it in my judgements. I did not run git commands of any kind.
- **What I took from §9 and §10.** I read SETTLEMENT.md §9 and §10 only as the record of what was corrected. I did not open `VERIFIER-REPORT-V1.md`.
- **Access.** Every rule of the commission was followed; there are no deviations to report.
  - `CHECK-REPORT-CORRECTIONS.md`, an allowed file, shows truncated `chapter_08/08.190-a-ful…:NN` locator strings in its QC table. I saw those locators and nothing of §8.190's text. I did not open §8.190, index row 8.190 or the map's C196 line.
  - My fixed-string search for `| 8.189 |` in `08.00-index.md` matched row 204 only. My search for `- **Window C195**` in `THEORY-MAP.md` matched line 363 only.

## Method

- **Book text checked against the after-side of the diff.** I confirmed that the working text of §8.189 (whole), index row 204, map line 363 and change-log row 318 matches the after-side of `CORRECTION-DIFF.txt`.
- **Sources.** I located each source through `CORPUS-ALLOWED.tsv` and recomputed its sha256. All five match the allowed list.
- **Passages read whole.** For each row I read the cited source or home passage whole: the paragraph or block, or the whole file where it was short enough.
- **Counter-evidence searches.** I ran fixed-string searches for each replaced and each new wording in §8.189, SETTLEMENT.md, index row 204, map line 363 and change-log row 318.
- **Limit.** The searches are not exhaustive. They cover only the files named in the commission and only the terms listed under each row.

**How I applied "no restatement still carries the replaced wording."** The commission names §1 among the places to check. §10's own X-11 treats §1's W1-12 cell as a live restatement: it corrected that cell after V1. I therefore read the §1 disposition cells as restatements.

I did not treat §2's E-rows as restatements. §2 is the change record of the edits as made at settlement, §10 states the corrections against it, and X-11 left §2 untouched. The rows that §2 still carries in the old wording (E-03b, E-06, E-08a/b, E-11a/c, E-11b/d, E-14c) are noted at the end of the rows section, not judged.

## Rows table

| Row | Source or home read | Judgement | Phrase read | Counter-evidence search (limit: the files named, the terms listed; not exhaustive) | Reason |
|---|---|---|---|---|---|
| **X-01** ("can find nothing necessary") | §9.19 whole (L36, L157, L235, L246, L269, L318, L356); §8.87 C5 (L55–60) | **faithful in part** | §9.19 L36: "that intersection can be empty, so a per-capability removal test can find nothing necessary even though the empty system fails"; L269: "⋂𝒦 can be empty … A per-capability removal test … then finds **nothing** necessary" | "finds nothing" / "find nothing" in §8.189: 4× "can find nothing" (L1, L13, L60, L65), 0× "finds nothing". Index, map and change-log each 1× "can find nothing", 0× "finds nothing". SETTLEMENT: "finds nothing" at L34 (§1 W1-12), L47 (§2 E-01b, historical), L142 (§10). Home counter-evidence: §8.87 C5 L59 itself says "finds **nothing** necessary" with no modal. | The book text is faithful in all six places the row names: title, C4 header (L60), admission bullet (L65), index, map, change-log W1-12. "can" matches §9.19 L36, and matches L269, whose "then finds" depends on "can be empty". §8.87 C5's unmodalled wording is a looser restatement of T9 (i) in that home; it does not count against the correction. **Not carried:** §1 W1-12 (L34) still reads `→ "which with substitutes finds nothing necessary (T9 (i))"`, the replaced wording, in the very cell X-11 corrected. **What makes it faithful:** write "can find nothing necessary" in §1 W1-12, or mark that phrase as superseded by X-01, as X-11 did for T4. |
| **X-02** ("held in part … as a graded completeness beyond E10's licence"; C1 header, index, change-log W1-08) | §8.188 C3 header (L52) and C3 body (L53–59); §8.188.2 S0691 bullet (L23) | **faithful in part** | §8.188 C3 header: "a probability or confidence that the dimensional model is 'complete enough' beyond that licence, the reply's own research hypothesis (L242), in part [Int]"; L23: "P(D_t, I_t ∣ O_{≤t}) rather than P(F ∣ O) (L208–240), 'a research hypothesis' (L242)" | "held in part": §8.189 L27, index 1×, change-log 1×. "graded completeness": §8.189 L27, L30, L34; index 1×; change-log 1×. SETTLEMENT L30 (§1 W1-08): "held in part [Int] (§8.188 C3)" without the relative. | What C3 holds "in part" is the grading of completeness beyond E10's licence, and it is tied to S0691's formula through "(L242)". The added clause names exactly that. It is carried in the three places the row names, and the map has no P(D, X ∣ O) clause. **Not carried:** §1 W1-08 (L30), "P(D, X ∣ O) is a restatement, held in part [Int] (§8.188 C3)", is the pre-correction form without what "in part" is relative to. **What makes it faithful:** add "as a graded completeness beyond E10's licence" in §1 W1-08. |
| **X-03** (random-object bullet, L30) | as X-02 | **faithful** | §8.189 L30: "which §8.188 C3 holds in part [Int], as a graded completeness beyond E10's licence" | as X-02 | Matches the C3 header, and keeps the label [Int]. The §1 residue is recorded under X-02. |
| **X-04** (premise (4) "(L306; L309)"; change-log W1-06) | S0692 L290–324 (the "two levels" block) | **faithful in part** | S0692 L306: "> Have we identified all relevant aspects of the system?"; L309: "P(\text{dimension coverage is complete}\mid O)" | "L306" in §8.189: 2× (L34, both cites). Change-log: "L306, the question, and L309, the formula". SETTLEMENT L28 (§1 W1-06): "Premise (4) cites S0692 L309 ("Have we identified all relevant aspects of the system?")" with Resolved-when "premise (4) cites L309 only". | The quoted question is at L306 and the formula at L309, so the corrected citations and the change-log gloss are exact. **Not carried:** §1 W1-06 (L28) still attributes the quoted question to L309, the misattribution X-04 corrects. Its "Resolved when" cell, "premise (4) cites L309 only", is now untrue of the text. **What makes it faithful:** in §1 W1-06 cite "S0692 L306 (the question) and L309 (the formula)", and change "Resolved when" to "premise (4) cites L306; L309". |
| **X-05** ([Ded] *Not treated*, L34) | S0695 Q11–Q13 (L1008–1052); S0703 whole (L9, L15, L182, L261, L283–299); S0696 L118–172; §8.189 .2 (iii) (L22) | **faithful** | S0695 L1032: "If the remaining 5% consists of unknown dimensions, how can we know they are exactly 5%?"; S0703 L297: "because the denominator—the complete dimension space—may be unknown."; S0703 L9: "a potentially unbounded/infinite set of dimensions" | "covers it": §8.189 L34 only. "L297", "L1032": §8.189 L34 only (.4 cites no source line). §1 W1-01 cites both lines as the case "not treated", without the replaced "raise" pairing. | Q12 presupposes a finite share ("exactly 5%"), so "raises" the finite-but-unknown case is exact. S0703's "may be unknown" is said of D*, which S0703 calls "potentially unbounded/infinite" (L9; L261). "covers it and (a)'s case" is therefore a fair reading. "of its D* (.2 (iii))" keeps the difference from D_t^* visible: purpose-relative against not. The source draws no finite/infinite distinction, and the wording claims none. |
| **X-06** (L164 a must-do; L130–138 a capability; C4 header and conflict bullet) | S0703 L126–166 (whole section 7–8); §5.4 C9 (L168–181) | **faithful in part** | S0703 L130: "It can present:" (list L132–138); L164: "KnowledgeOS should preserve both and warn the owner."; §5.4 L169: "'Detects, never decides' is a must-never only." | "must-do" in §8.189: L60 ("S0703's must-do to warn the owner (L164)"), L61 ("'should preserve both and warn the owner' (L164) is a must-do"). Index and map: 0× "must-do". SETTLEMENT L31 (§1 W1-09 (b)): "S0703's presentation list (L130–138) and 'warn the owner' (L164) recorded as must-dos it does not give". | The body quotes the modal "should" and labels it a must-do. It reads "can present" as a capability, which matches the source's "can". §5.4 C9's must-do half (ContractDerivation, an owner, "no contract", replay) contains neither item, so "the must-never giving neither" holds. The header's short form "S0703's must-do to warn the owner" omits "should", but the body carries it. **Not carried:** §1 W1-09 (b) (L31) still records the presentation list as a must-do, the replaced wording. **What makes it faithful:** rewrite §1 W1-09 (b) as "S0703's 'should … warn the owner' (L164) a must-do and its 'can present' list (L130–138) a capability, the must-never giving neither". |
| **X-07** (T4's conditions in full) | §9.19 L105, L157, L235, L246, L294, L318, L356 | **faithful** | L246: "**T4. Necessity by kind (Ded; B with K1; s₀ without kind i; EF).**"; L157: "T1, T4, T7 and T9 are stated for B with K1 and one designated record." | "K1 and EF": §8.189 0×; index, map, change-log 0×. SETTLEMENT L67, L73, L78 (§2, historical), L148 (§10), L34 (§1, inside X-11's correction note, quoting the old form). "one designated record, s₀ without kind i, EF": §8.189 L60, L65, L74; index; change-log. Counter-evidence: §9.19 L318 ("T4 holds under B with K1 and EF") is the home's own short form. | The full conditions are T4's own heading plus L157's scope. They are carried in the C4 header, the admission bullet, the .4 C4 challenge, the index and the change-log, the five places the row names. The map and title carry no T4 clause. The home's short form at L318 does not make the full form unfaithful. |
| **X-07 (cont.)** ("as Req individuates kinds"; index, change-log) | §9.19 L36, L233, L246, L356 | **faithful** | L246: "for each kind i **as Req individuates kinds**"; L36: "necessity by kind, as Req individuates kinds (T4)" | "Req cuts": §8.189, index, map, change-log all 0×; SETTLEMENT L153 only. Counter-evidence: §9.19.8 L356 states T4's row as "as Req cuts kinds", and L233 "as Req cuts it". | The correction uses T4's own words (L246; L36), so it is faithful. The replaced wording also had a home sentence (L356). Whether the replaced wording was wrong is a question about the finding, not about fidelity, so I do not judge it. |
| **X-08** (.4 T8-12, L70) | S0703 L236–256 | **faithful** | L250–253: "the complete actual state? · the complete possible description of the state? · the theoretically complete set of dimensions and values? · something else?"; L255: "This remains open." | "theoretically": §8.189 L70 only. Across (c) (L23) cites L250 and L255 consistently. | All four candidates are given, ending in "or something else", and "not decided" carries L255. "the complete possible description" drops "of the state"; that does not change the meaning. |
| **X-09** (title C2 clause) | §8.170 C2 header and body (L37–44); §8.26 C1–C2 (L35–47); §8.189 C2 header (L38) and statuses bullet (L40) | **faithful** | §8.170 C2: "the priority table an adviser's grades, no act"; §8.26 C2: "A summary can misstate its source"; §8.189 L40: "§8.26 C1's test … has nothing to apply to" | "§8.26 C1": §8.189 L38 and L40 only (now absent from the title). Index ("§8.170 C2 … §8.26 C2") and map ("§8.170 C2; §8.26 C2") agree with the new title. | The title now gives what the body holds: §8.170 C2 applied by analogy (L40 "as §8.170 C2 holds for an adviser's priority table") and §8.26 C2's one instance. It drops the §8.26 C1 citation, which the body says has nothing to apply to. No qualifier of the claim is lost. |
| **X-10** (map 363 Across (a), (b)) | S0693 L41–61; S0695 L1043–1048; S0703 L41–59, L126–148; S0696 L154–170; §8.189 Across (L23) | **faithful** | S0703 L43: "A dimension is not necessarily independent."; S0696 L154: "two independent sources of incompleteness"; §8.189 L23: "whether the two use 'determination' in one sense is not shown"; "not shown to be one question" | "interdependent": map 0×, index 0×, change-log 0×. | Both "not shown" qualifiers of the body's (a) and (b) are now on the map, and "not necessarily independent" is S0703's own wording. The map never carried (c), and the row does not ask for it. |
| **X-11** (§1 W1-12, T4 in full) | §9.19 L105, L157, L246, L269 | **faithful** | §1 W1-12 (L34): "carried with its conditions 'for B with K1 and one designated record, s₀ without kind i, EF' (§9.19 L105, L157, L246). *(Corrected after V1, X-11 …)*" | as X-07 | T4's conditions are now stated in full and marked as corrected. L105 ("T4 … for EF only") supports the EF condition. The same cell still carries X-01's replaced modal; that is recorded under X-01, not here. |
| **S-1** (§8.189 L5) | §8.189 L5; §10; §9 | **accurate in form; consistent with S-4; not accurate as things stand** | "Status: **settled** (… verified by V1 (`review/C195-S0692-S0703/VERIFIER-REPORT-V1.md`) and, for the corrections X-01–X-11 and S-1–S-4, by V2 (`VERIFIER-REPORT-V2.md`))." | "settled", "V2", "draft", "awaiting", "not committed" across the four places. | Its scope wording matches S-4. The V2 report's address lacks the folder path the V1 address carries, so it cannot be followed from §8.189. Fix: `review/C195-S0692-S0703/VERIFIER-REPORT-V2.md`. **False as written given this report:** it states that V2 verified the corrections, while V2 finds four rows faithful in part. |
| **S-2** (index 204) | index row 204 | **accurate in form; consistent with S-3, not fully with S-1/S-4; not accurate as things stand** | "**settled**, W1-01–W1-16; verified by V1 and V2" | as S-1 | Drops V2's scope ("for the corrections X-01–X-11 and S-1–S-4"), so it can be read as V2 having verified the whole settlement. Its wording is as §10 prescribes. It is false as written for the same reason as S-1. |
| **S-3** (map 363) | map line 363 | **as S-2** | "(§8.189, settled, W1-01–W1-16; verified by V1 and V2)" | as S-1 | As S-2. |
| **S-4** (change-log 318) | change-log row 318 | **accurate in form; consistent with S-1; not accurate as things stand** | "(**settled**; verified by V1 (`review/C195-S0692-S0703/VERIFIER-REPORT-V1.md`) and, for the corrections X-01–X-11 and S-1–S-4, by V2 (`VERIFIER-REPORT-V2.md`); Rulebook v1.6 §6.5)" | as S-1 | As S-1, including the incomplete V2 address. |

**Not judged (historical §2 rows).** These §2 rows keep the settlement-time wording: E-03b, E-06, E-08a/b ("cites S0692 L309 only"), E-11a/c ("S0703 L130–138 and L164 must-dos"), E-11b/d and E-14c ("for B with K1 and EF"). I read §2 as the record of the edits as made, superseded by §10, and do not judge it a restatement. If the Principal reads §2 as live, as §1 W1-12 was read, the same fixes apply there.

## Status lines S-1 to S-4

The four lines prescribe V2's verification in advance, by the Principal's instruction. In wording:

- All four say "settled" and name V1 and V2.
- S-1 and S-4 agree with each other and give V2's scope.
- S-2 and S-3 agree with each other and omit that scope.
- In S-1 and S-4 the V2 report address has no folder.

**Plainly: my judgement on X-01 to X-11 is not all faithful.** Four rows are faithful in part: X-01, X-02, X-04 and X-06. So all four status lines would be false as written. They say the corrections were verified by V2 and the settlement is settled, while V2 has found four corrections faithful in part.

In every one of those four rows the defect is the same and has the same place. The book text (§8.189, index 204, map 363, change-log 318) carries the correction faithfully. The settlement record's §1 still carries the replaced wording or the uncorrected qualifier, in the cells W1-06, W1-08, W1-09 (b) and W1-12.

The exact text that would make each faithful is in the rows table, under X-01, X-02, X-04 and X-06. There is no third verifier; the Principal decides.

Outside the four status places, SETTLEMENT.md's own head line L5 still reads "drafted, NOT committed; awaiting its fidelity verifier (§6.5 (2))". It does not agree with S-1 to S-4.

## Summary

- **X rows (12, counting X-07 (cont.)):** faithful 8 (X-03, X-05, X-07, X-07 (cont.), X-08, X-09, X-10, X-11); faithful in part 4 (X-01, X-02, X-04, X-06); not faithful 0.
- **Where the "in part" defects lie:** all four are residues in SETTLEMENT.md §1 only. None is in the book text.
- **S rows (4):** all accurate in form but false as written given this report. S-1 = S-4 and S-2 = S-3 in wording. S-2 and S-3 omit V2's scope; S-1 and S-4 give an incomplete V2 address.
- **Counter-evidence found in the homes, not changing a judgement:**
  - §8.87 C5 L59 "finds **nothing**", without a modal (X-01);
  - §9.19 L318 "T4 holds under B with K1 and EF", the short form (X-07);
  - §9.19.8 L356 "as Req cuts kinds" (X-07 (cont.)).
- **Searches:** not exhaustive. They were limited to the files named and the terms listed.

## Every file I opened

1. `06-theory/manuscript/review/C195-S0692-S0703/VERIFIER-COMMISSION-V2.md` (whole)
2. `03-methodology/REVIEWER-INSTRUCTIONS.md` L116–L120
3. `06-theory/manuscript/review/C195-S0692-S0703/SETTLEMENT.md` (whole)
4. `06-theory/manuscript/review/C195-S0692-S0703/CORRECTION-DIFF.txt` (whole)
5. `06-theory/manuscript/review/C195-S0692-S0703/CHECK-REPORT-CORRECTIONS.md` (whole)
6. `06-theory/manuscript/chapter_08/08.189-a-status-report-counted-with-its-copy-dimensions-that-change-without-the-world-a-coverage-percentage-that-needs-a-finite-relevant-set-and-conflict-kept-for-an-act.md` (whole)
7. `06-theory/manuscript/chapter_08/08.00-index.md`: fixed-string searches only. Output was row 204, plus rows 203, 185, 42 and 103 truncated to 260 characters to find the home filenames. Line 204 was also printed alone.
8. `06-theory/THEORY-MAP.md`: line 363 only (fixed-string search; line 363 printed alone).
9. `06-theory/manuscript/chapter_08/08.99-change-log.md`: row 318 only (fixed-string search; line 318 printed alone).
10. `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`: header and the rows for S0692, S0693, S0695, S0696 and S0703.
11. `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-002828_very-important-refinement-of-the-model.md` (S0692): L290–324.
12. `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-003242_where-we-started-model-challenge.md` (S0693): L40–64 and L590–619.
13. `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-004057_dimensions-facts-and-values-model-challenge-expanded.md` (S0695): L1008–1052.
14. `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-004302_important-correction-to-the-model.md` (S0696): L118–172.
15. `docs/knowledgeos/brainstorming/phase_measure_theory/20260826-015913_conceptual-problems-solved-but-not-all.md` (S0703): whole.
16. `06-theory/manuscript/chapter_09/09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md`: whole.
17. `06-theory/manuscript/chapter_08/08.188-an-ideal-state-as-a-reference-for-comparison-an-infinite-ideal-under-three-readings-and-an-unknown-dimension-kept-from-an-unknown-value.md`: line count; fixed-string search for "C3"; L20–59.
18. `06-theory/manuscript/chapter_05/05.04-gap-operator.md`: L160–184.
19. `06-theory/manuscript/chapter_08/08.170-correct-at-its-time-agreed-with-superseded-not-disproven-completeness-relative-to-what-three-times-against-two-axes-and-measure-theory-placed-in-one-regime.md`: fixed-string search for "**C2."; L37–48.
20. `06-theory/manuscript/chapter_08/08.26-a-summary-is-not-evidence-and-an-artifacts-own-status-is-not-the-act.md`: regex search for C1/C2 headers; L35–50.
21. `06-theory/manuscript/chapter_08/08.87-a-duplicate-file-an-admission-kernel-whose-invariant-forbids-a-claim-without-evidence-and-a-removal-test.md`: fixed-string search for "C5"; L55–60.

**Not opened:**
- `VERIFIER-REPORT-V1.md`, `00-access/`, `02-FILES.jsonl`, `STEP1-INVENTORY-W1.md`, the C195 briefs, any other review folder;
- §8.190, index row 8.190, map line 364;
- S0689, S0690, S0701, S0702, S0705;
- `CONCEPT-REGISTER.tsv`, because no §10 row names a CON-ID.

No git commands of any kind were run.

## Every command and search I ran

1. `grep -n -F '| 8.189 |'` on `08.00-index.md`; `grep -n -F -- '- **Window C195**'` on `THEORY-MAP.md`; `grep -n -F 'settlement C195'` on `08.99-change-log.md`.
2. `head -1` and `grep -n -E '(^|[[:space:]])S0(692|693|695|696|703)([[:space:]]|$)'` on `CORPUS-ALLOWED.tsv`.
3. `sha256sum` on the five source paths, each named in full. All five match the allowed list.
4. `grep -n -F` for `'| 8.188 |'`, `'| 8.170 |'`, `'| 8.26 |'`, `'| 8.87 |'` on `08.00-index.md` (output cut to 260 characters).
5. `wc -l` and `grep -n -F 'C3'` on the §8.188 file (by full path).
6. `grep -n -F '**C2.'` on the §8.170 file; `grep -n -E '^\*\*C[12]\.'` on the §8.26 file.
7. For each term below, fixed-string `grep` (with `-o` counts) on the §8.189 file, and line numbers on SETTLEMENT.md. Terms: "finds nothing", "find nothing", "K1 and EF", "Req cuts", "individuates", "L309", "L306", "must-do", "in part (§8.188 C3)", "graded completeness", "held in part", "theoretically", "covers it", "§8.26 C1".
8. `sed -n '204p'` on the index, `sed -n '363p'` on the map and `sed -n '318p'` on the change-log, each written to the scratchpad. The files are `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/5efbc843-db06-4834-8413-0f6779d15e69/scratchpad/idx.txt`, `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/5efbc843-db06-4834-8413-0f6779d15e69/scratchpad/map.txt` and `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/5efbc843-db06-4834-8413-0f6779d15e69/scratchpad/cl.txt`. On those three lines I counted, with `grep -o -F`: "finds nothing", "can find nothing", "K1 and EF", "Req cuts", "individuates", "L309", "must-do", "held in part", "graded completeness", "draft", "awaiting", "not committed", "settled", "V2", "interdependent".
9. `grep -n -F 'C5'` on the §8.87 file.
10. `awk` line ranges on the §8.170 file (L37–48) and the §8.26 file (L35–50).

Read-tool reads are listed under "Every file I opened". No file in the repository was edited, created or committed. No corpus text was sent to any outside service.
