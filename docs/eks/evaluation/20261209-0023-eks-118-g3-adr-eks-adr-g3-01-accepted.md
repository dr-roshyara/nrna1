# EKS-ADR-G3-01 — G-3 task-ranked briefing contract (ADR Draft 2.1) — ACCEPTED with conditions

| | |
|---|---|
| **Status** | **ACCEPTED** by the Principal on 2026-12-09 as the architectural direction for G-3, **with the conditions in the G-3 decision record §10**. Acceptance authorises nothing downstream except the bounded GO for slices 1–3 recorded there. |
| **Text** | ADR Draft 2.1, recorded **verbatim** below (sha256 `acfaa621a882c22bfc42f413081e2f9824d2b81f1c3a5917f90afd840a753ee7`); author: a fresh subagent (same model family as the curator); single review and verification: the Principal Reviewer (ChatGPT), recorded at `docs/eks/evaluation/20261209-0023-eks-118-g3-adr-2-1-principal-reviewer-assessment.md` and `docs/eks/evaluation/20261209-0000-eks-118-g3-adr-draft1-principal-reviewer-review.md`. |
| **Errata from the acceptance conditions (the text below is not edited)** | (1) §8 "AC-01…AC-23 and FC-01…FC-19" reads **AC-01…AC-25 and FC-01…FC-21**; (2) the tool implementation identity (§4.10) **includes the executed entry-point file** (`eks_path.py`) explicitly; (3) EKS reads, never issues, a PKS attestation, and no package is treated as attested until the separate PKS governance process authorises the attestation; (4) NOT_REPRODUCIBLE holds whenever any required identity is incomplete; (5) UQ-1…UQ-6 stay open. |
| **Placement** | interim location per decision record §7.5 (pending ADR:OQ-2); the resolver gives `engineering/` for adopted cross-product material, but no EKS ADR convention is settled, so no move without that decision. |

---

# EKS-118 G-3 ADR (draft 2.1): Task-ranked briefing contract, four dispositions, package attestation, pinned source snapshot

| | |
|---|---|
| **Status** | **PROPOSED, draft 2.1: the one consolidated correction of Draft 1, completed for RP-5 and RP-6 by the Principal's answers (decision record §9).** Draft 2.1 changes only what those two answers require (CR-14, CR-15). Not verified by the reviewer, not accepted, not recorded. It changes nothing until the Principal accepts it, and even then it authorises no implementation (launch commission §3, §6). |
| **Proposed identifier** | EKS-ADR-G3-01 (a working label only; the identifier and its location follow ADR:OQ-2 and the recording act) |
| **Author** | the fresh subagent that wrote Draft 1, making the single correction the Principal Reviewer's review allows (Part V of the review). **Disclosed limits:** same model family as the curator, the implementer and earlier reviewers. A fresh context is not institutional independence. The change register (§0) and the response to findings (§9) are the author's own account and are not verification. |
| **Correction commission** | `docs/eks/evaluation/20261209-0000-eks-118-g3-adr-draft1-principal-reviewer-review.md` (commit `3595df6dd`), Part V; findings register Part IV (B-1…B-10). The Principal's answers in the G-3 decision record §8 govern where they differ from the review's recommendations; §9 (commit `3eb8b3b2d`) answers Draft 2's RP-5 and RP-6. |
| **Write boundary** | Text only. The author wrote nothing in the repository and made no git write operation. |
| **Verification statement** | Source HEAD read: `3595df6ddb8e958d499baecdf6e0cf35beaf1964`. HEAD moved to `6218df56bdd41962b87a6f831f21e9d270574cb6` while this draft was written; `git diff 3595df6dd 6218df56b -- scripts docs/eks docs/knowledge` is empty. Every file cited below has no uncommitted change at that state. Draft 1 corrected: SHA-256 `6861ba3a02656f60f2cb089922e9da8e462e210d758ceabe5a2135d140e8d0e3` (recomputed from the original artifact before this correction). The review file's SHA-256 at `3595df6dd`: `19e99dc2c29e8f31e5b4745d56a9356b72a4b6018ec2308e11e6f871fd077c40`. **Draft 2.1:** completed from Draft 2 (SHA-256 `6d9a33f27c224e390af90c4cd0947b6c10a97a04e427a9b6bb35ed4a525887b3`) at HEAD `3eb8b3b2d0f6e358f745b5849498c39689cdf43e`; `git diff 6218df56b 3eb8b3b2d -- scripts docs/eks docs/knowledge` shows only the decision record's §9 added. Between Draft 1's HEAD (`a59d369a7`) and `3595df6dd`, of the cited paths only the G-3 decision record changed (§8 added). |

**Labels used throughout.** **[F]** fact, verified at the HEAD above and cited by path and line. **[I]** interpretation by the author. **[A]** assumption: not verified, and stated so that a reviewer can test it. **[D]** a decision this ADR proposes; it binds nothing until the Principal accepts the ADR. **[P]** a Principal decision applied as given (decision record §1, §5, §6, §7, §8, §9). **[R]** a recommendation outside this ADR's decision scope. **[RP-n]** an item returned to the Principal (§13): the ADR does not choose.

---

## 0. Change register, Draft 1 → Draft 2

