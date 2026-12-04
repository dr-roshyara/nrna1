# Rulebook v1.7: Principal approval package

| Field | Value |
|---|---|
| Status | **The Governance Engineer's approval package.** It **decides nothing**: it puts the candidate and its trail before the Principal, with the GE's recommendations. Authority: the decisions of 2026-12-04T11:43:59Z ("The corrected candidate must pass independent verification before being submitted for my approval") and 2026-12-04T12:16:03Z (the third verification's six minor defects applied in its wording; minor-only counts as passing; "then the approval package comes to you") |
| Candidate | `RULEBOOK-v1.7.md` at commit `bef609a95`, sha256 `02d1e2f2f62feb26fd65edd5fc6231dd397aee74616d53fe1ff919e8cd53c941` |
| Rulebook in force | `RULEBOOK-v1.6.md` stays in force until v1.7 is approved, synchronised and activated. The consolidation S0685–S0723 runs under v1.6 (decision 2026-12-04T11:11:05Z) |
| Check | `checks/check_v17_approval_package.py` (P1–P6), committed before this package (`56e9671f2`) |

## 1. What v1.7 changes (class A, and class B as decided 11:25:57Z)

- **One home per claim** (C-01, V17-08): a claim's wording lives in its home; copies point to it or carry every qualifier; every copy edited is a settlement edit, in the change record and the verifier's inventory; a copies check as an aid, its use changed only by an amendment after an acceptance test.
- **Mechanical checks before wording is applied** (C-02, V17-13 with V17-09/V17-10): line references and quotations checked by tool, and a GE string check of the expected wording before a fix; hygiene, never a judgement of fidelity.
- **Role extracts** (C-03) and **X-6** (C-04): extracts are not used in a live window before the Principal decides on X-6's measures; X-6 has its own approval line.
- **X-7, larger windows** (C-05): 8 sources within about 6,000 lines while X-7 runs, from S0724 if v1.7 is activated there (decided 11:43:59Z, Q3); runs until the first v1.7 consolidation; measures on claim rows, with v1.6 references that trigger a report.
- **The direct line** (C-06): a closed list of routine items; §3's stops unchanged; audited at each consolidation.
- **A6 as amended** (C-07): the high/normal boundary with the added line as amended (decided 10:55:30Z and 11:43:59Z); in force only once v1.7 is activated **and** its test on the five S0651 disagreements has run, with the results reported.
- **B-02** (no outcomes or counts in commit subjects while a blind role of the same scope runs) and **B-04** enter; B-01 absorbed by C-01; B-03 tooling only; B-05 waits (V17-18 case by case).
- **[P5] for v1.7:** the changes enter together; every findings-based series is broken; the first v1.7 consolidation is the new baseline.
- **§13:** the four standing practices listed and continued (decided 11:43:59Z, Q2), as a sixth kind, "standing operational decision", not rule text.

## 2. The trail

| Step | Record | sha256 / commit |
|---|---|---|
| Change set | `RULEBOOK-v1.7-DRAFT.md` | `de24fea1c` |
| Integrated candidate | `RULEBOOK-v1.7.md` | `a3241eb42` |
| Review L (lane) | `RULEBOOK-v1.7-REVIEW-LANE.md` | `1f939d2bb7509996539ec8db02b6edc3b0b79150b6dad28544de062b814c8488` |
| Review T (theory) | `RULEBOOK-v1.7-REVIEW-THEORY.md` | `c5d20dee2de230d47f704d3bbfa68fe204b93ff13835b4df26e0cf9dc5e22f68` |
| Response matrix | `RULEBOOK-v1.7-REVIEW-RESPONSE-MATRIX.md` | `8a60d5102` |
| Correction 1 (decisions 11:43:59Z) | candidate | `5fe98c4c5` |
| Verification 1: not yet passing (26 made, 13 in part; 10 new, 2 major) | `RULEBOOK-v1.7-VERIFICATION.md` | `6b3c39d105fd876c443b994407c1660ab88ae383d874ba3c720a4c66d5e7631f` |
| Correction 2 | `RULEBOOK-v1.7-CORRECTION-REPORT-2.md`; candidate | `f731c6406` |
| Verification 2: not yet passing (22 made; 10 new, 1 major) | `RULEBOOK-v1.7-VERIFICATION-2.md` | `59a0231ba306970429b32663fbef128245a0b4b316aa112cf1476ff0a6dbff75` |
| Correction 3 | `RULEBOOK-v1.7-CORRECTION-REPORT-3.md`; candidate | `9b48fc859` |
| Verification 3: 16 made; 6 new, all minor | `RULEBOOK-v1.7-VERIFICATION-3.md` | `e4f9c8e99706a1539dc7bed209e9af0e7431d6832e285d62ccdcf3dfbd6765bb` |
| Correction 4 (NV-1–NV-6 in the verifier's wording, decision 12:16:03Z) | candidate | `bef609a95` |

**Checks, all passing at `bef609a95`** (each written before the text it tests; a pass is evidence of strings, not of fidelity): `check_rulebook_v17_draft.py` (D1–D7), `check_rulebook_v17_text.py` (T1–T6: v1.6 kept line by line, header included; T2 maps each corrected block to its tests), `check_rulebook_v17_correction1.py` (25), `check_rulebook_v17_correction2.py` (22), `check_rulebook_v17_correction3.py` (15), `check_rulebook_v17_correction4.py` (6). Four tests were updated to superseding wording, each marked in its check.

## 3. Departures for the Principal to confirm (review T-15)

The candidate's "Departures from the draft" section lists them; at approval it moves to the approval record and leaves the rulebook.
1. **C-05 block 1:** §3 keeps v1.6's window as standing and gives X-7's limits only while X-7 runs; after X-7, 5 sources / about 4,000 lines apply again unless an amendment adopts others.
2. **The corrected blocks** (C-01 to C-07, as corrected after reviews L and T): each carries its matrix rows.
3. **L-14/T-18:** .2 and .4 neither home nor copy, reviewed as section text (the matrix had said "part of the home").
4. **L-23:** the SETTLEMENT pointer names sections by function; there is no settlement template file [V]; whether `CONSOLIDATION-BRIEF-TEMPLATE.md` is their home is decided at synchronisation.
5. **§14 dependency rows** added for the v1.7 records and tools.

## 4. Open items, with the GE's recommendations

1. **O4, the "proposed A7" phrases** (six in §6.4 and §10) and X-1's "within v1.6 spans": kept verbatim; rewording changes no figure. **GE recommends:** reword at synchronisation, together with `REVIEWER-INSTRUCTIONS.md`, as one checked change.
2. **Verification 3, observation 3:** may a verifier open an excluded-list source the Professor checked (decision 07:36:55Z)? §6.5 requires the verifier to read a relied-on passage whole, so without access such an edit cannot be verified. **GE recommends:** yes, limited to the lines the window's notes cite (the GE's recommendation of 07:36:55Z, not then decided). This bears on v1.6 now as well.
3. **"The stop list"** in the §13 row 10:33:02Z is not defined in the rulebook; it comes from that decision's question ("00-access/, sealed, hold-out, git history"). **GE recommends:** a pointer at synchronisation (minor; known).
4. **"The approval record"** (verification 3, observation 1): **GE recommends** the decision-record entry of v1.7's approval.
5. **Review rounds [V]:** three verifications, 10, 10 and 6 new defects, almost all in the GE's correction wording; minor-only counted as passing by the Principal (12:16:03Z). Recorded as a lesson for v1.8 (GE).

## 5. Conditions after approval

- **Synchronisation, in two parts. GE's disagreement with a single synchronisation now:** the consolidation's readers work under v1.6 from `REVIEWER-INSTRUCTIONS.md` and `CONSOLIDATION-BRIEF-TEMPLATE.md`; changing those during the consolidation would change their rules mid-review. So:
  - **during the consolidation:** the tools, each test-first and unused until activation: `claim_copies_check.py`, `line_ref_check.py`, `rulebook_extract.py` (X-6 only), `window_status.py`; and `RULEBOOK-v1.7-TRACEABILITY.tsv`;
  - **after the consolidation settles, before S0724:** the shared documents: A6 into `REVIEWER-INSTRUCTIONS.md`, the brief template, the window templates, O4's wording; the draft's Synchronisation section, corrected for the departures, is the list of targets.
- **A6:** its test on the five S0651 disagreements runs before A6 is in force; the results are reported.
- **Activation at S0724**, after the consolidation settles and synchronisation is verified; X-7 starts at S0724 with it; **X-6** only by its own approval line.

## 6. Limitations

- Every reviewer, verifier and coder ran on one model family; independence is in process only.
- String checks show the presence of wording, not its fidelity; fidelity rests on the three verifications.
- The minor defects of verification 3 were applied without a further verifier (decided 12:16:03Z).
- [P5]: v1.7's changes and X-7 enter together, so later measures judge the combination, not any one change.
- C-01's saving ("up to 67 rows" in C197–C200) is not established for claim copies alone [U].

## 7. Copy-ready decision text

> Principal decision on the Rulebook v1.7 approval package.
> 1. Rulebook v1.7 (`RULEBOOK-v1.7.md`, `bef609a95`) is [approved / not approved].
> 2. The departures (§3, items 1–5) are [confirmed / changed: …].
> 3. Open items: O4 reworded [at synchronisation / at approval]; verifier access to cited lines of an excluded-list source the Professor checked [allowed / not allowed]; the stop list pointed to at synchronisation [yes / no]; the approval record is the decision-record entry of this approval [yes / no].
> 4. Synchronisation in two parts: tools during the consolidation; shared documents after the consolidation settles, before S0724 [yes / no].
> This decision does not authorise synchronisation of shared documents during the consolidation, does not activate v1.7, does not put A6 in force before its S0651 test, and does not start X-6.
