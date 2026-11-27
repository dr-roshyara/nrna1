# 02 — The `briefing` command and its observation record (EKS-83, S3.2; corrected by EKS-91)

## Purpose

EKS-82 to EKS-90 built and hardened the briefing **core**: a library function nothing could call. EKS-83 makes it **callable** and **observable**:

- **`npm run eks:briefing`:** a developer or an agent asks for the governing knowledge of a scope, and gets a briefing or a refusal.
- **An observation record per invocation:** attributable evidence that a briefing was requested, at which commit, from which package files, and what came back. The later evaluation (EKS-87) needs this evidence.

**Claim boundary (do not weaken):**
- The observation proves that a briefing was **generated**, never that it was **used**.
- No agent reading, understanding or applying anything is observed here. Every record says `"agent_use": "not observed"`.
- Agent use belongs to EKS-85 (integration) and EKS-87 (evaluation).
- The review's request to record "which sources the agent opened" was **deliberately not built**: nothing here can observe it, and a self-report command would record a claim, not a fact.

## Where it fits

```
scripts/knowledgeos/governance/engineering_path/
  adapters/briefing_cli.py      the command: arguments -> ScopeRequest -> prepare_briefing -> output + observation
  adapters/briefing_output.py   strict JSON (describes NaN/inf, dates, bytes) and the Markdown presentation
  adapters/cli.py               registers the `briefing` subcommand next to classify / rules / principles
  tests/test_cli_briefing.py    41 command and observation tests (24 from EKS-83, 17 from EKS-91; synthetic schema and packages only)
```

- **Adapters only.** The domain and application layers are unchanged.
- **No resolution logic in the CLI.** It only converts arguments into a `ScopeRequest`, calls `prepare_briefing`, and presents and records the result (guide 01).
- **Product-independent.** EKS names no schema, package or log location; the product's npm script supplies them.

## Design decisions

| Decision | Source |
|---|---|
| Exit codes follow the engineering-path convention: **0** briefing · **1** refusal · **2** usage or boundary error · **3** unexpected internal error (a bug). Exit 3 prints `internal error` and the full traceback on stderr; it is never presented as a refusal, and nothing is swallowed | `adapters/cli.py` convention; EKS-91 (HF-2, HF-9) |
| Repeatable arguments always build **lists** (`--context`, `--path`, `--ref`), so no bare string is ever iterated letter by letter. Mappings cannot reach the echo through the CLI (EF-5) | review §6 (c); EF-5 |
| **Absolute** paths inside the repository become repository-relative, because agents pass absolute paths (EKS-75). **Relative** paths are passed unchanged; the domain refuses unnormalised forms itself (RV-11). An absolute path outside the repository is refused (`INVALID_PATH`) | EKS-75; RV-11 |
| **Strict JSON** for the whole output, passing `json.dumps(..., allow_nan=False)`:<br>• NaN and ±inf: `{"type": "float", "value": …}`;<br>• dates: `{"type": "date"}`; datetimes: `{"type": "datetime"}`;<br>• bytes: `{"type": "bytes", "length": n}`;<br>• **YAML sets:** `{"type": "set", "items": [...sorted]}`;<br>• **mappings with any non-string key:** `{"type": "mapping", "entries": [{"key", "key_type", "value"}]}` in source order, so `1` and `"1"` never overwrite each other.<br>String-keyed mappings keep their plain shape. **Nothing is dropped** (*EKS-91, HF-1*) | GF-3; NF-9; HF-1 |
| **An invalid YAML value** (e.g. the date `2026-13-45`) in a package or the schema is a **source failure**: a recorded `SOURCE_UNAVAILABLE` refusal (exit 1), never a traceback | EKS-91, HF-2 |
| **Arguments that are not valid UTF-8 text** are a usage error (exit 2), with no traceback and no log file. The log line is fully encoded before the file is opened | EKS-91, HF-3 |
| The observation is written **before** any output. If it cannot be written: exit 2 and **no briefing printed**. There is never an unrecorded success | the commission: no misleading or partial records |
| Usage and boundary errors (missing `--schema`, pathological nesting) write **no** observation | as above; EF-8 |
| **Data minimisation in the log:**<br>• the task text only as **SHA-256 and length**;<br>• recorded `paths` and `package_sources` are **repository-relative**;<br>• absolute paths outside the repository are recorded as `outside-repository:<sha256 prefix>`, never raw (home directories carry account names).<br>The stdout envelope still echoes what the caller passed | EKS-83 stop condition; EKS-91, HF-5 |
| **No default package.** The npm script does not hard-wire the Membership pilot: it is a non-authoritative fixture (D-S3-3), and the real package location (Q1) is open | D-S3-3; Q1 |
| Markdown is a bounded presentation of the same JSON envelope; it adds nothing | the commission |

