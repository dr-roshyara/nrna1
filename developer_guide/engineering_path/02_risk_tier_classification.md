# 02 — Risk tier and task classification (EKS-59)

## Purpose

The engineering process applies more ceremony to riskier changes, so it first needs to know **how risky a change is**. This step derives a **risk tier R0–R3** from the paths a change touches, using rules held in **configuration**, never in code. R2 and R3 changes need a change contract (guide 03, EKS-60).

| Tier | Meaning | Process |
|---|---|---|
| R0 | docs, plans, ordinary tests | none |
| R1 | local production or tooling change | EP-01-Light |
| R2 | domain/application layers, ports, migrations, routes, config, architecture tests, governance | **EP-01 plan + change contract** |
| R3 | vote anonymity, tenant isolation, auth, enforcement points (CI, git hooks, the rule file itself) | **contract + human approver** (verified once EKS-62 exists) |

**Claim boundary:** a tier says **where** a change happened, never **what** it does. A human may always raise a tier. Lowering a derived tier is recorded in the contract (`downgrade_reason`).

## Where it fits

- `domain/paths.py`: repository-path glob matching (pure).
- `domain/classification.py`: `RiskTier`, `TaskClass`, `parse_rules`, `classify` (pure).
- `data/risk_rules.yaml`: **the PublicDigit rules** (single home).
- `adapters/cli.py`: the `classify` command.

## Design decisions

| Decision | Reason |
|---|---|
| Rules in YAML, not code | Changing what is "architectural" is a governance act, and reviewers must see it as a data diff (plan DD-7, REQ-05). |
| **Highest tier wins**, both per path (overlapping rules) and per change | A change is as risky as its riskiest file. `app/Domain/README.md` is R2, not R0. |
| Own glob semantics (`**/`, `**`, `*`, `?`) | `fnmatch`'s `*` crosses `/`, which would make `app/Models/*Vote*.php` match sub-directories. The semantics are documented in `paths.py` and pinned by tests. |
| Unmatched path → `default_tier: R1` | An unknown production file is treated as a code change, not as documentation. |
| `risk_rules.yaml` is itself **R3** | It decides what needs a contract, so weakening it must be as visible as weakening an enforcement point. |
| `TaskClass` (8 values) lives here, and is declared in the contract | Task class is orthogonal to risk (a defect can be R0 or R3). The vocabulary comes from the source AEH document §6, Phase 0. |

## How to use

```bash
EKS=scripts/knowledgeos/governance/engineering_path/eks_path.py
python3 $EKS classify app/Models/Vote.php docs/a.md
# Risk tier: R3 (change contract REQUIRED)
#   R3  app/Models/Vote.php  ← vote anonymity and the voting record (ADR-T11)  [app/Models/*Vote*.php]
#   R0  docs/a.md  ← documentation, plans and session records  [docs/**]

python3 $EKS classify --json $(git diff --name-only main...HEAD)
```

Exit codes: `0` classified (always, even for R3; classifying is not judging) · `1` invalid rule file · `2` usage error.

## How to change the rules

1. Edit `data/risk_rules.yaml`. **This is an R3 change.** Say why in the commit.
2. Add or adjust a row in `TestRealPublicDigitRules` (`tests/test_classification.py`) for every path whose tier you intend to change. The test pins real paths to tiers.
3. Run the tests.

## Testing

```bash
python3 -m pytest scripts/knowledgeos/governance/engineering_path/tests -q   # 85 passed at EKS-59
```

The tests were written RED first: glob semantics (13 cases), tier order, highest-wins (per change and per path), default reason, Windows separators, 6 invalid-config cases, task classes, 20 real PublicDigit paths, and the CLI.

## Pitfalls

- **A tier is not a verdict.** R3 does not mean "bad". It means "needs a contract and a human".
- **Tests are R0 unless they are guards.** Fitness functions (`tests/Architecture/**`), tenant tests and anonymity tests are R2/R3, because weakening a guard is an architectural change.
- **Renamed files:** classify both old and new paths. The git adapter (EKS-61) passes both.

**Traceability:** EKS-59 · plan rev 2 REQ-03/04, DD-7 · registry row #32 is now `covered` (home: `data/risk_rules.yaml`).
