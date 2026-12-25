import { createInertiaApp } from '@inertiajs/react';

void createInertiaApp({
    title: (title) => title ?? import.meta.env.VITE_APP_NAME ?? 'Laravel',
    resolve: (name) => {
        const pages = import.meta.glob('./pages/**/*.tsx', { eager: true });
        return pages[`./pages/${name}.tsx`];
    },
});
