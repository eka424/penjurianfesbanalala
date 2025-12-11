<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Participant;

class ParticipantController extends Controller
{
    public function index(Competition $competition)
    {
        $participants = $competition->participants()
            ->orderBy('order_number')
            ->with(['scores', 'penalties'])
            ->get();
            
        return view('admin.participants.index', compact('competition', 'participants'));
    }

    public function create(Competition $competition)
    {
        return view('admin.participants.create', compact('competition'));
    }

    public function store(Request $request, Competition $competition)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'order_number' => 'required|integer|min:1',
            'institution' => 'nullable|string|max:255',
        ]);

        // Check if order number already exists for this competition
        if ($competition->participants()->where('order_number', $validated['order_number'])->exists()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['order_number' => 'Order number already exists for this competition.']);
        }

        $participant = $competition->participants()->create($validated);

        return redirect()->route('admin.competitions.participants.index', $competition)
            ->with('success', 'Participant created successfully.');
    }

    public function show(Competition $competition, Participant $participant)
    {
        $participant->load(['scores.judge.user', 'scores.criteria', 'penalties.createdBy', 'judgeComments.judge.user']);
        return view('admin.participants.show', compact('competition', 'participant'));
    }

    public function edit(Competition $competition, Participant $participant)
    {
        return view('admin.participants.edit', compact('competition', 'participant'));
    }

    public function update(Request $request, Competition $competition, Participant $participant)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'order_number' => 'required|integer|min:1',
            'institution' => 'nullable|string|max:255',
        ]);

        // Check if order number already exists for this competition (excluding current participant)
        if ($competition->participants()
            ->where('order_number', $validated['order_number'])
            ->where('id', '!=', $participant->id)
            ->exists()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['order_number' => 'Order number already exists for this competition.']);
        }

        $participant->update($validated);

        return redirect()->route('admin.competitions.participants.index', $competition)
            ->with('success', 'Participant updated successfully.');
    }

    public function destroy(Competition $competition, Participant $participant)
    {
        $participant->delete();

        return redirect()->route('admin.competitions.participants.index', $competition)
            ->with('success', 'Participant deleted successfully.');
    }

    public function setCurrent(Competition $competition, Participant $participant)
    {
        // Remove current status from all participants in this competition
        $competition->participants()->update(['is_current' => false]);
        
        // Set current participant
        $participant->update(['is_current' => true]);

        return redirect()->route('admin.competitions.participants.index', $competition)
            ->with('success', 'Current participant set successfully.');
    }

    public function disqualify(Competition $competition, Participant $participant)
    {
        $participant->update(['is_disqualified' => true, 'is_current' => false]);

        return redirect()->route('admin.competitions.participants.index', $competition)
            ->with('success', 'Participant disqualified successfully.');
    }
}