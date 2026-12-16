import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/less/app.less', 'resources/js/app.js'],
            refresh: true,
        }),
        vue({
            template: {
                // Las imágenes con ruta absoluta (/img/...) se sirven desde public/
                transformAssetUrls: { base: null, includeAbsolute: false },
            },
        }),
    ],
    css: {
        preprocessorOptions: {
            // Bootstrap 3 usa divisiones sin paréntesis, como en Less 3
            less: { math: 'always' },
        },
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
