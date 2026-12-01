# Rulebook v1.5: corrective report (findings F-01 to F-23)

| Field | Value |
|---|---|
| Status | **Report by the Governance Engineer, 2026-12-01**, on the targeted corrective round the Principal chose (option (a)) and directed with the adviser's text. **v1.5 is not approved; v1.4 and the index of working instructions stay in force; no reading workflow was changed** |
| Input | `RULEBOOK-v1.5-INDEPENDENT-REVIEW.md` (sha256 `9fc3dfb6…`), 23 findings |
| Deliverables | A: `RULEBOOK-v1.5-DRAFT.md` (corrected candidate) · B: this report · C: `RULEBOOK-v1.5-TRACEABILITY.tsv` (161 rows, with anchor and dropped columns) · D: `checks/check_rulebook_v15.py` (24 checks) · E: §6 below (open items) |
| Labels | **[V]** checked · **[I]** interpretation · **[U]** not established |

## 1. Verification

**Structural (TDD):** nine checks (T12–T19) were written **before** any correction, for the failure classes the review found. Run on the uncorrected candidate they failed: T12a (rows without a text anchor), T13 (status-marked lines with no matrix row), T15 (instruction details lost: W6, W9, K10, K11, K3, W1, X1), T16 (retirements without a retiring basis: W6, K5, T1–T3), T17 (D-30 not a direction), T19 (the G1–G8 precondition): **6 failing** [V]. After the corrections: **24 of 24 pass** [V]. During correction, T11, T12 and T13 caught three further slips of mine (the §4 section order changed while marked retained; the independent review not classified in §14; the §12 pointer to X-1 untraced) [V].

**What the checks cannot show:** that a rule is wise, that a responsibility is truly single, or that a retained rule still fits. They test traceability, marks, provenance timestamps, wording preservation and named details.

