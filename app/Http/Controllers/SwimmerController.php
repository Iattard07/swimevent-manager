<?php

namespace App\Http\Controllers;

use App\Models\Swimmer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SwimmerController extends Controller
{
    public function index()
    {
        $swimmers = Swimmer::orderBy('last_name')->get();
        return view('swimmers.index', compact('swimmers'));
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
