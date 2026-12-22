<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\SwimEvent;
use App\Models\Swimmer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $events = SwimEvent::orderBy('event_date')->orderBy('start_time')->get();
        return view('registrations.create', compact('registration', 'swimmers', 'events'));
    }

    public function show($id)
    {
        $registration = Registration::with(['swimmer', 'swimEvent'])->findOrFail($id);
        return view('registrations.show', compact('registration'));
    }

    public function store(Request $request)
    {
        Registration::create($this->validateRegistration($request));
        return redirect()->route('registrations.index')->with('message', 'Registration added successfully.');
    }

    public function edit($id)
    {
        $registration = Registration::findOrFail($id);
        $swimmers = Swimmer::orderBy('last_name')->orderBy('first_name')->get();
        $events = SwimEvent::orderBy('event_date')->orderBy('start_time')->get();
        return view('registrations.edit', compact('registration', 'swimmers', 'events'));
    }

    public function update($id, Request $request)
    {
        $registration = Registration::findOrFail($id);
        $registration->update($this->validateRegistration($request, $registration));
        return redirect()->route('registrations.index')->with('message', 'Registration updated successfully.');
    }

    public function destroy($id)
    {
        $registration = Registration::findOrFail($id);
        $registration->delete();
        return redirect()->route('registrations.index')->with('message', 'Registration cancelled successfully.');
    }

    private function validateRegistration(Request $request, $registration = null)
    {
        $unique = Rule::unique('registrations', 'swimmer_id')
            ->where('swim_event_id', $request->integer('swim_event_id'));

        if ($registration) {
            $unique->ignore($registration);
        }

        return $request->validate([
            'swimmer_id' => ['bail', 'required', 'integer', 'exists:swimmers,id', $unique],
            'swim_event_id' => 'bail|required|integer|exists:swim_events,id',
            'notes' => 'nullable|string|max:255'
        ], [
            'swimmer_id.unique' => 'This swimmer is already registered for this event.'
        ]);
    }
}
