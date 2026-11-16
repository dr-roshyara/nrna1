<template>
  <header
    class="sticky top-0 z-40 bg-gradient-to-br from-primary-800 to-primary-900 text-neutral-100 shadow-lg border-b border-accent-500/40"
    :class="electionMode ? 'font-serif' : 'font-sans'"
  >
    <div class="container mx-auto px-3 md:px-6 lg:px-8 relative">
      <!-- Top Row: Logo + Controls -->
      <div class="flex items-center justify-between py-3 md:py-4 gap-3">
        <!-- Logo and Branding -->
        <div class="flex items-center gap-2 flex-1 min-w-0">
          <!-- Logo with subtle hover effect -->
          <div class="shrink-0 transform hover:scale-105 transition-transform duration-300 ease-out">
            <img
              src="/images/logo-2.png"
              alt=""
              class="w-10 h-10 md:w-12 md:h-12 object-contain"
            />
          </div>

          <!-- Brand Text. PBDIGIT-361 H4/H5: not a heading (each page owns its only h1); the logo beside it is
               decorative (alt=""), so the name is read once. -->
          <div class="flex flex-col min-w-0">
            <p
              class="text-sm md:text-lg font-bold leading-tight truncate text-neutral-100"
              :class="electionMode ? 'font-serif tracking-wide' : ''"
            >
              {{ $t('platform.name') }}
            </p>
            <span class="text-xs md:text-sm font-normal text-accent-400/80 truncate hidden sm:block">
              {{ $t('platform.tagline') }}
            </span>
          </div>
        </div>

        <!-- Right Controls: Language + Auth + Mobile Menu -->
        <div class="flex items-center gap-2 md:gap-3 shrink-0">
          <!-- Member links (desktop): shown only to signed-in users. Each page still checks access on the server. -->
          <nav
            v-if="memberLinks.length"
            class="hidden lg:flex items-center gap-1"
            :aria-label="$t('navigation.member_area', 'Member area')"
          >
            <Link
              v-for="item in memberLinks"
              :key="item.key"
              :href="item.href"
              data-nav="member"
              class="px-3 py-2 text-neutral-50 hover:text-accent-400 focus:outline-none focus:ring-2 focus:ring-accent-500/50 rounded-md transition-colors duration-200 text-sm font-semibold whitespace-nowrap"
            >
              {{ item.label }}
            </Link>
          </nav>

          <!-- Language Selector + Reset Button -->
          <div v-if="!disableLanguageSelector" class="flex items-center gap-1">
            <!-- Language Dropdown -->
            <div class="relative">
              <select
                :value="currentLocale"
                @change="handleLanguageChange"
                class="appearance-none bg-white/5 border border-accent-500/30 rounded-md pl-2 pr-7 md:pl-3 md:pr-8 py-2 text-xs md:text-sm font-medium text-neutral-200 hover:bg-neutral-50/10 focus:outline-none focus:ring-2 focus:ring-accent-500 focus:border-transparent cursor-pointer transition-all"
                :aria-label="$t('common.select_language')"
              >
                <!-- PBDIGIT-361 H8: each language named in itself and tagged (np is Nepali: "ne") -->
                <option value="de" lang="de" class="bg-white text-neutral-800">Deutsch</option>
                <option value="en" lang="en" class="bg-white text-neutral-800">English</option>
                <option value="np" lang="ne" class="bg-white text-neutral-800">नेपाली</option>
              </select>
              <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-1 md:px-2 text-accent-500">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
              </div>
            </div>

            <!-- Reset Button: Clear preferences and re-detect location -->
            <button
              @click="resetLanguagePreferences"
              type="button"
              :title="$t('common.reset_language')"
              class="px-2 py-2 text-accent-400 hover:text-accent-400 hover:bg-neutral-50/10 rounded-md transition-colors focus:outline-none focus:ring-2 focus:ring-accent-500"
              :aria-label="$t('common.reset_language')"
            >
              <span aria-hidden="true">🔄</span>
            </button>
          </div>

          <!-- Auth Links - Desktop -->
          <div class="hidden sm:flex gap-2">
            <a
              v-if="!isLoggedIn"
              :href="route('login')"
              class="inline-flex items-center px-3 md:px-4 py-2 bg-white text-primary-900 font-semibold text-xs md:text-sm rounded-md hover:bg-primary-100 focus:outline-none focus:ring-2 focus:ring-accent-500 focus:ring-offset-2 focus:ring-offset-primary-50 transition-all duration-200 whitespace-nowrap group"
            >
              <svg class="w-4 h-4 mr-1 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
              </svg>
              {{ $t('navigation.login') }}
            </a>

            <!-- Logout button -->
            <button
              v-if="isLoggedIn"
              type="button"
              @click="logout"
              :disabled="isLoggingOut"
              class="inline-flex items-center px-3 md:px-4 py-2 border border-accent-500 text-accent-500 font-semibold text-xs md:text-sm rounded-md hover:bg-accent-500 hover:text-neutral-900 focus:outline-none focus:ring-2 focus:ring-accent-500 focus:ring-offset-2 focus:ring-offset-primary-50 transition-all duration-200 whitespace-nowrap group disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
              {{ isLoggingOut ? $t('navigation.logging_out', 'Logging out...') : $t('navigation.logout') }}
            </button>
          </div>

          <!-- Mobile Menu Toggle Button -->
          <button
            ref="menuToggle"
            type="button"
            @click="toggleMobileMenu"
            :aria-expanded="showMobileMenu"
            :aria-controls="showMobileMenu ? 'pd-mobile-menu' : undefined"
            :aria-label="showMobileMenu ? $t('common.close_menu') : $t('common.open_menu')"
            class="lg:hidden p-2.5 rounded-md hover:bg-neutral-50/10 focus:outline-none focus:ring-2 focus:ring-accent-500 transition-all duration-200"
          >
            <svg v-if="!showMobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>

      <!-- PBDIGIT-361 H9: inline, announced, in the page language -->
      <p
        v-if="logoutFailed"
        role="alert"
        class="mb-3 rounded-md border border-danger-500 bg-white px-3 py-2 text-sm font-medium text-danger-600"
      >{{ $t('navigation.logout_failed') }}</p>

      <!-- Navigation Row - Desktop Only -->
      <nav
        class="hidden lg:flex flex-wrap items-center justify-between gap-y-2 py-3 border-t border-accent-500/20"
        role="navigation"
        :aria-label="$t('common.main_navigation')"
      >
        <div class="flex flex-wrap items-center gap-1">
          <Link
            href="/"
            class="px-3 py-2 text-neutral-200 hover:text-accent-400 focus:outline-none focus:ring-2 focus:ring-accent-500/50 rounded-sm transition-colors duration-200 text-sm font-medium"
          >
            {{ $t('navigation.home') }}
          </Link>
          <Link
            href="/about"
            class="px-3 py-2 text-neutral-200 hover:text-accent-400 focus:outline-none focus:ring-2 focus:ring-accent-500/50 rounded-sm transition-colors duration-200 text-sm font-medium"
          >
            {{ $t('navigation.about') }}
          </Link>
          <Link
            href="/faq"
            class="px-3 py-2 text-neutral-200 hover:text-accent-400 focus:outline-none focus:ring-2 focus:ring-accent-500/50 rounded-sm transition-colors duration-200 text-sm font-medium"
          >
            {{ $t('navigation.faq') }}
          </Link>
          <Link
            href="/security"
            class="px-3 py-2 text-neutral-200 hover:text-accent-400 focus:outline-none focus:ring-2 focus:ring-accent-500/50 rounded-sm transition-colors duration-200 text-sm font-medium"
          >
            {{ $t('navigation.security') }}
          </Link>
          <Link
            :href="route('public.election-architecture')"
            class="px-3 py-2 text-neutral-200 hover:text-accent-400 focus:outline-none focus:ring-2 focus:ring-accent-500/50 rounded-sm transition-colors duration-200 text-sm font-medium"
          >
            {{ $t('navigation.election_architecture', 'Architecture') }}
          </Link>
          <Link
            v-if="demoResultHref"
            :href="demoResultHref"
            class="px-3 py-2 text-neutral-200 hover:text-accent-400 focus:outline-none focus:ring-2 focus:ring-accent-500/50 rounded-sm transition-colors duration-200 text-sm font-medium"
          >
            {{ $t('navigation.demo_result') }}
          </Link>
          <Link
            :href="route('public-demo.guide')"
            class="px-3 py-2 text-neutral-200 hover:text-accent-400 focus:outline-none focus:ring-2 focus:ring-accent-500/50 rounded-sm transition-colors duration-200 text-sm font-medium"
          >
            {{ $t('navigation.demo_guide') }}
          </Link>
          <Link
            :href="route('tutorials.hub')"
            class="px-3 py-2 text-neutral-200 hover:text-accent-400 focus:outline-none focus:ring-2 focus:ring-accent-500/50 rounded-sm transition-colors duration-200 text-sm font-medium"
          >
            {{ $t('navigation.tutorials') }}
          </Link>
          <!-- Platform Admin Link -->
          <Link
            v-if="$page.props.user?.is_platform_admin"
            :href="route('platform.dashboard')"
            class="px-3 py-2 text-accent-400 hover:text-accent-200 focus:outline-none focus:ring-2 focus:ring-accent-500/50 rounded-sm transition-colors duration-200 text-sm font-medium border-l border-accent-400/30 ml-1 pl-4"
          >
            <!-- PBDIGIT-361 H12: semantic accent token (shell identity, ADR-003) instead of raw purple; H7: translated -->
            <span aria-hidden="true">🔑</span> {{ $t('navigation.platform_admin') }}
          </Link>
        </div>

        <!-- Demo Link - Gold CTA -->
        <Link
          :href="demoStartHref"
          class="inline-flex items-center gap-2 px-4 py-2 bg-success-600 hover:bg-success-500 text-neutral-50 font-semibold text-sm rounded-md focus:outline-none focus:ring-2 focus:ring-success-400 focus:ring-offset-2 focus:ring-offset-primary-50 transition-all duration-200 whitespace-nowrap shadow-md hover:shadow-lg group"
          :title="$t('navigation.demo_title', 'Try demo election without registration')"
        >
          <svg class="w-4 h-4 group-hover:rotate-12 transition-transform" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
            <path d="M10.5 1.5H19a.5.5 0 01.5.5v8a.5.5 0 01-.5.5h-8.5V19a.5.5 0 01-.5.5H1a.5.5 0 01-.5-.5v-8a.5.5 0 01.5-.5H9V2a.5.5 0 01.5-.5z"/>
          </svg>
          {{ $t('navigation.demo', 'Try Demo') }}
        </Link>
      </nav>

      <!-- Breadcrumb Navigation with JSON-LD Schema -->
      <nav
        v-if="breadcrumbs && breadcrumbs.length > 0"
        class="border-t border-accent-500/20 py-2"
        data-breadcrumb
        :aria-label="$t('common.breadcrumb')"
      >
        <ol class="container mx-auto px-3 md:px-6 flex flex-wrap items-center gap-1 text-xs md:text-sm">
          <li v-for="(item, index) in breadcrumbs" :key="index" class="flex items-center">
            <!-- H2: an item with a URL is a link; without one it is text, and only a URL-less last item is the current page -->
            <a
              v-if="item.url"
              :href="item.url"
              class="text-accent-400 hover:text-accent-400 transition-colors focus:outline-none focus:ring-2 focus:ring-accent-500/50 px-1 py-0.5 rounded"
            >
              {{ item.label }}
            </a>
            <span
              v-else
              class="text-neutral-400 px-1 py-0.5 font-medium"
              :aria-current="index === breadcrumbs.length - 1 ? 'page' : undefined"
            >
              {{ item.label }}
            </span>
            <span v-if="index < breadcrumbs.length - 1" class="text-accent-500/50 mx-1" aria-hidden="true">/</span>
          </li>
        </ol>
      </nav>

      <!-- Mobile Menu - Dropdown for small screens -->
      <div
        v-if="showMobileMenu"
        id="pd-mobile-menu"
        class="lg:hidden absolute top-full left-0 right-0 max-h-[calc(100dvh-4rem)] overflow-y-auto overscroll-contain bg-primary-900 border-t border-accent-400/20 shadow-2xl py-4 px-0 space-y-2 z-50"
        role="region"
        :aria-label="$t('common.mobile_navigation')"
      >
        <!-- Member links first: these are the tasks a member opens the menu for on a phone. -->
        <div
          v-if="memberLinks.length"
          class="space-y-1 px-3 pb-3 border-b border-accent-400/20"
          role="group"
          :aria-label="$t('navigation.member_area', 'Member area')"
        >
          <Link
            v-for="item in memberLinks"
            :key="item.key"
            :href="item.href"
            data-nav="member"
            @click="closeMobileMenu"
            class="block px-4 py-3 text-neutral-50 hover:text-accent-400 hover:bg-neutral-50/10 active:bg-neutral-50/10 rounded-lg transition-colors duration-150 text-sm font-semibold min-h-[44px] flex items-center"
          >
            {{ item.label }}
          </Link>
        </div>

        <!-- Mobile Navigation Links -->
        <div class="space-y-1 px-3">
          <Link href="/" @click="closeMobileMenu"
            class="block px-4 py-3 text-neutral-200 hover:text-accent-400 hover:bg-neutral-50/10 active:bg-neutral-50/10 rounded-lg transition-colors duration-150 text-sm font-medium min-h-[44px] flex items-center"
          >
            <span aria-hidden="true">🏠</span>&nbsp;{{ $t('navigation.home') }}
          </Link>
          <Link href="/about" @click="closeMobileMenu"
            class="block px-4 py-3 text-neutral-200 hover:text-accent-400 hover:bg-neutral-50/10 active:bg-neutral-50/10 rounded-lg transition-colors duration-150 text-sm font-medium min-h-[44px] flex items-center"
          >
            <span aria-hidden="true">ℹ️</span>&nbsp;{{ $t('navigation.about') }}
          </Link>
          <Link href="/faq" @click="closeMobileMenu"
            class="block px-4 py-3 text-neutral-200 hover:text-accent-400 hover:bg-neutral-50/10 active:bg-neutral-50/10 rounded-lg transition-colors duration-150 text-sm font-medium min-h-[44px] flex items-center"
          >
            <span aria-hidden="true">❓</span>&nbsp;{{ $t('navigation.faq') }}
          </Link>
          <Link href="/security" @click="closeMobileMenu"
            class="block px-4 py-3 text-neutral-200 hover:text-accent-400 hover:bg-neutral-50/10 active:bg-neutral-50/10 rounded-lg transition-colors duration-150 text-sm font-medium min-h-[44px] flex items-center"
          >
            <span aria-hidden="true">🔒</span>&nbsp;{{ $t('navigation.security') }}
          </Link>
          <Link :href="route('public.election-architecture')" @click="closeMobileMenu"
            class="block px-4 py-3 text-neutral-200 hover:text-accent-400 hover:bg-neutral-50/10 active:bg-neutral-50/10 rounded-lg transition-colors duration-150 text-sm font-medium min-h-[44px] flex items-center"
          >
            <span aria-hidden="true">🏛️</span>&nbsp;{{ $t('navigation.election_architecture', 'Architecture') }}
          </Link>
          <Link v-if="demoResultHref" :href="demoResultHref" @click="closeMobileMenu"
            class="block px-4 py-3 text-neutral-200 hover:text-accent-400 hover:bg-neutral-50/10 active:bg-neutral-50/10 rounded-lg transition-colors duration-150 text-sm font-medium min-h-[44px] flex items-center"
          >
            <span aria-hidden="true">📊</span>&nbsp;{{ $t('navigation.demo_result') }}
          </Link>
          <Link :href="route('public-demo.guide')" @click="closeMobileMenu"
            class="block px-4 py-3 text-neutral-200 hover:text-accent-400 hover:bg-neutral-50/10 active:bg-neutral-50/10 rounded-lg transition-colors duration-150 text-sm font-medium min-h-[44px] flex items-center"
          >
            <span aria-hidden="true">❓</span>&nbsp;{{ $t('navigation.demo_guide') }}
          </Link>
          <Link :href="route('tutorials.hub')" @click="closeMobileMenu"
            class="block px-4 py-3 text-neutral-200 hover:text-accent-400 hover:bg-neutral-50/10 active:bg-neutral-50/10 rounded-lg transition-colors duration-150 text-sm font-medium min-h-[44px] flex items-center"
          >
            <span aria-hidden="true">📚</span>&nbsp;{{ $t('navigation.tutorials') }}
          </Link>
        </div>

        <!-- Mobile Demo CTA - Gold -->
        <div class="pt-3 border-t border-accent-400/20 px-3">
          <Link
            :href="demoStartHref"
            @click="closeMobileMenu"
            class="block px-4 py-3  text-neutral-50  bg-success-600 font-semibold text-sm rounded-lg hover:bg-success-500 active:opacity-90 transition-all duration-150 text-center min-h-[44px] flex items-center justify-center shadow-md"
          >
            <span aria-hidden="true">🎪</span>&nbsp;{{ $t('navigation.demo', 'Try Demo') }}
          </Link>
        </div> 

        <!-- Mobile Auth -->
        <div class="pt-3 border-t border-accent-400/20 space-y-2 sm:hidden px-3">
          <a
            v-if="!isLoggedIn"
            :href="route('login')"
            @click="closeMobileMenu"
            class="block px-4 py-3 bg-primary-600 text-white font-semibold text-sm rounded-lg hover:bg-primary-100 active:opacity-90 transition-all duration-150 text-center min-h-[44px] flex items-center justify-center shadow-md"
          >
            <span aria-hidden="true">🔐</span>&nbsp;{{ $t('navigation.login') }}
          </a>
          <button
            v-if="isLoggedIn"
            type="button"
            @click="logout"
            :disabled="isLoggingOut"
            class="w-full px-4 py-3 border border-accent-400 text-accent-400 font-semibold text-sm rounded-lg hover:bg-accent-400 hover:text-neutral-900 active:opacity-90 transition-all duration-150 min-h-[44px] flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span aria-hidden="true">🚪</span>&nbsp;{{ isLoggingOut ? $t('navigation.logging_out', 'Logging out...') : $t('navigation.logout') }}
          </button>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue'
