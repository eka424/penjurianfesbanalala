<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'start_at',
        'end_at',
        'is_active',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

    public function judges()
    {
        return $this->hasMany(Judge::class);
    }

    public function criteria()
    {
        return $this->hasMany(Criteria::class);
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

    public function activeParticipant()
    {
        return $this->participants()->where('is_current', true)->first();
    }

    public function getRanking()
    {
        return $this->participants()
            ->with(['scores', 'penalties'])
            ->get()
            ->map(function ($participant) {
                $totalScore = $participant->calculateTotalScore();
                $totalPenalty = $participant->penalties->sum('value');
                $finalScore = $totalScore - $totalPenalty;

                return [
                    'participant' => $participant,
                    'total_score' => $totalScore,
                    'total_penalty' => $totalPenalty,
                    'final_score' => $finalScore,
                ];
            })
            ->sortByDesc('final_score')
            ->values();
    }
}