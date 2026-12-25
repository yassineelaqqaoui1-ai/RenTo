@extends('layouts.dashboard')

@section('title', 'Espace client')
@section('space', 'Mon espace')
@section('heading', 'Bienvenue dans votre espace client.')
@section('description', 'Votre connexion est active. Vous êtes au bon endroit pour retrouver bientôt vos projets de location.')
@section('role', 'Client')

@section('icon')
    <svg class="size-7" viewBox="0 0 28 28" fill="none">
        <circle cx="14" cy="9" r="4" stroke="currentColor" stroke-width="1.6" />
        <path d="M6 24v-3a8 8 0 0 1 16 0v3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
    </svg>
@endsection
