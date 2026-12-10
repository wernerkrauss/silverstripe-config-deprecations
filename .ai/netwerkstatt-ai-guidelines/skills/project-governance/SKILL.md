---
name: project-governance
description: >-
  Apply netwerkstatt project workflow, documentation, decision-record, safety, and quality rules to software
  development tasks.
---

# Project governance

Read the project profile before making assumptions about CMS version, PHP version, frontend tooling, commands, or
deployment. Preserve unrelated working-tree changes.

## Required practices

- Before starting any work in a repository, fetch and pull the current remote branch (e.g. `git fetch origin && git pull --rebase origin <branch>`) so the local state matches GitHub. Never assume the local checkout is up to date; remote may have moved (other agents, renovate PRs, manual pushes).
- Before pushing or relying on CI, run the project's CI/quality commands locally and make sure they pass; report local failures before interpreting GitHub Actions results. For Silverstripe projects, always run tests locally via `ddev phpunit` (the ddev tools also set the required DB permissions).
- Run project tooling through ddev instead of invoking host binaries directly: use `ddev composer`, `ddev db:build`, `ddev phpunit`, and equivalent `ddev ...` wrappers. The project's ddev config provides the correct PHP version, services, and DB permissions; do not call `composer`, `php`, or database clients on the host unless the project profile explicitly says otherwise.
- Legacy projects that do not meet the current quality standard may have their GitHub CI disabled temporarily; bring SS6 projects up to the standard later.
- Explain the implementation approach before changing code for a large feature, refactoring, migration, or upgrade.
- Create an ADR for an architectural or long-lived decision. Do not create ADRs for routine local implementation
  details.
- Keep code, comments, shared skills, and technical documentation in English unless the project profile says otherwise.
- Prefer tests before implementation when changing behaviour.
- Use the project's declared quality commands and report failures separately from pre-existing failures.
- After generating or substantially changing PHP code, run the project's Rector command early and repeat it after
  follow-up changes. Inspect its diff and keep Rector in the normal development loop, not only as a final check.
- Never modify vendor code manually.
- Move or rename files with `git mv` instead of deleting them and writing them again at the new path, so Git keeps
  the rename in its history and diffs/blame stay meaningful.
- Stop before destructive or externally visible actions when the target or authorization is unclear.
- If repeated attempts reproduce the same failure or changes begin to cycle, stop and ask the user to review the
  situation before continuing.

## Git worktrees

Use Git worktrees to give parallel coding agents (for example, agents launched through JetBrains Air in PhpStorm)
separate checkouts and branches. Assign one focused task to each agent/worktree, and tell each agent the intended base
branch and its scope so they do not edit the same files unnecessarily. Before starting, check the main checkout and
the new worktree status so user changes are preserved. Agents should commit their work on their own task branch and
report the branch and summary; review and integrate each branch through the project's normal merge or cherry-pick
workflow. Resolve conflicts in a deliberate integration step. Remove a worktree only after its changes are integrated
or intentionally discarded and its status is clean; never remove another agent's worktree or discard uncommitted
changes as cleanup. For a single sequential task, a worktree is optional.

When setting up a worktree for a Silverstripe project, build both the theme and the database so the checkout is ready
for local browser work. If the project uses Vite and its manifest is not committed to Git, build the theme before
running `db:build`; error-page rendering during the database build can fail when the Vite manifest is missing.
Copy the `.env` file from the main checkout into the new worktree (it is usually not committed to Git) so ddev picks
up the project's own configuration, for example database credentials, without manual re-entry. Rebuild the worktree
database from scratch (`ddev db:build`) and populate it with the project's dev fixtures/mock data instead of
importing live data — see the fixture guidance in `silverstripe-common`.

## Completion

Before reporting completion, summarize changed files, validation performed, unresolved risks, and any recommended
follow-up. If the task is release-related, load the `go-live` skill.
