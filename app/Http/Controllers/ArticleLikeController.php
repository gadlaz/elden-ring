<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleLikeController extends Controller
{
    public function toggle(Request $request, Article $article)
    {
        $article->likers()->toggle($request->user()->id);

        return redirect()->route('articles.show', $article);
    }
}
