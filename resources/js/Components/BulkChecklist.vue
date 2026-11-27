<script setup>
import { computed, ref } from 'vue';

const props = defineProps({ options: { type: Array, required: true }, label: { type: String, required: true } });
const selected = defineModel({ type: Array, required: true });
const query = ref('');
const visible = computed(() => props.options.filter(item =>
    [item.label, item.detail].filter(Boolean).join(' ').toLowerCase().includes(query.value.trim().toLowerCase())
));
function clearQuery() {
    query.value = '';
}
function selectVisible() {
    selected.value = [...new Set([...selected.value, ...visible.value.map(item => item.id)])];
}
</script>
<template>
    <div class="space-y-2">
        <input v-model="query" type="search" :aria-label="'Cari ' + label" :placeholder="'Cari ' + label" class="w-full rounded-xl border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-500 focus:border-primary-400 focus:bg-white focus:ring-2 focus:ring-primary-400/20" />
        <div class="bulk-actions flex flex-wrap items-center gap-3 text-xs">
            <button type="button" :disabled="!visible.length" class="rounded-md px-1 py-1.5 font-semibold text-primary-700 hover:bg-primary-50 focus-visible:outline-primary-600 disabled:opacity-50" @click="selectVisible">Pilih semua hasil</button>
            <button type="button" :disabled="!selected.length" class="rounded-md px-1 py-1.5 font-semibold text-slate-600 hover:bg-slate-100 focus-visible:outline-primary-600 disabled:opacity-50" @click="selected = []">Batalkan semua</button>
            <span v-if="!$slots.count" aria-live="polite" class="ml-auto rounded-full bg-primary-50 px-2.5 py-1 font-semibold tabular-nums text-primary-700 ring-1 ring-inset ring-primary-200">{{ selected.length }} dipilih</span>
            <slot name="count" :visible-count="visible.length" />
        </div>
        <div class="bulk-list overflow-y-auto rounded-xl border border-slate-200">
            <label v-for="item in visible" :key="item.id" class="flex min-h-11 cursor-pointer items-center gap-3 border-b border-slate-100 px-3 py-2 text-sm last:border-0 hover:bg-slate-50 has-[:checked]:bg-primary-50 has-[:checked]:text-primary-800 has-[:checked]:font-semibold focus-within:ring-2 focus-within:ring-inset focus-within:ring-primary-400">
                <input v-model="selected" type="checkbox" :value="item.id" class="size-4 shrink-0 rounded border-slate-300 text-primary-600 focus:ring-primary-400" />
                <span>{{ item.label }} <small v-if="item.detail" class="block text-slate-500">{{ item.detail }}</small></span>
            </label>
            <slot v-if="!visible.length" name="empty" :clear-query="clearQuery"><p class="p-3 text-sm text-slate-500">Tidak ada hasil.</p></slot>
        </div>
    </div>
</template>

<style scoped>
.bulk-list {
    max-height: var(--checklist-max-height, clamp(10rem, 38dvh, 20rem));
    scrollbar-width: thin;
    scrollbar-color: theme('colors.slate.300') transparent;
}
@media (forced-colors: active) {
    .bulk-list { scrollbar-color: auto; }
}
</style>
