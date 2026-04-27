@extends('layouts.app')

@section('main')
    @auth
        <x-logout-form />
    @endauth
    
    @guest
        <x-login-form />
    @endguest

    <x-order-form />
@endsection
