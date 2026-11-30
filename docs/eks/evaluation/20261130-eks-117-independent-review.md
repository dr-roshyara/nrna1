# EKS-117 independent review (read-only)

## Verdict: ACCEPT WITH CONDITIONS

The core change is faithful, stays inside the measurement boundary and is well scoped. I found one wording defect in the refusal record: it says something false for four refusal reasons. The tests also miss some properties the plan claims they cover, and the MEMORY deviation needs the Principal's explicit ruling.

## Facts I checked

**Suite and scope**
- EKS suite at HEAD: 406 passed.
- The five commits touch only the EKS-117 files: adapter, tests, CLAUDE.md, MEMORY.md, guide 00 and 04, the story and the plan (8 files, +132/−11).
- Nothing touches EKS-114, EKS-116, LCOM4, PKS supply or product code.
- The working tree has no uncommitted changes to these files.

**RED was genuine**
- I put the pre-GREEN adapter (`git show c87e59030^`) in a /tmp copy and ran the current tests against it.
- T-1 to T-5 fail and T-6 passes.
- One other test also fails, `test_guide_index…`, but only because the guide file does not exist in the /tmp copy. It is a copy artifact.

**Mutation claim holds**
- With `_contribution_record` returning `[]`, T-1 to T-5 fail. The plan's T-8 claim is confirmed.

**JSON and observation log unchanged (probed, not assumed)**
- I ran 4 odd packages × 3 scopes in /tmp, each through both the pre and current adapter, with a fixed id, commit and time.
- The odd packages:
  - several critical items in non-alphabetical order (Z-9, A-1);
  - by-reference items;
  - a package with no critical items;
  - scalar gaps, mapping conflicts and scalar test_refs;
  - a non-string key in an item and in a gap;
  - a residuals_note;
  - an integer id (refused as MALFORMED_PACKAGE).
- The three scopes: a briefing, an UNRESOLVED_PATH refusal and a CONFLICTING_SCOPE refusal.
- Results:
  - JSON output: byte-identical in all 12 cases, after normalising the output directory name.
  - Observation records: identical in all 12 cases.
  - Markdown: the pre-change output is an exact prefix of the new output, so the record is appended only and is the last section, after Residuals.
- The task marker `SECRET-TASK-MARKER-q9z` appears in none of the Markdown outputs. It still appears in the JSON `request`, which was already the case before this change.

**Record content**
- Counts equal the section headings: 2/2 critical, 2 by-reference, 1 test_ref, 1 conflict, 1 gap.
- Critical ids appear in package order.
- The no-critical case shows "0 critical item(s): none".
- Described mappings show their id correctly.
- The package status is printed verbatim, even with odd characters such as ":", "," and backticks.
- Both notices are the domain constants `CRITICAL_IS_NOT_AUTHORITY` and `ABSENT_IS_NOT_INAPPLICABLE`, reused rather than re-worded.
- No crash. The code paths the record uses (`_view`, `_entries`, `.get`) are the same ones the existing renderer already uses, so it adds no new way to crash.

**Real package (Membership pilot, `--path app/Contexts/Membership/Application`)**
- Exit 0.
- The record lists 16 critical ids (D-25 … D-413), in the same order as the `###` headings.
- It shows 0 by-reference items, 10 verification references, 1 conflict and 6 gaps, matching the section headings.
- Status reads "draft-validation-instance (NOT authoritative)".
- The `--task` marker is absent.
- I used `--observations` under /tmp; the real `briefing.jsonl` was not touched.

**CLAUDE.md**
- `git diff 9509151d6^ 9509151d6` changes one line: item 2 of the EKS-85 section, with one sentence appended.
- The sentence matches the plan's D-2 text, plus a traceability parenthesis. It is within the Q-2 exception.

**MEMORY.md**
- Commit order is correct: CLAUDE.md commit at 22:19:35, MEMORY commit at 22:20:00.
- Only the "Disclose EKS instructions" section changed (3 lines). There are 87 `##` sections before and after.

## Findings

**1. MEDIUM: the refusal record says "Scope: not resolved", which is false for four refusal reasons.**
- Evidence: `MISSING_PACKAGE`, `MALFORMED_PACKAGE`, `SOURCE_UNAVAILABLE` and `EXTRACT_NOT_VERBATIM` are all raised after the scope has been resolved.
- Real run: `--path app/Contexts/Contestation/Domain/X.php` gives "no knowledge package for context 'contestation'", yet the record says "Scope: not resolved; 1 candidate context(s) named".
- That wording is new text, not taken from the result. The plan's D-1 says only "the refusal's candidates count", and the module docstring says the Markdown adds nothing that is not in the JSON.
- `MISSING_PACKAGE` is the refusal CLAUDE.md calls "expected" for every non-Membership context, so this record will be copied unedited into plans most often.
- T-2 tests only `UNRESOLVED_PATH`, so it misses this.
- Remedy: drop "not resolved" and print only "{n} candidate context(s) named". Add a test using a post-resolution refusal, for example `MISSING_PACKAGE`.

