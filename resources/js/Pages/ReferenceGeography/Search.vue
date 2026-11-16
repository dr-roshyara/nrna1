<template>
  <PublicDigitLayout>
    <Head :title="t('pages.reference-geography.search.title')" />
    <div class="mx-auto max-w-4xl px-4 py-8 space-y-6">
      <header class="space-y-2">
        <Link :href="knownAt.explorerUrl" data-back class="inline-flex min-h-[24px] items-center text-sm text-primary-700 underline underline-offset-2">
          <span aria-hidden="true">←</span>&nbsp;{{ t('pages.reference-geography.search.back') }}
        </Link>
        <h1 class="text-2xl font-bold text-neutral-900">{{ t('pages.reference-geography.search.title') }}</h1>
        <p class="text-sm text-neutral-600">{{ t('pages.reference-geography.search.suggestion') }}</p>
      </header>

      <KnownAtBanner :known-at="knownAt" :valid-date="validDate" />

      <PlaceSearchForm :position="knownAt.position" :valid-date="validDate" :initial-query="query" />

      <p role="status" class="text-sm text-neutral-600">{{ t('pages.reference-geography.search.count', results.length) }}</p>

      <Card v-if="results.length === 0" padding="none">
        <EmptyState
          :heading-level="2"
          :title="t('pages.reference-geography.search.emptyTitle', { query })"
          :description="t('pages.reference-geography.search.emptyDescription')"
        />
      </Card>

      <ol v-else class="space-y-3">
        <li v-for="result in results" :key="result.unitId" data-result>
          <Card padding="sm">
            <Link :href="result.placeUrl" class="inline-block py-1">
              <PlaceLabelText :label="result.label" link />
            </Link>
            <p class="mt-1 text-sm font-medium text-neutral-800">{{ qualityText(result.quality) }}</p>
            <p class="mt-1 min-w-0 break-words text-xs text-neutral-600">{{ matchedText(result) }}</p>
            <p v-if="result.partial" class="mt-1 text-xs text-neutral-600">{{ t('pages.reference-geography.search.partial') }}</p>
            <p v-if="result.mergedInto" data-merged class="mt-1 text-xs">
              <Link :href="result.mergedInto.placeUrl" class="text-primary-700 underline underline-offset-2">
                {{ t('pages.reference-geography.search.mergedInto') }}
              </Link>
            </p>
          </Card>
        </li>
      </ol>
    </div>
  </PublicDigitLayout>
</template>

<script setup lang="ts">
// PBDIGIT-370 F4.1: Reference Geography search results (G-M2-1; Session A 2ca91c381; guide 38 §1). Renders the
// committed props only: { query, results[] } plus the common knownAt / validDate / language. Order, quality and
// "as known at" are the backend's; the page decides nothing. A result is a SUGGESTION of an official place and is
// never connected to an address, a unit or a committee (D-79, D-80, D-147).
import { Head, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import PublicDigitLayout from '@/Layouts/PublicDigitLayout.vue'
import Card from '@/Components/Card.vue'
import EmptyState from '@/Components/EmptyState.vue'
import KnownAtBanner from '@/Components/ReferenceGeography/KnownAtBanner.vue'
import PlaceLabelText from '@/Components/ReferenceGeography/PlaceLabelText.vue'
import PlaceSearchForm from '@/Components/ReferenceGeography/PlaceSearchForm.vue'
import type { PropType } from 'vue'
import type { KnownAt, SearchMatch } from '@/types/referenceGeography'

// Runtime props typed by the page-data contract (SearchPageProps); imported types cannot be resolved by defineProps<…>().
defineProps({
  knownAt: { type: Object as PropType<KnownAt>, required: true },
  validDate: { type: String, required: true },
  language: { type: String, required: true },
  query: { type: String, required: true },
  results: { type: Array as PropType<SearchMatch[]>, required: true },
})
const { t, te } = useI18n()

// The contract's quality codes as text; an unknown code is shown as received, never hidden or re-ranked.
const qualityText = (quality: string): string => {
  const key = `pages.reference-geography.search.quality.${quality}`
  return te(key) ? t(key) : quality
}

const matchedText = (result: SearchMatch): string => {
  const base = result.matchedOn === 'identifier' ? 'matchedCode' : 'matchedName'
  const params = { value: result.matchedValue, detail: result.detail }
  return t(`pages.reference-geography.search.${result.detail ? base : `${base}Short`}`, params)
}
</script>