| # | Change | Cause | Sections |
|---|---|---|---|
| CR-1 | Plan provenance redefined: an input is approved only from a deterministic structured plan location; no current plan has one, so R1 and R3 are **INACTIVE**, and planned target paths cannot be sourced. The code-span and token-occurrence rules of Draft 1 §4.4 are removed. The ADR states only what EKS consumes; it does not define the plan format. | B-1; §8.4 [P] | §4.5, §4.6.4 |
| CR-2 | R3 token boundary made consistent with the identifier grammar (dot handling); tests for `ABC.1` / `ABC.10` added. | B-2 | §4.6.4, AC-20, FC-14, FC-16 |
| CR-3 | Restricted records: **positive allowlist**, id + flag (plus text identical for every restricted record), in every representation: JSON, Markdown, ledger, PKS reports, authority channel, refusal messages, observations. Restricted records leave the ledger; clause numbers leave refusal messages; the restricted list is ordered by identifier only. AC-10 rewritten as an allowlist test. | B-3 | §4.7.3, §4.6.1, AC-10 |
| CR-4 | Root-commit list renamed **history fingerprint**, with its limits stated; identity split into source-snapshot, tool, dependency, runtime and configuration identity; two reproducibility claims kept apart; NOT_REPRODUCIBLE the default. Tool identity widened to every repository module the run imports (Draft 1's A-7 was false: `scripts/knowledgeos/__init__.py` and `scripts/knowledgeos/governance/__init__.py` run). | B-4 | §4.3, §4.10 |
| CR-5 | **PKS package attestation** introduced as the input that decides restriction: attested packages are briefed under the G-3 contract with package-level fields unchanged; unattested packages show every item by bare id + flag only. EKS reads the attestation, never issues it. Item markers now only select the flag. | RP-1/RP-3; §8.1 [P] | §4.4, §4.6.2 |
| CR-6 | Locator rule made strict: while a restriction applies, no path to any file that contains a restricted record, including the package file and shared decision-record files. | RP-2; §8.2 [P] | §4.1, §4.7.4 |
| CR-7 | Withheld authority reported as **"authority not safely established"**; the task pauses and returns to the Principal; EKS grants and denies nothing. | RP-4; §8.3 [P] | §4.9 |
| CR-8 | Current-tool output labelled **"pre-G-3 contract"**, not described as C-4-compliant. | §8.1 [P] | §4.12 |
| CR-9 | Package population stated precisely, from a search of HEAD and a parse with the current parser. | B-9 | §2.6 |
| CR-10 | SELECTED_REFERENCE terminology note: it can be a retained reference, not evidence of relevance. | review D-2 note | §4.1, §4.6.5 |
| CR-11 | R3 recorded as an unproven hypothesis; no claim of improvement. | B-10 | §4.6.4, §6 |
| CR-12 | Two items newly returned to the Principal, because applying §8 to them would require choosing between accepted texts: RP-5 (package-level fields of **unattested** packages versus Draft 5.9 §4.3) and RP-6 (an authority statement whose only source file contains a restricted record). Draft 1's RP-1…RP-4 are closed by §8. **Both closed in Draft 2.1 by §9 (CR-14, CR-15).** | §8 silent on both | §13 |
| CR-13 | `criticality_depends_on` bounding rule extended to the mapping form found in the Membership pilot draft. | B-9 verification | §4.6.3 |
| CR-14 | **RP-5 closed, withhold whole [P §9.1].** In an unattested package, every package-level field except the three identifiers `package`, `knowledge_id` and `reviewed_at_commit` is withheld whole (including `criticality_depends_on`, `gaps`, `conflicts`, `residuals`, `residuals_note`, `external_dependencies`, `test_refs` and `status`). One fixed notice, `PACKAGE_FIELDS_WITHHELD`, replaces them. No field is ever edited. The `criticality_depends_on` fail-safe still runs internally. Unbounded conditions are reported by count only. AC-24 and FC-20 added; AC-08 and the contribution record adjusted. | decision record §9.1 | §4.6.3, §4.7.2, §4.7.5, §4.7.6, §4.11, §7 |
| CR-15 | **RP-6 closed, record ID and commit [P §9.2].** An authority row that is not itself restricted but lies in a withheld file is `REPORTED`. Its source identity is the record ID and the pinned resolution commit; the path and blob id are `WITHHELD_RESTRICTED_FILE`. The task proceeds. The pause (§8.3) applies only when the authority row is itself a restricted record. AC-25 and FC-21 added; AC-21 adjusted. | decision record §9.2 | §4.7.4, §4.9, §7 |

Nothing else in Draft 1's architecture was changed: the four dispositions, the no-critical-exclusion rule, the package/authority separation, PKS ownership of classification and separation, the exclusions of semantic search, embeddings and graph traversal, the single pinned snapshot, N-3 in every briefing showing restricted identifiers, the prohibition on inferring permission, the IN-04a/IN-04b/IN-11 separation and deterministic ordering and failure behaviour (review Part V §4).

---

## 1. Context

### 1.1 Problem

[F] The E-6 evaluation of the Organisation package recorded 29 needs, 14 in scope; strict recall 2/14 and generous recall 3/14; 23 of the 30 delivered critical items were judged noise for PBDIGIT-430. E-8 reproduced the aggregates (Draft 5.9 §1; selection diagnosis `docs/eks/evaluation/20261204-0809-eks-118-g3-selection-diagnosis.md` §3, annotation of 2026-12-05).

[I] The noise follows from the contract in force: one bounded context resolves, and its **whole package** is delivered (§2). It is not evidence that a task-ranking rule exists and fails; none exists. **This ADR claims no improvement in recall, noise or implementation correctness.** It defines a contract that can be tested (Draft 5.9 §3.2; review Part V §5).

### 1.2 Governing decisions (preserved, not reopened)

The G-3 decision record `docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md` (last commit `3595df6dd`) governs: §1 (G3-Q1 "Task-ranked, nothing dropped"; G3-Q2 "Three categories"; G3-Q3 "Path cited; hash pinned by tool"; G3-Q4 "Reviewed Membership package"; Authorship; Measurement), §5 clarifications 1–6, §6 (C-4; Q-6; N-3), §7 (the ADR stage) and **§8 (the answers to Draft 1's RP-1…RP-4 and B-1)**. Draft 5.9 (`docs/eks/architecture/brainstorming/20261208_2319_g3_design_commission_draft5-9.md`, commit `1518c43cd`, SHA-256 `55686ad7…8d6d`) governs what the ADR must contain (§12, deliverable 1). §10 traces every one.

[F] Q-2, Q-3, Q-4 and DQ-8.1–8.4 remain deferred (decision record §7.6). This ADR decides none of them.

### 1.3 What DEC-1 says, exactly

[F] DEC-1 is `docs/eks/architecture/brainstorming/20261127-1930-eks-dec-1-proposal.md`, last changed at `8ad918cf6a6602b223e96c8721a069c72b8d04af` (revision 3.2), status "APPROVED WITH AMENDMENTS A–E by the Principal, 2026-11-27" (l.5).

- [F] **§7.2 "Responsibility boundary"** (l.124–130). The agent "understands the task; writes the task description; names candidate scope and contexts; supplies known stories, decision IDs, paths". EKS "validates the supplied scope against PKS; retrieves authoritative knowledge; shows authority and status; flags superseded items, conflicts and missing knowledge; lists constraints, verification requirements and evidence; states its own limitations". "**Not in EKS:** NLP, semantic search, embeddings, graph traversal, a knowledge assembler." (l.130)
- [F] **§7.3** (l.132–159): fail closed; "The task description is recorded and returned, not interpreted"; "The tool never selects a context by probabilistic inference."
- [F] **§7.4** (l.161–203): the minimum briefing; critical = PKS-declared marking; "It is a package-building rule, scoped to the task through the package's context" (l.188).
- [I] §7.2's text does not itself say "deliver the whole package". "DEC-1 §7.2 delivers the whole package" (decision record §1, G3-Q1) names the contract **as implemented** under §7.2–§7.4. The code cites §7.2 for "no NLP, no search, no inference from prose" (`domain/briefing.py` l.6–7). This ADR proposes a change to DEC-1 §7.2–§7.4 as a whole. It does not relax §7.2's "Not in EKS" list (§4.6.4).

---

## 2. Current-state contract (code and tests; unchanged between `a59d369a7` and `3595df6dd`)

All paths are under `scripts/knowledgeos/governance/engineering_path/`. All statements are **[F]** unless labelled.

### 2.1 Request

| Field | Code | Current meaning |
|---|---|---|
| `--schema` (required) | `adapters/briefing_cli.py` l.97 | bounded-context schema; parsed by `domain/briefing.py` `parse_context_map` l.274–290 |
| `--observations` (required) | l.98 | JSONL file; one observation line appended per result |
| `--package` (repeatable) | l.99 | a package **file**, read from the **working tree** (`adapters/package_files.py` `read_package_file` l.25–47; `p.read_text` l.28); `.yaml`/`.yml`, or `.md` with exactly one fenced `yaml` block (l.33–39) |
| `--context` (repeatable) | l.100 | a bounded-context key |
| `--path` (repeatable) | l.101 | a repository path; absolute paths inside the repository become relative (`_request_path` l.111–121); resolves a context through `code_path`, longest whole-segment prefix (`_context_of` l.411–419); selects no items |
| `--ref` (repeatable) | l.102 | a decision reference; must be held by the resolved context's package, otherwise `UNRESOLVED_REFERENCE` or `CONFLICTING_SCOPE` (`resolve_scope` l.472–506); narrows nothing |
| `--task` | l.103 | carried and returned, never interpreted (`domain/briefing.py` l.6–7; `tests/test_briefing.py` l.309–314) |
| `--format` | l.104 | `json` or `markdown` |
| `--repo-root` | l.105–106 | default: the current directory |

`resolve_scope` (`domain/briefing.py` l.433–511) requires exactly one context or refuses (`RefusalReason`, l.61–72).

### 2.2 Package and items

- A package needs `package`, `knowledge_id`, `status`, `scope.context`, `reviewed_at_commit` and a non-empty `decisions` list with unique ids (`parse_package` l.343–366).
- An item needs `id`, boolean `critical`, `kind`, `authority`, `status_basis`, `superseded_by`, `source`, `provenance{file,line,commit}`. A critical item needs 1–3 extract clauses and `criticality_justification`; a non-critical item has no extract and needs `exclusion_basis` (`_parse_item` l.307–340).
- `criticality_depends_on` is package-level, parsed and copied unchanged (l.212, l.363; output l.252; `tests/test_briefing.py` l.281–290).
- No field marks an item as mixed and no field attests a package (§2.6).

### 2.3 Verbatim check

Every extract clause of every **critical** item of the resolved package is checked against the line it cites, **at the commit it cites**, from Git (`application/briefing.py` `verify_extracts` l.19–31; `adapters/git_source_lines.py` `line` l.86–96). A missing line refuses with `SOURCE_UNAVAILABLE`; altered text with `EXTRACT_NOT_VERBATIM` (l.34–46). The message names each failing clause as `id clause n (file:line at commit)` (l.35–36). Git not runnable, or a root outside a work tree, is exit 2 (`tests/test_extract_verification.py` l.163, l.382, l.435).

### 2.4 Output

- **Envelope** (`adapters/briefing_cli.py` l.252–260): `briefing_id`, `head_commit`, `generated_at`, `outcome`, `package_sources` (paths as given), `agent_use: "not observed"`, `result`.
- **`head_commit`** comes from `git rev-parse HEAD` (`_head_commit` l.84–90) **after** the briefing is prepared (l.251); on failure it is `"unknown"`. It does not determine which content is read.
- **Result** (`domain/briefing.py` `Briefing.to_dict` l.239–255): `request`, `context`, `resolution`, `requested_refs`, `notices` (four fixed sentences, l.42–49), `package` (all top-level fields except `decisions`), `critical` (every `critical: true` item, all fields), `by_reference` (every `critical: false` item, all fields), `conflicts`, `gaps`, `criticality_depends_on`, `external_dependencies`, `residuals_note`. The two lists are the package's items unfiltered (l.231–237; `tests/test_briefing.py` l.267–271).
- **Markdown** (`adapters/briefing_output.py` `render_markdown` l.159–209): identity lines incl. package sources (l.162–164); Notices (l.179); critical items with `file:line` at commit and extracts (l.181–189); "By reference" as `id: source` (l.190–191); verification references (`test_refs`, listed not run, l.192–197); conflicts; gaps; residuals; EKS contribution record (l.126–156).
- **Determinism:** `tests/test_briefing.py` l.317–321; `tests/test_cli_briefing.py` l.220–223; `tests/test_extract_verification.py` l.345.
- **Exit codes** (l.14–20): 0 briefing · 1 refusal · 2 usage or boundary error · 3 internal error.
- **Observation** (`eks.briefing.observation/v2`, l.65; l.164–196): one `prepared` line per result; `contained` lists the ids of `critical` and `by_reference` (l.193–194); package sources recorded repository-relative or masked (l.154–161).

### 2.5 Tool entry point

[F] `eks_path.py` inserts `scripts/` into `sys.path` (l.11) and imports `knowledgeos.governance.engineering_path.adapters.cli` (l.13), so the package initialisers `scripts/knowledgeos/__init__.py` and `scripts/knowledgeos/governance/__init__.py` also run. The npm script `eks:briefing` (`package.json` l.31) runs `python3` without `-I`. [F] The repository has no Python dependency manifest or lock file (`git ls-files` finds no `requirements*.txt`, `pyproject.toml`, `Pipfile`, `poetry.lock`, `uv.lock` or `setup.cfg`). The tool's only non-standard-library import is `yaml` (PyYAML; 6.0.3 on the author's machine, Python 3.13.2).

### 2.6 Package population at HEAD (B-9)

**Method.** `git grep -l "knowledge_id:" 3595df6dd` over tracked files (a package without `knowledge_id` is refused by `parse_package`, l.357). Each candidate under a package location was then parsed with the current `read_package_file` and `parse_package`. **Limit:** a key written with quotes (`'knowledge_id':`) would be missed. A search for that form found no package file. Untracked working-tree files are outside the commit and were also checked: none contains `knowledge_id:`.

**Result [F]:**

| File | Parses as a briefing package? | Items / critical | Mixed marker | Attestation | `criticality_depends_on` |
|---|---|---|---|---|---|
| `docs/knowledge/portal/packages/organisation.yaml` (last commit `c8f656efa`) | yes; context `organisation`; status "reviewed; index, not authority; …" | 40 / 30 | none | none | list of 2 free-text strings |
| `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md` | yes (one `yaml` block); context `membership`; status "draft-validation-instance (NOT authoritative)" | 16 / 16 | none | none | mapping of 2 keys (`K-1`, `G-6`) to free-text strings |
| `docs/knowledge/portal/packages/architecture-review.yaml`, `implement-aggregate.yaml` | **no** (`MalformedPackage: 'scope' is missing`): EKP reading packages, not briefing packages | — | — | — | — |

So at HEAD there is **one knowledge package file in the package location** (`docs/knowledge/portal/packages/organisation.yaml`), as the curator stated, **plus one non-authoritative draft** that the current parser also accepts and that the standing EKS-85 instruction names as "The only package today" (`.claude/CLAUDE.md` l.16). Neither carries a mixed-record marker or an attestation. In both, every item's `source` lies in one decision-record file, `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, with a line anchor in the draft.

The claims of this ADR about "existing packages" refer to these two files and to no others.

### 2.7 Gaps between the current contract and the accepted decisions

| Accepted decision | Current contract | Gap |
|---|---|---|
| G3-Q1 / §5 cl. 1 | whole package; two lists by `critical` | no relevance, ranking or dispositions |
| G3-Q2 / §5 cl. 3 | no authority input or channel | no authority channel |
| G3-Q3 / §5 cl. 2 | package and schema read from the working tree; `head_commit` read afterwards, `"unknown"` on failure | content not pinned |
| Draft 5.9 §6.4 | no execution identity | missing |
| C-4, §8.1, §8.2 | no attestation read; every item delivered with `source` and `provenance`; package path printed | missing |
| N-3 | absent | missing |
| §8.1 label | current output carries no "pre-G-3 contract" label | missing (§4.12) |

---

## 3. Decision (summary)

The ADR proposes **[D]**, for acceptance by the Principal, to change the briefing contract of DEC-1 §7.2–§7.4 as follows:

- **D-1 One pinned source snapshot.** `HEAD` is read once, at the start, as the **resolution commit**; every cited source is read from Git objects at that commit, never from the working tree (§4.3).
- **D-2 Package attestation decides restriction [P §8.1].** A package carrying a valid PKS attestation is briefed under the G-3 contract; any other package is **unattested** and every item is a restricted record (§4.4, §4.6.2).
- **D-3 Exactly one disposition per item.** FULL_CONTENT, ID_ONLY, SELECTED_REFERENCE or EXCLUDED (with reason), from a fixed table; no effectively critical item can be EXCLUDED (§4.6.5).
- **D-4 Deterministic relevance from structured inputs only, with strict provenance [P §8.4].** Signals R1, R2, R3 are defined; R1 and R3 are **INACTIVE** until a machine-readable plan section exists, and planned target paths cannot be sourced before then (§4.5, §4.6.4).
- **D-5 Deterministic ranking and total order** (§4.6.6).
- **D-6 Criticality read unchanged, with a conservative fail-safe** (§4.6.3).
- **D-7 Restricted records: id + flag only, in every representation** (allowlist; §4.7.3).
- **D-8 Strict locator rule [P §8.2]:** while a restriction applies, no path to any file containing a restricted record (§4.7.4).
- **D-9 N-3 disclosure** in fixed wording and places (§4.8).
- **D-10 Two channels; withheld authority means "authority not safely established" and a pause [P §8.3]** (§4.9).
- **D-11 Separate identities and two reproducibility claims; NOT_REPRODUCIBLE by default** (§4.10).
- **D-12 Failure behaviour:** every unresolved, conflicting, unavailable, unclassified or ambiguous input is reported, never silently resolved; existing refusals stay (§4.11).
- **D-13 "pre-G-3 contract" label** for current-tool output [P §8.1] (§4.12).

- **D-14 Unattested packages: package-level fields withheld whole, with one fixed notice [P §9.1]** (§4.7.2).
- **D-15 Authority rows in withheld files: reported with record ID and resolution commit, path withheld; the task proceeds [P §9.2]** (§4.9).

RP-5 and RP-6 of Draft 2 are closed by the decision record §9 (§13). No item is pending.

---

## 4. Proposed contract

### 4.1 Terms

| Term | Meaning |
|---|---|
| **package item** | one element of the package's `decisions` list. Package-level fields (`gaps`, `conflicts`, `test_refs`, `residuals`, `residuals_note`, `criticality_depends_on`, `external_dependencies`, `status`, …) are not items. |
| **package index** | the item's 1-based position in `decisions` at the resolution commit; unique. |
| **attested package / unattested package** | §4.4. |
| **restricted record** | every item of an unattested package (§4.6.2). An attested package has none. |
| **disposition** | one of four values, assigned to every package item exactly once. |
| **FULL_CONTENT** | every field the package holds for the item, unchanged (today's `Item.to_dict`, `domain/briefing.py` l.195–198), including verified extract clauses. |
| **SELECTED_REFERENCE** | exactly these package fields, unchanged: `id`, `kind`, `source`, `provenance`, `authority`, `status_basis`, `superseded_by`. The name is the Principal's (§5 cl. 1, "selected reference"). **Terminology note:** in UNCONDITIONED mode (§4.6.5, T3) the disposition is a **retained reference**: the item was kept as a reference, not selected as task-relevant. The ledger's `relevance_state` says which: `RELEVANT` (selected) or `NOT_EVALUATED_UNCONDITIONED` (retained). A SELECTED_REFERENCE is never by itself evidence of relevance. |
| **ID_ONLY** | the item's `id` and its ledger entry (§4.7.2); no other package field. A restricted record has only id + flag (§4.7.3). |
| **EXCLUDED** | the item's `id` in the ledger with a reason code and reason text; no other field. |
| **`by_reference` (the code's term)** | retired from the output. It meant "every non-critical item, in full", and is not SELECTED_REFERENCE (Draft 5.9 §4.4). |
| **verification reference** | an entry of the package-level `test_refs`; listed unchanged, in package order, **never run or checked** (EKS-115). Not an item. |
| **bare opaque identifier** | the item's `id`, unchanged, if it matches the **identifier grammar** `^[A-Za-z][A-Za-z0-9._-]{0,63}$`. |
| **classification flag** | `MIXED_UNRESOLVED` (the item is marked `mixed`, case 1) or `CLASSIFICATION_GAP` (otherwise, case 2) (§4.6.2). |
| **restricted file** | a repository path that contains a restricted record: the package file itself, and the file part (before any `#`) of each restricted record's `source`, `provenance.file` and each extract clause's `source.file` (§4.7.4). |
| **briefing-supplied retrieval locator** [P §8.2] | anything in a briefing output that leads to, or shows, restricted content: a hyperlink, a URI, an anchor, an excerpt, **any path or blob id of a restricted file**, or any other direct locator. The rule applies to whole files: a path to a restricted file is a locator even when given for a clean record or an authority row. |
| **resolution commit** | the commit `HEAD` names in `--repo-root` at the start of the run (§4.3). |
| **sourced** (input) | an input whose provenance check passed (§4.5). |
| **history fingerprint** | §4.3 item 6. Not a repository identity. |

### 4.2 Request

Existing fields keep their current meaning (§2.1); **no existing field is redefined** (Draft 5.9 §7.1). Three fields are added **[D]**:

| New field | Register id | Purpose | Meaning |
|---|---|---|---|
| `--plan <canonical path>` (at most one) | source of IN-04b and IN-05; IN-06 | S (provenance of S inputs); secondary P | the task's approved plan, by canonical repository path; resolved at the resolution commit |
| `--target-path <path>` (repeatable) | IN-04b | S (item relevance only) | a planned target path. Never used for context resolution; `--path` keeps that role alone (IN-04a). |
| `--authority <canonical path>#<row id>` (repeatable) | IN-07a | A only | a reference to the task's own authority row, from the task's authority record. Never read by the selector. |

[D] `--path` (IN-04a), `--target-path` (IN-04b) and actual changed paths (IN-11, never a request input) are kept apart in the request, echo, observation and output.

[F→consequence] The EKS-85 L1 instruction (`.claude/CLAUDE.md` l.16) names only `--package`, `--path`, `--task`, `--context` and `--format`. Using the new fields would need a separately authorised change to it. Not proposed here.

### 4.3 Source snapshot and pinned commit (G3-Q3; Draft 5.9 §6.3)

**[D] One resolution commit per briefing, captured by the tool** (Draft 5.9 §6.3, as proposed):

1. Before any source is read, the tool resolves `HEAD` in `--repo-root` once to a full commit id: the **resolution commit**. The branch name or `detached` is recorded as metadata.
2. Every cited source is read as `<resolution commit>:<path>` from Git objects: package, schema, plan, target paths, authority records. The working tree is never read as content. Package and schema paths must be repository-relative after the existing absolute-path conversion; a path outside the repository cannot be pinned and is refused (§4.11).
3. Every Git call runs with object replacement disabled (`--no-replace-objects`, equivalently `GIT_NO_REPLACE_OBJECTS=1`), `GIT_OPTIONAL_LOCKS=0` and no inherited `GIT_*` variables (the practice of `adapters/checkout_facts.py` l.25–31). Whether the repository is shallow and whether a grafts file is present are recorded. [I] A commit id fixes its tree and blobs only if replacement and grafts do not alter what Git returns; the run must not let them.
4. Extract clauses are still verified at the commit each cites (§2.3). `reviewed_at_commit` is carried unchanged. If the package file's blob at the resolution commit differs from its blob at `reviewed_at_commit`, that is reported as `package_drift` (not reconciled). If the package file did not exist at `reviewed_at_commit`, that is reported as `package_drift: not comparable`.
5. **Resolved identity** of a source = resolution commit + path; **content verification** = its blob id at that commit, recorded. Revision labels (a package's `revision:`, "Rev 2.3") are metadata, never identities.
6. **History fingerprint** = the sorted root-commit ids reachable from the resolution commit. **[D] It is metadata, not a repository identity.** Known limits: forks and clones share it; shallow histories truncate it; grafts and replacement can alter it; two unrelated repositories that import the same history share it. The **source-snapshot identity does not depend on it**: the resolution commit id and the blob ids identify the content by themselves. No stable, governed repository identity exists in the repository. This ADR does not create one and claims none.

**Alternatives weighed and rejected** (Draft 5.9 §6.3): pinning to the package's `reviewed_at_commit` (circular, and it would hide newer authority); pinning to the needs-log commit (exists only in validation, and would need a person to name a hash). The protocol may still require that the needs-log commit be an ancestor of the resolution commit; that is a protocol rule.

**Constraints respected:** no working-tree fallback; the pinned commit is never implicit (§4.7.1); no person supplies a hash.

### 4.4 PKS package attestation (input definition) [P §8.1]

**What it is [P].** One PKS act per package, stating that (1) the package contains no mixed records and (2) its package-level fields reproduce no restricted content. EKS **reads** it and **never issues** it. This ADR defines only what EKS consumes. It does not design PKS's process for issuing attestations, beyond the field it reads.

**Schema field EKS reads [D]** (a top-level package field):

```yaml
pks_attestation:
  no_mixed_records: true
  package_fields_reproduce_no_restricted_content: true
  act: <canonical repository path>[#<act or row identifier>]
```

**Provenance [D].** The attestation is read from the package blob at the resolution commit, so it travels with exactly the content it sits in. `act` must be a valid repository-relative path (`_valid_relative_path`, `domain/briefing.py` l.260–269) whose file exists at the resolution commit. An anchor, if present, is recorded, not resolved. EKS records the act reference. It does not check what the act says or whether it was governed: that is PKS's and the Principal's, not EKS's (C-4: "PKS alone classifies, separates and resolves").

**Validity and failure behaviour [D].** The package is **attested** only if all of these hold. Otherwise it is **unattested**, and the reason is reported. No outcome refuses the briefing.

| Condition | If not met: state reported (`pks_reports`) |
|---|---|
| `pks_attestation` present | `UNATTESTED` |
| it is a mapping with exactly the three keys above | `ATTESTATION_INVALID: shape` |
| both booleans are exactly `true` (YAML boolean, not a string) | `ATTESTATION_INVALID: assertion not true` |
| `act` is a valid path that exists at the resolution commit | `ATTESTATION_INVALID: act not found at resolution commit` |
| no item carries `mixed_record_status: mixed` | `ATTESTATION_CONTRADICTED` (the item markers are PKS's own; EKS does not resolve the contradiction) |

[A-2] Keeping the attestation current when the package changes is PKS's obligation, since an attestation is a PKS act. EKS cannot detect an attestation left unchanged across a content change without a hash written by an author, and G3-Q3 forbids authors writing hashes. This limit is stated in every attested briefing (§4.7.6, notice `ATTESTATION_IS_PKS_ACT`). UQ-1 asks whether PKS should bind attestation to content in some other way.

[F] Neither existing package file carries `pks_attestation` (§2.6). Under D-2 both are unattested today.

### 4.5 Plan provenance (B-1) [P §8.4]

**Rule [P/D].** A planned target path (IN-04b) or a decision reference used for relevance (IN-05) counts as **approved** only when it is obtained from a **deterministic, structured location in the approved plan**. Occurrence anywhere else is not approval, whether in prose, a code span, an example, a historical, superseded or rejected section, an exclusion list, or a discussion of future work. Approval is never inferred from a file's existence or a string's occurrence, and no prose is interpreted.

**What EKS must be able to read from such a section** (consumption requirements only; the plan format change is a separate later decision under the methodology freeze and is not defined here):

1. the plan's canonical path, resolved at the resolution commit;
2. a declared plan status from a closed set, of which only one value means "approved and in force" (e.g. not superseded, not draft);
3. a structured reference to the act that approved the plan, recorded as provenance and **not evaluated** by EKS (§4.9 I-1: EKS does not judge authority);
4. a structured list of approved target paths;
5. a structured list of approved decision references.

Only values in items 4 and 5 of a plan whose item 2 is "approved and in force" are sourced. Everything else in the plan, including rejected, excluded, superseded, historical and example paths and references, is outside those lists by construction and is never sourced.

[I] Reading the plan's own declared status (item 2) is reading the plan's metadata, not an authority record. Draft 5.9 §7.3 bars authority records as selection inputs. The approval act (item 3) is recorded only, so the bar holds.

**State today [F/P].** No plan has such a section (§8.4). Therefore:
- every `--target-path` is reported `TARGET_PATH_UNSOURCED: no structured plan section`;
- every `--ref` is reported `REFERENCE_UNSOURCED: no structured plan section`, and **keeps its current scope-resolution role** (§2.1), so no current request changes its resolved context;
- R1 and R3 are **INACTIVE** [P], and R2 has no sourced input (§4.6.4);
- relevance mode is therefore always **UNCONDITIONED** (§4.6.4) until the section exists.

[F→consequence] Until a structured plan section is adopted, the proposed contract cannot rank by task. For attested packages it delivers the whole-package content under four dispositions (T2/T3). For unattested packages it delivers identifiers and flags (T1).

| Plan state | Inputs |
|---|---|
| `--plan` absent | all unsourced (`NO_PLAN`) |
| path invalid, absent at commit, not UTF-8 | all unsourced (`PLAN_UNRESOLVED`) |
| no structured section (all plans today) | all unsourced (`NO_STRUCTURED_PLAN_SECTION`) |
| section present, status not "approved and in force" | all unsourced (`PLAN_NOT_IN_FORCE`) |
| section malformed or duplicated | all unsourced (`PLAN_SECTION_MALFORMED`) |
| section valid | values in its lists are sourced; any supplied value not in them is unsourced (`NOT_IN_APPROVED_LIST`) |

### 4.6 Item classification pipeline

Steps run in this order after scope resolution (unchanged) and are pure functions of the inputs named.

#### 4.6.1 Verbatim check (rule unchanged; output reduced)

[D] Every critical item is still checked, including restricted records, and any failure still refuses. **For a restricted record the refusal names only its bare identifier and flag:** `"<id> (<flag>)"`. It gives no clause number, file, line or commit (allowlist, §4.7.3). The refusal carries the N-3 constants (§4.8).

#### 4.6.2 Restricted records (C-4 [P §6.1], §8.1 [P])

- **Attested package:** no restricted records. Item-level markers are not needed. If an item is marked `mixed`, the attestation is contradicted (§4.4) and the package is treated as unattested.
- **Unattested package [P]:** **every item is a restricted record**, whatever its criticality, relevance or markers. Its flag:

| Item field `mixed_record_status` | Flag |
|---|---|
| `mixed` | `MIXED_UNRESOLVED` (case 1) |
| absent, `not_mixed`, or any other value | `CLASSIFICATION_GAP` (case 2); an unrecognised value is also reported `UNRECOGNISED_MIXED_MARKER` without the value |

[I] In an unattested package an item marked `not_mixed` stays restricted. §8.1 makes the package attestation the release condition, and its package-level guarantee covers what an item marker cannot. This is stricter than C-4 alone and follows §8.1.

**For every restricted record [D]:** disposition ID_ONLY; never EXCLUDED; no field used for relevance or ranking; represented by id + flag only (§4.7.3); listed under "Restricted records" with the §4.8 constants. If any restricted record's `id` does not match the identifier grammar, the briefing is **refused** (`MALFORMED_PACKAGE`, "a restricted record's identifier is not opaque"), and the identifier is not echoed. C-4's rule that visibility by identifier does not alone trigger stop-and-return is respected: ID_ONLY with flag is the visibility C-4 requires.

#### 4.6.3 Effective criticality (Draft 5.9 §4.3) — attested packages

[D] `critical` is read unchanged and never rewritten. For disposition only, an item is **effectively critical** (EC) when:
- (EC-1) its `critical` is `true`;
- (EC-2) it lies in the affected superset of a **bounded** condition; or
- (EC-3) any condition is **unbounded**: then every item is EC.

**Conditions** are the elements of `criticality_depends_on` when it is a list, or its values when it is a mapping (keys are carried, not interpreted). A condition is **bounded** only if it is a mapping with key `affects` whose value is the string `all` or a non-empty list of strings each equal to an item `id` in the package. Anything else is **unbounded**. `null`, absent or empty means no conditions.

[F→consequence] In both existing package files every condition is a free-text string (§2.6). EC-3 would therefore apply to both: every item EC, nothing excludable. Each unbounded condition is reported (`CRITICALITY_CONDITION_UNBOUNDED`, with its index or key). In an **unattested** package [P §9.1], the fail-safe still runs internally. It has no effect on dispositions there, because every item is ID_ONLY (T1). The report gives only the **number** of unbounded conditions, because keys and indices are part of the withheld field. [A-3] The `affects` structure is the EKS read interface; adopting it is PKS's (deliverable 2).

The ledger carries `critical_in_package` (unchanged), `effective_critical` and its basis. Package-declared criticality, effective criticality, relevance and authority stay four distinct things.

#### 4.6.4 Relevance (G3-Q1; Draft 5.9 §4.2, §7)

**Inputs [D]:** only sourced references (IN-05), sourced target paths (IN-04b), target files' blobs at the resolution commit, and clean items' `id` and `applies_to_paths`. **Never:** task text, task identity, task authority, needs logs, actual changed paths, any restricted record's fields, or any item's prose.

**Mode [D].** **TASK_RANKED** when at least one sourced reference or sourced target path exists; **UNCONDITIONED** otherwise, stated in the briefing. Under §4.5 the mode is always UNCONDITIONED today.

**Signals [D]:**

| Signal | Rank | Activation | Evaluable for an item when | Matches when |
|---|---|---|---|---|
| **R1 reference** | 1 | **INACTIVE** [P §8.4] until a structured plan section exists | ≥1 sourced reference | `item.id` equals a sourced reference exactly |
| **R2 declared path scope** | 2 | defined; no sourced input exists until target paths can be sourced (§4.5) | ≥1 sourced target path **and** a well-formed `applies_to_paths` | a target path equals a pattern, or a pattern ends `/**` and the target path starts with its prefix plus `/`. Any other pattern form makes the field malformed: R2 not evaluable for that item; reported `MALFORMED_PATH_SCOPE` |
| **R3 identifier citation** | 3 | **INACTIVE** [P §8.4] | ≥1 sourced target path exists as a UTF-8 blob at the resolution commit | `item.id` occurs in such a blob as a **whole identifier** (below) |

**Whole-identifier rule for R3 (B-2) [D].** The identifier grammar is `[A-Za-z][A-Za-z0-9._-]{0,63}`; let `C = [A-Za-z0-9._-]` and `C' = [A-Za-z0-9_-]`. An occurrence of `id` at positions `[i, j)` is a match only when both hold:
- **left:** `i = 0`, or the character at `i−1` is not in `C`;
- **right:** `j = len`; or the character at `j` is not in `C`; or the character at `j` is `.` and (`j+1 = len` or the character at `j+1` is not in `C'`).

So `ABC.1` does not match inside `ABC.10`, `ABC.1.0`, `ABC.1_2`, `ABC.1-2`, `XABC.1` or `x.ABC.1`. It does match in "see ABC.1." (a sentence-final dot) and in "`ABC.1`". The same rule would govern any token match a later structured plan section needs; R1 itself uses exact equality, not token search.

**Relevance state** (TASK_RANKED, clean item): **RELEVANT** if any evaluable active signal matches (best signal rank = lowest matching rank). **NOT_MATCHED** if none matches and every active signal whose input class was supplied is evaluable for the item. **UNDETERMINED** otherwise. In UNCONDITIONED mode the state is `NOT_EVALUATED_UNCONDITIONED`. Restricted records: `NOT_EVALUATED_RESTRICTED`, used internally only and never output (§4.7.3).

**Why the signals stay outside DEC-1 §7.2's "Not in EKS" list [I]:** R1 and R2 compare structured identifiers and paths by equality or whole-segment prefix. R3 compares the package's own identifiers exactly, as whole identifiers, against files named in an approved structured plan list. That is one fixed hop with no following of references, no ranking by meaning and no embedding. The diagnosis's depth-1 path neighbourhood (S2-b) follows references between files and is not adopted. It may be a protocol arm.

**B-10 [D].** R3 is an **unproven hypothesis**. A file that cites many identifiers will mark many items RELEVANT. Whether R3 helps or adds noise is for the validation protocol to measure. This ADR claims neither, and R3 is inactive anyway.

**Unresolved relevance never becomes exclusion** (Draft 5.9 §4.2; table T6, T7).

#### 4.6.5 Disposition table (G3-Q1; §5 cl. 1)

Exactly one row applies to each item.

| # | Package | Mode | Relevance | EC | Disposition | Section |
|---|---|---|---|---|---|---|
| T1 | unattested | any | — | any | **ID_ONLY** (id + flag only) | 5 Restricted records |
| T2 | attested | UNCONDITIONED | — | yes | **FULL_CONTENT** | 1 |
| T3 | attested | UNCONDITIONED | — | no | **SELECTED_REFERENCE** (retained reference) | 2 |
| T4 | attested | TASK_RANKED | RELEVANT | yes | **FULL_CONTENT** | 1 |
| T5 | attested | TASK_RANKED | RELEVANT | no | **SELECTED_REFERENCE** (selected) | 2 |
| T6 | attested | TASK_RANKED | NOT_MATCHED or UNDETERMINED | yes | **ID_ONLY** | 3 Other critical items |
| T7 | attested | TASK_RANKED | UNDETERMINED | no | **ID_ONLY** | 4 Other items |
| T8 | attested | TASK_RANKED | NOT_MATCHED | no | **EXCLUDED**, reason `EXCL-NM` | 6 Excluded |

`EXCL-NM`, fixed: "Excluded: not critical in the package, in no criticality condition, and no relevance signal matched although every supplied signal was evaluable for it. Not shown does not mean inapplicable."

Built in: no EC item is EXCLUDED; no restricted record is EXCLUDED; UNDETERMINED is never EXCLUDED. "Task-relevant critical items first; every other critical item still listed by id" (G3-Q1) is T4 then T6. With an attested package in UNCONDITIONED mode, the item content equals today's whole-package content. That is the degenerate baseline. Because of §4.5, it is also the only reachable attested outcome today.

#### 4.6.6 Ordering and tie-breaking

[D] The ledger of clean items, and every output list derived from it, uses one total order, by key:
1. **section** ascending: 1 FULL_CONTENT · 2 SELECTED_REFERENCE · 3 ID_ONLY EC · 4 ID_ONLY other · 6 EXCLUDED;
2. in sections 1–2 under TASK_RANKED: **best signal rank** ascending; otherwise 0;
3. **package index** ascending (unique; breaks every tie).

`rank` = 1-based position. Ids are never sorted as strings for ranking. **Restricted records are not in the ledger** (§4.7.3). Their list, section 5, is ordered by **Unicode code-point order of the identifier**, so that the order is derived from a permitted field only and reveals no package position. Rule identifiers: `EKS-G3-SEL-2` (§4.6.1–§4.6.5) and `EKS-G3-ORD-2` (this ordering). Both appear in every output. The suffix changed from Draft 1 because the rules changed.

### 4.7 Output contract (package-knowledge channel)

#### 4.7.1 Envelope

Kept: `briefing_id`, `generated_at`, `outcome`, `agent_use`, `result`. Changed **[D]**:
- `head_commit` = `resolution_commit`, read at the start; `"unknown"` is no longer possible (§4.11).
- `package_sources`: the package paths as today, **except** that for an unattested package each is replaced by `WITHHELD_RESTRICTED_FILE` (§4.7.4).
- New: `resolution_commit`, `contract: "G-3"`, `execution_identity` and `reproducibility` (§4.10), `dirty_inputs` (§4.11), `package_drift` (§4.3).

These depend on the working tree or the runtime, so they sit in the envelope, not in `result`. `result` is a pure function of the source-snapshot identity, the rule identities and the request (AC-02).

#### 4.7.2 Result

Kept: `request` (echo, with the redactions of §4.7.3 and §4.9), `context`, `resolution`, `requested_refs`, `notices` (extended, §4.7.6).

Package-level fields (`package`, `conflicts`, `gaps`, `criticality_depends_on`, `external_dependencies`, `residuals_note`):
- **attested package [P §8.1]:** carried unchanged;
- **unattested package [P §9.1]: withheld whole.** Every top-level package field except `package`, `knowledge_id` and `reviewed_at_commit` is withheld **whole**: `criticality_depends_on`, `gaps`, `conflicts`, `residuals`, `residuals_note`, `external_dependencies`, `test_refs`, `status`, `scope`, `pks_attestation`, and any other field the package holds. [I] "And similar" (§9.1) is read as every package-level field that is not one of the three identifiers. Identifiers are kept so that the briefing still names which package it briefs; they carry no description of any record. Concretely:
  - the result keys `conflicts`, `gaps`, `criticality_depends_on`, `external_dependencies`, `residuals_note` and `verification_references` are **absent**;
  - `package` holds exactly `{package, knowledge_id, reviewed_at_commit}`;
  - `package_fields: "WITHHELD_UNATTESTED"` is present;
  - the fixed notice `PACKAGE_FIELDS_WITHHELD` (§4.7.6) appears once.
  
  **Never edited:** a field is delivered whole (attested) or not at all (unattested), never shortened, redacted, summarised or partly shown. So Draft 5.9 §4.3's "preserved unchanged" holds for `criticality_depends_on` [P §9.1]. The attestation's state is still reported in `attestation` and `pks_reports` (§4.4) as a state code, without the field's content.

Removed: `critical`, `by_reference`. New **[D]**:
- `contract`: `"G-3"`; `attestation`: `{state}` (`ATTESTED`, `UNATTESTED`, `ATTESTATION_INVALID`, `ATTESTATION_CONTRADICTED`), plus the `act` reference when attested;
- `relevance_mode`; `signals`: `{R1: INACTIVE, R2: ACTIVE, R3: INACTIVE}` (as fixed by §8.4 until changed by a later decision);
- `input_provenance`: per input of §4.5, the value and its state, with the redaction of §4.7.3 for values equal to a restricted identifier;
- `dispositions`: the ledger of **clean** items, in §4.6.6 order: `id`, `rank`, `section`, `disposition`, `critical_in_package`, `effective_critical`, `effective_critical_basis`, `relevance_state`, `matched_signals`, and for EXCLUDED `reason_code` and `reason`;
- `full_content`, `selected_references`: in ledger order;
- `restricted_records`: `{statement, disclosure, records: [{id, flag}, …]}`, only when at least one exists (§4.7.3, §4.8);
- `verification_references`: `test_refs` unchanged, in package order, "listed, not run"; absent for an unattested package (withheld whole with the other package-level fields, §9.1);
- `pks_reports`: package-level reports only (attestation state; unbounded conditions by index or key, or by count only in an unattested package; malformed path scopes by clean item id; unrecognised markers by **count**). **No per-record entries for restricted records**: the `restricted_records` list is the report to PKS for them;
- `task_authority` (§4.9).

**Invariant:** `|dispositions| + |restricted_records.records| =` number of package items, and each `id` appears in exactly one of them.

#### 4.7.3 Restricted-record allowlist (B-3) [D]

**Rule.** Every output element that refers to a restricted record contains **only**: (a) its bare opaque identifier, (b) its classification flag, and (c) text identical for every restricted record in that output (section headings, the two §4.8 constants, fixed state labels, the briefing's single context key). Nothing else: no rank, section, disposition, criticality, relevance, clause number, package position, source, path, line, commit, blob, anchor, kind, authority, status or excerpt.

| Representation | Exact form for one restricted record |
|---|---|
| JSON `restricted_records.records[]` | an object with exactly the keys `id` and `flag` |
| JSON ledger `dispositions` | **absent** |
| Markdown, "Restricted records (n)" | one line per record: `` - `<id>` — <flag> `` |
| `pks_reports` | **absent** (covered by `restricted_records`) |
| refusal message (verbatim failure, §4.6.1) | `<id> (<flag>)`, joined by `; `; no clause number |
| task-authority channel (§4.9) | an object with exactly `id` and `flag` inside the group `not_safely_established` |
| request echo, `requested_refs`, `input_provenance` | the identifier as the operator supplied it, as a bare string; for `--authority` values that collide, `#<id>` only (§4.9) |
| resolution trace | `reference <id> -> <context> (package decision list)` (unchanged form; `<context>` is briefing-constant) |
| observation `contained` (new schema `eks.briefing.observation/v3`) | the group `restricted: [{id, flag}]`; no per-record fields beyond those |
| EKS contribution record | the count of restricted records, and their ids with flags only |

The count *n* in a heading is a property of the set, not of any record.

#### 4.7.4 Strict locator rule (RP-2) [P §8.2]

[D] While a restriction applies (an unattested package is in the briefing), **no path or blob id of a restricted file** (§4.1) appears anywhere in the briefing output: envelope, result, Markdown, refusal messages, authority channel or execution identity. Each such value is replaced by the constant `WITHHELD_RESTRICTED_FILE`. This includes the package file path (`package_sources`, the Markdown identity line, the contribution record's "Sources") and a path given for any other record in a shared file.

- The full values are kept in the **observation record**, under its existing data-minimisation rules (`adapters/briefing_cli.py` l.135–161), so that the briefing's provenance stays auditable. [I] §8.2 governs the briefing ("a briefing supplies no path"); the observation log is not a briefing. UQ-2 asks the reviewer to confirm that reading.
- In an attested package no item is restricted, so the rule withholds nothing from the package channel. It can still apply in the authority channel only if an unattested package is involved, which cannot happen within one briefing (one package per briefing).

[F→consequence] In both existing package files every item lies in one decision-record file (§2.6). That file also holds the task authority rows of the PublicDigit workstreams (e.g. D-504, D-518). While the package is unattested, the authority channel therefore never prints that file's path. Such rows are reported with their record ID and the resolution commit (§4.9, [P §9.2]).

#### 4.7.5 Markdown

In order: identity lines (resolution commit; contract "G-3"; attestation state; reproducibility label; package source or `WITHHELD_RESTRICTED_FILE`); Notices; Resolution; Input provenance; "Relevant items in full (n)"; "Selected and retained references (n)"; "Other critical items, by identifier (n)"; "Other items, by identifier (n)"; "Restricted records (n)" (only if n ≥ 1); "Excluded (n)"; Verification references; Conflicts; Gaps; Residuals (for an unattested package these four sections are replaced by one section, "Package-level fields (withheld)", holding only the `PACKAGE_FIELDS_WITHHELD` notice; §4.7.2); "Task authority (separate channel)"; Reports to PKS; the EKS contribution record. An empty section states "(none)", except "Restricted records", which is omitted. In the EKS contribution record of an unattested briefing, the verification-reference, conflict and gap counts and the package status are replaced by "withheld (package not attested)".

#### 4.7.6 Notices

The four existing notices stay first, unchanged (`domain/briefing.py` l.42–49). Added to every G-3 briefing **[D]**:
- `NOT_SHOWN_IS_NOT_INAPPLICABLE`: "An item shown by identifier only, or excluded, is not thereby inapplicable; rank and disposition are not authority."
- `PACKAGE_IS_NOT_PERMISSION`: "Nothing in this briefing grants or denies permission to execute a task. An item's presence, rank or disposition is not permission; task authority is reported separately, as its source states it."
- When the package is attested, `ATTESTATION_IS_PKS_ACT`: "This package is briefed under a PKS attestation, which is a PKS act; EKS read it and did not verify it, and cannot detect an attestation left unchanged after the package changed."
- When the package is unattested [P §9.1], exactly once, `PACKAGE_FIELDS_WITHHELD` (fixed, byte-exact, ASCII): "The package-level fields of this package (criticality_depends_on, gaps, conflicts, residuals, verification references and its other descriptive fields) are withheld whole because the package is not attested by PKS. They are not edited, shortened or summarised: a package's fields are delivered whole only when the package is attested. Withheld does not mean empty or inapplicable."

When any restricted identifier appears, the two §4.8 constants follow, in that order.

### 4.8 N-3 disclosure: exact wording, placement, tests [P §6.3]

**Exact wording [D]** (fixed constants; byte-exact; ASCII straight quotes):

> **RESTRICTED_RECORDS_STATEMENT:** "Each restricted record is unresolved: PKS has marked it as mixed, or has not classified it, or has not attested its package. It is not established package knowledge, it was not used for relevance or ranking, and it grants no permission. Only PKS classifies, separates or resolves it."

> **RESTRICTED_RECORDS_DISCLOSURE (N-3):** "Anyone with repository access can search the repository for the identifiers listed as restricted and find the records themselves. This briefing supplies no link, path or excerpt for them, nor any path to a file that contains them, and EKS does not control access to them; EKS is not an access-control mechanism."

(The words "nor any path to a file that contains them" are added to Draft 1's text so that the disclosure states the §8.2 rule. "or has not attested its package" is added for §8.1.)

**Placement [D].** Whenever any restricted identifier appears in a briefing or refusal output:
1. JSON: in `result.restricted_records.statement` and `.disclosure` (briefing), and appended to `result.notices` after the existing and §4.7.6 notices (briefing), or to the refusal result's `notices` (refusal);
2. Markdown: in "Notices", and directly under "Restricted records (n)" before the list (briefing); in a "Notices" section of a refusal naming a restricted identifier;
3. in the authority channel's `not_safely_established` group note (§4.9), the disclosure is repeated;
4. when no restricted identifier appears, neither constant appears.

**Tests:** AC-11, AC-12, FC-12.

### 4.9 N-4: task-authority channel and package-knowledge channel [P §8.3]

**Principle applied.** The launch commission §4 item 7 and the N-4 principle (recording note §6). A governed authority statement may be reported as authority, with the source identity needed for provenance. It must not expose the rest of a restricted record. EKS performs no classification or decomposition of PKS records.

**Channels [D].**

| | Package-knowledge channel | Task-authority channel |
|---|---|---|
| Output keys | `dispositions`, `full_content`, `selected_references`, `restricted_records`, `verification_references`, package-level fields | `task_authority` only |
| Inputs | package at the resolution commit; sourced IN-04b/IN-05 | `--authority` (IN-07a); authority records at the resolution commit (IN-07b); for collision detection only, restricted records' `id` and restricted files |
| Never reads | any authority input or record | any item's extract, prose or other content field |
| Labels | the package's own `authority` field, as the source states it | "task authority, as its source states it; EKS grants or denies nothing" |

**Isolation [D].** I-1: the selection pipeline takes no authority input; changing `--authority` changes no package-channel key. I-2: authority statements never appear in the package channel; restricted content never appears in the authority channel. I-3: prose conditions are reported `UNEVALUATED`, with their source. I-4: EKS grants and denies nothing, and the exit code does not depend on the authority channel.

**Entry states** (one per distinct `--authority` value, input order, first occurrence kept):

| State | When | Shows |
|---|---|---|
| `REPORTED` | record resolves at the commit; row located once; (path, row) is not a restricted record; the record file is not a restricted file | the statement as the source states it; source = path, row id, resolution commit, blob id; `conditions: UNEVALUATED` where prose |
| `NOT_LOCATED` | path absent at the commit, not a file, not UTF-8, or row not found | the reference as supplied (path replaced per §4.7.4 if restricted) and the reason |
| `AMBIGUOUS` | row located more than once | the reference (same replacement) and the candidate count; no statement chosen |
| **`AUTHORITY_NOT_SAFELY_ESTABLISHED`** [P §8.3] | (path, row) is a restricted record of the resolved package, and PKS has supplied no governed separated representation (A-5) | in the group `not_safely_established`: the restricted record as `{id, flag}` only (§4.7.3); the group's fixed note below; the N-3 disclosure |
| `REPORTED` (path withheld) [P §9.2] | row located once; (path, row) is not a restricted record; but its record file is a **restricted file** (§4.7.4) | the statement as the source states it; **source identity = the record ID (row id) and the pinned resolution commit**; path and blob id given as `WITHHELD_RESTRICTED_FILE`; `conditions: UNEVALUATED` where prose. The task proceeds. |

Fixed group note [P §8.3]: "Authority not safely established. These task-authority statements are held in restricted package records and cannot be reported without exposing them. EKS does not separate PKS records and neither grants nor denies authority. The task pauses and returns to the Principal."

[P §8.3, §9.2] A task whose briefing lists any `AUTHORITY_NOT_SAFELY_ESTABLISHED` entry **pauses and returns to the Principal**. The pause applies **only** when the authority row is itself a restricted record. A row reported with its path withheld does not pause the task. The pause is the task's operational obligation, stated in the briefing. EKS enforces nothing and its exit code is unaffected (I-4). The obligation's binding effect on engineering sessions would come from the process documents, not from the tool. [R] Adding it to the EKS-85 L1 instruction is a separate authorised change, not proposed here.

For a colliding `--authority` value, `result.request` echoes `#<id>` only, and the observation records the bare id only.

[A-5] A "PKS-governed separated representation" is a structured package field, defined by PKS, that points from a mixed record to a separate, governed authority record that is not restricted. None exists. Until PKS defines one (deliverable 2), every collision is `AUTHORITY_NOT_SAFELY_ESTABLISHED`.

**Out of scope:** how a row is located within a decision record (deliverable 3). Until it is defined, no entry can reach `REPORTED`. The states, labels and isolation rules above stand regardless.

### 4.10 Identity and reproducibility (B-4; Draft 5.9 §6.4)

**[D] Five separate identities** in `execution_identity`:

| Identity | Content | Complete when |
|---|---|---|
| **1 Source snapshot** | resolution commit; head state; history fingerprint (metadata, §4.3 item 6); shallow flag; grafts present; replacement disabled; for each cited source (package, schema, plan, target paths, authority records): path and blob id, or `absent` | the commit resolved, replacement disabled, the repository not shallow, no grafts, and every source read from the commit |
| **2 Tool implementation** | every module the run imported from inside the repository (including `scripts/knowledgeos/__init__.py` and `scripts/knowledgeos/governance/__init__.py`, §2.5): repository path and blob id at the resolution commit; `clean` (each imported file's working-tree content equals its blob at the commit, and no imported module came from an untracked file); the selection and ordering rule identifiers `EKS-G3-SEL-2`, `EKS-G3-ORD-2` | every imported repository module tracked and clean |
| **3 Dependency** | every imported module from outside the repository and outside the interpreter's standard library: distribution name and version, and a content hash of its installed files (for PyYAML: the package directory, including any compiled extension), against a **declared** dependency identity (a lock or an equivalent manifest) | a declared dependency identity exists and every imported dependency matches it |
| **4 Runtime** | interpreter implementation, version and build; standard-library location class (not a local path); platform; Git version | all recorded |
| **5 Configuration** | the argument vector with repository paths relative (paths outside masked as today); `format`; environment that can affect the run (`PYTHONPATH` set or not, `PYTHONNOUSERSITE`, `PYTHONIOENCODING`, `-I` in use or not); stdout encoding; the package contract version and the PKS package-scope rule identity if the package declares them in structured fields, else `MISSING` | all recorded, no `MISSING` |

**Two claims, kept apart [D]:**
- `source_snapshot_reproducible: true` only if identity 1 is complete. The same source snapshot and request then give the same `result` with the same tool, dependencies, runtime and configuration.
- `execution: REPRODUCIBLE` only if identities 1–5 are all complete. **Otherwise `NOT_REPRODUCIBLE`, the default**, listing every incomplete identity and missing component.

[F→consequence] The repository has no declared Python dependency identity (§2.5), and neither package declares a contract version or a scope-rule identity (§2.6). So **every** briefing under this ADR would be `execution: NOT_REPRODUCIBLE` until both exist. Creating them is outside this ADR. Draft 5.9 IN-14 also holds: without the scope-rule identity, no validation task runs. This ADR records versions; it locks nothing (Draft 5.9 §6.4).

**Dirty or unidentified tool [D]** (Draft 5.9 §6.4 options): option 3 outside validation, option 1 within it. Such a run is permitted only as a labelled `NOT_REPRODUCIBLE` diagnostic run and is **never validation evidence**. Option 2 (capture the executed state) is not adopted: storing that state would need a write location that Q-5/DQ-8.4 have not settled.

The identities sit in the envelope. In an unattested briefing, restricted-file paths and blob ids within them are replaced per §4.7.4 and kept in the observation record.

### 4.11 Failure, ambiguity and dirty-tree behaviour (Draft 5.9 §6.5)

[D] Existing refusals and boundary errors keep their codes (§2.1, §2.3, §2.4). Additions:

| Condition | Behaviour | Exit |
|---|---|---|
| `HEAD` unborn or unreadable; Git not runnable; root not inside a work tree | no resolution commit, no briefing; boundary error on stderr; no observation | 2 |
| detached `HEAD` | resolves; `head_state: detached` recorded and shown (reported, not silently resolved) | — |
| shallow repository, grafts present | briefing issued; identity 1 incomplete; reported | 0 |
| package or schema outside the repository, or absent at the resolution commit (incl. working-tree-only) | refusal `SOURCE_UNAVAILABLE` "not at the resolution commit"; observation recorded | 1 |
| cited input with uncommitted change | reported in `dirty_inputs` (kind: modified, deleted, untracked; restricted-file paths replaced per §4.7.4); does not block; the briefing states it reflects the committed snapshot | 0 |
| imported tool file dirty or untracked | `NOT_REPRODUCIBLE`, files named; does not block | 0 |
| package drift (§4.3 item 4) | reported | 0 |
| attestation absent, invalid or contradicted | unattested; reported (§4.4) | 0 |
| plan states of §4.5 | inputs unsourced; reported | 0 |
| target path absent at the commit | reported `absent`; no R3 evidence | 0 |
| unrecognised mixed marker | `CLASSIFICATION_GAP`; counted in `pks_reports` | 0 |
| restricted record id not opaque | refusal `MALFORMED_PACKAGE`; id not echoed | 1 |
| verbatim failure on a restricted record | refusal naming `<id> (<flag>)` only | 1 |
| unbounded or malformed criticality condition | EC-3; reported | 0 |
| malformed `applies_to_paths` | R2 not evaluable for that item; reported | 0 |
| authority not located, ambiguous, restricted | per §4.9 | 0 |
| ambiguous revision label, unresolved plan identifier | never resolved; only canonical paths resolve | — |
| conflicts, superseded items | carried as the package states them (attested); withheld whole with the other package-level fields (unattested, §4.7.2); never resolved; disposition unaffected | — |
| unattested package | package-level fields withheld whole; `PACKAGE_FIELDS_WITHHELD` notice; fail-safe internal (§4.7.2, §4.6.3) | 0 |
| authority row in a restricted file, row not restricted | `REPORTED` with record ID and resolution commit; path withheld; task proceeds (§4.9) | 0 |

The tool never resolves an ambiguity by choosing a candidate, never substitutes working-tree content, and never presents a partial briefing as complete. This ADR introduces no briefing that claims to reflect the working tree.

### 4.12 "pre-G-3 contract" label for the current tool [P §8.1]

[P] Until the G-3 contract is implemented, briefings produced by the current tool are labelled **"pre-G-3 contract"** and are not described as C-4-compliant.

[D] The label text: **"pre-G-3 contract: produced under the briefing contract in force before the G-3 ADR; not described as C-4-compliant."** G-3 briefings carry `contract: "G-3"` (§4.7.1), so the two kinds can be told apart.

[F/R] Making the current tool print the label is a code change. This ADR does not authorise it (§14). Until a separately authorised change, the label is applied where current-tool briefings are cited or recorded, beside the unedited EKS contribution record (EKS-85 asks for that record to be copied unedited). Which records and who applies the label are for the Principal to direct.

---

## 5. Alternatives considered

| Alternative | Outcome | Reason |
|---|---|---|
| Ranking only, no dispositions | rejected | §5 cl. 1 requires four dispositions |
| Drop non-relevant critical items | not available | G3-Q1 |
| Undetermined relevance → FULL_CONTENT for critical items | rejected | G3-Q1: "every other critical item still listed by id" |
| `--path` doubles as planned target path | rejected | merges IN-04a and IN-04b (Draft 5.9 §7.1) |
| Plan provenance by code span or token occurrence (Draft 1) | withdrawn | B-1; §8.4 |
| Depth-1 path neighbourhood as a contract signal | rejected | follows references (graph traversal) |
| Infer mixed status or attestation from prose | not available | C-4; §8.1 |
| Item markers alone release items (no attestation) | not available | §8.1 makes the package attestation the release condition |
| Pin to `reviewed_at_commit` or the needs-log commit | rejected | §4.3 |
| Root-commit list as repository identity (Draft 1) | withdrawn | B-4; kept only as a labelled fingerprint |
| Capture executed tool state (option 2) | rejected | §4.10 |
| Refuse on a missing attestation or marker | rejected | it would hide critical items entirely, contrary to C-4's visibility rule |

---

## 6. Consequences

**Positive [I].** Every item is accounted for exactly once. Relevance and order are pure functions of recorded inputs. Source content is pinned. Restricted content cannot appear in either channel, by allowlist. Release from restriction is a single, visible PKS act. The current contract survives as an identified degenerate baseline. Every later arm can be identified by rule over one snapshot.

**Costs and risks [I], stated plainly:**
- **C-a.** Both existing package files are unattested (§2.6). Until PKS attests a package, a G-3 briefing of it shows identifiers and flags only.
- **C-b.** No structured plan section exists, so no G-3 briefing can be task-ranked yet (§4.5). Attested packages would be briefed in UNCONDITIONED mode, equal to today's item content.
- **C-c.** With free-text `criticality_depends_on` (both files), nothing can be excluded.
- **C-d.** Execution reproducibility is unreachable until a declared dependency identity and PKS's contract-version and scope-rule fields exist. No validation task can run before the scope-rule identity exists (IN-14).
- **C-e.** Under §8.2 the shared decision-record file cannot be printed in unattested briefings. Authority rows in that file are reported with record ID and resolution commit only (§9.2). A reader must locate the row by searching for the ID.
- **C-k.** An unattested briefing shows no conflicts, gaps, residuals or verification references (§9.1). The reader learns only that they are withheld, not whether any exist.
- **C-f.** Reading packages from Git changes behaviour for uncommitted packages. Tests using packages outside a repository (e.g. `tests/test_cli_briefing.py` l.122–128) would need Git fixtures.
- **C-g.** Output keys, Markdown sections, the observation schema (v3) and the contribution record change shape. Consumers would need the new contract.
- **C-h.** R3 is an unproven hypothesis and inactive (B-10).
- **C-i.** The authority channel cannot reach `REPORTED` until deliverable 3 defines row location.
- **C-j.** The EKS-85 L1 instruction would need separate authorised changes for the new fields and for the pause obligation.

**Not changed.** DEC-1 stays in force as written until this ADR is accepted. Acceptance changes the contract only. It authorises no code, test, package, plan-format or instruction change (launch commission §3, §6; Draft 5.9 §4.1).

---

## 7. Acceptance criteria and failure cases (testable)

Each is a test obligation for a later, separately authorised implementation; none is written here. Tests use synthetic packages in temporary Git repositories (`tests/test_architecture.py` l.64–90: no product data in EKS).

### 7.1 Acceptance criteria

| Id | Criterion | How tested |
|---|---|---|
| AC-01 | Every item appears exactly once, in `dispositions` or in `restricted_records.records`, with exactly one disposition. | property test, packages of 1–60 items, attested and unattested |
| AC-02 | `result` is byte-identical for identical source-snapshot identity, rule identities and request, across runs and working-tree states. | dirty an uncited and a cited file between runs |
| AC-03 | No EC item, no restricted record and no UNDETERMINED item is EXCLUDED. | property test over §4.6.5 |
| AC-04 | Each item's disposition equals its row T1–T8. | table-driven, one case per row |
| AC-05 | Ledger order equals §4.6.6; ties break by package index; restricted list ordered by code point of id. | ordering tests |
| AC-06 | Task text, `--authority` and any needs-log file change no package-channel key. | vary each alone |
| AC-07 | With no structured plan section, every `--target-path` and `--ref` is unsourced, mode is UNCONDITIONED, `signals` shows R1 and R3 INACTIVE, and `--ref` still resolves scope as today. | plan fixtures: none, prose-only, code spans |
| AC-08 | `critical` and `criticality_depends_on` carried byte-unchanged (attested; withheld whole when unattested, AC-24); list and mapping forms of free-text conditions make every item EC; a bounded `affects` list makes exactly those items EC; an unknown id makes the condition unbounded. | fail-safe cases |
| AC-09 | Every source is read from the resolution commit: uncommitted edits to package, schema, plan or target file change no disposition and appear in `dirty_inputs`. | Git fixture |
| AC-10 | **Allowlist (B-3):** in every representation of §4.7.3 (JSON, Markdown, ledger, PKS reports, authority channel, refusal messages, request echo, observation), each element referring to a restricted record contains only its id, its flag, and text identical for all restricted records in that output. | (i) JSON: each restricted object's key set equals `{id, flag}` exactly; restricted ids are absent from `dispositions` and per-record `pks_reports`. (ii) Markdown and messages: after removing every restricted id, every flag and the briefing-constant strings, the lines and clauses that mention a restricted id are identical across all restricted records. (iii) A differential test: two packages differing only in a restricted record's other fields (rank position, criticality, source, extract, kind) give byte-identical outputs. |
| AC-11 | When any restricted id appears, both §4.8 constants appear byte-exactly in the places of §4.8 (JSON notices order; under the heading before the list; in the authority group note). | exact-string and position tests |
| AC-12 | When no restricted id appears, neither constant appears. | negative test |
| AC-13 | Restricted records are not relevance inputs: changing their fields changes no clean item's relevance, disposition or rank. | mutation test |
| AC-14 | A colliding `--authority` gives an entry in `not_safely_established` with keys exactly `{id, flag}`, the fixed §8.3 note and the disclosure; the echo shows `#<id>` only; the exit code is unchanged. | collision fixture |
| AC-15 | Every briefing carries the five identities, `source_snapshot_reproducible` and `execution`; with no declared dependency identity, `execution` is `NOT_REPRODUCIBLE` and names identity 3; a dirty imported tool file, a shallow clone or grafts are named. | identity fixtures |
| AC-16 | `EKS-G3-SEL-2` and `EKS-G3-ORD-2` appear in every briefing. | constant test |
| AC-17 | The §4.7.6 notices appear as specified. | exact-string test |
| AC-18 | Domain purity holds; Git access stays in adapters. | `tests/test_architecture.py` l.43–61; `test_t10_git_access_lives_only_in_an_adapter` (`tests/test_extract_verification.py` l.336) |
| AC-19 | An attested package in UNCONDITIONED mode with no conditions gives the same item content as the current contract. | comparison fixture |
| AC-20 | Whole-identifier rule (B-2): `ABC.1` matches in "see ABC.1." and "`ABC.1`", and not in `ABC.10`, `ABC.1.0`, `ABC.1_2`, `ABC.1-2`, `XABC.1`, `x.ABC.1`; `D-1` does not match in `D-10` or `XD-1`. | matcher unit tests (the matcher is tested although R3 is inactive) |
| AC-21 | Strict locator (§8.2): in an unattested briefing, no path or blob id of any restricted file appears anywhere in the output, including `package_sources`, identity lines, `execution_identity`, `dirty_inputs` and the authority channel (also in `REPORTED` entries with path withheld, §9.2); each is `WITHHELD_RESTRICTED_FILE`; the observation keeps the full values. | scan output for every restricted file path and blob id |
| AC-22 | Attestation states: each row of §4.4 gives the stated state and the unattested treatment; no attestation state refuses. | attestation fixtures |
| AC-23 | An item marked `not_mixed` in an unattested package stays restricted with `CLASSIFICATION_GAP`. | fixture |
| AC-24 | Withhold whole (§9.1): for an unattested package, (i) the keys `conflicts`, `gaps`, `criticality_depends_on`, `external_dependencies`, `residuals_note` and `verification_references` are absent; (ii) `package` has exactly the keys `{package, knowledge_id, reviewed_at_commit}`; (iii) `package_fields` is `WITHHELD_UNATTESTED`; (iv) `PACKAGE_FIELDS_WITHHELD` appears byte-exactly once in JSON notices and once in Markdown; (v) no substring of length ≥ 8 of any withheld field's serialised value appears in the output, unless it also occurs in a kept identifier; (vi) the fail-safe still computes (unbounded count reported). For an attested package, each of these fields is byte-identical to the package; the notice is absent. | fixtures: both existing package shapes (list and mapping `criticality_depends_on`), attested and unattested |
| AC-25 | Record ID and commit (§9.2): an `--authority` row not in the package, in a file that is a restricted file, gives `REPORTED` with the statement, source `{record_id, resolution_commit}`, path and blob `WITHHELD_RESTRICTED_FILE`, no pause note and an unchanged exit code; a row that is itself a restricted record still gives `AUTHORITY_NOT_SAFELY_ESTABLISHED` (AC-14). | shared-file fixture with one restricted item and one non-item authority row (row location by a test double until deliverable 3) |

### 7.2 Failure cases

| Id | Input | Required outcome |
|---|---|---|
| FC-01 | unborn `HEAD` | exit 2; no briefing; no observation |
| FC-02 | package only in the working tree | `SOURCE_UNAVAILABLE`, exit 1, observation recorded |
| FC-03 | package outside the repository | `SOURCE_UNAVAILABLE`, exit 1 |
| FC-04 | detached `HEAD` | briefing; `head_state: detached` |
| FC-05 | `--target-path` that occurs in the plan as a code span, no structured section | `TARGET_PATH_UNSOURCED: no structured plan section` |
| FC-06 | `--plan` absent at the commit | `PLAN_UNRESOLVED`; all unsourced |
| FC-07 | `mixed_record_status: maybe` in an unattested package | `CLASSIFICATION_GAP`; unrecognised count reported; value not echoed |
| FC-08 | restricted id `docs/x.md#L3` | refusal `MALFORMED_PACKAGE`; id absent from output |
| FC-09 | verbatim mismatch in a restricted record | refusal naming `<id> (<flag>)` only |
| FC-10 | attested package, `criticality_depends_on: {K-1: "text"}`, a NOT_MATCHED non-critical item (with a later structured plan) | ID_ONLY, not EXCLUDED |
| FC-11 | authority row located twice | `AMBIGUOUS`; no statement chosen |
| FC-12 | refusal naming a restricted id | both §4.8 constants in its `notices` and Markdown "Notices" |
| FC-13 | `scripts/knowledgeos/__init__.py` modified | `NOT_REPRODUCIBLE`, file named; briefing issued |
| FC-14 | target file cites `D-10`; package holds `D-1`, `D-10` (R3 activated in a test double) | R3 matches `D-10` only |
| FC-15 | `applies_to_paths: ["src/*/x"]` | R2 not evaluable for that item; `MALFORMED_PATH_SCOPE` |
| FC-16 | target file contains `ABC.10` and `ABC.1.0`; package holds `ABC.1` (R3 activated in a test double) | no match for `ABC.1` |
| FC-17 | `pks_attestation` with `no_mixed_records: "true"` (a string) | `ATTESTATION_INVALID: assertion not true`; unattested |
| FC-18 | valid attestation and one item marked `mixed` | `ATTESTATION_CONTRADICTED`; unattested; that item `MIXED_UNRESOLVED`, the rest `CLASSIFICATION_GAP` |
| FC-19 | attestation `act` absent at the commit | `ATTESTATION_INVALID: act not found`; unattested |
| FC-20 | unattested package whose `criticality_depends_on` names `D-371` in prose, and whose `gaps` quote a row | neither text appears in the output; `PACKAGE_FIELDS_WITHHELD` once; `CRITICALITY_CONDITION_UNBOUNDED` reported by count |
| FC-21 | unattested package; `--authority <shared decision-record file>#D-504`, where D-504 is not a package item | `REPORTED`; source = `D-504` + resolution commit; path `WITHHELD_RESTRICTED_FILE`; no pause; exit 0 |

---

## 8. Placement and tests

- **This ADR.** EKS ADR placement is unresolved (ADR:OQ-2; the resolver returns PENDING, Draft 5.9 §13.1). The author writes nothing. If the Principal accepts it, recording falls under the curator's standing permission (decision record §7.4), in the interim G-3 locations (§7.5). No permanent location is proposed.
- **Code layers (for a later implementation, not authorised).** Pipeline §4.6 and the constants of §4.7.6, §4.8, §4.9 and §4.12: `domain/briefing.py` (pure). Sequencing: `application/briefing.py`. Git snapshot reading, dirty state, identities and the attestation's act existence check: adapters beside `adapters/git_source_lines.py` and `adapters/checkout_facts.py`. Rendering and redaction: `adapters/briefing_output.py`. The product-independence tests constrain all of it (`tests/test_architecture.py` l.64–90).
- **Tests.** AC-01…AC-23 and FC-01…FC-19, written RED first under their own authorisation. Current tests that pin `critical`/`by_reference`, working-tree packages and `head_commit` timing would be revised in the same authorised slice.

---

## 9. Response to findings B-1 … B-10

| Finding | Response | Where |
|---|---|---|
| **B-1** Plan occurrence is not approval | Corrected as §8.4 directs. Approval comes only from a structured plan location. The ADR states the five things EKS must read from it (path, declared in-force status, approval-act reference recorded not evaluated, approved target list, approved reference list), not the plan format. Rejected, superseded, historical, example and excluded values are outside the lists by construction. No plan has such a section, so R1 and R3 are INACTIVE, target paths are unsourced and the mode is UNCONDITIONED. No prose interpretation. | §4.5, §4.6.4, AC-07, FC-05, FC-06 |
| **B-2** Token boundary versus grammar | Corrected. The boundary uses the grammar's own class, with a rule for a trailing dot. Tests cover `ABC.1`/`ABC.10`/`ABC.1.0`/`XABC.1`/sentence-final dot. | §4.6.4, AC-20, FC-14, FC-16 |
| **B-3** Restricted ledger exposes metadata | Corrected. A positive allowlist (id, flag, text identical for all restricted records) applies to every representation. Restricted records were removed from the ledger and from per-record PKS reports; clause numbers were removed from refusals; the list is ordered by id only; the authority channel gives `{id, flag}`; observation schema v3 likewise. AC-10 is now an allowlist test with a key-set check and a differential test. | §4.6.1, §4.6.6, §4.7.3, AC-10 |
| **B-4** Repository identity and runtime | Corrected. Root commits are a **history fingerprint**, with its limits, and the source snapshot no longer depends on it. Five identities are separate. Tool identity covers every imported repository module (Draft 1's A-7 was false). Dependency identity requires a declared lock or equivalent, which does not exist. Two claims are kept apart: source-snapshot reproducible and execution REPRODUCIBLE. NOT_REPRODUCIBLE is the default and is the result today. Replacement objects are disabled; shallow clones and grafts are reported. | §4.3, §4.10, AC-15, FC-13 |
| **B-5** Shared-file locator | Applied as §8.2: strict, file-level; the package file is included. | §4.1, §4.7.4, AC-21 |
| **B-6** Package-level prose | Applied as §8.1: attested packages carry package-level fields unchanged. Unattested packages: returned in Draft 2 as RP-5 and **applied as §9.1 in Draft 2.1**: withheld whole, one fixed notice, never edited; fail-safe internal. | §4.7.2, §4.7.6, AC-24, FC-20 |
| **B-7** Withheld authority | Applied as §8.3: "authority not safely established"; the task pauses and returns to the Principal; EKS grants and denies nothing; exit code unaffected. Adjacent case returned in Draft 2 as RP-6 and **applied as §9.2 in Draft 2.1**: record ID and resolution commit, path withheld, the task proceeds. | §4.9, AC-14, AC-25, FC-21 |
| **B-8** Current contract and C-4 transition | Applied as §8.1: C-4 is implemented through the G-3 contract via attestation; current-tool output labelled "pre-G-3 contract", not described as C-4-compliant. No transition exception. | §4.4, §4.12 |
| **B-9** Package population | Verified and narrowed: one package file in the package location (`organisation.yaml`) plus one non-authoritative draft the parser accepts; neither has a marker or attestation; two EKP YAML files are not briefing packages. Method and limit stated. | §2.6 |
| **B-10** R3 over-ranking | Recorded as an unproven hypothesis for the validation protocol; no claim made; R3 is inactive. | §4.6.4, §6 C-h |
| Review D-2 note | SELECTED_REFERENCE terminology note added: a retained reference is distinguished from a selected one by `relevance_state`. | §4.1, §4.6.5 |

---

## 10. Traceability to every accepted decision

| Source | Decision or requirement | Where met | Status |
|---|---|---|---|
| Decision record §1 G3-Q1 | task-ranked, nothing dropped; deterministic; no free text; ADR first | §4.6.4–§4.6.6; AC-01, AC-03 | preserved; ranking inactive until a plan section exists (§8.4) |
| §1 G3-Q2 | three categories; authority with the task | §4.7.6, §4.9 | preserved |
| §1 G3-Q3 | path cited; hash pinned by tool | §4.3; no author writes a hash (also §4.4 A-2) | preserved |
| §1 G3-Q4 | reviewed Membership package as validation context | untouched; the ADR is package-independent | preserved |
| §1 Authorship | — | header | superseded for the ADR by §7.1, followed |
| §1 Measurement | descriptive now; sign test from 6 | untouched; no claim of improvement (§1.1, §6) | preserved |
| §5 cl. 1 | four dispositions; no critical exclusion; relevance without free text; ranking; tie-breaking; references; unresolved/conflicting/unavailable | §4.1, §4.6.5, §4.6.6, §4.11 | preserved |
| §5 cl. 2 | resolved identity; blob optional; labels metadata; no working-tree substitution; failures reported | §4.3, §4.11 | preserved |
| §5 cl. 3 | no permission inferred; authority states reported | §4.7.6, §4.9 | preserved |
| §5 cl. 4 | Membership choice authorises no curation | §14 | preserved |
| §5 cl. 5 | measurement specification | untouched (protocol) | preserved |
| §5 cl. 6 | earlier acts not revoked | §14 | preserved |
| §6.1 C-4 | bare id + flag; no briefing-supplied locator; searchable; EKS not access control; visibility does not alone trigger stop; PKS alone classifies | §4.6.2, §4.7.3, §4.7.4, §4.8 | preserved (applied strictly) |
| §6.2 Q-6 | focused review done | context | — |
| §6.3 N-3 | the briefing itself discloses; wording and placement | §4.8; AC-11, AC-12, FC-12 | met |
| §7.1 Q-1 | fresh subagent authors; curator facts only | header | followed |
| §7.2 | one review; at most one correction | header; this is the one correction | followed |
| §7.3 | ADR drafting only | §14 | followed |
| §7.4 Q-5 | author writes no file | header | followed |
| §7.5 Q-7 | interim locations | §8 | followed |
| §7.6 | Q-2, Q-3, Q-4, DQ-8 deferred | §12 | not decided |
| §7.7 / launch §4 items 1–14 | ADR requirements | 1: §4.6.5 · 2: §4.9 · 3: §4.3 · 4: §6, §14 · 5: §4.6.2, §4.7.3 · 6: §4.8 · 7: §4.9 · 8: §4.4, §4.6.2 · 9: §4.7.6, §4.9 I-1 · 10: AC-03 · 11: §4.6.4–§4.6.6 · 12: §4.3, §4.10 · 13: §4.11 · 14: §7 | addressed |
| **§8.1 RP-1/RP-3** | one attestation per package; attested → G-3 with package fields unchanged; unattested → C-4 id + flag; EKS reads, never issues; current tool labelled "pre-G-3 contract" | §4.4, §4.6.2, §4.7.2, §4.12; AC-22, AC-23 | applied; unattested package-level fields per §9.1 |
| **§8.2 RP-2** | strict file-level locator rule | §4.1, §4.7.4; AC-21 | applied; adjacent case per §9.2 |
| **§8.3 RP-4** | "authority not safely established"; pause and return; no grant or denial | §4.9; AC-14 | applied |
| **§8.4 B-1** | strict structured provenance; R1, R3 inactive; plan format a later decision | §4.5, §4.6.4; AC-07 | applied |
| **§9.1 RP-5** | unattested: package-level text fields withheld whole; one fixed notice; never edited; fail-safe internal | §4.6.3, §4.7.2, §4.7.5, §4.7.6; AC-24, FC-20 | applied |
| **§9.2 RP-6** | row in a withheld file: record ID + resolution commit as source identity; path withheld; task proceeds; pause only for restricted rows | §4.9; AC-25, FC-21 | applied |
| Recording note §6 N-4 | channels; PKS-governed separation; stop and return | §4.9 | applied |
| Review Part V §4 | preserve the listed principles | §0 last paragraph | preserved |
| Draft 5.9 §2.2 | return on any change to a decision | §13 | followed |
| Draft 5.9 §4.3 | criticality unchanged; fail-safe; `criticality_depends_on` preserved unchanged | §4.6.3; AC-08 | preserved: delivered whole (attested) or withheld whole, never edited (unattested, §9.1) |
| Draft 5.9 §4.4 | terminology | §4.1 | met |
| Draft 5.9 §6.3–§6.5 | pinned commit; identity; dirty tool; failures | §4.3, §4.10, §4.11 | met |
| Draft 5.9 §7.1–§7.3 | IN-04a/b/IN-11 apart; provenance; prohibited uses | §4.2, §4.5, §4.6.4 | met |
| Draft 5.9 §12 deliverable 1 | every listed element | §2, §4.2, §4.3, §4.6, §4.7, §4.10, §4.11 | addressed |
| DEC-1 §7.2–§7.4 (`8ad918cf6`) | no NLP, semantic search, embeddings, graph traversal; task text not interpreted; fail closed | §1.3, §4.6.4, §4.11 | preserved; the contract change is proposed for acceptance |

---

## 11. Assumptions

| Id | Assumption | If false |
|---|---|---|
| A-1 | (withdrawn: plan code spans no longer used) | — |
| A-2 | PKS keeps an attestation current with the package content it sits in. | A stale attestation would release a package EKS cannot check; stated in `ATTESTATION_IS_PKS_ACT`; UQ-1 |
| A-3 | PKS can express conditions with `affects`. | EC-3 applies; nothing excluded |
| A-4 | PKS can declare `applies_to_paths`. | R2 never evaluable |
| A-5 | PKS can define a governed separated authority representation. | collisions stay `AUTHORITY_NOT_SAFELY_ESTABLISHED` |
| A-6 | Item ids are opaque in practice (true for both files: `D-nnn`). | FC-08 refusals |
| A-7 | (withdrawn: shown false; tool identity widened, §4.10) | — |
| A-8 | (withdrawn: root commits are no longer an identity) | — |
| A-9 | The attestation's `act` path is not a restricted file. It is printed only for attested packages, which have none. | none within one briefing |

---

## 12. Unresolved questions (not return-to-Principal; for the reviewer or later deliverables)

- UQ-1. How PKS binds an attestation to the content it covers without an author writing a hash (PKS process; deliverable 2).
- UQ-2. Whether keeping restricted-file paths in the **observation record** (not the briefing) is consistent with §8.2. The ADR reads §8.2 as governing briefing output (§4.7.4).
- UQ-3. How the authority channel locates a row in a decision record (deliverable 3).
- UQ-4. The shape of the declared dependency identity (lock or manifest) and who owns it.
- UQ-5. Whether R3, once activated, should be limited to certain kinds of target file (B-10; protocol).
- UQ-6. Q-2, Q-3, Q-4 and DQ-8.1–8.4 remain deferred; the ADR depends on none of them.

---

## 13. Return-to-Principal items

**None open.** Draft 1's RP-1…RP-4 were answered in the decision record §8 and Draft 2's RP-5 and RP-6 in §9 (commit `3eb8b3b2d`). All six are applied above:

| Item | Answer | Applied in |
|---|---|---|
| RP-1, RP-3 | PKS package attestation; "pre-G-3 contract" label (§8.1) | §4.4, §4.6.2, §4.12 |
| RP-2 | strict, file-level locator rule (§8.2) | §4.1, §4.7.4 |
| RP-4 | "authority not safely established"; pause (§8.3) | §4.9 |
| RP-5 | unattested package-level fields withheld whole, one fixed notice, never edited, fail-safe internal (§9.1) | §4.6.3, §4.7.2, §4.7.5, §4.7.6 |
| RP-6 | record ID + resolution commit, path withheld, task proceeds (§9.2) | §4.9 |

[I] One reading made in applying §9.1 is stated for the reviewer. "And similar" is read as every package-level field other than the three identifiers `package`, `knowledge_id` and `reviewed_at_commit` (§4.7.2). If the Principal meant a narrower set, only §4.7.2's list and AC-24 change.

No other choice in this draft changes, to the author's knowledge, a selected option, a clarification, C-4, N-3, an authority boundary, a §8 or §9 answer or an existing decision. The reviewer should test that claim.

---

## 14. Authority boundary

This ADR is a proposal. It authorises nothing: no implementation, code or test, no change to `briefing.py` or to DEC-1, no PKS package or field change (including issuing any attestation), no plan-format change, no Membership package curation, review or promotion, no validation or replay, no Session A charter amendment, no change to the EKS-85 L1 instruction (including the "pre-G-3 contract" label or the pause obligation), no repository write, stage, commit, push or merge, and nothing listed in the launch commission §6 or the correction commission Part V §7. Earlier authority acts keep their scope (decision record §5 cl. 6). ADR acceptance is the Principal's separate act and authorises no downstream deliverable (§7.3).

**Verification statement (repeated).** Source HEAD read: `3595df6ddb8e958d499baecdf6e0cf35beaf1964`; no relevant change up to `6218df56bdd41962b87a6f831f21e9d270574cb6`. Draft corrected: Draft 1, SHA-256 `6861ba3a02656f60f2cb089922e9da8e462e210d758ceabe5a2135d140e8d0e3`. Review: `docs/eks/evaluation/20261209-0000-eks-118-g3-adr-draft1-principal-reviewer-review.md` at `3595df6dd`. Principal answers: decision record §8 at `3595df6dd`, §9 at `3eb8b3b2d0f6e358f745b5849498c39689cdf43e`. Draft 2.1 completed from Draft 2, SHA-256 `6d9a33f27c224e390af90c4cd0947b6c10a97a04e427a9b6bb35ed4a525887b3`. This is the author's own statement, not independent verification.

*Traceability:* EKS-118, G-3, deliverable 1 (Draft 5.9 §12); the one consolidated correction (decision record §7.2; review Part V), completed under §9.

**End of ADR draft 2.1**
