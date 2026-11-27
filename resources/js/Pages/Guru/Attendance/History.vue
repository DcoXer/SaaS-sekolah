<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
defineProps({ records: Object });
const dateLabel = date => new Date(date.slice(0,10) + 'T12:00:00').toLocaleDateString('id-ID', { dateStyle: 'long' });
</script>
<template>
    <AppLayout>
        <Head title="Riwayat absensi" />
        <Link :href="route('guru.attendance.index')" class="text-sm text-primary-700 underline">Kembali ke kalender</Link>
        <h1 class="my-4 text-lg font-bold">Riwayat absensi</h1>
        <p v-if="!records.total" class="rounded-xl border bg-white p-5">Belum ada absensi yang tercatat.</p>
        <ul v-else class="divide-y rounded-xl border bg-white px-4">
            <li v-for="record in records.data" :key="record.id" class="py-3">
                <div class="flex justify-between gap-2"><strong>{{ dateLabel(record.date) }}</strong><span class="capitalize">{{ record.status }}</span></div>
                <p v-if="record.notes" class="break-words text-sm text-slate-600">{{ record.notes }}</p>
            </li>
        </ul>
        <nav v-if="records.last_page > 1" class="mt-4 flex justify-between text-sm">
            <Link v-if="records.prev_page_url" :href="records.prev_page_url">Lebih baru</Link>
            <Link v-if="records.next_page_url" :href="records.next_page_url">Lebih lama</Link>
        </nav>
    </AppLayout>
</template>
