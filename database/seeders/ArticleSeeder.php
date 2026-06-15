<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {

        $author = User::firstOrCreate(
            ['email' => 'tarnished@example.com'],
            ['name' => 'Tarnished', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );

        $reader = User::firstOrCreate(
            ['email' => 'maiden@example.com'],
            ['name' => 'Melina', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );

        $articlesData = [
            [
                'title' => 'Как победить Маргита: гайд для новичков',
                'body'  => "Маргит — первый серьёзный страж на пути к замку Штормвейл.\n\nКлючевые советы: используйте Костыли-метатели (Margit's Shackle), держите дистанцию во время второй фазы и не жадничайте с атаками. Призовите Соколиного рыцаря Роджера для отвлечения внимания.",
            ],
            [
                'title' => 'Лучшие билды на магию в Liurnia',
                'body'  => "Лиурния — рай для магов. Академия Райя Лукария открывает доступ к мощнейшим заклинаниям.\n\nРекомендую качать интеллект до 60 и искать Comet Azur у Примордиального мага. Этот луч способен уничтожить большинство боссов за пару секунд.",
            ],
            [
                'title' => 'История Малении, Клинка Микеллы',
                'body'  => "Маления — одна из самых трагичных фигур Междуземья. Сестра-близнец Микеллы, поражённая Алым Тленом ещё до рождения.\n\nЕё битва при Эльфаэле стала легендой: именно там расцвела первая Алая гниль, опустошившая Кейлид.",
            ],
            [
                'title' => 'Топ-5 регионов по сложности',
                'body'  => "Разбираем, какие земли Междуземья заставят попотеть даже опытного Погасшего.\n\n1. Маления и Халигтри\n2. Фарум Азула\n3. Вершины Великанов\n4. Кейлид\n5. Маусолеум",
            ],
            [
                'title' => 'Секреты Алого Тлена: лор и геймплей',
                'body'  => "Алый Тлен (Scarlet Rot) — не просто механика урона, а целая мифология.\n\nЭто внешний бог, заточённый под Кейлидом. Понимание его природы помогает по-новому взглянуть на судьбу Малении и Радана.",
            ],
        ];

        $articles = [];
        foreach ($articlesData as $data) {
            $articles[] = Article::create([
                'user_id' => $author->id,
                'title'   => $data['title'],
                'body'    => $data['body'],
            ]);
        }

        $root = ArticleComment::create([
            'article_id' => $articles[0]->id,
            'user_id'    => $reader->id,
            'body'       => 'Спасибо за гайд! Костыли реально спасли на второй фазе.',
        ]);
        $reply = ArticleComment::create([
            'article_id' => $articles[0]->id,
            'user_id'    => $author->id,
            'parent_id'  => $root->id,
            'body'       => 'Рад, что помогло! Ещё попробуй перекаты в сторону, а не назад.',
        ]);
        ArticleComment::create([
            'article_id' => $articles[0]->id,
            'user_id'    => $reader->id,
            'parent_id'  => $reply->id,
            'body'       => 'Точно, вбок безопаснее. Учту!',
        ]);

        $articles[0]->likers()->attach([$reader->id]);
        $articles[2]->likers()->attach([$reader->id, $author->id]);

        User::factory()->count(48)->create();
        $allUsers = User::all();

        Article::factory()->count(195)->recycle($allUsers)->create();

        $sample = Article::inRandomOrder()->limit(60)->get();
        foreach ($sample as $article) {

            $likers = $allUsers->random(rand(0, 8))->pluck('id')->all();
            if ($likers) {
                $article->likers()->syncWithoutDetaching($likers);
            }

            for ($i = 0; $i < rand(0, 4); $i++) {
                ArticleComment::create([
                    'article_id' => $article->id,
                    'user_id'    => $allUsers->random()->id,
                    'body'       => collect([
                        'Отличная статья, спасибо!',
                        'А я делал по-другому и тоже сработало.',
                        'Помогло пройти этого босса, наконец-то!',
                        'Не согласен, билд устарел после патча.',
                        'Добавьте, пожалуйста, видео-пример.',
                        'Лор просто шикарный, обожаю этот мир.',
                    ])->random(),
                ]);
            }
        }
    }
}
