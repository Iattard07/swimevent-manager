<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="first_name">First name</label>
    <div class="col-sm-8">
        <input type="text" name="first_name" id="first_name"
               class="form-control @error('first_name') is-invalid @enderror"
               value="{{ old('first_name', $swimmer->first_name) }}" maxlength="60" required>
        @error('first_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="last_name">Last name</label>
    <div class="col-sm-8">
        <input type="text" name="last_name" id="last_name"
               class="form-control @error('last_name') is-invalid @enderror"
               value="{{ old('last_name', $swimmer->last_name) }}" maxlength="60" required>
        @error('last_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="age">Age</label>
    <div class="col-sm-8">
        <input type="number" name="age" id="age"
               class="form-control @error('age') is-invalid @enderror"
               value="{{ old('age', $swimmer->age) }}" min="1" max="100" required>
        @error('age')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="level">Swimming level</label>
    <div class="col-sm-8">
        <select name="level" id="level"
               class="form-control @error('level') is-invalid @enderror" required>
            <option value="">Choose a level</option>
            @foreach($levels as $level)
                <option value="{{ $level }}" @selected(old('level', $swimmer->level) == $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('level')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="email">Email (optional)</label>
    <div class="col-sm-8">
        <input type="email" name="email" id="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $swimmer->email) }}" maxlength="160">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="phone">Phone (optional)</label>
    <div class="col-sm-8">
        <input type="tel" name="phone" id="phone"
               class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone', $swimmer->phone) }}" maxlength="25" pattern="\+?[0-9][0-9 \-]{5,23}" title="Use 6 to 24 characters with digits, spaces, hyphens and an optional leading +">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-sm-8 offset-sm-4">
        <button type="submit" class="btn btn-primary">Save swimmer</button>
        <a href="{{ route('swimmers.index') }}" class="btn btn-link text-dark">Cancel</a>
    </div>
</div>
