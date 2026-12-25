@extends('layouts.dashboard')

@section('title', 'Espace administrateur')
@section('space', 'Administration')
@section('heading', 'Bienvenue dans votre espace administrateur.')
@section('description', 'Votre connexion est active. Cet espace est réservé aux administrateurs de RenTo.')
@section('role', 'Administrateur')

@section('icon')
    <svg class="size-7" viewBox="0 0 28 28" fill="none">
        <path d="m14 3 9 4v7c0 5-5.5 8.8-9 11-3.5-2.2-9-6-9-11V7l9-4Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
        <path d="m10 14 3 3 5-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
@endsection
