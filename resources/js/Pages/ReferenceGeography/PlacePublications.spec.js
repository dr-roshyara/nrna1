// F4.4 (PBDIGIT-370): a place's own publications on the existing Place page, consuming Session A's committed G-M2
// contract (2ca91c381; guide 38 §4; GeographyPublicationsHttpTest::test_a_place_*): geography.place gains
// publications[{position, kind, approvalStatus, detailUrl}] (newest first, at most 20), publicationsMore and
// publicationsUrl. "Concerns" = the place is a SUBJECT (D-264). Synthetic data only.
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

import Place from './Place.vue'

const knownAt = { position: 14, latestUrl: '/geography?date=2020-01-01', explorerUrl: '/geography/k/14?date=2020-01-01' }
const summary = (unitId, label) => ({ unitId, label, classifications: {}, url: `/geography/k/14/places/${unitId}?date=2020-01-01` })
const place = {
  unitId: 'p', validAt: '2020-01-01', exists: true, label: { value: 'Bagmati', kind: 'source', language: 'ne' },
  displayName: null, sourceNames: [], classifications: {}, identifiers: {}, disputedKinds: [], mergedInto: null,
  parents: [{ scheme: 'admin', ...summary('n', { value: 'Nepal', kind: 'display', language: 'en' }) }], children: [],
}
const pub = (position, over = {}) => ({ position, kind: 'revision', approvalStatus: 'approved', detailUrl: `/geography/k/14/publications/${position}?date=2020-01-01`, ...over })
const historyUrl = '/geography/k/14/publications?date=2020-01-01'

function mountPlace(extra, locale = 'en') {
  const i18n = createI18n({
    legacy: false, locale, fallbackLocale: 'en',
    messages: { en: { pages: { 'reference-geography': en } }, de: { pages: { 'reference-geography': de } }, np: { pages: { 'reference-geography': np } } },
  })
  return mount(Place, {
    props: { knownAt, validDate: '2020-01-01', language: 'en', place, publicationsUrl: historyUrl, publicationsMore: false, publications: [], ...extra },
    global: { plugins: [i18n], stubs: { PublicDigitLayout: { template: '<div data-layout><slot /></div>' } } },
  })
}

describe("A place's publications (F4.4)", () => {
  it('lists them in the backend order (newest first), each linked to its publication page', () => {
    const section = mountPlace({ publications: [pub(14), pub(11)] }).find('[data-place-publications]')
    expect(section.find('h2').text()).toBe('Publications')
    const items = section.findAll('[data-place-publication]')
    expect(items.map((i) => i.find('a').text())).toEqual(['Publication 14', 'Publication 11'])
    expect(items[0].find('a').attributes('href')).toBe('/geography/k/14/publications/14?date=2020-01-01')
  })

  it('shows the kind and a revision’s approval status as words, and none for a notice', () => {
    const items = mountPlace({ publications: [pub(14, { approvalStatus: 'approval-defective' }), pub(12, { kind: 'notice', approvalStatus: null })] })
      .findAll('[data-place-publication]')
    expect(items[0].text()).toContain('Revision')
    expect(items[0].text()).toContain('Approval defective')
    expect(items[1].text()).toContain('Notice')
    expect(items[1].find('[data-approval-status]').exists()).toBe(false)
  })

  it('shows an unknown status as received', () => {
    const item = mountPlace({ publications: [pub(14, { approvalStatus: 'new-status' })] }).find('[data-place-publication]')
    expect(item.find('[data-approval-status]').text()).toBe('new-status')
  })

  it('always links the full history, and says only the most recent are shown when the backend reports more', () => {
    const more = mountPlace({ publications: [pub(14)], publicationsMore: true }).find('[data-place-publications]')
    expect(more.find('[data-publications-all]').attributes('href')).toBe(historyUrl)
    expect(more.text()).toContain('Only the most recent publications are shown.')
    const all = mountPlace({ publications: [pub(14)], publicationsMore: false }).find('[data-place-publications]')
    expect(all.text()).not.toContain('Only the most recent publications are shown.')
    expect(all.find('[data-publications-all]').exists()).toBe(true)
  })

  it('says when no publication concerns the place', () => {
    const section = mountPlace({ publications: [] }).find('[data-place-publications]')
    expect(section.text()).toContain('No publications concern this place.')
    expect(section.findAll('[data-place-publication]')).toHaveLength(0)
  })

  it('keeps the page outline: one h1, the new section as an h2', () => {
    const w = mountPlace({ publications: [pub(14)] })
    expect(w.findAll('h1')).toHaveLength(1)
    expect(w.find('[data-place-publications] h2').exists()).toBe(true)
  })

  it.each([['de', 'Veröffentlichungen', 'Freigegeben'], ['np', 'प्रकाशनहरू', 'स्वीकृत']])('is translated in %s', (locale, title, status) => {
    const section = mountPlace({ publications: [pub(14)] }, locale).find('[data-place-publications]')
    expect(section.find('h2').text()).toBe(title)
    expect(section.text()).toContain(status)
  })
})
