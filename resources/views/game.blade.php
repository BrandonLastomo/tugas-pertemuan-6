@extends('app')

@section('title')
    Games Page
@endsection

@section('content')
    <div class="content">
        @if (session('success'))
            <div id="successMsg">
                <strong>{{ session('success') }}</strong>
            </div>
        @endif
        <h1 class="pageWelcome">Welcome to Games Page!</h1>
        <a href="{{ route('game.add') }}">
            <button>Add Game</button>
        </a>
        <table>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Categories</th>
                <th>Actions</th>
            </tr>
            @foreach ($games as $game)
            <tr>
                <td>{{ $game->title }}</td>
                <td>{{ $game->description }}</td>
                <td>{{ $game->price }}</td>
                <td>
                    @foreach ($game->categories as $category)
                        {{ $category->name }} @if (!$loop->last), @endif
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('game.edit', ['id' => $game->id]) }}">
                        <button>Edit</button>
                    </a>
                    <form action="{{ route('game.delete', ['id' => $game->id]) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this game?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
@endsection