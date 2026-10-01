# B5 REVIEW (875349e78) - VERDICT: ACCEPT with 1 MATERIAL (stale tool, not in the product path) and 3 MINOR
Tests: orchestrate + hub_required + witness: 106 tests OK. (Paths below relative to CR=docs/knowledgeos/chronological-read.)

1. Text/placement - PASS. scripts/p3b_s5_r7_orchestrate.py:209-216 PL_* constants equal V29-ADDENDUM-DRAFT.md:458-462
   (PL-2..PL-6) character for character; PL-1 rendered at :271 as "model_id: {id}" (draft :457). Placement: SINGLE/SYNTH
   PL-1,PL-2 after RECORD IDS block (:270-271); PL-3,PL-4,[PL-5 SINGLE only],PL-6 just before "NO other tool calls"
   (:272); test_B5_H5 asserts order and counts. Draft fixes no inter-line order, so the order is acceptable.
   Nothing else changed in render_prompt (diff hunks: signature, guard, one L+= line). UNIT golden: for UNIT the only
   output delta is exactly the three lines PL-3/4/6 (role gating at :272), so "remove 3 lines => c83bbac1..." follows
   structurally; I did not re-hash it (no fixture rerun). New golden e6123a28... passes (test_..hub_required.py:310,347).
   MINOR-1: the "removal reproduces c83bbac1" claim is only a comment (hub_required.py:306-310), not a test. Add a test
   that strips the 3 lines and compares with the old hash, or accept the comment as a recorded one-time check.

2. Forward pointer to §3.5 - ACCEPTABLE, with ordering constraint. The prompt "restates no rule" (H5) and points; the
   draft itself says the lines are pending the merge (Part 3 intro). Current frozen addendum has no §3.5, so until the v2.9
   merge an agent following the pointer finds nothing, and the lines are not in I(run) text they refer to. Hence:
   MINOR-2 (constraint, gate it): prompts rendered by B5 code must never be dispatched against the pre-v2.9 frozen
   addendum. G2/G3 rehearsal, canary and any real dispatch must run only AFTER the v2.9 merge+refreeze, and prompts
   (and their hashes, WITNESS/INPUT-MANIFESTS) must be re-prepared after it (the prompt goldens/prompt_sha in manifests
   are code-derived, so a prepare before the merge is stale only if the addendum hash is bound in the prompt: it is, via
   the ADDENDUM entry in the manifest). Recommend a precheck that §3.5 and the R7-ANNEX markers exist in the frozen
   addendum before prepare; currently nothing enforces this.

3. model_id - PASS in product path. Threaded from CLI --model-id (main :1446-1455, required) -> prepare(:347, checked
   against V.MODEL_IDS at :350 before dispatch_root_check and before any write) -> render_prompt(:384). Not hard-coded.
   render_prompt itself also Refuses SINGLE/SYNTH with a bad/None id (:243-244); a raise there happens inside prepare
   before the per-run file writes (prompts dict built first, :381-385, written at :386+), so refusal writes nothing.
   Callers: tests all updated (assemble, hub_required, orchestrate, retire:764). 
   MATERIAL-1: audit-p3b/impl/canary_precheck_v28.py:47 calls O.prepare(...) with no model_id and :56 calls
   O.render_prompt(...) with no model_id. It now raises Refused (prepare) at the first call. Not covered by the suite.
   It is the frozen precheck tool behind the 20260930_S5-CANARY-PRECHECK-v28*.json artifacts. Fix: either mark it
   historical/superseded (record that it cannot run on HEAD, do not edit the evidence), or add model_id=c.MODEL_ID (it
   already uses c.MODEL_ID at :69) to both calls. No other caller in scripts/ or impl/ (grep render_prompt|prepare).
   MINOR-3: prepare(model_id=None) and render_prompt(model_id=None) keep optional defaults while required in practice;
   harmless (Refuse), but making them required would have caught MATERIAL-1 at import/call time.

4. SYNTHESIS write set - PASS. universe.py:61 SYNTHESIS_WRITES, :958-959 permitted_writes; witness.py:265 uses it, so a
   Write of the FRR from a SYNTHESIS run is W8 (new test_B5_row4_*, witness tests). No consumer expects a synthesis FRR:
   verify.py:269-272 loads FRR over `reading` runs only; orchestrate.freeze_units:453 and witness.py:452 use UNIT runs
   only; universe.py:907/925 UNIT-RECORDS only. Prompt write list still rendered from permitted_writes (:268), 3 files.

5. Historical isolation - PASS. No R2-R6 module (p3b_s5_r6*.py, r[2-5]) imports r7_orchestrate/universe; r6_verify.py:133
   reads its own FRR path. The changed symbols (FINAL_WRITES unchanged; new SYNTHESIS_WRITES; permitted_writes; prompt
   rendering) are R7-only. The ob0018 pilot (p3b_ob0018_pilot.py) uses its own paths.
