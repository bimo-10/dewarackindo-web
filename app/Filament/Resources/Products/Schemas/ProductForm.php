<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use App\Models\Category;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Information')
                    ->description('Basic product details and description')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Product Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (string $context, $state, callable $set) {
                                        if ($context === 'create') {
                                            $set('slug', Str::slug($state));
                                        }
                                    }),

                                TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->rules(['alpha_dash']),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('sku')
                                    ->label('SKU')
                                    ->required()
                                    ->maxLength(100)
                                    ->unique(ignoreRecord: true),

                                Select::make('category_id')
                                    ->label('Category')
                                    ->options(Category::all()->pluck('name', 'id'))
                                    ->required()
                                    ->searchable(),
                            ]),

                        Textarea::make('short_description')
                            ->label('Short Description')
                            ->required()
                            ->maxLength(300)
                            ->rows(3)
                            ->helperText('Brief description for product listing'),

                        MarkdownEditor::make('description')
                            ->label('Full Description')
                            ->required()
                            ->columnSpanFull()
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('product-attachments'),
                    ]),

                Section::make('Specifications & Pricing')
                    ->description('Product specifications and pricing information')
                    ->schema([
                        MarkdownEditor::make('specifications')
                            ->label('Specifications')
                            ->columnSpanFull()
                            ->helperText('Detailed product specifications'),

                        TextInput::make('price')
                            ->label('Price (IDR)')
                            ->numeric()
                            ->prefix('Rp')
                            ->helperText('Leave empty if price on request'),
                    ]),

                Section::make('Product Images')
                    ->description('Upload product images')
                    ->schema([
                        FileUpload::make('images')
                            ->label('Product Images')
                            ->image()
                            ->multiple()
                            ->disk('public')
                            ->directory('product-images')
                            ->required()
                            ->helperText('Upload product photos'),
                    ]),

                Section::make('SEO & Status')
                    ->description('SEO settings and product status')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('meta_title')
                                    ->maxLength(60)
                                    ->helperText('Leave empty to use product name'),

                                TextInput::make('sort_order')
                                    ->label('Display Order')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Lower numbers appear first'),
                            ]),

                        Textarea::make('meta_description')
                            ->maxLength(160)
                            ->rows(3)
                            ->helperText('Brief description for search engines'),

                        TextInput::make('meta_keywords')
                            ->maxLength(255)
                            ->helperText('SEO keywords separated by commas'),

                        Grid::make(2)
                            ->schema([
                                Toggle::make('is_featured')
                                    ->label('Featured Product')
                                    ->default(false),

                                Toggle::make('is_active')
                                    ->label('Active/Published')
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
