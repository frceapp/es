---
name: "ErgoPakar WFH"
description: "Clinical-ergonomic workspace for musculoskeletal (CTS & LBP) Certainty Factor screening and rule-base management."
colors:
  clinical-teal: "#0F5C5E"
  clinical-teal-deep: "#0B4648"
  surgical-teal: "#0F3D3E"
  active-rail-teal: "#16595A"
  code-badge-tint: "#EAF0EF"
  code-badge-border: "#D1DFDD"
  risk-low: "#15803D"
  risk-low-tint: "#ECFDF5"
  risk-moderate: "#B45309"
  risk-moderate-tint: "#FEF3C7"
  risk-high: "#C2410C"
  risk-high-tint: "#FFEDD5"
  risk-critical: "#B91C1C"
  risk-critical-tint: "#FEE2E2"
  risk-critical-ink: "#991B1B"
  warm-bone: "#FAF8F3"
  clinical-white: "#FFFFFF"
  warm-alabaster: "#F3EFE6"
  calibration-track: "#ECE8DD"
  hairline-stone: "#E4E0D5"
  parchment-strong: "#CCC6B6"
  row-divider: "#EFECE3"
  charcoal-ink: "#1A2228"
  slate-teal-ink: "#48575B"
  rail-ink-light: "#E6F0EF"
  rail-ink-muted: "#90B7B4"
  neutral-unindicated: "#64748B"
typography:
  display:
    fontFamily: "JetBrains Mono, ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "1.875rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "0em"
    fontFeature: "tnum"
  headline:
    fontFamily: "Public Sans, ui-sans-serif, system-ui, -apple-system, sans-serif"
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.333
    letterSpacing: "-0.025em"
  title:
    fontFamily: "Public Sans, ui-sans-serif, system-ui, -apple-system, sans-serif"
    fontSize: "1rem"
    fontWeight: 700
    lineHeight: 1.5
    letterSpacing: "0em"
  body:
    fontFamily: "Public Sans, ui-sans-serif, system-ui, -apple-system, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: "0em"
  label:
    fontFamily: "Public Sans, ui-sans-serif, system-ui, -apple-system, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1.333
    letterSpacing: "0.05em"
  mono:
    fontFamily: "JetBrains Mono, ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1.333
    letterSpacing: "0em"
    fontFeature: "tnum"
rounded:
  sm: "4px"
  md: "6px"
  lg: "8px"
  full: "9999px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "20px"
  xl: "24px"
  "2xl": "36px"
components:
  button-primary:
    backgroundColor: "{colors.clinical-teal}"
    textColor: "{colors.clinical-white}"
    typography: "{typography.body}"
    rounded: "{rounded.md}"
    padding: "0.55rem 1rem"
  button-primary-hover:
    backgroundColor: "{colors.clinical-teal-deep}"
  button-secondary:
    backgroundColor: "{colors.clinical-white}"
    textColor: "{colors.charcoal-ink}"
    typography: "{typography.body}"
    rounded: "{rounded.md}"
    padding: "0.5rem 0.9rem"
  button-secondary-hover:
    backgroundColor: "{colors.warm-alabaster}"
  button-danger-ghost:
    backgroundColor: "{colors.clinical-white}"
    textColor: "{colors.risk-critical-ink}"
    rounded: "{rounded.md}"
    padding: "0.38rem 0.65rem"
  button-danger-ghost-hover:
    backgroundColor: "{colors.risk-critical-tint}"
  input-clinical:
    backgroundColor: "{colors.clinical-white}"
    textColor: "{colors.charcoal-ink}"
    rounded: "{rounded.md}"
    padding: "0.55rem 0.75rem"
    width: "100%"
  pill-scale:
    backgroundColor: "{colors.warm-bone}"
    textColor: "{colors.charcoal-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.md}"
    padding: "0.36rem 0.5rem"
  pill-scale-checked:
    backgroundColor: "{colors.clinical-teal}"
    textColor: "{colors.clinical-white}"
  panel-clinical:
    backgroundColor: "{colors.clinical-white}"
    rounded: "{rounded.lg}"
    padding: "1.25rem"
  badge-code:
    backgroundColor: "{colors.code-badge-tint}"
    textColor: "{colors.surgical-teal}"
    typography: "{typography.mono}"
    rounded: "{rounded.sm}"
    padding: "0.18rem 0.5rem"
  nav-rail-item:
    textColor: "{colors.rail-ink-light}"
    typography: "{typography.body}"
    rounded: "{rounded.md}"
    padding: "0.5rem 0.625rem"
  nav-rail-item-active:
    backgroundColor: "{colors.active-rail-teal}"
    textColor: "{colors.clinical-white}"
