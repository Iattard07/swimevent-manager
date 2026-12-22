@extends('layouts.main')

@section('title', 'Edit registration')

@section('content')
    <div class="card form-card">
        <div class="card-header">
            <h1>Edit registration</h1>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('registrations.update', $registration->id) }}">
                @csrf
                @method('PUT')
                @include('registrations._form')
            </form>
        </div>
    </div>
@endsection
