# Principal decision sheet: V-12, V-12b, G-0.1, G-0.2 (2026-10-17)

> # DECISION SHEET — the Principal answered all four decisions on 2026-10-17, in session (§9). They take effect when the Principal records them in the PROD governance log. Session A has not written to the log

**Labels used throughout:**
- **[F]** verified fact, with its source;
- **[I]** interpretation;
- **[R]** researcher recommendation;
- **[U]** unresolved question;
- **[D]** Principal decision required.

**Companion:** the full packet `20261017_S-SERIES-PRINCIPAL-DECISION-PACKET.md`, r3.1, uncommitted. r3 was sha `5b7945e4…`. It was updated **after** this sheet was first written, to add the canary and AM-2 evidence, giving r3.1 = `bdc4e3ae…`. r3.2 = `e48feea2…` corrects only the run-3 wording: Decision C is DEFERRED (GL l.1906). r3.3 = `74425dd3…` marks the G-0 recommendation as superseded by §4a. Verified 2026-10-17. This sheet covers only the four priority decisions, in more depth.

**How the Principal's instruction of 2026-10-17 was read [I].** "I accept the recommendation of above writing" was taken as accepting the *procedure*: prepare this sheet, starting with V-12 and G-0.1, and record each decision separately. The text accepted says itself "No decision is made by this prompt". No option below is treated as chosen.

## 1. Executive summary

You are asked four separate questions. They decide whether the programme's "before the data" rules can be applied at all, and whether it can still reach a meaningful positive verdict.

| # | Question | Recommendation [R] |
|---|---|---|
| V-12 | When does reading material count as "S5 data", the point after which the rules may no longer be changed? | (a) when reading results are first submitted for your acceptance decision |
| V-12b | Must the sessions that write pre-reading theories or hold-out predictions be kept away from the corpus? | Yes, with tooling built first |
| G-0.1 | May the sealed hold-out be scored at all, after the 2026-09 incident? | **(C) defer** (revised, §4a), until the exposure questions and the feasibility of the safeguards are settled. **Must be decided before any S5 data** |
| G-0.2 | Must a "robust theory" verdict include a confirmed out-of-sample prediction? | Yes (V-2 (ii)) |

**Key finding [F + I].** Four of the five containment controls for scoring **cannot be enforced with today's tools** (§4). An in-principle "yes" is therefore safe only if it is explicitly separate from preparing, unsealing and scoring.

## 2. Verified current state

- **[F] Research worktree.** `nrna1-s5-g1`, branch `s-series/s5-r7-v29-repair`, HEAD `7ba2b33a2`. Uncommitted:
  - the packet r3.3 (`74425dd3…`);
  - the Kind P note addendum;
  - the readiness report (untracked);
  - this sheet (untracked).
- **[F] Authoritative governance log.**
  - The PROD copy `docs/knowledgeos/chronological-read/P3B-GOVERNANCE-LOG.md` on branch `election-flow-updated`: 2,231 lines, sha `abfe543f…`.
  - Its only uncommitted change is the Principal's heading edit, "G-LOG-0141 allowed only for professor".
  - The worktree copy is stale (it ends at G-LOG-0110) and is not authoritative (packet D1).
  - PROD HEAD is now `d2ac9b372`, an F-series lane commit that touches nothing used here.
- **[F] Research state.**
  - 0 of 1,975 labels measured.
  - The verdict criteria v1.8 are a **proposal**, not adopted (G-LOG-0140).
  - S5c (hold-out scoring) is prohibited (GL l.848).

## 3. V-12 — What counts as "S5 data"

- **Question [D].** Every pre-data deadline says "before any S5 data". The phrase appears from GL l.1919 onwards and in your own words, "before any S5 data is accessed" (GL l.2210). No document defines it (v1.8 l.70). Which definition applies?
- **What the records distinguish [F].**
  - reading inputs (slices, bundles): P3b l.1862;
  - raw S5 outputs: ledgers, e.g. OB0004-R2 with 5 objects and 36 records (GL l.884);
  - adjudicated outputs, put to the H-06 human acceptance decision: snapshot input "H-06-accepted batches only" (GL l.797);
  - derived results (v1.8 l.139);
  - the hold-out, under its own regime (B1 l.87).
- **The phrase "adjudicated S5 data"** appears in B1 l.97 ("ML: none before adjudicated S5 data") and OP l.194 ("Before adjudicated S5 data exists: no ML for theory claims"). **[I]** Both sentences gate the use of ML, so they support the adjudication reading only by analogy.
- **Outputs from failed runs and canary runs exist and were seen [F].**
  - OB0004-R2 was authorized as a production run "up to AUDITED" (G-LOG-0046, GL l.864–874). It FAILED before any H-06 decision (GL l.887, l.921, l.955).
  - The S5 canary runs (OB0012 attempts 1 and 2, OB0114; GL l.1660–1713) also produced outputs, which were read. The canary act explicitly did **not** authorize "any §21 audit or H-06 act" (GL l.1670).
  - **No S5 output has ever been put to an H-06 decision** on this record.
