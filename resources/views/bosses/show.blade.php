<x-app-layout>
    <x-slot name="header">
        <h2 class="er-title" style="font-size:1.5rem;">{{ $boss->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="mb-6"><a href="{{ route('bosses.index') }}" class="er-link">← Назад к списку</a></p>

            <div class="er-card p-8">
                <span class="er-region-tag">{{ $boss->region->name }}</span>
                @if ($boss->user)
                    <div class="er-article-meta" style="margin-top:0.4rem;">
                        <x-avatar :user="$boss->user" />
                        <span>Хранитель записи: {{ $boss->user->name }}</span>
                    </div>
                @endif
                <h1 class="er-title" style="font-size:2rem;margin:0.5rem 0 1rem;">{{ $boss->name }}</h1>

                <div class="flex gap-8 mb-4">
                    <div class="er-stat">Здоровье<br><strong style="font-size:1.3rem;color:#e7cd84;">{{ number_format($boss->health, 0, '.', ' ') }}</strong></div>
                    <div class="er-stat">Руны<br><strong style="font-size:1.3rem;color:#e7cd84;">{{ number_format($boss->runes, 0, '.', ' ') }}</strong></div>
                </div>

                @if ($boss->description)
                    <hr class="er-rule">
                    <p style="color:#ded3ba;line-height:1.7;font-size:1.05rem;">{{ $boss->description }}</p>
                @endif

                @auth
                    @if ($boss->user_id === auth()->id())
                        <hr class="er-rule">
                        <div class="flex items-center gap-4">
                            <a href="{{ route('bosses.edit', $boss) }}" class="er-btn er-btn-gold">Редактировать</a>
                            <form action="{{ route('bosses.destroy', $boss) }}" method="POST"
                                  onsubmit="return confirm('Точно удалить этого босса?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="er-btn er-btn-danger">Удалить</button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>

            <div class="er-card p-8 mt-8">
                <h3 class="er-title" style="font-size:1.3rem;margin-bottom:1rem;">Заметки погасших</h3>

                @auth
                    <form action="{{ route('comments.store', $boss) }}" method="POST" class="mb-6">
                        @csrf
                        <textarea name="body" rows="3" class="er-input"
                                  placeholder="Поделись тактикой против этого босса..."></textarea>
                        @error('body')
                            <p style="color:#e0a59c;font-size:0.85rem;margin-top:0.3rem;">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="er-btn er-btn-gold" style="margin-top:0.6rem;">Оставить заметку</button>
                    </form>
                @else
                    <p class="er-stat mb-6">
                        <a href="{{ route('login') }}" class="er-link">Войди</a>, чтобы оставить заметку.
                    </p>
                @endauth

                <div class="space-y-2">
                    @forelse ($boss->topLevelComments as $comment)
                        @include('bosses.partials.comment', ['comment' => $comment, 'boss' => $boss])
                    @empty
                        <p class="er-stat">Пока нет ни одной заметки. Будь первым.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>