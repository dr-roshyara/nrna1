# Project tooling and loaded context in the research lane: evidence and options

| Field | Value |
|---|---|
| Status | **The Governance Engineer's analysis**, commissioned by the Principal on 2026-11-28 ("I follow the recommendation of the chatgpt"; commission "EKS Research-Lane Impact and Review-Quality Analysis"). **Analysis and recommendation only; nothing changed.** It is the prioritised part of the review-quality analysis authorised 2026-11-01; the rest of that analysis (detection against treatment, severity, unresolved findings) remains pending |
| Evidence | `.claude/settings.json` (hooks); `.claude/agents/kos-lane-reviewer.md`, `kos-theory-reviewer.md`; reviewer reports in `06-theory/manuscript/review/` (searched by name, file by file); settlements; the Professor's session output as pasted by the Principal; commit output in this session |
| Labels | **[V]** verified in a file or a recorded output · **[I]** interpretation · **[U]** not established |

## 0. Correction to the commission's premise

The commission speaks of "the Professor's report". **There is no separate Professor report on EKS.** The Professor-side evidence below comes from its recorded outputs: the stop reminders printed in its session output, and its settlements. No self-assessment by the Professor is used.

## 1. Consolidated evidence

| # | Observation | Evidence | Label |
|---|---|---|---|
| E1 | 16 project hooks run in every session of this repository: guards and reminders on Write/Edit, a Bash safety check, session-start context injection, and four Stop reminders (session log, developer guide, development status, PublicDigit TODO) | `.claude/settings.json` | [V] |
| E2 | On every lane commit, the design-system gate reports "No staged files match" and the test-presence observation reports "no production behavior changed", appending to a tracked file that stays uncommitted | commit output in this session (every commit since 2026-11-03) | [V] |
| E3 | The Professor's session prints "Developer Guide (Definition of Done) … no matching developer_guide/ update: knowledgeos" and "CONTEXT.md not updated today" at its stops | Professor output pasted by the Principal (2026-11-27, 2026-11-28) | [V] (as printed) |
| E4 | **The reviewers' sessions carry both CLAUDE.md files, a git-status snapshot and recent commit subjects** | REPORT-A and REPORT-B of `CONSOLIDATION-S0131-S0150` (disclosures, L5); C78 W ("My session context … contains the repository's CLAUDE.md … I did not use it", L53) | [V] |
| E5 | **A reviewer started with a system prompt for a different task** ("an EKS/PKS research review") and followed the commission instead | REPORT-A, S0131–S0150, L5; matches `kos-theory-reviewer.md` ("Independent, read-only research reviewer for KnowledgeOS/EKS/PKS research documents") | [V] |
| E6 | **The git-status snapshot named files under `00-access/`** in a planted-gap consolidation; the reviewer did not open them | `CONSOLIDATION-S0328-S0352/PLANTED-GAP-RESULT.md` L18 | [V] |
| E7 | **CLAUDE.md content entered the theory once:** a draft (C47) cited CLAUDE.md for "orthogonal, necessary and sufficient" as the book's test; the book marks that form INVALID (CON-0009). Caught by W-02, withdrawn at settlement | C47 REVIEW-REPORT L10, L21; C48 REVIEW-REPORT L87 | [V] |
| E8 | **A reviewer used a CLAUDE.md rule as evidence** ("seen in my context, not a named source") | C7 REVIEW-REPORT L29 | [V] |
| E9 | **The methodology freeze shaped a research decision:** the Professor declined to extend K3 (Ch. 0–1 summaries) "under the methodology freeze" | `CONSOLIDATION-S0403-S0427/SETTLEMENT.md` L39 | [V] |
| E10 | A reviewer raised excluding theory content because of the estate's freeze as a Principal's matter | C84 REVIEW-REPORT L77 | [V] |
| E11 | Whether the session-start injection (MEMORY, CONTEXT, plans; about 1 MB) reaches reviewer sub-sessions | no reviewer disclosure mentions it; they mention CLAUDE.md, git status and commits only | **[U]**; [I] probably not |

## 2. Review quality: blind review and the planted-gap test

- **Demonstrable [V]:**
  - reviewers receive project instructions and repository state they were not commissioned to see (E4–E6);
  - that content has entered drafts and reviews, and was then caught (E7, E8);
  - a project rule changed a research decision (E9).
