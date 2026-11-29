# EKS-103 Slice 1 revision 3: decision evidence for the independent review (DESIGN ONLY)

| Field | Value |
|---|---|
| **Status** | **DESIGN: revision 3, for the Principal's review.** Implementation is **not** authorised (PD-3). Nothing here is built. |
| **Supersedes** | §17–§19 of `20261129-1300-eks-operational-architecture-diagnosis.md`. Those sections stay as history. |
| **Addresses** | Review `20261129-1500-eks-103-independent-review.md`: OD-5, OD-6, OD-7, OD-8, OD-10, OD-12, OD-13. It also uses the Principal's ten failure cases, recorded in the EKS-103 story. |
| **Evidence commit** | `9530854c8` |
| **Labels** | [V] verified here against the repository; [I] inferred; [H] hypothesis; [R] recommendation; [P] Principal decision needed; [D] documentation-based. |

## 0. Revision summary (what changed from revision 2, and why)

| # | Revision 2 | Revision 3 | Driver |
|---|---|---|---|
| C-1 | `CONFLICT_SIGNAL` and an amend-type word list | **Both removed.** They are replaced by a purely structural *citing rows* list, plus an optional *co-citation* fact. No word list. | OD-5; commission B "remove if not deterministic without interpretation" |
| C-2 | `RESOLVED` and `LATER_REFERENCES` could both apply to one id | **Three orthogonal fields:** resolution status (exactly one), citing rows (a list), and run status (one per run) | OD-13 |
| C-3 | The `D-<n>[a-z]?` grammar and the first-cell rule built into EKS | A **convention profile** that the product side supplies (data). EKS code holds no product token. | OD-13; R-101 |
| C-4 | HEAD by default | **Explicit commits**, one for the plan and one for the record. Read from git objects, never from the working tree. There is an optional *recorded after* comparison commit. | OD-7 (stale/worktree); temporal correctness |
| C-5 | Ranges and clause references were missed | Ranges, clause qualifiers, suffixes, code spans, prefix collisions and other namespaces are all specified and tested | OD-7 |
| C-6 | Delivery as "path in the brief or the reviewer's stdout" | **Content embedded verbatim in the commission**, between markers. The path is a fallback only, with a defined and logged read step. Delivery counts as verifiable only if the commission is persisted. | Commission B; OD-6 |
| C-7 | Consumption = "the review cites the evidence id" | An **eight-rung ladder**, each rung with its observability. Id citation is declared a *compliance* measure. | OD-6; commission B |
| C-8 | Run rows in a stream (gitignored or uncommitted) | **The artifact is the run record.** It is committed next to the review report, so it travels with the branch and worktree. | OD-10; RC-8 |
| C-9 | O-1 … O-8 overlapping | Evaluated in a fixed precedence order, first match wins, and O-5's check is defined | OD-12 |
| C-10 | "Demonstrated necessary" | Necessity is an **[H]**, with an explicit reuse-first alternative (A0) as the comparison arm | OD-8 |

## 1. The design (Deliverable 1)

**Business need.** An independent reviewer judges an implementation against the decisions its plan cites. The reviewer needs the authoritative text of those decisions **as they stood at review time**. It should be exact, traceable to file, line and commit, and come with no interpretation from the tool.

**The capability (EKS, product-independent)** is `decision-evidence`. It is read-only and deterministic, and it takes four inputs:
- a plan, at a commit;
- one or more designated decision records, at a commit;
- a product-supplied convention profile;
- optionally, a later commit for comparison.

It produces one evidence artifact in JSON and Markdown. For each cited decision id the artifact holds:
- **resolution:** exactly one of `RESOLVED`, `NOT_FOUND`, `AMBIGUOUS` or `MALFORMED`;
- **the verbatim row**, the verbatim table header, the verbatim section heading, and the record's verbatim status line;
- **provenance:** path, line, commit, blob hash, line hash;
- **citing rows:** other rows in the record, at the record commit, that contain the id token. They are listed, never classified.
- **recorded after:** citing rows that exist at the comparison commit but not at the record commit. These are *candidates* only, and appear only when a comparison commit is given.

**The authority boundary** (unchanged; R0188; EKS-102 C-3). The tool **records and never decides**:
- It never says "complies", "superseded", "conflicts", "amends" or "refines".
- It derives no status word. The only status shown is the source's own text, verbatim.

**Trigger.** A PublicDigit slice enters independent review: the commissioning session prepares the review commission. **No hook** in Slice 1.

**Consumer.** The independent reviewer, who receives the evidence *content* inside the commission (§5).

**Observation.** The committed artifact and a delivery check. A consumption ladder states, rung by rung, what can and cannot be observed (§6).

