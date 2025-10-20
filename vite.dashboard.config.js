import path from "path";
import react from "@vitejs/plugin-react";
import { v4wp } from "@kucrut/vite-for-wp";

export default {
  plugins: [
    v4wp({
      input: "src/dashboard/main.jsx",
      outDir: "assets/dashboard/dist",
    }),
    react(),
  ],
  resolve: {
    alias: {
      "@": path.resolve(__dirname, "./src"),
    },
  },
  server: {
    host: "0.0.0.0",
    port: 5174,
    strictPort: true,
    cors: true,
    hmr: {
      host: "mediasync.local",
    },
  },
};
