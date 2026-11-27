<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import Modal from '@/Components/Modal.vue';

defineOptions({ layout: PublicLayout });

const props = defineProps({
    related: { type: Array, default: () => [] },
    post:           { type: Object,  required: true },
    school:         { type: Object,  default: null },
    canLogin:       { type: Boolean, default: true },
    isLoggedIn:     { type: Boolean, default: false },
    dashboardRoute: { type: String,  default: null },
    ppdbActive:     { type: Boolean, default: false },
});

const sanitizeHtml = (html) => {
    if (!html) return '';
    const doc = new DOMParser().parseFromString(html, 'text/html');
    doc.querySelectorAll('script, iframe, object, embed').forEach(el => el.remove());
    doc.querySelectorAll('*').forEach(el => {
        [...el.attributes].forEach(attr => {
            if (attr.name.toLowerCase().startsWith('on')) el.removeAttribute(attr.name);
        });
    });
    return doc.body.innerHTML;
};

const minutes = computed(() => {
    const text = new DOMParser().parseFromString((props.post.content ?? '').replace(/<\//g, ' </'), 'text/html').body.textContent.trim();
    return text ? Math.ceil(text.split(/\s+/u).length / 200) : null;
});
const url = computed(() => new URL(route('berita.show', props.post.slug, false), window.location.origin).href);
const shares = computed(() => {
    const link = encodeURIComponent(url.value);
    return [
        { label: 'WhatsApp', path: 'M20 11.8a8 8 0 0 1-11.8 7l-4.5 1.1 1.2-4.3A8 8 0 1 1 20 11.8ZM8.2 8c.2-.5 1-.6 1.2-.1l.8 1.8-.6.9c.6 1.4 1.7 2.5 3.3 3.1l.9-1 1.8.9c.5.3.2 1.3-.2 1.6-1.8 1.4-6.1-1.1-7.5-4.5-.4-1-.2-2 .3-2.7Z', color: 'bg-emerald-700', href: 'https://wa.me/?text=' + encodeURIComponent(props.post.title + ' ' + url.value) },
        { label: 'Facebook', path: 'M14 21v-8h2.8l.5-3H14V8.1c0-.9.3-1.5 1.6-1.5H17V4.1L14.8 4C12.3 4 11 5.5 11 8v2H8.5v3H11v8Z', color: 'bg-blue-700', href: 'https://www.facebook.com/sharer/sharer.php?u=' + link },
        { label: 'Telegram', path: 'M3 11.4 21 4l-3.1 15.8-5.8-4.3-2.6 2.6.5-4.3 8-7-10 6.1Z', color: 'bg-sky-700', href: 'https://t.me/share/url?url=' + link + '&text=' + encodeURIComponent(props.post.title) },
    ];
});
const feedback = ref('');
async function copyLink() {
    try {
        await navigator.clipboard.writeText(url.value);
        feedback.value = 'Tautan disalin.';
    } catch {
        feedback.value = url.value;
    }
}

// Lightbox
const lightboxSrc = ref(null);
</script>

<template>
    <Head :title="`${post.title} — ${school?.name ?? 'Sekolah'}`">
        <meta head-key="description" name="description" :content="post.excerpt || post.title">
        <meta head-key="og:title" property="og:title" :content="`${post.title} — ${school?.name ?? ''}`">
        <meta head-key="og:description" property="og:description" :content="post.excerpt || post.title">
        <meta head-key="og:type" property="og:type" content="article">
        <meta v-if="post.cover_image" head-key="og:image" property="og:image" :content="post.cover_image">
    </Head>

    <div class="min-h-screen bg-white font-sans antialiased" style="font-family:'Plus Jakarta Sans',sans-serif">


        <main>
        <header class="bg-primary-950 text-white">
            <div v-reveal class="mx-auto flex min-h-[13rem] max-w-6xl flex-col justify-center gap-3 px-4 py-6 sm:px-6">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 break-words text-xs text-primary-100"><Link href="/">Beranda</Link><span>/</span><Link :href="route('berita.index')">Berita</Link><span>/</span><span class="min-w-0 break-words">{{ post.title }}</span></nav>
                <span class="w-fit rounded-full bg-primary-700 px-3 py-1 text-xs font-bold">{{ post.category === 'pengumuman' ? 'Pengumuman' : 'Berita' }}</span>
                <h1 class="break-words text-3xl font-extrabold leading-tight sm:text-4xl">{{ post.title }}</h1>
                <div class="flex flex-wrap gap-5 text-sm text-primary-100">
                    <span v-if="post.published_at" class="inline-flex items-center gap-2"><svg aria-hidden="true" class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v5m10-5v5M3 11h18"/></svg>{{ post.published_at }}</span>
                    <span v-if="minutes" class="inline-flex items-center gap-2"><svg aria-hidden="true" class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/></svg>{{ minutes }} menit baca</span>
                </div>
            </div>
        </header>
        <div class="mx-auto grid max-w-6xl items-start gap-6 px-4 py-6 sm:px-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)] lg:gap-8">
          <article class="min-w-0 space-y-5 break-words">
            <img v-reveal v-if="post.cover_image" :src="post.cover_image" :alt="post.title" class="aspect-[2.4] w-full rounded-xl object-cover"/>
            <p v-if="post.excerpt" class="rounded-r-lg border-l-4 border-primary-600 bg-primary-50 px-4 py-3 leading-relaxed text-primary-950"><strong>Ringkasan:</strong> <em>{{ post.excerpt }}</em></p>
            <div v-reveal class="article-body" v-html="sanitizeHtml(post.content)"/>
            <!-- Galeri Foto Konten -->
            <div v-if="post.images && post.images.length" class="mt-12">
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-slate-800">
                        <svg class="size-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-800">Galeri Foto</h3>
                    <div class="h-px flex-1 bg-slate-100"/>
                </div>
                <div class="grid gap-2.5" :class="post.images.length === 1 ? 'grid-cols-1' : 'grid-cols-2 sm:grid-cols-3'">
                    <button
                        v-for="(url, i) in post.images" :key="i"
                        @click="lightboxSrc = url"
                        class="group relative aspect-video overflow-hidden rounded-xl bg-slate-100">
                        <img :src="url" :alt="`Foto ${i + 1}`" class="size-full object-cover transition-transform duration-300 group-hover:scale-105" />
                        <div class="absolute inset-0 flex items-center justify-center bg-black/0 transition-all duration-200 group-hover:bg-black/30">
                            <svg class="size-7 text-white opacity-0 drop-shadow transition-opacity duration-200 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803 7.5 7.5 0 0016.803 15.803zM10.5 7.5v6m3-3h-6"/>
                            </svg>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Back link -->
            <div class="mt-14 border-t border-slate-100 pt-8">
                <Link :href="route('berita.index')"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition-colors hover:bg-slate-50 hover:text-primary-700">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    Kembali ke Berita & Pengumuman
                </Link>
            </div>
          </article>
          <aside class="min-w-0 space-y-5">
            <section v-reveal class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <h2 class="font-extrabold text-slate-900">Bagikan Berita</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a v-for="share in shares" :key="share.label" :href="share.href" target="_blank" rel="noopener noreferrer" :class="share.color" :aria-label="'Bagikan melalui '+share.label" :title="share.label" class="grid size-10 place-items-center rounded-lg text-white hover:opacity-90"><svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" :fill="share.label === 'WhatsApp' ? 'none' : 'currentColor'" stroke="currentColor" stroke-width="1.4"><path :d="share.path"/></svg></a>
                    <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold" @click="copyLink">Salin Tautan</button>
                </div>
                <p aria-live="polite" class="break-all text-sm text-primary-800">{{ feedback }}</p>
            </section>
            <section v-reveal v-if="related.length" class="overflow-hidden rounded-xl border border-slate-200">
                <h2 class="bg-slate-50 px-4 py-3 font-extrabold">Berita Terkait</h2>
                <div class="divide-y divide-slate-100 px-4">
                    <Link v-for="item in related" :key="item.slug" :href="route('berita.show',item.slug)" class="flex items-center gap-3 py-3 transition-colors hover:text-primary-700">
                        <img v-if="item.image" :src="item.image" alt="" loading="lazy" class="h-16 w-24 shrink-0 rounded-lg object-cover"/>
                        <span class="min-w-0"><strong class="block break-words text-sm">{{ item.title }}</strong><small v-if="item.date" class="mt-1 block text-slate-500">{{ item.date }}</small></span>
                    </Link>
                </div>
            </section>
          </aside>
        </div>
        </main>


        <!-- Lightbox -->
        <Modal :show="!!lightboxSrc" @close="lightboxSrc = null">
            <div v-if="lightboxSrc"
                class="relative flex min-h-32 items-center justify-center rounded-lg bg-slate-950 p-3"
                @click.self="lightboxSrc = null">
                <button autofocus aria-label="Tutup foto" @click="lightboxSrc = null"
                    class="absolute right-3 top-3 flex size-10 items-center justify-center rounded-full bg-black/70 text-white hover:bg-black/85 transition-colors">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <img :src="lightboxSrc" :alt="post.title" class="max-h-[80dvh] max-w-full rounded-lg object-contain" />
            </div>
        </Modal>

    </div>
</template>

<style scoped>
.article-body {
    color: #374151;
    font-size: 1rem;
    line-height: 1.8;
}
.article-body :deep(p) {
    margin-bottom: 1.25rem;
}
.article-body :deep(h2) {
    font-size: 1.25rem;
    font-weight: 800;
    color: #111827;
    margin-top: 2rem;
    margin-bottom: 0.75rem;
}
.article-body :deep(h3) {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1f2937;
    margin-top: 1.5rem;
    margin-bottom: 0.5rem;
}
.article-body :deep(strong) {
    font-weight: 700;
    color: #111827;
}
.article-body :deep(em) {
    font-style: italic;
    color: #4b5563;
}
.article-body :deep(ul),
.article-body :deep(ol) {
    margin-bottom: 1.25rem;
    padding-left: 1.5rem;
}
.article-body :deep(ul) {
    list-style-type: disc;
}
.article-body :deep(ol) {
    list-style-type: decimal;
}
.article-body :deep(li) {
    margin-bottom: 0.4rem;
}
.article-body :deep(a) {
    color: #16a34a;
    text-decoration: underline;
    text-underline-offset: 2px;
}
.article-body :deep(blockquote) {
    border-left: 4px solid #16a34a;
    padding-left: 1rem;
    color: #6b7280;
    font-style: italic;
    margin: 1.5rem 0;
}
.article-body :deep(table) { display: block; max-width: 100%; overflow-x: auto; }
.article-body :deep(th), .article-body :deep(td) { border: 1px solid #cbd5e1; padding: .5rem; }
.article-body :deep(img) { max-width: 100%; height: auto; }
</style>
