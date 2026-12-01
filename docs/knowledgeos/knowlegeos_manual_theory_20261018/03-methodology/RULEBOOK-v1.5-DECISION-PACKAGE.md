# Rulebook v1.5: the Principal's decision package

| Field | Value |
|---|---|
| Status | **Prepared by the Governance Engineer, 2026-12-01, for the Principal's approval act.** Nothing here is decided until the Principal sends the lines below |
| Basis | `RULEBOOK-v1.5-DRAFT.md` and `RULEBOOK-v1.5-TRACEABILITY.tsv` at `f0604a847`; `RULEBOOK-v1.5-FINAL-CORRECTION-REPORT.md` §4–§5; the three reviews |
| Gates | **Gate 1** the approval of v1.5 (lines A–C); **Gate 2** the S0597 authorisation (line D), only after the start check passes (`checks/check_v15_start_preconditions.py`, currently 10 blocking) |

## Gate 1: the approval act

**Line A — the rulebook (copy-ready):**
> "Rulebook v1.5 approved (candidate `f0604a847`), in force from the first window after the Governance Engineer confirms synchronisation. Adopted: its in-force consolidation of v1.4 and the working instructions, and the proposed elements 1–14 and 16–18 of the final correction report §4, including the reviewer-instruction amendments A1–A5. Element 15 (custody and D-T2) remains proposed pending attestation of its basis and a separate Principal decision. Score before stage 2 is decided separately. Open questions OQ-1 to OQ-5 and the added-sources question stay open; approval does not assert extraction or integration completeness. Excluded, as directed: the hard line cap and the oversized-source window. Experiments are decided separately."

**Line B — custody and D-T2 (copy-ready):**
> "Custody and D-T2 remain proposed. No binding adoption through this approval act."

*(Corrected 2026-12-01 on the adviser's finding: the earlier Line B adopted them as recorded practice, contradicting the correction report §2, which kept them proposed. That the Governance Engineer wrote the access-record entries shows the practice exists, not that it should be a rule. Their basis is attested to the Principal separately, when the Principal wants to decide them.)*

**Line C — the experiments and score before stage 2, one each (choose):**
- X-1 fresh session per span: "X-1 approved for the next two spans; continued or stopped by me at each consolidation." / "X-1 not approved." *(Note: S0597 starts in a fresh session either way, because the earlier session ended with its handover. Without X-1 there are no X-1 measures and no stop decision.)*
- X-2 settlement-edit record: "X-2 approved until the next consolidation." / "X-2 not approved."
- X-3 reconstruction-miss classification: "X-3 approved for the next two consolidations." / "X-3 not approved."
- Score before stage 2 (the Principal hears the planted-gap score before stage 2; decided for the S0452 protocol, practised at every test since): "Score before stage 2 approve as standing practice." / "Score before stage 2 retained as proposed."

**GE recommendation:** line A as written; line B as written (custody and D-T2 stay proposed); X-1, X-2 and X-3 approved; score before stage 2 approved as standing practice.

## After Gate 1: synchronisation by the Governance Engineer (TDD: the start check is written and failing)

1. Record the approval act verbatim (decision record).
2. Publish the approved text as `RULEBOOK-v1.5.md` (status APPROVED; the draft stays as history); update the traceability statuses from "proposed by v1.5" to "in force (v1.5)", except the rows the approval leaves proposed (N-20, N-21; N-48 if score before stage 2 is retained as proposed), which the approval record lists as "Still proposed".
3. Apply amendments A1–A5 to `REVIEWER-INSTRUCTIONS.md`, verbatim from the approved amendments document.
4. Mark `WORKING-INSTRUCTIONS-IN-FORCE.md` superseded by Rulebook v1.5 (history).
5. Update the handover and the brief template where they cite v1.4 (the Professor's own files are listed for the Professor to update in the S0597 commission, not edited by the GE).
6. Run `check_rulebook_v15.py` and `check_v15_start_preconditions.py`; report to the Principal. **The Professor does not start until the start check passes, apart from P7 (line D).**

## Gate 2: the S0597 authorisation (line D, after the GE reports synchronisation)

> "S0597 authorised: the Professor reads S0597 onward window by window under Rulebook v1.5, in a fresh session started from the repository root, from `06-theory/HANDOVER-S0597.md`, to the next consolidation gate, and stops there. Active experiments: [as decided in line C]. No method, rulebook, reviewer-instruction or experiment change is authorised by this commission."

**The Professor's first message** (the Principal starts the session; the GE does not):
> "You are the Professor of the KnowledgeOS manual-theory lane. Read `docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/HANDOVER-S0597.md`, then Rulebook v1.5 (`03-methodology/RULEBOOK-v1.5.md`) and the reviewer instructions. The Principal has approved v1.5 and authorised the span from S0597 to the next consolidation gate under it; [active experiments]. Reconstruct each source on its own terms first (§2 step 1a), keep extraction apart from integration and settled apart from validated, record unhomed contributions (§2 step 1b), and keep open questions open. Update your handover's references from v1.4 to v1.5 before the first window. Change no rule or experiment; record any method deficiency as a finding. Stop at the consolidation gate."
