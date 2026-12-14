# Review commission RV-20261214-13: narrow re-review of the records process after RV-20261214-12 (protocol Rev 10, PBDIGIT-455 Rev 4.4, PBDIGIT-456 Rev 1.7) (R3)

**Status: ISSUED, 2026-12-14, at HEAD `81fd56643`.** Approved by the Principal. The approved draft's SHA-256 was `a279b8dee62dd6c9235ea8cc9bbbb798e3db66e43349099acb562b56abc8d851`; only this status line and the approval block below were filled at filing. Drafted by PDGE under D-615 (the automation process first) and the Principal's instruction of 2026-12-14 ("go ahead with the commission").

```
Principal approval:   APPROVED
Approved by:          Principal
Date:                 2026-12-14
Decision reference:   D-629; the Principal's answer in the PDGE session (AskUserQuestion, verbatim):
                      "Do you approve the records automation review request RV-20261214-13 (rules version 10, PBDIGIT-455 Rev 4.4, PBDIGIT-456 Rev 1.7, three separate verdicts; fingerprint a279b8de…d851) as a review only, so that I file it and the reviewer can start?" — "Approve (Recommended)"
Approval scope:       RV-20261214-13 review commission only. No protocol adoption, no plan acceptance,
                      no risk acceptance, no Build Authorisation, no baseline act.
Issue-time baseline:  captured by PDGE at HEAD 81fd56643: all pinned SHA-256 values re-verified against
                      the repository and matched.
```

**Drafted by PDGE (Rule A). PDGE authored S1** (protocol Rev 10, and all earlier protocol revisions) and recorded D-623 … D-628, so its framing is not independent. **The reviewer checks PDGE's work with the same rigour as the plans.**

## 1 · Purpose
RV-20261214-12 (report `8a4287947`) returned **ACCEPT WITH FINDINGS** on all three subjects, with findings R12-01 … R12-15.

