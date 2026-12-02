# Governance Engineer handover (2026-12-02, after consolidation S0597–S0621)

*From the GE session of 2026-12-01/02 to a fresh GE session. Pointers, not restatements: the files named hold the truth.*

## 1. Role and working rules

- **The Principal** (the user, human ARB of this lane) decides. **The GE** prepares, checks, recommends and records; decisions are recorded from the Principal's words, **verbatim**, in `03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md` (dated addenda, real UTC time from `date -u`).
- **The Professor** (a separate session) reads and writes the book. **The GE never messages the Professor**; the Principal relays. Drafts for the Principal to send are given as a quoted block.
- **The adviser (ChatGPT)**: the Principal pastes its texts with a standard instruction ("analyse what chatgpt wrote … follow … if you agree … tdd first … write your disagreements"). Answer: disagreements first, then implement what you agree with, **checks before changes** (RED, then GREEN), then record and commit. Under §7 option (a) the adviser gets summaries, counts and GE reports only, never reviewer reports, book or corpus text.
- **Labels:** [V] checked · [I] interpretation · [U] not established · [P] proposed. The strongest statement never exceeds the evidence.
- **Every reply ends** with the EKS line: "EKS: no help in this step." (or the real help received). The Principal asked only to be informed.
- **Commits:** subject `docs(knowledgeos): … (no story applies)`; stage only your own files; never `rm -rf`; no automated replace on book text.

## 2. State at handover

- **Operating basis from S0622:** Rulebook v1.5 (`RULEBOOK-v1.5.md`, unchanged since `94a12934d`) + reviewer instructions A1–A5 + the Principal's clarification of 2026-12-02 (full eight-point text in `06-theory/HANDOVER-S0622.md` §8; the decision record holds a summary). Experiments X-1, X-2, X-3 active (v1.5 §13).
- **Consolidation S0597–S0621: settled** (`cf8d2853a`); GE checks `00-access/consolidations/S0597-S0621/GE-CHECK-SETTLEMENT-PROPOSAL.md` and `GE-CHECK-STAGE2.md`; planted-gap result `06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/PLANTED-GAP-RESULT.md` (blind 3/4; P3 inconclusive, the GE's design error; P4 found by D2 only).
- **S0622 authorised** in a fresh Professor session (X-1 second span).
- **v1.6:** not drafted. Working register `RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md` (RQ-01–RQ-14, direction A, three kinds of change), check `checks/check_v16_requirements.py` (31 checks). **R-INT-01** `PROPOSAL-R-INT-01-INTELLIGENCE-FIRST-RECONSTRUCTION.md`: proposed, not started; starts only on the Principal's explicit authorisation (§1c).

## 3. GE tasks, in order

1. **Spot-check (§2a of `EXTRACTION-ASSESSMENT-PLAN-S0597-S0621.md`):** draw the 3-source diagnostic sample exactly as fixed there (strata, seed `random.Random(20261202)`, at least one source over 500 lines); record the draw and its output **before** writing the commission; the reviewer is a fresh session on a model other than the Professor's (the Principal starts it), reading only what §2a lists, against the **settled** working book.
2. **X-2 case analysis:** the 8 reconciled defects (`GE-RECONCILIATION.md` §2) and the 11 candidates (settlement proposal §4 item 3): which count; execution against design failure; the failure mechanism of each (register RQ-01). Add "the activity occurred" as an explicit evidence level.
3. **Workload and X-1** per `MEASUREMENT-PLAN-S0597-S0621.md` (active minutes, tokens; classification fixed before measuring). The earlier span's 74-minute figure is unverified.
4. **X-3 evaluation** (21 distinct findings; the double listing of F1, D2-07).
5. **Two-dimension and 17-kinds assessments, X-4 proposal** (extraction plan §2b, §3, §4, §5).
6. **Tool defects:** `close_source.py` counts 7 branch-only sources but lists 13, and its `--help` crashes; the Edit tool trims trailing tabs in TSVs.
7. **Next planted test:** a removed qualifier must have no second copy nearby (P3's lesson); custody and D-T2 as in the access record.

Each result updates the v1.6 register (dated revision line). Watch in X-1: the handover maps clarification point 8 to the inventory coverage check (a sample), narrower than its words (`GE-CHECK-STAGE2.md` observation 2).

## 4. Where things are

Decision record (above) · `00-access/ACCESS-RECORD.md` (seals, custody, exposures) · `00-access/consolidations/S0597-S0621/` (GE audits, reconciliation, checks, stage-2 records) · `03-methodology/` (rulebook, register, R-INT-01, plans, `checks/`) · `.claude/CONTEXT.md` (lane section "KnowledgeOS manual theory") · `.claude/sessions/2026-12-02.md`. The scratchpad of the old session is not durable; the custody copy of the sealed key is at `~/kos-backups/pg-S0621/`.