---

# Design System: ErgoPakar WFH

## Overview

**Creative North Star: "Atlas Klinik Muskuloskeletal"**

ErgoPakar WFH treats musculoskeletal self-screening and expert-system administration like an interactive clinical reference atlas rather than a generic admin panel. Warm bone-paper surfaces host crisp white diagnostic panels bounded by 1px hairline stone rules, anchored by a deep surgical-teal navigation rail on the left. A numbered consultation progression strip (`1` to `3`) guides the screening workflow, while live Certainty Factor (CF) calibration bars sit alongside segmented 6-step symptom controls and sequential rule-iteration traces so users can verify how each symptom drives Carpal Tunnel Syndrome (`P01`) and Low Back Pain (`P02`) certainty scores from `0.00` to `1.00`.

The aesthetic rejects opaque black-box diagnostic cards, floating drop-shadow clutter, and sterile gray SaaS tables. Density stays calibrated for extended reading and rapid data entry: comfortable line measures (`68ch`–`75ch`), inline hairline summary bars instead of heavy multi-card KPI strips, unambiguous semantic risk tiers, and strict tabular monospace alignment across every catalog index (`P01`, `G01`–`G14`, `R01`–`R16`, `K01`–`K05`) and mathematical weight (`MB`, `MD`, `CF_pakar`, `CF_user`, `CF_combine`).

**Key Characteristics:**
- **Warm Paper & Surgical Teal Grounding**: A warm bone canvas (`#FAF8F3`) and crisp white panels (`#FFFFFF`) paired with a deep surgical-teal sidebar rail (`#0F3D3E`).
- **Flat Hairline Containment**: Panels, nested gauges, inline summary strips, and tables separate via `1px` borders (`#E4E0D5`) and subtle tonal shifts (`#F3EFE6`) instead of drop shadows.
- **Calibrated Clinical Transparency**: Horizontal CF gauge tracks mark explicit `40%`, `70%`, and `85%` thresholds with aligned axis labels above resting rule-index pills, live rule counters, and step-by-step CF iteration tables.
- **Dual-Typeface Discipline**: `Public Sans` handles readable clinical prose and hierarchy while `JetBrains Mono` with tabular numerals locks codes, weights, and certainty percentages into vertical alignment.

## Colors

A restrained clinical-paper palette anchored by surgical and clinical teals, warm neutral surfaces, and a strictly semantic four-tier risk spectrum.

### Primary
- **Clinical Teal** (`#0F5C5E`): Primary action buttons, numbered step circles, checked certainty scale pills, active category filter tabs, live active rule counters, combined CF readouts, text selection background, and focus outlines.
- **Deep Clinical Teal** (`#0B4648`): Hover state for primary action buttons when enabled.
- **Deep Surgical Teal** (`#0F3D3E`): Background of the persistent left navigation rail, mobile top header bar, progression link text, catalog code badge ink, and dominant certainty percentage numerals on diagnostic reports.
- **Active Rail Teal** (`#16595A`): Selected navigation item fill, brand emblem tile, and mobile menu toggle fill inside the dark navigation rail.
- **Code Badge Tint** (`#EAF0EF`): Soft mineral-teal fill for catalog index badges and CTS symptom category chips.
- **Code Badge Border** (`#D1DFDD`): Subtle teal-tinted hairline stroke framing catalog code badges, initial recommendation callouts, and `CF_pakar` preview cards.

