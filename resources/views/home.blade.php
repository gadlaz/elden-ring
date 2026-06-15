<x-app-layout>
    <div class="py-20">
        <div class="max-w-3xl mx-auto px-4 text-center">
            <p class="er-stat" style="letter-spacing:0.3em;text-transform:uppercase;">Бестиарий Междуземья</p>
            <h1 class="er-title" style="font-size:2.75rem;margin:1rem 0;">Боссы Elden Ring</h1>

            <hr class="er-rule" style="max-width:200px;margin-left:auto;margin-right:auto;">

            <p style="color:#9b8f73;font-size:1.1rem;line-height:1.7;margin:1.5rem auto;max-width:38rem;">
                Каталог противников Междуземья: их регионы, запас здоровья и руны,
                что они даруют павшему. Изучи врага, прежде чем обнажить клинок.
            </p>

            <a href="{{ route('bosses.index') }}" class="er-btn-gold er-btn" style="font-size:1rem;margin-top:1rem;">
                Войти в бестиарий
            </a>

            <p class="er-stat" style="margin-top:2rem;">
                Боссов в каталоге: <strong style="color:#e7cd84;">{{ $bossCount }}</strong>
            </p>
        </div>
    </div>
</x-app-layout>