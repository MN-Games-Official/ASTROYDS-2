# Accessibility Checklist

This document outlines the accessibility standards applied to the Astroyds website.

## 1. Visual Design
- **Color Contrast:** All text must meet WCAG AA standards (4.5:1 for normal text, 3:1 for large text). Verified against both light and dark modes.
- **Typography:** Uses readable fonts (`Inter`, `system-ui`, `sans-serif`) with clear hierarchy. Headings (`Times New Roman`, `Georgia`, `serif`) scale appropriately.
- **Focus Indicators:** Ensure all interactive elements have visible focus styles (e.g., `focus:ring` utilities in Tailwind).

## 2. Interactive Elements
- **Forms:** All input fields have associated `<label>` elements or `aria-label` attributes.
- **Buttons & Links:** Use semantic HTML (`<button>` for actions, `<a>` for navigation). Ensure sufficient hit areas (minimum 44x44 CSS pixels).
- **Navigation:** Implement a "Skip to main content" link for keyboard users.

## 3. Content & Media
- **Alternative Text:** All `<img />` tags must include descriptive `alt` attributes. Empty `alt=""` is used for purely decorative images.
- **Motion & Animation:** Respect `prefers-reduced-motion` media queries. Animations (like the hero canvas or Lottie files) must pause or be disabled if the user prefers reduced motion.
- **Semantic HTML:** Use proper landmark elements (`<header>`, `<nav>`, `<main>`, `<article>`, `<footer>`).

## 4. Testing
- Use automated tools like axe DevTools or Lighthouse to run accessibility audits.
- Perform manual testing with keyboard navigation (Tab, Shift+Tab, Enter, Space).
- Test with a screen reader (e.g., NVDA, VoiceOver) to ensure semantic structure and logical reading order.
