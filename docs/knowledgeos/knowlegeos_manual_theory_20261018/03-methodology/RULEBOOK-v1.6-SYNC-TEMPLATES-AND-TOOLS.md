# Rulebook v1.6 synchronisation proposal: templates and tools that read the rulebook

| Field | Value |
|---|---|
| Status | **Proposal only, not applied; unverified draft.** Prepared by the Governance Engineer on the decision 2026-12-03T08:04:21Z, item 3. No template or tool is changed; every change below is made only after the Principal approves v1.6 and separately authorises synchronisation, and every tool change is made **tests first** (the tool's test file gains the failing test before the tool changes) |
| Inventory method | [V] every file in `03-methodology/` (templates) and `tmp/tools/` (tools) that names a rulebook version, a rulebook section or a rulebook duty, by search on 2026-12-03 at `63d260581`; then each read at the cited lines |
| Labels | [V] checked in the files · [I] interpretation · [U] not established |

## 1. Templates

### `CONSOLIDATION-BRIEF-TEMPLATE.md`

| Site | Today | Proposed at synchronisation | Rule |
|---|---|---|---|
| L3 status line | "Applies under Rulebook v1.5" | "Applies under Rulebook v1.6 (approved <time>)"; the reviewer duties per the synchronised `REVIEWER-INSTRUCTIONS.md` | approval |
| §1.2 item 1 (L30) | briefs checked against `RULEBOOK-v1.5.md` | against `RULEBOOK-v1.6.md` | approval |
| §1.2, new item | — | the Professor's settlement plan names one **settlement verifier per stage-2 Part**; the GE commissions each, confirms access and evidence, and never verifies (§6.5 control 2, positions by type) | RQ-01 |
| §4 commissions, Tasks | the reviewer tasks | the findings table gains **found under** and **class** (reviewer-instructions S8, S10); the hand review of summary lines (S3) and perspective claims (S9) are named in the tasks | RQ-07, RQ-09, RQ-10 |
| §4 commissions, Report table (L143) | ID · section · finding · severity · evidence · correction · R3 lines · resolved when | adds **found under** and **class** after severity | RQ-09 |
| §5 integration commission, Tasks | verify and integrate | adds: dispose of every MISSING or DISTORTED row (S2); code every confirmed finding as first coder, with a reason per code (S4, S11); the one line on developments (C-3); the development agenda by candidate ID (C-3). Removes the X-2 settlement-edit task and the X-3 tag (C-1, C-2) | RQ-02, RQ-04, RQ-09, RQ-13 |
| §5 integration commission, Report table (L175) | findings · R3 · conflicts … | adds: the coverage-disposition table; the coding table (finding ID · each field · reason) | RQ-02, RQ-09 |
| L55, L70, L118, L156 "Rulebook v1.4 §12" | a citation of the consolidation rule | **no change**: v1.6 keeps the §12 consolidation rule and its section number; the citations stay true [V: v1.6 L241] | — |
| new §7 | — | **Settlement-verifier commission** (fixed form): authority; independence statement; copy list (change record, each edit's source passage and home whole, the non-edit dispositions, the R3 locations); the task (reviewer-instructions S1, S7); report saved verbatim with sha256 | RQ-01 |
| §6 change log | — | one row citing the approval and synchronisation decisions | — |

**Second coder's commission:** not a template change. It is a GE commission for the figures, written per consolidation from the §10 rule and reviewer-instructions S4, S6, S11; [I] a fixed form can follow after its first use.

## 2. Tools that read the rulebook

| Tool | What it cites or enforces | Disposition | Rule |
|---|---|---|---|
| `window_briefs.py` | Rulebook v1.5 path and section citations in both briefs (L23–25, L170, L185, L191, L206, L210–226); the step-2 brief's **X-2** task (L213, with `x2own` at L333–347) | **change, tests first:** (a) the rulebook path and version to `RULEBOOK-v1.6.md`; (b) the X-2 task removed, the §2 step 9 listing kept as information (v1.6 §6.5 control 2 says it is "not the verification"); (c) the step-2 tasks gain the hand review of summary lines, perspective claims, and the report columns **found under** and **class**. The W9 refusal (L318) is unchanged | RQ-01, RQ-07, RQ-09, RQ-10 |
| `test_window_briefs.py` | the generator's tests (a script, run as `python3 -I tmp/tools/test_window_briefs.py <scratch dir>`; it reads settled review windows and today reads `RULEBOOK-v1.5.md`) | **tests first:** add failing tests that (a) the briefs cite `RULEBOOK-v1.6.md` and no v1.5 path; (b) the step-2 brief has no X-2 task and still lists the changed theory; (c) the step-2 brief names the hand review, perspective claims, and both new columns. Then change the generator until they pass | as above |
| `qualifier_check.py` | Part A, advisory | **no change.** v1.6 §2 keeps it advisory and names no acceptance test as passed (RQ-10); its use changes only by an amendment (§13) | RQ-10 |
| `consolidation_gate.py` | the 25-source gate (v1.4 §12) | **no change.** The gate rule is unchanged in v1.6 [V: v1.6 L241]; the docstring citation stays true | — |
| `close_source.py` | the gate (v1.4 §12), v1.3 with amendment 32a | **no change**, as above; the citation is history | — |
| `window_checks.py` | checks R1, R2 citing v1.4 L71–72 | **no change** to the checks; v1.6 does not change the rules they implement. [I] Line citations into v1.4 are history; replacing them is cosmetic and is not proposed | — |
| `integration_check.py` | formatting of a step-2 integration (Rulebook §4, entry 52a) | **no change.** v1.6 does not change §4's formatting rules | — |

**Not a rulebook reader:** the other tools in `tmp/tools/` (search, models, quote checks) cite no rulebook duty [V by search]; no change.

## 3. Order at synchronisation (after approval and the Principal's synchronisation authorisation)

1. Start gate first: `checks/check_v16_start_preconditions.py` exists now and blocks (§4 of the index).
2. Tests first for `window_briefs.py`; then the generator.
3. `REVIEWER-INSTRUCTIONS.md` (S1–S11, C-1 to C-3, and A6 if adopted), verbatim from the approved proposal.
4. `CONSOLIDATION-BRIEF-TEMPLATE.md` (§1 above).
5. `RULEBOOK-v1.6.md` published from the approved draft, status APPROVED; traceability statuses synchronised.
6. The generator's test run and its result recorded in the synchronisation confirmation (the start gate does not run it, since it reads review windows). The start gate run; every gate that synchronisation can satisfy passes; the remaining gates (the coding test review, activation) wait for the Principal.

## 4. Open fifth-round defects that bear here

- **V5-6** (per-window class figure): the template asks each raising reviewer for the class; how the figure is computed waits for the Principal. No template text depends on the answer.
- **V5-5** (locus as a coded field): the integration commission's coding table carries a locus column; whether its agreement is reported waits for the Principal.
- **V5-7** (change-log grant): the second coder's commission supplies the change logs only where the Principal grants them.
