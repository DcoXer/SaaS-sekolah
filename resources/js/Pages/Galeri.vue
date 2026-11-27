<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import PublicHeroPhoto from '@/Components/PublicHeroPhoto.vue';
import { useHeroRotation } from '@/utils/useHeroRotation';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import Modal from '@/Components/Modal.vue';
import JsonLd from '@/Components/JsonLd.vue';

defineOptions({ layout: PublicLayout });

const props = defineProps({
    school:         { type: Object,  default: null },
    galleries:      { type: Array,   default: () => [] },
    canLogin:       { type: Boolean, default: true },
    isLoggedIn:     { type: Boolean, default: false },
    dashboardRoute: { type: String,  default: null },
    ppdbActive:     { type: Boolean, default: false },
    heroPhotos:     { type: Array,   default: () => [] },
});

const { photo: heroBgUrl } = useHeroRotation(computed(() => props.heroPhotos));
const failedThumbs = ref({});
const activeTab = ref('all');
const lightbox  = ref(null);
const lbIndex   = ref(0);

const tabs = [
    { value: 'all',   label: 'Semua',  count: computed(() => props.galleries.length) },
    { value: 'photo', label: 'Foto',   count: computed(() => props.galleries.filter(g => g.type === 'photo').length) },
    { value: 'video', label: 'Video',  count: computed(() => props.galleries.filter(g => g.type === 'video').length) },
];

const filtered = computed(() => {
    if (activeTab.value === 'all') return props.galleries;
    return props.galleries.filter(g => g.type === activeTab.value);
});

function ytId(value) {
    try {
        const url = new URL(value);
        const host = url.hostname.replace(/^(www\.|m\.)/, '');
        const id = host === 'youtu.be' ? url.pathname.slice(1) : host === 'youtube.com'
            ? (url.searchParams.get('v') ?? url.pathname.match(/^\/(?:embed|shorts)\/([^/]+)/)?.[1]) : null;
        return /^[\w-]{11}$/.test(id ?? '') ? id : null;
    } catch { return null; }
}
const ytThumb = (url) => ytId(url) ? 'https://img.youtube.com/vi/' + ytId(url) + '/hqdefault.jpg' : null;
const ytEmbed = (url) => ytId(url) ? 'https://www.youtube.com/embed/' + ytId(url) : null;
const featuredId = computed(() => filtered.value.length >= 3 && filtered.value[0]?.type === 'photo' && filtered.value[0]?.file_url ? filtered.value[0].id : null);
const openLightbox = (item) => {
    lbIndex.value = filtered.value.findIndex(g => g.id === item.id);
    lightbox.value = item;
};

const lbPrev = () => {
    const arr = filtered.value;
    lbIndex.value = (lbIndex.value - 1 + arr.length) % arr.length;
    lightbox.value = arr[lbIndex.value];
};
const lbNext = () => {
    const arr = filtered.value;
    lbIndex.value = (lbIndex.value + 1) % arr.length;
    lightbox.value = arr[lbIndex.value];
};

const baseUrl = usePage().props.ziggy?.url ?? '';
const jsonLd = computed(() => ({
    '@context':  'https://schema.org',
    '@type':     'CollectionPage',
    '@id':       `${baseUrl}/galeri#webpage`,
    'name':      `Galeri — ${props.school?.name ?? ''}`,
    'description': `Galeri foto dan video kegiatan ${props.school?.name ?? ''}.`,
    'url':       `${baseUrl}/galeri`,
    'isPartOf':  { '@id': `${baseUrl}/#website` },
    'about':     { '@id': `${baseUrl}/#school` },
    'breadcrumb': {
        '@type': 'BreadcrumbList',
        'itemListElement': [
            { '@type': 'ListItem', 'position': 1, 'name': 'Beranda', 'item': baseUrl },
            { '@type': 'ListItem', 'position': 2, 'name': 'Galeri',  'item': `${baseUrl}/galeri` },
        ],
    },
}));
</script>

