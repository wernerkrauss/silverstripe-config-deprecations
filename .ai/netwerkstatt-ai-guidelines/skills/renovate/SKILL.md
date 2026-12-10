---
name: renovate
description: >-
  Configure Renovate Bot for netwerkstatt Silverstripe projects (yarn pinning for Vite themes, theme
  exclusion for legacy projects) and define how dependency-update PRs are reviewed, merged, verified,
  and documented per project.
---

# Renovate Bot

Use this skill when a task configures Renovate for a project, triages or merges Renovate PRs, or sets up
the regular cross-project PR scan. Load `references/renovate-bot.md` for the per-project configuration
table, the merge runbook, and the documentation template.

## Configuration rules

- Renovate config lives in `renovate.json` at the repository root. If the repo's `.gitignore` ignores root
  files (legacy Silverstripe 3 layout with `/*`), add an explicit `!/renovate.json` exception.
- **Vite projects** (new frontend builds): pin yarn classic so Renovate does not migrate to yarn berry —
  set `"constraints": { "yarn": "1.22.22" }` in `renovate.json` and add `"packageManager": "yarn@1.22.22"`
  to every theme `package.json` that uses Vite. Keep the yarn version in sync with the project's DDEV
  setup (`.ddev/config.yaml` `nodejs_version` and the `node_version` input of the CI workflow).
- **Legacy projects** (webpack/grunt/sass theme, `dist` committed to git): exclude the theme from
  Renovate via `"ignorePaths": ["themes/**/package.json"]` (plus `"package.json"` at root when the
  frontend manifest lives there, e.g. maicom). Only composer (backend) PRs should be created. For
  monorepos, scope the path to the app directory (e.g. `code/silverstripe/themes/**/package.json`).
- Keep composer and frontend PRs as separate groups when both are managed (see `packageRules` with
  `matchFileNames` in the reference).
- Never commit webhooks, tokens, or secrets to `renovate.json`; self-hosted Renovate credentials stay on
  the Renovate host.

## Merging PRs

For every Renovate PR, in this order:

1. **Check CI** — the PR must have a green pipeline (the reusable CI from `netwerkstatt-deploy-action`).
2. **Review the diff** — composer PRs: check the update registry notes and breaking changes; frontend PRs
   (Vite projects only): run `yarn install` and `yarn build` locally and verify the manifest/dist output.
3. **Test** — run the test suite locally or rely on CI; for frontend changes also verify the built assets.
4. **Merge** the PR (squash/merge per project convention), which triggers the deploy pipeline on the
   default branch.
5. **Verify** — confirm the deployment succeeded (GitHub Actions run / Discord notification) and spot-check
   the site; for frontend changes the deployed `dist` must match the PR.
6. **Close obsolete PRs** — when a change is superseded or the file is now excluded by `ignorePaths`,
   close the PR with a short comment instead of merging.
7. **Delete the branch** after merge/close (`gh pr close --delete-branch` or via the API).
8. **Document** — log the action per project with a timestamp (see below).

## Documentation of merges

Log every merged/closed Renovate PR per project with date, project, PR number/title, and action taken:

- Preferred: an entry in the project's changelog (`CHANGELOG.md` or `docs/changelog.md`).
- Interim solution: a document in the **Netwerkstatt Docs** (Outline) collection via the MCP connector
  `connector_netwerkstatt_docs_c5a9` — one "Renovate log" document per project (or one collection with a
  document per project), created/updated with `create_document` / `update_document`. Use the template in
  `references/renovate-bot.md`.

## Regular scanning

Scan all projects regularly for open Renovate PRs, e.g. with the GitHub CLI:

```bash
for repo in wernerkrauss/hp-netwerkstatt wernerkrauss/dv-idee ...; do
  gh pr list --repo "$repo" --label renovate --state open --json number,title,headRefName,createdAt
 done
```

or via the GitHub search API (`connector_github_app.search_pull_requests`) with `label:renovate is:open`.
Then work through the merge runbook above and log each action.

## Safety

Renovate PRs are dependency updates, not reviewed feature changes — still require a green CI and a human
merge decision. Never auto-merge without the checks above. Never store credentials in the repository.
