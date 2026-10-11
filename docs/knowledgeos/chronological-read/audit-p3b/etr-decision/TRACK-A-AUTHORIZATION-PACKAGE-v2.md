# Decision package v2: when and how theory recovery reads the corpus

> v2: a repair of v1 (`TRACK-A-AUTHORIZATION-PACKAGE.md`, kept) after the independent review `TRACK-A-PACKAGE-REVIEW.md` returned REPAIR_REQUIRED (findings 1–11). Prepared 2026-10-11. **Decides and authorizes nothing.** No corpus content was read. FACT = cited. INFERENCE = judgement. "Track A" is renamed **early theory recovery (ETR)** to avoid a clash with the existing "Track-A statement" (GL:1401).
>
> Abbreviations: GL = `P3B-GOVERNANCE-LOG.md`; P3b = `prompts/…p3b-phase1-continuation-protocol-v1.7.md`; ARCH = `KNOWLEDGEOS-RESEARCH-ARCHITECTURE.md` (frozen v1.2); OP = `S-SERIES-OPERATING-PROTOCOL.md`.

## 1. Question

The programme already plans theory recovery **after** S5. Should part of it start **earlier**? Agents would read corpus content before S5a/S5b, to recover the theory the corpus states.

## 2. What already exists (FACT; v1 understated this)

| Fact | Source |
|---|---|
| **Cross-object and corpus-level research passes are already designed** for after S5a. They work on the object records; "this is not a corpus re-read (D-04)": whole files are read only to check a specific candidate. They include a generator register (circularity, correction) and blinded matched controls | P3b §9D (l.738), §9E (l.757-761), §9E.1 (l.824), §9E.2 (l.842), §9E.3 (l.922) |
| A corpus-wide re-read would restart P1, which D-04 forbids; a wider reading scope is open question OMQ-14 | P3b l.646-649 |
| **The human's recorded direction for theory synthesis** (four layers) is informational and non-normative, "Applicable post-S5b only"; the method is to come in a charter after S5b | GL:561-616 (G-LOG-0028) |
| Frozen v1.2 has two contexts. Phase 1 (Historical Reconstruction & Evidence) covers source → reconstruction → theory object → thread, with "no stage is skipped" (RA-14). Phase 2 (Theory Recovery, Construction & Validation) may start before Phase 1 completes (**RA-13**), but **only from a Theory Object or Thread that Phase 1 has produced** | ARCH:52-73, 89-99, 304-306, 365 |
| RA-15: four epistemic statuses, never collapsed. RESEARCH-LEDGER status rules cap unaudited material at OBSERVED/EXPLORATORY | ARCH:306; research/RESEARCH-LEDGER.md:43-56 |
| Decision A1 (an architecture above v3.5 + P3b?) is undecided. Option A = none, "operationally identical" to DEFER. Only **B or C** adopt v1.2; **A3** places theory verification (Phase 2 under RA-13 or not); **A4** says which gates apply | GL:1380; 20260925-S-SERIES-ARCHITECTURE-DECISION-PACKAGE.md:31-35, 265-281 |
| Every act from G-LOG-0110 to 0117 lists "corpus reads" as not authorized. OP: builders and reviewers read no corpus bytes "unless a human act authorizes it". **Derived:** no corpus-read path is open now. GL:391 is a restriction (discovery population only, for S4 onward), not a standing channel; each past read had its own act | GL:1715-1908; OP:226; GL:391, 431 |
| The only corpus reader, `scripts/p3b_read_source.py`, accepts only S4/S5/PX run and batch identifiers and logs into `ledger-p3b-r2` (production) or `pilot-s5-decomp`. **It cannot serve ETR without a tool change** | p3b_read_source.py l.101-102, 118-122, 197 |
| G-LOG-0117's quiet period (F5) stops every session on PROD and its worktrees during run-3 | GL:1896; G-LOG-0116 |

## 3. Contamination channels (FACT for the open items; INFERENCE for the risk)

Theory read now could steer work that must stay blind to it:

