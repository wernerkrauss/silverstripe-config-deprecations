# Rector configuration

Shared guidance for Rector setup and configuration in netwerkstatt Silverstripe projects. Run Rector through the
project profile's configured command (e.g. `ddev rector`), always as a reviewed dry-run on local project code
only, and inspect the diff before applying.

## Modern config format

Legacy projects often still use `rector.yaml` or a level-based `rector.php` (`withPhpLevel()`,
`withConfiguredRule()`, hand-picked `withRules()`). When working in a legacy project, propose migrating the config
to the current format: a `rector.php` returning `RectorConfig::configure()`:

```php
<?php

declare(strict_types=1);

use Netwerkstatt\SilverstripeRector\Set\SilverstripeLevelSetList;
use Netwerkstatt\SilverstripeRector\Set\SilverstripeSetList;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([__DIR__ . '/app'])
    ->withPhpSets() // reads the target PHP version from composer.json
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        typeDeclarations: true,
    )
    ->withSets([
        SilverstripeSetList::CODE_STYLE,
        SilverstripeLevelSetList::UP_TO_SS_6_0,
    ]);
```

Prefer Composer-based sets over manual rule lists:

- `->withPhpSets()` derives the PHP target from the `php` constraint in `composer.json`, so Rector never applies
  rules ahead of the project's runtime. Keep it once the level-based config is migrated.
- `->withPreparedSets(...)` and `->withSets([...])` use maintained set lists instead of individual rules.

## Match the Silverstripe set to the project version

- Read the installed CMS version from `composer.json` (`silverstripe/cms` or `silverstripe/recipe-cms`) and select
  the matching `SilverstripeLevelSetList::UP_TO_SS_x_y` constant (e.g. `UP_TO_SS_5_0` on an SS5 project,
  `UP_TO_SS_6_0` on SS6). The level sets are cumulative up to that CMS version.
- Do not enable a level set for a newer CMS major than the project runs: SS6 sets do not fully modernise SS4/SS5
  code and may introduce API shapes the installed CMS does not provide.
- During a major upgrade, point the level set at the **target** version and run it as a reviewed dry-run limited to
  local code; keep the diff review mandatory.

## Exception: backwards-compatible modules

Separate modules that must stay backwards compatible across multiple CMS major versions are exempt from the app's
target-version level set. For those modules:

- keep the Rector config at the **lowest supported** CMS major, or use only `SilverstripeSetList` sets that are safe
  across all supported versions (e.g. code-style sets);
- never enable `UP_TO_SS_*` beyond the lowest supported major in a shared module.

## Related

- `skills/silverstripe-quality/SKILL.md` — when and how often to run Rector in the quality workflow.
- `skills/silverstripe-version-upgrade/SKILL.md` — Rector in major-version upgrades.
- `references/silverstripe-update-registry.md` — record Rector gaps per package transition.
- Upstream: [wernerkrauss/silverstripe-rector](https://github.com/wernerkrauss/silverstripe-rector),
  [Rector documentation](https://getrector.com/documentation).
