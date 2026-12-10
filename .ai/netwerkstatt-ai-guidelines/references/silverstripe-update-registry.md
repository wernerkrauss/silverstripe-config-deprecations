# Silverstripe update registry

This is shared, cross-project knowledge for recurring Silverstripe, PHP, and module updates. Search the relevant
upgrade section before researching a change from scratch. Entries are reusable starting points, not compatibility
guarantees: verify them against the target project's installed versions, Composer constraints, release notes,
configuration, data, and tests.

Do not store client names, credentials, private URLs, or other project-confidential details here. Record reusable
technical knowledge only. Add evidence and the last verification date whenever an entry is created or materially
changed.

## SS4 → SS5

No verified project-specific entries have been added yet. Add package transitions, replacement decisions, migration
tasks, data/SQL notes, and Rector gaps here as they are encountered.

| Package / change | From | To | Decision or migration | Tasks / data / possible SQL | Rector status | Evidence / last verified |
|---|---|---|---|---|---|---|
| `vendor/package` | SS4 / `x.y` | SS5 / `x.y` | upgrade / replacement / removal | task, data check, or verified SQL; otherwise `none identified` | existing rule / requested / not applicable | URL, issue, test; `YYYY-MM-DD` |

## SS5 → SS6

The entries below were extracted from the Camping Hallstatt SS6 upgrade plan and migration notes. They are useful
cross-project leads and must be rechecked before use in another project.

### Confirmed project-owner conventions (2026-09-25)

Require `silverstripe/htmleditor-tinymce` explicitly for the HTML editor in SS6. For new projects, prefer
`wernerkrauss/silverstripe-menumanager` over `gorriecoe/silverstripe-menu`, and
`pixelpoems/silverstripe-vanilla-cookieconsent` over lerni/Klaro. For upgrades, use the menu update task after
checking the selected release and verifying migration on a data copy. Cookie/consent configuration must be
recreated and checked in the go-live checklist; it is not an automatic configuration migration.
SS6 provides native WebP support; replace the old WebP module with native conversion and verify rendered output.
These decisions are confirmed by the project owner; the task names/version constraints below remain implementation
leads, not newly verified migration results.

### Package transitions and replacements

| Package / change | From | To | Decision or migration | Tasks / data / possible SQL | Rector status | Evidence / last verified |
|---|---|---|---|---|---|---|
| `silverstripe/recipe-cms` | `^5.1` | `^6.0` | direct major upgrade | run Composer update and build; inspect schema changes | not applicable | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `silverstripe/login-forms` | `^5` | `^6.0` | direct major upgrade | verify login and CMS authentication flows | not applicable | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `dnadesign/silverstripe-elemental` | `^5` | `^6.0` | direct major upgrade | build; verify all Elemental blocks and relations | inspect manually | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `tractorcow/silverstripe-fluent` | `^7.0` | `^8.0` | direct major upgrade | verify locales, draft/live content, translations, and config | inspect manually | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `symbiote/silverstripe-gridfieldextensions` | `4.x-dev as 4.1` | `^5.0` | replace development alias with release | test affected GridFields and CMS editing | not applicable | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `jonom/focuspoint` | `^5` | `^6.0` | direct major upgrade; `dev-master` may be needed temporarily | verify image focus data and generated variants | inspect manually | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `wernerkrauss/silverstripe-menumanager` | `gorriecoe/silverstripe-menu` | `dev-main` | replacement module | run `tasks:gorriecoe-to-linkfield-migration-task`; rebuild and manually recreate/verify footer menu | not applicable | Camping Hallstatt `SS6-Migration.md`; `YYYY-MM-DD` |
| `dynamic/silverstripe-elemental-promos` | `^4` | `^6.0` | compatibility upgrade | verify promo blocks and content migration | inspect manually | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `purplespider/silverstripe-basic-gallery-extension` | `^4` | `^5.0` | compatibility upgrade | verify gallery records and image relations | inspect manually | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `purplespider/silverstripe-elemental-basic-gallery` | `^3` | `^4.0` | compatibility upgrade | verify gallery Elemental blocks | inspect manually | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `jonom/silverstripe-betternavigator` | `^6` | `^7.0` | compatibility upgrade | verify CMS navigation | not applicable | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `wilr/silverstripe-googlesitemaps` | `^3` | `^4.0` | compatibility upgrade | verify generated sitemap output and routes | not applicable | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `stevie-mayhew/silverstripe-svg` | `^2.4` | `^3.0` | compatibility upgrade | verify upload, sanitisation, and rendering | not applicable | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `pixelpoems/silverstripe-vanilla-cookieconsent` | `lerni/klaro-cookie-consent` | `^2.0` | replacement module | replace `klaro.show()` calls; update templates and SiteConfig/YAML; verify consent behaviour | not applicable | Camping Hallstatt `docs/ss6-upgrade/plan.md`, `SS6-Migration.md`; `YYYY-MM-DD` |
| `wedevelopnl/silverstripe-webp-images` | installed module | removed | remove because SS6 supports WebP natively | replace conversions with `Convert('webp')`; inspect templates and generated images | not applicable | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| `stevenpaw/silverstripe-cms-backend-theme` | `symbiote/silverstripe-grouped-cms-menu` | `^1.0` | replacement module | verify CMS menu layout and permissions | not applicable | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |
| Webpack theme build | Webpack | Vite via `atwx/silverstripe-vitehelper` | separate migration track after the SS6 backend upgrade; preserve the public design and the Tailwind major version; update the project profile's `frontend.bundler` only after acceptance | verify dev and production builds and Vite manifest availability (build the theme before `db:build` when the manifest is not committed) | not applicable | project-owner conventions confirmed 2026-09-25 |
| `s2hub/silverstripe-autotranslate` | `wernerkrauss/silverstripe-fluent-export-import` | `^1.0` / project branch | replacement module | add locales, update YAML settings, run `tasks:FluentAIAutoTranslate -p=1 --flush`, verify translations | not applicable | Camping Hallstatt `docs/ss6-upgrade/plan.md`, `SS6-Migration.md`; `YYYY-MM-DD` |
| `fractas/elemental-stylings` | project-specific legacy version | `^2.0` | compatible upgrade | verify custom styling fields and Elemental output | inspect manually | Camping Hallstatt `docs/ss6-upgrade/plan.md`; `YYYY-MM-DD` |

