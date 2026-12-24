@extends('layouts.auth')

@section('title', 'Créer un compte')

@section('navigation')
    <span>Déjà un compte ?</span>
    <a href="{{ route('login') }}" class="ml-1 rounded-sm font-semibold text-[#2563EB] underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">Se connecter</a>
@endsection

@section('content')
    <div class="mb-8 flex flex-col gap-3">
        <h1 id="auth-title" class="text-[2.25rem] leading-[1.12] font-semibold tracking-[-0.05em] sm:text-[2.75rem]">Faites place<br>à vos projets.</h1>
        <p class="text-base leading-7 text-[#64748B]">Créez votre compte RenTo.</p>
    </div>

    <form action="{{ route('register.store') }}" method="POST" class="flex flex-col gap-5">
        @csrf

        <x-auth.field name="name" label="Nom complet" autocomplete="name" maxlength="255" placeholder="Votre prénom et votre nom" />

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

        <x-auth.field name="telephone" label="Téléphone" type="tel" autocomplete="tel" inputmode="tel" maxlength="20" :required="false" />

        <x-auth.field
            name="password"
            label="Mot de passe"
            type="password"
            autocomplete="new-password"
            minlength="12"
            maxlength="72"
            hint="De 12 à 72 caractères, avec au moins une lettre et un chiffre."
        />

        <x-auth.field name="password_confirmation" label="Confirmer le mot de passe" type="password" autocomplete="new-password" minlength="12" maxlength="72" />

        <button type="submit" class="mt-2 flex min-h-12 w-full items-center justify-center gap-3 rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] active:bg-[#1E40AF]">
            Créer mon compte
            <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </form>
@endsection
