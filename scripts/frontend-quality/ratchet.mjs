#!/usr/bin/env node
// PBDIGIT-376: type-check and lint ratchet for the frontend.
//
// The code base had no working type-check or lint gate, so it carries errors from before. This ratchet records every
// existing ERROR as a fingerprint per file in scripts/frontend-quality/baseline.json (version 2):
//   fingerprint = "<rule or TS code> <normalised message>", counted (multiplicity)
// and FAILS when any fingerprint occurs more often than recorded. So a new error that replaces an old one in the same
// file is caught even when the file's count stays the same; moving code is not (line numbers are not part of it).
//   node scripts/frontend-quality/ratchet.mjs                # check (npm run quality:ratchet)
//   node scripts/frontend-quality/ratchet.mjs --shrink       # after fixing errors: lower the baseline (never raises)
//   node scripts/frontend-quality/ratchet.mjs --migrate-v1   # one time: v1 counts -> v2 fingerprints, no file may rise
//   node scripts/frontend-quality/ratchet.mjs --init         # only when no baseline exists or was ever committed
// Warnings are reported by the tools but not gated. A tool that crashes without diagnostics FAILS (never a clean pass).
import { spawnSync } from 'node:child_process'
import { existsSync, readFileSync, writeFileSync } from 'node:fs'
import { dirname, join, relative, sep } from 'node:path'
import { fileURLToPath } from 'node:url'

export const BASELINE_VERSION = 2
const HERE = dirname(fileURLToPath(import.meta.url))
const ROOT = join(HERE, '..', '..')
const BASELINE = join(HERE, 'baseline.json')
const BASELINE_GIT_PATH = 'scripts/frontend-quality/baseline.json'

const toPosix = (path) => path.split(sep).join('/')
const normaliseMessage = (message, root) => String(message).split(root).join('<root>').replace(/\s+/g, ' ').trim()

/** vue-tsc text output (--pretty false) -> diagnostics; continuation and summary lines are ignored */
export function parseTscDiagnostics(output, root) {
  const diagnostics = []
  for (const line of String(output).split('\n')) {
    const match = line.match(/^(.+?)\(\d+,\d+\): error (TS\d+): (.*)$/)
    if (match) diagnostics.push({ tool: 'tsc', file: toPosix(match[1].trim()), rule: match[2], message: normaliseMessage(match[3], root) })
  }
  return diagnostics
}

/** ESLint JSON formatter output -> error diagnostics (severity 2); a parse error has rule "fatal" */
export function eslintDiagnostics(results, root) {
  const diagnostics = []
  for (const result of results) {
    const file = toPosix(relative(root, result.filePath))
    for (const m of result.messages ?? []) {
      if (m.severity === 2) diagnostics.push({ tool: 'eslint', file, rule: m.ruleId ?? 'fatal', message: normaliseMessage(m.message, root) })
    }
  }
  return diagnostics
}

/** diagnostics -> { version, tsc: { file: { fingerprint: count } }, eslint: {...} }, files and fingerprints sorted */
export function fingerprints(diagnostics) {
  const counts = { tsc: {}, eslint: {} }
  for (const d of diagnostics) {
    const key = `${d.rule} ${d.message}`
    const file = (counts[d.tool][d.file] ??= {})
    file[key] = (file[key] ?? 0) + 1
  }
  return normalise({ version: BASELINE_VERSION, ...counts })
}

function normalise(baseline) {
  const sorted = (obj) => Object.fromEntries(Object.entries(obj).sort(([a], [b]) => (a < b ? -1 : a > b ? 1 : 0)))
  const next = { version: BASELINE_VERSION }
  for (const tool of ['tsc', 'eslint']) {
    const files = {}
    for (const [file, fps] of Object.entries(baseline[tool] ?? {})) {
      const kept = Object.fromEntries(Object.entries(fps).filter(([, n]) => n > 0))
      if (Object.keys(kept).length) files[file] = sorted(kept)
    }
    next[tool] = sorted(files)
  }
  return next
}

function requireVersion(baseline) {
  if (baseline?.version !== BASELINE_VERSION) {
    throw new Error(`baseline version ${baseline?.version ?? '1 (counts)'} is not ${BASELINE_VERSION}; run --migrate-v1 once`)
  }
}

/** increased: fingerprints above the baseline (gate failures); fixed: fingerprints below it (can be shrunk) */
export function compare(baseline, current) {
  requireVersion(baseline)
  const increased = []
  const fixed = []
  for (const tool of ['tsc', 'eslint']) {
    const before = baseline[tool] ?? {}
    const now = current[tool] ?? {}
    for (const file of [...new Set([...Object.keys(before), ...Object.keys(now)])].sort()) {
      const b = before[file] ?? {}
      const n = now[file] ?? {}
      for (const fp of [...new Set([...Object.keys(b), ...Object.keys(n)])].sort()) {
        const was = b[fp] ?? 0
        const is = n[fp] ?? 0
        if (is > was) increased.push(`${tool} ${file} [${fp}] ${was} -> ${is}`)
        else if (is < was) fixed.push(`${tool} ${file} [${fp}] ${was} -> ${is}`)
      }
    }
  }
  return { increased, fixed }
}

