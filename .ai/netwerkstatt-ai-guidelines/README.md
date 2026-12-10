# netwerkstatt AI Rules

Shared, versioned AI guidance for netwerkstatt Silverstripe projects and compatible development tools.

The canonical content is written in English. Project-specific settings belong in a project's profile, not in
these shared skills.

## Structure

- `skills/` contains reusable agent skills, including version-specific Silverstripe 4, 5, and 6 guidance.
- `references/` contains detailed source material loaded when needed, including the shared
  `silverstripe-update-registry.md` for recurring package transitions and migration patterns.
- `profiles/` contains project-profile examples.
- `adapters/` contains thin entry points for individual AI tools.
- `sources/` records upstream documentation and review status.

## Project integration

1. Pin this repository to a released tag in the project's AI profile.
2. Copy `profiles/project-profile.example.yml` to `.ai/project-profile.yml` in the consuming project's
   repository root. Replace the example values with the project's actual CMS, PHP, frontend, quality-command, ADR,
   and go-live settings. Keep this profile under version control.
3. Add this repository as a versioned subtree under `.ai/netwerkstatt-ai-guidelines/` or expose that directory to
   the agent. Keep project-specific rules in `.ai/rules/`; do not edit the shared subtree.
4. Keep a small project-owned `AGENTS.md` as the stable entry point. It should load `.ai/project-profile.yml`, the
   shared adapter from `.ai/netwerkstatt-ai-guidelines/adapters/AGENTS.md`, and the rules in `.ai/rules/`.
5. Load `project-governance` for every task, then select the CMS-version and task-specific skills listed by the
   adapter. Load the referenced checklist or project documentation when a skill requires it.
6. In every Silverstripe project that uses DDEV with the `ddev-silverstripe-tools` add-on, keep `rector/swiss-knife`
   and `pstaender/ssshell` as `require-dev` dependencies (`ddev composer require --dev rector/swiss-knife
   pstaender/ssshell`). `ddev check-outdated-dependencies` (and `ddev ci`) need `vendor/bin/swiss-knife`; `ddev
   tinker` needs `pstaender/ssshell`. If one of these commands does not work because the binary is missing, install
   the matching package with `ddev composer require --dev <package>`.

Project-specific instructions are additive: they may narrow or extend this guidance, but must not weaken project
safety, authorization, or release controls.

### Updating the shared rules

Prefer a Git subtree when the shared rules should be committed into the project and updates should be visible in the
project's history:

```bash
git subtree add --prefix=.ai/netwerkstatt-ai-guidelines \
  https://github.com/wernerkrauss/netwerkstatt-ai-guidelines.git v0.2.0 --squash

git subtree pull --prefix=.ai/netwerkstatt-ai-guidelines \
  https://github.com/wernerkrauss/netwerkstatt-ai-guidelines.git v0.2.0 --squash
```

Keep `.ai/project-profile.yml`, `.ai/rules/`, and the project-owned `AGENTS.md` outside the subtree. Review the
subtree diff and update the pinned profile version together with the subtree.

## Policy

Project safety rules and netwerkstatt standards take precedence over community recommendations. Pin a released
version of this repository for a project; do not silently follow `main` during production work.
