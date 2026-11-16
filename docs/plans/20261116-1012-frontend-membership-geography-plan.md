# Frontend for Membership and Reference Geography: contract-first (PBDIGIT-365 and follow-ups)

| | |
|---|---|
| **Status** | **APPROVED by the Principal 2026-11-16** (plan mode; "Contract-first", "Build the page"; F0 placement "A — Approved") |
| **Session** | B (frontend only), branch `election-flow-updated`. Session A's working tree and uncommitted S2-6a work are not touched |
| **Origin** | Plan-mode draft `.claude/plans/flickering-dazzling-pike.md` (runtime file, not committed); this file is the governed copy (ES-004.2) |

## Objective
Build the frontend for what Session A built, the S2 Membership lifecycle (PBDIGIT-354) and Reference Geography (G-0 to G-8), **only on accepted contracts**. Meanwhile, fix frontend defects in the same areas.

## Background (verified 2026-11-16 @ `94f1fd024`)
- **The S2 Membership ledger has no route, controller, Inertia page or read contract.** Every act fails closed until Governance S3 (authority); scheduling also waits for Organisation S4 (calendar).
- **Reference Geography:** only the M1 explorer is reachable, and it already has its UI. The write side waits on P-1 to P-3. The read-model data `lookup`, `publicationsSince` and `approvalStatus` has no route. **The M1 routes already accept `?date=`.**
- **The accepted frontend baseline says "No contract, no screen"**, and legacy membership pages are not to be extended into the new model.

## Scope
- **In:**
  - F0 consumer request;
  - F1 frontend defects: the `v-html` pagination fix, the missing page `Organisations/Members/Geo/Show`, the voter import translations, and the backend-defect handover;
  - F2–F4, gated.
- **Out:**
  - any backend change;
  - Reference Geography write UI;
  - Forum and Newsletter (F5: discovery only, on request);
  - retiring legacy pages without approval.

## Design decisions
- **Contract-first** (Principal, 2026-11-16).
- **Build the missing `Members/Geo/Show` page** on the existing route and PUT action (Principal).
- **One consolidated consumer document** in `docs/publicdigit/architecture/reviews/` (Principal: "A — Approved"). The placement tool knows only the product roots; `--domain=membership` and `--domain=reference-geography` exit 1, "unknown domain".
- **Page URLs arrive as props, as in M1;** writes use `useForm`, reads use `router.get`.

## Task checklist
- [x] **F0:** consumer requirements, handover, PBDIGIT-365, guide 02, this plan
- [x] **F1-2:** `Participants/Index.vue` pagination without `v-html` (security, S-1). **PBDIGIT-366 DONE** 2026-11-16
- [ ] **F1-1:** `Pages/Organisations/Members/Geo/Show.vue` (missing page)
- [x] **F1-3:** PBDIGIT-364 voter import keys (de/np). **Step 1 DONE** 2026-11-16 (PBDIGIT-364 stays OPEN for 6 folders)
- [ ] **F1-4:** handover of `MemberController@suspend/@archive` (`manageMembers` is undefined) and guide 37's out-of-date status line
- [ ] **F2:** `types/membership.ts`, membership locales, `Components/Membership/*`. **Gate:** accepted contract and merged routes
- [ ] **F3:** M-S1, M-S2, M-S3 screens. **Gates** per screen (requirements §3)
- [x] **F4:** (PBDIGIT-370) F4.1–F4.4 **DONE** 2026-11-16 (implementation; Principal acceptance pending). G-M2 search, date picker, history, approval status. **Gate:** Session A's GET routes (the date picker has none; Q-F7)
- [ ] **F5:** Forum and Newsletter, discovery only

## Progress
- 2026-11-16: plan approved; **F0 done** (documentation only, `dfaa10f2c`). The Principal approved F1-2 only.
- 2026-11-16: **F1-2 done** (PBDIGIT-366).
  - **Tests:** RED 6 → GREEN 6; the deliberate bug was caught by 3 tests.
  - **Checks:** suite 358 / 4 baseline; design check 91; build succeeds; Firefox at 768/1280 px correct.
  - **Found:** an old 375 px overflow, 3 more pages with the same pattern, and other `v-html` uses (PBDIGIT-366). Waiting for "continue" before F1-1.

