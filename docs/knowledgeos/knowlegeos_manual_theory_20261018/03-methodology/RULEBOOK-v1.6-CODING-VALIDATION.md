# Rulebook v1.6 coding validation: result

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T21:33:47Z, §4: the §10 coding rules tested blind on a fresh set before they bind; agreement computed before reconciliation |
| Rules tested | `RULEBOOK-v1.6-DRAFT.md` at `fb55ce3dc`, §10 (coded measurements; codes for findings); severity by `REVIEWER-INSTRUCTIONS.md` |
| Set | `RULEBOOK-v1.6-CODING-VALIDATION-SET.md`: all 50 confirmed span findings of consolidation S0622–S0647 (a census), recorded codes removed |
| Coders | coder 1, `kos-lane-reviewer` on Opus (`RULEBOOK-v1.6-CODING-VALIDATION-CODER-1.md`, sha256 `6e8c01c7…`); coder 2, `kos-lane-reviewer` on Sonnet (`RULEBOOK-v1.6-CODING-VALIDATION-CODER-2.md`, sha256 `ba5b60ec…`). Both ran in parallel, blind to each other and to the recorded codes, and opened only the four commissioned files. Coder 2 read the draft to L239, which covers all of §10 |
| Computed by | `checks/compute_coding_agreement.py` (arithmetic only). Three format normalisations are declared in the script: coder 2's own legend of abbreviations, written out word for word; the first detector compared on the reviewer named; and "tail (.4–.6)" written as "tail" |
| Reconciliation | after agreement was computed, each coder saw only the other's codes, without reasons, for its own disagreements, and answered keep or change: `RULEBOOK-v1.6-CODING-VALIDATION-RECONCILIATION-CODER-1.md` (2 changes), `-CODER-2.md` (4 changes; its opening line says 5, but its table lists 4) |
| Statistics | per field: raw agreement with counts; Cohen's kappa where §10 allows it (a one-code field, at least 20 items, at least two values; per value for aspects and detected by); the category spread of each coder |
| Labels | [V] computed or checked · [I] interpretation · [U] not established |
| Not set by the GE | **no pass threshold**: what agreement suffices is the Principal's decision (decision record clarification 4). Rule defects this test exposes are reported and **not re-fitted** to this set |

## 1. Agreement before reconciliation [V]

Items: 50 (census); parsed coder 1 50, coder 2 50; missing in either: none

| Field | Raw agreement (agreed of coded) | Kappa | Category spread (coder 1 / coder 2) |
|---|---|---|---|
| class | 43 of 50 | 0.72 | dropped qualifier 12/17; home misapplied or source narrowed 1/1; missed home 2/2; other 34/30; overstated lineage 1/0 |
| rm_class | 46 of 50 | 0.58 | - 43/47; contribution not integrated 1/1; mechanism misread 4/0; relationship missed 2/2 |
| rm_locus | 46 of 50 | 0.57 | - 43/47; in the reconstruction, missing from the claims 4/1; missing from the reconstruction 3/2 |
| location | 45 of 50 | 0.86 | anchors or quotations 5/5; claims 20/25; reconstruction or coverage 2/2; records 2/2; restatements only 12/7; role tags 4/4; tail 5/5 |
| consequence | 41 of 50 | 0.75 | content added 4/3; fidelity only 19/15; home added or corrected 3/2; lineage or standing 2/1; none (record or tag) 6/6; scope or qualifier 16/23 |
| responsibility | 50 of 50 | 1.00 | D 48/48; R 2/2 |
| first_detector | 50 of 50 | 1.00 | c 11/11; c2 14/14; d 7/7; d2 5/5; g 5/5; h 7/7; integration 1/1 |
| severity | 48 of 50 | 0.48 | high 3/1; normal 47/49 |
| aspects (identical sets) | 37 of 50 | — | per value below |
| aspects: ae | 50 of 50 | 1.00 | present 5/5 |
| aspects: dr | 44 of 50 | 0.45 | present 9/3 |
| aspects: ev | 47 of 50 | 0.87 | present 31/30 |
| aspects: pi | 48 of 50 | 0.85 | present 8/8 |
| aspects: ra | 50 of 50 | 1.00 | present 2/2 |
| aspects: su | 44 of 50 | 0.60 | present 11/7 |
| detected_by (identical sets) | 50 of 50 | — | per value below |
| detected_by: concordance reader | 50 of 50 | 1.00 | present 12/12 |
| detected_by: integration review | 50 of 50 | 1.00 | present 2/2 |
| detected_by: paired reader | 50 of 50 | 1.00 | present 43/43 |

