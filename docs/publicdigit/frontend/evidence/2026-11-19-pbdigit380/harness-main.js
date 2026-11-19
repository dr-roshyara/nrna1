import { createApp, h } from 'vue'
import './app.css'
import Index from '@/Pages/Elections/Voters/Index.vue'
window.route = (name) => `/preview/${name}`
const row = (i, status, voted) => ({ id: `m-${i}`, user_id: `u-${i}`, status, has_voted: voted, assigned_at: '2026-10-01', suspension_status: null, suspension_proposed_by: null, metadata: {}, user: { name: `Synthetic Voter ${i}`, email: `voter${i}@example.test` } })
const params = new URLSearchParams(location.search)
const app = createApp({ render: () => h(Index, {
  election: { id: 'e-1', slug: 'preview-election', name: 'Preview Election (synthetic)', type: 'real', state: 'voting_active' },
  organisation: { slug: 'preview-org', name: 'Preview Org', uses_full_membership: false },
  voters: { data: [row(1,'active',true), row(2,'active',false), row(3,'inactive',false), row(4,'active',true)], links: [], current_page: 1, per_page: 50, from: 1, to: 4, total: 4 },
  stats: { active_voters: 3, eligible_voters: 4, by_status: { active: 3, inactive: 1 } },
  admission: { required: false, available: true, bulkVerifiableCount: 0 },
  identityVerification: {},
  filters: params.get('voted') ? { voted: params.get('voted') } : {},
}) })
app.config.globalProperties.route = window.route
app.config.globalProperties.$page = { props: { errors: {}, flash: {}, auth: { user: { name: 'Chief One' } } } }
app.mount('#app')
