# C4 re-check (69cd31aae; addendum sha f84c87c6... = ADDENDUM_SHA256)
VERDICT: PASS-WITH-MINOR-FIX. Tests: annex_clauses + reachability + annex -> Ran 69, OK (471 s). No MATERIAL left; 4 MINOR below.

## (1) Prior findings
- MATERIAL 1: CLOSED. audit rows 225-231 split type_status / mathematical_status per clause; the CLOSED, NOT-APPLICABLE and INCONSISTENT clauses are "no - audit criterion (s21)" with a probe showing BATCH-PASS on a violating record (honest). 49 rows are now `partial`; counts 623 clauses = 459 yes / 22 audit / 43 PENDING / 99 descriptive.
- MINOR 2 (OPEN-11): CLOSED (addendum l.694 "resolved by C2; clause level C4").
- MINOR 3 (T45/T74 in Changed): CLOSED per the instruction (T45 l.1116, T74 l.1145 present; l.1240 Changed row extended).
- MINOR 4 (annex_guard sha): CLOSED. orchestrate.py:224-243 now refuses on sha != ADDENDUM_SHA256 after the marker/heading check. (orchestrate:686 still ignores the violation list - pre-existing, now unreachable because prepare is guarded.)

## (2) Samples (seed 11; 20 of 458 "yes", 15 of 99 "descriptive")
- 20/20 "yes" verdicts correct as to a code site and probe (e.g. checklist_examined 1..23 verify.py:633-635; layer-A pointer phrases re.I reconstruction.py:40; edge_class derivation reconstruction.py:282-299; sources subset of verified cited sources universe.py:759-764; run_id G-07).
- 15/15 descriptive correct: definitions, permissions, pointers, status statements, "No minimum length" (absence of a rule; P-15 proposal), "Not a precedence input" (by construction). None states a checkable obligation.
- MINOR A: clause "No file marked FIREWALL-LIMITED in the slice may be cited" is `yes`, but the audit itself notes the code reads the mark from the 02-FILES discovery rows (verify.py:437 files_meta), not from the slice - the annex rule text is inaccurate. Fix the wording ("in the discovery rows / files_meta"); the check is enforced.

## (3) Classification inconsistencies
- MINOR B: "never a line number" is PENDING for census_reading_disagreements[*].anchor and supplied_by.anchor, but "audit criterion" for REG supporting_evidence anchor and GAP anchor: same rule, two classes. A "no line number" test is mechanical (pattern on the anchor string) - classify all four as PENDING.
- MINOR C: "NOT-APPLICABLE only with a reason" is mechanically checkable in part (a status_basis entry with a non-empty rule_or_reasoning for the field) and the audit shows status_basis presence itself is PENDING; classing it "audit criterion" understates it. Re-class: presence of the reason entry = PENDING; adequacy = audit criterion. Same for "CLOSED needs a cited row" (cited sources non-empty = mechanical; "complete type signature" = audit). INCONSISTENT "two quoted statements" is mechanically checkable as >= 2 quotes in status_basis sources - PENDING.
- Other audit-criterion clauses (heading/section-anchor naming, justification adequacy, edge states-the-dependency, anti_projection answers the rev3 question, reasoning step) are semantic; classification right.

## (4) Security-relevant PENDING clauses (list) and timing
1. CALLS (SEAL) unchecked part: a corpus path in Write content / Write path / another tool input. Mitigated: Write path outside the permitted set is W8; other tools (Grep, Glob, web, Agent) are W8; Bash and Read paths are SEAL-checked; hold-out ids and label names are strict everywhere. A corpus path string inside Write content leaks no bytes. -> may stay for G3.
2. ALL (S-id ranges) `\u` decoding: a literal backslash-u2013 between two S-ids evades SID_RANGE (re-escaped by json.dumps, reconstruction.py:240). It is an agent-output hygiene rule, evasion needs the agent to emit a literal backslash sequence; no corpus leak or blindness breach. -> G3, but cheap; build before the rehearsal if the rehearsal is meant to certify range-freedom.
3. CALLS (hub reads) step-10 read of a non-hit file passes (verify.py:976-978 checks s10 & stage2_files only): reading discipline, report-only impact on hub labels. -> G3.
4. model_id same on every record (integrity, low), BINARY-DECIDED all FALSE-HIT, supplied_by null unless FOUND, CONTESTED d4 sources PRIMARY (G-08): correctness, not security. -> G3.
No PENDING clause must be built before a NON-COUNTING rehearsal; none weakens W8/seal/blindness. The `\u` range hole is the only one I would fix early (small).

## (5) Builder judgement calls
- FIREWALL-LIMITED source: acceptable; enforced, wording defect only (MINOR A).
- RI-1b "Hub runs display every line of R(run)" as audit criterion: ACCEPT. Frozen v2.8 s5.9a/orchestrate.py:824 makes R(run) coverage report-only and "never raises on NOT-COVERED"; making it a predicate would be a new obligation beyond G-LOG-0110/0111. Keep, labelled.
- T99/T100 skippable: MINOR D. They exist (inv_lex:285,291) but the class carries @skipIf when the v2.3 addendum is not recoverable from git (inv_lex:70). The reachability xref resolves by name, so a skip would count as covered. Make the xref fail (or record) when the referenced test is skipped, or run the check at G3 in a clone with git history and require 0 skips.
