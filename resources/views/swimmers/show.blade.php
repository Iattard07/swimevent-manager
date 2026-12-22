@extends('layouts.main')

@section('title', 'Swimmer details')

@section('content')
    <a href="{{ route('swimmers.index') }}">&larr; All swimmers</a>
    <div class="card">
        <div class="card-header">
            <h1>{{ $swimmer->first_name }} {{ $swimmer->last_name }}</h1>
            <a href="{{ route('swimmers.edit', $swimmer->id) }}" class="btn btn-light">Edit swimmer</a>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Age</dt>
                <dd class="col-sm-9">{{ $swimmer->age }}</dd>
                <dt class="col-sm-3">Swimming level</dt>
                <dd class="col-sm-9">{{ $swimmer->level }}</dd>
                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $swimmer->email ?? 'Not provided' }}</dd>
                <dt class="col-sm-3">Phone</dt>
                <dd class="col-sm-9">{{ $swimmer->phone ?? 'Not provided' }}</dd>
            </dl>
            <h2 class="h4">Registered events</h2>
            <ul class="list-group list-group-flush">
                @forelse($swimmer->registrations as $registration)
                    <li class="list-group-item px-0">
                        <a href="{{ route('events.show', [$registration->swim_event_id, $registration->swimEvent->slug()]) }}">
                            {{ $registration->swimEvent->title }}
                        </a>
                        · {{ $registration->swimEvent->event_date->format('j M Y') }}
                        <a class="float-sm-right d-block" href="{{ route('registrations.show', $registration->id) }}">Show registration</a>
                    </li>
                @empty
                    <li class="list-group-item px-0">No registrations yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
