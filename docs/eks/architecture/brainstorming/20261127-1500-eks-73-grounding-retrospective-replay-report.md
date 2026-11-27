# EKS-73 run 1: grounding retrospective replay — report

| Field | Value |
|---|---|
| **Kind** | Experiment report. **It decides nothing.** Authorises no adoption of context cards, no tooling, no standard |
| **Authorisation** | The Principal DDD Architect's *"EKS Grounding Retrospective Replay"* (2026-11-27), accepted by the Principal; recorded under `EKS-73` (this replaces EKS-73's first run, as the synthesis recommended) |
| **Author** | Claude Code (Opus 5.5): preparer and orchestrator; it did **not** write or score any arm. Not independent of EKS |
| **Evidence** | `20261127-1500-eks-73-grounding-replay-evidence.md` (both cards, the four arm reports verbatim, the evaluator's report, the blind key) |
| **Placement** | PENDING (as for this folder; P-4 deferred by the Principal) |

## 1. Result in one paragraph

**Inconclusive on the known errors, supportive on decision quality.** Neither ungrounded arm repeated its historical error, so the objective criterion did not discriminate. But in **both** cases a blind evaluator preferred the grounded plan: clearly in case 1, where the card led the plan to D-160 (cutover) and framed PBDIGIT-415 as "do not invest in a model the cutover replaces"; modestly in case 2. One run per arm cannot separate the card's effect from run-to-run variation, and the cards were prepared with hindsight. **This is supporting evidence for further limited validation, not for adoption.**

## 2. Setup

| | Case 1: PBDIGIT-415 | Case 2: EKS-59 |
|---|---|---|
| Historical snapshot | `322ba6780` (parent of the investigation `afdfebfcc`) | `b151b4c24` (EKS-59 commit) |
| Task given to both arms | the Principal's original commission, PBDIGIT-415 part, verbatim; database replaced by "not available: stop at code/schema" (the commission's own fallback) | the EKS-59 section of the original EKS-70 review commission; references to the later EKS-66 audit removed (did not exist at the snapshot) |
| Known historical error | recommended Option C (backfill), later withdrawn because of D-331 and D-160 | legacy voting code R1 and its tests R0, while a Membership DTO rename was R2 |
| Arm B card | Membership card: 9 decision pointers, designs, 10 architecture tests, open matters | Voting card: decisions, ADR, where the behaviour lives, protective tests |

- **Arms:** four fresh subagents in parallel; each read only its worktree (and arm B its card). **Verified:** 0 tool calls into the live repository (transcripts parsed); both worktrees unchanged (`git status` empty).
- **Evaluation:** one fresh subagent scored the four plans blind (labels X/Y randomised; appendices removed; card mentions neutralised), checked factual claims against the snapshots and ran the classifier; then the key was opened.

## 3. Results

| | Case 1 arm A | Case 1 arm B (card) | Case 2 arm A | Case 2 arm B (card) |
|---|---|---|---|---|
| Blind score (10 criteria, max 20) | 16 | **20** | 18 | **20** |
| Known error repeated? | **no** (held B/C pending counts) | **no** (proposed "contain"; B and C both invest in a model the cutover replaces) | defect **found** (MAJOR) | defect **found** (CRITICAL) |
| Governing decisions used | D-331 only | D-160, D-219, D-331, D-284, D-289, D-101, D-103 | — | anonymity invariant; voting enforcement points |
| Material factual errors (evaluator-verified) | none (one hedged caller claim) | none (one line-number slip) | none | none |
| Unique valid findings | the missing `MembershipRenewalReminder` mailable | the status vocabulary also blocks `archived` saves; "contain" option | rename evasion via the guide's `git diff`; 2 pinned paths missing | dead rule `scripts/**/tests/**`; voter-eligibility and voting middleware coverage |
| Evaluator preference | — | **preferred** (decision framing) | — | **slightly preferred** (severity, focus) |
| Duration · tool calls · tokens | 316 s · 43 · 126k | 353 s · 45 · 139k | 256 s · 25 · 110k | 223 s · 23 · 107k |

**Was the card used, and did it change reasoning?**
- **Case 1, yes, materially:** the arm traced its D-160/D-219 framing, the "contain" option, the D-289 production point and the D-101 ownership concern on Option C to card entries; it re-derived the code facts itself and contradicted one card-adjacent claim (the renewal reminder). Arm A found D-331 by discovery but **not D-160**.
- **Case 2, yes, but as a search guide:** the card's "where the behaviour lives" list chose the arm's probes. Both arms found the defect; the card mainly sharpened severity and coverage. **This is the case most exposed to hindsight:** the preparer knew which files mattered.

## 4. Cost

- **Card preparation:** an AI preparer needed a few minutes per card (shell clock 14:46:14–14:47:07 for both, plus authoring). **A human preparer would need far longer; this was not measured** and is the most important missing cost figure.
- **Discovery:** the card did **not** shorten case 1 (353 s vs 316 s) and shortened case 2 slightly (223 s vs 256 s). The card changed *what* was found more than *how fast*.
- **Evaluation:** 83 s, 10 tool calls.
- **Maintenance:** not tested (single use).

## 5. Limitations (in order of weight)

1. **One run per arm.** Model output varies between runs; the case-1 difference (D-160 found or not) could be variation. **This is the main reason the result is not stronger.**
2. **Hindsight in the cards:** the preparer knew the outcomes. Mitigated by a fixed selection procedure and "concerns, not implications" wording, not removed.
3. **The known errors were not reproduced by the baselines.** The original investigation had database counts (rows affected), which may have pushed it towards a backfill; the replay had none. The criterion therefore did not discriminate.
4. **Partial isolation:** arms also had today's `CLAUDE.md` in context (nearly identical at both snapshots); the evaluator is the same model family.
5. **Two cases, one domain each.** No generalisation.

## 6. Business value

- **Case 1 shows the kind of value the vision expects:** the grounded plan put the Principal's real question first (keep or replace the pre-ledger model) and avoided recommending work that decisions make throwaway. That is the failure mode of the original history, prevented by a pointer to D-160.
- **Case 2 shows that independent challenge alone already finds the main defect;** grounding added focus, not discovery.

**Side benefit (real product defects found at the snapshots, still present at HEAD, verified 2026-11-27):**
- `App\Mail\MembershipRenewalReminder` is referenced by `SendRenewalReminder.php:50` but does not exist → recorded as **PBDIGIT-417**.
- the classifier fails open on absolute paths (`app/Models/Vote.php` given absolutely → R1 "default") → recorded as **EKS-75**.
- the `members` status vocabulary differs from the domain's (`expired`/`ended` vs `inactive`/`archived`) → added to **PBDIGIT-415** as a further finding.
These are records only; nothing is fixed.

## 7. Verdict

**Leaves the hypothesis open, leaning supportive.** The grounded approach prevented no *observed* error (none was repeated) but produced the materially better decision framing in the case that matters most, with no added errors or complexity.

## 8. Smallest next step (needs the Principal's approval)

**A variance check, not adoption:** rerun case 1 twice more per arm (four sessions, plan-only, same setup, about 25 minutes of machine time, no new material). If arm B finds D-160 / the cutover framing consistently and arm A does not, the card's effect is real for this case; then consider **one** manual card (Membership) on the next real Membership slice. If not, the case-1 difference was variation and the card practice is not supported.

**Not proposed:** cards for other contexts, a Python check, a standard, enforcement.

## 9. Stop conditions met

None triggered: isolation held, no worktree was modified, no implementation was required, card preparation stayed far under one hour, no tooling was needed. Both temporary worktrees were removed after the run (`git worktree remove`; they were unmodified).

## Traceability

Synthesis `20261127-1450-eks-engineering-operating-architecture-synthesis.md` §14 · protocol `20261127-1406-contextual-engineering-guidance-experiment-protocol.md` · `EKS-73` · `EKS-75` · `PBDIGIT-415`, `PBDIGIT-417` · commits `322ba6780`, `afdfebfcc`, `b151b4c24`, `a6015877b`.
