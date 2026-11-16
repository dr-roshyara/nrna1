// Product positioning (Principal, 2026-11-16; .claude/MEMORY.md): PublicDigit is a digitalisation platform for
// organisations and political parties; online voting is one option, not the product. The tagline shown under the
// brand in the header, footer and admin layout (platform.tagline) says so — wording chosen by the Principal: option B.
import { describe, it, expect } from 'vitest'
import en from './en.json'
import de from './de.json'
import np from './np.json'

describe('platform tagline (positioning)', () => {
  it('uses the wording the Principal chose (option B) in en, de and np', () => {
    expect(en.platform.tagline).toBe('Digitalisation for organisations and political parties')
    expect(de.platform.tagline).toBe('Digitalisierung für Organisationen und Parteien')
    expect(np.platform.tagline).toBe('संस्था र राजनीतिक दलहरूका लागि डिजिटलीकरण')
  })

  it('no longer calls PublicDigit a voting platform', () => {
    for (const tagline of [en.platform.tagline, de.platform.tagline, np.platform.tagline]) {
      expect(tagline).not.toMatch(/voting platform|Wahlplattform|मतदान प्लेटफर्म/i)
    }
  })
})