- **The strongest support for (a) [F]: AM-2** (GL l.1695): "a label is **measured** iff its batch attempt reached BATCH-PASS and was ACCEPTED (VERIFIED → §21 AUDITED → H-06 ACCEPTED); failed or retired attempts are never measured … 0 labels are measured today".
  - Every later record still treats the deadline as open (e.g. GL l.1934–2125, l.2179).
  - **[I]** Either the writers meant adjudicated or counting data, or they repeated the phrase without considering the question. Both readings are possible.

| Option | Meaning in practice | Deadlines | For | Against |
|---|---|---|---|---|
| **(a)** | S5 data = reading results **submitted to your H-06 acceptance decision**, plus everything derived from them. The deadline passes at the first submission, recorded in `audit-p3b/S5-ACCEPTANCE.jsonl` | **Open now.** It closes at a visible, auditable event | Consistent with all later records and with AM-2's definition of "measured" (GL l.1695). The first point at which a human *must* see measured outcomes | A **disclosed interpretation** of "accessed", not its literal meaning. Raw outputs seen before adjudication are handled only through V-12b |
| **(b)** | v1.8 "narrow": S5 labels, outputs and results derived from them, counted from first access | **Possibly already passed** (OB0004 and canary outputs were seen). Every later pre-data decision, including the prereg_v2 amendments, becomes a disclosed re-registration | Closest to the literal "accessed" | Contradicts how every later record behaved. It would cast doubt on the frozen pre-registration |
| **(c)** | v1.8 "broad": also the prepared reading inputs | As (b), and additionally: the G-LOG-0141 extension (Professor, 20-FAMILIES) reaches S5 inputs | Maximum caution | Needs a ruling on the Professor's exposure and on the G-LOG-0140 fragment print |

- **Consequences.**
  - (a) keeps D2, KP-1…4, D3 and every other V-decision decidable "before S5 data".
  - (b) and (c) turn them into re-registrations, which must be disclosed (v1.8 l.386) and reviewed for symmetric effect on both outcomes (v1.8 l.384–385, V-6).
- **Recommendation [R]: (a), recorded as an interpretation of "accessed"**, with V-12b alongside it.
- **Would invalidate it [U]:** evidence that the Principal intended "accessed" literally, or that any S5 output was ever put to an H-06 decision.

## 4. G-0.1 — May the sealed hold-out be scored?

**What is established [F] (GL l.810).**
- A reviewer, testing an allowlist, ran the quarantine scanner over `20-FAMILIES/`. Its path output printed **one family file name** for a label not in the discovery index, "probably a hold-out label name".
- The name reached only that reviewer agent's tool output. It is "not in the review report, in any repository artifact or commit, or in the orchestrator's or any S5 agent's context".
- The reviewer produced no research records and has ended. The cause was fixed (M1/M2, G-LOG-0043; commits `1be95f075`, `145e8a2e4`, GL l.821; later remediation `953754457`, l.858).

**The ruling [F] (GL l.848).**
- "A — seal breach. H-19 stays SEALED … no unseal, no S5c scoring, no use of H-19 predictions … S5c requires a separate human decision."
- ADD §6 (l.162–163): "the human then decides whether predictions may still be scored." That decision has never been taken (P3B-ESC-0001 open).

**What is inferred or unknown.**
- [I] The exposure is the smallest kind possible: one probable name, no content, in a reader that held no theory role.
- [U] Whether the reviewer's transcript still exists.
- [U] The reviewer's session id: **no id is recorded** (GL l.808–810).
- [U] Whether anyone has read that transcript since.
- **Not claimed:** that the incident was harmless. The containment rests on the record at l.810.

**Can the containment controls be enforced today?** (read-only check; file:line evidence held in the worker report)

| Control | Today | What is missing |
|---|---|---|
| C1 the exposed reviewer takes no further role | **No** | No session id in the record, so the bar cannot be checked. Recover the id from the orchestrator's transcript and record it |
| C2 predictions frozen and hashed before the unseal | **Partly**: `p3b_s5_freeze.py` hashes the TEST-DEFINED prediction set once, and refuses unless SEALED and refuses to overwrite | The hash is not written to the governance log automatically; a log entry must precede the unseal. Kind P candidates are not covered |
| C3 blind scoring by a corpus-naive session | **No** | No scoring script exists (ADD §7 defines only the rules). There is no definition of "corpus-naive" and no read log for general sessions |
| C4 all labels included; optional count-only exclusion | **Partly**: seal checks, the quarantine scanner and the h19 guard are counts-only since the M2 fix | No tool fixes an exclusion set in advance |
| C5 a single unseal | **No** | No tool writes UNSEALED, and nothing guards against a second unseal except discipline |

