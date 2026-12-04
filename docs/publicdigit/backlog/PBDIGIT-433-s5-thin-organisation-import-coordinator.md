# PBDIGIT-433: S-5 — the thin Organisation import coordinator (one attested register package, for the synthetic pilot)

**Status:** `AUTHORISED — plan Rev 2.1 approved (D-457); IN PROGRESS: Steps 1, 2, 3.0–3.2 done (3.2 accepted, D-460); Step 3.3 accepted with conditions (D-461); Step 3.3 closed (D-464); Step 3 accepted as a whole (D-469); Step 4 plan Rev 2.3 approved (D-473); slice 4.1 implemented (`4ebb12341`), accepted with conditions (D-474), conditions independently verified, **slice 4.1 CLOSED (D-475)**; slice 4.2 implemented (D-476, `8ca004a28`) and **CLOSED (D-478)**; slice 4.3 (run inputs, migration 500500) implemented (D-479, `3b30d0fdf`, evidence 22), accepted with conditions (D-480), remediation `14d905870` (evidence 23) independently verified, **accepted and closed (D-481)**; slice 4.4 (command and handler) implemented (D-482, `930cfc2d2`, evidence 24), accepted with conditions (D-483), conditions F-1/F-2 met (`3a86e4116`, evidence 25) and independently verified, **slice 4.4 CLOSED (D-484)**; slice 4.5 (Step 4 close-out) done (D-485, `c333484d0`, evidence 26); **Step 4 ACCEPTED WITH CONDITION M-1 (D-486)**, M-1 corrected (evidence 27) and closed: **Step 4 ACCEPTED AND CLOSED (D-487)**; drafting the Step 5 plan authorised (D-488); Rev 1 reviewed (ACCEPT WITH CONDITIONS); **gates S5G-1 … S5G-9 and Q-A … Q-E decided (D-489)**; plan Rev 1.1 checked (ACCEPT WITH CORRECTIONS); Rev 1.2 checked (ACCEPT WITH CORRECTIONS); D-490; Rev 1.3 checked (ACCEPT WITH CORRECTIONS); Rev 1.4 short-checked; Rev 1.4.1 short-checked (ACCEPT) and **APPROVED (D-491)**; **slice 5.1 authorised (D-491) and implemented test-first (worktree `249dc48c1`, evidence 28), **accepted with conditions (D-492)**, follow-up `8f6307b8d` (evidence 29) verified, **slice 5.1 CLOSED (D-493)**; **slice 5.2 (recorder) implemented (D-494, D-495; `f7890b8ac`, evidence 30), review ACCEPT, CLOSED (D-497)**; **slice 5.3 (executor) implemented (D-500; `fb9854db1`, evidence 31), accepted with conditions (D-501), follow-up `4464c1678` (evidence 32) awaiting verification**; slices 5.2–5.6, production migration and production import NOT authorised` · created 2026-11-30 by Session A · **Context:** Organisation (owner); calls Identity (through S-3), Membership (S-4) and Governance (C-1, GB-4) through published ports only · **Order:** step 4 of D-442 · **Minimum journey:** Membership → Newsletter → root Forum (D-423).

## Why
A party joins PublicDigit with its existing member register. The competent organ attests one exact register package and its validation snapshot (D-387). S-5 turns that attested package into Organisation person records and attested memberships, add-only. Without it, no organisation has members, and the newsletter (S-7) has no audience.

## What (scope D-455)
- **One package, one validation snapshot**, submitted in-process for the synthetic pilot (no production entry point).
- **Fingerprints:** package and snapshot fingerprints computed with **RFC 8785 (JCS)**, owned by Organisation, recomputed and verified against the one cited attesting part (D-398, D-397). Conflicting attestations of the package are refused (GB-4, D-403).
- **Validation** of each row into the snapshot's outcomes (D-388; correspondence by member number per D-392, D-413): Importable, Refused, Importable but projected lapsed, Held. "Already recorded" is decided by S-4 at execution for rows of the same package; a number already held by another record is Held (plan Rev 2.1, Q-S5-9), so corrections should come as **supplemental** packages until held-row resolution (D-414 (ii)) exists.
- **Execution** of the snapshot's Importable rows only (D-387: fewer, never more or different):
  1. the S-3 person record, with the row's member number and **contact email**;
  2. Identity's R;
  3. S-4 `RecordAttestedMembership`, with an idempotency key from (package, row) and a recording date ≤ the organisation's `today()` (D-441 (3)).
