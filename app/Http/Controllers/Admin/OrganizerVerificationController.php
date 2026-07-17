<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organizer;
use Illuminate\Http\Request;

class OrganizerVerificationController extends Controller
{
    public function index()
    {
        $pending = Organizer::where('verified_status', 'pending')->with('user')->get();
        $verified = Organizer::where('verified_status', 'verified')->with('user')->get();

        return view('admin.organizers', compact('pending', 'verified'));
    }

    public function update(Request $request, Organizer $organizer)
    {
        $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'momo_number' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string'],
            'verified_status' => ['required', 'in:pending,verified,rejected'],
        ]);

        $organizer->update([
            ...$validated,
            'verified_at' => $validated['verified_status'] === 'verified' && ! $organizer->verified_at
                ? now()
                : $organizer->verified_at,
        ]);

        return back()->with('status', "{$organizer->organization_name} has been updated.");
    }

    public function verify(Organizer $organizer)
    {
        $organizer->update(['verified_status' => 'verified', 'verified_at' => now()]);

        return back()->with('status', "{$organizer->organization_name} has been verified.");
    }

    public function reject(Organizer $organizer)
    {
        $organizer->update(['verified_status' => 'rejected']);

        return back()->with('status', "{$organizer->organization_name} has been rejected.");
    }
}
