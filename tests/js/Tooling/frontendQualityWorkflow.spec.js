// PBDIGIT-377: the frontend quality CI workflow, checked as configuration. It must run the EXISTING checks (the
// fingerprint ratchet, the design check in its failing mode, the production build) on pushes and pull requests,
// with read-only permissions, a pinned Node and a lockfile install. It must never hide a failure or change the
// baseline or the lockfile. The full Vitest suite is deliberately not a gate yet (4 known Election failures).
// @vitest-environment node
import { describe, it, expect } from 'vitest'
import { existsSync, readFileSync } from 'node:fs'
import { join } from 'node:path'
import { parse } from 'yaml'

const ROOT = join(__dirname, '../../..')
const WORKFLOW = join(ROOT, '.github/workflows/frontend-quality.yml')
const scripts = JSON.parse(readFileSync(join(ROOT, 'package.json'), 'utf-8')).scripts

const workflow = () => parse(readFileSync(WORKFLOW, 'utf-8'))
const job = () => Object.values(workflow().jobs)[0]
const runs = () => job().steps.filter((s) => s.run).map((s) => s.run.trim())

describe('frontend quality workflow (PBDIGIT-377)', () => {
  it('exists as .github/workflows/frontend-quality.yml with one job', () => {
    expect(existsSync(WORKFLOW)).toBe(true)
    expect(Object.keys(workflow().jobs)).toHaveLength(1)
  })

  it('runs on pushes and pull requests to the main branches, like the merge gate', () => {
    const on = workflow().on
    expect(on.push.branches).toEqual(expect.arrayContaining(['main', 'postgressql']))
    expect(on.pull_request.branches).toEqual(expect.arrayContaining(['main', 'postgressql']))
  })

  it('has read-only repository permissions and a time limit', () => {
    expect(workflow().permissions).toEqual({ contents: 'read' })
    expect(job()['timeout-minutes']).toBeGreaterThan(0)
  })

  it('pins Node and installs strictly from the lockfile (npm ci)', () => {
    const setupNode = job().steps.find((s) => String(s.uses).startsWith('actions/setup-node@'))
    expect(String(setupNode.with['node-version'])).toMatch(/^\d+\.\d+\.\d+$/)
    expect(runs()).toContain('npm ci --legacy-peer-deps')
    expect(runs().some((r) => /\bnpm install\b/.test(r))).toBe(false)
  })

  it('installs the PHP packages the build imports (Ziggy from vendor/), without running Composer scripts', () => {
    expect(job().steps.some((s) => String(s.uses).startsWith('shivammathur/setup-php@'))).toBe(true)
    expect(runs().some((r) => r.startsWith('composer install') && r.includes('--no-scripts'))).toBe(true)
  })

  it('runs the ratchet, the design check in strict mode and the build, in that order', () => {
    const order = ['npm run quality:ratchet', 'npm run design-check -- --strict', 'npm run build']
    const positions = order.map((cmd) => runs().indexOf(cmd))
    expect(positions.every((p) => p >= 0)).toBe(true)
    expect([...positions].sort((a, b) => a - b)).toEqual(positions)
  })

  it('never changes or re-creates the baseline, and proves the baseline and lockfile are untouched', () => {
    expect(runs().join('\n')).not.toMatch(/--init|--shrink|--migrate-v1/)
    expect(runs()).toContain('git diff --exit-code -- scripts/frontend-quality/baseline.json package-lock.json')
  })

  it('hides no failure', () => {
    expect(readFileSync(WORKFLOW, 'utf-8')).not.toMatch(/continue-on-error|\|\|\s*true/)
  })

  it('only calls npm scripts that exist in package.json', () => {
    for (const run of runs()) {
      for (const [, name] of run.matchAll(/npm run ([\w:-]+)/g)) expect(Object.keys(scripts)).toContain(name)
    }
  })

  it('does not run the Vitest suite as a gate yet (known Election failures are a separate item)', () => {
    expect(runs().join('\n')).not.toMatch(/vitest|npm (run )?test/)
  })
})