- **A report:** per-row outcomes, including held and "changed since attestation". Re-running is idempotent.

## Not in scope
- Held-row resolution by the founding registrar (D-414): a later slice.
- Resumption machinery beyond idempotent re-run.
- A page, upload (PI-16), command or job.
- S-2b (termless rows stay "no term recorded").
- MEM-12, S-7, K-4; production.

## Acceptance (when authorised)
- Test-first.
- Unit tests, and PostgreSQL tests on the isolated harness (positive isolation gate), including two-organisation isolation.
- The Organisation PostgreSQL directory run explicitly.
- Planted faults with evidence.
- Architecture guards: published-language listings (D-408); the S-3 and S-4 caller tripwires changed deliberately; no cross-context persistence.
- A developer guide, an independent review, and the Principal's acceptance.

## Progress
- [x] Canonical-discovery inventory (`docs/publicdigit/architecture/reviews/2026-11-30-s5-canonical-discovery-inventory.md`, `84ea54751`)
- [x] Scope decided (D-455)
- [x] Tactical design plan CANDIDATE Rev 1 (`docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md`, R2): integrity, retry, date, row contract, contacts; decisions Q-S5-5 … Q-S5-9
- [x] Independent review of Rev 1: REJECT as written (`docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-plan-independent-review.md`, `c78cc77fd`; 2 BLOCKER, 8 MAJOR)
- [x] Plan Rev 2 (all findings addressed; decisions Q-S5-5 … Q-S5-13)
- [x] Independent validation of Rev 2: APPROVE WITH CHANGES (`docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-plan-rev2-independent-validation.md`); corrections applied in **Rev 2.1**
- [x] The Principal's decisions Q-S5-5 … Q-S5-13 and approval (**D-457**)
- [x] **Step 1** (JCS restricted subset, fingerprint contract, identifier contract) test-first on branch `organisation/s5-thin-import-coordinator` (`40b9760ce`, `955e87b69`, `d6ffd1d79`, `6e747db2e`); 90 Step-1 tests GREEN; 7 planted faults caught; independent review; accepted with minor fixes (D-458, `e55af2608`)
- [x] **Step 2** (package, snapshot, row-outcome rules, fingerprint port) (`71fccfad6`, `73bfd6936`); independent review; accepted subject to S5S2-1 … S5S2-5, fixed (D-459, `705212ea0`)
- [x] **Step 3.0** session-lock premise on the isolated harness (`48dd1dbb0`; caveat A: a silent reconnect loses the lock)
- [x] **Step 3.1** package submission (`25d15283e`; faults S1–S2 caught)
- [x] **Step 3.2** Organisation-owned import store and migration (`f3077531d`; append-only, atomic at commit, fingerprints recomputed on read, fail closed; faults F1–F8 caught; guide 08, evidence 10); **accepted (D-460)**
- [x] **Step 3.3** run lock and minimum run lifecycle (`494fd4fcd`; ownership proven inside each protected write's transaction; same-session re-acquisition refused; faults O1–O11 caught; guide 09, evidence 11); independent review ACCEPT WITH CONDITIONS (`887bfe139`); **accepted with conditions (D-461)**; follow-up closing S5S3-1 … S5S3-8 (D-461, D-462) `5df4cc501` (faults P1–P5 caught; evidence 12); its review ACCEPT WITH CONDITIONS (`c645ce619`); **accepted with conditions (D-463)**; second follow-up `1b8601344` (C2 proven-transaction check before COMMIT, C1 wording; faults Q1–Q2; evidence 13); review ACCEPT (`59dd2198d`); **Step 3.3 accepted and closed (D-464)**; carry-over S5S3G-1…3 `53a666a8c`
- [x] **Step 3.4** member-number holdings from Organisation's own person records (plan approved D-465; `e9757402b`; T1–T14, faults H1–H5; guide 10, evidence 14); review ACCEPT WITH CONDITIONS (`99973100d`); **accepted with condition C1 (D-466)**; C1 fixed `3a8d6aa11` (integer-key docs, end-to-end test, fault K1; evidence 15); **Step 3.4 closed (D-467)**
- [x] **Step 3.5** (Step 3 close-out; D-468): `b925d53c8`, evidence 16: full suite 815 with the 15 baseline names and 0 errors, fault and architecture audit, observation register; review ACCEPT WITH CONDITIONS (`573cab39c`); **Step 3 accepted as a whole (D-469)**, Steps 3.0 and 3.1 named explicitly
- [x] **Step 4** attestation reads and pre-checks: plan `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` Rev 2.3 **approved (D-473)**, gates G1–G7 decided; accepted with condition M-1 (D-486); **M-1 closed, Step 4 accepted and closed (D-487)**
  - [x] **Slice 4.1** attestation reads (`4ebb12341`; guide 11, evidence 18); independent review ACCEPT WITH CONDITIONS; **accepted with conditions C1–C3 (D-474)**; corrections `cee20ba3e` (evidence 19); independent verification C1–C3 VERIFIED WITH CONDITIONS, V1/V2 corrected; **Slice 4.1 CLOSED (D-475)**
    - **Traceability (2026-12-02, V2, D-475):** the three one-line S-5 edits to `docs/publicdigit/DEVELOPMENT-STATUS.md` made for D-474 (the S-5 row's Next cell, the Phase 2 Step 4 line, the remaining-slices S-5 row) are in commit **`6cfe7b448`**, a KnowledgeOS session's commit labelled "no story applies". Session A had staged them; the other session's commit, made from the shared main-tree index before Session A committed, included them. Their content was checked and matches the intended S-5 updates; the hook-generated §0 block was not in that commit. Commit `210d3566d` does **not** contain DEVELOPMENT-STATUS despite its subject. Neither commit is amended or rewritten.
  - [x] **Slice 4.2** pure pre-checks: `PreCheckRefusal`, `ImportPreChecks` (D-476; `8ca004a28`; guide 11, evidence 20); faults G1–G8 caught; independent review ACCEPT WITH CONDITIONS; **accepted with conditions (D-477)**; R42-1–3 corrected (`f4930dce3`, evidence 21); **Slice 4.2 CLOSED (D-478)**
  - [x] **Slice 4.3** run inputs (migration 500500, `RunInputs`): readiness READY WITH CONDITIONS (D-478); authorised (D-479); implemented test-first `3b30d0fdf` (guide 11, evidence 22): real PostgreSQL proves trigger-before-CHECK and the ARE `\v` reading; faults P1–P3, M1–M5 caught; review ACCEPT WITH CONDITIONS; **accepted with conditions (D-480)**; R43-1–3 and O-3 remediated `14d905870` (evidence 23); remediation verification ACCEPT; **Slice 4.3 CLOSED (D-481)**
  - [x] **Slice 4.4** command and handler: `ExecuteAttestedImport`, its handler, `PreCheckResult`, `RegisterPackage::isPackageId` (authorised D-482). Implemented test-first `930cfc2d2` (guide 11, evidence 24): R42-5 pinned at both hand-offs; faults K1–K10 caught. Review ACCEPT WITH CONDITIONS; **accepted with conditions (D-483)**; F-1 (three PostgreSQL refusals) and F-2 (exact fault changes) met in `3a86e4116` (evidence 25). Remediation verification ACCEPT; **Slice 4.4 CLOSED (D-484)**, with OBS-1 (K2's command-test count an inference) and OBS-2 recorded.
  - [x] **Slice 4.5** Step 4 close-out (authorised D-485): `c333484d0`, evidence 26. Regression by name: unit 569/1225; Architecture 0 failures (72 × 08006 not run); Organisation PostgreSQL 198/757; full default 815, with the 15 baseline failures identical by name. Consolidated audit of 4.1–4.4. No production change.
  - **Step 4 as a whole:** independent review ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step4-as-a-whole-independent-review.md`); **accepted with condition M-1 (D-486)**. M-1: this checklist line had been left stale, and evidence 26 §H overstated the consistency check. Corrected here and in evidence 27; **M-1 closed (D-487)**.
- [ ] **Step 5** execution (rows a–d, write-ahead intents, mapping tables) and the cumulative report: drafting its plan authorised (D-488); `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md` **APPROVED Rev 1.4.1 (D-491)** (gates S5G-1 … S5G-9; carries the Step 4 review's Q8 items); **slice 5.1 only authorised (D-491)**; slices 5.2–5.6 NOT authorised
  - [x] Independent review of Rev 1: ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-plan-independent-review.md`, `f26c26271`)
  - [x] **D-489** (`212daa2bf`): gates S5G-1 … S5G-9 decided as recommended (S5G-2 = (c)); G3 superseded for Step 5; D-486 O-2 closed as historical
  - [x] **Rev 1.1** (`b4754f0cb`): S5R-1 … S5R-16 traced (§M); the Step 4 plan's dated clarification
  - [x] Focused check of Rev 1.1: ACCEPT WITH CORRECTIONS (`41f8ff71e`); the Principal: the extra Step 4 test edits under S5G-7
  - [x] **Rev 1.2** (`a6e2a754b`): F11-1 … F11-10 traced (§N)
  - [x] Focused check of Rev 1.2: ACCEPT WITH CORRECTIONS (`b9e25e6c3`); **D-490** (`e55048a8b`)
  - [x] **Rev 1.3** (`fbe0c1c84`): F12-1 … F12-8 traced (§O)
  - [x] Focused check of Rev 1.3: ACCEPT WITH CORRECTIONS (`48b3e7deb`)
  - [x] **Rev 1.4** (`8d3621564`): F13-1 … F13-7 traced (§P); D-491 drafted (not recorded)
  - [x] Short check of Rev 1.4: ACCEPT WITH CORRECTIONS (F14-1, F14-2)
  - [x] **Rev 1.4.1** (`779e0559f`): F14-1, F14-2
  - [x] Short check of Rev 1.4.1: ACCEPT (`5f00c036b`); **the Principal approved Rev 1.4.1 and authorised slice 5.1 only (D-491, `5e5c4ac74`)**
  - [x] **Slice 5.1** row store and migration 500600 (D-491): worktree `249dc48c1`, evidence 28, guide 12. Unit RED 36 → GREEN 36/49; PostgreSQL RED 22 (right reasons) → GREEN 23; faults F1–F4 caught and reverted; Organisation PostgreSQL 221/882; Organisation unit 605/1274; Architecture 0 failures (72 × 08006 not run). The Principal's decisions 2026-12-03: two port record types (S5G-7 extension); two accepted Step 3 tests to `TRUNCATE … CASCADE` (§H extension, a stop condition met in regression)
  - [x] Slice 5.1 review: ACCEPT WITH CONDITIONS (`fcdc261c8`); **accepted with conditions R51-1/R51-2 (D-492)**; test-only follow-up `8f6307b8d`, evidence 29
  - [x] Follow-up verified: VERIFIED WITH OBSERVATIONS (`b00b2efe3`); **recorder-fingerprint reading ratified; slice 5.1 CLOSED (D-493, `c93724bfb`)**
  - [x] **Slice 5.2** recorder adapter (D-494; D-495 after a stop condition: the R5 guard admits the adapter file): worktree `f7890b8ac`, evidence 30, guide 12 part 2. Unit RED 11 → GREEN 12/180; PG RED 6 → GREEN 6/29; faults F1–F4; Organisation PG 229/926; unit 617/1454; Architecture 0 failures (72 × 08006 not run)
  - [x] Slice 5.2 review: ACCEPT (`4b330f7ab`); **slice 5.2 ACCEPTED and CLOSED (D-497)**
  - [x] Slice 5.3 prepared (`7eee551fe`); design decisions P1–P3 recorded (**D-498**)
  - [x] **Slice 5.3** executor (D-500; D-498): worktree `fb9854db1`, evidence 31, guide 12 part 3. RED 58 → GREEN 58/1876 incl. 20 seeded property-based runs; faults F1–F6 (exact diffs); unit 675/3330; Architecture 0 failures (72 × 08006 not run); Organisation PG 229/926
  - [x] Slice 5.3 review: ACCEPT WITH CONDITIONS (`6a5f439ad`); **accepted with conditions C1–C3 (D-501)**; follow-up `4464c1678`, evidence 32
  - [ ] Slice 5.3: verification of the follow-up → the Principal closes it; slices 5.4–5.6 NOT authorised
- [ ] Steps 6–9 (each after the Principal's go) → independent implementation review → acceptance → merge

**Traceability:** D-387, D-388, D-389, D-392, D-397, D-398, D-403, D-408, D-413, D-414, D-439, D-440, D-441, D-442, D-455, D-473, D-474, D-475, D-476, D-477, D-478, D-479, D-480, D-481, D-482, D-483, D-484, D-485, D-486, D-487, D-488, D-489, D-490, D-491, D-492, D-493, D-494, D-495, D-497, D-498, D-500, D-501 · MP:59 · technical contract TC-1 … TC-5, TC-9 · roadmap FWJ-S5.
