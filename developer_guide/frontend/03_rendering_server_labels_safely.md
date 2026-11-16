# 03 Rendering server labels safely (no `v-html`): the pagination case

**Origin:** PBDIGIT-366 (F1-2), 2026-11-16 · **Rule:** frontend baseline **S-1**: never `v-html` with server- or user-provided data.

## What changed
`Pages/Organisations/Membership/Participants/Index.vue` rendered Laravel's pagination labels with `v-html`. A label containing `<img src=x onerror=…>` became a live element (proven by the RED test). The page now renders every label as text.

## Why `v-html` was there, and why decoding is not the fix
Laravel's paginator (`LengthAwarePaginator::linkCollection`) returns:
```
[ {label: "&laquo; Previous", url, active}, {label: "1", …}, …, {label: "...", url: null}, …, {label: "Next &raquo;", …} ]
```
The previous and next labels come from `resources/lang/<locale>/pagination.php` and contain HTML entities. Decoding them, through `DOMParser`, a `textarea` trick or a library, is **another HTML path** with the same risk. It also leaves German and Nepali users with English, since there is no de/np `pagination.php`.

## How the safe version works
**The structure is fixed: the first link is always "previous" and the last is always "next".** So they are mapped **by position** to the page's own translated words. Everything else is plain text:
```js
const paginationItems = computed(() => {
  const links = props.participants.links ?? []
  return links.map((link, index) => ({
    key: index,                                   // '...' can appear twice; labels are not unique
    url: link.url,
    active: Boolean(link.active),
    label: String(link.label ?? ''),
    kind: index === 0 ? 'previous' : index === links.length - 1 ? 'next' : 'page',
  }))
})
```
```html
<nav v-if="participants.last_page > 1" data-pagination :aria-label="t.pagination_label" class="…">
  <Link v-for="item in paginationItems" :key="item.key" :href="item.url ?? '#'"
        :aria-current="item.active ? 'page' : undefined" :class="[…]">
    <template v-if="item.kind === 'previous'"><span aria-hidden="true">«</span> {{ t.pagination_previous }}</template>
    <template v-else-if="item.kind === 'next'">{{ t.pagination_next }} <span aria-hidden="true">»</span></template>
    <template v-else>{{ item.label }}</template>
  </Link>
</nav>
```
`{{ }}` escapes everything, so a hostile label is shown as text. The words live in the page's locale files (`pagination_label`, `pagination_previous`, `pagination_next` in en/de/np). The key-completeness guard checks them.

## How to test it
`resources/js/Pages/Organisations/Membership/Participants/Index.spec.js`:
- **Hostile label:** assert that no `<img>` exists anywhere (the page has none of its own), that the literal text is shown, and that no handler ran (`window.__pwned` stays undefined).
- **Previous/next** in en, de and np, and no `&laquo;`/`&raquo;` in the text.
- **Numbers, `...`, `href` and `aria-current`** on exactly one link.
- **A source check:** no `v-html`/`innerHTML` in the page (`?raw` import).

Run it with `npx vitest run resources/js/Pages/Organisations/Membership/Participants/Index.spec.js`.

## How to keep the rule
- **Treat any label from the server as text.** If it carries markup or entities, map the known cases to translated words, as here. Never decode.
- **Icons:** use components or inline SVG in the template, not an HTML string from props.
- **Copying a pagination?** Three more pages use the old pattern (PBDIGIT-366, "Found"). Replacing them with a shared, safe `Components/Pagination.vue` is recommended but not yet decided. Until then, copy this mapping, not the old `v-html` line.
- **A layout note:** with many pages the row overflows at 375 px. `flex-wrap` on the `<nav>` is the recommended follow-up.

## Traceability
PBDIGIT-366 · baseline S-1 · plan F1-2 · guide 02 (contract integration).
