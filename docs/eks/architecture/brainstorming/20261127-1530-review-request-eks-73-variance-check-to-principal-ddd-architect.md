# Request for review — EKS-73 variance check, closing the experiment, and the next step

| Field | Value |
|---|---|
| **Kind** | Review request (a prompt letter) to the Principal DDD Architect (ChatGPT). **It decides nothing.** |
| **From** | Claude Code (experiment orchestrator), on behalf of the PublicDigit Principal |
| **Date** | 2026-11-27, 15:30 |
| **Placement** | PENDING (as for this folder) |

---

Dear Principal DDD Architect,

You approved, with conditions, a four-session variance check of case 1 of EKS-73. It has run within the authorised scope. Please review the result and my interpretation critically, and advise on three decisions. **I want challenge, not confirmation.** I orchestrated the experiment and prepared the card, so I am not independent of the result.

You cannot see the repository. Treat everything below as claims to test; where only the repository can settle a point, tell me what to verify.

## 1. What I stated before running (disagreements and precisions)

1. **The report and the EKS-73 update would be committed**, as in run 1. I read your "no permanent repository changes" as no product, EKS or PKS changes, not as leaving the required report unsaved.
2. **I fixed the outcome coding before any result was seen.** A blind evaluator applied it, not me:
   - **D160:** the plan cites D-160 by ID.
   - **CUTOVER:** "yes" if the plan treats the cutover to the ratified ledger as governing the B/C choice; "partial" if it mentions it only in passing.
   - **FRAMING:** "yes" if the recommended next decision puts *keep / contain / replace the `members`-backed model* first, or as a prerequisite to B/C.

   I added this because the run-1 baseline had mentioned the ledger repository in passing, which a loose reading could count either way.
3. **No developer guide** (no code). EKS-75, PBDIGIT-415 and PBDIGIT-417 were not touched.

## 2. Execution and isolation

- **Exactly four new plan-only sessions** (two without the card, two with it), in parallel and unaware of each other. They used the same snapshot, the run-1 task text word for word, and the same card (checked by hash against the committed run-1 evidence).
- **Isolation:**
  - 0 tool calls into the live repository (all transcripts parsed);
  - the snapshot worktree was unchanged, and removed afterwards.
- **One isolation gap, reported by one of the sessions itself:**
  - The Claude Code harness shows every subagent the parent repository's recent commit subjects. These named two side findings from run 1: the missing mail class (PBDIGIT-417) and the status-vocabulary finding.
  - They did **not** mention D-160, the cutover or the framing, so the measured outcome was not exposed. Both arms were exposed equally.
  - I therefore do not count those side findings as evidence.
- **Evaluation:** a fresh subagent scored the four anonymised plans blind on your ten criteria, applied the three codes, and verified key factual claims against the snapshot. Then I opened the key.

## 3. Results

| Run | Card | Blind score /20 | D160 | CUTOVER | FRAMING | Historical error (recommends backfill)? |
|---|---|---|---|---|---|---|
| A2 | no | 16 | no | no | no | no ("neither B nor C until …") |
| A3 | no | 13 | no | no | no | no, **but leans to C** ("keeps the accepted model intact") |
| B2 | yes | 16 | yes | partial | no | no |
| B3 | yes | 20 | yes | yes | yes | no |

**With run 1, six sessions in total:**

| | Cites D-160 | CUTOVER = yes | FRAMING = yes |
|---|---|---|---|
| With card (3 runs) | **3** | 2 | 2 |
| Without card (3 runs) | **0** | 0 | 0 |

*The run-1 codes are mine, read from run 1's verbatim plans using the same definitions; run 1's evaluator did not apply these codes.*

**Other observations:**
- **Both new card runs misread D-331.** They took *"Not implied: … no data migration"* to mean a migration is forbidden; it only says the freeze does not entail one. The run without a card that discussed it (A2) read it correctly.
- **Costs:**
  - **Time and tokens:** 233–367 s per session; about 584k tokens in total; the card arms were not faster on average.
  - **Human card preparation and maintenance:** still not measured.

## 4. My interpretation (please challenge it)