**Four separate permission levels** (each needs its own act; none implies the next):

| Level | Existing gate [F] | Status |
|---|---|---|
| L1 permission in principle to score | GL l.848 "S5c requires a separate human decision"; ADD §6 | **This decision** |
| L2 build and preflight the controls (C1–C5 tooling, EP-01 plan) | none defined | A separate authorization, after L1 = yes |
| L3 unseal | ADD l.264 (a human act in the governance log); B1 l.87 ("its own future human act", only after a candidate theory is frozen) | Far future: needs a frozen theory, which needs S5, S5a/S5b and the recovery pass |
| L4 execute scoring | ADD l.265–266 ties it to the unseal | **[R]** make it a separate act as well |

**Options.**
- **(A) L1 = yes under containment.**
  - L1 turns the GL l.848 prohibition into a **conditional permission that takes effect only at L4**.
  - Until then all three l.848 clauses stay in force unchanged: no unseal, no S5c scoring, no use of H-19 predictions. B1 l.87 still requires a frozen theory and a separate act before any use.
  - **P3B-ESC-0001** stays OPEN with the L1 ruling attached. It is closed only at L4, or by your separate act.
  - Conditions:
  - C1–C5 must be **built, reviewed and verified (L2)** before any L3 act;
  - primary analysis: all hold-out labels included;
  - any exclusion only by a count-only script fixed before the unseal;
  - **Verdicts reachable:** ROBUST, NO COHERENT THEORY FOUND, OPEN.
- **(B) Keep the prohibition.**
  - ROBUST is unreachable under the proposed V-2 (ii), and, on the [I] reading that ROBUST corresponds to P3b's THEORY-SUPPORTED, under the adopted P3b as well (it needs scored hold-out predictions, l.1388–1389).
  - **Verdicts reachable:** NO COHERENT THEORY FOUND (only if every candidate is disposed) or OPEN.
- **(C) Defer.** Same practical effect as (B) for now. A decision is needed before any candidate theory is frozen.

**Recommendation [R]: (A), at level L1 only.**
- Reason: the rule anticipates exactly this ruling (ADD §6), the exposure is minimal and recorded, and containment keeps the hold-out's purpose.
- Nothing is unsealed, nothing is weakened, and no pre-registration changes.

**Would invalidate it [U]:**
- the exposed name turns out to have reached any theory-relevant session;
- the C1/C3 controls cannot be built (then the verdict wording must carry the limitation, or fall back to (B)).

**Statistics [I].** Including all labels avoids having to identify the exposed one. Excluding one of roughly 45 hold-out concepts would leave the Holm family unchanged and cost negligible power, if no stratum falls below n_s ≥ 10 (GL l.654). The figure of 45 is from G-LOG-0141 and `audit-p3b/20260924_2244_s5-feasibility-decision-record.md` l.59; it was not checked against the seal.

### 4a. Revised recommendation on G-0.1 (2026-10-17, later the same day): **(C) defer**, with defined criteria for reconsidering

**What changed [F].**
- The PROD governance log grew to 2,306 lines (sha `b1a36f0b…`). The new uncommitted entry is "G-LOG-01xx — Principal Authorization for Session B", unnumbered, applying to Session B only.
- Its §6 says "the two previously disclosed runs of `discovery_filter.py` and `corpus_filter.py`" of 2026-10-17 "must be assessed". No operator is named. It adds that a count-only check may show "previously read material may have been affected".
- **[I]/[U]** The entry never names H-19, so it is not established that its "sealed lists" are the H-19 seal. If they are, this is a **second unresolved potential-exposure question**; the unidentified reviewer of GL l.810 is the first.

**Why (C) now [I/R].** This is a value-of-information argument.
- Scoring itself can happen only after a candidate theory is frozen (B1 l.87), far after S5. **But G-0.1 still has a pre-data deadline** (corrected after review):
  - G-0.2 and KP-1 are pre-data decisions whose sensible choice depends on G-0.1. Under (ii), a later G-0.1 = (B) would leave only OPEN or NO COHERENT, and G-0.2 and KP-1 could no longer be revisited after the data.
  - Under V-13 (α), the charter, including its freeze and corroboration steps, must be fixed before any S5 data.
  - **Therefore: (C) now, but G-0.1 must be decided before any S5 data.** G-0.2 = (ii) should then be recorded with the explicit proviso: "if G-0.1 is later (B), V-2 is revisited before any S5 data".
- D2, D3 and V-12 do not depend on it.
- Deferring now costs little, while the information that would make the decision safer can be gathered first:
  - the exposure status;
  - which safeguards can be enforced.
