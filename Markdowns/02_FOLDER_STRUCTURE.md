# Folder Structure

Feature-grouped structure inside a standard Laravel 11 project.

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   └── LoginController.php
│   │   ├── Student/
│   │   │   ├── HomeController.php
│   │   │   ├── BookController.php        # catalog + detail
│   │   │   └── LoanController.php        # borrow form + status
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── BookManagementController.php
│   │       └── RequestController.php
│   └── Middleware/
│       └── CheckRole.php                 # redirects by role from session

database/
└── seeders/
    ├── DatabaseSeeder.php
    ├── BookSeeder.php                    # dummy books
    ├── CategorySeeder.php                # dummy categories
    └── LoanSeeder.php                    # dummy loan transactions

public/
├── css/
│   ├── app.css                          # global styles, CSS variables
│   ├── components/
│   │   ├── header.css
│   │   ├── button.css
│   │   ├── card.css
│   │   ├── badge.css
│   │   ├── form.css
│   │   └── carousel.css
│   └── pages/
│       ├── home.css
│       ├── books.css
│       ├── book-detail.css
│       ├── loan.css
│       ├── login.css
│       ├── admin-dashboard.css
│       ├── admin-books.css
│       └── admin-requests.css
├── js/
│   └── app.js                           # minimal vanilla JS if needed
└── svg/
    ├── logo.svg                         # e-LiBraRy logo
    ├── bg_lines.svg                     # decorative blue background lines
    ├── folder_icon.svg                  # category folder shape
    ├── login_illustration.svg           # login page right panel
    ├── heading_book_recommendation.svg
    ├── heading_book_category.svg
    └── heading_all_collections.svg

resources/
└── views/
    ├── layouts/
    │   ├── app.blade.php                # student layout (with header)
    │   └── admin.blade.php             # admin layout (with sidebar)
    ├── components/
    │   ├── header.blade.php            # reusable top nav
    │   ├── book-carousel-card.blade.php
    │   ├── book-grid-card.blade.php
    │   ├── category-folder-item.blade.php
    │   ├── category-chip.blade.php
    │   ├── status-badge.blade.php
    │   └── app-button.blade.php
    ├── auth/
    │   └── login.blade.php
    ├── student/
    │   ├── home.blade.php
    │   ├── books/
    │   │   ├── index.blade.php          # All Collections
    │   │   └── show.blade.php           # Book Detail
    │   └── loans/
    │       ├── create.blade.php         # Borrow Form
    │       └── index.blade.php          # Loan Status
    └── admin/
        ├── dashboard.blade.php
        ├── books/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   └── edit.blade.php
        └── requests/
            └── index.blade.php

routes/
└── web.php                              # all routes defined here
```
