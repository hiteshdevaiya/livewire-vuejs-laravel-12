import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/admin.css',
                'resources/js/admin.js',
                'resources/css/frontend.css',
                'resources/js/frontend.js'
            ],
            refresh: [
                'resources/**',
            ],
        }),
        vue(),
    ],
    // optimizeDeps: {
    //     include: ['chart.js/auto', 'jquery'],
    // },
    build: {
        emptyOutDir: true,
        assetsInclude: [
            "**/*.woff2",
            "**/*.woff",
            "**/*.eot",
            "**/*.ttf",
            "**/*.svg",
            "**/*.png",
            "**/*.jpg",
            "**/*.webp",
        ],
    },
    resolve: {
        alias: {
            "@": "/resources",
            // path: "path-browserify",
            // "~select2": path.resolve(__dirname, "node_modules/select2"),
            // "~jquery": path.resolve(__dirname, "node_modules/jquery"),
        },
    },
    server: {
        hmr: false,
        watch: {
            ignored: ['**/*'],
            usePolling: false,
        },
    },
});
