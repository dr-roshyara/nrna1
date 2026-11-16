<template>
  <Card padding="sm">
    <component :is="`h${headingLevel}`" v-if="titled" class="mb-1 text-base font-semibold text-neutral-900">
      <Link v-if="linked" :href="entry.detailUrl" class="text-primary-700 underline underline-offset-2">{{ title }}</Link>
      <template v-else>{{ title }}</template>
    </component>

    <p class="text-sm font-medium text-neutral-800">{{ kindText }}</p>
    <p v-if="entry.concernsPosition !== null" class="text-sm text-neutral-700">
      {{ t('pages.reference-geography.publications.concerns', { position: entry.concernsPosition }) }}
    </p>
    <p v-if="entry.correctsPosition !== null" class="text-sm text-neutral-700">
      {{ t('pages.reference-geography.publications.corrects', { position: entry.correctsPosition }) }}
    </p>
    <p class="mt-1 text-xs text-neutral-600">{{ t('pages.reference-geography.publications.recorded', { time: entry.recordedAt }) }}</p>
    <p v-if="entry.claimKinds.length" class="mt-1 min-w-0 break-words text-xs text-neutral-600">
      {{ t('pages.reference-geography.publications.facts', { list: facts }) }}
    </p>
    <p v-if="entry.merges.length" class="mt-1 text-xs text-neutral-600">
      {{ t('pages.reference-geography.publications.merges', entry.merges.length) }}
    </p>

    <div class="mt-2 text-sm">
      <p class="font-medium text-neutral-800">{{ t('pages.reference-geography.publications.places') }}</p>
      <ul v-if="entry.subjects.length" class="mt-1 flex flex-wrap gap-x-4">
        <li v-for="subject in entry.subjects" :key="subject.unitId" data-subject>
          <Link :href="subject.placeUrl" class="inline-block py-1"><PlaceLabelText :label="subject.label" link /></Link>
        </li>
      </ul>
      <p v-else class="text-neutral-600">{{ t('pages.reference-geography.publications.noPlaces') }}</p>
    </div>
  </Card>
</template>

<script setup lang="ts">
// PBDIGIT-370 F4.2: one publication as the backend gives it (ExplorerPageData::entry; guide 38 §2). Presentation only:
// codes (kind, notice kind, fact kinds) become words; an unknown code is shown as received. The places are links the
// backend supplied. A publication never changes anyone's address, unit or membership (D-79, D-80).
import { computed } from 'vue'
import type { PropType } from 'vue'
import { Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import Card from '@/Components/Card.vue'
import PlaceLabelText from '@/Components/ReferenceGeography/PlaceLabelText.vue'
import type { PublicationEntry } from '@/types/referenceGeography'

const props = defineProps({
  entry: { type: Object as PropType<PublicationEntry>, required: true },
  // the title links to the publication's own page (history list); not on that page itself
  linked: { type: Boolean, default: true },
  headingLevel: { type: Number, default: 2, validator: (n: number) => n >= 2 && n <= 6 },
  // F4.3: off on the publication's own page, whose h1 already names it
  titled: { type: Boolean, default: true },
})
const { t, te } = useI18n()

const P = 'pages.reference-geography'
const word = (key: string, code: string): string => (te(key) ? t(key) : code)

const title = computed(() => t(`${P}.publications.entryTitle`, { position: props.entry.position }))
const kindText = computed(() => {
  if (props.entry.kind === 'revision') return t(`${P}.publications.kindRevision`)
  const notice = props.entry.noticeKind
  return notice ? t(`${P}.publications.notice`, { kind: word(`${P}.publications.noticeKind.${notice}`, notice) }) : props.entry.kind
})
const facts = computed(() => props.entry.claimKinds.map((code) => word(`${P}.claimKind.${code}`, code)).join(', '))
</script>
