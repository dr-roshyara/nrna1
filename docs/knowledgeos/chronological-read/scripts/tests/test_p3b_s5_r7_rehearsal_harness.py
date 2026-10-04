#!/usr/bin/env python3
"""R2b (G-LOG-0110: package v4.1 §5 rehearsal — seam, three-part parity, isolation; §3a; P-22/P-23/P-24): the rehearsal
HARNESS in audit-p3b/rehearsal/ — make_env.py (isolated environment), the resolver seam (harness reader), run_assemble.py
/ run_verify.py (the REAL orchestrator / verifier CLI of the environment), precheck_v29.py (P-22), dry_run.py (the end to
end dry run with the R2a ideal outputs, no agents).

Every environment is built by the real CLI into a fresh temp directory (never inside this worktree or the production
checkout); every tool runs as its own process. Synthetic batch OB9100 only (rh- labels, S90xx ids).
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_rehearsal_harness
"""
import json
import os
import shutil
import subprocess
import sys
import tempfile
import unittest

HERE = os.path.dirname(os.path.abspath(__file__))
SCRIPTS = os.path.dirname(HERE)
CR = os.path.dirname(SCRIPTS)
REH = os.path.join(CR, "audit-p3b", "rehearsal")
sys.path.insert(0, HERE)
sys.path.insert(0, SCRIPTS)
sys.path.insert(0, REH)
import make_env as ME                               # noqa: E402
import precheck_v29 as PC                           # noqa: E402
import rehearsal_batch as RB                        # noqa: E402
import r7_execution_fixture as xf                   # noqa: E402
import p3b_s5_r7_universe as U                      # noqa: E402

PY = sys.executable
WT = ME.WT_TOP
ENVS = []


def _env():
    return {k: v for k, v in os.environ.items() if not k.startswith("GIT_") and k != "PYTHONPATH"}


def run(argv, cwd=CR):
    return subprocess.run(argv, cwd=cwd, capture_output=True, text=True, env=_env(), timeout=1200)


def head():
    return subprocess.run(["git", "rev-parse", "HEAD"], cwd=WT, capture_output=True, text=True).stdout.strip()


def wt_status():
    return subprocess.run(["git", "status", "--porcelain", "--untracked-files=all"], cwd=WT, capture_output=True,
                          text=True).stdout


def new_env(tag):
    base = tempfile.mkdtemp(prefix=f"r2b-{tag}-")
    ENVS.append(base)
    target = os.path.join(base, "env")
    p = run([PY, "-B", os.path.join(REH, "make_env.py"), target, "--commit", head()])
    if p.returncode:
        raise AssertionError(f"make_env failed: {p.stderr[-400:]}")
    with open(os.path.join(target, "ENV.json"), encoding="utf-8") as f:
        return json.load(f)


def tearDownModule():
    for b in ENVS:
        shutil.rmtree(b, ignore_errors=True)


SHARED = {}


def shared():
    """One read-only environment for the layout / seam / precheck tests."""
    if "env" not in SHARED:
        SHARED["env"] = new_env("shared")
    return SHARED["env"]


