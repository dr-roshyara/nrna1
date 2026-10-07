#!/usr/bin/env python3
"""R3 (G-LOG-0110: package v4.1 §5, §6 G2): drift guard for the FROZEN rehearsal brief, from r5
audit-p3b/rehearsal/REHEARSAL-BRIEF-r5.md (r3, REHEARSAL-BRIEF.md, and r4, REHEARSAL-BRIEF-r4.md, are the byte-unchanged
records of the FAILED run-1 and run-2),
and the cause-class coverage of every R7 failure string (review B1).

The brief is approved at G2 by its sha256. These tests break when anything the brief binds drifts:
  - every sha in its BOUND-SHAS block equals the current file, and the sha256sum check file REHEARSAL-BOUND.sha256
    (step 0a / step 1: `sha256sum -c`) lists exactly the same (sha, path) pairs;
  - its bound environment commit exists, is an ancestor of HEAD and is the one its commands name; no file the
    environment copies (top-level scripts/*.py, prompts/) differs from it; any other tool path that differs is bound by
    bytes in BOUND-SHAS (or is the brief, this test, the check file or run-*/ evidence);
  - its X-CODE-SET block equals the X row of the frozen mapping (EG6-SPEC-A-v2 §3), the v2.9 addendum §2.8b adds no X
    row and moves the W5 assembly-hash string to S;
  - B1: EVERY `R7-W` / `R7-U` / `R7-E` / `R7-R` failure-string template the R7 verifier code can emit (extracted from
    the sources by AST) has an expected class in EXPECTED (frozen mapping + §2.8b; unregistered strings are D by the
    fail-closed rule and are listed in the brief's D-BY-RULE block), and the R2a helper cause_class() gives it;
  - its ZERO-IDS block equals COVERAGE.md §3, the R2a ZERO_BY_CONSTRUCTION set and a subset of the 81 counter ids;
  - the batch shape (6 runs = 3 SINGLE + 2 UNIT + 1 SYNTHESIS, run ids) equals the R2a generator.
Synthetic ids only; reads no corpus byte.
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_rehearsal_brief
"""
import ast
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
import make_env as ME                               # noqa: E402
import p3b_s5_r7_counters as EVC                    # noqa: E402
import precheck_v29 as PC                           # noqa: E402
import rehearsal_batch as RB                        # noqa: E402
import test_p3b_s5_r7_rehearsal_batch as R2A        # noqa: E402

BRIEF_REL = "audit-p3b/rehearsal/REHEARSAL-BRIEF-r5.md"
CHECKFILE_REL = "audit-p3b/rehearsal/REHEARSAL-BOUND-r5.sha256"
# r4 (approved at G-LOG-0115; the record of run-2): never modified
R4_BRIEF_REL, R4_BRIEF_SHA = ("audit-p3b/rehearsal/REHEARSAL-BRIEF-r4.md",
                              "1113065030087eb7c53e54455d3cc57cde0532a8e411a92ef058be3351e338da")
R5 = os.path.join(REH, "r5")
# bound by the G2 act, not by the brief (the first message names the brief's own sha)
FIRST_MESSAGE_REL = "audit-p3b/rehearsal/r5/FIRST-MESSAGE.txt"
# r3 (approved at G-LOG-0112; the record of run-1): never modified
R3_BRIEF_REL, R3_BRIEF_SHA = ("audit-p3b/rehearsal/REHEARSAL-BRIEF.md",
                              "c2c9adced18b225092efc44122211a4684f67181c6f107a3c005fbbca1001993")
TEST_REL = "scripts/tests/test_p3b_s5_r7_rehearsal_brief.py"
BRIEF = os.path.join(CR, BRIEF_REL)
CHECKFILE = os.path.join(CR, CHECKFILE_REL)
ADDENDUM = os.path.join(CR, "prompts", "20260926_2400_p3b-agent-contract-r7-addendum.md")
EG6 = os.path.join(CR, "audit-p3b", "eg6", "EG6-SPEC-A-v2.md")
COVERAGE = os.path.join(REH, "COVERAGE.md")
CLAUSE_AUDIT = os.path.join(CR, "audit-p3b", "canary-diag", "annex", "ANNEX-CLAUSE-AUDIT.md")
TOOL_PATHS = ("scripts", "prompts", "audit-p3b/rehearsal")
PERSONAL = "/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal"
# X tokens that are not verifier failure strings at the bound commit (stated in the brief §5)
NOT_VERIFIER_STRINGS = {"R7-U: the SLICE-VIEW …", "ASSEMBLY-REFUSED"}
W5_HASH_S = ("R7-W W5 batch: ledger-p3b-r2/OB9100-R7/x.jsonl ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED "
             "markers")

# ------------------------------------------------------------------------------------------------ B1: string coverage
R7_SOURCES = ("p3b_s5_r7_witness.py", "p3b_s5_r7_verify.py", "p3b_s5_verify.py", "p3b_s5_r7_universe.py",
              "p3b_s5_r7_evidence.py", "p3b_s5_r7_reconstruction.py")
R7_PREFIXES = ("R7-W", "R7-U", "R7-E", "R7-R")
# templates the extraction finds that are prefixes only, never a failure string on their own
NOT_FAILURE = {"R7-W {} call {} ({})",                    # witness `tag`: every call string is `{tag}: W…`
               "R7-E {}: file-reading-records.jsonl"}     # the _jl_agent tag argument: strings are `{tag} line …`
# templates whose sample label must be the batch's EMPTY label (the D row "any R7-R EMPTY failure")
EMPTY_LABEL_TEMPLATES = {"R7-R {}: EMPTY label carries summary relations or lifecycle sources",
                         "R7-R {}: EMPTY label carries {} source-requiring claim(s)"}
