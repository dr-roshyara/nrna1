# Review commission RV-20261214-07 (Revision 2, issued): combined R3 review — the records protocol, the PBDIGIT-455 plan and the PBDIGIT-456 plan

**Status: APPROVED by the Principal, 2026-12-14.** The Principal's words: *"yes, approve and file the combined review"*. Issued by PDGE at HEAD `a34cd4556`. Drafted by PDGE on 2026-12-14 under D-603 (6) and D-605 (5). It replaces PDGE's first draft of RV-20261214-07, which covered the PBDIGIT-455 plan alone; that draft stays in history. **The Principal's approval is recorded above; the commission is valid.** The reviewer is started by the Principal directly.

**Drafted by PDGE (Rule A), which is not independent of the subject.** PDGE wrote the protocol, the PBDIGIT-455 and PBDIGIT-456 stories, and the effect lines in the register. The reviewer treats this commission's framing and every PDGE-authored source as non-independent.

## 1 · Classification, reviewer, independence
- **Risk tier: R3, full independent review (D-585).** The reviewer may challenge the tier, but not lower it.
- **Reviewer:** PD-Reviewer (AST-023), **started by the Principal directly**. It reports to the Principal and is **read-only**.
- **Independence:**
  - The reviewer must not have authored, planned, designed or confirmed any subject. This excludes PD-Architect, whose boundary review and two confirmations are inputs here.
  - The reviewer discloses any earlier involvement of the session that starts it (in particular RV-20261214-04 on Stage 3c).
  - The open question whether a subagent counts as PD-Reviewer (P-1 of RV-20261214-02) is stated, not resolved.

## 2 · Authority
- **The decisions:**
  - D-598 … D-605 (register §11.368 … §11.375);
  - the principle D-600: *"Automation may maintain the truth of the project records, but it must never become the authority that decides what the project should do"*;
  - D-579 (Build Authorisation), D-585 (review depth), D-586 (explicit-path staging), D-303 (1) (failures visible).
- **This commission authorises a review only.** It approves no protocol, accepts no plan, grants no Build Authorisation and authorises no hook, CI, script or permission change.

## 3 · Subjects: three, reviewed together, judged separately
**PBDIGIT-455 and PBDIGIT-456 are separate work items, with separate risks, owners and eventual Build Authorisations (D-603 (6)).** The verdict is given separately for each of S1, S2 and S3.

| # | Subject | Commit | SHA-256 at issue (re-taken at `a34cd4556`; unchanged since drafting) |
|---|---|---|---|
| S1 | Protocol Revision 4: `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev4.md` (Revisions 1–3 for history) | `87c68f537` | `7bac9015610947d11ef1c5d0988bd2039d48b6ca3c5ceb3166f68896408be0c4` |
| S2 | The PBDIGIT-455 plan, Rev 3.1: `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md` | `26feb32dd` | `fe55f0d4741fbec4d1ee9ed071fb67d273e91ceee69a7bb488c99bcafcfdbebf` |
| S3 | The PBDIGIT-456 plan: `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md` | `aa1a7d7e8` | `83a21a7a8370fa677a337c22f0782dde2100ce5066dd8c2cf746bec4f20316d3` |

**Inputs (non-subjects):**

| Input | SHA-256 |
|---|---|
| the PBDIGIT-455 story | `f8c741424e25afca2aaa6f6539ee330bd37a69ddbc58bcd8ce08473a985da4c6` |
| the PBDIGIT-456 story | `dc4149dcdc043ea7fef65b40504ac99e5f8bf97710fcd81e2de01dcb791454c1` |
| PD-Architect's boundary review (`0a36f7e0e`) | `3f53bdab…a959` |
| PD-Architect's confirmation of corrections (`bff6486af`) | `20b37208…098e` |
| PD-Architect's confirmation of Rev 3 and plans (`26b9da6f3`) | `83714210…5230` |
| the decision register (§11.368 … §11.376) | `b0739168f4fbe7d36188c1844b2ad3031f2f6201697ef5960a79d93eccb165fb` at `a34cd4556` (it now also holds D-606, the PHP version, which is outside this review) |

**Code baseline:**

| File | SHA-256 |
|---|---|
| `.claude/scripts/lib/publicdigit-backlog.php` | `62580167…d6fd` |
| `.claude/settings.json` | `fb556b27…dbc89` |
| `.husky/post-commit` | `beecc1d8…c16a` |
| `scripts/observations/git-hooks/post-commit` | `4df5965b…3662` |

The existing sync scripts, the tests under `tests/Unit/Tooling/` and `.github/workflows/` are also part of the baseline.

## 4 · Scope
- **In scope:** S1 … S3 in full; their consistency with each other and with D-598 … D-605.
- **Out of scope:**
  - implementing or running anything that changes state;
  - Stage 3c Revision 2 (RV-20261214-04), except where S1 states it replaces Stage 3c provisions;
  - PBDIGIT-452 (PHP version, D-606);
  - deciding any open question.

## 5 · Questions
**A. Decision-effect provenance (mandatory, D-603)**
1. **Sample at least ten effect lines in the register** (D-598 … D-605 and any others) against the verbatim provenance in the same row. Is each effect evident from the Principal's words? Report every effect that needs interpretation. D-601 and D-604 must be among them.
2. Does S1 and S2 keep the register a register of decisions only (D-605 (1))? Can any path write a non-decision into it?

