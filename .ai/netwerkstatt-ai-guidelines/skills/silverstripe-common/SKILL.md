---
name: silverstripe-common
description: >-
  Apply shared Silverstripe CMS architecture, backend, CMS usability, i18n, security, testing, and performance
  practices independent of SS5 or SS6.
---

# Silverstripe common guidance

Use Silverstripe APIs and conventions before custom mechanisms. Prefer focused services and extensions over hidden
controller or model side effects.

## Public assets and vendor-expose

- Reference public assets through `Requirements` using the same path that is listed in composer.json
  `extra.expose` (project paths relative to the project root, module paths relative to the module root).
- `silverstripe/vendor-plugin` exposes those paths into the web root's `_resources` directory (`public/_resources`
  in SS6) automatically after every `composer install`/`composer update`.
- Run `composer vendor-expose` explicitly whenever `extra.expose` or `extra.resources-dir` changes — for example
  when a new built JS/CSS asset folder (such as `themes/<theme>/dist`) or a new module `client` directory is
  added — otherwise the new path does not resolve until the next composer run.
- Never commit the generated `public/_resources` directory to source control.

## Exploratory checks with ssshell

When a project provides `pstaender/ssshell`, use its Silverstripe-aware Psy Shell through the project's configured
DDEV wrapper (usually `ddev tinker`) for quick, read-only exploration before writing ad-hoc diagnostic or test code.
In DDEV projects, keep `pstaender/ssshell` as a `require-dev` dependency so `ddev tinker` works out of the box (see
`silverstripe-quality` for the required dev tools).
This is useful for confirming that a class can be resolved, a method exists, a query returns the expected shape, a
relation is populated, or a value changes with a particular input. `ssshell` provides convenient Silverstripe
namespaces and readable output for `DataObject`, `DataList`, `ArrayList`, and query objects. It also supports
Silverstripe's `sake`, `flush`, and `static` commands; use `static Fully\\Qualified\\ClassName method` when checking
available static behaviour.

Prefer small, explicit expressions and inspect the result, for example:

```text
ddev tinker
> $page = SilverStripe\\CMS\\Model\\SiteTree::get()->first();
> $page?->getTitle();
> SilverStripe\\CMS\\Model\\SiteTree::get()->count();
> static SilverStripe\\Control\\Director test
```

Use the same REPL to explore how a `DataObject` behaves and which methods it actually offers, including methods
contributed by extensions (resolved through `__call`):

```text
> $obj = \App\Model\MyObject::get()->first();
> $obj->toMap();                                  // field values as an array
> $obj->hasField('MyField');                       // db/has_one field exists
> $obj->dbObject('MyField');                       // typed DBField instance
> $obj->hasMethod('someExtensionMethod');          // includes extension-provided methods
> $obj->hasExtension(\App\Extension\MyExtension::class);
> $obj->someExtensionMethod();                     // call it directly
> get_class_methods($obj);                         // native methods only
> $obj->getCMSFields()->dataFields();              // CMS form behaviour
```

Combine these with small queries to check behaviour with a particular input, e.g.
`\App\Model\MyObject::get()->filter('Status', 'active')->count()` or a relation such as
`$obj->RelatedItems()->count()`.

Use a development database and avoid expressions that call `write()`, `delete()`, publish, flush configuration, or
run tasks unless the task explicitly requires that state change and the consequences are understood. A REPL result
is exploratory evidence only: it does not prove behaviour across inputs, permissions, locales, draft/live stages, or
fresh database state. Turn a relevant finding into focused application code and a regression test, then run the
project's normal quality checks.

- Write new PHP files with `declare(strict_types=1);` and add return types and precise parameter/property types to
  every method. Use union, intersection, and DNF types where they improve the contract.
- Keep classes and methods small and focused. Prefer clear names, single responsibility, composition, and early
  returns over deep nesting or complex `else` branches. Avoid global state and use constants or enums instead of
  magic values where appropriate.
- Avoid primitive obsession: wrap domain concepts in value objects when validation or behaviour belongs to the value.
  Use dedicated collection types when a collection has domain rules, and keep getters/setters to the accessors that
  are actually part of the object's contract.
- Use constructor property promotion and `readonly` properties for immutable dependencies and value objects when
  supported by the project's PHP version. Use first-class callable syntax instead of string or array callables.
- Handle failures explicitly with meaningful domain exceptions and preserve useful context. For HTTP integrations,
  depend on PSR interfaces, inject the client, and configure timeouts and retry behaviour deliberately.
