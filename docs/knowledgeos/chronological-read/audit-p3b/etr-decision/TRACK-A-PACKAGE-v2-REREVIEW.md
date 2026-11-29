# Re-review: TRACK-A-AUTHORIZATION-PACKAGE-v2.md (independent, read-only, 2026-10-11)

**VERDICT: REPAIR_REQUIRED (narrow).** v2 fixes the structure. It adds O1–O4 and the A1/A3/A4 coupling, removes the reader-channel error, and lists the contamination channels. Four repairs are still needed. Two FACT rows contain errors: on S5a, and on OMQ-14. One options-table claim is unsupported. The single-choice decision form cannot record the recommendation. All are wording or table repairs; no new analysis is needed. Same boundaries as before: no corpus, ledger data, hold-out, reviews/** or F-Series content was read.

**New citations checked and accurate:** P3b §9D l.738, §9E l.757-761, §9E.1 l.824, §9E.2 l.842, §9E.3 l.922, l.646-649. GL:561-616, 389, 1896, 1905, 1907. ARCH:89-99, 304-306, 365. `p3b_read_source.py` l.101-102, 118-122, 197.
**One citation is slightly off:** in the Decision A package, option A is defined at l.29, while v2 cites l.31-35. (My v1 review also mis-cited it as l.31.)

## Status of the v1 findings
| # | Status | Note |
|---|---|---|
| 1 | PARTIAL | §9E is now cited, but timed wrongly (new error E1) |
| 2 | RESOLVED | G-LOG-0028 is in §2 row 3 |
| 3 | RESOLVED | reader limits and quiet period are FACT rows; O2 builds the reader |
| 4 | RESOLVED | D-ETR-2 = A1 ∈ {B, C} + A3 + A4. But see new error E3 |
| 5 | RESOLVED | Phase-2A is no longer asserted. Small strengthening: RA-13 says "Theory Object, Thread **or cluster**", and 2A "includes targeted search outside the immediate file window" (ARCH:109). Row 4 should be marked DERIVED |
| 6 | PARTIAL | the four channels and the firewall are in. "Persisting them before any ETR read **removes** channel 2" is unsupported (E4) |
| 7 | RESOLVED | both claims are dropped. Traceability says "P2 stated as a separate study", but v2 does not mention P2 at all, so the traceability row is inaccurate |
| 8 | RESOLVED | the new phrase "each past read had its own act" (row 6) has no citation |
| 9 | PARTIAL | §9E.1/§9E.2 are cited as existing, but O3 does not adopt them. The firewall is not a control design |
| 10 | PARTIAL | options are added and the coupling is stated. 2C (formalisation, SAT/SMT) is still unscoped, and O3 has no act text |
| 11 | PARTIAL | the rename is done; the F-lane overlap is disclosed as open. The ledger cap is misattributed: RESEARCH-LEDGER caps *unaudited* reconstructions at "at most HYPOTHESIS" (l.8), and the OBSERVED/EXPLORATORY cap comes from the HYPOTHESIS field requirements (l.43) |

## New errors and overclaims
- **E1 (MAJOR, FACT row 1 and O1): S5a is mistimed.** S5a *is* the cross-object pass, and S5b is the corpus pass (P3b l.467: "S5 BATCHES → S5a CROSS-OBJECT PASS → S5b CORPUS PASS"). "Passes designed for after S5a" and "§9E after S5a" are therefore wrong. *Repair:* "§9E = S5a (cross-object) and S5b (corpus), after the S5 batches".
- **E2 (MAJOR, FACT row 2 and D-ETR-3): OMQ-14 is not open.** v2 calls it an "open question". The human decided it as **per-label** in G-LOG-0017 (GL:403). Widening the scope reverses a human decision; it does not fill a gap. *Repair:* cite GL:403 and reword D-ETR-3 as "revisit OMQ-14 (decided per-label)".
- **E3 (MINOR-MAJOR, O3 and D-ETR-2): an option is merged away.** "A or DEFER makes O3 impossible" is not established. Under A or DEFER, v3.5 + P3b governs, and P3b can be amended by its own governance act. v2 merges two routes into O3: "a P3b amendment" (no Decision A needed) and "Phase 2 under v1.2" (needs B/C + A3 + A4). The P3b-only route has dropped out of the option set. *Repair:* split O3 into O3a (P3b amendment) and O3b (v1.2 Phase 2).
- **E4 (MINOR): the H-19 fix is not established.** Persisting the H-19 THRESHOLD predictions before ETR reads may not be feasible or allowed under the H-19 addendum's timing. It would also change when predictions are made, which is a design change. Only the addendum can say. *Repair:* "may reduce channel 2; feasibility per the H-19 addendum, unverified".
- **E5 (MINOR, O2 and §6): O2's value is overstated.**
  - The §9E passes read the snapshot of object records and the research register. Whole files are read only to check a candidate (l.759-761). So an "ETR-capable reader" does not obviously "serve §9E".
  - An RA-15 claim schema next to the §13.6 register schema risks a second schema (ES-005.4).
  - If O2 touches the shared reader, it changes the instrument that G3 must still bind (reader strings).

  *Repair:* mark "adds value / shortens post-S5a" as INFERENCE. Say whether the reader is new or amended. Relate the schema to §13.6.
- **E6 (MINOR, the decision form): the recommendation cannot be recorded.** D-ETR-1 is a single choice "O1/O2/O3/O4", but the recommendation is "O2 now + O1 main path". O2 combines with O1 or O3. O1 and O4 differ only in the record, like DEFER vs A.

## Can each option be decided independently?
- **D-ETR-1:** not as written, because O2 is not exclusive. Make O2 a separate yes/no (D-ETR-0), then choose O1, O3 or O4.
- **D-ETR-2:** conditional on O3. It bundles three distinct acts (A1, A3, A4) that belong to the Decision A package. It should reference that package, not decide it.
- **D-ETR-3:** bundles two decisions (the P3b/OMQ-14 amendment and the firewall), which should be split.
- **D-ETR-4:** conditional on O3. It can be decided independently once E4 is resolved.
