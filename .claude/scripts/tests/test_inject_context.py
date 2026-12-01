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
import re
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


def run_raw(root: Path, budget: int = BUDGET) -> bytes:
    env = {k: v for k, v in os.environ.items() if k != "INJECT_CONTEXT_BUDGET"}
    env["INJECT_CONTEXT_BUDGET"] = str(budget)
    return subprocess.run(["/bin/bash", str(root / ".claude" / "scripts" / "inject-context.sh")],
                          cwd="/", env=env, capture_output=True, timeout=60).stdout


def tool_dir(tmp: Path, exclude: set[str]) -> Path:
    """A PATH directory with the hook's tools, minus the excluded ones."""
    d = tmp / "bin"
    d.mkdir(exist_ok=True)
    for t in ("awk", "wc", "tr", "date", "head", "mkdir", "timeout", "python3"):
        if t in exclude:
            continue
        real = shutil.which(t)
        assert real, t
        (d / t).symlink_to(real)
    return d


def parts_of(out: str) -> dict[str, str]:
    """Split the output at '--- ' part headers (the pointer block is '')."""
    parts, name = {"": ""}, ""
    for line in out.splitlines(keepends=True):
        if line.startswith("--- "):
            name = line.strip()
            parts[name] = ""
        parts[name] += line
    return parts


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


def test_t2c_budget_below_pointer_block_still_prints_every_pointer(tmp_path):
    root = make_repo(tmp_path, {".claude/MEMORY.md": big(200, 500)})
    rc, out, n = run(root, budget=300)
    assert rc == 0
    for rel in SOURCES:
        assert rel in out
    assert "--- " not in out                        # no part fits; the pointer block alone is printed


def test_t2d_each_part_stays_within_its_share(tmp_path):
    root = make_repo(tmp_path, {
        ".claude/MEMORY.md": big(300, 800),
        ".claude/CONTEXT.md": "# C\n\n## Now (CURRENT for EKS)\n" + "z" * 9000 + "\n" + big(400, 1500),
        ".claude/CONTEXT-publicdigit.md": big(200, 600),
    })
    today_log(root).write_text("log line\n" * 3000, encoding="utf-8")
    rc, out, n = run(root)
    for name, text in parts_of(out).items():
        if name:
            assert len(text.encode()) <= 0.40 * BUDGET, (name, len(text.encode()))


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
    assert "## Second (CURRENT for EKS) [line 6]\n  ! duplicate CURRENT markers for (CURRENT for EKS): verify in .claude/CONTEXT.md\n" in out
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
    assert re.search(r"\.\.\. truncated: \d+ of 60000 bytes; read \.claude/CONTEXT\.md from line 3\n", out), out


def test_t3f_superseded_entry_never_current(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md":
        "# C\n\n## Old (CURRENT for EKS) (superseded by the entry above)\nold-current-body\n"})
    rc, out, _ = run(root)
    assert "old-current-body" not in out


def test_t3g_superseded_next_to_a_real_current(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md":
        "# C\n\n## New (CURRENT for EKS)\nnew-body\n\n## Old (CURRENT for EKS) (superseded by the entry above)\nold-body\n"})
    rc, out, _ = run(root)
    assert "new-body" in out and "old-body" not in out
    assert "duplicate CURRENT markers" not in out


def test_t3h_multibyte_headings_stay_valid_utf8(tmp_path):
    heads = "".join(f"\n## 📍✅ 日本語 entry {i} " + "é" * 80 + "\nbody\n" for i in range(40))
    root = make_repo(tmp_path, {".claude/MEMORY.md": "# M\n" + heads,
                                ".claude/CONTEXT.md": "# C\n\n## 📍 Now (CURRENT for EKS) " + "ü" * 70 + "\n" + "ä" * 5000 + "\n"})
    raw = run_raw(root)
    raw.decode("utf-8")                             # strict: raises on a split character
    assert len(raw) <= BUDGET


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


