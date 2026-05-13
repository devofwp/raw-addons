// @ts-ignore
import path from "path"
import tailwindcss from "@tailwindcss/vite";
import react from "@vitejs/plugin-react"
import { defineConfig } from "vite"
import { viteStaticCopy } from "vite-plugin-static-copy";
import { cssSourceMap } from "./devTools/vitePlugin/cssSourceMap";
import { wrapSpecificFilesInIIFE } from "./devTools/vitePlugin/wrapIIFE";

export default defineConfig({
    css: {
        devSourcemap: true, // Enable CSS source maps during development
    },
    plugins: [
        react(),
        tailwindcss(),
       /* viteStaticCopy({
            targets: [
                {
                    src: "src/images/",   // source folder
                    dest: "./",            // destination inside "assets/"
                },
            ],
        }),*/
        //wrapSpecificFilesInIIFE(["admin/js/settings"]),
        cssSourceMap({
            "css/style": "src/sass/style.scss",
            "css/el-editor": "src/sass/admin/el-editor.scss",
        }),
    ],
build: {
    sourcemap: true,
    outDir: 'build', // compiled files output
    rollupOptions: {
        onwarn(warning, warn) {
            if (warning.code === 'FILE_NAME_CONFLICT') {
                return;
            }
            warn(warning);
        },
        input: {
            settings: path.resolve(__dirname, 'src/js/settings/main.jsx'),
            'admin-js': path.resolve(__dirname, 'src/js/admin/admin.js'),
            'el-editor-js': path.resolve(__dirname, 'src/js/admin/el-editor.js'),
            'frontend': path.resolve(__dirname, 'src/js/frontend/scripts.js'),
            'gsap-scrolltrigger': path.resolve(__dirname, 'src/js/frontend/gsap-scrolltrigger.js'),

            'style': path.resolve(__dirname, 'src/sass/style.scss'), //main style
            'el-editor': path.resolve(__dirname, 'src/sass/admin/el-editor.scss'), //elementor editor
        },
        output: {
            entryFileNames: 'js/[name].js', //main js file

            //chunkFileNames: 'js/[name].js', //dynamically generated chunk-

            //non-JS asset [css, font, image etc]
            assetFileNames: (assetInfo) => {
                // Rollup 4+ uses `names` instead of deprecated `name`
                const names = assetInfo.names || [];
                const firstName = names[0] || ""; // handle array safely
                // Process CSS file only
                if (firstName.endsWith(".css")) {
                    if (firstName.includes("settings")) {
                        // Force this CSS to admin/css folder
                        return "admin/css/settings.css";
                    }
                    return "css/[name].css";
                }

                return "assets/[name][extname]"; //Non-CSS file. img, font etc
            },
        },
    },
    },
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'src'),
        },
    },
});
