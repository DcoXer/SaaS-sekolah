<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
defineProps({ assignments: Array, classrooms: Array, academicYears: Array });
</script>
<template>
    <AppLayout>
        <Head title="Penugasan Guru" />
        <h1 class="text-xl font-semibold">Penugasan guru per kelas</h1>
        <section v-for="room in classrooms.filter(r => academicYears.some(y => y.status === 'active' && y.id === r.academic_year_id))" :key="room.id" class="mt-4 rounded-xl border bg-white p-4">
            <h2 class="font-semibold">{{ room.name }}</h2>
            <ul class="my-2">
                <li v-for="a in assignments.filter(a => a.classroom_id === room.id)" :key="a.id">{{ a.subject?.name }} / {{ a.teacher?.user?.name ?? 'Belum ditugaskan' }}</li>
            </ul>
            <Link class="underline" :href="route('operator.classrooms.show', room.id)">Atur penugasan kelas {{ room.name }}</Link>
        </section>
        <Link :href="route('operator.classrooms.index')" class="mt-4 inline-block underline">Semua kelas</Link>
    </AppLayout>
</template>
