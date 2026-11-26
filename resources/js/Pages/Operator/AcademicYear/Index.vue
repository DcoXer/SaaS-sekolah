<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/Modal.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { academicYearStatus, isPastActivePeriod } from '@/Components/academicYearStatus';

const props = defineProps({
    today: { type: String, required: true },
    academicYears: { type: Array, required: true },
});

// ── Modal ────────────────────────────────────────────────────────────────────
const showModal = ref(false);
const editing = ref(null);
const cancelling = ref(null);
const cancelForm = useForm({});

const form = useForm({
    name:       '',
    start_date: '',
    end_date:   '',
});

const submit = () => {
    const options = {
        onSuccess: () => {
            showModal.value = false;
            form.reset();
        },
    };
    if (editing.value) form.patch(route('operator.academic-years.update', editing.value.id), options);
    else form.post(route('operator.academic-years.store'), options);
};

const openCancel = (year) => {
    cancelForm.clearErrors();
    cancelling.value = year;
};

const cancel = () => {
    cancelForm.delete(route('operator.academic-years.destroy', cancelling.value.id), {
        onSuccess: () => { cancelling.value = null; },
    });
};

const openModal = (year = null) => {
    editing.value = year;
    form.reset();
    form.clearErrors();
    if (year) {
        form.name = year.name;
        form.start_date = year.start_date.slice(0, 10);
        form.end_date = year.end_date.slice(0, 10);
    }
    showModal.value = true;
};

