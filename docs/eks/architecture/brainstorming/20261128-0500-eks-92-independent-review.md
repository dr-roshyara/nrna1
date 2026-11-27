# EKS-92 independent review (the EKS-91 review follow-up)

| Field | Value |
|---|---|
| **Kind** | Review report, requested by the EKS-92 commission §9. Advisory; **decides nothing** |
| **Reviewer** | a fresh-context subagent (general-purpose), read-only. All CLI runs used /tmp observation files; the repository was not modified. **Same model family as the author; not a human; not independent verification** |
| **Reviewed at** | RED `bdce5ab81`, GREEN `028675d73`, records `ea184ba6a`. Suite **264 passed**; control 171 (matches) |
| **Author's check** | **KF-1 and KF-2 were reproduced by the author** with `python3` directly (scratch files); see §3 |

## 1. Verdict

**ACCEPT WITH CHANGES** (reviewer, advisory). **One MAJOR finding in EKS-92's scope (KF-1)**, plus one MAJOR outside it (KF-4).
- **Holds:**
  - JF-1 (a): content surrogates become a recorded `SOURCE_UNAVAILABLE` refusal (all four variants, real CLI);
  - JF-1 (c): a non-encodable stdout gives exit 2 with nothing recorded;
  - JF-2, JF-4, JF-6, JF-7, JF-8;
  - RED was genuine;
  - the two updated EKS-83 tests were strengthened;
  - domain and application are unchanged.
- **The meanings of `prepared` and `contained` are truthful.**
- **The delivery boundary's exit classification is not.**

**Per the commission §9: stopped and reported.** The findings are recorded as **EKS-93** (planned, **not authorised**).

## 2. Delivery-semantics assessment (the commission's explicit question)

| Case | Result |
|---|---|
| (a) partial write before an error | recorded `output_failed`: truthful. The guide does not say part of the output may already have reached the consumer |
| (b) process killed between "prepared" and the write | a lone `prepared` line, which looks the same as success. The guide's "output written … proven by the absence of `output_failed`" **over-claims** (KF-3) |
| (c) `output_failed` not writable | handled (exit 2, stderr says so), but stderr then also says "the observation records event 'output_failed'" (KF-6) |
| (d) a refusal whose output fails | recorded `output_failed` with outcome `refusal`; untested (mutant N2 survives) |
| (e) `BrokenPipeError` | a large output into `head -c 10` gives exit 2 `[prepared, output_failed]`; a small output gives exit 0 `prepared` (truthful: stdout proves nothing downstream). A reader that has **already exited** gives **exit 120** (KF-1) |
| (f) the exit-time flush | the explicit `flush()` suffices on success. **On failure, the buffered data remains, the interpreter's shutdown flush fails again, and Python exits 120** (KF-1) |

## 3. Findings