## How it works

```
args ──► ScopeRequest(task, contexts[], paths[], refs[])      (adapters/briefing_cli.py)
     ──► prepare_briefing(request, schema loader, package loader)   (application; unchanged)
     ──► Briefing | Refusal
     ──► envelope {briefing_id, head_commit, generated_at, outcome, package_sources, agent_use, result}
     ──► observation line appended  ──(fails?)──► exit 2, nothing printed
     ──► stdout: strict JSON or Markdown;  exit 0 (briefing) / 1 (refusal)
```

**The output envelope (JSON):**

```json
{
  "briefing_id": "fd1af1dae8b9…",
  "head_commit": "c96e117d0e10…",
  "generated_at": "2026-11-28T12:00:00Z",
  "outcome": "briefing",
  "package_sources": ["docs/…/package.md"],
  "agent_use": "not observed",
  "result": { "…": "the Briefing.to_dict() or Refusal.to_dict() of guide 01, strict-JSON encoded" }
}
```

**The observation line** (`eks.briefing.observation/v1`, one JSON object per line, keys sorted):

| Field | Meaning |
|---|---|
| `schema` | `eks.briefing.observation/v1` |
| `briefing_id` | the same ID as in the output; quote it in the plan |
| `observed_at` | UTC timestamp |
| `head_commit` | `git rev-parse HEAD` of `--repo-root`, or `unknown` |
| `request` | `task_text_sha256`, `task_text_length`, `contexts`, `paths` (repository-relative, or masked if outside the repository), `refs` |
| `package_sources` | the package files: relative as passed, absolute ones inside the repository made relative, outside ones masked |
| `outcome`, `reason` | `briefing` with reason `null`, or `refusal` with the refusal reason |
| `context` | the resolved context, or `null` |
| `package` | `package`, `knowledge_id`, `reviewed_at_commit` (briefing only) |
| `delivered` | the IDs of `critical` and `by_reference` items delivered (briefing only) |
| `candidates` | the refusal candidates with scope (refusal only) |
| `agent_use` | always `"not observed"` |

## How to use it

```bash
# a briefing for a Membership file and decision D-160, using the non-authoritative pilot as package
npm run eks:briefing -- \
  --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md \
  --path app/Contexts/Membership/Domain/Organisational/Member.php \
  --ref D-160 --task "short task description"

# human-readable
npm run eks:briefing -- --package <file> --context membership --format markdown

# what a refusal looks like (exit 1)
npm run eks:briefing -- --path app/Models/Member.php --format markdown
```

**Reading the result:**
- **Exit 1** is a refusal. It is the briefing saying "I cannot tell which context you mean, or I lack the knowledge". Read the candidates, choose, and ask again. Never proceed on a guessed scope.
- **The pilot is a test fixture, not the product's package.** Any briefing built from it is non-authoritative; its `status` says so.

**Extending (later slices, not now):**
- **EKS-84:** adds the risk tier and the required process to the envelope.
- **EKS-85:** instructs agents to call this command during planning and quote the `briefing_id` (separately authorised).
- **EKS-86:** adds LCOM4 measurements (pending the canonical-implementation decision).

## Testing

```bash
cd scripts/knowledgeos/governance/engineering_path && python3 -m pytest -q
# 244 passed: 41 command tests (test_cli_briefing.py) + 101 briefing tests + the rest of the package
```

- **Test-first:**
  - RED `c96e117d0`: 24 strict-`xfail` command tests, plus the GF-1 and GF-2 regression tests in `test_briefing.py`;
  - GREEN: the marker was removed.
- **EKS-91 (review follow-up):**
  - RED `ac448b60f`: 14 strict-`xfail` defect tests, plus 3 regression tests;
  - GREEN: the marker removed. One RED expectation was corrected before GREEN: `true` was dropped as a third key, because PyYAML itself merges `1` and `true` (see Pitfalls).
- **Recorded mutation run (EKS-91).** The control passes 151 tests, and all 11 required faults are caught:
  - set contents discarded;
  - colliding keys overwritten;
  - invalid package and invalid schema timestamps uncaught;
  - non-UTF-8 arguments not rejected;
  - observation paths omitted, and observation refs omitted;
  - an outside path recorded raw;
  - the RecursionError catch broadened;
  - an unexpected error reported as a refusal;
  - the guide claim not corrected.

  The exact changes are in the EKS-91 story.