# ====================================================================================================== item 1
class MakeEnv(unittest.TestCase):
    def test_layout_inside_the_target(self):
        e = shared()
        t = e["target"]
        self.assertEqual(sorted(os.listdir(t)), ["ENV.json", "archive", "repo", "scratch"])
        for k in ("repo", "cr", "archive", "scratch", "harness_reader", "harness_dir", "state", "manifest", "emit", "session"):
            self.assertTrue(os.path.realpath(e[k]).startswith(os.path.realpath(t) + os.sep), k)
        self.assertEqual(os.path.realpath(subprocess.run(["git", "rev-parse", "--show-toplevel"], cwd=e["repo"],
                                                         capture_output=True, text=True).stdout.strip()),
                         os.path.realpath(e["repo"]))
        self.assertEqual(e["branch_commit"], head())
        for rel in ("_batch_manifest_p3b_r2.jsonl", "_batch_input_r2/s5/OB9100.R7-PLAN.json", U.BINARY_DECISIONS_PATH,
                    U.ADDENDUM_PATH, U.REV3_CONTRACT_PATH, "P3B-STATE.json", "scripts/p3b_read_source_rehearsal.py"):
            self.assertTrue(os.path.isfile(os.path.join(e["cr"], rel)), rel)
        for lab in RB.LABELS:
            self.assertTrue(os.path.isfile(os.path.join(e["cr"], f"_batch_input_r2/s5/OB9100/{lab}.json")))
            self.assertFalse(os.path.exists(os.path.join(e["cr"], f"_batch_input_r2/s5/OB9100/{lab}.view.txt")))
        self.assertEqual(sorted(os.listdir(e["harness_dir"])),
                         ["FILES-META.json", "HOLDOUT-SETS.json", "HUBS.json", "RESOLVER.json", "store"])
        self.assertEqual(len(os.listdir(os.path.join(e["harness_dir"], "store"))), len(RB.contents()))
        self.assertEqual(os.listdir(e["archive"]), [])

    def test_manifest_header_and_state(self):
        e = shared()
        with open(e["manifest"], encoding="utf-8") as f:
            hdr = json.loads(f.readline())["header"]
        self.assertEqual(hdr["contract"], {"revision": 7, "sha256": PC.V29_ADDENDUM_SHA256, "path": U.ADDENDUM_PATH})
        self.assertEqual(hdr["r7_reader_abs"], e["harness_reader"])
        self.assertEqual(hdr["r7_activation_commit"], e["activation_commit"])
        self.assertEqual(hdr["r7_archive"], e["archive"])
        with open(e["state"], encoding="utf-8") as f:
            st = json.load(f)
        self.assertEqual(st["batches"]["OB9100"]["state"], "PREPARED")
        self.assertEqual(st["batches"]["OB9100"]["run_id"], "OB9100-R7")
        self.assertEqual(st["manifest_sha256"], PC._sha(e["manifest"]))

    def test_synthetic_data_only(self):
        e = shared()
        with open(os.path.join(e["harness_dir"], "HOLDOUT-SETS.json"), encoding="utf-8") as f:
            hs = json.load(f)
        self.assertEqual(hs, {"H": sorted(RB.HOLDOUT_H), "HF": sorted(RB.HOLDOUT_HF), "allowed": {"S9098": [RB.L1]}})
        with open(os.path.join(e["harness_dir"], "FILES-META.json"), encoding="utf-8") as f:
            self.assertEqual(json.load(f), RB.files_meta())
        rows, sealed = json.load(open(os.path.join(e["harness_dir"], "RESOLVER.json"), encoding="utf-8"))
        self.assertTrue(all(9000 <= int(r["source_id"][1:]) <= 9099 for r in rows))
        self.assertEqual(sealed, sorted(RB.HOLDOUT_HF))

    def test_refusals_write_nothing(self):
        before = wt_status()
        inside_wt = os.path.join(CR, "audit-p3b", "rehearsal", "r2b-must-not-exist")
        p = run([PY, "-B", os.path.join(REH, "make_env.py"), inside_wt, "--commit", head()])
        self.assertEqual(p.returncode, 2)
        self.assertIn("inside the engineering worktree", p.stderr)
        self.assertFalse(os.path.exists(inside_wt))
        existing = tempfile.mkdtemp(prefix="r2b-existing-")
        ENVS.append(existing)
        p = run([PY, "-B", os.path.join(REH, "make_env.py"), existing, "--commit", head()])
        self.assertEqual(p.returncode, 2)
        self.assertIn("already exists", p.stderr)
        self.assertEqual(os.listdir(existing), [])
        p = run([PY, "-B", os.path.join(REH, "make_env.py"), os.path.join(existing, "x"), "--commit", "0" * 40])
        self.assertEqual(p.returncode, 2)
        self.assertFalse(os.path.exists(os.path.join(existing, "x")))
        self.assertEqual(wt_status(), before)

    def test_refuses_a_target_inside_the_production_checkout(self):
        """Pure path logic, exercised against a stand-in production directory (the real checkout is never touched)."""
        fake = tempfile.mkdtemp(prefix="r2b-fakeprod-")
        ENVS.append(fake)
        saved = ME.guard.PRODUCTION
        ME.guard.PRODUCTION = fake
        try:
            self.assertIn("production checkout", ME.refusal(os.path.join(fake, "a", "b")))
            with self.assertRaises(ME.Refused):
                ME.build(os.path.join(fake, "a"), head())
        finally:
            ME.guard.PRODUCTION = saved
        self.assertEqual(os.listdir(fake), [])
        self.assertIsNone(ME.refusal(os.path.join(fake + "-sibling-not-created", "env")))

    def test_refuses_a_target_inside_the_directory_that_holds_the_production_checkout(self):
        """R3 review M2: the environment lives outside the parent of the production checkout (and of the worktree).
        Pure path logic against a stand-in parent directory; the real directories are never touched."""
        self.assertEqual(ME.PERSONAL_ROOT, os.path.dirname(ME.guard.PRODUCTION))
        fake = tempfile.mkdtemp(prefix="r3-fakepersonal-")
        ENVS.append(fake)
        saved = ME.PERSONAL_ROOT
        ME.PERSONAL_ROOT = fake
        try:
            self.assertIn("directory that holds the production checkout",
                          ME.refusal(os.path.join(fake, "s5-rehearsal", "env")))
            with self.assertRaises(ME.Refused):
                ME.build(os.path.join(fake, "env"), head())
            self.assertIsNone(ME.refusal(os.path.join(fake + "-outside-not-created", "env")))
        finally:
            ME.PERSONAL_ROOT = saved
        self.assertEqual(os.listdir(fake), [])


