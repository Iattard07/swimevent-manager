<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\SwimEvent;
use App\Models\Swimmer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'event' => 'bail|nullable|integer|exists:swim_events,id',
            'sort' => 'nullable|in:newest,oldest'
        ]);

        $events = SwimEvent::orderBy('event_date')->get();
        $query = Registration::with(['swimmer', 'swimEvent']);
        if ($request->filled('event')) {
            $query->where('swim_event_id', $request->event);
        }
        $order = $request->sort == 'oldest' ? 'asc' : 'desc';
        $registrations = $query->orderBy('id', $order)->get();
        return view('registrations.index', compact('registrations', 'events'));
    }

    public function create(Request $request)
    {
        $registration = new Registration();
        $registration->swim_event_id = $request->integer('event');
        $swimmers = Swimmer::orderBy('last_name')->orderBy('first_name')->get();
        $events = SwimEvent::withCount('registrations')->orderBy('event_date')->orderBy('start_time')->get();
        return view('registrations.create', compact('registration', 'swimmers', 'events'));
    }

    public function show($id)
    {
        $registration = Registration::with(['swimmer', 'swimEvent'])->findOrFail($id);
        return view('registrations.show', compact('registration'));
    }

    public function store(Request $request)
    {
        $this->saveRegistration($request);
        return redirect()->route('registrations.index')->with('message', 'Registration added successfully.');
    }

    public function edit($id)
    {
        $registration = Registration::findOrFail($id);
        $swimmers = Swimmer::orderBy('last_name')->orderBy('first_name')->get();
        $events = SwimEvent::withCount('registrations')->orderBy('event_date')->orderBy('start_time')->get();
        return view('registrations.edit', compact('registration', 'swimmers', 'events'));
    }

    public function update($id, Request $request)
    {
        $this->saveRegistration($request, $id);
        return redirect()->route('registrations.index')->with('message', 'Registration updated successfully.');
    }

    public function destroy($id)
    {
        $registration = Registration::findOrFail($id);
        $registration->delete();
        return redirect()->route('registrations.index')->with('message', 'Registration cancelled successfully.');
    }

    private function saveRegistration(Request $request, $id = null)
    {
        $data = $request->validate([
            'swimmer_id' => 'bail|required|integer|exists:swimmers,id',
            'swim_event_id' => 'bail|required|integer|exists:swim_events,id',
            'notes' => 'nullable|string|max:255'
        ]);

        DB::transaction(function () use ($data, $id) {
            // Only one request at a time should decide who gets the last place.
            $event = SwimEvent::lockForUpdate()->findOrFail($data['swim_event_id']);
            Swimmer::sharedLock()->findOrFail($data['swimmer_id']);
            $entries = $event->registrations();
            $registration = new Registration();

            if ($id !== null) {
                $registration = Registration::lockForUpdate()->findOrFail($id);
                // An edit does not need an extra place.
                $entries->where('id', '!=', $id);
            }

            $swimmerIds = $entries->pluck('swimmer_id');
            if ($swimmerIds->contains($data['swimmer_id'])) {
                throw ValidationException::withMessages([
                    'swimmer_id' => 'This swimmer is already registered for this event.'
                ]);
            }
            if ($swimmerIds->count() >= $event->capacity) {
                throw ValidationException::withMessages([
                    'swim_event_id' => 'This event is full. Choose another event.'
                ]);
            }

            $registration->fill($data);
            $registration->save();
        }, 3);
    }
}
