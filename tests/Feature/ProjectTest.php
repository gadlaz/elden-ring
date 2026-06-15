<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Boss;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    private function makeBoss(): Boss
    {
        $region = Region::create(['name' => 'Лимгрейв', 'description' => 'Стартовый регион']);

        return Boss::create([
            'region_id'   => $region->id,
            'name'        => 'Тестовый босс',
            'health'      => 1000,
            'runes'       => 500,
            'description' => 'Описание',
        ]);
    }

    /** Публичные страницы открываются для гостя */
    public function test_public_pages_load(): void
    {
        $this->get('/')->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/contacts')->assertOk();
        $this->get(route('bosses.index'))->assertOk();
        $this->get(route('articles.index'))->assertOk();
        $this->get('/blog-live')->assertOk();
    }

    /** Гость не может открыть формы создания — редирект на вход */
    public function test_guest_cannot_access_create_forms(): void
    {
        $this->get(route('articles.create'))->assertRedirect(route('login'));
        $this->get(route('bosses.create'))->assertRedirect(route('login'));
    }

    /** Авторизованный пользователь создаёт статью */
    public function test_user_can_create_article(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('articles.store'), [
            'title' => 'Гайд по тестовому боссу',
            'body'  => 'Достаточно длинный текст статьи для прохождения валидации.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('articles', [
            'title'   => 'Гайд по тестовому боссу',
            'user_id' => $user->id,
        ]);
    }

    /** Валидация статьи: короткий заголовок отклоняется */
    public function test_article_validation_fails_on_short_title(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('articles.store'), [
            'title' => 'ab',
            'body'  => 'короткий',
        ])->assertSessionHasErrors(['title', 'body']);
    }

    /** Поиск по заголовкам статей */
    public function test_article_search_by_title(): void
    {
        $user = User::factory()->create();
        Article::create(['user_id' => $user->id, 'title' => 'Маления гайд', 'body' => str_repeat('а', 20)]);
        Article::create(['user_id' => $user->id, 'title' => 'Радан гайд',   'body' => str_repeat('б', 20)]);

        $this->get(route('articles.index', ['q' => 'Маления']))
            ->assertSee('Маления гайд')
            ->assertDontSee('Радан гайд');
    }

    /** Авторизованный пользователь создаёт босса */
    public function test_user_can_create_boss(): void
    {
        $user = User::factory()->create();
        $region = Region::create(['name' => 'Кейлид', 'description' => null]);

        $this->actingAs($user)->post(route('bosses.store'), [
            'region_id' => $region->id,
            'name'      => 'Радан',
            'health'    => 9000,
            'runes'     => 70000,
        ])->assertRedirect(route('bosses.index'));

        $this->assertDatabaseHas('bosses', ['name' => 'Радан', 'user_id' => $user->id]);
    }

    /** Иерархия заметок: комментарий и ответ на него */
    public function test_boss_comment_hierarchy(): void
    {
        $user = User::factory()->create();
        $boss = $this->makeBoss();

        $this->actingAs($user)->post(route('comments.store', $boss), [
            'body' => 'Корневая заметка',
        ]);
        $this->assertDatabaseHas('comments', ['body' => 'Корневая заметка', 'parent_id' => null]);

        $parent = $boss->comments()->first();
        $this->actingAs($user)->post(route('comments.store', $boss), [
            'body'      => 'Ответ на заметку',
            'parent_id' => $parent->id,
        ]);
        $this->assertDatabaseHas('comments', ['body' => 'Ответ на заметку', 'parent_id' => $parent->id]);
    }

    /** Лайк статьи переключается (поставить/снять) */
    public function test_article_like_toggle(): void
    {
        $user = User::factory()->create();
        $article = Article::create(['user_id' => $user->id, 'title' => 'Статья', 'body' => str_repeat('т', 20)]);

        $this->actingAs($user)->post(route('articles.like', $article));
        $this->assertEquals(1, $article->fresh()->likers()->count());

        $this->actingAs($user)->post(route('articles.like', $article));
        $this->assertEquals(0, $article->fresh()->likers()->count());
    }

    /** API: список статей в JSON */
    public function test_api_articles_index_returns_json(): void
    {
        $user = User::factory()->create();
        Article::create(['user_id' => $user->id, 'title' => 'API статья', 'body' => str_repeat('a', 20)]);

        $this->getJson('/api/articles')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'title', 'body', 'author', 'likes_count']]]);
    }

    /** API: несуществующая статья даёт 404 */
    public function test_api_missing_article_returns_404(): void
    {
        $this->getJson('/api/articles/999999')->assertStatus(404);
    }

    /** API: запись требует авторизации */
    public function test_api_write_requires_auth(): void
    {
        $this->postJson('/api/articles', [
            'title' => 'Без входа',
            'body'  => str_repeat('x', 20),
        ])->assertStatus(401);
    }

    /** API: авторизованный пользователь создаёт статью через API */
    public function test_api_authenticated_can_create_article(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/articles', [
            'title' => 'Создано через API',
            'body'  => str_repeat('y', 20),
        ])->assertCreated();

        $this->assertDatabaseHas('articles', ['title' => 'Создано через API']);
    }

    /** Загрузка аватара: некорректный файл отклоняется, изображение принимается */
    public function test_avatar_upload_validation(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'name'   => $user->name,
            'email'  => $user->email,
            'avatar' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('avatar');

        $this->actingAs($user)->patch(route('profile.update'), [
            'name'   => $user->name,
            'email'  => $user->email,
            'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ])->assertSessionHasNoErrors();

        $this->assertNotNull($user->fresh()->avatar);
    }
}
