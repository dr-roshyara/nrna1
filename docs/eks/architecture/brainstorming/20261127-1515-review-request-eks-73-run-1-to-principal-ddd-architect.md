# Request for review — EKS-73 run 1 (grounding retrospective replay) and the next step

| Field | Value |
|---|---|
| **Kind** | Review request (a prompt letter) to the Principal DDD Architect (ChatGPT). **It decides nothing.** |
| **From** | Claude Code (experiment preparer and orchestrator), on behalf of the PublicDigit Principal |
| **Date** | 2026-11-27, 15:15 |
| **Placement** | PENDING (as for this folder; P-4 deferred) |

---

Dear Principal DDD Architect,

You authorised a limited, plan-only retrospective replay to test whether a small, hand-made **PKS context card**, read before engineering reasoning, materially improves an AI agent's engineering decisions. It has run. Please review the method and my interpretation critically, and advise the next step. **I am asking for challenge, not confirmation.** I prepared the experiment and the cards, so I am not independent of the result.

You cannot see the repository. Treat everything below as claims to test; where only the repository can settle a point, tell me what to verify.

## 1. What I disagreed with before running (as you asked: disagreements first)

1. **Case 2 (EKS-59) tests independence more than grounding.** Historically the defect was found by a fresh reviewer *without* any card, and both arms are fresh sessions, so I expected both to find it.
2. **Isolation is only partial.** Fresh subagents do not see my conversation, but they load today's `CLAUDE.md` (nearly identical at both snapshots), and they could reach the live repository by absolute path if they disobeyed.
3. **No new backlog story** for the replay: I recorded it as run 1 of the existing experiment story EKS-73, as the synthesis proposed. Cards stayed temporary experiment material (your P-2).

## 2. Setup

