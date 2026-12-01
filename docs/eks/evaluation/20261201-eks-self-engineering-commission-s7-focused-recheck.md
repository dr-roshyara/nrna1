## Focused re-check: EKS self-engineering commission, revision 2 of §7 and §7.7

### 1. Disclosure and limitations
- **Who launched me:** the EKS session that wrote the draft, which is a conflicted author. I have not seen its conversation.
- **Who wrote the commission:** the Part 1 commission is stated to be the Principal DDD Architect's text, relayed by the Principal. I cannot verify that. The launching session added logistics L-1 to L-5 and marked them as its own: launch facts, repository root, paths and commit ids, read exclusions, a Bash-only-for-reading rule, and the round count.
- **Reviewer:** I am an AI (Claude), from the same model family as the author.
- **Tool access:** read-only by instruction only, not enforced. I had write tools. I wrote nothing, ran no bootstrap, claimed no role or lane, and did not open the excluded paths.
- **Round count (as disclosed to me, not checked):** this is the first focused re-check delivered. An earlier re-check launch was stopped before it returned anything. I cannot verify either fact.
- **What I read:** the draft at commit `ccecb8f96` (the working tree is identical), the diff from `7b8832af8`, the previous review and its companion record, `.claude/settings.json`, `.claude/settings.local.json`, `.husky/*`, two reminder scripts, and the 2026-12-01 session log entry.
- **Limits:** I did not run the classifier, so the tier of any path is not checked by me. I could not find the Q1–Q4 decision package itself in the repository.
- **Labels:** [V] verified by me · [D] documented assertion · [I] interpretation · [U] unknown.

### 2. Executive verdict
Revision 2 takes in all four findings (D1–D4), the human-approval recommendation, and Q1–Q4, mostly using the previous reviewer's recommended wording [V]. Three precision defects remain, and each could change whether a review is required or counted. Each needs about one sentence to fix.

### 3. Findings D1–D4
**D1 / trigger (c): substantially fixed, with two defects.**
- [V] It now covers every event wired in `settings.json`: PreToolUse, PostToolUse, SessionStart, Stop and SessionEnd, including `db-safety-check.sh`. It also covers `.husky/` and the scripts these call. It does not reach other automatic processes.
- **Defect (material) [V]: the exclusion contradicts the trigger.** The advisory reminders deliver their message through `hookSpecificOutput.additionalContext`. Examples: `discipline-gate-reminder.sh` (lines 61–66) and `context-route-reminder.sh` (line 56).
  - So changing their message text does change what is injected into context.
  - The exclusion ("only advisory or message text, without changing what is … injected") is therefore either empty, or it contradicts the trigger's main clause.
  - [I] Intended meaning: "injects" means content beyond the hook's own fixed message (file contents, pointers, data), as in EKS-119 N-1.
- **Defect (material) [V]: a hook file is missing.** `.claude/settings.local.json` is tracked in git and, in the working tree, wires a PreToolUse hook (`session-write-guard.py`). (c) names only `settings.json` and `.husky/`, so this hook is a false negative.
- **Minor:**
  - The list of event names in brackets reads as complete; a newly added event type might be argued to fall outside it.
  - "The scripts it calls" does not say whether it means scripts called in turn, or the config files those scripts read (for example the lint-staged config run by `.husky/pre-commit`). Changes to these can alter what a hook blocks.

**D2 / R0: fixed [V].**
- Ordinary R0 documents stay exempt.
- (a), (b) and (d) apply at R0; (c) correctly does not.
- Internally consistent with the R1 rule.
- One issue is noted under Minor observations.

**D3 / trigger (b): better defined, but the broad reading partly returns. Material [I].**
- [V] The judging mechanisms are listed, the change's own tests are stated to be evidence and not the judge, and "authorised" was removed with a reason consistent with Principal-only authority.
- **The problem:** "author" is not defined as either a role or a single session instance, and "the review rule that applies to it" does not exclude the general rule.
  - Once §7 is adopted, it is the review rule for all EKS self-engineering, and the EKS session wrote it.
  - On a role reading, (b) then holds for **every** EKS-session change at R1 and R0. The R0 exemption becomes empty for EKS work.
  - That is close to the overbreadth D3 was meant to remove. The same applies if that role authored the classifier, which I did not verify [U].
- **Fix:** limit (b) to judging mechanisms specific to this change, or to changes that alter them, and define "author".
- **Minor:** "the lane act that judges the change" is loose, because lane acts register and grant; they do not judge.

**D4 / records and rounds (§§7.3, 7.5, 7.6): substantially fixed [V].**
- §7.5 covers:
  - commission text kept apart from the additions;
  - the exact checksum command, the checksum, and the bytes or file covered;
  - tool access, enforced or by instruction;
  - the counts of reviews and re-checks;
  - the reviewer and how it was launched;
  - the independence limits.
