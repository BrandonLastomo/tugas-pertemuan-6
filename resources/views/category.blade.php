@extends('app')

@section('content')
<div class="content">
    <h1 class="pageWelcome">Welcome to Categories Page!</h1>
    <table>
        <tr>
            <th>Name</th>
        </tr>
        @foreach ($categories as $category)
        <tr>
            <td>{{ $category->name }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endsection