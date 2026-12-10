---
name: deployment
description: >-
  Set up, adapt, or review the netwerkstatt GitHub Actions + Deployer deployment pipeline for Silverstripe
  projects: reusable CI/deploy workflows, the DEPLOY_* env-based deploy.php recipe, GitHub Environment
  variables and secrets, and the per-project docs/deployment.md.
---

# Deployment

Use this skill when a task sets up, adapts, or reviews automatic deployment with GitHub Actions and Deployer
for a Silverstripe project. Load `references/deployment-github-actions.md` for the full pattern, workflow
inputs, recipe skeleton, and adaptation checklist.

## Pipeline shape

The reusable workflows live centrally in `wernerkrauss/netwerkstatt-deploy-action` under `.github/workflows/`
and are called from each project pinned by tag or commit SHA:

- `.github/workflows/deploy.yml` in the project — entry workflow calling the central workflows, e.g.
  `uses: wernerkrauss/netwerkstatt-deploy-action/.github/workflows/reusable-silverstripe-deploy.yml@v1.0.0`
  with `secrets: inherit`. The `ci` job runs on pull requests, pushes, and manual dispatches; the `silverstripe`
  deploy job is gated on
  `github.ref == 'refs/heads/<default-branch>' && vars.DEPLOY_PRODUCTION_ENABLED == 'true'`.
- `reusable-silverstripe-ci.yml` (central repo) — Composer validate/install, plus optional tests, linting, and
  frontend build validation.
- `reusable-silverstripe-deploy.yml` (central repo) — packages a `git archive` of the triggering commit, uploads
  it as a release artifact, and deploys it with `deployphp/action` against the `production` GitHub
  Environment.
- `deploy.php` stays in the project — env-based Deployer recipe; no hosts or credentials in the repository.

Always pin the central workflows to a tag or SHA, never a moving branch, and keep the central repo private or
otherwise trusted: `secrets: inherit` lets the called workflow see the caller's secrets. A reusable workflow
cannot call another reusable workflow, so the project's `deploy.yml` calls both central workflows directly.

## Key rules

- Read the PHP version from `.ddev/config.yaml`, but allow a `php_version` workflow input override when the
  DDEV config is stale; `composer.json` is the source of truth for the required PHP version.
- When the frontend `dist` is committed to git, do not build the frontend for deployment — the release archive
  already contains it. A CI frontend build may still run to validate that it compiles.
- New `extra.expose` asset paths (e.g. a new built JS/CSS folder) resolve on the server automatically: CI and
  Deployer run `composer install`, whose `silverstripe/vendor-plugin` hook performs the expose. No separate
  `vendor-expose` step is needed in the pipeline; run it locally only for immediate local testing.
- When the project has no tests, set `run_phpunit`, `run_phpcs`, `run_phpstan`, and `run_rector` to `false` and
  skip the database build in CI.
- Use Deployer v8 or newer; its silverstripe recipe detects `vendor/bin/sake` (Silverstripe 6) and runs
  `silverstripe:buildflush` during `deploy`. Deployer 7 silently misses the SS6 build step.
- `deploy.php` reads `DEPLOY_STAGE`, `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_PATH`, `DEPLOY_PHP_BIN`, and
  optionally `DEPLOY_PORT`, `DEPLOY_COMPOSER_COMMAND`, and `DEPLOY_ARCHIVE` from the environment. It overrides
  `deploy:update_code` to upload the CI archive instead of cloning the repository.
- `.env` must be listed in `shared_files`: it is gitignored and never reaches the release archive. Before the
  first archive-based deploy, copy the existing `.env` to `<DEPLOY_PATH>/shared/.env` so the new release is
  symlinked to a populated file.
- `public/assets` is a shared dir and a writable dir; the document root must resolve to
  `<DEPLOY_PATH>/current/public`.
- Document the required repository variable, Environment variables, and Environment secrets in the project's
  `docs/deployment.md`, including suggested per-project values taken from the previous deploy setup.

