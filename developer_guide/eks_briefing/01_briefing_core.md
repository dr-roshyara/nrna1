# 01 — The Engineering Briefing core (EKS-82, S3.1; corrected by EKS-88, EKS-89 and EKS-90)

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
  tests/test_briefing.py       97 behaviour tests (40 from EKS-82, 30 from EKS-88, 16 from EKS-89, 11 from EKS-90)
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
| Content is carried unchanged: **every** package field (except the decision list, which becomes `critical` / `by_reference`) and **every** item field. The only normalisation is extract clauses, as `{label, text}`. *EKS-82 had carried only a subset; the review found it (RV-1) and EKS-88 fixed it* | S2 contract §2.3–§2.5; review RV-1 |
| The output is a structural **copy**: changing a returned briefing never changes the package or the loader's data | review RV-2 |
| **Every resolution refusal names its candidates with their one-line scope** (`{context, scope}`). Refusals that need a choice of context carry the **full catalogue**: every context, including those without code such as `global`. Those are `INVALID_REQUEST`, `NOTHING_SUPPLIED`, `UNKNOWN_CONTEXT`, `INVALID_PATH` and `UNRESOLVED_PATH`. Narrower refusals carry the relevant subset. **Application-level refusals do not carry the catalogue** (*corrected by EKS-89, NF-4*):<br>• `SOURCE_UNAVAILABLE`: no candidates;<br>• `MALFORMED_PACKAGE`: none, or the one context two packages claim, without a scope | DEC-1 §7.3; reviews RV-6, NF-4 |
| **Reference states are never conflated.** "Held by another package" and "held by no package" are named separately in the message. **Precedence among reference refusals only, the same with or without a context:** a reference held by no package wins (`UNRESOLVED_REFERENCE`), because no choice of context can resolve it. Only references held elsewhere give `CONFLICTING_SCOPE`.<br>• Earlier checks still come first: contexts or paths that disagree (`CONFLICTING_SCOPE`), and a resolved context without a package (`MISSING_PACKAGE`). For example, `contexts=global, refs=D-99` gives `MISSING_PACKAGE` (*EKS-90, EF-4*).<br>• A reference held by **several** other packages is held elsewhere, and every holder is a candidate (*EKS-90, EF-1*) | DEC-1 §7.3; review NF-2 |
| The request echo in a refusal is always JSON-serialisable, deterministic and never shares the caller's objects. Invalid values are **described**, never converted into a valid request:<br>• `{"type": "set", "items": [...sorted]}`;<br>• NaN and ±infinity become `{"type": "float", "value": "nan" \| "inf" \| "-inf"}`, so **strict** JSON (`allow_nan=False`) succeeds (*EKS-90, EF-2*) | reviews NF-1, EF-2 |
| A reference that belongs to **another** context's package is a scope disagreement (`CONFLICTING_SCOPE`, both contexts named), not a missing reference | DEC-1 §7.3, inputs that disagree; review RV-5 |
| Unsupported path forms are **refused, never normalised**: leading `/`, `./`, `..`, empty segments, backslashes. This applies to request paths and to schema `code_path`s alike. A single trailing `/` is allowed | review RV-11 |
| Provenance is exact: `reviewed_at_commit` and item `commit` must be text; `line` must be an integer of at least 1 and not a boolean (NF-7) | review RV-9 |
| Four consumer notices in every briefing | S2 contract §2.4 |
| A package is YAML, or Markdown holding exactly one fenced `yaml` block (the pilot's form) | the S2 pilot form; the location (Q1) is still open |

## How it works

**1. Request.** `ScopeRequest(task_text, contexts, paths, refs)`.
- Every field is optional, but at least one of `contexts`, `paths` or `refs` is needed.
- `task_text` must be text. The other three must be lists or tuples of text.
- A bare string such as `contexts="membership"`, or a non-text element, is refused as `INVALID_REQUEST` (`ScopeRequest.problems()` names the defect). It is never iterated letter by letter, and never raises.

**2. Sources** (application, `prepare_briefing`):
- the context schema is parsed into `{key: ContextEntry(code_path | None, scope)}`. The scope is the schema's `description`. An unnormalised `code_path` is a `SourceError`;
- every package is parsed into a `Package`.
- Failures become refusals:
  - an unreadable source → `SOURCE_UNAVAILABLE`. This covers I/O errors, **non-UTF-8 bytes** and invalid YAML, all of which the adapters turn into `SourceError`. Any *other* exception from a loader is a programming error and propagates: there is no briefing (fail closed), and the failure is loud;
  - a package missing a required field, or with a critical item lacking 1–3 clauses → `MALFORMED_PACKAGE`;
  - a package naming an unknown context, or two packages for one context → `MALFORMED_PACKAGE`.

**3. Resolution** (domain, `resolve_scope`). The checks run in this order:

| Condition | Refusal |
|---|---|
| malformed request (types) | `INVALID_REQUEST`, candidates = the full catalogue |
| no context, path or reference | `NOTHING_SUPPLIED`, candidates = the full catalogue |
| a context key not in the schema | `UNKNOWN_CONTEXT` |
| empty, absolute, `./`, `..`, empty-segment or backslash path | `INVALID_PATH` |
| path under no `code_path` (e.g. legacy `app/Models/Member.php`, pilot gap G-5) | `UNRESOLVED_PATH` |
| contexts and paths resolve to more than one context | `CONFLICTING_SCOPE`, candidates = those contexts |
| any reference held by no package (this takes precedence among reference refusals, with or without a context) | `UNRESOLVED_REFERENCE`. The message names each reference's state, e.g. `reference(s) D-99 held by no package; D-3 held by beta, not by 'alpha'` |
| otherwise, a reference not in the resolved context's package but held by another package | `CONFLICTING_SCOPE`, candidates = the resolved context plus the holders |
| references alone, all held, but by two packages | `CONFLICTING_SCOPE` |
| resolved context has no package | `MISSING_PACKAGE` |

Every successful step adds a line to the `resolution` trace, e.g. `app/Contexts/Membership/Domain/Organisational/Member.php -> membership (code_path app/Contexts/Membership)`.

**4. Briefing.** `Briefing.critical_items`, `Briefing.by_reference_items` and `Briefing.to_dict()`. The dictionary has these keys:

```
request, context, resolution, requested_refs, notices,
package { …every top-level package field except `decisions`, unchanged… },
critical [ { …every item field, unchanged…, extract[{label, text}] } ],
by_reference [ { …every item field, unchanged… } ],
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
from pathlib import Path

from engineering_path.domain.briefing import ScopeRequest, Refusal
from engineering_path.application.briefing import prepare_briefing
from engineering_path.adapters.package_files import context_map_loader, package_loader

repo = Path("../../..").resolve()   # the repository root, when run from scripts/knowledgeos/governance/
result = prepare_briefing(
    ScopeRequest(task_text="…", paths=("app/Contexts/Membership/Domain/Organisational/Member.php",)),
    context_map_loader(repo / "docs/knowledge/schema/bounded-contexts.yaml"),
    package_loader([repo / "docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md"]),
)
if isinstance(result, Refusal):
    print(result.reason.value, result.message, result.to_dict()["candidates"])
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
# 199 passed (100 before EKS-82 + 97 briefing tests + 2 architecture-guard instances for the new files)
```

- **Test-first** (EKS-75 convention):
  - stage 1 (`ee9bd7d02`) committed 39 tests under a module-wide strict `xfail` (RED; the suite stayed green);
  - with the implementation in place they all passed unexpectedly, so strict `xfail` failed;
  - stage 2 removed the marker.
- **Mutation spot-check** of the refusal logic, run in a scratch copy, with six seeded faults:
  - five were caught at once;
  - **`path.startswith(code_path)`** (prefix widening) **survived**: the longest-prefix rule hid it for `src/AlphaBet`;
  - the added test `test_prefix_lookalike_without_its_own_context_is_unresolved_not_widened` now catches it. All six are caught.
- **EKS-88 (review follow-up):**
  - stage A (`70396784c`) added 24 strict-`xfail` tests reproducing the review findings, and 8 unmarked regression tests for behaviour that was already correct (never marked RED, so no failure was manufactured);
  - stage B fixed the defects and removed the markers.
- **Recorded mutation run (EKS-88).** It ran on a scratch copy, against `test_briefing.py` and `test_architecture.py`. The unmutated control passed 79 tests, and **all 18 mutants were caught**:
  - the reviewer's survivors M1–M4 and M6 (multi-reference union, longest prefix, duplicate IDs, unknown-context package, backslash);
  - the six EKS-82 mutants;
  - seven new ones (dropped item fields, no copy, non-UTF-8 handling, no request validation, reference held elsewhere, boolean line, catalogue).
  - The list is in the EKS-88 story.
- **EKS-89 (second review follow-up):**
  - RED `9ae3d750e`: 10 strict-`xfail` defect tests, plus 6 unmarked regression tests;
  - GREEN: the markers removed.
- **Recorded mutation run (EKS-89)**, with exact before→after changes, in the EKS-89 story:
  - the unmutated control passes 95 tests, and all 10 mutants are killed;
  - they include the review's surviving probes P2, P3, P7 and P9;
  - P4's target code was replaced by the NF-2 rewrite, so it is covered by mutant NF-2a.
- **EKS-90 (third review follow-up):**
  - RED `4783ae728`: 4 strict-`xfail` tests for EF-2, plus 7 regression tests, unmarked;
  - GREEN: the markers removed.
- **Recorded mutation run (EKS-90)**, with exact changes in the EKS-90 story:
  - the unmutated control passes 106 tests, and all 6 mutants are killed;
  - they are R6 (multi-holder references), both P4 analogues (first holder only; the intersection of holders), R4 (unsorted set echo), the EF-2 fix, and the EF-7 wording.
  - This corrects EKS-89's claim that P4 was covered by NF-2a, which was not true.
- **The pilot tests read the real pilot file.** They compare the briefing with the file's own YAML, not with hard-coded counts, so they stay correct if the fixture is ever revised.

## Pitfalls

- **Do not interpret the task text.** It is carried so that S3.6 can see what the agent asked. Using it for resolution would bring in the guessing that DEC-1 excludes.
- **Do not "help" by widening scope.** A path outside every `code_path` is refused. Mapping it to the nearest context would hide pilot gap G-5 (legacy code outside `app/Contexts/Membership`).
- **Do not rewrite package content.** Not even to tidy it: authority texts, K-1 evidence and extracts are the product's statements.
- **Do not drop fields "because nobody reads them".** The test `test_pilot_every_key_is_carried` fails if any pilot field goes missing. Add a field to the domain model only if code needs it; the briefing still carries everything.
- **Residuals are a note, not a list.** In the pilot, residuals R-1 … R-9 live in the document's narrative; the YAML carries only `residuals_note`. The briefing passes the note through. A structured residual field is a contract question, not a briefing fix.
- **A briefing is not evidence of effectiveness.** Never report "briefing generated" as "knowledge applied".

## Traceability

- **Story:** EKS-82 (S3.1). Authorised 2026-11-27 by "Authorize EKS-82 S3.1 and Confirm S3.6 Evaluation Input". Risk tier R1 (EP-01-Light).
- **Commits:** EKS-82 RED `ee9bd7d02`, GREEN `27ca1f058`; EKS-88 RED `70396784c`, GREEN `eff3707af`; EKS-89 RED `9ae3d750e`, GREEN `f63448ea5`; EKS-90 RED `4783ae728`, GREEN, see EKS-90.
- **Reviews:** `docs/eks/architecture/brainstorming/20261127-2359-eks-s3-1-independent-review.md` (RV-1 … RV-11); `docs/eks/architecture/brainstorming/20261128-0010-eks-88-independent-review.md` (NF-1 … NF-12); `docs/eks/architecture/brainstorming/20261128-0100-eks-89-independent-review.md` (EF-1 … EF-8).
- **Basis:**
  - DEC-1 §7.2–§7.4, §8;
  - S2 contract v1 rev 3.5 §2.2–§2.5;
  - S3.0 report `docs/eks/architecture/brainstorming/20261127-2330-eks-s3-0-prerequisite-verification.md`;
  - decisions D-S3-2 (K-1 dual reading) and D-S3-3 (pilot as fixture).
