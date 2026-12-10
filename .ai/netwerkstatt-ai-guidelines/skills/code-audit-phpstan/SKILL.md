---
name: code-audit-phpstan
description: >-
  Load when the PHPStan level in a Silverstripe project should be raised (typically to level 4 or 5). Checks the
  existing config and CI, steps up one level at a time, reduces errors in a controlled way (Rector/manual), uses a
  baseline only as a transition. Sub-skill of code-audit.
---

# Raising the PHPStan level (Silverstripe)

Goal: raise the PHPStan level step by step without overwhelming the team. In Silverstripe, **level 4 or 5** is realistic — higher levels often collide with magic properties/methods (`$db`, `$has_one`, `__call`) unless suitable stubs/extensions are in place.

## Workflow

### 1. Current state

- Read `phpstan.neon` / `phpstan.neon.dist`: current `level`, `paths`, `excludePaths`, existing extensions/stubs, `treatPhpDocTypesAsCertain`.
- Does PHPStan run in CI? (`.github/workflows/`, `composer` scripts) — if not, set up the CI hook first, otherwise the raised level never runs anywhere.
- Check and configure Silverstripe-specific extensions/stubs for magic members (so higher levels don't fail on `->Title` access).
- Measure the current error count: run `vendor/bin/phpstan analyse` at the current level, then trial-run the next level and count errors.

### 2. Increase step by step

- Only one level per step (e.g. 3 → 4 → 5).
- Per step: group the error list by frequency/file. Typical Silverstripe findings at higher levels: missing type hints, mixed types from magic properties, imprecise `array` shapes, dead conditions.
- Choose a fix strategy per error class:
  - Safely mechanical: Rector rules or PHP-CS-Fixer — run first.
  - Domain-specific: fix manually (type hints, `assert()`, clearer docblocks `@var`/`@return`).
  - Not reasonably fixable (e.g. framework magic without stubs): targeted `ignoreErrors` with a comment — never blanket ignores.

### 3. Baseline only as a transition

- `phpstan-baseline.neon` is allowed, but only with a clear cleanup plan (ticket/issue, deadline). The baseline must not keep growing with every level step.
- After each fixed block: regenerate the baseline and keep the diff small.

### 4. Wrap-up

- CI green at the new level, `composer.json` script `stan` shows the new level.
- Short note in the PR/issue: new level, number of fixed errors, remaining ignores with justification.
- Note the next target level (Silverstripe: aim for level 4 or 5, then evaluate stubs/extensions before going higher).

## Silverstripe-specific notes

- Magic DB/relation properties (`$db`, `$has_one`, `$many_many`, `->RelName`) need stubs or docblocks, otherwise higher levels fail everywhere.
- Type `DataObject`/`DataList` return values consistently (`@return DataList<MyObject>`) — then levels 4–5 are well reachable.
- After Silverstripe upgrades (SS5/SS6), re-check the level — module stubs change.
