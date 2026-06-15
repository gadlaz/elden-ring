<?php

namespace App\Http\Controllers;

use App\Models\Boss;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Boss $boss)
    {
        $validated = $request->validate([
            'body'      => 'required|string|min:2|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        if (! empty($validated['parent_id'])) {
            $parent = Comment::findOrFail($validated['parent_id']);
            abort_if($parent->boss_id !== $boss->id, 404);
        }

        $boss->comments()->create([
            'user_id'   => auth()->id(),
            'parent_id' => $validated['parent_id'] ?? null,
            'body'      => $validated['body'],
        ]);

        return redirect()->route('bosses.show', $boss)
            ->with('success', 'Заметка добавлена!');
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            abort(403);
        }

        $boss = $comment->boss;
        $comment->delete();

        return redirect()->route('bosses.show', $boss)
            ->with('success', 'Заметка удалена.');
    }
}
