import { defineConfig } from "vite";

import { createHtmlPlugin } from "vite-plugin-html";
import posthtml from "@vituum/vite-plugin-posthtml";
import tailwindcss from "tailwindcss";
import autoprefixer from "autoprefixer";

export default defineConfig({
  base: "/",
  css: {
    preprocessorOptions: {
      scss: {},
    },
  },
  build: {
    assetsDir: "assets",
    filenameHashing: false,
    cssCodeSplit: false,
    rollupOptions: {
      output: {
        entryFileNames: `assets/[name].js`,
        chunkFileNames: `assets/[name].js`,
        assetFileNames: `assets/[name].[ext]`,
      },
    },
  },
  plugins: [
    posthtml(),
    createHtmlPlugin({
      minify: false,
      pages: [
        {
          filename: "index.html",
          template: "index.html",
        },
        {
          filename: "home.html",
          template: "home.html",
        },
        {
          filename: "login.html",
          template: "login.html",
        },
        {
          filename: "test.html",
          template: "test.html",
        },
        {
          filename: "category.html",
          template: "category.html",
        },
      ],
    }),
  ],
});