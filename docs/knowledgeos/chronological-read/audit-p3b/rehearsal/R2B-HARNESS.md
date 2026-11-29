# R2b rehearsal harness — isolated environment, resolver seam, runners, v2.9 pre-check, dry run

| | |
|---|---|
| **Kind** | ⚠ authority: generated (builder R2b). Engineering artifact under G-LOG-0110 (package v4.1 §5: seam, three-part parity, isolation; §3a; P-22/P-23/P-24). **It authorizes nothing**: the frozen rehearsal brief, its run count and pass criterion, and any dispatch are G2 decisions. This file is input to the brief-to-be (§5 below is the parity statement (iii)) |
| **Tools** | `make_env.py`, `harness_runtime.py`, `run_assemble.py`, `run_verify.py`, `precheck_v29.py`, `parity_probe.py`, `dry_run.py` (this directory) |
| **Tests** | `scripts/tests/test_p3b_s5_r7_rehearsal_harness.py` (environment, seam parity (i)/(ii), pre-check, end to end), `scripts/tests/test_p3b_s5_r7_view_quarantine.py` (item 4) |
| **Data** | SYNTHETIC only: the R2a batch OB9100 (`rehearsal_batch.py`). No corpus byte, 02-FILES row, real hold-out set, real label or real S-id is read, copied or printed |

## 1. Isolated environment (`make_env.py <target> --commit <sha>`)

Refused (exit 2, nothing written) when the target is inside the production checkout, inside the engineering worktree that holds the tool, or already exists. Writes only inside `<target>`:

```
<target>/ENV.json                          commits, layout, tool sha256 (branch, at --commit), seam lines
<target>/repo/                             NEW git repository (own top level → every S5 script resolves CR here)
  docs/knowledgeos/chronological-read/     = CR
    scripts/, prompts/                     commit 1 "tools": git-archive byte copies at --commit (trees = the branch's)
    scripts/p3b_read_source_rehearsal.py   the HARNESS READER (the seam, §2)
    _batch_manifest_p3b_r2.jsonl           header: contract rev 7 / ADDENDUM_SHA256 (v2.9) / r7_reader_abs = harness
                                           reader / r7_activation_commit = commit 1 / r7_archive = <target>/archive
    _batch_input_r2/s5/OB9100/*.json, OB9100.R7-PLAN.json, audit-p3b/20260928_BINARY-DECISIONS.json
    P3B-STATE.json                         synthetic: OB9100 PREPARED at OB9100-R7, revision 7, attempt 1, chained
  rehearsal-harness/                       RESOLVER.json (rows + sealed ids), store/S90xx.bin, FILES-META.json,
                                           HUBS.json, HOLDOUT-SETS.json (synthetic)
<target>/archive/                          the environment's witness archive root (outside repo/)
<target>/scratch/                          emitted prompts, synthetic sessions, verify report
```

SLICE-VIEWs are not written by the builder: the real `prepare` writes them (EG-2).

## 2. The resolver seam (declared lines)

The harness reader is `scripts/p3b_read_source.py` with exactly the two resolver-acquisition lines (in `main()` and `main_paged()`; lines 130 and 222 at e85e48c8f) replaced:

```
-    resolver = dio.discovery_resolver()
+    resolver = dio.SealedContentResolver(*json.load(open(os.path.join(dio.s3.REPO_ROOT, "rehearsal-harness", "RESOLVER.json"), encoding="utf-8")))  # R2b REHEARSAL SEAM (G-LOG-0110): synthetic store
```

i.e. the production class `SealedContentResolver` (→ `ContentResolver.read_many`: PRESERVED-AUDIT-COPY read + sha256 check) over the synthetic identity rows and sealed ids, instead of the pinned manifest + seal acquisition. Every other byte is identical. The runners patch the same acquisition into the common module (`c.dio.discovery_resolver`), plus `files_meta`, `hubs`, `holdout_sets`, `assert_sealed`, `verify_frozen` and the report-header stand-in hashes (`harness_runtime.py` docstring) — in the runner process only, never in production code.

## 3. Parity (package v4.1 §5)

