// PBDIGIT-361 step 4 (S1): the caller sets the empty state's heading level so the page's outline has no gap.
// The default stays h3, so existing callers are unchanged.
import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import EmptyState from './EmptyState.vue'

const heading = (w) => w.find('h1, h2, h3, h4, h5, h6')

describe('EmptyState heading level (S1)', () => {
  it('keeps h3 by default, so existing pages render exactly as before', () => {
    const h = heading(mount(EmptyState, { props: { title: 'Nothing yet' } }))
    expect(h.element.tagName).toBe('H3')
    expect(h.text()).toBe('Nothing yet')
  })

  it('renders the level the caller asks for (h2 directly under a page h1)', () => {
    expect(heading(mount(EmptyState, { props: { title: 'Nothing yet', headingLevel: 2 } })).element.tagName).toBe('H2')
    expect(heading(mount(EmptyState, { props: { title: 'Nothing yet', headingLevel: 4 } })).element.tagName).toBe('H4')
  })

  it('accepts only real sub-headings (2 to 6): the page owns its h1', () => {
    const validator = EmptyState.props.headingLevel.validator
    expect([2, 3, 4, 5, 6].every(validator)).toBe(true)
    expect([1, 7, 0].some(validator)).toBe(false)
  })
})
