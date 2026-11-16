// PBDIGIT-376: ESLint flat config (ESLint 9+ ignores the old .eslintrc.json). The rules are carried over UNCHANGED from
// .eslintrc.json: eslint:recommended + plugin:vue/vue3-recommended, the same env globals, the same custom rules and
// the same Pages override. The only addition is the typescript-eslint PARSER, so <script lang="ts"> and .ts files can
// be parsed at all; no TypeScript rule set is enabled. Existing errors are held by scripts/frontend-quality/baseline.json.
import js from '@eslint/js'
import pluginVue from 'eslint-plugin-vue'
import tseslint from 'typescript-eslint'
import globals from 'globals'

export default [
  { ignores: ['public/**', 'vendor/**', 'node_modules/**', 'storage/**', 'bootstrap/**', '**/*.vue.txt'] },

  js.configs.recommended, // was "eslint:recommended"
  ...pluginVue.configs['flat/recommended'], // was "plugin:vue/vue3-recommended"

  {
    files: ['**/*.{js,mjs,cjs,ts,vue}'],
    languageOptions: {
      ecmaVersion: 'latest',
      sourceType: 'module',
      globals: { ...globals.browser, ...globals.node, ...globals.es2021 }, // was env: browser, node, es2021
    },
  },
  // parsing only: TypeScript script blocks in .vue files, and .ts files
  { files: ['**/*.vue'], languageOptions: { parserOptions: { parser: tseslint.parser } } },
  { files: ['**/*.ts'], languageOptions: { parser: tseslint.parser } },

  {
    rules: {
      'vue/multi-word-component-names': 'off',
      'vue/no-v-html': 'warn',
      'vue/no-undef-properties': 'error',
      'no-restricted-imports': ['error', {
        paths: [
          {
            name: '@/Domain/Election/ElectionPhaseService',
            importNames: ['PhaseState'],
            message: 'PhaseState is removed. Use ElectionPhase from ElectionPhaseService.',
          },
          {
            name: '@/Domain/Election/ElectionPhaseService',
            importNames: ['PhaseCompletionRules'],
            message: 'PhaseCompletionRules.isCompleted() is deprecated (C.2.8). Use stateMachine.completedStates instead.',
          },
        ],
        patterns: [],
      }],
    },
  },

  {
    files: ['resources/js/Pages/**/*.vue'],
    rules: {
      'vue/no-restricted-html-elements': ['warn', {
        element: 'button',
        message: 'Use <Button> or <ActionButton> component instead of raw <button>. See CLAUDE.md for design system rules.',
      }],
    },
  },
]
