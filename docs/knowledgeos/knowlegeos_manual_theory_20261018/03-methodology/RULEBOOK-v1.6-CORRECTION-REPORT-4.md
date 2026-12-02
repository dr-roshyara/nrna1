# Rulebook v1.6: fourth correction report

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T23:07:18Z: a fourth narrow correction round (Decision 1 with the GE's three-point addition) and synchronisation preparation, checks first, one fresh verifier, nothing applied before approval. **This is not approval**, not synchronisation, not activation. v1.5 remains authoritative; the Professor's consolidation of S0651–S0684 runs in parallel under v1.5 |
| Corrected | `RULEBOOK-v1.6-DRAFT.md` (rebuilt from `RULEBOOK-v1.5.md`: the same 18 v1.5 lines replaced and declared; two more inserted lines this round, the §6.4 synchronisation note and the §6.5 settlement duty for the class of each confirmed finding; the rest verbatim, in order) · `RULEBOOK-v1.6-TRACEABILITY.tsv` (207 rows: 156 carried, 6 modified, 12 extended; 10 rows marked "corrected 4:", each citing the decision) · `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` (V3-5 in place; §7) |
| New records | this report · `RULEBOOK-v1.6-CORRECTION-4-CLOSURE-MATRIX.md` (each claim with its check and the check's strength) |
| Unchanged | `RULEBOOK-v1.5.md`; `REVIEWER-INSTRUCTIONS.md`; `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md` (A6 and A7 as in the baseline: the new per-window class duty is the Professor's, not a reviewer's, so A7 needs no new line); verification reports 2 and 3 (sha256 checked, P17); the X-4 and X-5 text (P17) |
| The S0651 test baseline | `RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md` and `-AMENDMENTS.md`, byte-identical to the third-round text at `2e5189244`, frozen in `6e5dc6289`; this round does not touch them (P2). The S0651 coding test tests that baseline, not this round's text |
| Checks | `checks/check_rulebook_v16_correction4.py` P1–P18, committed before the corrections (`6e5dc6289`): 14 of 18 failed first; all 18 pass now |

## 1. Decision 1, as implemented

| Item | Where | What changed |
|---|---|---|
| NEW-4, V3-6 owners | matrix | four owners corrected (X-1 measures, §7 access, development agenda, status record) |
| NEW-6, V3-7 revised reason | §6.5 control 2 | judged *supported* or *not supported* by the second verifier; if not supported, to the Principal; a disposition is never withdrawn; no further reason |
| NEW-7, V3-1 first detector | §10 detected by | six-stage process order placing all 13 detector values; one stage has no internal order; a several-code field |
| V3-9, Decision 1 §3 | §10 detected by; open issues §7 | a finding without a recorded duty: detected by, Part B and first detector reported unavailable, not inferred; the three untestable on the S0651 set; S and O only with change-log records the Principal grants |
| NEW-13, V3-3 per-window class | §6.5; §10 | the Professor codes the class of each confirmed finding at the window settlement, in `SETTLEMENT.md`; otherwise unavailable |
| V3-2 locus | §10 reconstruction-miss class | the unpaired locus removed; "missing from both"; an item in the claims only is not a miss |
| V3-4 | §6.4 | the new item marked; a line states the marked items enter the reviewer instructions only at synchronisation |
| V3-5 | open issues | counts, statuses, "the revised §10 is untested" |
| V3-8 reconciliation | §10 | commissioner, visibility, the first coder's codes, the headline figure |
| N3, N6, N8, N12 strengthened | the check script | P3, P5 and P6, P10, P8 (closure matrix §2) |

## 2. Check strength (addition (a))

Seventeen checks are labelled [exact] in the script; P3 is [consistent], since it rests on the GE's authority table of owners. P5 is exact for what it tests: every detector value is placed. It does not test whether the order is right, so the closure matrix enters the order claims at the strength "consistent". **The claims they carry (NEW-4, V3-6, NEW-7, V3-1) stay unverified until the verifier confirms them.** No check here shows that a rule works in use.

## 3. Check defects and superseded checks

- **P3 at first:** its rule prefix carried leading spaces, while the line lookup strips them; corrected in the script, with a note. My first fix broke the script's syntax, which was then repaired; no check text changed.
- **Superseded in part by this decision, each with a note in its script:** round 3's N5, N6 and N14 now read the frozen baseline, which still holds the third-round text they test (P4, P5 and P7 test the new text); round 3's submission check U9 is pinned to its period (`e1de37007` to `6e5dc6289`); the consolidation decision check C2 hashes the frozen baseline copy, since the live draft is now changed. Every earlier check script passes.

## 4. Addition (b) and (c)

- **(b)** No change-log record has been granted for S and O yet; the GE will report any recorded codes in a granted record before the test and will not edit the evidence.
- **(c)** The S0651–S0684 review reports are on no copy list of this round.

## 5. Open

Verification by one fresh verifier, not the editor. Whatever it rejects or leaves open goes to the Principal; the GE commissions no second verifier and closes nothing. NEW-1, NEW-2 and NEW-14 wait for the X-4 and X-5 approval lines; A6 stays proposed and untested.
