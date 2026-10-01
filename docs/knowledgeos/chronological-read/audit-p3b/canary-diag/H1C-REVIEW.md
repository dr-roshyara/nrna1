H1(c) REVIEW, commit 63b385a7c (paths relative to CR/scripts)

VERDICT: PASS-WITH-MINOR-FIX. The search accepts exactly the facts the old ref check accepted for some ref, and the removal is complete. Two minor items remain: claim_matches is not run through the report sanitizer, and RUN-NOT-READING is dead code.

Findings

1. Equivalence: OK, no MATERIAL finding.
 - Old accept conditions: run in reading_runs, idx hit, sid == cl.source, kind equal, fields equal, _anchored, and (not whole or WHOLE-FILE state plus complete coverage). The new loop applies the same conditions at p3b_s5_r7_evidence.py:171-186. Candidates are filtered by r in reading_runs, s == cl.source and kind. Then the fields test, then _anchored, then whole.
 - The old check required sid == cl.source from the ref, and idx was keyed by the record's source_id. That is the same constraint.
 - The whole test is unchanged. It uses the global states[sid] (verify.py:~188, last run wins) and cov[(run,sid)]. This quirk is inherited, not introduced.
 - An accepted fact that no valid ref could name: none. Every idx key is nameable by a ref. A ref could not name a fact whose fact_id is missing or duplicated. Such facts are still in idx (duplicates collapse to the last one, evidence.py:121), but record_violations flags them (:139-141), so the batch fails anyway.
 - idx holds reading-run facts only. verify.py:~180 fills records_by_run only for `reading` = {UNIT, SINGLE}. The SYNTHESIS run's records are never loaded, and the `r in reading_runs` filter is redundant.

2. Codes: correct, with one dead code. MINOR.
 - The per-candidate branch order FIELD-MISMATCH, UNANCHORED, NOT-WHOLE (:177-183) is the evaluation order and matches CLAIM_CODES. `next(c for c in CLAIM_CODES if c in codes)` returns the highest-precedence code across candidates, as specified. With cands=0, codes is empty and the code is NO-FACT-OF-KIND with candidates=0. That is correct (test_no_fact_of_kind).
 - RUN-NOT-READING can never be emitted. Candidates are pre-filtered to reading runs, so it is never added to `codes`, and idx has reading runs only. It is listed in CLAIM_CODES and in the commit message as if live. The spec says "unconditional per-claim codes". Either document it as reserved/unreachable, or make it live by indexing all records and not pre-filtering. The second option needs the SYNTHESIS records loaded, which exceeds this commit's scope. Recommend documenting it as dead and putting that on the v2.9 list.
 - "Highest precedence" has one effect. A claim whose only near-miss is NOT-WHOLE is reported FIELD-MISMATCH if any other candidate has a field mismatch. That follows the spec rule and is not a bug.

3. Determinism: OK. MINOR on test strength.
 - The sort key is U.canon(list((run,source,fid))), which is sorted-key, compact, ensure_ascii=False UTF-8 bytes (universe.py:68). That is a total order over any JSON-serializable fact_id, including int and None. 7 and "7" canonicalize differently, so there are no ties. The loop `break`s on the first qualifying candidate in ascending order, so it is the minimal match.
 - Byte order: `"F1"` < `"F10"` < `"F2"`, because the closing quote 0x22 sorts below digits. The test only exercises "F10" < "F2".
 - test_non_string_fact_id_is_ordered asserts `in (7,"F1")`, which is vacuous. Under this order the expected value is "F1", since 0x22 < 0x37. Pin it with assertEqual.
 - Unhashable fact_id (list or dict) crashes facts_index at the idx key (:121). This predates the commit and was equally reachable before. Mention only.

4. Removal completeness: OK.
 - FINAL_WRITES drops claim-evidence.json (universe.py:57). The prompt line is fixed (orchestrate.py:126). verify.py no longer reads it.
 - Grep of non-test .py: the only live reader left is p3b_s5_r6_verify.py:168 and r6.claim_evidence_violations, which is the R6 path, untouched and out of R7 scope.
 - New test test_H1c_claim_evidence_write_is_w8 shows a residual write is W8. It passes; the commit message admits it was not RED-first.
 - Leftover prose mentions of claim-evidence in non-py docs under CR (not read for content) belong to the v2.9 text list.

5. claim_matches: structure OK. MINOR sanitization gap.
 - Structure is {label: {claim id: [run, source, fid]}}, built via setdefault(lab). EMPTY-path labels get no entry. Absent r7res gives {}. The body key is added only for rev7 (p3b_s5_verify.py:1120).
 - JSON: values are lists, so a non-string fact_id serializes fine. Keys are claim ids (strings).
 - Exposure: source ids come from plan files, so no hold-out id can come from them. Run ids are derived. fact_id is agent-authored free text. record_violations only checks it is present and unique. It is now echoed into the report body, and failures never carried it before.
 - Failures pass through san(); claim_matches does not (p3b_s5_verify.py:1087-1089 versus :1120). The QUARANTINE scan of outputs (:1039) would flag a hold-out id in fact_id, but the report would still contain it unsanitized.
 - Fix: build claim_matches with str(fid) passed through san(), or restrict fact_id to a regex such as ^F\d+$ in record_violations.

6. Re-expressed tests.
 - T17: a fact whose quote is not on a witnessed page now fails with UNANCHORED, in the full pipeline. That is meaningful. The old T17 (repointed ref to a nonexistent fact) cannot occur any more.
 - Now unprotected: no test for a fact at another source (s != cl.source) being excluded, or for the claim-source guard in a full-pipeline run. Unit tests cover kind, fields, anchored and whole, but not source mismatch. Add one unit test where the fact's record is S2 and the claim is S1, expecting NO-FACT-OF-KIND with candidates=0.
 - T114: this is structural and weak. records_by_run holds reading runs only, so the assertion cannot fail unless that wiring changes. It does still guard the wiring and the claim_matches shape. Acceptable.

7. Not done in this commit (v2.9 pending list)
 - Contract text amendments for R7:69 (W6 wording), R7:130, R7:247 (K-key) and R7:492. No file under CR other than code and tests was changed (stat shows 10 files, all scripts or tests).
 - T17/T114 re-expression is recorded only in the test docstrings.
 - Document RUN-NOT-READING as unreachable, or make it live (see 2).
 - Document the inherited states[sid] last-run-wins quirk for the whole-file test.
 - Document the claim_matches report key and the "known weak spot" bullet. Leftover claim-evidence mentions in prompt docs.
 - R6 claim-evidence path still exists, so the v2.9 text should say it is R6-only.

8. Test run: test_p3b_s5_r7_evidence, test_p3b_s5_r7_witness and test_p3b_s5_r7_assemble ran 114 tests in 106 s, OK, 0 failures and 0 errors. The ResourceWarning is benign.
