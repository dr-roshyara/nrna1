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
- **Rules are supplied by the product, not by EKS** (EKS-71, guide 03). PublicDigit's rules live in PKS: `pks/engineering-path/risk_rules.yaml`.
- `adapters/cli.py`: the `classify` and `rules check` commands.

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
RULES=pks/engineering-path/risk_rules.yaml          # PublicDigit's rules (PKS)
python3 $EKS classify --rules $RULES app/Models/Vote.php docs/a.md
# Risk tier: R3 (plan required (EP-01); human approval required)
#   R3  app/Models/Vote.php  ← vote anonymity and the voting record (ADR-T11)  [app/Models/*Vote*.php]
#   R0  docs/a.md  ← documentation, plans and session records  [docs/**]

# a branch's changes: --no-renames lists BOTH sides of a rename (EKS-71);
# plain --name-only lists only the destination, so moving a guard test out of
# tests/Architecture/ would look like R0.
python3 $EKS classify --rules $RULES --json $(git diff --name-only --no-renames main...HEAD)
```

Exit codes: `0` classified (always, even for R3; classifying is not judging) · `1` invalid rule file, **or a path refused because it lies outside the repository root** (EKS-75, guide 05) · `2` usage error, **including no `--rules` given** (EKS ships no rules).

## How to change the rules

1. Edit the product's rules file (PublicDigit: `pks/engineering-path/risk_rules.yaml`). **This is an R3 change.** Say why in the commit.
2. Add or adjust an entry in that file's `calibration:` section for every real path whose tier you intend to change (`tier:` exact, `min_tier:` at least).
3. Run `python3 $EKS rules check --rules $RULES`. It must print `calibration: N/N as expected`.

## Testing

```bash
python3 -m pytest scripts/knowledgeos/governance/engineering_path/tests -q   # 85 passed at EKS-59
```

The tests were written RED first: glob semantics (13 cases), tier order, highest-wins (per change and per path), default reason, Windows separators, 6 invalid-config cases, task classes, 20 real PublicDigit paths, and the CLI.

## Pitfalls

- **A tier is not a verdict.** R3 does not mean "bad". It means "needs a contract and a human".
- **Tests are R0 unless they are guards.** Fitness functions (`tests/Architecture/**`), tenant tests and anonymity tests are R2/R3, because weakening a guard is an architectural change.
- **Renamed files:** use `git diff --name-only --no-renames` so both old and new paths are classified (verified on rename commit `51fdbfb8b`).

**Traceability:** EKS-59 · plan rev 2 REQ-03/04, DD-7 · corrected by EKS-71 (rules moved to PKS; truthful output; rename-safe example), see guide 03.
