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

## 10. ADR acceptance and bounded implementation GO (2026-12-09)
Given by the Principal in the EKS session: the Principal Reviewer's assessment of ADR 2.1 (recorded at `docs/eks/evaluation/20261209-0023-eks-118-g3-adr-2-1-principal-reviewer-assessment.md`), relayed with "If you agree follow it … copy the adr at correct place also". The curator agreed with it, with the scoping note in 6 below.
1. **ADR accepted:** ADR Draft 2.1 is accepted as **EKS-ADR-G3-01**, the architectural direction for G-3, recorded at `docs/eks/evaluation/20261209-0023-eks-118-g3-adr-eks-adr-g3-01-accepted.md`. Decisions §§1, 5, 6, 8 and 9 are preserved.
2. **Conditions:** (a) the test inventory is AC-01…AC-25 and FC-01…FC-21; (b) the executed entry-point file is part of the tool implementation identity; (c) EKS reads, never issues, a PKS attestation; no package is treated as attested until a separate PKS governance process authorises it; (d) NOT_REPRODUCIBLE whenever a required identity is incomplete; (e) UQ-1…UQ-6 stay open.
3. **GO, sequential:** slice 1 pinned source snapshot and source resolution; slice 2 execution identity and reproducibility reporting; slice 3 N-3 restricted-record disclosure. Each slice: boundary and files confirmed, failing tests first, smallest change, focused and regression tests, completion report, its own commit, **stop for review before the next slice**.
4. **Excluded:** PKS attestation or its issuance; package curation or change; a machine-readable plan format; activating R1/R3; DEC-1 or EKS-85 changes; Membership validation or replay; PublicDigit application changes; Session A or its charter; production use, deployment, merge or push.
5. **Claims forbidden:** reproducibility where identity is incomplete; task-ranked selection as operational while relevance is UNCONDITIONED; any productivity improvement without evidence from real tasks. G-3 is not complete after slice 3.
6. **Curator scoping note for slice 3 (to be confirmed at its start):** under the ADR, restricted records arise from the classification pipeline (an unattested package makes every item restricted). Slice 3 therefore either needs the minimal classification that produces restricted records, which changes every current briefing to identifiers only, or must be limited to the disclosure text and its placement. The choice is returned to the Principal before slice 3 begins.

## 11. Slice 2 disposition, G-3 pause and the value pilot (2026-12-09)
Given in the EKS session: the Principal Reviewer's review of the EKS value decision pack (recorded at `docs/eks/evaluation/20261209-0651-eks-118-value-pack-principal-reviewer-review.md`), relayed with "If you agree follow it". The curator agreed in full.
1. **Slice 2 accepted as a diagnostic foundation only** (`6ade0980a` + correction `efaf07ae5`; independent review `docs/eks/evaluation/20261209-0651-eks-118-g3-slice-2-independent-review-report.md`; correction verification `docs/eks/evaluation/20261209-0651-eks-118-g3-slice-2-correction-verification-report.md`). Not an approval of the wider G-3 programme, not a reproducibility claim, not a validation of drift detection. **Known limitations kept visible:** N-1 (an unreadable directory inside a dependency is skipped silently); execution always `NOT_REPRODUCIBLE`; `drifted` is **not** evidence that a package's substantive knowledge changed. No drift warning implemented.
2. **G-3 development paused.** No slice 3, ranking, attestation, classification or identity work.
3. **Finding:** EKS has **not demonstrated material contribution** to PublicDigit development (decision pack `docs/eks/evaluation/20261209-0651-eks-118-eks-value-decision-pack.md`); the immediate bottleneck is PKS package coverage of the task's own decisions.
4. **Pilot: design approved in principle, not authorised.** Provisional candidate: **S-5 Step 9 (Organisation)**, subject to verification of Session A's state and a separate PublicDigit GO. If it is no longer the next eligible task: stop and return to the Principal; no substitution. The pilot never delays or alters Session A's authorised sequence.
5. **PKS curation not authorised.** The draft commission in the recorded review applies only after the Principal explicitly selects the pilot task and authorises curation, with its sources and write boundary.

