<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    /**
     * Top-level categories for storefront navigation.
     */
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->withCount([
                'products' => fn ($q) => $q->where('is_active', true),
            ])
            ->get();

        return CategoryResource::collection($categories);
    }
}
