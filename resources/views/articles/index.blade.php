<x-app-layout>
    <x-slot name="header">
        <h2 class="er-title" style="font-size:1.5rem;">Блог Междуземья</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                
                <form method="GET" action="{{ route('articles.index') }}" class="flex gap-2 w-full sm:max-w-md">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Поиск по заголовкам..." class="er-input" style="margin:0;">
                    <button type="submit" class="er-btn er-btn-gold" style="white-space:nowrap;">Найти</button>
                </form>

                @auth
                    <a href="{{ route('articles.create') }}" class="er-btn er-btn-gold" style="white-space:nowrap;">+ Написать статью</a>
                @endauth
            </div>

            <p class="mb-6">
                <a href="{{ route('articles.live') }}" class="er-link">⚡ Лента блога через API (JS Fetch) →</a>
                <span class="er-stat" style="margin-left:1rem;">Всего статей: {{ $articles->total() }}</span>
            </p>

            @if ($search)
                <p class="er-stat mb-6">
                    Результаты по запросу «<strong style="color:#e7cd84;">{{ $search }}</strong>»:
                    найдено {{ $articles->total() }}.
                    <a href="{{ route('articles.index') }}" class="er-link">Сбросить</a>
                </p>
            @endif

            <div class="space-y-5">
                @forelse ($articles as $article)
                    <article class="er-card p-6">
                        <a href="{{ route('articles.show', $article) }}" class="er-link" style="font-size:1.35rem;font-family:'Cinzel',serif;color:#e7cd84;">
                            {{ $article->title }}
                        </a>

                        <div class="er-article-meta">
                            <x-avatar :user="$article->user" />
                            <span>{{ $article->user->name }}</span>
                            <span>·</span>
                            <span>{{ $article->created_at->format('d.m.Y') }}</span>
                            <span>·</span>
                            <span>♥ {{ $article->likers_count }}</span>
                            <span>·</span>
                            <span>💬 {{ $article->top_level_comments_count }}</span>
                        </div>

                        <p style="color:#ded3ba;line-height:1.6;margin-top:0.8rem;">
                            {{ \Illuminate\Support\Str::limit(strip_tags($article->body), 180) }}
                        </p>
                    </article>
                @empty
                    <div class="er-card p-8 text-center er-stat">
                        @if ($search)
                            Ничего не найдено. Попробуй другой запрос.
                        @else
                            Пока нет ни одной статьи.
                            @auth Будь первым — <a href="{{ route('articles.create') }}" class="er-link">напиши статью</a>. @endauth
                        @endif
                    </div>
                @endforelse
            </div>

            <div class="er-pagination mt-8">
                {{ $articles->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
