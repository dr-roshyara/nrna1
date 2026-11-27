// PBDIGIT-419 S-6d (plan §15): the page where a signed-in person redeems a claim code (the founding registrar's
// one-time code, or an ordinary claim code). Backend contract (RedeemClaimController): GET identity.claims.redeem
// renders Identity/RedeemClaim; POST identity.claims.redeem.store redirects back with
//   - errors.code        — ANY refusal (one neutral message, PI-8; the server's text is never shown, the page's own is),
//   - errors.unavailable — Identity could not answer,
//   - shared prop success === 'redeemed' on success.
// Synthetic data only. The layout is stubbed (jsdom has no layout engine).
import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import { createI18n } from 'vue-i18n'
import en from '@/locales/pages/identity-redeem/en.json'
import de from '@/locales/pages/identity-redeem/de.json'
import np from '@/locales/pages/identity-redeem/np.json'

const formPost = vi.fn()
let nextErrors = {}
let nextProcessing = false
let sharedProps = {}
vi.mock('@inertiajs/vue3', async () => {
  const { reactive } = await import('vue')
  return {
    Head: { props: ['title'], template: '<span data-head :title="title" />' },
    usePage: () => ({ props: sharedProps }),
    useForm: (data) => {
      const form = reactive({ ...data, errors: { ...nextErrors }, processing: nextProcessing })
      form.post = (url, options) => formPost(url, { code: form.code }, options)
      form.reset = vi.fn()
      return form
    },
  }
})
vi.mock('ziggy-js', () => ({ route: (name) => `/r/${name}` }))

import RedeemClaim from './RedeemClaim.vue'
import source from './RedeemClaim.vue?raw'

function mountPage(locale = 'en', attachTo = undefined) {
  const i18n = createI18n({
    legacy: false, locale, fallbackLocale: 'en',
    messages: { en: { pages: { 'identity-redeem': en } }, de: { pages: { 'identity-redeem': de } }, np: { pages: { 'identity-redeem': np } } },
  })
  return mount(RedeemClaim, { attachTo, global: { plugins: [i18n], stubs: { PublicDigitLayout: { template: '<div data-layout><slot /></div>' } } } })
}

beforeEach(() => { formPost.mockClear(); nextErrors = {}; nextProcessing = false; sharedProps = {} })

describe('RedeemClaim page (S-6d)', () => {
  it('has one h1 and a labelled code field suited to one-time codes', () => {
    const w = mountPage()
    expect(w.findAll('h1')).toHaveLength(1)
    expect(w.find('h1').text()).toBe(en.title)
    const input = w.find('input')
    expect(input.exists()).toBe(true)
    expect(w.find(`label[for="${input.attributes('id')}"]`).exists()).toBe(true)
    expect(input.attributes('autocomplete')).toBe('one-time-code')
  })

  it('posts the typed code through Inertia to the named route, keeping the scroll position', async () => {
    const w = mountPage()
    await w.find('input').setValue('ABCD-EFGH')
    await w.find('form').trigger('submit')
    expect(formPost).toHaveBeenCalledTimes(1)
    const [url, payload, options] = formPost.mock.calls[0]
    expect(url).toBe('/r/identity.claims.redeem.store')
    expect(payload).toEqual({ code: 'ABCD-EFGH' })
    expect(options.preserveScroll).toBe(true)
    expect(typeof options.onFinish).toBe('function')
  })

  it('shows its own neutral message for any refusal, never the server text, and announces it', () => {
    nextErrors = { code: 'SERVER TEXT MUST NOT APPEAR' }
    const w = mountPage()
    const alert = w.find('[role="alert"]')
    expect(alert.exists()).toBe(true)
    expect(alert.text()).toContain(en.refused)
    expect(w.text()).not.toContain('SERVER TEXT MUST NOT APPEAR')
    expect(w.find('input').attributes('aria-invalid')).toBe('true')
  })

  it('says "try again later" when Identity could not answer', () => {
    nextErrors = { unavailable: 'unavailable' }
    const w = mountPage()
    expect(w.find('[role="alert"]').text()).toContain(en.unavailable)
  })

  it('confirms a redemption without naming any organisation, and hides the form', () => {
    sharedProps = { success: 'redeemed' }
    const w = mountPage()
    const status = w.find('[role="status"]')
    expect(status.exists()).toBe(true)
    expect(status.text()).toContain(en.success)
    expect(w.find('form').exists()).toBe(false)
  })

  it('moves focus to the success message, so keyboard and screen-reader users land on it (review S6d-13)', async () => {
    sharedProps = { success: 'redeemed' }
    const host = document.createElement('div')
    document.body.appendChild(host)
    const w = mountPage('en', host)
    await w.vm.$nextTick()
    const status = w.find('[role="status"]')
    expect(status.attributes('tabindex')).toBe('-1')
    expect(document.activeElement).toBe(status.element)
    w.unmount()
    host.remove()
  })

  it('adds no <main> of its own: the layout already provides the main landmark (review S6d-4)', () => {
    expect(source).not.toMatch(/<main\b/)
  })

  it('marks the button busy while posting', () => {
    nextProcessing = true
    const w = mountPage()
    expect(w.find('button[type="submit"]').attributes('aria-busy')).toBe('true')
  })

  it('is translated into German and Nepali with exactly the same keys', () => {
    const keys = (o, p = '') => Object.entries(o).flatMap(([k, v]) => (typeof v === 'object' ? keys(v, `${p}${k}.`) : [`${p}${k}`])).sort()
    expect(keys(de)).toEqual(keys(en))
    expect(keys(np)).toEqual(keys(en))
    expect(mountPage('de').find('h1').text()).toBe(de.title)
  })

  it('uses semantic colour tokens only and the canonical components', () => {
    expect(source).not.toMatch(/\b(?:bg|text|border|from|to)-(?:blue|red|green|gray|indigo|yellow)-\d/)
    expect(source).toMatch(/import Button from '@\/Components\/Button.vue'/)
    expect(source).toMatch(/import Input from '@\/Components\/Input.vue'/)
    expect(source).not.toMatch(/<button\b/)
  })
})
