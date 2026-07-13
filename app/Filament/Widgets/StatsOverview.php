<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use App\Models\Service;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $totalLeads = Lead::count();
        $recentLeads = Lead::where('created_at', '>=', now()->subDays(7))->count();

        // last-7-day lead trend (oldest → newest) for the mini chart
        $trend = collect(range(6, 0))->map(function (int $daysAgo): int {
            return Lead::whereDate('created_at', now()->subDays($daysAgo)->toDateString())->count();
        })->all();

        return [
            Stat::make('Total Leads', $totalLeads)
                ->description($recentLeads . ' in the last 7 days')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart($trend)
                ->color('success'),

            Stat::make('New Leads (7 days)', $recentLeads)
                ->description('Contact-form submissions')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color($recentLeads > 0 ? 'warning' : 'gray'),

            Stat::make('Services', Service::count())
                ->description('Published service offerings')
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('info'),

            Stat::make('Testimonials', Testimonial::count())
                ->description('Client reviews')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('primary'),
        ];
    }
}