## 12. EKS-127: the reverse knowledge-coverage test accepted as corrected; EKS-85 briefing suspended for Session A (2026-12-09)
Given in the EKS session by the Principal: "Confirm EKS-124; accept and record; drop EKS briefing for Session A". After the curator reported that EKS-124 was already allocated (an uncommitted backlog item of another session, 2026-12-08) and that placement returns PENDING (ADR:OQ-2): "Use EKS-127; treat as G-3 record (Q-7 interim location); decision = G-3 record §12; apply." The Principal Reviewer's texts are at `docs/eks/evaluation/20261209-0754-eks-127-principal-reviewer-texts.md`.

**Sources, unchanged:** curator forensic report `docs/eks/evaluation/20261209-0754-eks-127-agent-path-forensic-report.md`; curator reverse test `docs/eks/evaluation/20261209-0754-eks-127-reverse-coverage-test-report.md` (superseded in part); independent review `docs/eks/evaluation/20261209-0754-eks-127-independent-review.md` (fresh Claude subagent launched by the curator: same model family, not institutional; Step 9 not covered).

1. **D1:** the investigation's ID is **EKS-127**.
2. **D2: findings accepted as corrected by the independent review.**
   - **0 of 12 reproduced:** none of the 12 decisions cited by the S-5 Steps 6–8 plan (`4c57542c0`) is in the Organisation package at the briefing commit `b4e6c73de` (briefing `ff4529f0…`).
   - **Causes overlap and are not summed:** the code-citation selection rule excluded 6/12; 7/12 postdate the package pin `ad643b0d2`; branch topology contributed 6/12.
   - **The decision register held all 12.** The package format is not the limit.
   - **Plan text versus records:** the task's governing records held the decision-level knowledge, but plan Rev 1 misapplied or omitted some of it. It took two review rounds: 5 MAJOR findings (`baed6b702`, P678-1…5) and 1 more (`0bfcd0784`, C678-1).
   - **Delivered but not applied:** D-103, D-418 and D-374 were in the briefing and on point, but the plan did not apply them. Their counterfactual effect is unknown.
   - **Relevance:**
     - B∩A = 10 critical + 1 by reference;
     - B-only relevant = 7 (3 on point, 4 supporting);
     - unrelated = 13;
     - D-288 marginal;
     - gaps G-3 and G-4 relevant.
   - **Migration exclusion:** it comes from D-491 and D-454 → D-288, not D-512.
   - **Missing from both sources:** only code and harness facts, and PBDIGIT-444. No missing decision knowledge was found. These are distinct from decision knowledge.
   - **H5 narrowed:** the briefing's content was not observed to be used, and no outcome is traceable to it. This is not a general "no value" finding.
   - **The demonstrated protection was independent plan review, not EKS.**
3. **D3: the EKS-85 briefing (step 1) is suspended for PublicDigit Session A only** (`.claude/CLAUDE.md`, EKS-85 item 5).
   - **What Session A records instead:** `Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)`.
   - **Unchanged and mandatory:** independent review of every plan before implementation; every GO; test-first; slice reviews; acceptance; scope, production and deployment limits; Session A's sequence.
   - **Scope:** other sessions, contexts and future pilots are unaffected.
4. **D4: dispositions.**
   - **T1, T2:** not pursued.
   - **T3:** accepted for disciplined Session A work, conditional on independent plan review.
   - **T4:** research hypothesis only, with no design or implementation authority. It may be reconsidered only after a blind retrospective replay of at least 3 completed tasks, preferably in more than one context. The replay must show at least one catch that independent review missed or caught later, with false positives measured and duplication of review excluded.
   - **Not authorised:** `eks:ack`.
   - **G-3:** stays paused.
   - **EKS itself:** not abandoned. Its tool, packages and architecture stay.
5. **Open, not resolved by this acceptance:**
   - Step 9 coverage;
   - briefing `--path` targets that do not exist at the pinned tree;
   - Organisation package drift (code cites D-499, which the package lacks);
   - the "D-474 clarification 3" citation does not resolve.