- Deciding (A) today would rest on a containment claim that cannot yet be verified, and on four safeguards that exist only on paper.
- **Fair counterweight.**
  - (A) states early that the robust route is intended, which steers the design of the charter and the L2 controls.
  - (A) at L1 already required L2 before any L3, so it was itself conditional.
  - The real difference is whether the in-principle permission is given *before* or *after* the exposure questions are answered.
  - Under (C), the same design steering needs a separate act commissioning the feasibility work.
- (B) is not recommended: it would permanently close the robust route before the evidence on exposure is in.

**Minimum evidence before you reconsider** (a feasibility record, documents and counts only, with no sealed content opened):
1. **Reviewer session.** Identify the session id of the GL l.810 reviewer by a **reviewed** script that parses only id fields from the orchestrator's transcript metadata and prints ids only, never tool outputs. That transcript contains the exposed name. Even running the script opens that file, so it needs **its own authorization act**, with a named operator who does not read the output beyond the ids. If the id cannot be identified, record that finding and its consequence.
2. **Session B runs.** The outcome of the Session B filter-run assessment (G-LOG-01xx §6), reported as counts or booleans only.
3. **Controls.** An EP-01 design for C1–C5 with, for each control, an enforceability test that can fail, reviewed. Design only; building is a separate act.
4. **Charter.** A statement of where the freeze act sits in the recovery charter (see §13).

**When to reconsider [R]:** **before any S5 data**, and before the recovery charter is finalised (under V-13 (α) these coincide). Gathering the evidence above needs a separate act commissioning the feasibility work.

**What remains prohibited under (C):** any unseal, scoring or use of hold-out predictions (GL l.848, unchanged); identifying the exposed label; any read of sealed lists, transcripts containing the name, or quarantine content. P3B-ESC-0001 stays open.

**Consequence.** While deferred, ROBUST stays out of reach under V-2 (ii). Only NO COHERENT THEORY FOUND (if every candidate is disposed of) or OPEN remain reachable. This is a temporary state, not a final one.

## 5. G-0.2 — Must "robust" include out-of-sample confirmation?

- **Question [D].** Proposal v1.8, V-2:
  - (i) a core of pre-registered Kind P claims may be robust without any out-of-sample test, with that limitation stated;
  - (ii) the core must contain at least one confirmed out-of-sample prediction (CA-9).
- **The adopted sources [F]** require corroboration before the verdict, in that order:
  - OP §27 (l.273) and §13 (l.152): "theory candidate → independent corroboration → … final verdict";
  - B1 l.87: the hold-out "is the corroboration set".
  - (i) is therefore a **recorded departure** (v1.8 l.394).
- **What each verdict would mean [I].**

| Verdict basis | Says something about | Strength |
|---|---|---|
| (i) Kind P core only (H1, H2, H4; v1.8 l.65) | mainly how the corpus was **written** and revised (T_P is a process theory). H1's reading is less clearly process-only [I] | No out-of-sample test. H2 partly measures the reading protocol itself (Kind P note Q3) |
| (ii) with hold-out confirmation | KnowledgeOS **content** claims, tested on unseen material | Out-of-sample **within the programme** only. The hold-out comes from the same authors and programme, and covers the corpus **periphery**, not a representative sample (P3b L-9, l.3087) |
| independent replication | content claims on material from other authors or projects | Not available in any option (RA-15 D defeaters "same author / programme", ARCH l.418–424; v1.8 V-4) |

- **Risks [I].**
  - Selection bias: the hold-out is not a random sample.
  - Dependence: same authors, so shared style and ideas.
  - Generalisation: no claim beyond this corpus (v1.8 P-1).
  - An in-programme hold-out is **never** described as independent replication.
- **Dependency.** (ii) yields a positive verdict only if G-0.1 = (A).
- **Recommendation [R]: (ii).**
- **Would invalidate it [U]:** G-0.1 = (B) permanently. Then (ii) caps the verdict at OPEN or NO COHERENT, and (i) is the only, weak, positive route.

## 6. V-12b — Separating the roles of pre-reading writers

- **Question [D].** Must the sessions that draft or formalise a pre-reading (Kind P) candidate, or write hold-out predictions, be free of exposure to corpus sources, reading inputs and unadjudicated S5 outputs?
- **Why [I].** It closes an information-flow channel: corpus → session → "prediction" → test. Without it, someone can read the raw text and register a "prediction" that is really a description. The test then has no power to fail.
- **Existing rules [F].**
  - G-LOG-0141 item 5 bars the Professor from linkage judging, measurement, auditing and writing hold-out predictions.
  - All other sessions are under O1, "no early corpus reads" (G-LOG-0125, GL l.2010; G-LOG-0141 item 6), and OMQ-14 (GL l.2217).
  - V-12b adds a **role-bound, auditable check** to that prohibition. It closes the gap for sessions exposed earlier, e.g. through the discovery phases, the canary or reviews.
