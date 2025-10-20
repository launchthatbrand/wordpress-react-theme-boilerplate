import path from "path";
import react from "@vitejs/plugin-react";
import { v4wp } from "@kucrut/vite-for-wp";

export default {
  plugins: [
    v4wp({
      input: "src/public/main.jsx",
      outDir: "assets/public/dist",
    }),
    react(),
  ],
  resolve: {
    alias: {
      "@": path.resolve(__dirname, "./src"),
    },
  },
  build: {
    rollupOptions: {
      output: {
        manualChunks: {
          vendor: ["react", "react-dom"],
        },
      },
    },
  },
  server: {
    host: "0.0.0.0",
    cors: true,
    hmr: {
      host: "mediasync.local",
      protocol: "ws",
    },
  },
};
