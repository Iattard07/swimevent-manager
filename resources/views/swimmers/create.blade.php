@extends('layouts.main')

@section('title', 'Add swimmer')

@section('content')
    <div class="card form-card">
        <div class="card-header">
            <h1>Add swimmer</h1>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('swimmers.store') }}">
                @csrf
                @include('swimmers._form')
            </form>
        </div>
    </div>
@endsection
