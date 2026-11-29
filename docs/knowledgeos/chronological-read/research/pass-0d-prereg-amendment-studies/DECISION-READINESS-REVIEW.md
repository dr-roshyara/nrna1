# Decision-readiness review: P1-P3 package v3.1 and P3 v1.2 (independent, read-only, decides nothing)

**Integrity.** W at `d902badd9`; `sha256sum -c MANIFEST.sha256` in D: all 43 lines OK. v3 `2fac7960…0bf553` (matches re-check), v3.1 `f85b5f6c…bfdfab7b`, P3 v1.2 `411d4b55…1863c`, P3 JSON `bf414cc6…458a73`. Ledger, SENSITIVITY, corpus, S4/S5, reviews/** and F-series not read, so ledger/SENSITIVITY line citations are unverified here. Only this file written.

## Verdicts
| Task | Verdict |
|---|---|
| 1. v3 → v3.1 diff | PASS_WITH_LIMITATIONS |
| 2. §7 form integrity and consistency with §§1–6 | REPAIR_REQUIRED (text only) |
| 3. P3 v1.2 re-review | PASS_WITH_LIMITATIONS |
| 4. Faithfulness spot checks | PASS (12/12) |
| **Overall: is v3.1 fit to put to the human?** | **REPAIR_REQUIRED, text only.** No number is wrong; no study or rerun is needed. Fix F1–F3 before use; F4–F9 are advisable |

## Task 1: diff v3 → v3.1
- **Scope.** Only l.3, 17–18, 151 and 156–158 changed; no number changed, no option selected or removed.
- **Mapping.** l.3 drops "exactly" (N3). l.17–18 add change-log rows (N3). l.151 is X-6 (N1). l.156 changes the X-6 form wording to "dedicated re-review" (follows N1, not itemised in the log). l.157 adds the 1a∨1b option (N2). l.158 adds the 1a∨1b → (b-combine) mapping (N2) and the P2-7 clause (INFO).
- **Correctness.** N1's "found correct" is supported by l.32 and the v2 review (Q6). N2 fixes the ambiguity in §7 only. The INFO clause is correct but incomplete (F4).

1. **F1 MINOR (N1 contradiction left at l.142; the re-check also missed it).** l.142 still reads "v1.2's N1–N6 repairs not yet re-checked by an independent reviewer", against l.32 and l.151. *Repair:* use the l.151 wording or delete the clause.
2. **F2 MODERATE (§3.1 and §7 disagree; N2 applied to §7 only).** l.72 still says "1a + 1b → (b-add) … **or (b-combine)**", but l.157–158 allow 1a+1b only with (b-add) and route (b-combine) to 1a∨1b. The P1-1 table (l.59–63) also has no 1a∨1b row or estimand. *Repair:* make l.72 match l.158, and add a row "1a∨1b: excess exact implications or strong dependence, not which (= (b-combine), l.71)".
3. **INFO (log precision).** l.18 says "verbatim", but the N1 text was reworded and the §7 X-6 wording changed (both neutral); write "substantively". The l.3 header does not list v3 `2fac7960…` as superseded, and the l.5 heading still reads "(v2 → v3)".

## Task 2: §7 form (l.153–178) against §§1–6
- **Identifiers.** P1-1..6, P2-1..7, P3-1..8, X-1, X-5 and X-6 each appear once, and each has a body section. X-2..X-4 are rightly not decision items; X-3's options equal P3-6.
- **Compatibility lines that hold:** P3-2 × P3-6 (l.127 = l.171) and P1-1 × P1-2 within §7.
- **Presuppositions: none material.** P3-1's fixed "non-rejection = unresolved" is logically grounded (l.119). The P1-only recommendation (l.81) is a disclosed asymmetry.

4. **F3 MODERATE (α / Holm level chosen twice).** The free blank "Holm level ___" in P2-2 (l.164) can conflict with X-1 α (l.155) and with the family size set by P1-2, P3-6, P2-7 and P2-1 (X-2, l.147). m_min = 66 exists only at α/5 (l.92) and is "not computed" at α/6 or α/7 (l.147). *Repair:* "Holm level = derived from X-1 and the family (X-2); m_min recomputed at it before freezing".
5. **F4 MINOR (P2-7 couplings incomplete).** Under (b-add), the human can move "H5" but not H5′ (l.169 vs l.69). Moving H2 or H3 also changes P2-1..P2-6, P2-3's NR-P scope and the X-2 family; only the P1 coupling is stated (l.158). *Repair:* add "H5′ (if b-add)" to the ticks, plus one clause: "P2-1..P2-6 apply only to hypotheses kept confirmatory".
6. **F5 MINOR (missing "if" conditions).** *Repair:* add these conditions.
   - P3-7 and P3-8 (l.176–177) need "(if D1–D3)"; they have no role under D0 (l.122).
   - P3-7 does not map V1/V3 to D1/D3 and V4/V5 to D2/D3 (l.111–115).
   - P2-2 "(if R2/R2b)" omits the "combined" option (l.163).
   - P1-5 (l.161) is unconditioned, and "qualifying pairs" is undefined under (a) and (b-combine) (l.76).
   - X-5 (l.178) is moot under D0 without P3-7(b).
7. **F6 MINOR ("not studied" missing on the form where the body says it).** *Repair:* append the marks.
   - P3-6 "gate outside family": FWER unspecified, not simulated (l.148).
   - P3-5 alignment options: V2 not simulated (l.112).
   - P3-3 mechanisms: no evidence on κ.
   - P1-5 per-pair p-value (l.76).
   - P3-1 D4: licence "not determined" (l.126); it implies a design study.
   - X-1 "other": every power figure assumes 0.05 (l.146).
8. **F7 MINOR (neutrality, X-6).** A cost is given only for "separate freezes" (l.151, l.156). A joint freeze waits for the slowest pre-freeze prerequisite: the 1c design (l.63), P1-6 yes (l.77), the P2-4 design (l.97), the P3-7(b) pilot, which "must finish before freezing" (l.136), the P3-7(d) validations (l.138), and D4. *Repair:* add that clause to X-6 and to the form.
9. **F8 MINOR.** P2-3 "adopt" needs pre-registered effects (π, k, and ρ under the extended scope; l.96), but l.165 has no blanks for them. "Adopt modified" and "no" state no licence. *Repair:* add the blanks and one clause each.
10. **F9 INFO (reference collisions in the body; not decision IDs).** "X1/X2" (l.95) vs X-1/X-2. "review F2" means a different review at l.72 and at l.130, and "F-2" at l.58 is a third. "N1/N2" at l.98 come from P2, but N1–N6 elsewhere come from P3. "C" (control design) vs C-1..C-4; "Decision D" vs D0–D4. *Repair:* prefix each reference with its document.

## Task 3: P3 v1.2 against v1.1 and the JSON (recomputed from `cells`; k = Σ round(rate·R), pooled over m)
- **N1 ✓** n = 200, ρ_A = .2: R = 16/11/7/10 of 240 = .067/.046/.029/.042. All six §3b rows, the SE bounds and the α = .01 bounds (.027, .025, C ≤ .013, f = 0 ≤ .021) match.
- **N2 ✓** At ρ_S = .05, m = .3, f = .5: R .96/.90/.78; C .28/.20/.16.
- **N3 ✓** At ρ_S = .1/.2 with m = .3, R reaches .8 by f ≤ .2.
- **N4 ✓** f = 0: 0/150 at ρ_A = 0, 22/150 at ρ_A = .2.
- **N5 ✓** Σq²: PI .281, PI_REV .18, ctrl_shift mix .228, concentrated mix .363; SE .047 and .060.
- **N6 ✓** .080 ± .022 is 1.36 SE above nominal.
- **F1 ✓** Labelled INFERENCE; "only if" removed.
- **Unchanged figures re-verified:** 3a (1.00; .00/.10/.04; .40 at m = .3, α = .01); κ = 1 fits .201/0/0; hetero .60 and .06/.02/.36/1.0; ctrl_shift; ×0.5/×1.5; first_bias; 1×; the n = 200 single cell. No numerical error found.

11. **F10 MINOR (new overclaim).** The §6 lead-in "No feasible design … if any of these holds" (l.138) now conflicts with the repaired (v) (l.145), where R reaches .8 at f ≈ .5 with ρ_A ≤ .1. "ρ_S ≤ .05 with m ≥ .3" also goes beyond the grid (only .05/.3 simulated). *Repair:* "(v) only R at f ≈ .5, ρ_A ≤ .1 reaches .8; ρ_S < .05 or m > .3 not simulated".
12. **F11 INFO.** The "kept for history" F1 row (l.27) was rewritten, so the v1.1 wording is lost from the history. l.115 labels the ≈ .23 mixture "PI_REV", which is itself .18 (l.53). l.155 labels C .00–.06 (R = 50) "conservativeness" as FACT; this is approximate.

## Task 4: spot checks not in the v2 review's list (all match)
| # | Claim | Result |
|---|---|---|
| 1 | z ≈ 12 (l.106) | .072·5925/34.6 |
| 2 | ×1.5 → .00 (l.114) | ✓ |
| 3 | κ = 1 → 1.0 (l.111) | ✓ |
| 4 | R ≥ .8 at f .05–.2, m ≤ .15 (l.123) | ✓ |
| 5 | "> 10×" (l.124) | ρ_S .05, m 0: f .05 vs > .5 |
| 6 | 5.01 labels/batch, 5/10/20/50 % (l.150) | 1975/394 = 5.013 |
| 7 | 6.8 h; 12 cells ≈ 23.7k s (l.142) | wall 6.81 h |
| 8 | R = 50/80, SE ≤ .07 (l.142) | ✓ |
| 9 | H3 upper-tailed, blind to 4-cycles (l.85) | P2 :65-67 |
| 10 | R = 50 at E ≥ 100; 800-value pools (l.101) | P2 :35, :37 |
| 11 | s₀ ≤ .05; D = 10 / pilot 12; three profiles (l.75, l.79) | H5 :91, :146 |
| 12 | e₀ = 10 at grid edge (l.75) | grid {0, 5, 10}, H5 :32 |

INFO: R3 "−0.01 to −0.04" (l.94) is faithful to P2 :141. From the :124-126 table it is −.012/−.015 vs R1 but −.045 vs R2; the imprecision is inherited from the study.

## Only the human may decide these (scientific design, not text defects)
- The values of α and h₀/e₀/s₀.
- The H5 wording and statistic.
- The P2 verdict rule, placement and vocabulary.
- The P3 rule, f, and how V1–V5 are handled.
- Whether to commission pre-freeze design studies (1c, P1-6, P2-4, P3-7(b)/(d), D4), and so whether a joint freeze waits.
- Whether this review counts as the "dedicated re-review of P3 v1.2" (X-6). That is a governance question; this review creates no acceptance.
