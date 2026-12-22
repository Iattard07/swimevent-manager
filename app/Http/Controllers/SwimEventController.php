<?php

namespace App\Http\Controllers;

use App\Models\SwimEvent;
use Illuminate\Http\Request;

class SwimEventController extends Controller
{
    public function home()
    {
        $now = now();
        $events = SwimEvent::withCount('registrations')
            ->where('event_date', '>', $now->toDateString())
            ->orWhere(function ($query) use ($now) {
                $query->where('event_date', $now->toDateString())
                    ->where('start_time', '>=', $now->format('H:i'));
            })
            ->orderBy('event_date')->orderBy('start_time')->take(3)->get();

        return view('welcome', compact('events'));
    }

    public function index()
    {
        $events = SwimEvent::withCount('registrations')->orderBy('event_date')->orderBy('start_time')->get();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        $event = new SwimEvent();
        return view('events.create', compact('event'));
    }

    public function show($id, $slug)
    {
        $event = SwimEvent::with('registrations.swimmer')->withCount('registrations')->findOrFail($id);
        if ($slug != $event->slug()) {
            return redirect()->route('events.show', [$event->id, $event->slug()]);
        }

        return view('events.show', compact('event'));
    }

    public function store(Request $request)
    {
        SwimEvent::create($this->validateEvent($request));
        return redirect()->route('events.index')->with('message', 'Event added successfully.');
    }

    public function edit($id)
    {
        $event = SwimEvent::findOrFail($id);
        return view('events.edit', compact('event'));
    }

    public function update($id, Request $request)
    {
        $event = SwimEvent::findOrFail($id);
        $event->update($this->validateEvent($request));
        return redirect()->route('events.index')->with('message', 'Event updated successfully.');
    }

    public function destroy($id)
    {
        $event = SwimEvent::findOrFail($id);
        $event->delete();
        return redirect()->route('events.index')->with('message', 'Event and linked registrations deleted.');
    }

    private function validateEvent(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:100',
            'event_date' => 'required|date_format:Y-m-d|after_or_equal:1000-01-01',
            'start_time' => 'required|date_format:H:i',
            'location' => 'required|string|max:120',
            'capacity' => 'required|integer|between:1,1000',
            'description' => 'nullable|string|max:2000'
        ]);
    }
}
