<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $cats = Category::all()->keyBy('slug');

        $products = [
            [
                'category_slug' => 'protein',
                'name' => 'Whey Protein Gold Standard 2270г',
                'brand' => 'Optimum Nutrition',
                'description' => 'Найпопулярніший сироватковий протеїн у світі. Містить 24г білку на порцію, низький вміст жиру та вуглеводів. Швидке засвоєння, ідеальний після тренувань.',
                'price' => 2890, 'old_price' => 3200,
                'icon' => 'bi-cup-straw',
                'flavor' => 'Шоколад', 'weight' => '2270 г', 'servings' => '74 порції',
                'rating' => 5, 'reviews_count' => 142, 'featured' => true,
            ],
            [
                'category_slug' => 'gainer',
                'name' => 'Serious Mass 5443г',
                'brand' => 'Optimum Nutrition',
                'description' => 'Високобілковий гейнер для набору маси. 1250 ккал на порцію, 50г білку, 252г вуглеводів. Збагачений вітамінами та мінералами.',
                'price' => 3590, 'old_price' => null,
                'icon' => 'bi-droplet-fill',
                'flavor' => 'Ваніль', 'weight' => '5443 г', 'servings' => '16 порцій',
                'rating' => 5, 'reviews_count' => 89, 'featured' => true,
            ],
            [
                'category_slug' => 'amino',
                'name' => 'BCAA Xtend 420г',
                'brand' => 'Scivation',
                'description' => 'BCAA у співвідношенні 2:1:1 з електролітами. 7г амінокислот на порцію. Допомагає відновленню та зменшує катаболізм.',
                'price' => 1290, 'old_price' => 1490,
                'icon' => 'bi-capsule',
                'flavor' => 'Манго', 'weight' => '420 г', 'servings' => '30 порцій',
                'rating' => 5, 'reviews_count' => 215, 'featured' => true,
            ],
            [
                'category_slug' => 'creatine',
                'name' => 'Creatine Monohydrate 500г',
                'brand' => 'MyProtein',
                'description' => 'Чистий моногідрат креатину. Збільшує силу та витривалість, прискорює відновлення між підходами. Без смакових добавок.',
                'price' => 690, 'old_price' => null,
                'icon' => 'bi-lightning-fill',
                'flavor' => 'Без смаку', 'weight' => '500 г', 'servings' => '100 порцій',
                'rating' => 4, 'reviews_count' => 178, 'featured' => true,
            ],
            [
                'category_slug' => 'vitamins',
                'name' => 'Animal Pak 44 пакети',
                'brand' => 'Universal Nutrition',
                'description' => 'Топовий вітамінно-мінеральний комплекс для атлетів. Містить 60+ компонентів: вітаміни, мінерали, амінокислоти, антиоксиданти.',
                'price' => 1890, 'old_price' => 2150,
                'icon' => 'bi-heart-pulse',
                'flavor' => '—', 'weight' => '44 пакети', 'servings' => '44 порції',
                'rating' => 5, 'reviews_count' => 96, 'featured' => false,
            ],
            [
                'category_slug' => 'preworkout',
                'name' => 'C4 Original 390г',
                'brand' => 'Cellucor',
                'description' => 'Класичний передтренувальний комплекс. Бета-аланін, креатин, кофеїн. Дає енергію, концентрацію та потужний пампінг.',
                'price' => 1490, 'old_price' => null,
                'icon' => 'bi-fire',
                'flavor' => 'Кавун', 'weight' => '390 г', 'servings' => '60 порцій',
                'rating' => 4, 'reviews_count' => 134, 'featured' => true,
            ],
            [
                'category_slug' => 'protein',
                'name' => 'Casein Gold Standard 1820г',
                'brand' => 'Optimum Nutrition',
                'description' => 'Повільний казеїновий протеїн. Засвоюється до 7 годин, ідеальний на ніч. 24г білку на порцію, мікрофільтрований.',
                'price' => 2690, 'old_price' => null,
                'icon' => 'bi-cup-straw',
                'flavor' => 'Печиво з кремом', 'weight' => '1820 г', 'servings' => '53 порції',
                'rating' => 5, 'reviews_count' => 67, 'featured' => false,
            ],
            [
                'category_slug' => 'protein',
                'name' => 'ISO Whey Zero 908г',
                'brand' => 'BioTech USA',
                'description' => 'Ізолят сироваткового протеїну без лактози, цукру та глютену. 25г білку на порцію. Підходить тим, хто стежить за фігурою.',
                'price' => 1690, 'old_price' => 1890,
                'icon' => 'bi-cup-straw',
                'flavor' => 'Полуниця', 'weight' => '908 г', 'servings' => '30 порцій',
                'rating' => 4, 'reviews_count' => 54, 'featured' => false,
            ],
            [
                'category_slug' => 'gainer',
                'name' => 'True Mass 2640г',
                'brand' => 'BSN',
                'description' => 'Збалансований гейнер для якісної маси. 700 ккал, 50г білку, 90г вуглеводів. Без зайвого цукру.',
                'price' => 2190, 'old_price' => null,
                'icon' => 'bi-droplet-fill',
                'flavor' => 'Шоколад-молоко', 'weight' => '2640 г', 'servings' => '8 порцій',
                'rating' => 4, 'reviews_count' => 41, 'featured' => false,
            ],
            [
                'category_slug' => 'amino',
                'name' => 'Glutamine 500г',
                'brand' => 'MyProtein',
                'description' => 'L-глютамін у чистому вигляді. Прискорює відновлення, підтримує імунну систему, зменшує мʼязові болі.',
                'price' => 890, 'old_price' => null,
                'icon' => 'bi-capsule',
                'flavor' => 'Без смаку', 'weight' => '500 г', 'servings' => '100 порцій',
                'rating' => 4, 'reviews_count' => 73, 'featured' => false,
            ],
            [
                'category_slug' => 'vitamins',
                'name' => 'Omega 3 100 капсул',
                'brand' => 'Solgar',
                'description' => 'Рибʼячий жир високої якості. Підтримує серце, суглоби, мозок. 1200 мг на капсулу.',
                'price' => 790, 'old_price' => 950,
                'icon' => 'bi-heart-pulse',
                'flavor' => '—', 'weight' => '100 капсул', 'servings' => '100 порцій',
                'rating' => 5, 'reviews_count' => 121, 'featured' => false,
            ],
            [
                'category_slug' => 'preworkout',
                'name' => 'Pre-JYM 520г',
                'brand' => 'JYM Supplement',
                'description' => 'Преміум передтренувальний комплекс від доктора Джима Стоппані. 13 активних компонентів у клінічних дозах.',
                'price' => 1990, 'old_price' => null,
                'icon' => 'bi-fire',
                'flavor' => 'Виноград', 'weight' => '520 г', 'servings' => '20 порцій',
                'rating' => 5, 'reviews_count' => 88, 'in_stock' => false, 'featured' => false,
            ],
        ];

        foreach ($products as $p) {
            $slug = $p['category_slug'];
            unset($p['category_slug']);
            $p['category_id'] = $cats[$slug]->id;
            Product::create($p);
        }
    }
}
