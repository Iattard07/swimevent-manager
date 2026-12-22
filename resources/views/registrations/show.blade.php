@extends('layouts.main')

@section('title', 'Registration details')

@section('content')
    <a href="{{ route('registrations.index') }}">&larr; All registrations</a>
    <div class="card">
        <div class="card-header">
            <h1>Registration #{{ $registration->id }}</h1>
            <a href="{{ route('registrations.edit', $registration->id) }}" class="btn btn-light">Edit registration</a>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Swimmer</dt>
                <dd class="col-sm-9">
                    <a href="{{ route('swimmers.show', $registration->swimmer_id) }}">
                        {{ $registration->swimmer->first_name }} {{ $registration->swimmer->last_name }}
                    </a>
                </dd>
                <dt class="col-sm-3">Event</dt>
                <dd class="col-sm-9">
                    <a href="{{ route('events.show', [$registration->swim_event_id, $registration->swimEvent->slug()]) }}">
                        {{ $registration->swimEvent->title }}
                    </a>
                </dd>
                <dt class="col-sm-3">Date and time</dt>
                <dd class="col-sm-9">
                    {{ $registration->swimEvent->event_date->format('j F Y') }} at {{ substr($registration->swimEvent->start_time, 0, 5) }}
                </dd>
                <dt class="col-sm-3">Venue</dt>
                <dd class="col-sm-9">{{ $registration->swimEvent->location }}</dd>
                <dt class="col-sm-3">Notes</dt>
                <dd class="col-sm-9">{{ $registration->notes ?? 'No notes' }}</dd>
            </dl>
        </div>
    </div>
@endsection
