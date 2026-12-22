@if($event->registrations_count >= $event->capacity)
    <span class="full">Full</span>
@else
    <span class="places">{{ $event->capacity - $event->registrations_count }} of {{ $event->capacity }} free</span>
@endif