- Use typed, testable PHP and follow the project's configured PHP compatibility.
- Use `DataObject`, extensions, configuration, Forms, and ModelAdmin appropriately.
- After changing Silverstripe YAML configuration, validate its syntax and check for duplicate keys before rebuilding
  or testing. Duplicate keys can be silently overwritten by YAML parsers and cause configuration to be ignored.
- Choose the most specific available `DBField` type for each property instead of using `Varchar` for every value. Use
  types such as `Email`, `Date`, `Time`, `Currency`, `Decimal`, `Int`, `Boolean`, `Enum`, `Text`, and `HTMLText`
  where their validation, storage, or CMS rendering matches the domain. Confirm type availability and syntax in the
  installed Silverstripe version and modules.
- Give frequently filtered, searched, joined, or externally referenced fields deliberate database indexes. Prefer
  explicit composite indexes when a query consistently filters by multiple columns, and verify the resulting schema
  and query behaviour rather than indexing every field.
- Configure `summary_fields` for useful GridField and ModelAdmin overviews and `searchable_fields` for the fields
  editors and users actually search. Keep both lists intentional and aligned with the CMS workflow.
- Represent finite state values with stable English constants or enums and translate their visible labels separately.
  Keep stored values independent of the current locale so changing translations does not change data semantics.
- Model ownership and deletion behaviour explicitly for `has_one`, `has_many`, and `many_many` relations. Decide
  whether children are owned, whether deletion should cascade, retain or detach related records, and how draft/live
  and archival workflows affect that decision. Verify the behaviour with representative data before enabling cascade
  deletion.

For example, a model should express its data shape and common CMS queries directly:

```php
private static array $db = [
    'Email' => 'Email',
    'BirthDate' => 'Date',
    'Status' => 'Enum("active,inactive")',
];

private static array $indexes = [
    'Email' => true,
    'Status_BirthDate' => [
        'type' => 'index',
        'columns' => ['Status', 'BirthDate'],
    ],
];

private static array $summary_fields = ['Name', 'Email', 'Status'];
private static array $searchable_fields = ['Name', 'Email'];
```

Keep the stored status values stable and translate their labels separately:

```php
public const STATUS_ACTIVE = 'active';
public const STATUS_INACTIVE = 'inactive';

// In a method or template: _t(__CLASS__ . '.StatusActive', 'Active');
```

Adapt field types and index syntax to the installed Silverstripe version and database engine, and confirm generated
CMS fields and query plans when these declarations are introduced.

- Keep public content translatable and technical values global unless the project explicitly requires otherwise.
- Use `_t()` and template translation tags for user-facing strings.
- Load `silverstripe-i18n` for detailed static translation, locale, Fluent, and translated CMS field guidance.
- In Silverstripe templates, use the escaped `$Foo` form by default. Use `$Foo.RAW` only deliberately, after
  validating or sanitising the source and documenting why the unescaped output is safe.
- In Silverstripe templates and image rendering, follow Core Web Vitals and performance best practices (see skill
  `frontend`): provide explicit dimensions to prevent CLS, use `$Image.LazyLoad(false).setAttribute('fetchpriority', 'high').setAttribute('decoding', 'async')`
  for above-the-fold/LCP images, and use lazy loading with async decoding for below-the-fold media.
- Build CMS fields for editor usability: clear main content, media, SEO, relations, settings, and advanced areas.
- Design backend forms with clear labels, sensible grouping, concise descriptions, and placeholders that explain the
  expected format without replacing the label. Translate all editor-facing labels, descriptions, placeholders, and
  help text with `_t()` or the project's configured i18n mechanism.
- Treat permissions, validation, escaping, CSRF, and file handling as first-class concerns.
- Model authentication and authorisation explicitly. Use Silverstripe's permission management for CMS and application
  capabilities, declare module-specific permissions through a `PermissionProvider`, and check the permission at every
  server-side entry point that performs the protected action. Hiding a button or menu item is only a usability
  improvement and must not be the security boundary. Keep permission codes stable and human-readable, separate them
  from translated labels, grant the minimum required access, and test both allowed and denied cases with the relevant
  member and group setup.
- Validate form input server-side even when client-side validation exists. Use clear, translated field-level errors;
  never expose internal exception or implementation details in user-facing errors.
- Put domain validation in the model or form boundary that owns the rule, use field-level validation for editor
  feedback, and enforce uniqueness and referential constraints at the database or persistence boundary where possible.
