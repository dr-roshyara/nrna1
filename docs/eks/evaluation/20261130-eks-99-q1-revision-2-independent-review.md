# EKS-99 Q1 decision document revision 2 (101fa8479) — independent review

- **Reviewer:** independent read-only agent (kos-theory-reviewer), fresh context, no file changes
- **Recorded:** verbatim; sha256 of the body below the rule: `33a42c3757f13237bc8dfb3b92443a2c2cc1ea66d4979686dd849e8276bfca81`
- **Verdict:** ACCEPT WITH CHANGES (F-1 to F-11: 9 resolved, F-1 resolved for the pilot with a residue in D-Q1-1, F-2 partly resolved; new: 2 MAJOR N-1, N-2; 4 MINOR N-3 to N-6)

---

## Verdict: ACCEPT WITH CHANGES

I reviewed revision 2 (`docs/eks/architecture/brainstorming/20261130-2254-eks-99-q1-decision-document-revision-2-cap03-knowledge-curation.md`, commit 101fa8479) read-only. I changed no files.

Nine of the eleven findings are resolved. F-1 is resolved for the pilot, but some of it is left over in D-Q1-1. F-2 is only partly resolved. No finding was silently waived. Two new MAJOR findings need short text changes before the Principal decides. Neither one needs a redesign.

## Status of F-1 to F-11

| F | Status | Evidence |
|---|---|---|
| F-1 | **Resolved for the pilot, with some left in D-Q1-1 (N-2)** | AC-1 (rev 2 l.318–322) and §15.4 (l.199–203) leave out package-level `authority`, the `approval` reference and a named maintainer, matching revision 3 §6 (proposal l.265–282). Revision 3 §6 also classes "Consumer output: notices and warnings" as an engine contract change, and E-8 (l.30) leaves that row out. §17 (l.242) implicitly relies on it (see N-1). |
| F-2 | **Partly resolved** | The end state is now "reviewed + display-only act" (§12 l.144–147, AC-3 l.324). But the approval-record designation is only quoted from a draft that "enacts nothing" (review l.178, l.195), and §19.2 (l.268) makes the designation Path B only, while Path A uses the ARB rulings log anyway (N-1). |
| F-3 | **Resolved. The withdrawal is correct.** | S2's authority-conflict policy (S2 l.118–121) says a contested authority "does not by itself disqualify a decision from being critical". The Membership pilot draws critical items from the same PROPOSED record (pilot l.130, l.136, l.150, the K-1 conflict at l.492–498; record l.3). Keeping revision 1's rule would have contradicted the accepted contract. K-1 is now recorded (E-9, D-Q1-7). The "162" figure is gone. One gap remains (N-3). |
| F-4 | **Resolved. The author's discrepancy is correct.** | `knowledge-lint.php` l.368–378 (registers ids, overwrites, no duplicate check) and l.563–571. `knowledge-graph.php` l.60–67: a `global` node, and `includes` edges are drawn when a package has them. The prior review's "draws no edges" applies only to S2 packages, which have no `includes`. |
| F-5 | Resolved | §16 l.223–235. The README is `status: approved, authority: authoritative` (README frontmatter). OWNERS l.37. |
| F-6 | **Resolved** | §12 l.140–143 now names the deviation, its owner (Knowledge Manager, OWNERS l.10) and the fallback if PD-2 is not ratified. The author is right that PD-2 (proposal l.289–302) maps the §4 gates, while the selection review attaches to the §3 `reviewed` guard (lifecycle l.63). One wording issue remains (N-5). |
| F-7 | **Resolved. The 12-row count is correct.** | OWNERS l.17–30 has 14 rows: 2 assigned, 12 "(to assign)". `bounded-contexts.yaml` has 15 product contexts, so by context 13 are unassigned. The prior review's "13 of 14" mixed the two counts. Trigger (e) is grounded in EKS-117 l.29–30. |
| F-8 | Resolved | §7.3 l.77; §18 l.249–261; ID-2 at proposal l.330. |
| F-9 | **Resolved. 7–14% is correct.** | PBDIGIT-209 review l.75 (strict), l.80 (13 of 16), l.82 (reconciliation); pilot summary l.25. |
| F-10 | Resolved | EKS-110 l.18–22; rev 2 l.125 labels its claim [I]. |
| F-11 | Resolved | R-101 is at ARB log l.87. The backlog wording is updated (EKS-99 l.9). O-3 now covers an agent as peer reviewer. |

## New findings

**N-1 (MAJOR): under Path A, nothing designates the act record, and no defined mechanism displays the act.**
- **Evidence (designation):** §8.5, §12, §15.7 and AC-3 all use the ARB rulings log. But §19.2 (l.268) lists "the approval-record designation" under Path B only. Revision 3 §5.3 (l.237) says "The Principal designates the record(s)". §12 l.145 says the draft "designates" the log, which presents a draft that enacts nothing as if it had been decided. No D-Q1 row contains the designation.
- **Evidence (display):** §12 l.147 says the briefing "may show the claimed status and act reference". Under strict S2 v1 there is no `approval` field, because that is a v1.x amendment. The Markdown renderer (`adapters/briefing_output.py` l.175–178) prints only the free-text package `status` and the fixed notices. So the §17 mitigation ("the act and briefing say 'display-only, not verified'") needs either the notices change (PD-7/ID-1, which is software) or a convention.
- **Required change:**
  - Put "the ARB rulings log as the record for the display-only act" explicitly inside D-Q1-6 Path A, and fix §19.2.
  - State how the act is shown without software. One option is a stated convention inside the free-text `status` (the parser requires `status`; `domain/briefing.py` l.358). The other is to drop "display" and leave the act in the log only.
  - Add the PD-7 row to E-8.

