<x-app-layout>
    <x-slot name="header">
        <h2 class="er-title" style="font-size:1.5rem;">Редактировать статью</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="mb-6"><a href="{{ route('articles.show', $article) }}" class="er-link">← Назад к статье</a></p>

            <div class="er-card p-8">
                @if ($errors->any())
                    <div class="er-errors mb-6">
                        <ul style="list-style:disc;padding-left:1.2rem;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('articles.update', $article) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="er-label">Заголовок</label>
                        <input type="text" name="title" value="{{ old('title', $article->title) }}" class="er-input">
                    </div>
                    <div>
                        <label class="er-label">Текст статьи</label>
                        <textarea name="body" rows="10" class="er-input">{{ old('body', $article->body) }}</textarea>
                    </div>

                    <button type="submit" class="er-btn er-btn-gold">Сохранить</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
