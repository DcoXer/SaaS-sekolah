<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/Modal.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';

const props = defineProps({
    calendar:     { type: Array,  required: true },
    currentMonth: { type: Number, required: true },
    currentYear:  { type: Number, required: true },
    schoolLat:    { type: Number, default: null },
    schoolLng:    { type: Number, default: null },
    schoolRadius: { type: Number, default: 100 },
});

// ── Navigasi Bulan ─────────────────────────────────────────────────────────────
const monthNames = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const dayNames   = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

const prevMonth = () => {
    let m = props.currentMonth - 1, y = props.currentYear;
    if (m < 1) { m = 12; y--; }
    router.get(route('guru.attendance.index'), { month: m, year: y });
};
const nextMonth = () => {
    let m = props.currentMonth + 1, y = props.currentYear;
    if (m > 12) { m = 1; y++; }
    router.get(route('guru.attendance.index'), { month: m, year: y });
};

const now            = new Date();
const isCurrentMonth = computed(() =>
    props.currentMonth === now.getMonth() + 1 && props.currentYear === now.getFullYear()
);
const todayStr = new Intl.DateTimeFormat('sv-SE', { timeZone: 'Asia/Jakarta' }).format(now);

const firstDayOffset = computed(() => {
    const d = new Date(props.currentYear, props.currentMonth - 1, 1);
    return d.getDay(); // 0 = Sunday
});
const statusConfig = {
    hadir: { label: 'Hadir', badge: 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200', dot: 'bg-emerald-500', cell: 'bg-emerald-500', light: 'bg-emerald-50 ring-emerald-300' },
    izin:  { label: 'Izin',  badge: 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',             dot: 'bg-sky-500',     cell: 'bg-sky-500',     light: 'bg-sky-50 ring-sky-300'       },
    sakit: { label: 'Sakit', badge: 'bg-amber-50 text-amber-700 ring-1 ring-amber-200',       dot: 'bg-amber-500',   cell: 'bg-amber-500',   light: 'bg-amber-50 ring-amber-300'   },
    alpha: { label: 'Alpha', badge: 'bg-red-50 text-red-700 ring-1 ring-red-200',             dot: 'bg-red-500',     cell: 'bg-red-500',     light: 'bg-red-50 ring-red-300'       },
};

const schoolConfigured = computed(() => props.schoolLat !== null && props.schoolLng !== null);

// ── Location Permission Warning ────────────────────────────────────────────────
// 'unknown' | 'prompt' | 'denied' | 'granted'
const geoStatus   = ref('idle');
const geoDistance = ref(null);
const geoLat      = ref(null);
const geoLng      = ref(null);
const geoError    = ref('');

const isInRange = computed(() => {
    if (!schoolConfigured.value) return true;
    if (geoStatus.value !== 'success') return false;
    return geoDistance.value <= props.schoolRadius;
});

function haversine(lat1, lon1, lat2, lon2) {
    const R  = 6371000, toR = Math.PI / 180;
    const φ1 = lat1 * toR, φ2 = lat2 * toR;
    const Δφ = (lat2 - lat1) * toR, Δλ = (lon2 - lon1) * toR;
    const a  = Math.sin(Δφ / 2) ** 2 + Math.cos(φ1) * Math.cos(φ2) * Math.sin(Δλ / 2) ** 2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function checkGeo() {
    if (!schoolConfigured.value) return;
    if (!navigator.geolocation) { geoStatus.value = 'unsupported'; return; }
    geoStatus.value = 'checking'; geoDistance.value = null; geoLat.value = null; geoLng.value = null;
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            geoLat.value      = pos.coords.latitude;
            geoLng.value      = pos.coords.longitude;
            geoDistance.value = Math.round(haversine(pos.coords.latitude, pos.coords.longitude, props.schoolLat, props.schoolLng));
            geoStatus.value   = 'success';
        },
        (err) => {
            geoError.value  = err.code === 1 ? 'Akses lokasi ditolak. Izinkan di browser.'
                            : err.code === 2 ? 'Lokasi tidak dapat ditentukan.'
                            : 'Timeout saat mengambil lokasi.';
            geoStatus.value = 'error';
        },
        { timeout: 10000, maximumAge: 0, enableHighAccuracy: true }
    );
}

function fmtDist(m) {
    if (m === null || m === undefined) return '';
    return m >= 1000 ? `${(m / 1000).toFixed(1)} km` : `${m} m`;
}

// ── Add Modal ──────────────────────────────────────────────────────────────────
const showAdd = ref(false);
const isToday = ref(false);
const addForm = useForm({ date: '', status: 'hadir', notes: '', latitude: null, longitude: null });

const openAdd = (date) => {
    addForm.date = date; addForm.status = 'hadir'; addForm.notes = '';
    addForm.latitude = null; addForm.longitude = null; addForm.clearErrors();
    isToday.value = (date === todayStr);
    geoStatus.value = 'idle'; geoDistance.value = null; geoLat.value = null; geoLng.value = null;
    showAdd.value = true;
    if (isToday.value && schoolConfigured.value) checkGeo();
};

watch(geoLat, (val) => { addForm.latitude  = val; });
watch(geoLng, (val) => { addForm.longitude = val; });

const canSubmitAdd = computed(() => {
    if (!isToday.value) return true;
    if (addForm.status !== 'hadir') return true;
    if (!schoolConfigured.value) return true;
    return isInRange.value;
});
const hadirDisabled = computed(() =>
    isToday.value && schoolConfigured.value &&
    geoStatus.value !== 'idle' && geoStatus.value !== 'checking' && !isInRange.value
);
const submitAdd = () => {
    addForm.post(route('guru.attendance.store'), { onSuccess: () => { showAdd.value = false; } });
};

// ── Edit Modal ─────────────────────────────────────────────────────────────────
const showEdit   = ref(false);
const editTarget = ref(null);
const editForm   = useForm({ status: '', notes: '' });

const openEdit = (entry) => {
    editTarget.value = entry.attendance;
    editForm.status  = entry.attendance.status;
    editForm.notes   = entry.attendance.notes ?? '';
    editForm.clearErrors();
    showEdit.value   = true;
};
const submitEdit = () => {
    editForm.patch(route('guru.attendance.update', editTarget.value.id), {
        onSuccess: () => { showEdit.value = false; },
    });
};

// ── Delete ─────────────────────────────────────────────────────────────────────
const deleteTarget = ref(null);
const deleteForm   = useForm({});
const submitDelete = () => {
    if (!deleteTarget.value?.attendance?.id) return;
    deleteForm.delete(route('guru.attendance.destroy', deleteTarget.value.attendance.id), {
        onSuccess: () => { deleteTarget.value = null; showEdit.value = false; },
    });
};

// ── Cell click ─────────────────────────────────────────────────────────────────
function handleCellClick(entry) {
    if (!entry || entry.is_weekend) return;
    if (entry.date > todayStr) return; // future
    if (entry.attendance) openEdit(entry);
    else openAdd(entry.date);
}
</script>

<template>
    <Head title="Absensi Saya" />

    <AppLayout>
        <template #title>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Guru</span><span>/</span>
                <span class="font-semibold text-slate-700">Absensi</span>
            </div>
        </template>

        <div class="space-y-5 pb-8">

            <div class="flex flex-wrap items-center justify-between gap-2">
                <h1 class="text-lg font-semibold">Kalender absensi</h1>
                <Link :href="route('guru.attendance.history')" class="text-sm font-semibold text-primary-700 underline">Riwayat absensi</Link>
            </div>
            <div class="flex items-center justify-between gap-2 text-sm">
                <button @click="prevMonth" class="p-2">Bulan sebelumnya</button>
                <strong>{{ monthNames[currentMonth] }} {{ currentYear }}</strong>
                <button @click="nextMonth" :disabled="isCurrentMonth" class="p-2 disabled:opacity-40">Bulan berikutnya</button>
            </div>
            <!-- ── Calendar grid ──────────────────────────────────────────── -->
            <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                <!-- Day headers -->
                <div class="grid grid-cols-7 border-b border-slate-100">
                    <div v-for="d in dayNames" :key="d"
                        class="py-2.5 text-center text-[11px] font-bold uppercase tracking-wide"
                        :class="d === 'Min' || d === 'Sab' ? 'text-red-400' : 'text-slate-400'">
                        {{ d }}
                    </div>
                </div>

                <!-- Cells -->
                <div class="grid grid-cols-7 gap-px bg-slate-100">
                    <!-- Leading blanks -->
                    <div v-for="n in firstDayOffset" :key="'blank-' + n" class="bg-white" />

                    <!-- Day cells -->
                    <button type="button" :disabled="entry.is_weekend || entry.date > todayStr" :aria-label="entry.date"
                        v-for="entry in calendar" :key="entry.date"
                        class="relative flex min-h-[3.75rem] flex-col items-center pt-2.5 bg-white transition-colors"
                        :class="[
                            entry.is_weekend ? 'bg-slate-50/60' : '',
                            entry.date === todayStr ? 'bg-primary-50/40' : '',
                            !entry.is_weekend && entry.date <= todayStr ? 'cursor-pointer hover:bg-slate-50' : '',
                        ]"
                        @click="handleCellClick(entry)"
                    >
                        <!-- Day number -->
                        <span class="flex size-7 items-center justify-center rounded-full text-xs font-bold transition-colors"
                            :class="entry.date === todayStr
                                ? 'bg-primary-500 text-white shadow-sm'
                                : entry.is_weekend
                                    ? 'text-red-300'
                                    : entry.date > todayStr
                                        ? 'text-slate-300'
                                        : 'text-slate-700'">
                            {{ entry.day }}
                        </span>

                        <!-- Status dot / badge -->
                        <div class="mt-1.5 flex flex-col items-center gap-1">
                            <template v-if="entry.attendance">
                                <span class="size-2 rounded-full"
                                    :class="statusConfig[entry.attendance.status]?.dot ?? 'bg-slate-300'" />
                                <span class="hidden text-[9px] font-bold sm:block"
                                    :class="{
                                        'text-primary-600': entry.attendance.status === 'hadir',
                                        'text-sky-600':     entry.attendance.status === 'izin',
                                        'text-amber-600':   entry.attendance.status === 'sakit',
                                        'text-red-500':     entry.attendance.status === 'alpha',
                                    }">
                                    {{ statusConfig[entry.attendance.status]?.label }}
                                </span>
                            </template>
                            <span v-else-if="!entry.is_weekend && entry.date < todayStr"
                                class="size-2 rounded-full bg-slate-200" />
                        </div>
                    </button>
                </div>

                <!-- Legend -->
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 border-t border-slate-50 px-5 py-3">
                    <div v-for="(cfg, key) in statusConfig" :key="key" class="flex items-center gap-1.5">
                        <span class="size-2 rounded-full" :class="cfg.dot" />
                        <span class="text-xs text-slate-500">{{ cfg.label }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="size-2 rounded-full bg-slate-200" />
                        <span class="text-xs text-slate-400">Belum diisi</span>
                    </div>
                    <p class="ml-auto text-[11px] text-slate-400">Klik tanggal untuk input/edit</p>
                </div>
            </div>

        </div>

        <!-- ═══════════════════════ Modal Input Absensi ═══════════════════════════ -->
        <Modal :show="showAdd" @close="showAdd = false" max-width="sm">
            <div class="overflow-hidden rounded-2xl">
                <!-- Modal header -->
                <div class="bg-gradient-to-r from-primary-500 to-teal-500 px-6 py-5">
                    <p class="text-xs font-bold uppercase tracking-widest text-primary-100">Input Absensi</p>
                    <h3 class="mt-0.5 text-lg font-extrabold text-white">
                        {{ addForm.date ? new Date(addForm.date + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) : '' }}
                    </h3>
                </div>

                <div class="p-6 space-y-5">
                    <!-- Geolocation -->
                    <div v-if="isToday && schoolConfigured"
                        class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                        <p class="mb-2.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Verifikasi Lokasi</p>

                        <div v-if="geoStatus === 'checking'" class="flex items-center gap-2.5">
                            <svg class="size-4 animate-spin text-slate-400" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            <span class="text-sm text-slate-500">Mengambil lokasi GPS...</span>
                        </div>

                        <div v-else-if="geoStatus === 'success' && isInRange" class="flex items-center gap-2.5">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-primary-100">
                                <svg class="size-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-primary-700">Dalam jangkauan sekolah</p>
                                <p class="text-xs text-slate-500">{{ fmtDist(geoDistance) }} dari sekolah · batas {{ fmtDist(schoolRadius) }}</p>
                            </div>
                        </div>

                        <div v-else-if="geoStatus === 'success' && !isInRange" class="flex items-center gap-2.5">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-red-100">
                                <svg class="size-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-red-600">Di luar jangkauan sekolah</p>
                                <p class="text-xs text-slate-500">{{ fmtDist(geoDistance) }} dari sekolah · batas {{ fmtDist(schoolRadius) }}</p>
                            </div>
                            <button @click="checkGeo"
                                class="shrink-0 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                Coba lagi
                            </button>
                        </div>

                        <div v-else-if="geoStatus === 'error'" class="flex items-start gap-2.5">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-amber-100">
                                <svg class="size-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-amber-700">Gagal mengambil lokasi</p>
                                <p class="text-xs text-slate-500">{{ geoError }}</p>
                            </div>
                            <button @click="checkGeo"
                                class="mt-0.5 shrink-0 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                Coba lagi
                            </button>
                        </div>

                        <div v-else-if="geoStatus === 'unsupported'" class="flex items-center gap-2.5">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-amber-100">
                                <svg class="size-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                                </svg>
                            </div>
                            <p class="text-sm text-amber-700">Browser tidak mendukung geolokasi.</p>
                        </div>

                        <div v-else class="flex items-center justify-between">
                            <p class="text-sm text-slate-500">Lokasi belum diverifikasi.</p>
                            <button @click="checkGeo"
                                class="rounded-xl bg-primary-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-primary-600">
                                Ambil Lokasi
                            </button>
                        </div>
                    </div>

                    <!-- Info hari lalu -->
                    <div v-else-if="!isToday"
                        class="flex items-center gap-2 rounded-xl bg-sky-50 px-4 py-3 text-xs text-sky-600 ring-1 ring-sky-200">
                        <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                        </svg>
                        <span class="font-medium">Absensi hari lalu — verifikasi lokasi tidak diperlukan.</span>
                    </div>

                    <!-- Status radio -->
                    <div>
                        <label class="mb-2.5 block text-sm font-bold text-slate-700">Status Kehadiran</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label v-for="(cfg, val) in statusConfig" :key="val"
                                class="flex items-center gap-3 rounded-xl border-2 p-3 transition-all"
                                :class="[
                                    hadirDisabled && val === 'hadir'
                                        ? 'cursor-not-allowed opacity-40 border-slate-100'
                                        : 'cursor-pointer',
                                    addForm.status === val
                                        ? 'border-primary-400 bg-primary-50/70 shadow-sm'
                                        : 'border-slate-150 hover:border-slate-200 hover:bg-slate-50',
                                ]">
                                <input type="radio" v-model="addForm.status" :value="val" class="sr-only"
                                    :disabled="hadirDisabled && val === 'hadir'"/>
                                <span class="size-3 rounded-full shadow-sm" :class="cfg.dot"></span>
                                <span class="text-sm font-semibold text-slate-700">{{ cfg.label }}</span>
                                <span v-if="val === 'hadir' && hadirDisabled"
                                    class="ml-auto text-[10px] font-bold text-red-400">Diluar area</span>
                            </label>
                        </div>
                        <p v-if="hadirDisabled && addForm.status === 'hadir'"
                            class="mt-1.5 text-xs text-red-500">
                            Status Hadir hanya bisa dipilih jika berada di area sekolah.
                        </p>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">
                            Keterangan
                            <span class="font-normal text-slate-400">(opsional)</span>
                        </label>
                        <input v-model="addForm.notes" type="text"
                            placeholder="Contoh: izin keperluan keluarga"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm outline-none transition focus:border-primary-400 focus:bg-white focus:ring-2 focus:ring-primary-400/20"/>
                        <p v-if="addForm.errors.notes" class="mt-1 text-xs text-red-500">{{ addForm.errors.notes }}</p>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2 pt-1">
                        <button type="button" @click="showAdd = false"
                            class="flex-1 rounded-xl border border-slate-200 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Batal
                        </button>
                        <button @click="submitAdd" :disabled="addForm.processing || !canSubmitAdd"
                            class="flex-1 rounded-xl bg-primary-500 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-primary-600 disabled:opacity-50">
                            {{ addForm.processing ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </div>
            </div>
        </Modal>

        <!-- ═══════════════════════ Modal Edit ═══════════════════════════════════ -->
        <Modal :show="showEdit" @close="showEdit = false" max-width="sm">
            <div class="overflow-hidden rounded-2xl">
                <div class="bg-gradient-to-r from-sky-500 to-blue-500 px-6 py-5">
                    <p class="text-xs font-bold uppercase tracking-widest text-sky-100">Edit Absensi</p>
                    <h3 class="mt-0.5 text-lg font-extrabold text-white">
                        {{ editTarget?.date ? new Date(editTarget.date + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' }) : '' }}
                    </h3>
                </div>
                <div class="p-6 space-y-5">
                    <div>
                        <label class="mb-2.5 block text-sm font-bold text-slate-700">Status Kehadiran</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label v-for="(cfg, val) in statusConfig" :key="val"
                                class="flex cursor-pointer items-center gap-3 rounded-xl border-2 p-3 transition-all"
                                :class="editForm.status === val
                                    ? 'border-sky-400 bg-sky-50/70 shadow-sm'
                                    : 'border-slate-150 hover:border-slate-200 hover:bg-slate-50'">
                                <input type="radio" v-model="editForm.status" :value="val" class="sr-only"/>
                                <span class="size-3 rounded-full shadow-sm" :class="cfg.dot"></span>
                                <span class="text-sm font-semibold text-slate-700">{{ cfg.label }}</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">
                            Keterangan <span class="font-normal text-slate-400">(opsional)</span>
                        </label>
                        <input v-model="editForm.notes" type="text"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm outline-none transition focus:border-sky-400 focus:bg-white focus:ring-2 focus:ring-sky-400/20"/>
                    </div>
                    <div class="flex gap-2 pt-1">
                        <button type="button" @click="showEdit = false"
                            class="flex-1 rounded-xl border border-slate-200 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Batal
                        </button>
                        <button @click="() => { deleteTarget = { attendance: editTarget }; showEdit = false; }"
                            class="rounded-xl border border-red-100 px-4 py-2.5 text-sm font-semibold text-red-500 transition hover:bg-red-50">
                            Hapus
                        </button>
                        <button @click="submitEdit" :disabled="editForm.processing"
                            class="flex-1 rounded-xl bg-sky-500 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-sky-600 disabled:opacity-50">
                            {{ editForm.processing ? 'Menyimpan...' : 'Perbarui' }}
                        </button>
                    </div>
                </div>
            </div>
        </Modal>

        <!-- ═══════════════════════ Modal Hapus ══════════════════════════════════ -->
        <Modal :show="!!deleteTarget" @close="deleteTarget = null" max-width="sm">
            <div class="p-6">
                <div class="mb-4 flex size-12 items-center justify-center rounded-2xl bg-red-100">
                    <svg class="size-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-900">Hapus Absensi?</h3>
                <p class="mt-1 mb-6 text-sm text-slate-500">
                    Data absensi tanggal
                    <strong class="text-slate-700">{{ deleteTarget?.attendance?.date ?? deleteTarget?.date }}</strong>
                    akan dihapus permanen.
                </p>
                <div class="flex gap-2">
                    <button @click="deleteTarget = null"
                        class="flex-1 rounded-xl border border-slate-200 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>
                    <button @click="submitDelete" :disabled="deleteForm.processing"
                        class="flex-1 rounded-xl bg-red-500 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-red-600 disabled:opacity-50">
                        {{ deleteForm.processing ? 'Menghapus...' : 'Ya, Hapus' }}
                    </button>
                </div>
            </div>
        </Modal>

    </AppLayout>
</template>
