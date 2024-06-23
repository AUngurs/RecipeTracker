@extends('layouts.layout')

@section('title', 'My Ingredient Basket')

@section('content')
    <a href="{{ route('recipes.index') }}" class="back-button">
        <img src="{{ asset('images/back-arrow.png') }}" alt="Back">
    </a>
    <h1>My Ingredient Basket</h1>
    <div class="ingredient-list">
        @if ($ingredients->isEmpty())
            <p>You don't have any ingredients in your basket yet.</p>
        @else
            <ul>
                @foreach ($ingredients as $ingredient)
                    <li>{{ $ingredient->Name }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection