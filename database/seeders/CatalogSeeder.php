<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    /**
     * Local SVG art in /public/images/catalog — avoids broken hotlinks and matches the bronze-age merchant theme.
     */
    public function run(): void
    {
        Product::query()->delete();
        Category::query()->delete();

        $categories = [
            [
                'name' => 'Ingots & raw copper',
                'slug' => 'ingots-raw',
                'description' => 'Copper for smiths and traders — weighed at the quay, sealed for caravan shipment.',
                'sort_order' => 10,
                'image_url' => 'https://images.pexels.com/photos/19644200/pexels-photo-19644200.jpeg',
            ],
            [
                'name' => 'Vessels & cauldrons',
                'slug' => 'vessels',
                'description' => 'Hammered bowls, kettles, and cauldrons for hearth, brewery, and feast.',
                'sort_order' => 20,
                'image_url' => 'https://images.unsplash.com/photo-1559229884-b2c3cc938cfa?q=80&w=1363&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            ],
            [
                'name' => 'Household & temple',
                'slug' => 'household-temple',
                'description' => 'Offering lamps, shallow basins, and polished pieces fit for domestic altar or courtyard.',
                'sort_order' => 30,
                'image_url' => 'https://images.unsplash.com/photo-1704346581196-ae790108308d?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTA0fHxjb3BwZXJ8ZW58MHx8MHx8fDA%3D',
            ],
            [
                'name' => 'Tools & adornment',
                'slug' => 'tools-adornment',
                'description' => 'Pins, fittings, and small work — copper that earns its keep beyond the kitchen.',
                'sort_order' => 40,
                'image_url' => 'https://images.unsplash.com/photo-1603364579808-49a50ff42ea2?q=80&w=1469&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = Category::query()->create([
                'name' => $cat['name'],
                'slug' => $cat['slug'],
                'description' => $cat['description'],
                'sort_order' => $cat['sort_order'],
                'image_url' => $cat['image_url'],
            ]);
        }

        // Prices are silver shekels (1 shekel = 180 barley grains). Stored on products.price.
        $items = [
            [
                'name' => 'Fine copper ingot — “Dilmun parcel” grade',
                'category' => 'ingots-raw',
                'grade' => 'Fine copper',
                'grams' => 3200,
                'featured' => true,
                'img' => 'https://images.pexels.com/photos/19644200/pexels-photo-19644200.jpeg',
                'blurb' => 'Cast at Ur and inspected before loading — the sort of bar merchants swear by when the caravan master is watching.',
                'price_shekels' => 1.10,
                'price_grains' => 198,
            ],
            [
                'name' => 'Riveted cauldron — hearth size',
                'category' => 'vessels',
                'grade' => 'Heavy gauge',
                'grams' => 2400,
                'featured' => true,
                'img' => 'https://images.unsplash.com/photo-1617123624871-52dbfcd35273?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OTR8fGNvcHBlcnxlbnwwfHwwfHx8MA%3D%3D',
                'blurb' => 'For stew and mash — even heating, honest rim, and a stance stable enough for a crowded courtyard.',
                'price_shekels' => 2.40,
                'price_grains' => 432,
            ],
            [
                'name' => 'Deep kettle — brewery & kitchen',
                'category' => 'vessels',
                'grade' => 'Vessel copper',
                'grams' => 1550,
                'featured' => true,
                'img' => 'https://images.unsplash.com/photo-1559229884-b2c3cc938cfa?q=80&w=1363&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'blurb' => 'Tall profile for boiling barley beer or softening dates; tinned interior available from your local smith.',
                'price_shekels' => 1.85,
                'price_grains' => 333,
            ],
            [
                'name' => 'Shallow offering basin — temple proportion',
                'category' => 'household-temple',
                'grade' => 'Ritual polish',
                'grams' => 980,
                'featured' => true,
                'img' => 'https://images.unsplash.com/photo-1712374309372-6901e4aa65b7?q=80&w=627&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'blurb' => 'Wide lip for grain, oil, or incense — polished to catch lamplight on festival evenings.',
                'price_shekels' => 1.00,
                'price_grains' => 180,
            ],
            [
                'name' => 'Pierced copper lamp — courtyard edition',
                'category' => 'household-temple',
                'grade' => 'Sheet copper',
                'grams' => 720,
                'featured' => false,
                'img' => 'https://images.unsplash.com/photo-1557006021-33893f5b2123?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'blurb' => 'Ventilated hood against smoke and gusts; fits the oil channels your household already keeps.',
                'price_shekels' => 0.75,
                'price_grains' => 135,
            ],
            [
                'name' => 'Polished mirror — disk',
                'category' => 'tools-adornment',
                'grade' => 'Burnished',
                'grams' => 290,
                'featured' => true,
                'img' => 'https://images.unsplash.com/photo-1585033120874-0300a04ded70?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'blurb' => 'High copper shine for grooming — daily ritual without borrowing your neighbour’s bronze.',
                'price_shekels' => 0.25,
                'price_grains' => 45,
            ],
            [
                'name' => 'Cloak pins & fittings — smith’s starter set',
                'category' => 'tools-adornment',
                'grade' => 'Wire & rod',
                'grams' => 340,
                'featured' => false,
                'img' => 'https://images.unsplash.com/photo-1516134394958-6b824e9566f5?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NTF8fGNvcHBlcnxlbnwwfHwwfHx8MA%3D%3D',
                'blurb' => 'Rod stock and cut blanks for rivets and dress pins; sized for small forge work.',
                'price_shekels' => 0.20,
                'price_grains' => 36,
            ],
            [
                'name' => 'Long-handled skimmer — feast service',
                'category' => 'vessels',
                'grade' => 'Utensil copper',
                'grams' => 410,
                'featured' => false,
                'img' => 'https://plus.unsplash.com/premium_photo-1714785786480-6437fd5dad55?q=80&w=688&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'blurb' => 'Reach across the cauldron without singeing sleeves — riveted tang, balanced sweep.',
                'price_shekels' => 0.35,
                'price_grains' => 63,
            ],
            [
                'name' => 'Merchant’s tray — oval, brushed',
                'category' => 'household-temple',
                'grade' => 'Tray copper',
                'grams' => 1680,
                'featured' => true,
                'img' => 'https://images.unsplash.com/photo-1704346581196-ae790108308d?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTA0fHxjb3BwZXJ8ZW58MHx8MHx8fDA%3D',
                'blurb' => 'For bread, dates, and reckoning small silver — raised rim so nothing rolls into the canal dust.',
                'price_shekels' => 1.60,
                'price_grains' => 288,
            ],
        ];
        foreach ($items as $index => $item) {
            $slug = Str::slug($item['name']);
            $sku = 'EA-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);

            Product::query()->create([
                'category_id' => $categoryModels[$item['category']]->id,
                'name' => $item['name'],
                'slug' => $slug,
                'sku' => $sku,
                'description' => $item['blurb'].' Cast and finished in the tradition of Ur’s copper quarter — inspected so you need not write home about quality.',
                'price' => $item['price_shekels'],
                'cost' => round($item['price_shekels'] * 0.55, 2),
                'stock_qty' => random_int(3, 24),
                'min_stock' => 2,
                'weight_gram' => $item['grams'],
                'copper_grade' => $item['grade'],
                'image_url' => $item['img'],
                'featured' => $item['featured'],
                'is_active' => true,
            ]);
        }
    }
}
