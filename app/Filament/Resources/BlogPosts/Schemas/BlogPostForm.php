<?php

namespace App\Filament\Resources\BlogPosts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Forms\Form;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use App\Models\Category;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Content')
                    ->description('Blog post content and basic information')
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

                        Textarea::make('excerpt')
                            ->required()
                            ->maxLength(500)
                            ->rows(3)
                            ->helperText('Brief description of the blog post'),

                        MarkdownEditor::make('content')
                            ->required()
                            ->columnSpanFull()
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('blog-attachments'),

                        Grid::make(2)
                            ->schema([
                                Select::make('category_id')
                                    ->label('Category')
                                    ->options(Category::all()->pluck('name', 'id'))
                                    ->required()
                                    ->searchable(),

                                TagsInput::make('tags')
                                    ->placeholder('Add tags...')
                                    ->helperText('Press Enter to add each tag'),
                            ]),
                    ]),

                Section::make('Media')
                    ->description('Upload featured image and gallery images')
                    ->schema([
                        FileUpload::make('featured_image')
                            ->label('Featured Image')
                            ->image()
                            ->disk('public')
                            ->directory('blog-images')
                            ->required(),

                        FileUpload::make('gallery_images')
                            ->label('Gallery Images')
                            ->image()
                            ->multiple()
                            ->disk('public')
                            ->directory('blog-galleries')
                            ->helperText('Optional additional images for the blog post'),
                    ]),

                Section::make('SEO & Meta')
                    ->description('Search Engine Optimization settings')
                    ->schema([
                        TextInput::make('meta_title')
                            ->maxLength(60)
                            ->helperText('Leave empty to use the post title'),

                        Textarea::make('meta_description')
                            ->maxLength(160)
                            ->rows(3)
                            ->helperText('Brief description for search engines'),

                        TagsInput::make('meta_keywords')
                            ->placeholder('Add keywords...')
                            ->helperText('SEO keywords for this post'),
                    ]),

                Section::make('Publishing')
                    ->description('Publishing status and scheduling')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('is_published')
                                    ->label('Published')
                                    ->default(false),

                                Toggle::make('is_featured')
                                    ->label('Featured Post')
                                    ->default(false),
                            ]),

                        DateTimePicker::make('published_at')
                            ->label('Publish Date')
                            ->default(now()),

                        TextInput::make('reading_time')
                            ->label('Reading Time (minutes)')
                            ->numeric()
                            ->default(5)
                            ->helperText('Estimated reading time in minutes'),
                    ]),
            ]);
    }
}
