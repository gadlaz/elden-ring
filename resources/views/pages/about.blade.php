<x-app-layout>
    <x-slot name="header">
        <h2 class="er-title" style="font-size:1.5rem;">О нас</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="er-card p-8">
                <h1 class="er-title" style="font-size:2rem;margin-bottom:1rem;">Хранители Междуземья</h1>

                <p style="color:#ded3ba;line-height:1.8;font-size:1.05rem;">
                    Наш проект — это сообщество исследователей мира Elden Ring. Мы собираем
                    знания о боссах, регионах и тактиках, а в блоге делимся гайдами, разбираем
                    лор и обсуждаем самые сложные сражения Междуземья.
                </p>

                <hr class="er-rule">

                <h3 class="er-title" style="font-size:1.2rem;margin-bottom:0.8rem;">Что вы найдёте здесь</h3>
                <ul style="color:#ded3ba;line-height:1.9;list-style:disc;padding-left:1.4rem;">
                    <li><strong style="color:#e7cd84;">Бестиарий</strong> — каталог боссов с характеристиками и заметками игроков.</li>
                    <li><strong style="color:#e7cd84;">Блог</strong> — статьи, гайды и обсуждения с комментариями и лайками.</li>
                    <li><strong style="color:#e7cd84;">Сообщество</strong> — регистрация, личные аватары и собственные записи.</li>
                </ul>

                <hr class="er-rule">

                <p class="er-stat">
                    Проект создан как учебная работа на Laravel и продолжает развиваться.
                    Присоединяйся, Погасший — впереди ещё много открытий.
                </p>

                <div style="margin-top:1.5rem;">
                    <a href="{{ route('contacts') }}" class="er-btn er-btn-gold">Связаться с нами →</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
