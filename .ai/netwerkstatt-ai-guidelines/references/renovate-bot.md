# Renovate Bot reference

Companion to `skills/renovate/SKILL.md`. English technical documentation.

## Per-project configuration (current state)

| Project | GitHub repo | Frontend | renovate.json |
| --- | --- | --- | --- |
| netwerkstatt | wernerkrauss/hp-netwerkstatt | Vite (`themes/netwerkstatt`) | `constraints.yarn: 1.22.22`; theme sets `packageManager: yarn@1.22.22` |
| dv-idee | wernerkrauss/dv-idee | webpack 5 (legacy) | `ignorePaths: themes/**/package.json` |
| maicom | wernerkrauss/maicom | webpack 4 at root package.json (legacy, untracked locally) | `ignorePaths: ["package.json", "themes/**/package.json"]` |
| camping-hallstatt | wernerkrauss/camping-hallstatt | webpack 5 (legacy) | `ignorePaths: themes/**/package.json` |
| regis | wernerkrauss/regis | legacy sass template | existing `ignorePaths` extended with `themes/**/package.json` |
| gruenerbaum | wernerkrauss/seehotel-gruenerbaum | webpack 5 (legacy) | `ignorePaths: themes/**/package.json` |
| mavijolu | wernerkrauss/mavijolu | Vite (`themes/mavijolu`, `themes/mytheme`) | `constraints.yarn: 1.22.22`; both themes set `packageManager: yarn@1.22.22` |
| fav-gymbadischl | wernerkrauss/fav-gymbadischl | Vite (`themes/fav`) | `constraints.yarn: 1.22.22`; theme sets `packageManager` (branch `ci/deploy-action`) |
| salzkammergut-guides | wernerkrauss/salzkammergutguides | Vite (`themes/guides`, `themes/mytheme`) | `constraints.yarn: 1.22.22`; both themes set `packageManager` (branch `ci/deploy-action`) |
| sunflowers (gustav) | GitLab | webpack 5 in `code/silverstripe` (legacy) | root `renovate.json`: `ignorePaths: code/silverstripe/themes/**/package.json` (applies once Renovate covers the repo) |
| nepomukamps | wernerkrauss/nepomukamps (SS3) | grunt (legacy) | `ignorePaths: themes/**/package.json` + `.gitignore` exception `!/renovate.json` |

## yarn / DDEV sync rules

- Vite themes use **yarn classic 1.22.22** (`yarn.lock` v1 format). Renovate must stay on yarn 1 — set
  `constraints.yarn` in `renovate.json` **and** `"packageManager": "yarn@1.22.22"` in the theme
  `package.json` (Corepack pin for local dev). Missing either one lets Renovate or Corepack switch to
  yarn berry and break the lockfile workflow.
- Keep Node in sync: `.ddev/config.yaml` `nodejs_version` (local dev) should match the `node_version`
  input of the CI workflow in `.github/workflows/deploy.yml` (e.g. netwerkstatt/fav: 24, guides: 22,
  camping: 18 for the webpack build).
- Legacy projects: no yarn constraint needed; the theme is excluded entirely.

## Merge runbook (per PR)

1. CI green on the PR (reusable CI from `netwerkstatt-deploy-action`).
2. Review diff; for composer PRs consult `references/silverstripe-update-registry.md` for breaking changes.
3. Frontend PRs (Vite projects): `yarn install && yarn build` locally, verify `dist/.vite/manifest.json`.
4. Merge (project convention: squash or merge commit).
5. Verify the triggered deployment on the default branch succeeded (Actions run / Discord notify) and
   spot-check the site; frontend changes must ship the rebuilt `dist`.
6. Close superseded/excluded PRs with a comment instead of merging.
7. Delete the PR branch (`gh pr close <n> --delete-branch` / `--delete-branch` on merge).
8. Log the action (template below).

## Logging template (per project, with timestamp)

```markdown
## 2026-08-14 — Renovate PR #42 "Update dependency vite to v8" (mavijolu)
- CI green, diff reviewed, `yarn build` verified locally
- Merged (squash), branch deleted
- Deploy on master succeeded (run #...), site spot-checked
```

- Store in the project changelog (`CHANGELOG.md` / `docs/changelog.md`), or — until projects have one —
  in Netwerkstatt Docs (Outline) via MCP connector `connector_netwerkstatt_docs_c5a9`:
  `list_collections` to find/create a "Renovate" collection, then `list_documents` /
  `create_document` / `update_document` with one log document per project (title e.g.
  "Renovate log — mavijolu").

## Regular scan

```bash
# all repos, open renovate PRs
for repo in $(gh repo list wernerkrauss --limit 100 --json name --jq '.[].name'); do
  gh pr list --repo "wernerkrauss/$repo" --label renovate --state open \
    --json number,title,headRefName,createdAt,url --jq "map(. + {repo: \"$repo\"})"
done
```

Or GitHub search API via `connector_github_app.search_pull_requests`:
`is:open label:renovate user:wernerkrauss`.
