I recommend accepting §7 with changes. Its structure is sound, but four problems in it can be shown from the repository.

**Disclosure.** I was launched as a subagent by the EKS session that wrote the draft. I have not seen that session's conversation. I cannot confirm that the commission I received is the Principal's text unchanged. I am an AI reviewer from the same model family, and I read files only because I was told to stay read-only; nothing stopped me writing. I did not claim any role or lane, did not run session-bootstrap.php, did not read the protected folder, and changed no files.

Labels: [V] verified by me · [D] documented assertion · [I] interpretation · [H] hypothesis · [U] unknown.

## 1. Executive conclusion
Keep the main design: the tier sets a minimum, and the R1 triggers add review on top. Fix four things:
- **Trigger (c) covers the wrong hooks.** It names only session start and git hooks. The PreToolUse safety hook, which is not covered, has the stronger record of defects.
- **R0 is fully exempt.** That frees from review the very documents behind the author's disclosed conflict, including this draft.
- **"The thing that would judge it" in (b) is not defined.** Read broadly, it covers every change and clashes with the review method in §7. Read narrowly, the draft never states it.
- **The review record leaves out two things:** the reviewer's commission text, and the exact checksum command.

## 2. The risk-tier model
- [V] The tiers come from `pks/engineering-path/risk_rules.yaml`. This is a PublicDigit-owned file with no calibration entries for EKS paths. Every file under `.claude/scripts/**` is R1: `inject-context.sh`, `session-bootstrap.php`, `workflow-state.php`, the DB-safety hook and an advisory reminder alike. `.claude/settings.json` is R2. `.husky/**` and the rule file are R3. Everything under `docs/**` is R0, including governance protocols and this draft (I ran the classifier). The rule file says itself: "paths say WHERE a change happened, never WHAT it does."
- [I] So the tiers alone cannot tell EKS's risky mechanisms apart. Requiring review at R2/R3 is proportionate: there are few such paths (7 commits to `settings.json` since 2026-10-01 [V]), and EKS-104 at R2 was already reviewed several times.
- [I] An AI review should not be read as meeting R3's "human approval required". §7 keeps Principal acceptance but does not say this outright.
- [I] Exempting R0 is right for ordinary documents. It is wrong for documents that change authority or review rules (see §7, D2).

## 3. Triggers (a)–(d)
- **(a) authority, identity or scope.** Justified and necessary. The classifier cannot see what bootstrap or workflow-state do (GE-1 V-1/V-2 [D]; both R1 [V]). Few false positives. False negative: authority rules written as documents are R0, so (a) never applies to them.
- **(b) author also made the judge.** The aim is meaningful independence, but the wording is unworkable (§7, D3).
  - The draft blurs separate acts: authoring the change, authoring the rule, agent definition, reviewer commission or classifier that judges it, authorising (only the Principal can authorise), registering or recording a lane act (GE-1 V-4: a session wrote `recordedBy: human`), verifying, and accepting.
  - Real targets that the tiers miss:
    - the classifier code `scripts/knowledgeos/governance/engineering_path/eks_path.py` (R1 [V]);
    - agent definitions in `.claude/agents/*.md` (R1 [V]);
    - the review rules themselves (R0).
- **(c) every session's start or commit path.** Assessed separately in §4 below.
- **(d) the Principal asks.** Necessary as a catch-all, with no false positives. It overlaps with all the others. In practice it is the only route that reaches R0, which depends on the Principal remembering to ask.
- **Overlap.** (a) and (b) overlap on governance mechanisms. (c) is mostly separate from them.

## 4. Trigger (c) specifically
- **Evidence that tiers alone are not enough here [V]:**
  - EKS-119 (R1, the SessionStart hook): the first review found 4 major defects, including a dead parse-error branch and lost pointers when a tool is missing. The re-check found N-1: files outside the repository were injected into context.
  - EKS-104 (the PreToolUse DB-safety hook): the hook had silently allowed every command (it read an empty `$1`). Its reviews found 1, then 2 major findings. It was R2 only because `settings.json` also changed.
  - Silent decay is documented [D]: the SessionStart output grew to 1 MB and was truncated, unnoticed (EKS-119 problem statement).
- **The wording covers the wrong set.**
  - Too narrow: it omits the PreToolUse, PostToolUse, Stop and SessionEnd hooks wired in `.claude/settings.json` [V]. These include the DB-safety guard and Stop hooks that write tracked files. Counterfactual [I]: an R1 fix touching only `db-safety-check.sh` would get no review under §7.
  - Too broad: it would catch message-only edits to advisory reminders. "Commit path" is also unclear: `.husky/*` is already R3, but the script it calls, `scripts/observations/git-hooks/post-commit`, is R1 [V].