| ID | Severity | Label | Location | Finding | Minimal fix |
|---|---|---|---|---|---|
| **KF-1** | **MAJOR** | [VERIFIED, reproduced] | `briefing_cli.py` (output write branch) | **An output write failure exits 120, not the documented 2, when the output is small enough to be buffered.** The write "succeeds" into the buffer, `flush()` raises and is caught (correctly recording `output_failed`), but the data stays buffered. At shutdown, Python's own flush fails again: "Exception ignored …", exit **120**.<br>**Author's reproduction** (`python3` directly):<br>• a small refusal to `/dev/full` gives **exit 120**, "Exception ignored" printed, log `[('prepared','refusal'), ('output_failed','refusal')]`;<br>• the **large** pilot briefing to `/dev/full` gives exit 2, log `[prepared, output_failed]`. This is the case recorded as EKS-92's evidence: **true but incomplete**.<br>The log is truthful in both cases; the exit code contradicts the guide, the docstring and the story. The `_FailingStdout` test stub does not buffer, so it cannot catch this | after recording `output_failed`, discard the buffered output, e.g. point fd 1 at `os.devnull` (Python's documented SIGPIPE recipe), guarded. Add a **subprocess** test against `/dev/full` with a small output. Correct the story's evidence |
| **KF-2** | MINOR | [VERIFIED, reproduced] | `briefing_cli.py` (before recording) | **Closed stdout** (`>&-`): `sys.stdout` is `None`, so `.write` raises `AttributeError` (uncaught): a traceback, **exit 1 (the refusal code)**, and the log holds `prepared` with **no** `output_failed`. Author's reproduction: exit 1, `AttributeError: 'NoneType' object has no attribute 'write'`, log `['prepared']` | treat `sys.stdout is None` as a boundary error (exit 2) **before** recording |
| **KF-3** | MINOR | [VERIFIED] | guide 02 (delivery-contract table; design decisions) | "output written: proven by the absence of `output_failed`" over-claims: absence is also produced by a kill (b), by KF-2 and by (c). "Can be written to this stdout" over-claims: only encodability is checked. "Never a silent false success" is contradicted by KF-2 | absence is "consistent with, not proof of" a successful write; list the cases |
| **KF-4** | **MAJOR** (pre-existing since EKS-91 HF-1; its conflicts half falls within JF-3) | [VERIFIED] | `briefing_output.py` `render_markdown` | **A decision item with any non-string key** (e.g. `1: extra`) is described as `{"type": "mapping", "entries": …}`. **Markdown** then renders `### None (None)` and `Source: None:None`, and **drops the critical extract clause**, with exit 0. A conflict entry with a non-string key loses its id and text. JSON keeps everything. This is silent reinterpretation in the human view | render described mappings as their entries, or refuse Markdown for them. Reviewer's advice: a backlog item rather than extending EKS-92 |
| KF-5 | MINOR | [VERIFIED] | `00_index.md`; guide 02 | stale lines:<br>• the index says exit-2 calls "are not recorded", but an output-failure exit 2 is recorded;<br>• `package_sources` "relative as passed" is out of date (now resolved against the working directory);<br>• one passage lists only `outside-repository:`, not `masked-relative:` | align |
| KF-6 | NIT | [VERIFIED] | stderr when `output_failed` is unwritable | two contradictory messages | print the success message only when the record was written |
| KF-7 | MINOR | [VERIFIED] | tests | surviving probes:<br>• N1: explicit `flush()` removed;<br>• N2: `output_failed` outcome always "briefing";<br>• N3: the set branch of the surrogate check;<br>• N4: `ValueError` catch on write;<br>• N6: conflict `text` dropped in Markdown | add tests |
| KF-8 | NIT | [VERIFIED] | encodability check | with `PYTHONIOENCODING=ascii:replace`, exit 2 "cannot be represented", although that stdout would accept the output (strict encode). Fails closed; the message is inaccurate | respect `sys.stdout.errors`, or reword |
| — | NIT | [VERIFIED] | RED `bdce5ab81` | the schema-key case failed with rc 0 (an unused key), not with the `UnicodeEncodeError` the commit message says. The defect route (refusal candidates) is real but not exercised by that test | note it |

## 4. Mutation evidence

**Recorded mutants re-run** (control 171): X1 (3), X4 (1), X5 (1), X7 (1), X9 (3). **All match.**

**Reviewer probes:**

| Probe | Result |
|---|---|
| N1: `flush()` removed | **survived** |
| N2: outcome always "briefing" | **survived** |
| N3: set branch removed from the surrogate check | **survived** |
| N4: `ValueError` removed from the write catch | **survived** |
| N5: `UnicodeEncodeError` catch removed | killed |
| N6: conflict text dropped in Markdown | **survived** |
| N7: `os.path.join(getcwd, raw)` → `abspath(raw)` | survived, but equivalent |

## 5. Checked and sound (reviewer)

- **Deep nesting** (depths 300 to 5000): every case gives rc 0 or rc 2 "too deeply nested"; never exit 3.
- **Other surrogate routes** (argv paths, `--task`, the `.md` non-YAML part, error messages): closed.
- **`except Exception`** is limited to preparation, recording and the best-effort `output_failed` write; `KeyboardInterrupt` and `SystemExit` are not caught.
- **Scope:** only the 3 adapters, the test file, the guides and the records were changed. `package.json` unchanged; no exclusions touched.
- **The v2 schema bump** is justified and documented.
- **Symlinked working directory:** both sides are realpath'd [INFERRED].

## 6. Not verified

- non-Linux platforms;
- git output in a non-UTF-8 locale;
- a real kill timed between the two writes (inferred from the code).

## 7. Author's recommendation (advisory; per §9 no corrective work was started)

**EKS-92 stands as delivered** for JF-1 (a)/(c), JF-2, JF-3 (scalars), JF-4, JF-6, JF-7 and JF-8. **The log is truthful in every reproduced case.**

**Two gaps:**
- **KF-1 (MAJOR):** small-output delivery failures exit 120, so the exit code a caller sees is not the contract;
- **KF-2:** a closed stdout gives a traceback with the refusal code.

**Both are small fixes at the same boundary.**

**KF-4** is a real MAJOR in the Markdown view (a critical extract dropped silently), dating from EKS-91. It belongs in the same follow-up.

**All findings are recorded as EKS-93** (planned, **not authorised**).

**Recommended before EKS-85**, because agents will consume the exit codes and, possibly, the Markdown.
