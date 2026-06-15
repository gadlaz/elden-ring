<x-app-layout>
    <x-slot name="header">
        <h2 class="er-title" style="font-size:1.5rem;">Редактировать: {{ $boss->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="mb-6"><a href="{{ route('bosses.show', $boss) }}" class="er-link">← Назад к боссу</a></p>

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

                <form action="{{ route('bosses.update', $boss) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="er-label">Имя босса</label>
                        <input type="text" name="name" value="{{ old('name', $boss->name) }}" class="er-input">
                    </div>
                    <div>
                        <label class="er-label">Регион</label>
                        <select name="region_id" class="er-input">
                            <option value="">— выберите регион —</option>
                            @foreach ($regions as $region)
                                <option value="{{ $region->id }}" {{ old('region_id', $boss->region_id) == $region->id ? 'selected' : '' }}>
                                    {{ $region->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="er-label">Здоровье (HP)</label>
                        <input type="number" name="health" value="{{ old('health', $boss->health) }}" class="er-input">
                    </div>
                    <div>
                        <label class="er-label">Руны</label>
                        <input type="number" name="runes" value="{{ old('runes', $boss->runes) }}" class="er-input">
                    </div>
                    <div>
                        <label class="er-label">Описание</label>
                        <textarea name="description" rows="4" class="er-input">{{ old('description', $boss->description) }}</textarea>
                    </div>

                    <button type="submit" class="er-btn er-btn-gold">Сохранить изменения</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>