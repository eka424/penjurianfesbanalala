<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Participant;
use App\Models\Penalty;

class PenaltyController extends Controller
{
    public function index(Competition $competition)
    {
        $penalties = $competition->penalties()
            ->with(['participant', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('panitia.penalties.index', compact('competition', 'penalties'));
    }

    public function create(Competition $competition)
    {
        $participants = $competition->participants()
            ->orderBy('order_number')
            ->get();

        return view('panitia.penalties.create', compact('competition', 'participants'));
    }

    public function store(Request $request, Competition $competition)
    {
        $validated = $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'value' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255',
        ]);

        // Verify participant belongs to this competition
        $participant = $competition->participants()->findOrFail($validated['participant_id']);

        $penalty = $competition->penalties()->create([
            'participant_id' => $validated['participant_id'],
            'value' => $validated['value'],
            'reason' => $validated['reason'],
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('panitia.competitions.penalties.index', $competition)
            ->with('success', 'Penalty added successfully.');
    }

    public function show(Competition $competition, Penalty $penalty)
    {
        $penalty->load(['participant', 'createdBy']);
        return view('panitia.penalties.show', compact('competition', 'penalty'));
    }

    public function edit(Competition $competition, Penalty $penalty)
    {
        $participants = $competition->participants()
            ->orderBy('order_number')
            ->get();

        return view('panitia.penalties.edit', compact('competition', 'penalty', 'participants'));
    }

    public function update(Request $request, Competition $competition, Penalty $penalty)
    {
        $validated = $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'value' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255',
        ]);

        // Verify participant belongs to this competition
        $participant = $competition->participants()->findOrFail($validated['participant_id']);

        $penalty->update($validated);

        return redirect()->route('panitia.competitions.penalties.index', $competition)
            ->with('success', 'Penalty updated successfully.');
    }

    public function destroy(Competition $competition, Penalty $penalty)
    {
        $penalty->delete();

        return redirect()->route('panitia.competitions.penalties.index', $competition)
            ->with('success', 'Penalty deleted successfully.');
    }
}