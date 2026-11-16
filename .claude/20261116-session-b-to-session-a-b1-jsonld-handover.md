# Handover: Session B → Session A, B1: server-side JSON-LD encoding (2026-11-16)

**From:** Session B (frontend only). **To:** Session A (backend). **Assigned by:** the Principal, decision 9 of 2026-11-16 (PBDIGIT-361).
**Status:** information and a recommendation. It creates no authority and decides nothing about the backend design.

## Finding
`resources/views/meta/meta-info.blade.php:91` prints each JSON-LD schema as
```blade
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
```
- `json_encode` without `JSON_HEX_TAG` leaves `<` and `>` intact, and `{!! !!}` prints them raw.
- A value containing `</script>` therefore ends the script element early. Whatever follows is parsed as HTML, which allows injection.
- Session B proved the same mechanism on the client side (assessment H1; the header test `renders a hostile label as plain text`).

## Exposure today (traced read-only, not exploited)
- **Fed by:** `InjectPageMeta` → `SeoService::getMeta(…, $additional)` with `vereinswahlen` and **article** metadata (`InjectPageMeta.php:59–71`).
- **Can also be fed:** `SeoService` accepts `breadcrumbs` (labels include `$organisation->name`, `BreadcrumbHelper.php:70`) and `election` (name, description, organisation name). These aren't passed today.
- **Not checked by Session B:** where article metadata comes from, and whether its authors are trusted. That decides whether this is exploitable now.

## Recommendation
1. Encode with `JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT`, keeping `JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE`, or use an equivalent safe JSON-for-HTML helper.
2. Add a test: a schema value containing `</script><img src=x onerror=…>` renders with no `<img` element in the HTML output.
3. Check every input to `$additional` (articles, and breadcrumbs or elections if they are ever wired in).

## Frontend side (done or tracked by Session B)
- The client-side copy in `PublicDigitHeader` is removed (H1, PBDIGIT-361 step 1).
- The other client JSON-LD writers were checked: `MetaTags.vue`, `Guide.vue` and `VotingSecurity.vue` use `textContent`; `EventSchema.vue` uses `innerHTML` on a script element. **Both forms are safe**: a test showed the text stays text with no child element.
