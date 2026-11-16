<template>
    <div class="min-h-dvh flex flex-col">
        <!-- PBDIGIT-361 L4: first focusable element; visible only while focused -->
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:px-4 focus:py-2 focus:rounded-md focus:bg-white focus:text-primary-900 focus:font-semibold focus:outline-2 focus:outline-accent-500"
        >{{ $t('common.skip_to_content') }}</a>

        <public-digit-header :canRegister="canRegister" :canLogin="canLogin">
        </public-digit-header>

        <!-- Main content area (grows to fill space); the skip link and the shell's navigation focus land here -->
        <main id="main-content" tabindex="-1" class="grow focus:outline-none">
            <slot></slot>
        </main>
        
        <!-- Footer (stays at bottom) -->
        <public-digit-footer class="px-4"></public-digit-footer>
    </div>
</template>

<script>
import PublicDigitHeader from "@/Components/Jetstream/PublicDigitHeader.vue";
import PublicDigitFooter from "@/Components/Jetstream/PublicDigitFooter.vue";

export default {
    name: 'PublicDigitLayout',
    
    props: {
        canLogin: {
            type: Boolean,
            default: true
        },
        canRegister: {
            type: Boolean,
            default: true
        },
    },
    
    components: {
        PublicDigitHeader,
        PublicDigitFooter,
    },
};
</script>
