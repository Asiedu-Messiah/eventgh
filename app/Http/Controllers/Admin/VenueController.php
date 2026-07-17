<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    public function index()
    {
        $venues = Venue::withCount('events')->orderBy('name')->get();

        return view('admin.venues.index', compact('venues'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ]);

        Venue::create($validated);

        return back()->with('status', "Venue \"{$validated['name']}\" created.");
    }

    public function update(Request $request, Venue $venue)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ]);

        $venue->update($validated);

        return back()->with('status', "Venue \"{$venue->name}\" updated.");
    }

    public function destroy(Venue $venue)
    {
        if ($venue->events()->exists()) {
            return back()->withErrors(['venue' => "\"{$venue->name}\" can't be deleted — it still has events assigned to it."]);
        }

        $venue->delete();

        return back()->with('status', "Venue \"{$venue->name}\" deleted.");
    }
}
