<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CatalogueOverview extends StatsOverviewWidget
{
    protected static ?int $sort = -1;

    /**
     * @return array<int, Stat>
     */
    protected function getStats(): array
    {
        $lowStock = Product::query()->whereColumn('stock_qty', '<=', 'min_stock')->count();
        $stockValue = (float) Product::query()->active()->sum('price');

        return [
            Stat::make('Wares on offer', (string) Product::query()->active()->count())
                ->description(Product::query()->featured()->count().' featured')
                ->color('primary'),

            Stat::make('Categories', (string) Category::query()->count())
                ->description(Category::query()->whereNull('parent_id')->count().' top level'),

            Stat::make('Low stock', (string) $lowStock)
                ->description($lowStock > 0 ? 'At or below reorder level' : 'Every ware well stocked')
                ->color($lowStock > 0 ? 'warning' : 'success'),

            Stat::make('Catalogue value', number_format($stockValue, 2).' shekels')
                ->description('Sum of active list prices'),
        ];
    }
}
