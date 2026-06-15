<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::query()
            ->with('user')
            ->withCount(['comments', 'likers'])
            ->when($request->query('q'), function ($query, $search) {
                $query->where('title', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(10);

        return ArticleResource::collection($articles);
    }

    public function show(Article $article)
    {
        $article->loadCount(['comments', 'likers'])->load('user');

        return new ArticleResource($article);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:3|max:255|unique:articles,title',
            'body'  => 'required|string|min:10',
        ]);

        $validated['user_id'] = Auth::id();
        $article = Article::create($validated);

        return (new ArticleResource($article->load('user')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Article $article)
    {
        $this->authorizeOwner($article);

        $validated = $request->validate([
            'title' => 'required|string|min:3|max:255|unique:articles,title,' . $article->id,
            'body'  => 'required|string|min:10',
        ]);

        $article->update($validated);

        return new ArticleResource($article->load('user'));
    }

    public function destroy(Article $article)
    {
        $this->authorizeOwner($article);

        $article->delete();

        return response()->json(['message' => 'Статья удалена']);
    }

    private function authorizeOwner(Article $article): void
    {
        if ($article->user_id !== Auth::id()) {
            abort(403, 'Можно изменять только свои статьи.');
        }
    }
}
