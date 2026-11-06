# netwerkstatt project adapter

Read `.ai/project-profile.yml` in the project's repository root first and use the pinned netwerkstatt AI
Rules version. Select the matching shared skills:

1. `project-governance` for all work.
2. `silverstripe-common` and exactly one of `silverstripe-4`, `silverstripe-5`, or `silverstripe-6` for Silverstripe
   work.
3. `silverstripe-module` when extracting or designing reusable module functionality.

Use project-specific rules and safety constraints before shared recommendations. Keep code and shared technical
documentation in English unless the project explicitly states otherwise.

When a selected skill refers to a project document, resolve the configured path from the profile and read it before
acting. Use the profile's declared commands for validation; do not invent production or deployment commands.

After loading the shared skills, load project-specific additive rules from `.ai/rules/` when that directory exists.
Project rules may narrow or extend shared guidance, but must not weaken safety, authorization, or release controls.
