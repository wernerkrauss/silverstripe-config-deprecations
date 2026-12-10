---
name: refactoring-ui
description: >-
  Apply the Refactoring UI principles (Adam Wathan & Steve Schoger) to backend/admin UIs (dashboards, forms,
  tables, lists) and frontend/marketing UIs (hero, features, pricing) with good UX. Covers hierarchy, layout,
  spacing, typography, color, depth, and concrete component recipes. Load for design and styling work on web
  UIs (CSS, Silverstripe, Bootstrap, Tailwind).
---

# Refactoring UI

A guide for building better UIs without a "designer's eye": systematically polishing existing, functional UIs.
The focus is on backend/admin UIs (forms, tables, navigation, dashboards), but the principles apply to any
web UI.

Source: "Refactoring UI" by Adam Wathan & Steve Schoger (book), plus the complete package's Component Gallery
(concrete component variants), Color Palettes (10-step hex/HSL scales), Font Recommendations, and Icons.

## Core process

1. Layout and hierarchy first, details later. Do not start with colors or icons.
2. Change one thing at a time, then evaluate.

## 1. Hierarchy (most important chapter)

- One primary action button per screen, everything else secondary/tertiary (outline, ghost).
- Use a size hierarchy instead of many colors: define a few levels of text sizes/weights
  (e.g. 12/14/16/20px, 400/500/600/700) and stick to them.
- Use shades of grey for secondary content: do not give everything the same visual weight.
- Use emphasis sparingly: do not combine bold, color, and size at the same time.

## 2. Spacing & layout

- No uniform whitespace: group related items closer together than the groups themselves (proximity creates
  structure).
- Use a fixed spacing scale (e.g. 4/8/16/24/48px) and only these values.
- Density drives perception: tight spacing = "database table", airy = "marketing page". Admin UIs may be
  denser.
- Do not pick column widths arbitrarily; use 1/2, 1/3, 2/3 ratios.
- Long forms: labels above the field (never waste space next to the field), group sections with a heading +
  description, use a two-column layout (labels/description left, fields right) for long settings forms.

## 3. Color

- Use color with intent, never as decoration. A primary color for the "look" and key actions, neutrals for
  most of the UI, supporting colors (red/yellow/green) semantically for error/warning/success.
- Never use grey without a tone: tint neutrals slightly towards the primary color (blue grey instead of pure
  grey); it looks more polished.
- Generate/use color scales in 10 HSL steps (see the Color Palettes PDF), not just 2-3 values.
- Watch contrast: white text only from roughly 50%+ luminance of the surface, otherwise use dark text.
- Vary the hue slightly instead of only changing saturation/lightness when multiple accent colors are needed.

## 4. Depth & shadows

- Define an elevation hierarchy: flat < border < small shadow < large shadow. Never give one element both a
  border AND a shadow.
- Shadows need two layers (small+sharp and large+soft) at low opacity, or they look fake.
- Simulate raised elements with borders on the edges or a thin dark edge at the bottom when shadows are not
  an option.
- Use background shades (e.g. grey page background, white cards/inputs) instead of leaving everything white.

## 5. Typography & details

- Pick UI fonts with many weights; align numbers tabularly (font-variant-numeric: tabular-nums) in tables
  and dashboards.
- Limit line length (max ~65-75 characters), even on wide admin screens.
- Do not squeeze buttons: horizontal padding more generous than vertical.
- Optically align icons in buttons/inputs; match icon size to text size.
- Use uppercase labels sparingly and with letter-spacing; do not abuse link colors for non-links.

## 6. Components (from the Component Gallery, practical recipes)

- **Inputs**: labels above the field; indicate focus via border color, not shadow alone; errors inline right
  below the field (red + short message), never just a colored outline without text.
- **Buttons**: primary solid, secondary outline, tertiary text-only. Only one primary action per view.
- **Tables (the admin centerpiece!)**: zebra striping or border rows; a condensed variant for data density;
  clearly distinct column headers (size/weight/color); group with rows/columns for complex data.
- **Badges**: fully rounded; soft-background variant for subtle status indicators; circles for counters.
- **Vertical navigation (settings/admin)**: active item with a soft background + left border; separate
  sections with subheadings.
- **Alerts**: soft background + colored accent border + title + description; collect errors above the form
  OR show them inline per field, never mix both.
- **Modals**: dark overlay, buttons bottom-right, primary on the far right, destructive actions in red and
  spatially separated from the primary.
- **Design empty states**: icon + explanatory text + a concrete CTA button, not just "no data".

## 7. Frontend / marketing UIs

Frontends may be more stylish, but the core rules stay: styling is never an excuse for bad UX. Larger
spacing and more visual freedom than in the backend, but the same discipline.

