## Review of 48b6cbfe4 (PBDIGIT-434 records correction)

**Verdict: ACCEPT WITH CONDITIONS.** There is one condition, and it is low severity: the first row of the MC-1 table is still too broad for one kind of task. Everything else holds. I wrote nothing to the repository. Briefing observations went to /tmp/rev-obs*.jsonl, which I then deleted.

### Findings

**1. Low (the condition): MC-1 still misclassifies a task that mixes one of the four contexts with an unmapped path.**
- **What the record says:** the correction scopes the old description to tasks whose paths lie under "exactly one of the four contexts and no other context". Table row 1 reads "path(s) under exactly one of the four contexts → `MISSING_PACKAGE`, E-4 'yes'".
- **What the code does:** `resolve_scope` (briefing.py:457-464) returns `UNRESOLVED_PATH` at the first path that lies under no context.
- **What the CLI shows:** Organisation path + `app/Contexts/Election/X.php` gives `UNRESOLVED_PATH` with the old schema and still `UNRESOLVED_PATH` with the new one. The same holds for Organisation + `app/Domain/Foo/X.php`. E-4 stays "no".
  - Only the path named in the message changes: the Organisation path before, the other path after.
- **Why it matters:** an unmapped path lies under no context, so "no other context" does not exclude it. The reviewer's remedy said "and no other path"; the committed wording is weaker.
  - Such tasks are plausible. Guide `eks_briefing/04` lists `app/Http`, `app/Models`, `resources/js`, `routes` and `database` as typical paths that lie under no context.
- **Remedy (records only):** qualify row 1 as "…and no path outside every mapped context", or add a row: "a path under one of the four + an unmapped path: `UNRESOLVED_PATH` → `UNRESOLVED_PATH`, E-4 'no' → 'no'".

**2. Note: V-2 points at the wrong plan.**
- V-2 (plan §5a) says "'T-4 … T-13' are the plan's checklist steps".
- In this plan, T-ids are the test list, and it only goes up to T-7.
- T-4 … T-13 are checklist steps of the EKS-100 plan: `docs/plans/20261128-1102-eks-impact-observation-plan.md:113`, "T-4 … T-13 One row per accepted task".
- Each of those steps is one row per task, so "not row ids" is also loose. The substance of V-2 still holds: 0 of 10 cohort rows exist, and the MC-1 wording is the accurate one.

**3. Note: part of V-1's authority claim cannot be checked from the repository.**
- V-1 says "The reclassification commission explicitly ordered the generic wording".
- What the cited evidence `e9f2f29a3` shows:
  - the commit message lists the generic wording as one of its changes;
  - EKS-112:19 says the EKS-side remainder "was done with this reclassification".
- I found no record of the commission's text, and no copy of the boundary assessment outside the two backlog files. So the "explicitly ordered" part is unverified, not shown to be false. The fact that the Principal accepted the assessment is recorded (`e9f2f29a3` message; EKS-112 Status).

**4. Note: the plan's progress section was not updated for this correction.**
- Plan §5 still ends "F-1 (medium) is open … F-2 … F-8 open … Stopped at the Principal".
- The Status row still reads "IN PROGRESS".
- §5a records only V-5 (the F-1 correction). The closure is recorded in the story, the session log and CONTEXT, so this is a consistency gap, not a wrong statement.

### Checks 1-6: what holds

**Check 1: scope.**
- `git show --stat` shows 8 files: `.claude/CONTEXT.md`, `.claude/sessions/2026-11-30.md`, guide 04, the EKS-100 observation doc, the plan, `docs/publicdigit/TODO.md`, the PBDIGIT-434 story and the new PBDIGIT-435 file.
- No forbidden file was touched: nothing under `app/`, not the schema, OWNERS, the test, `scripts/`, hooks/settings or Election/Voting.

**Check 2: the F-1 table against the real CLI**, run with the `3ce4f248b` schema and the current one:

| Input | Old schema | Current schema |
|---|---|---|
| Organisation path | `UNRESOLVED_PATH` | `MISSING_PACKAGE` |
| Membership + Organisation paths (either order) | `UNRESOLVED_PATH` | `CONFLICTING_SCOPE` |
| `--context membership` + Organisation path | `UNRESOLVED_PATH` | `CONFLICTING_SCOPE` |
| Identity + Platform paths | `UNRESOLVED_PATH` | `CONFLICTING_SCOPE` |
| `--context organisation` | `UNKNOWN_CONTEXT` | `MISSING_PACKAGE` |
| Governance path | `MISSING_PACKAGE` | `MISSING_PACKAGE` |
| Membership path | briefing | briefing |

- Catalogue-wide refusals list 12 candidates before and 16 after, as the "Also" bullet says.
- The E-4 values in rows 1-5 match the definition at line 26 ("Refused for lack of a package").
- `_context_of` matches whole path segments by longest prefix, and no new `code_path` overlaps an old one. So the "paths only under already-mapped contexts → unchanged" row holds for outcome and E-4.
- There is no causal claim: "No observed difference in EKS-100 is attributed to them", under the §4a blockquote.
- The "unaffected" sentence is withdrawn transparently, without rewriting history.

**Check 3: F-2.** The claim is plausible and no contradicting rule was found.
- I searched `Implementation_Process_v1.1_Draft.md`, both CLAUDE.md files, `engineering/governance/`, `implementation-roadmap.md`, MEMORY.md and the decision record's header.
- `Implementation_Process_v1.1_Draft.md:60`, "only an approved plan authorizes *implementing* X", supports option (b).
- The nearest rule is `.claude/CLAUDE.md:561`, "record the decision (ADR / Decision Log `D-nn`)". It concerns architecture decisions before tests, not implementation authorisation, and PBDIGIT-434 names its decision basis (EKS-102 rev 3.1 §2). I would not call it a contradiction.
- The EKS-100 §1 cohort rule requires a decision-record row only for cohort entry, and the story states that consequence correctly.

**Check 4: F-3.**
- The committed TODO.md diff changes exactly the PBDIGIT-434 row and adds the PBDIGIT-435 row.
- `git diff docs/publicdigit/TODO.md` shows the other session's edits are still uncommitted: register counts 107/94, backlog 172, PL-15, MX-03, PBDIGIT-384/394/396, and new rows 415/417/424/428/430/432/433.
- Observation: that working copy carries its own, differently worded 434/435 rows and drops the committed ones. If the other session commits its file as it stands, it will overwrite this commit's row text. That is a coordination risk, not a defect of this commit.

**Check 5: F-4.**
- V-3 is accurate: `563a79dd3` at 16:02:05 and `fd934b632` at 16:03:19 are 74 s apart. The last `briefing.jsonl` entry has head `e4585eb9e`, so no observation was recorded between the two commits.
- V-4 is accurate: every §7 question maps to a §2 row, and the Status row says "The §2 decisions are confirmed as proposed".
- V-5 is accurate.
- The note says "the text above is left as approved", and no earlier text was changed.
- For V-1 and V-2, see findings 2 and 3.

**Check 6: F-6, F-7, F-8 and PBDIGIT-435.**
- **F-6:** guide 04:60 now reads "would be".
- **F-7:** the story's attribution note is accurate (OWNERS:7 names `nab.raj.sharma`; the plan Status row says "each recorded by the user's answer of 2026-11-30"). It explicitly does not infer the person.
- **F-8:** every commit id in the session log and CONTEXT resolves to a matching commit (`15c5be48b`, `331270ee6`, `f14d74848`, `e9f2f29a3`, `3ce4f248b`, `563a79dd3`, `fd934b632`, `ec2418028`, `e1041838b`). Their statements match the review and the story.
- **PBDIGIT-435:** it matches review finding 5 (duplicate `code_path` overwritten in `$mapped`; non-normal paths fail safe), is marked not authorised, and changes no test.

### Relevant paths
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/eks/evaluation/20261128-eks-impact-observation.md (§4a, MC-1 correction table)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261130-2000-eks-112-context-map-four-contexts-plan.md (§5, §5a)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/scripts/knowledgeos/governance/engineering_path/domain/briefing.py (411-511)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261128-1102-eks-impact-observation-plan.md (line 113, where T-4 … T-13 actually come from)
