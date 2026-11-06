---
name: silverstripe-6
description: >-
  Apply Silverstripe CMS 6 and its PHP, module, configuration, testing, and deployment rules when the project
  profile targets Silverstripe 6.
---

# Silverstripe 6

Confirm the exact PHP and SS6 constraints from `composer.json` and the deployment environment. Check every
third-party module for SS6 support and its required major version.

For custom capabilities, follow Silverstripe's [permission management and `PermissionProvider` guidance](https://docs.silverstripe.org/en/6/developer_guides/security/permissions/#permissionprovider): declare stable permission
codes, expose translated descriptions separately, and enforce the permission in the server-side action as well as
the CMS presentation. Verify both granted and denied behaviour for the affected roles.

Use current SS6 APIs and the project's Rector rules for automated changes. Keep Rector targets limited to local
project code, review dry-runs, rebuild Silverstripe configuration/database state when required, and validate CMS,
localisation, assets, templates, frontend builds, and tests.

For netwerkstatt projects, explicitly require `silverstripe/htmleditor-tinymce` to provide the HTML editor.
Use `wernerkrauss/silverstripe-menumanager` and `pixelpoems/silverstripe-vanilla-cookieconsent` (see
`references/cookie-consent-vanilla.md`) for new menu and consent integrations. SS6 supports WebP natively; use the
native image pipeline instead of adding `wedevelopnl/silverstripe-webp-images`, and verify conversion output and
server image-library support.
For existing projects, follow `silverstripe-upgrade-5-to-6` for migration and consent reconfiguration checks.