import { router, usePage, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from 'ziggy-js'

const { t, locale } = useI18n()
const page = usePage()

const props = defineProps({
  locale: {
    type: String,
    default: null,
    validator: (value) => value === null || ['de', 'en', 'np'].includes(value),
  },
  disableLanguageSelector: {
    type: Boolean,
    default: false,
  },
  // null (default) = use the server's trail (page.props.breadcrumbs); [] = this page shows no trail.
  breadcrumbs: {
    type: Array,
    default: null,
    validator: (value) => {
      return value === null || value.every(item =>
        typeof item.label === 'string' &&
        (typeof item.url === 'string' || item.url === null)
      )
    },
  },
  electionMode: {
    type: Boolean,
    default: false, // switches to font-serif when true (election public pages)
  },
})

const currentLocale = ref(getInitialLocale())
const showMobileMenu = ref(false)
const isLoggingOut = ref(false)

const menuToggle = ref(null)

const isLoggedIn = computed(() => !!page.props.user)

// The organisation comes only from the current URL. We do not guess one from the
// user's record and offer no switcher (organisation selection belongs to the Identity design, D-75).
const currentOrganisationSlug = computed(() => {
  void page.url // re-evaluate after every Inertia visit
  try {
    const params = route().params || {}
    if (typeof params.organisation === 'string' && params.organisation !== '') return params.organisation
    if (route().current('organisations.show') && typeof params.slug === 'string') return params.slug
  } catch (e) {
    // the current URL matches no named route
  }
  return null
})

// PBDIGIT-361 H11 (Principal decision 6): the demo links keep their existing source, the organisation on the
// user record. Without one, route() would throw (Ziggy: required parameter missing) and the whole header would
// fail to render. So "Demo result" is hidden and "Try demo" uses the existing, verified public demo, which has
// no login or guest restriction.
const demoOrganisationSlug = computed(() => {
  const slug = page.props.user?.organisation?.slug
  return typeof slug === 'string' && slug !== '' ? slug : null
})
const demoStartHref = computed(() => (
  demoOrganisationSlug.value
    ? route('election.demo.start', { organisation_slug: demoOrganisationSlug.value })
    : route('public-demo.start')
))
const demoResultHref = computed(() => (
  demoOrganisationSlug.value ? route('demo-result.index', { organisation_slug: demoOrganisationSlug.value }) : null
))

// Member destinations: existing participant pages only. Showing a link grants nothing;
// every destination enforces authentication and authorisation on the server.
// "My membership" needs PBDIGIT-339 (the self-view is no longer served from a shared cache).
const memberLinks = computed(() => {
  if (!isLoggedIn.value) return []
  const links = [
    { key: 'my_organisations', href: route('organisations.index'), label: t('navigation.my_organisations', 'My organisations') },
  ]
  const slug = currentOrganisationSlug.value
  if (slug) {
    links.push({ key: 'my_membership', href: route('organisations.membership.dashboard', { organisation: slug }), label: t('navigation.my_membership', 'My membership') })
    links.push({ key: 'elections', href: route('organisations.elections.index', { organisation: slug }), label: t('navigation.elections', 'Elections') })
    links.push({ key: 'candidacy', href: route('organisations.candidacy.create', { organisation: slug }), label: t('navigation.candidacy', 'Candidacy') })
  }
  return links
})

// PBDIGIT-361 H2 (Principal: option B). Shown only with at least two items; see the template for links/current.
// H2-B (Principal: option B, 2026-11-16): the SERVER trail is PAUSED. BreadcrumbHelper gives every route whose name
// starts with "election" (55, including the start page "electiondashboard") an "Elections" crumb linking to /elections,
// which is a 404. Until the backend helper is fixed (handed to Session A), only a page's own trail is shown.
// To re-enable: `props.breadcrumbs ?? page.props.breadcrumbs ?? []` (and flip the H2-B test).
const breadcrumbs = computed(() => {
  const trail = props.breadcrumbs ?? []
  return Array.isArray(trail) && trail.length >= 2 ? trail : []
})

// PBDIGIT-361 H1 (Principal decision 2): no client-side JSON-LD. It was built with JSON.stringify and inserted with
// v-html, so a label containing a closing script tag could inject markup (stored XSS once server breadcrumbs, which carry
// organisation names, reach it). The server already builds the BreadcrumbList schema (SeoService); labels here are
// rendered only through text interpolation.

// PBDIGIT-361 L-1 (Principal decision 4): the language shown is the one the app runs in, which the shell keeps equal
// to the server's page.props.locale. No competing choice is read from or kept in localStorage; a switch asks the
// server through the `locale` cookie (SetLocale reads it on the next request).
function getInitialLocale() {
  if (props.locale && ['de', 'en', 'np'].includes(props.locale)) return props.locale
  if (locale && ['de', 'en', 'np'].includes(locale.value)) return locale.value
  return 'de'
}

function handleLanguageChange(event) {
  const newLocale = event.target.value
  if (!['de', 'en', 'np'].includes(newLocale)) return
  currentLocale.value = newLocale
  switchLanguage(newLocale)
}

function switchLanguage(newLocale) {
  if (locale) locale.value = newLocale
  const date = new Date()
  date.setFullYear(date.getFullYear() + 1)
  document.cookie = `locale=${newLocale}; expires=${date.toUTCString()}; path=/`
}

function resetLanguagePreferences() {
  // Clear all stored language preferences
  localStorage.removeItem('preferred_locale')
  document.cookie = 'locale=; max-age=0; path=/'

  // Reload page to trigger geo-detection in app.js (PBDIGIT-361 H10: no debug output in production)
  location.reload()
}

function toggleMobileMenu() {
  showMobileMenu.value = !showMobileMenu.value
}

function closeMobileMenu() {
  showMobileMenu.value = false
}

// PBDIGIT-361 H9: a failed logout is shown inline in the page language (role="alert"), not in a blocking alert().
const logoutFailed = ref(false)

function logout() {
  closeMobileMenu()
  logoutFailed.value = false
  isLoggingOut.value = true
  router.post(route('logout'), {}, {
    preserveState: false,
    preserveScroll: true,
    onFinish: () => { isLoggingOut.value = false },
    onError: () => {
      isLoggingOut.value = false
      logoutFailed.value = true
    },
  })
}

let handleEscapeKey = null
let handleResize = null
let removeNavigateListener = null

onMounted(() => {
  if (locale && currentLocale.value !== locale.value) {
    locale.value = currentLocale.value
  }

  handleEscapeKey = (event) => {
    if (event.key === 'Escape' && showMobileMenu.value) {
      closeMobileMenu()
      menuToggle.value?.focus()
    }
  }
  document.addEventListener('keydown', handleEscapeKey)

  // 1024 px = Tailwind `lg`, where the desktop navigation row takes over.
  handleResize = () => {
    if (window.innerWidth >= 1024 && showMobileMenu.value) closeMobileMenu()
  }
  window.addEventListener('resize', handleResize)

  // Inertia fires `navigate` for every visit, including browser back/forward.
  removeNavigateListener = router.on('navigate', () => closeMobileMenu())
})

onBeforeUnmount(() => {
  if (handleEscapeKey) document.removeEventListener('keydown', handleEscapeKey)
  if (handleResize) window.removeEventListener('resize', handleResize)
  if (removeNavigateListener) removeNavigateListener()
})

watch(() => props.locale, (newLocale) => {
  if (newLocale && ['de', 'en', 'np'].includes(newLocale)) {
    currentLocale.value = newLocale
    if (locale && locale.value !== newLocale) locale.value = newLocale
  }
})

// L-1: when the shell applies the server's language after a visit, the selector follows it.
watch(() => locale?.value, (active) => {
  if (active && ['de', 'en', 'np'].includes(active)) currentLocale.value = active
})
</script>

<style scoped>
/* Select styling (Tailwind doesn't style select by default) */
select {
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
}

select option {
  background-color: #1e293b;
  color: white;
}

/* Accessibility — keyboard focus uses Tailwind focus-ring classes */
a:focus-visible,
button:focus-visible,
select:focus-visible {
  outline: 2px solid rgb(212, 175, 55);
  outline-offset: 2px;
}

/* Print styles */
@media print {
  header {
    position: relative;
    box-shadow: none;
    border: none;
  }
  select, button { display: none; }
}
</style>
