# PBDIGIT-430 — `PhpIanaZoneRules::isKnown` accepts only constructible zone ids (EP-01-Light plan)

**Status:** IMPLEMENTED (awaiting acceptance; not merged) · **Implementer:** Session O-430 · **Worktree/branch:** `../nrna1-pbdigit430` · `organisation/pbdigit430-iana-zone-known`
**Authority:** D-499 (1) (dev/test only; D-471 conditions 1–3 and 6) and its 2026-12-04 annotation. **Not authorised:** merge, push, deployment, production.

Engineering briefing: 4ce54c9348a24f35a44103536981a3a2 (briefing, exit 0; scope: --package docs/knowledge/portal/packages/organisation.yaml --path app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php --task "PBDIGIT-430: isKnown must accept only zone ids that \DateTimeZone constructs"); EKS-118 E-5 Step 2, run after the needs log was committed (`475c2adc0`). Saved unchanged in `docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/01-briefing.md`.

## Objective
`isKnown` answers true only for ids that are (a) listed by the installed tzdb, exactly as written, and (b) constructible by `\DateTimeZone`. Today it also accepts `leapseconds` and `tzdata.zi`.

## Background
- Story `docs/publicdigit/backlog/PBDIGIT-430-…md`. Reproduced on PHP 8.5.11 with tzdb 2026.3: 600 ids listed, and exactly those two throw `DateInvalidTimeZoneException`.
- **Real consequence (needs log #6):** a stored non-zone id passes `PhpIanaZoneRules.php:44`; then `:50` throws `DateInvalidTimeZoneException`. That is not `ZoneRulesUnusable`, so it escapes `OrganisationCalendarQuery` (which catches only `ZoneRulesUnusable`) and the D-452 authority check. The story's line "would make `localDateOf` fail (`ZoneRulesUnusable`)" understates this.

## Scope
- `app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php` (`isKnown` only; docblock line).
- `tests/Unit/Contexts/Organisation/Calendar/Infrastructure/PhpIanaZoneRulesTest.php` (new tests).
- Evidence, developer guide `developer_guide/organisation/06_…` + index row, story status.
- **Out of scope:** the port contract (unchanged), `ZoneId`, the handlers, the query, other tzdb sources.

## Risk tier
`npm run engineering-path:classify` → **R1 (EP-01-Light)**. The adapter is R1; the test, guide, index and story are R0. Evidence: `10-risk-tier-classification.txt`.

## Design decisions
1. **Intersection, not construction alone:** known = listed ids ∩ ids that construct. Construction is case-insensitive (`europe/berlin` constructs), and the exact-text rule binds (`PhpIanaZoneRulesTest.php:44`).
2. **No hard-coded names:** non-zone entries are found by trying to construct them, so other tzdb sources' oddities are covered too.
3. **Memoised per instance**, as now (one construction pass for the ~600 ids).
4. `isKnown` stays silent (R2-3). Catching the construction failure is a classification, not an operational fault.
5. `Etc/GMT+12` must stay known (D-452 Q-E2; from the briefing), so the RED/GREEN test asserts it.
6. `localDateOf` for a non-zone id becomes the named `ZoneRulesUnusable` with one warning (through the existing guard at `:44`). This is consistent with D-452 D-S2 (a) and R2-3. No change elsewhere.

## Task checklist
- [x] Needs log committed before the briefing (`475c2adc0`); briefing saved (`e98923c9d`)
- [x] Risk tier; baseline unit run (162 OK)
- [x] RED `020291b21`: `leapseconds`/`tzdata.zi` reported as known; `localDateOf` throws the unnamed `DateInvalidTimeZoneException` (`12-red.txt`)
- [x] GREEN `c15539b53`: smallest fix in `isKnown`; adapter 9 OK, Organisation unit 164 OK (`13-green.txt`)
- [x] Calendar PostgreSQL 43 OK (`14`); Architecture identical before/after, 0 failures, the 72 DB errors are the known no-database baseline; 11 Organisation guards OK (`15`) — `cecb2abc8`
- [x] `02-briefing-use.md`; developer guide 06 + index; story status; session log, CONTEXT-publicdigit

## Progress
See the checklist above and the evidence folder.

## Risks
- These tests depend on the platform tzdb: on a build that does not list `leapseconds`, the RED assertion for it would hold trivially. The test therefore checks the invariant over the whole listing (every listed id the adapter calls known must construct), plus the named ids where the platform lists them.

## Open questions
- Is the local PHP 8.5.11 CLI "the project's runtime PHP"? There is no Dockerfile; `composer.json` says `^8.3`. Recorded, not resolved (needs log #2).

## Next actions
Acceptance and merge are separate acts (D-499 (4)); E-6 evaluates the briefing separately.
