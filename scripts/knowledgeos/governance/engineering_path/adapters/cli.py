"""Command-line adapter for the EKS engineering path.

PRODUCT-INDEPENDENT (EKS-71 boundary correction): EKS ships no product rules
and no product registry. A product supplies its own data with --rules /
--registry; paths resolve against --repo-root (default: the current directory).
Dependency direction: product → EKS, never EKS → product.

Exit codes: 0 = ok / advisory · 1 = invalid input or failed check · 2 = usage
error (including "no product data supplied"). Deterministic: no network, no LLM.
"""
from __future__ import annotations

import argparse
import json
from pathlib import Path
from typing import Sequence

from ..application.principle_registry import check_registry
from ..domain.classification import (
    RiskTier,
    RuleSet,
    TierDecision,
    check_calibration,
    classify,
    parse_calibration,
    parse_rules,
)
from ..domain.principles import ControlClass, Coverage
from . import briefing_cli, briefing_reminder
from .repository_paths import PathRefused, refuse_directory, to_repository_relative
from .yaml_files import filesystem_home_resolver, load_yaml

# What each tier asks of the developer TODAY, kept short (EKS-72: the repeated
# "change contract not yet available (EKS-60)" was noise in pilots 1 and 2).
# Truthful: nothing here mentions the contract mechanism, which does not exist
# yet; the JSON field `contract_mechanism_available: false` still records that.
TIER_GUIDANCE = {
    RiskTier.R0: "routine; no plan required",
    RiskTier.R1: "EP-01-Light",
    RiskTier.R2: "plan required (EP-01)",
    RiskTier.R3: "plan required (EP-01); human approval required",
}

COVERAGE_LABEL = {Coverage.COVERED: "home exists", Coverage.PLANNED: "planned", Coverage.NONE: "none"}


def load_rules(path: Path) -> RuleSet:
    return parse_rules(load_yaml(path))


def decision_to_dict(d: TierDecision) -> dict:
    return {
        "tier": d.tier.name,
        "requires_contract": d.requires_contract,
        "contract_mechanism_available": False,  # EKS-60 not built
        "paths": [
            {"path": p.path, "tier": p.tier.name, "reason": p.reason, "pattern": p.pattern}
            for p in d.paths
        ],
    }


def print_decision(d: TierDecision) -> None:
    print(f"Risk tier: {d.tier.name} ({TIER_GUIDANCE[d.tier]})")
    for p in sorted(d.paths, key=lambda x: (-x.tier, x.path)):
        print(f"  {p.tier.name}  {p.path}  ← {p.reason}" + (f"  [{p.pattern}]" if p.pattern else ""))


def _parser() -> argparse.ArgumentParser:
    p = argparse.ArgumentParser(prog="eks_path", description="EKS engineering path (advisory pilot)")
    sub = p.add_subparsers(dest="command", required=True)

    pr = sub.add_parser("principles", help="validate or summarise a product's principle registry")
    pr_sub = pr.add_subparsers(dest="action", required=True)
    for name in ("validate", "summary"):
        a = pr_sub.add_parser(name)
        a.add_argument("--registry", type=Path, help="the product's registry YAML (required)")
        a.add_argument("--repo-root", type=Path, default=Path.cwd())

    cl = sub.add_parser("classify", help="derive the risk tier of changed paths")
    cl.add_argument("paths", nargs="+")
    cl.add_argument("--rules", type=Path, help="the product's risk-rules YAML (required)")
    cl.add_argument("--json", action="store_true")
    cl.add_argument("--repo-root", type=Path, default=Path.cwd(),
                    help="paths are resolved against this root (default: the current directory)")

    ru = sub.add_parser("rules", help="check a product's risk rules")
    ru_sub = ru.add_subparsers(dest="action", required=True)
    ck = ru_sub.add_parser("check", help="validate rules and the product's calibration evidence")
    ck.add_argument("--rules", type=Path, help="the product's risk-rules YAML (required)")
    ck.add_argument("--repo-root", type=Path, default=Path.cwd())

    briefing_cli.add_parser(sub)  # EKS-83: the Engineering Briefing command
    briefing_reminder.add_parser(sub)  # EKS-85: the non-blocking plan-time reminder hook
    return p


