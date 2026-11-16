// PBDIGIT-361 step 8, A7 / baseline rule T-3: a page context (Pages/<Context>) imports no other page context, and
// nothing outside Pages imports a page; shared code lives in Components, composables, Layouts or Utils.
// Today's exceptions are recorded in known-frontend-gaps.json ("importEdges") and may only shrink.
// @vitest-environment node
import { describe, it, expect } from 'vitest'
import { dirname, join, normalize, relative } from 'node:path'
import { walk, rel, read, known, JS_ROOT } from './frontendGuards.helpers.js'

const PAGES = join(JS_ROOT, 'Pages')
const IMPORT = /(?:import\s[^'"]*?from\s*|import\s*\(\s*|import\s+)['"]([^'"]+)['"]/g
const isSource = (p) => /\.(vue|js|ts)$/.test(p) && !/\.(spec|test)\.[jt]s$/.test(p)

const contextOf = (path) => relative(PAGES, path).split('/')[0]

function resolve(from, spec) {
  if (spec.startsWith('@/')) return normalize(join(JS_ROOT, spec.slice(2)))
  if (spec.startsWith('.')) return normalize(join(dirname(from), spec))
  return null
}

function currentEdges() {
  const edges = new Set()
  for (const file of walk(JS_ROOT, isSource)) {
    const inPages = file.startsWith(PAGES + '/')
    for (const [, spec] of read(file).matchAll(IMPORT)) {
      const target = resolve(file, spec)
      if (!target || !target.startsWith(PAGES + '/')) continue
      if (inPages && contextOf(file) === contextOf(target)) continue
      edges.add(`${rel(file)} -> ${spec}`)
    }
  }
  return [...edges].sort()
}

describe('frontend import boundaries (T-3)', () => {
  const actual = currentEdges()

  it('adds no import across page contexts and no page import from shared code', () => {
    expect(actual.filter((edge) => !known.importEdges.includes(edge))).toEqual([])
  })

  it('lists no edge that has already been removed (the register only shrinks)', () => {
    expect(known.importEdges.filter((edge) => !actual.includes(edge))).toEqual([])
  })

  it('keeps the shell (Layouts and the Jetstream header and footers) free of page imports', () => {
    expect(actual.filter((edge) => /^resources\/js\/(Layouts|Components\/Jetstream)\//.test(edge))).toEqual([])
  })
})
