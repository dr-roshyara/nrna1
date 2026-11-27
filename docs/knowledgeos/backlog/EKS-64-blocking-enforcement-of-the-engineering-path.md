# EKS-64 — Blocking enforcement of the engineering path (Increment 4)

**Raised:** 2026-11-27 · **Source:** plan rev 2 §9 · Principal review §12, Increment 4
**Status:** BLOCKED: needs EKS-62, EKS-63, D-2 ("ZERO new hooks") and pilot evidence (EKS-61) · **Class:** governance enforcement

## The problem, in business terms

The path becomes truly mandatory only when an R2/R3 change without a valid, genuinely authorised, in-scope contract **cannot be merged**. Blocking before trust and evidence exist would either block legitimate work (false positives) or give false assurance (fabricated approvals).

## What is asked (once unblocked)

- Turn on `EKS_PATH_ENFORCE=1` in CI (merge gate), and optionally in pre-push.
- Verify approval through the EKS-62 channel.
- Test bypass and failure scenarios: tool crash blocks R3 and warns R2.

## Entry criteria

- [ ] EKS-62 decided and implemented.
- [ ] EKS-63 decided.
- [ ] Freeze exception and D-2 recorded (EKS-65).
- [ ] Pilot exit met: ≥ 10 contracted R2/R3 changes, false "contract required" rate < 5 %, zero authorisation claims in the output.
