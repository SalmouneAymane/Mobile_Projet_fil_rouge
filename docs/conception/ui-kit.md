# UI Kit — Online Learning Platform

## Purpose and Identity

This UI kit defines the visual conventions for the online-learning platform's student homepage and course experience. The identity is warm, encouraging, and focused: a rose-red palette supports a clear learning interface without making progress or course content feel like a social feed. The name **Online Learning** is a working label; no final product name has been established.

## Color Tokens

| Role | Token | Value | Usage |
|---|---|---|---|
| Text | `--text` | `#0e0506` | Body text and headings |
| Background | `--background` | `#fcf3f4` | Main page background |
| Primary | `--primary` | `#d4424e` | Main actions and selected states |
| Secondary | `--secondary` | `#e87f87` | Supporting highlights and progress details |
| Accent | `--accent` | `#e8525f` | Links, focus details, and small emphasis |
| Surface | `--surface` | `#ffffff` | Cards and form controls |
| Elevated surface | `--surface-elevated` | `#f8e4e6` | Soft rose panels and selected backgrounds |
| Border | `--border` | `#efd0d3` | Card, input, and divider borders |
| Muted text | `--muted` | `#70585b` | Supporting text and metadata |
| Primary foreground | `--on-primary` | `#ffffff` | Text and icons on primary buttons |

```css
:root {
  --text: #0e0506;
  --background: #fcf3f4;
  --primary: #d4424e;
  --secondary: #e87f87;
  --accent: #e8525f;
  --surface: #ffffff;
  --surface-elevated: #f8e4e6;
  --border: #efd0d3;
  --muted: #70585b;
  --on-primary: #ffffff;
}

html.dark {
  --text: #fcf3f4;
  --background: #190d0f;
  --primary: #d4424e;
  --secondary: #e87f87;
  --accent: #e8525f;
  --surface: #241416;
  --surface-elevated: #351c20;
  --border: #573238;
  --muted: #d7b9bc;
  --on-primary: #ffffff;
}
```

Use the palette consistently and do not rely on color alone to convey lesson status or progress. Pair color with a label, icon, or value.

## Typography

Use **Inter** or a system sans-serif stack for a clear, familiar learning interface.

| Usage | Size / Line Height | Weight |
|---|---|---|
| Hero heading | `36/42` desktop, `30/36` mobile | 700 |
| Section heading | `24/30` | 700 |
| Course title | `18/24` | 700 |
| Body | `16/24` | 400 |
| Labels and controls | `14/20` | 600 |
| Metadata | `12/16` | 500 |

Keep headings concise and use sentence case. Reserve uppercase text for small, non-essential labels.

## Spacing and Layout

| Token | Value |
|---|---:|
| `xs` | 4 px |
| `sm` | 8 px |
| `md` | 12 px |
| `lg` | 16 px |
| `xl` | 24 px |
| `section` | 40 px |

- Content container: `max-width: 1200px`
- Desktop layout: 12-column grid with a 24px gutter
- Mobile page gutters: 16px
- Course catalog: 1 column on small screens, 2 on tablet, and 3 on desktop
- Keep the main learning action visible near the top of the student homepage.

## Shape and Elevation

- Small controls: `8px` radius
- Course cards and panels: `16px` radius
- Primary actions: `10px` radius
- Use subtle borders and restrained shadows to separate surfaces; avoid heavy elevation.
- Focus indicators must be clearly visible and use the accent color with sufficient offset.

## Components

### Navigation

- Brand label: **Online Learning** (working label until the product name is chosen).
- Include links to **Courses** and **My learning**, plus a clear sign-in or account action.
- Provide a separate tutor entry point without making tutor administration the student homepage's primary action.
- Collapse navigation into a keyboard-accessible menu on narrow screens.

### Homepage Hero

- Welcome the learner and describe the benefit: reliable access to lessons, visible progress, and feedback.
- Use one prominent action to continue learning or explore courses.
- Avoid unsupported course, learner, or success counts.

### Course Search and Filters

- Search by course title, topic, or tutor.
- Use clear, horizontally scrollable topic filters on mobile.
- Make the selected filter visible and expose its state accessibly.
- Provide a helpful empty state and a reset action.

### Course Card

- Show the course title, tutor, concise description, learning format, and progress when available.
- Label progress with text or a percentage as well as a visual bar.
- Provide a clear action such as **Continue learning** or **View course**.
- Treat sample course content in the mockup as illustrative, not as live catalogue data.

### Progress and Feedback

- Show lesson completion in plain language, such as “3 of 8 lessons complete.”
- Make tutor feedback easy to locate from the relevant course or lesson.
- Do not imply that progress is a measure of a student's ability or worth.

### Responsive and Accessible Behavior

- Support keyboard navigation and visible focus for every interactive control.
- Use semantic headings, descriptive button labels, and sufficient text/background contrast.
- Respect reduced-motion preferences and do not use animation as the only way to communicate state.
- Keep all essential course information available at mobile widths.
