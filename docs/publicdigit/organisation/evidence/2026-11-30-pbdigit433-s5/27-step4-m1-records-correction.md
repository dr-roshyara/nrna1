# 27: S-5 Step 4 — condition M-1 (D-486): correction to evidence 26 §H and §E

## Scope and authority
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step4-as-a-whole-independent-review.md` (independent, read-only; ACCEPT WITH CONDITIONS; no BLOCKER/MAJOR). It was committed verbatim with D-486 (main tree `2be5bf306`).
- **D-486** (the Principal, 2026-12-03): Step 4 is accepted as a whole, with condition M-1.
- **Records only.** No production code, test or migration changed. **Evidence 26 is preserved unchanged;** this note corrects it.
- **Closing M-1 is the Principal's decision.**
- **Not authorised:** Step 5 (including drafting its plan), production migration, production import execution, merge, push.
- **EKS:** no EKS input was received.
- **Baseline:** worktree at `c333484d0`, clean.

## A. M-1 — what evidence 26 §H claimed, and what was true
- **Evidence 26 §H said** the story was "consolidated" and that the records were "verified consistent".
- **That was overstated.** Session A updated the story's status header (line 3) but not its Step 4 checklist. The checklist still read "- [ ] Slices 4.4–4.5 (**not authorised**)", contradicting the header.
- **The cause:** the consistency check searched the records for the status fragments being replaced. It did not read each record as a whole, so it missed the checklist line.
- **The correction** (main tree, the story `docs/publicdigit/backlog/PBDIGIT-433-s5-thin-organisation-import-coordinator.md`):
  - the stale line is replaced by checked entries for slice 4.4 (D-482 → D-483 → D-484, with OBS-1 and OBS-2) and slice 4.5 (D-485, evidence 26);
  - a "Step 4 as a whole" line names the review and D-486 with M-1;
  - the Step 4 checkbox states "accepted with condition M-1 (D-486)" and stays unticked until the Principal closes M-1;
  - the status header and the Traceability line include D-486.
- **This time the whole story was swept** for Step 4 text (`grep -n -i '4\.4\|4\.5\|step 4'` and `'not authorised\|in progress\|awaiting'`). The only remaining "not authorised" is the header's correct statement about Step 5 and production.
- **The other S-5 records were reread for the same fault:** plan Progress, DEVELOPMENT-STATUS (S-5 lines), roadmap FWJ-S5, the TODO row and `CONTEXT-publicdigit`. Each is brought to D-486 in the records commit that accompanies this evidence.

## B. Review observation O-1 — evidence 26 §E: "match" means a prefix match
Evidence 26 §E said all 19 Step 4 production files "match a hash recorded in the evidence of their last change". **More precisely:**
- **17 files** match the **16-hex-character prefix** recorded in their evidence;
- **2 files** match the **full 64-character hash**: migration 500500 (evidence 22, 23) and `ImportPreChecks.php` (evidence 21).

This was measured by searching evidence 18–25 for each file's current hash at lengths 64, 32 and 16; it agrees with the review's count. **No file failed to match at its recorded length.**

**Full hashes at `c333484d0`,** recorded here so later work can compare full hashes (all under `app/Contexts/Organisation/`):

| File | sha256 |
|---|---|
| `Application/Import/ExecuteAttestedImportHandler.php` | `f534dfdebfdc2dd4ad884be9c92b2296fc35a93770d0e54d9fd19f0b61139211` |
| `Application/Import/ExecuteAttestedImport.php` | `f2bdfa9f8fbb47a0b067cf2e78de9a230c25e33b5b0cd308fd0f2be8209ebdf1` |
| `Application/Import/ImportPreChecks.php` | `aee894084d67666962728414ea73dc3d2f40bbed9c5db3e0d0e37c6aa4d373e6` |
| `Application/Import/ImportRunLifecycle.php` | `53f04f3e3b7829b28530200817fc862d9bcf837dea65f36c4d80a3d022b1d1dd` |
| `Application/Import/Ports/AttestationAnswerUnexpected.php` | `d32fd6f52931e82ab46c10f5ba0065cd207ae23f792482021b30b8c86e92c465` |
| `Application/Import/Ports/AttestationReads.php` | `61a48e1d5abc41366c5dbd9ec0ff1fc39e36810168a1026f36080c81e5047397` |
| `Application/Import/Ports/CitedPartAnswer.php` | `950d34db42d338f3b285cee83be8a4943a0a7fead25aa29623e002a35e91df00` |
| `Application/Import/Ports/ImportRunStore.php` | `1cec00649f10fdad67a2c6a9caf1de79fd707edfda3ddc9720b965baa70cee50` |
| `Application/Import/Ports/PackageAttestationsList.php` | `26ec0be41f8310a82251b86f37dc74348943ad3da98888dc190b3e6e8c7663b4` |
| `Application/Import/Ports/RunInputs.php` | `061bdf00c143fe1e8436fdb1370e94f11cacd884a984a6f3c382058035ee0f2c` |
| `Application/Import/PreCheckResult.php` | `dcce37abdf008982a9a93a8e5cfe7cc565668042e0222df8a3ab924a05e42bba` |
| `Domain/Import/AttestedPart.php` | `c7d5486dd2e99099ee7c98e7c5d94d0dde1efe2f34915c34d4267390ee3646e2` |
| `Domain/Import/PreCheckRefusal.php` | `e49437f6343bc3a44c57a1adc95d72110879b2c2ab3d35212304e6374d456e66` |
| `Domain/Import/RegisterPackage.php` | `fb4488e9a6e24c472e238c4f008b9d6400af09bfd8614f876176299d2e3cad14` |
| `Infrastructure/Database/OrganisationMigrations/2026_12_02_500500_add_run_inputs_to_organisation_import_runs.php` | `4894439e5c3bbf87e6def9a73bfb184b36eada8572872612a9152b5f39ae1b02` |
| `Infrastructure/Import/GovernanceAttestationReads.php` | `21ae2e776d8fb1ddb1bd9af1ec32718c9aae225bc70b2ab765514a65e6f2bd62` |
| `Infrastructure/Import/PostgresImportRunStore.php` | `08a58d19736729ce70449f1ea5df7d8805cd58a135b344af32d56194481d6a31` |
| `Infrastructure/Import/RoutedImportRunStore.php` | `5b5bfe55be75feb448976fa3f884328d58e601c05fbd1541864d75ab462b4351` |
| `Infrastructure/OrganisationServiceProvider.php` | `fddf31aa44aee11b274e0b5f4e1013e6cd5289ca8c868f8bf23df9dcb93423fd` |

## C. Other review observations (recorded, not conditions)
- **O-2:** the plan header's original "Slice 4.1 only is authorised" approval text is historical and left as written (its Progress is current). DEVELOPMENT-STATUS's "Last updated (manual sections)" cell is left as it is: it is outside the S-5 lines this session edits.
- **O-3:** the concurrent case is a same-session re-acquire (D-483 O-5); this was already disclosed.
- **O-4:** C-1 Found with GB-4 None gives a non-retryable `conflicting-attestations`. This conforms to plan §C. Attestations are immutable, so the case signals an inconsistency rather than a genuine conflict. It is noted for the Step 5 report's wording.

## D. Regression
**Not run:** this evidence changes records only; no production or test file changed since evidence 26. `SHA256SUMS` is verified with this file added.
