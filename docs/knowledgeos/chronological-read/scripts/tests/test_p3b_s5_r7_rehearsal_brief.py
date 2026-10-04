#!/usr/bin/env python3
"""R3 (G-LOG-0110: package v4.1 §5, §6 G2): drift guard for the FROZEN rehearsal brief
audit-p3b/rehearsal/REHEARSAL-BRIEF.md.

The brief is approved at G2 by its sha256. These tests break when anything the brief binds drifts:
  - every sha in its BOUND-SHAS block equals the current file;
  - its bound environment commit exists, is an ancestor of HEAD, is the one its step-0 / step-1 commands name, and no
    tool path (scripts/, prompts/, audit-p3b/rehearsal/) differs from it except the brief, this test and run-*/ evidence;
  - its X-CODE-SET block equals the X row of the frozen mapping (EG6-SPEC-A-v2 §3), the v2.9 addendum §2.8b adds no X
    row and moves the W5 assembly-hash string to S, and the R2a mapping helper classes the verifier-string members X;
  - its ZERO-IDS block equals COVERAGE.md §3, the R2a ZERO_BY_CONSTRUCTION set and a subset of the 81 counter ids;
  - the batch shape (6 runs = 3 SINGLE + 2 UNIT + 1 SYNTHESIS, run ids) equals the R2a generator.
Synthetic ids only; reads no corpus byte.
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_rehearsal_brief
"""
import hashlib
import os
import re
import subprocess
import sys
import unittest

HERE = os.path.dirname(os.path.abspath(__file__))
SCRIPTS = os.path.dirname(HERE)
CR = os.path.dirname(SCRIPTS)
REH = os.path.join(CR, "audit-p3b", "rehearsal")
sys.path.insert(0, HERE)
sys.path.insert(0, SCRIPTS)
sys.path.insert(0, REH)
import p3b_s5_r7_counters as EVC                    # noqa: E402
import precheck_v29 as PC                           # noqa: E402
import rehearsal_batch as RB                        # noqa: E402
import test_p3b_s5_r7_rehearsal_batch as R2A        # noqa: E402

BRIEF_REL = "audit-p3b/rehearsal/REHEARSAL-BRIEF.md"
TEST_REL = "scripts/tests/test_p3b_s5_r7_rehearsal_brief.py"
BRIEF = os.path.join(CR, BRIEF_REL)
ADDENDUM = os.path.join(CR, "prompts", "20260926_2400_p3b-agent-contract-r7-addendum.md")
EG6 = os.path.join(CR, "audit-p3b", "eg6", "EG6-SPEC-A-v2.md")
COVERAGE = os.path.join(REH, "COVERAGE.md")
CLAUSE_AUDIT = os.path.join(CR, "audit-p3b", "canary-diag", "annex", "ANNEX-CLAUSE-AUDIT.md")
TOOL_PATHS = ("scripts", "prompts", "audit-p3b/rehearsal")
# X tokens that are not verifier failure strings at the bound commit (stated in the brief §5)
NOT_VERIFIER_STRINGS = {"R7-U: the SLICE-VIEW …", "ASSEMBLY-REFUSED"}
# one representative verifier string per remaining X token (the token is its prefix)
X_SAMPLES = {
    "R7-W W1-TRANSCRIPT-MISSING": "R7-W W1-TRANSCRIPT-MISSING OB9100-R7-L01: dispatch d has no subagent transcript",
    "W1-TRANSCRIPT-DUPLICATE": "R7-W W1-TRANSCRIPT-DUPLICATE OB9100-R7-L01: x",
    "W1-HARNESS-COUNT-MISSING": "R7-W W1-HARNESS-COUNT-MISSING OB9100-R7-L01: x",
    "W1-COUNT-MISMATCH": "R7-W W1-COUNT-MISMATCH OB9100-R7-L01: x",
    "W1-PARSE": "R7-W W1-PARSE OB9100-R7-L01: x",
    "W1-CHAIN": "R7-W W1-CHAIN OB9100-R7-L01: x",
    "W1-NOTIFICATION-ABSENT": "R7-W W1-NOTIFICATION-ABSENT OB9100-R7-L01: no completion notification (incomplete dispatch)",
    "R7-W W1 <run>: planned run was never dispatched": "R7-W W1 OB9100-R7-L01: planned run was never dispatched",
    "R7-W W2 dispatch …": "R7-W W2 dispatch OB9100-R7-L01: binding line missing",
    "R7-W W5 batch: …": "R7-W W5 batch: ASSEMBLED and FINAL-VALIDATED markers are required",
    "R7-U inputs …": "R7-U inputs OB9100-R7-L01: manifest_sha256 does not match the manifest",
    "R7-U slice view …": "R7-U slice view rh-alpha-single: missing",
}
W5_HASH_S = ("R7-W W5 batch: ledger-p3b-r2/OB9100-R7/x.jsonl ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED "
             "markers")


