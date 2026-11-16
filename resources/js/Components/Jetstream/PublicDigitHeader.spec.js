// PBDIGIT-338: header menu behaviour and member navigation.
// jsdom has no layout engine, so widths and overflow are checked in headless Chrome, not here.
import { describe, it, expect, vi, beforeEach, afterEach } from 'vitest'
import { mount } from '@vue/test-utils'
import { reactive, nextTick } from 'vue'

const page = reactive({ url: '/', props: { user: null } })
const navigateHandlers = []
const unsubscribe = vi.fn()

vi.mock('@inertiajs/vue3', () => ({
  usePage: () => page,
  router: {
    post: vi.fn(),
    on: vi.fn((event, handler) => {
      if (event === 'navigate') navigateHandlers.push(handler)
      return unsubscribe
    }),
  },
  Link: { props: ['href'], template: '<a :href="href" @click.prevent><slot /></a>' },
}))

vi.mock('vue-i18n', () => ({
  useI18n: () => ({ t: (key, fallback) => fallback ?? key, locale: { value: 'en' } }),
}))

// Synthetic route state: no real organisation or member data.
let currentParams = {}
let currentName = null
vi.mock('ziggy-js', () => ({
  route: (name, params) => {
    if (name === undefined) {
      return { params: currentParams, current: (n) => n === currentName }
    }
    // Like Ziggy 2.6.1, which throws "'x' parameter is required" when a required parameter is missing (H11).
    for (const [key, value] of Object.entries(params ?? {})) {
      if (value === undefined || value === null || value === '') {
        throw new Error(`Ziggy error: '${key}' parameter is required for route '${name}'.`)
      }
    }
    return `/r/${name}${params ? '/' + Object.values(params).join('/') : ''}`
  },
}))

import PublicDigitHeader from './PublicDigitHeader.vue'
import headerSource from './PublicDigitHeader.vue?raw'
import { router } from '@inertiajs/vue3'
import rootEn from '@/locales/en.json'
import rootDe from '@/locales/de.json'
import rootNp from '@/locales/np.json'
import commonEn from '@/locales/common/en.json'
import commonDe from '@/locales/common/de.json'
import commonNp from '@/locales/common/np.json'

function mountHeader(props = {}) {
  return mount(PublicDigitHeader, {
    props,
    attachTo: document.body,
    global: {
      mocks: { $t: (key, fallback) => fallback ?? key, $page: page },
    },
  })
}

const memberHrefs = (wrapper) => wrapper.findAll('[data-nav="member"]').map((a) => a.attributes('href'))

describe('PublicDigitHeader member navigation', () => {
  beforeEach(() => {
    page.props.user = null
    page.url = '/'
    currentParams = {}
    currentName = null
    navigateHandlers.length = 0
    unsubscribe.mockClear()
  })
  afterEach(() => { document.body.innerHTML = '' })

  it('shows no member links to a guest', () => {
    const w = mountHeader()
    expect(memberHrefs(w)).toEqual([])
  })

  it('shows only "My organisations" when the URL carries no organisation', () => {
    page.props.user = { id: 1, name: 'Test Member', organisation: { slug: 'record-org' } }
    const w = mountHeader()
    expect(memberHrefs(w)).toEqual(['/r/organisations.index'])
  })

  it('adds the organisation pages for the organisation in the URL, not the one on the user record', () => {
    page.props.user = { id: 1, name: 'Test Member', organisation: { slug: 'record-org' } }
    currentParams = { organisation: 'url-org' }
    const w = mountHeader()
    expect(memberHrefs(w)).toEqual([
      '/r/organisations.index',
      '/r/organisations.membership.dashboard/url-org',
      '/r/organisations.elections.index/url-org',
      '/r/organisations.candidacy.create/url-org',
    ])
  })

  it('reads the slug on the organisation home page', () => {
    page.props.user = { id: 1, name: 'Test Member' }
    currentParams = { slug: 'home-org' }
    currentName = 'organisations.show'
    const w = mountHeader()
    expect(memberHrefs(w)).toContain('/r/organisations.elections.index/home-org')
  })

  it('links "My membership" only for the organisation in the URL', async () => {
    page.props.user = { id: 1, name: 'Test Member', organisation: { slug: 'record-org' } }
    const w1 = mountHeader()
    expect(w1.html()).not.toContain('organisations.membership.dashboard')
    currentParams = { organisation: 'url-org' }
    const w2 = mountHeader()
    await w2.find('button[aria-expanded]').trigger('click')
    expect(w2.find('#pd-mobile-menu [href="/r/organisations.membership.dashboard/url-org"]').exists()).toBe(true)
    // Member links never use the organisation on the user record (the demo links still do; pre-existing).
    expect(memberHrefs(w2).some((h) => h.includes('record-org'))).toBe(false)
  })

  it('updates the links after an Inertia visit changes the URL', async () => {
    page.props.user = { id: 1, name: 'Test Member' }
    const w = mountHeader()
    expect(memberHrefs(w)).toHaveLength(1)
    currentParams = { organisation: 'url-org' }
    page.url = '/organisations/url-org'
    await nextTick()
    expect(memberHrefs(w)).toHaveLength(4)
  })
})

