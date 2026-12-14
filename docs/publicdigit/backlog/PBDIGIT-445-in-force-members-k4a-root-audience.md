# PBDIGIT-445: in-force members — MEM-12 M-1 and Organisation's K-4a interim root audience

**Status:** DONE · closed for development and test (D-546): M-1 (D-537, D-538), K-4a.1 … K-4a.3 (D-540 … D-545), merged locally *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

- **Status:** PLAN APPROVED (D-536). **All slices done and merged locally: M-1 (D-537, D-538), K-4a.1 (D-540, D-541), K-4a.2 (D-543, D-544); K-4a.3 close-out (D-545).** Development and test only; not pushed. **CLOSED for development and test (D-546, 2026-12-10)**, after the close-out review (ACCEPT WITH CONDITIONS, wording fixed). A-9 is evidenced in part: open are the PBDIGIT-398 guard and S-7's consumer clause.
- **Plan:** `docs/plans/20261209-0832-in-force-members-k4-root-audience-plan.md` Rev 2.2.
- **Owner:** Session A (the minimum capability: founded organisation → import (S-5, done) → **in-force members** → Newsletter R1 → root Forum).

## Business
One authoritative read: the organisation's members on a given day, with their standing. It is the only audience source for Newsletter R1 and the root Forum (D-161). It delivers acceptance criterion A-9 (MEM-12 + K-4, D-491) in K-4's interim root-only form (D-354).

## Slices
| Slice | Content | Tier | GO |
|---|---|---|---|
| M-1 | MEM-12's approved tests-only slice (its plan Rev 2.4 §9, §11) | R0 | **given 2026-12-09; implemented on branch `membership/pbdigit445-m1-tests`; review ACCEPT WITH CONDITIONS; docs fix-up M-1b; ACCEPTED (D-537), limits M1R-3 … M1R-6; merged locally into `election-flow-updated` (D-538, fast-forward to `78418c0c0`)** |
| K-4a.1 | the port, the adapter (`Infrastructure/Audience/MembershipCoverageAdapter.php`); `referencesCarried` in the port and all 7 implementers; the guard edits Q-A (b) and Q-B; the Q-3 listing | R2 | **given (D-539)**, with four port-owned types added; **implemented on branch `organisation/pbdigit445-k4a1`; review ACCEPT WITH CONDITIONS; fix-up K-4a.1b; ACCEPTED (D-540), limits K41R-5 … K41R-7; merged locally into `election-flow-updated` (D-541, fast-forward to `e66666c76`)** |
| K-4a.2 | `Application/Published/MembersOfScopeAsAt`: the root check, `localDateAt(τ)`, chunking at one τ, refusals, propagation; the INV-K inventory; the S4 contract; PostgreSQL end to end with a pinned τ | R2 | **given (D-542)**, with two published types added; **implemented on branch `organisation/pbdigit445-k4a2`; review ACCEPT WITH CONDITIONS; fix-up K-4a.2b; ACCEPTED (D-543); merged locally into `election-flow-updated` (D-544, fast-forward to `02c7ae6a4`)** |
| K-4a.3 | guide 14, evidence, the five-context regression, close-out | R1/R2 | **given (D-545); close-out done; reviewed; closed (D-546)** |

## Decided (D-536)
- **Q-1 (a):** keys from person records carrying R.
- **Q-2:** confirmed.
- **Q-3:** the 7 types listed.
- **Q-A (b):** the allowlist plus the string ban.
- **Q-B:** a listing of R is not matching.
- **Q-C:** coverage `[from, to)` contains `localDateAt(τ)`.
- **Q-5, Q-6, Q-8:** yes.

## Not in scope
- units and `BelongingWithAncestorsAsAt` (S4, PBDIGIT-403);
- K-7 and the choice of τ (S-7);
- contacts; Newsletter; Forum;
- PBDIGIT-398's full guard; PBDIGIT-444.

## Traceability
D-533 … D-536; D-491; D-490; D-354; D-210 (M-TDD-01 rev 4); D-161; reviews `5919b880f`, `65fb0abdc`, `3e2a30843`.
