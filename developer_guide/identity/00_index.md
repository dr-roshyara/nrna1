# Identity: developer guide index

The Identity context (I-TDD-02, D-200) is being built **in minimal steps, only as other contexts need it.** The full Account model and the legacy `users` migration come later.

| # | Guide | Story | Status |
|---|---|---|---|
| 01 | [G-0: minimal Person and the platform-context person reference](01_g0_minimal_person_and_context_person_ref.md) | `PBDIGIT-346` G-0 | implemented 2026-11-13; awaiting review |
| 02 | [I-1: organisation person references (`PersonRef`)](02_i1_organisation_person_references.md) | `PBDIGIT-349` I-1 | implemented 2026-11-15 |
| 03 | [I-2: ordinary claim codes (issue, replace, revoke)](03_i2_ordinary_claim_codes.md) | `PBDIGIT-349` I-2 | implemented 2026-11-15; production refuses until I-4 |
| 04 | [I-3: redeeming a claim code (binding)](04_i3_redemption_and_binding.md) | `PBDIGIT-349` I-3 | implemented 2026-11-15; events wait in Identity's outbox (no relay yet) |
| 05 | [I-4: the acting reference R-1 and Platform's bindings check](05_i4_acting_reference_and_identity_bindings.md) | `PBDIGIT-349` I-4 | **accepted for development and test (D-365)**, merged 2026-11-26; production not authorised |
| 06 | [S-6a (I-6): the founding registrar's bootstrap claim](06_s6a_i6_bootstrap_claim.md) | `PBDIGIT-419` S-6a | **accepted for development and test (D-430)**, merged 2026-11-27 (`98256ccb8`); **production locked** |
| 07 | [S-6d: the page where a person redeems a claim code](07_s6d_redeem_claim_page.md) (with administrator instructions) | `PBDIGIT-419` S-6d | implemented 2026-11-27 on branch `identity/s6d-redeem-claim-page`; independently reviewed, findings fixed; awaiting the Principal's acceptance; **closed outside local/testing** |