**Necessity [H] (OD-8).** Nothing shows yet that this is necessary. The S-4 review found S4-2 without EKS.
- **Arm A0, the reuse-first alternative:** one line in the commission template ("quote verbatim, with `file:line@commit`, every decision row the plan cites; use `git show <commit>:<record>`").
- The command is argued only on properties A0 lacks:
  - determinism, the same output for the same inputs;
  - provenance per row, checkable by machine;
  - temporal pinning (`--record-at`);
  - verbatim fidelity checkable by machine (`verify`);
  - a committed run record.
- **[R]** The Slice 1 evaluation runs A0 and A1 (the command) on comparable reviews before any claim of value (§11, step 5).

## 2. Capability contract (Deliverable 2)

```
eks_path.py decision-evidence extract
    --plan <repo-relative path>         --plan-at <commit>          (required)
    --record <repo-relative path> …     --record-at <commit>        (required; ≥ 1 record)
    --profile <repo-relative path>      [--profile-at <commit>]     (required; default --record-at)
    [--compare-at <commit>]                                         (optional; for "recorded after")
    --out <dir>                                                     (writes <evidence-id>.json and .md atomically)

eks_path.py decision-evidence verify   --artifact <json>            (re-derives from git; byte-compare)
eks_path.py decision-evidence show     --artifact <json> --id <id>  (prints one entry; logs a read row)
eks_path.py decision-evidence check-delivery --artifact <json> --commission <file>
eks_path.py decision-evidence check-references --artifact <json> --report <file>
```

| Property | Contract |
|---|---|
| Side effects | `extract` writes only under `--out`. `show` appends one read row (§6). Nothing else is written. No network. |
| Sources | Everything is read with `git show <commit>:<path>`. The working tree is **never** read. Commits are resolved to full SHAs and recorded. |
| Exit codes | 0: every cited id `RESOLVED`. 1: completed, with at least one id `NOT_FOUND`, `AMBIGUOUS` or `MALFORMED`, or an extraction notice. 2: run-level failure (§7); no artifact rows are emitted. 3: internal or output error; no file is left behind. |
| Layers (existing EKS conventions; `tests/test_architecture.py`) | `domain/decision_evidence.py` (stdlib only): the tokenizer, row matcher and artifact model. `application/decision_evidence_service.py`: orchestration over ports, with no I/O. `adapters/git_source.py`: `git show` and `rev-parse`. `adapters/cli.py`: argument parsing. |
| Product independence | EKS code contains no product id prefix, no product path and no record name. A guard test asserts this. A second, non-PublicDigit profile in the tests proves the mechanism is general (§8, T-30). |
| Versioning | `tool_version` and `profile_sha256` are in the artifact and in the evidence id (OD-17). |

## 3. Extraction specification (Deliverable 3)

### 3.1 General mechanism (EKS) and product conventions (profile)
The mechanism is a tokenizer, a range expander, a qualifier attacher and a row locator. **Every product-specific element is a profile field.** The proposed profile format is JSON (stdlib only):

| Profile field | PublicDigit value (proposed) | Meaning |
|---|---|---|
| `id_pattern` | `D-(?P<num>[1-9][0-9]*)(?P<suffix>[a-z]?)` | the id grammar |
| `left_boundary` | `(?<![A-Za-z0-9_-])` | rejects `PD-1`, `TDD-3`, `SD-…`, `BD-…`, `x-D-1` |
| `right_boundary` | `(?![A-Za-z0-9_]\|-[A-Za-z0-9])` | rejects `D-12x…` and `D-1-2` |
| `range_connectors` | `…`, `...`, `–`, `—`, ` to ` | links two ids into a range |
| `range_max_span` | `60` | larger spans are not expanded (notice) |
| `range_includes_suffixed` | `false` | `D-80 … D-90` does not include `D-84a` (it is listed separately) |
| `qualifier_patterns` | ` ?\((?P<q>[0-9]+\|[a-z]\|[ivx]+\|[A-Z]-[0-9]+)\)`, ` (?P<q>T-[0-9]+)`, ` ?§ ?(?P<q>[0-9.]+)` | clause qualifiers, kept verbatim |
| `clause_marker_templates` | `({q})` | how a qualifier would appear inside a row; used only to *locate*, never to cut |
| `row_locator` | `{"kind": "table_first_cell", "strip": ["**"]}` | a row whose first cell, after trimming and stripping, **equals** the id |
| `status_locator` | `{"line_prefix": "**Status:**", "within_first_lines": 20}` | the record's own status line, verbatim |
| `non_ids` | `[]` | exact tokens the product declares are not decisions |

A profile is a **product input**. PKS supplies it, as EKS-102 C-3 and R-101 require. Where it is stored is **[P] PD-S1-1** (see §10, Q-1). The tests use fixture profiles.

