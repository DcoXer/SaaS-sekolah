<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const school = computed(() => page.props.school ?? {});
const details = computed(() => page.props.footerDetails ?? {});
const name = computed(() => school.value.name || page.props.seo?.name || 'Sekolah');
const introduction = computed(() => details.value.description?.match(/^[\s\S]*?[.!?](?=\s|$)/)?.[0] || details.value.description);
const portal = computed(() => page.props.isLoggedIn ? page.props.dashboardRoute : page.props.canLogin ? route('login') : null);
const phone = computed(() => school.value.phone && 'tel:' + school.value.phone.replace(/[^+\d]/g, ''));
const email = computed(() => school.value.email && 'mailto:' + school.value.email);
const website = computed(() => /^https?:\/\//i.test(details.value.website || '') ? details.value.website : null);
const map = computed(() => {
    const { latitude, longitude } = details.value;
    if (latitude == null || longitude == null || latitude === '' || longitude === '') return null;
    const lat = Number(latitude), lng = Number(longitude);
    if (!Number.isFinite(lat) || !Number.isFinite(lng) || Math.abs(lat) > 90 || Math.abs(lng) > 180 || (!lat && !lng)) return null;
    return 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(lat + ',' + lng);
});
const explore = [
    ['Beranda', 'welcome'], ['Tentang Kami', 'tentang'], ['Ekstrakurikuler', 'ekskul'],
    ['Galeri Kegiatan', 'galeri'], ['Berita & Informasi', 'berita.index'],
];
const contacts = computed(() => [
    { icon: 'pin', text: details.value.address },
    { icon: 'mail', text: school.value.email, href: email.value },
    { icon: 'phone', text: school.value.phone, href: phone.value },
    { icon: 'globe', text: details.value.website, href: website.value },
    { icon: 'map', text: map.value && 'Lihat lokasi di Google Maps', href: map.value },
].filter(item => item.text));
const icons = {
    cap: 'm2 9 10-5 10 5-10 5L2 9Zm4 3v5l6 3 6-3v-5',
    laptop: 'M4 4h16v13H4zM2 20h20',
    headset: 'M3 14v-3a9 9 0 0 1 18 0v6a4 4 0 0 1-4 4h-3M3 12h4v7H5a2 2 0 0 1-2-2zm18 0h-4v7h2a2 2 0 0 0 2-2z',
    pin: 'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0ZM15 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
    mail: 'M2 5h20v14H2z m1 1 9 7 9-7',
    phone: 'm4 3 4-1 2 6-3 2a16 16 0 0 0 7 7l2-3 6 2-1 4c-.3 1-1.5 2-3 1.6C10 20 4 14 2.5 6c-.3-1.3.4-2.4 1.5-3Z',
    globe: 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM2 12h20M12 2c5 5 5 15 0 20-5-5-5-15 0-20Z',
    map: 'm2 5 6-3 8 3 6-3v17l-6 3-8-3-6 3zM8 2v17M16 5v17',
};
const services = computed(() => [
    { label: 'Penerimaan Peserta Didik Baru', href: route('ppdb.index'), icon: 'cap', internal: true },
    { label: page.props.isLoggedIn ? 'Buka Dashboard' : 'Portal Akademik', href: portal.value, icon: 'laptop', internal: true },
    { label: 'Hubungi Operator', href: email.value || phone.value, icon: 'headset' },
].filter(item => item.href));
</script>

<template>
    <footer :id="contacts.length ? undefined : 'kontak'" class="school-footer relative isolate overflow-hidden text-white">
        <svg aria-hidden="true" class="wave" viewBox="0 0 640 160" preserveAspectRatio="none">
            <path fill="#09665d" d="M0 160Q110 79 221 115T436 62Q520-13 640 5v155Z"/>
            <path fill="#044a43" d="M125 160q90-68 202-43T538 61q53-24 102-17v116Z"/>
        </svg>
        <div class="relative mx-auto max-w-7xl px-5 sm:px-8">
            <section aria-labelledby="footer-ppdb" class="footer-cta">
                <div class="border-l-4 border-teal-300 pl-4 sm:pl-6">
                    <h2 id="footer-ppdb" class="text-2xl font-extrabold leading-tight sm:text-3xl">Mari tumbuh bersama kami.</h2>
                    <p class="mt-2 text-sm leading-relaxed sm:text-base">Awali perjalanan pendidikan putra-putri Anda bersama {{ name }}.</p>
                </div>
                <Link :href="route('ppdb.index')" class="cta-button inline-flex min-h-11 shrink-0 items-center gap-3 rounded-lg bg-amber-400 px-5 py-3 font-bold text-teal-950 hover:bg-amber-300">
                    Informasi PPDB <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 12h16m-6-6 6 6-6 6"/></svg>
                </Link>
            </section>

            <div class="footer-columns grid gap-x-8 gap-y-7 border-y border-teal-100/25 py-8 sm:grid-cols-2 lg:py-11">
                <section>
                    <div class="flex items-center gap-3">
                        <img v-if="school.logo" :src="school.logo" alt="" width="72" height="72" class="size-16 shrink-0 rounded-full object-contain lg:size-[72px]" />
                        <div><h2 class="text-xl font-bold leading-snug">{{ name }}</h2>
                            <p v-if="school.tagline" class="mt-1 text-sm text-teal-200">{{ school.tagline }}</p></div>
                    </div>
                    <p v-if="introduction" class="mt-4 text-sm leading-relaxed text-teal-50/90">{{ introduction }}</p>
                </section>
                <nav aria-labelledby="footer-explore">
                    <h2 id="footer-explore" class="group-title">Jelajahi Madrasah</h2>
                    <Link v-for="[label, dest] in explore" :key="dest" :href="route(dest)" class="nav-row justify-between">
                        {{ label }} <svg aria-hidden="true" viewBox="0 0 24 24" class="chevron"><path d="m9 5 7 7-7 7"/></svg>
                    </Link>
                </nav>
                <nav aria-labelledby="footer-services">
                    <h2 id="footer-services" class="group-title">Layanan Akademik</h2>
                    <component :is="item.internal ? Link : 'a'" v-for="item in services" :key="item.icon" :href="item.href" class="nav-row">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><path :d="icons[item.icon]"/></svg>{{ item.label }}
                    </component>
                </nav>
                <section v-if="contacts.length" id="kontak">
                    <h2 class="group-title">Hubungi Kami</h2>
                    <address class="not-italic">
                        <component :is="item.href ? 'a' : 'p'" v-for="item in contacts" :key="item.icon" :href="item.href || undefined"
                            :target="[website, map].includes(item.href) && item.href ? '_blank' : undefined" :rel="item.href ? 'noopener noreferrer' : undefined" class="contact-row">
                            <svg aria-hidden="true" viewBox="0 0 24 24"><path :d="icons[item.icon]"/></svg>{{ item.text }}
                        </component>
                    </address>
                </section>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 py-5 text-xs leading-relaxed text-teal-50/85 sm:py-7 sm:text-sm">
                <p>&copy; {{ new Date().getFullYear() }} <strong class="text-white">{{ name }}</strong>. Hak cipta dilindungi.</p>
                <p v-if="school.npsn" class="sm:border-l sm:border-teal-100/35 sm:pl-5">NPSN {{ school.npsn }}</p>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.school-footer { background: #043832; overflow-wrap: anywhere; }
.wave { position: absolute; right: 0; top: 0; width: 45%; height: 100px; opacity: .58; pointer-events: none; }
.footer-cta { display: flex; flex-direction: column; align-items: flex-start; gap: 1.25rem; padding-block: 2rem; }
.group-title { font-size: 1.1rem; font-weight: 700; margin-bottom: .65rem; }
.group-title::after { display: block; content: ''; width: 2rem; height: 3px; margin-top: .65rem; background: #5eead4; }
.footer-columns > * { min-width: 0; }
.nav-row, .contact-row { display: flex; gap: .75rem; font-size: .9rem; line-height: 1.45; min-height: 44px; }
.nav-row { align-items: center; padding-block: .45rem; border-bottom: 1px solid #ffffff20; }
.nav-row:last-child { border: 0; }
.contact-row { align-items: flex-start; padding-block: .55rem; }
.school-footer a:hover:not(.cta-button) { color: #99f6e4; text-decoration: underline; }
.school-footer a:focus-visible { outline: 2px solid #fcd34d; outline-offset: 3px; }
.nav-row svg, .contact-row svg, .cta-button svg { width: 1.2rem; height: 1.2rem; flex: none; fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.8; }
.nav-row svg, .contact-row svg { color: #99f6e4; }
.nav-row .chevron { width: .85rem; }
@media (min-width: 640px) {
    .footer-cta { flex-direction: row; justify-content: space-between; align-items: center; padding-block: 2.75rem; }
    .wave { height: 140px; }
}
@media (min-width: 1024px) {
    .footer-columns { grid-template-columns: 1.35fr .85fr 1.05fr 1.1fr; }
}
</style>

