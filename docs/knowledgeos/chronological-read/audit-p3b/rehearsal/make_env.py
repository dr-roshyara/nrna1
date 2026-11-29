#!/usr/bin/env python3
"""R2b ISOLATED REHEARSAL ENVIRONMENT BUILDER (G-LOG-0110: package v4.1 §5 rehearsal — seam, three-part parity,
isolation; §3a constraints; P-22/P-23/P-24).

  python3 -B make_env.py <target-dir> --commit <branch-sha>

Builds a THROW-AWAY rehearsal environment for the SYNTHETIC batch OB9100 (R2a generator, rehearsal_batch.py) under
<target-dir>, and writes NOTHING outside it. Refused (exit 2, nothing written) when the target is inside the production
checkout, inside the repository that holds this tool (the engineering worktree), inside the directory that holds the
production checkout (PERSONAL_ROOT; R3 review M2), or already exists.

Layout (all inside <target-dir>):
  ENV.json                       the environment record: commits, layout, tool hashes, seam lines (paths/hashes only)
  repo/                          a NEW git repository (its own top level, so every S5 script resolves CR there)
    docs/knowledgeos/chronological-read/   = CR of the environment
      scripts/, prompts/         byte copies of the branch at --commit (`git archive`), commit 1 ("tools") of repo/;
                                 the scripts tree hash equals the branch's (precheck_v29 checks it)
      scripts/p3b_read_source_rehearsal.py   the HARNESS READER: scripts/p3b_read_source.py with the resolver
                                 acquisition line(s) replaced (SEAM_ORIGINAL -> SEAM_REPLACEMENT), nothing else
      _batch_manifest_p3b_r2.jsonl          synthetic manifest: header bound to the v2.9 addendum sha (ADDENDUM_SHA256),
                                 r7_reader_abs = the harness reader, r7_activation_commit = commit 1, r7_archive = archive/
      _batch_input_r2/s5/OB9100/<label>.json   synthetic slices (SLICE-VIEWs are written by the real `prepare`)
      _batch_input_r2/s5/OB9100.R7-PLAN.json   the frozen synthetic plan
      audit-p3b/20260928_BINARY-DECISIONS.json the synthetic binary decisions artifact
      P3B-STATE.json             synthetic state: OB9100 PREPARED at OB9100-R7 (revision 7, attempt 1), hash-chained
    rehearsal-harness/           the synthetic data the seam serves (never a corpus byte):
      RESOLVER.json              [identity rows (PRESERVED-AUDIT-COPY -> store/), sealed hold-out S-ids]
      store/<S####>.bin          synthetic source bytes
      FILES-META.json, HUBS.json, HOLDOUT-SETS.json   synthetic 02-FILES rows, hub list, hold-out sets (H, HF, allowed)
  archive/                       the environment's witness archive root (outside repo/, FD-4′)
  scratch/                       the environment's scratch root (emitted prompts, sessions, reports)

Commit 2 ("inputs") of repo/ holds the harness reader, rehearsal-harness/ and the inputs. Run outputs (ledger) stay
untracked. Prints the layout as JSON (paths and hashes only; synthetic ids only).
"""
import argparse
import hashlib
import io
import json
import os
import subprocess
import sys
import tarfile

HERE = os.path.dirname(os.path.abspath(__file__))
CR = os.path.dirname(os.path.dirname(HERE))
SCRIPTS = os.path.join(CR, "scripts")
CR_REL = "docs/knowledgeos/chronological-read"
sys.path.insert(0, HERE)
sys.path.insert(0, SCRIPTS)
import p3b_s5_eng_guard as guard                   # noqa: E402  (PRODUCTION path, isolation check)

BATCH = "OB9100"
HARNESS_DIR = "rehearsal-harness"                   # repo-relative
HARNESS_READER = "scripts/p3b_read_source_rehearsal.py"  # CR-relative
BRANCH_READER = "scripts/p3b_read_source.py"
# The declared seam: the ONLY lines in which the harness reader differs from the branch reader (package v4.1 §5 (i)).
SEAM_ORIGINAL = "    resolver = dio.discovery_resolver()"
SEAM_REPLACEMENT = ("    resolver = dio.SealedContentResolver(*json.load(open(os.path.join(dio.s3.REPO_ROOT, "
                    "\"rehearsal-harness\", \"RESOLVER.json\"), encoding=\"utf-8\")))  "
                    "# R2b REHEARSAL SEAM (G-LOG-0110): synthetic store")