### 3.2 Forms and rules

Counts are from `docs/plans/2026*.md` at `9530854c8` [V].

| Form | Example | Count | Rule |
|---|---|---|---|
| Standard | `D-205` | — | `id_pattern` |
| Suffixed id | `D-1a`, `D-84a` | 4 suffixed row ids in the record | The suffix is part of the id. `D-1a` is never truncated to `D-1`. |
| Clause qualifier, parenthesised number | `D-216 (1)`, `D-205(1)` | 111 | Resolve the base id. The qualifier is kept verbatim. The marker `(1)` is *located* in the row (character offsets), or reported as `marker_not_found`. The clause text is never sliced. |
| Clause qualifier, letter | `D-216(b)` | 20 | As above. **Collision:** if a row `D-216b` exists, the entry adds the fact `qualifier_letter_matches_suffixed_row: "D-216b"`. Nothing is mapped. |
| Clause qualifier, T-n | `D-439 T-4` | 1 | As above. The marker `(T-4)` is located in the D-439 row. |
| Section qualifier | `D-205 §2` | 63 | As above. |
| Parenthesised word | `D-12 (scope)` | about 12 | Not a qualifier (no pattern matches). It is ignored, and the id is extracted plain. |
| Range | `D-383 … D-414`, `D-383…D-414` | 58 + 5 | Expanded to unsuffixed members if the span is at most `range_max_span`. Each member is resolved. Members absent from the record are listed under `range_members_absent` (not `NOT_FOUND`, since the plan did not cite them individually). A reversed or over-span range gives the notice `RANGE_NOT_EXPANDED`, and both endpoints are still resolved. |
| Prose | "decisions 383 to 414", "D-383 and the next three" | — | **Not extracted.** This is a stated false negative. |
| Inside backticks | `` `D-388` `` | — | **Extracted.** A code span is not a reason to skip (OD-7). |
| Prefix collisions | `PD-1`, `TDD-3`, `SD-4`, `XD-2` | 49 / 26 / 166 / 33 | Rejected by `left_boundary` |
| Other namespaces | `D-S3-4`, `D-ENT-1`, `D-COR-2`, `D-SN-1` | 35 / 24 / 11 | Rejected by `id_pattern` (a digit must follow `D-`) |
| The same grammar from another record | a plan cites another record's `D-5` | unknown | **Undecidable from text.** The entry always names the record it resolved in, and the artifact carries `namespace_assumption: "all ids resolved against the designated records only"`. See §10, Q-3. |
| Duplicates | `D-388` cited 4 times in the S-4 plan | — | One entry, listing all plan line numbers |
| Malformed | `D-01`, `D-` | — | `MALFORMED`, with the token verbatim; not resolved |
| Wrapped across lines | `D-383 …⏎D-414` | — | Not joined. Two separate ids, plus the notice `POSSIBLE_WRAPPED_RANGE` when a line ends with a connector. |

### 3.3 Row matching facts in the current record [V]
- The designated record (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, 2,784 lines) has **452 unique exact first-cell ids**: 448 `D-n` and 4 suffixed. There are **0 exact duplicates**.
- One cross-reference table has first cells *starting* with an id plus text (line 254, `| D-1 multi-organisation |`). It is **not** a match under exact equality. It does appear among the **citing rows** of D-1.
- So `AMBIGUOUS` cannot occur on today's record. It stays specified and tested with fixtures (failure case 5's structural cousin), because records change.
- The tables have different headers. That is why each entry carries its **own table header line verbatim**: the reader sees the columns, and the tool interprets none.

## 4. Evidence output specification (Deliverable 4)

JSON is canonical. Markdown is a faithful rendering of the JSON. Field names are fixed:

```json
{
  "schema": "eks.decision-evidence/1",
  "evidence_id": "sha256(canonical inputs)",
  "tool_version": "…", "profile": {"path": "…", "commit": "…", "sha256": "…"},
  "plan": {"path": "…", "commit": "<full sha>", "blob": "…"},
  "records": [{"path": "…", "commit": "<full sha>", "blob": "…",
               "status_line": {"text": "<verbatim>", "line": 3} }],
  "compare_at": null,
  "run_status": "COMPLETED",
  "namespace_assumption": "all ids resolved against the designated records only",
  "notices": [{"code": "RANGE_NOT_EXPANDED", "plan_line": 41, "text": "<verbatim token>"}],
  "entries": [{
    "id": "D-388",
    "cited_as": [{"plan_line": 22, "token": "D-388", "qualifier": null}],
    "resolution": "RESOLVED",
    "rows": [{"record": "…", "line": 2408, "line_sha256": "…",
              "text": "<verbatim line>",
              "table_header": {"line": 2401, "text": "<verbatim>"},
              "section_heading": {"line": 2390, "text": "<verbatim>"},
              "clause_markers": [{"qualifier": "1", "marker": "(1)", "offsets": [123]}] }],
    "citing_rows": [{"record": "…", "line": 2728, "row_id_cell": "<verbatim first cell>",
                     "also_cites_plan_ids": ["D-439"]}],
    "recorded_after": []
  }]
}
```

