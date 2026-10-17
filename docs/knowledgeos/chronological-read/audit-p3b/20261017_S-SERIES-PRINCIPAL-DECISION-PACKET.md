# S-Series: Principal decision packet (2026-10-17)

> # ⛔ DECISION PACKET — NOTHING HERE IS DECIDED, RECORDED OR AUTHORIZED

| | |
|---|---|
| **Prepared by** | Session A (researcher). This is the single consolidated packet. By the Principal's instruction of 2026-10-17 it replaces the planned Session B packet. Session B's files are left untouched |
| **Purpose** | to list the decisions that block responsible progress, in the order they should be taken, each in business language first and with a draft record text |
| **Rule** | one decision at a time. A decision becomes real only when the Principal makes it and it is entered in the governance log (PROD `docs/knowledgeos/chronological-read/P3B-GOVERNANCE-LOG.md`, currently ending at G-LOG-0140). No decision here authorizes a commit, a study, a run or a corpus read unless its text says so |
| **Sources** | v1.8 `audit-p3b/verdict-criteria/VERDICT-CRITERIA-PROPOSAL-v1.8.md` (sha `469fddca…a1d7`); review record rounds 11–13; B1 v2 (Freeze 1, sha `d6b23886…`); frozen `prereg_v1.py` (`eb6291ab…`) and `prereg_v2.py` (`827ce461…`); governance log G-LOG-0094, 0103, 0117, 0122, 0124, 0135, 0137, 0139 |

## Where the project stands (one paragraph)

**The rules are nearly ready, the equipment is approved for a rehearsal, and no evidence exists yet.** The verdict rules (v1.8) passed review but are not adopted. The rehearsal with fake data (run-3) is approved but not started. 0 of 1,975 evidence items are measured. So no theory has been found or refuted. Every decision below has to be settled **before any real evidence is collected**, so that the rules cannot be bent after the results are seen.

## The decisions, in order

### D1 — Where the official records live (G1)

- **In business terms.** Which filing cabinet is official. All teams currently file into one shared branch, and the theory manuscript is not filed at all.
- **Facts (verified).**
  - The governance log and the S-Series state files (TODO, CONTEXT, session logs) live in PROD, which is on `election-flow-updated`.
  - `knowelegeos-modelling` is fully contained in it. Every lane has committed state there since about 2026-10-15.
  - The research artifacts live on the worktree branch `s-series/s5-r7-v29-repair`. The worktree's copy of the governance log is stale (110 of 140 entries).
- **Options.**
  - (a) Confirm the existing practice: the governance log and state files go on PROD's checked-out branch, always path-scoped; research artifacts stay on the S-Series branch; the governance log on PROD is the only authoritative copy.
  - (b) A dedicated KnowledgeOS state branch. This would require switching the shared PROD checkout, which disrupts the other lanes.
- **Recommendation:** (a). **Risk accepted:** S-Series commits interleave with other lanes' commits.
- **Does not authorize:** moving, rewriting or cherry-picking any commit.
- *Draft record:* "G1: the PROD governance log is the authoritative copy; S-Series state files are committed path-scoped on PROD's checked-out branch; S-Series research artifacts stay on `s-series/s5-r7-v29-repair`. No commit is moved or rewritten."

### D2 — The test settings for the confirmatory tests (B, seed, single run), together with RQ-1

