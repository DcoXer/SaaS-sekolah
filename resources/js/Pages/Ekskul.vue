<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import PublicHeroPhoto from '@/Components/PublicHeroPhoto.vue';
import { useHeroRotation } from '@/utils/useHeroRotation';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import JsonLd from '@/Components/JsonLd.vue';

defineOptions({ layout: PublicLayout });

const props = defineProps({
    school:           { type: Object,  default: null },
    extracurriculars: { type: Array,   default: () => [] },
    canLogin:         { type: Boolean, default: true },
    isLoggedIn:       { type: Boolean, default: false },
    dashboardRoute:   { type: String,  default: null },
    ppdbActive:       { type: Boolean, default: false },
    heroPhotos:       { type: Array,   default: () => [] },
});

const { photo: heroPhoto } = useHeroRotation(computed(() => props.heroPhotos));
const search = ref('');
const searchField = ref(null);
const failedImages = ref(new Set());

function clearSearch() {
    search.value = '';
    searchField.value?.focus();
}

const filtered = computed(() => {
    if (!search.value.trim()) return props.extracurriculars;
    const q = search.value.trim().toLowerCase();
    return props.extracurriculars.filter(e =>
        e.name.toLowerCase().includes(q) || e.description?.toLowerCase().includes(q)
    );
});

const featured = computed(() => filtered.value[0] ?? null);

