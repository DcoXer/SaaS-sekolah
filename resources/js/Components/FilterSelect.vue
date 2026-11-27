<script setup>
import { ref, computed, watch, nextTick, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    searchable: Boolean,
    name:        { type: String, default: undefined },
    placeholder: { type: String, default: '' },
    modelValue: { default: '' },
    options:    { type: Array,    default: () => [] }, // [{ value, label }]
    block:      { type: Boolean,  default: false },    // full-width trigger
    disabled:   { type: Boolean,  default: false },
    hasError:   { type: Boolean,  default: false },
});
const emit = defineEmits(['update:modelValue', 'change']);

const open = ref(false);
const query = ref('');
const searchInput = ref(null);
const filteredOptions = computed(() => props.options.filter(option => !props.searchable || String(option.label).toLowerCase().includes(query.value.trim().toLowerCase())));
watch(open, async value => {
    query.value = '';
    if (value && props.searchable) {
        await nextTick();
        searchInput.value?.focus();
    }
});
const el   = ref(null);
const trigger = ref(null);
const panel = ref(null);

const focusOption = async (event, direction) => {
    open.value = true;
    await nextTick();
    const buttons = Array.from(panel.value?.querySelectorAll('button') ?? []);
    if (!buttons.length) return;
    const index = buttons.indexOf(event.target);
    const activeIndex = filteredOptions.value.indexOf(selected.value);
    const next = index < 0 ? (activeIndex >= 0 ? activeIndex : direction > 0 ? 0 : buttons.length - 1)
        : (index + direction + buttons.length) % buttons.length;
    buttons[next].focus();
};

const closeMenu = () => {
    open.value = false;
    trigger.value?.focus();
};

const selected = computed(() => props.options.find(o => String(o.value) === String(props.modelValue)));

const select = (val) => {
    if (props.disabled) return;
    emit('update:modelValue', val);
    emit('change', val);
    closeMenu();
};

const handleOutside = (e) => {
    if (open.value && el.value && !el.value.contains(e.target)) open.value = false;
};
onMounted(()  => document.addEventListener('mousedown', handleOutside));
onUnmounted(() => document.removeEventListener('mousedown', handleOutside));
</script>

<template>
    <div ref="el" class="relative min-w-0"
        @keydown.down.prevent="focusOption($event, 1)" @keydown.up.prevent="focusOption($event, -1)"
        @keydown.esc="open && closeMenu()"
        @focusout="!el.contains($event.relatedTarget) && (open = false)">
        <!-- Trigger button -->
        <button
            type="button"
            ref="trigger" :id="name" :name="name" :aria-expanded="open" :aria-invalid="hasError || undefined"
            @click="!disabled && (open = !open)"
            :disabled="disabled"
            class="flex items-center gap-2 rounded-xl border bg-slate-50 py-2 pl-3.5 pr-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-primary-400 transition-[border-color,box-shadow]"
            :class="[
                disabled  ? 'cursor-not-allowed opacity-50 border-slate-200 text-slate-400'
                : hasError ? 'border-red-400 bg-white text-slate-800 ring-2 ring-red-400/20'
                : open     ? 'border-primary-400 bg-white ring-2 ring-primary-400/20 text-slate-800'
                :             'border-slate-200 text-slate-600 hover:border-slate-300',
                block ? 'w-full justify-between' : '',
            ]"
        >
            <span class="truncate text-left">{{ selected ? selected.label : (placeholder || options[0]?.label || 'Pilih') }}</span>
            <svg
                :class="['size-3.5 text-slate-400 transition-transform duration-200', open ? 'rotate-180' : '']"
                fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
            </svg>
        </button>

        <!-- Dropdown panel -->
        <Transition
            enter-from-class="opacity-0 scale-95"
            enter-active-class="transition-[transform,opacity] duration-150 ease-out origin-top"
            leave-to-class="opacity-0 scale-95"
            leave-active-class="transition-[transform,opacity] duration-100 ease-in origin-top"
        >
            <div
                v-if="open && !disabled" ref="panel"
                :class="{ 'w-full': block }"
                class="absolute left-0 top-full z-50 mt-1.5 min-w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg ring-1 ring-black/5"
            >
                <input v-if="searchable" ref="searchInput" v-model="query" type="search" aria-label="Cari guru" placeholder="Cari guru?" class="w-full border-0 border-b border-slate-200 text-sm"/>
                <div class="max-h-60 overflow-y-auto overscroll-contain py-1">
                    <p v-if="!filteredOptions.length" class="px-3 py-2 text-sm text-slate-500">Pilihan belum tersedia.</p>
                    <button
                        v-for="opt in filteredOptions"
                        :key="opt.value"
                        type="button"
                        @click="select(opt.value)"
                        class="flex w-full items-center gap-2.5 px-3.5 py-2 text-left text-sm transition-colors focus-visible:bg-primary-50 duration-100"
                        :class="String(modelValue) === String(opt.value)
                            ? 'bg-primary-50 text-primary-700 font-semibold'
                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-800'"
                    >
                        <span class="size-1.5 shrink-0 rounded-full transition-colors"
                            :class="String(modelValue) === String(opt.value) ? 'bg-primary-500' : 'bg-transparent'"/>
                        {{ opt.label }}
                    </button>
                </div>
            </div>
        </Transition>
    </div>
</template>
