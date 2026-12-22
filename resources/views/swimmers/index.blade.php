@extends('layouts.main')

@section('title', 'Swimmers')

@section('content')
    <div class="card">
        <div class="card-header">
            <h1>Swimmers</h1>
            <a class="btn btn-light" href="{{ route('swimmers.create') }}">+ Add swimmer</a>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('swimmers.index') }}" class="form-row align-items-end mb-3">
                <div class="col-md mb-2">
                    <label for="search">Swimmer name</label>
                    <input class="form-control" type="search" name="search" id="search" maxlength="121" value="{{ request('search') }}" placeholder="First or last name">
                </div>
                <div class="col-md-3 mb-2">
                    <label for="level">Swimming level</label>
                    <select class="form-control" name="level" id="level">
                        <option value="">All levels</option>
                        @foreach($levels as $level)
                            <option value="{{ $level }}" @selected(request('level') == $level)>{{ $level }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label for="sort">Sort by</label>
                    <select class="form-control" name="sort" id="sort">
                        <option value="asc" @selected(request('sort') == 'asc')>Surname A to Z</option>
                        <option value="desc" @selected(request('sort') == 'desc')>Surname Z to A</option>
                    </select>
                </div>
                @include('partials.filter-buttons', ['reset' => route('swimmers.index')])
            </form>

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