def test_t4e2_dotdot_path_rejected(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\nPlan: docs/plans/../../etc/x.md\n"})
    rc, out, _ = run(root)
    assert "declared plan path not supported: docs/plans/../../etc/x.md" in out


def test_t4e3_first_plan_line_wins(tmp_path):
    root = make_repo(tmp_path, {
        ".claude/CONTEXT.md": "# C\nPlan: docs/plans/one.md\nPlan: docs/plans/two.md\n",
        "docs/plans/one.md": "ONE-MARKER\n", "docs/plans/two.md": "TWO-MARKER\n",
    })
    rc, out, _ = run(root)
    assert "ONE-MARKER" in out and "TWO-MARKER" not in out


def test_t4e4_crlf_line_is_accepted(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\r\nPlan: docs/plans/a.md\r\n", "docs/plans/a.md": "A-MARKER\n"})
    rc, out, _ = run(root)
    assert "A-MARKER" in out


def test_t4e5_whitespace_in_path_reported_whole(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\nPlan: docs/plans/my plan.md\n"})
    rc, out, _ = run(root)
    assert "declared plan path not supported (contains whitespace): docs/plans/my plan.md" in out


def test_t4e6_symlinked_plan_rejected(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\nPlan: docs/plans/link.md\n"})
    outside = tmp_path / "outside.md"
    outside.write_text("OUTSIDE-MARKER\n", encoding="utf-8")
    (root / "docs" / "plans" / "link.md").symlink_to(outside)
    rc, out, _ = run(root)
    assert "declared plan path not supported (symlink): docs/plans/link.md" in out
    assert "OUTSIDE-MARKER" not in out


# EKS-120 N-1: containment is checked on the fully resolved path, not only the last component.
def _outside_plan_dir(tmp_path: Path) -> Path:
    d = tmp_path / "outside"
    d.mkdir()
    (d / "x.md").write_text("OUTSIDE-MARKER\n", encoding="utf-8")
    return d


def test_t4e7_symlinked_subdirectory_outside_repo_rejected(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\nPlan: docs/plans/sub/x.md\n"})
    (root / "docs" / "plans" / "sub").symlink_to(_outside_plan_dir(tmp_path))
    rc, out, _ = run(root)
    assert rc == 0
    assert "active plan: declared plan path not supported (outside the repository): docs/plans/sub/x.md" in out
    assert "OUTSIDE-MARKER" not in out


def test_t4e8_symlinked_docs_plans_outside_repo_rejected(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\nPlan: docs/plans/x.md\n"})
    (root / "docs" / "plans").rmdir()
    (root / "docs" / "plans").symlink_to(_outside_plan_dir(tmp_path))
    rc, out, _ = run(root)
    assert rc == 0
    assert "active plan: declared plan path not supported (outside the repository): docs/plans/x.md" in out
    assert "OUTSIDE-MARKER" not in out


def test_t4e9_symlinked_claude_plans_outside_repo_rejected(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\nPlan: .claude/plans/x.md\n"})
    (root / ".claude" / "plans").rmdir()
    (root / ".claude" / "plans").symlink_to(_outside_plan_dir(tmp_path))
    rc, out, _ = run(root)
    assert rc == 0
    assert "active plan: declared plan path not supported (outside the repository): .claude/plans/x.md" in out
    assert "OUTSIDE-MARKER" not in out


def test_t4e11_plans_dir_linked_elsewhere_inside_repo_rejected_with_true_reason(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\nPlan: docs/plans/x.md\n",
                                "other/x.md": "OTHER-MARKER\n"})
    (root / "docs" / "plans").rmdir()
    (root / "docs" / "plans").symlink_to(root / "other")
    rc, out, _ = run(root)
    assert ("active plan: declared plan path not supported (resolves outside docs/plans/ and .claude/plans/): "
            "docs/plans/x.md") in out
    assert "outside the repository" not in out
    assert "OTHER-MARKER" not in out


def test_t4e10_real_subdirectory_inside_plans_still_accepted(tmp_path):
    root = make_repo(tmp_path, {".claude/CONTEXT.md": "# C\nPlan: docs/plans/sub/x.md\n",
                                "docs/plans/sub/x.md": "# Sub plan\nINSIDE-MARKER\n"})
    rc, out, _ = run(root)
    assert "active plan: docs/plans/sub/x.md (declared in .claude/CONTEXT.md" in out
    assert "INSIDE-MARKER" in out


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
    root = make_repo(tmp_path, {
        ".claude/CONTEXT.md": "# C\nPlan: docs/plans/p.md\n\n## A (CURRENT for EKS)\nbody\n",
        "docs/plans/p.md": "# plan\n" + "step\n" * 200,
    })
    today_log(root).write_text("log\n" * 500, encoding="utf-8")
    extra = [root / "docs/plans/p.md", today_log(root)]
    before = (digest(root), [hashlib.sha256(p.read_bytes()).hexdigest() for p in extra])
    run(root)
    after = (digest(root), [hashlib.sha256(p.read_bytes()).hexdigest() for p in extra])
    assert after == before


# ---------------------------------------------------------------- T-6 / T-7 failures (§4.3)
@pytest.mark.parametrize("rel", SOURCES)
def test_t6_unreadable_source_isolated(tmp_path, rel):
    root = make_repo(tmp_path, {rel: None})
    (root / rel).mkdir(parents=True)               # a directory where the file should be
    rc, out, n = run(root)
    assert rc == 0 and n <= BUDGET
    assert re.search(rf"^{re.escape(rel)}: unavailable \(unreadable\); source: {re.escape(rel)}$", out, re.M), out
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


def test_t6_router_timeout_reported(tmp_path):
    root = make_repo(tmp_path, router="import time\ntime.sleep(30)\n")
    rc, out, n = run(root)
    assert rc == 0
    assert "context router: unavailable (exit 124); source: .claude/scripts/context-router.py" in out


def test_t6_router_without_python3_reported(tmp_path):
    root = make_repo(tmp_path, router="print('hello')\n")
    rc, out, _ = run(root, env_extra={"PATH": str(tool_dir(tmp_path, {"python3"}))})
    assert rc == 0
    assert "context router: unavailable (python3 not found)" in out


def test_t6_router_without_timeout_not_run(tmp_path):
    root = make_repo(tmp_path, router="print('ROUTER-RAN')\n")
    rc, out, _ = run(root, env_extra={"PATH": str(tool_dir(tmp_path, {"timeout"}))})
    assert rc == 0
    assert "context router: unavailable (no timeout tool" in out
    assert "ROUTER-RAN" not in out


def test_t6_parse_error_isolated(tmp_path):
    real_awk = shutil.which("awk")
    d = tmp_path / "fakebin"
    d.mkdir()
    fake = d / "awk"
    # EKS-120 N-2: fail ONLY index_of's program ("Headings (file order") on CONTEXT-publicdigit.md, so
    # cap() and the other parts run normally. The old pipeline `index_of | cap || …` hides this failure.
    fake.write_text('#!/bin/sh\nprog=0; pd=0\n'
                    'for a in "$@"; do case "$a" in *"Headings (file order"*) prog=1;; '
                    '*CONTEXT-publicdigit.md) pd=1;; esac; done\n'
                    '[ "$prog$pd" = 11 ] && exit 2\n'
                    f'exec {real_awk} "$@"\n', encoding="utf-8")
    fake.chmod(0o755)
    root = make_repo(tmp_path)
    rc, out, n = run(root, env_extra={"PATH": f"{d}:{os.environ['PATH']}"})
    assert rc == 0 and n <= BUDGET
    assert ".claude/CONTEXT-publicdigit.md: unavailable (parse error); source: .claude/CONTEXT-publicdigit.md" in out
    assert "eks-current-body" in out


def test_t7_without_tools_prints_pointers_only(tmp_path):
    root = make_repo(tmp_path, {".claude/MEMORY.md": big(300, 800)})
    rc, out, n = run(root, env_extra={"PATH": "/nonexistent"})
    assert rc == 0
    assert n <= BUDGET
    for rel in SOURCES:
        assert rel in out
    assert "index unavailable: awk not found" in out
    assert sorted(p.name for p in tmp_path.iterdir()) == ["repo"]   # nothing written outside the fixture repository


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
