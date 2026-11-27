<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import FilterSelect from '@/Components/FilterSelect.vue';
import BulkChecklist from '@/Components/BulkChecklist.vue';

const props = defineProps({ years: Array, year: Object, subjects: Array, entries: Array });
const grade = ref(1);
const loadingYear = ref(false);
const form = useForm({ subjects: [], original: [] });
const copy = useForm({});
const editable = computed(() => props.year?.status === 'active');
const busy = computed(() => loadingYear.value || form.processing || copy.processing);
const options = computed(() => props.subjects.map(s => ({ id: s.id, label: s.name })));
const savedIds = computed(() => props.entries.filter(e => e.grade == grade.value).map(e => Number(e.subject_id)).sort((a,b) => a-b));

watch([grade, () => props.year?.id, () => savedIds.value.join(',')], () => {
    form.original = [...savedIds.value];
    form.subjects = [...form.original];
    form.clearErrors();
}, { immediate: true });

const dirty = computed(() => form.original.length !== form.subjects.length || form.subjects.some(id => !form.original.includes(id)));
const removesSubjects = computed(() => form.original.some(id => !form.subjects.includes(id)));
const canCopy = computed(() => editable.value && props.years.some(y => y.start_date < props.year.start_date));

function changeYear(id) {
    if (id == props.year?.id) return;
    router.get(route('operator.curriculum.index'), { year: id }, {
        onStart: () => { loadingYear.value = true; },
        onFinish: () => { loadingYear.value = false; },
    });
}

function save() {
    form.put(route('operator.curriculum.update', [props.year.id, grade.value]), { preserveScroll: true });
}
</script>

