import { defineConfig } from 'vitest/config';
import vue from '@vitejs/plugin-vue';
import path from 'path';

export default defineConfig({
    plugins: [vue()],
    test: {
        globals: true,
        environment: 'jsdom',
        coverage: {
            provider: 'v8',
            reporter: ['text', 'json', 'html'],
            include: ['resources/js/**/*.vue'],
            exclude: [
                'node_modules/',
                'tests/'
            ]
        }
    },
    resolve: {
        alias: {
            '@': path.resolve(__dirname, './resources/js'),
        },
        // PBDIGIT-391: the same list as vite.config.js, so tests resolve imports exactly as the build does
        // (e.g. `@/Shared/ShowCandidate` without `.vue`, which the build accepts and Vitest refused).
        extensions: ['.ts', '.tsx', '.js', '.vue', '.json'],
    }
});
