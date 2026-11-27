<script setup>
import { computed, watch, ref, onMounted, onUnmounted } from 'vue';
import BulkChecklist from '@/Components/BulkChecklist.vue';
import FilterSelect from '@/Components/FilterSelect.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AssignmentSummary from './AssignmentSummary.vue';
import './assignment.css';
import TextInput from '@/Components/TextInput.vue';
import AppLayout from '@/Layouts/AppLayout.vue';
const props = defineProps({ assignments: Array, classrooms: Array, academicYears: Array, teachers: Array });
const year = computed(() => props.academicYears.find(y => y.status === 'active'));
const form = useForm({ year: year.value?.id, teacher: '', subject: '', rooms: [] });
const upper = computed(() => props.assignments.filter(a => a.classroom?.grade >= 4));
const subjects = computed(() => [...new Map(upper.value.map(a => [a.subject_id, {value:a.subject_id, label:a.subject.name}])).values()]);
const rooms = computed(() => upper.value.filter(a => a.subject_id == form.subject).map(a => ({
    id:a.classroom_id, label:a.classroom.name, detail:a.teacher?.user?.name ?? 'Belum ditugaskan'
})));
watch(() => form.subject, () => {
    form.rooms = [];
    roomsOpen.value = false;
});
const query = ref('');
const grade = ref('');
const roomPicker = ref(null);
const roomTrigger = ref(null);
const roomsOpen = ref(false);
function dismissRoomsOutside(event) {
    if (roomsOpen.value && !roomPicker.value?.contains(event.target)) roomsOpen.value = false;
}
function escapeRooms() {
    roomsOpen.value = false;
    roomTrigger.value?.focus();
}
onMounted(() => {
    document.addEventListener('pointerdown', dismissRoomsOutside);
    document.addEventListener('focusin', dismissRoomsOutside);
});
onUnmounted(() => {
    document.removeEventListener('pointerdown', dismissRoomsOutside);
    document.removeEventListener('focusin', dismissRoomsOutside);
});
const levels = [{ value:'', label:'Semua Tingkat' }, ...Array.from({ length:6 }, (_,i) => ({value:i+1, label:'Tingkat '+(i+1)}))];
const summary = computed(() => props.classrooms.map(room => {
    const rows = props.assignments.filter(a => a.classroom_id === room.id);
    const done = rows.filter(a => a.teacher_id).length;
    return { ...room, total:rows.length, done, complete:rows.length > 0 && done === rows.length };
}));
const complete = computed(() => summary.value.filter(room => room.complete).length);
const visible = computed(() => summary.value.filter(room => (!grade.value || room.grade == grade.value) && room.name.toLowerCase().includes(query.value.trim().toLowerCase())));
function submit() {
    if (form.processing || !form.rooms.length || !form.teacher) return;
    const replacing = upper.value.some(a => a.subject_id == form.subject && form.rooms.includes(a.classroom_id) && a.teacher_id && a.teacher_id != form.teacher);
    if (replacing && !window.confirm('Ganti pengajar yang sudah ditugaskan pada rombel pilihan?')) return;
    form.post(route('operator.teacher-subjects.bulk'), { preserveScroll:true, onSuccess:() => { form.rooms = []; roomsOpen.value = false; } });
}
</script>
<template>
    <AppLayout>
        <Head title="Penugasan Guru"/>
        <template #title><span class="text-sm text-slate-600">Akademik / <strong>Penugasan Guru</strong></span></template>
        <main class="space-y-4">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <div><h1 class="text-2xl font-bold text-slate-900">Penugasan Guru</h1><p class="mt-1 text-sm text-slate-600">Kelola pengajar dan wali kelas untuk seluruh rombel.</p></div>
                <span class="rounded-lg border bg-white px-3 py-2 text-sm font-semibold">{{ year ? 'Tahun Ajaran '+year.name : 'Belum ada tahun ajaran aktif' }}</span>
            </header>
            <AssignmentSummary :total="summary.length" :done="complete" :percent="summary.length ? Math.round(100*complete/summary.length) : 0" :labels="['Total Rombel','Penugasan Lengkap','Belum Lengkap','Kelengkapan Keseluruhan']"/>
            <form v-if="upper.length" class="space-y-3 rounded-xl border border-teal-100 bg-teal-50/70 p-4" @submit.prevent="submit">
                <div><h2 class="font-bold">Penugasan Guru Bidang (Massal)</h2><p class="text-sm text-slate-600">Pilih satu mapel dan guru untuk beberapa rombel sekaligus.</p></div>
                <div class="grid items-end gap-3 md:grid-cols-2 xl:grid-cols-[1fr_1fr_1fr_auto]">
                    <div><p class="mb-1 text-xs font-semibold">Mata Pelajaran</p><FilterSelect v-model="form.subject" block placeholder="Pilih mata pelajaran" :options="subjects"/></div>
                    <div><p class="mb-1 text-xs font-semibold">Guru Bidang</p><FilterSelect v-model="form.teacher" block placeholder="Pilih guru bidang" :options="teachers.map(t=>({value:t.id,label:t.user.name}))"/></div>
                    <div><p class="mb-1 text-xs font-semibold">Rombel</p><div ref="roomPicker" class="relative" @keydown.esc.stop="escapeRooms">
                        <button ref="roomTrigger" type="button" aria-controls="bulk-room-options" :aria-expanded="roomsOpen" @click="roomsOpen = !roomsOpen"
                            class="flex w-full items-center justify-between gap-2 rounded-xl border bg-white px-3 py-2 text-left text-sm focus-visible:ring-2 focus-visible:ring-primary-400">
                            {{ form.rooms.length ? form.rooms.length+' rombel dipilih' : 'Pilih rombel' }}
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 shrink-0 text-slate-500" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div v-show="roomsOpen" id="bulk-room-options" class="absolute right-0 z-20 mt-1 w-full min-w-[min(17rem,100%)] rounded-xl border bg-white p-3 shadow-lg"><BulkChecklist v-if="form.subject" :key="form.subject" v-model="form.rooms" label="rombel" :options="rooms"/><p v-else class="text-sm">Pilih mata pelajaran terlebih dahulu.</p></div>
                    </div></div>
                    <button class="bulk-submit" :disabled="form.processing || !form.teacher || !form.rooms.length">{{ form.processing ? 'Menyimpan…' : 'Tugaskan' }}</button>
                </div>
                <p v-for="error in form.errors" :key="error" role="alert" class="text-sm text-red-700">{{ error }}</p>
            </form>
            <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="mb-4 grid items-center gap-3 md:grid-cols-[auto_1fr_12rem]">
                    <h2 class="font-bold">Daftar Rombel</h2><TextInput v-model="query" type="search" aria-label="Cari rombel" placeholder="Cari rombel…"/><FilterSelect v-model="grade" block :options="levels"/>
                </div>
                <table v-if="visible.length" class="assignment-table"><thead><tr><th v-for="name in ['Rombel','Wali / Guru Kelas','Jenis Pengajaran','Kelengkapan','Status','Aksi']" :key="name">{{ name }}</th></tr></thead>
                    <tbody><tr v-for="room in visible" :key="room.id">
                        <td><span class="inline-block rounded-lg bg-teal-50 px-3 py-1 font-bold text-teal-900">{{ room.name }}</span></td><td>{{ room.homeroom_teacher?.user?.name || 'Belum Ditentukan' }}<small class="block text-slate-500">{{ room.grade <= 3 ? 'Guru kelas' : 'Wali kelas' }}</small></td>
                        <td data-label="Pengajaran"><span class="inline-block rounded-full px-2 py-1 text-xs font-semibold" :class="room.grade <= 3 ? 'bg-emerald-50 text-emerald-800' : 'bg-sky-50 text-sky-800'">{{ room.grade <= 3 ? 'Guru Kelas' : 'Guru Bidang' }}</span></td>
                        <td>{{ room.done }}/{{ room.total }} Mapel<progress class="assignment-progress block" :value="room.done" :max="room.total || 1" aria-label="Mapel ditugaskan"/></td>
                        <td :class="room.complete ? 'text-emerald-700' : 'text-amber-800'">{{ !room.total ? 'Kurikulum Belum Dikonfigurasi' : room.complete ? 'Lengkap' : 'Belum Lengkap' }}</td>
                        <td><div class="flex flex-wrap gap-2 text-xs font-bold text-primary-700"><Link :href="route('operator.classrooms.show',room.id)" :aria-label="'Lihat Rombel '+room.name" title="Lihat Rombel" class="grid size-9 place-items-center rounded-lg border hover:bg-slate-50"><svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></Link><Link :href="route('operator.teacher-subjects.room',room.id)" class="grid size-9 place-items-center rounded-lg bg-primary-700 text-white hover:bg-primary-800" :aria-label="'Atur Penugasan '+room.name" title="Atur Penugasan"><svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m4 16 12-12a2 2 0 0 1 4 4L8 20l-5 1z M14 6l4 4"/></svg></Link></div></td>
                    </tr></tbody>
                </table>
                <p v-else class="py-6 text-center text-sm text-slate-600">{{ classrooms.length ? 'Tidak ada rombel yang cocok.' : 'Belum ada rombel pada tahun ajaran aktif.' }}</p>
            </section>
            <Link :href="route('operator.classrooms.index')" class="text-sm font-semibold text-primary-700 hover:underline">Semua kelas</Link>
        </main>
    </AppLayout>
</template>
