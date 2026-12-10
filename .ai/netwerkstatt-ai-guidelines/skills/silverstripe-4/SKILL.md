---
name: silverstripe-4
description: >-
  Apply Silverstripe CMS 4 compatibility, architecture, PHP, module, testing, and maintenance rules when a project
  still runs Silverstripe 4 or is being prepared for an upgrade.
---

# Silverstripe 4

Confirm the exact Silverstripe 4 minor version and PHP constraint from `composer.json` before proposing APIs or
dependencies. Keep Silverstripe 5/6-only APIs, configuration formats, PHP features, and module major versions out of
SS4 code.

Use Silverstripe 4 APIs and conventions already supported by the project's installed modules. Check third-party module
compatibility instead of assuming current releases support SS4. Preserve existing behaviour in legacy code unless a
change is explicitly in scope, and isolate compatibility work so it can be removed during the upgrade.

Use the project's Rector configuration for safe, reviewed transformations, but do not assume that a newer Rector rule
set can fully modernise SS4 code. Run Composer validation, linting, static analysis, tests, Silverstripe build, and CMS
smoke tests before and after compatibility changes. If the project still uses a legacy Rector config (`rector.yaml`
or level-based `rector.php`), propose migrating it to the modern `RectorConfig::configure()` format with
Composer-based sets (`withPhpSets()`), keeping the Silverstripe level set at `UP_TO_SS_4_x`; see
`references/rector.md`.

For an upgrade from SS4, load the relevant upgrade skill as well. Plan the migration through supported intermediate
versions where required, record module and PHP constraints, and validate configuration, templates, localisation,
permissions, files, assets, database changes, and rollback steps.

Create a module migration matrix (see `references/module-migration-matrix.md`) before changing `composer.json`.
Record each direct dependency and relevant custom
module with its current version, SS5/SS6-compatible successor and constraint, PHP requirements, migration notes, and
status. Every module must have an explicit decision: direct upgrade, intermediate release, replacement package,
maintained fork, temporary removal, or permanent removal with documented feature impact. Do not assume that a package
with a similar name is a compatible replacement; verify its Silverstripe version, PHP constraint, data/configuration
migration, maintenance status, and licence.

## Source

The upgrade-assessment and compatibility-boundary approach was selectively adapted from
[jsirish/silverstripe-skills](https://github.com/jsirish/silverstripe-skills), especially its
`silverstripe-version-upgrade` workflow. The guidance is not normative; the project's profile and installed SS4/PHP
versions take precedence.
