# TASK: Global Public Footer Component & UI Redesign

Use `docs/design-references/footer.png` as the primary visual reference for the Global Public Footer Component & UI Redesign task.

You MUST inspect the reference image before implementation.

Follow the existing project architecture, design system, and established UI/UX conventions.

Reproduce the visual reference as closely as possible using real, reusable, responsive UI components. Never use the mockup itself as a background image or substitute for the actual implementation.

Mandatory Functional Parity and Strict Anti AI Slop Rules remain non-negotiable.

Inspect, implement, verify, and report.

## 1. Objective

Refactor the existing homepage footer into a reusable global public footer component and redesign its UI based on the attached visual reference.

The objective is to establish a consistent, professional, maintainable, responsive, and production-ready footer across all public-facing pages of the `school-management` application.

This is both an architectural refactoring and a UI/UX redesign task, not merely a visual replacement.

## 2. Mandatory Pre-Implementation Audit

Before modifying any files:

- Understand the existing public layout architecture.
- Identify all public-facing routes, pages, layouts, and components.
- Inspect the existing footer implementation.
- Identify existing school profile data sources, settings, assets, routes, and navigation structures.
- Inspect existing design tokens, typography, colors, spacing, breakpoints, and icon libraries.
- Identify all existing footer functionality.
- Review applicable project instructions, Mandatory Functional Parity Rules, and Strict Anti AI Slop Rules.

Do not introduce a new architectural pattern when the existing architecture already provides an appropriate solution.

## 3. Global Footer Architecture

Convert the existing footer into a single reusable component integrated directly into the shared public layout.

Expected architecture:

```text
Public Layout
├── Global Header
├── Dynamic Page Content
└── Global Footer
```

The footer must automatically appear on all applicable public-facing pages, including:

- Beranda
- Tentang Madrasah
- Ekstrakurikuler
- Galeri
- Berita
- Detail Berita
- PPDB
- Other public-facing pages using the shared public layout

Exclude authentication pages and authenticated dashboards unless the existing architecture explicitly requires otherwise.

Requirements:

- Single source of truth.
- No duplicated footer markup.
- No manual footer imports across individual pages when a shared layout is available.
- No unnecessary dependencies.
- No unnecessary database migrations.
- Preserve the existing architectural conventions.
- Remove obsolete footer implementations after successful integration.

## 4. Visual Reference & Design Direction

Use the attached footer mockup as the primary visual reference.

Design direction:

**Modern Institutional — Clean, Compact, Premium, and Professional.**

The implementation must closely follow the reference in terms of:

- Layout composition.
- Visual hierarchy.
- Typography.
- Color distribution.
- Alignment.
- Content grouping.
- Icon placement.
- CTA positioning.
- Spacing and proportions.
- Overall visual identity.

Do not blindly reproduce image-generation artifacts or inconsistencies.

Adapt the reference intelligently to the existing website design system.

The footer must feel like a natural continuation of the existing public website, not a separate template.

## 5. Footer Structure

### A. PPDB Call-to-Action Section

Create a compact horizontal CTA section at the top of the footer.

Content:

Heading:
"Mari tumbuh bersama kami."

Description:
"Awali perjalanan pendidikan putra-putri Anda bersama MI Darul Hasan."

Primary CTA:
"Informasi PPDB"

Requirements:

- Use the existing PPDB route.
- Use the existing amber accent color.
- Include an appropriate directional icon.
- Ensure responsive alignment.
- Avoid oversized promotional banners.
- Preserve a clear visual hierarchy.

### B. Main Footer

Implement a four-column desktop layout.

**Column 1 — School Identity**

- Original MI Darul Hasan logo.
- School name.
- Existing school tagline.
- Brief school description.
- Instagram, TikTok, and YouTube links.

Use the original logo asset already available in the project.

Never recreate, regenerate, distort, recolor, or replace the official school logo.

**Column 2 — Jelajahi Madrasah**

- Beranda.
- Tentang Kami.
- Ekstrakurikuler.
- Galeri Kegiatan.
- Berita & Informasi.

All links must use valid existing application routes.

**Column 3 — Layanan Akademik**

- Penerimaan Peserta Didik Baru.
- Portal Akademik.
- Hubungi Operator.

Preserve the existing authentication and admission flows.

Do not create placeholder routes or non-functional interactions.

**Column 4 — Hubungi Kami**

- Complete school address.
- Official email address.
- Official phone number.
- Google Maps location link, if a verified location or URL is available.

Use appropriate icons and semantic links where applicable:

- `mailto:`
- `tel:`
- Verified external map URL.

Do not invent contact information or external URLs.

### C. Bottom Footer

Include:

- Dynamic copyright year.
- School name.
- "Hak cipta dilindungi."
- Existing school NPSN.

Use a subtle divider separating the bottom footer from the main content.

## 6. Visual System

Use the existing public website design tokens wherever possible.

Suggested visual direction:

- Background: deep institutional teal.
- Primary text: white.
- Secondary text: muted light teal with sufficient contrast.
- Accent: amber consistent with the existing PPDB button.
- Icons: consistent with the existing icon library.
- Dividers: subtle and low emphasis.
- Border radius: controlled and consistent with the existing design system.

The reference contains subtle decorative wave and mosque silhouette elements.

If implemented:

- Use lightweight CSS or SVG decorations.
- Keep opacity low.
- Ensure decorations never interfere with content readability.
- Ensure decorations do not cause horizontal overflow.
- Mark purely decorative elements as inaccessible to assistive technology.
- Do not introduce large raster backgrounds unnecessarily.

Decorative elements are optional if they conflict with the existing design system or Strict Anti AI Slop Rules.

