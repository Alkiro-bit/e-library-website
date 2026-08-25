# Routes & Middleware

## `routes/web.php`

```php
<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Student\HomeController;
use App\Http\Controllers\Student\BookController;
use App\Http\Controllers\Student\LoanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookManagementController;
use App\Http\Controllers\Admin\RequestController;

// ── Auth ──────────────────────────────────────────────
Route::get('/login',  [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout',[LoginController::class, 'logout'])->name('logout');

// ── Student routes ────────────────────────────────────
Route::middleware(['auth.role:siswa'])->prefix('')->group(function () {
    Route::get('/',          [HomeController::class, 'index'])->name('home');
    Route::get('/books',     [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{isbn}', [BookController::class, 'show'])->name('books.show');
    Route::get('/borrow/{isbn}', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/borrow',   [LoanController::class, 'store'])->name('loans.store');
    Route::get('/loans',     [LoanController::class, 'index'])->name('loans.index');
});

// ── Admin routes ──────────────────────────────────────
Route::middleware(['auth.role:petugas'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/books',           [BookManagementController::class, 'index'])->name('books.index');
    Route::get('/books/create',    [BookManagementController::class, 'create'])->name('books.create');
    Route::post('/books',          [BookManagementController::class, 'store'])->name('books.store');
    Route::get('/books/{isbn}/edit',[BookManagementController::class, 'edit'])->name('books.edit');
    Route::put('/books/{isbn}',    [BookManagementController::class, 'update'])->name('books.update');
    Route::delete('/books/{isbn}', [BookManagementController::class, 'destroy'])->name('books.destroy');

    Route::get('/requests',               [RequestController::class, 'index'])->name('requests.index');
    Route::patch('/requests/{id}/approve',[RequestController::class, 'approve'])->name('requests.approve');
    Route::patch('/requests/{id}/reject', [RequestController::class, 'reject'])->name('requests.reject');
});
```

---

## `app/Http/Middleware/CheckRole.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        // If not logged in → redirect to login
        if (!session()->has('user')) {
            return redirect()->route('login');
        }

        // If wrong role → redirect to their home
        if (session('user.role') !== $role) {
            return session('user.role') === 'petugas'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return $next($request);
    }
}
```

Register in `bootstrap/app.php` (Laravel 11):
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'auth.role' => \App\Http\Middleware\CheckRole::class,
    ]);
})
```

---

## Session Structure
After login, store the user in session:

```php
// LoginController@login (dummy version)
session([
    'user' => [
        'id'    => '14146',
        'nama'  => 'Altaf Azka',
        'kelas' => 'XII RPL 1',
        'role'  => 'siswa',   // or 'petugas'
    ]
]);
```

Access in Blade:
```blade
{{ session('user.nama') }}
{{ session('user.role') }}
```

Access in Controllers:
```php
$user = session('user');
$role = session('user.role');
```
