@extends('layouts.layout')

@section('title', 'My Recipes')

@section('content')
    <div class="button-container">
        <a href="{{ route('recipes.index') }}" class="back-button">
            <img src="{{ asset('images/back-arrow.png') }}" alt="Back">
        </a>
        <a href="{{ route('recipes.create') }}" class="secondary-button">
            Create New Recipe
        </a>
    </div>
    <h1>My Recipes</h1>
    <div class="recipes">
        @foreach ($recipes as $recipe)
            <div class="recipe">
                <img src="{{ asset('storage/' . $recipe->Picture) }}" alt="{{ $recipe->Name }}">
                <div class="recipe-card">
                    <h2><a href="{{ route('recipes.show', $recipe->id) }}">{{ $recipe->Name }}</a></h2>
                    <p><strong>Difficulty:</strong> {{ $recipe->Difficulty }}</p>
                    <p><strong>Time:</strong> {{ $recipe->Time }} minutes</p>
                    <p><strong>Country:</strong> {{ $recipe->Country }}</p>
                    <p><strong>Author:</strong> {{ $user->name }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection