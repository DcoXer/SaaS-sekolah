<script setup>
import { ref, watch } from 'vue';

defineOptions({ inheritAttrs: false });
const props = defineProps({ src: { type: String, required: true }, slideshow: Boolean });
const displayed = ref(props.src);

watch(() => props.src, async (src, _, onCleanup) => {
    if (!props.slideshow) {
        displayed.value = src;
        return;
    }

    // Keep the previous frame visible while the next CMS upload is downloading.
    let current = true;
    onCleanup(() => { current = false; });
    const next = new Image();
    next.src = src;
    try {
        await next.decode();
        if (current) displayed.value = src;
    } catch {
        // A failed slide must not replace a working background.
    }
});
</script>

<template>
    <Transition :enter-active-class="slideshow ? 'motion-safe:transition-opacity motion-safe:duration-1000' : 'motion-safe:transition-opacity motion-safe:duration-500'"
        :leave-active-class="slideshow ? 'motion-safe:transition-opacity motion-safe:duration-1000' : 'motion-safe:transition-opacity motion-safe:duration-500'"
        enter-from-class="opacity-0" leave-to-class="opacity-0">
        <img :key="displayed" :src="displayed" alt="" v-bind="$attrs" />
    </Transition>
</template>
