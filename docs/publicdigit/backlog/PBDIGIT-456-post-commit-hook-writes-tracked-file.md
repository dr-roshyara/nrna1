# PBDIGIT-456: the post-commit hook writes a tracked file after every commit, and other sessions' commits sweep it in (backlog)

**Status:** PROPOSED · prepared by PDGE on the Principal's instruction (D-599 (3)); not authorised. It needs the Principal's authorisation, a plan by Session A, a review by tier and a Build Authorisation (D-579).

*Annotated 2026-12-14 (RV-20261214-10 N-15). The status line above is kept as written (D-598 (3)); the status baseline (D-617 (1)) carries the recorded decisions: planning authorised (D-601, corrected by D-604); option (b2), the commit-once and warning visibility (D-613 (2)–(3)); the sample run by the builder and confirmed by the Principal (D-618 (4)); indirectly run hook code needs the Principal's approval (D-617 (3)). Plan: Rev 1.2 `e4121bac5`.*

*Annotated 2026-12-14 (RV-20261214-13 R13-07; D-632 (8), at the Principal's instruction): the sample-and-confirm step described in the note above no longer applies to this story. Under **D-627 (2)**, commit `7823b93ac` counts as the commit-once, and the Principal's instruction "commit it" is the confirmation for that one commit. The note above is kept as history.*

*Annotated 2026-12-14 (RV-20261214-12 R12-12; D-624 (4), at the Principal's instruction): the note above uses the present tense, but the status baseline does not yet exist. Once the Principal approves it, it will carry this story as in flight under D-623 (1), because a cited decision authorised its planning (D-601, D-604). The plan is now Rev 1.5 (`b06128cef`). The note above is kept as history.*

| Field | Value |
|---|---|
| Owner when authorised | PD-Implementation-Engineer (Session A): engineering harness, `.husky/` and `scripts/observations/` |
| Business objective | Each commit contains only the work its author chose (D-586). A hook must never leave changes in the shared working tree for another session to commit by accident. |
| Q1 · Minimum-capability step (D-423) | **none: supporting work.** It protects the integrity of every commit on all three steps. |
| Q2 · Authorising decision | **none yet.** D-599 (3) authorises preparing this proposal, not the work. *(Annotated 2026-12-14, N-15: planning was authorised by D-601 / D-604; there is no Build Authorisation yet.)* |
| Q3 · Dependency it satisfies | safe commits in a working tree shared by several sessions. It is also a precondition for PBDIGIT-455's "no post-commit write" rule (protocol X-1). |
| Q4 · Evidence of completion | a test that a commit leaves the working tree exactly as clean as before the commit; the observation is still recorded, or deliberately moved; independent review; the Principal's acceptance. |
| Separate from | PBDIGIT-455 (D-599 (3): "do not hide it inside PBDIGIT-455") |

## The defect (evidence, verified by PDGE on 2026-12-14)
- `.husky/post-commit` runs `scripts/observations/git-hooks/post-commit` after every commit. That script runs `scripts/observations/test-presence-observer.php HEAD~1..HEAD`, which appends one line to `engineering/verification/observations/test-presence.jsonl`.
- That file is **tracked** (`git ls-files`), so every commit leaves it modified in the working tree.
- The next commit that stages broadly sweeps it in, whatever its subject. Examples from `git log -- engineering/verification/observations/test-presence.jsonl`: `b66953842` (a KnowledgeOS document commit) and `08dd819f9`.
- Commits that stage by explicit path avoid it, but the file stays permanently modified, which makes every session's "clean tree" check fail.
- The hook's failures are also hidden (`2>/dev/null || true`), contrary to D-303 (1).

## Options (for Session A's plan; the Principal decides; none chosen here)
- **(a)** Write the observation stream to an untracked location (ignored by git), keeping the data.
- **(b)** Stop tracking the file and add it to `.gitignore`. Its history stays in git.
- **(c)** Record the observation in the commit itself, before the commit (pre-commit). This would also need an explicit-path rule.
- **(d)** Remove the post-commit observation.

**Who decides what:** whether the observation data must be kept, and where, is for its steward (the engineering-verification lane) and the Principal.

*Annotated 2026-12-14 (R12-12; D-624 (4)): under D-618 (4), the sample is run and recorded by PD-Implementation-Engineer and confirmed by the Principal, recorded in a register row (plan Rev 1.5). "Steward" above is kept as history.*

*Annotated 2026-12-14 (RV-20261214-13 R13-07; D-632 (8), at the Principal's instruction): the sample-and-confirm step described in the note above no longer applies to this story. Under **D-627 (2)**, commit `7823b93ac` counts as the commit-once, and the Principal's instruction "commit it" is the confirmation for that one commit. The note above is kept as history.*

## Traceability
D-303 (1), D-586, D-599 (3). The protocol draft `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT.md`, evidence E-5 and E-6. Files: `.husky/post-commit`, `scripts/observations/git-hooks/post-commit`, `engineering/verification/observations/test-presence.jsonl`.

## Evidence correction (PDGE, 2026-12-14, after Session A's plan `aa1a7d7e8`)
- **The sweeping commits cited above (`b66953842`, `08dd819f9`) date from 2026-08-04; there are none since.** The defect today is that the file is **permanently modified** (2,702 uncommitted lines, `git diff --numstat`), so any broad commit would sweep it in and no working tree is ever clean.
- The text above is kept as first written; this note corrects it. PDGE's protocol evidence E-6 is corrected the same way.
