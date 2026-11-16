// PBDIGIT-361 step 7 (A1, A2; Principal decision 8: clean-up only after a dependency check).
// Backup and copy files in resources/js make searches and reviews find the wrong file (the assessment's H1 review
// first read the unused ElectionHeader copy). Pages/**/*.vue backups are worse: app.js loads pages with
// import.meta.glob('./Pages/**/*.vue'), so a "Register_backup.vue" is built and could be rendered.
// Each removed file had no live reference in JS, tests, PHP, routes or config (guide 01, step 7).
// The recovered *.vue.txt snapshots (commit 0b9876de0) are deliberately NOT covered: keeping them is the Principal's call.
// @vitest-environment node
import { describe, it, expect } from 'vitest'
import { readdirSync, existsSync } from 'node:fs'
import { join, relative } from 'node:path'

const ROOT = join(__dirname, '../../../resources/js')

function walk(dir) {
  return readdirSync(dir, { withFileTypes: true }).flatMap((entry) => {
    const path = join(dir, entry.name)
    if (entry.isDirectory()) return entry.name === 'node_modules' ? [] : walk(path)
    return [relative(ROOT, path)]
  })
}

const LEFTOVER = /(?:_backup|\.backup|\.bak|_bak| copy)(?:\.[\w]+)*$|\.(?:vue|js|ts)_backup$/i

describe('frontend leftovers (A2)', () => {
  it('has no backup or copy files under resources/js', () => {
    expect(walk(ROOT).filter((file) => LEFTOVER.test(file))).toEqual([])
  })

  it('has no unused store versions or the unused ElectionHeader', () => {
    for (const file of ['stores/geographyStore.v2.js', 'stores/geographyStore.v3.js', 'Components/Header/ElectionHeader.vue']) {
      expect(existsSync(join(ROOT, file)), file).toBe(false)
    }
  })

  it('keeps the live store and footer that are still imported', () => {
    expect(existsSync(join(ROOT, 'stores/geographyStore.js'))).toBe(true)
    expect(existsSync(join(ROOT, 'Components/Jetstream/NrnaFooter.vue'))).toBe(true)
  })
})
