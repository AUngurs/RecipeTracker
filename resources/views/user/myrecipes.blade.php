@extends('layouts.layout')

@section('title', 'My Recipes')

@section('content')
    <div class="button-container">
        <a href="{{ route('recipes.index') }}" class="back-button">
            <img src="{{ asset('images/back-arrow.png') }}" alt="Back">
        </a>
        <a href="{{ route('recipes.create') }}" class="create-recipe">
            Create New Recipe
        </a>
    </div>
    <h1>My Recipes</h1>
    <div class="recipes">
        @foreach ($recipes as $recipe)
            <div class="recipe">
                <h2><a href="{{ route('recipes.show', $recipe->id) }}">{{ $recipe->Name }}</a></h2>
                <p>A recipe by {{ $user->name }}</p>
            </div>
        @endforeach
    </div>
@endsection