import type { Config } from "tailwindcss";

export default {
  content: ["./index.html", "./src/**/*.{vue,js,ts,jsx,tsx}"],
  theme: {
    extend: {
      fontFamily: {
        sans: [
          "Kedebideri-reguler",
          "Inter-reguler",
          "ui-sans-serif",
          "system-ui",
        ],
      },
    },
  },
  plugins: [],
} satisfies Config;
