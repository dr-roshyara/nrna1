# EKS S1: measurement baseline (MS-1 … MS-5b)

| Field | Value |
|---|---|
| **Kind** | Measurement baseline (EKS-79), document only. **It decides nothing and claims no Engineering Briefing effectiveness** (no briefing exists) |
| **Authority** | DEC-1 §12, P-11; S1 authorised by the Principal after S0 (`a8c05695a`). The push is **not** authorised |
| **Repository state** | branch `election-flow-updated`, HEAD `8ad918cf6` (DEC-1 revision 3.2), 2026-11-27 ~17:00 CET. No fetch |
| **Labels** | [VERIFIED] · [SOURCE-DECLARED] · [INFERRED] · [UNKNOWN] · [CONFLICT] |

## 1. Executive summary

| MS | Baseline finding | Strength |
|---|---|---|
| **MS-1** governing-decision recall | the automated briefing does not exist, so **not measurable**. History only: D-160 cited **0/3 without** delivered knowledge and **3/3 with a hand-made card** (one task) | VERIFIED history; no automated value |
| **MS-2** classification | before EKS-77: **0** product classifications. After EKS-77 (27 Nov, 15:42 CET to 17:00): **1** classification in product work, run **after** implementation as evidence, not before planning; **0** plans record a risk tier | VERIFIED; correctness and adherence UNKNOWN |
| **MS-3** verification vs CI | **725** test-command executions across **4** sessions since 2026-11-16 (local). **CI:** only the 2026-11-16 push could have triggered a run; run status UNKNOWN offline | VERIFIED counts; results not extracted |
| **MS-4** Principal corrections | **9** corrections identified in this EKS session, classified by judgement (§7). Other sessions not assessed | INFERRED classification; partial coverage |
| **MS-5a** duplicate implementations | **LCOM4: 3** implementations. No systematic search for other duplicates | VERIFIED for LCOM4; others UNKNOWN |
| **MS-5b** session context | SessionStart output **991,498 bytes**; the harness delivers **about a 2 KB preview** of it. Always loaded: `CLAUDE.md` 18,644 + `.claude/CLAUDE.md` 37,791 bytes | VERIFIED; use UNKNOWN |

## 2. Baseline repository state [VERIFIED]

- HEAD `8ad918cf6` on `election-flow-updated`, 2026-11-27.
- The upstream was last updated 2026-11-16 (stale tracking; 328+ commits ahead per S0).
- The working tree holds another session's uncommitted changes (S0 §6). This baseline reads them only as context and does not measure them.
- **Integrity check** (commission §2):
  - `6e775b325` (DEC-1 approval), `a8c05695a` (S0), `2559f6c33` (rev 3.1) and `8ad918cf6` (rev 3.2) all exist on the branch.
  - **Documentary inconsistency, reported, not fixed:** DEC-1's header "Revision" row still says "Revision 3 … Revisions 2–3 are not committed; commit on ratification". That is stale: all revisions are committed, and 3.1/3.2 appear only in §19.
  - The header "Authorised now: S0 only" predates this S1 authorisation, which is recorded in EKS-79.
  - Neither inconsistency blocks S1.

## 3. Measurement definitions (from DEC-1 §12, unchanged)

- **MS-1:** governing-decision recall of the Engineering Briefing, measured independently. Per revision 3.2, recall is *given a supplied context or path*.
- **MS-2:** per task requiring classification: was it recorded, correct and followed?
- **MS-3:** verification executed (any route), kept separate from CI activity.
- **MS-4:** Principal corrections by type: missing knowledge · architectural drift · scope · verification · misunderstood requirement · required decision · ordinary refinement.
- **MS-5a:** duplicate capability implementations.
- **MS-5b:** session-context size and the share actually delivered.

## 4. MS-1: governing-decision recall

- **Automated briefing value: not measurable.** No Engineering Briefing exists (S3 not authorised).
- **Historical evidence** [VERIFIED; EKS-73 reports and evidence files]:
  - task: the PBDIGIT-415 investigation, replayed at snapshot `322ba6780`;
  - criterion: does the plan cite D-160?

