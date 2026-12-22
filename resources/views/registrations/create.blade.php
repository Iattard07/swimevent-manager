@extends('layouts.main')

@section('title', 'Add registration')

@section('content')
    <div class="card form-card">
        <div class="card-header">
            <h1>Add registration</h1>
        </div>
        <div class="card-body">
            @if($swimmers->isEmpty() || $events->isEmpty())
                <p>A registration needs a swimmer and an event.</p>
                @if($swimmers->isEmpty())
                    <a class="btn btn-primary" href="{{ route('swimmers.create') }}">Add swimmer</a>
                @endif
                @if($events->isEmpty())
                    <a class="btn btn-primary" href="{{ route('events.create') }}">Add event</a>
                @endif
            @else
                <form method="POST" action="{{ route('registrations.store') }}">
                    @csrf
                    @include('registrations._form')
                </form>
            @endif
        </div>
    </div>
@endsection
