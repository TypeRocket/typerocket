import { defineConfig } from 'vite';
import { mixManifestPlugin } from './vendor/typerocket/core/lib/js/typerocket.vite.mjs';

const publicPath = 'wordpress/assets/templates';
const entries = {
    theme: 'resources/assets/js/theme.js',
    admin: 'resources/assets/js/admin.js',
};
const styles = {
    'admin/admin.css': 'resources/assets/sass/admin.css',
    'theme/theme.css': 'resources/assets/sass/theme.css',
};

// WordPress loads these entry points as classic scripts.
function classicEntry(name) {
    return {
        consumer: 'client',
        build: {
            rolldownOptions: {
                input: entries[name],
                output: {
                    format: 'iife',
                    codeSplitting: false,
                    entryFileNames: `${name}/${name}.js`,
                    assetFileNames: '[name].[ext]',
                },
            },
        },
    };
}

export default defineConfig({
    publicDir: false,
    builder: { sharedConfigBuild: true, sharedPlugins: true },
    environments: {
        client: classicEntry('theme'),
        admin: classicEntry('admin'),
    },
    build: {
        outDir: publicPath,
        emptyOutDir: false,
        manifest: false,
        sourcemap: false,
        watch: process.env.npm_lifecycle_event === 'watch-poll'
            ? { chokidar: { usePolling: true } }
            : null,
    },
    css: {
        devSourcemap: false,
    },
    plugins: [
        mixManifestPlugin({ publicPath, entries, styles }),
    ],
});
