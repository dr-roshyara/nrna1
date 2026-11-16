// PBDIGIT-361 step 8, A6: Tailwind 4 reads colours only from @theme in resources/css/app.css (tailwind.config.js is
// not loaded). A semantic class whose shade is not in @theme generates no CSS at all, so the element is unstyled
// (e.g. bg-danger-50 / text-danger-700 error boxes). Today's undefined shades are recorded in known-frontend-gaps.json
// and fixed under PBDIGIT-363; no new undefined shade may appear and the number of uses may not grow.
// @vitest-environment node
import { describe, it, expect } from 'vitest'
import { join } from 'node:path'
import { walk, read, known, REPO, JS_ROOT } from './frontendGuards.helpers.js'

const theme = read(join(REPO, 'resources/css/app.css')).match(/@theme\s*{([\s\S]*?)\n}/)[1]
const defined = new Set([...theme.matchAll(/--color-([a-z]+(?:-\d+)?)\s*:/g)].map((m) => m[1]))
const families = [...new Set([...defined].map((token) => token.split('-')[0]))]
const USE = new RegExp(
  String.raw`(?<![\w-])(?:[a-z-]+:)*(?:bg|text|border|ring|from|to|via|fill|stroke|outline|divide|placeholder|decoration|shadow|ring-offset|border-[trblxy])-(` +
  families.join('|') + String.raw`)-(\d{2,3})(?![\w-])`, 'g')

function undefinedUses() {
  const uses = []
  for (const file of walk(JS_ROOT, (p) => p.endsWith('.vue'))) {
    for (const [, family, shade] of read(file).matchAll(USE)) {
      if (!defined.has(`${family}-${shade}`)) uses.push(`${family}-${shade}`)
    }
  }
  return uses
}

describe('semantic colour classes exist in @theme (A6)', () => {
  const uses = undefinedUses()
  const shades = [...new Set(uses)].sort()

  it('finds the semantic families in @theme', () => {
    expect(families.sort()).toEqual(['accent', 'danger', 'neutral', 'primary', 'success', 'warning'])
  })

  it('introduces no new shade that @theme lacks', () => {
    expect(shades.filter((shade) => !known.undefinedShades.includes(shade))).toEqual([])
  })

  it('lists no shade that has since been defined or is no longer used (the register only shrinks)', () => {
    expect(known.undefinedShades.filter((shade) => !shades.includes(shade))).toEqual([])
  })

  it('does not add uses of undefined shades', () => {
    expect(uses.length).toBeLessThanOrEqual(known.undefinedShadeUses)
  })
})
