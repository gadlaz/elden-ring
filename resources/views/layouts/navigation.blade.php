<nav x-data="{ open: false }" class="er-nav">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('bosses.index') }}" class="er-title" style="font-size:1.25rem;">
                    ELDEN RING
                </a>
                <div class="hidden sm:flex items-center gap-6">
                    <a href="{{ route('bosses.index') }}"
                       class="er-nav-link {{ request()->routeIs('bosses.*') ? 'active' : '' }}">Боссы</a>
                    <a href="{{ route('articles.index') }}"
                       class="er-nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">Блог</a>
                    <a href="{{ route('about') }}"
                       class="er-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">О нас</a>
                    <a href="{{ route('contacts') }}"
                       class="er-nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}">Контакты</a>
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="er-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Кабинет</a>
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-5">
                @auth
                    <span style="color:#9b8f73;font-family:'Cinzel',serif;font-size:0.85rem;">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="er-nav-link" style="background:none;border:none;cursor:pointer;">Выход</button>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="er-nav-link">Войти</a>
                    <a href="{{ route('register') }}" class="er-btn" style="padding:0.4rem 1rem;font-size:0.75rem;">Регистрация</a>
                @endguest
            </div>

            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" style="color:#c8a44d;">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden" style="border-top:1px solid #4a3f29;padding:0.75rem 1rem;">
        <div class="flex flex-col gap-3">
            <a href="{{ route('bosses.index') }}" class="er-nav-link">Боссы</a>
            <a href="{{ route('articles.index') }}" class="er-nav-link">Блог</a>
            <a href="{{ route('about') }}" class="er-nav-link">О нас</a>
            <a href="{{ route('contacts') }}" class="er-nav-link">Контакты</a>
            @auth
                <a href="{{ route('dashboard') }}" class="er-nav-link">Кабинет</a>
                <span style="color:#9b8f73;font-family:'Cinzel',serif;font-size:0.85rem;">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="er-nav-link" style="background:none;border:none;cursor:pointer;padding:0;">Выход</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="er-nav-link">Войти</a>
                <a href="{{ route('register') }}" class="er-nav-link">Регистрация</a>
            @endguest
        </div>
    </div>
</nav>