## Deploy SSH keys (per project)

One keypair per repository (each project has its own deploy user on the server). Generate the keypair
**locally**, never on the server — the private key must not live on the server:

```bash
# 1. keypair lokal erzeugen (ed25519)
ssh-keygen -t ed25519 -C "deploy-<repo>" -f ~/.ssh/deploy_<repo>

# 2. nur den Public Key auf den Server spielen (Pro-User!)
ssh-copy-id -p 222 -i ~/.ssh/deploy_<repo>.pub <deploy-user>@jack.netwerkstatt.at

# 3. lokal testen
ssh -p 222 -i ~/.ssh/deploy_<repo> -o IdentitiesOnly=yes <deploy-user>@jack.netwerkstatt.at 'echo OK'

# 4. Private Key (kompletter PEM-Block inkl. BEGIN/END-Zeilen) als Secret hochladen
gh secret set DEPLOYER_PRIVATE_KEY --repo wernerkrauss/<repo> --env production --body "$(cat ~/.ssh/deploy_<repo>)"
```

Server-side requirements: `~/.ssh` = 0700, `authorized_keys` = 0600, home dir not group-writable
(otherwise sshd ignores the file). If publickey auth fails with "Permission denied", compare
`authorized_keys` on the server with `~/.ssh/deploy_<repo>.pub` — the usual cause is a truncated or
mismatched secret. GitHub needs no deploy key for cloning: `actions/checkout` uses the `GITHUB_TOKEN`
(`permissions: contents: read`); the deploy key is only for runner → server (rsync/tar).

## GitHub configuration checklist (per project)

Create once per repository (bulk via `gh api`, see below):

1. **Environment `production`**: `gh api -X PUT repos/<owner>/<repo>/environments/production`
2. **Environment variables** in `production`:
   - `DEPLOY_HOST`, `DEPLOY_PORT` (omit if 22), `DEPLOY_USER`, `DEPLOY_PATH` — values from the previous deploy setup (e.g. old GitLab CI variables); create `DEPLOY_USER`/`DEPLOY_PATH` empty as placeholders if unknown yet
   - `DEPLOY_PHP_BIN` — derived from the project's PHP version: read `php_version` from `.ddev/config.yaml` (composer.json wins if stale) and map to the server binary, e.g. `8.5 -> php85`, `8.4 -> php84`, `8.1 -> php81`
3. **Repository variable**: `DEPLOY_PRODUCTION_ENABLED=true` — only set once the Environment is complete and the default branch carries the new workflow, otherwise every push to the default branch deploys
4. **Environment secrets** in `production`: `DEPLOYER_PRIVATE_KEY` (SSH key of the deploy user), `DEPLOYER_KNOWN_HOSTS` (verified via `ssh-keyscan`)
5. **Repository or Environment secret**: `DISCORD_WEBHOOK_URL` for the central notify action (never commit webhooks anywhere)

Bulk example for several repos at once:

```bash
for entry in "repo1 php84" "repo2 php81"; do
  repo=${entry%% *}; phpbin=${entry##* }
  gh api -X PUT "repos/<owner>/$repo/environments/production"
  for v in "DEPLOY_HOST=host.example" "DEPLOY_PORT=222" "DEPLOY_PHP_BIN=$phpbin" "DEPLOY_USER=" "DEPLOY_PATH="; do
    name=${v%%=*}; val=${v#*=}
    gh api -X POST "repos/<owner>/$repo/environments/production/variables" -f name="$name" -f value="$val" \
      || gh api -X PATCH "repos/<owner>/$repo/environments/production/variables/$name" -f value="$val"
  done
  gh api -X POST "repos/<owner>/$repo/actions/variables" -f name=DEPLOY_PRODUCTION_ENABLED -f value=true \
    || gh api -X PATCH "repos/<owner>/$repo/actions/variables/DEPLOY_PRODUCTION_ENABLED" -f value=true
done
```