- §7.3 limits rounds to one review plus at most one focused re-check, with more only by explicit Principal authorisation.
- §7.6 states honestly what a checksum shows: unchanged since saving, not original output, not the only review.
- [V] I recomputed the earlier checksum: `61640b3f…d778`, 10,598 bytes, whole file. It matches the companion record.
- **Defect (material):** the counts cover reviews "run", and the limit covers "rounds". Neither says how to count, or whether to disclose, a launch that was stopped or dropped before it returned.
  - That is exactly the completeness gap that §7.6 itself names.
  - This round has that case (L-5) [D]. Without a counting rule, the limit could be met formally by stopping launches.
  - **Fix:** count and disclose every reviewer launch for the same scope, including stopped ones, with its outcome.
- **Minor:** §7.5 says "the commission text" but drops the review's word "verbatim".

### 4. Q1–Q4 implementation
- **Q1:** implemented as 7.2 (c) [V], with the defects above.
- **Q2:** implemented as 7.1, R0 exception [V]. It includes (d), which the reviewer's recommendation 2 also proposed.
- **Q3:** implemented as 7.4 [V]. The executing session must list its additions, keep them apart, never call the result "unchanged", and disclose how it launched the reviewer. This launch followed those rules [V for the form of my brief].
- **Q4:** implemented as 7.1, R2/R3 [V]. The waiver applies to one specific, trivial R2 change, by an explicit recorded Principal act, with no blanket or developer waiver. R3 cannot be waived. Whether a waiver still applies when (a)–(c) also hold is not stated (minor).
- **Caveat [D]:** the decisions are cited only through the draft itself and the 2026-12-01 session log. The package's text is not in the repository, so I can confirm that Q1–Q4 match the previous review's questions, not the Principal's actual words.

### 5. AI review and human approval
"An AI review never satisfies a requirement for human approval (e.g. R3). Acceptance remains the Principal's alone."
- [V] Correct, clear and consistent with §6 stage 7 and the R3 rule in `.claude/CLAUDE.md`.
- It sits as a free paragraph after the §7.6 list. It is a rule, not part of the independence statement. Placement only (minor).

### 6. §7.7 traceability
- **Review findings:** the rows for D1–D4 and recommendation 5 point to the right paragraphs and the right review sections (§4/§7, §2/§7, §3/§7, §6/§7, §8) [V].
- **Superseded line:** the revision-1 wording quoted in the "Superseded" line matches the diff [V].
- **Q2 row:** the mapping of Q2 to "7.2 (b)" is loose. Q2 is about R0 applicability, not (b)'s definition. The "(Q2, D3)" label on (b) has the same problem (minor).
- **Q1–Q4 source column:** it says "Principal, 2026-12-01" and points to a relay that is not saved. The table does not claim more than the draft's own statement, but it ends in a documented assertion, not a record [D].
  - Saving or citing the decision package would close this.
  - Otherwise the table is proportionate and not redundant.

### 7. Remaining material defects
1. **(c): exclusion contradicts the trigger.** Advisory hooks inject their message text via `additionalContext`, so "message text" changes are injected-context changes [V].
2. **(c): one hook file missing.** Hooks wired in `.claude/settings.local.json` are not covered [V].
3. **(b): "author" and "the review rule that applies" are undefined.** On a role reading, every EKS-session change triggers (b), and the R0 exemption becomes empty for EKS work [I].
4. **§7.3/§7.5: stopped or dropped reviewer launches are not counted or disclosed.** The round limit and the completeness statement can be bypassed [I; the present case is D].

### 8. Minor observations (not material defects)
- **R0 gloss overstates the rule.** The sentence saying the exceptions "cover documents that change … review rules or how a change is judged" claims more than the rule does. With a non-conflicted author, a review-rule document is caught only if (a) applies.
- **R0 non-documents.** "R0: none for ordinary documents" does not address R0 changes that are not documents.
- **"Scripts it calls" scope.** It does not say whether it includes scripts called in turn or the config files they read.
- **Event list.** The list of event names reads as complete.
- **"Verbatim" dropped in 7.5.**
- **Lane act "judges."** The phrase is loose.
- **Waiver interplay.** How the waiver interacts with (a)–(c) is not stated.
- **AI-review paragraph placement.** It is a rule placed after the independence-statement list.
- **Q2 → 7.2 (b) mapping.** The mapping is loose.
- **Q1–Q4 source.** The decision package is not saved in the repository.
- **Checksum.** A checksum stored beside the file by the same party relies on git history for tamper evidence. §7.6's wording is still accurate.

### 9. Final verdict (revision 2 of §7 and §7.7 only)
**ACCEPT WITH CHANGES.** The previous findings and Q1–Q4 are incorporated faithfully. Defects 1–4 in §7 each need about one clarifying sentence, and the Principal can make these changes without another review round.
