<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light">
        <title>@yield('title') · RenTo</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-svh bg-[#F5F8FC] font-sans text-[#0B2341] antialiased selection:bg-[#D8E7FF]">
        <a href="#dashboard-content" class="sr-only rounded-lg bg-white px-5 py-3 focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50">Aller au contenu</a>

        <header class="border-b border-white/10 bg-[#0B2341] text-white">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-5 px-6 py-6 sm:px-10">
                <div class="flex flex-wrap items-center gap-5">
                    <x-auth.brand :inverted="true" />
                    <span class="border-l border-white/20 pl-5 text-sm text-[#C4D3E7]">@yield('space')</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="min-h-11 rounded-xl border border-white/25 px-4 py-2 text-sm font-medium transition-colors hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">Se déconnecter</button>
                </form>
            </div>
        </header>

        <main id="dashboard-content" class="mx-auto max-w-6xl px-6 py-12 sm:px-10 sm:py-16" aria-labelledby="dashboard-title">
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4 text-sm">
                <span class="inline-flex items-center gap-2 rounded-full border border-[#DCE5EF] bg-white px-3 py-1.5 text-[#64748B]">
                    <span class="size-1.5 rounded-full bg-[#2563EB]" aria-hidden="true"></span>
                    Espace temporaire
                </span>
                <a href="{{ url('/') }}" class="rounded-sm text-[#64748B] underline-offset-4 hover:text-[#0B2341] hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">Retour à l'accueil</a>
            </div>

            <section class="overflow-hidden rounded-3xl border border-[#DCE5EF] bg-white">
                <div class="grid lg:grid-cols-[1.25fr_0.75fr]">
                    <div class="flex flex-col items-start gap-6 p-7 sm:p-12">
                        <div class="flex size-14 items-center justify-center rounded-2xl bg-[#EDF4FF] text-[#2563EB]" aria-hidden="true">
                            @yield('icon')
                        </div>
                        <div class="flex flex-col gap-4">
                            <h1 id="dashboard-title" class="text-3xl leading-tight font-semibold tracking-[-0.04em] sm:text-4xl">@yield('heading')</h1>
                            <p class="max-w-lg text-base leading-7 text-[#64748B]">@yield('description')</p>
                        </div>
                        <p class="text-sm leading-6 text-[#64748B]">Les prochaines fonctionnalités prendront place dans cet espace.</p>
                    </div>

                    <aside class="border-t border-[#DCE5EF] bg-[#F8FAFD] p-7 sm:p-12 lg:border-t-0 lg:border-l" aria-label="Votre compte">
                        <h2 class="mb-7 text-sm font-semibold">Votre compte</h2>
                        <dl class="flex flex-col gap-6">
                            <div class="flex flex-col gap-1.5">
                                <dt class="text-xs text-[#64748B]">Nom</dt>
                                <dd class="break-words text-base font-medium">{{ $user->name }}</dd>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <dt class="text-xs text-[#64748B]">Adresse e-mail</dt>
                                <dd class="break-words text-sm">{{ $user->email }}</dd>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <dt class="text-xs text-[#64748B]">Type de compte</dt>
                                <dd class="text-sm font-medium">@yield('role')</dd>
                            </div>
                        </dl>
                    </aside>
                </div>
            </section>

            <footer class="mt-10 text-xs leading-6 text-[#64748B]">RenTo. La location, simplement.</footer>
        </main>
    </body>
</html>
