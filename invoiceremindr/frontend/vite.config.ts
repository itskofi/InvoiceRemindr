import { fileURLToPath, URL } from 'node:url'

import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'

// https://vite.dev/config/
export default defineConfig({
  plugins: [
    vue(),
    vueDevTools(),
  ],
  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./src', import.meta.url))
    },
  },
  server: {
    host: '0.0.0.0', // Wichtig: Lauscht auf allen Interfaces, nicht nur localhost
    port: 5174, // Geändert auf 5174 da 5173 von Docker belegt ist
    strictPort: true,
    proxy: {
      '/api': {
        target: 'http://localhost:80', // Laravel Docker Container
        changeOrigin: true,
        secure: false,
        rewrite: (path) => path,
      },
      '/sample-import-template.csv': {
        target: 'http://localhost:80', // Laravel Docker Container
        changeOrigin: true,
        secure: false,
      }
    }
  }
})
