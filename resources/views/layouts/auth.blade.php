<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light">
        <meta name="description" content="Votre compte RenTo, pour profiter de la location en toute simplicité.">
        <title>@yield('title') · RenTo</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-[#0B2341] antialiased selection:bg-[#D8E7FF] selection:text-[#0B2341]">
        <a href="#auth-content" class="sr-only z-50 rounded-lg bg-white px-5 py-3 text-[#0B2341] focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:outline-2 focus:outline-offset-4 focus:outline-[#2563EB]">
            Aller au contenu
        </a>

        <div class="min-h-svh lg:grid lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.25fr)]">
            <aside class="relative hidden overflow-hidden bg-[#0B2341] text-white lg:sticky lg:top-0 lg:flex lg:h-svh lg:min-h-[43rem] lg:flex-col lg:justify-between lg:px-10 lg:py-10 xl:px-14 xl:py-12" aria-label="L'esprit RenTo">
                <x-auth.brand :inverted="true" class="relative z-10 w-fit" />

                <div class="relative z-10 flex flex-col gap-6 py-10">
                    <h2 class="max-w-[24rem] text-[clamp(2.8rem,4.2vw,4.5rem)] leading-[1.04] font-semibold tracking-[-0.06em]">
                        Le bon objet.<br>Le bon moment.
                    </h2>
                    <p class="max-w-[21rem] text-base leading-7 text-[#C4D3E7]">
                        Une escapade, un projet, une occasion.<br>
                        La location laisse de la place à vos envies.
                    </p>
                    <x-auth.illustration class="-ml-4 w-[calc(100%+2rem)] max-w-[31rem]" />
                </div>

                <div class="relative z-10 flex items-end justify-between gap-6 border-t border-white/15 pt-6">
                    <p class="text-sm leading-6 text-[#C4D3E7]">Moins d'objets à garder.<br>Plus de choses à vivre.</p>
                    <svg class="mb-1 size-7 text-[#8FB7FF]" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M5 16h22M18 7l9 9-9 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </aside>

            <main class="flex min-h-svh min-w-0 flex-col px-6 py-6 sm:px-10 sm:py-8 lg:px-12 lg:py-10 xl:px-20 xl:py-12">
                <header class="flex min-h-10 flex-wrap items-center justify-between gap-x-5 gap-y-4">
                    <x-auth.brand class="lg:hidden" />
                    <div class="ml-auto text-sm leading-6 text-[#64748B]">
                        @yield('navigation')
                    </div>
                </header>

                <section id="auth-content" class="mx-auto flex w-full max-w-[27.5rem] flex-1 flex-col justify-center py-12 sm:py-14 lg:py-12" aria-labelledby="auth-title">
                    @if (session('status'))
                        <div class="mb-7 rounded-xl border border-[#CCDEFA] bg-[#EDF4FF] px-4 py-3 text-sm leading-6 text-[#0B2341]" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-7 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-6 text-red-800" role="alert">
                            Vérifiez les informations saisies. Les champs à corriger sont indiqués ci-dessous.
                        </div>
                    @endif

                    @yield('content')
                </section>

                <footer class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 border-t border-[#E7EDF4] pt-5 text-xs leading-5 text-[#64748B]">
                    <span>RenTo. La location, simplement.</span>
                    <a href="{{ url('/') }}" class="rounded-sm transition-colors hover:text-[#0B2341] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">Retour à l'accueil</a>
                </footer>
            </main>
        </div>

        @stack('scripts')
    </body>
</html>
