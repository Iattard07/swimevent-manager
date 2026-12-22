@extends('layouts.main')

@section('title', 'Edit event')

@section('content')
    <div class="card form-card">
        <div class="card-header">
            <h1>Edit event</h1>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('events.update', $event->id) }}">
                @csrf
                @method('PUT')
                @include('events._form')
            </form>
        </div>
    </div>
@endsection