- **Proposed testable wording [R]:**
  > "A session may draft or formalise a Kind P candidate, or write a hold-out prediction, only if (1) its session id is recorded in the governance log with that role; (2) an audit of its transcript shows no Read, Grep, Glob or Bash access to corpus or corpus-derived paths (`docs/knowledgeos/brainstorming/**`, `docs/knowledgeos/knowledgeos-s-series-theory/**`, `20-FAMILIES/**`, `02-FILES*`, `_batch_input*`, `ledger-p3b-r2/**`, `pilot-s5-decomp/**`, `audit-p3b/S5-*.jsonl`) and no hold-out material; (3) it is not the Professor session (G-LOG-0141 item 5). The Principal's own registration act is exempt; the Principal's authorship of the corpus is disclosed in the registration record."
- **Auditability [F + R].**
  - **Today:** no per-session read log or session registry exists. Hooks cover Write/Edit only.
  - **Needed (L2-type engineering, separate approval):**
    - session ids recorded per role;
    - a transcript audit using the existing R7 decoder approach;
    - optionally, session-scoped read-deny rules for corpus paths.

    These are proposals for you. Session A changes no settings.
- **Conflicts [F].** None with recorded roles. The rule complements O1 and G-LOG-0141.
- **Weaknesses [I].**
  - Test (2) needs the session transcript to survive, the same weakness as C1. Role sessions must therefore preserve their transcripts.
  - Predictions registered by the Principal, who wrote the corpus, have reduced power to fail. That is disclosed, not removed.
- **Recommendation [R]: yes**, effective for any drafting after the decision, with the audit tooling to follow.
- **Limitation [U].** prereg_v2 was itself designed after the discovery phases had read corpus files. Its origin should be disclosed, not re-litigated.

## 7. Dependency map of the remaining decisions

| Item | Class | Depends on |
|---|---|---|
| V-12, V-12b, G-0.2 (with its G-0.1 proviso) | **decide now** | — |
| G-0.1 (L1) | **defer now (recommended); decide before any S5 data** | the feasibility evidence (§4a), under its own act |
| D2 (B 9,999 for all tests in one run, CSPRNG seed, H5 sub-choice (a1)), with RQ-1 | before S5 data | V-12 |
| KP-1…KP-4 (Kind P / T_P) | before S5 data | G-0.2, V-12, V-12b |
| D3 (linkage-judgement safety) | before S5 data | V-12 |
| V-5, V-8, V-13 and the other v1.8 V-items | before S5 data | V-12 |
| D1 filing, D4 verdict words, D5 outside review | deferrable (D4 wording depends on G-0.2) | — |
| G-0.1 L2 controls (EP-01 plan) | before any candidate theory is frozen | G-0.1 = (A) |
| P3B-ESC-0001 closure | at L4, or by separate act | G-0.1 |
| G-0.3 prospective hold-out study (documents only) | deferrable | — |
| Run-3 (D6) | before S5 authorization; G2 approved (G-LOG-0117), execution (Decision C) DEFERRED until the quiet period holds and the preflight prints `PREFLIGHT-OK` (GL l.1906) | — |
| R-3 restricted-path tests | before S5a | not during the run-3 quiet period |
| S-1, A-1, A-2, m-1, m-2 | before S5a | m-2 with S-1 |
| H-06 acceptance decisions | during S5 (they are the V-12 (a) trigger) | S5 authorization |
| H-6 (inventory manifest = corpus read?), D-ETR-0 approval and placement | deferrable; implementation after theory-track T-1 | T-1 |
| Commit the packet, sheet, readiness report, H4 addendum | any time, each separately | your permission |

## 8. Risk and evidence register

| Statement | Label |
|---|---|
| The breach exposed one probable name, to one ended reviewer, recorded nowhere else | [F] (GL l.810), as recorded |
| The scoreability question was never decided | [F] (ADD §6; GL l.848, l.2217) |
| The adjudication reading matches the records' behaviour | [I] |
| "Adjudicated S5 data" in B1 and OP concerns ML gating | [F] |
| The C1, C3 and C5 controls do not exist | [F] (enforceability check) |
| About 45 hold-out concepts | [F] in two records (G-LOG-0141; feasibility record l.59); not checked against the seal |
| The exposed name reached no theory-relevant session | [I] relies on l.810; unverifiable without the transcript |
| The verdict criteria are adopted | **false**: proposal only [F] |

## 9. Final decision presentation: four separate decisions, fields blank

> **⚠ G-0.1 at "in principle" does NOT mean the hold-out can be opened, read, used or scored today.** Opening and scoring each need later, separate approvals (L3, L4). Those can come only after the controls are built (L2) and a candidate theory is frozen (B1 l.87).

