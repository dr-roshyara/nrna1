# EKS-118 E-8: independent review of the Organisation pilot (package, process, evaluation)

| | |
|---|---|
| **Commission** | E-8, authorised by the Principal on 2026-12-04 ("Authorise E-8 with it"); commission text `docs/eks/evaluation/20261204-0751-eks-118-e8-commission-independent-review.md` §A. The E-6 audit checklist is Part 3 |
| **Reviewer** | a new Claude Code session opened by the Principal. It did not curate the package, did not implement PBDIGIT-430 and did not write E-6. It was not launched by any of them |
| **Status** | evidence and recommendations only. Nothing here is a decision, an acceptance or a change to any classification or record. The Principal holds every decision. This is the one E-8 review; at most one focused re-check may follow if the Principal asks |
| **Evidence base** | main tree at `6dcb6ed49`; package revision 9 (`reviewed_at_commit` `ad643b0d2`); decision record at `ad643b0d2` and `475c2adc0`; branch `organisation/pbdigit430-iana-zone-known` at `83b788bc6` (read with `git show`); worktree `../nrna1-pbdigit430` (read only, for the git-ignored observation line) |

Labels: **[F]** fact, checked against a file or commit and cited · **[I]** interpretation or judgement · **[R]** recommendation · **[D]** disagreement with a record · **[U]** unresolved.

---

## 0. Verdicts

