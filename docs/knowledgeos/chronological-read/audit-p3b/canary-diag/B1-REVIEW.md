B1 REVIEW (commit 6f3d1aa03). S = CR/scripts
VERDICT: PASS-WITH-MINOR-FIX. D-7, D-11 and row 23 are implemented as adopted, with R7-only gating and no weakening. Open items are the already-known testpass consumer, one stale agent-facing schema line, and a few MINOR notes.

Tests: `unittest test_p3b_s5_r5 test_p3b_s5_r7_universe test_p3b_s5_verify` ran 142 tests, OK (25 s). The commit adds 7 verify tests plus r5 and universe tests. Their names show RED-first coverage: test-defined-without-field passes, agent value ignored, deterministic hash, missing plan fields still fail, no plan below TEST-DEFINED, MOVED/ESCALATED create no claim, every basis form still claims, S2 scope. The commit message says "RED tests first" but includes no RED run output. I did not re-run RED.

1. [MINOR] test_plan_sha256 field set (S/p3b_s5_verify.py:107-110 vs rev3 §13.10a, prompts/20260925_1204_p3b-agent-contract-r2.md:1028-1037).
 - TEST_PLAN = statement, claim_type, competing_hypotheses, contradicting_evidence (the B search record: population, method, terms, termination bound), falsification_condition (decision rule), temporal_scope. This matches §13.10a items 1-3, 5-7.
 - Optional discriminating_evidence and counterexample_search match §13.10 C/D (contract:1012-1013).
 - Gap: the "X as a mechanical definition" for structural claims has no named field. It is covered only if X sits inside one of the hashed fields. Fix: name the X field in the annex, or add it to TEST_PLAN_OPTIONAL.
 - Side effect: every kind at TEST-DEFINED, not only HYPOTHESIS and STRUCTURE-CANDIDATE, now needs all 6 plan fields (verify:203-211). That is stricter than before but consistent with §13.10a. Confirm that is intended.

2. [MATERIAL, known open] S/p3b_s5_testpass.py:59-66 build_frame still reads r["test_plan_sha256"] and raises "lack test_plan_sha256 (§13.9)" for every R7 record, because the agent no longer writes it.
 - Lines 184-188 persist the agent field into the manifest.
 - Fix: have testpass take the hash from the verifier report body.test_plan_sha256 (verify:1165), or call verify.test_plan_sha256(r).
 - I found no other consumer in S/*.py. Accept, freeze and state read none by that key. The s4 scripts are legacy.

3. [MINOR] S/p3b_s5_prepare.py:152 (agent-facing schema) still lists "test_plan_sha256 (if TEST-DEFINED)" as a profile field.
 - The package §3 says the key leaves the required set ("Changed" list, H-3).
 - Not fixed in B1, so the agent is still told to write it. It is harmless because the value is ignored.
 - Fix: edit the line, if the schema is not frozen with the contract hash. Otherwise record it in the annex.

4. [OK] Gating: `rev7 = revn >= 7` (verify:365); the old check is kept verbatim in the `elif` (verify:1015-1016). body["test_plan_sha256"] is added only under `if rev7` (verify:1165), so R2-R6 reports stay byte-identical.
 - The G-09 docstring (verify:41-44) is accurate.
 - An agent-written value is never read, compared or hashed. Hashing only the TEST_PLAN keys excludes it, so a forged field cannot alter the derived hash.

5. [OK] Birth claims (S/p3b_s5_r7_universe.py:361-365). birth_basis (S/p3b_s5_r5.py:452-456) matches ESTABLISHED-*-BIRTH[S], MOVED[S, ...] and BIRTH-UNRESOLVED-MTIME-ONLY[S].
 - Remaining forms carry no source claim: UNORDERED-BLOCK[BULK-nn] and NOT-EVIDENCED-IN-CAPTURE have no S-id.
 - ESCALATED[TIMESTAMP-ANOMALY: reason] has no basis S-id. Before B1 it claimed only if the free text held an S-id token.
 - ESCALATED[G-08: sole basis S is X] is not a claim. Its source is SECONDARY or UNKNOWN and is, by definition, not evidence.
 - No legitimate birth that rests on evidence loses its claim. The whole flag still follows `startswith("BIRTH-UNRESOLVED-")`, so MOVED and ESTABLISHED still require a whole-file read. Whole-file is preserved.
 - Verify's own consumers (G-04, G-08, D-23 at :859-861, S3 coverage at :927-930, G-01 at :1070) already used birth_basis, so claims and checks are now aligned.

6. [MINOR] Whole-file check r5.reading_state_violations (S/p3b_s5_r5.py:322-325) still iterates SID.findall over every births value.
 - A MOVED quote or ESCALATED reason S-id on a non-whole source still raises "cites non-WHOLE-FILE". That is stricter than D-11 and inconsistent with row 23, which says quote ids are not citations.
 - It is not a weakening. Because it is shared with R6, changing it needs a revision gate.
 - Fix or disclose: switch to birth_cited() under R7 only.
 - R6 claims (S/p3b_s5_r6.py:196-199) correctly keep the token behaviour.

7. [OK] S2 (S/p3b_s5_r5.py:459-470): birth_cited() is birth_basis() plus the G-08 id, with the regex taken from verify:640. This matches row 23 (CONTRACT-WINS). Residual S-ids are not unchecked:
 - AUDIT and G-01 use `cited = SID.findall(json.dumps(r))` for all objects and records (verify:1046-1056), which covers every token.
 - G-08 checks the named id against provenance (verify:640-642).
 - The S3 range check and quarantine scan are not touched by this commit.
 - Caveat: s2_violations is shared and not revision-gated, so R2-R6 now accept MOVED-quote and TIMESTAMP-ANOMALY S-ids outside row sources that S2 formerly rejected. Under R2-R6 AUDIT and G-01 still bound them. If "historical reports byte-identical" is meant to cover S2 results, gate by revision. Otherwise note it as disclosed.

8. [OK] Single copy (verify:90, 194): `r5 = _load("p3b_s5_r5", ...)` creates a second module instance next to r6.r5. r5 is pure (stdlib imports only, no cycle), and birth_basis is stateless. No import-order or behaviour change on R2-R6 verify paths; those tests pass. The s4 legacy copy (p3b_s4_verify_r22.py:64) is separate and out of scope.
