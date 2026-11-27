"""EKS-71 correction 4: the home resolver must never resolve outside the
repository root (EKS-66/EKS-70: removing these guards left every test green)."""
from __future__ import annotations

from knowledgeos.governance.engineering_path.adapters.yaml_files import filesystem_home_resolver


def _layout(tmp_path):
    root = tmp_path / "repo"
    (root / "docs").mkdir(parents=True)
    (root / "docs" / "a.md").write_text("x")
    (tmp_path / "outside.md").write_text("secret")  # exists, but outside the root
    return root


def test_existing_file_inside_root_resolves(tmp_path):
    exists = filesystem_home_resolver(_layout(tmp_path))
    assert exists("docs/a.md") and exists("docs/a.md#section") and exists("docs")


def test_missing_file_does_not_resolve(tmp_path):
    assert not filesystem_home_resolver(_layout(tmp_path))("docs/ghost.md")


def test_parent_traversal_never_resolves_even_if_target_exists(tmp_path):
    exists = filesystem_home_resolver(_layout(tmp_path))
    assert (tmp_path / "outside.md").exists()
    assert not exists("../outside.md")
    assert not exists("docs/../../outside.md")


def test_absolute_path_never_resolves_even_if_target_exists(tmp_path):
    exists = filesystem_home_resolver(_layout(tmp_path))
    target = tmp_path / "outside.md"
    assert target.exists()
    assert not exists(str(target))


def test_empty_home_never_resolves(tmp_path):
    exists = filesystem_home_resolver(_layout(tmp_path))
    assert not exists("") and not exists("#anchor-only")