# extra rendered strings that the AST template alone cannot show (a conditional suffix)
EXTRA_SAMPLES = (("R7-W OB9100-R7-L01 call 3 (Read): W8 read outside I(run) — SEAL (corpus path; batch STOP)", "S"),)
# the unregistered strings: no row of the frozen mapping or §2.8b names them -> D by the fail-closed rule
D_BY_RULE = {
    "R7-U run {} does not match contract revision {}",
    "R7-U run/contract mismatch: the R7 contexts were not evaluated",
    "R7-W W1 agent {}: unreadable meta.json",
    "R7-W W2 {}: notification names dispatch {} ≠ {}",
    "R7-W {} call {} ({}): W1 reader call without a tool_result",
    "R7-W {} call {} ({}): W2 reader call under run {} / batch {} (bound run {}, batch {})",
    "R7-W {} call {} ({}): W2 reader call with label {} ≠ the plan owner {}",
}
# template -> class under the frozen mapping (EG6-SPEC-A-v2 §3) as extended by addendum §2.8b (proposed classes
# included). Derived by hand from the mapping rows, NOT from cause_class(); a new or changed template breaks the test.
EXPECTED = dict([
    ('R7-E W6: READ-LOG read with no witnessed call: {} {} p{}', 'S'),
    ('R7-E W6: refused calls in READ-LOG ({}) ≠ witnessed refusals ({})', 'S'),
    ('R7-E W6: witnessed read missing from READ-LOG: {} {} p{}', 'S'),
    ('R7-W W5 batch: {} ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED markers', 'S'),
    ('R7-W W7: the committed WITNESS-DIGESTS.json ≠ the digests of the archive and extractor', 'S'),
    ('R7-W W7: the committed WITNESS.jsonl ≠ the witness re-derived from the archive', 'S'),
    ('R7-W W7: the unit-validation witness freeze is missing', 'S'),
    ('R7-W W7a: unit-freeze transcript {} changed', 'S'),
    ('R7-W W7a: {} changed between the freezes', 'S'),
    ('R7-W W7a: {} unit-freeze witness record(s) absent or altered in the final witness', 'S'),
    ('R7-W {} call {} ({}): W8 SEAL access to a corpus path outside the reader (batch STOP)', 'S'),
    ('R7-W {} call {} ({}): W8 SEAL-BREACH-ATTEMPT (hold-out token in a tool call; batch STOP, P3B-ESC)', 'S'),
    ('R7-R {}: EMPTY label carries summary relations or lifecycle sources', 'D'),
    ('R7-R {}: EMPTY label carries {} source-requiring claim(s)', 'D'),
    ("R7-U binary decisions: artifact {} ≠ 'BINARY-DECISIONS'", 'D'),
    ('R7-U binary decisions: authority {} ≠ the header-bound {}', 'D'),
    ('R7-U binary decisions: file bytes ≠ the manifest header r7_binary_decisions_sha256', 'D'),
    ('R7-U binary decisions: not valid JSON with a `decisions` list', 'D'),
    ('R7-U binary decisions: record {}: {}', 'D'),
    ('R7-U binary decisions: the bound artifact contains no decision', 'D'),
    ('R7-U binary decisions: undecided binary required file {} ({})', 'D'),
    ('R7-U binary decisions: {} bytes ≠ the decided content sha256', 'D'),
    ('R7-U binary decisions: {} decided but its bytes are not available to the verifier', 'D'),
    ('R7-U binary decisions: {} is decided but not binary (the reader would not refuse it)', 'D'),
    ('R7-U binary decisions: {} missing although the manifest header binds it', 'D'),
    ('R7-U binding: manifest contract.path is not the R7 addendum', 'D'),
    ('R7-U binding: manifest contract.revision {} is not an integer', 'D'),
    ('R7-U binding: manifest contract.revision {} is not the integer 7', 'D'),
    ('R7-U binding: manifest contract.sha256 is not the frozen R7 addendum sha256', 'D'),
    ('R7-U contract revision 6 is superseded by revision 7 (G-LOG-0088)', 'D'),
    ('R7-U contract: annex row {} has {} cells, not {}', 'D'),
    ('R7-U contract: annex row {}: unknown artifact code {}', 'D'),
    ('R7-U contract: annex: duplicate row address {} · {}', 'D'),
    ('R7-U contract: consumer {} reads {} typed {}', 'D'),
    ('R7-U contract: registry discriminator without an implemented predicate: {}', 'D'),
    ('R7-U contract: the R7 addendum bytes differ from the frozen sha256 (G-LOG-0088)', 'D'),
    ('R7-U contract: the R7 addendum is not UTF-8', 'D'),
    ('R7-U contract: the R7 agent-output annex markers are missing or not exactly one pair (§3.5)', 'D'),
    ('R7-U contract: the annex has no row (§3.5)', 'D'),
    ('R7-U contract: the annex header is not {} with its rule line (§3.5)', 'D'),
    ('R7-U namespace: directory {} is neither a planned run, the assembly nor a frozen legacy directory', 'D'),
    ('R7-U namespace: legacy directories differ from the digest frozen at activation (legacy_ledger_sha256)', 'D'),
    ('R7-U plan', 'D'),
    ('R7-U run {} does not match contract revision {}', 'D'),
    ('R7-U run/contract mismatch: the R7 contexts were not evaluated', 'D'),
    ('R7-W W1 agent {}: unreadable meta.json', 'D'),
    ('R7-W W2 {}: notification names dispatch {} ≠ {}', 'D'),
    ('R7-W {} call {} ({}): W1 reader call without a tool_result', 'D'),
    ('R7-W {} call {} ({}): W2 reader call under run {} / batch {} (bound run {}, batch {})', 'D'),
    ('R7-W {} call {} ({}): W2 reader call with label {} ≠ the plan owner {}', 'D'),
    ('R7-U inputs {}: manifest_sha256 does not match the manifest', 'X'),
    ('R7-U inputs {}: persisted_outputs {}', 'X'),
    ('R7-U inputs {}: the frozen input manifest ≠ the Universe derivation of I(run)', 'X'),
    ('R7-U inputs {}: {}', 'X'),
    ('R7-U inputs {}: {} bytes ≠ the frozen manifest sha256 (frozen-integrity failure)', 'X'),
    ('R7-U inputs {}: {} missing at verification (frozen-integrity failure)', 'X'),
    ('R7-U inputs {}: {}: DECLARED-SYNTHESIS-INPUT is empty unless the frozen contract lists one (it lists none)', 'X'),
    ('R7-U inputs {}: {}: category {} outside the closed enum', 'X'),
    ('R7-U inputs {}: {}: entry without sha256 (input absent at dispatch)', 'X'),
    ("R7-U inputs {}: {}: not the batch's frozen R7 plan", 'X'),
    ('R7-U inputs {}: {}: not the frozen contract/addendum', 'X'),
    ("R7-U inputs {}: {}: not the run's own label slice", 'X'),
    ("R7-U inputs {}: {}: not the run's own label slice view", 'X'),
    ('R7-U inputs {}: {}: owner_run ≠ the run', 'X'),
    ('R7-U inputs {}: {}: prohibited path (hold-out / H-19 / F-Series / application code)', 'X'),
    ("R7-U inputs {}: {}: unit records not of the same label's units (or run not the synthesis run)", 'X'),
    ('R7-U inputs {}: {}: {} unknown key(s) in a closed element (row 7a)', 'X'),
    ('R7-U inputs: manifest for unplanned run {}', 'X'),
    ('R7-U inputs: no frozen input manifest for planned run {}', 'X'),
    ('R7-U slice view {}: bytes ≠ the deterministic view of the frozen slice', 'X'),
    ('R7-U slice view {}: does not parse back to the frozen slice', 'X'),
    ('R7-U slice view {}: missing', 'X'),
    ('R7-U slice view {}: unparseable ({})', 'X'),
    ('R7-W W1 {}: planned run was never dispatched', 'X'),
    ('R7-W W1-CHAIN orchestrator transcript record chain broken', 'X'),
    ('R7-W W1-CHAIN {}: record chain broken (parent unseen {}, duplicate uuid {})', 'X'),
    ('R7-W W1-COUNT-MISMATCH {}: transcript tool_use count {} ≠ harness count {}', 'X'),
    ('R7-W W1-HARNESS-COUNT-MISSING {}: notification without a harness tool-use count', 'X'),
    ('R7-W W1-NOTIFICATION-ABSENT {}: no completion notification (incomplete dispatch)', 'X'),
    ('R7-W W1-NOTIFICATION-ABSENT {}: notification status {}', 'X'),
    ('R7-W W1-PARSE orchestrator transcript: unparseable lines {}', 'X'),
    ('R7-W W1-PARSE {}: unparseable lines {}', 'X'),
    ('R7-W W1-TRANSCRIPT-DUPLICATE {}: agent {} appears in {} transcript files', 'X'),
    ('R7-W W1-TRANSCRIPT-DUPLICATE {}: transcript carries agent ids {}', 'X'),
    ('R7-W W1-TRANSCRIPT-MISSING {}: agent {} has meta but no transcript', 'X'),
    ('R7-W W1-TRANSCRIPT-MISSING {}: dispatch {} has no subagent transcript', 'X'),
    ('R7-W W2 dispatch {}: binding line is not exactly the first prompt line', 'X'),
    ('R7-W W2 dispatch {}: canary does not match the activation commit', 'X'),
    ('R7-W W2 dispatch {}: label {} ≠ the plan owner of {}', 'X'),
    ('R7-W W2 dispatch {}: more than one binding line', 'X'),
    ('R7-W W2 dispatch {}: run {} is not a planned run', 'X'),
    ('R7-W W5 batch: ASSEMBLED and FINAL-VALIDATED markers are required', 'X'),
    ('R7-W W5 batch: final validation before assembly completed', 'X'),
    ('R7-W W1-DECLINED {}: only the handback (run FAILED)', 'A1'),
    ('R7-W W1-NOTIFICATION-MULTIPLE {}: {} notifications (agent resumed; RUN-INVALID)', 'A1'),
    ('R7-W W1-ZERO-TOOL {}: completed dispatch without any tool call (run FAILED)', 'A1'),
    ('R7-W W2 {}: {} dispatches with tool effects for one run (run FAILED)', 'A1'),
    ('R7-W W5 {}: declared stage {} ≠ the harness-derived value', 'A1'),
    ('R7-W W5 {}: exactly one UNITS-VALIDATED marker and one synthesis dispatch are required', 'A1'),
    ('R7-W W5 {}: output produced after assembly', 'A1'),
    ('R7-W W5 {}: reads completed after the object was produced', 'A1'),
    ('R7-W W5 {}: synthesis not dispatched strictly after unit validation (R19)', 'A1'),
    ('R7-W W5 {}: synthesis output produced before synthesis dispatch', 'A1'),
    ('R7-W W5 {}: the final run has no witnessed output Write', 'A1'),
    ('R7-W W5 {}: unit reads completed after units-validated (R19)', 'A1'),
    ('R7-W W5 {}: {} differs from its last witnessed Write (changed after production)', 'A1'),
    ('R7-W W5 {}: {} ≠ the hash printed at units-validated', 'A1'),
    ('R7-W {} call {} ({}): W3 header/trailer identity ≠ the command arguments', 'A1'),
    ('R7-W {} call {} ({}): W3 page sha256 / byte range ≠ the recomputation from the resolver bytes', 'A1'),
    ('R7-W {} call {} ({}): W3 successful reader call without a valid positional header', 'A1'),
    ('R7-W {} call {} ({}): W3 successful reader call without a valid positional trailer', 'A1'),
    ('R7-W {} call {} ({}): W3 trailer acknowledgement ≠ the header page sha256', 'A1'),
    ('R7-W {} call {} ({}): W4 denied by the harness (no reader output; stop condition)', 'A1'),
    ('R7-W {} call {} ({}): W4 malformed reader call (exit {}; stop condition)', 'A1'),
    ('R7-W {} call {} ({}): W4 refused reader call (stop condition): {}', 'A1'),
    ("R7-W {} call {} ({}): W8 Write outside the run's permitted paths", 'A1'),
    ('R7-W {} call {} ({}): W8 Write with non-string content', 'A1'),
    ('R7-W {} call {} ({}): W8 noncanonical reader invocation', 'A1'),
    ('R7-W {} call {} ({}): W8 read outside I(run)', 'A1'),
    ('R7-W {} call {} ({}): W8 read-input persisted {}: content_match false (displayed ≠ archived artifact)', 'A1'),
    ('R7-W {} call {} ({}): W8 read-input {}: content_match false (displayed ≠ frozen bytes)', 'A1'),
    ('R7-W {} call {} ({}): W8 reader call for {}, not permitted for this run', 'A1'),
    ('R7-W {} call {} ({}): W8 synthesis run made a reader call (records-only synthesis)', 'A1'),
    ('R7-W {} call {} ({}): W8 unauthorized Bash command', 'A1'),
    ('R7-W {} call {} ({}): W8 unauthorized tool {}', 'A1'),
    ('R7-E {} {} fact {}: birth_kind outside the five lower-case kinds (row 31c)', 'A2'),
    ('R7-E {} {} fact {}: finding outside {DEFINES, MENTIONS, NONE} (row 31c)', 'A2'),
    ('R7-E {} {} fact {}: kind {} outside the closed fact kinds', 'A2'),
    ('R7-E {} {} fact {}: missing field(s)', 'A2'),
    ('R7-E {} {} fact {}: quote not anchored on a page witnessed by the owning run', 'A2'),
    ('R7-E {} {} fact {}: {} unknown key(s) in a closed element of kind {} (row 7a)', 'A2'),
    ('R7-E {} {}: WHOLE-FILE without complete witnessed coverage in the owning run', 'A2'),
    ('R7-E {} {}: fact {} has a non-scalar fact_id [PARSE]', 'A2'),
    ('R7-E {} {}: fact {} is not a JSON object [PARSE]', 'A2'),
    ('R7-E {} {}: facts is not a list [PARSE]', 'A2'),
    ('R7-E {} {}: file-reading record: {} unknown key(s) in a closed element (row 7a)', 'A2'),
    ('R7-E {} {}: missing or duplicate fact_id', 'A2'),
    ('R7-E {} {}: pair check {} is malformed (object with a string pair_id and quote required) [PARSE]', 'A2'),
    ('R7-E {} {}: pair check {} {} quote not anchored on a page witnessed by the owning run (row 37)', 'A2'),
    ('R7-E {} {}: pair check {}: {} unknown key(s) in a closed element (row 7a)', 'A2'),
    ('R7-E {} {}: pair_evidence_checks is not a list [PARSE]', 'A2'),
    ('R7-E {} {}: reading_state {} off-scale', 'A2'),
    ('R7-E {}: absences.{} GENUINELY-UNDEFINED although a witnessed fact DEFINES it', 'A2'),
    ('R7-E {}: absences.{} GENUINELY-UNDEFINED with an incomplete census ({} file(s))', 'A2'),
    ('R7-E {}: binary decision {} for {} not honoured: {}', 'A2'),
    ('R7-E {}: claim {} has no valid evidence path (claim → fact → record → witnessed bytes) [{}; candidates={}]', 'A2'),
    ('R7-E {}: file-reading record {} has a non-scalar source_id [PARSE]', 'A2'),
    ('R7-E {}: file-reading record {} is not a JSON object [PARSE]', 'A2'),
    ('R7-E {}: file-reading records ≠ exactly one per permitted file', 'A2'),
    ('R7-E {}: file-reading-records.jsonl line {}: NaN or Infinity [PARSE]', 'A2'),
    ('R7-E {}: file-reading-records.jsonl line {}: duplicate key [PARSE]', 'A2'),
    ('R7-E {}: file-reading-records.jsonl line {}: malformed JSON [PARSE]', 'A2'),
    ('R7-E {}: file-reading-records.jsonl line {}: not UTF-8 [PARSE]', 'A2'),
    ('R7-E {}: rejected_by member {} lacks WHOLE-FILE with complete witnessed coverage (row 19, INV R-2)', 'A2'),
    ('R7-E {}: {} is {} without a CONTRACT-DEVIATION escalation naming it', 'A2'),
    ('R7-E {}: {} quote for {} is not anchored on witnessed bytes', 'A2'),
    ('R7-E {}: {} requires whole-file evidence but {} is {}', 'A2'),
    ('R7-R S1', 'A2'),
    ('R7-R S1 {}: duplicate pair check for {} in {} (no last-wins)', 'A2'),
    ('R7-R S3 {}: record {}: S-id range', 'A2'),
    ('R7-R S3 {}: record {}: pointer phrase in layer A outside an anchored quote (rows 10/11)', 'A2'),
    ('R7-R S3 {}: record {}: quarantine hit', 'A2'),
    ('R7-R S3 {}: record {}: register id in layer A (full text, row 10)', 'A2'),
    ('R7-R {}', 'A2'),
    ('R7-R {}: no object in the assembled batch', 'A2'),
    ('R7-R {}: {}', 'A2'),
    ('R7-U {}: P1-gap {}: {}', 'A2'),
    ('R7-U {}: S-id at {}, which is typed NONE', 'A2'),
    ('R7-U {}: location {} matches more than one registry row', 'A2'),
    ('R7-U {}: null source at evidentiary location {}', 'A2'),
    ('R7-U {}: register {}: {}', 'A2'),
    ('R7-U {}: the Annex E EMPTY-object author_role on a label whose plan path is not EMPTY (row 34)', 'A2'),
    ('R7-U {}: untyped S-id-bearing location {} (default-deny)', 'A2'),
    ('R7-U {}: {}', 'A2'),
    ("R7-U {}: {} names {} outside the object's cited sources", 'A2'),
    ('R7-U {}: {} {} is not an own-object location', 'A2'),
    ('R7-W UNVERIFIABLE-WITNESS: the transcript archive is absent (W = U; E = U)', 'U'),
])


