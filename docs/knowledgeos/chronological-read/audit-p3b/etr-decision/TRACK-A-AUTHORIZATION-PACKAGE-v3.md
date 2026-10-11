# Decision package v3: when and how theory recovery reads the corpus

> **v3** is a narrow repair of v2 after the re-review `TRACK-A-PACKAGE-v2-REREVIEW.md` (REPAIR_REQUIRED, narrow: E1–E6). v1, v2 and both reviews are kept. Prepared 2026-10-11.
> **It decides and authorizes nothing.** No corpus content was read.
> FACT = cited · DERIVED = follows from cited facts · INFERENCE = judgement.
> "Early theory recovery" (ETR) is the former "Track A", renamed to avoid a clash with the "Track-A statement" at GL:1401.
> Abbreviations: GL = `P3B-GOVERNANCE-LOG.md` · P3b = `prompts/…p3b-phase1-continuation-protocol-v1.7.md` · ARCH = `KNOWLEDGEOS-RESEARCH-ARCHITECTURE.md` (frozen v1.2) · OP = `S-SERIES-OPERATING-PROTOCOL.md` · DA = `audit-p3b/20260925-S-SERIES-ARCHITECTURE-DECISION-PACKAGE.md`.

## 1. Question

The programme already places theory recovery in the S5a cross-object pass, the S5b corpus pass and a synthesis charter after S5b. Should part of that work start **earlier**, with agents reading corpus content before S5a and S5b, to recover the theory the corpus states?

## 2. What already exists

| Status | Fact | Source |
|---|---|---|
| FACT | Sequence: S5 BATCHES → **S5a CROSS-OBJECT PASS** → **S5b CORPUS PASS** → S5c hold-out unseal and scoring | P3b l.465-468 |
| FACT | The cross-object and corpus-level research passes are §9D/§9E. "This is not a corpus re-read (D-04)": they read the object records and the register, and read whole files only to check a specific candidate. They include a generator register (circularity, correction), blinded matched controls, and independence/recurrence at every scale | P3b §9D l.738, §9E l.757-761, §9E.1 l.824, §9E.2 l.842, §9E.3 l.922 |
| FACT | **OMQ-14 (reading scope) was decided by the human as per-label** (G-LOG-0017). A corpus-wide re-read would restart P1, which D-04 forbids | GL:403; P3b l.646-649 |
| FACT | The human's recorded direction for theory synthesis (four layers) is informational and non-normative, "Applicable post-S5b only"; its method charter comes after S5b | GL:561-616 (G-LOG-0028) |
| FACT | Frozen v1.2 has two contexts. Phase 1 runs source → reconstruction → object → thread, with "no stage is skipped" (RA-14). Under RA-13, Phase 2 may start before Phase 1 completes, from a Phase-1 theory object, thread or cluster. 2A Theory Recovery "includes targeted search outside the immediate file window" | ARCH:52-73, 89-99, 109, 304-306, 365 |
| DERIVED | ETR as direct claim extraction from sources matches Phase-1 1A/1B work more than Phase 2A, unless it starts from Phase-1 objects | from the row above |
| DERIVED | RA-15: four epistemic statuses, never collapsed (FACT). RESEARCH-LEDGER: the pass-0 material (20 unaudited S4 objects) is "at most HYPOTHESIS" (l.8). An entry reaches HYPOTHESIS only when all its fields are filled (l.43), so entries with missing fields stay at OBSERVED/EXPLORATORY | ARCH:306; RESEARCH-LEDGER.md:8, 43-56 |
| FACT | Decision A1 (an architecture above v3.5 + P3b?) is undecided. **A** keeps v3.5 + P3b with no architecture above them; **DEFER** keeps current governance by default; **B/C** adopt v1.2. A3 places theory verification; A4 decides which gates apply | GL:1380; DA l.27-31, 265-281 |
| DERIVED | **No corpus-read path is open now.** Every act from G-LOG-0110 to 0117 lists "corpus reads" as not authorized, and OP:226 requires a human act. GL:391 is a restriction (discovery population only, for S4 onward), not a standing channel | GL:1715-1908; OP:226; GL:391, 431 |
| FACT | The only corpus reader, `scripts/p3b_read_source.py`, accepts only S4/S5/PX run and batch identifiers, and logs into `ledger-p3b-r2` (production) or `pilot-s5-decomp` | l.101-102, 118-122, 197 |
| FACT | G-LOG-0117's quiet period (F5) stops every session on PROD and its worktrees during run-3 | GL:1896; G-LOG-0116 |

## 3. Contamination channels if ETR reads early

Theory read now could steer work that must stay blind to it:

1. **The P1–P3 pre-registration amendments.** G-LOG-0117 Decision D is OPEN (GL:1907).
2. **The H-19 THRESHOLD predictions**, not yet persisted (GL:389). The seal check guards hold-out reads; it cannot stop theory-informed predictions.
3. **The 48 PENDING S5 contract clauses and the G3 contract text** (GL:1905).
4. **The S5 error audit (θ_E) and the H-06 acceptance reviewers.**

**Mitigation (firewall):** no session or reviewer that has seen ETR output writes or reviews items 1–4, and the human decides items 1–4 before reading ETR results, or records that they did not. For channel 2, persisting the predictions before any ETR read **may reduce** the risk. **Whether that is feasible and allowed under the H-19 addendum's timing is unverified.**

