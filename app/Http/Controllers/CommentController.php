<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        if (!auth()->check() || !auth()->user()->hasAnyRole(['subscriber', 'admin'])) {
            return redirect()->back()->withErrors(['body' => 'You must be a subscriber or admin to comment.']);
        }

        $post->comments()->create([
            'user_id' => auth()->id(),
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'body' => $request->body,
            'approved' => true, // Set false if moderation is required
            'parent_id' => $request->parent_id,
        ]);

        return redirect()->back()->with('success', 'Comment posted successfully!');
    }
}

