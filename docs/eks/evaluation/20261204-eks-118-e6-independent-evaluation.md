# EKS-118 E-6: independent evaluation of the Organisation pilot (PBDIGIT-430)

| | |
|---|---|
| **Commission** | E-6, authorised by the Principal on 2026-12-04 ("Authorise E-6"); commission text `docs/eks/evaluation/20261204-0700-eks-118-e6-commission-independent-evaluator.md` |
| **Protocol** | `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md` §7 (lines 137–175), confirmed by the Principal as P2-4 |
| **Evaluator** | a new Claude Code session. It did not curate the Organisation package and did not implement PBDIGIT-430. It was launched by the implementing session (Session O-430) on the Principal's instruction (see §11, limitations) |
| **Status** | evidence and recommendations only. Nothing here is a decision, an acceptance or a change to any record. The Principal holds every decision |
| **Evidence base** | branch `organisation/pbdigit430-iana-zone-known`, read only, tip `83b788bc6`. The evidence used is at or before `c6807788e`. The implementation review and the PBDIGIT-440 backlog item added in `83b788bc6` were not used |

Every statement is labelled **[F]** (fact, checked against a file or commit, cited), **[I]** (my interpretation or judgement) or **[R]** (recommendation).

---

## 1. Executive conclusion

**[F]** O-430 logged 29 knowledge needs and one correction entry. I classed 14 needs as in scope (product knowledge) and 15 as out of scope (code mechanics, tooling, process). Of the 14 in-scope needs, the briefing recalled 2. One is ambiguous, 4 are partial and 7 are missing.

| In-scope needs | R | A | P | M | Out of scope | Noise |
|---|---|---|---|---|---|---|
| 14 | 2 | 1 | 4 | 7 | 15 | 23 of 30 critical items |

Strict recall = R ÷ in-scope = 2 ÷ 14 (14.3 %). Generous recall = (R + A) ÷ in-scope = 3 ÷ 14 (21.4 %).

**[I] Did the package supply what the task needed?** Mostly not, for this task. **All 7 Missing needs** have one of two causes. Their answers live in decisions outside the approved 40-row scope (D-471, D-499, D-421 and D-424, the last two through the P2 plan and review they accept), or only in code docblocks and tests (the exact-text rule). None of the 7 is answered by an in-scope decision that the curator left out. So the low recall reflects the **selection rule** (decisions cited by Organisation code at `2f552ac1a`; scope note A.5 limit 1, gap G-3) more than errors in curating the 40 rows. The briefing supplied one piece of knowledge that O-430 did not have before: **D-452** (the authority day is computed through `ZoneRules::localDateOf` in `Etc/GMT+12`, and `ZoneRulesUnusable` propagates).

**[I] Was it understood and used?** Yes, for D-452 in a limited way. It led to one added test assertion (`PhpIanaZoneRulesTest.php:70`) and two design statements in the task plan (decisions 5 and 6). It **changed no production code**. Of the two uses, the Q-E2 use is sound. The D-S2 (a) use rests on an inaccurate premise (§6.1). The 11 verification references changed which tests were run one by one, not the design, and all 11 were already in the full Architecture suite that the commission required.

**[I]** None of the Markdown fields the briefing does not print would have answered a need that otherwise stayed unanswered. One field, the D-426 residual "no UTC or server date", states the rule for need #24 more directly than the printed extracts do (#24 was already answered before the briefing). The two E-5 criteria that were met only in part do not affect the validity of this evaluation (§9).

**[I]** This is one small task, not blind, judged by one evaluator. Nothing here supports a general or causal claim about the package or about EKS briefings.

---

## 2. Method

