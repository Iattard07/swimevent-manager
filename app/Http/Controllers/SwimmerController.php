<?php

namespace App\Http\Controllers;

use App\Models\Swimmer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SwimmerController extends Controller
{
    public function index(Request $request)
    {
        $levels = Swimmer::LEVELS;
        $request->validate([
            'search' => 'nullable|string|max:121',
            'level' => ['nullable', 'string', Rule::in($levels)],
            'sort' => 'nullable|in:asc,desc'
        ]);

        $query = Swimmer::query();
        if ($request->filled('search')) {
            $words = explode(' ', $request->search);
            foreach ($words as $word) {
                $query->where(function ($names) use ($word) {
                    $names->where('first_name', 'like', '%' . $word . '%')
                        ->orWhere('last_name', 'like', '%' . $word . '%');
                });
            }
        }
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        $order = $request->sort == 'desc' ? 'desc' : 'asc';
        $swimmers = $query->orderBy('last_name', $order)->orderBy('first_name', $order)->get();
        return view('swimmers.index', compact('swimmers', 'levels'));
    }

    public function create()
    {
        $swimmer = new Swimmer();
        $levels = Swimmer::LEVELS;
        return view('swimmers.create', compact('swimmer', 'levels'));
    }

    public function show($id)
    {
        $swimmer = Swimmer::with('registrations.swimEvent')->findOrFail($id);
        return view('swimmers.show', compact('swimmer'));
    }

    public function store(Request $request)
    {
        Swimmer::create($this->validateSwimmer($request));
        return redirect()->route('swimmers.index')->with('message', 'Swimmer added successfully.');
    }

    public function edit($id)
    {
        $swimmer = Swimmer::findOrFail($id);
        $levels = Swimmer::LEVELS;
        return view('swimmers.edit', compact('swimmer', 'levels'));
    }

    public function update($id, Request $request)
    {
        $swimmer = Swimmer::findOrFail($id);
        $swimmer->update($this->validateSwimmer($request));
        return redirect()->route('swimmers.index')->with('message', 'Swimmer updated successfully.');
    }

    public function destroy($id)
    {
        $swimmer = Swimmer::findOrFail($id);
        $swimmer->delete();
        return redirect()->route('swimmers.index')->with('message', 'Swimmer and linked registrations deleted.');
    }

    private function validateSwimmer(Request $request)
    {
        return $request->validate([
            'first_name' => 'required|string|max:60',
            'last_name' => 'required|string|max:60',
            'age' => 'required|integer|between:1,100',
            'level' => ['required', 'string', Rule::in(Swimmer::LEVELS)],
            'email' => 'nullable|string|email|max:160',
            'phone' => ['nullable', 'string', 'max:25', 'regex:/^\+?[0-9][0-9 -]{5,23}$/']
        ], [
            'phone.regex' => 'Enter a phone number with digits, spaces or hyphens and an optional leading +.'
        ]);
    }
}
