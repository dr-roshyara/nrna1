# EKS-117 correction round 1: re-review (read-only)

## Re-review of EKS-117 correction round 1 (commits 2ebbf82db, 7842e0cef, 739ac457b)

**Verdict: ACCEPT.** F-1 to F-6 are resolved. What remains is three low documentation points, none of them a condition.

### What I checked
- **EKS suite at HEAD:** 409 passed.
- **CLAUDE.md:** `git diff 9509151d6 HEAD -- .claude/CLAUDE.md` is empty, so the D-2 sentence is unchanged.
- **Files touched since 5e1578125:** the adapter, tests, MEMORY.md, guides 00, 02 and 04, the plan, the story and the recorded review file. No product code and no excluded work (EKS-114, EKS-116, LCOM4, PKS supply).
- **Probe locations:** everything ran under /tmp/eks117rev; the real `briefing.jsonl` was not used.

1. **F-1 is fixed.**
   - 7842e0cef changes only the refusal Scope line. It now reads `- **Scope:** {n} candidate context(s) named`, which is the length of the refusal's own `candidates` field, so the line works the same for every refusal reason and claims nothing about resolution.
   - The new test uses a `MISSING_PACKAGE` refusal (`--context beta`) and checks the Delivery status and Scope lines exactly.
   - A mutant that puts "not resolved" back fails that test.

2. **F-2: the tests now prove the properties.**
   - I copied the current test file into a /tmp tree and ran my mutants. Each one fails at least one test:

     | Mutant | Fails |
     |---|---|
     | by-reference count +1 (survived in round 1) | f2_supplied |
     | critical order reversed | f2_supplied |
     | by-reference ids emptied | f2_supplied |
     | conflicts +1 | T-1, f2 |
     | test_refs +1 | T-1, f2 |
     | "not resolved" reintroduced | f1 |

   - The golden really comes from the pre-EKS-117 code. I ran the current tests against the adapter from `c87e59030^` (/tmp copy): `test_f2_json_is_byte_identical_to_the_pre_eks117_output` passes there. Only the record tests fail, plus one copy artifact (the guide-index test cannot find the guide file in the /tmp tree).
   - The only normalisation is `out.replace(str(env), "<ENV>")`, the per-run temporary path, and the comment documents it.
   - Limit: the golden covers one synthetic briefing input only, not a refusal. My round-1 probes did show refusal JSON byte-identical as well (12/12 cases).

3. **F-3 is fixed.**
   - `git diff 126ef569f^ 739ac457b -- .claude/MEMORY.md` shows a single added line. The original heading and both original bullets are byte-identical, and the EKS-77 example is gone.
   - The added Status line says the rule is retired for briefings, refusals and hook reminders, and stays in force for "a rule applied because of EKS" until the Principal decides channel 2. It does not reword the rule and does not lean towards either answer on channel 2.

4. **F-4 is fixed.**
   - Plan §5a records that coverage is weaker for a briefing obtained outside a plan, and for hook-reminder detail. It states that D-2 is not expanded, and D-2 was in fact not changed.
   - Minor omission: my third point is not listed. The retired rule's "what was done with it" now lives in the plan, not in the handover, and the hook-reminder item leaves out "what was done".

5. **F-5 is fixed.**
   - The plan's §3 note and §4 checklist, and guide 04, now say "active", and state that observed use and effectiveness are not yet evidenced. The wording is used consistently.

6. **F-6 is fixed.**
   - The guide 02 row matches the code, including the refusal form ("only the number of candidate contexts named, with no claim about resolution").
   - Guide 04 describes the refusal record accurately: reason, "nothing was supplied", candidate count and package files.
   - The A′ section has an amendment note and the Traceability section names EKS-117.
   - Both index rows are updated.

7. **Measurement boundary still holds.** The adapter change is confined to the Markdown refusal line. The JSON golden passes, nothing on the observation or `agent_use` path changed, and the boundary sentence is unchanged.

### Remaining findings (all LOW, not conditions)
- **L-1: plan and story status are stale.**
  - The plan's Status row still describes F-1 as an open defect and says "Stopped at the Principal".
  - The §4 checklist item "Independent read-only review" is still unchecked.
  - The story status still says "review ACCEPT WITH CONDITIONS … awaiting the Principal".
  - Remedy: update both status lines after this re-review.
- **L-2: §5a is missing one limitation.** It does not record that the retired rule's "what was done with it" is now required only in the plan, not in the handover, and the hook-reminder item leaves out "what was done". Remedy: add one bullet to §5a.
- **L-3: guide 02 overstates the JSON check.** It says "the JSON is checked byte-for-byte against the pre-EKS-117 output", but only one synthetic briefing input is checked. Remedy: say "for the synthetic briefing input".

### What holds
- The record is faithful and appended last, with no task text.
- The refusal record no longer invents a claim about scope.
- The tests now detect order, by-reference and count errors, and check the JSON byte-for-byte against code from before EKS-117.
- The MEMORY rule is restored verbatim, with a neutral status line.
- D-2 and CLAUDE.md are unchanged.
- The scope of the change is clean.
