"""Command-line adapter for the EKS engineering path.

Exit codes: 0 = ok / advisory · 1 = invalid input or (only when enforcement is
switched on) a failed check · 2 = usage error. Deterministic: no network, no
LLM. Commands are added story by story (EKS-58: principles).
"""
from __future__ import annotations

import argparse
import json
from pathlib import Path
from typing import Sequence

from ..application.principle_registry import check_registry
from ..domain.classification import RuleSet, TierDecision, classify, parse_rules
from ..domain.principles import ControlClass, Coverage
from .yaml_files import filesystem_home_resolver, load_yaml

PKG_DIR = Path(__file__).resolve().parents[1]
DEFAULT_REPO_ROOT = PKG_DIR.parents[3]
DEFAULT_REGISTRY = PKG_DIR / "data" / "principles.yaml"
DEFAULT_RULES = PKG_DIR / "data" / "risk_rules.yaml"


def load_rules(path: Path) -> RuleSet:
    return parse_rules(load_yaml(path))


def decision_to_dict(d: TierDecision) -> dict:
    return {
        "tier": d.tier.name,
        "requires_contract": d.requires_contract,
        "paths": [
            {"path": p.path, "tier": p.tier.name, "reason": p.reason, "pattern": p.pattern}
            for p in d.paths
        ],
    }


def print_decision(d: TierDecision) -> None:
    need = "change contract REQUIRED" if d.requires_contract else "change contract not required"
    print(f"Risk tier: {d.tier.name} ({need})")
    for p in sorted(d.paths, key=lambda x: (-x.tier, x.path)):
        print(f"  {p.tier.name}  {p.path}  ← {p.reason}" + (f"  [{p.pattern}]" if p.pattern else ""))


def _parser() -> argparse.ArgumentParser:
    p = argparse.ArgumentParser(prog="eks_path", description="EKS engineering path (advisory pilot)")
    sub = p.add_subparsers(dest="command", required=True)

    pr = sub.add_parser("principles", help="the 97-lesson principle registry")
    pr_sub = pr.add_subparsers(dest="action", required=True)
    for name in ("validate", "summary"):
        a = pr_sub.add_parser(name)
        a.add_argument("--registry", type=Path, default=DEFAULT_REGISTRY)

    cl = sub.add_parser("classify", help="derive the risk tier of changed paths")
    cl.add_argument("paths", nargs="+")
    cl.add_argument("--rules", type=Path, default=DEFAULT_RULES)
    cl.add_argument("--json", action="store_true")
    return p


def _classify(args: argparse.Namespace) -> int:
    try:
        rules = load_rules(args.rules)
    except (ValueError, OSError) as exc:
        print(f"Risk rules INVALID: {exc}")
        return 1
    decision = classify(args.paths, rules)
    if args.json:
        print(json.dumps(decision_to_dict(decision), indent=2))
    else:
        print_decision(decision)
    return 0


def _principles(args: argparse.Namespace, repo_root: Path) -> int:
    check = check_registry(lambda: load_yaml(args.registry), filesystem_home_resolver(repo_root))
    if not check.valid:
        print(f"Principle registry INVALID ({len(check.violations)} violations):")
        for v in check.violations:
            print(f"  [{v.code}] {v.message}")
        return 1
    reg = check.registry
    assert reg is not None
    if args.action == "validate":
        print(f"Principle registry VALID: {len(reg.principles)} principles, every home resolves.")
        return 0
    by_class = reg.count_by_primary()
    by_cov = reg.count_by_coverage()
    print("Primary class: " + " · ".join(f"{c.value} {by_class[c]}" for c in ControlClass))
    print("Coverage:      " + " · ".join(f"{c.value} {by_cov[c]}" for c in Coverage))
    print("(Coverage says where a lesson is handled, never that it is followed.)")
    return 0


def main(argv: Sequence[str] | None = None, repo_root: Path = DEFAULT_REPO_ROOT) -> int:
    try:
        args = _parser().parse_args(argv)
    except SystemExit as exc:  # argparse exits on usage errors
        return 2 if exc.code else 0
    if args.command == "principles":
        return _principles(args, Path(repo_root))
    if args.command == "classify":
        return _classify(args)
    return 2
