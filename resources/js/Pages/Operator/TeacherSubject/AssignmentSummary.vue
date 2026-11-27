<script setup>
defineProps({ total: Number, done: Number, labels: Array, percent: Number });
const icons = [
    'M3 5q5-2 9 1 4-3 9-1v13q-5-2-9 1-4-3-9-1z M12 6v13',
    'M21 12a9 9 0 1 1-4-7 M8 11l4 4 9-10',
    'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0 M12 7v5l3 2',
];
const tones = ['bg-sky-50 text-sky-700','bg-emerald-50 text-emerald-700','bg-amber-50 text-amber-700'];
</script>
<template>
    <dl class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        <div v-for="(label,i) in labels" :key="label" class="flex min-w-0 items-center gap-3 rounded-xl border border-slate-200 bg-white p-3.5 shadow-sm">
            <span v-if="i < 3" class="hidden size-10 shrink-0 place-items-center rounded-xl sm:grid" :class="tones[i]"><svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path :d="icons[i]" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div class="min-w-0 flex-1"><dt class="text-xs font-semibold text-slate-600">{{ label }}</dt>
                <dd class="mt-1 flex items-center gap-2 text-xl font-bold tabular-nums" :class="i===1 || i===3 ? 'text-emerald-700' : i===2 ? 'text-amber-700' : 'text-slate-900'">
                    <progress v-if="i===3" class="assignment-progress" :value="percent" max="100" :aria-label="label"></progress>
                    {{ [total,done,total-done,percent+'%'][i] }}
                </dd>
            </div>
        </div>
    </dl>
</template>
