<?php

namespace App\Services;

use App\Models\Competition;
use App\Models\Participant;
use App\Models\Score;
use App\Models\Penalty;
use Illuminate\Support\Collection;

class ScoringService
{
    /**
     * Calculate total score for a participant
     */
    public function calculateParticipantScore(Participant $participant): float
    {
        $totalScore = 0;
        
        $scores = $participant->scores()->with('criteria')->get();
        
        foreach ($scores as $score) {
            $weightedScore = $this->calculateWeightedScore($score);
            $totalScore += $weightedScore;
        }
        
        return $totalScore;
    }

    /**
     * Calculate weighted score for a single score
     */
    public function calculateWeightedScore(Score $score): float
    {
        $criteria = $score->criteria;
        
        return ($score->score / $criteria->max_score) * $criteria->weight;
    }

    /**
     * Calculate final score (total score - penalties)
     */
    public function calculateFinalScore(Participant $participant): float
    {
        $totalScore = $this->calculateParticipantScore($participant);
        $totalPenalty = $participant->penalties()->sum('value');
        
        return $totalScore - $totalPenalty;
    }

    /**
     * Get detailed scoring breakdown for a participant
     */
    public function getParticipantScoringBreakdown(Participant $participant): array
    {
        $scoresByJudge = $participant->scores()
            ->with(['judge.user', 'criteria'])
            ->get()
            ->groupBy('judge_id');

        $breakdown = [];
        $totalScore = 0;

        foreach ($scoresByJudge as $judgeId => $judgeScores) {
            $judge = $judgeScores->first()->judge;
            $judgeTotal = 0;
            $criteriaScores = [];

            foreach ($judgeScores as $score) {
                $weightedScore = $this->calculateWeightedScore($score);
                $judgeTotal += $weightedScore;
                $totalScore += $weightedScore;

                $criteriaScores[] = [
                    'criteria_id' => $score->criteria->id,
                    'criteria_name' => $score->criteria->name,
                    'raw_score' => $score->score,
                    'max_score' => $score->criteria->max_score,
                    'weight' => $score->criteria->weight,
                    'weighted_score' => $weightedScore,
                    'note' => $score->note,
                ];
            }

            $breakdown[] = [
                'judge_id' => $judge->id,
                'judge_name' => $judge->user->name,
                'judge_field' => $judge->field,
                'total_score' => $judgeTotal,
                'criteria_scores' => $criteriaScores,
            ];
        }

        $totalPenalty = $participant->penalties()->sum('value');
        $finalScore = $totalScore - $totalPenalty;

        return [
            'participant' => $participant,
            'scoring_breakdown' => $breakdown,
            'total_score' => $totalScore,
            'total_penalty' => $totalPenalty,
            'final_score' => $finalScore,
            'penalties' => $participant->penalties()->with('createdBy')->get(),
        ];
    }

    /**
     * Get competition ranking
     */
    public function getCompetitionRanking(Competition $competition): Collection
    {
        return $competition->participants()
            ->with(['scores', 'penalties'])
            ->get()
            ->map(function ($participant) {
                $totalScore = $this->calculateParticipantScore($participant);
                $totalPenalty = $participant->penalties->sum('value');
                $finalScore = $totalScore - $totalPenalty;

                return [
                    'participant' => $participant,
                    'total_score' => $totalScore,
                    'total_penalty' => $totalPenalty,
                    'final_score' => $finalScore,
                    'rank' => 0, // Will be calculated below
                ];
            })
            ->sortByDesc('final_score')
            ->values()
            ->map(function ($item, $index) {
                $item['rank'] = $index + 1;
                return $item;
            });
    }

    /**
     * Check if participant is fully scored
     */
    public function isParticipantFullyScored(Participant $participant): bool
    {
        $competition = $participant->competition;
        $judges = $competition->judges;
        $criteria = $competition->criteria;

        foreach ($judges as $judge) {
            $judgeCriteria = $criteria->where('judge_id', $judge->id);
            
            foreach ($judgeCriteria as $criterion) {
                $score = $participant->scores()
                    ->where('judge_id', $judge->id)
                    ->where('criteria_id', $criterion->id)
                    ->first();
                
                if (!$score) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Get scoring progress for competition
     */
    public function getCompetitionScoringProgress(Competition $competition): array
    {
        $participants = $competition->participants()->with('scores')->get();
        $totalParticipants = $participants->count();
        $fullyScoredCount = 0;
        $partiallyScoredCount = 0;
        $notScoredCount = 0;

        foreach ($participants as $participant) {
            if ($this->isParticipantFullyScored($participant)) {
                $fullyScoredCount++;
            } elseif ($participant->scores->count() > 0) {
                $partiallyScoredCount++;
            } else {
                $notScoredCount++;
            }
        }

        return [
            'total_participants' => $totalParticipants,
            'fully_scored' => $fullyScoredCount,
            'partially_scored' => $partiallyScoredCount,
            'not_scored' => $notScoredCount,
            'completion_percentage' => $totalParticipants > 0 ? round(($fullyScoredCount / $totalParticipants) * 100, 2) : 0,
        ];
    }

    /**
     * Get judge scoring summary
     */
    public function getJudgeScoringSummary($judgeId, Competition $competition): array
    {
        $scores = Score::where('judge_id', $judgeId)
            ->where('competition_id', $competition->id)
            ->with(['participant', 'criteria'])
            ->get();

        $totalScores = $scores->count();
        $averageScore = $scores->avg('score');
        $participantsScored = $scores->pluck('participant_id')->unique()->count();

        return [
            'total_scores_given' => $totalScores,
            'average_score' => round($averageScore, 2),
            'participants_scored' => $participantsScored,
            'scores_by_criteria' => $scores->groupBy('criteria.name')->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'average' => round($group->avg('score'), 2),
                    'max' => $group->max('score'),
                    'min' => $group->min('score'),
                ];
            }),
        ];
    }
}