*(Some lines are verified and some are illustrative.)*
- **Verified [V]:** line 2408 for D-388 and line 2728 for D-439, at `43c35a7dc`.
- **Verified [V]:** at `6c8ed76ea`, the D-440 row (line 2734) cites D-388 and D-439; at `43c35a7dc` it is absent.
- **Illustrative:** the table-header and heading line numbers in the example.

**Rules.**
- **Verbatim.** `text` is the exact line bytes decoded as UTF-8, with no trimming. A row with `<br>`, Markdown or quotes is emitted as it is (failure case 9).
- **Source-supported status only.** The only status shown is `status_line.text`, verbatim, and the row's own cells inside `text`. The tool derives **no status word** (failure case 3).
  - If the profile's locator finds nothing, the field is `{"text": null, "gap": "STATUS_LINE_NOT_FOUND"}`.
- **Citing rows** are other rows, in the record at `--record-at`, that contain the id token under the same tokenizer.
  - Each is shown with its first cell verbatim, and `also_cites_plan_ids`: the other plan-cited ids it also contains. That is a set intersection. It is not a conflict claim and not an amendment claim (C-1; failure case 5).
  - Superseded is never determined (failure case 4).
- **`recorded_after`.** Present only with `--compare-at`. It lists citing rows that exist at `compare_at` but not at `record_at`, compared by line hash. Its label is fixed: "recorded after the evidence commit; candidates only; not part of the evidence the review had".
- **Traceability** (failure case 10). Each row carries `record`, `line`, the full commit and `line_sha256`. `verify` re-reads `git show <commit>:<record>` and checks that line N hashes equal. The Markdown prints `path:line@shortsha` beside every row.
- **Markdown rendering.**
  - A header names the inputs, the evidence id and the fixed disclaimer ("records, never decides; no status derived; superseded not determined").
  - One section per id. The row is printed inside a fenced block so the text is not re-rendered.
  - Citing rows are listed as `path:line` plus the first cell.
  - The rendering is deterministic.

## 5. Delivery contract (Deliverable 5)

| # | Rule |
|---|---|
| DC-1 | **Primary channel: content in the commission.** The commissioning session pastes the Markdown artifact verbatim into the review commission, between `<!-- EKS-DECISION-EVIDENCE BEGIN <evidence_id> -->` and `<!-- … END <evidence_id> -->`. A path alone is **not** delivery. |
| DC-2 | **Size budget.** If the Markdown exceeds a budget ([P] PD-S1-4; the proposed value is 40,000 characters), the commission carries the block with the per-id entries for **all ids, in id order, until the budget is reached**. For the remaining ids, `show` instructions are given instead. The block states `PARTIAL: n of m entries embedded`. |
| DC-3 | **The defined read step for anything not embedded.** The commission tells the reviewer to run `eks_path.py decision-evidence show --artifact <path> --id <id>`. `show` prints that entry and appends one **read row**: evidence id, entry id, UTC time, and the git SHA of the working tree. Nothing personal is recorded. A path with no read step is **not** counted as delivered. |
| DC-4 | **Persisting the commission.** Delivery can be verified only if the commission text is persisted. Proposal: the commissioning session saves the commission verbatim as a `## Commission (verbatim)` appendix of the review report. Today review files save **only the report** [V: the S-4 review header reads "Saved verbatim by Session A from the reviewer's report"]. **This changes PublicDigit's review convention: [P] PD-S1-2.** |
| DC-5 | **`check-delivery`** returns exactly one of the following. |
| | `DELIVERED_FULL`: a block with this evidence id is present, and its content equals the rendered Markdown byte for byte. |
| | `DELIVERED_PARTIAL`: as above, but declared partial; the embedded entries are byte-equal. |
| | `DELIVERED_MODIFIED`: the markers are present but the content differs. The diff is reported. This covers failure case 9 (improper paraphrase in transit). |
| | `NOT_DELIVERED`: the commission exists but holds no block for this id. |
| | `UNOBSERVABLE`: no persisted commission. This is not counted as delivered. |
| | All five cover failure case 7. |
| DC-6 | **Wrong destination** (failure case 7). The block's evidence id names its plan and commits. `check-delivery` also reports `PLAN_MISMATCH` when the commission's declared plan path differs from the artifact's plan. |

