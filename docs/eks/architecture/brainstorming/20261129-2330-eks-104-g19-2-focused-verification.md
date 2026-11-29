# EKS-104 G19-2 — focused provenance verification of the corrective commit

- **Role:** Independent Verification Engineer (not the implementer). Date: 2026-11-29.
- **Basis:** the committed repository, read directly with read-only git commands. I did not rely on the implementer's report or commit message for any [V] below.
- **Labels:** [V] verified by me · [I] interpretation · [H] hypothesis · [R] recommendation · [P] Principal decision. Implementer evidence is cited as implementer evidence only.

## 1. Commission and objective

Principal commission: a focused verification of the EKS-104 G19-2 evidence-provenance correction. The question is whether the corrective commit correctly re-attributes "a stdin read error blocks" in the guide 07 failure-layer table, without rewriting history and without exceeding its scope. This is not a technical re-verification of the DB-safety hook. Excluded: Q-2, `onFailure`, G19-1, G19-3, G19-4 … G19-7, hardening, EKS-106, EKS-107.

## 2. Commit and baseline examined

| Item | Finding | Label |
|---|---|---|
| Target | `6fed79159d949fadbfc382385296454f774fb626` exists; author date 2026-11-29 09:02:32 +0100; one parent | [V] |
| Parent | `ef142715652d2da57fafcec2935d2d6a96d66106` = the reported baseline `ef1427156` | [V] |
| Baseline consistency | `ef1427156` is an ancestor (the direct parent) of the target. It is another session's commit ("window C145 drafted … no story applies"): 6 files, 201 insertions, all under KnowledgeOS manual-theory paths; none of the three files the target changes | [V] (stat only; the paths were not opened, per the read boundary) |
| Concurrent commits | Between the Gate 1.9 record `4284611c6` and the target lie `b4bed749f` and `ef1427156`, both KnowledgeOS window commits of other sessions. Earlier interleaved commits (`fd4f49b12`, `16a58bd1f`, `afd89c957`, `eec0db16c`, `c515d0857`, `201da6802`) are likewise other sessions'. None touches the target's files | [V] |
| Current HEAD | `6fed79159` (HEAD at the time of verification); no later commit touches the three files | [V] |
| Diff | 3 files: `.claude/sessions/2026-11-29.md` +9/−0; `developer_guide/ai_platform/07_db_safety_hook_stdin_contract.md` +1/−1; `docs/knowledgeos/backlog/EKS-104-db-safety-hook-stdin-contract.md` +29/−0 | [V] |

## 3. Evidence sources

- Gate 1.7 report `docs/eks/architecture/brainstorming/20261129-2100-eks-104-gate-1-7-independent-verification.md` (summary line 13; E-5, E-7; §8 failure-path table; F-1).
- Gate 1.8 commits `3b5245b4d` (RED, test file only), `44c5a4ba2` (GREEN, `db-safety-check.sh` only), `e5218ffc6` (documentation; introduced guide 07 line 76), `f1c496fc7` (addendum); the story's "Gate 1.8 implementation report (the implementer's evidence; not independent verification)" and addendum.
- Gate 1.9 report `docs/eks/architecture/brainstorming/20261129-2300-eks-104-gate-1-9-independent-verification.md` (key result 1; E-3, E-4; §8 table; G19-2 row and recommended action 1).
- Guide 07 (failure-layer table), the story's "G19-2 corrective pass" section, and the EKS-104 G19-2 section of `.claude/sessions/2026-11-29.md`.

## 4. G19-2 verification

**Before (parent, line 76, introduced by `e5218ffc6` [V via blame]):** the whole layer-1 row, including "a stdin read error", carried "**yes** [V, Gate 1.7]".

**After:** "**yes**. Evidence differs by item: everything except the stdin read error is [V, Gate 1.7]. **Stdin read error:** Gate 1.7 found that it did *not* block (exit 1, F-1); Gate 1.8 implemented the correction (implementer evidence); Gate 1.9 independently verified that it blocks [V, Gate 1.9]."

| Attribution in the corrected row | Supporting record | Result |
|---|---|---|
| Gate 1.7 found the stdin read error did **not** block (exit 1, F-1) | Gate 1.7 E-7: "[V] **exit 1** for `db:wipe` with `cat` unavailable"; §8: "stdin read fails (`cat` unavailable) → 1 → no (fail-open, protected command) [V] probe4"; F-1 MAJOR | supported [V] |
| Gate 1.8 implemented the correction, labelled implementer evidence | `44c5a4ba2` changes only `db-safety-check.sh` ("the shell entry point no longer reads stdin"); `3b5245b4d` adds the F-1 tests; the story's report is titled "the implementer's evidence; not independent verification" | supported; correctly not presented as independent [V] |
| Gate 1.9 independently verified that it blocks [V, Gate 1.9] | Gate 1.9 key result 1: "F-1 is closed for every stdin read error that Python raises [V]" (directory, EBADF, closed fd 0, non-blocking empty pipe; exit 2); E-3, E-4; §8 table | supported [V] |
| Other items keep [V, Gate 1.7]: python3 absent; script missing, unreadable, crashing or syntax error; invalid code; signal | Gate 1.7 line 13 and E-5 ([V] via the test suite and probes); §8 rows python3 not on PATH, decider missing, unreadable, raises / syntax error, returns 0/1/2/3/7/13, child killed by a signal — all exit 2, [V] | supported [V] |
| Conformance with the Gate 1.9 corrective action | G19-2: "Relabel the stdin part as '[implementer, Gate 1.8; V Gate 1.9]' or cite this report. Keep [V, Gate 1.7] for the other items." The row relabels the stdin part with exactly those two sources (in prose) and keeps [V, Gate 1.7] for the rest | conforms [V]; prose rather than the suggested bracket form [I], acceptable |

