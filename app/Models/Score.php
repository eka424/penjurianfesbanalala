<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    use HasFactory;

    protected $fillable = [
        'competition_id',
        'participant_id',
        'judge_id',
        'criteria_id',
        'score',
        'note',
    ];

    protected $casts = [
        'score' => 'decimal:2',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function judge()
    {
        return $this->belongsTo(Judge::class);
    }

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }

    public function getWeightedScore()
    {
        return $this->criteria->calculateWeightedScore($this->score);
    }
}