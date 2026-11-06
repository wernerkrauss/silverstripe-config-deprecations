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
