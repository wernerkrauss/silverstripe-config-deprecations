---
name: silverstripe-module
description: >-
  Design, extract, review, or release reusable Silverstripe modules, including decisions about project code versus a
  Composer package and SS5/SS6 support.
---

# Silverstripe module development

Consider a module when functionality is reusable, has a stable boundary, or should be tested and released
independently. Keep project-specific branding, domains, credentials, and business rules in the project.

Before extraction, document the boundary and decide explicitly whether the module supports SS5, SS6, or both.
Use a namespaced PSR-4 structure, Composer metadata, configuration under `_config`, tests and fixtures, and a clear
public API. Do not copy project internals into a module.

Validate Composer constraints, CI, coding standards, static analysis, tests, installability, upgrade behaviour, and
documentation. Record the extraction decision as an ADR when it affects multiple projects.
