<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identity')
                    ->description('How the wares are named and found in the storefront.')
                    ->columns(2)
                    ->components([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, Set $set): void {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Storefront URL: /products/{slug}'),
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        TextInput::make('copper_grade')
                            ->maxLength(255)
                            ->placeholder('e.g. Magan prime'),
                        Textarea::make('description')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Pricing')
                    ->description('Prices are kept in silver shekels; one shekel is 180 barley grains.')
                    ->columns(2)
                    ->components([
                        TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(9999999999)
                            ->step(0.01)
                            ->suffix('shekels'),
                        TextInput::make('cost')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(9999999999)
                            ->step(0.01)
                            ->suffix('shekels')
                            ->helperText('What the ingot cost the house. Never shown to buyers.'),
                    ]),

                Section::make('Stock')
                    ->columns(3)
                    ->components([
                        TextInput::make('sku')
                            ->label('SKU')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('barcode')
                            ->maxLength(255),
                        TextInput::make('weight_gram')
                            ->label('Weight')
                            ->numeric()
                            ->minValue(0)
                            ->integer()
                            ->suffix('g'),
                        TextInput::make('stock_qty')
                            ->label('On hand')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->integer()
                            ->default(0),
                        TextInput::make('min_stock')
                            ->label('Reorder at')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->integer()
                            ->default(0)
                            ->helperText('Flagged as low stock at or below this count.'),
                    ]),

                Section::make('Presentation')
                    ->columns(2)
                    ->components([
                        TextInput::make('image_url')
                            ->label('Image URL')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->helperText('Full https:// URL, or a local path such as /images/catalog/temple-lamp.svg')
                            ->rule('regex:/^(https?:\/\/\S+|\/\S*)$/')
                            ->validationMessages([
                                'regex' => 'Enter a full http(s) URL or a path beginning with a slash.',
                            ]),
                        Toggle::make('featured')
                            ->helperText('Shown in the featured row on the home page.'),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Inactive wares are hidden from the storefront entirely.'),
                    ]),
            ]);
    }
}
