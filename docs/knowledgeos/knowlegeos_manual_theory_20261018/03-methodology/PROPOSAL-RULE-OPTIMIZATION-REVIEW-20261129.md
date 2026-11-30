# Rule Optimization Review: plan and first candidates (proposal)

| Field | Value |
|---|---|
| Status | **Proposed by the Governance Engineer for the Principal's decision.** Written under the Principal's direction of 2026-11-29 (decision record, "a Rule Optimization Review after the S0478–S0502 settlement"). **It changes no rule.** Rulebook v1.4 and the working instructions stay in force; each candidate below needs its own decision |
| Aim | knowledge production per unit of operational effort, without weakening the safeguards listed in §5 |
| Labels | **[V]** measured in the records · **[I]** interpretation · **[U]** not established |

## 1. Evidence so far (the baseline)

**Window cycle, C138–C141** (stage times recorded to the minute, `review/C138…C141/STAGE-TIMES.md`) [V]:

| Window | Sources | Reading | Step 1 | Step 2 | Settlement | Note |
|---|---|---|---|---|---|---|
| C138 | 5 | 1.5 min | ~3.5 min | **109 min** | 3 min | step 2 elapsed |
| C139 | 4 | <1 min | **~118 min** | 10 min | 18 min | step 1 elapsed |
| C140 | 6 | seconds | 4 min | 9 min | 4 min | — |
| C141 | 6 | seconds | 4 min | 10 min | 3 min | — |

- [V] In the two normal windows, review and settlement take about **17–18 minutes for 6 sources** (about 3 minutes per source).
- [V] **Two of four windows lost about two hours each to one stage.** C139's step 1 logged ~115 minutes for 10 tool calls. The time is elapsed, not work; [U] what filled it (a paused session, a waiting background agent, a rate limit).
- [V] Reading itself is about 1% of window time. Near-duplicate text is rare (median 0.5% overlap, 55 sources). Agreement wording outnumbers divergence about 3:1 in §8.121–§8.133.

**Consolidation S0478–S0502** (`00-access/consolidations/S0478-S0502/TIME-TABLE.md`) [V]:
- six reviewers in parallel, 8–17 minutes each; integration 19 minutes; dispatch to integration report 37 minutes;
- reviewer runs used 215k–326k tokens each (seven runs, about 2.0M tokens), much of it context loaded at start [I];
- planted-gap: blind 3 of 4; the scope-qualifier class missed for the third test running (S0402, S0452, S0502).

