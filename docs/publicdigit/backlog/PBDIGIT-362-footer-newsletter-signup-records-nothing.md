# PBDIGIT-362: The footer's newsletter sign-up records nothing but reports success

**Status:** OPEN (created 2026-11-16) · **needs a Principal (product) decision** · **Context:** Newsletter / Communication (consent belongs to the backend, D-213); found in the frontend shell · **Kind:** misleading UI, consent risk · **Found by:** Session B, PBDIGIT-361 step 4 (L2)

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

## Traceability
PBDIGIT-361 (step 4, L2: the field now has a proper label) · D-210 · D-213 · baseline rule "no business decision in Vue".
