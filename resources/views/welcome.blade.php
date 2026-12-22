@extends('layouts.main')

@section('title', 'Home')

@section('content')
    <section class="intro">
        <div class="intro-text">
            <h1>SwimEvent Manager</h1>
            <p>Plan swimming events, register swimmers and check how many places are left.</p>
            <a class="btn btn-light mr-2" href="{{ route('registrations.create') }}">Register swimmer</a>
            <a class="btn btn-outline-light" href="{{ route('events.create') }}">+ Add event</a>
        </div>
        <img src="{{ asset('images/pool.svg') }}" alt="">
    </section>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0 font-weight-bold">Upcoming events</h2>
        <a href="{{ route('events.index') }}">All events &rarr;</a>
    </div>
    <div class="card">
        @forelse($events as $event)
            <div class="event-row">
                <time datetime="{{ $event->event_date->format('Y-m-d') }}">
                    <strong>{{ $event->event_date->format('d') }}</strong>
                    {{ $event->event_date->format('M') }}
                </time>
                <div class="event-name">
                    <h3 class="h5 mb-1 font-weight-bold">
                        <a href="{{ route('events.show', [$event->id, $event->slug()]) }}">{{ $event->title }}</a>
                    </h3>
                    {{ $event->location }} · {{ substr($event->start_time, 0, 5) }}
                </div>
                @include('events._spaces')
            </div>
        @empty
            <div class="card-body">
                No upcoming events. <a href="{{ route('events.create') }}">Add your first event</a>.
            </div>
        @endforelse
    </div>
@endsection