describe('PublicDigitHeader phone menu behaviour', () => {
  beforeEach(() => {
    page.props.user = { id: 1, name: 'Test Member' }
    currentParams = {}
    navigateHandlers.length = 0
    unsubscribe.mockClear()
  })
  afterEach(() => { document.body.innerHTML = '' })

  it('links the toggle to the panel it opens', async () => {
    const w = mountHeader()
    const toggle = w.find('button[aria-expanded]')
    expect(toggle.attributes('aria-expanded')).toBe('false')
    await toggle.trigger('click')
    expect(toggle.attributes('aria-expanded')).toBe('true')
    expect(w.find(`#${toggle.attributes('aria-controls')}`).exists()).toBe(true)
  })

  it('closes on Escape and returns focus to the toggle', async () => {
    const w = mountHeader()
    const toggle = w.find('button[aria-expanded]')
    await toggle.trigger('click')
    document.dispatchEvent(new KeyboardEvent('keydown', { key: 'Escape' }))
    await nextTick()
    expect(w.find('#pd-mobile-menu').exists()).toBe(false)
    expect(document.activeElement).toBe(toggle.element)
  })

  it('closes on Inertia navigation, which includes browser back and forward', async () => {
    const w = mountHeader()
    await w.find('button[aria-expanded]').trigger('click')
    expect(navigateHandlers).toHaveLength(1)
    navigateHandlers[0]({ detail: { page: {} } })
    await nextTick()
    expect(w.find('#pd-mobile-menu').exists()).toBe(false)
  })

  it('closes when a member link is followed', async () => {
    const w = mountHeader()
    await w.find('button[aria-expanded]').trigger('click')
    await w.find('#pd-mobile-menu [data-nav="member"]').trigger('click')
    expect(w.find('#pd-mobile-menu').exists()).toBe(false)
  })

  it('closes when the window widens to the desktop breakpoint (1024 px)', async () => {
    const w = mountHeader()
    await w.find('button[aria-expanded]').trigger('click')
    window.innerWidth = 1023
    window.dispatchEvent(new Event('resize'))
    await nextTick()
    expect(w.find('#pd-mobile-menu').exists()).toBe(true)
    window.innerWidth = 1024
    window.dispatchEvent(new Event('resize'))
    await nextTick()
    expect(w.find('#pd-mobile-menu').exists()).toBe(false)
  })

  it('removes the navigation listener on unmount', () => {
    const w = mountHeader()
    w.unmount()
    expect(unsubscribe).toHaveBeenCalledTimes(1)
  })
})

