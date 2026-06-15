<x-app-layout>
    <x-slot name="header">
        <h2 class="er-title" style="font-size:1.5rem;">Боссы Elden Ring</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @auth
                <div class="mb-6">
                    <a href="{{ route('bosses.create') }}" class="er-btn er-btn-gold">+ Добавить босса</a>
                </div>
            @endauth

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($bosses as $boss)
                    <a href="{{ route('bosses.show', $boss) }}" class="er-boss-card">
                        <span class="er-region-tag">{{ $boss->region->name }}</span>
                        <div class="er-boss-name">{{ $boss->name }}</div>
                        <div class="er-stat">HP: <strong>{{ number_format($boss->health, 0, '.', ' ') }}</strong></div>
                        <div class="er-stat">Руны: <strong>{{ number_format($boss->runes, 0, '.', ' ') }}</strong></div>
                        <div class="er-article-meta" style="margin-top:0.6rem;">
                            @if ($boss->user)
                                <x-avatar :user="$boss->user" />
                                <span>{{ $boss->user->name }}</span>
                            @else
                                <span>Канонический</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="er-pagination mt-8">
                {{ $bosses->links() }}
            </div>

        </div>
    </div>
</x-app-layout>