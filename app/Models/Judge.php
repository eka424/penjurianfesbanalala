<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Judge extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'competition_id',
        'field',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function criteria()
    {
        return $this->hasMany(Criteria::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    public function judgeComments()
    {
        return $this->hasMany(JudgeComment::class);
    }

    public function getCriteriaForCompetition()
    {
        return $this->criteria()->where('competition_id', $this->competition_id)->get();
    }
}