- **Ground rule**: creative styling only on emotion layers (hero, backgrounds, imagery). Interactive
  elements (buttons, nav, forms, footer) stay conservative and predictable.
- **Hero section**: clear variants from the Component Gallery - left-aligned text + image right, centered
  text + image below, split with a signup form. One main CTA only, optionally a secondary one next to it
  (outline/text link).
- **Feature sections**: 2- or 3-column grids with icons, alternating image/text rows, lists with icon
  bullets. No more than 3-4 features per block; the rest goes into its own sections.
- **Pricing**: 2-3 tiers as cards, the recommended plan visually emphasized (colored border, "popular"
  badge, slightly scaled/raised). Price big and bold, feature list with checks, full-width CTA button.
- **Testimonials**: cards or carousel with photo + name + role, keep the quote short, stars optional.
- **Footers**: logo/short info + sitemap columns + legal links; a newsletter signup as the closing element.
- **UX rules despite styling**: always-visible hover states, link contrast >= 4.5:1, touch targets >= 44px,
  clearly named form errors, never placeholders instead of labels, no scroll hijacking or parallax effects
  that cover navigation or CTAs.
- **Dose emotion sparingly**: one striking style moment per page (e.g. hero graphic or bold typography), not
  gradients/glow/slants everywhere at once. Everything else lives off good spacing and clean hierarchy.

## 8. Backend UI specifics

- Sidebar layout with primary navigation on the left, compact header with search + global actions on the
  right.
- Dense overviews: cards with metadata, activity feed with the timestamp on the right or below the detail.
- Settings pages as a two-column layout with anchor navigation for long forms.
- Always separate destructive actions (delete/reset) from the primary button and mark them red.
- Never skip loading/processing states: button disabled + spinner instead of nothing.

## 9. Tailwind CSS

Much of the Refactoring UI system is built in (no coincidence: the Tailwind default colors come from the
book's palettes):

- Already built in: spacing scale, type scale, color scales in 10 steps, layered shadows, radius scale. Do
  not reinvent these rules; USE the scales consistently (no arbitrary values like mt-[13px] unless there is a
  real reason).
- Not built in, so watch these closely: only ONE primary action per screen (use bg-{primary}-600 sparingly),
  button hierarchy (solid -> outline -> text), label above the field instead of placeholder-only, text
  contrast (no text-gray-400 on white for readable text), error text instead of just a red border, empty
  states, destructive buttons in red (text-red-600) and separated from the primary.
- Recommendation: name the levels as design tokens (e.g. primary, neutral, danger as semantic aliases onto
  the scales) so hierarchy rules stay visible in the code.

## 10. General ground rules (beyond the book)

- **Always plan for interaction states**: hover, focus-visible, active, disabled, loading. A button is never
  "just there" - every interactive surface needs all states, or the UI feels broken as soon as it is used.
- **Keyboard navigation**: never remove focus styles (focus-visible), tab order = visual order, modals and
  drawers closable with Esc and with a focus trap.
- **Semantics & screen readers**: real buttons/links (<button>, <a>) instead of clickable divs, alt text on
  informative images, aria-label on icon-only buttons. Never hide anything clickable from screen readers.
- **Responsive from the start**: ask "what is the core task of this page?" mobile-first, break tables into
  cards/stacks on phones, navigation patterns per breakpoint (sidebar -> hamburger). 44px touch targets
  apply everywhere.
- **Dark mode**: define colors as tokens, not hardcoded; in dark mode reduce shadows and show elevation via
  lighter surfaces/depth steps instead; check contrast rules separately for both themes.
- **Motion**: 150-250ms for UI feedback, ease-out for entrances, no purely decorative movement. Respect
  prefers-reduced-motion. The key: motion supports, it does not distract.
- **Content first**: UI copy is design. Verbs on buttons ("Save" instead of "OK"), errors say what is wrong
  and how to fix it ("Password needs at least 8 characters" instead of "Invalid"), short labels, help text
  only when needed.
- **Consistency beats taste**: reuse existing project patterns before inventing new ones. One component, one
  behavior (two datepicker styles = zero datepicker styles).
- **Design the non-happy paths**: error states (API errors, timeouts), edge cases (extremely long names, 0
  items, 1000+ items), concurrency (disable buttons during requests, prevent double submits).

## 11. Workflow

1. Classify first: backend/admin UI (density, efficiency) or frontend/marketing (emotion, generous spacing)?
   Chapters 7/8 say where the priorities lie.
2. Look at the screenshot/code of the existing UI and name the 3 biggest hierarchy/spacing problems.
3. Fix one problem per step, in this ORDER: hierarchy -> spacing/size -> color -> depth -> fine details.
4. For color decisions fall back to the palette scales (10 steps) instead of free hex values.
5. Before inventing a new component, check which variant from the Component Gallery fits.
