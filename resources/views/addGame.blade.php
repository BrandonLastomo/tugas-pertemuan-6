@extends('app')

@section('content')
<div class="content">
    <h1 class="pageWelcome">Add Game Page</h1>
    <form action="{{ route('game.add-game-submit') }}" method="POST">
        @csrf
        <div>
            <label for="title">Title</label>
            <br>
            <input type="text" id="title" name="title" required autofocus>
        </div>
        <div>
            <label for="description">Description</label>
            <br>
            <input type="text" id="description" name="description">
        </div>
        <div>
            <label for="price">Price</label>
            <br>
            <input type="number" id="price" name="price" required>
        </div>
        <div>
            <label for="categories">Categories</label>
            <br>
            <select name="categories[]" id="categories" multiple required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit">Add</button>
</div>
@endsection