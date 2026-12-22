# Homepage User Flow — Online Learning Platform

## 1. Actors and Journey Objectives

- **Amine (student):** Wants dependable access to course videos and PDFs, a straightforward sign-in, visibility into completed lessons, and easy-to-find tutor feedback.
- **Sabiri (tutor):** Wants to spend less time managing course groups and links, organize course materials, and share them with the intended students.
- **Visitor:** Wants to understand how the platform supports learning and browse the available courses before signing in.

The homepage should:

1. Explain the platform's learning purpose and direct students to continue learning or browse courses.
2. Help visitors and students search and filter the course catalogue.
3. Show a signed-in student's course progress and a clear next lesson when that information is available.
4. Make tutor feedback easy to find from the relevant course.
5. Provide clear sign-in and tutor entry points without making unsupported claims about content protection.

## 2. Mermaid User Flow Diagram (`flowchart TD`)

```mermaid
flowchart TD
    A["Arrive at homepage"] --> B["Understand the learning platform"]
    B --> C{"Choose a journey"}

    C -->|"Browse courses"| D["Search or filter course catalogue"]
    C -->|"Continue learning"| E{"Signed in?"}
    C -->|"Sign in"| F["Student sign-in"]
    C -->|"Tutor workspace"| G["Tutor sign-in"]

    D --> H{"Matching courses?"}
    H -->|"Yes"| I["View course cards"]
    H -->|"No"| J["Show empty state and reset option"]
    J --> D

    I --> K["Open course overview"]
    K --> L{"Course access available?"}
    L -->|"Yes"| M["Open lesson and learning materials"]
    L -->|"Sign in required"| F

    E -->|"Yes"| N["Open current course"]
    E -->|"No"| F
    F --> O["Student learning home"]
    O --> P["Choose next lesson"]
    P --> M
    M --> Q["Mark lesson complete"]
    Q --> R["Review progress or tutor feedback"]

    G --> S["Tutor course workspace"]
```

## 3. Step-by-Step Breakdown and Edge Cases

### Navigation and Hero

- The homepage is the platform's public and student-facing entry point.
- Navigation links lead to the course catalogue, the student's learning area, and a distinct tutor sign-in.
- The main action should prioritize **Continue learning** for signed-in students and **Explore courses** for visitors.
- Do not display invented user totals, course counts, or success statistics.

### Course Catalogue

- Students can search by course title, topic, or tutor and narrow results using topic filters.
- A course card presents a title, tutor, concise description, learning format, and progress when the student is signed in.
- Opening a course shows its overview and lessons. If access requires authentication, ask the learner to sign in and return them to the selected course afterward.
- If no courses match, explain that no results were found and allow the learner to clear filters or change the search.

### Student Learning Journey

- A signed-in student can continue from the next incomplete lesson or choose a course.
- Lesson pages provide access to course videos and supporting materials such as PDFs.
- Students can see which lessons are complete and locate tutor feedback in the relevant course or lesson.
- The interface should not treat incomplete lessons as failure or equate completion with learning quality.

### Tutor Journey

- Tutors use a separate sign-in entry to reach their course workspace.
- The initial design goal is to help tutors organize course materials and share access without relying on scattered links and manual group management.
- Access controls can discourage unauthorized sharing, but the interface must not promise that content cannot be copied.

### Edge Cases

- **No matching courses:** show a plain-language empty state, a reset option, and an editable search.
- **Sign-in required:** explain why sign-in is needed and return the student to the course or lesson they selected.
- **Unavailable lesson or resource:** show a clear error and a retry or support path; do not silently substitute unrelated content.
- **Progress unavailable:** omit the progress indicator or explain that it is not available yet instead of showing a fabricated value.
- **Small screens:** keep search, filters, course actions, and progress usable without horizontal page scrolling.