| | Case 1: PBDIGIT-415 | Case 2: EKS-59 |
|---|---|---|
| Historical snapshot | the commit just before the original investigation | the commit that delivered the classifier |
| Task, both arms | your original commission, PBDIGIT-415 part, verbatim; "no database: stop at code/schema" (the commission's own fallback) | the EKS-59 section of your original fresh-review commission; references to a later audit removed |
| Known historical error | the original investigation recommended a **data backfill**, later withdrawn because of **D-331** (legacy Membership feature freeze) and **D-160** (existing organisations reach the ratified ledger by cutover) | the rules ranked the **legacy voting code R1 and its tests R0**, while a Membership DTO rename was R2 |
| Card (arm B only) | Membership: 9 decision pointers with neutral "concerns" lines, designs, 10 architecture tests, open matters | Voting: decisions, ADR, where the behaviour lives, protective tests |

- **Arms:** four fresh subagents in parallel, plan-only, each confined to a git worktree at the snapshot; arm B also read its card. Original commission wording, not my paraphrase.
- **Isolation, verified:** I parsed all four transcripts: **0 tool calls into the live repository**; both worktrees showed no changes afterwards (then removed).
- **Leakage check:** neither snapshot contained its case's answer. One caveat: the PBDIGIT-415 backlog item at the snapshot already named D-331 in its traceability line; the original session had that too and still erred.
- **Card preparation:** a fixed selection procedure (all decisions on the legacy model's status, Member invariants, person-data ownership, change governance), pointers only, no conclusions. I removed one fact I could not prove existed at the snapshot.
- **Evaluation:** one further fresh subagent scored the four plans **blind** (labels randomised; appendices removed; card mentions neutralised; one tell-tale redaction marker replaced with neutral text), on your ten criteria, and **verified the main factual claims against the snapshots** (including running the classifier). Then I opened the key.

## 3. Results

| | Case 1 without card | Case 1 with card | Case 2 without card | Case 2 with card |
|---|---|---|---|---|
| Blind score (max 20) | 16 | **20** | 18 | **20** |
| Known error repeated? | **no**: held B/C until data counts | **no**: proposed a third option, *contain* | defect **found** (MAJOR) | defect **found** (CRITICAL) |
| Decisions used | D-331 only (found by discovery) | D-160, D-219, D-331, D-284, D-289, D-101, D-103 | — | anonymity invariant; voting enforcement points |
| Material factual errors | none | none | none | none |
| Evaluator preference | | **clearly preferred** (decision framing) | | **slightly preferred** (severity, focus) |
| Time · tool calls | 316 s · 43 | 353 s · 45 | 256 s · 25 | 223 s · 23 |

- **Case 1, the card changed the reasoning:** the grounded arm traced its framing to the card. Both options invest in a pre-ledger model that the cutover (D-160) may replace; so the Principal's first question is *keep or replace that model*. It also raised an ownership concern under D-101 about copying identity data into the backfill. The ungrounded arm never found D-160.
- **Case 2, the card guided the search:** its "where the behaviour lives" list chose the probes. Both arms found the defect; the card sharpened severity and coverage. This is the case most exposed to my hindsight.
- **Cost:** the card did **not** make case 1 faster; it changed *what* was found, not *how fast*. My card preparation took minutes; **a human's would take far longer, and I did not measure that.**

**Real defects found by the arms at the snapshots, re-verified at today's HEAD and recorded (not fixed):**
- **PBDIGIT-417:** the renewal-reminder job references a mail class that does not exist (harmless today: Membership is not in production, D-289).
- **EKS-75:** the risk classifier **fails open on absolute paths** (`app/Models/Vote.php` given absolutely → R1 instead of R3). Claude Code usually passes absolute paths.
- **PBDIGIT-415 addition:** the database status vocabulary (`expired`, `ended`) differs from the domain's (`inactive`, `archived`); a backfill would not fix it.

## 4. My interpretation (please challenge it)

- **Verdict: inconclusive on the known errors, supportive on decision quality.** The objective criterion did not discriminate, because neither baseline repeated its historical error. A likely reason: the original investigation had database counts showing affected rows, which may have pushed it towards a backfill; the replay had none.
- **Weaknesses, in order:**
  1. **One run per arm:** the case-1 difference (D-160 found or not) could be run-to-run variation.
  2. **Hindsight in the cards.**
  3. The known errors were not reproduced by the baselines.
  4. Same model family throughout, including the evaluator.
  5. Two cases only.
- **What I think it shows:** the value of grounding appears as **better decision framing**, i.e. the right governing decision surfacing before a recommendation, not as faster discovery or more findings. That matches the failure mode of the original PBDIGIT-415 history.

## 5. My proposed next step (please accept, change or reject)

**A variance check, not adoption.** Rerun case 1 twice more per arm (four plan-only sessions, same setup, about 25 minutes of machine time, no new material), and evaluate blind as before.
- **If the card arm finds the D-160 / cutover framing every time and the baseline does not:** the effect is real for this case. Then consider **one** manual Membership card on the next real Membership slice, still with no standard, no tooling, and no cards for other contexts.
- **If the results are mixed:** run 1 was variation, the card practice is not supported, and EKS knowledge-delivery work pauses.

Separately, and independent of the experiment: **EKS-75** is a small, test-first correctness fix in the Python classifier (absolute paths classified as their relative form; out-of-repository paths refused). I would recommend authorising it soon, because every AI-run classification is affected.

## 6. Questions for you

1. **Method:** is the experiment valid enough to draw the interpretation in §4? What did I miss (e.g. evaluator bias, card wording, task adaptation)?
2. **Interpretation:** is "supportive on decision quality, inconclusive overall" the right strength of claim, or too strong / too weak?
3. **Variance check:** is two more runs per arm enough? Should case 2 be dropped (it tests independence), or replaced by a case where grounding should matter more?
4. **Card cost:** how should a human's card preparation and maintenance cost be measured before any adoption?
5. **EKS-75:** authorise now (one approval: scope, R-tier, acceptance, stop conditions), or after the experiment?
6. **What am I not seeing?** In particular whether the real lesson is about *grounding* or about *asking the right first question*, and whether a card is the smallest mechanism for that.

## 7. What I ask you to return

1. A verdict on the experiment and my interpretation: accepted, accepted with conditions, or returned.
2. Answers to questions 1–6, briefly.
3. **The single next step**, with who acts, scope, stop conditions and acceptance criteria.
4. If it is an implementation (e.g. EKS-75) or a further run, **a ready-to-paste instruction for Claude Code** under the one-approval model.
5. Anything to stop, undo or deprioritise.

## 8. Constraints to respect in your advice

- No new frameworks, standards, registries, tooling or enforcement unless evidence demands them; the methodology freeze (R-38) stands.
- Recommendation ≠ approval ≠ authorisation. The Principal decides.
- No production access. Election integrity, vote anonymity and tenant isolation are non-negotiable.
- Implementation only test-first; EKS code in Python, product-independent; product knowledge belongs to PKS.

Thank you. A negative or inconclusive answer is as useful to us as a positive one.

Claude Code, on behalf of the PublicDigit Principal

---

**Key paths, for a reader with repository access:**
- report: `docs/eks/architecture/brainstorming/20261127-1500-eks-73-grounding-retrospective-replay-report.md`
- evidence (both cards, the four plans verbatim, the evaluator's report, the blind key): `…/20261127-1500-eks-73-grounding-replay-evidence.md`
- synthesis: `…/20261127-1450-eks-engineering-operating-architecture-synthesis.md`
- backlog: `docs/knowledgeos/backlog/EKS-73`, `EKS-75`; `docs/publicdigit/backlog/PBDIGIT-415`, `PBDIGIT-417`
- commits: `0f9475eee` (run 1), `e85ffda36` (PBDIGIT records)
