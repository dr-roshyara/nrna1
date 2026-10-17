# Verdict-criteria proposal: independent review record

> **Provenance.** Fresh-context, read-only reviewer subagents (type `kos-theory-reviewer`). None received the drafting session's reasoning. Each was given only the artifact path, the governing sources and the review questions, under the hard boundary: no `*.jsonl`, brainstorming, reviews, `20-FAMILIES`, `_batch_input*`, `02-FILES` content, corpus, ledgers, seal or hold-out contents, witness archives or F-Series. The orchestrator transcribed each hand-back verbatim, removing only the harness frame. Filed under G-LOG-0140.

| Round | Artifact (sha256) | Verdict |
|---|---|---|
| 1 | `VERDICT-CRITERIA-PROPOSAL-v0.md` `009458e621cc6258e18bbd74fa45aa4f7937a1745a00321eca560ad9b4d5a456` | **NEEDS-REVISION**: 9 MATERIAL, 7 MINOR |
| 2 | `VERDICT-CRITERIA-PROPOSAL-v1.md` `1839b8387dc7c0b86540d44e11f0cbd81c932dcaf36c340690f6504143badc75` | **NEEDS-REVISION**: 5 MATERIAL, 6 MINOR; Round-1 findings 3–6 and 10–16 RESOLVED, 1/2/7/8/9 PARTIAL |
| 3 | `VERDICT-CRITERIA-PROPOSAL-v1.1.md` `ae6c7e15f1d59de063474d53cb1adb140318eb43cf934c281bcbde6af2e1d9db` | **NEEDS-REVISION**: 2 MATERIAL, 5 MINOR; round-2 findings: 9 RESOLVED, B4/B5 PARTIAL |
| 4 | `VERDICT-CRITERIA-PROPOSAL-v1.2.md` `eca0b5500c2ca06943cf8df27a55f9106703f7f8e92a0172e265f3b861e50d47` | **NEEDS-REVISION**: 4 MATERIAL, 3 MINOR; round-3 findings: 4 RESOLVED, B-2/B-4/B-6 PARTIAL |
| 5 | `VERDICT-CRITERIA-PROPOSAL-v1.3.md` `bd4f3d42dc4a9f653b86a22caf98dd268bce78f372e3554b4615d2e990ff1502` | **NEEDS-REVISION**: 3 MATERIAL (two introduced by the v1.3 repair), 3 MINOR; round-4 findings: 4 RESOLVED, B-1/B-2/B-4 PARTIAL |
| 6 | `VERDICT-CRITERIA-PROPOSAL-v1.4.md` `1a43b205995f5376b7acffadfaa6115830cbf77bcc40eec4a0c34389dbc1d7fb` | **PASS-WITH-MINOR-FIX** (focused verification of the round-5 repairs): no MATERIAL finding; 3 MINOR |
| — | `VERDICT-CRITERIA-PROPOSAL-v1.5.md` `8f0a9d2f7d21046593ad28392b613fc1b421286ea2c034d107ce7b8074d6797c` | the three minor fixes applied; orchestrator diff check (below); not separately re-reviewed until round 7 |
| 7 | `VERDICT-CRITERIA-PROPOSAL-v1.5.md` `8f0a9d2f7d21046593ad28392b613fc1b421286ea2c034d107ce7b8074d6797c` | **NEEDS-REVISION** (final independent review: worker, challenger, clarification): 2 MATERIAL (M-1, N-1), 9 MINOR; the three round-6 fixes correct |
| 8 | `VERDICT-CRITERIA-PROPOSAL-v1.6.md` `22f58237663133e6e088e2f357444b4e1909b906b407024947c81c5a361f9e1c` | **NEEDS-REVISION** (focused): M-1 and most minors RESOLVED; N-1 and m-5 PARTIAL; new NF-1 MATERIAL (introduced by the v1.6 repair), NF-2…NF-6 MINOR |
| 9a | `VERDICT-CRITERIA-PROPOSAL-v1.7-draft1.md` `04c16b8161164fc215d43f3308c6c0597ad76a94c35fd8893e2eb4c71d2763ea` | **NEEDS-REVISION** (adversarial challenge of the worker's v1.7 patch): NF-2/3/6 RESOLVED, NF-1/NF-4 PARTIAL, NF-5 RESOLVED as to cost; new M-A…M-D MATERIAL, m-1…m-9 MINOR |
| 9b | `VERDICT-CRITERIA-PROPOSAL-v1.7.md` `b75cd6daed184910868dc4626be0a8207c1ce8cb39f57e7992e0f9a5529a2ae5` | **NEEDS-REVISION** (re-review of the revised text): NF-1…NF-6, M-C, M-D RESOLVED; M-A, M-B and several minors PARTIAL; **new NM-1 and NM-2 MATERIAL** (NM-2 introduced by the latest repair; NM-1 rooted in v1.6, made mechanical by the M-A repair), N-a…N-h MINOR |

Orchestrator verification of round 1, before the repair: ADD l.268-270 ("never read as REFUTED-IN-CORPUS") and ADD §8's limitations were checked. B1 l.48-50 (R2 is computed "for each pre-registered hypothesis H"), B1 l.87 ("corroboration set") and TT §9 l.301 were also checked. All confirmed. The repair map is in v1 §14.

---

## Round 1 — review of v0

**Verdict: NEEDS-REVISION.** The proposal stays within its authorization: §13 authorizes no access and leaves frozen artifacts unchanged. But it has two problems. Its mutual-exclusivity proof is invalid. And I infer that ROBUST may be unsatisfiable by construction, which would decide the outcome in advance.

**Citations I checked and found accurate (FACT):** F1, F2 (P3b l.1370-1373), F3, F4 (ARCH l.123, l.295, l.392-424), F5 (GL l.797, H-16), F7 (prereg_v2 l.79-80 and l.159-161; G-LOG-0133), F8 (GL l.848; ADD l.161-163 and l.268), F9 (OP l.190 and l.215), F11 (P3b §23 item 3b), F12 (GL l.596), F13 (OP l.235; ARCH l.286). In §9, the values for α, q, N_support, NR-P and the H-19 minima (ADD l.223, l.247) are correct.

## MATERIAL

1. **§6.2: the exclusivity proof does not hold.** N3 needs only "at least one recorded negative ground" per candidate. Grounds (iv)–(vi) are not limited to core claims, and the "core-critical" claim used in ground (i) is never defined. Inference: take a candidate whose coherent core meets CA-1…CA-9 and add one non-core R2-FRAGILE claim. It satisfies §5.2 and N1–N4 at once. The order in §8.1 hides this. Also, the definition in §6.1 ("no candidate with a coherent core") is not among N1–N4. **Fix:** add N5: "no candidate has a coherent core meeting CA-1…CA-8". Allow a ground only when removing the claim leaves no coherent core of at least k_min claims, and define "core-critical".

2. **CA-4, CA-5, CA-6 and CA-9 cannot all be evaluated for any single kind of claim, so ROBUST may be unreachable by design.**
   - Facts:
     - R2 is defined "for each pre-registered hypothesis H" (B1 l.48-50).
     - B1 §5 makes "anything not in §3" exploratory and "never cited as confirmation" (B1 l.82).
     - §13.9a STATUS is a P3b-record rule (P3b l.1359-1365). Prereg hypotheses carry no STATUS, `claim_type` or `test_plan_sha256`.
     - H-19 predictions exist only in CORPUS-candidate plans (ADD §7, l.167-168).
   - Inference: a prereg claim fails CA-4 and cannot satisfy R4/CA-9. A CORPUS claim has no R2 (CA-6), may count as exploratory under B1 §5, and no frozen document defines its B1 §4 models. §5.6 then turns "cannot be evaluated" into "not met".
   - F6 drops the restriction to pre-registered hypotheses, so the citation is incomplete in a way that matters.
   - **Fix:** add a table showing which CA condition applies to which claim type and which instrument evaluates it. List each gap as a HUMAN dependency (OPEN reason CRITERIA). Add a synthetic witness showing that ROBUST and NCTF can each be reached in principle.

3. **Ground (v) treats an unreliable instrument as evidence of absence.** B1 l.50 only caps R2-FRAGILE at EXPLORATORY. The proposal's own §11.8 says "an unreliable instrument can hide a theory". **Fix:** an R2-FRAGILE result should give OPEN (INSTRUMENT), not a negative ground.

4. **Ground (iv) reads more into NR-P than G-LOG-0133 allows.** NR-P is "licensed only at that effect: 'no forward share as large as 0.7'" (GL G-LOG-0133 Readings row). It does not refute a claim of a forward share above ½ but below 0.7. **Fix:** NR-P disposes of a claim only if the claim asserts an effect of at least π.

5. **CA-6 / §11.8: R2 rewards low power.** A test of "the CI contains 0" with no equivalence margin reads a failure to detect a difference as invariance. A small replicate set therefore makes R2-INVARIANT easier to get. That makes §11.8 ("cannot certify one that passes R2") false. B1 l.49 is frozen. **Fix:** add a pre-registered maximum CI half-width or equivalence margin as a dependency. If it is not met, the outcome is INSTRUMENT.

6. **§10 case 1 / N3 can reach NCTF with no negative evidence.** With zero candidates, N3 is satisfied vacuously. N2(b) power covers only non-rejections. The search-adequacy power defined in §3 is never applied to how candidates are generated. **Fix:** add N2(d), a pre-registered sensitivity check on candidate generation (for example a planted synthetic positive). Without it, case 1 is OPEN (COVERAGE).

7. **§10 case 12 contradicts ADD.** ADD l.268-270: PREDICTION-FAILED "is never read as REFUTED-IN-CORPUS". **Fix:** delete the conditional allowing type (i). A candidate that fails only CA-9 stays undisposed, so the outcome is OPEN, and a reason code is needed for it.

8. **STRICT combined with the seal breach.** Facts:
   - A breach is recorded (GL l.848), and ADD §6 l.162-163 gives the human the decision on whether predictions may still be scored.
   - ADD §8 limits the hold-out: 26 components / 45 labels, at least 5 P-components needed, 96% periphery, prior exposure (L-11), "weak by construction".
   - Inference: if the human rules "not scoreable", ROBUST becomes impossible in principle while NCTF stays reachable. So the symmetry claimed in §11.3 does not hold.
   - The permitted wording in §5.7 ("sealed, source-disjoint hold-out") leaves out the breach and every ADD §8 limitation.
   - **Fix:** make V-2 conditional on the ADD §6 ruling. Make the §5.7 wording carry the breach and the ADD §8 limitations. Add a terminal reason code (for example NOT-SCOREABLE).

9. **§11.1 / V-6 allows a one-directional rule change after results.** "The charter may add stricter conditions" means a post-S5b charter could tighten the rules after seeing S5a/S5b results (G-LOG-0028 l.596: "informed by the empirical results"). That is a change after results (OP l.191), and it can only work against ROBUST. **Fix:** allow additions only before S5a/S5b results are seen, or only by a disclosed, symmetric re-registration.

## MINOR

10. **§5.3 P-3** tags "every corpus source belongs to one programme" as DERIVED, but no source is cited. ARCH says D is established "Phase 2 — and rarely", not that it is unattainable. **Fix:** relabel it HYPOTHESIS/PROPOSAL. Also acknowledge that B1 l.87 calls the hold-out "the corroboration set", which clashes with P-3's wording.
11. **F10 understates how much is undated.** Only 916 files meet the dated-position conditions (P3b §14.4c), so at least 1,863 are undated. "1,612 MTIME-only" is accurate but is not the undated count.
12. **§7.2 is missing reason codes** for:
    - H-19 UNDERPOWERED / NOT-SCOREABLE;
    - the seal-breach ruling;
    - CROSS-OBJECT, where SUPPORTED-IN-CORPUS "is not available" (P3b l.1365, L-1);
    - hub-excluded and FIREWALL-BLOCKED scope;
    - a human rejection at J4 (§8.1 step 6 leaves the outcome undefined).
13. **§10 case 9 mixes levels.** The outcome is programme-level, so "OPEN … for that claim" is a category error. **Fix:** "H1 cannot be a core claim."
14. **TT §9 l.301 is not reconciled.** It defers the verdict criteria to the charter (also AUD l.56). G-LOG-0140 authorizes drafting now; the proposal should cite and reconcile this.
15. **V-5** "commission the analysis": state that the adoption act does not authorize it and that a separate act is needed.
16. **R4** ("core contains at least one EMPIRICAL-GENERALIZATION claim") excludes purely structural theories from ROBUST. That is a real choice; mark it HUMAN.

## Facts vs. inferences
- **Facts:** everything cited by path and line above.
- **My inferences:** finding 1 (counterexample); finding 2 (unsatisfiability, which depends on how B1 §5's "anything not in §3" applies to P3b CORPUS records — a reading the documents do not settle); finding 5 (power argument); finding 8 (conditional asymmetry).
- **Test cases:** 2, 3, 4, 5, 6, 7, 8, 10 and 11 follow from the documents. Cases 1, 9 and 12 do not. Important cases that are missing: a J4 rejection; scoring declared impossible; a core plus a non-core negative ground; candidates that are only prereg hypotheses.

**Files opened:** the proposal; OP; ARCH; P3b (§9E.3, §13.9a–13.10a, §14.4c, §23); ADD (§6–§8); B1; prereg_v2 (l.76-82, l.155-163); RESEARCH-LEDGER (l.5, l.9, l.56); TT (l.60-67, §9 lines); the AUD record (grep only); PROD P3B-GOVERNANCE-LOG (G-LOG-0028 l.596, 0041 l.797, 0045 l.848, 0132, 0133, 0140). Nothing inside the hard boundary was opened, listed or grepped, and no S-ids were printed. I created and modified nothing.

---

## Round 2 — re-review of v1 (fresh reviewer)

## Re-review of VERDICT-CRITERIA-PROPOSAL-v1.md (sha256 1839b838…badc75, hash verified)

**Verdict: NEEDS-REVISION.** I found 5 material and 6 minor findings. Each has a small fix, and none needs structural rework. All citations I checked are accurate (see the end).

### Part A — the 16 Round-1 findings

| # | Status | v1 location and reason |
|---|---|---|
| 1 | PARTIAL | §3 core-critical, N5 and case 15 fix the stated counterexample. The core-critical definition opens a new loophole (B1). |
| 2 | PARTIAL | §4 table and P-4 added. No V-7 option settles CA-5 for Kind K (B2). |
| 3 | RESOLVED | §6.2 "Not grounds" maps R2-FRAGILE to `INSTRUMENT`. |
| 4 | RESOLVED | Ground (iv) now applies only to claims asserting at least π (but see m1). |
| 5 | RESOLVED | CA-6 needs V-8; until then `CRITERIA`; §11.8. |
| 6 | RESOLVED | N2(d), case 1, §11.7. |
| 7 | PARTIAL | Ground (vi) no longer reads as REFUTED. It still disposes candidates on an unpowered threshold miss (B3). |
| 8 | PARTIAL | The ruling branch, §5.7 wording and `SCORING-UNAVAILABLE` were added. The branch where scoring happens but is underpowered after the unseal is uncovered (B5), and V-2 timing is post-data (B4). |
| 9 | PARTIAL | V-6 and §11.9 fix the charter path. §11.10 reopens a post-results rule choice for V-2 and V-10 (B4). |
| 10 | RESOLVED | §5.3 P-3 relabelled; B1 l.87 reconciled. |
| 11 | RESOLVED | F10: 916 meet the conditions, at least 1,863 of 2,779 do not (P3b l.1608, l.1611). Verified. |
| 12 | RESOLVED | §7.2 adds `SCOPE`, `SCORING-UNAVAILABLE` and `HUMAN-REJECTED`. |
| 13 | RESOLVED | Case 9 reworded. |
| 14 | RESOLVED | §1 Timing paragraph. |
| 15 | RESOLVED | V-5, V-8, V-9, the adoption act text, and §13. |
| 16 | RESOLVED | V-2 (a)/(b); case 16. |

### Part B — fresh pass

**B1 (MATERIAL). §3 "core-critical" can be satisfied trivially (task 4).**
- If T's other claims are not admitted only because evidence is missing (`POWER`, `CRITERIA`), T has no coherent core with or without c. Every claim is then core-critical.
- A ground on any peripheral claim (iii, iv or v) then disposes of T. N4 passes because T counts as disposed.
- Result: NCTF can be reached while T's main claims are merely underpowered. §6.4 guards against this only informally.
- **Fix:** define core-critical under optimistic completion: treat every claim whose admission is pending under an OPEN code as admitted. c is core-critical only if every coherent core of that completion contains c.

**B2 (MATERIAL). CA-5 for Kind K has no settling option, so ROBUST under STRICT is unreachable by construction (task 1).**
- §4 CA-5 sends K to `CRITERIA` "until V-7".
- V-7's options (a) and (b) (§12 l.328) cover only B1 §5 and CA-6. Neither defines K artifact models (B1 §4 item 2).
- §5.6 then counts CA-5 as not met. R4 needs at least one admitted K-EG claim, so the §5.10 witness ("V-7 settled") cannot be built.
- **Fix:** add a CA-5 option to V-7. Examples: declare that DISCRIMINATING plus §13.9a conditions (3) and (4) is the K analogue of B1 §4, or require a pre-data K artifact-model specification. State which option the witness assumes.

**B3 (MATERIAL). Ground (vi) reads failure to confirm as disposal (task 2).**
- ADD l.258-262: PREDICTION-FAILED means only that the minima are met and the observed share is below p̄ + θ. There is no power test.
- PREDICTION-CONFIRMED needs Holm significance. ADD §8 (l.274, l.282) calls the test "weak by construction", with as few as 5 components.
- N2(b) requires power for non-rejections but not for FAILED.
- ADD l.192 does make the negation a pre-registered disconfirmation, so this is not a pure absence-as-refutation error. But NCTF can still be stated without the power evidence demanded everywhere else.
- **Fix:** make the V-10 recommendation "no", or count FAILED as a ground only with a pre-registered power requirement; otherwise `POWER`.

**B4 (MATERIAL). Rules can be chosen after results (tasks 1 and 7).**
- §11.10 lets V-2, V-4 and V-10 be decided after S5 data, as long as it is before H-19 scoring.
- V-2(c) QUALIFIED and V-10 directly shift whether ROBUST or NCTF can be reached.
- This conflicts with OP l.191, with G-LOG-0140 ("before any S5 data", GL l.2206) and with V-6's own logic.
- **Fix:** adopt V-2 now as a pre-registered conditional ("(a) if scoreable, (b) if not; never (c)"), and decide V-10 before any S5 data.

**B5 (MATERIAL). An undeclared asymmetry after the unseal (task 1).**
- After a "scoreable" ruling, V-2 is fixed at (a).
- If every prediction then scores UNDERPOWERED or NOT-SCOREABLE, the code is `SCORING-UNAVAILABLE`, and it is terminal after the one unseal (§7.2). That outcome is plausible: ADD §8 says "only broad predictions are scoreable".
- ROBUST is then permanently unreachable while NCTF stays reachable. Case 14 and §11.3 declare only the ruling branch.
- **Fix:** pre-register that fallback (b) also applies when no prediction is scoreable after the unseal, or declare this asymmetry explicitly.

**m1 (MINOR). The §6.7 T₂ witness misdescribes the frozen H2.**
- The frozen H2 asserts "forward share > ½" (prereg_v2 l.81-83; GL l.2122). It does not assert at least 0.7, so ground (iv) can never fire on the frozen H2.
- H2's licensed reading is also "PARTLY METHOD-CONSTRAINED … need not be a property of the domain" (prereg_v2 l.26, l.82-83). This caveat is absent from CA-5, CA-8 and case 16 ("H2 and H4 at most").
- **Fix:** drop or reword T₂ (T₁ alone carries the witness). Carry the H2 caveat into case 16 and CA-5.

**m2 (MINOR). Ground (v) overreads failing B1 §4.** "i.e. the effect is explained by the artifact" goes beyond what a failure to beat an artifact model shows. **Fix:** require a powered, pre-registered artifact-favouring criterion (N2(b)); otherwise `POWER`.

**m3 (MINOR). No ground or code for a satisfiable candidate that is below k_min or disconnected.** Such a candidate blocks N3 indefinitely and no code applies. **Fix:** add a ground or code, or rule that it is not a candidate (matching §6.5's "isolated regularities").

**m4 (MINOR). V-7(a) double-counts one observation.** It lets one CONFIRMED prediction satisfy both CA-6 (reproducibility) and CA-9 (out-of-sample). That merges L-R and L-P, contrary to P-2. **Fix:** disclose this in §2 and in the CA-6 row.

**m5 (MINOR). Wording gaps in N5 and §7.2.**
- N5's "applicable conditions" should say "R3–R4 under the adopted V-2 option".
- `UNCORROBORATED` should be marked terminal for cores of Kind P claims only under STRICT.

**m6 (MINOR). The §5.10 witness is silent on CA-8 for c₂ and c₃.** Both need the C1 model (CA-8 for K is `INSTRUMENT` until then). **Fix:** say so in the witness.

**Prohibited access (task 3):** none found. Every study, S5c step, run and tool needs a separate act (§12 adoption text, §13).

**Citations verified accurate:** F2 (P3b l.1365-1373), F3, F6 (B1 l.48-50, l.82, l.87), F7 (prereg_v2 l.18-19, l.80; GL l.2122), F8 (GL l.848; ADD l.162, l.269-270, l.274-286), F10, F12 (GL l.596), F5 (GL l.797), OP l.12, l.152, l.174, l.190, l.191, l.215, l.235, l.273, ARCH l.422, TT l.301, LDG l.5, l.9, l.56, and §9 (ADD l.223, l.247). No new mis-citations.

**Files opened:**
- the proposal v1 and the review record;
- ADD (l.155-300), B1 (l.44-90, §4), P3b (l.1356-1400, l.1604-1612);
- prereg_v2 (l.12-20, l.70-95, l.150-165);
- OP, TT, LDG and ARCH (single cited lines only);
- PROD GL (l.596, l.797, l.848, l.2122, l.2206-2235).

Nothing inside the hard boundary was opened, listed or grepped. No S-ids were printed, and nothing was created or modified.

Orchestrator note: v1.1 §15 maps each round-2 finding to its repair.

---

## Round 3 — re-review of v1.1 (fresh reviewer)

## Re-review (round 3) of VERDICT-CRITERIA-PROPOSAL-v1.1.md

I checked the sha256 and it matches: `ae6c7e15…e1d9db`.

### Part A: Round-2 findings

| # | Status | v1.1 location and note |
|---|---|---|
| B1 | RESOLVED | §3 l.70-71 (optimistic completion). It leaves a new ambiguity about evaluation order; see B-3 |
| B2 | RESOLVED | CA-5 l.82; V-7 (a)/(b) l.344; witness l.151-153 |
| B3 | RESOLVED | ground (vi) l.175; V-10 recommendation is now (a) "no", l.347; case 12 l.315 |
| B4 | PARTIAL | Timing is fixed (§11.10 l.332; V-2 l.339). But which V-2 branch applies is still decided by choices researchers make after seeing the data (B-1) |
| B5 | PARTIAL | Fallback (b) added (l.234, l.317, l.325). The declared residual asymmetry is incomplete (B-1, B-4) |
| m1 | RESOLVED | l.213-216; H2 caveat at l.82 and l.319 |
| m2 | RESOLVED | l.174 |
| m3 | RESOLVED | l.67, with a caveat about J1 (B-5) |
| m4 | RESOLVED | l.58, l.83, l.344. The inserted paragraph breaks the §2 table (B-6) |
| m5 | RESOLVED | l.183, l.233 |
| m6 | RESOLVED | l.151 |

### Part B: Fresh pass

**B-1 (MATERIAL): the V-2 branch can be steered after the data are seen, and a P-only core's fate depends on unrelated K predictions.**
- Branch (a) applies when there is at least one scoreable prediction. Branch (b) applies when every prediction is UNDERPOWERED or NOT-SCOREABLE (l.234, l.325, l.339).
- The predictions are written after S5a/S5b, before the unseal. Under ADD §7 (l.241-262), the outcome falls to UNDERPOWERED whenever:
  - a minimum is missed, or the share is at least p̄+θ but Holm is not significant;
  - Holm runs over every persisted prediction, with p = 1 for unscored ones;
  - and ADD §8 l.276 says "only broad predictions are scoreable".
- So researchers can push toward branch (b) by persisting only narrow predictions, or more of them. Branch (b) is the only branch where a core of Kind P claims alone can be ROBUST. Under (a) the same H2+H4 core fails R4 (l.101) and stays `UNCORROBORATED`.
- There is also a perverse effect: an unrelated K prediction that FAILS forces branch (a) and blocks the P-only core, while one that is positive but not significant leads to (b) and lets it through.
- The evidence standard for a Kind P core therefore depends on things that have nothing to do with it.
- **Smallest fix:** make the P-only route independent of the branch. Either (i) R4 constrains only the K-EG claims present, so a P-only core is admissible in both branches with the "no out-of-sample test" wording; or (ii) a P-only core is never ROBUST. Put (i)/(ii) to the human inside V-2.

**B-2 (MATERIAL): nothing requires the theory candidate T to be frozen before the unseal, which conflicts with B1 §6.**
- B1 l.87 says the hold-out opens "only after a candidate theory is frozen (statement, formal object, predictions, falsifiers, thresholds, all hashed)".
- v1.1 freezes individual K claims (§13.10a; l.118). But T itself (its claim set, its formal object, the J1 connectedness judgment) has no registration deadline (l.67, l.98).
- After scoring, someone could put confirmed K-EG claims and Kind P claims together into a new T. The core construction (l.68) quietly drops FAILED claims, so R4's "every K-EG claim meets CA-9" holds by construction.
- **Fix:** in R1, require T to be registered and hashed (claim set, formal-object hash, scope, J1 record) before the unseal, or before verdict computation under (b). A T registered after the unseal cannot satisfy R4, by analogy with POST-HOC-NARROWED. Cite B1 l.87.

**B-3 (MINOR): the definitions of "core-critical" and "ground" are circular.**
- "Core-critical" is computed on a completion that excludes claims "with a recorded negative ground" (l.70). But a ground "counts only against a core-critical claim" (l.71), and a ground on a non-critical claim is "not a ground" (l.181).
- So if T has two disjoint coherent cores, it has no critical claim, and it is unclear whether a refutation of one claim ever enters the completion. One reading makes such a T impossible to dispose of.
- **Fix:** exclude every claim carrying a qualifying finding from the completion, recompute until nothing changes, then test N3.

**B-4 (MINOR): the declared asymmetry (§11.3, l.325) is incomplete.**
- Under (b), K-EG claims carry a terminal `SCORING-UNAVAILABLE` code. The optimistic completion (l.70) still counts them as admitted, permanently.
- So under (b), NCTF is also blocked for any candidate containing K-EG claims. Similarly, under V-10 (a) a `POWER` code from a FAILED prediction cannot be resolved after the one unseal, but it is not marked terminal.
- **Fix:** state both effects in §11.3 and mark these codes terminal in §7.2.

**B-5 (MINOR): J1 can decide that a claim set is not a candidate at all.**
- J1 can rule a claim set an "isolated regularity", not a candidate (l.67). That removes the disposal obligation, which opens a judgment-based route to NCTF / case 1.
- **Fix:** have a reviewer audit J1 exclusion rulings, and include not-connected-but-planted sets in the V-9 study.

**B-6 (MINOR): leftover text and formatting.**
- The "Disclosed overlap" paragraph (l.58) splits the §2 table, so the L-J row (l.59) is orphaned.
- §5.7 (l.126-128) has no required wording for branch (b), although V-2 (l.339) and case 14 require "no out-of-sample test was possible".
- §5.2 R4 (l.101) states only the STRICT form and gives no (b) form.
- I found no remaining text that decides V-2 after the ruling (§14 row 8 is marked superseded), and no remaining V-10 "yes".

**B-7 (MINOR): one claim needs a narrower basis.**
- CA-9 (l.86) says "no H-19 route exists for prereg hypotheses". ADD §7 l.167-168 supports this, since predictions belong to CORPUS-candidate plans. B1 §6 l.87, however, talks about the predictions of a frozen candidate theory.
- **Fix:** cite ADD §7 as the basis and note the B1 §6 wording.

**Checked and found clean:**
- Absence of evidence is not treated as refutation in N3: grounds (iv)-(vi) now need a powered test.
- No prohibited access is authorized: §13 and the adoption text (l.349) exclude it. V-7 (a)'s "processed afresh under the same contract" matches ADD l.265 and authorizes nothing.
- The V-1…V-10 options and their bases are honest, apart from B-1.
- These citations are accurate: OP l.12, 15, 152, 174, 190, 191, 215, 235, 273; LDG l.5, 9, 56; TT l.301; P3b l.1365 (conditions 3 and 4), l.1370-1399; ADD l.162-163, l.223, l.247, l.258-270, §8; B1 l.48-50, l.82, l.87; prereg_v2 l.18-19, l.26, l.80-83, l.159-161; GL l.596, l.797 (H-16), l.848, G-LOG-0133 Readings, l.2206-2219.

### Verdict: NEEDS-REVISION

There are 2 material findings (B-1, B-2) and 5 minor ones. Each has a small, local fix.

**Files opened:**
- the proposal v1.1 (with a diff against v1) and VERDICT-CRITERIA-REVIEW.md;
- OP, LDG and TT (cited lines only);
- P3b l.1350-1400;
- ADD l.155-290;
- B1 l.48-92 and section headers;
- prereg_v2 (cited lines);
- PROD GL l.596, 797, 848, 2115-2135, 2206-2219.

Nothing inside the hard boundary was opened, listed or grepped. No S-ids were printed, and nothing was created or modified.

Orchestrator note: v1.2 §16 maps each round-3 finding to its repair.

---

## Round 4 — re-review of v1.2 (fresh reviewer)

## Round-4 re-review: VERDICT-CRITERIA-PROPOSAL-v1.2.md

The sha256 matches (`eca0b550…0d47`). I also checked that the W `prereg_v2.py` sha256 matches the hash frozen in G-LOG-0137 (`827ce461…`).

### Part A: Round-3 findings

| # | Status | v1.2 location and note |
|---|---|---|
| B-1 | RESOLVED | R4 l.105, V-2 l.349, §11.3 l.332-335. A Kind P core no longer depends on K predictions. New issues: B-4, B-5 below |
| B-2 | PARTIAL | P-5 l.68 and R1 l.102 were added. But the deadline only gates ROBUST. N3 (l.174) covers *every* candidate, including POST-HOC-ASSEMBLED ones (B-1 below). The Kind P extension cites only B1 l.87, which covers only the unseal |
| B-3 | RESOLVED | C\*(T) l.72-75; N3 l.174-186; exclusivity l.191. A stale term remains at l.217 (B-6) |
| B-4 | PARTIAL | (b) and (c) are declared (l.334-335); the codes are marked terminal (l.235, l.239). Undeclared effects remain (B-2 below) |
| B-5 | RESOLVED | J5 at l.67 and l.278; V-9 at l.356 |
| B-6 | PARTIAL | The §2 table, §5.7 l.132 and R4 forms are fixed. New stale text is listed in B-6 below |
| B-7 | RESOLVED | CA-9 l.90 cites ADD l.167-168, which I verified |

### Part B: Fresh pass

**B-1 (MATERIAL): late registration can block NCTF, but can never create ROBUST.**
- A T registered after the outcomes is still a candidate. It fails R1, but N3 requires every candidate to be disposed.
- After seeing results, anyone can register a POST-HOC-ASSEMBLED T built from supported, non-refuted claims. Its C\*(T) keeps a coherent core, so NCTF becomes permanently unreachable. The outcome is then OPEN, and the code is terminal (l.240).
- This is a one-directional change after results, which OP l.191 forbids.
- The task's "register many candidates" route is a milder form of the same problem.
- **Smallest fix:** N3 and N5 range only over candidates registered under P-5. POST-HOC-ASSEMBLED candidates are reported but block nothing. Registrations cannot be withdrawn.

**B-2 (MATERIAL): a registered Kind P candidate can never be disposed, and §11.3 does not declare this.**
- For frozen H2 and H4, none of the qualifying findings can fire:
  - (iv) cannot fire on H2 (l.221), and H4 has no NR-P;
  - (v) needs a "pre-registered, powered artifact-favouring criterion" that no frozen instrument contains (B1 §4 l.66-70) and that no V-decision commissions;
  - (i) and (vi) apply only to K claims.
- So once T = {H2, H4} is registered (the route recommended in §5.10 l.160 and case 16), NCTF is unreachable by construction unless the two are jointly unsatisfiable. The outcome can only be ROBUST or OPEN.
- K-other candidates behave the same way: they can never meet CA-9, and only grounds (i)–(iii) can fire on them.
- §11.3's "this is symmetric" statement is therefore wrong for Kind P claims, which can confirm a theory but can never dispose of it.
- **Smallest fix:** declare both effects in §11.3 and in V-2. Then either add a V-decision for a pre-data powered disconfirmation criterion for Kind P claims (the ground (v) dependency belongs in §9 and §12), or state explicitly that NCTF is unreachable while such a T is registered.

**B-3 (MATERIAL): ROBUST does not require R1 / θ_D.**
- B1 l.53 says "A theory needs both" (R1 and R2), and B1 l.9 keeps reproducibility (θ_D, R1, R2) as a separate question.
- CA-6 (l.87) requires only R2 for Kind P and only the prediction for Kind K.
- θ_D adequacy appears only for NCTF (N2 (c), V-5). The `INSTRUMENT` "θ_D … exceeded" trigger (l.236) is wired to no ROBUST condition.
- So ROBUST can be stated without evidence B1 requires, and NCTF faces a stricter instrument standard than ROBUST.
- **Smallest fix:** add a θ_D adequacy requirement (the V-5 rule) to CA-6 for both kinds. Until V-5 is decided, CA-6 is `CRITERIA`.

**B-4 (MATERIAL): V-2 options are not presented honestly.**
- The l.349 rationale, "(i): branch-independent, so it cannot be steered", implies that (ii) is not. It is: under (ii) a P-only core is never ROBUST, whatever the scoring.
- (i) lets ROBUST be stated with no corroboration step. That departs from OP l.15 and §27 ("FORMALIZE → CORROBORATE → … CONCLUDE"), F1 (l.30) and B1 l.9 ("Track B, then H-19").
- The §5.7 wording discloses the missing out-of-sample test, but not the departure from these governing sources.
- **Smallest fix:** state in V-2 that both (i) and (ii) are branch-independent, and that (i) departs from OP l.15/§27 and B1 l.9 and l.87. Put that conflict to the human explicitly.

**B-5 (MINOR): P-5's "operational consequence" (l.68).**
- It authorizes nothing, and §13 holds.
- But combined with the OP §20 order (S5 → S5a/S5b, l.210), a mixed P+K candidate cannot be registered before prereg_v2 runs, because K records come later. Candidates that include Kind P claims are also generated outside the post-S5b charter procedure, so N2 (d) does not cover them.
- **Fix:** declare this. Add "this neither schedules nor authorizes any prereg_v2 run."

**B-6 (MINOR): stale text.**
- l.217: "optimistic completion" should be C\*(T).
- l.342: "V-2 is taken as a conditional, so the ADD §6 ruling selects the branch" contradicts the redesigned V-2.
- l.393: §15 row B4, "V-2 is a pre-registered conditional", is not marked superseded.

**B-7 (MINOR): two definition gaps.**
- C\*(T) (l.72) calls the retained claims "pending". Claims that permanently fail a condition without a qualifying finding (H1 under CA-8, K-other under CA-9, R2-FRAGILE) are also retained. The wording should say so.
- Ground (i) (l.175), "no surviving narrowed version", is ambiguous: under P-5, a narrowed record is not in T's hashed set.

**Checked and found clean:**
- No candidate is disposed by absence of evidence. Grounds (iv)–(vi) require power, and (ii) and (iii) are logical or audited.
- Exclusivity (l.191) is valid.
- No indirect access is authorized (§13, l.359).
- Citations are accurate: B1 l.48-53 and l.87; ADD l.161-163, l.167-168 and l.258-270; prereg_v2 l.18-26 and l.80-83; OP l.12, l.152, l.191 and l.215; GL G-LOG-0137 and G-LOG-0140 (l.2206-2219).

### Verdict: NEEDS-REVISION

There are 4 MATERIAL findings (B-1 to B-4) and 3 MINOR ones. All the fixes are local text or rule changes.

**Files opened:**
- v1.2 and VERDICT-CRITERIA-REVIEW.md;
- B1 l.40-95;
- prereg_v2 (header, l.70-95, l.150-165);
- ADD l.158-272;
- OP cited lines (l.10-16, l.148-155, l.170-176, l.189-192, l.208-218, l.270-275);
- P3b (grep for POST-HOC-NARROWED only);
- PROD GL G-LOG-0137 and G-LOG-0140.

Nothing inside the hard boundary was opened, listed or grepped. No S-ids were printed, and nothing was created or modified.

Orchestrator note: v1.3 §17 maps each round-4 finding to its repair. In v1.3 the V-2 recommendation changed from (i) to (ii) because of finding B-4.

---

## Round 5 — re-review of v1.3 (fresh reviewer)

## Round-5 re-review of VERDICT-CRITERIA-PROPOSAL-v1.3.md

The sha256 matches (`bd4f3d42…1502`). Line numbers below refer to v1.3 unless another file is named.

### Part A: Round-4 findings

| # | Status | Where in v1.3, and what remains |
|---|---|---|
| B-1 | PARTIAL | P-5 (l.68), N3 (l.178) and N5 (l.192) are now restricted to P-5-registered candidates. N4 (l.191) and the §6.1 definition (l.169) still cover every candidate (finding 2) |
| B-2 | PARTIAL | §11.3 (d) (l.340) declares the Kind P effect, and V-11 (l.363) is added. The K-other repair (l.76, l.341) creates a new material defect (finding 1). The route V-11 offers is misstated (finding 3) |
| B-3 | RESOLVED | CA-6 (l.91), V-5 (l.358), §11.8 (l.346). One stale spot remains in §5.9 (finding 6) |
| B-4 | PARTIAL | The V-2 row (l.355) now declares that (i) departs from the sources. But R4 (l.109) still calls (i) "recommended", and "(ii) follows those sources" overstates (finding 4) |
| B-5 | RESOLVED | l.68-72 |
| B-6 | RESOLVED | All three listed items are fixed (l.221, l.348, l.400). New stale text is in findings 4 and 6 |
| B-7 | RESOLVED | l.76, l.179 |

### Part B: Fresh pass

**1. MATERIAL: the "structurally ineligible" rule disposes of K-other claims without any evidence against them (§3 l.76, §11.3 (e) l.341).**
- A candidate whose coherent part is made only of K-other claims (HISTORICAL, DEFINITIONAL, STRUCTURAL or EXPLANATORY) ends up with an empty or too-small C\*(T). It is therefore "disposed" and counts toward NCTF, although nothing was found against it.
- The claims are not refuted. They are only untestable out of sample under this method (P3b l.1395-1396). That is a limit of the method, and the proposal handles the same kind of limit as SCOPE / UNCORROBORATED elsewhere. §7.4 (l.261) forbids reading SCOPE as "no theory".
- It also creates a lever after S5 data are seen. `claim_type` is declared at TEST-DEFINED, which comes after S5. Choosing a non-EG type now removes a claim from the set that blocks NCTF. This contradicts P3b l.1393-1394: declaring a non-empirical type "only lowers the attainable level, so it cannot be used to evade a test".
- The rule is inconsistent with the rest of the text:
  - §6.1 (l.169) and the §6.5 wording "Candidates and grounds" (l.206) know only finding-based disposal. No ground (i)–(vi) covers ineligibility.
  - Under V-2 (iii), K-other claims can be core (P-4, l.96). Removing them from C\*(T) would then break exclusivity, yet l.76 does not say the rule applies only under (i)/(ii).
- **Smallest fix:** keep K-other claims in C\*(T), and declare in §11.3 that K-other candidates block NCTF. Alternatively, keep the removal but give it a terminal OPEN code, list K-other theories as a mandatory scope exclusion in the §6.5 wording, and restrict the rule to V-2 (i)/(ii).

**2. MATERIAL: N4 (l.191) and §6.1 (l.169) still range over "no candidate" / "every candidate".**
- A POST-HOC-ASSEMBLED candidate that is undisposed because evidence is missing therefore still fails N4 and blocks NCTF. That is the round-4 B-1 lever again.
- **Fix:** add "registered under P-5" to N4 and to §6.1.

**3. MATERIAL: V-11 misstates the route that G-LOG-0133 lays down (V-11 l.363, §11.3 (d) l.340).**
- PROD GL l.2121 says "H1 and H4 non-rejections read OPEN". l.2124 says NR-P for H4 is "not decided". l.2125 says any effect comes "only through the new pre-registration version, review, freeze and human act".
- prereg_v2 l.159-161 also hard-codes NR → OPEN.
- V-11 offers "an interpretation rule outside prereg_v2 … without changing prereg_v2" that would let an H4 non-rejection dispose of a claim. That overrides a frozen reading by a route the governing record does not provide.
- **Fix:** state that V-11 needs a new pre-registration version under G-LOG-0133's procedure, before any S5 data.

**4. MINOR: the V-2 recommendation is not carried through the rest of the text.**
- R4 (l.109) still reads "Under V-2 (i) (recommended)".
- §11.3 (l.336-339) still argues symmetry under (i). Under (ii), with S5c prohibited (GL l.848), ROBUST cannot be reached while NCTF can (through finding 1 and ground ii). The only declaration of this is the ambiguous "while NCTF may not be" (l.355).
- "(ii) follows those sources" overstates. OP §13 requires *independent* corroboration, and V-4's recommendation of "not D" means H-19 is not that (§5.3).
- **Fix:** relabel R4, declare the (ii) asymmetry in §11.3, and qualify the OP §13 claim.

**5. MINOR: the Kind P registration deadline leaks (P-5 l.68).**
- The deadline is "before prereg_v2 outputs are seen". But the S5a/S5b analysts see the S5 data that determine H2 and H4 (dated contradictions, birth kinds) before those outputs exist.
- G-LOG-0140 uses "before any S5 data".
- **Fix:** either move the deadline to "before S5 data", which rules out mixed P+K candidates (declare this), or declare the leak.

**6. MINOR: stale lists.**
- §5.9 (l.150) omits V-5 from CA-6's dependencies.
- §11.10 (l.348), the adoption text (l.366) and §13 (l.370) list the studies for V-5/V-8/V-9 (V-10) but omit the V-10 (b) and V-11 studies. The adoption text's generic "authorizes no … study" prevents any actual authorization, so no indirect access results.

**Checked and clean:**
- P-5's operational consequences authorize nothing (l.68).
- N3/N5 exclusivity holds under V-2 (i)/(ii) once fix 1 is scoped.
- Grounds (iv)–(vi) still require power.
- These citations are accurate: OP l.12, l.15, l.191, §13, §20 and §27; B1 l.9, l.48-53, l.82 and l.87; ADD l.161-163, l.167-168 and l.268-270; G-LOG-0133 and G-LOG-0140.
- V-1, V-3, V-5 to V-8 and V-10 are honest.

### Verdict: NEEDS-REVISION

There are 3 MATERIAL findings (1–3) and 3 MINOR ones (4–6). Every fix is a local text or rule change.

**Files opened:** v1.3, the v1.2 diff, VERDICT-CRITERIA-REVIEW.md (round 4), OP (cited lines), B1 l.5-12, l.48-56 and l.80-90, prereg_v2 l.75-85 and l.155-165, P3b l.1379-1400 (and a grep of the same file for `claim_type`), ADD l.160-170 and l.256-272, PROD GL G-LOG-0133 and G-LOG-0140 plus l.596, l.797 and l.848. Nothing inside the hard boundary was opened, listed or grepped. No S-ids were printed, and nothing was created or modified.

Orchestrator note: v1.4 §18 maps each round-5 finding to its repair.

---

## Round 6 — focused verification of v1.4 (fresh reviewer)

**Round-6 focused verification of VERDICT-CRITERIA-PROPOSAL-v1.4.md.** The sha256 matches (`1a43b205…7fb`). All line numbers below are from v1.4.

### Part A: status of the Round-5 findings

| # | Status | Where in v1.4 |
|---|---|---|
| 1 K-other removal | RESOLVED | §3 l.76: the removal is withdrawn and K-other claims stay in C\*(T). §11.3 (e) l.341 declares that they block NCTF, with the terminal `SCOPE` code. The `SCOPE` row (l.238) is extended. The rule is scoped to V-2 (i)/(ii), and the P3b l.1393-1394 lever is closed. |
| 2 N4 and §6.1 not restricted | RESOLVED | l.169 and l.191 now carry the P-5 restriction. |
| 3 V-11 route | RESOLVED | V-11 (l.363) and §11.3 (d) (l.340) now require a new pre-registration version. The quotes match GL l.2121, l.2124 and l.2125. §13 (l.371) forbids a new version. |
| 4 V-2 not carried through | RESOLVED, with a minor new issue (B-3) | R4 is relabelled (l.109). §11.3 opening, (a) and (f) are updated. The V-2 claim is qualified to "order only". |
| 5 Kind P deadline leak | PARTIAL | P-5 (l.68-70) is fixed. Unchanged text elsewhere still uses the old deadline and a mixed candidate (B-1, B-2). |
| 6 Stale lists | RESOLVED | l.150, l.349, l.367 and l.371 are updated. |

### Part B: regressions in the changed text

**B-1. MINOR, but the most important: the §5.10 ROBUST witness (l.153-164) contradicts the new P-5 rule.**
- The witness T = {c₁ = H4 (Kind P), c₂, c₃ (K-EG)} is a mixed P+K candidate.
- P-5 l.70 now says mixed candidates "cannot qualify". The witness therefore cannot satisfy R1.
- §11.3 item 3 (l.337) still cites §5.10 as proof that ROBUST is reachable in principle.
- ROBUST is still reachable with a K-EG-only core, so nothing is predetermined. But the stated witness is invalid.
- Fix: replace c₁ with a third K-EG claim, or drop it with k_min ≤ 2. Adjust the "decisions" sentence to match.

**B-2. MINOR: the old deadline survives in unchanged text.**
- §5.10 l.164 and §12 row 16 (l.330) still say "registered under P-5 before the prereg_v2 outputs".
- P-5 now requires "before any S5 data". Read alone, these two rows re-open the leak that Round-5 finding 5 closed.
- P-5 is the definition, so this is not material.
- Fix: change both to "before any S5 data".

**B-3. MINOR: the V-2 row (l.356) asserts as settled something that is still open.**
- The row says independent corroboration is something that "no option can supply".
- §5.3 l.117-118 labels the single-programme D-defeat a HYPOTHESIS, and V-4 still offers "can be D" (l.358). The new sentence therefore pre-empts an open option.
- Fix: write "under V-4's recommended 'not D', no option can supply that".

**Checked and clean (no regression found):**
- **(i) Verdict without evidence.** No change lets a verdict be stated without its evidence. Disposal is now finding-only (l.76).
- **(ii) Absence or method limit read as refutation.** K-other claims are treated as a method limit (`SCOPE`, terminal), never as a refutation. §7.4 still forbids reading `SCOPE` as "no theory".
- **(iii) Undeclared predetermination.** The (ii) outcome (likely OPEN while S5c stays prohibited) is declared in §11.3 (f).
- **(iv) Prohibited access.** P-5's consequences still authorize nothing. Every study, including V-10 (b) and V-11, needs its own act. A new pre-registration version is explicitly excluded (l.371).
- **(v) Governing sources.** Every check matched:
  - G-LOG-0133 matches GL l.2121, l.2124 and l.2125.
  - GL l.848 says H-19 stays SEALED and S5c needs a separate decision.
  - P3b l.1393-1394 is quoted accurately.
  - B1 l.87 is quoted verbatim.
  - OP §20 (l.209) puts the order S5 → S5a/S5b → P3b, which supports "K records after S5b".
  - OP §27 (l.273) gives the order FORMALIZE → CORROBORATE → CONCLUDE.

### Verdict: PASS-WITH-MINOR-FIX

There are no material findings. B-1 to B-3 are local text edits. B-1 should be fixed before adoption, because §11.3's claim that both outcomes are reachable in principle currently rests on a witness the new P-5 rule excludes.

**Files opened:**
- v1.4 (by sha256 check, the diff and selected ranges) and v1.3 (through the diff)
- VERDICT-CRITERIA-REVIEW.md, Round 5 only (l.354-422)
- OP: section headers and grep hits (§13, §20, §27)
- P3b continuation protocol l.1390-1396
- B1 l.85-88
- PROD P3B-GOVERNANCE-LOG.md: l.845-850, l.2110-2130 and grep hits for "before any S5 data"

Nothing inside the hard boundary was opened, listed or grepped. No S-ids were printed, nothing was created or modified, and no git commands were run.

---

## Orchestrator check of v1.5 (not an independent review)

`diff v1.4 v1.5` changes 24 lines, all confined to:
- the version header;
- the §5.10 witness and its dependency sentence (B-1);
- the two deadline phrases (B-2);
- the V-2 row clause (B-3);
- the new §19 repair map.

No rule, threshold, outcome condition or authorization text outside these locations changed. A grep finds no remaining "before the prereg_v2 outputs" and no Kind P claim in the witness.

**Unresolved findings carried to the human:** none MATERIAL. The proposal deliberately leaves eleven decisions (V-1…V-11) open. Each needs a separate human act; none is taken by this record.


---

## Round 7 — final independent review of v1.5 (worker, challenger, clarification)

Commissioned by the human's pasted task "S-Series — Final Independent Review of Verdict Criteria v1.5" (2026-10-13). Read-only. The orchestrator first established the target: v1.5 at W commit `a3f6d71c8`, sha256 `8f0a9d2f7d21046593ad28392b613fc1b421286ea2c034d107ce7b8074d6797c`. The v1.4→v1.5 diff is confined to the round-6 fixes, the header and §19. Three fresh-context `kos-theory-reviewer` passes followed: (7a) a worker review of the whole artifact; (7b) an independent challenger review of the worker's findings; (7c) the worker's clarification of the challenger's points. **Independence limit:** all reviewers are the same model as the drafter, and the drafter wrote their prompts. They received no drafting reasoning. They did see earlier review records and the fix list, where part D (the diff check) required them.

**Round-7 result on `8f0a9d2f…797c`: NEEDS-REVISION.** Two MATERIAL findings (M-1, N-1), agreed by all passes; nine MINOR findings (m-1…m-8, N-2). The three round-6 fixes were found correct. Repair map: v1.6 §20.

### 7a. Worker review of v1.5 (verbatim)

**Verdict: NEEDS-REVISION.** One MATERIAL finding (M-1), narrow (about two sentences to fix). The three round-6 fixes (B-1..B-3) are correct, and the governance framing is sound. Everything else is MINOR.

**M-1 — MATERIAL. An NCTF disposal has no proof standard and no independent reproduction; ROBUST requires both.**
- Where: §3 l.74 and l.77; §5.2 l.110 (R5); §5.8 l.147; §6.2 l.180 (ground ii) and l.193 ("Sufficient"); §8.1 l.272-273.
- FACT: ROBUST needs "R5: a complete verdict record, with the mechanical part reproduced by an independent reviewer" (l.110). §5.8 (l.147) lists only ROBUST conditions for recomputation. The NCTF sufficient condition is "N1–N5 plus the verdict record and the human act" (l.193); there is no reproduction requirement. For coherence (a), satisfiability needs "a script-checked witness model or a SAT/SMT certificate" (l.74). Nothing equivalent is required for the negative statements on which disposal rests: "C\*(T) has no coherent core" (l.77) and "jointly unsatisfiable and has no coherent sub-core of size ≥ k_min" (l.180). OP l.174: "No counterexample found is not a proof unless the search was exhaustive over the relevant finite domain".
- INFERENCE: a disposal is a universal claim over subsets of C\*(T), partly resting on J1 connectedness judgments. As written, it could be accepted from a single unreproduced computation with no unsatisfiability certificate or exhaustive enumeration. The same error would be caught in the ROBUST direction (R5) but not in the NCTF direction, so an erroneous NCTF could be adopted where the correct outcome is OPEN. [The worker originally added that this "contradicts the symmetry claim in §11.3 (l.336) and §11.8 (l.347)"; withdrawn in 7c.]
- Required action: add to §6.2 an N-condition requiring the N3 disposal computation to be independently reproduced (C\*(T), each qualifying finding, and the absence of any coherent sub-core of size ≥ k_min); require the absence claim to carry an UNSAT certificate or a recorded exhaustive enumeration, with J1 rulings audited for every candidate subset relied on; extend §5.8 to NCTF; add a repair row.

**m-1 — MINOR.** §12 V-2, l.356: the recommendation column ("(ii) is recommended as consistent with the governing sources") says more than the option text allows. Under the recommended V-4, (ii) also lacks OP §13's independent corroboration; it matches OP §27's order and B1 l.87's "corroboration set". Action: say that both options depart from OP §13's independent corroboration under V-4 "not D"; (ii) keeps the OP §27 order and B1 l.87; (i) departs from those as well.

**m-2 — MINOR (next to the B-1 fix).** §5.10 l.164; §11.5 l.344 vs case 16 l.330. l.164 says "V-8 is not needed, because the witness contains no Kind P claim", then offers a Kind P core alternative. CA-6 for Kind P needs V-5 and V-8 (l.91, l.306). Whether CA-8 for H2/H4 needs the C1 model is ambiguous: case 16 implies only H1 fails CA-8; §11.5 says for H4's agent classifications "the residual is `INSTRUMENT` until the C1 model exists". Action: state the alternative's dependencies (V-2 (i) as a recorded departure, V-5, V-8, C1 if needed) and settle CA-8 for H2/H4 in §4.

**m-3 — MINOR.** §5.10 l.153-164 asserts "R1–R5 hold" without listing all premises: θ_D within the V-5 rule (CA-6 R1); CA-3; coherence (b); R5 (an act); S5a/S5b completion and the approved charter (P-5 l.71). Action: add them.

**m-4 — MINOR.** §6.7 l.221: "a claim that belongs to every coherent core of C\*(T₁) is REFUTED-IN-CORPUS" — by §3 l.76 such a claim is not in C\*(T₁), so the premise holds only vacuously. Action: reword as "every coherent subset of T₁, with all its claims treated as admitted, contains the refuted claim".

**m-5 — MINOR.** Header l.11; P-5 l.68-69; §11.10 l.349. GL G-LOG-0140 (l.2206-2218) records that the orchestrator's search printed truncated fragments of 5 S5 batch-input lines and that "Nothing from it is used in the proposal". v1.5 l.11 lists `_batch_input*` under "Not used" — a statement about use, not exposure, so accurate. But P-5 and §11.10 hinge on "before any S5 data are seen", and v1.5 does not say whether batch inputs count as S5 data. No conclusion about consequences. Action: define "S5 data"; add a header pointer to the G-LOG-0140 "Disclosed deviation" row; leave to the human whether the exposure bears on any P-5 registration.

**m-6 — MINOR.** l.73 defines "Core" as a unique set; N3 (ii) (l.180) and disposal (l.77) use "coherent core" as a subset. Exclusivity still holds (N5 backstop). Action: define "a core" as any subset meeting the conditions.

**m-7 — MINOR.** F1 (l.30) "canonical theory → final verdict" vs §5.7 (no canonical claim); OP §27 (l.273) has CANONICALIZE "only on sufficient evidence". Action: one reconciling sentence.

**m-8 — MINOR (editorial).** V-11 before V-10 (l.364-365); `CRITERIA` lists "V-2…V-11, k_min" though k_min is V-3 (l.246); c₁ forward-references c₂ (l.154); §16 l.414 historical "(i), recommended".

**Part D (diff v1.4→v1.5, run by the worker).** Changes confined to title, header, §5.10, case 16, the V-2 row and §19, matching the orchestrator account. B-1 correct: R1 (K-EG deadline, not mixed), R2 (conditional on satisfiability, connectedness, k_min ≤ 3), R3 (CA-4, CA-5 under V-7 (a), CA-7, CA-8 by C1; CA-6 prediction part satisfied, R1 premise missing — m-3), R4 under (i) and (ii). Dependency sentence correct (one confirmed prediction per claim, ADD l.167-168; "two suffice" with k_min ≤ 2; V-8 governs only Kind P CA-6). B-2 correct and complete (no remaining "before the prereg_v2 outputs"). B-3 correct (consistent with V-4 options l.358 and §5.3 l.117). §11.3 citations valid.

**Part E (disclosed deviation).** GL G-LOG-0140 records the deviation; AUD and the review record cover only the subagents and neither mention nor contradict it; v1.5 l.10-11 say "governing documents only" and list `_batch_input*` as "Not used". The records are consistent; v1.5's provenance is accurate about use but silent about exposure (m-5). The fragments were not inspected, so nothing beyond the GL assertion can be verified; nothing is inferred about consequences.

**Clean checks (evidence given in the report):** OPEN never read as support or refutation (§7.1, §7.4); missing/underpowered/unordered/method-limited evidence never treated as absence (C\*(T), N4, §6.4, "Not grounds", `SCOPE`, `POWER`; ADD l.281; P3b l.1370-1373); NCTF requires a completed, adequate search with sensitivity fixed in advance (N1, N2 (a)–(d), V-9); ROBUST strictly scoped (§5.7, P-1); six layers distinct (§2, overlap disclosed); exclusivity follows; recombination does not inflate error control (ADD l.251-253); thresholds have a basis or are HUMAN (π = 0.7, n_s ≥ 10, ≥ 5 P-components, N_support = 2, R2, F10 arithmetic); finite checks not presented as proofs (§5.4); label, V-1..V-11 left to the human, nothing authorized, readiness distinct from execution; breach and scoreability preserved; citations verified across OP, B1, prereg_v2, ADD, P3b, ARCH, TT, LDG and GL.

**Files opened:** v1.5 (full); v1.4 (diff, sha256); REVIEW (l.1-30, l.426-501, grep); AUD (full); OP, ARCH, P3b, ADD, B1, prereg_v2, LDG, TT (cited ranges); PROD GL (l.596, l.797, l.848, l.2118-2126, l.2206-2218; grep). Hard boundary respected; no S-ids; nothing created or modified; no git commands.

### 7b. Challenger review (verbatim in substance)

**Final verdict on `8f0a9d2f…797c`: NEEDS-REVISION.** Two MATERIAL defects: M-1 (confirmed and stronger) and new N-1.

- **M-1: AGREE, stronger.** Checked every other place that might supply reproduction or a certificate for NCTF; none does: §8.1 (step 3 checks R1–R5; step 4 only N1–N5); §8.3 (lists contents, no proof standard); J3 (ground iii only); J5 (candidate-level exclusions only); §6.3–§6.6 silent. Read literally, a subset with no witness produced is "not coherent", so a solver timeout or an unattempted formalization would count toward "no coherent core", contrary to OP l.174. Extra lever missed by the worker: J1 rulings on connectedness feed coherence (c) for every candidate sub-core; a post-data "not connected" ruling can dispose of T; J1 is audited for ROBUST (§5.8) but not for NCTF. Partial mitigation: §6.4 l.203 ("Any dependence of a disposal on missing evidence fails N4") arguably catches a missing witness but gives no test of proof of absence. Correction: §11.8 claims symmetry only for the instrument standard and §11.3 l.336 concerns V-2 steering, so "contradicts" overstates; the asymmetry is real but not internally contradicted. Action: N6 (or extended l.193) for independent reproduction of N3; per candidate an UNSAT certificate or recorded exhaustive enumeration of subsets of size ≥ k_min, each with an unsatisfiability certificate or an audited J1 "not connected" ruling; §5.8 to audit J1–J3 for NCTF; a subset with no witness attempt is pending (OPEN `INSTRUMENT` or `COVERAGE`), not incoherent.
- **m-1: AGREE, MINOR.** Fix: "consistent with the *order* of the governing sources".
- **m-2: AGREE, MINOR.** The Kind P alternative also needs V-5, a recorded V-2 (i) departure, a J1 ruling that H2 and H4 share one formal object, and CA-8 for H4; the case 16 / §11.5 tension is real but affects a reachability witness, not a verdict rule.
- **m-3: AGREE, MINOR.** R5 is a procedural act; fix: write the premises or say "R1–R4, given the listed decisions; R5 and R6 are acts".
- **m-4: AGREE, MINOR.** Should read "every coherent core of T₁". Introduced by the round-4 repair (§17 B-6).
- **m-5: AGREE, MINOR, sharper action.** GL l.2216 text quoted. v1.5 l.11 lists "S5 data or outputs" separately from `_batch_input*`, implying batch input is not "S5 data", but never says so. If batch input counted as S5 data, the Kind P P-5 deadline might already have passed — a material consequence. The narrow reading seems right given the content, but it is a human ruling. Action: define "S5 data" and point to G-LOG-0140 so the human can rule at adoption. Inputs not inspected.
- **m-6: AGREE, MINOR** (l.76 settles the reading; terminology only). **m-7: AGREE, MINOR, weaker** (OP l.272 makes canonicalization conditional; ARCH §7 "later, by governance"). **m-8: AGREE, MINOR.** **Three v1.5 fixes: AGREE correct.**
- **N-1 (MATERIAL, new): K-other candidates have no registration deadline.** P-5 (l.68) ties the deadline to "before the confirmatory outcome of any of its claims is seen" and specifies only Kind P and K-EG. K-other claims "cannot meet" CA-9 (l.94, P-4 l.96), so their deadline is never reached and they can never be `POST-HOC-ASSEMBLED`. They stay in C\*(T), "block NCTF" with terminal `SCOPE` (l.76, l.341); "Registrations cannot be withdrawn" (l.68). Only Kind P candidates are expressly bound to the charter procedure (l.71); no rule says who may register; no J5 counterpart for registrations. Consequence: after S5b, or after the unseal, a connected, satisfiable K-other set of size ≥ k_min can be registered and permanently turns a computed NCTF into OPEN — selection after results between two outcomes (OP l.191; §11.9/§11.10). Action: a deadline for every kind (before the unseal; before S5b results; or a charter-fixed closing date); later registration `POST-HOC-ASSEMBLED`; every registration from the approved charter procedure.
- **N-2 (MINOR, new):** exclusivity re-derived and holds; for Kind P claims CA-7 is "—" and ground (i) presumes a STATUS field they lack — harmless but should be stated. Exhaustiveness by construction (OPEN default, l.230).
- Other checks: low power handled (V-8; `POWER`; N2 (b)); breach and scoreability not presumed resolved (l.137, l.150, l.243, l.265); nothing authorizes execution (l.3, l.8, l.68, l.292, l.367, §13); labels and V-1..V-11 hold; forcing OPEN possible only through N-1; avoiding OPEN by deletion blocked (l.68, J5); J1 sub-core rulings in N3 unaudited (M-1).
- Files opened: v1.5 (full, sha256); OP l.148-156, 170-176, 186-192, 268-276; REVIEW (grep only); PROD GL (grep G-LOG-0140; l.2206-2218). Hard boundary respected; no S-ids; nothing created or modified; no git writes.

### 7c. Worker clarification (verbatim in substance)

Updated verdict: **NEEDS-REVISION**, two MATERIAL findings (M-1 with corrected wording, and N-1); m-1..m-8 and the correctness of the three round-6 fixes stand.
1. **M-1:** accepts the correction — "contradicts" should read "the asymmetry is not covered by, or declared in, the symmetry discussion of §11.3 and §11.8". M-1 stands independently. Accepts both additions: the J1 audit gap (J5 audits only isolated-regularity exclusions, l.282; §5.8 audits J1–J3 only for ROBUST, l.147) and the missing-witness reading (l.74 defines satisfiability positively; nothing says a missing witness is not unsatisfiability, contrary to §5.6 l.131 and P3b l.1370-1373). Extended action: independent reproduction; UNSAT certificate or recorded exhaustive enumeration for ground (ii); J5-style audit of every J1 "not connected" ruling N3 relies on; an explicit rule that a missing witness never counts as unsatisfiability.
2. **N-1: AGREE, MATERIAL.** Verified against v1.5: the P-5 deadline is vacuous for a pure K-other candidate (l.68, l.94, l.96, l.244; a mixed K-EG + K-other candidate is bound by the K-EG deadline). Once registered it blocks NCTF permanently (l.76, l.341, l.238, l.178, l.192, l.68). Nothing closes the gap: l.71 describes procedure but sets no deadline or authority; N1 (l.172) does not exclude candidates registered outside the pass; J5 (l.282) audits only exclusions; §11.9 (l.348) limits charter conditions, not registrations; §11.10 (l.349) limits decisions; OP l.191 (§8.1 l.275) covers criteria changes, not adding a candidate; §11.3 (e) declares the blocking but not the timing. Works only toward OPEN and can never produce ROBUST, but it is post-result selection between outcomes, so MATERIAL. The worker had earlier treated the registration lever as declared and missed the unbound timing. Action: an explicit deadline for every candidate (at the latest the end of the approved recovery pass, in any case before the unseal); later registrations `POST-HOC-ASSEMBLED`; registration only through the charter procedure, with J5 auditing every J1 ruling that admits a set as a candidate; a repair row.

**Orchestrator post-review check:** W tree clean at `a3f6d71c8`; v1.5, prereg_v1 and prereg_v2 hashes unchanged; PROD governance log, CONTEXT.md, TODO and session log without diff. The human then authorized ("yes") drafting v1.6 to fix these findings, followed by one focused independent re-review.

---

## Round 8 — focused re-review of v1.6 (fresh reviewer)

Artifact: `VERDICT-CRITERIA-PROPOSAL-v1.6.md` sha256 `22f58237663133e6e088e2f357444b4e1909b906b407024947c81c5a361f9e1c`. Fresh-context `kos-theory-reviewer`, not involved in rounds 1–7.

**Verdict on `22f58237…9e1c`: NEEDS-REVISION.** v1.6 fixes M-1 and almost all minor findings. N-1 is only partly fixed, and the new P-5 close of registration adds a MATERIAL defect (NF-1). (Verbatim in substance below.)

**Integrity:** sha256 matches; v1.5 is `8f0a9d2f…6797c`; diff v1.5→v1.6 run by the reviewer (179 diff lines); all changes in the places §20 names, plus the header and the §16 note.

**A. Round-7 findings**

| Finding | Status | Evidence in v1.6 |
|---|---|---|
| M-1 | RESOLVED (minor residuals NF-3, NF-4, NF-5) | §3 incoherence standard l.77; disposal needs every subset of size ≥ k_min shown incoherent (l.80, l.183); missing witness not a ground (l.196); N6 (l.199); §5.8 cross-ref (l.150); J5 (l.289); §8.3 (l.297); `COVERAGE`/`INSTRUMENT` rows (l.244, l.247) |
| N-1 | PARTIAL (NF-1, NF-2) | close of registration for all kinds through the charter procedure (l.70); §11.3 (e) (l.349); `POST-HOC-ASSEMBLED` row (l.251). But the close is tied to when the verdict computation happens, not to when results become visible, and that timing is not fixed |
| m-1 | RESOLVED | l.364 |
| m-2 | RESOLVED (nit: the R2 replicate-run stage behind Kind P CA-6 not named) | l.169; CA-8 row l.96; case 16 l.338 |
| m-3 | RESOLVED (editorial residual NF-6) | l.157-161 |
| m-4 | RESOLVED | l.228-230 |
| m-5 | PARTIAL (NF-2) | l.69, l.12, l.374, l.357 |
| m-6 | RESOLVED | l.75-76 |
| m-7 | RESOLVED | l.31; OP l.272-273 and ARCH §7 l.286 checked |
| m-8 | RESOLVED | l.372-373, l.253, l.157, l.423 |
| N-2 | RESOLVED | l.202; l.95 |

**B. Specific checks.** (2) Monotonicity claimed only for UNSAT certificates, correctly; disposal now needs a positive showing for every subset; undetermined blocks disposal and never supports ROBUST (R2 needs a witness), though not said outright (NF-4); exclusivity holds assuming sound checkers and one J1 ruling per set; OPEN still residual. (3) N6 matches R5/§5.8 for the disposal itself; NCTF still reachable (§6.7 witness satisfies it); residuals NF-3, NF-5. (4) The close narrows N-1 but does not close it (NF-1); consistent with the Kind P and K-EG deadlines; in practice the earlier of the first §8.1 computation and the unseal; gameable both ways. (5) V-12 offers a real option (b) and qualifies its recommendation, but the §3 definition is presumptive (NF-2); count of twelve consistent (l.253, l.357, l.374, l.376, l.472). (6) §6.7 satisfies the rules; §5.10 too apart from NF-6. (7) Label intact; nothing authorized; breach and scoreability not presumed resolved; decisions human. (8) No stale "N1–N5", "sub-core" or "eleven"; "coherent core" used correctly; new inconsistencies NF-3, NF-6.

**C. New findings**

- **NF-1 — MATERIAL.** §3 P-5 l.70; §8.1 l.276-282; §11.3 (e) l.349. FACT: the close is "before any N3 disposal or admission evaluation of any candidate is computed (§8.1 steps 1-2), and in any case before the unseal"; §8.1 does not fix when step 1 may start; K records "exist only after S5b" (l.72); G-LOG-0028 puts the synthesis charter "after S5b, informed by the empirical results of S5a and S5b" (GL l.596); P3b §13.9a STATUS (the Kind K CA-4 instrument) is assigned during S5a/S5b (P3b l.1359-1375). INFERENCE: (a) the close can be triggered early — once prereg_v2 outputs exist, evaluating a Kind P candidate's CA-4 closes registration before any K candidate is registered, making every K candidate `POST-HOC-ASSEMBLED`; this removes ROBUST under V-2 (ii) and NCTF blockers, pushing toward NCTF, by accident or on purpose; "admission evaluation … computed" is ambiguous (if STATUS assignment counts, no K candidate could ever be registered in time). (b) The close can be delayed — before it, STATUS values and prereg_v2/R2 outcomes can be seen, and a K-other candidate can still be registered to block NCTF; "only through the charter procedure" helps only if the generation procedure is frozen before data and mechanical, but G-LOG-0028 places the charter after S5b and V-6 restricts only added conditions; so §11.3 (e)'s "the blocking cannot be chosen after results" overclaims, and its trigger omits admission evaluation and the unseal. Required action: anchor the close to a fixed procedural event (e.g. completion of the charter recovery pass, N1); forbid any §8.1 computation before it and define "computed"; either require the candidate-generation procedure to be fixed before S5 data and mechanical (a V-6 extension) or declare the residual post-results window; align §11.3 (e).
- **NF-2 — MINOR, authorization-relevant.** §3 l.69; V-12 l.374; header l.12. G-LOG-0140's scope-limits row lists "no corpus content, S5 data, outputs, ledgers, slices, witness archives", where "S5 data" is a separate item; v1.6 defines S5 data as those other items and excludes batch inputs, stating as fact that batch inputs "carry no label or outcome", which cannot be checked within the boundary. The definition is narrower than, possibly contrary to, the governance log's usage; recommending V-12 (a) would retroactively narrow the human's term "before any S5 data". Action: disclose the GL usage in §3 and V-12; mark the clause unverified; present (a) as narrowing the authorizing act's term, or make the recommendation neutral.
- **NF-3 — MINOR.** N6 l.199, J5 l.289, §11.8 l.355: N6 says J1 and J3 rulings are audited "(J5)", but J5 covers J1 only; N6 does not reproduce N1/N2 adequacy facts and §8.3 has no field for them; §11.8's "symmetric" overstates. Action: align J5 with N6; add N1/N2 adequacy to N6 and §8.3.
- **NF-4 — MINOR.** §3 l.75-77; exclusivity l.202: a subset with a witness but no connectedness ruling is neither coherent, undetermined nor shown incoherent (gets no code); exclusivity assumes no conflicting rulings on the same set. Action: "undetermined" = not shown coherent and not shown incoherent; one J1 ruling per set, conflicts escalated; state that an undetermined subset never counts toward R2.
- **NF-5 — MINOR.** N3 l.183: (c′) rulings are not monotone, so a J1-based disposal may need rulings on up to ~2ⁿ subsets; only NCTF bears the cost. Action: declare in §11.3, or allow claim-level connectivity rulings from which subset connectedness is computed.
- **NF-6 — MINOR, editorial.** §5.10 l.161-165: move "Then R1–R4 hold" after the CA-8 and V-7 (a) premises; state PREDICTIVE (ADD §7 minima, Holm) for c₁.

**Files opened:** v1.6 (full); v1.5 (diff only); OP l.149-155, 172-176, 189-192, 270-275; ARCH (grep "canonicaliz", headings); PROD GL l.2206-2218, l.594-598; P3b l.1355-1375. Not opened: ADD, B1, prereg_v2. Hard boundary respected; no S-ids; no recursive search; nothing created or modified; no git writes.

**Unresolved findings carried to the human:** NF-1 (MATERIAL, introduced by the v1.6 repair of N-1); NF-2…NF-6 (MINOR). Per the human's authorization (one repair, one focused re-review) and the commissioning task's stop rule, no further repair is made without a separate authorization. v1.6 is **not** ready for V-1.

---

## Round 9 — v1.7 repair cycle (worker, challenge, worker repair, re-review)

Commissioned by the human's pasted task "S-Series — Repair Verdict Criteria v1.6 to v1.7 and Independently Review" (2026-10-14). The orchestrator verified the start state: v1.6 sha256 `22f58237…9e1c`, W HEAD `c0b431da5`, clean tree, under G-LOG-0140 (drafting and review only). The orchestrator acted as worker (it drafted earlier versions, so the worker is not independent). Two separate fresh-context `kos-theory-reviewer` agents reviewed: (9a) challenged the worker's first patch; (9b) re-reviewed the revised text. Neither had drafted or reviewed earlier versions. **Independence limit:** all are the same model as the drafter, and the drafter wrote their prompts. **Transcription:** 9a and 9b below are condensed "in substance"; every finding, severity, line reference and verdict is kept, and narrative is shortened. The full reports exist only in the session transcript.

### 9-W1. Worker patch (draft1, `04c16b81…63ea`, 138 diff lines from v1.6)
- NF-1: fixed closing event E_close (recorded completion of the recovery pass, stopping rule fixed before the pass, hashed manifest, GL record); "§8.1 computation" defined; E_close before every §8.1 computation and every unseal; Kind P carried in from a pre-data GL hash; K candidates only as pass output; late candidates `POST-HOC-ASSEMBLED`; new HUMAN decision V-13 ((α) procedure fixed before any S5 data / (β) after S5b per G-LOG-0028, with declared residual window); new §11.11.
- NF-2: "S5 data" left undefined, both readings given, exposure/access/use separated, V-12 neutral. NF-3: J5 and N6 widened. NF-4: three dispositions with codes. NF-5: pairwise J1 link graph and an exact test reduction to connected k_min-subsets. NF-6: §5.10 reordered. Repair map v1.7 §21.

### 9a. Challenge of draft1 (condensed in substance)
**Verdict on `04c16b81…63ea`: NEEDS-REVISION.** NF-1 PARTIAL (core fixed; round 8 asked for a procedure "fixed before S5 data **and mechanical**"); NF-2, NF-3, NF-6 RESOLVED; NF-4 PARTIAL (m-6); NF-5 RESOLVED as to cost (reduction proved valid), with side effect M-A.
- **M-A MATERIAL** (§3 l.68-69): the candidate test had no unruled-pair convention; T = {a,b,c} with a–b linked and b–c conflicted becomes an isolated regularity, so a K-other blocker disappears (NCTF reachable) or a coherent core is lost to ROBUST.
- **M-B MATERIAL** (P-5 item 6 (α), V-13, §11.11, N6): (α)'s independence guarantee needs a mechanical procedure; J1 rulings are made after S5b with results visible; R5/N6 did not re-run the procedure to confirm the manifest.
- **M-C MATERIAL, authorization** (V-13, F12): in-force G-LOG-0125/O1 ("Theory recovery follows S5a/S5b (P3b §9D/§9E) and G-LOG-0028 after S5b; no early corpus reads", GL l.2010) omitted; (α) may depart from an in-force act, not only a non-normative note.
- **M-D MATERIAL** (N2, V-9, §11.10/§11.11, §6.5): under (β) a pre-data V-9 study cannot test the procedure actually used; §11.11's claim that N2 (d) limits the (β) window was false.
- Minor: m-1 early §8.1 computation had no consequence and §11.3 (e) overclaimed; m-2 "§8.1 computation" over-broad (literally included registration and J1 rulings); m-3 "early stop" undefined, N2 (a) misapplied; m-4 unseal before E_close contradictory; m-5 Kind P carry-over optional, stale N2 (d) sentence; m-6 witness vs subset certificate; m-7 "exact" for semantics not evidence, pairwise change of meaning undisclosed; m-8 "access: None" a hidden ruling on the decider's term "accessed"; m-9 "not evaluated" wording, late coherent candidate not linked to N2 (d).
- Attacks 1–13 reported (early completion, delayed computation, late discovery, unavailable evidence, solver/conflict cases, post-result registration, early computation, reduction proof, symmetry, ordering, decision boundaries, governance, regressions); reduction proved for the definitions as written.
- Files opened: draft1 (full), v1.6 (diff), REVIEW (Round 8), OP, B1, ADD, P3b and PROD GL ranges. **Disclosed by the reviewer:** it also printed GL l.580-591 and l.2000-2016 although the brief said "grep only" outside named ranges (governance-log lines only, not boundary material). Hard boundary respected; nothing modified.

### 9-W2. Worker repair (revised v1.7, `b75cd6da…2ae5`, 72 diff lines from draft1)
Unruled pairs count as edges for the candidate test; link graph frozen at E_close; blind J1; mechanical-procedure requirement with manifest re-run under R5/N6; O1 cited in F12, P-5 item 6, V-13 and the adoption text, V-13 recommendation withdrawn (scientific note only); N2 (d) on the exact procedure with the rate fixed pre-data and a disclosed (β) exception for the synthetic test run; early-computation consequence; exhaustive "§8.1 computation"; unseal-before-E_close as terminal `SCORING-UNAVAILABLE`; mandatory Kind P carry-over; extended conflict rule; witness re-check; change-of-meaning disclosure; access question moved into V-12; late-candidate wording. Map appended to v1.7 §21.

### 9b. Re-review of the revised text (condensed in substance)
**Verdict on `b75cd6da…2ae5`: NEEDS-REVISION. The latest repair introduced new MATERIAL defects: yes (NM-2 new; NM-1 old root made mechanical).**
- Status: NF-1 RESOLVED for the original defect; NF-2…NF-6 RESOLVED; M-C, M-D RESOLVED; M-A PARTIAL (→ NM-1); M-B PARTIAL (unblinded rulings count with no consequence and no wording slot; non-deterministic automated steps not covered); m-1 PARTIAL (→ NM-2); m-2, m-4, m-5, m-6, m-8 RESOLVED; m-3 PARTIAL (stale `COVERAGE` row l.264); m-7 PARTIAL (direction one-sided); m-9 PARTIAL (exact wordings l.159/l.233 lack the slots).
- **NM-1 MATERIAL** (§3 l.68-69): the whole claim set must be connected; T = {c₁,c₂,c₃} ∪ {c₄}, with {c₁,c₂,c₃} a qualifying coherent core and c₄ ruled "not linked" to each, is an isolated regularity, so ROBUST fails R1, and if T is the only manifest entry NCTF follows vacuously (ROBUST→NCTF flip); leaving c₄'s pairs unruled instead keeps T a candidate. A J1 ruler's choice to rule decides the verdict; "an unruled pair never benefits either outcome" is false. Action: make each connected component of size ≥ k_min (unruled pairs as edges) a candidate; only components below k_min are isolated regularities.
- **NM-2 MATERIAL, introduced by the latest repair** (P-5 item 2, l.76): recording an early §8.1 computation (as small as one admission boolean) turns every later J1 ruling into unruled; wiping "linked" rulings blocks ROBUST, wiping "not linked" rulings blocks (c′) disposals and, via NM-1, can rescue an excluded T toward ROBUST. A timing lever in both directions, and inconsistent with unblinded rulings standing. Action: invalidate only rulings whose rulers saw the computation (as with unblinded rulings), or give a symmetric non-timing consequence (OPEN `INSTRUMENT` for affected pairs) with a disclosure slot.
- Minor: N-a post-close J5 audit failure has no stated effect; N-b pre-data Kind P J1 rulings unusable under "made during the recovery pass"; N-c non-deterministic automated steps make the re-run never match (permanent OPEN, undisclosed); N-d F12 places an interpretation of O1 in a FACT row, contradicting item 6; N-e V-13 omits D-ETR-0 (same act, authorizes manifest tooling and synthetic tests before S5b) and omits that (β) fixes a stopping rule after results (OP l.191); N-f change-of-meaning direction one-sided (ROBUST also easier); N-g stale `COVERAGE` row; N-h exact wordings lack slots. Nits: l.27 cites l.596 for status (l.561); reduction edge case under checker defect; "symmetric: OPEN" holds only for K-EG; V-12 options do not separate the access sub-question.
- Tests 1–18: early completion/weak rule correct; delayed computation no effect; late candidate sound but slots missing; unavailable evidence consistent; solver and conflict cases correct except NM-1; post-result registration correct; early computation = NM-2; blind J1 feasible only with unexposed rulers; reduction sound, direction one-sided; manifest mismatch coherent but can deadlock; (β) N2 (d) exception sound, OP l.191 tension lies in the stopping rule; O1 quote verbatim (GL l.2010), G-LOG-0028 non-normative (GL l.561); V-12 neutral; late coherent candidate at J4 sound; symmetry broken by NM-1; ordering consistent; governance intact, count of thirteen consistent; mutual exclusivity holds formally, OPEN remains the residual.
- Files opened: target (full), draft1 and v1.6 (diff), REVIEW (Round 8), OP, B1, ADD, P3b and PROD GL named ranges. Hard boundary respected; nothing modified.

### Orchestrator verification
v1.7 sha256 `b75cd6daed184910868dc4626be0a8207c1ce8cb39f57e7992e0f9a5529a2ae5`, label present; draft1 preserved in W as `VERDICT-CRITERIA-PROPOSAL-v1.7-draft1.md` (`04c16b81…63ea`); diff draft1→v1.7 72 lines, v1.6→v1.7 168 lines. NM-1 and NM-2 checked against the file by the orchestrator: both hold as stated (§3 candidate definition l.68; P-5 item 2 l.76).

**Unresolved, carried to the human:** NM-1, NM-2 (MATERIAL); M-A, M-B, m-1, m-3, m-7, m-9 PARTIAL; N-a…N-h MINOR. Per the commissioning task ("If a material defect cannot be resolved within this authorization, stop … Do not make further speculative repairs"), no further repair was made. **v1.7 is not ready for V-1.**

---

## Round 10 — design reassessment after repeated material failures (2026-10-15; no new proposal version)

Commissioned by the human's pasted task "S-Series — Reassess Verdict-Criteria Design After Repeated Material Review Failures". Subject: v1.7 `b75cd6da…2ae5` (W `a71d3e8da`, clean tree verified). Full record: `VERDICT-CRITERIA-DESIGN-ASSESSMENT-2026-10-15.md` (memo, condensed "in substance"; full reports only in the session transcript). Roles: a fresh drafter subagent; a fresh `kos-theory-reviewer` that built its fixture suite (F1–F20, goal properties P1–P12) **before** seeing the drafter's design; the orchestrator (drafter of v0–v1.7). **Independence limit:** same model throughout; the orchestrator wrote all prompts.

- **Phase 1 (reviewer, v1.7 against the suite):** NM-1 and NM-2 confirmed; NM-1 wider than recorded (also OPEN→NCTF, F4; two cores → NCTF, F3). New defects of v1.7: D-A (no budget/attempt rule; OPEN forceable; MATERIAL, safe direction), D-B (abstention silently terminal, l.69 vs l.264), D-C, D-D, D-E (no code for pending reproduction), D-F. Confirmed N-a, N-b, N-c, N-g. Exclusivity holds.
- **Drafter:** root causes (gate redundant with (c)/(c′); evidence-altering consequence attached to a procedural event); fragility properties F-a…F-g; Approach B (delete the gate and the invalidation; verdict as a pure function; L-mech/L-J1 as human H-B1; final snapshot; replay; fixed budget).
- **Phase 2 (reviewer, B against the unchanged suite): yes-with-conditions.** NM-1, NM-2, D-A, D-C cured in both modes; no false ROBUST/NCTF. New: B-1 MATERIAL (final snapshot waits on S5c; regresses the round-3 B-1 fix), B-2 MATERIAL (selectable recorded invocation), B-3 MATERIAL under L-mech (unblinded, unaudited formalization/vocabulary), B-4…B-8 MINOR.
- **Phase 3 (reviewer, orchestrator's conditions C-1…C-8): yes-with-changes.** C-1 MATERIAL (monotonicity false for Holm-coupled and competitor inputs), C-2 MATERIAL (no binding invocation; blind formalization vs frozen persisted formal objects), C-4 MATERIAL (auditor/ruler shopping); C-3, C-5, C-6, C-7 work (minor notes); C-8 discloses only.
- **Orchestrator:** additive procedural rules drew a MATERIAL finding in a fourth consecutive round; the deletions survived two passes. **No v1.8 drafted.** Recommendation (not a decision): "B-core" — deletion-only repair plus C-6/C-7, remaining procedural items declared open, then a full fresh review; B-core as a package is unreviewed. **Human question Q-1:** B-core / full B / narrow A / stop. **v1.7 remains NEEDS-REVISION and is not ready for V-1.**

---

## Round 11 — B-core v1.8: full adversarial review, corrections, re-review (2026-10-16)

**Commission and authorization.** The human's pasted task "S-Series — Implement B-Core Verdict-Criteria v1.8 and Conduct a Full Adversarial Review" was sent after the 2026-10-15 design assessment. The orchestrator took sending it as the Principal's choice of **Q-1 option 1 (B-core) only**. That interpretation is recorded here, and the task created no governance act. Scope: G-LOG-0140 (drafting and review only).

**Baseline (verified):**
- W HEAD `ca8997dfb`, clean tree.
- v1.7 `b75cd6da…2ae5`, preserved unchanged.
- Assessment `e5845557…789f`.
- Last governance-log change `11dc5cf8c` (G-LOG-0140).

**Roles:**
- **Drafter:** the orchestrator, by a scripted, assert-checked edit of a copy of v1.7. The scripts are in the session scratchpad.
- **Reviewer:** one fresh-context `kos-theory-reviewer`, which did not draft v1.8. Its Phase A tests were built from v1.8 l.1–536 before it read the assessment or this record.
- **Independence limit:** the same model throughout; the orchestrator wrote the reviewer's prompts. The reviewer also disclosed that its Phase A `diff` showed it §22 early.
- **Transcription:** the reports below are condensed "in substance". Every finding, severity, line reference and verdict is kept, and the full texts are in the session transcript.

| Step | Artifact | sha256 | Result |
|---|---|---|---|
| 11-W1 draft | v1.8 draft1 | `6c2f1c37…8d09` | E1 gate removed; E2 invalidation removed; C-6 codes (`UNCHECKED`, `REPRODUCTION-PENDING`; early stop → `STAGE`); C-7 reporting; §22 map, "not changed" list, open-items register |
| 11a full review | of draft1 | — | **PASS-WITH-MINOR-FIX** |
| 11-W2 corrections | draft2 | `91f02001…edd5` | A1, A2, A3, A6, A8, register additions, slots |
| 11b re-review | of draft2 | — | **PASS-WITH-MINOR-FIX** (A1 and slot fix partial; nits) |
| 11-W3 corrections | draft3 | `14785fd0…7db` | §11.3 (b), the OPEN slot, nits; plus one extra move (the V-13 (β) sentence applies to every core) |
| 11c check | of draft3 | — | **PASS-WITH-MINOR-FIX**: the extra move follows from P-5 item 6, and the same rule requires (β) in the OPEN wording |
| 11-W4 final | **v1.8** | **`469fddcabf196e5f89ffd51b39ecd01422620857e2ff09d3cb8f05068118a1d7`** | (β) sentence in §7.4; "Add, if any"; scope instruction for every core; duplicate qualifier removed. The orchestrator verified the diff draft3 → final (4 hunks, each as listed). The reviewer stated that none of the round-11c items needed a further round |

### 11a. Full review of draft1 (condensed in substance)

**Scope.** Within the authorization in substance: no new procedural mechanism, and the logical core is unchanged. One misstatement: §22.2 said V-1…V-13 were unchanged, but V-9 had been amended.

**Own findings (Phase A):**
- **A1** MINOR, near-MATERIAL. The vacuous disposal (l.102, N3) contradicts l.101, the `SCORING-UNAVAILABLE` row, §11.3 (b) and case 14. Counterexample: manifest {T₁ = {a}}, a K-EG with terminal `SCORING-UNAVAILABLE`, k_min = 2; N3 gives NCTF and l.101 gives OPEN. N3 governs, so the verdict effect is the same as v1.7's.
- **A2** MINOR. §22.2 versus the V-9 change.
- **A3** MINOR. The vacuous and finding-backed reporting classes overlap.
- **A4** MINOR. The code for a declined J1 ruling (`UNCHECKED` or `INSTRUMENT`) is undefined.
- **A5** MINOR. U-1, steering by an early coherence output; declared.
- **A6** MINOR. Blind J1 applied at the level of the ruler, not the ruling.
- **A7** MINOR. The pure-function element of Q-1 option 1 is neither stated nor declared.
- **A8** NIT. "Deletion-only" overstates.
- **A9** MINOR. A completed but disagreeing reproduction has no code.
- **A10** MINOR. No wording slots for late candidates or unblinded rulings.
- **A11** NIT. Precedence between (a′) and the conflict rule.

**Phase B (the design-assessment fixtures and properties):**
- F1–F20: 15 PASS, F14b PASS by declaration, and F11, F15, F16 and F18 FAIL. All four failures are declared, and all except N-a fail toward OPEN or indeterminacy.
- Properties: P1, P2 (with the U-1 caveat), P6, P7, P9 (except N-a) and P11 hold. P3, P4 and P8 are partial. P5, P10 and P12 fail on declared items.
- Finding status:
  - resolved: NM-1, NM-2, D-C, D-E, NF-1…NF-6, M-C, M-D, m-1…m-8, N-f, N-g;
  - moot: M-A;
  - partly resolved: M-B, D-B, m-9;
  - open and declared: D-A, D-D, D-F, N-a…N-e, C-1, C-4, nits.
- Removing the gate misclassifies no subset. Removing the invalidation adds no lever that alters evidence. Exclusivity holds (l.223). The states are distinguishable except for a failed reproduction (A9) and abstention versus non-attempt (A4).

**Adoption.** Carried items must be final pre-data limitations. **N-a together with C-4 is the only open item that can push toward a false ROBUST or NCTF.** The Principal must decide it before any S5 data: (a) a minimal binding-audit rule, which is a new mechanism needing its own authorization, or (b) explicit acceptance with mandatory disclosure. N-b needs a ruling only under V-2 (i). C-1/B-7 should be accepted or ruled explicitly.

### 11b. Re-review of draft2 (condensed in substance)

- Resolved: A2, A3, A6, A8, A10 (for ROBUST and NCTF), the C6b description, the annotations and C-6 provenance.
- Partial: A1 (the first sentence of §11.3 (b)) and fix 4 (no OPEN slot).
- The qualifier "unless N3 disposes of it on other grounds" is true at every place it was inserted, and the symmetry claim in §11.3 (b) and the claim in (d) remain valid.
- R11-4 is consistent with l.69.
- §22.4 is accurate.
- Fixture and property results are unchanged.
- Nits: §11.3 (f) "by a qualifying finding"; §6.5 asserted coherence for an unevaluated candidate; plural agreement in case 14; §5.7 slot placement; the §11.3 (d) heading versus ground (iii).

### 11c. Check of draft3 (condensed in substance)

- All ten hunks are correct and in scope.
- The extra move is a genuine consequence of P-5 item 6 (l.85, "every outcome under (β) carries in its permitted wording …") and of §11.11.
- **MINOR, newly exposed:** the OPEN wording (§7.4) also needs the (β) sentence.
- Nits: "if any" was dropped in one place; the scope instruction sat only in the K-EG bullet; the qualifier was repeated in §11.3 (b).
- All three were applied in 11-W4.

### Orchestrator verification
- **Final v1.8:** sha256 `469fddca…a1d7`, 623 lines, labelled PROPOSAL — NOT APPROVED FOR EXECUTION.
- **v1.7:** preserved (`b75cd6da…2ae5`).
- **Diff v1.7 → v1.8:** 143 changed lines (`diff | grep -c '^[<>]'`).
- **Traceability:** v1.8 §22.1 (change map E1…R11b), §22.2 (not changed), §22.3 (register, every round-8 to round-11 item with its identifier), §22.4 (adoption).
- **Boundaries:**
  - no corpus, S5 data, batch inputs, ledgers, archives, hold-out or seal-list material was read by the orchestrator or the reviewer;
  - no run, study, unseal or governance act;
  - prereg_v1/v2, their tests and O1 are unchanged; the governance log is unchanged;
  - nothing pushed.

**Final verdict on v1.8: PASS-WITH-MINOR-FIX, with every listed fix applied.** v1.8 is the authorized repair, and NM-1 and NM-2 are cured with no new MATERIAL defect found. **It is not ready for adoption as the pre-registered verdict rule** until the Principal decides N-a/C-4 and names the carried items as final pre-data limitations. V-1 itself (the three-outcome scheme) can be put to the Principal. V-1…V-13 remain open.

---

## Round 12 — decision package on N-a/C-4 (2026-10-16): two reviews, NEEDS-REVISION; drafting stopped

**Commission.** The human asked (2026-10-16): "analyse first how far we are now and write the rest of the todos. Continue to work for next step …". The next step after v1.8 is the Principal's decision on N-a/C-4 (v1.8 §22.4). The orchestrator therefore prepared a **decision package**, which decides nothing and changes no rule, under G-LOG-0140.

**Roles.** The orchestrator drafted. The reviewer was a fresh-context `kos-theory-reviewer` that had not been involved in rounds 1–11. Independence limit: the same model, and the orchestrator wrote the prompts. Transcription: condensed "in substance".

| Step | Artifact | sha256 | Result |
|---|---|---|---|
| 12-W1 | package v1 (`…-v1.md`) | `68f4c7b0…7888` (before its status note) | options (a) binding blind audit / (b) accepted limitation; Lemma A (a downgrade to ? moves an outcome only toward OPEN) |
| 12a | review of v1 | — | **NEEDS-REVISION**. **M1:** "only paths" overclaimed; generation, N-c and C-1 are other paths, and a wrong ruling that shapes generation survives any post-close audit (counterexample: {a,b} split into T₁ = {a}, T₂ = {b}, both disposed vacuously). **M2:** "missing at the first §8.1 computation ⇒ ?" keyed a leaf rewrite to the clock — the NM-2 defect class, contradicting l.76. **M3:** an auditor assignment recorded at E_close cannot prove it preceded the ruling. **M4:** "exactly a1–a5 and nothing else" would give an inconsistent v1.9 (l.69, l.94, l.171, l.221, l.270, l.313; D-F would silently become terminal). Minor m1–m7: the Lemma A proof omitted N5/N4 and the outcome order; the "equivalent form" was inexact; the narrow §22.4 (a) was relabelled; the asymmetry was one-sided; the OP l.191 point overstated; FACT/inference labels; N2 (d) interaction. **Lemma A: holds under the stated conditions** (fixed manifest; sound checkers; outcome order; leaves rewritten only by evidence events) |
| 12-W2 | package v2 | `941cb40e…c007` | M1–M4 and m1–m7 addressed. **Beyond the review:** the orchestrator redefined a leaf as determinate only when ruling and audit agree, offered a5 forms (block / audit freeze), and recommended the audit freeze for locality |
| 12b | re-review of v2 | — | **NEEDS-REVISION**. M1, M2, M3, m1, m3–m7 and nits resolved; M4 and m2 partial. **N1 (MATERIAL, introduced by the v2 revision):** v2 dropped v1's duty that audits precede the first §8.1 computation, and the audit freeze has no ordering. An auditor can record after seeing the computation. Counterexample: k_min = 2; {a,b} wrongly ruled X and its audit pending; a computation shows NCTF hinges on that leaf; the informed auditor records X and a false NCTF results. Lemma A covers downgrades, not refinements made after results. **Minor:** a4 fuses the pair-level (l.69) and set-level (l.94) conflict rules, which give different results (core {a,b,c}: ab and bc agreed, ac disputed); no code for an unaudited pair (A4 at scale); no fallback for the audit-close stopping rule (one stalling auditor turns the "local" lever global); audit timing versus E_close and "no ruling made after E_close is used" (l.69) is unstated, as is the timing for Kind P rulings; edits for l.69 "one J1 ruling per pair", l.76, the Blind J1 withholding list, P-5 item 1 and the §22.3 rows are missing. **Lemma A: holds under C1–C4 and under the agreement semantics** |

**Orchestrator decision: stop.**
- This is the fourth consecutive round in which the orchestrator's own additions introduced a new material defect (v1.6 NF-1, v1.7 NM-2, round-10 conditions C-1/C-2/C-4, package v1 M2, package v2 N1).
- The reviewer's fix for N1 requires a design choice: (i) audits before E_close inside the pass, or (ii) an added ordering duty for the audit freeze. That choice belongs to the Principal.
- No v3 was drafted. v1.8 is unchanged and not adoptable until N-a/C-4 is decided.

**Simplification observed (DERIVED, not reviewed as a package):** under fix (i), option (a) reduces to a single change of J1:
- "**each pair receives two independent blind rulings during the pass, by rulers fixed before the ruling; the pair is linked or not linked only if both agree, otherwise unruled (pair-level, l.69)**";
- every existing v1.8 freeze and ordering rule (l.69, l.75–76) then applies unchanged, with no new event;
- what remains to settle: the C1 condition (whether the generation procedure reads raw or agreed rulings), the l.69/l.94 conflict reading, and the Kind P pre-data timing.

**Verification.** v1 and v2 are kept with status notes; v1.8 is unchanged (`469fddca…a1d7`). No corpus, data, ledger, archive, hold-out or seal-list material was read; no study; no governance act; nothing pushed.

---

## Round 13 — first N-a/C-4 sub-decision: audit placement (2026-10-17), NEEDS-REVISION

**Commission.** The human's pasted task "S-Series — N-a/C-4 First Sub-Decision: Decision-Ready Analysis". Documentation and analysis only, under G-LOG-0140. The question: where must a linkage audit sit relative to E_close and verdict computation? Option A is two pre-assigned blind rulings inside the recovery pass; Option B is an audit after E_close with an explicit ordering rule.

**Baseline (verified).**
- W: branch `s-series/s5-r7-v29-repair`, HEAD `e6cdfdae4`, clean; v1.8 `469fddca…a1d7`.
- Discrepancy disclosed: PROD is checked out on `election-flow-updated` (another session's switch), and the S-Series state commits `f98a4d8fc` and `83a059f98` sit on that branch, not on `knowelegeos-modelling`. This task made no PROD change. The accidental inclusion of the "Membership — Session 1" section in `83a059f98` stays a disclosed historical fact.

**Roles.**
- Worker: a fresh general-purpose subagent, which had written no earlier version.
- Reviewer: a different fresh `kos-theory-reviewer`, which had reviewed no earlier version.
- Orchestrator: verification only.
- Independence limit: same model family, and the orchestrator wrote the prompts.
- Condensed "in substance".

| Step | Artifact | sha256 (content as reviewed) | Result |
|---|---|---|---|
| 13-W1 | draft r1 (`…AUDIT-PLACEMENT-2026-10-17-r1.md`) | `5ad31b3c…043a` | formal model (procedural ≺ duties, violation states), traces T1–T8, recommendation A conditional on C1 |
| 13a | review of r1 | — | **NEEDS-REVISION.** **M1:** the generation comparison was unequal; if generation does not read J1, B has no generation exposure either. **M2:** "early computation leaks only a partial view under A" is false. **M3:** "merge on ?" does not make C1 true, and per-T rulings (l.69 "through T's formal object") are circular. **M4:** the sheet pre-empts Q-a and touches V-13/O1. **M5:** under B, candidate composition reveals the ruler's value (anchoring). **M6:** J3 is scoped asymmetrically. Plus 14 minors and nits (swapped T6 columns, over-strong FACT labels, glossary errors, Cohen's κ the wrong statistic) |
| 13-W2 | draft r2 (`…AUDIT-PLACEMENT-2026-10-17.md`) | `353b994d…a937d` | all of M1–M6, minors and nits addressed. The generation premise is made prior: G0 (generation does not read J1) vs G1. The sheet is valid only if Q-a = binding. J3 is declared out of scope. T9 added. No recommendation under G1 |
| 13b | re-review of r2 | — | **NEEDS-REVISION.** Everything from 13a is resolved except M4 (V-13/O1), which is partial. New: **R2-1 MATERIAL:** "both placements protect frozen graphs equally under G0" is false; A is equal or strictly safer (Kind P pairs are ruled before any outcome exists; an early unseal carries terminal `SCORING-UNAVAILABLE` under A and has no consequence under B). **R2-2 MATERIAL (smallest blocker):** the G0/G1 field is itself a pre-data decision on part of the generation procedure. That is an (α)-type partial act under V-13 (β) and plausibly departs from O1, and "not yet fixed" carries N-a/C-4 past the data, leaving v1.8 non-adoptable. The reviewer's suggested fix: a pre-registered conditional option ("if the charter fixes G0: A [or B]; if G1: …") plus a timing statement. Minor: J3 out of scope means N-a/C-4 is only partly settled; the Q-a wording is inconsistent between §1 and §9; the T9 conclusion is overstated; the conflict-reading row is an independent v1.8 repair choice. All traces T1–T9 were re-derived as correct in mechanism |

**Orchestrator decision: stop**, per the commission ("If the package is not decision-ready, report NEEDS-REVISION and the smallest remaining blocker. Do not continue inventing mechanisms to force a pass"; "Avoid repetitive review rounds"). Both drafts are filed in W with status notes. Their content below each note is unchanged from the reviewed version.

**Substantive results (reviewer-confirmed):**
- Under G0, placement A is equal or strictly safer than B, and needs no new event.
- Under G1, neither option is shown to protect generation; A's "merge on ?" route lacks an argument because of the per-T circularity.
- The G0/G1 premise is the real prior question, and it collides with V-13 (β)/O1 timing.
- Two choices are independent of placement: the conflict reading (pair-level l.69 / set-level l.94 / code-only) and J3 placement.

**Boundaries.** No corpus, S5 data, batch inputs, ledgers, archives, hold-out or seal-list material was read. No run, study, governance act or PROD change. v1.8, v1, v2, prereg and the governance log are unchanged. Nothing pushed.
