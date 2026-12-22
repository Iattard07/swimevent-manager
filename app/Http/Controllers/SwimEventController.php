<?php

namespace App\Http\Controllers;

use App\Models\SwimEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SwimEventController extends Controller
{
    public function home()
    {
        $now = now();
        $events = SwimEvent::withCount('registrations')
            ->whereDate('event_date', '>', $now->toDateString())
            ->orWhere(function ($query) use ($now) {
                $query->whereDate('event_date', $now->toDateString())
                    ->where('start_time', '>=', $now->format('H:i'));
            })
            ->orderBy('event_date')->orderBy('start_time')->take(3)->get();

        return view('welcome', compact('events'));
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:120',
            'sort' => 'nullable|in:soonest,latest,title'
        ]);

        $query = SwimEvent::withCount('registrations');
        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $query->where('title', 'like', $search)->orWhere('location', 'like', $search);
        }
        if ($request->sort == 'title') {
            $query->orderBy('title');
        }
        $order = $request->sort == 'latest' ? 'desc' : 'asc';
        $events = $query->orderBy('event_date', $order)->orderBy('start_time', $order)->get();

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
        if ($slug !== $event->slug()) {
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
        $data = $this->validateEvent($request);
        DB::transaction(function () use ($id, $data) {
            $event = SwimEvent::lockForUpdate()->findOrFail($id);
            $count = $event->registrations()->count();
            if ($data['capacity'] < $count) {
                throw ValidationException::withMessages([
                    'capacity' => 'Capacity must be at least ' . $count . ' to fit the registered swimmers.'
                ]);
            }
            $event->update($data);
        });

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
