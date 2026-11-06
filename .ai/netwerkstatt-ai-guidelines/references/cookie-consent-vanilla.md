# Cookie Consent Integration with Vanilla Cookie Consent (Silverstripe 5 & 6)

Standard integration guide and best practices for `pixelpoems/silverstripe-vanilla-cookieconsent` in netwerkstatt Silverstripe projects.

---

## 1. Overview & Requirements

`pixelpoems/silverstripe-vanilla-cookieconsent` is the netwerkstatt standard module for GDPR/ePrivacy compliant cookie management in Silverstripe 5 and 6, replacing legacy implementations (such as `lerni/klaro-cookie-consent`).

### Installation

Install the package via Composer:

```bash
composer require pixelpoems/silverstripe-vanilla-cookieconsent
```

---

## 2. Configuration (`app/_config/cookieconsent.yml`)

Configure categories, standard services, languages, and iframe manager settings in YAML:

```yaml
---
Name: app-cookieconsent
After:
  - '#vanillacookieconsent'
---
VanillaCookieConsent\Services\CCService:
  enable_consent_modal: true
  enable_iframe_manager: true
  default_lang: 'de'
  languages:
    - de
    - en
  categories:
    analytics:
      - matomo
      - googleanalytics
    functionality:
      - recaptcha
      - turnstile
    video:
      - youtube
      - vimeo
  iframe_services:
    - googlemaps
    - youtube
    - vimeo
```

*(Note: Custom or project-specific services such as accessibility widgets, social sharing tools, or custom marketing pixels can simply be added to the appropriate category list above).*

---

## 3. Template Integration

### 3.1 CSS in Head / Template
Ensure the module's stylesheet is loaded (in `Page.ss` or main layout):

```ss
<% require css('pixelpoems/silverstripe-vanilla-cookieconsent:client/dist/css/vanilla-cookie-consent.min.css') %>
```

### 3.2 Cookie Consent Configuration in Body Tag (`Page.ss`)
Pass the cookie consent configuration directly via data attribute on the `<body>` tag so Vanilla Cookie Consent renders its built-in modal banner and preferences dialog:

```ss
<body data-cc-config="$CCJSConfig">
```

> **Important Warning**: Do **not** include `<% include Pixelpoems\CookieConsent %>` unless you intentionally want to build and style custom HTML5 `<dialog>` elements from scratch. The include template replaces the module's native styling with an unstyled default dialog.

### 3.3 Modal Trigger Link / Button (Footer Settings)
Add a trigger button to allow visitors to reopen and adjust their cookie settings at any time:

```html
<button type="button" data-cc="show-preferencesModal" class="footer__link">
    <%t Netwerkstatt\Site.COOKIE_SETTINGS "Cookie-Einstellungen" %>
</button>
```

---

## 4. Conditional Script & Embed Blocking

All third-party scripts, embeds, and tracking pixels must be prevented from executing or setting cookies before consent is given.

### 4.1 External Scripts (with `src`)
Replace `type="text/javascript"` and `src="..."` with `type="text/plain"` and `data-src="..."`:

```html
<!-- Before -->
<script async src="https://analytics.example.com/matomo.js"></script>

<!-- After -->
<script type="text/plain" data-category="analytics" data-service="matomo" data-src="https://analytics.example.com/matomo.js"></script>
```

### 4.2 Inline Scripts
Set `type="text/plain"` with the matching `data-category` and `data-service`:

```html
<!-- Before -->
<script>
  var _paq = window._paq = window._paq || [];
  _paq.push(['trackPageView']);
</script>

<!-- After -->
<script type="text/plain" data-category="analytics" data-service="matomo">
  var _paq = window._paq = window._paq || [];
  _paq.push(['trackPageView']);
</script>
```

### 4.3 Iframes (YouTube, Vimeo, Google Maps, Mapbox)
When `enable_iframe_manager: true` is configured, replace `src` with `data-src` and specify `data-service`:

```html
<!-- YouTube Embed -->
<iframe data-src="https://www.youtube-nocookie.com/embed/VIDEO_ID" data-service="youtube" frameborder="0" allowfullscreen title="YouTube Video"></iframe>

<!-- Google Maps Embed -->
<iframe data-src="https://www.google.com/maps/embed?pb=..." data-service="googlemaps" frameborder="0" title="Google Maps Standortkarte"></iframe>
```

