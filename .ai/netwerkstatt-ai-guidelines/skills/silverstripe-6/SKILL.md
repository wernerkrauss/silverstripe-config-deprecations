---
name: silverstripe-6
description: >-
  Apply Silverstripe CMS 6 and its PHP, module, configuration, testing, and deployment rules when the project
  profile targets Silverstripe 6.
---

# Silverstripe 6

Confirm the exact PHP and SS6 constraints from `composer.json` and the deployment environment. Check every
third-party module for SS6 support and its required major version.

For deployment and go-live, configure `SS_ALLOWED_HOSTS` to the project's allowed hostnames. Without it, Silverstripe
can emit hostname-forgery notices that reach error monitoring such as GlitchTip. See the [Silverstripe hostname
forgery guidance](https://docs.silverstripe.org/en/6/developer_guides/security/secure_coding/#request-hostname-forgery).
Ensure Deployer is newer than v8 when deployment runs `db:build`.

For custom capabilities, follow Silverstripe's [permission management and `PermissionProvider` guidance](https://docs.silverstripe.org/en/6/developer_guides/security/permissions/#permissionprovider): declare stable permission
codes, expose translated descriptions separately, and enforce the permission in the server-side action as well as
the CMS presentation. Verify both granted and denied behaviour for the affected roles.

Use current SS6 APIs and the project's Rector rules for automated changes. Keep Rector targets limited to local
project code, review dry-runs, rebuild Silverstripe configuration/database state when required, and validate CMS,
localisation, assets, templates, frontend builds, and tests.

For netwerkstatt projects, explicitly require `silverstripe/htmleditor-tinymce` to provide the HTML editor.
Use `wernerkrauss/silverstripe-menumanager` and `pixelpoems/silverstripe-vanilla-cookieconsent` (see
`references/cookie-consent-vanilla.md`) for new menu and consent integrations. SS6 supports WebP natively; use the
native image pipeline instead of adding `wedevelopnl/silverstripe-webp-images`, and verify conversion output and
server image-library support.
For existing projects, follow `silverstripe-upgrade-5-to-6` for migration and consent reconfiguration checks.

Explicitly require `silverstripe/login-forms` (^6.2) so `/Security/login` and the other credential screens (lost
password, change password) render with the module's own login theme. Without it, `Security::login()` falls back to
the `Page` template and the frontend theme wraps the login form in the site header/footer. Do not add a custom
`Security_login.ss` in the project theme — it takes precedence over the module's `Security.ss` and blocks the module
styling. Verify the login page loads the module's `client/dist` bundles via `/_resources/vendor/...` and that no
frontend chrome wraps the form.

## Form spam protection (SS6)

Base module: `silverstripe/spamprotection` (`^5` for SS6) — its `FormSpamProtectionExtension` adds
`Form::enableSpamProtection()`, but that throws `LogicException: No spam protector has been set` unless a
protector class is configured. Always guard the call and configure exactly one default protector:

```yaml
SilverStripe\SpamProtection\Extension\FormSpamProtectionExtension:
  default_spam_protector: Innoweb\SpamProtectionHoneypot\SpamProtector\HoneypotSpamProtector
```

```php
if ($form->hasMethod('enableSpamProtection')
    && class_exists(FormSpamProtectionExtension::class)
    && FormSpamProtectionExtension::get_protector() !== null
) {
    $form->enableSpamProtection();
}
```

Protector options (both implement `SpamProtector`, so they are interchangeable via config; combining both is
possible with a small composite protector, but one well-chosen default is usually enough):

| Protector | Package | Notes |
| --- | --- | --- |
| Honeypot (silent hidden field) | `innoweb/silverstripe-spamprotection-honeypot: ^3` (framework ^6, spamprotection ^5) | Catches naive bots without user friction; GDPR-friendly, no external service. Good default. |
| ALTCHA proof-of-work | `atwx/silverstripe-altcha-spamprotection: ^0.2` (framework ^5\|^6, spamprotection ^4\|^5) | Invisible PoW challenge, no tracking/Google; stronger against scripted bots, tiny client-side JS. Prefer when spam volume is high. |

Reference implementation: `wernerkrauss/silverstripe-contact` (contact form element with htmx) uses the guarded
`enableSpamProtection()` call — copy that pattern for custom forms.
