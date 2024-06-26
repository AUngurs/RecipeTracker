@extends('layouts.layout')

@section('title', 'My Recipes')

@section('content')
    <div class="button-container">
        <a href="{{ route('recipes.index') }}" class="back-button">
            <img src="{{ asset('images/back-arrow.png') }}" alt="Back">
        </a>
    </div>
    <h1>{{ __('messages.my-favourites') }}</h1>
    <div class="recipes">
        @foreach ($recipes as $recipe)
            <div class="recipe">
                <img src="{{ asset('storage/' . $recipe->Picture) }}" alt="{{ $recipe->Name }}" class="recipe-image">
                <div class="recipe-card">
                    <div class="recipe-header">
                        <h2><a href="{{ route('recipes.show', $recipe->id) }}">{{ $recipe->Name }}</a></h2>
                    </div>
                    <p><strong>{{ __('messages.difficulty') }}:</strong> {{ $recipe->Difficulty }}</p>
                    <p><strong>{{ __('messages.time') }}:</strong> {{ $recipe->Time }} {{ __('messages.minutes') }}</p>
                    <p><strong>{{ __('messages.country') }}:</strong> {{ $recipe->Country }}</p>
                    <p><strong>{{ __('messages.author') }}:</strong> {{ $users->where('id', $recipe->UserID)->first()->name }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.toggle-favourite').click(function() {
                var recipeId = $(this).data('recipe-id');

                $.ajax({
                    url: '/recipes/' + recipeId + '/favourite',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if(response.isFavourite){
                            $('.toggle-favourite[data-recipe-id="' + recipeId + '"] .star-icon').attr('src', '{{ asset("images/filled-star.png") }}');
                        }else{
                            $('.toggle-favourite[data-recipe-id="' + recipeId + '"] .star-icon').attr('src', '{{ asset("images/empty-star.png") }}');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX request failed. Status:', status, 'Error:', error);
                    }
                });
            });
        });
    </script>
@endsection