**G19-2 is resolved** [V].

## 5. Historical integrity

- **No retrospective credit to Gate 1.7** [V]: the row now states that Gate 1.7 found the opposite.
- **Gate 1.8 implementer evidence not presented as independent** [V]: labelled "(implementer evidence)".
- **Gate 1.9 correctly attributed** [V] (§4).
- **No earlier finding or verdict rewritten** [V]: the commit has exactly one deletion (the guide 07 row being corrected); the story and session log receive appends only (+29/−0, +9/−0). Earlier Gate sections in the story and earlier session sections are byte-unchanged by this commit.
- **Gate 1.7 and Gate 1.9 reports byte-unchanged** [V]: sha256 `bf07a3386d872458101778b837b0b1ed8ed6b02d58b06cfda9cd0a5f48b4c57b` and `e024cfa7d6d50a922d007f33490a69d239834bacc9d11104e0339844ea1909a1` — both match the expected values. Each file has exactly one commit in its history (`4ad4ef73d`, `4284611c6`); the working-tree blob equals the HEAD blob; neither has uncommitted changes.

## 6. Diff and scope

- **Guide 07:** one line changed (the layer-1 row); no other guide content changed [V]. The change is limited to G19-2 [V].
- **Story (12 items) checked against the commit** [V unless marked]:
  - 1 objective, 4 correction location, 5 before/after: match the diff exactly.
  - 2 baseline `ef1427156` "(another session's commit)": true.
  - 3 baseline working tree "34 pre-existing entries, none in the authorised files": cannot be reconstructed from history; the current working tree has 34 entries, none in the three authorised files — consistent, not proof [I].
  - 6 files changed and 7 "1 insertion and 1 deletion in guide 07": true.
  - 8 "the commit that adds this section": true (`6fed79159`).
  - 9 "only other sessions' entries remain uncommitted": consistent with the current state; ownership of those entries not verified [I].
  - 10 excluded scope untouched: true for the paths (§ below); "no tests were re-run" is implementer-reported and consistent with a documentation-only diff.
  - 11 outstanding G19-1, G19-3 … G19-7: descriptions match the Gate 1.9 findings table.
  - 12 "EKS-104 remains NOT accepted": true; nothing in the commit claims acceptance.
- **Session log:** an appended section only; accurate summary of the change; states "not accepted" [V].
- **Scope (V-5)** [V]: the commit does not touch `.claude/settings.json`, `CLAUDE.md`, `.claude/scripts/db-safety-check.sh`, `.claude/scripts/db_safety_check.py`, `.claude/scripts/tests/`, EKS-100 … 103, EKS-105 or any PublicDigit path (the most recent commit touching the hook paths is `44c5a4ba2`). The diff consists only of an appended block in two files and a one-line replacement in guide 07, so no pre-existing content in those files was overwritten. I did not attribute any current uncommitted file to this pass.

## 7. Evidence classifications

- [V] My own observations: everything in §2, §4, §5 and §6 marked [V], obtained by `git show`, `git log`, `git blame`, `git diff --numstat`, `git rev-parse`, `git hash-object`, `sha256sum` and reading the records.
- Implementer evidence (not verified by me): story items 3, 9 (working-tree ownership) and "no tests re-run".
- [I] Interpretations: the prose relabel is an acceptable form of the Gate 1.9 action; story items 3 and 9 are consistent but unprovable.
- No Principal decision [P] is made or implied here. I did not re-run the DB-safety test suite: the question is one of provenance, and the technical claims are attributed to the Gate 1.7 and 1.9 reports, which I checked as records.

## 8. Verdict

**VERIFIED WITH OBSERVATIONS — G19-2 RESOLVED, non-blocking observations remain.**

- G19-2 is resolved.
- The evidence supports proceeding to Gate 2.0 with respect to G19-2. The acceptance decision is the Principal's [P]; I make none.

## 9. Non-blocking observations

- **O-1 [I]:** the corrected row says Gate 1.9 verified that a stdin read error "blocks" without qualification. Gate 1.9 verified this for read errors that Python *raises*; a non-raised partial read on a non-blocking stdin still exits 1 (G19-1), and the EISDIR case fails at interpreter start-up (G19-3). Both are separate, excluded findings; the attribution itself is correct. [R] When G19-1/G19-3 are decided, consider qualifying the row ("raised read errors").
- **O-2 [V]:** guide 07 line 9 ("awaits the Gate 1.9 independent verification") and line 171 ("Gate 1.9 independent verification pending") are now stale next to the new [V, Gate 1.9] citation on line 76. Same class as G19-5; outside this commission.
- **O-3 [I]:** story item 7 uses "[V, implementer]", the label pattern Gate 1.9 flagged as G19-6. It is clearly marked as implementer evidence, so provenance is not misrepresented; [R] use "implementer-reported" for consistency.
- **O-4 [I]:** story item 3 (34 baseline working-tree entries) cannot be independently reconstructed; it is consistent with the current state and not contradicted.

**Observation count: 4** (all non-blocking).

## 10. Confirmation

No corrective implementation was performed. I ran only read-only commands (no state-changing git command, no database access, no artisan command, no test run). The only file written in the repository is this report, `docs/eks/architecture/brainstorming/20261129-2330-eks-104-g19-2-focused-verification.md`. Nothing was staged, committed or pushed.
