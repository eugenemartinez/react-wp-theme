import { defineConfig } from 'vite'
import path from 'path'
import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
  base: './', // keep relative paths
  plugins: [
    react(),
    tailwindcss(),
  ],
  resolve: {
    alias: {
      '@': path.resolve(__dirname, './src'), // @ → src
    },
  },
  build: {
    outDir: 'dist',       // Output folder for WordPress theme
    manifest: true,       // Generates manifest.json
  },
})