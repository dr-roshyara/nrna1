#!/usr/bin/env python3
"""Brief r5 (run-2 evaluation, cause 1): derive the operator step scripts from the FROZEN r4 command block.

Run-2 showed that Claude Code's permission layer cannot match a command that sets and expands shell variables, loops
or redirects output: every r4 step command does. r5 therefore runs each step as one literal call `bash <steps>/<ID>.sh`.
Each script body is the r4 command for that step, with exactly these mechanical substitutions and nothing else:

  - the run paths `s5-rehearsal/OB9100-r2` -> `s5-rehearsal/OB9100-r3`, and the check file r4 -> r5 (C1);
  - `<M>` -> the served model id pinned by the launcher (`claude-opus-5-5`);
  - `<S>` / `<SD>` -> the operator transcript fixed by the launcher's `--session-id` (OPERATOR_SESSION_ID);
  - C7: `N=snap-1` -> `N=$1`, with N restricted to snap-1, snap-2, snap-1b, snap-2b;
  - C2 is replaced (run-2 evaluation, latent defect): it tests the one fixed transcript path instead of listing
    every project directory;
  - C15 and C16 are new: stage the §9 evidence into T/scratch/run-3 and print its sha256 (G-LOG-0115 F4, carried).

The markers M6, M9 and M10 are not scripts: the witness reads them from the transcript, so they stay literal in the
brief. Usage: python3 -B gen_steps.py [--check]   (--check: exit 1 if any written script would differ).
"""
import os
import re
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
REH = os.path.dirname(HERE)
R4 = os.path.join(REH, "REHEARSAL-BRIEF-r4.md")
STEPS = os.path.join(HERE, "steps")
MODEL = "claude-opus-5-5"
OPERATOR_SESSION_ID = "d59effe8-10c4-41c8-a2ad-9112b6f2b90a"
BASE = "/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r3"
T = BASE + "/env"
E = T + "/repo"
GUARD = ("/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read"
         "/scripts/p3b_s5_eng_guard.py")
HOME = "/home/nab-raj.roshyara@dg-nexolution.de"
SLUG = E.replace("/", "-")
SD = f"{HOME}/.claude/projects/{SLUG}/{OPERATOR_SESSION_ID}"
S = SD + ".jsonl"
SCRIPT_IDS = ("C1", "C3", "C4", "C5", "C5c", "C7", "C7a", "C7b", "C12", "C13", "C14")
SNAPS = ("snap-1", "snap-2", "snap-1b", "snap-2b")


def r4_commands():
    text = open(R4, encoding="utf-8").read()
    block = text.split("**Commands.**", 1)[1].split("```", 2)[1]
    out, cur = {}, None
    for line in block.split("\n"):
        m = re.match(r"# (\S+)", line)
        if m:
            cur = m.group(1)
        elif line.strip() and cur:
            assert cur not in out, cur
            out[cur] = line
    return out


def r5_body(cid, cmd):
    cmd = (cmd.replace("s5-rehearsal/OB9100-r2", "s5-rehearsal/OB9100-r3").replace("<M>", MODEL)
           .replace("REHEARSAL-BOUND-r4.sha256", "REHEARSAL-BOUND-r5.sha256"))
    if cid == "C7":
        assert "N=snap-1;" in cmd and "<S>" in cmd and "<SD>" in cmd
        cmd = cmd.replace("N=snap-1;", 'N="$1";').replace("<SD>", SD).replace("<S>", S)
        return ('case "$1" in snap-1|snap-2|snap-1b|snap-2b) ;; *) echo "REFUSED: C7 snapshot name must be one of '
                + " ".join(SNAPS) + '"; exit 2;; esac\n' + cmd)
    assert "<" not in cmd.replace("<(", "").replace("<<", ""), (cid, "unresolved placeholder")
    return cmd


def m6_marker_prefix_and_body():
    """M6 (r5): the witness needs the literal marker prefix in the transcript command and the `<sha256>  <rel path>`
    lines in that command's output; the subshell `(cd … && sha256sum …)` cannot be matched by the permission layer,
    so it moves verbatim into steps/M6.sh and the marker becomes `<prefix> bash <steps>/M6.sh`."""
    m6 = r4_commands()["M6"].replace("s5-rehearsal/OB9100-r2", "s5-rehearsal/OB9100-r3")
    prefix, body = m6.split("; ", 1)
    assert prefix == ": S5-ORCH UNITS-VALIDATED batch=OB9100 label=rh-beta-decomposed", prefix
    return prefix + ";", body


