import '../css/app.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createSSRApp, h, type DefineComponent } from 'vue';

createInertiaApp({
  title: (title) => (title ? `${title} — منصة الأمن السيبراني` : 'منصة الأمن السيبراني'),
  resolve: (name) =>
    resolvePageComponent(
      `./pages/${name}.vue`,
      import.meta.glob('./pages/**/*.vue'),
    ) as Promise<DefineComponent>,
  setup({ el, App, props, plugin }) {
    const app = createSSRApp({ render: () => h(App, props) }).use(plugin);

    if (el) {
      app.mount(el);
    }

    return app;
  },
  progress: { color: '#22d3ee', showSpinner: true },
});
