@extends('layouts.customer')

@section('title', 'Dashboard')

@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Welcome, {{ Auth::user()->name }}!</h4>
            <p class="mb-0">This is your customer dashboard.</p>
        </div>
    </div>
@endsection