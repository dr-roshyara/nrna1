# EKS-102 — EKS–AI knowledge communication investigation: is package-dependent briefing sufficient for real PublicDigit work? (read-only; nothing is built)

- **Raised:** 2026-11-28.
- **Source:** the Principal's assessment "The missing piece may be the communication mechanism between EKS and the AI engineering agent" (2026-11-28, accepted). It proposes the five-function loop (delivery, request, resolution, feedback, governed evolution) and its ten questions, and says: "investigation, not the next feature to build".
- **Class:** investigation (read-only). **Not a capability story.** It is recorded as a backlog item because the repository rule requires discovered work to be tracked ("Discovered work never becomes a sentence in a reply"), not because anything is to be built.
- **Re-scoped (2026-11-28):** the Principal's "EKS–AI Knowledge Communication Investigation", prioritised over further EKS expansion, with the PublicDigit developer's experience as primary evidence:
  - GB-4 `MISSING_PACKAGE`;
  - the Forum gate skipped;
  - S-3 `UNRESOLVED_PATH` (cause verified: the product context schema has no Organisation context).
- **Status:** **DONE · CLOSED** (2026-11-28, by the Principal's act: "Authorise the CF-1 amendment, then close EKS-102"). The CF-1 amendment was made in proposal rev 3.1. **Closing record:** report rev 2.2 (`20261128-1300-…`) and the context-map proposal rev 3.1 (`20261128-1500-…`). **Carried forward, not done here:** the four contexts (apply after EKS-100 closes; Q-2, Q-6); the ARB question §3.7 (ready; **routing needs a separate Principal act**, Q-4); Q-3; Q-5; Q-7; CF-2 … CF-13 (not enacted). Next: EKS-101.

## Builds on (canonical discovery; not repeated)
- **EKS-76** (DONE, 2026-11-27): an operational-gap investigation over 39 session transcripts. Gaps OG-1 … OG-7. Root cause: "none is connected to the moment an agent decides". OG-6: "no feedback loop in use".
- **EKS-01** (BACKLOG): governed-knowledge distribution.
- **EKS-85 / EKS-97:** the L1 briefing instruction and the reminder hook, which postdate EKS-76.
- **EKS-99:** package supply (HELD).
- **EKS-100:** the observation; communication columns E-12 and P-6 added at `1daac8caa`.

## Purpose
Answer the Principal's ten questions with evidence. Separate **knowledge**, **delivery** and **communication** problems. Name the **smallest justified** change for a real PublicDigit commission, or "none". The answer feeds a later Principal decision.

## Non-goals
- No new interface (CLI, API, MCP), hook, script, binding or CLAUDE.md change.
- No implementation of any recommendation.
- No reopening of the methodology.

## Deliverables
1. An investigation report with evidence labels.
2. An independent read-only review, recorded verbatim.
3. Updates: the story, CONTEXT, the session log.
4. Stop at the Principal's decision.

## Outcome (2026-11-28)
- **Report:** `docs/eks/architecture/brainstorming/20261128-1300-eks-ai-communication-investigation.md` (`38b4f658b`).
- **Review (verbatim):** `20261128-1400-eks-102-independent-review.md`.
- **The diagnosis holds:** EKS is not the agent's knowledge channel; `--ref` is package-bound; no new capability is justified yet.
- **Corrections required:**
  - **CR-1:** five unmapped folders, including `Election`.
  - **CR-2, CR-3:** D-388 and D-405 were cited and misapplied: application fidelity, not retrieval.
  - **CR-4:** B threshold (a) is unmeasurable.
  - **CR-5:** E would erase the refusal record that EKS-100 E-4 and the EKS-99 hold depend on.
  - **CR-6:** process cost overstated.
  - **CR-7:** a Principal judgement was labelled [V].
- **No revision started** (stop per the commission). No implementation.

## Closure (2026-11-28; commission "EKS-102 Closure and PKS Context-Map Proposal")
- **Principal disposition: ACCEPT WITH CHANGES.**
  - **Accepted:** the diagnosis; correcting CR-1 … CR-17; a context-map **proposal only**.
  - **Not authorised:** applying the context map; changing A′; governed retrieval; MCP/API; packages; expanding EKS-99.
  - EKS-101 comes after closure.
- **Report revision 2:** same file. It carries CR-1 … CR-17 and a seven-category failure taxonomy. D-388/D-405 are reclassified as interpretation/application failures; the E recommendation is withdrawn; the threshold is removed.
- **Context-map proposal:** `docs/eks/architecture/brainstorming/20261128-1500-pks-context-map-correction-proposal.md`.
  - Four contexts proposed: identity, organisation, platform, reference geography.
  - Election left unmapped. *(EL-3, "decide the context model", was **withdrawn** in proposal rev 2 under CL-1: D-214 already ratified the model.)*.
  - Q-1 … Q-6 for the Principal.

## Closure history (2026-11-28)
| Step | Commit / record | Outcome |
|---|---|---|
| Report rev 2 + proposal rev 1 | `2ec6aa3e4` | closure review (CL) `20261128-1600-…`: report ACCEPT; proposal Election part returned |
| Report rev 2.1 + proposal rev 2 | `4abb63708` | second closure review (CM) `20261128-1700-…`: report ACCEPT; §2 ACCEPT; Election ACCEPT WITH CHANGES (CM-1 MAJOR) |
| Report rev 2.2 + proposal rev 3 | `c7a704089` | final closure review (CF) `20261128-1800-…`: report ACCEPT; §2 ACCEPT; Election ACCEPT WITH CHANGES (CF-1 MAJOR: live ballot store missing); bookkeeping incomplete |
| EKS-101 handover | `065711593` (plan §10) | ACCEPT |
| Bookkeeping | `ec68ea719` | session log, CONTEXT, index, this section; report status relabelled (CF-7) |
| CF-1 amendment + **closure** | proposal rev 3.1 (this commit) | the Principal: "Authorise the CF-1 amendment, then close EKS-102". **CLOSED** |

**Not enacted, awaiting the Principal:** CF-1 … CF-5 and CF-8 … CF-13 (content amendments to the proposal and report).
