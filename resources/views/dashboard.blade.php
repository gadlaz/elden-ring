<x-app-layout>
    <x-slot name="header">
        <h2 class="er-title" style="font-size:1.5rem;">Кабинет хранителя</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <div class="er-card p-6">
                <p style="color:#9b8f73;">Добро пожаловать,</p>
                <h1 class="er-title" style="font-size:2rem;">{{ Auth::user()->name }}</h1>

                <div class="flex flex-wrap gap-3" style="margin-top:1rem;">
                    <a href="{{ route('articles.create') }}" class="er-btn er-btn-gold">+ Написать статью</a>
                    <a href="{{ route('bosses.create') }}" class="er-btn er-btn-gold">+ Добавить босса</a>
                    <a href="{{ route('articles.index') }}" class="er-btn">Мой блог</a>
                    <a href="{{ route('profile.edit') }}" class="er-btn">Профиль и аватар</a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="er-card p-6 text-center">
                    <div class="er-stat" style="text-transform:uppercase;letter-spacing:0.1em;">Боссов в каталоге</div>
                    <div class="er-title" style="font-size:2.5rem;color:#e7cd84;">{{ $bossCount }}</div>
                </div>
                <div class="er-card p-6 text-center">
                    <div class="er-stat" style="text-transform:uppercase;letter-spacing:0.1em;">Регионов</div>
                    <div class="er-title" style="font-size:2.5rem;color:#e7cd84;">{{ $regionCount }}</div>
                </div>
                <div class="er-card p-6 text-center">
                    <div class="er-stat" style="text-transform:uppercase;letter-spacing:0.1em;">Богатейший по рунам</div>
                    @if ($toughest)
                        <a href="{{ route('bosses.show', $toughest) }}" class="er-link" style="font-family:'Cinzel',serif;font-size:1.1rem;display:block;margin-top:0.5rem;">
                            {{ $toughest->name }}
                        </a>
                        <div class="er-stat">{{ number_format($toughest->runes, 0, '.', ' ') }} рун</div>
                    @else
                        <div class="er-stat">—</div>
                    @endif
                </div>
            </div>

            <div class="er-card p-6">
                <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
                    <h3 class="er-title" style="font-size:1.2rem;">Последние добавленные</h3>
                    <a href="{{ route('bosses.create') }}" class="er-btn er-btn-gold">+ Добавить босса</a>
                </div>

                <hr class="er-rule" style="margin-top:0;">

                <div class="space-y-3">
                    @forelse ($latest as $boss)
                        <a href="{{ route('bosses.show', $boss) }}"
                           class="flex items-center justify-between"
                           style="text-decoration:none;padding:0.6rem 0;border-bottom:1px solid #2a2419;">
                            <span style="color:#e7cd84;font-family:'Cinzel',serif;">{{ $boss->name }}</span>
                            <span class="er-region-tag" style="margin:0;">{{ $boss->region->name }}</span>
                        </a>
                    @empty
                        <p class="er-stat">Пока нет ни одного босса.</p>
                    @endforelse
                </div>

                <div class="mt-5">
                    <a href="{{ route('bosses.index') }}" class="er-link">Открыть полный каталог →</a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>