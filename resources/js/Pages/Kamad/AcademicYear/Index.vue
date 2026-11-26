<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/Modal.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { academicYearStatus, isPastActivePeriod } from '@/Components/academicYearStatus';

const props = defineProps({
    previews: { type: Object, required: true },
    today: { type: String, required: true },
    academicYears: { type: Array, required: true },
});

// ── Confirm Approve Modal ─────────────────────────────────────────────────────
const showConfirm = ref(false);
const selected   = ref(null);

const form = useForm({});
const returning = ref(null);
const revision = useForm({ note: '' });

const openReturn = (year) => {
    revision.clearErrors();
    revision.note = '';
    returning.value = year;
};
const sendReturn = () => {
    revision.patch(route('kamad.academic-years.return', returning.value.id), {
        onSuccess: () => { returning.value = null; },
    });
};

const openConfirm = (year) => {
    form.clearErrors();
    selected.value = year;
    showConfirm.value = true;
};

const confirmApprove = () => {
    form.patch(route(selected.value.approved_at ? 'kamad.academic-years.activate' : 'kamad.academic-years.approve', selected.value.id), {
        onSuccess: () => {
            showConfirm.value = false;
            selected.value    = null;
        },
    });
};

// ── Helpers ───────────────────────────────────────────────────────────────────
const expiredActive = computed(() => props.academicYears.find(year => isPastActivePeriod(year, props.today)));

const actionLabel = (year) => {
    if (!year.approved_at) return 'Setujui';
    if (props.today < year.start_date.slice(0, 10)) return 'Mulai ' + formatDate(year.start_date);
    if (props.today > year.end_date.slice(0, 10)) return 'Periode berakhir';
    return 'Aktifkan';
};
const canAct = (year) => !year.approved_at || actionLabel(year) === 'Aktifkan';

const formatDate = (dateStr) => {
    if (!dateStr) return '—';
    return new Date(dateStr).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta' });
};
</script>

