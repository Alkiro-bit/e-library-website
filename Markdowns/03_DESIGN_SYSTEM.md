# Design System & CSS

All tokens are defined as CSS custom properties in `public/css/app.css`.
Every other CSS file imports from these variables — never hardcode values.

---

## `public/css/app.css`

```css
/* ── Google Font ── */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

/* ── CSS Variables ── */
:root {
  /* Colors */
  --color-primary:    #141DFE;
  --color-bg:         #FFFFFF;
  --color-text:       #000000;
  --color-muted:      #9E9E9E;
  --color-border:     #E0E0E0;
  --color-surface:    #F5F5F5;
  --color-success:    #00F700;
  --color-warning:    #FF8400;
  --color-danger:     #FF0034;

  /* Typography */
  --font-base:        'Poppins', sans-serif;
  --text-xs:          12px;
  --text-sm:          13px;
  --text-md:          14px;
  --text-base:        16px;
  --text-lg:          18px;
  --text-xl:          24px;

  /* Spacing */
  --space-xs:   4px;
  --space-sm:   8px;
  --space-md:   16px;
  --space-lg:   24px;
  --space-xl:   32px;
  --space-xxl:  48px;

  /* Border radius */
  --radius-sm:  8px;
  --radius-md:  12px;
  --radius-lg:  16px;
  --radius-pill: 30px;

  /* Shadows */
  --shadow-card: 2px 4px 10px rgba(0,0,0,0.12);
  --shadow-carousel: 4px 8px 16px rgba(0,0,0,0.18);
}

/* ── Reset ── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: var(--font-base);
  background-color: var(--color-bg);
  color: var(--color-text);
  font-size: var(--text-base);
  line-height: 1.6;
}

img { display: block; max-width: 100%; }
a   { text-decoration: none; color: inherit; }
```

---

## Typography Scale

| Usage | Size | Weight | Color |
|---|---|---|---|
| Page heading (SVG) | — | — | replaced by SVG asset |
| Section heading (SVG) | — | — | replaced by SVG asset |
| Body large | 16px | 400 | `#000000` |
| Body medium | 14px | 400 | `#000000` |
| Body small / muted | 13px | 400 | `#9E9E9E` |
| Button / nav active | 16px | 700 | context |
| Nav inactive | 16px | 400 | `#9E9E9E` |
| Category chip active | 13px | 600 | `#FFFFFF` |
| Category chip inactive | 13px | 400 | `#000000` |

> All headings like "Book Recommendation", "All Collections", "e-LiBraRy" logo
> are rendered as `<img src="{{ asset('svg/heading_xyz.svg') }}">` — never as `<h1>` or `<p>`.
> Leave a sized container as placeholder until SVG files are ready.

---

## SVG Heading Placeholder Pattern

```blade
{{-- Use this pattern wherever a custom-font heading appears --}}
<div class="svg-heading-placeholder" style="width: 320px; height: 48px;">
  <img src="{{ asset('svg/heading_book_recommendation.svg') }}"
       alt="Book Recommendation"
       style="width: 100%; height: 100%; object-fit: contain;">
</div>
```

If the SVG file doesn't exist yet, the `<img>` simply renders nothing — no broken layout.

---

## Status Colors

| Status | Background | Text |
|---|---|---|
| Aktif / Tersedia | `#00F700` | `#000000` |
| Menunggu | `#FF8400` | `#FFFFFF` |
| Terlambat / Danger | `#FF0034` | `#FFFFFF` |
| Dikembalikan | `#E0E0E0` | `#666666` |
| Tidak Tersedia | `#FF0034` | `#FFFFFF` |
