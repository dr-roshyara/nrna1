# 04: The product context map stays complete (PBDIGIT-434)

**Purpose.** Keep PublicDigit's bounded-context registry, `docs/knowledge/schema/bounded-contexts.yaml`, in step with the code under `app/Contexts/`. A new context folder that nobody adds to the map now fails a test, instead of being discovered later when knowledge-lint rejects a `bounded_context` value or the EKS briefing refuses a path.

**Where it fits.**
- It is an architecture fitness function in the normal `tests/Architecture` suite: plain PHPUnit, no database, no Laravel boot.
- The map is **product knowledge (PKS)**: `docs/knowledge` is a PKS location under ruling R-101.
- knowledge-lint and the EKS briefing are **consumers**. EKS receives the map through the product's `eks:briefing` npm script and does not know the product's contexts.

## Key files
| File | Role |
|---|---|
| `docs/knowledge/schema/bounded-contexts.yaml` | the map: `contexts: {key: {label, description, code_path, maturity?}}` |
| `tests/Architecture/BoundedContextMapCompletenessTest.php` | the invariant, its `PENDING` list, and planted-fault proofs on temporary fixtures |
| `docs/knowledge/_meta/OWNERS` | one owner row per context; "Edit `schema/*.yaml`" needs the **Knowledge Manager** |
| `docs/eks/architecture/brainstorming/20261128-1500-pks-context-map-correction-proposal.md` | the decision basis (EKS-102, rev 3.1): which contexts are unambiguous, and why Election is not |

## The rule
`problems($root, $schemaFile, $pending)` returns an empty list only when:
1. every folder directly under `app/Contexts/` is some entry's `code_path`, **or** is listed in `PENDING` with a non-empty open decision;
2. every `PENDING` folder still exists **and** is not mapped. Otherwise the exception is stale and must be removed;
3. every non-null `code_path` is an existing directory.

`code_path: null` (`global`) and paths outside `app/Contexts/` (`election` → `app/Domain/Election`) are allowed. The test does not cover `app/Domain/*` (open question Q-8).

**`PENDING` grants no status.** It records that a folder is unmapped *because* a named decision is open. Today that is only:

```php
'Election' => 'ARB question, EKS-102 proposal §3.7 (…); not yet answered',
```

The test detects drift; it decides nothing.

## How to use it
- **You add a new context folder:** add an entry to the map in the same change (with the Knowledge Manager's approval), and an `OWNERS` row ("(to assign)" if no owner is decided). The test then passes.
- **A folder must stay unmapped for now:** add it to `PENDING` with the decision that keeps it open. Never add a vague reason; an empty reason fails.
- **The ARB answers §3.7 and Election is mapped:** the test fails with "stale PENDING … is now mapped" until you remove Election from `PENDING`.
- **Run it:**
  ```bash
  vendor/bin/phpunit tests/Architecture/BoundedContextMapCompletenessTest.php
  ```
  Then `npm run knowledge-lint`, which validates documents against the map.

## Testing
- **The real-tree test** (`test_every_context_folder_is_mapped_or_pending_with_its_open_decision`).
- **Six planted-fault tests**, each on its own temporary fixture under `sys_get_temp_dir()` and removed in `tearDown` (only `pbdigit434-*` paths). They never touch `app/`:
  - a new unmapped folder;
  - a stale `PENDING` (mapped);
  - a stale `PENDING` (gone);
  - an empty reason;
  - a missing `code_path`;
  - `null` and out-of-tree paths accepted.
- **Evidence (2026-11-30):**
  - RED `3ce4f248b` named exactly Identity, Organisation, Platform and ReferenceGeography.
  - GREEN `563a79dd3`: 7/7 pass; knowledge-lint unchanged (37 documents, all pass).

## Pitfalls
- **Routing is not knowledge.** A mapped context lets the EKS briefing resolve its paths, but without a knowledge package the briefing still refuses (`MISSING_PACKAGE`). Mapping Organisation did not give it a package.
- **Do not map a folder to make the test pass.** Whether a folder *is* a bounded context is an architecture decision (for Election, the ARB's). Use `PENDING` with that decision instead.
- **Keys are kebab-case** (`reference-geography`), like the sibling value vocabularies. The key would be the folder name under `docs/knowledge/domains/<key>/`.
- **No `maturity` was recorded** for the four new entries; none was stated in the decision basis.

## Traceability
- PBDIGIT-434; plan `docs/plans/20261130-2000-eks-112-context-map-four-contexts-plan.md` (reclassified from EKS-112).
- EKS-102 proposal rev 3.1 §2.1; R-101; OWNERS.
- EKS-100 change point MC-1 (`docs/eks/evaluation/20261128-eks-impact-observation.md` §4a).
