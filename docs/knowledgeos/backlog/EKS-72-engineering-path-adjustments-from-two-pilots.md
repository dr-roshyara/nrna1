# EKS-72 — Engineering-path adjustments from two pilots (one-approval model, quieter guidance, frontend-ballot rule)

**Raised:** 2026-11-27 · **Source:** evidence from pilots 1 and 2 (PBDIGIT-396 F-2 `23fe25383`, PBDIGIT-384 `61e4de59b`) · **Class:** engineering-path calibration (TDD)
**Status:** **DONE** 2026-11-27 (one-approval model; committed)
**Authorised by:** the Principal, 2026-11-27 (*"GO — engineering-path adjustments and PBDIGIT-415 read-only investigation"*)

## The problem, in business terms

Two real changes ran through the engineering path. In both, its value was the same: finding the real problem before calling it fixed. Three points of friction or gaps showed up:

1. **Too many approval stops.** Pilot 1 needed several stops; pilot 2 needed one approval plus one justified stop, and worked better.
2. **Repeated, unhelpful text.** Every R2/R3 run printed "change contract not yet available (EKS-60)", which helped no one.
3. **A gap in the risk rules.** The live ballot page, which builds the vote the voter submits, was only R1.

## The three adjustments

1. **Document the one-approval model as the standard way of working.**
   - The Principal approves scope, risk tier, acceptance and stop conditions **once**; the implementer stops only at a stop condition.
   - Decision authority, verification and escalation are unchanged.
   - **This is a working practice, not a new standard** (R-38). Its home is the engineering-path guide.
2. **Simplify the R2/R3 CLI guidance.** Remove the repetitive EKS-60 text. Keep the substance: the tier, "plan required (EP-01)", and human approval for R3. The JSON field `contract_mechanism_available: false` stays, as the machine-readable truth.
3. **A dedicated PKS risk rule for the live frontend ballot.**
   - `resources/js/Pages/Vote/CreateVotingPage.vue`, `resources/js/Pages/Vote/components/**` and `resources/js/Pages/Vote/Verify.vue` become **R2**.
   - Calibration cases are added. The demo path, the dashboard and the ballot preview stay unchanged.
   - **This classifies only. It does not change ballot policy, eligibility or election semantics.**

## Acceptance criteria

- [x] RED first: 2 CLI wording tests failed (adjustment 2); calibration 70/74, with exactly the 4 live-ballot files "expected R2, got R1" (adjustment 3).
- [x] GREEN: EKS suite 89/89; `rules check` 74/74; boundary guards green (no product name in EKS code). Across the repository: 5 files R1 → R2, none lowered.
- [x] Guides: new `developer_guide/engineering_path/04_one_approval_model_and_pilot_calibration.md`; 02/03 and the PKS README updated.
- [x] Commit `(EKS-72)`.
