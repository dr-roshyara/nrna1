# 01 — The Engineering Briefing core (EKS-82, S3.1)

## Purpose

S1 found that nothing delivers governing knowledge to an engineering agent while it plans. The knowledge exists (decision records, knowledge packages, fitness tests). The agent receives none of it unless it happens to search.

The briefing core is the first operational piece:
- **Input:** a **scope request**.
- **Output:** a **briefing**, drawn from one product knowledge package, or a **refusal** that says why and names the candidates.

It is deterministic: the same request at the same commit gives the same output. There is no NLP, no search, no guessing, and no inference from the task text (DEC-1 §7.2).

**What it deliberately does not do (claim boundary):**
- **It does not decide authority.** Every item's `authority` is copied from the package as the source states it. Being marked `critical` is not authority (S2 contract §2.4–§2.5).
- **It does not resolve conflicts.** K-1 (the decision record's header versus its rows) is carried through unresolved (D-S3-2).
- **It does not prove anything about agent behaviour.** A briefing is not evidence that knowledge was read, understood or applied. That is S3.6's question.

## Where it fits

```
scripts/knowledgeos/governance/engineering_path/
  domain/briefing.py           pure: ScopeRequest, Refusal, Package, Item, Clause, Provenance,
                               Briefing; parse_context_map, parse_package, resolve_scope, build_briefing
  application/briefing.py      use case prepare_briefing(request, load_contexts, load_packages)
  adapters/package_files.py    file I/O: read_package_file, package_loader, context_map_loader
  tests/test_briefing.py       40 behaviour tests
  tests/test_architecture.py   existing guards; they scan the new files automatically
```

- **Layering**, the same as the classifier (guide 01 in `developer_guide/engineering_path/`):
  - the domain imports only standard-library value types and performs no I/O;
  - the application imports only the domain;
  - adapters hold all I/O.
- **Product independence:**
  - production code names no product and no product data location (guard `test_eks_production_code_names_no_product`);
  - the caller supplies the context schema and the package files.

## Design decisions

| Decision | Source |
|---|---|
| Primary input is context keys, repository paths or decision references. The task text is carried and returned, never interpreted | S2 contract §2.2; DEC-1 §7.3 |
| Paths resolve through the bounded-context schema's `code_path`, by **longest whole-segment prefix** (`src/Alpha` matches `src/Alpha/x`, never `src/AlphaX/x`) | S2 §1, element 2 (reuse of `bounded-contexts.yaml`) |
| **One context per briefing.** Inputs resolving to two contexts are refused, not merged | DEC-1 §8 ("one context per package in v1") |
| Fail closed on every ambiguity. Never a partial briefing presented as complete | S2 contract §2.2, §2.4 |
| Content is carried unchanged: extracts (1–3 verbatim clauses with labels), authority, provenance, conflicts, gaps, `criticality_depends_on`, `external_dependencies`, `residuals_note` | S2 contract §2.3–§2.5 |
| Four consumer notices in every briefing | S2 contract §2.4 |
| A package is YAML, or Markdown holding exactly one fenced `yaml` block (the pilot's form) | the S2 pilot form; the location (Q1) is still open |

## How it works

**1. Request.** `ScopeRequest(task_text, contexts, paths, refs)`. Every field is optional, but at least one of `contexts`, `paths` or `refs` is needed.

**2. Sources** (application, `prepare_briefing`):
- the context schema is parsed into `{key: code_path | None}`;
- every package is parsed into a `Package`.
- Failures become refusals:
  - an unreadable source → `SOURCE_UNAVAILABLE`;
  - a package missing a required field, or with a critical item lacking 1–3 clauses → `MALFORMED_PACKAGE`;
  - a package naming an unknown context, or two packages for one context → `MALFORMED_PACKAGE`.

**3. Resolution** (domain, `resolve_scope`). The checks run in this order:

| Condition | Refusal |
|---|---|
| no context, path or reference | `NOTHING_SUPPLIED`, candidates = the contexts that have code |
| a context key not in the schema | `UNKNOWN_CONTEXT` |
| empty, absolute, backslash or `..` path | `INVALID_PATH` |
| path under no `code_path` (e.g. legacy `app/Models/Member.php`, pilot gap G-5) | `UNRESOLVED_PATH` |
| contexts and paths resolve to more than one context | `CONFLICTING_SCOPE`, candidates = those contexts |
| a reference not in the resolved context's package | `UNRESOLVED_REFERENCE` |
| references alone: one held by no package, or by two packages | `UNRESOLVED_REFERENCE` / `CONFLICTING_SCOPE` |
| resolved context has no package | `MISSING_PACKAGE` |

Every successful step adds a line to the `resolution` trace, e.g. `app/Contexts/Membership/Domain/Organisational/Member.php -> membership (code_path app/Contexts/Membership)`.

**4. Briefing.** `Briefing.critical_items`, `Briefing.by_reference_items` and `Briefing.to_dict()`. The dictionary has these keys:

```
request, context, resolution, requested_refs, notices,
package {package, knowledge_id, status, context, reviewed_at_commit, consumer_contract, test_refs},
critical [ {id, kind, applicability, authority, status_basis, superseded_by, source,
            provenance{file,line,commit,capacity_date}, extract[{label,text}],
            criticality_justification, selection_basis} ],
by_reference [ {... exclusion_basis ...} ],
conflicts, gaps, criticality_depends_on, external_dependencies, residuals_note
```

`notices` are constants in `domain/briefing.py`:
- "Absent from the extract does not mean inapplicable."
- "Being marked critical does not make a decision authoritative; …"
- "An extract is a verbatim selection, not the complete decision; read the source for every critical item."
- "Conflicts are surfaced, never resolved; …"

## How to use it

There is no command yet (S3.2). From Python:

```python
from engineering_path.domain.briefing import ScopeRequest, Refusal
from engineering_path.application.briefing import prepare_briefing
from engineering_path.adapters.package_files import context_map_loader, package_loader

result = prepare_briefing(
    ScopeRequest(task_text="…", paths=("app/Contexts/Membership/Domain/Organisational/Member.php",)),
    context_map_loader(repo / "docs/knowledge/schema/bounded-contexts.yaml"),
    package_loader([repo / "docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md"]),
)
if isinstance(result, Refusal):
    print(result.reason.value, result.message, result.candidates)
else:
    briefing = result.to_dict()
```

Run from `scripts/knowledgeos/governance/`, so that `engineering_path` is importable.

- **With the pilot:**
  - context `membership`;
  - 16 critical items and 34 clauses;
  - package status `draft-validation-instance (NOT authoritative)`;
  - conflict `K-1 UNRESOLVED`.
- **The pilot is a test fixture only.** It is never the product's authoritative package (D-S3-3; Q1, the location of real packages, is open).

**Extending (later slices, not now):**
- **The CLI** (S3.2) is a new adapter that builds a `ScopeRequest` from arguments and prints `to_dict()` or the refusal. The core does not change.
- **The risk tier** (S3.3) is added by the application calling the existing classifier on the resolved paths. It does not change what knowledge is delivered.
- **A new package source** (Q1): a new adapter returning raw package mappings. The domain is unchanged.

## Testing

```bash
cd scripts/knowledgeos/governance/engineering_path && python3 -m pytest -q
# 142 passed (100 before EKS-82 + 40 briefing tests + 2 architecture-guard instances for the new files)
```

- **Test-first** (EKS-75 convention):
  - stage 1 (`ee9bd7d02`) committed 39 tests under a module-wide strict `xfail` (RED; the suite stayed green);
  - with the implementation in place they all passed unexpectedly, so strict `xfail` failed;
  - stage 2 removed the marker.
- **Mutation spot-check** of the refusal logic, run in a scratch copy, with six seeded faults:
  - five were caught at once;
  - **`path.startswith(code_path)`** (prefix widening) **survived**: the longest-prefix rule hid it for `src/AlphaBet`;
  - the added test `test_prefix_lookalike_without_its_own_context_is_unresolved_not_widened` now catches it. All six are caught.
- **The pilot tests read the real pilot file.** They compare the briefing with the file's own YAML, not with hard-coded counts, so they stay correct if the fixture is ever revised.

## Pitfalls

- **Do not interpret the task text.** It is carried so that S3.6 can see what the agent asked. Using it for resolution would bring in the guessing that DEC-1 excludes.
- **Do not "help" by widening scope.** A path outside every `code_path` is refused. Mapping it to the nearest context would hide pilot gap G-5 (legacy code outside `app/Contexts/Membership`).
- **Do not rewrite package content.** Not even to tidy it: authority texts, K-1 evidence and extracts are the product's statements.
- **Residuals are a note, not a list.** In the pilot, residuals R-1 … R-9 live in the document's narrative; the YAML carries only `residuals_note`. The briefing passes the note through. A structured residual field is a contract question, not a briefing fix.
- **A briefing is not evidence of effectiveness.** Never report "briefing generated" as "knowledge applied".

## Traceability

- **Story:** EKS-82 (S3.1). Authorised 2026-11-27 by "Authorize EKS-82 S3.1 and Confirm S3.6 Evaluation Input". Risk tier R1 (EP-01-Light).
- **Commits:** RED `ee9bd7d02`; GREEN, see EKS-82.
- **Basis:**
  - DEC-1 §7.2–§7.4, §8;
  - S2 contract v1 rev 3.5 §2.2–§2.5;
  - S3.0 report `docs/eks/architecture/brainstorming/20261127-2330-eks-s3-0-prerequisite-verification.md`;
  - decisions D-S3-2 (K-1 dual reading) and D-S3-3 (pilot as fixture).
