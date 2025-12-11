<?php

namespace App\Http\Controllers\Jury;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Judge;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $judgeAssignments = Judge::where('user_id', $user->id)
            ->with(['competition', 'competition.criteria' => function($query) use ($user) {
                $query->where('judge_id', $user->id);
            }])
            ->get();

        $activeCompetitions = $judgeAssignments->filter(function($judge) {
            return $judge->competition->is_active;
        });

        return view('jury.dashboard', compact('judgeAssignments', 'activeCompetitions'));
    }
}