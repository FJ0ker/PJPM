<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share the Google Analytics total visitor count with all views
        View::composer('layouts.app', function ($view) {
            // Cache the result for 6 hours (21600 seconds) so we don't spam the Google API
            $totalVisitors = Cache::remember('ga_total_visitors', 21600, function () {
                try {
                    // Fetch total active users from the beginning of your GA tracking (e.g., last 10 years)
                    // Note: 'activeUsers' is the GA4 metric for total unique visitors
                    $analyticsData = Analytics::get(
                        Period::years(10), // Fetch data for the last 10 years
                        ['activeUsers'], // The metric we want
                        ['year'] // Group by year (required by API, but we just want the total sum)
                    );

                    // Sum up the active users
                    $total = $analyticsData->sum('activeUsers');
                    
                    return $total;
                    
                } catch (\Exception $e) {
                    // If the API fails or isn't set up yet, return a fallback number or 0
                    return 0; 
                }
            });

            $view->with('totalVisitors', $totalVisitors);
        });
    }
}
