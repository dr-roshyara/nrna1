# PBDIGIT-423: Claim redemption — production readiness: response timing and the throttle's client key behind a proxy

**Status:** PROPOSED · not analysed; not authorised (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-27 by Session A, from the S-6d review's observations S6d-14 and S6d-15) · `NOT_ANALYSED` · **Not authorised.** · **Contexts:** Identity (I-3 redemption), Platform/HTTP (global middleware, deployment) · **Kind:** story (production-readiness input for D-327 C-1 and C-3)

## What was observed
1. **Timing (S6d-14).** The global middleware `app/Http/Middleware/TrackPerformance.php` adds an `X-Response-Time` header to every response. Redemption refusals take different paths: malformed, throttled and "not redeemable" return early, while refusals of an existing code write audit rows. In principle the timing can therefore separate classes of refusal, which weakens PI-8 (one neutral message). The practical risk is low: a code carries about 100 bits, and the timing only helps someone who already holds a code.
2. **Client key behind a proxy (S6d-15).** The redemption throttle keys clients by request IP (`RedeemClaimController`, `PostgresRedemptionThrottle`). `TrustProxies` trusts only configured proxies. If production sits behind a reverse proxy and `TRUSTED_PROXIES` is unset, every user shares one client key, so 10 failures in 900 s (provisional values, C-1) would block redemption for everyone — a cheap denial of service.

## Why it matters
I-3 is accepted for development and test only (D-327). Its production conditions C-1 (throttle values) and C-3 (PI-17b, the security assessment) are open. Both observations are inputs to them; neither is an S-6d defect.

## Scope (to be planned)
- Decide whether `X-Response-Time` is emitted in production at all, or at least not on Identity's redemption routes; or make refusal paths take uniform time.
- A deployment requirement and check that `TRUSTED_PROXIES` is set behind a proxy; consider a per-code-only fallback when the client key is not trustworthy.
- Record both in the C-1 / C-3 evidence before any production opening of the redemption page.

## Not in scope
- Opening the redemption page in production (needs its own Principal decision).

**Traceability:** S-6d review `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit419-s6d-independent-implementation-review.md` (S6d-14, S6d-15) · D-244, D-327 (C-1, C-3) · I-TDD-02 §12, §14 (PI-8, INV-ID-9) · PBDIGIT-419.
