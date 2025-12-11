<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CompetitionController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\Admin\JudgeController;
use App\Http\Controllers\Admin\CriteriaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Panitia\DashboardController as PanitiaDashboardController;
use App\Http\Controllers\Panitia\PenaltyController;
use App\Http\Controllers\Panitia\ApprovalController;
use App\Http\Controllers\Jury\ScoringController;
use App\Http\Controllers\Jury\DashboardController as JuryDashboardController;
use App\Http\Controllers\Public\RankingController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Public Routes
Route::get('/', [RankingController::class, 'index'])->name('public.ranking');
Route::get('/ranking/{competition}', [RankingController::class, 'show'])->name('public.ranking.show');
Route::get('/participant/{participant}/detail', [RankingController::class, 'participantDetail'])->name('public.participant.detail');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    
    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Competitions
        Route::resource('competitions', CompetitionController::class);
        Route::post('competitions/{competition}/activate', [CompetitionController::class, 'activate'])->name('competitions.activate');
        Route::post('competitions/{competition}/deactivate', [CompetitionController::class, 'deactivate'])->name('competitions.deactivate');
        
        // Participants
        Route::resource('competitions.participants', ParticipantController::class);
        Route::post('competitions/{competition}/participants/{participant}/set-current', [ParticipantController::class, 'setCurrent'])->name('participants.set-current');
        Route::post('competitions/{competition}/participants/{participant}/disqualify', [ParticipantController::class, 'disqualify'])->name('participants.disqualify');
        
        // Judges
        Route::resource('competitions.judges', JudgeController::class);
        
        // Criteria
        Route::resource('competitions.criteria', CriteriaController::class);
        
        // Reports
        Route::get('competitions/{competition}/report', [DashboardController::class, 'competitionReport'])->name('competitions.report');
        Route::get('competitions/{competition}/export', [DashboardController::class, 'export'])->name('competitions.export');
    });
    
    // Panitia Routes
    Route::middleware('role:panitia')->prefix('panitia')->name('panitia.')->group(function () {
        Route::get('/dashboard', [PanitiaDashboardController::class, 'index'])->name('dashboard');
        
        // Active Participant Management
        Route::get('competitions/{competition}/active-participant', [PanitiaDashboardController::class, 'activeParticipant'])->name('competitions.active-participant');
        Route::post('competitions/{competition}/participants/{participant}/set-active', [PanitiaDashboardController::class, 'setActiveParticipant'])->name('participants.set-active');
        Route::post('competitions/{competition}/participants/{participant}/finish', [PanitiaDashboardController::class, 'finishParticipant'])->name('participants.finish');
        
        // Penalties
        Route::resource('competitions.penalties', PenaltyController::class);
        
        // Comment Approval
        Route::get('competitions/{competition}/comments/pending', [ApprovalController::class, 'pending'])->name('comments.pending');
        Route::post('comments/{comment}/approve', [ApprovalController::class, 'approve'])->name('comments.approve');
        Route::post('comments/{comment}/reject', [ApprovalController::class, 'reject'])->name('comments.reject');
        
        // Monitoring
        Route::get('competitions/{competition}/monitoring', [PanitiaDashboardController::class, 'monitoring'])->name('competitions.monitoring');
    });
    
    // Jury Routes
    Route::middleware('role:juri')->prefix('jury')->name('jury.')->group(function () {
        Route::get('/dashboard', [JuryDashboardController::class, 'index'])->name('dashboard');
        
        // Scoring
        Route::get('competitions/{competition}/scoring', [ScoringController::class, 'index'])->name('scoring.index');
        Route::get('competitions/{competition}/participants/{participant}/score', [ScoringController::class, 'create'])->name('scoring.create');
        Route::post('competitions/{competition}/participants/{participant}/score', [ScoringController::class, 'store'])->name('scoring.store');
        Route::get('competitions/{competition}/participants/{participant}/scoring-history', [ScoringController::class, 'history'])->name('scoring.history');
        
        // Comments
        Route::post('competitions/{competition}/participants/{participant}/comment', [ScoringController::class, 'storeComment'])->name('scoring.comment');
    });
});