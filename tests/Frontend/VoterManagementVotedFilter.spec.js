/**
 * PBDIGIT-253 — RED: Voter Management "Voted" filter, next to "All statuses" (PO 2026-10-06).
 *
 * A select All / Voted / Not voted sends ?voted=voted|not_voted. Filtering must stay on THIS page
 * (elections.voters.index, /voters/manage) — today applyFilters() navigates to the read-only list
 * (organisations.elections.voters), which is a defect fixed in the same story.
 */
import { mount } from '@vue/test-utils'
import { describe, it, expect, vi, beforeEach } from 'vitest'
import { defineComponent, h } from 'vue'

const mockRouter = vi.hoisted(() => ({ post: vi.fn(), get: vi.fn(), patch: vi.fn(), delete: vi.fn(), reload: vi.fn() }))
vi.mock('@inertiajs/vue3', () => ({
  router: mockRouter,
  usePage: () => ({ props: { auth: { user: { name: 'Chief One' } } } }),
}))
vi.stubGlobal('route', vi.fn((name) => `/mocked/${name}`))

import VotersIndex from '@/Pages/Elections/Voters/Index.vue'
import Dropdown from '@/Components/Dropdown.vue'

// PBDIGIT-380: the Voted filter is the shared <Dropdown> (design system; the raw <select> it replaced broke the
// component-audit baseline and blocked every push). Options, request and preselection are unchanged.
const votedFilter = (wrapper) => wrapper.findAllComponents(Dropdown).find(d => d.attributes('data-testid') === 'voted-filter')
const chooseVoted = async (wrapper, label) => {
  const dropdown = votedFilter(wrapper)
  await dropdown.get('button.dropdown-trigger').trigger('click')
  const option = dropdown.findAll('[role="option"]').find(o => o.text().trim() === label)
  await option.trigger('click')
}

const LayoutStub = defineComponent({ name: 'PublicDigitLayout', setup: (_, { slots }) => () => h('div', slots.default?.()) })

const mountPage = (filters = {}) => mount(VotersIndex, {
  props: {
    election: { id: 'e-1', slug: 'onf-2', name: 'ONF 2', type: 'real', state: 'voting_active' },
    organisation: { slug: 'namaste', name: 'Namaste', uses_full_membership: false },
    voters: { data: [], links: [], current_page: 1, per_page: 50, from: 0, to: 0, total: 0 },
    stats: { active_voters: 0, eligible_voters: 0, by_status: {} },
    admission: { required: false, available: true, bulkVerifiableCount: 0 },
    identityVerification: {},
    filters,
  },
  global: {
    mocks: { route: (name) => `/mocked/${name}`, $page: { props: { errors: {}, flash: {} } } },
    stubs: { PublicDigitLayout: LayoutStub, IdentityAttestationDialog: true, VoterVerificationModal: true, BulkVerifyDialog: true, teleport: true },
  },
})

describe('Voter Management — Voted filter (PBDIGIT-253)', () => {
  beforeEach(() => mockRouter.get.mockClear())

  it('F-UI1: offers All / Voted / Not voted next to the status filter, as the shared Dropdown', () => {
    const dropdown = votedFilter(mountPage())
    expect(dropdown, 'the Voted filter is the shared Dropdown component').toBeTruthy()
    expect(dropdown.props('items').map(i => [i.value, i.label]))
      .toEqual([['', 'All'], ['voted', 'Voted'], ['not_voted', 'Not voted']])
  })

  it('F-UI1b: no raw <select> is used for the Voted filter, and it keeps its accessible name', () => {
    const wrapper = mountPage()
    expect(wrapper.find('select[data-testid="voted-filter"]').exists()).toBe(false)
    expect(votedFilter(wrapper).get('button.dropdown-trigger').attributes('aria-label')).toBe('Filter by voted: All')
  })

  it('F-UI2: choosing Voted reloads THIS page with voted=voted', async () => {
    await chooseVoted(mountPage(), 'Voted')

    expect(mockRouter.get).toHaveBeenCalledTimes(1)
    const [url, params] = mockRouter.get.mock.calls[0]
    expect(url).toBe('/mocked/elections.voters.index')
    expect(params).toMatchObject({ voted: 'voted' })
  })

  it('F-UI3: the status filter also stays on this page (no longer the read-only list)', async () => {
    await mountPage().get('select.filter-select').setValue('active')

    expect(mockRouter.get.mock.calls[0][0]).toBe('/mocked/elections.voters.index')
  })

  it('F-UI4: the active voted filter is preselected from the server', () => {
    const dropdown = votedFilter(mountPage({ voted: 'not_voted' }))
    expect(dropdown.props('modelValue')).toBe('not_voted')
    expect(dropdown.get('button.dropdown-trigger').text()).toContain('Not voted')
  })
})
