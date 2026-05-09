import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'
import path, {resolve} from 'path'

export default defineConfig({
    plugins: [
        react()
    ],
    publicDir: false,
    resolve: {
        alias: {
            '@': resolve(__dirname, 'src'),
        },
    },
    build: {
        manifest: 'manifest.json',
        outDir: 'build',
        sourcemap: false,
        emptyOutDir: true,
        assetsInlineLimit: 0,
        rollupOptions: {
            input: {
                settings: path.resolve(__dirname, 'src/js/settings/main.jsx'),
                'frontend': path.resolve(__dirname, 'src/js/frontend/scripts.js'),
                'admin-js': path.resolve(__dirname, 'src/js/admin/admin.js'),
                'el-editor-js': path.resolve(__dirname, 'src/js/admin/el-editor.js'),

                'style': path.resolve(__dirname, 'src/sass/style.scss'), //main style
                //'meta-style': path.resolve(__dirname, 'src/sass/meta-style.scss'), //meta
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

    css: {
        devSourcemap: true,
        url: false,
    },
})