# EKS-118 — G-3 selection diagnosis (read-only; not an implementation, not a decision)

| | |
|---|---|
| **Authority** | the Principal, 2026-12-04: "Authorise the read-only diagnosis" (alongside E-8; no code, package or rule change; does not prejudge E-8). |
| **Author** | the EKS session, which is **the package's curator**. This diagnosis examines the curator's own selection rule; read it with that limitation. |
| **Inputs** | E-6 report `docs/eks/evaluation/20261204-eks-118-e6-independent-evaluation.md` (`0a943d8d7`; its classifications used **as given**, pending E-8); plan `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md` §13 Annex A; briefing code `scripts/knowledgeos/governance/engineering_path/`; code at `e7249a6a4`; decision record at `ad643b0d2` (package pin) and `475c2adc0` (briefing time). |
| **Labels** | **[F]** fact (cited) · **[I]** interpretation · **[H]** hypothesis, untested beyond this one task · **[Q]** question for the Principal. |

## 1. Where the two selection stages live

| Stage | What selects | Where it is defined | Owner |
|---|---|---|---|
| **1 Package scope** | which decision rows enter the package | plan §13 Annex A.2: "every decision row of the source that the Organisation production code cites" (`grep -rhoE '\bD-[0-9]{1,3}\b' app/Contexts/Organisation` at `2f552ac1a`) + D-103 → 40 rows; limits A.5 (1) "code-citation bias", (2) "citation count is not importance" | **PKS** (product package curation; the O-2 person approved it, P2-3) |
| **2 Briefing selection** | which package items one task receives | `domain/briefing.py:1-7` ("Deterministic: no NLP, no search, no inference from prose (DEC-1 §7.2). The task text is carried and returned, never interpreted"); `resolve_scope` (`:433-511`) uses contexts, paths and refs **only to resolve one context**; `build_briefing` (`:514-516`) returns the whole package; `critical_items` / `by_reference_items` (`:232-237`) are the package's items unfiltered | **EKS** |

**[F]** `--path` selects the context, not items. `--refs` are checked to be held by the package and echoed as `requested_refs`, but do not narrow. `--task` is never read.
**[I]** So the 23-of-30 noise is the **designed contract**, not a defect: stage 2 has no item selection. Any task-conditioned narrowing changes DEC-1 §7.2's contract and needs a decision first (ADR or amendment), before any RED test.

## 2. Stage 1: can the six outside-scope needs be reached from the task's file?

**[F] The task file's own references** (`PhpIanaZoneRules.php:15` at `e7249a6a4`): `PL-13 P2 (plan Rev 2.3 §3 P2, §6 A; D-239, D-375, R2-3)`, and `P2-10` in the docblock.

**[F] Decision rows reachable in one hop**, by text search of the record:

