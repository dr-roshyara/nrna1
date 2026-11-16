# PBDIGIT-362: The footer's newsletter sign-up records nothing but reports success

**Status:** **DONE (2026-11-16): option A implemented** (the Principal: "A, continue") · history: OPEN, needed a Principal (product) decision · **Context:** Newsletter / Communication (consent belongs to the backend, D-213); found in the frontend shell · **Kind:** misleading UI, consent risk · **Found by:** Session B, PBDIGIT-361 step 4 (L2)

## Finding (verified in code)
- **Where:** `Components/Jetstream/PublicDigitFooter.vue`, on most pages, and `Components/Jetstream/NrnaFooter.vue` both show a newsletter e-mail field with a "sign up" button.
- **What it does:** `subscribeNewsletter()` checks the e-mail format, then calls `alert($t('footer.newsletter_success'))` and clears the field.
- **What it doesn't do:** **no request is sent**. No subscription and no consent is recorded anywhere.

## Why it matters
- **Users are told they subscribed when they didn't.**
- **Consent:** for a newsletter, consent and audience are decided and recorded by the backend (D-213, M-TDD-01 rev 4 / D-210). The frontend must never imply that consent was given or recorded.
- **Also:** a blocking browser `alert()` (cf. H9).

## Options (Principal decides)
- **A. (Recommended) Remove the sign-up form from both footers** until the Newsletter context publishes a sign-up contract. Keep the descriptive text only, or link to an existing information page.
- **B.** Keep the field, but replace the success message with "Newsletter sign-up is not available yet" (honest, but an unusable control).
- **C.** Build a real sign-up. That needs the backend Newsletter contract (consent, double opt-in, audience) first; not frontend-only.

## Out of scope for Session B without a decision
Any backend endpoint or consent handling; that belongs to the Newsletter context.

## Resolution (2026-11-16, option A)
- **The forms are removed** (e-mail field, button, `subscribeNewsletter`, `isValidEmail`, `newsletterEmail`) from `Components/Jetstream/PublicDigitFooter.vue` and `Components/Jetstream/NrnaFooter.vue`. The "Newsletter" heading and description text are kept.
- **Also removed:**
  - `NrnaFooter`'s `console.log('Subscribing email:', …)`, which wrote the visitor's e-mail address to the console;
  - the two blocking `alert()`s;
  - the label key `footer.newsletter_email_label` added in PBDIGIT-361 step 4, since its field is gone.
- **Test-first:** `Components/Jetstream/PublicDigitFooter.spec.js` (4 tests over both footers: no e-mail field or sign-up button; no sign-up method). RED 4/4, then GREEN.
- **Regression:** suite 329 pass / 4 fail (Election baseline) / 3 skipped; design check 91; build succeeds.
- **Not touched:** the unused copy `Components/Header/PublicDigitFooter.vue` (0 importers), which is for the clean-up step (PBDIGIT-361 step 7).
- **A real sign-up** waits for the Newsletter context's contract (consent, double opt-in).

## Traceability
PBDIGIT-361 (step 4, L2: the field now has a proper label) · D-210 · D-213 · baseline rule "no business decision in Vue".