**Context loaded into every reviewer** [V] (reviewers' own disclosures, D-T1): three CLAUDE.md files (mostly PublicDigit product rules), a git-status snapshot, commit subjects, MCP-server notes. None used as evidence.

## 2. Method

1. **Inventory** (GE, in the repository): every rule in force (Rulebook v1.4, the 26 rows of `WORKING-INSTRUCTIONS-IN-FORCE.md`, the reviewer note and instructions, the brief template), each with purpose, authority, where it is enforced (a person, a tool, nobody), and what it costs per window or per consolidation.
2. **Burden analysis:** stage times (already recorded), token use per run (usage fields only, K11), and the D-T3 questions (context overhead, instruction loading).
3. **Candidates:** each with hypothesis, measure, safeguard kept, expected saving and how to reverse it (§3).
4. **One bounded trial at a time**, evaluated against the baseline above, then the Principal's decision.

No corpus or book text leaves the lane; an adviser receives process facts only.

## 3. Candidates, in proposed order

| # | Candidate | Hypothesis | Measure | Safeguard kept | Kind |
|---|---|---|---|---|---|
| **O-1** | **Find the lost hours** (C138 step 2, C139 step 1) | elapsed stalls, not review work, are the largest single time loss | for each stage: start, tool calls, last tool call, save time; whether a background agent waited | none touched; diagnosis only | investigation, **no rule** |
| **O-2** | **Agreement ledger** in window sections | recording repeated agreement as rows (source line → book home → qualification) shortens drafts and the review surface without losing refinements | per window: section length, step-2 time, findings, refinements lost (checked against the blind step-1 inventory); 5 windows against C138–C141 | blind inventory, full reading, divergences in full prose | **trial**, needs a decision |
| **O-3** | **Qualifier preservation** | a targeted step or tool pointer raises detection of dropped qualifiers | the planted-gap series; the test design is proposed to the Principal under `00-access/` only, so that it stays blind | the test's blindness and protocol (a) | **trial**, needs a decision |
| **O-4** | **Consolidation coverage table** generated from SCOPE | gaps (unread index lines, inventories unchecked) become visible before the integration, not after | gaps found at integration; one consolidation | full review where required | small; brief-template change |
| **O-5** | **Lean reviewer context** (D-T3) | reviewers started without the PublicDigit instruction files use fewer tokens and carry no project-rule risk | tokens per run; D-T1 disclosures; findings | independence, blind inventory | investigation first (how instruction files load), then a proposal |
| **O-6** | **Housekeeping** (K8): tools honour `--help`; the GE's G4 check covers files a brief names outside the copy | removes two repeated access deviations | deviations disclosed per consolidation | — | no decision needed beyond K8 |

**Why this order** [I]: O-1 can recover hours at no risk and changes nothing. O-2 targets the largest recurring cost. O-3 targets the largest recurring quality weakness, and the next test is its natural measure. O-4–O-6 are small.

**Not proposed:** fewer reviewers, sampling in place of full review, skipping consolidations, changing the planted-gap cadence. None has evidence behind it.

## 4. Decisions for the Principal

1. **Approve the review as planned** (inventory, burden analysis, candidates, one trial at a time).
2. **Start O-1 now**, a diagnosis by the GE from the records only, alongside reading.
3. **O-2 next:** the GE writes the trial design (5 windows) for a separate decision once O-1 reports.
4. **O-3:** decided before the next planted-gap test is built; its design is put to the Principal under `00-access/`.

## 5. Not optimised away

Blind step-1 inventory; reading every allowed source whole; source-based claims and labels; concept identity and status rules (W11); full review where required; the frozen copy, access rules and planted-gap blindness; the Principal's settlement authority; traceability and dated history.

## 6. O-1 result (the Governance Engineer, 2026-11-29)

**Cause found [V]: the computer was asleep.** Both lost stages coincide with system suspend, to the minute (system journal, `PM: suspend entry/exit`; the Professor's session and reviewer transcripts, timestamps and entry types only, no content read):

| Stage | Stall in the reviewer's transcript (UTC) | System suspended (UTC) |
|---|---|---|
| C138 step 2 | 22:55:17 → 00:32:30 (an API request open across the gap) | 22:55:47 → 00:29:35 |
| C139 step 1 | 00:44:37 → 02:36:15 | 00:44:58 → 02:33:20 |

- In both cases work resumed within three minutes of wake-up. Neither stall was review work, a harness fault or a rate limit.
- C139's reviewer ended its first turn with almost no output just before the suspend (00:44:37); the Professor re-prompted it after wake-up, which is why "the first save's time was overwritten".
- [V] Since 2026-11-26 the machine was suspended 14 times for more than 10 minutes (27.1 hours in all). Any lane work running at those times stops; [I] most overnight suspends are intended.

**Consequence for the review:** the window cycle's real cost is about 17–18 minutes per 6 sources (C140, C141). Elapsed-time figures must exclude suspend periods; the journal gives them.

**Remedy (the Principal's, not a rule):** while the Professor works unattended, keep the machine awake (power settings, or start the session under `systemd-inhibit --what=sleep`). No lane rule changes. O-1 is closed.

## 7. O-8 result: independent-reader cross-check (the Governance Engineer, 2026-11-30)

Ten sources studied by both this lane (the book) and the Principal's alternative extraction workspace ("ALT": ChatGPT analysis plus a Claude record), compared idea by idea, every disagreement checked against the source. Detailed tables are kept under `00-access/o8/` (closed to the Professor and reviewers, so that nothing from ALT reaches the book). Three findings were spot-checked by the GE against the sources and held.

| Measure (10 sources) | Count |
|---|---|
| Ideas found by both | 122 |
| Found only by ALT | 95 (52 theory-relevant, 19 not, 24 unclear) |
| Found only by the book | 29 (22 ideas + 7 sub-findings), all supported by the sources |
| Stated more strongly than the source (a qualifier dropped) | **ALT 19 · book 2** (both minor) |
| Errors (misreading, wrong locator, claim not in source) | **ALT 21 · book 4** (all minor); about 45 book locators checked in one batch, all correct |
| Agreement, theory-relevant ideas only | 122 of 196 = **62%** |

**What it shows [V, with the limits below]:**
1. **The book is precise.** It keeps the sources' qualifiers and makes few errors. Its book-only findings are mostly internal contradictions and qualifiers that the sources themselves drop, which ALT misses.
2. **The book's recall per source is lower.** ALT works through each source section by section. Part of the gap is attribution, not loss: the book often holds the idea from an earlier source (batch 3: most relevant ALT-only ideas). **Genuine misses exist**, for example S0042's "placement is derived, never chosen" (L19), S0098's role laws, S0186's "decision as authorized commitment", S0187's kernel in/out lists, S0191's "agent infrastructure consumes knowledge, does not own the model".
3. **ALT inflates.** Its Claude records turn recommendations and candidates into "laws", and rest corrections on repository files that are not corpus sources.

**Limits:** ten sources, all from the lane's early period (read in October, under an earlier method); agents of the same model family did the comparison; "theory-relevant" is a judgement; ALT-only ideas the book holds from other sources were not counted precisely in every batch.

**Implication for this lane [I]:** the review system protects precision well; recall per source is the weaker side. The "no new concept since 2026-10-26" signal should be read with that in mind: it measures what the book registers, not everything the sources contain.

## 8. Consolidated candidate list after O-8 (2026-11-30)

*On the Principal's adoption ("I agree with the writing") of an adviser review of Rulebook v1.4 and the v2 proposal. **Nothing is enacted.** v1.4 stays in force; v2 stays a proposal. The full Optimization Review is presented at the next fixed point, **the settlement of the S0503–S0527 consolidation**, as one document.*

| # | Candidate | Status / evidence | Next step |
|---|---|---|---|
| O-1 | lost hours | **closed:** machine suspend (§6) | none (keep the machine awake when unattended) |
| O-2 | agreement ledger | **closed, rejected** (TRIAL-DESIGN-O2 §9) | none |
| O-8 | independent-reader cross-check | **done** (§7): precision strong, recall per source weaker | decide the recall probe (below) |
| **O-16** | **recall per source** *(new, from O-8)* | 52 theory-relevant ideas found only by the alternative in 10 sources, part attribution, part genuine misses | a **recall probe**: the Professor re-reads named source lines only (no alternative text) and judges whether the book lacks something; one small batch |
| O-3 | semantic-constraint preservation | the planted-gap misses (S0402, S0452, S0502) and O-2's rejection; **O-8 adds:** the book's drafts keep qualifiers well (2 against 19), so the weakness is the **review's detection** of a dropped constraint, not drafting | one check in step 2, anchored in the blind inventory: does each mapped claim keep the inventory item's constraints (scope, condition, modality, status, confidence, time, causal strength)? How it is measured is put to the Principal under `00-access/` only |
| O-7 | administration in book sections | unmeasured | count findings on header and process text at the S0503–S0527 consolidation |
| O-10 | control orchestration (one claim checked by many tools) | hypothesis | measure with O-7: findings raised by more than one control, findings between controls |
| O-12 | falsification quality | needs measurement | only if reviews show weak challenges accepted |
| O-11 | dependency discovery | needs measurement | only if later findings show missed dependencies |
| O-9 | review effort by risk, not only change type | hypothesis | at the fixed point |
| O-13 | depth and window calibration | some evidence (early skims lost theory) | at the fixed point |
| O-15 | review cadence effectiveness | measurements exist (findings, times, planted-gap series) | at the fixed point |
| O-14 | theory-turn priority from the TODO backlog | mostly existing practice | at the fixed point |
| O-4, O-5, O-6 | coverage table; lean reviewer context; housekeeping | as §3 | at the fixed point; O-6 under K8 |

**Protected, not optimised:** index-order coverage, source-first reconstruction, blind inventory, independent reviewers, anchors and provenance, falsification and boundary testing, dependency reassessment, coverage disposition, settlement, planted-gap testing, theory-first priority.

**Staging:** (1) O-8 done; O-16 probe if approved. (2) O-3 check, its measurement design under `00-access/`. (3) O-7 and O-10 measured at the S0503–S0527 consolidation. (4) O-11, O-12 only on evidence. (5) The rest at the fixed point, together.