### 4.4 CMS / SiteConfig Tracking Fields
If the CMS allows editors to enter custom tracking codes or GTM snippets via `SiteConfig` or settings:
- Wrap output in the template conditionally with `type="text/plain"` and appropriate category attributes, or
- Sanitize and document how custom scripts interact with the consent manager.

---

## 5. Localization & Translations (`app/lang/*.yml`)

Define human-readable names and descriptions for all configured categories and services.

### `app/lang/de.yml`
```yaml
de:
  VanillaCookieConsent\Categories:
    Analytics: 'Statistiken'
    AnalyticsDescription: 'Diese Cookies ermöglichen es uns, Besucher und Zugriffsquellen zu zählen, um die Leistung unserer Website zu messen und zu verbessern.'
    Analytics_Service_matomo: 'Matomo Analytics'
    Analytics_Service_googleanalytics: 'Google Analytics'
    Functionality: 'Funktional'
    FunctionalityDescription: 'Funktionale Cookies ermöglichen erweiterte Funktionen und Sicherheitselemente.'
    Functionality_Service_recaptcha: 'Google reCAPTCHA'
    Functionality_Service_turnstile: 'Cloudflare Turnstile'
    Video: 'Medien & Videos'
    VideoDescription: 'Ermöglicht das Abspielen von eingebetteten Video- und Multimedia-Inhalten.'
    Video_Service_youtube: 'YouTube Videos'
    Video_Service_vimeo: 'Vimeo Videos'
```

### `app/lang/en.yml`
```yaml
en:
  VanillaCookieConsent\Categories:
    Analytics: 'Analytics'
    AnalyticsDescription: 'These cookies allow us to count visits and traffic sources so we can measure and improve the performance of our site.'
    Analytics_Service_matomo: 'Matomo Analytics'
    Analytics_Service_googleanalytics: 'Google Analytics'
    Functionality: 'Functionality'
    FunctionalityDescription: 'Functional cookies enable enhanced functionality and security features.'
    Functionality_Service_recaptcha: 'Google reCAPTCHA'
    Functionality_Service_turnstile: 'Cloudflare Turnstile'
    Video: 'Media & Videos'
    VideoDescription: 'Enables playback of embedded video and multimedia content.'
    Video_Service_youtube: 'YouTube Videos'
    Video_Service_vimeo: 'Vimeo Videos'
```

---

## 6. Service Discovery & Audit Checklist

Audit the project codebase and templates for external services prior to deployment:

1. **Analytics / Metrics**: Matomo, Google Analytics / GTM, Plausible → category `analytics`.
2. **Video & Media**: YouTube, Vimeo, SoundCloud → category `video` + Iframe Manager.
3. **Maps**: Google Maps, Mapbox, OpenStreetMap → category `functionality` / `iframe_services`.
4. **Spam & Security**: Google reCAPTCHA, Cloudflare Turnstile, Friendly Captcha → category `functionality` (or `necessary` if strictly technical/exempt).
5. **Optional / Project-specific Services**: Social sharing buttons, accessibility widgets, chat tools, etc. → map to `analytics` or `functionality` as appropriate.
6. **SiteConfig Embeds**: Review editor-managed tracking codes in templates.

---

## 7. QA & Verification Workflow

1. **Initial Page Load (No Consent)**:
   - Check the Browser Developer Tools (Network & Application tabs).
   - Verify that **no** third-party tracking scripts execute, no cookies from non-essential services are set, and iframes remain blocked.
   - Verify that scripts remain `type="text/plain"`.
2. **Category / Service Consent**:
   - Accept all or select individual categories in the modal.
   - Confirm that scripts for approved categories immediately load and execute.
   - Confirm that iframes dynamically render content upon consent.
3. **Preferences Trigger**:
   - Click the footer trigger (`data-cc="show-preferencesModal"`).
   - Ensure the modal opens reliably on all pages and active locales.
   - Test consent revocation and ensure choices persist across page reloads.
