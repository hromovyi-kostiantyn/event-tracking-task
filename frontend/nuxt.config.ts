// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
    ssr: false,
    devtools: { enabled: true },
    compatibilityDate: '2025-07-15',

    runtimeConfig: {
        public: {
            apiBase: 'http://localhost:8000/api',
            analyticsToken: '',
        }
    },
})