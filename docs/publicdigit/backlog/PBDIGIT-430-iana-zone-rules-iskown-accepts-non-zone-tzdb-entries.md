# PBDIGIT-430: `PhpIanaZoneRules::isKnown` may accept tzdb entries that are not zones

**Status:** `ACCEPTED for development and test (D-502, 2026-12-04, with conditions) and MERGED locally into election-flow-updated (2026-12-05, by the EKS session on the Principal's authorisation; not pushed, not deployed)` (previously: `IMPLEMENTED test-first on branch organisation/pbdigit430-iana-zone-known (Session O-430, 2026-12-04; RED 020291b21, GREEN c15539b53); awaiting acceptance; not merged`; before that: `implementation authorised (dev/test only, D-499); E-5 briefing authorised`; before that: DESIGNATED — EKS-118 P3-3 pilot task, D-471) · created 2026-11-29 by Session A · **Context:** Organisation (Calendar, PL-13 P2) · **Found by:** the independent validation of S-6e plan Rev 2 (S6EV-15), **outside S-6e's scope**.

## Observation (verified on PHP 8.5.11 with the system tzdb; on PHP 8.3 with its bundled tzdb these entries are not listed; the production runtime is open in PBDIGIT-440)
- On the local PHP 8.5.11 with the system tzdb, `\DateTimeZone::listIdentifiers(\DateTimeZone::ALL_WITH_BC)` lists `leapseconds` and `tzdata.zi`, which `new \DateTimeZone(...)` refuses.
- `PhpIanaZoneRules::isKnown` builds its known set from that list (`app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php:37`), so it would answer "known" for them.
- Consequence if confirmed: establishing such an id could pass the "known zone" check and later make `localDateOf` fail (`ZoneRulesUnusable`), so `today()` would answer `Unavailable` for that organisation.

## Next step (when authorised)
Verify on the project's runtime PHP and tzdb; if confirmed, a test-first fix in the P2 adapter (e.g. accept only ids `\DateTimeZone` constructs). Not part of S-6e (D-449).

**Traceability:** `docs/publicdigit/architecture/reviews/2026-11-29-pbdigit419-s6e-plan-rev2-independent-validation.md` S6EV-15 · PL-13 P2 (D-424).

## EKS-118 P3-3 designation (D-471, 2026-12-02)
- **Designated** as the real Organisation task of the EKS-118 CAP-03 Organisation Curation Pilot (`docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md`, prerequisite P3-3).
- **Implementer:** **Session O-430**, a fresh Claude Code implementation session commissioned for this story (not Session A, which wrote this story).
- **Reproduced** (2026-12-02, PHP 8.5.11, read-only probe): `\DateTimeZone::listIdentifiers(\DateTimeZone::ALL_WITH_BC)` lists 600 ids; `leapseconds` and `tzdata.zi` throw on `new \DateTimeZone(...)`. `isKnown` builds its known set from that list (`app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php`), so it would treat both as known zones.
- **Conditions (D-471):**
  1. bounded to this task and its necessary tests, verification and evidence;
  2. Session O-430 starts the **knowledge-needs log** (EKS-118 plan §7.1) **at the story's start, before consuming any Organisation briefing**;
  3. each logged need records the question, a timestamp, how it was answered, and whether that was before or after briefing consumption;
  4. **no Organisation briefing before G-2** is separately passed;
  5. **no implementation, package creation, briefing consumption, deployment or merge** is authorised by D-471;
  6. any material scope expansion needs separate review and authorisation.
- **Not yet done (by design):** the knowledge-needs log is created by Session O-430 when the story starts; nothing exists yet.


## Implementation (Session O-430, 2026-12-04; D-499, development and test only)
- **Verified** on the local PHP 8.5.11 with tzdb 2026.3 (the only runtime observable here; `composer.json` says `^8.3`, and there is no container definition): exactly `leapseconds` and `tzdata.zi` are listed and refused.
- **Correction to "Consequence" above:** the failure would not have been `ZoneRulesUnusable`. `isKnown` said true, so `localDateOf` threw the unnamed `DateInvalidTimeZoneException`, which escapes `today()` and the S-6e authority check (both handle only `ZoneRulesUnusable`). After the fix, such an id is `UnknownZone` at the establish step, and `ZoneRulesUnusable` (one warning) in `localDateOf`.
- **Fix:** known = listed ids that `\DateTimeZone` constructs (exact text kept). Plan `docs/plans/20261204-0635-pbdigit430-iana-zone-known-plan.md` (R1, EP-01-Light). Guide `developer_guide/organisation/06_pbdigit430_iana_zone_known.md`. Evidence `docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/`.
- **Not done (not authorised):** acceptance, merge, push, deployment.
