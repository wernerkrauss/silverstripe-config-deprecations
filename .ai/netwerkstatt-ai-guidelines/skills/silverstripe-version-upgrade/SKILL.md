---
name: silverstripe-version-upgrade
description: >-
  Plan and execute controlled Silverstripe major-version upgrades, including assessment, dependency and module
  migration, configuration and data migration, verification, and rollback.
---

# Silverstripe version upgrade

Use this skill for SS4→SS5, SS5→SS6, and later major-version upgrades. For SS3→SS4, use the dedicated migration
workflow because that upgrade changes the project structure more fundamentally. Always load the current CMS-version
skill as well.

Treat the upgrade as a migration project with explicit evidence gates:

1. Record the current branch, clean/dirty working tree, CMS/PHP/module versions, known failures, database/assets
   backup status, and a smoke-test baseline.
2. Create the module migration matrix before changing `composer.json`. Decide explicitly between direct upgrade,
   intermediate release, replacement, maintained fork, temporary removal, or permanent removal with accepted feature
   impact.
3. Consult the relevant `SS4 → SS5` or `SS5 → SS6` section in `references/silverstripe-update-registry.md` for known
   package transitions, replacement modules, migration tasks, data checks, and recurring migration patterns. Reuse
   applicable findings as starting points, then verify them against the current project and add or update reusable
   findings with evidence and a verification date.
4. Keep the legacy application available as a reference where practical. Compare representative URLs, CMS journeys,
   templates, assets, localisation, and permissions against the upgraded application.
5. Separate dependency, configuration, code, and data migration. Run Rector early and repeatedly, always review its
   diff, and use raw SQL or dedicated migration tasks when old ORM models no longer represent legacy tables. Point the
   Rector Silverstripe level set at the **target** CMS version and verify it matches the upgraded `composer.json`;
   see `references/rector.md`.
6. Make data migrations idempotent where possible. Keep `dev/build` separate from migration tasks, record task output,
   and verify source/target row counts, including draft, live, and version tables where applicable.
7. Validate Composer, database/configuration build, linting, static analysis, Rector dry-run, tests, frontend
   development and production builds, CMS smoke tests, multilingual content, assets, security, and rollback.

Do not treat a successful build, an empty error output, or a single working page as proof of a successful upgrade.
Preserve the actual command output, row-count checks, HTTP results, and unresolved differences. If repeated attempts
cycle around the same failure, stop and ask the user to review before continuing.

Load `references/module-migration-matrix.md`, `references/data-migration-runbook.md`, and
`references/silverstripe-update-registry.md` for the reusable templates and shared update knowledge.

Before closing the upgrade, update the relevant registry section with reusable package transitions, replacement
decisions, required tasks, verified data/SQL findings, and Rector gaps. When a manual transformation recurs and no
suitable Rector rule exists, record before/after examples and request an actionable issue for the local or upstream
`silverstripe-rector` project. Ask the user to create the issue when the agent cannot do so within the authorized
checkout; do not silently repeat an untracked manual workaround.

## Sources

This workflow was reviewed against and selectively adapted from:

- [jsirish/silverstripe-skills](https://github.com/jsirish/silverstripe-skills), especially
  `skills/silverstripe-version-upgrade/SKILL.md` and its code-quality/data-migration references.
- [muskie9/agents](https://github.com/muskie9/agents), especially its overlapping Silverstripe upgrade and
  data-migration skills.

These repositories are reference material, not normative project rules. Project profile, repository safety rules, and
the installed Silverstripe/PHP versions take precedence.
