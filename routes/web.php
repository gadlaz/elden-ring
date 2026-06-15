<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BossController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ArticleCommentController;
use App\Http\Controllers\ArticleLikeController;
use App\Http\Controllers\Api\ArticleController as ApiArticleController;

Route::get('/', function () {
    $bossCount = \App\Models\Boss::count();
    return view('home', compact('bossCount'));
});

Route::view('/about', 'pages.about')->name('about');
Route::view('/contacts', 'pages.contacts')->name('contacts');

Route::view('/blog-live', 'pages.api-demo')->name('articles.live');

Route::prefix('api')->group(function () {
    Route::get('articles', [ApiArticleController::class, 'index'])->name('api.articles.index');
    Route::get('articles/{article}', [ApiArticleController::class, 'show'])->name('api.articles.show');

    Route::middleware('auth')->group(function () {
        Route::post('articles', [ApiArticleController::class, 'store'])->name('api.articles.store');
        Route::match(['put', 'patch'], 'articles/{article}', [ApiArticleController::class, 'update'])->name('api.articles.update');
        Route::delete('articles/{article}', [ApiArticleController::class, 'destroy'])->name('api.articles.destroy');
    });
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'bossCount'   => \App\Models\Boss::count(),
        'regionCount' => \App\Models\Region::count(),
        'toughest'    => \App\Models\Boss::orderByDesc('runes')->first(),
        'latest'      => \App\Models\Boss::with('region')->latest()->take(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
Route::post('bosses/{boss}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::post('articles/{article}/comments', [ArticleCommentController::class, 'store'])->name('articles.comments.store');
    Route::delete('article-comments/{comment}', [ArticleCommentController::class, 'destroy'])->name('articles.comments.destroy');
    Route::post('articles/{article}/like', [ArticleLikeController::class, 'toggle'])->name('articles.like');
    });

require __DIR__.'/auth.php';

Route::resource('bosses', BossController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

Route::resource('bosses', BossController::class)
    ->only(['index', 'show']);

Route::resource('articles', ArticleController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

Route::resource('articles', ArticleController::class)
    ->only(['index', 'show']);
