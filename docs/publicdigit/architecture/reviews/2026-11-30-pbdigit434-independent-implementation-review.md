# PBDIGIT-434: independent read-only review

**Verdict: ACCEPT WITH CONDITIONS.** The schema entries, the completeness test, the tests-first order and the scope are sound. One condition: the MC-1 change point in the EKS-100 record overstates how narrow the routing change is (finding 1). That is a correction to an evaluation record, not to code. The other findings are low or notes.

I wrote nothing in the repository. My probes wrote only to the session scratchpad, and the briefing observations went to a scratch file, not to `briefing.jsonl`.

## Findings

### 1. Medium: MC-1 describes the E-4 flip too narrowly, and one sentence in it is false for mixed-path tasks
- **What MC-1 says** (`docs/eks/evaluation/20261128-eks-impact-observation.md` §4a): for a task whose paths lie under one of the four contexts, the outcome moves from `UNRESOLVED_PATH` to `MISSING_PACKAGE`. It also says "Tasks under already-mapped contexts are unaffected."
- **What the briefing code does** (`scripts/knowledgeos/governance/engineering_path/domain/briefing.py:455-470`): it resolves every path first, then refuses with `CONFLICTING_SCOPE` when the paths resolve to more than one context.
- **Real CLI, old schema (from `3ce4f248b`) against the current schema:**

  | Briefing input | Before | After |
  |---|---|---|
  | `--path app/Contexts/Organisation/X.php` | `UNRESOLVED_PATH` | `MISSING_PACKAGE` (as MC-1 states) |
  | Membership path + Organisation path | `UNRESOLVED_PATH` | `CONFLICTING_SCOPE` (E-4 stays "no") |
  | Identity path + Platform path | `UNRESOLVED_PATH` | `CONFLICTING_SCOPE` |
  | `--context organisation` | `UNKNOWN_CONTEXT` | `MISSING_PACKAGE` (not mentioned in MC-1) |

- **Why it matters:** a task under the already-mapped Membership context that also names an Organisation path is affected. Identity+Platform or Platform+Organisation tasks are plausible (the baseline has Identity and Platform tasks).
- Every catalogue-wide refusal also now lists four more candidates and their scopes.
- **Remedy:**
  - Narrow MC-1 to "paths under exactly one of the four contexts, and no other path".
  - Add the mixed-path case (`UNRESOLVED_PATH` → `CONFLICTING_SCOPE`, E-4 unchanged "no") and the `--context` case (`UNKNOWN_CONTEXT` → `MISSING_PACKAGE`).
  - Remove or qualify "Tasks under already-mapped contexts are unaffected".

  This is an additive correction to the record.

The rest of MC-1 is accurate:
- The full SHA `563a79dd3…` is the schema commit, and RED is `3ce4f248b`.
- The rows before it are correct: the ten §5 baseline rows plus S-4 and GB-4; the cohort is 0 of 10 (Status row, §3).
- The cohort-entry statement matches §1 ("enters when a decision-record row authorises…").
- E-4 "no" for `UNRESOLVED_PATH` and "yes" for `MISSING_PACKAGE` match the column's definition.
- It makes no causal claim. The blockquote says so explicitly, and the "Reason" line explains why the map changed, not why any outcome changed.

### 2. Low: Story gate 3 ("Implementation is authorised (a decision row)") is not met as written
- Plan Status: "Not yet a decision-record row; the decision-record maintainer may add one." Authorisation was the user's answer of 2026-11-30.
- MC-1 is consistent with this (the story is not a cohort entry), but the story's own gate text says "decision row".
- **Remedy:** the Principal either adds the row or confirms the plan record is enough, and the story gate is amended to match.

### 3. Low: The committed TODO row is stale
- `git show HEAD:docs/publicdigit/TODO.md:272` still says "OPEN — plan awaiting Principal approval … not authorised".
- An uncommitted working-tree edit updates it to AUTHORISED. I cannot tell from the evidence which session made it.
- **Remedy:** commit the row update at closure, in the closing commit for this story.

### 4. Low: The plan has drifted from its approved text without recording it as deviations
- **D-4** asked for "Election (pending ARB §3.7), with a pointer to the test". The EKS guide was instead made generic by `e9f2f29a3`, with no product names and no test pointer. This is defensible under the EKS-71 boundary and is noted in the checklist, but not as a deviation.
- **D-5** said "rows follow: T-4 … T-13". MC-1 says "every cohort row entered from now on". MC-1 is more accurate, since no T-rows exist.
- **Risks table:** "change point … committed with the schema change". In fact MC-1 is in `fd934b632`, a separate commit 74 s after the schema commit.
- §2 is still headed "PROPOSED until the Principal confirms", and §7 still lists questions that have been answered.
- **Remedy:** a short "Deviations" note in the plan at closure.

### 5. Note: The test has edges outside D-2
- It does not detect two keys mapping the same `code_path`; the later key overwrites the earlier in `$mapped`.
- A non-normal `code_path` such as `./app/Contexts/Alpha` is not normalised. My probe shows the folder is then reported as unmapped, so it fails safe.
- Neither is required by D-2. A possible later hardening only.