<template>
    <AppLayout>
        <Head title="Kurikulum per Tingkat" />
        <template #title>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Operator</span><span aria-hidden="true">/</span>
                <span class="font-semibold text-slate-700">Kurikulum per Tingkat</span>
            </div>
        </template>

        <div class="space-y-5">
            <header>
                <h1 class="text-balance text-lg font-bold text-slate-900">Kurikulum per Tingkat</h1>
                <p class="mt-1 text-pretty text-sm text-slate-500">Mapel yang dipilih berlaku untuk semua rombel pada tingkat ini, termasuk rombel baru.</p>
            </header>

            <div class="grid items-start gap-4 lg:grid-cols-3 lg:grid-rows-[auto_1fr]">
                <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
                    <h2 class="border-b border-slate-100 px-4 py-3.5 text-sm font-semibold text-slate-800 sm:px-5">Tahun dan tingkat</h2>
                    <div class="grid grid-cols-2 gap-3 p-4 sm:px-5 lg:grid-cols-1">
                        <div class="min-w-0">
                            <label for="curriculum-year" class="mb-1.5 block text-xs font-semibold text-slate-600">Tahun ajaran</label>
                            <FilterSelect block name="curriculum-year" placeholder="Pilih tahun" :disabled="dirty || busy || !years.length" :model-value="year?.id"
                                :options="years.map(y => ({ value:y.id, label:y.name }))" @update:model-value="changeYear" />
                        </div>
                        <div class="min-w-0">
                            <label for="curriculum-grade" class="mb-1.5 block text-xs font-semibold text-slate-600">Tingkat</label>
                            <FilterSelect block name="curriculum-grade" v-model="grade" :disabled="dirty || busy || !year"
                                :options="[1,2,3,4,5,6].map(g => ({ value:g, label:'Kelas '+g }))" />
                        </div>
                    </div>
                </section>

                <section class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2 lg:row-span-2" :aria-busy="busy">
                    <header class="flex flex-wrap items-center gap-x-3 gap-y-2 border-b border-slate-100 px-4 py-4 sm:px-5">
                        <div>
                            <h2 class="text-balance text-base font-bold text-slate-900">Mata pelajaran</h2>
                            <p v-if="year" class="mt-0.5 text-xs text-slate-500">Kelas {{ grade }} &middot; {{ year.name }}</p>
                        </div>
                        <span v-if="year && !loadingYear" aria-live="polite" class="rounded-full bg-primary-50 px-2.5 py-1 text-xs font-semibold tabular-nums text-primary-700 ring-1 ring-inset ring-primary-200">
                            {{ form.subjects.length }} {{ editable ? 'dipilih' : 'mapel' }}
                        </span>
                        <div v-if="editable && !loadingYear" class="ml-auto flex flex-wrap items-center gap-2">
                            <button v-if="dirty" :disabled="busy" class="secondary-action" @click="form.subjects = [...form.original]; form.clearErrors()">Batalkan perubahan</button>
                            <button :disabled="!dirty || busy" class="bulk-submit" @click="save">
                                {{ form.processing ? 'Menyimpan...' : 'Simpan kurikulum' }}
                            </button>
                        </div>
                    </header>

                    <p v-if="loadingYear" role="status" class="px-5 py-10 text-center text-sm text-slate-500">Memuat kurikulum...</p>
                    <template v-else-if="editable">
                        <div v-if="dirty || Object.keys(form.errors).length" class="space-y-3 border-b border-slate-200 bg-slate-50 px-4 py-4 sm:px-5">
                            <p v-if="removesSubjects" class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs leading-relaxed text-amber-800">Melepas mapel juga melepas penugasan gurunya di semua rombel tingkat ini. Mapel dengan komponen nilai harus tetap dipilih.</p>
                            <p v-for="error in form.errors" :key="error" role="alert" class="text-sm text-red-600">{{ error }}</p>
                            <p v-if="dirty" class="text-xs text-slate-600">Simpan atau batalkan perubahan sebelum berpindah tingkat atau tahun.</p>
                        </div>
                        <fieldset v-if="options.length" :disabled="busy" class="min-w-0 p-4 sm:p-5">
                            <legend class="sr-only">Pilih mata pelajaran untuk kelas {{ grade }}</legend>
                            <BulkChecklist :key="grade" v-model="form.subjects" :options="options" label="mata pelajaran" class="curriculum-list">
                                <template #count="{ visibleCount }">
                                    <span class="ml-auto text-xs tabular-nums text-slate-500">{{ visibleCount }} hasil</span>
                                </template>
                                <template #empty="{ clearQuery }">
                                    <div class="px-4 py-8 text-center">
                                        <p class="text-sm font-semibold text-slate-700">Mata pelajaran tidak ditemukan</p>
                                        <button type="button" class="secondary-action mt-2" @click="clearQuery">Hapus pencarian</button>
                                    </div>
                                </template>
                            </BulkChecklist>
                        </fieldset>
                        <div v-else class="p-6 text-center">
                            <p class="text-sm font-semibold text-slate-700">Katalog mata pelajaran masih kosong</p>
                            <Link :href="route('operator.subjects.index')" class="secondary-action mt-2 inline-block">Buka katalog mata pelajaran</Link>
                        </div>
                    </template>
                    <div v-else class="space-y-3 p-4 sm:p-5">
                        <p class="text-sm text-slate-500">{{ year ? 'Kurikulum tahun ini hanya dapat dilihat.' : 'Pilih tahun ajaran untuk melihat kurikulum.' }}</p>
                        <ul v-if="form.original.length" class="divide-y divide-slate-100 rounded-lg border border-slate-200">
                            <li v-for="s in subjects.filter(s => form.original.includes(s.id))" :key="s.id" class="px-4 py-3 text-sm text-slate-700">{{ s.name }}</li>
                        </ul>
                        <p v-else-if="year" class="rounded-lg border border-dashed border-slate-200 p-4 text-sm text-slate-600">Belum ada mapel untuk tingkat ini.</p>
                    </div>
                </section>
                <div v-if="canCopy" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:px-5 lg:col-start-1 lg:row-start-2">
                    <button class="secondary-action" :disabled="dirty || busy" @click="copy.post(route('operator.curriculum.copy',year.id), { preserveScroll:true })">
                        {{ copy.processing ? 'Menyalin...' : 'Salin kurikulum tahun sebelumnya' }}
                    </button>
                    <p class="mt-1 text-pretty text-xs text-slate-500">Menambahkan mapel yang belum ada untuk tingkat 1–6. Penugasan guru tetap diatur per rombel.</p>
                    <p v-for="error in copy.errors" :key="error" role="alert" class="mt-2 text-sm text-red-600">{{ error }}</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.secondary-action {
    @apply rounded-md px-1 py-1.5 text-xs font-semibold text-primary-700 hover:bg-primary-50 focus-visible:outline-primary-600 disabled:opacity-50;
}
.curriculum-list {
    --checklist-max-height: clamp(12rem, calc(100dvh - 28rem), 38rem);
}
@media (min-width: 1024px) {
    .curriculum-list { --checklist-max-height: clamp(12rem, calc(100dvh - 24rem), 44rem); }
}
</style>
