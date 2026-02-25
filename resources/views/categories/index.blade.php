@extends('layouts.app')

@section('title', 'Liste des catégories')

@section('content')

    <h1>Liste des catégories</h1>

    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">
        Ajouter une catégorie
    </a>

    <!-- Tableau ici -->

@endsection