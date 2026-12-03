# Rulebook v1.6: final assessment (three questions)

*2026-12-03, the Governance Engineer, on the adviser's text the Principal relayed ("put a hard boundary around rulebook development"). This paper **decides nothing**. It answers three questions so that the Principal can take the remaining decisions in one sitting. Detail stays in `RULEBOOK-v1.6-APPROVAL-DOSSIER.md` and the two options papers. Labels: [V] checked · [I] the GE's interpretation.*

## 1. What prevents v1.6 from being approved?

**One thing:** the Principal's own condition, **2026-12-02T22:19:11Z §2**: no approval before the S0651 coding test is completed and its results reported. The test is **running** now (Q-A6, 2026-12-03T11:06:40Z; coders C1 and C2). After it come one reconciliation round and the GE's report. [V]

Nothing else formally blocks approval. The open items (V5-2 to V5-6, the two owner claims) can be decided at approval or deferred (§3). Gates G2–G8 follow approval: publication, synchronisation (29 changes, each with a check) and activation at S0685. [V]

## 2. Which remaining items genuinely threaten research validity, reproducibility or source traceability?

**None of v1.6's open items does** [I]. V5-2 to V5-6, V5-7 and the owner claims concern how review findings are *measured and attributed*. They do not touch how sources are read, cited or settled. Approving v1.6 with them open would not weaken the research.

The genuine threats are **in the working book and the tools**, not in the rulebook [V: `CARRY-TO-S0685-ONWARD.md`]:
- **carry item 6:** five lines (§8.184, §8.186, map) lack the divergence now in §8.183 C4. This is a known **theory inconsistency**; it should be corrected before any section relies on them.
- **carry item 9:** the quote-check tool does not check "(Lnnn)"-form quotations (§8.180–§8.187: 0 checked) and has no position guard (it opened S0913 and S0915). This is a **source-traceability gap**: quotations in the newest sections are checked only by hand.
- **carry item 14:** later-source anchors (S0991, S2389, S0913, S0915, S0916) are unverified at this consolidation. This is a **traceability** item, to be checked when a consolidation opens them.

What v1.6 adds *for* validity is chiefly **independent settlement verification** (RQ-01): the X-2 evidence shows that the current checks caught none of the settlement-introduced defects (0 caught, 15 missed at this span). This is the main reason to activate v1.6 soon. [V: SETTLEMENT §6]

## 3. Which items can be deferred without compromising the research?

| Item | Defer how | Risk [I] |
|---|---|---|
| V5-2, V5-4, V5-5 | decide on the S0651 results, or take the recommended defaults at approval | none to the research; affects measurement only |
| V5-3, V5-6, Owner 1 | take the recommended options (A; A with C; B) at approval | none; they define the first detector and interim class figures |
| Owner 2 (N6-02) | a one-line record correction, any time | none; a traceability record |
| MV-0 | any time, with synchronisation | none; the version register |
| X-4, X-5 | not before the second v1.6 span (§13) | none; experiments |
| Workload, B-01, Part A's acceptance design | accepted limitations, already | none new |

## 4. The GE's position

- **Agreement with the adviser:** finish v1.6 with the minimum, freeze it, and return the main effort to the research. The Principal decides everything remaining in one sitting, when the coding results arrive. No more options papers.
- **One difference:** I do not recommend deferring the coding test. It is already running, so deferring it saves hours, not weeks. It is also the only empirical test of A6 and of the coding rules. If its results are poor, the minimum response is **not another correction round**: approve v1.6 with the affected coded fields reported as *unreliable* (the draft's own rule), and fix them later only if research needs them.
- **The freeze:** the repository already carries a methodology freeze (2026-08-01: "no protocol refinement … unless implementation exposes a genuine deficiency"). For the rulebook, a matching line:

> Rulebook v1.6 is frozen at activation. No v1.7 work is opened unless a defect blocks the research or threatens source fidelity or traceability; measurement refinements wait for evidence from at least two spans.

- **The one-sitting decision, after the results** (copy-ready at that time): the coding-test judgement; V5-2 to V5-6 and Owner 1 (the recommended options or defaults); Owner 2 and MV-0 (record corrections); approval; synchronisation authorisation; activation at S0685; the freeze line.