### Secondary
- **Clinical Emerald** (`#15803D`): Low-risk (`Risiko Rendah`, `< 40%`) calibration bar fill and confirmation alert icon, paired with **Low-Risk Tint** (`#ECFDF5`) for low-risk badges, active status pills, and positive status banners.
- **Clinical Amber** (`#B45309`): Moderate-risk (`Risiko Sedang`, `40%–69.9%`) calibration bar fill, paired with **Moderate-Risk Tint** (`#FEF3C7`) for moderate-risk badges and LBP ergonomic category chips.
- **Terracotta Warning** (`#C2410C`): High-risk (`Risiko Tinggi`, `70%–84.9%`) calibration bar fill, paired with **High-Risk Tint** (`#FFEDD5`) for high-risk badges.
- **Nerve Crimson** (`#B91C1C`): Critical-risk (`Risiko Sangat Tinggi`, `>= 85%`) calibration bar fill, required-field asterisks, validation error borders and messages, critical summary counters, and the destructive confirmation action button, paired with **Critical-Risk Tint** (`#FEE2E2`) and **Critical Crimson Ink** (`#991B1B`) for critical badges, error alerts, and ghost delete triggers.

### Neutral
- **Warm Bone** (`#FAF8F3`): Primary page canvas, nested gauge and summary inset cards, unselected certainty scale pills, table row hover highlights, and mobile header ink.
- **Clinical White** (`#FFFFFF`): Elevated clinical panels, form inputs, secondary buttons, danger ghost buttons, resting rule-index chips, active table rows, and the delete confirmation dialog.
- **Warm Alabaster** (`#F3EFE6`): Secondary button hover surface, table header bands, collapsible summary bands, recommendation callouts, and empty emblem wells.
- **Calibration Track** (`#ECE8DD`): Neutral recess fill for the CF calibration bar prior to progression.
- **Hairline Stone** (`#E4E0D5`): Standard `1px` structural border on panels, page header dividers, inline summary strip dividers, table header rules, and inset gauge boxes.
- **Strong Parchment Border** (`#CCC6B6`): Tactile `1px` interactive border on form inputs, secondary buttons, checkboxes, unselected filter tabs, and certainty scale pills.
- **Subtle Row Divider** (`#EFECE3`): Interior horizontal rules separating symptom rows, table rows, filter tab strips, and disabled input fills.
- **Charcoal Slate Ink** (`#1A2228`): Primary headings, body copy, form labels, symptom statements, and primary table cells.
- **Muted Slate-Teal Ink** (`#48575B`): Secondary descriptions, helper text, uppercase table column headers, gauge axis tick labels, resting rule-chip text, and inactive rule rows.
- **Rail Light Ink** (`#E6F0EF`): Default foreground ink for navigation links and method footer text inside the surgical-teal sidebar.
- **Rail Muted Ink** (`#90B7B4`): Uppercase navigation group labels inside the sidebar rail.
- **Neutral Unindicated Slate** (`#64748B`): Zero-indication (`Tidak Terindikasi`) calibration bar fill and disabled input text, paired with cool slate badge surfaces for unindicated and inactive states.

### Named Rules
**The Clinical Teal Authority Rule.** Clinical Teal (`#0F5C5E`) and Deep Surgical Teal (`#0F3D3E`) exclusively anchor navigation chrome, numbered workflow steps, primary submission actions, active filters, and verified CF outcomes so interactive intent reads immediately without visual noise.
**The Semantic Risk Reservation Rule.** Emerald (`#15803D`), Amber (`#B45309`), Terracotta (`#C2410C`), and Nerve Crimson (`#B91C1C`) are strictly reserved for calculated CF risk tiers, validation errors, and destructive confirmations—never for general decoration or layout accents.