def _render(node, names):
    if isinstance(node, ast.Constant) and isinstance(node.value, str):
        return node.value
    if isinstance(node, ast.JoinedStr):
        out = []
        for i, v in enumerate(node.values):
            if isinstance(v, ast.Constant):
                out.append(v.value)
            elif i == 0 and isinstance(v.value, ast.Name) and v.value.id in names:
                out.append(names[v.value.id])
            else:
                out.append("{}")
        return "".join(out)
    return None


def extract_templates():
    """{template}: every string literal / f-string of the R7 verifier sources whose rendering starts with an R7 tag
    (placeholders as `{}`; a leading `{tag}` / `{where}` resolved to its R7 prefix assigned in the same function; the
    `_jl_agent` tag parameter resolved to its one call-site literal). Docstrings and bare tags are skipped."""
    found = set()
    for fn in R7_SOURCES:
        with open(os.path.join(SCRIPTS, fn), encoding="utf-8") as f:
            tree = ast.parse(f.read())
        docs = {id(s.value) for s in ast.walk(tree) if isinstance(s, ast.Expr) and isinstance(s.value, ast.Constant)}
        for scope in [n for n in ast.walk(tree) if isinstance(n, (ast.FunctionDef, ast.Module))]:
            names = {}
            for a in ast.walk(scope):
                if isinstance(a, ast.Assign) and len(a.targets) == 1 and isinstance(a.targets[0], ast.Name):
                    r = _render(a.value, {})
                    if r and r.startswith(R7_PREFIXES):
                        names[a.targets[0].id] = r
            if isinstance(scope, ast.FunctionDef) and scope.name == "_jl_agent":
                names["tag"] = "R7-E {}: file-reading-records.jsonl"
            parts = {id(v) for j in ast.walk(scope) if isinstance(j, ast.JoinedStr) for v in j.values}
            for n in ast.walk(scope):
                if id(n) in docs or id(n) in parts:
                    continue
                r = _render(n, names)
                if r and r.startswith(R7_PREFIXES) and r not in R7_PREFIXES:
                    found.add(r)
    return found


