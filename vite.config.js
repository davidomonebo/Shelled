import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
     server: {
        watch: {
          ignored: ['**/vendor/**', '**/node_modules/**'],
        },
    },
    plugins: [
        laravel({
            refresh: true,
            input: ["resources/styles/global.css", "resources/scripts/app.js"],
        }),
        tailwindcss(),
    ],
});
