<template>
  <div class="flex flex-col items-center justify-center py-16 px-6 text-center">
    <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-5">
      <slot name="icon">
        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
        </svg>
      </slot>
    </div>
    <component :is="`h${headingLevel}`" class="text-base font-semibold text-slate-800 mb-1">{{ title }}</component>
    <p class="text-sm text-slate-500 max-w-xs mb-6">{{ description }}</p>
    <slot name="action" />
  </div>
</template>

<script setup>
defineProps({
  title:       { type: String, required: true },
  description: { type: String, default: '' },
  // PBDIGIT-361 S1: the caller picks the level that continues its page outline (h2 right under the page h1).
  // Default 3 keeps every existing caller unchanged; 1 is excluded because the page owns its only h1.
  headingLevel: { type: Number, default: 3, validator: (level) => [2, 3, 4, 5, 6].includes(level) },
})
</script>
