@extends('layouts.layout')

@section('title', $recipe->Name)

@section('content')
    <a href="{{ url()->previous() }}" class="back-button">
        <img src="{{ asset('images/back-arrow.png') }}" alt="Back">
    </a>
    <div class="recipe-details">
        <h2>{{ $recipe->Name }}</h2>
        <img src="{{ asset('storage/' . $recipe->Picture) }}" alt="{{ $recipe->Name }}">
        <p><span class="label">Author:</span> {{ $users->where('id', $recipe->UserID)->first()->name }}</p>
        <p><span class="label">Country:</span> {{ $recipe->Country }}</p>
        <p><span class="label">Time:</span> {{ $recipe->Time }} minutes</p>
        <p><span class="label">Difficulty:</span> {{ $recipe->Difficulty }}/5</p>
        <p><span class="label">Ingredients:</span>
            @foreach ($ingredients as $ingredient)
                <li>{{ $ingredient->Name }}</li>
            @endforeach
        </p>
        <p><span class="label">Instructions:</span> {{ $recipe->Instructions }}</p>
    </div>
    @can('update-recipe', $recipe)
    <form action="{{ route('recipes.destroy', ['id' => $recipe->id]) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="delete-recipe">Delete Recipe</button>
    </form>
    @endcan
@endsection