SEAM_COUNT = 2                                      # main() (unpaged) and main_paged()
GIT_ID = ["-c", "user.name=rehearsal-harness", "-c", "user.email=rehearsal@invalid", "-c", "commit.gpgsign=false"]
WT_TOP = guard.toplevel(HERE)                       # the repository that holds this tool (the engineering worktree)
# R3 review M2: the directory that holds the production checkout (and the worktree); the environment lives outside it
PERSONAL_ROOT = os.path.dirname(guard.PRODUCTION)


class Refused(Exception):
    pass


def _env():
    return {k: v for k, v in os.environ.items() if not k.startswith("GIT_") and k != "PYTHONPATH"}


def _git(cwd, *args, data=None):
    r = subprocess.run(["git", *args], cwd=cwd, input=data, capture_output=True, env=_env())
    if r.returncode:
        raise Refused(f"git {args[0]} failed (exit {r.returncode})")
    return r.stdout


def _inside(path, base):
    path, base = os.path.realpath(path), os.path.realpath(base)
    return path == base or path.startswith(base + os.sep)


def _real_target(target):
    """realpath of the target, resolving the deepest existing ancestor (the target itself must not exist)."""
    head, tail = os.path.abspath(target), []
    while not os.path.lexists(head):
        head, t = os.path.split(head)
        tail.append(t)
    return os.path.join(os.path.realpath(head), *reversed(tail))


def refusal(target):
    """None, or why the target is refused (production checkout, the engineering worktree, existing path)."""
    if not target:
        return "no target directory"
    if os.path.lexists(target):
        return "the target already exists (an environment is built once, into a new directory)"
    rt = _real_target(target)
    if _inside(rt, guard.PRODUCTION):
        return "the target is inside the production checkout"
    if WT_TOP and _inside(rt, WT_TOP):
        return "the target is inside the engineering worktree that holds this tool"
    if _inside(rt, PERSONAL_ROOT):
        return "the target is inside the directory that holds the production checkout (place it outside, R3 M2)"
    return None


def seam(branch_text):
    """(harness_text, seam_line_numbers [1-based]): exactly SEAM_COUNT whole-line replacements, else Refused."""
    lines = branch_text.split("\n")
    at = [i for i, l in enumerate(lines) if l == SEAM_ORIGINAL]
    if len(at) != SEAM_COUNT:
        raise Refused(f"the branch reader has {len(at)} resolver acquisition line(s), not {SEAM_COUNT}")
    for i in at:
        lines[i] = SEAM_REPLACEMENT
    return "\n".join(lines), [i + 1 for i in at]


def _sha(b):
    return hashlib.sha256(b).hexdigest()


def _put(path, data):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "wb") as f:
        f.write(data if isinstance(data, bytes) else data.encode("utf-8"))


def _canon(x):
    return json.dumps(x, sort_keys=True, ensure_ascii=False, indent=1) + "\n"


def synthetic_state(manifest_path, manifest_rel):
    """P3B-STATE.json for the rehearsal: OB9100 PREPARED at OB9100-R7 (revision 7), one hash-chained history entry
    (the same entry hash as p3b_s5_state._entry_hash: canonical JSON sha256 without entry_sha256)."""
    import p3b_s5_ops_lib as ops
    c = ops.load_common()
    run = f"{BATCH}-R7"
    e = {"seq": 0, "utc": "2026-10-04T09:00:00Z", "batch_id": BATCH, "run_id": run, "run_kind": "PRIMARY", "from": None,
         "to": "PREPARED", "reason": "R2b synthetic rehearsal state (G-LOG-0110)", "actor": "make_env.py",
         "prev_sha256": None}
    e["entry_sha256"] = ops.canon_hash(e)
    with open(manifest_path, "rb") as f:
        msha = _sha(f.read())
    return {"schema": "P3B-STATE/S5 v1", "seal_id": c.SEAL_ID, "plan_sha256": c.PLAN_SHA256,
            "manifest": os.path.basename(manifest_rel), "manifest_sha256": msha, "batch_order": [BATCH],
            "batches": {BATCH: {"state": "PREPARED", "run_id": run, "ordinal": 1, "revision": 7,
                                "runs": [{"run_id": run, "state": "PREPARED", "revision": 7}]}},
            "comparison_runs": {}, "history": [e], "history_head_sha256": e["entry_sha256"],
            "rehearsal": "R2b synthetic (G-LOG-0110)"}


