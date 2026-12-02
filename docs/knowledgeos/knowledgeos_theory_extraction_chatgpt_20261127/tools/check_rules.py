"""Consistency checks for Rules.md: one artefact model, stated once (v3.9, P0).

Run: python3 -I tools/check_rules.py Rules.md   (exit 0 = all pass)
"""
import re
import sys

t = open(sys.argv[1], encoding="utf-8").read()


def sec(a, b):
    i = t.index(a)
    return t[i:t.index(b, i)]


def ascending(prefix):
    n = [int(x) for x in re.findall(r"^\*\*" + prefix + r"\.(\d)", t, re.M)]
    return n == sorted(n)


checks = [
    ("C1 title line does not say two files per source",
     "two files per source" not in t.splitlines()[2]),
    ("C2 Rule 9 maps persistence to Rule 26.1",
     "Rule 26.1" in sec("## Rule 9 ", "## Rule 10 ")),
    ("C3 Rule 10 asks for no separate verification report",
     "separate verification report" not in sec("## Rule 10 ", "## Rule 11 ")),
    ("C4 Rule 11 maps each logical artefact to its file",
     all(f in sec("## Rule 11 ", "## Rule 12 ")
         for f in ("Snnnn-chatgpt.md", "Rnnnn.md", "Rnnnn-chatgpt-review.md", "research-index.md"))),
    ("C5 Rule 26.3 keeps stage and disposition out of Rnnnn.md",
     "the stage and disposition" not in sec("**26.3", "**26.4")),
    ("C6 Rule 28.1 does not put the stage in the record header",
     "shown in the record's header" not in sec("**28.1 Stage", "**28.1a")),
    ("C7 Rule 28.4 knows the review update (v1.1)",
     "v1.1" in sec("**28.4", "## Rule 29")),
    ("C8 Rule 26.7 maps the review to Rules 12 and 13",
     all(r in sec("**26.7", "## Rule 27") for r in ("Rule 12", "Rule 13"))),
    ("C9 sub-rules 23.x and 26.x appear in ascending order",
     ascending("23") and ascending("26")),
    ("C10 the primary objective (knowledge extraction) is stated before Part I",
     "primary objective of every corpus study" in t[:t.index("# Part I ")]),
    ("C11 Rule 9 makes knowledge extraction ChatGPT's primary duty",
     "Primary duty" in sec("### ChatGPT responsibilities", "### RPA responsibilities")),
    ("C12 Rule 9 makes independent extraction the RPA's corresponding duty",
     "Rule 26.6" in sec("### RPA responsibilities", "### Principal responsibilities")),
    ("C13 Rule 9 gives the RPA three responsibilities: researcher, verifier, overall reviewer",
     all(r in sec("### RPA responsibilities", "### Principal responsibilities")
         for r in ("Researcher", "Independent verifier", "Overall reviewer"))),
    ("C14 no RPA role is named with the word Principal",
     "Principal Reviewer" not in t),
    ("C15 Rule 28.2a: the RPA recommendation never sets the disposition",
     "**28.2a" in t and "never sets" in sec("**28.2a", "**28.3")),
    ("C16 the research index carries an RPA recommendation column",
     "RPA recommendation (Rule 28.2a)" in open("index/research-index.md", encoding="utf-8").read()),
    ("C17 ChatGPT is not called 'Principal DDD Architect' (rules, README, prompt)",
     not any("Principal DDD Architect" in open(f, encoding="utf-8").read()
             for f in (sys.argv[1], "README.md", "prompts/CHATGPT-DEEP-STUDY-INSTRUCTION.md"))),
    ("C18 Rule 25.1 asks about relationships across parts and contributions outside the obvious structure",
     all(s in sec("**25.1", "**25.2") for s in ("across its parts", "obvious structure"))),
    ("C19 Rule 27.5 classifies findings, keeping correction apart from extension",
     "**27.5" in t and all(s in sec("**27.5", "## Rule 28") for s in ("Source-fidelity defect", "Research extension"))),
    ("C20 Rule 27.6 defines the blind reconstruction test",
     "**27.6 Blind reconstruction" in t),
    ("C21 Rule 20.0 records an unstudied dependency that matters as an open question",
     "open question" in sec("**20.0", "**20.1")),
    ("C22 Rule 31.7 requires failure cases before the first K document",
     "failure cases" in sec("**31.7", "**31.8")),
]

# The two ChatGPT instructions must follow the rulebook version in force (D-24).
import os
STUDY = "prompts/CHATGPT-DEEP-STUDY-INSTRUCTION.md"
REVIEW = "prompts/CHATGPT-RECORD-REVIEW-INSTRUCTION.md"
version = re.search(r"Version (\d+\.\d+)", t.splitlines()[2]).group(1)
s = open(STUDY, encoding="utf-8").read()
r = open(REVIEW, encoding="utf-8").read() if os.path.exists(REVIEW) else ""


def body(x):
    a = x.find("INSTRUCTION (copy from here)")
    b = x.find("INSTRUCTION (copy to here)")
    return x[a:b] if a >= 0 and b > a else ""


sb, rb = body(s), body(r)
checks += [
    ("C23 both instructions name the rulebook version in force",
     f"Rules.md v{version}" in s.splitlines()[0] and f"Rules.md v{version}" in r[:200]),
    ("C24 study: knowledge extraction is the primary duty (Rule 9)",
     "primary duty" in sb),
    ("C25 study: an unstudied dependency that matters is an open question (Rule 20.0)",
     "matters but you do not study" in sb),
    ("C26 study: completion assessment has Rule 25.1 items 8-9",
     "across its parts" in sb and "obvious structure" in sb),
    ("C27 review: names the file and version it reviewed (Rule 9 check)",
     "Rnnnn.md" in rb and "version" in rb),
    ("C28 review: each finding names one of the five kinds (Rule 27.5)",
     all(k in rb for k in ("source-fidelity defect", "omission", "reasoning defect",
                           "research extension", "improvement proposal"))),
    ("C29 review: asks what the record does not account for, and examines RPA proposals by name",
     "not account for" in rb and "RPA proposal" in rb),
    ("C30 review: states its type and that it is not independent replication (Rules 12, 27.2)",
     "adversarial review" in rb and "independent replication" in rb),
    ("C31 neither instruction uses the old role name or an absolute home path",
     not any(x in (s + r) for x in ("Principal DDD Architect", "/home/"))),
]

failed = 0
for name, ok in checks:
    print(("PASS " if ok else "FAIL ") + name)
    failed += not ok
sys.exit(1 if failed else 0)
