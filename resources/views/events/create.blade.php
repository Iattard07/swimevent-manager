@extends('layouts.main')

@section('title', 'Add event')

@section('content')
    <div class="card form-card">
        <div class="card-header">
            <h1>Add event</h1>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('events.store') }}">
                @csrf
                @include('events._form')
            </form>
        </div>
    </div>
@endsection
