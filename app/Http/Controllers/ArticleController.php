<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $articles = Article::query()
            ->with('user')
            ->withCount(['topLevelComments', 'likers'])
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('articles.index', compact('articles', 'search'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:3|max:255|unique:articles,title',
            'body'  => 'required|string|min:10',
        ]);

        $validated['user_id'] = Auth::id();

        $article = Article::create($validated);

        return redirect()->route('articles.show', $article)
            ->with('success', 'Статья опубликована!');
    }

    public function show(Article $article)
    {
        $article->load([
            'user',
            'likers',
            'topLevelComments.user',
            'topLevelComments.replies.user',
        ]);

        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $this->authorizeOwner($article);

        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $this->authorizeOwner($article);

        $validated = $request->validate([
            'title' => 'required|string|min:3|max:255|unique:articles,title,' . $article->id,
            'body'  => 'required|string|min:10',
        ]);

        $article->update($validated);

        return redirect()->route('articles.show', $article)
            ->with('success', 'Статья обновлена!');
    }

    public function destroy(Article $article)
    {
        $this->authorizeOwner($article);

        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', 'Статья удалена.');
    }

    private function authorizeOwner(Article $article): void
    {
        if ($article->user_id !== Auth::id()) {
            abort(403, 'Редактировать можно только свои статьи.');
        }
    }
}
