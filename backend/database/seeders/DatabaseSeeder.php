<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\OrderStatus;
use App\Models\Category;
use App\Models\Brand;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'user']);

        // Order Statuses
        $statuses = ['Новый', 'В обработке', 'Отправлен', 'Доставлен', 'Отменён'];
        foreach ($statuses as $status) {
            OrderStatus::create(['name' => $status]);
        }

        // Categories
        $categories = [
            ['name' => 'Протеин', 'slug' => 'protein', 'description' => 'Протеиновые смеси для роста мышечной массы'],
            ['name' => 'BCAA', 'slug' => 'bcaa', 'description' => 'Аминокислоты с разветвлённой цепью для восстановления'],
            ['name' => 'Креатин', 'slug' => 'creatine', 'description' => 'Креатин для увеличения силовых показателей'],
            ['name' => 'Гейнер', 'slug' => 'gainer', 'description' => 'Высококалорийные смеси для набора массы'],
            ['name' => 'Витамины', 'slug' => 'vitamins', 'description' => 'Витаминно-минеральные комплексы для спортсменов'],
            ['name' => 'Жиросжигатели', 'slug' => 'fat-burners', 'description' => 'Препараты для ускорения метаболизма и сжигания жира'],
        ];
        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Brands
        $brands = [
            ['name' => 'Optimum Nutrition', 'slug' => 'optimum-nutrition', 'country' => 'США'],
            ['name' => 'BSN', 'slug' => 'bsn', 'country' => 'США'],
            ['name' => 'MuscleTech', 'slug' => 'muscletech', 'country' => 'США'],
            ['name' => 'Dymatize', 'slug' => 'dymatize', 'country' => 'США'],
            ['name' => 'MyProtein', 'slug' => 'myprotein', 'country' => 'Великобритания'],
            ['name' => 'Rule One', 'slug' => 'rule-one', 'country' => 'США'],
        ];
        foreach ($brands as $brand) {
            Brand::create($brand);
        }

        // Users
        User::create([
            'role_id' => 1,
            'name' => 'Админ',
            'email' => 'admin@sportpit.ru',
            'password' => bcrypt('password'),
            'phone' => '+7 (900) 100-00-01',
        ]);
        User::create([
            'role_id' => 2,
            'name' => 'Иван Петров',
            'email' => 'user@sportpit.ru',
            'password' => bcrypt('password'),
            'phone' => '+7 (900) 200-00-02',
        ]);

        // Products with variations
        $products = [
            [
                'category_id' => 1, 'brand_id' => 1,
                'name' => 'Gold Standard 100% Whey',
                'slug' => 'gold-standard-100-whey',
                'description' => 'Самый продаваемый сывороточный протеин в мире. Содержит 24 г белка на порцию, 5.5 г BCAA и 4 г глютамина.',
                'usage_instructions' => 'Смешайте 1 мерную ложку (30 г) с 200-250 мл воды или молока. Принимайте 1-3 порции в день.',
                'warning' => 'Содержит молочные продукты и сою. Не является заменой полноценного питания.',
                'variations' => [
                    ['flavor' => 'Двойной шоколад', 'servings' => 29, 'weight' => 907, 'price' => 3490, 'stock_quantity' => 25, 'calories' => 120, 'protein' => 24, 'fat' => 1.5, 'carbs' => 3],
                    ['flavor' => 'Ванильное мороженое', 'servings' => 29, 'weight' => 907, 'price' => 3490, 'stock_quantity' => 18, 'calories' => 120, 'protein' => 24, 'fat' => 1, 'carbs' => 4],
                    ['flavor' => 'Клубника', 'servings' => 73, 'weight' => 2270, 'price' => 7290, 'stock_quantity' => 12, 'calories' => 120, 'protein' => 24, 'fat' => 1.5, 'carbs' => 3],
                ],
            ],
            [
                'category_id' => 1, 'brand_id' => 4,
                'name' => 'ISO100 Hydrolyzed',
                'slug' => 'iso100-hydrolyzed',
                'description' => 'Гидролизованный изолят сывороточного протеина. 25 г белка, 0 г сахара, ультрабыстрое усвоение.',
                'usage_instructions' => 'Смешайте 1 мерную ложку с 200 мл воды. Идеален после тренировки.',
                'warning' => 'Содержит молочные продукты. Проконсультируйтесь с врачом при наличии заболеваний почек.',
                'variations' => [
                    ['flavor' => 'Шоколад Брауни', 'servings' => 25, 'weight' => 725, 'price' => 4190, 'stock_quantity' => 15, 'calories' => 110, 'protein' => 25, 'fat' => 0.5, 'carbs' => 2],
                    ['flavor' => 'Ваниль', 'servings' => 71, 'weight' => 2200, 'price' => 9490, 'stock_quantity' => 8, 'calories' => 110, 'protein' => 25, 'fat' => 0.5, 'carbs' => 1],
                ],
            ],
            [
                'category_id' => 2, 'brand_id' => 2,
                'name' => 'AMINOx EAAs',
                'slug' => 'aminox-eaas',
                'description' => 'Полный спектр незаменимых аминокислот с электролитами. 10 г EAA на порцию для максимального восстановления.',
                'usage_instructions' => 'Растворите 1 мерную ложку в 300-400 мл холодной воды. Пейте во время или после тренировки.',
                'warning' => 'Не превышайте рекомендованную дозу. Хранить в сухом прохладном месте.',
                'variations' => [
                    ['flavor' => 'Арбуз', 'servings' => 25, 'weight' => 375, 'price' => 2290, 'stock_quantity' => 30, 'calories' => 15, 'protein' => 0, 'fat' => 0, 'carbs' => 1],
                    ['flavor' => 'Манго', 'servings' => 25, 'weight' => 375, 'price' => 2290, 'stock_quantity' => 22, 'calories' => 15, 'protein' => 0, 'fat' => 0, 'carbs' => 1],
                ],
            ],
            [
                'category_id' => 3, 'brand_id' => 3,
                'name' => 'Cell-Tech Creatine',
                'slug' => 'cell-tech-creatine',
                'description' => 'Продвинутая креатиновая формула с транспортной системой. Способствует увеличению силы и мышечного объёма.',
                'usage_instructions' => 'Смешайте 1 мерную ложку с 350 мл воды. Принимайте после тренировки.',
                'warning' => 'Пейте достаточно воды. Не рекомендуется лицам до 18 лет.',
                'variations' => [
                    ['flavor' => 'Фруктовый пунш', 'servings' => 28, 'weight' => 1360, 'price' => 3690, 'stock_quantity' => 20, 'calories' => 75, 'protein' => 0, 'fat' => 0, 'carbs' => 18],
                    ['flavor' => 'Апельсин', 'servings' => 28, 'weight' => 1360, 'price' => 3690, 'stock_quantity' => 14, 'calories' => 75, 'protein' => 0, 'fat' => 0, 'carbs' => 18],
                ],
            ],
            [
                'category_id' => 4, 'brand_id' => 2,
                'name' => 'True Mass 1200',
                'slug' => 'true-mass-1200',
                'description' => 'Ультра-премиальный гейнер с 50 г белка и 222 г углеводов на порцию. Идеален для хардгейнеров.',
                'usage_instructions' => 'Смешайте 3 мерные ложки с 500 мл молока. Принимайте между приёмами пиши или после тренировки.',
                'warning' => 'Высококалорийный продукт. Не рекомендуется при склонности к набору жировой массы.',
                'variations' => [
                    ['flavor' => 'Шоколадный Милкшейк', 'servings' => 15, 'weight' => 4650, 'price' => 5990, 'stock_quantity' => 10, 'calories' => 1220, 'protein' => 50, 'fat' => 17, 'carbs' => 222],
                    ['flavor' => 'Ваниль', 'servings' => 15, 'weight' => 4650, 'price' => 5990, 'stock_quantity' => 7, 'calories' => 1220, 'protein' => 50, 'fat' => 17, 'carbs' => 222],
                ],
            ],
            [
                'category_id' => 5, 'brand_id' => 1,
                'name' => 'Opti-Men',
                'slug' => 'opti-men',
                'description' => 'Мультивитаминный комплекс для мужчин с 75+ компонентами. Поддержка иммунитета, энергии и метаболизма.',
                'usage_instructions' => 'Принимайте 3 таблетки в день с пищей.',
                'warning' => 'Не превышать рекомендуемую дозу. Хранить в недоступном для детей месте.',
                'variations' => [
                    ['flavor' => null, 'servings' => 90, 'weight' => 180, 'price' => 2490, 'stock_quantity' => 35, 'calories' => 5, 'protein' => 0, 'fat' => 0, 'carbs' => 0],
                    ['flavor' => null, 'servings' => 150, 'weight' => 300, 'price' => 3690, 'stock_quantity' => 20, 'calories' => 5, 'protein' => 0, 'fat' => 0, 'carbs' => 0],
                ],
            ],
            [
                'category_id' => 6, 'brand_id' => 3,
                'name' => 'Hydroxycut Hardcore Elite',
                'slug' => 'hydroxycut-hardcore-elite',
                'description' => 'Мощный жиросжигатель с кофеином и экстрактом зелёного кофе. Усиливает термогенез и фокусировку.',
                'usage_instructions' => 'Принимайте 2 капсулы за 30-60 минут до тренировки. Не принимайте за 5 часов до сна.',
                'warning' => 'Содержит кофеин (270 мг). Противопоказан при сердечно-сосудистых заболеваниях, беременности.',
                'variations' => [
                    ['flavor' => null, 'servings' => 50, 'weight' => 75, 'price' => 1990, 'stock_quantity' => 40, 'calories' => 0, 'protein' => 0, 'fat' => 0, 'carbs' => 0],
                    ['flavor' => null, 'servings' => 100, 'weight' => 150, 'price' => 3290, 'stock_quantity' => 25, 'calories' => 0, 'protein' => 0, 'fat' => 0, 'carbs' => 0],
                ],
            ],
            [
                'category_id' => 1, 'brand_id' => 5,
                'name' => 'Impact Whey Protein',
                'slug' => 'impact-whey-protein',
                'description' => 'Концентрат сывороточного белка премиум-качества. 21 г белка на порцию, отличное соотношение цена/качество.',
                'usage_instructions' => 'Смешайте 1 ложку (25 г) с 200 мл воды или молока.',
                'warning' => 'Содержит молоко. Произведено на предприятии, обрабатывающем яйца, сою, глютен.',
                'variations' => [
                    ['flavor' => 'Натуральная ваниль', 'servings' => 40, 'weight' => 1000, 'price' => 2790, 'stock_quantity' => 30, 'calories' => 103, 'protein' => 21, 'fat' => 1.9, 'carbs' => 1],
                    ['flavor' => 'Шоколад', 'servings' => 40, 'weight' => 1000, 'price' => 2790, 'stock_quantity' => 28, 'calories' => 103, 'protein' => 21, 'fat' => 1.9, 'carbs' => 1],
                    ['flavor' => 'Солёная карамель', 'servings' => 100, 'weight' => 2500, 'price' => 5490, 'stock_quantity' => 15, 'calories' => 103, 'protein' => 21, 'fat' => 1.9, 'carbs' => 1],
                ],
            ],
        ];

        foreach ($products as $productData) {
            $variations = $productData['variations'];
            unset($productData['variations']);

            $product = Product::create($productData);

            foreach ($variations as $variation) {
                $product->variations()->create($variation);
            }

            // Placeholder image
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => '/images/products/' . $product->slug . '.jpg',
                'is_main' => true,
            ]);
        }
    }
}
