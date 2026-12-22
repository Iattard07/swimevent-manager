@extends('layouts.main')

@section('title', 'Home')

@section('content')
    <section class="intro">
        <div class="intro-text">
            <h1>SwimEvent Manager</h1>
            <p>Plan swimming events, register swimmers and check how many places are left.</p>
        </div>
        <img src="{{ asset('images/pool.svg') }}" alt="">
    </section>
@endsection