/** The new baseline after fixes. Refuses while anything is above the baseline, so it can never raise a count. */
export function shrink(baseline, current) {
  const { increased } = compare(baseline, current)
  if (increased.length) throw new Error(`cannot shrink: fingerprints are above the baseline:\n${increased.join('\n')}`)
  return normalise(current)
}

/** One-time migration from the v1 count baseline: allowed only if no file has more errors than its v1 count. */
export function migrateFromV1(v1, current) {
  const raised = []
  for (const tool of ['tsc', 'eslint']) {
    for (const [file, fps] of Object.entries(current[tool] ?? {})) {
      const total = Object.values(fps).reduce((a, b) => a + b, 0)
      const allowed = v1[tool]?.[file] ?? 0
      if (total > allowed) raised.push(`${tool} ${file} ${allowed} -> ${total}`)
    }
  }
  if (raised.length) throw new Error(`migration would raise the debt:\n${raised.join('\n')}`)
  return normalise(current)
}

/** A tool that exits non-zero without reporting a single diagnostic crashed; never read that as clean. */
export function assertToolRan(name, result, diagnosticCount) {
  if (result.error || (result.status !== 0 && diagnosticCount === 0)) {
    throw new Error(`${name} did not run (exit ${result.status}):\n${result.stderr || result.error}`)
  }
}

function run(command, args) {
  return spawnSync(command, args, { cwd: ROOT, encoding: 'utf-8', maxBuffer: 64 * 1024 * 1024 })
}

function measure() {
  const tsc = run('npx', ['vue-tsc', '--noEmit', '--pretty', 'false'])
  const tscDiagnostics = parseTscDiagnostics(`${tsc.stdout}\n${tsc.stderr}`, ROOT)
  assertToolRan('vue-tsc', tsc, tscDiagnostics.length)
  const eslint = run('npx', ['eslint', 'resources/js', '--format', 'json'])
  let results
  try {
    results = JSON.parse(eslint.stdout)
  } catch {
    throw new Error(`eslint did not run (exit ${eslint.status}):\n${eslint.stderr || eslint.stdout}`)
  }
  return fingerprints([...tscDiagnostics, ...eslintDiagnostics(results, ROOT)])
}

const total = (baseline, tool) => Object.values(baseline[tool] ?? {}).reduce((s, fps) => s + Object.values(fps).reduce((a, b) => a + b, 0), 0)
const write = (baseline) => writeFileSync(BASELINE, `${JSON.stringify(baseline, null, 2)}\n`)
const everCommitted = () => run('git', ['log', '-1', '--format=%h', '--', BASELINE_GIT_PATH]).stdout.trim() !== ''

function main() {
  const args = process.argv.slice(2)
  if (args.includes('--init')) {
    // bootstrap only: refuses if a baseline exists or was ever committed, so delete-and-recreate cannot hide errors
    if (existsSync(BASELINE) || everCommitted()) throw new Error('a baseline exists or was committed; --init is only for a repository that never had one')
    write(measure())
    console.log('baseline created; commit it for review')
    return
  }
  if (!existsSync(BASELINE)) throw new Error(`no baseline at ${BASELINE_GIT_PATH}: restore it from git; do not re-create it`)
  const baseline = JSON.parse(readFileSync(BASELINE, 'utf-8'))
  const current = measure()
  if (args.includes('--migrate-v1')) {
    if (baseline.version === BASELINE_VERSION) throw new Error('the baseline is already version 2')
    write(migrateFromV1(baseline, current))
    console.log(`baseline migrated to fingerprints: vue-tsc ${total(current, 'tsc')}, eslint ${total(current, 'eslint')}`)
    return
  }
  console.log(`vue-tsc errors: ${total(current, 'tsc')} (baseline ${total(baseline, 'tsc')}); eslint errors: ${total(current, 'eslint')} (baseline ${total(baseline, 'eslint')})`)
  if (args.includes('--shrink')) {
    write(shrink(baseline, current))
    console.log('baseline lowered to the current fingerprints')
    return
  }
  const { increased, fixed } = compare(baseline, current)
  if (fixed.length) console.log(`fixed since the baseline (run with --shrink to record):\n  ${fixed.join('\n  ')}`)
  if (increased.length) {
    console.error(`FAILED: errors added (fix them; never raise the baseline):\n  ${increased.join('\n  ')}`)
    process.exit(1)
  }
  console.log('OK: no fingerprint is above its baseline')
}

if (process.argv[1] && fileURLToPath(import.meta.url) === process.argv[1]) {
  try {
    main()
  } catch (error) {
    console.error(`quality:ratchet: ${error.message}`)
    process.exit(2)
  }
}
