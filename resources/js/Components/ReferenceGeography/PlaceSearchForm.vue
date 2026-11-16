<template>
  <form role="search" :aria-label="t('pages.reference-geography.search.title')" class="space-y-1" @submit.prevent="submit">
    <label :for="fieldId" class="block text-sm font-medium text-neutral-800">
      {{ t('pages.reference-geography.search.label') }}
    </label>
    <div class="flex flex-wrap gap-2">
      <input
        :id="fieldId"
        v-model="form.q"
        type="search"
        name="q"
        autocomplete="off"
        class="min-w-0 flex-1 rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-500"
        :aria-invalid="form.errors.q ? 'true' : undefined"
        :aria-describedby="form.errors.q ? errorId : undefined"
      />
      <Button type="submit" :loading="form.processing">
        {{ form.processing ? t('pages.reference-geography.search.searching') : t('pages.reference-geography.search.submit') }}
      </Button>
    </div>
    <p v-if="form.errors.q" :id="errorId" role="alert" class="text-sm text-danger-600">{{ form.errors.q }}</p>
    <p v-if="otherErrors.length" role="alert" class="text-sm text-danger-600">{{ otherErrors.join(' ') }}</p>
  </form>
</template>

<script setup lang="ts">
// PBDIGIT-370 F4.1: the Reference Geography search form (G-M2-1; guide 38 §1). It submits an Inertia GET to the
// committed route geography.search at the PINNED position, keeping the valid date, so a search never jumps to another
// publication. Validation is the backend's: errors arrive in form.errors (q, date, within, scheme, limit) after the
// redirect back; this form adds no rule of its own. A result is a suggestion only (D-79).
import { computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from 'ziggy-js'
import Button from '@/Components/Button.vue'

const props = defineProps({
  position: { type: Number, required: true },
  validDate: { type: String, required: true },
  initialQuery: { type: String, default: '' },
})
const { t } = useI18n()

// One search form per page, so fixed ids are unique.
const fieldId = 'pd-geo-search-q'
const errorId = 'pd-geo-search-q-error'

const form = useForm({ q: props.initialQuery, date: props.validDate })
const otherErrors = computed(() => Object.entries(form.errors).filter(([field]) => field !== 'q').map(([, message]) => message))

function submit(): void {
  form.get(route('geography.search', { position: props.position }), { preserveScroll: true })
}
</script>
