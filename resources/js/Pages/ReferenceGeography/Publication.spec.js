// F4.3 (PBDIGIT-370): one Reference Geography publication and its D-90 approval status, consuming Session A's committed
// G-M2 contract (2ca91c381; guide 38 §3; GeographyPublicationsHttpTest::test_publication_detail_*):
// GET geography.publication -> ReferenceGeography/Publication with common props + { entry, approval }.
// approval = { status, knownAt, correctedAt, events[{position, event}] } or null for a notice. Synthetic data only.
import { describe, it, expect, vi } from 'vitest'
import { mount } from '@vue/test-utils'
import { createI18n } from 'vue-i18n'
import en from '@/locales/pages/reference-geography/en.json'
import de from '@/locales/pages/reference-geography/de.json'
import np from '@/locales/pages/reference-geography/np.json'

vi.mock('@inertiajs/vue3', () => ({
  Link: { props: ['href'], template: '<a :href="href"><slot /></a>' },
  Head: { props: ['title'], template: '<span data-head :title="title" />' },
}))
vi.mock('ziggy-js', () => ({
  route: (name, p) => (name === 'geography.publications'
    ? `/r/publications/${p.position}?date=${p.date}`
    : `/r/publication/${p.position}/${p.publication}?date=${p.date}`),
}))

import Publication from './Publication.vue'
import pageSource from './Publication.vue?raw'

const knownAt = { position: 14, latestUrl: '/geography?date=2020-01-01', explorerUrl: '/geography/k/14?date=2020-01-01' }
const common = { knownAt, validDate: '2020-01-01', language: 'en' }

function mountPage(props, locale = 'en') {
  const i18n = createI18n({
    legacy: false, locale, fallbackLocale: 'en',
    messages: { en: { pages: { 'reference-geography': en } }, de: { pages: { 'reference-geography': de } }, np: { pages: { 'reference-geography': np } } },
  })
  return mount(Publication, { props, global: { plugins: [i18n], stubs: { PublicDigitLayout: { template: '<div data-layout><slot /></div>' } } } })
}

const entry = (over = {}) => ({
  position: 11, recordedAt: '2026-11-16 10:41:03.12+00', kind: 'revision', noticeKind: null,
  concernsPosition: null, correctsPosition: null, claimKinds: ['EXISTENCE'],
  subjects: [{ unitId: 'u1', label: { value: 'Sampleville', kind: 'source', language: 'en' }, placeUrl: '/geography/k/14/places/u1?date=2020-01-01' }],
  merges: [], detailUrl: '/geography/k/14/publications/11?date=2020-01-01', ...over,
})
const approval = (over = {}) => ({ status: 'approved', knownAt: 14, correctedAt: null, events: [], ...over })

describe('Publication detail (F4.3)', () => {
  it('has one h1 naming the publication, the banner, and a link back to the history at the same position and date', () => {
    const w = mountPage({ ...common, entry: entry(), approval: approval() })
    expect(w.findAll('h1')).toHaveLength(1)
    expect(w.find('h1').text()).toBe('Publication 11')
    expect(w.findAll('h2').map((h) => h.text())).not.toContain('Publication 11')
    expect(w.text()).toContain('As officially known at publication 14')
    expect(w.find('[data-back]').attributes('href')).toBe('/r/publications/14?date=2020-01-01')
  })

  it('shows the publication itself: kind, facts and its places as links', () => {
    const w = mountPage({ ...common, entry: entry(), approval: approval() })
    expect(w.text()).toContain('Revision')
    expect(w.text()).toContain('Published facts: Existence')
    expect(w.find('[data-subject] a').attributes('href')).toBe('/geography/k/14/places/u1?date=2020-01-01')
  })

  it('shows the approval status as text, as known at the pinned position, and says when there is no finding', () => {
    const section = mountPage({ ...common, entry: entry(), approval: approval() }).find('[data-approval]')
    expect(section.find('h2').text()).toBe('Approval status')
    expect(section.find('[data-status]').text()).toBe('Approved')
    expect(section.text()).toContain('As known at publication 14')
    expect(section.text()).toContain('No findings recorded.')
  })

  it('names every approval status the contract defines, and shows an unknown one as received', () => {
    const words = { approved: 'Approved', 'approval-defective': 'Approval defective', confirmed: 'Confirmed', corrected: 'Corrected', 'finding-closed': 'Finding closed', 'new-status': 'new-status' }
    for (const [status, text] of Object.entries(words)) {
      expect(mountPage({ ...common, entry: entry(), approval: approval({ status }) }).find('[data-status]').text()).toBe(text)
    }
  })

  it('lists the events in the backend order, as words, each linked to its publication, and the correcting publication', () => {
    const section = mountPage({ ...common, entry: entry(), approval: approval({
      status: 'corrected', correctedAt: 13,
      events: [{ position: 12, event: 'finding' }, { position: 13, event: 'correction' }],
    }) }).find('[data-approval]')
    const events = section.findAll('[data-event]')
    expect(events.map((e) => e.text())).toEqual(['Publication 12: Finding recorded', 'Publication 13: Corrected'])
    expect(events[0].find('a').attributes('href')).toBe('/r/publication/14/12?date=2020-01-01')
    expect(section.text()).toContain('Corrected by publication 13')
  })

  it('says that a notice has no approval status of its own when approval is null', () => {
    const w = mountPage({ ...common, entry: entry({ kind: 'notice', noticeKind: 'finding', concernsPosition: 9, claimKinds: [], subjects: [] }), approval: null })
    expect(w.text()).toContain('Notice: Finding')
    expect(w.text()).toContain('Concerns publication 9')
    expect(w.find('[data-approval]').text()).toContain('A notice has no approval status of its own.')
    expect(w.find('[data-status]').exists()).toBe(false)
  })

  it.each([['de', 'Veröffentlichung 11', 'Freigegeben'], ['np', 'प्रकाशन 11', 'स्वीकृत']])('is translated in %s', (locale, title, status) => {
    const w = mountPage({ ...common, entry: entry(), approval: approval() }, locale)
    expect(w.find('h1').text()).toBe(title)
    expect(w.find('[data-status]').text()).toBe(status)
  })

  it('renders no HTML from data and fetches nothing outside Inertia', () => {
    expect(pageSource).not.toMatch(/v-html|innerHTML|fetch\(|axios/)
  })
})
