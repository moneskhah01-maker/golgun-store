# Deploy notes

Host: cPanel shared hosting (no SSH, no Node). WordPress + WooCommerce + the `golgun` theme.

- `installer.tpl.php` — one-time setup script template (activates WooCommerce + theme, runs `theme/golgun/setup/seed.php`, deletes itself). Replace `__TOKEN__` with a random token before use.
- `render.js` — renders the installer from a local, git-ignored `deploy/secrets.json` (`{"token": "..."}`).
- Updates: zip only the changed theme files, upload with cPanel File Manager into `wp-content/themes/`, extract, and bump `GG_VER` in `theme/golgun/functions.php` to bust caches.
- Passwords, DB credentials and `wp-config.php` are never stored in this repository.
