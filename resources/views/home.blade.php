@extends('app')

@section('title')
    Home Page
@endsection

@section('content')
<div class="content">
    @if (session('success'))
        <div id="successMsg">
            <strong>{{ session('success') }}</strong>
        </div>
    @endif
    <h1 class="homeWelcome">Weldome to Our Game Shop!</h1>
    <h1 class="homeWelcome2">Weldome to Our Game Shop!</h1>
</div>
@endsection