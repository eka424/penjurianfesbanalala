<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Participant;
use App\Models\Score;
use App\Models\JudgeComment;

class DashboardController extends Controller
{
    public function index()
    {
        $activeCompetition = Competition::where('is_active', true)->first();
        
        if (!$activeCompetition) {
            return view('panitia.dashboard', [
                'activeCompetition' => null,
                'message' => 'No active competition found.'
            ]);
        }

        $activeCompetition->load(['participants', 'judges.user']);
        
        $activeParticipant = $activeCompetition->activeParticipant();
        $totalParticipants = $activeCompetition->participants()->count();
        $completedParticipants = $activeCompetition->participants()
            ->whereHas('scores', function ($query) {
                $query->selectRaw('participant_id')
                    ->groupBy('participant_id')
                    ->havingRaw('COUNT(DISTINCT judge_id) >= ?', [$activeCompetition->judges()->count()]);
            })->count();
        
        $pendingComments = JudgeComment::where('competition_id', $activeCompetition->id)
            ->where('is_approved', false)
            ->with(['participant', 'judge.user'])
            ->get();

        return view('panitia.dashboard', compact(
            'activeCompetition',
            'activeParticipant',
            'totalParticipants',
            'completedParticipants',
            'pendingComments'
        ));
    }

    public function activeParticipant(Competition $competition)
    {
        $activeParticipant = $competition->activeParticipant();
        $participants = $competition->participants()
            ->orderBy('order_number')
            ->get();

        return view('panitia.active-participant', compact(
            'competition',
            'activeParticipant',
            'participants'
        ));
    }

    public function setActiveParticipant(Request $request, Competition $competition, Participant $participant)
    {
        // Remove current status from all participants in this competition
        $competition->participants()->update(['is_current' => false]);
        
        // Set current participant
        $participant->update(['is_current' => true]);

        return redirect()->route('panitia.competitions.active-participant', $competition)
            ->with('success', 'Active participant set successfully.');
    }

    public function finishParticipant(Competition $competition, Participant $participant)
    {
        $participant->update(['is_current' => false]);

        return redirect()->route('panitia.competitions.active-participant', $competition)
            ->with('success', 'Participant marked as finished.');
    }

    public function monitoring(Competition $competition)
    {
        $participants = $competition->participants()
            ->with(['scores.judge.user', 'penalties'])
            ->orderBy('order_number')
            ->get();

        $judges = $competition->judges()->with('user')->get();
        $criteria = $competition->criteria()->with('judge.user')->get();

        return view('panitia.monitoring', compact(
            'competition',
            'participants',
            'judges',
            'criteria'
        ));
    }
}