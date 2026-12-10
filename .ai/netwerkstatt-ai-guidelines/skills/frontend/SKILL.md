---
name: frontend
description: >-
  Select and apply the project's frontend workflow for Silverstripe themes using Vite, Webpack, or another declared
  bundler, along with Core Web Vitals, template performance, and accessibility standards.
---

# Silverstripe frontend

Read the project profile for the theme path and bundler. Do not assume Vite, Webpack, Tailwind, or PostCSS from a
generic Silverstripe project.

Keep Silverstripe templates, theme assets, JavaScript modules, styles, and generated output aligned with the chosen
build process. Test development/HMR and production builds separately. Preserve existing frontend behaviour during a
CMS upgrade unless visual or frontend migration work is explicitly in scope.

## Vite setup for SS6 themes (reference: hp-netwerkstatt, hp-sunflowers)

- Backend: `atwx/silverstripe-vitehelper` (`^1.5`+); manifest path in `app/_config/theme.yml`
  (`Atwx\ViteHelper\Helper\ViteHelper: manifest_path: "/themes/<theme>/dist/.vite/manifest.json"`).
  Templates use `$ViteClient.RAW`, `$Vite('src/css/app.css')`, `$Vite('src/javascript/index.js')`.
- `themes/<theme>/dist` must be listed in composer.json `expose`; run `composer vendor-expose` after changes so
  `public/_resources/themes/<theme>/dist/...` resolves (CI/Deployer do this automatically).
- General rule: whenever a **new** public asset path is added to composer.json `extra.expose` — e.g. a new built
  JS/CSS output folder like `dist`, a new `client` folder, or a module asset dir — run `composer vendor-expose`
  (or any `composer install`/`update`, which triggers it via the vendor-plugin) so the path resolves under
  `public/_resources/`. The generated `public/_resources` directory is never committed.
- `vite.config.mjs` in the theme root: `build.outDir: './dist'`, `manifest: true`, inputs for js + css,
  `server.host: '0.0.0.0'`, `port: 5173`, `strictPort`, HMR via `wss` on `<project>.ddev.site:5173`,
  `cors.origin` regex allowing `*.ddev.site`, plus a watcher plugin that sends `full-reload` on `.ss` changes
  (Silverstripe templates are not in the module graph).
- **DDEV must expose the Vite port**, otherwise `https://<project>.ddev.site:5173` hits the Silverstripe webserver
  and the browser fails with `text/html` MIME errors, CORS errors and `NS_ERROR_CORRUPTED_CONTENT`:
  ```yaml
  # .ddev/config.yaml
  web_extra_exposed_ports:
    - name: vite
      container_port: 5173
      http_port: 5172
      https_port: 5173
  ```
  then `ddev restart` and restart `yarn dev` in the theme (the restart kills the dev server).
- Pin yarn: `"packageManager": "yarn@1.22.22"` in the theme package.json + `constraints.yarn: "1.22.22"` in
  `renovate.json` (keeps Renovate on yarn 1.x in sync with DDEV corepack).
- Deploy via the central `reusable-silverstripe-vite-deploy.yml` (CI builds the frontend into an artifact,
  deploy ships it); add `theme_directory: themes/<theme>` and `frontend_artifact_name` to the CI/deploy jobs.
- **Tailwind 4** is CSS-first: `@import "tailwindcss";` + `@plugin "@tailwindcss/typography";` etc. in
  `src/css/app.css`, theme tokens in `@theme { --color-…: …; --font-…: …; }`, no `tailwind.config.js`.
  `.ss` templates are not auto-detected — add `@source "../../templates/**/*.ss";` (and app templates);
  classes added only at runtime (e.g. via PHP `addHolderClass()`) need `@source inline("{w-full,px-3,sm:w-1/2}")`.
  Do not use webpack-style `~pkg` CSS imports under Vite — import the package path directly.

## Accessibility and semantic HTML

Build accessible, semantic HTML with keyboard support, visible focus states, usable form feedback, and sufficient
colour contrast. Check responsive layouts, supported browsers, image dimensions/compression, and modern image formats
where the project's browser and image pipeline support them. Do not treat client-side validation as a replacement for
server-side validation.

Design frontend forms with visible, translated labels, concise descriptions, and placeholders only for format examples
or optional hints; placeholders must never replace labels. Associate labels, descriptions, and errors with their fields,
preserve entered values after validation errors, provide clear required/optional states, and keep error messages next to
the affected fields. Match the project's i18n mechanism for all user-facing form text.

Load `silverstripe-i18n` ([`skills/silverstripe-i18n/SKILL.md`](../silverstripe-i18n/SKILL.md)) when frontend templates
or JavaScript contain user-facing text. Use Silverstripe template
translation tags such as `<%t %>` for text rendered by `.ss` templates. For JavaScript, follow the shared skill's
`ss.i18n._t()` and `ss.i18n.inject()` guidance, including loading locale dictionaries through the project's asset
pipeline and checking the active-locale fallback.

## Performance, Core Web Vitals & Template Best Practices

When authoring, reviewing, or optimising HTML and Silverstripe templates:

- **Layout Stability (CLS)**:
  - Always provide explicit `width` and `height` attributes (or CSS `aspect-ratio`) on `<img>`, `<svg>`, and `<iframe>` elements to prevent Cumulative Layout Shift (CLS).
- **Image Loading Strategy & Core Web Vitals (LCP)**:
  - **Below-the-fold media**: Use `loading="lazy"` and `decoding="async"`.
  - **Above-the-fold / Hero / LCP images**: Do NOT lazy-load elements that can trigger the Largest Contentful Paint (LCP). Use `loading="eager"` (or omit `loading="lazy"`) and set `fetchpriority="high"`.
  - **Silverstripe Image methods (SS5+)**:
    - Below-the-fold: Silverstripe default lazy loading with `$Image.ScaleWidth(800).setAttribute('decoding', 'async')`.
    - Above-the-fold / LCP: Disable lazy loading and set priority:
      `$Image.ScaleWidth(1200).LazyLoad(false).setAttribute('fetchpriority', 'high').setAttribute('decoding', 'async')`.
    - Manual `<img>` / `<picture>` markup: Always set explicit dimensions (e.g. `width="$Image.ScaleWidth(800).Width"` and `height="$Image.ScaleWidth(800).Height"`), `alt`, `loading`, and `decoding`.
- **Embedded Content & Iframes**:
  - Always add a descriptive `title` attribute to all `<iframe>` elements for screen readers and WCAG compliance.
  - Set `loading="lazy"` on embedded media (videos, maps, third-party embeds) unless above-the-fold.
- **Script & Asset Delivery**:
  - Load non-critical scripts asynchronously or deferred (`defer`, `async`, or module loading via the theme bundler).
  - Avoid render-blocking stylesheets or scripts in critical rendering paths.
  - For third-party tracking, analytics, and embeds, integrate conditional script/iframe blocking conforming to `pixelpoems/silverstripe-vanilla-cookieconsent` (see `references/cookie-consent-vanilla.md`).
- **Template Review & Analysis Workflow**:
  - When analyzing or reviewing template code, systematically evaluate semantic HTML, accessibility (ARIA roles, keyboard navigation, contrast, alt attributes, form labels, iframe titles), and Core Web Vitals metrics (LCP, CLS).
  - Provide concrete optimization recommendations with before/after code examples.
