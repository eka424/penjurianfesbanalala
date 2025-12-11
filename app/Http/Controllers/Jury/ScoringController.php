<?php

namespace App\Http\Controllers\Jury;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Participant;
use App\Models\Score;
use App\Models\JudgeComment;
use App\Models\Criteria;

class ScoringController extends Controller
{
    public function index(Competition $competition)
    {
        $user = auth()->user();
        $judge = $user->judgeForCompetition($competition->id);
        
        if (!$judge) {
            abort(403, 'You are not assigned as a judge for this competition.');
        }

        $activeParticipant = $competition->activeParticipant();
        
        if (!$activeParticipant) {
            return view('jury.scoring.no-participant', compact('competition'));
        }

        // Check if judge has already scored this participant
        $existingScores = Score::where('participant_id', $activeParticipant->id)
            ->where('judge_id', $judge->id)
            ->with('criteria')
            ->get();

        $criteria = Criteria::where('competition_id', $competition->id)
            ->where('judge_id', $judge->id)
            ->get();

        return view('jury.scoring.index', compact(
            'competition',
            'judge',
            'activeParticipant',
            'existingScores',
            'criteria'
        ));
    }

    public function create(Competition $competition, Participant $participant)
    {
        $user = auth()->user();
        $judge = $user->judgeForCompetition($competition->id);
        
        if (!$judge) {
            abort(403, 'You are not assigned as a judge for this competition.');
        }

        if (!$participant->is_current) {
            abort(403, 'This participant is not currently active for scoring.');
        }

        $criteria = Criteria::where('competition_id', $competition->id)
            ->where('judge_id', $judge->id)
            ->get();

        $existingScores = Score::where('participant_id', $participant->id)
            ->where('judge_id', $judge->id)
            ->get()
            ->keyBy('criteria_id');

        return view('jury.scoring.create', compact(
            'competition',
            'participant',
            'judge',
            'criteria',
            'existingScores'
        ));
    }

    public function store(Request $request, Competition $competition, Participant $participant)
    {
        $user = auth()->user();
        $judge = $user->judgeForCompetition($competition->id);
        
        if (!$judge) {
            abort(403, 'You are not assigned as a judge for this competition.');
        }

        if (!$participant->is_current) {
            abort(403, 'This participant is not currently active for scoring.');
        }

        $validated = $request->validate([
            'scores' => 'required|array',
            'scores.*.criteria_id' => 'required|exists:criteria,id',
            'scores.*.score' => 'required|numeric|min:0',
            'scores.*.note' => 'nullable|string',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Save scores
        foreach ($validated['scores'] as $scoreData) {
            $criteria = Criteria::find($scoreData['criteria_id']);
            
            // Validate score range
            if ($scoreData['score'] > $criteria->max_score) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['scores.' . $scoreData['criteria_id'] . '.score' => 'Score cannot exceed maximum score of ' . $criteria->max_score]);
            }

            Score::updateOrCreate(
                [
                    'participant_id' => $participant->id,
                    'judge_id' => $judge->id,
                    'criteria_id' => $scoreData['criteria_id'],
                    'competition_id' => $competition->id,
                ],
                [
                    'score' => $scoreData['score'],
                    'note' => $scoreData['note'] ?? null,
                ]
            );
        }

        // Save comment if provided
        if (!empty($validated['comment'])) {
            JudgeComment::updateOrCreate(
                [
                    'participant_id' => $participant->id,
                    'judge_id' => $judge->id,
                    'competition_id' => $competition->id,
                ],
                [
                    'comment' => $validated['comment'],
                    'is_approved' => false,
                ]
            );
        }

        return redirect()->route('jury.competitions.scoring.index', $competition)
            ->with('success', 'Scores saved successfully.');
    }

    public function history(Competition $competition, Participant $participant)
    {
        $user = auth()->user();
        $judge = $user->judgeForCompetition($competition->id);
        
        if (!$judge) {
            abort(403, 'You are not assigned as a judge for this competition.');
        }

        $scores = Score::where('participant_id', $participant->id)
            ->where('judge_id', $judge->id)
            ->with('criteria')
            ->get();

        $comment = JudgeComment::where('participant_id', $participant->id)
            ->where('judge_id', $judge->id)
            ->first();

        return view('jury.scoring.history', compact(
            'competition',
            'participant',
            'judge',
            'scores',
            'comment'
        ));
    }

    public function storeComment(Request $request, Competition $competition, Participant $participant)
    {
        $user = auth()->user();
        $judge = $user->judgeForCompetition($competition->id);
        
        if (!$judge) {
            abort(403, 'You are not assigned as a judge for this competition.');
        }

        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        JudgeComment::updateOrCreate(
            [
                'participant_id' => $participant->id,
                'judge_id' => $judge->id,
                'competition_id' => $competition->id,
            ],
            [
                'comment' => $validated['comment'],
                'is_approved' => false,
            ]
        );

        return redirect()->back()
            ->with('success', 'Comment saved successfully.');
    }
}