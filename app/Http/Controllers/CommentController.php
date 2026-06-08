<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Comment;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a new comment or reply.
     */
    public function store(Request $request, Report $report)
    {
        $request->validate([
            'comment' => 'required|string|min:2|max:2000',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        $data = [
            'report_id' => $report->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
            'parent_id' => $request->parent_id,
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('comments', 'public');
        }

        $comment = Comment::create($data);

        // Notify report owner (if commenter is not the owner)
        if ($report->user_id !== Auth::id()) {
            AppNotification::create([
                'user_id' => $report->user_id,
                'type' => $request->parent_id ? 'reply' : 'comment',
                'message' => Auth::user()->name . ($request->parent_id ? ' membalas komentar' : ' mengomentari') . " laporan \"{$report->title}\"",
                'link' => route('reports.show', $report),
            ]);
        }

        // If this is a reply, notify the parent comment owner
        if ($request->parent_id) {
            $parentComment = Comment::find($request->parent_id);
            if ($parentComment && $parentComment->user_id !== Auth::id()) {
                AppNotification::create([
                    'user_id' => $parentComment->user_id,
                    'type' => 'reply',
                    'message' => Auth::user()->name . " membalas komentar Anda di \"{$report->title}\"",
                    'link' => route('reports.show', $report),
                ]);
            }
        }

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    /**
     * Delete a comment (owner or admin only).
     */
    public function destroy(Comment $comment)
    {
        $user = Auth::user();

        if ($comment->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus!');
    }
}
