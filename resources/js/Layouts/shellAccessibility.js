// PBDIGIT-361 step 2: the application shell's navigation accessibility and language sync.
// Installed once in app.js (Inertia's router is app-wide, so every layout benefits).
//
// K1 (Principal decision 3): after a successful Inertia visit to a different URL, move keyboard focus to the new page's
//   heading (main h1, else any h1, else <main>) and announce the page title once through a polite live region.
//   The first page load and same-URL visits (e.g. a form posted back with errors) leave focus where it is.
// H3 / L-1 (decision 4): the server's page.props.locale is the language source of truth; <html lang> always matches
//   the displayed language (np is Nepali, tag "ne").
import { watch } from 'vue'

export const ANNOUNCER_ID = 'pd-route-announcer'

const LANG_TAGS = { np: 'ne' }
const KNOWN_LOCALES = ['de', 'en', 'np']

export function toHtmlLang(locale) {
  return LANG_TAGS[locale] ?? locale
}

function announcerElement(doc) {
  let el = doc.getElementById(ANNOUNCER_ID)
  if (!el) {
    el = doc.createElement('div')
    el.id = ANNOUNCER_ID
    el.setAttribute('role', 'status')
    el.setAttribute('aria-live', 'polite')
    el.setAttribute('aria-atomic', 'true')
    // visually hidden, still read by screen readers
    el.style.cssText = 'position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0'
    doc.body.appendChild(el)
  }
  return el
}

function focusTarget(doc) {
  return doc.querySelector('main h1') ?? doc.querySelector('h1') ?? doc.querySelector('main')
}

function pathOf(url) {
  try {
    const u = new URL(url, 'http://local.invalid')
    return u.pathname + u.search
  } catch {
    return String(url)
  }
}

export function installShellAccessibility({ router, i18n, doc = document, delay = 25 }) {
  const locale = i18n.global.locale

  watch(locale, (value) => {
    if (value) doc.documentElement.lang = toHtmlLang(value)
  }, { immediate: true })

  let previousPath = null

  return router.on('navigate', (event) => {
    const page = event?.detail?.page
    if (!page) return

    const serverLocale = page.props?.locale
    if (KNOWN_LOCALES.includes(serverLocale) && locale.value !== serverLocale) locale.value = serverLocale

    const path = pathOf(page.url)
    const isFirst = previousPath === null
    const samePage = path === previousPath
    previousPath = path
    if (isFirst || samePage) return

    // let Vue render the new page and Head update the title
    setTimeout(() => {
      const target = focusTarget(doc)
      if (target) {
        if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1')
        target.focus({ preventScroll: true })
      }
      const live = announcerElement(doc)
      live.textContent = ''
      live.textContent = doc.title || target?.textContent?.trim() || ''
    }, delay)
  })
}