def _read(path):
    with open(path, encoding="utf-8") as f:
        return f.read()


def _sha(path):
    with open(path, "rb") as f:
        return hashlib.sha256(f.read()).hexdigest()


def _git(*a):
    env = {k: v for k, v in os.environ.items() if not k.startswith("GIT_")}
    r = subprocess.run(["git", *a], cwd=CR, capture_output=True, text=True, env=env)
    return r.returncode, r.stdout


def _block(text, name):
    m = re.search(rf"<!-- {name}:BEGIN -->\n(.*?)<!-- {name}:END -->", text, re.S)
    if m is None:
        raise AssertionError(f"block {name} missing")
    return m.group(1)


def _bullets(block):
    return [m.group(1) for m in re.finditer(r"^- `([^`]+)`\s*$", block, re.M)]


def brief():
    return _read(BRIEF)


def bound_shas():
    rows = re.findall(r"^\| `([^`]+)` \| `([0-9a-f]{64})` \|", _block(brief(), "BOUND-SHAS"), re.M)
    return dict(rows)


def bound_commit():
    m = re.search(r"commit \*\*`([0-9a-f]{40})`\*\*", brief())
    if m is None:
        raise AssertionError("bound commit missing")
    return m.group(1)


def eg6_x_tokens():
    sec = _read(EG6).split("**[D] Mechanical mapping**", 1)[1].split("**Residual non-mechanical cases**", 1)[0]
    rows = [l for l in sec.split("\n") if l.startswith("|") and l.rstrip().endswith("| **X** |")]
    if len(rows) != 1:
        raise AssertionError(f"EG6 §3: {len(rows)} X rows")
    return re.findall(r"`([^`]+)`", rows[0])


def addendum_28b_rows():
    sec = _read(ADDENDUM).split("### 2.8b Cause-mapping additions (v2.9)", 1)[1].split("\n## 3.", 1)[0]
    rows = [l for l in sec.split("\n") if l.startswith("| ") and not l.startswith("| Tag pattern") and "---" not in l[:6]]
    return [(r, r.split(" | ")[1].strip()) for r in rows]


class Status(unittest.TestCase):
    def test_frozen_status_line(self):
        self.assertIn("**FROZEN for G2 approval by sha; dispatch only after the human act.**", brief())


class BoundShas(unittest.TestCase):
    def test_every_bound_sha_equals_the_current_file(self):
        b = bound_shas()
        self.assertGreaterEqual(len(b), 20)
        for rel, sha in sorted(b.items()):
            with self.subTest(rel=rel):
                self.assertEqual(_sha(os.path.join(CR, rel)), sha, f"{rel} drifted: re-freeze the brief")

    def test_addendum_sha_is_the_v29_sha_of_the_tools(self):
        b = bound_shas()
        rel = "prompts/20260926_2400_p3b-agent-contract-r7-addendum.md"
        self.assertEqual(b[rel], PC.V29_ADDENDUM_SHA256)
        self.assertTrue(b[rel].startswith("7eba0385"))

    def test_precheck_frozen_tools_are_all_bound(self):
        b = bound_shas()
        for n in ("p3b_s5_r7_orchestrate.py", "p3b_s5_r7_witness.py", "p3b_s5_r7_verify.py", "p3b_s5_verify.py",
                  "p3b_read_source.py", "p3b_s5_r7_universe.py", "p3b_s5_state.py", "p3b_s5_common.py"):
            self.assertIn(f"scripts/{n}", b)
        for n in ("COVERAGE.md", "rehearsal_batch.py", "make_env.py", "precheck_v29.py", "run_assemble.py",
                  "run_verify.py", "dry_run.py", "R2B-HARNESS.md"):
            self.assertIn(f"audit-p3b/rehearsal/{n}", b)
        self.assertIn("scripts/p3b_s5_r7_counters.py", b)


