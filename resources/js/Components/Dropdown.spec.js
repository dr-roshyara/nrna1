/**
 * PBDIGIT-380: Dropdown can be named for assistive technology without a visible label.
 *
 * Filter bars place controls side by side without visible labels. A native <select> gets its name from
 * aria-label; the shared Dropdown had no such option (its accessible name came only from the visible
 * `label`). `ariaLabel` supplies the name and renders nothing visible. The visible-label behaviour is unchanged.
 */
import { mount } from '@vue/test-utils'
import { describe, it, expect } from 'vitest'
import Dropdown from '@/Components/Dropdown.vue'

const items = [
  { value: '', label: 'All' },
  { value: 'voted', label: 'Voted' },
]

describe('Dropdown: accessible name (PBDIGIT-380)', () => {
  it('names the trigger from ariaLabel and the current choice, without a visible label', () => {
    const w = mount(Dropdown, { props: { items, modelValue: 'voted', ariaLabel: 'Filter by voted' } })

    expect(w.find('label').exists()).toBe(false)
    expect(w.get('button.dropdown-trigger').attributes('aria-label')).toBe('Filter by voted: Voted')
  })

  it('names the open listbox from ariaLabel when there is no visible label', async () => {
    const w = mount(Dropdown, { props: { items, modelValue: '', ariaLabel: 'Filter by voted' }, attachTo: document.body })
    await w.get('button.dropdown-trigger').trigger('click')

    const list = w.get('[role="listbox"]')
    expect(list.attributes('aria-label')).toBe('Filter by voted')
    expect(list.attributes('aria-labelledby')).toBeUndefined()
    w.unmount()
  })

  // PBDIGIT-380 visual verification (2026-11-19, Chrome): a keyboard user could open the list but not move in it or
  // choose. The listbox <div> could not take focus (no tabindex) and aria-activedescendant named option ids that
  // did not exist. The native <select> it replaced was fully keyboard-operable, so this must hold before acceptance.
  it('moves focus into the listbox when opened from the keyboard', async () => {
    const w = mount(Dropdown, { props: { items, modelValue: '', ariaLabel: 'Filter by voted' }, attachTo: document.body })
    await w.get('button.dropdown-trigger').trigger('keydown', { key: 'ArrowDown' })
    await new Promise(r => setTimeout(r))

    expect(document.activeElement).toBe(w.get('[role="listbox"]').element)
    w.unmount()
  })

  it('chooses an option with ArrowDown and Enter, emits change and returns focus to the trigger', async () => {
    const w = mount(Dropdown, { props: { items, modelValue: '', ariaLabel: 'Filter by voted' }, attachTo: document.body })
    await w.get('button.dropdown-trigger').trigger('keydown', { key: 'ArrowDown' })
    await new Promise(r => setTimeout(r))
    const list = w.get('[role="listbox"]')
    await list.trigger('keydown', { key: 'ArrowDown' })
    await list.trigger('keydown', { key: 'ArrowDown' })

    const active = list.attributes('aria-activedescendant')
    expect(active, 'aria-activedescendant names an existing option').toBeTruthy()
    expect(document.getElementById(active)?.textContent.trim()).toBe('Voted')

    await list.trigger('keydown', { key: 'Enter' })
    expect(w.emitted('change')).toEqual([['voted']])
    expect(document.activeElement).toBe(w.get('button.dropdown-trigger').element)
    w.unmount()
  })

  // PBDIGIT-380 visual verification: `size` was declared (sm | md | lg) but never applied, so size="sm" in a compact
  // filter bar rendered at the default size (46 px tall beside 40 px selects).
  it('applies the size prop to the trigger (md stays the default)', () => {
    const sizeClass = (size) => mount(Dropdown, { props: { items, ...(size ? { size } : {}) } })
      .get('button.dropdown-trigger').classes()
    expect(sizeClass('sm')).toContain('dropdown-trigger--sm')
    expect(sizeClass('lg')).toContain('dropdown-trigger--lg')
    expect(sizeClass()).not.toContain('dropdown-trigger--sm')
    expect(sizeClass()).not.toContain('dropdown-trigger--lg')
  })

  it('keeps the visible label behaviour unchanged', async () => {
    const w = mount(Dropdown, { props: { items, modelValue: 'voted', label: 'Voted status' } })

    expect(w.get('label').text()).toContain('Voted status')
    expect(w.get('button.dropdown-trigger').attributes('aria-label')).toBe('Voted status: Voted')
    await w.get('button.dropdown-trigger').trigger('click')
    expect(w.get('[role="listbox"]').attributes('aria-labelledby')).toBe(w.get('label').attributes('id'))
  })
})
