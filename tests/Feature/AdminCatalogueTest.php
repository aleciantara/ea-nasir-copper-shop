<?php

use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Widgets\CatalogueOverview;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Livewire\Livewire;

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);
});

function staffUser(string $role, bool $isActive = true): User
{
    /** @var User $user */
    $user = User::factory()->create(['is_active' => $isActive]);
    $user->assignRole($role);

    return $user;
}

describe('admin panel access', function (): void {
    it('redirects guests to the panel login', function (): void {
        $this->get('/admin')->assertRedirect('/admin/login');
    });

    it('forbids customers from reaching the panel', function (): void {
        $this->actingAs(staffUser('customer'))
            ->get('/admin')
            ->assertForbidden();
    });

    it('forbids deactivated managers from reaching the panel', function (): void {
        $this->actingAs(staffUser('manager', isActive: false))
            ->get('/admin')
            ->assertForbidden();
    });

    it('lets managers and super admins reach the panel', function (string $role): void {
        $this->actingAs(staffUser($role))
            ->get('/admin')
            ->assertSuccessful();
    })->with(['manager', 'super-admin']);

    it('shows the catalogue overview on the dashboard', function (): void {
        Product::factory()->lowStock()->create();

        Livewire::actingAs(staffUser('manager'))
            ->test(CatalogueOverview::class)
            ->assertSee('Wares on offer')
            ->assertSee('Low stock');
    });
});

describe('product crud', function (): void {
    beforeEach(function (): void {
        $this->actingAs(staffUser('manager'));
    });

    it('lists existing products', function (): void {
        $products = Product::factory()->count(3)->create();

        Livewire::test(ListProducts::class)
            ->assertCanSeeTableRecords($products);
    });

    it('creates a product', function (): void {
        $category = Category::factory()->create();

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'category_id' => $category->id,
                'name' => 'Hammered Copper Basin',
                'slug' => 'hammered-copper-basin',
                'sku' => 'EA-7777',
                'price' => 12.50,
                'stock_qty' => 8,
                'min_stock' => 2,
                'image_url' => '/images/catalog/temple-basin.svg',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        expect(Product::query()->where('sku', 'EA-7777')->exists())->toBeTrue();
    });

    it('rejects a duplicate sku', function (): void {
        $existing = Product::factory()->create(['sku' => 'EA-0001']);

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'category_id' => $existing->category_id,
                'name' => 'Another Ware',
                'slug' => 'another-ware',
                'sku' => 'EA-0001',
                'price' => 3,
                'stock_qty' => 1,
                'min_stock' => 0,
            ])
            ->call('create')
            ->assertHasFormErrors(['sku']);
    });

    it('rejects an image url that is neither a full url nor a rooted path', function (): void {
        $category = Category::factory()->create();

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'category_id' => $category->id,
                'name' => 'Bad Image Ware',
                'slug' => 'bad-image-ware',
                'sku' => 'EA-8888',
                'price' => 3,
                'stock_qty' => 1,
                'min_stock' => 0,
                'image_url' => 'images/catalog/oops.svg',
            ])
            ->call('create')
            ->assertHasFormErrors(['image_url']);
    });

    it('updates a product', function (): void {
        $product = Product::factory()->create(['price' => 5]);

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->fillForm(['price' => 21.75])
            ->call('save')
            ->assertHasNoFormErrors();

        expect((float) $product->refresh()->price)->toBe(21.75);
    });

    it('filters down to low stock wares', function (): void {
        $low = Product::factory()->lowStock()->create();
        $healthy = Product::factory()->create(['stock_qty' => 40, 'min_stock' => 2]);

        Livewire::test(ListProducts::class)
            ->filterTable('low_stock')
            ->assertCanSeeTableRecords([$low])
            ->assertCanNotSeeTableRecords([$healthy]);
    });
});

describe('category crud', function (): void {
    beforeEach(function (): void {
        $this->actingAs(staffUser('manager'));
    });

    it('refuses to delete a category that still holds products', function (): void {
        $product = Product::factory()->create();
        $category = $product->category;

        Livewire::test(ListCategories::class)
            ->callTableAction('delete', $category);

        expect(Category::query()->whereKey($category->getKey())->exists())->toBeTrue()
            ->and(Product::query()->whereKey($product->getKey())->exists())->toBeTrue();
    });

    it('deletes an empty category', function (): void {
        $category = Category::factory()->create();

        Livewire::test(ListCategories::class)
            ->callTableAction('delete', $category);

        expect(Category::query()->whereKey($category->getKey())->exists())->toBeFalse();
    });
});