# ====================================================================================================== item 2: seam parity
class SeamParity(unittest.TestCase):
    def test_i_harness_reader_differs_exactly_at_the_declared_resolver_lines(self):
        e = shared()
        with open(e["branch_reader"], "rb") as f:
            br = f.read()
        git_bytes = subprocess.run(["git", "show", f"{e['branch_commit']}:{ME.CR_REL}/{ME.BRANCH_READER}"], cwd=WT,
                                   capture_output=True).stdout
        self.assertEqual(br, git_bytes)                        # the environment's branch reader = the branch file
        with open(e["harness_reader"], "rb") as f:
            hr = f.read()
        a, b = br.decode("utf-8").split("\n"), hr.decode("utf-8").split("\n")
        self.assertEqual(len(a), len(b))
        diff = [i + 1 for i, (x, y) in enumerate(zip(a, b)) if x != y]
        declared = [i + 1 for i, x in enumerate(a) if x == ME.SEAM_ORIGINAL]
        self.assertEqual(len(declared), ME.SEAM_COUNT)
        self.assertEqual(diff, declared)
        self.assertEqual(diff, e["seam_lines"])
        self.assertTrue(all(b[i - 1] == ME.SEAM_REPLACEMENT for i in diff))
        self.assertTrue(all("discovery_resolver" in a[i - 1] for i in diff))
        self.assertEqual(PC.seam_diff(e["branch_reader"], e["harness_reader"]), e["seam_lines"])

    def test_seam_refuses_a_reader_without_exactly_the_declared_lines(self):
        with self.assertRaises(ME.Refused):
            ME.seam("x = 1\n")
        with self.assertRaises(ME.Refused):
            ME.seam("\n".join([ME.SEAM_ORIGINAL] * 3))

    def test_ii_both_resolver_paths_give_identical_reader_output_and_trailer(self):
        e = new_env("parity")
        st = RB.build_state()
        owners = U.run_owner(st["plan"])
        cases = [[r, owners[r][0], step, k, s] for r, reads in sorted(st["reads"].items()) for s, k, step in reads]
        refusals = [["OB9100-R7-L01", RB.L1, 1, 1, "S9007"],        # decided binary: BINARY-CONTENT refusal
                    ["OB9100-R7-L01", RB.L1, 1, 1, "S9099"],        # hold-out id, not a planned file: PLAN refusal
                    ["OB9100-R7-L01", RB.L1, 1, 9, "S9001"]]        # past the last page: usage (exit 2)
        cf = os.path.join(e["scratch"], "cases.json")
        with open(cf, "w", encoding="utf-8") as f:
            json.dump(cases + refusals, f)
        p = run([PY, "-B", os.path.join(REH, "parity_probe.py"), e["target"], cf])
        self.assertEqual(p.returncode, 0, p.stderr[-400:])
        res = json.loads(p.stdout)
        self.assertEqual(len(res), len(cases) + len(refusals))
        for r in res:
            self.assertEqual(r["A"], r["B"], r["case"])            # production class vs harness seam
            self.assertEqual(r["A"], r["C"], r["case"])            # vs the R2a world() resolver shape
        for r in res[:len(cases)]:
            run_, lab, step, k, s = r["case"]
            want, rec = xf.reader_out(run_, "OB9100", lab, s, st["contents"][s], k, inv="<inv>")
            self.assertEqual(r["A"]["rc"], 0)
            self.assertEqual(r["A"]["stdout"], want, r["case"])   # header + page bytes + ack trailer, as the witness reads
            self.assertEqual(r["A"]["log"][0]["page"], dict(rec, mode="bytes-r5"))
        self.assertEqual([r["A"]["rc"] for r in res[len(cases):]], [1, 1, 2])
        self.assertIn("BINARY-CONTENT", res[len(cases)]["A"]["stderr"])
        self.assertEqual(len(cases), 39)

    def test_iii_not_validated_statement_is_written(self):
        with open(os.path.join(REH, "R2B-HARNESS.md"), encoding="utf-8") as f:
            text = f.read()
        self.assertIn("## 5. What is NOT validated", text)
        for item in ("prompt's reader path", "canonical-reader classification", "agent"):
            self.assertIn(item, text)


