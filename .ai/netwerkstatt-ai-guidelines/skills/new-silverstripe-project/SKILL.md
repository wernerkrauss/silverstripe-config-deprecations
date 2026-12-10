---
name: new-silverstripe-project
description: >-
  Load this skill when creating a new Silverstripe CMS project (currently Silverstripe 6 + ddev) based on the
  established netwerkstatt/mavijolu pattern. Contains the full bootstrap checklist, module set, ddev setup,
  quality tools, docs/ADR structure, and the gotchas learned from hp-moveo.
---

# Neues Silverstripe-Projekt (SS6 + ddev)

Bootstrap-Rezept auf Basis der Projekte mavijolu, hp-netwerkstatt und hp-moveo. Alle Befehle laufen in **ddev**
(nie Host-Composer/Host-PHP — dem Host-PHP fehlen Extensions wie ext-simplexml).

## 1. Skeleton

```bash
cd ~/dev
composer create-project silverstripe/installer <name> "^6.0" --no-install --no-interaction
```

## 2. composer.json

- name `<name>/<name>`, `php: ^8.5`, `silverstripe/recipe-cms ~6.3.0@stable`, `silverstripe/recipe-plugin`,
  `silverstripe/vendor-plugin`, `silverstripe/login-forms ~6.2.1@stable`, `silverstripe/htmleditor-tinymce ~1.2.0@stable`
- Basis-Module: `tractorcow/silverstripe-fluent ^8`, `dnadesign/silverstripe-elemental ^6` (+ `-virtual ^3`,
  `dynamic/...-baseobject ^6`, `dynamic/...-promos ^6`, `dynamic/...-templates ^3.2`,
  `purplespider/...-basic-gallery ^4`), `fractas/elemental-stylings ^2`, `jonom/silverstripe-betternavigator ^7`,
  `wernerkrauss/silverstripe-menumanager dev-main`, `pixelpoems/silverstripe-vanilla-cookieconsent ^2`,
  `wilr/silverstripe-googlesitemaps ^4`, `tractorcow/silverstripe-opengraph ^6` +
  `netwerkstatt/silverstripe-opengraph-extension ^0.3` (OG-Image mit Wasserzeichen) +
  `netwerkstatt/silverstripe-image-toolkit ^1.0`, `spatie/schema-org ^4`, `atwx/silverstripe-vitehelper ^1.5`,
  `jonom/focuspoint ^6`, `symbiote/silverstripe-gridfieldextensions ^5`, `colymba/gridfield-bulk-editing-tools ^5`,
  `silverstripe/sharedraftcontent ^4`, `silverstripe/lumberjack ^4`, `silverstripe/staticpublishqueue ^7`,
  `silverstripe/spamprotection ^5` + `innoweb/silverstripe-spamprotection-honeypot ^3`
- require-dev: `phpunit/phpunit ^11.3`, `squizlabs/php_codesniffer ^4`, `phpstan/extension-installer ^1` +
  `cambis/silverstan ^2`, `rector/rector ^2.3` + `wernerkrauss/silverstripe-rector ^1` + `rector/swiss-knife ^2.7`,
  `deployer/deployer ^8`, `pstaender/ssshell ^0.2`, `silverleague/ideannotator ^4`, `dnadesign/silverstripe-populate ^4`
- `extra.expose`: `app/dist`, `themes/<name>/images|fonts|dist`; autoload psr-4 `"<Vendor>\\<Name>\\": "app/src/"` +
  autoload-dev für `app/tests/`; allow-plugins: composer/installers, recipe-plugin, vendor-plugin,
  phpstan/extension-installer, php-http/discovery

## 3. ddev

`.ddev/config.yaml`: `type: silverstripe`, `docroot: public`, `php_version: "8.5"`, `webserver_type: apache-fpm`,
MariaDB 10.4, `nodejs_version: "22"`, Vite-Port 5173 via `web_extra_exposed_ports` + `web_environment`
(`DDEV_VITE_DEVSERVER_PORT`, `DDEV_SILVERSTRIPE_THEME_PATH=themes/<name>`), post-start hooks: yarn install/build im
Theme, `composer install`, `sake db:build -f`.
Dann: `ddev get wernerkrauss/ddev-silverstripe-tools` (liefert `ddev composer|phpunit|lint|stan|rector|ci|tinker|prettier`).
`.env` wie mavijolu (DB `db/db@db`, `SS_BASE_URL=https://<name>.ddev.site`, Mailpit-DSN, VITE_DEV_SERVER_URL).

**Verzeichnisstruktur:** Jedes Projekt **muss** ein `silverstripe-cache/` Verzeichnis im Projekt-Root haben (gitignored).
Dieses Verzeichnis wird von Silverstripe/Framework automatisch für Manifest-Cache und Template-Cache angelegt.
Falls es manuell gelöscht wurde, muss es vor dem ersten Request oder Build wiederhergestellt werden:
`mkdir -p silverstripe-cache && chmod -R 777 silverstripe-cache`.

## 4. app/

