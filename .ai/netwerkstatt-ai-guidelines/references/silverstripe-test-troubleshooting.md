# Silverstripe Test Troubleshooting

Shared cross-project knowledge for troubleshooting Silverstripe test failures, cache issues, and test environment setup.

## SS_PHPUNIT_FLUSH in Silverstripe 6

In Silverstripe 6, use the `SS_PHPUNIT_FLUSH` environment variable to control database flushing behavior during PHPUnit tests.

**Purpose**: Controls whether the database is reset (flushed) between test runs.

**Usage**:
```bash
# Run tests with database flush between each test
SS_PHPUNIT_FLUSH=1 vendor/bin/phpunit

# Run tests without database flush (faster, but tests may interfere)
SS_PHPUNIT_FLUSH=0 vendor/bin/phpunit
```

**Default behavior**: When not set, Silverstripe defaults to flushing the database between tests (equivalent to `SS_PHPUNIT_FLUSH=1`).

**Recommendation**: Keep `SS_PHPUNIT_FLUSH=1` for most test suites to ensure test isolation. Only disable (`SS_PHPUNIT_FLUSH=0`) for specific performance-critical test runs where you have verified test independence.

**Note**: This setting works in conjunction with Silverstripe's test database configuration. Ensure `SS_DATABASE` or the test database configuration in `phpunit.xml` is properly set up.

## Cache-related test failures

### Radical Cache Reset

When `ddev build` or PHPUnit tests fail with the error:
```
LogicException: getItemPath returned null
```

This typically indicates a corrupted or stale Silverstripe cache state.

**Resolution procedure**:

1. **Manually clear the cache directory**:
   ```bash
   rm -rf silverstripe-cache/*
   ```

2. **Restart the build process**:
   ```bash
   ddev build
   ```

3. **Re-run tests**:
   ```bash
   vendor/bin/phpunit
   ```

**Why this works**: The `LogicException: getItemPath returned null` error often occurs when Silverstripe's manifest cache or template cache contains stale references that no longer match the current file system state. A complete cache flush forces Silverstripe to rebuild all caches from scratch.

**Note**: The `silverstripe-cache/` directory requirement for local DDEV development is documented in the [new-silverstripe-project skill](../../skills/new-silverstripe-project/SKILL.md). Ensure this directory exists (gitignored) in the project root and is writable.

## Common test failure patterns and resolutions

| Error Pattern | Likely Cause | Resolution |
|---|---|---|
| `LogicException: getItemPath returned null` | Stale manifest or template cache | `rm -rf silverstripe-cache/*` then `ddev build` |
| Database connection failures in tests | Incorrect test database configuration | Verify `SS_DATABASE` and phpunit.xml settings |
| Class not found in tests | Missing autoload or stale cache | `composer dump-autoload` + cache flush |
| Template not found errors | Stale template cache | Clear silverstripe-cache and rebuild |
| Permission denied on cache writes | Incorrect directory permissions | `chmod -R 777 silverstripe-cache` |

## Verification checklist

After applying a cache reset:

1. [ ] Build completes without errors: `ddev build`
2. [ ] Tests pass: `vendor/bin/phpunit`

## References

- [Silverstripe 6 Testing Documentation](https://docs.silverstripe.org/en/6/developer_guides/testing/#caching)
- Silverstripe Framework cache handling: The framework uses the cache directory for manifest caching, template caching, and other performance optimizations that can become stale during development and testing.
