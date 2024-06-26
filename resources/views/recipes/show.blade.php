@extends('layouts.layout')

@section('title', $recipe->Name)

@section('content')
    <a href="{{ route('recipes.index') }}" class="back-button">
        <img src="{{ asset('images/back-arrow.png') }}" alt="Back">
    </a>
    <div class="recipe-details">
        <h2>{{ $recipe->Name }}</h2>
        <img src="{{ asset('storage/' . $recipe->Picture) }}" alt="{{ $recipe->Name }}">
        <p><span class="label">{{ __('messages.author') }}:</span> {{ $users->where('id', $recipe->UserID)->first()->name }}</p>
        <p><span class="label">{{ __('messages.country') }}:</span> {{ $recipe->Country }}</p>
        <p><span class="label">{{ __('messages.time') }}:</span> {{ $recipe->Time }} {{ __('messages.minutes') }}</p>
        <p><span class="label">{{ __('messages.difficulty') }}:</span> {{ $recipe->Difficulty }}/5</p>
        <p><span class="label">{{ __('messages.ingredients') }}:</span>
            @if ($ingredients->isEmpty())
                {{ __('messages.none') }}
            @else
                <ul>
                    @foreach ($ingredients as $ingredient)
                        <li>{{ __('ingredients.' . $ingredient->Name) }}</li>
                    @endforeach
                </ul>
            @endif
        </p>
        <p><span class="label">{{ __('messages.instructions') }}:</span> {{ $recipe->Instructions }}</p>
    </div>
    @can('update-recipe', $recipe)
    <form action="{{ route('recipes.edit', $recipe->id) }}" method="GET">
        @csrf
        @method('GET')
        <button type="submit" class="edit-recipe">{{ __('messages.edit-recipe') }}</button>
    </form>
    <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="delete-recipe">{{ __('messages.delete-recipe') }}</button>
    </form>
    @endcan
@endsection