**Semantic verification (the Governance Engineer's own reading, not independent):** each finding's correction was re-read against the decision record entries it cites (§2). This is the drafter checking the drafter; the Principal DDD Architect's review is the independent look.

## 2. Findings, one by one

| ID | Correction | Location | Status now |
|---|---|---|---|
| F-01 | R1 named as an **[open]** research question with what the current checks do and do not show (passages, not understanding; O-16's 3 of 12); E-2 "no evidence yet that it improves extraction"; **unhomed contributions** get a TODO entry, an owner (the Professor), reconsideration at the next consolidation and three closing conditions; a **measurement-only** miss classification as experiment X-3 with the seven classes | §0, §2 step 1a/1b, §13 X-3 | R1 open; 1b proposed; X-3 experiment |
| F-02 | Fresh session moved to **experiment X-1** with its single-span evidence, the adverse signals (findings 8.2 vs 7.8; missed homes as possible cost), the K8 breaks, "not a controlled comparison", runs for two spans, stop condition | §12 (pointer), §13 X-1 | experiment (proposed) |
| F-03 | The unrecorded G1–G8 precondition **removed**; the text now follows the template (before reviewers start at a test consolidation, afterwards otherwise), with any other timing an operational decision of the Principal | §12 | in force (template) |
| F-04 | Restored in the text: W6 categories and waiting apart; W9 rework minutes; K10 the Professor's project-rule marking; K11 the usage breakdown, per finding, no money figures; K3 block summaries and role marks; K1 "the Principal hears the result before reviewers start" and "hears the score before stage 2". K5 a **proposed** retirement with its basis; S-2 given its text (tools write `STAGE-EVENTS.tsv` where scripted, the Professor otherwise). X1: R3 carried into X-3; R1 moot (ledger rejected); R2 carried by the blind-first rule; R4–R5 in [P5] (matrix `dropped` column) | §10, §3, §6, §4, §12, §2.8 | in force / proposed |
| F-05 | Stop list restored to (a) the gate, (b) a question for the Principal, (c) a critical finding, (d) access, (e) usage limit or tool failure; "after a consolidation settles … report and continue" (W10) restored; the handover stop only under X-1 | §3 | in force; exception proposed |
| F-06 | v1.4's "two reviewers on different models" kept; three reviewers stated as **practice per commission** (A8) | §12b | practice per commission |
| F-07 | Custody outside the repository and D-T2 marked **proposed, as practised** (D-T2 was decided for S0452 only); "the Principal hears the score before stage 2" restored | §12 steps 2, 3, 5 | proposed |
| F-08 | Evidence restated: supports **a second blind reader**; first and second each found defects the other missed (21 / 27 / 20); the different model **untested, a hypothesis** | §12 | proposed |
| F-09 | Settlement-edit record moved to **experiment X-2**; "not consistent" now has a consequence (corrected or withdrawn before commit); the next step-2 reviewer checks the rows; "read before citing" kept as a proposed rule with its basis ("as care, not as a rule") | §6.5, §13 X-2 | proposed / experiment |
| F-10 | §0's claim restated as a **design aim, not yet fully met**; header: the rulebook says *what*, `REVIEWER-INSTRUCTIONS.md` *how*; overlaps named in the matrix (qualifier: writing vs aid vs check; lineage; severity; challenge-by-type) | header, §0, matrix | — |
| F-11 | Concerns corrected (§3.5 theory architecture; §2.11 derivation; K1 custody/blinding under research governance in §0); §2.1/§3.1 overlap recorded | matrix, §0 | — |
| F-12 | Mark legend extended ([experiment], [open], in force provisionally; a mark covers its own sentence only); §6.1 and §6.5 keep v1.4's wording with the proposed additions marked; E-P's three practices marked in force provisionally | header, §2, §4, §6 | — |
| F-13 | The window rule now states the in-force text first (5, about 4,000 lines, one conversation and siblings first, short documents for a series, 3 added) and marks each new element: precedence, oversized source, **hard** cap, disputes settled as findings — all **[proposed]**; added sources and the cap **[open]**, lines reported meanwhile | §3 | in force + proposed + open |
| F-14 | Qualifier set **closed** (with "for X" only directly after an agreement word); a reviewer may treat another phrase as a qualifier with a reason | §4, §2.8 | proposed |
| F-15 | Reconstruction placed in the section order | §4 | proposed |
| F-16 | Items (4) per-source form and (5) review designations listed as **open** questions in §0 | §0 | open |
| F-17 | Rates labelled "indications only" in §10 and in X-1, with the reason (purposive windows, §4's own rule) | §10, §13 | — |
| F-18 | The defect rule kept; search by role reduced to **guidance, its effect not shown**, with how to do it (`book_search.py --meaning` with role terms) | §2 step 3 | proposed |
| F-19 | Roles glossary and R2 tiers pointer added; the role criteria's path and status given | §14, §4 | proposed |
| F-20 | D-30 stated as **a direction, not a rule**; the label set marked as the Governance Engineer's reading | §1 | direction |
| F-21 | T1–T3: **proposed** retirement as rules only; their open items named where they stay open (Ch. 10 TODO: T10-15, T10-17, T10-18, T10-21; the decision record: G/U3, item 3 (ii)) | matrix | proposed |
| F-22 | E-P is the in-force record of E-2, S-1, A-1, S-2; N-3 and N-6 are the proposed permanent rules; the overlap is stated on each row | matrix | — |
| F-23 | Nine checks added (anchors, marks, traces, lost details, retirements, direction, experiments, precondition); this report separates structure from semantics | checks, §1 | — |

## 3. Disagreements and clarifications

- **F-03 (clarification):** the G1–G8 check before reviewers start was the Principal's explicit instruction for the S0528–S0570 and S0571–S0596 consolidations; it is an operational decision per consolidation, not a standing rule. The rulebook no longer creates it; the Principal may keep ordering it.
- **F-17 (partial):** §4's "no rate without a random sample" governs the theory's claims about the corpus, not process measurements; the "indications only" labels are applied anyway, because they cost nothing and prevent over-reading.
- No other disagreement.

## 4. Evidence limitations

As in the improvement report, and now also in the text: X-1 rests on one span; X-2 on one window; the qualifier recall figure is approximate; the pair evidence comes from two consolidations and does not separate reader from model. Nothing here shows reconstruction completeness or quality equivalence.

## 5. Remaining risks for the Principal

1. **R1 is still unsolved.** The candidate names it and proposes measurement (X-3); it does not make extraction deeper by rule.
2. **Rule weight.** After the corrections, live rows by primary concern: verification 30, research governance 24, theory architecture 22, fidelity 21, operational coordination 20, derivation 14, measurement 9, coverage 6, source reconstruction 5, integration 5 [V]. The new rows are mostly corrections and marks, so the imbalance the review named is unchanged in kind [I].
3. **Status complexity.** 39 proposed rows, 3 experiments, 3 open items: approving v1.5 means accepting or striking each proposed element; the matrix lists them.
4. **Single semantic reviewer.** The corrections were checked by me against the record; they have not been independently re-reviewed.

## 6. Open items (deliverable E; not solved here)

| Item | Where |
|---|---|
| R1 reconstruction completeness | §0; X-3 |
| The per-source form (cross-source contradictions) | §0 |
| Review designations in index rows and status lines | §0 |
| Whether added sources count toward the window's line cap | §3 |
| Role criteria for objects fitting no sub-type | §4 |
| T1–T3's open theory items (T10-15, T10-17, T10-18, T10-21; G/U3; item 3 (ii)) | Ch. 10 TODO; decision record |
| Whether a different model adds to a second blind reader | §12 |

## 7. Recommendation

**Ready for the Principal DDD Architect's semantic review**, then the Principal's decision. Approval would adopt the proposed rows and start the three experiments; any of them can be struck. Nothing changes in the reading workflow until then.

EKS: no assistance or reminder in this round.
