<script setup>
import NavigationLoading from '@/Components/NavigationLoading.vue';
</script>

<template>
    <div class="public-page bg-white">
        <slot />
    </div>
    <NavigationLoading />
</template>

<style scoped>
@media (prefers-reduced-motion: no-preference) {
    .public-page > :deep(.min-h-screen) {
        animation: public-page-enter 320ms ease-out;
    }
}

@keyframes public-page-enter {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>
