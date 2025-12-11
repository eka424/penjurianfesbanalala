<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'competition_id',
        'full_name',
        'order_number',
        'institution',
        'is_current',
        'is_disqualified',
    ];

    protected $casts = [
        'is_current' => 'boolean',
        'is_disqualified' => 'boolean',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    public function penalties()
    {
        return $this->hasMany(Penalty::class);
    }

    public function judgeComments()
    {
        return $this->hasMany(JudgeComment::class);
    }

    public function calculateTotalScore()
    {
        $total = 0;
        
        foreach ($this->scores as $score) {
            $criteria = $score->criteria;
            $weightedScore = ($score->score / $criteria->max_score) * $criteria->weight;
            $total += $weightedScore;
        }

        return $total;
    }

    public function calculateFinalScore()
    {
        $totalScore = $this->calculateTotalScore();
        $totalPenalty = $this->penalties->sum('value');
        
        return $totalScore - $totalPenalty;
    }

    public function getScoresByJudge($judgeId)
    {
        return $this->scores()->where('judge_id', $judgeId)->with('criteria')->get();
    }

    public function isFullyScored()
    {
        $competition = $this->competition;
        $judges = $competition->judges;
        $criteria = $competition->criteria;

        foreach ($judges as $judge) {
            $judgeCriteria = $criteria->where('judge_id', $judge->id);
            
            foreach ($judgeCriteria as $criterion) {
                $score = $this->scores()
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
}