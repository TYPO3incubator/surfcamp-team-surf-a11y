const { resolve } = require('node:path');
const { defineConfig } = require('vite');

module.exports = defineConfig({
  publicDir: false,
  build: {
    manifest: true,
    emptyOutDir: true,
    outDir: resolve(__dirname, 'Resources/Public/Build'),
    rollupOptions: {
      input: {
        app: resolve(__dirname, 'Resources/Private/Vite/main.js'),
      },
    },
  },
});
