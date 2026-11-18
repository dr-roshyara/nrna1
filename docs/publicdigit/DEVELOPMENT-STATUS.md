# PublicDigit development status (living document)

| | |
|---|---|
| **Purpose** | The single current answer to "where is PublicDigit's development right now?", in business language with evidence pointers |
| **Type / role** | runtime status reference (mutable); **updated at the end of every Session A step** (Principal instruction, 2026-11-18) |
| **Steward** | Session A (backend). Session B updates its own frontend rows. |
| **Authority** | **none.** It decides nothing. **The decision record** (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`), **the backlog** and **the evidence folders win where they differ.** Dated snapshots (e.g. `architecture/reviews/2026-11-16-four-context-status-baseline.md`, the decision pack `architecture/reviews/2026-11-18-principal-decision-pack-r1.md`) stay as history. |
| **Last updated** | 2026-11-18, Session A, after D-288 (G1-4 Option B). Branch `election-flow-updated`, base HEAD `63ec3184e` + the D-288 commit |

**Status words used:**
- **designed** (accepted design);
- **implemented** (code and tests);
- **verified** (tests re-run, with the date);
- **accepted** (by Principal decision);
- **production-ready** (all production gates closed).

---

## 1. Overview

| Context | Designed | Implemented | Accepted | Production-ready | Next step |
|---|---|---|---|---|---|
| **Reference Geography** | yes (D-93, D-226; gate closed D-267) | yes (G-0 … G-8; G-M2) | partly: G-0 … G-8 (G-4, G-6c with conditions); **PBDIGIT-355, 369, 370 awaiting acceptance** | **no**: P-1, P-3 open; P-2 control accepted (D-288), baseline unsigned; P-4 / P-5 later; **no reference data loaded** | Principal: G1-4, P-1, P-3 |
| **Platform: migration control** | yes (D-251 … D-256) | yes (PBDIGIT-359) | **control accepted (D-288)** | **baseline NOT signed: production migrations LOCKED** | the Principal reviews the migration readiness review |
| **Membership** | yes (M-TDD-01; D-177; plan D-236) | yes (S2-1 … S2-6c) | **yes, with conditions (D-287, 2026-11-18)** | **no** (PBDIGIT-385 P-O-3: Organisation calendar, Governance producer, PBDIGIT-359) | follow-ups in PBDIGIT-385 |
| **Governance (new model)** | yes (D-157, D-216; S3-1 plan D-278) | **no** | — | no | **S3-1a, awaiting explicit implementation authorisation** |
| **Organisation** | partly (§49–§51, M-TDD-01 §6) | no (only the interim root-unit contract, D-276 / D-280, planned in S3-1) | — | no | after S3 |
| **Membership Forum (Deliberation)** | yes (D-158); widening open (PBDIGIT-347 Q-D1 … Q-D5) | **no** | — | no | after S3, S4 |
| **Newsletter (Communication)** | yes (D-158, D-213) | **no** (legacy newsletter still live) | — | no; **U-3 legal basis open** | after S3, S4; counsel |

## 2. Latest verified test evidence

| Date | Suite | Result |
|---|---|---|
| 2026-11-18 | ReferenceGeography unit | 317 OK |
| 2026-11-18 | ReferenceGeographyPostgres | 186 OK (includes the 20 HTTP feature tests, also run separately: 20 OK) |
| 2026-11-18 | Membership PostgreSQL cluster | 629 OK |
| 2026-11-18 | database-free set | 1250 OK |
| 2026-11-18 | Architecture | 369; **4 failures = known Election (PBDIGIT-358)** |
| 2026-11-18 | Membership S2 rule tests (`ScheduledResignationTest`, `HeldExclusionTest`, `ApplyPushedPartTest`) | 21 / 7 / 46 OK |
| 2026-11-18 | PBDIGIT-359 migration-approval control (unit / wiring / PostgreSQL) | 65 / 9 / 17 OK |

## 3. Decisions waiting for the Principal

| ID | Question | Recommendation (not a decision) | Unblocks |
|---|---|---|---|
| **G1-4 signing** | sign the production baseline. **D-288: control accepted; signing postponed.** Review done: `platform/reviews/2026-11-18-g1-4-new-model-migration-readiness-review.md` (42 new-model: READY FOR PRINCIPAL REVIEW 11 · REVIEW REQUIRED 15 · BLOCKED 16) | before signing: production-state evidence (engine; applied migrations); decide how to treat the not-ready migrations | every production migration; P-1 B |
| **P-1** | who is Platform Owner (PBDIGIT-360) | B: audited Platform record | official Geography publication |
| **P-3** | reference-data sources | accept CLDR 47; send M49 / ISO requests; supply Nepal documents | real Geography data |
| **G1-3** | legacy application / fee / newsletter code freeze | needs a precise definition: development freeze vs. live operation | stops a second membership model |
| **S3-1a** | explicit implementation authorisation | ready (D-269, D-278) | Governance, then everything after |
| PBDIGIT-384 | fix or retire the member-geography routes early (changes D-284 timing) | retire, test-first; check other consumers first | — |
| PBDIGIT-355 / 369 / 370 | acceptance | conditional (real-data browser checks) | — |
| Forum Q-D1 … Q-D5; Newsletter U-3 | later | before S5 / S6 design or launch | S5, S6 |

## 4. Open defects and record issues

- **Defects:**
  - PBDIGIT-382 (unknown `/api/v1` → 500, cause not established);
  - PBDIGIT-384 (member-geography TypeError);
  - PBDIGIT-358 (4 Election architecture failures);
  - PBDIGIT-379.
- **Record issues** (flagged, not yet corrected):
  - duplicate PBDIGIT-355 (PBDIGIT-374);
  - PBDIGIT-370's status says DONE while acceptance is pending;
  - the S3-1 plan title still says PROPOSED.

## 5. Change log (newest first)

- **2026-11-18:**
  - **D-288 (G1-4 Option B):** the migration-approval control is **accepted**. The production baseline is **not signed**; **production migrations stay locked**. Migration-by-migration readiness review written. Production state of the 225 legacy migrations is NOT VERIFIED (no production access).
  - **G1-4 preparation:** PBDIGIT-359 re-verified (65 / 9 / 17 OK); unsigned baseline manifest drafted (267 entries); review brief written. **Nothing signed; production still locked.**
  - Principal Decision Pack R1 committed (`be41faa5b`).
  - **D-287:** Membership S2 accepted with conditions (MI-15f aligned with D-270; 200-member cap for release 1; P-O-1 … P-O-5 open in PBDIGIT-385). Document created.
