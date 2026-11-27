<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import PublicHeader from '@/Components/PublicHeader.vue';
import PublicFooter from '@/Components/PublicFooter.vue';
import NavigationLoading from '@/Components/NavigationLoading.vue';

const page = usePage();
const activeSection = computed(() => page.url.split(/[?#]/)[0].split('/')[1] || '');
</script>

<template>
    <div class="public-page overflow-x-clip bg-white antialiased" style="font-family: 'Plus Jakarta Sans', sans-serif">
        <PublicHeader :key="page.component" :school="page.props.school" :can-login="page.props.canLogin"
            :is-logged-in="page.props.isLoggedIn" :dashboard-route="page.props.dashboardRoute"
            :ppdb-active="page.props.ppdbActive" :active-page="activeSection" />
        <slot />
        <PublicFooter />
    </div>
    <NavigationLoading />
</template>

<style scoped>
/* Keep focused controls and anchor destinations below the sticky public navbar. */
:global(html:has(.public-page)) {
    scroll-padding-top: calc(4rem + 1px);
}

@media (prefers-reduced-motion: no-preference) {
    .public-page :deep([data-reveal="pending"]:not(:focus-within)) {
        opacity: 0;
    }
    .public-page :deep([data-reveal="visible"]) {
        animation: public-reveal 700ms cubic-bezier(.4,0,.2,1) var(--reveal-delay) backwards;
    }
    .public-page > :deep(.min-h-screen) {
        animation: public-page-enter 320ms ease-out;
    }
}

@keyframes public-reveal {
    from { opacity: 0; transform: var(--reveal-from); }
    to { opacity: 1; transform: none; }
}

@media (prefers-reduced-motion: reduce) {
    .public-page :deep(*) {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        transition-delay: 0s !important;
    }
}

@keyframes public-page-enter {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>
