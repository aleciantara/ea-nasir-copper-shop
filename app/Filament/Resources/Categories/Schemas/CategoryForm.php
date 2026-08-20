<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identity')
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
                            ->helperText('Storefront filter: /shop?category={slug}'),
                        Select::make('parent_id')
                            ->label('Parent category')
                            ->relationship(
                                name: 'parent',
                                titleAttribute: 'name',
                                ignoreRecord: true,
                            )
                            ->searchable()
                            ->preload()
                            ->helperText('Leave empty for a top-level category. Only top-level ones show on the home page.'),
                        TextInput::make('sort_order')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->integer()
                            ->default(0)
                            ->helperText('Lower numbers are listed first.'),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('image_url')
                            ->label('Image URL')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->helperText('Full https:// URL, or a local path such as /images/catalog/vessels.svg')
                            ->rule('regex:/^(https?:\/\/\S+|\/\S*)$/')
                            ->validationMessages([
                                'regex' => 'Enter a full http(s) URL or a path beginning with a slash.',
                            ]),
                    ]),
            ]);
    }
}
