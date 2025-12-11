<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Participant;
use App\Models\Judge;
use App\Models\Score;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCompetitions = Competition::count();
        $activeCompetitions = Competition::where('is_active', true)->count();
        $totalParticipants = Participant::count();
        $totalJudges = Judge::count();
        
        $recentCompetitions = Competition::latest()->take(5)->get();
        $activeCompetitionsList = Competition::where('is_active', true)->with('participants')->get();
        
        return view('admin.dashboard', compact(
            'totalCompetitions',
            'activeCompetitions', 
            'totalParticipants',
            'totalJudges',
            'recentCompetitions',
            'activeCompetitionsList'
        ));
    }
    
    public function competitionReport(Competition $competition)
    {
        $competition->load(['participants.scores', 'participants.penalties', 'judges.user', 'criteria']);
        
        $ranking = $competition->getRanking();
        
        return view('admin.competitions.report', compact('competition', 'ranking'));
    }
    
    public function export(Competition $competition)
    {
        // Placeholder for export functionality
        return response()->json(['message' => 'Export functionality would be implemented here']);
    }
}