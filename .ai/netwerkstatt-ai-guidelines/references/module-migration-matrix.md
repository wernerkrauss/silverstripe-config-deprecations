# Module migration matrix

Create one copy of this matrix for each Silverstripe upgrade and complete it before changing `composer.json`.
Include direct Composer dependencies, relevant transitive modules, and custom modules in the project.

| Package / module | Current version | Target version / constraint | SS target | PHP constraint | Decision | Data/config migration | Feature impact | Owner / evidence |
|---|---|---|---|---|---|---|---|---|
| `vendor/package` | `x.y` | `^x.y` | SS5 / SS6 | `^8.1` | direct upgrade / intermediate / replacement / fork / temporary removal / permanent removal | required steps or `none` | none or documented impact | link, issue, or test |

For every entry:

- Verify the target release, Silverstripe compatibility, PHP constraint, maintenance status, and licence.
- Record configuration, database, content, templates, permissions, and API migration work.
- If no direct successor exists, compare replacement, maintained fork, temporary removal, and permanent removal.
- Document the affected feature and an explicit acceptance decision for removals or behaviour changes.
- Link evidence such as release notes, repository documentation, compatibility tests, an issue, or an ADR.

Do not mark the upgrade complete while an entry has an unknown target, unresolved data migration, or unaccepted
feature impact.

## Source

The dependency-migration and replacement/fork/removal decision approach was selectively adapted from the upgrade
workflow in [jsirish/silverstripe-skills](https://github.com/jsirish/silverstripe-skills).