6. **Addendum (same day, Principal Reviewer ruling, `docs/eks/evaluation/20261209-0754-eks-127-principal-reviewer-ruling.md`):**
   - **Placement:** the use of `docs/eks/evaluation/` rests on the narrow G-3 Q-7 interim ruling (§7), treating EKS-127 as a continuation of the EKS-118 G-3 value pilot. `php scripts/doc-placement.php --scope=cross-product --maturity=research` still returns PENDING (ADR:OQ-2). This record does **not** resolve ADR:OQ-2 and does not set a general cross-product research placement rule.
   - **Numbering:** §12 uses the existing structure of this decision record. EKS-127 identifies the investigation; §12 records the decisions. No new EKS decision-numbering scheme is created.
   - **Hashes:** the four records' bodies were verified byte-identical to their sources (sha256 in each header; independent review `9479fe2c54e5465714ec17fc4abb2daa3c551afd974d41262dafcdef95e12aee`). The Principal Reviewer texts record holds six texts, a superset of the three the ruling names.

## 13. EKS-128: architecture review position adopted; classifier investigation commissioned (2026-12-09)
Given in the EKS session by the Principal: "record the review position and commission the classifier investigation". After the curator reported that placement returns PENDING (ADR:OQ-2) and EKS-128 is the next free identifier, the Principal selected "Treat as G-3 record (Recommended)" and "EKS-128 (Recommended)". The Principal Reviewer (ChatGPT) recommended the same two decisions, kept separate.

1. **D1: review position adopted** as `docs/eks/evaluation/20261209-1332-eks-128-architecture-review-position.md`.
   - Current state, proposed target (harness plan rev 7.13) and approved decisions are kept separate.
   - PKS = "product truth" (authority per item, HD-20); EKS reusable knowledge only after demonstrated product independence (HD-2); the EKS feedback path is proposed and subject to HD-9; HD-22 is a candidate; a project harness is a deployment (R-3).
   - **Open and not decided here:** classifier ownership (D1, D20; HD-5 proposed); KnowledgeOS integration (HD-17, D20).
   - This position changes no decision record and approves nothing in the harness plan.
2. **D2: classifier investigation commissioned**, records-only: `docs/eks/evaluation/20261209-1332-eks-128-classifier-investigation-commission.md`.
   - Scope: the S-5 plans that record a classifier tier. Six facts per path; calibration (74 cases, 74/74 on 2026-12-09) is coverage evidence, not proof of appropriateness; default R1 without a calibration case = weakly evidenced.
   - Three conclusions kept separate: demonstrated contribution · no demonstrated contribution · inconclusive.
   - No change to code, configuration, plans, product decisions or Session A. Ownership not decided. Investigator to be designated by the Principal; status COMMISSIONED, not started.
3. **Unchanged:** G-3 paused (§11); T4 a hypothesis (§12); the EKS-85 suspension for Session A (§12); MEM-12 needs its own GO.
4. **Placement and numbering:** as §12 item 6. The Q-7 interim location is used at the Principal's choice; ADR:OQ-2 stays PENDING. EKS-128 identifies both records; §13 records the decisions.
5. **Addendum (same day): investigator designated, safeguards applied, report received.**
   - The Principal: "designate an independent subagent to run the classifier investigation". Investigator: a fresh Claude subagent launched by the EKS session (limits: criteria written by the EKS session; same model family; not institutional).
   - The Principal Reviewer's safeguards S1–S4 and the terminology rule were applied before the investigator finalised (commission §7). The review position's finding 2 was reworded so that it does not presuppose ownership.
   - Report recorded verbatim: `docs/eks/evaluation/20261209-1332-eks-128-classifier-investigation-report.md` (sha256 `dbbe2bc80bbb5ed64b635d54a9adfd59ad86177bff0cebe9f43d256f3afedcd3`). Its finding, as reported: **no demonstrated contribution of the tier values** on S-5 (every effect corroborating, chiefly of D-411 and EP-01; no R3; process did not vary with tier); **inconclusive:** path-list corrections (S4P-9, S5R-9, P678-17, S4P-11) trace to the path enumeration, not to the tier output; plan 1 inputs unverified; the `OrganisationMigrations` R1 tiers are an unexamined rule-coverage fact.
   - **Not accepted by this record.** The Principal assesses the report. Ownership (D1, D20) stays open. No rule, code or Session A change.

