# 04 — Working the engineering path: the one-approval model, and calibration from two pilots (EKS-72)

## Purpose

How a change actually runs through the engineering path, as practised after two real pilots:
- **Pilot 1:** PBDIGIT-396 F-2, `23fe25383` (frontend, voting).
- **Pilot 2:** PBDIGIT-384, `61e4de59b` (backend, Membership).

The lesson from both: the path's value is **finding the real problem before calling the change done**. The cost to keep low is **approval round-trips**.

> **Status:** a **working practice**, decided by the Principal (2026-11-27). It is **not** a ratified standard (R-38); the rule text for EP-01/EP-03 lives in their own documents (EKS-65 would amend them). This guide describes how we work; it does not create new authority.

## The one-approval model

1. **The Principal approves once**, up front. The approval covers:
   - scope (allowed and prohibited);
   - risk tier;
   - acceptance criteria;
   - **stop conditions**.
2. **The implementer then runs end to end** without further approval stops:
   - discovery → `npm run engineering-path:classify` → an EP-01 plan (written **before** code, saved under `docs/plans/`);
   - RED tests → the smallest fix → GREEN → deliberate breakages (mutation check) → regression;
   - records → staged-diff review → commit.
3. **The implementer stops only at a stop condition**, for example:
   - a risk tier above the approved one;
   - another bounded context implicated beyond a narrow contract;
   - a business, domain, policy or data decision needed;
   - schema or data modification;
   - the root cause materially different from the report;
   - the scope growing beyond the bounded repair.

   **A stop is a result, not a failure.** Pilot 2 stopped once, when the tests exposed a second, deeper defect, and the Principal chose the read/write split.
4. **Nothing else changes:**
   - an implementation approval implies **no** production or deployment authority;
   - discovered work becomes a **backlog item**, not part of the change (pilot 2 created PBDIGIT-415).

**Pilot evidence:**

| | Pilot 1 (several stops) | Pilot 2 (one approval) |
|---|---|---|
| Risk tier | R2 | R2 |
| What the plan and tests found | the Skip-disabled case, the real Skip label, a test rendering bare keys | a second root cause behind the one-line fix |
| Principal round-trips | several | 1 justified stop |

## Calibration changes (EKS-72)

1. **Shorter guidance.** `classify` now prints `R2 (plan required (EP-01))` and `R3 (plan required (EP-01); human approval required)`. The repeated *"change contract not yet available (EKS-60)"* is gone. The JSON field `contract_mechanism_available: false` stays, as the machine-readable truth.
2. **The live frontend ballot is R2** (PKS rule in `pks/engineering-path/risk_rules.yaml`):
   - covered: `resources/js/Pages/Vote/CreateVotingPage.vue`, `Vote/components/**`, `Vote/Verify.vue`. These build the vote the voter submits; pilot 1 found the page at R1;
   - **classification only:** no ballot policy, eligibility or election semantics change;
   - **not escalated** (pinned by calibration): `DemoVote/**` (no real-election impact), `Dashboard.vue`, `BallotPreview.vue`, and the pages no controller renders;
   - effect across the repository: **5 files R1 → R2, none lowered.** Calibration is 74/74.

## Practical tips from the pilots

- **Assert the success path**, not only the absence of errors. A 500 has no session errors (`assertRedirect()` before `assertSessionHasNoErrors()`).
- **A structure-only assertion can pass on an empty result.** Make the test prove the data was actually used.
- **Frontend specs:** run with `--exclude '.claude/**'`, or vitest also collects copies from other sessions' worktrees.
- **Regression without stashing other people's work:** back up your own changed files, put the `HEAD` versions in place, run the suite, restore, and compare the *names* of failing tests, not just the counts.

**Traceability:** EKS-72 · Principal GO 2026-11-27 · pilots PBDIGIT-396 F-2 (`23fe25383`), PBDIGIT-384 (`61e4de59b`) · guides 02, 03.
