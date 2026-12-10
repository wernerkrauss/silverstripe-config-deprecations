---
name: code-audit
description: >-
  Load when auditing project code (own code, custom modules, forks) or reviewing/merging PRs in Silverstripe projects.
  Always checks the quality baseline first (CI, PHPStan, lint, tests), clarifies scope, then routes to the sub-skills
  code-audit-deep, code-audit-pr-review, or code-audit-phpstan.
---

# Code Audit (Silverstripe)

General entry point for code audits. Do not run the whole audit here — steer the workflow and delegate to the sub-skills.

## When to load

- Auditing own code, custom modules, or forks (full codebase or diff against upstream)
- Reviewing a PR before merging
- Assessing overall project quality (CI/PHPStan/tests first)
- Raising the PHPStan level

## Workflow (always in this order)

### 1. Check the quality baseline (before any audit)

Before judging code findings, verify the foundation:

- CI present and green? Check `.github/workflows/` — do PHPStan, lint (CS-Fixer/PHPCS), PHPUnit, and optionally the frontend build run?
- `phpstan.neon` / `phpstan.neon.dist` present? At which level? (Silverstripe: level 4–5 is realistic, see `code-audit-phpstan`)
- Linting configured? (`.php-cs-fixer.php`, `phpcs.xml`)
- `composer.json` scripts for `lint`, `stan`, `test` present?
- Test suite present and meaningful? (`tests/` or `src/Tests`, `phpunit.xml.dist`)
- For custom modules/forks: `composer.json` valid (`composer validate`), CI in the module repo itself?

**Rule:** if something is missing from the baseline, that is the first finding (severity "critical" or "warning", depending on impact) — never skip it silently.

### 2. Clarify scope

- Whole project/module or just a diff (e.g. fork vs. upstream, PR branch vs. main)?
- Which layers are in scope: security, tests, architecture, performance, frontend / structured data?
- For forks: use `git diff upstream/...` as the audit basis and separate own changes from upstream state.

### 3. Delegate to a sub-skill

| Sub-skill | When |
|---|---|
| `code-audit-deep` | Deep audit of code/modules/forks: tests, security, ORM, structured data, architecture |
| `code-audit-pr-review` | Fast, repeatable review before merging a PR |
| `code-audit-phpstan` | Raising the PHPStan level (in Silverstripe typically to level 4 or 5) |

### 4. Report findings

Always use the same format (see below), close with an overall assessment and next steps.

## Rules shared by all audits

- **Finding format:** `severity | file:line | finding | reason | suggestion`
- **Severities:** `critical` (security hole, data loss, production bug), `warning` (unclean, technical debt, missing tests), `info` (style, optional improvement)
- **Silverstripe security default:** always use the ORM (`DataObject::get()`, `DataList` filters, etc.). Raw SQL only when truly necessary — then with a justification comment and bound parameters, never string concatenation with user input.
- No finding without a location. If something was checked "everywhere", name the areas checked.
- Separate existing technical debt from new code (especially in PRs/diffs).

## Related skills (load additionally when relevant)

- `silverstripe-quality` — which quality tools run, commands
- `silverstripe-common` — architecture, security, performance rules across versions
- `silverstripe-module` — assessing custom modules/forks (code vs. Composer package)
- `web-standards` / `frontend` — frontend audit, structured data, SEO, accessibility
- `project-governance` — documentation, ADR, safety rules
- `adr` — when the audit surfaces architecture decisions with lasting consequences
