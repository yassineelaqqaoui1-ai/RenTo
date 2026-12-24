@extends('layouts.auth')

@section('title', 'Connexion confirmée')

@section('navigation')
    <span>Votre compte RenTo</span>
@endsection

@section('content')
    <div class="mb-8 flex size-14 items-center justify-center rounded-2xl bg-[#EDF4FF] text-[#2563EB]">
        <svg class="size-7" viewBox="0 0 28 28" fill="none" aria-hidden="true">
            <path d="m7 14 4.5 4.5L21 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="14" cy="14" r="11" stroke="currentColor" stroke-width="1.5" />
        </svg>
    </div>

    <div class="mb-8 flex flex-col gap-3">
        <h1 id="auth-title" class="text-[2.25rem] leading-[1.12] font-semibold tracking-[-0.05em] sm:text-[2.75rem]">Vous êtes<br>bien connecté.</h1>
        <p class="text-base leading-7 text-[#64748B]">Votre connexion à RenTo est active.</p>
    </div>

    <dl class="flex flex-col gap-5 rounded-2xl border border-[#DCE5EF] bg-[#F8FAFD] p-6">
        <div class="flex flex-col gap-1">
            <dt class="text-xs text-[#64748B]">Nom</dt>
            <dd class="break-words text-base font-medium">{{ auth()->user()?->name }}</dd>
        </div>
        <div class="flex flex-col gap-1">
            <dt class="text-xs text-[#64748B]">Adresse e-mail</dt>
            <dd class="break-words text-sm">{{ auth()->user()?->email }}</dd>
        </div>
    </dl>

    <div class="mt-8 flex flex-col gap-3">
        <a href="{{ url('/') }}" class="flex min-h-12 items-center justify-center rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">Retour à l'accueil</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex min-h-12 w-full items-center justify-center rounded-xl border border-[#DCE5EF] bg-white px-5 py-3 text-sm font-medium text-[#0B2341] transition-colors hover:bg-[#EDF4FF] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">Se déconnecter</button>
        </form>
    </div>
@endsection
