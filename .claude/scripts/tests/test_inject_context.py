"""EKS-119 — SessionStart injection repair (AST-002), tested through its real interface.

Contract (design note revision 2, docs/knowledgeos/brainstorming/
20261201-0715-sessionstart-injection-index-and-pointers-design-note.md; plan
docs/plans/20261201-0716-sessionstart-injection-repair-implementation-plan.md):

- the output stays within a byte budget (measured 2026-12-01: 9,245 bytes
  delivered, 11,293 truncated; budget 6,900 = 25.4% margin), overridable by
  INJECT_CONTEXT_BUDGET;
- it carries pointers to every source, the CURRENT sections (§4.1 rules), a
  capped heading index, an explicitly declared plan or "none declared" (§4.2),
  and today's session log, capped;
- a failing part prints one reason line and never takes another part with it
  (§4.3); the script always exits 0;
- the source files are never modified.

Every test copies the real script into a temporary repository-shaped directory
with FIXTURE files; only T-1b reads the live repository, read-only.
"Unreadable" is simulated by a directory standing where a file is expected
(no permission changes).

Run:  python3 -m pytest .claude/scripts/tests -q
"""
from __future__ import annotations

import datetime as dt
import hashlib
import os
import shutil
import subprocess
from pathlib import Path

import pytest

REPO = Path(__file__).resolve().parents[3]
SCRIPT = REPO / ".claude" / "scripts" / "inject-context.sh"
BUDGET = 6900
SOURCES = (".claude/MEMORY.md", ".claude/CONTEXT.md", ".claude/CONTEXT-publicdigit.md")


# ---------------------------------------------------------------- helpers
def make_repo(tmp: Path, files: dict[str, str] | None = None, router: str | None = None) -> Path:
    root = tmp / "repo"
    (root / ".claude" / "scripts").mkdir(parents=True)
    (root / ".claude" / "sessions").mkdir()
    (root / ".claude" / "plans").mkdir()
    (root / "docs" / "plans").mkdir(parents=True)
    shutil.copy(SCRIPT, root / ".claude" / "scripts" / "inject-context.sh")
    defaults = {
        ".claude/MEMORY.md": "# Memory\n\n## Topic A\nalpha\n\n## Topic B\nbeta\n",
        ".claude/CONTEXT.md": "# Context\n\n## UPDATE one (CURRENT for EKS)\neks-current-body\n\n## UPDATE older\nold body\n",
        ".claude/CONTEXT-publicdigit.md": "# PD\n\n## NOTE latest pd\npd body\n",
    }
    defaults.update(files or {})
    for rel, text in defaults.items():
        if text is None:
            continue
        p = root / rel
        p.parent.mkdir(parents=True, exist_ok=True)
        p.write_text(text, encoding="utf-8")
    if router is not None:
        (root / ".claude" / "scripts" / "context-router.py").write_text(router, encoding="utf-8")
    return root


def run(root: Path, budget: int | None = BUDGET, env_extra: dict | None = None, script: Path | None = None):
    env = {k: v for k, v in os.environ.items() if k != "INJECT_CONTEXT_BUDGET"}
    if budget is not None:
        env["INJECT_CONTEXT_BUDGET"] = str(budget)
    env.update(env_extra or {})
    target = script or (root / ".claude" / "scripts" / "inject-context.sh")
    p = subprocess.run(["/bin/bash", str(target)], cwd="/", env=env,
                       capture_output=True, timeout=60)
    return p.returncode, p.stdout.decode("utf-8", errors="replace"), len(p.stdout)


def today_log(root: Path) -> Path:
    return root / ".claude" / "sessions" / f"{dt.date.today().isoformat()}.md"


