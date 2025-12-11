<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Participant;

class RankingController extends Controller
{
    public function index()
    {
        $competitions = Competition::where('is_active', true)
            ->orWhereHas('participants', function($query) {
                $query->has('scores');
            })
            ->get();

        return view('public.ranking.index', compact('competitions'));
    }

    public function show(Competition $competition)
    {
        $ranking = $competition->getRanking();
        
        return view('public.ranking.show', compact('competition', 'ranking'));
    }

    public function participantDetail(Participant $participant)
    {
        $participant->load([
            'competition',
            'scores.judge.user',
            'scores.criteria',
            'penalties.createdBy',
            'judgeComments' => function($query) {
                $query->approved()->with('judge.user');
            }
        ]);

        // Calculate detailed scoring breakdown
        $scoringBreakdown = [];
        $totalScore = 0;

        foreach ($participant->scores->groupBy('judge_id') as $judgeId => $judgeScores) {
            $judge = $judgeScores->first()->judge;
            $judgeTotal = 0;
            $criteriaScores = [];

            foreach ($judgeScores as $score) {
                $weightedScore = $score->getWeightedScore();
                $judgeTotal += $weightedScore;
                $totalScore += $weightedScore;

                $criteriaScores[] = [
                    'criteria' => $score->criteria->name,
                    'raw_score' => $score->score,
                    'max_score' => $score->criteria->max_score,
                    'weight' => $score->criteria->weight,
                    'weighted_score' => $weightedScore,
                    'note' => $score->note,
                ];
            }

            $scoringBreakdown[] = [
                'judge' => $judge->user->name,
                'field' => $judge->field,
                'total_score' => $judgeTotal,
                'criteria_scores' => $criteriaScores,
            ];
        }

        $totalPenalty = $participant->penalties->sum('value');
        $finalScore = $totalScore - $totalPenalty;

        return view('public.participant.detail', compact(
            'participant',
            'scoringBreakdown',
            'totalScore',
            'totalPenalty',
            'finalScore'
        ));
    }
}