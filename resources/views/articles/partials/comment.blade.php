
<div class="er-comment" x-data="{ replying: false }">
    <div class="er-comment-head">
        <x-avatar :user="$comment->user" />
        <span style="color:#c8a44d;font-family:'Cinzel',serif;font-size:0.9rem;">{{ $comment->user->name }}</span>
        <span class="er-stat" style="font-size:0.75rem;">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
    </div>

    <p style="color:#ded3ba;line-height:1.6;margin:0.4rem 0;">{{ $comment->body }}</p>

    <div class="er-comment-actions">
        @auth
            <button type="button" @click="replying = !replying" class="er-comment-btn">Ответить</button>
            @if ($comment->user_id === auth()->id())
                <form action="{{ route('articles.comments.destroy', $comment) }}" method="POST"
                      onsubmit="return confirm('Удалить комментарий и все ответы на него?')" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="er-comment-btn" style="color:#e0a59c;">Удалить</button>
                </form>
            @endif
        @endauth
    </div>

    @auth
        <div x-show="replying" x-cloak style="margin-top:0.6rem;">
            <form action="{{ route('articles.comments.store', $article) }}" method="POST">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                <textarea name="body" rows="2" class="er-input" placeholder="Ваш ответ..."></textarea>
                <button type="submit" class="er-btn er-btn-gold" style="margin-top:0.4rem;font-size:0.75rem;">Отправить ответ</button>
            </form>
        </div>
    @endauth

    @if ($comment->replies->isNotEmpty())
        <div class="er-comment-children">
            @foreach ($comment->replies as $reply)
                @include('articles.partials.comment', ['comment' => $reply, 'article' => $article])
            @endforeach
        </div>
    @endif
</div>
