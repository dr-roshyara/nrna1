// Shared file walking for the PBDIGIT-361 step 8 guards (node environment; no Vue, no jsdom).
import { readdirSync, readFileSync } from 'node:fs'
import { join, relative } from 'node:path'

export const REPO = join(__dirname, '../../..')
export const JS_ROOT = join(REPO, 'resources/js')

export function walk(dir, keep = () => true) {
  return readdirSync(dir, { withFileTypes: true }).flatMap((entry) => {
    const path = join(dir, entry.name)
    if (entry.isDirectory()) return entry.name === 'node_modules' ? [] : walk(path, keep)
    return keep(path) ? [path] : []
  })
}

export const rel = (path) => relative(REPO, path)
export const read = (path) => readFileSync(path, 'utf-8')
export const known = JSON.parse(read(join(__dirname, 'known-frontend-gaps.json')))
