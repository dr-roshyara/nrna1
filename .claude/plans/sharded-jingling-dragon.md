# Plan: revise the S-2a-1 (G-4) candidate plan to the Principal's proposed resolutions (documentation only)

## Context
- **What happened:** the Principal reviewed the S-2a decision brief and proposed resolutions:
  - **U-4 = B:** S-2a-1 recording; S-2a-2 read side plus the attestation-based authority answer; G-2 safeguards separate; S-4 and S-5 consumers;
  - **U-1 = (a):** immutable facts, no uniqueness, consumers cite exactly one part;
  - **U-2:** TD-1 and TD-2 accepted;
  - **U-3:** deferred, with challengeability preserved.
- **The task:** fold these into the candidate plan and brief, so the plan is internally consistent and ready for Principal review.
- **Planning and documentation only:** no code, no register change, no branch or worktree, no stage or commit (the task forbids a commit; the standing "commit each step" is overridden by it).

## Verified baseline (read-only, done)
- **Branch and HEAD:** `election-flow-updated`, HEAD `68428d655`; merges `bef21b3a6` and `8eb3aab7b` are ancestors.
- **Documents:** the candidate plan `docs/plans/20261126-2106-…-s2a-g4-register-package-attestation-plan.md` and the brief `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-g4-scope-and-contract-decision-brief.md` exist (untracked, mine).
- **Others' changes:** the other sessions' uncommitted files (incl. `tests/Architecture/MembershipDecisionCreationTest.php`) are present and will not be touched.
- **File map** re-verified:
  - `ResolutionTest.php`, `RecordResolutionTest.php` and `PostgresGovernanceStoreTest.php` exist;
  - `Violation::EditorDesignationIncomplete` is the precedent (`Violation.php:46`);
  - `Resolution::record`'s D-361 check is at `Resolution.php:65-69`;
  - `EditorDesignation::fromPart` is the pattern;
  - the decoder uses `PartType::from` (`GovernanceRecordDecoder.php:193`);
  - `gov_resolutions.parts` is `jsonb` with no type constraint.

## Disagreement to state in the deliverable
**None of substance.** One precision carried forward: the published lookup was never in the parent S-2a row. It enters only through the proposed S-2a-2.

The parent plan (D-393) and the register stay unchanged. **Recording U-1 … U-4 (and the parent-plan slicing change) as decisions is listed as a future step.**

## Changes (two files only)
1. **Candidate plan, revised in place** (rev 2), with its status line:
   > **CANDIDATE — NOT AUTHORISED FOR IMPLEMENTATION; proposed resolutions incorporated, not yet recorded as decisions**

   It is rewritten into the 22 required sections:
   1. status;
   2. not authorised;
   3. verified baseline;
   4. parent plan;
   5. canonical sources;
   6. accepted decisions (D-148, D-167, D-355, D-357, D-361, D-366, D-383 … D-395);
   7. exact S-2a-1 scope (`PartType::AttestRegisterPackage`, the `RegisterAttestation` VO, the check in `Resolution::record`, `Violation::RegisterAttestationIncomplete`, the `PartInput` docblock, tests, guide, evidence);
   8. exclusions (S-2a-2, G-2/D-391, S-2b, S-4, S-5, binding, production, other contexts, a uniqueness or supersession rule);
   9. domain model (the six fields and rules);
   10. recording workflow (unchanged handler and pipeline; G-1 or stub);
   11. persistence (no migration; why);
   12. integrity contract (TD-1 package vs snapshot fingerprint; canonicalisation **required in S-5's contract**, not invented here; Governance validates format only; TD-2 meaning, validation, no time zone, no PL-13, no decision-date comparison and why);
   13. privacy and security (no rows or personal data or member number in Governance; risk table);
   14. failure handling;
   15. test-first plan (the brief's §H list);
   16. architecture guards (the six-field reflection guard; reuse purity and ratchet);
   17. file map;
   18. regression (Governance Organisational suite, RecordingPipeline, G-1, ratchet, full Architecture in the main tree after merge: 4 known failures);
   19. complexity and risk;
   20. dependencies;
   21. **follow-on slices**: S-2a-2, G-2, S-2b, S-4, S-5 with their consumption requirements, incl. U-1's "cite exactly one part; refuse conflicting fingerprints; no automatic supersession";
   22. authorisation gates (each a separate go; D-380 A–F; one worktree at a time).

   **The U-3 boundary wording goes in verbatim.**
2. **Decision brief:** a short **"Resolution status (proposed)"** row at the top: U-1 (a), U-2 TD-1/TD-2, U-3 defer, U-4 B proposed by the Principal and incorporated in plan rev 2, not recorded. No other edit.

## Not changed
- the parent plan (`20261126-2036-…`);
- the decision register;
- DEVELOPMENT-STATUS;
- session logs;
- code and tests;
- other worktrees.

## Verification
- `git status`: only the two documents changed; the other sessions' files untouched; nothing staged.
- A grep for personal paths in both files.
- A consistency check:
  - every exclusion matches §21;
  - TD-1 and TD-2 wording matches the brief;
  - no sentence implies a go or a recorded decision.

## Final report (after edits)
- A: the revised plan path and status;
- B: the decision-resolution summary;
- C: the scope and dependency map (S-2a-1 → S-2a-2 → S-4/S-5; G-2 separate; S-2b cites G-4);
- D: files changed and not changed, baseline, working tree, risks, remaining decisions (formal recording of U-1 … U-4 and the slicing change), readiness for Principal review.

**Then STOP. S-2a-1 remains NOT AUTHORISED.**
