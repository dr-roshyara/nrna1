// PBDIGIT-361 step 8, A4 / baseline rule L-2: every translation folder has en, de and np with identical keys.
// Today's gaps are recorded in known-frontend-gaps.json ("locale"); PBDIGIT-364 fills them. The register may only
// shrink: a new gap fails, and so does a fixed gap that is still listed.
// @vitest-environment node
import { describe, it, expect } from 'vitest'
import { dirname, basename, join } from 'node:path'
import { walk, rel, read, known, JS_ROOT } from './frontendGuards.helpers.js'

const LANGS = ['en', 'de', 'np']

function flatKeys(value, prefix = '') {
  if (value === null || typeof value !== 'object' || Array.isArray(value)) return [prefix]
  return Object.entries(value).flatMap(([key, child]) => flatKeys(child, prefix ? `${prefix}.${key}` : key))
}

function currentGaps() {
  const folders = new Map()
  for (const file of walk(join(JS_ROOT, 'locales'), (p) => LANGS.includes(basename(p, '.json')) && p.endsWith('.json'))) {
    const folder = rel(dirname(file))
    if (!folders.has(folder)) folders.set(folder, {})
    folders.get(folder)[basename(file, '.json')] = new Set(flatKeys(JSON.parse(read(file))))
  }
  const gaps = {}
  for (const [folder, byLang] of folders) {
    const all = new Set(Object.values(byLang).flatMap((keys) => [...keys]))
    for (const lang of LANGS) {
      const missing = byLang[lang] ? [...all].filter((key) => !byLang[lang].has(key)).sort() : ['<file missing>']
      if (missing.length) (gaps[folder] ??= {})[lang] = missing
    }
  }
  return gaps
}

const pairs = (gaps) => Object.entries(gaps).flatMap(([folder, byLang]) =>
  Object.entries(byLang).flatMap(([lang, keys]) => keys.map((key) => `${folder} [${lang}] ${key}`)))

describe('translation key completeness (L-2)', () => {
  const actual = pairs(currentGaps())
  const recorded = pairs(known.locale)

  it('adds no new missing key in any language', () => {
    expect(actual.filter((gap) => !recorded.includes(gap))).toEqual([])
  })

  it('lists no gap that has already been fixed (the register only shrinks)', () => {
    expect(recorded.filter((gap) => !actual.includes(gap))).toEqual([])
  })
})
