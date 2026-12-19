# LOO2 Theme

**LOO2 Theme — Custom Arabic RTL WordPress/WooCommerce Theme for Digital Products**

LOO2 is a portfolio-ready WordPress theme for an Arabic digital-products store. It provides a custom RTL storefront for games, gift cards, subscriptions, and software, with WooCommerce templates and integrations designed around a dark, responsive interface.

## Key Features

- Arabic RTL layout with responsive desktop and mobile navigation
- Dark/light mode and Tailwind-based component styling
- Custom WooCommerce overrides for shop, product, cart, checkout, and account pages
- Product cards, product variations, galleries, region compatibility, and system requirements
- AJAX product search with transient caching
- Homepage sliders, banners, category/platform explorers, and recently viewed products
- Newsletter subscriber table with admin listing and CSV export
- G2A platform/region meta synchronization into WooCommerce attributes
- Optional ACF fields, Nextend Social Login, and Filter Everything integrations

## Requirements & External Dependencies

This repository is a **WordPress theme plus integrations**, not a standalone PHP application.

- WordPress 6.0+
- PHP 7.4+
- WooCommerce
- Node.js/npm for rebuilding Tailwind CSS and JavaScript

Optional integrations:

- Advanced Custom Fields (ACF)
- Nextend Social Login
- Filter Everything
- An external G2A key table/plugin that provides `G2A_Key_Table` and the `g2a_digital_keys` table

The repository does not include payment keys, G2A API credentials, WordPress database credentials, or production customer data.

## Local Preview

Use either of these free local-development approaches:

### LocalWP

1. Install [LocalWP](https://localwp.com/) and create a new WordPress site.
2. Copy this repository into `wp-content/themes/loo2-theme`.
3. Activate **LOO2** in WordPress Appearance → Themes.
4. Install and activate WooCommerce.
5. Add optional plugins only when testing their related features.

### wp-env with Docker

1. Install Docker and Node.js.
2. Install `@wordpress/env` globally or use `npx @wordpress/env`.
3. Add this theme to a WordPress `wp-env` workspace and mount it at `wp-content/themes/loo2-theme`.
4. Start the environment and activate WooCommerce and the theme.

GitHub Pages cannot run PHP or WordPress, so it cannot host a live preview of this theme.

## Project Structure

```text
loo2-theme/
├── inc/                   Theme setup, WooCommerce hooks, AJAX search, newsletter, G2A sync
├── template-parts/        Reusable header, footer, product cards, login modal, homepage sections
├── woocommerce/           Custom WooCommerce templates for shop, product, cart, checkout, account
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

## Disclaimer & Limitations

- This is a theme/integration portfolio project, not a complete hosted storefront.
- Real payment gateways, G2A APIs, and key-delivery services require separate configuration and credentials.
- `screenshot.png` is currently a placeholder and should be replaced with a real 1200×900 theme preview before release.
- Production URLs, contact details, and social links are intentionally represented by placeholders in this public repository.

## License

This project is licensed under the [MIT License](LICENSE).
