VERDICT: PASS-WITH-MINOR-FIX. Both commits do what the spec rows say and the W5 deviation closes the register-permutation hole. I found no false PASS and no false FAIL on the paths I traced. Two items are test and documentation gaps to close before the counted canary.

(Paths below are relative to chronological-read/scripts/.)

1. H1(a) 117d9fa40 (p3b_s5_r7_evidence.py:135-138): PASS.
   - Only the ack-token equality in record_violations was removed, along with the unused hashlib import.
   - WHOLE-FILE without complete witnessed coverage is still an R7-E failure (evidence.py:135 is the same unchanged if).
   - The ACK = f(page_sha) check on the reader trailer (W3) is untouched. Witness `_reader_event` still reads t.group(4) and sets `verified` (witness.py:393-394).
   - Nothing else in the R7 path reads ack_tokens (grep of non-test p3b_s5_r7_*.py found no use).
   - Tests: test_p3b_s5_r7_evidence.py "AckTokensDerivedNotAttested" has 3 tests (absent field, wrong tokens, incomplete coverage still fails). The two ack tests would have failed before the change.

2. H1(b) S3-LINT removal: PASS.
   - universe.py:55-56 drops S3-LINT.json from FINAL_WRITES. permitted_writes (universe.py:696-699) uses FINAL_WRITES for SINGLE and SYNTHESIS.
   - The prompt write list (orchestrate.py:256) is rendered from permitted_writes, so S3-LINT is gone from the prompt too.
   - A residual write is W8, because the witness checks writes against permitted_writes (witness.py:258). The new test test_H1b_s3_lint_write_is_w8 covers this.
   - The verifier lint binding (verify.py:205-207) is removed. S3 itself still runs at verify.py:176 (`C.s3_violations` over the assembled final_records).
   - No S3-LINT readers remain in non-test r7 code. The only remaining hit in scripts/ is a comment (universe.py:55), plus a test in test_p3b_s5_r6_verify.py. R6 is untouched, as the commit states.

3. W5 assembly binding (witness.py:441-451): CORRECT, with the minor items noted below.
   - Path: `f"{U.LEDGER}/{batch}-R7/{name}"` equals the tool's printed path, `_rel(root, ctx["adir"]/name)` (orchestrate.py:106, 724). Both are relative to the CR root.
   - Both markers: pa is the printed hashes at the LAST ASSEMBLED marker (witness.py:445-446). pf is the same at the LAST FINAL-VALIDATED marker. The check is pa==pf==live hash.
   - Verify time: verify.py:130 calls W.witness(..., root, ...) with the live root on every verification. _fsha(os.path.join(root, rel)) therefore reads the live file.
   - Missing cases:
     - If the file is missing, _fsha returns None, which fails unless pa is also None, and pa None fails first.
     - If the file is not printed, pa.get() is None, which fails.
     - No false PASS found.
   - Re-issue flow: the tool prints identically for ASSEMBLED, an idempotent re-run and `--check` (orchestrate.py:734-735). Hashes come from the re-derivation, `U.sha(data[k])` at line 724. Re-issued markers therefore print identical hashes and there is no false FAIL. The semantics are the same as freeze_final's H-2 (orchestrate.py:751-762).
   - EMPTY-only batches: the assembly still writes all three files, possibly empty. The sha of empty bytes is still printed and matches the regex PRINTED (`^[0-9a-f]{64}  \S+$`). The execution fixture covers empty files.
   - Cause class: no code maps failure strings to a class. Only prose does (addendum:186 "unrecognized → D"), and class is passed as a CLI argument in p3b_s5_state.py. The new string `R7-W W5 batch: ... ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED markers` shares the existing prefix `R7-W W5 batch:` with the two earlier W5 batch strings.
   - Finding M1 (MINOR, documentation): decision-doc row G7 requires pre-registering a class for every new or changed failure string in the v2.9 text. This string is not yet listed there. If the mapping is per-string, the default D would stop the canary. Fix: add the string, plausibly class S (tamper) or D, to the v2.9 mapping.

4. Was any lint-protected property lost? NO material loss found.
   - The old lint bound the assembled records to a hash the agent attested, `records_sha256` over [o]+reg+gap.
   - Faithfulness of the assembly to the run files is tool-derived. The ASSEMBLED marker prints hashes of the re-derived data. At FINAL-VALIDATED, `--check` re-derives from the run files and refuses on any difference (orchestrate.py:709-712, R9). The live assembly must equal both printed hashes. A post-assembly tamper of the assembly files, or a run-file edit between the two markers, therefore fails.
   - Counterexample attempts:
     - (a) Permute the register after assembly: caught by W5, and by T_05.
     - (b) Edit a run file after FINAL-VALIDATED: the assembly still equals the printed hashes, so there is no W5 failure. The verifier judges the assembled batch, so this has no effect on the verdict. E still reads the live per-run file-reading-records, which is outside this change and pre-existing.
     - (c) The ORCH regex (witness.py:42) accepts any command after `: S5-ORCH ASSEMBLED batch=B;`, so the printed hashes are only as honest as the orchestrator command. This is the same trust as the units-validated hashes and freeze_final. It is not a regression, but the old lint was agent-attested rather than orchestrator-attested. Note this in the v2.9 text. I did not verify whether the W8 Bash allowlist restricts the orchestrator's marker command.
   - Finding M2 (MINOR, no verify-time re-derivation): the verifier does not re-derive the assembly from run files at verify time. It relies on the marker output, so tamper of the run files after FINAL-VALIDATED is invisible to W5 (only freeze_final plus committed digests guard it). Optional fix: also compare the run-file input hashes printed at ASSEMBLED to the live files, as is already done for UNIT files.

5. Tests:
   - T_05 now asserts the W5 string (`register.jsonl` and "printed"), so it is a meaningful RED/GREEN. The positive control test_T_05_unmodified_assembly_passes_the_binding is useful.
   - The fixture change in r7_execution_fixture.py (markers print real `<sha>  <rel>` lines, empty assembly files created if absent) mirrors the real tool. It could hide a case where a test later mutates the assembly after build, but that is exactly the intended failing case, and T_05 mutates after build.
   - r7_full_fixture drops S3-LINT. That is consistent with the W8 test.
   - Finding M3 (MINOR, coverage): the only negative test is a post-assembly permutation. Missing:
     - pa != pf (the ASSEMBLED and FINAL hashes differ);
     - a file missing at verify time;
     - a hash not printed at one marker;
     - a re-issued marker. The re-issue claim above rests on my code reading, not on a test.
   Fix: add 3 small witness tests via hooks on the "main" items.

6. Suites: PYTHONPATH=.:.. python3 -B -m unittest test_p3b_s5_r7_evidence test_p3b_s5_r7_witness test_p3b_s5_r7_assemble ran 102 tests, OK, in 105 s. Same worktree, no failures or skips reported.
   I did not run the full 1,433/1,435 suite. I did not independently re-run the RED state.

Additional note, pre-existing and not in scope: the old lint line `FR` wording "pre-submit lint report missing" no longer appears anywhere. The only SR/addendum text still mentioning lint is in prose (P3B-GOVERNANCE-LOG.md:1366), which is historical.