<template>
    <Head :title="`Galeri — ${school?.name ?? 'Sekolah'}`">
        <meta head-key="description" name="description" :content="`Galeri foto dan video kegiatan ${school?.name ?? 'sekolah kami'}. Lihat dokumentasi berbagai kegiatan dan momen berharga.`">
        <meta head-key="og:title" property="og:title" :content="`Galeri — ${school?.name ?? ''}`">
        <meta head-key="og:description" property="og:description" :content="`Koleksi foto dan video kegiatan ${school?.name ?? ''}.`">
        <meta head-key="og:type" property="og:type" content="website">
        <meta v-if="school?.logo" head-key="og:image" property="og:image" :content="school.logo">
        <meta v-if="school?.logo" head-key="twitter:image" name="twitter:image" :content="school.logo">
        <meta head-key="twitter:title" name="twitter:title" :content="`Galeri — ${school?.name ?? ''}`">
        <meta head-key="twitter:description" name="twitter:description" :content="`Galeri foto dan video kegiatan ${school?.name ?? ''}.`">
    </Head>
    <JsonLd :data="jsonLd" />

    <div class="min-h-screen bg-white font-sans antialiased" style="font-family:'Plus Jakarta Sans',sans-serif">


        <main>
            <header class="relative isolate overflow-hidden bg-primary-950 text-white">
                <template v-if="heroBgUrl">
                    <PublicHeroPhoto slideshow :src="heroBgUrl" class="absolute inset-0 -z-20 size-full object-cover sm:left-auto sm:w-3/4"/>
                    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-primary-950 from-25% via-primary-950/80 via-50% to-primary-950/15"></div>
                </template>
                <div v-reveal class="mx-auto flex min-h-[13rem] max-w-6xl flex-col items-start justify-center gap-3 px-4 py-6 sm:px-6">
                    <nav aria-label="Breadcrumb" class="flex gap-2 text-sm"><Link href="/">Beranda</Link><span>/</span><span>Galeri</span></nav>
                    <h1 class="text-4xl font-extrabold sm:text-5xl">Galeri</h1>
                    <div aria-hidden="true" class="h-1 w-14 rounded bg-primary-400"></div>
                    <p>Kumpulan foto dan video kegiatan {{ school?.name ?? 'sekolah' }}.</p>
                </div>
            </header>
            <div class="mx-auto max-w-6xl px-4 pb-10 sm:px-6">
                <div v-reveal role="group" aria-label="Jenis media" class="flex flex-wrap gap-2 py-5">
                    <button v-for="tab in tabs" :key="tab.value" :aria-pressed="activeTab === tab.value" @click="activeTab = tab.value"
                        class="min-h-10 rounded-lg border transition-colors px-4 text-sm font-semibold" :class="activeTab === tab.value ? 'border-primary-700 bg-primary-700 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-primary-50'">
                        {{ tab.label }} <small class="ml-1 tabular-nums">{{ tab.count.value }}</small>
                    </button>
                </div>
                <div v-if="filtered.length" class="grid items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <button v-for="(item, i) in filtered" v-reveal="{ delay: (i % 4) * 60, amount: 16 }" :key="item.id" @click="openLightbox(item)"
                        :aria-label="(item.type === 'photo' ? 'Lihat foto ' : 'Buka video ') + (item.caption || '')"
                        class="group relative flex min-w-0 transition-colors flex-col overflow-hidden rounded-xl border border-slate-200 bg-white text-left hover:border-primary-400"
                        :class="item.id === featuredId && 'lg:col-span-2'">
                        <span class="relative block aspect-video w-full overflow-hidden bg-slate-100" :class="item.id === featuredId && 'lg:absolute lg:inset-0 lg:aspect-auto lg:h-full'">
                            <img v-if="!failedThumbs[item.id] && (item.file_url || ytThumb(item.video_url))" :src="item.type === 'photo' ? item.file_url : ytThumb(item.video_url)" :alt="item.caption || (item.type === 'photo' ? 'Foto kegiatan' : 'Thumbnail video')" loading="lazy" @error="failedThumbs[item.id] = true" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-[1.03]"/>
                            <span v-else class="grid h-full place-items-center px-2 text-center text-sm text-slate-600">Pratinjau tidak tersedia</span>
                            <span v-if="item.type === 'video' && !failedThumbs[item.id] && ytThumb(item.video_url)" class="absolute inset-0 grid place-items-center"><span class="grid size-10 place-items-center rounded-full bg-black/65 text-white"><svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="currentColor"><path d="m8 5 11 7-11 7z"/></svg></span></span>
                        </span>
                        <span class="block w-full break-words px-3 py-2" :class="item.id === featuredId && 'lg:relative lg:mt-auto lg:bg-gradient-to-t lg:from-black/80 lg:to-transparent lg:pt-10 lg:text-white'">
                            <strong class="block text-sm">{{ item.caption || (item.type === 'photo' ? 'Foto kegiatan' : 'Video kegiatan') }}</strong>
                            <small v-if="item.date" class="mt-1 block">{{ item.date }}</small>
                        </span>
                    </button>
                </div>
                <p v-else class="rounded-lg border border-dashed border-slate-200 px-5 py-8 text-center text-slate-600">Belum ada {{ activeTab === 'video' ? 'video' : activeTab === 'photo' ? 'foto' : 'media' }} di galeri.</p>
            </div>
        </main>


        <Modal :show="!!lightbox" max-width="2xl" @close="lightbox = null">
            <div v-if="lightbox" class="overflow-hidden rounded-lg bg-slate-950 text-white">
                <div class="flex items-center justify-between gap-3 px-4 py-2">
                    <h2 class="min-w-0 break-words text-sm font-bold">{{ lightbox.caption || (lightbox.type === 'video' ? 'Video kegiatan' : 'Foto kegiatan') }}</h2>
                    <button aria-label="Tutup galeri" class="size-10 shrink-0 text-xl" @click="lightbox = null">&times;</button>
                </div>
                <img v-if="lightbox.type === 'photo' && lightbox.file_url && !failedThumbs[lightbox.id]" :src="lightbox.file_url" :alt="lightbox.caption || 'Foto kegiatan'" class="max-h-[68dvh] w-full object-contain" />
                <template v-else-if="lightbox.type === 'video' && ytEmbed(lightbox.video_url)">
                    <iframe :key="lightbox.id" :title="lightbox.caption || 'Pemutar video YouTube'" :src="ytEmbed(lightbox.video_url)" class="aspect-video w-full" allowfullscreen></iframe>
                    <a :href="'https://www.youtube.com/watch?v='+ytId(lightbox.video_url)" target="_blank" rel="noopener noreferrer" class="mx-4 my-3 inline-block text-sm underline">Buka di YouTube jika pemutar tidak tersedia</a>
                </template>
                <p v-else class="p-5">Media tidak tersedia.</p>
                <div v-if="filtered.length > 1" class="flex items-center justify-between gap-2 px-4 py-2 text-sm">
                    <button class="min-h-10" @click="lbPrev">&larr; Sebelumnya</button>
                    <span class="tabular-nums">{{ lbIndex + 1 }} / {{ filtered.length }}</span>
                    <button class="min-h-10" @click="lbNext">Berikutnya &rarr;</button>
                </div>
            </div>
        </Modal>
    </div>
</template>
