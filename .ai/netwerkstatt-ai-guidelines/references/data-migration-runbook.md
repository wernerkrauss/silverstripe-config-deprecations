# Silverstripe data migration runbook

Use this runbook for upgrade-specific data changes. Copy it into the project's configured documentation path and fill
in the actual tasks, commands, expected output, and verification queries.

## Rules

- Keep schema/cache rebuilding separate from data migration tasks.
- Run migrations against a restorable database copy first.
- Make tasks idempotent where possible and never silently discard unmatched records.
- Preserve legacy tables until the migration is verified and rollback is no longer needed.
- Capture the output of every task and verify the affected draft, live, and version tables.
- For one-shot migrations, record source counts before execution and document the clean-database procedure for reruns.

## Project task sequence

| Order | Task | Command | Expected output | Verification query/result |
|---:|---|---|---|---|
| 1 | Build schema/configuration | `<command>` | `<expected result>` | `<query or check>` |
| 2 | `<migration task>` | `<command>` | `<created/skipped/broken counts>` | `<source/target counts>` |

## Before each migration

- Confirm the database sync, backup/restore point, branch, and working tree.
- Confirm the task is registered and the target schema exists.
- Capture source row counts and identify draft/live/versioned tables.

## After each migration

- Paste the actual task output into the project runbook.
- Compare source and target counts; explain every difference.
- Check representative CMS and frontend records, including unpublished and published content.
- Record whether the task is rerunnable or requires a fresh database sync.

## Final verification

- Run the build/configuration step again where required.
- Sweep representative URLs for every page type and compare HTTP status and important rendering.
- Test CMS login, editing, publishing, permissions, locales, forms, assets, and integrations.
- Keep migration code until all environments have migrated successfully, then remove one-shot code deliberately.

## Sources

The evidence-gate, idempotency, row-count, and draft/live verification guidance was selectively adapted from:

- [jsirish/silverstripe-skills — SS5 data migration](https://github.com/jsirish/silverstripe-skills/tree/main/skills/ss5-data-migration)
- [jsirish/silverstripe-skills — SS6 data migration](https://github.com/jsirish/silverstripe-skills/tree/main/skills/ss6-data-migration)
- [muskie9/agents — SS6 data migration](https://github.com/muskie9/agents/tree/main/skills/ss6-data-migration)
