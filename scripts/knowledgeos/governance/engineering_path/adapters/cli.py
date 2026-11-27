"""Command-line adapter for the EKS engineering path.

Exit codes: 0 = ok / advisory · 1 = invalid input or (only when enforcement is
switched on) a failed check · 2 = usage error. Deterministic: no network, no
LLM. Commands are added story by story (EKS-58: principles).
"""
from __future__ import annotations

import argparse
from pathlib import Path
from typing import Sequence

from ..application.principle_registry import check_registry
from ..domain.principles import ControlClass, Coverage
from .yaml_files import filesystem_home_resolver, load_yaml

PKG_DIR = Path(__file__).resolve().parents[1]
DEFAULT_REPO_ROOT = PKG_DIR.parents[3]
DEFAULT_REGISTRY = PKG_DIR / "data" / "principles.yaml"


def _parser() -> argparse.ArgumentParser:
    p = argparse.ArgumentParser(prog="eks_path", description="EKS engineering path (advisory pilot)")
    sub = p.add_subparsers(dest="command", required=True)

    pr = sub.add_parser("principles", help="the 97-lesson principle registry")
    pr_sub = pr.add_subparsers(dest="action", required=True)
    for name in ("validate", "summary"):
        a = pr_sub.add_parser(name)
        a.add_argument("--registry", type=Path, default=DEFAULT_REGISTRY)
    return p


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
    return 2