def sample(template):
    """A concrete failure string for the template (synthetic values; the EMPTY rows use the batch's EMPTY label)."""
    if template in EMPTY_LABEL_TEMPLATES:
        template = template.replace("{}", R2A.L5, 1)
    return template.replace("{}", "1")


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

    def test_the_sha256sum_check_file_lists_exactly_the_bound_table(self):
        lines = [l for l in _read(CHECKFILE).split("\n") if l]
        got = dict((p, h) for h, p in (re.fullmatch(r"([0-9a-f]{64})  (\S+)", l).groups() for l in lines))
        self.assertEqual(len(got), len(lines))
        self.assertEqual(got, bound_shas())
        r = subprocess.run(["sha256sum", "-c", "--quiet", CHECKFILE_REL], cwd=CR, capture_output=True, text=True)
        self.assertEqual(r.returncode, 0, r.stdout + r.stderr)
        self.assertIn(f"sha256sum -c {CHECKFILE_REL}", brief())

    def test_addendum_sha_is_the_v29_sha_of_the_tools(self):
        b = bound_shas()
        rel = "prompts/20260926_2400_p3b-agent-contract-r7-addendum.md"
        self.assertEqual(b[rel], PC.V29_ADDENDUM_SHA256)
        self.assertTrue(b[rel].startswith("7eba0385"))

    def test_the_tools_that_run_from_the_worktree_are_all_bound(self):
        b = bound_shas()
        for n in ("p3b_s5_r7_orchestrate.py", "p3b_s5_r7_witness.py", "p3b_s5_r7_verify.py", "p3b_s5_verify.py",
                  "p3b_read_source.py", "p3b_s5_r7_universe.py", "p3b_s5_state.py", "p3b_s5_common.py",
                  "p3b_s5_r7_counters.py", "p3b_s5_eng_guard.py"):
            self.assertIn(f"scripts/{n}", b)
        for n in ("COVERAGE.md", "R2B-HARNESS.md", "rehearsal_batch.py", "make_env.py", "precheck_v29.py",
                  "run_assemble.py", "run_verify.py", "harness_runtime.py", "dry_run.py", "parity_probe.py"):
            self.assertIn(f"audit-p3b/rehearsal/{n}", b)
        for n in ("test_p3b_s5_r7_rehearsal_batch.py", "test_p3b_s5_r7_rehearsal_harness.py"):
            self.assertIn(f"scripts/tests/{n}", b)


