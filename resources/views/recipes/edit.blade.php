@extends('layouts.layout')

@section('title', 'Edit Recipe')

@section('content')
    <div class="button-container">
        <a href="{{ route('recipes.show', $recipe->id) }}" class="back-button">
            <img src="{{ asset('images/back-arrow.png') }}" alt="Back">
        </a>
    </div>
    <h1>Edit Recipe</h1>

    <form action="{{ route('recipes.update', $recipe->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-section">
            <div class="form-group">
                <label for="name">Recipe Name:</label>
                <input type="text" id="name" name="name" required value="{{ $recipe->Name }}">
            </div>
            <div class="form-group">
                <label for="difficulty">Difficulty:</label>
                <select name="difficulty" id="difficulty" required>
                    <option value="">Select Difficulty</option>
                    <option value="1" {{ $recipe->Difficulty == 1 ? 'selected' : '' }}>1</option>
                    <option value="2" {{ $recipe->Difficulty == 2 ? 'selected' : '' }}>2</option>
                    <option value="3" {{ $recipe->Difficulty == 3 ? 'selected' : '' }}>3</option>
                    <option value="4" {{ $recipe->Difficulty == 4 ? 'selected' : '' }}>4</option>
                    <option value="5" {{ $recipe->Difficulty == 5 ? 'selected' : '' }}>5</option>
                </select>
            </div>
            <div class="form-group">
                <label for="time">Time (in minutes):</label>
                <input type="number" id="time" name="time" min="1" max="300" value="{{ $recipe->Time }}" required>
            </div>
            <div class="form-group">
                <label for="country">Country:</label>
                <input type="text" id="country" name="country" value="{{ $recipe->Country }}" required>
            </div>
            <div class="form-group">
                <label for="ingredients">Ingredients:</label>
                <div class="ingredients-grid">
                    @foreach ($all_ingredients as $ingredient)
                        <div class="ingredient-item">
                            <input type="checkbox" id="ingredient-{{ $ingredient->id }}" name="ingredients[]" value="{{ $ingredient->id }}" {{ in_array($ingredient->id, $ingredients ) ? 'checked' : '' }}>
                            <label for="ingredient-{{ $ingredient->id }}">{{ $ingredient->Name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="form-group">
                <label for="instructions">Instructions:</label>
                <input type="text" id="instructions" name="instructions" value="{{ $recipe->Instructions }}" required>
            </div>
            <div class="form-group" id="preview-image">
                <label>Current picture:</label>
                <img src="{{ asset('storage/' . $recipe->Picture) }}" alt="Current Picture">
            </div>
            <div class="form-group">
                <label for="picture">Picture:</label>
                <input type="file" id="picture" name="picture" onchange="previewImage(event)">
            </div>
        </div>
        <button type="submit" class="submit-button">Edit Recipe</button>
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
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection