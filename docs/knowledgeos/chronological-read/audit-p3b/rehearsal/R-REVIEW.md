# R-REVIEW: S5 v2.9 rehearsal (R1 2f7338b26, R2a e85e48c8f, R2b f07569e66, R3 a09d8c945; brief sha 4707ca2c...)

VERDICT: G2-READY-WITH-FIXES (2 small BLOCKING fixes, then re-freeze the brief by new sha; 6 MINOR)
Tests: 110 tests OK (brief, harness, batch, view_quarantine, evaluated). R3 = brief + its test only (git diff f07569e66..HEAD: 2 files).

## BLOCKING
B1. cause_class() (test_p3b_s5_r7_rehearsal_batch.py:267-270) misclassifies a frozen A1 row as D. Regex `R7-W \S+: \d+ dispatches with tool effects`
    cannot match the real string `R7-W W2 <run>: N dispatches with tool effects` (witness.py:243; `\S+` eats "W2", then " " != ":").
    Verified by running it: returns D. EG6-SPEC-A-v2 §3 row A1 says A1. Brief §5:158 offers this helper to apply the mapping and
    §5:209 makes D = rehearsal FAIL + "return to design", so an agent-caused double dispatch would be mis-routed to design.
    Fix: `R7-W W2 \S+: \d+ dispatches with tool effects`; add a test over every `R7-W` string emitted by witness.py (also W1 "agent <id>: unreadable
    meta.json" and W2 "notification names dispatch" are real strings that the frozen mapping does not register -> D; list them in §5 as known D-by-rule).
    The helper's sha is bound in §2, so the brief must be re-frozen.
B2. Nothing in §4 verifies the instrument itself at run time. precheck_v29 checks only the ENV's scripts/ + prompts/ (precheck_v29.py:238-247).
    The tools that run from W (make_env.py, harness_runtime.py, run_assemble.py, run_verify.py, precheck_v29.py, rehearsal_batch.py) are never
    hashed or compared to the §2 table at run time. The drift test checks them only in a unit run. §2:83 "a PASS binds the environment to the table"
    holds for the 8 tool_sha256_frozen rows only. G2 approves "by sha", so a dirty W would run unapproved bytes.
    Fix: add a step 0a (human, before make_env): `git -C W status --porcelain` empty AND `git -C W merge-base --is-ancestor f07569e66... HEAD` AND a
    sha256sum -c of the §2 BOUND-SHAS table (or run the drift test); add to §8 stops. The session should repeat it at step 1.

## MINOR
M1. Step 5b/§4:130 "with the binding line first": the emitted prompt already begins with `S5-RUN-BINDING ...` (orchestrate.py:274). An operator
    who prepends one gets W2 "more than one binding line" = X = false "return to design". Say "send the file verbatim; add nothing".
M2. Isolation is detection-only for agents. Agents are general-purpose with full Bash/Write and the same user rights; T is a sibling of PROD
    (`personal/`), so no technical barrier to PROD/corpus exists (prompt + W8 after the fact). make_env/runners are tight (make_env.py:95-106 refuses
    PROD, W, existing; harness_runtime.py:67-83 isolation; run_*.py under_env path guard; agent cwd resets to E; dry-run test asserts W clean) and
    I found no write path to PROD/W/ledger/default archive from the scripted steps, nor corpus read (no 02-FILES/hold-out file in the env; seam
    patches are in-process). But the probes (step 3/5c) cover only the PROD+WCR ledger and the default archive (and `2>/dev/null` hides a mistyped
    path). `git -C W status` is in §8 but no step runs it; PROD status has no baseline (PROD tree is already dirty).
    Fix: add a per-run `git -C W status --porcelain` and a PROD `git status --porcelain` baseline+diff to 5c; consider T outside `personal/`
    (e.g. under /tmp or ~/); state in §7 that the agents' non-access to PROD/corpus is by instruction and witness only.
M3. Seam honesty: the seam itself is honest (2 whole-line replacements, seam_diff + precheck catch tampering, make_env.py:109-117; parity probe).
    Patches in the runner (files_meta, hubs, holdout_sets, assert_sealed, verify_frozen minus plan hash, sha256_file stand-ins; harness_runtime.py:118-142)
    are all listed in §7 item 5. NOT listed although package v4.1 §5 "does not validate" requires them: the rebind, the production golden prompts,
    the LOAD prediction, the cause mapping on real failure strings; also that the manifest/plan/state/activation commit (and so the W2 canary) are
    synthetic env commits. Also not in the batch (only the allowed-mention variant is disclosed): the negative seal control (H3) runs only as a unit
    variant (COVERAGE:46), not with agents. §7 says "from R2B-HARNESS §5, in substance"; add these.
M4. (ii) caveats. (a) W.w5_declared_stages is tautological here: R7-PROVENANCE is written from the witness's own stages (run_assemble.py:57-81), so
    its >0 shows nothing about W5; add to §7 item 7. (b) Inflation by agent input: E.agent_lines_parsed, W.tool_calls, E.anchor.* count agent-supplied
    items but only after/at real evaluation (diff 2f7338b26); no counter is bumped without its check running, and BATCH-PASS is required, so I found
    no vacuous-pass route. The 4 zero ids are right: layer_a_quotes_open and u_channel_notes exist only under W = U (then no BATCH-PASS), and
    s1_pair_checks.OTHER / register.OTHER are always failures. (c) The converse: (ii) needs the agents to choose R.later_dropped, S1 NO,
    NOT-DETERMINABLE, d5, census... so a correct but different agent judgement fails (ii) with no X. The A-only row covers it; call it "not an
    instrument defect" in the report. R1 counters change no verdict (on/off identity test passes; counters at check sites only).
M5. §6 gaps. A BATCH-UNDETERMINED not caused by a missing archive has no outcome row (stop + report is the natural reading; write it). The helper
    maps `R7-W UNVERIFIABLE-WITNESS` to D, while §5:156 says U; say the helper is not authoritative for U. Snapshot timing: the copy at steps 7/11 may
    predate the transcript flush of the last notification/marker, giving W1-NOTIFICATION-ABSENT / W5-marker strings (class X) = "return to design" for
    an operator artefact; the W-U row restores only a missing archive. Add: re-snapshot into a NEW dir and re-run steps 7/11+13 is allowed once for a
    timing-only X, recorded as a deviation (or make the human decide, D-list 5).
M6. Archive workaround (§4:145): sound (copy then archive's prefix + lost-file checks; new dir each time; snapshot 2 extends 1; orchestrate.py:424-446),
    disclosed in §4 and §7 item 6. Tamper risk is small: it is the same transcript bytes as the production path, copied after all agents finish; any
    snap edit breaks the prefix check or the W7 digest freeze. Remaining: the copy cannot be test-validated (stated), and the session copies its own
    transcript. Fine for a rehearsal.
M7. Cosmetic: step 3 uses PROD/WCR and steps use T/RH which §4 "Shorthand" lists only as RH, T, ECR; `\|` in table cells must be typed as `|`; the "three
    placeholders" claim is off (M, D, S + PROD/WCR).

## Checks 4, 5 (no finding)
Coverage: COVERAGE.md covers every package §5 item (a-z list) with counter ids and tests; exceptions disclosed = allowed-mention (variant, G-01 open).
Negative controls are live: NegativeControls.check (batch test:565-575) applies one mutation per family F1-F13, asserts BATCH-FAIL, the family code
substring and the pre-registered class; plus S1-NO path controls. Every coverage item has a counter > 0 in the ideal run; the only vacuous items are in M4(a).
View-quarantine fix (verify.py:512-517): rev7 only; `<label>.view.txt` gets the label context only when the stem is a batch label; hold-out label
names are counted independent of context (common.py:214); any other file stays strict; slices are written by `prepare` and hash-checked against
INPUT-MANIFESTS/SLICE-VIEW derivation, and W8 flags agent Writes outside the permitted paths, so an agent cannot plant an allowed mention.
X code set (§5:162-177) = EG6-SPEC-A-v2 §3 X row verbatim; the §2.8b move of one W5 batch string to S is right; the two non-emitted tokens are correctly disclosed.
D => fail like X (assessment): reasonable and fail-closed, but D contains real instrument-side strings (W1 meta.json, W2 notification) and, with B1,
a real agent A1 string. With B1 fixed it is acceptable; keep it labelled a proposal.

## Decisions for the human at G2
1. Approve the brief by sha (after B1/B2 fixes and re-freeze) and set the commit/sha to dispatch.
2. Coverage: accept the list incl. the allowed-mention variant outside the batch and the negative seal control as unit-only (G-01 stays open).
3. Run count: 6 agent runs (3 SINGLE + 2 UNIT + 1 SYNTHESIS), one rehearsal, no repeats; re-run only by a new G2 act.
4. Pass criterion (i)-(iii) + (iv) report-only; proposal D => fail like X; zero set of exactly 4 ids.
5. Snapshot-timing X (M5): allow one declared re-snapshot, or treat as a real X.
6. Location of T (sibling of PROD vs outside) and whether PROD/W status probes are mandatory.
7. Who runs steps 1-14 (a fresh LLM session executing the brief) and that agents have full tool rights, containment by instruction + witness.
8. G-01 (allowed hold-out mention in assembly records) remains an open human decision; the rehearsal neither tests nor settles it.
9. Model id `<M>`: opus-5-5 or [1m] only; the session self-reports it.