Note: secret values cannot be read back via the API — only names are listable. Keep `docs/deployment.md` in each project in sync with what was actually configured.

## Mögliche Probleme (Troubleshooting)

- **Erstes Deployment failed bei `db:build` / `silverstripe:buildflush`**: Auf der Hetzner-Kiste muss die
  PHP-Version aus `DEPLOY_PHP_BIN` als CLI-Binary existieren (z. B. `php85` via alternatives/Paket), sonst
  bricht der Deployer-Lauf beim Datenbank-Build ab. Vor dem ersten Deploy prüfen:
  `ssh <deploy-user>@jack.netwerkstatt.at '<DEPLOY_PHP_BIN> -v'`.
- **`Permission denied (publickey)` beim Deploy**: Private Key im Secret `DEPLOYER_PRIVATE_KEY` passt nicht zu
  `~/.ssh/authorized_keys` des Deploy-Users — siehe Abschnitt „Deploy SSH keys". Server-Permissions prüfen
  (`~/.ssh` 0700, `authorized_keys` 0600, Home nicht gruppen-schreibbar).
- **`composer validate` in CI failed nach Renovate-PR**: Lock-File out of sync — PR enthält oft nur die
  composer.json-Änderung. Fix: `composer update <paket>` auf dem Feature-Branch und committen.
- **`.env` fehlt im Release**: `.env` ist gitignored und darf nie im Archiv landen; vor dem ersten Deploy
  `cp <DEPLOY_PATH>/current/.env <DEPLOY_PATH>/shared/.env` am Server ausführen.
- **Stale Code/Assets nach dem Deploy (opcache + Symlink)**: Deployer fängt Releases per Symlink
  (`current` → `releases/N`). opcache/realpath-cache merken sich die alte Auflösung. Auf Hetzner
  läuft PHP via **Fcgid** — `php_value` in der `.htaccess` wird zwar geparst (kein 500), aber nicht an
  den PHP-Prozess durchgereicht. Deshalb die opcache-Werte in **`public/.user.ini`** (wird von
  PHP/CGI/Fcgid selbst gelesen, alle drei Direktiven sind PHP_INI_ALL):
  ```ini
  opcache.validate_timestamps=1
  opcache.revalidate_freq=0
  opcache.revalidate_path=1
  ```
  Zusätzlich als Fallback für mod_php-Umgebungen in `public/.htaccess` (versioniert im Repo):
  ```apache
  <IfModule mod_php.c>
      php_value opcache.validate_timestamps 1
      php_value opcache.revalidate_freq 0
      php_value opcache.revalidate_path 1
  </IfModule>
  ```
  Der `IfModule`-Guard ist Pflicht: ddev/lokal läuft Apache mit `proxy_fcgi`, dort ist `php_value`
  ein unbekannter Befehl und die Seite liefert 500. `realpath_cache_ttl` ist PHP_INI_SYSTEM und
  muss ggf. in der server-weiten php.ini gesetzt werden. Auf eigenen Servern (Coolify/VPS)
  stattdessen `cachetool opcache:reset --fcgi=...` oder FPM-Reload nach `deploy:symlink`.
  `realpath_cache_ttl` ist PHP_INI_SYSTEM und geht nicht per .htaccess — Default (120s) reicht aber dank
  `revalidate_path=1`. Kosten: ein stat() pro Datei/Request, vernachlässigbar. Auf eigenen Servern
  (Coolify/VPS) stattdessen `cachetool opcache:reset --fcgi=...` oder FPM-Reload nach `deploy:symlink`.

## Safety

This skill never authorizes a deployment by itself. Keep `DEPLOY_PRODUCTION_ENABLED` unset until the
`production` Environment is configured and verified, verify SSH host keys through a trusted channel before
saving `DEPLOYER_KNOWN_HOSTS`, and follow `go-live` for approval and rollback. Database changes need a separate
backup and rollback plan; switching the release symlink does not reverse them.
