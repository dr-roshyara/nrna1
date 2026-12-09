#!/usr/bin/env python3
"""Check of TRIAL-8196-DELTA-VERIFICATION-PLAN-R5.md and its redacted copy against the instruction recorded 2026-12-09T05:16:28Z
(structure, provenance, completeness, redaction indicators; not the judgement). Prints the identities to be reported.
Usage: python3 -I 03-methodology/checks/check_trial_8196_delta_plan_r5.py"""
import hashlib, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent; L = M.parent
P = M / "TRIAL-8196-DELTA-VERIFICATION-PLAN-R5.md"; Q = M / "TRIAL-8196-DELTA-VERIFICATION-PLAN-R5-REDACTED.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""; q = Q.read_text(encoding="utf-8") if Q.exists() else ""
F = []
def ok(c, m):
    if not c: F.append(m)
H = lambda p: hashlib.sha256(p.read_bytes()).hexdigest() if p.exists() else ""
ok(t != "" and q != "", "N0 R5 and its redacted copy exist")
def same(rev, path): return subprocess.run(["git", "diff", "--quiet", rev, "--", path], cwd=L).returncode == 0
for rev, path in (("a100a3378", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R4.md"), ("a100a3378", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R4-REDACTED.md"),
                  ("f27281b1c", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R3.md"), ("f27281b1c", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R3-REDACTED.md"),
                  ("821adfe43", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R2.md"), ("214a452f8", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R1.md"),
                  ("8e0b3eec7", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN.md"), ("dc3360b0d", "06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md"),
                  ("df8d23f07", "03-methodology/TRIAL-8196-REPORT.md"), ("63997aa88", "06-theory/manuscript/review/TRIAL-8196/VERIFIER-REPORT.md"),
                  ("4ab095ee2", "06-theory/manuscript/review/TRIAL-8196/INVENTORY.md")):
    ok(same(rev, path), f"N1 unchanged: {path}")
ok("a100a3378" in t and "predecessor" in t, "N2 R4 named as predecessor")
r4 = (M / "TRIAL-8196-DELTA-VERIFICATION-PLAN-R4.md").read_text(encoding="utf-8")
rows = lambda s: re.findall(r"^\| M-\d\d \|.*$", s, re.M)
ok(rows(t) == rows(r4) and len(rows(t)) == 59, "N3 the 59 matrix rows identical to R4, same order")
# provenance, whole files
AUTH = "`TRIAL-8196-DELTA-VERIFICATION-PLAN-R5.md` (unredacted) is the authoritative local execution plan"
for name, s in (("R5", t), ("redacted", q)):
    ok(AUTH in s, f"N4 {name}: authority statement names the unredacted R5")
    ok("must never be used as the execution plan" in s, f"N4b {name}: redacted copy never the execution plan")
    ok(not re.search(r"unredacted R[0-4]\b|\bR[0-4] is (the )?authoritative|This file is the authoritative", s), f"N5 {name}: no contradicting authority wording")
ok(H(P) != "" and H(P) in q, "N6 redacted copy names R5's full sha256")
ok("03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R5.md" in q and "immediate predecessor" in q and "R4" in q, "N7 redacted copy names its source path and R4 as predecessor")
ok(not re.search(r"withheld\]'|\]'s\b", q), "N8 no apostrophe artefacts of the redaction")
def sect(s, h):
    m = re.search(rf"^## {re.escape(h)}.*?(?=^## |\Z)", s, re.M | re.S); return m.group(0) if m else ""
a = sect(t, "5a.")
for s in ("dc3360b0d", "a8764bf8a084a08eab6d0e000205e0ec58751032a876ab5cefbc57e7e41ef882", "06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md",
          "F L1854–L2117", "new audit specification", "explicit authorisation", "input identity", "before", "blanket approval",
          "traceability", "substantive correctness", "authority or approval", "NOT COMMISSIONED", "all 264 lines", "not only exceptions"):
    ok(s in a, f"N9 §5a contains {s!r}")
b = sect(t, "7b.")
for s in ("not used for new commits", "race", "uncertainty", "not resolved", "stop", "update-ref", "ls-files -s", "untracked", "not committed"):
    ok(s in b, f"N10 §7b contains {s!r}")
ok("git reset" not in b.replace("never `git reset", ""), "N11 §7b has no reset step")
c = sect(t, "7c.")
for s in ("Exemptions", "the next step named by the", "repository-path words", "IDs and structural words", "check_trial_8196_delta_plan_r5.py", "history",
          "mechanical indicator", "close paraphrase", "not independent", "TRIAL-ENTRIES.md", "VERIFIER-REPORT.md", "INVENTORY.md", "CONCEPT-REGISTER.tsv", "chapter"):
    ok(s in c, f"N12 §7c contains {s!r}")
for s in ("not yet authorised", "NOT SENT", "no verifier directory", "no verifier has been started", "no delta verification has been run",
          "no AC7 audit has been commissioned or run", "AC7 remains open", "no criterion or outcome", "no authority", "S0755–S0786", "S0787"):
    ok(s in t, f"N13 execution boundary {s!r}")
ok(re.search(r"^## .*[Cc]orrection log of R5", t, re.M), "N14 correction log of R5")
for s in ("procedural separation, not technical isolation", "Opus", "none of these fits", "R-040", "R-041", "R-047", "must not declare AC7 satisfied"):
    ok(s in t, f"N15 retained {s!r}")
ok("disagree" in t.lower(), "N16 disagreements stated")
ok(not re.search(r"(?<!whether )AC\d (is|was) (met|passed|failed|satisfied)\b|the trial (is|was) passed|(?<!whether )the trial passed", t, re.I), "N17 no declaration")
ok(not re.search(r"\b(no|a|was a) breach\b(?! or)", t.replace("no finding of a breach", ""), re.I), "N18 no breach finding either way")
# redaction indicators against the restricted set
SRC = pathlib.Path("/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/phase_measure_theory")
T8 = L / "06-theory/manuscript/review/TRIAL-8196"
rs = [SRC / n for n in ("20260826-121829_strategic-analysis-bhagavad-gita-as-lens-for-research-questions.md", "20260826-122156_most-important-discovery-of-the-round.md",
      "20260826-122435_remaining-undefined-things-in-the-model.md", "20260826-123719_cleaner-formulation-for-knowledgeos.md",
      "20260826-134120_using-the-gita-differently-from-an-ordinary-research-source.md")]
rs += [T8 / "TRIAL-ENTRIES.md", T8 / "VERIFIER-REPORT.md", T8 / "INVENTORY.md", T8 / "BOOK-FROZEN-B/06-theory/CONCEPT-REGISTER.tsv"]
rs += sorted((T8 / "BOOK-FROZEN-B/06-theory/manuscript").glob("chapter_*/*.md"))
W = lambda s: re.findall(r"[a-z0-9ωΩ]+", s.lower())
def sh(ws, n): return {tuple(ws[i:i + n]) for i in range(len(ws) - n + 1)}
s6 = set(); s4 = set(); ident = []
for f in rs:
    ok(f.exists(), f"N19 restricted file readable {f.name}")
    if f.exists():
        w = W(f.read_text(encoding="utf-8", errors="replace")); s6 |= sh(w, 6); s4 |= sh(w, 4); ident.append(f"{f.relative_to(f.anchor)} {H(f)}")
# Exemptions, each with its reason (listed again in R5 §7c):
#  E1 IDs and structural words: register IDs, line references and the structural vocabulary the register shares with the plan carry no content.
#  E2 repository-path words: path segments of repository files named in the plan are locations, not content.
#  E3 one ordinary English phrase, listed individually: "the next step named by the" (carried plan prose; also occurs in the restricted set by coincidence).
E1 = re.compile(r"^(l\d+|ri|s07\d\d|e\d+|r|m|v|i|con|\d+|f|ac\d|r1|r2|r3|r4|r5|c\d|t1|row|on|from|removed|frozen|part|line|a|now|cites)$")
E2 = {"06", "theory", "manuscript", "review", "trial", "8196", "book", "frozen", "b", "tmp", "tools", "search", "py", "entries", "md", "docs", "knowledgeos", "knowlegeos", "manual", "20261018"}
E3 = {("the", "next", "step", "named", "by", "the")}
runs = [" ".join(x) for x in sh(W(q), 6) & s6 if not all(E1.match(w) for w in x) and not set(x) <= E2 and x not in E3]
ok(not runs, f"N20 redacted copy shares no 6-word run with the restricted set outside the exemptions ({len(runs)})")
quotes = [m for m in re.findall(r'"([^"\n]{1,400})"|“([^”\n]{1,400})”', q) for m in [m[0] or m[1]] if len(W(m)) >= 4 and sh(W(m), 4) & s4]
ok(not quotes, f"N21 no quoted string of four or more words shares a 4-word run with the restricted set ({len(quotes)})")
ok("REDACTED" in q and "NOT SENT" in q, "N22 redacted copy marked; commission NOT SENT")
for f in F: print("FAIL", f)
print(f"identity: check {H(pathlib.Path(__file__))} · R5 {H(P)} · redacted {H(Q)} · comparison set {len(ident)} files, {hashlib.sha256(chr(10).join(sorted(ident)).encode()).hexdigest()}")
print("all checks pass" if not F else f"{len(F)} failing"); sys.exit(1 if F else 0)
