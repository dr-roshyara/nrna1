/**
 * PBDIGIT-381: scripts/component-audit.sh (pre-push gate 3) must reach its own decision every time.
 *
 * Under `set -euo pipefail`, the "Top Raw <button> Offenders" pipeline ended in `head -10`. When head closed early,
 * an upstream command died with SIGPIPE, pipefail turned that into exit 141, and the gate failed at random although
 * every count was within baseline. The same line also counted per LINE instead of per FILE (`sed` kept file:line).
 *
 * The test runs the real script (copied with its lib/ and config into a temporary project, because the script
 * derives its paths from its own location) against a fixture Pages/ folder with many raw buttons.
 */
import { describe, it, expect, beforeAll, afterAll } from 'vitest'
import { spawnSync } from 'node:child_process'
import { mkdtempSync, mkdirSync, cpSync, readFileSync, writeFileSync, rmSync } from 'node:fs'
import { tmpdir } from 'node:os'
import { join, resolve } from 'node:path'

const repo = resolve(__dirname, '../../..')
let project

// fixture: 40 pages; page N has N+60 raw <button> lines, so per-file totals are distinct and the output is large
const PAGES = 40
const buttonsIn = (n) => n + 60

beforeAll(() => {
  project = mkdtempSync(join(tmpdir(), 'component-audit-'))
  mkdirSync(join(project, 'scripts'), { recursive: true })
  cpSync(join(repo, 'scripts/component-audit.sh'), join(project, 'scripts/component-audit.sh'))
  cpSync(join(repo, 'scripts/lib'), join(project, 'scripts/lib'), { recursive: true })

  const config = JSON.parse(readFileSync(join(repo, 'scripts/ui-components.json'), 'utf-8'))
  config.baseline = { ...config.baseline, raw_button_tags: 100000, raw_input_tags: 100000, raw_select_tags: 100000, raw_textarea_tags: 100000 }
  writeFileSync(join(project, 'scripts/ui-components.json'), JSON.stringify(config, null, 2))

  const pages = join(project, 'resources/js/Pages')
  mkdirSync(pages, { recursive: true })
  for (let n = 1; n <= PAGES; n++) {
    const buttons = Array.from({ length: buttonsIn(n) }, (_, i) => `    <button class="b">Button ${i}</button>`).join('\n')
    writeFileSync(join(pages, `Page${String(n).padStart(2, '0')}.vue`), `<template>\n  <div>\n${buttons}\n  </div>\n</template>\n`)
  }
})

afterAll(() => { if (project) rmSync(project, { recursive: true, force: true }) })

const runAudit = () => spawnSync('bash', [join(project, 'scripts/component-audit.sh'), '--strict'], { encoding: 'utf-8' })

describe('component-audit.sh: stable gate (PBDIGIT-381)', () => {
  it('exits 0 on every one of 25 runs when every count is within baseline (no SIGPIPE 141)', () => {
    const codes = Array.from({ length: 25 }, () => runAudit().status)
    expect(codes.filter(c => c !== 0), `exit codes: ${codes.join(',')}`).toEqual([])
  }, 60_000) // 25 real script runs take about 6 s

  it('lists the top offenders per FILE with their real totals, largest first', () => {
    const out = runAudit().stdout
    const section = out.split('Top Raw <button> Offenders:')[1] ?? ''
    const rows = [...section.matchAll(/^\s+(\d+)\s+(\S+\.vue)\s*$/gm)].slice(0, 3).map(m => [Number(m[1]), m[2]])
    expect(rows).toEqual([
      [buttonsIn(40), 'resources/js/Pages/Page40.vue'],
      [buttonsIn(39), 'resources/js/Pages/Page39.vue'],
      [buttonsIn(38), 'resources/js/Pages/Page38.vue'],
    ])
  })
})
