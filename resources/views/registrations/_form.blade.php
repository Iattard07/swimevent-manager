<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="swimmer_id">Swimmer</label>
    <div class="col-sm-8">
        <select name="swimmer_id" id="swimmer_id"
               class="form-control @error('swimmer_id') is-invalid @enderror" required>
            <option value="">Choose a swimmer</option>
            @foreach($swimmers as $swimmer)
                <option value="{{ $swimmer->id }}" @selected(old('swimmer_id', $registration->swimmer_id) == $swimmer->id)>
                    {{ $swimmer->first_name }} {{ $swimmer->last_name }} (#{{ $swimmer->id }})
                </option>
            @endforeach
        </select>
        @error('swimmer_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="swim_event_id">Event</label>
    <div class="col-sm-8">
        <select name="swim_event_id" id="swim_event_id"
               class="form-control @error('swim_event_id') is-invalid @enderror" required>
            <option value="">Choose an event</option>
            @foreach($events as $event)
                <option value="{{ $event->id }}" @selected(old('swim_event_id', $registration->swim_event_id) == $event->id)>
                    {{ $event->title }} · {{ $event->event_date->format('j M Y') }} at {{ substr($event->start_time, 0, 5) }} (#{{ $event->id }})
                    @if($registration->exists && $registration->swim_event_id == $event->id)
                        · Current event
                    @elseif($event->registrations_count >= $event->capacity)
                        · Full
                    @else
                        · {{ $event->capacity - $event->registrations_count }} free
                    @endif
                </option>
            @endforeach
        </select>
        @error('swim_event_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-4 col-form-label" for="notes">Notes (optional)</label>
    <div class="col-sm-8">
        <textarea name="notes" id="notes"
               class="form-control @error('notes') is-invalid @enderror"
                  rows="3" maxlength="255">{{ old('notes', $registration->notes) }}</textarea>
        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-sm-8 offset-sm-4">
        <button type="submit" class="btn btn-primary">Save registration</button>
        <a href="{{ route('registrations.index') }}" class="btn btn-link text-dark">Cancel</a>
    </div>
</div>
