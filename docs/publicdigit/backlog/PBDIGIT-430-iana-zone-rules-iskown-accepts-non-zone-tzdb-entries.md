# PBDIGIT-430: `PhpIanaZoneRules::isKnown` may accept tzdb entries that are not zones

**Status:** `OPEN — recorded only, not authorised` · created 2026-11-29 by Session A · **Context:** Organisation (Calendar, PL-13 P2) · **Found by:** the independent validation of S-6e plan Rev 2 (S6EV-15), **outside S-6e's scope**.

## Observation (not yet verified on the project's runtime PHP)
- On the local PHP 8.5.11 with the system tzdb, `\DateTimeZone::listIdentifiers(\DateTimeZone::ALL_WITH_BC)` lists `leapseconds` and `tzdata.zi`, which `new \DateTimeZone(...)` refuses.
- `PhpIanaZoneRules::isKnown` builds its known set from that list (`app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php:37`), so it would answer "known" for them.
- Consequence if confirmed: establishing such an id could pass the "known zone" check and later make `localDateOf` fail (`ZoneRulesUnusable`), so `today()` would answer `Unavailable` for that organisation.

## Next step (when authorised)
Verify on the project's runtime PHP and tzdb; if confirmed, a test-first fix in the P2 adapter (e.g. accept only ids `\DateTimeZone` constructs). Not part of S-6e (D-449).

**Traceability:** `docs/publicdigit/architecture/reviews/2026-11-29-pbdigit419-s6e-plan-rev2-independent-validation.md` S6EV-15 · PL-13 P2 (D-424).