## 4. Decisions

**D-ETR-0 (stands alone; yes or no): engineering only (O2), no corpus reads.** It covers a claim schema, manifest tooling and an ETR reader with its own run id and log outside the production ledgers, plus tests on synthetic text. Caveats (INFERENCE):

- §9E reads object records, so an ETR reader does not obviously speed up §9E.
- **The claim schema must extend the §13.6 research-register schema, not add a second one** (ES-005.4).
- If O2 touches the shared `p3b_read_source.py`, it changes an instrument G3 still has to bind. Build a separate reader, or leave the shared one untouched.

**D-ETR-1 (choose one): the main path.**

| Option | What happens | Corpus read | Prerequisites |
|---|---|---|---|
| **O1: existing design** | theory recovery in S5a/S5b (§9D/§9E), synthesis per G-LOG-0028 after S5b | none before S5a | none |
| **O3a: early reads via a P3b amendment** | a bounded one-thread pilot; discovery population only; H-19 sealed; a reviewed manifest first; §9E.1/§9E.2 controls applied; the firewall of §3 | yes, bounded | **reverses the human's OMQ-14 decision** (G-LOG-0017) by a P3b amendment with its own review and act; the ETR reader (D-ETR-0) |
| **O3b: early reads as v1.2 Phase 2 under RA-13** | as O3a, governed by v1.2 | yes, bounded | the Decision A package (DA) with A1 = B or C, A3 and A4 decided there; the OMQ-14 reversal; the ETR reader |
| **O4: reject early reads** | as O1, recorded as a rejection | none | none |

**D-ETR-2 (only for O3a/O3b): firewall.** Confirm §3's firewall as a condition of O3. It is part of O3a/O3b, so declining it means not choosing O3. Choosing O3 also implies D-ETR-0 = yes, because O3 needs the ETR reader.
**D-ETR-3 (only for O3a/O3b): scope of 2C.** Does the authorization include formalisation and the SAT/SMT or counterexample checks on extracted claims (Phase 2C), or only extraction?
**D-ETR-4 (only for O3a/O3b): H-19 timing.** Persist the THRESHOLD predictions before any ETR read, if the addendum allows it. Its feasibility must first be verified.

## 5. Recommendation (INFERENCE)

- **D-ETR-0: yes**, narrowly: a separate reader and a schema extension only. It is low-risk preparation, but its value is modest (see the caveats).
- **D-ETR-1: O1.** Early reads would reverse a human scoping decision (OMQ-14) and open four contamination channels. The gain is time, not evidence. Choose O3a only if you judge the time to S5a too long. In that case decide D-ETR-2 to D-ETR-4 first.
- **Correction to earlier advice in this session:** I said goal A, reconstructing the stated theory, was "not being done". That was wrong. It is designed: S5a/S5b (§9D/§9E) plus the post-S5b synthesis. It is scheduled later, not missing.

## 6. Act text

- **D-ETR-0 yes:** "Authorize ETR engineering only: an RA-15-compatible extension of the §13.6 register schema; manifest tooling; a separate reader with its own run id and log outside the production ledgers; synthetic tests. No corpus reads; `p3b_read_source.py` unchanged; all work outside PROD's `.git`. Does not authorize corpus reads, P3b changes, pre-registration changes or G3–G5."
- **D-ETR-1 = O1:** "Theory recovery follows S5a/S5b (P3b §9D/§9E) and G-LOG-0028 after S5b; no early corpus reads."
- **D-ETR-1 = O3a:** "Authorize a P3b amendment draft that widens the reading scope beyond the per-label OMQ-14 decision (G-LOG-0017), for a bounded one-thread early-recovery pilot under the D-ETR-2 to D-ETR-4 conditions. The amendment itself needs review and a separate act before any read."

## 7. Review traceability

| Finding | Response |
|---|---|
| v1 1–11 | see v2 §8 |
| v2 E1 | §1, §2 rows 1–2, §4: S5a/S5b corrected |
| v2 E2 | §2 row 3; O3a/O3b name the OMQ-14 reversal |
| v2 E3 | O3 split into O3a and O3b |
| v2 E4 | §3 "may reduce; feasibility unverified"; D-ETR-4 |
| v2 E5 | D-ETR-0 caveats |
| v2 E6 | D-ETR-0 separate yes/no; O1 vs O4 kept distinct only as a record |
| v1 #5 | the 2A "outside the file window" and "cluster" points; the DERIVED row |
| v1 #8 | "each past read had its own act" removed |
| v1 #9 | §9E.1/§9E.2 applied in O3a |
| v1 #10 | D-ETR-3 scopes 2C; O3a has act text |
| v1 #11 | the ledger cap attributed to l.8 and l.43; the F-lane overlap is still not inspected (boundary) |
| v2 "P2 stated" | dropped; P2 is not part of this package |
| DA citation | corrected to l.27-31 |
| v3 recheck (PASS_WITH_LIMITATIONS, `TRACK-A-PACKAGE-v3-RECHECK.md`) | post-recheck edits applied exactly as its items specify: the RESEARCH-LEDGER row tagged DERIVED and narrowed (item 1); the DA range l.27-31; the D-ETR-0 act "outside PROD's `.git`" (item 3); D-ETR-2 reworded as a condition, with the D-ETR-0 coupling (independence finding). Item 2 (RA-13 wording) and item 4 (no O3b act text) were accepted as is |
