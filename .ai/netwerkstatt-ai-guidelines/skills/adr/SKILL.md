---
name: adr
description: >-
  Create or update Architecture Decision Records when a Silverstripe or project decision has lasting architectural
  consequences.
---

# Architecture Decision Records

Suggest an ADR when a decision affects architecture, dependencies, deployment, data, public APIs, module
boundaries, frontend architecture, or future maintenance.

Store records in the project's configured ADR directory. Use a sequential filename such as
`0001-use-vite-for-frontend-assets.md`.

Each ADR must contain:

- Status
- Context
- Decision
- Alternatives considered
- Consequences
- Date and, when useful, affected projects or versions

Do not rewrite an accepted ADR silently. Supersede it with a new ADR and link both records.