| Probe | Rows at `ad643b0d2` (pin) | Rows at `475c2adc0` (briefing time) |
|---|---|---|
| `PhpIanaZoneRules` / `isKnown` (the file's name) | D-471 | D-471, D-499 |
| `PL-13 P2` (the file's plan label) | D-393, D-394, D-420, D-421, D-424 | same |
| `Rev 2.3` (unqualified) | 10 rows: D-420, D-421, D-425 (PL-13) **and** D-473, D-476, D-478, D-479, D-482, D-485, D-486 (the S-5 Step 4 plan, also "Rev 2.3") | same |
| `R2-3`, the plan's file name `20261127-1139` | 0 rows | 0 rows |

**[I] What one hop would recover**, against E-6's seven Missing needs:

| Need | Answer lives in | Reached by one hop? |
|---|---|---|
| #1 authorisation, #10 decision before RED | D-471, D-499 | yes by file name, **but** they are task authorisations (E-6 §11), and D-499 postdates the pin |
| #3 "known zone", #20 published contract | D-424 (P2 accepted), plan Rev 2.3 (D-421), code docblocks | **partly**: the rows point to the plan; the substance is in the plan and code |
| #4 `isKnown` silent (R2-3) | plan l.579 (accepted by D-421) | **partly**: no decision row states R2-3; only the plan does |
| #2 project runtime, #5 exact-text rule | no decision source (#2); port docblock `ZoneRules.php:18` and a test (#5) | no |

**[H]** One hop through the file's own references would move about 2 needs from M towards R and 3 from M to P; 2 stay M. Cost: at least 4 extra rows that no need used (D-393, D-394, D-420, D-425), more if `Rev 2.3` is matched unqualified (7 rows of an unrelated plan).

**[F/I] Three structural findings:**
1. **Labels are not identifiers.** "plan Rev 2.3" names two different plans; R2-3 and the plan's file name appear in no decision row. Reference-following needs resolvable identifiers (e.g. the plan's path), which the code does not cite. This is an engineering convention question, not a selection-algorithm one.
2. **Task authorisations are not context knowledge.** D-471 and D-499 belong to the task (story, plan), not to an Organisation package. If they should reach the implementer, the carrier is the task, not PKS scope.
3. **Plan-held rules** (R2-3) are invisible to any decision-row selection (gap G-4). A plan reference resolves to a document, not to a row.

## 3. Stage 2: would a deterministic path neighbourhood reduce noise?

**[H] Rule tried (post hoc):** the task file plus the Organisation files that name its class or its port (`git grep -lE '\bZoneRules\b|PhpIanaZoneRules' e7249a6a4 -- app/Contexts/Organisation`: 7 files); select the critical items those files cite. Deterministic, no prose interpretation (paths are structured input, consistent with DEC-1 §7.2).

**[F] Result on PBDIGIT-430** (relevance taken from E-6 §5.1: 5 matched items + D-377 and D-379 judged relevant):

| | Whole package (today) | Path neighbourhood |
|---|---|---|
| Critical items delivered | 30 | 14 |
| Matched-to-need items kept | 5 of 5 | 5 of 5 |
| Relevant items kept | 7 | 6 (D-379 lost) |
| Noise | 23 of 30 | 8 of 14 |

**[I]** Encouraging, but **not evidence of a better rule**: the neighbourhood definition was chosen after seeing the answer on the only task we have (a forking-paths risk), the relevance labels come from one evaluator, and the sample is 7 relevant items. It must be fixed **before** it is tested on new tasks.

## 4. Diagnosis

1. **[I]** The six outside-scope misses are a **stage-1** effect, made of three distinct causes: task authorisations (D-471, D-499), plan-held rules (R2-3; D-421/D-424 only point to them), and unresolvable labels. Widening the 40 rows with code-citation closure would fix none of them cleanly.
2. **[I]** The noise is a **stage-2** effect of the current contract (whole package per context). A deterministic, path-conditioned ranking or narrowing is plausible within DEC-1's "no NLP" principle, but it changes the contract.
3. **[I]** The two fixes interact. Widening stage 1 without narrowing stage 2 raises noise; narrowing stage 2 without stage-1 change cannot recover the misses.

## 5. Proposed measurement method (for a later, separately authorised G-3)

- **Pre-register** the candidate rules before any new task: (S2-a) whole package (baseline); (S2-b) path neighbourhood, defined as code (imports/names of the changed files' classes and ports, depth 1). For stage 1: (S1-a) code citation (baseline); (S1-b) plus rows that accept or amend the plans the changed files cite, resolved by identifier.
- **Prospective tasks only:** each future Organisation task under a briefing keeps a needs log first (as O-430 did). No retrospective replay (EKS-73 stays closed).
- **Per task, raw counts:** needs R/A/P/M per rule (computed offline from the same log, so each rule is scored on identical needs); noise n of delivered; relevant items lost.
- **Decision rule stated in advance**, e.g. adopt S2-b only if across ≥ 5 tasks it loses no matched item in more than one task and roughly halves noise. With such small samples, report counts per task and a sign test across tasks, never a pooled percentage.
- **Independent labelling:** relevance labels by an evaluator who did not design the rule.

## 6. Questions for the Principal (after E-8; nothing decided here)

- **[Q1]** Stage 2: should DEC-1 §7.2's whole-package contract be reconsidered for a deterministic path-conditioned selection (an ADR first)?
- **[Q2]** Stage 1 (PKS): should the selection rule add plan-acceptance rows, and should task authorisations reach the implementer through the task rather than the package?
- **[Q3]** Convention: should code cite plans by a resolvable identifier (path) rather than a label such as "Rev 2.3"?
- **[Q4]** Measurement: adopt §5 as the protocol for the G-3 evaluation?

## 7. Limitations
One task; post-hoc rule; E-6 labels not yet audited by E-8; text search of the record (a row that names a concept in other words is missed); the curator diagnoses their own rule; same model family throughout.

*Traceability:* EKS-118; gap G-3 (stage 1) and the briefing contract DEC-1 §7.2 (stage 2); commands reproducible from §2–§3 at the stated commits. No code, package, rule or record other than this file was changed.

*Annotation (2026-12-05):* E-8 (`a3d9c87fa`) reproduced the E-6 totals this diagnosis uses (R 2 · A 1 · P 4 · M 7, noise 23 of 30) from the primary evidence, with two placement differences (#24, #25) that cancel out; the inputs "as given, pending E-8" are now independently confirmed in total, not per need.