| Part | Evidence | Test |
|---|---|---|
| (i) byte diff | harness reader vs the environment's branch reader (= `git show <commit>:…/p3b_read_source.py`): same line count; differing lines = exactly the declared lines; each original line is the acquisition, each new line the declared replacement; precheck_v29 re-checks it | SeamParity.test_i_… ; PrecheckV29.test_a_changed_harness_reader_fails_the_seam |
| (ii) both code paths | `parity_probe.py`: the 39 ideal reads + 3 refusals (decided binary → BINARY-CONTENT; a hold-out id not in the plan → PLAN; page past the end → usage) through A = branch reader with the production class, B = harness reader, C = branch reader with the R2a dict resolver: stdout (header + page bytes + ACK trailer; invocation id normalized), stderr, exit code and the appended READ-LOG line (minus utc / invocation_id / stdout kind) identical for A, B, C; A equals the R2a fixture's reader output byte for byte | SeamParity.test_ii_… |
| (iii) statement | §5 below; plus the testable part: in the environment the witness classifies every harness-reader call as a canonical `read` record (39, all `verified`, invocation ids = the harness reader's READ-LOG ids) | EndToEnd.test_witness_classifies_… |

## 4. Engineering fix (R2a finding, item 4)

`p3b_s5_verify.verify`, slice-directory QUARANTINE scan: for contract revision 7, `<label>.view.txt` is scanned with the label context of `<label>.json` (allowed §4 mentions honoured as in S3 and W8). Hold-out label names stay strict; a non-allowed hold-out id, an allowed id in another label's slice, or any other file in the directory still fail. G-01 is unchanged: an allowed hold-out S-id cited in an assembly record still fails `G-01 S-ids not in 02-FILES` (files_meta drops hold-out files) — a human decision, documented by `G01Unchanged`.

## 5. What is NOT validated (statement for the rehearsal brief)

1. **The prompt's reader path as followed by an agent.** The emitted prompts name the harness reader (tested), but no model executes them: the dry run substitutes the exact command of the prompt grammar. Agent adherence (literal form, one page per call, every page, no other Bash) is what the rehearsal itself measures.
2. **The witness's canonical-reader classification of the production path.** Validated only for the harness path inside the environment. `U.canonical_reader(reader_abs)` is one regex with the manifest's literal path; the production reader path is a different literal and is not exercised here.
3. **The production resolver acquisition.** `dio.discovery_resolver()` — the pinned identity manifest (G-LOG-0013), the seal file and its hold-out list hash (G-LOG-0016), the UNSEALED branch — is replaced on both seam paths. Parity covers the resolver class, PRESERVED-AUDIT-COPY blobs and the page / binary / trailer / log logic; GIT-OBJECT blobs (`git cat-file --batch`) are not exercised. The seal refusal of `SealedContentResolver` is unreachable for an R7 run (the plan check refuses a non-planned id first).
4. **`prepare`'s dispatch-root probe** loads the branch reader copy (`READER_PATH`), not the reader the prompts name; precheck_v29 adds the same probe on the harness reader (both resolve the environment's CR, batch activated).
5. **Common-module loaders and frozen-input checks**: the real `files_meta` / `hubs` / `holdout_sets` / `assert_sealed` and the hub-list, seal and S5-plan hash checks are patched (the plan v2.3.2 file is not in the environment; its report-header hash is the frozen constant).
6. **Transcripts** are synthetic (`r7_harness_fixture` shapes), not Claude Code transcripts: each input is displayed in one Read (no ≤25 / ≤300-line paging), timestamps are the fixture base (READ-LOG `utc` is real time; no cross-check between the two is claimed), no persisted outputs, no denials.
7. **R7-PROVENANCE.jsonl** is harness-written from the witness's derived stages (`run_assemble.py provenance`): no production writer exists in the branch.
8. **Not run**: model behaviour, cost and budget, `coverage`, EG-6 retire / new-attempt, and the state transitions after PREPARED (the dry run leaves P3B-STATE at PREPARED).
9. **G-01** still fails an allowed hold-out mention in assembly records (§4; a human decision).

## 6. End-to-end dry run (no agents)

`make_env` → `dry_run.py <env>`: precheck_v29 PASS → prepare (`--model-id claude-opus-5-5`; 5 views, 5 reading I(run), 6 prompts) → 5 reading agents (39 harness-reader calls, executed) → UNITS-VALIDATED, archive, freeze-units → synthesis agent → assemble (ASSEMBLED) / `--check` (FINAL-VALIDATED) → archive → freeze-final → provenance → verify: **BATCH-PASS**, U = W = E = R = T, 0 failures, and all 81 `evaluated` counters equal the R2a ideal run (`EndToEnd.test_counters_equal_the_r2a_ideal`). Nothing outside the target directory changes (worktree status asserted).