## 6. Observation and measurement design (Deliverable 6)

### 6.1 Where observations live (OD-10)
- **The artifact is the run record.** `extract` writes `<evidence_id>.json` and `.md`. The commissioning session **commits them next to the review report**. That location is [P] PD-S1-3 and must be resolved by `doc-placement.php`; today it is `PENDING`.
- So the record travels with the branch, survives worktrees (RC-8) and is reproducible.
- **There is no separate gitignored stream.** The read rows from `show` (DC-3) are the one exception: they are appended to a committed JSONL beside the artifact, `<evidence_id>.reads.jsonl`.
- The artifact has no timestamp in its body, to keep it deterministic. Run time is the commit time of the artifact.

### 6.2 The consumption ladder (commission B), each rung with its observability

| Rung | State | Evidence | Observability | Claimable? |
|---|---|---|---|---|
| 1 | **Activated** | an artifact exists for the review's plan | O: committed file | yes |
| 2 | **Executed** | `run_status` is `COMPLETED` (exit 0 or 1) | O | yes |
| 3 | **Available** | the artifact is committed and `verify` passes | O | yes |
| 4 | **Delivered** | `check-delivery` returns `DELIVERED_FULL` or `DELIVERED_PARTIAL` | O, **only if the commission is persisted** (DC-4); otherwise **unobservable** | only with DC-4 |
| 5 | **Cited** | the review report contains the evidence id | O. **A compliance measure, not a consumption measure, once citation is mandatory** (OD-6) | as compliance only |
| 6 | **Row-referenced** (renamed from "examined") | the report contains a `path:line` from the artifact's rows, a ≥ 40-character verbatim substring of an entry's `text`, or there is a `show` read row | O (`check-references`) | as "row-referenced" only. **Not** "read" or "examined": a reviewer may read without quoting, or quote without reading |
| 7 | **Materially used** | a finding's own text contains a row reference (rung 6) | P, a proxy: co-location in a finding is not reliance | **no.** Reported as "finding co-locates a row reference" |
| 8 | **Changed a finding** | counterfactual | **U: unobservable** from artifacts | **never** by the tool. Only the Principal's judgement, in the EKS-100 P-columns |

**A mandatory citation (rung 5) must not be presented as proof of meaningful consumption.**
- Every report from this design names the highest **observable** rung reached and says nothing beyond it.
- `check-references` prints the fixed caveat: "references show text reuse, not reading or reliance".

### 6.3 The eight observation classes, with a precedence order (OD-12)
Evaluated per review, first match wins, so the classes are mutually exclusive by construction:

| Order | Class | Rule | Check |
|---|---|---|---|
| 1 | **O-1 not activated** | the plan cites ≥ 1 id under the profile, and no artifact exists for (plan, plan commit) | file lookup |
| 2 | **O-4 execution failure** | an artifact exists with `run_status` ≠ `COMPLETED`, or `extract` exited 2 or 3 | the artifact field |
| 3 | **O-2 activated incorrectly** | the artifact's `plan.path` ≠ the review's plan, or `record_at` is not an ancestor of the reviewed commit, or it is later than the review commit | `git merge-base --is-ancestor` |
| 4 | **O-3 incomplete context** | the artifact's cited-id set ≠ the ids extracted from the plan at the review's plan commit | re-extract and compare |
| 5 | **O-5 unusable artifact** | **defined:** `verify` fails (a row hash mismatch or a non-deterministic re-render), or an entry is `RESOLVED` with an empty `text` | `verify` |
| 6 | **O-6 not delivered or unobservable** | `check-delivery` ∈ {`NOT_DELIVERED`, `DELIVERED_MODIFIED`, `UNOBSERVABLE`, `PLAN_MISMATCH`} | `check-delivery` |
| 7 | **O-7 delivered, no row reference** | delivered, and rung 6 is not reached | `check-references` |
| 8 | **O-8 referenced without value** | rung 6 is reached, **and** a later accepted record confirms a decision miss on a cited id that the review did not raise | **the Principal's judgement**; the tool lists the candidates only |
| — | **No class** | rung 6 is reached, and no O-8 judgement is made | — |

Success is "no class", and it says only that the chain operated. **Value** stays the Principal's judgement.

## 7. Failure model (Deliverable 7)