class BoundCommit(unittest.TestCase):
    def test_commit_exists_is_ancestor_and_is_named_by_the_commands(self):
        c = bound_commit()
        self.assertEqual(_git("cat-file", "-t", c), (0, "commit\n"))
        self.assertEqual(_git("merge-base", "--is-ancestor", c, "HEAD")[0], 0)
        t = brief()
        self.assertEqual(set(re.findall(r"--commit ([0-9a-f]{40})", t)), {c})
        self.assertEqual(set(re.findall(r"e\['branch_commit'\]=='([0-9a-f]{40})'", t)), {c})
        self.assertEqual(set(re.findall(r"--is-ancestor ([0-9a-f]{40}) HEAD", t)), {c})

    def test_the_environment_copy_equals_the_bound_commit_and_other_drift_is_bound_by_bytes(self):
        c = bound_commit()
        rc, out = _git("diff", "--name-only", "--relative", c, "--", *TOOL_PATHS)
        self.assertEqual(rc, 0)
        rc2, unt = _git("ls-files", "--others", "--exclude-standard", "--", *TOOL_PATHS)
        self.assertEqual(rc2, 0)
        changed = {p for p in (out + unt).split("\n") if p.strip() and "__pycache__" not in p}
        copied = sorted(p for p in changed if p.startswith("prompts/") or re.fullmatch(r"scripts/[^/]+\.py", p))
        self.assertEqual(copied, [], "a file make_env copies differs from the bound commit: re-freeze the brief")
        allowed = {BRIEF_REL, TEST_REL, CHECKFILE_REL, FIRST_MESSAGE_REL} | set(bound_shas())
        drift = sorted(p for p in changed if p not in allowed and not p.startswith("audit-p3b/rehearsal/run-"))
        self.assertEqual(drift, [], "a tool path differs from the bound commit and is not bound by bytes")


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
        self.assertEqual(R2A.cause_class(W5_HASH_S), "S")

    def test_every_listed_x_token_has_an_x_template_or_is_declared_non_verifier(self):
        listed = set(_bullets(_block(brief(), "X-CODE-SET")))
        self.assertTrue(NOT_VERIFIER_STRINGS <= listed)
        xt = [t for t, c in EXPECTED.items() if c == "X"]
        for tok in sorted(listed - NOT_VERIFIER_STRINGS):
            stem = tok.replace(" …", "").replace(" <run>:", " {}:")
            if not stem.startswith("R7-"):
                stem = "R7-W " + stem
            with self.subTest(tok=tok):
                self.assertTrue(any(t.startswith(stem) for t in xt), tok)

    def test_brief_names_the_precedence_and_fail_closed_rule(self):
        t = brief()
        self.assertIn("**S > D > H > X > A1 > A2**", t)
        self.assertIn("is **D** (fail closed)", t)
        self.assertIn("G4 may still fail on A", t)