def big(n_sections: int, body_bytes: int, marker: str = "") -> str:
    out = ["# Big\n"]
    for i in range(n_sections):
        out.append(f"\n## Section {i:04d} {marker}\n" + ("y" * 99 + "\n") * (body_bytes // 100))
    return "".join(out)


def digest(root: Path) -> dict[str, str]:
    return {rel: hashlib.sha256((root / rel).read_bytes()).hexdigest()
            for rel in SOURCES if (root / rel).is_file()}


# ---------------------------------------------------------------- T-1 / T-2 size and pointers
def test_t1a_large_fixtures_stay_within_budget(tmp_path):
    root = make_repo(tmp_path, {
        ".claude/MEMORY.md": big(300, 800),
        ".claude/CONTEXT.md": "# C\n\n## Now (CURRENT for EKS)\n" + "z" * 3000 + "\n" + big(400, 1500),
        ".claude/CONTEXT-publicdigit.md": big(200, 600),
    })
    today_log(root).write_text("# log\n" + ("line of the session log\n" * 2000), encoding="utf-8")
    rc, out, n = run(root)
    assert rc == 0
    assert n <= BUDGET, n


def test_t1b_live_repository_output_within_default_budget():
    env = {k: v for k, v in os.environ.items() if k != "INJECT_CONTEXT_BUDGET"}
    p = subprocess.run(["/bin/bash", str(SCRIPT)], cwd="/", env=env, capture_output=True, timeout=60)
    assert p.returncode == 0
    assert len(p.stdout) <= BUDGET, len(p.stdout)
    text = p.stdout.decode("utf-8", errors="replace")
    for rel in SOURCES:
        assert rel in text


def test_t1c_default_budget_is_the_measured_6900():
    assert "INJECT_CONTEXT_BUDGET:-6900" in SCRIPT.read_text(encoding="utf-8")


def test_t2_every_source_has_a_pointer_and_a_part(tmp_path):
    root = make_repo(tmp_path)
    today_log(root).write_text("today entry\n", encoding="utf-8")
    rc, out, n = run(root)
    assert rc == 0
    for rel in SOURCES:
        assert rel in out
    assert "Full files are NOT injected" in out
    assert today_log(root).name in out
    assert "active plan:" in out


def test_t2b_tiny_budget_keeps_pointers(tmp_path):
    root = make_repo(tmp_path, {".claude/MEMORY.md": big(200, 500)})
    rc, out, n = run(root, budget=1200)
    assert rc == 0
    for rel in SOURCES:
        assert rel in out
    assert n <= 1200, n


# ---------------------------------------------------------------- T-3 CURRENT markers (§4.1)
def test_t3a_absent_marker_is_reported_not_guessed(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT-publicdigit.md": "# PD\n\n## NOTE newest pd entry\nnewest-body-text\n"})
    rc, out, _ = run(root)
    assert "no CURRENT marker found" in out
    assert "newest-body-text" not in out          # the newest entry is not presented as current
    assert "NOTE newest pd entry" in out          # but it is listed as a heading


def test_t3b_single_marker_section_printed(tmp_path):
    root = make_repo(tmp_path)
    rc, out, _ = run(root)
    assert "UPDATE one (CURRENT for EKS)" in out
    assert "eks-current-body" in out
    assert "old body" not in out


def test_t3c_duplicate_markers_surfaced_not_chosen(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md":
        "# C\n\n## First (CURRENT for EKS)\nfirst-body\n\n## Second (CURRENT for EKS)\nsecond-body\n"})
    rc, out, _ = run(root)
    assert "First (CURRENT for EKS)" in out and "Second (CURRENT for EKS)" in out
    assert "duplicate CURRENT markers" in out
    assert "first-body" in out
    assert "second-body" not in out


def test_t3d_malformed_markers_are_not_markers(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md":
        "# C\n\n## Heading CURRENT for EKS without parenthesis\nbody-a\n\n## Plain\ntext mentions (CURRENT for X) in the body\nbody-b\n"})
    rc, out, _ = run(root)
    assert "body-a" not in out and "body-b" not in out
    assert "no CURRENT marker found" in out


def test_t3e_oversized_section_truncated_with_pointer(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\n\n## Huge (CURRENT for EKS)\n" + ("w" * 99 + "\n") * 600})
    rc, out, n = run(root)
    assert n <= BUDGET
    assert "truncated" in out
    assert ".claude/CONTEXT.md" in out
    assert "line 3" in out                          # the section's start line is carried


def test_t3f_superseded_entry_never_current(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md":
        "# C\n\n## Old (CURRENT for EKS) (superseded by the entry above)\nold-current-body\n"})
    rc, out, _ = run(root)
    assert "old-current-body" not in out


# ---------------------------------------------------------------- T-4 plan resolution (§4.2)
def test_t4a_no_declaration_none_declared(tmp_path):
    root = make_repo(tmp_path)
    rc, out, _ = run(root)
    assert "active plan: none declared" in out


def test_t4b_docs_plans_declaration(tmp_path):
    root = make_repo(tmp_path, {
        ".claude/CONTEXT.md": "# C\nPlan: docs/plans/x-plan.md\n\n## A (CURRENT for EKS)\nb\n",
        "docs/plans/x-plan.md": "# X plan\nPLAN-X-MARKER\n",
    })
    rc, out, _ = run(root)
    assert "docs/plans/x-plan.md" in out and "PLAN-X-MARKER" in out


def test_t4c_claude_plans_declaration(tmp_path):
    root = make_repo(tmp_path, {
        ".claude/CONTEXT.md": "# C\nPlan: .claude/plans/y.md\n",
        ".claude/plans/y.md": "# Y\nPLAN-Y-MARKER\n",
    })
    rc, out, _ = run(root)
    assert "PLAN-Y-MARKER" in out


def test_t4d_declared_but_missing_is_reported_not_substituted(tmp_path):
    root = make_repo(tmp_path, {
        ".claude/CONTEXT.md": "# C\nPlan: docs/plans/missing.md\n",
        "docs/plans/other.md": "# other\nOTHER-PLAN-MARKER\n",
    })
    rc, out, _ = run(root)
    assert "declared plan not found or unreadable: docs/plans/missing.md" in out
    assert "OTHER-PLAN-MARKER" not in out


def test_t4e_unsupported_path_reported(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\nPlan: /etc/passwd\n"})
    rc, out, _ = run(root)
    assert "declared plan path not supported: /etc/passwd" in out
    assert "root:" not in out


def test_t4f_prose_mention_is_not_a_declaration(tmp_path):
    root = make_repo(tmp_path, {
        ".claude/CONTEXT.md": "# C\nsee plan `.claude/plans/old.md` for history\n",
        ".claude/plans/old.md": "# old\nOLD-PLAN-MARKER\n",
    })
    rc, out, _ = run(root)
    assert "OLD-PLAN-MARKER" not in out
    assert "active plan: none declared" in out


def test_t4g_newest_mtime_plan_is_not_selected(tmp_path):
    root = make_repo(tmp_path, {".claude/plans/newest.md": "# newest\nNEWEST-PLAN-MARKER\n"})
    rc, out, _ = run(root)
    assert "NEWEST-PLAN-MARKER" not in out


# ---------------------------------------------------------------- T-5 preservation
def test_t5_sources_are_byte_identical_after_a_run(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\n\n## A (CURRENT for EKS)\nbody\n"})
    before = digest(root)
    run(root)
    assert digest(root) == before


# ---------------------------------------------------------------- T-6 / T-7 failures (§4.3)
@pytest.mark.parametrize("rel", SOURCES)
def test_t6_unreadable_source_isolated(tmp_path, rel):
    root = make_repo(tmp_path, {rel: None})
    (root / rel).mkdir(parents=True)               # a directory where the file should be
    rc, out, n = run(root)
    assert rc == 0 and n <= BUDGET
    assert f"{rel}: unavailable" in out
    others = [r for r in SOURCES if r != rel]
    for r in others:
        assert r in out
    if rel != ".claude/CONTEXT.md":
        assert "eks-current-body" in out           # other parts intact


def test_t6_missing_source_isolated(tmp_path):
    root = make_repo(tmp_path, {".claude/MEMORY.md": None})
    rc, out, _ = run(root)
    assert rc == 0
    assert ".claude/MEMORY.md: unavailable" in out
    assert "eks-current-body" in out


def test_t6_unreadable_declared_plan(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\nPlan: docs/plans/d.md\n"})
    (root / "docs" / "plans" / "d.md").mkdir()
    rc, out, _ = run(root)
    assert rc == 0
    assert "declared plan not found or unreadable: docs/plans/d.md" in out


def test_t6_unreadable_session_log(tmp_path):
    root = make_repo(tmp_path)
    today_log(root).mkdir()
    rc, out, _ = run(root)
    assert rc == 0
    assert "session log: unavailable" in out
    assert "eks-current-body" in out


def test_t6_failing_router_isolated(tmp_path):
    root = make_repo(tmp_path, router="raise SystemExit('router boom')\n")
    rc, out, n = run(root)
    assert rc == 0 and n <= BUDGET
    assert "context router: unavailable" in out
    assert "eks-current-body" in out


def test_t6_noisy_router_capped(tmp_path):
    root = make_repo(tmp_path, router="print('r' * 50000)\n")
    rc, out, n = run(root)
    assert rc == 0 and n <= BUDGET


def test_t7_early_failure_exits_zero_without_oversize(tmp_path):
    root = make_repo(tmp_path, {".claude/MEMORY.md": big(300, 800)})
    rc, out, n = run(root, env_extra={"PATH": "/nonexistent"})
    assert rc == 0
    assert n <= BUDGET


# ---------------------------------------------------------------- T-8 worktree
def test_t8_worktree_resolves_its_own_files(tmp_path):
    root = make_repo(tmp_path)
    g = ["git", "-C", str(root), "-c", "user.name=t", "-c", "user.email=t@example.invalid"]
    subprocess.run(g[:3] + ["init", "-q"], check=True)
    subprocess.run(g + ["add", "-A"], check=True)
    subprocess.run(g + ["commit", "-qm", "fixture"], check=True)
    wt = tmp_path / "wt"
    subprocess.run(g[:3] + ["worktree", "add", "-q", str(wt)], check=True)
    (wt / ".claude" / "CONTEXT.md").write_text("# C\n\n## WT entry (CURRENT for EKS)\nworktree-body\n", encoding="utf-8")
    rc, out, _ = run(wt, script=wt / ".claude" / "scripts" / "inject-context.sh")
    assert rc == 0
    assert "worktree-body" in out
    assert "eks-current-body" not in out
