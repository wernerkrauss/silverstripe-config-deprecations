---
name: web-standards
description: >-
  Analyse and improve public websites for shared web standards during development, updates, and pre-launch reviews,
  including metadata, SEO, accessibility, performance, responsive behaviour, and essential technical checks.
---

# Web standards

Use this skill for new website projects, frontend or CMS updates that affect public output, and requests such as
“Analyse dieses Projekt” before a go-live. Read the project profile and existing project rules first. Adapt checks to
the site's purpose, target browsers, locales, privacy requirements, and declared Silverstripe modules; do not assume a
particular SEO or Open Graph package. For Silverstripe templates and assets, also load `frontend`; for release or
production approval, also load `go-live`.

## Review approach

Inspect the relevant templates, layout, CMS fields, configuration, routes, assets, and dependency declarations before
making recommendations. Separate findings into blocking issues, important fixes, and follow-up improvements. For every
finding, give the affected file or URL, the observed behaviour, the user or search impact, and a practical fix. Verify
the result with the project's available browser, build, lint, accessibility, and Lighthouse or equivalent checks.

## Public page contract

Check representative pages, including the homepage, a normal content page, a detail or campaign page, a form, an error
page, and every active locale where applicable. Verify:

- unique and useful `<title>`, meta description, language attributes, headings, canonical URL, and indexability;
- Open Graph metadata (`og:title`, `og:description`, `og:url`, `og:type`, `og:image`, dimensions, and alt text) and
  suitable defaults for pages without a dedicated social image; preview sharing output on the target domain;
- other social metadata only where the project needs it, such as `twitter:card`;
- structured data only when it accurately represents visible content, with valid JSON-LD and an appropriate schema type;
- `robots.txt`, XML sitemap, redirects, 404/500 responses, HTTPS, and absolute URLs in deployed environments;
- favicon, application icons, manifest, viewport, theme metadata, and useful security headers where configured.

In Silverstripe projects, verify that metadata is editable where content owners need control, translated fields resolve
in the active locale, fallback values are intentional, and the chosen Open Graph integration (for example
`tractorcow/silverstripe-opengraph`) matches the installed Silverstripe version. Do not add a dependency when existing
templates or a project module already provide the required output.

## Accessibility and experience

Review semantic structure, keyboard operation, visible focus, colour contrast, link purpose, form labels and errors,
alternative text, captions or transcripts where needed, reduced-motion behaviour, zoom and reflow, touch targets, and
responsive layouts. Check that consent interfaces and third-party embeds remain usable with keyboard and assistive
technology.

## Performance and resilience

Check LCP, CLS, and INP contributors; image dimensions, formats, compression and loading priority; font loading;
render-blocking resources; caching and asset versioning; failed JavaScript behaviour; and mobile network conditions.
Test supported browsers and useful no-JavaScript or degraded states for navigation, forms, consent, and essential
content.

## Deliverables

For an analysis, produce a prioritised report with evidence and a concise go-live decision: ready, ready after listed
fixes, or blocked. Include the pages, locales, devices, and tools checked, and call out checks that could not be run.
For implementation work, make the smallest project-consistent change, then rerun the checks affected by that change.

