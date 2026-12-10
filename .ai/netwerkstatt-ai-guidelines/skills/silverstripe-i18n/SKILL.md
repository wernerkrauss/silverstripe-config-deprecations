---
name: silverstripe-i18n
description: >-
  Apply Silverstripe internationalisation and localisation practices for static translations, CMS content,
  locales, Fluent, and translated editor interfaces across supported Silverstripe versions.
---

# Silverstripe i18n

Use this skill when a task adds or reviews translations, locales, multilingual content, translated CMS fields, or
locale-aware rendering. Silverstripe's static translation APIs have been stable since SS4, but verify the installed
Silverstripe and Fluent versions before relying on version-specific configuration or extension APIs.

## Decide what is being translated

- Use static translation for UI text, validation messages, metadata, emails, and other text stored in code or module
  language files. Static translations are versioned with the code and are not edited by CMS users.
- Use Fluent (or the project's configured content translation module) for pages and DataObjects whose content is stored
  in the database. Plan this early: introducing Fluent after content has been created requires careful republishing and
  verification of draft/live records.
- Treat a locale as a language and regional convention, not automatically as a country. Consider date, time, number,
  currency, plural, quotation, timezone, right-to-left, and `<html lang>` behaviour.

## Static translations

Use `_t()` in PHP and `<%t %>` in templates. Give every user-facing string a stable, namespaced key and an English
fallback. Use placeholders rather than concatenating translated fragments, and pass `count` when using plural forms:

```php
_t('MyObject.AddedItems', 'Added {count} items', ['count' => $count]);
_t('MyObject.ItemCount', 'Added an item|Added {count} items', ['count' => $count]);
```

Keep translations in `lang/<locale>.yml` in the owning module or app. `de_AT.yml` can override `de.yml`, and the
framework falls back to the less specific locale. Flush the application after changing language files so cached
translations are rebuilt. Use the i18n text collector task to discover strings in PHP and `.ss` templates, then review
its output before sending it for translation.

After every change to a translation or other i18n YAML file, validate the YAML syntax and check for duplicate keys
before using it. Duplicate keys can be silently overwritten by parsers and may hide missing or incorrect translations.

Set the default locale in configuration, for example:

```yaml
SilverStripe\i18n\i18n:
  default_locale: 'de_DE'
```

Override third-party translations in the app's `app/lang/<locale>.yml` when necessary, and contribute generally useful
corrections upstream. For modules maintained through Transifex or another translation service, change the source locale
and use that service's workflow instead of editing generated translations in the repository.

## JavaScript translations

For JavaScript, include Silverstripe's standalone i18n library and the module's JavaScript language directory. The
library selects the current locale and always includes English as a fallback:

```php
use SilverStripe\View\Requirements;

Requirements::javascript('silverstripe/admin:client/dist/js/i18n.js');
Requirements::add_i18n_javascript('<my-module-dir>/javascript/lang');
```

Keep dictionaries in `javascript/lang/<locale>.js` and use namespaced keys. Translate with `ss.i18n._t()` and inject
runtime values with `ss.i18n.inject()` rather than concatenating translated fragments:

```javascript
const label = ss.i18n._t('MYMODULE.CATEGORY');
const message = ss.i18n.inject(
  ss.i18n._t('MYMODULE.ITEMS_ADDED'),
  count
);
```

When adding JavaScript translations, verify the asset is loaded on the relevant frontend or CMS page and test the
active locale plus the English fallback.

## DataObject names and field labels

Silverstripe generates i18n entities for DataObjects. Define `SINGULARNAME`, `PLURALNAME`, and `PLURALS` in language
YAML, or use the model's `singular_name` and `plural_name` configuration where that is the established project
convention.

Field and relation labels can be translated directly in YAML without adding a separate `_t()` call in PHP. Use
`db_<FieldName>` for database fields and the matching relation prefix, such as `has_one_<RelationName>`, for
supported relations:

```yaml
SilverShop\Model\Address:
  SINGULARNAME: Address
  PLURALNAME: Addresses
  db_Address: Address
  db_AddressLine2: 'Address Line 2 (optional)'
  db_City: City
  db_FirstName: 'First Name'
  db_Phone: 'Phone Number'
  db_PostalCode: 'Postal Code'
  has_one_Member: Member
```

This applies to database fields and supported relations, but not `$belongs_to` or `$many_many through`. If a label
needs plural forms, use the corresponding entity structure with `one` and `other` values. Verify generated CMS fields
in the target Silverstripe version when customising or overriding field generation.

For example, a locale file can centralise the labels for a DataObject. The locale wrapper belongs to the locale file's
format; use the structure already established by the project:

```yaml
de:
  App\Model\Student:
    SINGULARNAME: Schüler
    PLURALNAME: Schüler
    db_FirstName: Vorname
    db_Email: E-Mail
    has_one_Member: Benutzerkonto
    has_many_Enrolments: Anmeldungen
    many_many_Parents: Eltern
```

When all labels use the generated entities, a `fieldLabels()` override is usually unnecessary. Keep PHP translation
calls for descriptions, validation messages, status labels, and other text that is not a generated field or relation
label. Do not add a `setDescription()` merely to repeat a field label; translate it when it provides additional
context.

## Dynamic content with Fluent

Configure active locales and fallback locales deliberately. Add `FluentExtension` to custom DataObjects and explicitly
choose which fields are translated when only some values are locale-specific. For locale-specific relations, evaluate
Fluent's filtered relation support. Define custom CMS fields early enough in the CMS field lifecycle that Fluent can
decorate them; in subclasses of `Page`, fields added after Fluent's `updateCMSFields()` hook may miss locale controls.

Use Fluent's locale switcher for frontend links and verify the fallback target when a page has no translation. When code
must read or write another locale, use `FluentState` and scope the locale change to a closure; never leak a temporary
locale into the rest of the request or a queued task.

Versioned DataObjects that are also translated must use
`TractorCow\Fluent\Extension\FluentVersionedExtension`, not the plain `FluentExtension`: only the versioned variant
creates and publishes the `<Table>_Localised_Versions` and `<Table>_Localised_Live` tables, so localised records
follow the draft/live workflow. Fluent 8 applies the versioned extension to `SiteTree` automatically; for custom
models, use it as soon as the model gets `Versioned`.

### Fixtures and dev data with Fluent

YAML fixtures (PHPUnit fixtures as well as `silverstripe/populate` dev fixtures) must populate the
`<Table>_Localised` tables for every non-default locale — `RecordID` referencing the base record, `Locale`, and the
translated fields. The default locale is covered by the base table and needs no `Localised` row. With the versioned
extension, also publish the fixture records in each locale so the `_Stage`/`_Live` localised rows exist; otherwise
translated records are invisible on the frontend. Define the `Locale` records themselves via `default_records` in YAML
config so every fresh database build (e.g. in a new worktree) has them.

### CLI Tasks and locale state

Treat locale as explicit input in every CLI task that reads, writes, republishes, or otherwise processes Fluent content.
Prefer a `Locale` task parameter with a deliberate default, validate it against the project's configured active locales,
and set the Fluent state before loading or changing records. At minimum, make the effective locale visible in the task
output and check both Silverstripe i18n and Fluent state:

```php
FluentState::singleton()->setLocale($locale);

$output->writeln(sprintf(
    'Current Locale set: %s; Fluent: %s',
    i18n::get_locale(),
    FluentState::singleton()->getLocale()
));
```

Use the project's supported state-scoping API where available so a temporary locale cannot leak into later task work.
Do not assume that the process default, `i18n::get_locale()`, and Fluent's locale are identical merely because the task
started successfully. For tasks that publish pages, verify the locale immediately before the publish operation and report
it with the affected record or count.

Before running or implementing a locale-sensitive task, compare the configured `SilverStripe\\i18n\\i18n.default_locale`
with the locale records stored by Fluent in the database. Confirm that the configured default and every active Fluent
locale use the intended locale codes and casing, and investigate orphaned, duplicate, or unexpected locale records.
Configuration such as `default_locale: de_DE` combined with Fluent records for a different or incomplete set of locales is
inconsistent and can cause difficult-to-diagnose filtering, fallback, and publishing errors. Record the configuration and
database check as part of migration or deployment verification; do not fix the data with ad-hoc SQL before identifying the
installed Fluent version and its locale model/table.

## Verification

Check every active locale in frontend output and CMS workflows. Cover draft/live behaviour, field labels, validation
messages, locale switching, fallbacks, translated relations, emails, metadata, and cache keys. Include the current
locale in partial-cache keys, such as `$CurrentLocale`, wherever rendered output varies by locale. Review automatic
translation output manually and preserve a human translation workflow for customer-facing content.
