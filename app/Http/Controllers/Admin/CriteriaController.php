<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Criteria;

class CriteriaController extends Controller
{
    public function index(Competition $competition)
    {
        $criteria = $competition->criteria()->with('judge.user')->get();
        return view('admin.criteria.index', compact('competition', 'criteria'));
    }

    public function create(Competition $competition)
    {
        $judges = $competition->judges()->with('user')->get();
        return view('admin.criteria.create', compact('competition', 'judges'));
    }

    public function store(Request $request, Competition $competition)
    {
        $validated = $request->validate([
            'judge_id' => 'nullable|exists:judges,id',
            'name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0|max:100',
            'max_score' => 'required|numeric|min:1',
        ]);

        // Check if total weight exceeds 100%
        $currentTotalWeight = $competition->criteria()->sum('weight');
        $newTotalWeight = $currentTotalWeight + $validated['weight'];
        
        if ($newTotalWeight > 100) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['weight' => 'Total weight cannot exceed 100%. Current total: ' . $currentTotalWeight . '%']);
        }

        $criteria = $competition->criteria()->create($validated);

        return redirect()->route('admin.competitions.criteria.index', $competition)
            ->with('success', 'Criteria created successfully.');
    }

    public function show(Competition $competition, Criteria $criteria)
    {
        $criteria->load(['judge.user', 'scores']);
        return view('admin.criteria.show', compact('competition', 'criteria'));
    }

    public function edit(Competition $competition, Criteria $criteria)
    {
        $judges = $competition->judges()->with('user')->get();
        return view('admin.criteria.edit', compact('competition', 'criteria', 'judges'));
    }

    public function update(Request $request, Competition $competition, Criteria $criteria)
    {
        $validated = $request->validate([
            'judge_id' => 'nullable|exists:judges,id',
            'name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0|max:100',
            'max_score' => 'required|numeric|min:1',
        ]);

        // Check if total weight exceeds 100%
        $currentTotalWeight = $competition->criteria()->where('id', '!=', $criteria->id)->sum('weight');
        $newTotalWeight = $currentTotalWeight + $validated['weight'];
        
        if ($newTotalWeight > 100) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['weight' => 'Total weight cannot exceed 100%. Current total (excluding this criteria): ' . $currentTotalWeight . '%']);
        }

        $criteria->update($validated);

        return redirect()->route('admin.competitions.criteria.index', $competition)
            ->with('success', 'Criteria updated successfully.');
    }

    public function destroy(Competition $competition, Criteria $criteria)
    {
        $criteria->delete();

        return redirect()->route('admin.competitions.criteria.index', $competition)
            ->with('success', 'Criteria deleted successfully.');
    }
}