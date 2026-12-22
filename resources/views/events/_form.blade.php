<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="title">Event name</label>
    <div class="col-sm-8">
        <input type="text" name="title" id="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $event->title) }}" maxlength="100" required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="event_date">Date</label>
    <div class="col-sm-8">
        <input type="date" name="event_date" id="event_date"
               class="form-control @error('event_date') is-invalid @enderror"
               value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}" min="1000-01-01" max="9999-12-31" required>
        @error('event_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="start_time">Start time</label>
    <div class="col-sm-8">
        <input type="time" name="start_time" id="start_time"
               class="form-control @error('start_time') is-invalid @enderror"
               value="{{ old('start_time', substr($event->start_time ?? '', 0, 5)) }}" required>
        @error('start_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="location">Venue</label>
    <div class="col-sm-8">
        <input type="text" name="location" id="location"
               class="form-control @error('location') is-invalid @enderror"
               value="{{ old('location', $event->location) }}" maxlength="120" required>
        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="capacity">Capacity</label>
    <div class="col-sm-8">
        <input type="number" name="capacity" id="capacity"
               class="form-control @error('capacity') is-invalid @enderror"
               value="{{ old('capacity', $event->capacity) }}" min="1" max="1000" required>
        @error('capacity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="description">Description (optional)</label>
    <div class="col-sm-8">
        <textarea name="description" id="description"
               class="form-control @error('description') is-invalid @enderror"
                  rows="3" maxlength="2000">{{ old('description', $event->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-sm-8 offset-sm-4">
        <button type="submit" class="btn btn-primary">Save event</button>
        <a href="{{ route('events.index') }}" class="btn btn-link text-dark">Cancel</a>
    </div>
</div>
