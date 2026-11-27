import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

// Reuse the public hero rotation and release its timer when the page changes.
export function useHeroRotation(photos, interval = 5000) {
    const index = ref(0);
    const photo = computed(() => photos.value[index.value] ?? null);
    let timer;
    let preference;

    function restart() {
        clearInterval(timer);
        if (!preference || preference.matches || document.hidden || photos.value.length < 2) return;
        timer = setInterval(() => {
            index.value = (index.value + 1) % photos.value.length;
        }, interval);
    }

    function select(i) {
        index.value = i;
        restart();
    }

    watch(photos, () => select(0));
    onMounted(() => {
        preference = window.matchMedia('(prefers-reduced-motion: reduce)');
        preference.addEventListener('change', restart);
        document.addEventListener('visibilitychange', restart);
        restart();
    });
    onUnmounted(() => {
        clearInterval(timer);
        preference?.removeEventListener('change', restart);
        document.removeEventListener('visibilitychange', restart);
    });
    return { index, photo, select };
}
