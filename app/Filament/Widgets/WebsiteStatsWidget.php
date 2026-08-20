<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class WebsiteStatsWidget extends Widget
{
    // Fix: Removed 'static' keyword for Filament v3 compatibility
    protected string $view = 'filament.widgets.website-stats-widget';
    
    // Makes this custom card span all available columns (full width)
    protected int | string | array $columnSpan = 'full';

    // Variables we will pass to the Blade view
    public ?string $expirationDateFormatted = null;
    public ?string $expirationStatus = null;
    public ?string $expirationColor = null;

    // Add properties to store the dynamic price and billing cycle
    public ?string $price = null;
    public ?string $billingCycle = null;

    public function mount(): void
    {
        // 1. Get the subscription record from the remote database
        $subscription = DB::connection('master_db')
            ->table('custom_subscriptions')
            ->where('domain', 'dentherapistmsia.com')
            ->first();

        // 2. Safely parse the date, or use a fallback if the record doesn't exist
        $expirationDate = $subscription && $subscription->expiration_date 
            ? Carbon::parse($subscription->expiration_date) 
            : Carbon::create(2027, 1, 27); // Fallback date matching your screenshot

        // 3. Calculate how many days are left
        $daysUntilExpiration = now()->diffInDays($expirationDate, false);

        // 4. Determine status text and colors based on days remaining
        if ($daysUntilExpiration <= 30 && $daysUntilExpiration > 0) {
            $this->expirationStatus = 'Expiring Soon';
            $this->expirationColor = 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400';
        } elseif ($daysUntilExpiration <= 0) {
            $this->expirationStatus = 'Expired';
            $this->expirationColor = 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400';
        } else {
            // Matches the green badge in your screenshot
            $this->expirationStatus = 'Active';
            $this->expirationColor = 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400';
        }

        // 5. Format the date to match the screenshot (e.g., Jan 27, 2027)
        $this->expirationDateFormatted = $expirationDate->format('M d, Y');

        // 6. Set price and billing cycle dynamically from the database
        // We use number_format to ensure it shows 2 decimal places (e.g., 400.00)
        $this->price = $subscription && isset($subscription->price) 
            ? number_format($subscription->price, 2) 
            : '400.00'; // Fallback
            
        $this->billingCycle = $subscription && isset($subscription->billing_cycle) 
            ? $subscription->billing_cycle 
            : 'yearly'; // Fallback
    }
}