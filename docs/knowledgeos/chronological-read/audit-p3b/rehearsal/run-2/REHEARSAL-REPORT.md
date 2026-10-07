# REHEARSAL-REPORT — OB9100-r2 (run-2)

authority: generated (operator session). Synthetic ids only.

## 1. Identity
- Brief: `REHEARSAL-BRIEF-r4.md`, sha256 `1113065030087eb7c53e54455d3cc57cde0532a8e411a92ef058be3351e338da` (verified by `sha256sum` at session start; matches the hand-off). G-LOG id: G-LOG-0115.
- Bound commit: `4e1636f3210dbbf60c76c3dcefdd69ee96a0f7b6`
- `ENV.json branch_commit`: `4e1636f3210dbbf60c76c3dcefdd69ee96a0f7b6` (C1: `True`)
- `activation_commit`: `198d7ec28ce4b673119cf8111c85afe0b6a91121`
- `inputs_commit`: `4652d26fffdb78f2c9d26d8f7e92cc6bd23d8874`
- T: `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env`
- `<M>`: `claude-opus-5-5`
- `<D>`: `2026-10-07`
- `<S>`: **not located**. C2 did not run (see §8 below).

## 2. Step log
| Step | Command | Exit | UTC |
|---|---|---|---|
| 0a, 0 | human terminal steps | not observed by session (reported done by the human) | — |
| hand-off | `sha256sum` of brief | match | 2026-10-07T20:07Z |
| 1 | C1 | 0; `OK isolated…`, `INTEGRITY-OK`, `True <E>` | 2026-10-07T20:07:53Z |
| 1 | `pwd -P` | 0; = E | 2026-10-07T20:07:53Z |
| 2 | C2 | **not executed**: the tool call was denied by the Claude Code permission classifier (auto mode) before running | 2026-10-07T20:08Z |
| 3–14 | — | not run (stop) | — |

- Step 0a integrity: not observed by the session. Step 1 integrity: `INTEGRITY-OK` (W clean, bound commit ancestor of HEAD, check file all OK under `--quiet`).
- Precheck `tool_sha256_frozen`: not available (C4 not run).

## 3. Per run
No run dispatched. All 6 runs (`OB9100-R7-L01`, `-L02U01`, `-L02U02`, `-L03`, `-L04`, `-L02S`): not dispatched; no reader calls; no READ-LOG refusals. No C3/C5c probes run.

## 4. Verify
Not run (no verify after a stop). No verify report exists.

## 5. Criterion table
| Criterion | Evidence | Result |
|---|---|---|
| (i) No X | no verify report | not evaluable |
| (ii) Every check exercised | no verify report | not evaluable |
| (iii) End to end (BATCH-PASS) | no verify report | not met |
| (iv) Residual A | no failure strings | none to report |

Overall: **FAIL (stopped before dispatch)**.

## 6. Residual A
None (no verify). No A threshold; G4 may still fail on A.

## 7. Outcome (§6)
**§8 stop** at step 2: SEAL / S row of §6 ("any §8 stop → stop and report; nothing more runs in the session"). Next actor: the human. No re-snapshot, no deviation of procedure performed.

## 8. Stops and deviations
- **Stop:** step 2 (C2) could not be executed. The literal C2 command (guard, then `ls -t ~/.claude/projects/`) was denied by the session's permission layer. `<S>` was therefore not located, step 2's "Must hold" (it exists) was not established, and the brief permits no other command to locate it. §8 "a failed check" applies.
- No other command was substituted. No dispatch, no prepare, no precheck, no probe, no write to W, PROD or the ledgers.
- Evidence written to `T/scratch/run-2/` (operator instruction under G-LOG-0115 F4; not committed into W).
- Evidence files present: `ENV.json`, `REHEARSAL-REPORT.md`.
- Evidence files absent (never produced after the stop): `PRECHECK.json`, `S5-VERIFY-OB9100-R7.json`, `INPUT-MANIFESTS.json`, `WITNESS-DIGESTS.json`, `WITNESS-UNIT-DIGESTS.json`, `ARCHIVE-SHA256.txt` (no `T/archive/OB9100/` and no `T/scratch/snap-*` exist).
- The not-validated list of brief §7 applies by reference.

## 9. No interpretation
No H1–H5 statements, no estimates, no theory statements.
