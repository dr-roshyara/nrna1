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

## 6. Later Principal decisions (2026-12-08; incorporated 2026-12-08 at the Principal's instruction)
Each was given in the EKS session as the Principal's answer to a question from the curator. They are recorded here so that this record, which governs G-3, holds them; they change no selected option of §1 and no clarification of §5.
1. **C-4, mixed or unresolved records and retrieval locators — "Confirm curator reading".** For a package record that PKS has marked as mixed, or whose mixed status is undetermined, the briefing shows only a **bare opaque identifier and a classification flag**. It supplies **no briefing-supplied retrieval locator**: no hyperlink, repository path, URI, other direct locator or excerpt to the record. The identifier remains independently searchable by anyone with repository access; **EKS is not an access-control mechanism**. A critical record stays visible by identifier, and that visibility does not on its own ground trigger stop-and-return. PKS alone classifies, separates and resolves such records. *First recorded:* `.claude/sessions/2026-12-08.md` l.124 at commit `25c1127a80417231d9269949ffa96faf6276233d`.
2. **Q-6, focused independent review — "YES, curator relays".** A focused independent review of Draft 5.9 (C-4 plus a regression check of earlier corrections), review only, by neither the author nor the curator; the curator launched a fresh read-only reviewer subagent (same model family; disclosed). Result: ACCEPT WITH CONDITIONS, no blocking findings. *First recorded:* `.claude/sessions/2026-12-08.md` l.130 at commit `87d8a517e70b3089fba40b811a38aa4d5e47d7cb`; commission and report recorded at `1518c43cd`.
3. **N-3, disclosure in the briefing itself — yes.** Every briefing that shows such an identifier must **itself state** that the identifier can be searched in the repository and that EKS does not control access (not only the commission or the ADR). The ADR defines the exact wording and placement in the output contract.
The wording approval of Draft 5.9 (sha256 `55686ad7e65bfd48e98f16087e4fc26f871f26ebdec388afe0b1eec5179d8d6d`) and its recording are recorded in `docs/eks/evaluation/20261208-2319-eks-118-g3-draft5-9-recording-note.md` (commit `1518c43cd`).
**Not decided here:** N-4 (authority channel versus C-4) remains an ADR requirement; Q-1…Q-5, Q-7 and DQ-8 remain open. **Not authorised by this section:** G-3 design execution, the ADR, implementation, package curation, any change to DEC-1 or the briefing tool, and push.

## 7. Consolidated decision for the ADR stage (2026-12-08)
Given in the EKS session as the Principal's answers to the curator's questions: "One bundle now (Recommended)", then, after the Principal Reviewer's consolidated proposal of the same day, "My bundle + bounded review (Recommended)".
1. **Q-1 — ADR author:** a **fresh subagent** that reads the repository writes the ADR. The curator supplies facts on request only; it neither authors nor reviews the ADR.
2. **Review:** the **Principal Reviewer (ChatGPT)** reviews the ADR once (neither author nor curator; different model family). At most **one** consolidated correction by the author, verified by the reviewer; then the Principal accepts, returns, or stops. No open-ended review loop.
3. **Authorisation:** **ADR drafting only**, as the first G-3 design activity, based on Draft 5.9 (`1518c43cd`, sha256 `55686ad7…8d6d`). No other G-3 deliverable, validation, package curation, implementation or push is authorised; ADR acceptance is a separate act and authorises nothing downstream automatically.
4. **Q-5 — write rights:** the ADR author writes **no** repository file (text only). **Standing recording permission for the curator:** texts the Principal accepts may be recorded under `docs/eks/evaluation/` (drafts under `docs/eks/architecture/brainstorming/`): stage named files only, commit, **no push, no merge**.
5. **Q-7 — locations:** `docs/eks/evaluation/` and `docs/eks/architecture/brainstorming/` confirmed as **interim** locations for G-3 records, pending ADR:OQ-2. No permanent EKS convention; no file moves.
6. **Deferred (not decided in substance):** Q-2 → validation protocol; Q-3 → feasibility assessment and protocol; Q-4 → until an actual validation task is identified; DQ-8.1 → the default (no second inferential test) remains; DQ-8.2 → feasibility assessment; DQ-8.3 → with Q-3; DQ-8.4 → with Q-5 and ADR:OQ-2.
7. **ADR requirements:** as listed in the Principal Reviewer's commission (§4 of its text), including the exact N-3 disclosure wording, placement and tests, and the N-4 separation of the authority channel from the package-knowledge channel. The launch commission is recorded at `docs/eks/evaluation/` (see the commit of this section).

## 8. Decisions on the ADR Draft 1 return-to-Principal items (2026-12-08)
Given in the EKS session as the Principal's answers to the curator's questions, after the Principal Reviewer's review of ADR Draft 1 (recorded at `docs/eks/evaluation/20261209-0000-eks-118-g3-adr-draft1-principal-reviewer-review.md`). The Principal Reviewer's recommendations differed on RP-1/RP-3; the Principal chose the curator's alternative.
1. **RP-1 and RP-3 — PKS package attestation.** PKS may issue **one attestation per package**: the package contains no mixed records, and its package-level fields reproduce no restricted content. **Attested packages** are briefed normally under the G-3 contract, and their package-level fields (including `criticality_depends_on`) are carried unchanged. **Unattested packages** fall under C-4: their items are shown by bare opaque identifier and classification flag only. The attestation is a PKS act; EKS reads it and never issues it. Until the G-3 contract is implemented, briefings produced by the current tool are labelled **"pre-G-3 contract"** and are not described as C-4-compliant.
2. **RP-2 — strict.** While a restriction applies, a briefing supplies **no path to any file that contains a restricted record**, even for a clean record in the same file.
3. **RP-4 — pause.** When an authority statement cannot be reported safely (withheld), EKS reports "authority not safely established", neither grants nor denies authority, and **the task pauses and returns to the Principal**.
4. **B-1 — strict provenance; R1 and R3 inactive.** A plan path or reference counts as approved only from a deterministic, structured plan location. No current plan has one, so signals R1 and R3 stay **inactive** until a machine-readable plan section exists. Adding such a section to the plan format (ES-004.2) is a separate later decision (methodology freeze).

## 9. Decisions on ADR Draft 2 return-to-Principal items (2026-12-09)
Given in the EKS session as the Principal's answers to the curator's questions on RP-5 and RP-6 of ADR Draft 2 (sha256 `6d9a33f27c224e390af90c4cd0947b6c10a97a04e427a9b6bb35ed4a525887b3`).
1. **RP-5 — withhold whole.** In an **unattested** package, the package-level text fields (`criticality_depends_on`, `gaps`, `conflicts`, `residuals` and similar) are **withheld whole**; the briefing shows one fixed notice that they are withheld because the package is not attested. The fields are never edited: they are delivered whole (attested package) or not at all, so Draft 5.9 §4.3 "preserved unchanged" holds. EKS still applies the `criticality_depends_on` fail-safe internally.
2. **RP-6 — record ID and commit.** An authority statement whose row sits in a file that RP-2 withholds is reported with its **record ID and the pinned resolution commit** as its source identity; the file path is withheld. The task proceeds. Pausing (§8.3) applies only when the authority row itself is restricted.
