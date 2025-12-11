<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Judge;
use App\Models\User;

class JudgeController extends Controller
{
    public function index(Competition $competition)
    {
        $judges = $competition->judges()->with('user')->get();
        return view('admin.judges.index', compact('competition', 'judges'));
    }

    public function create(Competition $competition)
    {
        $judgeUsers = User::whereHas('roles', function($query) {
            $query->where('slug', 'juri');
        })->whereNotIn('id', $competition->judges()->pluck('user_id'))->get();

        return view('admin.judges.create', compact('competition', 'judgeUsers'));
    }

    public function store(Request $request, Competition $competition)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'field' => 'nullable|string|max:255',
        ]);

        // Check if user is already a judge for this competition
        if ($competition->judges()->where('user_id', $validated['user_id'])->exists()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['user_id' => 'User is already a judge for this competition.']);
        }

        $judge = $competition->judges()->create($validated);

        return redirect()->route('admin.competitions.judges.index', $competition)
            ->with('success', 'Judge added successfully.');
    }

    public function show(Competition $competition, Judge $judge)
    {
        $judge->load(['user', 'criteria', 'scores.participant']);
        return view('admin.judges.show', compact('competition', 'judge'));
    }

    public function edit(Competition $competition, Judge $judge)
    {
        return view('admin.judges.edit', compact('competition', 'judge'));
    }

    public function update(Request $request, Competition $competition, Judge $judge)
    {
        $validated = $request->validate([
            'field' => 'nullable|string|max:255',
        ]);

        $judge->update($validated);

        return redirect()->route('admin.competitions.judges.index', $competition)
            ->with('success', 'Judge updated successfully.');
    }

    public function destroy(Competition $competition, Judge $judge)
    {
        $judge->delete();

        return redirect()->route('admin.competitions.judges.index', $competition)
            ->with('success', 'Judge removed successfully.');
    }
}