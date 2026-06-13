import { defineConfig } from "vite";
import path from "path";

export default defineConfig({
  root: "src",
  build: {
    outDir: path.resolve(__dirname, "../backend/wp-content/themes/zhongyi-theme/dist"),
    emptyOutDir: true,
    manifest: true,
    chunkSizeWarningLimit: 600,
    rollupOptions: {
      input: {
        main: path.resolve(__dirname, "src/js/main.js"),
      },
      output: {
        manualChunks: {
          vendor: ["lucide"],
        },
      },
    },
  },
});