- Avoid N+1 queries and unnecessary single-record lookups; use `DataList` and eager loading where appropriate.
- Plan database and `DataObject` changes as explicit, reversible migrations where possible. Consider deployment order
  and backward compatibility, and do not hide substantial data work in `onBeforeWrite`.
- Invalidate relevant caches deliberately when content or configuration changes. Prefer targeted cache invalidation
  and cache tags over relying on a global flush.
- Test CMS workflows, permissions, draft/published behaviour, and all active locales when customising editor-facing
  functionality.
- Validate changes with the project's tests, linting, static analysis, and database-build workflow.

## Testing with SapphireTest

Follow Silverstripe's testing standards (`SapphireTest` / `FunctionalTest` from `silverstripe/framework`) and the
project's declared test command (for Silverstripe projects, `ddev phpunit`):

- Access the database through the ORM whenever possible: use `DataObject::get()`, `filter()`, relations, and model
  methods in tests instead of raw SQL. This keeps tests portable across database engines and verifies the same code
  path the application uses. Use SQL only when a test explicitly targets database-level behaviour that the ORM cannot
  express.
- Define test fixtures as YAML so the test database is populated with the right records automatically. Reference them
  from the test class (e.g. `protected static $fixture_file = 'MyTest.yml';` or a shared fixture in the module's
  `tests/` directory) and keep fixtures minimal, stable, and named by their purpose. Validate fixture YAML syntax and
  duplicate keys like any other YAML change.
- Keep tests focused: one behaviour per test where practical, explicit assertions over `assertTrue(true)`, and
  coverage for permissions, draft/live stages, and all active locales where the behaviour is locale- or stage-aware.
- Do not rely on the development database or Default Records in tests; PHPUnit fixtures and dev fixtures are separate
  mechanisms (see below).

## Development database fixtures

For manual testing and design work, provide optional sample content that can populate an empty local DDEV database so
developers can inspect and change the site in a browser. This is separate from PHPUnit fixtures and may be
triggerable through Silverstripe's Default Records mechanism when the local database is first built. Consider
`silverstripe/populate` as a `require-dev` dependency and use the API supported by the installed Silverstripe version.

- In a new worktree or for a new feature, build a fresh local database (`ddev db:build`) and populate it with dev
  fixtures/mock data instead of importing live data. Live data is not needed to develop and test a feature, and a
  small deterministic dataset makes behaviour easier to reproduce.
- Put baseline records that every environment needs (for example the Fluent `Locale` records) into
  `default_records` in YAML config (for `TractorCow\Fluent\Model\Locale` use `After: '#fluentconfig'`), so they
  are recreated on every `dev/build`.
- Put larger sample content (page structure, team members, case studies, …) into `silverstripe/populate` fixture
  files configured via `Populate: include_yaml_fixtures:`. Reference other fixtures with `=>ClassName.key`
  (e.g. `ParentID: =>Page.home`). Keep `silverstripe/populate` in `require-dev` only: it runs in dev mode by default
  and must not be reachable on a live site — remove it from the production dependencies before go-live.
- With Fluent, dev fixtures must also fill the `<Table>_Localised` tables for every non-default locale (`RecordID`
  pointing at the base record via `=>Class.key`, plus `Locale` and the translated fields); the default locale needs
  no `Localised` row. With `FluentVersionedExtension`, publish the records per locale so the
  `<Table>_Localised_Stage`/`_Live` rows exist, otherwise translated pages are not visible on the frontend.
- When adding a feature, ship YAML fixtures for its PHPUnit tests (see above) and, where manual testing needs
  representative content, matching dev fixtures. Keep the two fixture sets separate: PHPUnit fixtures populate the
  throwaway test database, dev fixtures the local development database.
- Reference: s2-hub article "Tips and tricks for populating default records with Silverstripe CMS"
  (https://www.s2-hub.com/articles/tips-and-tricks-for-populating-default-records-with-silverstripe-cms).
Default Records that create development sample content must run only in a local development environment. Guard their
execution accordingly and explicitly exclude their invocation from every production deployment and production
database-build workflow. Keep the sample data clearly development-only, representative, and repeatable. Document how
to rebuild the local database and populate the sample content.

A Kitchen Sink page is an optional piece of this local sample content, useful when a project has enough reusable
components, content patterns, or responsive states to benefit from a stable visual review page. It need not be added
to every project. When used, include realistic content lengths and accessible examples, and keep it out of production
content unless it serves a real editorial purpose.

Load the version-specific skill before relying on version-specific APIs or dependency constraints.
