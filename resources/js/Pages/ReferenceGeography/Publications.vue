<template>
  <PublicDigitLayout>
    <Head :title="t('pages.reference-geography.publications.title')" />
    <div class="mx-auto max-w-4xl px-4 py-8 space-y-6">
      <header class="space-y-2">
        <Link :href="knownAt.explorerUrl" data-back class="inline-flex min-h-[24px] items-center text-sm text-primary-700 underline underline-offset-2">
          <span aria-hidden="true">←</span>&nbsp;{{ t('pages.reference-geography.publications.back') }}
        </Link>
        <h1 class="text-2xl font-bold text-neutral-900">{{ t('pages.reference-geography.publications.title') }}</h1>
        <p class="text-sm text-neutral-600">{{ t('pages.reference-geography.publications.intro', { position: knownAt.position }) }}</p>
      </header>

      <KnownAtBanner :known-at="knownAt" :valid-date="validDate" />

      <Card v-if="entries.length === 0" padding="none">
        <EmptyState
          :heading-level="2"
          :title="t('pages.reference-geography.publications.emptyTitle')"
          :description="t('pages.reference-geography.publications.emptyDescription', { position: knownAt.position })"
        />
      </Card>

      <ol v-else class="space-y-3">
        <li v-for="entry in entries" :key="entry.position" data-publication>
          <PublicationEntryCard :entry="entry" />
        </li>
      </ol>

      <nav :aria-label="t('pages.reference-geography.publications.title')" class="flex flex-wrap gap-x-6 gap-y-2 text-sm">
        <Link :href="pageUrl(0)" data-first class="inline-block py-1 text-primary-700 underline underline-offset-2">
          {{ t('pages.reference-geography.publications.first') }}
        </Link>
        <Link v-if="nextAfter !== null" :href="pageUrl(nextAfter)" data-next class="inline-block py-1 text-primary-700 underline underline-offset-2">
          {{ t('pages.reference-geography.publications.next') }} <span aria-hidden="true">→</span>
        </Link>
      </nav>
    </div>
  </PublicDigitLayout>
</template>

<script setup lang="ts">
// PBDIGIT-370 F4.2: Reference Geography publication history (G-M2-2; Session A 2ca91c381; guide 38 §2). Renders the
// committed props only: { entries[] (ascending, after < p <= knownAt.position), nextAfter } plus the common props.
// Paging is the backend's: the next page is "after = nextAfter" at the SAME pinned position and valid date, so a later
// publication never appears. The page computes no order, status or next position of its own.
import { Head, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from 'ziggy-js'
import PublicDigitLayout from '@/Layouts/PublicDigitLayout.vue'
import Card from '@/Components/Card.vue'
import EmptyState from '@/Components/EmptyState.vue'
import KnownAtBanner from '@/Components/ReferenceGeography/KnownAtBanner.vue'
import PublicationEntryCard from '@/Components/ReferenceGeography/PublicationEntryCard.vue'
import type { PropType } from 'vue'
import type { KnownAt, PublicationEntry } from '@/types/referenceGeography'

// Runtime props typed by the page-data contract (PublicationsPageProps); imported types cannot be resolved by defineProps<…>().
const props = defineProps({
  knownAt: { type: Object as PropType<KnownAt>, required: true },
  validDate: { type: String, required: true },
  language: { type: String, required: true },
  entries: { type: Array as PropType<PublicationEntry[]>, required: true },
  nextAfter: { type: Number as PropType<number | null>, default: null },
})
const { t } = useI18n()

// The committed route geography.publications; nextAfter is the backend's, the position and date stay pinned.
const pageUrl = (after: number): string =>
  route('geography.publications', { position: props.knownAt.position, after, date: props.validDate })
</script>
