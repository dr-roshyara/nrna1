# 38: G-M2 read routes: search, publication history, approval status, a place's publications (PBDIGIT-369; D-263 … D-265)

**Status:** implemented and tested 2026-11-16 (development). **Not Principal-accepted.** It reads whatever is published: production data is still blocked by P-1, P-3 and PBDIGIT-359.
**Contract proposal:** `docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-g-m2-read-contract-proposal.md`. **Consumer:** Session B (PBDIGIT-365).

## What it does

Signed-in users (D-265) can, for the official atlas as known at one publication position:
- **search** a place by name or code. **A suggestion only: it never places anyone** (D-79);
- see the **publication history**, page by page;
- open **one publication** with its D-90 approval status and history;
- see **a place's own publications** on its page, with their approval status.

## Where it lives (owner: Reference Geography)

| Layer | Path | Role |
|---|---|---|
| Published contract | `app/Contexts/ReferenceGeography/Application/Published/GeographyReadModel.php` | **new:** `publicationsConcerning(unitId, knowledge, limit 1..100)` (D-264); existing `lookup`, `publicationsSince`, `approvalStatus` |
| Use case | `…/Application/PublishedGeography.php` | validates; maps changes to `PublicationEntry` exactly as the feed does |
| Port and adapter | `…/Application/Ports/GeographyReadSource.php`, `…/Infrastructure/PostgresGeographyReadSource.php` | trigram-index candidates, then `SlotKey::subject()` exactness |
| Index | `database/migrations/2026_11_16_400000_add_refgeo_claims_slot_key_trigram_index.php` | `refgeo_claims_slot_key_trgm` (`pg_trgm`) |
| Web adapter | `app/Http/Controllers/ReferenceGeography/GeographyExplorerController.php`, `ExplorerPageData.php`; `routes/reference-geography.php` | validates, pins the knowledge, maps published types to props. **No query logic, no domain decision** |

## The frontend contract (exact; examples from the passing tests)

**All routes:**
- **GET only** (POST, PUT and DELETE → 405); middleware `web, auth` (a guest is redirected to `login`).
- **Pinned to `{position}`:** a position beyond the committed knowledge → **404**.
- **Every page** has `knownAt {position, latestUrl, explorerUrl}`, `validDate` and `language`, as M1.
- **Validation errors** arrive in the Inertia errors bag under the field name.
- **Dates:** `YYYY-MM-DD`. A label is `{value, kind: display | display_fallback | source | none, language}` (as M1).

**503 (Session B's question):**
- **The G-M2 routes never answer 503.** They only read at the pinned position (`knowledgeAt`).
- **Only M1's entry route `/geography`** (`geography.entry`) closes the boundary and may answer 503 ("busy, try again").
- **A position beyond the committed knowledge** is **404** on every pinned page.

### 1. Search: `geography.search`, `GET /geography/k/{position}/search`, page `ReferenceGeography/Search`

**Parameters:**

| Parameter | Rule | Error field |
|---|---|---|
| `q` | required, ≤ 100 characters | `q` |
| `date` | `YYYY-MM-DD`, default today | `date` |
| `within` (uuid) and `scheme` | **both or neither** | the missing one, or `within` if it isn't a uuid |
| `limit` | 1–50, default 20 | `limit` |

**Props:** `query`, `results[]` (best first):

```json
{ "unitId": "…", "label": {"value": "Gmtwo…ville", "kind": "source", "language": "en"},
  "quality": "exact", "matchedOn": "name", "matchedValue": "…", "detail": "…", "partial": false,
  "mergedInto": null, "placeUrl": "/geography/k/{position}/places/{unitId}?date=2020-01-01" }
```

- `quality`: `exact | very_high | high | medium | low`; `matchedOn`: `name | identifier`.
- `mergedInto`, when set: `{unitId, placeUrl}`.
- **A place published after `{position}` is never found at `{position}`.**

### 2. History: `geography.publications`, `GET /geography/k/{position}/publications`, page `ReferenceGeography/Publications`

**Parameters:** `after` ≥ 0 (default 0); `limit` 1–100 (default 50); `date` (for labels and links).

**Props:** `entries[]` (ascending, positions `after < p ≤ {position}`), and `nextAfter`.

```json
{ "position": 12, "recordedAt": "2026-11-16 10:41:03.12+00", "kind": "revision", "noticeKind": null,
  "concernsPosition": null, "correctsPosition": null, "claimKinds": ["EXISTENCE", "SOURCE_NAME"],
  "subjects": [{"unitId": "…", "label": {…}, "placeUrl": "/geography/k/{position}/places/…?date=…"}],
  "merges": [], "detailUrl": "/geography/k/{position}/publications/12?date=…" }
```

**Paging:** ask again with `after = nextAfter`. `nextAfter` is the last position when the page is full, otherwise `null`. A full last page gives one more, empty, request.

### 3. Publication: `geography.publication`, `GET /geography/k/{position}/publications/{publication}`, page `ReferenceGeography/Publication`

**Props:** `entry` (as above) and `approval`:

```json
{ "status": "approved", "knownAt": {position}, "correctedAt": null, "events": [] }
```

- **`approval` is `null` for a notice.**
- `status`: `approved | approval-defective | confirmed | corrected | finding-closed`.
- `events[]`: `{position, event: finding | confirmation | closure | correction}`, **as known at `{position}`**. A later finding is invisible at an earlier position.
- **404:** `publication` < 1, `publication` > `{position}`, or none published at that position.

### 4. Place page (existing `geography.place`): new props

```json
"publications": [ {"position": 14, "kind": "revision", "approvalStatus": "approved", "detailUrl": "…/publications/14?date=…"},
                  {"position": 12, "kind": "revision", "approvalStatus": "approved", "detailUrl": "…"} ],
"publicationsMore": false,
"publicationsUrl": "/geography/k/{position}/publications?date=…"
```

- **Newest first, at most 20.** `publicationsMore` is true when there are more; `publicationsUrl` opens the full history.
- **"Concerns" means the place is a SUBJECT** (as the feed's `subjects`):
  - a containment naming the place as parent concerns the child;
  - a merge concerns the merged identity.

## Testing

```bash
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 MEMBERSHIP_PG_EVIDENCE_DIR=<dir> \
  bash scripts/testing/membership-pg.sh --testsuite ReferenceGeographyPostgres --filter 'GeographyPublicationsHttpTest|GeographyExplorerHttpTest|PostgresGeographyReadModelTest'
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/ReferenceGeography/Application/PublishedGeographyTest.php
```

**The Vue pages are Session B's.** The backend tests assert the component name with `component('…', false)`, without requiring the file.

## Pitfalls

- **Never filter the feed in a controller.** Ask the contract (D-264).
- **Never compute status, validity or "as known at" in the frontend.** Render the props.
- **The LIKE candidate is not the answer.** `SlotKey::subject()` decides (an adversarial name containing another unit's subject is in the tests).

## For administrators

- **One migration:** `2026_11_16_400000_add_refgeo_claims_slot_key_trigram_index.php`.
  - **It needs the PostgreSQL extension `pg_trgm`.** It is trusted, so the database owner may create it on PostgreSQL 13 and later. The migration runs `CREATE EXTENSION IF NOT EXISTS pg_trgm`.
  - Where the migration role may not create extensions, a superuser runs `CREATE EXTENSION pg_trgm;` once first.
- **Development and test only:** production migration needs PBDIGIT-359's signed approval.
- **Nothing to configure.**

**Traceability:** PBDIGIT-369 · D-263 … D-265 · G-5 (D-226) · D-79, D-83, D-90 · PBDIGIT-355 · PBDIGIT-365.