// ── Helpers ──────────────────────────────────────────────────────────────────
const expiredActive = computed(() => props.academicYears.find(year => isPastActivePeriod(year, props.today)));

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
                <span>Operator</span>
                <span>/</span>
                <span class="font-semibold text-slate-700">Tahun Ajaran</span>
            </div>
        </template>

        <div class="space-y-4">

            <!-- Page heading -->
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-balance text-lg font-bold text-slate-900">Tahun Ajaran</h2>
                    <p class="text-pretty text-sm text-slate-500">
                        Buat tahun ajaran baru. Aktivasi dilakukan oleh Kepala Madrasah.
                    </p>
                </div>
                <button
                    @click="openModal()"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-primary-500 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition-[background-color] duration-150 hover:bg-primary-600"
                >
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah
                </button>
            </div>

            <aside v-if="expiredActive" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                <p class="font-semibold">Periode {{ expiredActive.name }} berakhir pada {{ formatDate(expiredActive.end_date) }}.</p>
                <p class="mt-1">Sekolah masih menggunakan tahun ini sampai Kepala Madrasah mengaktifkan tahun berikutnya. Periksa pengajuan tahun berikutnya di daftar ini. Jika belum ada, pilih Tambah untuk mengajukannya.</p>
            </aside>

            <p v-if="!expiredActive && academicYears.some(year => year.status === 'active')" class="text-sm text-slate-600">
                Untuk menempatkan siswa pada tahun aktif, buka <Link :href="route('operator.classrooms.index')" class="font-semibold text-primary-700 underline">Kelas</Link>, pilih rombel tahun tersebut, lalu tambahkan siswa.
            </p>

            <!-- Empty state -->
            <div
                v-if="academicYears.length === 0"
                class="flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-white py-16 text-center"
            >
                <svg class="mb-3 size-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
                <p class="text-sm font-semibold text-slate-700">Belum ada tahun ajaran</p>
                <p class="mt-1 text-xs text-slate-400">Buat tahun ajaran pertama untuk memulai.</p>
                <button
                    @click="openModal()"
                    class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-primary-500 px-4 py-2 text-sm font-semibold text-white transition-[background-color] duration-150 hover:bg-primary-600"
                >
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Tahun Ajaran
                </button>
            </div>

            <template v-else>

            <!-- Mobile card list -->
            <div class="sm:hidden space-y-2">
                <div
                    v-for="year in academicYears"
                    :key="year.id"
                    class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
                >
                    <div class="flex items-start justify-between p-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ year.name }}</p>
                            <p class="mt-0.5 text-xs text-slate-400">{{ formatDate(year.start_date) }} — {{ formatDate(year.end_date) }}</p>
                        </div>
                        <span
                            class="ml-2 inline-flex shrink-0 items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1"
                            :class="academicYearStatus(year, today).badge"
                        >
                            {{ academicYearStatus(year, today).label }}
                        </span>
                    </div>
                    <div class="px-4 pb-3" v-if="year.status === 'pending' && !year.approved_at"><div v-if="year.status === 'pending' && !year.approved_at" class="space-y-2">
                            <p v-if="year.revision_note" class="break-words text-sm text-amber-800">{{ year.revision_note }}</p>
                            <div class="flex flex-wrap gap-4 text-xs font-semibold">
                                <button class="text-primary-700" @click="openModal(year)">Ubah pengajuan</button>
                                <button class="text-red-700" @click="openCancel(year)">Batalkan</button>
                            </div>
                        </div></div>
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
                            <th class="px-5 py-3 text-left text-xs text-slate-500">Aksi</th>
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
                            <td class="px-5 py-4"><div v-if="year.status === 'pending' && !year.approved_at" class="space-y-2">
                            <p v-if="year.revision_note" class="break-words text-sm text-amber-800">{{ year.revision_note }}</p>
                            <div class="flex flex-wrap gap-4 text-xs font-semibold">
                                <button class="text-primary-700" @click="openModal(year)">Ubah pengajuan</button>
                                <button class="text-red-700" @click="openCancel(year)">Batalkan</button>
                            </div>
                        </div></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            </template>

        </div>

        <!-- ── Create Modal ────────────────────────────────────────────────────── -->
        <Modal :show="showModal" max-width="md" @close="showModal = false">
            <form @submit.prevent="submit">
                <!-- Header -->
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h3 class="text-balance text-base font-bold text-slate-900">{{ editing ? 'Ubah pengajuan' : 'Tambah Tahun Ajaran' }}</h3>
                    <button
                        type="button"
                        aria-label="Tutup modal"
                        @click="showModal = false"
                        class="flex size-8 items-center justify-center rounded-lg text-slate-400 transition-[background-color,color] duration-150 hover:bg-slate-100 hover:text-slate-600"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="space-y-4 px-6 py-5">

                    <p v-if="form.errors.action" role="alert" class="text-sm text-red-700">{{ form.errors.action }}</p>
                    <!-- Nama -->
                    <div>
                        <label for="name" class="mb-1.5 block text-xs font-semibold text-slate-600">
                            Nama Tahun Ajaran <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            placeholder="Contoh: 2024/2025"
                            maxlength="20"
                            :class="[
                                'w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-300 outline-none transition-[border-color,box-shadow] duration-150',
                                'focus:border-primary-400 focus:ring-2 focus:ring-primary-400/20',
                                form.errors.name ? 'border-red-400' : 'border-slate-200',
                            ]"
                        />
                        <p v-if="form.errors.name" class="mt-1.5 text-xs text-red-500">{{ form.errors.name }}</p>
                    </div>

                    <!-- Dates -->
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label for="start_date" class="mb-1.5 block text-xs font-semibold text-slate-600">
                                Tanggal Mulai <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="start_date"
                                v-model="form.start_date"
                                type="date"
                                :class="[
                                    'w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-800 outline-none transition-[border-color,box-shadow] duration-150',
                                    'focus:border-primary-400 focus:ring-2 focus:ring-primary-400/20',
                                    form.errors.start_date ? 'border-red-400' : 'border-slate-200',
                                ]"
                            />
                            <p v-if="form.errors.start_date" class="mt-1.5 text-xs text-red-500">{{ form.errors.start_date }}</p>
                        </div>
                        <div>
                            <label for="end_date" class="mb-1.5 block text-xs font-semibold text-slate-600">
                                Tanggal Selesai <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="end_date"
                                v-model="form.end_date"
                                type="date"
                                :min="form.start_date || undefined"
                                :class="[
                                    'w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-800 outline-none transition-[border-color,box-shadow] duration-150',
                                    'focus:border-primary-400 focus:ring-2 focus:ring-primary-400/20',
                                    form.errors.end_date ? 'border-red-400' : 'border-slate-200',
                                ]"
                            />
                            <p v-if="form.errors.end_date" class="mt-1.5 text-xs text-red-500">{{ form.errors.end_date }}</p>
                        </div>
                    </div>

                    <!-- Info note -->
                    <div class="flex items-start gap-2 rounded-lg bg-amber-50 px-3.5 py-3">
                        <svg class="mt-0.5 size-4 shrink-0 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                        <p class="text-pretty text-xs text-amber-700">
                            Setelah dibuat, tahun ajaran akan berstatus <strong>Menunggu Persetujuan</strong> hingga disetujui oleh Kepala Madrasah.
                        </p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 px-6 py-4">
                    <button
                        type="button"
                        @click="showModal = false"
                        class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 transition-[background-color] duration-150 hover:bg-slate-100"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-primary-500 px-4 py-2 text-sm font-semibold text-white transition-[background-color] duration-150 hover:bg-primary-600 disabled:opacity-60"
                    >
                        <svg
                            v-if="form.processing"
                            class="size-4 animate-spin"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </Modal>

        <Modal :show="!!cancelling" max-width="sm" @close="cancelling = null">
            <div class="space-y-4 p-5">
                <h3 class="font-bold">Batalkan pengajuan {{ cancelling?.name }}?</h3>
                <p class="text-sm">Pengajuan akan dihapus dari daftar tahun ajaran.</p>
                <p v-if="cancelForm.errors.action" role="alert" class="text-sm text-red-700">{{ cancelForm.errors.action }}</p>
                <div class="flex justify-end gap-4 text-sm">
                    <button @click="cancelling = null">Kembali</button>
                    <button class="font-semibold text-red-700" :disabled="cancelForm.processing" @click="cancel">Batalkan pengajuan</button>
                </div>
            </div>
        </Modal>
    </AppLayout>
</template>
