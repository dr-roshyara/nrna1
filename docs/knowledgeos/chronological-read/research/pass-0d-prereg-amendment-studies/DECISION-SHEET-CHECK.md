# Check: P1-P3-DECISION-SHEET.md against package v3.2 (read-only; v3.2 wins on conflict)

**Integrity.** Sheet sha256 `15f15d16a1146534d43782224c2befe61d874bde73637bbea0dd18b022127c29`. Package `cab66370…285d8fb` ✓. W commit `899c107d1` exists ("decision package v3.2 and P3 v1.3 …").

**VERDICT: REPAIR_REQUIRED (text only; about 8 one-line edits).**
- **Faithful:** all 24 §7 items are present; the options, FACTs and review status trace to v3.2; the INFO list matches my re-check (S6 aside).
- **Defects:** four options dropped, two conditions misstated, one consequence overstated, one open point settled.
- **Inherited from v3.2:** the P1 recommendation repeats a pair that v3.2's own compatibility line excludes.

## Defects (sheet line → v3.2 line)
1. **S1 MODERATE (incoherent recommendation; also a v3.2 defect my re-check missed).** Sheet l.22 repeats the orchestrator's "1b with (b-combine)", labelled INFERENCE ✓. But v3.2 l.91 allows 1b → (b-sub) only; (b-combine) needs 1a∨1b. v3.2 l.100 does not flag this. The sheet also drops h₀ 0.8, e₀ 10, the effect-size and artefact checks, and the C-2 correction. *Repair (sheet and v3.2 l.100):* add "incoherent as stated under l.91: (b-combine) pairs with 1a∨1b", and reproduce the full recommendation with the C-2 note.
2. **S2 MODERATE (overstated).** Sheet l.22: "Under (a), an S5 null on H5 is uninformative". v3.2 l.87 licenses only "no evidence of an excess … (low power …)", and (a) has power 1.00 at ε = 0 in BASE/CEIL (H5 v1.1 :108). *Repair:* "uninformative about near-implications; never reads 'no excess'".
3. **S3 MODERATE (conditions misstated).** Sheet l.30–34 put P1-5 and P1-6 under "If any (b)". v3.2 makes P1-5 conditional only on "not 1c", with qualifying pairs defined under (a) too (l.95, 180); P1-6 is unconditional (l.96, 181). *Repair:* list them under "any H5 option except 1c".
4. **S4 MINOR (options dropped).** *Repair:* restore each.
   - X-6 "other" (sheet l.26; v3.2 l.175).
   - P1-3 "other ___" (sheet l.31; v3.2 l.178).
   - X-5 "defer": sheet l.49 makes it yes/no; v3.2 l.197 has three options.
   - P3-7 "per condition" and "(validated first)" (sheet l.47; v3.2 l.196).
5. **S5 MINOR (conditions blurred).** P3-3 and P3-4 apply "if D1/D3", not D1–D3 (sheet l.43–44; v3.2 l.191–192). P3-2's α applies only if P3-6 = gate (sheet l.42; v3.2 l.190). *Repair:* add the conditions.
6. **S6 MINOR (settles an open point).** Sheet l.35 ("read it as the worst case") and l.60 ("is a worst-case reading") go beyond v3.2 l.183, which says only "derived"; my re-check called the point ambiguous. P2-2 never applies under R1 anyway. *Repair:* "how the level is derived under a random family is open (the worst case is one reading)".
7. **S7 MINOR (overstated).** Sheet l.40 says moved hypotheses are "no longer covered by P1-2…P1-6 / P2-1…P2-6". v3.2 says those items "no longer bear on a confirmatory claim" (l.177) and "apply only to hypotheses kept confirmatory" (l.188). *Repair:* use v3.2's wording.
8. **S8 MINOR (wrong rationale in the suggested order).** Sheet l.65 says P1-1/P1-2, P2-1, P2-4 and P3-1 "fix the family size (X-2)". Per X-2 (l.166) and P2-7 (l.119), family size is fixed by P1-2, P3-6, P2-7 and P2-1; P2-4 does not touch it. *Repair:* name those four and move P2-7 and P3-6 into Tier 1, or drop the rationale.
   - **Smuggling judgement: none.** The order selects no scientific option. X-1 first and X-6 last are procedurally sound, because X-6's cost depends on which prerequisites are chosen. Ranking P2-4 as "shaping everything" is editorial, not a choice.
9. **INFO.** *Repair:* annotate the three points below.
   - Sheet l.6 "Decision D stays OPEN until then" is an inference; v3.2 l.52 records only OPEN.
   - Sheet l.53 adds "and its re-check" to the X-6 question. That is true now, but differs from v3.2 l.175.
   - Sheet l.24 "can never be confirmed" should add "by the frozen test", since P2-5's descriptive reading remains (l.117).

**Verified faithful:** the defect table (l.12–15 vs l.67, 87, 104, 125, §5.1); the P2-1 premise (l.23 vs l.110); the batch counts (l.25 vs l.169); "unresolved" (l.25 vs l.138); the amendment requirements (l.6 vs l.63).
