# LOO2 Theme

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759B?logo=wordpress&logoColor=white)](https://wordpress.org/)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-Ready-96588A?logo=woocommerce&logoColor=white)](https://woocommerce.com/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-38B2AC?logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![RTL Ready](https://img.shields.io/badge/RTL-Ready-success)](#key-features)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

**LOO2 Theme — Custom Arabic RTL WordPress/WooCommerce Theme for Digital Products**

LOO2 is a custom WordPress theme for an Arabic digital-products storefront. It combines WooCommerce template overrides, RTL-first UX, Tailwind CSS, and focused integrations for games, gift cards, subscriptions, and software.

## Overview

This repository is a portfolio-ready theme and integration layer, not a standalone application. It provides the storefront presentation and WordPress-side behavior while relying on WordPress, WooCommerce, and optional plugins for the complete runtime.

## Key Features

- Arabic RTL layout with responsive desktop and mobile navigation
- Dark/light mode with persistent user preference
- Custom WooCommerce overrides for shop, product, cart, checkout, and account pages
- Product cards, variations, galleries, regional compatibility, and system requirements
- AJAX product search with transient caching
- Homepage sliders, banners, category/platform explorers, and recently viewed products
- Newsletter subscriber table with admin listing and CSV export
- G2A platform/region meta synchronization into WooCommerce attributes
- Optional ACF fields, Nextend Social Login, and Filter Everything integrations

## Requirements & External Dependencies

- WordPress 6.0+
- PHP 7.4+
- WooCommerce
- Node.js/npm for rebuilding Tailwind CSS and JavaScript

Optional integrations:

- Advanced Custom Fields (ACF)
- Nextend Social Login
- Filter Everything
- External G2A key table/plugin providing `G2A_Key_Table` and `g2a_digital_keys`

The repository does not include payment keys, G2A API credentials, WordPress database credentials, or production customer data.

## Local Preview Guide

### LocalWP

1. Install [LocalWP](https://localwp.com/) and create a WordPress site.
2. Copy this repository to `wp-content/themes/loo2-theme`.
3. Activate **LOO2** under Appearance → Themes.
4. Install and activate WooCommerce.
5. Add optional plugins only when testing their related features.

### `wp-env` with Docker

1. Install Docker and Node.js.
2. Install `@wordpress/env` or use `npx @wordpress/env`.
3. Mount this repository at `wp-content/themes/loo2-theme` in your `wp-env` workspace.
4. Start the environment, activate WooCommerce, and activate the theme.

GitHub Pages cannot run PHP or WordPress, so it cannot host a live preview of this theme.

## Project Structure

```text
loo2-theme/
├── inc/                   Theme setup, WooCommerce hooks, AJAX search, newsletter, G2A sync
├── template-parts/        Header, footer, product cards, login modal, homepage sections
├── woocommerce/           Shop, product, cart, checkout, and account template overrides
├── assets/                Images, payment icons, and source CSS
├── js/                    Theme JavaScript and bundled output
├── functions.php          Theme entry point and module loading
├── style.css              Compiled theme stylesheet and WordPress theme header
├── assets/css/app.css     Tailwind source stylesheet
├── tailwind.config.js     Tailwind theme configuration
└── package.json           CSS/JS build commands
```

## Build Commands

```bash
npm ci
npm run build
npm run build:js
```

## Limitations / Disclaimer

- This is a theme/integration portfolio project, not a complete hosted storefront.
- Payment gateways, G2A APIs, and key-delivery services require separate configuration and credentials.
- `screenshot.png` is currently a placeholder and should be replaced with a real 1200×900 theme preview.
- Production URLs, contact details, and social links are represented by placeholders in this public repository.

## License

Licensed under the [MIT License](LICENSE).
