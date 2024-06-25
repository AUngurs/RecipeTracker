@extends('layouts.layout')

@section('title', 'All Recipes')

@section('content')
    <style>
        body {
            background-color: #86d189; /* Replace with your desired background color */
        }
    </style>
    <div class="button-container">
        <div class="sorting-options">
            <div class="option">
                <label for="difficulty">Difficulty</label>
                <select name="difficulty" id="difficulty">
                    <option value="">Any</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </div>
            <div class="option">
                <label for="time">Time</label>
                <select name="time" id="time">
                    <option value="">Any</option>
                    <option value="<15">Less than 15 minutes</option>
                    <option value="15-30">15 to 30 minutes</option>
                    <option value="30-45">30 to 45 minutes</option>
                    <option value="45-60">45 to 60 minutes</option>
                    <option value=">60">More than 60 minutes</option>
                </select>
            </div>
            <div class="option">
                <label for="country">Country</label>
                <select name="country" id="country">
                    <option value="">Any</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country }}">{{ $country }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="recipes">
        @foreach ($recipes as $recipe)
            <div class="recipe">
                <img src="{{ asset('storage/' . $recipe->Picture) }}" alt="{{ $recipe->Name }}">
                <div class="recipe-card">
                    <h2><a href="{{ route('recipes.show', $recipe->id) }}">{{ $recipe->Name }}</a></h2>
                    <p><strong>Difficulty:</strong> {{ $recipe->Difficulty }}</p>
                    <p><strong>Time:</strong> {{ $recipe->Time }} minutes</p>
                    <p><strong>Country:</strong> {{ $recipe->Country }}</p>
                    <p><strong>Author:</strong> {{ $users->where('id', $recipe->UserID)->first()->name }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection