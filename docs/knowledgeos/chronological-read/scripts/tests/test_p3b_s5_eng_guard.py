"""G1 §3a(1) (G-LOG-0110): the engineering isolation guard. Every engineering command runs in a git worktree or clone
whose top level is NOT the production checkout; the guard refuses (fail-closed) otherwise, and also when the top level
cannot be determined.
  cd scripts/tests && PYTHONPATH=.:.. python3 -B -m unittest test_p3b_s5_eng_guard
"""
import os
import subprocess
import tempfile
import unittest

import p3b_s5_ops_testlib as T

guard = T.ops.load_script("p3b_s5_eng_guard")


def git_repo():
    d = tempfile.mkdtemp(prefix="eng-guard-")
    subprocess.run(["git", "init", "-q", d], check=True)
    return os.path.realpath(d)


class EngGuard(unittest.TestCase):
    def test_refuses_inside_the_production_checkout(self):
        d = git_repo()
        sub = os.path.join(d, "docs")
        os.makedirs(sub)
        ok, why = guard.check(cwd=sub, production=d)
        self.assertFalse(ok)
        self.assertIn("production", why)

    def test_passes_in_another_repository(self):
        prod, other = git_repo(), git_repo()
        ok, _ = guard.check(cwd=other, production=prod)
        self.assertTrue(ok)

    def test_refuses_outside_any_git_repository(self):
        d = os.path.realpath(tempfile.mkdtemp(prefix="eng-guard-nogit-"))
        ok, why = guard.check(cwd=d, production=git_repo())
        self.assertFalse(ok)
        self.assertIn("top level", why)

    def test_symlinked_path_to_production_is_refused(self):
        prod = git_repo()
        link = os.path.join(tempfile.mkdtemp(prefix="eng-guard-link-"), "p")
        os.symlink(prod, link)
        ok, _ = guard.check(cwd=link, production=prod)
        self.assertFalse(ok)

    def test_cli_exit_code(self):
        prod = git_repo()
        r = subprocess.run(["python3", "-B", guard.__file__, "--production", prod], cwd=prod, capture_output=True, text=True)
        self.assertEqual(r.returncode, 1)
        other = git_repo()
        r = subprocess.run(["python3", "-B", guard.__file__, "--production", prod], cwd=other, capture_output=True, text=True)
        self.assertEqual(r.returncode, 0)

    def test_default_production_is_the_known_checkout(self):
        self.assertEqual(guard.PRODUCTION, "/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1")


if __name__ == "__main__":
    unittest.main()
