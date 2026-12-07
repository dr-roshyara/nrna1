# EKS-118 G-3 Draft 5 — Curator factual check

> **Curator factual check — interested-party verification; not independent review or approval.**

| | |
|---|---|
| **Checked** | `docs/eks/architecture/brainstorming/20261207_1618_g3_design_commission_draft5.md` — ChatGPT's Draft 5, recorded verbatim (from its heading to "**End of Draft 5**"; ChatGPT's surrounding conversation and its trailing recording instruction are not part of the commission and are not recorded). |
| **Recording authority** | the Principal, 2026-12-07: "Record, then ChatGPT fixes (Recommended)": record now as an audit trail (approval to record, not to authorise); ChatGPT then writes Draft 5.1 against this matrix. |
| **Against** | decision record `a8b89af7b` (§1, §5); governing review `eff392878` (C-1…C-16); fact pack `8fd9a22b4` + correction `97fdd941a`; Draft 4 baseline `d420ba36e` (sha256 `811608ee…fd92`, re-verified unchanged at HEAD). |
| **Author** | the EKS session (the curator), an interested party. No verdict is given; nothing here edits Draft 5. |

## 1. Six decisions (record §1)
| Decision | Result | Evidence in Draft 5 | Defect |
|---|---|---|---|
| G3-Q1 Task-ranked, nothing dropped | **PARTIAL** | §3.4, §4.1 (ranking, nothing dropped, ID visibility) | **"An ADR first, before any test or code" is absent**; Draft 4's deliverable 1 (the ADR) has no counterpart in §10. |
| G3-Q2 Three categories | PASS (wording gap under C-2) | §3.1–3.3 | see C-2 |
| G3-Q3 Path cited; hash pinned by tool | PASS (wording gap under C-11) | §4.2 | see C-11 |
| G3-Q4 Reviewed Membership package | PASS | §7.2 | — |
| Authorship | PASS | §8.1 | §8.1 "may prepare design material when separately authorised" touches Q-1 (who executes); it should not pre-empt it |
| Measurement | PASS | §6.1, §6.3, §6.4 | — |

## 2. Six §5 clarifications
| # | Result | Evidence | Defect |
|---|---|---|---|
| (1) Q1 dispositions | **FAIL** | none | the four dispositions (*full content · ID only · selected reference · excluded with recorded reason*), "every package item receives exactly one disposition", and the ADR's scope (relevance without free text, tie-breaking, by-reference, verification references, unresolved/conflicting/unavailable items) are absent; §4.1 covers part of the last list |
| (2) Q3 terminology | PASS | §4.2 | — |
| (3) Q2 authority | PASS | §3.2–3.3 | — |
| (4) Q4 scope of the choice | PASS | §7.2 last paragraph | — |
| (5) Measurement specification | PASS | §5.5, §6.3, §6.4 | "fixed before the first task" is stated for the rule (§4.3) and protocol (§5.5), not "by the Principal's acceptance at a recorded commit" (C-5) |
| (6) "Not authorised" does not cancel earlier acts | PASS | §5.6 | — |

