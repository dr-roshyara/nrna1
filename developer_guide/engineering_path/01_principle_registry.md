# 01 — The principle registry (EKS-58)

## Purpose

*97 Things Every Software Architect Should Know* gives 97 lessons. EKS must not turn them into 97 instructions, and must not let every session reinterpret them. The **principle registry** records, **once**, how each lesson is handled in EKS:

- which **kind of control** it is;
- **where** that control lives (its *home*);
- whether the control **exists today**.

**Claim boundary:** a row says where a lesson is *handled*. It never says the lesson was *followed* by any change.

## Where it fits

```
scripts/knowledgeos/governance/engineering_path/
├── domain/principles.py           pure model + validation rules (no I/O)
├── application/principle_registry.py   use case: load → validate → typed registry
├── adapters/yaml_files.py         YAML loading, file-system home resolver
├── adapters/cli.py                command line (argparse)
├── eks_path.py                    launcher, runs from any directory
└── tests/                         pytest, synthetic data only; test_architecture.py guards the layering
                                   AND the product boundary (EKS-71)

pks/engineering-path/principles.yaml   PublicDigit's registry: PKS-owned (moved here by EKS-71)
```

The layering follows `scripts/knowledgeos/governance/commit_rule/` (the existing hexagonal precedent) and `.claude/CLAUDE.md` → *Backend Architecture* (domain pure, application limited, infrastructure free). `tests/test_architecture.py` **enforces** it by parsing imports. A domain file that imports `yaml`, or calls `open()`, fails the build.

## Design decisions

| Decision | Reason |
|---|---|
| One primary class per row; optional `secondary` | Reporting needs one class; lessons may still influence several mechanisms (Principal review §8.C). |
| NONE is defined **once** (`class_definitions.NONE` must equal `NONE_DEFINITION`) | NONE must never mean "unimportant", and the definition must not be copied 12 times (ES-005.4). Each NONE row gives its own rationale. |
| `coverage: covered / planned / none` | Gives the gap analysis: **34 covered, 51 planned, 12 none** at EKS-58. |
| `home` is a repository path (optional `#anchor`) and must exist | Traceability that a machine can check. Rule ids alone could not be resolved. |
| REV rows carry a `dimension` from `review_dimensions` | The 16 review dimensions are listed once and used by the EP-02 review (EKS-61 skill). |
| Review §5 reclassifications applied | #11 → HEUR, #20 → GATE, #71 → GATE, #88 → HEUR, giving totals **INV 7 · GATE 31 · HEUR 20 · REV 27 · NONE 12**. |
| File placement: **PENDING** at EKS-58; resolved by **R-101** (2026-11-27) | At EKS-58, `doc-placement.php` gave exit 2 (cross-product research), so the file sat next to its validator. EKS-71 found it was product knowledge, and ruling R-101 placed it in `pks/engineering-path/`. |

## How it works

```python
# domain/principles.py (excerpt)
def validate_registry(raw: Mapping[str, Any], home_exists: HomeResolver) -> list[Violation]:
    ...
    elif (primary == "NONE") != (coverage == "none"):
        out.append(Violation("R-COVERAGE", ...))
```

`home_exists` is a **port**: the domain asks *"does this home exist?"* and does not know about files. `adapters/yaml_files.filesystem_home_resolver(repo_root)` answers it by checking the path. Paths outside the repository (`..`, absolute) never resolve.

Violation codes: `R-SHAPE R-COUNT R-ID-GAP R-ID-DUP R-ID-RANGE R-TITLE R-CLASS R-SECONDARY-CLASS R-SECONDARY-DUP R-CLASSDEF R-NONE-DEF R-HOME R-HOME-UNRESOLVED R-RATIONALE R-COVERAGE R-DIMENSION`.

## How to use

```bash
EKS=scripts/knowledgeos/governance/engineering_path/eks_path.py
REG=pks/engineering-path/principles.yaml          # PublicDigit's registry (PKS)
python3 $EKS principles validate --registry $REG       # homes resolve against --repo-root (default: cwd)
# Principle registry STRUCTURALLY VALID: 97 principles, every home path exists.
python3 $EKS principles summary --registry $REG
# Primary class: INV 7 · GATE 31 · HEUR 20 · REV 27 · NONE 12
# Home status:   home exists 35 · planned 50 · none 12
```

Exit codes: `0` valid · `1` invalid (violations printed) · `2` usage error, **including no `--registry` given** (EKS ships none).

**Read the output honestly** (EKS-71): *STRUCTURALLY VALID* and *home exists* mean only that the file is well-formed and that each referenced file exists. They never mean that a principle is implemented, adopted or enforced. (The YAML field is still called `coverage: covered`; renaming it is part of the deferred registry remodel, EKS-67.)

## How to change a mapping

1. Edit the row in the product's registry (PublicDigit: `pks/engineering-path/principles.yaml`): `primary`, `home`, `coverage`, `rationale`, and `dimension` for REV rows.
2. When a planned control is delivered, change `coverage: planned` to `covered` **and** point `home` at the real artifact (no longer the backlog story).
3. Run `principles validate --registry …`. A reclassification is an architectural decision, not a typo fix: record why in the commit.

## Testing

```bash
python3 -m pytest scripts/knowledgeos/governance/engineering_path/tests -q
```

The tests were written RED first (`test_principles.py`, `test_cli_principles.py`). The layering guard was mutation-checked by adding a domain file that imports `yaml`; the guard failed as intended.

## Pitfalls

- **Do not quote rule text in `rationale`.** Point to the rule's home instead. The registry must not become a second home for ES/EP rules.
- **`covered` does not mean compliant.** It means a control exists.
- **Lesson titles** are the book's chapter titles. The explanations in the source brainstorming file are an interpretation, not the book's text. Do not copy them into the registry.

**Traceability:** EKS-58 · plan rev 2 REQ-01/02, DD-1, DD-11 · review §5 · Principal DDD Architect Review §8.
