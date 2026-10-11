# Re-check: package v3.2 and P3 v1.3 against DECISION-READINESS-REVIEW F1–F11 (read-only; decides nothing)

**Integrity.** v3.2 `cab66370…285d8fb` and v1.3 `d48865de…8bd6eb6` match the request; baselines v3.1 `f85b5f6c…` and v1.2 `411d4b55…` match; the P3 JSON is unchanged (`bf414cc6…458a73`). The orchestrator's sha fill-ins are correct: l.3 (prefix and suffix) and l.49 (full sha). v3.2 also cites the v3 re-check (`f9f3d352…a59a0d`) and my review (`0a36783e…64ec00`) correctly. Only this file written.

## Verdicts
| Item | Verdict |
|---|---|
| P3 v1.3 | **PASS** |
| Package v3.2 | **PASS_WITH_LIMITATIONS** (four INFO items below, none blocking) |
| **Overall** | **v3.2 is fit to put to the human as a decision form.** No number changed, no answer is presupposed, and §7 is consistent with §§1–6 |

## Package findings (v3.2 line numbers)
| F | Status | Evidence |
|---|---|---|
| F1 | RESOLVED | l.161 now agrees with l.48 and l.170 |
| F2 | RESOLVED | l.91: 1a+1b → (b-add) only; 1a∨1b → (b-combine) only. l.81 adds the 1a∨1b row. Consistent with l.176–177 |
| F3 | RESOLVED | l.115 and l.183: Holm level derived from X-1 and the family; m_min recomputed |
| F4 | RESOLVED | l.119 and l.188: H5′ (if b-add); P2-1..P2-6 apply only to confirmatory hypotheses |
| F5 | RESOLVED | P3-7/P3-8 (l.151, 159, 196–197) with the V→D mapping; P2-2 "combined" (l.183); P1-5 conditioned, pairs defined per statistic (l.95, 180); X-5 (l.169, 197) |
| F6 | RESOLVED | All six marks: l.174, 180, 189, 191, 193, 194 |
| F7 | RESOLVED | l.170 and l.175 state the joint-freeze wait, with the same six prerequisites |
| F8 | RESOLVED | l.115: licences for adopt, modified and no. l.184: blanks for π, k and ρ |
| F9 | RESOLVED | Terminology note at l.34; references prefixed (e.g. l.76, 91, 104, 114, 117, 125, 144, 149) |

**Diff v3.1 → v3.2.** Every hunk is one of F1–F9 or is listed in the "other" row (l.32), except INFO-1. No figure changed or was removed. New text only restates existing values ("66 exists only at α/5"; "v = 0, support ≥ 3", as at l.57). §5 changed only in reference prefixes, so its figures stand.

## P3 v1.3 (diff against v1.2)
- **F10 RESOLVED.** The §6 lead-in (l.145) now says the conditions "threaten" separation. (v) (l.152) now reads "only R at f ≈ .5 with ρ_A ≤ .1 reaches .8; ρ_S < .05 and m > .3 were not simulated". This matches the JSON: R .96/.90/.78 at ρ_S = .05, m = .3, and C stays below .8, so D2 and D3 do not reach .8 either.
- **F11 RESOLVED.** (a) The l.34 history row restores the v1.1 wording verbatim (compared with v1.1 l.14) and marks it superseded. (b) l.122 now labels the ≈ .23 row as the ctrl_shift mix (PI_REV itself .18). (c) l.162 adds the approximation caveat to C's .00–.06.
- **Nothing else changed:** only the title, header, change log and the five lines above.
- **Numbers.** The only new figure, "SE up to ≈ .03", is correct (√(.06·.94/50) = .034). All other numbers equal v1.2's, which my review recomputed from the JSON. So v1.3's figures equal v1.2's.
- **Wording, not a finding:** "(i)–(iv) would invalidate the named design" is loose for (iv), which threatens both R and C, but it is not wrong.

## §7 form integrity on v3.2 (l.172–197)
- **Duplicates or conflicts:** none. Each ID appears once and maps to its body item.
- **Compatibility lines, all coherent:** P1-1 × P1-2 (l.91 = l.176–177); P3-2 × P3-6 (l.191); P2-7 × P1 and × P2 (l.177, 188); α/Holm (l.183, X-1, X-2); P3-UNT (X-2, X-4).
- **Conditionals:** every item that needs an "if" now has one.
- **Presupposed answers:** none. X-6 now states the cost of both options.

## INFO (no repair needed before use; a one-line edit if another version is made)
1. **Unlogged change.** The 1b note change "matches (b)" → "matches (b-sub)" (l.80) is not in the change log (neither the F-rows nor l.32), although the coordinator said it was. The change is correct and consistent with l.91.
2. **Stale after this re-check.** l.49 says "re-check pending" and X-6 (l.170) calls v1.3 "unreviewed". The X-6 tick (l.175) concerns checks of v1.2, but the current text is v1.3; this re-check now covers the v1.2 → v1.3 delta. Whether it counts as the "dedicated re-review" is the human's or governance's call; this check creates no acceptance.
3. **Stale version reference.** l.51 says "unchanged v1→v1.2"; it should say v1→v1.3. The fact itself holds.
4. **Ambiguous Holm level.** In P2-2 (l.183), the Holm level "derived from … the family" is ambiguous under R1/R2/R2b, where the family is random; the worst case (α / maximum family size) is the natural reading. This is a design detail for the human when choosing P2-1 and P2-2, not a text defect.

## Only the human may decide (scientific design)
- Every §7 item.
- Whether the package-v2 review, the readiness review and this re-check together count as the dedicated P3 re-review (X-6).
- Whether to commission pre-freeze design studies, which sets how long a joint freeze waits.
