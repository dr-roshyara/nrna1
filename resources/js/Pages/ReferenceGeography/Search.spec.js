// F4.1 (PBDIGIT-370): the Reference Geography search page and form, consuming Session A's committed G-M2 contract
// (2ca91c381; guide 38; GeographyPublicationsHttpTest): GET geography.search -> ReferenceGeography/Search with
// common props + { query, results[] }. A result is a SUGGESTION of an official place, never a placement (D-79, D-80).
// Synthetic page data only. Layout is stubbed (jsdom has no layout engine).
import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import { createI18n } from 'vue-i18n'
import en from '@/locales/pages/reference-geography/en.json'
import de from '@/locales/pages/reference-geography/de.json'
import np from '@/locales/pages/reference-geography/np.json'

const formGet = vi.fn()
let nextErrors = {}
vi.mock('@inertiajs/vue3', async () => {
  const { reactive } = await import('vue')
  return {
    Link: { props: ['href'], template: '<a :href="href"><slot /></a>' },
    Head: { props: ['title'], template: '<span data-head :title="title" />' },
    // Inertia's useForm: the backend's validation errors arrive in form.errors after the redirect back.
    useForm: (data) => {
      const form = reactive({ ...data, errors: { ...nextErrors }, processing: false })
      form.get = (url, options) => formGet(url, { q: form.q, date: form.date }, options)
      return form
    },
  }
})
vi.mock('ziggy-js', () => ({ route: (name, params) => `/r/${name}/${params.position}` }))

import Search from './Search.vue'
import Explorer from './Explorer.vue'
import PlaceSearchForm from '@/Components/ReferenceGeography/PlaceSearchForm.vue'
import searchSource from './Search.vue?raw'
import formSource from '@/Components/ReferenceGeography/PlaceSearchForm.vue?raw'

const knownAt = { position: 7, latestUrl: '/geography?date=2020-01-01', explorerUrl: '/geography/k/7?date=2020-01-01' }
const common = { knownAt, validDate: '2020-01-01', language: 'en' }

function mountPage(component, props, locale = 'en') {
  const i18n = createI18n({
    legacy: false, locale, fallbackLocale: 'en',
    messages: { en: { pages: { 'reference-geography': en } }, de: { pages: { 'reference-geography': de } }, np: { pages: { 'reference-geography': np } } },
  })
  return mount(component, { props, global: { plugins: [i18n], stubs: { PublicDigitLayout: { template: '<div data-layout><slot /></div>' } } } })
}

// Shape exactly as ExplorerPageData::search (2ca91c381).
const match = (over = {}) => ({
  unitId: 'u1', label: { value: 'Sampleville', kind: 'source', language: 'en' },
  quality: 'exact', matchedOn: 'name', matchedValue: 'Sampleville', detail: 'en/official',
  partial: false, mergedInto: null, placeUrl: '/geography/k/7/places/u1?date=2020-01-01', ...over,
})

beforeEach(() => { formGet.mockClear(); nextErrors = {} })