1. **Reading order (as the commission sets it).** I read §7 of the plan first. Then I read the primary evidence: the needs log, the unchanged briefing, the use record, the diff `e7249a6a4..organisation/pbdigit430-iana-zone-known`, the package (`docs/knowledge/portal/packages/organisation.yaml`, revision 9) and the source rows in the decision record. I classified the needs and assessed use from that evidence. **Only after that** did I read the curator's delivery record (`docs/eks/evaluation/20261204-0630-eks-118-e5-delivery-record.md`) and the E-3 record (`docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md`). I compared them with my findings in §10. I also opened the E-6 commission file, whose text matches the commission I was given.
2. **Integrity checks [F].**
   - `sha256sum -c SHA256SUMS` in the evidence folder: all 10 files OK.
   - The fenced block in `01-briefing.md` (lines 11–378) is byte-identical to `01-briefing.stdout.txt`, apart from the final newline.
   - The package file at `475c2adc0`, the commit the briefing ran at, is identical to the main-tree file.
   - The needs log is append-only. Diffs `475c2adc0→e98923c9d→cecb2abc8` add lines and remove none, and `c6807788e` does not touch it.
   - The contribution record in `02-briefing-use.md` §6 is identical to the briefing's.
3. **Classification rules.** I applied §7.3 and §7.5 as written, with the commission's three additions:
   - (a) A need that was already answered before the briefing, or known from context, is not credited to the briefing.
   - (b) A need answered only by a decision outside the 40 rows is **M**, marked *outside scope*.
   - (c) A need whose scope is uncertain is kept in scope, with the reason stated.

   Where (a) changed a bucket, I say so in the table.
4. **Matching.** Each need was matched against the 30 critical extracts, the 10 by-reference ids and the 11 verification references as printed. I then checked the result against the package's unprinted fields (§7).
5. **Tools.** Read-only git commands and file reads. No briefing was run and no observation was written.

---

## 3. Facts about the timing of the log

- **[F]** Entries 1–20 were committed in `475c2adc0` at 06:17:56Z. The briefing's observation line records `head_commit` = `475c2adc0` at 06:18:05Z (delivery record §3; also the line in the worktree's `engineering/verification/observations/briefing.jsonl`). So the before/after split for entries 1–20 is proven by commits.
- **[F]** Entries 21–26 were committed in `e98923c9d` at 06:18:47Z, but carry times of 06:27–06:30Z. Entries 27–30 were committed in `cecb2abc8` at 06:24:46Z, but carry times of 06:40–07:00Z. Entry 28 (which exception to catch, "06:44Z") describes code that was already committed in GREEN `c15539b53` at 06:20:19Z.
- **[I]** So the written times on entries 21–30 were not read from a clock either. Entry 21 corrects only entries 3–20, and entry 21 itself carries a time later than its commit. This does not change any before/after mark, because each of those entries was committed after the briefing ran. It does mean the log's own times cannot be used to order events; only the commit times can.

---

## 4. The needs table

Columns:
- **Kind:** the log's own mark (task / context / prior).
- **B/A:** before or after the briefing, as the log marks it.
- **Bucket:** R, A, P, M, or Out (out of scope).
- **Item:** the matching delivered item, if any.

The log is `docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/00-knowledge-needs-log.md`; "log:N" is its line number. Entry 21 (log:63) corrects timestamps only and is not a need.

