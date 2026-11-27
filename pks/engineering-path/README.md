# PKS — PublicDigit's engineering-path knowledge

**Date:** 2026-11-27 · **Source:** EKS-71 boundary correction (Principal: *"EKS is product-independent. Product knowledge belongs to the product."*)
**Classification:** **Product Knowledge**: machine-readable, product-owned (YAML), plus this orientation README · **Status:** ADVISORY pilot data. Nothing here blocks work.
**Placement:** the root `pks/` namespace, established by ruling **R-101** (`engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md`, 2026-11-27).
- **What R-101 does:** a narrow exception to R-37 (top-level folders) and R-40/A3 (moves). It classifies `pks/` as a Product Knowledge concern under ES-005.1, and permits `pks/engineering-path/` and these three files only.
- **Why not `docs/`:** these files are configuration and evidence read by a tool, not documentation. `docs/` holds documentation.
- **What R-101 does not do:** it migrates no other PKS location (`docs/pks`, `docs/knowledge`, `scripts/lib/EngineeringKnowledge`, …) and creates no other folder.

## The boundary (R-101 §3)

- **PKS owns** product-specific knowledge: rules, architecture mappings, risk calibration, configuration, evidence.
- **EKS stays product-independent**: generic mechanisms, methodology, schemas, tooling, validation.
- **PKS supplies its inputs to EKS** (`--rules`, `--registry`). **EKS never references PKS or PublicDigit.**
- A new product starts with an **empty** PKS. Without product knowledge, EKS refuses to classify (exit 2, *"no product rules supplied"*), so PKS is filled as real changes need it.

  *That is a description of current behaviour, not a ratified standard: a formal "Product Engineering Bootstrap" rule would need the ARB (R-38; see EKS-65).*

---

## What lives here, and why here

| File | What it is | Used by |
|---|---|---|
| `risk_rules.yaml` | PublicDigit's **risk-tier rules** (which paths are R0…R3) **plus `calibration:`**, real paths with the tier each must get (67 cases, including voting, eligibility, tenancy and their guarding tests) | EKS `classify` / `rules check` via `--rules` |
| `principles.yaml` | PublicDigit's **mapping of the 97 architecture lessons** to its own documents, tests and backlog items | EKS `principles validate` / `summary` via `--registry` |

**EKS** (`scripts/knowledgeos/governance/engineering_path/`) is the generic engine and ships **none** of this. **Dependency direction: PKS → EKS, never EKS → PublicDigit.** EKS tests prove the separation: no product data or product name inside the EKS package.

## Developer use

**Short form: the npm entry points.** These are product-owned: they pass PKS's files to EKS, and EKS itself never names PKS.

```bash
npm run engineering-path:classify -- app/Http/Controllers/VoteController.php   # paths after --
npm run engineering-path:classify -- --json $(git diff --name-only --no-renames main...HEAD)
npm run engineering-path:rules-check      # rules + calibration (67/67)
npm run engineering-path:principles       # registry structurally valid?
```

**Paths and the repository root (EKS-75).** `classify` resolves every path against the repository root: by default the current directory, which is the repository root when you use the npm scripts. Relative, `./`, absolute and aliased absolute paths to the same file get the same tier. A path outside the repository (or escaping it with `..`) is **refused** (exit 1, no tier). When you run the long form from another directory, add `--repo-root <repository>`.

**Long form** (the same commands without npm):

```bash
EKS=scripts/knowledgeos/governance/engineering_path/eks_path.py
P=pks/engineering-path

# before starting a change: how risky is it?
python3 $EKS classify --rules $P/risk_rules.yaml $(git diff --name-only --no-renames main...HEAD)
#   R0 routine · R1 EP-01-Light · R2 plan required (EP-01) · R3 plan required (EP-01); human approval required

# after editing the rules (an R3 change): rules and calibration still agree?
python3 $EKS rules check --rules $P/risk_rules.yaml        # → calibration: 67/67 as expected

# the lesson mapping is well-formed and every home path exists?
python3 $EKS principles validate --registry $P/principles.yaml
```

Always use `--no-renames`: plain `--name-only` lists only a rename's destination, so a guard test moved out of `tests/Architecture/` would look routine.

## Administrator instructions

1. **Requirements:** Python ≥ 3.10 and PyYAML (`pip install pyyaml`). PyYAML is not yet declared in a manifest (EKS-70 finding E58-7, deferred).
2. **Nothing to install or activate.** No hook, CI job or git hook is wired, and the pilot is run by hand (decision: Principal, 2026-11-27). The three npm entry points `engineering-path:*` in `package.json` were approved by the Principal (2026-11-27) and are convenience only.
   - **They call `python3`.** On Windows, where `python3` is often missing, run the long-form commands with `python` or `py`, or add a `python3` alias.
   - **They run from the repository root**: npm resolves to the `package.json` directory even when called from a subfolder.
3. **Changing who-is-R3:** edit `risk_rules.yaml` and its `calibration:` section together, run `rules check`, and say why in the commit. This file decides what needs a plan, so treat every edit to it as R3.
4. **Do not** copy these files into the EKS package. EKS's own tests fail if product data appears there.
5. **Structure:** do not add files or folders under `pks/` beyond what R-101 permits; any further structural change needs its own ARB act.

## Known limits (honest)

- A path says **where** a change happened, never **what** it does. A human may always raise a tier.
- `tests/Feature/Vote*Test.php` also catches root-level `Voter*Test.php`, and `app/Models/*Vote*.php` also catches `VoterInvitation`/`VoterRegistration`. Both are safe-direction over-classification; narrowing them is deferred.
- `principles.yaml` still uses the field value `covered`. The tool prints it as **"home exists"**, which is all it means (registry remodel deferred: EKS-67).