Disagreements by field (finding IDs):
- class: I1, I8, I15, I31, I34, I36, I49
- rm_class: I2, I14, I15, I33
- rm_locus: I2, I14, I15, I33
- location: I16, I20, I22, I25, I30
- consequence: I9, I16, I20, I25, I30, I33, I34, I37, I40
- responsibility: none
- first_detector: none
- severity: I13, I49
- aspects: I2, I4, I5, I9, I14, I15, I27, I29, I31, I32, I36, I39, I49
- detected_by: none

## 2. Reconciliation (after agreement; reported apart) [V]

Six codes changed (coder 1: I14 aspects, I33 consequence; coder 2: I1 class, I8 class, I27 aspects, I40 consequence). Every other disagreement was kept by both coders, most of them with "the rule does not decide". The figures with the reconciled codes:

Items: 50 (census); parsed coder 1 50, coder 2 50; missing in either: none

| Field | Raw agreement (agreed of coded) | Kappa | Category spread (coder 1 / coder 2) |
|---|---|---|---|
| class | 45 of 50 | 0.80 | dropped qualifier 12/16; home misapplied or source narrowed 1/1; missed home 2/2; other 34/30; overstated lineage 1/1 |
| rm_class | 46 of 50 | 0.58 | - 43/47; contribution not integrated 1/1; mechanism misread 4/0; relationship missed 2/2 |
| rm_locus | 46 of 50 | 0.57 | - 43/47; in the reconstruction, missing from the claims 4/1; missing from the reconstruction 3/2 |
| location | 45 of 50 | 0.86 | anchors or quotations 5/5; claims 20/25; reconstruction or coverage 2/2; records 2/2; restatements only 12/7; role tags 4/4; tail 5/5 |
| consequence | 43 of 50 | 0.80 | content added 3/3; fidelity only 19/14; home added or corrected 3/3; lineage or standing 2/1; none (record or tag) 6/6; scope or qualifier 17/23 |
| responsibility | 50 of 50 | 1.00 | D 48/48; R 2/2 |
| first_detector | 50 of 50 | 1.00 | c 11/11; c2 14/14; d 7/7; d2 5/5; g 5/5; h 7/7; integration 1/1 |
| severity | 48 of 50 | 0.48 | high 3/1; normal 47/49 |
| aspects (identical sets) | 37 of 50 | — | per value below |
| aspects: ae | 50 of 50 | 1.00 | present 5/5 |
| aspects: dr | 44 of 50 | 0.45 | present 9/3 |
| aspects: ev | 48 of 50 | 0.92 | present 32/30 |
| aspects: pi | 48 of 50 | 0.85 | present 8/8 |
| aspects: ra | 50 of 50 | 1.00 | present 2/2 |
| aspects: su | 45 of 50 | 0.68 | present 11/8 |
| detected_by (identical sets) | 50 of 50 | — | per value below |
| detected_by: concordance reader | 50 of 50 | 1.00 | present 12/12 |
| detected_by: integration review | 50 of 50 | 1.00 | present 2/2 |
| detected_by: paired reader | 50 of 50 | 1.00 | present 43/43 |

Disagreements by field (finding IDs):
- class: I15, I31, I34, I36, I49
- rm_class: I2, I14, I15, I33
- rm_locus: I2, I14, I15, I33
- location: I16, I20, I22, I25, I30
- consequence: I9, I16, I20, I25, I30, I34, I37
- responsibility: none
- first_detector: none
- severity: I13, I49
- aspects: I2, I4, I5, I9, I14, I15, I27, I29, I31, I32, I36, I39, I49
- detected_by: none

