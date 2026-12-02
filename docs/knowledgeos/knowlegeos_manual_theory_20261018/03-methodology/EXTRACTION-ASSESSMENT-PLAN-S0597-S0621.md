# Extraction assessment and X-4 evaluation frame, consolidation S0597–S0621 (fixed before the evidence)

| Field | Value |
|---|---|
| Status | **Fixed by the Governance Engineer, 2026-12-02, before the consolidation's reviews start** (the Principal's direction of the same date: assess whether the v1.5 extraction obligations are fulfilled in practice; prepare X-4 as a proposal on the evidence). Nothing here changes Rulebook v1.5, the reviewer instructions, the experiments or the sealed consolidation |
| Rule | Criteria are set now; changing them after the evidence is seen is recorded as a change, with the reason |
| Labels | **[V]** checked · **[I]** interpretation · **[U]** not established |

## 1. The four questions, kept apart

For the span C162–C168 (§8.156–§8.162, 26 sources):
1. **Does the obligation exist?** Rulebook v1.5 §0, §2 step 1a (the 17 kinds), §2 step 1b, §2 step 3, OQ-1, OQ-2. *(Yes; the text is the evidence.)*
2. **Was it followed?** Does each reconstruction subsection (.2) address the kinds its sources carry?
3. **Was the knowledge reconstructed correctly?** Fidelity of what is there.
4. **Was important knowledge missed, and was what was found integrated correctly?**

## 2. Evidence for each question

| Evidence | Produced by | Bears on |
|---|---|---|
| The reconstruction subsections against the 17 kinds | GE reading of §8.156–§8.162 (per kind: present / absent / not carried by the sources) | 2 |
| Coverage against the window inventories (covered, missing, distorted, justifiably excluded) | consolidation reviewers C, C2, D, D2; integration | 2, 4 |
| Reconstruction-subsection verdicts | C, C2, D, D2 | 3 |
| X-3 miss tags by class | integration | 4 |
| The verification protocol's results, released after the reviews | GE scoring | 4 (detection) |
| Home misapplied or source narrowed; unhomed entries | reviewers; integration task 14a | 4 (integration) |
| **Independent spot-check** (a diagnostic sample, §2a) | GE commissions it after the integration report | 2, 3, 4 |
| The Professor's findings analysis (aspects) and the GE coding audit | Professor; GE | context only |

## 2a. The independent spot-check (sampling fixed now)

- **Status:** a **diagnostic sample**, not an estimate. Three sources can reveal failures; they cannot show that the other sources are correct.
- **Population:** the in-order sources of windows C162–C168 as listed in their `WINDOW-NOTES.md` (added topic-full sources excluded: they are read for another section's question).
- **Strata, fixed now:** each source is classed by its path as an estate record (`reviews/`, `classification/`, `synthesis/`, census and extraction records) or an analysis (adviser replies, critiques). The sample takes **two of one kind and one of the other, at least one longer than 500 lines** (lines from the read log).
- **Selection:** within each stratum, ordered by S-ID, a Python `random.Random(20261202)` draw; the draw and its output recorded before the reviewer is commissioned.
- **What the reviewer reads:** each sampled source whole; its section's reconstruction subsection and claims **in the working book** (after the consolidation's settlement, before any later window); Rulebook v1.5 §2 step 1a and §2 step 3; `REVIEWER-INSTRUCTIONS.md`. **Not:** the window reviews, settlements, consolidation reports, the Professor's analyses, the GE's audits.
- **Task:** compare source and reconstruction directly (not "does it look plausible"), and report concrete cases of knowledge correctly reconstructed; omitted; distorted or narrowed; derivations or interpretations unsupported; placed in the wrong home; relationships among the source's parts lost.
- **Reviewer:** a fresh session, on a model other than the one that drafted the sections.
- **Done (2026-12-02):** drawn, commissioned (A1–A4, addendum 2026-12-02T11:01:36Z) and run in two stages; report and record in `00-access/consolidations/S0597-S0621/SPOT-CHECK/`. The cases are entered, with their §3 / plan §5b causes, in **one home**: `V15-METHODOLOGY-EVALUATION.md` §C1; the deliverables of §5 consume them from there. One reviewer's cases, not verified by the GE.

## 2b. Four levels for each of the 17 kinds

