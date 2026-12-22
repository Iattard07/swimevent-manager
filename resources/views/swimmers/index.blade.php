@extends('layouts.main')

@section('title', 'Swimmers')

@section('content')
    <div class="card">
        <div class="card-header">
            <h1>Swimmers</h1>
            <a class="btn btn-light" href="{{ route('swimmers.create') }}">+ Add swimmer</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" aria-label="Swimmers">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>First name</th>
                            <th>Last name</th>
                            <th>Age</th>
                            <th>Swimming level</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($swimmers as $swimmer)
                            <tr>
                                <td>{{ $swimmer->id }}</td>
                                <td>{{ $swimmer->first_name }}</td>
                                <td>{{ $swimmer->last_name }}</td>
                                <td>{{ $swimmer->age }}</td>
                                <td>{{ $swimmer->level }}</td>
                                <td>{{ $swimmer->email ?? '—' }}</td>
                                <td class="actions">
                                    <a class="btn btn-sm btn-outline-info" href="{{ route('swimmers.show', $swimmer->id) }}">Show</a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('swimmers.edit', $swimmer->id) }}">Edit</a>
                                    @include('partials.delete', [
                                        'url' => route('swimmers.destroy', $swimmer->id),
                                        'warning' => 'Delete this swimmer and all their registrations?'
                                    ])
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7">No swimmers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