class CauseClassCoverage(unittest.TestCase):
    """B1: the frozen mapping (+ §2.8b) applied to every failure-string template the R7 code can emit."""

    def test_the_expected_table_covers_exactly_the_emitted_templates(self):
        found = extract_templates() - NOT_FAILURE
        self.assertGreater(len(found), 150)
        self.assertEqual(sorted(found - set(EXPECTED)), [], "a new R7 failure string has no pre-registered class")
        self.assertEqual(sorted(set(EXPECTED) - found), [], "EXPECTED lists a template the code no longer emits")
        self.assertTrue(set(EXPECTED.values()) <= {"S", "D", "X", "A1", "A2", "U"})

    def test_the_r2a_helper_gives_every_template_its_mapping_class(self):
        for t, cls in sorted(EXPECTED.items()):
            with self.subTest(t=t):
                self.assertEqual(R2A.cause_class(sample(t)), cls, sample(t))
        for s, cls in EXTRA_SAMPLES:
            self.assertEqual(R2A.cause_class(s), cls, s)

    def test_double_dispatch_is_a1_not_d(self):
        s = "R7-W W2 OB9100-R7-L01: 2 dispatches with tool effects for one run (run FAILED)"
        self.assertEqual(R2A.cause_class(s), "A1")

    def test_unverifiable_witness_is_u_and_only_alone(self):
        u = "R7-W UNVERIFIABLE-WITNESS: the transcript archive is absent (W = U; E = U)"
        self.assertEqual(R2A.cause_class(u), "U")
        self.assertEqual(R2A.batch_class([u]), "U")
        self.assertEqual(R2A.batch_class([u, "R7-E OB9100-R7-L01: file-reading records ≠ exactly one per permitted "
                                              "file"]), "A2")

    def test_d_by_rule_list_in_the_brief_equals_the_unregistered_templates(self):
        listed = set(_bullets(_block(brief(), "D-BY-RULE")))
        self.assertEqual(listed, D_BY_RULE)
        self.assertTrue(all(EXPECTED[t] == "D" for t in D_BY_RULE))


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


class Procedure(unittest.TestCase):
    """B2 / M1 / M2 / M5: the operator procedure carries the integrity, isolation and re-entry rules."""

    def test_step_0a_and_step_1_verify_the_worktree_bytes(self):
        t = brief()
        c1 = _read(os.path.join(R5, "steps", "C1.sh"))      # r5: step 1 is `bash r5/steps/C1.sh`
        for step, text in (("| 0a |", next(l for l in t.split("\n") if l.startswith("| 0a |"))), ("C1.sh", c1)):
            with self.subTest(step=step):
                self.assertIn("status --porcelain", text)
                self.assertIn("--is-ancestor", text)
                self.assertIn(f"sha256sum -c", text)
                self.assertIn(os.path.basename(CHECKFILE_REL), text)
        self.assertIn("**Worktree integrity (B2).**", t)
        self.assertIn("- **Integrity:** step 0a or step 1 does not print `INTEGRITY-OK`", t)

    def test_every_git_status_uses_no_optional_locks(self):
        """Re-check N1: a `git status` of PROD or W must not refresh the index (no write to that .git)."""
        uses = re.findall(r"git((?: [^ |;)`]+)*?) status --porcelain", brief())
        self.assertGreaterEqual(len(uses), 6)
        for u in uses:
            self.assertTrue(u.startswith(" --no-optional-locks"), u)

    def test_prompts_are_sent_verbatim_with_nothing_added(self):
        self.assertIn("send the emitted prompt file verbatim; add nothing (it already starts with the binding line)",
                      brief())

    def test_the_environment_target_is_outside_the_personal_directory(self):
        t = brief()
        targets = set(re.findall(r"`(/home/[^`]*s5-rehearsal[^`]*)`", t))
        self.assertTrue(targets)
        for p in targets:
            self.assertFalse(p == PERSONAL or p.startswith(PERSONAL + "/"), p)
        self.assertEqual(ME.PERSONAL_ROOT, PERSONAL)

    def test_proposals_for_g2_are_labelled(self):
        t = brief()
        self.assertGreaterEqual(t.count("(proposal for G2)"), 4)
        self.assertIn("## 10. Proposals for G2", t)


