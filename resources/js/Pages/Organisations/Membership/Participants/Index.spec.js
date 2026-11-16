// F1-2 (PBDIGIT-366): the participants pagination renders no HTML (baseline rule S-1).
// Laravel's paginator sends links as [previous, ...pages and '...', next]; the previous/next labels come from
// resources/lang/<locale>/pagination.php ("&laquo; Previous"), which is why the page used v-html. The page now maps
// the first and last link by position to its own translated words and renders every other label as plain text.
import { describe, it, expect, vi, afterEach } from 'vitest'
import { mount } from '@vue/test-utils'
import { ref } from 'vue'

const locale = ref('en')
vi.mock('vue-i18n', () => ({ useI18n: () => ({ locale }) }))
vi.mock('@inertiajs/vue3', () => ({
  router: { delete: vi.fn(), get: vi.fn() },
  Link: { props: ['href'], template: '<a :href="href"><slot /></a>' },
}))
vi.mock('@/Layouts/ElectionLayout.vue', () => ({ default: { template: '<div><slot /></div>' } }))

import ParticipantsIndex from './Index.vue'
import source from './Index.vue?raw'

// Synthetic data only: no real organisation or person.
const link = (label, url, active = false) => ({ label, url, active })
function participants(links) {
  return { data: [], last_page: 3, links }
}
function mountPage(links) {
  return mount(ParticipantsIndex, {
    props: { organisation: { slug: 'sample-org', name: 'Sample Org' }, participants: participants(links) },
    global: { mocks: { $page: { props: { flash: {} } } } },
  })
}
const pager = (w) => w.find('[data-pagination]')

const standardLinks = [
  link('&laquo; Previous', null),
  link('1', '/p?page=1', true),
  link('2', '/p?page=2'),
  link('...', null),
  link('3', '/p?page=3'),
  link('Next &raquo;', '/p?page=2'),
]

afterEach(() => { locale.value = 'en'; delete window.__pwned })

describe('Participants pagination (F1-2, S-1)', () => {
  it('renders a hostile label as literal text: no element is created and no handler runs', () => {
    const hostile = '<img src=x onerror="window.__pwned=1">'
    const w = mountPage([link('&laquo; Previous', null), link(hostile, '/p?page=1'), link('Next &raquo;', null)])
    // The page itself has no <img>, so any <img> anywhere was injected by the label.
    expect(w.find('img').exists()).toBe(false)
    expect(w.text()).toContain(hostile)
    expect(window.__pwned).toBeUndefined()
  })

  it('shows previous and next in the page language, never the raw HTML entities', () => {
    const w = mountPage(standardLinks)
    const items = pager(w).findAll('a')
    expect(items[0].text()).toContain('Previous')
    expect(items.at(-1).text()).toContain('Next')
    expect(pager(w).text()).not.toMatch(/&laquo;|&raquo;/)
    expect(pager(w).findAll('[aria-hidden="true"]').map((s) => s.text())).toEqual(['«', '»'])
  })

  it('translates previous and next for German and Nepali users', () => {
    locale.value = 'de'
    let items = pager(mountPage(standardLinks)).findAll('a')
    expect(items[0].text()).toContain('Zurück')
    expect(items.at(-1).text()).toContain('Weiter')
    locale.value = 'np'
    items = pager(mountPage(standardLinks)).findAll('a')
    expect(items[0].text()).toContain('अघिल्लो')
    expect(items.at(-1).text()).toContain('अर्को')
  })

  it('keeps page numbers, the gap and the links working, and marks the current page', () => {
    const items = pager(mountPage(standardLinks)).findAll('a')
    expect(items.map((a) => a.text().trim())).toEqual(['« Previous', '1', '2', '...', '3', 'Next »'])
    expect(items[2].attributes('href')).toBe('/p?page=2')
    expect(items[1].attributes('aria-current')).toBe('page')
    expect(items.filter((a) => a.attributes('aria-current')).length).toBe(1)
  })

  it('is a labelled navigation region', () => {
    expect(pager(mountPage(standardLinks)).element.tagName).toBe('NAV')
    expect(pager(mountPage(standardLinks)).attributes('aria-label')).toBe('Pagination')
  })

  it('uses no v-html or innerHTML anywhere in the page', () => {
    expect(source).not.toMatch(/v-html|innerHTML/)
  })
})
