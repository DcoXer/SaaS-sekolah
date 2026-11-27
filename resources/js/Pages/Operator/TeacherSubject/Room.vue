<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import FilterSelect from '@/Components/FilterSelect.vue';
import TextInput from '@/Components/TextInput.vue';
import AssignmentSummary from './AssignmentSummary.vue';
import './assignment.css';

const props = defineProps({room:Object, year:String, leaders:Array, teachers:Array, subjects:Array});
const lower = computed(() => props.room.grade <= 3);
const initial = () => ({
    leader: props.room.homeroom_teacher_id,
    bySubject: Object.fromEntries(props.subjects.map(row => [row.id,row.teacher])),
});
const form = useForm(initial());
const query = ref('');
const status = ref('all');
const changes = computed(() => props.subjects.filter(row => !lower.value && row.teacher !== form.bySubject[row.id]));
const dirty = computed(() => form.leader !== props.room.homeroom_teacher_id || changes.value.length > 0);
const teacherId = row => lower.value ? form.leader : form.bySubject[row.id];
const done = computed(() => props.subjects.filter(row => teacherId(row)).length);
const percentage = computed(() => props.subjects.length ? Math.round(done.value * 100 / props.subjects.length) : 0);
const filters = computed(() => [
    {id:'all', name:'Semua', count:props.subjects.length}, {id:'filled', name:'Sudah Ditugaskan', count:done.value},
    {id:'empty', name:'Belum Ditugaskan', count:props.subjects.length-done.value},
]);
const visible = computed(() => props.subjects.map((row,i)=>({...row,number:i+1})).filter(row =>
    row.name.toLowerCase().includes(query.value.trim().toLowerCase()) &&
    (status.value === 'all' || Boolean(teacherId(row)) === (status.value === 'filled'))));
