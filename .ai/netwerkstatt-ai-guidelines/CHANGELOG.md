# Changelog

All notable changes to this repository are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [v0.2.0] - 2026-12-09

### Added

- New skills:
  - `code-audit` with sub-skills `code-audit-deep`, `code-audit-pr-review`, and `code-audit-phpstan` (quality baseline checks, deep audits, PR review workflow, PHPStan level raises).
  - `refactoring-ui` — Refactoring UI principles (Wathan/Schoger) for backend/admin and frontend/marketing UIs.
  - `new-silverstripe-project` — full bootstrap checklist for new Silverstripe 6 + DDEV projects.
  - `agent-task-prompt` — ready-to-paste task prompt for external coding agents, including worktree setup and vendor-expose guidance.
  - `deployment` — netwerkstatt GitHub Actions + Deployer pipeline (DEPLOY_* env-based deploy.php recipe, GitHub environments/secrets, per-project deployment docs).
  - `renovate` — Renovate Bot configuration for netwerkstatt Silverstripe projects (yarn pinning for Vite themes, theme exclusion for legacy projects).
  - `web-standards` — metadata, SEO, accessibility, performance, and responsive behaviour checks for public websites.
  - `silverstripe-i18n` — internationalisation and localisation practices (static translations, CMS content, locales, Fluent, translated editor interfaces, CLI pitfalls, code examples).
- New references:
  - `references/rector.md` — Rector configuration reference and upstream docs source.
  - `references/renovate-bot.md` — Renovate Bot setup reference.
  - `references/deployment-github-actions.md` — GitHub Actions + Deployer deployment reference.
  - `references/cookie-consent-vanilla.md` — cookie consent module guidance.
  - `references/silverstripe-test-troubleshooting.md` — Silverstripe test troubleshooting guide.
  - `references/silverstripe-update-registry.md` — registry for recurring SS6 package transitions and migrations.
- Worktree guidance for agents working in git worktrees, including copying `.env` into worktrees.
- Dev/test data via YAML fixtures in worktrees, including Fluent Localised tables.
- Requirement for `rector/swiss-knife` and `pstaender/ssshell` as `require-dev` in DDEV projects using `ddev-silverstripe-tools`.

### Changed

- `frontend` skill: Vite dev setup for SS6 themes (vitehelper, `DDEV web_extra_exposed_ports` 5173, yarn pin, Tailwind 4 CSS-first, expose `dist/`); improved image handling guidance.
- `silverstripe-6` skill: form spam protection (honeypot vs. ALTCHA, guarded `enableSpamProtection()`); `SS_ALLOWED_HOSTS` must be configured.
- `silverstripe-common` skill: SapphireTest testing rules (ORM access, YAML fixtures), `ssshell` DataObject introspection examples, centralised recurring project rules (ideannotator, login forms, Vite track, `FluentVersionedExtension`).
- `silverstripe-module` skill: CI setup for modules (`silverstripe/gha-ci`, recipe-testing, allow-plugins, Packagist release).
- `silverstripe-quality`, `silverstripe-version-upgrade`, `silverstripe-upgrade-5-to-6` skills: linked to the new Rector reference.
- `silverstripe-4` and `silverstripe-5` skills: propose migrating legacy Rector configs to `RectorConfig::configure()`.
- `project-governance` skill: require `git mv` for moving/renaming files, run project tooling via DDEV wrappers, run CI locally before pushing, pull remote branch before starting work, test via `ddev phpunit` locally.
- `deployment` skill: opcache fixes (`public/.user.ini` for Hetzner Fcgid, `php_value` blocks per `IfModule mod_php.c`, ddev/proxy_fcgi 500 fix), deploy SSH key workflow (local ed25519 keypair, `ssh-copy-id`, `gh secret`), `DEPLOY_PHP_BIN` mapping incl. 8.5 → `php85`, GitHub config checklist per project, troubleshooting section (PHP binary on Hetzner before first deploy, SSH publickey, lock-sync, shared `.env`).
- `go-live-checklist` reference: updated.
- `adapters/AGENTS.md`: registered the renovate skill and agent-task-prompt guidance.
- `sources/upstream.yml`: records upstream documentation and review status.
- `README.md`: project integration instructions reference the current release.

## [v0.1.1] - 2026-12-03

### Changed

- Expanded upgrade and data migration guidance.
- Added the Silverstripe 4 skill for upgrade scenarios.

## [v0.1.0] - 2026-08-17

### Added

- Initial release of the shared netwerkstatt AI rules: skills for Silverstripe 4/5/6, frontend, go-live checklist, project profile, adapters, and sources.