- **In business terms.** The contract says each statistical test is repeated 9,999 times, starting from a freshly drawn random number. The software and some later decisions assume 999, and the random number was never drawn. The settings must be fixed in the contract **before** the first real test. Otherwise someone could run the test several times and keep the result they like.
- **Facts (verified).**
  - Freeze 1 text (B1 l.68): "B = 9,999 permutations per test; a seed drawn at the freeze from the OS CSPRNG".
  - The Freeze 1 act (G-LOG-0094) lists "seed" as not authorized, so it was never drawn.
  - The frozen code defaults to `B=999, seed=20260927` (`prereg_v1.py` l.145; `prereg_v2.py` l.309, l.361–362), and both are overridable at run time.
  - B = 999 was decided only for the exploratory H5 test (G-LOG-0122, G-LOG-0124).
  - The H2 power threshold "≥ 58 dated relations" is stated "at B = 999" (G-LOG-0135 #1).
  - The frozen code computes H2's power **for the B actually used** (`prereg_v2.py` `outcome(..., B)` → `h2_power(..., B)`). Using 9,999 therefore needs **no code change**; only the stated threshold number would change.
  - The Freeze 2 seed (G-LOG-0103) was drawn for the audit sample.
- **Options.**
  - (a) **Keep the frozen 9,999** for H1, H2 and H4. Draw the analysis seed by CSPRNG in a recorded act before any S5 data. Make "one confirmatory run, all runs reported" an explicit condition. Have the H2 threshold restated for B = 9,999 (one deterministic calculation, by authorization).
  - (b) **Change to 999** by a disclosed re-registration that amends Freeze 1 l.68, consistent with G-LOG-0135. Seed and single-run rule as in (a).
  - (c) Defer. No confirmatory run is possible until this is decided.
- **Recommendation:** (a). It honours the frozen text, needs no re-registration and no code change, and costs only computing time. **Counterargument:** (b) matches every later record and the reviewed power numbers.
- **RQ-1.** Either option should state explicitly how prereg_v2 relates to Freeze 1's clause "nothing learned later may change any of these" (B1 §8). The re-registration was disclosed act by act (G-LOG-0118…0137) but never reconciled with that clause.
- *Draft record (a):* "Confirmatory B = 9,999 per test for H1, H2, H4 as frozen (B1 l.68); the analysis seed is drawn by OS CSPRNG in a separate recorded act before any S5 data; exactly one confirmatory run with these parameters is made and reported; the H2 NR-P threshold is restated for B = 9,999. prereg_v2 is recorded as a governed, disclosed re-registration of the Freeze 1 elements G-LOG-0118…0137 changed."

### D3 — Safety of the linkage judgements (N-a/C-4)

- **In business terms.** The verdict depends on human judgements about whether two claims are linked. The rules don't say what happens if a check of such a judgement fails or is repeated, and they contradict themselves on one point ("unruled until resolved", v1.8 l.69, versus "J5 resolution", l.270 and l.313). This is the only remaining way a faulty judgement could produce a **wrong final verdict**.
- **Options.**
  - (a) **A second independent, blind judgement for every pair.** A pair counts only if both judgements agree; otherwise it stays undecided. This lowers the risk, but only as far as the two judges are really independent: two AI sessions of the same kind may make the same mistakes. It needs a new rule version (v1.9) with review, doubles the judging work, and opens a further question about timing (V-13/O1).
  - (b) **Keep one judgement and disclose the gap in every verdict.** Simple, but disclosure does **not** prevent a wrong verdict. It also requires fixing one reading of the contradictory passage.
  - (c) Defer. The rules stay unadoptable.
- **Recommendation:** (b), because the last four rounds of added rules each introduced new defects. **Counterargument:** (a) is the only option that actually lowers the risk. It is the better choice if a wrong verdict would be far worse than an "open" one.
- **Detail:** both cases are worked out as derivations A and B in the session record of 2026-10-17. Under (b), in the branch where the theory consists only of pre-registered hypotheses, one single judgement (H2–H4) decides the outcome.
- *Draft record (b):* "N-a/C-4 = declared limitation: failed, repeated or re-resolved J1/J3 audits are accepted as a final, pre-data limitation; every outcome wording discloses them with full history; the [pair-level, v1.8 l.69] conflict reading applies; disclosure is acknowledged not to prevent a false definite verdict."

### D4 — The words for the possible verdicts (V-1)

- **In business terms.** Agree the three possible outcomes: **ROBUST THEORY FOUND**, **NO COHERENT THEORY FOUND**, and **OPEN — INSUFFICIENT EVIDENCE** (always with its reasons). This adopts **words only**, not the verdict procedure.
- **Recommendation:** adopt, vocabulary only.
- *Draft record:* "V-1: the programme outcomes are named ROBUST THEORY FOUND, NO COHERENT THEORY FOUND and OPEN — INSUFFICIENT EVIDENCE (always with reason codes). Vocabulary only; v1.8, its code list, N-a/C-4 and V-2…V-13 remain unadopted. Authorizes no study, run or verdict computation."

### D5 — Outside review of the statistics

- **In business terms.** So far only AI sessions of the same family have checked the mathematics. Someone genuinely independent should confirm the core proof before it is relied on.
- **Scope:**
  - the validity proof for the confirmatory tests and the Holm guarantee (assumptions A1–A4);
  - the B/seed/single-run question (D2);
  - H2's independence assumption and how its result may be read.
- **Options:** a qualified human statistician (strongest) / a reviewer of a different model family / none.
- **Recommendation:** a human statistician. Preparing the request is permitted; **sending** it needs your go-ahead.

### D6 — The rehearsal run-3 (separate operational act)

- **In business terms.** A dress rehearsal of the measuring machinery with fake data. It is already approved (G-LOG-0117) and is the only step that moves the project toward evidence.
- **To launch:**
  1. stop every AI session, editor and git tool on PROD and its worktrees, including this session;
  2. run the preflight until it prints exactly `PREFLIGHT-OK`;
  3. start it.

  All 52 package files were verified intact on 2026-10-17.
- **Independent of D1–D5;** it can be scheduled whenever you choose.

## After these decisions (not now)

- The carried limitations named as final; V-12 and V-13; V-2…V-11, one at a time.
- V-2 interacts with the hold-out ruling. Under V-2 (ii), while scoring is prohibited, a positive verdict is impossible (v1.8 §11.3 f), a conditional finding about the written proposal.
- Designs by authorization:
  - the C1 observer model, needed for **any** positive verdict, because every pre-registered test reads agent-produced inputs (CA-8);
  - the V-5 and V-9 studies.
- Then the evidence path: run-3 → G3 → canary → S5 authorization → S5 → reconstruction → attack → verdict.

## Known conflicts this packet resolves only through your decisions

| Conflict | Settled by |
|---|---|
| test settings 9,999 vs 999; seed never drawn | D2 |
| Freeze 1 vs prereg_v2 not reconciled (RQ-1) | D2 |
| contradictory dispute passage in the verdict rules | D3 |
| filing location; stale worktree copy of the governance log | D1 |
| only same-model review of the core proof | D5 |