### 6. Note: Guide 04, line 60, reads as fact for something that is only a convention
- It says the key "is also the folder name under `docs/knowledge/domains/<key>/`".
- No folder exists for the four new keys. The convention comes from the OWNERS heading "Domain owners (docs/knowledge/domains/<context>/)".
- **Remedy:** say "would be".

### 7. Note: Knowledge Manager gate
- The act is recorded in the plan Status row as act (2), separate from the Principal's two acts, and is cited in the GREEN commit message.
- OWNERS names the Knowledge Manager as `nab.raj.sharma`. The record attributes the approval to "the user's answer", not to that person by name.
- Acceptable, but the attribution is implicit.

### 8. Note: Closing records not yet updated
- The session log and CONTEXT are not updated in these commits. That is expected, since the plan stops at this review before acceptance.

## What I verified holds

1. **Four schema entries** (`563a79dd3`; `docs/knowledge/schema/bounded-contexts.yaml:82-101`):
   - Keys and `code_path`s match proposal §2.1 (l.46-49) exactly.
   - The descriptions are the §2.1 text with only Markdown markup (backticks, bold) dropped and a final period added. Nothing is reworded.
   - No `maturity` was invented, and §2.1's classification column is not carried over (no format change).
   - The diff touches only the header comment and appended lines; no existing entry changed.
   - The YAML parses (the test and knowledge-lint both load it).
   - The header is accurate: it names the test as the home of PENDING and keeps "(+ root app/Domain/Election)".
2. **The completeness test enforces D-2**, and I could find no way for it to pass vacuously:
   - **Probes:**
     - With the RED-era schema and the current folders it reports exactly the four unmapped folders.
     - A schema with no `contexts` reports every folder as unmapped.
     - A wrong root reports every `code_path` as missing.
     - If the glob ever returned nothing, the non-empty PENDING list would fail as "stale … no longer exists".
     - `root()` = `dirname(__DIR__, 2)` = the repository root.
   - **Fixtures and cleanup:**
     - Fixtures are created under `sys_get_temp_dir()/pbdigit434-<random hex>`.
     - `removeTree` refuses any path without that prefix, and the iterator does not follow symlinks; the fixtures contain none.
     - Cleanup cannot delete outside its own directories.
   - **Real tree and DB:**
     - Nothing is written to the real tree.
     - There is no DB access and no Laravel boot. The phpunit bootstrap only sets environment variables.
     - `vendor/bin/phpunit tests/Architecture/BoundedContextMapCompletenessTest.php` gives OK (7 tests, 7 assertions).
3. **Tests first:**
   - `3ce4f248b` (16:00:58) adds only the test plus plan and story text, and precedes the GREEN commit `563a79dd3` (16:02:05).
   - The `app/Contexts` folder set at `3ce4f248b` equals HEAD's.
   - Running the test's own `problems()` against the RED-era schema yields exactly Identity, Organisation, Platform and ReferenceGeography, so the RED commit fails as claimed.
4. **Scope:**
   - None of the five commits touches `app/`, `scripts/` (including EKS code), `.claude/` (hooks or settings), `routes/`, `database/` or `resources/`.
   - `app/` has no diff between `3ce4f248b` and HEAD.
   - Election is not mapped and appears only as PENDING citing §3.7.
5. **OWNERS:**
   - Four rows, all "(to assign)", tagged PBDIGIT-434.
   - The plan's claim that "8 of the 10 existing rows read (to assign)" is correct.
   - The approval table requires the Knowledge Manager for `schema/*.yaml`, and the plan records that approval.
6. **The developer guide** (`developer_guide/architecture/04_bounded_context_map_completeness.md`) is grounded in the code, apart from finding 6:
   - The three rules match `problems()`.
   - The `null` and out-of-tree cases match the sixth fixture test, and the stale-PENDING message matches the code.
   - The six fixture tests and the `pbdigit434-*` cleanup are described accurately.
   - The `eks:briefing` npm script passes `--schema docs/knowledge/schema/bounded-contexts.yaml` (`package.json:31`).
   - knowledge-lint validates `bounded_context` against the schema keys (`scripts/knowledge-lint.php:298,409`).
   - `doc-placement` has roots under `docs/` and `.claude` only, which supports the plan's placement note.
7. **Tool results:**
   - `php scripts/knowledge-lint.php` scanned 37 governed documents, all pass.
   - The EKS suite gives 382 passed.
   - The plan's T-6 claims reproduce with the real CLI: Organisation gives `MISSING_PACKAGE`, Election gives `UNRESOLVED_PATH`.

**Relevant paths:**
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/tests/Architecture/BoundedContextMapCompletenessTest.php`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledge/schema/bounded-contexts.yaml`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledge/_meta/OWNERS`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/eks/evaluation/20261128-eks-impact-observation.md` (§4a)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/developer_guide/architecture/04_bounded_context_map_completeness.md`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/scripts/knowledgeos/governance/engineering_path/domain/briefing.py` (l.433-511)
