# Organisation — Developer Guides (index)

The Organisation bounded context (S4: units, hierarchy, belonging, placement) is **not built yet**. What exists:
- one published-language class used by Governance's interim adapter;
- **since PL-13 P1, the organisation calendar's domain and application core**;
- **since S-3 (accepted D-448, merged), the person record:** member number, contact, Identity's reference, and the published contact read (guide 04);
- **since PL-13 P2, its first Infrastructure:** the PostgreSQL store in each organisation's own database, the IANA rules, the database clock, and `OrganisationServiceProvider`. It is development and test only. **Since S-6e (D-452, guide 05)** `CalendarAuthority` has one implementation, the founding registrar via Governance's published query; the calendar commands still have no production caller, so no calendar fact is recorded outside tests yet.

| # | Guide | Status |
|---|---|---|
| 01 | [Root-unit identity (published language) and the obligations it gives S4](01_root_unit_identity.md) | 2026-11-19, D-280, D-336 |
| 02 | [The organisation calendar, P1: time zone and established existence](02_pl13_p1_organisation_calendar.md) | 2026-11-26, D-369 … D-382; P1 accepted and merged (D-394) |
| 03 | [PL-13 P2: the calendar store, real zone rules, the database clock and `today()`](03_pl13_p2_organisation_calendar_store.md) | 2026-11-27, plan Rev 2.3 (D-421); implemented on branch `organisation/pl13-p2-calendar-store`; independent review ACCEPT WITH CHANGES, findings fixed; **accepted (D-424) and merged (`c18cdf2e1`)** |
| 04 | [S-3: the Organisation person record, member number and contact](04_s3_person_record_member_number_contact.md) | 2026-11-28, plan Rev 2 (D-446); implemented on branch `organisation/s3-person-record`; independent review ACCEPT WITH CHANGES, **S3I-1 … S3I-7 fixed test-first (D-447)**; **accepted (D-448), merged (`509256d3b`) and verified in the main tree**; development and test only |
| 05 | [S-6e: the calendar-recording authority (who may set the organisation's time zone)](05_s6e_calendar_recording_authority.md) | 2026-11-29, plan Rev 2.1 (D-452); implemented on branch `organisation/s6e-calendar-recording-authority`; independent review ACCEPT WITH CHANGES, findings fixed (D-453); **accepted (D-454), merged (`555742730`) and verified in the main tree**; development and test only; no production caller of the calendar commands yet |
| 06 | [S-5 Step 1: restricted JCS, the fingerprint contract and the identifier contract](06_s5_step1_jcs_fingerprints_identifiers.md) | 2026-11-30, plan Rev 2.1 (D-457); Step 1 only, implemented test-first on branch `organisation/s5-thin-import-coordinator`; Step 1 accepted as a step with its minor fixes (D-458) |
| 07 | [S-5 Step 2: the register package, its validation snapshot and the row-outcome rules](07_s5_step2_package_snapshot_validation.md) | 2026-11-30, D-458; Step 2 only, test-first; Step 2 accepted subject to its review fixes (D-459), fixes made (`705212ea0`) |
| 08 | [S-5 Step 3.0 to 3.2: lock premise, package submission and Organisation's import store](08_s5_step3_submission_and_import_store.md) | 2026-11-30, D-459; Steps 3.0 to 3.2, test-first, on the isolated harness; Step 3.2 accepted (D-460) |
| 09 | [S-5 Step 3.3: the run lock, the ownership proof and the minimum run lifecycle](09_s5_step3_3_run_lock_and_lifecycle.md) | 2026-11-30, D-460; test-first on the isolated harness; accepted with conditions (D-461); review conditions and observations closed by the follow-up (D-461, D-462; evidence 12); second follow-up (D-463; evidence 13); **Step 3.3 accepted and closed (D-464)**; carry-over S5S3G-1…3 in `53a666a8c` |
| 10 | [S-5 Step 3.4: member-number holdings from Organisation's own person records](10_s5_step3_4_number_holdings.md) | 2026-12-01, plan approved (D-465); test-first; accepted with C1 (D-466); **Step 3.4 accepted and closed (D-467)**; Step 3.5 close-out authorised (D-468); Steps 4–9 not authorised |
| 11 | [S-5 Step 4: attestation reads and pre-checks](11_s5_step4_attestation_prechecks.md) | 2026-12-03, plan Rev 2.3 approved (D-473); slices **4.1 (D-475), 4.2 (D-478), 4.3 (D-481) and 4.4 (D-484) closed**; slice 4.4 closure handover included; **slice 4.5 (close-out) done (D-485; evidence 26)**; **Step 4 accepted with condition M-1 (D-486; evidence 27); M-1 closed, Step 4 accepted and closed (D-487)** |

**Traceability:** D-457 (S-5), D-452 (S-6e), D-446 (S-3), D-114, D-276, D-280, D-336, D-369 … D-382, D-418, D-421 · register rows ORG-01 … ORG-03, PL-13.
