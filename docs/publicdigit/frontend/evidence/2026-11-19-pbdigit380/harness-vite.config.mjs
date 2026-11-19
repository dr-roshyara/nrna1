// PBDIGIT-380 visual-verification preview (synthetic data). <HARNESS> = a scratch folder outside the repository
// with node_modules symlinked from the project; <REPO> = the repository root. See README.md in this folder.
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite'
export default defineConfig({
  root: '<HARNESS>',
  plugins: [tailwindcss(), vue()],
  server: { port: 5381, strictPort: true, fs: { allow: ['<REPO>', '<HARNESS>'] } },
  resolve: { alias: [
    { find: '@inertiajs/vue3', replacement: '<HARNESS>/stubs/inertia.js' },
    { find: '@/Layouts/PublicDigitLayout.vue', replacement: '<HARNESS>/stubs/Layout.vue' },
    { find: '@', replacement: '<REPO>/resources/js' },
  ] },
})
