<x-app-layout>
    <x-slot name="header">
        <h2 class="er-title" style="font-size:1.5rem;">Лента блога через API (Fetch)</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="er-card p-6 mb-6">
                <p class="er-stat">
                    Эта страница не перезагружается: статьи загружаются из JSON API
                    <code style="color:#e7cd84;">GET /api/articles</code> с помощью JavaScript Fetch.
                </p>
                <div class="flex gap-2 mt-4">
                    <input type="text" id="search" class="er-input" style="margin:0;"
                           placeholder="Поиск по заголовкам (через API)...">
                    <button id="reload" class="er-btn er-btn-gold" style="white-space:nowrap;">Обновить</button>
                </div>
            </div>

            <div id="status" class="er-stat" style="margin-bottom:1rem;"></div>
            <div id="list" class="space-y-4"></div>
        </div>
    </div>

    <script>
        const listEl   = document.getElementById('list');
        const statusEl = document.getElementById('status');
        const searchEl = document.getElementById('search');

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str ?? '';
            return div.innerHTML;
        }

        async function loadArticles(query = '') {
            statusEl.textContent = 'Загрузка через API...';
            listEl.innerHTML = '';

            try {
                const url = '/api/articles' + (query ? ('?q=' + encodeURIComponent(query)) : '');
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }

                const json = await response.json();
                const articles = json.data || [];

                statusEl.textContent = 'Получено статей: ' + articles.length +
                    (json.meta ? (' из ' + json.meta.total) : '');

                if (articles.length === 0) {
                    listEl.innerHTML = '<div class="er-card p-6 er-stat">Ничего не найдено.</div>';
                    return;
                }

                listEl.innerHTML = articles.map(a => `
                    <article class="er-card p-6">
                        <a href="${a.url}" class="er-link" style="font-size:1.2rem;font-family:'Cinzel',serif;color:#e7cd84;">
                            ${escapeHtml(a.title)}
                        </a>
                        <div class="er-article-meta">
                            <span>${escapeHtml(a.author ? a.author.name : 'Аноним')}</span>
                            <span>·</span>
                            <span>♥ ${a.likes_count ?? 0}</span>
                            <span>·</span>
                            <span>💬 ${a.comments_count ?? 0}</span>
                        </div>
                    </article>
                `).join('');
            } catch (error) {
                statusEl.textContent = 'Ошибка загрузки: ' + error.message;
            }
        }

        document.getElementById('reload').addEventListener('click', () => loadArticles(searchEl.value));
        searchEl.addEventListener('keyup', (e) => {
            if (e.key === 'Enter') loadArticles(searchEl.value);
        });

        // Первая загрузка
        loadArticles();
    </script>
</x-app-layout>
