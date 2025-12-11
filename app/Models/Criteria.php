<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    use HasFactory;

    protected $fillable = [
        'competition_id',
        'judge_id',
        'name',
        'weight',
        'max_score',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'max_score' => 'decimal:2',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function judge()
    {
        return $this->belongsTo(Judge::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    public function calculateWeightedScore($rawScore)
    {
        return ($rawScore / $this->max_score) * $this->weight;
    }
}