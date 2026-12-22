---
marp: true
theme: default
size: 16:9
paginate: true
style: |
  section {
    font-family: "Aptos", "Segoe UI", sans-serif;
    background: #fcf3f4;
    color: #0e0506;
    padding: 48px 64px;
  }
  h1, h2 {
    color: #d4424e;
  }
  h1 {
    font-size: 2.4em;
  }
  h2 {
    font-size: 1.8em;
    margin-bottom: 0.7em;
  }
  ul {
    font-size: 1.15em;
    line-height: 1.55;
  }
  strong {
    color: #d4424e;
  }
  table {
    width: 100%;
    border-collapse: collapse;
  }
  th {
    background: #d4424e;
    color: #ffffff;
  }
  th, td {
    padding: 10px 12px;
    border: 1px solid #efd0d3;
  }
  td {
    background: #ffffff;
  }
  section.title-slide {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    gap: 12px;
    padding: 32px 48px 40px;
  }
  section.title-slide .logos {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 28px;
    width: 100%;
    margin: 8px 0 18px;
  }
  section.title-slide .logos img {
    max-height: 88px;
    width: auto;
    object-fit: contain;
  }
  section.image-only {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 24px;
  }
  section.image-only .diagram {
    max-width: 100%;
    max-height: 500px;
    object-fit: contain;
  }
  .logos img { height: 46px; max-width: 130px; object-fit: contain; }
---

<!-- _class: title-slide -->
<div class="logos"><img src="assets/ofppt.png" alt="OFPPT"><img src="assets/solicode.png" alt="Solicode"></div>

# MathPath
### Online Mathematics Learning Platform

- **Student**: Aymane Salmoune
- **Supervisor**: ES-SARRAJ Fouad

---

# Contents

1. Introduction
2. Project Context
3. Methodology
4. Functional Analysis
5. Technical Analysis
6. Design
7. Implementation
8. Conclusion

---
<!-- _class: image-only -->
<!-- _paginate: false -->

# Introduction

---

# Introduction

MathPath is a learning platform for first-year university students.

- Bring mathematics courses together in one place
- Make videos, PDFs, and exercises easy to access
- Track lesson progress
- Help tutors manage learning resources

This presentation covers Sprint 0: project scoping and the interactive mockup.

---

<!-- _class: image-only -->
<!-- _paginate: false -->

# Project Context

---

# Project Context

- **Tutor — Sabiri:** wants to organize courses and spend less time managing groups, links, and files.
- **Student — Amine:** wants to find courses quickly, resume lessons, and get clear feedback.
- **Core subjects:** algebra, calculus, linear algebra, probability, statistics, and exam preparation.

The empathy maps capture initial assumptions that still need to be validated with users.

---

<!-- _class: image-only -->
<!-- _paginate: false -->

# Methodology

---

# Methodology

### Scrum

- Organize work into sprints
- Prioritize the backlog using MoSCoW
- Demonstrate and review work at the end of each sprint
- Adapt scope based on feedback

---

# Sprint 0

- Define the product scope and adapt the product vision
- Prepare empathy maps and personas
- Create user stories and the product backlog
- Develop the UI kit, user flow, and interactive mockup
- Sprint review: December 18, 2026
- Decision: Conditional GO for Sprint 1

---

<!-- _class: image-only -->

# Scrum Framework

<img class="diagram" src="assets/scrum-cycle.png" alt="Scrum roles, artifacts, and sprint events" style="height: 450px;">

---

<!-- _class: image-only -->

# 2TUP Process

<img class="diagram" src="assets/2tup-process-en.svg" alt="2TUP Y-cycle process: functional and technical analysis converge into design, implementation, and testing" style="height: 500px;">

---

<!-- _class: image-only -->
<!-- _paginate: false -->

# Functional Analysis

---

# Empathy Maps

### Sabiri — Tutor

- Manages resources across WhatsApp, Drive, and other links
- Is concerned about unauthorized sharing of course materials
- Needs a quicker way to manage subjects and resources

### Amine — Student

- Saves PDFs and watches lesson videos
- Sometimes encounters unavailable links
- Wants to track progress and find tutor feedback

---

<!-- _class: image-only -->

# Design Thinking

<img class="diagram" src="assets/design-thinking.png" alt="Design Thinking stages: empathize, define, ideate, prototype, and test" style="height: 450px;">

---

# Problem Statement

**How might we help tutors organize mathematics courses while giving first-year students reliable access to lessons, resources, and feedback?**

### Expected Benefits

- Less manual administration
- Centralized learning resources
- Visible learning progress
- Feedback that is easy to find

---

# Ideation

- A course catalog filterable by subject
- Search by title, topic, or tutor
- Lesson pages with videos and PDFs
- Tracking for completed lessons
- Course management tools for tutors
- Exercise corrections and comments

---

<!-- _class: image-only -->
<!-- _paginate: false -->

# Technical Analysis

---

# Technology Stack

| Layer | Technologies |
|---|---|
| Backend | PHP / Laravel |
| Database | MySQL |
| Frontend | HTML, Tailwind CSS, JavaScript |
| API | PHP / JSON |
| Build | Vite |
| Testing | PHPUnit or Pest |

The HTML mockup currently runs independently from the backend.

---

# Planned Architecture

- Separate models, repositories, and services
- Route operations through a PHP API
- Have the interface retrieve data with `fetch`
- Add authentication and role management in later sprints
- Organize course, subject, lesson, and resource data

---

<!-- _class: image-only -->
<!-- _paginate: false -->

# Design

---

# Mockup

- Mathematics-focused home page
- First-year university course catalog
- Continue-learning card and next lesson
- Course search and subject filters
- Responsive navigation and light/dark theme
- Sample content not connected to a backend

---

# Student User Flow

1. The student opens the home page
2. They browse or search for a course
3. They filter courses by subject
4. They open a lesson
5. They access resources and check their progress
6. They review tutor feedback

---

<!-- _class: image-only -->
<!-- _paginate: false -->

# Implementation

---

# Sprint 0 Deliverables

- Interactive mockup completed
- Course catalog tailored to university mathematics
- Search, filters, and reset behavior tested
- Mobile navigation checked
- Light/dark theme checked
- Empathy maps, personas, product vision, and backlog updated

**No application business features were implemented during this session.**

---

<!-- _class: image-only -->
<!-- _paginate: false -->

# Conclusion

---

# Conclusion

Sprint 0 defined the scope of MathPath and produced a mockup focused on first-year university mathematics.

Next steps:

- Validate the user flows with students and a tutor
- Implement subjects and courses
- Add lessons and PDF resources
- Build authentication and progress tracking
- Add tutor feedback