// PBDIGIT-361 step 2 (L-1, Principal decision 4): the language shown is the one the app runs in (the server's),
// not an older choice kept in the browser's localStorage.
describe('PublicDigitHeader language selector', () => {
  afterEach(() => { document.body.innerHTML = ''; localStorage.clear() })

  it('shows the active language, not a stale localStorage choice', () => {
    localStorage.setItem('preferred_locale', 'np')
    const w = mountHeader()
    expect(w.find('select').element.value).toBe('en')
  })
})

// PBDIGIT-361 step 1 (H1, H2): breadcrumb labels are data, never markup. Server breadcrumbs carry organisation names
// (BreadcrumbHelper), which users type; the SEO JSON-LD is built by the server (SeoService), not here.
const HOSTILE = 'Org </script><img src=x onerror=window.__pwned=1>'

describe('PublicDigitHeader breadcrumbs', () => {
  beforeEach(() => {
    page.props.user = null
    page.props.breadcrumbs = undefined
    page.url = '/'
  })
  afterEach(() => { document.body.innerHTML = '' })

  it('renders a hostile label as plain text: no injected element, no client-side JSON-LD (H1)', () => {
    const w = mountHeader({ breadcrumbs: [{ label: 'Home', url: '/' }, { label: HOSTILE, url: null }] })
    expect(w.find('img[onerror]').exists()).toBe(false)
    expect(w.find('script').exists()).toBe(false)
    expect(w.find('[style*="display: none"]').exists()).toBe(false)
    const trail = w.find('nav[data-breadcrumb]')
    expect(trail.exists()).toBe(true)
    expect(trail.text()).toContain(HOSTILE)
  })

  // H2, Principal's option B: the server trail is used when the page sets none; shown only with ≥ 2 items; an item
  // with a URL is a link, one without is text, and only a URL-less last item is the current page.
  const serverTrail = [
    { label: 'Public Digit', url: '/' },
    { label: 'Organisations', url: '/organisations' },
    { label: HOSTILE, url: '/organisations/x' },
  ]

  // H2-B (Principal: option B): the server trail is paused until BreadcrumbHelper sends correct data (55 election*
  // routes, including the start page, got an "Elections" crumb linking to a 404). Re-enabling is a one-line change.
  it('does not show the server trail while it is paused (H2-B)', () => {
    page.props.breadcrumbs = serverTrail
    expect(mountHeader().find('nav[data-breadcrumb]').exists()).toBe(false)
  })

  it('renders a page trail with names as text; URL items are links and none claims to be current', () => {
    const w = mountHeader({ breadcrumbs: serverTrail })
    const trail = w.find('nav[data-breadcrumb]')
    expect(trail.exists()).toBe(true)
    expect(trail.findAll('a').map((a) => a.attributes('href'))).toEqual(['/', '/organisations', '/organisations/x'])
    expect(trail.text()).toContain(HOSTILE)
    expect(w.find('img[onerror]').exists()).toBe(false)
    expect(trail.find('[aria-current]').exists()).toBe(false)
  })

  it('shows no trail when there is only one item', () => {
    expect(mountHeader({ breadcrumbs: [{ label: 'Public Digit', url: '/' }] }).find('nav[data-breadcrumb]').exists()).toBe(false)
  })

  it('lets a page switch the trail off with an explicit empty list', () => {
    page.props.breadcrumbs = serverTrail
    expect(mountHeader({ breadcrumbs: [] }).find('nav[data-breadcrumb]').exists()).toBe(false)
  })

  it('renders a URL-less label as text and marks only the last URL-less item as the current page', () => {
    const w = mountHeader({ breadcrumbs: [{ label: 'Home', url: '/' }, { label: 'Help & Guides', url: null }, { label: 'Membership Modes', url: null }] })
    const trail = w.find('nav[data-breadcrumb]')
    expect(trail.findAll('a').map((a) => a.text())).toEqual(['Home'])
    const current = trail.findAll('[aria-current="page"]')
    expect(current).toHaveLength(1)
    expect(current[0].text()).toBe('Membership Modes')
    expect(trail.text()).toContain('Help & Guides')
  })
})

