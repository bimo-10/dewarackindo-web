<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Kategori')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $operation, $state, callable $set) {
                        if ($operation !== 'create') return;
                        $set('slug', Str::slug($state));
                    }),
                TextInput::make('slug')
                    ->label('URL Slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->rules(['alpha_dash'])
                    ->helperText('URL friendly untuk SEO'),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull()
                    ->rows(3),
                FileUpload::make('image')
                    ->label('Gambar Kategori')
                    ->image()
                    ->directory('categories'),
                TextInput::make('meta_title')
                    ->label('Meta Title')
                    ->helperText('Maksimal 60 karakter')
                    ->maxLength(60),
                Textarea::make('meta_description')
                    ->label('Meta Description')
                    ->columnSpanFull()
                    ->rows(2)
                    ->helperText('Maksimal 160 karakter')
                    ->maxLength(160),
                Textarea::make('meta_keywords')
                    ->label('Meta Keywords')
                    ->columnSpanFull()
                    ->helperText('Pisahkan dengan koma')
                    ->placeholder('rak minimarket, rak supermarket, rak gudang'),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
                TextInput::make('sort_order')
                    ->label('Urutan Tampil')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
