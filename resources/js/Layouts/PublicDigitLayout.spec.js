// PBDIGIT-361 step 2 (L4): the target shell starts with a "skip to content" link that lands on <main>.
import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import en from '@/locales/common/en.json'
import de from '@/locales/common/de.json'
import np from '@/locales/common/np.json'
import PublicDigitLayout from './PublicDigitLayout.vue'

function mountLayout() {
  return mount(PublicDigitLayout, {
    slots: { default: '<h1>Page</h1><a href="/x">Content link</a>' },
    global: {
      stubs: { PublicDigitHeader: { template: '<header><a href="/">Home</a></header>' }, PublicDigitFooter: { template: '<footer />' } },
      mocks: { $t: (key) => `t:${key}` },
    },
  })
}

describe('PublicDigitLayout skip link (L4)', () => {
  it('is the first focusable element and points to the main content', () => {
    const w = mountLayout()
    const first = w.find('a, button, input, select, textarea, [tabindex]')
    expect(first.attributes('href')).toBe('#main-content')
    expect(first.text()).toBe('t:common.skip_to_content')
  })

  it('lands on <main>, which can take focus', () => {
    const main = mountLayout().find('main')
    expect(main.attributes('id')).toBe('main-content')
    expect(main.attributes('tabindex')).toBe('-1')
  })

  it('has the label in en, de and np', () => {
    for (const messages of [en, de, np]) {
      expect(typeof messages.common.skip_to_content).toBe('string')
      expect(messages.common.skip_to_content.length).toBeGreaterThan(0)
    }
  })
})
