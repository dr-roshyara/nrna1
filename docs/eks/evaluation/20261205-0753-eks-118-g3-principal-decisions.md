# EKS-118 G-3 — the Principal's decisions on Q1–Q4, commission authorship and measurement (2026-12-05)

| | |
|---|---|
| **Authority** | the Principal, 2026-12-05, by selecting options in this session. The selected option labels are quoted verbatim below. |
| **Recorded by** | the EKS session (the curator). Recording only: the curator does not write the G-3 commission (E-8 recommendation 2; §7 annotation of 2026-12-05). |
| **Basis** | G-3 read-only diagnosis `docs/eks/evaluation/20261204-0809-eks-118-g3-selection-diagnosis.md` §6; E-8 `docs/eks/evaluation/20261204-eks-118-e8-independent-review.md` (`a3d9c87fa`); the Principal Reviewer's recommendations (relayed 2026-12-05). Where the selected option differs from the Reviewer's wording, the selected option governs (§3). |
| **Not authorised by this record** | implementation; any change to DEC-1 before an accepted ADR; any package change; Membership package curation, review or promotion; E-7, E-9; PBDIGIT-430 merge; EKS-122 S4–S6, EKS-123; reopening EKS-73 or retrospective replay. |

## 1. Decisions

| # | Question | Selected (verbatim label) | Meaning |
|---|---|---|---|
| **G3-Q1** | Briefing contract (DEC-1 §7.2 delivers the whole package) | **"Task-ranked, nothing dropped"** | Task-conditioned selection that **ranks**: task-relevant critical items first; every other critical item still listed by id. Deterministic; no free-text interpretation. **An ADR first**, before any test or code. Dropping critical items is not chosen: a missed binding rule risks a violation, noise costs only attention. |
| **G3-Q2** | Package scope and task authority | **"Three categories"** | (1) context knowledge and (2) durable accepted plan decisions belong in the PKS package; (3) **task authority** (permission, scope, conditions; e.g. D-471, D-499) travels with the task, never in the package. A plan decision in a package grants no authority to execute a task. |
| **G3-Q3** | Plan identity | **"Path cited; hash pinned by tool"** | Code and records cite the **canonical repository path**; the briefing resolves it and records `path@commit` (content hash). Authors never write hashes. Descriptive labels ("Rev 2.3") are not identities. |
| **G3-Q4** | Validation context | **"Reviewed Membership package"** | First a **separate Membership package pilot** with its own plan (curation, selection review, authority act; commissions not written by the curator); then **new** Membership tasks from Session A's journey, each with a needs log before its briefing. PBDIGIT-430 stays the baseline. No retrospective replay. |
| **Authorship** | Who writes the G-3 commission | **"ChatGPT drafts, fresh session reviews"** | The Principal Reviewer drafts from these decisions; a fresh session opened by the Principal reviews it before execution; the curator supplies facts only on request. |
| **Measurement** | How it is fixed in advance | **"Descriptive now; sign test from 6 tasks"** | Per task: raw R/A/P/M, noise, items lost, provenance. Decision rule fixed in advance: a sign test with **tasks** as the unit applies once at least 6 tasks exist; before that, no claim of improvement. |

## 2. Ownership (unchanged boundaries)
| Concern | Owner |
|---|---|
| Package content and scope | PKS (product knowledge curation) |
| Task-conditioned briefing selection | EKS |
| Task authority | the task's own authority (story, plan, decision rows) |
| Final approval and implementation authority | the Principal |

## 3. Where the Principal Reviewer's drafts (2026-12-05) differ from these decisions
The Reviewer's "Draft 1" and "Draft 2" record three choices differently; **this record governs**:
1. **Q1:** the drafts say "Replace whole-package delivery with task-conditioned selection" (the Reviewer's option A). The Principal chose **ranking with nothing dropped**.
2. **Q3:** the drafts say "canonical path plus commit/content hash" written as the identity. The Principal chose **path cited by authors, hash pinned by the tool**.
3. **Measurement:** the drafts require "the pre-specified sign-test result" per task. The Principal chose **descriptive per task; the sign test only from 6 tasks**, with tasks as the unit.

## 4. Next
The Principal Reviewer revises the commission draft to match §1; a fresh session reviews it; the Principal authorises it separately.

## 5. Clarifications (2026-12-07; semantics, not new decisions)
Added after the Principal Reviewer's review of this record (verdict ACCEPT WITH CLARIFICATIONS, relayed 2026-12-07). They state what §1 means; they change no selected option. If the design finds that one of them would change a selected option, it returns to the Principal.
1. **Q1, dispositions.** "Nothing dropped" means **ID-only visibility**, not full text for every item. Every package item receives one explicit disposition in the output: *full content* (task-relevant), *ID only*, *selected reference*, or *excluded with a recorded reason*. **No critical item may be excluded.** The ADR defines how relevance is determined without free text, deterministic ranking and tie-breaking, and the treatment of by-reference items, verification references, and unresolved, conflicting or unavailable items.
2. **Q3, terminology.** "`path@commit` (content hash)" in §1 was imprecise: a Git commit identifies a repository state, not a file's content. **Author reference** = canonical repository path. **Resolved identity** = repository + path + Git commit. **Content verification** (optional) = the file's Git blob hash at that commit. **Revision labels** ("Rev 2.3") = metadata only. The tool never substitutes the working-tree version for the pinned one; a path absent at the commit, an unresolvable commit or an uncommitted change is reported, not silently resolved.
3. **Q2, authority.** An accepted plan decision can be authoritative product knowledge without being execution authority. The briefing never infers permission from a decision's presence in the package; missing, conflicting, expired, superseded or unmet task authority is reported as such.
4. **Q4, scope of the choice.** Choosing the Membership pilot as the validation context does **not** authorise its curation, review or promotion (already in "Not authorised"); the G-3 commission may design the validation and list candidate tasks only.
5. **Measurement, specification.** The protocol fixes before the first task: R/A/P/M definitions; the baseline and comparison; one paired directional outcome per task; ties and missing observations; one- or two-sided; the threshold; task inclusion rules. Below 6 eligible tasks: descriptive only. From 6: the test may be computed; any conclusion reports n, ties, direction and the exact p-value, and claims nothing beyond the observed tasks. *Arithmetic:* with 6 untied tasks all in one direction the exact two-sided p is 2 × (½)⁶ = 0.03125; with 5 it is 0.0625; with 6 and one opposite it is 0.21875. So 6 is the smallest n at which a two-sided 0.05 threshold is reachable at all.
6. **"Not authorised by this record"** limits what these G-3 decisions authorise; it does not cancel or reinterpret earlier authority acts.