def new_bodies():
    return {
        "M6": m6_marker_prefix_and_body()[1],
        "C2": (f"python3 -B {GUARD} && test -f {S} && echo S={S} && echo S-OK"),
        "C15": (f"T={T}; R=$T/scratch/run-3; L=$T/repo/docs/knowledgeos/chronological-read/ledger-p3b-r2/OB9100-R7; "
                f"python3 -B {GUARD} && test ! -e $R && mkdir $R && "
                "for f in $T/ENV.json $T/scratch/PRECHECK.json $T/scratch/S5-VERIFY-OB9100-R7.json "
                "$L/INPUT-MANIFESTS.json $L/WITNESS-DIGESTS.json $L/WITNESS-UNIT-DIGESTS.json; "
                "do if [ -f $f ]; then cp -p $f $R/; else echo ABSENT $(basename $f); fi; done && "
                "(cd $T && find archive/OB9100 scratch/snap-* -type f 2>/dev/null | sort | xargs -r sha256sum) "
                "> $R/ARCHIVE-SHA256.txt && echo STAGED $R"),
        "C16": f"T={T}; python3 -B {GUARD} && (cd $T/scratch/run-3 && sha256sum *)",
    }


def scripts():
    r4 = r4_commands()
    bodies = {cid: r5_body(cid, r4[cid]) for cid in SCRIPT_IDS}
    bodies.update(new_bodies())
    out = {}
    for cid, body in bodies.items():
        src = ("r4 §4 command " + cid if cid in SCRIPT_IDS else
               "r4 §4 marker M6, command part after the marker prefix" if cid == "M6" else "new in r5")
        out[cid] = ("#!/usr/bin/env bash\n"
                    f"# Brief r5 step {cid} ({src}; generated by gen_steps.py; do not edit by hand).\n"
                    f'echo "STEP {cid} utc=$(date -u +%FT%TZ)"\n'
                    f"{body}\n")
    return out


RH = REH
ECR = E + "/docs/knowledgeos/chronological-read"
BRIEF_R5 = os.path.join(REH, "REHEARSAL-BRIEF-r5.md")
READER = ECR + "/scripts/p3b_read_source_rehearsal.py"
DENY_CMDS = ("git", "find", "ls", "cat", "grep", "egrep", "rg", "locate", "tree", "du", "head", "tail", "less", "more",
             "rm", "mv", "curl", "wget", "ssh", "scp", "sudo", "date",
             "echo", "printf")


def settings():
    """OPERATOR-SETTINGS.json for `claude --safe-mode --permission-mode dontAsk --settings …` (r5; run-2 cause 1).
    dontAsk denies, visibly, everything not allowed here; sub-agents inherit it (verified, r5 probe). Shell commands are
    matched per sub-command, and a command that expands a shell variable is never matched, hence one literal
    `bash <step>.sh` per step. The deny list turns the no-git / no-search rules into a barrier for commands the harness
    would otherwise treat as read-only, and `date` / `echo` / `printf` are denied so that no step command can be
    decorated (run-2 deviation (a)); the step scripts print their own UTC time. Any `cd` is caught by `pwd -P`."""
    st = STEPS
    allow = [f"Bash(sha256sum {BRIEF_R5})", "Bash(pwd -P)"]
    allow += [f"Bash(bash {st}/{cid}.sh)" for cid in ("C1", "C2", "C3", "C4", "C5", "C5c", "C7a", "C7b", "C12", "C13",
                                                       "C14", "C15", "C16")]
    allow += [f"Bash(bash {st}/C7.sh {n})" for n in SNAPS]
    allow += ["Bash(: S5-ORCH *)", f"Bash(bash {st}/M6.sh)",
              f"Bash(python3 -B {RH}/run_assemble.py {T} assemble OB9100 --date *)",
              f"Bash(python3 -B {READER} --run OB9100-R7-*)",
              f"Read(/{BRIEF_R5})", f"Read(/{T}/scratch/**)", f"Read(/{T}/ENV.json)",
              f"Edit(/{ECR}/ledger-p3b-r2/**)", f"Edit(/{T}/scratch/run-3/REHEARSAL-REPORT.md)"]
    deny = [f"Bash({c} *)" for c in DENY_CMDS] + [f"Bash({c})" for c in DENY_CMDS]
    return {"permissions": {"allow": allow, "deny": deny}, "env": {"GIT_OPTIONAL_LOCKS": "0"}}


def settings_text():
    import json
    return json.dumps(settings(), indent=1, ensure_ascii=False) + "\n"


def main(argv):
    check = "--check" in argv
    os.makedirs(STEPS, exist_ok=True)
    bad = []
    targets = {os.path.join(STEPS, cid + ".sh"): text for cid, text in scripts().items()}
    targets[os.path.join(HERE, "OPERATOR-SETTINGS.json")] = settings_text()
    for p, text in sorted(targets.items()):
        cid = os.path.basename(p)
        cur = open(p, encoding="utf-8").read() if os.path.exists(p) else None
        if cur != text:
            bad.append(cid)
            if not check:
                with open(p, "w", encoding="utf-8") as f:
                    f.write(text)
    print(("DIFF " if check else "WROTE ") + " ".join(bad) if bad else "OK")
    return 1 if (check and bad) else 0


if __name__ == "__main__":
    sys.exit(main(sys.argv[1:]))
