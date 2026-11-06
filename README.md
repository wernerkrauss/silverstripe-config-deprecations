# silverstripe-config-deprecations

Silverstripe module that provides `sake config:deprecated` — an audit of the **merged project
configuration (including YAML config files)** for deprecated or removed configuration properties.

It complements `wernerkrauss/silverstripe-rector`: Rector rewrites PHP code, this command finds
config usages (e.g. in `app/_config/*.yml`) that Rector cannot see.

## Usage

```bash
composer require --dev wernerkrauss/silverstripe-rector wernerkrauss/silverstripe-config-deprecations
vendor/bin/sake config:deprecated
vendor/bin/sake config:deprecated --fail-on=deprecated   # stricter CI mode
```

Exit codes: `1` when findings match `--fail-on` (`removed` by default, i.e. config that was
deprecated and is now gone and silently ignored), otherwise `0`.

## What it reports

For every config key in the merged config it checks:

- **deprecated** — the property is still declared (silverstripe/config exposes these via the
  `__deprecated` config index built from `@deprecated` docblocks) and the project still sets it.
  Reported as a warning with the deprecation message, the changelog link, and the YAML file it
  comes from.
- **removed** — the project still sets the key but the property no longer exists on the class or
  any ancestor, and the curated deprecation data says it was removed. Reported as an error.

Output example:

```
[deprecated] SilverStripe\Control\Session::$session_store_path in app/_config/sessions.yml (deprecated in 6.1.0)
  Use `session.save_path` in ini configuration instead.
  See: https://docs.silverstripe.org/en/6/changelogs/6.1.0/#api-changes
1 deprecated, 0 removed.
```

## Deprecation data

The curated, changelog-derived data (class → property → `deprecated_in` / `removed_in` / `message` /
`changelog`) lives centrally in
[`wernerkrauss/silverstripe-rector`](https://github.com/wernerkrauss/silverstripe-rector)
under `resources/deprecations/` (one YAML file per Silverstripe minor version).

At runtime the data path is resolved in this order:

1. `CONFIG_DEPRECATIONS_DATA_PATH` env var (testing / overrides)
2. `resources/deprecations/` of an installed `wernerkrauss/silverstripe-rector` (via `Composer\InstalledVersions`)
3. `resources/deprecations/` bundled with this module (fallback, kept in sync with silverstripe-rector)

Deprecations not yet in the curated data are still detected via the `@deprecated` docblock index
(`__deprecated` config key built by silverstripe/config), with the changelog link derived from the
version.

## CI

```yaml
- run: vendor/bin/sake config:deprecated --fail-on=removed
```

No database required; the config manifest is enough.

## License

MIT, see [LICENSE.md](LICENSE.md).
