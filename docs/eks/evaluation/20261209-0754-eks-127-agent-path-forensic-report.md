# EKS-127 — Does AI engineering work pass through EKS? Forensic report (curator, verbatim)

Recorded under EKS-127, the Principal's decision of 2026-12-09 (G-3 decision record §12), as a G-3 record at the Q-7 interim location (§7). Verbatim, not rewritten; sha256 of the text below: `f7e824cff885641e3d0d9469a2de07313b11f984f4b006589c18417b5a9d5c01`. Written by the EKS curator (an interested party). The ID "EKS-119" in its source commission was already taken; the decision record names corrections in §12.

---

# Does the AI engineering work pass through EKS? Forensic report (read-only)

**Commission:** the Principal Reviewer's "Forensic investigation: why is EKS not supporting PublicDigit engineering?" plus its "Communication First" amendment, relayed by the Principal on 2026-12-09.
**Investigator:** the EKS session. It is the curator and the implementer of slices 1–2, so it is an interested party. Same model family as Session A.
**Mode:** read-only; no commits.
**Labels:** [V] verified here (the method is given) · [R] reported · [I] interpretation · [H] hypothesis · [Rec] recommendation · [Q] a question for the Principal.

---

## 1. Executive diagnosis

**AI work passes through EKS at one gate only: when a plan is written. Everything after that gate works without reaching EKS.** When work does pass the gate, EKS→agent delivery demonstrably works. What fails there is the content. Beyond the gate, EKS is not on the path at all, and there is no return path from the agent back to EKS.

| Stage | Passes through EKS? | Evidence |
|---|---|---|
| Plan written | **Yes, by instruction and reminder** | [V] **34 of 40** plans committed since 27 Nov carry an `Engineering briefing:` line (`git ls-files docs/plans/2026112[7-9]* 202611[3]* 202612*`, grep). **8** of them record a delivered briefing. |
| Design decisions | **Delivered, but no influence demonstrated** | [V] Steps 6–8 plan l.17: "none is an S-5 Steps 6–8 decision". [R] Session A: "a cross-check … not a source of design". |
| Slice implementation | **No** | [V] 177 PBDIGIT-433 commit subjects since 27 Nov. [R] Session A: "No per-slice briefings". The rule asks "per plan, not per slice". |
| Tests and verification | **No** | [R] Session A and the reviewer relied on their own test runs. |
| Independent review | **No** | [R] Step 9 reviewer: "I never ran npm run eks:briefing … this was a read-only review". |
| Feedback to EKS/PKS | **No interface exists** | [V] The observation log records only `prepared` and `output_failed` events (`briefing_cli.py` l.270, 365, 433). `agent_use` is a constant "not observed". |

**The earliest point of failure is different on the two branches:**
- **(a) Where a briefing was delivered (Steps 6–8):** the failure is **K, knowledge**. The agent received the briefing, read it, compared 30 item IDs against its task and correctly judged them irrelevant. That is evidence of delivery and understanding. It is not evidence of a communication failure.
- **(b) Everywhere else:** the failure is **I, integration**. EKS is never invoked, so neither delivery nor relevance is ever tested.
- **(c) On both branches:** **O, observability, and F, feedback** are absent by design.

## 2. The actual communication mechanism

All of the following is [V] from `.claude/settings.json`, `CLAUDE.md`, `adapters/briefing_cli.py`, `adapters/briefing_reminder.py` and `developer_guide/eks_briefing/04_agent_integration.md`.

```
CLAUDE.md text (in every session's context at start)  ──"obtain a briefing before planning"──┐
PreToolUse hook on ExitPlanMode|Write of a plan → eks_path.py briefing-reminder              │  TRIGGER (instruction + reminder;
     (additionalContext text if the plan lacks a briefing line; never blocks)                │   push of a reminder, not knowledge)
                                                                                             ▼
AGENT runs  npm run eks:briefing -- --package … --path … --task "…"   (Bash tool)            PULL, agent-initiated
     │   EKS = deterministic CLI; reads the pinned package at HEAD                             
     ▼
stdout (Markdown briefing) ──► the agent's tool result = the agent's working context        DELIVERY (works by construction
     │                                                                                         of the harness, for that session)
     └──► briefing.jsonl ← one "prepared" line (git-ignored; agent_use "not observed")       OBSERVATION (preparation only)
AGENT copies the "EKS contribution record" into the plan (free text)                          RESPONSE (manual, uncorrelated text)
     ✗ nothing flows back to EKS: no ack, no "used/unused" event, no correlation to the briefing_id
```