- **The command tests use a synthetic schema and package written to a temporary directory,** following the classify-test convention: no product data. The ID, commit and clock are replaced through module seams (`_new_id`, `_head_commit`, `_now`), so the output is deterministic under test.
- **Recorded mutation run (EKS-83).** The control passes 134 tests, and all 11 targeted mutants are caught:
  - the observation not written;
  - output printed before the observation;
  - agent use claimed;
  - task text stored raw;
  - a refusal exiting 0;
  - relative paths normalised;
  - the deep-nesting guard removed;
  - NaN passed through;
  - dates as plain text;
  - date and datetime checked in the wrong order;
  - the Markdown without notices.

  The exact changes are in the EKS-83 story.

## Pitfalls

- **Do not add a default package or schema in EKS code.** The product supplies them; the architecture guard `test_eks_production_code_names_no_product` enforces product independence.
- **Do not print before the observation is written.** The ordering is what guarantees "no unrecorded success" (mutant C2).
- **Do not treat a record as evidence of use.** `delivered` lists what the briefing contained, not what anyone read.
- **YAML itself merges some keys before EKS sees them.** In Python `True == 1` and `1.0 == 1`, so a package mapping with both `1:` and `true:` keys loses one entry inside `yaml.safe_load`; no adapter can recover it (residual R-91a). Package authors must not rely on such keys.
- **Do not catch `Exception` anywhere else.** The single top-level catch exists only to give unexpected failures their own exit code (3) with the traceback. It is not a place to hide errors.
- **Do not normalise relative paths in the CLI.** `./x` must reach the domain and be refused (mutant C6).

## Administrator instructions

**1. Installation.** None: Python 3 with PyYAML, already required by the engineering-path tooling. The command is registered in `package.json`:

```json
"eks:briefing": "python3 scripts/knowledgeos/governance/engineering_path/eks_path.py briefing --schema docs/knowledge/schema/bounded-contexts.yaml --observations engineering/verification/observations/briefing.jsonl"
```

**2. The observation log** is `engineering/verification/observations/briefing.jsonl`, next to the existing observation files (`lcom4.jsonl`, `test-presence.jsonl`, …).
- **Append-only.** The file and its directory are created on first use.
- **Contents:** the task text only as a hash and length; recorded paths are repository-relative, and paths outside the repository are masked (EKS-91). Decision references and context keys are recorded as given, and the log holds no raw local filesystem locations.
- **Version control:** the file is evidence for EKS-87. Commit it like the other observation files, or decide explicitly to exclude it (a Principal decision; it is not excluded today).
- **Never edit or reorder lines.** For a fresh log, archive the file under a dated name.

**3. Change or disable.**
- **Another log location:** change `--observations` in the npm script.
- **Another context schema:** change `--schema`.
- **Disable:** remove the `eks:briefing` script. Nothing else calls the command; no hook exists.
- The command cannot run **without** an observation file (`--observations` is required). That is deliberate.

**4. Failure signals:**

| Exit | Message | Meaning and action |
|---|---|---|
| 2 | `error: the observation record could not be written …` | the log path is not writable; fix the permissions or the path |
| 2 | `error: input is too deeply nested …` | a malformed package or schema file; inspect the file passed with `--package` or `--schema` |
| 2 | `usage error: --… contains bytes that are not valid UTF-8 text` | a caller passed non-UTF-8 bytes; fix the caller |
| 1 | refusal `SOURCE_UNAVAILABLE` (e.g. `invalid YAML value: month must be in 1..12`) | a package or schema file has an invalid value; correct the file. The refusal is recorded |
| 3 | `internal error: the briefing command failed unexpectedly …` plus a traceback | a bug in EKS; report it with the traceback. Nothing was recorded or delivered |

## Traceability

- **Story:** EKS-83 (S3.2). Authorised 2026-11-28 ("Authorise EKS-83, including GF-1 and GF-2"). Risk tier **R2**: `package.json`; the Principal's commission is the EP-01 plan.
- **Commits:** EKS-83 RED `c96e117d0`, GREEN `ac3e858f0`; EKS-91 RED `ac448b60f`, GREEN, see EKS-91.
- **Review:** `docs/eks/architecture/brainstorming/20261128-0300-eks-83-independent-review.md` (HF-1 … HF-10).
- **Basis:**
  - DEC-1 §7, §12;
  - S2 contract v1 §2.2–§2.4;
  - S3.0 §2 (source reading versus extract consumption);
  - reviews RV-1 … RV-11, NF-1 … NF-12, EF-1 … EF-8, GF-1 … GF-3;
  - decisions D-S3-3 (pilot as fixture) and D-S3-5 (no `.claude/CLAUDE.md` change).
