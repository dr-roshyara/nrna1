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
| — | `VERDICT-CRITERIA-PROPOSAL-v1.5.md` `8f0a9d2f7d21046593ad28392b613fc1b421286ea2c034d107ce7b8074d6797c` | the three minor fixes applied; orchestrator diff check (below); **not separately re-reviewed** |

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