## Typography

**Display Font:** Public Sans (with `ui-sans-serif, system-ui, -apple-system, sans-serif` fallback)
**Body Font:** Public Sans (with `ui-sans-serif, system-ui, -apple-system, sans-serif` fallback)
**Label/Mono Font:** JetBrains Mono (with `ui-monospace, SFMono-Regular, Menlo, monospace` fallback)

**Character:** Self-hosted `Public Sans` provides crisp, legible Indonesian clinical prose with restrained humanist warmth, while `JetBrains Mono` enforces strict column alignment on catalog codes, formulas, and decimal CF traces.

### Hierarchy
- **Display** (`700`, `1.875rem` / `30px`, `1.2` line-height, tabular numerals, `JetBrains Mono`): Dominant certainty percentage figure in the consultation report verdict box.
- **Headline** (`700`, `1.5rem` / `24px`, `1.333` line-height, `-0.025em` tracking, `Public Sans`): Page-level primary headings.
- **Title** (`700`, `1rem`–`1.125rem` / `16px`–`18px`, `1.5` line-height, `Public Sans` / `JetBrains Mono` for numerals): Numbered panel headings (`1. Profil Pekerja WFH`, `2. Penilaian Gejala`, `3. Kontribusi Aturan CF`), live gauge percentages, inline summary strip metric counters (`18px`), and rule-weight previews.
- **Body** (`400`–`500`, `0.875rem`–`0.9375rem` / `14px`–`15px`, `1.4`–`1.5` line-height, `Public Sans`): Page subtitles (`68ch`–`75ch` measure), symptom descriptions (`0.9375rem`), form inputs (`0.9375rem`), buttons (`0.875rem`), and data table cells (`0.875rem`).
- **Label** (`600`, `0.6875rem`–`0.75rem` / `11px`–`12px`, `1.333` line-height, `0.05em` uppercase tracking on headers, `Public Sans`): Form field labels, workflow progression links, badges, segmented certainty labels, uppercase table column headers, and sidebar navigation section headers (`11px`).
- **Mono** (`600`–`700`, `0.6875rem`–`0.75rem` / `11px`–`12px`, `1.333` line-height, tabular numerals, `JetBrains Mono`): Catalog indices (`P01`, `G01`–`G14`, `R01`–`R16`, `K01`), step circle badges, resting rule chips (`R01·G01`), active rule counters (`0/16 aktif`), sidebar counters, aligned gauge axis ticks (`0.00`, `0.40`, `0.70`, `0.85`, `1.00`), rule formulas, and CF iteration columns.

### Named Rules
**The Tabular Numeric Rule.** Every numeric score, percentage, duration, table index, and Certainty Factor weight uses `JetBrains Mono` combined with tabular lining numerals (`font-variant-numeric: tabular-nums`) so multi-decimal columns and live-updating gauges never jitter horizontally.

## Layout

The application uses a persistent two-region shell on desktop (`>= 1024px`): a fixed `256px` (`16rem`) dark surgical-teal navigation rail on the left and a fluid main workspace on the right centered at `1380px` maximum width. Below `1024px`, the rail collapses behind an accessible toggle in a compact top header bar. Workspace padding scales smoothly across breakpoints (`16px` horizontal and `24px` vertical on mobile, `28px` horizontal at `640px`, and `36px` horizontal by `32px` vertical at `1024px`).

