<template>
  <PublicDigitLayout>
    <Head :title="t('pages.identity-redeem.meta_title')" />
    <main class="grow flex items-center justify-center px-4 py-8 md:py-12">
      <div class="w-full max-w-xl space-y-6">
        <div>
          <h1 class="text-3xl font-bold text-neutral-900">{{ t('pages.identity-redeem.title') }}</h1>
          <p class="mt-2 text-neutral-600">{{ t('pages.identity-redeem.subtitle') }}</p>
        </div>

        <!-- success: no organisation is named here (the outcome's id stays on the server) -->
        <Card v-if="redeemed" variant="success" role="status">
          <p class="font-semibold text-neutral-900">{{ t('pages.identity-redeem.success') }}</p>
          <p class="mt-2 text-neutral-700">{{ t('pages.identity-redeem.success_next') }}</p>
        </Card>

        <!-- Identity could not answer: fail closed, nothing was decided (canonical Card, theme-defined colours only) -->
        <Card v-if="!redeemed && form.errors.unavailable" variant="danger" role="alert">
          <p class="text-sm text-neutral-900">{{ t('pages.identity-redeem.unavailable') }}</p>
        </Card>

        <Card v-if="!redeemed">
          <p class="mb-6 text-sm text-neutral-700">{{ t('pages.identity-redeem.explain') }}</p>

          <form class="space-y-6" novalidate @submit.prevent="submit">
            <!-- PI-8: ANY refusal shows this page's one neutral message; the server's text is never displayed -->
            <Input
              v-model="form.code"
              :label="t('pages.identity-redeem.label')"
              :hint="t('pages.identity-redeem.hint')"
              :error="form.errors.code ? t('pages.identity-redeem.refused') : ''"
              autocomplete="one-time-code"
              required
            />
            <Button type="submit" variant="primary" :loading="form.processing">
              {{ t('pages.identity-redeem.submit') }}
            </Button>
          </form>
        </Card>
      </div>
    </main>
  </PublicDigitLayout>
</template>

<script setup>
// PBDIGIT-419 S-6d (plan §15): the claim-redemption page over Identity's RedeemClaim (I-3). The typed code is sent
// once and never kept on the client after the request (the form is reset when it finishes).
import { computed } from 'vue'
import { Head, useForm, usePage } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from 'ziggy-js'
import PublicDigitLayout from '@/Layouts/PublicDigitLayout.vue'
import Button from '@/Components/Button.vue'
import Card from '@/Components/Card.vue'
import Input from '@/Components/Input.vue'

const { t } = useI18n()
const page = usePage()
const form = useForm({ code: '' })
const redeemed = computed(() => page.props.success === 'redeemed')

function submit() {
  form.post(route('identity.claims.redeem.store'), {
    preserveScroll: true,
    onFinish: () => form.reset('code'),
  })
}
</script>
