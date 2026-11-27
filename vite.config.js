import { defineConfig } from "vite";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [tailwindcss()],
    build: {
        outDir: "resources/dist",
        emptyOutDir: true,
        rollupOptions: {
            input: {
                app: "resources/js/app.js",
                style: "resources/css/app.css",
            },
            output: {
                entryFileNames: "[name].js",
                assetFileNames: "app[extname]",
            },
        },
    },
});
