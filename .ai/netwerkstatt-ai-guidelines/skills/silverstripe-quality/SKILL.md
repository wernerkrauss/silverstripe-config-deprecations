---
name: silverstripe-quality
description: >-
  Select and run Silverstripe quality checks, including linting, PHPStan, Rector, PHPUnit, Composer validation, and
  frontend builds.
---

# Quality workflow

Read the project profile and use its commands. Typical checks include Composer validation, linting, static analysis,
Rector dry-run, PHPUnit, Silverstripe build, and the frontend production build.

## Required dev tools in DDEV projects

Every Silverstripe project that uses DDEV with the `ddev-silverstripe-tools` add-on should carry these dev-only
Composer dependencies:

- `rector/swiss-knife` — provides `vendor/bin/swiss-knife`, which `ddev check-outdated-dependencies` (and therefore
  `ddev ci`) runs. If that command does not work because the binary is missing, install it with
  `ddev composer require --dev rector/swiss-knife`.
- `pstaender/ssshell` — provides the Silverstripe-aware REPL behind `ddev tinker`. If `ddev tinker` is unavailable,
  install it with `ddev composer require --dev pstaender/ssshell`.

Before adding temporary test or diagnostic code, use the project's Silverstripe-aware REPL (`ddev tinker` when it is
backed by `pstaender/ssshell`) for a focused read-only check of API availability, return values, query results, or
configuration. Treat the result as a hypothesis check, not as a substitute for PHPUnit, static analysis, or the
configured build and quality workflow. Keep any REPL session data-safe and limited to development data.

Run Rector immediately after generating or substantially changing PHP code, especially when using Silverstripe APIs
or upgrading legacy code. Run it again after follow-up changes and before the final quality checks; frequent Rector
runs are preferred because generated code may use an API shape that Rector can modernise automatically. Use the
project profile's Rector command and configuration, and inspect the resulting diff before continuing. For the Rector
configuration itself (modern `RectorConfig::configure()` format, Composer-based PHP sets, matching the Silverstripe
set to the project version), see `references/rector.md`.

Fix root causes before changing baselines or suppressing findings. Do not run automated fixers on vendor or generated
artifacts. Report pre-existing failures separately from regressions.

If the same failure or implementation problem recurs across multiple attempts, or changes begin to undo and recreate
one another, stop iterating and ask the user to review the situation before making further changes.

## IDEAnnotator (silverleague/ideannotator)

When a project uses `silverleague/ideannotator` for IDE-friendly DataObject docblocks:

- Install it as a dev-only dependency and activate it only in the `dev` environment
  (`Only: environment: 'dev'` in `app/_config/ideannotator.yml`). The module hooks into `dev/build` itself, so
  docblocks regenerate automatically on every build in dev; it must never be active in production. Commit the
  generated annotations together with the model change.
- `enabled_modules` matching uses `Module::getName()`: for module directories with their own `composer.json` that is
  the composer package name, not the directory path. Directory names only work for code without a composer.json
  (such as `app`). A wrong entry silently annotates nothing.
- Keep the setup collision-free with Rector and PHPStan, and re-run the full quality workflow after every
  `dev/build`:
  - Rector: `->withImportNames(removeUnusedImports: false)` so it does not strip imports that are only used in
    generated docblocks.
  - PHPStan: `reportUnmatchedIgnoredErrors: false` plus ignoreErrors for the annotator's `has_many` tags —
    ideannotator hardcodes `DataList<T>` while silverstan prefers `HasManyList<T>`.
- Write PHPDoc class tags (`@extends`, `@property`, `@mixin`) with fully qualified class names including the leading
  backslash (e.g. `@extends \SilverStripe\Core\Extension<\PageController>`). IDEAnnotator rewrites short names on
  `dev/build` and prefixes a backslash to them, which PHPStan then cannot resolve. Short names are only safe with a
  matching `use` import in the file; otherwise PHPStan reports `class.notFound`. Verify with PHPStan after `dev/build`.
- Workflow after model changes: `ddev sake dev/build` (regenerate docblocks) → Rector → quality checks green → commit
  annotations with the model change.
