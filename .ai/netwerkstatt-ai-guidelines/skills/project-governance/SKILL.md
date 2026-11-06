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

- Explain the implementation approach before changing code for a large feature, refactoring, migration, or upgrade.
- Create an ADR for an architectural or long-lived decision. Do not create ADRs for routine local implementation
  details.
- Keep code, comments, shared skills, and technical documentation in English unless the project profile says otherwise.
- Prefer tests before implementation when changing behaviour.
- Use the project's declared quality commands and report failures separately from pre-existing failures.
- After generating or substantially changing PHP code, run the project's Rector command early and repeat it after
  follow-up changes. Inspect its diff and keep Rector in the normal development loop, not only as a final check.
- Never modify vendor code manually.
- Stop before destructive or externally visible actions when the target or authorization is unclear.
- If repeated attempts reproduce the same failure or changes begin to cycle, stop and ask the user to review the
  situation before continuing.

## Completion

Before reporting completion, summarize changed files, validation performed, unresolved risks, and any recommended
follow-up. If the task is release-related, load the `go-live` skill.
