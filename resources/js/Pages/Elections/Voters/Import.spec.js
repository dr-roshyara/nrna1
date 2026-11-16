// F1-3 (PBDIGIT-364, step 1): the voter import info panel in every language.
// 527925a4e split the panel's columns and note by membership mode (columns_full_membership / columns_election_only,
// note_full_membership / note_election_only) in English only; German and Nepali kept the old `columns` / `note`, so
// the panel rendered an EMPTY column list and an EMPTY note for de and np users.
import { describe, it, expect, vi, afterEach } from 'vitest'
import { mount } from '@vue/test-utils'
import { ref } from 'vue'

const locale = ref('en')
vi.mock('vue-i18n', () => ({ useI18n: () => ({ locale }) }))
vi.mock('@inertiajs/vue3', () => ({
  router: { post: vi.fn() },
  Link: { props: ['href'], template: '<a :href="href"><slot /></a>' },
}))
vi.mock('@/Layouts/ElectionLayout.vue', () => ({ default: { template: '<div><slot /></div>' } }))

import VoterImport from './Import.vue'
import source from './Import.vue?raw'
import en from '@/locales/pages/Elections/Voters/Import/en.json'
import de from '@/locales/pages/Elections/Voters/Import/de.json'
import np from '@/locales/pages/Elections/Voters/Import/np.json'

// Synthetic data only.
function mountPage(usesFullMembership) {
  return mount(VoterImport, {
    props: {
      organisation: { slug: 'sample-org', name: 'Sample Org' },
      election: { slug: 'sample-election', name: 'Sample Election' },
      uses_full_membership: usesFullMembership,
    },
    global: { mocks: { route: () => '/template.csv', $page: { props: {} } } },
  })
}
const panel = (w) => w.find('aside')
const columnItems = (w) => panel(w).findAll('ul').at(1).findAll('li').map((li) => li.text())
const note = (w) => panel(w).find('p.text-xs').text()

afterEach(() => { locale.value = 'en' })

describe.each(['en', 'de', 'np'])('voter import info panel in %s (F1-3)', (lang) => {
  it('lists the e-mail column and a note in full-membership mode', () => {
    locale.value = lang
    const w = mountPage(true)
    expect(columnItems(w)).toHaveLength(1)
    expect(columnItems(w)[0]).toContain('email')
    expect(note(w).length).toBeGreaterThan(0)
  })

  it('lists firstname, lastname and email, and a note, in election-only mode', () => {
    locale.value = lang
    const w = mountPage(false)
    const items = columnItems(w)
    expect(items).toHaveLength(3)
    for (const column of ['firstname', 'lastname', 'email']) {
      expect(items.some((text) => text.includes(column))).toBe(true)
    }
    expect(note(w).length).toBeGreaterThan(0)
  })
})

describe('voter import info panel keys (F1-3)', () => {
  it('has every info_panel key the page reads in en, de and np, and no unused leftovers', () => {
    const used = [...new Set([...source.matchAll(/t\.info_panel\.([a-z_]+)/g)].map((m) => m[1]))].sort()
    for (const messages of [en, de, np]) {
      expect(Object.keys(messages.info_panel).sort()).toEqual(used)
    }
  })
})