| Condition | Runs | D-160 cited |
|---|---|---|
| no delivered knowledge (run 1 A1; variance A2, A3) | 3 | **0/3** |
| hand-made Membership card (run 1 B1; variance B2, B3) | 3 | **3/3** |

- **What was measured:** recall with **manually prepared** cards, in fresh subagents, on one historical task, one model family.
- **Not measured:** task-time delivery, an automated briefing, other tasks, or recall from a task description alone.
- **Limitations:**
  - six runs;
  - hindsight in the card;
  - the commit-subject leak (variance report §2);
  - the D-331 misreading occurred in both card runs of the variance check.
- **Reproducibility:** high for the replay. Snapshot, prompts and card are preserved in `20261127-1500-eks-73-grounding-replay-evidence.md` and `…-1515-eks-73-variance-check-evidence.md`.
- **Interpretation:** a reference point for S3, **not** a prediction. The S3 briefing must be measured on its own terms (D-16).

## 5. MS-2: classification

**Evidence** [VERIFIED]:
- transcripts of all sessions since 2026-11-16, parsed for classifier invocations;
- plans in `docs/plans/` changed after EKS-77 (`4872c441d`, 15:42 CET).

| Period | Classifier runs in product work | Recorded in a plan | Correct | Followed |
|---|---|---|---|---|
| before EKS-77 | **0** (outside the two pilots) | 0 of the product plans | — | — |
| after EKS-77 (to ~17:00) | **1**: session `1956815c`, 15:52 CET, in the PL-13 P2 worktree; it classified `git diff` paths **after implementation**, for evidence | **0**: neither plan changed since (`20261126-2036-…`, `20261127-1139-…`) contains a risk tier | UNKNOWN (not assessed) | not applicable (not done before planning) |

- **Limitations:**
  - about 1.3 hours since EKS-77;
  - session `1956815c` started **before** EKS-77, so its loaded instructions predate the change;
  - "tasks requiring classification" cannot be enumerated from the logs.
- **Reproducibility:** the transcript parse (Bash `tool_use` matching `engineering-path:classify|eks_path.py … classify` after the EKS-77 timestamp) can be re-run.
- **Interpretation:** **no evidence yet that EKS-77 changed planning behaviour.** One post-implementation use is encouraging but not the intended use. The valid test is a **new** session (S0 noted this).

## 6. MS-3: verification executed vs CI activity

| Route | Finding | Label |
|---|---|---|
| **Local verification** | **725** Bash commands running tests (phpunit, artisan test, pest, pytest, vitest, npm test) since 2026-11-16, in **4** sessions (`1956815c`: 462 · `727bcd2f`: 181 · `09d87e52`: 81 · `7d2eabfc`: 1) | VERIFIED count |
| Test outcomes | not extracted (pass or fail per run) | UNKNOWN; would need tool-result parsing |
| Required vs executed | which verification each task *required* is not recorded in a comparable form | UNKNOWN |
| **CI activity** | only the 2026-11-16 push could have triggered workflows (architecture-ratchet only, per S0 §8). Run status is not visible offline | UNKNOWN |
| Gates bound to `main`/PRs | not triggered since `main` stood still (2026-08-05) | INFERRED from configuration (S0) |

- **Limitations:**
  - command counts include repeats and failing runs; they are **activity, not evidence of passing verification**;
  - sessions without test commands were not characterised (they may be research or document sessions).
- **Interpretation:**
  - local verification is **active and substantial**;
  - CI verification of this branch is **effectively absent**;
  - the baseline cannot yet say whether the *required* verification ran.

## 7. MS-4: Principal corrections (this EKS session only)

Each entry is classified **by judgement** [INFERRED]. Source: this session's conversation and session log `.claude/sessions/2026-11-27.md`.

| # | Correction | Who | Category |
|---|---|---|---|
| 1 | "when you finish EKS-59, then stop for the review" | Principal | scope |
| 2 | "eks is … not product specific … product specific should be in pks" | Principal | architectural drift |
| 3 | "docs is only for the documentation … build pks at root level" | Principal | architectural drift (placement) |
| 4 | R-101 edit rejected: "ACCEPTED" premature; R-40/A3 not addressed | Principal (via reviewer) | required decision |
| 5 | PBDIGIT-415 backfill recommendation withdrawn (D-331/D-160 missed) | reviewer, accepted | missing knowledge |
| 6 | EKS-59 voting risk inverted; found by the fresh reviewer, missed by self-audit | reviewer | verification |
| 7 | "you lost sight of the original objective" (fixing defects instead of making EKS function) | Principal (via reviewer) | misunderstood requirement |
| 8 | "do not build C-5 yet; requirements before names" | Principal (via reviewer) | required decision |
| 9 | DEC-1 edits rejected, then "continue" | Principal | **unclassifiable** (intent not stated) |

