---
name: silverstripe-module
description: >-
  Design, extract, review, or release reusable Silverstripe modules, including decisions about project code versus a
  Composer package and SS5/SS6 support.
---

# Silverstripe module development

Consider a module when functionality is reusable, has a stable boundary, or should be tested and released
independently. Keep project-specific branding, domains, credentials, and business rules in the project.

Before extraction, document the boundary and decide explicitly whether the module supports SS5, SS6, or both.
Use a namespaced PSR-4 structure, Composer metadata, configuration under `_config`, tests and fixtures, and a clear
public API. Do not copy project internals into a module.

Validate Composer constraints, CI, coding standards, static analysis, tests, installability, upgrade behaviour, and
documentation. Record the extraction decision as an ADR when it affects multiple projects.

## CI for modules (GitHub Actions)

Use the official Silverstripe module CI, not a custom workflow (see silverstripe-blog / silverstripe-menumanager):

```yaml
# .github/workflows/ci.yml
name: CI
on:
  push:
    branches: [main]
  pull_request:
  workflow_dispatch:
permissions: {}
jobs:
  ci:
    name: CI
    permissions:
      pull-requests: read
      contents: read
      actions: write
    uses: silverstripe/gha-ci/.github/workflows/ci.yml@v2
    with:
      js: false        # no frontend build in a module
      endtoend: false
      doclinting: false
```

Required composer.json pieces for that CI to work:

```json
"require-dev": {
    "silverstripe/recipe-testing": "^4",
    "phpunit/phpunit": "^11.3"
},
"config": {
    "allow-plugins": {
        "composer/installers": true,
        "silverstripe/recipe-plugin": true,
        "silverstripe/vendor-plugin": true
    }
}
```

Notes:
- `silverstripe/recipe-testing` provides the test app skeleton (incl. the `Page` class) so `vendor/bin/phpunit`
  works in a bare module repo. Do NOT add a manual `tests/Page.php` stub — that conflicts with the installer's
  Page class.
- `allow-plugins` must list every Composer plugin the dependency tree pulls in (`composer/installers`,
  `silverstripe/recipe-plugin`, `silverstripe/vendor-plugin`), otherwise `composer update` aborts in CI.
- Ship module assets that the browser loads (JS/CSS/images) from a folder listed in the module's `extra.expose`
  (path relative to the module root, e.g. `client`). Consumers get those paths exposed automatically on
  `composer install`/`update`; after changing a module's `expose` list, consumers must re-run
  `composer vendor-expose` for the new paths to resolve under `public/_resources/`.
- gha-ci builds a matrix across supported SS/PHP/DB versions from the composer constraints; a module supporting
  both SS5 and SS6 must be resolvable with `recipe-testing` on every matrix leg (recipe-testing ^4 is SS6-only —
  for SS5 legs use the matching recipe-testing major or restrict the matrix).
- `phpunit.xml.dist` bootstraps via `vendor/silverstripe/framework/tests/bootstrap.php` and points the testsuite
  at `tests/`.
- Release on Packagist: remove any `version` field from composer.json (Packagist reads git tags), tag e.g.
  `v0.1.0`, create a GitHub release, then submit the repo URL at packagist.org/packages/submit.
