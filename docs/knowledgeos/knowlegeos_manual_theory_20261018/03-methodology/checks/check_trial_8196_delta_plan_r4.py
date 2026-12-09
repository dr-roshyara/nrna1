#!/usr/bin/env python3
"""Check of TRIAL-8196-DELTA-VERIFICATION-PLAN-R4.md and its redacted copy against the instruction recorded 2026-12-09T05:04:35Z (structure, completeness, redaction indicators; not the judgement).
Usage: python3 -I 03-methodology/checks/check_trial_8196_delta_plan_r4.py"""
import hashlib, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent; L = M.parent
P = M / "TRIAL-8196-DELTA-VERIFICATION-PLAN-R4.md"; Q = M / "TRIAL-8196-DELTA-VERIFICATION-PLAN-R4-REDACTED.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""; q = Q.read_text(encoding="utf-8") if Q.exists() else ""
F = []
def ok(c, m):
    if not c: F.append(m)
ok(t != "" and q != "", "J0 R4 and its redacted copy exist")
def same(rev, path): return subprocess.run(["git", "diff", "--quiet", rev, "--", path], cwd=L).returncode == 0
for rev, path in (("f27281b1c", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R3.md"), ("f27281b1c", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R3-REDACTED.md"),
                  ("821adfe43", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R2.md"), ("214a452f8", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R1.md"),
                  ("8e0b3eec7", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN.md"), ("dc3360b0d", "06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md"),
                  ("df8d23f07", "03-methodology/TRIAL-8196-REPORT.md"), ("63997aa88", "06-theory/manuscript/review/TRIAL-8196/VERIFIER-REPORT.md"),
                  ("4ab095ee2", "06-theory/manuscript/review/TRIAL-8196/INVENTORY.md")):
    ok(same(rev, path), f"J1 unchanged: {path}")
ok("f27281b1c" in t and "predecessor" in t, "J2 R3 named as predecessor")
r3 = (M / "TRIAL-8196-DELTA-VERIFICATION-PLAN-R3.md").read_text(encoding="utf-8")
rows = lambda s: re.findall(r"^\| M-\d\d \|.*$", s, re.M)
ok(rows(t) == rows(r3) and len(rows(t)) == 59, "J3 the 59 matrix rows identical to R3, same order")
def sect(h):
    m = re.search(rf"^## {re.escape(h)}.*?(?=^## |\Z)", t, re.M | re.S); return m.group(0) if m else ""
a = sect("5a.")
for s in ("all 264 lines", "accounted for", "mutually exclusive", "unclassified", "multiply classified", "checksum", "both directions",
          "every mapping", "not only exceptions", "no silent sampling", "traceability", "substantive correctness", "authority or approval", "NOT COMMISSIONED"):
    ok(s in a, f"J4 §5a contains {s!r}")
ok(not re.search(r"\bauthoris(e|es|ing)\b", a.replace("explicit authorisation", "")), "J5 §5a does not use 'authorise' for records")
b = sect("7b.")
ok(b != "" and "git reset" not in b.replace("never `git reset", ""), "J6 §7b has no reset step")
for s in ("ls-files -s", "update-ref", "stop", "staged", "unstaged", "untracked", "unchanged", "append-only"): ok(s in b, f"J7 §7b contains {s!r}")
c = sect("5b.")
for s in ("first", "last", "exactly 300", "missing", "malformed", "concurrent", "overlap", "double", "elapsed", "reproduce"): ok(s in c, f"J8 AC9 spec contains {s!r}")
d = sect("7d.")
for s in ("40c0e002", "parents[2]", "symlink", "live book", "e4a8cab08", "command"): ok(s in d, f"J9 search-tool check contains {s!r}")
e = sect("7c.")
for s in ("TRIAL-ENTRIES.md", "CONCEPT-REGISTER.tsv", "VERIFIER-REPORT.md", "INVENTORY.md", "chapter", "paraphrase", "limitation", "mechanical indicator"):
    ok(s in e, f"J10 confidentiality validation contains {s!r}")
ok(not re.search(r"\b(no|a|was a) breach\b(?! or)", t.replace("no finding of a breach", ""), re.I), "J11 no breach finding either way")  # after RED: "no finding of a breach" (carried R3 text) is itself a non-finding
ok(re.search(r"^## .*[Cc]orrection log of R4", t, re.M), "J12 correction log of R4")
for s in ("NOT SENT", "procedural separation, not technical isolation", "Opus", "none of these fits", "R-040", "R-041", "R-047", "must not declare AC7 satisfied"):
    ok(s in t, f"J13 retained {s!r}")
ok("disagree" in t.lower(), "J14 disagreements stated")
ok(not re.search(r"(?<!whether )AC\d (is|was) (met|passed|failed|satisfied)\b|the trial (is|was) passed|(?<!whether )the trial passed", t, re.I), "J15 no declaration")
# redacted copy: marked, tied to this R4, and no 6-word run shared with the restricted set
ok("REDACTED" in q and "NOT SENT" in q and P.exists() and hashlib.sha256(P.read_bytes()).hexdigest()[:16] in q, "J16 redacted copy marked and tied to R4's sha256")
SRC = pathlib.Path("/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/phase_measure_theory")
T8 = L / "06-theory/manuscript/review/TRIAL-8196"
rs = [SRC / n for n in ("20260826-121829_strategic-analysis-bhagavad-gita-as-lens-for-research-questions.md", "20260826-122156_most-important-discovery-of-the-round.md",
      "20260826-122435_remaining-undefined-things-in-the-model.md", "20260826-123719_cleaner-formulation-for-knowledgeos.md",
      "20260826-134120_using-the-gita-differently-from-an-ordinary-research-source.md")]
rs += [T8 / "TRIAL-ENTRIES.md", T8 / "VERIFIER-REPORT.md", T8 / "INVENTORY.md", T8 / "BOOK-FROZEN-B/06-theory/CONCEPT-REGISTER.tsv"]
rs += sorted((T8 / "BOOK-FROZEN-B/06-theory/manuscript").glob("chapter_*/*.md"))
W = lambda s: re.findall(r"[a-z0-9ωΩ]+", s.lower())
def sh(ws, n=6): return {tuple(ws[i:i + n]) for i in range(len(ws) - n + 1)}
ss = set()
for f in rs:
    ok(f.exists(), f"J17 restricted file readable {f.name}")
    if f.exists(): ss |= sh(W(f.read_text(encoding="utf-8", errors="replace")))
idl = re.compile(r"^(l\d+|ri|s07\d\d|e\d+|r|m|v|i|con|\d+|f|ac\d|r1|r2|r3|r4|c\d|t1|row|on|from|removed|frozen|part|line|a|now|cites)$")
ordinary = {("the", "next", "step", "named", "by", "the")}  # after RED: ordinary English that also occurs in the restricted set, listed one by one
leaks = [" ".join(x) for x in sh(W(q)) & ss if not all(idl.match(w) for w in x) and x not in ordinary and not set(x) <= {"06", "theory", "manuscript", "review", "trial", "8196", "book", "frozen", "b", "tmp", "tools", "search", "py", "entries", "md", "docs", "knowledgeos", "knowlegeos", "manual", "20261018"}]  # after RED: repository path words
ok(not leaks, f"J18 redacted copy shares no 6-word run with the restricted set ({len(leaks)}: {sorted(leaks)[:10]})")
for f in F: print("FAIL", f)
print("all checks pass" if not F else f"{len(F)} failing"); sys.exit(1 if F else 0)
