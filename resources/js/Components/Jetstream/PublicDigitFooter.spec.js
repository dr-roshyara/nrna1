// PBDIGIT-361 step 4 (L2): the footer's newsletter e-mail field has an accessible name (WCAG 1.3.1, 4.1.2);
// a placeholder alone is not a label.
import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import en from '@/locales/en.json'
import de from '@/locales/de.json'
import np from '@/locales/np.json'
import PublicDigitFooter from './PublicDigitFooter.vue'

const mountFooter = () => mount(PublicDigitFooter, { global: { mocks: { $t: (key) => `t:${key}` } } })

describe('PublicDigitFooter newsletter field (L2)', () => {
  it('is labelled by a <label> linked through for/id', () => {
    const w = mountFooter()
    const input = w.find('input[type="email"]')
    const id = input.attributes('id')
    expect(id).toBeTruthy()
    const label = w.find(`label[for="${id}"]`)
    expect(label.exists()).toBe(true)
    expect(label.text()).toBe('t:footer.newsletter_email_label')
  })

  it('has the label text in en, de and np', () => {
    for (const messages of [en, de, np]) {
      expect(typeof messages.footer.newsletter_email_label).toBe('string')
      expect(messages.footer.newsletter_email_label.length).toBeGreaterThan(0)
    }
  })
})
