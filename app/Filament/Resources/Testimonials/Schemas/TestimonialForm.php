<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Client Information')
                    ->description('Client details and contact information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('client_name')
                                    ->label('Client Name')
                                    ->required()
                                    ->maxLength(255),

                                TextInput::make('client_position')
                                    ->label('Position/Title')
                                    ->maxLength(255),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('client_company')
                                    ->label('Company')
                                    ->maxLength(255),

                                TextInput::make('location')
                                    ->label('Location')
                                    ->maxLength(255),
                            ]),

                        FileUpload::make('client_image')
                            ->label('Client Photo')
                            ->image()
                            ->disk('public')
                            ->directory('testimonial-images')
                            ->helperText('Upload client photo for testimonial'),
                    ]),

                Section::make('Testimonial Content')
                    ->description('Testimonial content and rating')
                    ->schema([
                        Textarea::make('content')
                            ->label('Testimonial Content')
                            ->required()
                            ->rows(5)
                            ->maxLength(1000)
                            ->helperText('The testimonial message from the client'),

                        Select::make('rating')
                            ->label('Rating')
                            ->options([
                                1 => '1 Star',
                                2 => '2 Stars',
                                3 => '3 Stars',
                                4 => '4 Stars',
                                5 => '5 Stars',
                            ])
                            ->default(5)
                            ->required()
                            ->native(false),
                    ]),

                Section::make('Display Settings')
                    ->description('Control testimonial visibility and ordering')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Toggle::make('is_featured')
                                    ->label('Featured Testimonial')
                                    ->default(false),

                                Toggle::make('is_active')
                                    ->label('Active/Published')
                                    ->default(true),

                                TextInput::make('sort_order')
                                    ->label('Display Order')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Lower numbers appear first'),
                            ]),
                    ]),
            ]);
    }
}
