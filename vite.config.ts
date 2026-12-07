import type {Plugin} from 'vite';
import process from 'node:process';
import laravel from 'laravel-vite-plugin';
import {bunny} from 'laravel-vite-plugin/fonts';
import {defineConfig} from 'vite';

const SERVER_NAME = process.env.SERVER_NAME;

/*
 * Material Web's gb components import their stylesheets as CSS module scripts (`with {type: 'css'}`),
 * which Vite cannot bundle. Each one ships a Lit `.cssresult.js` twin with the same default export.
 * The dev server pre-bundles dependencies outside the plugin pipeline, so the optimizer gets it too.
 */
const materialCssModules: Plugin = {
  name: 'material-web-css-modules',
  transform: {
    filter: {id: /\/material-web\/labs\/gb\//},
    handler: (code) => code.replaceAll(/from '([^']+)\.css' with \{ type: 'css' \}/g, 'from \'$1.cssresult.js\'')
  }
};

export default defineConfig({
  assetsInclude: [
    '**/*.xml'
  ],
  plugins: [
    laravel({
      input: ['resources/scss/landing.scss', 'resources/ts/landing.ts'],
      assets: ['resources/images/**'],
      refresh: true,
      fonts: [
        // Bunny serves static instances only: no width axis, so the landing's headings get weight, not stretch.
        bunny('Google Sans Flex', {
          weights: [400, 500, 600, 700, 800, 900],
          preload: [{weight: 400}, {weight: 900}]
        })
      ]
    }),
    materialCssModules
  ],
  optimizeDeps: {
    rolldownOptions: {
      plugins: [materialCssModules]
    }
  },
  // No server.https on purpose: Caddy terminates TLS on ${VITE_PORT} and proxies here in
  // plaintext. With server.https, Vite's node:http2 server never passes the WebSocket
  // Upgrade to its listener, so HMR gets a 403. See deployment/DECISIONS.md.
  server: {
    host: '127.0.0.1',
    port: Number(process.env.VITE_INTERNAL_PORT ?? 5174),
    strictPort: true,
    ws: {
      protocol: 'wss',
      host: SERVER_NAME,
      clientPort: Number(process.env.VITE_PORT ?? 5173)
    },
    watch: {
      ignored: [
        '**/storage/framework/views/**'
      ]
    }
  }
});