| # | Failure | Detection | Result | Exit | Principal case |
|---|---|---|---|---|---|
| F-1 | Id not found | no exact first-cell row in any designated record | entry `NOT_FOUND`, with plan lines and the records searched | 1 | 1 |
| F-2 | Source unavailable | `git show <record_at>:<record>` fails (path absent at commit, bad commit) | `run_status: SOURCE_UNAVAILABLE`, naming the record and the git error. **No entries emitted** (no partial "resolved") | 2 | 2 |
| F-3 | Plan unavailable | `git show <plan_at>:<plan>` fails | `PLAN_UNAVAILABLE` | 2 | 2 |
| F-4 | Malformed token | matches the loose shape `D-\S*` but not `id_pattern` (`D-01`) | entry `MALFORMED`, token verbatim | 1 | — |
| F-5 | Ambiguous | more than one exact first-cell row (in one record or across records) | entry `AMBIGUOUS`, **all** rows verbatim, no choice | 1 | 3 / 5 |
| F-6 | Partial extraction | over-span or reversed range; a line ending in a connector | notices `RANGE_NOT_EXPANDED` / `POSSIBLE_WRAPPED_RANGE`; the run still completes | 1 | 6 |
| F-7 | Missing record designation or profile | no `--record`, or a profile that is invalid or unreadable | `NO_RECORD_DESIGNATED` / `PROFILE_INVALID` | 2 | 2 |
| F-8 | Incomplete evidence | row found, but the status line, table header or section heading cannot be located | entry `RESOLVED` with `evidence_gaps: [...]`, each gap named | 0 (it is recorded, not hidden) | 6 |
| F-9 | Status ambiguous | the status line says, for example, "PROPOSED … not ratified" | shown verbatim; **no** derived word; nothing to fail | 0 | 3 |
| F-10 | Superseded or later-changed | citing rows exist; with `--compare-at`, rows recorded after | listed structurally; "superseded not determined" | 0 | 4 |
| F-11 | Later-reference candidate | `--compare-at` given and rows absent at `record_at` | `recorded_after` with its fixed label; **never** merged into `citing_rows` | 0 | 4 |
| F-12 | Output failure | `--out` not writable, or the disk is full | write to a temporary file, then rename. On failure no file remains, an error goes to stderr | 3 | — |
| F-13 | Delivery failure | `check-delivery` result | DC-5 codes | 0 (a check, not a run) | 7 |
| F-14 | Delivered, consumption not establishable | rung 6 not reached | O-7; "not established" ≠ "not read" | — | 8 |
| F-15 | Paraphrase or alteration | `DELIVERED_MODIFIED`, or `verify` fails | O-6 / O-5 | — | 9 |
| F-16 | Untraceable output | a row without full provenance | impossible by construction; `verify` asserts it | — | 10 |

## 8. Determinism contract (Deliverable 7a)
- **Inputs:** plan path and resolved full SHA; record paths and full SHAs; the profile path, SHA and content hash; the optional `compare_at` full SHA; and `tool_version`. Together these define the canonical input JSON. `evidence_id = sha256(canonical input JSON)`.
- **The same inputs give byte-identical JSON and Markdown.** There are no timestamps, no host names, no working-tree reads and no environment-dependent ordering.
- **Ordering:**
  - entries by (numeric part, suffix);
  - `cited_as` by plan line;
  - rows and citing rows by (record order as given, line);
  - notices by (plan line, code).
- **Canonical JSON:** `sort_keys=True`, `ensure_ascii=False`, `separators=(",", ":")`, LF line endings.
- **Encoding:** UTF-8. If a line fails to decode, the run gets `run_status: SOURCE_UNDECODABLE` (exit 2).
- Symbolic refs (`HEAD`, branch names) are accepted as input but **recorded only as full SHAs**. The artifact never contains `HEAD`.

## 9. Test specification (Deliverable 8): RED first, when authorised

**Fixtures:**
- unit fixtures: synthetic records, plans and profiles held in a temporary git repository;
- one **integration golden test** on this repository's real history (T-1).

