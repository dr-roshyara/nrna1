# PBDIGIT-440: the project's runtime PHP version and tzdb source are not defined

**Status:** OPEN (not scheduled) · created 2026-12-04 by Session O-430 · **Context:** Platform / operations (it affects the Organisation calendar, PL-13 P2) · **Found by:** PBDIGIT-430 (needs log #2) and its independent review (`docs/publicdigit/architecture/reviews/2026-12-04-pbdigit430-independent-implementation-review.md`, "Runtime compatibility"), **outside PBDIGIT-430's scope**.

## Observation (facts)
- The repository has no container or deployment definition that names the PHP version or the tzdb source used in production.
- `composer.json:11` requires `"php": "^8.3"`. The installed dependencies' generated `vendor/composer/platform_check.php` (not tracked in git) requires **PHP ≥ 8.4.1**, so the declared floor is lower than the real one.
- Which tzdb is used depends on the build: PHP's bundled copy (8.3.36 in the image: 598 ids, no non-zone entries) or the system copy (local 8.5.11, Fedora: 600 ids, including `leapseconds` and `tzdata.zi`). The organisation calendar's answers, `today()` and the D-452 authority day, depend on that tzdb and its version.

## Question for a decision (not yet raised)
1. Which PHP version and which tzdb source does production run on, and where is that recorded?
2. Should `composer.json` declare the real floor (`^8.4.1` or the `config.platform` setting)?
3. Should a tzdb upgrade be an operational event (its version is already logged in the `ZoneRulesUnusable` warning)?

## Not in scope
Any change to the zone rules adapter; PBDIGIT-430 already handles both tzdb sources correctly.
