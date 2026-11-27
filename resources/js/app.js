import '../css/app.css';
import './bootstrap';

import { createInertiaApp, router, usePage } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h, watch } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import { applyPrimaryColor } from '@/utils/colorShades.js';

let appName = import.meta.env.VITE_APP_NAME || 'Sekolah';

createInertiaApp({
    title: (title) => title ? `${title} - ${appName}` : appName,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        // Ambil nama sekolah & primary color dari shared props, update tiap navigasi
        const getName  = (page) => page?.props?.seo?.name || import.meta.env.VITE_APP_NAME || 'Sekolah';
        const getColor = (page) => page?.props?.primaryColor ?? '#10b981';

        appName = getName(props.initialPage);
        applyPrimaryColor(getColor(props.initialPage));

        router.on('navigate', (e) => {
            const csrf = document.querySelector('meta[name="csrf-token"]');
            if (csrf && e.detail.page.props.csrfToken) csrf.content = e.detail.page.props.csrfToken;
            appName = getName(e.detail.page);
            applyPrimaryColor(getColor(e.detail.page));
        });

        const app = createApp({
            setup() {
                const page = usePage();
                watch(() => page.props?.seo?.logo_url, (logoUrl) => {
                    for (const icon of document.head.querySelectorAll('link[data-default-href]')) {
                        icon.href = logoUrl || icon.dataset.defaultHref;
                    }
                });
                return () => h(App, props);
            },
        })
            .use(plugin)
            .use(ZiggyVue);

        // ── Scroll reveal directive ───────────────────────────────────────
        const revealObserver = 'IntersectionObserver' in window
            ? new IntersectionObserver(entries => {
                for (const entry of entries) {
                    if (!entry.isIntersecting) continue;
                    entry.target.dataset.reveal = 'visible';
                    revealObserver.unobserve(entry.target);
                }
            }, { rootMargin: '0px 0px -16px 0px' })
            : null;

        app.directive('reveal', {
            mounted(el, { value }) {
                if (!revealObserver || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                const amount = value?.amount ?? 28;
                const transforms = {
                    bottom: `translateY(${amount}px)`,
                    left: `translateX(-${amount}px)`,
                    right: `translateX(${amount}px)`,
                    scale: 'scale(0.92)',
                };
                el.style.setProperty('--reveal-from', transforms[value?.from] ?? transforms.bottom);
                el.style.setProperty('--reveal-delay', `${value?.delay ?? 0}ms`);
                el.dataset.reveal = 'pending';
                revealObserver.observe(el);
            },
            unmounted(el) {
                revealObserver?.unobserve(el);
            },
        });

        return app.mount(el);
    },
    progress: false,
});
