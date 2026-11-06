---
name: silverstripe-quality
description: >-
  Select and run Silverstripe quality checks, including linting, PHPStan, Rector, PHPUnit, Composer validation, and
  frontend builds.
---

# Quality workflow

Read the project profile and use its commands. Typical checks include Composer validation, linting, static analysis,
Rector dry-run, PHPUnit, Silverstripe build, and the frontend production build.

Before adding temporary test or diagnostic code, use the project's Silverstripe-aware REPL (`ddev tinker` when it is
backed by `pstaender/ssshell`) for a focused read-only check of API availability, return values, query results, or
configuration. Treat the result as a hypothesis check, not as a substitute for PHPUnit, static analysis, or the
configured build and quality workflow. Keep any REPL session data-safe and limited to development data.

Run Rector immediately after generating or substantially changing PHP code, especially when using Silverstripe APIs
or upgrading legacy code. Run it again after follow-up changes and before the final quality checks; frequent Rector
runs are preferred because generated code may use an API shape that Rector can modernise automatically. Use the
project profile's Rector command and configuration, and inspect the resulting diff before continuing.

Fix root causes before changing baselines or suppressing findings. Do not run automated fixers on vendor or generated
artifacts. Report pre-existing failures separately from regressions.

If the same failure or implementation problem recurs across multiple attempts, or changes begin to undo and recreate
one another, stop iterating and ask the user to review the situation before making further changes.
