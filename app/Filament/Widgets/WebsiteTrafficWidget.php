<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

class WebsiteTrafficWidget extends BaseWidget
{
    protected ?string $pollingInterval = null; 
    
    protected function getStats(): array
    {
        $period = Period::days(30);
        
        try {
            // We fetch 'activeUsers', 'screenPageViews', and 'averageSessionDuration'
            // Spatie V5 defaults to GA4.
            $analyticsData = Analytics::get(
                $period,
                ['activeUsers', 'screenPageViews', 'averageSessionDuration'],
                ['date']
            );

            // Sum up the metrics across all rows for the 30-day period
            $totalVisitors = $analyticsData->sum('activeUsers');
            $pageViews = $analyticsData->sum('screenPageViews');
            
            // Average session duration requires a bit of math to get the true average
            if ($totalVisitors > 0) {
                 $totalSessionDurationSeconds = $analyticsData->sum('averageSessionDuration');
                 $avgSeconds = $totalSessionDurationSeconds / count($analyticsData); // Average per day
                 
                 // Convert average seconds to 'Xm Ys' format
                 $minutes = floor($avgSeconds / 60);
                 $seconds = round($avgSeconds % 60);
                 $avgSessionDuration = "{$minutes}m {$seconds}s";
            } else {
                 $avgSessionDuration = '0m 0s';
            }
            
            $chartDataUsers = $analyticsData->take(-7)->pluck('activeUsers')->toArray();
            
        } catch (\Exception $e) {
            // Fallback in case Google Analytics API fails or isn't connected yet
            $totalVisitors = 0;
            $avgSessionDuration = '0m 0s';
            $chartDataUsers = [];
        }
        
        return [
            // Replaced 'Total Page Views' with 'Total Users' and using the dynamic GA data
            Stat::make('Total Users (30 Days)', number_format($totalVisitors))
                ->color('success')
                ->chart($chartDataUsers),

            // Left 'Unique Visitors' here in case you want to change it later, 
            // but it's currently using the same GA 'activeUsers' metric for demonstration.
            Stat::make('Unique Visitors (30 Days)', number_format($totalVisitors))
                ->description('Stable traffic')
                ->descriptionIcon('heroicon-m-users')
                ->color('info')
                ->chart($chartDataUsers), 

            Stat::make('Avg. Session Duration', $avgSessionDuration)
                ->description('Time spent on site')
                ->descriptionIcon('heroicon-m-clock')
                ->color('gray'),
        ];
    }
}