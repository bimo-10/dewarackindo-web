<?php

namespace App\Filament\Widgets;

use App\Models\BlogPost;
use App\Models\Product;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\Category;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Blog Posts', BlogPost::count())
                ->description('Published and draft posts')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('success'),

            Stat::make('Total Products', Product::count())
                ->description('Active and inactive products')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),

            Stat::make('Total Projects', Project::count())
                ->description('Completed and ongoing projects')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('warning'),

            Stat::make('Total Testimonials', Testimonial::count())
                ->description('Client testimonials')
                ->descriptionIcon('heroicon-m-chat-bubble-left-ellipsis')
                ->color('primary'),

            Stat::make('Total Categories', Category::count())
                ->description('Product and blog categories')
                ->descriptionIcon('heroicon-m-tag')
                ->color('gray'),

            Stat::make('Published Posts', BlogPost::where('is_published', true)->count())
                ->description('Live blog posts')
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),
        ];
    }
}