- **Plausible, not demonstrated [I]:**
  - **Planted-gap blindness.** Git status and commit subjects could signal a test.
    - Mitigated so far: commit subjects are neutral by rule, and the key is kept outside the repository until scoring.
    - Exposed: modified or untracked files in `00-access/` appear by name (E6).
    - [V] No score so far has been shown to be affected. Reviewers report not opening such files.
  - **Systematic bias:** project vocabulary ("orthogonal, necessary, sufficient", DDD house rules) could steer readings toward the estate's conventions. One instance is caught (E7). Its frequency is unknown.
- **Cannot be established now [U]:** how often uncaught influence occurred. The reviewers' disclosures are self-reports, and only a few name their context at all.

## 3. Mechanism by mechanism, for the research lane

| Mechanism | Intended value | Observed effect in the lane | Assessment |
|---|---|---|---|
| Session-start context injection | project orientation | some orientation after compaction (GE); mostly PublicDigit content | **mixed**; large, mostly irrelevant |
| CLAUDE.md auto-loading (main and reviewer sessions) | project rules everywhere | E4, E7–E10 | **the main risk to independence and blindness** |
| Git-status and commit snapshot in context | orientation | E4, E6 | **risk to the planted-gap test** |
| Developer-guide reminder (Stop) | dev guides for code | fires on research documents (E3) | **not applicable; noise** |
| CONTEXT, status and TODO sync reminders (Stop) | PublicDigit state | fires in research sessions (E3) | **not applicable; noise** |
| Test-presence observation (git hook) | test discipline for code | always "no production change"; leaves a modified tracked file (E2) | **not applicable; minor friction** |
| Design-system gate (git hook) | UI rules | no match on lane commits | harmless |
| Write/Edit guards (placement, discipline, DDD reminders) | code discipline | no observed effect on lane files | harmless so far [U] |
| Bash database-safety check | protect the development DB | harmless | **keep** |
| Reviewer agent definitions | role fit | `kos-theory-reviewer` is framed for EKS/PKS documents (E5) | **mismatch** for lane theory reviews |

## 4. Remedies and trade-offs (none implemented)

| Option | What | Gains | Costs and risks |
|---|---|---|---|
| R-a. Lane-aware hooks | hooks check the changed paths and stay silent for the lane folder | removes noise (E2, E3) | small edits to PublicDigit tooling under the freeze; path rules can drift |
| R-b. A lean research context | research and reviewer sessions start without the project's PublicDigit instructions (e.g. reviewers started from a lane working directory, or a lane-specific instruction file) | removes the source of E4, E7–E10 | depends on how Claude Code loads instruction files for sub-sessions [U]; must be tested, not assumed |
| R-c. A neutral repository state for reviewers | planted-gap reviewers run where git status and commit subjects carry no lane signal | closes E6's exposure | operational effort at each test |
| R-d. Fit the reviewer definitions | `kos-theory-reviewer`'s framing aligned to lane commissions, or lane reviews use `kos-lane-reviewer` only | removes E5's mismatch | changes reviewer configuration, the Principal's to approve; affects the "different models" diversity |
| R-e. A disclosure rule only | every reviewer report states its starting context; the Professor marks any project-rule influence | cheap; measures the problem | does not remove it |

**Not recommended:** folder exclusion alone. It treats E2 and E3, the noise, and leaves E4–E10, the independence risk.

## 5. Recommendation

1. **R-e now**, as a measurement, the same kind of decision as K9. It changes no tooling.
2. **R-c for the S0452 planted-gap test**, as a safeguard of that test only. The GE checks the git status for `00-access/` and lane signals before reviewers start.
3. **R-b and R-d as a designed and tested change** after the S0452 gate. First test how instruction files reach sub-sessions [U], then propose. They affect independence, so they come before R-a.
4. **R-a last.** It is comfort only.

## 6. Risks, uncertainties, limits

- The evidence is mostly self-disclosure. Absence of a disclosure is not absence of influence.
- E11, and how instruction files load into sub-sessions, are unknown and decide whether R-b is feasible.
- Any change to project tooling falls under the methodology freeze. This analysis proposes; it implements nothing.

## 7. Proposed decisions (for the Principal; none in force)

- **D-T1 (now):**
  > "Every lane review report opens with a disclosure of its starting context (instruction files, repository state, commit subjects, any other system prompt) and states whether any of it was used; the Professor marks any project-rule influence in drafts and settlements. Measurement only."
- **D-T2 (S0452 only):**
  > "Before the S0428–S0452 consolidation reviewers start, the GE checks that the repository state visible to reviewers names no `00-access/` file and carries no lane signal, and records the check."
- **D-T3 (after S0452):** the GE tests how instruction files reach reviewer sub-sessions and returns a concrete proposal for R-b and R-d. No change before that proposal is approved.