| # | Test | Expectation | Covers |
|---|---|---|---|
| **T-1** | **S-4 motivating case.** `--plan docs/plans/20261127-2254-…-tactical-design-plan.md --plan-at 43c35a7dc --record <decision record> --record-at 43c35a7dc` | D-388 `RESOLVED`; its `text` equals line 2408 at `43c35a7dc` byte for byte, including the "Held … every such row" outcome. D-439 `RESOLVED`. **No row with first cell `D-440` anywhere in the artifact.** | the motivating case; temporal correctness |
| **T-2** | **Temporal comparison.** As T-1, plus `--compare-at 6c8ed76ea` | D-439's and D-388's `recorded_after` each contain the row whose first cell is `D-440`, with the fixed "candidates only" label. `citing_rows` is unchanged from T-1. | temporal correctness; F-11 |
| T-3 | Plan at main, record at a worktree branch commit (two different SHAs) | both SHAs recorded; no working-tree read; `HEAD` is absent from the artifact | OD-7 stale/worktree |
| T-4 | Not found: the plan cites `D-999` | `NOT_FOUND`, plan lines, records searched; exit 1 | F-1, case 1 |
| T-5 | Record path absent at the commit | `SOURCE_UNAVAILABLE`, no entries, exit 2 | F-2, case 2 |
| T-6 | Plan absent at the commit | `PLAN_UNAVAILABLE`, exit 2 | F-3 |
| T-7 | Status line "PROPOSED … not ratified" | verbatim; no derived status key exists in the schema | F-9, case 3 |
| T-8 | A later row's text says "D-2 refines D-1" (also "amends", "supersedes") | listed only as a citing row of D-1 (and of D-2) with `also_cites_plan_ids`; **no** wording field; the strings "superseded", "conflict" and "amend" do not appear in the tool output except inside verbatim source text | C-1, case 4 / 5 |
| T-9 | Two exact first-cell `D-5` rows (in one record, and across two records) | `AMBIGUOUS`, both rows verbatim | F-5, case 5 |
| T-10 | Suffixed ids `D-1`, `D-1a`, `D-84a` | three distinct entries; no truncation | OD-7 |
| T-11 | Qualifiers `D-216 (1)`, `D-205(1)`, `D-439 T-4`, `D-205 §2`, `D-12(i)` | base id resolved; qualifier verbatim; marker offsets or `marker_not_found`; no clause slicing | OD-7 |
| T-12 | `D-216(b)` while a row `D-216b` exists | entry D-216 with `qualifier_letter_matches_suffixed_row: "D-216b"`; no mapping | collision |
| T-13 | Ranges `D-383 … D-414`, `D-383…D-414`, `D-10 – D-12`, `D-10 to D-12` | members expanded; absent members listed under `range_members_absent` | OD-7 |
| T-14 | Range over the maximum span; reversed range | `RANGE_NOT_EXPANDED`; endpoints resolved | F-6 |
| T-15 | Line ending in `D-383 …` | `POSSIBLE_WRAPPED_RANGE` | F-6 |
| T-16 | Backticked `` `D-388` `` | extracted | OD-7 code spans |
| T-17 | `PD-1`, `TDD-3`, `SD-4`, `x-D-1`, `D-S3-4`, `D-ENT-1`, `D-1-2` | none extracted | OD-7 collisions |
| T-18 | `D-01`, `D-` | `MALFORMED` / ignored respectively | F-4 |
| T-19 | Same id cited 4 times | one entry, 4 plan lines | duplicates |
| T-20 | The first cell `D-1 multi-organisation` | not a match; appears in D-1's `citing_rows` | §3.3 |
| T-21 | Heterogeneous tables (3-, 4- and 5-column headers) | each row carries its own header verbatim | OD-7 |
| T-22 | Verbatim fidelity: `<br>`, `**`, quotes, a trailing space, non-ASCII | `text` is byte-equal to the source line | case 9 |
| T-23 | Traceability: every `RESOLVED` row | `git show <commit>:<record>` line N hashes to `line_sha256` | case 10 |
| T-24 | Determinism: two runs, the same inputs | byte-identical JSON and Markdown, and the same `evidence_id`. A different profile byte gives a different id. | §8 |
| T-25 | Status line absent | `STATUS_LINE_NOT_FOUND` gap; exit 0 | F-8, case 6 |
| T-26 | Output directory not writable | exit 3; no file left | F-12 |
| T-27 | `check-delivery`: full, partial, modified (one character changed), absent, no commission file, wrong plan | the six DC-5/DC-6 codes, in that order | case 7, case 9 |
| T-28 | `check-references`: report with the evidence id only / with `path:line` / with a ≥ 40-character substring / with neither | rung 5 only / rung 6 / rung 6 / none; the caveat text is printed | case 8; OD-6 |
| T-29 | Observation precedence: fixtures for each of O-1 … O-7 | exactly one class each, in the precedence order | OD-12 |
| T-30 | **Product independence:** a guard test asserts no `D-` literal, no `docs/publicdigit` and no record name in EKS code. A second profile (`ADR-(?P<num>[0-9]{3})`) runs the same mechanism on a fixture record. | both pass. Without the profile, nothing resolves. | OD-13, T-11 made meaningful |
| T-31 | Architecture: domain stdlib only; application without I/O | the existing `test_architecture.py` rules extended | EKS conventions |

**Mapping of the Principal's ten failure cases:**

| Case | Tests |
|---|---|
| 1 | T-4 |
| 2 | T-5, T-6 |
| 3 | T-7 |
| 4 | T-2, T-8 |
| 5 | T-8, T-9 |
| 6 | T-14, T-25 |
| 7 | T-27 |
| 8 | T-28 |
| 9 | T-22, T-27 |
| 10 | T-23 |

## 10. ADR implications and unresolved questions (Deliverables 9, 10)

