# GitHub Actions + Deployer deployment reference

Detailed pattern behind the `deployment` skill. The canonical working example is the `netwerkstatt` project
(`.github/workflows/`, `deploy.php`, `docs/deployment.md`).

## Architecture

The reusable workflows live centrally in `wernerkrauss/netwerkstatt-deploy-action` (`.github/workflows/`),
pinned by tag or commit SHA (current: `v1.0.0`):

```
push/PR/dispatch
└── <project>/.github/workflows/deploy.yml
    ├── ci job      → wernerkrauss/netwerkstatt-deploy-action/.github/workflows/reusable-silverstripe-ci.yml@<pin>
    │                 (composer validate/install, optional tests/lint/frontend)
    └── silverstripe → wernerkrauss/netwerkstatt-deploy-action/.github/workflows/reusable-silverstripe-deploy.yml@<pin>
                      (git archive → artifact → deployphp/action → Deployer)
                      gated: refs/heads/<default-branch> && vars.DEPLOY_PRODUCTION_ENABLED == 'true'
```

The deploy job targets the `production` GitHub Environment, so all target-specific values come from that
Environment — never from files in a repository. The called workflows check out the calling project, and
`vars.*`/`secrets` resolve in the caller's context. Pin to a tag or SHA (never a moving branch) and keep the
central repo private/trusted, because `secrets: inherit` exposes the caller's secrets to the called workflow.
A reusable workflow cannot call another reusable workflow, so the project's `deploy.yml` calls both central
workflows directly.

## Workflow inputs

`reusable-silverstripe-ci.yml`:

| Input | Default | Notes |
| --- | --- | --- |
| `php_version` | `''` | Override when `.ddev/config.yaml` is stale; otherwise read from there |
| `ddev_directory` | `.` | Directory containing `.ddev/config.yaml` |
| `database_image` | `mysql:8.0` | Use `mariadb:10.4`/`10.11` to match DDEV |
| `theme_directory` | `''` | When set, runs `yarn install --frozen-lockfile` + `yarn build` (validation only if dist is committed) |
| `run_phpunit` / `run_phpcs` / `run_phpstan` / `run_rector` | `false` | Enable only when the project has tests/configs; the DB build step runs only with `run_phpunit` |
| `node_version` | `'20'` | Match the theme/DDEV Node version |

`reusable-silverstripe-deploy.yml`:

| Input | Default | Notes |
| --- | --- | --- |
| `should_deploy` | `false` | Boolean expression gating build + deploy |
| `php_version` | `''` | Same override semantics as CI |
| `deployment_environment` | `production` | GitHub Environment name |
| `deploy_stage` | `live` | Deployer host stage name (`DEPLOY_STAGE`) |
| `deployer_version` | `'8.0.5'` | v8 required for Silverstripe 6 (`vendor/bin/sake`) |
| `artifact_name` | `silverstripe-release` | Name of the uploaded `release.tar.gz` |

The deploy job runs `deployphp/action` (pin `v1.0.26`) with `dep: deploy`, `recipe: deploy.php`, and the
Environment secrets as `private-key` / `known-hosts`.

## deploy.php skeleton

```php
host($stage)              // DEPLOY_STAGE, e.g. 'live'
    ->set('hostname', $hostname)      // DEPLOY_HOST
    ->setPort($port)                  // DEPLOY_PORT, default 22
    ->setRemoteUser($remoteUser)      // DEPLOY_USER
    ->setDeployPath($deployPath);     // DEPLOY_PATH, must be absolute

set('bin/php', $remotePhp);           // DEPLOY_PHP_BIN
// optional: set('bin/composer', ...) // DEPLOY_COMPOSER_COMMAND
set('shared_dirs', ['public/assets']);
set('shared_files', ['.env']);        // .env is gitignored — must be shared, see below
set('writable_dirs', ['public/assets', 'silverstripe-cache']);

task('deploy:update_code', ...);      // upload DEPLOY_ARCHIVE, untar into {{release_path}}, write REVISION
after('deploy:update_code', 'silverstripe:cachedir');   // mkdir silverstripe-cache
after('deploy:failed', 'deploy:unlock');
```

Deployer v8's silverstripe recipe runs `deploy` as prepare → vendors → `silverstripe:buildflush` → publish,
so custom post-build tasks hook `after('silverstripe:buildflush', ...)` and cron/setup tasks hook
`after('deploy:success', ...)`.

## Notifications

The central repo also ships a shared composite action, `.github/actions/notify/` (Discord webhook and/or
CallMeBot). Projects add a small `notify` job to their `deploy.yml`:

```yaml
- uses: wernerkrauss/netwerkstatt-deploy-action/.github/actions/notify@v1.3.0
  with:
    message: ${{ steps.message.outputs.message }}
    discord-webhook-url: ${{ secrets.DISCORD_WEBHOOK_URL }}
```

Secrets resolve in the **calling** repository's context — prefer an organization-level `DISCORD_WEBHOOK_URL`
secret so all projects share one webhook. Never commit webhook URLs or phone/API keys to any repository,
including the central one.

## Required GitHub configuration

Repository variable:

| Variable | Purpose |
| --- | --- |
| `DEPLOY_PRODUCTION_ENABLED` | `true` enables deploys on pushes to the default branch and manual dispatches; keep unset until the Environment is ready |

`production` Environment variables:

| Variable | Purpose | Example |
| --- | --- | --- |
| `DEPLOY_HOST` | SSH hostname or IP | `maicom.de` (`78.46.9.79`) |
| `DEPLOY_USER` | SSH account and web server file owner | `maicoq` |
| `DEPLOY_PATH` | Absolute release base path | `/usr/www/users/maicoq` |
| `DEPLOY_PHP_BIN` | Remote PHP CLI | `php81`, `php84` |
| `DEPLOY_PORT` | SSH port, default `22` | `222` on some hosts |
| `DEPLOY_COMPOSER_COMMAND` | Full Composer command if not on `PATH` | `php81 -d allow_url_fopen=On /usr/bin/composer` |

`production` Environment secrets:

| Secret | Purpose |
| --- | --- |
| `DEPLOYER_PRIVATE_KEY` | Private SSH key for the runner |
| `DEPLOYER_KNOWN_HOSTS` | Verified host key lines; verify the fingerprint out of band, strict host checking stays on |

## Adapting a legacy project checklist

1. Add `.github/workflows/deploy.yml` calling the central reusable workflows pinned at a tag/SHA; set the
   trigger/deploy branch to the repo's default branch (`main` or `master`).
2. Replace the old hardcoded `deploy.php` with the env-based recipe; carry over project-specific
   `shared_dirs`/`shared_files` and post-deploy tasks (cron jobs, `.htaccess` PHP wrappers, static cache builds).
3. Decide tests/linting per project: only enable when tests and tool configs exist.
4. If the frontend `dist` is committed, skip the frontend build in the deploy path; optionally validate the build in CI.
5. Check PHP version consistency between `composer.json` and `.ddev/config.yaml`; pass `php_version` explicitly on mismatch.
6. Write `docs/deployment.md` in the project with the tables above plus suggested values from the previous setup.
7. Before the first archive-based deploy: `cp <DEPLOY_PATH>/current/.env <DEPLOY_PATH>/shared/.env`.

## Server requirements

- SSH access with the configured key; `rsync` and `tar` on the target; PHP CLI matching `composer.json`; Composer
- Document root resolves to `<DEPLOY_PATH>/current/public`
- `public/assets` shared across releases; `.env` lives only in `shared/` and is symlinked into each release
- Rollback = re-point the `current` symlink; database changes are NOT rolled back by that and need their own plan