# ====================================================================================================== item 3: precheck
class PrecheckV29(unittest.TestCase):
    def pre(self, e, model="claude-opus-5-5"):
        p = run([PY, "-B", os.path.join(REH, "precheck_v29.py"), e["target"], "--model-id", model])
        self.assertIn(p.returncode, (0, 1), p.stderr[-400:])
        return p.returncode, json.loads(p.stdout)

    def test_fresh_environment_passes(self):
        rc, r = self.pre(shared())
        self.assertEqual((rc, r["result"], r["failed"]), (0, "PASS", []))
        self.assertTrue(r["checks"]["state.may_start_attempt"])
        self.assertEqual(r["seam_diff_lines"], shared()["seam_lines"])
        self.assertGreater(r["tools_checked"], 50)

    def test_bad_model_id_fails(self):
        rc, r = self.pre(shared(), "claude-sonnet-5")
        self.assertEqual((rc, r["failed"]), (1, ["model_id"]))

    def test_a_changed_tool_fails(self):
        e = new_env("tamper")
        p = os.path.join(e["cr"], "scripts", "p3b_s5_r7_witness.py")
        with open(p, "a", encoding="utf-8") as f:
            f.write("# changed\n")
        rc, r = self.pre(e)
        self.assertEqual(rc, 1)
        self.assertEqual(r["failed"], ["tools.sha256_equal_branch", "tools.worktree_unmodified"])
        self.assertEqual(r["tools_differing"], ["p3b_s5_r7_witness.py"])

    def test_a_changed_harness_reader_fails_the_seam(self):
        e = new_env("seam")
        with open(e["harness_reader"], "a", encoding="utf-8") as f:
            f.write("# changed\n")
        rc, r = self.pre(e)
        self.assertIn("seam.diff_exactly_at_declared_lines", r["failed"])

    def test_runners_refuse_paths_outside_the_environment(self):
        e = shared()
        p = run([PY, "-B", os.path.join(REH, "run_verify.py"), e["target"], "OB9100", "--out",
                 os.path.join(tempfile.gettempdir(), "r2b-outside.json")])
        self.assertEqual(p.returncode, 2)
        self.assertIn("inside the environment", p.stderr)
        p = run([PY, "-B", os.path.join(REH, "run_assemble.py"), e["target"], "archive", "OB9100", "--session",
                 os.path.join(CR, "x.jsonl")])
        self.assertEqual(p.returncode, 2)


