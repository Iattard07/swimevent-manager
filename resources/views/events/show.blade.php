@extends('layouts.main')

@section('title', $event->title)

@section('content')
    <a href="{{ route('events.index') }}">&larr; All events</a>
    <div class="card">
        <div class="card-header">
            <h1>{{ $event->title }}</h1>
            <a class="btn btn-light" href="{{ route('events.edit', $event->id) }}">Edit event</a>
        </div>
        <div class="card-body">
            <p>
                {{ $event->event_date->format('l, j F Y') }} at {{ substr($event->start_time, 0, 5) }}
                · {{ $event->location }} · Capacity {{ $event->capacity }}
            </p>
            <p>@include('events._spaces')</p>
            @if($event->description)
                <p class="text-break">{{ $event->description }}</p>
            @endif
            @if($event->registrations_count < $event->capacity)
                <a class="btn btn-primary mb-4" href="{{ route('registrations.create', ['event' => $event->id]) }}">Register swimmer</a>
            @endif
            <h2 class="h4">Registered swimmers</h2>
            <ul class="list-group list-group-flush">
                @forelse($event->registrations as $registration)
                    <li class="list-group-item px-0 text-break">
                        <a href="{{ route('swimmers.show', $registration->swimmer_id) }}">
                            {{ $registration->swimmer->first_name }} {{ $registration->swimmer->last_name }}
                        </a>
                        {{ $registration->notes }}
                        <a class="float-sm-right d-block" href="{{ route('registrations.show', $registration->id) }}">Show registration</a>
                    </li>
                @empty
                    <li class="list-group-item px-0">No registrations yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
