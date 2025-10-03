<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Project Information')
                    ->description('Basic project details and description')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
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

                        Textarea::make('short_description')
                            ->required()
                            ->maxLength(300)
                            ->rows(3)
                            ->helperText('Brief description for project listing'),

                        MarkdownEditor::make('description')
                            ->required()
                            ->columnSpanFull()
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('project-attachments'),
                    ]),

                Section::make('Client Information')
                    ->description('Client and project completion details')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('client_name')
                                    ->required()
                                    ->maxLength(255),

                                TextInput::make('location')
                                    ->required()
                                    ->maxLength(255),

                                DatePicker::make('completion_date')
                                    ->required()
                                    ->native(false),
                            ]),
                    ]),

                Section::make('Project Images')
                    ->description('Upload project images and before/after photos')
                    ->schema([
                        FileUpload::make('images')
                            ->label('Project Images')
                            ->image()
                            ->multiple()
                            ->disk('public')
                            ->directory('project-images')
                            ->required()
                            ->helperText('Upload main project photos'),

                        FileUpload::make('before_after_images')
                            ->label('Before & After Images')
                            ->image()
                            ->multiple()
                            ->disk('public')
                            ->directory('project-before-after')
                            ->helperText('Upload before and after comparison photos'),
                    ]),

                Section::make('SEO & Status')
                    ->description('SEO settings and project status')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('meta_title')
                                    ->maxLength(60)
                                    ->helperText('Leave empty to use project title'),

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
                                    ->label('Featured Project')
                                    ->default(false),

                                Toggle::make('is_active')
                                    ->label('Active/Published')
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
