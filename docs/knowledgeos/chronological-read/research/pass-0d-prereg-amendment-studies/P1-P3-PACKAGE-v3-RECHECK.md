# Re-check: P1-P3-PREREG-DECISION-PACKAGE-v3 against the v2 review, findings 1–9 (read-only)

**VERDICT: PASS_WITH_LIMITATIONS.** All nine findings are resolved, and every new number matches its source. One new error remains: X-6 still says the v1.2 repairs are "not yet independently re-checked", which contradicts §1. There are also two small wording gaps. None of the three selects a rule or changes a figure.

**Integrity.** The v3 sha `2fac7960…0bf553` matches the request. v1 (`1442bea8…c1bcf9`) and v2 (`6258184f…3ac37`) are unchanged. I diffed v2 against v3 and read only that diff; I wrote nothing else.

## Per finding (v3 line numbers)
| # | Status | Evidence |
|---|---|---|
| 1 | RESOLVED | l.149: "must" is gone; separate freezing is described as possible, with its cost; a joint freeze needs one version, review and act. l.154: the form option is reworded to match |
| 2 | RESOLVED (see N2) | l.67: (b-add) carries two wordings. l.70 and l.155–156: the compatibility line |
| 3 | RESOLVED | l.28: MAJOR F1, F2; MODERATE F3–F5. This matches the v1 review at :49–53 |
| 4 | RESOLVED | l.125 and l.169: P3-2's α is free only under P3-6 (ii). l.145 (X-2) and l.147 (X-4) add P3-UNT; under R3 it enters with p = 1 |
| 5 | RESOLVED | D4 audit route (l.124; `SENSITIVITY-v1.md:99` verified). Combined P2 rules (l.93, l.161). P2-7 exploratory placement (l.98, l.167). NR-P scope (l.94, l.163). Each is marked "not studied" |
| 6 | RESOLVED | P1-5 (l.74; `prereg_v1.py:136-142` `bh`, never called in `run()`, verified). P2-6 (l.97; ledger :15 is H2, verified). P3-8 (l.138). (a) and (b-add) bounds (l.66–67) |
| 7 | RESOLVED | l.30 "current text … a check, not an acceptance act". l.148 and l.176 "as currently scoped" |
| 8 | RESOLVED | l.47 and l.53 note the conflict with v1.1 l.108 and ledger :66; neither text is changed |
| 9 | RESOLVED | l.77: B = 499, and CEIL 2 % unresolvable at R = 100 (SE ≤ 0.05), matching v1.1 l.34 and l.148 |

## New numbers, checked against H5-DESIGN-v1.1 (power, k = 1, `loev` e₀ = 10, h0.7 / h0.8)
- **CEIL, all ✓:** ε = 0 is 0.88 / 1.00 (l.66); 0.5 % is 0.82 / 0.75 (l.67); 1 % is 0.56 / 0.23 (l.68); 2 % is 0.04 / 0.00 (l.69).
- **Other bounds, all ✓:** BASE and RARE "≈ 1" (0.97–1.00). (a) at ε ≥ 0.5 %, k = 1: ≤ 0.04 (max is CEIL 0.5 %). (a) at k = 4: ≤ 0.42 (v1.1 l.74, l.108).

## Compatibility line (l.70)
- **Logically complete:** each wording maps to its statistics, and 1c defers P1-2 to P1-6.
- **Correct:** (b-combine) is not strictly 1b. An exact pair need not meet n_a ≥ s₀ or E ≥ e₀, so (b-combine) can reject on exact pairs alone.
- **Ambiguity (N2):** the form's "[tick both 1a and 1b]" applies to (b-add) and (b-combine) alike. But (b-combine) has a single either/or wording, so ticking both does not say which wording is meant.

## Unrequested change (§7 header, l.151: "tick one option each unless the line says otherwise")
- **Neutral and needed.** Findings 2 and 5 require multi-tick lines: P1-1, P2-7, and the already per-condition P3-7. It selects nothing.
- **Change log incomplete (N3).** The log does not list this change, so "applies exactly the repairs" (l.3) is slightly overstated.

## New findings
- **N1 MINOR (inconsistency).** X-6 (l.149) still reads "its v1.2 repairs (N1–N6) are not yet independently re-checked". That contradicts l.30, which records that the package-v2 review checked them (all correct). §7 X-6 still offers "require re-check of P3 v1.2 first". *Repair:* "checked by the package-v2 review (not a dedicated re-review of v1.2); the human may still require one".
- **N2 MINOR (form ambiguity).** In §7 P1-1, add a separate tick "1a∨1b (either/or, for b-combine)", or state that ticking both 1a and 1b means two wordings only under (b-add).
- **N3 INFO.** Add the §7 header change to the change log, or soften "exactly" at l.3.
- **INFO (coupling, not studied).** P2-7 can move H5 to the exploratory family. If it does, P1-2 to P1-6 no longer bear on a confirmatory claim, and l.70 does not say so.

**No rule is selected, no authority is claimed, and no number is softened.** The governance statements (new version, re-freeze, review and human act before S5) are unchanged and correct.
