@extends('layouts.layout')

@section('title', 'Create New Recipe')

@section('content')
    <div class="button-container">
        <a href="{{ route('user.myrecipes') }}" class="back-button">
            <img src="{{ asset('images/back-arrow.png') }}" alt="Back">
        </a>
    </div>
    <h1>{{ __('messages.create-new-recipe') }}</h1>

    <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-section">
            <div class="form-group">
                <label for="name">{{ __('messages.recipe-name') }}:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="difficulty">{{ __('messages.difficulty') }}:</label>
                <select name="difficulty" id="difficulty" required>
                    <option value="">{{ __('messages.select-difficulty') }}</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </div>
            <div class="form-group">
                <label for="time">{{ __('messages.time-minutes') }}:</label>
                <input type="number" id="time" name="time" min="1" max="300" required>
            </div>
            <div class="form-group">
                <label for="country">{{ __('messages.country') }}:</label>
                <input type="text" id="country" name="country" required>
            </div>
            <div class="form-group">
                <label for="ingredients">{{ __('messages.ingredients') }}:</label>
                <div class="ingredients-grid">
                    @foreach ($ingredients as $ingredient)
                        <div class="ingredient-item">
                            <input type="checkbox" id="ingredient-{{ $ingredient->id }}" name="ingredients[]" value="{{ $ingredient->id }}">
                            <label for="ingredient-{{ $ingredient->id }}">{{ __('ingredients.' . $ingredient->Name) }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="form-group">
                <label for="instructions">{{ __('messages.instructions') }}:</label>
                <input type="text" id="instructions" name="instructions" required>
            </div>
            <div class="form-group" id="preview-image" style="display: none">
                <label>{{ __('messages.current-picture') }}:</label>
                <img src="#" alt="Preview Image">
            </div>
            <div class="form-group">
                <label for="picture">{{ __('messages.picture') }}:</label>
                <input type="file" id="picture" name="picture" onchange="previewImage(event)" required>
            </div>
        </div>
        <button type="submit" class="submit-button">{{ __('messages.create-recipe') }}</button>
    </form>
@endsection

@section('scripts')
    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var preview = document.getElementById('preview-image');
                var image = document.querySelector('#preview-image img');
                image.src = reader.result;
                preview.style.display = 'flex';
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection
