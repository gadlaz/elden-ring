<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Данные профиля
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Обновите имя, адрес электронной почты и аватар вашего аккаунта.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="avatar" value="Аватар" />
            <div class="flex items-center gap-4 mt-2">
                @if ($user->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" alt="avatar"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                         style="width:56px;height:56px;border-radius:9999px;object-fit:cover;border:1px solid #4a3f29;">
                    <span style="width:56px;height:56px;border-radius:9999px;display:none;align-items:center;justify-content:center;background:#2a2419;color:#c8a44d;font-family:'Cinzel',serif;">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    </span>
                @else
                    <span style="width:56px;height:56px;border-radius:9999px;display:flex;align-items:center;justify-content:center;background:#2a2419;color:#c8a44d;font-family:'Cinzel',serif;">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    </span>
                @endif
                <input id="avatar" name="avatar" type="file" accept="image/*" class="block w-full text-sm text-gray-600" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <div>
            <x-input-label for="name" value="Имя" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Электронная почта" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        Ваш адрес электронной почты не подтверждён.

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Нажмите здесь, чтобы отправить письмо с подтверждением повторно.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            Новая ссылка для подтверждения отправлена на вашу почту.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Сохранить</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >Сохранено.</p>
            @endif
        </div>
    </form>
</section>