**ADR and decision implications:**
- **A-1: EKS.** A new read-only CLI capability inside the existing hexagonal EKS. It needs **no new ADR**, as it follows the existing conventions. It needs a story (proposed: EKS-105) and Gate 2 authorisation.
- **A-2: PKS / product.** The convention profile is a product-owned knowledge artifact. It extends the PKS package supply (R-101; EKS-99 Q1 is held). Its placement must go through `doc-placement.php`, so it is `PENDING` until resolved. If no rule exists (exit 2), it is escalated, not invented.
- **A-3: PublicDigit review process.** Persisting the commission verbatim (DC-4) and committing the evidence artifact beside the review (§6.1) change the product's review convention. This is a **Principal decision, not an EKS decision**.
- **A-4: the decision log.** `CONFLICT_SIGNAL` and the amend-word list are removed from Slice 1 (C-1). If they come back, that needs evidence that a deterministic, non-interpretive form exists. Recorded as **SD-1** in this design.

**Unresolved questions:**

| # | Question | Kind |
|---|---|---|
| Q-1 / PD-S1-1 | Where is the PublicDigit convention profile stored, and who stewards it? | [P] placement and stewardship |
| Q-2 / PD-S1-2 | Will PublicDigit persist review commissions verbatim (DC-4)? Without this, rung 4 is unobservable, and only rungs 1–3 and 5–6 can be reported. | [P] product process |
| Q-3 | Namespace: may a plan cite `D-n` from records other than the designated one? Should the profile allow a per-record namespace qualifier (for example `OSD:D-5`)? Today the risk is stated in the artifact, not solved. | [P] product convention |
| Q-4 / PD-S1-4 | The embed budget (DC-2), proposed at 40,000 characters | [P] |
| Q-5 | Should `--record-at` default to the review's base commit, given by the commissioning session? Or must it stay explicit? It is proposed explicit, because a default reintroduces the HEAD ambiguity. | [R] explicit |
| Q-6 | `range_includes_suffixed`: the product convention is unknown | [P] product |
| Q-7 | The A0 vs A1 comparison: does it run inside EKS-100's cohort (which would amend an approved observation) or separately? Proposed separately (CL-5 lesson). | [P] |
| Q-8 | Do read rows (DC-3) need any privacy review? They hold no personal data and no names, only hashes and a time. | [R] no |

## 11. Implementation plan, for later approval (Deliverable 11). NOT authorised.

| Step | Content | Paths (classified) | Gate |
|---|---|---|---|
| 0 | Story EKS-105. The Principal decides PD-S1-1…4. Profile placement is resolved. | docs only | the Principal |
| 1 | RED: T-4 … T-24 and T-30/T-31 on fixtures (domain and application), then GREEN. Tokenizer, range, qualifier, row locator, artifact model, determinism. | `scripts/knowledgeos/governance/engineering_path/domain/decision_evidence.py`, `application/decision_evidence_service.py`, `tests/test_decision_evidence.py` (**R1**) | EP-01-Light; independent review |
| 2 | RED: T-1 … T-3, T-5, T-6, T-26 (git adapter, CLI, atomic output), then GREEN | `adapters/git_source.py`, `adapters/cli.py`, `eks_path.py` (**R1**) | review |
| 3 | RED: T-27 … T-29 (delivery check, references check, observation precedence), then GREEN | same area (R1) | review |
| 4 | PublicDigit profile file, plus the commission-template lines (DC-1 … DC-4), per PD-S1-1/2 | product-side paths; tier per the classifier once the paths are known | the Principal (A-3) |
| 5 | Evaluation: A0 vs A1 on the next comparable reviews; report the rung reached per review; no value claim | docs | the Principal |

- The classifier tier for steps 1–3 is **R1** ([V], run on the proposed paths at `9530854c8`).
- Step 4 is reclassified once its paths are named.
- **Engineering briefing:** skipped. This is a design document, not a product change. The future step 4 touches no bounded-context production code.

## Sources
- The EKS-103 diagnosis §17–§19 (revision 2).
- The review OD-5 … OD-17.
- The EKS-103 story (the Principal's ten failure cases).
- The decision record at `43c35a7dc` and `6c8ed76ea` (D-388 line 2408; D-439 line 2728; D-440 line 2734, first committed at `6c8ed76ea`, 2026-11-28 06:54).
- The S-4 plan `docs/plans/20261127-2254-s4-record-attested-membership-tactical-design-plan.md` at `43c35a7dc`: it cites D-388 four times and D-439 once.
- The S-4 review `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit401-s4-independent-implementation-review.md` (`43c35a7dc`).
- Citation-form counts over `docs/plans/2026*.md` at `9530854c8`.
