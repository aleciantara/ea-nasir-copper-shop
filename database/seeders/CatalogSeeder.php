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
                'image_url' => '/images/catalog/ingots-dilmun.svg',
            ],
            [
                'name' => 'Vessels & cauldrons',
                'slug' => 'vessels',
                'description' => 'Hammered bowls, kettles, and cauldrons for hearth, brewery, and feast.',
                'sort_order' => 20,
                'image_url' => '/images/catalog/vessel-cauldron.svg',
            ],
            [
                'name' => 'Household & temple',
                'slug' => 'household-temple',
                'description' => 'Offering lamps, shallow basins, and polished pieces fit for domestic altar or courtyard.',
                'sort_order' => 30,
                'image_url' => '/images/catalog/temple-lamp.svg',
            ],
            [
                'name' => 'Tools & adornment',
                'slug' => 'tools-adornment',
                'description' => 'Pins, fittings, and small work — copper that earns its keep beyond the kitchen.',
                'sort_order' => 40,
                'image_url' => '/images/catalog/tools-pins.svg',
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

        $items = [
            [
                'name' => 'Fine copper ingot — “Dilmun parcel” grade',
                'price' => 3290000,
                'category' => 'ingots-raw',
                'grade' => 'Fine copper',
                'grams' => 3200,
                'featured' => true,
                'img' => '/images/catalog/ingots-dilmun.svg',
                'blurb' => 'Cast at Ur and inspected before loading — the sort of bar merchants swear by when the caravan master is watching.',
            ],
            [
                'name' => 'Scaled trade bundle — five minas (representation)',
                'price' => 1890000,
                'category' => 'ingots-raw',
                'grade' => 'Trade ingot',
                'grams' => 2100,
                'featured' => false,
                'img' => '/images/catalog/ingots-bundle.svg',
                'blurb' => 'Matched weights for long-distance exchange; counted twice at the house of Ea-nasir so your scribe does not send another tablet.',
            ],
            [
                'name' => 'Riveted cauldron — hearth size',
                'price' => 2750000,
                'category' => 'vessels',
                'grade' => 'Heavy gauge',
                'grams' => 2400,
                'featured' => true,
                'img' => '/images/catalog/vessel-cauldron.svg',
                'blurb' => 'For stew and mash — even heating, honest rim, and a stance stable enough for a crowded courtyard.',
            ],
            [
                'name' => 'Deep kettle — brewery & kitchen',
                'price' => 2450000,
                'category' => 'vessels',
                'grade' => 'Vessel copper',
                'grams' => 1550,
                'featured' => true,
                'img' => '/images/catalog/vessel-kettle.svg',
                'blurb' => 'Tall profile for boiling barley beer or softening dates; tinned interior available from your local smith.',
            ],
            [
                'name' => 'Shallow offering basin — temple proportion',
                'price' => 1580000,
                'category' => 'household-temple',
                'grade' => 'Ritual polish',
                'grams' => 980,
                'featured' => true,
                'img' => '/images/catalog/temple-basin.svg',
                'blurb' => 'Wide lip for grain, oil, or incense — polished to catch lamplight on festival evenings.',
            ],
            [
                'name' => 'Pierced copper lamp — courtyard edition',
                'price' => 1340000,
                'category' => 'household-temple',
                'grade' => 'Sheet copper',
                'grams' => 720,
                'featured' => false,
                'img' => '/images/catalog/temple-lamp.svg',
                'blurb' => 'Ventilated hood against smoke and gusts; fits the oil channels your household already keeps.',
            ],
            [
                'name' => 'Polished hand mirror — disk',
                'price' => 685000,
                'category' => 'tools-adornment',
                'grade' => 'Burnished',
                'grams' => 290,
                'featured' => true,
                'img' => '/images/catalog/tools-mirror.svg',
                'blurb' => 'High copper shine for grooming — daily ritual without borrowing your neighbour’s bronze.',
            ],
            [
                'name' => 'Cloak pins & fittings — smith’s starter set',
                'price' => 925000,
                'category' => 'tools-adornment',
                'grade' => 'Wire & rod',
                'grams' => 340,
                'featured' => false,
                'img' => '/images/catalog/tools-pins.svg',
                'blurb' => 'Rod stock and cut blanks for rivets and dress pins; sized for small forge work.',
            ],
            [
                'name' => 'Long-handled skimmer — feast service',
                'price' => 745000,
                'category' => 'vessels',
                'grade' => 'Utensil copper',
                'grams' => 410,
                'featured' => false,
                'img' => '/images/catalog/vessel-skimmer.svg',
                'blurb' => 'Reach across the cauldron without singeing sleeves — riveted tang, balanced sweep.',
            ],
            [
                'name' => 'Merchant’s tray — oval, brushed',
                'price' => 2120000,
                'category' => 'household-temple',
                'grade' => 'Tray copper',
                'grams' => 1680,
                'featured' => true,
                'img' => '/images/catalog/temple-tray.svg',
                'blurb' => 'For bread, dates, and reckoning small silver — raised rim so nothing rolls into the canal dust.',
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
                'price' => $item['price'],
                'cost' => round($item['price'] * 0.55),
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
