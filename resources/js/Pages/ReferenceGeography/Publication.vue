<template>
  <PublicDigitLayout>
    <Head :title="t('pages.reference-geography.publication.title', { position: entry.position })" />
    <div class="mx-auto max-w-4xl px-4 py-8 space-y-6">
      <header class="space-y-2">
        <Link :href="historyUrl" data-back class="inline-flex min-h-[24px] items-center text-sm text-primary-700 underline underline-offset-2">
          <span aria-hidden="true">←</span>&nbsp;{{ t('pages.reference-geography.publication.back') }}
        </Link>
        <h1 class="text-2xl font-bold text-neutral-900">{{ t('pages.reference-geography.publication.title', { position: entry.position }) }}</h1>
      </header>

      <KnownAtBanner :known-at="knownAt" :valid-date="validDate" />

      <PublicationEntryCard :entry="entry" :linked="false" :titled="false" />

      <section data-approval aria-labelledby="pd-approval-title" class="space-y-2">
        <h2 id="pd-approval-title" class="text-lg font-semibold text-neutral-900">{{ t('pages.reference-geography.publication.approvalTitle') }}</h2>
        <Card v-if="approval" padding="sm">
          <p data-status class="text-base font-semibold text-neutral-900">{{ statusText(approval.status) }}</p>
          <p class="text-sm text-neutral-700">{{ t('pages.reference-geography.publication.knownAt', { position: approval.knownAt }) }}</p>
          <p v-if="approval.correctedAt !== null" class="text-sm text-neutral-700">
            {{ t('pages.reference-geography.publication.correctedAt', { position: approval.correctedAt }) }}
          </p>
          <h3 class="mt-3 text-sm font-semibold text-neutral-800">{{ t('pages.reference-geography.publication.events') }}</h3>
          <ol v-if="approval.events.length" class="mt-1 space-y-1 text-sm">
            <li v-for="(item, index) in approval.events" :key="`${item.position}-${index}`" data-event>
              <Link :href="publicationUrl(item.position)" class="text-primary-700 underline underline-offset-2">
                {{ t('pages.reference-geography.publication.eventLine', { position: item.position, event: eventText(item.event) }) }}
              </Link>
            </li>
          </ol>
          <p v-else class="mt-1 text-sm text-neutral-600">{{ t('pages.reference-geography.publication.noEvents') }}</p>
        </Card>
        <p v-else class="text-sm text-neutral-700">{{ t('pages.reference-geography.publication.noApproval') }}</p>
      </section>
    </div>
  </PublicDigitLayout>
</template>

<script setup lang="ts">
// PBDIGIT-370 F4.3: one Reference Geography publication and its D-90 approval status (G-M2-3; Session A 2ca91c381;
// guide 38 §3). Renders the committed props only: { entry, approval } plus the common props. Status and events are the
// backend's AS KNOWN AT knownAt (a later finding is invisible at an earlier position); the page derives nothing.
// Links stay at the pinned position and valid date (committed routes geography.publications / geography.publication).
import { computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from 'ziggy-js'
import PublicDigitLayout from '@/Layouts/PublicDigitLayout.vue'
import Card from '@/Components/Card.vue'
import KnownAtBanner from '@/Components/ReferenceGeography/KnownAtBanner.vue'
import PublicationEntryCard from '@/Components/ReferenceGeography/PublicationEntryCard.vue'
import type { PropType } from 'vue'
import type { KnownAt, PublicationApproval, PublicationEntry } from '@/types/referenceGeography'

// Runtime props typed by the page-data contract (PublicationPageProps); imported types cannot be resolved by defineProps<…>().
const props = defineProps({
  knownAt: { type: Object as PropType<KnownAt>, required: true },
  validDate: { type: String, required: true },
  language: { type: String, required: true },
  entry: { type: Object as PropType<PublicationEntry>, required: true },
  approval: { type: Object as PropType<PublicationApproval | null>, default: null },
})
const { t, te } = useI18n()

const P = 'pages.reference-geography.publication'
const word = (key: string, code: string): string => (te(key) ? t(key) : code)
const statusText = (status: string): string => word(`${P}.status.${status}`, status)
const eventText = (event: string): string => word(`${P}.event.${event}`, event)

const historyUrl = computed(() => route('geography.publications', { position: props.knownAt.position, date: props.validDate }))
const publicationUrl = (publication: number): string =>
  route('geography.publication', { position: props.knownAt.position, publication, date: props.validDate })
</script>
