@extends('layouts.main')

@section('title', 'Swimming events')

@section('content')
    <div class="card">
        <div class="card-header">
            <h1>Swimming events</h1>
            <a class="btn btn-light" href="{{ route('events.create') }}">+ Add event</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" aria-label="Swimming events">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date and time</th>
                            <th>Venue</th>
                            <th>Capacity</th>
                            <th>Spaces</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                            <tr>
                                <td>{{ $event->title }}</td>
                                <td>{{ $event->event_date->format('j M Y') }} · {{ substr($event->start_time, 0, 5) }}</td>
                                <td>{{ $event->location }}</td>
                                <td>{{ $event->capacity }}</td>
                                <td>@include('events._spaces')</td>
                                <td class="actions">
                                    <a class="btn btn-sm btn-outline-info" href="{{ route('events.show', [$event->id, $event->slug()]) }}">Show</a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('events.edit', $event->id) }}">Edit</a>
                                    @include('partials.delete', [
                                        'url' => route('events.destroy', $event->id),
                                        'warning' => 'Delete this event and all its registrations?'
                                    ])
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6">No events found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