// The icon describes the activity when the school has not uploaded a photo.
const illustrations = [
    [/tahfi|qur.an|literasi/i, 'bg-amber-50', 'M3 4q5-1 9 2 4-3 9-2v13q-5-1-9 2-4-3-9-2z M12 6v13'],
    [/kaligraf|lukis/i, 'bg-sky-50', 'm4 20 5-1L20 8l-4-4L5 15z M13 7l4 4 M3 22h17'],
    [/futsal|sepak bola/i, 'bg-indigo-50', 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z M12 7l5 4-2 5H9l-2-5z M12 7V2 M17 11l5-1 M15 16l3 4 M9 16l-3 4 M7 11l-5-1'],
    [/musik|drum/i, 'bg-rose-50', 'M4 9q8 4 16 0v9q-8 5-16 0z M4 8l14-6 M19 8 6 2 M8 12v6 M16 12v6'],
    [/tari|silat|olahraga/i, 'bg-teal-50', 'M15 4a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z M4 8l6 3 4-3 6-2 M11 11l-2 5 6 1 3 5 M9 16l-5 5'],
    [/palang merah|pmr|kesehatan/i, 'bg-violet-50', 'M9 3h6v6h6v6h-6v6H9v-6H3V9h6z'],
];
const generic = [null, 'bg-emerald-50', 'M4 22V3m0 1c6-4 10 4 16 0v10c-6 4-10-4-16 0'];
function illustration(name) {
    return illustrations.find(([pattern]) => pattern.test(name)) ?? generic;
}

const baseUrl = usePage().props.ziggy?.url ?? '';
const jsonLd = computed(() => [
    {
        '@context':  'https://schema.org',
        '@type':     'CollectionPage',
        '@id':       `${baseUrl}/ekskul#webpage`,
        'name':      `Ekstrakurikuler — ${props.school?.name ?? ''}`,
        'description': `Daftar kegiatan ekstrakurikuler ${props.school?.name ?? ''}.`,
        'url':       `${baseUrl}/ekskul`,
        'isPartOf':  { '@id': `${baseUrl}/#website` },
        'about':     { '@id': `${baseUrl}/#school` },
        'breadcrumb': {
            '@type': 'BreadcrumbList',
            'itemListElement': [
                { '@type': 'ListItem', 'position': 1, 'name': 'Beranda',          'item': baseUrl },
                { '@type': 'ListItem', 'position': 2, 'name': 'Ekstrakurikuler',  'item': `${baseUrl}/ekskul` },
            ],
        },
    },
    {
        '@context':  'https://schema.org',
        '@type':     'ItemList',
        'name':      `Daftar Ekstrakurikuler ${props.school?.name ?? ''}`,
        'itemListElement': props.extracurriculars.map((e, i) => ({
            '@type':    'ListItem',
            'position': i + 1,
            'name':     e.name,
            ...(e.description ? { 'description': e.description } : {}),
        })),
    },
]);
</script>

<template>
    <Head :title="`Ekstrakurikuler — ${school?.name ?? 'Sekolah'}`">
        <meta head-key="description" name="description" :content="`Kegiatan ekstrakurikuler ${school?.name ?? 'sekolah kami'}. Berbagai program pengembangan bakat dan minat siswa.`">
        <meta head-key="og:title" property="og:title" :content="`Ekstrakurikuler — ${school?.name ?? ''}`">
        <meta head-key="og:description" property="og:description" :content="`Daftar kegiatan ekstrakurikuler dan pengembangan diri siswa ${school?.name ?? ''}.`">
        <meta head-key="og:type" property="og:type" content="website">
        <meta v-if="school?.logo" head-key="og:image" property="og:image" :content="school.logo">
        <meta v-if="school?.logo" head-key="twitter:image" name="twitter:image" :content="school.logo">
        <meta head-key="twitter:title" name="twitter:title" :content="`Ekstrakurikuler — ${school?.name ?? ''}`">
        <meta head-key="twitter:description" name="twitter:description" :content="`Kegiatan ekstrakurikuler ${school?.name ?? ''} untuk pengembangan bakat dan minat siswa.`">
    </Head>
    <JsonLd :data="jsonLd" />

    <div class="min-h-screen bg-white font-sans antialiased" style="font-family:'Plus Jakarta Sans',sans-serif">


        <main>
            <header class="relative isolate overflow-hidden bg-emerald-950 text-white">
                <template v-if="heroPhoto">
                    <PublicHeroPhoto slideshow :src="heroPhoto" class="absolute inset-y-0 right-0 -z-20 h-full w-full object-cover md:w-3/5 md:[mask-image:linear-gradient(to_right,transparent,black_30%)]" />
                    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-emerald-950 via-emerald-950/95 to-emerald-950/50"></div>
                </template>
                <div v-reveal class="mx-auto max-w-6xl px-5 py-6 sm:px-8">
                    <p class="inline-flex rounded-full border border-amber-400/50 px-3 py-1 text-xs font-bold text-amber-300">Kegiatan Siswa</p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight md:text-5xl">Ekstrakurikuler</h1>
                    <p class="mt-1 text-sm sm:text-base">{{ extracurriculars.length }} kegiatan tersedia untuk mengembangkan potensi siswa</p>
                    <label class="relative mt-4 block max-w-xl">
                        <span class="sr-only">Cari ekstrakurikuler</span>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="pointer-events-none absolute left-4 top-3 size-5 text-emerald-900"><circle cx="10" cy="10" r="6.5"/><path d="m15 15 6 6"/></svg>
                        <input ref="searchField" v-model="search" type="search" placeholder="Cari ekstrakurikuler..." class="h-11 w-full rounded-xl border border-slate-200 bg-white pl-12 pr-4 text-sm text-slate-900 placeholder:text-slate-600 focus:outline-2 focus:outline-offset-2 focus:outline-amber-300"/>
                    </label>
                </div>
            </header>

            <section aria-label="Daftar ekstrakurikuler" class="mx-auto max-w-7xl px-5 py-6 sm:px-8">
                <p role="status" class="sr-only">{{ filtered.length }} kegiatan ditemukan</p>
                <div v-if="!featured" class="rounded-xl border border-dashed border-slate-300 py-10 text-center">
                    <p class="font-semibold text-slate-700">{{ search.trim() ? 'Kegiatan tidak ditemukan.' : 'Belum ada ekstrakurikuler.' }}</p>
                    <button v-if="search.trim()" class="min-h-11 px-3 text-sm font-bold text-emerald-800 hover:underline" @click="clearSearch">Hapus pencarian</button>
                </div>
                <div v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <Link v-reveal="{ delay: (index % 4) * 60, amount: 16 }" v-for="(activity, index) in filtered" :key="activity.id" :href="route('ekskul.show', activity.id)"
                        :aria-label="'Lihat detail ' + activity.name"
                        class="group flex min-w-0 flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition-colors duration-200 hover:border-emerald-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
                        :class="index === 0 ? 'col-span-full mb-1 shadow-sm sm:grid sm:grid-cols-[35%_1fr] lg:mx-4' : ''">
                        <div class="relative flex items-center text-emerald-800" :class="[illustration(activity.name)[1], index === 0 ? 'h-32 justify-center sm:h-full sm:min-h-52 lg:min-h-56' : 'h-[4.5rem] px-5']">
                            <img v-if="activity.image && !failedImages.has(activity.image)" :src="activity.image" alt=""
                                :loading="index === 0 ? 'eager' : 'lazy'" class="absolute inset-0 size-full" :class="index === 0 ? 'bg-emerald-50/50 object-contain' : 'object-cover'" @error="failedImages.add(activity.image)"/>
                            <svg v-else aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" :class="index === 0 ? 'size-12' : 'size-9'"><path :d="illustration(activity.name)[2]"/></svg>
                        </div>
                        <div class="flex min-w-0 flex-1 flex-col items-start break-words" :class="index === 0 ? 'justify-center p-5 sm:px-8' : 'px-5 py-3'">
                            <span v-if="index === 0" class="mb-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold uppercase text-emerald-800">Unggulan</span>
                            <h2 class="w-full font-extrabold leading-tight text-slate-900" :class="index === 0 ? 'text-2xl md:text-3xl' : 'text-lg'">{{ activity.name }}</h2>
                            <p v-if="activity.description" class="mt-1 line-clamp-3 text-slate-700" :class="index === 0 ? 'text-base leading-relaxed' : 'text-sm leading-5'">{{ activity.description }}</p>
                            <span class="inline-flex items-center gap-2 pt-3 text-sm font-bold text-emerald-800 group-hover:underline" :class="index === 0 ? '' : 'mt-auto'">Lihat Detail <span aria-hidden="true" class="motion-safe:transition-transform motion-safe:group-hover:translate-x-1">&rarr;</span></span>
                        </div>
                    </Link>
                </div>
            </section>
        </main>


    </div>
</template>
