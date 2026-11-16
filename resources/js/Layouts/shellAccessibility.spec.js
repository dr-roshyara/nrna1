// PBDIGIT-361 step 2 (K1, H3; Principal decisions 3 and 4): the shell's navigation accessibility and language sync.
// Synthetic DOM and a fake Inertia router; no real pages or user data.
import { describe, it, expect, beforeEach } from 'vitest'
import { ref, nextTick } from 'vue'
import { installShellAccessibility, toHtmlLang, ANNOUNCER_ID } from './shellAccessibility'

function fakeRouter() {
  const handlers = {}
  return {
    on: (event, fn) => { (handlers[event] ||= []).push(fn); return () => {} },
    navigate: (url, locale = 'de') => (handlers.navigate || []).forEach((fn) => fn({ detail: { page: { url, props: { locale } } } })),
  }
}
const settle = () => new Promise((resolve) => setTimeout(resolve, 60))
const announcer = () => document.getElementById(ANNOUNCER_ID)

function setup(locale = 'de') {
  const router = fakeRouter()
  const i18n = { global: { locale: ref(locale) } }
  installShellAccessibility({ router, i18n })
  return { router, i18n }
}

beforeEach(() => {
  document.body.innerHTML = '<main id="main-content"><h1>Page A</h1><input id="field"></main>'
  document.title = 'A - Public Digit'
  document.documentElement.lang = ''
})

describe('toHtmlLang', () => {
  it('maps the app locale to a valid language tag (np is Nepali: ne)', () => {
    expect(toHtmlLang('np')).toBe('ne')
    expect(toHtmlLang('de')).toBe('de')
    expect(toHtmlLang('en')).toBe('en')
  })
})

describe('language (H3, L-1)', () => {
  it('keeps <html lang> equal to the displayed language, also after a switch', async () => {
    const { i18n } = setup('de')
    expect(document.documentElement.lang).toBe('de')
    i18n.global.locale.value = 'np'
    await nextTick()
    expect(document.documentElement.lang).toBe('ne')
  })

  it('takes the language the server chose after every visit', async () => {
    const { router, i18n } = setup('de')
    router.navigate('/a', 'en')
    await nextTick()
    expect(i18n.global.locale.value).toBe('en')
    expect(document.documentElement.lang).toBe('en')
  })
})

describe('focus and announcement after navigation (K1)', () => {
  it('does nothing on the first page load: no stolen focus, no announcement', async () => {
    const { router } = setup()
    router.navigate('/a')
    await settle()
    expect(document.activeElement).toBe(document.body)
    expect(announcer()?.textContent ?? '').toBe('')
  })

  it('moves focus to the new page heading and announces its title once', async () => {
    const { router } = setup()
    router.navigate('/a')
    await settle()
    document.body.innerHTML = '<main id="main-content"><h1>Page B</h1></main>'
    document.title = 'B - Public Digit'
    router.navigate('/b')
    await settle()
    const h1 = document.querySelector('h1')
    expect(document.activeElement).toBe(h1)
    expect(h1.getAttribute('tabindex')).toBe('-1')
    const live = announcer()
    expect(live.getAttribute('role')).toBe('status')
    expect(live.getAttribute('aria-live')).toBe('polite')
    expect(live.textContent).toBe('B - Public Digit')
    expect(document.querySelectorAll(`#${ANNOUNCER_ID}`)).toHaveLength(1)
  })

  it('falls back to <main> when the page has no h1', async () => {
    const { router } = setup()
    router.navigate('/a')
    await settle()
    document.body.innerHTML = '<main id="main-content"><p>No heading</p></main>'
    router.navigate('/c')
    await settle()
    expect(document.activeElement).toBe(document.querySelector('main'))
  })

  it('leaves focus alone when the URL is unchanged (e.g. a form posted back with errors)', async () => {
    const { router } = setup()
    router.navigate('/a')
    await settle()
    const field = document.getElementById('field')
    field.focus()
    router.navigate('/a')
    await settle()
    expect(document.activeElement).toBe(field)
  })
})
