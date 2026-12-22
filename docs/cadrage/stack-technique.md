# Technical Stack & Tooling — Online Learning Platform

**Project:** Online learning platform for tutors and students  
**Methodology:** Agile/Scrum and TDD

## 1. Technical Requirements

- Make course, lesson, and learning-material access reliable for students.
- Give tutors a straightforward way to organize courses and share resources.
- Show basic lesson completion and make tutor feedback easy to find.
- Separate presentation, application logic, and data access.
- Protect accounts and course data, and reduce common web risks such as SQL injection, cross-site scripting (XSS), and cross-site request forgery (CSRF).
- Support responsive desktop, tablet, and mobile layouts.
- Communicate the limits of content-protection measures; no client-side solution can guarantee that digital content will never be copied.

## 2. Backend

### Laravel with PHP

Laravel remains the backend framework for the project:

- MVC structure separates presentation, application logic, and data access.
- Eloquent ORM can manage users, tutors, courses, lessons, learning resources, progress, and feedback.
- Blade supports reusable server-rendered pages for course and lesson views.
- Middleware can enforce tutor, student, and administrator access rules.
- Built-in validation and CSRF protections, together with parameterized database access and escaped output, support safer request handling.
- The backend can serve both the responsive web application and the planned mobile experience.

### MySQL

MySQL remains the relational database:

- Relations and foreign keys can preserve consistency between users, courses, lessons, resources, progress, and feedback.
- Transactions can protect operations that update related records.
- Laravel and Eloquent provide mature integration with MySQL.
- It supports local development and production deployment.

## 3. Frontend

### Tailwind CSS

- Tailwind CSS supports a consistent, responsive interface for tutors and students.
- Utility classes help build and adjust course, lesson, and progress screens without a large custom stylesheet.
- Responsive breakpoints support desktop, tablet, and mobile layouts.
- Vite builds and optimizes frontend assets for production.

### Preline UI

- Preline UI provides reusable Tailwind components such as navigation, cards, dialogs, and forms.
- These components can speed up building course lists, lesson pages, and tutor forms.
- It works with Tailwind CSS and Blade's server-rendered pages.

### Alpine.js

- Alpine.js provides lightweight interactions for menus, filters, dialogs, and notifications.
- It avoids introducing a full single-page application framework for interactions that do not need one.
- It integrates with Blade-rendered pages.

## 4. Mobile Development

### NativePHP

NativePHP remains the planned option for a native Android experience:

- It can package the Laravel application for Android without requiring a separate mobile codebase.
- Reusing Laravel models, controllers, routes, Blade views, and Tailwind styles can keep web and mobile behavior aligned.
- The initial mobile experience should prioritize the student tasks identified in the empathy maps: signing in, opening course lessons and materials, seeing completion, and finding tutor feedback.
- Confirm NativePHP's suitability for the actual course media and device requirements during a technical proof of concept.

| Criterion | NativePHP | API + Flutter/React Native |
|---|---|---|
| Codebase | One shared Laravel-oriented codebase | Separate mobile application and API integration |
| Development | Reuse existing backend and views where suitable | Additional mobile UI and integration work |
| Maintenance | More centralized when requirements fit | Web and mobile implementations must be coordinated |
| Fit | Candidate for a focused Android learning experience; validate with a proof of concept | Alternative if native media, offline, or device requirements demand it |

## 5. Quality and AI Tooling

### Automated Testing

- PHPUnit or Pest supports the project's TDD approach and the Laravel ecosystem.
- Unit and feature tests should cover course access rules, lesson and resource delivery, progress updates, and tutor feedback visibility.
- Include tests for unauthorized access so course materials and feedback are not exposed across accounts.
- Run the relevant tests before integration and deployment.

### AI Assistance

**GitHub Copilot**

- GitHub Copilot can assist with PHP/Laravel implementation, migrations, validation, and tests.
- Developers remain responsible for reviewing generated code and confirming it meets the requirements.

**Antigravity**

- Antigravity can assist with coordinating related work across models, controllers, views, routes, tests, and documentation.
- Generated changes should be checked against the agreed tutor and student workflows.