| # | Need (abbreviated) | Kind | B/A | Bucket | Item | Reason |
|---|---|---|---|---|---|---|
| 1 | Is the change authorised; for whom, where; what is out of scope? (log:43) | context | before | **M** (outside scope) | none; D-288 (critical) touches one facet only | Answered by D-499 (1)–(4) and its annotation (decision record l.3090–3092 at `475c2adc0`), and D-471 (l.2922). Neither is among the 40 rows. D-288 delivers the production migration lock, not this task's authorisation. **Scope uncertain** (a task authorisation, not clearly product knowledge), so kept in scope. Known from context, so not creditable in any case |
| 2 | Does the defect reproduce on the project's runtime PHP and tzdb? (log:44) | task | before | **M** (outside scope / no source) | none | The probe itself is mechanics. The part about which PHP and tzdb is "the project's runtime" is product/platform knowledge that no source states. D-471 (outside the 40) records only a local reproduction on PHP 8.5.11. **Scope uncertain**, so kept in scope |
| 3 | What does "known zone" mean (exact text, links, fixed-offset zones)? (log:45) | task | before | **M** (outside scope) | none | The answer is in the adapter docblock (`PhpIanaZoneRules.php:17-20` at `e7249a6a4`) and review finding P2-10 (b) (`docs/publicdigit/architecture/reviews/2026-11-27-pl13-p2-independent-implementation-review.md:144`). Both belong to the P2 work accepted by D-424, which is outside the 40. No delivered item defines zone identity |
| 4 | Must `isKnown` stay silent (no warning)? (log:46) | task | before | **M** (outside scope) | none | R2-3, in plan `docs/plans/20261127-1139-…-plan.md:102, 369, 579`. That plan was accepted by D-421 and its implementation by D-424, both outside the 40. D-452 D-S2 (a) is about propagation, not about silence |
| 5 | Can the fix just try to construct the id (construction is case-insensitive)? (log:47) | task / prior | before | **M** (no decision) | none | The product part is the exact-text rule (`ZoneRules.php:18` "(exact)"; test `PhpIanaZoneRulesTest.php:44`). I found no decision row that states it (search of the decision record and plans). The PHP behaviour part is mechanics. A mixed need, kept in scope |
| 6 | What really happens today with a stored non-zone id? (log:48) | task | before | Out | — | Code tracing (`PhpIanaZoneRules.php:44,50`; `OrganisationCalendarQuery.php:85`) |
| 7 | Who consumes `isKnown`? (log:49) | task | before | Out | — | grep of callers |
| 8 | Does building `\DateTimeZone` inside `isKnown` break the one-conversion guard (D-356 / D-453)? (log:50) | task | before | **P** | D-356, D-453 (by reference); D-426 clause "no other conversion (D-356; the guard of I-2)" (briefing l.285) | Relevant items were delivered, but D-356 and D-453 only by reference, and no extract carries the operative answer (the guard exempts `PhpIanaZoneRules.php` as its `CONVERTER`, `OrganisationCalendarConversionGuardTest.php:26,83-87`). Answered before the briefing |
| 9 | Should the domain `ZoneId` reject such ids instead of the adapter? (log:51) | task / prior | before | **P** | D-239 (critical) | D-239's row holds the principle "the domain never sees a time zone" (decision record l.1679), but the extract delivers only the two ownership lines (briefing l.97-98). D-499 (1), outside the 40, names the adapter. Answered before |
| 10 | Is a new architecture decision needed before RED? (log:52) | task | before | **M** (outside scope) | none | D-471 and D-499 (1) record the decision. Both are outside the 40 (D-499 postdates the package) |
| 11 | Which existing tests bind this change? (log:53) | task | before | **P** | verification references (briefing l.340-354) | The delivered list contains one of the four tests O-430 found (`OrganisationCalendarConversionGuardTest`). It lacks the adapter's unit test and the feature tests. **Scope uncertain** (test inventory sits between mechanics and package content; the package declares test references), so kept in scope. Answered before |
| 12 | PostgreSQL runner and harness; is a protected database touched? (log:54) | task | before | Out | — | Tooling |
| 13 | How to run tests in a fresh worktree? (log:55) | task | before | Out | — | Tooling |
| 14 | Cost of constructing 600 zones; caching? (log:56) | task | before | Out | — | Code mechanics |
| 15 | Other non-zone entries on other platforms? (log:57) | prior | before | Out | — | Platform/tzdb mechanics |
| 16 | Where and in what form do evidence files go? (log:58) | task | before | Out | — | Engineering process convention, not product knowledge |
| 17 | Risk tier and plan form? (log:59) | task | before | Out | — | Process/tooling |
| 18 | Where is the plan stored? (log:60) | context | before | Out | — | Process (ES-004.2) |
| 19 | Commit and session bookkeeping? (log:61) | context | before | Out | — | Process |
| 20 | Does the published contract (`CalendarRefusal`, the `ZoneRules` docblock) change? (log:62) | task | before | **M** (outside scope) | none | The `ZoneRules` contract is set in the P1 plan v4.1 C-3 and plan Rev 2.3 (accepted by D-421) and stated in code (`ZoneRules.php:18`). No delivered item states it |
| 22 | Do other Organisation code paths depend on a zone staying known? (log:64) | task | after | **R** | D-452 Q-E2 (briefing l.321) | The operative clause is delivered verbatim ("computed only through `ZoneRules::localDateOf`" in `Etc/GMT+12`). O-430 states it had not asked this before. The need was prompted by the briefing (limitation, §11) |
| 23 | Is there a binding rule when zone rules are unusable during the authority check? (log:65) | task | after | **R** | D-452 D-S2 (a) (briefing l.323) | The operative clause is delivered verbatim. The use made of it rests on an inaccurate premise (§6.1), but the knowledge was supplied |
| 24 | Is a default/UTC zone ever acceptable? (log:66) | context / task | logged after; answered before | **P** | D-369 (briefing l.137), D-426 (l.284) | Already answered from `PhpIanaZoneRules.php:18` before the briefing, so not credited (commission rule (a)). The delivered extracts state the rule for neighbouring subjects: where the zone fact comes from (D-369) and a consumer's non-date answer (D-426). The direct clause "no UTC or server date (D-239, D-418)" is a D-426 residual that was not printed (package l.1100). **Ignoring timing, I would class it A** (candidate R or P) |
| 25 | Which Architecture tests should I expect to touch this file? (log:67) | task | after | **A** (candidate P) | verification references (briefing l.340-354) | The list was delivered and acted on. It does not say which tests constrain this file ("existence and relevance are not checked", l.342). Only one of the 11 mentions `PhpIanaZoneRules` (checked at `e7249a6a4`). Unsure between R (the answer is contained) and P (the operative distinction is missing). **Scope uncertain**, kept in scope |
| 26 | How to run unit, Architecture and PostgreSQL tests from a worktree? (log:68) | task | after | Out | — | Tooling; "not from the briefing" |
| 27 | Tier and plan form (answers 17) (log:69) | task | after | Out | — | Tooling |
| 28 | Which exception to catch, narrowly? (log:70) | task | after | Out | — | PHP mechanics |
| 29 | Do the 11 references exist and pass after the fix? (log:71) | task | after | Out | — | A verification run. No knowledge source can answer it; it is assessed under use (§6.2) |
| 30 | Is the PostgreSQL deprecation caused by this change? (log:72) | task | after | Out | — | Tooling |

