# 03 — The EKS/PKS boundary and the pilot-readiness corrections (EKS-71)

## Purpose

**EKS is a product-independent engineering capability. Product knowledge belongs to the product.** (The Principal, 2026-11-27.)

EKS-58 and EKS-59 had placed PublicDigit's risk rules, real-path calibration tests and principle mapping **inside** the EKS package. The CLI also used them as its built-in default, so EKS depended on PublicDigit: the wrong direction.

This step:
1. restores the boundary;
2. completes the generic corrections that make EKS safe to use in a small advisory pilot.

## The boundary

```
PKS (PublicDigit product knowledge)              EKS (generic capability)
pks/engineering-path/                       scripts/knowledgeos/governance/engineering_path/
  risk_rules.yaml   ── --rules ──────────────▶     classifier, glob semantics, rule format,
    (rules + calibration evidence)                 calibration CHECK, CLI
  principles.yaml   ── --registry ───────────▶     registry format + validator
                                                   tests: synthetic data only
```

- **Dependency direction:** product → EKS. EKS ships **no** product data. It refuses to guess (exit `2`, *"no product rules supplied"*) and names no product anywhere in its code.
- **Enforced by tests** (`tests/test_architecture.py`):
  - no `.yaml`/`.yml`/`.json` file inside the EKS package;
  - no bundled default in `cli.py`;
  - no product name or product data path in non-test code.
- **Proof of independence:** the whole EKS suite (89 tests) passes in a copy of the package **outside** this repository.

## Key changes (all test-first)

| # | Change | Owner |
|---|---|---|
| 1 | PublicDigit's rules and registry moved (`git mv`) out of the EKS package to `pks/engineering-path/`, the root **Product Knowledge** namespace established by ruling **R-101**. R-101 is a narrow exception to R-37/R-40-A3, limited to these files. An interim stop in `docs/pks/` was abandoned: these are configuration and evidence, not documentation. | PKS |
| 1 | Voting, eligibility and tenancy calibration (EKS-70 finding E59-1): legacy vote/code/result controllers and services, voter eligibility, voting middleware and tenancy middleware are R3. Tests guarding them are R2, chosen by directory and subject (never by "contains Vot"). Demo path, voter import and invitation are not escalated. | PKS |
| 1 | Former EKS real-path tests became **calibration evidence** in the PKS rules file (`calibration:`, 67 cases). 5 original EKS-59 pins pointed at files that never existed; they were replaced by real files with the same intent. | PKS |
| — | New generic command `rules check`: validates any product's rules and checks its calibration (each path must exist and get its expected tier). | EKS |
| 2 | Truthful output: `STRUCTURALLY VALID`; `home exists` instead of `covered`; R2+ said *"plan required (EP-01); change contract not yet available (EKS-60)"*. **This was shortened by EKS-72** (guide 04) after two pilots found it noisy. JSON adds `contract_mechanism_available: false` (kept). | EKS |
| 3 | EKS's own layering guard is R2 and the ineffective `scripts/**/tests/**` rule is removed. **Both live in PublicDigit's rules**, because EKS cannot know where it is installed. | PKS |
| 4 | Resolver tests: `..` and absolute homes never resolve. The guide example uses `git diff --name-only --no-renames`. | EKS |

## How to use (PublicDigit)

**npm entry points** (product-owned; added with the Principal's approval, 2026-11-27):

```bash
npm run engineering-path:classify -- <paths…>     # e.g. -- $(git diff --name-only --no-renames main...HEAD)
npm run engineering-path:rules-check
npm run engineering-path:principles
```

They are thin wrappers that pass `pks/engineering-path/*` to the EKS launcher. **The dependency direction is kept:** the product's `package.json` knows EKS, and EKS knows no product. Long form:

```bash
EKS=scripts/knowledgeos/governance/engineering_path/eks_path.py
P=pks/engineering-path
python3 $EKS rules check --rules $P/risk_rules.yaml                      # calibration: 67/67 as expected
python3 $EKS classify --rules $P/risk_rules.yaml $(git diff --name-only --no-renames main...HEAD)
python3 $EKS principles validate --registry $P/principles.yaml
```

A second product would keep its own two files in its own knowledge store and pass them the same way. **No EKS change is needed.**

## Testing

```bash
python3 -m pytest scripts/knowledgeos/governance/engineering_path/tests -q    # 89 passed
```

**Meaningful RED, checked by mutation** (12 single-defect mutants in an isolated copy; all killed after one added test):
- the `..` and absolute-path guards (the two EKS-66/EKS-70 survivors);
- calibration existence, exact vs minimum, and the both-keys rule;
- each wording change;
- the no-bundled-default rule;
- the failing-calibration exit code.

## Pitfalls

- **A calibration case is evidence, not a rule.** If `rules check` fails after you change a rule, either the rule or the evidence is wrong. Decide which and say why in the commit.
- **`tests/Feature/Vote*Test.php` also matches root-level `Voter*Test.php`.** The glob engine has no character classes. Those files are voting-flow tests, but `VoterDashboardIntegrationTest` is a marginal over-classification (safe direction).
- **`app/Models/*Vote*.php` also matches `VoterInvitation`/`VoterRegistration`** (R3, safe direction). Narrowing it was deferred, because it would drop `VoterVerification`/`VoterIpVerification` below R3.
- **Not every risk is visible from a path.** For example, the cross-organisation registrar test of commit `85da16815` lives under a generic Governance path. A human may always raise a tier.

**Traceability:** EKS-71 · EKS-70 review §8 · Principal instructions of 2026-11-27 (boundary; minimum corrections) · `engineering/README.md` (*"the capability never depends on any product's domain concepts"*).
