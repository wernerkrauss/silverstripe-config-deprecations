---
name: code-audit-deep
description: >-
  Load for a deep audit of own code, custom modules, or forks in Silverstripe projects: test quality, security (ORM
  instead of raw SQL), ORM tuning with current Silverstripe methods, structured data including test coverage,
  architecture. Sub-skill of code-audit — check the baseline (CI/PHPStan) first.
---

# Deep Code Audit

Deep audit of code, modules, or forks. Prerequisite: `code-audit` has already checked the baseline (CI, PHPStan level, tests present). For forks, first pull the diff against upstream and identify own changes.

## Areas to check

### 1. Tests — quality, not just existence

- Do tests cover meaningful paths (happy path + error cases + edge cases), not just trivial getters?
- Test isolation: no dependencies on production data/DB state, fixtures instead of hardcoded IDs?
- Meaningful assertions (concrete values instead of context-free `assertTrue($x)`)?
- Coverage of critical logic (security-relevant paths, permissions, payment/order flows)?
- Silverstripe-specific: `SapphireTest` used correctly, `required_extensions`/`extra_dataobjects` where needed, clean test DB?

### 2. Security

- **ORM rule (default):** everywhere `DataObject::get()`, `DataList`, ORM methods. Raw SQL only for a compelling reason — then with a justifying comment and bound parameters (`DB::query($sql, $params)`), never string concatenation with user input.
- XSS: let templates escape `$Var` (Silverstripe escapes by default), use `|RAW` only deliberately; in PHP use `Convert::raw2xml()` etc. correctly.
- CSRF: forms via `Form`/`FormRequestHandler` with correct SecurityID handling.
- Secrets: no credentials/keys committed in code or config YAML (check `.env` vs. `.env.example`, `SS_` variables).
- Permissions: check `canView`/`canEdit`/`canCreate`/`canDelete` on DataObjects, never expose sensitive data without a rights check.
- Deserialization, file uploads (whitelist, MIME), redirects (internal targets only).

### 3. Silverstripe ORM tuning (current methods)

- Identify outdated calls: e.g. `DataObject::get_one()` → `DataObject::get()->byID()` / `->one()`; direct `DB::query` on DataObjects → DataList; `->filter()` with correct modifiers (`PartialMatch`, `ExactMatch`).
- Avoid N+1: check where relations are accessed in loops — are they eager-loaded or cached where appropriate (e.g. `DataList` caching / eager loading in SS5/SS6)?
- Keep `Versioned` stages (`Stage`/`Live`) separate where relevant.
- Extensions/hooks wired cleanly (`$extensions`, `updateCMSFields`, etc.), no business logic in controllers that belongs in the model.

### 4. Structured data & frontend hooks

- Is structured data (Schema.org / JSON-LD) present where it makes business sense (Organization, LocalBusiness, Article, Breadcrumb, Event, Product)?
- **Important:** are structured data and meta tags (title, description, canonical, OG tags) covered in tests (assertions on rendered JSON-LD output / meta HTML)?
- Delegate the rest to `web-standards` and `frontend` (accessibility, Core Web Vitals, responsive behavior).

### 5. Architecture & maintainability

- Model/controller/template separation respected? No logic piled into templates or controllers?
- Config API (`Config::modify()` / YAML) instead of hardcoded values?
- Duplicates detected; naming conventions consistent?
- For custom modules: additionally see `silverstripe-module` (Composer package vs. project code, SS5/SS6 support, README, license).

## Output

Audit report as Markdown:

1. Summary (overall impression, top 3 findings)
2. Findings grouped by area, each as `severity | file:line | finding | suggestion`
3. Brief positive notes (what is good — relevant for fork assessment)
4. Prioritized next steps

For architecture decisions with lasting consequences: propose an ADR via the `adr` skill.
