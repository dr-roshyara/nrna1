// PBDIGIT-376: the type-check and lint ratchet. The baseline (scripts/frontend-quality/baseline.json, version 2) holds
// every existing diagnostic as a FINGERPRINT (tool, file, rule or TS code, normalised message) with its multiplicity.
// The gate fails when any fingerprint occurs more often than recorded, so a NEW error that replaces an OLD one in the
// same file is caught even though the count stays the same. Line numbers are not part of a fingerprint, so moving
// code does not trip it. The register only shrinks.
// @vitest-environment node
import { describe, it, expect } from 'vitest'
import {
  parseTscDiagnostics, eslintDiagnostics, fingerprints, compare, shrink, migrateFromV1, assertToolRan, BASELINE_VERSION,
} from '../../../scripts/frontend-quality/ratchet.mjs'

const ROOT = '/repo'

describe('parseTscDiagnostics', () => {
  it('reads file, TS code and message; ignores continuation and summary lines', () => {
    const out = [
      "resources/js/Pages/A.vue(3,5): error TS2322: Type 'string' is not assignable to type 'number'.",
      '  The expected type comes from property x.',
      'resources/js/types/b.ts(1,1): error TS1005: \';\' expected.',
      'Found 2 errors in 2 files.',
    ].join('\n')
    expect(parseTscDiagnostics(out, ROOT)).toEqual([
      { tool: 'tsc', file: 'resources/js/Pages/A.vue', rule: 'TS2322', message: "Type 'string' is not assignable to type 'number'." },
      { tool: 'tsc', file: 'resources/js/types/b.ts', rule: 'TS1005', message: "';' expected." },
    ])
  })

  it('makes absolute paths inside messages machine-independent', () => {
    const out = "resources/js/A.vue(1,1): error TS7016: Could not find a declaration file for module '/repo/resources/js/B.vue'."
    expect(parseTscDiagnostics(out, ROOT)[0].message).toBe("Could not find a declaration file for module '<root>/resources/js/B.vue'.")
  })
})

describe('eslintDiagnostics', () => {
  it('keeps errors only (severity 2), with the rule id; a parse error is rule "fatal"', () => {
    const results = [{
      filePath: '/repo/resources/js/A.vue',
      messages: [
        { severity: 2, ruleId: 'no-unused-vars', message: "'e' is defined but never used." },
        { severity: 1, ruleId: 'vue/attribute-hyphenation', message: 'warning only' },
        { severity: 2, ruleId: null, fatal: true, message: 'Parsing error: Unexpected token' },
      ],
    }]
    expect(eslintDiagnostics(results, ROOT)).toEqual([
      { tool: 'eslint', file: 'resources/js/A.vue', rule: 'no-unused-vars', message: "'e' is defined but never used." },
      { tool: 'eslint', file: 'resources/js/A.vue', rule: 'fatal', message: 'Parsing error: Unexpected token' },
    ])
  })
})

describe('fingerprints', () => {
  it('groups by tool and file and counts identical diagnostics (multiplicity)', () => {
    const d = { tool: 'tsc', file: 'a.vue', rule: 'TS2339', message: "Property 'x' does not exist." }
    expect(fingerprints([d, d, { ...d, rule: 'TS2322', message: 'other' }])).toEqual({
      version: BASELINE_VERSION,
      tsc: { 'a.vue': { "TS2339 Property 'x' does not exist.": 2, 'TS2322 other': 1 } },
      eslint: {},
    })
  })
})