# ====================================================================================================== item 5: end to end
class EndToEnd(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.before = wt_status()
        cls.env = new_env("e2e")
        p = run([PY, "-B", os.path.join(REH, "dry_run.py"), cls.env["target"]])
        cls.rc, cls.err = p.returncode, p.stderr
        cls.s = json.loads(p.stdout) if p.stdout.strip() else None

    def test_batch_pass_through_the_real_tools(self):
        self.assertEqual(self.rc, 0, self.err[-600:])
        s = self.s
        self.assertEqual(s["result"], "BATCH-PASS")
        self.assertEqual(s["failures"], [])
        self.assertEqual(s["predicates"], {"U": "T", "W": "T", "E": "T", "R": "T"})
        self.assertEqual(s["precheck"], {"result": "PASS", "failed": []})
        self.assertEqual([x["step"] for x in s["steps"]],
                         ["precheck_v29", "prepare", "archive", f"freeze-units {RB.L2}", "assemble", "assemble --check",
                          "archive", "freeze-final", "provenance", "verify"])
        self.assertEqual(s["counts"], {"agents": 6, "input_reads": 14, "reader_calls": 39, "reader_refused": 0,
                                       "writes": 17})
        self.assertTrue(s["report"].startswith(self.env["scratch"] + os.sep))

    def test_counters_equal_the_r2a_ideal(self):
        import test_p3b_s5_r7_rehearsal_batch as T
        self.assertEqual(self.s["evaluated"], T.ideal()["evaluated"])

    def test_witness_classifies_the_harness_reader_calls_as_canonical_reads(self):
        led = os.path.join(self.env["cr"], U.LEDGER)
        with open(os.path.join(led, "OB9100-R7", "WITNESS.jsonl"), encoding="utf-8") as f:
            recs = [json.loads(l) for l in f if l.strip()]
        reads = [r for r in recs if r.get("kind") == "read"]
        self.assertEqual(len(reads), 39)
        self.assertTrue(all(r.get("verified") is True for r in reads))
        self.assertFalse([r for r in recs if r.get("kind") in ("noncanonical", "unauthorized", "malformed", "refused")])
        logged = set()
        for d in os.listdir(led):
            p = os.path.join(led, d, "READ-LOG.jsonl")
            if d.startswith("OB9100-R7-") and os.path.isfile(p):
                with open(p, encoding="utf-8") as f:
                    for l in f:
                        r = json.loads(l)
                        self.assertFalse(r["refused"])
                        logged.add(r["invocation_id"])
        self.assertEqual({r["invocation_id"] for r in reads}, logged)    # each witnessed read = a harness-reader call

    def test_prompts_carry_the_harness_reader_path(self):
        d = os.path.join(self.env["emit"], "OB9100")
        reading = [n for n in os.listdir(d) if not n.endswith("S.prompt.txt")]
        self.assertEqual(len(os.listdir(d)), 6)
        for n in reading:
            with open(os.path.join(d, n), encoding="utf-8") as f:
                self.assertIn(f"python3 -B {self.env['harness_reader']} --run ", f.read())

    def test_nothing_written_outside_the_environment(self):
        self.assertEqual(wt_status(), self.before)
        self.assertEqual(sorted(os.listdir(self.env["target"])), ["ENV.json", "archive", "repo", "scratch"])
        self.assertTrue(os.path.isfile(os.path.join(self.env["archive"], "OB9100", "main.jsonl")))


if __name__ == "__main__":
    unittest.main()
