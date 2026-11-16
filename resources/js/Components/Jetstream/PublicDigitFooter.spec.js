// PBDIGIT-362 (Principal: option A): the footers offer no newsletter sign-up until the Newsletter context publishes a
// real one. The old form sent nothing, yet showed a "success" alert, implying a subscription and consent that were
// never recorded (consent belongs to the backend, D-213). Supersedes the step-4 L2 label test: the field is gone.
import { describe, it, expect, vi, afterEach } from 'vitest'
import { mount } from '@vue/test-utils'
import PublicDigitFooter from './PublicDigitFooter.vue'
import NrnaFooter from './NrnaFooter.vue'

const mocks = { $t: (key) => `t:${key}` }

afterEach(() => vi.restoreAllMocks())

describe.each([
  ['PublicDigitFooter', PublicDigitFooter],
  ['NrnaFooter', NrnaFooter],
])('%s newsletter (PBDIGIT-362)', (_, Footer) => {
  it('has no e-mail field and no sign-up button', () => {
    const w = mount(Footer, { global: { mocks } })
    expect(w.find('input[type="email"]').exists()).toBe(false)
    expect(w.findAll('button').some((b) => /newsletter_signup|Sign Up|Anmelden/.test(b.text()))).toBe(false)
  })

  it('cannot report a subscription: no sign-up method remains', () => {
    const w = mount(Footer, { global: { mocks } })
    expect(typeof w.vm.subscribeNewsletter).toBe('undefined')
  })
})

// PBDIGIT-361 step 6, L3 (Principal decision 7): the GitHub, Twitter and LinkedIn icons pointed to "#", a link that
// goes nowhere. They are removed until real addresses exist.
describe.each([
  ['PublicDigitFooter', PublicDigitFooter],
  ['NrnaFooter', NrnaFooter],
])('%s links (L3)', (_, Footer) => {
  it('has no placeholder link and no social icons without an address', () => {
    const w = mount(Footer, { global: { mocks } })
    expect(w.findAll('a[href="#"]')).toHaveLength(0)
    expect(w.findAll('a').filter((a) => /GitHub|Twitter|LinkedIn/.test(a.attributes('aria-label') ?? ''))).toHaveLength(0)
  })
})
