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
        app.directive('reveal', {
            mounted(el, binding) {
                const delay  = binding.value?.delay  ?? 0;
                const from   = binding.value?.from   ?? 'bottom'; // bottom | left | right | scale
                const amount = binding.value?.amount ?? 28;

                const transforms = {
                    bottom: `translateY(${amount}px)`,
                    left:   `translateX(-${amount}px)`,
                    right:  `translateX(${amount}px)`,
                    scale:  `scale(0.92)`,
                };

                el.style.opacity   = '0';
                el.style.transform = transforms[from] ?? transforms.bottom;
                el.style.transition = `opacity 0.7s cubic-bezier(.4,0,.2,1) ${delay}ms, transform 0.7s cubic-bezier(.4,0,.2,1) ${delay}ms`;

                const obs = new IntersectionObserver(([entry]) => {
                    if (entry.isIntersecting) {
                        el.style.opacity   = '1';
                        el.style.transform = 'none';
                        obs.disconnect();
                    }
                }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

                obs.observe(el);
            },
        });

        return app.mount(el);
    },
    progress: false,
});