describe('compare', () => {
  const baseline = { version: BASELINE_VERSION, tsc: { 'a.vue': { 'TS2339 old error': 1 } }, eslint: { 'b.js': { 'no-undef x': 1 } } }

  it('passes when every fingerprint is at or below its baseline, and lists what was fixed', () => {
    const now = { version: BASELINE_VERSION, tsc: { 'a.vue': { 'TS2339 old error': 1 } }, eslint: {} }
    expect(compare(baseline, now)).toEqual({ increased: [], fixed: ['eslint b.js [no-undef x] 1 -> 0'] })
  })

  it('catches a NEW error replacing an OLD one in the same file with the same count', () => {
    const now = { version: BASELINE_VERSION, tsc: { 'a.vue': { 'TS2322 new error': 1 } }, eslint: { 'b.js': { 'no-undef x': 1 } } }
    const result = compare(baseline, now)
    expect(result.increased).toEqual(['tsc a.vue [TS2322 new error] 0 -> 1'])
    expect(result.fixed).toEqual(['tsc a.vue [TS2339 old error] 1 -> 0'])
  })

  it('catches a rule change with the same message count, a higher multiplicity and a new file', () => {
    const now = {
      version: BASELINE_VERSION,
      tsc: { 'a.vue': { 'TS2339 old error': 2 }, 'new.ts': { 'TS1005 x': 1 } },
      eslint: { 'b.js': { 'no-unused-vars x': 1 } },
    }
    expect(compare(baseline, now).increased).toEqual([
      'tsc a.vue [TS2339 old error] 1 -> 2',
      'tsc new.ts [TS1005 x] 0 -> 1',
      'eslint b.js [no-unused-vars x] 0 -> 1',
    ])
  })

  it('treats a renamed file as new errors (its debt does not move silently)', () => {
    const now = { version: BASELINE_VERSION, tsc: { 'renamed.vue': { 'TS2339 old error': 1 } }, eslint: { 'b.js': { 'no-undef x': 1 } } }
    expect(compare(baseline, now).increased).toEqual(['tsc renamed.vue [TS2339 old error] 0 -> 1'])
  })

  it('refuses a baseline of another version (fail safe, never a silent pass)', () => {
    expect(() => compare({ tsc: { 'a.vue': 1 }, eslint: {} }, baseline)).toThrow(/baseline version/)
  })
})

describe('shrink', () => {
  it('lowers the baseline to the current fingerprints and drops clean files, never raising one', () => {
    const before = { version: BASELINE_VERSION, tsc: { 'a.vue': { 'TS1 x': 2 }, 'c.ts': { 'TS2 y': 1 } }, eslint: {} }
    const now = { version: BASELINE_VERSION, tsc: { 'a.vue': { 'TS1 x': 1 } }, eslint: {} }
    expect(shrink(before, now)).toEqual({ version: BASELINE_VERSION, tsc: { 'a.vue': { 'TS1 x': 1 } }, eslint: {} })
  })

  it('refuses to shrink while any fingerprint is above the baseline', () => {
    const before = { version: BASELINE_VERSION, tsc: { 'a.vue': { 'TS1 x': 1 } }, eslint: {} }
    expect(() => shrink(before, { version: BASELINE_VERSION, tsc: { 'a.vue': { 'TS9 new': 1 } }, eslint: {} })).toThrow(/above the baseline/)
  })
})

describe('migrateFromV1 (count baseline -> fingerprint baseline, one time)', () => {
  const v1 = { tsc: { 'a.vue': 2 }, eslint: { 'b.js': 1 } }

  it('accepts the current fingerprints when no file has more errors than its v1 count', () => {
    const now = { version: BASELINE_VERSION, tsc: { 'a.vue': { 'TS1 x': 1, 'TS2 y': 1 } }, eslint: { 'b.js': { 'r m': 1 } } }
    expect(migrateFromV1(v1, now)).toEqual(now)
  })

  it('refuses when the migration would raise any file above its v1 count', () => {
    const now = { version: BASELINE_VERSION, tsc: { 'a.vue': { 'TS1 x': 3 } }, eslint: {} }
    expect(() => migrateFromV1(v1, now)).toThrow(/a\.vue/)
  })
})

describe('assertToolRan', () => {
  it('fails when a tool exits non-zero without a single diagnostic (a crash must never read as clean)', () => {
    expect(() => assertToolRan('vue-tsc', { status: 1, stderr: 'Error: boom' }, 0)).toThrow(/vue-tsc did not run/)
  })

  it('accepts a clean run and a run that reports diagnostics', () => {
    expect(() => assertToolRan('vue-tsc', { status: 0, stderr: '' }, 0)).not.toThrow()
    expect(() => assertToolRan('vue-tsc', { status: 2, stderr: '' }, 35)).not.toThrow()
  })
})
