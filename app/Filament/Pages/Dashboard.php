<?php

namespace App\Filament\Pages;

// 1. We extend the default Filament Dashboard so we get its basic functionality
use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\WebsiteStatsWidget;
use App\Filament\Widgets\WebsiteTrafficWidget;

class Dashboard extends BaseDashboard
{
    // 2. Customize the text at the top of the page
    protected static ?string $title = 'PJPM Dashboard';

    // 3. Customize the text in the sidebar navigation
    protected static ?string $navigationLabel = 'Laman Utama';
    
    // 4. Change the icon in the sidebar (Updated type for Filament v3)
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-home';

    // 5. Define the layout. 
    // We use a 3 column grid so the stats can be arranged neatly.
    public function getColumns(): int | array
    {
        return [
            'md' => 1,
            'xl' => 3,
        ];
    }

    // 6. Tell the dashboard EXACTLY which widgets to load.
    public function getWidgets(): array
    {
        return [
            WebsiteStatsWidget::class,
            WebsiteTrafficWidget::class,
        ];
    }
}