class BoundCommit(unittest.TestCase):
    def test_commit_exists_is_ancestor_and_is_named_by_the_commands(self):
        c = bound_commit()
        self.assertEqual(_git("cat-file", "-t", c), (0, "commit\n"))
        self.assertEqual(_git("merge-base", "--is-ancestor", c, "HEAD")[0], 0)
        t = brief()
        self.assertEqual(set(re.findall(r"--commit ([0-9a-f]{40})", t)), {c})
        self.assertEqual(set(re.findall(r"e\['branch_commit'\]=='([0-9a-f]{40})'", t)), {c})

    def test_no_tool_path_differs_from_the_bound_commit(self):
        c = bound_commit()
        rc, out = _git("diff", "--name-only", "--relative", c, "--", *TOOL_PATHS)
        self.assertEqual(rc, 0)
        rc2, unt = _git("ls-files", "--others", "--exclude-standard", "--", *TOOL_PATHS)
        self.assertEqual(rc2, 0)
        allowed = {BRIEF_REL, TEST_REL}
        changed = {p for p in (out + unt).split("\n") if p.strip()}
        drift = sorted(p for p in changed if p not in allowed and not p.startswith("audit-p3b/rehearsal/run-")
                       and "__pycache__" not in p)
        self.assertEqual(drift, [], "a tool path differs from the bound commit: re-freeze the brief")


class XCodeSet(unittest.TestCase):
    def test_x_set_equals_the_frozen_mapping_x_row(self):
        listed = _bullets(_block(brief(), "X-CODE-SET"))
        self.assertEqual(len(listed), len(set(listed)))
        self.assertEqual(listed, eg6_x_tokens())

    def test_addendum_28b_adds_no_x_row_and_moves_the_w5_hash_string_to_s(self):
        rows = addendum_28b_rows()
        self.assertGreater(len(rows), 15)
        self.assertEqual([r for r, cls in rows if cls.startswith("**X**")], [])
        s = [cls for r, cls in rows if "the hash printed at the ASSEMBLED and FINAL-VALIDATED markers" in r]
        self.assertEqual(len(s), 1)
        self.assertTrue(s[0].startswith("**S**"))

    def test_r2a_mapping_classes_every_verifier_x_token_x(self):
        listed = set(_bullets(_block(brief(), "X-CODE-SET")))
        self.assertTrue(NOT_VERIFIER_STRINGS <= listed)
        self.assertEqual(set(X_SAMPLES), listed - NOT_VERIFIER_STRINGS)
        for tok, s in sorted(X_SAMPLES.items()):
            with self.subTest(tok=tok):
                self.assertEqual(R2A.cause_class(s), "X")
        self.assertEqual(R2A.cause_class(W5_HASH_S), "S")

    def test_brief_names_the_precedence_and_fail_closed_rule(self):
        t = brief()
        self.assertIn("**S > D > H > X > A1 > A2**", t)
        self.assertIn("is **D** (fail closed)", t)
        self.assertIn("G4 may still fail on A", t)


class ZeroIds(unittest.TestCase):
    def test_zero_ids_equal_coverage_r2a_and_counters(self):
        listed = _bullets(_block(brief(), "ZERO-IDS"))
        self.assertEqual(len(listed), 4)
        sec = _read(COVERAGE).split("## 3.", 1)[1].split("\n## 4.", 1)[0]
        cov = re.findall(r"^\| `([^`]+)` \|", sec, re.M)
        self.assertEqual(sorted(listed), sorted(cov))
        self.assertEqual(set(listed), set(R2A.ZERO_BY_CONSTRUCTION))
        self.assertTrue(set(listed) <= set(EVC.CHECKS))
        self.assertEqual(len(EVC.CHECKS), 81)
        self.assertIn("(81 counter ids)", brief())


class BatchShape(unittest.TestCase):
    def test_run_count_and_ids_equal_the_generator(self):
        plan = RB.build_state()["plan"]
        runs = {r: d["role"] for L in plan["labels"].values() for r, d in (L.get("runs") or {}).items()}
        roles = sorted(runs.values())
        self.assertEqual(roles, ["SINGLE"] * 3 + ["SYNTHESIS"] + ["UNIT"] * 2)
        t = brief()
        self.assertIn("**6 agent runs = 3 SINGLE + 2 UNIT + 1 SYNTHESIS**", t)
        for r, role in runs.items():
            self.assertIn(f"`{r}` ({role})", t)
        for lab, L in plan["labels"].items():
            self.assertIn(f"| `{lab}` | {L['path']}", t)

    def test_pending_clause_count(self):
        self.assertIn("PENDING 48;", _read(CLAUSE_AUDIT))
        self.assertIn("**The 48 PENDING annex clauses**", brief())


if __name__ == "__main__":
    unittest.main()
