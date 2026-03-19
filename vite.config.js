import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css',
                    'resources/assets/css/custom.css',
                    'resources/assets/css/adminlte.css',
                    'resources/css/adminlte.min.css',


                    'resources/js/app.js',
                    'resources/assets/js/main.js',
                    'resources/assets/js/adminlte.js',
                    ],
            refresh: true,
        }),
    ],
});
