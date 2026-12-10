---
name: agent-task-prompt
description: >-
  Compose a ready-to-paste task prompt for an external coding agent (JetBrains Air in PhpStorm, Codex, Claude
  Code, Mistral Vibe, or similar). The prompt makes the agent check whether it already runs inside a git worktree,
  set up its own worktree when started from the main checkout, respect the shared netwerkstatt-ai-guidelines
  symlink, read the project profile and feature backlog, and ask clarifying questions instead of guessing.
---

# Agent task prompt

Use this skill when the user wants to hand a development task to an external coding agent. The output is a single
prompt the user can paste into the agent. JetBrains Air in PhpStorm is the default target, but the same prompt works
for Codex, Claude Code, Mistral Vibe, and similar agents; only the worktree mechanism differs (see below).

## Inputs

- **Task**: take the task from the skill argument or from the preceding chat. If no concrete task is given, ask the
  user for it before composing the prompt.
- **Target agent**: default to JetBrains Air.
- **Prompt language**: default to the language of the current chat. If these guidelines are shared with colleagues who
  work in another language, ask the user which language the prompt should use. Skill files, code, comments, and
  technical documentation always remain in English.

## Required sections of the generated prompt

### 1. Context check before any work

Tell the agent to determine first whether the current directory is the main checkout or an existing worktree:

- A worktree has a `.git` **file** (a gitdir pointer); the main checkout has a `.git` **directory**.
- `git worktree list` shows every registered worktree and which one is current.
- If the agent already runs inside a worktree (for example one created by JetBrains Air's own worktree support), it
  must work in **this** worktree and on **its** branch. Never create a new worktree from inside a worktree.
- If the agent runs in the main checkout, it must create its own worktree: fetch first (`git fetch origin`), then
  add a worktree on a new feature branch based on the current `origin/main`. Do not base work on a stale branch and
  do not carry over uncommitted changes from other worktrees.

### 2. Worktree setup

- Check the shared guidelines symlink `.ai/netwerkstatt-ai-guidelines`. If it is broken, point it temporarily at the
  shared clone (for example `~/dev/netwerkstatt-ai-guidelines`) for the duration of the work. Do not commit this
  local symlink change and restore the original state before finishing.
- Copy the `.env` file from the main checkout into the worktree when it is not committed to Git.
- For Silverstripe projects, build the theme (Vite manifest) before `ddev db:build`, then run the database build so
  the checkout is ready for local browser work.
- Read `.ai/project-profile.yml`, the project `AGENTS.md`, and additive rules from `.ai/rules/`. Load the shared
  skills `project-governance`, `silverstripe-common`, and the CMS-version skill (for example `silverstripe-6`).
- Use the tools and quality commands declared in the project profile, through the project's `ddev` wrappers. Never
  modify vendor code.

### 3. Feature backlog and clarifying questions

- If the project has a feature backlog (for example `docs/feature-backlog.md`) or a backlog path configured in the
  project profile, read it for context, priorities, and open decisions related to the task.
- When the task, scope, or acceptance criteria are ambiguous, ask the user clarifying questions instead of guessing.

### 4. General requirements and deliverables

- Stay within the stated scope. All page, asset, and case-study writes remain drafts; the agent never publishes or
  deploys.
- Keep comments, technical documentation, and commit messages in English.
- Add regression tests for new behaviour and run the project's declared quality commands locally before reporting.
- Deliver the work on the agent's own feature branch and report the branch, changed files, checks performed, and open
  points. Do not publish or deploy outside the project's normal merge and deployment workflow.

## Reference example

Put the task itself at the top of the prompt with a similar level of detail as this condensed reference: what already
exists, what is still missing, general requirements, and the expected deliverables.

> Extend the netwerkstatt MCP integration with the missing asset search, retroactive case-study image assignment, and
> Elemental block checks.
>
> Worktree setup
> - First check whether this checkout is the main checkout or already a worktree. If you already run in a worktree
>   (for example created by JetBrains Air), use this worktree and its branch; do not create another worktree from
>   inside a worktree. Otherwise create your own worktree on a freshly fetched, current main commit.
> - Check the shared guidelines symlink `.ai/netwerkstatt-ai-guidelines`; if broken, fix it temporarily and restore
>   it before finishing without committing the change.
> - Read `.ai/project-profile.yml`, `AGENTS.md`, `.ai/rules/`, and the skills `project-governance`,
>   `silverstripe-common`, and `silverstripe-6`.
>
> Already existing
> - `asset_upload` supports the optional `folder_path` parameter and creates the folder structure.
> - `case_study_create_draft` can set the feature image and ordered gallery images.
>
> Still needed
> 1. `asset_list`: read-only listing of uploaded assets with filters for folder, file type, and search text;
>    paginated results with total count and offset; respect Silverstripe permissions and the draft/live context.
> 2. `case_study_update_draft`: update an existing unpublished case-study draft with a feature image and an ordered
>    list of gallery image IDs; validate IDs, types, and permissions; keep gallery order.
> 3. `page_get`: include the Elemental area's blocks in order (ID, type, title each) so starter templates can be
>    verified; do not touch the vendor code of the generic PageTools.
> 4. `asset_delete`: delete a single asset by ID after checking `canDelete` and draft/live status; prevent deletion
>    of assets used on published pages.
>
> General requirements
> - All writes remain drafts; the MCP never publishes content.
> - Update MCP tool descriptions and agent instructions, add regression tests, keep comments and commit messages in
>   English.
> - Deliver on your own feature branch and report branch, changed files, checks performed, and open points. Do not
>   publish or deploy outside the normal merge and deployment workflow.