- `public/index.php` + `public/.htaccess` (Standard-SS6-Webroot), `app/.htaccess`, root `.htaccess`, `.gitignore`
- `app/src/Page.php` + `PageController.php` in **globalem Namespace** (Silverstripe-Konvention),
  `declare(strict_types=1)`, `private static string $table_name`, `init()` **ohne** `: void` (sonst fatal mit
  ErrorPageController)
- `app/_config/`: `mysite.yml` (project: app, default_locale de_DE, create_default_pages: false, utf8mb4),
  `theme.yml` (`$public`, `<name>`, `$default`), `fluent.yml` (Locale de_DE default + en_GB, FluentExtension auf
  SiteConfig/BaseElement/BaseElementObject/Link), `elemental.yml` (Stylings size/style auf BaseElement),
  `cookieconsent.yml`, `opengraph.yml` (TractorCow app/admin id), `image.yml` (Watermark-Defaults, Logo-Pfad im Theme),
  `spamprotection.yml` (Honeypot als default_spam_protector), `ideannotator.yml` (nur dev), `mimevalidator.yml`,
  `assets.yml`
- `app/lang/de.yml`, `app/tests/` + `app/_fixtures.yml`, `app/_config.php`

## 5. Theme `themes/<name>/`

`package.json` (vite ^7, tailwindcss ^4 + @tailwindcss/vite, prettier + prettier-plugin-silverstripe/-tailwindcss),
`vite.config.mjs` (ddev-Devserver-Port 5173, CORS für *.ddev.site, outDir dist mit manifest, inputs main.js/main.css/editor.css),
`src/css/app.css`, `src/css/editor.css`, `src/javascript/index.js`, `templates/Layout/Page.ss` + Includes.

## 6. Quality-Tools

- `phpcs.xml`: PSR2 + die üblichen Exclusions **inkl. `PSR1.Classes.ClassDeclaration.MissingNamespace`** (globales Page)
- `phpstan.neon`: level 6, silverstan via extension-installer (**nicht** manuell includen — Doppel-Include-Fehler),
  `reportUnmatchedIgnoredErrors: false` + ignoreErrors für IDEAnnotator-Docblocks (`@mixin unknown class`,
  `@mixin generic class`, `PageController::init()` ohne return type, ContentController-Generics)
- `rector.php`: `RectorConfig::configure()` mit `LevelSetList::UP_TO_PHP_84`, `SilverstripeSetList::CODE_STYLE`,
  `SilverstripeLevelSetList::UP_TO_SS_6_0`, `withImportNames(removeUnusedImports: false)`
- `phpunit.xml.dist`, `renovate.json`

## 7. Docs & AI-Guidelines

- `docs/feature-backlog.md` + `docs/adr/` (ADR-Format: Status, Context, Decision, Alternatives, Consequences, Date)
- `AGENTS.md` + `.ai/project-profile.yml` (verweist auf wernerkrauss/netwerkstatt-ai-guidelines, Version pinnen,
  ddev-Qualitätskommandos deklarieren)
- Fixtures für die erste Seitenstruktur in `app/_fixtures.yml` bzw. `dnadesign/silverstripe-populate`
  (`app/_config/populate.yml`), geladen via `ddev sake dev/build` bzw. Populate-Task

## 8. Verifizieren

```bash
ddev start                       # Hooks: yarn, composer install, db:build
ddev lint && ddev stan && ddev rector --dry-run && ddev phpunit
curl -k https://<name>.ddev.site/admin        # 302 -> Login
curl -k https://<name>.ddev.site/sitemap.xml  # 200
git init -b main && git add -A && git commit
```

## Gotchas (aus hp-moveo gelernt)

- **Host-Composer geht nicht** (fehlende PHP-Extensions) — immer `ddev composer`.
- IDEAnnotator schreibt bei jedem `dev/build` Kurznamen in Docblocks → PHPStan-ignoreErrors pflegen (siehe 6).
- `PageController::init()` darf kein `: void` deklarieren (ErrorPageController ist nicht void-kompatibel).
- `ddev lint` prüft auch Prettier im Theme → `ddev prettier write`.
- frische Instanz ohne Seiten liefert auf `/` eine 404 — normal (create_default_pages: false).

## Verbesserungsideen für bestehende Skills (netwerkstatt-ai-guidelines)

- `project-governance`/`silverstripe-quality`: eigenen Abschnitt "New project bootstrap" mit dieser Checkliste
  aufnehmen (inkl. Hinweis, dass Host-Composer in der Standard-Umgebung nicht nutzbar ist).
- `silverstripe-6`: OG-Wasserzeichen-Module (`netwerkstatt/silverstripe-opengraph-extension` +
  `netwerkstatt/silverstripe-image-toolkit`) als Standard-Setup für neue Projekte dokumentieren.
- `adr`: ADR-Template als Support-Datei mitgeben.
- `silverstripe-quality`: Hinweis, dass `phpstan.neon` silverstan NICHT manuell includen darf, wenn
  `phpstan/extension-installer` installiert ist.
