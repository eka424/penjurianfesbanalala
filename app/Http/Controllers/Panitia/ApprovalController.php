<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\JudgeComment;

class ApprovalController extends Controller
{
    public function pending(Competition $competition)
    {
        $pendingComments = $competition->judgeComments()
            ->where('is_approved', false)
            ->with(['participant', 'judge.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('panitia.approvals.pending', compact('competition', 'pendingComments'));
    }

    public function approve(Request $request, Competition $competition, JudgeComment $comment)
    {
        $comment->approve(auth()->id());

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Comment approved successfully.']);
        }

        return redirect()->route('panitia.competitions.comments.pending', $competition)
            ->with('success', 'Comment approved successfully.');
    }

    public function reject(Request $request, Competition $competition, JudgeComment $comment)
    {
        $comment->delete();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Comment rejected successfully.']);
        }

        return redirect()->route('panitia.competitions.comments.pending', $competition)
            ->with('success', 'Comment rejected successfully.');
    }

    public function bulkApprove(Request $request, Competition $competition)
    {
        $commentIds = $request->input('comment_ids', []);
        
        if (empty($commentIds)) {
            return redirect()->back()
                ->with('error', 'No comments selected.');
        }

        $comments = $competition->judgeComments()
            ->whereIn('id', $commentIds)
            ->where('is_approved', false)
            ->get();

        foreach ($comments as $comment) {
            $comment->approve(auth()->id());
        }

        return redirect()->route('panitia.competitions.comments.pending', $competition)
            ->with('success', count($comments) . ' comments approved successfully.');
    }
}