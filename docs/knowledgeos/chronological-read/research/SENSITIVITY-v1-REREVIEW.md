<!-- byte copy of the sensitivity re-review, message at 2026-10-07T22:13:42.004Z; fresh-context, started by the author's session -->

**Verdict: PASS_WITH_LIMITATIONS**

The revision handles F1–F9 well. Every number in the revised report matches `SENSITIVITY-v1.json` and the first reviewer's V3 numbers, and the analytic H5 values I recomputed are correct. It falls short of a clean PASS for three reasons: two sentences about H5 overstate the result, the frozen-instrument provenance line claims more than the evidence shows, and I could not do the required hash check.

**Limitations of this re-review**
- **No sha256 check.** Bash was denied because the session runs in don't-ask mode, so `sha256sum` and `python3 -B -I -c` could not run. Nothing I saw contradicts "code and results unchanged", but I have not verified it:
  - The script's contents match the line references in the first review (`sensitivity_v1.py:52-53`, the H5_P and H5_PLANT constants).
  - Every JSON value the first reviewer cited is still present unchanged.
  - The `SENSITIVITY-v1.md` hash in `PRE-STATE.txt` is the old report's, so the revised report is expected to differ.
- I did all arithmetic by hand, with no code.
- **Independence:** I was started by the author's session.

**F1–F9 status**

| id | Status | Evidence |
|---|---|---|
| F1 | ADDRESSED | Lines 61–62 now say "non-monotone": power first rises because chance implications vanish, then decays as (1−p_a·ε)^n. Line 82 says "after an initial rise". Two wording problems remain (N1, N2). |
| F2 | ADDRESSED | Line 15 defines both levels. The H1 table is at α/5; the H4 table gives both; the H5 exact case gives both; the approximate table and the size claim are at α = 0.05. Small gap: the heterogeneity "0.04" at line 23 doesn't name its α (N5). |
| F3 | ADDRESSED | Line 58 gives 0.55 next to analytic 0.41 and marks it as Monte-Carlo-inflated. |
| F4 | ADDRESSED | Line 72 calls it an approximation and quotes the B = 999 values (0.21 / 0.39 / 0.95, matching the reviewer's 0.207 / 0.388 / 0.952). Line 73 adds the PARTLY METHOD-CONSTRAINED caveat. |
| F5 | ADDRESSED (minor gap) | Line 23 now says "consistent with the design, not a real test" and lists position-dependent artefacts as untested. Two gaps: it leaves out that the Dirichlet(0.5) is symmetric rather than centred on H1_P, and "loses power" is an inference the reviewer did not measure (N4). |
| F6 | ADDRESSED | Line 51 says size at n = 1975 is degenerate. Line 104 states the direction of the B = 99 bias and says it matters at n = 200, not at n = 1975. |
| F7 | ADDRESSED | Lines 45–47 say n < 50 was not simulated, that tie resolution also binds, and that the tie-dominated regime is outside the grid. Finding 1 repeats this. |
| F8 | ADDRESSED | Lines 94–97 add the family of 6 with a Holm worst case of α/6, note that substituting changes what H5 means, give the floor condition ε₀ ≥ 1 − p_floor (= 0.05, correct), and require validation of ε₀ and s₀. |
| F9 | ADDRESSED | Line 98 says `run()` already emits UNTESTABLE and applies Holm over tested hypotheses only (`prereg_v1.py:181`); the missing piece is a pre-registered verdict rule. P3 points to the ledger fields. |

**Number check (revised report against JSON and V3)**

All of these match:
- **H1:** size 0.02 / 0.04 / 0.02; heterogeneity 0.04 ×3; power at α/5 0.34 / 0.99 / 1.0.
- **H4:** size range 0.01–0.07; n = 50 power 0.99 / 0.97 / 0.75 (α = 0.05) and 0.83 / 0.89 / 0.48 (α/5); 1.0 at n ≥ 200.
- **H5:**
  - Size ≤ 0.025.
  - Exact k = 1: 0.175 / 0.575 / 1.0 and 0.025 / 0.225 / 1.0.
  - Approximate table: all nine cells.
  - Null mean T 0.53.
- **H2:** 0.432, 0.947, 0.107.
- **Other:** SE max 0.079; rule of three 0.03 / 0.075; reviewer's 0/60.

**Analytic recomputation**

H5_P gives p_a = 0.35, 0.25, 0.20, 0.15 for the planted pairs (5,2), (7,3), (8,4), (9,1).

| Cell | Recomputed | Report |
|---|---|---|
| k = 1, ε = 0.5 %, n = 1975 | (1−0.00175)^1975 = e^−3.459 = 0.0315 | 0.031 ✓ |
| k = 1, ε = 0.5 %, n = 500 | e^−0.876 = 0.4165 | V3 0.417 ✓ |
| k = 4, ε = 0.5 %, n = 1975 | survivals 0.0315 / 0.0846 / 0.1386 / 0.2272; P(any) = 1 − 0.590 = 0.410; E[T] = 0.48 (reviewer simulation 0.47) | 0.41 ✓ |
| k = 4, ε = 2 %, n = 1975 | ≈ 9e-7 + 5e-5 + 3.7e-4 + 2.65e-3 = 0.0031 | 0.003 ✓ |

In the k = 4 case the plants are independent: the a's and b's are distinct dimensions and there is no chaining. The explanation is correct. Power equals P(T > 0) whenever the null T* is always 0, and that holds at n = 1975 (mean T for k = 0 is 0.0).

**P1–P3 as human decisions:** yes. The section heading (line 88) reads "proposals only; changing the pre-registration is a human decision, and only valid before S5 data are seen". P1 gives both options and states the multiplicity and floor-dimension issues (line 95–96).

**New findings**

| id | Severity | Evidence | Fix |
|---|---|---|---|
| N1 | MINOR | Finding 2 (line 82) says near-implications at 0.5–2 % are "almost undetectable at n = 1975". The report's own table gives 0.41 analytic (0.55 simulated) for k = 4, ε = 0.5 %. That is low and decaying, but not "almost undetectable". | Write: "power ≈ 0.03 (k = 1) to 0.41 (k = 4) at ε = 0.5 %, ≈ 0 at 2 %, and → 0 as n grows". |
| N2 | MINOR | Line 61, "so power first rises", is not true for every row: k = 4, ε = 2 % goes 0.20 → 0.20 → 0.0. | Write "rises or stays flat, then decays". |
| N3 | MINOR | Line 107 says the sha was unchanged "before and after the study". `PRE-STATE.txt` already lists the study outputs as untracked files, so it was captured after the study ran. Both PRE-STATE and POST-STATE bracket the review only. Also, "git diff … is empty" was not run; it is inferred from the porcelain status, which shows no modification of `prereg_v1.py`. That inference is sound, but it should be labelled as one. | Write "unchanged across the review (PRE/POST-STATE); git status shows no modification of prereg_v1.py at either point". |
| N4 | INFO | F5 residue: the symmetric Dirichlet(0.5), not centred on H1_P, is not mentioned. "Loses power" (line 24) is inferred from conservative size, not measured. | Add one clause; write "likely loses power". |
| N5 | INFO | The heterogeneity "0.04 at each n" (line 23) has no α label. It is at 0.05; at α/5 the values are 0.01 / 0.0 / 0.01. | Add "at α = 0.05". |

Nothing found rises to REPAIR_REQUIRED. N1–N3 are wording fixes. The verdict depends on someone confirming the sha256 of `sensitivity_v1.py` and `SENSITIVITY-v1.json` against `PRE-STATE.txt`.

REVIEWER STOP — SENSITIVITY RE-REVIEW COMPLETE
