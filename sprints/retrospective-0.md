# Sprint 0 Retrospective: Scoping, Macro Design, and Mockup

## 1. Ceremony Identification
- **Reviewed Sprint:** Sprint 0 — Project Scoping, Macro Design, and Home Page Mockup
- **Date:** 2026-12-09
- **Participants:** Scrum Master, Technical Lead, and Development Team
- **Framework:** Constructive, empathetic inspection focused on continuous improvement.

## 2. Reflective Review: The Four Pillars
- **What went well:**
  - The HTML/Tailwind/Alpine.js prototype made it possible to validate ergonomics quickly before writing backend logic.
  - Isolating PHP 8.5 in the terminal avoided conflicts with Apache (PHP 8.2) on the workstation.
  - The MySQL connection and Laravel 13 Hello World with PHPUnit secured the technical environment early.
- **What slowed us down or caused problems:**
  - Older documents contained scope differences (Android/NativePHP and outdated folder structures) that had to be aligned.
  - The Product Backlog exceeded the compactness limit and pointed to obsolete relative paths.
- **What we learned:**
  - Relative links and the 150-line limit must be checked as soon as an engineering document is created.
  - Keeping Laravel's native `src/tests/` folder simplifies work with the VS Code Test Explorer UI.
- **Opportunities for improvement:**
  - Systematically write PHPUnit Feature and Unit tests from Sprint 1 for every new feature.

## 3. Continuous Improvement Action Plan for Sprint 1
- **Action 1 — Automatic link and compactness checks:**
  - **Owner:** Technical Lead.
  - **Success measure:** Zero broken links and no Markdown file above 150 lines during Sprint 1 Review.
- **Action 2 — Enforce the two-layer architecture and PHPUnit testing:**
  - **Owner:** Development Team.
  - **Success measure:** Zero Eloquent queries in controllers and 100% coverage of normal and 404 cases with PHPUnit.
- **Action 3 — End-of-sprint snapshot:**
  - **Owner:** Technical Lead.
  - **Success measure:** Archive all validated Sprint deliverables in `../sprints/sprint-0X/` after each review.

## 4. Agreed Team Rules
- Respect the chronological Scrum sequence (Delivery + Discovery S+1 at the end of the sprint).
- Run `php artisan test` and `npm run build` before validating a User Story.