**After reconciliation, disagreements remain** in class (5), rm class and locus (4 each), location (5), consequence (7), severity (2) and aspects (13). By §10's own rule, a figure resting on these fields uses reconciled codes; for the items still disputed, no reconciled code exists.

## 3. What the figures do and do not show [I]

1. **Three fields at 50 of 50 were not really tested:** responsibility, detected by and first detector. The set cannot discriminate on them:
   - S and O need the change logs, which the set does not hold, so both coders defaulted to D or R.
   - Detected by was read off the reviewer column, and "Part B" could not be coded at all.
   - The first detector was read off the report commit order the set supplies. That order is the time the reports were saved; the reviews ran in parallel.
   
   Their agreement is by construction, not evidence that the rules work.
2. **The fields that were tested:**
   - class: 43, then 45 after reconciliation;
   - location: 45;
   - consequence: 41, then 43;
   - reconstruction-miss class: 46;
   - aspects: 37 identical sets;
   - severity: 48 (kappa 0.48, because "normal" dominates).
   
   Every remaining location disagreement (I16, I20, I22, I25, I30) has one cause, which both coders named: §10 does not say where a section's plain-language ".1" item stands.
3. **Two coders on one model family** (Opus and Sonnet) may share readings, so these figures may overstate the agreement of coders from different backgrounds ([P3]).
4. **No comparison with the S0597–S0621 audit** (class 38, location 35, consequence 31, aspects 19 of 40). That audit had a different set, different rules and a non-blind second coder, so the figures cannot show an improvement.

## 4. Rule gaps both coders found independently [V: both reports §3]

| Field | Gap | Findings |
|---|---|---|
| location | the ".1" plain-language item is not placed (claims or restatement); status and header lines and references rows are not listed | I16, I20, I22, I25, I30; I18, I23, I38; I47 |
| rm class, locus | source content **stated wrongly** has no fitting class except "mechanism misread" (which says "central"), and neither locus describes a misstatement; an item in the claims but missing from the reconstruction has no class | I2, I14, I15, I33; I41 |
| consequence | no value for a corrected false statement, a conclusion withdrawn to "not shown", or a counting correction | I2, I33, I48, I37 |
| class | hedges and source conditions outside the closed set; a misattached label; editorial and record defects fall to "other"; dropped qualifier names claims and restatements but not the tail | I5, I15, I29, I39; I46; I19, I28 |
| responsibility | S and O cannot be coded from finding texts; map, index and summary lines are in neither D's list nor R's | I38, I40; I1, I35 |
| detected by | Part B cannot be coded from a finding; parenthesised reviewer IDs are undefined; it is undecided whether the integration's own verification counts as detection | dropped-qualifier findings; I28, I34, I45 |
| first detector | the value format is unset (duty or reviewer); commit order is save order, not detection order | all |
| severity | no high/normal boundary is in force (A6 is only proposed); a missing premise with no dependant is not placed | I13, I49; I39 |

## 5. For the Principal

The test shows that the rules can be applied: every field was coded for all 50 items. It also shows that, as written, they are **not yet validated** for location, consequence, the reconstruction-miss fields and the three structural fields [I]. The GE sets no threshold and makes no fit to this set. The choice is the Principal's:
- **(a)** Accept §10 as written, with these figures, and mark the untested fields (responsibility, detected by, first detector) as "single-coder, unreliable" until a set that can test them exists.
- **(b)** Correct the gaps in §4 by definition: place ".1"; add a misstatement value to the consequence and reconstruction-miss fields; define the reviewer notation and the first-detector value. Then test again on a **new** fresh set, such as the S0651 span's consolidation findings, since the counts restart on any change. The GE recommends (b).

## 6. Limitations

- one set (50 findings, one consolidation);
- two coders of one model family;
- coder 2 read §10 but not §13;
- the finding text of I34 itself uses the words "dropped qualifiers";
- reconciliation showed each coder the other's codes, so it is not blind and is reported apart.