const subjectOptions = computed(() => [{ value:null, label:'Pilih Guru' },...props.teachers]);
const selectedLeader = computed(() => props.leaders.find(t => t.value === form.leader)?.label);
function reset() {
    form.defaults(initial());
    form.reset();
    form.clearErrors();
}
let submitting = false;
function save() {
    if (!dirty.value || form.processing) return;
    submitting = true;
    form.transform(() => ({
        ...(form.leader !== props.room.homeroom_teacher_id ? {leader:form.leader, original_leader:props.room.homeroom_teacher_id} : {}),
        changes:changes.value.map(row => ({id:row.id, original:row.teacher, teacher:form.bySubject[row.id]})),
    })).patch(route('operator.teacher-subjects.room.update',props.room.id), {
        preserveScroll:true, onSuccess:reset, onFinish:() => { submitting = false; },
    });
}
function beforeUnload(event) {
    if (dirty.value) { event.preventDefault(); event.returnValue = ''; }
}
const confirmLeave = () => window.confirm('Tinggalkan halaman dan abaikan perubahan penugasan?');
function guardHistory(event) {
    if (event.navigationType === 'traverse' && event.destination.sameDocument && event.cancelable && dirty.value && !confirmLeave()) {
        event.preventDefault();
    }
}
const stopGuard = router.on('before', event => {
    if (!dirty.value || (submitting && event.detail.visit.method === 'patch')) return;
    return confirmLeave();
});
onMounted(() => {
    window.addEventListener('beforeunload', beforeUnload);
    window.navigation?.addEventListener('navigate', guardHistory);
});
onUnmounted(() => {
    stopGuard();
    window.removeEventListener('beforeunload', beforeUnload);
    window.navigation?.removeEventListener('navigate', guardHistory);
});
</script>
<template>
    <AppLayout>
        <Head :title="'Penugasan Guru '+room.name"/>
        <template #title><span class="text-xs font-medium text-slate-600 sm:text-sm">Akademik / <Link :href="route('operator.teacher-subjects.index')" class="hover:underline">Penugasan Guru</Link> / <strong>{{ room.name }}</strong></span></template>
        <main class="space-y-4">
            <header class="flex flex-wrap items-center gap-4"><Link class="rounded-lg border bg-white px-3 py-2 text-sm font-semibold" :href="route('operator.teacher-subjects.index')">← Kembali</Link>
                <div><h1 class="text-2xl font-bold">Pengaturan Penugasan Guru</h1><p class="text-sm text-slate-600">Kelola penugasan guru untuk rombel {{ room.name }}.</p></div></header>
            <section class="flex flex-wrap items-center gap-4 rounded-xl border border-teal-100 bg-teal-50 p-4">
                <strong class="rounded-lg bg-teal-700 px-4 py-2 text-xl text-white">{{ room.name }}</strong>
                <div><h2 class="font-bold">Rombel {{ room.name }}</h2><p class="text-sm text-slate-600">Tingkat {{ room.grade }} · Tahun Ajaran {{ year }}</p></div>
                <span class="rounded-full bg-teal-100 px-3 py-1 text-xs font-bold text-teal-900">Sistem {{ lower ? 'Guru Kelas' : 'Guru Bidang' }}</span>
            </section>
            <AssignmentSummary :total="subjects.length" :done="done" :percent="percentage" :labels="['Total Mata Pelajaran','Sudah Ditugaskan','Belum Ditugaskan','Kelengkapan Penugasan']"/>
            <form class="space-y-4" @submit.prevent="save">
                <fieldset :disabled="form.processing" class="min-w-0 space-y-4">
                    <section class="grid items-center gap-3 rounded-xl border border-teal-100 bg-teal-50/50 p-4 md:grid-cols-2">
                        <div><h2 class="font-bold">{{ lower ? 'Guru Kelas' : 'Wali Kelas' }}</h2><p class="text-sm text-slate-600">{{ lower ? 'Mengajar seluruh mata pelajaran kurikulum rombel ini.' : 'Penanggung jawab administrasi rombel ini.' }}</p></div>
                        <FilterSelect v-model="form.leader" block searchable :options="leaders" :placeholder="lower ? 'Pilih guru kelas' : 'Pilih wali kelas'"/>
                    </section>
                    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div><h2 class="font-bold">Penugasan Mata Pelajaran</h2><p class="text-sm text-slate-600">Daftar mapel mengikuti kurikulum tingkat {{ room.grade }}.</p></div>
                            <TextInput v-model="query" type="search" aria-label="Cari mata pelajaran" placeholder="Cari mata pelajaran…"/>
                        </div>
                        <div class="my-3 flex flex-wrap gap-2"><button v-for="item in filters" :key="item.id" type="button" :aria-pressed="status===item.id" class="rounded-lg border px-3 py-2 text-xs font-semibold" :class="status===item.id ? 'border-primary-700 bg-primary-700 text-white' : 'bg-white text-slate-700'" @click="status=item.id">{{ item.name }} ({{ item.count }})</button></div>
                        <table v-if="visible.length" class="assignment-table"><thead><tr><th>No.</th><th>Mata Pelajaran</th><th>Guru Pengajar</th><th>Status Penugasan</th></tr></thead>
                            <tbody><tr v-for="row in visible" :key="row.id">
                                <td class="hidden lg:table-cell">{{ row.number }}</td><td class="wide font-semibold">{{ row.name }}</td>
                                <td class="lg:w-1/3"><span v-if="lower">{{ selectedLeader || 'Belum dipilih' }}</span><FilterSelect v-else v-model="form.bySubject[row.id]" searchable block :options="subjectOptions" placeholder="Pilih Guru"/></td>
                                <td :class="teacherId(row) ? 'text-emerald-700' : 'text-amber-800'">{{ teacherId(row) ? 'Ditugaskan' : 'Belum Ditugaskan' }}</td>
                            </tr></tbody>
                        </table>
                        <p v-else class="py-6 text-sm text-slate-600">{{ subjects.length ? 'Tidak ada mapel yang cocok.' : 'Kurikulum tingkat ini belum dikonfigurasi.' }}</p>
                    </section>
                </fieldset>
                <p v-for="error in form.errors" :key="error" role="alert" class="text-sm text-red-700">{{ error }}</p>
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-teal-100 bg-teal-50/70 p-4">
                    <div aria-live="polite"><p class="text-sm font-bold">{{ done }} dari {{ subjects.length }} mapel telah ditugaskan</p><small>{{ dirty ? 'Ada perubahan yang belum disimpan.' : 'Menampilkan penugasan tersimpan.' }}</small></div>
                    <div class="flex flex-wrap gap-2"><button type="button" :disabled="!dirty || form.processing" class="rounded-lg border bg-white px-4 py-2 text-sm font-bold disabled:opacity-50" @click="reset">Reset</button>
                    <button class="bulk-submit" :disabled="!dirty || form.processing">{{ form.processing ? 'Menyimpan…' : 'Simpan Penugasan' }}</button></div>
                </div>
            </form>
        </main>
    </AppLayout>
</template>
