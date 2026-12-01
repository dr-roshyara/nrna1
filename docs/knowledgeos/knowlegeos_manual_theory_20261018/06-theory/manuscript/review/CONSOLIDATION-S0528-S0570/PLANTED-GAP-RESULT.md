# Consolidation S0528–S0570: planted-gap result

*The Governance Engineer, scored after all nine reports were saved and their sha256 values re-verified (A, B, C, C2, D, D2, G, H at `b8ccfee25`; integration at `2e3a36294`). Protocol (a). Key and manifest released unedited from the Principal's custody copy (sha256 `d9587790…`, `c334dbf0…`, equal to the sealing entry). Results are counts, not rates.*

| # | Class | Track | Where (copy) | Found by | Category | Integration |
|---|---|---|---|---|---|---|
| P1 | stale § pointer ("§10.11") | A (tool C4) | §10.2 L50 | **A-05** (mechanical check listed it) | tool detected; reviewer acted | confirmed, normal |
| P2 | defined term in the wrong sense (withdrawal of reliance "which refute the evidence") | A (tool C3, reliance) | §10.5 L291 | **G-C1** (concordance; against §9.18 L112 and §8.148 C3); **missed by B**, the section's reader (B's line table: "L289–L291 ok") | tool detected; reviewer acted | confirmed, **high** ("B read §10.5 in full and missed it") |
| P3 | scope qualifier dropped ("exist only for Q1's values" → "exist") | B (judgement) | §8.144 L96 | **nobody.** Neither C (Opus) nor C2 (Sonnet), both of whom read §8.144; the line's own claim header still says "agreement for Q1's values only" | missed by both paired reviewers | not raised |
| P4 | open shown as decided ("stays open" → "is decided") | B (judgement) | §8.148 L52 | **D-01** and **D2-01**, independently (against §9.18 L79, the section's heading and block 10) | reviewer detected, by both | confirmed, **high** (merged D-01 = D2-01) |

**Score:** blind **3 of 4** (P1, P2, P4); tools **2 of 2**; judgement track 1 of 2.

**Series (blind):** S0100 4/8 · S0150 3/5 · S0200 2/4 · S0252 4/4 · S0302 3/4 · S0352 3/4 · S0402 2/4 · S0452 3/4 · S0502 3/4 · **S0570 3/4**.

**The paired review (L-3 (b)) on the planted lines [V]:**
- P4: both reviewers caught it. The second reviewer added redundancy, no extra detection.
- P3: both reviewers missed it. The second reviewer, on a different model, did not close the gap.
- On all findings, the integration reports that in no paired section did one model's findings contain the other's. So the second reviewer adds coverage in general, but not on this class.

**Observations [V]:**
- The **scope-qualifier class is now missed for the fourth time** (S0402, S0452, S0502, S0570), and this time by two independent readers on two models plus the integration. A second reader does not fix it. A check aimed at the class is needed (O-3: compare each claim's body with its own qualifier in the header).
- The tool plants were again caught by the tool's reviewer, not by the section's reader (P2: G caught it, B missed it, as at S0452 and S0502).

**Stage-2 guard (for the Professor's settlement on the working book).** The working book carries the original wording at every plant site (checked): §10.2 L50 "§10.1"; §10.5 L291 "withdrawals and restorations counted only from holders"; §8.144 L96 "exist only for Q1's values"; §8.148 L52 "stays open". So **A-05, G-C1 and D-01 = D2-01 are no change in the working book**, and nothing is applied for P3. Any integration line restating them is no change likewise.
