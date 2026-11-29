#!/usr/bin/env python3
"""Brief r5 transcript tools (run-2: manual copy/paste produced three mis-started sessions). Byte copies only.

  python3 -B -I r5_tools.py evaluator-message <operator.jsonl> <RUN3-EVALUATOR-PROMPT.md> <out> <brief-sha> <fm-sha>
  python3 -B -I r5_tools.py evaluation <evaluator.jsonl> <out.md>

`evaluator-message` inserts the operator's final message (the one assistant text that carries the OPERATOR STOP line)
and the two sha of the G2 act into the evaluator prompt; every placeholder must occur exactly once. `evaluation`
extracts the evaluator's last message that carries the EVALUATOR STOP line. Exit 2 on any violation; nothing is
guessed and nothing is reconstructed.
"""
import json
import sys

OPERATOR_STOP = "OPERATOR STOP — REHEARSAL COMPLETE"
EVALUATOR_STOP = "EVALUATOR STOP — EVALUATION COMPLETE"


class Refused(Exception):
    pass


def assistant_texts(path):
    out = []
    with open(path, encoding="utf-8") as f:
        for line in f:
            if not line.strip():
                continue
            r = json.loads(line)
            if r.get("type") != "assistant":
                continue
            for c in r.get("message", {}).get("content", []) or []:
                if isinstance(c, dict) and c.get("type") == "text":
                    out.append((r.get("timestamp"), c.get("text", "")))
    return out


def operator_output(path):
    hits = [t for _, t in assistant_texts(path) if OPERATOR_STOP in t]
    if len(hits) != 1:
        raise Refused(f"expected exactly one operator message with the OPERATOR STOP line, found {len(hits)}")
    return hits[0].rstrip("\n")


def evaluator_message(prompt_text, operator_text, brief_sha, fm_sha):
    t = prompt_text
    for key, val in (("{{BRIEF_SHA}}", brief_sha), ("{{FM_SHA}}", fm_sha), ("{{OPERATOR_OUTPUT}}", operator_text)):
        if t.count(key) != 1:
            raise Refused(f"placeholder {key} occurs {t.count(key)} times")
        t = t.replace(key, val)
    return t


def evaluation(path, session_id):
    hits = [(ts, t) for ts, t in assistant_texts(path) if EVALUATOR_STOP in t]
    if not hits:
        raise Refused("no evaluator message with the EVALUATOR STOP line")
    ts, text = hits[-1]
    return (f"<!-- Independent evaluation of rehearsal run-3: byte copy of the evaluator's final report, session "
            f"{session_id}, message at {ts}. -->\n\n" + text.rstrip("\n") + "\n")


def main(argv):
    try:
        if argv[:1] == ["evaluator-message"] and len(argv) == 6:
            _, op, prompt, out, brief_sha, fm_sha = argv
            text = evaluator_message(open(prompt, encoding="utf-8").read(), operator_output(op), brief_sha, fm_sha)
        elif argv[:1] == ["evaluation"] and len(argv) == 3:
            _, ev, out = argv
            text = evaluation(ev, ev.rsplit("/", 1)[-1].rsplit(".", 1)[0])
        else:
            raise Refused(__doc__.strip().split("\n\n")[1])
    except (Refused, OSError, ValueError) as e:
        print(f"REFUSED: {e}")
        return 2
    with open(out, "w", encoding="utf-8") as f:
        f.write(text)
    return 0


if __name__ == "__main__":
    sys.exit(main(sys.argv[1:]))
