# E-Library Management System — Project Overview (Laravel + Blade)

## About
A web application for **SMK Negeri 20 Jakarta** built with **Laravel + Blade**.
Two user roles: **Siswa (Student)** and **Petugas/Admin (Library Staff)**.
Frontend is fully Blade-rendered. No separate frontend framework.
Backend integration (database, API) is a later phase — dummy data is used for now.

---

## Tech Stack

| Layer | Choice |
|---|---|
| Framework | Laravel 11 |
| Templating | Blade |
| Styling | Plain CSS (custom, no framework) |
| Interactivity | Alpine.js (via CDN) |
| Dummy Data | Laravel Seeders |
| Images (covers) | Placeholder images via `https://placehold.co` |
| SVG Assets | Inline or `<img src="{{ asset('svg/...') }}">` |
| Icons | Inline SVG or icon font (e.g. Remix Icon via CDN) |
| Font | Google Fonts — Poppins |

---

## Design Identity

| Token | Value |
|---|---|
| Primary | `#141DFE` |
| Background | `#FFFFFF` |
| Text Primary | `#000000` |
| Text Muted | `#9E9E9E` |
| Border | `#E0E0E0` |
| Surface | `#F5F5F5` |
| Success | `#00F700` |
| Warning | `#FF8400` |
| Danger | `#FF0034` |
| Font | Poppins (Google Fonts) |

---

## Roles & Access

| Role | Access |
|---|---|
| Siswa | Home, Books, Book Detail, Borrow Form, Loan Status |
| Petugas/Admin | Dashboard, Book Management (CRUD), Borrow Requests |

Role is stored in Laravel `session` after login.
Route groups are protected by a custom middleware `CheckRole`.

---

## Dummy Data Strategy
All dummy data lives in **Laravel Seeders** (`database/seeders/`).
Controllers call the seeder data via static arrays or a helper service.
When real database is ready: swap the static arrays for Eloquent queries — no view changes needed.

---

## Alpine.js Usage
Loaded via CDN in the base layout:
```html
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
```
Used for:
- Infinite carousel auto-scroll (Home)
- Category filter (Books page)
- Mobile menu toggle (Header)
- Modal/dialog (Borrow confirmation, Delete confirm)
