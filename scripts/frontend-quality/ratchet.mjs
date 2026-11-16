#!/usr/bin/env node
// PBDIGIT-376: type-check and lint ratchet for the frontend.
//
// The code base had no working type-check or lint gate, so it carries errors from before. This ratchet records them
// per file in scripts/frontend-quality/baseline.json and fails when a file GAINS errors or a file without a baseline
// entry has any, so new code is held to zero while old debt is paid down. The register only shrinks:
//   node scripts/frontend-quality/ratchet.mjs           # check (npm run quality:ratchet)
//   node scripts/frontend-quality/ratchet.mjs --shrink  # lower the baseline after fixing errors (never raises)
// Only error counts are compared; warnings are reported by the tools but are not gated.
import { spawnSync } from 'node:child_process'
import { existsSync, readFileSync, writeFileSync } from 'node:fs'
import { dirname, join, relative, sep } from 'node:path'
import { fileURLToPath } from 'node:url'

const HERE = dirname(fileURLToPath(import.meta.url))
const ROOT = join(HERE, '..', '..')
const BASELINE = join(HERE, 'baseline.json')

/** vue-tsc / tsc text output -> { file: errorCount } */
export function parseTscOutput(output) {
  const counts = {}
  for (const line of String(output).split('\n')) {
    const match = line.match(/^(.+?)\(\d+,\d+\): error TS\d+:/)
    if (match) {
      const file = match[1].trim().split(sep).join('/')
      counts[file] = (counts[file] ?? 0) + 1
    }
  }
  return counts
}

/** ESLint JSON formatter output -> { relativeFile: errorCount } (files with errors only) */
export function summariseEslint(results, root) {
  const counts = {}
  for (const result of results) {
    if (result.errorCount > 0) counts[relative(root, result.filePath).split(sep).join('/')] = result.errorCount
  }
  return counts
}

/** Compare current counts with the baseline. increased: gate failures; fixed: entries that can be shrunk. */
export function compare(baseline, current) {
  const increased = []
  const fixed = []
  for (const tool of ['tsc', 'eslint']) {
    const before = baseline[tool] ?? {}
    const now = current[tool] ?? {}
    for (const file of [...new Set([...Object.keys(before), ...Object.keys(now)])].sort()) {
      const b = before[file] ?? 0
      const n = now[file] ?? 0
      if (n > b) increased.push(`${tool} ${file} ${b} -> ${n}`)
      else if (n < b) fixed.push(`${tool} ${file} ${b} -> ${n}`)
    }
  }
  return { increased, fixed }
}

/** The new baseline after fixes: current counts, clean files dropped. Refuses while anything is above the baseline. */
export function shrink(baseline, current) {
  const { increased } = compare(baseline, current)
  if (increased.length) throw new Error(`cannot shrink: files are above the baseline:\n${increased.join('\n')}`)
  return normalise(current)
}

/** Counts with clean files dropped and files sorted, so the baseline diffs cleanly. */
export function normalise(counts) {
  const next = {}
  for (const tool of ['tsc', 'eslint']) {
    next[tool] = Object.fromEntries(Object.entries(counts[tool] ?? {}).filter(([, n]) => n > 0).sort(([a], [b]) => a.localeCompare(b)))
  }
  return next
}

function run(command, args) {
  return spawnSync(command, args, { cwd: ROOT, encoding: 'utf-8', maxBuffer: 64 * 1024 * 1024 })
}

function measure() {
  const tsc = run('npx', ['vue-tsc', '--noEmit', '--pretty', 'false'])
  if (tsc.error || /ERR_PACKAGE_PATH_NOT_EXPORTED|Cannot find module/.test(tsc.stderr ?? '')) {
    throw new Error(`vue-tsc did not run:\n${tsc.stderr || tsc.error}`)
  }
  const eslint = run('npx', ['eslint', 'resources/js', '--format', 'json'])
  let results
  try {
    results = JSON.parse(eslint.stdout)
  } catch {
    throw new Error(`eslint did not run:\n${eslint.stderr || eslint.stdout}`)
  }
  return { tsc: parseTscOutput(`${tsc.stdout}\n${tsc.stderr}`), eslint: summariseEslint(results, ROOT) }
}

function main() {
  if (process.argv.includes('--init')) {
    // one-time: record today's debt. Refuses to overwrite, so the baseline can never be raised this way.
    if (existsSync(BASELINE)) throw new Error('baseline.json exists; --init only creates a missing baseline')
    writeFileSync(BASELINE, `${JSON.stringify(normalise(measure()), null, 2)}\n`)
    console.log('baseline created')
    return
  }
  const baseline = JSON.parse(readFileSync(BASELINE, 'utf-8'))
  const current = measure()
  const total = (counts) => Object.values(counts).reduce((a, b) => a + b, 0)
  console.log(`vue-tsc errors: ${total(current.tsc)} (baseline ${total(baseline.tsc ?? {})}); eslint errors: ${total(current.eslint)} (baseline ${total(baseline.eslint ?? {})})`)
  if (process.argv.includes('--shrink')) {
    writeFileSync(BASELINE, `${JSON.stringify(shrink(baseline, current), null, 2)}\n`)
    console.log('baseline lowered to the current counts')
    return
  }
  const { increased, fixed } = compare(baseline, current)
  if (fixed.length) console.log(`fixed since the baseline (run with --shrink to record):\n  ${fixed.join('\n  ')}`)
  if (increased.length) {
    console.error(`FAILED: errors added (fix them; never raise the baseline):\n  ${increased.join('\n  ')}`)
    process.exit(1)
  }
  console.log('OK: no file is above its baseline')
}

if (process.argv[1] && fileURLToPath(import.meta.url) === process.argv[1]) main()
