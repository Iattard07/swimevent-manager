@if(session('message'))
    <div class="alert alert-success" role="status">{{ session('message') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Please check the form.</strong>
        {{ $errors->first() }}
    </div>
@endif