1. **The P1–P3 pre-registration amendments.** G-LOG-0117 Decision D is OPEN (GL:1907).
2. **The H-19 THRESHOLD predictions**, not yet persisted (GL:389). The seal check guards hold-out *reads*; it cannot stop theory-informed *predictions*.
3. **The 48 PENDING S5 contract clauses** (G3, GL:1905), and the G3 contract text generally.
4. **The S5 error audit (θ_E) and the H-06 acceptance reviewers.**

**Mitigation, if ETR runs early:** a session and person firewall. No session or reviewer that has seen ETR output writes or reviews items 1–4. The human decides 1–4 before reading ETR results, or records that they did not.

## 4. Options

| Option | What happens | Corpus read | Contamination | Cost |
|---|---|---|---|---|
| **O1: follow the existing design (no change)** | theory recovery through P3b §9D/§9E after S5a and synthesis after S5b (G-LOG-0028) | none now | none | waits for G2 → G5 |
| **O2: engineering only now** | design the ETR claim schema on RA-15, the manifest tooling, an ETR-capable reader (with its own run id and log, outside production ledgers) and tests on synthetic text | none | none | moderate; makes O1/O3 faster later |
| **O3: early theory recovery as a P3b amendment** | a bounded one-thread pilot through an amended reader, discovery population only, H-19 sealed, a reviewed manifest first, the firewall of §3 | yes, bounded | managed by the firewall; channel 2 remains a residual risk | high: needs A1 = B/C, A3 and A4, a P3b amendment (OMQ-14), reader engineering and scheduling around run-3 |
| O4: reject | as O1, recorded as a decision | none | none | — |

## 5. Decisions required

| # | Decision | Notes |
|---|---|---|
| D-ETR-1 | O1 / O2 / O3 / O4 | — |
| D-ETR-2 (only for O3) | Decision A1 = B or C, A3 = theory verification assigned to Phase 2 under RA-13, A4 = which gates apply | coupled with D-ETR-1; A or DEFER makes O3 impossible |
| D-ETR-3 (only for O3) | the P3b amendment widening the reading scope (OMQ-14), and the firewall of §3 | a P3b change needs its own review and act |
| D-ETR-4 (only for O3) | when H-19 THRESHOLD predictions are persisted relative to ETR reads | persisting them **before** any ETR read removes channel 2 |

## 6. Recommendation (INFERENCE)

- **O2 now, O1 as the main path.** O2 adds value without reading any corpus content: the claim schema, manifest tooling and reader would serve §9E later and shorten the post-S5a phase.
- **O3 only if you judge the time to S5a too long.** If so: first A1 = B/C with A3 and A4, then persist the H-19 predictions and freeze P1–P3, then the P3b amendment with the firewall, then a one-thread pilot.
- **Correction to earlier advice in this session:** I said goal A (reconstructing the stated theory) was "not being done". That was wrong. It is designed as P3b §9E plus the post-S5b synthesis; it is scheduled later, not missing.

## 7. Exact text for an act

- **O2:** "D-ETR-1 = O2: authorize ETR engineering only — the claim schema on RA-15, manifest tooling, an ETR-capable reader outside the production ledgers, and synthetic tests; no corpus reads; nothing in PROD's `.git` during run-3 windows. Does not authorize corpus reads, P3b changes, pre-registration changes, G3–G5."
- **O1/O4:** "D-ETR-1 = O1 (or O4): theory recovery follows P3b §9D/§9E after S5a and G-LOG-0028 after S5b; no early corpus reads."

## 8. Review traceability

| v1 finding | v2 response |
|---|---|
| 1 | §2 rows 1-2; option O1 |
| 2 | §2 row 3 |
| 3 | §2 rows 7-8; O2 builds the reader |
| 4 | §5 D-ETR-2 |
| 5 | §2 row 4; Phase-2 status no longer asserted |
| 6 | §3 |
| 7 | P2 stated as a separate study; no "without compromising" claim |
| 8 | §2 row 6 marked "Derived"; GL:391 called a restriction |
| 9 | §2 row 1 (§9E.1/§9E.2 reused) |
| 10 | §4 O1–O4 |
| 11 | renamed ETR; ledger status cap in §2 row 5. A possible overlap with F-lane theory work was **not inspected** (boundary) and is left open |
