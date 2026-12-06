# گلگون (Golgun) — Persian WooCommerce skincare store

Custom WordPress theme for **golgun.com**: Persian, right-to-left, WooCommerce, built from the approved "Sève" shop design.

- `theme/golgun/` — the WordPress theme (classic PHP templates, no page builder)
  - `front-page.php`, `parts/` (shop, product, about, FAQ, contact, journal, categories)
  - `woocommerce/` — cart, checkout and account templates in the design's layout
  - `inc/` — helpers, ingredient data model (per-product ingredients with percentages), avoid-list matching, forms
  - `assets/css`, `assets/js`, `assets/img`, `assets/fonts` — Estedad (FD variable, SIL OFL) is the only typeface
  - `setup/seed.php`, `setup/posts-data.php` — run once to create products, pages and journal posts
- `deploy/` — installer template and deploy notes (no secrets)

## Requirements
PHP 8.1+, WordPress 6.4+ (fa_IR), WooCommerce.

## Prices
Product prices and discounts in `setup/seed.php` follow the approved design and must not be changed without the owner's approval.

## Not in this repo
Design source files, credentials, the local test site and database, deploy packages.