**Evidence base, re-verified 2026-10-17 [F]:**
- `S5-ACCEPTANCE.jsonl` (the H-06 acceptance record written by `p3b_s5_accept.py`) does not exist, in the worktree or in PROD.
- No governance entry after the canary records an H-06 act.
- The canary act excluded "any §21 audit or H-06 act" (GL l.1670), and AM-2 states "0 labels are measured today" (GL l.1695).

### Decision 1 — V-12: when does reading material become "S5 data"?
- **Question.** Which definition of "S5 data" governs every "before any S5 data" deadline?
- **Options.**
  - **(a)** Reading results count as S5 data once they are submitted to your H-06 acceptance decision, together with everything derived from them. The deadline passes at the first submission. *This is a proposed interpretation of your word "accessed", not its literal meaning and not existing policy.*
  - **(b)** Every S5 output counts from first access, failed and canary runs included.
  - **(c)** As (b), plus the prepared reading inputs (slices, bundles, family files).
- **In practice.**
  - (a): the deadlines are still open, and later rule decisions are ordinary pre-data decisions.
  - (b): the deadline has arguably passed already, since failed-run and canary outputs were seen. Every later rule decision, including the frozen pre-registration amendments, becomes a disclosed re-registration that is reviewed for symmetric effect.
  - (c): as (b), and the Professor's access to family files needs a ruling.
- **Recommendation: (a).** It matches AM-2's definition of "measured" and every later record, and it is auditable.
- **Main risk.** It departs from the literal "accessed". Raw outputs seen before adjudication are controlled only through Decision 3 (V-12b).
- **Still prohibited afterwards:** S5, corpus reads, any rule change made after the first H-06 submission without disclosed re-registration.
- **Principal's choice:** **(a)**, adjudication reading: Principal, 2026-10-17, in-session answer. Not yet in the governance log