<template>
    <AppLayout>
        <Head title="Tahun Ajaran" />

        <template #title>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Kamad</span>
                <span>/</span>
                <span class="font-semibold text-slate-700">Tahun Ajaran</span>
            </div>
        </template>

        <div class="space-y-4">

            <!-- Page heading -->
            <div>
                <h2 class="text-balance text-lg font-bold text-slate-900">Tahun Ajaran</h2>
                <p class="text-pretty text-sm text-slate-500">
                    Setujui pengajuan operator terlebih dahulu. Setelah periode dimulai, pilih Aktifkan untuk mengganti tahun ajaran.
                </p>
            </div>

            <aside v-if="expiredActive" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                <p class="font-semibold">Periode {{ expiredActive.name }} berakhir pada {{ formatDate(expiredActive.end_date) }}.</p>
                <p class="mt-1">Sekolah masih menggunakan tahun ini sampai Kepala Madrasah mengaktifkan tahun berikutnya. Periksa pengajuan tahun berikutnya di daftar ini. Jika belum ada, minta operator mengajukannya.</p>
            </aside>

            <!-- Empty state -->
            <div
                v-if="academicYears.length === 0"
                class="flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-white py-16 text-center"
            >
                <svg class="mb-3 size-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
                <p class="text-sm font-semibold text-slate-700">Belum ada tahun ajaran</p>
                <p class="mt-1 text-xs text-slate-400">Operator belum membuat tahun ajaran.</p>
            </div>

            <template v-else>

            <!-- Mobile cards -->
            <div class="space-y-3 sm:hidden">
                <div
                    v-for="year in academicYears"
                    :key="year.id"
                    class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ year.name }}</p>
                            <p class="mt-0.5 text-xs text-slate-400">
                                {{ formatDate(year.start_date) }} — {{ formatDate(year.end_date) }}
                            </p>
                        </div>
                        <span
                            class="shrink-0 inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1"
                            :class="academicYearStatus(year, today).badge"
                        >
                            {{ academicYearStatus(year, today).label }}
                        </span>
                    </div>
                    <div v-if="year.status === 'pending' && !year.revision_note" class="mt-3 border-t border-slate-100 pt-3">
                        <button
                            :disabled="!canAct(year)"
                            @click="openConfirm(year)"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-primary-500 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition-[background-color] duration-150 hover:bg-primary-600 disabled:opacity-60"
                        >
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            {{ actionLabel(year) }}
                        </button>
                            <button v-if="year.status === 'pending' && !year.approved_at && !year.revision_note" class="ml-3 text-xs font-semibold text-primary-700" @click="openReturn(year)">Minta perbaikan</button>
                    </div>
                </div>
            </div>

            <!-- Desktop table -->
            <div class="hidden sm:block overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500">Nama</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500">Mulai</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500">Selesai</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500">Status</th>
                            <th class="px-5 py-3.5 text-right text-xs font-semibold text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr
                            v-for="year in academicYears"
                            :key="year.id"
                            class="transition-[background-color] duration-150 hover:bg-slate-50"
                        >
                            <td class="px-5 py-4">
                                <span class="text-sm font-semibold text-slate-800">{{ year.name }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="tabular-nums text-sm text-slate-600">{{ formatDate(year.start_date) }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="tabular-nums text-sm text-slate-600">{{ formatDate(year.end_date) }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1"
                                    :class="academicYearStatus(year, today).badge"
                                >
                                    {{ academicYearStatus(year, today).label }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <button
                                    v-if="year.status === 'pending' && !year.revision_note"
                                    :disabled="!canAct(year)"
                            @click="openConfirm(year)"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-primary-500 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition-[background-color] duration-150 hover:bg-primary-600 disabled:opacity-60"
                                >
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    {{ actionLabel(year) }}
                                </button>
                            <button v-if="year.status === 'pending' && !year.approved_at && !year.revision_note" class="ml-3 text-xs font-semibold text-primary-700" @click="openReturn(year)">Minta perbaikan</button>
                                <span v-if="year.status !== 'pending' || year.revision_note" class="text-xs text-slate-400">—</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            </template>

        </div>

        <!-- ── Confirm Approve Modal ──────────────────────────────────────────── -->
        <Modal :show="showConfirm" max-width="sm" @close="showConfirm = false">
            <div class="px-6 py-5">

                <!-- Icon + title -->
                <div class="mb-4 flex items-start gap-4">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-amber-100">
                        <svg class="size-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">{{ selected?.approved_at ? 'Aktifkan' : 'Setujui' }} Tahun Ajaran?</h3>
                        <p class="mt-1 text-pretty text-sm text-slate-500">
                            Tahun ajaran <strong class="text-slate-700">{{ selected?.name }}</strong> {{ selected?.approved_at ? 'akan menggantikan tahun aktif.' : 'akan disetujui. Tahun aktif dan data siswa tetap seperti sekarang.' }}
                        </p>
                    </div>
                </div>

                <div v-if="selected?.approved_at && previews[selected.id]" class="mb-4 space-y-2 text-sm">
                    <p v-if="previews[selected.id].previous">Tahun yang akan ditutup <strong>{{ previews[selected.id].previous }}</strong></p>
                    <dl class="grid grid-cols-[1fr_auto] gap-1">
                        <dt>Naik tingkat</dt><dd>{{ previews[selected.id].promoted }}</dd>
                        <dt>Lulus kelas 6</dt><dd>{{ previews[selected.id].graduated }}</dd>
                        <dt>Siswa baru dari PPDB</dt><dd>{{ previews[selected.id].incoming }}</dd>
                        <dt>Perlu penempatan rombel</dt><dd>{{ previews[selected.id].unplaced }}</dd>
                    </dl>
                    <p class="text-xs text-slate-600">Perkiraan berdasarkan data saat halaman dibuka. Operator mengatur penempatan rombel melalui menu Kelas.</p>
                </div>
                <!-- Warning -->
                <div v-if="selected?.approved_at" class="mb-5 flex items-start gap-2 rounded-lg bg-amber-50 px-3.5 py-3">
                    <svg class="mt-0.5 size-4 shrink-0 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                    <p class="text-pretty text-xs text-amber-700">
                        Siswa aktif tingkat 1 sampai 5 yang terdaftar di rombel tahun sebelumnya naik satu tingkat dan memulai tahun baru tanpa rombel. Penempatan awal mereka di tahun baru akan dilepas. Siswa tingkat 6 dari rombel sebelumnya lulus. Pendaftar PPDB yang diterima untuk tahun ini masuk sebagai siswa kelas 1.
                    </p>
                </div>

                <p v-if="form.errors.action" role="alert" class="mb-3 text-sm text-red-700">{{ form.errors.action }}</p>
                <!-- Actions -->
                <div class="flex items-center justify-end gap-3">
                    <button
                        type="button"
                        @click="showConfirm = false"
                        class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 transition-[background-color] duration-150 hover:bg-slate-100"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        :disabled="form.processing"
                        @click="confirmApprove"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-primary-500 px-4 py-2 text-sm font-semibold text-white transition-[background-color] duration-150 hover:bg-primary-600 disabled:opacity-60"
                    >
                        <svg
                            v-if="form.processing"
                            class="size-4 animate-spin"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        {{ form.processing ? 'Memproses...' : selected?.approved_at ? 'Ya, Aktifkan' : 'Ya, Setujui' }}
                    </button>
                </div>
            </div>
        </Modal>

        <Modal :show="!!returning" max-width="sm" @close="returning = null">
            <form @submit.prevent="sendReturn" class="space-y-4 p-5">
                <h3 class="font-bold">Minta perbaikan {{ returning?.name }}</h3>
                <label class="block text-sm" for="revision-note">Apa yang perlu diperbaiki operator?</label>
                <textarea id="revision-note" v-model="revision.note" required maxlength="500" class="w-full rounded-lg border-slate-300"></textarea>
                <p v-if="revision.errors.note || revision.errors.action" role="alert" class="text-sm text-red-700">{{ revision.errors.note || revision.errors.action }}</p>
                <div class="flex justify-end gap-4 text-sm">
                    <button type="button" @click="returning = null">Batal</button>
                    <button :disabled="revision.processing" class="font-semibold text-primary-700">Kembalikan ke operator</button>
                </div>
            </form>
        </Modal>
    </AppLayout>
</template>
