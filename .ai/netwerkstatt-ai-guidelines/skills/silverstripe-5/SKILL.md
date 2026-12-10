---
name: silverstripe-5
description: >-
  Apply Silverstripe CMS 5 and its PHP/module compatibility rules when the project profile targets Silverstripe 5.
---

# Silverstripe 5

Confirm the project's exact SS5 minor version and PHP constraint from `composer.json` before proposing APIs or
dependencies. Verify third-party module compatibility instead of assuming SS6 versions work on SS5.

Keep SS6-only APIs, PHP features, and module major versions out of SS5 code. Use the project's supported Rector,
PHPStan, PHPUnit, and DDEV commands. Keep the Rector Silverstripe level set at the SS5 target (e.g.
`UP_TO_SS_5_x`); if the config is still legacy (`rector.yaml` or level-based), propose migrating it to the modern
`RectorConfig::configure()` format with Composer-based sets — see `references/rector.md`. For an SS5-to-SS6
migration, load `silverstripe-upgrade-5-to-6`.
