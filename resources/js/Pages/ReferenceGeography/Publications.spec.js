// F4.2 (PBDIGIT-370): Reference Geography publication history, consuming Session A's committed G-M2 contract
// (2ca91c381; guide 38 §2; GeographyPublicationsHttpTest::test_history_*): GET geography.publications ->
// ReferenceGeography/Publications with common props + { entries[] (ascending, after < p <= position), nextAfter }.
// Synthetic page data only; shapes copied from ExplorerPageData::entry.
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
  route: (name, params) => `/r/${name}/${params.position}?after=${params.after}&date=${params.date}`,
}))

import Publications from './Publications.vue'
import pageSource from './Publications.vue?raw'
import cardSource from '@/Components/ReferenceGeography/PublicationEntryCard.vue?raw'

const knownAt = { position: 12, latestUrl: '/geography?date=2020-01-01', explorerUrl: '/geography/k/12?date=2020-01-01' }
const common = { knownAt, validDate: '2020-01-01', language: 'en' }

function mountPage(props, locale = 'en') {
  const i18n = createI18n({
    legacy: false, locale, fallbackLocale: 'en',
    messages: { en: { pages: { 'reference-geography': en } }, de: { pages: { 'reference-geography': de } }, np: { pages: { 'reference-geography': np } } },
  })
  return mount(Publications, { props, global: { plugins: [i18n], stubs: { PublicDigitLayout: { template: '<div data-layout><slot /></div>' } } } })
}

const entry = (position, over = {}) => ({
  position, recordedAt: '2026-11-16 10:41:03.12+00', kind: 'revision', noticeKind: null,
  concernsPosition: null, correctsPosition: null, claimKinds: ['EXISTENCE', 'SOURCE_NAME'],
  subjects: [{ unitId: `u${position}`, label: { value: `Sampleville ${position}`, kind: 'source', language: 'en' }, placeUrl: `/geography/k/12/places/u${position}?date=2020-01-01` }],
  merges: [], detailUrl: `/geography/k/12/publications/${position}?date=2020-01-01`, ...over,
})

describe('Publication history (F4.2)', () => {
  it('has one h1, a link back to the explorer and the known-at banner', () => {
    const w = mountPage({ ...common, entries: [entry(3)], nextAfter: null })
    expect(w.findAll('h1')).toHaveLength(1)
    expect(w.find('h1').text()).toBe('Publication history')
    expect(w.find('[data-back]').attributes('href')).toBe('/geography/k/12?date=2020-01-01')
    expect(w.text()).toContain('As officially known at publication 12')
  })

  it('lists the entries in the order the backend gives, each titled and linked to its detail page', () => {
    const w = mountPage({ ...common, entries: [entry(3), entry(5)], nextAfter: null })
    const items = w.findAll('[data-publication]')
    expect(items.map((i) => i.find('h2').text())).toEqual(['Publication 3', 'Publication 5'])
    expect(items[0].find('h2 a').attributes('href')).toBe('/geography/k/12/publications/3?date=2020-01-01')
  })

  it('shows a revision: kind, recorded time, published facts as words and its places as links', () => {
    const item = mountPage({ ...common, entries: [entry(3)], nextAfter: null }).find('[data-publication]')
    expect(item.text()).toContain('Revision')
    expect(item.text()).toContain('Recorded 2026-11-16 10:41:03.12+00')
    expect(item.text()).toContain('Published facts: Existence, Source name')
    const place = item.find('[data-subject] a')
    expect(place.attributes('href')).toBe('/geography/k/12/places/u3?date=2020-01-01')
    expect(place.find('[data-label-value]').classes()).toContain('underline')
  })

  it('shows a notice with its kind and the publication it concerns, and a correction with what it corrects', () => {
    const w = mountPage({ ...common, entries: [
      entry(4, { kind: 'notice', noticeKind: 'finding', concernsPosition: 3, claimKinds: [], subjects: [] }),
      entry(6, { correctsPosition: 3 }),
    ], nextAfter: null })
    const [notice, correction] = w.findAll('[data-publication]')
    expect(notice.text()).toContain('Notice: Finding')
    expect(notice.text()).toContain('Concerns publication 3')
    expect(notice.text()).toContain('No places named')
    expect(correction.text()).toContain('Corrects publication 3')
  })

  it('shows an unknown fact kind as received and counts merges', () => {
    const item = mountPage({ ...common, entries: [entry(3, { claimKinds: ['NEW_KIND'], merges: [{ identity: 'a', canonical: 'b' }, { identity: 'c', canonical: null }] })], nextAfter: null }).find('[data-publication]')
    expect(item.text()).toContain('Published facts: NEW_KIND')
    expect(item.text()).toContain('2 merges')
  })

  it('links the next page with after = nextAfter at the same position and date, only when the backend gives one', () => {
    const w = mountPage({ ...common, entries: [entry(3), entry(5)], nextAfter: 5 })
    expect(w.find('[data-next]').attributes('href')).toBe('/r/geography.publications/12?after=5&date=2020-01-01')
    expect(mountPage({ ...common, entries: [entry(3)], nextAfter: null }).find('[data-next]').exists()).toBe(false)
  })

  it('offers the start of the history at the same position and date', () => {
    const w = mountPage({ ...common, entries: [entry(9)], nextAfter: null })
    expect(w.find('[data-first]').attributes('href')).toBe('/r/geography.publications/12?after=0&date=2020-01-01')
  })

  it('shows an empty state as an h2 when no publication is in this range', () => {
    const w = mountPage({ ...common, entries: [], nextAfter: null })
    expect(w.findAll('[data-publication]')).toHaveLength(0)
    expect(w.find('h2').text()).toBe('No publications in this range.')
  })

  it.each([['de', 'Veröffentlichungsverlauf', 'Überarbeitung'], ['np', 'प्रकाशन इतिहास', 'संशोधन']])('is translated in %s', (locale, title, revision) => {
    const w = mountPage({ ...common, entries: [entry(3)], nextAfter: null }, locale)
    expect(w.find('h1').text()).toBe(title)
    expect(w.find('[data-publication]').text()).toContain(revision)
  })

  it('renders no HTML from data and fetches nothing outside Inertia', () => {
    for (const src of [pageSource, cardSource]) expect(src).not.toMatch(/v-html|innerHTML|fetch\(|axios/)
  })
})
