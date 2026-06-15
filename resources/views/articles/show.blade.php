<x-app-layout>
    <x-slot name="header">
        <h2 class="er-title" style="font-size:1.5rem;">{{ $article->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="mb-6"><a href="{{ route('articles.index') }}" class="er-link">← Назад к блогу</a></p>

            <article class="er-card p-8">
                <h1 class="er-title" style="font-size:2rem;margin-bottom:0.5rem;">{{ $article->title }}</h1>

                <div class="er-article-meta">
                    <x-avatar :user="$article->user" />
                    <span>{{ $article->user->name }}</span>
                    <span>·</span>
                    <span>{{ $article->created_at->format('d.m.Y H:i') }}</span>
                </div>

                <hr class="er-rule">

                <div style="color:#ded3ba;line-height:1.8;font-size:1.05rem;white-space:pre-line;">{{ $article->body }}</div>

                <hr class="er-rule">

                <div class="flex items-center gap-4">
                    @auth
                        <form action="{{ route('articles.like', $article) }}" method="POST">
                            @csrf
                            <button type="submit" class="er-like-btn {{ $article->isLikedBy(auth()->user()) ? 'liked' : '' }}">
                                ♥ <span>{{ $article->likers->count() }}</span>
                            </button>
                        </form>
                    @else
                        <span class="er-like-btn" style="cursor:default;">♥ {{ $article->likers->count() }}</span>
                    @endauth

                    @auth
                        @if ($article->user_id === auth()->id())
                            <a href="{{ route('articles.edit', $article) }}" class="er-btn er-btn-gold">Редактировать</a>
                            <form action="{{ route('articles.destroy', $article) }}" method="POST"
                                  onsubmit="return confirm('Точно удалить статью?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="er-btn er-btn-danger">Удалить</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </article>

            <div class="er-card p-8 mt-8">
                <h3 class="er-title" style="font-size:1.3rem;margin-bottom:1rem;">
                    Комментарии ({{ $article->comments->count() }})
                </h3>

                @auth
                    <form action="{{ route('articles.comments.store', $article) }}" method="POST" class="mb-6">
                        @csrf
                        <textarea name="body" rows="3" class="er-input" placeholder="Оставьте комментарий..."></textarea>
                        @error('body')
                            <p style="color:#e0a59c;font-size:0.85rem;margin-top:0.3rem;">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="er-btn er-btn-gold" style="margin-top:0.6rem;">Отправить</button>
                    </form>
                @else
                    <p class="er-stat mb-6">
                        <a href="{{ route('login') }}" class="er-link">Войдите</a>, чтобы комментировать.
                    </p>
                @endauth

                <div class="space-y-2">
                    @forelse ($article->topLevelComments as $comment)
                        @include('articles.partials.comment', ['comment' => $comment, 'article' => $article])
                    @empty
                        <p class="er-stat">Пока нет комментариев. Будьте первым.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
