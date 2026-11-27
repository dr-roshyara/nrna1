# 07. S-6d: the page where a person redeems a claim code

**Story:** `PBDIGIT-419` slice S-6d · **Status:** **ACCEPTED for development and test (D-435)**, merged `58a0aee18` and verified on the main tree (evidence 16), after the independent review (ACCEPT WITH CHANGES) and its fixes; one neutral refusal message (§15.3) and the three §15.4 deviations (§15.9) are the accepted design; development and test only · **Plan:** `docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md` §8 and §15 (authorised by **D-429**) · **Decisions:** D-148, D-244, D-327 (I-3 dev/test only), D-429, D-430, D-434, D-435; I-3's PI-8 (one neutral refusal message).

## Purpose (business)
When a new party or association is founded, its **founding registrar** receives a one-time code (founding step 6, S-6c-1). Members and office-holders receive ordinary claim codes (I-2). **This page is where a signed-in person types such a code**, so their account becomes "R of O": the person behind reference R in organisation O (I-3).

**The link grants nothing by itself** (I-3, D-148). What the registrar may do comes from the organisation's recorded founding decision, not from having redeemed a code. The page says so in plain words.

With S-6c-1 and S-6d together, the minimum journey's A-2 is met for the synthetic pilot: the founding registrar's account is linked to R of O. **End-to-end evidence** (founding step 6 delivering the code, then this page redeeming it) is S-6c-2a (D-436): `tests/Feature/Contexts/Platform/FoundingStep6EndToEndTest.php`, `test_the_founding_registrar_redeems_the_delivered_code_on_the_redemption_page_and_r_is_bound_to_their_person`. This page's own tests issue the bootstrap claim directly. What the linked account may then do depends on the recorded founding decision (D-148) and I-4, not on the link.