describe('Search page (F4.1)', () => {
  it('has one h1, the known-at banner and the search form filled with the query', () => {
    const w = mountPage(Search, { ...common, query: 'Sample', results: [] })
    expect(w.findAll('h1')).toHaveLength(1)
    expect(w.find('h1').text()).toBe('Search official places')
    expect(w.text()).toContain('As officially known at publication 7')
    expect(w.find('input[type="search"]').element.value).toBe('Sample')
  })

  it('lists each match as a link to its place page at the same position and date', () => {
    const w = mountPage(Search, { ...common, query: 'Sample', results: [match(), match({ unitId: 'u2', quality: 'low', placeUrl: '/geography/k/7/places/u2?date=2020-01-01' })] })
    const items = w.findAll('[data-result]')
    expect(items).toHaveLength(2)
    expect(items[0].find('a').attributes('href')).toBe('/geography/k/7/places/u1?date=2020-01-01')
    expect(items[0].text()).toContain('Sampleville')
  })

  it('makes the place name look like the link it is (PlaceLabelText link style, as on the Place page)', () => {
    const w = mountPage(Search, { ...common, query: 'x', results: [match()] })
    expect(w.find('[data-result] a [data-label-value]').classes()).toEqual(expect.arrayContaining(['text-primary-700', 'underline']))
  })

  it('shows every match quality and what matched as text, never as colour only', () => {
    const qualities = { exact: 'Exact match', very_high: 'Very close match', high: 'Close match', medium: 'Possible match', low: 'Weak match' }
    for (const [quality, text] of Object.entries(qualities)) {
      const w = mountPage(Search, { ...common, query: 'x', results: [match({ quality })] })
      expect(w.find('[data-result]').text()).toContain(text)
    }
    const byCode = mountPage(Search, { ...common, query: 'NP-P3', results: [match({ matchedOn: 'identifier', matchedValue: 'NP-P3', detail: 'iso3166-2' })] })
    expect(byCode.find('[data-result]').text()).toContain('Matched code: NP-P3 (iso3166-2)')
    const byName = mountPage(Search, { ...common, query: 'x', results: [match()] })
    expect(byName.find('[data-result]').text()).toContain('Matched name: Sampleville (en/official)')
  })

  it('notes a partial match and links a merged place to the place it was merged into', () => {
    const w = mountPage(Search, { ...common, query: 'x', results: [match({ partial: true, mergedInto: { unitId: 'u9', placeUrl: '/geography/k/7/places/u9?date=2020-01-01' } })] })
    const item = w.find('[data-result]')
    expect(item.text()).toContain('Matched part of the name')
    expect(item.find('[data-merged] a').attributes('href')).toBe('/geography/k/7/places/u9?date=2020-01-01')
  })

  it('says a result is a suggestion of an official place, not a placement', () => {
    const w = mountPage(Search, { ...common, query: 'x', results: [match()] })
    expect(w.text()).toContain('Results are suggestions of official places. A search never assigns anyone to a place.')
  })

  it('shows an empty state with the query when nothing matches, as an h2', () => {
    const w = mountPage(Search, { ...common, query: 'Nowhere', results: [] })
    expect(w.findAll('[data-result]')).toHaveLength(0)
    expect(w.find('h2').text()).toBe('No official place matches “Nowhere”.')
  })

  it('announces the number of results politely', () => {
    const w = mountPage(Search, { ...common, query: 'x', results: [match(), match({ unitId: 'u2' })] })
    expect(w.find('[role="status"]').text()).toBe('2 results')
  })

  it('links back to the explorer at the same position', () => {
    const w = mountPage(Search, { ...common, query: 'x', results: [] })
    expect(w.find('[data-back]').attributes('href')).toBe('/geography/k/7?date=2020-01-01')
  })

  it.each([['de', 'Offizielle Orte suchen', 'Genaue Übereinstimmung'], ['np', 'आधिकारिक स्थानहरू खोज्नुहोस्', 'ठ्याक्कै मेल']])(
    'is translated in %s', (locale, title, exact) => {
      const w = mountPage(Search, { ...common, query: 'x', results: [match()] }, locale)
      expect(w.find('h1').text()).toBe(title)
      expect(w.find('[data-result]').text()).toContain(exact)
    })
})

describe('PlaceSearchForm (F4.1)', () => {
  it('has a visible label tied to the search field and a submit button', () => {
    const w = mountPage(PlaceSearchForm, { position: 7, validDate: '2020-01-01', initialQuery: '' })
    const input = w.find('input[type="search"]')
    expect(w.find(`label[for="${input.attributes('id')}"]`).text()).toBe('Place name or code')
    expect(w.find('button[type="submit"]').text()).toBe('Search')
  })

  it('submits a GET to the committed search route at the pinned position, keeping the valid date', async () => {
    const w = mountPage(PlaceSearchForm, { position: 7, validDate: '2020-01-01', initialQuery: '' })
    await w.find('input[type="search"]').setValue('Kathmandu')
    await w.find('form').trigger('submit')
    expect(formGet).toHaveBeenCalledWith('/r/geography.search/7', { q: 'Kathmandu', date: '2020-01-01' }, expect.objectContaining({ preserveScroll: true }))
  })

  it('shows the backend validation error for the query, linked to the field', () => {
    nextErrors = { q: 'The q field is required.' }
    const w = mountPage(PlaceSearchForm, { position: 7, validDate: '2020-01-01', initialQuery: '' })
    const input = w.find('input[type="search"]')
    expect(input.attributes('aria-invalid')).toBe('true')
    const error = w.find(`#${input.attributes('aria-describedby')}`)
    expect(error.text()).toBe('The q field is required.')
  })

  it('shows a backend date error too, so no rejected request is silent', () => {
    nextErrors = { date: 'The date field must match the format Y-m-d.' }
    const w = mountPage(PlaceSearchForm, { position: 7, validDate: '2020-01-01', initialQuery: 'x' })
    expect(w.find('[role="alert"]').text()).toContain('The date field must match the format Y-m-d.')
  })
})

describe('Explorer entry to search (F4.1)', () => {
  it('offers the search form on the explorer, at its pinned position', async () => {
    const w = mountPage(Explorer, { ...common, places: [], empty: true })
    expect(w.findComponent(PlaceSearchForm).exists()).toBe(true)
    await w.find('input[type="search"]').setValue('x')
    await w.find('form').trigger('submit')
    expect(formGet.mock.calls[0][0]).toBe('/r/geography.search/7')
  })
})

describe('F4.1 hygiene', () => {
  it('renders no HTML from data and fetches nothing outside Inertia', () => {
    for (const src of [searchSource, formSource]) {
      expect(src).not.toMatch(/v-html|innerHTML|fetch\(|axios/)
    }
  })
})
