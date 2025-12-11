<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function judges()
    {
        return $this->hasMany(Judge::class);
    }

    public function createdPenalties()
    {
        return $this->hasMany(Penalty::class, 'created_by');
    }

    public function approvedComments()
    {
        return $this->hasMany(JudgeComment::class, 'approved_by');
    }

    public function hasRole($role)
    {
        return $this->roles()->where('slug', $role)->exists();
    }

    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    public function isPanitia()
    {
        return $this->hasRole('panitia');
    }

    public function isJuri()
    {
        return $this->hasRole('juri');
    }

    public function judgeForCompetition($competitionId)
    {
        return $this->judges()->where('competition_id', $competitionId)->first();
    }
}