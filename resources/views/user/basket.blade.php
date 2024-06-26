@extends('layouts.layout')

@section('title', 'My Ingredient Basket')

@section('content')
    <div class="button-container">
        <a href="{{ route('recipes.index') }}" class="back-button">
            <img src="{{ asset('images/back-arrow.png') }}" alt="Back">
        </a>
        <a id="edit-button" class="secondary-button">
            {{ __('messages.edit') }}
        </a>
    </div>
    <h1>{{ __('messages.my-ingredient-basket') }}</h1>
    <div class="ingredient-list">
        <form action="{{ route('user.updateIngredients') }}" method="POST">
            @csrf
            @method('POST')
            <div class="form-section">
                <div class="ingredients-grid">
                    @foreach ($all_ingredients as $ingredient)
                        <div class="ingredient-item">
                            <input type="checkbox" id="ingredient-{{ $ingredient->id }}" name="ingredients[]" value="{{ $ingredient->id }}" disabled {{ in_array($ingredient->id, $user_ingredients) ? 'checked' : '' }}>
                            <label for="ingredient-{{ $ingredient->id }}">{{ __('ingredients.' . $ingredient->Name) }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <button type="submit" class="submit-button" id="save-button" style="display: none">{{ __('messages.save') }}</button>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            editButton = document.getElementById('edit-button');
            saveButton = document.getElementById('save-button');
            checkboxes = document.querySelectorAll('input[type="checkbox"]');

            editButton.addEventListener('click', function() {
                checkboxes.forEach(checkbox => {
                    checkbox.disabled = !checkbox.disabled;
                });
                saveButton.style.display = 'inline-block';
                editButton.style.display = 'none';
            });
        });
    </script>
@endsection