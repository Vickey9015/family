
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // You don't usually need to list individual JS files here
                // if they are imported into app.js
            ],
            refresh: true,
        }),
    ],
    // If you need jQuery globally with Vite, you might add this (less common with Vite,
    // usually you import modules directly where needed or use a plugin)
    // define: {
    //     '$': 'jQuery'
    // }
});