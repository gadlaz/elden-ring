<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleComment;
use Illuminate\Http\Request;

class ArticleCommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'body'      => 'required|string|min:2|max:1000',
            'parent_id' => 'nullable|exists:article_comments,id',
        ]);

        if (! empty($validated['parent_id'])) {
            $parent = ArticleComment::findOrFail($validated['parent_id']);
            abort_if($parent->article_id !== $article->id, 404);
        }

        $article->comments()->create([
            'user_id'   => $request->user()->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'body'      => $validated['body'],
        ]);

        return redirect()->route('articles.show', $article)
            ->with('success', 'Комментарий добавлен!');
    }

    public function destroy(ArticleComment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            abort(403);
        }

        $article = $comment->article;
        $comment->delete();

        return redirect()->route('articles.show', $article)
            ->with('success', 'Комментарий удалён.');
    }
}