Inside the workspace, page sections stack vertically on a `24px` (`1.5rem`) rhythm beneath a bottom-bordered header bar (`16px` bottom padding, `1px` `#E4E0D5` rule). On the primary diagnosis screen, a compact numbered progression strip (`1 → 2 → 3`) anchors navigation above the 2-column calibration gauge grid (`>= 768px`, `20px` gap), 4-column worker profile grid (`>= 1024px`, `16px` gap), and 12-column assessment split (`8:4` symptom checklist to sticky live rule trace with `24px` top offset and `24px` gap at `>= 1280px`). Consultation history metrics condense into a single inline hairline summary strip divided vertically (`1px solid #E4E0D5`) above `640px`. Dedicated creation and editing forms constrain to `768px` (`48rem`) maximum width, and print styles hide navigation chrome and non-print action bars to produce clean single-column clinical reports.

### Named Rules
**The Asymmetric Calibration Split Rule.** On desktop (`>= 1280px`), diagnostic evaluation splits `8:4` between the scrollable symptom assessment panel and a sticky right-hand live CF trace panel (`24px` top offset) so rule feedback updates beside the user's current symptom row without page jumping.

## Elevation & Depth

ErgoPakar WFH uses a **flat, hairline-layered depth model** rather than ambient card shadows. Structural hierarchy is conveyed through surface contrast (`#FAF8F3` warm bone canvas stepping up to `#FFFFFF` primary panels, then stepping back down to `#FAF8F3` or `#F3EFE6` for nested inset gauges, table header bands, and formula summaries) bounded by crisp `1px` solid borders (`#E4E0D5` and `#CCC6B6`). Drop shadows are deliberately absent from panels, buttons, badges, and inputs at rest.

### Shadow Vocabulary
- **Input Focus Halo** (`box-shadow: 0 0 0 3px rgba(15, 92, 94, 0.14)`): Soft Clinical Teal ring applied exclusively on active text and select inputs alongside a border shift to `#0F5C5E`.
- **Confirmation Modal Lift** (`box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1)`): Elevated modal shadow reserved strictly for the native delete confirmation dialog layered over a dimmed backdrop (`rgba(15, 23, 42, 0.45)`).

### Named Rules
**The Flat-By-Default Rule.** Panels, nested cards, buttons, and table surfaces carry zero `box-shadow` at rest; depth is communicated through warm bone-to-white tonal layering and `1px` hairline borders, reserving shadows strictly for active input focus rings and the destructive confirmation modal.

## Shapes

Every element follows a disciplined, low-radius technical geometry tailored to dense clinical documentation. Radii step intentionally by structural scale: `4px` for compact inline code badges, risk and category chips, resting rule-index chips, navigation count pills, and custom scrollbar thumbs; `6px` for interactive controls (buttons, text inputs, select fields, category tabs, certainty scale pills, sidebar links, and inset callout boxes); `8px` for primary clinical panels, nested gauge containers, inline summary bars, alert banners, and the confirmation dialog; and `9999px` full-pill rounding exclusively on CF calibration tracks, progress fills, numbered progression circles (`20px` diameter), and circular status icon wells (`40px`–`48px` diameter). Structural panels wrapping full-bleed table headers or disclosure bands clip overflowing children cleanly to their `8px` corners.

### Named Rules
**The Concentric Radius Hierarchy Rule.** Structural containers use `8px` corners, interactive controls inside them use `6px` corners, inline badges use `4px` corners, and only linear CF calibration bars, numbered step badges, and status icon wells use `9999px` pill geometry.

## Components

Components prioritize immediate tactile clarity, clear hover and focus-visible states (`150ms ease` transitions, `2px` `#0F5C5E` outline with `2px` offset on keyboard focus), and zero ambiguity between primary, secondary, and destructive actions.

### Buttons
- **Shape:** Subtle rounded rectangle (`6px` radius).
- **Primary:** Clinical Teal fill (`#0F5C5E`) and border (`1px solid #0F5C5E`), white `600`-weight `14px` text, `0.55rem 1rem` padding, `0.5rem` icon gap.
- **Hover / Disabled:** Shifts to Deep Clinical Teal (`#0B4648`); disabled drops to `opacity: 0.55` with a disabled cursor.
- **Secondary:** Clinical White fill (`#FFFFFF`), `1px solid #CCC6B6` border, Charcoal Slate Ink (`#1A2228`), `0.5rem 0.9rem` padding; hovers to `#F3EFE6` with `#9C9584` border.
- **Danger Ghost:** Clinical White fill (`#FFFFFF`), Critical Crimson Ink (`#991B1B`), `1px solid #FECACA` border, `0.38rem 0.65rem` padding at `13px` (`0.8125rem`); hovers to `#FEE2E2` fill and `#F87171` border.

