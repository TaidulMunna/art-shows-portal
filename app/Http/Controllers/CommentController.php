<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Comment;

class CommentController extends Controller
{
    /**
     * Store a newly created critique/comment in the database.
     */
    public function store(Request $request, $event)
    {
        // Enforce security: Only logged-in users can post feedback
        if (!Auth::check()) {
            abort(401, 'You must be logged in to post a comment.');
        }

        // Validate the comment input length
        $request->validate([
            'content' => 'required|string|min:3|max:1000'
        ]);

        // Save comment explicitly to map foreign keys properly
        $comment = new Comment();
        $comment->content = $request->input('content');
        $comment->event_id = $event; // Matches your {event} parameter structure perfectly
        $comment->user_id = Auth::id();
        $comment->save();

        return redirect()->back()->with('success', 'Your feedback has been posted successfully!');
    }
}