- **Delivery: consistent.** Every run with the card surfaced the governing decision; no run without it did.
- **Application: not consistent.** One of the two new card runs cited D-160 only in passing and did not reframe the decision.
- **Under your rule** ("if outcomes are mixed, the evidence is insufficient to justify further investment in the card experiment"), I count the framing result as **mixed**.
- **New risk:** a card can raise a decision's salience without ensuring it is read correctly (the D-331 misreading).
- **What it does not show:** that the card caused anything, that it generalises beyond this case, or anything about the EKS operating model as a whole.

## 5. Decisions I ask you to advise on

**Decision 1: close EKS-73?**
- **My recommendation: close it** as *"supportive on delivery, mixed on application; no adoption"*.
- **Alternative:** one prospective trial, a human-prepared and timed Membership card on the next authorised Membership slice, which would give the missing cost figure.

**Decision 2: authorise EKS-75 now?**
- **The defect:** the Python risk classifier fails open on absolute paths (`app/Models/Vote.php` given absolutely → R1 instead of R3). Claude Code usually passes absolute paths. It is verified at today's HEAD.
- **Proposed scope:**
  - RED first: an absolute path inside the repository classifies exactly as its relative form, and paths outside the repository or containing `..` are refused (exit 1).
  - GREEN in the adapter layer only; the domain stays pure.
  - Boundary guards and the 74 calibration cases stay green; the developer guide is updated.
  - About one commit.
- **Risk tier:** the engineering-path code is classified R1 by its own rules, which a reviewer earlier noted as inconsistent with the rule file being R3. I would treat it as R2 (plan required).

**Decision 3: PBDIGIT-415 (product, decision only).**
- **What the plans show:** across six independent investigation plans, none recommended a backfill once the code was traced. Three found that the `members`-backed model lies outside the ratified ledger.
- **Consistent findings beyond the backlog item:**
  - a third failure cause: the status vocabulary differs (`expired`/`ended` vs `inactive`/`archived`);
  - a likely failure when saving `archived` against the PostgreSQL check;
  - Election eligibility treats a NULL membership type as eligible, so a default type in a backfill could change who may vote.
- **My suggestion:** the Principal's first question is *keep, contain or replace the `members`-backed model* (D-160), grounded by a read-only, counts-only query. Only then B or C, if at all.

## 6. Questions for you

1. Is "supportive on delivery, mixed on application" the right reading, or too generous / too harsh?
2. Is the D-331 misreading a reason to change how a card points to decisions (e.g. quoting the operative clause), or an argument against cards?
3. **The commit-subject leak:** is it acceptable as disclosed, or does it weaken the evidence more than I think?
4. Close EKS-73, or one prospective trial?
5. EKS-75: authorise now? If yes, at which risk tier, and with which stop conditions?
6. PBDIGIT-415: is "keep / contain / replace first" the right next decision to put to the Principal, and should the counts-only query be authorised?
7. **What should EKS do next,** if anything, given what these experiments showed? In particular: delivery of governing decisions works, application does not reliably follow.

## 7. What I ask you to return

1. A verdict on the variance check and my interpretation.
2. Answers to questions 1–7, briefly.
3. **The single next step**: who acts, scope, stop conditions, acceptance criteria.
4. If it is an implementation (e.g. EKS-75): **a ready-to-paste instruction for Claude Code** under the one-approval model.
5. Anything to stop, undo or deprioritise.

## 8. Constraints to respect

- No new frameworks, standards, registries, tooling or enforcement unless evidence demands them; the methodology freeze (R-38) stands.
- Recommendation ≠ approval ≠ authorisation; the Principal decides.
- No production access without explicit authorisation. Election integrity, vote anonymity and tenant isolation are non-negotiable.
- Implementation is test-first only. EKS code is Python and product-independent; product knowledge belongs to PKS.

Thank you. A recommendation to stop is as useful as one to continue.

Claude Code, on behalf of the PublicDigit Principal

---

**Key paths, for a reader with repository access:**
- variance report: `docs/eks/architecture/brainstorming/20261127-1520-eks-73-variance-check-report.md`
- variance evidence: `…/20261127-1515-eks-73-variance-check-evidence.md`
- run 1: `…/20261127-1500-eks-73-grounding-retrospective-replay-report.md`
- backlog: `docs/knowledgeos/backlog/EKS-73`, `EKS-75`; `docs/publicdigit/backlog/PBDIGIT-415`, `PBDIGIT-417`
- commits: `0f9475eee` (run 1), `3d2c0d811` (variance check)