// PBDIGIT-361 step 3 (H4, H5, H6, H8, H13): header semantics for assistive technology.
const EMOJI = /\p{Extended_Pictographic}/u
// the text a screen reader gets: everything except aria-hidden subtrees
function spokenText(el) {
  const copy = el.cloneNode(true)
  copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove())
  return copy.textContent
}

describe('PublicDigitHeader semantics', () => {
  beforeEach(() => {
    page.props.user = null
    page.props.breadcrumbs = undefined
    page.url = '/'
  })
  afterEach(() => { document.body.innerHTML = '' })

  it('leaves the page its only h1: the brand name is not a heading (H4)', () => {
    const w = mountHeader()
    expect(w.findAll('h1, h2, h3, h4, h5, h6')).toHaveLength(0)
    expect(w.text()).toContain('platform.name')
  })

  it('treats the logo as decorative next to the visible name (H5)', () => {
    expect(mountHeader().find('img').attributes('alt')).toBe('')
  })

  it('keeps every emoji silent for screen readers, signed in and out (H6)', async () => {
    for (const user of [null, { is_platform_admin: true, organisation: { slug: 'org' } }]) {
      page.props.user = user
      const w = mountHeader()
      await w.find('button[aria-expanded]').trigger('click')
      expect(EMOJI.test(spokenText(w.element))).toBe(false)
      w.unmount()
    }
  })

  it('names each language in its own language and tags it (H8)', () => {
    const options = mountHeader().findAll('select option')
    expect(options.map((o) => o.attributes('value'))).toEqual(['de', 'en', 'np'])
    expect(options.map((o) => o.attributes('lang'))).toEqual(['de', 'en', 'ne'])
    expect(options.map((o) => o.text())).toEqual(['Deutsch', 'English', 'नेपाली'])
  })

  it('reserves room on the right for the dropdown arrow, so a full language name is not covered (H8)', () => {
    // headless Firefox at 375 px showed the arrow over the "h" of "Deutsch" with symmetric padding
    const classes = mountHeader().find('select').classes()
    expect(classes).toContain('pr-7')
    expect(classes).toContain('md:pr-8')
  })

  it('never points aria-controls at a menu that is not in the page (H13)', async () => {
    const w = mountHeader()
    const toggle = w.find('button[aria-expanded]')
    const target = () => toggle.attributes('aria-controls')
    expect(target() === undefined || w.find(`#${target()}`).exists()).toBe(true)
    await toggle.trigger('click')
    expect(w.find(`#${target()}`).exists()).toBe(true)
  })
})

