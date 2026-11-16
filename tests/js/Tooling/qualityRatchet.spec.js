// PBDIGIT-376: the type-check and lint ratchet. The existing code base has errors from before the gates worked; the
// ratchet records them per file (scripts/frontend-quality/baseline.json) and fails only when a file gains errors or a
// file without a baseline entry has any. The register only shrinks, as the step-8 guards do.
// @vitest-environment node
import { describe, it, expect } from 'vitest'
import { parseTscOutput, summariseEslint, compare, shrink } from '../../../scripts/frontend-quality/ratchet.mjs'

describe('parseTscOutput', () => {
  it('counts vue-tsc errors per file, relative and with forward slashes', () => {
    const out = [
      'resources/js/Pages/A.vue(3,5): error TS2322: Type \'string\' is not assignable to type \'number\'.',
      'resources/js/Pages/A.vue(9,1): error TS2304: Cannot find name \'x\'.',
      'resources/js/types/b.ts(1,1): error TS1005: \';\' expected.',
      '  continuation line of a long message',
      'Found 3 errors in 2 files.',
    ].join('\n')
    expect(parseTscOutput(out)).toEqual({ 'resources/js/Pages/A.vue': 2, 'resources/js/types/b.ts': 1 })
  })

  it('returns no files for clean output', () => {
    expect(parseTscOutput('')).toEqual({})
  })
})

describe('summariseEslint', () => {
  it('counts errors (not warnings) per file, relative to the repository root', () => {
    const json = [
      { filePath: '/repo/resources/js/A.vue', errorCount: 2, warningCount: 5 },
      { filePath: '/repo/resources/js/B.js', errorCount: 0, warningCount: 1 },
    ]
    expect(summariseEslint(json, '/repo')).toEqual({ 'resources/js/A.vue': 2 })
  })
})

describe('compare', () => {
  const baseline = { tsc: { 'a.vue': 2 }, eslint: { 'b.js': 1 } }

  it('passes when every file is at or below its baseline', () => {
    expect(compare(baseline, { tsc: { 'a.vue': 1 }, eslint: { 'b.js': 1 } })).toEqual({ increased: [], fixed: ['tsc a.vue 2 -> 1'] })
  })

  it('fails a file that gains errors and a file with errors but no baseline entry', () => {
    const result = compare(baseline, { tsc: { 'a.vue': 3, 'new.ts': 1 }, eslint: {} })
    expect(result.increased).toEqual(['tsc a.vue 2 -> 3', 'tsc new.ts 0 -> 1'])
    expect(result.fixed).toEqual(['eslint b.js 1 -> 0'])
  })
})

describe('shrink', () => {
  it('lowers the baseline to the current counts and drops clean files, never raising one', () => {
    expect(shrink({ tsc: { 'a.vue': 2, 'c.ts': 1 }, eslint: {} }, { tsc: { 'a.vue': 1 }, eslint: {} }))
      .toEqual({ tsc: { 'a.vue': 1 }, eslint: {} })
  })

  it('refuses to shrink while any file is above its baseline', () => {
    expect(() => shrink({ tsc: { 'a.vue': 1 }, eslint: {} }, { tsc: { 'a.vue': 2 }, eslint: {} })).toThrow(/above the baseline/)
  })
})
