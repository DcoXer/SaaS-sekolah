<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import PublicHeroPhoto from '@/Components/PublicHeroPhoto.vue';
import { useHeroRotation } from '@/utils/useHeroRotation';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import JsonLd from '@/Components/JsonLd.vue';

defineOptions({ layout: PublicLayout });

const props = defineProps({
    school:         { type: Object,  default: null },
    stats:          { type: Object,  default: () => ({}) },
    structure:      { type: Object,  default: () => ({}) },
    canLogin:       { type: Boolean, default: true },
    isLoggedIn:     { type: Boolean, default: false },
    dashboardRoute: { type: String,  default: null },
    ppdbActive:     { type: Boolean, default: false },
    heroPhotos:     { type: Array,   default: () => [] },
});

const { photo: heroBgUrl } = useHeroRotation(computed(() => props.heroPhotos));

const initials = (name) => name?.split(' ').slice(0, 2).map(n => n[0]).join('').toUpperCase() ?? '?';

const missionLines = computed(() =>
    (props.school?.mission ?? '').split('\n').filter(l => l.trim())
);

const statistics = computed(() => [
    { label: 'Siswa Aktif', value: props.stats.students ?? '–', icon: 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z' },
    { label: 'Tenaga Pendidik', value: props.stats.teachers ?? '–', icon: 'M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5' },
    { label: 'Ekstrakurikuler', value: props.stats.extracurriculars ?? '–', icon: 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z' },
    { label: 'Tahun Berdiri', value: props.stats.since ?? '–', icon: 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5' },
]);
const contacts = computed(() => [
    { label: 'Alamat', value: props.school?.address, href: null, icon: 'M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z' },
    { label: 'Telepon', value: props.school?.phone, href: 'tel:' + props.school?.phone, icon: 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z' },
    { label: 'Email', value: props.school?.email, href: 'mailto:' + props.school?.email, icon: 'M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75' },
    { label: 'Website', value: props.school?.website, href: props.school?.website, icon: 'M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418' },
].filter(item => item.value));

const leaders = computed(() => [
    ...(props.school?.principal_name ? [{ name: props.school.principal_name, photo: props.school.principal_photo, role: 'Kepala Madrasah' }] : []),
    ...(props.structure.wakamad ?? []).map(person => ({ ...person, role: person.position === 'wakamad_kesiswaan' ? 'Wakamad Kesiswaan' : 'Wakamad Kurikulum' })),
    ...(props.structure.tu_keuangan ?? []).map(person => ({ ...person, role: 'TU Keuangan' })),
    ...(props.structure.operators ?? []).map(person => ({ ...person, role: 'Operator Sekolah' })),
]);
const teams = computed(() => [
    { name: 'Guru Kelas', members: props.structure.guru_kelas ?? [] },
    { name: 'Guru Bidang Studi', members: props.structure.guru_bidang ?? [] },
].filter(team => team.members.length));
const intro = computed(() => props.school?.description?.trim().match(/^[^.!?\n]+[.!?]?/)?.[0]);
const compactDirectory = computed(() => leaders.value.length + teams.value.reduce((count, team) => count + team.members.length, 0) <= 6);

const baseUrl = usePage().props.ziggy?.url ?? '';
const jsonLd = computed(() => ({
    '@context':  'https://schema.org',
    '@type':     'AboutPage',
    '@id':       `${baseUrl}/tentang#webpage`,
    'name':      `Tentang Kami — ${props.school?.name ?? ''}`,
    'description': props.school?.description || `Profil, visi, misi, dan sejarah ${props.school?.name ?? ''}`,
    'url':       `${baseUrl}/tentang`,
    'isPartOf':  { '@id': `${baseUrl}/#website` },
    'about':     { '@id': `${baseUrl}/#school` },
    'breadcrumb': {
        '@type': 'BreadcrumbList',
        'itemListElement': [
            { '@type': 'ListItem', 'position': 1, 'name': 'Beranda',     'item': baseUrl },
            { '@type': 'ListItem', 'position': 2, 'name': 'Tentang Kami','item': `${baseUrl}/tentang` },
        ],
    },
}));
</script>

<template>
    <Head :title="`Tentang Kami — ${school?.name ?? 'Sekolah'}`">
        <meta head-key="description" name="description" :content="`Profil, visi, misi, dan sejarah ${school?.name ?? 'sekolah kami'}.`">
        <meta head-key="og:title" property="og:title" :content="`Tentang Kami — ${school?.name ?? ''}`">
        <meta head-key="og:description" property="og:description" :content="school?.description ?? ''">
        <meta head-key="og:type" property="og:type" content="website">
        <meta v-if="school?.logo" head-key="og:image" property="og:image" :content="school.logo">
        <meta v-if="school?.logo" head-key="twitter:image" name="twitter:image" :content="school.logo">
        <meta head-key="twitter:title" name="twitter:title" :content="`Tentang Kami — ${school?.name ?? ''}`">
        <meta head-key="twitter:description" name="twitter:description" :content="school?.description ?? ''">
    </Head>
    <JsonLd :data="jsonLd" />

    <div class="min-h-screen bg-white font-sans antialiased" style="font-family:'Plus Jakarta Sans',sans-serif">


        <main>
            <section class="relative isolate overflow-hidden bg-emerald-950 text-white">
                <PublicHeroPhoto slideshow v-if="heroBgUrl" :src="heroBgUrl" class="absolute inset-y-0 right-0 -z-20 h-full w-full object-cover md:w-3/5" />
                <div v-if="heroBgUrl" class="absolute inset-0 -z-10 bg-gradient-to-r from-emerald-950 via-emerald-950/95 to-emerald-950/50"></div>
                <div class="mx-auto max-w-6xl px-5 py-6 sm:px-8 lg:py-8">
                    <div v-reveal="{ amount: 16 }" class="flex items-start gap-4 md:items-center md:gap-7">
                        <img v-if="school?.logo" :src="school.logo" alt="Logo sekolah" class="size-16 shrink-0 rounded-xl bg-white object-contain p-1.5 sm:size-24 lg:size-28" />
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-amber-300">Profil Sekolah</p>
                            <h1 class="mt-1 text-3xl font-extrabold tracking-tight lg:text-5xl">{{ school?.name || 'Profil Sekolah' }}</h1>
                            <p v-if="school?.tagline" class="mt-1 font-medium italic">{{ school.tagline }}</p>
                            <p v-if="intro && intro.length <= 230" class="mt-2 max-w-xl text-sm leading-relaxed">{{ intro }}</p>
                            <p v-if="school?.npsn" class="mt-2 text-xs text-emerald-100">NPSN {{ school.npsn }}</p>
                        </div>
                    </div>
                    <dl class="mt-6 grid grid-cols-2 gap-2 sm:gap-3 md:grid-cols-4">
                        <div v-reveal="{ amount: 16 }" v-for="stat in statistics" :key="stat.label" class="flex items-center gap-3 rounded-lg border border-white/10 bg-white/10 px-3 py-3 sm:px-5">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="size-6 shrink-0 text-emerald-100"><path :d="stat.icon" stroke-linejoin="round" stroke-linecap="round"/></svg>
                            <div><dt class="text-xs text-emerald-50">{{ stat.label }}</dt><dd class="text-xl font-extrabold leading-tight">{{ stat.value }}</dd></div>
                        </div>
                    </dl>
                </div>
            </section>

            <div class="about-body mx-auto max-w-7xl space-y-7 px-5 py-7 sm:px-8 lg:space-y-9 lg:py-9">
                <div v-if="school?.description || school?.principal_name || school?.history" class="editorial">
                    <div v-if="school?.description || school?.principal_name" class="profile-pair">
                    <section v-reveal="{ amount: 16 }" v-if="school?.description" class="profile-card">
                        <h2 class="section-title">Tentang Kami</h2>
                        <p class="copy">{{ school.description }}</p>
                    </section>
                    <section v-reveal="{ amount: 16 }" v-if="school?.principal_name" class="profile-card flex items-center gap-4">
                        <div class="grid size-20 shrink-0 place-items-center overflow-hidden rounded-lg bg-emerald-100 text-xl font-bold text-emerald-800 xl:size-24">
                            <img v-if="school.principal_photo" :src="school.principal_photo" alt="" class="size-full object-cover"/><span v-else>{{ initials(school.principal_name) }}</span>
                        </div>
                        <div class="min-w-0"><h2 class="text-xs font-bold text-emerald-800">Kepala Madrasah</h2><p class="mt-1 text-xl font-extrabold leading-snug">{{ school.principal_name }}</p></div>
                    </section>
                    </div>
                    <section v-reveal="{ amount: 16 }" v-if="school?.history" class="rounded-xl bg-amber-50/80 p-5">
                        <h2 class="text-xl font-extrabold">Sejarah Singkat</h2><p class="copy">{{ school.history }}</p>
                    </section>
                </div>

                <div v-if="school?.vision || missionLines.length" class="grid items-start gap-4 md:grid-cols-5">
                    <section v-reveal="{ amount: 16 }" v-if="school?.vision" class="rounded-xl bg-emerald-900 p-6 text-white" :class="missionLines.length ? 'md:col-span-2' : 'md:col-span-5'">
                        <h2 class="font-bold text-amber-300">Visi</h2>
                        <p class="mt-3 whitespace-pre-line text-xl font-bold italic leading-snug lg:text-2xl">{{ school.vision }}</p>
                    </section>
                    <section v-reveal="{ amount: 16 }" v-if="missionLines.length" class="rounded-xl bg-slate-50 p-6" :class="school?.vision ? 'md:col-span-3' : 'md:col-span-5'">
                        <h2 class="text-xl font-extrabold">Misi</h2>
                        <ol class="mt-3 space-y-2.5"><li v-for="(line, i) in missionLines" :key="i" class="flex items-baseline gap-3 text-sm leading-relaxed"><span aria-hidden="true" class="rounded bg-amber-100 px-2 text-xs font-bold text-amber-900">{{ i + 1 }}</span>{{ line }}</li></ol>
                    </section>
                </div>

                <div class="grid items-start gap-7" :class="compactDirectory && contacts.length ? 'lg:grid-cols-[1.25fr_1fr]' : ''">
                    <section class="min-w-0">
                        <h2 class="section-title">Struktur Organisasi</h2>
                        <ul v-if="leaders.length" class="mt-4 grid gap-2 sm:grid-cols-2" :class="compactDirectory ? '' : 'lg:grid-cols-3'">
                            <li v-reveal="{ amount: 16 }" v-for="(person, i) in leaders" :key="i" class="flex items-center gap-3 rounded-lg bg-emerald-50/70 p-3">
                                <span class="avatar"><img v-if="person.photo" :src="person.photo" alt="" loading="lazy"/><template v-else>{{ initials(person.name) }}</template></span>
                                <div><p class="text-xs font-semibold text-emerald-800">{{ person.role }}</p><p class="text-sm font-bold">{{ person.name }}</p></div>
                            </li>
                        </ul>
                        <div v-if="teams.length" class="mt-5 grid items-start gap-5 md:grid-cols-2">
                            <div v-reveal="{ amount: 16 }" v-for="team in teams" :key="team.name" class="min-w-0">
                                <h3 class="border-b border-emerald-100 pb-2 font-bold">{{ team.name }} <span class="text-sm font-medium text-slate-600">({{ team.members.length }})</span></h3>
                                <ul class="divide-y divide-slate-100"><li v-for="(teacher, i) in team.members" :key="i" class="flex items-center gap-3 py-2.5"><span class="avatar"><img v-if="teacher.photo" :src="teacher.photo" alt="" loading="lazy"/><template v-else>{{ initials(teacher.name) }}</template></span><span class="text-sm font-semibold">{{ teacher.name }}</span></li></ul>
                            </div>
                        </div>
                        <p v-if="!leaders.length && !teams.length" class="copy">Data struktur organisasi belum tersedia.</p>
                    </section>
                    <section v-reveal="{ amount: 16 }" v-if="contacts.length" class="min-w-0">
                        <h2 class="section-title">Kontak</h2>
                        <dl class="mt-4 grid gap-2 sm:grid-cols-2"><div v-for="item in contacts" :key="item.label" class="relative flex items-center gap-3 rounded-lg bg-slate-50 p-3">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="size-5 shrink-0 text-emerald-800"><path :d="item.icon" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <div class="min-w-0"><dt class="text-xs font-bold">{{ item.label }}</dt><dd class="text-sm text-slate-700"><a v-if="item.href" :href="item.href" class="after:absolute after:inset-0 hover:underline focus-visible:outline-2 focus-visible:outline-emerald-700">{{ item.value }}</a><span v-else>{{ item.value }}</span></dd></div>
                        </div></dl>
                    </section>
                </div>
            </div>
        </main>
    </div>
</template>

<style scoped>
main { overflow-wrap: anywhere; }
.about-body { color: #103333; }
.editorial, .profile-pair { display: grid; gap: 1.25rem; }
.editorial { align-items: start; }
.profile-card { @apply min-w-0 rounded-xl border border-slate-200 bg-white p-5 shadow-sm; }
@media (min-width: 768px) {
    .profile-pair:has(> :nth-child(2)) { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (min-width: 1024px) {
    .editorial:has(.profile-pair + section) { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .editorial:has(.profile-pair + section) .profile-pair { grid-column: span 2; }
}

.section-title { font-size: 1.5rem; font-weight: 800; line-height: 1.25; }
.section-title::before { content: ''; display: block; width: 2rem; height: 3px; margin-bottom: .5rem; background: #f59e0b; }
.copy { margin-top: .625rem; color: #334155; font-size: .9375rem; line-height: 1.65; white-space: pre-line; }
.avatar { display: grid; flex: none; place-items: center; width: 2.25rem; height: 2.25rem; overflow: hidden; border-radius: 50%; background: #d1fae5; color: #065f46; font-size: .75rem; font-weight: 700; }
.avatar img { width: 100%; height: 100%; object-fit: cover; }
</style>
