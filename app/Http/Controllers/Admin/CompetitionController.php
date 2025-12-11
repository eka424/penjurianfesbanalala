<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;

class CompetitionController extends Controller
{
    public function index()
    {
        $competitions = Competition::withCount('participants', 'judges')->get();
        return view('admin.competitions.index', compact('competitions'));
    }

    public function create()
    {
        return view('admin.competitions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_at' => 'nullable|date',
            'end_at' => 'nullable|date|after:start_at',
            'is_active' => 'boolean',
        ]);

        Competition::create($validated);

        return redirect()->route('admin.competitions.index')
            ->with('success', 'Competition created successfully.');
    }

    public function show(Competition $competition)
    {
        $competition->load(['participants', 'judges.user', 'criteria']);
        return view('admin.competitions.show', compact('competition'));
    }

    public function edit(Competition $competition)
    {
        return view('admin.competitions.edit', compact('competition'));
    }

    public function update(Request $request, Competition $competition)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_at' => 'nullable|date',
            'end_at' => 'nullable|date|after:start_at',
            'is_active' => 'boolean',
        ]);

        $competition->update($validated);

        return redirect()->route('admin.competitions.index')
            ->with('success', 'Competition updated successfully.');
    }

    public function destroy(Competition $competition)
    {
        $competition->delete();

        return redirect()->route('admin.competitions.index')
            ->with('success', 'Competition deleted successfully.');
    }

    public function activate(Competition $competition)
    {
        // Deactivate all other competitions
        Competition::where('id', '!=', $competition->id)->update(['is_active' => false]);
        
        $competition->update(['is_active' => true]);

        return redirect()->route('admin.competitions.index')
            ->with('success', 'Competition activated successfully.');
    }

    public function deactivate(Competition $competition)
    {
        $competition->update(['is_active' => false]);

        return redirect()->route('admin.competitions.index')
            ->with('success', 'Competition deactivated successfully.');
    }
}