### Chips & Badges
- **Catalog Code Badge:** `JetBrains Mono` `12px` (`0.75rem`) `600`-weight tabular numerals, `0.18rem 0.5rem` padding, `4px` radius, `#EAF0EF` fill, `#0F3D3E` ink, `1px solid #D1DFDD` border.
- **Resting Rule-Index Chip:** Compact `11px` `JetBrains Mono` pill (`4px` radius, `2px 6px` padding, `#FFFFFF` fill, `1px solid #E4E0D5` border, `#48575B` ink) rendering `R01·G01` rule pairs at rest prior to symptom selection.
- **Category Badge:** `12px` `500`-weight chip (`4px` radius, `2px 8px` padding) color-coded by clinical domain: CTS Ergonomics (`#E6F4F4` / `#0F5C5E` / `#B6DADA`), CTS (`#EAF0EF` / `#0F3D3E` / `#C4D6D4`), LBP Ergonomics (`#FEF3C7` / `#92400E` / `#FDE68A`), LBP (`#FFF7ED` / `#9A3412` / `#FED7AA`), and general fallback (`#F3EFE6` / `#3E4B4E` / `#DDD6C5`).
- **Risk Tier Badge:** `12px` `600`-weight status badge (`4px` radius, `2px 10px` padding) mapping the five certainty tiers (`Tidak Terindikasi`, `Risiko Rendah`, `Risiko Sedang`, `Risiko Tinggi`, `Risiko Sangat Tinggi`) to their semantic tint, ink, and border tokens.

### Cards / Containers
- **Corner Style:** `8px` radius, clipping child header bands and tables cleanly to the outer perimeter.
- **Background:** `#FFFFFF` on primary panels and inline hairline summary bars; `#FAF8F3` on nested gauge cards and metric summary callouts; `#F3EFE6` on table header bands and collapsible disclosure summaries.
- **Shadow Strategy:** Flat at rest (`box-shadow: none`); separated strictly by borders and tonal contrast.
- **Border:** `1px solid #E4E0D5` outer border and `#EFECE3` interior dividers (plus `1px` vertical `#E4E0D5` dividers inside inline summary bars above `640px`).
- **Internal Padding:** `20px` (`1.25rem`) for diagnostic panels, `24px` (`1.5rem`) for master-data forms, `16px` (`1rem`) for nested gauge cards and filter bars, and `10px 16px` to `14px 20px` for compact progression and inline summary strips.

### Inputs / Fields
- **Style:** Full-width (`100%`), `#FFFFFF` background, `1px solid #CCC6B6` border, `6px` radius, `0.55rem 0.75rem` padding, `15px` (`0.9375rem`) text, `1.4` line-height, `#5C6B70` placeholder ink.
- **Hover / Focus:** Border darkens to `#8F8977` on hover; focus switches border to `#0F5C5E` with a `0 0 0 3px rgba(15, 92, 94, 0.14)` halo and removes the default browser outline.
- **Error / Disabled:** Validation error switches border to `#B91C1C` above `12px` crimson helper text; disabled inputs drop to `#EFECE3` fill and `#64748B` text.