What has happened since:
- The Principal ruled **D-623 (1)–(4)** and **D-624 (1)–(4)** on the RV-12 referrals.
- PDGE wrote **protocol Rev 10** (`fce976f9c`), answering R12-01 … R12-09 and D-623/D-624 (§1f).
- Session A revised the **PBDIGIT-455 plan to Rev 4.4** (`2197f40c9`) and the **PBDIGIT-456 plan to Rev 1.5** (`b06128cef`).
- **Change of fact, after the RV-12 subjects:**
  - the tracked observation log was committed **outside the 456 plan** in `7823b93ac` (EKS-GE, on the Principal's instruction "commit it");
  - the Principal then ruled **D-627 (2)**: that commit counts as 456's commit-once step. This removes, for 456, the sample-and-confirm step that **D-618 (4)** and R12-14 had shaped.
  - Session A re-based the 456 plan in **Rev 1.6** (`3ff5d744d`). At PDGE's request it then wrote **Rev 1.7** (`81fd56643`), which closes two gaps: the disposition of the RV-12 check that now fails by design, and concurrency.

This review checks **only**:
1. whether each RV-12 finding R12-01 … R12-15 is **closed** in the subjects it concerns;
2. whether D-623, D-624 and D-627 (2) are applied faithfully, neither narrowed nor widened;
3. whether S1, S2 and S3 still agree after D-627 (2);
4. anything new since the RV-12 subjects.

The reviewer does not re-open what RV-07, RV-10 or RV-12 found sound, unless a change affects it.

## 2 · Classification and reviewer
- **Tier:** R3.
- **Reviewer (D-612 (2)):** an independently assigned PD-Reviewer that authored no subject. It **discloses** any participation in RV-07, RV-10 or RV-12.
- **Reporting (D-612 (1)):** to the Principal and PDGE at the same time. PDGE files it byte-exact after a fingerprint check and does not alter, filter or reinterpret it.
- **Sampling clause (D-617 (4); required):** PD-Reviewer samples recent decision-register rows (at least D-623 … D-628) and reports what it sampled and found. For each sampled row it distinguishes:
  1. the Principal's verbatim question and answer;
  2. PDGE's effect wording (the prose `*Effect:*` text);
  3. any machine-readable effect line (`Effect: `);
  4. **whether the effect is genuinely authorised by the Principal's words.**
  **PDGE discloses:**
  - D-627 (1)'s effect states that the change was already carried out by Session A (`aa3ac7031`) on the Principal's direct instruction to it;
  - D-628's effects add implementation detail (for example "the docblock count corrected", "τ, d, K-4, K-7, snapshot"). The reviewer judges whether that detail stays within the answers.

## 3 · Authority
- D-598 … D-605, D-611 … D-619, D-621, D-623, D-624, D-627 (2).
- **This commission authorises a review only.**

## 4 · Subjects and inputs
| # | Artefact | Commit | SHA-256 |
|---|---|---|---|
| S1 | **Protocol Rev 10** `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev10.md` (Rev 9 `490e3c0e4` preserved; the diff is part of the subject) | `fce976f9c` | `91333c95367512e8cfa01455287d25810d09405672b2e51a35908815e5b4860f` |
| S2 | **PBDIGIT-455 plan Rev 4.4** `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md` | `2197f40c9` | `440a5759b820b1966ef8f3f584f49152c159776ffab6aef6e5d7dbf153a2dcc0` |
| S3 | **PBDIGIT-456 plan Rev 1.7** `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md` (Revs 1.5 `b06128cef` and 1.6 `3ff5d744d` preserved in history) | `81fd56643` | `7b0ee45c42171ab8018aaecf8cb6be0e678d6686e65a7575ca254af09990bc4e` |
| I1 | RV-20261214-12 report `docs/publicdigit/reviews/2026-12-14-RV-20261214-12-records-rereview-report.md` | `8a4287947` | `45d23e0f2baf7095db36012dfedbb3018c0f3063f4da5bdc9a9a845ba351565c` |
| I2 | the decision register (D-623 §11.393, D-624 §11.394, D-627 §11.397, D-628 §11.398) | `157533b05` | `c3cacfa79428a263120ecc316b63b3bb7074b4814fd23667a8d4241ec05a1604` |
| I3 | the commit `7823b93ac` (the tracked observation log, 2,870 lines) | `7823b93ac` | — |
| I4 | S3's plan-check set `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/` (rv12_check.py, d627_check.py, rev17_check.py, run-plan-checks.py, expected-failures.json); its `SHA256SUMS` | `81fd56643` | `9bb31b9cfe678897299b6a6d0e3d95a60649bbbf43c0c75593e23dabcad57f12` |

**S3 was pinned on receipt of Rev 1.7** (Session A, 2026-12-14). PDGE verified that I4's `SHA256SUMS` checks clean.

## 5 · Questions
1. **Closure table.** For each of R12-01 … R12-15: CLOSED, PARTIALLY CLOSED, OPEN or SUPERSEDED in each subject it concerns, with line evidence. SUPERSEDED is allowed only where a later Principal ruling removed the finding's premise, and the ruling must be named.
   **Where RV-12 placed each finding** (from its §8 verdicts and its findings list; the reviewer corrects this map if it is wrong):

   | Finding | Subjects | Expected answer (claimed by the subject; to be verified) |
   |---|---|---|
   | R12-01 | S1 (wording), S2 | S1 Rev 10 §1f; S2 Rev 4.4 |
   | R12-02 | S1, S2 | D-623 (2); S1 §1f; S2 Rev 4.4 |
   | R12-03 | S1, S2 | D-623 (1); S1 §1f; S2 Rev 4.4 |
   | R12-04 | S1 (wording), S2 | S1 §1f; S2 Rev 4.4 (`Guide:` must be a blob) |
   | R12-05 | S1 | S1 §1f |
   | R12-06 | S1 | S1 §1f |
   | R12-07 | S1 | S1 §1f |
   | R12-08 | S1, S2 | S1 §1f; S2 Rev 4.4 |
   | R12-09 | S1, S2 | S1 §1f; S2 Rev 4.4 |
   | R12-10 | S2, S3 | S2 Rev 4.4; S3 Rev 1.5 |
   | R12-11 | S3 | S3 Rev 1.5 (`git rm`), changed in Rev 1.6 to `git rm -f` after a byte-check |
   | R12-12 | the story notes (PDGE's) | D-624 (4); the additions made in `4b6ca0e9f` |
   | R12-13 | the register (sampling) | D-624 (1)–(3) |
   | R12-14 | S3 | Rev 1.5 recorded the sample confirmation; **D-627 (2) removed the step**, so the RV-12 check for it now fails by design (question 3) |
   | R12-15 | S1, S2 (a referral) | D-623 (4): the baseline records its commit and SHA-256 |

2. **Rulings applied faithfully.** D-623 (1)–(4), D-624 (1)–(4) and D-627 (2), neither narrowed nor widened. In particular:
   - D-623 (1): what is in flight is decided by cited decisions; the status line is evidence only;
   - D-623 (2): `unmapped` stories are always visible, and a stage may be Principal-stated with evidence;
   - D-623 (3): PD-Reviewer judges every slice's guide at every depth (D-621);
   - D-623 (4): the baseline records its commit and SHA-256.
3. **D-627 (2) in S3.**
   - Does S3 treat `7823b93ac` as the commit-once, with the Principal's instruction as the confirmation for that one commit only, and no wider?
   - Does S1 still describe a sample-and-confirm step (D-618 (4)) in a way that now conflicts with S3? Is D-618 (4) still correctly applied to any other work?
   - **The RV-12 check for R12-14 fails by design** after D-627 (2). Is its disposition in S3 explicit and sound? A known failure must not be able to hide a new one, and no assertion may be weakened to obtain a pass.
4. **The interim state in S3.** Until 456 lands, every commit by any session appends to the tracked log.
   - Is the interim rule (stage explicit paths; never commit the log) adequate and stated where every session will find it?
   - **Concurrency:** several sessions commit in the same worktree and in parallel worktrees. Is the hook's write safe against interleaved or torn lines? Is the move (copy, byte-check, `git rm -f`) protected against commits by other sessions during the step?
   - Is `git rm -f` safe only after the byte-check, as stated, and is a missed line detected by a test?
   - **Rev 1.7's answers** (§15, §16), to be verified rather than taken as stated:
     - **the expected-failures runner:** `run-plan-checks.py` compares failures by name with `expected-failures.json`, and fails on a new failure and on an expected failure that no longer occurs. Is that sound? Are the two pinned failures (RV-12's R12-14, and d627_check's revision-specific status assertion) correctly caused, and is no assertion weakened?
     - **the concurrency measurement:** appends were measured as not torn on tmpfs and btrfs, and NFS and Windows are excluded. Is the claim kept within that evidence, and is the decision to add no interleaving fixture justified?
     - **the move window:** the fail-closed SHA-256 re-check, the staged-set check, and a **commit hold** on the main tree for steps 1–5, as for D-625. Do they close the risk? Is the commit hold, which is a coordination request to other sessions, adequate as a control, or does it need a mechanical guard?
5. **S1 ↔ S2 ↔ S3 agreement.** List every remaining difference in grammar, transitions, stop conditions, the baseline mapping, the `Guide:` contract or the sampling text.
6. **Build-readiness.** What else would each of these need? They are four separate acts: the protocol's adoption, plan acceptance, risk acceptance, and Build Authorisation for 455-1 and 456.

## 6 · Rules for the reviewer
- **Decide, approve and authorise nothing; write nothing.**
- A finding on PDGE's own text is reported like any other.
- **Keep three kinds of evidence apart:** what the subjects state, what the repository proves, and what the register authorises. A plan statement is not proof.
- The PBDIGIT-452 work, the consolidation (D-625 … D-626) and the C-2 provider work (D-628) are out of scope, except where a subject cites them.

## 7 · Output
As RV-20261214-12:
1. checks;
2. sources;
3. the closure table;
4. new findings by severity;
5. answers to questions 1–6;
6. the sampling result;
7. referrals;
8. **a verdict per subject:** ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT. **A verdict is not a Build Authorisation.**
9. a completion declaration.

**Traceability:** PBDIGIT-455, PBDIGIT-456; RV-20261214-07, -10, -12; D-611 … D-619, D-621, D-623, D-624, D-627.
