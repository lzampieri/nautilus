import { createInertiaApp } from '@inertiajs/react';

void createInertiaApp({
    title: (title) => title ?? import.meta.env.VITE_APP_NAME ?? 'Laravel',
    resolve: (name) => {
        const pages = import.meta.glob('./pages/**/*.jsx', { eager: true });
        return pages[`./pages/${name}.jsx`];
    },
});