**N-2 (MAJOR): the D-Q1-1 recommendation is not separable from D-Q1-6.**
- **Evidence:** D-Q1-1 (l.308) recommends ratifying "PD-2, PD-3 and PD-8 as direction, PD-10 as an integrity-only control" while deferring "the parts that need ID-12". But revision 3 classifies PD-3 (named owner via OWNERS) as a v2 pull-forward that "needs explicit acceptance" (proposal §6 row). Its decision table also ties PD-10 entirely to the §6 amendments (proposal l.433: "§6 amendments | accept / reject (ID-12) | PD-1, PD-6, PD-10"). So the deferral would empty PD-3 and PD-10. "As direction" is not defined anywhere.
- **Required change:**
  - Define what "ratify as direction" confers.
  - Either move PD-3 and PD-10 into the deferred set, or state that ratifying them pre-commits the direction of Path B, so that D-Q1-1 and D-Q1-6 can be decided independently.

**N-3 (MINOR): K-1 carriage falls short of M-6 and is invisible in the Markdown briefing.**
- **Evidence:** D-Q1-7 recommends carrying K-1 "under M-6". M-6 (proposal l.380) requires "both readings, the critical set under each, a notice in every briefing". §13A and AC-1 require only `criticality_depends_on`, and the Markdown renderer does not print that field (`briefing_output.py` l.175–211, JSON only). The Membership pilot also lists K-1 in `conflicts[]` (pilot l.492–498), which the renderer does print. S2 l.118 requires the conflict to be surfaced.
- **Required change:** AC-1 and §13A should require K-1 in `conflicts[]` as well, and should either require the Reading-B critical set or state that the pilot adopts M-6 without the notice.

**N-4 (MINOR): the reading of element 10 and O-2's options.**
- **Evidence:** §15.4 says "owner = the product, plus the steward role if any (element 10, Option A)". But S2 l.87 says "(Option A: none)", and the pilot reads it as "no named maintainer" (pilot l.136). One of O-2's options, "an OWNERS row (ID-9)", is the OWNERS scope extension that revision 3 ties to PD-3, which is a pull-forward. The status line (l.6) says the document makes no OWNERS change.
- **Required change:**
  - Word it as "owner = the product; Option A: no steward or named maintainer".
  - Say that the O-2 person is recorded in the pilot plan, not in the package.
  - Mark the ID-9 option as a separate governance act.

**N-5 (MINOR): the lifecycle deviation sits awkwardly with the exclusions.**
- **Evidence:** §12 calls the selection review "a deviation from the lifecycle as written", yet l.6 and AC-7 claim "no lifecycle change". D-Q1-4's "adopt" option, which goes beyond the pilot, would be a lifecycle change, and the commission excludes those.
- **Required change:** limit D-Q1-4 to "pilot-only (a pilot-plan review condition; lifecycle.md unchanged) / reject". Note "adopt" as outside this commission.

**N-6 (MINOR): small accuracy and coverage gaps.**
- E-3/§3 l.17: the "S-5 Organisation run" refusal is labelled [V] with no file cited. The nearest evidence is PBDIGIT-434 l.12.
- The revision 2 filename stamp (2254) sorts before revision 1's (2359).
- AC-4 and AC-5 need a real Organisation task with an implementer's needs log. State that this task is a separately authorised product story, given §15.12's "no product implementation".
- If the pilot delivers, the L1 text in `.claude/CLAUDE.md` ("The only package today is … Membership") becomes stale. Record this as a consequence; it is not acted on here.

## Pilot achievability (Task 4)
The pilot can be achieved without PD-10 or any software, provided N-1 and N-3 are fixed:
- The parser accepts any package that has the required fields, and `status` is free text (`domain/briefing.py` l.344–365). So a package can carry `status: reviewed`. A package-level `status` is the existing engine contract (proposal §6).
- Lint and the graph will tolerate an S2 package under L-PORTAL. Lint is warn-only.
- AC-1 to AC-7 depend only on Principal and governance acts: O-2, O-3, D-Q1-2 (plus the README re-approval under L-PORTAL), D-Q1-4, D-Q1-6 and the act-record designation.

## What is sound
- The main contract move is right. Path A really does remove every amendment and pull-forward from the pilot: package `authority`, `approval`, the full-hash rule, a named maintainer, freshness and `.yaml`-required. The only exception is the implicit reliance on notices (N-1).
- The F-3 withdrawal is better than either of the review's literal options, and S2 l.118–121 supports it directly.
- E-10 has been rewritten accurately from the code, and the L-PORTAL consequences (i)–(v) are correct and complete.
- The triggers are now pilot-scoped and have human owners, (e) no longer infers absence, and (a) and (c) are not adopted.
- The decision rows are presented as separate. Apart from N-1 and N-2, no open Principal decision is presented as already made, and every [R] is labelled.
- The exclusions (§20) and evidence limits are honest. Annex A states openly where the corrections depart from the prior review's literal options.

**Readiness:** the document is ready for a Principal decision once N-1 and N-2 are corrected. Those two are text changes; no further review round is needed for the MINOR findings.