- **Conclusion [I].** Running in every session is not itself the risk. The evidence supports a narrower property: code that runs automatically, can fail silently, and blocks, writes or injects context.
- **Burden is low** [V]: 4 commits to session-start or commit-path files since 2026-10-01, and 20 to `.claude/scripts` in total.
- **Evidence limit:** two to three cases, from one period and one author family. False-positive rates cannot be estimated [U].

## 5. Historical examples (acceptance status unchanged)
- **EKS-119** (R1; `inject-context.sh` and its tests [D, plan §3]):
  - (a) no; (b) no on a narrow reading; (c) yes; (d) in effect yes, because step 10 of the approved plan already included a review.
  - Review required. Proportionate: the review found real defects [V].
- **EKS-120** (R1, commit `20c18113c`; the record says "No independent review … requested" [D]):
  - (a) no. (b) only on a broad reading: the author wrote its own tests, and the item corrects its own earlier work. (c) yes; it also falls under the corrected wording. (d) no.
  - Review required under §7. Proportionate: a small focused re-check of a repository-boundary check, whose RED/GREEN evidence is reported only by the author [D].
  - Whether EKS-120 contains defects is [U]; I did not review it.
- **What the examples show:** (c), or its corrected form, is the only trigger that catches EKS-120. This matches the draft's own statement. The draft's reading of (b) is narrow, but the text does not say so.

## 6. Independence: what the model can and cannot establish
- **It can establish** [V]:
  - independent reproduction of claims. The EKS-119 reviewers reproduced RED/GREEN, sizes and scope.
  - defects found by probing.
  - an intact report after saving. I recomputed both EKS-119 checksums, but they match only when the blank line after `---` is excluded. The byte range is not stated.
- **It cannot establish:**
  - judgement independent of the model family;
  - independence from the framing. The author's session writes the commission, chooses the readable files and receives the report;
  - provenance: the checksum shows the text was not changed after saving, not that it is the reviewer's original output;
  - completeness: that no other review was run and dropped;
  - enforced read-only access: general-purpose agents can write, and `kos-verification-auditor` has Write [V].
- **This review has the same limits.** The §7 independence statement covers launch and authorship. It does not cover authorship of the commission, enforcement of tool access, or the number of reviews run.
- I confirm the draft's claim [V]: the auditor agent's reading limits exclude today's EKS mechanisms.

## 7. Demonstrated deficiencies
- **D1.** The scope of (c) leaves out the automatically run hooks with the strongest defect record. It includes advisory text changes. (§4)
- **D2.** "R0: none", with (a) and (b) limited to R1, exempts authority and review rules written as documents. This draft is classified R0 [V].
- **D3.** "The thing that would judge it" is undefined, and "authorised" cannot apply under an authority model where only the Principal authorises. On the broad reading, (b) covers every change: the author writes the tests and the reviewer commission.
- **D4.** The record leaves out:
  - the reviewer's commission text;
  - the checksum command;
  - whether tool access was enforced;
  - how many reviews were run;
  - a limit on rounds. EKS-119's plan set "one review plus at most one focused re-check"; §7 dropped it.

## 8. Prioritised recommendations (wording changes only)
1. **Reword (c):** "the change alters what an automatically run hook blocks, writes or injects into context: any hook wired in `.claude/settings.json` or `.husky/`, and the scripts it calls."
2. **Change R0** to: "none, unless (a), (b) or (d)."
3. **Define (b):** "the author also authored or recorded the review rule, the reviewer's definition or commission, the risk classifier or its rules, or the lane act that judges this change." State that the change's own tests are evidence, not the judge. Remove "authorised".
4. **Add to the review record:**
   - the commission text, verbatim;
   - the exact checksum command;
   - "tool access: by instruction / enforced";
   - the number of reviews run.

   Default limit: one review plus at most one focused re-check, more only if the Principal asks.
5. **State** that an AI review does not satisfy R3's human approval.

## 9. What should remain unchanged
- The tier sets the minimum; R2/R3 always get a review.
- A fresh, read-only reviewer with a written commission.
- The report saved verbatim with a checksum.
- No lane needed for a single review.
- The honest independence statement.
- Principal-only acceptance.
- No new role, agent, register or subsystem.
- The auditor agent not reused until its reading limits are changed by a separate decision.

## 10. Questions for a Principal decision
- **Q1.** Adopt the corrected (c) (automatic hooks that block, write or inject), keep the draft's wording, or drop (c)?
- **Q2.** Should (a) and (b) also apply at R0, for documents that change authority or review rules?
- **Q3.** When the author is conflicted, who writes the reviewer's commission: the author's session (recorded verbatim) or the Principal?
- **Q4.** May the Principal waive the review for trivial R2 changes, for example a read-only permission entry in `settings.json`?

ACCEPT WITH CHANGES — §7 is sound but requires specific corrections.
