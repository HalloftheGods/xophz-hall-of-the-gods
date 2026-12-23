# Xophz Hall of the Gods (WordPress Child Theme)

WordPress child theme of `xophz-magic-hat` that delivers the Hall of the Gods 3-column tactical HUD app mode, PWA icons, and branding.

## Architecture (Pattern A)

- **Parent theme (`xophz-magic-hat`):** Provides Classic theme fallback, SSR `app-shell.php`, REST resolver, and SW/manifest endpoints.
- **Child theme (`xophz-hall-of-the-gods`):** Ships only PHP hooks, PWA icons (`assets/icons/`), and the compiled SPA bundle (`assets/app/`).
- **Frontend source (`apps/hall-of-the-gods`):** Vite + Vue 3 SPA in the monorepo consuming `@compass/site-runtime`, `@compass/forum`, and `@compass/sun`. Builds into `wp-content/themes/xophz-hall-of-the-gods/assets/app/`.

## Build

From the monorepo root:

```bash
pnpm --filter @compass/hall-of-the-gods build
```
