<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import FilterSelect from '@/Components/FilterSelect.vue';

const props = defineProps({ assignments: { type: Array, required: true } });
const rooms = computed(() => Array.from(new Map(props.assignments.map(a => [a.classroom_id, a.classroom])).values()));
const roomId = ref(rooms.value[0]?.id);
const subjects = computed(() => props.assignments.filter(a => a.classroom_id === roomId.value));
const assignmentId = ref(subjects.value[0]?.id);
watch(roomId, () => { assignmentId.value = subjects.value[0]?.id; });
const semester = ref(1);
const selected = computed(() => subjects.value.find(a => a.id === assignmentId.value));
const components = computed(() => selected.value?.components.filter(c => Number(c.semester) === semester.value) ?? []);
const types = { numeric: 'Angka', predicate: 'Predikat', narrative: 'Narasi' };
</script>
<template>
    <AppLayout>
        <Head title="Input Nilai" />
        <h1 class="text-xl font-bold">Input nilai</h1>
        <p v-if="!assignments.length" class="mt-4 rounded-xl border bg-white p-5">Belum ada penugasan mengajar pada tahun aktif. Hubungi operator untuk memeriksa rombel dan mata pelajaran Anda.</p>
        <template v-else>
            <p class="mt-1 text-sm text-slate-600">Tahun ajaran {{ selected?.academic_year?.name }}. Pilih rombel, mata pelajaran, dan semester.</p>
            <div class="my-4 grid gap-3 rounded-xl border bg-white p-4 sm:grid-cols-3">
                <div><label for="score-room" class="text-sm font-semibold">Rombel</label><FilterSelect name="score-room" block v-model="roomId" :options="rooms.map(r => ({ value: r.id, label: r.name }))" /></div>
                <div><label for="score-subject" class="text-sm font-semibold">Mata pelajaran</label><FilterSelect name="score-subject" block v-model="assignmentId" :options="subjects.map(a => ({ value: a.id, label: a.subject.name }))" /></div>
                <div><label for="score-semester" class="text-sm font-semibold">Semester</label><FilterSelect name="score-semester" block v-model="semester" :options="[1,2].map(s => ({ value: s, label: 'Semester ' + s }))" /></div>
            </div>
            <h2 class="mb-2 font-semibold">Komponen penilaian</h2>
            <ul v-if="components.length" class="divide-y rounded-xl border bg-white">
                <li v-for="item in components" :key="item.id">
                    <Link class="flex flex-wrap items-center justify-between gap-2 p-4 hover:bg-slate-50" :href="route('guru.assessments.show', [roomId, item.id])">
                        <span>{{ item.name }} <small class="text-slate-500">{{ types[item.type] }} {{ item.ki?.toUpperCase() }}</small></span>
                        <span class="text-sm font-semibold text-primary-700">Isi nilai siswa</span>
                    </Link>
                </li>
            </ul>
            <p v-else class="rounded-xl border bg-white p-4 text-sm">Belum ada komponen nilai untuk pilihan ini. Periksa semester atau minta operator menambahkan komponen.</p>
        </template>
    </AppLayout>
</template>