## 7. Responsive Requirements

**Desktop**

- Four-column main footer layout.
- Horizontal PPDB CTA.
- Consistent alignment with the existing public content container.
- Balanced column widths.

**Tablet**

- Two-column main footer layout.
- Natural content wrapping.
- Consistent spacing and hierarchy.

**Mobile**

- Single-column or appropriately optimized stacked layout.
- CTA must remain easily accessible.
- Comfortable touch targets.
- Contact information must wrap naturally.
- Social media icons must remain accessible.
- No clipped content.
- No horizontal scrolling.
- No excessive vertical whitespace.

Test at representative viewport widths:

- 320px
- 375px
- 390px
- 768px
- 1024px
- 1280px
- 1440px
- 1920px

## 8. Data Integrity & Maintainability

Reuse existing school profile data, settings, configuration, and assets wherever available.

Do not:

- Duplicate school information unnecessarily.
- Hardcode values already managed through existing settings.
- Invent social media URLs.
- Invent contact information.
- Create unnecessary settings modules.
- Add database tables without a justified requirement.

If verified social media URLs or external links are unavailable, omit the corresponding interaction and document the missing data.

Information about the head of madrasah and NIP should not clutter the global footer. Preserve this information in an appropriate existing school profile section if it is not already available elsewhere.

Do not silently discard existing institutional information.

## 9. Mandatory Functional Parity

This requirement is non-negotiable.

All existing functionality must remain intact, including:

- Public navigation.
- Authentication entry points.
- PPDB navigation and registration flows.
- Academic portal access.
- Existing contact interactions.
- Existing school profile data.
- Public page rendering.
- Existing responsive behavior.

Do not remove functionality simply because it is not visible in the reference mockup.

If existing functionality requires relocation, preserve its accessibility and document the change.

Do not modify unrelated business logic, controllers, authorization rules, or database schemas.

## 10. Strict Anti AI Slop Rules

The resulting footer must NOT look like a generic AI-generated website template.

Avoid:

- Excessive gradients.
- Glassmorphism without purpose.
- Neon glow effects.
- Excessive rounded containers.
- Unnecessary cards.
- Decorative badges.
- Random accent colors.
- Excessive icon usage.
- Oversized headings.
- Unnecessary animations.
- Excessive whitespace.
- Generic marketing copy.
- Inconsistent typography.
- Unbalanced column alignment.

Every visual element must have a clear functional or compositional purpose.

Prioritize intentional design, professional alignment, readability, visual rhythm, and institutional credibility.

## 11. Accessibility & Performance

Ensure:

- Semantic `<footer>` and navigation landmarks.
- Proper heading hierarchy.
- Sufficient text contrast.
- Visible keyboard focus states.
- Accessible names for icon-only links.
- Appropriate image alternative text.
- Decorative elements do not interfere with assistive technology.
- Respect for reduced-motion preferences.
- Minimal additional CSS and JavaScript.
- No unnecessary network requests.
- No layout shifts caused by footer assets.

## 12. Mandatory QA & Regression Testing

After implementation:

1. Verify the footer renders exactly once on every applicable public page.
2. Verify the old homepage footer is no longer duplicated.
3. Verify all internal navigation links.
4. Verify PPDB CTA behavior.
5. Verify academic portal authentication entry points.
6. Verify contact links.
7. Verify configured social media links.
8. Verify responsive layouts at all specified viewport widths.
9. Verify keyboard navigation and focus states.
10. Verify there is no horizontal overflow.
11. Verify there are no new browser console errors.
12. Verify there are no new failed asset requests.
13. Perform visual comparison against the reference.
14. Run the applicable Laravel test suite.
15. Run the production frontend build.
16. Check for regressions across public-facing pages.

Use actual browser-based verification where available. Do not claim visual or functional verification based solely on source code inspection.

Do not mark a test as PASS without supporting evidence.

## 13. Scope Protection

This task must remain strictly limited to:

- Global public footer architecture.
- Footer UI/UX redesign.
- Shared public layout integration.
- Necessary functional parity preservation.
- Directly related QA and regression testing.

Do not:

- Redesign the global header.
- Redesign unrelated page sections.
- Introduce unrelated features.
- Modify authenticated dashboards.
- Perform unrelated security hardening.
- Introduce unnecessary architectural refactoring.
- Revert or overwrite unrelated existing changes.

If the Full System QA process is still running, do not modify the active QA baseline. Complete or safely checkpoint the current QA process before starting this implementation.

## 14. Completion Report

Provide a structured final report containing:

- Existing footer architecture findings.
- New component architecture.
- Created files.
- Modified files.
- Removed obsolete implementations.
- Public pages covered.
- Functional parity verification.
- Responsive testing results.
- Visual verification results.
- Laravel test results.
- Production build results.
- Missing or unverified institutional data.
- Remaining issues and limitations.

Update `PROGRES.md` with the implementation checkpoint and record relevant regression results in `QA_REPORT.md` without overwriting previous audit findings.

## Definition of Done

The task is complete only when:

- The footer is implemented as a single reusable global component.
- All applicable public pages use the same footer.
- The UI closely matches the attached visual reference.
- The implementation remains consistent with the existing design system.
- Mandatory Functional Parity is preserved.
- Strict Anti AI Slop Rules are satisfied.
- Responsive and accessibility checks are completed.
- No new regressions are introduced.
- Applicable tests and production build pass.
- All remaining limitations are transparently documented.

Do not merely provide recommendations or an implementation plan. Inspect, implement, verify, and report the completed work.

Execute with the standards of a senior frontend engineer and software architect responsible for a production-grade school management platform.