## 3. Corrections C-1…C-16 (governing review §8)
| C | Requirement (short) | Result | Evidence / defect |
|---|---|---|---|
| C-1 | criticality incl. `criticality_depends_on` read unchanged; conditional/unresolved = critical; define by-reference vs selected reference; deliverable 2 = proposal to PKS owner | **PARTIAL** | §3.4 "may not reclassify"; **absent:** `criticality_depends_on`, conditional = critical, the two terms; no PKS-scope deliverable in §10 |
| C-2 | "never enters the package"; mixed rows | **FAIL** | §3.3 says "must not be inferred"; "never enters the package" not stated; mixed rows not treated |
| C-3 | name the executor (Principal) | PASS (as open Q-1) | §12 Q-1 |
| C-4 | freeze selection/ranking **and package-scope** rule; change starts a new series | PARTIAL | §4.3 freezes the selection rule; package-scope rule freeze not stated (package *version* recorded only) |
| C-5 | protocol fixed by Principal acceptance at a recorded commit | PARTIAL | §5.5 "before any validation task"; Principal acceptance at a commit absent; open choices are in Q-2 |
| C-6 | one primary outcome; separation descriptive; delivered arm and scoring of counterfactual arms | PARTIAL | §6.2, §6.3, DQ-8.1 PASS; delivered arm / counterfactual scoring absent |
| C-7 | who supplies each structured input; no item-level need forecast | PARTIAL | §5.2 "inputs and their authoritative sources"; supplier not required; need forecast not excluded |
| C-8 | required future gates; non-curator commissions; E-8 R2/R4 for future roles | PASS | §7.2, §8.1, §8.2 |
| C-9 | §5 point 6 | PASS | §5.6 |
| C-10 | write exceptions, branch/push, g3 adoption (Principal) | PASS (as open Q-5/DQ-8.4) | §9.3; branch not mentioned |
| C-11 | return-to-Principal clause; DQ-3 report-only; "Code and records"; which commit pinned; "independently" qualified | **PARTIAL** | report-only and "fresh session is not independence" PASS (§3.3, §4.4, §8.2); **absent:** return-to-Principal clause; "Code and records" (§4.2 says "Authors and task owners"); which commit is pinned and why |
| C-12 | cite committed draft | PASS | header cites `d420ba36e` |
| C-13 | granularity, eligibility fixed in advance; no splitting; time to six | PASS | §7.4, §7.5, DQ-8.2 |
| C-14 | per candidate: who keeps needs log, runs briefing; charter amendment needed | PARTIAL | Q-4 PASS; per-candidate roles not required in §7 |
| C-15 | D-411 (amended by D-423), D-442, D-491; unauthorised slices listed as such | PARTIAL | §7.3 has D-504/D-491 correctly; D-411, D-423, D-442 not cited |
| C-16 | implementation proposal only an outline after ADR | PASS (by omission) | no implementation proposal; §11 excludes implementation |

## 4. Facts checked against the repository
| Statement in Draft 5 | Result | Evidence |
|---|---|---|
| §1 E-6: 30 critical items, 29 needs, 14 in / 15 out, strict 2/14 (14.3 %), generous 3/14 (21.4 %) | PASS | E-6 report l.23, l.123–124 |
| §1 E-8: 40 rows, 81/81 verbatim, 40/40 authority texts | PASS | E-8 l.18, l.84 |
| §2.1 `--path`, `--refs`, `--task`, whole package | PASS | diagnosis §1; `briefing.py` l.1–7, 433–516 |
| §6.4 p-values 0.03125 / 0.0625 / 0.21875 | PASS | exact binomial; record §5 point 5 |
| §7.3 D-504 state, D-505 next, 5.5–5.9 and MEM-12 M-1 unauthorised | PASS | decision record l.3122 (D-504), l.3042 (D-491); fact pack correction `97fdd941a` |
| §8.2 E-8 limitations (curator wrote commission; plan showed totals; same model family; Annex A not committed) | PASS | E-8 l.39–42 |
| §9.1 report locations chosen by the curator; placement PENDING ADR:OQ-2 | PASS | fact pack §5–6; review Q-7 |
| §11 "PBDIGIT-122 S4–S6" | **FAIL** | should be **EKS-122** (acknowledged by the Principal Reviewer, 2026-12-07) |
| Q-1…Q-7, DQ-8.1–8.4 open | PASS | §12, §13: none answered |
| No new authority introduced | PASS | header warning; §11; §14 step 8 |
| No statistical choice settled | PASS | §6.4, Q-2 ("remains a recommendation") |

## 5. Summary for the Draft 5.1 author
**Decision-fidelity defects:** G3-Q1 "ADR first" (and an ADR deliverable); §5(1) dispositions. **Not applied:** C-2. **Partly applied:** C-1, C-4, C-5, C-6, C-7, C-11, C-14, C-15. **Factual:** §11 EKS-122. Everything else checked passes. This matrix is an interested-party factual check; the independent re-check, if any, is the Principal's decision (Q-6).

*Recorded Draft 5: commit `530abed52`, sha256 `2d6df0c304b0627c8645200e122e3965537a02d30332fc1edaae29b54c9484f7`.*

## Addendum (2026-12-07, after the Principal Reviewer's review of Draft 5 and of this check)
- **C-10:** re-graded **PARTIAL / PRINCIPAL DECISION REQUIRED** (agreed): Draft 5 leaves branch handling, push restriction, existing repository obligations and adoption of G-3 outputs unspecified, not only "open".
- **C-12:** the PASS stands for what C-12 asks of Draft 5 (cite the committed predecessor, `d420ba36e`; Draft 5 itself is now committed at `530abed52`). Agreed addition: Draft 5.1 must cite Draft 5 by path and commit, and any approval must cite Draft 5.1's own commit.
- **C-16:** agreed that the absence of an implementation proposal is correct before the ADR.