def harness_data(st):
    """{repo-relative path: bytes} of rehearsal-harness/: the synthetic store, the resolver rows, 02-FILES rows, hubs,
    hold-out sets. Store rows are PRESERVED-AUDIT-COPY blobs (the production ContentResolver path: read + sha256 check)."""
    H, HF, allowed = st["holdout_sets"]
    out, rows = {}, []
    for s, b in sorted(st["contents"].items()):
        rel = f"{HARNESS_DIR}/store/{s}.bin"
        out[rel] = b
        rows.append({"source_id": s, "content_identity": "RESOLVED", "blob_spec_type": "PRESERVED-AUDIT-COPY",
                     "blob_spec": rel, "content_sha256": _sha(b)})
    out[f"{HARNESS_DIR}/RESOLVER.json"] = json.dumps([rows, sorted(HF)], sort_keys=True).encode("utf-8")
    out[f"{HARNESS_DIR}/FILES-META.json"] = _canon(st["files_meta"]).encode("utf-8")
    out[f"{HARNESS_DIR}/HUBS.json"] = _canon(st["hubs"]).encode("utf-8")
    out[f"{HARNESS_DIR}/HOLDOUT-SETS.json"] = _canon({"H": sorted(H), "HF": sorted(HF),
                                                       "allowed": {s: sorted(v) for s, v in allowed.items()}}).encode("utf-8")
    return out


