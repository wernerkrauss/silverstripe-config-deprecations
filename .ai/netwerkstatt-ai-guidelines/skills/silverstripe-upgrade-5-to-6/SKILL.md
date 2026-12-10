---
name: silverstripe-upgrade-5-to-6
description: >-
  Plan and execute a controlled Silverstripe 5 to 6 upgrade, including dependency analysis, Rector,
  data/configuration migration, frontend validation, testing, and rollback planning.
---

# Silverstripe 5 to 6 upgrade

Load `silverstripe-version-upgrade` for the shared major-upgrade workflow, then apply the SS5-to-SS6 specifics below.

Treat the upgrade as a migration project. First record the current branch, working tree, PHP/Silverstripe/module
versions, database/assets backup status, smoke-test baseline, and known failures.

Create a dependency migration matrix (see `references/module-migration-matrix.md`) before changing Composer. For every
direct dependency and relevant custom module,
record the current version, SS6-compatible successor and constraint, PHP requirements, migration notes, and status.
Each entry must explicitly choose a direct upgrade, intermediate release, replacement package, maintained fork,
temporary removal, or permanent removal with documented feature impact. Check compatibility, data/configuration
migration, maintenance status, and licence instead of assuming that a similarly named package is a replacement. Use
Composer for vendor changes and never edit vendor manually.

Run Rector as a reviewed dry-run limited to local code. Manually inspect YAML, templates, database migrations,
Fluent/i18n, permissions, files/images, CMS fields, and custom modules. Run database builds on a restorable copy.

If the project uses a frontend bundler, treat the bundler migration as a separate track. Preserve existing behaviour
unless a frontend migration is explicitly in scope. Validate development and production builds. For a Webpack theme,
the confirmed convention is to migrate to Vite with `atwx/silverstripe-vitehelper` as a separate track after the SS6
backend upgrade, preserving the public design and the Tailwind major version; see
`references/silverstripe-update-registry.md`.

The upgrade is not complete until Composer, Silverstripe build, tests, static analysis, frontend build, CMS smoke
tests, multilingual content, assets, consent/tracking, and rollback steps have been checked.

## Required editor and preferred module transitions

- Explicitly require `silverstripe/htmleditor-tinymce` for the HTML editor in netwerkstatt SS6 projects.
  The editor is a separate module in SS6; upgrading the CMS recipe alone does not preserve TinyMCE.
  Verify rich-text fields, editor configuration, allowed HTML and saved content.
- For new projects, use `wernerkrauss/silverstripe-menumanager` instead of `gorriecoe/silverstripe-menu`.
  For upgrades, prefer this replacement and the module's update task. The known task identifier is
  `tasks:gorriecoe-to-linkfield-migration-task`; confirm it exists in the selected release and inspect its scope
  before running it on a restorable copy. Record output and compare menus, links, ordering, translations,
  permissions and header/footer rendering. Task success must be demonstrated for the current project.
- For new projects, use `pixelpoems/silverstripe-vanilla-cookieconsent` instead of the legacy lerni consent module
  (the package in existing projects may be `lerni/klaro-cookie-consent`, informally called `lerni/cookieconsent`).
  For upgrades, replace the legacy integration and configure cookies/consent anew according to
  `references/cookie-consent-vanilla.md`: categories, services, cookie definitions, translations, policy links,
  scripts, embeds and the preferences trigger. Do not assume legacy configuration or stored consent is transferable.
  Include this work and acceptance/rejection/revocation checks in the project's go-live checklist before release.
- SS6 supports WebP natively. Replace `wedevelopnl/silverstripe-webp-images` with the native image pipeline,
  using `Convert('webp')` where explicit conversion is required. Native support does not automatically convert
  all output. Review old extension configuration and template/PHP calls, and verify image-library WebP support,
  generated variants, image URLs, crops and focal points before removing the package.

These are project-owner conventions confirmed on 2026-09-25, not runtime migration results. Verify exact package
versions and task behaviour against each project. See `references/silverstripe-update-registry.md` for known task
leads and `references/go-live-checklist.md` for release checks.
