---
name: code-audit-pr-review
description: >-
  Load when reviewing a PR before merging in Silverstripe projects. Fast, repeatable review workflow: CI/quality
  status, diff scope, security quick check, test coverage of the change, then a merge recommendation. Sub-skill of
  code-audit.
---

# PR Review (before merging)

Fast, repeatable review of a pull request. Goal: a consistent merge decision, no regressions waved through.

## Workflow

### 1. Status & baseline

- PR CI status: all checks green (PHPStan, lint, PHPUnit, frontend build)? If red: merge blocked until green, unless there is a documented exception.
- Briefly confirm the project's `code-audit` baseline (PHPStan level, test setup in place).

### 2. Limit the diff scope

- What does the PR actually change? Review only relevant files, not the whole repo.
- Separate refactoring from business logic changes (if both are in the PR: note it, recommend separate PRs if large).
- Treat changes to config, `.env.example`, migrations, `composer.json` separately.

### 3. Checklist per change

- **Security:** ORM instead of raw SQL (raw SQL only with justification + bound parameters)? No secrets in the diff? Rights checks (`canView`/`canEdit`) on new/changed data flows? Template output escaped properly?
- **Tests:** new/changed logic covered by tests? Tests meaningful (not trivial)? Existing tests adjusted where behavior changed?
- **Silverstripe:** current ORM methods used? No N+1 introduced? Config instead of hardcoded? `can*()` methods consistent?
- **Structured data / meta:** if SEO-relevant templates changed — JSON-LD/meta output and their tests checked too?
- **Breaking changes:** API/config changes backward compatible or clearly marked as breaking (changelog/upgrade notes)?
- **Docs/ADR:** architecture decision with lasting consequences → ADR present or at least documented in the PR?

### 4. Decision

Give a merge recommendation with a short rationale:

- **merge** — CI green, checklist satisfied
- **merge with notes** — only `info` findings open
- **changes requested** — `critical`/`warning` findings that must be fixed before merging
- **blocked** — CI red or a security finding

Findings format: `severity | file:line | finding | suggestion`. Do not blame pre-existing technical debt outside the diff scope on the PR — at most note it as `info`.