def build(target, commit):
    why = refusal(target)
    if why:
        raise Refused(why)
    ok, gwhy = guard.check()                           # never from the production checkout (G1 §3a(1))
    if not ok:
        raise Refused(gwhy)
    if not WT_TOP:
        raise Refused("the repository holding this tool cannot be determined")
    try:
        full = _git(WT_TOP, "rev-parse", "--verify", f"{commit}^{{commit}}").decode().strip()
    except Refused:
        raise Refused("--commit is not a commit of the engineering worktree")
    import rehearsal_batch as RB                       # the R2a generator (pure data; this worktree)
    st = RB.build_state()

    target = _real_target(target)
    repo, arch, scratch = (os.path.join(target, d) for d in ("repo", "archive", "scratch"))
    ecr = os.path.join(repo, CR_REL)
    os.makedirs(repo)
    os.makedirs(arch)
    os.makedirs(scratch)
    # commit 1 ("tools"): the branch's scripts/ and prompts/ at --commit, byte copies
    tar = _git(WT_TOP, "archive", "--format=tar", full, "--", f"{CR_REL}/scripts", f"{CR_REL}/prompts")
    with tarfile.open(fileobj=io.BytesIO(tar)) as tf:
        for m in tf.getmembers():
            if not (m.isfile() or m.isdir()) or os.path.isabs(m.name) or ".." in m.name.split("/"):
                raise Refused("unexpected member in the branch archive")
        tf.extractall(repo, filter="data") if hasattr(tarfile, "data_filter") else tf.extractall(repo)
    _git(repo, "init", "-q")
    _git(repo, "add", "-A")
    _git(repo, *GIT_ID, "commit", "-q", "-m", f"R2b rehearsal tools: scripts/ and prompts/ at {full}")
    activation = _git(repo, "rev-parse", "HEAD").decode().strip()
    tree = {d: _git(WT_TOP, "rev-parse", f"{full}:{CR_REL}/{d}").decode().strip() for d in ("scripts", "prompts")}
    env_tree = {d: _git(repo, "rev-parse", f"{activation}:{CR_REL}/{d}").decode().strip() for d in ("scripts", "prompts")}
    if tree != env_tree:
        raise Refused("the environment's tool trees differ from the branch's")
    # the harness reader (the declared seam)
    with open(os.path.join(ecr, BRANCH_READER), encoding="utf-8") as f:
        branch_reader = f.read()
    htext, seam_lines = seam(branch_reader)
    reader_abs = os.path.join(ecr, HARNESS_READER)
    _put(reader_abs, htext)
    # the synthetic inputs (contract texts must equal the branch copies byte for byte)
    before = {}
    for rel in (RB.U.REV3_CONTRACT_PATH, RB.U.ADDENDUM_PATH):
        with open(os.path.join(ecr, rel), "rb") as f:
            before[rel] = f.read()
    written = RB.materialize_inputs(ecr, st, reader_abs=reader_abs, commit=activation,
                                    header_extra={"r7_archive": arch,
                                                  "rehearsal": "R2b isolated environment (G-LOG-0110 §5)"})
    for rel, b in before.items():
        with open(os.path.join(ecr, rel), "rb") as f:
            if f.read() != b:
                raise Refused("the generator's contract copy differs from the branch's at --commit")
    views = [p for p in written if p.endswith(".view.txt")]
    for p in views:                                    # the real `prepare` writes the SLICE-VIEWs (EG-2)
        os.remove(os.path.join(ecr, p))
    for rel, b in harness_data(st).items():
        _put(os.path.join(repo, rel), b)
    state_rel = "P3B-STATE.json"
    _put(os.path.join(ecr, state_rel), _canon(synthetic_state(os.path.join(ecr, RB.PREP.MANIFEST), RB.PREP.MANIFEST)))
    _git(repo, "add", "-A")
    _git(repo, *GIT_ID, "commit", "-q", "-m", "R2b rehearsal inputs: synthetic batch OB9100, harness reader, harness data")
    inputs_commit = _git(repo, "rev-parse", "HEAD").decode().strip()
    tool_sha = {}
    for name in sorted(os.listdir(os.path.join(ecr, "scripts"))):
        p = os.path.join(ecr, "scripts", name)
        if name.endswith(".py") and os.path.isfile(p) and name != os.path.basename(HARNESS_READER):
            tool_sha[name] = _sha(_git(WT_TOP, "show", f"{full}:{CR_REL}/scripts/{name}"))
    env = {"rehearsal": "R2b isolated environment (G-LOG-0110: package v4.1 §5; §3a)", "batch": BATCH,
           "branch_commit": full, "activation_commit": activation, "inputs_commit": inputs_commit,
           "branch_trees": tree, "target": target, "repo": repo, "cr": ecr, "archive": arch, "scratch": scratch,
           "emit": os.path.join(scratch, "emit"), "session": os.path.join(scratch, "session"),
           "state": os.path.join(ecr, state_rel), "manifest": os.path.join(ecr, RB.PREP.MANIFEST),
           "harness_dir": os.path.join(repo, HARNESS_DIR), "harness_reader": reader_abs,
           "branch_reader": os.path.join(ecr, BRANCH_READER), "seam_lines": seam_lines,
           "seam_original": SEAM_ORIGINAL, "seam_replacement": SEAM_REPLACEMENT,
           "branch_reader_sha256": _sha(branch_reader.encode("utf-8")), "harness_reader_sha256": _sha(htext.encode("utf-8")),
           "tool_sha256": tool_sha, "inputs": sorted(set(written) - set(views)),
           "slice_views_removed_for_prepare": len(views), "store_files": len(st["contents"])}
    _put(os.path.join(target, "ENV.json"), _canon(env))
    return env


def main(argv=None):
    ap = argparse.ArgumentParser(description=__doc__.splitlines()[0])
    ap.add_argument("target")
    ap.add_argument("--commit", required=True)
    a = ap.parse_args(argv)
    try:
        env = build(a.target, a.commit)
    except Refused as e:
        print(f"REFUSED: {e}; nothing written", file=sys.stderr)
        return 2
    print(json.dumps({k: v for k, v in env.items() if k != "tool_sha256"}, indent=1, sort_keys=True))
    return 0


if __name__ == "__main__":
    sys.exit(main())
