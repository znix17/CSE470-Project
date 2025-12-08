import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        const vueApp = createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .mount(el);

        // REDIRECT 
        window.addEventListener('pageshow', function(event) {
            // Page restored from bf cache
            if (event.persisted) {
                
                const user = window.Laravel?.user || props?.auth?.user|| props?.laravelUser;
                if (!user) {
                    window.location.href = '/login';
                }
            }
        });

        return vueApp;
    },
    progress: {
        color: '#4B5563',
    },
});