### Navigation & Progression
- **Sidebar Rail:** `256px` Deep Surgical Teal (`#0F3D3E`) vertical sidebar grouped under `11px` uppercase `#90B7B4` labels (`Layanan Klinis`, `Kelola Basis Pengetahuan`, `Referensi`). Links use `14px` `500`-weight text, `6px` radius, `16px` stroke icons, and right-aligned monospace count badges (`#0A2D2E` fill, `#A8D5D2` ink). Default items sit in `#D4E6E4` over transparent borders (`#144B4C` hover); active items elevate to `#16595A` fill, `#FFFFFF` ink, and `1px solid #2B7678` border. Mobile viewports collapse the sidebar into a `#0F3D3E` header bar with a `#16595A` menu toggle.
- **Numbered Consultation Progression:** Compact clinical panel (`12px` link text, `#0F3D3E` ink) linking stages `1` (`Profil Pekerja`), `2` (`Penilaian Gejala`), and `3` (`Kontribusi Aturan CF & Simpan Hasil`) via `20px` `#0F5C5E` circular step badges and directional arrows.
- **Category Filter Tabs:** Interactive `role="tab"` buttons inside an accessible `role="tablist"` strip (`aria-selected` synchronized dynamically), switching between `#0F5C5E` active fill and `#FAF8F3` resting fill with `#CCC6B6` border.

### Segmented Certainty Scale & Calibration Track
- **Segmented Certainty Control:** Visually hidden native radio inputs coupled to stacked two-line labels (`62px` minimum width, `0.36rem 0.5rem` padding, `6px` radius, `1px solid #CCC6B6`, `#FAF8F3` fill) displaying the certainty label above its `11px` monospace weight (`0.0`–`1.0`). Checked items invert to `#0F5C5E` fill, `#FFFFFF` label, and `#D7ECEA` numeral; keyboard focus outlines the label with `2px solid #0F5C5E`.
- **CF Calibration Gauge:** `12px`-high full-pill track (`#ECE8DD` background, `1px solid #DDD8C9` border) intersected by three `1px` vertical threshold ticks (`rgba(26, 34, 40, 0.28)`) at `40%`, `70%`, and `85%`, enclosing an animated fill bar (`220ms cubic-bezier(0.16, 1, 0.3, 1)`) in the matching risk color. Positioned `11px` monospace scale markers (`0.00`, `0.40`, `0.70`, `0.85`, `1.00`) align directly beneath their respective percentage ticks above a concise `Ambang:` threshold legend.

## Do's and Don'ts

### Do:
- **Do** anchor every workspace container with `1px solid #E4E0D5` hairline borders on `#FFFFFF` cards over the `#FAF8F3` warm bone canvas.
- **Do** render every catalog code (`P01`, `G01`–`G14`, `R01`–`R16`, `K01`–`K05`), rule weight, and CF decimal in `JetBrains Mono` with tabular numerals.
- **Do** position `0.40`, `0.70`, and `0.85` threshold markers directly beneath their `40%`, `70%`, and `85%` calibration ticks alongside the `Ambang:` legend.
- **Do** expose resting rule-index inventories and live or step-by-step Certainty Factor iteration proofs alongside diagnostic verdicts so every score remains auditable.
- **Do** route destructive deletions through the accessible native confirmation dialog with explicit item identification.

### Don't:
- **Don't** add ambient drop shadows to clinical panel cards, nested gauge boxes, inputs at rest, or buttons; reserve `box-shadow` solely for input focus halos and the destructive confirmation dialog.
- **Don't** apply the four semantic risk hues (`#15803D`, `#B45309`, `#C2410C`, `#B91C1C`) to decorative chrome, navigation items, or primary submit buttons.
- **Don't** replace the warm bone (`#FAF8F3`) and surgical-teal (`#0F3D3E`) palette with generic cool-gray SaaS backgrounds or ungrounded accent colors.
- **Don't** render proportional sans-serif digits inside CF calculation tables, code badges, or live gauge readouts where vertical decimal alignment matters.
- **Don't** bury expert-system outcomes behind a single percentage without disclosing active rule contributions (`MB`, `MD`, `CF_pakar`, `CF_user`, `CF_combine`).