---

## 5. Raw counts and recall

**[F, from the table above]**

| Measure | Count |
|---|---|
| Logged needs | 29 (entries 1–20 and 22–30; entry 21 is a correction) |
| Out of scope | 15 (#6, 7, 12–19, 26–30) |
| **In-scope needs** | **14** |
| **R** Recalled | **2** (#22, #23) |
| **A** Ambiguous | **1** (#25, candidate P) |
| **P** Partial | **4** (#8, #9, #11, #24) |
| **M** Missing | **7** (#1, #2, #3, #4, #5, #10, #20): 6 *outside scope* (answered by D-421, D-424, D-471 or D-499, or by plans and reviews those rows accept); 1 with no decision found (#5, the exact-text rule) |
| Check | 2 + 1 + 4 + 7 = 14 ✓ |
| **Noise** | **23 of 30** critical items (§5.1) |

- **Strict recall** = 2 ÷ 14 (14.3 %).
- **Generous recall** = 3 ÷ 14 (21.4 %).
- The PBDIGIT-209-comparable figure, (R + A + P), is 7 of 14, given as a count only.

**Sensitivity (raw counts only, for the Principal) [F]:**
- If the four needs whose scope I judged uncertain (#1, #2, #11, #25) were out of scope: in-scope 10; R 2, A 0, P 3, M 5.
- If #24 were classed on supply alone, ignoring the before-briefing rule: R 2, A 2, P 3, M 7.

**[F]** By timing: 11 of the 14 in-scope needs were answered before the briefing (#1–5, 8–11, 20, and #24 in substance). All 3 needs in R or A were logged after it.

### 5.1 Noise (§7.4)

- **[F]** Critical items that match a logged need: 5. They are D-452 (#22, #23), D-369 (#24), D-426 (#24), D-239 (#9) and D-288 (#1, one facet).
- **[F]** Unmatched: 25. They are D-75, D-101, D-102, D-103, D-148, D-233, D-280, D-354, D-371, D-372, D-373, D-374, D-376, D-377, D-378, D-379, D-381, D-388, D-389, D-392, D-413, D-418, D-433, D-446 and D-447.
- **[I]** Of the 25, I judge **two relevant to the task although unmatched**:
  - D-377: EP-01 has no command to change the time-zone setting.
  - D-379: a later setting is forward-only.

  Together they mean that an id wrongly accepted by `isKnown` at the establish step (`EstablishTimeZoneHandler.php:53`) cannot be corrected in EP-01. That is part of why the defect matters. The other **23 I judge irrelevant**: person and affiliation data, member numbers, imports, routing, established existence, the registrar, the database clock, and the authority port, which sits above `isKnown`. **Noise = 23 of 30.** Counting all unmatched items as noise would give 25 of 30.
- **[F]** The briefing delivered all 30 of the package's critical items. The `--task` text did not narrow them (the contribution record, briefing l.369-378, lists all 30). O-430 says the same (`02-briefing-use.md:41`).

---

## 6. Use assessment

The use record is `docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/02-briefing-use.md`.

### 6.1 Decision extracts

| Item | Need | Reasoning (O-430's record) | Test / code (verified) | Confirmation or change |
|---|---|---|---|---|
| D-452 Q-E2 | #22 | The authority adapter computes its day through `localDateOf` in `Etc/GMT+12`. That call passes the `isKnown` guard, so `Etc/GMT+12` must stay known (use record l.10; plan `docs/plans/20261204-0635-pbdigit430-iana-zone-known-plan.md:29`, decision 5) | **[F]** The assertion is at `PhpIanaZoneRulesTest.php:70` and is already present in RED `020291b21`. The adapter uses `Etc/GMT+12` (`GovernanceFoundingRegistrarCalendarAuthority.php:43`) and calls `localDateOf` with it (`:62`). The guard is at `PhpIanaZoneRules.php:57` after GREEN | **[I] A change to the test and the plan, not to production code.** The assertion passes both before and after the fix, so it guards against regression rather than driving RED. The chain item → need → reasoning → test holds |
| D-452 D-S2 (a) | #23 | After the fix, a stored non-zone id gives the named `ZoneRulesUnusable`, which D-S2 (a) says propagates, so the authority adapter needs no change (use record l.11; plan l.30, decision 6) | **[F]** The authority adapter never reads a stored zone. It calls `localDateOf` only with the constant `Etc/GMT+12` (`:43`, `:62`). A stored id reaches `localDateOf` through `OrganisationCalendarQuery.php:84-85` (at `e7249a6a4`), which already maps `ZoneRulesUnusable` to `Unavailable` | **[I] Confirmation only, and its premise is inaccurate.** A stored non-zone id cannot reach the authority check, so the fix does not engage D-S2 (a). The conclusion "no change to the authority adapter" is still correct. No code depends on the error |
| D-369, D-426 | #24 | They confirm a rule already known from the docblock | — | Confirmation; correctly not credited by O-430 (use record l.18-19) |
| D-239, D-356, D-375, D-288 | #9, #8, —, #1 | Recorded as already answered before the briefing (use record l.20-23) | — | No consequence. I agree |

**[F]** O-430 checked the two extracts it relied on against their sources (use record l.42 and l.46: D-452 `:2808`, D-369 `:2325`). I confirmed the D-452 extract against decision record l.2808 at `ad643b0d2` (as printed, briefing l.321-323).

### 6.2 The 11 verification references (separately)

- **[F]** All 11 files exist at `e7249a6a4`. All 11 pass after the fix, run one by one (`15-architecture-suite.txt`, final block). The Architecture suite is identical before and after (476 tests, 0 failures, 72 database errors in both runs).
- **[F]** Only `OrganisationCalendarConversionGuardTest` names `PhpIanaZoneRules` (`:26`). O-430 knew it before the briefing (#8). The other 10 do not mention the file.
- **[I]** The references **changed what was run one by one, not the design or the code**. The commission already required the whole Architecture suite, so running the 11 again individually added assurance but no coverage. The references are context-wide ("listed, not run; existence and relevance are not checked", briefing l.342). They did not answer which tests constrain this file (#25, class A).

### 6.3 Understanding

**[I]** The use record (l.44-48) shows that O-430 read the authority banner. It treated items as pointers, read the source row of each item it relied on, and noticed D-102's provisional standing. That is consistent with the briefing's notices. Its claim that the briefing's absences "were borne out" (l.48) matches my M classifications.

---

## 7. Delivery format: the fields the Markdown does not print

**[F]** The Markdown prints a "**Residuals:**" line carrying only `residuals_note` (briefing l.367). It does not print `exclusion_basis`, the `residuals` list, `criticality_depends_on` or `conflicts_note` (package l.26, 1047, 1071; 10 `exclusion_basis` entries). The delivery record §4 says the same.

| Field | Would it have answered a logged need? | Evidence |
|---|---|---|
| `residuals` | **Partly, #24 only.** The D-426 residual "no UTC or server date (D-239, D-418)" (package l.1100) states #24's rule directly. #24 was already answered before. The D-452 residual (l.1106) lists only ids (Q-E1, Q-E3 … Q-E5, D-S1, D-S2 (b)), with no content. No other residual bears on a need | [I] |
| `exclusion_basis` | **No.** D-356's basis (package l.408) points to D-426's clause and says "read the source for any date conversion outside that route". It would have pointed #8 towards D-356, but neither D-356 nor any basis states the converter exemption, which lives in the guard test. D-453's basis (l.1032) says it adds no standing constraint. D-375's basis says it constrains nothing | [I] |
| `criticality_depends_on` | **No.** It concerns K-1 and status; no need concerned these | [F] needs table |
| `conflicts_note` | **No.** Its D-452 sentence repeats what the D-452 extract already prints (briefing l.322). The K-1 closure is printed in every item's authority text. No need concerned K-1 | [F] |

**[I]** So the unprinted fields would not have answered any need that went unanswered. Their absence did not lower the counts in §5.

---

## 8. Observation

- **[F]** The observation line for briefing `4ce54c93…` exists only in the worktree's `engineering/verification/observations/briefing.jsonl`, which is git-ignored (`.gitignore:45`). It does not exist in the main tree's copy (0 matches). The delivery record §3 preserves it verbatim.
- **[F]** It records: event `prepared`, the commit, the package, the request (path; task text as a SHA-256 hash and length), and the ids it contained. `agent_use` is a constant `"not observed"` (`scripts/knowledgeos/governance/engineering_path/adapters/briefing_cli.py:66`). The module's claim boundary says the record "does NOT prove that any agent read, understood or applied it" (l.35-38).
- **[F]** `engineering/verification/observations/outcomes.jsonl` holds one line: the outcome of a decided LCOM4 recommendation (`REC-eaf245474a`). It is written by `scripts/observations/outcome-record.php`, which "v1 supports R1 (LCOM4) recommendations". It has no field for a briefing, an item or a need.
- **[I] What can be recorded about use today:**
  - that a briefing was prepared, when, at which commit, and what it contained (the observation);
  - nothing about reading, understanding or use. Neither mechanism can record it.
- **[I]** Use is evidenced only by artefacts the implementer chose to write and commit: the needs log, the use record, the plan, the tests and code. Those are self-reported, and they were also the inputs I had to verify.

---

## 9. E-5 criteria met only in part: effect on validity

**[F]** Delivery record §6 lists two criteria as only partly met:
- (i) K-1's closure is shown in each item's authority text, but `conflicts_note` is not rendered;
- (ii) the task plan carries the `Engineering briefing:` line (plan l.6), but not the full contribution record. That record is in `01-briefing.md` and, copied identically, in `02-briefing-use.md` §6.

**[I]** Neither affects this evaluation:
- (i) No logged need concerned K-1 or authority readings, and every item's authority text shows the closure.
- (ii) Affects traceability, not what was delivered or used. The record exists, unedited, in two committed files.

---

## 10. Comparison with the curator's delivery record and the E-3 record

I read these only after completing §4–§9.

**Delivery record (`20261204-0630-eks-118-e5-delivery-record.md`): agreements.** I agree with:
- the order of events (§1);
- retrieval (§2);
- the observation line (§3);
- the list of unrendered fields (§4);
- the facts on D-424, D-471 and D-499 (§5). I checked them: D-424 and D-421 exist at `2f552ac1a` and are not cited by Organisation code; D-471 is absent at `2f552ac1a` and present at `ad643b0d2`; D-499 is absent at both.
- the criteria results (§6).

**Disagreements and omissions recorded:**
1. **Timestamps (§1, l.18).** The record says O-430 estimated the times on entries 3–20 and corrected that in entry 21. It does not say that entries 21–30 also carry times later than their commits (§3 above). The record is right that "the commit time is the binding fact". The problem is wider than it states.
2. **Counts (§5, l.40): "30 entries, 20 before and 10 after".** Entry 21 is a correction, not a need. There are 29 needs: 20 logged before the briefing and 9 after, and one of those 9 (#24) was answered before.
3. **The D-452 use (§5, l.40).** The record relays, without evaluating, O-430's statement that D-452 "changed its work (a design rule and a test assertion)". I agree for Q-E2. I add two things: no production code changed, and the D-S2 (a) use rests on an inaccurate premise (§6.1). This is a disagreement with the use record, which the delivery record only relays.

**E-3 record (`20261202-eks-118-e3-selection-review-record.md`): disagreement recorded.**
4. **Completeness list (l.58-69, decided l.1106-1107).** The list of "known relevant decisions outside the approved scope" has nine rows: D-414, D-276, D-251, D-254, D-164, D-343, D-370, D-380, D-420. It does not include:
   - **D-421** (the PL-13 P2/P3 plan Rev 2.3, which holds R2-3) or **D-424** (P2 accepted, including "PHP's IANA zone rules with `ZoneRulesUnusable`"). Both exist at the selection commit and govern the very adapter the designated pilot task changes.
   - **D-471**, present at the re-pin commit `ad643b0d2`, which names `PhpIanaZoneRules::isKnown` and designates the task.

   The package's curation note (package l.1108) records that the curator knew the evaluation task. **[I]** These rows answer needs #1, #3, #4, #10 and #20. The E-3 list anticipated D-370 and D-380 instead (plan risk row l.200), and **no logged need required D-370 or D-380** [F]. I have classed needs answered by D-421, D-424, D-471 or D-499 as **M, outside scope**, following the commission's general rule, although the E-3 decision named only its nine rows. That extension is my interpretation and is open to the Principal.

---

## 11. Ownership of the missing knowledge

| Knowledge | What it is (source read) | Owner class [I] |
|---|---|---|
| **D-424** | Decision record l.2626 at `475c2adc0`: PL-13 P2, the organisation calendar store, accepted for development and test as of `28fd4624e`, including "PHP's IANA zone rules with `ZoneRulesUnusable`", with recorded limits. Not cited by Organisation code, so outside the 40 | **Product knowledge (PKS)**: an acceptance act that defines the accepted shape of the calendar adapter. It also carries authorisation content (dev/test only) |
| **D-471** | l.2922: PBDIGIT-430 designated as the pilot's real task, the implementer named, conditions (1)–(6), and the reproduction (600 ids; `leapseconds` and `tzdata.zi` not constructible) | **An authorisation for this task.** The fix direction it states ("only constructible, valid identifiers count as known") is product knowledge (PKS) |
| **D-499** | l.3090-3092: implementation authorised for dev/test only; one briefing authorised as E-5; condition 5 lifted in part; no merge, push, deployment or production; the annotation on condition 4 | **An authorisation for this task.** Its "What" restates the fix rule (PKS content). It postdates the package |
| **R2-3** | Plan `20261127-1139-…-plan.md:579` (also l.102, 369): `ZoneRulesUnusable` is thrown by `PhpIanaZoneRules`, which writes the warning in Infrastructure; the query maps it to `Unavailable`; `isKnown` stays silent. The plan was accepted by D-421 | **Product knowledge (PKS)**: a product-specific design rule held at plan level (gap G-4 names the class of problem) |
| **Exact-text rule** | The port docblock `ZoneRules.php:18` ("exact"), the adapter docblock `PhpIanaZoneRules.php:17`, and the test `PhpIanaZoneRulesTest.php:44` ("identifiers are exact (no case folding)"). I found no decision row or plan text that states it | **Product knowledge (PKS)**, held only in code. It is not a general engineering rule (EKS) or a knowledge-integrity rule (KnowledgeOS) |

**[I]** None of the five is an EKS or a KnowledgeOS rule. Two are task authorisations, which a context-level package would not be expected to carry. Three are product rules that live in an acceptance row, a plan and code, outside the code-citation selection. I do not recommend adding any of them to the package (commission, item 5).

---

## 12. Effort and friction (§7.6)

- **[F]** The commits run from the needs log at 06:17:56Z to the session log at 06:26:43Z. The briefing started at 06:18:04Z and GREEN was committed at 06:20:19Z.
- **[F]** O-430's friction remarks (use record l.41): 30 critical items for the whole context, of which one changed anything, and "the `--task` text did not visibly narrow the selection".
- Curation and review effort is outside my evidence list and is not assessed.

---

## 13. Limitations

1. **One small task, one context, no counterfactual, no causal claim.** The counts are 14 in-scope needs. Nothing here generalises.
2. **Not blind.**
   - The commission named the fix direction.
   - The start-up hook showed D-499.
   - O-430 read D-471, D-499, D-424 and D-239 before the briefing (log:26).

   So most in-scope needs were answered before the briefing and could not be credited to it.
3. **Evaluator judgement.** The scope calls (#1, #2, #11, #25), the A and P calls, and the noise relevance calls (D-377, D-379) are mine. §5 shows how sensitive the counts are to them.
4. **Possible influence of the briefing on needs logged after it.** Both R needs (#22, #23) were, by O-430's own statement, questions it had not asked before reading the briefing. The briefing may have created the needs it then answered.
5. **The log's written times for entries 21–30 are not clock-read** (§3). Before/after rests on commit order.
6. **Same model family.** The curator, the implementer and this evaluator are all Claude sessions.
7. **Launched by the implementer.** This session was launched by Session O-430 on the Principal's instruction. I did not ask O-430 anything or rely on it, and used only files. Being launched by the evaluated party is still a limitation on independence.
8. **Self-reported use evidence.** Use is evidenced only by artefacts O-430 wrote (§8). I verified them against code and tests, but cannot observe reading or understanding.
9. **The curator knew the evaluation task** when judging criticality (package l.1108).

---

## 14. Recommendations [R]

1. Read the recall figures as evidence about the **selection rule** (code citation), not about the quality of curating the 40 rows. 6 of 7 Missing needs are outside-scope by construction, and the seventh exists only in code.
2. For any later pilot, choose the evaluation task **before** curation, and choose one whose governing decisions fall inside the selected scope. Alternatively, state in advance that the evaluation measures the selection rule. This is a design choice for the Principal, not a change proposed now.
3. In future needs logs, write clock-read times, or state that commit times are the only binding times.
4. Treat §7 (rendering) and §8 (observation) as evidence for GR-18 / SD-1 only. On this task, no unrendered field would have closed a gap. I recommend no fix and no second observer.
5. Do not widen the package on the basis of this task (commission, item 5). Two of the five missing items are task authorisations.

## 15. Matters for the Principal

1. **Scope calls.** Whether to accept #1, #2, #11 and #25 as in scope. Without them: in-scope 10, R 2, A 0, P 3, M 5.
2. **The no-credit rule.** Whether #24 (answered before the briefing, delivered in substance) belongs in P, as reported here, or in A on supply alone.
3. **The "outside scope" mark.** Whether to extend it from the nine E-3 rows to D-421, D-424, D-471 and D-499, as I have done.
4. **The E-3 completeness list** omitted D-421, D-424 and D-471, which bind the designated task's file. Whether that should be recorded against E-3.
5. **The D-S2 (a) premise.** The use record's premise for #23 (§6.1) is inaccurate. It caused no code change. Whether to note it at PBDIGIT-430 acceptance.
6. **The log's timestamps** for entries 21–30 (§3).

---

*Traceability:*
- EKS-118 E-6; plan `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md` §6 (E-6), §7.
- Evidence branch `organisation/pbdigit430-iana-zone-known` at `c6807788e` (tip `83b788bc6`, not used beyond it).
- Package revision 9 (`docs/knowledge/portal/packages/organisation.yaml`, `reviewed_at_commit` `ad643b0d2`).
- Decision record `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` at `475c2adc0`.
- No code, test, package, decision, log or other record was changed.