def _no_rules() -> int:
    print("Usage error: no product rules supplied. EKS ships none; pass --rules <file> "
          "(the product owns its rules; see the product's engineering-path README).")
    return 2


def _classify(args: argparse.Namespace) -> int:
    if args.rules is None:
        return _no_rules()
    try:
        rules = load_rules(args.rules)
    except (ValueError, OSError) as exc:
        print(f"Risk rules INVALID: {exc}")
        return 1
    # EKS-75: make every path repository-relative first; refuse, never guess.
    # One refused path refuses the whole request (no partial, possibly
    # understated, decision is printed).
    relative, refused = [], []
    for raw in args.paths:
        try:
            rel = to_repository_relative(raw, args.repo_root)
            refuse_directory(raw, rel, args.repo_root)   # EKS-113: files only, never a directory
            relative.append(rel)
        except PathRefused as exc:
            refused.append((raw, str(exc)))
    if refused:
        if args.json:
            print(json.dumps({"refused": [{"path": p, "reason": r} for p, r in refused]}, indent=2))
        else:
            print("Refused: no risk tier was derived (every path must name a file inside the repository root).")
            for p, r in refused:
                print(f"  {p}: {r}")
        return 1
    decision = classify(relative, rules)
    if args.json:
        print(json.dumps(decision_to_dict(decision), indent=2))
    else:
        print_decision(decision)
    return 0


def _rules_check(args: argparse.Namespace) -> int:
    if args.rules is None:
        return _no_rules()
    try:
        raw = load_yaml(args.rules)
        rules = parse_rules(raw)
        cases = parse_calibration(raw)
    except (ValueError, OSError) as exc:
        print(f"Risk rules INVALID: {exc}")
        return 1
    print(f"Rules STRUCTURALLY VALID: {len(rules.rules)} rules, default {rules.default_tier.name}.")
    if not cases:
        print("calibration: no calibration evidence supplied (nothing checks these rules against real paths).")
        return 0
    exists = filesystem_home_resolver(Path(args.repo_root))
    failures = check_calibration(cases, rules, exists)
    print(f"calibration: {len(cases) - len(failures)}/{len(cases)} as expected")
    for f in failures:
        detail = f.reason if f.reason == "path does not exist" else f"expected {f.expected}, got {f.actual}"
        print(f"  {f.path}: {detail}")
    return 1 if failures else 0


def _principles(args: argparse.Namespace) -> int:
    if args.registry is None:
        print("Usage error: no registry supplied. EKS ships none; pass --registry <file> "
              "(the product owns its registry; see the product's engineering-path README).")
        return 2
    check = check_registry(lambda: load_yaml(args.registry), filesystem_home_resolver(Path(args.repo_root)))
    if not check.valid:
        print(f"Principle registry INVALID ({len(check.violations)} violations):")
        for v in check.violations:
            print(f"  [{v.code}] {v.message}")
        return 1
    reg = check.registry
    assert reg is not None
    if args.action == "validate":
        print(f"Principle registry STRUCTURALLY VALID: {len(reg.principles)} principles, every home path exists.")
        print("(Structure only: this does not show that any principle is implemented, adopted or enforced.)")
        return 0
    by_class = reg.count_by_primary()
    by_cov = reg.count_by_coverage()
    print("Primary class: " + " · ".join(f"{c.value} {by_class[c]}" for c in ControlClass))
    print("Home status:   " + " · ".join(f"{COVERAGE_LABEL[c]} {by_cov[c]}" for c in Coverage))
    print("('home exists' means a referenced file exists; it does not mean the principle is "
          "implemented, adopted or enforced. Some homes are PROPOSED or DRAFT documents.)")
    return 0


def main(argv: Sequence[str] | None = None) -> int:
    try:
        args = _parser().parse_args(argv)
    except SystemExit as exc:  # argparse exits on usage errors
        if argv and list(argv)[:1] == [briefing_reminder.COMMAND]:
            return 0  # EKS-85: a hook must never exit 2 (a PreToolUse block), even when misconfigured
        return 2 if exc.code else 0
    if args.command == "principles":
        return _principles(args)
    if args.command == "classify":
        return _classify(args)
    if args.command == "rules":
        return _rules_check(args)
    if args.command == "briefing":
        return briefing_cli.run(args)
    if args.command == briefing_reminder.COMMAND:
        return briefing_reminder.run(args)
    return 2