A kind marked "present" does not show its knowledge reconstructed. For each kind the sources carry, the assessment reports separately: **presence** (the kind is represented); **coverage** (the contributions of that kind the evidence identifies are represented, as a count found against a count present where the evidence allows, otherwise named cases); **fidelity** (represented correctly); **integration** (placed and connected in the right home).

## 3. How a gap is classed

- **Execution gap:** the rule asks for it, the evidence shows it was not done (for example, a kind the source carries is absent from .2, and no reviewer accepted an exclusion).
- **Verification gap:** the rule asks for it and it may have been done, but no instrument can show it (for example, relations among a source's parts, which inventories of 10–15 lines rarely list).
- **Normative gap:** a failure the evidence shows that no rule addresses (for example, multi-chapter integration, OQ-2).

A gap is recorded as established only with a concrete case; otherwise as possible.

## 4. X-4 evaluation frame (for the proposal, drafted after the evidence)

**Question:** does a deliberate second reconstruction pass against the original source recover important knowledge the first pass missed, without unsupported claims, distortion or disproportionate workload?

- **Design constraints:** source-led (the source is reread, not the summary); the first-pass reconstruction is preserved (committed before the second pass); every second-pass change is recorded with its source anchor, kind (§2 step 1a), theoretical home and label; rejected candidates are recorded too.
- **Substantive improvement:** an addition or correction a blind reviewer confirms as (a) supported by the source at the cited lines, (b) a kind of §2 step 1a, and (c) not already present in substance. Stylistic elaboration and restatement do not count.
- **Comparison:** the step-1 blind inventory is written before both passes; the step-2 reviewer judges both the first and the second pass against it and the source; the X-3 miss classes are applied to the first pass.
- **Outcomes, fixed now:** *promising*, confirmed substantive improvements in most sources of the trial windows and no rise in unsupported claims; *inconclusive*, few improvements or mixed reviewer judgements; *failure*, improvements mostly restatement, or new unsupported or distorted claims, or a workload rise without confirmed improvements.
- **Failure modes it targets, to be named in the proposal:** (1) knowledge not extracted in the first pass; (2) extracted but its meaning or derivation not reconstructed; (3) reconstructed but not integrated in the right home. A source-led second pass may address (1) and (2); it is not expected to address (3), which is R-INT-01's and OQ-2's question. The proposal must say which modes the evidence shows and which X-4 targets.
- **Cannot establish:** completeness (OQ-1); that improvements generalise beyond the trial windows' source kinds; anything about integration beyond the trial sections (OQ-2).
- **Workload:** measured as in `MEASUREMENT-PLAN-S0597-S0621.md`, the second pass as its own stage.

## 4a. Validity of the verification protocol's result

The result is reported with the exposure recorded in the access record (2026-12-02): the class of one item was named, without site, in two method documents readable by the Professor and not by the reviewers, and corrected before dispatch. The result is not discarded; it is not described as perfectly blind; the report states that the Professor's awareness is not established and that the reviewers' blindness rests on their file lists.

## 5. Deliverables (after the integration report)

1. Assessment on both dimensions, fidelity and reconstruction (with `MEASUREMENT-PLAN-S0597-S0621.md` for workload).
2. The provision-by-provision assessment of §2 step 1a against the evidence; gaps classed as in §3.
3. The X-4 proposal on the frame above, with a recommendation on one or two windows and the reason.
4. Rulebook implications, marked as observations or proposals only.
5. A handover paragraph that points to the Principal's clarification and the rulebook sections rather than restating them.

## Revisions

| Date | Change | Reason |
|---|---|---|
| 2026-12-02 | Spot-check sampling fixed (§2a); four levels per kind (§2b); X-4 failure modes (§4); validity of the protocol result (§4a) | The Principal's direction (adviser review); made before any evidence was seen |
| 2026-12-02 | §2a: spot-check done; result pointer to the evaluation's §C1 | Execution step 6 of the Principal's decision (addendum 2026-12-02T11:01:36Z); one home for the cases |
| 2026-12-02 | §2a allocation interpreted (the Principal, 2026-12-02T09:27:47Z, before the draw): the seed first picks which kind gets two (`rng.choice(["analysis", "estate"])`); when the length rule requires it (no estate record over 500 lines and the analysis kind gets one), only analyses over 500 lines are eligible. No other criterion changed. Draw: `00-access/consolidations/S0597-S0621/SPOT-CHECK-DRAW.md` | §2a fixed the strata, seed and length rule but not which kind gets two; decided before any draw was run |