| Part | Verdict | In one line |
|---|---|---|
| **1 — the package** | **CONFIRMED WITH FINDINGS** | 81/81 clauses verbatim (tool and an independent check of all 81); 40/40 authority texts quote their row's own cell; status and header correct; scope identical to Annex A. Finding: 31 stale "status stays discovery" strings remain in the YAML |
| **2 — the process** | **CONFIRMED WITH FINDINGS** | Gates in order; needs log before the briefing (proven by commit and observation); scope not widened; D-370/D-380 outside; K-1 decided by a Principal act (D-496) recorded by the record's owner. Deviations: G-2 condition (4)'s wording was never amended; R-104 names no peer reviewer; the E-6 evaluator was launched by O-430; the E-3 list omitted D-421/D-424/D-471 |
| **3 — the evaluation (E-6 audit)** | **CONFIRMED WITH FINDINGS** | My classification from the primary evidence gives the same totals: 29 needs, 14 in scope, R 2 · A 1 · P 4 · M 7, noise 23 of 30. I place two needs differently (#24, #25), and the two differences cancel out. The #24 = P call rests on a commission rule that §7 does not contain |

No evidence found contradicts the Principal's decisions of 2026-12-04 (E-6 §15). Two notes on their basis are in §6.

---

## 1. Method and independence

1. **Reading order (commission §A).**
   - (1) The plan and §7.
   - (2) Primary evidence:
     - the package;
     - the decision record at `ad643b0d2`;
     - on the branch: the needs log, the briefing, the use record, files 10–15, `SHA256SUMS`, the task plan, the diff `e7249a6a4..83b788bc6`;
     - the code those files cite.
   - (3) My own classification. **Before opening any record**, I wrote it down (verbatim in Annex A).
   - (4) Only then did I read the records: E-6, E-3 (with addendum), the K-1 dossier, R-104, the E-5 delivery record, the E-5 and E-6 commissions, and the G-3 diagnosis header.
2. **Tools.** Read-only git commands and file reads. I ran the package's own `verify_extracts` read-only (`scripts/knowledgeos/governance/engineering_path/application/briefing.py:19`), with `git_source_lines` and `parse_package`. I also ran an independent Python check that does not use the tool's code. No briefing was run and no observation was written. Scratch files are in the session scratchpad only.
3. **Limits on my own independence [F/I].**
   - **The plan shows E-6's totals.** The plan's E-6 row (`docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md:125`) already carries the totals: 29 needs, 14 in scope, R 2 · A 1 · P 4 · M 7. The commission told me to read the plan first, so step (3) was not blind to E-6's totals. It was blind to E-6's per-need calls.
   - **The curator wrote this commission.** It was prepared by the EKS session (commission header), as were the E-5 and E-6 commissions.
   - **Same model family.** I am a Claude session, like the curator, the implementer and the evaluator.
   - **Annex A is not committed history.** It is reproduced here, but it was not committed before I read the records, so its timing rests on this report's word.

---

## 2. Part 1 — the package (`docs/knowledge/portal/packages/organisation.yaml`, revision 9)

### 2.1 Extracts are verbatim (item 1) — CONFIRMED
- **[F] Tool check.** `verify_extracts` gives **81 checks, 81 VERBATIM**, all at commit `ad643b0d2`, all in the decision record, across 30 critical items.
- **[F] Independent check, of every clause rather than a sample of 10.**
  - Method: `git show ad643b0d2:<record>`, the cited line, `**` removed (the tool's only normalisation, `domain/briefing.py:406`), then a plain substring test.
  - Result: **81 of 81 found.** At every one of the 40 provenance lines, the row id matches the item id.
- **[I] What the normalisation hides.** Extracts drop the source's bold emphasis. This is the documented behaviour, not a defect.

### 2.2 Authority text matches its row (item 2) — CONFIRMED
- **[F] Capacity cells.** For all 40 items, `provenance.capacity_date` is **equal** to the row's final "Capacity / date" cell at `ad643b0d2`. Each `authority` text quotes that cell in full and adds the D-496 sentence.
- **[F] D-496 itself.** The row is at `…conventions.md:3072` at `ad643b0d2`, recorded "by Session A" in `ad643b0d2` (2026-12-03 23:37). A header note points to it (l.3).
- **[F] D-102** (package l.97–108; source l.839). The authority text adds: "Standing: a provisional working direction, not a ratified decision (D-106 act §2; D-496 (3))". Both citations hold:
  - D-106's act `docs/publicdigit/reviews/2026-11-10-organisation-strategic-baseline-acceptance-act.md:28`: "D-102 (working) remain provisional";
  - D-496 (3): "D-25 and D-102 remain provisional working decisions".
  - The row's own cell also says "not yet a ratified architecture decision".
- **[F] ARB-marked rows.**
  - Only **D-75** carries the ARB mark among the 40 (row l.672 opens "**ARB.**").
  - Its authority names the act `2026-11-09-identity-xd3-arb-act.md`, which exists.
  - No other in-scope row is ARB-marked. D-103's word "ratified" refers to Membership's ratified CR-01 contract, not to the row's own status.

### 2.3 Status and header (item 3) — CONFIRMED WITH FINDING P1-F1
- **[F] Status.** l.7 is exactly the plan §4 convention: "reviewed; index, not authority; display-only ARB act R-104 …; not approved; act not verified by EKS".
- **[F] Header.** l.1 reads "… reviewed and displayed by ARB act R-104 (display-only). NOT approved."
- **[F] No approval claims.** Every other occurrence of "approved" in the file quotes a row's own capacity cell (l.333, 699, 725, 750), cites "approved, P2-3" (the scope note) or is a residual quotation (l.1087). Nothing claims approval or raises an item's authority.
- **[F] R-104's claims hold.**
  - The content at `add38e443` has sha256 `948a70e0…f43f`, as R-104 states.
  - `8665abf64` (E-4) changed exactly two lines of the package (header and `status`).
  - The file has not changed since.
- **P1-F1 [F] Stale status text.** The E-4 commit did not update **30 `selection_basis` strings** ("package status stays discovery until the Principal sets it") or the **`curation_note`** (l.1108–1111: "status stays 'discovery' until the Principal sets it"). Both contradict l.7.
  - **[I]** The Markdown briefing prints neither field (E-5 delivery record §4; confirmed in `01-briefing.md`), so no consumer received the stale text.
  - **[I]** A human reading the YAML would.
  - Severity: low (wording; no authority effect).
- **P1-F2 [I] Minor.** `revision: 9 (K-1 closed by D-496; proposed)` (l.6) still says "proposed" next to a `reviewed` status. Not wrong (the package is not approved), but ambiguous.

### 2.4 Scope unchanged (item 4) — CONFIRMED
- **[F] The rule, re-run.** `git grep -hoE '\bD-[0-9]{1,3}\b' 2f552ac1a -- app/Contexts/Organisation` gives **39 distinct ids** from **83 PHP files**, as Annex A.2 states.
- **[F] Rule against package.** The package's 40 ids are the rule's 39 plus D-103. D-103 is cited by the context map at `2f552ac1a` (`docs/knowledge/schema/bounded-contexts.yaml:91`).
- **[F] Package against Annex A.** The 40 ids equal Annex A.3's 40 rows (plan l.256–295).

---

## 3. Part 2 — the process

### 3.1 Order of the gates [F]
| Event | Commit | Time (local, +01:00) |
|---|---|---|
| D-471 (P3-3 authorised) | `9d0d6d15f` | 2026-12-02 00:28:39 |
| P3-3 done | `44f8ce8df` | 00:37:00 |
| **G-2 passed** (E-1, E-2 only; conditions (1)–(8)) | `60bf479da` | 00:40:56 |
| E-1/E-2 package created | `cae3e780a` | 00:48:32 |
| K-1 decided (dossier §11), D-496 recorded by Session A | `e19646f48`, `ad643b0d2` | 2026-12-03 23:31, 23:37 |
| K-1 package correction applied (rev 9) | `add38e443` | 23:41:54 |
| E-3 closed, E-4 (R-104) | `8665abf64` | 23:44:08 |
| E-5 criterion corrected (K-1 closure, not an open conflict) | `97924e76b` | 2026-12-04 07:10:39 |
| D-499 (PBDIGIT-430 implementation, dev/test; one briefing) | `6ddeb9444` | 07:11:50 |
| **Needs log committed** (entries 1–20) | `475c2adc0` | 07:17:56 |
| Briefing started / observed | — | 07:18:04 / 07:18:05 |
| RED, GREEN | `020291b21`, `c15539b53` | 07:19:58, 07:20:19 |
| E-6 report | `0a943d8d7` | 08:31:21 |
| E-6 §15 decided; E-3 addendum | `2a25877b5` | 08:39:58 |

**[I]** The E-5 criterion was corrected before the briefing ran, so it was not moved after the results were known.

### 3.2 G-2 conditions
| # | Condition (plan l.105) | Result |
|---|---|---|
| (1) | Needs log first, before any briefing | **Met [F].** `475c2adc0` precedes the briefing. The observation line in the worktree's git-ignored `engineering/verification/observations/briefing.jsonl` records `head_commit` `475c2adc0…` and `observed_at` 06:18:05Z, which I read directly. The E-5 commission's Step 0 (`…e5-commission-session-o430.md:18`) barred the package and `docs/eks/` until then. The log's section (b) states that the package was not opened |
| (2) | E-8: one review, at most one focused re-check | **Met so far.** This is the one review. Folding the E-6 audit into E-8 (commission §B.1) keeps it to one |
| (3) | The E-6 evaluator is not the curator | **Met [F]** as stated by E-6 (header l.7) and by the curator's records. **Deviation [F]:** the E-6 commission required "a new Claude Code session opened by the Principal" (`…e6-commission-independent-evaluator.md` header), but the evaluator was launched by Session O-430. This is disclosed in E-6 l.7 and §13.7, in the plan's E-6 row and in session log `.claude/sessions/2026-12-04.md:91`. See §4.8 |
| (4) | "K-1 remains unresolved. This pilot does not decide K-1." | **Second sentence met; first sentence not met, and not amended. [F]** K-1 was decided by the Principal (D-496, 2026-12-03), outside the pilot's acts. The curator prepared the evidence dossier on the Principal Reviewer's commission (dossier header) and Session A recorded the row. So the pilot did not decide K-1. But K-1 did not "remain unresolved", and no record amends or lifts condition (4): `git log -S'condition (4)'` on the plan finds only G-2's own commit. **[I]** Plan §9 anticipated this case ("K-1 is decided mid-pilot → re-derive the critical set (trigger b)"). The re-derivation was done as the K-1 package correction (`add38e443`; critical set unchanged at 30), but it is not recorded as an exercise of trigger (b). E-7, the trigger exercise, has not started |
| (5) | 40-row scope unchanged | **Met [F]** (§2.4) |
| (6) | D-370, D-380 outside the scope | **Met [F].** Neither is in the package. Gap G-3 names both. E-3 marks both Missing for E-6. No logged need required either |
| (7) | No PBDIGIT-430 implementation under G-2 | **Met [F].** Implementation was authorised separately by D-499 (`6ddeb9444`), before the RED commit |
| (8) | Nothing else authorised | **Not assessed here.** This is E-9's boundary verification. I saw no contrary evidence in the commits I opened |

### 3.3 Other deviations and observations
- **P2-F1 [F] No peer reviewer in R-104.**
  - The plan's E-4 task requires the ruling to cite "the peer reviewer and the review record" (plan l.123).
  - R-104 cites the review record and states "**No independent peer review of the package has taken place**; the plan's independent review is E-8" (`ADR-AIP-LOG-Platform-Rulings.md:90`).
  - Disclosed, but the requirement was not met at E-4.
- **P2-F2 [F] R-104's text was drafted by the curator.**
  - The Principal's verbatim instruction was five words ("set reviewed and authorise E-4").
  - The act text, including its scope limits ("does not approve … raise any item's authority …"), was "drafted by the EKS session from that instruction" (E-3 record l.2088).
  - O-3 allows AI drafting. **[I]** The Principal has not confirmed the drafted wording.
- **P2-F3 [F] The E-3 completeness list omitted D-421, D-424 and D-471.**
  - The finding is recorded in the E-3 addendum (l.2090–2094).
  - I add one fact: D-471 was already in the decision record at `94467bcbf`, the source commit E-3 reviewed. It was not only present at the re-pin. This supports the addendum's attribution ("the curator's miss").
- **P2-F4 [I] The curator framed the work it is judged on.**
  - The E-5, E-6 and E-8 commissions and the K-1 dossier were all prepared by the curator.
  - The E-5 commission gave O-430 the fix direction and the RED expectation (`…e5-commission-session-o430.md:10, 26`). This is the main cause of "not blind" (needs log (a)1).
  - Each document discloses its author. The pattern is still a structural limit on independence that no single review removes.

---

## 4. Part 3 — the evaluation (audit of E-6, `0a943d8d7`)

### 4.1 The needs count — CONFIRMED [F]
- **Entries.** The log has **30 entries** (`00-knowledge-needs-log.md`, branch). **Entry 21** (log l.63) corrects timestamps only and asks no question. So there are **29 needs**.
- **Before and after.**
  - Entries 1–20 were committed in `475c2adc0`: **20 before** the briefing.
  - Entries 22–30 were committed in `e98923c9d` and `cecb2abc8`: **9 after**.
  - Of those 9, #24 was answered before the briefing in substance (marked "before (confirmed after)").
- **Append-only.** The log's diff from `475c2adc0` to the tip adds lines only.
- **[D] With the E-5 delivery record §5:** "30 entries, 20 before and 10 after". It counts the correction as a need. E-6 §10.2 is right.

### 4.2 Out of scope (15) and in scope (14) — CONFIRMED
- **[F] Out of scope.** My pre-records list of clear out-of-scope needs (Annex A) is **identical** to E-6's 15: #6, 7, 12–19, 26–30.
- **[I] In scope.** On the 14:
  - Eleven I placed in scope on my own: #1, 3, 4, 5, 8, 9, 10, 20, 22, 23, 24.
  - Three I leaned towards out of scope but marked uncertain: #2, 11, 25.
  - §7.5 ("a need whose scope is uncertain … is treated as in scope") then requires them in. E-6 did that, with reasons.
  - **14 in scope agrees.**

### 4.3 R = 2, A = 1, P = 4, M = 7; noise 23 of 30 — need by need
| # | E-6 | Mine (Annex A) | Evidence I checked |
|---|---|---|---|
| 22 | R | R | D-452 Q-E2 delivered verbatim (`01-briefing.md:321`; source l.2808 at `ad643b0d2`) |
| 23 | R | R | D-452 D-S2 (a) delivered verbatim (`01-briefing.md:323`) |
| 25 | A (cand. P) | P (lean), uncertain | The 11 references are "listed, not run. Existence and relevance are not checked" (`01-briefing.md:342`). Only `OrganisationCalendarConversionGuardTest` names `PhpIanaZoneRules` (`git grep` on the branch's `tests/Architecture`). **[I]** A is a permitted call when the evaluator is unsure; my lean is P |
| 8 | P | P | D-356 and D-453 by reference only. D-426's "no other conversion (D-356; the guard of I-2)" (`01-briefing.md:285`). The exemption lives in the guard test |
| 9 | P | P | D-239's extract carries only the ownership lines (`01-briefing.md:97–98`). The "domain never sees a time zone" clause is in the row (l.1679), not in the extract |
| 11 | P | P (if in scope) | As #25. One of the four tests O-430 found is in the delivered list |
| 24 | **P** | **A (cand. P)** | **[D]** See below |
| 1 | M (outside scope) | M | D-499 l.3090–3092 and D-471 l.2922 (at `475c2adc0`); neither is among the 40. D-288 covers only "no production" |
| 2 | M | M (if in scope) | No source states the project's runtime PHP/tzdb |
| 3 | M (outside scope) | M | Docblock `PhpIanaZoneRules.php:17–20` at `e7249a6a4`; P2 review P2-10 (b) |
| 4 | M (outside scope) | M | R2-3, plan `20261127-1139-…:102, 369, 579` (accepted by D-421) |
| 5 | M (no decision) | M | Exact-text rule only in `ZoneRules.php:18` and test `PhpIanaZoneRulesTest.php:44` |
| 10 | M (outside scope) | M | D-471, D-499 (1) |
| 20 | M (outside scope) | M | Contract only in plans and code |

- **[D] #24.** The need is "Is substituting a default or UTC zone ever acceptable?".
  - D-369's delivered clause "it is never inferred from server configuration …" (`01-briefing.md:137`) answers it in part. D-426's "never defaulted" concerns a consumer's non-date answer, not a zone. That leaves me unsure between R and P, which under §7.5 is **A**.
  - E-6 itself says "Ignoring timing, I would class it A" (E-6 l.97). It placed #24 in P only through the E-6 commission's rule "a need already answered before the briefing … is not credited to the briefing" (commission §A item 1).
  - **That rule is not in §7.** §7 marks before/after (§7.1) but defines the classes by delivery alone (§7.3), and the commission's own §B says "Where the two differ, §7 governs".
  - The rule was introduced by the curator's adaptation of the Principal Reviewer's text. It changed exactly one bucket (#24).
- **[I] Net effect of the two differences.** If #24 were A and #25 were P, the totals would be the same: **R 2 · A 1 · P 4 · M 7**, strict 2 of 14, generous 3 of 14. If #24 were A and #25 stayed A: R 2 · A 2 · P 3 · M 7, generous 4 of 14 (E-6's own sensitivity line, l.129). **The reported counts do not depend on my disagreement.**
- **[F] Sum check.** 2 + 1 + 4 + 7 = 14; 14 + 15 = 29.
- **[F] Noise.**
  - Matched critical items: 5 (D-452, D-369, D-426, D-239, D-288).
  - Unmatched: 25. I checked E-6's list item by item (l.136) against the briefing's 30.
  - E-6 judges D-377 and D-379 relevant: no change command in EP-01 and forward-only changes, so a wrongly accepted id cannot be corrected.
  - **[I]** I accept that reasoning. The noise judgement plausibly ranges from 23 to 25 of 30. **23 of 30 confirmed as a reasonable evaluator judgement**, with both counts shown as §7.4 requires.

### 4.4 Strict and generous recall against §7 — CONFIRMED, with one protocol finding
- **[F] Figures.**
  - Strict = R ÷ in-scope = 2 ÷ 14 (14.3 %).
  - Generous = (R + A) ÷ in-scope = 3 ÷ 14 (21.4 %).
  - The PBDIGIT-209-comparable figure (R + A + P) is 7 of 14.
  - All follow §7.5 (plan l.155–166), and raw counts stand beside every percentage.
- **P3-F1 [F] Protocol wording.** §7.3 defines *Missing* as "answerable from knowledge **inside the approved scope note**, but was not delivered" (plan l.147). Six of the seven M needs are answerable only from outside the scope.
  - Their placement in M rests on the E-3 Principal decision ("reports a need answered only by one of these rows as Missing, marked outside scope", E-3 l.1106) and on plan §9's risk row (l.200). It does not rest on §7.3's text.
  - The curator flagged the tension at E-3 (l.1102), and the Principal approved the reporting mark.
  - **[I]** The treatment is authorised and the mark keeps it visible. But §7.3 as written was never amended, so a reader of §7 alone would not find these needs a class.

### 4.5 The uncertain scope calls (#1, #2, #11, #25) and #24 — CONFIRMED (one disagreement, §4.3)
- **[I] Scope calls.** Each of the four reasons in E-6 l.75, 76, 85, 98 is stated, and each follows §7.5 ("the denominator is never reduced on an uncertain judgement"). I agree they stay in scope.
- **[F] Sensitivity line.** E-6's sensitivity line (l.128) is correct for removing all four: in-scope 10; R 2, A 0, P 3, M 5.
- **#24.** See §4.3 [D].

### 4.6 D-421, D-424, D-471 and D-499 against the E-3 outside-scope rule — facts CONFIRMED; one note
- **[F] Presence in the record.**

  | Row | at `2f552ac1a` (selection) | at `94467bcbf` (E-3 source) | at `ad643b0d2` (pin) | at `475c2adc0` (briefing) |
  |---|---|---|---|---|
  | D-421 | present | present | present | present |
  | D-424 | present | present | present | present |
  | D-471 | absent | present | present | present |
  | D-499 | absent | absent | absent | present |

- **[F] Selection rule.** None of the four is cited by `app/Contexts/Organisation` at `2f552ac1a`, so none could be selected by the rule.
- **[F] What the E-3 decision covers.** The E-3 decision text names "one of **these** rows" (l.1106), the nine listed. Read literally, it does not cover D-421, D-424, D-471 or D-499. The extension to them was E-6's interpretation (E-6 l.234), and the Principal confirmed it on 2026-12-04 as "the E-3 rule is general" (E-3 addendum l.2093).
- **[I] Note.** The general reading was settled after the counts were known. It changes no count: these needs would be M with or without the "outside scope" mark, since no delivered item answers them. The mark matters only for attributing the misses to the selection rule rather than to curation. On that attribution I agree with E-6.
  - D-499 could not have been in the E-3 list, since it postdates the package.
  - D-421, D-424 and D-471 could have been (P2-F3).

### 4.7 The D-452 influence and the 11 verification references — CONFIRMED
- **[F] Chain** item → need → reasoning → test:
  - **Item:** D-452 Q-E2, delivered verbatim (`01-briefing.md:321`).
  - **Need:** #22 (log l.64, "I had not asked this before").
  - **Reasoning:** use record l.10; task plan decision 5 (`docs/plans/20261204-0635-pbdigit430-iana-zone-known-plan.md:29`, branch).
  - **Test:** `PhpIanaZoneRulesTest.php:70`, `assertTrue(isKnown('Etc/GMT+12'))`, present in RED `020291b21`.
- **[F] Code cross-check.** The authority adapter `GovernanceFoundingRegistrarCalendarAuthority.php` defines the zone at `:43` and calls `localDateOf` with it at `:62`, its only call. The adapter is unchanged by the diff. Production code changed only in `PhpIanaZoneRules.php`, and not because of D-452.
- **[I] What the assertion does.** It passes before and after the fix (`Etc/GMT+12` constructs), so it is a regression guard, not a RED driver. This agrees with E-6 l.154.
- **[F] D-S2 (a) premise (#23).**
  - A stored id reaches `localDateOf` only through `OrganisationCalendarQuery.php:84–86`, which already maps `ZoneRulesUnusable` to `Unavailable`.
  - The authority adapter uses only its constant.
  - E-6's finding that the use record's premise is inaccurate (E-6 l.155) is **correct**. The Principal noted it for PBDIGIT-430 acceptance.
- **[F] The 11 verification references, treated separately.**
  - All 11 passed one by one after the fix (`15-architecture-suite.txt:21–32`).
  - The Architecture suite was identical before and after: 476 tests, 72 `QueryException` errors (l.5, 7, 11, 16).
  - Only one of the 11 names the changed file.
  - E-6 kept them out of the decision-extract use and credited them with no design change. I agree.

### 4.8 The evaluator was launched by O-430 — ASSESSED
- **[F] What the records show.**
  - The E-6 commission required an evaluator "opened by the Principal".
  - E-6 states that it was launched by O-430 on the Principal's instruction, that it "did not ask O-430 anything or rely on it, and used only files" (l.273).
  - The curator verified key facts and recorded the deviation. I found no record of the launch prompt.
- **[U] What cannot be checked.** Whether the launch prompt carried O-430's context or framing cannot be verified from the repository.
- **[I] Evidence against undue influence.**
  - E-6 corrects the implementer's own record: the D-S2 (a) premise (§4.7) and the "30 entries" count.
  - Re-derived from the primary evidence by a session the implementer did not launch, E-6's totals hold (§4.3).
- **[I] Assessment.** The limitation is real and correctly disclosed. On this evidence it did not shape the counts, but it weakens the procedural claim of independence for E-6. That claim now rests partly on this review.

---

## 5. Disagreements with the records (complete list)
| # | Record | Its statement | My finding |
|---|---|---|---|
| D1 | E-5 delivery record §5 | "30 entries, 20 before and 10 after" | 29 needs; entry 21 is a correction; 20 before, 9 after (§4.1). Already found by E-6 §10.2 |
| D2 | E-6 l.97, l.118 | #24 = P, by the "not credited" rule | A (candidate P) under §7.5. The rule comes from the curator-written commission, not §7. Totals unaffected (§4.3) |
| D3 | E-6 l.98 | #25 = A (candidate P) | My lean is P. A is permitted under uncertainty. Totals unaffected |
| D4 | E-6 l.232 | D-471 "present at the re-pin commit `ad643b0d2`" | Also present at `94467bcbf`, the source E-3 reviewed (§3.3 P2-F3). A strengthening, not a contradiction |
| D5 | Package l.1108–1111 and 30 `selection_basis` fields | "status stays discovery until the Principal sets it" | Stale since `8665abf64`; status is `reviewed` (P1-F1) |
| D6 | Plan l.105, G-2 condition (4) | "K-1 remains unresolved" | K-1 was closed by D-496 on 2026-12-03; the condition was not amended (§3.2) |
| D7 | Plan l.123 (E-4) | "citing … the peer reviewer" | R-104 states that no peer review took place (P2-F1) |

No disagreement with: the K-1 dossier's facts as used by D-496 (§2.2); R-104's package facts (§2.3); E-6's factual claims and line citations (spot-checked: log l.26, 43, 63, 64, 72; briefing l.285, 321, 342; package l.408, 1100, 1106, 1108; use record l.10, 11, 41, 48; task plan l.29–30; all accurate).

## 6. Evidence bearing on the Principal's decisions of 2026-12-04 (not re-decided)
- **(1–2) Counts accepted as reported.** No evidence against. My independent classification gives the same totals (§4.3). Note: #24's Partial depends on a commission rule absent from §7 (D2).
- **(3) "Outside scope" mark extended.** No evidence against. Note: the E-3 text, read literally, named nine rows; the general reading was settled after the counts were known, but it changes no count (§4.6).
- **(4) E-3 omission recorded.** Supported, and strengthened by D4.
- **(5) D-S2 (a) premise noted at PBDIGIT-430 acceptance.** Supported (§4.7).
- **(6) Commit times bind for the needs log.** Supported. Entries 27–30 carry 06:40–07:00Z but were committed at 06:24:46Z (`cecb2abc8`). Entry 21 (06:27Z) was committed at 06:18:47Z.

## 7. Matters for the Principal
1. **G-2 condition (4)** still reads "K-1 remains unresolved". Whether to record that D-496 superseded its first sentence (D6), and whether the K-1 package correction counts as the re-derivation plan §9 foresaw (trigger (b)) or is left for E-7.
2. **The "not credited" rule.** Whether it, introduced by the E-6 commission and absent from §7, should stand for #24 (P) or yield to §7 (A). No count changes either way unless #25 is also reconsidered.
3. **§7.3's definition of Missing** ("inside the approved scope note") was never amended to match the E-3 reporting mark (P3-F1). Whether to annotate it for future pilots.
4. **R-104.** It cites no peer reviewer (P2-F1), and its scope text was drafted by the curator from a five-word instruction (P2-F2). Whether to confirm the wording, and whether this E-8 review is to be cited as the peer review the E-4 task required.
5. **The stale "discovery" text** in the YAML (P1-F1). Correcting it would be a package change, so it needs your authorisation; it is not done here.
6. **The E-6 launch prompt.** If it can be retrieved, attaching it would close the open question in §4.8.
7. **The G-3 diagnosis** (`docs/eks/evaluation/20261204-0809-eks-118-g3-selection-diagnosis.md`) uses E-6's classifications "as given, pending E-8". This review confirms the totals it relies on, with the two placement differences in §5 (D2, D3).

## 8. Recommendations [R]
1. Read the counts as E-6 does: evidence about the **selection rule** on one task. This review adds no general or causal claim, and none is supported.
2. For future pilots, let the evaluation protocol, not the commission, carry every classification rule. Have someone other than the curator write the evaluator's and reviewer's commissions.
3. When a pilot condition is overtaken by a later decision (condition (4)), annotate the condition where it stands.
4. Have the evaluator and the reviewer opened by the Principal as commissioned, or record the launch prompt when they are not.

## 9. Limitations
- This was one task, one context and one reviewer, with no counterfactual.
- My step (3) was not blind to E-6's totals (§1.3).
- I share a model family with the curator, the implementer and the evaluator.
- The commission I worked under was prepared by the curator.
- I did not run the product tests. I relied on the committed evidence files, whose hashes I verified: `sha256sum -c SHA256SUMS`, 10 of 10 OK.
- Condition (8) and the pilot's boundary are left to E-9.
- The PBDIGIT-430 technical re-check is a separate review (commission §B.3).

---

## Annex A — the reviewer's own classification, written before reading any record (verbatim)

```
Entries: 30; #21 is a timestamp correction -> 29 needs.

Clear out of scope (code mechanics, runtime, tooling, conventions): #6 #7 #12 #13 #14 #15 #16 #17 #18 #19 #26 #27 #28 #29 #30 (15)
Borderline (my lean: out; uncertain): #2 (runtime PHP/tzdb), #11 (which tests bind), #25 (which Architecture tests)
In scope (product knowledge):
  #22 R (D-452 Q-E2 delivered verbatim)
  #23 R (D-452 D-S2 (a) delivered verbatim)
  #24 A, candidate P (D-369 "never inferred from server configuration"; D-426 "never defaulted" is about answers, not zones)
  #8  P (D-356 / D-453 by reference only; answer came from the guard test)
  #9  P (D-239 delivered, but its operative "domain never sees a time zone" clause not extracted); alt M via D-499
  #1  M (D-499, outside the 40); borderline scope; D-288 covers only the production fragment
  #3  M (code docblock, P2 review P2-10 b)
  #4  M (plan rule R2-3)
  #5  M (exact-text rule, code and test only)
  #10 M (D-471 / D-499)
  #20 M? (published contract; answered from the docblock) - borderline in/out

If #2, #11, #25 are treated as uncertain -> in scope (§7.5), they need a class: no delivered item answers #2 (M?); #11 and #25 touch the verification references (P?).

Tension noted: §7.3 defines Missing as "answerable from knowledge inside the approved scope note"; §9 risk row says needs outside the scope are "a legitimate Missing result". A need answered only by D-471/D-499/D-424 fits §9, not §7.3.
```

---

*Traceability:*
- EKS-118 E-8; plan `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md` §5 (G-2), §6 (E-8), §7, §13 Annex A.
- Commission `docs/eks/evaluation/20261204-0751-eks-118-e8-commission-independent-review.md`.
- Package revision 9 at `8665abf64` (content `948a70e0…` at `add38e443`); decision record at `ad643b0d2`, `94467bcbf`, `475c2adc0`, `2f552ac1a`.
- Branch `organisation/pbdigit430-iana-zone-known` at `83b788bc6`; E-6 `0a943d8d7`; E-3 addendum `2a25877b5`.
- No code, test, package, decision, needs log, E-6 report or other record was changed. Only this report is committed.
