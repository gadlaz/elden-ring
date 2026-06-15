<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\Boss;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $regionsData = [
            'Limgrave' => 'Зелёный стартовый регион Междуземья, где начинается путь Погасшего.',
            'Weeping Peninsula' => 'Южный полуостров Лимгрейва, окутанный вечным дождём.',
            'Liurnia of the Lakes' => 'Затопленный край магов и академии Райя Лукария.',
            'Caelid' => 'Багровая земля гнили, изувеченная Алым Тленом.',
            'Mt. Gelmir' => 'Вулканический хребет с особняком Вулкан Манор.',
            'Leyndell, Royal Capital' => 'Золотая столица у подножия Эрдтри.',
            'Mountaintops of the Giants' => 'Снежные вершины, где спят древние великаны.',
            'Crumbling Farum Azula' => 'Разрушающаяся древняя цитадель вне времени.',
            'Mohgwyn Palace' => 'Кровавый дворец-святилище Моуга.',
            "Miquella's Haligtree" => 'Священное древо, выращенное Микеллой, дом Малении.',
            'Ainsel River' => 'Подземная река с руинами вечного города Носелла.',
        ];

        $regions = [];
        foreach ($regionsData as $name => $description) {
            $regions[$name] = Region::create([
                'name' => $name,
                'description' => $description,
            ]);
        }

        $bosses = [
            ['Margit, the Fell Omen', 'Limgrave', 6000, 9000, 'Таинственный страж, преграждающий путь к замку Штормвейл.'],
            ['Tree Sentinel', 'Limgrave', 1900, 3200, 'Золотой рыцарь на коне, первое серьёзное испытание у входа в Лимгрейв.'],
            ['Godrick the Grafted', 'Limgrave', 6000, 20000, 'Привитый лорд, сшивающий чужие конечности со своим телом.'],
            ['Leonine Misbegotten', 'Weeping Peninsula', 2400, 3800, 'Звероподобный отверженный с гигантским мечом у замка Морн.'],
            ['Red Wolf of Radagon', 'Liurnia of the Lakes', 3200, 12000, 'Магический волк, страж академии Райя Лукария.'],
            ['Rennala, Queen of the Full Moon', 'Liurnia of the Lakes', 5900, 30000, 'Королева полной луны, глава академии магов.'],
            ['Starscourge Radahn', 'Caelid', 9200, 70000, 'Звёздная погибель, могучий генерал, сдерживающий звёзды.'],
            ["Commander O'Neil", 'Caelid', 4700, 12000, 'Командир-призрак среди гнилых болот Кейлида.'],
            ['Godskin Noble', 'Mt. Gelmir', 4700, 20000, 'Жуткий член культа Кожи Богов из Вулкан Манор.'],
            ['Rykard, Lord of Blasphemy', 'Mt. Gelmir', 14000, 85000, 'Лорд кощунства, поглощённый гигантским змеем.'],
            ['Godfrey, First Elden Lord', 'Leyndell, Royal Capital', 7000, 80000, 'Золотая тень первого Погасшего Лорда в тронном зале.'],
            ['Morgott, the Omen King', 'Leyndell, Royal Capital', 9800, 120000, 'Король Подонков, истинный защитник столицы.'],
            ['Hoarah Loux, Warrior', 'Leyndell, Royal Capital', 18000, 300000, 'Истинная воинская форма Годфри, лишённая короны.'],
            ['Fire Giant', 'Mountaintops of the Giants', 24000, 240000, 'Последний из великанов огня, хранитель пламени.'],
            ['Maliketh, the Black Blade', 'Crumbling Farum Azula', 10000, 220000, 'Чёрный Клинок, носитель руны Смерти.'],
            ['Dragonlord Placidusax', 'Crumbling Farum Azula', 18000, 280000, 'Древний бог-дракон ушедшей эпохи.'],
            ['Mohg, Lord of Blood', 'Mohgwyn Palace', 12000, 420000, 'Лорд Крови, замысливший возвести династию.'],
            ['Malenia, Blade of Miquella', "Miquella's Haligtree", 33000, 480000, 'Клинок Микеллы, непобеждённая воительница гнили.'],
            ['Astel, Naturalborn of the Void', 'Ainsel River', 10000, 60000, 'Падшая звезда-чудовище, погубившая вечный город.'],
        ];

        foreach ($bosses as [$name, $region, $health, $runes, $description]) {
            Boss::create([
                'region_id' => $regions[$region]->id,
                'name' => $name,
                'health' => $health,
                'runes' => $runes,
                'description' => $description,
            ]);
        }

        $this->call(ArticleSeeder::class);
    }
}
