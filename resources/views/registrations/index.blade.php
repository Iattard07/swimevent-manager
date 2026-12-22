@extends('layouts.main')

@section('title', 'Registrations')

@section('content')
    <div class="card">
        <div class="card-header">
            <h1>Registrations</h1>
            <a class="btn btn-light" href="{{ route('registrations.create') }}">+ Add registration</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" aria-label="Registrations">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Swimmer</th>
                            <th>Event</th>
                            <th>Event date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $registration)
                            <tr>
                                <td>{{ $registration->id }}</td>
                                <td>{{ $registration->swimmer->first_name }} {{ $registration->swimmer->last_name }}</td>
                                <td>{{ $registration->swimEvent->title }}</td>
                                <td>{{ $registration->swimEvent->event_date->format('j M Y') }}</td>
                                <td class="actions">
                                    <a class="btn btn-sm btn-outline-info" href="{{ route('registrations.show', $registration->id) }}">Show</a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('registrations.edit', $registration->id) }}">Edit</a>
                                    @include('partials.delete', [
                                        'url' => route('registrations.destroy', $registration->id),
                                        'warning' => 'Cancel this registration? The swimmer and event will stay on file.'
                                    ])
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">No registrations found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
