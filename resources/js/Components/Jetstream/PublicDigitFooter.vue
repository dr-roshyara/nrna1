<template>
    <footer class="bg-footer text-white relative overflow-hidden">
        <!-- Main Footer Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                <!-- Organisation Info -->
                <div class="lg:col-span-1">
                    <div class="mb-6">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-10 h-10 bg-linear-to-br from-gold to-gold-dark rounded-lg flex items-center justify-center">
                                <span class="text-slate-900 font-bold text-lg">PD</span>
                            </div>
                            <h3 class="text-xl font-bold text-white">
                                PublicDigit
                            </h3>
                        </div>
                        <h4 class="text-lg font-semibold mb-3 text-white/90">
                            {{ $t('platform.tagline') }}
                        </h4>
                        <p class="text-white/60 text-sm leading-relaxed mb-4">
                            {{ $t('footer.tagline') }}
                        </p>
                        <!-- PBDIGIT-361 L3: the placeholder social links (href="#") are removed until real addresses exist. -->
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="lg:col-span-1">
                    <h3 class="text-sm font-semibold uppercase tracking-widest mb-4 text-brand-gold-500">
                        {{ $t('footer.quick_links') }}
                    </h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="/dashboard" class="footer-link text-white/60 hover:text-white transition-colors duration-200 text-sm">
                                {{ $t('footer.dashboard') }}
                            </a>
                        </li>
                        <li>
                            <a href="/products" class="footer-link text-white/60 hover:text-white transition-colors duration-200 text-sm">
                                {{ $t('footer.products') }}
                            </a>
                        </li>
                        <li>
                            <a href="/solutions" class="footer-link text-white/60 hover:text-white transition-colors duration-200 text-sm">
                                {{ $t('footer.solutions') }}
                            </a>
                        </li>
                        <li>
                            <a href="/developers" class="footer-link text-white/60 hover:text-white transition-colors duration-200 text-sm">
                                {{ $t('footer.developers') }}
                            </a>
                        </li>
                        <li>
                            <a href="/api" class="footer-link text-white/60 hover:text-white transition-colors duration-200 text-sm">
                                {{ $t('footer.api') }}
                            </a>
                        </li>
                        <li>
                            <a href="/blog" class="footer-link text-white/60 hover:text-white transition-colors duration-200 text-sm">
                                {{ $t('footer.blog') }}
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Information -->
                <div class="lg:col-span-1">
                    <h3 class="text-sm font-semibold uppercase tracking-widest mb-4 text-brand-gold-500">
                        {{ $t('footer.contact_info') }}
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-brand-gold-500/70 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <div>
                                <p class="text-white/50 text-xs uppercase tracking-wider mb-1">
                                    {{ $t('footer.address') }}
                                </p>
                                <p class="text-white/80 text-sm">
                                    Public Digit Technology<br>
                                    Rathaus str 4<br>
                                    65203 Wiesbaden, Germany
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-brand-gold-500/70 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <div>
                                <p class="text-white/50 text-xs uppercase tracking-wider mb-1">
                                    {{ $t('footer.email') }}
                                </p>
                                <a :href="`mailto:${supportEmail}`" class="text-white/80 text-sm hover:text-brand-gold-500 transition-colors duration-200">
                                    {{ supportEmail }}
                                </a>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-brand-gold-500/70 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <div>
                                <p class="text-white/50 text-xs uppercase tracking-wider mb-1">
                                    {{ $t('footer.phone') }}
                                </p>
                                <a href="tel:+49-15164322589" class="text-white/80 text-sm hover:text-brand-gold-500 transition-colors duration-200">
                                    +49 151 64322589
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Newsletter & Legal Links -->
                <div class="lg:col-span-1">
                    <h3 class="text-sm font-semibold uppercase tracking-widest mb-4 text-brand-gold-500">
                        {{ $t('footer.newsletter') }}
                    </h3>
                    <p class="text-white/60 text-sm mb-4">
                        {{ $t('footer.newsletter_description') }}
                    </p>

                    <!-- PBDIGIT-362 (Principal: option A): no newsletter sign-up here until the Newsletter context publishes a
                         real one with recorded consent. The old form sent nothing but reported success. -->
                    <div class="mb-6"></div>

                    <!-- Legal Links -->
                    <div class="space-y-2">
                        <h4 class="text-xs font-semibold uppercase tracking-widest text-white/50 mb-2">
                            {{ $t('footer.legal_info') }}
                        </h4>
                        <ul class="space-y-1">
                            <li>
                                <a href="/privacy" class="footer-link text-white/60 hover:text-white transition-colors duration-200 text-sm">
                                    {{ $t('footer.privacy') }}
                                </a>
                            </li>
                            <li>
                                <a href="/terms" class="footer-link text-white/60 hover:text-white transition-colors duration-200 text-sm">
                                    {{ $t('footer.terms') }}
                                </a>
                            </li>
                            <li>
                                <a href="/cookies" class="footer-link text-white/60 hover:text-white transition-colors duration-200 text-sm">
                                    {{ $t('footer.cookies') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">

                    <!-- Copyright -->
                    <div class="text-white/40 text-sm text-center md:text-left">
                        <p>
                            &copy; {{ currentYear }} PublicDigit Inc.
                            {{ $t('footer.rights') }}
                        </p>
                    </div>

                    <!-- Back to Top -->
                    <button
                        @click="scrollToTop"
                        class="flex items-center space-x-2 px-3 py-1.5 bg-white/5 border border-white/10 hover:border-brand-gold-500/40 rounded-lg text-white/60 hover:text-brand-gold-500 transition-all duration-200 text-sm"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                        </svg>
                        <span>{{ $t('footer.back_to_top') }}</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Decorative background shield -->
        <div class="absolute top-4 right-4 opacity-5 pointer-events-none">
            <svg class="w-32 h-32 text-brand-gold-500" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2L2 7v10c0 5.55 3.84 9.74 9 11 5.16-1.26 9-5.45 9-11V7l-10-5z"/>
            </svg>
        </div>
    </footer>
</template>

<script>
export default {
    name: 'PublicDigitFooter',

    props: {
        language: {
            type: String,
            default: 'en'
        }
    },

    data() {
        return {
            currentYear: new Date().getFullYear()
        };
    },

    computed: {
        supportEmail() {
            const email = this.$t('support.email_address')
            return email.replace(/&#64;/g, '@')
        }
    },

    methods: {
        scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    },

    mounted() {
        setInterval(() => {
            this.currentYear = new Date().getFullYear();
        }, 60000);
    }
};
</script>

<style scoped>
/* Footer background — matches header slate palette */
.bg-footer {
    background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
}

/* Tailwind brand-gold classes are generated by the design system */
/* All utility classes handled by tailwind.config.js brand-gold color scale */

/* Footer link underline animation */
.footer-link {
    position: relative;
    display: inline-block;
}

.footer-link::after {
    content: '';
    position: absolute;
    width: 0;
    height: 1px;
    bottom: -2px;
    left: 0;
    background-color: rgb(212, 175, 55);
    transition: width 0.3s ease;
}

.footer-link:hover::after {
    width: 100%;
}

/* Accessibility */
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

@media (prefers-contrast: high) {
    .text-white\/60, .text-white\/80 {
        color: #ffffff;
    }
    .border-white\/10 {
        border-color: #ffffff;
    }
}
</style>
