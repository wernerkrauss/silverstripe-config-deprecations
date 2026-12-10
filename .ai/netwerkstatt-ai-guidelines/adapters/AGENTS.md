# netwerkstatt project adapter

Read `.ai/project-profile.yml` in the project's repository root first and use the pinned netwerkstatt AI
Rules version. Select the matching shared skills:

1. `project-governance` for all work.
2. `silverstripe-common` and exactly one of `silverstripe-4`, `silverstripe-5`, or `silverstripe-6` for Silverstripe
   work.
   Also load `silverstripe-i18n` when the task involves internationalisation, localisation, translated content,
   locales, or Fluent.
   For Silverstripe module or dependency updates, also consult `references/silverstripe-update-registry.md`.
3. `frontend` when frontend files or asset builds are involved.
   Load `web-standards` for new website projects, public-facing frontend or CMS changes, or a pre-go-live website
   analysis.
4. `silverstripe-module` when extracting or designing reusable module functionality.
5. `silverstripe-version-upgrade` for major upgrades, plus the relevant version-specific upgrade skill such as
   `silverstripe-upgrade-5-to-6`. For SS4 upgrades, plan the supported SS4-to-SS5 step before continuing to SS6.
6. `go-live` for release, deployment, staging approval, or production launch work. Load `deployment` when setting
   up, adapting, or reviewing the GitHub Actions + Deployer pipeline itself (workflows, `deploy.php`, GitHub
   Environment variables and secrets).
7. `renovate` when configuring Renovate Bot for a project or triaging, merging, and documenting
   dependency-update PRs (yarn pinning for Vite themes, theme exclusion for legacy projects, per-project
   merge log in the changelog or Netwerkstatt Docs via MCP). See `references/renovate-bot.md`.
8. `agent-task-prompt` when handing a development task to an external coding agent such as JetBrains Air,
   Codex, or Claude Code, so the generated prompt covers the worktree check and setup, the shared guidelines
   symlink, project context, and clarifying questions.

Use project-specific rules and safety constraints before shared recommendations. Keep code and shared technical
documentation in English unless the project explicitly states otherwise.

When a selected skill refers to a project document, resolve the configured path from the profile and read it before
acting. Use the profile's declared commands for validation; do not invent production or deployment commands.

After loading the shared skills, load project-specific additive rules from `.ai/rules/` when that directory exists.
Project rules may narrow or extend shared guidance, but must not weaken safety, authorization, or release controls.
