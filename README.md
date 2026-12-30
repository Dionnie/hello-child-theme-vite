# Hello Child Theme + Vite (WordPress)

A custom **Hello Elementor** child theme bridged with **Vite 7, Sass, React (SWC), and BrowserSync** — bringing modern frontend tooling and live reload into WordPress and WooCommerce theme development.

---

## Overview (For Non-Technical Reviewers)

Many production business and e-commerce sites run on WordPress + Elementor + WooCommerce, where custom styling and scripts are often pasted into messy theme editors. This starter theme lets developers write clean, modular styles and interactive components using modern build tools, producing faster, smaller assets for visitors and much safer maintenance for teams.

---

## Technical Highlights

- **Vite 7 + Laravel Vite Plugin:** Fast HMR in development and fingerprinted, minified production bundles in `public/`.
- **Modern Styling & UI:** Sass (`sass`) preprocessing, `@vitejs/plugin-react-swc` for lightweight interactive widgets, and `flatpickr` date/time UI support.
- **PHP Template Live Reload:** `vite-plugin-browser-sync` refreshes the browser automatically when PHP templates (`functions.php`, `header.php`, `includes/`, `woocommerce/`) change.
- **WooCommerce Ready:** Dedicated `woocommerce/` template override structure.

---

## Local Setup

1. Place this theme in `wp-content/themes/hello-child-theme-vite` (with the parent `hello-elementor` theme installed).
2. Install dependencies and run Vite:
```bash
npm install

# Development with HMR + BrowserSync
npm run dev

# Production build
npm run build
```
3. Activate the child theme in **WordPress Admin → Appearance → Themes**.
