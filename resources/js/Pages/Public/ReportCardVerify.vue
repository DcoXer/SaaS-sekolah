<script setup>
import { Head } from '@inertiajs/vue3';
defineProps({ reportCard: Object });
</script>
<template>
    <main class="mx-auto max-w-lg space-y-4 p-6">
        <Head title="Verifikasi Rapor" />
        <h1 class="text-2xl font-semibold">Verifikasi rapor</h1>
        <template v-if="reportCard">
            <p>Rapor {{ reportCard.student_name }} telah disetujui pada {{ reportCard.approved_at }}.</p>
            <p>Kelas {{ reportCard.classroom_name }} / Semester {{ reportCard.semester }} / {{ reportCard.academic_year }}</p>
        </template>
        <p v-else>Kode rapor tidak ditemukan. Periksa kode atau pindai ulang QR pada rapor.</p>
        <a href="/" class="inline-block underline">Beranda sekolah</a>
    </main>
</template>
