
@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="container">
    <h1>Welcome to the Lost & Found System</h1>

    <p>Manage lost and found items easily through our system.</p>

    <hr>

    <h2>System Modules</h2>

    <ul>
        <li><a href="{{ url('/users') }}">Manage Users</a></li>
        <li><a href="{{ url('/categories') }}">Manage Categories</a></li>
        <li><a href="{{ url('/item-reports') }}">Manage Item Reports</a></li>
        <li><a href="{{ url('/claims') }}">Manage Claims</a></li>
    </ul>
</div>

@endsection