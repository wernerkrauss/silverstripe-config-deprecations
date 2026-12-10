# Go-live checklist

## Release and rollback

- [ ] Release commit/tag identified and working tree reviewed.
- [ ] Staging validation completed and differences from production understood.
- [ ] Rollback code, database, assets, and cache procedure documented and tested.
- [ ] Responsible people, maintenance window, and communication channel confirmed.

## Infrastructure and runtime

- [ ] Production PHP version and required extensions match `composer.json` and the supported Silverstripe version.
- [ ] Production database, database user, storage, permissions, and capacity have been checked.
- [ ] SSL certificate is installed, valid, renewed automatically, and HTTPS is enforced.
- [ ] Outgoing email is configured through the approved SMTP or email API and delivery has been tested.
- [ ] `SS_ENVIRONMENT_TYPE` is set to `live` in production and development tools are unavailable there.
- [ ] `SS_BASE_URL` is configured only where project CLI tasks require an absolute URL, and those tasks have been
  tested with the production URL.
- [ ] For Silverstripe 6, `SS_ALLOWED_HOSTS` lists the allowed hostnames to prevent hostname-forgery notices from
  flooding error monitoring such as GlitchTip (see the [Silverstripe security guidance](https://docs.silverstripe.org/en/6/developer_guides/security/secure_coding/#request-hostname-forgery)).
- [ ] Required cron jobs and their users, schedules, logging, and failure notifications are configured.
- [ ] Automated database, asset, and file backups are running and a restore has been verified.

## Deployment automation

- [ ] Deployer is configured for the intended environments, hosts, paths, shared files, and release retention.
- [ ] For Silverstripe 6 deployments that run `db:build`, Deployer is newer than v8.
- [ ] The Git hook or webhook that starts deployment on pushes to `main` is configured and its delivery is logged.
- [ ] The `main` branch is protected against accidental or unauthorized production deployments.
- [ ] Deployment credentials and webhook secrets are stored securely and have the minimum required permissions.
- [ ] A test deployment has completed successfully, including migrations, cache handling, and post-deployment checks.
- [ ] Failed deployments, concurrent pushes, and partial releases have a documented recovery or rollback procedure.

## Build and application

- [ ] Composer install/build succeeds on a clean checkout.
- [ ] Frontend production build succeeds and generated assets are published.
- [ ] Silverstripe database/configuration build completed where required.
- [ ] Before pushing, PHPUnit tests and linting have been run locally with the project's declared commands.
- [ ] CI is configured in Gitea or GitHub and runs for pull requests and the deployment branch.
- [ ] CI PHPUnit tests and linting are required status checks; a deployment or merge cannot proceed when either
  check fails.
- [ ] CI static analysis, security checks, and other declared quality checks are green or explicitly accepted.
- [ ] The CI workflow includes a clean dependency install and, where applicable, the frontend production build and
  Silverstripe database/configuration build.
- [ ] Environment variables and secrets are present without being committed.

## Testing and review

- [ ] PHPUnit unit and functional tests for project-specific services, business rules, validation, and custom
  integrations are green in CI.
- [ ] Silverstripe integration tests cover project-specific `DataObject`, extensions, configuration, forms, queries,
  and permissions where these are customised.
- [ ] Framework-provided behaviour is not duplicated unnecessarily in project tests; the project's configuration and
  customisations around it are tested instead.
- [ ] Critical CMS and visitor journeys have a documented smoke test, even when they are not automated.
- [ ] A PHP/Silverstripe review has been completed for major upgrades, security-sensitive changes, custom modules, or
  complex data migrations.

## Nice to have / future improvements

- [ ] Browser-level acceptance tests (for example Behat) cover the most important visitor and CMS journeys.
- [ ] Browser tests run automatically in CI against a disposable or staging environment.
- [ ] Visual regression, accessibility, and cross-browser checks are automated where the project justifies the
  maintenance cost.

For a simple project, the future improvements are not release blockers. Record them as follow-up work and keep the
manual smoke tests, PHPUnit coverage for custom behaviour, and CI quality gates in place.

## Security and access

- [ ] CMS accounts, roles, permissions, administrator access, and SSO configuration have been checked.
- [ ] MFA and other access controls are enabled where required by the project.
- [ ] File upload and asset directories are configured so uploaded files cannot be executed by the web server; allowed
  file types and execution-deny rules have been checked.
- [ ] The webroot contains only intended application and deployment files; no unexpected executable files or scripts
  are present, and upload permissions do not allow files to be placed there for execution.
- [ ] Forms have working spam protection, validation, CSRF protection, and safe error handling.
- [ ] Cookie consent and privacy controls are configured, including consent-dependent analytics and embeds.
- [ ] When replacing lerni/Klaro with `pixelpoems/silverstripe-vanilla-cookieconsent` (or configuring it for new
  projects, see `references/cookie-consent-vanilla.md`), cookies and consent have been configured anew: categories,
  services, cookie definitions, translations, policy links, scripts/embeds and the preferences trigger. Legacy
  configuration and saved consent have not been assumed compatible.
- [ ] Consent acceptance, rejection, revocation and reopening preferences work in every active locale, on reload,
  and for returning visitors with legacy cookies. Analytics and embeds follow the configured consent policy.

## SEO and performance

- [ ] Page titles, meta descriptions, canonical URLs, headings, and indexability are correct.
- [ ] OpenGraph data and default social-sharing images are configured and previewed.
- [ ] `sitemap.xml`, `robots.txt`, redirects, and important 404 behaviour are correct for the live domain.
- [ ] The site has been registered or verified in Google Search Console (formerly Webmaster Tools) where applicable.
- [ ] Lighthouse checks for performance, accessibility, best practices, and SEO have been run and critical findings
  are resolved or explicitly accepted.
- [ ] Broken internal and relevant external links have been checked.
- [ ] Images use appropriate dimensions, compression, and modern formats such as WebP where supported by the
  browser and image pipeline.
- [ ] Caching, asset versioning, responsive layouts, supported browsers, and mobile behaviour have been checked.

## Functional smoke test

- [ ] Homepage, important pages, navigation, search, forms, email delivery, and error pages checked.
- [ ] CMS login, permissions, page editing, media, links, and publishing checked.
- [ ] SS6 projects explicitly install `silverstripe/htmleditor-tinymce`; rich-text editing and saved HTML are verified.
- [ ] When replacing gorriecoe menu with `wernerkrauss/silverstripe-menumanager`, the verified update task has run
  successfully on staging; menu/link counts, ordering, translations, permissions and header/footer output match.
- [ ] All active locales and locale-specific URLs checked.
- [ ] 404 and 500 error pages are styled, reachable, and do not expose sensitive details.
- [ ] Analytics/tracking such as Matomo is configured, consent-aware, and receiving verified test data where enabled.
- [ ] Favicon, app icons, manifests, local fonts, and other required theme metadata are present.

## Observability and operations

- [ ] Error monitoring (for example GlitchTip) is connected, receives a test event, and has useful release/environment
  context.
- [ ] Uptime or status monitoring is configured for the public site and important dependencies.
- [ ] Metaport is configured with the project inventory, an up-to-date SBOM, and end-of-life monitoring with alert
  recipients.
- [ ] A link checker is configured to run regularly against the live site, report broken internal and relevant
  external links, and notify the responsible team.
- [ ] Logs, alert routing, queues/cron, and email delivery are monitored with responsible owners identified.

## After deployment

- [ ] Cache/flush tasks performed deliberately.
- [ ] Post-deployment monitoring confirms the site, forms, email, analytics, and scheduled tasks are healthy.
- [ ] Post-deployment smoke test recorded.
- [ ] Release notes and ADRs updated where decisions changed.
