<?php

namespace Database\Seeders;

use App\Models\Advertisement;
use App\Models\Category;
use App\Models\Post;
use App\Models\SportEvent;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin foydalanuvchisi
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'admin',
            ]
        );

        // 2. Kategoriyalar
        $categoriesData = [
            [
                'name_uz' => "O'zbekiston",
                'name_ru' => 'Узбекистан',
                'slug' => 'ozbekiston',
                'meta_title' => "O'zbekiston yangiliklari",
                'meta_description' => "O'zbekistonning eng so'nggi va muhim voqealari",
                'meta_keywords' => 'ozbekiston, yangiliklar, respublika',
            ],
            [
                'name_uz' => 'Jahon',
                'name_ru' => 'Мир',
                'slug' => 'jahon',
                'meta_title' => 'Jahon yangiliklari',
                'meta_description' => 'Xalqaro maydondagi eng muhim siyosiy va ijtimoiy xabarlar',
                'meta_keywords' => 'jahon, xalqaro, dunyo',
            ],
            [
                'name_uz' => 'Iqtisodiyot',
                'name_ru' => 'Экономика',
                'slug' => 'iqtisodiyot',
                'meta_title' => 'Iqtisodiyot yangiliklari',
                'meta_description' => 'Moliya, biznes, bozor va investitsiya xabarlari',
                'meta_keywords' => 'iqtisodiyot, moliya, biznes, bozor',
            ],
            [
                'name_uz' => 'Jamiyat',
                'name_ru' => 'Общество',
                'slug' => 'jamiyat',
                'meta_title' => 'Jamiyat yangiliklari',
                'meta_description' => 'Ijtimoiy hayot, taʼlim, tibbiyot va madaniyat',
                'meta_keywords' => 'jamiyat, taʼlim, tibbiyot, ijtimoiy',
            ],
            [
                'name_uz' => 'Texnologiyalar',
                'name_ru' => 'Технологии',
                'slug' => 'texnologiyalar',
                'meta_title' => 'Texnologiya yangiliklari',
                'meta_description' => 'IT, innovatsiyalar va zamonaviy gadjetlar',
                'meta_keywords' => 'it, texnologiya, innovatsiya',
            ],
            [
                'name_uz' => 'Sport',
                'name_ru' => 'Спорт',
                'slug' => 'sport',
                'meta_title' => 'Sport yangiliklari',
                'meta_description' => 'Futbol, kurash, boks va boshqa sport musobaqalari',
                'meta_keywords' => 'sport, futbol, musobaqa',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cData) {
            $categories[$cData['slug']] = Category::firstOrCreate(['slug' => $cData['slug']], $cData);
        }

        // 3. Teglar
        $tagsData = [
            ['name_uz' => 'Sirdaryo', 'name_ru' => 'Сырдарья', 'slug' => 'sirdaryo'],
            ['name_uz' => 'Sardoba', 'name_ru' => 'Сардоба', 'slug' => 'sardoba'],
            ['name_uz' => 'Islohotlar', 'name_ru' => 'Реформы', 'slug' => 'islohotlar'],
            ['name_uz' => 'Yoshlar', 'name_ru' => 'Молодежь', 'slug' => 'yoshlar'],
            ['name_uz' => 'Innovatsiya', 'name_ru' => 'Инновации', 'slug' => 'innovatsiya'],
        ];

        $tags = [];
        foreach ($tagsData as $tData) {
            $tags[$tData['slug']] = Tag::firstOrCreate(['slug' => $tData['slug']], $tData);
        }

        // 4. Boshlang'ich yangiliklar
        if (Post::count() === 0) {
            $postsData = [
                [
                    'category_id' => $categories['ozbekiston']->id,
                    'title_uz' => 'Sardoba suv ombori bo‘yicha yangi zamonaviy nazorat tizimi o‘rnatildi',
                    'title_ru' => 'На Сардобинском водохранилище внедрена новая система мониторинга',
                    'body_uz' => "Sirdaryo viloyatida joylashgan Sardoba suv omborida suv sathini avtomatlashtirilgan tarzda kuzatib boruvchi zamonaviy monitoring tizimi ishga tushirildi.\n\nMutaxassislarning ta'kidlashicha, ushbu tizim real vaqt rejimida barcha gidrologik ko'rsatkichlarni tahlil qiladi va xavfsizlik darajasini maksimal darajada oshirishga xizmat qiladi.",
                    'body_ru' => "На Сардобинском водохранилище в Сырдарьинской области запущена современная система мониторинга уровня воды в автоматизированном режиме.\n\nСпециалисты отмечают, что данная система анализирует гидрологические показатели в режиме реального времени и повышает безопасность объекта.",
                    'image' => null,
                    'slug' => 'sardoba-suv-ombori-monitoring-tizimi',
                    'views' => 1420,
                    'special' => 1,
                    'meta_title' => "Sardoba yangi monitoring tizimi",
                    'meta_description' => "Sardobada yangi tizim ishga tushirildi",
                    'meta_keywords' => 'sardoba, suv ombori, sirdaryo',
                    'tag_slugs' => ['sirdaryo', 'sardoba'],
                ],
                [
                    'category_id' => $categories['texnologiyalar']->id,
                    'title_uz' => 'Guliston shahrida zamonaviy IT-park filiali o‘z faoliyatini boshladi',
                    'title_ru' => 'В Гулистане начал работу новый филиал IT-парка',
                    'body_uz' => "Guliston shahrida yoshlar uchun IT-sohasida ta'lim olish va masofaviy ishlash imkoniyatini yaratuvchi yangi raqamli markaz ochildi.\n\nUnda 500 dan ortiq yoshlar dasturlash, dizayn va robototexnika yo'nalishlarida ta'lim olishlari mumkin bo'ladi.",
                    'body_ru' => "В городе Гулистане открылся новый цифровой центр, предоставляющий молодежи возможности для обучения в сфере IT и удаленной работы.\n\nБолее 500 молодых людей смогут осваивать программирование, дизайн и робототехнику.",
                    'image' => null,
                    'slug' => 'guliston-it-park-filiali',
                    'views' => 890,
                    'special' => 1,
                    'meta_title' => "Guliston IT park ochildi",
                    'meta_description' => "Gulistonda yangi IT-park markazi",
                    'meta_keywords' => 'it park, guliston, yoshlar',
                    'tag_slugs' => ['sirdaryo', 'yoshlar', 'innovatsiya'],
                ],
                [
                    'category_id' => $categories['iqtisodiyot']->id,
                    'title_uz' => 'Sirdaryoda yangi agro-logistika markazi qurilishi yakunlandi',
                    'title_ru' => 'В Сырдарье завершено строительство нового агрологистического комплекса',
                    'body_uz' => "Viloyatda qishloq xo'jaligi mahsulotlarini saqlash, qayta ishlash va eksportga yo'naltirishga mo'ljallangan yirik logistika markazi foydalanishga topshirildi.\n\nLoyiha doirasida 300 dan ziyod yangi doimiy ish o'rni yaratildi.",
                    'body_ru' => "В области введен в эксплуатацию крупный логистический центр для хранения, переработки и экспорта сельскохозяйственной продукции.\n\nВ рамках проекта создано более 300 новых рабочих мест.",
                    'image' => null,
                    'slug' => 'sirdaryo-agro-logistika-markazi',
                    'views' => 640,
                    'special' => 0,
                    'meta_title' => "Sirdaryo agro logistika",
                    'meta_description' => "Agro logistika markazi ishga tushdi",
                    'meta_keywords' => 'iqtisodiyot, qishloq xojaligi, eksport',
                    'tag_slugs' => ['sirdaryo', 'islohotlar'],
                ],
                [
                    'category_id' => $categories['jamiyat']->id,
                    'title_uz' => 'Viloyat bo‘ylab yangi ekologik jamoat transporti qatnovi yo‘lga qo‘yildi',
                    'title_ru' => 'В Сырдарьинской области запущен новый экологичный общественный транспорт',
                    'body_uz' => "Sirdaryo viloyati markazi va tumanlararo yo'nalishlarda zamonaviy elektrobuslar qatnovi yo'lga qo'yildi.\n\nBu aholiga qulaylik yaratish bilan birga shahar havosi musaffoligini saqlashga ham xizmat qiladi.",
                    'body_ru' => "В областном центре и на междугородних маршрутах Сырдарьи вышли на линию современные электробусы.\n\nЭто создает удобство для пассажиров и способствует защите окружающей среды.",
                    'image' => null,
                    'slug' => 'yangi-ekologik-transport-tizimi',
                    'views' => 520,
                    'special' => 0,
                    'meta_title' => "Sirdaryo elektrobuslar",
                    'meta_description' => "Ekologik jamoat transporti yo'lga qo'yildi",
                    'meta_keywords' => 'transport, elektrobus, jamiyat',
                    'tag_slugs' => ['sirdaryo', 'innovatsiya'],
                ],
                [
                    'category_id' => $categories['sport']->id,
                    'title_uz' => 'Yoshlar o‘rtasida o‘tkazilgan sport haftaligi g‘oliblari munosib taqdirlandi',
                    'title_ru' => 'Награждены победители молодежной спортивной недели в Сырдарье',
                    'body_uz' => "Viloyatda o'tkazilgan sport haftaligi doirasida futbol, kurash va shaxmat bo'yicha g'olib bo'lgan yosh sportchilarga esdalik sovg'alari va medallar tantanali ravishda topshirildi.",
                    'body_ru' => "В рамках недели спорта молодые спортсмены, ставшие победителями по футболу, курашу и шахматам, награждены ценными призами и медалями.",
                    'image' => null,
                    'slug' => 'yoshlar-sport-haftaligi-goliblari',
                    'views' => 410,
                    'special' => 0,
                    'meta_title' => "Sport haftaligi g'oliblari",
                    'meta_description' => "Yosh sportchilar taqdirlandi",
                    'meta_keywords' => 'sport, yoshlar, futbol',
                    'tag_slugs' => ['sirdaryo', 'yoshlar'],
                ],
                [
                    'category_id' => $categories['jamiyat']->id,
                    'title_uz' => 'Boyovut tumanida barcha qulayliklarga ega yangi maktab binosi ochildi',
                    'title_ru' => 'В Баяутском районе открылось новое современное здание школы',
                    'body_uz' => "Boyovut tumanida barcha zamonaviy talablarga javob beradigan yangi maktab binosi ochildi.\n\nUndagi laboratoriyalar, sport zallari va zamonaviy kutubxona o'quvchilar ixtiyoriga topshirildi.",
                    'body_ru' => "В Баяутском районе открылось новое здание школы, оснащенное лабораториями, спортивными залами и библиотекой.",
                    'image' => null,
                    'slug' => 'boyovut-yangi-maktab-binosi',
                    'views' => 780,
                    'special' => 1,
                    'meta_title' => "Boyovutda yangi maktab",
                    'meta_description' => "Yangi maktab binosi foydalanishga topshirildi",
                    'meta_keywords' => 'maktab, talim, boyovut',
                    'tag_slugs' => ['sirdaryo', 'islohotlar'],
                ],
            ];

            foreach ($postsData as $pData) {
                $tagSlugs = $pData['tag_slugs'] ?? [];
                unset($pData['tag_slugs']);

                $post = Post::create($pData);
                $tagIds = [];
                foreach ($tagSlugs as $slug) {
                    if (isset($tags[$slug])) {
                        $tagIds[] = $tags[$slug]->id;
                    }
                }
                if (!empty($tagIds)) {
                    $post->tags()->sync($tagIds);
                }
            }
        }

        // 5. Boshlang'ich E'lonlar
        if (Advertisement::count() === 0) {
            Advertisement::create([
                'title_uz'  => 'Sirdaryo24 Telegram kanaliga obuna bo‘ling!',
                'title_ru'  => 'Подпишитесь на Telegram-канал Sirdaryo24!',
                'body_uz'   => 'Viloyatdagi eng tezkor xabarlar va e’lonlarni birinchi bo‘lib o‘qing.',
                'body_ru'   => 'Читайте самые оперативные новости и объявления области первыми.',
                'url'       => 'https://t.me',
                'position'  => 'header',
                'is_active' => true,
            ]);

            Advertisement::create([
                'title_uz'  => 'Guliston IT-Park: Bepul dasturlash kurslari',
                'title_ru'  => 'IT-Park Гулистан: Бесплатные курсы программирования',
                'body_uz'   => 'Yoshlar uchun zamonaviy kasblar — Web dasturlash, Grafik dizayn va Python.',
                'body_ru'   => 'Современные профессии для молодежи — Веб-программирование, Дизайн и Python.',
                'url'       => 'https://it-park.uz',
                'position'  => 'sidebar',
                'is_active' => true,
            ]);
        }

        // 6. Boshlang'ich Sport tadbirlari
        if (SportEvent::count() === 0) {
            SportEvent::create([
                'sport_type'     => 'Futbol',
                'league_uz'      => 'O‘zbekiston Pro Ligasi',
                'league_ru'      => 'Про Лига Узбекистана',
                'team_home'      => 'Yangiyer',
                'team_away'      => 'Guliston',
                'score_home'     => 2,
                'score_away'     => 1,
                'event_date'     => now()->subHours(2),
                'location'       => 'Yangiyer markaziy stadioni',
                'status'         => 'finished',
                'description_uz' => 'Sirdaryo derbisi keskin kurashlar ostida kechdi va mezbonlar g‘alaba qozondi.',
            ]);

            SportEvent::create([
                'sport_type'     => 'Futbol',
                'league_uz'      => 'Viloyat Kubogi',
                'league_ru'      => 'Кубок области',
                'team_home'      => 'Sirdaryo FK',
                'team_away'      => 'Boyovut',
                'score_home'     => 1,
                'score_away'     => 1,
                'event_date'     => now(),
                'location'       => 'Guliston markaziy stadioni',
                'status'         => 'live',
                'description_uz' => 'Ikkinchi bo‘lim davom etmoqda.',
            ]);

            SportEvent::create([
                'sport_type'     => 'Kurash',
                'league_uz'      => 'Sirdaryo Viloyat Birinchiligi',
                'league_ru'      => 'Первенство Сырдарьинской области',
                'team_home'      => 'Sardoba jamoasi',
                'team_away'      => 'Oqoltin jamoasi',
                'event_date'     => now()->addDays(2),
                'location'       => 'Guliston sport majmuasi',
                'status'         => 'scheduled',
                'description_uz' => 'Viloyat polvonlari o‘rtasida hal qiluvchi bellashuv.',
            ]);
        }
    }
}
