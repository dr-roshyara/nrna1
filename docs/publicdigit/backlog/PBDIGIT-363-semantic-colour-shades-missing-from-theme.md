# PBDIGIT-363: 23 semantic colour shades are used but not defined, so 602 class uses produce no CSS

**Status:** OPEN (2026-11-16); needs a Principal (design-system) decision · **Context:** frontend design system (`resources/css/app.css` `@theme`) · **Kind:** visible defect, accessibility · **Found by:** Session B, PBDIGIT-361 step 8 (A6)

## Finding (verified)
- **The cause:** Tailwind 4 (`@tailwindcss/vite`) creates colour classes only from `@theme` in `resources/css/app.css`. `tailwind.config.js` is not loaded (there is no `@config`).
- **What `@theme` defines:** `danger`, `success` and `warning` exist only as `500` and `600`. `accent` has no `300`/`900`, and `neutral` has no `950`.
- **What the code uses:** 110 `.vue` files use 23 shades that don't exist, 602 times. The biggest: `danger-50` 117 · `danger-700` 103 · `danger-200` 75 · `danger-800` 66 · `danger-100` 55 · `danger-400` 46 · `danger-300` 20 · `success-700` 17 · `warning-800` 14 (this includes A9, `Place.vue`).
- **Proof:** the production build (`vite build`) contains `.text-danger-600` and `.bg-success-600`, but **no** `.text-danger-700`, `.bg-danger-50`, `.border-danger-200` or `.text-success-700`.
- **Effect:** error and success boxes written as `bg-danger-50 border-danger-200 text-danger-700` render without background, border or text colour. Users lose the colour signal on errors (WCAG 1.4.1 still holds only where the text says it is an error).
- **The full list:** `tests/js/Architecture/known-frontend-gaps.json` → `undefinedShades`.

## Options (Principal decides)
- **A. (Recommended) Add the missing shades to `@theme`.** The existing values already equal Tailwind's palette: danger = red (`#ef4444`/`#dc2626`), success = emerald (`#10b981`/`#059669`), warning = amber (`#f59e0b`/`#d97706`). So the missing shades take the same palette's values. This is one file, and every existing use starts working. **`accent-300`/`accent-900`** (accent is a custom gold, `accent-600 #a0742a`) and **`neutral-950`** need a chosen value.
  - **Then:** a browser check of representative error and success boxes (contrast ≥ 4.5:1), and shrinking the register to empty.
- **B.** Rewrite the 602 uses to the existing `500`/`600` shades. That's a large diff, and light backgrounds (`-50`/`-100`) have no counterpart, so the design would change.
- **C.** Leave as is. The guard (`ThemeTokens.spec.js`) prevents new cases.

## Guard
`tests/js/Architecture/ThemeTokens.spec.js` fails on any new undefined shade or more uses. It also fails if a listed shade gets defined but stays in the register.

## Traceability
PBDIGIT-361 step 8 (A6) · assessment 2026-11-16 A6/A9 · `.claude/UI_GUIDELINES.md` (sources of truth, corrected) · guide `developer_guide/frontend/01`.