## 14. EKS-129: ACBFA-01 Phase 0 commissioned under a narrow methodology-freeze exception (2026-12-09)
Given in the EKS session by the Principal: "commission Phase 0 only, as you recommend"; options selected: "Phase 0 only (Recommended)", "EKS-129, G-3 record (Recommended)", "Record as input (Recommended)". The Principal Reviewer's assessment of the narrowed approach (relayed the same day; not stored verbatim) concurs. The EKS session recorded two points of disagreement with it (D2 below).

1. **D1: methodology-freeze exception, Phase 0 only.** EKS-127 and EKS-128 count as a genuine deficiency: an operational and evidence concern, not a proven architecture defect. The exception covers the records-only Phase 0 baseline register and nothing else; any later phase needs a new ruling.
2. **D2: Phase 0 commissioned** as `docs/eks/evaluation/20261209-1404-eks-129-acbfa-phase0-commission.md`.
   - The register sorts items into approved, proposed and open, each verified against its governing record. The first row is R-101 §3.
   - The harness is register-only (no Phase 1A work before D19). KnowledgeOS is assessed from its own records only.
   - Status: COMMISSIONED, not started; investigator to be designated by the Principal.
   - **Where the EKS session departs from the Reviewer, as recorded:**
     - (a) `kos-verification-auditor` is not reused: its mandate is PROPOSED and its read and write scope do not cover this task.
     - (b) The R-101 §3 E1/E2 inspection is specified in Phase 0 but not run. Running it is Phase 1/2 work.
3. **D3: source proposal recorded as input** (`docs/eks/evaluation/20261209-1345-eks-129-acbfa-principal-reviewer-proposal.md`, renamed with a header; not a record).
4. **D4: EKS-128 correction.** The EKS-128 review position finding 1 is amended: its categorical "role statement and implementation disagree" is withdrawn in favour of a test against R-101 and R-102.
5. **Unchanged:** G-3 paused; T4 a hypothesis (reused as the EKS fitness test if later authorised); EKS-128 report awaits the Principal's assessment; Session A and MEM-12 unaffected; placement as §12 item 6 (ADR:OQ-2 PENDING).
6. **Addendum (same day): Phase 0 seed list amended before start** (commission §7). A Principal Reviewer proposal restated EKS's role as enabling AI to construct and evolve PKS. The EKS session found this already accepted as R-102 and piloted (DEC-1 FR-11/SR-2, EKS-99 Q1, CAP-03 / EKS-118, outcomes in EKS-127). It added that lineage to the register rather than adopting a new formulation. No new requirement, no redesign, freeze exception unchanged.

## 15. EKS-130: plan "developer guide after each story" approved; narrow exception; Phase 0 on hold (2026-12-09)
Given in the EKS session by the Principal: "approve the plan, yes to all four recommendations". Plan: `docs/plans/20261209-1405-eks-130-story-developer-guide-capability-plan.md`.

1. **D1: EP-01 approval** of the EKS-130 plan. Each slice (S1 PKS conventions, S2 engine, S3 pilot) still needs its own GO; none given yet.
2. **D2 (Q-1): narrow exception** to the methodology freeze and to the G-3 pause, for EKS-130 S1–S3 only. G-3 otherwise stays paused.
3. **D3 (Q-2): ARB ruling R-105** extends R-101 by `pks/developer_guide/` (`conventions.yaml`, `README.md`). Guides stay in `developer_guide/`.
4. **D4 (Q-3): EKS-129 Phase 0 ON HOLD** while EKS-130 runs.
5. **D5 (Q-4): pilot story** S-5 Steps 6–8, guide 13 as the baseline; measures fixed in plan §7 before S3.
6. **Unchanged:** the Definition-of-Done rule, the Stop hook and Session A's way of working; EKS-128 report awaits the Principal's assessment; MEM-12 needs its own GO; placement as §12 item 6.
