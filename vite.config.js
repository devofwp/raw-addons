// @ts-ignore
import path from "path"
import tailwindcss from "@tailwindcss/vite";
import react from "@vitejs/plugin-react"
import { defineConfig } from "vite"
import { viteStaticCopy } from "vite-plugin-static-copy";
import { cssSourceMap } from "./devTools/vitePlugin/cssSourceMap";
import { wrapSpecificFilesInIIFE } from "./devTools/vitePlugin/wrapIIFE";

export default defineConfig({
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
                if (warning.code === 'FILE_NAME_CONFLICT') return;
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
                entryFileNames: 'js/[name].js',

                chunkFileNames: 'js/[name].js',

                assetFileNames: ({ name }) => {
                    if (/\.css$/.test(name ?? '')) {
                        return 'css/[name][extname]'
                    }

                    return 'assets/[name][extname]'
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
