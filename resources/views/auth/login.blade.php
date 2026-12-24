@extends('layouts.auth')

@section('title', 'Connexion')

@section('navigation')
    <span>Première visite ?</span>
    <a href="{{ route('register') }}" class="ml-1 rounded-sm font-semibold text-[#2563EB] underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">Créer un compte</a>
@endsection

@section('content')
    <div class="mb-9 flex flex-col gap-3">
        <h1 id="auth-title" class="text-[2.25rem] leading-[1.12] font-semibold tracking-[-0.05em] sm:text-[2.75rem]">Heureux de vous<br class="hidden sm:block"> retrouver.</h1>
        <p class="text-base leading-7 text-[#64748B]">Connectez-vous à votre compte RenTo.</p>
    </div>

    <form action="{{ route('login.store') }}" method="POST" class="flex flex-col gap-6">
        @csrf

        <x-auth.field
            name="email"
            label="Adresse e-mail"
            type="email"
            autocomplete="email"
            inputmode="email"
            autocapitalize="none"
            spellcheck="false"
            maxlength="255"
            placeholder="vous@exemple.fr"
        />

        <x-auth.field name="password" label="Mot de passe" type="password" autocomplete="current-password" maxlength="72" />

        <button type="submit" class="mt-2 flex min-h-12 w-full items-center justify-center gap-3 rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] active:bg-[#1E40AF]">
            Se connecter
            <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </form>

    <p class="mt-7 text-center text-xs leading-6 text-[#64748B]">Vos envies changent. Votre compte vous suit.</p>
@endsection
