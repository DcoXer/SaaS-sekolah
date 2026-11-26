<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    invoice: { type: Object, required: true },
    registration: { type: Object, default: null },
    payments: { type: Array, required: true },
    listUrl: { type: String, required: true },
});

const paid = computed(() => props.payments.reduce((sum, payment) => sum + Number(payment.amount), 0));
const currency = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
const date = new Intl.DateTimeFormat('id-ID', { dateStyle: 'long', timeStyle: 'short', timeZone: 'Asia/Jakarta' });
const statuses = { unpaid: 'Belum dibayar', partial: 'Dibayar sebagian', paid: 'Lunas' };
</script>

<template>
    <Head title="Riwayat pembayaran PPDB" />
    <AppLayout>
        <template #title>Keuangan / Tagihan PPDB</template>

        <div class="mx-auto max-w-4xl space-y-5">
            <Link :href="listUrl" class="inline-flex items-center gap-2 text-sm font-semibold text-primary-700 hover:underline">
                <span aria-hidden="true">←</span> Kembali ke tagihan PPDB
            </Link>
            <header>
                <h1 class="text-xl font-bold text-slate-900">Riwayat pembayaran PPDB</h1>
                <p class="mt-1 text-sm text-slate-600">{{ registration?.full_name ?? 'Pendaftar PPDB' }} · {{ registration?.registration_number ?? 'Tagihan #' + invoice.id }}</p>
            </header>

            <section aria-label="Ringkasan tagihan" class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h2 class="font-semibold text-slate-800">Uang masuk</h2>
                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold" :class="invoice.status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800'">{{ statuses[invoice.status] }}</span>
                </div>
                <dl class="grid gap-3 sm:grid-cols-3">
                    <div><dt class="text-sm text-slate-500">Total tagihan</dt><dd class="font-semibold tabular-nums">{{ currency.format(invoice.amount) }}</dd></div>
                    <div><dt class="text-sm text-slate-500">Sudah dibayar</dt><dd class="font-semibold tabular-nums">{{ currency.format(paid) }}</dd></div>
                    <div><dt class="text-sm text-slate-500">Sisa tagihan</dt><dd class="font-bold tabular-nums">{{ currency.format(invoice.amount - paid) }}</dd></div>
                </dl>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white px-4 sm:px-5">
                <h2 class="py-4 font-semibold text-slate-800">Pembayaran tercatat ({{ payments.length }})</h2>
                <ol v-if="payments.length" class="divide-y divide-slate-100 border-t border-slate-100">
                    <li v-for="payment in payments" :key="payment.id" class="py-4">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <span class="text-sm text-slate-600">{{ payment.paid_at ? date.format(new Date(payment.paid_at)) + ' WIB' : 'Tanggal belum tersedia' }}</span>
                            <strong class="tabular-nums text-slate-900">{{ currency.format(payment.amount) }}</strong>
                        </div>
                        <p v-if="payment.note" class="mt-1 whitespace-pre-line break-words text-sm text-slate-600">{{ payment.note }}</p>
                    </li>
                </ol>
                <p v-else class="pb-4 text-sm text-slate-500">Belum ada pembayaran untuk tagihan ini.</p>
            </section>
        </div>
    </AppLayout>
</template>