// PBDIGIT-361 step 5 (H7, H9, H10, H12): translations, error presentation, hygiene, design tokens.
describe('PublicDigitHeader translations and hygiene', () => {
  const locales = {
    en: { ...rootEn, ...commonEn },
    de: { ...rootDe, ...commonDe },
    np: { ...rootNp, ...commonNp },
  }
  const lookup = (messages, key) => key.split('.').reduce((node, part) => (node && typeof node === 'object' ? node[part] : undefined), messages)

  beforeEach(() => { page.props.user = { is_platform_admin: true, organisation: { slug: 'org' } }; page.props.breadcrumbs = undefined })
  afterEach(() => { document.body.innerHTML = ''; vi.restoreAllMocks(); router.post.mockReset() })

  it('has every key it uses in en, de and np (H7)', () => {
    // only $t('…') / t('…') calls: not current('…') or other identifiers ending in "t"
    const keys = [...new Set([...headerSource.matchAll(/(?<![\w.])\$?t\('([a-z_]+\.[a-z_.]+)'/g)].map((m) => m[1]))]
    expect(keys.length).toBeGreaterThan(20)
    const missing = Object.entries(locales).flatMap(([lang, messages]) =>
      keys.filter((k) => typeof lookup(messages, k) !== 'string').map((k) => `${lang}:${k}`))
    expect(missing).toEqual([])
  })

  it('has no hard-coded English labels (H7)', () => {
    const w = mountHeader({ breadcrumbs: [{ label: 'A', url: '/' }, { label: 'B', url: null }] })
    const reset = w.findAll('button').find((b) => b.attributes('aria-label')?.includes('reset'))
    expect(reset.attributes('aria-label')).toBe('common.reset_language')
    expect(reset.attributes('title')).toBe('common.reset_language')
    expect(w.find('nav[data-breadcrumb]').attributes('aria-label')).toBe('common.breadcrumb')
    expect(w.text()).toContain('navigation.platform_admin')
    expect(w.text()).not.toContain('Platform Admin')
  })

  it('shows a failed logout inline, in the page language, without a blocking alert (H9)', async () => {
    const alert = vi.spyOn(window, 'alert').mockImplementation(() => {})
    router.post.mockImplementation((_url, _data, options) => { options.onError?.({}); options.onFinish?.() })
    const w = mountHeader()
    await w.findAll('button').find((b) => b.text().includes('navigation.logout')).trigger('click')
    expect(alert).not.toHaveBeenCalled()
    const message = w.find('[role="alert"]')
    expect(message.exists()).toBe(true)
    expect(message.text()).toBe('navigation.logout_failed')
  })

  it('writes no debug output and uses only semantic colour tokens (H10, H12)', () => {
    expect(headerSource).not.toMatch(/console\.(log|debug|info)\(/)
    expect(headerSource).not.toMatch(/\b(?:text|bg|border|ring|from|to)-purple-\d/)
  })
})

// PBDIGIT-361 step 6, H11 (Principal decision 6): demo links that need an organisation are hidden when the user has
// none; "Try demo" then falls back to the existing, verified public demo (public-demo.start, no auth or guest limit).
describe('PublicDigitHeader demo links (H11)', () => {
  beforeEach(() => {
    page.props.user = null
    page.url = '/'
    currentParams = {}
    currentName = null
    navigateHandlers.length = 0
  })
  afterEach(() => { document.body.innerHTML = '' })

  const hrefs = (w) => w.findAll('a').map((a) => a.attributes('href'))
  const openMenu = async (w) => { await w.find('button[aria-expanded]').trigger('click') }

  it('renders for a signed-in user without an organisation, without organisation demo links', async () => {
    page.props.user = { id: 1, name: 'Test Member', organisation: null }
    const w = mountHeader()
    await openMenu(w)
    expect(hrefs(w).filter((h) => h.startsWith('/r/demo-result.index'))).toEqual([])
    expect(hrefs(w).filter((h) => h.startsWith('/r/election.demo.start'))).toEqual([])
    expect(hrefs(w).filter((h) => h === '/r/public-demo.start')).toHaveLength(2) // desktop + phone CTA
  })

  it('keeps the organisation demo links for a member with an organisation', async () => {
    page.props.user = { id: 1, name: 'Test Member', organisation: { slug: 'org-a' } }
    const w = mountHeader()
    await openMenu(w)
    expect(hrefs(w).filter((h) => h === '/r/demo-result.index/org-a')).toHaveLength(2)
    expect(hrefs(w).filter((h) => h === '/r/election.demo.start/org-a')).toHaveLength(2)
    expect(hrefs(w)).not.toContain('/r/public-demo.start')
  })

  it('gives a guest the public demo and no demo result link', async () => {
    const w = mountHeader()
    await openMenu(w)
    expect(hrefs(w).filter((h) => h.startsWith('/r/demo-result'))).toEqual([])
    expect(hrefs(w).filter((h) => h === '/r/public-demo.start')).toHaveLength(2)
  })
})
