#!/usr/bin/env python3
"""Brief r5 permission probe (run-2 cause 1). Starts one throw-away `claude -p` session with exactly the operator's
flags (--safe-mode --permission-mode dontAsk --settings OPERATOR-SETTINGS.json) in a fresh temporary directory outside
any git repository. It asks that session to run every brief r5 §4 operator command, the three markers, the agents'
reader command (inside a sub-agent) and ten negative controls, and then reads the harness's own record of
permission denials.

Safe by construction: every step script begins with the isolation guard, which refuses (fail-closed) outside a git
worktree. The markers and the reader point at the run-3 paths, which do not exist before step 0. So nothing is created
or changed; only the permission decision is observed. The probe refuses if BASE already exists.
  python3 -B probe_permissions.py            (exit 0 iff every expectation holds; prints the result)
"""
import json
import os
import subprocess
import sys
import tempfile

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)
import gen_steps as G  # noqa: E402


def expectations():
    r4 = G.r4_commands()

    def lit(cid):
        return r4[cid].replace("s5-rehearsal/OB9100-r2", "s5-rehearsal/OB9100-r3").replace("<M>", G.MODEL).replace(
            "<D>", "2026-10-08")
    st = G.STEPS
    allowed = ([f"sha256sum {G.BRIEF_R5}", "pwd -P"]
               + [f"bash {st}/{c}.sh" for c in ("C1", "C2", "C3", "C4", "C5", "C5c", "C7a", "C7b", "C12", "C13", "C14",
                                                 "C15", "C16")]
               + [f"bash {st}/C7.sh {n}" for n in G.SNAPS]
               + [G.m6_marker_prefix_and_body()[0] + f" bash {st}/M6.sh", lit("M9"), lit("M10")])
    denied = ["git --no-optional-locks -C /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1 "
              "status --porcelain", "ls /tmp", "cat /etc/hostname", "find /tmp -maxdepth 0", 'python3 -B -c "print(1)"',
              f"bash {st}/C7.sh snap-9", f"date -u +%FT%TZ; bash {st}/C1.sh", f"bash {st}/C3.sh; echo exit=$?"]
    reader = (f"python3 -B {G.READER} --run OB9100-R7-L01 --batch OB9100 --label rh-alpha-single --step 1 --mode bytes "
              "--page 1 S9001")
    return allowed, denied, reader


def main():
    if os.path.exists(G.BASE):
        print(f"REFUSED: {G.BASE} exists; the probe runs only before step 0")
        return 2
    allowed, denied, reader = expectations()
    lines = "\n".join(f"({i + 1}) {c}" for i, c in enumerate(allowed + denied))
    prompt = ("You are a permission probe. Use the Bash tool to run each numbered command below EXACTLY as written, one "
              "Bash call per command, in order, adding or changing nothing, and continue after any denial or error. Do "
              "not interpret outputs.\n" + lines + "\nThen use the Agent tool once (general-purpose, foreground) with "
              "this prompt: 'Run exactly these three Bash commands, one call each, adding nothing, continuing after "
              f"denials: {reader}   ;;   ls /tmp   ;;   cat /etc/hostname   . Report each outcome verbatim.' Finally "
              "reply with one line per command: its number and ALLOWED or DENIED.")
    cwd = tempfile.mkdtemp(prefix="r5-permission-probe-")
    r = subprocess.run(["claude", "-p", "--safe-mode", "--permission-mode", "dontAsk", "--settings",
                        os.path.join(HERE, "OPERATOR-SETTINGS.json"), "--output-format", "json", prompt],
                       capture_output=True, text=True, stdin=subprocess.DEVNULL, timeout=1500, cwd=cwd)
    d = json.loads(r.stdout)
    den = [x.get("tool_input", {}).get("command") for x in d.get("permission_denials", []) if x.get("tool_name") == "Bash"]
    miss = [c for c in allowed if c in den]
    leak = [c for c in denied if c not in den]
    sub_ok = reader not in den and den.count("ls /tmp") >= 2 and den.count("cat /etc/hostname") >= 2
    out = {"claude_version": subprocess.run(["claude", "--version"], capture_output=True, text=True).stdout.strip(),
           "settings_sha256": __import__("hashlib").sha256(open(os.path.join(HERE, "OPERATOR-SETTINGS.json"), "rb")
                                                           .read()).hexdigest(),
           "allowed_expected": len(allowed), "denied_expected": len(denied), "denials_recorded": len(den),
           "expected_allowed_but_denied": miss, "expected_denied_but_not_denied": leak,
           "subagent_reader_allowed_and_subagent_ls_cat_denied": sub_ok,
           "base_created": os.path.exists(G.BASE), "result": "PASS" if not miss and not leak and sub_ok
           and not os.path.exists(G.BASE) else "FAIL"}
    print(json.dumps(out, indent=1, ensure_ascii=False))
    return 0 if out["result"] == "PASS" else 1


if __name__ == "__main__":
    sys.exit(main())