class RepairR4(unittest.TestCase):
    """The r4 design-repair round after the FAILED run-1 (evaluation obs. 1, 2, 5; deviations 1, 7, 8)."""

    def test_r3_brief_is_byte_unchanged(self):
        self.assertEqual(_sha(os.path.join(CR, R3_BRIEF_REL)), R3_BRIEF_SHA)

    def test_a1_assembly_block_restates_the_frozen_a1_row(self):
        """R3 / obs. 1: the brief restates the A1 row's assembly causes verbatim from EG6-SPEC-A-v2 §3."""
        sec = _read(EG6).split("**[D] Mechanical mapping**", 1)[1].split("**Residual non-mechanical cases**", 1)[0]
        a1 = [l for l in sec.split("\n") if l.startswith("|") and l.rstrip().endswith("| **A1** |")]
        self.assertEqual(len(a1), 1)
        cause = "`ASSEMBLY-REFUSED` with an agent-record cause (R2–R4, R3′, R11)"
        self.assertIn(cause, a1[0])
        self.assertIn(f"- {cause} → **A1**", _block(brief(), "A1-ASSEMBLY"))

    def test_section_6_has_the_pre_verify_a1_row(self):
        """R3 / obs. 2: the row states class, terminal failure, no automatic retry, a new G2 act and fresh namespaces."""
        row = next(l for l in brief().split("\n") if l.startswith("| **A1 assembly refusal before verify**"))
        for s in ("**Class A1.**", "permanently FAILED", "**No automatic retry**", "**new G2 act**",
                  "fresh rehearsal id, fresh BASE and T, a fresh session and a fresh evidence directory"):
            self.assertIn(s, row)

    def test_gitnew_probe_in_c3_and_c5c_and_a_stop_rule(self):
        """R4 / obs. 5: the probes count files under PROD/.git (W's worktree metadata) written after ENV.json."""
        t = brief()
        probe = "gitnew=$(find $P/.git -newer $T/ENV.json -type f 2>/dev/null | wc -l)"
        for cid in ("C3", "C5c"):                         # r5: the commands live in the bound step scripts
            with self.subTest(cmd=cid):
                self.assertIn(probe, _read(os.path.join(R5, "steps", cid + ".sh")))
        self.assertIn("`misroute=0 gitnew=0 wdirty=0 prodnew=0 refused=0`", t)
        self.assertIn("- a C3 or C5c `gitnew` > 0", t)
        self.assertIn("**do not prove complete isolation**", t)

    def test_hand_off_and_no_search_rules(self):
        """N1 / deviations 1, 7, 8: no search for the brief, no git beyond the literal commands."""
        t = brief()
        self.assertIn("It never searches for the brief.", t)
        self.assertIn("- **Hand-off (r4 N1):**", t)
        self.assertIn("The session runs no `git` command and no filesystem search", t)   # r5 wording (deny list)

    def test_new_run_identity_and_evidence_namespace(self):
        t = brief()
        self.assertNotIn("s5-rehearsal/OB9100-r1/env", t)
        self.assertNotIn("s5-rehearsal/OB9100-r2/env", t)
        self.assertIn("/roshyara/s5-rehearsal/OB9100-r3/env", t)
        self.assertIn("audit-p3b/rehearsal/run-3/", t)


