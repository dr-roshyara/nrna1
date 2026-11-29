# R-RECHECK: rehearsal brief r2 (commit 11a055982), bounded re-check

VERDICT: G2-READY (one optional MINOR, N1, may be folded in before the G2 act but does not block)

Verified: brief sha256 = 3ab133fdd12aefa1fae2e3a086b1800751618a8e22f00c7119d2117bedb4c37b (matches).
`cd CR && sha256sum -c audit-p3b/rehearsal/REHEARSAL-BOUND.sha256`: all 26 lines OK.
Tests (brief + harness): 43 tests OK.

## Re-check of my findings
- B1 CLOSED. test_p3b_s5_r7_rehearsal_batch.py cause_class: A1 W2 row is now `R7-W W2 \S+: \d+ dispatches with tool effects`;
  call row narrowed to `call i (tool): W[348] `; UNVERIFIABLE-WITNESS -> U (CLASS_ORDER gets U last). The brief test now checks
  that every emitted R7 failure template has a class. D-BY-RULE list at brief :263-271 (7 strings), disclosed.
- B2 CLOSED. REHEARSAL-BOUND.sha256 covers every tool that runs from W (make_env, runners, harness_runtime, precheck, generator, counters,
  guard, both test helpers). Step 0a (:139) and C1 (:165): guard, W clean, merge-base --is-ancestor of f07569e66, sha256sum -c, print INTEGRITY-OK;
  §8 :351 makes a miss a stop. Dry-read of 0a: every command is valid and self-contained (`&&` chain, subshell for the cd, baseline written not printed,
  BASE created before make_env, T = BASE/env does not exist). make_env now refuses any target under personal/ (BASE is outside it).
- M1 CLOSED (:147 "send the emitted prompt file verbatim; add nothing; it already starts with the binding line").
- M2 CLOSED. T outside `personal/` plus the make_env refusal (+ test); C5c prints misroute/wdirty/prodnew/refused; PROD baseline file; and the
  instruction-only containment is stated. Residual, see N1.
- M3 CLOSED (:330 rebind / golden prompts / LOAD / cause mapping not exercised; :331 synthetic activation commit and canary; :332 unit-only seal control
  and allowed mention).
- M4 CLOSED (:325 W.w5_declared_stages tautological; A-only row :310 states a different correct agent judgement is not an instrument defect).
- M5 CLOSED (U-other-cause row; helper vs section precedence :231; W-U row restates). Snapshot timing: see assessment.
- M7 CLOSED (commands are code blocks, each declares W/T/B inline, so no placeholder/pipe-escape issue).

## Assessment of builder deviations
1. M5 re-snapshot only before freezes; a timing X found at verify counts as X, annotated. SOUND. The refusals occur before any write:
   freeze-units refuses at orchestrate.py:495-496 (no UNITS-VALIDATED marker), freeze-final at :802 (no ASSEMBLED/FINAL-VALIDATED marker),
   and the final freeze is written once (:817-819), so a post-freeze re-snapshot is genuinely not possible; calling it X (annotated, human decides)
   is the conservative reading. `archive` only appends into a new dir (prefix check), one re-snapshot then a stop. Accept.
2. D-BY-RULE, three call-tagged reader strings (W1 reader call without tool_result; W2 reader call under another run/batch; W2 label != plan owner).
   They are agent-side reader errors, and sending the rehearsal back to design for them is a false instrument alarm. RECOMMEND: the human treats
   exactly these three as A1 FOR THE REHEARSAL ONLY (annotated in the report as "D-by-rule, treated A1 by G2 ruling"), the registration for the G3 v2.9
   text. Keep the other four D (the two R7-U revision-mismatch strings and W1 unreadable meta.json / W2 notification mismatch are tool or transcript side,
   i.e. instrument signals). If the human declines, the brief as written is still coherent and fail-closed.

## New issues in r2
N1 (MINOR, optional). 0a and C5c run `git -C PROD status --porcelain`; plain `git status` may refresh/write PROD's `.git/index` (stat cache), a write
   to the production checkout's git metadata. Use `git --no-optional-locks -C ... status` in 0a (:139) and C5c (:180). Re-freeze needed if changed
   (so decide at G2: accept as is, or one more small re-freeze).
N2 (note). The baseline covers only PROD's `docs/knowledgeos/chronological-read` path; a PROD write elsewhere by an agent is undetected (consistent with the
   stated instruction-only containment). No other new issue found; no tool byte changed in the bound set except make_env.py (rebound).

## Decisions for the human at G2 (delta)
1. Approve by sha 3ab133fd...c37b. 2. Rule on D-BY-RULE (three strings -> A1 for the rehearsal only, or leave D). 3. Accept timing-X-at-verify = X annotated.
4. N1: accept or re-freeze with --no-optional-locks. 5. All earlier items (§10 proposals incl. D fails like X, location of T, G-01 open) stand.
