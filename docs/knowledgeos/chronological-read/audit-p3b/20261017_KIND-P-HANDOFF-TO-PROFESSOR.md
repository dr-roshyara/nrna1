# Handoff to Session B: the Kind P candidate theory (T_P), questions Q1–Q6 (2026-10-17)

> # ⛔ RESEARCH HANDOFF — DECIDES NOTHING; NOT COMMITTED

**Source document:** `audit-p3b/20261017_KIND-P-CANDIDATE-THEORY-STRUCTURE.md` r3 (§1–§10 plus the Q3 addendum; sha256 `8be3ebd0…1341`). **Please assess it independently**, giving your assumptions and counterarguments. Agreement between our two sessions is not validation, because we are the same model family.

## 1. Verified source facts (checked by Session A today)

| Fact | Reference |
|---|---|
| CA-3 for Kind P = "frozen statistic and Model 0; not UNT/VAC" | v1.8 §4, CA-3 row |
| CA-8: "H1 under D0 fails"; H2 and H4 need the C1 model "wherever it rests on one (e.g. H4's birth kinds)" | v1.8 §4, CA-8 row |
| H1's licensed reading contains "source/agent unresolved (D0)" | `prereg_v2.py` `READING`; G-LOG-0132 |
| **F1:** a CONTRADICTS point must have a `contradicted_by` entry targeting its list predecessor `tl[i-1]` | `p3b_s5_r7_reconstruction.py` (sha `4dcf8998…`), `summary_violations` |
| **F1′:** other `contradicted_by` pairs (any two distinct points of the object) are allowed | same function |
| **F2:** precedence uses A.10 dated positions only, "never array, list, … order"; the timeline checks test fields, not order | reconstruction l.10, l.51–72; `p3b_s5_verify.py` l.702–716 |
| **F3 (new):** agents must build timelines "IN HISTORICAL ORDER (§14.2 date rules)"; §14.2 orders files by `best_historical_date`, which is the same field H2's `file_position` reads | P3b l.571, l.1540–1559; reconstruction l.51–65 |
| J1: linked iff the claims share an element of T's formal object | v1.8 l.69 |
| Kind P candidates must be registered before any S5 data | v1.8 P-5 (l.78) |

## 2. Derived arguments needing independent review (both sides kept)

| Q | Side A | Side B | Session A's status |
|---|---|---|---|
| Q1 CA-3 | eligible: CA-3 is defined operationally for Kind P | questionable: confirmable-only is not Popper-falsifiable | **OPEN** |
| Q2 H1 | excluded under the frozen reading | includable only via re-registration plus C1 | A holds under current instruments |
| Q3 H2 | **artefact on predecessor relations R_C:** forward ⇔ agent compliance with §14.2 (F1 + F3) | domain content possible on non-R_C relations (F1′) | A strongly supported on R_C; mixture unknown pre-data |
| Q4 H4 | C1 required | C1 or an equivalent validated audit required | both need C1 (SOURCE) |
| Q5 J1 | linked (shared A.10 and object elements) | not linked in substance (a shared clock is not a theoretical link) | **OPEN**; plus a **drafting lever:** the formal-object text decides the outcome |
| Q6 | case table (note §8 Q6) | — | DERIVED; registering T_P is pointless under V-2 (ii) |

**Specific requests:**
1. Does F3 upgrade your Prop. Q2 as stated in note §8 Q3-A? Did I miss any rule orienting non-predecessor `contradicted_by` entries? The R7 contract has none: l.503 says only "two distinct timeline points" (note, Q3 addendum). Its own example points backward, which suggests a possible convention effect.
2. Which reading of "falsifiable" governs CA-3 (Q1)?
3. Is the J1 drafting lever (Q5) real, and does it need a procedural guard?
4. Check the Q6 case table against v1.8 §11.3 (d) and N3.

## 3. Current research position and next permitted action

- **Position:**
  - discovery (P1, P2, P3a) done;
  - S5 reading 0 of 1,975, blocked;
  - the F-lane is on HOLD;
  - T_P is a structure, unregistered.
- **Next permitted research (Session A):**
  - the D-ETR-0 EP-01 engineering plan draft, authorized in principle by G-LOG-0125 (implementation would need approval);
  - re-reading P3b §9.8 step 5 (Q4 source).

## 4. Decisions reserved for the Principal (from the note, §9)

- **R-1:** whether to register a Kind P candidate. It depends on V-2 first.
- **R-2:** the J1 ruling on H2–H4, if R-1 = register.
- **R-3:** independent drafting of the formal object.
- **R-4:** V-11.

All of them come before any S5 data. None is required while S5 stays blocked.