### Reusable upgrade tasks and data checks

Run these only when the corresponding module and data exist in the target project. Record actual output and outcome
in the project upgrade notes.

| Area | Task / check | SQL guidance | Completion evidence |
|---|---|---|---|
| Database setup | Load a restorable development database, e.g. `ddev sspak load <file>.sspak --drop-db` | No SQL supplied by the source docs; use a backup and inspect schema/data before writing SQL | load output, backup identity |
| Silverstripe build | Run `ddev build` and inspect database migrations | Do not assume `dev/build` covers content migration | build output and schema review |
| Menu / LinkField | Run `ddev sake tasks:gorriecoe-to-linkfield-migration-task` | Use the module task before considering bespoke SQL; verify old and new link records/counts | task output and CMS menu check |
| Elemental links | Run `ddev sake tasks:MigrateBaseElementObjectLinks --force=1` | Check affected relation tables and row counts before/after; only add SQL after identifying a concrete unmigrated legacy shape | task output, row-count comparison |
| Fluent cleanup | Run `ddev sake tasks:Netwerkstatt-FluentTools-Tasks-DeleteNonDefaultTranslationsTask --force` when approved | Deletion is data-affecting: backup first, define non-default locale scope, record counts; do not run automatically | approval, counts, task output |
| Locales / translations | Add French and Czech locales where required, then run `ddev sake tasks:FluentAIAutoTranslate -p=1 --flush` | Verify draft/live and locale records; no source SQL is provided | locale config, task output, sample review |
| Pages / publish state | Manually publish all relevant pages after migration | Check `SiteTree`, version, and live state through supported APIs/tools before SQL | URL/CMS smoke-test list |
| WebP | Replace custom WebP conversion calls with native `Convert('webp')`, e.g. `$MyImage.Convert('webp').ScaleWidth(150)` | Check existing asset variants and references; no bulk SQL should be inferred from the source docs | template search and image checks |

The source material contains no concrete SQL statements. For future entries, add SQL only when a specific legacy
schema/data shape has been identified, tested on a restorable copy, made idempotent where possible, and linked to the
module's migration evidence. Prefer an official module task or a dedicated idempotent migration task over raw SQL.

## After every completed upgrade

Before closing an upgrade, review the work for reusable knowledge and update the appropriate transition section:

- add or correct package-version transitions and module replacements;
- record required build, migration, cleanup, translation, and verification tasks;
- document any confirmed legacy data shape and safe SQL or explain why no SQL is needed;
- record recurring manual transformations and check whether a Rector rule exists;
- when no suitable Rector rule exists, include representative **before** and **after** code, affected versions,
  safety constraints, and frequency, then ask the user to create an issue in `silverstripe-rector` or offer an issue
  draft for the local checkout;
- include evidence and the last verification date, without copying project-confidential details.

Do not mark a transformation as automated until a Rector rule has been implemented, reviewed, and validated on
representative code.