## What works now and what doesn't
| | Status |
|---|---|
| `GET /identity/claims/redeem` shows the page; `POST` redeems an ordinary or a bootstrap code | **implemented and tested** (PostgreSQL harness) |
| Every refusal (wrong, malformed, expired, used, throttled) gives the **same** message | **tested** (PI-8) |
| Closed outside `local`/`testing`, and when switched off: a GET answers 404 (guests included) and the route does nothing for any method | **tested** (feature + architecture, planted faults) |
| English, German, Nepali | **implemented and tested** (same keys) |
| Telling the person which organisation they are now linked to | **not shown** (deliberately; the outcome's id stays on the server) |
| Production | **prohibited** (I-3's production conditions C-1 … C-3 are open, D-327) |

## Where it fits (Identity, hexagonal)
| Layer | Element | Role |
|---|---|---|
| Application (unchanged) | `RedeemClaim`, `RedeemClaimCommand`, `RedemptionOutcome`, `RedemptionRefusal::publicMessage()` | I-3, accepted (D-327). S-6d adds **nothing** here |
| Infrastructure/Http | `RedeemClaimController` | `show()` renders `Identity/RedeemClaim`; `store()` builds `RedeemClaimCommand(typed code, client key = request IP)` and maps the outcome |
| Infrastructure/Http | `RedemptionEntryPermitted` | the lock: open only in `local`/`testing` **and** when `identity.redemption_entry.enabled` is on |
| Infrastructure/Http | `RequireRedemptionEntry` | the lock as route middleware, placed **before** `auth`: on a closed page a GET is a 404, guests included, and nothing is ever redeemed |
| Infrastructure/Http | `routes.php` | loaded by `IdentityServiceProvider::boot` (`loadRoutesFrom`, route:cache compatible) |
| Configuration | `config/identity.php` → `redemption_entry.enabled` (`IDENTITY_REDEMPTION_ENTRY_ENABLED`, default false) | the switch |
| Frontend | `resources/js/Pages/Identity/RedeemClaim.vue` + `resources/js/locales/pages/identity-redeem/{en,de,np}.json` (registered in `i18n.js`) | the page |

## How it works
```php
// routes.php
Route::middleware(['web', RequireRedemptionEntry::class, 'auth', 'verified'])->prefix('identity/claims')->group(static function (): void {
    Route::get('/redeem', [RedeemClaimController::class, 'show'])->name('identity.claims.redeem');
    Route::post('/redeem', [RedeemClaimController::class, 'store'])->name('identity.claims.redeem.store');
});
```
- **Order matters.** `web` (session, CSRF) → the lock → `auth` (guest → sign-in) → `verified` (unverified e-mail → the verification notice). Conditions about the person's **own** account are handled before any code is looked at, and say nothing about any code.
- **`store()` maps the outcome to exactly three answers:**
  - `bound` / `already-bound` → redirect to the page with the flash `success = 'redeemed'`;
  - any refusal → redirect with `errors.code = RedemptionRefusal::publicMessage()`, the same text for every reason;
  - `IdentityUnavailable` → redirect with `errors.unavailable` (fail closed: nothing was decided), and a **content-free report**: a fresh `IdentityUnavailable` with a fixed message, never the caught one (its previous `QueryException` carries query bindings, among them the code's hash).
- **The code is read from the request body only** (`$request->request->get('code')`), never with `input()`, which also reads the query string: a code in a URL would reach access logs and the session's previous URL.
- **The typed code is never kept.** There is no `$request->validate()` (it would flash the old input), no `withInput()`, no session write, no log. `tests/Architecture/IdentityRedeemEntryTest.php` forbids each of these in the controller (and proves each pattern catches its case). A typed string longer than 128 characters is cut before it reaches `RedeemClaim`; it cannot be a code, and it still counts against the throttle.
- **The page never shows the server's text.** For any `errors.code` it shows its own translated neutral message (`refused`), so no reason can leak even if the backend changed. It uses the canonical `Card`, `Input` and `Button`, semantic tokens only, `autocomplete="one-time-code"`, and resets the field when the request finishes.

## Design decisions
- **One neutral message (PI-8), not "wrong / expired / used".** Plan §8's wording asked for "plain words" naming the failure *without revealing whether a code exists*. Those two goals conflict: "expired" or "used" reveals that a code exists. I-3's accepted design wins. The disagreement is recorded in plan §15.3 for the Principal. For a political party this matters: nobody can probe which codes belong to a registrar or an office-holder.
- **404, not 403, when closed.** A 403 would confirm the page exists. The lock does not hide the route completely: the CSRF check runs first (a POST without a valid token gets 419 outside `testing`), and other methods get 405, because the routes are always registered (route:cache). Hiding it fully would need conditional route registration; for a development/test lock that is not worth it. **The guarantee is that a closed route does nothing.**
- **No organisation named on success.** The person learns that the link succeeded, nothing else; which organisations they belong to is their own bindings' question (I-4, Platform's selection).

## How to use / extend
- **Link to it** with `route('identity.claims.redeem')`, for example from a future invitation e-mail or the registrar's instructions. Never put a code in a URL.
- **Do not add per-reason messages.** If a person needs help, the message already tells them to ask whoever gave them the code.
- **A production opening** needs I-3's production conditions (C-1 throttle values, C-2 load evidence, C-3 PI-17b) and a Principal decision. Then only `RedemptionEntryPermitted` changes, and its architecture test with it.

## Administrator instructions (development and test only)
1. In the environment's settings (never in production): `APP_ENV=local` (or `testing`) and `IDENTITY_REDEMPTION_ENTRY_ENABLED=true`. For the founding registrar's code, S-6c-1's settings too (`IDENTITY_BOOTSTRAP_CLAIMS_ENABLED`, `PLATFORM_SYNTHETIC_PILOTS`, `PLATFORM_DEV_REGISTRAR_CODE_DELIVERY`).
2. Clear the cached configuration and routes if they are cached (`php artisan config:clear`, `php artisan route:clear`).
3. Hand the synthetic registrar their code from `<code directory>/<organisation uuid>.txt` (see platform guide 16). They sign in with a **verified** account and open `/identity/claims/redeem`.
4. **What the registrar sees:**
   - on success: "Your code was redeemed. Your account is now linked to your place in the organisation's records." The code cannot be used again;
   - on any failure: one message asking them to check the code and, if it still fails, to ask for a new one. Several failures in a short time block further attempts for a while (`identity.redemption_throttle.*`), with the **same** message. Issue a new code only through the proper channel (a deliberate reissue revokes the old code).
5. **If the page answers 404:** the environment is not `local`/`testing`, or the switch is off. That is the lock working.
6. **Behind a reverse proxy, set `TRUSTED_PROXIES`.** The throttle counts failures per client IP. Without trusted proxies every person appears with the proxy's address, so a few failures would block redemption for everyone. Production readiness of this (and of the `X-Response-Time` header) is tracked in **PBDIGIT-423**.

## Testing
- **PostgreSQL** (isolated harness): `tests/Feature/Contexts/Identity/RedeemClaimHttpTest.php` (15 tests):
  - a guest is sent to sign-in (exactly `route('login')`);
  - a closed page is a 404 for guests too, not a sign-in redirect; the lock runs before `auth` and `verified` in the effective middleware order;
  - the page renders; `web`, `auth` and `verified` are on both routes;
  - a bootstrap code binds R **to the registrar's own Person** and sets the permanent marker; an ordinary code binds to the redeemer and not to anyone else;
  - the same account presenting its redeemed code again gets success and nothing new (`already-bound`);
  - wrong, malformed, expired and used codes give the same message and bind nothing; throttled gives the same message, and a valid code is then not redeemed;
  - a code sent in the query string is ignored;
  - Identity unavailable → "try again later", nothing kept, exactly one content-free report;
  - the typed code — typed and normalised form — is not in the session after a refusal, a success or an outage;
  - switched off → 404; production → 404 (the POST carries a valid CSRF token, so it is the lock that answers).
  ```
  MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534… MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Identity/RedeemClaimHttpTest.php
  ```
- **Architecture:** `tests/Architecture/IdentityRedeemEntryTest.php` (3 tests): the lock opens only in `local`/`testing` with the switch on; the controller uses `RedeemClaim` and never `DB::`, an Identity table, a Postgres store, a log, a flash, `withInput`, validation, the session, `->with('code'…)`, `input()` or `query()`; each forbidden pattern is proven to catch its case.
- **Vue:** `resources/js/Pages/Identity/RedeemClaim.spec.js` (10 tests): one `h1`; a labelled one-time-code field; posts through Inertia to the named route; its own neutral message in `role="alert"`, never the server text; "try again later"; success without an organisation name; focus moves to the success message; no `<main>` of its own (the layout has it); busy state; the same keys in `en`, `de`, `np`; semantic tokens and canonical components. Also `tests/js/Architecture/ThemeTokens.spec.js`, which caught three undefined `danger-*` shades in a first draft (fixed by using `Card variant="danger"`).
- **Planted faults, each caught and restored:** Q1, the lock ignores the environment; Q2, the page shows the server's text; Q3, the controller returns the refusal reason; after the review: R1, the lock moved after `auth`; R2, the code read with `input()`; R3, the caught exception reported with its content; R4, the success message not focusable.
- **Evidence:** `docs/publicdigit/identity/evidence/2026-11-27-pbdigit419-s6d/`.

## Pitfalls
- **Never use `$request->validate()` or `withInput()` here.** Both would put the typed code into the session.
- **Never read the code with `$request->input()`;** it also reads the query string.
- **`Exceptions::assertReported(Closure)` matches only when the closure's parameter type is exactly the reported class** (a `\Throwable` parameter never matches). The test checks `Exceptions::reported()` directly instead.
- **The German wording ("Registerführer:in der Gründung") needs a native speaker's confirmation before any production use** (review S6d-11).
- **Never render `form.errors.code` directly** in the page; render the page's own `refused` text.
- **Never move the lock after `auth`:** a closed page would then redirect guests to sign-in, which reveals that it exists.
- **Outside `testing`, the CSRF check is live** (`VerifyCsrfToken` skips it only in unit tests): a test that switches the environment must send a token.

**Traceability:** PBDIGIT-419 S-6d · D-148, D-244, D-327, D-429, D-430, D-434 · I-TDD-02 §12, §14 (PI-8, INV-ID-9) · plan §8, §15.
