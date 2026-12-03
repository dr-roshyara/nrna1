# GE check of the settlement proposal (consolidation S0651–S0684)

*2026-12-03, the Governance Engineer. Input: `review/CONSOLIDATION-S0651-S0684/SETTLEMENT-PROPOSAL.md` and `TRACEABILITY.tsv` as committed in `45aa7e4f9`. Mechanical checks first (`check_settlement_proposal.py` SP1–SP8, all pass), then reading. The proposal is not amended. No corpus source was opened for this check.*

## 1. Counts [V]

- `TRACEABILITY.tsv`: 77 rows, unique IDs. Dispositions equal §0's totals: APPLY 54 · APPLY-MODIFIED 7 · verify first 6 · no change / record / carry / question 8 · rejected 2 (SP2).
- §13's per-reviewer counts sum to the 156 findings stated (SP3).
- The five findings of Q4 already carry proposed dispositions in the file (S26 E2 F15 rejected, to confirm; S27 E2 F16 verify then apply; S47 D2 F17 verify with S36; S53 D2 F15 record as unhomed coverage rows; S55 D2 F20 no change). Q4 asks for permission to confirm them at stage 2, not for dispositions still to be made. Consistent.

## 2. The Principal's five items [V that each is treated; I on the judgements]

| Item | Where | GE check |
|---|---|---|
| E-01, A-01, A-02 | §2 | Treated with copy and source reasoning. A-02's arithmetic is internally consistent (each single LR 1.5, joint LR .2/.3 = 0.667) [V by reading]. E-01's correction keeps "in form" and separates readiness from eligibility; its fidelity is for stage 2's X-2 rows (v1.5) [I] |
| S0915, S0991, S2389 in §8.19–§8.20 | §3 | [V] The quote tool opens the source of every anchor-form quotation (`(R / paths[sid]).read_text`), with no position guard. §8.20 quotes S0915 L68 and §8.06 quotes S0913 in that form; S0991 and S2389 are cited only in meaning (SP8). [V] All six later sources named in Q2 are on `CORPUS-ALLOWED.tsv` and not excluded; S1296 is excluded; S0681 is on neither list (SP7). The Professor's account of who read what is consistent with the tool and the copy |
| E-01's source; S0681 | §4 | Treated: S0684, not S0682; no S0681-dependent item in §8.187. Consistent with SP7 [V] and the proposal's own search |
| Access deviations | §5 | Each weighed against its commission. Agree with "low; no finding set aside" [I] |
| Unread C3-TERMS and inventories | §6.1 | Treated, and carried (§10 item 11) |

## 3. Stage-2 guard [V]

- The P1, P2 and P4 rows are NO CHANGE; no row has §8.182 L28 as its site; §7 requires stage 2 to check that no correction rewrites L28 (SP5).
- The working book is unchanged since `4f9c33c4a` (SP6), so the guard's description of it still holds.
- The four exclusions from the S0651 coding-test set are stated (§7), as the protocol decided.

## 4. Points for the Principal's decision

1. **Q2 does not cover stage 2's own tool run.** Stage 2 edits §8.20 (rows C1, C3) and §8.6 (row A2), and then runs `corpus_quote_check.py` "on the changed sections, within Q2's ruling" (§11). Run on those files, the tool opens S0915 and S0913 again, whatever Q2 says about opening sources. **GE recommendation:** state in the Q2 ruling that the quote tool may run on §8.06 and §8.20, its reads of S0913 and S0915 recorded in SETTLEMENT.md as tool reads (counts only, allowed sources), and that the Professor opens none of the later sources by hand at this stage 2. The alternative, not running the tool on those two files, leaves their other quotations unchecked after an edit.
2. **Q3 and the S0651 coding test.** I agree that stage 2 reconciles the E/E2 rows from the reports (Q3). But the integration review is the **first coder** in the S0651 coding test (Rulebook v1.6 baseline §10), and §6.3 shows that its section, source, checklist class and X-3 class for many E/E2 rows describe a different finding. **GE recommendation:** the coding-test commission treats the integration's codes for the E/E2 rows of §6.3 as **unavailable** (not as the first coder's codes), reports how many items that removes, and does not attribute the resulting gap to either coder. This adds to the test's disclosures (V3-2, V3-8, V4-3, V4-4); it is not a book matter.
3. **The Professor's read of a harness file outside the repository (§5 (a)).** The Professor checked the integration's tool-output file (`…/tool-results/b7zh2wxym.txt`) to weigh that deviation. It lies outside the repository and on no list. The content was six allowed records [as the Professor reports; U for me, not opened]. The read was made to check a deviation, and was disclosed. **GE recommendation:** record it in SETTLEMENT.md as a disclosed read with its reason; no further action.
4. **Q5 (A-01):** I agree with keeping the partial case as a possibility (Ded, no instance shown) only if the header says plainly that no instance is shown; otherwise the header still reads as an observed property [I].
5. **Q6 (X-2 rows):** agree; X-2's column continues as v1.5 working practice until any separately authorised v1.6 transition (decision 2026-12-02T22:19:11Z, as corrected).

## 5. Items for the GE (not for the book)

- The quote tool's missing position guard (§3 item 5; carry item 9): a tool change; it needs its own authorisation and tests first. Recorded, not started.
- The integration's mis-described rows (§6.3) and their likely cause (a review that outlasted one context): an observation for the review-design evaluation; one occurrence, not a pattern.
- `save_handback.py`'s "2 candidates" message (carry item 9): noted.

## 6. Recommendation

Approve as proposed, with the Professor's recommendations on Q1 and Q3–Q6, and with Q2 ruled to include point 1 above (the tool's reads at stage 2). Q7 is the Principal's. Stage 2 then runs as §11 states.