- 2026-11-16: **New Principal priority: "Address → Committee → Invite a person as a member".** It takes precedence over F1-1, F1-3 and F1-4, which remain open and unchanged.
  - The discovery step is done (PBDIGIT-367; assessment `docs/publicdigit/architecture/reviews/2026-11-16-frontend-integration-assessment-address-committee-invitation.md`).
  - **Finding:** all three need backend slices that haven't started (Organisation S4, Governance S3, Identity I-4). D-80 conflicts with F1-1's purpose, so **F1-1 is paused, pending Principal decision P-0.**
  - Backend security findings handed over (PBDIGIT-368).

- 2026-11-16: **Principal decisions P-0 A (F1-1 paused), P-10 A, P-14 A.**
  - **Readiness re-check:** every journey capability is blocked (S4, S3, I-4, G-M2 scheduling); S2-6a has no frontend consumer.
  - **No implementation slice started** (P-14).
  - **PBDIGIT-368** gains S-8 and the frontend exposure details.

- 2026-11-16: F1-3 done (`13bbd2f54`).
  - **Readiness check 3 at `333dc509f`:** G-M2 approved (D-263 … D-265), with its HTTP layer in progress at Session A. Address, committee, invitation and admission are still blocked (S4, S3, I-4).
  - **F4's gate is now concrete:** Session A's committed G-M2 routes and handover (checklist in the handover §5).

- 2026-11-16: **New instruction: the journey J0–J5** (address → units → committees → invitation → admission), each step gated by a committed Session A handover.
  - **J0 done:** nothing ready (no Organisation, Governance S3 or Identity HTTP).
  - **J1 request** in the handover §7.
  - **F4.2–F4.4 paused** until explicitly authorised.
- 2026-11-16: F4.2–F4.4 re-authorised and **done** (PBDIGIT-370; `99d70312a`, `d1f7f6778`, `1825a7c94`).
- 2026-11-16: **New priority: the Softrew workflow** (PBDIGIT-372). Discovery done (`7991492fd`): Softrew is empty, everything that works is legacy, nothing in the new model is reachable. **Blocked on Principal decisions S-1 … S-3.** Handover §8 to Session A.
- 2026-11-16: **Principal:** S-1 B (wait), S-3 C; S-2 open.
  - **Readiness audit done** (PBDIGIT-375): Geography re-verified; nothing else ready; Forum and Newsletter wait for S3 and S4 (consistent with Session A's PBDIGIT-373).
  - **Toolchain finding:** PBDIGIT-376.
- 2026-11-16: **PBDIGIT-376 DONE** (Principal approval via the accepted recommendation). Type check and lint run again; `npm run quality:ratchet` gates new errors (baseline 35 / 1,582). No new-model contract was ready, so no feature step.
- 2026-11-16: **PBDIGIT-376 strengthened:** fingerprint ratchet (same-count replacement caught), fail-safes, config parity verified. **CI runs no frontend check: PBDIGIT-377** (proposal). D-269 (Governance S3-1 in parallel) is recorded, but no Governance code or contract exists yet.
- 2026-11-16: **PBDIGIT-378 readiness done:** root-unit decision **C now, then B**; four Softrew governance screens designed (not built); citations corrected (D-144 committee ↔ unit, D-142 units; "one unit" is an inference). **PBDIGIT-377 approved (A)**: the next step.
- 2026-11-16: **PBDIGIT-377 DONE:** `.github/workflows/frontend-quality.yml` (ratchet, strict design check, build, integrity), locally validated. No GitHub run yet; merge-blocking needs branch protection (administrator).

## Risks
- **Contracts may arrive late** (S3/S4 gates). F1 keeps the frontend useful meanwhile.
- **Guessing shapes before acceptance** would create a second contract. Never write types before acceptance.
- **Undefined colour shades (PBDIGIT-363)** affect any new error box until decided.

## Open questions
Q-F1 … Q-F8 in the requirements document §6.

## Next actions
1. **Principal decisions S-1 … S-3** (Softrew; PBDIGIT-372). With S-1 = C: modernise the legacy apply → approve screens test-first.
2. Session A: the Softrew backend needs (handover §8), S4 → S3 → I-4 / admission.
3. Still open and authorised: F1-4 (handover only).

## Traceability
PBDIGIT-365 · PBDIGIT-354 · PBDIGIT-355 · PBDIGIT-361/363/364 · frontend baseline §4/§5 · guide `developer_guide/frontend/02`.
