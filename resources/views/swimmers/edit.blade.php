@extends('layouts.main')

@section('title', 'Edit swimmer')

@section('content')
    <div class="card form-card">
        <div class="card-header">
            <h1>Edit swimmer</h1>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('swimmers.update', $swimmer->id) }}">
                @csrf
                @method('PUT')
                @include('swimmers._form')
            </form>
        </div>
    </div>
@endsection