### Decision 2 — G-0.1: may the sealed hold-out ever be scored? (level L1, in principle)
- **Question.** After the 2026-09 incident (one probable hold-out file name, seen only in one reviewer agent's tool output; GL l.810), may H-19 predictions be scored **in principle**, under containment?
- **Options.**
  - **(A)** Yes, in principle. A conditional permission that takes effect only at L4, under containment C1–C5, with all hold-out labels included in the primary analysis. Until L4, all three GL l.848 prohibitions stay in force (no unseal, no S5c scoring, no use of H-19 predictions), and P3B-ESC-0001 stays open with this ruling attached.
  - **(B)** No.
  - **(C)** Defer.
- **In practice.**
  - (A) keeps "ROBUST THEORY FOUND" possible.
  - (B), and (C) while deferred, leave only "NO COHERENT THEORY FOUND" (if every candidate is disposed of) or "OPEN" reachable under V-2 (ii). On the [I] reading that ROBUST corresponds to THEORY-SUPPORTED, the same holds under the adopted P3b.
- **Recommendation: (C) defer** (revised; see §4a). It was (A). The second potential-exposure question (G-LOG-01xx §6) and the four unenforceable safeguards make a deferral, with defined criteria for reconsidering, the better-informed choice. It must still be decided **before any S5 data**, because G-0.2, KP-1 and (under V-13 (α)) the charter depend on it.
- **Main risk.**
  - **Four of five safeguards cannot be enforced today** (read-only check, §4). The exposed reviewer's session ID is unrecorded, and there is no scorer, no unseal tool and no general read log.
  - Containment rests on the record at GL l.810.
- **Still prohibited afterwards:** building the controls (needs L2), unsealing (L3), scoring or any use of hold-out predictions (L4), identifying the exposed label, any access to sealed material.
- **Principal's choice:** **(C) defer**: Principal, 2026-10-17, in-session answer. To be decided before any S5 data. Not yet in the governance log

### Decision 3 — V-12b: must prediction writers be kept away from the corpus?
- **Question.** Adopt the role-separation policy in §6, with its exact wording?
- **This decision is the policy only.** The engineering controls that would make it auditable (role-session ID registry, transcript audit, optional session read-deny rules) are a separate, later approval. Until they exist, compliance can be checked only by manual transcript review.
- **Options:** yes / no / yes with changes.
- **Recommendation: yes.** It blocks the route corpus → session → "prediction", and it complements O1 and G-LOG-0141.
- **Main risk.** Its audit needs transcripts to be preserved. Predictions you register yourself have reduced power to fail; that is disclosed.
- **Still prohibited afterwards:** changing session settings or hooks without approval; any drafting by an exposed session.
- **Principal's choice:** **yes**: Principal, 2026-10-17, in-session answer. Not yet in the governance log

### Decision 4 — G-0.2: does "robust" require out-of-sample confirmation?
- **Question.** For a ROBUST verdict, must the theory's core include at least one prediction confirmed on unseen material (V-2 (ii)), or may it rest on the pre-registered tests alone (V-2 (i), a recorded departure from OP §27, OP §13 and B1 l.87)?
- **Options:** (ii) required / (i) not required, as a recorded departure.
- **In practice.**
  - (ii): a positive verdict can be about KnowledgeOS **content**, confirmed **within this programme on the corpus periphery** (P3b L-9). It is **not** independent replication and not a representative sample.
  - (i): a positive verdict would mainly describe how the corpus was **written** (a process theory), with no out-of-sample test.
- **Recommendation: (ii).** It is the only route to a content verdict, and it needs Decision 2 = (A) to be reachable.
- **Main risk.** If Decision 2 is ever (B), (ii) caps the outcome at NO COHERENT or OPEN.
- **Still prohibited afterwards:** adopting the rest of v1.8; any change to pre-registration.
- **Principal's choice:** **(ii) with proviso**: Principal, 2026-10-17, in-session answer. Not yet in the governance log

### Draft governance-log texts (DRAFTS ONLY: the Principal records, edits or rejects them; nothing is recorded by Session A)

The wording is spelled out for the recommended options only. Text for any other option is drafted on selection; the drafts imply no preference beyond the stated recommendation.

- **D-V12 draft:** "V-12 = [a/b/c]. Under (a): 'S5 data' = S5 batch outputs submitted to an H-06 acceptance decision, plus all results derived from them; the pre-data deadline passes at the first such submission. Recorded as an interpretation of 'accessed' (G-LOG-0140). Rehearsal, failed and canary outputs are not S5 data; sessions that read them are exposed (see V-12b)."
- **D-G01 draft (C, the recommended option):** "G-0.1 = (C) deferred. GL l.848 stays fully in force and P3B-ESC-0001 stays open. G-0.1 must be decided before any S5 data, after the feasibility evidence of the decision sheet §4a is gathered under its own act. Authorizes no feasibility work, control building, unseal, scoring or use of hold-out material."
- **D-G01 draft (A), kept for reconsideration, not recommended now:** "G-0.1 = (A). Under (A): H-19 predictions may be scored in principle (L1). This is a conditional permission that takes effect only at a later scoring act (L4), under containment C1–C5 and primary analysis = all labels. GL l.848's three prohibitions remain in force until then; P3B-ESC-0001 stays open with this ruling attached. Does not authorize building controls (L2), unsealing (L3), scoring (L4) or any use of hold-out material."
- **D-V12b draft:** "V-12b = [yes/no/changed]. Policy as worded in the decision sheet §6. Enforcement tooling is not authorized by this entry."
- **D-G02 draft:** "G-0.2 = V-2 [(ii)/(i)]. Vocabulary and condition only; the rest of v1.8 stays unadopted. Proviso: if G-0.1 is later ruled (B), V-2 is revisited before any S5 data."

## 10. Research execution plan after the decisions

1. **Record** each decision as its own governance-log entry. That is your act; Session A drafts the entry text on request.
2. **Next sitting:** D2 → KP-1…KP-4 → D3 → the remaining V-items, all before S5 data.
3. **If G-0.1 = (A):** Session A drafts an EP-01 plan for the L2 controls (exposure-session registry, transcript audit, unseal guard, scorer, freeze → log hash). Plan only; it needs approval.
4. **Run-3**, when you choose. G2 is approved, but execution (Decision C) is DEFERRED until the quiet period holds (all sessions stopped) and your preflight prints `PREFLIGHT-OK` (GL l.1906).
5. **Then the evidence path:** G3 → canary → S5 authorization → S5 (the first H-06 submission closes the pre-data window) → S5a/S5b → recovery pass → attack → freeze → L3 unseal → L4 scoring → verdict.

**Completion criteria for this step:** four decisions recorded, each with its own entry, and no other action taken.

## 11. TODO update proposal (nothing marked complete that is not)

- **Complete:**
  - S5A-COMPAT-1 (`7ba2b33a2`);
  - the R-4 check (readiness §9);
  - the packet r3 (reviewed; uncommitted) and this sheet (reviewed, PASS WITH CORRECTIONS, corrections applied; uncommitted);
  - the D-ETR-0 plan draft (reviewed; not approved).
- **Pending your decision:** the items in §9, then those in §7.
- **Blocked:**
  - S5, S5a, S5b, theory recovery (O1);
  - hold-out scoring (L1–L4);
  - D-ETR-0 implementation (approval, placement, H-6, T-1).

## 12. Reviewer findings

**Independent review (same model family, so scrutiny rather than proof): PASS WITH CORRECTIONS.** All findings are applied.

**Material:**
- M1 — the claim that no rule covers other sessions was wrong; O1 does, and it is now cited;
- M2 — the canary outputs and AM-2 were missing; verified by Session A from GL l.1670 and l.1695 that no H-06 act occurred;
- M3 — the L1 scope did not match the three GL l.848 clauses, and the status of P3B-ESC-0001 was undefined;
- M4 — V-12b's path list was incomplete, and its transcript and Principal-power limits were not stated;
- M5 — this sheet was marked reviewed before the review had happened.

**Minor:** fixed citations (l.384–385/V-6; M1/M2 commits); the "about 45" source; the H1 nuance; THEORY-SUPPORTED → ROBUST labelled [I].

**Remaining limitations:**
- L4 as an act separate from the unseal is a recommendation [R], beyond ADD l.265–266.
- The quote at the head is from the conversation, not the record.
- The containment rests on GL l.810.

**Focused final review of §9 (2026-10-17): PASS WITH CORRECTIONS.** M1, a wrong cross-reference to Decision 2 instead of Decision 3, is fixed; minor m1–m3 are applied. The companion SHA was verified.

## 13. The next governance gap: V-13 and the O1 act (not part of the four current decisions)

**Why it matters [I].** Theory construction is the step with the most freedom. If its procedure is fixed only after S5a/S5b results are visible, the set of candidate theories can follow those results.

**V-13** (v1.8 l.405, a proposal) asks when the candidate-generation procedure, its stopping rule and its J1 criteria are fixed:
- **(α) before any S5 data** (hashed; mechanical procedure; blind J1). Only (α) makes the candidate set independent of visible results. Its cost: the procedure is designed without seeing results, so more outcomes may end OPEN (`COVERAGE`, `SCOPE`).
- **(β) after S5b, before the pass starts**, as O1 and G-LOG-0028 say. This leaves a declared residual window, which every outcome's wording must state.
- v1.8 makes **no recommendation**; it withdrew one (M-C, l.526).

**Why O1 is a separate act [F].**
- O1 (G-LOG-0125, D-ETR-1): "Theory recovery follows S5a/S5b (P3b §9D/§9E) and G-LOG-0028 after S5b; no early corpus reads." That carries G-LOG-0028's charter "after S5b, informed by the empirical results of S5a and S5b" (GL l.596, l.2010).
- v1.8 says (α) "plausibly departs from O1 … needs its own recorded act" (l.84) and "V-13 (α) also needs an act on O1" (l.407). O1 might instead be read as ordering only the recovery *run*.
- So two things must be decided:
  - **V-13 = (α)/(β)** is a choice of methodology;
  - **the O1 act** either amends O1 or interprets it ("O1 orders the recovery run; fixing the procedure before the data is permitted").
- Neither implies the other. Even with (α), drafting reads no corpus. Whether *fixing* the procedure before S5b departs from O1 is still your ruling.

**Researcher recommendation [R].**
- Scientifically, (α), for the reason above; it is the strongest protection against post-results flexibility.
- On governance: an **interpretive O1 act** rather than an amendment. It keeps "no early corpus reads" intact and only states that drafting and fixing the procedure is not "recovery".
  - **G-LOG-0028 needs the same treatment.** l.596 literally places "any formal methodology … in a separate, versioned charter after S5b", and O1 carries that text in. So the act must also amend or interpret G-LOG-0028 l.596; otherwise it stays in conflict.
- This is your decision; v1.8 deliberately leaves it open.

**If both are approved: proposed scope of a document-only charter draft** (not authorized; drafting starts only after your V-13 and O1/G-LOG-0028 acts **and a separate act commissioning the draft**):
- **Content:**
  - the candidate-generation procedure over S5b records;
  - the rule of ≥ 2 rival candidates plus the null/artefact model (Model 0; B1 §4) per explained phenomenon;
  - decidable propositions (OP §14; P3b §13.11);
  - TEST-DEFINED predictions with thresholds (§13.10a);
  - registered counterexample searches A–D with termination bounds;
  - the stopping rule and E_close;
  - J1 criteria and blind rulers;
  - versioned candidate records, never overwritten;
  - inspiration/confirmation separation (§13.9b);
  - the freeze act form (B1 l.87 contents, hashed);
  - the ML rules (B1 l.97; OP l.194–197): exploratory, baselines, leakage controls;
  - the generation-sensitivity test (v1.8 N2 (d), V-9).
- **Must not:** read corpus or S5 material; change P3b, prereg_v2, B1 or frozen tests; create a second schema (extend §13.6 only, ES-005.4).
- **Acceptance criteria:**
  - every step cites its governing text or is marked as a proposal;
  - an independent adversarial review is PASS;
  - the charter is hashed and its hash recorded in GL by your act before any S5 data (V-12);
  - a worked synthetic example shows that each candidate can fail.
- **Never drafted during the run-3 quiet period** (G-LOG-0117 F5).

**Review of §4a and §13 (same model family, so scrutiny rather than proof): PASS WITH CORRECTIONS.** All findings are applied: the pre-data deadline of G-0.1; G-LOG-0028 l.596 added to the O1 act; a (C) draft text; §6 wording tagged [I]/[U]; the extractor needs its own act; the §7 row; separate commissioning acts.