**B. Status-transition model (S1 §3.4b–d; S2 §6)**

3. **Completeness and consistency:**
   - Is T-1 … T-15 complete and free of contradictions?
   - Does "an ordinary commit never changes a status" hold for every row (F-01)?
   - Is DONE reachable only along T-12a and T-12b (F-02, G-16)?
4. **Per slice (C-2):**
   - Does any rule impose an ordering between slices that only the Principal may set?
   - Is the story's least-advanced-slice derivation sound?
5. **Stages required (F-04, G-14):** does anything assume a stage?
6. **Blockers (C-1, D-603 (4)):**
   - Are blocker records sound: identity, resolution evidence, recomputation rather than restoration?
   - Is the line between an evidence-backed blocker and one needing a Principal decision enforceable, or only stated?

**C. Story and slice completion semantics**

7. Can unmerged implementation work ever be reported as DONE? Check the `--no-ff` merge contract (C-3, G-18), and squash, rebase, cherry-pick and missing-branch cases.

**D. Event reliability and shared-working-tree safety (S1 §3.8; S2 §8)**

8. **For each guarantee R1–R8,** is its mechanism specified, and is a RED test and a planted fault planned? The guarantees are: lock; stale-state rejection; atomic write; effect identity and idempotency; ordering; journal and recovery; audit; no staging or commit.
9. **Can any automation:**
   - write into another session's work, or a file with another session's uncommitted changes;
   - write after a commit;
   - apply the same effect twice;
   - leave a half-written file?

   Name every remaining path.
10. **EV-10 and EV-11 (D-603 (2)):** are session-end hooks truly check-only? Is the deliberate apply step auditable? **R-4:** does anything build toward automatic application without a proven session role?

**E. Start records (S1 §3.4b; S2 §5)**

11. Is the start record's form sound: identity, restarts, the records set (N-1, N-2)? Is it honest that it proves a declaration, not an identity?

**F. DDD and architecture boundaries**

12. **Does the records tooling stay outside all 13 product contexts?**
    - It must not be a fourteenth context.
    - It must not read product code or databases.
    - Product code must not depend on it.

    Is the planned isolation fitness test sufficient?
13. **Does any rule move a business decision into automation?** That covers scope, priority, order, acceptance and authorisation (D-600).

**G. TDD plan**

14. **Does each acceptance criterion and each stop condition G-1 … G-18 have a test written to fail first?**
    - The judgement conditions (G-9, G-11, G-13) must be shown to stay silent.
    - The principal reviewer's twelve required tests must be covered.
    - Planted faults must be included.

    Are the tests isolated from the real repository and the clock?

**H. Shared-hook governance and PBDIGIT-456**

15. **Hook changes:** is every planned change to `.claude/settings.json`, `.husky/*` or CI routed to the Principal's approval (D-603 (1))? Is any hook made blocking without a decision?
16. **S3:**
    - Does option (b), untracking and ignoring the file, solve the defect?
    - What happens to the observation data and its steward (Q-456-1 … 3)?
    - Does T1, "a clean tree stays clean", prove it?
    - Is it independent of 455?

**I. Remaining**

17. **Open questions:** list every unresolved question with its owner and the slice it blocks. This includes Q-455-1a, 9, 11, 12, 13; Q-456-1 … 3; the baseline order; and the harness maintainer.
18. **Over-claims:** does anything claim verification, decision or safety beyond its evidence?

## 6 · Rules for the reviewer
- **The builder's recommendations and PDGE's proposals are not decisions.** Only D-598 … D-605 are.
- **Decide, approve and authorise nothing.**
- **Write nothing** (read-only by tool restriction).
- **Code claims:** verify against the baseline files. Read further code only to test a claim, and say so.

## 7 · Output
1. An activation check, a commission check (the Principal's approval recorded here) and an independence declaration.
2. The sources with fingerprints, marked verified or source-declared.
3. Findings by severity, each with evidence (file:line), impact, the required correction and its author, and the closure check.
4. Answers to questions 1–18, **including the effect-line sample as a table.**
5. **Separate verdicts for S1, S2 and S3:** ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT. **No verdict is an approval or a Build Authorisation.**
6. Referrals to the Principal.
7. A completion declaration.

**Delivery:** to the Principal directly, filed from the reviewer's byte-exact original.

**Traceability:** D-579, D-585, D-586, D-598 … D-606; RV-20261214-07 (first draft, superseded).

## Amendment 1 (2026-12-14, D-607; the Principal: "yes, record it as D-607 and add the note")
- **New input:** PD-Architect's architecture review of the responsibility map, `docs/publicdigit/governance/2026-12-14-engineering-governance-automation-architecture-DRAFT.md` (sha256 `e2d85fa867c893b6954fa724df85552bb449c27b969ea67d162beae88c379a53`, commit `60a82eb66`), in particular §5a, the reverse isolation test.
- **New question 19:** is the design of the **reverse-direction fitness test (AC-19b)** sound and sufficient?
  - It must ensure that no product code, configuration or build file references the records tooling.
  - Check its scan set, its refused patterns and empty allowlist, the planted-reference RED, and the control and negative cases.
  - Together with AC-19, does it make the isolation in protocol Rev 4 §3.1 (7) testable in both directions?
- **The PBDIGIT-455 plan (S2) does not yet contain AC-19b.** Session A adds it after this commission was issued. The reviewer assesses the design in §5a. If the plan revision exists when the review runs, the reviewer names its commit and hash.
