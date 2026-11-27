<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import PublicHeroPhoto from '@/Components/PublicHeroPhoto.vue';
import { useHeroRotation } from '@/utils/useHeroRotation';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import JsonLd from '@/Components/JsonLd.vue';

defineOptions({ layout: PublicLayout });

const props = defineProps({
    extracurricular: { type: Object,  required: true },
    school:          { type: Object,  default: null },
    canLogin:        { type: Boolean, default: true },
    isLoggedIn:      { type: Boolean, default: false },
    dashboardRoute:  { type: String,  default: null },
    ppdbActive:      { type: Boolean, default: false },
});

const slides = computed(() => props.extracurricular.photos?.length
    ? props.extracurricular.photos.map(photo => photo.url)
    : [props.extracurricular.image].filter(Boolean));
const { index: currentSlide, photo, select } = useHeroRotation(slides, 4500);
const intro = computed(() => props.extracurricular.description?.match(/^[^.!?\n]+[.!?]?/)?.[0]);
// Group achievements by year (desc)
const achievementsByYear = computed(() => {
    const map = new Map();
    for (const a of props.extracurricular.achievements) {
        if (!map.has(a.year)) map.set(a.year, []);
        map.get(a.year).push(a);
    }
    return [...map.entries()].sort((a, b) => b[0] - a[0]);
});

const baseUrl = usePage().props.ziggy?.url ?? '';
const jsonLd = computed(() => ({
    '@context':   'https://schema.org',
    '@type':      'SportsOrganization',
    'name':       props.extracurricular.name,
    'description': props.extracurricular.description ?? undefined,
    'url':        `${baseUrl}/ekskul/${props.extracurricular.id}`,
    'image':      props.extracurricular.photos?.[0]?.url ?? props.extracurricular.image ?? undefined,
    'parentOrganization': props.school ? { '@type': 'School', 'name': props.school.name } : undefined,
    'breadcrumb': {
        '@type': 'BreadcrumbList',
        'itemListElement': [
            { '@type': 'ListItem', 'position': 1, 'name': 'Beranda',         'item': baseUrl },
            { '@type': 'ListItem', 'position': 2, 'name': 'Ekstrakulikuler', 'item': `${baseUrl}/ekskul` },
            { '@type': 'ListItem', 'position': 3, 'name': props.extracurricular.name },
        ],
    },
}));
</script>

