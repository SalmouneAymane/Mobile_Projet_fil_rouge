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