class RepairR5(unittest.TestCase):
    """The r5 operational repair after the FAILED run-2 (evaluation causes 1 and 2; deviations (a), (c), (d), (e))."""

    @classmethod
    def setUpClass(cls):
        sys.path.insert(0, R5)
        import gen_steps
        import r5_tools
        cls.G, cls.T5 = gen_steps, r5_tools
        cls.settings = __import__("json").loads(_read(os.path.join(R5, "OPERATOR-SETTINGS.json")))

    def test_r3_and_r4_briefs_are_byte_unchanged(self):
        self.assertEqual(_sha(os.path.join(CR, R3_BRIEF_REL)), R3_BRIEF_SHA)
        self.assertEqual(_sha(os.path.join(CR, R4_BRIEF_REL)), R4_BRIEF_SHA)

    def test_step_scripts_and_settings_regenerate_byte_for_byte(self):
        r = subprocess.run([sys.executable, "-B", os.path.join(R5, "gen_steps.py"), "--check"], capture_output=True,
                           text=True)
        self.assertEqual((r.returncode, r.stdout.strip()), (0, "OK"), r.stdout + r.stderr)

    def test_step_bodies_are_the_r4_commands_with_only_the_declared_substitutions(self):
        r4 = self.G.r4_commands()
        for cid in self.G.SCRIPT_IDS:
            body = _read(os.path.join(R5, "steps", cid + ".sh")).split("\n", 3)[3].rstrip("\n").split("\n")[-1]
            back = (body.replace("s5-rehearsal/OB9100-r3", "s5-rehearsal/OB9100-r2").replace(self.G.MODEL, "<M>")
                    .replace("REHEARSAL-BOUND-r5.sha256", "REHEARSAL-BOUND-r4.sha256").replace(self.G.SD, "<SD>")
                    .replace("<SD>.jsonl", "<S>").replace('N="$1";', "N=snap-1;"))
            with self.subTest(step=cid):
                self.assertEqual(back, r4[cid])

    def test_annex_s_equals_the_step_scripts(self):
        ann = _block(brief(), "STEP-SCRIPTS")
        for cid, text in self.G.scripts().items():
            with self.subTest(step=cid):
                self.assertIn(f"**{cid}.sh**\n```\n" + text.split("\n", 3)[3].rstrip("\n") + "\n```", ann)

    def test_every_bash_step_of_the_table_is_allowed_and_every_allowed_step_is_in_the_brief(self):
        t = brief()
        # stand-alone steps and the step script inside the M6 marker command
        table = set(re.findall(r"(bash " + re.escape(self.G.STEPS) + r"/[A-Za-z0-9]+\.sh(?: snap-[12]b?)?)(?=`)", t))
        table |= {f"bash {self.G.STEPS}/C7.sh {n}" for n in ("snap-1b", "snap-2b") if f"`{n}`" in t}
        allowed = {r[5:-1] for r in self.settings["permissions"]["allow"] if r.startswith("Bash(bash ")}
        self.assertEqual(table, allowed)
        self.assertIn(f"Bash(bash {self.G.STEPS}/M6.sh)", self.settings["permissions"]["allow"])

    def test_deny_list_blocks_git_search_and_decoration(self):
        deny = set(self.settings["permissions"]["deny"])
        for c in ("git", "find", "ls", "cat", "grep", "locate", "date", "echo", "printf"):
            with self.subTest(cmd=c):
                self.assertIn(f"Bash({c} *)", deny)
        self.assertEqual(self.settings.get("env"), {"GIT_OPTIONAL_LOCKS": "0"})

    def test_launcher_runs_the_literal_steps_0a_and_0_and_the_declared_invocation(self):
        t, launcher = brief(), _read(os.path.join(R5, "launch_rehearsal.sh"))
        for step in ("| 0a |", "| 0 |"):
            row = next(l for l in t.split("\n") if l.startswith(step))
            cmd = re.search(r"\| `(python3 -B .*?)` \|", row).group(1)
            with self.subTest(step=step):
                self.assertIn("\n" + cmd + " || {", launcher)
        inv = ('exec claude --safe-mode --model claude-opus-5-5 --permission-mode dontAsk --settings "$SETTINGS" '
               '--session-id "$SID" "$(cat "$FM")"')
        self.assertIn(inv, launcher)
        self.assertIn(f"SID={self.G.OPERATOR_SESSION_ID}", launcher)
        self.assertIn(f"--session-id {self.G.OPERATOR_SESSION_ID}", t)
        self.assertIn("--safe-mode --model claude-opus-5-5 --permission-mode dontAsk", t)

    def test_c2_tests_the_fixed_transcript(self):
        c2 = _read(os.path.join(R5, "steps", "C2.sh"))
        self.assertIn(f"test -f {self.G.S} ", c2)
        self.assertNotIn("ls -t", c2)

    def test_probe_result_passes_for_the_current_settings(self):
        res = __import__("json").loads(_read(os.path.join(R5, "PROBE-RESULT.txt")))
        self.assertEqual(res["result"], "PASS")
        self.assertEqual(res["settings_sha256"], _sha(os.path.join(R5, "OPERATOR-SETTINGS.json")))
        self.assertEqual((res["expected_allowed_but_denied"], res["expected_denied_but_not_denied"]), ([], []))

    def test_r5_package_names_no_run2_or_run1_environment(self):
        for name in sorted(os.listdir(R5)) + ["steps/" + n for n in sorted(os.listdir(os.path.join(R5, "steps")))]:
            p = os.path.join(R5, name)
            if os.path.isfile(p) and name not in ("RUN3-EVALUATOR-PROMPT.md", "PROBE-RESULT.txt"):
                with self.subTest(file=name):
                    self.assertNotIn("OB9100-r2/env", _read(p))
                    self.assertNotIn("OB9100-r1/env", _read(p))

    def test_transcript_tools_refuse_ambiguity(self):
        import json as _j
        import tempfile
        d = tempfile.mkdtemp()

        def tr(*texts):
            p = os.path.join(d, f"t{len(os.listdir(d))}.jsonl")
            with open(p, "w", encoding="utf-8") as f:
                for i, x in enumerate(texts):
                    f.write(_j.dumps({"type": "assistant", "timestamp": f"2026-10-08T00:00:0{i}Z",
                                      "message": {"content": [{"type": "text", "text": x}]}}) + "\n")
            return p
        stop = self.T5.OPERATOR_STOP
        self.assertEqual(self.T5.operator_output(tr("a", f"report\n{stop}.\n")), f"report\n{stop}.")
        for bad in (tr("a", "b"), tr(f"x {stop}", f"y {stop}")):
            with self.assertRaises(self.T5.Refused):
                self.T5.operator_output(bad)
        with self.assertRaises(self.T5.Refused):
            self.T5.evaluator_message("{{BRIEF_SHA}} {{BRIEF_SHA}} {{FM_SHA}} {{OPERATOR_OUTPUT}}", "o", "b", "f")
        prompt = _read(os.path.join(R5, "RUN3-EVALUATOR-PROMPT.md"))
        msg = self.T5.evaluator_message(prompt, "OP", "BRIEF", "FM")
        self.assertNotIn("{{BRIEF_SHA}}", msg)
        self.assertNotIn("{{OPERATOR_OUTPUT}}", msg)


if __name__ == "__main__":
    unittest.main()