<template>
    <Head :title="`${extracurricular.name} — ${school?.name ?? 'Sekolah'}`">
        <meta head-key="description" name="description" :content="extracurricular.description ?? `Ekstrakurikuler ${extracurricular.name} di ${school?.name ?? 'sekolah kami'}.`">
        <meta head-key="og:title" property="og:title" :content="`${extracurricular.name} — ${school?.name ?? ''}`">
        <meta head-key="og:description" property="og:description" :content="extracurricular.description ?? `Ekstrakurikuler ${extracurricular.name}.`">
        <meta head-key="og:type" property="og:type" content="website">
        <meta v-if="extracurricular.image" head-key="og:image" property="og:image" :content="extracurricular.image">
        <meta v-if="extracurricular.image" head-key="twitter:image" name="twitter:image" :content="extracurricular.image">
        <meta head-key="twitter:title" name="twitter:title" :content="`${extracurricular.name} — ${school?.name ?? ''}`">
    </Head>
    <JsonLd :data="jsonLd"/>

    <div class="min-h-screen bg-white font-sans antialiased" style="font-family:'Plus Jakarta Sans',sans-serif">


        <main>
            <header class="relative isolate overflow-hidden bg-primary-950 text-white">
                <PublicHeroPhoto v-if="photo" :src="photo" class="absolute inset-0 -z-20 size-full object-cover object-center sm:left-auto sm:w-4/5"/>
                <div v-if="slides.length" class="absolute inset-0 -z-10 bg-gradient-to-r from-primary-950 from-25% via-primary-950/80 via-50% to-primary-950/15"></div>
                <div v-reveal class="mx-auto flex min-h-[17.5rem] max-w-6xl flex-col items-start justify-center px-4 py-6 sm:min-h-[19rem] sm:px-6">
                    <Link :href="route('ekskul')" class="mb-5 rounded-lg bg-black/35 transition-colors hover:bg-black/50 px-3 py-2 text-sm font-semibold">&larr; Kembali</Link>
                    <span class="rounded-full border border-amber-200/60 px-3 py-1 text-xs font-bold text-amber-200">Ekstrakurikuler</span>
                    <h1 class="my-2 max-w-full break-words text-4xl font-extrabold sm:text-5xl">{{ extracurricular.name }}</h1>
                    <p v-if="intro" class="max-w-lg break-words text-base leading-relaxed">{{ intro }}</p>
                    <div v-if="slides.length > 1" class="mt-3 flex flex-wrap gap-1">
                        <button v-for="(_, i) in slides" :key="i" :aria-label="'Lihat foto '+(i+1)" :aria-pressed="currentSlide === i" @click="select(i)" class="grid size-8 place-items-center"><span class="size-2 rounded-full" :class="currentSlide === i ? 'bg-white' : 'bg-white/50'"></span></button>
                    </div>
                </div>
            </header>
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div v-reveal class="grid gap-4 border-b border-slate-200 py-5 sm:grid-cols-3">
                    <div class="flex items-center gap-3">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary-50">
                            <svg class="size-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase text-slate-500">Pelatih</p>
                            <p class="text-sm font-bold text-slate-800">{{ extracurricular.coach || 'Belum dicantumkan' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-sky-50">
                            <svg class="size-4 text-sky-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase text-slate-500">Jadwal Latihan</p>
                            <p class="text-sm font-bold text-slate-800">{{ extracurricular.schedule || 'Belum dicantumkan' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-amber-50">
                            <svg class="size-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase text-slate-500">Total Prestasi</p>
                            <p class="text-sm font-bold text-amber-700">{{ extracurricular.achievements.length }} Penghargaan</p>
                                </div>
                    </div>
                </div>
                <section v-reveal v-if="extracurricular.description" class="grid gap-4 py-6 md:grid-cols-[1fr_3fr]">
                    <h2 class="flex items-start gap-3 text-xl font-extrabold"><span class="grid size-9 shrink-0 place-items-center rounded-lg bg-primary-50 text-primary-700"><svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 6c-3-2-6-2-9-1v14c3-1 6-1 9 1 3-2 6-2 9-1V5c-3-1-6-1-9 1Zm0 0v14"/></svg></span>Tentang Ekskul</h2>
                    <p class="whitespace-pre-line break-words leading-relaxed text-slate-700 md:border-l md:border-slate-200 md:pl-7">{{ extracurricular.description }}</p>
                </section>
                <section class="pb-10 pt-4">
                    <div class="mb-5 flex items-center gap-4"><h2 class="text-xl font-extrabold">Prestasi</h2><hr class="grow border-slate-200"/></div>
                    <ol v-if="achievementsByYear.length" class="ml-2 border-l border-slate-200">
                        <li v-reveal v-for="[year, list] in achievementsByYear" :key="year" class="relative grid items-start gap-3 pb-5 pl-5 last:pb-0 md:grid-cols-[5rem_1fr]">
                            <span class="absolute -left-1.5 top-3 size-3 rounded-full bg-primary-600 ring-4 ring-white"></span>
                            <h3 class="w-fit rounded-md bg-primary-900 px-3 py-1.5 text-sm font-bold text-white">{{ year }}</h3>
                            <ul class="grid gap-3 lg:grid-cols-2">
                                <li v-for="item in list" :key="item.id" class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 transition-shadow hover:shadow-sm">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-amber-50 text-amber-700"><svg aria-hidden="true" class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path d="M7 3h10v5a5 5 0 0 1-10 0V3Zm0 2H3v2a4 4 0 0 0 5 4m9-6h4v2a4 4 0 0 1-5 4m-4 2v5m-4 3h8m-7 0v-3h6v3"/></svg></span>
                                    <div class="min-w-0 break-words"><h4 class="font-bold">{{ item.title }}</h4><p class="mt-1 text-sm">{{ item.rank }} <span v-if="item.level" class="font-semibold capitalize text-primary-800">({{ item.level }})</span></p></div>
                                </li>
                            </ul>
                        </li>
                    </ol>
                    <p v-else class="text-sm text-slate-500">Belum ada prestasi yang tercatat.</p>
                </section>
            </div>
        </main>
    </div>
</template>