- **Limitations:**
  - one session of several;
  - categories assigned by the author, who is not independent;
  - relayed reviewer letters are counted when the Principal adopted them;
  - routine refinements (wording, ordering) were **not** counted, so "ordinary refinement" is under-recorded;
  - Session A's corrections were not assessed.
- **Reproducibility:** low (judgement). The list is reviewable against the session log.
- **Interpretation:** most corrections were **architectural drift, missing knowledge or decisions the agent should have surfaced**. These are the categories the Engineering Briefing targets [INFERRED].

## 8. MS-5a: duplicate capability implementations

| Capability | Implementations [VERIFIED] |
|---|---|
| LCOM4 | **3**: `scripts/lib/EngineeringKnowledge/Capabilities/Cohesion/Domain/Lcom4.php` · `scripts/observations/Lcom4Collector.php` · `scripts/observations/lcom4_collector.py` (plus the runner `lcom4-observer.php` and tests `tests/Unit/Lcom4CollectorTest.php`, `Lcom4VerificationSuiteTest.php`) |
| others | **UNKNOWN**: no systematic duplicate search was made (out of S1 scope) |

- **Reproducibility:** `git ls-files | grep -i lcom4`.
- **Interpretation:** this violates Phase-01 SC-2 ("zero capabilities with two implementations").

## 9. MS-5b: session context

| Item | Bytes [VERIFIED, measured now] |
|---|---|
| SessionStart output (`inject-context.sh`; the script only reads files) | **991,498** |
| of which `.claude/MEMORY.md` · `CONTEXT.md` · `CONTEXT-publicdigit.md` | 236,389 · 599,999 · 117,280 |
| Delivered to the model at session start | **about a 2 KB preview**, per the harness message seen in this session ("Output too large (935.8KB) … Preview (first 2KB)") |
| Always loaded by the harness | `CLAUDE.md` 18,644 + `.claude/CLAUDE.md` 37,791 |

- **Limitations:**
  - **delivered is not used**: whether the agent uses the 2 KB or the `CLAUDE.md` files in its decisions is UNKNOWN;
  - the size grows daily (about 936 KB this morning, 991 KB now).
- **Reproducibility:** `bash .claude/scripts/inject-context.sh | wc -c`; `wc -c` on the files.
- **Interpretation:** violates Phase-01 SC-5 ("operational from ≤3 documents in one session").

## 10. Evidence and limitations (summary)

- **Strongest:** MS-1 history, MS-5a, MS-5b (reproducible counts).
- **Medium:** MS-2, MS-3 counts (reproducible, but activity rather than outcome).
- **Weakest:** MS-4 (judgement, one session).

## 11. Reproducibility

Every count above has a stated command or source:
- transcripts under `~/.claude/projects/<repo>/` (MS-2, MS-3);
- the EKS-73 evidence files (MS-1);
- `git ls-files` (MS-5a);
- `wc -c` on the files and the hook output (MS-5b).

Re-running at a later HEAD gives the comparison point for S3.

## 12. Interpretation

**Today the engineering system:**
- verifies locally a lot;
- verifies through CI almost not at all;
- does not classify before planning yet;
- cannot deliver governing knowledge automatically;
- carries a duplicated measurement;
- dumps about 1 MB of context of which about 2 KB arrives.

These are the reference values the S3 slices will be judged against.

## 13. Explicit unknowns

- test outcomes;
- required-versus-executed verification;
- CI run status;
- classification correctness;
- Session A's corrections;
- other duplicates;
- whether delivered context is used;
- whether EKS-77 affects a **new** session.

## 14. Statement

This baseline makes **no claim of Engineering Briefing effectiveness**. No implementation, S2 or S3 work, push, fetch, deployment or production access took place.