**2. LOW to MEDIUM: the tests do not cover every property the plan claims.**
- T-1 has only one critical item, so "in package order" is never exercised. A mutant that reverses the order would pass.
- By-reference count and ids are not asserted. I confirmed this: a mutant reporting `len(by_ref)+1` passed every EKS-117 test.
- `"1 critical item(s): D-1"` is a substring check, so it would also match "11 critical item(s): D-1, …".
- T-6 checks only that the record heading is absent from the JSON. It does not check that the JSON is identical to before, as plan T-6 states. My probes show it is identical, so the property holds but is not tested.
- T-3's "no other authority wording" is not asserted.
- Remedy: add two critical items in non-alphabetical order, at least one by-reference item, an exact count match, and a JSON golden-output comparison.

**3. LOW to MEDIUM (opinion; needs a Principal ruling): the MEMORY deviation on Q-3.**
- Keeping the "a rule applied because of EKS" clause is defensible. The D-2 sentence does not cover that case, so retiring it fully would remove coverage and would arguably settle the open channel-2 question by omission. It is also the conservative choice and is recorded openly in the plan.
- It is still not neutral:
  - The kept clause is re-worded. The old wording asked for "the id, the outcome, the authority of the source, and what was done with it"; the new one asks for "its source and what you did with it".
  - It adds an example, "e.g. the EKS-77 risk-tier step", which treats EKS-sourced CLAUDE.md text as something to disclose. That leans towards one answer on channel 2 while saying it decides nothing.
- Remedy: the Principal confirms the partial retirement. Restore the original clause wording, or remove the EKS-77 example, until channel 2 is decided.

**4. LOW: cases the old MEMORY rule covered are now covered more weakly.**
- The old rule applied "whenever an EKS output reaches the agent… in the reply".
- The new CLAUDE.md sentence sits inside the planning flow. A briefing or refusal obtained outside a plan (an ad-hoc run, a reviewer, an R0 task with no plan) has a weaker anchor: only "the handover".
- "What was done with it" now goes into the plan, not the handover. The record itself contains no use, by design.
- For hook reminders, the new text says "report", with no required content. The old rule required the id, outcome, authority and use.
- Remedy: the Principal accepts these gaps, or the retired MEMORY bullet notes them.

**5. LOW: "operational and verified" goes beyond the evidence.**
- The replacement was verified by being committed and by 43 briefing-reminder tests passing, 25 seconds before the retirement.
- No agent has yet been observed copying a record into a plan or handover. This is acceptable for an L1 instruction, but it should be called "active", not "verified in use".

**6. LOW: documentation drift.**
- Guide 04's section "ACTIVE TEXT A′ (approved 2026-11-27)" says the text was "reproduced from the independent review". The CLAUDE.md text now has the EKS-117 sentence, which that section does not mention, and its Traceability section lacks EKS-117.
- Guide 02, which describes the Markdown output, does not mention the new final section.
- Guide 04's description of the record covers only the briefing form, not the refusal form (candidate count and package files).
- Otherwise guide 04 and the index row match the code.

**7. INFO.** Ids are joined with ", " and not escaped. An id that itself contains ", " or a newline would make the list ambiguous; the explicit count limits the damage. Headings above already have the same issue.

## What holds
- Every value comes from fields the result already holds, apart from the "not resolved" phrase in finding 1.
- Counts and ids are correct for every input I tried, including odd shapes.
- The record never contains the task text.
- The record is the last section.
- The boundary sentence appears verbatim in both briefings and refusals.
- JSON, the observation log and `agent_use` are unchanged.
- The CLAUDE.md change is exactly one sentence, within Q-2.
- The MEMORY change came after the replacement and touches only its own section.
- No excluded work is included.

## Conditions for ACCEPT
- Fix finding 1 (wording plus a test).
- Strengthen the tests per finding 2.
- The Principal rules on the MEMORY deviation (findings 3 and 4).

Findings 5 and 6 can wait for a later documentation slice.

All probes ran under /tmp/eks117rev/. No repository files were changed.
