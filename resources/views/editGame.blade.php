@extends('app')

@section('title')
    Edit Game Page
@endsection

@section('content')
<div class="content">
    <h1 class="pageWelcome">Edit Game Page</h1>
    <form action="{{ route('game.edit-game-submit', ['id' => $game->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="title">Title</label>
            <br>
            <input type="text" id="title" name="title" value="{{ $game->title }}" autofocus>
        </div>
        <div>
            <label for="description">Description</label>
            <br>
            <input type="text" id="description" name="description" value="{{ $game->description }}">
        </div>
        <div>
            <label for="price">Price</label>
            <br>
            <input type="number" id="price" name="price" value="{{ $game->price }}">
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
        <button type="submit">Edit</button>
</div>
@endsection