**Which communication model is implemented (amendment §2 and commission §5):**
- **Model A, document delivery, at plan time:** implemented. The agent pulls the briefing and it arrives in its own context.
- **Model B, context injection:** absent for knowledge. The SessionStart hook injects index pointers, and the plan hook injects only a reminder.
- **Model C, on-demand retrieval:** technically available, since the agent can run the CLI at any time. It is used nowhere outside plans, because the rule and the hook apply only to plans.
- **Model D, continuous assistance:** absent.

**Subagents.** [R] The Step 9 reviewer had the rule in its context and judged correctly that it did not apply to a read-only review. [I] So the rule worked as written. The rule's scope is the integration gap.

## 3. "Hello World" (Communication First): agreed in part

| Capability (amendment §5) | Status today | Evidence |
|---|---|---|
| A. Transport EKS→agent | **Works**, by pull | [V] the stdout of a Bash tool call is the agent's tool result. The plans quote item IDs that exist only in the briefing output (e.g. the Steps 6–8 plan lists D-75…D-452 and "10 by reference"). |
| B. Addressing a running agent | **Not possible from EKS** | [V] EKS is a CLI, not a service. Push into a running session exists only through the harness's hooks, and SendMessage between sessions is a harness feature, not EKS. |
| C. Payload delivery | **Works** (as for A) | |
| D. Acknowledgement and response | **Absent** | [V] there is no command or event for an agent to answer EKS. |
| E. Correlation and observability | **Absent** | [V] the plan's text cites the `briefing_id`, but nothing machine-checks it against the log, and the log is git-ignored. |
| F. Interpretation and application | **Shown once** (an irrelevance judgment) | [V] Steps 6–8 plan l.17 |
| G. Authority and provenance | **Delivered** | [V] item authority labels, plus the slice 1–2 pinned sources and execution identity |

**Where I agree:** prove the round trip before any knowledge or pilot work, and keep transport, context, understanding and application separate. This is correct and cheap.

**Where I disagree, on three points:**
1. **"EKS sends a message to an active agent" assumes EKS is an actor.** It is a deterministic tool, which is the ADR's design. In this harness only the agent or a hook can put text into an agent's context. The Hello World should therefore test the **real path**: trigger, then agent pull, then delivery, then a **correlated agent response back to EKS**.
2. **The forward half of the Hello World is already evidenced by real runs.** It does not need a new milestone. The missing half is **D and E, the return path**. That is the only part a Hello World would newly prove.
3. **"Communication first" is not the earliest observed failure.** On the one occasion where knowledge reached an agent, communication succeeded and the content failed (K). Elsewhere the agent never called EKS (I). A Hello World cannot detect I, because the test itself invokes EKS. So it is necessary but not sufficient, and it should not be sold as the first root-cause fix.

**Minimum Hello World contract (design only, not implemented):** EKS issues a briefing carrying `briefing_id` and a nonce test value. The agent returns `{briefing_id, nonce, items_used[], items_unused[], gaps[]}` through a defined command, e.g. `eks:ack`. EKS correlates the response to its `prepared` line and records `acknowledged`, or `timed_out` after a set interval, with a `duplicate` flag on repeats. An independent verifier compares the nonce, the IDs and the log. [I] A pre-written or copied answer is detectable only if the nonce is fresh per run and the verifier reads the agent's transcript. [V] The transcripts exist as local JSONL. This confers no product authority.

## 4. Root-cause register

| # | Finding | Class | Severity | Confidence | Competing explanation | What would falsify it |
|---|---|---|---|---|---|---|
| RC-1 | The package lacks the task's own decisions | **K** | High | High ([V] Steps 6–8 l.17; E-6 15/29 [R]) | The agent missed relevant items | A reviewer finds a package item that decided a Steps 6–8 question |
| RC-2 | EKS is invoked only at plan time; slices, tests and reviews never pass through it | **I** | High | High ([V] rule text, hook scope, 177 commits; [R] Session A) | Plan-time is enough if the plan carries the knowledge | A slice decision whose missing knowledge was in the package |
| RC-3 | The unit of knowledge is the context package, but the work's unit is the task (S-5 decisions D-455… live in the plan and register, not in the package) | **A/K** | High | Medium [I] | PKS could include task decisions in the context package | A curated context package covering S-5 Step 9 that Session A finds decisive |
| RC-4 | There is no return path or correlation agent→EKS | **O/F** | Medium | High [V] | The plan text is a sufficient response | — (structural) |
| RC-5 | Routing by `--path` to one context; refusals for unmapped or multi-context paths (13/33) | **R** | Medium | High [V] | The refusals are correct behaviour (no package exists) | — |
| RC-6 | Session A's own governing records already do EKS's job for its tasks (plan + decision register + reviews) | **A** [H] | High, if true | Medium | EKS adds value in contexts whose records are less complete | A task where the briefing surfaces a decision missing from the plan's citations |

[I] RC-1 and RC-3 share one symptom, Steps 6–8. RC-3 is the *cause* of RC-1 at the model level, not an independent second proof.

**RC-6 is the uncomfortable hypothesis.** For PublicDigit, the task's plan, with its cited D-rows, *is* the task-specific knowledge view. EKS duplicates it at a coarser grain. If this is true, EKS's value lies in contexts or sessions without such a disciplined record, not in Session A.

## 5. Target architecture options (recommendations, not decisions)

- **T1, keep pull; add a return path; make the plan the knowledge view.**
  - PKS keeps context-level authority.
  - The briefing is generated from the **plan's own cited records**, plus the context package, for the dependencies.
  - The agent acknowledges through `eks:ack` (§3).
  - *Cheapest. Directly addresses RC-3, RC-4 and RC-6.*
- **T2, on-demand retrieval during slices.**
  - The agent queries EKS by decision ID or question at slice and review time, and each answer is logged and correlated.
  - *Addresses RC-2, but costs more, and is noise-prone without RC-1 fixed.*
- **What stays unchanged:** the PKS/EKS ownership split, the deterministic and pinned briefing (slices 1–2), and authority travelling with the task.
- **What needs reconsideration:** whether the unit of a package is the context or the task (RC-3).

## 6. Minimal validation experiment (distinguishes K / R / C / consumption / implementation)

1. **Hello World return-path test** on a throwaway task, in an isolated session: nonce correlated → C proven or refuted. *(Needs implementation authority for `eks:ack`.)*
2. **Reverse test on existing evidence (read-only, can run today):**
   - For the S-5 Steps 6–8 plan, list the D-rows it cites and check whether any appear in the Organisation package. **None → RC-1 confirmed.**
   - Then check whether the plan's own citations would have been a complete briefing. **Yes → RC-6 supported.**
3. **Only then** the real-task pilot already designed (decision record §11), with the baseline and attribution safeguards.

The failure criteria and attribution rules are as in the value pack §6. A delivered briefing alone is not success.

## 7. Questions for the Principal

- **Q1. ID.** "EKS-119" is already in use (the SessionStart hook repair, commits `eccfbb8aa`… and `0efe218c3`). This investigation needs a new ID. I have not invented one.
- **Q2.** Authorise the read-only reverse test (§6.2)? It needs no implementation and can run now.
- **Q3.** Is RC-6 acceptable as an outcome? That is, for Session A, the plan is the knowledge view and EKS adds nothing. If so, park EKS for PublicDigit, or redirect it to T1.
- **Q4.** Authorise the return-path Hello World (§3, §6.1)? It needs implementation authority. Recommended only if T1 or T2 is to be pursued.

**Not done:** no commits, no code, no ADR, PKS or Session A change, and no live Hello World, because it requires a new command.

**End of forensic report**
