# Getting Started: Laravel Setup to Hello World

This guide explains how to set up the Laravel application in `src/` and create its first page at `/hello`. The page displays the installed PHP and Laravel versions and uses the existing Tailwind CSS/Vite setup.

> Run the commands from PowerShell. If this repository already has a populated `src/` directory, do not run `composer create-project` again; continue with the existing project.

## 1. Prerequisites

Install and verify:

- PHP 8.3 or later, with the extensions required by Laravel
- Composer
- Node.js and npm
- MySQL 8 (only needed for the development database and migrations)

From the repository root, check the installed tools:

```powershell
php --version
composer --version
node --version
npm --version
mysql --version
```

## 2. Create or open the Laravel project

If `src/` does not exist yet, create it from the repository root:

```powershell
composer create-project laravel/laravel src
```

If `src/` already exists, open it instead:

```powershell
Set-Location .\src
```

Confirm Laravel is installed:

```powershell
php artisan --version
```

Laravel creates `src/.env` from `.env.example` during installation and generates an application key. If setting up an existing checkout where `.env` is missing, create it and generate the key:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

## 3. Configure the MySQL connection

Create the development database:

```powershell
mysql -u root -p -e "CREATE DATABASE blog_laureats CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Enter your local MySQL password when prompted. Never put a real password in this guide or commit it to Git.

Edit `src/.env` and set the development connection:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_laureats
DB_USERNAME=root
DB_PASSWORD=your_local_mysql_password
```

Keep `.env` local and untracked; never commit your database password.

Run the initial migrations against the development database:

```powershell
php artisan config:clear
php artisan migrate
```

The `/hello` page itself does not query MySQL. It can render without a database connection; the database configuration above prepares the rest of the Laravel project.

## 4. Prepare Tailwind CSS assets

From `src/`, install frontend dependencies and build the assets referenced by the Blade view:

```powershell
npm install
npm run build
```

The project's `resources/css/app.css` imports Tailwind CSS, and `vite.config.js` includes the Laravel and Tailwind Vite plugins. In development, `npm run dev` can be used instead of the production build.

## 5. Create the Hello World controller

Generate the controller with Artisan:

```powershell
php artisan make:controller HelloWorldController
```

Edit `app/Http/Controllers/HelloWorldController.php`:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HelloWorldController extends Controller
{
    public function index(): View
    {
        return view('hello', [
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
        ]);
    }
}
```

The controller passes the runtime PHP version and installed Laravel version to the Blade template. It does not use a model or database query.

## 6. Register the `/hello` route

In `routes/web.php`, import the controller and add the named GET route. Keep the existing root route:

```php
<?php

use App\Http\Controllers\HelloWorldController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');
```

Check that Laravel registered the route:

```powershell
php artisan route:list --path=hello
```

## 7. Create the Blade view

Create `resources/views/hello.blade.php`:

```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog des Lauréats — Hello World (Laravel 13)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <main class="mx-auto max-w-4xl px-4 py-12">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700">
                Session 0 • Socle Technique Validé
            </span>

            <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-4xl">
                Blog des Lauréats — Hello World
            </h1>

            <p class="mt-3 max-w-2xl text-slate-600">
                Vérification de la stack PHP {{ $phpVersion }}, Laravel 13 et Tailwind CSS.
            </p>

            <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2">
                <article class="rounded-lg border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                        Runtime PHP
                    </h2>
                    <p class="mt-2 text-xl font-bold">PHP {{ $phpVersion }}</p>
                </article>

                <article class="rounded-lg border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                        Framework
                    </h2>
                    <p class="mt-2 text-xl font-bold">Laravel {{ $laravelVersion }}</p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>
```

Blade's `{{ ... }}` syntax safely displays the version values passed by the controller. The `@vite` directive loads the compiled Tailwind stylesheet and JavaScript.

## 8. Run and verify the page

Start Laravel from `src/`:

```powershell
php artisan serve
```

Open [http://127.0.0.1:8000/hello](http://127.0.0.1:8000/hello). The page should show the current PHP and Laravel versions.

The `/hello` route can be verified without a database because it only reads runtime version information and renders a view.

## Laravel's default testing files

The Laravel installer includes `phpunit.xml` and starter files under `tests/`. They are part of the framework scaffold and are not needed to run `/hello` or connect to MySQL. This guide does not add custom tests or test-database configuration.

## File map

```text
src/
├── app/Http/Controllers/HelloWorldController.php
├── resources/
│   ├── css/app.css
│   └── views/hello.blade.php
├── routes/web.php
├── .env                 # Local MySQL configuration; do not commit
└── phpunit.xml          # Default Laravel scaffold; not needed to run /hello
```
