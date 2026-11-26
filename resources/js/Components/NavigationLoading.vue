<script setup>
import { router } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';
import PageLoading from '@/Components/PageLoading.vue';

defineProps({ message: { type: String, default: '' } });

const visible = ref(false);
let timer;
let removeStart;
let removeFinish;

onMounted(() => {
    removeStart = router.on('start', () => {
        clearTimeout(timer);
        timer = setTimeout(() => { visible.value = true; }, 120);
    });
    removeFinish = router.on('finish', () => {
        clearTimeout(timer);
        visible.value = false;
    });
});

onUnmounted(() => {
    clearTimeout(timer);
    removeStart();
    removeFinish();
});
</script>

<template>
    <Teleport to="body">
        <PageLoading :show="visible || !!message" overlay variant="spinner" :text="message || 'Memuat...'" />
    </Teleport>
</template>
